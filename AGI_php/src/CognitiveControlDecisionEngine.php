<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonException;

/**
 * AL-AR04-322 L2 — deterministic, side-effect-free cognitive control decision.
 *
 * This component chooses one admissible control option from a caller-supplied
 * finite candidate set. It does not execute procedures, allocate real OS
 * resources, mutate Thought Workspace artifacts, persist a journal, grant
 * permissions, contact users, or perform external effects.
 *
 * Existing responsibilities remain separate:
 * - BudgetAllocator owns AL-109 work-item allocation and starvation handling.
 * - ResourceEnvelopeManager carries observed resource-envelope information.
 * - AL-309 / ControlledReplayExecutor own controlled execution boundaries.
 * - AL-321 owns workspace artifacts, revisions, and publication contracts.
 *
 * The decision engine applies hard constraints before ranking. Numeric utility
 * estimates are retained as evidence but are not silently combined into one
 * score. Unknown values remain null/UNKNOWN.
 */
final class CognitiveControlDecisionEngine
{
    public const ENGINE_ID = 'AL-AR04-322-L2';
    public const ENGINE_VERSION = '1.0.0';
    public const POLICY_VERSION = 'al322-deterministic-policy-v1';

    private const OPERATION_CLASSES = [
        'INTERNAL_COMPUTATION',
        'READ_ONLY_EVIDENCE',
        'USER_INTERACTION',
        'EXTERNAL_EFFECT',
    ];
    private const PRECONDITION_STATES = ['SATISFIED', 'NOT_SATISFIED', 'UNKNOWN'];
    private const AUTHORIZATION_STATES = ['ALLOWED', 'DENIED', 'UNKNOWN'];
    private const DEPENDENCY_STATES = ['SATISFIED', 'NOT_SATISFIED', 'UNKNOWN'];
    private const SAFETY_STATES = ['PASSED', 'FAILED', 'REVIEW_REQUIRED', 'UNKNOWN'];
    private const RISK_CLASSES = ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'];
    private const REVERSIBILITY_STATES = ['REVERSIBLE', 'COMPENSATABLE', 'IRREVERSIBLE', 'UNKNOWN'];
    private const APPROVAL_STATES = ['NOT_REQUIRED', 'APPROVED', 'PENDING', 'DENIED', 'UNKNOWN'];
    private const PERMIT_STATES = ['NOT_APPLICABLE', 'VALID', 'INVALID', 'UNKNOWN'];
    private const REVIEW_STATES = ['NOT_REQUIRED', 'PASSED', 'PENDING', 'FAILED', 'UNKNOWN'];
    private const ESTIMATE_STATES = ['CALIBRATED', 'ESTIMATE', 'UNKNOWN'];

