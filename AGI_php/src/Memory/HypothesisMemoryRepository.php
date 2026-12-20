<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

/**
 * ALG-LOGIC-004 — append-only SQL memory for hypotheses, evidence and matrices.
 *
 * The current head is mutable for efficient lookup; every hypothesis version,
 * evidence record, evidence link, matrix snapshot, matrix cell and event is
 * immutable. This repository stores records; it does not validate their truth.
 */
final class HypothesisMemoryRepository
{
    private const HYPOTHESIS_STATUSES = [
        'CANDIDATE', 'ACTIVE', 'DISPUTED', 'FALSIFIED', 'SUPERSEDED', 'ARCHIVED',
    ];
    private const EVIDENCE_STATUSES = ['VERIFIED', 'UNVERIFIED', 'REJECTED', 'DISPUTED', 'UNKNOWN'];
    private const OBSERVATION_STATES = [
        'OBSERVED', 'NOT_OBSERVED_WITH_CAPABILITY', 'NOT_OBSERVED_WITHOUT_CAPABILITY',
        'NOT_COLLECTED', 'UNKNOWN',
    ];
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('HypothesisMemoryRepository requires SQLite PDO');
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $this->pdo = $pdo;
    }

    /** Register version 1. Required content remains data, not PHP constants. */
    public function registerHypothesis(array $content, string $actor, string $reason, string $status = 'CANDIDATE'): array
    {
        $id = $this->required($content['hypothesis_id'] ?? null, 'hypothesis_id');
        $this->validateHypothesis($content);
        $status = $this->enum($status, self::HYPOTHESIS_STATUSES, 'hypothesis status');
        $actor = $this->required($actor, 'actor');
        $reason = $this->required($reason, 'reason');
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $json = self::encode($content);
        $hash = hash('sha256', $json);

        $this->transaction(function () use ($id, $content, $status, $actor, $reason, $now, $json, $hash): void {
            $head = $this->pdo->prepare(
                'INSERT INTO memory_hypothesis_heads (hypothesis_id,current_version,lifecycle_status,created_at,updated_at,created_by)
                 VALUES (:id,1,:status,:created,:updated,:actor)'
            );
            $head->execute([':id' => $id, ':status' => $status, ':created' => $now, ':updated' => $now, ':actor' => $actor]);
            $this->insertVersion($id, 1, $content, $json, $hash, $status, $reason, $actor, $now);
            $this->event('HYPOTHESIS_REGISTERED', $id, 1, null, null, $actor, $reason, ['content_hash' => $hash], $now);
        });
        return $this->getHypothesis($id) ?? throw new RuntimeException('Registered hypothesis cannot be read back');
    }

    /**
     * Append a new version using optimistic concurrency. A stale writer is rejected.
     * Status changes are explicit and audited; no automatic truth promotion occurs.
     */
    public function reviseHypothesis(
        string $hypothesisId,
        int $expectedCurrentVersion,
        array $content,
        string $reason,
        string $actor,
        ?string $status = null
    ): array {
        $hypothesisId = $this->required($hypothesisId, 'hypothesisId');
        $this->validateHypothesis($content);
        if (($content['hypothesis_id'] ?? null) !== $hypothesisId) {
            throw new InvalidArgumentException('Revision hypothesis_id must match the stable hypothesis ID');
        }
        if ($expectedCurrentVersion < 1) {
            throw new InvalidArgumentException('expectedCurrentVersion must be positive');
        }
        $reason = $this->required($reason, 'reason');
        $actor = $this->required($actor, 'actor');
        $json = self::encode($content);
        $hash = hash('sha256', $json);
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $newVersion = $expectedCurrentVersion + 1;

        $this->transaction(function () use ($hypothesisId, $expectedCurrentVersion, $newVersion, $content, $reason, $actor, $status, $json, $hash, $now): void {
            $query = $this->pdo->prepare('SELECT current_version,lifecycle_status FROM memory_hypothesis_heads WHERE hypothesis_id=:id');
            $query->execute([':id' => $hypothesisId]);
            $head = $query->fetch();
            if (!$head) {
                throw new InvalidArgumentException('Unknown hypothesis: ' . $hypothesisId);
            }
            if ((int) $head['current_version'] !== $expectedCurrentVersion) {
                throw new RuntimeException('STALE_HYPOTHESIS_VERSION: expected ' . $expectedCurrentVersion . ', current ' . $head['current_version']);
            }
            $newStatus = $status === null
                ? (string) $head['lifecycle_status']
                : $this->enum($status, self::HYPOTHESIS_STATUSES, 'hypothesis status');
            $this->insertVersion($hypothesisId, $newVersion, $content, $json, $hash, $newStatus, $reason, $actor, $now);
            $update = $this->pdo->prepare(
                'UPDATE memory_hypothesis_heads SET current_version=:version,lifecycle_status=:status,updated_at=:updated
                 WHERE hypothesis_id=:id AND current_version=:expected'
            );
            $update->execute([
                ':version' => $newVersion, ':status' => $newStatus, ':updated' => $now,
                ':id' => $hypothesisId, ':expected' => $expectedCurrentVersion,
            ]);
            if ($update->rowCount() !== 1) {
                throw new RuntimeException('Concurrent hypothesis revision detected');
            }
            $this->event('HYPOTHESIS_REVISED', $hypothesisId, $newVersion, null, null, $actor, $reason, [
                'previous_version' => $expectedCurrentVersion, 'content_hash' => $hash,
            ], $now);
        });
        return $this->getHypothesis($hypothesisId) ?? throw new RuntimeException('Revised hypothesis cannot be read back');
    }

    /**
     * Restore an earlier snapshot by appending it as a new version.
     * History is never rewound or overwritten.
     */
    public function restoreHypothesisVersion(
        string $hypothesisId,
        int $sourceVersion,
        int $expectedCurrentVersion,
        string $reason,
        string $actor
    ): array {
        $historical = $this->getHypothesis($hypothesisId, $sourceVersion);
        if ($historical === null) {
            throw new InvalidArgumentException('Unknown historical hypothesis version: ' . $hypothesisId . '@' . $sourceVersion);
        }
        $content = $historical['content'];
        return $this->reviseHypothesis(
            $hypothesisId,
            $expectedCurrentVersion,
            $content,
            $reason . ' (restore from version ' . $sourceVersion . ')',
            $actor
        );
    }

    public function recordEvidence(array $evidence, string $actor): array
    {
        foreach (['evidence_id', 'description', 'review_status', 'observation_state'] as $field) {
            if (!array_key_exists($field, $evidence)) {
                throw new InvalidArgumentException('Missing evidence field: ' . $field);
            }
        }
        $id = $this->required($evidence['evidence_id'], 'evidence_id');
        $description = $this->required($evidence['description'], 'description');
        $review = $this->enum($evidence['review_status'], self::EVIDENCE_STATUSES, 'review_status');
        $observation = $this->enum($evidence['observation_state'], self::OBSERVATION_STATES, 'observation_state');
        $actor = $this->required($actor, 'actor');
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $json = self::encode($evidence);
        $hash = hash('sha256', $json);
        $this->transaction(function () use ($id, $description, $review, $observation, $evidence, $json, $hash, $now, $actor): void {
            $stmt = $this->pdo->prepare(
                'INSERT INTO memory_hypothesis_evidence
                 (evidence_id,description,review_status,observation_state,source_ref,source_independence_group,observed_at,content_json,content_hash,created_at,created_by)
                 VALUES (:id,:description,:review,:observation,:source,:group,:observed,:json,:hash,:created,:actor)'
            );
            $stmt->execute([
                ':id' => $id, ':description' => $description, ':review' => $review, ':observation' => $observation,
                ':source' => $evidence['source_ref'] ?? null, ':group' => $evidence['source_independence_group'] ?? null,
                ':observed' => $evidence['observed_at'] ?? null, ':json' => $json, ':hash' => $hash,
                ':created' => $now, ':actor' => $actor,
            ]);
            $this->event('HYPOTHESIS_EVIDENCE_RECORDED', null, null, $id, null, $actor, 'evidence_recorded', ['content_hash' => $hash], $now);
        });
        return $this->getEvidence($id) ?? throw new RuntimeException('Evidence cannot be read back');
    }

    public function linkEvidence(
        string $linkId,
        string $hypothesisId,
        int $hypothesisVersion,
        string $evidenceId,
        string $relation,
        string $diagnosticity,
        string $rationale,
        string $coderId,
        string $actor
    ): void {
        $linkId = $this->required($linkId, 'linkId');
        $hypothesisId = $this->required($hypothesisId, 'hypothesisId');
        $evidenceId = $this->required($evidenceId, 'evidenceId');
        $relation = $this->enum($relation, ['SUPPORTS','CONTRADICTS','NEUTRAL','UNKNOWN','NOT_APPLICABLE'], 'evidence relation');
        $diagnosticity = $this->enum($diagnosticity, ['HIGH','MEDIUM','LOW','UNKNOWN'], 'diagnosticity');
        $rationale = $this->required($rationale, 'rationale');
        $coderId = $this->required($coderId, 'coderId');
        $actor = $this->required($actor, 'actor');
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $this->transaction(function () use ($linkId, $hypothesisId, $hypothesisVersion, $evidenceId, $relation, $diagnosticity, $rationale, $coderId, $actor, $now): void {
            $stmt = $this->pdo->prepare(
                'INSERT INTO memory_hypothesis_evidence_links
                 (link_id,hypothesis_id,hypothesis_version,evidence_id,relation,diagnosticity,rationale,coder_id,created_at)
                 VALUES (:link,:hypothesis,:version,:evidence,:relation,:diagnosticity,:rationale,:coder,:created)'
            );
            $stmt->execute([
                ':link' => $linkId, ':hypothesis' => $hypothesisId, ':version' => $hypothesisVersion,
                ':evidence' => $evidenceId, ':relation' => $relation, ':diagnosticity' => $diagnosticity,
                ':rationale' => $rationale, ':coder' => $coderId, ':created' => $now,
            ]);
            $this->event('HYPOTHESIS_EVIDENCE_LINKED', $hypothesisId, $hypothesisVersion, $evidenceId, null, $actor, 'evidence_linked', [
                'link_id' => $linkId, 'relation' => $relation, 'diagnosticity' => $diagnosticity,
            ], $now);
        });
    }

    /** Persist the complete analyzer output and one row per matrix cell atomically. */
    public function storeMatrixSnapshot(string $matrixId, array $report, string $actor): array
    {
        $matrixId = $this->required($matrixId, 'matrixId');
        $actor = $this->required($actor, 'actor');
        if (($report['analysis_contract'] ?? null) !== 'AL-AR04-231' || !is_string($report['matrix_version'] ?? null)) {
            throw new InvalidArgumentException('Unsupported or incomplete hypothesis matrix report');
        }
        if (!is_array($report['hypotheses'] ?? null) || !is_array($report['evidence'] ?? null) || !is_array($report['matrix'] ?? null)) {
            throw new InvalidArgumentException('Matrix report must contain hypotheses, evidence and matrix arrays');
        }
        $matrixVersion = $report['matrix_version'];
        $json = self::encode($report);
        $hash = hash('sha256', $json);
        $now = gmdate('Y-m-d\TH:i:s\Z');

        $this->transaction(function () use ($matrixId, $matrixVersion, $report, $actor, $json, $hash, $now): void {
            $insert = $this->pdo->prepare(
                'INSERT INTO memory_hypothesis_matrix_snapshots
                 (matrix_id,matrix_version,analysis_contract,content_json,content_hash,created_at,created_by)
                 VALUES (:id,:version,:contract,:json,:hash,:created,:actor)'
            );
            $insert->execute([
                ':id' => $matrixId, ':version' => $matrixVersion, ':contract' => $report['analysis_contract'],
                ':json' => $json, ':hash' => $hash, ':created' => $now, ':actor' => $actor,
            ]);
            $hypothesisVersions = [];
            foreach ($report['hypotheses'] as $hypothesis) {
                $id = $this->required($hypothesis['id'] ?? null, 'matrix hypothesis id');
                $version = $this->positiveInt($hypothesis['version'] ?? null, 'matrix hypothesis version');
                $this->assertHypothesisVersionExists($id, $version);
                $hypothesisVersions[$id] = $version;
            }
            $insertCell = $this->pdo->prepare(
                'INSERT INTO memory_hypothesis_matrix_cells
                 (cell_id,matrix_id,matrix_version,hypothesis_id,hypothesis_version,evidence_id,cell_status,assignments_json,created_at)
                 VALUES (:cell,:matrix,:matrix_version,:hypothesis,:hypothesis_version,:evidence,:status,:assignments,:created)'
            );
            foreach ($report['matrix'] as $rowIndex => $row) {
                $evidenceId = $this->required($row['evidence']['id'] ?? null, 'matrix evidence id');
                $this->assertEvidenceExists($evidenceId);
                foreach (($row['cells'] ?? []) as $cellIndex => $cell) {
                    $hypothesisId = $this->required($cell['hypothesis_id'] ?? null, 'matrix cell hypothesis id');
                    if (!isset($hypothesisVersions[$hypothesisId])) {
                        throw new InvalidArgumentException('Matrix cell references hypothesis absent from report: ' . $hypothesisId);
                    }
                    $cellId = hash('sha256', $matrixId . '|' . $matrixVersion . '|' . $evidenceId . '|' . $hypothesisId . '|' . $rowIndex . '|' . $cellIndex);
                    $insertCell->execute([
                        ':cell' => $cellId, ':matrix' => $matrixId, ':matrix_version' => $matrixVersion,
                        ':hypothesis' => $hypothesisId, ':hypothesis_version' => $hypothesisVersions[$hypothesisId],
                        ':evidence' => $evidenceId, ':status' => $this->required($cell['status'] ?? null, 'matrix cell status'),
                        ':assignments' => self::encode($cell['assignments'] ?? []), ':created' => $now,
                    ]);
                }
            }
            $this->event('HYPOTHESIS_MATRIX_SNAPSHOT_STORED', null, null, null, $matrixId, $actor, 'matrix_snapshot_stored', [
                'matrix_version' => $matrixVersion, 'content_hash' => $hash,
            ], $now, $matrixVersion);
        });
        return $this->getMatrixSnapshot($matrixId, $matrixVersion) ?? throw new RuntimeException('Matrix snapshot cannot be read back');
    }

    public function getHypothesis(string $hypothesisId, ?int $version = null): ?array
    {
        $head = $this->pdo->prepare('SELECT * FROM memory_hypothesis_heads WHERE hypothesis_id=:id');
        $head->execute([':id' => $hypothesisId]);
        $headRow = $head->fetch();
        if (!$headRow) {
            return null;
        }
        $version ??= (int) $headRow['current_version'];
        $stmt = $this->pdo->prepare('SELECT * FROM memory_hypothesis_versions WHERE hypothesis_id=:id AND version_no=:version');
        $stmt->execute([':id' => $hypothesisId, ':version' => $version]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['content'] = json_decode($row['content_json'], true, 512, JSON_THROW_ON_ERROR);
        unset($row['content_json']);
        $row['is_current'] = (int) $headRow['current_version'] === $version;
        $row['current_version'] = (int) $headRow['current_version'];
        $row['current_lifecycle_status'] = $headRow['lifecycle_status'];
        return $row;
    }

    public function getHypothesisHistory(string $hypothesisId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM memory_hypothesis_versions WHERE hypothesis_id=:id ORDER BY version_no');
        $stmt->execute([':id' => $hypothesisId]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['content'] = json_decode($row['content_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($row['content_json']);
        }
        unset($row);
        return $rows;
    }

    public function listHypotheses(?string $status = null, int $limit = 500): array
    {
        $limit = max(1, min(5000, $limit));
        $sql = 'SELECT h.hypothesis_id,h.current_version,h.lifecycle_status,h.created_at,h.updated_at,h.created_by,
                       v.statement,v.content_hash
                FROM memory_hypothesis_heads h
                JOIN memory_hypothesis_versions v ON v.hypothesis_id=h.hypothesis_id AND v.version_no=h.current_version';
        $params = [];
        if ($status !== null) {
            $sql .= ' WHERE h.lifecycle_status=:status';
            $params[':status'] = $this->enum($status, self::HYPOTHESIS_STATUSES, 'hypothesis status');
        }
        $sql .= ' ORDER BY h.updated_at DESC,h.hypothesis_id LIMIT ' . $limit;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getEvidence(string $evidenceId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM memory_hypothesis_evidence WHERE evidence_id=:id');
        $stmt->execute([':id' => $evidenceId]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['content'] = json_decode($row['content_json'], true, 512, JSON_THROW_ON_ERROR);
        unset($row['content_json']);
        return $row;
    }

    public function getEvidenceLinks(string $hypothesisId, ?int $version = null): array
    {
        $sql = 'SELECT l.*,e.description,e.review_status,e.observation_state,e.source_ref,e.source_independence_group
                FROM memory_hypothesis_evidence_links l
                JOIN memory_hypothesis_evidence e ON e.evidence_id=l.evidence_id
                WHERE l.hypothesis_id=:id';
        $params = [':id' => $hypothesisId];
        if ($version !== null) {
            $sql .= ' AND l.hypothesis_version=:version';
            $params[':version'] = $version;
        }
        $sql .= ' ORDER BY l.hypothesis_version,l.created_at,l.link_id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getMatrixSnapshot(string $matrixId, string $matrixVersion): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM memory_hypothesis_matrix_snapshots WHERE matrix_id=:id AND matrix_version=:version');
        $stmt->execute([':id' => $matrixId, ':version' => $matrixVersion]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['report'] = json_decode($row['content_json'], true, 512, JSON_THROW_ON_ERROR);
        unset($row['content_json']);
        $cells = $this->pdo->prepare(
            'SELECT * FROM memory_hypothesis_matrix_cells WHERE matrix_id=:id AND matrix_version=:version ORDER BY evidence_id,hypothesis_id'
        );
        $cells->execute([':id' => $matrixId, ':version' => $matrixVersion]);
        $row['cells'] = $cells->fetchAll();
        foreach ($row['cells'] as &$cell) {
            $cell['assignments'] = json_decode($cell['assignments_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($cell['assignments_json']);
        }
        unset($cell);
        return $row;
    }

    private function insertVersion(string $id, int $version, array $content, string $json, string $hash, string $status, string $reason, string $actor, string $now): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_hypothesis_versions
             (hypothesis_id,version_no,statement,formalization_json,scope_json,assumptions_json,predictions_json,falsifiers_json,content_json,content_hash,lifecycle_status,change_reason,created_at,created_by)
             VALUES (:id,:version,:statement,:formalization,:scope,:assumptions,:predictions,:falsifiers,:content,:hash,:status,:reason,:created,:actor)'
        );
        $stmt->execute([
            ':id' => $id, ':version' => $version, ':statement' => $content['statement'],
            ':formalization' => self::encode($content['formalization'] ?? []),
            ':scope' => self::encode($content['scope'] ?? []),
            ':assumptions' => self::encode($content['assumptions'] ?? []),
            ':predictions' => self::encode($content['predictions'] ?? []),
            ':falsifiers' => self::encode($content['falsifiers'] ?? []),
            ':content' => $json, ':hash' => $hash, ':status' => $status,
            ':reason' => $reason, ':created' => $now, ':actor' => $actor,
        ]);
    }

    private function validateHypothesis(array $content): void
    {
        $this->required($content['hypothesis_id'] ?? null, 'hypothesis_id');
        $this->required($content['statement'] ?? null, 'statement');
        foreach (['scope', 'assumptions', 'predictions', 'falsifiers'] as $field) {
            if (isset($content[$field]) && !is_array($content[$field])) {
                throw new InvalidArgumentException('Hypothesis field must be an array: ' . $field);
            }
        }
    }

    private function assertHypothesisVersionExists(string $id, int $version): void
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM memory_hypothesis_versions WHERE hypothesis_id=:id AND version_no=:version');
        $stmt->execute([':id' => $id, ':version' => $version]);
        if ($stmt->fetchColumn() === false) {
            throw new InvalidArgumentException('Matrix references unknown hypothesis version: ' . $id . '@' . $version);
        }
    }

    private function assertEvidenceExists(string $id): void
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM memory_hypothesis_evidence WHERE evidence_id=:id');
        $stmt->execute([':id' => $id]);
        if ($stmt->fetchColumn() === false) {
            throw new InvalidArgumentException('Matrix references unknown evidence: ' . $id);
        }
    }

    private function event(string $type, ?string $hypothesisId, ?int $hypothesisVersion, ?string $evidenceId, ?string $matrixId, string $actor, string $reason, array $payload, string $now, ?string $matrixVersion = null): void
    {
        $json = self::encode($payload);
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_hypothesis_events
             (event_id,event_type,hypothesis_id,hypothesis_version,evidence_id,matrix_id,matrix_version,actor_id,reason,payload_json,payload_hash,created_at)
             VALUES (:id,:type,:hypothesis,:version,:evidence,:matrix,:matrix_version,:actor,:reason,:payload,:hash,:created)'
        );
        $stmt->execute([
            ':id' => bin2hex(random_bytes(16)), ':type' => $type, ':hypothesis' => $hypothesisId,
            ':version' => $hypothesisVersion, ':evidence' => $evidenceId, ':matrix' => $matrixId,
            ':matrix_version' => $matrixVersion, ':actor' => $actor, ':reason' => $reason,
            ':payload' => $json, ':hash' => hash('sha256', $json), ':created' => $now,
        ]);
    }

    private function transaction(callable $operation): void
    {
        if ($this->pdo->inTransaction()) {
            throw new RuntimeException('Nested transactions are not supported');
        }
        $this->pdo->beginTransaction();
        try {
            $operation();
            $this->pdo->commit();
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }

    private function required(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be non-empty text');
        }
        return $value;
    }

    private function enum(mixed $value, array $allowed, string $field): string
    {
        $value = $this->required($value, $field);
        if (!in_array($value, $allowed, true)) {
            throw new InvalidArgumentException('Unsupported ' . $field . ': ' . $value);
        }
        return $value;
    }

    private function positiveInt(mixed $value, string $field): int
    {
        if (is_string($value) && preg_match('/^[1-9][0-9]*$/D', $value) === 1) {
            $value = (int) $value;
        }
        if (!is_int($value) || $value < 1) {
            throw new InvalidArgumentException($field . ' must be a positive integer');
        }
        return $value;
    }

    public static function encode(array $value): string
    {
        return json_encode(self::normalize($value), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    }

    private static function normalize(mixed $value): mixed
    {
        if (!is_array($value)) {
            if (is_object($value) || is_resource($value)) {
                throw new InvalidArgumentException('Memory payload supports arrays and scalar values only');
            }
            return $value;
        }
        if (array_is_list($value)) {
            return array_map([self::class, 'normalize'], $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $child) {
            $value[$key] = self::normalize($child);
        }
        return $value;
    }
}
