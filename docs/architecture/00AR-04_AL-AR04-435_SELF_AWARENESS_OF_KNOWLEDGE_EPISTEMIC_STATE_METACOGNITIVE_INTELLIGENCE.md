# AL-AR04-435 — Self-Awareness of Knowledge, Epistemic State & Metacognitive Intelligence

**Class:** AL-AR04 / substrate-independent unified-cognition specification  
**Version:** 1.0 · **Status:** Research-to-engineering specification; no production implementation implied.  
**Dependencies:** AL-AR04-082, 087, 095–097, 105, 106, 107, 182/183; AL-AR04-434 (proposed resource interface, PR #197 unmerged).  
**Companions:** [Invariants and projections](../experiments/435_AL435_INVARIANTS_AND_STATE_PROJECTIONS.md), [EXP-348](348_AL435_EPISTEMIC_METACOGNITIVE_VALIDATION_PLAN.md), [Research 22](../sources/22_EPISTEMIC_STATE_KNOWLEDGE_PROVENANCE_AND_METACOGNITIVE_EVALUATION.md).

## 1. Purpose

AL-435 specifies how the single unified cognitive system represents and audits its own knowledge, ignorance, competence, evidence, understanding and unresolved epistemic obligations. For any consequential claim or inference, the system must be able to answer:

1. What exactly is claimed, with what entities, relations, quantifiers, units, domain, population, time and conditions?
2. Which information was used, from which exact source revisions, by which activities and procedures?
3. Which parts are observed, reported, derived, inferred, hypothesized, assumed, provisionally believed, accepted, disputed, refuted or unknown?
4. Which evidence supports, contradicts, qualifies or contextualizes the claim?
5. Which inferential steps connect premises to conclusion, and can they be independently replayed?
6. What prerequisites, definitions, evidence, tests or capabilities are missing?
7. Which task-condition regions have actually been demonstrated as competent?
8. Which components of understanding have been tested, and which remain unassessed?
9. What new observation, source, calculation, experiment or human review could change the current state?
10. When should the system answer with bounded scope, clarify, investigate, defer, abstain, escalate or stop?

The output is an auditable, versioned epistemic state—not an introspective narrative or universal confidence score.

**Normative rule:** fluency, familiarity, repetition, internal consistency, model consensus or a high unvalidated score cannot promote a claim to accepted knowledge. Promotion requires a versioned domain-specific acceptance policy and evidence.

## 2. Scope and ownership

AL-435 owns the integrated epistemic self-model: claim states, knowledge gaps, competence boundaries, understanding coverage, and coordination of verification and information requests. It is not a replacement for existing owners.

| Concern | Existing owner | AL-435 boundary |
|---|---|---|
| Confidence monitoring, metacognitive signals, calibration and cognitive control | AL-105 | Consume and bind its assessments; do not recreate estimators |
| Uncertainty classes, ignorance mapping, epistemic risk and abstention | AL-107 | Consume its records; bind to exact claims and decisions |
| Evidence integration and belief revision | AL-097 | Consume revision outcomes; retain claim lineage |
| Prediction error and causal model revision | AL-095, AL-100 | Reference their traces and revisions |
| Open-ended inquiry and theory competition | AL-106 | Request inquiry; do not duplicate discovery search |
| Source/event provenance and immutable evidence history | AL-182/183 and canonical provenance services | Reference exact IDs, revisions and hashes; do not create a second provenance graph |
| Working memory and task arbitration | AL-419/420 ownership | Submit bounded work requests; do not schedule resources |
| Resource telemetry/homeostasis | AL-434, PR #197 | Consume only after merge and interface confirmation |
| Planning authorization and execution verification | AL-416/417 ownership | Provide epistemic preconditions; no execution authority |
| Operational risk authority | AL-386 ownership | Escalate epistemic hazards; do not override risk authority |

If an owner or adapter is unavailable, the dependent result is explicitly UNKNOWN, UNAVAILABLE or BLOCKED. No shadow implementation is permitted.

## 3. Non-goals

AL-435 does not claim that a self-model proves consciousness, sentience or subjective experience; that verbal explanation is a faithful causal trace; that provenance proves truth; that citation count equals independent evidence; that absence of detected contradiction proves consistency; that a benchmark proves general competence; that narrow-domain competence transfers automatically; that correct final output proves every reasoning step; or that unknown unknowns can be exhaustively enumerated.

Self-report cannot certify itself. Each self-assessment identifies observable basis, estimator, confounds, validation status and independent-review needs.

## 4. Epistemic states that must remain distinct

- **Observed record:** raw observation with source, context and measurement procedure.
- **Reported claim:** proposition asserted by a person, document, instrument, model or service; reporting is not verification.
- **Derived result:** result of a recorded transformation.
- **Inference:** conclusion from explicit premises and a stated rule.
- **Hypothesis:** candidate explanation or prediction open to discriminating tests.
- **Assumption:** temporarily adopted premise with scope, rationale, owner and review/expiry condition.
- **Working belief:** provisional commitment with explicit defeaters and revision conditions.
- **Accepted knowledge:** claim meeting domain-specific evidence, validation, scope and governance criteria; still revisable and versioned.
- **Disputed:** materially incompatible evidence or interpretations remain unresolved.
- **Refuted:** a defined test defeats the proposition within the tested scope; broader variants are not automatically refuted.
- **Unknown:** a required question/value has been identified but no supported answer exists.
- **Unassessed:** no adequate assessment has been performed; not equivalent to unknown-after-search.
- **Unavailable:** required source, evaluator, tool or owner could not be accessed.
- **Stale:** formerly supported claim no longer meets its time/version validity condition.
- **Out of scope:** task lies outside the declared domain or scope.
- **Not applicable:** logically irrelevant under a documented rule; never a disguise for missing evaluation.

These are not a single linear confidence ladder. A strongly supported hypothesis may remain a hypothesis; a reported claim may be true but unverified; an accepted claim may become stale without having been false when accepted.

## 5. Independent assessment dimensions

Each claim assessment stores an independent vector; no default weighted sum may replace it.

1. Evidence support: quality, relevance, directness, independence, coverage and limitations.
2. Logical validity: validity of explicit steps relative to stated premises and rules.
3. Completeness: required subclaims, prerequisites, alternatives, boundaries and scope coverage.
4. Freshness: temporal validity, source revision, environmental change and expiry.
5. Applicability: fit to domain, population, task, conditions and intended use.
6. Uncertainty: AL-107 categories and representations.
7. Reproducibility: ability of an independent executor to reproduce the transformation under declared conditions.
8. Contradiction status: conflicts, scope, severity, independence and resolution.
9. Comprehension coverage: definitions, relations, consequences, counterexamples and transfer.
10. Competence fit: demonstrated task/domain region and transfer limitations.
11. Provenance integrity: lineage, hashes, versions and actor/activity attribution.
12. Evaluator quality: validation, calibration, independence and known failure modes.

Each dimension has its own status: ASSESSED, PARTIAL, UNKNOWN, UNAVAILABLE, STALE, DISPUTED, NOT_APPLICABLE or FAILED. Native scales and protocols are retained. Incompatible scores must not be averaged without a documented, validated transformation.

## 6. Canonical record model

All records are append-only or versioned. Revisions never erase earlier assessments.

### 6.1 EpistemicClaim
claim_id; canonical_proposition; language_form; entity_refs; relation_refs; domain; task_scope; population/object_scope; spatial_scope; temporal_scope; quantifiers; units; modality; polarity; abstraction_level; created_at; current_revision; status; owner_ref; source_context_ref.

Claims must be atomic enough to receive independent evidence and tests. Compound claims are decomposed into linked subclaims while retaining the original proposition.

### 6.2 ClaimRevision
revision_id; claim_id; proposition_snapshot; semantic_fingerprint; revision_reason; predecessor_revision; effective_scope; valid_from; valid_until; author/process_ref; created_at. Changes to quantifiers, units, population, causal direction, modality, time or domain require a new revision or linked variant; old evidence is not silently inherited.

### 6.3 EpistemicAssessment
assessment_id; claim_revision_ref; assessment_time; assessor_ref; protocol_ref; dimension_vector; evidence_refs; counterevidence_refs; assumptions; exclusions; unresolved_questions; verdict; limitations; evaluator_validation_ref; supersedes_assessment_ref. Both result and procedure are retained.

### 6.4 EvidenceBinding
binding_id; claim_revision_ref; evidence_entity_ref; evidence_revision_ref; source_activity_ref; source_agent_ref; relation_type; polarity; relevance_rationale; directness; independence_group_ref; scope_match; temporal_match; integrity_status; binding_revision. Relations include supports, contradicts, qualifies, contextualizes, derives, measures, exemplifies, fails_to_replicate and not_relevant.

### 6.5 InferenceStep
step_id; conclusion_claim_revision_ref; premise_claim_revision_refs; rule/procedure_ref; procedure_version; input_snapshot_refs; intermediate_result_ref; assumptions; transformations; evaluator_ref; replay_recipe_ref; result_status. Every premise actually used must be named; missing premises are not reconstructed from the answer.

### 6.6 KnowledgeGap
gap_id; question_or_requirement; affected_claim_refs; gap_kind; detection_method; importance_rationale; expected_decision_impact; current_search_coverage; candidate_information_actions; stop_condition; owner_ref; status. Kinds include missing fact, definition, prerequisite, source, unresolved contradiction, untested assumption, missing causal link, unvalidated transfer, incomplete procedure, unknown boundary and unavailable evaluator.

### 6.7 CompetenceBoundary
boundary_id; domain; task_family; demonstrated_capabilities; tested_conditions; evaluation_corpus_ref; sample_coverage; proficiency_dimensions; failure_modes; known_exclusions; transfer_evidence; last_validated_at; expiry/review_rule; evaluator_ref. Competence is a set of tested task-condition regions, not a global label.

### 6.8 UnderstandingProfile
profile_id; concept_or_claim_ref; definition_reconstruction; semantic_role_map; relation_map; causal/mechanistic_account; worked_derivation_refs; counterexample_refs; boundary_conditions; paraphrase_variants; transfer_tasks; unresolved_terms; evaluation_results; profile_revision. It distinguishes memorized wording from operational understanding; every demonstrated component links to a test.

### 6.9 ContradictionCase
case_id; claim_revision_refs; conflicting_scope; contradiction_type; source_independence_analysis; temporal_order; possible_reconciliation; unresolved_residual; severity; owner_ref; resolution_state; resolution_evidence. Types include direct logical inconsistency, incompatible measurements, temporal change, scope mismatch, terminology mismatch, model disagreement, provenance conflict and aggregation artifact.

### 6.10 EpistemicDecision
decision_id; target_claim/task_ref; current_state_snapshot; allowed_response_scope; options; information_value_ref; cost_and_delay; risk_ref; decision_rule_ref; chosen_disposition; rationale; authorizing_policy_ref; review_trigger. Dispositions: answer-with-scope, qualify, clarify, gather-evidence, run-test, defer, abstain, escalate-to-human or stop.

### 6.11 LearningFromErrorRecord
lesson_id; prior_claim_revision_ref; prior_assessment_ref; observed_outcome_ref; error_class; causal_analysis_ref; corrected_claim_revision_ref; affected_dependency_refs; proposed_rule_change; regression_tests; independent_review; approval_status. One anomaly may trigger investigation but cannot silently rewrite a general rule.

### 6.12 SelfModelSnapshot
snapshot_id; cognitive_identity_ref; working_state_revision; claim_inventory_revision; competence_map_revision; gap_inventory_revision; assessment_cutoff; known_blind_spots; unassessed_regions; unavailable_dependencies; snapshot_method; provenance_bundle_ref. It is a bounded view, not complete self-knowledge.

## 7. Functional architecture and interfaces

Functions remain procedures of one Cognitive Identity, one shared Working State and one canonical memory:
1. Claim registry adapter reads canonical claims and revisions; it does not create a parallel knowledge graph.
2. Evidence lineage adapter resolves immutable references through existing provenance owners.
3. Epistemic state assembler builds a time-bounded view of claims, assessments, gaps, contradictions and competence.
4. Scope/semantic comparator checks quantifiers, units, population, domain, time and modality.
5. Knowledge-gap detector compares task requirements with supported records.
6. Competence mapper identifies tested, partially tested, transferred and unassessed regions.
7. Understanding evaluator coordinator requests tests of definitions, relations, derivations, examples, counterexamples and transfer.
8. Contradiction manager groups conflicts without prematurely forcing resolution.
9. Inference audit coordinator requests replay from existing logical, causal, mathematical and provenance owners.
10. Metacognitive decision coordinator consumes AL-105/107 outputs and proposes bounded dispositions.
11. Error-learning coordinator creates correction proposals and regression obligations without directly mutating accepted knowledge.
12. Self-model publisher provides read-only, versioned projections.

Required contracts:
- readClaim(revision) -> ClaimSnapshot | UNKNOWN | UNAVAILABLE
- resolveEvidence(ref) -> EvidenceSnapshot | STALE | REVOKED | UNAVAILABLE
- validateBinding(claim_revision, evidence_revision, relation) -> VALID | INVALID | INDETERMINATE
- assembleEpistemicState(scope, cutoff) -> EpistemicStateSnapshot
- detectGaps(task_contract, snapshot) -> GapSet
- mapCompetence(domain, task_contract, evaluations) -> CompetenceBoundarySnapshot
- evaluateUnderstanding(concept, test_suite) -> UnderstandingAssessment
- openContradiction(claims, evidence) -> ContradictionCase
- requestInferenceReplay(trace, independence_policy) -> ReplayRequest
- recommendDisposition(task, snapshot, policy) -> EpistemicDecisionProposal
- proposeCorrection(error_record) -> KnowledgeRevisionProposal

Every request carries Cognitive Identity, shared-state revision, scope, time/order, provenance references and bounded result status. Historical revision requests never silently resolve to latest.

## 8. Thirty-six algorithms

Every algorithm defines inputs, ordered actions, outputs, failure branches and verification conditions.

**AL435.01 — Task Epistemic Contract Extraction.** Input: task, goal, acceptance criteria, risk class. Actions: parse requested conclusions/actions; identify entities, relations, quantifiers, units, domain and time; separate factual, inferential, predictive and normative obligations; extract evidence/competence prerequisites; preserve ambiguity as unresolved slots; bind to task revision. Output: versioned epistemic contract. Failure: unresolved scope creates clarification gap. Verify: every requested outcome maps to a testable claim or explicitly non-epistemic deliverable.

**AL435.02 — Atomic Claim Decomposition.** Input: compound proposition. Actions: segment conjunctions, disjunctions, causal clauses, quantifiers and hidden assumptions; preserve original; create linked child claims; test independent evidential support; flag irreducible ambiguity. Output: claim set and decomposition lineage. Failure: retain compound form if safe decomposition is impossible. Verify: reconstruction preserves original logical form.

**AL435.03 — Claim Semantic Fingerprinting.** Input: claim revision. Actions: normalize entities, predicates, polarity, modality, quantifiers, units, population, time, place and conditions; store procedure/version; compute fingerprint without treating hash equality as semantic proof; compare revisions. Output: fingerprint/difference report. Failure: ambiguous mapping is INDETERMINATE. Verify: meaning-changing edits are detected.

**AL435.04 — Epistemic Status Assignment.** Input: claim, source type, evidence, inference trace and policy. Actions: classify using Section 4; apply only policy-defined transitions; record unmet requirements and rationale; preserve previous status. Output: versioned status assessment. Failure: missing evidence/policy cannot yield accepted knowledge. Verify: transition log is complete.

**AL435.05 — Evidence-to-Claim Binding.** Input: exact claim/evidence revisions. Actions: verify identity and revision; set relation polarity; compare scope, time, population, units and method; assess relevance/directness; assign dependence group; retain limitations and counterevidence. Output: immutable binding. Failure: stale, revoked, inaccessible or mismatched evidence receives explicit status. Verify: no unbound evidence supports a claim.

**AL435.06 — Provenance Lineage Resolution.** Input: evidence binding. Actions: traverse source, activity, agent, derivation and version references; verify IDs/hashes with canonical owners; detect missing, cyclic, ambiguous or superseded lineage; distinguish origin from transformation; record provenance-of-provenance. Output: lineage assessment. Failure: unavailable owner remains unavailable. Verify: each derived item has resolvable path or explicit broken-path record.

**AL435.07 — Evidence Independence Assessment.** Input: evidence set and provenance graph. Actions: group shared authors, datasets, instruments, methods, funding, source text and model lineage; identify dependent replications; distinguish source count from independent evidence; retain uncertain dependence. Output: dependence map. Failure: unknown dependence is not independent. Verify: copied sources cannot silently count as independent replications.

**AL435.08 — Evidence Conflict Registration.** Input: incompatible evidence implications. Actions: detect polarity conflicts; compare temporal/population scope; test method comparability; separate measurement disagreement from logical contradiction; create case with alternatives and residual uncertainty. Output: contradiction case or non-conflict rationale. Failure: no forced winner without authorized rule. Verify: material conflicts are linked.

**AL435.09 — Claim Scope Matching.** Input: claim, evidence and application context. Actions: compare domain, task, population/object, time, location, operating conditions, units and abstraction; identify extrapolation; require transfer evidence; bound wording. Output: scope match and allowed claim scope. Failure: unsupported transfer remains hypothesis. Verify: narrow evidence cannot silently support universal claim.

**AL435.10 — Temporal Validity Assessment.** Input: claim, source revision, validity rule and current time. Actions: inspect valid-from/until, source updates and environment drift; distinguish historical/current validity; mark stale; preserve prior assessment; trigger revalidation. Output: temporal status. Failure: unknown source head is not current. Verify: expired evidence cannot support unqualified current claim.

**AL435.11 — Assumption Ledger Construction.** Input: inference trace or plan. Actions: extract explicit/implicit assumptions; classify necessity, scope, owner and reversibility; detect defaults and missing values; attach test/expiry conditions; expose dependencies. Output: assumption ledger. Failure: suspected assumptions remain candidates. Verify: every inference dependency is premise, assumption or unknown.

**AL435.12 — Knowledge Gap Detection.** Input: task contract and claim inventory. Actions: compare required claims/prerequisites; detect absent definitions, values, evidence, causal links, tests, current versions and evaluator capabilities; classify gaps; request AL-107 impact assessment; record search coverage. Output: gap set. Failure: incomplete inventory marked partial. Verify: missing prerequisite cannot be reported satisfied.

**AL435.13 — Unknown-versus-Unassessed Differentiation.** Input: missing claim/requirement. Actions: inspect whether search/evaluation occurred; record method, coverage, date and result; distinguish bounded absence from no search; classify unavailable dependencies separately; retain residual unknown-unknown caveat. Output: explicit absence status. Failure: no search means UNASSESSED. Verify: status traces to a search/evaluation episode.

**AL435.14 — Competence Boundary Mapping.** Input: domain, task family, evaluations and conditions. Actions: enumerate tested regions; map performance dimensions/sample coverage; identify failure modes and untested regions; distinguish tool-assisted from direct capability; mark transfer separately; set review triggers. Output: versioned boundary map. Failure: missing corpus/evaluator leaves region unassessed. Verify: every competence assertion references tests and boundaries.

**AL435.15 — Competence Transfer Gate.** Input: proposed task in shifted domain/conditions. Actions: compare mechanisms, data, constraints, population and loss; consult AL-250; identify negative transfer; require target tests; limit output to supported overlap. Output: transfer disposition. Failure: no transfer evidence means no inherited competence. Verify: source-domain success alone cannot mark target region demonstrated.

**AL435.16 — Understanding Component Assessment.** Input: concept/claim and test suite. Actions: test definition reconstruction, semantic roles, relations, examples/non-examples, consequences, counterexamples, boundaries, paraphrase invariance and transfer; retain item-level outcomes. Output: multidimensional profile. Failure: untested components remain unassessed; repetition is not a pass. Verify: every asserted component links to a test.

**AL435.17 — Prerequisite and Dependency Closure.** Input: target concept/inference/task. Actions: traverse dependencies; detect missing/cyclic links; validate versions/scope; distinguish necessary from useful prerequisites; report unresolved items and exclusions. Output: closure report. Failure: unresolved critical prerequisite blocks COMPLETE. Verify: no hidden prerequisite is silently known.

**AL435.18 — Explanation Reconstruction Test.** Input: inference trace and generated explanation. Actions: align each explanation step to actual trace; mark untraced statements as reconstruction; identify omitted premises and post-hoc rationalization; record limits. Output: fidelity assessment. Failure: absent trace means narrative only. Verify: no faithful-trace label without alignment.

**AL435.19 — Inference Chain Audit.** Input: conclusion and trace. Actions: verify premise IDs/revisions; check rule applicability; inspect transformations; detect unsupported jumps, circularity and premise substitution; request specialist replay. Output: localized audit. Failure: opaque/missing step is INDETERMINATE. Verify: all dependencies enumerated.

**AL435.20 — Independent Reproduction Request.** Input: trace, replay recipe and independence policy. Actions: select eligible executor; freeze inputs/environment; blind expected result where needed; compare outputs/tolerances; preserve discrepancies; do not self-certify independence. Output: replay request/result. Failure: no independent executor means unverified. Verify: independence is evidenced.

**AL435.21 — Contradiction Graph Construction.** Input: claims, revisions, evidence and cases. Actions: create typed conflict edges; preserve context/time; distinguish negation, incompatible values, conditional compatibility, model disagreement and lexical ambiguity; detect clusters without merging propositions. Output: contradiction projection. Failure: ambiguous identity remains unresolved. Verify: every edge has rationale and exact revisions.

**AL435.22 — Contradiction Resolution Orchestration.** Input: contradiction case. Actions: test scope, time, measurement, dependence, assumptions and definition mismatch; request discriminating evidence; consult domain owner; preserve alternatives/minority evidence. Output: resolution proposal or open case. Failure: majority vote/source rank cannot resolve alone. Verify: resolution cites discriminating evidence and authority.

**AL435.23 — Completeness Coverage Evaluation.** Input: task contract, claims and dependency closure. Actions: enumerate required subclaims/dimensions; map evidence/tests/results; identify missing/partial/contradicted elements; distinguish checklist coverage from truth; report exclusions. Output: completeness vector. Failure: incomplete contract is PARTIAL. Verify: every mandatory element has disposition.

**AL435.24 — Epistemic Risk Binding.** Input: claim state, decision context and AL-107 risk. Actions: bind false/missing/stale knowledge hazards to actions; assess consequence, reversibility, exposure and uncertainty; identify affected parties; use existing risk authority. Output: claim-linked risk view. Failure: missing policy blocks high-impact recommendation. Verify: material decisions expose relevant risks.

**AL435.25 — Information Acquisition Value Request.** Input: gaps and candidate sources/experiments. Actions: request AL-107/AL-248 value-of-information analysis; include cost, delay, quality and discriminating power; rank only under declared policy; retain alternatives. Output: acquisition proposal. Failure: unknown cost remains unknown. Verify: each action targets a named gap.

**AL435.26 — Clarification Question Selection.** Input: unresolved task slots. Actions: identify ambiguity with greatest correctness/safety impact; ask minimal discriminating question; state decision relevance; do not request already-known information. Output: question or no-question rationale. Failure: if user unavailable, bound/defer. Verify: question maps to blocking ambiguity.

**AL435.27 — Bounded Answer Construction.** Input: task contract, epistemic snapshot and disposition. Actions: include supported claims only; state scope/date; separate facts, inference, assumptions and hypotheses; disclose material gaps/conflicts; link provenance where permitted. Output: bounded answer. Failure: abstain/escalate if no safe supported content. Verify: material assertions map to claim assessment.

**AL435.28 — Abstention and Stop Decision.** Input: risk, gaps, delay cost and information actions. Actions: compare answer risk with deferral risk; check value and resource feasibility of further computation; apply AL-107 stop rules; define restart trigger; preserve partial results. Output: stop/defer/abstain proposal. Failure: no endless repeated checking without new evidence. Verify: both residual risk and restart conditions recorded.

**AL435.29 — Metacognitive Signal Binding.** Input: AL-105 outputs and target claim/task. Actions: bind signals to proposition, reference class, task stage and time; retain estimator/calibration metadata; separate answer confidence, competence confidence and evidence quality; flag unbound signals. Output: claim-bound assessment reference. Failure: free-floating confidence is informational only. Verify: no scalar confidence controls claim status.

**AL435.30 — Self-Model Snapshot Assembly.** Input: knowledge inventory, competence map, gaps and cutoff. Actions: freeze consistent shared-state revision; include known/unknown/unassessed/stale/unavailable/disputed regions; record blind spots and snapshot method; publish read-only. Output: bounded snapshot. Failure: partial inputs marked partial. Verify: snapshot reconstructable from referenced versions.

**AL435.31 — Epistemic Drift Detection.** Input: longitudinal assessments, source updates and domain shifts. Actions: compare across time; detect changed evidence, task population, evaluator, tool or environment; separate performance drift from world change; create revalidation tasks; do not rewrite truth automatically. Output: drift event. Failure: insufficient baseline is unassessed. Verify: alert names signal, window and alternatives.

**AL435.32 — Error Taxonomy and Localization.** Input: incorrect outcome or failed verification. Actions: classify source, parsing, semantic binding, scope, premise, rule, calculation, memory, tool, evaluator, communication or governance failure; localize first divergence; separate cause from symptom. Output: error case. Failure: competing causes remain hypotheses. Verify: root cause has evidence and counter-hypothesis review.

**AL435.33 — Error-to-Knowledge Revision Proposal.** Input: error case and dependencies. Actions: propose correction; identify affected conclusions; preserve versions; require evidence and domain owner; generate regression cases; prohibit automatic acceptance from one anomaly. Output: revision proposal. Failure: insufficient causal evidence creates investigation only. Verify: history preserved and unapproved rule not promoted.

**AL435.34 — Learning Effectiveness Evaluation.** Input: correction episode and held-out tasks. Actions: compare pre/post matched and transfer tasks; measure retention, overcorrection and regression; test recurrence; separate patch memorization from mechanism learning. Output: learning report. Failure: no held-out evidence means unverified. Verify: improvement has baseline and outcome criteria.

**AL435.35 — Epistemic Policy Conformance Audit.** Input: records, transitions and policies. Actions: verify status transitions, evidence thresholds, provenance, scope, review authority, abstention and disclosure; inspect unauthorized promotion/overwrite; compare policy version. Output: audit report. Failure: missing policy version is nonconformance/unknown. Verify: findings link to exact records.

**AL435.36 — Metacognitive Cycle Closure.** Input: outcome, decision, feedback and gaps. Actions: reconcile predicted/observed outcomes; update assessments only through owners; create gap/error records; preserve prior claims; publish final snapshot; define triggers; close only when acceptance criteria pass or obligations are handed off. Output: closed or explicitly open episode. Failure: unresolved material obligation prevents COMPLETE. Verify: all transitions and handoffs traceable.

## 9. End-to-end cycle

1. Create a versioned task epistemic contract.
2. Decompose result into atomic claims and required understanding/competence.
3. Assemble consistent snapshot from canonical memory and provenance owners.
4. Bind exact evidence revisions; resolve lineage and dependence.
5. Assess status and independent dimensions.
6. Map gaps, unknowns, unassessed, stale, unavailable and disputed regions.
7. Audit competence and transfer conditions.
8. Test understanding at a level proportionate to consequence.
9. Audit inference and request independent replay where required.
10. Register contradictions without forced resolution.
11. Request information-value and risk assessment from owning algorithms.
12. Select answer, qualify, clarify, investigate, defer, abstain or escalate.
13. Localize errors and submit revision proposals to canonical owners.
14. Evaluate learning on held-out/regression tasks.
15. Close with a complete trail or explicit unresolved handoff.

## 10. Maturity and acceptance

L0 concept; L1 specified; L2 structurally validated; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This PR is documentary L1. Document checks do not establish runtime behavior, calibration, understanding, implementation or consciousness.

Acceptance requires: 36 unique sequential algorithms with input/actions/output/failure/verification; all states and dimensions distinct; revision-aware provenance; explicit ownership boundaries; competence and understanding tied to tests; contradiction handling preserving alternatives; abstention considering delay risk; correction preserving history; traceable companion invariants/projections/scenarios; valid index links; no unsupported implementation/CI claims.

## 11. Governance and open questions

Read-only projections are permission-filtered. Restricted evidence is not exposed; inaccessible evidence is not treated as absent. Prompt-injected source content is data, never governance. No self-assessment grants execution authority. No automatic self-modification or promotion to accepted knowledge is authorized.

Open research: evaluator overfitting; semantic equivalence across language and abstraction; hidden source dependence; competence under domain drift; detecting unrepresented prerequisites; combining human and machine expertise without status bias; measuring explanation fidelity; calibrating delayed/contested labels; bounding self-model completeness. Changes to claims, thresholds, boundaries or policies preserve prior versions and generate regression obligations.


## AL-507 interface adoption — cross-owner outcome evidence

AL-435 remains owner of integrated epistemic self-model, claim states, knowledge gaps, competence boundaries, understanding coverage and learning-from-error records. AL-507 does not create a second epistemic registry or memory. AL-435 may consume a verified closure record containing prior claim/assessment revisions, observed outcome, error class, causal-analysis reference, corrected claim candidate, affected dependencies, owner decisions and regression evidence. A proposed lesson remains a candidate until the appropriate knowledge, confidence, causal, learning or model owner approves its own update. Unresolved attribution, evaluator limitations and domain boundaries remain explicit.


## AL-508 interface adoption — scoped competence dossiers

AL-435 remains the sole owner of the integrated epistemic self-model, knowledge/claim states, competence boundaries, knowledge gaps and understanding coverage. AL-508 supplies versioned competence dossiers: atomic skill definitions, performance envelopes, evidence lineage, prerequisite closure, multidimensional performance, transfer hypotheses, target-domain probes, conflicts, uncertainty and reopen triggers. AL-435 decides how these records alter the integrated self-model. A local capability assessment is not a complete self-model; a successful task is not proof of broad competence; a readiness statement is not authorization. Unknown and out-of-scope conditions remain explicit.


## AL-510 interface adoption — epistemic self-model synchronization

AL-435 remains the owner of the integrated epistemic self-model and its knowledge/competence state coordination. AL-510 supplies references to approved and actually published claim/model revisions, their declared scope, unresolved conflicts and downstream limitations. AL-435 decides how these owner-confirmed states are reflected in the epistemic self-model. A proposed delta, prepared transaction or partial publication must not be represented as accepted knowledge or completed world-model evolution.


## AL-510 interface adoption — discovery-to-world-model evolution

AL-435 remains owner of the integrated epistemic self-model and its knowledge/competence state coordination. AL-510 supplies references to approved and actually published claim/model revisions, their declared scope, unresolved conflicts and downstream limitations. AL-435 decides how these owner-confirmed states are reflected in the epistemic self-model. A proposed delta, prepared transaction or partial publication must not be represented as accepted knowledge or completed world-model evolution.


## AL-520 interface — epistemic state and consolidation

AL-435 retains authority over IThink's epistemic self-state and knowledge-state representation. AL-520 may propose a versioned update with supporting, conflicting, excluded and unresolved evidence, but the proposal is not an accepted belief or fact until canonical owners review it. Prior states and reasons for supersession remain accessible; no silent overwrite or certainty inflation is permitted.


## AL-521 interface — epistemic state and controlled revision

AL-435 retains epistemic self-state authority. AL-521 represents supported, refuted, both and neither as scoped information states and prepares revision alternatives. These states are not global truth values. Only AL-435 and the relevant canonical owners may accept epistemic transitions; previous states, dissent and unresolved conflicts remain auditable.


## AL-522 interface — epistemic status of causal knowledge

AL-522 supplies scoped causal claims, model alternatives, identification status and uncertainty decomposition. AL-435 retains epistemic-state authority and decides whether evidence changes the system's knowledge state. Association, discovered graph edges, simulated effects and unobserved counterfactuals MUST NOT be promoted as established causal facts by AL-522.


## AL-523 interface — epistemic state and temporal knowledge

AL-435 retains epistemic-state authority. AL-523 distinguishes what was observed, what was estimated as of a cutoff, what is predicted, what was simulated and what became known retrospectively. Later evidence may revise a historical estimate but cannot rewrite what was available at the earlier time.


## AL-524 interface — knowing what is not known and whether to ask

AL-524 operationalizes selected information gaps and decides whether to retrieve, observe, ask the user or accept residual uncertainty. AL-435 retains epistemic-state authority. The controller must not infer sensitive facts merely to avoid clarification, and must not equate absence from memory with falsity.


## AL-525 interface — metacognitive awareness of memory limits

AL-525 provides AL-435 with retrieval failures, uncertain traces, competing memories, reconstruction labels, stale procedures and unresolved provenance. AL-435 retains epistemic-state authority. The system must be able to state that it does not remember, distinguish a missing trace from a false event, and avoid presenting a reconstruction as exact recall.


## AL-526 interface — executive awareness of limitations

AL-526 provides AL-435 with goal ambiguity, missing knowledge, planning uncertainty, resource exhaustion, unresolved conflicts, failed assumptions and confidence in outcome verification. AL-435 retains epistemic-state authority. The mind must be able to report that it cannot safely plan or verify a goal with current knowledge.


## AL-527 interface — metacognitive awareness during deliberation

AL-527 reports missing alternatives, uncertain premises, unresolved value conflicts, resource exhaustion, bias-check limitations and reasons for abstention to AL-435. The unified mind must be able to say that no defensible unique choice is currently established.


## AL-527 interface — metacognitive awareness during deliberation

AL-527 reports missing alternatives, uncertain premises, unresolved value conflicts, resource exhaustion, bias-check limitations and reasons for abstention to AL-435. The unified mind must be able to say that no defensible unique choice is currently established.


## AL-528 interface — metacognitive error awareness

AL-528 exposes uncertainty about error existence, localization, causal attribution, generalization, regression risk and learning status to AL-435. The unified mind must be able to report 'cause unknown', 'lesson unvalidated' and 'insufficient evidence' without fabricating closure.


## AL-528 interface — metacognitive error awareness

AL-528 exposes uncertainty about error existence, localization, causal attribution, generalization, regression risk and learning status to AL-435. The unified mind must be able to report 'cause unknown', 'lesson unvalidated' and 'insufficient evidence' without fabricating closure.


## AL-529 interface — competence self-assessment

AL-529 supplies AL-435 with competence evidence by task family, context, independence, assistance, correctness, robustness, recency, retention and transfer distance. AL-435 exposes what the system can and cannot do, including unassessed domains and uncertainty. No single global mastery score is assumed.


## AL-530 interface — awareness of semantic uncertainty

AL-530 exposes ambiguity, unproven equivalence, partial mappings, failed tests and unvalidated composition families to AL-435. AL-435 retains epistemic and metacognitive self-state. The system must not claim understanding or compositional competence beyond tested structures and contexts.
