<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Hypothesis lifecycle states.
 */
enum HypothesisStatus: string
{
    case DRAFT = 'DRAFT';
    case FORMALIZED = 'FORMALIZED';
    case PREDICTIONS_REGISTERED = 'PREDICTIONS_REGISTERED';
    case TESTABLE = 'TESTABLE';
    case TESTED = 'TESTED';
    case SUPPORTED_WITHIN_SCOPE = 'SUPPORTED_WITHIN_SCOPE';
    case REJECTED_WITHIN_SCOPE = 'REJECTED_WITHIN_SCOPE';
    case INCONCLUSIVE = 'INCONCLUSIVE';
    case SUPERSEDED = 'SUPERSEDED';
}