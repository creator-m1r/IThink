<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Full SI dimensional analyzer.
 *
 * An extension over the basic dimensional check: the same expression parser
 * (addition, multiplication, powers, functions) for a single formula, plus
 * the full coverage of the expression core:
 *   - all expression-core functions (tab, ifz, step, min/max, sqrt/cbrt,
 *     exp/ln/log, trigonometry, atan2, hypot, pow, sign);
 *   - derivatives and differentials: deriv/d/partial(expr, x) and dd(expr, x, n)
 *     divide the expression dimension by the variable dimension to the nth power;
 *   - empirical coefficients: unit-conversion numbers are dimensionless and
 *     adapt in sums, while literals with explicit dimension come from
 *     dim.const and the coefficient table (passed as rows, like dim.unit);
 *   - backward inference inside a formula: equality of terms, power bases and
 *     min/max/tab arguments lets the dimension of an undeclared input be
 *     learned (tube_od - 2*tube_wall => tube_wall = L), not only reported
 *     as unknown;
 *   - continuous domain and whole-base audit: forward and backward inference
 *     to a fixed point, carrying child-domain dimensions through a prefix,
 *     and normalizing a free scale (a component without a reference dimension)
 *     to dimensionless.
 *
 * Rule: code is order; units, coefficients and their dimensions are data rows
 * (dim.unit/dim.const). The check() return value is compatible with the basic
 * dimensional check: status ok|mismatch|inner|unknown|no_unit, got, want,
 * errors, missing.
 */
final class FullDimensionsSolver
{
    public const FORMAT = 'ithink-dimensions-full/1';

    private const BASE = ['M', 'L', 'T', 'K', 'A'];

    /** Functions whose dimensions are defined in callNode(). */
    private const FUNCS = [
        'min', 'max', 'abs', 'sqrt', 'cbrt', 'exp', 'ln', 'log', 'log10',
        'sin', 'cos', 'tan', 'asin', 'acos', 'atan', 'atan2', 'hypot',
        'round', 'floor', 'ceil', 'sign', 'pow', 'tab', 'ifz', 'step',
        'deriv', 'd', 'partial', 'dd',
    ];

    /** @var array<string,array<string,float>> unit -> dimension */
    private array $unit = [];

    /** @var array<string,array<string,float>> literal -> dimension (hidden constants) */
    private array $const = [];

    /** @var array<string,array<string,float>> literal -> dimension (empirical coefficient) */
    private array $emp = [];

    /** @var array<string,array<string,float>> literals whose dimension was needed while balancing a formula */
    private array $learnedConst = [];

    /** @var array<string,bool> used hidden constants */
    private array $empUsed = [];

    /** @var array<string,array<string,mixed>> parsed expression cache */
    private array $astCache = [];

    /** @var list<array<string,mixed>> */
    private array $unitRows = [];

    /** @var list<array<string,mixed>> */
    private array $constRows = [];

    /** @var list<array<string,mixed>> */
    private array $empRows = [];

    public bool $consts = false;

    /**
     * @param array $unitRows rows dim.unit (key_name, dir)
     * @param array $constRows rows dim.const (key_name, dir)
     * @param array $empRows coefficient table (key_name, dir)
     */
    public function __construct(array $unitRows, array $constRows = [], array $empRows = [])
    {
        $this->unitRows = array_values($unitRows);
        $this->constRows = array_values($constRows);
        $this->empRows = array_values($empRows);
        foreach ($unitRows as $r) {
            $this->unit[(string) $r['key_name']] = self::parseDim((string) $r['dir']);
        }
        foreach ($constRows as $r) {
            $this->const[(string) $r['key_name']] = self::parseDim((string) $r['dir']);
        }
        foreach ($empRows as $r) {
            $this->emp[(string) $r['key_name']] = self::parseDim((string) $r['dir']);
        }
    }

    /**
     * Pure operation wrapper used by the internal runtime. Accepts explicit
     * input maps and never opens SQL, databases or files. Each invocation
     * builds a fresh analyzer from the supplied rows so call history cannot
     * leak into a later result.
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = [
            'operation', 'units', 'constants', 'empirical', 'consts_enabled',
            'expr', 'var_units', 'result_unit', 'domains', 'name', 'spec',
            'dim', 'unit',
        ];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown full dimensions field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'check';
        $operations = [
            'check', 'audit_all', 'audit_domain', 'parse_dim', 'show',
            'units_of', 'of_unit', 'expr_vars',
        ];
        if (!is_string($operation) || !in_array($operation, $operations, true)) {
            throw new InvalidArgumentException(
                'operation must be check, audit_all, audit_domain, parse_dim, show, units_of, of_unit or expr_vars.'
            );
        }
        foreach (['units' => 'units', 'constants' => 'constants', 'empirical' => 'empirical'] as $field => $rowKey) {
            if (array_key_exists($field, $input) && !is_array($input[$field])) {
                throw new InvalidArgumentException($field . ' must be a list of rows.');
            }
        }
        if (array_key_exists('consts_enabled', $input) && !is_bool($input['consts_enabled'])) {
            throw new InvalidArgumentException('consts_enabled must be a bool.');
        }

        $analyzer = new self(
            array_key_exists('units', $input) ? array_values($input['units']) : $this->unitRows,
            array_key_exists('constants', $input) ? array_values($input['constants']) : $this->constRows,
            array_key_exists('empirical', $input) ? array_values($input['empirical']) : $this->empRows
        );
        if (array_key_exists('consts_enabled', $input)) {
            $analyzer->consts = $input['consts_enabled'];
        }

        $result = match ($operation) {
            'check' => $analyzer->check(
                $this->requireString($input, 'expr'),
                $this->requireArray($input, 'var_units'),
                $this->optionalString($input, 'result_unit', '')
            ),
            'audit_all' => $analyzer->auditAll($this->requireArray($input, 'domains')),
            'audit_domain' => $analyzer->auditDomain(
                $this->requireString($input, 'name'),
                $this->requireArray($input, 'spec')
            ),
            'parse_dim' => self::parseDim($this->requireString($input, 'dim')),
            'show' => self::show($this->optionalDim($input)),
            'units_of' => $analyzer->unitsOf($this->requireArray($input, 'dim')),
            'of_unit' => $analyzer->ofUnit($this->requireString($input, 'unit')),
            'expr_vars' => $analyzer->exprVars($this->requireString($input, 'expr')),
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    /** @return array<string,mixed> */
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

