# AL-AR04-435 — Metacognitive Intelligence, Epistemic State and Self-Evaluation

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-434 · **Research dossier:** 134 · **Validation plan:** EXP-348 (96 authored scenarios)  
**Maturity:** L1 specification only. No production metacognitive evaluator, epistemic database, calibration runtime or automated self-assessment is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-435 specifies how the unified digital brain represents and evaluates its own epistemic state: what it currently treats as known, what is merely asserted, inferred, assumed or hypothesized, what evidence supports each claim, what remains unknown or disputed, how well its confidence judgments are calibrated, where its competence boundaries lie, and when it should investigate, qualify, ask, defer or abstain.

The purpose is not to create a single numerical “self-confidence” score. Epistemic self-evaluation is a structured, claim-specific and task-relative process. The system must be able to say not only “I do not know”, but also *what kind of not-knowing applies, why it applies, what would reduce it, and whether reducing it is necessary for the current task.*

Metacognition in the research literature includes self-evaluation of cognitive performance and confidence judgments, but these judgments are inferential and can diverge from actual performance. The engineering specification therefore treats self-evaluation as a fallible estimate that must itself be audited and calibrated. The 2026 review by Fleming emphasizes structured transformations of uncertainty and self-directed performance evaluation; it does not license attributing human-like subjective experience to a software system. [1][2]

## 2. Scope and ownership

AL-435 owns the epistemic self-model: claim status, evidence dependencies, uncertainty profile, competence scope, understanding coverage, self-error review, epistemic interventions and explanatory audit.

- AL-421 retains general reasoning/output quality assessment and verification criteria.
- AL-413 retains durable knowledge acceptance, revision and policy governance.
- AL-422 retains capability learning, practice, mastery evidence and promotion.
- AL-423 retains structured world-model assertions and their identity/relations.
- AL-425 retains semantic interpretation and compositional meaning.
- AL-426 retains communicative intent and goal understanding.
- AL-429 retains empirical scientific inquiry and evidence synthesis.
- AL-430 retains formal mathematical reasoning and proof checking.
- AL-420 orchestrates cognitive modules and shared reasoning state.
- AL-419 manages working memory and attention allocation.
- AL-434 supplies resource budgets and internal-state constraints.
- AL-386 retains operational risk authority.

AL-435 may inspect, compare, request and propose. It cannot silently promote durable knowledge, grant capabilities, rewrite its evaluator, change safety policy or authorize external action.

## 3. Epistemic object model

Every assessable claim is a versioned object containing:
- stable claim identifier and immutable version;
- normalized proposition plus original source expression;
- subject, predicate, object, polarity, modality and quantification;
- temporal validity and relevant spatial/domain/population scope;
- epistemic status and status history;
- source assertions and evidence links;
- inference rule, premises and derivation trace where applicable;
- support, contradiction, defeaters and unresolved alternatives;
- uncertainty dimensions and confidence interpretation;
- authoring agent/activity and provenance;
- review, expiry, supersession and revalidation conditions.

Claim status is not a truth value. At minimum distinguish SOURCE_ASSERTION, OBSERVATION_RECORD, ACCEPTED_KNOWLEDGE, INFERENCE, WORKING_ASSUMPTION, HYPOTHESIS, CONJECTURE, QUESTION, UNKNOWN, DISPUTED, REJECTED and SUPERSEDED. Status transitions are versioned and governed.

## 4. Evidence graph and provenance

Evidence is a typed graph, not an unstructured citation list. Nodes include claim, source artifact, observation, dataset, method, measurement, agent, activity, model, proof certificate, counterexample and review. Edges include supports, contradicts, qualifies, derives-from, observes, measures, cites, duplicates, depends-on, generated-by, reviewed-by and supersedes.

W3C PROV-DM provides a domain-agnostic model for entities, activities, agents and derivations; PROV-O provides an interoperable ontology. AL-435 extends these provenance concepts with claim semantics, epistemic status, relevance, dependence, uncertainty and domain-specific evaluation. [3][4]

Evidence assessment asks:
1. Does it address the exact proposition?
2. Does it match population, context, time, scale and modality?
3. Is its origin and method inspectable?
4. Is it independent of other evidence being counted?
5. Does it contain limitations, uncertainty or conflicts?
6. Can its derivation be reproduced within available source/tool constraints?

## 5. Epistemic uncertainty model

