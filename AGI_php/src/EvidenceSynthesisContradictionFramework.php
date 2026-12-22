<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.29 — structured comparison of research results and preservation of
 * competing explanations. This component does not choose a winning claim.
 */
final class EvidenceSynthesisContradictionFramework
{
    public const VERSION = 'AL-186.29-PHP-0.1.0';
    private const HYPOTHESIS_STATES = ['PROPOSED', 'UNDER_REVIEW', 'TESTED_INCONCLUSIVE', 'SUPPORTED_BY_RECORDED_TEST', 'CONTRADICTED_BY_RECORDED_TEST', 'UNRESOLVED'];
    private const RELATIONS = ['SAME_QUANTITY', 'SAME_UNIT', 'CONTEXT_COMPATIBLE', 'METHOD_COMPATIBLE'];

    public function analyze(array $results, array $comparisons, array $hypotheses = []): array
    {
        $issues = [];
        foreach (['results' => $results, 'comparisons' => $comparisons, 'hypotheses' => $hypotheses] as $name => $items) {
            if (!array_is_list($items)) $issues[] = $this->issue('COLLECTION_NOT_LIST', $name);
        }
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $resultIndex = [];
        foreach ($results as $i => $item) {
            $path = 'results.' . $i;
            if (!is_array($item)) { $issues[] = $this->issue('RESULT_INVALID', $path); continue; }
            $id = $item['result_id'] ?? null;
            if (!is_string($id) || trim($id) === '') { $issues[] = $this->issue('RESULT_ID_INVALID', $path); continue; }
            if (isset($resultIndex[$id])) $issues[] = $this->issue('RESULT_ID_DUPLICATE', $path . '.result_id');
            foreach (['claim_id', 'quantity', 'unit', 'method_id'] as $field) {
                if (!is_string($item[$field] ?? null) || trim($item[$field]) === '') $issues[] = $this->issue('RESULT_FIELD_REQUIRED', $path . '.' . $field);
            }
            if (!is_int($item['value'] ?? null) && !is_float($item['value'] ?? null)) $issues[] = $this->issue('RESULT_VALUE_NOT_NUMERIC', $path . '.value');
            elseif (!is_finite((float)$item['value'])) $issues[] = $this->issue('RESULT_VALUE_NOT_FINITE', $path . '.value');
            if (!is_array($item['context'] ?? null) || array_is_list($item['context'])) $issues[] = $this->issue('RESULT_CONTEXT_INVALID', $path . '.context');
            if (!is_array($item['evidence_ids'] ?? null) || !array_is_list($item['evidence_ids']) || ($item['evidence_ids'] ?? []) === []) $issues[] = $this->issue('RESULT_EVIDENCE_REQUIRED', $path . '.evidence_ids');
            else foreach ($item['evidence_ids'] as $evidenceId) if (!is_string($evidenceId) || trim($evidenceId) === '') $issues[] = $this->issue('RESULT_EVIDENCE_ID_INVALID', $path . '.evidence_ids');
            if (isset($item['uncertainty'])) {
                $u = $item['uncertainty'];
                if (!is_int($u) && !is_float($u)) $issues[] = $this->issue('UNCERTAINTY_NOT_NUMERIC', $path . '.uncertainty');
                elseif (!is_finite((float)$u) || $u < 0) $issues[] = $this->issue('UNCERTAINTY_INVALID', $path . '.uncertainty');
            }
            try { $this->encode($item); } catch (\JsonException) { $issues[] = $this->issue('RESULT_NOT_JSON_SERIALIZABLE', $path); }
            $resultIndex[$id] = $item;
        }

        $comparisonIndex = [];
        $pairReports = [];
        foreach ($comparisons as $i => $request) {
            $path = 'comparisons.' . $i;
            if (!is_array($request)) { $issues[] = $this->issue('COMPARISON_INVALID', $path); continue; }
            $id = $request['comparison_id'] ?? null;
            if (!is_string($id) || trim($id) === '') { $issues[] = $this->issue('COMPARISON_ID_INVALID', $path); continue; }
            if (isset($comparisonIndex[$id])) $issues[] = $this->issue('COMPARISON_ID_DUPLICATE', $path . '.comparison_id');
            $aId = $request['result_a_id'] ?? null;
            $bId = $request['result_b_id'] ?? null;
            if (!is_string($aId) || !isset($resultIndex[$aId])) $issues[] = $this->issue('COMPARISON_RESULT_A_UNKNOWN', $path . '.result_a_id');
            if (!is_string($bId) || !isset($resultIndex[$bId])) $issues[] = $this->issue('COMPARISON_RESULT_B_UNKNOWN', $path . '.result_b_id');
            if (is_string($aId) && $aId === $bId) $issues[] = $this->issue('COMPARISON_SELF_REFERENCE', $path);
            $tol = $request['absolute_tolerance'] ?? null;
            if ((!is_int($tol) && !is_float($tol)) || !is_finite((float)$tol) || $tol < 0) $issues[] = $this->issue('COMPARISON_TOLERANCE_INVALID', $path . '.absolute_tolerance');
            $keys = $request['required_matching_context_keys'] ?? [];
            if (!is_array($keys) || !array_is_list($keys)) $issues[] = $this->issue('CONTEXT_KEYS_INVALID', $path . '.required_matching_context_keys');
            $comparisonIndex[$id] = $request;
            if (isset($resultIndex[$aId], $resultIndex[$bId]) && is_array($keys)) {
                $pairReports[] = $this->comparePair($id, $resultIndex[$aId], $resultIndex[$bId], (float)$tol, $keys);
            }
        }

        $hypothesisIndex = [];
        foreach ($hypotheses as $i => $hypothesis) {
            $path = 'hypotheses.' . $i;
            if (!is_array($hypothesis)) { $issues[] = $this->issue('HYPOTHESIS_INVALID', $path); continue; }
            $id = $hypothesis['hypothesis_id'] ?? null;
            if (!is_string($id) || trim($id) === '') $issues[] = $this->issue('HYPOTHESIS_ID_INVALID', $path . '.hypothesis_id');
            elseif (isset($hypothesisIndex[$id])) $issues[] = $this->issue('HYPOTHESIS_ID_DUPLICATE', $path . '.hypothesis_id');
            else $hypothesisIndex[$id] = true;
            if (!is_string($hypothesis['comparison_id'] ?? null) || !isset($comparisonIndex[$hypothesis['comparison_id']])) $issues[] = $this->issue('HYPOTHESIS_COMPARISON_UNKNOWN', $path . '.comparison_id');
            if (!is_string($hypothesis['explanation'] ?? null) || trim($hypothesis['explanation']) === '') $issues[] = $this->issue('HYPOTHESIS_EXPLANATION_REQUIRED', $path . '.explanation');
            if (!is_string($hypothesis['state'] ?? null) || !in_array($hypothesis['state'], self::HYPOTHESIS_STATES, true)) $issues[] = $this->issue('HYPOTHESIS_STATE_INVALID', $path . '.state');
            if (!is_array($hypothesis['discriminating_observations'] ?? null) || !array_is_list($hypothesis['discriminating_observations'])) $issues[] = $this->issue('DISCRIMINATING_OBSERVATIONS_INVALID', $path . '.discriminating_observations');
            if (!is_array($hypothesis['supporting_evidence_ids'] ?? null) || !array_is_list($hypothesis['supporting_evidence_ids'])) {
                $issues[] = $this->issue('HYPOTHESIS_EVIDENCE_INVALID', $path . '.supporting_evidence_ids');
            } else foreach ($hypothesis['supporting_evidence_ids'] as $evidenceId) {
                if (!is_string($evidenceId) || trim($evidenceId) === '') $issues[] = $this->issue('HYPOTHESIS_EVIDENCE_ID_INVALID', $path . '.supporting_evidence_ids');
            }
            try { $this->encode($hypothesis); } catch (\JsonException) { $issues[] = $this->issue('HYPOTHESIS_NOT_JSON_SERIALIZABLE', $path); }
        }

        if ($issues !== []) return $this->report('INVALID_GRAPH', $issues, null);

        $plans = [];
        foreach ($pairReports as $pair) {
            $candidateHypotheses = array_values(array_filter($hypotheses, fn($h) => ($h['comparison_id'] ?? null) === $pair['comparison_id']));
            $plans[] = [
                'comparison_id' => $pair['comparison_id'],
                'unresolved' => in_array($pair['classification'], ['NOT_COMPARABLE', 'CONFLICT_CANDIDATE', 'CONTEXT_DIFFERENCE_REQUIRES_REVIEW'], true),
                'candidate_explanations' => $candidateHypotheses,
                'additional_observations_needed' => $this->missingObservations($candidateHypotheses),
                'automatic_resolution' => false,
            ];
        }

        return $this->report('ANALYZED', [], [
            'result_count' => count($resultIndex),
            'comparison_count' => count($pairReports),
            'hypothesis_count' => count($hypotheses),
            'pair_comparisons' => $pairReports,
            'resolution_plans' => $plans,
            'unresolved_comparison_count' => count(array_filter($pairReports, fn($p) => $p['classification'] !== 'NO_DIRECT_CONFLICT_DETECTED')),
            'hypotheses_preserved' => true,
            'automatic_winner_selection' => false,
            'evidence_truth_established' => false,
        ]);
    }

