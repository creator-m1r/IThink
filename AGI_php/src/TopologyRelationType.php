<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — Topological relation types (§4.3).
 */
enum TopologyRelationType: string
{
    case CONNECTED_TO = 'connected_to';
    case ADJACENT_TO = 'adjacent_to';
    case INSIDE = 'inside';
    case CONTAINS = 'contains';
    case OVERLAPS = 'overlaps';
    case DISJOINT_FROM = 'disjoint_from';
    case TOUCHES = 'touches';
    case BOUNDARY_OF = 'boundary_of';
    case PART_OF = 'part_of';
    case HOLE_IN = 'hole_in';
    case REACHABLE_FROM = 'reachable_from';
    case BLOCKS = 'blocks';
    case SUPPORTS = 'supports';
    case ATTACHED_TO = 'attached_to';
    case UNKNOWN_RELATION = 'unknown_relation';
}