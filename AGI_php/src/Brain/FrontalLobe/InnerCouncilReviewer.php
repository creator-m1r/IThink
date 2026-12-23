<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Deterministic inner council review of a candidate dossier.
 *
 * Four explicit roles (inventor, analyst, technologist, safety) evaluate
 * ordered rules over dossier features. Missing required evidence yields
 * no_evidence rather than support; absolute veto rejects and ordinary veto
 * requires repair. The result is a candidate review only and never writes to
 * the world model or memory.
 */
final class InnerCouncilReviewer
{
    public const FORMAT = 'ithink-council/1';
    public const ROLES = ['inventor', 'analyst', 'technologist', 'safety'];

    private const FEATURES = [
        'functions_open', 'stages', 'efficiency', 'check_failed', 'min_safety', 'fea_safety',
        'clash', 'trapped', 'no_access', 'unmachinable', 'setups', 'nonstandard', 'risks_open', 'load_fall',
    ];
    private const OPERATORS = ['>', '>=', '<', '<=', '=='];
    private const FORCES = ['absolute', 'veto', 'note'];

    /**
     * @param array<string,mixed> $dossier
     * @return array<string,?float>
     */
    public static function features(array $dossier): array
    {
        $numeric = static fn (mixed $value): ?float => is_numeric($value) ? (float) $value : null;
        $functions = is_array($dossier['functions'] ?? null) ? $dossier['functions'] : [];
        $required = isset($functions['required']) ? array_values((array) $functions['required']) : null;
        $closed = array_values((array) ($functions['closed'] ?? []));
        $checks = isset($dossier['checks']) && is_array($dossier['checks']) && $dossier['checks'] !== [] ? $dossier['checks'] : null;
        $failed = null;
        $minSafety = null;
        if ($checks !== null) {
            $failed = 0.0;
            foreach ($checks as $check) {
                if (!is_array($check)) {
                    throw new InvalidArgumentException('checks items must be arrays.');
                }
                if (($check['ok'] ?? false) !== true) {
                    $failed++;
                }
                $safety = $numeric($check['safety'] ?? null);
                if ($safety !== null) {
                    $minSafety = $minSafety === null ? $safety : min($minSafety, $safety);
                }
            }
        }
        $i4 = is_array($dossier['i4'] ?? null) ? $dossier['i4'] : null;
        $dfm = is_array($dossier['dfm'] ?? null) ? $dossier['dfm'] : null;
        $safety = is_array($dossier['safety'] ?? null) ? $dossier['safety'] : [];
        $metrics = is_array($dossier['metrics'] ?? null) ? $dossier['metrics'] : [];
        $f2 = is_array($dossier['f2'] ?? null) ? $dossier['f2'] : [];
        $risks = isset($safety['risks']) ? (array) $safety['risks'] : null;
        return [
            'functions_open' => $required === null ? null : (float) count(array_diff($required, $closed)),
            'stages' => $numeric($metrics['stages'] ?? null),
            'efficiency' => $numeric($metrics['efficiency'] ?? null),
            'check_failed' => $failed,
            'min_safety' => $minSafety,
            'fea_safety' => $numeric($f2['minSafetyFactor'] ?? null),
            'clash' => $i4 === null ? null : (float) ($numeric($i4['clash'] ?? 0) ?? 0),
            'trapped' => $i4 === null ? null : (float) count((array) ($i4['trapped_parts'] ?? [])),
            'no_access' => $i4 === null ? null : (float) count((array) ($i4['no_access'] ?? [])),
            'unmachinable' => $dfm === null ? null : (float) ($numeric($dfm['unmachinable'] ?? 0) ?? 0),
            'setups' => $dfm === null ? null : $numeric($dfm['setups'] ?? null),
            'nonstandard' => $dfm === null ? null : $numeric($dfm['nonstandard'] ?? null),
            'risks_open' => $risks === null ? null : (float) count(array_filter($risks, static fn (mixed $risk): bool => is_array($risk) && empty($risk['closed']))),
            'load_fall' => isset($safety['load_fall']) ? ((bool) $safety['load_fall'] ? 1.0 : 0.0) : null,
        ];
    }

