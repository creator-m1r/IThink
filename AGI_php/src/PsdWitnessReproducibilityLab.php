<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.25 — deterministic replay and reproducibility assessment.
 *
 * Re-executes the explicit AL-186.23 candidate, invokes AL-186.24 verification,
 * and compares the replayed witness with the archived witness without mutating
 * either input. It distinguishes exact fingerprint identity from numerical
 * equivalence and never promotes hypothetical values to measurements.
 */
final class PsdWitnessReproducibilityLab
{
    public const VERSION = 'AL-186.25-PHP-0.1.0';

    public function __construct(
        private readonly ?SparsePsdCompletionWitnessGenerator $generator = null,
        private readonly ?IndependentPsdWitnessVerifier $verifier = null
    ) {}

    public function reproduce(array $graph, array $candidate, array $archivedWitness, array $options = []): array
    {
        $generator = $this->generator ?? new SparsePsdCompletionWitnessGenerator();
        $verifier = $this->verifier ?? new IndependentPsdWitnessVerifier();
        $tolerance = $options['comparison_tolerance'] ?? ($candidate['numeric_tolerance'] ?? 1.0e-10);
        $maxNodes = $options['max_nodes'] ?? 64;
        $maxCells = $options['max_matrix_cells'] ?? 4096;
        $issues = [];

        if (!$this->finite($tolerance) || $tolerance < 0.0) {
            $issues[] = $this->issue('COMPARISON_TOLERANCE_INVALID', 'options.comparison_tolerance');
        }
        if (!is_int($maxNodes) || $maxNodes < 1) $issues[] = $this->issue('MAX_NODES_INVALID', 'options.max_nodes');
        if (!is_int($maxCells) || $maxCells < 1) $issues[] = $this->issue('MAX_MATRIX_CELLS_INVALID', 'options.max_matrix_cells');
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $nodeCount = is_array($graph['nodes'] ?? null) ? count($graph['nodes']) : 0;
        if ($nodeCount > $maxNodes || $nodeCount * $nodeCount > $maxCells) {
            return $this->report('LIMIT_EXCEEDED', [], [
                'node_count' => $nodeCount,
                'matrix_cells' => $nodeCount * $nodeCount,
                'maximum_nodes' => $maxNodes,
                'maximum_matrix_cells' => $maxCells,
            ]);
        }

        $graphFingerprint = $this->fingerprint($graph);
        $candidateFingerprint = $this->fingerprint($candidate);
        if ($graphFingerprint === null || $candidateFingerprint === null) {
            return $this->report('INVALID_INPUT', [
                $this->issue('INPUT_CANONICALIZATION_FAILED', 'graph_or_candidate')
            ], null);
        }

        $replay = $generator->generate($graph, $candidate);
        $replayStatus = $replay['status'] ?? 'MALFORMED_GENERATOR_REPORT';
        if ($replayStatus !== 'WITNESS_ACCEPTED' || !is_array($replay['result'] ?? null)) {
            return $this->report('REPLAY_FAILED', [], [
                'replay_status' => $replayStatus,
                'replay_issues' => $replay['issues'] ?? [],
                'graph_fingerprint' => $graphFingerprint,
                'candidate_fingerprint' => $candidateFingerprint,
                'archived_witness_checked' => false,
            ]);
        }

        $replayedWitness = $replay['result'];
        $replayVerification = $verifier->verify($replayedWitness, $graph, [
            'numeric_tolerance' => $replayedWitness['numeric_tolerance'] ?? 1.0e-10,
            'max_nodes' => $maxNodes,
            'max_matrix_cells' => $maxCells,
        ]);
        $archivedVerification = $verifier->verify($archivedWitness, $graph, [
            'numeric_tolerance' => $archivedWitness['numeric_tolerance'] ?? 1.0e-10,
            'max_nodes' => $maxNodes,
            'max_matrix_cells' => $maxCells,
        ]);

        if (($replayVerification['status'] ?? null) !== 'VERIFIED') {
            return $this->report('REPLAY_VERIFICATION_FAILED', [], [
                'replay_verification' => $replayVerification,
                'archived_verification' => $archivedVerification,
                'graph_fingerprint' => $graphFingerprint,
                'candidate_fingerprint' => $candidateFingerprint,
            ]);
        }
        if (($archivedVerification['status'] ?? null) !== 'VERIFIED') {
            return $this->report('ARCHIVED_WITNESS_INVALID', [], [
                'replay_verification' => $replayVerification,
                'archived_verification' => $archivedVerification,
                'graph_fingerprint' => $graphFingerprint,
                'candidate_fingerprint' => $candidateFingerprint,
            ]);
        }

        $replayedHash = $replayedWitness['witness_sha256'] ?? null;
        $archivedHash = $archivedWitness['witness_sha256'] ?? null;
        $fingerprintExact = is_string($replayedHash) && is_string($archivedHash)
            && hash_equals($replayedHash, $archivedHash);
        $matrixComparison = $this->compareMatrices(
            $replayedWitness['matrix'] ?? null,
            $archivedWitness['matrix'] ?? null,
            (float)$tolerance
        );
        $sameNodeOrder = ($replayedWitness['node_order'] ?? null) === ($archivedWitness['node_order'] ?? null);
        $sameCandidateId = ($replayedWitness['candidate_id'] ?? null) === ($archivedWitness['candidate_id'] ?? null);
        $sameGraphId = ($replayedWitness['graph_id'] ?? null) === ($archivedWitness['graph_id'] ?? null);
        $numericallyEquivalent = $matrixComparison['accepted'] && $sameNodeOrder && $sameGraphId && $sameCandidateId;

        if (!$sameGraphId || !$sameCandidateId || !$sameNodeOrder) {
            $status = 'REPLAY_IDENTITY_MISMATCH';
        } elseif ($fingerprintExact && $numericallyEquivalent) {
            $status = 'REPRODUCED_EXACTLY';
        } elseif ($numericallyEquivalent) {
            $status = 'REPRODUCED_NUMERICALLY';
        } else {
            $status = 'REPRODUCTION_DIVERGENCE';
        }

        return $this->report($status, [], [
            'graph_id' => $graph['graph_id'] ?? null,
            'candidate_id' => $candidate['candidate_id'] ?? null,
            'graph_fingerprint' => $graphFingerprint,
            'candidate_fingerprint' => $candidateFingerprint,
            'replayed_witness_fingerprint' => $replayedHash,
            'archived_witness_fingerprint' => $archivedHash,
            'fingerprint_exact_match' => $fingerprintExact,
            'matrix_comparison' => $matrixComparison,
            'same_node_order' => $sameNodeOrder,
            'same_graph_id' => $sameGraphId,
            'same_candidate_id' => $sameCandidateId,
            'numerically_equivalent' => $numericallyEquivalent,
            'replay_verification' => $replayVerification,
            'archived_verification' => $archivedVerification,
            'comparison_tolerance' => (float)$tolerance,
            'hypothetical_values_remain_hypothetical' => true,
            'measurement_truth_proven' => false,
            'digital_signature_verified' => false,
            'engine_version' => self::VERSION,
        ]);
    }

