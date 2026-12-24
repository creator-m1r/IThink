# AL631-CRCA-001 — Cognitive reasoning causal attribution and clause-level contribution closure

**Parent owner:** AL-AR04-631 — Cognitive Procedure Integrity, Completeness and Executability Assurance  
**Related owners:** AL-144, AL-130, AL-615, AL-614, AL-636, AL-636-TUB, AL-607, AL-613, AL-637, AL-626, AL-599, AL-602, AL-435, AL-443, AL-600, AL-522, AL-532, AL-564  
**Maturity:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.  
**Authority:** read-only assurance and owner routing only.

## 1. Purpose and exact accepted gap

The repository already specifies the individual mechanisms required for causal reasoning about internal computation and for faithful explanation:
- AL-144 owns the actual internal computation causal model, execution events, value versions, typed dependencies, dynamic slices, EpisodeSCM, intervention/counterfactual evidence, necessity/sufficiency and decision explanation.
- AL-615 owns exact operation-level input binding and the difference between availability, inspection, selection, admission, premise use, constraint use, transformation and rejection.
- AL-130 owns the cognitive trace, execution manifest, provenance bundle and replay history.
- AL-636-TUB makes world validity, system-known state, context availability and operation-level consumption distinct at historical cutoffs.
- AL-607 owns exact source/output span attribution and semantic scope preservation.
- AL-613 owns claim-centric trajectory and provenance-bound explanation projections.
- AL-631.35 and AL-631.43 own final-answer support closure and cognitive-process explanation against observed history.
- AL-637 owns causal explanation faithfulness for scientific/mechanistic claims and expressly consumes AL-144 when actual internal execution is discussed.
- AL-626 and AL-599 own producer/verifier independence and formal evidence admission.

**The accepted gap is the explicit cross-owner composition of those records into one clause-specific causal attribution assessment.** Existing procedures assess answer support, actual operation use, execution dependencies, causal roles and explanation faithfulness, but the repository lacks one dedicated handoff contract requiring a reviewer to traverse, for each material answer or decision clause:

`exact output clause → exact operation → exact AL-615 input-use receipt → exact AL-144 event/value/dependency slice → model-relative causal-role evidence → necessity/sufficiency and alternative-route limits → temporal/epistemic cutoff → bounded explanation clause`.

This is a *composition and closure profile*, not a new cognitive algorithm. It does not duplicate AL-144's causal model, AL-615's input-use model, AL-130's trace, AL-607's attribution, AL-613's trajectory, AL-631's derivation closure or AL-637's scientific explanation assurance. It requires their exact owner-native references to agree for one declared target.

## 2. Scope: three questions that must never collapse

### 2.1 Why did IThink produce this clause?

This is a question about the actual computational episode: which operation, input revisions, state, rules, control predicates, transformations and dependencies participated in producing the output. The answer is limited to captured and owner-recorded runtime evidence.

### 2.2 Why is this clause true or justified?

This is a question about the epistemic and represented-world basis of the proposition. It may require source evidence, formal derivation, scientific causal claims, measurements or owner acceptance. A computational cause of a sentence is not evidence that the sentence is true.

### 2.3 Why was this decision normatively justified or permitted?

This is a question about values, rights, authority, consent, goals and decision rules. A factor can computationally affect a decision without being a legitimate reason; a normative reason can justify a decision without being a physical or computational cause. AL-638/639 and canonical decision/action owners retain authority.

A single input can participate in more than one relation, but each relation requires its own type, evidence and conclusion ceiling.

## 3. Canonical ownership and non-duplication

| Concern | Canonical owner | CRCA role |
|---|---|---|
| Actual internal computation and causal execution model | AL-144 | Consumes EpisodeSCM, dynamic slices, dependency edges, CauseRoleAssessment, intervention and counterfactual records. |
| Cognitive trace, provenance and replay | AL-130 | Consumes exact trace/event/manifest and replay-class references. |
| Operation input identity and actual use | AL-615 | Consumes RIB/RIM, Consumer Operation Receipt and Input Use Records. |
| Task context consistency | AL-614 | Consumes exact context envelope and snapshot receipts. |
| Temporal knowledge-use boundaries | AL-636-TUB | Consumes historical availability/use boundaries and cutoff semantics. |
| Source/output span and derivation attribution | AL-607 | Consumes clause/span/source mappings. |
| Claim trajectory and provenance explanation | AL-613 | Consumes trajectory and claim revision projections. |
| Generic final-answer support and process explanation | AL-631.35/.43 | Extends their evidence handoff with an explicit causal-contribution crosswalk; does not replace them. |
| Scientific causal/mechanistic explanation | AL-637; AL-522/532/564 | Consumes their causal claim and mechanism status when the explanation concerns the represented world. |
| Producer/verifier independence and formal evidence | AL-626; AL-599; AL-602 | Consumes independence and formal evidence admission receipts. |
| Claim identity, belief revision and historical consistency | AL-435/443/600 | Consumes exact historical claim/revision references. |
| Values, normative constraints, intent and action authority | AL-638/639 and canonical decision/action owners | No normative or action authority is transferred to CRCA. |

