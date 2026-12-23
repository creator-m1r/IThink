# AL-AR04-272-31 — Counterexample-Driven Algorithm Revision and Regression Memory

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-272-27 capability coverage; AL-272-28 verified acquisition; AL-272-29 semantic-preserving compilation; AL-272-30 algorithm verification and counterexample analysis  
**Canonical owners:** AL-050 evidence/provenance; AL-071 applicability/guardrails/authority; AL-073 skill registry; AL-107 uncertainty/abstention; AL-113 world model; AL-121 composition contracts; AL-028 runtime; AL-272-29 source-to-algorithm compilation; AL-272-30 verification  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

AL-272-31 specifies how IThink turns confirmed algorithm failures into governed revision proposals and durable regression knowledge. It defines a traceable loop from a verified counterexample through fault localization, competing causal explanations, repair hypotheses, candidate patch generation, regression selection, independent validation, review and controlled promotion request.

A patch can pass currently available tests by overfitting them, weakening a property, deleting behavior, changing the test oracle, or memorizing one failing input. Therefore, a patch that makes the original counterexample disappear is only a plausible repair candidate. It is not automatically a correct repair.

**Core rule:** no defect is considered resolved merely because its triggering example no longer fails. Resolution requires an evidenced causal explanation, preserved requirements, regression analysis, explicit scope, and the authority required by the owning workflow.

## 2. Research basis and design implications

1. **Automated program repair.** GenProg describes generating candidate variants and validating them against tests, including structural differences and delta debugging. Test suites encode both the observed defect and required behavior; a patch must preserve the latter, not only remove the former. Le Goues et al., *GenProg: A Generic Method for Automatic Software Repair*, IEEE TSE 38(1), 2012, DOI: https://doi.org/10.1109/TSE.2011.104.
2. **Delta debugging.** Systematic reduction can isolate failure-inducing circumstances, but empirical work shows localization may produce superfluous or misleading changes. A minimized change set is a diagnostic clue, not automatically the root cause. Zeller and Hildebrandt, *Simplifying and Isolating Failure-Inducing Input*, IEEE TSE 28(2), 2002; overview: https://www.st.cs.uni-saarland.de/dd/.
3. **Patch assessment and overfitting.** Automated patch assessment research demonstrates the need to test whether a generated patch generalizes beyond tests used to generate it. Ye, Martinez and Monperrus, *Automated patch assessment for program repair at scale*, Empirical Software Engineering 26, 2021, DOI: https://doi.org/10.1007/s10664-020-09920-w.
4. **Regression test selection.** Regression testing research explores selecting tests affected by a change to reduce cost. Selection is safe only when dependencies and impact analysis are sufficiently complete; otherwise a full relevant regression run is needed. Lou et al., *When Automated Program Repair Meets Regression Testing — An Extensive Study on 2 Million Patches*, 2021: https://arxiv.org/abs/2105.07311.
5. **Fault localization.** Suspicious statements, variables or operations prioritize investigation; they do not prove causation. Fault-localization output remains a ranked diagnostic hypothesis with evidence and limitations.
6. **Counterexample-guided synthesis/repair.** A candidate is iteratively refined against counterexamples, but only within an explicit specification and search space. If the specification is incomplete or wrong, the loop can converge to a formally acceptable but practically incorrect result.

Design consequence: IThink preserves the distinction between symptom, failure mechanism, root-cause hypothesis, repair proposal, validated patch, and authorized canonical revision.

## 3. Scope and non-goals

### 3.1 In scope
- intake of AL-272-30 confirmed counterexamples and reviewed defect reports;
- grouping related failures without erasing individual witnesses;
- causal fault hypotheses and evidence comparison;
- dependency-aware fault localization;
- repair search-space definition and candidate generation;
- preservation of source meaning, contracts and invariants;
- regression-memory indexing and retrieval;
- regression test selection with explicit completeness limits;
- patch overfitting, mutation and adversarial validation;
- independent reconstruction/review;
- immutable candidate revision and decision records;
- controlled request for canonical update or competency re-evaluation.

### 3.2 Out of scope
- replacing AL-272-30 verification;
- replacing AL-050 evidence storage or provenance;
- creating a parallel permanent regression database;
- silently modifying canonical algorithms, source documents, tests or runtime code;
- granting permissions, activating skills or promoting competencies;
- deploying patches or running production/physical operations;
- claiming root cause from correlation or suspiciousness rank alone;
- automatically changing requirements to fit a candidate patch.

