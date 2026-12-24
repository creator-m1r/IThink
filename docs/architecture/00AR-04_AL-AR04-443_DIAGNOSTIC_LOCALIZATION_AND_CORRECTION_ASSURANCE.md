# AL443-DLCA-001 — Diagnostic localization and correction assurance

**Parent owner:** AL-AR04-443 — Belief Revision, Contradiction Resolution and Knowledge-State Coherence  
**Maturity:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Architecture:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.  
**Authority:** read-only diagnostic assurance and owner routing; no correction or recovery authority.

## 1. Purpose and accepted gap

The repository already specifies the substantive mechanisms:
- AL-435.32 classifies errors and localizes the first divergence; AL-435 owns the epistemic self-model and learning-from-error records.
- AL-443.06–.10 classifies conflicts, diagnoses minimal inconsistent subsets, traces assumptions/justifications and constructs dependency closure; AL-443 owns belief revision and knowledge-state coherence.
- AL-640 assesses error-detection coverage, signal provenance, observability, false negatives, diagnostic independence and latency. It does not own substantive diagnosis or correction.
- AL-600 coordinates cross-owner revision, dependency impact, minimum sufficient revalidation scope and historical consistency.
- AL-144 owns the internal computation causal model, typed execution dependencies, dynamic slices and counterfactual/intervention evidence.
- AL-130 owns cognitive trace, provenance and replay records; AL-615 owns operation-specific input-use receipts.
- AL631-CRCA composes exact answer-clause causal attribution without duplicating AL-144.
- AL-641 assesses recovery strategy, reversibility, compensation, replay/retry boundaries and post-recovery integrity.
- AL-413 owns durable knowledge governance; AL-588 owns governed learning admission; AL-575/586 retain action authority.

**Accepted gap:** an explicit cross-owner assurance contract for the evidential quality of *fault localization*. A detected symptom, contradiction, failed invariant, first observed divergence, causal factor and confirmed root cause are different conclusions. Existing owner procedures provide the constituent records, but no single profile requires a diagnostic reviewer to demonstrate: (a) a valid detection opportunity, (b) exact identity and temporal scope, (c) a traceable causal/dependency slice, (d) competing fault diagnoses and discriminating evidence, (e) a bounded localization level, (f) the evidence-based affected-knowledge footprint, and (g) a minimal correction proposal whose collateral impact and postconditions are explicit.

This profile composes existing owners; it is not a new error detector, diagnosis engine, root-cause engine, revision operator, dependency graph, repair system, recovery controller or learner.

## 2. Scope: the diagnostic ladder

The following states are not interchangeable:

1. **ANOMALY** — an observation differs from a declared baseline or expectation.
2. **SYMPTOM** — an observed manifestation associated with a possible failure.
3. **ERROR** — an operation/result violates a declared rule, type, contract or invariant.
4. **FAULT CANDIDATE** — a component, premise, source, rule, transformation or state may be defective.
5. **FIRST OBSERVED DIVERGENCE** — earliest evidenced point where expected and actual behavior differ; earlier unobserved history remains unknown.
6. **CAUSAL FACTOR SUPPORTED** — admissible evidence supports a contribution to the failure under a declared model.
7. **ROOT CAUSE CONFIRMED** — competing alternatives have been sufficiently discriminated under the relevant owner policy and evidence requirements.
8. **CORRECTION VERIFIED** — an authorized correction has been executed by its canonical owner and all required postconditions have admissible evidence.

A case may stop at any level. It is valid to conclude that an error was detected but its cause is unknown. A single event may have multiple contributing causes. Root cause is not necessarily the earliest timestamp, most upstream node, most salient symptom or single component.

## 3. Canonical ownership and non-duplication

| Concern | Canonical owner | DLCA role |
|---|---|---|
| Epistemic self-state, error taxonomy and first divergence | AL-435 | Consumes error/knowledge-gap and metacognitive records. |
| Conflict diagnosis, minimal inconsistent subsets, revision candidates and coherence | AL-443 | Owns diagnostic/revision semantics; DLCA adds evidence closure, not a second diagnosis engine. |
| Detection opportunity, coverage, observability, false-negative and detector independence | AL-640 | Consumes detection assurance and coverage limitations. |
| Cross-owner dependency impact and minimum revalidation scope | AL-600 | Consumes canonical impact closure and owner acknowledgements. |
| Internal computation causal model and execution dependencies | AL-144 | Consumes typed causal/dependency evidence and model limits. |
| Trace, provenance and replay | AL-130 | Consumes exact operation and trace references. |
| Operation input-use receipts | AL-615 | Distinguishes availability, inspection, selection, admission, actual use and rejection. |
| Clause-level causal attribution | AL631-CRCA | Consumes exact clause-to-operation causal attribution where an answer/decision is the failed output. |
| Recovery strategy, reversibility and compensation | AL-641 | Consumes recovery assurance; no recovery execution. |
| Semantic interpretation and typed identity | AL-103/436/120 and canonical entity owners | Resolves meaning, identity, units and type; DLCA cannot decide them locally. |
| Scientific/real-world causal adjudication | AL-429 and causal knowledge owners | Retains empirical and represented-world causal authority. |
| Formal proof admission and independent verification | AL-599/602/626 | Supplies exact proof/verification/independence receipts. |
| Durable knowledge promotion and learning | AL-413/588 | Retains all durable acceptance and learning authority. |
| Action authorization and execution | AL-575/586 | No authority is transferred to DLCA. |

