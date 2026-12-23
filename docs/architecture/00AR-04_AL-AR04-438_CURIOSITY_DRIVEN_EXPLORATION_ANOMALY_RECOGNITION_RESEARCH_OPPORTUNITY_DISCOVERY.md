# AL-AR04-438 — Curiosity-Driven Exploration, Anomaly Recognition & Research Opportunity Discovery

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Parent context:** AL-AR04-437 conceptual abstraction and generalization.  
**Research execution owner:** AL-AR04-429 Scientific Discovery, Hypothesis Testing & Evidence Synthesis.  
**Decision owner:** AL-AR04-427 Decision Making, Value Evaluation & Choice Intelligence.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and precise scope

AL-438 specifies the *pre-inquiry discovery layer* of the unified IThink cognitive system: how it maintains openness to observations and knowledge outside the current task, notices deviations from expectations, recognizes potentially meaningful anomalies, discovers neglected or underexplored regions of its knowledge landscape, and constructs a traceable portfolio of research opportunities.

AL-438 answers:
- What deserves attention as potentially unknown, surprising, inconsistent, neglected or newly accessible?
- Which observation or relation is unexpected relative to which explicit expectation, model, context and measurement process?
- Is a deviation likely to be an artifact, ordinary variation, known exception, model limitation or a potentially informative anomaly?
- What kinds of unknowns remain invisible because the current vocabulary, categories, instruments, sampling frame or research agenda exclude them?
- Which research opportunity objects should be retained, connected, monitored, revisited or handed to the decision and scientific-inquiry owners?

AL-438 does **not** conduct a scientific study, create or validate scientific hypotheses, choose an experimental design, analyze experimental data, establish scientific truth, or authorize an experiment. Those responsibilities belong to AL-429 and relevant domain authorities. AL-438 creates and maintains research-opportunity candidates and their discovery context; AL-427 owns decision trade-offs and selection; AL-429 owns the selected research episode and scientific lifecycle.

This distinction is mandatory:
- **AL-438:** open-world attention, anomaly/opportunity recognition, opportunity portfolio, curiosity-driven exploration signals, neglected-space mapping and handoff.
- **AL-427:** decision framing, criteria, preference/value models, trade-offs, ranking, recommendation and deferral among options.
- **AL-429:** question formulation for a selected inquiry, competing hypotheses, predictions, study design, measurements, analysis, evidence evaluation, reproduction/replication and claim reporting.
- **AL-417:** supervision of real-world observation/action execution and verification of outcomes.
- **AL-413:** durable knowledge and governed model changes.

AL-429 already has an epistemic-gap detector (AL429.01) and next-question/experiment generation (AL429.35). AL-438 must not reproduce those algorithms as a second research lifecycle. Its additional responsibility is *cross-episode, longitudinal, open-world opportunity discovery*: aggregating signals across time, domains, modalities, abandoned inquiries, unexplained observations, changes in available instruments/data, and unvisited regions of the knowledge landscape. It prepares opportunity candidates for AL-427/429; it does not replace their owners.

## 2. Architectural ownership and dependency contracts

| Owner | Canonical responsibility | AL-438 relationship |
|---|---|---|
| AL-073 | one Cognitive Identity, shared runtime and state | all exploration belongs to the same mind; no autonomous sub-agent identity |
| AL-113 / AL-423 | canonical World Model, entities, events, relations and synchronization | consume snapshots and submit candidate annotations; do not create a shadow world model |
| AL-114/115 | perception and multimodal binding | consume modality-grounded observations and quality metadata |
| AL-116 | stable entity identity | preserve canonical identities and correspondence |
| AL-117/118/119 | association, retrieval and chunking | request candidate associations/retrieval; preserve owner provenance |
| AL-120 | typed bindings, constraints and invariants | use typed observation and context contracts |
| AL-179/180 | categorization and structural analogy | consume category and analogy results with disanalogies; do not duplicate learners |
| AL-421 | claim quality, evidence and calibration | request claim-specific quality assessments; do not assign scientific support |
| AL-427 | decision framing, preference models and trade-off analysis | submit opportunity candidates; AL-427 decides priority/recommendation |
| AL-428 | creative framing and candidate concepts | accept candidate reframings; distinguish creative novelty from evidential support |
| AL-429 | scientific inquiry lifecycle | hand off selected opportunity; AL-429 creates question/hypotheses/design and performs inquiry |
| AL-413 | durable knowledge and model governance | request governed archival or canonical updates; never self-promote discoveries |
| AL-418 | episodic and temporal memory | consume episode history and preserve temporal lineage |
| AL-417 | real-world observation/action lifecycle | request permitted observations; never dispatch or certify physical action |
| AL-434 | resource telemetry and homeostatic budgets | receive exploration budgets and pause/defer signals |
| AL-435/436/437 | epistemic state, meaning integration, abstraction/generalization | use knowledge gaps, integrated episodes and abstraction boundaries; do not duplicate these functions |
| AL-105/107/386/416 | metacognition, risk, authority and planning | respect competence, risk, authorization and plan boundaries |
| AL-420 | unified orchestration | schedule shared cognitive procedures without creating independent agents |