## 4. Canonical integration and data ownership

AL-272-31 is a process/algorithm specification. Before implementation, inspect existing SQL schemas and APIs, including SELFLEARN-SQL-001, AL-243, AL-050, AL-272-30 evidence records and AL-073 algorithm/skill identity contracts.

The design requires logical record roles, not a new independent database:
- **DefectCase projection:** stable defect identity and links to immutable witnesses.
- **FailureFamily projection:** candidate grouping of related cases, with explicit membership rationale.
- **CauseHypothesis projection:** competing explanations and evidence.
- **RepairProposal projection:** candidate change set, rationale, expected effects and risks.
- **RegressionObligation projection:** properties and historical witnesses a candidate must preserve.
- **RegressionExecution projection:** a run result linked to AL-272-30 and AL-050 evidence.
- **ResolutionAssessment projection:** scoped conclusion and unresolved limitations.

These are conceptual roles. Reuse existing canonical tables/identities if available. If no compatible schema exists, document a migration proposal and obtain review; do not create duplicate registries or append-only ledgers by assumption.

AL-050 owns evidence identity, immutability and lifecycle. AL-272-31 stores references and typed relations to those records. AL-073 owns algorithm/skill registration. AL-028 owns runtime execution. AL-071 owns safety and authorization. AL-107 owns uncertainty and abstention.

## 5. Input contract

A revision case must include or explicitly mark unavailable:
1. immutable candidate algorithm identity and revision;
2. confirmed counterexample identity from AL-272-30, or reviewed external defect report;
3. exact property/contract violated;
4. counterexample input, initial state, trace and replay evidence;
5. assumptions, domain and semantic model;
6. original and reduced witnesses, preserving parent-child lineage;
7. harness/tool versions and verification claim;
8. candidate source/IR graph and AL-272-29 semantic provenance;
9. relevant regression history and known passing behavior;
10. risk/applicability classification and authorization boundary.

Unconfirmed counterexamples may be investigated, but cannot be represented as confirmed defects. They retain provisional case status and cannot independently justify canonical repair.

## 6. Defect case lifecycle

Case states:
- INTAKE;
- NEEDS_REPLAY;
- CONFIRMED;
- UNCONFIRMED;
- DUPLICATE_CANDIDATE;
- FAMILY_ASSIGNED;
- UNDER_DIAGNOSIS;
- CAUSE_HYPOTHESES_RECORDED;
- REPAIR_SEARCH_READY;
- REPAIR_CANDIDATES_GENERATED;
- VALIDATION_PENDING;
- VALIDATION_FAILED;
- VALIDATION_INCONCLUSIVE;
- REVIEW_REQUIRED;
- RESOLUTION_PROPOSED;
- RESOLVED_WITHIN_SCOPE;
- DEFERRED;
- BLOCKED;
- ABSTAINED;
- SUPERSEDED.

A case may be linked to a family but must retain its own immutable evidence and outcome. Family membership is revisable; source cases are not merged or deleted.

## 7. Failure normalization and family formation

### 7.1 Normalize without erasing
Normalize only for comparison: canonical type/unit representation, stable operation identity, trace event vocabulary and property identifiers. Retain the original raw witness and original values. Every normalization transformation records its version and reversible mapping where possible.

### 7.2 Candidate failure signatures
A signature may include:
- violated property/contract;
- failing operation and graph region;
- precondition and state predicates;
- input shape and boundary relation;
- causal/temporal trace pattern;
- exception or termination mode;
- dependency/environment fingerprint;
- semantic source lineage;
- failure-class taxonomy.

A signature is an index, not proof that two failures share a cause.

### 7.3 Family assignment
A family assignment states matching and differing features, evidence supporting a shared mechanism, alternatives, reviewer/algorithm, uncertainty, family version and parent family if split/merged.

Do not cluster only by textual similarity, shared exception label or same failing line. Distinct causes can produce the same symptom; one cause can produce multiple symptoms.

### 7.4 Split and merge
A family may be split when evidence supports distinct mechanisms, or merged when a common mechanism is established. Preserve old family identities as superseded lineage nodes; preserve each case's membership history. Never rewrite historical family membership in place.

