<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * 1D dimensional chain by the maximum-minimum method (GOST 16320): the
 * closing link as an algebraic sum of component links. Units are mm. A link
 * is ['nominal'=>mm,'es'=>mm,'ei'=>mm,'sign'=>+1|-1]; gap limits are given
 * alongside the chain as ['links'=>[...],'gap_min'=>mm,'gap_max'=>mm] or as
 * the second argument.
 *
 * Nominal values and deviations are computed in integer unit shares (1e-9 mm),
 * so the result does not accumulate binary error. A degenerate chain (empty
 * or negative tolerance) returns ok=false with a named reason.
 *
 * Besides calculating a prepared chain (solve), the class extracts 1D chains
 * along assembly axes from the mate graph (extract, solveAssembly): part
 * faces are nodes, a part size and a mate are edges, and a chain is a closed
 * contour. The closing link is physical: nominal A_delta = sum xi_i*A_i,
 * field midpoint E_c_delta = sum xi_i*E_ci, maximum-minimum tolerance
 * T_delta = sum T_i (GOST 16320).
 */
final class ToleranceChainSolver
{
    public const FORMAT = 'ithink-tolerance-chain/1';

    private const SCALE = 1000000000;
    private const EPS = 1e-12;

    /** Maximum-minimum method (full interchangeability): T_delta = sum T_i (GOST 16320). */
    public const MODE_MIN_MAX = 'min_max';
    /** Probabilistic method: T_delta = t*sqrt(sum xi_i^2*k_i^2*(T_i/3)^2), sigma_delta = T_delta/t (GOST 16320). */
    public const MODE_PROBABILISTIC = 'probabilistic';
    /** Scatter coefficient k_i by deviation distribution law (GOST 16320). */
    private const SCATTER = ['normal' => 1.0, 'gauss' => 1.0, 'uniform' => 1.73, 'equal' => 1.73, 'triangular' => 1.22, 'triangle' => 1.22];
    /** Default risk coefficient t: with t=3 the tail outside T_delta is 0.27 %. */
    private const RISK_DEFAULT = 3.0;

    /**
     * Pure operation wrapper used by the internal runtime. Accepts explicit
     * input maps and never opens SQL, databases or files.
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = ['operation', 'chain', 'gaps', 'assembly', 'options', 'need', 'catalog'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown tolerance chain field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'solve';
        if (!is_string($operation) || !in_array($operation, ['solve', 'extract', 'solve_assembly', 'select_fits'], true)) {
            throw new InvalidArgumentException('operation must be solve, extract, solve_assembly or select_fits.');
        }
        if (array_key_exists('chain', $input) && !is_array($input['chain'])) {
            throw new InvalidArgumentException('chain must be an array.');
        }
        if (array_key_exists('gaps', $input) && $input['gaps'] !== null && !is_array($input['gaps'])) {
            throw new InvalidArgumentException('gaps must be an array or null.');
        }
        if (array_key_exists('assembly', $input) && !is_array($input['assembly'])) {
            throw new InvalidArgumentException('assembly must be an array.');
        }
        if (array_key_exists('options', $input) && !is_array($input['options'])) {
            throw new InvalidArgumentException('options must be an array.');
        }
        if (array_key_exists('need', $input) && !is_array($input['need'])) {
            throw new InvalidArgumentException('need must be an array.');
        }
        if (array_key_exists('catalog', $input) && !is_array($input['catalog'])) {
            throw new InvalidArgumentException('catalog must be a list of rows.');
        }
        $result = match ($operation) {
            'solve' => $this->solve($input['chain'] ?? [], $input['gaps'] ?? null),
            'extract' => $this->extract($input['assembly'] ?? [], $input['options'] ?? []),
            'solve_assembly' => $this->solveAssembly($input['assembly'] ?? [], $input['options'] ?? []),
            'select_fits' => $this->selectFits($input['need'] ?? [], $input['catalog'] ?? []),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * Closing link physically: nominal A_delta = sum xi_i*A_i, field midpoint
     * E_c_delta = sum xi_i*E_ci, tolerance T_delta (maximum-minimum
     * T_delta = sum T_i or probabilistic T_delta = t*sqrt(sum xi_i^2*k_i^2*(T_i/3)^2),
     * GOST 16320), hence es = E_c_delta + T_delta/2, ei = E_c_delta - T_delta/2,
     * and absolute gap limits A_delta+ei ... A_delta+es.
     *
     * @param array $chain links, mode (min_max|probabilistic), risk, scatter, gap_min, gap_max
     * @param array{gap_min?:float|int,gap_max?:float|int}|null $gaps
     * @return array{ok:bool,nominal:float,es:float,ei:float,tolerance:float,min_abs:float,max_abs:float,gap_min:?float,gap_max:?float,pass:?bool,mode:string,risk:?float,sigma:?float,prob_reject:?float,error:?string}
     */
    public function solve(array $chain, ?array $gaps = null): array
    {
        try {
            return $this->run($chain, $gaps);
        } catch (\Throwable $e) {
            return $this->fail('calculation error: ' . $e->getMessage());
        }
    }

