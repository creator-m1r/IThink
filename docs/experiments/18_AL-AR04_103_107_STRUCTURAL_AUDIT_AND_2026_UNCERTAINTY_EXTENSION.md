# Structural Audit — AL-AR04-103 through AL-AR04-107 and the 2026 uncertainty extension

**Date:** 2026-12-15  
**Repository:** creator-m1r/IThink  
**Branch:** main  
**Audit type:** structural and targeted semantic-boundary audit of the five sequential documents; not a full line-by-line validation of every algorithm or an implementation audit.  
**Mandatory invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Scope and method

The following canonical documents were fetched from the current `main` branch and inspected for structure, algorithm inventory, interfaces, evidence rules, invariants, experiments, completion criteria, and declared predecessor/next links:

- `docs/architecture/00AR-04_AL-AR04-103_UNIFIED_COMMUNICATION_LANGUAGE_GROUNDING_SHARED_REFERENCE_MEANING_NEGOTIATION_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-104_UNIFIED_TEACHING_EXPLANATION_INSTRUCTION_FOLLOWING_KNOWLEDGE_TRANSMISSION_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-105_UNIFIED_METACOGNITION_SELF_MONITORING_CONFIDENCE_CALIBRATION_COGNITIVE_CONTROL_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-106_UNIFIED_OPEN_ENDED_INQUIRY_THEORY_COMPETITION_DISCOVERY_GOVERNANCE.md`
- `docs/architecture/00AR-04_AL-AR04-107_UNIFIED_UNCERTAINTY_IGNORANCE_EPISTEMIC_RISK_GOVERNANCE.md`

The audit used the actual documents, not repository search snippets or previous conversational summaries. File sizes and headings were checked after retrieval. Algorithm counts below refer to explicit numbered algorithms, not pseudocode blocks, experiments, invariants or appendices.

## 2. Verified inventory

| Document | Verified explicit algorithms | File length at audit | Main responsibility |
|---|---:|---:|---|
| AL-AR04-103 | 18 | 903 lines | Communication, language grounding, reference, shared meaning and repair |
| AL-AR04-104 | 30 | 1,385 lines | Teaching, explanation, instruction following, learning assessment and knowledge transmission |
| AL-AR04-105 | 24 | 951 lines | Metacognitive monitoring, confidence calibration and cognitive control |
| AL-AR04-106 | 18 | 1,015 lines | Open-ended inquiry, competing theories and discovery governance |
| AL-AR04-107 v1.0 | 18 | 1,049 lines | Uncertainty, ignorance, epistemic risk and risk-sensitive action |

AL-AR04-104 contains 24 primary algorithms plus six preserved procedures in its merge addendum. The addendum explicitly preserves the six procedures from the earlier draft. They must not be counted as absent merely because they are located in the appendix.

AL-AR04-107 was present before this work. It was not recreated. Its original 18 algorithms and sections 1–39 were retained. This audit identified a newer research gap and added six supplementary algorithms in version 1.1.

## 3. Cross-document boundary audit

### 3.1 AL-AR04-103 vs AL-AR04-104

**Potential overlap:** interpretation of instructions and language, grounding of referents, and comprehension verification.

**Boundary:** AL-AR04-103 owns signal interpretation, semantic composition, reference resolution, pragmatic force, common ground and communication repair. AL-AR04-104 consumes a grounded instruction and owns learner prerequisites, teaching strategy, demonstration, scaffold, practice, assessment and knowledge transmission.

**Required hand-off:** an instruction interpretation must retain provenance, ambiguity and authorization state; a teaching plan must not silently reinterpret the underlying message.

### 3.2 AL-AR04-104 vs AL-AR04-105

**Potential overlap:** learner self-assessment, confidence, knowledge gaps and learning evaluation.

**Boundary:** AL-AR04-104 owns the domain-specific learning episode and evidence of acquisition, retention and transfer. AL-AR04-105 owns monitoring of the cognitive process and calibration of the system's own confidence/control decisions.

**Required hand-off:** competence evidence from AL-AR04-104 becomes scored outcome evidence for AL-AR04-105. A self-report or fluent explanation must not substitute for independent performance.

### 3.3 AL-AR04-105 vs AL-AR04-107

**Potential overlap:** confidence calibration, uncertainty detection, abstention and information seeking.

**Boundary:** AL-AR04-105 owns metacognitive control of the current cognitive process: monitoring, deciding whether to continue, stop, review, request evidence or escalate. AL-AR04-107 owns the general uncertainty object and its type, representation, calibration scope, ignorance map, risk, decision consequences, uncertainty communication and audit.