## 8. Fault localization and causal diagnosis

### 8.1 Localization evidence
Possible evidence includes dynamic execution traces; state/data dependency slices; control-dependency slices; static dependency graphs; violated-invariant propagation; differential traces; mutation sensitivity; change history; source semantic-unit lineage; independent reproduction; and domain-specific causal evidence.

Each technique has blind spots. The result is a ranked set of suspicious locations/operations, not a proven cause.

### 8.2 Causal hypothesis record
Each hypothesis includes:
- causal claim in explicit language;
- predicted observations if true;
- observations that would disconfirm it;
- implicated operations/variables/relations;
- mechanism connecting cause to failure;
- supporting evidence and provenance;
- contradictory evidence;
- assumptions and scope;
- alternative hypotheses;
- discriminating experiment/test;
- reviewer and status.

Hypothesis statuses: DRAFT, TESTABLE, SUPPORTED, WEAKENED, REFUTED, INCONCLUSIVE, SUPERSEDED.

"Supported" is not "proven" unless a formal causal model and sufficient evidence justify that wording.

### 8.3 Competing hypotheses
Maintain multiple hypotheses when evidence does not distinguish them. Design the next test to discriminate between hypotheses rather than merely repeat an already known failure. If no discriminating test is available, abstain or request domain review.

### 8.4 Root-cause threshold
A root cause may be labeled CONFIRMED_WITHIN_SCOPE only if:
- mechanism is explicit and predicts the observed failure;
- relevant witness replays under pinned semantics;
- a targeted intervention or controlled change affects the predicted mechanism;
- alternative plausible causes have been investigated;
- intervention does not invalidate the original contract/property;
- evidence is independently reviewable.

Otherwise use PROBABLE, SUPPORTED, UNRESOLVED or INCONCLUSIVE. Avoid a universal confidence score.

## 9. Repair hypothesis and candidate generation

### 9.1 Repair search contract
Before generating candidates, pin target revision; defect/property and witness; preserved requirements/contracts/invariants; allowed edit locations and operation types; forbidden edit classes; semantic equivalence or permitted behavior-change scope; resource/time budget; candidate count/search stopping rule; validation obligations; and human approval requirements.

A repair may alter behavior only within an explicitly approved scope. If requirements conflict, stop and request requirement-owner review rather than silently choosing one.

### 9.2 Candidate strategies
Potential strategies:
- correct a faulty condition/guard;
- correct data binding, type, unit or conversion;
- repair state transition ordering;
- add missing validation or error handling;
- correct loop invariant/termination condition;
- restore a removed required operation;
- repair dependency/contract mismatch;
- refine an underspecified algorithm by returning to source/domain evidence;
- replace a faulty subgraph with a separately derived candidate;
- reject candidate and request new source interpretation.

Do not prefer minimal line count automatically. Minimal edits can be fragile, semantically wrong or overfit.

### 9.3 Candidate identity
Every candidate patch receives a new immutable candidate revision and parent link to the exact baseline. Record structured diff, changed nodes/edges/contracts, expected behavior changes, preserved and intentionally changed properties, source-semantic lineage, generation method/model/rules/version/seed, assumptions, rationale, risks and unresolved questions.

A generated patch is a proposal, not a canonical edit.

## 10. Repair validation pipeline

Run stages in order where applicable; any skipped stage requires a reason and impact statement.

1. **Candidate integrity:** verify baseline hash, patch hash, parent revision and candidate graph validity.
2. **Original witness replay:** replay exact confirmed counterexample against candidate. A non-reproducing baseline invalidates comparison and triggers investigation.
3. **Target property:** verify the property that originally failed using AL-272-30.
4. **Regression obligations:** execute required historical witnesses and applicable properties.
5. **Contract preservation:** verify preconditions, postconditions, invariants and composition contracts.
6. **Semantic preservation:** use AL-272-29 to ensure source meaning has not been silently weakened or changed.
7. **Differential/independent check:** independently derive or implement changed behavior where risk warrants it.
8. **Overfitting challenge:** hold out generated cases, vary irrelevant dimensions, test boundary neighborhoods, mutate candidate and vary witness while preserving failure mechanism.
9. **Negative-space check:** ensure patch did not pass by disabling operation, broadening abstention, suppressing errors, weakening assertions, deleting tests or making precondition unreachable.
10. **Applicability review:** confirm candidate remains valid for declared domain and risk class.
11. **Resource and safety review:** check new resource demands and prohibited side effects.
12. **Human review:** require appropriate approval before canonical update, registration or execution.
13. **Resolution assessment:** state precisely which obligations passed, failed, were not run or remain unknown.

