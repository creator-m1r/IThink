# AL-637 — Causal Explanation Faithfulness Invariants and Read-Only Projections

**Maturity:** L1 documentary assurance catalogue. These are inspection obligations, not runtime conformance claims.
**Canonical boundaries:** AL-522/532/564 causal knowledge and mechanisms; AL-448/214/247 predictive/counterfactual models; AL-144 execution causality; AL-613 claim-centric explanation projection; AL-631 general answer/process assurance; AL-435/105/107 epistemic and uncertainty owners.

## 1. Invariants

### Explanandum, question and contrast integrity

- **INV-637-001:** The assessed explanation is pinned to one exact question, explanandum identity, context, population/system boundary, temporal horizon and intended use.
- **INV-637-002:** Every material why/how clause preserves the requested explanatory target rather than silently substituting a correlated, easier or adjacent outcome.
- **INV-637-003:** A contrastive explanation identifies its contrast case and does not invent an alternative baseline absent from the question or owner records.
- **INV-637-004:** Cause, mechanism, prediction, function, normative reason, intervention effect and counterfactual requests remain distinct explanatory question types.
- **INV-637-005:** An explanation's scope cannot exceed the canonical causal question's population, environment, scale, time horizon and outcome definition.
- **INV-637-006:** Implicit question changes introduced by summary, translation, diagram or audience adaptation are recorded as semantic drift.
- **INV-637-007:** Ambiguous or underspecified explananda and contrast classes remain unresolved rather than being inferred from fluent answer text.
- **INV-637-008:** Question alignment is assessed against the exact source request/version and owner-held causal question, not reconstructed from the answer alone.

### Causal claim and mechanism alignment

- **INV-637-009:** Every material causal proposition binds to the exact canonical CausalClaim and mechanism revision or is explicitly labeled as interpretation/assumption.
- **INV-637-010:** Causal direction in explanation clauses matches the owner-held graph, structural equations, mechanism organization and evidence.
- **INV-637-011:** Cause, effect, mediator, moderator, enabling condition, constraint and mechanism-step roles are not interchanged during explanation.
- **INV-637-012:** A mechanism explanation preserves the declared entities, activities, organization, interactions, boundary conditions and system level.
- **INV-637-013:** Necessity, sufficiency, contribution, directness and indirectness language does not exceed the canonical claim's supported effect semantics.
- **INV-637-014:** Association, temporal precedence, prediction, derivation and provenance are not silently upgraded to causal support.
- **INV-637-015:** Abstraction or omission of intermediate steps cannot create an unsupported direct causal edge or universal rule.
- **INV-637-016:** Missing claim identity, mechanism revision or source binding blocks an unqualified causal statement and remains an explicit assurance finding.

### Identification, design and assumption disclosure

- **INV-637-017:** Every identified-effect statement is bound to the exact estimand, target population, context, design and analysis revision.
- **INV-637-018:** Observational, randomized, controlled, natural-experiment, quasi-experimental, simulated and expert-assertion evidence retain their distinct design classes.
- **INV-637-019:** Identification assumptions material to the claim are disclosed or explicitly marked unknown, imposed, disputed or untested.
- **INV-637-020:** Confounding, selection/collider bias, overlap/positivity, consistency, interference, measurement validity and missingness are assessed where applicable to the declared design.
- **INV-637-021:** An unidentified or non-identifiable effect is not presented as an identified causal effect through wording, diagrams or summaries.
- **INV-637-022:** Sensitivity, falsification and robustness findings constrain the explanation's certainty and scope.
- **INV-637-023:** Mechanism completeness is not inferred solely from identification of a population-level causal effect.
- **INV-637-024:** Explanatory confidence and causal strength do not exceed the design and assumption evidence available at the selected historical cutoff.

### Evidence plurality, alternatives and falsification

