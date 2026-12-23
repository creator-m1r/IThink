<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Dimensional analysis of expressions: a formula is parsed into an expression
 * tree and every quantity has the dimension of its unit (for example,
 * "kg/m3" -> M1 L-3). Operations combine and compare dimensions; scale is
 * irrelevant (numbers such as 60, 1000, 3.6 are unit-conversion factors,
 * dimensionless, and adapt inside sums). A violation is only a dimension
 * mismatch: adding different dimensions (length + time), a result whose
 * dimension differs from the declared quantity, or a dimensioned argument to
 * sine or logarithm. No eval is used: code is order only, units are data.
 *
 * check(expr, [quantity => unit], result unit) ->
 *   {status: ok|mismatch|inner|unknown|no_unit, got, want, errors: [...], missing: [...]}
 *
 * Units and hidden constants are supplied as rows {key_name, dir}; SQL,
 * databases and files are never opened.
 */
final class DimensionsSolver
{
    public const FORMAT = 'ithink-dimensions/1';

    private const BASE = ['M', 'L', 'T', 'K', 'A'];

    /** @var array<string,array<string,float>> */
    private array $unit = [];

    /** @var list<string> */
    private array $toks = [];
    private int $i = 0;

    /** @var array<string,mixed> */
    private array $vars = [];

    /** @var list<array<string,string>> */
    private array $errors = [];

    /** @var list<string> */
    private array $missing = [];

    /** @var array<string,array<string,float>> */
    private array $const = [];

    /** @var list<array<string,mixed>> */
    private array $unitRows = [];

    /** @var list<array<string,mixed>> */
    private array $constRows = [];

    public bool $consts = false;

    /**
     * @param list<array<string,mixed>> $unitRows unit rows (key_name, dir)
     * @param list<array<string,mixed>> $constRows hidden constant rows (key_name, dir)
     */
    public function __construct(array $unitRows, array $constRows = [])
    {
        $this->unitRows = array_values($unitRows);
        $this->constRows = array_values($constRows);
        foreach ($unitRows as $r) {
            $this->unit[(string) $r['key_name']] = self::parseDim((string) $r['dir']);
        }
        foreach ($constRows as $r) {
            $this->const[(string) $r['key_name']] = self::parseDim((string) $r['dir']);
        }
    }

    /**
     * Pure operation wrapper used by the internal runtime. Accepts explicit
     * input maps and never opens SQL, databases or files.
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = [
            'operation', 'units', 'constants', 'consts_enabled',
            'expr', 'var_units', 'result_unit', 'dim', 'unit',
        ];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown dimensions field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'check';
        if (!is_string($operation) || !in_array($operation, ['check', 'parse_dim', 'show', 'units_of', 'of_unit'], true)) {
            throw new InvalidArgumentException('operation must be check, parse_dim, show, units_of or of_unit.');
        }
        if (array_key_exists('units', $input) && !is_array($input['units'])) {
            throw new InvalidArgumentException('units must be a list of rows.');
        }
        if (array_key_exists('constants', $input) && !is_array($input['constants'])) {
            throw new InvalidArgumentException('constants must be a list of rows.');
        }
        if (array_key_exists('consts_enabled', $input) && !is_bool($input['consts_enabled'])) {
            throw new InvalidArgumentException('consts_enabled must be a bool.');
        }
        if (array_key_exists('consts_enabled', $input)) {
            $solver = new self(
                $this->unitRows,
                $this->constRows
            );
            if (array_key_exists('units', $input)) {
                $solver = new self(
                    array_values($input['units']),
                    array_key_exists('constants', $input) ? array_values($input['constants']) : $this->constRows
                );
            } elseif (array_key_exists('constants', $input)) {
                $solver = new self($this->unitRows, array_values($input['constants']));
            }
            $solver->consts = $input['consts_enabled'];
        } elseif (array_key_exists('units', $input) || array_key_exists('constants', $input)) {
            $solver = new self(
                array_key_exists('units', $input) ? array_values($input['units']) : $this->unitRows,
                array_key_exists('constants', $input) ? array_values($input['constants']) : $this->constRows
            );
        } else {
            $solver = $this;
        }

        $result = match ($operation) {
            'check' => $solver->check(
                $this->requireString($input, 'expr'),
                $this->requireArray($input, 'var_units'),
                $this->optionalString($input, 'result_unit', '')
            ),
            'parse_dim' => self::parseDim($this->requireString($input, 'dim')),
            'show' => self::show($this->optionalDim($input)),
            'units_of' => $solver->unitsOf($this->requireArray($input, 'dim')),
            'of_unit' => $solver->ofUnit($this->requireString($input, 'unit')),
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    /** @return array<string,float> */
    private function requireArray(array $input, string $key): array
    {
        if (!array_key_exists($key, $input) || !is_array($input[$key])) {
            throw new InvalidArgumentException($key . ' must be an array.');
        }
        return $input[$key];
    }

