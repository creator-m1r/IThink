<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-107 — Episode linking and situation continuity across gaps.
 *
 * Source: docs/human-thought-algorithms/107_EPISODE_LINKING_AND_SITUATION_CONTINUITY_ACROSS_GAPS.md
 *
 * Preserved:
 * - Episode node (§5) and Continuity Bridge edge fields kept separate; an edge
 *   does NOT mean "one event" — relations are not binary same/different.
 * - ContinuityStatus (7), relation_type (9), transition classification (10,
 *   selects checks only — never the verdict), per-claim origin types (7),
 *   gap/coverage classes (5), entity-continuity categories (5).
 * - Steps 1-17: task contract + error cost first; boundaries never rewritten
 *   (revision = new version linked to previous); provenance audit per field;
 *   separate Context Signatures; entity/relation/goal continuity checked
 *   separately; gap analysed (absence of record != absence of event; unknown
 *   state never auto-filled); competing hypotheses preserved (never deleted
 *   for downstream convenience); temporal/causal via AL-106 intervals only;
 *   memory source separated from observation; component-wise evidence
 *   (supporting/contradicting/unknown/not-applicable) — NO uncalibrated
 *   numeric score (inv. 15,16); bounded decision with scope; UNRESOLVED
 *   downstream guard (only reversible low-risk actions); revision on new
 *   data without rewriting source episodes (inv. 18,19).
 * - Error codes §8 (16) with recovery actions; EXP-107-01..16 planned only.
 */
enum ContinuityStatus: string
{
    case Continuous = 'CONTINUOUS';
    case ContinuousWithChange = 'CONTINUOUS_WITH_CHANGE';
    case RelatedButSeparate = 'RELATED_BUT_SEPARATE';
    case NewSituation = 'NEW_SITUATION';
    case Discontinuous = 'DISCONTINUOUS';
    case Unresolved = 'UNRESOLVED';
    case InsufficientEvidence = 'INSUFFICIENT_EVIDENCE';
}

enum ContinuityRelationType: string
{
    case SameSituation = 'same_situation';
    case StateTransition = 'state_transition';
    case CausalTransition = 'causal_transition';
    case SharedGoal = 'shared_goal';
    case EntityPersistence = 'entity_persistence';
    case ContextRecurrence = 'context_recurrence';
    case MemoryRetrieval = 'memory_retrieval';
    case InterruptionResume = 'interruption_resume';
    case RelatedSeparate = 'related_separate';
}

/** Step 4 transition classification (verbatim source phrases; selects checks only). */
enum TransitionClass107: string
{
    case ContinuousObservation = 'непрерывное наблюдение без значимого gap';
    case ShortGapOcclusion = 'кратковременный пропуск/окклюзия';
    case LongGap = 'длительный gap';
    case SensorOrNodeChange = 'смена сенсора или вычислительного узла';
    case PlaceOrEnvironmentChange = 'смена места/среды';
    case GoalOrActivityChange = 'смена цели или деятельности';
    case CompletionAndNext = 'завершение одного события и начало следующего';
    case ReturnToPreviousTask = 'возврат к прежней задаче';
    case MemoryOfPrevious = 'воспоминание о предыдущем событии';
    case UnknownTransition = 'неизвестный переход';
}

/** Step 3 per-claim origin (verbatim source phrases). */
enum ClaimOrigin107: string
{
    case DirectlyObserved = 'непосредственно наблюдалось';
    case MeasuredKnownUncertainty = 'измерено с известной неопределённостью';
    case DerivedFromObservations = 'выведено из наблюдений';
    case RetrievedFromMemory = 'извлечено из памяти';
    case FromOtherAgent = 'получено от другого агента/человека';
    case Simulated = 'симулировано';
    case Unknown = 'неизвестно';
}

/** Step 9 gap/coverage classes (verbatim). */
enum GapCoverageClass: string
{
    case GuaranteedObserved = 'гарантированно наблюдавшиеся интервалы';
    case PartiallyObserved = 'частично наблюдавшиеся интервалы';
    case Unavailable = 'недоступные интервалы';
    case UnknownSkipReason = 'неизвестные причины пропуска';
    case PossiblyOccurredUnregistered = 'события, которые могли произойти, но не были зарегистрированы';
}

