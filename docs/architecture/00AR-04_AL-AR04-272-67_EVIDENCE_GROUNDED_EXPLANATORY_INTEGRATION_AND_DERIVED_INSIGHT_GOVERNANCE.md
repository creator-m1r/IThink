# AL-AR04-272-67 — Evidence-Grounded Explanatory Integration and Derived Insight Governance

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Related architecture:** AL-122, AL-130, AL-131, AL-224, AL-239, AL-272-38, AL-272-40, AL-272-42, AL-272-50, AL-272-63, AL-272-64, AL-272-65, AL-272-66  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Purpose

Define the governance and orchestration contract for constructing new, evidence-grounded explanatory insights from outputs already produced by IThink's scientific analysis competencies.

This is deliberately not another evidence synthesis, meta-analysis, causal inference, analytical orchestration, scientific discovery or theory-construction engine.

Existing owners already perform those specialized tasks:
- AL-272-40 synthesizes bodies of studies, assesses comparability, bias, heterogeneity, certainty and evidence gaps.
- AL-239 assesses reproducibility, independent replication, research comparability and claim validation.
- AL-224 performs multilevel analytical decomposition, method triangulation, sensitivity analysis, discrepancy diagnosis and synthesis.
- AL-122 handles alternative explanations, latent common causes, artifacts and selection effects.
- AL-272-38 handles causal reasoning and mechanism analysis.
- AL-272-42 handles formal inference and proof checking.
- AL-272-63 selects research questions, hypotheses, evidence acquisition and discovery episodes.
- AL-272-64 forms concepts, definitions and theories.
- AL-272-65 binds exact scientific objects and their revisions to provenance-aware memory.
- AL-272-66 plans scientific retrieval and evidence-aware recall.

AL-272-67 owns the missing cross-competency contract: how outputs from those owners are assembled into a **Derived Insight Dossier**, how the inference chain is made explicit, how competing explanations are preserved, how the scope of a new insight is constrained, and how the candidate is routed for independent review rather than silently promoted.

The objective is not to make IThink assert more. It is to make every new synthesis explain exactly:
1. which previously established or provisional results it consumes;
2. which transformations and inferential steps it performs;
3. which assumptions connect those steps;
4. what is genuinely new compared with existing knowledge;
5. which alternative explanations remain viable;
6. where the conclusion is expected to hold;
7. what evidence would weaken or falsify it;
8. which specialized owner must verify each part;
9. why the result is or is not ready for a governed knowledge proposal.

## 2. Research basis and engineering interpretation

### 2.1 Scientific confidence as a web of evidence

The National Academies report *Reproducibility and Replicability in Science* (2019), particularly its discussion of confidence in science, emphasizes that robustness is not adequately represented by replication between only two studies. Confidence can arise from a broader web of knowledge reinforced by multiple lines of examination, including research synthesis, methodological triangulation and evidence from phenomena that cannot be directly replicated.

Engineering consequence: IThink must represent convergent evidence paths, not just count replications or papers. The paths must still retain their dependencies: several methods that reuse one dataset are not automatically independent lines of evidence.

### 2.2 Abductive reasoning is explanatory but defeasible

Dellsén (2024), *Abductive Reasoning in Science*, reviews competing accounts of scientific explanatory reasoning and the difficulties in formalizing inference to the best explanation. The literature does not justify treating a simple weighted checklist as a universal proof that one explanation is best.

Engineering consequence: explanatory comparison is a structured, defeasible evaluation over evidence, assumptions, alternatives, scope and explanatory coverage. It generates and prioritizes explanation candidates; it does not convert an abductive preference into deductive certainty.

### 2.3 Scientific discovery uses distinct reasoning strategies

The Stanford Encyclopedia of Philosophy entry on scientific discovery describes historically informed strategies for mechanism discovery, including instantiating and modifying abstract schemas. Such strategies are useful reconstructions of successful research practices, not universal prescriptions or guarantees.

Engineering consequence: IThink may reuse typed explanatory schemas as candidate generators, but every instantiated mechanism must declare which components are observed, inferred, assumed, borrowed by analogy or still unknown.

### 2.4 Bayesian model averaging is a specialized tool