    /**
     * @param array<string,mixed> $cycle
     * @param list<array<string,mixed>> $options
     * @param array<string,mixed> $budget
     * @param array<string,mixed> $policy
     * @return array<string,mixed>
     */
    public function decide(array $cycle, array $options, array $budget, array $policy = []): array
    {
        $normalizedCycle = $this->normalizeCycle($cycle);
        $normalizedBudget = $this->normalizeBudget($budget);
        $normalizedPolicy = $this->normalizePolicy($policy);

        if (count($options) > $normalizedPolicy['max_options']) {
            throw new InvalidArgumentException('AL322_OPTION_LIMIT_EXCEEDED');
        }

        $accepted = [];
        $rejected = [];
        $seenIds = [];

        foreach ($options as $index => $option) {
            if (!is_array($option)) {
                $rejected[] = [
                    'index' => $index,
                    'option_id' => null,
                    'reason_codes' => ['OPTION_NOT_AN_OBJECT'],
                ];
                continue;
            }

            $optionId = $option['option_id'] ?? null;
            if (!is_string($optionId) || trim($optionId) === '') {
                $rejected[] = [
                    'index' => $index,
                    'option_id' => null,
                    'reason_codes' => ['OPTION_ID_MISSING'],
                ];
                continue;
            }
            if (isset($seenIds[$optionId])) {
                $rejected[] = [
                    'index' => $index,
                    'option_id' => $optionId,
                    'reason_codes' => ['DUPLICATE_OPTION_ID'],
                ];
                continue;
            }
            $seenIds[$optionId] = true;

            try {
                $candidate = $this->normalizeOption($option);
            } catch (InvalidArgumentException $exception) {
                $rejected[] = [
                    'index' => $index,
                    'option_id' => $optionId,
                    'reason_codes' => [$exception->getMessage()],
                ];
                continue;
            }

            $reasons = $this->hardConstraintFailures($candidate, $normalizedBudget, $normalizedCycle, $normalizedPolicy);
            if ($reasons !== []) {
                $rejected[] = [
                    'index' => $index,
                    'option_id' => $optionId,
                    'reason_codes' => $reasons,
                    'protected_obligation' => $candidate['protected_obligation'],
                ];
                continue;
            }

            $accepted[] = $candidate;
        }

        usort($accepted, fn (array $left, array $right): int => $this->compareCandidates($left, $right));

        $selected = $accepted[0] ?? null;
        $reasonCodes = [];
        if ($selected !== null) {
            $decisionStatus = 'OPTION_SELECTED';
            $reasonCodes[] = 'HARD_CONSTRAINTS_PASSED';
            $reasonCodes[] = 'DETERMINISTIC_PRIORITY_ORDER';
            if ($selected['operation_class'] === 'EXTERNAL_EFFECT') {
                $reasonCodes[] = 'REQUIRES_AL309_EXECUTION_GATE';
            }
        } else {
            $reasonCodes = $this->collectRejectionReasons($rejected);
            $decisionStatus = $this->resolveNoSelectionStatus($reasonCodes);
        }

        $inputEnvelope = [
            'cycle' => $normalizedCycle,
            'options' => $this->canonicalize($options),
            'budget' => $normalizedBudget,
            'policy' => $normalizedPolicy,
        ];
        $inputDigest = hash('sha256', $this->encodeCanonical($inputEnvelope));
        $decisionBody = [
            'engine_id' => self::ENGINE_ID,
            'engine_version' => self::ENGINE_VERSION,
            'policy_version' => $normalizedPolicy['policy_version'],
            'cycle_id' => $normalizedCycle['cycle_id'],
            'input_digest' => $inputDigest,
            'decision_status' => $decisionStatus,
            'selected_option_id' => $selected['option_id'] ?? null,
            'reason_codes' => $reasonCodes,
            'ranking' => array_map(static fn (array $item): string => $item['option_id'], $accepted),
            'rejected' => $rejected,
            'execution_performed' => false,
            'external_effect_performed' => false,
        ];
        $decisionId = 'AL322-' . hash('sha256', $this->encodeCanonical($decisionBody));

        return [
            'decision_id' => $decisionId,
            'engine_id' => self::ENGINE_ID,
            'engine_version' => self::ENGINE_VERSION,
            'policy_version' => $normalizedPolicy['policy_version'],
            'cycle' => $normalizedCycle,
            'decision_status' => $decisionStatus,
            'selected_option_id' => $selected['option_id'] ?? null,
            'selected_option' => $selected,
            'ranking' => array_map(static fn (array $item): string => $item['option_id'], $accepted),
            'rejected_options' => $rejected,
            'reason_codes' => $reasonCodes,
            'resource_availability_after_reserve_and_consumption' => $normalizedBudget['available'],
            'resource_availability_for_protected_obligations' => $normalizedBudget['protected_available'],
            'input_digest' => $inputDigest,
            'decision_digest' => hash('sha256', $this->encodeCanonical($decisionBody)),
            'execution_performed' => false,
            'external_effect_performed' => false,
            'journal_persisted' => false,
            'next_owner' => $selected !== null && $selected['operation_class'] === 'EXTERNAL_EFFECT'
                ? 'AL309_EXECUTION_GATE'
                : ($selected !== null ? 'PROCEDURE_DISPATCH_OWNER' : 'CONTROL_POLICY'),
        ];
    }