DLCA creates no second diagnostic register, fault tree, causal graph, event ledger, source/evidence store, dependency index, knowledge base, memory, revision operator, replay system, repair engine, rollback manager, experiment executor, verifier service or autonomous agent.

## 4. Core semantic distinctions

- Detection is not diagnosis; diagnosis is not causal attribution; causal attribution is not proof of a unique root cause.
- First observed divergence is not necessarily the first causal fault.
- A minimal inconsistent subset is not automatically a minimal fault diagnosis unless the conflict universe, component assumptions and semantics are explicit.
- A minimal diagnosis is relative to the modeled candidate universe; bounded search cannot establish completeness.
- A fault candidate can explain symptoms without being uniquely identifiable.
- Several faults may interact, share a common cause, mask each other or produce redundant sufficient routes.
- An absent signal may mean no fault, no detector, no observation, loss, filtering, latency, or operation outside the detector's validated envelope.
- A dynamic execution dependency does not alone establish necessity, sufficiency or unique causation.
- A causal factor in a represented-world scientific explanation is distinct from a fault in IThink's internal computation.
- A correction proposal is not an approved revision; an approved revision is not an executed correction; an executed correction is not verified until postconditions are evidenced.
- Local reversibility does not imply reversibility of external consequences.
- A lesson extracted from an incident remains a candidate until AL-588 and canonical governance admit it.

## 5. Assessment object and required inputs

A diagnostic assessment pins:
- exact case, failed expectation, invariant/contract, symptom and output/decision revision;
- operation, branch, cycle, trace, environment, tool, model and configuration revisions;
- AL-640 detection opportunity, detector applicability, signal lineage, coverage and known blind spots;
- AL-435 epistemic claim/error/knowledge-gap references and first-divergence record;
- AL-443 conflict case, MIS/MCS or alternative diagnosis references, policy and state snapshot;
- AL-144 ExecutionEpisode, ExecutionEvent, ValueVersion, DependencyEdge, causal model and intervention/counterfactual evidence where available;
- AL-130 trace/provenance and AL-615 exact operation input-use receipts;
- AL631-CRCA clause-level report where the failed output is a generated answer or decision explanation;
- AL-600 dependency closure, impact classification, owner snapshots and revalidation acknowledgements;
- AL-641 recovery strategy/reversibility assessment where correction has recovery or side-effect implications;
- AL-599/602/626 proof, verification and independence receipts where invoked;
- source, evidence, claim and rule exact revisions; temporal cutoffs; privacy/access/license/retention restrictions;
- the intended localization level and what evidence would be sufficient to advance it.

No missing owner field may be reconstructed from narrative text or a current mutable value.

## 6. Twelve detailed procedures

### AL443.DLCA.01 — Freeze the diagnostic target and failure boundary

**Purpose:** Freeze the diagnostic target and failure boundary.

**Inputs:** Exact affected claim/operation/decision/artifact revisions; AL-640 detection assessment; AL-435 epistemic state; AL-443 conflict/revision case; AL-636 temporal cutoffs; AL-130 trace and AL-144 episode references.

**Operations:** Declare the exact failed expectation, observed symptom, affected context/branch, temporal interval, expected invariant, detection event and diagnostic purpose. Separate one failed output from a persistent defect class. Pin all source revisions, owner snapshots, execution/environment versions and cutoff times. Record whether the question concerns data, interpretation, inference, model, memory, tool, governance or external observation.

**Output:** Immutable diagnostic target manifest and declared failure boundary.

**Failure and recovery:** Missing target, expectation, operation or comparable baseline yields SCOPE_UNRESOLVED; do not infer scope from a narrative incident summary.

**Verification obligation:** An independent reviewer can identify exactly what failed, where, when, under which expected invariant and what remains outside scope.

### AL443.DLCA.02 — Separate anomaly, symptom, error, fault, cause and consequence

**Purpose:** Separate anomaly, symptom, error, fault, cause and consequence.

**Inputs:** AL-640 detection semantics; AL-435.32 error taxonomy; AL-443 conflict taxonomy; AL-631.13/.33/.73 integrity and discrepancy procedures.

**Operations:** Classify the reported signal as anomaly, symptom, observed error, failed invariant, suspected fault, confirmed defect, causal factor, root-cause candidate, downstream consequence or unknown. Preserve multiple simultaneous classes and causal direction. Distinguish an incorrect proposition from an incorrect acceptance status, missing evidence, unsupported derivation, invalid operation or bad communication. A signal may be real while its initial interpretation is wrong.

**Output:** Typed diagnostic event classification with evidence links.