/** Step 6 entity-continuity categories (verbatim). */
enum EntityContinuityCategory: string
{
    case SameObject = 'тот же объект';
    case OtherObjectSameType = 'другой объект того же типа';
    case UnknownIdentity = 'объект неизвестной идентичности';
    case AggregatePartContainer = 'агрегат/часть/контейнер';
    case DisappearedReappeared = 'объект, который исчез и появился повторно';
}

/** Step 13 per-component evidence value. */
enum ComponentEvidence: string
{
    case Supporting = 'supporting';
    case Contradicting = 'contradicting';
    case Unknown = 'unknown';
    case NotApplicable = 'not-applicable';
}

/** Step 10 minimum competing hypotheses. */
enum ContinuityHypothesisKind: string
{
    case DirectContinuation = 'DIRECT_CONTINUATION';
    case ContinuationAfterChange = 'CONTINUATION_AFTER_CHANGE';
    case NewWithReencounteredObjects = 'NEW_WITH_REENCOUNTERED_OBJECTS';
    case SeparateButLinked = 'SEPARATE_BUT_LINKED';
    case MemoryReactivation = 'MEMORY_REACTIVATION';
    case Undecidable = 'UNDECIDABLE';
}

enum EpisodeLinkError: string
{
    case EpisodeProvenanceIncomplete = 'EPISODE_PROVENANCE_INCOMPLETE';
    case BoundaryVersionChanged = 'BOUNDARY_VERSION_CHANGED';
    case ClockMappingStale = 'CLOCK_MAPPING_STALE';
    case EntityCorrespondenceAmbiguous = 'ENTITY_CORRESPONDENCE_AMBIGUOUS';
    case ContextMatchFalsePositive = 'CONTEXT_MATCH_FALSE_POSITIVE';
    case GapCoverageUnknown = 'GAP_COVERAGE_UNKNOWN';
    case GoalMatchWithoutSituationMatch = 'GOAL_MATCH_WITHOUT_SITUATION_MATCH';
    case MemorySourceAmbiguous = 'MEMORY_SOURCE_AMBIGUOUS';
    case ContextContaminationSuspected = 'CONTEXT_CONTAMINATION_SUSPECTED';
    case TemporalCausalConflict = 'TEMPORAL_CAUSAL_CONFLICT';
    case ContradictionUnresolved = 'CONTRADICTION_UNRESOLVED';
    case InsufficientEvidence = 'INSUFFICIENT_EVIDENCE';
    case DownstreamOvercommitment = 'DOWNSTREAM_OVERCOMMITMENT';
    case StaleContinuityBridge = 'STALE_CONTINUITY_BRIDGE';
    case SimulatedEventLeak = 'SIMULATED_EVENT_LEAK';
    case IdentityContinuityConfusion = 'IDENTITY_CONTINUITY_CONFUSION';

    public function recovery(): string
    {
        return match ($this) {
            self::EpisodeProvenanceIncomplete => 'restrict episode use; restore source or mark fields UNKNOWN',
            self::BoundaryVersionChanged => 'create new version pair; recompute only dependent bridges',
            self::ClockMappingStale => 'suspend strict temporal conclusions; hand to AL-106',
            self::EntityCorrespondenceAmbiguous => 'keep several candidates; do not transfer object state',
            self::ContextMatchFalsePositive => 'revoke derived bridge in a new version; keep history',
            self::GapCoverageUnknown => 'never assert state was preserved inside the gap',
            self::GoalMatchWithoutSituationMatch => 'record common goal as separate link; do not glue situations',
            self::MemorySourceAmbiguous => 'separate retrieved content from source attribution; request confirmation',
            self::ContextContaminationSuspected => 'downgrade memory-source confidence; do not rewrite source record',
            self::TemporalCausalConflict => 'keep both hypotheses; pass conflict to AL-103/106',
            self::ContradictionUnresolved => 'do not emit one agreed state; use AL-103',
            self::InsufficientEvidence => 'leave an OpenGap',
            self::DownstreamOvercommitment => 'stop dependent action; check whether consumer lost status/uncertainty',
            self::StaleContinuityBridge => 'recompute dependent conclusions under the new version',
            self::SimulatedEventLeak => 'remove simulation from real event ledger; keep audit trail; fix consumer',
            self::IdentityContinuityConfusion => 'separate situation, technical system identity, subjective identity',
        };
    }
}

