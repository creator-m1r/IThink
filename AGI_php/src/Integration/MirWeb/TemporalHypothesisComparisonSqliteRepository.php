<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use DateTimeImmutable;
use InvalidArgumentException;
use PDO;
use PDOException;
use RuntimeException;

/**
 * Append-only SQLite persistence for temporal hypothesis comparisons.
 *
 * The schema is installed by an explicit migration, never by this class.
 * Comparison and hypothesis snapshots are immutable. Human evaluations are
 * appended as separate events and never rewrite the comparison record.
 */
final class TemporalHypothesisComparisonSqliteRepository
{
    private const COMPARISON_FORMAT = 'ithink-temporal-hypothesis-comparisons/1';
    private const DECISIONS = [
        'SUPPORTS',
        'CHALLENGES',
        'NEEDS_MORE_EVIDENCE',
        'DEFERRED',
        'WITHDRAWN',
    ];

    public function __construct(private readonly PDO $pdo)
    {
        if ($this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_REPOSITORY_REQUIRES_SQLITE.');
        }
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec('PRAGMA foreign_keys = ON');
    }

    /**
     * Persist a comparison and the exact two source hypothesis snapshots.
     *
     * @param array<string,mixed> $comparison Comparison record emitted by the comparison engine.
     * @param array<string,mixed> $leftHypothesis Exact source hypothesis snapshot.
     * @param array<string,mixed> $rightHypothesis Exact source hypothesis snapshot.
     * @return array{status:string,comparison_id:string,comparison_sha256:string}
     */
    public function recordComparison(
        array $comparison,
        array $leftHypothesis,
        array $rightHypothesis,
        string $recordedAt
    ): array {
        $this->validateTimestamp($recordedAt);
        foreach ([
            'comparison_id', 'left_hypothesis_id', 'right_hypothesis_id', 'status',
            'left_hypothesis_snapshot_sha256', 'right_hypothesis_snapshot_sha256',
        ] as $field) {
            if (!isset($comparison[$field]) || !is_string($comparison[$field]) || trim($comparison[$field]) === '') {
                throw new InvalidArgumentException('TEMPORAL_HISTORY_COMPARISON_FIELD_INVALID: ' . $field);
            }
        }
        if (($comparison['format'] ?? self::COMPARISON_FORMAT) !== self::COMPARISON_FORMAT) {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_COMPARISON_FORMAT_UNSUPPORTED.');
        }
        if (($leftHypothesis['hypothesis_id'] ?? null) !== $comparison['left_hypothesis_id']
            || ($rightHypothesis['hypothesis_id'] ?? null) !== $comparison['right_hypothesis_id']) {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_SNAPSHOT_ID_MISMATCH.');
        }
        if ($comparison['left_hypothesis_id'] === $comparison['right_hypothesis_id']) {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_SELF_COMPARISON_PROHIBITED.');
        }

        $comparisonJson = $this->canonicalJson($comparison);
        $comparisonHash = hash('sha256', $comparisonJson);
        $leftJson = $this->canonicalJson($leftHypothesis);
        $rightJson = $this->canonicalJson($rightHypothesis);
        $leftHash = hash('sha256', $leftJson);
        $rightHash = hash('sha256', $rightJson);
        if (!hash_equals($leftHash, $comparison['left_hypothesis_snapshot_sha256'])
            || !hash_equals($rightHash, $comparison['right_hypothesis_snapshot_sha256'])) {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_HYPOTHESIS_SNAPSHOT_FINGERPRINT_MISMATCH.');
        }

        return $this->transaction(function () use (
            $comparison, $comparisonJson, $comparisonHash, $recordedAt,
            $leftHypothesis, $rightHypothesis, $leftJson, $rightJson, $leftHash, $rightHash
        ): array {
            $insert = $this->pdo->prepare(
                'INSERT OR IGNORE INTO temporal_hypothesis_comparison
                (comparison_id, comparison_format, comparison_sha256, comparison_json, recorded_at)
                VALUES (:id, :format, :hash, :json, :recorded_at)'
            );
            $insert->execute([
                ':id' => $comparison['comparison_id'],
                ':format' => self::COMPARISON_FORMAT,
                ':hash' => $comparisonHash,
                ':json' => $comparisonJson,
                ':recorded_at' => $recordedAt,
            ]);

            $existing = $this->pdo->prepare(
                'SELECT comparison_sha256 FROM temporal_hypothesis_comparison WHERE comparison_id = :id'
            );
            $existing->execute([':id' => $comparison['comparison_id']]);
            $storedHash = $existing->fetchColumn();
            if (!is_string($storedHash) || !hash_equals($comparisonHash, $storedHash)) {
                throw new RuntimeException('TEMPORAL_HISTORY_COMPARISON_ID_COLLISION_OR_CONTENT_CHANGE.');
            }

            $snapshotInsert = $this->pdo->prepare(
                'INSERT OR IGNORE INTO temporal_hypothesis_comparison_snapshot
                (comparison_id, side, hypothesis_id, snapshot_sha256, snapshot_json)
                VALUES (:comparison_id, :side, :hypothesis_id, :hash, :json)'
            );
            foreach ([
                ['LEFT', $leftHypothesis, $leftJson, $leftHash],
                ['RIGHT', $rightHypothesis, $rightJson, $rightHash],
            ] as [$side, $hypothesis, $json, $hash]) {
                $snapshotInsert->execute([
                    ':comparison_id' => $comparison['comparison_id'],
                    ':side' => $side,
                    ':hypothesis_id' => $hypothesis['hypothesis_id'],
                    ':hash' => $hash,
                    ':json' => $json,
                ]);
                $verify = $this->pdo->prepare(
                    'SELECT hypothesis_id, snapshot_sha256 FROM temporal_hypothesis_comparison_snapshot
                     WHERE comparison_id = :comparison_id AND side = :side'
                );
                $verify->execute([
                    ':comparison_id' => $comparison['comparison_id'],
                    ':side' => $side,
                ]);
                $stored = $verify->fetch(PDO::FETCH_ASSOC);
                if (!is_array($stored)
                    || $stored['hypothesis_id'] !== $hypothesis['hypothesis_id']
                    || !hash_equals($hash, (string) $stored['snapshot_sha256'])) {
                    throw new RuntimeException('TEMPORAL_HISTORY_SNAPSHOT_ID_COLLISION_OR_CONTENT_CHANGE.');
                }
            }

            return [
                'status' => $insert->rowCount() === 1 ? 'RECORDED' : 'ALREADY_RECORDED_IDENTICALLY',
                'comparison_id' => $comparison['comparison_id'],
                'comparison_sha256' => $comparisonHash,
            ];
        });
    }