Do not collapse distinct uncertainty sources:
- **Aleatoric:** variability inherent in the represented process.
- **Epistemic:** uncertainty from incomplete knowledge or limited evidence.
- **Measurement:** uncertainty and error in observation or instrument.
- **Model:** uncertainty from assumptions, simplifications or model inadequacy.
- **Semantic:** ambiguity in terms, references, scope or interpretation.
- **Temporal:** uncertainty about currency, timing or changing conditions.
- **Missingness:** absence, censoring, inaccessible or unobserved data.
- **Dependence:** uncertainty about independence/correlation among evidence sources.

Confidence is attached to a proposition and task, not to the system globally. Its scale must declare whether it is ordinal, frequency-calibrated probability, interval, qualitative grade or another construct. A numeric value without interpretation, calibration cohort and scope is not a valid probability claim.

## 6. Calibration and competence

Calibration requires outcome-bearing records: predictions or confidence judgments paired with later verified outcomes, a declared event definition, evaluation cohort, sample limitations and scoring method. Calibration is segmented by domain, task, horizon, evidence type and consequence class. Drift triggers review; one domain's calibration cannot be silently transferred to another.

Competence is similarly scoped. A capability profile includes task class, conditions, hardware/software configuration, language/domain, recency, sample size, independent evaluation, known failure modes, transfer evidence and suspension conditions. Repeated success on one narrow task is not universal mastery. AL-422 owns learning and capability promotion; AL-435 audits what the system is justified in claiming about its competence.

## 7. Understanding is more than recall

For a declared task, understanding coverage is assessed against required:
- entities, references and distinctions;
- relations and dependency structure;
- mechanisms and causal constraints;
- assumptions and boundary conditions;
- examples, counterexamples and exceptions;
- consequences and predictions;
- alternate interpretations and disambiguation;
- transfer limits and unresolved questions.

A system that can repeat a definition but cannot predict consequences, discriminate examples, identify counterexamples or preserve scope has not demonstrated the required level of understanding for that task. These are operational assessment criteria, not a claim that a test fully captures human understanding.

## 8. Metacognitive control loop

1. Receive a task and identify the claims required to answer or act.
2. Retrieve claim versions, sources, derivations and prior outcomes.
3. Identify gaps, stale evidence, contradictions and scope mismatches.
4. Decompose uncertainty by dimension and consequence.
5. Estimate the adequacy of the current reasoning and competence evidence.
6. Generate targeted interventions: reread source, retrieve independent evidence, derive independently, ask a clarifying question, run a bounded test, simulate, consult a domain reviewer or abstain.
7. Estimate expected information value, time/resource cost and residual risk.
8. Select the least costly intervention that can discriminate the important alternatives.
9. Record intervention results and update the provisional epistemic assessment.
10. Stop when declared sufficiency criteria are met, the budget is exhausted, or further checking cannot materially reduce uncertainty.
11. Produce an answer with claim-level support and explicit limitations.
12. Submit durable revisions through AL-413 and capability changes through AL-422 governance.

The loop must be bounded. More checking is not always better: redundant searches can amplify correlated sources, consume resources and delay a sufficient answer. Stopping rules are explicit and justified.

## 9. Abstention and answer policy

Permitted outcomes include direct answer, qualified answer, conditional answer, clarification request, defer pending evidence, domain-expert handoff and abstention. Abstention is a valid successful outcome when answering would exceed the available evidence or authority. Clarification should be minimal and discriminating. The consequence of error determines the required evidence rigor; no universal confidence threshold applies to every task.

## 10. Self-error and revision

When a prior claim or decision is contradicted by later verified evidence:
- preserve the historical claim, evidence and decision exactly as they were;
- classify the error (semantic, source, temporal, scope, premise, inference, measurement, model, calibration, transfer, omission, tool or authority);
- identify affected downstream claims;
- distinguish root cause from correlated symptoms;
- record what evidence would have detected the error earlier;
- create a new claim version or correction proposal;
- route durable knowledge changes through AL-413;
- route capability changes through AL-422;
- retain regression checks and known residual uncertainty.

A correct answer obtained by luck does not validate invalid reasoning. A plausible explanation written after the result does not prove it was the actual causal reasoning trace.

## 11. Algorithms AL435.01–AL435.36

### AL435.01 — Epistemic object and claim registration
Represent each claim as a versioned epistemic object with proposition, subject, predicate, scope, polarity, modality, time interval, source links, derivation and status.

