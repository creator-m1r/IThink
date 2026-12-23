<?php
declare(strict_types=1);

/**
 * Размышление (Rita/docs/20-PHP-BRAIN.md, раздел 6.12): «Что ты думаешь о дружбе?», «Порассуждай о времени»,
 * «В чём смысл жизни?». Рита не пересказывает статью, а думает о понятии несколькими линиями по картине мира и
 * собирает из них мысль — от сути к тому, что близко ей самой, и вопросу к собеседнику:
 *
 *   essence  — суть (rita_essence essential);
 *   needs    — без чего понятия не бывает (needs);
 *   gives    — что оно даёт (gives, у вещей — назначение used_for);
 *   opposite — противоположность (opposite_of);
 *   cause    — откуда берётся и к чему ведёт (события rita_event и причины rita_causal);
 *   place    — место в единой картине мира;
 *   analogy  — на что похоже: понятие из колец близости с теми же «нужно» и «даёт»;
 *   structure — из чего состоит (первый шаг разбора, RitaDecompose);
 *   weak     — где у него тонко (главное слабое место, RitaWeakness);
 *   law      — с какими величинами связана (закон, rita_law); example — значения из справочника; cycle — что до и после;
 *   value    — что в нём близко ценностям Риты: ближайшая её ценность по кольцам (дружба → доверие → честность);
 *   thought  — её собственная мысль (rita_essence thought), каждый раз следующая.
 *
 * Порядок линий — данные (rita_order reflect.lines), сколько линий — глубина размышлений (RitaDepth: lines, ring).
 * Сказанное о теме (rita_wm told:<тема>) второй раз не говорится: повторный вопрос продолжает мысль, а не повторяет её.
 * Все линии кончились — Рита честно говорит, что пока додумала, и спрашивает мнение собеседника.
 */
