<?php
declare(strict_types=1);

require_once __DIR__ . '/../math/formal/RitaPoly.php';

/**
 * Кадры физических задач (Rita/docs/75-PHYSICS-FRAMES.md): вид задачи — строка rita_phys_frame: слова-признаки, какие величины с
 * какими размерностями нужны, формула, единица ответа. Код только находит числа с единицами, переводит в СИ и считает.
 * Чего-то нет — кадр не подходит: выбирается следующий; недостающее не домысливается.
 * Слот: имя:размерность, номер после # — какое по счёту число этой размерности (m1:M#1); размерность * — все числа сразу.
 */
final class RitaPhysFrame
{
    private array $rows = [];
    private array $units = [];
    private array $const = [];

    public function __construct(RitaMemory $mem)
    {
        try {
            $this->rows = $mem->rows('SELECT * FROM rita_phys_frame ORDER BY n');
            $this->units = $mem->rows('SELECT sym, dim, factor FROM rita_phys_unit');
            foreach ($mem->rows('SELECT sym, value FROM rita_sci_const WHERE sym <> ?', ['']) as $r) $this->const[(string)$r['sym']] = (float)$r['value'];
        } catch (Throwable) { $this->rows = []; }
        usort($this->units, fn($a, $b) => mb_strlen((string)$b['sym']) <=> mb_strlen((string)$a['sym']));
    }

    private static function factor(string $f): float { $p = explode('/', $f); return (float)$p[0] / (float)($p[1] ?? 1); }

    /** Числа условия с единицами: [размерность => список значений в СИ], без единицы — размерность «N». */
    private function givens(string $t): array
    {
        $t = strtr($t, ['×' => '·', '*' => '·', '−' => '-']);
        $alt = implode('|', array_map(fn($u) => preg_quote((string)$u['sym'], '/'), $this->units));
        preg_match_all('/(?<![\p{L}\d.,^])(\d+(?:[.,]\d+)?)(?:\s*·\s*10\s*\^?\s*(-?\d+))?\s*(' . $alt . ')?(?![\p{L}\/²³])/u', $t, $m, PREG_SET_ORDER);
        $g = [];
        foreach ($m as $x) {
            $v = (float)str_replace(',', '.', $x[1]) * (($x[2] ?? '') !== '' ? 10 ** (int)$x[2] : 1);
            $sym = $x[3] ?? '';
            if ($sym === '') { $g['N'][] = $v; continue; }
            foreach ($this->units as $u) if ($u['sym'] === $sym) { $g[(string)$u['dim']][] = (string)$u['factor'] === 'C' ? $v + 273.15 : $v * self::factor((string)$u['factor']); break; }
        }
        return $g;
    }

    private static function has(string $text, string $needs): bool
    {
        foreach (explode(';', $needs) as $grp) {
            $ok = false;
            foreach (explode('|', $grp) as $w) if ($w !== '' && preg_match('/(?<![\p{L}])' . preg_quote($w, '/') . '/u', $text)) { $ok = true; break; }
            if (!$ok) return false;
        }
        return true;
    }

    private static function show(float $x): string
    {
        if ($x == 0.0) return '0';
        $a = abs($x);
        if ($a >= 1e6 || $a < 1e-3) { $e = (int)floor(log10($a)); return str_replace('.', ',', rtrim(rtrim(sprintf('%.3f', $x / 10 ** $e), '0'), '.')) . '·10^' . $e; }
        $d = $a >= 100 ? 2 : ($a >= 1 ? 3 : 5);
        return str_replace('.', ',', rtrim(rtrim(sprintf("%.{$d}f", $x), '0'), '.'));
    }

    /** @return array{0:string,1:list<string>}|null */
    public function solve(string $text, string $low, bool $late = false): ?array
    {
        $g = null;
        foreach ($this->rows as $r) {
            if ((bool)(int)$r['late'] !== $late || !self::has($low, (string)$r['needs'])) continue;
            $g ??= $this->givens($text);
            $vals = [];
            foreach (explode(';', (string)$r['slots']) as $s) {
                if ($s === '') continue;
                [$name, $dim] = explode(':', $s);
                [$dim, $idx] = array_pad(explode('#', $dim), 2, '1');
                if ($idx === '*') { $vals[$name] = $g[$dim] ?? []; if (count($vals[$name]) < 2) continue 2; continue; }
                if (!isset($g[$dim][(int)$idx - 1])) continue 2;
                $vals[$name] = $g[$dim][(int)$idx - 1];
            }
            $f = (string)$r['formula'];
            try {
                if ($f === '=SUM') $v = array_sum(reset($vals));
                elseif ($f === '=RECIP') $v = 1 / array_sum(array_map(fn($x) => 1 / $x, reset($vals)));
                else $v = RitaExpr::float(RitaExpr::parse($f), $vals + $this->const);
            } catch (InvalidArgumentException | DivisionByZeroError) { continue; }
            if (!is_finite($v)) continue;
            return [str_replace('{r}', self::show($v), (string)$r['answer']), [(string)$r['rule']]];
        }
        return null;
    }
}
