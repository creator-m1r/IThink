# AL-AR04-571 — Unified Cognitive Workspace, Distributed Functional Processing and Global Information Integration

**Status:** L1 documentary specification. **Dependency:** AL-570 → AL-569 → AL-568 → AL-567 → AL-566 → AL-565 → AL-564 → AL-563 → AL-562 → AL-561 → AL-560. **Architecture:** one unified cognitive system with multiple specialized functional domains; not a multi-agent society. **Governance:** no autonomous canonical writes or permission escalation.

## 1. Purpose

AL-571 defines how a unified digital brain can distribute work among specialized functional domains while preserving one coherent task state, shared goal hierarchy, provenance, uncertainty and governance. It introduces two complementary scales:

- **Local functional processing:** each domain performs bounded operations near its own representation and expertise, maintains a local workspace, validates its artifacts and reports its limitations.
- **Global integration:** a shared, capacity-limited cognitive workspace admits selected artifacts, aligns semantics, detects dependencies and contradictions, constructs task-level situation representations and selectively broadcasts relevant updates.

The objective is not to centralize every intermediate operation. Nor is it to let autonomous modules become separate minds. Functional domains are components of one system, subordinate to shared goals, global constraints and a single event/audit model.

## 2. Research basis and biological analogy limits

Cephalopod research describes distributed neural organization in which arm circuits perform substantial local sensorimotor processing while central structures coordinate behavior and learning. The 2017 review of cephalopod cognition emphasizes both distributed processing and central tracking/coordination [Research 159, refs 1–3]. Work on octopus robotics argues that centrally specifying every movement degree of freedom is computationally impractical and motivates hierarchical local control [refs 4–6]. These are useful design analogies for local computation and central coordination, not evidence that software domains should be conscious, biologically equivalent or independently authoritative.

Global Workspace and Global Neuronal Workspace theories describe specialized processors and broad availability/broadcast of selected information. Their empirical and theoretical claims remain debated; AL-571 borrows the engineering concepts of selective admission, bounded shared workspace and broadcast, without claiming to implement consciousness [refs 7–12].

Distributed systems research supplies additional engineering constraints: partial failure, network partitions, clock uncertainty, event ordering, replicated state, consistency models, idempotency, backpressure and access control. A unified cognitive workspace must explicitly represent these constraints rather than assume perfect communication or instantaneous shared state.

## 3. Architectural distinctions

1. Local autonomy is bounded functional autonomy, not independent authority.
2. Local processing is not global acceptance.
3. Global admission is not canonical memory certification.
4. Message delivery is not receipt; receipt is not validation; validation is not acceptance.
5. Similarity is not identity; ontology mapping is not proof of equivalence.
6. Multiple domain outputs are not independent evidence if they share upstream sources.
7. Consensus is not truth.
8. Global coherence is not forced agreement.
9. Workspace broadcast is not unrestricted data disclosure.
10. A local summary is not the source record.
11. Global synthesis is not permission to erase dissent.
12. Distributed state is not instantaneously consistent.
13. Event time is not necessarily causal order.
14. A network partition is not evidence that an unavailable domain has no relevant result.
15. Partial availability is not full coverage.
16. Replay is not the original execution.
17. Biological inspiration is not biological equivalence.
18. Global workspace availability does not imply phenomenal consciousness.
19. Candidate publication is not canonical knowledge update.
20. A unified system can contain specialized domains without becoming a multi-agent architecture.

## 4. Unified architecture

The architecture contains five interacting planes:

### 4.1 Functional-domain plane

A registry defines bounded domains such as perception/input interpretation, language, mathematics, spatial reasoning, causal analysis, episodic retrieval, semantic memory, procedural reasoning, planning, verification, scientific inquiry and explanation. These are functional labels, not mandatory processes or claims about exact brain anatomy.

Each domain has a contract, local workspace, versioned state, resource budget, access policy, processing procedures, quality gate and event stream. A domain can abstain, return partial output or report unavailable capability.

### 4.2 Exchange plane

All inter-domain communication uses typed envelopes. An envelope includes message ID, sender/recipient, task and goal IDs, purpose, schema version, artifact references, provenance, valid/observation/transaction time where applicable, access label, authority, expiry, idempotency key and delivery state.

