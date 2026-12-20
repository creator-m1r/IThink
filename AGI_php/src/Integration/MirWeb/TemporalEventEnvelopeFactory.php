<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use InvalidArgumentException;

/**
 * Builds immutable temporal event candidates from already parsed evidence.
 *
 * This class records explicitly supplied time axes only. It never infers dates,
 * orders events from timestamps, evaluates predicates, or reconstructs state.
 */
final class TemporalEventEnvelopeFactory
{
    private const FORMAT = 'ithink-temporal-event-candidate/1';

    /**
     * @param array<string,mixed> $operationCandidate
     * @param array<string,mixed> $temporal
     * @param list<array<string,mixed>> $evidence
     * @return array<string,mixed>
     */
    public function create(
        array $operationCandidate,
        array $temporal,
        array $evidence,
        string $reviewStatus = 'UNREVIEWED'
    ): array {
        if (($operationCandidate['execution_status'] ?? null) !== 'NOT_EXECUTABLE') {
            throw new InvalidArgumentException('TEMPORAL_SOURCE_MUST_BE_NON_EXECUTABLE.');
        }
        if (!isset($operationCandidate['candidate_id'], $operationCandidate['fingerprint'])) {
            throw new InvalidArgumentException('TEMPORAL_SOURCE_CANDIDATE_IDENTITY_MISSING.');
        }
        if (preg_match('/^[0-9a-f]{64}$/iD', (string) $operationCandidate['fingerprint']) !== 1) {
            throw new InvalidArgumentException('TEMPORAL_SOURCE_FINGERPRINT_INVALID.');
        }
        if (!in_array($reviewStatus, ['UNREVIEWED', 'REVIEW_REQUIRED'], true)) {
            throw new InvalidArgumentException('TEMPORAL_REVIEW_STATUS_INVALID.');
        }

        $axes = [
            'source_order' => $this->normalizeOrdinalAxis($temporal['source_order'] ?? null),
            'commit_time' => $this->normalizeTimeAxis($temporal['commit_time'] ?? null, 'commit_time'),
            'valid_time' => $this->normalizeTimeAxis($temporal['valid_time'] ?? null, 'valid_time'),
            'observed_time' => $this->normalizeTimeAxis($temporal['observed_time'] ?? null, 'observed_time'),
        ];

        if ($evidence === []) {
            throw new InvalidArgumentException('TEMPORAL_EVENT_REQUIRES_AT_LEAST_ONE_EVIDENCE_REFERENCE.');
        }
        $normalizedEvidence = [];
        $seenEvidence = [];
        foreach ($evidence as $item) {
            if (!is_array($item) || !isset($item['evidence_id']) || !is_string($item['evidence_id']) || trim($item['evidence_id']) === '') {
                throw new InvalidArgumentException('TEMPORAL_EVIDENCE_REFERENCE_INVALID.');
            }
            $id = $item['evidence_id'];
            if (isset($seenEvidence[$id])) {
                throw new InvalidArgumentException('TEMPORAL_EVIDENCE_REFERENCE_DUPLICATE: ' . $id);
            }
            $seenEvidence[$id] = true;
            $contentHash = $item['content_sha256'] ?? null;
            if ($contentHash !== null && (!is_string($contentHash) || preg_match('/^[0-9a-f]{64}$/iD', $contentHash) !== 1)) {
                throw new InvalidArgumentException('TEMPORAL_EVIDENCE_CONTENT_HASH_INVALID: ' . $id);
            }
            $classification = $item['evidence_classification'] ?? $item['evidence_kind'] ?? null;
            if ($classification !== null && !in_array($classification, ['DIRECT', 'INDIRECT', 'ASSUMPTION'], true)) {
                throw new InvalidArgumentException('TEMPORAL_EVIDENCE_CLASSIFICATION_INVALID: ' . $id);
            }
            $normalizedEvidence[] = [
                'evidence_id' => $id,
                'role' => (string) ($item['role'] ?? 'SUPPORTING'),
                'locator' => $item['locator'] ?? null,
                'content_sha256' => $contentHash === null ? null : strtolower($contentHash),
                'evidence_classification' => $classification,
            ];
        }

        $identity = [
            'source_candidate_fingerprint' => strtolower((string) $operationCandidate['fingerprint']),
            'temporal_axes' => $axes,
            'evidence' => $normalizedEvidence,
        ];
        $canonical = json_encode($identity, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $fingerprint = hash('sha256', $canonical);

        return [
            'format' => self::FORMAT,
            'event_id' => 'ithink-temporal-event-' . substr($fingerprint, 0, 40),
            'fingerprint' => $fingerprint,
            'event_kind' => 'SOURCE_OPERATION_OBSERVATION',
            'source_candidate_id' => (string) $operationCandidate['candidate_id'],
            'source_candidate_fingerprint' => strtolower((string) $operationCandidate['fingerprint']),
            'source_identity' => [
                'origin_repository' => $operationCandidate['origin_repository'] ?? null,
                'origin_commit' => $operationCandidate['origin_commit'] ?? null,
                'source_path' => $operationCandidate['source_path'] ?? null,
                'source_blob_sha' => $operationCandidate['source_blob_sha'] ?? null,
                'statement_ordinal' => $operationCandidate['statement_ordinal'] ?? null,
                'source_span' => $operationCandidate['source_span'] ?? null,
            ],
            'temporal_axes' => $axes,
            'ordering' => [
                'status' => 'NOT_DERIVED',
                'predecessor_event_ids' => [],
                'successor_event_ids' => [],
                'ordering_claims' => [],
            ],
            'state_transition' => [
                'before' => ['status' => 'UNKNOWN_NOT_RECONSTRUCTED', 'assertions' => null],
                'after' => ['status' => 'UNKNOWN_NOT_RECONSTRUCTED', 'assertions' => null],
                'transition_status' => 'NOT_RECONSTRUCTED',
            ],
            'evidence' => $normalizedEvidence,
            'review_status' => $reviewStatus,
            'admission_status' => 'TEMPORAL_EVENT_CANDIDATE',
            'execution_status' => 'NOT_EXECUTABLE',
            'replay_status' => 'PROHIBITED',
            'automatic_fact_promotion' => false,
        ];
    }

    private function normalizeOrdinalAxis(mixed $axis): array
    {
        if ($axis === null) {
            return ['status' => 'UNKNOWN', 'value' => null, 'basis' => null];
        }
        if (!is_array($axis) || !isset($axis['status'])) {
            throw new InvalidArgumentException('SOURCE_ORDER_AXIS_INVALID.');
        }
        if ($axis['status'] === 'UNKNOWN') {
            if (($axis['value'] ?? null) !== null) {
                throw new InvalidArgumentException('UNKNOWN_SOURCE_ORDER_MUST_HAVE_NULL_VALUE.');
            }
            return ['status' => 'UNKNOWN', 'value' => null, 'basis' => $axis['basis'] ?? null];
        }
        if ($axis['status'] !== 'KNOWN' || !isset($axis['value']) || !is_int($axis['value']) || $axis['value'] < 1) {
            throw new InvalidArgumentException('SOURCE_ORDER_VALUE_INVALID.');
        }
        return ['status' => 'KNOWN', 'value' => $axis['value'], 'basis' => $axis['basis'] ?? 'EXPLICIT_SOURCE_SEQUENCE'];
    }

    private function normalizeTimeAxis(mixed $axis, string $name): array
    {
        if ($axis === null) {
            return ['status' => 'UNKNOWN', 'value' => null, 'basis' => null];
        }
        if (!is_array($axis) || !isset($axis['status'])) {
            throw new InvalidArgumentException(strtoupper($name) . '_AXIS_INVALID.');
        }
        if ($axis['status'] === 'UNKNOWN') {
            if (($axis['value'] ?? null) !== null) {
                throw new InvalidArgumentException('UNKNOWN_' . strtoupper($name) . '_MUST_HAVE_NULL_VALUE.');
            }
            return ['status' => 'UNKNOWN', 'value' => null, 'basis' => $axis['basis'] ?? null];
        }
        if ($axis['status'] !== 'KNOWN' || !isset($axis['value']) || !is_string($axis['value']) || !isset($axis['basis']) || !is_string($axis['basis']) || trim($axis['basis']) === '') {
            throw new InvalidArgumentException(strtoupper($name) . '_VALUE_OR_BASIS_INVALID.');
        }
        if (preg_match('~^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}(?:\\.\\d+)?(?:Z|[+-]\\d{2}:\\d{2})$~D', $axis['value']) !== 1) {
            throw new InvalidArgumentException(strtoupper($name) . '_VALUE_MUST_BE_OFFSET_AWARE_ISO8601.');
        }
        try {
            $date = new \DateTimeImmutable($axis['value']);
        } catch (\Exception $error) {
            throw new InvalidArgumentException(strtoupper($name) . '_VALUE_INVALID.', 0, $error);
        }
        return [
            'status' => 'KNOWN',
            'value' => $date->format('Y-m-d\TH:i:sP'),
            'basis' => $axis['basis'],
        ];
    }
}
