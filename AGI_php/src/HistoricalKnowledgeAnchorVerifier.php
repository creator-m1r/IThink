<?php
declare(strict_types=1);

namespace IThink\\AgiPhp;

/**
 * Compares a portable historical anchor with a locally verified repository.
 *
 * The verifier establishes consistency with the supplied anchor. It cannot
 * establish that an unsigned anchor is authentic or independently retained.
 */
final class HistoricalKnowledgeAnchorVerifier
{
    /**
     * @param array<string,mixed> $envelope
     * @return array<string,mixed>
     */
    public static function verifyAgainstRepository(
        HistoricalKnowledgeRepository $repository,
        array $envelope,
        string $expectedRepositoryId
    ): array {
        if (trim($expectedRepositoryId) === '') {
            return self::result('ANCHOR_INVALID', ['expected_repository_id_missing']);
        }

        $envelopeCheck = HistoricalKnowledgeAnchor::verifyUnsignedEnvelope($envelope);
        if ($envelopeCheck['status'] !== 'UNSIGNED_ENVELOPE_VALID') {
            return self::result('ANCHOR_INVALID', $envelopeCheck['errors']);
        }

        $payload = $envelope['payload'];
        if (!hash_equals($expectedRepositoryId, $payload['repository_id'])) {
            return self::result('ANCHOR_REPOSITORY_ID_MISMATCH', ['repository_id_mismatch']);
        }

        try {
            $current = $repository->checkpointAtSequence(null);
            $anchorSequence = $payload['head_sequence'] ?? 0;
            $anchored = $repository->checkpointAtSequence((int) $anchorSequence);
        } catch (\\Throwable $error) {
            return self::result('REPOSITORY_INTEGRITY_FAILURE', [
                'repository_checkpoint_failed:' . $error->getMessage(),
            ]);
        }

        if ($anchored['status'] !== 'CHECKPOINT_VALID') {
            return self::result('ANCHOR_MISMATCH', ['anchored_checkpoint_not_present'], [
                'current_sequence' => $current['sequence'],
                'anchor_sequence' => $payload['head_sequence'],
            ]);
        }

        $mismatches = [];
        if ($anchored['event_count'] !== $payload['event_count']) {
            $mismatches[] = 'anchor_event_count_mismatch';
        }
        if (!hash_equals($payload['head_event_hash'], $anchored['head_event_hash'])) {
            $mismatches[] = 'anchor_head_event_hash_mismatch';
        }
        if ($payload['snapshot_hash'] !== $anchored['snapshot_hash']) {
            $mismatches[] = 'anchor_snapshot_hash_mismatch';
        }
        if ($mismatches !== []) {
            return self::result('ANCHOR_MISMATCH', $mismatches, [
                'current_sequence' => $current['sequence'],
                'anchor_sequence' => $payload['head_sequence'],
            ]);
        }

        if ($current['event_count'] < $payload['event_count']) {
            return self::result('ANCHOR_MISMATCH', ['repository_is_behind_anchor'], [
                'current_sequence' => $current['sequence'],
                'anchor_sequence' => $payload['head_sequence'],
            ]);
        }

        $status = $current['event_count'] === $payload['event_count']
            && $current['sequence'] === $payload['head_sequence']
            ? 'ANCHOR_MATCH'
            : 'ANCHOR_IS_ANCESTOR';

        return self::result($status, [], [
            'current_sequence' => $current['sequence'],
            'current_event_count' => $current['event_count'],
            'current_head_event_hash' => $current['head_event_hash'],
            'anchor_sequence' => $payload['head_sequence'],
            'anchor_event_count' => $payload['event_count'],
            'anchor_head_event_hash' => $payload['head_event_hash'],
            'anchor_snapshot_hash' => $payload['snapshot_hash'],
        ]);
    }

    /**
     * @param array<int,string> $errors
     * @param array<string,mixed> $details
     * @return array<string,mixed>
     */
    private static function result(string $status, array $errors, array $details = []): array
    {
        return array_merge([
            'status' => $status,
            'errors' => $errors,
            'anchor_trust_status' => 'UNCONFIRMED',
            'signature_status' => 'NOT_VERIFIED_NO_SIGNATURE',
            'external_custody_status' => 'NOT_CONFIRMED',
            'may_be_deployed' => false,
        ], $details);
    }
}
