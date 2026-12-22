<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\ScientificAssessmentAlgorithmAdapter;

/**
 * AL-263 adapter for the existing AL-231 reviewer-coded hypothesis matrix.
 *
 * It does not interpret source material, infer truth, rank hypotheses or
 * convert coded relations into probabilities. Evidence versions are pinned
 * through AL-261's canonical evidence bundle before AL-231 is invoked.
 */
final class AL231CompetingHypothesisAssessmentAdapter implements ScientificAssessmentAlgorithmAdapter
{
    public const ADAPTER_VERSION = '1.0.0';

    public function algorithmId(): string
    {
        return 'AL-AR04-231';
    }

    public function algorithmVersion(): string
    {
        return self::ADAPTER_VERSION;
    }

    public function requiredContextKeys(): array
    {
        return ['al231_input', 'evidence_bundle'];
    }

    /**
     * @param array<string,mixed> $claim
     * @param array<string,mixed> $context
     * @return array<string,mixed>
     */
    public function assess(array $claim, array $context): array
    {
        $input = $context['al231_input'];
        $bundle = $context['evidence_bundle'];
        if (!is_array($input) || !is_array($bundle)
            || !isset($input['hypotheses'], $input['evidence'], $input['relations'], $input['focal_claim_hypothesis_id'])
            || !is_array($input['hypotheses']) || !array_is_list($input['hypotheses'])
            || !is_array($input['evidence']) || !array_is_list($input['evidence'])
            || !is_array($input['relations']) || !array_is_list($input['relations'])
            || !is_string($input['focal_claim_hypothesis_id']) || trim($input['focal_claim_hypothesis_id']) === ''
            || !isset($bundle['evidence_items']) || !is_array($bundle['evidence_items'])
            || !array_is_list($bundle['evidence_items'])) {
            throw new InvalidArgumentException('AL-263 requires a complete AL-231 input and AL-261 evidence bundle');
        }

        $focalId = $input['focal_claim_hypothesis_id'];
        $focal = null;
        foreach ($input['hypotheses'] as $hypothesis) {
            if (!is_array($hypothesis) || !isset($hypothesis['id'])) {
                throw new InvalidArgumentException('Every AL-231 hypothesis requires an id');
            }
            if ($hypothesis['id'] === $focalId) {
                $focal = $hypothesis;
            }
        }
        if ($focal === null
            || $focalId !== ($claim['claim_id'] ?? null)
            || ($focal['version'] ?? null) !== ($claim['version'] ?? null)
            || ($focal['statement'] ?? null) !== ($claim['statement'] ?? null)
            || ($focal['scope'] ?? null) !== ($claim['scope'] ?? null)
            || ($focal['predictions'] ?? null) !== ($claim['predictions'] ?? null)
            || ($focal['falsifiers'] ?? null) !== ($claim['falsifiers'] ?? null)) {
            throw new InvalidArgumentException('Focal AL-231 hypothesis must exactly match the versioned AL-261 claim');
        }

        $bundleIndex = [];
        foreach ($bundle['evidence_items'] as $item) {
            if (!is_array($item)
                || !isset($item['evidence_id'], $item['version'], $item['evidence_status'], $item['provenance_ref'], $item['source_independence_group'])
                || !is_string($item['evidence_id']) || trim($item['evidence_id']) === ''
                || !is_string($item['version']) || trim($item['version']) === '') {
                throw new InvalidArgumentException('AL-261 evidence item is malformed');
            }
            $ref = $item['evidence_id'] . '@' . $item['version'];
            if (isset($bundleIndex[$ref])) {
                throw new InvalidArgumentException('Duplicate canonical evidence reference: ' . $ref);
            }
            $bundleIndex[$ref] = $item;
        }

        $evidence = [];
        $evidenceRefs = [];
        foreach ($input['evidence'] as $item) {
            if (!is_array($item) || !isset($item['evidence_ref'], $item['description'], $item['observation_state'])
                || !is_string($item['evidence_ref']) || trim($item['evidence_ref']) === ''
                || !is_string($item['description']) || trim($item['description']) === ''
                || !is_string($item['observation_state']) || trim($item['observation_state']) === '') {
                throw new InvalidArgumentException('AL-263 evidence input requires evidence_ref, description and observation_state');
            }
            $ref = $item['evidence_ref'];
            if (!isset($bundleIndex[$ref])) {
                throw new InvalidArgumentException('AL-231 evidence is not present in the canonical AL-261 bundle: ' . $ref);
            }
            if (isset($evidenceRefs[$ref])) {
                throw new InvalidArgumentException('Duplicate AL-231 evidence reference: ' . $ref);
            }
            $canonical = $bundleIndex[$ref];
            $evidenceRefs[$ref] = true;
            $evidence[] = [
                'id' => $ref,
                'description' => $item['description'],
                'review_status' => $canonical['evidence_status'],
                'observation_state' => $item['observation_state'],
                'source_ref' => $canonical['provenance_ref'],
                'source_independence_group' => $canonical['source_independence_group'],
                'observed_at' => $item['observed_at'] ?? null,
            ];
        }
        if ($evidence === []) {
            throw new InvalidArgumentException('AL-231 requires at least one version-pinned evidence item');
        }

        $relations = [];
        foreach ($input['relations'] as $relation) {
            if (!is_array($relation) || !isset(
                $relation['id'], $relation['hypothesis_id'], $relation['evidence_ref'],
                $relation['relation'], $relation['diagnosticity'], $relation['rationale'], $relation['coder_id']
            )) {
                throw new InvalidArgumentException('AL-231 relation requires explicit coder, rationale and versioned evidence_ref');
            }
            $ref = $relation['evidence_ref'];
            if (!isset($evidenceRefs[$ref])) {
                throw new InvalidArgumentException('AL-231 relation references evidence absent from its supplied evidence set: ' . (string) $ref);
            }
            $relations[] = [
                'id' => $relation['id'],
                'hypothesis_id' => $relation['hypothesis_id'],
                'evidence_id' => $ref,
                'relation' => $relation['relation'],
                'diagnosticity' => $relation['diagnosticity'],
                'rationale' => $relation['rationale'],
                'coder_id' => $relation['coder_id'],
                'assumptions' => $relation['assumptions'] ?? [],
            ];
        }

        $analyzer = new CompetingHypothesisMatrixAnalyzer();
        $matrix = $analyzer->analyze($input['hypotheses'], $evidence, $relations);

        $findings = [
            'AL-231 matrix version: ' . $matrix['matrix_version'],
            'AL-231 matrix status: ' . $matrix['status'],
            'Hypotheses evaluated: ' . count($matrix['hypotheses']),
            'Evidence records evaluated: ' . count($matrix['evidence']),
            'Coded relations evaluated: ' . count($matrix['relations']),
            'Missing matrix cells: ' . count($matrix['missing_cells']),
            'Unknown matrix cells: ' . count($matrix['unknown_cells']),
            'Coder disagreements: ' . count($matrix['coding_disagreements']),
            'Recorded contradictions: ' . count($matrix['diagnostic_contradictions']),
            'No hypothesis selected; no ranking or probability generated.',
        ];

        $unresolved = $matrix['missing_cells'] !== []
            || $matrix['unknown_cells'] !== []
            || $matrix['coding_disagreements'] !== [];
        foreach ($matrix['hypotheses'] as $hypothesis) {
            if ($hypothesis['operationalization_status'] !== 'OPERATIONALIZED') {
                $unresolved = true;
                $findings[] = 'Hypothesis has incomplete predictions or falsifiers: ' . $hypothesis['id'];
            }
        }

        $assumptions = [
            'Every hypothesis-to-evidence relation was supplied by an identified reviewer/coder.',
            'The AL-261 evidence bundle is authoritative for evidence version, review status, provenance reference and declared source-independence group.',
            'AL-231 output describes coded relations only and is not an independent semantic interpretation of source content.',
        ];
        $limitations = array_values($matrix['limitations']);
        $limitations[] = 'This adapter never treats a complete matrix as confirmation of the focal claim.';
        $limitations[] = 'A recorded contradiction requires contextual human review and is not an automatic falsification.';

        return [
            'status' => $unresolved ? 'INDETERMINATE' : 'CONCERN',
            'findings' => $findings,
            'evidence_refs' => array_keys($evidenceRefs),
            // Preserve the complete deterministic AL-231 report for AL-264's
            // append-only memory bridge; provider consumers may ignore this field.
            'matrix_report' => $matrix,
            'assumptions' => $assumptions,
            'limitations' => $limitations,
        ];
    }
}