**Failure and recovery:** A detector alert alone cannot establish fault; no alert cannot establish absence of error. Ambiguous class remains MULTIPLE/UNKNOWN.

**Verification obligation:** The diagnostic chain never treats a symptom, detection result or consequence as an established root cause.

### AL443.DLCA.03 — Verify detection opportunity and signal admissibility

**Purpose:** Verify detection opportunity and signal admissibility.

**Inputs:** AL-640.01–.08 detection opportunity, signal provenance, coverage, false-negative and observability findings; AL-130 trace completeness; AL-626 independence.

**Operations:** Establish whether the relevant transition was observable, the detector was applicable and within its validated envelope, signal acquisition was complete, clocks/identities were aligned, and evidence was retained. Identify missingness, filtering, delay, blind spots, common-mode dependencies and detector calibration limits. Keep negative evidence bounded by actual coverage.

**Output:** Detection-evidence admissibility and observability vector.

**Failure and recovery:** Missing detector coverage, instrumentation or applicability yields NOT_OBSERVED/UNASSESSED, never PASS. Correlated detectors are not independent confirmation.

**Verification obligation:** Every diagnostic hypothesis is grounded in an admissible detection opportunity or explicitly marked as inferred from incomplete evidence.

### AL443.DLCA.04 — Resolve canonical identity, semantics and first divergence candidates

**Purpose:** Resolve canonical identity, semantics and first divergence candidates.

**Inputs:** AL-435.03/.19/.32 semantic fingerprint and inference audit; AL-103/436 meaning; AL-120 typed constraints; AL-130 trace; AL-631 procedure integrity.

**Operations:** Compare expected and actual transitions at proposition, entity, source, rule, operation, value, state, time, branch and contract level. Locate the earliest evidenced divergence between expected and observed behavior, but preserve all earlier unobserved intervals. Distinguish first observed divergence from true first causal fault. Check identity merges/splits, units, scope, polarity, modality, quantifiers and transformations.

**Output:** Versioned divergence candidate set and semantic comparison report.

**Failure and recovery:** If the actual first divergence predates instrumentation or evidence is incomplete, report FIRST_OBSERVED_DIVERGENCE and UNKNOWN_EARLIER_REGION; never claim root cause.

**Verification obligation:** The candidate location is reproducible and does not confuse first detection with origin.

### AL443.DLCA.05 — Reconstruct the owner-native dependency and causal slice

**Purpose:** Reconstruct the owner-native dependency and causal slice.

**Inputs:** AL-144 execution/value/dependency model and EpisodeSCM; AL631-CRCA clause-level causal attribution; AL-130 trace/provenance; AL-615 actual input-use receipts; AL-607 spans.

**Operations:** Build a bounded slice from exact failed output/invariant back through actual operation inputs, transformations, data/control/state/resource dependencies and source/rule/model revisions. Separate static possible paths from observed dynamic paths; record trace gaps, shared upstream dependencies and alternative paths. Map each edge to its canonical owner and version.

**Output:** Diagnostic dependency slice with typed edge and coverage ledger.

**Failure and recovery:** A missing edge or owner receipt creates PARTIAL_SLICE. Context membership, citation or mere temporal precedence cannot substitute for actual-use evidence.

**Verification obligation:** Every proposed causal path has a typed, version-bound owner record or is explicitly hypothetical.

### AL443.DLCA.06 — Construct competing fault diagnoses and minimal conflict explanations

**Purpose:** Construct competing fault diagnoses and minimal conflict explanations.

**Inputs:** AL-443.08 minimal inconsistent subsets/maximal consistent alternatives; AL-442 formal inference; AL-435 contradiction and evidence bindings; AL-599 formal evidence admission.

**Operations:** Generate competing candidate diagnoses that identify potentially faulty assumptions, source records, transformations, rules, model components, type bindings, memory references or execution steps. For each diagnosis, show which observed conflicts/failing invariants it explains, which it does not, and which assumptions it requires. Use minimal inconsistent subsets and hitting-set style reasoning only when the underlying conflict sets and semantics are explicit. Preserve non-minimal alternatives when bounded search prevents completeness.

**Output:** Candidate diagnosis family, conflict-set coverage and minimality qualification.

**Failure and recovery:** No unique diagnosis is forced when multiple candidates explain the observations. Bounded search is PARTIAL; a minimal set is only minimal relative to declared conflict universe and semantics.

**Verification obligation:** The system can explain why each diagnosis remains plausible and what evidence would discriminate among alternatives.

### AL443.DLCA.07 — Test diagnostic identifiability and eliminate unsupported alternatives

**Purpose:** Test diagnostic identifiability and eliminate unsupported alternatives.

**Inputs:** AL-144 intervention/counterfactual records; AL-631-CRCA necessity/sufficiency/alternative-route limits; AL-626 independent verification; AL-429 scientific adjudication where external-world causes are claimed.