Unavailable owner output must remain unavailable/unknown/blocked. AL-438 cannot silently substitute a local unreviewed algorithm.

## 3. Operational definitions

- **Expectation record:** a versioned prediction, distribution, rule, model output, anticipated event or declared absence, bound to its conditions and provenance.
- **Deviation:** a measured or reported difference between an observation and an expectation, including direction, magnitude, uncertainty and comparison context.
- **Surprise:** a relation between an observation and a declared expectation under a specified model and context. It is not automatically importance, novelty or truth.
- **Anomaly candidate:** a deviation that survives initial checks for identity, data quality, known conditions and obvious protocol/instrument errors, but remains unresolved or potentially informative.
- **Artifact candidate:** a possible deviation generated by measurement, preprocessing, selection, transmission, labeling, calibration, software or protocol failure.
- **Research opportunity:** a persistent, versioned candidate that identifies a potentially valuable unknown, anomaly, unexplored relation, capability gap, newly accessible observation space or unresolved cross-domain pattern.
- **Known unknown:** a question or uncertainty already represented in the system.
- **Unknown unknown candidate:** a region or phenomenon not yet represented as a specific question, inferred from systematic coverage gaps, unexplained residuals, blind spots, or new observational affordances. It is a candidate class, not proof that the system has enumerated all unknowns.
- **Neglected region:** a region of a declared search/knowledge space with low observation or inquiry coverage relative to a stated sampling/coverage model.
- **Serendipitous encounter:** an unexpected but potentially useful observation or information connection arising outside the immediate declared target of an inquiry.
- **Curiosity signal:** an internal control signal indicating that additional information or exploration may reduce a meaningful knowledge gap or reveal a useful new structure. It is not a human feeling or proof of consciousness.
- **Opportunity portfolio:** a versioned set of related research-opportunity candidates, their lineage, state, coverage, dependencies and handoff status.
- **Preparedness context:** the concepts, instruments, methods, domain competence and relational knowledge that allow an unexpected observation to be noticed and interpreted.
- **Exploration:** bounded acquisition or inspection of information to improve knowledge of an uncertain or unrepresented region, not necessarily to maximize immediate task reward.
- **Exploitation:** use of sufficiently understood knowledge or models to achieve an already specified objective. AL-438 may expose exploration/exploitation balance signals but does not choose organizational priorities.

## 4. Normative principles

1. **One cognitive identity.** Curiosity and exploration are control processes of the unified mind, not independent agents.
2. **Expectation must be explicit.** Surprise is always relative to a versioned expectation, model, context and measurement process.
3. **Surprise is not truth.** High deviation does not establish a new phenomenon, causal relation, discovery or importance.
4. **Artifact-first discipline.** Data integrity, instrument, calibration, synchronization, sampling and protocol explanations are assessed before interpreting a deviation as a world phenomenon.
5. **Preserve unexpected observations.** An observation outside the current task is not discarded merely because it was not requested.
6. **No forced explanation.** Unresolved anomalies may remain unresolved; the system must not invent a plausible story to close the gap.
7. **Multiple explanation classes coexist.** World phenomenon, model misspecification, context shift, measurement artifact, ordinary variability and data error remain distinct alternatives.
8. **Open-world humility.** Coverage maps describe only declared and observable spaces; they cannot prove that all unknowns have been found.
9. **Prepared attention.** Exploration combines domain knowledge with deliberate exposure to unfamiliar sources, modalities, tools and cross-domain connections.
10. **Serendipity is governed.** Unexpected encounters can be captured and examined, but not treated as magical or inherently valuable.
11. **Novelty is multidimensional.** New to this system, new to a domain, new to a source, structurally unusual and globally unprecedented are different claims.
12. **Interest is not priority.** Curiosity, novelty, importance, feasibility, cost, risk and expected value are separately represented.
13. **No universal curiosity score.** Signals such as surprise, uncertainty reduction, coverage gain, potential impact, novelty and cost remain separately inspectable.
14. **Negative and null observations matter.** Repeated absence, non-events and failed expectations can reveal coverage or model limitations, if observation sensitivity is adequate.
15. **No selection bias concealment.** The system records which sources, domains, modalities and regions it has not inspected.
16. **Cross-domain connection is a candidate.** A surprising association or analogy requires AL-180/429 validation before it can support a scientific claim.
17. **Longitudinal context matters.** A deviation may be meaningful only after comparison across time, states, instruments or versions.
18. **Opportunity lifecycle is not research lifecycle.** AL-438 manages discovery candidates; AL-429 owns actual inquiry episodes.
19. **Decision authority remains external to AL-438.** AL-427 owns prioritization and choice; AL-416/386 own planning authorization and risk.
20. **Bounded resource use.** Exploration is interruptible, budgeted and subordinate to homeostatic constraints and mandatory obligations.
21. **Human/domain expertise remains valid.** High-consequence or specialized opportunities may require expert review before inquiry.
22. **No self-modification from surprise.** Anomaly discovery cannot change system policy, code, identity, memory governance or canonical truth automatically.
23. **Provenance is end-to-end.** Opportunity candidates retain exact observation, expectation, model, context and source revisions.
24. **Curiosity does not prove consciousness.** Functional information-seeking signals must not be described as subjective experience.

