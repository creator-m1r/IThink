<?php
declare(strict_types=1);

/**
 * Двумерная эпистемическая калибровка и защита от ложной точности (Rita/ai-engineer/24-MIND-UPGRADE-ARCHITECTURE.md,
 * раздел 5; карточка f8-1-4, D-470r).
 *
 * 1. Истинность утверждения — пара (s, c) по образцу PLN: сила s — доля «за» среди независимых свидетельств, уверенность
 *    c = n / (n + k), где n — число НЕЗАВИСИМЫХ ПО ПРОИСХОЖДЕНИЮ семейств источников (справочник, аналитический закон,
 *    сетчатый расчёт, слова заказчика, книга…). Десять пересказов из одной ветви — одно семейство, n = 1; совпадение
 *    аналитической балки и МКЭ — n = 2. Внутри семейства свидетельства усредняются, а не складываются.
 * 2. Пересмотр (revision) двух оценок складывает число свидетельств только для непересекающихся семейств; при общем
 *    семействе берётся более уверенная оценка — одна и та же опора не считается дважды.
 * 3. Цепочка вывода A→B→C: сила — произведение, уверенность — произведение с затуханием за каждое звено; длинная цепь
 *    допущений честно теряет уверенность.
 * 4. GIGO guard: интервал входов (явный или по статусу known / derived / assumed / hypothesis) прогоняется через
 *    функцию по углам и серединам; выход — интервал, консервативная граница, главный виновник разброса и число значащих
 *    цифр, соразмерное неопределённости. «4,1837 кВт» при трении 0,35…0,65 не говорится — говорится «4,0–5,2».
 *
 * Параметры — строки rita_order (mind.epistemic), семейства — rita_source_family (Rita/kb/99-mind-calib.sql).
 * Класс только считает и читает журнал свидетельств; в картину мира и в постоянную память не пишет.
 */
final class RitaEpistemicCalib
{
    public const MAX_INPUTS = 10;       // углов 2^10 = 1024 — потолок перебора
    public const GRID_INPUTS = 5;       // до стольких входов — ещё значение и середина (4^n), ловит немонотонность

    private array $p;
    private ?array $families = null;

