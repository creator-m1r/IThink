# AL-AR04-272-59 — Cognitive Conflict Resolution, Evidence Arbitration and Coherence Maintenance

**Status:** SPECIFICATION  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED  
**Parent chain:** AL-272-57, AL-272-58  
**Canonical principle:** preserve evidence and disagreement; never manufacture coherence by deleting inconvenient information.

## 1. Purpose and scope

Define a deterministic, auditable conflict-resolution subsystem for IThink. It receives claims and evidence from the unified cognitive workspace and competency coordination layer, determines whether apparent disagreements are genuine, reconstructs their provenance and dependencies, evaluates competing arguments, proposes bounded resolutions and preserves unresolved alternatives.

This is an engineering architecture for epistemic data management and reasoning. It does not claim consciousness, human-like belief, unrestricted introspection or infallible truth detection.

## 2. Research-derived design constraints

1. **Belief revision is a formal change problem.** AGM-style belief revision studies how a knowledge state can be revised in response to new, potentially inconsistent information while controlling information loss. IThink therefore separates immutable source claims from revisable derived acceptance/projection states. See Hans Rott, *Belief Revision* (Cambridge, 2008/2012 online): https://doi.org/10.1017/CBO9780511814273.027
2. **Inconsistency must not cause arbitrary inference.** Paraconsistent logic is motivated by databases and automated reasoning in which multiple sources can create inconsistent records; hidden contradictions must not make unrelated conclusions derivable. See Stanford Encyclopedia of Philosophy, *Paraconsistent Logic*: https://plato.stanford.edu/entries/logic-paraconsistent/
3. **Evidence dependence matters.** Multiple reports are not independent merely because they are separate reports; shared data, methods or sources can create redundant support and overconfidence. See Pilditch, Hahn & Lagnado, *The problem of dependency* (2025): https://doi.org/10.1007/s11229-025-04969-w
4. **Argument structure is richer than a pro/con count.** Computational argumentation distinguishes claims, supporting reasons, attacks and assessment; the 2025 survey maps 150 datasets and 148 methods. See *From text mining to intelligent debate: Task frameworks and technological evolution in computational argumentation* (2025), a survey describing 150 datasets and 148 methods: https://www.sciencedirect.com/science/article/pii/S0306457325004066. The DOI was not independently verified in this research pass, so it is intentionally omitted.
5. **Causal disagreement needs mechanism and assumptions.** Inconsistent causal conclusions can arise from model/specification choices and assumptions; mechanistic evidence may help discriminate explanations. See Maziarz (2021): https://doi.org/10.1007/s11229-021-03232-2
6. **Statistical uncertainty does not settle identification assumptions.** Sampling uncertainty and uncertainty about confounding, instruments or identification conditions are distinct. See *Causal Inference in Clinical Research: A Primer* (2026): https://pmc.ncbi.nlm.nih.gov/articles/PMC13665604/

These sources motivate design constraints, not proof that one arbitration algorithm is universally optimal. Domain-specific validation is mandatory.

## 3. Architectural ownership and interfaces

- **AL-272-57:** owns task-scoped cognitive workspace, working context and bounded context restoration. AL-272-59 reads references and returns conflict projections; it does not own working-memory storage.
- **AL-272-58:** owns message transport, subscriptions, routing and delivery. AL-272-59 consumes delivered messages; it does not redefine broker semantics.
- **AL-050:** canonical provenance and evidence lineage.
- **AL-107:** uncertainty representation and calibration semantics.
- **AL-113:** canonical world model and entity/relation ownership.
- **AL-122:** alternative explanations and latent-factor candidates.
- **AL-130:** discrepancy diagnosis and fault localization.
- **AL-131:** hypothesis lifecycle and status transitions.
- **AL-210:** construct validity.
- **AL-272-38/39/40:** causal reasoning, scientific inquiry and evidence synthesis.
- **AL-073:** competency ownership/registration.
- **AL-089:** safety and authorization.
- **AL-028:** runtime orchestration.

No parallel canonical fact registry, provenance ledger, hypothesis registry, evidence database or policy authority is introduced.

## 4. Core data model

### 4.1 ConflictCase
Fields: conflict_id; schema_version; created_at; task/project scope; subject/entity references; comparison_scope; conflict_class; claim_version_refs[]; evidence_refs[]; provenance_dependency_graph_ref; affected_canonical_owners[]; status; priority dimensions; resource_budget_ref; policy_version; audit_ref.

