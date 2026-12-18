<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — Component lifecycle statuses (§5.2).
 * proposed → specified → implemented_unverified → build_included → loaded → operational
 * → degraded → unavailable → deprecated → removed.
 * The operational status requires runtime evidence, not only a declaration (§5.2).
 */
enum ComponentLifecycleStatus: string
{
    case Proposed = 'proposed';
    case Specified = 'specified';
    case ImplementedUnverified = 'implemented_unverified';
    case BuildIncluded = 'build_included';
    case Loaded = 'loaded';
    case Operational = 'operational';
    case Degraded = 'degraded';
    case Unavailable = 'unavailable';
    case Deprecated = 'deprecated';
    case Removed = 'removed';
}
