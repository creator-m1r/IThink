<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — Claim statuses (§8).
 * Статусы claim: unexamined, candidate, supported_in_scope, strongly_supported_in_scope,
 * contradicted_in_scope, unresolved, not_identifiable, out_of_scope, expired, retracted.
 * Термины supported/strongly_supported должны иметь доменные критерии, а не свободно присваиваться языковой моделью.
 */
enum ClaimStatusAL138: string
{
    case Unexamined = 'unexamined';
    case Candidate = 'candidate';
    case SupportedInScope = 'supported_in_scope';
    case StronglySupportedInScope = 'strongly_supported_in_scope';
    case ContradictedInScope = 'contradicted_in_scope';
    case Unresolved = 'unresolved';
    case NotIdentifiable = 'not_identifiable';
    case OutOfScope = 'out_of_scope';
    case Expired = 'expired';
    case Retracted = 'retracted';
}