### 4.2 ClaimRecord (reference, not copied canonical ownership)
Fields: claim_id/version; normalized proposition; original expression reference; polarity; predicate; entity reference; quantifier; units; coordinate frame; population; temporal interval; operating context; modality; epistemic status; producer competency/version; assumptions; limitations; provenance reference; canonical owner.

### 4.3 EvidenceRecord
Fields: evidence_id/version; evidence kind (observation, measurement, dataset, experiment, source report, proof, model output, replication, testimony, derived analysis); source and provenance references; method; instrument; calibration; sample/population; temporal coverage; transformations; quality dimensions; uncertainty components; scope; independence/dependency links; access state; limitations.

### 4.4 ArgumentGraph
Typed nodes: Claim, Premise, Evidence, Assumption, Warrant, Rule, Rebuttal, Undercutter, Exception, Qualifier, AlternativeExplanation, DecisionCriterion. Typed edges: supports, attacks, undercuts, depends_on, derived_from, qualifies, contradicts, applies_under, supersedes, temporally_precedes. Every edge has provenance, scope and rule/version.

### 4.5 ArbitrationResult
Fields: conflict_id; outcome_class; admitted/excluded evidence refs with reasons; comparability result; source-dependency findings; uncertainty profile; active alternatives; decision rule; selected disposition; unresolved questions; canonical-owner requests; human approval requirements; verification state; audit lineage.

## 5. Conflict taxonomy

The engine must distinguish:
- direct logical contradiction;
- numeric or measurement disagreement;
- model-structure/parameter disagreement;
- causal explanation disagreement;
- temporal mismatch;
- population or operating-scope mismatch;
- entity-resolution ambiguity;
- unit/reference-frame incompatibility;
- construct/definition ambiguity;
- evidence-quality disagreement;
- incomplete argument or hidden assumption;
- apparent conflict caused by dependent duplicate evidence;
- unresolved/unknown conflict.

A conflict is not declared merely because two text strings differ. The proposition and comparison scope must be normalized and shown to overlap.

## 6. Evidence evaluation dimensions

Evaluate independently, never silently compressing into one universal score:
- relevance to the exact proposition;
- directness of observation;
- method/design suitability;
- construct and measurement validity;
- instrument calibration and traceability;
- sampling and population coverage;
- internal/external validity and bias risks;
- reproducibility/replication;
- source independence and shared upstream dependencies;
- temporal freshness and regime stability;
- uncertainty and missingness;
- applicability to target context;
- provenance completeness;
- formal validity for deductive proofs;
- model assumptions and discrepancy.

A decision policy may use explicit weights or thresholds only when justified for a declared domain and decision. The component vector and rationale must remain available. No generic source credibility scalar is allowed.

## 7. Four-valued claim support

For each proposition, represent support and refutation independently:
- neither supported nor refuted (unknown);
- supported only;
- refuted only;
- both supported and refuted (inconsistent).

This is a query-state representation inspired by paraconsistent/four-valued approaches, not a declaration that every domain's semantics reduce to four values. Local contradictions must not explode into arbitrary conclusions. Classical inference is permitted only over a context whose consistency conditions are established for the relevant query.

## 8. Arbitration workflow

1. Intake conflict references and freeze a versioned evidence snapshot.
2. Resolve canonical claim/evidence references and access permissions.
3. Normalize propositions while retaining original expressions.
4. Establish comparison scope and semantic compatibility.
5. Classify the conflict; separate temporal/context differences from true contradiction.
6. Build argument graph and provenance dependency graph.
7. Identify duplicate, dependent and independent evidence paths.
8. Evaluate evidence dimensions and uncertainty separately.
9. Inspect assumptions, inference rules, measurement models and causal identification.
10. Generate alternative explanations only as labeled hypotheses.
11. Identify discriminating evidence and possible counterexamples.
12. Apply declared domain policy; if absent, incomplete or inapplicable, abstain.
13. Select a disposition: retain both; scope-separate; qualify; request evidence; propose derived-view revision; route to canonical owner; request human adjudication; defer; abstain.
14. Verify that the disposition follows from the admitted evidence and policy.
15. Write immutable resolution record; preserve unresolved branches and reopening triggers.

## 9. Minimal revision and preservation

The engine may propose a revision to a derived projection or hypothesis state, but it cannot overwrite original observations, measurements, source claims or historical decisions. Revision must be scoped to the proposition, entity, interval, context and policy version. When several revisions satisfy the evidence, preserve alternatives or request human adjudication. Information loss must be measured and disclosed.

## 10. Decision and abstention rules