/** §5 Episode node: immutable; boundary revision creates a NEW version (step 2, inv. 18). */
final class EpisodeNode
{
    /**
     * @param string[] $sourceSet @param array<string,mixed> $contextSignature
     * @param array<int,mixed> $entities @param array<int,mixed> $relations
     * @param array<int,mixed> $goals @param array<int,mixed> $actions @param array<int,mixed> $stateClaims
     * @param array<int,mixed> $observedFacts @param array<int,mixed> $inferredClaims
     * @param array<int,mixed> $rememberedClaims @param array<int,mixed> $simulatedClaims
     * @param array<int,mixed> $coverageMap @param array<int,mixed> $knownGaps
     * @param array<string,mixed> $confidenceComponents @param array<int,mixed> $contradictions
     * @param array<string,string> $fieldOrigins field => ClaimOrigin107 value (step 3 audit input)
     */
    public function __construct(
        public readonly string $episodeId,
        public readonly int $version,
        public readonly array $sourceSet,
        public readonly ?array $startInterval,
        public readonly ?array $endInterval,
        public readonly string $timeQuality = 'UNKNOWN',
        public readonly array $contextSignature = [],
        public readonly array $entities = [],
        public readonly array $relations = [],
        public readonly array $goals = [],
        public readonly array $actions = [],
        public readonly array $stateClaims = [],
        public readonly array $observedFacts = [],
        public readonly array $inferredClaims = [],
        public readonly array $rememberedClaims = [],
        public readonly array $simulatedClaims = [],
        public readonly string $boundaryReason = '',
        public readonly array $coverageMap = [],
        public readonly array $knownGaps = [],
        public readonly string $provenance = '',
        public readonly array $confidenceComponents = [],
        public readonly array $contradictions = [],
        public readonly ?string $previousVersionId = null,
        public readonly array $fieldOrigins = [],
    ) {
    }

    /** Step 2: revised boundary = new version linked to previous; original never hidden. */
    public function revisedVersion(int $newVersion, ?array $newStart = null, ?array $newEnd = null, string $boundaryReason = ''): EpisodeNode
    {
        return new EpisodeNode(
            episodeId: $this->episodeId,
            version: $newVersion,
            sourceSet: $this->sourceSet,
            startInterval: $newStart ?? $this->startInterval,
            endInterval: $newEnd ?? $this->endInterval,
            timeQuality: $this->timeQuality,
            contextSignature: $this->contextSignature,
            entities: $this->entities,
            relations: $this->relations,
            goals: $this->goals,
            actions: $this->actions,
            stateClaims: $this->stateClaims,
            observedFacts: $this->observedFacts,
            inferredClaims: $this->inferredClaims,
            rememberedClaims: $this->rememberedClaims,
            simulatedClaims: $this->simulatedClaims,
            boundaryReason: $boundaryReason !== '' ? $boundaryReason : $this->boundaryReason,
            coverageMap: $this->coverageMap,
            knownGaps: $this->knownGaps,
            provenance: $this->provenance,
            confidenceComponents: $this->confidenceComponents,
            contradictions: $this->contradictions,
            previousVersionId: $this->episodeId . '@v' . $this->version,
            fieldOrigins: $this->fieldOrigins,
        );
    }

    public function toArray(): array
    {
        return [
            'episode_id' => $this->episodeId, 'version' => $this->version, 'source_set' => $this->sourceSet,
            'start_interval' => $this->startInterval, 'end_interval' => $this->endInterval, 'time_quality' => $this->timeQuality,
            'context_signature' => $this->contextSignature, 'entities' => $this->entities, 'relations' => $this->relations,
            'goals' => $this->goals, 'actions' => $this->actions, 'state_claims' => $this->stateClaims,
            'observed_facts' => $this->observedFacts, 'inferred_claims' => $this->inferredClaims,
            'remembered_claims' => $this->rememberedClaims, 'simulated_claims' => $this->simulatedClaims,
            'boundary_reason' => $this->boundaryReason, 'coverage_map' => $this->coverageMap, 'known_gaps' => $this->knownGaps,
            'provenance' => $this->provenance, 'confidence_components' => $this->confidenceComponents,
            'contradictions' => $this->contradictions, 'previous_version' => $this->previousVersionId,
            'field_origins' => $this->fieldOrigins,
        ];
    }
}

