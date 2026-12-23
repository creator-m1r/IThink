<?php
declare(strict_types=1);

/**
 * Проверка совместности инженерного задания rita-spec/1 до проектирования (том 13, раздел 3.2, шаг 4;
 * том 11, модуль 15): энергетические и геометрические противоречия и минимальный умный опрос заказчика.
 *
 * Числа норм (КПД, доля близости к пределу, ускорение свободного падения, число вопросов), названия проверок
 * и все русские фразы противоречий, советов и вопросов — строки SQL (rita_spec_check, rita_spec_ask,
 * rita_exec_param, rita_order). В PHP только порядок работы: какие величины сравнить и как сложить фразу.
 */
final class RitaSpecCheck
{
    public function __construct(private RitaMemory $mem) {}

    /** @var array{gen:string,checks:array<string,array<string,mixed>>,asks:list<array<string,mixed>>,g:float,limit:int}|null */
    private ?array $data = null;

    /** Данные проверок и вопросов, ускорение свободного падения и предел числа вопросов; кэш по поколению таблиц. */
    private function data(): void
    {
        $gen = $this->mem->tableGen('rita_spec_check') . '|' . $this->mem->tableGen('rita_spec_ask');
        if ($this->data !== null && $this->data['gen'] === $gen) return;
        $checks = [];
        try {
            foreach ($this->mem->rows('SELECT check_kind, n, norm, near, coeff, weight, a_concept, b_concept, conflict_ru, advise_ru, question_ru, choices_ru FROM rita_spec_check ORDER BY n') as $r)
                $checks[(string)$r['check_kind']] = $r;
        } catch (Throwable) { $checks = []; }
        $asks = [];
        try {
            foreach ($this->mem->rows('SELECT id, concept, need_csv, weight, question_ru, choices_ru FROM rita_spec_ask ORDER BY weight DESC, id') as $r)
                $asks[] = $r;
        } catch (Throwable) { $asks = []; }
        $g = 9.81;
        try {
            $row = $this->mem->row("SELECT num, den FROM rita_exec_param WHERE env = 'exec:earth_surface' AND sym = 'g'");
            if ($row !== null && (int)$row['den'] !== 0) $g = (int)$row['num'] / (int)$row['den'];
        } catch (Throwable) {}
        $limit = 2;
        try {
            $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'spec.ask' AND version = 1 AND key_name = 'limit'");
            if ($v !== null && is_numeric($v)) $limit = max(1, (int)$v);
        } catch (Throwable) {}
        $this->data = ['gen' => $gen, 'checks' => $checks, 'asks' => $asks, 'g' => $g, 'limit' => $limit];
    }

    /** Величина задания по понятию: точная цель, иначе самая строгая граница. null — не названа. */
    private static function pick(array $spec, string $concept): ?array
    {
        foreach ((array)($spec['targets'] ?? []) as $t) {
            if ((string)($t['concept'] ?? '') === $concept && is_numeric($t['val_si'] ?? null))
                return ['val' => (float)$t['val_si'], 'op' => '=='];
        }
        return self::pickLimit($spec, $concept);
    }

    /** Предел величины: самая строгая верхняя граница, иначе точная цель, иначе нижняя граница. null — не названа. */
    private static function pickLimit(array $spec, string $concept): ?array
    {
        $up = null; $low = null; $target = null;
        foreach ((array)($spec['targets'] ?? []) as $t) {
            if ((string)($t['concept'] ?? '') === $concept && is_numeric($t['val_si'] ?? null) && $target === null)
                $target = (float)$t['val_si'];
        }
        foreach ((array)($spec['bounds'] ?? []) as $b) {
            if ((string)($b['concept'] ?? '') !== $concept || !is_numeric($b['val_si'] ?? null)) continue;
            $v = (float)$b['val_si'];
            if ((string)($b['op'] ?? '') === '<=' && ($up === null || $v < $up)) $up = $v;
            elseif ((string)($b['op'] ?? '') === '>=' && ($low === null || $v > $low)) $low = $v;
        }
        if ($up !== null) return ['val' => $up, 'op' => '<='];
        if ($target !== null) return ['val' => $target, 'op' => '=='];
        return $low === null ? null : ['val' => $low, 'op' => '>='];
    }

    /** Только названная граница знака: <=' — верхний предел, '>=' — нижний. null — границы нет. */
    private static function pickBound(array $spec, string $concept, string $op): ?array
    {
        $v = null;
        foreach ((array)($spec['bounds'] ?? []) as $b) {
            if ((string)($b['concept'] ?? '') !== $concept || (string)($b['op'] ?? '') !== $op || !is_numeric($b['val_si'] ?? null)) continue;
            $x = (float)$b['val_si'];
            if ($v === null || ($op === '<=' ? $x < $v : $x > $v)) $v = $x;
        }
        return $v === null ? null : ['val' => $v, 'op' => $op];
    }

    /** Названные понятия задания: цели и границы. */
    private static function present(array $spec): array
    {
        $set = [];
        foreach ((array)($spec['targets'] ?? []) as $t) $set[(string)($t['concept'] ?? '')] = true;
        foreach ((array)($spec['bounds'] ?? []) as $b) $set[(string)($b['concept'] ?? '')] = true;
        return $set;
    }

    /** Угол естественного откоса рабочего вещества из свойств (град) или null. */
    private static function repose(array $spec): ?float
    {
        $rp = $spec['substance_props']['repose_angle'] ?? null;
        return is_array($rp) && is_numeric($rp['val'] ?? null) ? (float)$rp['val'] : null;
    }

