<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.30 — deterministic planner for comparing caller-proposed experiments.
 *
 * The planner ranks designs only by explicit, inspectable criteria. It never
 * executes an experiment, invents probabilities, or declares a hypothesis true.
 */
final class ExperimentalDesignActiveInvestigationPlanner
{
    public const VERSION = 'AL-186.30-PHP-0.1.0';
    private const DESIGN_TYPES = [
        'DISCRIMINATION', 'COMPARATIVE', 'SCREENING', 'FACTORIAL',
        'REPLICATION', 'CALIBRATION', 'OBSERVATIONAL', 'OTHER'
    ];

    public function plan(array $researchQuestion, array $hypotheses, array $candidateDesigns, array $constraints): array
    {
        $issues = [];
        if (!is_string($researchQuestion['question_id'] ?? null) || trim($researchQuestion['question_id']) === '') $issues[] = $this->issue('QUESTION_ID_REQUIRED', 'research_question.question_id');
        if (!is_string($researchQuestion['description'] ?? null) || trim($researchQuestion['description']) === '') $issues[] = $this->issue('QUESTION_DESCRIPTION_REQUIRED', 'research_question.description');
        if (!is_array($researchQuestion['target_observables'] ?? null) || !array_is_list($researchQuestion['target_observables']) || ($researchQuestion['target_observables'] ?? []) === []) {
            $issues[] = $this->issue('TARGET_OBSERVABLES_REQUIRED', 'research_question.target_observables');
        } else foreach ($researchQuestion['target_observables'] as $observable) {
            if (!is_string($observable) || trim($observable) === '') $issues[] = $this->issue('TARGET_OBSERVABLE_INVALID', 'research_question.target_observables');
        }
        if (!array_is_list($hypotheses) || $hypotheses === []) $issues[] = $this->issue('HYPOTHESES_REQUIRED', 'hypotheses');
        if (!array_is_list($candidateDesigns) || $candidateDesigns === []) $issues[] = $this->issue('CANDIDATE_DESIGNS_REQUIRED', 'candidate_designs');
        if (!is_array($constraints) || ($constraints !== [] && array_is_list($constraints))) $issues[] = $this->issue('CONSTRAINTS_INVALID', 'constraints');
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $hypothesisIds = [];
        foreach ($hypotheses as $i => $hypothesis) {
            $path = 'hypotheses.' . $i;
            if (!is_array($hypothesis)) { $issues[] = $this->issue('HYPOTHESIS_INVALID', $path); continue; }
            $id = $hypothesis['hypothesis_id'] ?? null;
            if (!is_string($id) || trim($id) === '') $issues[] = $this->issue('HYPOTHESIS_ID_REQUIRED', $path . '.hypothesis_id');
            elseif (isset($hypothesisIds[$id])) $issues[] = $this->issue('HYPOTHESIS_ID_DUPLICATE', $path . '.hypothesis_id');
            else $hypothesisIds[$id] = true;
            if (!is_string($hypothesis['statement'] ?? null) || trim($hypothesis['statement']) === '') $issues[] = $this->issue('HYPOTHESIS_STATEMENT_REQUIRED', $path . '.statement');
            if (!is_array($hypothesis['predictions'] ?? null) || (($hypothesis['predictions'] ?? []) !== [] && array_is_list($hypothesis['predictions']))) $issues[] = $this->issue('HYPOTHESIS_PREDICTIONS_INVALID', $path . '.predictions');
            try { $this->encode($hypothesis); } catch (\JsonException) { $issues[] = $this->issue('HYPOTHESIS_NOT_JSON_SERIALIZABLE', $path); }
        }

        $limits = [];
        foreach (['max_runs' => 'MAX_RUNS_INVALID', 'max_cost' => 'MAX_COST_INVALID', 'max_duration_hours' => 'MAX_DURATION_INVALID'] as $key => $error) {
            if (array_key_exists($key, $constraints)) {
                $value = $constraints[$key];
                if ((!is_int($value) && !is_float($value)) || !is_finite((float)$value) || $value < 0) $issues[] = $this->issue($error, 'constraints.' . $key);
                else $limits[$key] = (float)$value;
            }
        }
        foreach (['available_resources', 'required_controls', 'prohibited_conditions'] as $key) {
            if (isset($constraints[$key]) && (!is_array($constraints[$key]) || !array_is_list($constraints[$key]))) {
                $issues[] = $this->issue('CONSTRAINT_LIST_INVALID', 'constraints.' . $key);
            } elseif (isset($constraints[$key])) foreach ($constraints[$key] as $entry) {
                if (!is_string($entry) || trim($entry) === '') $issues[] = $this->issue('CONSTRAINT_VALUE_INVALID', 'constraints.' . $key);
            }
        }

        $designIds = [];
        $evaluations = [];
        foreach ($candidateDesigns as $i => $design) {
            $path = 'candidate_designs.' . $i;
            $issueCountBeforeDesign = count($issues);
            if (!is_array($design)) { $issues[] = $this->issue('DESIGN_INVALID', $path); continue; }
            $id = $design['design_id'] ?? null;
            if (!is_string($id) || trim($id) === '') { $issues[] = $this->issue('DESIGN_ID_REQUIRED', $path . '.design_id'); continue; }
            if (isset($designIds[$id])) $issues[] = $this->issue('DESIGN_ID_DUPLICATE', $path . '.design_id');
            $designIds[$id] = true;
            if (!is_string($design['design_type'] ?? null) || !in_array($design['design_type'], self::DESIGN_TYPES, true)) $issues[] = $this->issue('DESIGN_TYPE_INVALID', $path . '.design_type');
            if (!is_int($design['run_count'] ?? null) || $design['run_count'] < 1) $issues[] = $this->issue('RUN_COUNT_INVALID', $path . '.run_count');
            foreach (['estimated_cost', 'estimated_duration_hours'] as $field) {
                $value = $design[$field] ?? null;
                if ((!is_int($value) && !is_float($value)) || !is_finite((float)$value) || $value < 0) $issues[] = $this->issue('DESIGN_ESTIMATE_INVALID', $path . '.' . $field);
            }
            foreach (['factors', 'resources', 'controls', 'prohibited_condition_exposure'] as $field) {
                if (!is_array($design[$field] ?? null) || !array_is_list($design[$field])) {
                    $issues[] = $this->issue('DESIGN_LIST_INVALID', $path . '.' . $field);
                } else foreach ($design[$field] as $entry) {
                    if (!is_string($entry) || trim($entry) === '') $issues[] = $this->issue('DESIGN_LIST_VALUE_INVALID', $path . '.' . $field);
                }
            }
            if (!is_array($design['predicted_outcomes'] ?? null) || (($design['predicted_outcomes'] ?? []) !== [] && array_is_list($design['predicted_outcomes']))) $issues[] = $this->issue('DESIGN_PREDICTIONS_INVALID', $path . '.predicted_outcomes');
            if (!is_string($design['safety_review_status'] ?? null) || !in_array($design['safety_review_status'], ['NOT_REVIEWED', 'REQUIRES_REVIEW', 'REVIEWED_WITH_RESTRICTIONS', 'REVIEWED'], true)) $issues[] = $this->issue('SAFETY_REVIEW_STATUS_INVALID', $path . '.safety_review_status');
            try { $this->encode($design); } catch (\JsonException) { $issues[] = $this->issue('DESIGN_NOT_JSON_SERIALIZABLE', $path); }
            if (count($issues) === $issueCountBeforeDesign) {
                $evaluations[] = $this->evaluateDesign($design, $hypotheses, $constraints, $limits);
            }
        }

        if ($issues !== []) return $this->report('INVALID_GRAPH', $issues, null);

        usort($evaluations, function (array $a, array $b): int {
            if ($a['eligible'] !== $b['eligible']) return $a['eligible'] ? -1 : 1;
            if ($a['distinguished_hypothesis_pairs'] !== $b['distinguished_hypothesis_pairs']) return $b['distinguished_hypothesis_pairs'] <=> $a['distinguished_hypothesis_pairs'];
            if ($a['unknown_prediction_pairs'] !== $b['unknown_prediction_pairs']) return $a['unknown_prediction_pairs'] <=> $b['unknown_prediction_pairs'];
            if ($a['run_count'] !== $b['run_count']) return $a['run_count'] <=> $b['run_count'];
            if ($a['estimated_cost'] !== $b['estimated_cost']) return $a['estimated_cost'] <=> $b['estimated_cost'];
            if ($a['estimated_duration_hours'] !== $b['estimated_duration_hours']) return $a['estimated_duration_hours'] <=> $b['estimated_duration_hours'];
            return strcmp($a['design_id'], $b['design_id']);
        });

        $eligible = array_values(array_filter($evaluations, fn($item) => $item['eligible']));
        return $this->report('PLANNED', [], [
            'question_id' => $researchQuestion['question_id'],
            'hypothesis_count' => count($hypotheses),
            'candidate_design_count' => count($evaluations),
            'eligible_design_count' => count($eligible),
            'ranked_designs' => $evaluations,
            'preferred_candidate_design_id' => $eligible[0]['design_id'] ?? null,
            'ranking_policy' => 'ELIGIBILITY_THEN_DISCRIMINATING_PAIRS_THEN_UNKNOWN_PAIRS_THEN_RUNS_THEN_COST_THEN_DURATION_THEN_ID',
            'execution_authorized' => false,
            'automatic_experiment_execution' => false,
            'hypothesis_truth_established' => false,
            'negative_results_must_be_archived' => true,
        ]);
    }

