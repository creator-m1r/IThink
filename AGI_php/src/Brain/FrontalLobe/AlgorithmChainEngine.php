<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;
use TypeError;

/**
 * Bounded execution of a trusted algorithm chain described as explicit data.
 *
 * Steps reference registered algorithm IDs and previous steps through explicit
 * $step/path references. The engine validates the DAG, computes depth, stops
 * on explicit depth/step/time budgets or cancellation, returns partial results
 * with the first pending step, and supports hash-bound resume snapshots.
 * Arbitrary code or paths from input are never executed; callables are supplied
 * by the embedding PHP caller.
 */
final class AlgorithmChainEngine
{
    public const RUN_FORMAT = 'ithink-chain/1';
    public const REGISTRY_FORMAT = 'ithink-chain-registry/1';
    public const RESUME_FORMAT = 'ithink-chain-resume/1';
    public const SPEC_FORMAT = 'ithink-chain-spec/1';
    public const MAX_STEPS = 64;
    public const MAX_DEPTH = 64;
    public const MAX_MILLIS = 60000;
    public const DEFAULT_LIMITS = ['maxDepth' => 32, 'maxSteps' => 32, 'maxMillis' => 5000];
    public const LINK_TYPES = ['calls', 'uses', 'feeds', 'composes'];
    public const STOP_REASONS = ['complete', 'depth_limit', 'step_limit', 'time_limit', 'cancelled'];

    /** @var array<string,array<string,mixed>> */
    private array $algorithms = [];
    /** @var callable():float */
    private $clock;
    /** @var callable(string,array):mixed */
    private $invoke;

    /**
     * @param list<array<string,mixed>>|null $algorithms explicit PHP algorithm descriptors
     */
    public function __construct(?array $algorithms = null, ?callable $clock = null, ?callable $invoke = null)
    {
        foreach ($algorithms ?? [] as $entry) {
            if (!is_array($entry) || !isset($entry['id'], $entry['version'])) {
                continue;
            }
            if (($entry['environment'] ?? 'php') !== 'php') {
                continue;
            }
            $this->algorithms[(string) $entry['id']] = $entry;
        }
        $this->clock = $clock ?? static fn (): float => microtime(true);
        $this->invoke = $invoke ?? static function (string $id, array $args): mixed {
            throw new InvalidArgumentException('No invoke handler registered for algorithm: ' . $id);
        };
    }

