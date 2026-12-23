<?php
declare(strict_types=1);

namespace IThink\\AgiPhp;

/**
 * AL-186.26 — immutable, append-only research experiment archive.
 *
 * The archive stores canonical artifact payloads and an append-only event
 * chain. Every event commits to the previous event hash. Returned arrays are
 * values; this class does not persist data or claim tamper-proof storage.
 */
final class ImmutableResearchExperimentArchive
{
    public const VERSION = 'AL-186.26-PHP-0.1.0';
    private const SCHEMA_ID = 'ithink.immutable-research-experiment-archive';

    public function create(array $experiment, array $artifacts, array $environment = []): array
    {
        $issues = [];
        $experimentId = $experiment['experiment_id'] ?? null;
        $title = $experiment['title'] ?? null;
        $kind = $experiment['kind'] ?? null;
        if (!is_string($experimentId) || trim($experimentId) === '') $issues[] = $this->issue('EXPERIMENT_ID_INVALID', 'experiment.experiment_id');
        if (!is_string($title) || trim($title) === '') $issues[] = $this->issue('TITLE_INVALID', 'experiment.title');
        if (!is_string($kind) || trim($kind) === '') $issues[] = $this->issue('KIND_INVALID', 'experiment.kind');
        if (!array_is_list($artifacts)) $issues[] = $this->issue('ARTIFACTS_NOT_LIST', 'artifacts');
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $normalized = [];
        $ids = [];
        foreach ($artifacts as $index => $artifact) {
            $path = 'artifacts.' . $index;
            if (!is_array($artifact)) { $issues[] = $this->issue('ARTIFACT_INVALID', $path); continue; }
            $id = $artifact['artifact_id'] ?? null;
            $role = $artifact['role'] ?? null;
            $mediaType = $artifact['media_type'] ?? 'application/octet-stream';
            $payload = $artifact['payload'] ?? null;
            if (!is_string($id) || trim($id) === '') { $issues[] = $this->issue('ARTIFACT_ID_INVALID', $path . '.artifact_id'); continue; }
            if (isset($ids[$id])) { $issues[] = $this->issue('ARTIFACT_ID_DUPLICATE', $path . '.artifact_id'); continue; }
            $ids[$id] = true;
            if (!is_string($role) || trim($role) === '') $issues[] = $this->issue('ARTIFACT_ROLE_INVALID', $path . '.role');
            if (!is_string($mediaType) || trim($mediaType) === '') $issues[] = $this->issue('MEDIA_TYPE_INVALID', $path . '.media_type');
            if (!is_string($payload)) { $issues[] = $this->issue('PAYLOAD_NOT_STRING', $path . '.payload'); continue; }
            $normalized[] = [
                'artifact_id' => $id,
                'role' => $role,
                'media_type' => $mediaType,
                'payload' => $payload,
                'byte_length' => strlen($payload),
                'sha256' => hash('sha256', $payload),
            ];
        }
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $created = [
            'experiment_id' => $experimentId,
            'title' => $title,
            'kind' => $kind,
            'description' => $experiment['description'] ?? null,
            'created_at' => $experiment['created_at'] ?? null,
            'source_refs' => $experiment['source_refs'] ?? [],
            'algorithm_refs' => $experiment['algorithm_refs'] ?? [],
            'knowledge_refs' => $experiment['knowledge_refs'] ?? [],
        ];
        try {
            $this->encode([$created, $normalized, $environment]);
        } catch (\\JsonException) {
            return $this->report('INVALID_INPUT', [$this->issue('ARCHIVE_INPUT_NOT_JSON_SERIALIZABLE', 'experiment_artifacts_environment')], null);
        }
        $genesis = [
            'event_id' => 'GENESIS',
            'sequence' => 0,
            'event_type' => 'ARCHIVE_CREATED',
            'previous_event_sha256' => null,
            'payload' => [
                'experiment' => $created,
                'artifact_count' => count($normalized),
                'environment' => $environment,
                'archive_engine_version' => self::VERSION,
            ],
        ];
        $genesis['event_sha256'] = $this->eventHash($genesis);
        $archive = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => '1.0.0',
            'archive_id' => 'ira-' . substr(hash('sha256', $experimentId . $genesis['event_sha256']), 0, 24),
            'experiment' => $created,
            'artifacts' => $normalized,
            'events' => [$genesis],
            'archive_head_sha256' => $genesis['event_sha256'],
            'archive_engine_version' => self::VERSION,
            'immutability_model' => 'APPEND_ONLY_HASH_CHAIN; STORAGE_ENFORCEMENT_EXTERNAL',
        ];
        $archive['archive_sha256'] = $this->archiveHash($archive);
        return $this->report('ARCHIVE_CREATED', [], $archive);
    }

    public function appendEvent(array $archive, string $eventType, array $payload, string $eventId): array
    {
        $verified = $this->verify($archive);
        if (($verified['status'] ?? null) !== 'ARCHIVE_VALID') {
            return $this->report('ARCHIVE_INVALID', $verified['issues'] ?? [], ['verification' => $verified]);
        }
        try {
            $this->encode($payload);
        } catch (\\JsonException) {
            return $this->report('INVALID_INPUT', [$this->issue('EVENT_PAYLOAD_NOT_JSON_SERIALIZABLE', 'payload')], null);
        }
        if (trim($eventType) === '' || trim($eventId) === '') {
            return $this->report('INVALID_INPUT', [$this->issue('EVENT_ID_OR_TYPE_INVALID', 'event')], null);
        }
        foreach ($archive['events'] as $event) {
            if (($event['event_id'] ?? null) === $eventId) {
                return $this->report('INVALID_INPUT', [$this->issue('EVENT_ID_DUPLICATE', 'event_id')], null);
            }
        }
        $sequence = count($archive['events']);
        $event = [
            'event_id' => $eventId,
            'sequence' => $sequence,
            'event_type' => $eventType,
            'previous_event_sha256' => $archive['archive_head_sha256'],
            'payload' => $payload,
        ];
        $event['event_sha256'] = $this->eventHash($event);
        $next = $archive;
        $next['events'][] = $event;
        $next['archive_head_sha256'] = $event['event_sha256'];
        $next['archive_sha256'] = $this->archiveHash($next);
        return $this->report('EVENT_APPENDED', [], $next);
    }

    public function verify(array $archive): array
    {
        $issues = [];
        if (($archive['schema_id'] ?? null) !== self::SCHEMA_ID) $issues[] = $this->issue('SCHEMA_ID_INVALID', 'schema_id');
        if (!is_array($archive['experiment'] ?? null)) $issues[] = $this->issue('EXPERIMENT_INVALID', 'experiment');
        if (!is_array($archive['artifacts'] ?? null) || !array_is_list($archive['artifacts'])) $issues[] = $this->issue('ARTIFACTS_INVALID', 'artifacts');
        if (!is_array($archive['events'] ?? null) || !array_is_list($archive['events']) || $archive['events'] === []) $issues[] = $this->issue('EVENTS_INVALID', 'events');
        if ($issues !== []) return $this->report('ARCHIVE_INVALID', $issues, null);

        $artifactIds = [];
        foreach ($archive['artifacts'] as $index => $artifact) {
            $path = 'artifacts.' . $index;
            if (!is_array($artifact) || !is_string($artifact['artifact_id'] ?? null)
                || !is_string($artifact['payload'] ?? null)) {
                $issues[] = $this->issue('ARTIFACT_INVALID', $path); continue;
            }
            $id = $artifact['artifact_id'];
            if (isset($artifactIds[$id])) $issues[] = $this->issue('ARTIFACT_ID_DUPLICATE', $path);
            $artifactIds[$id] = true;
            if (!is_string($artifact['sha256'] ?? null) || !hash_equals(hash('sha256', $artifact['payload']), $artifact['sha256'])) {
                $issues[] = $this->issue('ARTIFACT_HASH_MISMATCH', $path . '.sha256');
            }
            if (($artifact['byte_length'] ?? null) !== strlen($artifact['payload'])) {
                $issues[] = $this->issue('ARTIFACT_LENGTH_MISMATCH', $path . '.byte_length');
            }
        }

        $previous = null;
        foreach ($archive['events'] as $index => $event) {
            $path = 'events.' . $index;
            if (!is_array($event)) { $issues[] = $this->issue('EVENT_INVALID', $path); continue; }
            if (($event['sequence'] ?? null) !== $index) $issues[] = $this->issue('EVENT_SEQUENCE_INVALID', $path . '.sequence');
            if (($event['previous_event_sha256'] ?? null) !== $previous) $issues[] = $this->issue('EVENT_CHAIN_LINK_INVALID', $path . '.previous_event_sha256');
            try {
                $expected = $this->eventHash($event);
            } catch (\\JsonException) {
                $issues[] = $this->issue('EVENT_PAYLOAD_NOT_JSON_SERIALIZABLE', $path);
                $previous = null;
                continue;
            }
            if (!is_string($event['event_sha256'] ?? null) || !hash_equals($expected, $event['event_sha256'])) {
                $issues[] = $this->issue('EVENT_HASH_MISMATCH', $path . '.event_sha256');
            }
            $previous = $event['event_sha256'] ?? null;
        }
        if (($archive['archive_head_sha256'] ?? null) !== $previous) $issues[] = $this->issue('ARCHIVE_HEAD_MISMATCH', 'archive_head_sha256');
        try {
            $expectedArchiveHash = $this->archiveHash($archive);
            if (!is_string($archive['archive_sha256'] ?? null) || !hash_equals($expectedArchiveHash, $archive['archive_sha256'])) {
                $issues[] = $this->issue('ARCHIVE_HASH_MISMATCH', 'archive_sha256');
            }
        } catch (\\JsonException) {
            $expectedArchiveHash = null;
            $issues[] = $this->issue('ARCHIVE_NOT_JSON_SERIALIZABLE', 'archive');
        }
        return $this->report($issues === [] ? 'ARCHIVE_VALID' : 'ARCHIVE_INVALID', $issues, [
            'event_count' => count($archive['events']),
            'artifact_count' => count($archive['artifacts']),
            'verified_head_sha256' => $previous,
            'verified_archive_sha256' => $issues === [] ? $expectedArchiveHash : null,
            'storage_tamper_proof' => false,
            'signature_authenticity_proven' => false,
        ]);
    }

    private function eventHash(array $event): string
    {
        unset($event['event_sha256']);
        return hash('sha256', $this->encode($event));
    }

    private function archiveHash(array $archive): string
    {
        unset($archive['archive_sha256']);
        return hash('sha256', $this->encode($archive));
    }

    private function encode(mixed $value): string
    {
        return json_encode($this->canonicalize($value),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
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

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    private function report(string $status, array $issues, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.immutable-research-experiment-archive-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $result,
            'claims' => [
                'source_archive_mutated' => false,
                'hash_chain_integrity_checked' => true,
                'storage_tamper_proof' => false,
                'signature_authenticity_proven' => false,
            ],
        ];
    }
}