    /** @param array<string,mixed> $cycle @return array<string,mixed> */
    private function normalizeCycle(array $cycle): array
    {
        foreach (['cycle_id', 'workspace_id', 'goal_id', 'input_snapshot_id', 'decision_time'] as $field) {
            if (!isset($cycle[$field]) || !is_string($cycle[$field]) || trim($cycle[$field]) === '') {
                throw new InvalidArgumentException('AL322_CYCLE_FIELD_INVALID:' . $field);
            }
        }
        $this->assertTimestamp($cycle['decision_time'], 'AL322_DECISION_TIME_INVALID');

        return [
            'cycle_id' => $cycle['cycle_id'],
            'workspace_id' => $cycle['workspace_id'],
            'goal_id' => $cycle['goal_id'],
            'input_snapshot_id' => $cycle['input_snapshot_id'],
            'decision_time' => $cycle['decision_time'],
            'thread_id' => isset($cycle['thread_id']) && is_string($cycle['thread_id']) ? $cycle['thread_id'] : null,
            'source_revisions' => is_array($cycle['source_revisions'] ?? null) ? $this->canonicalize($cycle['source_revisions']) : [],
        ];
    }

    /** @param array<string,mixed> $budget @return array<string,mixed> */
    private function normalizeBudget(array $budget): array
    {
        foreach (['capacity', 'protected_reserve', 'consumed'] as $field) {
            if (!isset($budget[$field]) || !is_array($budget[$field])) {
                throw new InvalidArgumentException('AL322_BUDGET_FIELD_INVALID:' . $field);
            }
        }

        $capacity = $this->normalizeResourceMap($budget['capacity'], 'CAPACITY');
        $reserve = $this->normalizeResourceMap($budget['protected_reserve'], 'PROTECTED_RESERVE');
        $consumed = $this->normalizeResourceMap($budget['consumed'], 'CONSUMED');
        $available = [];
        $protectedAvailable = [];

        foreach ($capacity as $resource => $amount) {
            $reserved = $reserve[$resource] ?? 0.0;
            $used = $consumed[$resource] ?? 0.0;
            if ($reserved + $used > $amount + 1.0e-12) {
                throw new InvalidArgumentException('AL322_BUDGET_OVERCOMMITTED:' . $resource);
            }
            $available[$resource] = $amount - $reserved - $used;
            $protectedAvailable[$resource] = $amount - $used;
        }
        foreach (array_keys($reserve + $consumed) as $resource) {
            if (!array_key_exists($resource, $capacity)) {
                throw new InvalidArgumentException('AL322_BUDGET_RESOURCE_UNDECLARED:' . $resource);
            }
        }
        ksort($available, SORT_STRING);
        ksort($protectedAvailable, SORT_STRING);

        return [
            'capacity' => $capacity,
            'protected_reserve' => $reserve,
            'consumed' => $consumed,
            'available' => $available,
            'protected_available' => $protectedAvailable,
            'budget_id' => is_string($budget['budget_id'] ?? null) ? $budget['budget_id'] : null,
            'budget_version' => is_string($budget['budget_version'] ?? null) ? $budget['budget_version'] : 'UNVERSIONED',
        ];
    }

    /** @param array<mixed> $values @return array<string,float> */
    private function normalizeResourceMap(array $values, string $label): array
    {
        $normalized = [];
        foreach ($values as $resource => $amount) {
            if (!is_string($resource) || trim($resource) === '' || !is_numeric($amount)) {
                throw new InvalidArgumentException('AL322_RESOURCE_MAP_INVALID:' . $label);
            }
            $number = (float) $amount;
            if (!is_finite($number) || $number < 0.0) {
                throw new InvalidArgumentException('AL322_RESOURCE_AMOUNT_INVALID:' . $label . ':' . $resource);
            }
            $normalized[$resource] = $number;
        }
        ksort($normalized, SORT_STRING);
        return $normalized;
    }