    /**
     * @param array<string,mixed> $input {dossier, rules}
     * @return array<string,mixed>
     */
    public function review(array $input): array
    {
        $dossier = $input['dossier'] ?? null;
        if (!is_array($dossier)) {
            throw new InvalidArgumentException('dossier must be an array.');
        }
        $this->validateDossier($dossier);
        $rules = $this->validateRules($input['rules'] ?? []);
        $features = self::features($dossier);
        $roles = [];
        foreach (self::ROLES as $role) {
            $roles[$role] = ['vote' => 'for', 'findings' => [], 'missing' => [], 'checked' => 0];
        }
        $vetoes = [];
        $fixes = [];
        foreach ($rules as $rule) {
            $role = $rule['role'];
            $value = $features[$rule['feature']] ?? null;
            if ($value === null) {
                if ($rule['force'] !== 'note') {
                    $roles[$role]['missing'][] = $rule['feature'];
                }
                continue;
            }
            $roles[$role]['checked']++;
            $threshold = $rule['value'];
            $hit = match ($rule['op']) {
                '>' => $value > $threshold,
                '>=' => $value >= $threshold,
                '<' => $value < $threshold,
                '<=' => $value <= $threshold,
                '==' => $value == $threshold,
                default => false,
            };
            if (!$hit) {
                continue;
            }
            $finding = [
                'code' => $rule['code'],
                'feature' => $rule['feature'],
                'value' => $value,
                'limit' => $threshold,
                'force' => $rule['force'],
                'fix' => $rule['fix'],
            ];
            $roles[$role]['findings'][] = $finding;
            if ($rule['force'] === 'absolute') {
                $roles[$role]['vote'] = 'absolute_veto';
                $vetoes[] = ['role' => $role] + $finding;
            } elseif ($rule['force'] === 'veto') {
                if ($roles[$role]['vote'] !== 'absolute_veto') {
                    $roles[$role]['vote'] = 'veto';
                }
                $vetoes[] = ['role' => $role] + $finding;
            }
            if ($rule['fix'] !== '' && $rule['force'] !== 'note') {
                $fixes[$rule['fix']] = true;
            }
        }
        foreach ($roles as $role => $state) {
            if ($state['vote'] === 'for' && $state['checked'] === 0 && $state['missing'] !== []) {
                $roles[$role]['vote'] = 'no_evidence';
            }
        }
        $votes = array_column($roles, 'vote');
        $verdict = in_array('absolute_veto', $votes, true)
            ? 'reject'
            : (in_array('veto', $votes, true)
                ? 'repair'
                : (in_array('no_evidence', $votes, true)
                    ? 'insufficient'
                    : (array_filter($roles, static fn (array $v): bool => $v['findings'] !== []) !== [] ? 'accept_notes' : 'accept')));
        foreach ($roles as $role => $state) {
            $roles[$role]['missing'] = array_values(array_unique($state['missing']));
            unset($roles[$role]['checked']);
        }
        return [
            'format' => self::FORMAT,
            'status' => 'COUNCIL_REVIEW_CANDIDATE_ONLY',
            'candidate' => (string) ($dossier['id'] ?? ''),
            'verdict' => $verdict,
            'roles' => $roles,
            'vetoes' => $vetoes,
            'fixes' => array_keys($fixes),
            'action_executed' => false,
            'world_mutated' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $input {dossiers, rules}
     * @return array<string,mixed>
     */
    public function rank(array $input): array
    {
        $dossiers = $input['dossiers'] ?? null;
        if (!is_array($dossiers) || !array_is_list($dossiers)) {
            throw new InvalidArgumentException('dossiers must be a list.');
        }
        $rules = $input['rules'] ?? [];
        $order = ['accept' => 0, 'accept_notes' => 1, 'insufficient' => 2, 'repair' => 3, 'reject' => 4];
        $reviewed = [];
        foreach (array_values($dossiers) as $index => $dossier) {
            if (!is_array($dossier)) {
                throw new InvalidArgumentException('Dossier at index ' . $index . ' must be an array.');
            }
            $reviewed[] = $this->review(['dossier' => $dossier, 'rules' => $rules]);
        }
        usort($reviewed, static function (array $a, array $b) use ($order): int {
            return $order[$a['verdict']] <=> $order[$b['verdict']]
                ?: count($a['vetoes']) <=> count($b['vetoes'])
                ?: strcmp($a['candidate'], $b['candidate']);
        });
        return [
            'format' => self::FORMAT,
            'status' => 'COUNCIL_RANKING_CANDIDATE_ONLY',
            'ranking' => $reviewed,
            'count' => count($reviewed),
            'action_executed' => false,
            'world_mutated' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $dossier
     */
    private function validateDossier(array $dossier): void
    {
        foreach (['functions', 'checks', 'i4', 'dfm', 'safety', 'metrics', 'f2'] as $section) {
            if (array_key_exists($section, $dossier) && $dossier[$section] !== null && !is_array($dossier[$section])) {
                throw new InvalidArgumentException('dossier.' . $section . ' must be an array or null.');
            }
        }
        if (isset($dossier['checks']) && is_array($dossier['checks'])) {
            foreach ($dossier['checks'] as $index => $check) {
                if (!is_array($check)) {
                    throw new InvalidArgumentException('checks item at index ' . $index . ' must be an array.');
                }
            }
        }
        if (isset($dossier['safety']['risks']) && !is_array($dossier['safety']['risks'])) {
            throw new InvalidArgumentException('dossier.safety.risks must be an array.');
        }
    }

    /**
     * @param mixed $value
     * @return list<array{role:string,feature:string,op:string,value:float,force:string,fix:string,code:string}>
     */
    private function validateRules(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('rules must be a list.');
        }
        $out = [];
        foreach ($value as $index => $rule) {
            if (!is_array($rule)) {
                throw new InvalidArgumentException('Rule at index ' . $index . ' must be an array.');
            }
            $role = $rule['role'] ?? null;
            if (!is_string($role) || !in_array($role, self::ROLES, true)) {
                throw new InvalidArgumentException('Rule role must be one of the council roles at index ' . $index . '.');
            }
            $feature = $rule['feature'] ?? null;
            if (!is_string($feature) || !in_array($feature, self::FEATURES, true)) {
                throw new InvalidArgumentException('Rule feature is unknown at index ' . $index . ': ' . (string) $feature);
            }
            $op = $rule['op'] ?? null;
            if (!is_string($op) || !in_array($op, self::OPERATORS, true)) {
                throw new InvalidArgumentException('Rule op is unsupported at index ' . $index . '.');
            }
            $threshold = $rule['value'] ?? null;
            if (!is_int($threshold) && !is_float($threshold)) {
                throw new InvalidArgumentException('Rule value must be numeric at index ' . $index . '.');
            }
            $force = $rule['force'] ?? null;
            if (!is_string($force) || !in_array($force, self::FORCES, true)) {
                throw new InvalidArgumentException('Rule force must be absolute, veto or note at index ' . $index . '.');
            }
            $fix = $rule['fix'] ?? '';
            $code = $rule['code'] ?? '';
            if (!is_string($fix) || !is_string($code)) {
                throw new InvalidArgumentException('Rule fix and code must be strings at index ' . $index . '.');
            }
            $out[] = [
                'role' => $role,
                'feature' => $feature,
                'op' => $op,
                'value' => (float) $threshold,
                'force' => $force,
                'fix' => $fix,
                'code' => $code,
            ];
        }
        return $out;
    }
}
