<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * ResearchQuestion lifecycle states.
 */
enum ResearchQuestionState: string
{
    case EXPLORATORY_TOPIC = 'exploratory_topic';
    case OPERATIONALIZED = 'operationalized';
    case PRIOR_ART_REVIEWED = 'prior_art_reviewed';
    case DESIGNABLE = 'designable';
    case ACTIVE = 'active';
    case ANSWERED_WITHIN_SCOPE = 'answered_within_scope';
    case INCONCLUSIVE = 'inconclusive';
    case BLOCKED = 'blocked';
    case DEFERRED = 'deferred';
}
