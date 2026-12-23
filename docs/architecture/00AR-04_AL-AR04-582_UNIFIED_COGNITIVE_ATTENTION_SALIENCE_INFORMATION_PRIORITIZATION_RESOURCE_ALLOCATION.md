# AL-AR04-582 — Unified Cognitive Attention, Salience Detection, Information Prioritization and Cognitive Resource Allocation

**Status:** L1 documentary specification. **Dependency:** AL-581 → AL-580 → AL-579 and prior AL-AR04 cognitive governance. **Purpose:** establish a unified, inspectable mechanism for selecting what the cognitive system processes, when it switches focus and how limited resources are allocated.

## 1. Purpose and scope

Attention is the system-level regulation of priority among active representations, goals, observations, hypotheses and tasks. It is not a separate agent, an arbitrary scalar score, a reward function, a scheduler alone or a permission mechanism. It is a shared cognitive control function that coordinates what receives processing depth, working-set residency, time, memory bandwidth, tool calls and human review.

The system must balance **stability** (protecting useful ongoing focus from distraction) and **flexibility** (switching when context, goals, risk or evidence justify it). It must not collapse goal relevance, bottom-up salience, surprise, uncertainty, urgency, risk, information value and resource cost into one opaque number.

## 2. Research basis and design interpretation

Research on cognitive control distinguishes task focus from switch readiness and describes adaptive regulation of stability and flexibility [1]. Contemporary reviews of attentional capture describe interaction among top-down goals, bottom-up salience and selection history [2]. Meta-analytic work treats attention control as a measurable, multi-component ability rather than a single simplistic mechanism [3]. Cognitive control research emphasizes context-sensitive selection and monitoring of ongoing behavior [4].

Surprise has multiple formal definitions: prediction mismatch, change-point surprise, confidence-corrected surprise and information-gain surprise are not interchangeable [6]. Bayesian surprise models relate attention to belief change, not merely rarity or sensory intensity [7]. Priority-structure accounts describe attention as organizing activated contents for broader use [14]. These findings motivate an inspectable component model with explicit policy and context.

## 3. Unified attention model

Each candidate carries independent fields for:
- goal relevance and task dependency;
- sensory/semantic salience and novelty;
- prediction mismatch and surprise type;
- consequence severity, urgency and irreversibility;
- uncertainty and expected information value;
- deadlines, freshness and dependency blocking;
- processing cost, resource demand and switching cost;
- privacy, authorization and policy constraints;
- source provenance, confidence and evidence status.

A policy produces a ranked or partially ordered candidate set. The ranking is an operational choice under declared constraints, not a probability, truth value, moral value or authority grant. Component values remain available for explanation, calibration and audit. Ties and incomparable candidates are permitted; a fabricated total order is not required.

## 4. Priority composition

A policy may use weighted sums, lexicographic tiers, constrained optimization, rules, Pareto ordering or hybrid methods. It must declare:
1. component definitions, units and direction;
2. normalization and calibration domain;
3. missing/unknown handling;
4. weights or precedence rules;
5. hard constraints and protected work;
6. tie-breaking and fairness;
7. refresh and decay rules;
8. sensitivity and override policy.

Unknown is not silently converted to zero. A salience score is not a probability. A priority rank is not a forecast of success. Risk severity is distinct from likelihood. Urgency does not prove that an input is trustworthy. Untrusted content cannot modify priority policy.

## 5. Focus, interruption and switching

The focus controller maintains a focus set, protected task commitments, current processing depth, interruptibility state and checkpoint. Interruption is evaluated using source trust, evidence quality, severity, urgency, reversibility, deadline, uncertainty, switching cost and current task state.

Switch decisions compare continue, pause, safely preempt, switch, parallelize, defer, ask for clarification or escalate. A switch must preserve the previous task's checkpoint and partial results. A resumed task must validate checkpoint integrity, dependency freshness and changes in the world model. Switching is not completion; pausing is not cancellation; a checkpoint is not a memory promotion.

## 6. Resource allocation

The resource manager accounts for compute, memory, bandwidth, storage, time, tool calls and human attention. Hard limits are never exceeded to improve a soft priority. Scheduling includes dependencies, deadlines, aging, fairness, starvation prevention, resource reservation expiry and safe overload behavior.

