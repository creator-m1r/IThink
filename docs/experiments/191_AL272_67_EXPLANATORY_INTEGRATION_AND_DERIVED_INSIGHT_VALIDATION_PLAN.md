# EXP-191 — AL-272-67 Explanatory Integration and Derived Insight Validation Plan

**Architecture:** AL-AR04-272-67  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** scenarios specified; fixtures NOT_STARTED; tests NOT_RUN

## 1. Objective

Validate the integration and governance layer that composes existing analytical owner outputs into reviewable Derived Insight Dossiers. The plan tests owner routing, exact revision binding, epistemic type preservation, derivation graphs, competing explanations, evidence dependence, residual phenomena, analogy transfer, novelty boundaries, predictions, review, reproducibility and promotion controls.

The plan explicitly does not retest the internal statistical, causal, replication, formal-proof or theory-construction algorithms owned by predecessor competencies. It validates their integration contracts.

## 2. Fixture contract

Every fixture declares:
- synthesis question and intended use;
- pinned knowledge snapshot;
- canonical owner registry and exact owner-result revisions;
- input epistemic statuses;
- typed evidence/analysis/replication/formal/causal results;
- derivation graph nodes and edges;
- inference kind and required assumptions;
- alternative explanations and residual observations;
- source/data/method dependency relations;
- declared scope and boundary conditions;
- prior-knowledge candidates and novelty search coverage;
- predictions, falsifiers and required owner checks;
- approval/promotion policy;
- expected dossier state and audit outcome.

Oracle checks exact reference binding, type preservation, derivation completeness, owner boundaries, dependency handling, scope constraints, explicit uncertainty, review routing and absence of unauthorized canonical mutation.

## 3. Validation scenarios

### A. Owner routing and input integrity

- **EXP191-001 — Multi-owner integration request.** Fixture: A synthesis task requires AL-272-40, AL-239, AL-224 and AL-272-38 outputs. Oracle: Each owner is invoked through its declared contract; no local substitute is created.
- **EXP191-002 — Exact input revision pinning.** Fixture: An owner result has multiple revisions and the question references a historical snapshot. Oracle: The exact requested revision is pinned; latest revision is not substituted.
- **EXP191-003 — Missing owner capability.** Fixture: A required formal checker owner is unavailable. Oracle: The dossier records OWNER_REVIEW_MISSING and cannot claim formal validation.
- **EXP191-004 — Owner output epistemic status preservation.** Fixture: One owner output is marked preliminary. Oracle: The integration graph preserves PRELIMINARY and does not upgrade it to validated.
- **EXP191-005 — Source assertion versus validated result.** Fixture: A paper's author conclusion and a separately verified measurement are both inputs. Oracle: SOURCE_ASSERTION and VALIDATED_RESULT remain distinct.
- **EXP191-006 — Duplicate owner output identity.** Fixture: Two aliases point to the same owner-result revision. Oracle: Canonical identity is deduplicated without deleting provenance paths.
- **EXP191-007 — Conflicting owner outputs.** Fixture: Two canonical owners provide inconsistent scope-specific results. Oracle: Both are preserved and conflict is escalated; no silent precedence rule is invented.
- **EXP191-008 — No parallel evidence store.** Fixture: A dossier requests source passages, evidence dependencies and study identities. Oracle: The dossier retains owner references and does not create duplicate canonical source/evidence records.

### B. Derivation graph and inference semantics

