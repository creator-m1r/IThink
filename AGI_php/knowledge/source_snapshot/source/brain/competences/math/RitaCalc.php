<?php
declare(strict_types=1);

/**
 * Вычисление по закону (Rita/docs/25-MIND.md, раздел 4.13): «Какое давление, если сила 100 Н, а площадь 2 м²?».
 *
 *   1. данные — величины с числом и единицей: слово величины (или имя с зависимым — «сила тока»), затем число и единица;
 *   2. искомое — величина закона, названная без числа («какое давление»);
 *   3. законы применяются прямым выводом: где неизвестен ровно один терм, он находится — и так, пока не найдено
 *      искомое (масса и площадь → сила тяжести → давление); константы — из справочника (rita_order calc.const);
 *   4. выражение закона вида X = Y*Z или X = Y/Z решается относительно любого терма: Y = X/Z, Z = Y/X …;
 *   5. единицы переводятся в СИ точной дробью (rita_si_unit); единица не названа — берётся единица закона (допущение).
 *
 * Арифметика — точные дроби (RitaArith): 1/3 так и остаётся 1/3. Закон с квадратом (кинетическая энергия) пока не
 * решается — Рита честно говорит, чего не хватает.
 */
final class RitaCalc
{
    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaWorld $world, private RitaTrace $trace) {}

    /** Величины закона, названные в тексте: [понятие => позиция], и данные: [понятие => {val, unit, raw, assumed}]. */
    public function read(string $text): array
    {
        $terms = array_unique(array_column($this->mem->rows('SELECT concept FROM rita_law_term ORDER BY law, n'), 'concept'));
        preg_match_all('/[\p{L}²³\/·°]+(?:\^[23](?!\d))?|[−-]?\d+(?:[.,]\d+)?/u', $text, $m, PREG_OFFSET_CAPTURE);
        $toks = $m[0];
        $named = []; $given = [];
        $this->textLemmas = [];
        foreach ($toks as [$tok]) foreach ($this->word->analyze(mb_strtolower($tok)) as $a) $this->textLemmas[(string)$a['lemma']] = true;
        $used = [];
        foreach ($toks as $i => [$tok, $pos]) {
            if (preg_match('/^[−-]?\d/u', $tok) || isset($used[$i])) continue;
            $c = $this->conceptAt($toks, $i, $terms);
            if ($c === null || isset($named[$c])) continue;
            // Слово, вошедшее в имя («сила тока» — «тока»), второй раз не читается: иначе «ток» забирал число (E-85).
            if ((string)($this->world->concept($c)['tail'] ?? '') !== '') $used[$i + 1] = true;
            $named[$c] = $i;
            // Число за словом (через «равна», «=», тире или «составляет») — значение; за числом — единица.
            for ($j = $i + 1; $j <= $i + 4 && isset($toks[$j]); $j++) {
                if (preg_match('/^[−-]?\d/u', $toks[$j][0])) {
                    $number = $toks[$j][0];
                    $negative = str_starts_with($number, '-') || str_starts_with($number, '−') || mb_strtolower((string)($toks[$j - 1][0] ?? '')) === 'минус';
                    $unsigned = ltrim($number, '-−');
                    $val = RitaPerceive::fraction(str_replace(',', '.', $unsigned));
                    if ($negative) $val[0] = -$val[0];
                    $raw = $toks[$j + 1][0] ?? '';
                    $gap = isset($toks[$j + 1]) ? substr($text, $toks[$j][1] + strlen($number), $toks[$j + 1][1] - $toks[$j][1] - strlen($number)) : '';
                    $u = $raw !== '' ? $this->unit($raw) : null;
                    // Следующее предложение, союз или новая величина — не единица этого числа.
                    if (preg_match('/[,;.!?…]/u', $gap) || ($u === null && (in_array(mb_strtolower($raw), ['а', 'и', 'но', 'или', 'если', 'при', 'то', 'где'], true)
                        || ($raw !== '' && $this->conceptAt($toks, $j + 1, $terms) !== null)))) { $raw = ''; $u = null; }
                    $given[$c] = ['val' => $val, 'unit' => $u, 'raw' => $raw];
                    break;
                }
                if (!isset($used[$j]) && $this->conceptAt($toks, $j, $terms) !== null) break;   // следующая величина — у этой числа нет
            }
        }
        return ['named' => $named, 'given' => $given];
    }

    /**
     * Решение задачи прямым выводом по сети законов: известное — данные (в СИ) и константы (rita_order calc.const);
     * пока искомое не найдено, применяется любой закон, где неизвестен ровно один терм. Из выведенного оставляются
     * только шаги, нужные для искомого, — по порядку зависимостей.
     * → { ok, target, law, value, unit, steps: list<{law, concept, text}>, missing, assumed }
     */
    public function solve(string $text): ?array
    {
        $r = $this->read($text);
        $targets = array_values(array_diff(array_keys($r['named']), array_keys($r['given'])));
        if ($targets === [] || $r['given'] === []) return null;
        $target = $targets[0];
        $out = ['ok' => false, 'target' => $target, 'law' => null, 'missing' => [], 'assumed' => [], 'value' => null, 'unit' => '', 'steps' => []];
        $unitOf = [];
        foreach ($this->mem->rows('SELECT concept, unit FROM rita_law_term ORDER BY law, n') as $t) $unitOf[$t['concept']] ??= (string)$t['unit'];
        // Известное: данные в СИ.
        $known = []; $from = []; $certainty = []; $evidence = [];
        foreach ($r['given'] as $c => $g) {
            if ($g['unit'] === null && $g['raw'] !== '') { $out['missing'] = ['unit:' . $c]; $out['unit_issue'] = ['kind' => 'unknown', 'unit' => $g['raw']]; return $out; }
            if ($g['unit'] !== null && $g['unit']['base'] !== ($unitOf[$c] ?? '')) { $out['missing'] = ['unit:' . $c]; $out['unit_issue'] = ['kind' => 'incompatible', 'unit' => $g['raw']]; return $out; }
            if ($g['unit'] === null) $out['assumed'][] = $c;
            $known[$c] = RitaArith::op('*', $g['val'], $g['unit'] === null ? [1, 1] : [(int)$g['unit']['num'], (int)$g['unit']['den']]);
            $from[$c] = 'given';
            $certainty[$c] = $g['unit'] === null ? 'assumed' : 'computed';
            $evidence[$c] = [];
        }
        // Константы: значение из справочника rita_measure.
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'calc.const' AND version = 1 ORDER BY n") as $k) {
            $m = $this->mem->row('SELECT * FROM rita_measure WHERE concept = ? AND param = ?', [$k['key_name'], $k['dir']]);
            if ($m === null || (int)$m['den'] <= 0 || isset($known[$k['key_name']])) continue;
            $known[(string)$k['key_name']] = [(int)$m['num'], (int)$m['den']];
            $from[(string)$k['key_name']] = 'const';
            $certainty[(string)$k['key_name']] = RitaWorld::norm((string)$m['status']);
            $evidence[(string)$k['key_name']] = ["rita_measure:{$k['key_name']}|{$k['dir']}"];
            $this->trace->read("rita_measure:{$k['key_name']}|{$k['dir']}");
        }
        // Законы с их формой X = Y*Z | X = Y/Z.
        $laws = [];
        foreach ($this->mem->rows('SELECT * FROM rita_law ORDER BY id') as $law) {
            if (!preg_match('/^\s*(\w+)\s*=\s*(\w+)\s*([*\/])\s*(\w+)\s*$/u', (string)$law['expr'], $e)) continue;
            $terms = array_column($this->mem->rows('SELECT * FROM rita_law_term WHERE law = ? ORDER BY n', [$law['id']]), null, 'symbol');
            if (!isset($terms[$e[1]], $terms[$e[2]], $terms[$e[4]])) continue;
            $laws[] = ['row' => $law, 'x' => $terms[$e[1]], 'y' => $terms[$e[2]], 'z' => $terms[$e[4]], 'mul' => $e[3] === '*'];
        }
        $derived = [];   // понятие → {law, inputs, text}
        $consts = array_keys(array_filter($from, fn($f) => $f === 'const'));
        // Сначала законы только на данных собеседника и выведенном из них; константы — лишь если без них не дойти:
        // «масса 3 кг, ускорение 2» — второй закон Ньютона, а не сила тяжести.
        $useConst = false;
        for ($round = 0; $round < 12 && !isset($known[$target]); $round++) {
            $progress = false;
            foreach ($laws as $L) {
                $cs = [$L['x']['concept'], $L['y']['concept'], $L['z']['concept']];
                if (!$useConst && array_intersect($cs, $consts) !== []) continue;
                $unknown = array_values(array_filter($cs, fn($c) => !isset($known[$c])));
                if (count($unknown) !== 1) continue;
                [$X, $Y, $Z] = [$L['x'], $L['y'], $L['z']];
                $u = $unknown[0];
                $v = fn(array $t) => $known[$t['concept']];
                $show = fn(array $t) => RitaArith::text($known[$t['concept']]) . ' ' . $t['unit'];
                $mul = $L['mul'];
                try {
                    if ($u === $X['concept']) { $val = RitaArith::op($mul ? '*' : '/', $v($Y), $v($Z)); $how = $show($Y) . ($mul ? ' × ' : ' / ') . $show($Z); $ins = [$Y['concept'], $Z['concept']]; $ut = $X['unit']; }
                    elseif ($u === $Y['concept']) { $val = RitaArith::op($mul ? '/' : '*', $v($X), $v($Z)); $how = $show($X) . ($mul ? ' / ' : ' × ') . $show($Z); $ins = [$X['concept'], $Z['concept']]; $ut = $Y['unit']; }
                    else { $val = $mul ? RitaArith::op('/', $v($X), $v($Y)) : RitaArith::op('/', $v($Y), $v($X)); $how = $mul ? $show($X) . ' / ' . $show($Y) : $show($Y) . ' / ' . $show($X); $ins = [$X['concept'], $Y['concept']]; $ut = $Z['unit']; }
                } catch (DivisionByZeroError|TypeError|OverflowException) { continue; }
                $known[$u] = $val;
                $certainty[$u] = RitaWorld::worst('computed', RitaWorld::worst($certainty[$ins[0]], $certainty[$ins[1]]));
                $evidence[$u] = array_values(array_unique(["rita_law:{$L['row']['id']}", ...$evidence[$ins[0]], ...$evidence[$ins[1]]]));
                $derived[$u] = ['law' => $L['row'], 'inputs' => $ins, 'text' => $how . ' = ' . RitaArith::text($val) . ' ' . $ut, 'unit' => $ut,
                    'status' => $certainty[$u], 'proof' => $evidence[$u]];
                $progress = true;
            }
            if (!$progress) { if ($useConst) break; $useConst = true; }
        }
        if (!isset($known[$target])) {
            // Не нашлось — какой закон ближе всего и чего в нём не хватает.
            $best = null;
            foreach ($laws as $L) {
                $cs = [$L['x']['concept'], $L['y']['concept'], $L['z']['concept']];
                if (!in_array($target, $cs, true)) continue;
                $miss = array_values(array_filter($cs, fn($c) => $c !== $target && !isset($known[$c])));
                if ($best === null || count($miss) < count($best[1])) $best = [$L['row'], $miss];
            }
            if ($best === null) {
                $law = $this->mem->row('SELECT l.* FROM rita_law l JOIN rita_law_term t ON t.law = l.id WHERE t.concept = ? ORDER BY l.id', [$target]);
                if ($law === null) return null;
                $out['law'] = $law; $out['missing'] = ['form'];
                return $out;
            }
            $out['law'] = $best[0]; $out['missing'] = $best[1];
            return $out;
        }
        // Нужные шаги — по зависимостям от искомого, в порядке вычисления.
        $need = [];
        $visit = function (string $c) use (&$visit, &$need, $derived): void {
            if (!isset($derived[$c]) || in_array($c, array_column($need, 'concept'), true)) return;
            foreach ($derived[$c]['inputs'] as $i) $visit($i);
            $need[] = ['concept' => $c] + $derived[$c];
        };
        $visit($target);
        foreach ($need as $st) $this->trace->read("rita_law:{$st['law']['id']}");
        $this->trace->step('mind', 'mind.calc@1', implode('; ', array_map(fn($st) => "{$st['law']['id']}: {$st['text']}", $need)));
        $out['ok'] = true; $out['value'] = $known[$target]; $out['unit'] = $derived[$target]['unit'];
        $out['law'] = $derived[$target]['law']; $out['steps'] = $need;
        $out['status'] = $certainty[$target]; $out['proof'] = $evidence[$target];
        $out['consts'] = array_values(array_filter(array_keys($from), fn($c) => $from[$c] === 'const' && in_array($c, array_merge(...array_column($need, 'inputs')), true)));
        return $out;
    }

    /**
     * Единица по записи: сначала точная строка rita_si_unit, затем — приставка и известная единица
     * («мг» = милли + грамм, «кВт» = кило + ватт). Множитель — точной дробью, без float.
     */
    private function unit(string $form): ?array
    {
        if ($form === '') return null;
        $form = strtr($form, ['^2' => '²', '^3' => '³']);
        $exact = $this->mem->row('SELECT base, num, den FROM rita_si_unit WHERE form = ?', [$form]);
        if ($exact !== null) return $exact;
        $this->prefixes ??= $this->mem->rows('SELECT prefix, num, den FROM rita_unit_prefix ORDER BY prefix');
        // Длинная приставка раньше короткой: «мкм» — микрометр, а не «м» + «км».
        usort($this->prefixes, fn($a, $b) => mb_strlen((string)$b['prefix']) <=> mb_strlen((string)$a['prefix']));
        foreach ($this->prefixes as $p) {
            $pre = (string)$p['prefix'];
            if (!str_starts_with($form, $pre) || mb_strlen($form) <= mb_strlen($pre)) continue;
            $rest = mb_substr($form, mb_strlen($pre));
            $base = $this->mem->row('SELECT base, num, den FROM rita_si_unit WHERE form = ?', [$rest]);
            if ($base === null || (int)$base['den'] <= 0 || (int)$p['den'] <= 0) continue;
            if ((int)$p['num'] > intdiv(PHP_INT_MAX, max(1, abs((int)$base['num'])))) continue;
            [$num, $den] = RitaArith::reduce((int)$p['num'] * (int)$base['num'], (int)$p['den'] * (int)$base['den']);
            return ['base' => $base['base'], 'num' => $num, 'den' => $den];
        }
        return null;
    }

    /** @var ?list<array<string, mixed>> */
    private ?array $prefixes = null;

    /** Величина закона на месте токена: имя с зависимым («сила тока») раньше одного слова («сила»). */
    private array $textLemmas = [];

    /** Сколько других величин закона (где есть терм $t) названы в тексте — главным словом. */
    private function lawContext(string $t): int
    {
        $n = 0;
        foreach ($this->mem->rows('SELECT DISTINCT o.concept FROM rita_law_term a JOIN rita_law_term o ON o.law = a.law AND o.concept <> a.concept WHERE a.concept = ?', [$t]) as $r)
            if (isset($this->textLemmas[(string)($this->world->concept((string)$r['concept'])['head'] ?? '')])) $n++;
        return $n;
    }

    private function conceptAt(array $toks, int $i, array $terms): ?string
    {
        $lemmas = array_unique(array_column($this->word->analyze(mb_strtolower($toks[$i][0])), 'lemma'));
        $next = isset($toks[$i + 1]) ? array_unique(array_column($this->word->analyze(mb_strtolower($toks[$i + 1][0])), 'lemma')) : [];
        foreach ($lemmas as $l) foreach ($next as $n) {
            $c = $this->world->findByTail((string)$l, (string)$n);
            if ($c !== null && in_array($c, $terms, true)) return $c;
        }
        // Голое слово — величина без уточнения имени («скорость», а не «обобщённая скорость» из аналитической механики);
        // с уточнением — только если оно стоит перед словом («обобщённая скорость») (L-147, E-85).
        $prev = $i > 0 ? array_unique(array_column($this->word->analyze(mb_strtolower($toks[$i - 1][0])), 'lemma')) : [];
        $withMods = null; $near = null; $bestSc = -1;
        foreach ($lemmas as $l) foreach ($terms as $t) {
            $tc = $this->world->concept($t);
            if ($tc === null || $tc['head'] !== $l || (string)$tc['tail'] !== '') continue;
            $mods = trim((string)($tc['mods'] ?? ''));
            if ($mods === '') return $t;
            // Уточнение стоит рядом — это оно; иначе уточнённое — запасным, если голого термина нет: из них — то, что
            // входит в закон вместе с другими величинами текста («работа» при «мощности» и «времени» — механическая) (E-85).
            if (array_diff(preg_split('/\s+/u', $mods), $prev) === []) $near ??= $t;
            else { $sc = $this->lawContext($t); if ($withMods === null || $sc > $bestSc) { $withMods = $t; $bestSc = $sc; } }
        }
        return $near ?? $withMods;
    }
}