Berkhout et al. (2024), *A tutorial on Bayesian model-averaged meta-analysis in JASP*, describes how model averaging can account for uncertainty across multiple candidate models in a meta-analysis and can quantify evidence for absence of an effect under its assumptions.

Engineering consequence: model uncertainty should not be hidden by choosing one convenient model. However, Bayesian model averaging belongs to the statistical synthesis owner where its assumptions fit; AL-272-67 consumes the resulting model comparison and does not invent a universal Bayesian score for explanations.

### 2.5 Research limitations

- Multiple evidence paths can share hidden dependencies.
- Agreement among methods does not imply independence if methods share assumptions, data, instruments or preprocessing.
- A coherent explanation can be false.
- Explanatory simplicity is not a universal substitute for empirical adequacy.
- A mechanism can explain observations while failing to predict new cases.
- A cross-domain analogy is a proposal until its structural mapping and boundary conditions are validated.
- A new combination of known facts is not automatically a novel scientific discovery.
- No single confidence scalar can replace claim-level evidence, assumptions and uncertainty.
- Scientific knowledge remains revisable as new methods and evidence emerge.

## 3. Scope and non-goals

### 3.1 In scope

- coordination of existing analytical owner outputs;
- versioned synthesis question and target-claim definition;
- construction of an explanatory dependency graph;
- normalization of owner outputs into typed, provenance-bound result references;
- distinction between observation, established result, derived result, assumption, analogy and conjecture;
- construction of candidate explanatory structures from verified components;
- explanatory coverage and residual-phenomenon mapping;
- competing explanation comparison;
- identification of shared evidence and shared assumptions;
- cross-method convergence and disagreement analysis;
- scope and boundary-condition extraction;
- novelty comparison against exact prior knowledge snapshots;
- derivation-step validation and gap detection;
- prediction and falsification obligation registration;
- independent review routing;
- controlled candidate insight dossier and canonical promotion proposal.

### 3.2 Out of scope

- reimplementing meta-analysis, risk-of-bias assessment or certainty grading;
- reimplementing replication or reproducibility verification;
- reimplementing generic multi-level analysis or method triangulation;
- reimplementing causal discovery or causal effect identification;
- reimplementing formal proof engines;
- reimplementing concept/theory construction;
- maintaining a parallel scientific evidence registry or world model;
- treating explanatory elegance, novelty or coherence as proof;
- automatic canonical fact, theory or hypothesis promotion;
- autonomous source-code modification, deployment or physical experimentation.

## 4. Canonical ownership and integration

| Concern | Canonical owner | AL-272-67 role |
|---|---|---|
| Source identity and provenance | AL-050 | Consume exact source references |
| Authority and applicability | AL-071 | Consume scoped authority/applicability assessments |
| Uncertainty | AL-107 | Preserve uncertainty objects and semantics |
| World-model entities and relations | AL-113 | Consume canonical references; submit proposals through owner |
| Alternative explanations and latent common causes | AL-122 | Request and preserve alternative-explanation results |
| Discrepancy and artifact diagnosis | AL-130 | Consume diagnosis and trace references |
| Hypothesis lifecycle | AL-131 | Submit candidate insight/hypothesis review package |
| Causal inference and mechanism | AL-272-38 | Consume causal/mechanism analysis |
| Evidence synthesis/meta-analysis | AL-272-40 | Consume versioned synthesis dossiers |
| Formal inference/proofs | AL-272-42 | Request proof/consistency checks |
| Memory and consolidation | AL-272-50 | Consume memory references; no independent memory store |
| Research question/acquisition lifecycle | AL-272-63 | Link candidate insight to research episode and next evidence action |
| Concept and theory formation | AL-272-64 | Route reviewed concept/theory proposals |
| Exact revision binding | AL-272-65 | Pin every input to exact ObjectRef/revision |
| Evidence-aware retrieval | AL-272-66 | Retrieve prior knowledge and evidence |
| Multilevel analytical orchestration | AL-224 | Consume analytical decomposition, triangulation and sensitivity results |
| Independent replication and claim validation | AL-239 | Consume verification dossier and its limitations |