    /** Число человеку: до двух знаков, запятая, без хвостовых нулей. */
    private static function num(float $v): string
    {
        $s = rtrim(rtrim(number_format(round($v, 2), 2, '.', ''), '0'), '.');
        if ($s === '' || $s === '-0') $s = '0';
        return str_replace('.', ',', $s);
    }

    /** Подстановка величин в фразу-образец из SQL: {ключ} → число. */
    private static function fill(string $phrase, array $vars): string
    {
        $map = [];
        foreach ($vars as $k => $v) $map['{' . $k . '}'] = is_string($v) ? $v : self::num((float)$v);
        return strtr($phrase, $map);
    }

    /** Варианты ответа из строки данных, разделённые точкой с запятой. */
    private static function choices(string $csv): array
    {
        return array_values(array_filter(array_map('trim', explode(';', $csv)), static fn($x) => $x !== ''));
    }

    /** Запись противоречия: вид проверки, понятие, русская фраза и инженерный совет из данных. */
    private function conflict(array $rule, array $vars): array
    {
        return ['kind' => (string)$rule['check_kind'], 'severity' => 'conflict', 'hard' => true,
            'concept' => (string)$rule['a_concept'], 'text' => self::fill((string)$rule['conflict_ru'], $vars),
            'advise' => (string)$rule['advise_ru']];
    }

    /** Запись уточняющего вопроса: вид, вес для порядка, фраза и готовые варианты из данных. */
    private function question(array $rule, array $vars): array
    {
        return ['kind' => (string)$rule['check_kind'], 'severity' => 'question', 'concept' => (string)$rule['a_concept'],
            'weight' => (float)$rule['weight'], 'text' => self::fill((string)$rule['question_ru'], $vars),
            'choices' => self::choices((string)($rule['choices_ru'] ?? ''))];
    }

    /**
     * Проверить ТЗ: энергетические и геометрические противоречия и вопросы по отсутствующим важным величинам.
     * @return array{conflicts:list<array<string,mixed>>,questions:list<array<string,mixed>>}
     */
    public function audit(array $spec): array
    {
        $this->data();
        $conflicts = [];
        $questions = [];
        $by = $this->data['checks'];

        $h = self::pick($spec, 'obj:lift_height');
        $l = self::pickLimit($spec, 'obj:length');
        if ($h !== null && $l !== null && $l['val'] > 0) {
            if ($h['val'] > $l['val'] + 1e-9) {
                // Высота подъёма не может быть больше длины наклонной трассы.
                if (isset($by['geom.height_length'])) $conflicts[] = $this->conflict($by['geom.height_length'], ['h' => $h['val'], 'l' => $l['val']]);
            } else {
                // Угол наклона arcsin(H/L) против угла естественного откоса: наклон считается по названной границе длины.
                $repose = self::repose($spec);
                $rule = $by['geom.slope'] ?? null;
                $lb = self::pickBound($spec, 'obj:length', '<=');
                if ($repose !== null && $rule !== null && $lb !== null && $lb['val'] > 0) {
                    $angle = rad2deg(asin(min(1.0, $h['val'] / $lb['val'])));
                    if ($angle > $repose + 1e-9) $conflicts[] = $this->conflict($rule, ['angle' => round($angle, 1), 'repose' => $repose]);
                    elseif ($angle >= (float)$rule['near'] * $repose) $questions[] = $this->question($rule, ['angle' => round($angle, 1), 'repose' => $repose]);
                }
            }
        }

        // Полезная мощность подъёма не больше доли КПД от мощности привода (закон сохранения энергии).
        $mdot = self::pick($spec, 'obj:mass_flow');
        $p = self::pick($spec, 'obj:power');
        $rule = $by['energy.hoist'] ?? null;
        if ($mdot !== null && $h !== null && $p !== null && $rule !== null) {
            $need = $mdot['val'] * $this->data['g'] * $h['val'];
            $have = (float)$rule['coeff'] * $p['val'];
            if ($need > $have + 1e-9)
                $conflicts[] = $this->conflict($rule, ['need' => $need, 'have' => $have, 'p' => $p['val'], 'eta' => (float)$rule['coeff']]);
        }

        // Минимальный умный опрос: вопросы по отсутствующим величинам, важным для конструкции, по весу.
        $set = self::present($spec);
        foreach ($this->data['asks'] as $a) {
            $concept = (string)$a['concept'];
            if ($concept === '' || isset($set[$concept])) continue;
            $needs = array_values(array_filter(array_map('trim', explode('|', (string)$a['need_csv'])), static fn($x) => $x !== ''));
            if ($needs === []) continue;
            $ok = true;
            foreach ($needs as $need) if (!isset($set[$need])) { $ok = false; break; }
            if (!$ok) continue;
            $questions[] = ['kind' => 'ask.' . (string)$a['id'], 'severity' => 'question', 'concept' => $concept,
                'weight' => (float)$a['weight'], 'text' => (string)$a['question_ru'], 'choices' => self::choices((string)$a['choices_ru'])];
        }
        usort($questions, static fn(array $x, array $y) => ($y['weight'] <=> $x['weight']) ?: strcmp((string)$x['concept'], (string)$y['concept']));
        $questions = array_slice($questions, 0, $this->data['limit']);

        return ['conflicts' => $conflicts, 'questions' => $questions];
    }
}