    private function comparePair(string $id, array $a, array $b, float $tolerance, array $keys): array
    {
        $differences = [];
        if (($a['quantity'] ?? null) !== ($b['quantity'] ?? null)) $differences[] = 'QUANTITY_MISMATCH';
        if (($a['unit'] ?? null) !== ($b['unit'] ?? null)) $differences[] = 'UNIT_MISMATCH';
        $contextDifferences = [];
        foreach ($keys as $key) {
            if (!is_string($key) || $key === '') continue;
            if (!array_key_exists($key, $a['context'] ?? []) || !array_key_exists($key, $b['context'] ?? [])
                || $this->encode($a['context'][$key]) !== $this->encode($b['context'][$key])) $contextDifferences[] = $key;
        }
        if ($contextDifferences !== []) $differences[] = 'CONTEXT_MISMATCH';
        if (($a['method_id'] ?? null) !== ($b['method_id'] ?? null)) $differences[] = 'METHOD_MISMATCH';

        $classification = 'NOT_COMPARABLE';
        $delta = null;
        $intervalsOverlap = null;
        if (!in_array('QUANTITY_MISMATCH', $differences, true) && !in_array('UNIT_MISMATCH', $differences, true)
            && !in_array('CONTEXT_MISMATCH', $differences, true)
            && !in_array('METHOD_MISMATCH', $differences, true)
            && is_numeric($a['value'] ?? null) && is_numeric($b['value'] ?? null)) {
            $delta = abs((float)$a['value'] - (float)$b['value']);
            $aLow = (float)$a['value'] - (float)($a['uncertainty'] ?? 0.0);
            $aHigh = (float)$a['value'] + (float)($a['uncertainty'] ?? 0.0);
            $bLow = (float)$b['value'] - (float)($b['uncertainty'] ?? 0.0);
            $bHigh = (float)$b['value'] + (float)($b['uncertainty'] ?? 0.0);
            $intervalsOverlap = max($aLow, $bLow) <= min($aHigh, $bHigh) + $tolerance;
            $classification = $intervalsOverlap ? 'NO_DIRECT_CONFLICT_DETECTED' : 'CONFLICT_CANDIDATE';
        } elseif (in_array('METHOD_MISMATCH', $differences, true)
            && !in_array('UNIT_MISMATCH', $differences, true) && !in_array('QUANTITY_MISMATCH', $differences, true)) {
            $classification = 'METHOD_DIFFERENCE_REQUIRES_REVIEW';
        } elseif (in_array('CONTEXT_MISMATCH', $differences, true)
            && !in_array('UNIT_MISMATCH', $differences, true) && !in_array('QUANTITY_MISMATCH', $differences, true)) {
            $classification = 'CONTEXT_DIFFERENCE_REQUIRES_REVIEW';
        }
        return [
            'comparison_id' => $id,
            'result_a_id' => $a['result_id'],
            'result_b_id' => $b['result_id'],
            'classification' => $classification,
            'structural_differences' => $differences,
            'different_context_keys' => $contextDifferences,
            'absolute_value_difference' => $delta,
            'uncertainty_interval_overlap' => $intervalsOverlap,
            'method_difference_is_explanatory_candidate_only' => in_array('METHOD_MISMATCH', $differences, true),
            'automatic_unit_conversion' => false,
            'automatic_causal_explanation' => false,
        ];
    }

    private function missingObservations(array $hypotheses): array
    {
        $items = [];
        foreach ($hypotheses as $hypothesis) foreach ($hypothesis['discriminating_observations'] ?? [] as $observation) {
            if (is_string($observation) && trim($observation) !== '' && !in_array($observation, $items, true)) $items[] = $observation;
        }
        return $items;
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
        return ['schema_id' => 'ithink.evidence-synthesis-contradiction-report', 'schema_version' => '1.0.0',
            'engine_version' => self::VERSION, 'status' => $status, 'issue_count' => count($issues),
            'issues' => $issues, 'result' => $result];
    }
}
