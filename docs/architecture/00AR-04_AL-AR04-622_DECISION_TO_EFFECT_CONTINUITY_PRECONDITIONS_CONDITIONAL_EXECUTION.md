# AL-AR04-622 — Decision-to-Effect Continuity, Preconditions and Conditional Execution Admissibility

**Status:** L1 documentary architecture specification; Draft PR; no runtime implementation or empirical validation claimed.  
**Scope:** read-only cross-owner semantic contract binding a specific cognitive decision to a proposed external effect and assessing whether its premises, target state, authorization and conditional-enforcement guarantees remain valid at the effect boundary.  
**Normative rule:** a decision valid at deliberation time is not automatically valid at effect time.

## 1. Repository audit and exact architectural gap

The repository already specifies AL-073 skill preconditions, access decisions, immediate authority/safety checks and constrained invocation; AL-548 plans with preconditions/effects, plan revalidation, authorization and stop conditions; AL-560 decision records, action stages and outcome reconciliation; AL-550/551 world-state observation ownership; AL-617 freshness, authorization, branch and pending-effect evidence for recovery; and AL-621 external outcome, retry and state-drift reconciliation.

The missing contract is the **decision-to-effect continuity boundary**: one exact decision and its supporting mutable premises must remain bound to one exact target, command, executor and authorization state while another actor/process may concurrently change target, policy, consent, plan, environment or device state. No dedicated cross-owner assessment determines whether those changes invalidate the selected decision, whether the target can enforce required conditions atomically, and what must happen when a conditional operation is rejected.

This is not a generic TOCTOU detector, lock manager or transaction engine. It is a read-only semantic and evidence contract assessing whether the owner-native execution boundary can enforce mandatory conditions and whether residual race exposure is acceptable under existing governance.

## 2. Canonical ownership and boundaries

| Owner | Canonical responsibility | AL-622 relationship |
|---|---|---|
| AL-071 / AL-073 | Capability, action contract, runtime and actual invocation | Consume binding/CEAA; remain executor/contract owner |
| AL-548 | Goals, plans, decision governance, authorization, stop conditions | Supply decision/plan/authority revisions; retain authority |
| AL-550/551 | World Model and observations | Supply target/environment facts and freshness semantics |
| AL-560 | Cognitive cycles, DecisionRecord, transition and action lifecycle | Supply decision reference; consume invalidation/handoff |
| AL-615 | Exact reasoning-input binding | Supply premises and source revisions |
| AL-617 | Recovery and resume admissibility | Consume continuity evidence during recovery |
| AL-618 | External commitment/consent lifecycle semantics | Supply consent/commitment constraints |
| AL-621 | External operation outcome and retry admissibility | Supply operation identity/outcome references; no overlap in post-effect reconciliation |
| AL-130, AL-144/145 | Trace/provenance and causal diagnostics | Supply canonical events and discrepancy findings |
| Target/provider/device owner | Resource versions, conditional mutation, interlocks and actual effect | Must enforce its own preconditions; remains authoritative |

AL-622 does not create a new decision/action registry, authorization service, world model, policy engine, lock manager, lease service, fencing-token issuer, transaction coordinator, executor, retry scheduler, sensor service, safety controller or event ledger. DEB and CEAA are read-only assessment/interchange contracts, not canonical storage.

## 3. Core semantic model

A Decision–Effect Binding (DEB) is a versioned relation:

`DEB = (decision_ref, decision_revision, intent_ref, action_contract_ref, target_ref, effect_spec_ref, executor_ref, principal_ref, premise_vector, authorization_ref, policy_vector, validity_window, provenance)`

A Conditional Execution Admissibility Assessment (CEAA) is a scoped read-only verdict:

`CEAA = (deb_ref, owner_revision_vector, precondition_matrix, freshness_matrix, authorization_continuity, conditional_enforcement_profile, concurrency_findings, invalidation_rules, residual_race_exposure, disposition, expiry, consumer_scope, provenance)`

A precondition is not merely Boolean. It includes owner, exact resource/subject, predicate, evidence reference, revision/validator, observation interval, freshness rule, comparison semantics, mandatory/optional status and consequence of failure.