    private function run(array $chain, ?array $gaps): array
    {
        $links = $this->links($chain);
        if ($links === []) return $this->fail('empty chain');

        $mode = $this->mode($chain['mode'] ?? null);
        if ($mode === null) return $this->fail('mode');

        $bounds = $this->bounds($chain, $gaps);
        if (is_string($bounds)) return $this->fail($bounds, 0, 0, 0, null, null, $mode);
        [$gapMin, $gapMax] = $bounds;

        $nominal = $mid = $tolMax = 0;
        $variance = 0.0;
        $scatter = $this->scatterMap($chain);
        foreach ($links as $i => $link) {
            if (!is_array($link)) return $this->fail("link {$i}: not an object", 0, 0, 0, null, null, $mode);

            $nominalUnits = $this->units($link['nominal'] ?? null);
            $esUnits = $this->units($link['es'] ?? 0);
            $eiUnits = $this->units($link['ei'] ?? 0);
            if ($nominalUnits === null) return $this->fail("link {$i}: nominal is not a number", 0, 0, 0, null, null, $mode);
            if ($esUnits === null || $eiUnits === null) return $this->fail("link {$i}: deviation is not a number", 0, 0, 0, null, null, $mode);

            $sign = (int)($link['sign'] ?? 1);
            if ($sign !== 1 && $sign !== -1) return $this->fail("link {$i}: sign must be +1 or -1", 0, 0, 0, null, null, $mode);

            $tol = $esUnits - $eiUnits;
            if ($tol < 0) return $this->fail('negative tolerance', $nominal, 0, 0, $gapMin, $gapMax, $mode);

            $nominal += $sign * $nominalUnits;
            $mid += $sign * ($esUnits + $eiUnits);
            $tolMax += $tol;
            if ($mode === self::MODE_PROBABILISTIC) {
                $k = $this->linkScatter($link, $scatter);
                if ($k === null) return $this->fail("link {$i}: distribution", 0, 0, 0, null, null, $mode);
                $variance += $k * $k * $tol * $tol;
            }
        }

        $risk = $sigma = $probReject = null;
        if ($mode === self::MODE_PROBABILISTIC) {
            $risk = $this->risk($chain);
            $sigma = sqrt($variance) / 3.0;
            $tolerance = (int)round($risk * $sigma);
            $es = (int)round(($mid + $tolerance) / 2.0);
            $ei = (int)round(($mid - $tolerance) / 2.0);
            $probReject = $this->twoSidedTail($risk);
        } else {
            $tolerance = $tolMax;
            $es = intdiv($mid + $tolerance, 2);
            $ei = intdiv($mid - $tolerance, 2);
        }
        if ($es < $ei) return $this->fail('negative tolerance', $nominal, $es, $ei, $gapMin, $gapMax, $mode);

        $minAbs = $nominal + $ei;
        $maxAbs = $nominal + $es;
        $pass = null;
        if ($gapMin !== null || $gapMax !== null) {
            $pass = ($gapMin === null || $minAbs >= $gapMin) && ($gapMax === null || $maxAbs <= $gapMax);
        }

        return [
            'ok' => true,
            'nominal' => $this->fromUnits($nominal),
            'es' => $this->fromUnits($es),
            'ei' => $this->fromUnits($ei),
            'tolerance' => $this->fromUnits($tolerance),
            'min_abs' => $this->fromUnits($minAbs),
            'max_abs' => $this->fromUnits($maxAbs),
            'gap_min' => $gapMin === null ? null : $this->fromUnits($gapMin),
            'gap_max' => $gapMax === null ? null : $this->fromUnits($gapMax),
            'pass' => $pass,
            'mode' => $mode,
            'risk' => $risk,
            'sigma' => $sigma === null ? null : $sigma / self::SCALE,
            'prob_reject' => $probReject,
            'error' => null,
        ];
    }