Payload minimization is mandatory. A recipient receives only the data and context required for its declared operation. Large or sensitive source records are referenced through access-controlled locators rather than copied into every message.

### 4.3 Global workspace plane

The global workspace is a bounded, task-conditioned integration area. It is not the database of all knowledge and not a universal broadcast bus. Admission requires contract validation, provenance, scope, access, temporal validity, evidence status and relevance to active goals. Salience ranking considers novelty, consequence, uncertainty reduction, dependency impact and resource cost.

The workspace maintains a versioned set of candidate artifacts, active context, unresolved conflicts, missing dimensions, integration hypotheses and broadcast events. Eviction never destroys source records or unresolved audit obligations.

### 4.4 Integration and coherence plane

Integration aligns concepts, entities, units, time, spatial frames, evidence dependencies and claims. Every mapping is versioned and carries confidence, provenance and unresolved alternatives. Cross-domain evidence independence is assessed through shared datasets, cohorts, instruments, authorship, pipelines and upstream artifacts.

The coherence ledger classifies relations as AGREEMENT, CONTRADICTION, PARTIAL_OVERLAP, SCOPE_INCOMPARABLE, TEMPORAL_DIVERGENCE, ENTITY_AMBIGUITY, UNIT_MISMATCH, MODEL_DISAGREEMENT or INSUFFICIENT_COVERAGE. It does not force a single answer when domains address different questions or use incompatible assumptions.

### 4.5 Governance and observability plane

Global and local events are append-only and carry version lineage. Access, privacy, licensing, retention, human approval and owner-gated memory updates apply at every boundary. Read-only audit views expose state without mutating it.

## 5. Local processing protocol

For each local task, a domain: (1) validates request scope and authority; (2) creates a bounded workspace; (3) selects compatible inputs; (4) constructs domain-native representations while retaining source values; (5) executes declared procedures; (6) records intermediate states and assumptions; (7) assesses uncertainty and anomalies; (8) forms typed candidate artifacts; (9) validates them; (10) checkpoints local state; and (11) publishes a minimal result envelope.

Local processing may continue when unrelated domains are unavailable, provided the local contract permits it. The output must disclose missing cross-domain context and must not claim global completeness.

## 6. Global integration protocol

The global coordinator receives envelopes and validates identity, schema, sender authority, access, expiry, provenance, scope and semantic status. It then resolves entity and ontology references, aligns units and time, detects upstream evidence dependence, compares conflicts, assesses task relevance and admits eligible candidates to the workspace.

Integration creates a task-level representation whose claims point back to local artifacts. It preserves disagreement, unknowns, rejected candidates and missing domain coverage. Only approved workspace updates are broadcast, and each broadcast is recipient-scoped.

## 7. Distributed consistency and failure

Local domains may have different update rates and temporarily divergent state. AL-571 does not require strong global consistency for every intermediate representation. Instead, each artifact states its consistency requirement: LOCAL_ONLY, EVENTUAL, CAUSAL, VERSION_PINNED or TRANSACTIONAL. The system detects stale versions, missing events and concurrent writes.

A merge is permitted only when schemas and semantics are compatible and conflict policy is satisfied. Otherwise branches remain separate. Retries are bounded and idempotent where possible. Network partition, domain failure and clock uncertainty create explicit degraded states. Recovery uses checkpoints and event replay; unavailable source events are never fabricated.

## 8. Attention, resource and communication control

Local and global schedulers share goal priorities and hard constraints but use separate budgets. Local domains control their bounded processing; the global coordinator allocates workspace capacity, integration bandwidth, concurrency and broadcast fan-out. Backpressure is explicit. High-priority safety signals have an escalation path. Starvation, priority inversion, queue growth, duplicate work and excessive fan-out are monitored.

## 9. Learning, memory and authorization boundaries

Domains can propose improvements to their procedures and mappings. Proposals require episodes, counterexamples, regression tests, impact analysis and owner approval. Global synthesis can propose a memory update, but canonical consolidation follows AL-567 governance and cannot be performed by a local domain or workspace coordinator.

