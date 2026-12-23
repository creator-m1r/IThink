<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';

/**
 * Величины текста (f11-1-1, D-484m): «200 Н·м», «3 кВт», «10 м³/ч», «от 20 до 100 °C» → значение, единица, значение в
 * основных единицах и размерность. Общий для всех слоёв сборщик: единицы — данные rita_si_unit (форма → основа,
 * множитель) и rita_unit_alias (другая запись той же единицы); составные единицы — через «/», «·», «*», степени ²/³.
 * Запись без учёта регистра — только если она однозначна («н·м» → «Н·м», а «нм» не угадываем). В PHP только порядок.
 */
final class RitaQuantity
{
    private ?array $cased = null;
    private array $cache = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Все величины текста по порядку. → list<{value, unit, si, dim, at, before}>; dim — {основа: степень},
     * before — текст до числа (до 40 знаков, нижний регистр) для подсказок по словам.
     */
    public function extract(string $text): array
    {
        $out = [];
        if (!preg_match_all('/(?<![\p{L}\d])(\d+(?:[.,]\d+)?)\s*([\p{L}°][\p{L}°²³23]*(?:\s*[\/·*]\s*[\p{L}°][\p{L}°²³23]*)*)?/u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) return [];
        foreach ($m as $hit) {
            $value = (float)str_replace(',', '.', $hit[1][0]);
            $raw = isset($hit[2]) ? trim((string)$hit[2][0]) : '';
            $unit = null; $u = null;
            // Самая длинная разборная единица от начала хвоста: «кВт на 380» → «кВт».
            if ($raw !== '') {
                $parts = preg_split('/(?<=[^\s\/·*])\s+(?=[^\s\/·*])/u', $raw) ?: [$raw];
                for ($k = count($parts); $k > 0 && $u === null; $k--) {
                    $cand = implode(' ', array_slice($parts, 0, $k));
                    $u = $this->unitOf(preg_replace('/\s*([\/·*])\s*/u', '$1', $cand));
                    if ($u !== null) $unit = $cand;
                }
            }
            $at = (int)$hit[1][1];
            $before = mb_strtolower(mb_substr(substr($text, 0, $at), -40));
            $out[] = ['value' => $value, 'unit' => $unit ?? '', 'si' => $u === null ? $value : $value * $u['f'],
                'dim' => $u['dim'] ?? [], 'at' => $at, 'before' => $before];
        }
        return $out;
    }

    /** Размерность и множитель записи единицы. → {dim, f} или null. */
    public function unitOf(string $src, int $depth = 0): ?array
    {
        $u = trim($src);
        if ($u === '' || $depth > 5) return null;
        if ($depth === 0 && array_key_exists($u, $this->cache)) return $this->cache[$u];
        $alias = $this->mem->value('SELECT same FROM rita_unit_alias WHERE form = ?', [$u]);
        $name = $alias === null || $alias === '' ? $u : (string)$alias;
        $row = $this->mem->row('SELECT base, num, den FROM rita_si_unit WHERE form = ?', [$name]);
        $res = null;
        if ($row === null && $alias === null && ($c = $this->cased($name)) !== null && $c !== $name) $res = $this->unitOf($c, $depth + 1);
        elseif ($row !== null && (string)$row['base'] !== $name) {
            $b = $this->unitOf((string)$row['base'], $depth + 1);
            if ($b !== null) $res = ['dim' => $b['dim'], 'f' => $b['f'] * ((int)$row['num'] / max(1, (int)$row['den']))];
        } elseif ($row !== null) {
            $res = ['dim' => [$name => 1], 'f' => (int)$row['num'] / max(1, (int)$row['den'])];
        } elseif (preg_match('/^(.+)\/([^\/]+)$/u', $name, $mm)) {
            $a = $this->unitOf($mm[1], $depth + 1); $b = $this->unitOf($mm[2], $depth + 1);
            if ($a !== null && $b !== null) $res = self::mul($a, $b, -1);
        } elseif (preg_match('/[·*]/u', $name)) {
            $acc = ['dim' => [], 'f' => 1.0];
            foreach (preg_split('/[·*]/u', $name) ?: [] as $p) { $x = $this->unitOf($p, $depth + 1); if ($x === null) { $acc = null; break; } $acc = self::mul($acc, $x); }
            $res = $acc;
        } elseif (preg_match('/^(.+?)([²³23])$/u', $name, $mm)) {
            $b = $this->unitOf($mm[1], $depth + 1);
            $n = in_array($mm[2], ['²', '2'], true) ? 2 : 3;
            if ($b !== null) $res = ['dim' => array_map(static fn($e) => $e * $n, $b['dim']), 'f' => $b['f'] ** $n];
        }
        if ($depth === 0) $this->cache[$u] = $res;
        return $res;
    }

    /** Одинаковая размерность двух величин. */
    public static function sameDim(array $a, array $b): bool
    {
        $a = array_filter($a, static fn($e) => $e != 0); $b = array_filter($b, static fn($e) => $e != 0);
        ksort($a); ksort($b);
        return $a == $b;
    }

    private static function mul(array $a, array $b, int $sign = 1): array
    {
        $dim = $a['dim'];
        foreach ($b['dim'] as $k => $e) $dim[$k] = ($dim[$k] ?? 0) + $sign * $e;
        return ['dim' => array_filter($dim, static fn($e) => $e != 0), 'f' => $sign > 0 ? $a['f'] * $b['f'] : $a['f'] / $b['f']];
    }

    private function cased(string $name): ?string
    {
        if ($this->cased === null) {
            $this->cased = []; $dup = [];
            foreach ($this->mem->rows('SELECT form FROM rita_si_unit UNION SELECT form FROM rita_unit_alias') as $r) {
                $f = (string)$r['form']; $k = mb_strtolower($f);
                if (isset($this->cased[$k]) && $this->cased[$k] !== $f) $dup[$k] = true;
                $this->cased[$k] = $f;
            }
            foreach (array_keys($dup) as $k) unset($this->cased[$k]);
        }
        return $this->cased[mb_strtolower($name)] ?? null;
    }
}