    /**
     * @param list<array<string,mixed>> $algorithms
     * @return array<string,mixed>
     */
    public static function registry(array $algorithms = []): array
    {
        $entriesPhp = [];
        foreach ($algorithms as $entry) {
            if (!is_array($entry) || !isset($entry['id'], $entry['version'])) {
                continue;
            }
            if (($entry['environment'] ?? 'php') !== 'php') {
                continue;
            }
            $entriesPhp[] = $entry;
        }
        $chain = [
            'id' => 'ithink.chain.run',
            'version' => '1',
            'environment' => 'php',
            'state' => 'registered',
            'purpose' => 'Bounded execution of a trusted chain of registered PHP algorithms.',
            'location' => 'AGI_php/src/Brain/FrontalLobe/AlgorithmChainEngine.php',
            'handler' => 'AlgorithmChainEngine::run',
            'inputs' => 'steps: {id, algorithm, args, dependsOn}; limits: maxDepth, maxSteps, maxMillis; resume: snapshot',
            'output' => 'Step results, stop reason, partial flag, next step and resume snapshot',
            'limitations' => 'Only registered PHP algorithms; time is checked between steps, not inside an invocation.',
            'dependencies' => [],
            'sourceHash' => is_file(__FILE__) ? hash_file('sha256', __FILE__) : null,
        ];
        $nodes = [];
        $edges = [];
        $missing = [];
        foreach (array_merge([$chain], $entriesPhp) as $item) {
            if (!is_array($item) || !isset($item['id'], $item['version'])) {
                continue;
            }
            $key = 'algorithm:' . $item['id'] . '@' . $item['version'];
            if (isset($nodes[$key])) {
                throw new \LogicException('Duplicate versioned algorithm node: ' . $key);
            }
            $nodes[$key] = [
                'key' => $key,
                'kind' => 'algorithm',
                'id' => $item['id'],
                'version' => $item['version'],
                'environment' => $item['environment'] ?? null,
                'state' => $item['state'] ?? 'registered',
                'sourceHash' => $item['sourceHash'] ?? null,
                'dependencies' => $item['dependencies'] ?? [],
                'contract' => [
                    'inputs' => $item['inputs'] ?? null,
                    'output' => $item['output'] ?? null,
                    'limitations' => $item['limitations'] ?? null,
                ],
            ];
        }
        foreach ($entriesPhp as $item) {
            $from = 'algorithm:' . $item['id'] . '@' . $item['version'];
            foreach ($item['dependencies'] ?? [] as $dependency) {
                if (!is_array($dependency) || !isset($dependency['id'], $dependency['version'])) {
                    continue;
                }
                $to = 'algorithm:' . $dependency['id'] . '@' . $dependency['version'];
                $edge = ['from' => $from, 'to' => $to, 'type' => 'uses', 'source' => 'trusted-catalog'];
                $edgeKey = $from . "\0" . $to . "\0uses";
                if (isset($nodes[$to])) {
                    $edges[$edgeKey] = $edge;
                } else {
                    $missing[$edgeKey] = $edge;
                }
            }
        }
        $chainKey = 'algorithm:' . $chain['id'] . '@' . $chain['version'];
        foreach ($entriesPhp as $item) {
            $to = 'algorithm:' . $item['id'] . '@' . $item['version'];
            $edges[$chainKey . "\0" . $to . "\0composes"] = [
                'from' => $chainKey,
                'to' => $to,
                'type' => 'composes',
                'source' => 'trusted-catalog',
            ];
        }
        ksort($nodes, SORT_STRING);
        ksort($edges, SORT_STRING);
        ksort($missing, SORT_STRING);
        $cycles = self::cycles($nodes, $edges);
        return [
            'format' => self::REGISTRY_FORMAT,
            'nodes' => array_values($nodes),
            'edges' => array_values($edges),
            'cycles' => $cycles,
            'missingDependencies' => array_values($missing),
        ];
    }

