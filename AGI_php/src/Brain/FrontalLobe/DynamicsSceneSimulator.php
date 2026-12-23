<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Deterministic dynamic-scene simulation over explicit environments, measures,
 * process rules, triggers, parameter rules and parameter symbols.
 *
 * Each step applies environment and scene values, process rules in order,
 * transition triggers, process chains and missing-value reporting. Missing
 * values are reported explicitly; no number is invented and no state is
 * persisted to a database.
 */
final class DynamicsSceneSimulator
{
    public const FORMAT = 'ithink-dynamics-scene/1';

    private const ALLOWED_KEYS = [
        'operation', 'scene', 'environments', 'env_names', 'process_rules',
        'process_triggers', 'process_names', 'isa', 'made_of',
        'parameter_symbols', 'measures', 'param_rules', 'result',
    ];

    private array $environments = [];
    private array $envNames = [];
    private array $processRules = [];
    private array $processTriggers = [];
    private array $processNames = [];
    private array $isa = [];
    private array $madeOf = [];
    private array $parameterSymbols = [];
    /** @var array<string,array{0:int,1:int}> */
    private array $measures = [];
    private array $paramRules = [];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        foreach (array_keys($input) as $key) {
            if (!in_array($key, self::ALLOWED_KEYS, true)) {
                throw new InvalidArgumentException('Unknown dynamics field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'simulate';
        if (!is_string($operation) || !in_array($operation, ['simulate', 'narrate'], true)) {
            throw new InvalidArgumentException('operation must be simulate or narrate.');
        }
        if ($operation === 'narrate') {
            $result = $input['result'] ?? null;
            if (!is_array($result) || !isset($result['events']) || !is_array($result['events'])) {
                throw new InvalidArgumentException('narrate requires result with events list.');
            }
            return [
                'format' => self::FORMAT,
                'operation' => 'narrate',
                'result' => ['text' => self::narrate($result)],
                'input_mutated' => false,
            ];
        }
        $this->loadData($input);
        $result = $this->simulate($input['scene'] ?? null);
        return [
            'format' => self::FORMAT,
            'operation' => 'simulate',
            'result' => $result,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $result
     */
    public static function narrate(array $result): string
    {
        $lines = [];
        foreach ($result['events'] as $index => $event) {
            if (!is_array($event)) {
                throw new InvalidArgumentException('Event at index ' . $index . ' must be an array.');
            }
            $t = (float) ($event['t'] ?? 0.0);
            $text = (string) ($event['text'] ?? '');
            $lines[] = ($t > 0 ? 't = ' . self::fmt($t) . ': ' : '') . $text;
        }
        return implode("\n", $lines);
    }

    public static function fmt(float $value): string
    {
        $rounded = abs($value) >= 100 ? round($value) : round($value, 2);
        return str_replace('.', ',', (string) $rounded);
    }

    /**
     * @param array<string,mixed> $input
     */
    private function loadData(array $input): void
    {
        $rawEnvs = $input['environments'] ?? [];
        if (!is_array($rawEnvs)) {
            throw new InvalidArgumentException('environments must be a map.');
        }
        $this->environments = [];
        foreach ($rawEnvs as $id => $env) {
            if (!is_string($id) || trim($id) === '' || !is_array($env)) {
                throw new InvalidArgumentException('environments must map ids to objects.');
            }
            $parent = $env['parent'] ?? '';
            if ($parent !== null && !is_string($parent)) {
                throw new InvalidArgumentException('Environment parent must be a string or null.');
            }
            $rawParams = $env['params'] ?? [];
            if (!is_array($rawParams) || !array_is_list($rawParams)) {
                throw new InvalidArgumentException('Environment params must be a list.');
            }
            $params = [];
            foreach ($rawParams as $pIndex => $param) {
                if (!is_array($param) || !is_string($param['sym'] ?? null) || trim($param['sym']) === '' || !is_int($param['num'] ?? null) || !is_int($param['den'] ?? null)) {
                    throw new InvalidArgumentException('Environment param at index ' . $pIndex . ' requires sym, int num and int den.');
                }
                $params[] = ['sym' => $param['sym'], 'num' => $param['num'], 'den' => $param['den']];
            }
            $this->environments[$id] = ['parent' => (string) ($parent ?? ''), 'params' => $params];
        }
        $this->envNames = $this->validateStringMap($input['env_names'] ?? [], 'env_names');
        $this->processNames = $this->validateStringMap($input['process_names'] ?? [], 'process_names');

        $rawRules = $input['process_rules'] ?? [];
        if (!is_array($rawRules)) {
            throw new InvalidArgumentException('process_rules must be a map.');
        }
        $this->processRules = [];
        foreach ($rawRules as $process => $rules) {
            if (!is_string($process) || trim($process) === '' || !is_array($rules) || !array_is_list($rules)) {
                throw new InvalidArgumentException('process_rules must map processes to rule lists.');
            }
            $list = [];
            foreach ($rules as $rIndex => $rule) {
                if (!is_array($rule) || !is_string($rule['sym'] ?? null) || trim($rule['sym']) === '' || !is_string($rule['expr'] ?? null) || trim($rule['expr']) === '') {
                    throw new InvalidArgumentException('Process rule at index ' . $rIndex . ' requires non-empty sym and expr.');
                }
                $list[] = ['sym' => $rule['sym'], 'expr' => $rule['expr']];
            }
            $this->processRules[$process] = $list;
        }

        $rawTriggers = $input['process_triggers'] ?? [];
        if (!is_array($rawTriggers)) {
            throw new InvalidArgumentException('process_triggers must be a map.');
        }
        $this->processTriggers = [];
        foreach ($rawTriggers as $process => $triggers) {
            if (!is_string($process) || trim($process) === '' || !is_array($triggers) || !array_is_list($triggers)) {
                throw new InvalidArgumentException('process_triggers must map processes to trigger lists.');
            }
            $list = [];
            foreach ($triggers as $tIndex => $trigger) {
                if (!is_array($trigger)) {
                    throw new InvalidArgumentException('Trigger at index ' . $tIndex . ' must be an array.');
                }
                foreach (['role', 'state', 'cond', 'say'] as $field) {
                    if (!is_string($trigger[$field] ?? null)) {
                        throw new InvalidArgumentException('Trigger at index ' . $tIndex . ' requires string ' . $field . '.');
                    }
                }
                $next = $trigger['next'] ?? '';
                if (!is_string($next)) {
                    throw new InvalidArgumentException('Trigger next must be a string.');
                }
                $stop = $trigger['stop'] ?? false;
                if (!is_bool($stop) && $stop !== 0 && $stop !== 1) {
                    throw new InvalidArgumentException('Trigger stop must be boolean or 0/1.');
                }
                $list[] = [
                    'role' => $trigger['role'],
                    'state' => $trigger['state'],
                    'cond' => $trigger['cond'],
                    'say' => $trigger['say'],
                    'next' => $next,
                    'stop' => (bool) $stop,
                ];
            }
            $this->processTriggers[$process] = $list;
        }

        $this->isa = $this->validateStringListMap($input['isa'] ?? [], 'isa');
        $this->madeOf = $this->validateStringListMap($input['made_of'] ?? [], 'made_of');

        $rawSymbols = $input['parameter_symbols'] ?? [];
        if (!is_array($rawSymbols)) {
            throw new InvalidArgumentException('parameter_symbols must be a map.');
        }
        $this->parameterSymbols = [];
        foreach ($rawSymbols as $sym => $mappings) {
            if (!is_string($sym) || trim($sym) === '' || !is_array($mappings) || !array_is_list($mappings)) {
                throw new InvalidArgumentException('parameter_symbols must map symbols to mapping lists.');
            }
            $list = [];
            foreach ($mappings as $mIndex => $mapping) {
                if (!is_array($mapping) || !is_string($mapping['param'] ?? null) || trim($mapping['param']) === '' || (!is_int($mapping['mult'] ?? null) && !is_float($mapping['mult'] ?? null))) {
                    throw new InvalidArgumentException('Parameter symbol mapping at index ' . $mIndex . ' requires param and numeric mult.');
                }
                $list[] = ['param' => $mapping['param'], 'mult' => (float) $mapping['mult']];
            }
            $this->parameterSymbols[$sym] = $list;
        }

        $rawMeasures = $input['measures'] ?? [];
        if (!is_array($rawMeasures) || !array_is_list($rawMeasures)) {
            throw new InvalidArgumentException('measures must be a list.');
        }
        $this->measures = [];
        foreach ($rawMeasures as $mIndex => $measure) {
            if (!is_array($measure) || !is_string($measure['concept'] ?? null) || trim($measure['concept']) === '' || !is_string($measure['param'] ?? null) || trim($measure['param']) === '' || !is_int($measure['num'] ?? null) || !is_int($measure['den'] ?? null)) {
                throw new InvalidArgumentException('Measure at index ' . $mIndex . ' requires concept, param and integer num/den.');
            }
            $key = $measure['concept'] . '|' . $measure['param'];
            if (!isset($this->measures[$key])) {
                $this->measures[$key] = [$measure['num'], $measure['den']];
            }
        }

        $rawParamRules = $input['param_rules'] ?? [];
        if (!is_array($rawParamRules)) {
            throw new InvalidArgumentException('param_rules must be a map.');
        }
        $this->paramRules = [];
        foreach ($rawParamRules as $sym => $rules) {
            if (!is_string($sym) || trim($sym) === '' || !is_array($rules) || !array_is_list($rules)) {
                throw new InvalidArgumentException('param_rules must map symbols to rule lists.');
            }
            $list = [];
            foreach ($rules as $rIndex => $rule) {
                if (!is_array($rule) || !is_string($rule['class'] ?? null) || trim($rule['class']) === '' || !is_string($rule['expr'] ?? null) || trim($rule['expr']) === '') {
                    throw new InvalidArgumentException('Param rule at index ' . $rIndex . ' requires non-empty class and expr.');
                }
                $note = $rule['note'] ?? '';
                if (!is_string($note)) {
                    throw new InvalidArgumentException('Param rule note must be a string.');
                }
                $list[] = ['class' => $rule['class'], 'expr' => $rule['expr'], 'note' => $note];
            }
            $this->paramRules[$sym] = $list;
        }
    }

    /**
     * @param mixed $sceneValue
     * @return array<string,mixed>
     */
    private function simulate(mixed $sceneValue): array
    {
        if (!is_array($sceneValue)) {
            throw new InvalidArgumentException('scene must be an array.');
        }
        $env = $sceneValue['env'] ?? null;
        $process = $sceneValue['process'] ?? null;
        if (!is_string($env) || trim($env) === '' || !is_string($process) || trim($process) === '') {
            throw new InvalidArgumentException('scene requires non-empty env and process.');
        }
        $roles = $sceneValue['roles'] ?? [];
        if (!is_array($roles)) {
            throw new InvalidArgumentException('scene.roles must be a map.');
        }
        foreach ($roles as $role => $concept) {
            if (!is_string($role) || trim($role) === '' || !is_string($concept) || trim($concept) === '') {
                throw new InvalidArgumentException('scene.roles must map role names to concept ids.');
            }
        }
        $set = $sceneValue['set'] ?? [];
        if (!is_array($set)) {
            throw new InvalidArgumentException('scene.set must be a map.');
        }
        $dt = $sceneValue['dt'] ?? 0.5;
        $tEnd = $sceneValue['t_end'] ?? 60;
        if ((!is_int($dt) && !is_float($dt)) || $dt <= 0 || !is_finite((float) $dt)) {
            throw new InvalidArgumentException('scene.dt must be a positive number.');
        }
        if ((!is_int($tEnd) && !is_float($tEnd)) || $tEnd < 0 || !is_finite((float) $tEnd)) {
            throw new InvalidArgumentException('scene.t_end must be a non-negative number.');
        }
        $dt = (float) $dt;
        $tEnd = (float) $tEnd;
        $sceneId = $sceneValue['id'] ?? null;
        if ($sceneId !== null && !is_string($sceneId)) {
            throw new InvalidArgumentException('scene.id must be a string.');
        }
        $id = $sceneId !== null && $sceneId !== '' ? $sceneId : 'scene:' . substr(md5(json_encode($sceneValue)), 0, 10);

        $values = [];
        foreach ($this->envParams($env) as $key => $value) {
            $values['exec.' . $key] = $value;
        }
        foreach ($set as $key => $value) {
            if (!is_string($key) || (!is_int($value) && !is_float($value))) {
                throw new InvalidArgumentException('scene.set must map names to numbers.');
            }
            $values[$key] = (float) $value;
        }

        $state = [];
        $events = [];
        $missing = [];
        $track = [];
        $derived = [];
        $busy = [];
        $envName = $this->envNames[$env] ?? $env;
        $processName = $this->processNames[$process] ?? $process;
        $events[] = ['t' => 0.0, 'kind' => 'start', 'text' => $processName . ' in environment ' . $envName];
        $rules = $this->processRules[$process] ?? [];
        $triggers = $this->processTriggers[$process] ?? [];

        $resolve = function (string $name) use (&$values, &$missing, &$derived, &$busy, $roles, $dt, &$resolve): ?float {
            if (array_key_exists($name, $values)) {
                return $values[$name];
            }
            if ($name === 't') {
                return $values['t'] ?? 0.0;
            }
            if ($name === 'dt') {
                return $dt;
            }
            [$role, $sym] = array_pad(explode('.', $name, 2), 2, '');
            if ($sym !== '' && isset($roles[$role]) && ($value = $this->entityValue($roles[$role], $sym)) !== null) {
                return $values[$name] = $value;
            }
            if ($sym !== '' && isset($roles[$role]) && !isset($busy[$name])) {
                $busy[$name] = true;
                $before = $missing;
                foreach ($this->paramRulesFor($roles[$role], $sym) as $rule) {
                    $expr = str_replace('self.', $role . '.', $rule['expr']);
                    $value = $this->evaluateExpr($expr, $resolve);
                    if ($value !== null) {
                        unset($busy[$name]);
                        $derived[$name] = $rule['note'];
                        $missing = $before;
                        return $values[$name] = $value;
                    }
                }
                $missing = $before;
                unset($busy[$name]);
            }
            $missing[$name] = true;
            return null;
        };

        for ($t = $dt; $t <= $tEnd + 1e-9; $t += $dt) {
            $values['t'] = $t;
            foreach ($rules as $rule) {
                if (!array_key_exists($rule['sym'], $values) && str_contains($rule['expr'], $rule['sym'])) {
                    $values[$rule['sym']] = 0.0;
                }
                $value = $this->evaluateExpr($rule['expr'], $resolve);
                if ($value === null) {
                    break 2;
                }
                $values[$rule['sym']] = $value;
            }
            if (abs($t - round($t)) < $dt / 2) {
                foreach ($values as $key => $value) {
                    if (preg_match('/^[a-z]+\.(x|h)$/', (string) $key) === 1) {
                        $track[] = ['t' => round($t, 3), 'sym' => (string) $key, 'v' => round($value, 3)];
                    }
                }
            }
            foreach ($triggers as $trigger) {
                if (isset($state[$trigger['role']]) && $state[$trigger['role']] === $trigger['state']) {
                    continue;
                }
                if ($this->condition($trigger['cond'], $resolve) !== true) {
                    continue;
                }
                $state[$trigger['role']] = $trigger['state'];
                $text = preg_replace_callback(
                    '/\{([a-z_]+\.[A-Za-z_]+|t)\}/',
                    static fn (array $match): string => isset($values[$match[1]]) ? self::fmt($values[$match[1]]) : $match[0],
                    $trigger['say']
                );
                $events[] = ['t' => round($t, 3), 'kind' => 'state', 'text' => $text];
                if ($trigger['next'] !== '') {
                    $events[] = ['t' => round($t, 3), 'kind' => 'process', 'text' => $this->processNames[$trigger['next']] ?? $trigger['next']];
                }
                if ($trigger['stop'] === true) {
                    break 2;
                }
                if ($trigger['next'] !== '' && ($this->processRules[$trigger['next']] ?? []) !== []) {
                    $process = $trigger['next'];
                    $rules = $this->processRules[$process] ?? [];
                    $triggers = $this->processTriggers[$process] ?? [];
                    continue 2;
                }
            }
        }
        foreach ($derived as $key => $note) {
            $events[] = ['t' => 0.0, 'kind' => 'derived', 'text' => $key . ' = ' . self::fmt((float) $values[$key]) . ' (derived: ' . $note . ')'];
        }
        if ($missing !== []) {
            $events[] = ['t' => round($values['t'] ?? 0.0, 3), 'kind' => 'missing', 'text' => 'missing values: ' . implode(', ', array_keys($missing))];
        } elseif ($state === []) {
            $events[] = ['t' => $tEnd, 'kind' => 'stop', 'text' => 'no transition conditions triggered during the scene'];
        }
        foreach ($values as $key => $value) {
            if (preg_match('/^[a-z]+\.(x|h)$/', (string) $key) === 1) {
                $track[] = ['t' => round((float) ($values['t'] ?? 0.0), 3), 'sym' => (string) $key, 'v' => round($value, 3)];
            }
        }
        $roundedValues = [];
        foreach ($values as $key => $value) {
            if ($key !== 't') {
                $roundedValues[$key] = round($value, 4);
            }
        }
        return [
            'format' => self::FORMAT,
            'status' => 'DYNAMICS_SCENE_CANDIDATE_ONLY',
            'id' => $id,
            'track' => $track,
            'events' => $events,
            'state' => $state,
            'values' => $roundedValues,
            'missing' => array_keys($missing),
            'derived' => $derived,
            'truth_verified' => false,
            'persisted' => false,
            'input_mutated' => false,
        ];
    }

    /** @return array<string,float> */
    private function envParams(string $env): array
    {
        $chain = [];
        $current = $env;
        for ($i = 0; $current !== '' && $i < 10; $i++) {
            $chain[] = $current;
            $current = $this->environments[$current]['parent'] ?? '';
        }
        $out = [];
        foreach (array_reverse($chain) as $entry) {
            foreach ($this->environments[$entry]['params'] ?? [] as $param) {
                $out[$param['sym']] = (int) $param['num'] / max(1, (int) $param['den']);
            }
        }
        return $out;
    }

    /** @return list<string> */
    private function genera(string $concept): array
    {
        $out = [];
        $seen = [$concept => true];
        $level = [$concept];
        while ($level !== []) {
            $next = [];
            foreach ($level as $current) {
                foreach ($this->isa[$current] ?? [] as $parent) {
                    if (!isset($seen[$parent])) {
                        $seen[$parent] = true;
                        $out[] = $parent;
                        $next[] = $parent;
                    }
                }
            }
            $level = $next;
        }
        return $out;
    }

    private function entityValue(string $concept, string $sym): ?float
    {
        $genera = $this->genera($concept);
        $ids = array_merge([$concept], $genera);
        foreach (array_merge([$concept], $genera) as $current) {
            foreach ($this->madeOf[$current] ?? [] as $material) {
                $ids[] = $material;
            }
        }
        foreach ($ids as $candidate) {
            foreach ($this->parameterSymbols[$sym] ?? [] as $mapping) {
                $key = $candidate . '|' . $mapping['param'];
                if (isset($this->measures[$key])) {
                    [$num, $den] = $this->measures[$key];
                    return (int) $num / max(1, (int) $den) * $mapping['mult'];
                }
            }
        }
        return null;
    }

    /** @return list<array{class:string,expr:string,note:string}> */
    private function paramRulesFor(string $concept, string $sym): array
    {
        $rows = $this->paramRules[$sym] ?? [];
        $chain = array_merge([$concept], $this->genera($concept));
        usort($rows, static function (array $a, array $b) use ($chain): int {
            $ia = array_search($a['class'], $chain, true);
            $ib = array_search($b['class'], $chain, true);
            return ($ia === false ? 99 : $ia) <=> ($ib === false ? 99 : $ib);
        });
        return array_values(array_filter($rows, static fn (array $rule): bool => in_array($rule['class'], $chain, true) || $rule['class'] === '*'));
    }

    private function condition(string $condition, callable $resolve): ?bool
    {
        $anyParts = preg_split('/\s+or\s+/u', $condition) ?: [];
        foreach ($anyParts as $any) {
            $all = true;
            $allParts = preg_split('/\s+and\s+/u', $any) ?: [];
            foreach ($allParts as $comparison) {
                if (preg_match('/^(.+?)\s*(>=|<=|==|>|<)\s*(.+)$/u', trim($comparison), $match) !== 1) {
                    return null;
                }
                $left = $this->evaluateExpr($match[1], $resolve);
                $right = $this->evaluateExpr($match[3], $resolve);
                if ($left === null || $right === null) {
                    return null;
                }
                $ok = match ($match[2]) {
                    '>' => $left > $right,
                    '<' => $left < $right,
                    '>=' => $left >= $right,
                    '<=' => $left <= $right,
                    '==' => abs($left - $right) < 1e-9,
                    default => false,
                };
                if (!$ok) {
                    $all = false;
                    break;
                }
            }
            if ($all) {
                return true;
            }
        }
        return false;
    }

    private function evaluateExpr(string $expr, callable $resolve): ?float
    {
        preg_match_all('/\s*(\d+(?:[.,]\d+)?|[A-Za-z_][A-Za-z_0-9]*(?:\.[A-Za-z_][A-Za-z_0-9]*)?|[-+*\/^(),])/u', $expr, $matches);
        $tokens = $matches[1];
        $index = 0;
        $expression = null;
        $term = null;
        $factor = null;
        $unary = null;
        $atom = null;
        $expression = function () use (&$tokens, &$index, &$term) {
            $value = $term();
            while ($value !== null && isset($tokens[$index]) && in_array($tokens[$index], ['+', '-'], true)) {
                $op = $tokens[$index++];
                $right = $term();
                if ($right === null) {
                    return null;
                }
                $value = $op === '+' ? $value + $right : $value - $right;
            }
            return $value;
        };
        $term = function () use (&$tokens, &$index, &$factor) {
            $value = $factor();
            while ($value !== null && isset($tokens[$index]) && in_array($tokens[$index], ['*', '/'], true)) {
                $op = $tokens[$index++];
                $right = $factor();
                if ($right === null) {
                    return null;
                }
                $value = $op === '*' ? $value * $right : ($right == 0.0 ? INF : $value / $right);
            }
            return $value;
        };
        $factor = function () use (&$tokens, &$index, &$unary, &$factor) {
            $value = $unary();
            if ($value !== null && ($tokens[$index] ?? '') === '^') {
                $index++;
                $right = $factor();
                return $right === null ? null : $value ** $right;
            }
            return $value;
        };
        $unary = function () use (&$tokens, &$index, &$unary, &$atom) {
            if (($tokens[$index] ?? '') === '-') {
                $index++;
                $value = $unary();
                return $value === null ? null : -$value;
            }
            return $atom();
        };
        $atom = function () use (&$tokens, &$index, &$expression, $resolve) {
            $token = $tokens[$index++] ?? null;
            if ($token === null) {
                return null;
            }
            if ($token === '(') {
                $value = $expression();
                if (($tokens[$index] ?? '') !== ')') {
                    return null;
                }
                $index++;
                return $value;
            }
            if (preg_match('/^\d/', $token) === 1) {
                return (float) str_replace(',', '.', $token);
            }
            if (in_array($token, ['min', 'max', 'abs', 'sqrt'], true) && ($tokens[$index] ?? '') === '(') {
                $index++;
                $args = [];
                while (true) {
                    $value = $expression();
                    if ($value === null) {
                        return null;
                    }
                    $args[] = $value;
                    if (($tokens[$index] ?? '') === ',') {
                        $index++;
                        continue;
                    }
                    break;
                }
                if (($tokens[$index] ?? '') !== ')') {
                    return null;
                }
                $index++;
                return match ($token) {
                    'min' => min($args),
                    'max' => max($args),
                    'abs' => abs($args[0]),
                    'sqrt' => sqrt(max(0.0, $args[0])),
                };
            }
            return $resolve($token);
        };
        $value = $expression();
        return $index === count($tokens) ? $value : null;
    }

    /**
     * @param mixed $value
     * @return array<string,string>
     */
    private function validateStringMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of strings.');
        }
        $out = [];
        foreach ($value as $key => $item) {
            if (!is_string($key) || $key === '' || !is_string($item)) {
                throw new InvalidArgumentException($field . ' must map non-empty strings to strings.');
            }
            $out[$key] = $item;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,list<string>>
     */
    private function validateStringListMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of concept to string list.');
        }
        $out = [];
        foreach ($value as $key => $items) {
            if (!is_string($key) || trim($key) === '' || !is_array($items) || !array_is_list($items)) {
                throw new InvalidArgumentException($field . ' must map concepts to lists.');
            }
            $list = [];
            foreach ($items as $item) {
                if (!is_string($item) || trim($item) === '') {
                    throw new InvalidArgumentException($field . ' items must be non-empty strings.');
                }
                if (!in_array($item, $list, true)) {
                    $list[] = $item;
                }
            }
            $out[$key] = $list;
        }
        return $out;
    }
}
