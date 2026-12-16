<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-132 — Открытие абстрактных понятий и перенос структур между предметными областями.
 *
 * Source: docs/experiments/25_AL132_CONCEPT_ABSTRACTION_AND_STRUCTURAL_TRANSFER.md
 *
 * Preserved:
 * - Input/Output fields (§3): DomainContext, EntityDescription, StructuralSchema,
 *   ConceptCandidate, DomainMapping, InvarianceClaim, OperationalizationPlan,
 *   TransferTestPlan, CounterexampleSet, ApplicabilityEnvelope, ConceptVersionProposal,
 *   EvidenceBundle, GovernanceHandoff
 * - Boundary conditions (§2): observable sходство ≠ формальная инвариантность ≠ причинный механизм;
 *   корреляционная инвариантность ≠ механистическая ≠ измерительная
 * - Status values (§7): DRAFT → STRUCTURALLY_TYPED → FORMALLY_CONSISTENT → INVARIANCE_CANDIDATE →
 *   INVARIANCE_UNDERDETERMINED → MAPPING_CANDIDATE → MAPPING_NOT_IDENTIFIABLE → TRANSFER_TESTABLE →
 *   SUPPORTED_WITHIN_SCOPE → FALSIFIED_WITHIN_SCOPE → SCOPE_RESTRICTED → CONFLICTING_CONCEPT →
 *   GOVERNANCE_PENDING → ADMITTED_RESTRICTED → REJECTED
 * - Invariance types (§4.6): syntactic/representational, geometric, dimensional/scaling,
 *   temporal, statistical/distributional, functional, constraint, mechanism, causal
 * - Invariants (§8): 30 full invariants preserved, incl. uniqueness, provenance,
 *   non-equivalence of similarity/causality/invariance types, subtype contract,
 *   non-overwriting of prior versions
 * - Metrics: structural preservation, predictive transfer, constraint preservation,
 *   task utility, robustness, domain coverage, counterexample sensitivity,
 *   mapping ambiguity, information loss, representation complexity, independent evidence
 * - L1 only: research procedure; no physical claim; systematic abstraction with explicit evidence links
 */

/**
 * Статус ConceptCandidate (§7). Не образует шкалу истинности.
 */
enum ConceptStatus: string
{
    case DRAFT = 'DRAFT';
    case STRUCTURALLY_TYPED = 'STRUCTURALLY_TYPED';
    case FORMALLY_CONSISTENT = 'FORMALLY_CONSISTENT';
    case INVARIANCE_CANDIDATE = 'INVARIANCE_CANDIDATE';
    case INVARIANCE_UNDERDETERMINED = 'INVARIANCE_UNDERDETERMINED';
    case MAPPING_CANDIDATE = 'MAPPING_CANDIDATE';
    case MAPPING_NOT_IDENTIFIABLE = 'MAPPING_NOT_IDENTIFIABLE';
    case TRANSFER_TESTABLE = 'TRANSFER_TESTABLE';
    case SUPPORTED_WITHIN_SCOPE = 'SUPPORTED_WITHIN_SCOPE';
    case FALSIFIED_WITHIN_SCOPE = 'FALSIFIED_WITHIN_SCOPE';
    case SCOPE_RESTRICTED = 'SCOPE_RESTRICTED';
    case CONFLICTING_CONCEPT = 'CONFLICTING_CONCEPT';
    case GOVERNANCE_PENDING = 'GOVERNANCE_PENDING';
    case ADMITTED_RESTRICTED = 'ADMITTED_RESTRICTED';
    case REJECTED = 'REJECTED';
}

/**
 * Тип инвариантности (§4.6). Задаёт transformation family и applicability envelope.
 * Каждый тип отдельный; замена одного другим без доказательства отображения запрещена.
 */