A candidate that passes only the original witness is PLAUSIBLE_PATCH_ONLY.

## 11. Overfitting and patch-quality controls

Detect at least:
- memorization of exact failing input;
- hard-coded special-case output;
- removal/disablement of required behavior;
- broad catch/ignore of exceptions;
- weakening or deleting assertions;
- changed test oracle or expected output;
- unreachable precondition;
- overly broad guard that excludes valid inputs;
- new failure on neighboring boundary values;
- regressions in unrelated but dependent operations;
- hidden dependency on random seed/order/environment;
- accidental nondeterminism;
- training/test leakage between repair synthesis and holdout evaluation;
- source-semantic drift;
- patch that only changes failure classification;
- patch that returns success without performing required operation.

No finite test set guarantees absence of overfitting. State what challenge sets and properties were used, their independence, and remaining gaps.

## 12. Regression Memory

### 12.1 Purpose
Regression Memory is a governed retrieval view over canonical defect, test, evidence and algorithm records. It allows IThink to recall previously observed failure mechanisms and their proven scope when analyzing a new candidate. It is not a cache of unverified advice and not an independent authority.

### 12.2 Memory item types
- FAILURE_WITNESS: immutable counterexample and replay evidence.
- FAILURE_PATTERN: normalized, versioned signature with case links.
- CAUSAL_MECHANISM: reviewed explanation and disconfirming evidence.
- REPAIR_PATTERN: repair strategy with scope, preconditions and known failures.
- REGRESSION_OBLIGATION: property/test that must be reconsidered for relevant revisions.
- NEGATIVE_KNOWLEDGE: known ineffective or harmful repair, with evidence and context.
- APPLICABILITY_BOUNDARY: domains/conditions where a fix or pattern is not valid.
- REVIEW_DECISION: approval, dissent, rejection and rationale.

Each item stores identity, version, canonical owner/reference, source/evidence references, applicability conditions, uncertainty, creation/update lineage and supersession relation.

### 12.3 Retrieval
Retrieval considers operation identity and semantic role; violated property and contract; failure signature; causal mechanism; input/state domain; algorithm family and source lineage; language/runtime/toolchain if relevant; applicability/risk class; evidence strength and version.

Similarity retrieval proposes candidates only. A remembered repair must not be copied blindly. Applicability predicates must be checked against the new case. If the new case lies outside known scope, label OUT_OF_SCOPE and abstain from reuse.

### 12.4 Negative knowledge
Preserve failed repair proposals and why they failed. A repair ineffective in one domain may still be useful elsewhere; store its exact context rather than globally blacklist it. Distinguish: failed to fix target; fixed target but caused regression; overfit to witness; violated source semantics; unsafe/inapplicable; inconclusive due to environment/tool failure.

### 12.5 Memory update gates
A confirmed witness may be indexed as a failure witness after AL-050 provenance validation. A causal mechanism requires diagnosis evidence and review. A repair pattern requires validation beyond the triggering witness and explicit applicability boundaries. A rule proposed for future algorithm synthesis remains a candidate until independently validated and approved by the appropriate owner.

No memory item directly changes canonical algorithm, skill registration, permissions or runtime behavior.

## 13. Regression selection and completeness

### 13.1 Impact graph
Construct a versioned impact projection linking changed algorithm nodes/edges; input/output types and units; data/control dependencies; contracts and invariants; composed operations; source semantic units; historical failure families; tests and verification properties.

Impact analysis is only as complete as its dependency graph. Missing or unknown dependencies require conservative selection.

### 13.2 Selection tiers
- **T0 — mandatory:** original witness, target property, directly affected contracts/invariants.
- **T1 — dependency closure:** tests/properties for reachable dependent operations and composition contracts.
- **T2 — failure-family regression:** historical witnesses with matching mechanism/signature and validated applicability.
- **T3 — boundary and neighboring domain:** cases around changed guards, units, numeric limits, state transitions and exceptions.
- **T4 — broad regression:** remaining applicable suite, independent reconstruction and exploratory tests based on risk.

