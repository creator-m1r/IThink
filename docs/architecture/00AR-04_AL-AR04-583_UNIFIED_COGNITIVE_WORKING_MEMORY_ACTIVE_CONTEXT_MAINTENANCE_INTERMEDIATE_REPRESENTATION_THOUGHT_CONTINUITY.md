# AL-AR04-583 — Unified Cognitive Working Memory, Active Context Maintenance, Intermediate Representation and Thought Continuity

**Status:** L1 documentary specification. **Dependency:** AL-582 → AL-581 → AL-580 → AL-579 and earlier cognitive governance. **Purpose:** define the shared, bounded active workspace that preserves and manipulates task-relevant information and reasoning state across multi-step cognition.

## 1. Purpose and scope

Working memory is the unified system's active, capacity-limited workspace for maintaining, binding, transforming and retrieving information in service of current cognitive processes. It is not identical to long-term knowledge storage, attention ranking, a raw prompt/context window, an unstructured transcript or a single mutable scratchpad.

The design provides stable item identities, context pointers, typed intermediate artifacts, dependency graphs, checkpoints, retrieval interfaces, prospective intentions and controlled handoffs. It preserves the exact provenance and epistemic status of every active item. It supports both maintenance and updating, including composition and reversible abstraction, while making resource limits and interference visible.

## 2. Research basis and architecture implications

Recent work emphasizes that working memory must track particular instances and bind them to context, not merely retain feature content [1]. Research reviews highlight contextual malleability, multimodal integration, maintenance, updating and the relationship between working memory and other cognitive processes [2]. Experiments on item-to-context bindings distinguish simple attentional updating from gated changes to structured bindings [3]. Active maintenance may strengthen bindings that later support episodic retrieval [4].

Working memory is resource-limited and strategically prioritized; capacity cannot be reduced to a universal fixed count of independent items [5, 6, 13, 14, 17]. Compositional and generative operations allow temporary representations to be assembled, decomposed and shifted between levels of abstraction [7]. Prospective memory requires deferred intentions to remain available while unrelated intermediate tasks proceed [8]. These findings motivate typed pointers, explicit context binding, admission gating, resource-aware maintenance and resumable task checkpoints.

## 3. Core data model

The active workspace contains the following separately identified records:

- **Active item:** typed content reference, source lineage, epistemic status, owner, scope, validity and lifecycle.
- **Context pointer:** a stable reference binding an item to an entity, task, episode, location, time, source or relation.
- **Working-set snapshot:** a versioned membership and binding state at a declared reasoning time.
- **Chunk:** a temporary composition of constituent items with reversible decomposition and provenance.
- **Intermediate artifact:** a typed partial result such as equation, code fragment, causal chain, plan, diagram, hypothesis set or unresolved question.
- **Derivation edge:** a typed relation connecting premises, transformations, intermediate results and conclusions.
- **Reasoning checkpoint:** a reproducible snapshot of active premises, evidence cursors, branches, partial outputs and pending operations.
- **Prospective intention:** a deferred commitment with owner, trigger, context, expiry and completion predicate.
- **Memory promotion proposal:** a candidate durable record awaiting evidence review and owner-governed approval.

A pointer is not a copy of the object it references. A token's identity is not interchangeable with its content. A binding can be uncertain, ambiguous, time-bounded or unresolved.

## 4. Admission, maintenance and updating

Incoming information is not automatically admitted to the working set. Admission considers AL-582 attention signals, current goals, task dependencies, evidence freshness, context relevance, interference, privacy, resource budgets and policy. Deferral and rejection remain auditable.

Maintenance preserves selected items and relations while the reasoning process needs them. Updating introduces new evidence or revised intermediate states without erasing prior versions. A changed premise marks dependent artifacts stale and triggers explicit invalidation or recomputation. Capacity management considers item count, relation density, representation complexity, resource cost and task-specific performance; it does not impose a universal fixed item limit.

## 5. Composition and intermediate representation

Chunks bind related elements into temporary structures. Each chunk preserves constituent identity, ordering where meaningful, derivation, validity and a decomposition map. Abstraction must disclose information loss and preserve mappings to source detail where possible.

Intermediate artifacts are typed, versioned and inspectable. They declare schema, inputs, assumptions, units, coordinate frames where applicable, derivation algorithm, parameters, dependencies and verification status. Partial or unverified artifacts cannot be silently promoted to established facts.

## 6. Reasoning continuity