## 4. Decision and effect continuity axes

1. Decision validity: selected decision still applies to current task and purpose.
2. Premise continuity: decision-critical mutable premises remain current or safely bounded.
3. Target continuity: target is the same resource and representation/version.
4. Command conformance: dispatched semantic effect remains within approved envelope.
5. Authorization continuity: permission remains applicable at effect time, including revocation ordering.
6. Consent/commitment continuity: current consent and accepted external terms still cover the effect.
7. Executor continuity: runtime, skill, device and capability match approved contract.
8. Conditional enforcement: target evaluates mandatory conditions at protected mutation boundary.
9. Concurrency exposure: intervening changes, concurrent actors and non-atomic boundaries are explicit.
10. Safety envelope: device/environment interlocks and physical conditions remain valid.
11. Temporal validity: observations, authorizations, leases and policies remain within owner-defined windows.
12. Evidence sufficiency: conclusions preserve UNKNOWN, INCOMPARABLE and DISPUTED states.

## 5. Admissibility dispositions

- ALLOW_CONDITIONALLY — mandatory preconditions are represented in target-enforced conditional operation, with current authority and bounded residual exposure.
- ALLOW_WITH_RESTRICTIONS — only narrower effect scope or additional safeguards are admissible.
- REVALIDATE — fresh owner evidence required before proceeding.
- REDECIDE — material premise/effect/goal drift requires a new cognitive decision.
- REAUTHORIZE — current permission/consent must be obtained from canonical owner.
- HUMAN_REVIEW — material ambiguity, consequence or non-atomic exposure requires explicit human judgment.
- BLOCK — known violated precondition, revoked authority, unsafe target drift or mandatory unsupported enforcement prohibits effect.
- UNKNOWN — evidence or owner semantics insufficient; non-permissive.

A CEAA is not an authorization token, execution permit, lock, lease or guarantee that a remote target behaves honestly.

## 6. Conditional enforcement hierarchy

1. Target-side atomic predicate: receiver evaluates expected version/generation and mutation as one protected operation (e.g. compare-and-swap, conditional update, transaction predicate).
2. Owner-defined transaction: all mandatory state and policy predicates protected within one documented transaction boundary.
3. Receiver-enforced monotonic fencing: receiver rejects stale generations/tokens; a client-held lease without receiver enforcement is insufficient.
4. Bounded non-atomic check/use: only where policy permits, consequence is bounded, safeguards exist and residual race exposure is explicitly accepted by authorized owner/human.
5. No enforceable condition: block high-consequence effect; never represent a client-side pre-check as atomic protection.

No universal guarantee is inferred from HTTP, databases, leases or any single provider. Cross-owner atomicity is not assumed.

## 7. Decision-to-effect protocol

1. Pin exact DecisionRecord and AL-615 premise/input revision vector.
2. Define exact target and intended state transition, including exclusions and collateral effects.
3. Resolve canonical owners for every mandatory precondition.
4. Pin target version/generation and validator semantics; reject incomparable revisions.
5. Build decision-critical dependency vector, including policy, authority, consent, plan, environment and executor.
6. Assess observation freshness and temporal validity using owner-defined rules.
7. Revalidate authority and revocation ordering through AL-548/AL-071 owner contracts.
8. Compare current target/environment/executor state with pinned state.
9. Determine whether target-side atomic conditional enforcement exists and covers every mandatory condition.
10. Bind exact conditions into proposed request contract; preserve expected rejection behavior.
11. Evaluate multi-resource atomicity, leases/fencing and rollback/replay risks.
12. Issue CEAA with residual race exposure and exact expiry.
13. Immediately before effect, revalidate owner revisions and authorization continuity as close to dispatch as architecture permits.
14. If supported, require target-side enforcement at actual mutation boundary.
15. On condition failure, preserve rejection and return to owner-specific revalidation/redecision; never silently weaken predicates.
16. Reconcile actual outcome through AL-621 and retain trace through AL-130.

## 8. Failure, drift and recovery semantics

