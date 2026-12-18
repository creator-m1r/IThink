<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — Spatial kind classification (§4.1).
 */
enum SpatialKind: string
{
    case POINT = 'point';
    case CURVE = 'curve';
    case SURFACE = 'surface';
    case SOLID = 'solid';
    case REGION = 'region';
    case VOLUME = 'volume';
    case CELL = 'cell';
    case BOUNDARY = 'boundary';
    case PATH = 'path';
    case NETWORK = 'network';
    case COORDINATE_FRAME = 'coordinate_frame';
    case ABSTRACT_PLACE = 'abstract_place';
    case OCCUPIED_REGION = 'occupied_region';
    case FORBIDDEN_REGION = 'forbidden_region';
    case UNKNOWN_OR_UNRESOLVED = 'unknown_or_unresolved';
}