**Required hand-off:** AL-AR04-107 supplies a typed uncertainty/risk record; AL-AR04-105 uses it to regulate the active cognitive process. The two specifications must not be collapsed into a single generic confidence score.

### 3.4 AL-AR04-106 vs AL-AR04-107

**Potential overlap:** unknowns, competing hypotheses, information value and evidence gaps.

**Boundary:** AL-AR04-106 owns inquiry: generating competing explanations, deriving predictions, designing studies, collecting evidence and revising theories. AL-AR04-107 owns the uncertainty/ignorance state and its decision consequences, including whether the uncertainty is reducible, what the residual ignorance is, whether an action is acceptable and what guarantee is valid.

**Required hand-off:** AL-AR04-107 identifies the uncertainty and the decision value of resolving it; AL-AR04-106 performs the research procedure. An inquiry plan does not itself resolve uncertainty.

## 4. Audit findings before the v1.1 extension

1. The five documents form a coherent adjacent sequence with distinct primary responsibilities.
2. AL-AR04-104 has substantial operational coverage: objectives, learner models, prerequisite graphs, explanations, demonstrations, instruction following, scaffolding, error diagnosis, feedback, imitation/emulation, retrieval, transfer, retention, material correction, teaching-forward and governance.
3. AL-AR04-105 contains its own calibration and monitoring mechanisms; therefore AL-AR04-107 must not duplicate metacognitive control.
4. AL-AR04-106 already covers hypothesis competition and inquiry design; therefore AL-AR04-107 must not duplicate the research workflow.
5. AL-AR04-107 v1.0 already covers 18 broad uncertainty operations, including type, representation, calibration, volatility, ignorance mapping, risk, value of information, reversible action, alarms, communication, source trust, restraint, transmission and audit.
6. A focused literature update revealed that generic calibration is not enough: average calibration can hide local subgroup error; confidence generation and confidence evaluation are distinct; local excess decision risk can support selective deferral; LLMs have additional semantic and context-related uncertainty sources; and uncertainty methods depend on assumptions that may fail under distribution shift.
7. These topics were not given separate algorithm headings in the verified v1.0 AL-AR04-107 inventory. The addendum therefore extends rather than replaces the existing algorithms.

## 5. Added v1.1 algorithms

The following six algorithms were added under section 40 of AL-AR04-107:

- **Algorithm 19 — Separate confidence elicitation from confidence evaluation.**
- **Algorithm 20 — Audit local calibration, subgroup heterogeneity and grouping loss.**
- **Algorithm 21 — Estimate excess decision risk and route uncertain cases selectively.**
- **Algorithm 22 — Diagnose language-model-specific uncertainty sources.**
- **Algorithm 23 — Validate uncertainty guarantees under distribution shift.**
- **Algorithm 24 — Select an uncertainty-generation method separately from its summary measure.**

The addendum also adds seven invariants, six experimental programmes (EXP-107-16–21), source records and a version/maturity statement. No original algorithm ID, section 1–39, experiment EXP-107-01–15, invariant or bibliography entry was intentionally removed.

## 6. Research findings and their bounded interpretation

### 6.1 Local calibration and decision risk

Melo, Varoquaux and le Morvan (ICLR 2026) distinguish predictive discrimination, proper scoring, calibration, within-bin grouping loss and excess decision risk. Their work reports that global calibration summaries can miss systematic local over- or under-confidence, and demonstrates a use of local estimates for selective LLM decision deferral.

**Engineering transfer:** measure local reliability and downstream decision risk; do not assume one global confidence metric describes every subgroup.

**Limit:** this is a particular estimator and evaluation framework, not a universal uncertainty solution.

### 6.2 LLM-specific uncertainty sources

He et al. (Information Fusion, June 2026) review uncertainty estimation in LLMs and emphasize uncertainty sources associated with text semantics, token/sentence structure, model knowledge and limited access to training data.

**Engineering transfer:** attach uncertainty to individual claims and identify whether the problem originates in input ambiguity, semantic ambiguity, missing evidence, model limitations, reasoning, decoding, context or evaluation.

**Limit:** the proposed source taxonomy is an engineering decomposition, not an exhaustive settled ontology.

### 6.3 Uncertainty theories and representation

Cuzzolin (Information Fusion, 2025) surveys multiple formal approaches to uncertainty and argues against assuming classical probability is the only possible formal framework.

**Engineering transfer:** choose a representation that fits the type of uncertainty and decision, while preserving the assumptions and validation of that representation.