CRCA creates no second causal graph, execution trace, input manifest, provenance graph, evidence graph, claim registry, answer store, memory, World Model, verifier service, counterfactual engine, intervention runner, planner, decision engine or authorization mechanism. Assessment-local matrices are temporary read-only projections over canonical owner records.

## 4. Core semantic distinctions

1. **Availability ≠ consumption.** An input in a context envelope may not have been inspected or used.
2. **Consumption ≠ causal contribution.** An input can be used but be irrelevant to the target output; it may be read only for validation or rejected.
3. **Dependency ≠ actual cause.** A data/control/dependency edge establishes a typed relation; a causal role needs an explicit model and criteria.
4. **Dynamic slice ≠ necessity.** A factor can occur on the actual execution path while a backup path would preserve the output if it were removed.
5. **Necessity ≠ sufficiency.** A factor may be required in the actual context but insufficient alone; a sufficient set may contain factors that are not individually necessary.
6. **No but-for dependence ≠ no contribution.** Overdetermination, preemption, masking and alternative sufficient routes can defeat a simple removal test.
7. **Counterfactual ≠ observed history.** A simulated, derived or hypothetical result is never narrated as an event that actually happened.
8. **Production causation ≠ truth support.** The input that caused a sentence to be generated need not support the sentence's truth; a source supporting truth may not have caused generation.
9. **Computational cause ≠ represented-world cause.** The reason a program emitted a statement is not the physical/scientific mechanism described by the statement.
10. **Causal contribution ≠ normative legitimacy.** An input may influence a choice without being a legitimate value, right, consent or authorization.
11. **Observed trace ≠ private latent cognition.** Uninstrumented states remain unknown; no mental narrative is fabricated.
12. **Historical justification ≠ current reassessment.** Later evidence and revisions cannot be backdated into the original operation's knowledge state.

## 5. Assessment object and input contract

The assessment-local manifest pins:
- exact answer/decision artifact, version, material clause spans, language and transformation history;
- exact task, cycle, operation, execution episode, trace, branch and decision IDs;
- exact AL-614 context envelope and AL-615 RIB/RIM, Consumer Operation Receipt and IUR;
- exact AL-130 trace events, execution manifest and provenance bundle;
- exact AL-144 ExecutionEpisode, ExecutionEvent, ValueVersion, DependencyEdge, DecisionRecord, EpisodeSCM, slice and CauseRoleAssessment references;
- AL-144 intervention/counterfactual/replay evidence and baseline/variant manifests, if present;
- exact AL-607 clause/source attribution and AL-613 trajectory/claim references;
- AL-636-TUB historical cutoffs and temporal-use boundary assessment;
- relevant AL-435/443/600 claim/revision and owner dispositions;
- AL-626 producer/verifier independence and AL-599/602 formal evidence receipts where invoked;
- the requested question: production cause, truth support, decision rationale, normative justification, or a declared combination;
- privacy, access, license, retention and intended-consumer restrictions.

A missing field is not reconstructed from prose or a current database value. Exact owner-native identifiers and revisions are mandatory.

## 6. Fourteen detailed procedures

### AL631.CRCA.01 — Pin the causal-attribution question and target operation

**Purpose:** Pin the causal-attribution question and target operation.

**Inputs:** Exact answer/output artifact and version; AL-631 assessment scope; AL-130 trace/episode references; AL-615 operation binding; AL-636-TUB temporal-use assessment; AL-144 execution episode and decision record.

**Operations:** Declare the exact question being answered: why this output clause occurred, which operation produced it, which candidate input or operation is assessed, and whether the target is an answer clause, decision selection, branch outcome or intermediate value. Pin task, cycle, operation, trace, branch, output revision, world/system/operation cutoffs and assessment purpose. Separate internal computation from represented-world causal claims.

**Output:** Immutable assessment-local target manifest referencing canonical owner records.

**Failure and recovery:** Missing operation identity, output version, cutoff or target clause yields SCOPE_UNRESOLVED. Do not infer a single operation from a task or narrative.

**Verification obligation:** A reviewer can reproduce the exact attribution question and its boundary without treating the whole task as one causal event.

### AL631.CRCA.02 — Decompose the output into atomic explanatory and factual clauses

**Purpose:** Decompose the output into atomic explanatory and factual clauses.

**Inputs:** AL-631.28–35 final-answer span inventory and derivation closure; AL-607 source/output span attribution; AL-613 clause/claim trajectory; AL-637 explanation-clause alignment where applicable.

**Operations:** Decompose each material output sentence into atomic propositions, causal claims, factual assertions, conclusions, qualifiers, uncertainty statements and generated connective text. Preserve clause offsets, language, modality, quantifiers, temporal scope and audience transformation lineage. Bind each clause to exact answer artifact revision.

**Output:** Clause-level target inventory and typed explanation map.

**Failure and recovery:** Unsegmented, ambiguous or non-reproducible clauses remain UNRESOLVED; do not infer causal structure from fluent prose.

**Verification obligation:** Every assessed causal explanation is tied to exact output spans and preserved semantics.

### AL631.CRCA.03 — Bind each candidate premise to exact operation-level use