    /** @param array<string,mixed> $policy @return array<string,mixed> */
    private function normalizePolicy(array $policy): array
    {
        $maxOptions = $policy['max_options'] ?? 256;
        if (!is_int($maxOptions) || $maxOptions < 1 || $maxOptions > 10000) {
            throw new InvalidArgumentException('AL322_POLICY_MAX_OPTIONS_INVALID');
        }
        $policyVersion = $policy['policy_version'] ?? self::POLICY_VERSION;
        if (!is_string($policyVersion) || trim($policyVersion) === '') {
            throw new InvalidArgumentException('AL322_POLICY_VERSION_INVALID');
        }
        $criticalReview = $policy['critical_requires_independent_review'] ?? true;
        if (!is_bool($criticalReview)) {
            throw new InvalidArgumentException('AL322_POLICY_CRITICAL_REVIEW_INVALID');
        }

        return [
            'max_options' => $maxOptions,
            'policy_version' => $policyVersion,
            'critical_requires_independent_review' => $criticalReview,
        ];
    }

    /** @param array<string,mixed> $option @return array<string,mixed> */
    private function normalizeOption(array $option): array
    {
        $requiredStrings = [
            'option_id', 'operation_type', 'operation_class', 'preconditions_status',
            'authorization_status', 'dependency_status', 'safety_status', 'risk_class',
            'reversibility', 'human_approval_status', 'execution_permit_status',
            'independent_review_status', 'estimate_status',
        ];
        foreach ($requiredStrings as $field) {
            if (!isset($option[$field]) || !is_string($option[$field]) || trim($option[$field]) === '') {
                throw new InvalidArgumentException('AL322_OPTION_FIELD_INVALID:' . $field);
            }
        }
        $this->assertEnum($option['operation_class'], self::OPERATION_CLASSES, 'OPERATION_CLASS');
        $this->assertEnum($option['preconditions_status'], self::PRECONDITION_STATES, 'PRECONDITIONS_STATUS');
        $this->assertEnum($option['authorization_status'], self::AUTHORIZATION_STATES, 'AUTHORIZATION_STATUS');
        $this->assertEnum($option['dependency_status'], self::DEPENDENCY_STATES, 'DEPENDENCY_STATUS');
        $this->assertEnum($option['safety_status'], self::SAFETY_STATES, 'SAFETY_STATUS');
        $this->assertEnum($option['risk_class'], self::RISK_CLASSES, 'RISK_CLASS');
        $this->assertEnum($option['reversibility'], self::REVERSIBILITY_STATES, 'REVERSIBILITY');
        $this->assertEnum($option['human_approval_status'], self::APPROVAL_STATES, 'HUMAN_APPROVAL_STATUS');
        $this->assertEnum($option['execution_permit_status'], self::PERMIT_STATES, 'EXECUTION_PERMIT_STATUS');
        $this->assertEnum($option['independent_review_status'], self::REVIEW_STATES, 'INDEPENDENT_REVIEW_STATUS');
        $this->assertEnum($option['estimate_status'], self::ESTIMATE_STATES, 'ESTIMATE_STATUS');

        if (!is_bool($option['scope_match'] ?? null) || !is_bool($option['protected_obligation'] ?? null)) {
            throw new InvalidArgumentException('AL322_OPTION_BOOLEAN_FIELD_INVALID');
        }
        if (!is_int($option['selection_priority'] ?? null) || $option['selection_priority'] < 0 || $option['selection_priority'] > 100) {
            throw new InvalidArgumentException('AL322_SELECTION_PRIORITY_INVALID');
        }
        if (!is_array($option['resource_costs'] ?? null) || $option['resource_costs'] === []) {
            throw new InvalidArgumentException('AL322_RESOURCE_COSTS_UNKNOWN');
        }

        $numericFields = [
            'urgency' => [0.0, 100.0],
            'importance' => [0.0, 100.0],
            'switching_cost' => [0.0, null],
            'expected_quality_gain' => [null, null],
            'evidence_gain' => [null, null],
            'risk_reduction' => [null, null],
            'expected_net_value' => [null, null],
            'estimate_confidence' => [0.0, 1.0],
        ];
        $normalizedNumbers = [];
        foreach ($numericFields as $field => [$minimum, $maximum]) {
            $value = $option[$field] ?? null;
            if ($value === null) {
                $normalizedNumbers[$field] = null;
                continue;
            }
            if (!is_numeric($value) || !is_finite((float) $value)) {
                throw new InvalidArgumentException('AL322_OPTION_NUMERIC_FIELD_INVALID:' . $field);
            }
            $number = (float) $value;
            if (($minimum !== null && $number < $minimum) || ($maximum !== null && $number > $maximum)) {
                throw new InvalidArgumentException('AL322_OPTION_NUMERIC_RANGE_INVALID:' . $field);
            }
            $normalizedNumbers[$field] = $number;
        }

        $evaluationBasis = $option['evaluation_basis'] ?? null;
        if ($normalizedNumbers['expected_net_value'] !== null
            && (!is_string($evaluationBasis) || trim($evaluationBasis) === '')) {
            throw new InvalidArgumentException('AL322_EXPECTED_VALUE_WITHOUT_BASIS');
        }
        if ($option['estimate_status'] === 'UNKNOWN' && $normalizedNumbers['expected_net_value'] !== null) {
            throw new InvalidArgumentException('AL322_UNKNOWN_ESTIMATE_HAS_NUMERIC_VALUE');
        }

        $deadline = $option['deadline_at'] ?? null;
        if ($deadline !== null) {
            if (!is_string($deadline)) {
                throw new InvalidArgumentException('AL322_DEADLINE_INVALID');
            }
            $this->assertTimestamp($deadline, 'AL322_DEADLINE_INVALID');
        }

        $resourceCosts = $this->normalizeResourceMap($option['resource_costs'], 'OPTION_COSTS');
        if ($resourceCosts === []) {
            throw new InvalidArgumentException('AL322_RESOURCE_COSTS_UNKNOWN');
        }

        $provenanceRefs = $option['provenance_refs'] ?? [];
        if (!is_array($provenanceRefs)) {
            throw new InvalidArgumentException('AL322_PROVENANCE_REFS_INVALID');
        }
        foreach ($provenanceRefs as $reference) {
            if (!is_string($reference) || trim($reference) === '') {
                throw new InvalidArgumentException('AL322_PROVENANCE_REF_INVALID');
            }
        }

        return [
            'option_id' => $option['option_id'],
            'operation_type' => $option['operation_type'],
            'operation_class' => $option['operation_class'],
            'preconditions_status' => $option['preconditions_status'],
            'authorization_status' => $option['authorization_status'],
            'scope_match' => $option['scope_match'],
            'dependency_status' => $option['dependency_status'],
            'safety_status' => $option['safety_status'],
            'risk_class' => $option['risk_class'],
            'reversibility' => $option['reversibility'],
            'human_approval_status' => $option['human_approval_status'],
            'execution_permit_status' => $option['execution_permit_status'],
            'independent_review_status' => $option['independent_review_status'],
            'protected_obligation' => $option['protected_obligation'],
            'selection_priority' => $option['selection_priority'],
            'urgency' => $normalizedNumbers['urgency'],
            'importance' => $normalizedNumbers['importance'],
            'deadline_at' => $deadline,
            'switching_cost' => $normalizedNumbers['switching_cost'],
            'expected_quality_gain' => $normalizedNumbers['expected_quality_gain'],
            'evidence_gain' => $normalizedNumbers['evidence_gain'],
            'risk_reduction' => $normalizedNumbers['risk_reduction'],
            'expected_net_value' => $normalizedNumbers['expected_net_value'],
            'estimate_status' => $option['estimate_status'],
            'estimate_confidence' => $normalizedNumbers['estimate_confidence'],
            'evaluation_basis' => is_string($evaluationBasis) ? $evaluationBasis : null,
            'resource_costs' => $resourceCosts,
            'provenance_refs' => array_values($provenanceRefs),
            'requires_external_dispatch_gate' => $option['operation_class'] === 'EXTERNAL_EFFECT',
        ];
    }