    private function evaluateDesign(array $design, array $hypotheses, array $constraints, array $limits): array
    {
        $reasons = [];
        $runs = (int)$design['run_count'];
        $cost = (float)$design['estimated_cost'];
        $duration = (float)$design['estimated_duration_hours'];
        if (isset($limits['max_runs']) && $runs > $limits['max_runs']) $reasons[] = 'RUN_BUDGET_EXCEEDED';
        if (isset($limits['max_cost']) && $cost > $limits['max_cost']) $reasons[] = 'COST_BUDGET_EXCEEDED';
        if (isset($limits['max_duration_hours']) && $duration > $limits['max_duration_hours']) $reasons[] = 'TIME_BUDGET_EXCEEDED';

        $available = $constraints['available_resources'] ?? null;
        if (is_array($available)) foreach ($design['resources'] as $resource) {
            if (!in_array($resource, $available, true)) $reasons[] = 'RESOURCE_UNAVAILABLE:' . (string)$resource;
        }
        foreach ($constraints['required_controls'] ?? [] as $required) {
            if (!in_array($required, $design['controls'], true)) $reasons[] = 'REQUIRED_CONTROL_MISSING:' . (string)$required;
        }
        foreach ($design['prohibited_condition_exposure'] as $condition) {
            if (in_array($condition, $constraints['prohibited_conditions'] ?? [], true)) $reasons[] = 'PROHIBITED_CONDITION:' . (string)$condition;
        }
        if ($design['safety_review_status'] !== 'REVIEWED') $reasons[] = 'SAFETY_REVIEW_NOT_COMPLETE';

        $predictionMap = $design['predicted_outcomes'];
        $known = [];
        foreach ($hypotheses as $hypothesis) {
            $id = $hypothesis['hypothesis_id'];
            $prediction = $predictionMap[$id] ?? null;
            if (is_string($prediction) && trim($prediction) !== '') $known[$id] = $prediction;
        }
        $distinguished = 0;
        $unknown = 0;
        $ids = array_keys($known);
        $allIds = array_map(fn($h) => $h['hypothesis_id'], $hypotheses);
        for ($i = 0; $i < count($allIds); $i++) {
            for ($j = $i + 1; $j < count($allIds); $j++) {
                $a = $allIds[$i]; $b = $allIds[$j];
                if (!isset($known[$a], $known[$b])) { $unknown++; continue; }
                if ($known[$a] !== $known[$b]) $distinguished++;
            }
        }
        return [
            'design_id' => $design['design_id'],
            'design_type' => $design['design_type'],
            'eligible' => $reasons === [],
            'ineligibility_reasons' => array_values(array_unique($reasons)),
            'distinguished_hypothesis_pairs' => $distinguished,
            'unknown_prediction_pairs' => $unknown,
            'run_count' => $runs,
            'estimated_cost' => $cost,
            'estimated_duration_hours' => $duration,
            'safety_review_status' => $design['safety_review_status'],
            'prediction_coverage_count' => count($known),
            'total_hypothesis_count' => count($hypotheses),
            'predictions_are_caller_supplied' => true,
            'execution_authorized' => false,
        ];
    }

    private function encode(mixed $value): string
    {
        return json_encode($this->canonicalize($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    }

    private function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (array_is_list($value)) return array_map(fn($v) => $this->canonicalize($v), $value);
        $keys = array_keys($value);
        usort($keys, fn($a, $b) => strcmp((string)$a, (string)$b));
        $out = [];
        foreach ($keys as $key) $out[$key] = $this->canonicalize($value[$key]);
        return $out;
    }

    private function issue(string $code, string $path): array { return ['code' => $code, 'path' => $path]; }

    private function report(string $status, array $issues, ?array $result): array
    {
        return ['schema_id' => 'ithink.experimental-design-plan-report', 'schema_version' => '1.0.0',
            'engine_version' => self::VERSION, 'status' => $status, 'issue_count' => count($issues),
            'issues' => $issues, 'result' => $result];
    }
}