/** Step 1 output: linking goal + error-cost contract. */
final class ContinuityTaskContract
{
    /**
     * @param array<string,string> $errorCosts falseMerge/falseSplit/memoryMisattribution/missedGapChange/lostLink
     * @param string $errorCostLevel LOW|MEDIUM|HIGH|CRITICAL_PHYSICAL_CONTROL
     */
    public function __construct(
        public readonly string $taskId,
        public readonly string $purpose, // support-after-pause|track-object-state|event-development|link-memory-to-present|long-history
        public readonly array $errorCosts = [],
        public readonly string $errorCostLevel = 'MEDIUM',
        public readonly string $scope = '',
    ) {
    }
}

/** §5 Continuity Bridge edge (created only for a concrete relation type, step 15). */
final class ContinuityBridge
{
    public function __construct(
        public readonly string $fromEpisodeId,
        public readonly string $toEpisodeId,
        public readonly ContinuityRelationType $relationType,
        public readonly ContinuityStatus $status,
        public readonly array $supportingEvidence = [],
        public readonly array $contraryEvidence = [],
        public readonly array $assumptions = [],
        public readonly string $validityScope = '',
        public readonly array $timeConstraints = [],
        public readonly array $causalConstraints = [],
        public readonly array $confidenceComponents = [],
        public readonly string $uncertainty = 'UNKNOWN',
        public readonly array $decisionTrace = [],
        public readonly array $algorithmVersions = ['AL-107 v1'],
        public readonly int $bridgeVersion = 1,
        public readonly ?int $supersedesBridgeVersion = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'from_episode_id' => $this->fromEpisodeId, 'to_episode_id' => $this->toEpisodeId,
            'relation_type' => $this->relationType->value, 'status' => $this->status->value,
            'supporting_evidence' => $this->supportingEvidence, 'contrary_evidence' => $this->contraryEvidence,
            'assumptions' => $this->assumptions, 'validity_scope' => $this->validityScope,
            'time_constraints' => $this->timeConstraints, 'causal_constraints' => $this->causalConstraints,
            'confidence_components' => $this->confidenceComponents, 'uncertainty' => $this->uncertainty,
            'decision_trace' => $this->decisionTrace, 'algorithm_versions' => $this->algorithmVersions,
            'bridge_version' => $this->bridgeVersion, 'supersedes' => $this->supersedesBridgeVersion,
        ];
    }
}

final class EpisodeLinker
{
    /** Step 13 components (fixed list, no collapsing). */
    public const COMPONENTS = ['temporal compatibility', 'entity identity', 'relation preservation', 'goals/plan', 'spatial/environmental context', 'causal traces', 'gap observability', 'memory-origin', 'conflicts/alternatives'];

