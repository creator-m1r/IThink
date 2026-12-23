<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\TemporalEventEnvelopeFactory;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/TemporalEventEnvelopeFactory.php';

function temporalEventCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$operation = [
    'candidate_id' => 'unified-sql-operation-example',
    'fingerprint' => str_repeat('a', 64),
    'origin_repository' => 'external_knowledge_source',
    'origin_commit' => str_repeat('c', 40),
    'source_path' => 'knowledge/snapshot/inventory.sql',
    'source_blob_sha' => str_repeat('b', 40),
    'statement_ordinal' => 4,
    'source_span' => ['statement_ordinal' => 4, 'byte_start' => 120, 'byte_end' => 190],
    'execution_status' => 'NOT_EXECUTABLE',
];
$temporal = [
    'source_order' => ['status' => 'KNOWN', 'value' => 4, 'basis' => 'FILE_STATEMENT_ORDINAL'],
    'commit_time' => ['status' => 'KNOWN', 'value' => '2026-12-19T10:30:00+03:00', 'basis' => 'GIT_COMMIT_METADATA'],
    'valid_time' => ['status' => 'UNKNOWN', 'value' => null],
    'observed_time' => ['status' => 'UNKNOWN', 'value' => null],
];
$evidence = [
    ['evidence_id' => 'source:inventory.sql#statement-4', 'role' => 'PRIMARY', 'locator' => 'bytes:120-190', 'evidence_classification' => 'DIRECT'],
];

$factory = new TemporalEventEnvelopeFactory();
$first = $factory->create($operation, $temporal, $evidence);
$second = $factory->create($operation, $temporal, $evidence);

temporalEventCheck($first['format'] === 'ithink-temporal-event-candidate/1', 'Temporal envelope must be versioned.');
temporalEventCheck($first['event_id'] === $second['event_id'], 'Same explicit inputs must produce a stable event identity.');
temporalEventCheck($first['temporal_axes']['commit_time']['value'] === '2026-12-19T10:30:00+03:00', 'Commit time and timezone must be preserved.');
temporalEventCheck($first['temporal_axes']['valid_time']['status'] === 'UNKNOWN', 'Unknown valid time must remain unknown.');
temporalEventCheck($first['ordering']['status'] === 'NOT_DERIVED', 'No event order may be inferred by this factory.');
temporalEventCheck($first['state_transition']['transition_status'] === 'NOT_RECONSTRUCTED', 'No state transition may be invented.');
temporalEventCheck($first['execution_status'] === 'NOT_EXECUTABLE', 'Temporal events must remain non-executable.');
temporalEventCheck($first['replay_status'] === 'PROHIBITED', 'Replay must remain prohibited.');
temporalEventCheck($first['automatic_fact_promotion'] === false, 'Temporal candidates must not become facts automatically.');
temporalEventCheck($first['evidence'][0]['evidence_classification'] === 'DIRECT', 'Explicit evidence classification must survive envelope normalization.');

$changed = $temporal;
$changed['valid_time'] = ['status' => 'KNOWN', 'value' => '2026-12-18T00:00:00Z', 'basis' => 'EXPLICIT_SOURCE_FIELD'];
$third = $factory->create($operation, $changed, $evidence);
temporalEventCheck($third['event_id'] !== $first['event_id'], 'A changed explicit temporal assertion must create a distinct event identity.');

$failed = false;
try {
    $invalid = $temporal;
    $invalid['valid_time'] = ['status' => 'UNKNOWN', 'value' => '2026-12-18'];
    $factory->create($operation, $invalid, $evidence);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'UNKNOWN_VALID_TIME_MUST_HAVE_NULL_VALUE');
}
temporalEventCheck($failed, 'Unknown time axis must not carry a hidden value.');

$failed = false;
try {
    $invalid = $temporal;
    $invalid['commit_time'] = ['status' => 'KNOWN', 'value' => 'tomorrow', 'basis' => 'UNTRUSTED'];
    $factory->create($operation, $invalid, $evidence);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'OFFSET_AWARE_ISO8601');
}
temporalEventCheck($failed, 'Relative or timezone-free timestamps must be rejected.');

$failed = false;
try {
    $factory->create($operation, $temporal, []);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'REQUIRES_AT_LEAST_ONE_EVIDENCE');
}
temporalEventCheck($failed, 'Temporal event without evidence must be rejected.');

$failed = false;
try {
    $invalidEvidence = $evidence;
    $invalidEvidence[0]['evidence_classification'] = 'GUESSED_FROM_TEXT';
    $factory->create($operation, $temporal, $invalidEvidence);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'CLASSIFICATION_INVALID');
}
temporalEventCheck($failed, 'Unsupported evidence classes must be rejected.');

echo "PASS: temporal event envelope fixtures.\n";
