<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — Temporal relation types (§6.2).
 */
enum TemporalRelationType: string
{
    case BEFORE = 'before';
    case AFTER = 'after';
    case MEETS = 'meets';
    case OVERLAPS = 'overlaps';
    case DURING = 'during';
    case STARTS = 'starts';
    case FINISHES = 'finishes';
    case EQUALS = 'equals';
    case SIMULTANEOUS_WITH = 'simultaneous_with';
    case CAUSALLY_PRECEDES = 'causally_precedes';
    case UNCERTAIN_ORDER = 'uncertain_order';
}