final class RitaReflect
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaRings $rings, private RitaTrace $trace) {}

    /** Строение и слабые места — из своих модулей: размышление ходит по всему двойнику мира, а не только по смыслу. */
    private function decompose(): RitaDecompose { return new RitaDecompose($this->mem, $this->world, $this->trace); }
    private function weakness(): RitaWeakness { return new RitaWeakness($this->mem, $this->world, $this->trace); }

    /**
     * @param list<string> $told уже сказанное о теме (виды утверждений)
     * @return list<array<string, mixed>> утверждения; пусто — о понятии нечего думать (его нет в картине мира)
     */
    public function run(string $topic, array $told, int $lines, int $ring, int $times): array
    {
        if ($this->world->concept($topic) === null) return [];
        $order = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'reflect.lines' AND version = 1 ORDER BY n"), 'key_name');
        $out = []; $used = [];
        foreach ($order as $line) {
            if (count($out) >= $lines) break;
            if (in_array('reflect_' . $line, $told, true)) continue;
            $c = $this->line((string)$line, $topic, $ring, $times);
            if ($c === null) continue;
            $c['values']['line'] = 'reflect_' . $line;
            $out[] = $c; $used[] = $line;
        }
        $this->trace->step('mind', 'mind.reflect@1', $used === [] ? 'новых линий мысли нет' : 'линии: ' . implode(', ', $used));
        if ($out === []) return [self::claim('reflect_done', ['theme' => $topic], [], 'known')];
        $out[] = self::claim('reflect_ask', ['theme' => $topic], [], 'known');
        return $out;
    }

    private function line(string $line, string $t, int $ring, int $times): ?array
    {
        switch ($line) {
            case 'essence':
                // Своих признаков сути может не быть, даже если есть факты: тогда — суть ближайших родов.
                $rows = $this->world->essence($t);
                foreach (array_slice($this->world->genera($t), 0, 2) as $g) $rows = array_merge($rows, $this->mem->rows("SELECT * FROM rita_essence WHERE concept = ? AND kind = 'essential' ORDER BY n", [$g]));
                foreach ($rows as $e) if ($e['kind'] === 'essential') {
                    if ($e['concept'] === $t) return self::claim('reflect_essence', ['theme' => $t], ['note' => (string)$e['note_ru']], 'known', ["rita_essence:{$t}#{$e['n']}"]);
                    // Своей сути нет — суть рода: «Кошка — это животное, а животное — живой организм…».
                    return self::claim('reflect_essence_genus', ['theme' => $t, 'genus' => (string)$e['concept']], ['note' => (string)$e['note_ru']], 'derived',
                        ["rita_relation:{$t}|is_a|{$e['concept']}", "rita_essence:{$e['concept']}#{$e['n']}"]);
                }
                return null;
            case 'needs':
            case 'gives':
            case 'opposite':
                $rel = ['needs' => 'needs', 'gives' => 'gives', 'opposite' => 'opposite_of'][$line];
                $items = array_column($this->world->relations($t, $rel), 'obj');
                // У вещей «что даёт» — их назначение: «стол даёт возможность работать» скажется как used_for.
                if ($items === [] && $line === 'gives') {
                    $acts = array_column($this->world->relations($t, 'used_for'), 'obj');
                    return $acts === [] ? null : self::claim('reflect_use', ['theme' => $t, 'items' => array_slice($acts, 0, 3)], [], 'known');
                }
                if ($items === []) return null;
                return self::claim('reflect_' . $line, ['theme' => $t, 'items' => array_slice($items, 0, 3)], [], 'known',
                    array_map(fn($o) => "rita_relation:{$t}|{$rel}|{$o}", array_slice($items, 0, 3)));
            case 'cause':
                foreach ($this->world->eventsOf($t, false) as $e) {
                    if ($this->world->subjOf($e['id']) !== $t) continue;
                    $causes = $this->world->causes($e['id']);
                    if ($causes !== []) return self::claim('whence', ['theme' => $t], ['effect' => ['ev' => $e['id'], 'theme' => $t, 'tense' => 'pres'],
                        'causes' => array_map(fn($c) => ['ev' => $c, 'theme' => null, 'tense' => 'pres'], array_slice($causes, 0, 2))], 'known',
                        array_map(fn($c) => "rita_causal:{$c}|{$e['id']}", $causes));
                    $effs = $this->world->effects($e['id']);
                    if ($effs !== []) return self::claim('effects', ['theme' => $t], ['cause' => ['ev' => $e['id'], 'theme' => $t, 'tense' => 'pres'],
                        'effects' => array_map(fn($x) => ['ev' => $x, 'theme' => null, 'tense' => 'pres', 'inv' => true], array_slice($effs, 0, 2))], 'known');
                }
                return null;
            case 'structure':
                // Из чего состоит — первый шаг разбора: «Стол — из столешницы и ножек».
                $d = $this->decompose()->run($t, 1);
                $st = $d['steps'][0] ?? null;
                if ($st === null || $st['rel'] === 'made_of_any') return null;
                return self::claim('decomp_step', ['theme' => $t, 'wholes' => [$t], 'items' => $st['items']], ['qty' => array_map(fn($q) => $q ?? 1, $st['qty'])], 'known',
                    array_map(fn($i) => "rita_relation:{$t}|{$st['rel']}|{$i}", $st['items']));
            case 'weak':
                // Где тонко — главное слабое место (своё или рода).
                $w = $this->weakness()->run($t)[0] ?? null;
                if ($w === null) return null;
                $qty = null;
                foreach ($this->world->relations($w['owner'], 'has_part') as $r) if ($r['obj'] === $w['part']) $qty = $r['qty'];
                return self::claim($w['genus'] && $w['part'] === '' ? 'weak_genus' : 'weak_main', ['theme' => $t, 'where' => $w['where'], 'failure' => $w['failure']],
                    ['note' => $w['note'], 'count' => [($qty ?? 1) > 1 ? 2 : 1, 1]], 'known', [$w['addr']]);
            case 'law':
                // С чем связана величина: закон, в который она входит (rita_law_term) — «связь силы с массой и ускорением».
                $law = $this->mem->row("SELECT l.* FROM rita_law l JOIN rita_law_term t ON t.law = l.id WHERE t.concept = ? AND NOT EXISTS (SELECT 1 FROM rita_law_term k JOIN rita_order o ON o.key_name = k.concept AND o.tbl = 'calc.const' WHERE k.law = l.id) ORDER BY t.n, l.id", [$t])
                    ?? $this->mem->row('SELECT l.* FROM rita_law l JOIN rita_law_term t ON t.law = l.id WHERE t.concept = ? ORDER BY t.n, l.id', [$t]);
                if ($law === null) return null;
                $others = array_column($this->mem->rows('SELECT concept FROM rita_law_term WHERE law = ? AND concept <> ? ORDER BY n', [$law['id'], $t]), 'concept');
                $this->trace->read("rita_law:{$law['id']}");
                return self::claim('reflect_law', ['theme' => $t, 'items' => $others], ['note' => (string)$law['note_ru'], 'name' => (string)$law['name_ru']], 'known', ["rita_law:{$law['id']}"]);
            case 'example':
                // Величина на примерах из справочника: «плотность воды — 1000 кг/м³, а плотность железа — 7870 кг/м³».
                $head = (string)($this->world->concept($t)['head'] ?? '');
                $ex = [];
                foreach ($this->mem->rows('SELECT * FROM rita_measure ORDER BY concept, param') as $m) {
                    $words = preg_split('/\s+/u', mb_strtolower(trim((string)$m['title_ru']))) ?: [];
                    $owner = (string)($this->world->concept((string)$m['concept'])['head'] ?? '');
                    // Владелец уже в заголовке — в любой форме («плотность воздуха» и «воздух»): по основе, иначе «воздуха воздуха».
                    $ownStem = mb_substr(mb_strtolower($owner), 0, max(3, mb_strlen($owner) - 1));
                    if (($words[0] ?? '') !== $head || count($words) > 2 || $owner === '' || array_filter($words, fn($w) => str_starts_with($w, $ownStem)) !== []) continue;
                    $ex[] = $m;
                }
                // Пример понятный: сначала владельцы с простым именем без уточнений («вода», «железо»), затем остальные.
                $plain = fn($m) => trim((string)($this->world->concept((string)$m['concept'])['mods'] ?? '')) === '' ? 0 : 1;
                usort($ex, fn($a, $b) => $plain($a) <=> $plain($b));
                // Два разных владельца: две строки одного вещества («кипение алюминия» из двух источников) — не пример сравнения.
                $byOwner = []; foreach ($ex as $m) $byOwner[(string)$m['concept']] ??= $m;
                $ex = array_slice(array_values($byOwner), 0, 2);
                if (count($ex) < 2) return null;
                return self::claim('reflect_example', ['a' => (string)$ex[0]['concept'], 'b' => (string)$ex[1]['concept']], [
                    'title_a' => (string)$ex[0]['title_ru'], 'va' => RitaMeasure::text((int)$ex[0]['num'], (int)$ex[0]['den']), 'ua' => (string)$ex[0]['unit'],
                    'title_b' => (string)$ex[1]['title_ru'], 'vb' => RitaMeasure::text((int)$ex[1]['num'], (int)$ex[1]['den']), 'ub' => (string)$ex[1]['unit']], 'known',
                    ["rita_measure:{$ex[0]['concept']}|{$ex[0]['param']}", "rita_measure:{$ex[1]['concept']}|{$ex[1]['param']}"]);
            case 'cycle':
                // Что за чем следует (next): «За зимой идёт весна, а перед зимой — осень».
                $next = $this->world->relations($t, 'next')[0]['obj'] ?? null;
                $prev = $this->mem->value("SELECT subj FROM rita_relation WHERE rel = 'next' AND obj = ? ORDER BY n, subj", [$t]);
                if ($next === null && $prev === null) return null;
                return self::claim($next !== null ? 'reflect_cycle' : 'reflect_cycle_prev', ['theme' => $t, 'next' => $next, 'prev' => $prev], [], 'known');
            case 'place':
                $pl = $this->world->place($t);
                $sphere = $pl['spheres'][0] ?? null;
                if ($sphere === null || $sphere === 'obj:world') return null;
                return self::claim('world_place_pn', ['theme' => $t, 'sphere' => $sphere, 'root' => 'obj:world'], [], 'known');
            case 'analogy':
                $skip = array_merge(array_column($this->world->relations($t, 'opposite_of'), 'obj'), $this->world->genera($t));
                $a = $this->rings->analogy($t, ['needs', 'gives'], $skip);
                if ($a === null) return null;
                return self::claim('reflect_analogy', ['theme' => $t, 'other' => $a[0], 'items' => array_slice($a[1], 0, 2)], [], 'derived');
            case 'value':
                $mine = array_column($this->world->relations(RitaThink::SELF, 'values'), 'obj');
                $hit = $this->rings->nearest($t, fn($c) => in_array($c, $mine, true), $ring);
                if ($hit === null) return null;
                return self::claim('reflect_value', ['theme' => $t, 'value' => $hit[0]], ['path' => $hit[1]], 'derived', ['rings:' . implode('>', $hit[1])]);
            case 'thought':
                $th = array_values(array_filter($this->world->essence($t), fn($e) => $e['kind'] === 'thought' && $e['concept'] === $t));
                if ($th === []) return null;
                $e = $th[$times % count($th)];
                return self::claim('reflect_thought', ['theme' => $t], ['note' => (string)$e['note_ru']], 'known', ["rita_essence:{$t}#{$e['n']}"]);
        }
        return null;
    }

    private static function claim(string $kind, array $roles, array $values, string $status, array $proof = []): array
    {
        return ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => $proof];
    }
}
