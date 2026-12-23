<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Counterfactual process experiments over explicit dynamics data.
 *
 * Sweep runs the same scene in several environments and compares state,
 * fired transitions, last time and final values. Threshold scan varies one
 * scene parameter. Ripple and knockout traverse an explicit causal network
 * to report consequences or cascading losses without fabricating causes.
 * Nothing is written to a database or world.
 */
final class CounterfactualExperimentEngine
{
    public const FORMAT = 'ithink-counterfactual-experiment/1';
    public const MAX_RUNS = 8;

    private array $causal = [];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'sweep';
        if (!is_string($operation) || !in_array($operation, [
            'sweep', 'compare', 'threshold_scan', 'ripple', 'knockout',
        ], true)) {
            throw new InvalidArgumentException('operation must be sweep, compare, threshold_scan, ripple or knockout.');
        }
        $this->loadCausal($input['causal'] ?? []);
        $result = match ($operation) {
            'sweep' => $this->sweep($input),
            'compare' => $this->compare(
                $this->requireRun($input['a'] ?? null, 'a'),
                $this->requireRun($input['b'] ?? null, 'b')
            ),
            'threshold_scan' => $this->thresholdScan($input),
            'ripple' => $this->ripple(
                $this->stringList($input['events'] ?? null, 'events'),
                $this->intInRange($input['depth'] ?? 3, 1, 4, 'depth'),
                $this->intInRange($input['width'] ?? 3, 1, 6, 'width')
            ),
            'knockout' => $this->knockout(
                $this->stringList($input['removed'] ?? null, 'removed'),
                $this->intInRange($input['depth'] ?? 3, 1, 4, 'depth')
            ),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'dynamics_persisted' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function sweep(array $input): array
    {
        $scene = $input['scene'] ?? null;
        if (!is_array($scene)) {
            throw new InvalidArgumentException('scene must be an array.');
        }
        $envs = $this->stringList($input['envs'] ?? null, 'envs');
        $envs = array_values(array_unique($envs));
        if ($envs === []) {
            throw new InvalidArgumentException('envs must contain at least one environment.');
        }
        $envs = array_slice($envs, 0, self::MAX_RUNS);
        $environments = $input['environments'] ?? [];
        if (!is_array($environments)) {
            throw new InvalidArgumentException('environments must be a map.');
        }
        foreach ($envs as $env) {
            if (!array_key_exists($env, $environments)) {
                throw new InvalidArgumentException('unknown environment: ' . $env);
            }
        }
        $process = $scene['process'] ?? null;
        if (!is_string($process) || trim($process) === '') {
            throw new InvalidArgumentException('scene.process must be a non-empty string.');
        }
        $known = [];
        if (isset($input['processes'])) {
            foreach ($this->stringList($input['processes'], 'processes') as $id) {
                $known[$id] = true;
            }
        }
        if (isset($input['process_names']) && is_array($input['process_names'])) {
            foreach (array_keys($input['process_names']) as $id) {
                if (is_string($id)) {
                    $known[$id] = true;
                }
            }
        }
        if ($known !== [] && !isset($known[$process])) {
            throw new InvalidArgumentException('unknown process: ' . $process);
        }
        $dynamicsBase = $this->dynamicsInput($input);
        $runs = [];
        foreach ($envs as $env) {
            $simInput = $dynamicsBase;
            $simInput['scene'] = ['process' => $process, 'env' => $env] + $scene;
            $sim = (new DynamicsSceneSimulator())->analyze($simInput);
            $result = $sim['result'];
            $fired = [];
            foreach ($result['events'] as $event) {
                if (($event['kind'] ?? '') === 'state') {
                    $fired[] = (string) $event['text'];
                }
            }
            $tLast = 0.0;
            foreach ($result['events'] as $event) {
                $tLast = max($tLast, (float) ($event['t'] ?? 0.0));
            }
            $runs[$env] = [
                'state' => $result['state'],
                'fired' => $fired,
                'final' => $result['values'],
                'missing' => $result['missing'],
                't_last' => round($tLast, 3),
            ];
        }
        $changes = [];
        $diverges = null;
        if (count($runs) >= 2) {
            $diverges = false;
            $baseEnv = array_key_first($runs);
            foreach ($runs as $env => $run) {
                if ($env === $baseEnv) {
                    continue;
                }
                $diff = $this->compare($runs[$baseEnv], $run);
                if ($diff !== []) {
                    $diverges = true;
                    $changes[$env] = $diff;
                }
            }
        }
        return ['scene' => $process, 'runs' => $runs, 'diverges' => $diverges, 'changes' => $changes];
    }

    /** @return array<string,mixed> */
    private function dynamicsInput(array $input): array
    {
        $out = [];
        foreach ([
            'environments', 'env_names', 'process_names', 'process_rules', 'process_triggers',
            'isa', 'made_of', 'parameter_symbols', 'measures', 'param_rules',
        ] as $field) {
            if (array_key_exists($field, $input)) {
                $out[$field] = $input[$field];
            }
        }
        return $out;
    }

    private function thresholdScan(array $input): array
    {
        $scene = $input['scene'] ?? null;
        if (!is_array($scene)) {
            throw new InvalidArgumentException('scene must be an array.');
        }
        $setKey = $input['set_key'] ?? null;
        if (!is_string($setKey) || trim($setKey) === '') {
            throw new InvalidArgumentException('set_key must be a non-empty string.');
        }
        $lo = $input['lo'] ?? null;
        $hi = $input['hi'] ?? null;
        if ((!is_int($lo) && !is_float($lo)) || (!is_int($hi) && !is_float($hi))) {
            throw new InvalidArgumentException('lo and hi must be numeric.');
        }
        $steps = $input['steps'] ?? 7;
        if (!is_int($steps) || $steps < 2 || $steps > 12) {
            throw new InvalidArgumentException('steps must be an integer in 2..12.');
        }
        $defaultEnv = $input['default_environment'] ?? 'env:base';
        if (!is_string($defaultEnv) || trim($defaultEnv) === '') {
            throw new InvalidArgumentException('default_environment must be a non-empty string.');
        }
        $envs = [(string) ($scene['env'] ?? $defaultEnv)];
        $base = null;
        $points = [];
        $changedAt = null;
        for ($i = 0; $i < $steps; $i++) {
            $x = (float) $lo + ((float) $hi - (float) $lo) * $i / ($steps - 1);
            $s = $scene;
            $s['set'] = is_array($scene['set'] ?? null) ? $scene['set'] : [];
            $s['set'][$setKey] = $x;
            $scanInput = $input;
            $scanInput['scene'] = $s;
            $scanInput['envs'] = $envs;
            $sweep = $this->sweep($scanInput);
            $run = reset($sweep['runs']);
            $signature = json_encode([$run['state'], $run['fired']]);
            $points[] = ['value' => round($x, 6), 't_last' => $run['t_last'], 'state' => $run['state']];
            if ($base === null) {
                $base = ['sig' => $signature, 't' => $run['t_last']];
            } elseif ($changedAt === null && ($signature !== $base['sig'] || abs($run['t_last'] - $base['t']) > 0.5)) {
                $changedAt = round($x, 6);
            }
        }
        return ['key' => $setKey, 'points' => $points, 'changed_at' => $changedAt];
    }

    /**
     * @param array<string,mixed> $a
     * @param array<string,mixed> $b
     * @return array<string,mixed>
     */
    public function compare(array $a, array $b): array
    {
        $out = ['state' => [], 'fired' => [], 'values' => []];
        $stateA = is_array($a['state'] ?? null) ? $a['state'] : [];
        $stateB = is_array($b['state'] ?? null) ? $b['state'] : [];
        foreach (array_unique([...array_keys($stateA), ...array_keys($stateB)]) as $key) {
            if ((string) ($stateA[$key] ?? '') !== (string) ($stateB[$key] ?? '')) {
                $out['state'][] = (string) $key;
            }
        }
        $firedA = array_values(is_array($a['fired'] ?? null) ? $a['fired'] : []);
        $firedB = array_values(is_array($b['fired'] ?? null) ? $b['fired'] : []);
        if ($firedA !== $firedB) {
            $out['fired'] = ['a' => $firedA, 'b' => $firedB];
        }
        if (abs((float) ($a['t_last'] ?? 0) - (float) ($b['t_last'] ?? 0)) > 1e-6) {
            $out['t_last'] = [$a['t_last'] ?? null, $b['t_last'] ?? null];
        }
        $finalA = is_array($a['final'] ?? null) ? $a['final'] : [];
        $finalB = is_array($b['final'] ?? null) ? $b['final'] : [];
        $keys = array_unique([...array_keys($finalA), ...array_keys($finalB)]);
        foreach ($keys as $key) {
            $va = $finalA[$key] ?? null;
            $vb = $finalB[$key] ?? null;
            if ($va === null || $vb === null) {
                continue;
            }
            $scale = max(1e-9, abs((float) $va), abs((float) $vb));
            if (abs((float) $va - (float) $vb) / $scale > 1e-4) {
                $out['values'][(string) $key] = [$va, $vb];
            }
        }
        return array_filter($out, static fn (mixed $v): bool => $v !== [] && $v !== null);
    }

    /**
     * @param list<string> $events
     * @return list<array{ev:string,from:string,depth:int}>
     */
    public function ripple(array $events, int $depth = 3, int $width = 3): array
    {
        $depth = max(1, min(4, $depth));
        $width = max(1, min(6, $width));
        $seen = array_fill_keys(array_map('strval', $events), true);
        $front = array_keys($seen);
        $out = [];
        for ($d = 1; $d <= $depth && $front !== []; $d++) {
            $next = [];
            foreach ($front as $node) {
                foreach (array_slice($this->effectsOf((string) $node), 0, $width) as $effect) {
                    if (isset($seen[$effect])) {
                        continue;
                    }
                    $seen[$effect] = true;
                    $out[] = ['ev' => $effect, 'from' => (string) $node, 'depth' => $d];
                    $next[] = $effect;
                }
            }
            $front = $next;
        }
        return $out;
    }

    /**
     * @param list<string> $removed
     * @return array<string,mixed>
     */
    public function knockout(array $removed, int $depth = 3): array
    {
        $removed = array_values(array_unique(array_map('strval', $removed)));
        $dead = array_fill_keys($removed, true);
        $lost = [];
        $weak = [];
        $front = $removed;
        for ($d = 1; $d <= max(1, min(4, $depth)) && $front !== []; $d++) {
            $next = [];
            foreach ($front as $node) {
                foreach ($this->effectsOf($node) as $effect) {
                    if (isset($dead[$effect])) {
                        continue;
                    }
                    $others = array_values(array_filter(
                        $this->causesOf($effect),
                        static fn (string $cause): bool => !isset($dead[$cause])
                    ));
                    if ($others === []) {
                        $dead[$effect] = true;
                        $lost[] = ['ev' => $effect, 'from' => $node, 'depth' => $d];
                        $next[] = $effect;
                        unset($weak[$effect]);
                    } elseif (!isset($weak[$effect])) {
                        $weak[$effect] = ['ev' => $effect, 'from' => $node, 'others' => $others];
                    }
                }
            }
            $front = $next;
        }
        foreach (array_keys($weak) as $effect) {
            if (isset($dead[$effect])) {
                unset($weak[$effect]);
            }
        }
        foreach ($weak as $effect => $entry) {
            $weak[$effect]['others'] = array_values(array_filter(
                $entry['others'],
                static fn (string $cause): bool => !isset($dead[$cause])
            ));
        }
        return [
            'removed' => $removed,
            'lost' => $lost,
            'weak' => array_values(array_filter($weak, static fn (array $w): bool => $w['others'] !== [])),
        ];
    }

    private function loadCausal(mixed $value): void
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('causal must be a list.');
        }
        $this->causal = [];
        foreach ($value as $index => $row) {
            if (!is_array($row) || !is_string($row['cause'] ?? null) || trim($row['cause']) === ''
                || !is_string($row['effect'] ?? null) || trim($row['effect']) === '') {
                throw new InvalidArgumentException('causal[' . $index . '] requires cause and effect strings.');
            }
            $n = $row['n'] ?? $index;
            if (!is_int($n)) {
                throw new InvalidArgumentException('causal[' . $index . '].n must be an integer.');
            }
            $this->causal[] = ['cause' => $row['cause'], 'effect' => $row['effect'], 'n' => $n, '_i' => $index];
        }
    }

    /** @return list<string> */
    private function effectsOf(string $event): array
    {
        $rows = array_values(array_filter($this->causal, static fn (array $r): bool => $r['cause'] === $event));
        usort($rows, static fn (array $a, array $b): int => $a['n'] <=> $b['n']
            ?: strcmp($a['effect'], $b['effect']) ?: $a['_i'] <=> $b['_i']);
        return array_map(static fn (array $r): string => $r['effect'], $rows);
    }

    /** @return list<string> */
    private function causesOf(string $event): array
    {
        $rows = array_values(array_filter($this->causal, static fn (array $r): bool => $r['effect'] === $event));
        usort($rows, static fn (array $a, array $b): int => $a['n'] <=> $b['n']
            ?: strcmp($a['cause'], $b['cause']) ?: $a['_i'] <=> $b['_i']);
        return array_map(static fn (array $r): string => $r['cause'], $rows);
    }

    private function requireRun(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a run array.');
        }
        return $value;
    }

    private function intInRange(mixed $value, int $min, int $max, string $field): int
    {
        if (!is_int($value) || $value < $min || $value > $max) {
            throw new InvalidArgumentException($field . ' must be an integer in ' . $min . '..' . $max . '.');
        }
        return $value;
    }

    /** @return list<string> */
    private function stringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $index => $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . '[' . $index . '] must be a non-empty string.');
            }
            $out[] = $item;
        }
        return $out;
    }
}