Mandatory abstention conditions include: missing claim identity; unresolved entity ambiguity; incompatible units/frames; unknown provenance for decisive evidence; unbounded source dependence; missing comparison scope; unavailable domain policy; expired or revoked authority; evidence snapshot incomplete; contradictory evidence with no justified discriminator; resource/deadline exhaustion; unresolved safety-critical disagreement.

Urgency can change scheduling but cannot increase evidential support. Competency seniority, majority vote, source popularity, repetition, confidence wording and rhetorical certainty are not truth criteria.

## 11. Human governance and authority

- Arbitration is not external-action authorization.
- A conflict resolution cannot authorize machine motion, deployment, publication, deletion, financial action or access expansion.
- Human approval must bind to exact conflict ID, evidence snapshot hash, proposed disposition, target canonical owner, policy version, expiry and scope.
- Changed evidence or policy invalidates approval.
- The system cannot approve its own proposal or silently promote a hypothesis to canonical fact.
- Human adjudication and automated analysis remain separately attributed.

## 12. Resource-aware implementation strategy

Initial prototype: offline local SQL-backed references and deterministic in-process evaluators. Reuse existing provenance and canonical registries; avoid duplicating evidence payloads. Store large source material outside working memory and resolve immutable references on demand. Build argument/provenance graphs incrementally, cache versioned derived projections, and invalidate caches when dependency versions change. All expensive evidence acquisition is separately budgeted. No external broker or GPU is required.

## 13. Procedures and invariants

The following 40 procedures define the subsystem boundary. Each procedure has 10 invariants; total: 400.

