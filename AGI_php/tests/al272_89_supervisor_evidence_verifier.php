<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\SupervisorTerminationEvidenceVerifier;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27289EvidenceCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-89 EVIDENCE TEST FAIL: ' . $message);
    }
}

$key = str_repeat('k', 48);
$verifier = new SupervisorTerminationEvidenceVerifier(['test-supervisor' => $key]);
$now = '2026-12-22T18:00:00Z';
$evidence = [
    'evidence_id' => 'SUP-EVIDENCE-0001',
    'supervisor_id' => 'test-supervisor',
    'host_id' => 'host-test-01',
    'boot_id' => 'boot-test-01',
    'worker_id' => 'worker-test-01',
    'process_start_identity' => 'pid:4312:start:1734890000',
    'observed_state' => 'TERMINATED',
    'observed_at' => '2026-12-22T17:59:30Z',
    'supervisor_reference' => 'systemd-invocation:test-uuid',
    'process_scope' => 'COMPLETE_NO_DISPATCH_CAPABLE_CHILDREN',
    'dispatch_checkpoint' => 'ABSENT',
    'attempt_intent' => 'ABSENT',
    'gate_record_id' => 'OIG-test-record',
    'gate_record_version' => 3,
    'gate_journal_head_hash' => str_repeat('a', 64),
];
$evidence['signature'] = hash_hmac('sha256', MemoryRepository::encodeCanonical($evidence), $key);
$expected = [
    'host_id' => 'host-test-01',
    'boot_id' => 'boot-test-01',
    'worker_id' => 'worker-test-01',
    'process_start_identity' => 'pid:4312:start:1734890000',
    'gate_record_id' => 'OIG-test-record',
    'gate_record_version' => 3,
    'gate_journal_head_hash' => str_repeat('a', 64),
];

$valid = $verifier->verify($evidence, $expected, $now, 60);
al27289EvidenceCheck($valid['status'] === 'PRE_DISPATCH_ABANDONMENT_EVIDENCE_VERIFIED', 'valid signed supervisor evidence is accepted');

$tampered = $evidence;
$tampered['worker_id'] = 'worker-substituted';
al27289EvidenceCheck($verifier->verify($tampered, $expected, $now)['status'] === 'INSUFFICIENT_EVIDENCE', 'tampered evidence is rejected');

$badSignature = $evidence;
$badSignature['signature'] = str_repeat('0', 64);
al27289EvidenceCheck($verifier->verify($badSignature, $expected, $now)['status'] === 'INSUFFICIENT_EVIDENCE', 'invalid HMAC is rejected');

$pidOnly = $evidence;
$pidOnly['process_start_identity'] = '';
al27289EvidenceCheck($verifier->verify($pidOnly, $expected, $now)['status'] === 'INSUFFICIENT_EVIDENCE', 'missing process start identity is rejected');

$childAlive = $evidence;
$childAlive['process_scope'] = 'PARENT_ONLY';
$childAlive['signature'] = hash_hmac('sha256', MemoryRepository::encodeCanonical(array_diff_key($childAlive, ['signature' => true])), $key);
al27289EvidenceCheck($verifier->verify($childAlive, $expected, $now)['status'] === 'INSUFFICIENT_EVIDENCE', 'surviving dispatch-capable child scope is rejected');

$dispatchStarted = $evidence;
$dispatchStarted['dispatch_checkpoint'] = 'PRESENT';
$unsignedDispatch = $dispatchStarted;
unset($unsignedDispatch['signature']);
$dispatchStarted['signature'] = hash_hmac('sha256', MemoryRepository::encodeCanonical($unsignedDispatch), $key);
al27289EvidenceCheck($verifier->verify($dispatchStarted, $expected, $now)['status'] === 'INSUFFICIENT_EVIDENCE', 'dispatch-started operation cannot be classified pre-dispatch');

$intentExists = $evidence;
$intentExists['attempt_intent'] = 'PRESENT';
$unsignedIntent = $intentExists;
unset($unsignedIntent['signature']);
$intentExists['signature'] = hash_hmac('sha256', MemoryRepository::encodeCanonical($unsignedIntent), $key);
al27289EvidenceCheck($verifier->verify($intentExists, $expected, $now)['status'] === 'INSUFFICIENT_EVIDENCE', 'existing attempt intent prevents pre-dispatch release');

$stale = $evidence;
$stale['observed_at'] = '2026-12-22T17:50:00Z';
$unsignedStale = $stale;
unset($unsignedStale['signature']);
$stale['signature'] = hash_hmac('sha256', MemoryRepository::encodeCanonical($unsignedStale), $key);
al27289EvidenceCheck($verifier->verify($stale, $expected, $now, 60)['status'] === 'INSUFFICIENT_EVIDENCE', 'stale evidence is rejected');

$wrongHost = $verifier->verify($evidence, array_merge($expected, ['host_id' => 'other-host']), $now);
al27289EvidenceCheck($wrongHost['status'] === 'INSUFFICIENT_EVIDENCE', 'host identity mismatch is rejected');

$unknownSupervisor = new SupervisorTerminationEvidenceVerifier([]);
al27289EvidenceCheck($unknownSupervisor->verify($evidence, $expected, $now)['status'] === 'INSUFFICIENT_EVIDENCE', 'untrusted supervisor is rejected');

$future = $evidence;
$future['observed_at'] = '2026-12-22T18:01:00Z';
$unsignedFuture = $future;
unset($unsignedFuture['signature']);
$future['signature'] = hash_hmac('sha256', MemoryRepository::encodeCanonical($unsignedFuture), $key);
al27289EvidenceCheck($verifier->verify($future, $expected, $now)['status'] === 'INSUFFICIENT_EVIDENCE', 'future-dated evidence is rejected');

echo "AL-272-89 Supervisor Evidence Verifier: PASS (10 assertions)\n";
