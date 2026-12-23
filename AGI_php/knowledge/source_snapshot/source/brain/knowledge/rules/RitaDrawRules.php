<?php
declare(strict_types=1);

/**
 * Система правил инженерной графики (D-322r, docs/product/DRAWING_RULES.md): Рита не помнит чисел, а спрашивает базу
 * rita_draw_rule. Дано положение дел (формат, масштаб, деталь…) — она находит, какие строки здесь действуют, выбирает
 * самую точную и возвращает значение с источником и пометкой, сверена ли строка со стандартом. Алгоритм — те же строки
 * вида step, из них строится порядок операций.
 *
 * Закон владельца: проектирование идёт только по стандартам (ЕСКД, ISO); чего нет в базе, того Рита не делает и не
 * придумывает. route() строит путь и останавливается на шаге, которому не хватает правила; check() судит значение по базе.
 *
 * Условие строки — машинное: «format=A3|A4; scale<1:1; orient=landscape». Ключа нет в положении дел — условие не выполнено.
 */
final class RitaDrawRules
{
    public function __construct(private RitaMemory $mem, private string $system = 'ESKD') {}

    /** Условие строки → [[ключ, знак, значение], …]; неразборчивое → null. */
    public static function parse(string $cond): ?array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode(';', $cond)), fn($c) => $c !== '') as $c) {
            if (!preg_match('/^([a-z_]+)\s*(<=|>=|!=|=|<|>)\s*(\S.*)$/u', $c, $m)) return null;
            $out[] = [$m[1], $m[2], trim($m[3])];
        }
        return $out;
    }

    /** Выполнено ли условие при таком положении дел. */
    public static function holds(array $clauses, array $ctx): bool
    {
        foreach ($clauses as [$key, $op, $want]) {
            if (!array_key_exists($key, $ctx)) return false;
            $have = (string)$ctx[$key];
            if ($op === '=' || $op === '!=') {
                $in = in_array($have, array_map('trim', explode('|', $want)), true);
                if ($in !== ($op === '=')) return false;
                continue;
            }
            $a = self::number($have); $b = self::number($want);
            if ($a === null || $b === null) return false;
            if (!match ($op) { '<' => $a < $b, '>' => $a > $b, '<=' => $a <= $b, default => $a >= $b }) return false;
        }
        return true;
    }

    /**
     * Значение или правило по коду. Из подошедших — самое частное условие; при равенстве — сверенная строка, уверенная,
     * своя система раньше общей. → { code, value, unit, action, rule, standard, clause, sure, verified, conflict: [адреса] } или null.
     */
    public function pick(string $code, array $ctx): ?array
    {
        $found = $this->matching('code = ?', [$code], $ctx);
        // Код с другим разделителем («fit.profile_line.frame_value» и «fit.profile_line_frame_value») — то же имя, если
        // точного нет и двойник единственный (П-150, E-73).
        if ($found === [] && ($twin = $this->twin($code)) !== null) $found = $this->matching('code = ?', [$twin], $ctx);
        if ($found === []) return null;
        $best = $found[0];
        $conflict = []; $merged = [];
        // Ряд одного стандарта у разных исполнителей — части одного ряда (П-35, E-59): лучшая строка правит в своём диапазоне,
        // остальные продолжают его за краями (обрезанный ряд не обрывает расчёт, сетка внутри не меняется).
        $series = self::series((string)$best['value']);
        if ($series !== null) { $lo = min($series); $hi = max($series); }
        foreach (array_slice($found, 1) as $r) {
            if ($series !== null && $r['standard'] === $best['standard'] && $r['unit'] === $best['unit'] && ($more = self::series((string)$r['value'])) !== null) {
                $ext = array_filter($more, fn($v) => $v < $lo - 1e-9 || $v > $hi + 1e-9);
                if ($ext) { $series = array_values(array_unique([...$series, ...$ext], SORT_NUMERIC)); $merged[] = (string)$r['id']; }
                continue;
            }
            if ($r['_weight'] === $best['_weight'] && $r['value'] !== $best['value']) $conflict[] = (string)$r['id'];
        }
        $out = $this->answer($best) + ['conflict' => $conflict];
        if ($merged) { sort($series, SORT_NUMERIC); $out['value'] = implode(';', array_map(fn($v) => (string)(0 + $v), $series)); $out['merged'] = $merged; }
        return $out;
    }

    /** Все правила темы, действующие при таком положении дел: по одной строке на код. */
    public function rules(string $topic, array $ctx): array
    {
        $out = [];
        foreach ($this->matching('topic = ?', [$topic], $ctx) as $r)
            if ((string)$r['kind'] !== 'step') $out[(string)$r['code']] ??= $this->answer($r);
        return array_values($out);
    }

    /** Порядок операций алгоритма: шаги, условия которых выполнены; значения шагов — из той же базы. */
    public function plan(string $proc, array $ctx): array
    {
        $steps = $this->matching("kind = 'step' AND proc = ?", [$proc], $ctx);
        usort($steps, fn($a, $b) => (int)$a['step'] <=> (int)$b['step']);
        return array_map(fn($r) => ['step' => (int)$r['step'], 'needs' => $r['needs']] + $this->answer($r), $steps);
    }

    /**
     * Путь действий по заданию: шаги алгоритма, у каждого — значения нужных ему правил. Не хватает правила — шаг и весь путь
     * заблокированы, значение не подставляется. → { proc, ready, steps: […, values, missing], missing, unverified }.
     */
    public function route(string $proc, array $ctx): array
    {
        $steps = []; $missing = []; $unverified = []; $conflicts = [];
        foreach ($this->plan($proc, $ctx) as $s) {
            $s['values'] = []; $s['missing'] = [];
            $set = $this->closure(array_filter(explode(' ', (string)$s['needs'])), $ctx);
            $got = [];
            foreach ($set['codes'] as $code) $got[$code] = $this->pick($code, $ctx);
            // Взаимоисключающие варианты (связь conflicts между правилами одного шага): действует тот, чьё условие выполнено;
            // недействующий вариант — не «нет правила», а невыбранный; противоречие — только когда действуют оба (П-149, E-73).
            $alt = [];
            foreach ($set['conflicts'] as [$a, $b]) { $alt[$a][] = $b; $alt[$b][] = $a; }
            $s['conflicts'] = array_values(array_filter($set['conflicts'], fn($c) => ($got[$c[0]] ?? null) !== null && ($got[$c[1]] ?? null) !== null));
            array_push($conflicts, ...$s['conflicts']);
            foreach ($set['codes'] as $code) {
                $r = $got[$code];
                if ($r === null) {
                    if (array_filter($alt[$code] ?? [], fn($o) => ($got[$o] ?? null) !== null) !== []) continue;
                    $s['missing'][] = $code; $missing[$code] = true; continue;
                }
                $s['values'][$code] = $r;
                if (!$r['verified']) $unverified[$r['rule']] = true;
            }
            $steps[] = $s;
        }
        return ['proc' => $proc, 'ready' => $steps !== [] && $missing === [] && $conflicts === [], 'steps' => $steps, 'missing' => array_keys($missing),
            'conflicts' => $conflicts, 'unverified' => array_keys($unverified)];
    }

    /**
     * Какие правила действуют на самом деле: связи rita_rule_link при таком положении дел. requires добавляет правило,
     * overrides убирает заменённое, conflicts сообщается. → { codes: […], conflicts: [[код, код, почему], …] }.
     */
    public function closure(array $codes, array $ctx): array
    {
        $links = [];
        foreach ($this->mem->rows('SELECT from_code, relation, to_code, cond, why FROM rita_rule_link') as $l) {
            $c = self::parse((string)$l['cond']);
            if ($c !== null && self::holds($c, $ctx)) $links[(string)$l['from_code']][] = $l;
        }
        $seen = []; $queue = array_values($codes);
        while ($queue !== []) {
            $code = array_shift($queue);
            if (isset($seen[$code])) continue;
            $seen[$code] = true;
            foreach ($links[$code] ?? [] as $l) if ($l['relation'] === 'requires') $queue[] = (string)$l['to_code'];
        }
        $gone = []; $conflicts = [];
        foreach (array_keys($seen) as $code) foreach ($links[$code] ?? [] as $l) {
            if ($l['relation'] === 'overrides') $gone[(string)$l['to_code']] = true;
            if ($l['relation'] === 'conflicts' && isset($seen[$l['to_code']])) $conflicts[] = [$code, (string)$l['to_code'], (string)$l['why']];
        }
        return ['codes' => array_values(array_diff(array_keys($seen), array_keys($gone))), 'conflicts' => $conflicts];
    }

    /**
     * Судит значение по базе: ok — совпало со значением, рядом через «;» или диапазоном «от..до»; wrong — не совпало;
     * no_rule — правила нет, значит значение вне стандарта и считается неверным. → { verdict, want, rule, standard }.
     */
    public function check(string $code, string $value, array $ctx): array
    {
        $r = $this->pick($code, $ctx);
        if ($r === null) return ['verdict' => 'no_rule', 'want' => null, 'rule' => null, 'standard' => null];
        $want = (string)$r['value']; $ok = false;
        foreach (array_map('trim', explode(';', $want)) as $w) {
            if (preg_match('/^(-?[\d.]+)\.\.(-?[\d.]+)$/', $w, $m)) $ok = $ok || (is_numeric($value) && (float)$value >= (float)$m[1] && (float)$value <= (float)$m[2]);
            elseif (is_numeric($w) && is_numeric($value)) $ok = $ok || abs((float)$w - (float)$value) < 1e-9;
            else $ok = $ok || $w === $value;
        }
        return ['verdict' => $ok ? 'ok' : 'wrong', 'want' => $want, 'rule' => $r['rule'], 'standard' => $r['standard']];
    }

    /** Какие алгоритмы есть: чтобы выбирать их, а не помнить. */
    public function procedures(): array
    {
        return array_column($this->mem->rows("SELECT DISTINCT proc FROM rita_draw_rule WHERE kind = 'step' ORDER BY proc"), 'proc');
    }

    private function matching(string $where, array $args, array $ctx): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT * FROM rita_draw_rule WHERE $where AND system IN (?, 'BOTH')", [...$args, $this->system]) as $r) {
            $c = self::parse((string)$r['cond']);
            if ($c === null || !self::holds($c, $ctx)) continue;
            $r['_weight'] = count($c) * 100 + (int)$r['verified'] * 10 + (int)$r['sure'] * 5 + ($r['system'] === $this->system ? 1 : 0);
            $out[] = $r;
        }
        usort($out, fn($a, $b) => $b['_weight'] <=> $a['_weight'] ?: strcmp((string)$a['id'], (string)$b['id']));
        return $out;
    }

    private function answer(array $r): array
    {
        return ['code' => $r['code'], 'value' => $r['value'], 'unit' => $r['unit'], 'action' => $r['action'], 'rule' => $r['id'], 'standard' => $r['standard'],
            'clause' => $r['clause'], 'sure' => (int)$r['sure'] === 1, 'verified' => (int)$r['verified'] === 1];
    }

    /**
     * Тихие противоречия (П-35, E-59): один код при одном условии и одной системе — разные числа у разных строк. Ряды одного
     * стандарта не противоречат (pick продолжает лучший ряд за его края). → [[code, cond, system, rows: [id => value]], …].
     */
    public function conflicts(): array
    {
        $groups = [];
        foreach ($this->mem->rows("SELECT id, code, cond, system, value, unit, standard FROM rita_draw_rule WHERE code <> '' AND kind = 'value' ORDER BY id") as $r)
            if (is_numeric(strtok((string)$r['value'], ';.')) || preg_match('/^-?[\d.]+(\.\.|;)/', (string)$r['value'])) $groups[$r['code'] . '|' . $r['cond'] . '|' . $r['system']][] = $r;
        $out = [];
        foreach ($groups as $rows) {
            if (count(array_unique(array_column($rows, 'value'))) < 2) continue;
            $allSeries = true;
            foreach ($rows as $r) if (self::series((string)$r['value']) === null || $r['standard'] !== $rows[0]['standard'] || $r['unit'] !== $rows[0]['unit']) $allSeries = false;
            if ($allSeries) continue;
            $out[] = ['code' => $rows[0]['code'], 'cond' => $rows[0]['cond'], 'system' => $rows[0]['system'], 'rows' => array_column($rows, 'value', 'id')];
        }
        return $out;
    }

    private ?array $twins = null;
    private string $twinsGen = '';

    /** Единственный код базы с тем же именем при других разделителях; нет или не один — null. */
    private function twin(string $code): ?string
    {
        $norm = static fn(string $c): string => str_replace(['_', '-'], '.', mb_strtolower($c));
        $gen = method_exists($this->mem, 'tableGen') ? $this->mem->tableGen('rita_draw_rule') : '';
        if ($this->twins === null || $gen !== $this->twinsGen) {
            $this->twins = []; $this->twinsGen = $gen;
            foreach ($this->mem->rows("SELECT DISTINCT code FROM rita_draw_rule WHERE code <> ''") as $r) $this->twins[$norm((string)$r['code'])][] = (string)$r['code'];
        }
        $t = $this->twins[$norm($code)] ?? [];
        return count($t) === 1 && $t[0] !== $code ? $t[0] : null;
    }

    /** Числовой ряд «16;18;20» → [16, 18, 20]; не ряд (одно число, слова) → null. */
    private static function series(string $v): ?array
    {
        if (!str_contains($v, ';')) return null;
        $parts = array_map('trim', explode(';', $v));
        foreach ($parts as $p) if (!is_numeric($p)) return null;
        return array_map('floatval', $parts);
    }

    /** Масштаб «1:2» → 0.5, число → число. */
    private static function number(string $v): ?float
    {
        if (preg_match('/^(\d+(?:\.\d+)?):(\d+(?:\.\d+)?)$/', $v, $m) && (float)$m[2] > 0) return (float)$m[1] / (float)$m[2];
        return is_numeric($v) ? (float)$v : null;
    }
}