## 5. Opportunity taxonomy

An opportunity candidate may have multiple typed triggers, without collapsing them:

1. **Prediction residual:** observation differs from model expectation.
2. **Repeated residual cluster:** similar unexplained deviations recur across independent episodes.
3. **Contradiction cluster:** trusted claims, models or observations conflict within overlapping scope.
4. **Boundary anomaly:** behavior changes near an operating, temporal, spatial or contextual boundary.
5. **Rare-event candidate:** low-frequency event whose detection depends on exposure and sampling sensitivity.
6. **Unexpected absence:** an expected event is not observed under a measurement process with declared detection capability.
7. **Unexplained temporal change:** change point or trajectory differs from prior patterns.
8. **Cross-modal disagreement:** modalities disagree beyond known alignment or sensor uncertainty.
9. **Cross-domain structural connection:** a possible relation between domains not yet represented or validated.
10. **Coverage gap:** a declared region, population, context, variable range or modality remains unobserved.
11. **Representation blind spot:** available categories or schemas cannot express an observation without loss or forced misclassification.
12. **Tool-enabled opportunity:** a new instrument, dataset, method or resolution makes a previously inaccessible phenomenon observable.
13. **Methodological opportunity:** a measurement, simulation or analysis method could distinguish previously confounded possibilities.
14. **Unresolved negative result:** an outcome remains unexplained or is informative about a boundary, sensitivity or assumption.
15. **External discovery signal:** a new publication, dataset, public observation or expert report suggests a relevant gap, subject to source rights and verification.

## 6. Canonical AL-438 data contracts

AL-438 maintains opportunity candidates and exploration lineage. It does not own scientific claims, research protocols, raw measurement custody or canonical world facts.

### 6.1 ExplorationContext
context_id; cognitive_identity_ref; shared_state_revision; active_goal_refs; active_research_episode_refs; declared_domains; permitted_sources; modality_availability; competence_profile_ref; resource_budget_ref; policy_revision; time_window; context_version.

### 6.2 ExpectationSnapshot
expectation_id; owner_ref; owner_revision; expected_event_or_value; predicted_distribution_or_interval; conditions; context_ref; time_horizon; confidence_or_uncertainty_ref; model_assumptions; known_exceptions; generated_at.

### 6.3 DeviationRecord
deviation_id; observation_ref; expectation_ref; comparison_method; observed_value_or_structure; expected_value_or_structure; difference_representation; measurement_uncertainty_ref; context_alignment; temporal_alignment; source_lineage; initial_status.

### 6.4 AnomalyCandidate
anomaly_id; deviation_refs; anomaly_family; recurrence_pattern; independence_groups; candidate_explanations; artifact_checks; affected_domains; severity_description; novelty_claim_level; unresolved_questions; owner_review_state; version.

### 6.5 CoverageMap
coverage_id; domain_or_space_ref; dimensions; observed_regions; unobserved_regions; sampling_frame; observation_density; resolution; source_diversity; modality_coverage; temporal_coverage; known_blind_spots; completeness_limitations; version.