    /** @return array<int,array> */
    private function links(array $chain): array
    {
        if (isset($chain['links']) && is_array($chain['links'])) return array_values($chain['links']);
        if (isset($chain['chain']) && is_array($chain['chain'])) return array_values($chain['chain']);

        $links = [];
        foreach ($chain as $key => $item) {
            if (is_int($key) && is_array($item)) $links[] = $item;
        }
        return $links;
    }

    /** @return array{0:?int,1:?int}|string */
    private function bounds(array $chain, ?array $gaps): array|string
    {
        $source = $gaps ?? [];
        if ($source === [] && isset($chain['limits']) && is_array($chain['limits'])) $source = $chain['limits'];

        $min = $source['gap_min'] ?? $chain['gap_min'] ?? null;
        $max = $source['gap_max'] ?? $chain['gap_max'] ?? null;

        $minUnits = $min === null ? null : $this->units($min);
        $maxUnits = $max === null ? null : $this->units($max);
        if ($min !== null && $minUnits === null) return 'gap_min is not a number';
        if ($max !== null && $maxUnits === null) return 'gap_max is not a number';
        if ($minUnits !== null && $maxUnits !== null && $minUnits > $maxUnits) return 'gap_min is greater than gap_max';

        return [$minUnits, $maxUnits];
    }

    private function units(mixed $value): ?int
    {
        if (is_bool($value) || $value === null || !is_numeric($value)) return null;
        $number = (float)$value;
        if (!is_finite($number)) return null;
        return (int)round($number * self::SCALE);
    }

    private function fromUnits(int $value): float
    {
        $number = $value / self::SCALE;
        return abs($number) < self::EPS ? 0.0 : $number;
    }

    private function fail(
        string $error,
        int $nominal = 0,
        int $es = 0,
        int $ei = 0,
        ?int $gapMin = null,
        ?int $gapMax = null,
        ?string $mode = null,
    ): array {
        $tolerance = $es - $ei;
        return [
            'ok' => false,
            'nominal' => $this->fromUnits($nominal),
            'es' => $this->fromUnits($es),
            'ei' => $this->fromUnits($ei),
            'tolerance' => $tolerance < 0 ? 0.0 : $this->fromUnits($tolerance),
            'min_abs' => $this->fromUnits($nominal + $ei),
            'max_abs' => $this->fromUnits($nominal + $es),
            'gap_min' => $gapMin === null ? null : $this->fromUnits($gapMin),
            'gap_max' => $gapMax === null ? null : $this->fromUnits($gapMax),
            'pass' => null,
            'mode' => $mode ?? self::MODE_MIN_MAX,
            'risk' => null,
            'sigma' => null,
            'prob_reject' => null,
            'error' => $error,
        ];
    }

    /** Method name from a string; null means unknown (failure code mode). */
    private function mode(mixed $value): ?string
    {
        if ($value === null || $value === '') return self::MODE_MIN_MAX;
        return match (strtolower(trim((string)$value))) {
            'min_max', 'minmax', 'min-max', 'max_min', 'maxmin', 'worst_case', 'worst' => self::MODE_MIN_MAX,
            'probabilistic', 'prob', 'probabilistic_16320', 'statistical', 'g16320' => self::MODE_PROBABILISTIC,
            default => null,
        };
    }

    /** Scatter coefficient map: built-in values extended/overridden by the chain scatter field (data wins). */
    private function scatterMap(array $chain): array
    {
        $extra = $chain['scatter'] ?? null;
        if (!is_array($extra)) return self::SCATTER;
        $map = self::SCATTER;
        foreach ($extra as $key => $value) {
            if (is_string($key) && is_numeric($value) && (float)$value > 0.0) $map[strtolower($key)] = (float)$value;
        }
        return $map;
    }

    /** k_i of a link: explicit field k, otherwise from distribution/dist/law; null means unknown. */
    private function linkScatter(array $link, array $map): ?float
    {
        $k = $link['k'] ?? null;
        if (is_numeric($k) && (float)$k > 0.0) return (float)$k;
        $dist = $link['distribution'] ?? $link['dist'] ?? $link['law'] ?? 'normal';
        $key = strtolower(trim((string)$dist));
        return $map[$key] ?? null;
    }