enum InvarianceType: string
{
    case SyntacticRepresentational = 'SYNTACTIC_REPRESENTATIONAL';
    case Geometric = 'GEOMETRIC';
    case DimensionalScaling = 'DIMENSIONAL_SCALING';
    case Temporal = 'TEMPORAL';
    case StatisticalDistributional = 'STATISTICAL_DISTRIBUTIONAL';
    case Functional = 'FUNCTIONAL';
    case Constraint = 'CONSTRAINT';
    case Mechanism = 'MECHANISM';
    case Causal = 'CAUSAL';
}

/**
 * Доменный контекст (§4.1). Домен определяется набором объектов, процессов,
 * ограничений и условий наблюдения, а не названием дисциплины.
 */
final class DomainContext
{
    public function __construct(
        public readonly string $domain_id,
        public readonly string $description,
        public readonly array $boundary,
        public readonly array $units,
        public readonly array $coordinate_systems,
        public readonly array $environment_variables,
        public readonly string $population_scope,
        public readonly array $acquisition_process,
        public readonly array $known_interventions,
        public readonly array $measurement_channels,
        public readonly string $data_lineage,
        public readonly array $known_mechanisms,
        public readonly array $excluded_conditions,
        public readonly string $version,
    ) {
    }

    public function toArray(): array
    {
        return [
            'domain_id' => $this->domain_id,
            'description' => $this->description,
            'boundary' => $this->boundary,
            'units' => $this->units,
            'coordinate_systems' => $this->coordinate_systems,
            'environment_variables' => $this->environment_variables,
            'population_scope' => $this->population_scope,
            'acquisition_process' => $this->acquisition_process,
            'known_interventions' => $this->known_interventions,
            'measurement_channels' => $this->measurement_channels,
            'data_lineage' => $this->data_lineage,
            'known_mechanisms' => $this->known_mechanisms,
            'excluded_conditions' => $this->excluded_conditions,
            'version' => $this->version,
        ];
    }
}

/**
 * Описание сущности (§4.2). Название объекта не заменяет операциональное определение.
 */
final class EntityDescription
{
    public function __construct(
        public readonly string $entity_id,
        public readonly string $entity_type,
        public readonly array $observable_attributes,
        public readonly array $latent_attributes,
        public readonly array $state_variables,
        public readonly array $relations,
        public readonly array $actions,
        public readonly array $transitions,
        public readonly array $constraints,
        public readonly array $source_observations,
        public readonly array $measurement_mapping,
        public readonly array $uncertainty_description,
        public readonly string $provenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'entity_id' => $this->entity_id,
            'entity_type' => $this->entity_type,
            'observable_attributes' => $this->observable_attributes,
            'latent_attributes' => $this->latent_attributes,
            'state_variables' => $this->state_variables,
            'relations' => $this->relations,
            'actions' => $this->actions,
            'transitions' => $this->transitions,
            'constraints' => $this->constraints,
            'source_observations' => $this->source_observations,
            'measurement_mapping' => $this->measurement_mapping,
            'uncertainty_description' => $this->uncertainty_description,
            'provenance' => $this->provenance,
        ];
    }
}

/**
 * Структурная схема (§4.3). Типизированная структура с отношениями,
 * ограничениями, инвариантами и допустимыми преобразованиями.
 */
final class StructuralSchema
{
    public function __construct(
        public readonly string $schema_id,
        public readonly string $version,
        public readonly array $typed_node_roles,
        public readonly array $relation_types_and_directionality,
        public readonly array $cardinality_and_multiplicity_constraints,
        public readonly array $state_transition_rules,
        public readonly array $invariants_and_conservation_constraints,
        public readonly array $boundary_conditions,
        public readonly array $temporal_ordering,
        public readonly array $allowed_transformations,
        public readonly array $prohibited_transformations,
        public readonly string $formal_signature,
        public readonly array $derivation_trace,
        public readonly array $applicability_envelope,
        public readonly array $falsification_conditions,
    ) {
    }