- **INV-637-025:** Recorded competing causal models and mechanisms remain addressable when an explanation presents one preferred account.
- **INV-637-026:** Null, negative, failed, inconclusive and non-discriminating outcomes are preserved when material to the explanatory claim.
- **INV-637-027:** Multiple artifacts derived from one source, dataset, method or model are not represented as independent corroboration.
- **INV-637-028:** Evidence favoring and challenging each material mechanism is distinguished from evidence that cannot discriminate among alternatives.
- **INV-637-029:** An explanation does not claim unique mechanism identification when recorded alternatives remain observationally or structurally equivalent.
- **INV-637-030:** Pre-registered or prospective predictions are distinguished from retrospective post-hoc explanations.
- **INV-637-031:** Falsification, holdout, replication and discriminating-intervention results are represented with their exact scope and outcome.
- **INV-637-032:** Selective omission of material counterevidence, rejected alternatives or failed tests is reported rather than silently accepted as a complete explanation.

### Intervention, simulation and counterfactual disclosure

- **INV-637-033:** Observed interventions, authorized experiments, proposed interventions, simulated interventions, forecasts and hypothetical counterfactuals retain distinct statuses.
- **INV-637-034:** Every counterfactual statement identifies its factual baseline, unit/population, target contrast, intervention definition and model revision.
- **INV-637-035:** Action proposal, authorization, dispatch, execution, treatment receipt/compliance and measured outcome are not treated as equivalent events.
- **INV-637-036:** Simulation outputs are not presented as observed outcomes or empirical confirmation.
- **INV-637-037:** An unperformed intervention or unobserved alternative outcome is not narrated as an actual historical event.
- **INV-637-038:** Individual counterfactual claims are distinguished from population-average causal effects.
- **INV-637-039:** Counterfactual uncertainty and structural assumptions remain visible in every adapted explanation form.
- **INV-637-040:** Missing baseline, execution, authorization or model evidence prevents stronger intervention/counterfactual claims and triggers explicit qualification.

### Uncertainty, calibration and validity envelope

- **INV-637-041:** Explanation certainty is consistent with the exact canonical epistemic status and calibration evidence.
- **INV-637-042:** Sampling, measurement, parameter, structural, model-class, latent-confounding and transport uncertainty are not collapsed into an unexplained confidence adjective.
- **INV-637-043:** Numeric precision, probability ranges and verbal qualifiers survive transformation without false precision or certainty inflation.
- **INV-637-044:** UNKNOWN, NOT_TESTED, NOT_IDENTIFIABLE, NOT_OBSERVED and NOT_APPLICABLE remain distinct through explanation generation.
- **INV-637-045:** A mechanism supported in one population, regime, scale, environment or horizon is not generalized beyond its declared applicability envelope.
- **INV-637-046:** Transfer claims bind to target-domain evidence and do not inherit source-domain validity automatically.
- **INV-637-047:** Confidence, evidence strength, causal identification and mechanism fidelity remain separate explanatory dimensions.
- **INV-637-048:** Missing calibration or validity metadata causes a bounded or unresolved explanation status, not an invented confidence estimate.

### Audience adaptation and semantic preservation

- **INV-637-049:** Every adapted explanation is linked to its exact source explanation, transformation version, audience, language, medium and abstraction level.
- **INV-637-050:** Audience adaptation preserves material causal direction, mechanism steps, conditions, units, time scope, contrast and evidential status.
- **INV-637-051:** Simplification may omit immaterial detail but cannot strengthen, reverse or universalize a causal claim.
- **INV-637-052:** Analogy and metaphor are labeled as explanatory aids and are not mistaken for evidence of structural identity or mechanism equivalence.
- **INV-637-053:** Translation preserves causal modality, negation, uncertainty, necessity/sufficiency and conditional scope.
- **INV-637-054:** Diagrams and tables preserve edge direction, relation type, uncertainty, branch status and model boundaries rather than relying on visual proximity.
- **INV-637-055:** Privacy or access restrictions do not justify substituting unsupported facts for withheld evidence.
- **INV-637-056:** Fluency, readability, audience preference and user satisfaction do not substitute for semantic and evidential faithfulness.