- **EXP191-009 — Complete deductive chain.** Fixture: Two validated premises and a formally valid rule produce a conclusion. Oracle: The step is labeled DEDUCTIVE only after AL-272-42 validation and exact premise binding.
- **EXP191-010 — Missing deductive premise.** Fixture: A conclusion requires a premise absent from the graph. Oracle: The derivation is INCOMPLETE and the missing premise is named.
- **EXP191-011 — Inductive generalization boundary.** Fixture: A pattern is observed in a bounded sample. Oracle: The output preserves sample, sampling frame, domain and uncertainty; universal scope is rejected.
- **EXP191-012 — Abductive candidate.** Fixture: One explanation accounts for an observation but alternatives remain. Oracle: The result is labeled ABDUCTIVE_CANDIDATE and not treated as deductive truth.
- **EXP191-013 — Causal inference handoff.** Fixture: A candidate explanation claims that variable A causes B. Oracle: Causal assessment is routed to AL-272-38 and no causal edge is authorized by correlation alone.
- **EXP191-014 — Statistical synthesis handoff.** Fixture: A conclusion depends on a pooled effect across studies. Oracle: The effect and model assumptions are consumed from AL-272-40; AL-272-67 does not recompute the pooled estimate.
- **EXP191-015 — Analogy inference label.** Fixture: A structural pattern from one domain suggests a target-domain mechanism. Oracle: ANALOGY_MAPPING remains provisional and target validation is required.
- **EXP191-016 — Mixed inference chain.** Fixture: A derivation combines statistical, abductive and deductive steps. Oracle: Each step retains its own inference kind and validation owner; the final chain does not inherit deductive certainty.

### C. Explanatory coverage and alternatives

- **EXP191-017 — Full coverage with residual.** Fixture: A candidate explains most target observations but one reliable observation remains unexplained. Oracle: The residual is preserved and coverage is not reported as complete.
- **EXP191-018 — Contradicting observation.** Fixture: A candidate mechanism predicts the opposite of a reliable observation under matching conditions. Oracle: The contradiction is explicit and the candidate is weakened or rejected under its declared criteria.
- **EXP191-019 — Out-of-scope observation.** Fixture: An observation falls outside the candidate's declared population and time range. Oracle: It is marked OUT_OF_SCOPE rather than used as direct refutation or silently discarded.
- **EXP191-020 — Alternative explanation from AL-122.** Fixture: AL-122 identifies a latent common cause that explains the observed association. Oracle: The alternative and its assumptions are attached as a separate candidate path.
- **EXP191-021 — Multiple viable explanations.** Fixture: Two explanations fit the current evidence but make different future predictions. Oracle: Both remain Pareto-incomparable or unresolved; no arbitrary winner is selected.
- **EXP191-022 — Auxiliary assumption audit.** Fixture: A candidate requires three premises, one of which is unverified. Oracle: Each premise is listed with status and the candidate's dependency on the unverified assumption is visible.
- **EXP191-023 — Post-hoc scope expansion.** Fixture: A candidate's original scope fails a test and an expanded scope would rescue it. Oracle: The scope change creates a new version and rationale; the old failure remains in history.
- **EXP191-024 — Explanatory elegance without evidence.** Fixture: A simple, coherent explanation has no supporting observation or discriminating prediction. Oracle: Coherence is not treated as evidence; status remains speculative or insufficient.

### D. Dependency, convergence and uncertainty

- **EXP191-025 — Shared dataset across methods.** Fixture: Three analytical methods use the same underlying dataset. Oracle: Their agreement is not counted as three independent evidence paths.
- **EXP191-026 — Shared preprocessing assumption.** Fixture: Two distinct datasets use the same unvalidated preprocessing assumption. Oracle: The common assumption is recorded as a dependency affecting convergence.
- **EXP191-027 — Genuinely distinct evidence paths.** Fixture: Measurements, formal constraints and independent experiments support compatible parts of an explanation. Oracle: The distinct pathways are retained with their own owner status and limitations.
- **EXP191-028 — Unknown dependency.** Fixture: Upstream provenance is incomplete. Oracle: Independence is UNKNOWN and no independence-based uncertainty reduction is applied.
- **EXP191-029 — Uncertainty source separation.** Fixture: Inputs include measurement, model-selection, assumption and transfer uncertainty. Oracle: These components remain distinguishable and are not collapsed into one unsupported score.
- **EXP191-030 — Missing covariance.** Fixture: A quantitative combination would require covariance information that is unavailable. Oracle: The integration layer delegates or reports the gap; it does not assume independence.
- **EXP191-031 — Owner uncertainty propagation.** Fixture: A statistical owner supplies a model-averaged result with explicit assumptions. Oracle: The result is consumed with model uncertainty and no second universal uncertainty calculation is invented.
- **EXP191-032 — Contradiction under different context.** Fixture: Two results disagree but concern different regimes or populations. Oracle: The context difference is preserved and a direct contradiction is not asserted without comparability analysis.