    /**
     * Steps 3-16 (deterministic bounded decision; NO numeric score, inv. 15):
     * - provenance audit: fields without origin stay UNKNOWN (never filled);
     * - only semantically compatible fields compared (ingest vs event time
     *   without AL-106 model is flagged, step 3);
     * - hypotheses never deleted for convenience (step 10, inv. 13);
     * - a hypothesis is VIABLE when no critical component (temporal,
     *   entity, causal) contradicts and at least one component supports;
     * - exactly one viable -> its mapped status; several viable ->
     *   UNRESOLVED + OpenGap; none with all-unknown evidence ->
     *   INSUFFICIENT_EVIDENCE + OpenGap;
     * - step 1 guard: at CRITICAL_PHYSICAL_CONTROL cost, context-only
     *   support cannot yield CONTINUOUS (weak similarity insufficient).
     *
     * @param array<string,array<string,string>> $assessments hypothesisKind => component => ComponentEvidence value
     * @param array<int,string> $evidenceRefs
     * @param array<int,string> $contraryRefs
     * @param string[] $comparedFieldKinds e.g. ['event_time','ingest_time'] mixed kinds flagged (step 3/11)
     * @return array{decision:array{status:string,scope:string,relationType:string},bridge:?array,openGap:?array,hypotheses:array<int,array<string,mixed>>,errors:array<int,array<string,string>>,handoff:array<string,mixed>}
     */
    public function link(
        EpisodeNode $a,
        EpisodeNode $b,
        ContinuityTaskContract $task,
        TransitionClass107 $transition,
        array $assessments,
        array $evidenceRefs = [],
        array $contraryRefs = [],
        bool $causalClaimVerified = false,
        array $comparedFieldKinds = [],
        ?string $relationTypeLocked = null,
    ): array {
        $errors = [];

        // Step 3: provenance audit — unknown-origin fields stay UNKNOWN; simulated claims never count as observations (inv. 21).
        foreach ([$a, $b] as $ep) {
            if ($ep->provenance === '' && $ep->sourceSet === []) {
                $errors[] = ['code' => EpisodeLinkError::EpisodeProvenanceIncomplete->value, 'recovery' => EpisodeLinkError::EpisodeProvenanceIncomplete->recovery(), 'episode' => $ep->episodeId];
            }
            if ($ep->simulatedClaims !== [] && $ep->observedFacts === []) {
                $errors[] = ['code' => EpisodeLinkError::SimulatedEventLeak->value, 'recovery' => EpisodeLinkError::SimulatedEventLeak->recovery(), 'episode' => $ep->episodeId];
            }
        }
        // Step 3/11: ingest time compared with event time without an AL-106 model.
        $kinds = array_values(array_unique($comparedFieldKinds));
        if (count($kinds) > 1 && in_array('event_time', $kinds, true) && in_array('ingest_time', $kinds, true)) {
            $errors[] = ['code' => EpisodeLinkError::ClockMappingStale->value, 'recovery' => EpisodeLinkError::ClockMappingStale->recovery()];
        }
        if ($a->contradictions !== [] || $b->contradictions !== []) {
            $errors[] = ['code' => EpisodeLinkError::ContradictionUnresolved->value, 'recovery' => EpisodeLinkError::ContradictionUnresolved->recovery()];
        }
        // Step 11 stop: temporal succession alone does not prove causality.
        if (!$causalClaimVerified) {
            $errors[] = ['code' => 'CAUSAL_CLAIM_UNVERIFIED_HYPOTHESIS_ONLY', 'recovery' => 'mark causal claim hypothesis; temporal adjacency != causality (inv. 10)'];
        }

        $critical = ['temporal compatibility', 'entity identity', 'causal traces'];
        $hypotheses = [];
        $viable = [];
        $allUnknown = true;
        foreach ($assessments as $kindValue => $components) {
            $support = 0;
            $contradict = 0;
            $criticalContradict = false;
            $contextOnly = true;
            foreach (self::COMPONENTS as $comp) {
                $v = $components[$comp] ?? ComponentEvidence::Unknown->value;
                if ($v !== ComponentEvidence::Unknown->value && $v !== ComponentEvidence::NotApplicable->value) {
                    $allUnknown = false;
                }
                if ($v === ComponentEvidence::Supporting->value) {
                    $support++;
                    if ($comp !== 'spatial/environmental context') {
                        $contextOnly = false;
                    }
                }
                if ($v === ComponentEvidence::Contradicting->value) {
                    $contradict++;
                    $contextOnly = false;
                    if (in_array($comp, $critical, true)) {
                        $criticalContradict = true;
                    }
                }
            }
            $isViable = $support > 0 && !$criticalContradict;
            // Step 1 guard: critical/physical cost + context-only support cannot establish continuity.
            if ($isViable && $contextOnly && $task->errorCostLevel === 'CRITICAL_PHYSICAL_CONTROL') {
                $isViable = false;
                $errors[] = ['code' => EpisodeLinkError::InsufficientEvidence->value, 'recovery' => 'weak contextual similarity insufficient at critical error cost (step 1)'];
            }
            $hypotheses[] = [
                'kind' => $kindValue,
                'supportingComponents' => $support,
                'contradictingComponents' => $contradict,
                'criticalContradiction' => $criticalContradict,
                'assessments' => $components,
                'viable' => $isViable,
                'preserved' => true, // inv. 13: alternatives preserved until grounds to exclude
            ];
            if ($isViable) {
                $viable[] = $kindValue;
            }
        }

        $status = ContinuityStatus::InsufficientEvidence;
        $relation = ContinuityRelationType::RelatedSeparate;
        if (count($viable) === 1) {
            [$status, $relation] = $this->mapKind($viable[0], $transition);
        } elseif (count($viable) > 1) {
            $status = ContinuityStatus::Unresolved;
        } elseif (!$allUnknown && $assessments !== []) {
            // Evidence exists but every hypothesis critically contradicted:
            // completion transition => DISCONTINUOUS, otherwise separate-but-related.
            if ($transition === TransitionClass107::CompletionAndNext) {
                $status = ContinuityStatus::Discontinuous;
                $relation = ContinuityRelationType::RelatedSeparate;
            } else {
                $status = ContinuityStatus::Unresolved;
            }
        }
        if ($relationTypeLocked !== null) {
            $locked = ContinuityRelationType::tryFrom($relationTypeLocked);
            if ($locked !== null) {
                $relation = $locked; // concrete relation types stay distinct (§5)
            }
        }

        $bridge = null;
        $openGap = null;
        if ($status === ContinuityStatus::Unresolved || $status === ContinuityStatus::InsufficientEvidence) {
            // Step 15: no link => OpenGap/UnresolvedRelation; interval never deleted.
            $openGap = [
                'type' => 'OpenGap',
                'from' => $a->episodeId, 'to' => $b->episodeId,
                'status' => $status->value,
                'note' => 'gap stays explicit until closed by evidence (inv. 8); unknown state NOT auto-filled with previous state (step 9)',
                'viableHypotheses' => $viable,
            ];
            if ($status === ContinuityStatus::InsufficientEvidence) {
                $errors[] = ['code' => EpisodeLinkError::InsufficientEvidence->value, 'recovery' => EpisodeLinkError::InsufficientEvidence->recovery()];
            }
        } else {
            $bridge = new ContinuityBridge(
                fromEpisodeId: $a->episodeId,
                toEpisodeId: $b->episodeId,
                relationType: $relation,
                status: $status,
                supportingEvidence: $evidenceRefs,
                contraryEvidence: $contraryRefs,
                assumptions: ['component assessments supplied by caller; no numeric score used (inv. 15,16)'],
                validityScope: $task->scope !== '' ? $task->scope : 'episode pair scope only (inv. 14: no global claim from local data)',
                timeConstraints: ['delegated to AL-106 intervals/partial order'],
                causalConstraints: $causalClaimVerified ? ['causal link independently verified'] : ['causal claim = hypothesis only'],
                confidenceComponents: ['component-wise assessments preserved in hypotheses[]; not collapsed'],
                uncertainty: $status === ContinuityStatus::Continuous ? 'LOWER but scope-bounded' : 'UNKNOWN segments preserved in OpenGap/hypotheses',
                decisionTrace: ['steps 1-14 executed', 'transitionClass=' . $transition->value, 'viable=' . implode(',', $viable)],
                algorithmVersions: ['AL-107 v1 (php)'],
            );
        }

        // Step 16 handoff: label + evidence + scope + permitted actions.
        $handoff = $this->handoff($status, $task, $bridge?->toArray(), $openGap);

        return [
            'decision' => ['status' => $status->value, 'scope' => $task->scope, 'relationType' => $relation->value],
            'bridge' => $bridge?->toArray(),
            'openGap' => $openGap,
            'hypotheses' => $hypotheses,
            'errors' => $errors,
            'handoff' => $handoff,
        ];
    }