### Revision, history and downstream use

- **INV-637-057:** Every explanation version pins the exact claim, mechanism, model, evidence, calibration, policy and transformation revisions on which it depends.
- **INV-637-058:** Later corrections, retractions, contradictions, model drift and validity-envelope changes are assessed for their clause-level impact.
- **INV-637-059:** Historical explanations preserve what was supportable from evidence available at their own cutoff; later knowledge is not backdated.
- **INV-637-060:** An explanation made stale by owner revision is not presented as current solely because it was retrieved recently.
- **INV-637-061:** Downstream availability is distinguished from actual consumption by a decision, plan, learning proposal or account response.
- **INV-637-062:** Explanation correction and invalidation are routed to canonical owners; AL-637 does not mutate owner state or publish replacement explanations.
- **INV-637-063:** Historical explanation versions and their prior evidence are preserved when superseded, retracted or qualified.
- **INV-637-064:** Missing revision or consumer-use receipts remain explicit lifecycle gaps and cannot be interpreted as proof of no impact.

## 2. Read-only projections

- **PROJ-637-001: Question and explanandum alignment.** Question/version, explanandum identity, contrast class, population/system boundary, time horizon, audience/use, explanatory type and unresolved scope.

- **PROJ-637-002: Causal claim and mechanism clause alignment.** Atomic clauses, CausalClaim/mechanism IDs and revisions, direction, roles, units, intermediate steps, boundary conditions, evidence spans and unsupported language.

- **PROJ-637-003: Identification and assumption disclosure.** Estimand, design class, identification status, assumptions, confounding/selection/measurement conditions, sensitivity, falsification and claim-strength compatibility.

- **PROJ-637-004: Alternative mechanisms and falsification coverage.** Recorded alternative set, evidence for/against/non-discriminating, source/method dependence, null/negative results, prospective tests, replication and unresolved equivalence.

- **PROJ-637-005: Intervention and counterfactual disclosure.** Factual baseline, intervention definition, authorization, execution/treatment/observation receipts, simulation manifest, counterfactual target, unit/population and model uncertainty.

- **PROJ-637-006: Uncertainty and applicability-envelope fidelity.** Canonical status, uncertainty components, calibration references, numeric/verbal precision, population/regime/scale/time limits and transfer evidence.

- **PROJ-637-007: Audience-version semantic preservation.** Source/adapted spans, audience/language/medium, transformation/template versions, retained causal modality, direction, conditions, units, uncertainty and material omissions.

- **PROJ-637-008: Explanation lifecycle and downstream-use integrity.** Version dependency manifest, owner corrections/retractions, historical cutoffs, staleness, actual consumer receipts, affected clauses and owner routing.

## 3. Interpretation and ownership rules

1. These projections are assessment-local read-only views over exact canonical owner records. They are not a second explanation registry, causal graph, evidence graph, model, or persistent audit store.
2. A supported causal clause is supported only within its pinned design, model, population, context, time horizon, and applicability envelope.
3. Identification of an effect does not by itself establish a complete mechanism; a mechanism narrative does not by itself establish an identified effect.
4. A prediction, simulation, intervention proposal, intervention authorization, actual execution, and observed outcome are separate evidence classes.
5. A counterfactual remains hypothetical even when its model computation is deterministic.
6. Explanation fluency, plausibility, readability, user preference and confidence language do not prove faithfulness to the model, evidence or actual computation.
7. General answer/process explanation integrity remains AL-631; claim-centric trajectory and sentence provenance remain AL-613; actual computation causality remains AL-144; scientific causal semantics remain AL-522/532/564.
8. AL-637 reports defects and owner routes only. It cannot change canonical claims, models, memory, calibration, decisions, explanations or action permissions.