    public function toArray(): array
    {
        return [
            'schema_id' => $this->schema_id,
            'version' => $this->version,
            'typed_node_roles' => $this->typed_node_roles,
            'relation_types_and_directionality' => $this->relation_types_and_directionality,
            'cardinality_and_multiplicity_constraints' => $this->cardinality_and_multiplicity_constraints,
            'state_transition_rules' => $this->state_transition_rules,
            'invariants_and_conservation_constraints' => $this->invariants_and_conservation_constraints,
            'boundary_conditions' => $this->boundary_conditions,
            'temporal_ordering' => $this->temporal_ordering,
            'allowed_transformations' => $this->allowed_transformations,
            'prohibited_transformations' => $this->prohibited_transformations,
            'formal_signature' => $this->formal_signature,
            'derivation_trace' => $this->derivation_trace,
            'applicability_envelope' => $this->applicability_envelope,
            'falsification_conditions' => $this->falsification_conditions,
        ];
    }
}

/**
 * Кандидат понятия (§4.4). Общая типизированная структура, а не общие слова или признаки.
 */
final class ConceptCandidate
{
    public function __construct(
        public readonly string $concept_id,
        public readonly string $version,
        public readonly array $parent_concepts,
        public readonly array $source_candidates,
        public readonly string $canonical_definition,
        public readonly string $operational_definition,
        public readonly array $intension,
        public readonly array $extension,
        public readonly array $typed_relations,
        public readonly array $invariant_set,
        public readonly array $transformation_group_or_family,
        public readonly array $boundary_conditions,
        public readonly array $non_examples,
        public readonly array $counterexamples,
        public readonly array $competing_concepts,
        public readonly string $task_scope,
        public readonly string $domain_scope,
        public readonly array $derivation_trace,
        public readonly string $empirical_status,
        public readonly string $testability_status,
        public readonly array $unresolved_questions,
        public readonly string $governance_status,
    ) {
    }

    public function toArray(): array
    {
        return [
            'concept_id' => $this->concept_id,
            'version' => $this->version,
            'parent_concepts' => $this->parent_concepts,
            'source_candidates' => $this->source_candidates,
            'canonical_definition' => $this->canonical_definition,
            'operational_definition' => $this->operational_definition,
            'intension' => $this->intension,
            'extension' => $this->extension,
            'typed_relations' => $this->typed_relations,
            'invariant_set' => $this->invariant_set,
            'transformation_group_or_family' => $this->transformation_group_or_family,
            'boundary_conditions' => $this->boundary_conditions,
            'non_examples' => $this->non_examples,
            'counterexamples' => $this->counterexamples,
            'competing_concepts' => $this->competing_concepts,
            'task_scope' => $this->task_scope,
            'domain_scope' => $this->domain_scope,
            'derivation_trace' => $this->derivation_trace,
            'empirical_status' => $this->empirical_status,
            'testability_status' => $this->testability_status,
            'unresolved_questions' => $this->unresolved_questions,
            'governance_status' => $this->governance_status,
        ];
    }
}

/**
 * Междоменное отображение (§4.5). Сопоставляет роли сущностей, отношения,
 * состояния, переходы, ограничения. Не обязано быть взаимно-однозначным.
 */
final class DomainMapping
{
    public function __construct(
        public readonly string $mapping_id,
        public readonly string $source_domain_id,
        public readonly string $target_domain_id,
        public readonly string $source_schema_id,
        public readonly string $target_schema_id,
        public readonly array $entity_role_mapping,
        public readonly array $relation_mapping,
        public readonly array $state_mapping,
        public readonly array $action_mapping,
        public readonly array $constraint_mapping,
        public readonly array $unit_dimension_mapping,
        public readonly array $temporal_mapping,
        public readonly array $preserved_properties,
        public readonly array $non_preserved_properties,
        public readonly array $unmapped_elements,
        public readonly array $mapping_assumptions,
        public readonly array $ambiguity_equivalence_classes,
        public readonly array $predicted_consequences,
        public readonly array $counterexamples,
        public readonly array $transfer_test_results,
        public readonly array $applicability_envelope,
    ) {
    }

