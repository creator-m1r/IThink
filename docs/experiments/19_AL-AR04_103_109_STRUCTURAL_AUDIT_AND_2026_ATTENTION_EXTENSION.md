# Structural Audit — AL-AR04-103 through AL-AR04-109 and 2025–2026 Attention Research Extension

**Date:** 2026-12-15  
**Repository:** creator-m1r/IThink  
**Branch:** main  
**Audit type:** structural inventory, targeted semantic-boundary review and research-gap analysis. This is not a full line-by-line execution audit of every algorithm.  
**Mandatory invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Scope and method

Fetched the current `main` versions of:

- `docs/architecture/00AR-04_AL-AR04-103_UNIFIED_COMMUNICATION_LANGUAGE_GROUNDING_SHARED_REFERENCE_MEANING_NEGOTIATION_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-104_UNIFIED_TEACHING_EXPLANATION_INSTRUCTION_FOLLOWING_KNOWLEDGE_TRANSMISSION_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-105_UNIFIED_METACOGNITION_SELF_MONITORING_CONFIDENCE_CALIBRATION_COGNITIVE_CONTROL_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-106_UNIFIED_OPEN_ENDED_INQUIRY_THEORY_COMPETITION_DISCOVERY_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-107_UNIFIED_UNCERTAINTY_IGNORANCE_EPISTEMIC_RISK_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-108_UNIFIED_VALUE_PREFERENCE_FORMATION_NORMATIVE_CHOICE_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-109_UNIFIED_ATTENTION_ECONOMY_SALIENCE_ALLOCATION_COGNITIVE_LOAD_GOVERNANCE.md`
- `docs/sources/01_KEY_SCIENTIFIC_SOURCES.md`
- `README.md`

The audit inspected headings, numbered algorithm sections, appendices, stated interfaces, invariants, experiments, evidence rules, bibliography and explicit predecessor/next links. The current repository files were inspected directly; conversational descriptions were not treated as source-of-truth.

## 2. Verified inventory

| Document | Primary numbered algorithms | Additional preserved / extension algorithms | Verified total | Main responsibility |
|---|---:|---:|---:|---|
| AL-AR04-103 | 18 | 0 | 18 | Language, grounding, shared meaning and communication |
| AL-AR04-104 | 24 | 6 preserved procedures in merge addendum | 30 | Teaching, instruction following, learning and knowledge transmission |
| AL-AR04-105 | 24 | 0 | 24 | Metacognitive monitoring, confidence and cognitive control |
| AL-AR04-106 | 18 | 0 | 18 | Open-ended inquiry, competing theories and discovery |
| AL-AR04-107 | 18 | 6 in v1.1 research extension | 24 | Uncertainty, ignorance and epistemic risk |
| AL-AR04-108 | 18 | 0 | 18 | Value, preference formation and normative choice |
| AL-AR04-109 v1.0 | 18 | 6 in v1.1 research extension | 24 | Attention allocation, salience, load and cognitive-resource governance |

**Total across these seven documents: 156 procedures**, counting AL-AR04-104's six explicitly preserved appendix procedures, AL-AR04-107's six v1.1 algorithms and AL-AR04-109's six v1.1 algorithms. This is a document inventory, not a count of implemented or independently validated software functions.

### Important correction to conversational assumptions

AL-AR04-108 and AL-AR04-109 both already existed in `main` before this audit. AL-AR04-108 explicitly declared AL-AR04-109 as its next document. AL-AR04-109 was not created from scratch in this pass; its v1.0 specification was audited and then extended without replacing its original 18 algorithms or sections 1–39.

## 3. Cross-document responsibility boundaries

### 3.1 AL-AR04-103 — communication and grounding
Owns communicative-event registration, segmentation, symbol grounding, reference, composition, pragmatic force, common ground, dialogue state, misunderstanding repair, convention learning and cross-modal translation.

**Boundary:** understanding what a message means does not establish that it should be taught, believed, prioritized or obeyed.

### 3.2 AL-AR04-104 — learning and knowledge transmission
Owns learning objectives, prior-knowledge assessment, prerequisite graphs, teaching strategies, explanation, demonstration, instruction following, scaffolding, error diagnosis, feedback, imitation, practice, retention, transfer and teaching-forward.

The six preserved procedures in its merge addendum remain part of the document and must not be lost in future reorganizations.

**Boundary:** acquiring or transmitting a procedure does not establish confidence in it, its truth, its normative legitimacy or its priority.

### 3.3 AL-AR04-105 — metacognition and cognitive control
Owns monitoring of the active cognitive process, confidence calibration, error detection, strategy selection, effort/depth control, self-capability modelling, drift, escalation and closure of cognitive episodes.

**Boundary:** it regulates the system's ongoing cognitive process; it does not replace the typed uncertainty model or the attention-allocation architecture.

