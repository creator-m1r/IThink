<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\UnifiedWorkingState;
use IThink\AgiPhp\Brain\Brainstem\WorkingStateCheckpointHistoryVerifier;
use IThink\AgiPhp\Memory\MemoryRepository;

function al644Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-644: ' . $message);
    }
}

function al644Revision(int $version, array $snapshot): array
{
    return [
        'version_no' => $version,
        'content_hash' => hash('sha256', MemoryRepository::encodeCanonical($snapshot)),
        'content' => $snapshot,
    ];
}

function al644Rehash(array $snapshot): array
{
    unset($snapshot['state_sha256']);
    $snapshot['state_sha256'] = UnifiedCanonical::sha256($snapshot);
    return $snapshot;
}

$state = new UnifiedWorkingState('system:al644');
$state->startCycle(1, ['goal_id' => 'goal:one'], [], ['input' => 'first']);
$first = $state->snapshot();
$state->markCheckpointed($first['state_sha256']);
$state->addTrace(['event' => 'RESULT_RECORDED']);
$second = $state->snapshot();
$state->markCheckpointed($second['state_sha256']);
$state->startCycle(2, ['goal_id' => 'goal:two'], [], ['input' => 'second']);
$third = $state->snapshot();

$revisions = [
    al644Revision(1, $first),
    al644Revision(2, $second),
    al644Revision(3, $third),
];
$verifier = new WorkingStateCheckpointHistoryVerifier();
$valid = $verifier->inspect($revisions, 3, true);
al644Check($valid['status'] === 'VERIFIED_COMPLETE', 'valid complete three-revision checkpoint chain is verified');
al644Check($valid['verified_revision_count'] === 3 && $valid['coverage_complete'], 'complete chain reports exact revision coverage');
al644Check($valid['mutation_performed'] === false && $valid['restore_performed'] === false, 'history verification is read-only and does not restore');

$brokenLink = $revisions;
$brokenLink[1]['content'] = al644Rehash(array_merge($brokenLink[1]['content'], [
    'previous_state_sha256' => str_repeat('f', 64),
]));
$brokenLink[1]['content_hash'] = hash('sha256', MemoryRepository::encodeCanonical($brokenLink[1]['content']));
$linkReport = $verifier->inspect($brokenLink, 3, true);
al644Check($linkReport['status'] === 'HISTORY_DISCREPANCY'
    && in_array('PREVIOUS_CHECKPOINT_HASH_LINK_MISMATCH', array_column($linkReport['findings'], 'code'), true),
    'altered previous-checkpoint link is detected even when both local hashes are recomputed');

$badRecordHash = $revisions;
$badRecordHash[1]['content_hash'] = str_repeat('0', 64);
al644Check(in_array('REVISION_CONTENT_HASH_MISMATCH',
    array_column($verifier->inspect($badRecordHash, 3, true)['findings'], 'code'), true),
    'immutable Memory Core content hash is independently verified');

$badStateHash = $revisions;
$badStateHash[1]['content']['state_sha256'] = str_repeat('0', 64);
$badStateHash[1]['content_hash'] = hash('sha256', MemoryRepository::encodeCanonical($badStateHash[1]['content']));
al644Check(in_array('CHECKPOINT_SNAPSHOT_INVALID_OR_HASH_MISMATCH',
    array_column($verifier->inspect($badStateHash, 3, true)['findings'], 'code'), true),
    'checkpoint canonical state hash is independently verified');

$missingVersion = [$revisions[0], $revisions[2]];
al644Check(in_array('REVISION_NUMBER_GAP',
    array_column($verifier->inspect($missingVersion, 3, true)['findings'], 'code'), true),
    'missing immutable revision is not hidden by later valid checkpoint');

$outOfOrder = [$revisions[1], $revisions[0], $revisions[2]];
al644Check(in_array('REVISION_ORDER_OR_DUPLICATE',
    array_column($verifier->inspect($outOfOrder, 3, true)['findings'], 'code'), true),
    'out-of-order revisions are rejected rather than silently sorted');