### 6.6 OpportunityCandidate
opportunity_id; trigger_refs; opportunity_type; phenomenon_or_gap_description; context; evidence_lineage; related_entities_and_concepts; known_unknown_or_unknown_unknown_candidate; novelty_dimensions; potential_questions; alternative_explanations; dependencies; affected_domains; unresolved_requirements; status; revision.

### 6.7 CuriositySignalProfile
signal_id; opportunity_ref; surprise_signal; uncertainty_reduction_potential; coverage_gain_potential; representational_gap; cross_domain_distance; recurrence; expected_information_value_estimate; source_reliability; exploration_cost_estimate; risk_ref; signal_model_version; calibration_status. These dimensions must remain independently inspectable; no universal scalar is required.

### 6.8 OpportunityRelation
relation_id; source_opportunity_ref; target_opportunity_ref; relation_type; supporting_evidence; competing_relation_types; confidence_status; provenance. Relation types include duplicate-of, related-to, possible-common-source, possible-common-mechanism, prerequisite-for, refines, contradicts, subsumes and independent-of.

### 6.9 ExplorationProbe
probe_id; opportunity_ref; question_to_resolve; information_source_or_tool; allowed_observation_mode; expected_information; cost_and_risk; stopping_condition; permission_requirements; execution_owner; status. A probe is a bounded information-gathering proposal, not authorization to conduct a physical experiment.

### 6.10 ResearchOpportunityPortfolio
portfolio_id; scope; opportunity_refs; relation_graph_revision; coverage_map_refs; review_policy; priority_owner_ref; created_at; version; archival_policy.

### 6.11 OpportunityHandoff
handoff_id; opportunity_ref; recipient_owner; handoff_contract; context_and_lineage; unresolved_artifacts; suggested_question_seeds; decision_state_ref; acceptance_state; resulting_AL429_episode_ref; handoff_version.

### 6.12 ExplorationAudit
audit_id; context_revision; scanned_sources; excluded_sources_and_reasons; scan_window; detection_procedure_version; budget_consumed; opportunities_created_or_updated; missed-signal_review; false_alarm_review; privacy_and_rights_check; reviewer; outcome.

## 7. Thirty-six algorithms

Each algorithm is a normative procedure specification. The presence of an algorithm description does not imply implementation or successful execution.

**AL438.01 — Open an exploration context.** Inputs: shared cognitive state, current goals, active research episodes, domain competence, permissions, source availability and resource budget. Operations: snapshot exact owner revisions; record the current task and non-task observation scope; enumerate allowed domains, modalities, tools and source classes; bind the AL-434 budget; declare excluded or inaccessible regions; set time and stopping bounds. Output: ExplorationContext. Failure: missing policy, identity or budget yields BLOCKED. Verify: context can be reconstructed from owner revisions.

**AL438.02 — Collect expectation snapshots.** Inputs: active World Model predictions, rules, plans, event expectations and measurement models. Operations: retrieve owner-issued expectation records; preserve their conditions, scope, uncertainty and known exceptions; reject expectations without revision/provenance; distinguish explicit prediction from informal assumption; retain competing expectations. Output: versioned ExpectationSnapshot set. Failure: no expectation means no surprise claim, though exploratory observation can continue. Verify: each comparison names its expectation source.

**AL438.03 — Align observation and expectation.** Inputs: observation references, expectation snapshots and context. Operations: resolve entity identity and temporal alignment; compare units, coordinate systems, modality, population, sampling and operating conditions; mark mismatched context; distinguish missing observation from observed absence; record transformation steps. Output: aligned comparison candidates. Failure: non-comparable data returns NOT_COMPARABLE. Verify: comparison can be replayed with identical transformations.

**AL438.04 — Detect prediction residuals.** Inputs: aligned observation/expectation pairs. Operations: compute or characterize residual under owner-defined comparison semantics; retain sign, magnitude, structure, interval and uncertainty; distinguish point residual, distributional deviation, relational mismatch and event-sequence mismatch; avoid arbitrary thresholds; refer statistical calibration to owner. Output: DeviationRecord. Failure: invalid uncertainty/model semantics yields INDETERMINATE. Verify: residual method and thresholds are explicit.

**AL438.05 — Detect repeated residual patterns.** Inputs: deviation history and lineage groups. Operations: compare residual structure across episodes; group only when entities, context, measurement and model revisions are compatible; detect repeated patterns across independent source lineages; separate recurrence from duplicated data; preserve temporal ordering. Output: recurrence candidates. Failure: dependence unknown prevents independent recurrence claim. Verify: group membership and independence rationale are traceable.