    private function requireString(array $input, string $key): string
    {
        if (!array_key_exists($key, $input) || !is_string($input[$key])) {
            throw new InvalidArgumentException($key . ' must be a string.');
        }
        return $input[$key];
    }

    private function optionalString(array $input, string $key, string $default): string
    {
        if (!array_key_exists($key, $input)) {
            return $default;
        }
        if (!is_string($input[$key])) {
            throw new InvalidArgumentException($key . ' must be a string.');
        }
        return $input[$key];
    }

    /** @return array<string,float>|null */
    private function optionalDim(array $input): ?array
    {
        if (!array_key_exists('dim', $input)) {
            throw new InvalidArgumentException('dim is required.');
        }
        if ($input['dim'] !== null && !is_array($input['dim'])) {
            throw new InvalidArgumentException('dim must be an array or null.');
        }
        return $input['dim'];
    }

    /** From data rows (key_name, dir). */
    public static function fromRows(array $rows, array $consts = []): self
    {
        return new self($rows, $consts);
    }

    /** "M1 L-3" -> ['M' => 1, 'L' => -3]. */
    public static function parseDim(string $s): array
    {
        $d = [];
        foreach (preg_split('/\s+/', trim($s)) ?: [] as $p) {
            if (preg_match('/^([A-Z])(-?\d+(?:\.\d+)?)$/', $p, $m)) {
                $d[$m[1]] = (float) $m[2];
            }
        }
        return self::norm($d);
    }

    public static function show(?array $d): string
    {
        if ($d === null) {
            return '?';
        }
        if ($d === []) {
            return '1';
        }
        return implode(' ', array_map(
            static fn($k, $v) => $k . (fmod($v, 1.0) == 0.0 ? (int) $v : $v),
            array_keys($d),
            $d
        ));
    }

    private static function norm(array $d): array
    {
        $o = [];
        foreach (self::BASE as $b) {
            if (isset($d[$b]) && abs($d[$b]) > 1e-9) {
                $o[$b] = round($d[$b], 6);
            }
        }
        return $o;
    }

    /** Units from data with this dimension (for proposing a unit to a quantity without one). */
    public function unitsOf(array $dim): array
    {
        $want = self::norm($dim);
        return array_keys(array_filter($this->unit, static fn($d) => $d === $want));
    }

    /** Dimension of a unit from data; no row means null (unknown). */
    public function ofUnit(string $u): ?array
    {
        $u = trim($u);
        return array_key_exists($u, $this->unit) ? $this->unit[$u] : null;
    }

    public function check(string $expr, array $varUnits, string $resultUnit): array
    {
        $this->vars = $varUnits;
        $this->errors = [];
        $this->missing = [];
        $want = $this->ofUnit($resultUnit);
        try {
            preg_match_all('/\d+(?:\.\d+)?(?:[eE][-+]?\d+)?|[A-Za-z_]\w*|\*\*|[-+*\/^(),]/', $expr, $m);
            $this->toks = $m[0];
            $this->i = 0;
            $v = $this->sum();
            if ($this->i < count($this->toks)) {
                throw new \RuntimeException('dims.tail');
            }
        } catch (\Throwable $e) {
            return [
                'status' => 'unknown',
                'got' => null,
                'want' => $want,
                'errors' => ['parse'],
                'missing' => $this->missing,
            ];
        }
        // A bare number ("speed = 0.3") is a value in the quantity's unit:
        // its dimension matches by definition.
        if ($v['d'] === 'any') {
            return [
                'status' => $want === null ? 'no_unit' : 'ok',
                'got' => $want,
                'want' => $want,
                'errors' => $this->errors,
                'missing' => [],
                'const' => true,
            ];
        }
        $got = $v['d'];
        $status = $this->errors !== [] ? 'inner'
            : ($got === null ? 'unknown'
                : ($want === null ? 'no_unit' : ($got == $want ? 'ok' : 'mismatch')));
        return [
            'status' => $status,
            'got' => $got,
            'want' => $want,
            'errors' => $this->errors,
            'missing' => array_values(array_unique($this->missing)),
        ];
    }

    private function peek(): ?string
    {
        return $this->toks[$this->i] ?? null;
    }

    private function eat(string $t): void
    {
        if ($this->peek() !== $t) {
            throw new \RuntimeException('dims.expect');
        }
        $this->i++;
    }

    /** Sum: dimensions of terms are equal (a number adapts). */
    private function sum(): array
    {
        $a = $this->prod();
        while (in_array($this->peek(), ['+', '-'], true)) {
            $op = $this->toks[$this->i++];
            $b = $this->prod();
            $a = $this->same($a, $b, $op);
        }
        return $a;
    }

    private function same(array $a, array $b, string $op): array
    {
        if ($a['d'] === 'any') {
            return $b['d'] === 'any' ? ['d' => 'any', 'n' => null] : ['d' => $b['d'], 'n' => null];
        }
        if ($b['d'] === 'any' || $a['d'] === null || $b['d'] === null) {
            return ['d' => $a['d'] ?? $b['d'], 'n' => null];
        }
        if ($a['d'] != $b['d']) {
            $this->errors[] = ['op' => $op, 'left' => self::show($a['d']), 'right' => self::show($b['d'])];
        }
        return ['d' => $a['d'], 'n' => null];
    }