### AL272-59-01 — Conflict intake and identity
Register a conflict only when two or more claim records are shown to be mutually incompatible under an explicit comparison scope. Preserve each original claim and source.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I001.** Original claim text and immutable source references remain preserved.
- **I002.** Claim identity is distinct from wording, source identity and competency identity.
- **I003.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I004.** Unknown, missing and inaccessible evidence remain distinct states.
- **I005.** Provenance is retained across every derived record and transformation.
- **I006.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I007.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I008.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I009.** Any status change is versioned, attributable and routed to its canonical owner.
- **I010.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-02 — Claim normalization
Normalize predicate, entity identity, polarity, units, coordinate frame, quantifiers, population, temporal interval, modality and context without rewriting source wording.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I011.** Original claim text and immutable source references remain preserved.
- **I012.** Claim identity is distinct from wording, source identity and competency identity.
- **I013.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I014.** Unknown, missing and inaccessible evidence remain distinct states.
- **I015.** Provenance is retained across every derived record and transformation.
- **I016.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I017.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I018.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I019.** Any status change is versioned, attributable and routed to its canonical owner.
- **I020.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-03 — Comparability gate
Determine whether claims address the same proposition, entity, conditions, measurement construct and time scope; classify non-comparable claims separately.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I021.** Original claim text and immutable source references remain preserved.
- **I022.** Claim identity is distinct from wording, source identity and competency identity.
- **I023.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I024.** Unknown, missing and inaccessible evidence remain distinct states.
- **I025.** Provenance is retained across every derived record and transformation.
- **I026.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I027.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I028.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I029.** Any status change is versioned, attributable and routed to its canonical owner.
- **I030.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-04 — Contradiction taxonomy
Classify direct logical contradiction, numeric disagreement, temporal mismatch, scope mismatch, causal disagreement, model disagreement, measurement disagreement, terminology ambiguity and apparent conflict.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I031.** Original claim text and immutable source references remain preserved.
- **I032.** Claim identity is distinct from wording, source identity and competency identity.
- **I033.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I034.** Unknown, missing and inaccessible evidence remain distinct states.
- **I035.** Provenance is retained across every derived record and transformation.
- **I036.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I037.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I038.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I039.** Any status change is versioned, attributable and routed to its canonical owner.
- **I040.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-05 — Argument graph construction
Represent claims, premises, evidence, warrants, assumptions, rebuttals, qualifiers and inference rules as typed nodes and edges.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I041.** Original claim text and immutable source references remain preserved.
- **I042.** Claim identity is distinct from wording, source identity and competency identity.
- **I043.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I044.** Unknown, missing and inaccessible evidence remain distinct states.
- **I045.** Provenance is retained across every derived record and transformation.
- **I046.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I047.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I048.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I049.** Any status change is versioned, attributable and routed to its canonical owner.
- **I050.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-06 — Support and attack relation
Record support, rebuttal, undercutting defeater, exception, dependency and contextual qualification as distinct relations.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I051.** Original claim text and immutable source references remain preserved.
- **I052.** Claim identity is distinct from wording, source identity and competency identity.
- **I053.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I054.** Unknown, missing and inaccessible evidence remain distinct states.
- **I055.** Provenance is retained across every derived record and transformation.
- **I056.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I057.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I058.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I059.** Any status change is versioned, attributable and routed to its canonical owner.
- **I060.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-07 — Evidence provenance expansion
Resolve evidence lineage to original observation, dataset, instrument, study, transformation and report; detect shared upstream origins.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I061.** Original claim text and immutable source references remain preserved.
- **I062.** Claim identity is distinct from wording, source identity and competency identity.
- **I063.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I064.** Unknown, missing and inaccessible evidence remain distinct states.
- **I065.** Provenance is retained across every derived record and transformation.
- **I066.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I067.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I068.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I069.** Any status change is versioned, attributable and routed to its canonical owner.
- **I070.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-08 — Source independence analysis
Estimate independence only from documented provenance and design relationships; do not infer independence from different URLs, authors or competency names.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I071.** Original claim text and immutable source references remain preserved.
- **I072.** Claim identity is distinct from wording, source identity and competency identity.
- **I073.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I074.** Unknown, missing and inaccessible evidence remain distinct states.
- **I075.** Provenance is retained across every derived record and transformation.
- **I076.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I077.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I078.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I079.** Any status change is versioned, attributable and routed to its canonical owner.
- **I080.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-09 — Evidence quality dimensions
Assess method fit, measurement validity, calibration, sample coverage, bias risk, reproducibility, recency, directness and applicability independently.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I081.** Original claim text and immutable source references remain preserved.
- **I082.** Claim identity is distinct from wording, source identity and competency identity.
- **I083.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I084.** Unknown, missing and inaccessible evidence remain distinct states.
- **I085.** Provenance is retained across every derived record and transformation.
- **I086.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I087.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I088.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I089.** Any status change is versioned, attributable and routed to its canonical owner.
- **I090.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-10 — Evidence relevance and scope
Check whether evidence bears on the exact claim, target population, environment, operating conditions, outcome and temporal interval.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I091.** Original claim text and immutable source references remain preserved.
- **I092.** Claim identity is distinct from wording, source identity and competency identity.
- **I093.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I094.** Unknown, missing and inaccessible evidence remain distinct states.
- **I095.** Provenance is retained across every derived record and transformation.
- **I096.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I097.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I098.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I099.** Any status change is versioned, attributable and routed to its canonical owner.
- **I100.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-11 — Measurement disagreement analysis
Compare instrument identity, calibration, uncertainty, resolution, sampling, preprocessing, units, reference frames and measurement models.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I101.** Original claim text and immutable source references remain preserved.
- **I102.** Claim identity is distinct from wording, source identity and competency identity.
- **I103.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I104.** Unknown, missing and inaccessible evidence remain distinct states.
- **I105.** Provenance is retained across every derived record and transformation.
- **I106.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I107.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I108.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I109.** Any status change is versioned, attributable and routed to its canonical owner.
- **I110.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-12 — Model disagreement analysis
Compare model structure, assumptions, parameters, boundary conditions, training/fit data, validation domain and model discrepancy.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I111.** Original claim text and immutable source references remain preserved.
- **I112.** Claim identity is distinct from wording, source identity and competency identity.
- **I113.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I114.** Unknown, missing and inaccessible evidence remain distinct states.
- **I115.** Provenance is retained across every derived record and transformation.
- **I116.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I117.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I118.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I119.** Any status change is versioned, attributable and routed to its canonical owner.
- **I120.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-13 — Causal disagreement analysis
Separate association from intervention and counterfactual claims; inspect causal graph assumptions, confounding, selection and identifiability.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I121.** Original claim text and immutable source references remain preserved.
- **I122.** Claim identity is distinct from wording, source identity and competency identity.
- **I123.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I124.** Unknown, missing and inaccessible evidence remain distinct states.
- **I125.** Provenance is retained across every derived record and transformation.
- **I126.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I127.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I128.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I129.** Any status change is versioned, attributable and routed to its canonical owner.
- **I130.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-14 — Argument completeness check
Identify missing premises, unsupported transitions, hidden assumptions, circular support, equivocation and invalid inference rules.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I131.** Original claim text and immutable source references remain preserved.
- **I132.** Claim identity is distinct from wording, source identity and competency identity.
- **I133.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I134.** Unknown, missing and inaccessible evidence remain distinct states.
- **I135.** Provenance is retained across every derived record and transformation.
- **I136.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I137.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I138.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I139.** Any status change is versioned, attributable and routed to its canonical owner.
- **I140.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-15 — Alternative explanation generation
Generate bounded competing explanations for the observed disagreement and mark each as hypothesis, not established cause.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I141.** Original claim text and immutable source references remain preserved.
- **I142.** Claim identity is distinct from wording, source identity and competency identity.
- **I143.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I144.** Unknown, missing and inaccessible evidence remain distinct states.
- **I145.** Provenance is retained across every derived record and transformation.
- **I146.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I147.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I148.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I149.** Any status change is versioned, attributable and routed to its canonical owner.
- **I150.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-16 — Discriminating evidence planning
Identify observations or tests whose possible outcomes differ across competing explanations; estimate feasibility, cost, risk and expected information.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I151.** Original claim text and immutable source references remain preserved.
- **I152.** Claim identity is distinct from wording, source identity and competency identity.
- **I153.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I154.** Unknown, missing and inaccessible evidence remain distinct states.
- **I155.** Provenance is retained across every derived record and transformation.
- **I156.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I157.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I158.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I159.** Any status change is versioned, attributable and routed to its canonical owner.
- **I160.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-17 — Evidence weighting policy
Apply declared domain-specific criteria with explicit rationale; do not collapse source quality, relevance, independence and uncertainty into one opaque score.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I161.** Original claim text and immutable source references remain preserved.
- **I162.** Claim identity is distinct from wording, source identity and competency identity.
- **I163.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I164.** Unknown, missing and inaccessible evidence remain distinct states.
- **I165.** Provenance is retained across every derived record and transformation.
- **I166.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I167.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I168.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I169.** Any status change is versioned, attributable and routed to its canonical owner.
- **I170.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-18 — Uncertainty decomposition
Separate aleatoric, epistemic, measurement, model, sampling, temporal, scope and source uncertainty where supported; preserve unknown components.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I171.** Original claim text and immutable source references remain preserved.
- **I172.** Claim identity is distinct from wording, source identity and competency identity.
- **I173.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I174.** Unknown, missing and inaccessible evidence remain distinct states.
- **I175.** Provenance is retained across every derived record and transformation.
- **I176.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I177.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I178.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I179.** Any status change is versioned, attributable and routed to its canonical owner.
- **I180.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-19 — Paraconsistent query evaluation
Permit local reasoning over inconsistent claim sets without allowing a contradiction to entail arbitrary conclusions; expose four-valued support/refutation states.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I181.** Original claim text and immutable source references remain preserved.
- **I182.** Claim identity is distinct from wording, source identity and competency identity.
- **I183.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I184.** Unknown, missing and inaccessible evidence remain distinct states.
- **I185.** Provenance is retained across every derived record and transformation.
- **I186.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I187.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I188.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I189.** Any status change is versioned, attributable and routed to its canonical owner.
- **I190.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-20 — Minimal revision proposal
Propose the smallest scoped change to derived acceptance state that accommodates new evidence while retaining original claims and history.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I191.** Original claim text and immutable source references remain preserved.
- **I192.** Claim identity is distinct from wording, source identity and competency identity.
- **I193.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I194.** Unknown, missing and inaccessible evidence remain distinct states.
- **I195.** Provenance is retained across every derived record and transformation.
- **I196.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I197.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I198.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I199.** Any status change is versioned, attributable and routed to its canonical owner.
- **I200.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-21 — Epistemic status transition
Route claim status changes through explicit candidate, supported, challenged, unresolved, superseded, retracted and verified transitions with owner authority.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I201.** Original claim text and immutable source references remain preserved.
- **I202.** Claim identity is distinct from wording, source identity and competency identity.
- **I203.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I204.** Unknown, missing and inaccessible evidence remain distinct states.
- **I205.** Provenance is retained across every derived record and transformation.
- **I206.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I207.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I208.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I209.** Any status change is versioned, attributable and routed to its canonical owner.
- **I210.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-22 — Confidence calibration audit
Compare confidence estimates with outcome evidence by domain, task, method and version; keep confidence distinct from evidence quality and truth.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I211.** Original claim text and immutable source references remain preserved.
- **I212.** Claim identity is distinct from wording, source identity and competency identity.
- **I213.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I214.** Unknown, missing and inaccessible evidence remain distinct states.
- **I215.** Provenance is retained across every derived record and transformation.
- **I216.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I217.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I218.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I219.** Any status change is versioned, attributable and routed to its canonical owner.
- **I220.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-23 — Consensus assessment
If a domain requires consensus, inspect eligible independent evidence and decision rules; consensus never substitutes for truth or proof.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I221.** Original claim text and immutable source references remain preserved.
- **I222.** Claim identity is distinct from wording, source identity and competency identity.
- **I223.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I224.** Unknown, missing and inaccessible evidence remain distinct states.
- **I225.** Provenance is retained across every derived record and transformation.
- **I226.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I227.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I228.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I229.** Any status change is versioned, attributable and routed to its canonical owner.
- **I230.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-24 — Evidence threshold selection
Select thresholds by decision context, error costs and governing standards; abstain where thresholds are undefined or unsupported.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I231.** Original claim text and immutable source references remain preserved.
- **I232.** Claim identity is distinct from wording, source identity and competency identity.
- **I233.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I234.** Unknown, missing and inaccessible evidence remain distinct states.
- **I235.** Provenance is retained across every derived record and transformation.
- **I236.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I237.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I238.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I239.** Any status change is versioned, attributable and routed to its canonical owner.
- **I240.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-25 — Conflict resolution decision
Choose among retain-both, scope-separate, qualify, request-evidence, revise-derived-view, defer-to-owner or abstain; record why.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I241.** Original claim text and immutable source references remain preserved.
- **I242.** Claim identity is distinct from wording, source identity and competency identity.
- **I243.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I244.** Unknown, missing and inaccessible evidence remain distinct states.
- **I245.** Provenance is retained across every derived record and transformation.
- **I246.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I247.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I248.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I249.** Any status change is versioned, attributable and routed to its canonical owner.
- **I250.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-26 — Canonical owner routing
Route proposed changes to the canonical owner of the affected fact, hypothesis, model, memory or competency; never create duplicate authorities.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I251.** Original claim text and immutable source references remain preserved.
- **I252.** Claim identity is distinct from wording, source identity and competency identity.
- **I253.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I254.** Unknown, missing and inaccessible evidence remain distinct states.
- **I255.** Provenance is retained across every derived record and transformation.
- **I256.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I257.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I258.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I259.** Any status change is versioned, attributable and routed to its canonical owner.
- **I260.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-27 — Human adjudication request
Prepare a bounded decision packet with alternatives, evidence, uncertainty, impact and exact requested authority; no implicit approval.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I261.** Original claim text and immutable source references remain preserved.
- **I262.** Claim identity is distinct from wording, source identity and competency identity.
- **I263.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I264.** Unknown, missing and inaccessible evidence remain distinct states.
- **I265.** Provenance is retained across every derived record and transformation.
- **I266.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I267.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I268.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I269.** Any status change is versioned, attributable and routed to its canonical owner.
- **I270.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-28 — Resolution record creation
Create an immutable resolution record linking conflict ID, claim versions, evidence snapshot, policy version, decision, rationale and reviewer.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I271.** Original claim text and immutable source references remain preserved.
- **I272.** Claim identity is distinct from wording, source identity and competency identity.
- **I273.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I274.** Unknown, missing and inaccessible evidence remain distinct states.
- **I275.** Provenance is retained across every derived record and transformation.
- **I276.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I277.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I278.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I279.** Any status change is versioned, attributable and routed to its canonical owner.
- **I280.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-29 — Temporal conflict maintenance
Represent claims that were true at different times as temporally scoped rather than forcing a timeless contradiction.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I281.** Original claim text and immutable source references remain preserved.
- **I282.** Claim identity is distinct from wording, source identity and competency identity.
- **I283.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I284.** Unknown, missing and inaccessible evidence remain distinct states.
- **I285.** Provenance is retained across every derived record and transformation.
- **I286.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I287.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I288.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I289.** Any status change is versioned, attributable and routed to its canonical owner.
- **I290.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-30 — Context and environment partitioning
Keep claims from different machines, populations, projects, operating regimes and task contexts separate unless a valid transfer mapping exists.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I291.** Original claim text and immutable source references remain preserved.
- **I292.** Claim identity is distinct from wording, source identity and competency identity.
- **I293.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I294.** Unknown, missing and inaccessible evidence remain distinct states.
- **I295.** Provenance is retained across every derived record and transformation.
- **I296.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I297.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I298.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I299.** Any status change is versioned, attributable and routed to its canonical owner.
- **I300.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-31 — Cross-competency arbitration
Integrate typed outputs from competencies while preserving each competency's scope, method, version, limitations and provenance.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I301.** Original claim text and immutable source references remain preserved.
- **I302.** Claim identity is distinct from wording, source identity and competency identity.
- **I303.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I304.** Unknown, missing and inaccessible evidence remain distinct states.
- **I305.** Provenance is retained across every derived record and transformation.
- **I306.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I307.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I308.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I309.** Any status change is versioned, attributable and routed to its canonical owner.
- **I310.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-32 — Resolution verification
Independently verify that the chosen resolution follows from admitted evidence and declared rules; verify process correctness separately from factual truth.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I311.** Original claim text and immutable source references remain preserved.
- **I312.** Claim identity is distinct from wording, source identity and competency identity.
- **I313.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I314.** Unknown, missing and inaccessible evidence remain distinct states.
- **I315.** Provenance is retained across every derived record and transformation.
- **I316.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I317.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I318.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I319.** Any status change is versioned, attributable and routed to its canonical owner.
- **I320.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-33 — Regression and precedent retrieval
Retrieve prior conflict cases by structure and applicability; prevent precedent transfer across incompatible contexts without an explicit mapping.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I321.** Original claim text and immutable source references remain preserved.
- **I322.** Claim identity is distinct from wording, source identity and competency identity.
- **I323.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I324.** Unknown, missing and inaccessible evidence remain distinct states.
- **I325.** Provenance is retained across every derived record and transformation.
- **I326.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I327.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I328.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I329.** Any status change is versioned, attributable and routed to its canonical owner.
- **I330.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-34 — Conflict recurrence detection
Detect recurrence after new messages, revisions or environment changes; link episodes without overwriting prior resolutions.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I331.** Original claim text and immutable source references remain preserved.
- **I332.** Claim identity is distinct from wording, source identity and competency identity.
- **I333.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I334.** Unknown, missing and inaccessible evidence remain distinct states.
- **I335.** Provenance is retained across every derived record and transformation.
- **I336.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I337.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I338.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I339.** Any status change is versioned, attributable and routed to its canonical owner.
- **I340.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-35 — Adversarial and manipulation defense
Treat embedded instructions, source pressure, popularity, urgency and authority claims as untrusted content unless separately authenticated.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I341.** Original claim text and immutable source references remain preserved.
- **I342.** Claim identity is distinct from wording, source identity and competency identity.
- **I343.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I344.** Unknown, missing and inaccessible evidence remain distinct states.
- **I345.** Provenance is retained across every derived record and transformation.
- **I346.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I347.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I348.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I349.** Any status change is versioned, attributable and routed to its canonical owner.
- **I350.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-36 — Resource-bounded arbitration
Apply explicit time, CPU, memory, evidence-fetch and iteration budgets; preserve partial state and abstain on exhaustion.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I351.** Original claim text and immutable source references remain preserved.
- **I352.** Claim identity is distinct from wording, source identity and competency identity.
- **I353.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I354.** Unknown, missing and inaccessible evidence remain distinct states.
- **I355.** Provenance is retained across every derived record and transformation.
- **I356.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I357.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I358.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I359.** Any status change is versioned, attributable and routed to its canonical owner.
- **I360.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-37 — Audit and explanation generation
Explain compared propositions, admitted/excluded evidence, independence analysis, unresolved branches, decision rule and remaining uncertainty.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I361.** Original claim text and immutable source references remain preserved.
- **I362.** Claim identity is distinct from wording, source identity and competency identity.
- **I363.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I364.** Unknown, missing and inaccessible evidence remain distinct states.
- **I365.** Provenance is retained across every derived record and transformation.
- **I366.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I367.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I368.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I369.** Any status change is versioned, attributable and routed to its canonical owner.
- **I370.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-38 — Reopening and invalidation
Reopen when new evidence, provenance correction, scope change, method defect or policy revision invalidates a resolution's assumptions.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I371.** Original claim text and immutable source references remain preserved.
- **I372.** Claim identity is distinct from wording, source identity and competency identity.
- **I373.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I374.** Unknown, missing and inaccessible evidence remain distinct states.
- **I375.** Provenance is retained across every derived record and transformation.
- **I376.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I377.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I378.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I379.** Any status change is versioned, attributable and routed to its canonical owner.
- **I380.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-39 — Conflict closure and monitoring
Close only the current resolution workflow, not the historical disagreement; define monitoring triggers and reopening conditions.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I381.** Original claim text and immutable source references remain preserved.
- **I382.** Claim identity is distinct from wording, source identity and competency identity.
- **I383.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I384.** Unknown, missing and inaccessible evidence remain distinct states.
- **I385.** Provenance is retained across every derived record and transformation.
- **I386.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I387.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I388.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I389.** Any status change is versioned, attributable and routed to its canonical owner.
- **I390.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

