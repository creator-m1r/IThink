<?php
declare(strict_types=1);

require_once __DIR__ . '/../math/RitaEquation.php';

/**
 * Физика школьного курса (Rita/docs/38-EQUATIONS.md, раздел «Физика»; D-244l). Правила — таблицы
 * Rita/kb/99-brain-physics.sql (величины, единицы, законы, вещества); здесь — действия:
 *   данные    — число и единица, величина — по слову рядом («массой 2 кг», «на высоту 10 м»); перевод в СИ точной дробью;
 *   искомое   — величина из вопроса («найди…», «какова…», «чему равна…»);
 *   решение   — цепочка законов: закон, где неизвестна ровно одна величина, решается точным решателем уравнений
 *               (положительный корень); вещество («воды», «льда») — справочная постоянная, если без неё не решить;
 *   проверка  — найденные значения подставлены во все законы цепочки; не сошлось — «не умею».
 */
final class RitaPhysics
{
    /** Вопросительные слова задачи (искомое — после них). */
    private const ASK = 'найд\w*|определ\w*|вычисл\w*|рассчита\w*|как\w*|чему\s+равн\w*|сколько|во\s+сколько';

    /** @var list<string> */
    private array $steps = [];
    private ?array $Q = null; private ?array $U = null; private ?array $L = null; private ?array $M = null;

    public function __construct(private RitaMemory $mem) {}

    private function load(): bool
    {
        if ($this->Q !== null) return $this->Q !== [];
        try {
            $this->Q = $this->mem->rows('SELECT id, n, name_ru, cue, dim, unit FROM rita_phys_qty ORDER BY n, id');
            $this->U = $this->mem->rows('SELECT sym, dim, factor FROM rita_phys_unit');
            $this->L = $this->mem->rows("SELECT id, n, name_ru, expr, note_ru FROM rita_phys_law WHERE status <> 'off' ORDER BY n, id");
            $this->M = $this->mem->rows('SELECT name, qty, value, title FROM rita_phys_material');
        } catch (Throwable) { $this->Q = []; }
        usort($this->U, fn($a, $b) => mb_strlen($b['sym']) <=> mb_strlen($a['sym']));
        return $this->Q !== [];
    }
    private function qty(string $id): ?array { foreach ($this->Q as $q) if ($q['id'] === $id) return $q; return null; }

    public function solve(string $text): ?array
    {
        if (!$this->load()) return null;
        $t = self::norm($text);
        $low = mb_strtolower($t);
        $this->steps = [];
        $known = $this->givens($t, $low);
        // Чисел нет — данные из постоянных по словам задачи («подвижный блок» → выигрыш 2, E-208m).
        // Только безразмерные постоянные случая (выигрыш блока); свойства веществ без чисел — дело картины мира:
        // «Какая плотность стали?» отвечает она («7850, справочное»), а «желез» не должно ловить «железобетон» (E-215m).
        if ($known === []) foreach ($this->materials($low) as $qid => [$v, $title]) if (($this->qty($qid)['dim'] ?? '') === '1') $known[$qid] = ['v' => RitaEquation::numQ(self::frac($v)), 'from' => 'table', 'title' => $title];
        if (count($known) < 1) return null;
        $target = $this->target($low, $known);
        if ($target === null) return null;
        try {
            $g = preg_match('/g\s*(?:=|равн\w*)\s*(\d+(?:[.,]\d+)?)/u', $low, $gm) ? RitaPerceive::fraction(str_replace(',', '.', $gm[1])) : [49, 5];
            $used = $this->chain($known, $target, $g, false);
            if (!isset($known[$target])) {
                // Вещество — справочные постоянные, если без них цепочка не доходит.
                $mats = $this->materials($low);
                foreach ($mats as $qid => [$v, $title]) if (!isset($known[$qid])) { $known[$qid] = ['v' => RitaEquation::numQ(self::frac($v)), 'from' => 'table', 'title' => $title]; }
                if ($mats !== []) $used = array_merge($used, $this->chain($known, $target, $g, true));
            }
            if (!isset($known[$target])) {
                $q = $this->qty($target);
                return ['ok' => false, 'kind' => 'calculus', 'answer' => 'Такую задачу по физике я пока не умею решать: не хватает данных или закона, чтобы найти ' . $q['name_ru'] . '.', 'steps' => $this->steps];
            }
            // Проверяются законы, по которым найдены оставшиеся значения (отброшенные попытки — не в счёт).
            $this->verify(array_values(array_map(fn($x) => $x['law'], array_filter($known, fn($x) => isset($x['law'])))), $known, $g);
        } catch (Throwable $e) {
            return ['ok' => false, 'kind' => 'calculus', 'answer' => 'Такую задачу по физике я пока не умею решать: ' . $e->getMessage() . '.', 'steps' => $this->steps];
        }
        $q = $this->qty($target);
        return ['ok' => true, 'kind' => 'physics', 'answer' => 'Ответ: ' . $q['name_ru'] . ' ' . $this->show($known[$target]['v'], $q, $low) . '.', 'steps' => $this->steps];
    }