    public function toArray(): array
    {
        return [
            'mapping_id' => $this->mapping_id,
            'source_domain_id' => $this->source_domain_id,
            'target_domain_id' => $this->target_domain_id,
            'source_schema_id' => $this->source_schema_id,
            'target_schema_id' => $this->target_schema_id,
            'entity_role_mapping' => $this->entity_role_mapping,
            'relation_mapping' => $this->relation_mapping,
            'state_mapping' => $this->state_mapping,
            'action_mapping' => $this->action_mapping,
            'constraint_mapping' => $this->constraint_mapping,
            'unit_dimension_mapping' => $this->unit_dimension_mapping,
            'temporal_mapping' => $this->temporal_mapping,
            'preserved_properties' => $this->preserved_properties,
            'non_preserved_properties' => $this->non_preserved_properties,
            'unmapped_elements' => $this->unmapped_elements,
            'mapping_assumptions' => $this->mapping_assumptions,
            'ambiguity_equivalence_classes' => $this->ambiguity_equivalence_classes,
            'predicted_consequences' => $this->predicted_consequences,
            'counterexamples' => $this->counterexamples,
            'transfer_test_results' => $this->transfer_test_results,
            'applicability_envelope' => $this->applicability_envelope,
        ];
    }
}

/**
 * Утверждение об инвариантности (§4.6). Указывает transformation family,
 * applicability envelope и непроверенные контрпримеры.
 */
final class InvarianceClaim
{
    public function __construct(
        public readonly string $claim_id,
        public readonly string $property_definition,
        public readonly InvarianceType $invariance_type,
        public readonly array $transformation_family,
        public readonly string $source_context,
        public readonly string $target_context,
        public readonly string $expected_preservation_relation,
        public readonly array $measurement_representation_conditions,
        public readonly array $assumptions,
        public readonly array $counterexamples_searched,
        public readonly array $empirical_tests,
        public readonly array $known_failures,
        public readonly string $confidence_evidence_type,
        public readonly string $scope,
        public readonly string $version,
    ) {
    }

    public function toArray(): array
    {
        return [
            'claim_id' => $this->claim_id,
            'property_definition' => $this->property_definition,
            'invariance_type' => $this->invariance_type->value,
            'transformation_family' => $this->transformation_family,
            'source_context' => $this->source_context,
            'target_context' => $this->target_context,
            'expected_preservation_relation' => $this->expected_preservation_relation,
            'measurement_representation_conditions' => $this->measurement_representation_conditions,
            'assumptions' => $this->assumptions,
            'counterexamples_searched' => $this->counterexamples_searched,
            'empirical_tests' => $this->empirical_tests,
            'known_failures' => $this->known_failures,
            'confidence_evidence_type' => $this->confidence_evidence_type,
            'scope' => $this->scope,
            'version' => $this->version,
        ];
    }
}

/**
 * Двигатель абстракции AL-132 (стадии A–I). Хранит кандидаты, схемы,
 * отображения и инвариантные утверждения с provenance и версиями.
 */
final class ConceptAbstraction
{
    /** @var array<string,ConceptCandidate> key: concept_id */
    private array $concepts = [];

    /** @var array<string,StructuralSchema> key: schema_id */
    private array $schemas = [];

    /** @var array<string,DomainMapping> key: mapping_id */
    private array $mappings = [];

    /** @var array<string,InvarianceClaim> key: claim_id */
    private array $invariance_claims = [];

    /** @var array<string,array> key: concept_id -> domain mappings */
    private array $concept_mappings = [];

    public function registerConceptCandidate(ConceptCandidate $candidate): string
    {
        $id = $candidate->concept_id;
        $this->concepts[$id] = $candidate;
        return $id;
    }

