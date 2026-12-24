<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\WorkingStateRecoveryPlanAdvisor;

function al645Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-645: ' . $message);
    }
}

function al645Revision(int $version, int $stateVersion, int $cycle): array
{
    return [
        'version_no' => $version,
        'state_version' => $stateVersion,
        'cycle' => $cycle,
        'state_sha256' => hash('sha256', 'state:' . $version . ':' . $stateVersion . ':' . $cycle),
        'previous_state_sha256' => $version === 1 ? null : hash('sha256', 'state:' . ($version - 1) . ':' . max(0, $stateVersion - 1) . ':' . max(0, $cycle - 1)),
    ];
}

$history = [
    'format' => 'working-state-checkpoint-history-report/1',
    'status' => 'VERIFIED_COMPLETE',
    'system_id' => 'system:al645',
    'expected_current_version' => 4,
    'coverage_complete' => true,
    'verified_revision_count' => 4,
    'verified_revisions' => [
        al645Revision(1, 1, 1),
        al645Revision(2, 2, 2),
        al645Revision(3, 3, 3),
        al645Revision(4, 4, 4),
    ],
    'findings' => [],
];
$advisor = new WorkingStateRecoveryPlanAdvisor();
$assessment = $advisor->assess($history, 'system:al645');
al645Check($assessment['status'] === 'CANDIDATES_READY_FOR_OWNER_REVIEW', 'verified complete history produces owner-review candidates');
al645Check($assessment['candidate_count'] === 3 && $assessment['eligible_candidate_count'] === 3, 'all earlier checkpoints are evaluated as rollback candidates');
al645Check($assessment['candidates_ranked_newest_first'][0]['revision_no'] === 3, 'candidate ranking is newest-first without selecting a candidate');
al645Check($assessment['current_checkpoint']['revision_no'] === 4, 'current checkpoint is explicitly identified as comparison baseline');
al645Check($assessment['recovery_point_selected'] === false && $assessment['restore_performed'] === false, 'assessment does not select or restore a checkpoint');
al645Check($assessment['memory_mutation_performed'] === false && $assessment['authorization_granted'] === false, 'assessment cannot mutate or authorize memory');

$wrongSystem = $advisor->assess($history, 'system:other');
al645Check($wrongSystem['status'] === 'ASSESSMENT_BLOCKED', 'system identity mismatch blocks assessment');
al645Check(in_array('SYSTEM_ID_MISMATCH', array_column($wrongSystem['findings'], 'code'), true), 'identity mismatch has an explicit finding');
al645Check($wrongSystem['candidate_count'] === 0, 'identity mismatch yields no candidates');

$partial = $history;
$partial['status'] = 'INCOMPLETE_HISTORY';
$partial['coverage_complete'] = false;
$blockedPartial = $advisor->assess($partial, 'system:al645');
al645Check($blockedPartial['status'] === 'ASSESSMENT_BLOCKED', 'incomplete history is blocked by default');
al645Check(in_array('HISTORY_COVERAGE_INCOMPLETE', array_column($blockedPartial['findings'], 'code'), true), 'incomplete coverage reason is explicit');
$reviewPartial = $advisor->assess($partial, 'system:al645', ['require_complete_history' => false]);
al645Check($reviewPartial['status'] === 'OWNER_REVIEW_REQUIRED', 'explicit partial-history policy permits only owner-review assessment');
al645Check(in_array('PARTIAL_HISTORY_REQUIRES_OWNER_REVIEW', array_column($reviewPartial['findings'], 'code'), true), 'partial-history warning remains visible');

$broken = $history;
$broken['status'] = 'HISTORY_DISCREPANCY';
$blockedBroken = $advisor->assess($broken, 'system:al645');
al645Check($blockedBroken['status'] === 'ASSESSMENT_BLOCKED' && $blockedBroken['candidate_count'] === 0, 'integrity discrepancy blocks every candidate');

$strict = $advisor->assess($history, 'system:al645', [
    'max_rollback_state_versions' => 1,
    'max_rollback_cycles' => 1,
]);
al645Check($strict['eligible_candidate_count'] === 1, 'rollback limits exclude candidates beyond both bounds');
al645Check($strict['candidates_ranked_newest_first'][1]['rejection_reasons'] !== [], 'rejected candidate retains explicit rejection reasons');
al645Check(in_array('STATE_ROLLBACK_LIMIT_EXCEEDED', $strict['candidates_ranked_newest_first'][1]['rejection_reasons'], true), 'state rollback bound is independently enforced');
al645Check(in_array('CYCLE_ROLLBACK_LIMIT_EXCEEDED', $strict['candidates_ranked_newest_first'][1]['rejection_reasons'], true), 'cycle rollback bound is independently enforced');

$one = $history;
$one['verified_revisions'] = [al645Revision(4, 4, 4)];
$one['verified_revision_count'] = 1;
$one['expected_current_version'] = 4;
$none = $advisor->assess($one, 'system:al645');
al645Check($none['status'] === 'NO_ELIGIBLE_RECOVERY_CANDIDATES' && $none['candidate_count'] === 0, 'single checkpoint does not invent an earlier rollback target');

$malformed = $history;
$malformed['verified_revisions'][1]['state_sha256'] = 'not-a-hash';
$bad = $advisor->assess($malformed, 'system:al645');
al645Check($bad['status'] === 'ASSESSMENT_BLOCKED', 'malformed revision evidence blocks candidate evaluation');
al645Check(in_array('VERIFIED_REVISION_METADATA_INVALID', array_column($bad['findings'], 'code'), true), 'malformed evidence is diagnosed');

$gap = $history;
$gap['verified_revisions'][2]['version_no'] = 8;
$gapReport = $advisor->assess($gap, 'system:al645');
al645Check($gapReport['status'] === 'ASSESSMENT_BLOCKED', 'non-contiguous evidence cannot be ranked as recovery candidates');
al645Check(in_array('VERIFIED_REVISION_SEQUENCE_INVALID', array_column($gapReport['findings'], 'code'), true), 'revision sequence gap is reported');

$stateRegression = $history;
$stateRegression['verified_revisions'][2]['state_version'] = 0;
$stateRegressionReport = $advisor->assess($stateRegression, 'system:al645');
al645Check(in_array('VERIFIED_STATE_VERSION_REGRESSION', array_column($stateRegressionReport['findings'], 'code'), true), 'state version regression is independently rejected');

$cycleRegression = $history;
$cycleRegression['verified_revisions'][2]['cycle'] = 0;
$cycleRegressionReport = $advisor->assess($cycleRegression, 'system:al645');
al645Check(in_array('VERIFIED_CYCLE_REGRESSION', array_column($cycleRegressionReport['findings'], 'code'), true), 'cycle regression is independently rejected');

$invalidPolicyRejected = false;
try {
    $advisor->assess($history, 'system:al645', ['max_rollback_cycles' => -1]);
} catch (InvalidArgumentException) {
    $invalidPolicyRejected = true;
}
al645Check($invalidPolicyRejected, 'negative rollback limits are rejected');

$invalidSystemRejected = false;
try {
    $advisor->assess($history, ' ');
} catch (InvalidArgumentException) {
    $invalidSystemRejected = true;
}
al645Check($invalidSystemRejected, 'blank system identity is rejected');

$stableHash = $advisor->assess($history, 'system:al645');
al645Check($stableHash['source_history_report_sha256'] === UnifiedCanonical::sha256($history), 'assessment binds to deterministic source-history evidence hash');
al645Check($stableHash['owner_confirmation_required'] === true, 'owner confirmation remains mandatory');

echo "AL-645 Working State recovery candidate assessment: PASS (29 assertions)\n";