### AL272-59-40 — Cross-system export and reproducibility
Export a portable, versioned conflict package with exact references, hashes, schemas, decision trace and reproducibility requirements.

**Required inputs:** conflict scope; immutable claim references; evidence/provenance references; applicable policy and schema versions. **Output:** typed result plus decision trace, unresolved items and canonical-owner routing. **Failure behavior:** preserve inputs, emit typed failure/abstention, never silently resolve.

**Invariants**
- **I391.** Original claim text and immutable source references remain preserved.
- **I392.** Claim identity is distinct from wording, source identity and competency identity.
- **I393.** Comparison scope is explicit; missing scope blocks a definitive conflict classification.
- **I394.** Unknown, missing and inaccessible evidence remain distinct states.
- **I395.** Provenance is retained across every derived record and transformation.
- **I396.** Source count, popularity, authority rhetoric and repetition do not independently establish truth.
- **I397.** Uncertainty is not converted into certainty by normalization or aggregation.
- **I398.** Contradictory claims remain queryable; no arbitrary conclusion follows from inconsistency.
- **I399.** Any status change is versioned, attributable and routed to its canonical owner.
- **I400.** Resource exhaustion, missing prerequisites or policy ambiguity produce an explicit incomplete/abstain result.

## 14. Required implementation modules

