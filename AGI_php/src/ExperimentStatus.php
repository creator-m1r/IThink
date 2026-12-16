<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Experiment lifecycle states.
 */
enum ExperimentStatus: string
{
    case DRAFT;
    case PREFLIGHT;
    case AUTHORIZATION_PENDING;
    case AUTHORIZED;
    case RUNNING;
    case COMPLETED;
    case ABORTED;
    case FAILED;
}