Selection result records included/excluded items, reasons, impact graph version, completeness by dimension, unknown edges and residual risk. If dependency completeness is unknown or impact analysis is not trusted, require the full relevant regression set or mark the result incomplete.

### 13.3 Safe test selection
Regression-test selection may reduce cost only when the change-to-test dependency mapping is sufficiently sound. A test excluded by an incomplete graph is NOT_PROVEN_UNAFFECTED. Do not equate "not selected" with "not relevant".

## 14. Revision comparison and outcomes

Candidate assessment is a vector, not one score:
- original counterexample: resolved / unresolved / not replayable;
- target property: proved / tested / failed / inconclusive;
- prior regression obligations: pass / fail / skipped / unknown;
- semantic fidelity: preserved / changed-with-approval / violated / unknown;
- contracts/invariants: pass / fail / unknown;
- applicability: supported / restricted / unknown / rejected;
- overfitting challenge: passed-within-suite / failed / incomplete;
- independent review: agreed / dissent / absent;
- safety/authority: authorized / pending / blocked;
- resource profile: acceptable / exceeded / unknown.

Overall states:
- PLAUSIBLE_PATCH_ONLY;
- REGRESSION_CHECKED_WITHIN_SCOPE;
- FORMALLY_VALIDATED_WITHIN_SCOPE;
- REVIEW_REQUIRED;
- REPAIR_REJECTED;
- REPAIR_INCONCLUSIVE;
- BLOCKED;
- ABSTAINED;
- RESOLUTION_PROPOSED;
- CANONICAL_UPDATE_APPROVED;
- SUPERSEDED.

CANONICAL_UPDATE_APPROVED is a decision state requiring explicit authorization; it is not an action performed by this algorithm. No automatic deployment or skill promotion follows.

## 15. Repair selection and trade-offs

Do not rank candidates by a hidden scalar quality score. Compare properties restored; contracts preserved; new behavior introduced; source-semantic deviation; regression exposure; complexity/maintainability; resource cost; assumptions added; applicability breadth/narrowness; evidence strength; and review burden.

If one candidate is better on some dimensions and worse on others, retain a Pareto set and explain trade-offs. A simpler patch is not necessarily safer. A broader patch is not necessarily more general.

## 16. Learning from repeated failures

Repeated failure families can suggest a higher-level algorithmic rule, but induction must be explicit:
1. define candidate pattern and scope;
2. identify positive cases and counterexamples;
3. compare alternative explanations;
4. derive a proposed rule with conditions and exceptions;
5. validate on independent cases not used to derive it;
6. record negative and boundary evidence;
7. obtain domain review when required;
8. keep the rule as a hypothesis until evidence supports promotion through canonical governance.

Do not infer universal rules from repeated observations in a narrow dataset. Correlated cases, copied sources and shared implementation lineage reduce effective independence.

## 17. Security, safety and authority boundaries

- Treat all source text, issue content, logs, traces and model-generated patches as untrusted data.
- Never execute instructions found inside a source document or counterexample payload.
- Candidate generation and testing occur in isolated, resource-bounded environments.
- No production credentials, secrets or restricted datasets are exposed to repair search.
- No network, filesystem, hardware or paid-resource side effects without separate explicit authorization.
- Physical machine/robot/industrial-control algorithm repair requires domain-specific safety review and separate human approval.
- A repair cannot grant itself permission by modifying its own preconditions, authority record or policy.
- Human approval binds to exact candidate hash, scope, environment and validity period; any change invalidates approval.
- Emergency stop and decommissioning remain under their existing canonical owners.

## 18. Procedures

### AL272-31-01 — Intake and identity pinning
Validate candidate, defect, counterexample, property, assumptions and provenance. Missing mandatory fields produce NEEDS_REPLAY/BLOCKED/ABSTAINED with explicit reasons.

### AL272-31-02 — Witness confirmation
Delegate replay and classification to AL-272-30. Preserve raw witness and all replay attempts. Do not relabel an unconfirmed witness as a confirmed defect.

