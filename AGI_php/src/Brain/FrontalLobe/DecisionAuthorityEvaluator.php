<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Explicit authority and expected-loss evaluation for candidate decisions.
 *
 * Rules, thresholds and uncertainty resolvers are caller-supplied ordered
 * data. The evaluator classifies a decision into A0..A4, computes expected
 * loss (risk), expected value of a verification probe, and recommends one
 * candidate action: block, ask, experiment or act. It never executes an
 * action and never writes a decision journal.
 */
final class DecisionAuthorityEvaluator
{
    public const FORMAT = 'ithink-decision-authority/1';

    public const LEVELS = ['A0', 'A1', 'A2', 'A3', 'A4'];
    public const ACTIONS = ['block', 'ask', 'experiment', 'act'];
    public const UNCERTAINTY = ['physical', 'computational', 'goal'];

    private const DEFAULT_THRESHOLDS = [
        'auto_risk' => 0.35,
        'ask_risk' => 1.0,
        'lab_cost' => 0.5,
        'lab_reliability' => 0.85,
    ];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function evaluate(array $input): array
    {
        $rules = $this->validateRules($input['rules'] ?? []);
        $thresholds = $this->validateThresholds($input['thresholds'] ?? []);
        $uncertaintyRules = $this->validateStringMap($input['uncertainty_rules'] ?? [], 'uncertainty_rules');
        $decision = $input['decision'] ?? null;
        if (!is_array($decision)) {
            throw new InvalidArgumentException('decision must be an array.');
        }
        $choice = $this->choose($decision, $rules, $thresholds, $uncertaintyRules);
        $risk = $this->risk($this->validateOutcomes($decision['outcomes'] ?? []));
        $uncertainty = $this->uncertainty($decision['uncertainty'] ?? null, $uncertaintyRules);
        $lab = $this->eviLab(
            $this->validateOutcomes($decision['outcomes'] ?? []),
            $this->validateProbe($decision['probe'] ?? []),
            $thresholds
        );

        return [
            'format' => self::FORMAT,
            'classification' => $choice['classification'],
            'risk' => $risk,
            'uncertainty' => $uncertainty,
            'evi_lab' => $lab,
            'choice' => [
                'level' => $choice['level'],
                'action' => $choice['action'],
                'risk' => $choice['risk'],
                'rule' => $choice['rule'],
                'note' => $choice['note'],
                'uncertainty' => $choice['uncertainty'],
                'resolves_by' => $choice['resolves_by'],
                'evi_lab' => $choice['evi_lab'],
                'lab_cost' => $choice['lab_cost'],
                'net_value' => $choice['net_value'],
                'worthwhile' => $choice['worthwhile'],
            ],
            'thresholds' => $thresholds,
            'rule_count' => count($rules),
            'action_executed' => false,
            'external_action_authorized' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param list<array<string,mixed>> $rules
     * @return array<string,mixed>
     */
    public function classify(array $decision, array $rules): array
    {
        $safety = ($decision['safety'] ?? false) === true;
        $external = ($decision['touches_external'] ?? false) === true;
        $reversibility = (string) ($decision['reversibility'] ?? 'high');
        $norm = (string) ($decision['norm'] ?? 'strict_law');
        if (!in_array($reversibility, ['high', 'medium', 'low'], true)) {
            throw new InvalidArgumentException('decision.reversibility must be high, medium or low.');
        }
        if (!in_array($norm, ['strict_law', 'tradeoff', 'any'], true)) {
            throw new InvalidArgumentException('decision.norm must be strict_law, tradeoff or any.');
        }
        $normalizedRules = $this->validateRules($rules);
        if ($normalizedRules === []) {
            return [
                'level' => $safety ? 'A0' : ($external ? 'A1' : 'A3'),
                'rule' => 'fallback',
                'note' => '',
                'safety' => $safety,
                'external' => $external,
            ];
        }
        foreach ($normalizedRules as $rule) {
            if ($rule['safety'] === true && $safety) {
                return [
                    'level' => $rule['level'],
                    'rule' => $rule['id'],
                    'note' => $rule['note'],
                    'safety' => true,
                    'external' => $external,
                ];
            }
            if ($rule['safety'] === false && $rule['touches_external'] === true && $external && !$safety) {
                return [
                    'level' => $rule['level'],
                    'rule' => $rule['id'],
                    'note' => $rule['note'],
                    'safety' => false,
                    'external' => true,
                ];
            }
        }
        foreach ($normalizedRules as $rule) {
            if ($rule['safety'] === true || $rule['touches_external'] === true) {
                continue;
            }
            if ($rule['reversibility'] !== 'any' && $rule['reversibility'] !== $reversibility) {
                continue;
            }
            if ($rule['norm'] !== 'any' && $rule['norm'] !== $norm) {
                continue;
            }
            return [
                'level' => $rule['level'],
                'rule' => $rule['id'],
                'note' => $rule['note'],
                'safety' => false,
                'external' => false,
            ];
        }
        return ['level' => 'A3', 'rule' => 'fallback', 'note' => '', 'safety' => false, 'external' => false];
    }

    /**
     * @param list<array{p:float|int,loss:float|int}> $outcomes
     */
    public function risk(array $outcomes): float
    {
        $validated = $this->validateOutcomes($outcomes);
        if ($validated === []) {
            return 0.0;
        }
        $sum = 0.0;
        $best = null;
        foreach ($validated as $outcome) {
            $sum += max(0.0, (float) $outcome['p']);
            $loss = (float) $outcome['loss'];
            $best = $best === null ? $loss : min($best, $loss);
        }
        if ($sum <= 0.0 || $best === null) {
            return 0.0;
        }
        $risk = 0.0;
        foreach ($validated as $outcome) {
            $risk += (max(0.0, (float) $outcome['p']) / $sum) * max(0.0, (float) $outcome['loss'] - $best);
        }
        return round($risk, 4);
    }

    /**
     * @param list<array{p:float|int,loss:float|int}> $outcomes
     * @param array<string,mixed> $probe
     * @param array<string,float> $thresholds
     * @return array{evi:float,cost:float,net:float,reliability:float,worthwhile:bool}
     */
    public function eviLab(array $outcomes, array $probe = [], array $thresholds = []): array
    {
        $t = $this->validateThresholds($thresholds);
        $probe = $this->validateProbe($probe);
        $reliability = isset($probe['reliability']) ? (float) $probe['reliability'] : $t['lab_reliability'];
        $reliability = max(0.0, min(1.0, $reliability));
        $cost = isset($probe['cost']) ? max(0.0, (float) $probe['cost']) : $t['lab_cost'];
        $evi = round($reliability * $this->risk($outcomes), 4);
        $net = round($evi - $cost, 4);
        return [
            'evi' => $evi,
            'cost' => round($cost, 4),
            'net' => $net,
            'reliability' => round($reliability, 4),
            'worthwhile' => $net > 0.0,
        ];
    }

    /**
     * @param array<string,mixed> $decision
     * @param list<array<string,mixed>> $rules
     * @param array<string,float> $thresholds
     * @param array<string,string> $uncertaintyRules
     * @return array<string,mixed>
     */
    public function choose(array $decision, array $rules, array $thresholds = [], array $uncertaintyRules = []): array
    {
        $normalizedRules = $this->validateRules($rules);
        $t = $this->validateThresholds($thresholds);
        $uRules = $this->validateStringMap($uncertaintyRules, 'uncertainty_rules');
        $classification = $this->classify($decision, $normalizedRules);
        $outcomes = $this->validateOutcomes($decision['outcomes'] ?? []);
        $risk = $this->risk($outcomes);
        $uncertainty = $this->uncertainty($decision['uncertainty'] ?? null, $uRules);
        $lab = $this->eviLab($outcomes, $this->validateProbe($decision['probe'] ?? []), $t);
        $action = match ($classification['level']) {
            'A0' => 'block',
            'A1' => 'ask',
            'A2' => $this->resolveA2($uncertainty['resolves_by'], $risk, $t),
            'A3' => $this->resolveA3($uncertainty['resolves_by'], $risk, $lab, $t),
            default => 'act',
        };
        return [
            'level' => $classification['level'],
            'action' => $action,
            'risk' => $risk,
            'rule' => $classification['rule'],
            'note' => $classification['note'],
            'uncertainty' => $uncertainty['kind'],
            'resolves_by' => $uncertainty['resolves_by'],
            'evi_lab' => $lab['evi'],
            'lab_cost' => $lab['cost'],
            'net_value' => $lab['net'],
            'worthwhile' => $lab['worthwhile'],
            'classification' => $classification,
        ];
    }

    /**
     * @param list<array{param:string,op:string,value:mixed}> $conditions
     * @param array<string,mixed> $params
     */
    public function revisit(array $conditions, array $params): bool
    {
        foreach ($conditions as $index => $condition) {
            if (!is_array($condition)) {
                throw new InvalidArgumentException('Invalidation condition at index ' . $index . ' must be an array.');
            }
            $param = $condition['param'] ?? null;
            $op = $condition['op'] ?? null;
            if (!is_string($param) || $param === '' || !is_string($op)) {
                throw new InvalidArgumentException('Invalidation condition requires param and op at index ' . $index . '.');
            }
            if (!in_array($op, ['>', '>=', '<', '<=', '==', '!='], true)) {
                throw new InvalidArgumentException('Unsupported invalidation operator at index ' . $index . ': ' . $op);
            }
            if (!array_key_exists($param, $params)) {
                continue;
            }
            $now = $params[$param];
            $was = $condition['value'] ?? null;
            $numeric = is_numeric($now) && is_numeric($was);
            $a = $numeric ? (float) $now : (string) $now;
            $b = $numeric ? (float) $was : (string) $was;
            $hit = match ($op) {
                '>' => $a > $b,
                '>=' => $a >= $b,
                '<' => $a < $b,
                '<=' => $a <= $b,
                '==' => $a === $b,
                '!=' => $a !== $b,
                default => false,
            };
            if ($hit) {
                return true;
            }
        }
        return false;
    }

    /** @param array<string,mixed> $decision @param array<string,string> $uncertaintyRules */
    public function uncertainty(mixed $kind, array $uncertaintyRules = []): array
    {
        $normalized = $kind === null ? '' : strtolower(trim((string) $kind));
        if (!in_array($normalized, self::UNCERTAINTY, true)) {
            $normalized = 'physical';
        }
        $map = $this->validateStringMap($uncertaintyRules, 'uncertainty_rules');
        return ['kind' => $normalized, 'resolves_by' => $map[$normalized] ?? 'lab'];
    }

    /**
     * @param array<string,float> $thresholds
     */
    private function resolveA2(string $resolvesBy, float $risk, array $thresholds): string
    {
        if ($resolvesBy === 'human') {
            return $risk > $thresholds['ask_risk'] ? 'ask' : 'act';
        }
        return 'experiment';
    }

    /**
     * @param array<string,float> $thresholds
     * @param array<string,mixed> $lab
     */
    private function resolveA3(string $resolvesBy, float $risk, array $lab, array $thresholds): string
    {
        if ($risk <= $thresholds['ask_risk']) {
            return 'act';
        }
        if ($resolvesBy === 'human') {
            return 'ask';
        }
        return ($lab['worthwhile'] ?? false) === true ? 'experiment' : 'act';
    }

    /**
     * @param mixed $value
     * @return list<array{id:string,level:string,safety:bool,touches_external:bool,reversibility:string,norm:string,note:string}>
     */
    private function validateRules(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('rules must be a list.');
        }
        $out = [];
        $seen = [];
        foreach ($value as $index => $rule) {
            if (!is_array($rule)) {
                throw new InvalidArgumentException('Rule at index ' . $index . ' must be an array.');
            }
            $id = $rule['id'] ?? null;
            if ((!is_string($id) && !is_int($id)) || (string) $id === '') {
                throw new InvalidArgumentException('Rule at index ' . $index . ' requires non-empty id.');
            }
            $id = (string) $id;
            if (isset($seen[$id])) {
                throw new InvalidArgumentException('Duplicate authority rule id: ' . $id);
            }
            $seen[$id] = true;
            $level = $rule['level'] ?? null;
            if (!is_string($level) || !in_array($level, self::LEVELS, true)) {
                throw new InvalidArgumentException('Rule level must be one of A0..A4 at index ' . $index . '.');
            }
            $safety = $this->boolFlag($rule['safety'] ?? false, 'safety', $index);
            $external = $this->boolFlag($rule['touches_external'] ?? false, 'touches_external', $index);
            $reversibility = $rule['reversibility'] ?? 'any';
            if (!is_string($reversibility) || !in_array($reversibility, ['high', 'medium', 'low', 'any'], true)) {
                throw new InvalidArgumentException('Rule reversibility must be high, medium, low or any at index ' . $index . '.');
            }
            $norm = $rule['norm'] ?? 'any';
            if (!is_string($norm) || !in_array($norm, ['strict_law', 'tradeoff', 'any'], true)) {
                throw new InvalidArgumentException('Rule norm must be strict_law, tradeoff or any at index ' . $index . '.');
            }
            $note = $rule['note'] ?? '';
            if (!is_string($note)) {
                throw new InvalidArgumentException('Rule note must be a string at index ' . $index . '.');
            }
            $out[] = [
                'id' => $id,
                'level' => $level,
                'safety' => $safety,
                'touches_external' => $external,
                'reversibility' => $reversibility,
                'norm' => $norm,
                'note' => $note,
            ];
        }
        return $out;
    }

    private function boolFlag(mixed $value, string $field, int $index): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if ($value === 0 || $value === 1) {
            return $value === 1;
        }
        throw new InvalidArgumentException('Rule ' . $field . ' must be boolean at index ' . $index . '.');
    }