AL-272-67 is an orchestration and derivation-governance competency within one IThink mind. It is not a new agent, authority hierarchy, memory subsystem or source-of-truth owner.

If a specialized owner is unavailable, the dossier records the missing review and cannot claim that check was completed.

## 5. Derived Insight Dossier

A Derived Insight Dossier (DID) is an immutable, versioned candidate object that assembles exact references to owner-controlled results.

Logical structure:

`DID = (id, Q, K, I, G, X, A, C, S, V, R)`

Where:
- `id`: stable dossier identity;
- `Q`: synthesis question, target claim and intended use;
- `K`: pinned knowledge snapshot and exact input ObjectRefs;
- `I`: input owner-result references and their epistemic statuses;
- `G`: typed explanatory/derivation graph;
- `X`: explicit transformations and inferential steps;
- `A`: assumptions, analogies and auxiliary premises;
- `C`: competing explanations and counterevidence;
- `S`: scope, boundary conditions, residuals and predictions;
- `V`: validation, review, uncertainty and provenance;
- `R`: result disposition, limitations and routing decisions.

The DID is not itself a canonical fact or theory. It is a reviewable, reproducible candidate explanation/insight package.

## 6. Epistemic type system for explanatory integration

Every node and edge in the derivation graph has an epistemic type.

Required node classes:
- `OBSERVATION`: directly measured or recorded observation;
- `SOURCE_ASSERTION`: assertion made by a source, not automatically verified;
- `VALIDATED_RESULT`: result whose verification state is explicitly supplied by its owner;
- `SYNTHESIS_RESULT`: output of AL-272-40 or another synthesis owner;
- `REPLICATION_RESULT`: output of AL-239 or another replication owner;
- `ANALYTICAL_RESULT`: output of AL-224 or a specialized analytical owner;
- `FORMAL_RESULT`: proof or formal consistency result from AL-272-42;
- `CAUSAL_RESULT`: scoped causal/mechanism result from AL-272-38;
- `ASSUMPTION`: explicit premise not established by the current dossier;
- `ANALOGY_MAPPING`: structural correspondence proposed across domains;
- `INFERENCE_STEP`: a declared transformation from premises to a conclusion;
- `DERIVED_INSIGHT_CANDIDATE`: novel candidate output awaiting review;
- `UNKNOWN`: unresolved component or unavailable provenance.

Required edge classes:
- `SUPPORTS`;
- `CONTRADICTS`;
- `QUALIFIES`;
- `DERIVED_FROM`;
- `REQUIRES_ASSUMPTION`;
- `ANALOGOUS_TO`;
- `PREDICTS`;
- `TESTED_BY`;
- `FALSIFIED_BY`;
- `BOUNDED_BY`;
- `REVIEWED_BY`.

The epistemic type must not be inferred solely from fluent prose. It is assigned from the source owner's declared contract or an explicit reviewed transformation.

## 7. Explanatory integration graph

### 7.1 Graph construction

The integration graph contains:
- the target phenomenon or claim;
- observed phenomena and measurements;
- source-backed findings;
- owner-produced synthesis and analysis results;
- proposed mechanisms or structural relations;
- assumptions and auxiliary conditions;
- alternative explanations;
- predictions and expected observations;
- counterexamples and unexplained residuals;
- review and validation records.

Every node resolves to an exact ObjectRef or is explicitly marked as a newly generated task-local candidate. Every derived edge records the procedure, version, input references, assumptions and output.

### 7.2 Derivation-step contract

A derivation step must specify:
1. exact input nodes and revisions;
2. transformation or reasoning rule;
3. required preconditions;
4. assumptions and background theory;
5. output type and scope;
6. uncertainty propagation owner/method;
7. expected invariants;
8. known failure modes;
9. validation owner and required test;
10. whether the step is deductive, inductive, abductive, analogical, statistical, causal or heuristic.

A derivation graph with a missing premise or untyped edge is incomplete. It may be retained as a hypothesis-generating structure, but cannot be reported as a verified derivation.

### 7.3 Deductive versus defeasible steps

Deductive steps are accepted as logically valid only when their premises and inference rule are validated by AL-272-42.

Inductive steps generalize from observed cases and must preserve sample, sampling process, domain, uncertainty and known exceptions.