    /** Risk coefficient t: chain field risk or the default value. */
    private function risk(array $chain): float
    {
        $t = $chain['risk'] ?? null;
        if (is_numeric($t) && (float)$t > 0.0) return (float)$t;
        return self::RISK_DEFAULT;
    }

    /** Two-sided tail outside mean +/- t*sigma (normal law). */
    private function twoSidedTail(float $t): float
    {
        return 1.0 - $this->erf($t / M_SQRT2);
    }

    /** Error function (Abramowitz-Stegun approximation, accuracy ~1.5e-7). */
    private function erf(float $x): float
    {
        $sign = $x < 0.0 ? -1.0 : 1.0;
        $x = abs($x);
        $p = 0.3275911;
        $a1 = 0.254829592;
        $a2 = -0.284496736;
        $a3 = 1.421413741;
        $a4 = -1.453152027;
        $a5 = 1.061405429;
        $tt = 1.0 / (1.0 + $p * $x);
        $y = 1.0 - ((((($a5 * $tt + $a4) * $tt) + $a3) * $tt + $a2) * $tt + $a1) * $tt * exp(-$x * $x);
        return $sign * $y;
    }

    private const CHAIN_MATE_KINDS = ['coincident', 'distance', 'offset', 'flush'];

    /**
     * Automatic extraction of 1D dimensional chains along assembly axes from
     * the mate graph. A part provides named faces with nominal position along
     * the axis (at, mm) and face deviations (es, ei, mm); a mate of kind
     * coincident|distance|offset|flush connects faces of different parts with
     * an offset gap. A chain is a closed contour of the face graph: closing
     * link A_delta = sum xi_i*A_i (nominal), field midpoint E_c_delta =
     * sum xi_i*E_ci, tolerance T_delta = sum T_i. Sign xi = +1 is an
     * increasing link, -1 is a decreasing link; contour orientation is chosen
     * so the closing nominal is non-negative. All values are multiples of
     * 1e-9 mm, so the answer is exact.
     *
     * @return array{ok:bool,error:?string,axes:list<string>,chains:list<array>,warnings:list<string>}
     */
    public function extract(array $assembly, array $options = []): array
    {
        try {
            return $this->extractRun($assembly, $options);
        } catch (\Throwable $e) {
            return $this->extractFail('calculation error');
        }
    }

    /** Summary of an assembly chain: extraction and closing gap check against specified limits (mm). */
    public function solveAssembly(array $assembly, array $options = []): array
    {
        $mode = $this->mode($options['mode'] ?? ($assembly['mode'] ?? null)) ?? self::MODE_MIN_MAX;
        $ex = $this->extract($assembly, $options);
        $chains = $ex['chains'];
        $passed = $failed = 0;
        $rejectKeep = 1.0;
        foreach ($chains as &$c) {
            if (($c['pass'] ?? null) === true) $passed++;
            elseif (($c['pass'] ?? null) === false) $failed++;
            if ($mode === self::MODE_PROBABILISTIC) {
                $pr = $this->chainProbReject($c, $options);
                $c['mode'] = $mode;
                $c['prob_reject'] = $pr;
                if ($pr !== null) $rejectKeep *= (1.0 - $pr);
            }
        }
        unset($c);
        $min = $this->units($options['target_gap_min'] ?? ($assembly['target_gap_min'] ?? null));
        $max = $this->units($options['target_gap_max'] ?? ($assembly['target_gap_max'] ?? null));
        return [
            'ok' => $ex['ok'],
            'error' => $ex['error'],
            'mode' => $mode,
            'chain_count' => count($chains),
            'chains' => $chains,
            'gap_min' => $min === null ? null : $this->fromUnits($min),
            'gap_max' => $max === null ? null : $this->fromUnits($max),
            'passed' => $passed,
            'failed' => $failed,
            'fits' => $this->fitsFor($assembly, $options),
            'prob_reject' => $mode === self::MODE_PROBABILISTIC ? round(1.0 - $rejectKeep, 9) : null,
            'warnings' => $ex['warnings'],
        ];
    }

    /** Probabilistic tail probability of a chain (GOST 16320); null for an empty chain. */
    private function chainProbReject(array $chain, array $options): ?float
    {
        $links = $chain['links'] ?? null;
        if (!is_array($links) || $links === []) return null;
        $input = ['links' => $links, 'mode' => self::MODE_PROBABILISTIC];
        foreach (['risk', 'scatter'] as $key) {
            if (isset($options[$key])) $input[$key] = $options[$key];
        }
        $r = $this->solve($input);
        return $r['ok'] ? $r['prob_reject'] : null;
    }