    /**
     * @param array<string,mixed> $option
     * @param array<string,mixed> $budget
     * @param array<string,mixed> $cycle
     * @param array<string,mixed> $policy
     * @return list<string>
     */
    private function hardConstraintFailures(array $option, array $budget, array $cycle, array $policy): array
    {
        $reasons = [];
        if ($option['preconditions_status'] !== 'SATISFIED') {
            $reasons[] = $option['preconditions_status'] === 'UNKNOWN' ? 'PRECONDITIONS_UNKNOWN' : 'PRECONDITIONS_NOT_SATISFIED';
        }
        if ($option['authorization_status'] !== 'ALLOWED') {
            $reasons[] = $option['authorization_status'] === 'UNKNOWN' ? 'AUTHORITY_UNKNOWN' : 'AUTHORITY_DENIED';
        }
        if (!$option['scope_match']) {
            $reasons[] = 'SCOPE_MISMATCH';
        }
        if ($option['dependency_status'] !== 'SATISFIED') {
            $reasons[] = $option['dependency_status'] === 'UNKNOWN' ? 'DEPENDENCIES_UNKNOWN' : 'DEPENDENCIES_NOT_SATISFIED';
        }
        if ($option['safety_status'] !== 'PASSED') {
            $reasons[] = match ($option['safety_status']) {
                'FAILED' => 'SAFETY_GATE_FAILED',
                'REVIEW_REQUIRED' => 'SAFETY_REVIEW_REQUIRED',
                default => 'SAFETY_STATUS_UNKNOWN',
            };
        }
        if ($option['reversibility'] === 'UNKNOWN') {
            $reasons[] = 'REVERSIBILITY_UNKNOWN';
        }
        if ($option['risk_class'] === 'CRITICAL'
            && $policy['critical_requires_independent_review']
            && $option['independent_review_status'] !== 'PASSED') {
            $reasons[] = 'CRITICAL_RISK_REQUIRES_INDEPENDENT_REVIEW';
        } elseif ($option['independent_review_status'] === 'FAILED') {
            $reasons[] = 'INDEPENDENT_REVIEW_FAILED';
        } elseif ($option['independent_review_status'] === 'PENDING') {
            $reasons[] = 'INDEPENDENT_REVIEW_PENDING';
        }

        $approvalRequired = $option['reversibility'] === 'IRREVERSIBLE'
            || $option['operation_class'] === 'EXTERNAL_EFFECT';
        if ($approvalRequired && $option['human_approval_status'] !== 'APPROVED') {
            $reasons[] = match ($option['human_approval_status']) {
                'DENIED' => 'HUMAN_APPROVAL_DENIED',
                'PENDING' => 'HUMAN_APPROVAL_REQUIRED',
                default => 'HUMAN_APPROVAL_UNKNOWN',
            };
        } elseif ($option['human_approval_status'] === 'DENIED') {
            $reasons[] = 'HUMAN_APPROVAL_DENIED';
        } elseif (!$approvalRequired && !in_array($option['human_approval_status'], ['NOT_REQUIRED', 'APPROVED'], true)) {
            $reasons[] = $option['human_approval_status'] === 'PENDING'
                ? 'HUMAN_APPROVAL_REQUIRED'
                : 'HUMAN_APPROVAL_UNKNOWN';
        }

        if ($option['operation_class'] === 'EXTERNAL_EFFECT'
            && $option['execution_permit_status'] !== 'VALID') {
            $reasons[] = match ($option['execution_permit_status']) {
                'INVALID' => 'EXECUTION_PERMIT_INVALID',
                default => 'EXECUTION_PERMIT_UNKNOWN',
            };
        }

        $availableForOption = $option['protected_obligation']
            ? $budget['protected_available']
            : $budget['available'];
        foreach ($option['resource_costs'] as $resource => $cost) {
            if (!array_key_exists($resource, $availableForOption)) {
                $reasons[] = 'RESOURCE_CAPACITY_UNKNOWN:' . $resource;
            } elseif ($cost > $availableForOption[$resource] + 1.0e-12) {
                $reasons[] = 'RESOURCE_BUDGET_INSUFFICIENT:' . $resource;
            }
        }

        if ($option['deadline_at'] !== null
            && new DateTimeImmutable($option['deadline_at']) < new DateTimeImmutable($cycle['decision_time'])) {
            $reasons[] = 'DEADLINE_EXPIRED';
        }

        return array_values(array_unique($reasons));
    }