Abductive steps propose explanations for observations. They remain defeasible and require comparison against alternatives, predictions and potential falsifiers.

Analogical steps transfer structure from a source domain to a target domain. They remain candidate mappings until the correspondence, relational roles, invariants and boundary conditions are validated.

Statistical synthesis steps are owned by AL-272-40 or the relevant statistical owner. AL-272-67 cannot silently recompute or reinterpret a pooled estimate.

Causal steps are owned by AL-272-38. Temporal order, correlation or explanatory fit alone do not authorize a causal edge.

## 8. Explanatory coverage and residual phenomena

For each candidate explanation, build a coverage matrix:
- target observations explained;
- target observations not explained;
- observations contradicted;
- observations explained only under added assumptions;
- predictions not yet tested;
- boundary conditions;
- known counterexamples;
- measurements or constructs not comparable to the target.

A coverage count is descriptive, not a truth score. The importance and reliability of each phenomenon are inherited from its canonical evidence and owner assessments.

The system must preserve unexplained residuals. It must not broaden an explanation's scope merely to make the coverage appear complete.

## 9. Competing explanation comparison

Each candidate explanation is evaluated on separate dimensions:
- coverage of target phenomena;
- consistency with high-quality evidence;
- compatibility with formal constraints;
- causal identification status;
- number and strength of auxiliary assumptions;
- dependence on unverified premises;
- predictive discrimination;
- robustness to plausible data/method/assumption changes;
- scope and boundary-condition clarity;
- unresolved counterevidence;
- novelty relative to pinned knowledge snapshot;
- testability and availability of independent checks.

No universal weighted score determines the best explanation.

Comparison rules:
1. Preserve Pareto-incomparable explanations.
2. Expose which dimensions favor each candidate.
3. Do not equate fewer assumptions with truth.
4. Do not reward ad hoc assumptions that only explain already-known observations without novel testable consequences.
5. Distinguish explanatory coverage from predictive accuracy.
6. Do not penalize an explanation for a phenomenon outside its declared scope.
7. Do not excuse a contradiction by expanding scope after seeing the evidence without recording the revision.
8. Preserve null, conventional and non-novel alternatives where scientifically relevant.
9. If ranking is required for a bounded review queue, publish weights, normalization, sensitivity and human approval; ranking does not change epistemic status.

## 10. Cross-domain analogy and transfer gate

A cross-domain insight candidate must specify:
- source and target domains;
- source and target system boundaries;
- entities and roles mapped;
- relations and causal/mechanistic roles mapped;
- preserved invariants;
- non-preserved properties;
- environmental and scale assumptions;
- dimensional/unit compatibility;
- known disanalogies;
- predicted target-domain consequences;
- validation procedure and falsifying observations.

The mapping must be structural, not based only on shared vocabulary or visual resemblance.

A successful analogy does not prove that the target system implements the same mechanism. Transfer is staged:
1. analogy candidate;
2. typed mapping;
3. constraint compatibility;
4. derived target predictions;
5. independent target-domain validation;
6. governed proposal to the relevant canonical owner.

## 11. Novelty and prior-knowledge comparison

Novelty is evaluated against an exact, versioned knowledge snapshot, not against an unbounded claim that no one has ever discovered the idea.

The novelty audit checks:
- semantic equivalence to known claims;
- structural equivalence to existing relations/mechanisms;
- equivalent derivation under alternate terminology;
- known special cases and generalizations;
- known counterexamples and rejected candidates;
- source publication and patent disclosures where authorized;
- whether novelty is merely a new representation of known content;
- whether the combination creates a genuinely new, testable consequence.

Allowed novelty statuses:
- `KNOWN_EQUIVALENT`;
- `KNOWN_SPECIAL_CASE`;
- `KNOWN_GENERALIZATION`;
- `NEW_COMBINATION`;
- `NEW_DERIVATION`;
- `POTENTIALLY_NOVEL`;
- `NOVELTY_UNDETERMINED`;
- `CONTRADICTED_BY_PRIOR_KNOWLEDGE`.

A similarity search is candidate discovery only. It cannot certify global novelty or legal patent novelty.

