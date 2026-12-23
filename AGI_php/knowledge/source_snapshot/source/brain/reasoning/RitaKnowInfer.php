<?php
declare(strict_types=1);

/**
 * Вывод и сверка по базе знаний из прочитанного (Rita/docs/78-KNOWLEDGE-SORT.md, раздел 9; D-395p, E-114). Разложенное
 * знание — не только хранится: из него по правилам выводится новое, а источники сверяются между собой.
 *
 * Сверка (reconcile): свойство, у которого значение одно (год и место рождения и смерти — rita_order know.single),
 *   названо в двух источниках по-разному — запись противоречия; одно утверждение сказано с отрицанием и без — тоже.
 *   Одинаковое утверждение в разных источниках — связь согласия (agrees). Противоречие не решается молча: оба
 *   значения остаются, вывод из спорного свойства не делается.
 * Вывод (infer): правила ступени infer таблицы rita_know_rule — условие (какие свойства или связи есть у сущности) и
 *   расчёт: span — сколько лет прожил (между рождением и смертью, без нулевого года), century — век по году рождения,
 *   domain — область знаний лица по области его открытий. Выведенное пишется свойством с правилом-основанием и
 *   источником infer; при каждом прогоне пересчитывается целиком — тот же вход даёт тот же вывод.
 * Отношение двух лиц во времени (together) — трёхзначное: современники, не современники, неизвестно (нет годов).
 */
final class RitaKnowInfer
{
    public const SOURCE = 'infer';

    public function __construct(private RitaMemory $mem) {}

    private function pairs(string $s): array
    {
        $o = [];
        foreach (array_filter(array_map('trim', explode(';', $s)), fn($p) => $p !== '') as $p) { [$k, $v] = array_pad(explode('=', $p, 2), 2, ''); $o[trim($k)] = trim($v); }
        return $o;
    }

