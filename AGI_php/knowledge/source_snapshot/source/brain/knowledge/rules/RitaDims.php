<?php
declare(strict_types=1);

/**
 * Проверка размерностей выражений (П-36, И-17, D-355r): формула расчёта разбирается на дерево, у каждой величины —
 * размерность её единицы (данные rita_order dim.unit: «кг/м3» → M1 L-3), операции складывают и сравнивают размерности.
 * Масштаб не важен (числа 60, 1000, 3,6 — перевод единиц, безразмерны и «подстраиваются» в суммах), ошибка — только
 * несовпадение размерности: сумма разного (длина + время), результат не той размерности, что объявлена у величины,
 * аргумент синуса или логарифма с размерностью. Без eval; код — только порядок, единицы — данные.
 *
 * check(expr, [величина => единица], единица результата) →
 *   {status: ok|mismatch|inner|unknown|no_unit, got, want, errors: [...], missing: [величины без размерности]}
 */
final class RitaDims
{
    private const BASE = ['M', 'L', 'T', 'K', 'A'];
    private array $unit = [];
    private array $toks = [];
    private int $i = 0;
    private array $vars = [];
    private array $errors = [];
    private array $missing = [];

    private array $const = [];
    public bool $consts = false;

    /** $unitRows — dim.unit, $constRows — dim.const (число → размерность скрытой постоянной). */
    public function __construct(array $unitRows, array $constRows = [])
    {
        foreach ($unitRows as $r) $this->unit[(string)$r['key_name']] = self::parseDim((string)$r['dir']);
        foreach ($constRows as $r) $this->const[(string)$r['key_name']] = self::parseDim((string)$r['dir']);
    }

    /** Из данных: строки rita_order dim.unit (key_name, dir). */
    public static function fromRows(array $rows, array $consts = []): self { return new self($rows, $consts); }

    /** «M1 L-3» → ['M' => 1, 'L' => -3]. */
    public static function parseDim(string $s): array
    {
        $d = [];
        foreach (preg_split('/\s+/', trim($s)) ?: [] as $p) if (preg_match('/^([A-Z])(-?\d+(?:\.\d+)?)$/', $p, $m)) $d[$m[1]] = (float)$m[2];
        return self::norm($d);
    }

    public static function show(?array $d): string
    {
        if ($d === null) return '?';
        if ($d === []) return '1';
        return implode(' ', array_map(fn($k, $v) => $k . (fmod($v, 1.0) == 0.0 ? (int)$v : $v), array_keys($d), $d));
    }

    private static function norm(array $d): array
    {
        $o = [];
        foreach (self::BASE as $b) if (isset($d[$b]) && abs($d[$b]) > 1e-9) $o[$b] = round($d[$b], 6);
        return $o;
    }

    /** Единицы данных с этой размерностью (для предложения единицы величине без неё, П-87). */
    public function unitsOf(array $dim): array
    {
        $want = self::norm($dim);
        return array_keys(array_filter($this->unit, fn($d) => $d === $want));
    }

    /** Размерность единицы из данных; нет строки — null (неизвестно). */
    public function ofUnit(string $u): ?array
    {
        $u = trim($u);
        return array_key_exists($u, $this->unit) ? $this->unit[$u] : null;
    }

    public function check(string $expr, array $varUnits, string $resultUnit): array
    {
        $this->vars = $varUnits; $this->errors = []; $this->missing = [];
        $want = $this->ofUnit($resultUnit);
        try {
            preg_match_all('/\d+(?:\.\d+)?(?:[eE][-+]?\d+)?|[A-Za-z_]\w*|\*\*|[-+*\/^(),]/', $expr, $m);
            $this->toks = $m[0]; $this->i = 0;
            $v = $this->sum();
            if ($this->i < count($this->toks)) throw new RuntimeException('dims.tail');
        } catch (Throwable $e) {
            return ['status' => 'unknown', 'got' => null, 'want' => $want, 'errors' => ['parse'], 'missing' => $this->missing];
        }
        // Чистое число («скорость = 0,3») — значение в единицах величины: размерность совпадает по определению.
        if ($v['d'] === 'any') return ['status' => $want === null ? 'no_unit' : 'ok', 'got' => $want, 'want' => $want, 'errors' => $this->errors, 'missing' => [], 'const' => true];
        $got = $v['d'];
        $status = $this->errors !== [] ? 'inner' : ($got === null ? 'unknown' : ($want === null ? 'no_unit' : ($got == $want ? 'ok' : 'mismatch')));
        return ['status' => $status, 'got' => $got, 'want' => $want, 'errors' => $this->errors, 'missing' => array_values(array_unique($this->missing))];
    }

    private function peek(): ?string { return $this->toks[$this->i] ?? null; }

    private function eat(string $t): void { if ($this->peek() !== $t) throw new RuntimeException('dims.expect'); $this->i++; }

    /** Сумма: размерности слагаемых равны (число подстраивается). */
    private function sum(): array
    {
        $a = $this->prod();
        while (in_array($this->peek(), ['+', '-'], true)) { $op = $this->toks[$this->i++]; $b = $this->prod(); $a = $this->same($a, $b, $op); }
        return $a;
    }