### 3.4 AL-AR04-106 — inquiry and discovery
Owns research-programme registration, ignorance mapping for inquiry, competing hypotheses, comparable theories, risky predictions, study design, evidence collection, anomaly diagnosis, replication, synthesis, theory status, negative results and machine-assisted inquiry.

**Boundary:** it determines how to investigate a question; it does not by itself determine the cost of processing every candidate signal or the normative value of the resulting decision.

### 3.5 AL-AR04-107 — uncertainty and epistemic risk
Owns uncertainty type and representation, calibration, volatility, structural ignorance, risk, decision rules, value of information, action under uncertainty, alarms, communication, restraint and audit. v1.1 adds separate confidence evaluation, local calibration, excess decision-risk routing, LLM uncertainty-source diagnosis, shift-validity checks and method/measure separation.

**Boundary:** uncertainty informs attention priority and metacognitive control but is not itself an attention policy or a value ranking.

### 3.6 AL-AR04-108 — values and normative choice
Owns value-laden decision detection, preference elicitation, framing, consistency, time inconsistency, value ontology, incommensurability, moral uncertainty, stakeholders, rights, aggregation, trade-off justification, autonomy, commitment, incentives, metric proxies, value revision, dissent and normative audit.

**Boundary:** it determines whose values and constraints matter and how conflicts are governed; it does not decide the perceptual salience of each signal.

### 3.7 AL-AR04-109 — attention and cognitive-resource governance
Owns demand registration, capacity estimation, multi-channel salience, priority conflict, selection/filtering, switching/resumption, interference, cognitive load, overload, vigilance, mind-wandering, multi-agent allocation, interruptions, capture audits, deep work, exploration/exploitation, salience–value misalignment and attention-policy revision. v1.1 adds selection-history dissociation, predictive auxiliary context validation, two-axis attention-state representation, demand/appraisal/regulation separation, attention-control/WMC model comparison and effort-conservation testing.

**Boundary:** it determines what receives limited processing resources and at what cost. It does not decide the ultimate value of the goal, the truth of a theory, or the legitimacy of a normative trade-off.

## 4. Audit findings

1. The sequence 103–109 has a coherent progression from communication and learning through metacognition, inquiry, uncertainty, values and attention allocation.
2. The documents are not simply consecutive lists of unrelated algorithms; they share records and hand-offs, but those interfaces require explicit schema-level validation before software integration.
3. The 104 merge addendum is critical: its six preserved procedures are not visible as primary numbered algorithm headings and can be lost by naive heading-count scripts.
4. The 107 and 109 v1.1 extensions are appendices, so inventory tooling must search the full document for algorithm headings rather than counting only the primary sequence.
5. The 109 v1.0 document already has strong coverage of attention capacity, salience channels, switching cost, resumption, load decomposition, overload, vigilance, capture, interruptions and policy revision.
6. The 109 v1.0 bibliography contains extensive foundational work but does not include the 2025–2026 sources identified in this research pass.
7. Recent literature supports refinements to selection history, predictive extra-target context, internal/external attention transitions, effort allocation and the distinction between information demand and stress-related regulation.
8. These findings do not establish one universal attentional controller. Several are reviews or conceptual perspectives, and the extension preserves their evidence boundaries.
9. No evidence was found in this audit that the seven documents have all been implemented or independently executed. Structural completeness is not operational validation.
10. No file in this audit should be simplified by removing conditions, failure branches, counterexamples, provenance, uncertainty or verification steps.

## 5. AL-AR04-109 v1.1 extension

The original 18 algorithms and sections 1–39 remain unchanged. The extension adds:

- **Algorithm 19 — Separate current goals, physical salience and selection history.**
- **Algorithm 20 — Validate predictive extra-target context before filtering it.**
- **Algorithm 21 — Represent attention state on independent direction and goal-relevance axes.**
- **Algorithm 22 — Separate informational demand, appraisal, regulation and outcome.**
- **Algorithm 23 — Test attention control and working-memory capacity as related but distinct constructs.**
- **Algorithm 24 — Detect effort conservation when reduced demand does not improve choice quality.**

The extension adds invariants 57–66, experiments EXP-109-15–20, research sources and a version/maturity statement.

### 5.1 Why these additions are not duplicates

- Algorithm 19 separates learned selection history from the existing reward-cue and salience channels.
- Algorithm 20 tests non-target contextual cues for incremental predictive value; it does not simply increase the salience of every contextual signal.
- Algorithm 21 adds an explicit two-axis state representation, rather than treating internal/external and on-task/off-task as one classification.
- Algorithm 22 separates the information environment from appraisal, regulation and outcomes; it prevents demand from being relabelled as stress.
- Algorithm 23 tests the relationship between attention control and working-memory performance without assuming identity.
- Algorithm 24 distinguishes faster decisions from better decisions and tests whether lower demand changes effort allocation rather than quality.

## 6. Research findings and bounded transfer