    private function prod(): array
    {
        $a = $this->pow();
        while (in_array($this->peek(), ['*', '/'], true)) {
            $op = $this->toks[$this->i++];
            $b = $this->pow();
            $da = $a['d'] === 'any' ? [] : $a['d'];
            $db = $b['d'] === 'any' ? [] : $b['d'];
            $n = $a['n'] !== null && $b['n'] !== null && ($op === '*' || $b['n'] != 0.0)
                ? ($op === '*' ? $a['n'] * $b['n'] : $a['n'] / $b['n'])
                : null;
            if ($da === null || $db === null) {
                $a = ['d' => null, 'n' => null];
                continue;
            }
            $d = $da;
            foreach ($db as $k => $v) {
                $d[$k] = ($d[$k] ?? 0) + ($op === '*' ? $v : -$v);
            }
            $a = [
                'd' => $a['d'] === 'any' && $b['d'] === 'any' ? 'any' : self::norm($d),
                'n' => $n,
            ];
        }
        return $a;
    }

    private function pow(): array
    {
        $a = $this->unary();
        if (in_array($this->peek(), ['^', '**'], true)) {
            $this->i++;
            $e = $this->pow();
            if ($a['d'] === 'any' || $a['d'] === []) {
                return ['d' => $a['d'], 'n' => $a['n'] !== null && $e['n'] !== null ? $a['n'] ** $e['n'] : null];
            }
            if ($a['d'] === null || $e['n'] === null) {
                return ['d' => null, 'n' => null];
            }
            return ['d' => self::norm(array_map(static fn($v) => $v * $e['n'], $a['d'])), 'n' => null];
        }
        return $a;
    }

    private function unary(): array
    {
        if ($this->peek() === '-' || $this->peek() === '+') {
            $s = $this->toks[$this->i++];
            $v = $this->unary();
            if ($s === '-' && $v['n'] !== null) {
                $v['n'] = -$v['n'];
            }
            return $v;
        }
        return $this->primary();
    }

    private function primary(): array
    {
        $t = $this->peek();
        if ($t === null) {
            throw new \RuntimeException('dims.end');
        }
        if ($t === '(') {
            $this->i++;
            $v = $this->sum();
            $this->eat(')');
            return $v;
        }
        $this->i++;
        if (is_numeric($t)) {
            // A hidden constant (dim.const: 9.81 is gravitational acceleration):
            // a dimensioned number when enabled.
            if ($this->consts && isset($this->const[$t])) {
                return ['d' => $this->const[$t], 'n' => (float) $t];
            }
            return ['d' => 'any', 'n' => (float) $t];
        }
        if (!preg_match('/^[A-Za-z_]\w*$/', $t)) {
            throw new \RuntimeException('dims.token');
        }
        if ($this->peek() === '(') {
            $this->i++;
            $args = [];
            if ($this->peek() !== ')') {
                $args[] = $this->sum();
                while ($this->peek() === ',') {
                    $this->i++;
                    $args[] = $this->sum();
                }
            }
            $this->eat(')');
            return $this->call(strtolower($t), $args);
        }
        if ($t === 'pi') {
            return ['d' => 'any', 'n' => M_PI];
        }
        if (!array_key_exists($t, $this->vars)) {
            $this->missing[] = $t;
            return ['d' => null, 'n' => null];
        }
        // A quantity: a unit from data (string) or an inferred dimension
        // (array, an inference hypothesis).
        $d = is_array($this->vars[$t]) ? $this->vars[$t] : $this->ofUnit((string) $this->vars[$t]);
        if ($d === null) {
            $this->missing[] = $t;
        }
        return ['d' => $d, 'n' => null];
    }

    private function call(string $f, array $a): array
    {
        switch ($f) {
            case 'min':
            case 'max':
                $r = array_shift($a) ?? ['d' => null, 'n' => null];
                foreach ($a as $b) {
                    $r = $this->same($r, $b, $f);
                }
                return $r;
            case 'abs':
            case 'round':
            case 'floor':
            case 'ceil':
                return ['d' => $a[0]['d'] ?? null, 'n' => null];
            case 'sqrt':
                $d = $a[0]['d'] ?? null;
                return [
                    'd' => $d === null || $d === 'any'
                        ? $d
                        : self::norm(array_map(static fn($v) => $v / 2, $d)),
                    'n' => null,
                ];
            case 'sin':
            case 'cos':
            case 'tan':
            case 'log':
            case 'ln':
            case 'exp':
            case 'log10':
                $d = $a[0]['d'] ?? null;
                if (is_array($d) && $d !== []) {
                    $this->errors[] = ['op' => $f, 'left' => self::show($d), 'right' => '1'];
                }
                return ['d' => [], 'n' => null];
            default:
                return ['d' => null, 'n' => null];
        }
    }
}