- A pre-check followed by later write is not atomic merely because the time gap is short.
- A strong validator/revision is meaningful only for its owner/resource namespace and declared comparison semantics.
- Wall-clock recency does not prove causal freshness.
- Permission can be stale if revocation is not ordered with protected effect.
- Target-side conditional rejection means protected effect must not be assumed to have occurred; provider-native semantics still govern conclusion.
- If executor silently drops/ignores mandatory conditions, request is non-conforming and must not proceed.
- If multiple resources cannot be mutated atomically, preserve partial-commit exposure; do not invent global transaction guarantees.
- A lease without target-side fencing cannot prevent a paused/stale client from writing later.
- If a material premise changes, old decision is invalidated prospectively; a new decision/authorization is required where appropriate.
- For physical actions, software-level CEAA never overrides certified safety interlocks, emergency stop or operator control.

## 9. Twenty-six detailed procedures

### AL622.01 — Bind decision to proposed effect

**Purpose:** Bind one selected decision to one exact proposed effect, target, principal, purpose and canonical owner.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Resolve AL-560 DecisionRecord, AL-548 goal/plan/authority, AL-073 action contract, AL-621 operation reference and all owner revisions. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Versioned Decision–Effect Binding (DEB) with exact decision, action, target and revision references. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Missing/ambiguous binding remains UNKNOWN/BLOCKED; request owner clarification. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** One DEB refers to exactly one decision revision and one proposed effect scope. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.02 — Normalize protected effect and target

**Purpose:** Describe the precise state transition the action is allowed to cause and the resource whose state is protected.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Separate target identity, selected representation, semantic operation, parameters, intended delta, effect boundaries and collateral effects. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Typed effect specification with explicit exclusions and target references. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Ambiguous target/effect scope prevents admissibility. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Declared effect is no broader than decision and authorization. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.03 — Resolve precondition provenance and ownership

**Purpose:** Identify the canonical owner for each precondition and evidence required to evaluate it.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Map goal, plan, target state, interlock, identity, authorization, consent, resource, dependency and policy preconditions to owners. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Precondition ownership matrix and exact evidence obligations. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Ownerless/unsupported preconditions remain UNKNOWN. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Every mandatory precondition has one declared owner and evidence semantics. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.04 — Pin observed resource versions

**Purpose:** Bind each mutable target/dependency to its owner-declared version, generation, ETag, revision or equivalent validator.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Record validator strength, namespace, resource identity, issuer, observed time, causal scope and comparison semantics. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Version-pinned observation set. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Weak, incomparable, reused or missing validators cannot support exact conditionality. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Version evidence is interpreted only within owner-declared scope. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.05 — Construct decision-state dependency vector

**Purpose:** Identify which facts and versions made the decision valid, rather than pinning irrelevant context indiscriminately.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Derive decision-relevant dependencies from AL-615 bindings, AL-548 assumptions, AL-550/551 observations, policy and target-owner evidence. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Dependency vector with mandatory/optional classification and rationale. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Unknown dependency closure blocks high-consequence effects. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Every decision-critical mutable premise is represented or explicitly excluded with rationale. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.06 — Assess evidence freshness and validity windows

**Purpose:** Determine whether observations remain valid at intended effect boundary.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Apply owner-declared freshness, expiry, event-time, observation-time, causal and maximum-age semantics; do not infer universal TTLs. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Per-dependency freshness and validity assessment. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Stale, expired or unbounded observations require re-observation or block. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Freshness is owner-defined and action-risk-sensitive. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.07 — Reconcile policy and authorization revisions

**Purpose:** Bind exact authorization decision to principal, action, target, purpose, scope, policy generation and revocation evidence.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Consume AL-548/AL-071 owner-native decisions and consistency tokens; preserve decision time and minimum freshness guarantees. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Authorization continuity assessment and policy revision vector. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Revocation/newer policy state invalidates prior permission when owner semantics require it. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Authorization remains distinct from feasibility and decision correctness. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.08 — Bind consent and external commitment constraints