**Operations:** For each candidate, state predicted observations under the candidate being true and under each rival. Identify discriminating evidence, confounders, common causes, masking, overdetermination, shared sources and unobserved state. Inspect only already-authorized experiments, replays or independent records; do not initiate tests. Separate confirmed, strongly supported, plausible, disfavored and unidentifiable diagnoses.

**Output:** Candidate discrimination matrix and identifiability status.

**Failure and recovery:** No discriminating evidence or observational equivalence yields NON_IDENTIFIABLE/COMPETING_DIAGNOSES. A likelihood or confidence score cannot substitute for missing causal identification.

**Verification obligation:** A root-cause designation is made only when competing explanations are sufficiently discriminated under declared evidence and owner policy.

### AL443.DLCA.08 — Bound localization resolution and root-cause wording

**Purpose:** Bound localization resolution and root-cause wording.

**Inputs:** AL-435 epistemic statuses and competence boundaries; AL-443 diagnosis/revision status; AL-640 diagnostic evidence; AL631-CRCA; AL-637 causal explanation faithfulness.

**Operations:** Assign a bounded localization level: DETECTED_ONLY, SYMPTOM_LOCALIZED, DIVERGENCE_LOCALIZED, COMPONENT_CANDIDATE, CAUSAL_FACTOR_SUPPORTED, ROOT_CAUSE_CONFIRMED, or UNRESOLVED. For every level, state required evidence, remaining alternatives, confidence dimensions, scope, time and owner authority. Do not equate root cause with the earliest event, deepest dependency, most upstream node or single human-readable explanation.

**Output:** Localization disposition and conclusion-ceiling record.

**Failure and recovery:** Missing independent confirmation, unresolved rival or incomplete dependency slice blocks ROOT_CAUSE_CONFIRMED. Use plural causes where evidence supports interaction or common cause.

**Verification obligation:** The wording of the diagnosis never exceeds the evidence and authority actually available.

### AL443.DLCA.09 — Compute bounded affected-knowledge and behavior footprint

**Purpose:** Compute bounded affected-knowledge and behavior footprint.

**Inputs:** AL-600 dependency closure, impact dimensions, minimum sufficient revalidation scope and historical consistency; AL-443 dependency propagation; AL-631/CRCA answer and decision provenance.

**Operations:** Starting from each supported faulty node or unresolved candidate, request owner-native direct/transitive dependency closure. Classify each dependent item as unchanged, revalidate, invalidated, suspended, recompute, historical-only or owner-review. Separate direct dependence, shared common cause, mere association and unaffected independent support. Preserve branch, temporal and semantic boundaries; report traversal completeness.

**Output:** Versioned affected-footprint matrix and owner-routed revalidation frontier.

**Failure and recovery:** Incomplete owner snapshots, cycles, missing edge semantics or resource bounds produce PARTIAL impact closure. No unexamined descendant is treated as unaffected.

**Verification obligation:** The proposed correction scope is no broader than the evidence-based affected footprint and no narrower than known required dependents.

### AL443.DLCA.10 — Compare minimal correction candidates and collateral effects

**Purpose:** Compare minimal correction candidates and collateral effects.

**Inputs:** AL-443 revision policies/candidate comparison; AL-600 minimum sufficient revalidation; AL-641 reversibility, compensation and post-recovery integrity; AL-413 durable governance; AL-588 learning promotion.

**Operations:** Construct alternative correction candidates: source correction, semantic rebind, scope restriction, premise withdrawal/suspension, rule/model revision proposal, dependency revalidation, branch isolation, recomputation or no-op. Compare each across corrected defect coverage, preserved valid knowledge, collateral invalidation, irreversibility, evidence burden, downstream cost, policy compliance and unresolved uncertainty. Keep dimensions separate; do not optimize with a hidden scalar.

**Output:** Candidate correction comparison and minimum-change justification.

**Failure and recovery:** If no candidate is demonstrably admissible or owner policy is missing, retain proposals and request review; never execute a correction.

**Verification obligation:** The selected proposal, if any, is the narrowest justified candidate that closes the evidenced defect without discarding unrelated valid knowledge.

### AL443.DLCA.11 — Verify correction evidence, regressions and recovery boundaries

**Purpose:** Verify correction evidence, regressions and recovery boundaries.

**Inputs:** AL-641 post-recovery semantic invariants and replay/retry boundaries; AL-640 detection coverage; AL-626 verifier independence; AL-602 verification receipts; AL-443 revision certificate; AL-588 learning evidence.

**Operations:** Specify required post-correction evidence: original failure no longer reproduced under comparable conditions, affected dependents revalidated, unrelated controls remain intact, new contradictions absent within declared coverage, historical reconstruction preserved, and regression/held-out cases cover the defect mechanism. Separate paper reasoning, deterministic replay, simulation, independent verification and empirical test. Bind exact before/after versions and test fixture identity.

**Output:** Post-correction verification obligations and regression evidence matrix.

**Failure and recovery:** No execution means NOT_RUN. Same producer/parser/data lineage cannot be called independent. A local pass cannot imply global coherence.