    /**
     * Automatic fit selection (GOST 25346/25347) from an explicit catalog.
     * Requirement $need: application code (free_rotation, transition_centering,
     * interference ...), kind (clearance|transition|interference), desired
     * nominal clearance target_clearance_um (micrometres), constraints
     * hole_class/shaft_class, answer count limit. $catalog rows contain
     * designation, hole_class, shaft_class, application, clearance_min_um,
     * clearance_max_um. Response: fits ordered by descending score.
     *
     * @param array{application?:string,kind?:string,target_clearance_um?:float,hole_class?:string,shaft_class?:string,limit?:int} $need
     * @param list<array> $catalog
     * @return array{ok:bool,error:?string,fits:list<array>,count:int,warnings:list<string>}
     */
    public function selectFits(array $need, array $catalog = []): array
    {
        try {
            return $this->selectFitsRun($need, $catalog);
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'calculation error', 'fits' => [], 'count' => 0, 'warnings' => []];
        }
    }

    /** @return array{ok:bool,error:?string,fits:list<array>,count:int,warnings:list<string>} */
    private function selectFitsRun(array $need, array $catalog): array
    {
        $application = isset($need['application']) ? strtolower(trim((string)$need['application'])) : '';
        $kind = isset($need['kind']) ? strtolower(trim((string)$need['kind'])) : '';
        $hole = isset($need['hole_class']) ? trim((string)$need['hole_class']) : '';
        $shaft = isset($need['shaft_class']) ? trim((string)$need['shaft_class']) : '';
        $target = $this->numOrNull($need['target_clearance_um'] ?? null);
        if ($target === null) {
            $targetMm = $this->numOrNull($need['target_clearance'] ?? null);
            if ($targetMm !== null) $target = $targetMm * 1000.0;
        }
        $limit = max(1, (int)($this->numOrNull($need['limit'] ?? null) ?? 3));

        $warnings = [];
        $candidates = [];
        foreach (array_values($catalog) as $i => $row) {
            if (!is_array($row)) { $warnings[] = 'fit.' . $i; continue; }
            $des = $row['designation'] ?? null;
            if (!is_string($des) || $des === '') { $warnings[] = 'fit.' . $i . '.designation'; continue; }
            $min = $this->numOrNull($row['clearance_min_um'] ?? null);
            $max = $this->numOrNull($row['clearance_max_um'] ?? null);
            if ($min === null || $max === null || $min > $max) { $warnings[] = 'fit.' . $i . '.clearance'; continue; }
            $app = strtolower(trim((string)($row['application'] ?? '')));
            $h = trim((string)($row['hole_class'] ?? ''));
            $s = trim((string)($row['shaft_class'] ?? ''));
            if ($application !== '' && $app !== $application) continue;
            if ($hole !== '' && strcasecmp($hole, $h) !== 0) continue;
            if ($shaft !== '' && strcasecmp($shaft, $s) !== 0) continue;
            if ($kind !== '' && !$this->kindMatches($kind, $min, $max)) continue;

            $mid = ($min + $max) / 2.0;
            $score = ($application !== '' && $app === $application) ? 1000.0 : 0.0;
            if ($target !== null) $score -= abs($mid - $target);
            $candidates[] = [
                'designation' => $des, 'hole_class' => $h, 'shaft_class' => $s, 'application' => $app,
                'hole' => $h, 'shaft' => $s,
                'clearance_min_um' => $min, 'clearance_max_um' => $max, 'nominal_clearance_um' => $mid,
                'score' => round($score, 6),
            ];
        }
        usort($candidates, static fn(array $a, array $b): int => [$b['score'], $a['designation']] <=> [$a['score'], $b['designation']]);

        return [
            'ok' => true,
            'error' => null,
            'fits' => array_slice($candidates, 0, $limit),
            'count' => count($candidates),
            'warnings' => $warnings,
        ];
    }

    /** Mate kind by sign of limiting clearances (micrometres): clearance, transition, interference. */
    private function kindMatches(string $kind, float $min, float $max): bool
    {
        return match ($kind) {
            'clearance', 'clear', 'gap' => $min >= 0.0,
            'transition', 'trans' => $min < 0.0 && $max > 0.0,
            'interference', 'press', 'tight' => $max <= 0.0,
            default => true,
        };
    }

    /** Fit selection by assembly requests: catalog fits, fit_requests, or mates with an application field. */
    private function fitsFor(array $assembly, array $options): array
    {
        $catalog = $options['fits'] ?? ($assembly['fits'] ?? null);
        if (!is_array($catalog) || $catalog === []) return [];
        $requests = $options['fit_requests'] ?? ($assembly['fit_requests'] ?? null);
        if (!is_array($requests) || $requests === []) {
            $requests = [];
            foreach ((array)($assembly['mates'] ?? []) as $m) {
                if (is_array($m) && isset($m['application'])) $requests[] = $m;
            }
        }
        if ($requests === []) return [];
        $out = [];
        foreach (array_values($requests) as $req) {
            if (!is_array($req)) continue;
            $sel = $this->selectFits($req, $catalog);
            if (!$sel['ok']) continue;
            foreach ($sel['fits'] as $fit) $out[] = $fit + ['requested' => (string)($req['application'] ?? '')];
        }
        return $out;
    }

    private function numOrNull(mixed $value): ?float
    {
        if (is_bool($value) || $value === null || !is_numeric($value)) return null;
        $number = (float)$value;
        return is_finite($number) ? $number : null;
    }

    /** @return array{ok:bool,error:?string,axes:list<string>,chains:list<array>,warnings:list<string>} */
    private function extractRun(array $assembly, array $options): array
    {
        if (!isset($assembly['parts']) || !is_array($assembly['parts']) || $assembly['parts'] === []) {
            return $this->extractFail('input');
        }

        $parts = [];
        foreach (array_values($assembly['parts']) as $i => $part) {
            if (!is_array($part)) return $this->extractFail('part.' . $i);
            $id = $part['id'] ?? null;
            if (!is_string($id) || $id === '') return $this->extractFail('part.' . $i . '.id');
            if (isset($parts[$id])) return $this->extractFail('part.' . $i . '.duplicate');
            $raw = $part['features'] ?? null;
            if (!is_array($raw) || $raw === []) return $this->extractFail('part.' . $id . '.features');

            $features = [];
            foreach ($raw as $name => $f) {
                if (!is_string($name) || $name === '') return $this->extractFail('part.' . $id . '.feature');
                if (!is_array($f)) return $this->extractFail('part.' . $id . '.feature.' . $name);
                $axis = $f['axis'] ?? null;
                if (!is_string($axis) || $axis === '') return $this->extractFail('part.' . $id . '.feature.' . $name . '.axis');
                $at = $this->units($f['at'] ?? null);
                $es = $this->units($f['es'] ?? 0);
                $ei = $this->units($f['ei'] ?? 0);
                if ($at === null) return $this->extractFail('part.' . $id . '.feature.' . $name . '.at');
                if ($es === null || $ei === null || $es < $ei) return $this->extractFail('part.' . $id . '.feature.' . $name . '.tolerance');
                $features[$name] = ['part' => $id, 'name' => $name, 'axis' => $axis, 'at' => $at, 'es' => $es, 'ei' => $ei];
            }
            $parts[$id] = $features;
        }

        $mates = [];
        $warnings = [];
        foreach (array_values($assembly['mates'] ?? []) as $i => $m) {
            if (!is_array($m)) { $warnings[] = 'mate.' . $i; continue; }
            $kind = strtolower((string)($m['kind'] ?? 'coincident'));
            if (!in_array($kind, self::CHAIN_MATE_KINDS, true)) continue;

            $fa = $this->feature($parts, $m['bodyA'] ?? null, $m['a'] ?? null);
            $fb = $this->feature($parts, $m['bodyB'] ?? null, $m['b'] ?? null);
            if ($fa === null) return $this->extractFail('mate.' . $i . '.a');
            if ($fb === null) return $this->extractFail('mate.' . $i . '.b');
            if ($fa['axis'] !== $fb['axis']) continue;

            $offset = $this->units($m['offset'] ?? 0);
            $es = $this->units($m['es'] ?? 0);
            $ei = $this->units($m['ei'] ?? 0);
            if ($offset === null || $es === null || $ei === null || $es < $ei) { $warnings[] = 'mate.' . $i; continue; }

            $mates[] = [
                'id' => is_scalar($m['id'] ?? null) ? (string)$m['id'] : ('m' . $i),
                'axis' => $fa['axis'],
                'ua' => $fa['part'] . '/' . $fa['name'],
                'ub' => $fb['part'] . '/' . $fb['name'],
                'nominal' => $offset,
                'es' => $es,
                'ei' => $ei,
            ];
        }

        $axes = [];
        foreach ($parts as $features) foreach ($features as $f) $axes[$f['axis']] = true;
        if (isset($options['axes']) && is_array($options['axes'])) {
            $want = array_flip(array_map('strval', array_values($options['axes'])));
            $axes = array_intersect_key($axes, $want);
        }
        $axes = array_keys($axes);
        sort($axes);

        $min = $this->units($options['target_gap_min'] ?? ($assembly['target_gap_min'] ?? null));
        $max = $this->units($options['target_gap_max'] ?? ($assembly['target_gap_max'] ?? null));

        $chains = [];
        $seen = [];
        foreach ($axes as $axis) {
            $edges = $this->edgesForAxis($parts, $mates, $axis);
            foreach ($this->findCycles($edges) as $walk) {
                $key = array_map(static fn(array $w): int => $w[0], $walk);
                sort($key);
                $key = implode(',', $key);
                if (isset($seen[$key])) continue;
                $chain = $this->chainFromWalk($walk, $edges, $axis, $min, $max);
                if ($chain === null) continue;
                if (isset($chain['error'])) return $this->extractFail($chain['error']);
                $seen[$key] = true;
                $chains[] = $chain;
            }
        }
        usort($chains, static fn(array $a, array $b): int => [$a['axis'], $a['nominal'], $a['link_count']] <=> [$b['axis'], $b['nominal'], $b['link_count']]);

        return ['ok' => true, 'error' => null, 'axes' => $axes, 'chains' => $chains, 'fits' => $this->fitsFor($assembly, $options), 'warnings' => $warnings];
    }

    private function feature(array $parts, mixed $body, mixed $name): ?array
    {
        if (!is_string($body) || !is_string($name)) return null;
        return $parts[$body][$name] ?? null;
    }

    /** Axis edges: part size between adjacent faces by at plus mate edges of the same axis. */
    private function edgesForAxis(array $parts, array $mates, string $axis): array
    {
        $edges = [];
        foreach ($parts as $id => $features) {
            $onAxis = [];
            foreach ($features as $f) if ($f['axis'] === $axis) $onAxis[] = $f;
            usort($onAxis, static fn(array $a, array $b): int => [$a['at'], $a['name']] <=> [$b['at'], $b['name']]);
            for ($k = 0; $k + 1 < count($onAxis); $k++) {
                $a = $onAxis[$k];
                $b = $onAxis[$k + 1];
                $edges[] = [
                    'kind' => 'part',
                    'u' => $a['part'] . '/' . $a['name'],
                    'v' => $b['part'] . '/' . $b['name'],
                    'nominal' => $b['at'] - $a['at'],
                    'es' => $b['es'] - $a['ei'],
                    'ei' => $b['ei'] - $a['es'],
                    'part' => $id,
                ];
            }
        }
        foreach ($mates as $m) {
            if ($m['axis'] !== $axis) continue;
            $edges[] = [
                'kind' => 'mate',
                'u' => $m['ua'],
                'v' => $m['ub'],
                'nominal' => $m['nominal'],
                'es' => $m['es'],
                'ei' => $m['ei'],
                'part' => '',
            ];
        }
        return $edges;
    }

    /** @return list<list<array{0:int,1:string,2:string}>> contours as walks [edge index, from, to] */
    private function findCycles(array $edges): array
    {
        $adj = [];
        foreach ($edges as $i => $e) {
            $adj[$e['u']][] = $i;
            $adj[$e['v']][] = $i;
        }
        $nodes = array_keys($adj);
        sort($nodes);

        $depth = [];
        $parent = [];
        $cycles = [];
        foreach ($nodes as $root) {
            if (isset($depth[$root])) continue;
            $depth[$root] = 0;
            $parent[$root] = -1;
            $this->walkTree($root, $adj, $edges, $depth, $parent, $cycles);
        }
        return $cycles;
    }

    /** Depth-first walk (entry labeling: every non-tree edge joins ancestor and descendant) - contour edges. */
    private function walkTree(string $node, array $adj, array $edges, array &$depth, array &$parent, array &$cycles): void
    {
        $byIndex = $adj[$node];
        sort($byIndex);
        foreach ($byIndex as $ei) {
            if ($ei === ($parent[$node] ?? -1)) continue;
            $e = $edges[$ei];
            $other = $e['u'] === $node ? $e['v'] : $e['u'];
            if (!isset($depth[$other])) {
                $depth[$other] = $depth[$node] + 1;
                $parent[$other] = $ei;
                $this->walkTree($other, $adj, $edges, $depth, $parent, $cycles);
            } elseif ($depth[$other] < $depth[$node]) {
                $walk = $this->cycleWalk($node, $other, $parent, $edges, $ei);
                if ($walk !== []) $cycles[] = $walk;
            }
        }
    }

    /** @return list<array{0:int,1:string,2:string}> contour walk from node from up the tree to to and back along the edge */
    private function cycleWalk(string $from, string $to, array $parent, array $edges, int $back): array
    {
        $walk = [];
        $cur = $from;
        $guard = 0;
        while ($cur !== $to) {
            $ei = $parent[$cur] ?? -1;
            if ($ei < 0 || ++$guard > count($edges) + 1) return [];
            $e = $edges[$ei];
            $next = $e['u'] === $cur ? $e['v'] : $e['u'];
            $walk[] = [$ei, $cur, $next];
            $cur = $next;
        }
        $walk[] = [$back, $to, $from];
        return $walk;
    }

    /** Closing link of a contour: nominal, field midpoint, maximum-minimum tolerance; null without a part size. */
    private function chainFromWalk(array $walk, array $edges, string $axis, ?int $min, ?int $max): ?array
    {
        $items = [];
        $hasPart = false;
        foreach ($walk as [$ei, $tail, $head]) {
            $e = $edges[$ei];
            $sign = ($tail === $e['u'] && $head === $e['v']) ? 1 : -1;
            if ($e['kind'] === 'part') $hasPart = true;
            $items[] = ['e' => $e, 'sign' => $sign];
        }
        if (!$hasPart) return null;

        $nominal = $mid = $tol = 0;
        foreach ($items as $it) {
            $e = $it['e'];
            $nominal += $it['sign'] * $e['nominal'];
            $mid += $it['sign'] * ($e['es'] + $e['ei']);
            $tol += $e['es'] - $e['ei'];
        }
        if ($tol < 0) return ['error' => 'link.tolerance'];
        if ($nominal < 0) {
            foreach ($items as &$it) $it['sign'] = -$it['sign'];
            unset($it);
            $nominal = -$nominal;
            $mid = -$mid;
        }
        $es = intdiv($mid + $tol, 2);
        $ei = intdiv($mid - $tol, 2);

        $links = [];
        $parts = [];
        foreach ($items as $it) {
            $e = $it['e'];
            foreach (['u', 'v'] as $end) {
                $p = explode('/', $e[$end])[0];
                if ($p !== '' && !in_array($p, $parts, true)) $parts[] = $p;
            }
            $links[] = [
                'kind' => $e['kind'],
                'part' => $e['part'],
                'from' => $e['u'],
                'to' => $e['v'],
                'nominal' => $this->fromUnits($e['nominal']),
                'es' => $this->fromUnits($e['es']),
                'ei' => $this->fromUnits($e['ei']),
                'sign' => $it['sign'],
            ];
        }

        $minAbs = $nominal + $ei;
        $maxAbs = $nominal + $es;
        $pass = null;
        if ($min !== null || $max !== null) {
            $pass = ($min === null || $minAbs >= $min) && ($max === null || $maxAbs <= $max);
        }

        return [
            'axis' => $axis,
            'nominal' => $this->fromUnits($nominal),
            'es' => $this->fromUnits($es),
            'ei' => $this->fromUnits($ei),
            'tolerance' => $this->fromUnits($tol),
            'min_abs' => $this->fromUnits($minAbs),
            'max_abs' => $this->fromUnits($maxAbs),
            'link_count' => count($links),
            'parts' => $parts,
            'links' => $links,
            'target_gap_min' => $min === null ? null : $this->fromUnits($min),
            'target_gap_max' => $max === null ? null : $this->fromUnits($max),
            'pass' => $pass,
        ];
    }

    /** @return array{ok:bool,error:?string,axes:list<string>,chains:list<array>,warnings:list<string>} */
    private function extractFail(string $error): array
    {
        return ['ok' => false, 'error' => $error, 'axes' => [], 'chains' => [], 'fits' => [], 'warnings' => []];
    }
}