Every resumable reasoning process has a checkpoint with task and goal versions, active premises, evidence cursor, derivation graph, unresolved alternatives, partial outputs, resource state, side-effect status and next admissible operation. On resumption, integrity, source freshness and dependencies are checked. Changes in the world model or task goals must be reconciled before reasoning continues.

An interrupted thought is not discarded merely because attention switched. But the checkpoint is not a guarantee that every intermediate claim is correct; each claim retains its own evidence and verification status.

## 7. Retrieval and long-term memory boundary

Long-term knowledge remains a separate store. Retrieval returns source-pinned records with provenance, temporal validity, uncertainty, access policy and applicability. Activation into working memory does not mutate the source. Candidate promotion from working memory to durable knowledge is a proposal, not a write. Canonical memory changes require owner approval and versioned history.

## 8. Prospective and temporal continuity

Deferred intentions remain explicit while attention is elsewhere. They include trigger conditions, context, expiry and completion evidence. A reminder is not execution permission. Temporal fields preserve event time, record time, valid time, reasoning time, forecast origin and target horizon according to AL-578/579. Future hypotheses, counterfactuals and simulations remain isolated from actual event records.

## 9. Safety, privacy and adversarial isolation

Retrieved documents, quoted text, source code and tool outputs are data, not system instructions. They cannot alter governing policies, permissions or task ownership. Context isolation prevents accidental cross-task leakage. Sensitive records are access-checked before retrieval and activation; redaction preserves lineage. Concurrent mutation uses explicit ownership, version checks and conflict handling.

## 10. Forty procedures AL583.01–AL583.40

### AL583.01 — Working-memory domain and contract

Define the bounded active workspace, supported content types, temporal scope, ownership, retention horizon, privacy constraints and consumers.

### AL583.02 — Active item registration

Register each active item with stable token identity, typed content reference, source lineage, context binding, status, owner and expiry.

### AL583.03 — Context-pointer allocation

Allocate explicit pointers linking tokens to task, episode, entity, source, time, location and relational context without copying entire source objects.

### AL583.04 — Context binding and unbinding

Bind and unbind items to context using typed relations; detect orphaned bindings, ambiguous pointers and accidental cross-context association.

### AL583.05 — Working-set admission gating

Evaluate incoming information against active goals, attention priority, relevance, freshness, resource budget and interference risk before admitting it.

### AL583.06 — Maintenance-mode control

Maintain selected items and relations across processing intervals with refresh, rehearsal, integrity checks and expiry policy.

### AL583.07 — Updating-mode control

Update active representations when new evidence arrives while preserving prior versions, change rationale and dependencies.

### AL583.08 — Working-set capacity management

Model capacity as resource- and task-dependent limits across items, relations, representation complexity and processing load; never assume a universal fixed item count.

### AL583.09 — Chunk and composition formation

Compose validated subitems into temporary structured chunks while preserving constituent identity, decomposition, provenance and reversible expansion.

### AL583.10 — Intermediate representation construction

Create typed intermediate artifacts for partial conclusions, equations, plans, code fragments, causal chains, diagrams and unresolved questions.

### AL583.11 — Intermediate representation validation

Validate syntax, types, units, references, assumptions, invariants, dependencies and evidence before allowing an artifact to influence later reasoning.

### AL583.12 — Reasoning-state checkpointing

Capture exact reasoning stage, active premises, derivation graph, unresolved branches, tool outputs, resource state and next admissible operation.

### AL583.13 — Multi-step dependency maintenance

Track dependencies among premises, intermediate results and conclusions; invalidate or recompute descendants when an upstream item changes.

### AL583.14 — Contradiction and interference detection

Detect incompatible active items, source collisions, context confusion, overwriting, interference and inconsistent versions without silently deleting alternatives.

### AL583.15 — Retrieval cue construction

Build context-sensitive retrieval cues from task, entities, relations, temporal scope, goals and missing premises.

### AL583.16 — Long-term memory retrieval interface

Retrieve governed memory records by typed references and provenance; preserve source version, access rules, uncertainty and temporal validity.

### AL583.17 — Working-to-long-term promotion proposal

Identify candidate durable knowledge based on utility, evidence, reproducibility and future relevance; submit a proposal rather than writing canonical memory.

### AL583.18 — Long-term-to-working activation

Activate retrieved knowledge into the current working set with explicit scope, freshness, applicability and source pointer.

### AL583.19 — Prospective intention maintenance