**Purpose:** Bind each candidate premise to exact operation-level use.

**Inputs:** AL-615 RIB/RIM, Consumer Operation Receipt and Input Use Records; AL-636-TUB operation boundary; AL-614 context envelope; AL-130 trace.

**Operations:** For each candidate input, record its exact artifact revision and whether it was discovered, returned, present, accessible, inspected, selected, admitted, used as premise, used as constraint, transformed, rejected or excluded. Bind all states to the same operation and branch. Distinguish premise, constraint, tool result, control predicate, background state, memory retrieval and owner decision.

**Output:** Operation-scoped candidate-input/use matrix.

**Failure and recovery:** Envelope membership, citation or read event alone cannot be promoted to premise use. Missing IUR remains USE_UNKNOWN.

**Verification obligation:** Every premise claimed to have influenced the answer has an exact operation-specific use receipt.

### AL631.CRCA.04 — Reconstruct the observed execution slice for each target clause

**Purpose:** Reconstruct the observed execution slice for each target clause.

**Inputs:** AL-144 dynamic backward/forward slices, ExecutionEpisode, ExecutionEvent, ValueVersion, DependencyEdge and DecisionRecord; AL-130 trace events and provenance bundle; AL-615 input-use references.

**Operations:** Starting from the exact output value/span where instrumentation supports it, follow producer, data, control, call, state, resource and other typed edges backward to inputs and forward to dependent operations. Preserve dynamic versus static slice, trace gaps, event/value versions, branch identity and edge provenance. Do not treat a static potential dependency as a dynamic executed path.

**Output:** Version-pinned clause-specific execution slice and coverage report.

**Failure and recovery:** Missing trace edges produce PARTIAL_SLICE; unobserved internals remain UNKNOWN. No latent thought or operation is invented.

**Verification obligation:** Every claimed actual computational path is backed by observed or owner-recorded execution evidence.

### AL631.CRCA.05 — Classify the relation between each input and the target

**Purpose:** Classify the relation between each input and the target.

**Inputs:** AL-144 typed dependency edges, control-flow records, EpisodeSCM, DecisionRecord, CauseRoleAssessment; AL-615 use states; AL-631 derivation records.

**Operations:** Classify each relation independently as temporal precedence, availability, retrieval, data dependency, control dependency, state dependency, resource dependency, permission dependency, normative reason, statistical association, model-predicted influence, causal candidate or intervention-supported computational influence. Preserve exact owner semantics and identify whether the relation is observed, inferred, modeled or unknown.

**Output:** Typed input-to-target relation matrix.

**Failure and recovery:** A dependency edge, sequence position, citation, correlation or normative reason alone does not establish actual causal contribution.

**Verification obligation:** The assessment never collapses all relations into a generic causal edge.

### AL631.CRCA.06 — Check the causal model and its identification boundary

**Purpose:** Check the causal model and its identification boundary.

**Inputs:** AL-144 EpisodeSCM and causal-edge evidence for internal computation; AL-522/532/564 only for represented-world causal claims; AL-435/107 epistemic and uncertainty assessments; AL-626 independence findings.

**Operations:** Pin model variables, structural functions, endogenous/exogenous partition, background context, version, assumptions, omitted variables, feedback/cycles and query identifiability. Separate deterministic program semantics, observed execution dependency, causal model assumptions and external scientific mechanism. Check whether the target causal query is identifiable under the declared model and evidence.

**Output:** Causal-model admissibility and identification assessment.

**Failure and recovery:** Unknown mechanism, uninstrumented hidden state, confounding, cyclic model without valid unfolding, or unidentifiable query yields MODEL_LIMITED or NOT_IDENTIFIABLE.

**Verification obligation:** Every causal attribution states which model and assumptions make the claim meaningful.

### AL631.CRCA.07 — Assess necessity relative to explicit alternatives

**Purpose:** Assess necessity relative to explicit alternatives.

**Inputs:** AL-144 AL144-17 CauseRoleAssessment, AL144-15/16 intervention/counterfactual evidence; AL-599 formal evidence admission where proof claims are made.

**Operations:** For each candidate factor, define the exact target outcome and a removal/replacement intervention. Specify held-fixed background, allowed dependencies, alternative sufficient routes, branch and environment. Evaluate whether the target would fail or change under the declared model and admissible counterfactual. Record the witness change and model scope.

**Output:** Candidate-specific necessity assessment with counterfactual witness reference.

**Failure and recovery:** A missing or invalid counterfactual basis yields NECESSITY_UNKNOWN. Do not call a factor necessary merely because it appears in the slice.

**Verification obligation:** Necessity is reported only relative to the exact model, context, target and tested alternatives.

### AL631.CRCA.08 — Assess sufficiency as a set, not as a single-feature score

**Purpose:** Assess sufficiency as a set, not as a single-feature score.

**Inputs:** AL-144 AL144-17 minimal sufficient cause set, EpisodeSCM, structural functions and background assumptions; AL-442 argument/inference semantics where relevant.