**Purpose:** Ensure proposed effect remains within current consent, assent and external obligation terms.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Compare exact consent/commitment version, actor, recipient, purpose, data scope, time, withdrawal and amendment state. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Consent/commitment applicability matrix referencing AL-618 and canonical owners. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Unknown withdrawal or disputed terms blocks affected effects. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Prior consent does not cover materially changed purpose or scope by default. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.09 — Revalidate plan assumptions and predicted effects

**Purpose:** Compare live action candidate with plan version and assumptions used during deliberation.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Check plan, goal, world-model assumptions, expected effects, safety constraints, resource limits and branch selection against current owners. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Plan-to-effect conformance and drift assessment. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Material plan drift requires return to AL-548/AL-560 for a new decision. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Changed effect cannot inherit approval from an earlier plan by similarity. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.10 — Check capability and execution-environment identity

**Purpose:** Ensure executor capability, runtime, skill version and environment match approved execution contract.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Bind AL-073 skill/runtime version, capability evidence, sandbox, device/actuator identity, deployment state and safety envelope. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Executor conformance evidence. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Unknown runtime identity or capability drift blocks protected effects. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Approved executor identity is bound to exact effect request. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.11 — Assess concurrency and intervening changes

**Purpose:** Determine whether another actor/process changed target state or a decision premise after observation.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Use owner revisions, causal events, transaction snapshots, actor provenance and conflict semantics; preserve partial ordering. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Intervening-change and conflict assessment. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Concurrent mutation or incomparable state requires conditional rejection or owner review. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Wall-clock order alone does not establish absence of interference. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.12 — Assess target-side conditional operation support

**Purpose:** Determine whether receiving owner can enforce preconditions at protected mutation boundary.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Inspect documented If-Match/CAS/transaction/conditional-update semantics, target coverage, comparison strength and behavior when unsupported. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Conditional-enforcement capability profile. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** If target cannot enforce mandatory conditions, classify residual race exposure and block when unacceptable. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Client-side pre-check is never represented as atomic target-side enforcement. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.13 — Assess authorization freshness continuity

**Purpose:** Determine whether permission remains valid through effect boundary, not merely when deliberation began.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Inspect authorization consistency model, revocation ordering, token/receipt freshness, policy generation and owner-supported commit-time check. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Effect-time authorization continuity status. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** If freshness cannot be established, require owner-defined risk handling or human review. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Old AL-548 approval is not automatically current at execution. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.14 — Bind conditional preconditions into action request

**Purpose:** Specify exact observed versions and conditions the target must enforce when applying action.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Map target-owned conditional headers, transaction predicates, generation checks or equivalent request fields to DEB. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Conditional request contract and expected rejection semantics. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Unsupported or silently ignored preconditions invalidate conditional admissibility. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Every mandatory target-side condition is represented in receiver contract. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.15 — Assess multi-resource and cross-owner atomicity limits

**Purpose:** Determine whether effect depends on several resources whose checks/changes cannot be committed atomically together.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Classify single-resource atomicity, transaction boundary, saga/compensation semantics, partial commit and cross-owner consistency guarantees. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Atomicity boundary map and partial-commit exposure. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** No global atomicity claim when resources span independent owners. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Atomicity claims never exceed receiver's documented transaction boundary. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.16 — Assess lease, reservation and fencing evidence

**Purpose:** Evaluate owner-issued lease/reservation/fencing evidence where resource exclusivity is required.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Check issuer, resource scope, generation monotonicity, expiry, renewal, receiver enforcement and stale-token rejection. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Lease/fencing applicability and limitations. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Lease without receiver-side stale-generation rejection cannot alone prevent stale writes. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Fencing works only when protected resource enforces owner-issued generation. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.17 — Check replay, rollback and stale-snapshot hazards

**Purpose:** Determine whether old but authentic decision, authorization receipt, checkpoint or token could be replayed after newer state superseded it.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Compare monotonic generations, revocation epochs, anti-rollback evidence, checkpoint lineage and owner-specific replay rules. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Rollback/replay risk assessment. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Generation reset, incomparable epochs or restored stale state remains UNKNOWN/BLOCKED. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Authenticity of old artifact does not establish current applicability. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.18 — Evaluate safety interlocks and physical effect envelopes