    public static function fromRows(array $unitRows, array $constRows = [], array $empRows = []): self
    {
        return new self($unitRows, $constRows, $empRows);
    }

    /** "M1 L-3" -> ['M' => 1.0, 'L' => -3.0]; unknown symbols are ignored, as in the data. */
    public static function parseDim(string $s): array
    {
        $d = [];
        foreach (preg_split('/\s+/', trim($s)) ?: [] as $p) {
            if (preg_match('/^([A-Z])(-?\d+(?:\.\d+)?)$/', $p, $m) && in_array($m[1], self::BASE, true)) {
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
        $out = [];
        foreach (self::BASE as $b) {
            if (isset($d[$b])) {
                $out[] = $b . (fmod((float) $d[$b], 1.0) == 0.0 ? (int) $d[$b] : $d[$b]);
            }
        }
        return implode(' ', $out);
    }

    private static function norm(array $d): array
    {
        $o = [];
        foreach (self::BASE as $b) {
            if (isset($d[$b]) && abs((float) $d[$b]) > 1e-9) {
                $o[$b] = round((float) $d[$b], 6);
            }
        }
        return $o;
    }

    private static function eq(?array $a, ?array $b): bool
    {
        if ($a === null || $b === null) {
            return $a === $b;
        }
        $a = self::norm($a);
        $b = self::norm($b);
        if (count($a) !== count($b)) {
            return false;
        }
        foreach ($a as $k => $v) {
            if (!isset($b[$k]) || abs($v - $b[$k]) > 1e-6) {
                return false;
            }
        }
        return true;
    }

    /** Units from data with this dimension. */
    public function unitsOf(array $dim): array
    {
        $want = self::norm($dim);
        return array_keys(array_filter($this->unit, static fn($d) => self::eq($d, $want)));
    }

    /** Dimension of a unit from data; missing row or empty unit means null (unknown). */
    public function ofUnit(string $u): ?array
    {
        $u = trim($u);
        return $u !== '' && array_key_exists($u, $this->unit) ? $this->unit[$u] : null;
    }

    /** Dimension of a unit: a previously inferred array is normalized, otherwise looked up in the table. */
    private function resolve(mixed $u): ?array
    {
        if (is_array($u)) {
            return self::norm($u);
        }
        return $this->ofUnit((string) $u);
    }

    // ==========================================================================================
    // Single expression analysis (compatible with the basic dimensional check)
    // ==========================================================================================

    /**
     * check(expr, [quantity => unit|dimension], result unit) ->
     *   {status, got, want, errors, missing, const, inferred, empirical}
     */
    public function check(string $expr, array $varUnits, string $resultUnit = ''): array
    {
        $vals = [];
        foreach ($varUnits as $n => $u) {
            $vals[(string) $n] = $this->resolve($u);
        }
        $want = $this->resolve($resultUnit);

        $this->learnedConst = [];
        $this->empUsed = [];
        try {
            $root = $this->parse($expr);
        } catch (\Throwable $e) {
            return [
                'status' => 'unknown',
                'got' => null,
                'want' => $want,
                'errors' => ['parse'],
                'missing' => [],
                'const' => false,
                'coefficient' => null,
                'inferred' => [],
                'empirical' => [],
            ];
        }

        $learn = [];
        $miss = [];
        $errors = [];
        for ($try = 0; $try < 6; $try++) {
            $learn = [];
            $miss = [];
            $errors = [];
            $v = $this->evalNode($root, $vals, $learn, $miss, $errors);
            if ($learn === []) {
                break;
            }
            foreach ($learn as $n => $d) {
                $vals[$n] = $d;
            }
        }
        if ($want !== null) {
            $learnForced = [];
            $this->forceNode($root, $want, $vals, $learnForced);
            if ($learnForced !== []) {
                foreach ($learnForced as $n => $d) {
                    $vals[$n] = $d;
                }
                $miss = [];
                $errors = [];
                $v = $this->evalNode($root, $vals, $learn, $miss, $errors);
            }
        }

        $got = $v['d'];
        if ($got === 'any') {
            return [
                'status' => $want === null ? 'no_unit' : 'ok',
                'got' => $want,
                'want' => $want,
                'errors' => $errors,
                'missing' => [],
                'const' => true,
                'coefficient' => null,
                'inferred' => $learnForced ?? [],
                'empirical' => $this->empReport(),
            ];
        }
        $status = $errors !== [] ? 'inner'
            : ($got === null ? 'unknown'
                : ($want === null ? 'no_unit' : (self::eq($got, $want) ? 'ok' : 'mismatch')));
        $coef = null;
        if ($status === 'mismatch' && is_array($got) && is_array($want) && isset($root) && $this->hasLiteral($root)) {
            // An empirical coefficient: a numeric multiplier of the formula carries
            // the missing dimension (49.5, 9550 and similar). This proposes data,
            // not silent forgiveness: the row remains mismatched until the
            // coefficient unit is explicit.
            $coef = [];
            foreach (self::BASE as $b) {
                $v = ($want[$b] ?? 0.0) - ($got[$b] ?? 0.0);
                if (abs($v) > 1e-9) {
                    $coef[$b] = round($v, 6);
                }
            }
        }
        return [
            'status' => $status,
            'got' => $got,
            'want' => $want,
            'errors' => $errors,
            'missing' => array_keys($miss),
            'const' => false,
            'coefficient' => $coef,
            'inferred' => $learnForced ?? [],
            'empirical' => $this->empReport(),
        ];
    }

    private function empReport(): array
    {
        $r = [];
        foreach ($this->empUsed as $lit => $_) {
            $r[$lit] = $this->const[$lit] ?? ($this->emp[$lit] ?? null);
        }
        foreach ($this->learnedConst as $lit => $d) {
            if (!isset($r[$lit])) {
                $r[$lit] = $d;
            }
        }
        return $r;
    }

    // ==========================================================================================
    // Domain analysis and whole-base coverage
    // ==========================================================================================

    /**
     * Whole-base analysis: $domains = [name => ['vars' => [[var, unit]...],
     * 'calcs' => [[id, var, expr, code]...], 'rules' => [code => unit|dim],
     * 'children' => [[child, prefix, map]...], 'title' => ...]].
     * Returns coverage, per-domain dimensions and coverage, free scale and
     * unresolved rows.
     */
    public function auditAll(array $domains): array
    {
        $resolved = [];
        $declared = [];
        foreach ($domains as $name => $spec) {
            $u = [];
            foreach ($spec['vars'] ?? [] as $v) {
                $var = (string) $v['var'];
                $d = $this->resolve((string) ($v['unit'] ?? ''));
                if ($d !== null) {
                    $u[$var] = $d;
                }
                $declared[$name][$var] = ($v['unit'] ?? '') !== '';
            }
            foreach ($spec['calcs'] ?? [] as $c) {
                $code = (string) ($c['code'] ?? '');
                if ($code !== '' && !isset($u[(string) $c['var']]) && isset(($spec['rules'] ?? [])[$code])) {
                    $d = $this->resolve(($spec['rules'] ?? [])[$code]);
                    if ($d !== null) {
                        $u[(string) $c['var']] = $d;
                    }
                }
            }
            $resolved[$name] = $u;
        }

        $passes = $this->propagate($domains, $resolved);

        // Free scale: an external input without a formula (a component without
        // a reference dimension) is defined only up to a multiplier. Normalize
        // it to dimensionless and solve computed quantities in a second pass.
        $computed = [];
        foreach ($domains as $name => $spec) {
            foreach ($spec['calcs'] ?? [] as $c) {
                if (trim((string) ($c['expr'] ?? '')) !== '') {
                    $computed[$name][(string) $c['var']] = true;
                }
            }
        }
        $assumed = [];
        foreach ($domains as $name => $spec) {
            $need = [];
            foreach ($spec['calcs'] ?? [] as $c) {
                if (trim((string) ($c['expr'] ?? '')) === '') {
                    continue;
                }
                foreach ($this->exprVars((string) $c['expr']) as $n) {
                    if (($resolved[$name][$n] ?? null) === null && !isset($computed[$name][$n])) {
                        $need[$n] = true;
                    }
                }
            }
            foreach (array_keys($need) as $n) {
                $resolved[$name][$n] = [];
                $assumed[] = ['domain' => $name, 'var' => $n];
            }
        }
        $this->propagate($domains, $resolved);

        // Final analysis and coverage.
        $total = 0;
        $covered = 0;
        $checked = 0;
        $ok = 0;
        $report = [];
        $errors = [];
        $uncovered = [];
        $statuses = ['ok' => 0, 'mismatch' => 0, 'inner' => 0, 'unknown' => 0, 'no_unit' => 0, 'const' => 0];
        foreach ($domains as $name => $spec) {
            $dTotal = 0;
            $dCovered = 0;
            $dOk = 0;
            $dChecked = 0;
            $dUncov = [];
            foreach ($spec['calcs'] ?? [] as $c) {
                $expr = (string) ($c['expr'] ?? '');
                if (trim($expr) === '') {
                    continue;
                }
                $dTotal++;
                $total++;
                $var = (string) $c['var'];
                $want = $resolved[$name][$var] ?? null;
                $learn = [];
                $miss = [];
                $errs = [];
                $root = $this->parse($expr);
                $v = $this->evalNode($root, $resolved[$name], $learn, $miss, $errs);
                $got = $v['d'];
                $isCovered = is_array($got) || $got === 'any';
                if ($isCovered) {
                    $covered++;
                    $dCovered++;
                } else {
                    $row = [
                        'domain' => $name,
                        'id' => $c['id'] ?? '',
                        'var' => $var,
                        'expr' => $expr,
                        'missing' => array_keys($miss),
                    ];
                    $dUncov[] = $row;
                    $uncovered[] = $row;
                }
                if ($got === 'any') {
                    $statuses['const']++;
                    $dOk++;
                    $ok++;
                    continue;
                }
                if ($errs !== []) {
                    $statuses['inner']++;
                    if ($isCovered) {
                        $checked++;
                        $dChecked++;
                    }
                    $errors[] = [
                        'domain' => $name,
                        'id' => $c['id'] ?? '',
                        'var' => $var,
                        'expr' => $expr,
                        'status' => 'inner',
                        'errors' => $errs,
                    ];
                    continue;
                }
                if ($got === null) {
                    $statuses['unknown']++;
                    continue;
                }
                if ($want === null) {
                    $statuses['no_unit']++;
                    continue;
                }
                $checked++;
                $dChecked++;
                if (self::eq($got, $want)) {
                    $statuses['ok']++;
                    $dOk++;
                    $ok++;
                } else {
                    $statuses['mismatch']++;
                    $coef = null;
                    if (is_array($got) && is_array($want) && $this->hasLiteral($root)) {
                        $coef = [];
                        foreach (self::BASE as $b) {
                            $dv = ($want[$b] ?? 0.0) - ($got[$b] ?? 0.0);
                            if (abs($dv) > 1e-9) {
                                $coef[$b] = round($dv, 6);
                            }
                        }
                    }
                    $errors[] = [
                        'domain' => $name,
                        'id' => $c['id'] ?? '',
                        'var' => $var,
                        'expr' => $expr,
                        'status' => 'mismatch',
                        'got' => self::show($got),
                        'want' => self::show($want),
                        'coefficient' => $coef === null ? null : self::show($coef),
                    ];
                }
            }
            $report[$name] = [
                'total' => $dTotal,
                'covered' => $dCovered,
                'checked' => $dChecked,
                'ok' => $dOk,
                'coverage' => $dTotal ? $dCovered / $dTotal : 1.0,
                'correct' => $dChecked ? $dOk / $dChecked : 1.0,
                'uncovered' => $dUncov,
                'units' => $resolved[$name],
            ];
        }

        return [
            'domains' => count($domains),
            'total' => $total,
            'covered' => $covered,
            'checked' => $checked,
            'ok' => $ok,
            'coverage' => $total ? $covered / $total : 1.0,
            'correct' => $checked ? $ok / $checked : 1.0,
            'statuses' => $statuses,
            'report' => $report,
            'errors' => $errors,
            'uncovered' => $uncovered,
            'assumed' => $assumed,
            'passes' => $passes,
        ];
    }

    /**
     * Forward and backward inference to a fixed point: child-domain inputs,
     * prefix transfer of child results into the parent, formula analysis with
     * backward distribution of dimension inside an expression. Returns the
     * number of passes.
     */
    private function propagate(array $domains, array &$resolved): int
    {
        $passes = 0;
        for (; $passes < 24; $passes++) {
            $changed = false;
            // 1. Child-domain inputs take dimensions from the parent through
            // the "child=parent" map.
            foreach ($domains as $p => $spec) {
                foreach ($spec['children'] ?? [] as $ch) {
                    $child = (string) $ch['child'];
                    if (!isset($resolved[$child])) {
                        continue;
                    }
                    foreach ($this->parseMap((string) ($ch['map'] ?? '')) as [$cv, $pv]) {
                        $pd = $resolved[$p][$pv] ?? null;
                        if ($pd !== null && ($resolved[$child][$cv] ?? null) === null) {
                            $resolved[$child][$cv] = $pd;
                            $changed = true;
                        }
                    }
                }
            }
            // 2. Computed quantities of a child domain are visible to the
            // parent under the child prefix.
            foreach ($domains as $p => $spec) {
                foreach ($spec['children'] ?? [] as $ch) {
                    $child = (string) $ch['child'];
                    if (!isset($resolved[$child])) {
                        continue;
                    }
                    $pre = (string) ($ch['prefix'] ?? '');
                    foreach ($resolved[$child] as $v => $d) {
                        $key = $pre === '' ? (string) $v : $pre . '_' . $v;
                        if (!isset($resolved[$p][$key])) {
                            $resolved[$p][$key] = $d;
                            $changed = true;
                        }
                    }
                }
            }
            // 3. Direct formula analysis and backward inference inside a formula.
            foreach ($domains as $p => $spec) {
                foreach ($spec['calcs'] ?? [] as $c) {
                    $expr = (string) ($c['expr'] ?? '');
                    if (trim($expr) === '') {
                        continue;
                    }
                    $learn = [];
                    $miss = [];
                    $errors = [];
                    try {
                        $root = $this->parse($expr);
                    } catch (\Throwable $e) {
                        continue;
                    }
                    for ($t = 0; $t < 4; $t++) {
                        $learn = [];
                        $miss = [];
                        $errors = [];
                        $v = $this->evalNode($root, $resolved[$p], $learn, $miss, $errors);
                        if ($learn === []) {
                            break;
                        }
                        foreach ($learn as $n => $d) {
                            if (($resolved[$p][$n] ?? null) === null) {
                                $resolved[$p][$n] = $d;
                                $changed = true;
                            }
                        }
                    }
                    $var = (string) $c['var'];
                    if (is_array($v['d']) && ($resolved[$p][$var] ?? null) === null) {
                        $resolved[$p][$var] = $v['d'];
                        $changed = true;
                    }
                }
            }
            if (!$changed) {
                break;
            }
        }
        return $passes;
    }

    /** One domain: handy for tests and focused analysis. */
    public function auditDomain(string $name, array $spec): array
    {
        $r = $this->auditAll([$name => $spec]);
        return $r['report'][$name] + [
            'coverage' => $r['coverage'],
            'errors' => $r['errors'],
            'assumed' => $r['assumed'],
        ];
    }

    /** "u=us; t2=t1" -> [['u','us'], ...] */
    private function parseMap(string $map): array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode(';', $map))) as $pair) {
            if (!str_contains($pair, '=')) {
                continue;
            }
            [$a, $b] = array_map('trim', explode('=', $pair, 2));
            if ($a !== '' && $b !== '') {
                $out[] = [$a, $b];
            }
        }
        return $out;
    }

    /** Names of quantities in an expression (without functions and pi). */
    public function exprVars(string $expr): array
    {
        preg_match_all('/[A-Za-z_]\w*/', $expr, $m);
        return array_values(array_unique(array_diff($m[0], [...self::FUNCS, 'pi'])));
    }

    /** The expression contains a numeric multiplier (empirical coefficient) that may carry the missing dimension. */
    private function hasLiteral(array $node): bool
    {
        switch ($node['t']) {
            case 'num':
                return (string) $node['lit'] !== 'pi';
            case 'neg':
                return $this->hasLiteral($node['a']);
            case 'bin':
                return $this->hasLiteral($node['a']) || $this->hasLiteral($node['b']);
            case 'call':
                foreach ($node['a'] as $a) {
                    if ($this->hasLiteral($a)) {
                        return true;
                    }
                }
                return false;
        }
        return false;
    }

    // ==========================================================================================
    // Expression tree parser
    // ==========================================================================================

    /** @var list<string> */
    private array $toks = [];
    private int $pos = 0;

    private function parse(string $expr): array
    {
        if (isset($this->astCache[$expr])) {
            return $this->astCache[$expr];
        }
        preg_match_all('/\d+(?:\.\d+)?(?:[eE][-+]?\d+)?|[A-Za-z_]\w*|\*\*|[-+*\/^(),]/', $expr, $m);
        $this->toks = $m[0];
        $this->pos = 0;
        if ($this->toks === []) {
            throw new \RuntimeException('dims.empty');
        }
        $node = $this->pSum();
        if ($this->pos !== count($this->toks)) {
            throw new \RuntimeException('dims.tail');
        }
        $this->astCache[$expr] = $node;
        return $node;
    }

    private function peek(): ?string
    {
        return $this->toks[$this->pos] ?? null;
    }

    private function eat(string $t): void
    {
        if ($this->peek() !== $t) {
            throw new \RuntimeException('dims.expect');
        }
        $this->pos++;
    }

    private function pSum(): array
    {
        $a = $this->pProd();
        while (in_array($this->peek(), ['+', '-'], true)) {
            $op = $this->toks[$this->pos++];
            $b = $this->pProd();
            $a = ['t' => 'bin', 'op' => $op, 'a' => $a, 'b' => $b];
        }
        return $a;
    }

    private function pProd(): array
    {
        $a = $this->pPow();
        while (in_array($this->peek(), ['*', '/'], true)) {
            $op = $this->toks[$this->pos++];
            $b = $this->pPow();
            $a = ['t' => 'bin', 'op' => $op, 'a' => $a, 'b' => $b];
        }
        return $a;
    }

    private function pPow(): array
    {
        $a = $this->pUnary();
        if (in_array($this->peek(), ['^', '**'], true)) {
            $this->pos++;
            $b = $this->pPow();
            return ['t' => 'bin', 'op' => '^', 'a' => $a, 'b' => $b];
        }
        return $a;
    }

    private function pUnary(): array
    {
        if ($this->peek() === '-') {
            $this->pos++;
            return ['t' => 'neg', 'a' => $this->pUnary()];
        }
        if ($this->peek() === '+') {
            $this->pos++;
            return $this->pUnary();
        }
        return $this->pPrimary();
    }

    private function pPrimary(): array
    {
        $t = $this->peek();
        if ($t === null) {
            throw new \RuntimeException('dims.end');
        }
        if ($t === '(') {
            $this->pos++;
            $v = $this->pSum();
            $this->eat(')');
            return $v;
        }
        $this->pos++;
        if (is_numeric($t)) {
            return ['t' => 'num', 'v' => (float) $t, 'lit' => $t];
        }
        if (!preg_match('/^[A-Za-z_]\w*$/', $t)) {
            throw new \RuntimeException('dims.token');
        }
        if ($this->peek() === '(') {
            $this->pos++;
            $args = [];
            if ($this->peek() !== ')') {
                $args[] = $this->pSum();
                while ($this->peek() === ',') {
                    $this->pos++;
                    $args[] = $this->pSum();
                }
            }
            $this->eat(')');
            return ['t' => 'call', 'f' => strtolower($t), 'a' => $args];
        }
        if ($t === 'pi') {
            return ['t' => 'num', 'v' => M_PI, 'lit' => 'pi'];
        }
        return ['t' => 'var', 'name' => $t];
    }

    // ==========================================================================================
    // Node dimension evaluation with backward inference
    // ==========================================================================================

    /**
     * Returns ['d' => array|null|'any', 'n' => ?float].
     * $learn: inferred dimensions of undeclared quantities; $miss: unresolved
     * names; $errors: violations.
     */
    private function evalNode(array $node, array $vals, array &$learn, array &$miss, array &$errors): array
    {
        switch ($node['t']) {
            case 'num':
                $lit = (string) $node['lit'];
                if (isset($this->const[$lit]) && $this->consts) {
                    $this->empUsed[$lit] = true;
                    return ['d' => $this->const[$lit], 'n' => $node['v']];
                }
                if (isset($this->emp[$lit])) {
                    $this->empUsed[$lit] = true;
                    return ['d' => $this->emp[$lit], 'n' => $node['v']];
                }
                return ['d' => 'any', 'n' => $node['v']];

            case 'var':
                $n = (string) $node['name'];
                if (array_key_exists($n, $vals) && $vals[$n] !== null) {
                    return ['d' => self::norm($vals[$n]), 'n' => null];
                }
                if (array_key_exists($n, $learn)) {
                    return ['d' => self::norm($learn[$n]), 'n' => null];
                }
                $miss[$n] = true;
                return ['d' => null, 'n' => null];

            case 'neg':
                $v = $this->evalNode($node['a'], $vals, $learn, $miss, $errors);
                return ['d' => $v['d'], 'n' => $v['n'] === null ? null : -$v['n']];

            case 'bin':
                $a = $this->evalNode($node['a'], $vals, $learn, $miss, $errors);
                $b = $this->evalNode($node['b'], $vals, $learn, $miss, $errors);
                return $this->evalBin($node['op'], $a, $b, $node['a'], $node['b'], $vals, $learn, $miss, $errors);

            case 'call':
                return $this->evalCall((string) $node['f'], $node['a'], $vals, $learn, $miss, $errors);
        }
        return ['d' => null, 'n' => null];
    }

    private function evalBin(
        string $op,
        array $a,
        array $b,
        array $na,
        array $nb,
        array $vals,
        array &$learn,
        array &$miss,
        array &$errors
    ): array {
        if ($op === '+' || $op === '-') {
            $r = $this->same($a, $b, $op, $na, $nb, $vals, $learn, $miss, $errors);
            if ($a['n'] !== null && $b['n'] !== null) {
                $r['n'] = $op === '+' ? $a['n'] + $b['n'] : $a['n'] - $b['n'];
            }
            return $r;
        }
        $da = $a['d'];
        $db = $b['d'];
        if ($op === '^') {
            if ($db === null) {
                // A dimensionless base yields a dimensionless result for any exponent;
                // otherwise the exponent value is required.
                if ($da === 'any' || $da === []) {
                    return ['d' => $da, 'n' => null];
                }
                $miss['^'] = true;
                return ['d' => null, 'n' => null];
            }
            if ($db === 'any' || $db === []) {
                if ($da === 'any' || $da === null) {
                    return ['d' => $da, 'n' => null];
                }
                if ($da === []) {
                    return ['d' => [], 'n' => null];
                }
                if ($b['n'] === null) {
                    $miss['^'] = true;
                    return ['d' => null, 'n' => null];
                }
                return ['d' => self::norm(array_map(static fn($v) => $v * $b['n'], $da)), 'n' => null];
            }
            $errors[] = ['op' => '^', 'left' => self::show(is_array($db) ? $db : null), 'right' => '1'];
            return ['d' => null, 'n' => null];
        }
        // * and /
        if ($da === null || $db === null) {
            return ['d' => null, 'n' => null];
        }
        $n = $a['n'] !== null && $b['n'] !== null && ($op === '*' || abs($b['n']) > 1e-12)
            ? ($op === '*' ? $a['n'] * $b['n'] : $a['n'] / $b['n'])
            : null;
        if ($da === 'any' && $db === 'any') {
            return ['d' => 'any', 'n' => $n];
        }
        $x = $da === 'any' ? [] : $da;
        $y = $db === 'any' ? [] : $db;
        $d = $x;
        foreach ($y as $k => $v) {
            $d[$k] = ($d[$k] ?? 0) + ($op === '*' ? $v : -$v);
        }
        return ['d' => self::norm($d), 'n' => $n];
    }

    /** Addition/subtraction: dimensions are equal; an unknown side takes the known side's dimension. */
    private function same(
        array $a,
        array $b,
        string $op,
        array $na,
        array $nb,
        array $vals,
        array &$learn,
        array &$miss,
        array &$errors
    ): array {
        $da = $a['d'];
        $db = $b['d'];
        if ($da === 'any' && $db === 'any') {
            return ['d' => 'any', 'n' => null];
        }
        if ($da === 'any') {
            return ['d' => $db, 'n' => null];
        }
        if ($db === 'any') {
            return ['d' => $da, 'n' => null];
        }
        if ($da === null && is_array($db)) {
            $this->forceNode($na, $db, $vals, $learn);
            return ['d' => $db, 'n' => null];
        }
        if ($db === null && is_array($da)) {
            $this->forceNode($nb, $da, $vals, $learn);
            return ['d' => $da, 'n' => null];
        }
        if ($da === null || $db === null) {
            return ['d' => null, 'n' => null];
        }
        if (!self::eq($da, $db)) {
            $errors[] = ['op' => $op, 'left' => self::show($da), 'right' => self::show($db)];
        }
        return ['d' => $da, 'n' => null];
    }

    private function evalCall(
        string $f,
        array $args,
        array $vals,
        array &$learn,
        array &$miss,
        array &$errors
    ): array {
        $ev = function (int $i) use ($args, $vals, &$learn, &$miss, &$errors): array {
            return isset($args[$i])
                ? $this->evalNode($args[$i], $vals, $learn, $miss, $errors)
                : ['d' => null, 'n' => null];
        };
        switch ($f) {
            case 'min':
            case 'max':
                if ($args === []) {
                    return ['d' => null, 'n' => null];
                }
                $r = $ev(0);
                for ($i = 1; $i < count($args); $i++) {
                    $r = $this->same($r, $ev($i), $f, $args[0], $args[$i], $vals, $learn, $miss, $errors);
                }
                return ['d' => $r['d'], 'n' => null];

            case 'abs':
            case 'round':
            case 'floor':
            case 'ceil':
                return ['d' => $ev(0)['d'], 'n' => null];

            case 'sign':
                return ['d' => [], 'n' => null];

            case 'sqrt':
                $d = $ev(0)['d'];
                return [
                    'd' => ($d === null || $d === 'any')
                        ? $d
                        : self::norm(array_map(static fn($v) => $v / 2, $d)),
                    'n' => null,
                ];

            case 'cbrt':
                $d = $ev(0)['d'];
                return [
                    'd' => ($d === null || $d === 'any')
                        ? $d
                        : self::norm(array_map(static fn($v) => $v / 3, $d)),
                    'n' => null,
                ];

            case 'exp':
            case 'ln':
            case 'log':
            case 'log10':
            case 'sin':
            case 'cos':
            case 'tan':
            case 'asin':
            case 'acos':
            case 'atan':
                $d = $ev(0)['d'];
                if (is_array($d) && $d !== []) {
                    $errors[] = ['op' => $f, 'left' => self::show($d), 'right' => '1'];
                }
                return ['d' => [], 'n' => null];

            case 'atan2':
                if (count($args) >= 2) {
                    $this->same($ev(0), $ev(1), 'atan2', $args[0], $args[1], $vals, $learn, $miss, $errors);
                }
                return ['d' => [], 'n' => null];

            case 'hypot':
                if ($args === []) {
                    return ['d' => null, 'n' => null];
                }
                $r = $ev(0);
                for ($i = 1; $i < count($args); $i++) {
                    $r = $this->same($r, $ev($i), 'hypot', $args[0], $args[$i], $vals, $learn, $miss, $errors);
                }
                return ['d' => $r['d'], 'n' => null];

            case 'pow':
                $a = $ev(0);
                $b = $ev(1);
                if ($b['d'] !== null && $b['d'] !== 'any' && $b['d'] !== []) {
                    $errors[] = ['op' => 'pow', 'left' => self::show(is_array($b['d']) ? $b['d'] : null), 'right' => '1'];
                }
                if ($b['n'] !== null && is_array($a['d']) && $a['d'] !== []) {
                    return ['d' => self::norm(array_map(static fn($v) => $v * $b['n'], $a['d'])), 'n' => null];
                }
                return ['d' => $a['d'], 'n' => null];

            case 'tab':
                // tab(x, x1, y1, x2, y2, ...): nodes x and x1... share a dimension,
                // values y1... share the result dimension.
                if (count($args) < 3) {
                    return ['d' => null, 'n' => null];
                }
                $x = $ev(0);
                for ($i = 1; $i < count($args); $i += 2) {
                    if (isset($args[$i])) {
                        $this->same($x, $ev($i), 'tab', $args[0], $args[$i], $vals, $learn, $miss, $errors);
                    }
                }
                $val = isset($args[2]) ? $ev(2) : ['d' => null, 'n' => null];
                for ($i = 4; $i < count($args); $i += 2) {
                    if (isset($args[$i])) {
                        $val = $this->same($val, $ev($i), 'tab', $args[2], $args[$i], $vals, $learn, $miss, $errors);
                    }
                }
                return ['d' => $val['d'], 'n' => null];

            case 'ifz':
                $a = $ev(0);
                $b = $ev(1);
                $r = $this->same(
                    ['d' => $a['d'], 'n' => null],
                    ['d' => $b['d'], 'n' => null],
                    'ifz',
                    $args[0] ?? ['t' => 'num', 'v' => 0, 'lit' => '0'],
                    $args[1] ?? ['t' => 'num', 'v' => 0, 'lit' => '0'],
                    $vals,
                    $learn,
                    $miss,
                    $errors
                );
                return ['d' => $r['d'], 'n' => null];

            case 'step':
                $ev(0);
                return ['d' => [], 'n' => null];

            case 'deriv':
            case 'd':
            case 'partial':
                if (count($args) < 2) {
                    return ['d' => null, 'n' => null];
                }
                return $this->derivative(
                    $ev(0)['d'],
                    $this->evalNode($args[1], $vals, $learn, $miss, $errors)['d'],
                    1.0
                );

            case 'dd':
                if (count($args) < 2) {
                    return ['d' => null, 'n' => null];
                }
                $n = isset($args[2])
                    ? $this->evalNode($args[2], $vals, $learn, $miss, $errors)['n']
                    : 1.0;
                return $this->derivative(
                    $ev(0)['d'],
                    $this->evalNode($args[1], $vals, $learn, $miss, $errors)['d'],
                    $n ?? 1.0
                );
        }
        $miss[$f] = true;
        return ['d' => null, 'n' => null];
    }

    private function derivative($fd, $xd, float $n): array
    {
        if ($fd === null || $xd === null) {
            return ['d' => null, 'n' => null];
        }
        if ($fd === 'any' || $xd === 'any') {
            return ['d' => 'any', 'n' => null];
        }
        $d = $fd;
        foreach ($xd as $k => $v) {
            $d[$k] = ($d[$k] ?? 0) - $v * $n;
        }
        return ['d' => self::norm($d), 'n' => null];
    }

    // ==========================================================================================
    // Backward inference: distribute a dimension to an unknown part of an expression
    // ==========================================================================================

    private function forceNode(array $node, array $dim, array $vals, array &$learn): void
    {
        $dim = self::norm($dim);
        switch ($node['t']) {
            case 'num':
                if ($dim !== []) {
                    $this->learnedConst[(string) $node['lit']] = $dim;
                }
                return;
            case 'var':
                $n = (string) $node['name'];
                if (!array_key_exists($n, $vals) || $vals[$n] === null) {
                    $learn[$n] = $dim;
                }
                return;
            case 'neg':
                $this->forceNode($node['a'], $dim, $vals, $learn);
                return;
            case 'bin':
                $this->forceBin($node, $dim, $vals, $learn);
                return;
            case 'call':
                $this->forceCall($node, $dim, $vals, $learn);
                return;
        }
    }

    private function forceBin(array $node, array $dim, array $vals, array &$learn): void
    {
        $op = $node['op'];
        if ($op === '+' || $op === '-') {
            $this->forceNode($node['a'], $dim, $vals, $learn);
            $this->forceNode($node['b'], $dim, $vals, $learn);
            return;
        }
        if ($op === '^') {
            $k = $this->numValue($node['b'], $vals);
            if ($k === null) {
                if ($dim === []) {
                    $this->forceNode($node['a'], [], $vals, $learn);
                }
                return;
            }
            if (abs($k) < 1e-9) {
                return;
            }
            $base = [];
            foreach ($dim as $k2 => $v) {
                $base[$k2] = $v / $k;
            }
            $this->forceNode($node['a'], self::norm($base), $vals, $learn);
            return;
        }
        // Multiplication/division: a numeric multiplier is dimensionless;
        // the dimension is distributed to the single unknown quantity.
        $fa = $this->forceable($node['a'], $vals);
        $fb = $this->forceable($node['b'], $vals);
        if ($op === '*') {
            if ($fa && !$fb) {
                $this->forceNode($node['a'], $dim, $vals, $learn);
                return;
            }
            if ($fb && !$fa) {
                $this->forceNode($node['b'], $dim, $vals, $learn);
                return;
            }
            if ($fa && $fb) {
                if ($this->isNumLike($node['a'], $vals)) {
                    $this->forceNode($node['b'], $dim, $vals, $learn);
                } elseif ($this->isNumLike($node['b'], $vals)) {
                    $this->forceNode($node['a'], $dim, $vals, $learn);
                }
            }
            return;
        }
        // Division
        if ($fa && !$fb) {
            $this->forceNode($node['a'], $dim, $vals, $learn);
            return;
        }
        if ($fb && !$fa) {
            $inv = [];
            foreach ($dim as $k => $v) {
                $inv[$k] = -$v;
            }
            $this->forceNode($node['b'], self::norm($inv), $vals, $learn);
            return;
        }
        if ($fa && $fb) {
            if ($this->isNumLike($node['a'], $vals)) {
                $inv = [];
                foreach ($dim as $k => $v) {
                    $inv[$k] = -$v;
                }
                $this->forceNode($node['b'], self::norm($inv), $vals, $learn);
            } elseif ($this->isNumLike($node['b'], $vals)) {
                $this->forceNode($node['a'], $dim, $vals, $learn);
            }
        }
    }

    private function forceCall(array $node, array $dim, array $vals, array &$learn): void
    {
        $f = (string) $node['f'];
        $args = $node['a'];
        switch ($f) {
            case 'abs':
            case 'round':
            case 'floor':
            case 'ceil':
                if (isset($args[0])) {
                    $this->forceNode($args[0], $dim, $vals, $learn);
                }
                return;
            case 'sqrt':
                $sq = [];
                foreach ($dim as $k => $v) {
                    $sq[$k] = $v * 2;
                }
                if (isset($args[0])) {
                    $this->forceNode($args[0], self::norm($sq), $vals, $learn);
                }
                return;
            case 'cbrt':
                $cb = [];
                foreach ($dim as $k => $v) {
                    $cb[$k] = $v * 3;
                }
                if (isset($args[0])) {
                    $this->forceNode($args[0], self::norm($cb), $vals, $learn);
                }
                return;
            case 'min':
            case 'max':
            case 'hypot':
                foreach ($args as $a) {
                    $this->forceNode($a, $dim, $vals, $learn);
                }
                return;
            case 'tab':
                if (isset($args[2])) {
                    $this->forceNode($args[2], $dim, $vals, $learn);
                }
                for ($i = 4; $i < count($args); $i += 2) {
                    if (isset($args[$i])) {
                        $this->forceNode($args[$i], $dim, $vals, $learn);
                    }
                }
                return;
            case 'ifz':
                if (isset($args[0])) {
                    $this->forceNode($args[0], $dim, $vals, $learn);
                }
                if (isset($args[1])) {
                    $this->forceNode($args[1], $dim, $vals, $learn);
                }
                return;
            case 'pow':
                if (isset($args[0])) {
                    $this->forceNode($args[0], $dim, $vals, $learn);
                }
                return;
            case 'deriv':
            case 'd':
            case 'partial':
            case 'dd':
                // The dimension of the derivative is already given; expressing it
                // through the argument is impossible without a value.
                return;
        }
    }

    /** Numeric value of a node if it evaluates without quantities (numbers, pi, powers of numbers). */
    private function numValue(array $node, array $vals): ?float
    {
        switch ($node['t']) {
            case 'num':
                return (float) $node['v'];
            case 'neg':
                $v = $this->numValue($node['a'], $vals);
                return $v === null ? null : -$v;
            case 'bin':
                $a = $this->numValue($node['a'], $vals);
                $b = $this->numValue($node['b'], $vals);
                if ($a === null || $b === null) {
                    return null;
                }
                return match ($node['op']) {
                    '+' => $a + $b,
                    '-' => $a - $b,
                    '*' => $a * $b,
                    '/' => abs($b) < 1e-12 ? null : $a / $b,
                    '^' => $a ** $b,
                };
        }
        return null;
    }

    /** The node contains exactly one unknown quantity and permits unambiguous distribution of dimension. */
    private function forceable(array $node, array $vals): bool
    {
        return count($this->freeVars($node, $vals)) === 1;
    }

    private function freeVars(array $node, array $vals): array
    {
        $out = [];
        $walk = function (array $n) use (&$walk, &$out, $vals): void {
            switch ($n['t']) {
                case 'var':
                    $name = (string) $n['name'];
                    if (!array_key_exists($name, $vals) || $vals[$name] === null) {
                        $out[$name] = true;
                    }
                    return;
                case 'neg':
                    $walk($n['a']);
                    return;
                case 'bin':
                    $walk($n['a']);
                    $walk($n['b']);
                    return;
                case 'call':
                    foreach ($n['a'] as $a) {
                        $walk($a);
                    }
                    return;
            }
        };
        $walk($node);
        return $out;
    }

    private function isNumLike(array $node, array $vals): bool
    {
        if ($node['t'] === 'num') {
            return true;
        }
        $learn = [];
        $miss = [];
        $errors = [];
        $d = $this->evalNode($node, $vals, $learn, $miss, $errors);
        return $d['d'] === 'any' || $d['d'] === [];
    }
}
