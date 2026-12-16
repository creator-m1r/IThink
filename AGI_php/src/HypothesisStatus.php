<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Hypothesis lifecycle states.
 */
enum HypothesisStatus: string
{
    case DRAFT;
    case FORMALIZED;
    case PREDICTIONS_REGISTERED;
    case TESTABLE;
    case TESTED;
    case SUPPORTED_WITHIN_SCOPE;
    case REJECTED_WITHIN_SCOPE;
    case INCONCLUSIVE;
    case SUPERSEDED;
}