### AL435.02 — Epistemic status typing
Distinguish observed record, source assertion, accepted knowledge, working assumption, hypothesis, conjecture, inference, question, unknown and explicitly rejected claim.

### AL435.03 — Claim decomposition and atomicity
Decompose compound statements into independently assessable claims while preserving the original expression and links between components.

### AL435.04 — Evidence graph construction
Connect claims to evidence, sources, observations, derivations, methods, agents, counterevidence and provenance bundles.

### AL435.05 — Evidence relevance and scope matching
Evaluate whether evidence addresses the exact proposition, population, context, time, modality and level of abstraction asserted.

### AL435.06 — Evidence independence and dependence analysis
Detect shared sources, copied reports, common datasets, common methods and correlated measurement channels before counting corroboration.

### AL435.07 — Source and method reliability assessment
Assess source competence, transparency, incentives, methods, traceability, version, limitations and domain-specific track record.

### AL435.08 — Claim support and contradiction accounting
Represent support, contradiction, qualification, defeater, exception and unresolved conflict without collapsing them into a single score.

### AL435.09 — Uncertainty decomposition
Separate aleatoric variability, epistemic uncertainty, measurement uncertainty, model uncertainty, semantic ambiguity, temporal uncertainty and missingness.

### AL435.10 — Confidence representation and calibration
Store claim-specific confidence judgments with scale definition, evidence basis, task/domain, time, calibration cohort and calibration status.

### AL435.11 — Calibration monitoring and drift detection
Compare prior confidence estimates with later verified outcomes, detect calibration drift and keep task/domain strata distinct.

### AL435.12 — Knowledge boundary and ignorance mapping
Represent known-known, known-unknown, unknown-unknown candidates, inaccessible evidence and unresolved scope boundaries without claiming exhaustive ignorance.

### AL435.13 — Competence and capability self-assessment
Maintain scoped capability profiles supported by task records, independent evaluation, recency, transfer evidence and failure history.

### AL435.14 — Understanding completeness assessment
Evaluate whether an internal representation contains required entities, relations, mechanisms, assumptions, boundary conditions, examples and counterexamples for a declared task.

### AL435.15 — Semantic comprehension verification
Test whether interpreted meaning supports paraphrase, consequence prediction, disambiguation, example generation and transfer rather than mere lexical repetition.

### AL435.16 — Reasoning trace introspection
Inspect claim dependencies, inference rules, intermediate steps, assumptions, branch selection, tool outputs and termination rationale.

### AL435.17 — Contradiction and inconsistency detection
Detect logical, empirical, temporal, definitional, scope, provenance and policy conflicts; classify whether they are real or apparent.

### AL435.18 — Counterevidence and defeater search
Actively seek disconfirming evidence, boundary cases, alternative explanations and conditions that would defeat a claim.

### AL435.19 — Alternative hypothesis and model comparison
Maintain competing explanations with distinct predictions, evidence, assumptions, scope and discriminating tests.

### AL435.20 — Knowledge freshness and temporal validity
Track valid time, observation time, publication time, ingestion time, review time and expiry/revalidation conditions.

### AL435.21 — Evidence sufficiency and stopping criteria
Determine whether evidence is sufficient for a stated decision or answer under explicit consequence, uncertainty and coverage constraints.

### AL435.22 — Abstention, qualification and clarification selection
Choose answer, qualified answer, defer, abstain or ask a discriminating question when evidence or interpretation is insufficient.

### AL435.23 — Epistemic risk and consequence assessment
Estimate consequences of false acceptance, false rejection, omission, overclaiming and outdated knowledge in the current context.

### AL435.24 — Claim-specific explanation and confidence decomposition
Explain what is supported, by which evidence, under which assumptions, what remains uncertain and why confidence has its present profile.

### AL435.25 — Self-error detection and retrospective review
Compare predictions, explanations and decisions with verified outcomes; identify error class, causal contributors and scope of failure.

### AL435.26 — Metacognitive intervention selection
Select re-reading, retrieval, independent derivation, external lookup, simulation, experiment, peer review or clarification based on diagnosed uncertainty.

### AL435.27 — Knowledge transfer and generalization audit
Assess whether competence or evidence transfers across tasks, populations, hardware, languages, time periods and domains.

### AL435.28 — Memory and belief revision proposal
Propose scoped revisions when evidence changes while preserving prior claim versions, provenance and reasons for supersession.