    // ── Данные ──────────────────────────────────────────────────────────────────────────────────────────────────

    private function givens(string $t, string $low): array
    {
        $known = []; $listed = [];
        $num = '(-?\d+(?:[.,]\d+)?)';
        $units = implode('|', array_map(fn($u) => preg_quote($u['sym'], '/'), $this->U));
        // Изменение температуры «от 20 до 100 °C».
        if (preg_match("/от\s+{$num}\s*(?:°c|градус\w*)?\s+до\s+{$num}\s*(?:°c|градус\w*)/u", $low, $m)) {
            $d = RitaArith::op('-', RitaPerceive::fraction(str_replace(',', '.', $m[2])), RitaPerceive::fraction(str_replace(',', '.', $m[1])));
            $known['dT'] = ['v' => RitaEquation::numQ([abs($d[0]), $d[1]]), 'from' => 'text'];
            $listed[] = 'Δt = ' . RitaArith::text([abs($d[0]), $d[1]]) . ' °C';
            $low = str_replace($m[0], str_repeat(' ', strlen($m[0])), $low); $t = $low;
        }
        preg_match_all("/{$num}\s*({$units})(?![\p{L}\d²³])/u", $t, $mm, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        foreach ($mm as $x) {
            $sym = $x[2][0]; $pos = $x[0][1];
            $unit = null; foreach ($this->U as $u) if ($u['sym'] === $sym) { $unit = $u; break; }
            if ($unit === null) continue;
            $val = RitaArith::op('*', RitaPerceive::fraction(str_replace(',', '.', $x[1][0])), self::frac($unit['factor']));
            $qid = $this->pick($unit['dim'], mb_strtolower(substr($t, max(0, $pos - 70), min(70, $pos))), $known);
            if ($qid === null || isset($known[$qid])) continue;
            $known[$qid] = ['v' => RitaEquation::numQ($val), 'from' => 'text'];
            // Перевод в СИ — с исходной записью («0,5 мм² = 0,0000005 м²»): ранжир решений считает объяснённые числа
            // условия, и пересчитанное значение без исходного проигрывало сложению чисел (E-209m).
            // Единица величины и есть исходная (КПД в %) — исходная запись без пересчёта: «eta = 60 %», а не «0,6 %».
            $listed[] = $qid . ' = ' . ($this->qty($qid)['unit'] === $sym ? $x[1][0] . ' ' . $sym : ($unit['factor'] !== '1' ? $x[1][0] . ' ' . $sym . ' = ' : '') . RitaArith::text($val) . ' ' . $this->qty($qid)['unit']);
        }
        // Безразмерные и числа без единицы: «коэффициент трения 0,2», «20 колебаний».
        foreach ($this->Q as $q) {
            if ($q['dim'] !== '1' || isset($known[$q['id']])) continue;
            if ($q['id'] === 'nT' && preg_match('/(\d+)\s+(?:полн\w+\s+)?(?:колебани|оборот)/u', $low, $m)) { $known['nT'] = ['v' => RitaEquation::numQ([(int)$m[1], 1]), 'from' => 'text']; $listed[] = 'N = ' . $m[1]; }
            elseif ($q['id'] !== 'nT' && $q['id'] !== 'eta' && preg_match('/(?:' . $q['cue'] . ')\s*(?:равен\s+|=\s*)?' . $num . '/u', $low, $m)) { $v = RitaPerceive::fraction(str_replace(',', '.', end($m))); $known[$q['id']] = ['v' => RitaEquation::numQ($v), 'from' => 'text']; $listed[] = $q['id'] . ' = ' . RitaArith::text($v); }
        }
        // Слова вместо чисел: «из состояния покоя» — v0 = 0, «до остановки» — v = 0.
        if (!isset($known['v0']) && preg_match('/из\s+(?:состояния\s+)?поко|трога\w*\s+с\s+места|начина\w*\s+(?:движени|разгон)|без\s+начальн\w*\s+скорост|свободно\s+пада/u', $low)) { $known['v0'] = ['v' => RitaEquation::numQ([0, 1]), 'from' => 'text']; $listed[] = 'v0 = 0 (из покоя)'; }
        if (!isset($known['v']) && preg_match('/до\s+(?:полной\s+)?остановк|останавлива\w*|остановил\w*/u', $low)) { $known['v'] = ['v' => RitaEquation::numQ([0, 1]), 'from' => 'text']; $listed[] = 'v = 0 (остановка)'; }
        if ($listed !== []) $this->steps[] = 'дано (в СИ): ' . implode(', ', $listed);
        return $known;
    }
    /** Величина для числа с единицей рода $dim — по ближайшему слову-признаку слева, иначе — обычная для этого рода. */
    private function pick(string $dim, string $before, array $known): ?string
    {
        $best = null; $bestEnd = -1;
        foreach ($this->Q as $q) {
            if ($q['dim'] !== $dim) continue;
            if (preg_match_all('/(?<!\p{L})(?:' . $q['cue'] . ')/u', $before, $m, PREG_OFFSET_CAPTURE)) {
                $last = end($m[0]); $end = $last[1] + strlen($last[0]);
                // Ближе к числу — главнее; при равенстве — частное слово (меньший n), оно идёт раньше.
                if ($end > $bestEnd && !isset($known[$q['id']])) { $best = $q['id']; $bestEnd = $end; }
            }
        }
        if ($best !== null) return $best;
        $def = ['L' => 's', 'T' => 't', 'F' => 'F', 'E' => 'A', 'P' => 'N', 'V' => 'v', 'K' => 'dT'];
        if (isset($def[$dim]) && !isset($known[$def[$dim]])) return $def[$dim];
        foreach ($this->Q as $q) if ($q['dim'] === $dim && !isset($known[$q['id']])) return $q['id'];
        return null;
    }
    /** Искомое — первая величина вопроса, которой нет среди данных. */
    /** Текст задачи к одному письму: минусы, «ё», градусы. */
    private static function norm(string $text): string { return str_replace(['−', '–', 'ё', '°С'], ['-', '-', 'е', '°C'], $text); }

    /** Какую величину спрашивают (обозначение) — для самопроверки чужих решений (L-314m). */
    public function asked(string $text): ?string
    {
        if (!$this->load()) return null;
        $low = mb_strtolower(self::norm($text));
        $t = $this->target($low, []);
        if ($t === null) return null;
        // Только если название величины стоит сразу за вопросом («какая выталкивающая сила»): признак-предлог далеко
        // («сколько километров она проедет за 2 часа» → «за» — время) не делает её спрошенной.
        $q = $this->qty($t);
        if (!preg_match('/(?<!\p{L})(' . self::ASK . ')(?!\p{L})\s*(.{0,25})/u', $low, $m)) return null;
        return preg_match('/(?<!\p{L})(?:' . $q['cue'] . ')/u', $m[2]) ? $t : null;
    }

    /** Какую величину называет ответ: первая по месту в начале ответа (до числа). */
    public function named(string $answer): ?string
    {
        if (!$this->load()) return null;
        $low = mb_strtolower(self::norm((string)preg_replace('/\d.*$/su', '', $answer)));
        $hits = [];
        foreach ($this->Q as $q) if (preg_match('/(?<!\p{L})(?:' . $q['cue'] . ')/u', $low, $m, PREG_OFFSET_CAPTURE)) $hits[] = [$m[0][1], (int)$q['n'], $q['id']];
        if ($hits === []) return null;
        usort($hits, fn($a, $b) => [$a[0], $a[1]] <=> [$b[0], $b[1]]);
        return $hits[0][2];
    }

    private function target(string $low, array $known): ?string
    {
        if (!preg_match_all('/(?<!\p{L})(' . self::ASK . ')(?!\p{L})/u', $low, $qm, PREG_OFFSET_CAPTURE)) return null;
        $from = end($qm[0])[1];
        // «Какую работу совершает сила 20 Н …» — вопрос с начала: берётся первое вопросительное слово.
        $from = $qm[0][0][1];
        $tail = substr($low, $from);
        $hits = [];
        // Искомой может быть величина, известная только из постоянных («какой выигрыш даёт подвижный блок?», E-208m).
        foreach ($this->Q as $q) if ((!isset($known[$q['id']]) || ($known[$q['id']]['from'] ?? '') === 'table') && preg_match('/(?<!\p{L})(?:' . $q['cue'] . ')/u', $tail, $m, PREG_OFFSET_CAPTURE)) $hits[] = [$m[0][1], (int)$q['n'], $q['id']];
        if ($hits === []) return null;
        usort($hits, fn($a, $b) => [$a[0], $a[1]] <=> [$b[0], $b[1]]);
        return $hits[0][2];
    }
    /** Справочные постоянные веществ, названных в тексте. */
    private function materials(string $low): array
    {
        $out = [];
        // Постоянная берётся, только если речь о её явлении: иначе «теплота парообразования воды» подменила бы нагревание.
        $topic = ['c' => 'нагре|охлад|остыв|теплоемк', 'lmb' => 'плав|расплав|отвердев|кристаллиз|таян|растаял', 'Lv' => 'испар|кипен|кипящ|пар\b|парообраз|конденс',
            'qc' => 'сгор|сжечь|сжига|топлив', 'rho' => 'объ[её]м|литр|плотност|давлени\w*\s+(?:воды|жидкост|на\s+глубин)|глубин|сосуд'];
        foreach ($this->M as $r) {
            if (!preg_match('/(?<!\p{L})' . preg_quote($r['name'], '/') . '/u', $low) || isset($out[$r['qty']])) continue;
            if (isset($topic[$r['qty']]) && !preg_match('/' . $topic[$r['qty']] . '/u', $low)) continue;
            $out[$r['qty']] = [$r['value'], $r['title']];
        }
        return $out;
    }

    // ── Цепочка законов ─────────────────────────────────────────────────────────────────────────────────────────

    /** Законы по очереди: где неизвестна одна величина — найти её; до искомого. → использованные законы. */
    private function chain(array &$known, string $target, array $g, bool $withTable): array
    {
        $used = [];
        foreach ($known as $k => $x) if (($x['from'] ?? '') === 'table' && $withTable && !isset($x['said'])) { $known[$k]['said'] = true; $this->steps[] = 'по таблице: ' . $this->qty($k)['name_ru'] . ' (' . $x['title'] . ') = ' . RitaArith::text($x['v']['exact']) . ' ' . $this->qty($k)['unit']; }
        for ($round = 0; $round < 8 && !isset($known[$target]); $round++) {
            $progress = false;
            foreach ($this->L as $law) {
                $vars = self::vars($law['expr']);
                $unk = array_values(array_filter($vars, fn($v) => !isset($known[$v])));
                if (count($unk) !== 1) continue;
                $x = $unk[0];
                $val = $this->solveFor($law['expr'], $x, $known, $g);
                if ($val === null) continue;
                $known[$x] = ['v' => $val, 'from' => 'law:' . $law['id'], 'law' => $law, 'deps' => array_values(array_diff($vars, [$x]))];
                $used[] = $law;
                $progress = true;
                if ($x === $target) break;
            }
            if (!$progress) break;
        }
        // В ходе решения — только законы, нужные искомому (по зависимостям от него), в порядке вывода.
        if (isset($known[$target])) {
            $need = []; $stack = [$target];
            while ($stack) { $v = array_pop($stack); if (isset($need[$v]) || !isset($known[$v]['law'])) continue; $need[$v] = true; foreach ($known[$v]['deps'] as $d) $stack[] = $d; }
            $used = [];
            foreach ($known as $k => $x) if (isset($need[$k])) {
                $used[] = $x['law'];
                $t = $this->show($x['v'], $this->qty($k), '');
                $this->steps[] = $x['law']['name_ru'] . ': ' . str_replace(['*', 'sqrt', 'pi'], ['·', '√', 'π'], $x['law']['expr']) . ' → ' . $k . (str_starts_with($t, '≈') ? ' ' : ' = ') . $t;
            }
            foreach ($known as $k => $x) if (isset($x['law']) && !isset($need[$k])) unset($known[$k]);
        }
        return $used;
    }
    /** «5/18», «1000», «0.2» → дробь. */
    private static function frac(string $s): array
    {
        if (str_contains($s, '/')) { [$a, $b] = explode('/', $s, 2); return RitaArith::op('/', RitaPerceive::fraction(trim($a)), RitaPerceive::fraction(trim($b))); }
        return RitaPerceive::fraction(str_replace(',', '.', trim($s)));
    }
    /** Число в формулу: точное — дробью, приближённое — 12 значащих цифр (длиннее — переполнение точных дробей). */
    private static function lit(array $v): string
    {
        if ($v['exact'] !== null) return '(' . $v['exact'][0] . '/' . $v['exact'][1] . ')';
        $s = sprintf('%.12e', $v['approx']);
        [$m, $e] = explode('e', $s);
        return '(' . rtrim(rtrim($m, '0'), '.') . '*10^(' . (int)$e . '))';
    }
    private static function vars(string $expr): array
    {
        preg_match_all('/(?<![A-Za-z0-9_])[A-Za-z][A-Za-z0-9]*/', $expr, $m);
        return array_values(array_unique(array_diff($m[0], ['g', 'pi', 'sqrt'])));
    }
    /** Подставить известные (точно), решить относительно x; положительный корень (физическая величина). */
    private function solveFor(string $expr, string $x, array $known, array $g): ?array
    {
        $E = new RitaEquation($this->mem);
        $num = fn(array $v) => self::lit($v);
        $s = preg_replace_callback('/(?<![A-Za-z0-9_])[A-Za-z][A-Za-z0-9]*/', function ($m) use ($known, $x, $g, $num) {
            $w = $m[0];
            if ($w === $x) return 'x';
            if ($w === 'g') return '(' . $g[0] . '/' . $g[1] . ')';
            if (in_array($w, ['pi', 'sqrt'], true)) return $w;
            return isset($known[$w]) ? $num($known[$w]['v']) : $w;
        }, $expr);
        [$l, $r] = explode('=', $s, 2);
        // «x = выражение из известных» — просто вычислить (корень, π — без решения уравнения).
        foreach ([[$l, $r], [$r, $l]] as [$a, $b]) if (trim($a) === 'x' && !preg_match('/(?<![a-z])x(?![a-z])/', $b)) {
            try { $v = $E->valueAt($E->parseExpr($b, 'x'), RitaEquation::numQ([0, 1])); } catch (Throwable) { return null; }
            return is_finite($v['approx']) && $v['approx'] > 0 ? $v : null;
        }
        try { $res = $E->solveTree($E->parseExpr($l, 'x'), $E->parseExpr($r, 'x'), 'x'); } catch (Throwable) { return null; }
        if (!$res['ok'] || $res['any']) return null;
        $pos = array_values(array_filter($res['roots'], fn($v) => $v['approx'] > 0 && !isset($v['fam'])));
        return count($pos) === 1 ? $pos[0] : null;
    }
    /** Каждое найденное значение — во все законы цепочки. */
    private function verify(array $used, array $known, array $g): void
    {
        $E = new RitaEquation($this->mem);
        foreach ($used as $law) {
            $s = preg_replace_callback('/(?<![A-Za-z0-9_])[A-Za-z][A-Za-z0-9]*/', fn($m) => $m[0] === 'g' ? '(' . $g[0] . '/' . $g[1] . ')' : (in_array($m[0], ['pi', 'sqrt'], true) ? $m[0] : self::lit($known[$m[0]]['v'])), $law['expr']);
            [$l, $r] = explode('=', $s, 2);
            $z = RitaEquation::numQ([0, 1]);
            $lv = $E->valueAt($E->parseExpr($l, 'x'), $z)['approx']; $rv = $E->valueAt($E->parseExpr($r, 'x'), $z)['approx'];
            if (abs($lv - $rv) > 1e-9 * max(1, abs($lv), abs($rv))) throw new LogicException('ответ не прошёл проверку законом «' . $law['name_ru'] . '»');
        }
        if ($used !== []) $this->steps[] = 'проверка: найденные значения подставлены во все законы цепочки — сходится';
    }

    /** Значение с единицей: точное — дробью или десятичной, иначе приближённо; «в км/ч» из вопроса — переводом. */
    private function show(array $v, array $q, string $low): string
    {
        $val = $v; $unit = $q['unit'];
        if ($q['id'] === 'eta') return RitaEquation::approx($v['approx'] * 100) . ' %';
        if ($low !== '' && preg_match('/\bв\s+(' . implode('|', array_map(fn($u) => preg_quote(mb_strtolower($u['sym']), '/'), $this->U)) . ')(?![\p{L}])/u', $low, $m)) {
            foreach ($this->U as $u) if (mb_strtolower($u['sym']) === $m[1] && $u['dim'] === $q['dim']) { $val = RitaEquation::numOp($v, '/', RitaEquation::numQ(self::frac($u['factor']))); $unit = $u['sym']; break; }
        }
        if ($val['exact'] !== null) {
            [$n, $d] = $val['exact']; $dd = $d; while ($dd % 2 === 0) $dd = intdiv($dd, 2); while ($dd % 5 === 0) $dd = intdiv($dd, 5);
            $txt = $dd === 1 ? RitaArith::text($val['exact']) : '≈ ' . RitaEquation::approx($n / $d);
        } else $txt = '≈ ' . RitaEquation::approx($val['approx']);
        // Разряды: 92 000 000.
        $txt = preg_replace_callback('/(?<![,\d])\d{5,}/', fn($m) => preg_replace('/\B(?=(\d{3})+(?!\d))/', ' ', $m[0]), $txt);
        return str_replace('-', '−', $txt) . ($unit !== '' ? ' ' . $unit : '');
    }
}