Parallel processing is permitted only where independence or safe partitioning is established. Shared mutable state, conflicting side effects and duplicate irreversible work require serialization or explicit coordination. The attention mechanism itself does not execute physical actions and cannot bypass AL-575 authorization.

## 7. Information value and exploration

Value of information estimates whether additional evidence is expected to improve a decision or reduce a relevant uncertainty, compared with acquisition cost, delay, risk and resource use. It is task-specific and approximate. Information gain is not identical to task utility. Exploration is bounded, purposeful and distinct from distraction; exploitation relies on current evidence and active goals. Active observation follows AL-581 and any physical actuation remains separately authorized.

## 8. Memory and checkpoint interfaces

Attention determines active processing, not durable retention. Checkpoints preserve enough state for reproducible resumption: task and goal versions, focus scope, evidence cursor, assumptions, partial outputs, unresolved questions, resource ownership and side-effect status. Long-term memory candidates are submitted through governed memory procedures; no automatic canonical memory write follows from salience, repetition or attention activation.

## 9. Feedback, fairness and adversarial resilience

The system measures missed important signals, false interruptions, switch cost, resumption quality, starvation, deadline performance, resource efficiency, calibration and overload. It monitors fixation, distraction, repeated deferral and blind spots. Priority injection, urgency spoofing, repetition attacks, salience flooding and reward manipulation are treated as adversarial inputs. Overrides are scoped, attributed, expiring and auditable.

## 10. Forty procedures AL582.01–AL582.40

### AL582.01 — Attention domain and operating contract

Define the bounded set of candidate contents, tasks, events, goals, hypotheses and processes eligible for attention, including exclusions, privacy constraints and latency requirements.

### AL582.02 — Candidate registration

Register each attention candidate with stable identity, source references, task/context, owner, lifecycle, required resources and expiry conditions.

### AL582.03 — Goal-derived priority estimation

Estimate relevance to active goals, task dependencies, deadlines and declared success predicates without treating goal relevance as factual certainty.

### AL582.04 — Bottom-up salience estimation

Estimate perceptual or semantic salience from novelty, intensity, contrast, rarity and change while retaining modality and context limitations.

### AL582.05 — Selection-history influence

Represent recent selections, repeated interruptions, prior usefulness and habituation as a separate influence rather than folding them invisibly into salience.

### AL582.06 — Surprise and prediction-error assessment

Compare observed evidence with time- and context-scoped expectations; distinguish prediction mismatch, change-point probability, confidence-corrected surprise and information gain.

### AL582.07 — Risk and consequence assessment

Estimate consequence severity, irreversibility, time sensitivity and uncertainty of failure; escalate safety-critical signals without inventing numerical probabilities.

### AL582.08 — Uncertainty and information-value estimation

Estimate whether further attention or observation could reduce decision-relevant uncertainty, with explicit assumptions, cost and approximation error.

### AL582.09 — Priority composition

Combine goal relevance, salience, surprise, risk, information value, deadlines, dependencies and resource costs using an inspectable, versioned policy.

### AL582.10 — Priority calibration and normalization

Define comparable scales, units, context-specific calibration, missing-value handling and sensitivity analysis; avoid false precision.

### AL582.11 — Attention focus establishment

Select a focus set and processing depth subject to task constraints, resource limits, minimum coverage and protected commitments.

### AL582.12 — Focus maintenance and distraction resistance

Maintain selected focus while monitoring interruption thresholds, changing evidence and explicit reasons to reconsider current work.

### AL582.13 — Interruptibility assessment

Determine whether an event may interrupt current processing based on urgency, severity, reversibility, deadlines, confidence and switching cost.

### AL582.14 — Task switching decision

Compare continuation, pause, switch, parallelize, defer and request-clarification options; record the reason and expected cost.

### AL582.15 — Switch-cost estimation

Estimate context reconstruction, lost intermediate state, dependency delay, cache invalidation and restart costs before switching.

### AL582.16 — Preemption and safe suspension

Suspend work at a reproducible checkpoint, preserve partial results and side effects, and distinguish pausable from non-interruptible operations.

### AL582.17 — Context checkpointing

Capture task identity, goal, assumptions, evidence cursor, reasoning state, unresolved questions, resource ownership and resume conditions.

### AL582.18 — Resumption and context reconstruction

Restore a pinned checkpoint, validate freshness and dependencies, reconcile changed evidence and avoid assuming the world remained unchanged.

### AL582.19 — Working-set and context-window management