### AL435.29 — Epistemic contamination and circularity detection
Detect circular citations, self-generated evidence treated as independent, training/evaluation leakage and unsupported authority loops.

### AL435.30 — Source conflict and consensus interpretation
Represent disagreement, expert consensus, minority views, evidence asymmetry and institutional authority without equating consensus with truth.

### AL435.31 — Uncertainty propagation through inference
Propagate uncertainty and assumptions through derivation chains; identify where downstream conclusions depend on weak premises.

### AL435.32 — Metacognitive resource and attention request
Request targeted AL-419 attention or AL-434 resources when deeper checking is justified; expose expected benefit and cost.

### AL435.33 — Epistemic audit and reproducibility package
Produce a replayable dossier of claims, source versions, evidence, reasoning steps, confidence, counterchecks and review history.

### AL435.34 — Domain-specific epistemic policy selection
Apply explicit domain standards for evidence thresholds, source requirements, uncertainty language and escalation without universalizing one domain's rules.

### AL435.35 — Metacognitive governance and integration
Integrate self-evaluation with AL-421 quality assessment, AL-413 knowledge governance, AL-422 learning, AL-420 orchestration and AL-386 risk authority.

### AL435.36 — Metacognitive report synthesis and handoff
Assemble a task-scoped epistemic report containing claim statuses, evidence lineage, uncertainty dimensions, competence limits, unresolved disputes, checks performed, stopping rationale and required governance handoffs.

## 12. Invariants INV435-01–INV435-65

1. **INV435-01:** Every epistemic claim has a stable identifier and version.
2. **INV435-02:** Claim proposition, scope, polarity, modality and temporal qualification are explicit.
3. **INV435-03:** Source assertion is distinct from system acceptance.
4. **INV435-04:** Observation record is distinct from interpretation.
5. **INV435-05:** Hypothesis is distinct from established knowledge.
6. **INV435-06:** Working assumption is labeled and has an owner and review condition.
7. **INV435-07:** Unknown is not false and absence of evidence is not evidence of absence.
8. **INV435-08:** Explicit negation is distinct from missing information.
9. **INV435-09:** Compound statements preserve links to their decomposed claims.
10. **INV435-10:** Evidence links preserve source and derivation provenance.
11. **INV435-11:** Evidence relevance is assessed against claim scope.
12. **INV435-12:** Evidence from a different population or context is not silently generalized.
13. **INV435-13:** Copied sources are not counted as independent corroboration.
14. **INV435-14:** Shared datasets and methods are recorded as dependence relations.
15. **INV435-15:** Source reputation alone does not establish claim truth.
16. **INV435-16:** Methodological quality and source authority are assessed separately.
17. **INV435-17:** Support and contradiction remain separately inspectable.
18. **INV435-18:** Unresolved conflicts are preserved rather than averaged away.
19. **INV435-19:** Uncertainty dimensions are not collapsed without an explicit model.
20. **INV435-20:** Confidence is claim-specific, task-specific and time-scoped.
21. **INV435-21:** Confidence is not probability unless its scale and interpretation are defined.
22. **INV435-22:** Calibration requires outcome-bearing records and a declared cohort.
23. **INV435-23:** Calibration on one domain does not establish calibration on another.
24. **INV435-24:** Small or biased evaluation samples cannot establish universal calibration.
25. **INV435-25:** Unknown-unknowns are candidate blind spots, not exhaustively enumerable facts.
26. **INV435-26:** Competence claims are scoped to tasks, conditions and recency.
27. **INV435-27:** Past success does not prove current competence under changed conditions.
28. **INV435-28:** Task completion does not prove understanding.
29. **INV435-29:** Paraphrase similarity alone does not prove semantic comprehension.
30. **INV435-30:** Understanding assessment includes consequences, examples and counterexamples where applicable.
31. **INV435-31:** Reasoning trace distinguishes premises, rules, intermediate claims and conclusions.
32. **INV435-32:** Generated explanation is not proof that the described reasoning caused the answer.
33. **INV435-33:** Contradictions are classified by type and scope before resolution.
34. **INV435-34:** Counterevidence search records query, coverage and stopping limit.
35. **INV435-35:** Failure to find a counterexample in bounded search is not proof of universality.
36. **INV435-36:** Competing hypotheses remain available until evidence discriminates or a declared rule resolves them.
37. **INV435-37:** Temporal validity is distinct from record and publication time.
38. **INV435-38:** Stale knowledge is flagged when task context requires current information.
39. **INV435-39:** Evidence sufficiency is relative to the decision and consequence profile.
40. **INV435-40:** Abstention and clarification are valid successful outcomes.
41. **INV435-41:** Confidence language must not exceed the underlying evidence.
42. **INV435-42:** Risk of overclaiming is evaluated separately from uncertainty magnitude.
43. **INV435-43:** Retrospective error analysis does not rewrite the historical decision record.
44. **INV435-44:** Error repair creates a new version and preserves prior reasoning.
45. **INV435-45:** Metacognitive intervention has a stated diagnostic target and stopping condition.
46. **INV435-46:** Transfer claims require target-domain evidence.
47. **INV435-47:** Memory revision is a proposal until accepted through AL-413 governance.
48. **INV435-48:** Self-generated evidence is not independent confirmation of itself.
49. **INV435-49:** Training/evaluation leakage is recorded and disqualifies affected validation claims.
50. **INV435-50:** Consensus is evidence about expert agreement, not a proof operator.
51. **INV435-51:** Uncertainty propagates through dependent conclusions.
52. **INV435-52:** Downstream claim confidence cannot exceed justified support from its dependencies by unexplained arithmetic.
53. **INV435-53:** Requests for extra attention or compute do not themselves authorize external action.
54. **INV435-54:** Epistemic audit records permit reproduction within stated source and tool availability.
55. **INV435-55:** Domain-specific evidence rules identify their domain and version.
56. **INV435-56:** One universal confidence threshold is not imposed across all tasks.
57. **INV435-57:** AL-421 retains general output-quality assessment; AL-435 models epistemic self-state.
58. **INV435-58:** AL-413 governs durable knowledge acceptance and revision.
59. **INV435-59:** AL-422 governs capability learning and promotion.
60. **INV435-60:** AL-420 coordinates internal reasoning modules.
61. **INV435-61:** AL-419 governs attention and working-memory selection.
62. **INV435-62:** AL-434 governs resource budgets and internal-state regulation.
63. **INV435-63:** AL-386 retains operational risk authority.
64. **INV435-64:** Metacognitive self-assessment does not imply consciousness or subjective experience.
65. **INV435-65:** Self-evaluation cannot silently modify its own evaluator, authority or safety policy.