**Operations:** For each proposed set, state the target, background conditions, model equations/rules and completeness boundary. Verify whether the set plus declared background entails or produces the target under the model. Search for missing preconditions, interacting factors, blockers and alternative sufficient sets. Distinguish minimality relative to a model from global or real-world sufficiency.

**Output:** Model-relative sufficient-set assessment and omitted-condition ledger.

**Failure and recovery:** Unknown exogenous factors, incomplete equations or unbounded environment yield SUFFICIENCY_UNRESOLVED. No universal sufficiency claim is inferred.

**Verification obligation:** Sufficiency always names the set, background and model under which it holds.

### AL631.CRCA.09 — Test overdetermination, redundancy and interacting causes

**Purpose:** Test overdetermination, redundancy and interacting causes.

**Inputs:** AL-144 causal model, alternative sufficient sets and intervention records; AL-522 causal dossier for external phenomena; AL-626 verifier independence and AL-640 common-mode evidence where relevant.

**Operations:** Inspect backup paths, redundant inputs, multiple sufficient causes, preemption, masking, interaction, shared upstream dependencies and common-mode failures. Evaluate whether removing one candidate leaves the outcome unchanged because another route remains. Distinguish no counterfactual dependence from no actual causal contribution where the model supports that distinction.

**Output:** Alternative-route and overdetermination assessment.

**Failure and recovery:** If the model cannot distinguish redundancy from non-causation, retain MULTIPLE_PLAUSIBLE_ROUTES or NOT_IDENTIFIABLE.

**Verification obligation:** No single factor is declared irrelevant solely because another sufficient route masks its removal.

### AL631.CRCA.10 — Evaluate controlled variants and counterfactual evidence

**Purpose:** Evaluate controlled variants and counterfactual evidence.

**Inputs:** AL-144 InterventionRecord, CounterfactualRecord, replay and sandbox references; AL-130 execution/replay trace; AL-626 independence; AL-071/624/575/586 authorization boundaries.

**Operations:** Inspect existing authorized variants or recorded simulations only. Verify baseline identity, changed variables, held-fixed set, environment, tool/rule versions, side effects, determinism and replay class. Distinguish actual controlled execution, deterministic replay, model simulation, symbolic derivation and unexecuted hypothetical. Do not initiate interventions or experiments.

**Output:** Counterfactual/variant evidence admissibility report.

**Failure and recovery:** Unapproved, unsafe, non-isolated or irreproducible intervention is NOT_ADMISSIBLE. This profile never executes a variant.

**Verification obligation:** Every counterfactual claim identifies whether it was observed, executed, simulated, derived or merely proposed.

### AL631.CRCA.11 — Map causal contribution to each output clause and decision

**Purpose:** Map causal contribution to each output clause and decision.

**Inputs:** AL-631.35/43 answer support and process explanation; AL-144 DecisionExplanation and decision provenance; AL-607 span attribution; AL-613 claim trajectory; AL-072 decision trace.

**Operations:** For each material clause, map exact operation, input revision, IUR state, execution slice, causal relation, evidence, uncertainty and temporal applicability. For decisions, separate actual criteria and control predicates from retrospective rationale and normative justification. Mark clauses with support but no demonstrated causal contribution distinctly from clauses whose production depended on the input.

**Output:** Clause-to-input causal contribution matrix and decision-basis crosswalk.

**Failure and recovery:** A source can support the truth of a sentence without having caused its generation; a causal input can affect generation without establishing the sentence's truth. Preserve both axes.

**Verification obligation:** The explanation distinguishes why the system produced a statement from why the statement is true.

### AL631.CRCA.12 — Assess robustness, sensitivity and first causal divergence

**Purpose:** Assess robustness, sensitivity and first causal divergence.

**Inputs:** AL-144 AL144-21 ExplanationRobustnessReport, replay and divergence records; AL-130 trace; AL-636 historical cutoff; AL-600 revision impact; AL-443 belief revision.

**Operations:** Compare only compatible episodes, exact model versions and declared environments. Inspect controlled variants, repeated traces, alternative branches, parameter sensitivity, changed premises and first divergence. Record whether the attribution survives small irrelevant changes, and whether changes in a premise alter the output, confidence, branch, timing or no outcome.

**Output:** Robustness/sensitivity report with first-divergence witness.

**Failure and recovery:** Non-comparable episodes, incomplete traces or changed model versions yield INCOMPARABLE/PARTIAL. Do not average across incompatible runtime states.

**Verification obligation:** Robustness claims are limited to the tested variants and cannot be generalized from one trace.

### AL631.CRCA.13 — Preserve temporal and epistemic history of causal evidence

**Purpose:** Preserve temporal and epistemic history of causal evidence.

**Inputs:** AL-636-TUB, AL-636 temporal semantics, AL-600 historical reconstruction, AL-435/443 claim revision, AL-130 event history and AL-615 exact input binding.

**Operations:** Pin what was valid, system-known, context-available and operation-consumed at the original cutoff. Identify later trace repairs, claim revisions, model changes, counterfactual analyses and owner dispositions. Reconstruct the historical attribution without backdating later evidence; report current reassessment separately.

**Output:** Historical causal-attribution view and revision delta.