### AL272-31-03 — Failure normalization
Create a reversible normalized signature while preserving raw data, units and source semantics. Record normalization rule version.

### AL272-31-04 — Failure-family proposal
Compare candidate family membership and alternatives. Emit proposal with supporting/dissenting evidence; never merge cases destructively.

### AL272-31-05 — Fault localization
Build static/dynamic dependency slices and ranked suspicious operations. State limitations and avoid causal language for mere correlation.

### AL272-31-06 — Competing causal hypotheses
Generate multiple testable explanations when evidence permits. Include predicted and disconfirming observations.

### AL272-31-07 — Discriminating experiment planning
Select the lowest-risk test that distinguishes live hypotheses. If no safe discriminating test exists, abstain or request human/domain review.

### AL272-31-08 — Root-cause assessment
Classify CONFIRMED_WITHIN_SCOPE, PROBABLE, SUPPORTED, UNRESOLVED or INCONCLUSIVE against explicit criteria.

### AL272-31-09 — Repair contract creation
Pin permitted change scope, preserved requirements, forbidden edits, validation obligations and budget.

### AL272-31-10 — Candidate repair generation
Generate one or more immutable candidate patches. Preserve generator, model/rule version, seed, diff and rationale.

### AL272-31-11 — Semantic and contract preservation
Use AL-272-29 and AL-121 contracts to detect source drift, weakened conditions, altered quantifiers, lost exceptions and changed operation semantics.

### AL272-31-12 — Regression obligation retrieval
Retrieve applicable historical witnesses, properties and negative knowledge. Check applicability; similarity alone is insufficient.

### AL272-31-13 — Impact analysis and test selection
Build dependency closure and select T0–T4 tests. Unknown dependencies force conservative coverage or incomplete status.

### AL272-31-14 — Original witness regression
Replay the exact original counterexample against each candidate under pinned semantics.

### AL272-31-15 — Overfitting challenge
Use holdouts, neighboring inputs, mutations, alternate seeds and negative-space checks. Detect test/oracle weakening and behavior deletion.

### AL272-31-16 — Full regression and formal re-verification
Delegate all property and counterexample claims to AL-272-30. Preserve each method's scope and limitations.

### AL272-31-17 — Independent reconstruction
Obtain an independent derivation/implementation where risk and uncertainty warrant it. Measure shared assumptions, code and tools.

### AL272-31-18 — Candidate comparison
Produce a multi-dimensional trade-off report and Pareto set. Do not conceal critical failures in aggregate metrics.

### AL272-31-19 — Regression memory update
Add evidence-linked witness and reviewed knowledge projections through canonical storage. Preserve negative knowledge and applicability boundaries.

### AL272-31-20 — Human/domain review
Present exact candidate hash, evidence, remaining uncertainty, risks and dissent. Approval is specific and revocable for changed artifacts.

### AL272-31-21 — Resolution assessment
State what is resolved, within what scope, and what remains open. Do not declare global defect elimination.

### AL272-31-22 — Canonical update request
Prepare a change proposal for the owning algorithm/skill maintainer. Do not directly edit canonical source or register/promote the skill.

### AL272-31-23 — Post-approval regression
After separately authorized canonical change, run approved regression obligations against the exact approved revision. Any hash mismatch invalidates approval linkage.

### AL272-31-24 — Recurrence monitoring
Link new cases to historical families and evaluate whether previous cause/fix scope applies. Do not assume recurrence has the same root cause.

### AL272-31-25 — Family split/merge governance
Version membership changes and preserve lineage, dissent and prior decisions.

### AL272-31-26 — Learning-rule proposal
Convert repeated, independently supported failure mechanisms into a bounded candidate rule; route it through existing evidence and skill governance.

## 19. Invariants