**AL438.06 — Detect cross-model contradictions.** Inputs: versioned claims, predictions, observations and overlapping scopes. Operations: locate claims whose conditions overlap; compare logical polarity, temporal validity, population, units and assumptions; distinguish true contradiction from scope mismatch, stale revision or terminology mismatch; create conflict candidate with both paths. Output: contradiction opportunity. Failure: scope alignment unknown leaves conflict unresolved. Verify: contradiction is reproducible from exact versions.

**AL438.07 — Detect boundary and change-point candidates.** Inputs: longitudinal observations and model envelopes. Operations: inspect temporal, spatial, parameter and context boundaries; compare regime summaries with measurement resolution; separate abrupt transition from gradual drift; record candidate breakpoint and uncertainty; route statistical confirmation to AL-429 or relevant owner. Output: boundary anomaly candidate. Failure: sampling gaps or sensor changes make boundary status uncertain. Verify: breakpoint procedure and sensitivity are documented.

**AL438.08 — Detect unexpected absence.** Inputs: expectation of an event and observation process. Operations: verify the event was expected under the exact conditions; estimate whether observation opportunity and detection sensitivity were adequate using owner data; distinguish not observed, not measured, inaccessible, censored and true zero; preserve false-negative possibility. Output: absence anomaly candidate. Failure: insufficient detection capability means absence cannot be inferred. Verify: detection process and observation window are recorded.

**AL438.09 — Detect cross-modal disagreement.** Inputs: modality-bound observations and alignment metadata. Operations: compare independently grounded modality claims; inspect synchronization, calibration, occlusion, resolution and transformation; determine whether disagreement exceeds declared measurement uncertainty; preserve modality-specific source outputs; do not average incompatible readings. Output: cross-modal anomaly candidate. Failure: alignment/quality unavailable yields UNRESOLVED. Verify: raw modality references remain accessible to authorized owners.

**AL438.10 — Run artifact-first diagnosis.** Inputs: anomaly candidate, measurement provenance, data pipeline and protocol revisions. Operations: check identity, duplicate ingestion, clock drift, calibration, units, sensor state, preprocessing, software version, sampling, labeling and protocol deviations; classify each check as tested, untested, failed or not applicable; do not delete anomaly when artifact checks are incomplete. Output: artifact assessment. Failure: critical checks unavailable prevents promotion beyond provisional anomaly. Verify: each disposition cites its evidence.

**AL438.11 — Separate anomaly from ordinary variability.** Inputs: residual history, known distributions, context and uncertainty. Operations: request owner-calibrated baseline; compare variation under same conditions; inspect subgroup/rare-event structure; distinguish unusual-but-expected tails from model failure; retain distribution uncertainty and multiple-testing effects. Output: anomaly classification with calibration status. Failure: no adequate baseline means UNCALIBRATED. Verify: thresholds and false-alarm limits are justified.

**AL438.12 — Preserve unresolved anomalies.** Inputs: artifact-assessed candidates. Operations: assign persistent identity; preserve observations, expectations and owner revisions; mark unresolved causes; define revisit triggers; avoid forcing a category or deleting low-confidence cases; link to episodic memory. Output: durable anomaly candidate record under owner governance. Failure: canonical storage unavailable yields queued handoff, not shadow storage. Verify: historical versions and lineage remain retrievable.

**AL438.13 — Construct coverage maps.** Inputs: declared domain, variables, populations, modalities, time and sources. Operations: define the map's bounded universe; enumerate sampled/observed regions; estimate density only where sampling semantics permit; identify unsampled strata, missing modalities and temporal gaps; record resolution and known blind spots. Output: CoverageMap. Failure: undefined universe prevents coverage percentage claims. Verify: map states what it cannot represent.

**AL438.14 — Detect representation blind spots.** Inputs: observations that fail current typed binding/category/schema representation. Operations: collect unresolved features and forced mappings; identify information lost by current vocabulary; compare AL-120 constraints and AL-179 categories; distinguish genuinely novel structure from parser/perception failure; propose missing relation or dimension. Output: representation-gap opportunity. Failure: upstream grounding absent yields perception issue, not conceptual discovery. Verify: original input and failed representation path retained.

**AL438.15 — Discover cross-domain opportunity candidates.** Inputs: opportunity signals, AL-180 analogy mappings and AL-437 abstractions. Operations: identify potentially related structures across distant domains; preserve structural correspondences and disanalogies; test whether link is already known in each domain; record alternative explanations and mapping uncertainty; avoid causal language. Output: cross-domain opportunity candidate. Failure: only lexical similarity yields low-evidence candidate. Verify: relation map is explicit and independently inspectable.