**Failure and recovery:** Non-atomic snapshots, late-arriving records or incomparable cutoffs yield PARTIAL/INCOMPARABLE. Never overwrite the original operation's epistemic state.

**Verification obligation:** A later causal explanation cannot be represented as the explanation the system actually had at the earlier time.

### AL631.CRCA.14 — Issue bounded causal attribution closure and owner routing

**Purpose:** Issue bounded causal attribution closure and owner routing.

**Inputs:** All preceding procedures; AL-631.27/34/35/43; AL-637 explanation assurance; AL-602 verification receipts; AL-626 producer/verifier independence.

**Operations:** Produce a read-only result for each clause and candidate input: actual use state, observed dependency, causal status, necessity/sufficiency status, counterfactual class, temporal/epistemic cutoff, uncertainty, missing evidence, owner and required next evidence. Preserve separate conclusion ceilings for computational production, represented-world truth and normative justification.

**Output:** Causal Reasoning Attribution Closure (CRAC) report with owner-native references.

**Failure and recovery:** Any missing mandatory identity, IUR, execution trace, model, counterfactual basis or verifier independence blocks COMPLETE; partial results retain all known evidence and gaps.

**Verification obligation:** An independent reviewer can reconstruct why a clause was produced without confusing that with why it is true or normatively justified.

## 7. Normative invariants

This profile defines **108 normative invariants across nine groups**.

