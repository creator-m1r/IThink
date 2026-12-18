<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Experiment lifecycle states.
 */
enum ExperimentStatus: string
{
    case DRAFT = 'DRAFT';
    case PREFLIGHT = 'PREFLIGHT';
    case AUTHORIZATION_PENDING = 'AUTHORIZATION_PENDING';
    case AUTHORIZED = 'AUTHORIZED';
    case RUNNING = 'RUNNING';
    case COMPLETED = 'COMPLETED';
    case ABORTED = 'ABORTED';
    case FAILED = 'FAILED';
}