### 6.1 Selection history and reward learning
Theeuwes (2025), Anderson et al. (2025/2026) and Le Pelley (2026) review how attention is influenced by current goals, stimulus-driven signals and the history of previous selection/reward. The engineering transfer is to record these sources separately and test contingency reversal. It is not a universal formula for attention weights.

### 6.2 Predictive extra-target information
Geng et al. (2026) review evidence that information outside the immediate target can carry predictive signals that reduce attentional uncertainty. The transfer is to test auxiliary cues on held-out data, while preserving privacy and source restrictions. It does not justify indiscriminate background collection.

### 6.3 External/internal and on/off-task states
Verschooren et al. (2026) propose a two-axis framework for transitions between external and internal attention and between on-task and off-task states. The transfer is a two-dimensional state representation. The proposed neurobiological mappings are not required as an implementation contract.

### 6.4 Attention control and working memory
Lee and Engle (2026) review evidence that attention control may explain a substantial portion of working-memory capacity's predictive value across several cognitive domains. The transfer is to compare competing models. It does not establish that working memory is reducible to attention control.

### 6.5 Informational demand and informational stress
Aydin and Gorgulu (2026) provide a narrative conceptual synthesis distinguishing informational demand, appraisal, regulatory response and outcomes. The transfer is to measure these stages separately. The article explicitly presents the construct as a perspective requiring further testing, not as a settled diagnosis.

### 6.6 Effort conservation and choice quality
The 2026 study indexed as PMID 42835092 reports that reducing cognitive demand accelerated decisions but did not improve choice performance as option-set size increased. The transfer is to measure latency, search coverage and choice quality separately. The result is task-specific and must not be generalized to all recommendation systems.

### 6.7 Cognitive effort theories
Zhang (2026) presents an information-theoretic account of effort; a 2025 Trends in Cognitive Sciences review discusses competing explanations for why effort is experienced as costly. The transfer is to preserve competing models and measure opportunity cost. No single theory is treated as settled.

## 7. Structural risks and unresolved work

1. A full line-by-line semantic audit of all 156 procedures has not been completed.
2. Portable data models across 103–109 have not yet been mechanically compared for field compatibility, identifier semantics, versioning and event ordering.
3. Algorithm presence does not establish that inputs and outputs are sufficiently operational for a deterministic implementation.
4. No end-to-end execution has yet demonstrated the complete path from a communicative request through attention allocation, inquiry, uncertainty evaluation, normative decision and outcome audit.
5. AL-AR04-109 Algorithms 19–24 are specification-level additions; independent manual execution and software tests remain outstanding.
6. Local and subgroup attention allocation can create privacy and fairness risks; only authorized and adequately sampled attributes may be used.
7. Predictive auxiliary cues can become spurious correlations or covert surveillance channels; provenance, permission, expiry and held-out validation are mandatory.
8. A single workload score can hide distinct causes; preserve separate measures and their uncertainty.
9. Cross-substrate analogies must remain functional and testable, not claims of identical neural mechanisms.
10. The older 00T family and the AL-AR04 family remain distinct document families until an explicit, lossless mapping is audited.

## 8. Required validation sequence

1. Execute one full scenario from each document 103–109 by hand, preserving every intermediate record.
2. Execute AL-AR04-109 EXP-109-15 with independently varied goal relevance, physical salience and selection history.
3. Execute EXP-109-16 with valid, shuffled and spurious extra-target cues, including a privacy audit.
4. Execute EXP-109-17 and test the two independent attention-state axes.
5. Execute EXP-109-18 longitudinally and compare the proposed informational-stress profile with established workload/stress measures.
6. Execute EXP-109-19 with multiple task families and competing attention-control/WMC models.
7. Execute EXP-109-20 and report latency, choice quality, search coverage and regret separately.
8. Validate hand-offs among 105, 106, 107, 108 and 109 using a shared task state, explicit provenance and versioned records.
9. Compare two independent human or agent executions and preserve disagreements.
10. Only after manual contracts stabilize, add automated schema, traceability and replay tests. A passing schema validator is not semantic verification.

## 9. Maturity status

- AL-AR04-103–108: structural inventory and targeted boundary review completed in this audit; no complete independent execution or implementation is claimed.
- AL-AR04-109 v1.0: existing 18-algorithm specification retained.
- AL-AR04-109 v1.1: six research-derived algorithms, six experiments and sources added.
- All new procedures remain specification-level until the corresponding manual, independent and/or software tests are actually completed.

## 10. Change record

- 2026-12-15: fetched and inventoried AL-AR04-103–109 from current `main`; confirmed AL-AR04-108 and AL-AR04-109 already existed; counted AL-AR04-104 preserved procedures and AL-AR04-107 extension algorithms; audited AL-AR04-109 boundaries; added Algorithms 19–24 and EXP-109-15–20; updated the curated source register.