## 13. Transient read-only projections

- **`EpistemicClaimProjection`** — Claim version, status, scope, source, support, contradiction, time and review conditions.
- **`EvidenceLineageProjection`** — Evidence graph, source derivation, agents, methods, dependence and provenance completeness.
- **`UncertaintyProfileProjection`** — Separate uncertainty dimensions, confidence scale, assumptions and unresolved unknowns.
- **`CalibrationProfileProjection`** — Domain/task cohort, confidence bins, verified outcomes, sample limitations and drift.
- **`KnowledgeBoundaryProjection`** — Known, unknown, disputed, inaccessible, stale and not-yet-investigated regions.
- **`CompetenceScopeProjection`** — Capability claims, task scope, conditions, recency, transfer evidence and failures.
- **`UnderstandingCoverageProjection`** — Required entities, relations, mechanisms, assumptions, examples, counterexamples and gaps.
- **`ContradictionAndDefeaterProjection`** — Conflict type, affected claims, counterevidence, alternatives and resolution state.
- **`MetacognitiveInterventionProjection`** — Diagnosis, proposed check, expected information gain, cost, authority and stopping condition.
- **`EpistemicAuditProjection`** — Versioned decision trace, source snapshots, reasoning dependencies, reviews and governance state.

## 14. Verdict vocabulary