**Verification obligation:** A correction cannot be declared verified until every mandatory owner-native postcondition has admissible evidence.

### AL443.DLCA.12 — Close diagnostic handoff without autonomous mutation

**Purpose:** Close diagnostic handoff without autonomous mutation.

**Inputs:** AL-443 revision transaction and owner authorization; AL-600 coordination/acknowledgements; AL-641 recovery authority boundaries; AL-413 knowledge governance; AL-588 learning admission; AL-575/586 action governance.

**Operations:** Package target, symptoms, detection evidence, competing diagnoses, localization level, causal slice, affected footprint, correction alternatives, postconditions, owner requests, historical cutoffs and unresolved questions. Route each decision to its canonical owner. Preserve open, partial, blocked and rejected outcomes. Close only the diagnostic assessment; correction, learning, memory promotion and external action remain separate governed transitions.

**Output:** Diagnostic Localization and Correction Assurance (DLCA) dossier with owner handoff receipts.

**Failure and recovery:** This profile cannot mutate canonical knowledge, execute recovery, change a rule, promote a lesson, authorize an action or declare owner work complete without exact owner receipts.

**Verification obligation:** A reviewer can distinguish a completed diagnosis package from an approved, executed, verified correction.

## 7. Normative invariants

This profile defines **96 normative invariants across eight groups**.