    /**
     * Append a human evaluation. evaluation_id is supplied by the caller so
     * retries are idempotent; no reviewer decision is inferred by this class.
     *
     * @param list<string> $evidenceRefs
     * @return array{status:string,evaluation_id:string,evaluation_sha256:string}
     */
    public function appendEvaluation(
        string $evaluationId,
        string $comparisonId,
        string $reviewerRef,
        string $decision,
        string $rationale,
        array $evidenceRefs,
        string $recordedAt,
        ?string $subjectHypothesisId = null
    ): array {
        foreach ([
            'evaluation_id' => $evaluationId,
            'comparison_id' => $comparisonId,
            'reviewer_ref' => $reviewerRef,
        ] as $field => $value) {
            if (trim($value) === '') {
                throw new InvalidArgumentException('TEMPORAL_HISTORY_EVALUATION_FIELD_REQUIRED: ' . $field);
            }
        }
        if (!in_array($decision, self::DECISIONS, true)) {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_EVALUATION_DECISION_INVALID.');
        }
        if (in_array($decision, ['SUPPORTS', 'CHALLENGES'], true)
            && ($subjectHypothesisId === null || trim($subjectHypothesisId) === '')) {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_EVALUATION_SUBJECT_REQUIRED.');
        }
        if ($subjectHypothesisId !== null && trim($subjectHypothesisId) === '') {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_EVALUATION_SUBJECT_INVALID.');
        }
        if (trim($rationale) === '') {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_EVALUATION_RATIONALE_REQUIRED.');
        }
        $this->validateTimestamp($recordedAt);
        foreach ($evidenceRefs as $reference) {
            if (!is_string($reference) || trim($reference) === '') {
                throw new InvalidArgumentException('TEMPORAL_HISTORY_EVALUATION_EVIDENCE_REFERENCE_INVALID.');
            }
        }
        $evidenceRefs = array_values(array_unique($evidenceRefs));
        sort($evidenceRefs, SORT_STRING);
        $payload = [
            'evaluation_id' => $evaluationId,
            'comparison_id' => $comparisonId,
            'reviewer_ref' => $reviewerRef,
            'decision' => $decision,
            'subject_hypothesis_id' => $subjectHypothesisId,
            'rationale' => $rationale,
            'evidence_refs' => $evidenceRefs,
            'recorded_at' => $recordedAt,
        ];
        $json = $this->canonicalJson($payload);
        $hash = hash('sha256', $json);

        return $this->transaction(function () use (
            $evaluationId, $comparisonId, $reviewerRef, $decision, $rationale,
            $evidenceRefs, $hash, $recordedAt, $subjectHypothesisId
        ): array {
            $insert = $this->pdo->prepare(
                'INSERT OR IGNORE INTO temporal_hypothesis_comparison_evaluation
                (evaluation_id, comparison_id, reviewer_ref, decision, subject_hypothesis_id, rationale,
                 evidence_refs_json, evaluation_sha256, recorded_at)
                VALUES (:id, :comparison_id, :reviewer, :decision, :subject_hypothesis_id, :rationale,
                        :evidence_refs, :hash, :recorded_at)'
            );
            $insert->execute([
                ':id' => $evaluationId,
                ':comparison_id' => $comparisonId,
                ':reviewer' => $reviewerRef,
                ':decision' => $decision,
                ':subject_hypothesis_id' => $subjectHypothesisId,
                ':rationale' => $rationale,
                ':evidence_refs' => $this->canonicalJson($evidenceRefs),
                ':hash' => $hash,
                ':recorded_at' => $recordedAt,
            ]);

            if ($subjectHypothesisId !== null) {
                $subject = $this->pdo->prepare(
                    'SELECT 1 FROM temporal_hypothesis_comparison_snapshot
                     WHERE comparison_id = :comparison_id AND hypothesis_id = :hypothesis_id'
                );
                $subject->execute([
                    ':comparison_id' => $comparisonId,
                    ':hypothesis_id' => $subjectHypothesisId,
                ]);
                if ($subject->fetchColumn() === false) {
                    throw new InvalidArgumentException('TEMPORAL_HISTORY_EVALUATION_SUBJECT_NOT_IN_COMPARISON.');
                }
            }

            $verify = $this->pdo->prepare(
                'SELECT evaluation_sha256 FROM temporal_hypothesis_comparison_evaluation
                 WHERE evaluation_id = :id'
            );
            $verify->execute([':id' => $evaluationId]);
            $storedHash = $verify->fetchColumn();
            if (!is_string($storedHash) || !hash_equals($hash, $storedHash)) {
                throw new RuntimeException('TEMPORAL_HISTORY_EVALUATION_ID_COLLISION_OR_CONTENT_CHANGE.');
            }

            return [
                'status' => $insert->rowCount() === 1 ? 'APPENDED' : 'ALREADY_APPENDED_IDENTICALLY',
                'evaluation_id' => $evaluationId,
                'evaluation_sha256' => $hash,
            ];
        });
    }