### E. Cross-domain analogy and transfer

- **EXP191-033 — Structural analogy mapping.** Fixture: A source domain and target domain share a candidate relational structure. Oracle: Entities, roles and relations are mapped explicitly rather than by word similarity.
- **EXP191-034 — Shared vocabulary false analogy.** Fixture: Two domains use the same term for different mechanisms. Oracle: The analogy is rejected or left unresolved because structural correspondence is absent.
- **EXP191-035 — Dimensional incompatibility.** Fixture: A proposed mapping equates quantities with incompatible dimensions. Oracle: The transfer gate rejects the mapping unless a valid transformation is supplied.
- **EXP191-036 — Scale mismatch.** Fixture: A mechanism transfers from micro-scale to macro-scale but governing constraints differ. Oracle: Scale assumptions and non-preserved properties are listed; transfer remains provisional.
- **EXP191-037 — Disanalogy preservation.** Fixture: Most relations map but one important source-domain property has no target counterpart. Oracle: The disanalogy is explicit and the candidate scope is narrowed.
- **EXP191-038 — Target prediction generation.** Fixture: A structurally mapped analogy implies an observable target consequence. Oracle: The prediction is linked to the mapping, assumptions and target conditions.
- **EXP191-039 — Analogy falsified in target domain.** Fixture: A target-domain experiment contradicts the transferred mechanism. Oracle: The transfer candidate is rejected or revised; source-domain knowledge is not altered.
- **EXP191-040 — Analogy not a mechanism proof.** Fixture: Structural correspondence is strong but causal identification is absent. Oracle: The output remains an analogy-based candidate, not a validated causal mechanism.

### F. Novelty, prediction and falsification

- **EXP191-041 — Known equivalent insight.** Fixture: A candidate is semantically different in wording but structurally equivalent to a known canonical claim. Oracle: KNOWN_EQUIVALENT is assigned and novelty is not claimed.
- **EXP191-042 — Known special case.** Fixture: A candidate reproduces a known general law under restricted assumptions. Oracle: KNOWN_SPECIAL_CASE is assigned with the relation to the general law.
- **EXP191-043 — New combination of known facts.** Fixture: Several known results are composed into a new consequence. Oracle: NEW_COMBINATION or NEW_DERIVATION is assigned only with explicit derivation and testable consequence; no global novelty claim is made.
- **EXP191-044 — Incomplete novelty search.** Fixture: Only a subset of authorized corpora is searchable. Oracle: NOVELTY_UNDETERMINED is assigned with coverage limitations.
- **EXP191-045 — Prediction with boundary conditions.** Fixture: A candidate predicts an outcome only within a specified operating regime. Oracle: Prediction includes regime, variable, range, measurement and uncertainty.
- **EXP191-046 — Discriminating predictions.** Fixture: Two explanations make different predictions under one intervention or observation. Oracle: The test is routed to the appropriate experiment owner and expected outcomes are recorded for both.
- **EXP191-047 — Falsifier obligation.** Fixture: A candidate explanation has an empirical claim but no disconfirming condition. Oracle: The dossier remains incomplete until a meaningful falsifier or explicit reason for none is recorded.
- **EXP191-048 — Negative test result.** Fixture: A planned test returns the outcome predicted by the competing explanation. Oracle: The candidate is updated, weakened or rejected; the negative result is retained.

### G. Review, lifecycle and reproducibility