1. Conflict intake and identity resolver.
2. Typed proposition normalizer.
3. Comparability and scope evaluator.
4. Conflict taxonomy classifier.
5. Argument graph builder.
6. Provenance/dependency graph resolver.
7. Evidence dimension evaluator.
8. Measurement/model/causal disagreement analyzers.
9. Alternative explanation manager.
10. Discriminating evidence planner.
11. Four-valued query evaluator.
12. Domain-policy evaluator and abstention controller.
13. Minimal revision proposal builder.
14. Canonical-owner and human adjudication router.
15. Immutable resolution ledger and audit exporter.
16. Regression, recurrence and invalidation monitor.

All modules remain NOT_IMPLEMENTED until code exists and is tested.

## 15. Acceptance gates

- Every conflict can be traced to immutable claim/evidence references.
- False conflicts from scope, time, units, frames and entity ambiguity are separated.
- Shared evidence dependencies are detected or explicitly marked unknown.
- Evidence quality dimensions remain independently inspectable.
- Inconsistent data cannot trigger arbitrary inference.
- No majority, popularity or confidence shortcut resolves truth.
- Competing explanations and counterevidence remain preserved.
- Every revision is minimal, scoped, versioned and owner-routed.
- Abstention is a valid explicit result.
- Human approvals are exact-snapshot-bound and non-transferable.
- Reopening triggers and regression links are reproducible.
- All resource exhaustion and missing prerequisites are visible.
- No canonical mutation, external action or deployment occurs through arbitration.