    public function __construct(private ?RitaMemory $mem = null, array $override = [])
    {
        $p = ['k' => 1.0, 'chain_decay' => 0.9, 'rel_known' => 0.01, 'rel_derived' => 0.05, 'rel_assumed' => 0.3,
            'rel_hypothesis' => 0.5, 'interval_rel' => 0.05, 'digits_max' => 6, 'confident_c' => 0.6, 'strong_s' => 0.8];
        if ($mem !== null) {
            try {
                foreach ($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'mind.epistemic' AND version = 1") as $r)
                    if (is_numeric($r['dir'])) $p[(string)$r['key_name']] = (float)$r['dir'];
            } catch (Throwable) {}
        }
        $this->p = $override + $p;
    }

    public function param(string $key): float { return (float)($this->p[$key] ?? 0.0); }

    // ── 1. Истинность (s, c) ──────────────────────────────────────────────────────────────────────────────────

    /**
     * Свидетельства → истинность. Свидетельство: {source?, family?, sign: ±1 | strength: 0…1, weight?: доверие 0…1}.
     * → {s, c, n, families: {family: {s, w, count}}, label}
     */
    public function truth(array $evidence): array
    {
        $fam = [];
        foreach ($evidence as $e) {
            if (!is_array($e)) continue;
            $f = (string)($e['family'] ?? '') !== '' ? (string)$e['family'] : $this->familyOf((string)($e['source'] ?? ''));
            if ($f === '') $f = 'unknown';
            $st = array_key_exists('strength', $e) ? (float)$e['strength'] : (((int)($e['sign'] ?? 1)) > 0 ? 1.0 : 0.0);
            $w = max(0.0, min(1.0, (float)($e['weight'] ?? 1.0)));
            if ($w <= 0.0) continue;
            $fam[$f]['sum'] = ($fam[$f]['sum'] ?? 0.0) + $w * max(0.0, min(1.0, $st));
            $fam[$f]['w'] = ($fam[$f]['w'] ?? 0.0) + $w;
            $fam[$f]['wmax'] = max($fam[$f]['wmax'] ?? 0.0, $w);
            $fam[$f]['count'] = ($fam[$f]['count'] ?? 0) + 1;
        }
        // Семейство даёт один голос: сила — среднее внутри него, вес голоса — наибольшее доверие к его источнику.
        $n = 0.0; $sum = 0.0; $out = [];
        ksort($fam);
        foreach ($fam as $f => $x) {
            $s = $x['sum'] / $x['w'];
            $out[$f] = ['s' => round($s, 4), 'w' => round($x['wmax'], 4), 'count' => $x['count']];
            $n += $x['wmax']; $sum += $x['wmax'] * $s;
        }
        $s = $n > 0 ? $sum / $n : 0.5;
        $c = $this->conf($n);
        return ['s' => round($s, 4), 'c' => round($c, 4), 'n' => round($n, 4), 'families' => $out, 'label' => $this->label($s, $c)];
    }

    /** Истинность строки памяти по журналу свидетельств RitaEvidence (rita_evidence_event). */
    public function truthOf(string $addr): array
    {
        if ($this->mem === null) return $this->truth([]);
        $ev = [];
        try {
            foreach ($this->mem->rows('SELECT source, sign, share FROM rita_evidence_event WHERE addr = ? ORDER BY id', [$addr]) as $r)
                $ev[] = ['source' => (string)$r['source'], 'sign' => (int)$r['sign'], 'weight' => min(1.0, max(0.05, (float)$r['share']))];
        } catch (Throwable) {}
        return ['addr' => $addr] + $this->truth($ev);
    }

    /** Пересмотр двух оценок: свидетельства складываются, только если семейства не пересекаются. */
    public function revise(array $a, array $b): array
    {
        $fa = array_keys((array)($a['families'] ?? [])); $fb = array_keys((array)($b['families'] ?? []));
        $overlap = $fa !== [] && $fb !== [] && array_intersect($fa, $fb) !== [];
        if ($overlap) {
            $best = (float)($a['c'] ?? 0) >= (float)($b['c'] ?? 0) ? $a : $b;
            return ['s' => (float)$best['s'], 'c' => (float)$best['c'], 'n' => (float)($best['n'] ?? $this->count((float)$best['c'])),
                'families' => array_replace((array)($b['families'] ?? []), (array)($a['families'] ?? [])), 'overlap' => true,
                'label' => $this->label((float)$best['s'], (float)$best['c'])];
        }
        $na = isset($a['n']) ? (float)$a['n'] : $this->count((float)($a['c'] ?? 0));
        $nb = isset($b['n']) ? (float)$b['n'] : $this->count((float)($b['c'] ?? 0));
        $n = $na + $nb;
        $s = $n > 0 ? ($na * (float)($a['s'] ?? 0.5) + $nb * (float)($b['s'] ?? 0.5)) / $n : 0.5;
        $c = $this->conf($n);
        return ['s' => round($s, 4), 'c' => round($c, 4), 'n' => round($n, 4),
            'families' => (array)($a['families'] ?? []) + (array)($b['families'] ?? []), 'overlap' => false, 'label' => $this->label($s, $c)];
    }

    /** Цепочка вывода: сила — произведение, уверенность — произведение с затуханием за звено. */
    public function chain(array $links): array
    {
        if ($links === []) return ['s' => 0.5, 'c' => 0.0, 'n' => 0.0, 'length' => 0, 'weakest' => null, 'label' => 'unknown'];
        $s = 1.0; $c = 1.0; $weak = null; $weakC = 2.0;
        foreach (array_values($links) as $i => $l) {
            $s *= max(0.0, min(1.0, (float)($l['s'] ?? 0.5)));
            $c *= max(0.0, min(1.0, (float)($l['c'] ?? 0.0)));
            if ((float)($l['c'] ?? 0.0) < $weakC) { $weakC = (float)($l['c'] ?? 0.0); $weak = $l['id'] ?? $i; }
        }
        $c *= $this->p['chain_decay'] ** (count($links) - 1);
        return ['s' => round($s, 4), 'c' => round($c, 4), 'n' => round($this->count($c), 4), 'length' => count($links),
            'weakest' => $weak, 'label' => $this->label($s, $c)];
    }

    /** Ярлык для решения и речи: латиница, слова — в данных речи. */
    public function label(float $s, float $c): string
    {
        if ($c < 1e-9) return 'unknown';
        $strong = $this->p['strong_s']; $conf = $this->p['confident_c'];
        if ($c >= $conf) return $s >= $strong ? 'established' : ($s <= 1 - $strong ? 'refuted' : 'contested');
        return $s >= $strong ? 'plausible' : ($s <= 1 - $strong ? 'doubtful' : 'open');
    }

    /** Семейство источника: первое совпадение префикса из rita_source_family, иначе дорожка RitaEvidence. */
    public function familyOf(string $source): string
    {
        if ($source === '') return '';
        if ($this->families === null) {
            $this->families = [];
            if ($this->mem !== null) {
                try {
                    foreach ($this->mem->rows('SELECT prefix, family FROM rita_source_family ORDER BY LENGTH(prefix) DESC, prefix') as $r)
                        $this->families[(string)$r['prefix']] = (string)$r['family'];
                } catch (Throwable) {}
            }
        }
        foreach ($this->families as $prefix => $family) if (str_starts_with($source, $prefix)) return $family;
        $s = preg_replace('/^(verdict|probe|eval|mask):/', '', $source);
        if (str_starts_with((string)$s, 'world:')) return explode('/', (string)$s)[0];
        return explode(':', (string)$s)[0];
    }

    private function conf(float $n): float { $k = max(1e-9, $this->p['k']); return $n / ($n + $k); }
    private function count(float $c): float { $c = min(0.999999, max(0.0, $c)); return $this->p['k'] * $c / (1 - $c); }

    // ── 2. GIGO guard ─────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Интервал входа: {value, min?, max?, rel?, status?} → [lo, mid, hi]. Без границ разброс берётся по статусу.
     */
    public function interval(array $in): array
    {
        if (isset($in['min'], $in['max'])) {
            $lo = (float)$in['min']; $hi = (float)$in['max'];
            if ($lo > $hi) [$lo, $hi] = [$hi, $lo];
            return [$lo, isset($in['value']) ? (float)$in['value'] : ($lo + $hi) / 2, $hi];
        }
        $v = (float)($in['value'] ?? 0.0);
        $rel = isset($in['rel']) ? (float)$in['rel'] : $this->p['rel_' . ((string)($in['status'] ?? 'known'))] ?? $this->p['rel_assumed'];
        $d = abs($v) * max(0.0, $rel);
        return [$v - $d, $v, $v + $d];
    }

    /**
     * Распространение неопределённости через функцию f(array имя→число): углы гиперкуба (и середины граней для малого
     * числа входов). → {value, min, max, rel, conservative, dominant, swing, digits, shown, exact}
     * $prefer = 'max' — консервативной считается верхняя граница (мощность, нагрузка), 'min' — нижняя (запас, ресурс).
     */
    public function propagate(callable $f, array $inputs, string $prefer = 'max'): array
    {
        if (count($inputs) > self::MAX_INPUTS) throw new InvalidArgumentException('too many inputs');
        $iv = []; foreach ($inputs as $name => $in) $iv[(string)$name] = $this->interval(is_array($in) ? $in : ['value' => $in]);
        $mid = array_map(fn($x) => $x[1], $iv);
        $center = (float)$f($mid);
        $names = array_keys($iv);
        $grid = count($names) <= self::GRID_INPUTS;
        $lo = $center; $hi = $center;
        $combos = [[]];
        foreach ($names as $nm) {
            // Углы; для малого числа входов ещё и заданное значение, и середина интервала (они могут не совпадать).
            $vals = $grid ? array_values(array_unique([$iv[$nm][0], $iv[$nm][1], ($iv[$nm][0] + $iv[$nm][2]) / 2, $iv[$nm][2]], SORT_REGULAR)) : [$iv[$nm][0], $iv[$nm][2]];
            $next = [];
            foreach ($combos as $cmb) foreach ($vals as $v) $next[] = $cmb + [$nm => $v];
            $combos = $next;
        }
        foreach ($combos as $point) {
            $y = (float)$f($point);
            if (!is_finite($y)) continue;
            $lo = min($lo, $y); $hi = max($hi, $y);
        }
        // Виновник разброса: размах выхода при движении одного входа, остальные — в середине.
        $swing = [];
        foreach ($names as $nm) {
            $a = (float)$f([$nm => $iv[$nm][0]] + $mid); $b = (float)$f([$nm => $iv[$nm][2]] + $mid);
            $swing[$nm] = round(abs($b - $a), 12);
        }
        arsort($swing);
        $rel = abs($center) > 1e-12 ? ($hi - $lo) / (2 * abs($center)) : ($hi - $lo > 0 ? 1.0 : 0.0);
        $honest = $this->honest($center, $lo, $hi);
        return ['value' => $center, 'min' => $lo, 'max' => $hi, 'rel' => round($rel, 6),
            'conservative' => $prefer === 'min' ? $lo : $hi, 'dominant' => $swing === [] ? null : array_key_first($swing),
            'swing' => $swing] + $honest;
    }

    /**
     * Честная запись числа: при относительном разбросе выше interval_rel — интервал из двух значащих цифр, иначе
     * число с цифрами по разбросу. → {digits, shown, exact: bool}
     */
    public function honest(float $value, float $lo, float $hi): array
    {
        $half = ($hi - $lo) / 2;
        $rel = abs($value) > 1e-12 ? $half / abs($value) : 0.0;
        if ($half <= 0 || $rel < 1e-12) {
            $d = (int)$this->p['digits_max'];
            return ['digits' => $d, 'shown' => self::fmt(self::sig($value, $d)), 'exact' => true];
        }
        if ($rel > $this->p['interval_rel']) {
            $d = 2;
            $a = self::sig($lo, $d); $b = self::sig($hi, $d);
            // Обе границы — с одним шагом записи: «4,0–5,2», а не «4–5,2».
            $step = max(self::step($a, $d), self::step($b, $d));
            $dec = max(0, (int)-floor(log10($step) + 1e-9));
            return ['digits' => $d, 'shown' => self::fmt($a, $dec) . "\u{2013}" . self::fmt($b, $dec), 'exact' => false];
        }
        // Значащих цифр столько, чтобы последняя была не мельче разброса.
        $d = max(1, min((int)$this->p['digits_max'], (int)floor(log10(abs($value)) - floor(log10($half))) + 1));
        return ['digits' => $d, 'shown' => self::fmt(self::sig($value, $d)), 'exact' => false];
    }

    /**
     * Ложная точность в готовом тексте: числа, у которых значащих цифр больше, чем позволяет разброс входов.
     * → list<{number, digits, allowed}>
     */
    public function falsePrecision(string $text, float $rel): array
    {
        if ($rel <= 0) return [];
        $allowed = $rel > $this->p['interval_rel'] ? 2 : max(1, min((int)$this->p['digits_max'], (int)ceil(-log10($rel))));
        $out = [];
        if (preg_match_all('/(?<![\d.,])\d+(?:[.,]\d+)?(?![\d.,])/u', $text, $m)) {
            foreach ($m[0] as $num) {
                $digits = strlen(ltrim(str_replace([',', '.'], '', $num), '0'));
                // Целые с нулями на конце («5500») не обвиняются: нули могут быть разрядом, а не точностью.
                if (!str_contains($num, ',') && !str_contains($num, '.')) $digits = strlen(rtrim(ltrim($num, '0'), '0'));
                if ($digits > $allowed) $out[] = ['number' => $num, 'digits' => $digits, 'allowed' => $allowed];
            }
        }
        return $out;
    }

    private static function sig(float $x, int $d): float
    {
        if ($x == 0.0) return 0.0;
        $p = $d - (int)floor(log10(abs($x))) - 1;
        return round($x, $p);
    }

    private static function step(float $x, int $d): float
    {
        if ($x == 0.0) return 1.0;
        return 10 ** ((int)floor(log10(abs($x))) - $d + 1);
    }

    /** Десятичная запятая; $dec = null — без лишних нулей. */
    private static function fmt(float $x, ?int $dec = null): string
    {
        if ($dec === null) {
            $s = rtrim(rtrim(sprintf('%.10F', $x), '0'), '.');
            if ($s === '-0') $s = '0';
        } else {
            $s = number_format($x, $dec, '.', '');
        }
        return str_replace('.', ',', $s);
    }
}