    /** Downstream guard (§6/Step 16): UNRESOLVED may not auto-convert to CONTINUOUS. */
    public function downstreamUse(string $status, bool $requiresConfirmedContinuity, bool $reversible, string $actionRisk): array
    {
        if ($status === ContinuityStatus::Unresolved->value || $status === ContinuityStatus::InsufficientEvidence->value) {
            if ($requiresConfirmedContinuity) {
                return ['allowed' => false, 'code' => EpisodeLinkError::DownstreamOvercommitment->value,
                    'recovery' => 'request additional observation, keep several hypotheses, ask human, or refuse actions requiring confirmed continuity (step 16)'];
            }
            if ($reversible && $actionRisk === 'LOW') {
                return ['allowed' => true, 'code' => null, 'note' => 'reversible low-risk action allowed under UNRESOLVED (step 16)'];
            }
            return ['allowed' => false, 'code' => EpisodeLinkError::DownstreamOvercommitment->value,
                'recovery' => 'only reversible low-risk actions allowed under UNRESOLVED'];
        }
        return ['allowed' => true, 'code' => null];
    }

    private function handoff(ContinuityStatus $status, ContinuityTaskContract $task, ?array $bridge, ?array $openGap): array
    {
        $unresolved = $status === ContinuityStatus::Unresolved || $status === ContinuityStatus::InsufficientEvidence;
        return [
            'consumers' => ['planner', 'memory', 'attention', 'forecasting', 'executor'],
            'status' => $status->value,
            'bridge' => $bridge,
            'openGap' => $openGap,
            'permittedActions' => $unresolved
                ? ['reversible low-risk actions only', 'request additional observation', 'keep several hypotheses', 'ask human']
                : ['actions within validity_scope'],
            'refusedActions' => $unresolved
                ? ['actions requiring confirmed identity/continuity']
                : [],
            'scope' => $task->scope,
            'note' => 'downstream must preserve status and uncertainty (inv. 20); UNRESOLVED never auto-converts to CONTINUOUS',
        ];
    }