- **CRCA-INV-001 (identity-and-scope):** Every causal-attribution assessment pins exact output artifact, clause, operation, branch, trace and revisions.
- **CRCA-INV-002 (identity-and-scope):** Task identity is not substituted for operation identity.
- **CRCA-INV-003 (identity-and-scope):** Sibling branch inputs never cross into the target branch without owner-governed correspondence.
- **CRCA-INV-004 (identity-and-scope):** The target question declares whether it concerns internal computation, represented-world causation, normative reason or a combination.
- **CRCA-INV-005 (identity-and-scope):** Computational production and represented-world truth remain separate explanatory targets.
- **CRCA-INV-006 (identity-and-scope):** Every historical assessment declares world-valid, system-known and operation cutoffs where relevant.
- **CRCA-INV-007 (identity-and-scope):** Missing target identity or cutoff remains unresolved; no present-time default is permitted.
- **CRCA-INV-008 (identity-and-scope):** Every source alias is resolved to exact canonical owner and revision.
- **CRCA-INV-009 (identity-and-scope):** The assessment purpose and intended consumer are pinned.
- **CRCA-INV-010 (identity-and-scope):** Material output spans preserve negation, modality, quantifiers, units and temporal scope.
- **CRCA-INV-011 (identity-and-scope):** The assessed model and environment revisions are explicit.
- **CRCA-INV-012 (identity-and-scope):** Assessment scope cannot silently expand to unobserved latent cognition.
- **CRCA-INV-013 (actual-use-and-lineage):** Context availability does not prove operation consumption.
- **CRCA-INV-014 (actual-use-and-lineage):** Citation does not prove source inspection or premise use.
- **CRCA-INV-015 (actual-use-and-lineage):** Inspection does not prove selection, admission or causal contribution.
- **CRCA-INV-016 (actual-use-and-lineage):** Rejected and excluded inputs are not represented as supporting premises.
- **CRCA-INV-017 (actual-use-and-lineage):** Every claimed consumed premise binds to exact AL-615 IUR and operation receipt.
- **CRCA-INV-018 (actual-use-and-lineage):** Every dynamic dependency binds to exact AL-144 event and value versions.
- **CRCA-INV-019 (actual-use-and-lineage):** Static and dynamic slices remain distinct.
- **CRCA-INV-020 (actual-use-and-lineage):** Trace gaps remain explicit and bound the conclusion.
- **CRCA-INV-021 (actual-use-and-lineage):** Data, control, state, call, resource and permission dependencies remain typed.
- **CRCA-INV-022 (actual-use-and-lineage):** A transformation preserves exact source, operation, rule and output identity.
- **CRCA-INV-023 (actual-use-and-lineage):** A tool result is not assumed to be a premise merely because it appears in context.
- **CRCA-INV-024 (actual-use-and-lineage):** Unknown input use remains unknown.
- **CRCA-INV-025 (causal-semantics):** Temporal order alone does not establish causal influence.
- **CRCA-INV-026 (causal-semantics):** A dependency edge alone does not establish an actual cause without declared semantics.
- **CRCA-INV-027 (causal-semantics):** A citation or provenance edge is not a causal edge.
- **CRCA-INV-028 (causal-semantics):** Normative justification is not computational causation.
- **CRCA-INV-029 (causal-semantics):** Statistical association is not actual causal contribution.
- **CRCA-INV-030 (causal-semantics):** A dynamic slice establishes a trace-bounded dependency path, not necessity or sufficiency.
- **CRCA-INV-031 (causal-semantics):** A static slice describes potential reachability, not actual execution.
- **CRCA-INV-032 (causal-semantics):** Observed execution edges and model-inferred causal edges are distinguished.
- **CRCA-INV-033 (causal-semantics):** Causal claims pin the exact model, assumptions, context and target.
- **CRCA-INV-034 (causal-semantics):** Unknown variables are not silently fixed or discarded.
- **CRCA-INV-035 (causal-semantics):** Causal direction and edge type survive transformations.
- **CRCA-INV-036 (causal-semantics):** External-world causal claims remain under AL-522/532/564; this profile does not create them.
- **CRCA-INV-037 (necessity-and-sufficiency):** Necessity is evaluated against an explicit target, model and background context.
- **CRCA-INV-038 (necessity-and-sufficiency):** Sufficiency is evaluated for an explicit set and declared background.
- **CRCA-INV-039 (necessity-and-sufficiency):** Necessary and sufficient are not synonyms and are assessed independently.
- **CRCA-INV-040 (necessity-and-sufficiency):** A factor may contribute without being necessary or sufficient alone.
- **CRCA-INV-041 (necessity-and-sufficiency):** A minimal sufficient set is model-relative and context-bound.
- **CRCA-INV-042 (necessity-and-sufficiency):** Alternative sufficient routes and overdetermination are explicitly considered.
- **CRCA-INV-043 (necessity-and-sufficiency):** Absence of counterfactual dependence alone does not establish absence of actual contribution.
- **CRCA-INV-044 (necessity-and-sufficiency):** Removal/replacement interventions state all changed and held-fixed variables.
- **CRCA-INV-045 (necessity-and-sufficiency):** Invalid or unidentified counterfactuals cannot discharge necessity obligations.
- **CRCA-INV-046 (necessity-and-sufficiency):** Unknown exogenous factors bound sufficiency conclusions.
- **CRCA-INV-047 (necessity-and-sufficiency):** No single cause is forced where multiple sufficient routes remain.
- **CRCA-INV-048 (necessity-and-sufficiency):** No global necessity or sufficiency is claimed from a single episode.
- **CRCA-INV-049 (counterfactual-and-variant):** Observed intervention, authorized experiment, replay, simulation, symbolic derivation and unexecuted hypothetical are distinct.
- **CRCA-INV-050 (counterfactual-and-variant):** Every variant pins its factual baseline and exact model revision.
- **CRCA-INV-051 (counterfactual-and-variant):** Held-fixed assumptions and all changed variables are recorded.
- **CRCA-INV-052 (counterfactual-and-variant):** A failed isolation invalidates a clean intervention claim.
- **CRCA-INV-053 (counterfactual-and-variant):** Replay class and environment identity are preserved.
- **CRCA-INV-054 (counterfactual-and-variant):** Non-deterministic replay is not called exact.
- **CRCA-INV-055 (counterfactual-and-variant):** Unsafe or unauthorized interventions are never executed by this assurance profile.
- **CRCA-INV-056 (counterfactual-and-variant):** Counterfactual outputs are not represented as observed historical facts.
- **CRCA-INV-057 (counterfactual-and-variant):** Side effects and interference are part of intervention admissibility.
- **CRCA-INV-058 (counterfactual-and-variant):** Simulation does not become independent empirical confirmation.
- **CRCA-INV-059 (counterfactual-and-variant):** Counterfactual witnesses retain uncertainty and model limitations.
- **CRCA-INV-060 (counterfactual-and-variant):** No assessment automatically initiates an experiment or intervention.
- **CRCA-INV-061 (answer-and-decision):** Each material output clause has a clause-to-input causal contribution assessment or an explicit uncovered status.
- **CRCA-INV-062 (answer-and-decision):** Truth support and production causation are separate dimensions.
- **CRCA-INV-063 (answer-and-decision):** A source can support a sentence without having caused its generation.
- **CRCA-INV-064 (answer-and-decision):** An input can cause a branch or wording without establishing the proposition's truth.
- **CRCA-INV-065 (answer-and-decision):** Decision criteria actually used are distinguished from retrospective rationales.
- **CRCA-INV-066 (answer-and-decision):** Normative justification and technical causal contribution remain separate.
- **CRCA-INV-067 (answer-and-decision):** Generated connective text is not presented as an observed reasoning step.
- **CRCA-INV-068 (answer-and-decision):** Conclusion modality cannot exceed the weakest mandatory premise.
- **CRCA-INV-069 (answer-and-decision):** Answer-span and decision records retain exact operation references.
- **CRCA-INV-070 (answer-and-decision):** Clause-level uncertainty and scope limits survive audience adaptation.
- **CRCA-INV-071 (answer-and-decision):** A decision's actual knowledge snapshot is pinned independently from later explanation.
- **CRCA-INV-072 (answer-and-decision):** No causal report implies optimality, correctness or inevitability.
- **CRCA-INV-073 (temporal-and-revision):** Historical attribution uses the exact operation cutoff and historical owner revisions.
- **CRCA-INV-074 (temporal-and-revision):** Later claim revisions are not backdated into the original operation state.
- **CRCA-INV-075 (temporal-and-revision):** Later instrumentation repairs preserve the original trace gap and repair time.
- **CRCA-INV-076 (temporal-and-revision):** Source acquisition time is distinct from source event/valid time.
- **CRCA-INV-077 (temporal-and-revision):** Model and environment changes prevent unqualified episode comparison.
- **CRCA-INV-078 (temporal-and-revision):** Non-atomic owner snapshots are reported partial or incomparable.
- **CRCA-INV-079 (temporal-and-revision):** Current epistemic status is not substituted for historical status.
- **CRCA-INV-080 (temporal-and-revision):** Retractions and supersessions propagate as later revisions without erasing history.
- **CRCA-INV-081 (temporal-and-revision):** The original trace is immutable under retrospective assessment.
- **CRCA-INV-082 (temporal-and-revision):** Every historical-to-current difference identifies the relevant temporal dimension.
- **CRCA-INV-083 (temporal-and-revision):** A late-arriving record cannot be claimed as an original premise without use evidence.
- **CRCA-INV-084 (temporal-and-revision):** AL-636-TUB remains canonical for temporal-use boundary semantics.
- **CRCA-INV-085 (robustness-and-independence):** Robustness claims use predeclared variants and comparable episode criteria.
- **CRCA-INV-086 (robustness-and-independence):** Repeated episodes sharing a source are not independent replications.
- **CRCA-INV-087 (robustness-and-independence):** Producer/verifier independence is assessed under AL-626 and AL-599.
- **CRCA-INV-088 (robustness-and-independence):** Shared parser, model, instrumentation, data and clock dependencies are disclosed.
- **CRCA-INV-089 (robustness-and-independence):** One episode cannot establish broad mechanism invariance.
- **CRCA-INV-090 (robustness-and-independence):** Alternative causal routes and masking are retained.
- **CRCA-INV-091 (robustness-and-independence):** Sensitivity is reported separately for output content, branch, confidence and timing.
- **CRCA-INV-092 (robustness-and-independence):** First divergence is based on causal/event lineage, not timestamps alone.
- **CRCA-INV-093 (robustness-and-independence):** Small sample and incomplete trace states bound conclusions.
- **CRCA-INV-094 (robustness-and-independence):** Common-mode failure can invalidate apparent corroboration.
- **CRCA-INV-095 (robustness-and-independence):** Uncertainty is not hidden in a single attribution score.
- **CRCA-INV-096 (robustness-and-independence):** No generic feature-importance score is treated as causal proof.
- **CRCA-INV-097 (closure-and-governance):** The assessment is read-only and has no canonical mutation authority.
- **CRCA-INV-098 (closure-and-governance):** No new causal graph, execution trace, evidence store, claim registry or memory is introduced.
- **CRCA-INV-099 (closure-and-governance):** Every owner gap is routed to its canonical owner with exact evidence references.
- **CRCA-INV-100 (closure-and-governance):** Missing mandatory evidence blocks COMPLETE.
- **CRCA-INV-101 (closure-and-governance):** Completeness is a vector and cannot hide a missing mandatory dimension.
- **CRCA-INV-102 (closure-and-governance):** Formal proof claims require AL-599 admission and exact revision binding.
- **CRCA-INV-103 (closure-and-governance):** Assessment receipts do not authorize interventions, decisions or actions.
- **CRCA-INV-104 (closure-and-governance):** Privacy, access, licensing and retention constraints apply to every projection.
- **CRCA-INV-105 (closure-and-governance):** Owner disagreement remains CONFLICTED until canonical adjudication.
- **CRCA-INV-106 (closure-and-governance):** All projections are assessment-local and read-only.
- **CRCA-INV-107 (closure-and-governance):** Validation scenarios remain NOT_STARTED until separately authorized and executed.
- **CRCA-INV-108 (closure-and-governance):** L1 documentation does not imply runtime capability.