    /**
     * Read immutable comparison and snapshots. Evaluation history is queried separately.
     *
     * @return array<string,mixed>|null
     */
    public function findComparison(string $comparisonId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT comparison_id, comparison_format, comparison_sha256, comparison_json, recorded_at
             FROM temporal_hypothesis_comparison WHERE comparison_id = :id'
        );
        $statement->execute([':id' => $comparisonId]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) {
            return null;
        }
        $comparison = json_decode($row['comparison_json'], true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($comparison)
            || !hash_equals((string) $row['comparison_sha256'], hash('sha256', $this->canonicalJson($comparison)))) {
            throw new RuntimeException('TEMPORAL_HISTORY_COMPARISON_CONTENT_HASH_MISMATCH.');
        }

        $snapshots = $this->pdo->prepare(
            'SELECT side, hypothesis_id, snapshot_sha256, snapshot_json
             FROM temporal_hypothesis_comparison_snapshot
             WHERE comparison_id = :id ORDER BY side'
        );
        $snapshots->execute([':id' => $comparisonId]);
        $snapshotRows = $snapshots->fetchAll(PDO::FETCH_ASSOC);
        $snapshotResults = [];
        foreach ($snapshotRows as $snapshot) {
            $hypothesis = json_decode($snapshot['snapshot_json'], true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($hypothesis)
                || ($hypothesis['hypothesis_id'] ?? null) !== $snapshot['hypothesis_id']
                || !hash_equals((string) $snapshot['snapshot_sha256'], hash('sha256', $this->canonicalJson($hypothesis)))) {
                throw new RuntimeException('TEMPORAL_HISTORY_SNAPSHOT_CONTENT_HASH_MISMATCH.');
            }
            $snapshotResults[] = [
                'side' => $snapshot['side'],
                'hypothesis_id' => $snapshot['hypothesis_id'],
                'snapshot_sha256' => $snapshot['snapshot_sha256'],
                'hypothesis' => $hypothesis,
            ];
        }
        return [
            'comparison_id' => $row['comparison_id'],
            'comparison_format' => $row['comparison_format'],
            'comparison_sha256' => $row['comparison_sha256'],
            'comparison' => $comparison,
            'recorded_at' => $row['recorded_at'],
            'snapshots' => $snapshotResults,
        ];
    }

    /**
     * Return evaluation events in repository insertion order, not semantic time order.
     *
     * @return list<array<string,mixed>>
     */
    public function listEvaluations(string $comparisonId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT evaluation_id, comparison_id, reviewer_ref, decision, subject_hypothesis_id,
                    rationale, evidence_refs_json, evaluation_sha256, recorded_at
             FROM temporal_hypothesis_comparison_evaluation
             WHERE comparison_id = :id ORDER BY rowid ASC'
        );
        $statement->execute([':id' => $comparisonId]);
        $results = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $evidenceRefs = json_decode($row['evidence_refs_json'], true, 512, JSON_THROW_ON_ERROR);
            $payload = [
                'evaluation_id' => $row['evaluation_id'],
                'comparison_id' => $row['comparison_id'],
                'reviewer_ref' => $row['reviewer_ref'],
                'decision' => $row['decision'],
                'subject_hypothesis_id' => $row['subject_hypothesis_id'],
                'rationale' => $row['rationale'],
                'evidence_refs' => $evidenceRefs,
                'recorded_at' => $row['recorded_at'],
            ];
            if (!is_array($evidenceRefs)
                || !hash_equals((string) $row['evaluation_sha256'], hash('sha256', $this->canonicalJson($payload)))) {
                throw new RuntimeException('TEMPORAL_HISTORY_EVALUATION_CONTENT_HASH_MISMATCH.');
            }
            $results[] = [
                'evaluation_id' => $row['evaluation_id'],
                'reviewer_ref' => $row['reviewer_ref'],
                'decision' => $row['decision'],
                'subject_hypothesis_id' => $row['subject_hypothesis_id'],
                'rationale' => $row['rationale'],
                'evidence_refs' => $evidenceRefs,
                'evaluation_sha256' => $row['evaluation_sha256'],
                'recorded_at' => $row['recorded_at'],
            ];
        }
        return $results;
    }

    private function transaction(callable $operation): mixed
    {
        $ownsTransaction = !$this->pdo->inTransaction();
        $savepoint = 'temporal_history_repository_operation';
        if ($ownsTransaction) {
            $this->pdo->beginTransaction();
        } else {
            $this->pdo->exec('SAVEPOINT ' . $savepoint);
        }
        try {
            $result = $operation();
            if ($ownsTransaction) {
                $this->pdo->commit();
            } else {
                $this->pdo->exec('RELEASE SAVEPOINT ' . $savepoint);
            }
            return $result;
        } catch (\\Throwable $error) {
            if ($ownsTransaction && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            } elseif ($this->pdo->inTransaction()) {
                $this->pdo->exec('ROLLBACK TO SAVEPOINT ' . $savepoint);
                $this->pdo->exec('RELEASE SAVEPOINT ' . $savepoint);
            }
            throw $error;
        }
    }

    private function canonicalJson(mixed $value): string
    {
        $normalized = $this->normalizeForJson($value);
        return json_encode(
            $normalized,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION
        );
    }

    private function normalizeForJson(mixed $value): mixed
    {
        if (!is_array($value)) {
            if (is_object($value) || is_resource($value)) {
                throw new InvalidArgumentException('TEMPORAL_HISTORY_JSON_VALUE_MUST_BE_SCALAR_OR_ARRAY.');
            }
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(fn (mixed $item): mixed => $this->normalizeForJson($item), $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = $this->normalizeForJson($item);
        }
        return $value;
    }

    private function validateTimestamp(string $value): void
    {
        if (preg_match('~^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}(?:Z|[+-]\\d{2}:\\d{2})$~D', $value) !== 1) {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_TIMESTAMP_MUST_BE_OFFSET_AWARE_ISO8601.');
        }
        try {
            $date = new DateTimeImmutable($value);
        } catch (\\Exception $error) {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_TIMESTAMP_INVALID.', 0, $error);
        }
        $errors = DateTimeImmutable::getLastErrors();
        if ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
            throw new InvalidArgumentException('TEMPORAL_HISTORY_TIMESTAMP_INVALID_CALENDAR_VALUE.');
        }
    }
}