## 12. Predictions, falsifiers and discriminating tests

Every substantive explanatory candidate should produce one or more observable consequences when the domain permits prediction.

Each prediction specifies:
- predicted variable or event;
- direction, magnitude/range or qualitative pattern;
- conditions and context;
- observation window;
- measurement method and uncertainty;
- competing explanation predictions;
- discriminating power;
- null/negative outcome interpretation;
- evidence owner and test authorization.

A candidate that cannot produce a prediction may still be a conceptual interpretation, but must be labeled accordingly and cannot claim empirical explanatory validation.

Falsification obligations are explicit: identify observations that would materially weaken or reject the candidate, not merely observations that could be reinterpreted to fit it.

## 13. Uncertainty and dependency propagation

AL-272-67 consumes uncertainty and dependency structures from canonical owners.

It must distinguish:
- uncertainty within an input result;
- uncertainty about source quality or measurement;
- uncertainty about model/structure selection;
- uncertainty about assumptions;
- uncertainty from cross-domain transfer;
- uncertainty from missing evidence;
- uncertainty introduced by the integration transformation.

Do not assume independence among inputs. If covariance/dependency information is unavailable, preserve UNKNOWN and avoid calculations that require independence.

Uncertainty propagation is delegated to the appropriate statistical, causal, formal or domain owner. The integration dossier records which propagation method was used and its assumptions.

## 14. Derived insight lifecycle

1. **ASSEMBLY_REQUESTED** — a scoped integration task is registered.
2. **INPUTS_PINNED** — exact owner outputs and knowledge snapshot are bound.
3. **GRAPH_CONSTRUCTED** — typed explanatory and derivation graph is assembled.
4. **GAPS_IDENTIFIED** — missing premises, residuals and owner checks are listed.
5. **CANDIDATE_GENERATED** — one or more derived insights are proposed.
6. **ALTERNATIVES_COMPARED** — competing explanations and counterevidence are assessed.
7. **PREDICTIONS_REGISTERED** — testable consequences and falsifiers are recorded where applicable.
8. **OWNER_REVIEW_PENDING** — specialized verification requests are dispatched.
9. **REVIEWED_WITH_LIMITATIONS** — owner results are attached; unresolved limitations remain.
10. **HUMAN_REVIEW_PENDING** — approval is requested when required by policy or promotion route.
11. **PROPOSAL_READY** — package meets the defined review threshold but is not yet canonical.
12. **ACCEPTED_BY_OWNER** — canonical owner records its own accepted revision.
13. **REJECTED_OR_DEFERRED** — rationale and evidence are retained.
14. **SUPERSEDED** — a newer dossier or evidence state replaces the current candidate without erasing history.

No automatic transition from CANDIDATE_GENERATED to ACCEPTED_BY_OWNER is permitted.

## 15. Logical data contracts (not a migration)

These logical structures do not authorize new physical SQL tables. Inspect existing registries, graph stores, experiment manifests and SQL migrations before implementation. Reuse AL-050, AL-107, AL-113, AL-131, AL-272-40, AL-272-50 and AL-272-65 contracts where equivalent.

- `derived_insight_dossier`: stable identity, version, question, status and exact snapshot.
- `derived_insight_input_ref`: owner/type/stable ID/revision and input epistemic status.
- `explanatory_graph_node_ref`: typed source or task-local candidate node.
- `explanatory_graph_edge`: typed derivation/support/contradiction/analogy/prediction edge.
- `derivation_step_record`: rule, inputs, assumptions, preconditions, output and validation.
- `explanation_candidate`: scope, mechanism/structure, coverage and status.
- `explanation_comparison`: dimension-wise comparison and Pareto relation.
- `residual_phenomenon_record`: unexplained, contradicted or out-of-scope observation.
- `analogy_transfer_record`: source-target mapping, invariants and disanalogies.
- `novelty_audit_record`: snapshot, search strategy, equivalence and novelty status.
- `prediction_falsifier_record`: testable consequence, conditions and disconfirming outcome.
- `owner_review_request`: required specialized validation and response references.
- `insight_promotion_proposal`: target owner, exact dossier revision, approval and disposition.

The physical schema must not duplicate existing owner records or create an independent canonical knowledge database.