    private function compareMatrices(mixed $left, mixed $right, float $tolerance): array
    {
        if (!is_array($left) || !array_is_list($left) || !is_array($right) || !array_is_list($right)) {
            return ['accepted' => false, 'reason' => 'MATRIX_NOT_LIST'];
        }
        if (count($left) !== count($right)) return ['accepted' => false, 'reason' => 'ROW_COUNT_MISMATCH'];
        $maxAbs = 0.0;
        $maxRelative = 0.0;
        $sumSquares = 0.0;
        $count = 0;
        $mismatches = [];
        foreach ($left as $i => $row) {
            if (!is_array($row) || !array_is_list($row) || !is_array($right[$i] ?? null)
                || !array_is_list($right[$i]) || count($row) !== count($right[$i])) {
                return ['accepted' => false, 'reason' => 'ROW_DIMENSION_MISMATCH', 'row' => $i];
            }
            foreach ($row as $j => $a) {
                $b = $right[$i][$j];
                if (!$this->finite($a) || !$this->finite($b)) {
                    return ['accepted' => false, 'reason' => 'NON_FINITE_MATRIX_VALUE', 'row' => $i, 'column' => $j];
                }
                $difference = abs((float)$a - (float)$b);
                $scale = max(1.0, abs((float)$a), abs((float)$b));
                $relative = $difference / $scale;
                $maxAbs = max($maxAbs, $difference);
                $maxRelative = max($maxRelative, $relative);
                $sumSquares += $difference * $difference;
                $count++;
                if ($relative > $tolerance) {
                    $mismatches[] = [
                        'row' => $i, 'column' => $j,
                        'replayed_value' => (float)$a,
                        'archived_value' => (float)$b,
                        'absolute_difference' => $difference,
                        'scaled_difference' => $relative,
                    ];
                }
            }
        }
        return [
            'accepted' => $mismatches === [],
            'entry_count' => $count,
            'mismatch_count' => count($mismatches),
            'maximum_absolute_difference' => $maxAbs,
            'maximum_scaled_difference' => $maxRelative,
            'root_mean_square_difference' => $count > 0 ? sqrt($sumSquares / $count) : 0.0,
            'mismatches' => $mismatches,
        ];
    }

    private function fingerprint(array $value): ?string
    {
        $canonical = $this->canonicalize($value);
        try {
            $json = json_encode($canonical, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }
        return hash('sha256', $json);
    }

    private function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (array_is_list($value)) return array_map(fn($item) => $this->canonicalize($item), $value);
        $keys = array_keys($value);
        usort($keys, fn($a, $b) => strcmp((string)$a, (string)$b));
        $result = [];
        foreach ($keys as $key) $result[$key] = $this->canonicalize($value[$key]);
        return $result;
    }

    private function finite(mixed $value): bool
    {
        return (is_int($value) || is_float($value)) && is_finite((float)$value);
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    private function report(string $status, array $issues, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.psd-witness-reproducibility-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $result,
            'claims' => [
                'replay_performed' => in_array($status, [
                    'REPLAY_FAILED', 'REPLAY_VERIFICATION_FAILED', 'ARCHIVED_WITNESS_INVALID',
                    'REPRODUCED_EXACTLY', 'REPRODUCED_NUMERICALLY',
                    'REPRODUCTION_DIVERGENCE', 'REPLAY_IDENTITY_MISMATCH'
                ], true),
                'measurement_truth_proven' => false,
                'digital_signature_verified' => false,
                'hypothetical_values_promoted' => false,
            ],
        ];
    }
}
