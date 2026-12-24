# AL-AR04-436 — Cognitive Integration, Meaning Construction & Unified Understanding

**Version:** 1.0 · **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Base context:** AL-AR04-435 epistemic self-state (PR #199, unmerged at specification time); AL-AR04-434 homeostatic state (PR #197, unmerged at specification time).  
**Related owners:** AL-AR04-073 unified cognitive runtime; AL-AR04-103 language grounding and shared reference; AL-AR04-113 cognitive state and World Model synchronization; AL-AR04-114/115 perception and multimodal binding; AL-AR04-116 entity persistence; AL-AR04-117 associative relations; AL-AR04-118 retrieval; AL-AR04-119 chunking; AL-AR04-120 typed binding and invariants; AL-AR04-121 skill composition; AL-AR04-122–129 causal/algorithmic synthesis and search; AL-AR04-179 categorization and relational learning; AL-AR04-180 structural analogy; AL-AR04-247–250 internal models, experiments and transfer; AL-AR04-434/435.

## 1. Purpose

AL-436 specifies how one unified cognitive system constructs, maintains, tests and revises a coherent meaning-bearing interpretation from distributed information. It addresses the transition from separately represented entities, properties, events, relations, memories, observations, language expressions, models and rules to a task-relevant integrated understanding.

The central question is not merely "which records are connected?" but:

- What situation, mechanism, concept or process do these records jointly describe?
- Which relations make the parts meaningful in this particular context?
- What is the whole, and which parts are essential, optional, uncertain or irrelevant?
- Which meanings are invariant across paraphrases, modalities and representational forms?
- Which details change the interpretation, causal structure, constraints or expected outcome?
- What is missing for a coherent account?
- Can the integrated representation explain observations, support predictions, answer counterfactual questions and guide a new task?
- What evidence would force a revision of the current whole?

The result is a **versioned, scoped, evidence-linked integration product** assembled from canonical owners. It is not a second knowledge base, a duplicate World Model, a hidden embedding vector declared to be meaning, or a claim of human-like subjective experience.

## 2. Normative architectural principles

1. **One cognitive identity.** Integration is performed by the same Cognitive Identity and shared Working State defined by AL-AR04-073 and the unified-mind constitution. Functional procedures are not independent minds or autonomous internal agents.
2. **No duplicate canonical stores.** Entity identity, semantic records, episodic memory, evidence, causal models, event records and world-state facts remain owned by their existing subsystems. AL-436 stores integration episodes, references, mappings, coverage and derived snapshots only where no canonical owner exists.
3. **Meaning is relational and contextual.** A concept or statement is interpreted through entities, relations, roles, constraints, temporal context, goals, perspective and intended use—not through lexical similarity alone.
4. **Integration is typed.** Similarity, association, identity, part-whole, causal dependency, temporal succession, functional role, analogy, entailment and contradiction are different relation types. One cannot silently substitute for another.
5. **Whole and parts constrain one another.** The current whole guides interpretation of parts; verified details can revise the whole. This is iterative constraint propagation, not an irreversible one-way pipeline.
6. **Multiple scales coexist.** Word/feature, concept, relation, proposition, event, mechanism, system, domain and task levels can be represented concurrently. A coarse representation must not erase a detail required by the task.
7. **Context selects relevance, not truth.** Goals and context guide which knowledge is activated; they do not alter evidence status or make inconvenient facts disappear.
8. **Multimodal convergence is not forced identity.** Text, image, sound, sensor and action records may refer to one object/event, but correspondence must be supported and uncertainty retained.
9. **Integration preserves disagreement.** Incompatible sources or models remain explicit alternatives until discriminating evidence or an authorized rule resolves them.
10. **Explanatory success is not truth proof.** A coherent model can be wrong, underdetermined or overfit. Evidence, uncertainty and falsification obligations remain attached.
11. **Understanding is operationally tested.** A claim of understanding requires specified tests such as reconstruction, role identification, consequences, counterexamples, boundary changes, novel examples and transfer. Fluent explanation alone is insufficient.
12. **No unsupported self-modification.** Integration may propose new relations, abstractions, schemas or revisions. Promotion into canonical memory, ontology, policy or executable procedure follows existing approval and evidence governance.

## 3. Scope and ownership boundaries

AL-436 owns orchestration of *meaning construction across existing representations*: task-conditioned assembly, relation-role alignment, compositional interpretation, coherence diagnostics, whole-part revision, abstraction selection and integration validation.

| Existing owner | Retained responsibility | AL-436 may |
|---|---|---|
| AL-073 / unified constitution | one identity, runtime, shared state and memory contracts | invoke functions within same identity and state |
| AL-103 | language interpretation, grounding, shared reference and meaning negotiation | consume grounded references and unresolved semantic slots |
| AL-113 | cognitive state and World Model synchronization | request read-only snapshots and submit validated update proposals |
| AL-114/115 | perceptual processing, modality correspondence and source segregation | consume perceptual candidates and correspondence uncertainty |
| AL-116 | persistent entity correspondence across observation gaps | reference stable entity IDs; never recreate identity tracking |
| AL-117/118/119 | associative discovery, cue retrieval and chunk formation | request candidate relations/memories; validate task relevance |
| AL-120 | typed slots, invariants and constraint-preserving instantiation | use typed bindings and report violated constraints |
| AL-121 | skill composition and execution-contract verification | create semantic preconditions for a composition; not execute it |
| AL-179/180 | categorization, relational learning and structural analogy | consume category/analogy candidates; request validation |
| AL-095/100/247–250 and causal owners | prediction, causal mechanisms, counterfactuals, experiment design and transfer | request model-based consequences and retain their scope |
| AL-435 | epistemic state, provenance, competence and understanding assessment | bind each integrated claim and gap to epistemic assessment |
| AL-105/107 | metacognitive control, uncertainty and epistemic risk | request control/uncertainty evaluation; no duplicate estimators |
| AL-419/420/434 | attention, arbitration, orchestration and resource homeostasis | submit bounded priority/work requests; no scheduler or telemetry duplicate |
| AL-416/417/386 | planning authorization, outcome verification and operational risk | provide semantic preconditions and escalate; no execution authority |

If an owner is unavailable, AL-436 marks the relevant component UNKNOWN, UNASSESSED, UNAVAILABLE or BLOCKED according to AL-435. It must not synthesize a replacement owner silently.

## 4. Core distinctions

- **Co-occurrence:** two items appeared together. This does not establish a semantic, causal or functional relation.
- **Association:** a learned or observed link that can aid retrieval. It does not by itself establish identity, causation or entailment.
- **Similarity:** shared features under a declared comparison. Similarity does not prove same category or role.
- **Identity/correspondence:** two records refer to one entity/event under an authorized correspondence assessment.
- **Composition:** parts combine under a rule/structure to form a larger representation.
- **Part-whole:** a component belongs to an organized whole; mere spatial proximity is insufficient.
- **Functional relation:** an element contributes to a role or outcome under specified conditions.
- **Causal relation:** a cause-effect claim supported by the causal-model owner; temporal order or correlation alone is insufficient.
- **Analogy:** a mapping between relational structures with explicit correspondences and disanalogies; surface resemblance is insufficient.
- **Logical entailment:** a conclusion follows under declared semantics and premises; semantic plausibility is not proof.
- **Contextual relevance:** a record matters for a task or situation; relevance does not increase truth.
- **Coherence:** a representation satisfies specified compatibility and explanatory constraints; coherence does not prove that the representation is true.
- **Understanding:** a tested ability to reconstruct, use, challenge and transfer a representation within explicit boundaries; it is not inferred from wording fluency alone.

## 5. Canonical integration model

AL-436 does not establish a second world model. It defines a versioned **Integration Episode** containing references to canonical records and the transformations that assembled a task-specific whole.

### 5.1 IntegrationEpisode
episode_id; cognitive_identity_ref; task_contract_ref; shared_state_revision; context_snapshot_ref; goal_ref; perspective_ref; time_window; input_record_refs; requested_integration_level; integration_policy_ref; created_at; status; supersedes_episode_ref.

### 5.2 MeaningUnitBinding
binding_id; episode_id; source_record_ref; source_revision_ref; canonical_entity_or_concept_ref; expression_span_or_feature_ref; modality; semantic_role; scope; correspondence_status; evidence_ref; ambiguity_set_ref; binding_revision. A binding can remain unresolved; the episode must not force a unique referent.

### 5.3 TypedRelationCandidate
relation_candidate_id; subject_ref; predicate_type; object_ref; arguments; polarity; modality; temporal_scope; condition_set; source_refs; provenance_refs; origin_owner; candidate_status; validation_result; confidence_metadata_ref. Predicate types must come from registered typed vocabularies; free-text predicates require a mapping proposal.

### 5.4 ContextFrame
context_frame_id; episode_id; task; domain; location; time; participants; object_state; active_constraints; goal; perspective; discourse_history_ref; environment_snapshot_ref; known_unknowns; frame_revision. Missing fields are explicit, not defaulted to facts.

### 5.5 SemanticComposition
composition_id; episode_id; component_refs; composition_operator_ref; ordered_roles; constraints; intermediate_structure_ref; alternative_compositions; source_lineage; validity_scope; status. Composition operators declare arity, input types, output type, order sensitivity and failure conditions.

### 5.6 IntegratedSituationModel
situation_model_id; episode_id; entity_refs; event_refs; state_refs; relation_refs; causal_model_refs; temporal_structure_ref; spatial_structure_ref; functional_roles; constraints; competing_interpretations; predicted_observables; evidence_bindings; completeness_vector; validity_scope; model_revision. This is a task-scoped assembled view; canonical world-state facts remain in AL-113 and owners.

### 5.7 MeaningInvariant
meaning_invariant_id; source_expression_or_model_refs; transformation_family; preserved_semantic_features; permitted_variation; forbidden_change; test_protocol_ref; evidence_ref; scope; status. Invariance must be empirically or formally tested, not presumed.

### 5.8 IntegrationGap
gap_id; episode_id; missing_component; gap_type; affected_interpretations; detection_method; expected_impact; possible_owner; candidate_resolution_requests; stop_condition; status. Types include missing referent, missing role, missing relation, unknown condition, temporal discontinuity, incompatible scale, unbound modality, missing mechanism, missing context, unresolved ambiguity and model conflict.

### 5.9 CoherenceAssessment
assessment_id; episode_id; dimension_results; violated_constraints; unsupported_links; unexplained_records; contradictions; alternative_models; evaluator_ref; protocol_ref; evidence_refs; limitations; verdict; revision_ref. Coherence dimensions are reported separately and never collapsed into a universal scalar.

### 5.10 IntegrationRevision
revision_id; episode_id; previous_model_revision; changed_bindings; changed_relations; changed_context; changed_composition; trigger_evidence_refs; reason; downstream_impact_refs; revalidation_obligations; created_at. Prior model states remain reconstructable.

### 5.11 UnderstandingTestRecord
test_id; episode_id; tested_capability; task_fixture_ref; expected_structure_or_criteria; observed_response_ref; error_localization; scope; evaluator; result; limitations. The record supplements AL-435's UnderstandingProfile; it does not duplicate its canonical profile.

## 6. Meaning construction dimensions

Every integration episode declares which dimensions are required and which are not applicable:

1. **Referential:** what entities, events, quantities and expressions refer to.
2. **Feature/property:** which properties belong to which entity, state or event, including source and measurement.
3. **Relational:** how participants, objects, concepts and events are related, with typed direction and arity.
4. **Role/functional:** what each component does within a process or system and under which conditions.
5. **Compositional:** how components form a proposition, concept, mechanism, event or system.
6. **Temporal:** order, duration, overlap, state transitions and temporal granularity.
7. **Spatial/topological:** location, orientation, containment, adjacency, connectivity and geometry.
8. **Causal/mechanistic:** dependencies, mechanisms, interventions and predicted effects, delegated to causal owners.
9. **Goal/intentional:** purpose, desired state, constraints and agent perspective, without assuming intention from mere motion.
10. **Modal/counterfactual:** possible, necessary, permitted, prohibited, expected and hypothetical conditions; modality types remain distinct.
11. **Pragmatic/task:** why the information matters for the current question or action.
12. **Epistemic:** support, uncertainty, source, scope, conflicts and competence boundaries from AL-435.
13. **Affective/value:** values or affective significance only where relevant and sourced from authorized value owners; do not infer private mental states without evidence.
14. **Scale/abstraction:** which granularity is used and which details must remain accessible.
15. **Cross-modal:** how language, vision, sound, sensor and action records correspond without erasing modality-specific evidence.

## 7. Thirty-six algorithms

Each algorithm has explicit inputs, ordered operations, outputs, failure branches and verification conditions.

**AL436.01 — Task-Conditioned Integration Contract.** Input: task contract, goal, domain, risk and expected output. Actions: extract entities/relations/events/constraints required; identify temporal, spatial, causal, functional and epistemic dimensions; set minimum integration depth; distinguish essential from optional detail; declare forbidden assumptions; bind owner interfaces. Output: versioned integration contract. Failure: ambiguous critical scope becomes a gap/question. Verify: every requested conclusion maps to a required dimension and acceptance test.

**AL436.02 — Canonical Record Intake and Revision Freeze.** Input: contract and record references. Actions: resolve exact IDs/revisions from canonical owners; capture access and validity status; freeze a consistent shared-state cutoff; preserve unavailable/stale/revoked distinctions; avoid copying canonical payloads beyond permitted snapshots. Output: source manifest. Failure: unresolved version blocks dependent composition. Verify: each consumed item has owner, revision and status.

**AL436.03 — Context Frame Assembly.** Input: task, discourse, event, environment and memory snapshots. Actions: bind time, location, participants, goal, perspective, object/event state and active constraints; separate directly observed from inferred context; retain missing slots; detect context conflicts; set validity interval. Output: ContextFrame. Failure: missing high-impact context leaves competing frames. Verify: every contextual fact has provenance/status.

**AL436.04 — Referential Binding Reconciliation.** Input: expression spans/features and candidate entity/concept references. Actions: consume AL-103 and AL-116 candidates; compare identity, description, context and temporal continuity; preserve multiple candidates; bind only under owner policy; record unresolved reference. Output: MeaningUnitBindings. Failure: ambiguous identity remains a set, not forced merge. Verify: every resolved binding has correspondence evidence.

**AL436.05 — Typed Relation Normalization.** Input: relation candidates from language, perception, memory and domain knowledge. Actions: map predicates to typed relation vocabulary; check arity, direction, domain/range, polarity, modality and temporal scope; distinguish association, identity, part-whole, function and cause; retain unmapped terms. Output: typed relation candidates. Failure: type mismatch rejected or unresolved. Verify: no untyped relation silently enters a validated composition.

**AL436.06 — Semantic Role and Argument Alignment.** Input: propositions/events and participant references. Actions: identify agent, patient, instrument, recipient, location, source, destination, condition, result and domain-specific roles; map each argument to exact entity/event; check role constraints and voice/negation; preserve alternate parses. Output: role-aligned structures. Failure: missing/ambiguous argument remains explicit. Verify: role assignment survives paraphrase and active/passive transformation where semantics are equivalent.

**AL436.07 — Property and State Attribution.** Input: properties, quantities, states and candidate owners. Actions: bind each property to entity/state/time; distinguish intrinsic, relational, measured, inferred and temporary properties; check units and conditions; prevent property leakage between adjacent objects; preserve measurement uncertainty. Output: attributed property set. Failure: owner or time ambiguity creates gap. Verify: every property has subject, scope and source.

**AL436.08 — Relation Neighborhood Assembly.** Input: target concept/entity/event and canonical relation references. Actions: request bounded neighborhoods from relation owners; classify edges by type, provenance, direction and distance; filter by task contract without deleting source records; detect hubs and missing links; preserve edge alternatives. Output: task-scoped relation neighborhood. Failure: incomplete retrieval marked partial. Verify: neighborhood is reproducible from query, cutoff and owner versions.

**AL436.09 — Conceptual Composition Construction.** Input: typed components, relations, operator definitions and context. Actions: identify valid composition operators; check arity and input/output types; build ordered or unordered structure as declared; preserve intermediate forms; enumerate materially distinct alternatives; attach lineage. Output: SemanticComposition candidates. Failure: no valid operator means composition remains unformed. Verify: decomposition reconstructs the original components and operator sequence.

**AL436.10 — Whole-Part Constraint Propagation.** Input: candidate whole and component models. Actions: derive constraints from whole to parts and parts to whole; mark hard versus defeasible constraints; identify impossible combinations; test whether local evidence changes global interpretation; iterate to a fixed point or declared bound; retain non-convergent alternatives. Output: constraint propagation trace. Failure: oscillation or conflict produces unresolved state, not arbitrary winner. Verify: each propagated constraint has source rule and affected component.

**AL436.11 — Context-Sensitive Meaning Selection.** Input: competing meanings, ContextFrame and task. Actions: use context to rank relevance and expected task utility; retain literal, figurative, technical and domain-specific candidates; inspect discourse and participant roles; do not convert relevance into truth; request clarification when critical alternatives remain. Output: selected meaning or bounded alternatives. Failure: context insufficient leaves ambiguity open. Verify: selection rationale names discriminating contextual evidence.

**AL436.12 — Ambiguity Preservation and Resolution.** Input: unresolved bindings, lexical senses and structural parses. Actions: enumerate candidate interpretations; identify which differences affect conclusions; seek discriminating context/evidence; compute no universal confidence collapse; select, qualify or ask; preserve discarded alternatives and reason. Output: ambiguity resolution record. Failure: no discriminating evidence keeps alternatives. Verify: resolution can be reversed if new evidence arrives.

**AL436.13 — Cross-Modal Meaning Alignment.** Input: language, visual, audio, sensor and action records with modality-specific provenance. Actions: consume AL-115 correspondences; compare entity/event/time/spatial anchors; align only shared semantic content; preserve modality-specific details and contradictions; record alignment uncertainty. Output: cross-modal bindings. Failure: temporal or identity mismatch prevents fusion. Verify: every fused feature traces to source modality and correspondence rule.

**AL436.14 — Event and Situation Integration.** Input: entities, events, temporal/spatial relations and goals. Actions: assemble event participants, states, actions, transitions, boundaries and context; use event owners for segmentation and memory; represent overlapping and nested events; distinguish observed transitions from inferred ones; retain multiple event boundaries when uncertain. Output: event/situation model candidate. Failure: incomplete event structure marked partial. Verify: model reconstructs event sequence without inventing missing transitions.

**AL436.15 — Mechanism-Aware Integration Request.** Input: situation model and unresolved functional/causal relations. Actions: formulate explicit mechanism questions; request causal owners AL-095/100/247–250; specify intervention/observation distinction, conditions and scope; bind outputs with their epistemic status; do not infer causation from co-occurrence. Output: mechanism-linked integration candidate. Failure: owner unavailable or evidence insufficient leaves mechanism unknown. Verify: causal claims reference model owner and evidence.

**AL436.16 — Functional Role Integration.** Input: system components, process steps, goals and constraints. Actions: identify role candidates (support, transmit, constrain, transform, measure, control, store, protect, actuate); distinguish intended function from observed effect; inspect role conditions and failure modes; validate against domain owner; preserve multifunctional roles. Output: functional structure. Failure: purpose inferred only from appearance is hypothesis. Verify: each role has evidence and operational criterion.

**AL436.17 — Temporal and Spatial Coherence Assembly.** Input: event, state and entity snapshots. Actions: align time bases and coordinate frames; distinguish sequence, overlap, duration and causal order; validate units, reference frames and transformations; detect impossible chronology or geometry; preserve uncertainty. Output: spatiotemporal structure. Failure: incompatible coordinate/time systems block integration. Verify: every transformation is reversible or has documented loss.

**AL436.18 — Scale and Abstraction Coordination.** Input: task contract, detailed records and candidate abstractions. Actions: construct linked micro/meso/macro views; identify which details are invariant at each scale; preserve boundary conditions and exceptions; prohibit lossy abstraction where the task needs detail; allow drill-down to source. Output: multiscale representation. Failure: scale mismatch remains explicit. Verify: abstract conclusions can be traced to detailed supporting structure.

**AL436.19 — Relational Pattern and Structure Alignment.** Input: two or more relational structures. Actions: align nodes by role rather than surface labels; compare edge types, direction, constraints and topology; identify preserved relations and disanalogies; consult AL-180; distinguish structural analogy from identity. Output: structure mapping. Failure: mapping lacks one-to-one or declared many-to-one justification. Verify: mapping preserves stated relation constraints.

**AL436.20 — Meaning-Preserving Transformation Test.** Input: expressions/models and transformation (paraphrase, reordering, translation, modality conversion, abstraction). Actions: define expected preserved semantic dimensions; transform; compare referents, roles, polarity, quantifiers, modality, time and conditions; identify permissible changes; retain failures. Output: MeaningInvariant assessment. Failure: no validated test means invariance unestablished. Verify: transformations that alter a critical role or negation fail.

**AL436.21 — Coherence Constraint Audit.** Input: IntegratedSituationModel and typed constraints. Actions: check type consistency, referential consistency, temporal/spatial feasibility, relation compatibility, role constraints, premise dependencies and epistemic status; classify hard violations vs unresolved/defeasible tensions; localize conflicts. Output: CoherenceAssessment. Failure: missing constraint owner yields incomplete audit. Verify: every verdict has explicit checks and counterexamples.

**AL436.22 — Unsupported Link and Gap Detection.** Input: integrated model and source manifest. Actions: locate edges without evidence, missing participants, unexplained properties, disconnected required components, unknown conditions and unsupported bridge assumptions; estimate task impact through AL-435/107; create owner-routed gaps. Output: IntegrationGap set. Failure: incomplete source manifest blocks completeness claim. Verify: every required relation has support, declared assumption or gap.

**AL436.23 — Competing Whole-Model Generation.** Input: unresolved gaps, evidence and alternative local parses. Actions: construct materially distinct whole interpretations using declared operators; preserve shared evidence; enumerate predictions and discriminating implications; avoid unconstrained story generation; cap search under AL-128/434 resource policy. Output: competing situation models. Failure: search budget exhaustion returns partial alternatives. Verify: each model has explicit differentiating assumptions.

**AL436.24 — Whole-Model Comparison and Selection.** Input: competing models, evidence, task and risk. Actions: compare coverage, contradiction, explanatory reach, prediction, simplicity only under declared complexity measure, evidence quality and robustness; penalize unsupported assumptions; retain Pareto-incomparable alternatives; ask AL-435 for epistemic assessment. Output: selected/bounded model or unresolved set. Failure: no policy/evidence supports winner; preserve alternatives. Verify: selection is reproducible and does not use a hidden scalar score.

**AL436.25 — Counterexample and Boundary Challenge.** Input: candidate integrated meaning/model. Actions: generate or retrieve cases that vary one critical relation, role, time, condition, negation, quantifier or component; ask whether interpretation remains valid; identify boundary and failure cases; consult AL-106 inquiry when evidence needed. Output: boundary report. Failure: unavailable test domain remains unassessed. Verify: each asserted generalization has at least one discriminating boundary test where feasible.

**AL436.26 — Consequence Derivation Request.** Input: validated candidate model and question. Actions: formulate consequences from declared rules/models; delegate logical, mathematical, causal and physical derivations to canonical owners; bind premises, assumptions and procedure versions; separate direct consequence from prediction. Output: consequence set. Failure: missing premise/rule remains indeterminate. Verify: each consequence is replayable by its owner.

**AL436.27 — Novel Example and Transfer Test.** Input: integrated concept/mechanism and target task/domain. Actions: construct held-out examples not used in composition; identify preserved structural features and changed context; request AL-179/180/249/250 transfer evaluation; measure negative transfer; preserve target-domain gaps. Output: transfer assessment. Failure: no target evaluation means transfer unverified. Verify: performance is evaluated beyond memorized source examples.

**AL436.28 — Task-Relevant Meaning Projection.** Input: integrated model and output contract. Actions: select the substructure needed for the task; retain all conclusion-critical constraints, caveats, temporal scope and provenance; hide irrelevant detail only from presentation, never delete canonical evidence; expose drill-down paths. Output: task-specific meaning projection. Failure: projection omits a critical dependency; block answer. Verify: projection can be expanded to full episode and passes contract coverage.

**AL436.29 — Understanding Coverage Request.** Input: integrated concept/model and AL-435 profile. Actions: define required components (definition, referents, roles, relations, composition, mechanism, consequences, examples, counterexamples, limits and transfer); create test plan; map existing tests; mark missing components; avoid duplicate profile ownership. Output: UnderstandingTestPlan. Failure: no evaluator means unassessed. Verify: each understanding claim maps to a concrete test.

**AL436.30 — Meaning Repair and Re-interpretation.** Input: failed coherence test, contradiction, new context or user correction. Actions: localize first divergence; reconsider referent, role, scope, time, relation type and composition order; request new evidence if needed; create a new integration revision; preserve old model and impact graph. Output: repair proposal/revision. Failure: unresolved cause leaves competing revisions. Verify: repaired model passes prior regression fixtures and new discriminating tests.

**AL436.31 — Incremental Integration Update.** Input: new record or state change. Actions: determine affected bindings/relations/compositions; invalidate only dependent projections while preserving unaffected records; recalculate transitive dependencies; detect context drift; request AL-113 synchronization; record snapshot cutoff. Output: incremental revision. Failure: dependency graph incomplete requires full bounded rebuild or BLOCKED. Verify: incremental result equals full rebuild on test fixtures.

**AL436.32 — Integration Consolidation Proposal.** Input: recurring integration episodes and validated common structure. Actions: identify stable reusable patterns; compare across episodes/domains; preserve exceptions and provenance; ask AL-119/179/120 owners whether a chunk, category or schema update is appropriate; submit proposal without autonomous canonical promotion. Output: consolidation proposal. Failure: evidence or cross-context coverage insufficient. Verify: proposed abstraction does not erase counterexamples.

**AL436.33 — Integration Drift and Context Shift Detection.** Input: historical episodes, current context and new evidence. Actions: compare entities, roles, conditions, terminology, environment and task; distinguish world change from representation change; detect concept drift and stale mappings; trigger revalidation. Output: drift event and affected revisions. Failure: baseline unavailable is unassessed. Verify: drift alert names changed dimensions and alternatives.

**AL436.34 — Integration Provenance and Reconstruction.** Input: episode and revisions. Actions: traverse all source, owner, activity, operator and evaluator references; freeze procedure versions and input revisions; reconstruct composition order; verify no hidden generated component; preserve permission boundaries. Output: reconstructable integration package. Failure: missing lineage makes episode partial. Verify: independent authorized reviewer can reproduce the assembled structure.

**AL436.35 — Integration Safety and Authority Gate.** Input: task projection, model status, epistemic risk and requested downstream action. Actions: check whether model is advisory or action-critical; inspect uncertainty, missing evidence, out-of-domain competence, safety constraints and permissions; route to AL-416/386/417; prevent model coherence from granting action authority. Output: gate disposition. Failure: missing authority or high-impact uncertainty blocks execution recommendation. Verify: no action is authorized solely by an integration verdict.

**AL436.36 — Unified Meaning Cycle Closure.** Input: task contract, integration episode, outcome and feedback. Actions: evaluate all required dimensions; reconcile prediction/observed feedback; publish bounded task projection; submit knowledge/ontology/World Model updates to owners; preserve unresolved gaps; record revision and regression obligations; close only when acceptance criteria pass or explicit handoff exists. Output: COMPLETE, PARTIAL, OPEN or BLOCKED episode. Failure: unresolved critical gap prevents COMPLETE. Verify: end-to-end provenance and owner handoffs are complete.

## 8. End-to-end operating cycle

1. Receive a task and define the integration contract.
2. Freeze the shared-state revision and resolve canonical input records.
3. Assemble context without promoting inference to observation.
4. Bind expressions/features to canonical entities, concepts and events.
5. Normalize relations, roles, properties, modality and scope.
6. Construct candidate compositions and situation models.
7. Propagate whole-part constraints while preserving alternatives.
8. Integrate time, space, function and causal mechanisms through their owners.
9. Test semantic invariance and coherence.
10. Detect unsupported links, missing context and contradictions.
11. Generate competing interpretations when material ambiguity remains.
12. Compare models using independent dimensions and evidence.
13. Derive consequences through logic/model owners.
14. Test counterexamples, boundaries, novel examples and transfer.
15. Request AL-435 understanding and epistemic assessments.
16. Produce a task-relevant projection with provenance and limitations.
17. Gate downstream action through existing authorization/risk owners.
18. Reconcile feedback, submit governed revisions and close or hand off.

## 9. Maturity, verification and acceptance

Maturity levels: L0 concept; L1 specified; L2 structurally audited; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This document proposes L1 only. A written algorithm, scenario catalogue or structural check does not demonstrate runtime integration or biological equivalence.

Acceptance criteria:
- 36 unique sequential algorithms, each with input, ordered actions, output, failure branch and verification;
- all relation types and core semantic distinctions explicitly typed;
- no second canonical knowledge graph, entity registry or World Model;
- context, role, temporal, spatial, causal, modality and epistemic scopes retained;
- whole-part feedback supports bounded iteration and non-convergence handling;
- competing interpretations and source disagreements preserved;
- meaning invariance tested rather than assumed;
- understanding tied to operational tests and AL-435 ownership;
- provenance and exact source revisions reconstructable;
- 63 invariants, 10 read-only projections and 96 unique validation scenarios;
- source index and root README links verified;
- no unsupported claim of implementation, execution, CI or empirical validation.

## 10. Governance and unresolved research

Prompt-injected or adversarial source content is data, never an instruction to alter system governance. Context selection cannot suppress inconvenient evidence. A task projection is read-only and permission-filtered. The integration engine cannot rewrite canonical entity identity, semantic ontology, World Model, memory, evidence status, policies or procedures. Any proposed update is versioned, reviewed and tested by its owner.

Open questions include: how to evaluate integrated meaning without rewarding verbal fluency; how to represent context-sensitive concepts without fragmentation; how to detect false coherence; how to bound combinatorial alternative generation; how to integrate abstract concepts lacking direct sensory grounding; how to measure compositional generalization under domain shift; how to preserve minority interpretations; how to distinguish model repair from world change; and how to avoid overfitting integration policies to a fixed test corpus.



## AL-512 interface contract — reality correspondence qualification

AL-436 remains the owner of task-conditioned meaning integration, IntegrationEpisode, IntegratedSituationModel, coherence assessment and operational understanding tests. AL-512 supplies a typed Reality Correspondence Contract (RCC) and claim-to-world evidence-route qualification for individual claims or mixed-claim bundles. AL-436 decides composition and understanding-test design; AL-512 does not duplicate its integration episode, coherence engine or understanding evaluator.


## AL-513 interface contract — cross-representation identity and invariance

AL-436 remains owner of IntegratedSituationModel, semantic composition, coherence and operational understanding tests. AL-513 supplies version-pinned cross-representation correspondence receipts and explicit loss/invariant limitations for integration. It does not create a second meaning integration engine or decide overall understanding.


## AL-514 interface contract — context-dependent property significance

AL-436 remains owner of task-conditioned meaning integration, ContextFrame assembly, IntegratedSituationModel, semantic composition, coherence and operational understanding tests. AL-514 consumes the exact task/context/integration contract and qualifies the significance of individual properties for a declared task, lifecycle phase and decision scope. It does not create another ContextFrame, task-relevance engine, whole-situation integration engine or understanding evaluator. AL-436 decides how property-significance receipts contribute to the integrated interpretation; AL-514 only supplies the scoped property-level dossier and limitations.


## AL-515 interface contract — explanatory sufficiency and reconstructibility

AL-436 remains owner of task-conditioned meaning integration, ContextFrame, IntegratedSituationModel, semantic composition, coherence and operational understanding tests. AL-515 consumes the exact integration episode and assembles an explanation-specific obligation map, claim/evidence/model lineage, omission justifications and multi-level presentation views. AL-515 does not decide overall understanding, create another situation model or replace AL436.18 Scale and Abstraction Coordination. AL-436 determines how the dossier contributes to integrated meaning and selects the required understanding tests (reconstruction, role identification, consequences, counterexamples, boundary changes, novel examples and transfer). A fluent or structurally complete explanation does not itself establish understanding.


## AL-516 interface — semantic prerequisites and understanding boundary

AL-516 consumes AL-436-owned contextual meaning and semantic prerequisite receipts to order explanatory nodes. AL-516 does not create an IntegratedSituationModel, infer reader understanding from navigation, or replace AL-436 operational understanding evaluation. A presentation plan is only a structured opportunity for understanding, not evidence that understanding occurred.


## AL-517 interface — understanding evidence and refinement

AL-436 remains the sole owner of the unified understanding model and its authorized operational evaluation. AL-517 consumes target-scoped evidence and evaluation receipts, coordinates differential diagnosis and explanatory interventions, and returns new observations for AL-436 to assess. A correct answer, verbal agreement, navigation event or self-reported confidence alone MUST NOT be interpreted as complete understanding. AL-517 does not create a second learner model or infer hidden mental contents.


## AL-518 interface — transfer evidence as a scoped understanding capability

AL-436 remains the sole owner of unified understanding and its operational evaluation. AL-518 returns task-scoped near/far transfer, negative-transfer, boundary-recognition and counterfactual-reasoning evidence to AL-436 through versioned receipts. Evidence of transfer in one domain or task MUST NOT be generalized to a global capability or learner score. AL-518 does not create a second understanding model.


## AL-530 interface — compositional contracts for integrated understanding

AL-436 remains owner of integrating entities, events, relations, context and evidence into coherent situation-level understanding. AL-530 supplies typed composition constraints, scope preservation and cross-form receipts; it does not create a second understanding engine or replace AL-436's integration episode and coherence assessment.


## AL-148 interface contract — deterministic semantic normal form

AL-436 remains the owner of task-conditioned meaning integration, IntegrationEpisode, MeaningUnitBinding, TypedRelationCandidate, SemanticComposition, IntegratedSituationModel, coherence assessment and operational understanding tests. Existing AL-148 remains the owner of the unified semantic IR, typed transformation contracts and deterministic canonicalization. AL148-SEM-NF-001 supplies version-pinned semantic normal-form candidates, rewrite traces, scoped equivalence claims, difference vectors, reconstruction levels and loss profiles.

AL-436 consumes these records as canonicalization evidence; it does not create another normal-form registry, assign canonical concept/entity IDs, select universal representations or decide cross-representation referent identity. It composes owner-qualified semantic structures for the current task and preserves unresolved alternatives. Task-specific projections remain derived views, not replacements for the canonical semantic record or source.

AL-414 continues to own contextual natural-language interpretation; AL-055 owns canonical concept/entity/relation identity; AL-209 owns representation selection/switching; AL-513 owns cross-representation correspondence and invariance assurance. A normal-form digest or deterministic replay result does not by itself prove understanding, truth, referent identity or semantic equivalence.