**AL438.16 — Detect tool-enabled observation opportunities.** Inputs: new instrument, dataset, sensor, resolution, algorithm or access capability. Operations: compare capability envelope with previous coverage limits; identify newly observable variables, scales or populations; inspect calibration, rights, permissions and limitations; link tool capability to previously inaccessible opportunity regions. Output: tool-enabled opportunity. Failure: tool claims unverified remain hypothetical. Verify: capability source and access conditions are recorded.

**AL438.17 — Detect method and measurement opportunities.** Inputs: confounded questions, unresolved models and available methods. Operations: identify whether a new measurement, contrast, sensor or computational method could discriminate candidate explanations; state what uncertainty it may reduce; distinguish measurement development from hypothesis testing; route design to AL-429. Output: methodological opportunity candidate. Failure: method cannot distinguish alternatives means no claimed information gain. Verify: expected discriminating outcomes are specified as a proposal only.

**AL438.18 — Recognize serendipitous encounters.** Inputs: observations and information encountered outside current task targets. Operations: record original task context and why encounter was unexpected; capture source and expertise context; classify theory-led, observer-led, error-borne, network-emergent or other evidence-grounded mechanism; run artifact checks; preserve encounter without assigning intrinsic value. Output: serendipity candidate. Failure: retrospective narrative without source evidence is marked anecdotal. Verify: unexpectedness is relative to a recorded task/expectation.

**AL438.19 — Distinguish novelty levels.** Inputs: candidate and relevant knowledge/source indexes. Operations: check whether new to current task, current system, local corpus, domain literature or broader scientific record; record search coverage and date; distinguish not-found from proven-absent; identify duplicate or rediscovery risk; avoid global priority claims. Output: multidimensional novelty profile. Failure: literature coverage incomplete blocks global novelty claim. Verify: every novelty label includes search boundary.

**AL438.20 — Generate unknown-unknown candidates from coverage deficits.** Inputs: coverage maps, unresolved representation gaps and new observational affordances. Operations: identify systematic blind regions; describe the type of phenomenon that could remain invisible; state why current search cannot name it specifically; propose bounded probes to expose new observations; never claim enumeration of all unknown unknowns. Output: unknown-unknown opportunity candidate. Failure: no defined coverage boundary yields speculative-only status. Verify: candidate is tied to explicit blind spot or capability limit.

**AL438.21 — Detect neglected research regions.** Inputs: longitudinal research portfolio and coverage maps. Operations: compare attention and observation across declared domain regions; distinguish neglect from irrelevance, infeasibility or ethical exclusion; inspect source-language, institution, population and modality imbalance; identify persistent undercoverage. Output: neglected-region candidate. Failure: portfolio visibility incomplete prevents global neglect claim. Verify: denominator and exclusion reasons are explicit.

**AL438.22 — Detect unexplained negative and null patterns.** Inputs: negative results, failed expectations and measurement sensitivity records. Operations: group comparable negative outcomes; inspect whether sensitivity, power, sampling and measurement permit interpretation; identify recurring boundaries or failed assumptions; avoid equating null with no phenomenon; link to existing AL-429 episode. Output: negative-pattern opportunity. Failure: inadequate sensitivity yields uninformative absence. Verify: negative result lineage and detectability retained.

**AL438.23 — Build opportunity candidates from multiple signals.** Inputs: anomaly, coverage, contradiction, tool and external signals. Operations: create candidate with trigger set; preserve each signal independently; state proposed phenomenon/gap without asserting explanation; attach competing interpretations and required evidence; assign provisional status. Output: OpportunityCandidate. Failure: no traceable trigger means reject as unsupported idea. Verify: candidate decomposes into its source signals.

**AL438.24 — Merge, split and relate opportunity candidates.** Inputs: candidate portfolio and OpportunityRelation proposals. Operations: detect duplicates, shared sources, possible common causes, prerequisites, refinement, contradiction and independence; preserve separate identities when evidence does not justify merge; allow split when one candidate contains distinct questions; update graph version. Output: relation graph revision. Failure: ambiguous relation remains typed as POSSIBLE, not canonical. Verify: merge/split history is reversible and traceable.

**AL438.25 — Estimate exploration information potential.** Inputs: opportunity candidate and possible bounded probes. Operations: state which uncertainty, coverage gap or representation limitation a probe may reduce; enumerate possible outcomes and how each changes current knowledge; distinguish expected information gain from expected practical utility; record model dependence and uncertainty. Output: information-potential profile. Failure: no outcome-to-knowledge mapping means not estimable. Verify: each claimed information benefit has an explicit state-change pathway.

