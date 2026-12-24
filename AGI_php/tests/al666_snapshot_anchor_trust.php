<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\SnapshotJournalAnchorTrustVerifier;
use IThink\AgiPhp\Memory\SnapshotChangeJournal;

function al666Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-666: ' . $message);
}
if (!function_exists('sodium_crypto_sign_keypair')) {
    echo "AL-666 snapshot anchor trust: SKIP (sodium extension unavailable)\n";
    return;
}
$keypair = sodium_crypto_sign_keypair();
$secret = sodium_crypto_sign_secretkey($keypair);
$public = sodium_crypto_sign_publickey($keypair);
$keyId = 'test-key-2026';
$payload = [
    'format' => 'snapshot-journal-anchor/1',
    'journal_format' => 'snapshot-change-journal/1',
    'operation_id' => 'op-666',
    'source_revision_no' => 93,
    'event_count' => 30,
    'terminal_sequence_no' => 30,
    'terminal_event_sha256' => str_repeat('b', 64),
    'anchored_at_utc' => '2026-12-24T14:00:00Z',
    'anchor_authority' => 'retention-adapter',
    'domain_states' => ['memory' => 'RELEASED'],
];
$anchorHash = hash('sha256', IThink\AgiPhp\Memory\MemoryRepository::encodeCanonical($payload));
$signed = $payload + [
    'anchor_sha256' => $anchorHash,
    'signed_format' => SnapshotJournalAnchorTrustVerifier::FORMAT,
    'signature_algorithm' => SnapshotJournalAnchorTrustVerifier::ALGORITHM,
    'signing_key_id' => $keyId,
    'anchor_sequence_no' => 1,
    'previous_anchor_sha256' => SnapshotChangeJournal::GENESIS_HASH,
];
$signed['signature_base64'] = base64_encode(sodium_crypto_sign_detached(
    SnapshotJournalAnchorTrustVerifier::signingMessage($keyId, $anchorHash, 1, SnapshotChangeJournal::GENESIS_HASH), $secret
));
$keyring = [$keyId => base64_encode($public)];
$first = SnapshotJournalAnchorTrustVerifier::verify($signed, $keyring, null);
al666Check($first['status'] === 'SIGNATURE_AND_FRESHNESS_VERIFIED', 'valid first signed anchor accepted');
al666Check($first['signature_valid'] === true, 'Ed25519 signature verified');
al666Check($first['freshness_verified_against_supplied_head'] === true, 'genesis anchor freshness verified');
al666Check($first['external_storage_verified'] === false, 'signature does not claim storage availability');
al666Check($first['key_ownership_identity_verified'] === false, 'keyring trust does not prove legal identity');

$unknown = SnapshotJournalAnchorTrustVerifier::verify($signed, [], null);
al666Check(in_array('SIGNING_KEY_NOT_IN_TRUSTED_KEYRING', $unknown['findings'], true), 'unknown key rejected');

$malformed = $signed;
unset($malformed['anchor_sequence_no']);
$malformedReport = SnapshotJournalAnchorTrustVerifier::verify($malformed, $keyring, null);
al666Check(in_array('SIGNED_ANCHOR_FIELDS_INVALID', $malformedReport['findings'], true), 'missing sequence rejected without runtime failure');

$malformedKeyring = SnapshotJournalAnchorTrustVerifier::verify($signed, [$keyId => 123], null);
al666Check(in_array('SIGNATURE_INVALID', $malformedKeyring['findings'], true), 'non-string key material rejected safely');

$tampered = $signed;
$tampered['terminal_event_sha256'] = str_repeat('c', 64);
$tamperReport = SnapshotJournalAnchorTrustVerifier::verify($tampered, $keyring, null);
al666Check(in_array('ANCHOR_PAYLOAD_DIGEST_MISMATCH', $tamperReport['findings'], true), 'payload mutation detected');
al666Check(in_array('SIGNATURE_INVALID', $tamperReport['findings'], true), 'signature fails after payload digest tampering');

$wrongSignature = $signed;
$wrongSignature['signature_base64'] = base64_encode(random_bytes(SODIUM_CRYPTO_SIGN_BYTES));
al666Check(in_array('SIGNATURE_INVALID', SnapshotJournalAnchorTrustVerifier::verify($wrongSignature, $keyring, null)['findings'], true), 'invalid signature rejected');

$wrongHead = SnapshotJournalAnchorTrustVerifier::verify($signed, $keyring, [
    'sequence_no' => 4, 'anchor_sha256' => str_repeat('d', 64),
]);
al666Check(in_array('STALE_REPLAY_OR_CHAIN_FORK', $wrongHead['findings'], true), 'old anchor replay rejected against trusted head');

$next = $signed;
$next['anchor_sequence_no'] = 5;
$next['previous_anchor_sha256'] = $anchorHash;
$next['signature_base64'] = base64_encode(sodium_crypto_sign_detached(
    SnapshotJournalAnchorTrustVerifier::signingMessage($keyId, $anchorHash, 5, $anchorHash), $secret
));
$nextReport = SnapshotJournalAnchorTrustVerifier::verify($next, $keyring, [
    'sequence_no' => 4, 'anchor_sha256' => $anchorHash,
]);
al666Check($nextReport['freshness_verified_against_supplied_head'] === true, 'next sequential anchor accepted');

$fork = $next;
$fork['previous_anchor_sha256'] = str_repeat('e', 64);
$forkReport = SnapshotJournalAnchorTrustVerifier::verify($fork, $keyring, [
    'sequence_no' => 4, 'anchor_sha256' => $anchorHash,
]);
al666Check(in_array('STALE_REPLAY_OR_CHAIN_FORK', $forkReport['findings'], true), 'conflicting predecessor rejected');

$wrongSequence = $next;
$wrongSequence['anchor_sequence_no'] = 7;
$wrongSequenceReport = SnapshotJournalAnchorTrustVerifier::verify($wrongSequence, $keyring, [
    'sequence_no' => 4, 'anchor_sha256' => $anchorHash,
]);
al666Check(in_array('STALE_REPLAY_OR_CHAIN_FORK', $wrongSequenceReport['findings'], true), 'sequence jump rejected');

$sequenceTamper = $next;
$sequenceTamper['anchor_sequence_no'] = 6;
al666Check(in_array('SIGNATURE_INVALID', SnapshotJournalAnchorTrustVerifier::verify($sequenceTamper, $keyring, ['sequence_no' => 4, 'anchor_sha256' => $anchorHash])['findings'], true), 'sequence number is cryptographically bound');

$predecessorTamper = $next;
$predecessorTamper['previous_anchor_sha256'] = str_repeat('f', 64);
al666Check(in_array('SIGNATURE_INVALID', SnapshotJournalAnchorTrustVerifier::verify($predecessorTamper, $keyring, ['sequence_no' => 4, 'anchor_sha256' => $anchorHash])['findings'], true), 'predecessor hash is cryptographically bound');

$badKey = $signed;
$badKey['signing_key_id'] = 'unregistered-key';
al666Check(in_array('SIGNING_KEY_NOT_IN_TRUSTED_KEYRING', SnapshotJournalAnchorTrustVerifier::verify($badKey, $keyring, null)['findings'], true), 'key identifier rotation requires explicit enrollment');

echo "AL-666 snapshot anchor trust: PASS (18 assertions)\n";
