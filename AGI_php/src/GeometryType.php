<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — Geometric primitive types (§4.2).
 */
enum GeometryType: string
{
    case POINT = 'Point';
    case VECTOR = 'Vector';
    case DIRECTION = 'Direction';
    case LINE = 'Line';
    case RAY = 'Ray';
    case SEGMENT = 'Segment';
    case POLYLINE = 'Polyline';
    case CURVE = 'Curve';
    case PLANE = 'Plane';
    case SURFACE = 'Surface';
    case MESH = 'Mesh';
    case SOLID = 'Solid';
    case BOUNDING_BOX = 'BoundingBox';
    case ORIENTED_BOUNDING_BOX = 'OrientedBoundingBox';
    case SPHERE = 'Sphere';
    case CYLINDER = 'Cylinder';
    case CONE = 'Cone';
    case CAPSULE = 'Capsule';
    case POLYGON = 'Polygon';
    case POLYHEDRON = 'Polyhedron';
    case PARAMETRIC_GEOMETRY = 'ParametricGeometry';
    case IMPLICIT_GEOMETRY = 'ImplicitGeometry';
    case POINT_CLOUD = 'PointCloud';
    case OCCUPANCY_GRID = 'OccupancyGrid';
    case SIGNED_DISTANCE_FIELD = 'SignedDistanceField';
}