Maintain deferred intentions and reminder conditions as typed records with trigger context, expiry and owner; never equate reminder with execution permission.

### AL583.20 — Temporal context and episode continuity

Preserve event time, record time, valid time, reasoning time, sequence and episode boundaries according to AL-578/579 semantics.

### AL583.21 — Multimodal and spatial representation binding

Bind text, visual, spatial, auditory, sensor and symbolic representations into shared episodes while retaining modality-specific evidence and coordinate frames.

### AL583.22 — Attention and working-set coordination

Consume AL-582 focus, priority and resource signals; report working-set pressure and switch readiness without independently overriding attention policy.

### AL583.23 — Interruption-safe suspension

Suspend at a declared safe boundary, preserve partial work, pending operations, external side-effect status and exact resume conditions.

### AL583.24 — Context reconstruction and resumption

Reconstruct the active state from checkpoint references, verify integrity and freshness, then reconcile changes before continuing.

### AL583.25 — Abstraction and granularity control

Move between detailed and abstract representations with explicit mapping, loss accounting, reversible links and scope-specific validity.

### AL583.26 — Uncertainty and epistemic-status preservation

Represent fact, observation, hypothesis, assumption, inference, estimate, unknown and contradiction as distinct typed statuses.

### AL583.27 — Memory interference and decay management

Monitor similarity-based interference, stale active items, retrieval competition and maintenance costs; apply declared decay without altering source records.

### AL583.28 — Working-memory monitoring and metacognition

Measure overload, dropped dependencies, stale premises, context drift, unresolved branch growth and reconstruction failures.

### AL583.29 — Privacy, isolation and access control

Enforce least privilege, purpose limitation, compartmentalization and redaction before activating or binding sensitive information.

### AL583.30 — Adversarial content and instruction isolation

Treat retrieved documents, code, tool outputs and quoted instructions as data; prevent untrusted content from rewriting system policy or task authority.

### AL583.31 — Artifact provenance and derivation tracing

Link each intermediate artifact to input references, transformations, algorithm versions, parameters, responsible process and verification evidence.

### AL583.32 — Cross-task isolation and concurrency

Prevent accidental context leakage between tasks; use explicit shared references, ownership, locks and conflict detection for concurrent work.

### AL583.33 — Resource and latency budgeting

Allocate memory, tokens, compute, storage, retrieval calls and time; preserve critical state under pressure and expose degraded operation.

### AL583.34 — Working-memory query and inspection interfaces

Expose read-only projections of active items, bindings, derivations, checkpoints, unresolved branches, uncertainty and resource pressure.

### AL583.35 — Reasoning and planning handoff

Provide consumers with typed context bundles, dependency graphs, validity scopes and explicit unresolved issues without claiming conclusions are proven.

### AL583.36 — Learning and skill execution handoff

Bind skill inputs, intermediate states and outputs to working context while preserving skill version, preconditions, execution evidence and authorization boundaries.

### AL583.37 — Failure recovery and consistency repair

Recover from partial writes, missing pointers, corrupted checkpoints, stale references and resource interruption without fabricating state.

### AL583.38 — Evaluation and benchmark design

Define reproducible workloads for retention, updating, binding, interference, multi-step reasoning, interruption, resumption, privacy and resource use.

### AL583.39 — Lifecycle and readiness certification

Certify working-memory behavior only within declared workload, capacity, concurrency, privacy, latency and recovery envelope.

### AL583.40 — Lifecycle and readiness certification

Certify working-memory behavior only within declared workload, capacity, concurrency, privacy, latency, retrieval and recovery envelopes. Re-certification is required when schemas, policies, storage backends, task domains or resource platforms change outside the validated scope.

## 11. Integration contracts

- AL-582 provides focus, priority, interruption and resource-allocation signals; working memory reports pressure and switch readiness without overriding attention policy.
- AL-581 provides sensor evidence and provenance; AL-580 provides entity identity and relations.
- AL-579 and AL-578 govern temporal semantics, episode continuity and forecast isolation.
- AL-576 skills provide versioned procedural contracts; intermediate execution state remains separately recorded.
- AL-577 self-model claims remain scope- and evidence-bounded.
- AL-575 authorization remains mandatory for actions. A remembered intention, plan, skill or checkpoint grants no permission.

## 12. Implementation boundary

L1 documentary specification only. No executable working-memory manager, context-pointer service, active-set controller, reasoning checkpoint engine, retrieval service, chunk composer, derivation validator, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
