# AL-AR04-551 — Multimodal Perception and Attention Invariants

**Статус:** L1 documentary invariants; runtime enforcement не заявляется.

- **INV-551-001** [Signal integrity and provenance] Every percept has a stable identifier.
- **INV-551-002** [Signal integrity and provenance] Every percept links to its source signal or source record.
- **INV-551-003** [Signal integrity and provenance] Native modality is explicit.
- **INV-551-004** [Signal integrity and provenance] Source modality is not inferred solely from payload shape.
- **INV-551-005** [Signal integrity and provenance] Original payload remains addressable subject to retention policy.
- **INV-551-006** [Signal integrity and provenance] Every transformation records method and version.
- **INV-551-007** [Signal integrity and provenance] Every transformation preserves parent provenance.
- **INV-551-008** [Signal integrity and provenance] Signal acquisition time is recorded when known.
- **INV-551-009** [Signal integrity and provenance] Processing time is distinct from acquisition time.
- **INV-551-010** [Signal integrity and provenance] Clock uncertainty is explicit.
- **INV-551-011** [Signal integrity and provenance] Missing timestamp remains unknown.
- **INV-551-012** [Signal integrity and provenance] Sampling rate is represented where applicable.
- **INV-551-013** [Signal integrity and provenance] Spatial frame is explicit where applicable.
- **INV-551-014** [Signal integrity and provenance] Coordinate transform is versioned.
- **INV-551-015** [Signal integrity and provenance] Calibration uncertainty is retained.
- **INV-551-016** [Signal integrity and provenance] Sensor identity is distinct from observed object identity.
- **INV-551-017** [Signal integrity and provenance] Sensor status is represented separately from measured value.
- **INV-551-018** [Signal integrity and provenance] Unavailable channel is not represented as zero.
- **INV-551-019** [Signal integrity and provenance] Corrupted payload is not treated as valid evidence.
- **INV-551-020** [Signal integrity and provenance] Quality metadata accompanies extracted features.
- **INV-551-021** [Signal integrity and provenance] Quality assessment is modality-specific.
- **INV-551-022** [Signal integrity and provenance] Privacy classification accompanies sensitive percepts.
- **INV-551-023** [Signal integrity and provenance] Purpose limitation applies to active and passive sensing.
- **INV-551-024** [Signal integrity and provenance] Untrusted payload cannot modify system policy.
- **INV-551-025** [Signal integrity and provenance] Signal integrity failure is visible and auditable.
- **INV-551-026** [Cross-modal alignment and fusion] Cross-modal fusion records all contributing percepts.
- **INV-551-027** [Cross-modal alignment and fusion] Fusion records temporal alignment method.
- **INV-551-028** [Cross-modal alignment and fusion] Fusion records spatial alignment method where relevant.
- **INV-551-029** [Cross-modal alignment and fusion] Fusion accounts for modality-specific latency.
- **INV-551-030** [Cross-modal alignment and fusion] Fusion accounts for sampling-rate mismatch.
- **INV-551-031** [Cross-modal alignment and fusion] Fusion accounts for clock skew.
- **INV-551-032** [Cross-modal alignment and fusion] Fusion does not assume simultaneous acquisition without evidence.
- **INV-551-033** [Cross-modal alignment and fusion] Fusion records dependence between channels.
- **INV-551-034** [Cross-modal alignment and fusion] Correlated channels do not count as independent corroboration.
- **INV-551-035** [Cross-modal alignment and fusion] Repeated encodings of one source do not multiply evidence.
- **INV-551-036** [Cross-modal alignment and fusion] Fusion weights include quality and calibration evidence.
- **INV-551-037** [Cross-modal alignment and fusion] Fusion method is versioned.
- **INV-551-038** [Cross-modal alignment and fusion] Fusion retains modality-specific evidence references.
- **INV-551-039** [Cross-modal alignment and fusion] Conflicting modalities remain separately inspectable.
- **INV-551-040** [Cross-modal alignment and fusion] Conflict is not hidden by averaging incompatible values.
- **INV-551-041** [Cross-modal alignment and fusion] Entity correspondence has confidence and method.
- **INV-551-042** [Cross-modal alignment and fusion] Ambiguous correspondence remains unresolved.
- **INV-551-043** [Cross-modal alignment and fusion] Cross-modal identity does not silently merge canonical entities.
- **INV-551-044** [Cross-modal alignment and fusion] Temporal mismatch blocks inappropriate fusion.
- **INV-551-045** [Cross-modal alignment and fusion] Missing modality is represented as missingness.
- **INV-551-046** [Cross-modal alignment and fusion] Fusion uncertainty propagates to the resulting percept.
- **INV-551-047** [Cross-modal alignment and fusion] Fusion distinguishes agreement from independent confirmation.
- **INV-551-048** [Cross-modal alignment and fusion] Fusion supports partial results when one channel fails.
- **INV-551-049** [Cross-modal alignment and fusion] Fusion preserves alternative scene interpretations.
- **INV-551-050** [Cross-modal alignment and fusion] Fusion result is reproducible where feasible.
- **INV-551-051** [Perceptual hierarchy and scene representation] Signal is distinct from feature.
- **INV-551-052** [Perceptual hierarchy and scene representation] Feature is distinct from percept.
- **INV-551-053** [Perceptual hierarchy and scene representation] Percept is distinct from world fact.
- **INV-551-054** [Perceptual hierarchy and scene representation] Recognition is distinct from causal explanation.
- **INV-551-055** [Perceptual hierarchy and scene representation] Scene representation has a reference time.
- **INV-551-056** [Perceptual hierarchy and scene representation] Scene representation has a spatial frame.
- **INV-551-057** [Perceptual hierarchy and scene representation] Objects have track identity separate from canonical entity identity.
- **INV-551-058** [Perceptual hierarchy and scene representation] Track identity can be uncertain.
- **INV-551-059** [Perceptual hierarchy and scene representation] Object permanence is a hypothesis under occlusion.
- **INV-551-060** [Perceptual hierarchy and scene representation] Occlusion is explicitly represented.
- **INV-551-061** [Perceptual hierarchy and scene representation] Out-of-field regions are not treated as observed empty space.
- **INV-551-062** [Perceptual hierarchy and scene representation] Scene relations retain evidence provenance.
- **INV-551-063** [Perceptual hierarchy and scene representation] Action recognition includes temporal extent.
- **INV-551-064** [Perceptual hierarchy and scene representation] Event boundaries have uncertainty where applicable.
- **INV-551-065** [Perceptual hierarchy and scene representation] Scene updates preserve prior versions.
- **INV-551-066** [Perceptual hierarchy and scene representation] Change detection compares compatible scene states.
- **INV-551-067** [Perceptual hierarchy and scene representation] Novelty is distinct from threat classification.
- **INV-551-068** [Perceptual hierarchy and scene representation] Unexpected input does not imply malicious intent.
- **INV-551-069** [Perceptual hierarchy and scene representation] Segmentation uncertainty propagates to object properties.
- **INV-551-070** [Perceptual hierarchy and scene representation] Multi-scale representations retain coordinate alignment.
- **INV-551-071** [Perceptual hierarchy and scene representation] High-resolution crops reference original frame coordinates.
- **INV-551-072** [Perceptual hierarchy and scene representation] Scene summaries do not replace underlying evidence.
- **INV-551-073** [Perceptual hierarchy and scene representation] Unobserved regions remain unknown.
- **INV-551-074** [Perceptual hierarchy and scene representation] Contradictory scene parses remain available.
- **INV-551-075** [Perceptual hierarchy and scene representation] Perceptual reconstruction labels inferred components.
- **INV-551-076** [Attention state and control] Attention state has a timestamp.
- **INV-551-077** [Attention state and control] Attention state identifies current focus.
- **INV-551-078** [Attention state and control] Attention state records selection rationale.
- **INV-551-079** [Attention state and control] Attention candidates are ranked by declared criteria.
- **INV-551-080** [Attention state and control] Goal relevance is distinct from raw salience.
- **INV-551-081** [Attention state and control] Unexpectedness is distinct from importance.
- **INV-551-082** [Attention state and control] Risk relevance is evidence-based and context-specific.
- **INV-551-083** [Attention state and control] Attention selection observes authorization boundaries.
- **INV-551-084** [Attention state and control] Attention allocation is resource-bounded.
- **INV-551-085** [Attention state and control] Compute budget is explicit where controlled.
- **INV-551-086** [Attention state and control] Sensor bandwidth constraints are represented.
- **INV-551-087** [Attention state and control] Attention switching has measurable cost.
- **INV-551-088** [Attention state and control] Switching policy uses declared thresholds.
- **INV-551-089** [Attention state and control] Hysteresis prevents unstable rapid switching.
- **INV-551-090** [Attention state and control] Minimum dwell time is configurable by task class.
- **INV-551-091** [Attention state and control] Urgent event can interrupt focus only under declared policy.
- **INV-551-092** [Attention state and control] Background monitoring scope is explicit.
- **INV-551-093** [Attention state and control] Attentional blindness risk is represented.
- **INV-551-094** [Attention state and control] Focus changes preserve previous focus history.
- **INV-551-095** [Attention state and control] Focus does not delete unattended evidence.
- **INV-551-096** [Attention state and control] Multi-task attention exposes unresolved competition.
- **INV-551-097** [Attention state and control] Attention policy is versioned.
- **INV-551-098** [Attention state and control] Attention can abstain when candidates are indistinguishable.
- **INV-551-099** [Attention state and control] Attention priority cannot grant external action permission.
- **INV-551-100** [Attention state and control] Attention state is recoverable after interruption.
- **INV-551-101** [Active observation and information value] Every active observation proposal states its question.
- **INV-551-102** [Active observation and information value] Proposal identifies competing hypotheses it may distinguish.
- **INV-551-103** [Active observation and information value] Expected information gain states its assumptions.
- **INV-551-104** [Active observation and information value] Information gain is not treated as guaranteed outcome.
- **INV-551-105** [Active observation and information value] Proposal includes expected latency.
- **INV-551-106** [Active observation and information value] Proposal includes compute and energy cost where relevant.
- **INV-551-107** [Active observation and information value] Proposal includes privacy implications.
- **INV-551-108** [Active observation and information value] Proposal includes physical and operational risk.
- **INV-551-109** [Active observation and information value] Proposal identifies required sensor capability.
- **INV-551-110** [Active observation and information value] Proposal identifies authorization requirements.
- **INV-551-111** [Active observation and information value] Proposal distinguishes passive reading from active acquisition.
- **INV-551-112** [Active observation and information value] Sensor activation requires authorization.
- **INV-551-113** [Active observation and information value] Physical repositioning is a plan, not an implicit action.
- **INV-551-114** [Active observation and information value] Active observation obeys data minimization.
- **INV-551-115** [Active observation and information value] Unnecessary collection is rejected.
- **INV-551-116** [Active observation and information value] Observation budget is bounded.
- **INV-551-117** [Active observation and information value] Repeated low-value observations are detected.
- **INV-551-118** [Active observation and information value] Observation stopping criteria are explicit.
- **INV-551-119** [Active observation and information value] Value of information is task-dependent.
- **INV-551-120** [Active observation and information value] Information gain is not the only selection criterion.
- **INV-551-121** [Active observation and information value] Safety and privacy constraints dominate utility optimization.
- **INV-551-122** [Active observation and information value] Unavailable sensor is not simulated as real evidence.
- **INV-551-123** [Active observation and information value] Failed acquisition is recorded as failure, not negative evidence.
- **INV-551-124** [Active observation and information value] Acquisition result links to the proposal that motivated it.
- **INV-551-125** [Active observation and information value] Active observation cannot self-grant new permissions.
- **INV-551-126** [Uncertainty, disagreement and missingness] Sensor noise is distinct from model uncertainty.
- **INV-551-127** [Uncertainty, disagreement and missingness] Recognition uncertainty is distinct from localization uncertainty.
- **INV-551-128** [Uncertainty, disagreement and missingness] Temporal alignment uncertainty is explicit.
- **INV-551-129** [Uncertainty, disagreement and missingness] Spatial registration uncertainty is explicit.
- **INV-551-130** [Uncertainty, disagreement and missingness] Cross-modal correspondence uncertainty is explicit.
- **INV-551-131** [Uncertainty, disagreement and missingness] Aleatoric and epistemic uncertainty are distinguished where supported.
- **INV-551-132** [Uncertainty, disagreement and missingness] Confidence scores have an empirical interpretation or are labelled heuristic.
- **INV-551-133** [Uncertainty, disagreement and missingness] Missing modality is distinct from negative observation.
- **INV-551-134** [Uncertainty, disagreement and missingness] Degraded modality reduces confidence where material.
- **INV-551-135** [Uncertainty, disagreement and missingness] Conflicting modalities are not silently resolved.
- **INV-551-136** [Uncertainty, disagreement and missingness] Alternative percept hypotheses remain available.
- **INV-551-137** [Uncertainty, disagreement and missingness] Unknown object identity remains unknown.
- **INV-551-138** [Uncertainty, disagreement and missingness] Occlusion does not imply object disappearance.
- **INV-551-139** [Uncertainty, disagreement and missingness] No detection does not imply absence unless detection power is adequate.
- **INV-551-140** [Uncertainty, disagreement and missingness] Calibration status is recorded for relevant sensors.
- **INV-551-141** [Uncertainty, disagreement and missingness] Calibration drift triggers review.
- **INV-551-142** [Uncertainty, disagreement and missingness] Uncertainty is propagated into AL-550 belief updates.
- **INV-551-143** [Uncertainty, disagreement and missingness] Uncertainty is propagated into AL-549 plans.
- **INV-551-144** [Uncertainty, disagreement and missingness] Uncertainty is exposed in explanations.
- **INV-551-145** [Uncertainty, disagreement and missingness] Abstention is allowed when perceptual evidence is inadequate.
- **INV-551-146** [Uncertainty, disagreement and missingness] False positive and false negative costs are task-specific.
- **INV-551-147** [Uncertainty, disagreement and missingness] Out-of-distribution sensory input is flagged.
- **INV-551-148** [Uncertainty, disagreement and missingness] Perceptual model limits are visible.
- **INV-551-149** [Uncertainty, disagreement and missingness] Human correction preserves original percept and rationale.
- **INV-551-150** [Uncertainty, disagreement and missingness] Uncertainty changes are versioned.
- **INV-551-151** [Integration, memory and temporal continuity] AL-538 remains canonical owner of persistent entities and memories.
- **INV-551-152** [Integration, memory and temporal continuity] AL-545 remains owner of shared cognitive workspace.
- **INV-551-153** [Integration, memory and temporal continuity] AL-546 remains owner of continuity and recovery.
- **INV-551-154** [Integration, memory and temporal continuity] AL-550 remains owner of world-model synchronization specification.
- **INV-551-155** [Integration, memory and temporal continuity] AL-535 supplies uncertainty contracts.
- **INV-551-156** [Integration, memory and temporal continuity] AL-547 supplies capability and limitation evidence.
- **INV-551-157** [Integration, memory and temporal continuity] AL-548 supplies goal and action governance.
- **INV-551-158** [Integration, memory and temporal continuity] AL-549 consumes scene and attention context for planning.
- **INV-551-159** [Integration, memory and temporal continuity] AL-543 remains executive control owner.
- **INV-551-160** [Integration, memory and temporal continuity] AL-544 receives perceptual anomalies and conflicts.
- **INV-551-161** [Integration, memory and temporal continuity] AL-528 governs learning and model updates.
- **INV-551-162** [Integration, memory and temporal continuity] AL-551 does not create a duplicate ontology.
- **INV-551-163** [Integration, memory and temporal continuity] AL-551 does not create a separate memory store.
- **INV-551-164** [Integration, memory and temporal continuity] Percept references are versioned.
- **INV-551-165** [Integration, memory and temporal continuity] Percept-to-belief lineage is reconstructable.
- **INV-551-166** [Integration, memory and temporal continuity] Scene event and world fact remain distinct.
- **INV-551-167** [Integration, memory and temporal continuity] Predicted sensory input is labelled simulated.
- **INV-551-168** [Integration, memory and temporal continuity] Imagination is not stored as external observation.
- **INV-551-169** [Integration, memory and temporal continuity] Attention history is recoverable with its evidence.
- **INV-551-170** [Integration, memory and temporal continuity] Stale tracks are not represented as current without qualification.
- **INV-551-171** [Integration, memory and temporal continuity] Recovery detects gaps in sensor event streams.
- **INV-551-172** [Integration, memory and temporal continuity] Recovery preserves raw signal references subject to policy.
- **INV-551-173** [Integration, memory and temporal continuity] Cross-component updates have explicit consistency boundaries.
- **INV-551-174** [Integration, memory and temporal continuity] Percept publication is idempotent.
- **INV-551-175** [Integration, memory and temporal continuity] Shared modality semantics remain consistent.
- **INV-551-176** [Governance, robustness and evaluation] External sensing requires appropriate authorization.
- **INV-551-177** [Governance, robustness and evaluation] Private data collection is purpose-limited.
- **INV-551-178** [Governance, robustness and evaluation] Data minimization applies to every modality.
- **INV-551-179** [Governance, robustness and evaluation] Sensitive signal payloads are not duplicated unnecessarily.
- **INV-551-180** [Governance, robustness and evaluation] Untrusted media content is treated as data.
- **INV-551-181** [Governance, robustness and evaluation] Prompt-like content inside a signal has no policy authority.
- **INV-551-182** [Governance, robustness and evaluation] Biometric inference follows applicable restrictions and policy.
- **INV-551-183** [Governance, robustness and evaluation] Sensor activation has a safe failure state.
- **INV-551-184** [Governance, robustness and evaluation] Physical movement is not triggered by perceptual priority alone.
- **INV-551-185** [Governance, robustness and evaluation] High-impact perceptual conclusions expose evidence.
- **INV-551-186** [Governance, robustness and evaluation] Evaluation covers each supported modality separately.
- **INV-551-187** [Governance, robustness and evaluation] Evaluation covers cross-modal alignment error.
- **INV-551-188** [Governance, robustness and evaluation] Evaluation includes missing and degraded channels.
- **INV-551-189** [Governance, robustness and evaluation] Evaluation includes adversarial and corrupted inputs.
- **INV-551-190** [Governance, robustness and evaluation] Evaluation includes occlusion and viewpoint change.
- **INV-551-191** [Governance, robustness and evaluation] Evaluation includes temporal desynchronization.
- **INV-551-192** [Governance, robustness and evaluation] Evaluation includes domain shift.
- **INV-551-193** [Governance, robustness and evaluation] Evaluation measures calibration and selective risk.
- **INV-551-194** [Governance, robustness and evaluation] Evaluation distinguishes synthetic from real-world data.
- **INV-551-195** [Governance, robustness and evaluation] Evaluation includes false alarms and missed events.
- **INV-551-196** [Governance, robustness and evaluation] Evaluation tests attention switching stability.
- **INV-551-197** [Governance, robustness and evaluation] Evaluation tests information-gain ranking against outcomes.
- **INV-551-198** [Governance, robustness and evaluation] Evaluation tests recovery from interrupted streams.
- **INV-551-199** [Governance, robustness and evaluation] Failure cases remain available for regression.
- **INV-551-200** [Governance, robustness and evaluation] Perception capability does not imply consciousness.