    /**
     * @param array<string,mixed> $spec
     * @param array<string,mixed>|null $resume
     * @return array<string,mixed>
     */
    public function validate(array $spec, ?array $resume = null): array
    {
        $steps = $this->normalize($spec);
        $limits = $this->limits($spec['limits'] ?? null);
        $hash = $this->fingerprint($steps);
        $state = $this->resumeState($resume, $hash, $steps);
        $maxDepth = 0;
        foreach ($steps as $step) {
            $maxDepth = max($maxDepth, $step['depth']);
        }
        return [
            'format' => self::SPEC_FORMAT,
            'status' => 'VALID_CHAIN_SPEC',
            'valid' => true,
            'chain' => $hash,
            'steps' => $steps,
            'step_count' => count($steps),
            'max_depth' => $maxDepth,
            'limits' => $limits,
            'resumed_done_ids' => array_keys($state['done']),
            'resume_used' => $state['used'],
            'execution_performed' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $spec
     * @param array<string,mixed>|null $resume
     * @return array<string,mixed>
     */
    public function run(array $spec, ?array $resume = null, bool $cancel = false): array
    {
        $steps = $this->normalize($spec);
        $limits = $this->limits($spec['limits'] ?? null);
        $hash = $this->fingerprint($steps);
        $state = $this->resumeState($resume, $hash, $steps);
        $done = $state['done'];
        $stepsUsed = $state['used']['steps'];
        $priorElapsed = $state['used']['elapsedMs'];

        $start = (float) ($this->clock)();
        $elapsed = $priorElapsed;
        $executed = [];
        $resumed = [];
        $stop = 'complete';
        $reason = null;
        foreach ($steps as $step) {
            $id = $step['id'];
            if (array_key_exists($id, $done)) {
                $resumed[$id] = true;
                continue;
            }
            $elapsed = $this->elapsedMs($priorElapsed, $start);
            if ($cancel) {
                $stop = 'cancelled';
                $reason = ['code' => 'cancelled', 'step' => $id, 'message' => 'Cancellation requested before step ' . $id . '.'];
                break;
            }
            if ($step['depth'] > $limits['maxDepth']) {
                $stop = 'depth_limit';
                $reason = [
                    'code' => 'depth_limit',
                    'step' => $id,
                    'depth' => $step['depth'],
                    'limit' => $limits['maxDepth'],
                    'message' => 'Step ' . $id . ' depth ' . $step['depth'] . ' exceeds limit ' . $limits['maxDepth'] . '.',
                ];
                break;
            }
            if ($stepsUsed >= $limits['maxSteps']) {
                $stop = 'step_limit';
                $reason = [
                    'code' => 'step_limit',
                    'step' => $id,
                    'used' => $stepsUsed,
                    'limit' => $limits['maxSteps'],
                    'message' => 'Executed ' . $stepsUsed . ' steps, limit ' . $limits['maxSteps'] . '.',
                ];
                break;
            }
            if ($elapsed >= $limits['maxMillis']) {
                $stop = 'time_limit';
                $reason = [
                    'code' => 'time_limit',
                    'step' => $id,
                    'usedMs' => $elapsed,
                    'limitMs' => $limits['maxMillis'],
                    'message' => 'Elapsed ' . $elapsed . ' ms, limit ' . $limits['maxMillis'] . ' ms.',
                ];
                break;
            }
            $args = $this->resolve($step['args'], $done, $id);
            try {
                $done[$id] = ($this->invoke)($step['algorithm'], $args);
            } catch (InvalidArgumentException | TypeError $exception) {
                throw new InvalidArgumentException('Step ' . $id . ': ' . $exception->getMessage(), 0, $exception);
            }
            $stepsUsed++;
            $executed[$id] = true;
            $elapsed = $this->elapsedMs($priorElapsed, $start);
            if ($elapsed >= $limits['maxMillis'] && count($done) < count($steps)) {
                $stop = 'time_limit';
                $reason = [
                    'code' => 'time_limit',
                    'step' => $id,
                    'usedMs' => $elapsed,
                    'limitMs' => $limits['maxMillis'],
                    'message' => 'Elapsed ' . $elapsed . ' ms after step ' . $id . ', limit ' . $limits['maxMillis'] . ' ms.',
                ];
                break;
            }
        }
        $next = null;
        foreach ($steps as $step) {
            if (!array_key_exists($step['id'], $done)) {
                $next = $step['id'];
                break;
            }
        }
        $partial = $stop !== 'complete' || $next !== null;
        if ($next === null && $stop !== 'complete') {
            $stop = 'complete';
            $reason = null;
            $partial = false;
        }
        $maxDepthUsed = 0;
        $shown = [];
        foreach ($steps as $step) {
            $id = $step['id'];
            $status = isset($executed[$id]) ? 'done' : (isset($resumed[$id]) ? 'resumed' : 'pending');
            if ($status !== 'pending') {
                $maxDepthUsed = max($maxDepthUsed, $step['depth']);
            }
            $item = [
                'id' => $id,
                'algorithm' => $step['algorithm'],
                'depth' => $step['depth'],
                'status' => $status,
            ];
            if ($status !== 'pending') {
                $item['result'] = $done[$id];
            }
            $shown[] = $item;
        }
        return [
            'format' => self::RUN_FORMAT,
            'chain' => $hash,
            'steps' => $shown,
            'results' => $done,
            'partial' => $partial,
            'stop' => $stop,
            'reason' => $reason,
            'next' => $partial ? $next : null,
            'limits' => $limits,
            'used' => ['steps' => $stepsUsed, 'maxDepth' => $maxDepthUsed, 'elapsedMs' => $elapsed],
            'resume' => $partial ? [
                'format' => self::RESUME_FORMAT,
                'chain' => $hash,
                'done' => $done,
                'used' => ['steps' => $stepsUsed, 'elapsedMs' => $elapsed],
            ] : null,
        ];
    }

    /**
     * @param array<string,mixed> $spec
     * @return list<array<string,mixed>>
     */
    private function normalize(array $spec): array
    {
        if (!isset($spec['steps']) || !is_array($spec['steps']) || !array_is_list($spec['steps']) || $spec['steps'] === []) {
            throw new InvalidArgumentException('A non-empty steps list is required.');
        }
        if (count($spec['steps']) > self::MAX_STEPS) {
            throw new InvalidArgumentException('Too many steps: limit ' . self::MAX_STEPS . '.');
        }
        $byId = [];
        foreach ($spec['steps'] as $index => $step) {
            if (!is_array($step) || array_is_list($step)) {
                throw new InvalidArgumentException('Step ' . ($index + 1) . ' must be an object.');
            }
            foreach (array_keys($step) as $key) {
                if (!in_array($key, ['id', 'algorithm', 'args', 'dependsOn'], true)) {
                    throw new InvalidArgumentException('Unknown step field: ' . $key . '.');
                }
            }
            $id = $step['id'] ?? null;
            if (!is_string($id) || preg_match('/^[A-Za-z0-9_-]{1,40}$/', $id) !== 1) {
                throw new InvalidArgumentException('Step id must be 1..40 Latin letters, digits, _ or -.');
            }
            if (isset($byId[$id])) {
                throw new InvalidArgumentException('Duplicate step: ' . $id . '.');
            }
            $algorithm = $step['algorithm'] ?? null;
            if (!is_string($algorithm) || !isset($this->algorithms[$algorithm])) {
                throw new InvalidArgumentException('Unknown PHP algorithm: ' . (is_string($algorithm) ? $algorithm : ''));
            }
            $args = $step['args'] ?? [];
            if (!is_array($args)) {
                throw new InvalidArgumentException('Step ' . $id . ' args must be an object.');
            }
            $deps = $step['dependsOn'] ?? [];
            if (!is_array($deps) || !array_is_list($deps)) {
                throw new InvalidArgumentException('Step ' . $id . ' dependsOn must be a list.');
            }
            $clean = [];
            foreach ($deps as $dep) {
                if (!is_string($dep) || $dep === '') {
                    throw new InvalidArgumentException('Dependency of step ' . $id . ' must be a step id.');
                }
                if ($dep === $id) {
                    throw new InvalidArgumentException('Step ' . $id . ' cannot depend on itself.');
                }
                $clean[$dep] = true;
            }
            $byId[$id] = ['id' => $id, 'algorithm' => $algorithm, 'args' => $args, 'dependsOn' => array_keys($clean)];
        }
        foreach ($byId as $id => &$step) {
            $refs = [];
            $this->references($step['args'], $refs);
            foreach ($refs as $ref) {
                if (!isset($byId[$ref])) {
                    throw new InvalidArgumentException('No step for reference: ' . $ref . '.');
                }
                if ($ref === $id) {
                    throw new InvalidArgumentException('Step ' . $id . ' references itself.');
                }
                if (!in_array($ref, $step['dependsOn'], true)) {
                    $step['dependsOn'][] = $ref;
                }
            }
            sort($step['dependsOn'], SORT_STRING);
            foreach ($step['dependsOn'] as $dep) {
                if (!isset($byId[$dep])) {
                    throw new InvalidArgumentException('Unknown dependency ' . $id . ': ' . $dep . '.');
                }
            }
        }
        unset($step);

        $indegree = [];
        $out = [];
        foreach ($byId as $id => $step) {
            $indegree[$id] = count($step['dependsOn']);
            $out[$id] = [];
        }
        foreach ($byId as $id => $step) {
            foreach ($step['dependsOn'] as $dep) {
                $out[$dep][] = $id;
            }
        }
        $ready = [];
        foreach ($indegree as $id => $degree) {
            if ($degree === 0) {
                $ready[] = $id;
            }
        }
        sort($ready, SORT_STRING);
        $order = [];
        while ($ready !== []) {
            $id = array_shift($ready);
            $order[] = $id;
            foreach ($out[$id] as $next) {
                $indegree[$next]--;
                if ($indegree[$next] === 0) {
                    $ready[] = $next;
                    sort($ready, SORT_STRING);
                }
            }
        }
        if (count($order) !== count($byId)) {
            $left = array_values(array_diff(array_keys($byId), $order));
            sort($left, SORT_STRING);
            throw new InvalidArgumentException('Chain cycle: ' . implode(' -> ', $left) . '.');
        }
        $depth = [];
        $steps = [];
        foreach ($order as $id) {
            $d = 1;
            foreach ($byId[$id]['dependsOn'] as $dep) {
                $d = max($d, $depth[$dep] + 1);
            }
            if ($d > self::MAX_DEPTH) {
                throw new InvalidArgumentException('Depth exceeds limit ' . self::MAX_DEPTH . '.');
            }
            $depth[$id] = $d;
            $steps[] = [
                'id' => $id,
                'algorithm' => $byId[$id]['algorithm'],
                'args' => $byId[$id]['args'],
                'dependsOn' => $byId[$id]['dependsOn'],
                'depth' => $d,
            ];
        }
        return $steps;
    }

    /**
     * @param mixed $raw
     * @return array{maxDepth:int,maxSteps:int,maxMillis:int}
     */
    private function limits(mixed $raw): array
    {
        if ($raw === null) {
            return self::DEFAULT_LIMITS;
        }
        if (!is_array($raw) || ($raw !== [] && array_is_list($raw))) {
            throw new InvalidArgumentException('limits must be an object.');
        }
        $limits = self::DEFAULT_LIMITS;
        foreach ($raw as $key => $value) {
            if (!in_array($key, ['maxDepth', 'maxSteps', 'maxMillis'], true)) {
                throw new InvalidArgumentException('Unknown limit: ' . (string) $key . '.');
            }
            if (!is_int($value) || $value < 0) {
                throw new InvalidArgumentException('Limit ' . $key . ' must be a non-negative integer.');
            }
            $limits[$key] = $value;
        }
        if ($limits['maxDepth'] > self::MAX_DEPTH) {
            throw new InvalidArgumentException('maxDepth exceeds ' . self::MAX_DEPTH . '.');
        }
        if ($limits['maxSteps'] > self::MAX_STEPS) {
            throw new InvalidArgumentException('maxSteps exceeds ' . self::MAX_STEPS . '.');
        }
        if ($limits['maxMillis'] > self::MAX_MILLIS) {
            throw new InvalidArgumentException('maxMillis exceeds ' . self::MAX_MILLIS . '.');
        }
        return $limits;
    }

    /**
     * @param mixed $value
     * @param list<string> $refs
     */
    private function references(mixed $value, array &$refs): void
    {
        if (!is_array($value)) {
            return;
        }
        if (array_key_exists('$step', $value)) {
            foreach (array_keys($value) as $key) {
                if (!in_array($key, ['$step', 'path'], true)) {
                    throw new InvalidArgumentException('Reference allows only $step and path.');
                }
            }
            if (!is_string($value['$step']) || $value['$step'] === '') {
                throw new InvalidArgumentException('$step reference must be a step id.');
            }
            if (array_key_exists('path', $value)) {
                if (!is_array($value['path']) || !array_is_list($value['path'])) {
                    throw new InvalidArgumentException('Reference path must be a list.');
                }
                foreach ($value['path'] as $part) {
                    if (!is_string($part) && !is_int($part)) {
                        throw new InvalidArgumentException('Reference path items must be strings or integers.');
                    }
                }
            }
            $refs[] = $value['$step'];
            return;
        }
        foreach ($value as $item) {
            $this->references($item, $refs);
        }
    }

    /**
     * @param array<string,mixed> $done
     */
    private function resolve(mixed $value, array $done, string $step): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_key_exists('$step', $value)) {
            $ref = $value['$step'];
            if (!array_key_exists($ref, $done)) {
                throw new InvalidArgumentException('Step ' . $step . ' references unfinished step ' . $ref . '.');
            }
            $result = $done[$ref];
            foreach ($value['path'] ?? [] as $part) {
                if (!is_array($result) || !array_key_exists($part, $result)) {
                    throw new InvalidArgumentException('Step ' . $step . ': result ' . $ref . ' has no path ' . (string) $part . '.');
                }
                $result = $result[$part];
            }
            return $result;
        }
        $out = [];
        foreach ($value as $key => $item) {
            $out[$key] = $this->resolve($item, $done, $step);
        }
        return $out;
    }

