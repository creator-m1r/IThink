<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — ObserverRelation enum (§9.1).
 */
enum ObserverRelation: string
{
    case SamePhysicalSensor = 'same_physical_sensor';
    case SameSensorFamily = 'same_sensor_family';
    case SharedCalibration = 'shared_calibration';
    case SharedDataPipeline = 'shared_data_pipeline';
    case CommonUpstreamSource = 'common_upstream_source';
    case IndependentMeasurement = 'independent_measurement';
    case PartiallyIndependent = 'partially_independent';
    case UnknownDependence = 'unknown_dependence';
    case ConflictingAccess = 'conflicting_access';
    case SynchronizedWith = 'synchronized_with';
    case SpatiallyComplementary = 'spatially_complementary';
}
