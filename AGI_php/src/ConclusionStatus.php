<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Conclusion lifecycle states.
 */
enum ConclusionStatus: string
{
    case PENDING_ANALYSIS;
    case ANALYZED;
    case INDEPENDENTLY_CHECKED;
    case REVIEW_PENDING;
    case ADMITTED;
    case REJECTED;
    case QUALIFIED;
    case REOPENED;
}