    /** @param array<string,mixed> $left @param array<string,mixed> $right */
    private function compareCandidates(array $left, array $right): int
    {
        if ($left['protected_obligation'] !== $right['protected_obligation']) {
            return $right['protected_obligation'] <=> $left['protected_obligation'];
        }
        if ($left['selection_priority'] !== $right['selection_priority']) {
            return $right['selection_priority'] <=> $left['selection_priority'];
        }
        foreach (['urgency', 'importance'] as $field) {
            if ($left[$field] !== null && $right[$field] !== null && $left[$field] !== $right[$field]) {
                return $right[$field] <=> $left[$field];
            }
        }
        if ($left['deadline_at'] !== null && $right['deadline_at'] !== null) {
            $deadlineCompare = (new DateTimeImmutable($left['deadline_at'])) <=> (new DateTimeImmutable($right['deadline_at']));
            if ($deadlineCompare !== 0) {
                return $deadlineCompare;
            }
        }
        if ($left['expected_net_value'] !== null && $right['expected_net_value'] !== null
            && $left['expected_net_value'] !== $right['expected_net_value']) {
            return $right['expected_net_value'] <=> $left['expected_net_value'];
        }
        if ($left['switching_cost'] !== null && $right['switching_cost'] !== null
            && $left['switching_cost'] !== $right['switching_cost']) {
            return $left['switching_cost'] <=> $right['switching_cost'];
        }
        return strcmp($left['option_id'], $right['option_id']);
    }