Allocate bounded active context across goals, evidence, working hypotheses and intermediate artifacts while retaining durable references to omitted material.

### AL582.20 — Cognitive resource budgeting

Allocate CPU, memory, bandwidth, tool calls, time and human attention across candidates with declared budgets and hard limits.

### AL582.21 — Scheduling and fairness

Schedule eligible work with deadline, priority, aging, dependency, fairness and starvation-prevention rules.

### AL582.22 — Parallel attention coordination

Permit bounded parallel processing only when tasks are independent or safely partitioned; prevent conflicting ownership and duplicated irreversible work.

### AL582.23 — Attention decay and refresh

Update priority as deadlines, evidence freshness, goal relevance, novelty and uncertainty change; define decay functions and refresh triggers.

### AL582.24 — Attention capture and anomaly escalation

Detect salient or anomalous inputs that merit review without allowing adversarial stimuli or noisy sources to seize control indefinitely.

### AL582.25 — Exploration versus exploitation allocation

Balance goal-directed processing with information-seeking exploration using explicit uncertainty, opportunity cost and exploration budget.

### AL582.26 — Value-of-information evaluation

Estimate expected decision improvement from additional evidence, compare acquisition cost and risk, and expose approximation limits.

### AL582.27 — Attention feedback and outcome evaluation

Compare selected focus with task outcomes, missed signals, unnecessary switches, delay and resource consumption.

### AL582.28 — Metacognitive monitoring of attention

Detect overload, fixation, distraction, repeated deferral, blind spots, stale focus and mismatch between declared and actual resource use.

### AL582.29 — Human attention and approval routing

Route decisions requiring human judgment with urgency, context, evidence, options, deadline and reason for escalation.

### AL582.30 — Attention policy governance

Version priority policies, thresholds, weights, fairness rules and override procedures; require owner approval for canonical policy changes.

### AL582.31 — Privacy and sensitive-content attention controls

Apply purpose limitation, minimization, access control and sensitive-content handling before candidate activation and cross-context reuse.

### AL582.32 — Adversarial and manipulation resistance

Detect priority injection, urgency spoofing, repetition attacks, salience flooding, source impersonation and reward manipulation.

### AL582.33 — Attention provenance and explainability

Record candidate evidence, component scores, policy version, constraints, alternatives, selection rationale and subsequent outcome.

### AL582.34 — Attention-to-memory interface

Decide what deserves durable indexing or a memory proposal while separating attention activation from retention and canonical memory writes.

### AL582.35 — Attention-to-reasoning interface

Provide selected evidence, focus scope, uncertainty, time budget and interruption context to reasoning processes through typed contracts.

### AL582.36 — Attention-to-planning and execution boundary

Expose priorities and schedule recommendations to planning while preserving capability, permission and AL-575 execution authorization boundaries.

### AL582.37 — Failure containment and graceful degradation

Handle scheduler failure, resource exhaustion, missing priority features and corrupted checkpoints with safe fallback and explicit reduced service.

### AL582.38 — Evaluation and benchmarking

Define workload, interruption, multitask, deadline, fairness, distraction, resource and adversarial benchmarks with reproducible metrics.

### AL582.39 — Lifecycle and readiness certification

Certify attention policy only for declared workload, resource envelope, operating context, fairness constraints and measured acceptance criteria.

### AL582.40 — Attention lifecycle and readiness certification

Certify an attention policy only for declared workload, resource envelope, operating context, fairness constraints, interruption profile, privacy scope and measured acceptance criteria. Expire certification when policy, model, resource platform or operating domain changes beyond the validated envelope.

## 11. Integration contracts

- AL-576 skill artifacts may declare resource needs and estimated execution costs; the attention system does not rewrite skill definitions.
- AL-577 self-model may provide evidence-scoped capability and limitation estimates; perceived capability does not grant access or authority.
- AL-578/579 temporal semantics govern deadlines, event time, record time, freshness, forecast origin and resumption.
- AL-580 supplies entity and relation identity; attention candidates do not create canonical entities.
- AL-581 supplies observation provenance and uncertainty; non-detection does not become absence.
- AL-575 remains the exclusive action authorization boundary. Attention priority never authorizes execution.

## 12. Implementation boundary

L1 documentary specification only. No executable attention controller, scheduler, priority engine, working-memory manager, task preemption service, resource allocator, policy-learning service, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