- **DLCA-INV-001 (target-and-scope):** Every diagnostic case pins exact failed expectation, observed symptom, operation, context, branch, environment and source revisions.
- **DLCA-INV-002 (target-and-scope):** Task identity never substitutes for the exact failed transition or operation identity.
- **DLCA-INV-003 (target-and-scope):** Expected invariant and actual observation are represented separately.
- **DLCA-INV-004 (target-and-scope):** World-time, observation-time, system-known time and diagnostic assessment time remain distinct.
- **DLCA-INV-005 (target-and-scope):** Scope ambiguity remains unresolved or explicitly branched; it is never silently broadened.
- **DLCA-INV-006 (target-and-scope):** Historical owner snapshots and mutable aliases are resolved to exact revisions.
- **DLCA-INV-007 (target-and-scope):** One failed output is not generalized into a persistent defect class without recurrence evidence.
- **DLCA-INV-008 (target-and-scope):** Diagnostic purpose distinguishes knowledge error, execution error, representation error, policy conflict and communication error.
- **DLCA-INV-009 (target-and-scope):** All exclusions and unobserved intervals are recorded.
- **DLCA-INV-010 (target-and-scope):** Assessment scope cannot exceed the declared canonical owner evidence.
- **DLCA-INV-011 (target-and-scope):** Branch-local evidence cannot leak into a sibling branch without owner-governed mapping.
- **DLCA-INV-012 (target-and-scope):** Missing target identity, baseline or invariant blocks complete diagnosis.
- **DLCA-INV-013 (event-and-detection-semantics):** Anomaly, symptom, error, fault, causal factor, root cause and consequence are distinct typed concepts.
- **DLCA-INV-014 (event-and-detection-semantics):** A detector alert alone does not establish a fault.
- **DLCA-INV-015 (event-and-detection-semantics):** Absence of alert does not establish absence of error.
- **DLCA-INV-016 (event-and-detection-semantics):** Detection opportunity and detector applicability are evidenced independently from detector output.
- **DLCA-INV-017 (event-and-detection-semantics):** Signal provenance, acquisition time, processing time and loss/filtering status are retained.
- **DLCA-INV-018 (event-and-detection-semantics):** Detector calibration and operating-envelope limits constrain diagnostic conclusions.
- **DLCA-INV-019 (event-and-detection-semantics):** Unknown or missing observability is not interpreted as a negative observation.
- **DLCA-INV-020 (event-and-detection-semantics):** Multiple detectors sharing data, model, clock or parser are not assumed independent.
- **DLCA-INV-021 (event-and-detection-semantics):** A false-positive/false-negative rate is not transferred outside its validated reference class.
- **DLCA-INV-022 (event-and-detection-semantics):** Detection and diagnosis remain separate stages.
- **DLCA-INV-023 (event-and-detection-semantics):** Detection latency and persistence are recorded where they affect localization.
- **DLCA-INV-024 (event-and-detection-semantics):** Unobserved transitions remain UNKNOWN, not implicitly correct.
- **DLCA-INV-025 (identity-and-divergence):** Canonical proposition, entity, source, rule, model, operation and value identities are version-pinned.
- **DLCA-INV-026 (identity-and-divergence):** Semantic comparison includes polarity, modality, quantifiers, units, population, time and context.
- **DLCA-INV-027 (identity-and-divergence):** String mismatch alone does not establish semantic mismatch or logical contradiction.
- **DLCA-INV-028 (identity-and-divergence):** Identity merge/split errors are checked before causal attribution.
- **DLCA-INV-029 (identity-and-divergence):** First observed divergence is not automatically the first causal fault.
- **DLCA-INV-030 (identity-and-divergence):** Instrumentation gaps before first observation remain explicit.
- **DLCA-INV-031 (identity-and-divergence):** Expected and actual transitions use comparable schemas and environment revisions.
- **DLCA-INV-032 (identity-and-divergence):** Transformation loss and semantic drift are retained as separate candidate defect classes.
- **DLCA-INV-033 (identity-and-divergence):** Typed bindings and unit conversions are checked by canonical owners.
- **DLCA-INV-034 (identity-and-divergence):** A later correction cannot rewrite the original observed event.
- **DLCA-INV-035 (identity-and-divergence):** Candidate divergence references exact source/operation/value versions.
- **DLCA-INV-036 (identity-and-divergence):** Unresolved semantic identity blocks root-cause confirmation.
- **DLCA-INV-037 (dependency-and-causal-evidence):** Every claimed dependency edge is typed and references its canonical owner and revision.
- **DLCA-INV-038 (dependency-and-causal-evidence):** Static potential dependency is not represented as an observed dynamic dependency.
- **DLCA-INV-039 (dependency-and-causal-evidence):** Context availability, citation and inspection do not prove actual operation use.
- **DLCA-INV-040 (dependency-and-causal-evidence):** Temporal precedence alone does not establish causal contribution.
- **DLCA-INV-041 (dependency-and-causal-evidence):** A dynamic slice does not alone establish necessity or sufficiency.
- **DLCA-INV-042 (dependency-and-causal-evidence):** Shared upstream dependencies and common causes are explicitly inspected.
- **DLCA-INV-043 (dependency-and-causal-evidence):** Trace gaps limit the conclusion and cannot be filled by narrative reconstruction.
- **DLCA-INV-044 (dependency-and-causal-evidence):** Alternative sufficient routes, masking and overdetermination are preserved.
- **DLCA-INV-045 (dependency-and-causal-evidence):** Computational fault and represented-world causal mechanism remain separate.
- **DLCA-INV-046 (dependency-and-causal-evidence):** Normative reasons and authorization are not computational causes.
- **DLCA-INV-047 (dependency-and-causal-evidence):** Counterfactual, replay, simulation and observed intervention remain distinct.
- **DLCA-INV-048 (dependency-and-causal-evidence):** No uninstrumented latent state is invented to complete a causal story.
- **DLCA-INV-049 (diagnosis-and-identifiability):** Competing diagnoses are preserved until evidence discriminates among them.
- **DLCA-INV-050 (diagnosis-and-identifiability):** Each diagnosis identifies the observations and conflict sets it explains.
- **DLCA-INV-051 (diagnosis-and-identifiability):** Each diagnosis records assumptions, exclusions and counterevidence.
- **DLCA-INV-052 (diagnosis-and-identifiability):** Minimal inconsistent subset is defined relative to explicit semantics and conflict universe.
- **DLCA-INV-053 (diagnosis-and-identifiability):** Minimal diagnosis is not claimed when search is bounded or candidate universe incomplete.
- **DLCA-INV-054 (diagnosis-and-identifiability):** A unique root cause is not forced when multiple candidates remain observationally equivalent.
- **DLCA-INV-055 (diagnosis-and-identifiability):** Candidate likelihood or confidence cannot substitute for discriminating evidence.
- **DLCA-INV-056 (diagnosis-and-identifiability):** Alternative causes and common-mode failures are retained.
- **DLCA-INV-057 (diagnosis-and-identifiability):** Independent confirmation is evaluated under canonical verifier-independence rules.
- **DLCA-INV-058 (diagnosis-and-identifiability):** Root-cause confirmation requires owner-compatible evidence and conclusion authority.
- **DLCA-INV-059 (diagnosis-and-identifiability):** Multiple interacting causes may be reported; no single-cause bias is imposed.
- **DLCA-INV-060 (diagnosis-and-identifiability):** Failure to find a rival is not proof that no rival exists.
- **DLCA-INV-061 (localization-and-impact):** Localization level is explicitly declared and does not exceed evidence.
- **DLCA-INV-062 (localization-and-impact):** Detected-only status is not described as localized cause.
- **DLCA-INV-063 (localization-and-impact):** First divergence localization is not automatically component fault localization.
- **DLCA-INV-064 (localization-and-impact):** Component candidate is not a confirmed causal factor.
- **DLCA-INV-065 (localization-and-impact):** Root-cause wording requires declared evidence and owner disposition.
- **DLCA-INV-066 (localization-and-impact):** Direct, transitive, shared-cause and merely associated dependents remain distinct.
- **DLCA-INV-067 (localization-and-impact):** Impact closure pins snapshot vector, graph version and traversal bounds.
- **DLCA-INV-068 (localization-and-impact):** Each dependent object receives an owner-native impact class.
- **DLCA-INV-069 (localization-and-impact):** Unaffected status requires sufficient dependency coverage, not absence from an incomplete search.
- **DLCA-INV-070 (localization-and-impact):** Historical-only records remain available for reconstruction and are not current support.
- **DLCA-INV-071 (localization-and-impact):** Partial closure reports exact unprocessed frontier.
- **DLCA-INV-072 (localization-and-impact):** Revalidation scope is not silently narrowed to convenient descendants.
- **DLCA-INV-073 (correction-and-recovery):** Diagnosis and correction are separate governed transitions.
- **DLCA-INV-074 (correction-and-recovery):** Candidate correction does not mutate canonical knowledge or rules.
- **DLCA-INV-075 (correction-and-recovery):** Minimum-change criteria are declared dimensionally, not hidden in a scalar score.
- **DLCA-INV-076 (correction-and-recovery):** Correction preserves unrelated valid evidence and independent support.
- **DLCA-INV-077 (correction-and-recovery):** Source correction never deletes original source snapshot or observation.
- **DLCA-INV-078 (correction-and-recovery):** Rule/model changes are routed to their canonical owners.
- **DLCA-INV-079 (correction-and-recovery):** Rollback, restoration, compensation, replay and recomputation remain distinct.
- **DLCA-INV-080 (correction-and-recovery):** Local reversibility does not imply reversibility of external effects.
- **DLCA-INV-081 (correction-and-recovery):** Correction candidate includes collateral impact and irreversible consequences.
- **DLCA-INV-082 (correction-and-recovery):** Owner approval is exact-version, exact-scope and non-transferable.
- **DLCA-INV-083 (correction-and-recovery):** Resource-bounded diagnosis cannot authorize broad correction.
- **DLCA-INV-084 (correction-and-recovery):** Failed correction attempts and rejected candidates remain in history.
- **DLCA-INV-085 (verification-and-learning):** Post-correction verification obligations are declared before any correction execution.
- **DLCA-INV-086 (verification-and-learning):** NOT_RUN is never represented as PASS.
- **DLCA-INV-087 (verification-and-learning):** Paper review, replay, simulation, empirical test and independent verification remain distinct.
- **DLCA-INV-088 (verification-and-learning):** Before/after fixtures, model versions and environment identity are pinned.
- **DLCA-INV-089 (verification-and-learning):** Regression coverage includes the diagnosed mechanism and known alternative causes.
- **DLCA-INV-090 (verification-and-learning):** Unrelated invariants are checked where correction could affect them.
- **DLCA-INV-091 (verification-and-learning):** Independent verifier shares no undisclosed critical common-mode dependency with producer.
- **DLCA-INV-092 (verification-and-learning):** Local verification cannot imply global coherence.
- **DLCA-INV-093 (verification-and-learning):** Learning lesson is a candidate until AL-588 and canonical governance admit it.
- **DLCA-INV-094 (verification-and-learning):** One anomaly does not automatically generalize into a reusable rule.
- **DLCA-INV-095 (verification-and-learning):** Knowledge promotion and competence change require separate evidence and approval.
- **DLCA-INV-096 (verification-and-learning):** Historical diagnostic and original error event remain immutable.
- **DLCA-INV-097 (governance-and-closure):** DLCA is read-only and has no canonical mutation authority.
- **DLCA-INV-098 (governance-and-closure):** AL-443 remains the sole owner of belief revision semantics; this profile does not create another revision operator.
- **DLCA-INV-099 (governance-and-closure):** AL-600 remains canonical for cross-owner dependency-impact coordination.
- **DLCA-INV-100 (governance-and-closure):** AL-640 remains canonical for detection coverage and observability assurance.
- **DLCA-INV-101 (governance-and-closure):** AL-641 remains canonical for recovery strategy and reversibility assurance.
- **DLCA-INV-102 (governance-and-closure):** AL-144 and AL631-CRCA remain canonical for internal causal execution evidence and clause-level attribution.
- **DLCA-INV-103 (governance-and-closure):** AL-413 remains canonical for durable knowledge promotion and governance.
- **DLCA-INV-104 (governance-and-closure):** AL-575/586 remain canonical for action authorization and execution governance.
- **DLCA-INV-105 (governance-and-closure):** Owner disagreement remains CONFLICTED until canonical adjudication.
- **DLCA-INV-106 (governance-and-closure):** Privacy, access, licensing and retention constraints apply to every diagnostic projection.
- **DLCA-INV-107 (governance-and-closure):** Closure requires exact owner handoff and acknowledgement evidence where mandated.
- **DLCA-INV-108 (governance-and-closure):** L1 documentation does not imply runtime diagnostic, repair or learning capability.