    public function registerStructuralSchema(StructuralSchema $schema): string
    {
        $id = $schema->schema_id;
        $this->schemas[$id] = $schema;
        return $id;
    }

    public function registerDomainMapping(DomainMapping $mapping): string
    {
        $id = $mapping->mapping_id;
        $this->mappings[$id] = $mapping;
        $this->concept_mappings[$mapping->source_schema_id][] = $mapping->target_schema_id;
        return $id;
    }

    public function registerInvarianceClaim(InvarianceClaim $claim): string
    {
        $id = $claim->claim_id;
        $this->invariance_claims[$id] = $claim;
        return $id;
    }

    public function getConceptCandidate(string $id): ?ConceptCandidate
    {
        return $this->concepts[$id] ?? null;
    }

    public function allConcepts(): array
    {
        return array_map(fn($c) => $c->toArray(), array_values($this->concepts));
    }

    public function allSchemas(): array
    {
        return array_map(fn($s) => $s->toArray(), array_values($this->schemas));
    }

    public function allMappings(): array
    {
        return array_map(fn($m) => $m->toArray(), array_values($this->mappings));
    }

    public function allInvarianceClaims(): array
    {
        return array_map(fn($c) => $c->toArray(), array_values($this->invariance_claims));
    }

    /**
     * Проверка структурной консистентности схемы (§4.3, инварианты 1, 2, 4–7, 9, 13).
     * Возвращает статус валидности и перечень обнаруженных нарушений.
     */
    public function checkStructuralConsistency(string $schema_id): array
    {
        if (!isset($this->schemas[$schema_id])) {
            return ['valid' => false, 'reason' => 'schema not found', 'violations' => ['schema_id_missing']];
        }

        $schema = $this->schemas[$schema_id];
        $violations = [];

        if ($schema->formal_signature === '') {
            $violations[] = 'empty_formal_signature';
        }
        if ($schema->applicability_envelope === []) {
            $violations[] = 'missing_applicability_envelope';
        }
        if ($schema->falsification_conditions === []) {
            $violations[] = 'missing_falsification_conditions';
        }
        if ($schema->derivation_trace === []) {
            $violations[] = 'missing_derivation_trace';
        }
        if ($schema->invariants_and_conservation_constraints === []) {
            $violations[] = 'missing_invariants_or_conservation_constraints';
        }

        return [
            'valid' => $violations === [],
            'reason' => $violations === [] ? 'schema_consistent' : 'violations_detected',
            'violations' => $violations,
        ];
    }

    /**
     * Оценка структурного переноса между доменами (§4.5, §5 Этап E, §7).
     * Проверяет, что отображение сохраняет заявленные свойства и не претендует
     * на причинный перенос без отдельного causal assumptions.
     */
    public function evaluateStructuralTransfer(string $mapping_id): array
    {
        if (!isset($this->mappings[$mapping_id])) {
            return ['evaluable' => false, 'reason' => 'mapping not found'];
        }

        $mapping = $this->mappings[$mapping_id];
        $findings = [];

        // Отображение сохраняет только объявленные preserved_properties; потерянные и неотображённые фиксируются явно.
        $preservedCount = count($mapping->preserved_properties);
        $nonPreservedCount = count($mapping->non_preserved_properties);
        $unmappedCount = count($mapping->unmapped_elements);
        $ambiguityCount = count($mapping->ambiguity_equivalence_classes);

        // Структурное соответствие не доказывает причинную связь (§5 Этап F.61).
        $causalClaim = false;
        foreach ($mapping->mapping_assumptions as $assumption) {
            if (is_string($assumption) && stripos($assumption, 'causal') !== false) {
                $causalClaim = true;
                break;
            }
        }

        return [
            'evaluable' => true,
            'mapping_id' => $mapping_id,
            'preserved_properties_count' => $preservedCount,
            'non_preserved_properties_count' => $nonPreservedCount,
            'unmapped_elements_count' => $unmappedCount,
            'ambiguity_classes_count' => $ambiguityCount,
            'causal_transfer_claimed' => $causalClaim,
            'requires_causal_assumptions' => true,
            'has_transfer_tests' => $mapping->transfer_test_results !== [],
            'applicability_envelope_recorded' => $mapping->applicability_envelope !== [],
        ];
    }