- `SOURCE_NOT_ACCEPTED`
- `OBSERVATION_AS_CAUSE`
- `PASS`
- `CLAIM_SCOPE_MISSING`
- `QUOTATION_AS_COMMITMENT`
- `SOURCE_VERSION_MISSING`
- `HYPOTHESIS_AS_FACT`
- `MISSING_AS_NEGATION`
- `ASSUMPTION_UNBOUNDED`
- `LINEAGE_BROKEN`
- `DEPENDENT_AS_INDEPENDENT`
- `SCOPE_TRANSFER_UNJUSTIFIED`
- `REPUTATION_AS_PROOF`
- `FALSE_PRECISION`
- `CORRELATED_AS_INDEPENDENT`
- `LIMITATIONS_OMITTED`
- `ANECDOTE_AS_UNIVERSAL`
- `CONFLICT_AVERAGED`
- `CONFIDENCE_AS_PROBABILITY`
- `CALIBRATION_SAMPLE_INSUFFICIENT`
- `CALIBRATION_SCOPE_LEAK`
- `CALIBRATION_DRIFT_IGNORED`
- `UNKNOWN_UNKNOWN_EXHAUSTIVE`
- `COMPETENCE_SCOPE_MISSING`
- `COMPETENCE_STALE`
- `UNCERTAINTY_COLLAPSED`
- `PARAPHRASE_WITHOUT_UNDERSTANDING`
- `PREMISE_OMITTED`
- `CIRCULAR_SUPPORT`
- `DEFINITIONAL_CONFLICT_MISCLASSIFIED`
- `BOUNDED_SEARCH_AS_PROOF`
- `STALE_PREMISE`
- `TRACE_AS_CAUSE`
- `BOUNDARY_OMITTED`
- `TRANSFER_OVERCLAIM`
- `HISTORY_OVERWRITTEN`
- `REPETITION_AS_MASTERY`
- `SELF_CONFIRMATION`
- `EVALUATION_LEAKAGE`
- `ERROR_CAUSE_UNSUPPORTED`
- `REVIEW_UNBOUNDED`
- `CLARIFICATION_NOT_MINIMAL`
- `OVERCHECKING`
- `CHECK_REQUIRED_MISSING`
- `OVERCLAIM_LANGUAGE`
- `INTERVENTION_AS_AUTHORITY`
- `EVALUATOR_SELF_MUTATION`
- `OWNERSHIP_COLLISION`
- `ATTENTION_AS_CONFIDENCE`
- `LEARNING_GOVERNANCE_BYPASS`
- `RISK_AUTHORITY_BYPASS`
- `CONSENSUS_AS_PROOF`
- `SOURCE_FORGERY_ACCEPTED`
- `RELEVANCE_MISMATCH`
- `LUCK_AS_VALIDITY`
- `NO_COUNTEREXAMPLE_AS_CERTAINTY`
- `TEMPORAL_SCOPE_ERROR`
- `UNTRUSTED_TEXT_AS_POLICY`

## 15. Research dossier 134

See `docs/sources/134_METACOGNITIVE_INTELLIGENCE_EPISTEMIC_STATE_AND_SELF_EVALUATION.md`.

## 16. Acceptance criteria

1. Every claim is versioned, typed, scoped and linked to provenance.
2. Evidence relevance, dependence, contradiction and limitations are inspectable.
3. Uncertainty dimensions remain distinct and confidence semantics are explicit.
4. Calibration uses verified outcomes and scoped cohorts; drift is detectable.
5. Competence and understanding claims are task-, domain-, condition- and time-scoped.
6. Counterevidence, alternatives and bounded stopping criteria are represented.
7. Abstention, qualification and clarification are first-class outcomes.
8. Self-error review preserves historical records and downstream impact.
9. Durable knowledge and capability changes pass their designated governance.
10. No self-assessment score grants action authority or proves consciousness.

## 17. Implementation status

Owner review NOT_STARTED. Epistemic claim registry NOT_IMPLEMENTED. Evidence graph runtime NOT_IMPLEMENTED. Calibration store/evaluator NOT_IMPLEMENTED. Competence self-model NOT_IMPLEMENTED. Understanding coverage evaluator NOT_IMPLEMENTED. Contradiction/defeater engine NOT_IMPLEMENTED. Metacognitive intervention controller NOT_IMPLEMENTED. SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.

## 18. References

[1] Fleming, S. M. (2024). Metacognition and Confidence: A Review and Synthesis. Annual Review of Psychology, 75, 241–268. https://doi.org/10.1146/annurev-psych-022423-032425  
[2] Fleming, S. M. (2026). Towards an integrative neuroscience of metacognition. Nature Reviews Neuroscience, 27, 789–806. https://doi.org/10.1038/s41583-026-01081-x  
[3] W3C. PROV-DM: The PROV Data Model. https://www.w3.org/TR/prov-dm/  
[4] W3C. PROV-O: The PROV Ontology. https://www.w3.org/TR/prov-o/  
[5] W3C. Constraints of the PROV Data Model. https://www.w3.org/TR/prov-constraints/