    private function same(array $a, array $b, string $op): array
    {
        if ($a['d'] === 'any') return $b['d'] === 'any' ? ['d' => 'any', 'n' => null] : ['d' => $b['d'], 'n' => null];
        if ($b['d'] === 'any' || $a['d'] === null || $b['d'] === null) return ['d' => $a['d'] ?? $b['d'], 'n' => null];
        if ($a['d'] != $b['d']) $this->errors[] = ['op' => $op, 'left' => self::show($a['d']), 'right' => self::show($b['d'])];
        return ['d' => $a['d'], 'n' => null];
    }

    private function prod(): array
    {
        $a = $this->pow();
        while (in_array($this->peek(), ['*', '/'], true)) {
            $op = $this->toks[$this->i++]; $b = $this->pow();
            $da = $a['d'] === 'any' ? [] : $a['d']; $db = $b['d'] === 'any' ? [] : $b['d'];
            $n = $a['n'] !== null && $b['n'] !== null && ($op === '*' || $b['n'] != 0.0) ? ($op === '*' ? $a['n'] * $b['n'] : $a['n'] / $b['n']) : null;
            if ($da === null || $db === null) { $a = ['d' => null, 'n' => null]; continue; }
            $d = $da;
            foreach ($db as $k => $v) $d[$k] = ($d[$k] ?? 0) + ($op === '*' ? $v : -$v);
            $a = ['d' => $a['d'] === 'any' && $b['d'] === 'any' ? 'any' : self::norm($d), 'n' => $n];
        }
        return $a;
    }

    private function pow(): array
    {
        $a = $this->unary();
        if (in_array($this->peek(), ['^', '**'], true)) {
            $this->i++;
            $e = $this->pow();
            if ($a['d'] === 'any' || $a['d'] === []) return ['d' => $a['d'], 'n' => $a['n'] !== null && $e['n'] !== null ? $a['n'] ** $e['n'] : null];
            if ($a['d'] === null || $e['n'] === null) return ['d' => null, 'n' => null];
            return ['d' => self::norm(array_map(fn($v) => $v * $e['n'], $a['d'])), 'n' => null];
        }
        return $a;
    }

    private function unary(): array
    {
        if ($this->peek() === '-' || $this->peek() === '+') { $s = $this->toks[$this->i++]; $v = $this->unary(); if ($s === '-' && $v['n'] !== null) $v['n'] = -$v['n']; return $v; }
        return $this->primary();
    }

    private function primary(): array
    {
        $t = $this->peek();
        if ($t === null) throw new RuntimeException('dims.end');
        if ($t === '(') { $this->i++; $v = $this->sum(); $this->eat(')'); return $v; }
        $this->i++;
        if (is_numeric($t)) {
            // Скрытая постоянная (dim.const: 9.81 — ускорение свободного падения): число с размерностью, если включено.
            if ($this->consts && isset($this->const[$t])) return ['d' => $this->const[$t], 'n' => (float)$t];
            return ['d' => 'any', 'n' => (float)$t];
        }
        if (!preg_match('/^[A-Za-z_]\w*$/', $t)) throw new RuntimeException('dims.token');
        if ($this->peek() === '(') {
            $this->i++; $args = [];
            if ($this->peek() !== ')') { $args[] = $this->sum(); while ($this->peek() === ',') { $this->i++; $args[] = $this->sum(); } }
            $this->eat(')');
            return $this->call(strtolower($t), $args);
        }
        if ($t === 'pi') return ['d' => 'any', 'n' => M_PI];
        if (!array_key_exists($t, $this->vars)) { $this->missing[] = $t; return ['d' => null, 'n' => null]; }
        // Величина — единица из данных (строка) или выведенная размерность (массив, гипотеза вывода).
        $d = is_array($this->vars[$t]) ? $this->vars[$t] : $this->ofUnit((string)$this->vars[$t]);
        if ($d === null) $this->missing[] = $t;
        return ['d' => $d, 'n' => null];
    }

    private function call(string $f, array $a): array
    {
        switch ($f) {
            case 'min': case 'max':
                $r = array_shift($a) ?? ['d' => null, 'n' => null];
                foreach ($a as $b) $r = $this->same($r, $b, $f);
                return $r;
            case 'abs': case 'round': case 'floor': case 'ceil':
                return ['d' => $a[0]['d'] ?? null, 'n' => null];
            case 'sqrt':
                $d = $a[0]['d'] ?? null;
                return ['d' => $d === null || $d === 'any' ? $d : self::norm(array_map(fn($v) => $v / 2, $d)), 'n' => null];
            case 'sin': case 'cos': case 'tan': case 'log': case 'ln': case 'exp': case 'log10':
                $d = $a[0]['d'] ?? null;
                if (is_array($d) && $d !== []) $this->errors[] = ['op' => $f, 'left' => self::show($d), 'right' => '1'];
                return ['d' => [], 'n' => null];
            default:
                return ['d' => null, 'n' => null];   // ifz, step, tab и незнакомое — размерность неизвестна
        }
    }
}
