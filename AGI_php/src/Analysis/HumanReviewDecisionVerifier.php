<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

/**
 * Adapter contract for a separately governed, cryptographically verified
 * human decision bound to one exact review obligation.
 *
 * Implementations must verify signer identity, authority, revocation state,
 * signature, validity interval, one-time nonce and every obligation binding.
 */
interface HumanReviewDecisionVerifier
{
    /** @param array<string,mixed> $approvalEnvelope @param array<string,mixed> $obligation */
    public function verifyExactReviewDecision(array $approvalEnvelope,array $obligation): array;
}
