<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Bound kind enum.
 */
enum BoundKind: string
{
    case Upper = 'upper';
    case Lower = 'lower';
    case Tight = 'tight';
    case Approximation = 'approximation';
    case Parameterized = 'parameterized';
}