## 8. Read-only projections

1. **CausalAttributionTargetManifest.**
2. **AtomicOutputClauseInventory.**
3. **OperationInputUseMatrix.**
4. **ClauseSpecificDynamicExecutionSlice.**
5. **TypedInputToTargetRelationMatrix.**
6. **CausalModelAndIdentificationBoundary.**
7. **CandidateNecessityAssessment.**
8. **ModelRelativeSufficientSetAssessment.**
9. **AlternativeRouteAndOverdeterminationMap.**
10. **CounterfactualVariantAdmissibility.**
11. **ClauseToInputCausalContributionMatrix.**
12. **DecisionBasisAndRetrospectiveRationaleCrosswalk.**
13. **CausalRobustnessAndSensitivityReport.**
14. **HistoricalCausalAttributionCutoffView.**
15. **TraceAndModelEvidenceCoverageVector.**
16. **ProducerVerifierIndependenceMap.**
17. **OwnerGapAndUnresolvedFrontier.**
18. **CausalReasoningAttributionClosure.**

Each projection is assessment-local, version-pinned and read-only. It is not a new canonical data store or graph.

## 9. Result vocabulary and conclusion ceilings

Per candidate input and output clause, preserve independent statuses:
- operation use: `AVAILABLE`, `INSPECTED`, `SELECTED`, `ADMITTED`, `USED_AS_PREMISE`, `USED_AS_CONSTRAINT`, `TRANSFORMED`, `REJECTED`, `EXCLUDED`, `USE_UNKNOWN`;
- execution relation: `OBSERVED_DATA_DEPENDENCY`, `OBSERVED_CONTROL_DEPENDENCY`, `OBSERVED_STATE_DEPENDENCY`, `OBSERVED_RESOURCE_DEPENDENCY`, `MODEL_INFERRED_CAUSAL_CANDIDATE`, `INTERVENTION_SUPPORTED`, `NOT_ON_OBSERVED_SLICE`, `TRACE_INCOMPLETE`;
- causal role: `NECESSARY_MODEL_RELATIVE`, `SUFFICIENT_SET_MEMBER_MODEL_RELATIVE`, `CONTRIBUTORY`, `REDUNDANT_OR_MASKED`, `NOT_CAUSALLY_SUPPORTED`, `NOT_IDENTIFIABLE`, `UNKNOWN`;
- counterfactual evidence: `OBSERVED_INTERVENTION`, `AUTHORIZED_EXPERIMENT`, `DETERMINISTIC_REPLAY`, `SIMULATED`, `SYMBOLICALLY_DERIVED`, `UNEXECUTED_HYPOTHETICAL`, `NOT_ADMISSIBLE`;
- clause closure: `PRODUCTION_CAUSE_SUPPORTED`, `TRUTH_SUPPORT_SUPPORTED`, `NORMATIVE_JUSTIFICATION_SUPPORTED`, `MULTI_AXIS_PARTIAL`, `UNSUPPORTED`, `PARTIAL`, `CONFLICTED`, `UNVERIFIABLE`, `BLOCKED`.