**Purpose:** Bind machine/device actions to current safety state, operating envelope, operator presence and emergency-stop evidence.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Consume device-owner interlock and sensor evidence with timestamps, calibration, mode, location and actuator identity. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Physical-effect admissibility with interlock dependencies. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Missing, stale, contradictory or tripped interlock blocks actuation. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** No cognitive decision overrides a physical safety interlock. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.19 — Assess environmental and situational preconditions

**Purpose:** Check environmental facts that could invalidate planned effect: location, occupancy, temperature, pressure, network, machine mode or external context.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Use sensor/observation owners, calibration and freshness metadata, uncertainty bounds and cross-sensor disagreement. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Situational precondition assessment. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Unobserved/out-of-envelope conditions block or narrow effect scope. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Simulation and predicted state are never substituted for live observation. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.20 — Determine decision invalidation and re-deliberation triggers

**Purpose:** Identify which changes invalidate decision versus merely require updated receipt.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Map dependency changes to semantic relevance, action consequence, authorization and owner-defined invalidation rules. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Invalidation matrix: CONTINUE, REVALIDATE, REDECIDE, REAUTHORIZE, BLOCK or UNKNOWN. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Unknown impact of changed critical premise defaults to revalidation or block. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Materially changed premises cannot be silently absorbed into old decision. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.21 — Issue conditional execution admissibility assessment

**Purpose:** Synthesize exact binding, preconditions, freshness, authorization, target-side enforcement and residual race exposure.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Evaluate mandatory conditions, owner evidence and failure semantics without performing effect. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Versioned Conditional Execution Admissibility Assessment (CEAA). The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Missing critical evidence, unsupported condition enforcement or material conflict yields BLOCK/UNKNOWN. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Conclusion names scope, owner revisions, validity window and evidence ceiling. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.22 — Revalidate immediately before effect boundary

**Purpose:** Define final check sequence immediately before canonical executor submits effect to target.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Compare current owner revisions and authorization continuity with pinned DEB; require target-side atomic preconditions wherever supported. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Final pre-effect revalidation result and exact time/sequence evidence. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Any changed mandatory premise invalidates prior CEAA; no silent proceed. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Last check is as close to effectuation as architecture permits and states residual race windows. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.23 — Handle precondition failure and conditional rejection

**Purpose:** Interpret receiver rejection, version mismatch, failed predicate, revoked authority and unsupported conditionality.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Preserve exact receiver status and failed predicate; route changed facts to canonical owners; require new decision where effect semantics changed. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Typed rejection and recovery path. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Failed precondition is not a transient error to bypass blindly. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Conditional rejection prevents protected effect under receiver's declared semantics. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.24 — Reconcile action/decision drift at dispatch

**Purpose:** Verify actual dispatched command remains identical in semantic scope to approved action candidate.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Compare action type, target, recipient, quantities, units, parameters, payload revision, side effects, timing and executor identity. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Dispatch conformance receipt. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Any material mismatch blocks dispatch and returns to decision/authorization owners. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Executed command cannot exceed approved decision envelope. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.25 — Route unsafe non-atomic operations and human review

**Purpose:** Determine when target lacks atomic conditional enforcement or multiple systems cannot share transaction.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Assess consequence, reversibility, exposure interval, independent safeguards and explicit human approval requirement. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Bounded exception/review package with prohibited assumptions and alternatives. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** High-consequence unresolved race or non-atomic exposure requires human decision or refusal. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Human review is not substitute for missing technical guarantees when policy requires atomicity. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL622.26 — Publish consumer handoff and preserve lifecycle

**Purpose:** Provide exact decision/effect continuity evidence to execution, cycle, recovery, accountability and effect reconciliation owners.

**Inputs:** Exact AL-560 DecisionRecord and revision; AL-615 input-binding and premise references; AL-548 goal/plan/authorization/policy versions; AL-071/073 action contract, runtime and skill references; AL-550/551 target and environment observations; AL-618 consent/commitment references where applicable; target/provider/device resource identifiers and validators; AL-130 trace/provenance events; AL-621 operation identity when available; owner-defined freshness, transaction, interlock and revocation semantics.