No local or global component may infer permission from task priority, confidence, domain expertise or message receipt. External side effects require the AL-570 authorization boundary. Restricted information cannot be broadcast merely because it would improve integration.

## 10. Forty procedures AL571.01–AL571.40

### AL571.01 — Functional-domain registry

Maintain a versioned registry of functional domains with purpose, scope, capabilities, input/output contracts, authority, resource limits, data-access policy and declared dependencies.

### AL571.02 — Local workspace creation

Create an isolated domain workspace with task identity, context snapshot, local state version, evidence references, pending obligations and bounded resource budget.

### AL571.03 — Local input filtering

Select incoming information using declared domain relevance and contract compatibility while retaining rejected-item reasons and pointers for later review.

### AL571.04 — Domain-specific representation

Transform accepted inputs into domain-native representations without discarding original values, units, source references, uncertainty or semantic status.

### AL571.05 — Local inference and processing

Execute only the domain's declared processing procedures, preserving premises, assumptions, intermediate states, rule versions and failure outcomes.

### AL571.06 — Local uncertainty assessment

Assess missing data, measurement limits, model assumptions, ambiguity, confidence calibration and domain-specific uncertainty separately.

### AL571.07 — Local anomaly and contradiction detection

Detect anomalies, contradictions, out-of-distribution inputs and conflicts with local history without silently correcting source records.

### AL571.08 — Local candidate artifact formation

Produce typed candidate artifacts with claims, evidence links, scope, context, uncertainty, lineage, expiry and validation requirements.

### AL571.09 — Local quality gate

Validate candidate schema, provenance, scope, units, temporal validity, access labels and domain-specific quality conditions before publication.

### AL571.10 — Local state checkpointing

Persist a versioned local checkpoint with event offset, workspace state, pending work, resource state and recovery metadata.

### AL571.11 — Cross-domain request routing

Route a typed question or artifact request to eligible domains using declared capability, scope, access and dependency contracts.

### AL571.12 — Information exchange envelope

Wrap every inter-domain exchange with sender, recipient, task, schema version, purpose, authority, provenance, time, expiry and access label.

### AL571.13 — Subscription and relevance matching

Match published artifacts to registered subscriptions and active goals without broadcasting every internal state to every domain.

### AL571.14 — Selective publication

Publish only the minimum artifact and context required by the recipient, retaining source pointers and access constraints.

### AL571.15 — Acknowledgement and delivery tracking

Track delivery, receipt, validation, rejection, timeout and retry separately; never infer consumption from successful transport.

### AL571.16 — Conflict detection across domains

Identify incompatible claims, entity identities, units, temporal scopes, assumptions and model outputs across domains.

### AL571.17 — Semantic alignment and ontology mapping

Map concepts and relations between domain ontologies with explicit mapping confidence, provenance, version and unresolved alternatives.

### AL571.18 — Entity and identity reconciliation

Resolve cross-domain references using identity evidence and context; retain ambiguity and avoid merging entities solely by lexical similarity.

### AL571.19 — Temporal and spatial alignment

Align observations and claims by valid time, observation time, spatial frame, granularity and temporal transformation assumptions.

### AL571.20 — Cross-domain evidence independence

Detect shared datasets, sources, instruments, cohorts, derivations and upstream artifacts so correlated outputs are not counted as independent confirmation.

### AL571.21 — Global workspace admission

Admit candidate artifacts to the bounded global workspace only after relevance, quality, authority, access and conflict checks.

### AL571.22 — Global salience and priority

Rank workspace candidates by goal relevance, novelty, consequence, uncertainty reduction, dependency impact and resource cost, with transparent rationale.

### AL571.23 — Global integration and synthesis

Construct a coherent task-level situation representation from admitted local artifacts while preserving source distinctions, disagreement and missing dimensions.

### AL571.24 — Global broadcast and targeted dissemination

Disseminate approved workspace updates to eligible domains using scoped subscriptions, versioned events and recipient-specific payloads.

### AL571.25 — Global coherence and contradiction management

Maintain a coherence ledger that records agreement, contradiction, partial overlap, incomparable scope and unresolved conflict without forced consensus.

### AL571.26 — Distributed attention arbitration