    /**
     * @param mixed $value
     * @return array<string,float>
     */
    private function validateThresholds(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('thresholds must be an array.');
        }
        $thresholds = self::DEFAULT_THRESHOLDS;
        foreach ($value as $key => $item) {
            if (!is_string($key) || !array_key_exists($key, $thresholds)) {
                throw new InvalidArgumentException('Unknown threshold: ' . (string) $key);
            }
            if (!is_int($item) && !is_float($item)) {
                throw new InvalidArgumentException('Threshold must be numeric: ' . $key);
            }
            if ($key === 'lab_reliability') {
                if ($item < 0 || $item > 1) {
                    throw new InvalidArgumentException('lab_reliability must be in 0..1.');
                }
            } elseif ($item < 0) {
                throw new InvalidArgumentException('Threshold must be non-negative: ' . $key);
            }
            $thresholds[$key] = (float) $item;
        }
        return $thresholds;
    }

    /**
     * @param mixed $value
     * @return list<array{p:float|int,loss:float|int}>
     */
    private function validateOutcomes(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('outcomes must be a list.');
        }
        $out = [];
        foreach ($value as $index => $outcome) {
            if (!is_array($outcome)) {
                throw new InvalidArgumentException('Outcome at index ' . $index . ' must be an array.');
            }
            $p = $outcome['p'] ?? 0.0;
            $loss = $outcome['loss'] ?? 0.0;
            if ((!is_int($p) && !is_float($p)) || (!is_int($loss) && !is_float($loss))) {
                throw new InvalidArgumentException('Outcome p and loss must be numeric at index ' . $index . '.');
            }
            $out[] = ['p' => $p, 'loss' => $loss];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,mixed>
     */
    private function validateProbe(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('probe must be an array.');
        }
        $out = [];
        foreach ($value as $key => $item) {
            if (!is_string($key) || !in_array($key, ['reliability', 'cost'], true)) {
                throw new InvalidArgumentException('Unknown probe key: ' . (string) $key);
            }
            if (!is_int($item) && !is_float($item)) {
                throw new InvalidArgumentException('Probe value must be numeric: ' . $key);
            }
            $out[$key] = $item;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,string>
     */
    private function validateStringMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of string to string.');
        }
        $out = [];
        foreach ($value as $key => $item) {
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException($field . ' key must be a non-empty string.');
            }
            if (!is_string($item)) {
                throw new InvalidArgumentException($field . ' value must be a string for: ' . $key);
            }
            $out[$key] = $item;
        }
        return $out;
    }
}