    /**
     * @param array<string,mixed>|null $resume
     * @param list<array<string,mixed>> $steps
     * @return array{done:array<string,mixed>,used:array{steps:int,elapsedMs:int}}
     */
    private function resumeState(?array $resume, string $hash, array $steps): array
    {
        if ($resume === null) {
            return ['done' => [], 'used' => ['steps' => 0, 'elapsedMs' => 0]];
        }
        if (array_is_list($resume)) {
            throw new InvalidArgumentException('resume must be an object.');
        }
        if (($resume['format'] ?? null) !== self::RESUME_FORMAT) {
            throw new InvalidArgumentException('Unknown resume format.');
        }
        if (($resume['chain'] ?? null) !== $hash) {
            throw new InvalidArgumentException('Resume snapshot belongs to a different chain definition.');
        }
        $done = $resume['done'] ?? null;
        if (is_object($done)) {
            $done = (array) $done;
        }
        if (!is_array($done) || ($done !== [] && array_is_list($done))) {
            throw new InvalidArgumentException('resume.done must be an object.');
        }
        $used = $resume['used'] ?? null;
        if (!is_array($used)
            || !isset($used['steps'], $used['elapsedMs'])
            || !is_int($used['steps'])
            || !is_int($used['elapsedMs'])
            || $used['steps'] < 0
            || $used['elapsedMs'] < 0
        ) {
            throw new InvalidArgumentException('resume.used requires non-negative steps and elapsedMs.');
        }
        $known = array_fill_keys(array_column($steps, 'id'), true);
        foreach (array_keys($done) as $id) {
            if (!isset($known[$id])) {
                throw new InvalidArgumentException('resume contains unknown step: ' . $id . '.');
            }
        }
        $prefix = true;
        foreach ($steps as $step) {
            $has = array_key_exists($step['id'], $done);
            if ($has && !$prefix) {
                throw new InvalidArgumentException('resume must contain completed steps contiguously.');
            }
            if (!$has) {
                $prefix = false;
            }
        }
        if ($used['steps'] !== count($done)) {
            throw new InvalidArgumentException('resume.used.steps does not match number of completed steps.');
        }
        return ['done' => $done, 'used' => ['steps' => $used['steps'], 'elapsedMs' => $used['elapsedMs']]];
    }