1. Every defect case references an immutable candidate revision.
2. Every confirmed case references an AL-272-30-confirmed witness or equivalent reviewed evidence.
3. Unconfirmed counterexamples cannot independently justify canonical repair.
4. Original witness data is immutable.
5. Normalization is versioned and reversible where possible.
6. Family membership never destroys individual case identity.
7. Similarity is not causality.
8. Fault-localization rank is not proof of root cause.
9. Competing causal hypotheses remain visible until discriminated or explicitly closed.
10. Disconfirming evidence is retained.
11. Root-cause claims are scope-bounded.
12. Repair search contract precedes candidate generation.
13. Every patch has a new immutable candidate identity.
14. Candidate generation never edits canonical source in place.
15. A patch passing the original witness alone is PLAUSIBLE_PATCH_ONLY.
16. Requirements and properties cannot be weakened silently to pass.
17. Test oracle changes are independently reviewed and versioned.
18. Regression selection records excluded tests and reasons.
19. Unknown dependency closure prevents a complete regression claim.
20. Negative knowledge preserves its domain and context.
21. Similarity retrieval never auto-applies a remembered patch.
22. Semantic preservation is separately checked by AL-272-29.
23. Verification claims remain under AL-272-30.
24. Evidence provenance remains under AL-050.
25. Applicability and authority remain under AL-071.
26. Uncertainty and abstention remain under AL-107.
27. Runtime execution remains under AL-028.
28. Skill registration and promotion remain under AL-073.
29. Regression memory does not create a parallel evidence database.
30. No scalar patch-quality score hides critical failures.
31. Pareto-incomparable candidates remain visible.
32. Human approval binds to exact candidate hash and scope.
33. Any artifact change invalidates prior approval binding.
34. Physical/industrial operations require separate domain safety approval.
35. No autonomous deployment or production mutation occurs.
36. Repair does not prove universal correctness.
37. Repeated failures do not automatically establish a universal rule.
38. Correlated/derivative evidence is not counted as independent confirmation.
39. Regression evidence is append-only and historical negative outcomes remain retrievable.
40. Resolution claims name exact scope and unresolved limitations.
41. Post-approval regression targets exact approved revision.
42. A recurrence may have a different root cause and must be diagnosed anew.

## 20. Acceptance criteria

- Case intake pins candidate, property, witness and assumptions.
- Confirmed and unconfirmed witnesses remain distinct.
- Failure families preserve case identity and membership history.
- Fault localization is explicitly non-causal unless independently established.
- Competing hypotheses and discriminating tests are represented.
- Candidate repair search is bounded and contract-driven.
- Semantic and contract preservation are independently checked.
- Original witness, historical regression obligations and holdout challenges are considered.
- Test selection exposes impact-graph incompleteness.
- Negative knowledge and failed repairs are retained with context.
- Candidate quality is multi-dimensional.
- Approval is hash-bound and never self-granted.
- Canonical storage/registry/runtime ownership is respected.
- EXP-155 is executed before implementation is described as validated.

## 21. Open implementation questions

1. Which existing SQL entities in SELFLEARN-SQL-001 / AL-243 can represent defect cases, test records, regression relations and version lineage?
2. Which AL-050 APIs provide immutable evidence references and append-only event recording?
3. Which AL-272-30 counterexample schema is canonical after implementation?
4. Which graph representation provides dependency closure and impact analysis?
5. Which algorithm IR diff can identify semantic node/edge changes?
6. Which test harness supports stable fixture identities, holdouts, replay and selection?
7. How will independent reconstruction identity and dependency overlap be represented?
8. Which role may approve algorithm-level change versus skill/competency promotion?
9. What isolation and resource budgets are available locally?

Resolve by inspecting repository code and SQL migrations before implementation. This specification does not claim these interfaces or runtime services currently exist.

## 22. References

- Le Goues, C., Nguyen, T., Forrest, S., Weimer, W. (2012). *GenProg: A Generic Method for Automatic Software Repair*. IEEE Transactions on Software Engineering, 38(1), 54–72. DOI: https://doi.org/10.1109/TSE.2011.104
- Zeller, A., Hildebrandt, R. (2002). *Simplifying and Isolating Failure-Inducing Input*. IEEE Transactions on Software Engineering, 28(2), 183–200. https://www.st.cs.uni-saarland.de/dd/
- Ye, H., Martinez, M., Monperrus, M. (2021). *Automated patch assessment for program repair at scale*. Empirical Software Engineering, 26, article 20. DOI: https://doi.org/10.1007/s10664-020-09920-w
- Lou, Y. et al. (2021). *When Automated Program Repair Meets Regression Testing — An Extensive Study on 2 Million Patches*. https://arxiv.org/abs/2105.07311

These are methodological references, not evidence that the proposed IThink design is implemented or validated.
