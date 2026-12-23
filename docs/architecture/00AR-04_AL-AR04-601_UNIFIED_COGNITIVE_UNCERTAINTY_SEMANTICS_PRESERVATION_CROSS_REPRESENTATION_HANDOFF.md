# AL-AR04-601 — Unified Cognitive Uncertainty Semantics Preservation and Cross-Representation Handoff

**System:** IThink unified cognitive architecture  
**Stage:** AL-AR04-601  
**Predecessor:** AL-AR04-600 (stacked Draft PR #366)  
**Maturity:** L1 — detailed documentary architecture and validation contracts; no runtime implementation or empirical validation is claimed.  
**Research dossier:** Research 189  
**Normative project constraint:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and exact ownership

AL-601 specifies how uncertainty information must survive movement between the functions of one Cognitive Identity: perception, measurement interpretation, semantic understanding, symbolic representation, formalization, causal and temporal models, hypotheses, memory, learning, prediction, planning and human-facing explanation.

The stage owns **cross-representation semantic preservation, explicit uncertainty envelopes, transformation contracts, handoff completeness, and auditability of uncertainty lineage**. It does not own a universal uncertainty calculus, probability engine, Bayesian inference engine, measurement model, statistical estimator, calibration system, epistemic claim registry, contradiction resolver, risk engine, abstention policy, planner, World Model, memory repository, skill promotion system or action authorization.

AL-601 does not presume that all uncertainty is probabilistic or reducible to a scalar. It requires the originating domain owner to retain the representation appropriate to the target: distributions, intervals, bounds, covariance, qualitative judgements, alternative interpretations, missingness states, unresolved assumptions, model discrepancy, or other explicitly defined forms.

## 2. Canonical ownership boundaries

- **AL-107:** canonical uncertainty/unknown-state handling, risk, abstention and decision-to-stop semantics. AL-601 preserves and routes uncertainty; it does not decide whether to abstain or accept risk.
- **AL-507:** calibration and outcome-evidence contracts. AL-601 sends frozen forecast/estimate identities and outcome metadata; it does not recalibrate forecasts or adjust probabilities.
- **AL-435:** epistemic claim identity, revisions and status. AL-601 never mutates claim status or substitutes its own belief state.
- **AL-050 and AL-182/183:** canonical evidence provenance, source/event lineage and durable evidence lifecycle. AL-601 carries references and does not create a shadow provenance graph.
- **AL-521:** contradiction episodes and reconciliation. AL-601 detects semantic incompatibility and routes it; it does not resolve contradictions by averaging.
- **AL-113:** single shared World Model. AL-601 supplies uncertainty-bearing proposals and references, never a parallel world model.
- **AL-596:** multimodal perception and sensory integration; AL-601 preserves the uncertainty supplied by modality owners and records transformation loss.
- **AL-597:** semantic interpretation and contextual composition; AL-601 does not reinterpret lexical meaning or create a semantic engine.
- **AL-598/599 and AL-584/00I:** source-to-formalization fidelity, formal evidence admission, proof execution and checker results. Formal validity remains distinct from empirical premise truth and source uncertainty.
- **AL-588:** candidate skill/rule intake and promotion. AL-601 sends uncertainty-bearing candidate references only.
- **AL-101 and AL-028:** global planning and runtime orchestration. AL-601 supplies decision packets; it does not select or schedule actions.
- **AL-575 and AL-586:** sole authorization and execution-governance boundaries. AL-601 cannot authorize physical or external action.

If a canonical owner's exact interface or field vocabulary is not present in the repository snapshot, AL-601 marks the interface mapping as an open integration requirement. It must not invent an owner schema.

## 3. Core conceptual model: uncertainty is structured, contextual and typed

An uncertainty envelope is a versioned, source-grounded description attached to an identified target. It is not necessarily a single numeric field. Its fields are grouped below as semantic requirements; they are not a claim that a runtime schema or database has been implemented.

### 3.1 Identity and target
- Stable uncertainty-object ID and revision.
- Target identity: observation, measurand, proposition, hypothesis, parameter, model output, forecast, decision-relevant quantity, event or interpretation.
- Exact owner and owner-native object/revision identifiers.
- Source document/data/event references and content hashes where available.
- Scope, domain, population, environment, device/configuration and applicable context.

### 3.2 Uncertainty kind
The envelope may contain multiple concurrent dimensions:
- aleatoric variability under a specified model;
- epistemic uncertainty from limited knowledge/data;
- measurement uncertainty;
- sampling and estimation uncertainty;
- parameter uncertainty;
- model-form/structural discrepancy;
- source reliability and evidence limitations;
- semantic ambiguity and underspecification;
- missingness, ignorance, unavailable information and unknown state;
- temporal, spatial and domain-transfer uncertainty;
- computational approximation, numerical error and toolchain limitations;
- operational uncertainty about whether a process or state has actually occurred.

No universal taxonomy is assumed complete. An owner may introduce a new typed category through its canonical governance; AL-601 must preserve unknown types rather than silently map them to a known class.

### 3.3 Representation and interpretation
A representation records the native form and its meaning:
- probability distribution and support;
- interval/bounds and the interval's exact interpretation;
- point estimate with a separately identified uncertainty measure;
- covariance/dependence structure;
- possibility/fuzzy set or other non-probabilistic representation;
- qualitative assessment with exact elicitation vocabulary and scale;
- competing interpretations/hypotheses;
- explicit UNKNOWN, NOT_MEASURED, NOT_AVAILABLE, NOT_APPLICABLE, CENSORED or NOT_ASSESSED state;
- unquantified limitations and assumptions.

Confidence interval, credible interval, prediction interval, tolerance interval, deterministic bound and expert-judgement range are not synonyms. A numeric range without coverage or probability meaning remains a range with unspecified probabilistic content.

### 3.4 Conditioning and applicability
The envelope preserves assumptions, conditioning events, model version, target population, time horizon, validity interval, spatial frame, operating mode, input distribution, calibration cohort, exclusions and extrapolation conditions. A change to any such field creates a new revision or an owner-controlled update event; it cannot be edited away.

### 3.5 Provenance, dependence and evidence quality
The envelope references source, activity, agent, method, instrument, calibration chain, dataset, transformation, shared source, dependence/correlation assumptions, replication, known biases and unresolved provenance. Separate source files, sensors, agents or model instances do not establish independence.

### 3.6 Precision and communication
Values retain units, dimensions, coordinate frames, significant figures, rounding policy, distribution/interval semantics and exact verbal descriptors. Communication may provide multiple renderings, but each rendering must link to the same source meaning and must not introduce false precision.

### 3.7 Lifecycle and history
The envelope records creation, transformation, owner receipt, calibration outcome, revision, invalidation, supersession, expiry, reopening and recovery as linked events/revisions. Prior representations remain recoverable. A new estimate does not retroactively rewrite what was known at an earlier time.

## 4. Normative distinction rules

1. **Uncertainty is not error.** An observed error, a possible error, a correction and uncertainty about the measurand are different records.
2. **Precision is not accuracy.** Narrow spread or many digits do not prove closeness to the target value.
3. **Confidence is not a generic probability.** Statistical confidence, Bayesian posterior probability, expert certainty and model score require distinct definitions.
4. **Calibration is not correctness.** A calibrated forecast distribution is a statement about performance over a specified cohort and target; it does not prove a particular outcome.
5. **A proof is conditional.** A formal checker may establish a proposition relative to premises, axioms and a trusted checker; it does not remove uncertainty in empirical premises, model adequacy or source-to-formalization fidelity.
6. **Missing is not false or zero.** Missingness mechanism and reason must be represented.
7. **Unknown dependence is not independence.** Combining estimates requires a declared dependence model or an explicit unresolved status.
8. **A point estimate is not a distribution.** A point estimate cannot replace predictive or parameter uncertainty.
9. **Affected or stale is not refuted.** A revision request does not by itself establish falsity.
10. **A qualitative label is not a number.** Numeric mapping requires an explicit, versioned and validated mapping contract.
11. **A forecast is not an observation.** Forecast horizon, issuance time, conditioning set and outcome definition remain explicit.
12. **No uncertainty representation authorizes action.** Risk and action authority remain with their canonical owners.

## 5. Cross-representation handoff protocol

For every handoff:
1. Pin source identity, source revision, target identity, target revision, scope and owner.
2. Capture the full source-native uncertainty representation and its interpretation.
3. Identify the receiving representation and the receiving owner's declared contract.
4. Compare semantic types, units, dimensions, time, scope, assumptions and dependence requirements.
5. Identify information loss, approximation, quantization, aggregation, omitted components and unrepresentable fields before transformation.
6. Ask the canonical method owner to perform any mathematical/statistical transformation; AL-601 does not calculate an unsupported conversion.
7. Store source and target representations as linked revisions with the transformation identity and method/version.
8. Require explicit receiver acknowledgement of fields preserved, transformed, unsupported and unresolved.
9. Block semantic strengthening, silent defaults and claims of completeness where any required component is absent.
10. Preserve the failure record and issue a new versioned recovery request rather than editing the failed handoff.

The protocol is not an atomic transaction across all cognitive functions. A delivered message, owner receipt, accepted representation, calibrated estimate and decision acceptance are distinct states.

## 6. Procedures

### AL601.01 — Establish uncertainty envelope identity

**Purpose.** Bind every uncertainty statement to one target, proposition or measurand, scope, representation version, time interval, owner and exact source revision.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return an immutable envelope identity and explicit unresolved identity fields; no free-floating confidence value is admitted. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.02 — Classify uncertainty kind without collapsing dimensions

**Purpose.** Distinguish aleatoric variability, epistemic knowledge limits, measurement uncertainty, model-form discrepancy, parameter uncertainty, semantic ambiguity, source reliability, sampling uncertainty and operational unknowns.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a multi-label classification with evidence and exclusions; multiple kinds may coexist and must not be forced into one mutually exclusive class. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.03 — Preserve measurement uncertainty semantics

**Purpose.** Carry measurand, measurement procedure, calibration status, traceability chain, resolution, repeatability, reproducibility, influence quantities and uncertainty budget as separate fields.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a measurement-specific representation whose uncertainty is tied to the specified measurand and method; no conversion into generic confidence is permitted. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.04 — Preserve distribution and support semantics

**Purpose.** Carry probability measure, random variable, support, conditioning information, distribution family or empirical representation, parameter provenance and sampling basis.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a versioned distribution descriptor; a point estimate alone cannot stand in for the distribution. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.05 — Distinguish interval families

**Purpose.** Keep confidence, credible, prediction, tolerance, coverage, possibility, deterministic-bound and expert-judgement intervals distinct with their defining interpretation and construction procedure.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return interval semantics and coverage meaning; identical numeric endpoints do not make interval types interchangeable. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.06 — Represent qualitative and linguistic uncertainty

**Purpose.** Preserve the exact vocabulary, assessor, elicitation protocol, linguistic scale, mapping table/version, context and permitted interpretation.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return the original phrase plus optional explicitly linked numeric mapping; never silently translate verbal labels into probabilities. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.07 — Represent ignorance, missingness and unavailable information

**Purpose.** Distinguish not observed, not measured, missing by design, censored, below detection, unavailable, unknown, not applicable, withheld and not yet assessed.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a typed missingness/ignorance state with reason and expected resolution path; absence is never treated as zero or negative evidence. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.08 — Represent ambiguity and underspecification

**Purpose.** Bind uncertainty to alternative parses, referents, definitions, temporal readings, unit interpretations and unresolved contextual assumptions.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return competing interpretations and the exact ambiguity frontier; do not average semantic alternatives into a numeric probability unless a valid model explicitly defines that operation. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.09 — Preserve source and evidence reliability limits

**Purpose.** Carry source identity, independence assessment, provenance, method quality, selection bias, conflicts of interest, replication status and known limitations.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return source-specific reliability descriptors; provenance, repetition and source count are not converted automatically into truth probability. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.10 — Separate aleatoric and epistemic components

**Purpose.** Record which variability is inherent under the stated model and which uncertainty arises from limited knowledge, parameters, structure or data; state decomposition assumptions.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return components and decomposition method; no component is declared irreducible or reducible without an explicit model and evidence. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.11 — Represent model-form and structural uncertainty

**Purpose.** Record model family, alternative structures, omitted mechanisms, boundary assumptions, discrepancy terms and model adequacy status.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return model-conditional uncertainty plus unquantified structural limitations; numerical parameter intervals cannot erase model-form uncertainty. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.12 — Preserve assumptions and conditionality

**Purpose.** Bind every uncertainty statement to explicit assumptions, conditioning events, population, domain, environment, operating regime and exclusions.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return conditional semantics and a machine-checkable assumption list; removing an assumption creates a new revision and triggers owner review. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.13 — Track dependence and correlation

**Purpose.** Preserve covariance, dependence structure, common causes, shared data, conditional dependence and unknown dependence between components.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a dependence descriptor or UNKNOWN_DEPENDENCE; independence may not be inferred from separate files, sensors, models or teams. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.14 — Control mathematically valid uncertainty propagation

**Purpose.** Route numeric propagation to the method owner with exact model, input distributions/bounds, dependence assumptions, nonlinearities and approximation method.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return the owner-produced result, method/version and validation limits; the handoff layer never invents arithmetic rules or independently combines incompatible uncertainty forms. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.15 — Preserve nonlinear and non-Gaussian effects

**Purpose.** Record nonlinear measurement/model transformations, multimodality, skew, heavy tails, truncation, discontinuity and tail sensitivity.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return explicit method requirements and approximation diagnostics; linearization or Gaussianization cannot be silently assumed. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.16 — Maintain units, dimensions and coordinate frames

**Purpose.** Carry units, quantity kind, scale, reference frame, conversion provenance, significant figures and rounding policy alongside uncertainty.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return dimensionally consistent values and uncertainty metadata; a unit conversion must transform both quantity and uncertainty using a declared valid rule. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.17 — Track temporal uncertainty and validity

**Purpose.** Distinguish event time, observation time, record time, forecast horizon, validity interval, latency, staleness and time-dependent uncertainty.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return time-pinned uncertainty; expired or out-of-horizon estimates remain historical and are not represented as current. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.18 — Track spatial and contextual applicability

**Purpose.** Preserve location, coordinate frame, environment, population, device, operating mode, context and extrapolation distance/conditions.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return domain-limited uncertainty with explicit out-of-domain status; no geographic, population or operating-context transfer is implicit. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.19 — Detect distribution shift and domain mismatch

**Purpose.** Compare declared deployment domain with training, calibration, measurement and validation domains using owner-defined diagnostics.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return mismatch findings and unresolved extrapolation risks; the handoff layer does not declare out-of-distribution probability or override model owners. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.20 — Preserve uncertainty through modality conversion

**Purpose.** Carry uncertainty when converting sensor observations, images, audio, text, geometry, symbolic facts and numeric representations.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return source-to-target mapping, information loss, transform version and retained uncertainty components; modality conversion cannot strengthen the claim by default. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.21 — Preserve uncertainty through semantic interpretation

**Purpose.** Attach uncertainty to proposition identity, scope, referent, lexical interpretation and contextual inference produced by semantic owners.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return proposition-bound uncertainty without changing the meaning or confidence of the underlying source statement. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.22 — Preserve uncertainty through formalization and proof

**Purpose.** Keep uncertainty in premises, axioms, assumptions, source fidelity and model adequacy separate from proof-checker validity.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a formal evidence handoff that states what is proved conditionally and which non-formal uncertainties remain; a valid proof does not eliminate empirical uncertainty. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.23 — Preserve uncertainty through causal and temporal models

**Purpose.** Distinguish observational, interventional, counterfactual and forecast uncertainty; preserve causal assumptions and temporal ordering.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return model-specific uncertainty and assumptions; observational association is not promoted to causal certainty. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.24 — Preserve uncertainty in hypothesis portfolios

**Purpose.** Maintain competing hypotheses, likelihood/evidence status, unresolved discriminators, shared assumptions and falsification conditions.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a portfolio of alternatives and discriminating evidence requests; no forced single winner is produced by the transport layer. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.25 — Preserve uncertainty in memory encoding and retrieval

**Purpose.** Carry uncertainty, provenance, version, scope and retrieval transformations when knowledge is stored, indexed, summarized or recalled.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return memory references with uncertainty lineage; summarization or retrieval ranking must not silently increase epistemic status. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.26 — Preserve uncertainty in learned skills and extracted rules

**Purpose.** Carry uncertainty about preconditions, domain, exceptions, observed performance, transfer distance and evidence supporting a skill/rule.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a candidate handoff to AL-588 with unresolved scope and evidence; no skill activation, revision or promotion is performed. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.27 — Preserve uncertainty in forecasts and predictions

**Purpose.** Record forecast target, horizon, issuance time, predictive distribution, conditioning information, calibration cohort and outcome definition.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a forecast object with exact evaluation contract; a forecast is never represented as an observation or a confidence interval for a parameter. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.28 — Connect calibration and outcome evidence

**Purpose.** Send forecast/estimate identities, frozen predictions, outcome definitions, cohort selection and scoring-rule metadata to AL-507.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return owner receipt and calibration-status reference; no recalibration or probability adjustment is performed by AL-601. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.29 — Preserve uncertainty in decision interfaces

**Purpose.** Present decision-relevant uncertainty, alternatives, assumptions, sensitivity, consequence asymmetry and value-of-information requests without collapsing them.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a decision packet for AL-101/AL-107 with uncertainty still visible; no decision, threshold or action is selected here. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.30 — Protect abstention and refusal semantics

**Purpose.** Transmit unresolved uncertainty and coverage gaps to AL-107 and runtime owners with exact reasons, affected claims and stop conditions.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return an abstention/review request; only canonical owners decide abstention, risk status or whether a task may proceed. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.31 — Protect physical action and safety boundaries

**Purpose.** Ensure uncertainty attached to perception, state estimates, plans and control inputs remains visible at safety/authorization interfaces.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a risk-evaluation handoff; AL-575 remains sole authorization boundary and AL-586 execution governance remains unchanged. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.32 — Preserve uncertainty in human-readable communication

**Purpose.** Render numbers, intervals, qualitative labels, assumptions, caveats and units without altering their interpretation or precision.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return audience-specific wording linked to the exact source representation; no unsupported significant digits, false precision or probability-language substitution. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.33 — Preserve uncertainty in visualizations

**Purpose.** Specify encodings for intervals, distributions, alternatives, missingness, confidence bands, model spread and unresolved regions with legends and provenance.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a visualization contract whose visual encoding is reversible to the source semantics; no uncertainty may be hidden by clipping, aggregation or default styling. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.34 — Reconcile conflicting uncertainty statements

**Purpose.** Compare statements only after aligning target, scope, time, conditioning, units, method and interval/distribution semantics; preserve incompatible statements separately.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a conflict/compatibility assessment to AL-521 or the relevant owner; numeric averaging is forbidden unless a declared model justifies it. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.35 — Revise and reconstruct uncertainty history

**Purpose.** Record changes in evidence, model, calibration, assumptions, scope, method, source status and outcomes as linked immutable revisions.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return point-in-time uncertainty history and changed-component delta; prior estimates remain recoverable and are never overwritten. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.36 — Audit end-to-end uncertainty continuity

**Purpose.** Trace uncertainty from raw observation/source through perception, interpretation, model, reasoning, memory, prediction and decision interfaces.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return a completeness report identifying every transformation, loss, untyped conversion, unsupported strengthening and owner acknowledgement. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

### AL601.37 — Handle uncertainty transport failure and recovery

**Purpose.** Detect missing fields, incompatible schemas, unsupported transformations, stale owner receipts, truncation, unit mismatch and partial handoff.

**Inputs.** Exact source object and revision; target and scope; owner identity; native uncertainty representation; source provenance; assumptions and conditioning; validity/time context; receiver contract/version; unresolved fields and known dependencies.

**Operations.**
1. Resolve the source and target identities against canonical owner references.
2. Freeze the exact source revision and capture the source-native uncertainty object without rewriting it.
3. Determine which of the required semantic dimensions apply to this procedure; record non-applicable fields with a reason rather than deleting them.
4. Compare the source and receiver semantics, including mathematical type, units, dimensions, conditioning, scope, time and dependency assumptions.
5. Identify all loss, approximation, unsupported transformation and unresolved ambiguity before any conversion.
6. Route calculations, calibrations, claim updates, risk decisions or formal proofs to their canonical owners.
7. Construct a linked handoff record containing source and receiver versions, provenance, transformation, receiver obligations and diagnostics.
8. Require a receiver acknowledgement that distinguishes accepted, transformed, unsupported, rejected, pending and unknown fields.
9. Preserve every partial, failed or conflicting attempt and create a linked recovery request when needed.

**Output.** Return explicit BLOCKED/PARTIAL/INCOMPLETE states and a versioned recovery request; failure cannot be replaced with a default confidence value. Output is a coordination/handoff artifact, not a new truth value, proof, calibrated estimate, active memory record or permission to act.

**Failure and recovery.** Identity ambiguity, stale revision, incompatible semantics, missing units, unknown dependence, unsupported interval conversion, omitted assumption, source unavailability, partial receiver response, schema mismatch or timeout produces a typed non-success status. Preserve source and failed request; correct the contract or obtain owner clarification; retry with a new linked revision and stable idempotency key. Never substitute zero, 0.5, 1.0, "high confidence", independence or any other default.

**Verification obligation.** Independently compare source and target envelopes field by field; verify target identity, source hashes/revisions, units, dimensions, conditioning, validity, dependence, precision, transformation provenance, unsupported fields, receiver acknowledgement and immutable failure history. Confirm that no downstream consumer interprets the handoff as stronger than the source or as an owner decision.

## 7. Global stop conditions

Stop the affected handoff and preserve the source if:
- target identity, unit, dimension, time, domain or proposition scope is ambiguous;
- the source-native uncertainty form is unavailable or has been silently replaced;
- a numeric transformation requires an undeclared independence, distribution, linearity or calibration assumption;
- a confidence/credible/prediction/tolerance interval is relabelled without its construction semantics;
- a model or data shift invalidates the declared applicability domain;
- a qualitative label is mapped to a number without an approved mapping;
- a formal proof result is used to suppress uncertainty in empirical premises or semantic fidelity;
- a receiver cannot represent an important uncertainty component and no loss acknowledgement exists;
- a stale or partial owner receipt is presented as current acceptance;
- an output could be used to bypass AL-107, AL-575 or AL-586.

## 8. Required integration contracts (open until owner schemas are verified)

| Owner | AL-601 handoff | Prohibited local substitute |
|---|---|---|
| AL-107 | unknown/uncertainty state, risk and abstention request | local risk score or abstention policy |
| AL-507 | frozen forecast/estimate, cohort, outcome and scoring metadata | local calibration engine |
| AL-435 | uncertainty-bearing claim reference and revision proposal | second claim registry |
| AL-050 / AL-182 / AL-183 | source/provenance references | second evidence graph |
| AL-521 | incompatibility and contradiction evidence | automatic averaging/resolution |
| AL-113 | uncertainty-bearing world-model proposal | second world model |
| AL-596 / AL-597 | perception/semantic transformation lineage | second perception or semantic engine |
| AL-584 / AL-598 / AL-599 | formal assumptions, proof and source-fidelity boundaries | second theorem prover or proof authority |
| AL-588 | candidate skill/rule uncertainty package | automatic promotion |
| AL-101 / AL-028 | decision-context packet | second planner or scheduler |
| AL-575 / AL-586 | risk/authorization handoff and execution trace | action permission or actuator call |

## 9. Maturity and implementation boundary

This document is a detailed L1 specification. It does not implement a runtime envelope, schema registry, probability distribution library, Bayesian engine, measurement calculator, calibration service, uncertainty propagation engine, evidence database, memory migration, visual renderer, API endpoint, scheduler or actuator integration. It does not claim that AL-107, AL-507 or other owner interfaces have been inspected or are already compatible. Exact schema mapping remains an explicit integration task. No GitHub Actions workflow is added or invoked. All validation scenarios remain NOT_STARTED until executed with recorded evidence.