## 16. Procedures

### AL272-67-01 — Explanatory integration request registration
Register a scoped task with target phenomenon, intended use, required result type and authorized scope.

### AL272-67-02 — Canonical owner capability routing
Identify which existing owners must supply synthesis, replication, causal, formal, concept, uncertainty and analytical results.

### AL272-67-03 — Exact input snapshot pinning
Bind all inputs to exact ObjectRefs and revisions through AL-272-65.

### AL272-67-04 — Input epistemic type normalization
Map owner-declared statuses to the integration type system without upgrading their epistemic status.

### AL272-67-05 — Explanatory dependency graph assembly
Construct the typed graph of observations, findings, assumptions, explanations and candidate consequences.

### AL272-67-06 — Derivation-step formalization
Represent every transformation with exact inputs, rule, assumptions, output type, scope and validation obligations.

### AL272-67-07 — Missing-premise and unsupported-edge detection
Identify graph edges that lack required premises, source references or valid inference contracts.

### AL272-67-08 — Inference-kind classification
Distinguish deductive, inductive, abductive, analogical, statistical, causal and heuristic steps.

### AL272-67-09 — Owner validation routing
Send each specialized check to its canonical owner and bind the returned result revision.

### AL272-67-10 — Explanatory coverage matrix construction
Map candidate explanations to observed phenomena, supporting findings, residuals and contradictions.

### AL272-67-11 — Residual phenomenon preservation
Retain observations not explained, contradicted or outside declared scope without silently broadening the candidate.

### AL272-67-12 — Alternative explanation integration
Consume AL-122 and other canonical alternative-explanation outputs and preserve their distinct assumptions.

### AL272-67-13 — Competing explanation comparison
Compare candidate explanations dimension by dimension without imposing a universal scalar truth score.

### AL272-67-14 — Evidence-path dependency audit
Identify shared sources, datasets, methods, assumptions and upstream owner outputs across apparently distinct evidence paths.

### AL272-67-15 — Cross-method convergence assessment
Record convergence and disagreement among different methods while evaluating whether they are genuinely independent.

### AL272-67-16 — Explanatory assumption ledger
List each auxiliary premise, its provenance, status, scope and effect on the conclusion.

### AL272-67-17 — Boundary-condition extraction
Extract explicit operating, population, temporal, environmental, scale and measurement limits from the input evidence.

### AL272-67-18 — Structural analogy mapping
Construct typed source-to-target domain mappings with preserved relations, invariants and disanalogies.

### AL272-67-19 — Analogy constraint compatibility check
Check type, relation, dimensional, unit, causal-role and scale compatibility before deriving target predictions.

### AL272-67-20 — Prior-knowledge equivalence audit
Compare candidate insight with a pinned canonical knowledge snapshot and identify equivalent, special-case or generalized content.

### AL272-67-21 — Novelty status assignment
Assign a bounded novelty status with search coverage and uncertainty; never claim universal novelty from incomplete search.

### AL272-67-22 — Candidate insight derivation
Construct a candidate conclusion from validated inputs and explicit inference steps, retaining all dependencies.

### AL272-67-23 — Prediction derivation
Generate testable consequences from the candidate explanation and its declared assumptions.

### AL272-67-24 — Falsifier and counterexample obligation generation
Specify observations that would weaken, reject or delimit the candidate.

### AL272-67-25 — Discriminating test routing
Route tests that distinguish competing explanations to AL-272-39, AL-272-63 or other authorized experimental owners.

### AL272-67-26 — Uncertainty and dependency propagation handoff
Delegate quantitative propagation to appropriate owners and preserve unknown dependency/covariance status.

### AL272-67-27 — Derived Insight Dossier assembly
Assemble the immutable package with graph, exact references, assumptions, alternatives, predictions and limitations.

### AL272-67-28 — Independent critical review coordination
Request review from owners not responsible for the original candidate generation where feasible and disclose shared dependencies.

### AL272-67-29 — Human approval and canonical promotion routing
Prepare a proposal for the owning canonical registry; do not mutate it directly.

### AL272-67-30 — Dossier reproducibility and replay
Reconstruct the derivation from exact snapshots, owner outputs, algorithms and parameters.