**AL438.26 — Maintain curiosity signal profile.** Inputs: anomaly, uncertainty, novelty, coverage, recurrence, cost and risk signals. Operations: retain each dimension separately; normalize only where justified; record calibration and model version; expose contradictory signals; never compress into a universal curiosity score. Output: CuriositySignalProfile. Failure: missing dimension remains UNKNOWN. Verify: profile permits independent inspection of all component signals.

**AL438.27 — Maintain exploration/exploitation balance signals.** Inputs: current goal load, uncertainty landscape, opportunity portfolio and AL-434 budget. Operations: estimate attention spent on known-goal execution versus open-ended exploration; detect prolonged neglect of exploration or excessive diversion; describe opportunity cost without selecting priorities; send signals to AL-427 and AL-420. Output: balance report. Failure: workload telemetry unavailable leaves balance unassessed. Verify: no automatic goal replacement occurs.

**AL438.28 — Generate bounded exploration probes.** Inputs: opportunity, source/tool access and resource constraints. Operations: define one question to resolve; specify permitted read-only retrieval, simulation or observation request; define expected information and stopping condition; state safety/ethics/rights checks; identify execution owner; do not create physical action authorization. Output: ExplorationProbe. Failure: required permissions absent means BLOCKED. Verify: probe is bounded, reversible where possible and owned by a permitted executor.

**AL438.29 — Select source-diversity probes.** Inputs: opportunity and known source distribution. Operations: identify missing domains, modalities, languages, populations and independent source lineages; avoid repeatedly sampling the easiest source; estimate relevance and bias; produce alternative source requests. Output: source-diversity probe proposal. Failure: source access unavailable is recorded as coverage limitation. Verify: diversity claim uses explicit source attributes.

**AL438.30 — Apply exploration budget and stopping policy.** Inputs: AL-434 resource state, urgency, risk and probe plan. Operations: request bounded CPU/memory/time/energy budget; reserve mandatory work; define interruption checkpoints; pause under thermal, resource or authority constraints; stop when marginal information potential is low, risk rises or budget expires; preserve resume state. Output: budgeted exploration disposition. Failure: homeostatic owner unavailable yields conservative defer. Verify: resource owner approves budget and stopping event is logged.

**AL438.31 — Route opportunities through decision ownership.** Inputs: OpportunityCandidate set and signal profile. Operations: create comparison packet with uncertainty, novelty, coverage, potential value, feasibility, risk and cost; submit alternatives to AL-427; preserve user/domain mandates and constraints; accept recommendation/deferral without overriding it; record dissent. Output: decision handoff. Failure: no authorized decision owner means no priority claim. Verify: AL-438 never emits binding strategic choice.

**AL438.32 — Handoff selected opportunity to AL-429.** Inputs: AL-427 selected or approved candidate and complete lineage. Operations: provide trigger observations, expectation snapshots, artifact checks, context, competing interpretations, coverage map, unresolved questions and access constraints; request AL-429 to formulate a research question and own the study; receive acceptance or rejection. Output: OpportunityHandoff and optional AL-429 episode reference. Failure: no acceptance keeps candidate in pending state. Verify: scientific inquiry starts only under AL-429 owner contract.

**AL438.33 — Maintain opportunity portfolio lifecycle.** Inputs: candidate set, handoffs, new signals and review schedule. Operations: maintain statuses DISCOVERED, TRIAGED, MONITORING, DEFERRED, HANDED_OFF, UNDER_INQUIRY, RESOLVED_WITHIN_SCOPE, MERGED, SPLIT, REJECTED, STALE or ARCHIVED; preserve reason and owner; reopen on new evidence. Output: versioned ResearchOpportunityPortfolio. Failure: status transition without evidence/owner is rejected. Verify: all transitions have actor, time, reason and lineage.

**AL438.34 — Monitor opportunity drift and recurrence.** Inputs: historical candidates and new observations. Operations: detect recurrence, changed context, resolved assumptions, stale source indexes and changing tool capabilities; distinguish world drift from measurement/model drift; update status without rewriting prior record; trigger review. Output: drift and recurrence events. Failure: no new data means status remains last-known, not current fact. Verify: drift event traces to changed revisions.

