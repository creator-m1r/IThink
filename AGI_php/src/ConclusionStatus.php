<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Conclusion lifecycle states.
 */
enum ConclusionStatus: string
{
    case PENDING_ANALYSIS = 'PENDING_ANALYSIS';
    case ANALYZED = 'ANALYZED';
    case INDEPENDENTLY_CHECKED = 'INDEPENDENTLY_CHECKED';
    case REVIEW_PENDING = 'REVIEW_PENDING';
    case ADMITTED = 'ADMITTED';
    case REJECTED = 'REJECTED';
    case QUALIFIED = 'QUALIFIED';
    case REOPENED = 'REOPENED';
}