### AL272-67-31 — New evidence impact and supersession analysis
Determine which derivation steps and candidate conclusions become stale after source, theory, assumption or owner-result revisions.

### AL272-67-32 — Explanatory integration integrity audit
Verify provenance, epistemic types, scope, owner boundaries, review state and prohibition of unauthorized promotion.

## 17. Invariants

1. AL-272-67 is an orchestration and derivation-governance competency, not a replacement for existing scientific analysis owners.
2. AL-272-40 retains ownership of systematic evidence synthesis and meta-analysis.
3. AL-239 retains ownership of reproducibility, replication and claim-validation procedures.
4. AL-224 retains ownership of multilevel analytical orchestration and method triangulation.
5. AL-122 retains ownership of alternative explanations and latent common-cause analysis.
6. AL-272-38 retains ownership of causal reasoning and mechanism analysis.
7. AL-272-42 retains ownership of formal proof and inference validation.
8. AL-272-63 retains ownership of research-question selection and acquisition lifecycle.
9. AL-272-64 retains ownership of concept and theory formation.
10. AL-272-65 retains ownership of exact revision binding and scientific memory integration.
11. AL-272-66 retains ownership of query planning and evidence-aware recall.
12. AL-272-67 creates no independent evidence, memory, hypothesis or world-model registry.
13. Every input result resolves to a canonical owner and exact revision or is marked unresolved.
14. No input epistemic status is silently upgraded.
15. Source assertions are not treated as verified results.
16. Observations are distinguished from interpretations.
17. Statistical synthesis results retain their owner and model assumptions.
18. Replication results retain their replication type and limitations.
19. Formal results retain their axioms and premises.
20. Causal results retain identification assumptions and target estimand.
21. Analytical results retain method and sensitivity context.
22. Every derivation edge has an explicit type.
23. Every derivation step declares exact inputs and transformations.
24. Every inference step declares assumptions and preconditions.
25. Missing premises make a derivation incomplete.
26. A task-local candidate graph is not a canonical world model.
27. Deductive validity is not assigned without formal owner validation.
28. Inductive generalization preserves sampling and domain limitations.
29. Abductive explanation remains defeasible.
30. Analogy remains a candidate until structural and target-domain validation.
31. Statistical inference is not reimplemented in this layer.
32. Causal inference is not inferred from correlation or explanatory fit.
33. Explanatory coherence is not proof of truth.
34. Explanatory simplicity is not a universal truth criterion.
35. Coverage is not reduced to an unqualified count.
36. Unexplained residuals are preserved.
37. Contradictory observations are not silently discarded.
38. Scope is not expanded post hoc without a versioned rationale.
39. Alternative explanations remain visible until validly excluded or bounded.
40. Shared upstream evidence is not counted as independent convergence.
41. Methodological diversity does not guarantee independent assumptions.
42. Unknown dependency remains UNKNOWN.
43. No universal scalar ranks explanatory truth.
44. Pareto-incomparable explanations may remain unresolved.
45. Auxiliary assumptions are explicitly recorded.
46. Every assumption has an epistemic status and provenance or is marked unknown.
47. Boundary conditions are explicit where known.
48. Novelty is evaluated against a pinned knowledge snapshot.
49. Semantic similarity is not proof of equivalence.
50. A novelty audit cannot certify global or legal novelty.
51. A new combination is not automatically a scientific discovery.
52. A candidate insight is not canonical knowledge.
53. Predictions are linked to the exact candidate and its assumptions.
54. Falsifiers are recorded where empirical testing is possible.
55. An explanation with no empirical prediction is labeled accordingly.
56. Test authorization remains with the relevant experiment/safety owner.
57. No physical experiment is initiated by AL-272-67.
58. No external deployment is initiated by AL-272-67.
59. No source code is modified by AL-272-67.
60. Uncertainty is not collapsed into a single unsupported confidence value.
61. Unknown covariance or dependency is not assumed to be independence.
62. Uncertainty propagation is delegated to appropriate owners.
63. Review results are bound to exact dossier revisions.
64. Missing owner review is reported as missing, not simulated.
65. Independent review discloses shared data and assumptions.
66. Human approval is required wherever the promotion policy requires it.
67. Canonical mutation is performed only by the owning canonical service.
68. Rejected and superseded dossiers remain historically traceable.
69. New evidence invalidates affected dependent derivations through explicit dependency analysis.
70. Reproducibility requires exact inputs, algorithms, parameters and owner outputs.
71. Replay limitations are explicitly reported.
72. Dossier versions are immutable once sealed.
73. The system preserves both successful and failed derivation attempts.
74. No result is described as independently validated without an independent review/validation record.
75. Research-source descriptions do not exceed what the cited research supports.
76. Research methodology transfer is distinguished from scientific fact transfer.
77. Logical data contracts do not authorize physical schema creation.
78. Existing owner structures are reused where equivalent.
79. Fixtures are not represented as executed tests.
80. Tests are not claimed passed without recorded execution results.
81. CI is not invoked without explicit user request.
82. Biological or cognitive analogies do not establish correctness.
83. The system may return INSUFFICIENT_EXPLANATORY_SUPPORT.
84. The system may preserve multiple unresolved explanations.
85. No autonomous promotion from candidate to accepted knowledge is permitted.
86. The dossier retains a complete provenance chain to source and owner outputs.
87. The dossier identifies which conclusions are direct inputs and which are newly derived.
88. A generated explanation cannot conceal missing or contradictory evidence behind fluent prose.
89. Resource limits and owner failures are preserved in the derivation trace.
90. Uncertainty, limitations and scope accompany every exported candidate insight.
91. AL-272-67 remains a competency of the single IThink mind, not a separate autonomous agent.
92. The architecture must not simplify or replace details of predecessor owner contracts.