These are assessment mappings only. They do not replace AL-615 IUR, AL-144 cause-role statuses, AL-637 explanation findings, or any canonical epistemic status. Mappings must be directional, versioned and non-strengthening.

A COMPLETE production-cause finding does not establish proposition truth. A COMPLETE truth-support finding does not establish that the source caused generation. A COMPLETE computational attribution does not establish normative legitimacy, optimality, inevitability, moral correctness or action authorization.

## 10. Failure semantics

A causal attribution is BLOCKED or downgraded when mandatory operation identity, exact input-use evidence, execution trace, model revision, target clause, temporal cutoff or owner disposition is missing or incompatible. Partial findings preserve the known evidence and unresolved frontier.

The assessment must not:
- run an intervention, sandbox, replay or experiment;
- change a canonical causal graph, belief, memory, World Model, answer, decision or action;
- infer actual use from a citation, context membership or output similarity;
- infer causation from a timestamp, dependency edge, statistical correlation or feature-importance score alone;
- treat an input's presence on a dynamic slice as proof of necessity or sufficiency;
- treat a counterfactual simulation as observed history;
- infer private thoughts, intentions or latent states that were not captured;
- use later evidence to rewrite the historical operation's input set;
- resolve conflicting owner records by local confidence scoring;
- issue an authorization, safety certification or action token.

## 11. Integration with AL-631, AL-636-TUB and AL-637

AL631.CRCA.01–14 specialize the existing AL-631.35 final-answer derivation closure and AL-631.43 process-explanation assurance for the exact cross-owner causal attribution path. They do not replace either procedure.

AL-636-TUB supplies the historical distinction among world validity, system-known state, context availability, operation consumption, output support and decision consumption. AL-615 supplies the actual operation-use records. AL-144 supplies the computation causal model and candidate causal roles. AL-130 supplies captured execution history. AL-607 supplies source/output span attribution. AL-613 supplies claim trajectory. AL-637 applies when a clause makes a scientific or represented-world causal claim. AL-626/599/602 constrain verification independence and evidence admission.

**Integration equation:**

`Clause-specific causal attribution = exact output span + exact operation-use receipt + observed execution slice + model-relative causal role + counterfactual/alternative-route boundary + historical cutoff + independent evidence/owner closure.`

No term can be inferred from another term.

## 12. Maturity and explicit non-claims

L1 documentary assurance only. No causal inference engine, structural causal model runtime, instrumentation, trace repair, counterfactual executor, sandbox, replay, intervention, verifier, database, schema, API or runtime capability is implemented by this profile.

The companion validation plan contains 72 prospective scenarios CRCA-001…CRCA-072, all NOT_STARTED. No tests, CI, GitHub Actions, builds, database writes, migrations, replay execution, owner API mutations, interventions, experiments, memory writes, claim promotion, decisions or actions are authorized or performed.

## 13. Research basis and limitations

- Halpern–Pearl actual-causation literature shows why actual causation cannot be read from a graph edge alone and why counterfactual assessment needs explicit structural context and contingency assumptions: https://www.ijcai.org/Proceedings/2018/0239.pdf
- The Stanford Encyclopedia of Philosophy overview distinguishes causal structure from actual causation and discusses the limitations of simple counterfactual dependence, including overdetermination: https://plato.stanford.edu/entries/causal-models/
- Beckers' *Causal Explanations and XAI* formalizes sufficient and counterfactual explanations and emphasizes that explanatory requirements depend on the intended question and use: https://proceedings.mlr.press/v177/beckers22a.html

These sources motivate distinctions and test obligations. They do not establish that IThink has a functioning causal inference or counterfactual runtime.