**AL438.35 — Audit missed signals and false alarms.** Inputs: confirmed anomalies, dismissed candidates and later discoveries. Operations: retrospectively assess missed-signal pathways; identify false alarms, thresholds, blind spots, source biases and over-filtering; preserve the audit's hindsight limitations; propose detection-policy changes through governance. Output: ExplorationAudit. Failure: incomplete archive limits audit conclusions. Verify: policy change is separately reviewed and versioned.

**AL438.36 — Close, defer or reopen an exploration cycle.** Inputs: context, portfolio changes, budget and handoff results. Operations: classify each opportunity disposition; retain unresolved cases; record exhausted sources and unvisited regions; create next review triggers; hand selected candidates to AL-427/429; preserve full audit and resume checkpoint. Output: COMPLETE, PARTIAL, DEFERRED or BLOCKED cycle. Failure: unresolved high-impact integrity issue prevents COMPLETE. Verify: every discovered candidate has explicit disposition and provenance.

## 8. End-to-end operational cycle

1. Open a shared-state exploration context and bind policy, competence and resource limits.
2. Collect versioned expectations from canonical owners.
3. Preserve observations both inside and outside current task scope.
4. Align observation and expectation using entity, time, unit, modality and context semantics.
5. Detect residuals, contradictions, boundaries, unexpected absences and cross-modal disagreement.
6. Run artifact-first diagnosis and ordinary-variability assessment.
7. Preserve unresolved anomalies with stable identities and full provenance.
8. Construct bounded coverage maps for declared spaces, tools, populations and modalities.
9. Inspect representation blind spots and underexplored regions.
10. Examine new tools, methods, external sources and cross-domain relations for newly accessible opportunities.
11. Capture serendipitous encounters without romanticizing chance or assigning unsupported value.
12. Distinguish local novelty, domain novelty and globally unverified novelty.
13. Construct opportunity candidates from independent signal records.
14. Relate, split or merge candidates only with traceable evidence.
15. Estimate information potential and maintain multidimensional curiosity signals.
16. Generate bounded probes with explicit permissions, expected information and stopping conditions.
17. Submit opportunity alternatives to AL-427 for decision and trade-off ownership.
18. Hand selected opportunities to AL-429 for formal scientific inquiry.
19. Maintain longitudinal portfolio state, recurrence, drift, missed-signal and false-alarm audits.
20. Close, defer or reopen the cycle without deleting unresolved opportunities.

## 9. Maturity, acceptance and limits

Maturity scale: L0 conceptual; L1 specified; L2 structurally audited; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This document proposes L1 only.

Acceptance requires:
- 36 sequential algorithms with explicit inputs, ordered operations, outputs, failure branches and verification;
- explicit non-overlap with AL-427 decision ownership and AL-429 scientific inquiry lifecycle;
- anomaly detection tied to versioned expectations, context and measurement quality;
- artifact-first checks before phenomenon interpretation;
- opportunity and coverage objects retaining provenance and unknowns;
- curiosity signals represented as multiple inspectable dimensions, not universal scalar;
- bounded probes, resource/permission checks and explicit handoff contracts;
- 63 invariants, 10 read-only projections and 96 unique validation scenarios;
- source dossier and repository indexes updated;
- no runtime, empirical detection performance, scientific discovery or CI success claimed without evidence.

Known limits:
- Surprise metrics depend on model quality and may be miscalibrated under distribution shift.
- A coverage map is always bounded by its declared universe and available sensors/sources.
- Rare-event detection is highly sensitive to sampling and observation exposure.
- Novelty search cannot prove global originality unless the search universe and completeness are established.
- Serendipity is difficult to operationalize and may be reconstructed retrospectively; provenance and contemporaneous expectations are essential.
- Exploration can create distraction, resource drain and confirmation bias; AL-427 and AL-434 retain their owners.
- Opportunity candidates are not hypotheses, facts, discoveries or permissions.
- Curiosity-like computation does not establish subjective experience.

## 10. Research questions

1. How can the system detect important anomalies without privileging only what its current models already predict?
2. How can it avoid over-filtering unusual but valid observations as noise?
3. How should surprise be calibrated when distributions drift or the model is misspecified?
4. How can a system represent unknown unknowns without pretending to enumerate them?
5. What source-diversity policy best reduces blind spots without indiscriminate retrieval?
6. How can curiosity signals remain interpretable and not collapse into reward hacking?
7. How can serendipitous encounters be distinguished from retrospective storytelling?
8. How can the system estimate when a new instrument changes the observable universe of research?
9. How should exploration budgets interact with mandatory work, energy, safety and long-horizon value?
10. How can false-negative anomaly audits be performed without hindsight bias?