**Operations:** Publish consumer-specific DEB/CEAA references, invalidation triggers, rejected assumptions, residual races and post-effect verification obligations. Preserve exact owner, resource namespace, revision, observation/validity interval, provenance, uncertainty and comparison semantics. Do not compare opaque revisions across owners or infer atomicity from a client-side sequence.

**Output:** Immutable handoff package and revalidation obligations. The output is a read-only, versioned assessment with explicit mandatory conditions, residual race exposure, expiry, owner references and revalidation triggers.

**Failure and recovery:** Stale handoff, owner revision change or late revocation requires a new assessment. Preserve the original decision and evidence. Route missing facts to canonical owners; request fresh decision or authorization where required. Never silently weaken a precondition or automatically execute an effect.

**Verification obligation:** Every consumer receives exact permitted inference and explicit non-guarantees. Verify positive and adversarial cases, including concurrent mutation, stale validators, revocation races, executor drift, unsupported conditions, lease expiry and partial cross-resource effects. Scenario status remains NOT_STARTED until executed and independently recorded.

## 10. Consumer contracts

- AL-073 receives DEB/CEAA and remains solely responsible for invoking action through constrained runtime. CEAA is not execution authority.
- AL-548 / AL-071 remain canonical authority and capability owners; AL-622 cannot grant, renew or broaden permission.
- AL-550/551 remain world-state and observation owners; AL-622 consumes exact observation semantics.
- AL-560 receives invalidation/redecision signals and remains cycle/decision lifecycle owner.
- AL-615 remains owner of reasoning input bindings; AL-622 pins but does not rewrite them.
- AL-617 may consume continuity evidence during recovery; AL-622 does not decide resume admissibility.
- AL-618 retains commitment/consent semantics; technical precondition success does not establish assent or discharge.
- AL-621 reconciles actual external effect after dispatch; AL-622 concerns pre-effect continuity and conditionality.
- AL-130 / AL-144/145 retain trace and causal diagnostic ownership.

## 11. Security, privacy and human oversight

Use least-disclosure references to authorization, consent, target and sensor records. Do not copy credentials, secrets, private payloads or unnecessary personal data into DEB/CEAA. Preserve policy and revocation generation references without treating opaque tokens as human-readable facts. Require human review or refusal for high-consequence actions where target-side atomicity, authority freshness, environmental safety or cross-resource consistency cannot be established. Human review cannot override mandatory physical interlocks or policy prohibitions.

## 12. Explicit non-goals

AL-622 does not implement a TOCTOU scanner, authorization engine, policy evaluator, action executor, transaction manager, distributed lock, lease service, fencing-token issuer, compare-and-swap implementation, provider adapter, scheduler, retry engine, sensor, world model, device controller, safety PLC, audit ledger or canonical decision/target registry. It does not claim all targets support conditional writes, serializable transactions, monotonic fencing or globally atomic authorization/effectuation.

## 13. Maturity and acceptance

Documentary maturity L1 only. No runtime, SQL schema, API, provider integration, hardware actuation, benchmark, security certification, empirical validation, formal proof or CI/GitHub Actions run is included. All 104 validation scenarios are NOT_STARTED. Structural acceptance requires 26 procedures with all six mandatory sections, 260 unique invariants, 26 read-only views, 104 scenarios, ten research sources and README/source-index registration.

## 14. Research interpretation

MITRE CWE-367 describes the fundamental check/use race: a resource may change after validation and before use. RFC 9110 §13.1.1 defines If-Match as a target-evaluated strong precondition, commonly used to prevent lost updates; this is a concrete example of receiver-side conditionality, not a universal distributed transaction. The Zanzibar paper demonstrates that authorization consistency requires causal ordering across permission and object changes. Kleppmann's fencing-token analysis shows why an expired lease alone is insufficient: the protected resource must reject stale generations. These sources motivate the contract but do not establish that IThink providers or devices implement such mechanisms.