## 18. Acceptance criteria

- The integration layer consumes exact versioned outputs from the declared canonical owners.
- A Derived Insight Dossier can be assembled without duplicating their databases or algorithms.
- Every derivation step is typed, scoped and traceable.
- Deductive, inductive, abductive, analogical, statistical and causal reasoning remain distinct.
- Explanatory coverage includes residual and contradictory observations.
- Competing explanations are compared across explicit dimensions.
- Shared evidence and shared assumptions are detected or marked unknown.
- Cross-domain analogies include disanalogies and target validation requirements.
- Novelty claims are bounded by a pinned knowledge snapshot and search coverage.
- Predictions and falsifiers are recorded where appropriate.
- Uncertainty propagation is delegated to canonical owners.
- Owner review and human approval boundaries are enforced.
- The dossier can be replayed and invalidated when dependencies change.
- No candidate is automatically promoted to canonical knowledge.

## 19. Open implementation questions

1. Which existing graph/trace structure can represent a task-local explanatory graph without a new graph store?
2. Which owner result contracts expose exact input revisions and inference assumptions?
3. How are AL-224 analytical outputs referenced and replayed?
4. Which AL-239 claim-validation output can be embedded directly?
5. How does AL-272-40 expose evidence-body certainty and dependency graphs?
6. Which AL-122 output schema carries alternative explanations and latent common causes?
7. Which AL-272-38 mechanism results expose identification assumptions and scope?
8. How does AL-272-42 return proof certificates and failed obligations?
9. Which existing AL-131 workflow accepts derived insight proposals?
10. How is novelty search coverage represented across licensed corpora?
11. How are semantic equivalence and structural equivalence distinguished in the current concept registry?
12. How are unknown dependencies and shared assumptions represented without assuming independence?
13. Which human-review route is authoritative for each canonical owner?
14. How should explanatory coverage be measured for non-empirical/formal domains?
15. How are analogies between different physical scales and mathematical formalisms represented?
16. Which existing SQL relations can store dossier metadata without duplicating source/evidence objects?
17. Which reproducibility manifest format can pin all owner outputs and procedure versions?
18. What is the minimum useful vertical slice that exercises graph construction and explicit abstention without requiring new storage infrastructure?

Before implementation, inspect the existing schemas, APIs, graph contracts and review workflows. The first implementation slice should be read-only and use already-existing owner outputs. Do not create physical SQL tables, new indexes, vector stores or graph databases before proving that current structures cannot satisfy the contract.