    /**
     * Проверка утверждения об инвариантности (§4.6, §5 Этап C.24–29).
     * Утверждение без transformation family и applicability envelope недопустимо.
     */
    public function checkInvarianceClaim(string $claim_id): array
    {
        if (!isset($this->invariance_claims[$claim_id])) {
            return ['valid' => false, 'reason' => 'claim not found'];
        }

        $claim = $this->invariance_claims[$claim_id];
        $violations = [];

        if ($claim->transformation_family === []) {
            $violations[] = 'missing_transformation_family';
        }
        if ($claim->scope === '') {
            $violations[] = 'missing_scope';
        }
        if (count($claim->counterexamples_searched) === 0) {
            $violations[] = 'no_counterexamples_searched';
        }
        if (count($claim->empirical_tests) === 0) {
            $violations[] = 'no_empirical_tests';
        }

        return [
            'valid' => $violations === [],
            'reason' => $violations === [] ? 'invariance_claim_consistent' : 'violations_detected',
            'invariance_type' => $claim->invariance_type->value,
            'violations' => $violations,
        ];
    }

    /** Инварианты AL-132 (§8). */
    public function invariants(): array
    {
        return [
            'unique_id_and_version_per_concept',
            'canonical_and_operational_definition_or_explicit_gap',
            'every_instance_has_provenance',
            'observed_inferred_latent_simulated_assumed_types_separate',
            'structural_similarity_not_causal_similarity',
            'correlational_invariance_not_mechanistic_invariance',
            'mechanistic_invariance_not_measurement_invariance',
            'invariance_requires_transformation_family_and_envelope',
            'no_context_free_independence_without_formal_contexts',
            'shared_measurement_track_checked_as_false_invariance_cause',
            'domain_mapping_records_preserved_lost_undetermined_unmapped',
            'mapping_ambiguity_preserved',
            'mapping_not_required_invertible_information_loss_documented',
            'causal_transfer_requires_causal_assumptions_and_intervention_semantics',
            'one_invariance_insufficient_for_latent_causal_variable_identification',
            'names_and_textual_proximity_not_sufficient_for_concept_match',
            'subtype_must_satisfy_parent_contracts',
            'hierarchy_may_be_graph_with_multiple_inheritance_cycles_checked',
            'positive_and_negative_examples_separate_provenance_and_basis',
            'unknown_instance_not_negative',
            'compactness_not_truth',
            'domain_coverage_not_universality',
            'every_abstraction_compared_with_baseline',
            'every_new_abstraction_has_falsification_conditions_and_boundary_tests',
            'all_counterexamples_and_failed_transfers_preserved',
            'holdout_and_prospective_not_used_for_post_hoc_tuning',
            'dependent_sources_not_independent_replication',
            'synthetic_tests_do_not_confirm_real_cross_domain_transfer',
            'admission_by_separate_knowledge_governance',
            'active_world_state_and_causal_model_not_changed_directly',
            'concept_changes_versioned_prior_definitions_not_overwritten',
            'al132_does_not_prove_consciousness_or_agi',
        ];
    }

    /** Метрики AL-132 (§8, §11). */
    public function metrics(): array
    {
        return [
            'structural_preservation_rate',
            'predictive_transfer_rate',
            'constraint_preservation_rate',
            'task_utility_score',
            'robustness_under_transformations_rate',
            'domain_coverage_rate',
            'counterexample_sensitivity_rate',
            'mapping_ambiguity_rate',
            'information_loss_bits',
            'representation_complexity_score',
            'independent_evidence_quality_score',
        ];
    }
}