    /** Сверить источники и вывести новое. → {conflicts, agrees, inferred} */
    public function run(): array
    {
        $conflicts = $this->reconcile();
        $this->mem->exec('DELETE FROM rita_know_prop WHERE source = ?', [self::SOURCE]);
        $disputed = [];
        foreach ($this->mem->rows("SELECT subject, attr FROM rita_know_conflict WHERE kind = 'prop'") as $c) $disputed[$c['subject']][$c['attr']] = true;
        $n = 0;
        foreach ($this->mem->rows("SELECT * FROM rita_know_rule WHERE stage = 'infer' AND active = 1 ORDER BY n") as $r) {
            $cond = $this->pairs((string)$r['cond']); $make = $this->pairs((string)$r['make']);
            $need = array_filter(explode(',', (string)($cond['has'] ?? '')));
            $ents = isset($cond['link'])
                ? array_column($this->mem->rows('SELECT DISTINCT a FROM rita_know_link WHERE rel IN (' . implode(',', array_fill(0, count(explode('|', $cond['link'])), '?')) . ') ORDER BY a', explode('|', $cond['link'])), 'a')
                : array_column($this->mem->rows('SELECT DISTINCT entity FROM rita_know_prop WHERE attr = ? AND source <> ? ORDER BY entity', [$need[0] ?? '', self::SOURCE]), 'entity');
            foreach ($ents as $id) {
                $have = [];
                foreach ($this->mem->rows('SELECT attr, y_from FROM rita_know_prop WHERE entity = ? AND y_from IS NOT NULL AND source <> ?', [$id, self::SOURCE]) as $p) $have[(string)$p['attr']] = (int)$p['y_from'];
                // Спорное или отсутствующее свойство — вывода нет.
                foreach ($need as $a) if (!isset($have[$a]) || isset($disputed[$id][$a])) continue 2;
                foreach ($this->calc((string)($make['calc'] ?? ''), (string)$id, $have, $cond) as [$value, $ref, $from, $to]) {
                    $this->mem->exec('REPLACE INTO rita_know_prop (entity, attr, value, ref, y_from, y_to, fact, rule, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [$id, $make['attr'], $value, $ref, $from, $to, -1, (string)$r['id'], self::SOURCE]);
                    $n++;
                }
            }
        }
        return ['conflicts' => $conflicts, 'agrees' => (int)$this->mem->value("SELECT COUNT(*) FROM rita_know_link WHERE rel = 'agrees'"), 'inferred' => $n, 'known' => $this->world()];
    }

    /** Основа слова для сравнения названий: без двух последних букв, не короче трёх («выталкивающей» и «выталкивающая» — одно). */
    private static function stem(string $w): string { return mb_substr($w, 0, max(3, mb_strlen($w) - 2)); }

    private static function wordsOf(string $s): array
    {
        return preg_split('/[^\p{L}\p{N}]+/u', str_replace(mb_chr(0x451), mb_chr(0x435), mb_strtolower($s)), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    /**
     * Сверка идей с законами картины мира (rita_law): прочитанная идея — это известный закон или новое знание.
     * Правила ступени law: name — название идеи совпало с названием закона; terms — все слова названия идеи, кроме
     * родового («закон»), есть в названии или формулировке закона; author — в названии или формулировке закона есть
     * имя того, кто открыл идею. Связь same_as ставится, только когда закон один: по названию; иначе по словам, а
     * если подошло несколько — по словам и автору. Одноимённые строки закона из разных ветвей — один закон.
     * Идея без известного закона помечается новой (ось world: new), с законом — известной (known). → число узнанных
     */
    private function world(): int
    {
        $this->mem->exec("DELETE FROM rita_know_link WHERE rel = 'same_as' AND source = ?", [self::SOURCE]);
        $this->mem->exec("DELETE FROM rita_know_sort WHERE axis = 'world' AND source = ?", [self::SOURCE]);
        $rules = array_column($this->mem->rows("SELECT id, make FROM rita_know_rule WHERE stage = 'law' AND active = 1 ORDER BY n"), 'id', 'make');
        if ($rules === []) return 0;
        $laws = [];
        foreach ($this->mem->rows('SELECT id, name_ru, note_ru FROM rita_law ORDER BY id') as $l) {
            $name = implode(' ', self::wordsOf((string)$l['name_ru']));
            $laws[$name] ??= ['id' => (string)$l['id'], 'name' => $name, 'stems' => []];
            foreach (self::wordsOf($l['name_ru'] . ' ' . $l['note_ru']) as $w) $laws[$name]['stems'][self::stem($w)] = true;
        }
        $known = 0;
        foreach ($this->mem->rows("SELECT DISTINCT e.id, e.label, e.scope FROM rita_know_entity e JOIN rita_know_link l ON l.b = e.id AND l.rel IN ('discovered', 'created') WHERE e.kind = 'idea' ORDER BY e.id") as $e) {
            // Открытое — само понятие картины мира («радий»): оно известно как понятие, с законами не сверяется.
            if ($e['scope'] === 'concept') { $this->mem->exec('REPLACE INTO rita_know_sort (item, axis, value, basis, rule, source) VALUES (?, ?, ?, ?, ?, ?)', [(string)$e['id'], 'world', 'known', (string)$e['id'], 'world.concept', self::SOURCE]); continue; }
            $words = self::wordsOf((string)$e['label']);
            $genus = array_map(fn($v) => self::stem((string)$v), array_merge(...array_map(fn($p) => self::wordsOf((string)$this->mem->value('SELECT label FROM rita_know_entity WHERE id = ?', [$p['value']])), $this->mem->rows("SELECT value FROM rita_know_prop WHERE entity = ? AND attr = 'is_a'", [$e['id']])) ?: [[]]));
            $terms = array_values(array_filter(array_map(fn($w) => self::stem($w), $words), fn($s) => !in_array($s, $genus, true)));
            $authors = [];
            foreach ($this->mem->rows("SELECT DISTINCT n.label FROM rita_know_link l JOIN rita_know_entity n ON n.id = l.a WHERE l.b = ? AND l.rel IN ('discovered', 'created')", [$e['id']]) as $a) { $w = self::wordsOf((string)$a['label']); $authors[] = self::stem((string)end($w)); }
            $name = implode(' ', $words);
            $hit = null; $rule = '';
            if (isset($rules['by=name'], $laws[$name])) { $hit = $laws[$name]; $rule = $rules['by=name']; }
            elseif ($terms !== [] && isset($rules['by=terms'])) {
                $c = array_values(array_filter($laws, fn($l) => array_diff_key(array_flip($terms), $l['stems']) === []));
                if (count($c) > 1 && isset($rules['by=author'])) { $c = array_values(array_filter($c, fn($l) => array_intersect_key(array_flip($authors), $l['stems']) !== [])); $rule = $rules['by=author']; } else $rule = $rules['by=terms'];
                if (count($c) === 1) $hit = $c[0];
            }
            if ($hit !== null) { $this->mem->exec('REPLACE INTO rita_know_link (a, rel, b, rule, source) VALUES (?, ?, ?, ?, ?)', [(string)$e['id'], 'same_as', $hit['id'], $rule, self::SOURCE]); $known++; }
            $this->mem->exec('REPLACE INTO rita_know_sort (item, axis, value, basis, rule, source) VALUES (?, ?, ?, ?, ?, ?)', [(string)$e['id'], 'world', $hit !== null ? 'known' : 'new', $hit['id'] ?? '', $hit !== null ? $rule : 'law.none', self::SOURCE]);
        }
        return $known;
    }

    /** Расчёт правила вывода. → [[значение, ссылка, год от, год до]] */
    private function calc(string $calc, string $id, array $have, array $cond): array
    {
        switch ($calc) {
            case 'span':
                [$b, $d] = [$have['born'], $have['died']];
                if ($d < $b) return [];
                return [[(string)($d - $b - ($b < 0 && $d > 0 ? 1 : 0)), '', $b, $d]];   // нулевого года нет
            case 'century':
                [$from, $to] = self::centurySpan($have['born']);
                return [[(string)self::century($have['born']), '', $from, $to]];
            case 'domain':
                $out = [];
                foreach ($this->mem->rows("SELECT DISTINCT s.value, l.b FROM rita_know_link l JOIN rita_know_sort s ON s.item = l.b AND s.axis = 'domain' WHERE l.a = ? AND l.rel IN (" . implode(',', array_fill(0, count(explode('|', (string)$cond['link'])), '?')) . ') ORDER BY s.value, l.b',
                    [$id, ...explode('|', (string)$cond['link'])]) as $x) $out[(string)$x['value']] ??= [(string)$x['value'], (string)$x['b'], null, null];
                return array_values($out);
        }
        return [];
    }

    /** Век года: 1643 → 17, −287 → −3. */
    public static function century(int $year): int { return $year > 0 ? intdiv($year - 1, 100) + 1 : -(intdiv(-$year - 1, 100) + 1); }

    /** Годы века. → [от, до] */
    public static function centurySpan(int $year): array
    {
        $c = self::century($year);
        return $c > 0 ? [($c - 1) * 100 + 1, $c * 100] : [$c * 100, ($c + 1) * 100 - 1];
    }

    /** Сверка источников: противоречия свойств и утверждений, согласие утверждений. → число противоречий */
    private function reconcile(): int
    {
        $this->mem->exec('DELETE FROM rita_know_conflict WHERE 1 = 1');
        $this->mem->exec("DELETE FROM rita_know_link WHERE rel = 'agrees'");
        $single = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'know.single' AND version = 1 ORDER BY n"), 'key_name');
        $n = 0;
        if ($single !== []) {
            $rows = $this->mem->rows('SELECT entity, attr, value, source FROM rita_know_prop WHERE source <> ? AND attr IN (' . implode(',', array_fill(0, count($single), '?')) . ') ORDER BY entity, attr, source, value', [self::SOURCE, ...$single]);
            $by = [];
            foreach ($rows as $r) $by[$r['entity'] . '|' . $r['attr']][(string)$r['value']] ??= (string)$r['source'];
            foreach ($by as $key => $vals) {
                if (count($vals) < 2) continue;
                [$ent, $attr] = explode('|', $key, 2);
                $v = array_keys($vals);
                for ($i = 1; $i < count($v); $i++) {
                    $this->mem->exec('REPLACE INTO rita_know_conflict (id, kind, subject, attr, a_value, a_source, b_value, b_source, rule) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', ["kx:{$ent}:{$attr}:{$i}", 'prop', $ent, $attr, $v[0], $vals[$v[0]], $v[$i], $vals[$v[$i]], 'conflict.single']);
                    $n++;
                }
            }
        }
        // Утверждения: то же содержание в другом источнике — согласие; то же с другим знаком — противоречие.
        $st = $this->mem->rows("SELECT id, source, subj, act, obj, neg FROM rita_know_statement WHERE subj <> '' ORDER BY source, n");
        foreach ($st as $i => $a) foreach ($st as $j => $b) {
            if ($j <= $i || $a['source'] === $b['source'] || [$a['subj'], $a['act'], $a['obj']] !== [$b['subj'], $b['act'], $b['obj']]) continue;
            if ((int)$a['neg'] === (int)$b['neg']) $this->mem->exec('REPLACE INTO rita_know_link (a, rel, b, rule, source) VALUES (?, ?, ?, ?, ?)', [(string)$a['id'], 'agrees', (string)$b['id'], 'agree.statement', self::SOURCE]);
            else { $this->mem->exec('REPLACE INTO rita_know_conflict (id, kind, subject, attr, a_value, a_source, b_value, b_source, rule) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', ['kx:' . $a['id'] . ':' . $b['id'], 'statement', (string)$a['id'], 'neg', (string)$a['neg'], (string)$a['source'], (string)$b['neg'], (string)$b['source'], 'conflict.neg']); $n++; }
        }
        return $n;
    }

    /**
     * Жили ли двое в одно время. → {answer: yes | no | unknown, a: [от, до], b: [от, до], missing: [сущность: свойство]}
     * Решается и при неполных годах: если один умер раньше, чем другой родился, — не современники.
     */
    public function together(string $a, string $b): array
    {
        $disputed = [];
        $life = function (string $id) use (&$disputed): array {
            $p = array_column($this->mem->rows("SELECT attr, y_from FROM rita_know_prop WHERE entity = ? AND attr IN ('born', 'died') AND y_from IS NOT NULL AND source <> ? ORDER BY source", [$id, self::SOURCE]), 'y_from', 'attr');
            foreach ($this->mem->rows("SELECT DISTINCT attr FROM rita_know_conflict WHERE kind = 'prop' AND subject = ? AND attr IN ('born', 'died')", [$id]) as $c) {
                unset($p[$c['attr']]);
                $disputed[] = [$id, (string)$c['attr']];
            }
            return [isset($p['born']) ? (int)$p['born'] : null, isset($p['died']) ? (int)$p['died'] : null];
        };
        [$la, $lb] = [$life($a), $life($b)];
        $invalid = [];
        foreach ([[$a, $la], [$b, $lb]] as [$id, $l]) {
            if ($l[0] !== null && $l[1] !== null && $l[0] > $l[1]) $invalid[] = $id;
        }
        $missing = [];
        foreach ([[$a, $la], [$b, $lb]] as [$id, $l]) foreach (['born', 'died'] as $k => $attr) if ($l[$k] === null) $missing[] = [$id, $attr];
        $answer = 'unknown';
        if ($invalid !== []) $answer = 'unknown';
        elseif (($la[1] !== null && $lb[0] !== null && $lb[0] > $la[1]) || ($lb[1] !== null && $la[0] !== null && $la[0] > $lb[1])) $answer = 'no';
        elseif ($missing === []) $answer = 'yes';
        // Год рождения одного лежит внутри полных лет жизни другого — пересечение есть и без года смерти.
        elseif (($la[0] !== null && $la[1] !== null && $lb[0] !== null && $lb[0] >= $la[0] && $lb[0] <= $la[1]) || ($lb[0] !== null && $lb[1] !== null && $la[0] !== null && $la[0] >= $lb[0] && $la[0] <= $lb[1])) $answer = 'yes';
        return ['answer' => $answer, 'a' => $la, 'b' => $lb, 'missing' => $missing, 'disputed' => $disputed, 'invalid' => $invalid];
    }
}
