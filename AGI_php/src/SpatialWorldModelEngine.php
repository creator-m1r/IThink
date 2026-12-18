<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — SpatialWorldModelEngine class.
 */
final class SpatialWorldModelEngine
{
    /** @var array<string, SpatialEntity> */
    private array $spatial_entities = [];

    /** @var array<string, CoordinateFrame> */
    private array $coordinate_frames = [];

    /** @var array<string, Transform> */
    private array $transforms = [];

    /** @var array<string, TemporalInstant> */
    private array $temporal_instants = [];

    /** @var array<string, TemporalInterval> */
    private array $temporal_intervals = [];

    /** @var array<string, ClockModel> */
    private array $clock_models = [];

    /** @var array<string, Pose> */
    private array $poses = [];

    /** @var array<string, KinematicState> */
    private array $kinematic_states = [];

    /** @var array<string, Trajectory> */
    private array $trajectories = [];

    /** @var array<string, SpatialInteraction> */
    private array $spatial_interactions = [];

    /** @var array<string, SpatialMeasurement> */
    private array $spatial_measurements = [];

    /** @var array<string, SpatialMap> */
    private array $spatial_maps = [];

    public function invariants(): array
    {
        return [
            'SpatialEntity_identity_preserved',
            'CoordinateFrame_parent_chain_consistent',
            'Transform_source_target_consistency',
            'Transform_composition_order_formalized',
            'TemporalInstant_timestamp_valid',
            'TemporalInterval_start_before_end',
            'ClockModel_offset_drift_consistent',
            'Pose_entity_id_consistent',
            'Pose_coordinate_frame_consistent',
            'KinematicState_pose_consistent',
            'Trajectory_ordered_samples_consistent',
            'SpatialInteraction_participants_consistent',
            'SpatialMeasurement_sensor_consistent',
            'SpatialMap_representations_consistent',
            'SpatialEntity_entity_id_unique',
            'CoordinateFrame_parent_chain_valid',
            'Transform_source_frame_exists',
            'Transform_target_frame_exists',
            'TemporalInstant_clock_id_valid',
            'TemporalInterval_start_valid',
            'ClockModel_clock_id_valid',
            'Pose_entity_id_valid',
            'Pose_coordinate_frame_valid',
            'KinematicState_pose_consistent',
            'Trajectory_sample_consistent',
            'SpatialInteraction_participants_consistent',
            'SpatialMeasurement_sensor_consistent',
            'SpatialMap_representations_consistent',
            'SpatialEntity_entity_id_unique',
            'CoordinateFrame_parent_chain_consistency',
            'Transform_source_frame_existence',
            'Transform_target_frame_existence',
            'TemporalInstant_timestamp_valid',
            'TemporalInterval_valid_range',
            'ClockModel_validity_interval',
            'Pose_valid_coordinate_frame',
            'KinematicState_valid_frame',
            'Trajectory_valid_order',
            'SpatialInteraction_valid_participants',
            'SpatialMeasurement_valid_sensor',
            'SpatialMap_valid_frame',
        ];
    }

    public function metrics(): array
    {
        return [
            'spatial_entity_count',
            'coordinate_frame_count',
            'transform_count',
            'temporal_instant_count',
            'temporal_interval_count',
            'clock_model_count',
            'pose_count',
            'kinematic_state_count',
            'trajectory_count',
            'spatial_interaction_count',
            'spatial_measurement_count',
            'spatial_map_count',
            'spatial_entity_registry_hits',
            'coordinate_frame_registry_hits',
            'transform_registry_hits',
            'temporal_instant_registry_hits',
            'temporal_interval_registry_hits',
            'clock_model_registry_hits',
            'pose_registry_hits',
            'kinematic_state_registry_hits',
            'trajectory_registry_hits',
            'spatial_interaction_registry_hits',
            'spatial_measurement_registry_hits',
            'spatial_map_registry_hits',
            'spatial_entity_registry_hits',
        ];
    }
}