    private function elapsedMs(int $prior, float $start): int
    {
        $delta = (int) round((((float) ($this->clock)()) - $start) * 1000);
        return $prior + max(0, $delta);
    }

    /**
     * @param list<array<string,mixed>> $steps
     */
    private function fingerprint(array $steps): string
    {
        $plain = [];
        foreach ($steps as $step) {
            $plain[] = [
                'id' => $step['id'],
                'algorithm' => $step['algorithm'],
                'args' => $step['args'],
                'dependsOn' => $step['dependsOn'],
            ];
        }
        $payload = $this->canonical(['format' => self::SPEC_FORMAT, 'steps' => $plain]);
        return hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    private function canonical(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(fn (mixed $item): mixed => $this->canonical($item), $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = $this->canonical($item);
        }
        return $value;
    }

    /**
     * @param array<string,array<string,mixed>> $nodes
     * @param array<string,array<string,mixed>> $edges
     * @return list<list<string>>
     */
    private static function cycles(array $nodes, array $edges): array
    {
        $reach = [];
        foreach ($nodes as $key => $_) {
            $seen = [];
            $stack = [$key];
            while ($stack !== []) {
                $current = array_pop($stack);
                foreach ($edges as $edge) {
                    if ($edge['from'] === $current && !isset($seen[$edge['to']])) {
                        $seen[$edge['to']] = true;
                        $stack[] = $edge['to'];
                    }
                }
            }
            $reach[$key] = $seen;
        }
        $cycles = [];
        $assigned = [];
        foreach ($nodes as $key => $_) {
            if (isset($assigned[$key]) || !isset($reach[$key][$key])) {
                continue;
            }
            $component = [];
            foreach ($nodes as $other => $_) {
                if (isset($reach[$key][$other], $reach[$other][$key])) {
                    $component[] = $other;
                    $assigned[$other] = true;
                }
            }
            $cycles[] = $component;
        }
        return $cycles;
    }
}