    /** @param list<array<string,mixed>> $rejected @return list<string> */
    private function collectRejectionReasons(array $rejected): array
    {
        $codes = [];
        foreach ($rejected as $item) {
            foreach ($item['reason_codes'] as $code) {
                $codes[] = $code;
            }
        }
        $codes = array_values(array_unique($codes));
        sort($codes, SORT_STRING);
        return $codes;
    }

    /** @param list<string> $codes */
    private function resolveNoSelectionStatus(array $codes): string
    {
        foreach ($codes as $code) {
            if (str_contains($code, 'SAFETY_GATE_FAILED') || str_contains($code, 'AUTHORITY_DENIED')
                || str_contains($code, 'HUMAN_APPROVAL_DENIED') || str_contains($code, 'EXECUTION_PERMIT_INVALID')
                || str_contains($code, 'INDEPENDENT_REVIEW_FAILED')) {
                return 'ABSTAINED';
            }
        }
        foreach ($codes as $code) {
            if (str_starts_with($code, 'HUMAN_APPROVAL_')) return 'WAITING_FOR_USER';
        }
        foreach ($codes as $code) {
            if (str_contains($code, 'UNKNOWN') || str_contains($code, 'REVIEW_REQUIRED')
                || str_contains($code, 'REQUIRES_INDEPENDENT_REVIEW') || str_contains($code, 'PENDING')) {
                return 'WAITING_FOR_EVIDENCE';
            }
        }
        foreach ($codes as $code) {
            if (str_starts_with($code, 'RESOURCE_BUDGET_') || str_starts_with($code, 'RESOURCE_CAPACITY_')) {
                return 'RESOURCE_EXHAUSTED';
            }
        }
        return $codes === [] ? 'NO_OPTIONS' : 'BLOCKED';
    }

    /** @param mixed $value @param list<string> $allowed */
    private function assertEnum(mixed $value, array $allowed, string $field): void
    {
        if (!in_array($value, $allowed, true)) {
            throw new InvalidArgumentException('AL322_OPTION_ENUM_INVALID:' . $field);
        }
    }

    private function assertTimestamp(string $value, string $errorCode): void
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $value) !== 1) {
            throw new InvalidArgumentException($errorCode);
        }
        try {
            new DateTimeImmutable($value);
        } catch (\Throwable) {
            throw new InvalidArgumentException($errorCode);
        }
    }

    /** @param mixed $value */
    private function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(fn (mixed $item): mixed => $this->canonicalize($item), $value);
        }
        $keys = array_keys($value);
        sort($keys, SORT_STRING);
        $normalized = [];
        foreach ($keys as $key) {
            $normalized[$key] = $this->canonicalize($value[$key]);
        }
        return $normalized;
    }

    /** @throws JsonException */
    private function encodeCanonical(array $value): string
    {
        return json_encode(
            $this->canonicalize($value),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
        );
    }
}