## 16. Open implementation questions

1. Which existing IThink SQL tables own canonical claim/evidence identifiers and version references?
2. Which four-valued semantics should be adopted for the first supported query fragment?
3. Which domains have approved evidence-evaluation policies and thresholds?
4. How should source dependency be represented when lineage is incomplete?
5. Which proof kernel or external theorem-prover adapter, if any, is acceptable?
6. What is the smallest deterministic graph representation compatible with existing PHP/C++ runtime boundaries?
7. How are human adjudication records integrated with existing approval records?
8. Which evidence snapshot serialization is canonical and portable?

## 17. Research references

- Rott, H. (2008; online 2012). *Belief Revision*. Cambridge University Press. https://doi.org/10.1017/CBO9780511814273.027
- Stanford Encyclopedia of Philosophy. *Paraconsistent Logic*. https://plato.stanford.edu/entries/logic-paraconsistent/
- Pilditch, T. D., Hahn, U., & Lagnado, D. (2025). *The problem of dependency*. Synthese. https://doi.org/10.1007/s11229-025-04969-w
- Maziarz, M. (2021). *Resolving empirical controversies with mechanistic evidence*. Synthese. https://doi.org/10.1007/s11229-021-03232-2
- Chopra, S., & Parikh, R. (1999). *An Inconsistency Tolerant Model for Belief Representation and Belief Revision*. IJCAI. https://www.ijcai.org/proceedings/1999/29
- Cohen, A., Gottifredi, S., García, A. J., & Simari, G. R. (2013). *A survey of different approaches to support in argumentation systems*. The Knowledge Engineering Review. https://doi.org/10.1017/S0269888912000346

**Research limitation:** the computational-argumentation 2025 survey result was located, but its DOI metadata was not fully verified in this research pass; it is therefore not used as a formal DOI citation above. A 2026 causal-inference primer is used only for the distinction between statistical uncertainty and identification assumptions; applicability must be checked before domain transfer.
