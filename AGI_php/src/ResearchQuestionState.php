<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * ResearchQuestion lifecycle states.
 */
enum ResearchQuestionState: string
{
    case EXPLORATORY_TOPIC;
    case OPERATIONALIZED;
    case PRIOR_ART_REVIEWED;
    case DESIGNABLE;
    case ACTIVE;
    case ANSWERED_WITHIN_SCOPE;
    case INCONCLUSIVE;
    case BLOCKED;
    case DEFERRED;
}