## 8. Read-only projections

1. **DiagnosticTargetManifest.**
2. **ObservedSymptomAndExpectedInvariantMatrix.**
3. **DetectionOpportunityAndObservabilityVector.**
4. **CanonicalIdentityAndFirstDivergenceMap.**
5. **OwnerNativeDependencyAndCausalSlice.**
6. **CompetingFaultDiagnosisSet.**
7. **MinimalConflictAndDiagnosisCoverage.**
8. **DiagnosticIdentifiabilityAndAlternativeMatrix.**
9. **LocalizationLevelAndConclusionCeiling.**
10. **AffectedKnowledgeAndBehaviorFootprint.**
11. **MinimumCorrectionCandidateComparison.**
12. **CollateralImpactAndReversibilityMatrix.**
13. **PostCorrectionVerificationObligations.**
14. **RegressionAndHeldOutCoverageMap.**
15. **OwnerRoutedDiagnosticFrontier.**
16. **HistoricalDiagnosticAndRevisionTimeline.**
17. **UnresolvedEvidenceAndResourceBoundary.**
18. **DiagnosticLocalizationCorrectionAssuranceDossier.**

Every projection is assessment-local, revision-pinned and read-only. It is not a new canonical data store or graph.

## 9. Localization vocabulary and conclusion ceilings