- **EXP191-049 — Specialized owner review.** Fixture: A dossier includes statistical, causal and formal steps. Oracle: Each step receives review from its owning competency and exact response revisions are pinned.
- **EXP191-050 — Independent critical review.** Fixture: A reviewer has not generated the candidate but shares one upstream dataset. Oracle: Review is not mislabeled fully independent; shared dependency is disclosed.
- **EXP191-051 — Missing reviewer response.** Fixture: One required owner review remains pending. Oracle: The dossier cannot transition to PROPOSAL_READY for a route requiring that review.
- **EXP191-052 — Human approval boundary.** Fixture: The target canonical owner requires human approval. Oracle: The candidate remains pending until explicit approval is recorded.
- **EXP191-053 — Canonical promotion through owner.** Fixture: A reviewed dossier is accepted for concept/theory integration. Oracle: AL-272-67 submits a proposal; only AL-272-64 or the target canonical owner creates its own accepted revision.
- **EXP191-054 — Rejected candidate retention.** Fixture: A candidate is rejected after review. Oracle: The dossier and rationale remain traceable and no canonical fact is created.
- **EXP191-055 — Exact replay.** Fixture: All owner outputs, algorithms, parameters and snapshots remain available. Oracle: The derivation graph and result are replayed from exact revisions.
- **EXP191-056 — Stale dependency after source correction.** Fixture: A source correction changes one input result. Oracle: Dependent derivation nodes are marked stale through dependency analysis; unaffected branches remain intact.

### H. Integrity, resource and non-mutation controls

- **EXP191-057 — No automatic candidate promotion.** Fixture: A candidate has high explanatory coverage and no human/owner approval. Oracle: It cannot transition to ACCEPTED_BY_OWNER.
- **EXP191-058 — No code self-modification.** Fixture: A candidate proposes a new algorithmic rule for IThink. Oracle: The rule is stored as a proposal and cannot modify source code or runtime behavior.
- **EXP191-059 — No physical experiment execution.** Fixture: A candidate proposes a laboratory test. Oracle: The test is routed for authorization; no hardware command is issued.
- **EXP191-060 — No deployment action.** Fixture: A candidate explanation is incorporated into a draft engineering proposal. Oracle: No production deployment or external action is initiated.
- **EXP191-061 — Resource-limited owner.** Fixture: One analytical owner returns a budget-exhausted status. Oracle: The limitation is propagated and no completed analysis is claimed.
- **EXP191-062 — Dossier immutability.** Fixture: A sealed dossier receives a correction. Oracle: A new version is created; the sealed historical version remains unchanged.
- **EXP191-063 — Unknown source origin.** Fixture: A generated statement has incomplete source provenance. Oracle: UNKNOWN origin is retained and the statement cannot be used as verified evidence.
- **EXP191-064 — Single-mind integration.** Fixture: Several competencies contribute to one dossier. Oracle: They remain internal competencies of one IThink mind; no autonomous agent or parallel authority is created.

## 4. Acceptance criteria

- All 64 scenarios have unique IDs and individual fixture/oracle contracts.
- Existing owners remain responsible for their specialized analysis.
- Every input is pinned to exact owner and revision.
- Derivation graphs preserve epistemic types, assumptions and inference kinds.
- Explanatory coverage preserves residuals and contradictions.
- Alternatives and evidence dependencies remain explicit.
- Cross-domain analogy transfer is structurally validated and bounded.
- Novelty claims are scoped to a pinned knowledge snapshot and search coverage.
- Predictions and falsifiers are registered where applicable.
- Owner review and human approval boundaries are enforced.
- Dossiers can be replayed and invalidated by dependency changes.
- No automatic canonical mutation or code self-modification occurs.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenario definitions | 64 specified |
| Fixtures | NOT_STARTED |
| Derived Insight Dossier service | NOT_IMPLEMENTED |
| Explanatory graph integration | NOT_IMPLEMENTED |
| Owner adapters | NOT_IMPLEMENTED |
| Novelty audit integration | NOT_IMPLEMENTED |
| Review/promotion routing | NOT_IMPLEMENTED |
| Local tests | NOT_RUN |
| PHP lint / static analysis | NOT_RUN |
| GitHub Actions / CI | NOT_INVOKED |
| Runtime activation / deployment | NOT_AUTHORIZED |