**Limit:** alternatives are not interchangeable, and this does not establish that every formalism is empirically superior.

### 6.4 Risk, ambiguity and exploration

Dayan (Current Opinion in Neurobiology, 2026) reviews distinctions between risk and ambiguity, epistemic and aleatoric uncertainty, and expected and unexpected uncertainty, including both beneficial and harmful effects of uncertainty-driven behaviour.

**Engineering transfer:** uncertainty can motivate information acquisition but can also create delay, oversampling or incorrect learning. Value of information and stopping rules remain necessary.

**Limit:** a review of behavioural and theoretical evidence does not establish one universal uncertainty-control mechanism.

### 6.5 Comparative animal evidence

Qu et al. (Frontiers in Ethology, 2023) review 30 articles across 13 non-primate species. Their meta-analysis reports small pooled effects with very high heterogeneity; the authors explicitly discuss alternative associative explanations, task differences and limits of generalization.

**Engineering transfer:** compare observable functions such as decline-option use and information seeking using species-appropriate tasks, transfer tests and controls.

**Limit:** no claim of human-like introspection, subjective awareness or identical neural mechanisms is justified by these data alone.

### 6.6 Personalized uncertainty

MacArthur et al. (Nature Machine Intelligence, 2025) discuss individualized uncertainty in consequential AI decisions and open challenges in multimodal, generative and fairness-sensitive settings.

**Engineering transfer:** local or individual reliability may matter when decisions affect specific people; privacy, sufficient sample size and distributional fairness must be preserved.

**Limit:** personalized uncertainty frameworks remain incomplete and cannot justify unsupported individual claims.

## 7. Structural and governance risks remaining open

1. The audit did not execute every algorithm manually. Structural presence does not establish independent executability.
2. The audit did not run code, formal verification, benchmarks or live deployment tests.
3. The audit did not verify every scientific DOI against publisher metadata or inspect every cited full text. The new sources were checked against publisher or conference records available during this research pass.
4. The audit did not conduct a full line-by-line comparison of every algorithm in AL-AR04-103–107. The scope was structural plus targeted boundary analysis.
5. Cross-document hand-off schemas should be checked against the canonical shared data model and interface map.
6. AL-AR04-107 Algorithms 19–24 are specification-level additions; they have not been independently executed or implemented.
7. Local calibration and subgroup analysis can create privacy, sample-size and multiple-comparison risks; these must be addressed in implementation and evaluation.
8. Conformal coverage must never be reported without its assumptions and scope.
9. Selective deferral can fail if the receiving model or expert is not demonstrably better for the specific task.
10. The older 00T series and the newer AL-AR04 sequence coexist in repository documentation. They must be treated as distinct document families until an explicit, lossless mapping is audited. The presence of 00T-14 does not make it the sequential successor to AL-AR04-107.

## 8. Required next validation sequence

1. Independently execute at least one full scenario from each of AL-AR04-103–107, preserving all intermediate records.
2. For AL-AR04-107, construct a synthetic test in which global calibration passes while local subgroup calibration fails.
3. Compare global calibration, local grouping-loss estimates and decision-risk routing on held-out data.
4. Test matched and shifted calibration/test populations and verify that unsupported conformal guarantees are withdrawn.
5. Test LLM uncertainty source diagnosis with separately controlled ambiguity, missing evidence, model disagreement, decoding variation and evaluator disagreement.
6. Validate that an uncertain case is deferred only when the receiving route has independently demonstrated task competence.
7. Test the hand-off from AL-AR04-107 to AL-AR04-105 and AL-AR04-106 with one shared task state, one Cognitive Identity and complete provenance.
8. Add automated schema and link checks only after the manual contracts are stable; a passing structural validator must not be described as semantic verification.
9. Preserve negative and inconclusive results and keep maturity claims bounded to the evidence actually produced.

## 9. Maturity status

- AL-AR04-103–106: specifications inspected structurally in this audit; no implementation or independent execution is claimed by this report.
- AL-AR04-107 v1.0: existing specification retained.
- AL-AR04-107 v1.1: six additional algorithms specified; research extension added.
- The new algorithms remain specification-level until manual execution, independent replication and/or software tests are actually completed.

## 10. Change record

- 2026-12-15: inspected AL-AR04-103–107 in current `main`; recorded algorithm inventory and boundary analysis; extended AL-AR04-107 from v1.0 to v1.1 with Algorithms 19–24 and EXP-107-16–21; added current uncertainty research to `docs/sources/01_KEY_SCIENTIFIC_SOURCES.md`.