The profile uses a diagnostic localization ladder: `DETECTED_ONLY`, `SYMPTOM_LOCALIZED`, `DIVERGENCE_LOCALIZED`, `COMPONENT_CANDIDATE`, `CAUSAL_FACTOR_SUPPORTED`, `ROOT_CAUSE_CONFIRMED`, `UNRESOLVED`. Correction state is separate: `PROPOSED`, `OWNER_REVIEW`, `AUTHORIZED`, `EXECUTED`, `VERIFICATION_PENDING`, `CORRECTION_VERIFIED`, `REJECTED`, `ABORTED`, `NOT_RUN`.

These are assessment mappings only. They do not replace AL-640 detector findings, AL-435 epistemic statuses, AL-443 conflict/revision states, AL-144 causal roles, AL-600 impact classes or AL-641 recovery dispositions. A stronger state requires exact owner-native evidence and cannot be inferred by a local confidence score.

## 10. Failure semantics

The diagnostic dossier is BLOCKED or downgraded when exact target identity, detection opportunity, operation-use receipt, execution slice, candidate universe, owner snapshot, causal model, temporal cutoff or independent evidence is missing or incompatible. Partial findings retain all known evidence, explicit coverage gaps and the unprocessed frontier.

DLCA must not:
- mutate a canonical proposition, rule, source, World Model, memory, belief state or revision transaction;
- run tests, experiments, replay, intervention, simulation or recovery;
- execute correction, rollback, compensation, recomputation or external action;
- infer actual use from context membership, citation or output similarity;
- infer root cause from first timestamp, most upstream node, majority vote or highest confidence;
- treat bounded diagnosis as complete;
- suppress competing diagnoses or common-cause hypotheses to force one answer;
- promote an incident-specific observation into a general learning rule;
- resolve owner disagreement by local scoring;
- issue authorization, certification or safety clearance.

## 11. Integration with AL-435, AL-443, AL-600, AL-640 and AL-641

AL-435.32 remains canonical for error taxonomy and first-divergence localization. AL-443.08–.10 remain canonical for conflict diagnosis, justification tracing and dependency closure; AL443.DLCA.01–12 require those outputs to carry exact scope, candidate completeness and conclusion ceilings. AL-640 remains canonical for whether the detection opportunity and signal were observable. AL-600 remains canonical for cross-owner impact closure and minimum sufficient revalidation. AL-144/AL631-CRCA remain canonical for causal execution evidence. AL-641 remains canonical for recovery strategy and reversibility. AL-413 and AL-588 retain durable promotion and learning authority.

**Integrated closure relation:**

`Diagnostic closure = exact target + admissible detection evidence + first-observed divergence + owner-native causal/dependency slice + competing diagnoses + identifiability boundary + bounded localization + affected-footprint closure + governed correction proposal + post-correction evidence obligations.`

No term can be inferred from another.

## 12. Maturity and explicit non-claims

L1 documentary assurance only. No detector, diagnosis algorithm, minimal-diagnosis solver, hitting-set engine, causal inference engine, instrumentation, trace repair, correction executor, belief-revision runtime, dependency coordinator, recovery controller, database, schema, API or runtime capability is implemented by this profile.

The companion validation plan defines 64 prospective scenarios DLCA-001…DLCA-064, all NOT_STARTED. This profile supplements the existing AL-443 T356-001…096 plan and does not replace AL-435, AL-600, AL-640 or AL-641 validation.

No tests, CI, GitHub Actions, builds, database writes, migrations, releases, deployments, replay execution, interventions, experiments, owner API mutations, memory writes, claim promotion, correction, recovery or consequential actions are authorized or performed.

## 13. Research basis and limitations

- The AGM belief-revision tradition provides normative principles for revising a belief state under conflicting input, but it does not by itself identify a real-world root cause or guarantee a unique correction. https://plato.stanford.edu/entries/logic-belief-revision/
- Model-based diagnosis distinguishes candidate diagnoses from observations and system models; diagnosis quality depends on model correctness and the declared component universe. https://ijcai.org/proceedings/1993/207
- Memory-limited model-based diagnosis demonstrates that sound/complete diagnosis can have substantial space costs and motivates explicit resource-bounded/partial outcomes. https://www.sciencedirect.com/science/article/pii/S0004370222000212

These sources motivate the separation between diagnosis, belief revision and resource-bounded completeness. They do not establish that IThink has an implemented diagnostic or correction runtime.