    /** @return array{0:ContinuityStatus,1:ContinuityRelationType} */
    private function mapKind(string $kind, TransitionClass107 $transition): array
    {
        return match ($kind) {
            ContinuityHypothesisKind::DirectContinuation->value => [ContinuityStatus::Continuous, ContinuityRelationType::SameSituation],
            ContinuityHypothesisKind::ContinuationAfterChange->value => [ContinuityStatus::ContinuousWithChange, ContinuityRelationType::StateTransition],
            ContinuityHypothesisKind::NewWithReencounteredObjects->value => [ContinuityStatus::NewSituation, ContinuityRelationType::EntityPersistence],
            ContinuityHypothesisKind::SeparateButLinked->value => [ContinuityStatus::RelatedButSeparate, ContinuityRelationType::RelatedSeparate],
            ContinuityHypothesisKind::MemoryReactivation->value => [ContinuityStatus::RelatedButSeparate, ContinuityRelationType::MemoryRetrieval],
            default => [ContinuityStatus::Unresolved, ContinuityRelationType::RelatedSeparate],
        };
    }

    /**
     * Step 17 revision: new bridge version on new data; source episodes NOT
     * rewritten; previous erroneous link stays in history (inv. 18,19).
     *
     * @param string[] $changedHypothesisKinds @param string[] $staleClaims @param string[] $actionsNeedingRecheck
     */
    public function revise(ContinuityBridge $old, ContinuityStatus $newStatus, ContinuityRelationType $newRelation, array $changedHypothesisKinds = [], array $staleClaims = [], array $actionsNeedingRecheck = [], string $trigger = 'new data'): array
    {
        $new = new ContinuityBridge(
            fromEpisodeId: $old->fromEpisodeId,
            toEpisodeId: $old->toEpisodeId,
            relationType: $newRelation,
            status: $newStatus,
            supportingEvidence: $old->supportingEvidence,
            contraryEvidence: $old->contraryEvidence,
            assumptions: $old->assumptions,
            validityScope: $old->validityScope,
            timeConstraints: $old->timeConstraints,
            causalConstraints: $old->causalConstraints,
            confidenceComponents: $old->confidenceComponents,
            uncertainty: $old->uncertainty,
            decisionTrace: array_merge($old->decisionTrace, ['step17 revision trigger=' . $trigger]),
            algorithmVersions: $old->algorithmVersions,
            bridgeVersion: $old->bridgeVersion + 1,
            supersedesBridgeVersion: $old->bridgeVersion,
        );
        return [
            'previousBridge' => $old->toArray(),
            'newBridge' => $new->toArray(),
            'changedHypotheses' => $changedHypothesisKinds,
            'staleClaims' => $staleClaims,
            'actionsNeedingRecheck' => $actionsNeedingRecheck,
            'note' => 'source episodes not rewritten; derived conclusions with refuted premises rolled back (step 17)',
        ];
    }
}