Allocate processing and workspace capacity across local domains based on goal priority, urgency, uncertainty, consequence, diversity and starvation risk.

### AL571.27 — Global context and state synchronization

Synchronize only required global state and version references; detect stale local views, concurrent updates, missing events and divergence.

### AL571.28 — Distributed scheduling and parallelism

Schedule independent local work concurrently while respecting dependency edges, resource budgets, ordering constraints and cancellation propagation.

### AL571.29 — Failure isolation and degraded operation

Isolate failed or unreachable domains, preserve unaffected local work and report missing coverage; prevent a partial network from appearing complete.

### AL571.30 — Recovery, replay and reconciliation

Recover from checkpoints, replay event streams, reconcile divergent versions and preserve both branches when deterministic merge is not justified.

### AL571.31 — Global decision and authority boundary

Prepare cross-domain decisions with evidence and uncertainty; require explicit owner authorization for canonical writes and external side effects.

### AL571.32 — Feedback and local learning proposals

Convert reviewed outcomes into local improvement proposals with evidence, counterexamples and regression requirements; do not self-activate changes.

### AL571.33 — Global memory handoff

Submit approved, provenance-complete artifacts to AL-567 memory governance through the canonical owner workflow; no direct write.

### AL571.34 — Security, privacy and information-flow control

Enforce least privilege, purpose limitation, compartmentalization, license constraints and declassification checks at every domain boundary.

### AL571.35 — Observability and audit reconstruction

Record event lineage, local and global versions, routing, transformations, admission, rejection, conflict and broadcast decisions for replay.

### AL571.36 — Resource and communication governance

Budget local compute, global integration, message volume, workspace capacity, storage and bandwidth; prevent uncontrolled fan-out.

### AL571.37 — Workspace lifecycle and expiry

Expire, archive or retain workspace artifacts under explicit policy while preserving source records, unresolved conflicts and audit requirements.

### AL571.38 — Human review and escalation

Escalate high-impact conflicts, uncertain mappings, restricted data, irreversible decisions and cross-domain safety issues to designated owners.

### AL571.39 — Global consistency assessment

Assess task-level coherence by dimension, report unresolved disagreement and coverage gaps, and avoid a universal scalar consistency score.

### AL571.40 — Cognitive workspace closure

Close a workspace only after local obligations are dispositioned, global synthesis is checked, broadcasts are accounted for, state is checkpointed and unresolved work has an owner.

## 11. Required artifacts and schemas

FunctionalDomain, DomainContract, DomainCapability, LocalWorkspace, LocalStateVersion, LocalInputDecision, DomainRepresentation, LocalInferenceTrace, LocalUncertaintyRecord, LocalAnomaly, CandidateArtifact, LocalQualityGate, LocalCheckpoint, InterDomainRequest, ExchangeEnvelope, Subscription, DeliveryReceipt, AcceptanceDecision, SemanticMapping, EntityResolution, TemporalAlignment, EvidenceDependencyGraph, WorkspaceAdmission, GlobalWorkspaceSnapshot, SalienceAssessment, SituationRepresentation, BroadcastEvent, CoherenceEntry, AttentionAllocation, DistributedSchedule, ResourceBudget, BackpressureEvent, DomainHealth, PartitionState, RecoveryPlan, ReplayRecord, ReconciliationDecision, GovernanceDecision, LearningProposal and WorkspaceClosure.

Each artifact includes stable ID, schema version, source lineage, task/project identity, domain identity, event sequence, valid and observed times where relevant, access label, authority, uncertainty, status and revision. Immutable source artifacts are never replaced by normalized or integrated projections.

## 12. Acceptance criteria

An implementation design must demonstrate: local processing under bounded contracts; typed and access-controlled exchange; selective workspace admission; reversible semantic mappings; evidence-dependency detection; preservation of contradiction and uncertainty; bounded global broadcast; explicit partial-failure states; versioned checkpoints and replay; resource/backpressure control; owner-gated canonical updates; and reconstructible local-to-global provenance.

## 13. Implementation boundary

L1 documentary specification only. No distributed runtime, message broker, shared workspace database, ontology mapper, global scheduler, consensus protocol, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