$duplicate = [$revisions[0], $revisions[1], $revisions[1], $revisions[2]];
al644Check(in_array('REVISION_ORDER_OR_DUPLICATE',
    array_column($verifier->inspect($duplicate, 3, true)['findings'], 'code'), true),
    'duplicate revision number is detected');

$wrongSystem = $revisions;
$wrongSystem[1]['content'] = al644Rehash(array_merge($wrongSystem[1]['content'], ['system_id' => 'system:other']));
$wrongSystem[1]['content_hash'] = hash('sha256', MemoryRepository::encodeCanonical($wrongSystem[1]['content']));
al644Check(in_array('CHECKPOINT_SYSTEM_ID_CHANGED',
    array_column($verifier->inspect($wrongSystem, 3, true)['findings'], 'code'), true),
    'identity switch inside one checkpoint history is detected');

$cycleRegression = $revisions;
$cycleRegression[2]['content'] = al644Rehash(array_merge($cycleRegression[2]['content'], ['cycle' => 0]));
$cycleRegression[2]['content_hash'] = hash('sha256', MemoryRepository::encodeCanonical($cycleRegression[2]['content']));
al644Check(in_array('CYCLE_NUMBER_REGRESSION',
    array_column($verifier->inspect($cycleRegression, 3, true)['findings'], 'code'), true),
    'cycle number regression is detected');

$stateVersionRegression = $revisions;
$stateVersionRegression[2]['content'] = al644Rehash(array_merge($stateVersionRegression[2]['content'], ['state_version' => 0]));
$stateVersionRegression[2]['content_hash'] = hash('sha256', MemoryRepository::encodeCanonical($stateVersionRegression[2]['content']));
al644Check(in_array('STATE_VERSION_REGRESSION',
    array_column($verifier->inspect($stateVersionRegression, 3, true)['findings'], 'code'), true),
    'state version regression is detected');

$genesisLink = $revisions;
$genesisLink[0]['content'] = al644Rehash(array_merge($genesisLink[0]['content'], ['previous_state_sha256' => str_repeat('a', 64)]));
$genesisLink[0]['content_hash'] = hash('sha256', MemoryRepository::encodeCanonical($genesisLink[0]['content']));
al644Check(in_array('GENESIS_PREVIOUS_HASH_NOT_NULL',
    array_column($verifier->inspect($genesisLink, 3, true)['findings'], 'code'), true),
    'genesis checkpoint must not claim an unavailable predecessor');

$partial = $verifier->inspect([$revisions[1], $revisions[2]], 3, false);
al644Check($partial['status'] === 'INCOMPLETE_HISTORY' && !$partial['coverage_complete'],
    'bounded suffix is never reported as a complete history');
al644Check(in_array('HISTORY_PREFIX_NOT_INCLUDED', array_column($partial['findings'], 'code'), true),
    'partial suffix explicitly reports missing prefix');

$wrongLatest = $verifier->inspect($revisions, 4, true);
al644Check(in_array('LATEST_REVISION_VERSION_MISMATCH', array_column($wrongLatest['findings'], 'code'), true),
    'expected current version must match final supplied immutable revision');

$empty = $verifier->inspect([], 3, true);
al644Check($empty['status'] === 'HISTORY_DISCREPANCY'
    && in_array('CHECKPOINT_HISTORY_EMPTY', array_column($empty['findings'], 'code'), true),
    'empty history cannot be mistaken for an intact checkpoint chain');

$noMemoryVerifier = $verifier->inspect($revisions, 3, true);
al644Check($noMemoryVerifier['authorization_granted'] === false
    && $noMemoryVerifier['recovery_point_selected'] === false,
    'verification cannot authorize recovery or select a restore point');

echo "AL-644 working-state checkpoint history verification: PASS (15 assertions)\\n";