## Read-only views

| View | Назначение |
|---|---|
| signal_provenance_view | native signal references, sensor/source identity, acquisition time, transforms and retention status |
| modality_quality_view | per-channel quality, calibration, noise, missingness and degradation |
| temporal_spatial_alignment_view | clock offsets, event-time alignment, coordinate frames and registration uncertainty |
| cross_modal_correspondence_view | candidate object/event matches across modalities and confidence |
| percept_hypothesis_view | alternative interpretations, supporting signals and unresolved ambiguity |
| scene_graph_snapshot_view | time-indexed objects, tracks, relations, actions, occlusions and blind spots |
| object_track_continuity_view | track identities, re-identification candidates, gaps and occlusion hypotheses |
| cross_modal_conflict_view | incompatible signals, source dependencies and reconciliation status |
| attention_candidate_view | candidate foci, salience, goal relevance, uncertainty and rationale |
| attention_state_history_view | current/previous focus, switching events, dwell time and interruption causes |
| attentional_blindspot_view | unattended regions, competing tasks and missed-observation risk |
| active_observation_proposal_view | information question, expected gain, cost, risk and authorization |
| sensor_availability_view | available/degraded/unavailable channels and capability constraints |
| perceptual_uncertainty_view | noise, recognition, localization, alignment and model uncertainty |
| perception_lineage_audit_view | signal-to-feature-to-percept-to-belief trace and loss accounting |
