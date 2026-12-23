# AL-AR04-628 — Canonical Snapshot Guarantee Conformance and Drift Assurance

**Status:** L1 documentary assurance specification; read-only assessment of canonical-owner snapshot guarantees.  
**Parent:** AL-AR04-627 — Cross-Owner Epistemic Revision Publication and Recovery.  
**Adjacent owners:** AL-614 (task-scoped context snapshot consistency), AL-615 (reasoning input binding), AL-595/207 (temporal semantics), AL-626 (producer/verifier independence).  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE.  
**Architectural identity:** one Cognitive Identity, one unified mind, canonical state owners remain authoritative.

## 1. Repository audit and accepted scope

The initial proposed scope, "Cognitive State Snapshot Consistency and Temporal Reconstruction", is already substantially covered and must not be duplicated:

- **AL-060** owns knowledge lifecycle, archival retention, controlled recall and historical reconstruction from retained versions. It explicitly answers what was known and what answer applied at a specified historical time, preserving gaps and retention/access restrictions.
- **AL-443** owns belief revision, versioned baseline snapshots, historical belief states, valid-time/epistemic-time distinctions and reconstruction of prior epistemic state.
- **AL-546** owns cognitive identity continuity, state snapshots, temporal self-consistency, decision-time evidence, interruption recovery and the rule against retroactively inserting later knowledge into an earlier snapshot.
- **AL-595** owns event-time, record-time, bitemporal knowledge, event ordering, replay and historical reconstruction semantics.
- **AL-600** owns case-local revision coordination, dependency impact and historical reconstruction for revision cases.
- **AL-613** owns claim-centric longitudinal trajectory projections and explicitly distinguishes what occurred, was published, acquired, assessed, authorized and available to a decision process at a cutoff.
- **AL-614** owns task-scoped cross-owner context snapshot consistency, common-cutoff strategies, read-skew detection, causal closure, CCE/CCA/CAS, replay and retirement.
- **AL-615** owns exact reasoning-operation input binding, cutoff, available-versus-consumed distinction, late-arriving information and context drift containment.
- **AL-207** owns temporal interval relations, clock domains, event/knowledge time and temporal constraint reasoning.
- **AL-626** owns general producer/verifier independence semantics; AL-602 owns canonical verification/assurance receipts.

Therefore AL-628 does **not** create another snapshot store, snapshot assembler, temporal database, event history, historical reconstruction engine, context envelope, input binding, claim biography or temporal reasoner.

**Accepted gap:** the repository specifies how a particular task context is assessed (AL-614), what a reasoning operation actually consumed (AL-615), and how historical state is reconstructed (AL-060/600/613), but it does not define a dedicated cross-owner assurance contract for whether the canonical owners' *declared snapshot consistency guarantees themselves* are precisely specified, bound to exact implementations/configurations, independently tested against legal histories, and still valid after implementation or topology drift.

A subsystem may declare "consistent snapshot", "linearizable read", "causal read", "repeatable read" or "snapshot isolation" while leaving object scope, transaction scope, replica route, failure model, allowed anomalies, clock assumptions or version boundary unspecified. The label alone cannot be consumed as a guarantee. A correct local owner receipt may prove that an owner returned a particular revision; it does not prove that the owner’s advertised consistency model is implemented or that a multi-object read obeyed it.

AL-628 fills this gap with a **Snapshot Guarantee Conformance Assessment**: a read-only, evidence-bound evaluation of the owner's guarantee contract and the evidence supporting that contract. It provides capability receipts to AL-614 and assurance evidence to AL-626/AL-602. It does not execute tests in this stage and does not mutate owner data.

## 2. Why this is distinct from AL-614 and AL-627

| Dimension | AL-614 | AL-627 | AL-628 |
|---|---|---|---|
| Primary question | Can these exact owner snapshots form an admissible task-scoped context? | Can one logical epistemic revision be published/recovered across owners? | Is the owner’s declared snapshot guarantee precisely scoped, evidenced and still conformant? |
| Unit of assessment | One task/cycle context assembly | One logical revision transaction | One owner implementation/interface guarantee profile |
| Inputs | Owner snapshot receipts, dependency receipts, index manifests, task contract | Revision intent, participant capability, prepare/commit/abort receipts | Guarantee contract, implementation/configuration identity, operation histories, fault model and checker evidence |
| Output | CCE/CCA/CAS and consistency class | Publication/recovery manifest and closure | Version-bound conformance profile and capability receipt |
| Does not own | Canonical source data and global transaction manager | Canonical revision semantics and owner-local writes | Snapshot acquisition, context assembly, transaction execution or test infrastructure |

AL-614 may consume an AL-628 profile when evaluating a CCE. If no valid profile exists, AL-614 must preserve the owner-declared limitations and downgrade its context consistency conclusion as required. AL-628 never upgrades an AL-614 context from its own assessment alone.

AL-627 evaluates transaction publication capability (durable prepare, commit/abort and idempotent local effects). AL-628 evaluates read/snapshot semantics (what a read may observe, under which topology, isolation and failure conditions). These capabilities are orthogonal; one does not imply the other.

## 3. Canonical ownership and boundaries

- **AL-113/423 and all canonical data owners:** own the underlying data, snapshot APIs, version tokens and local consistency behavior.
- **AL-614:** owns task-scoped context consistency and read-skew classification; consumes SGCR by exact revision.
- **AL-615:** owns reasoning input binding and records actual use; consumes snapshot capability references but does not validate the owner implementation.
- **AL-595/207:** own temporal semantics, clocks, event ordering and interval relations; AL-628 consumes their definitions.
- **AL-626:** owns general producer/verifier separation; AL-628 uses its independence dimensions and does not create a parallel verifier architecture.
- **AL-602:** owns verification/assurance receipts.
- **AL-599:** owns formal artifact integrity and proof admission.
- **AL-130/145/182/183:** own provenance, event history and diagnostics.
- **AL-086/087:** retain external audit and assurance-case governance.
- **AL-420:** may sequence review workflow; it does not become a conformance scheduler or test executor.

AL-628 owns only assessment schemas, profile semantics, evidence-to-guarantee correspondence and read-only verdict projections. It does not own any canonical data, implementation, API, event log, snapshot token, clock, test runner, fault injector, checker service, deployment, policy authority or audit ledger.

## 4. Normative consistency vocabulary

Consistency labels are not interchangeable and are not a single scalar hierarchy. The exact model is a set of histories allowed by a specification. Two models may be incomparable: a pass under one model does not prove a pass under another.

The profile may include, when explicitly relevant:
- linearizability / strict serializability;
- serializability;
- snapshot isolation;
- repeatable read;
- read committed;
- causal consistency;
- sequential consistency;
- session guarantees (read-your-writes, monotonic reads, monotonic writes, writes-follow-reads);
- bounded staleness;
- eventual convergence;
- owner-local stability with no cross-owner coherence claim.

The profile must name the formal definition and scope. A label such as "strong consistency" is insufficient unless its legal histories, operations, data scope, concurrency and failure assumptions are explicit.

**Important distinctions:**
1. Linearizability of one object does not establish serializability of multi-object transactions.
2. Serializability does not automatically impose real-time order.
3. Snapshot isolation is not serializability; write skew may be permitted.
4. Causal consistency preserves causal order, not a global total order.
5. Session guarantees do not imply cross-session guarantees.
6. A monotonic version token is not automatically a causal clock.
7. A successful write acknowledgement is not proof of visibility to every replica.
8. Read-your-writes is scoped to the declared session/client and routing semantics.
9. A timestamp is not a linearization point unless the implementation contract justifies it.
10. A local snapshot token does not imply a cross-owner common snapshot.

## 5. Snapshot Guarantee Assessment Contract

The **Snapshot Guarantee Assessment Contract (SGAC)** binds:
- canonical owner and object/partition identity;
- API operation and query/transaction shape;
- implementation/build/schema/configuration identity;
- topology, replica roles, routing and cache path;
- declared consistency model and exact normative definition;
- object scope, transaction scope, multi-object scope and session scope;
- legal histories, allowed anomalies and forbidden anomalies;
- read/write acknowledgement and visibility semantics;
- failure model and recovery assumptions;
- clock, timestamp, logical sequence and version-token semantics;
- evidence required, independent checker, coverage and conclusion ceiling;
- validity interval, expiry and drift triggers.

The SGAC is a versioned assessment contract, not a new registry or owner API. It references canonical owner documentation, configuration manifests and test evidence.

## 6. Guarantee profile and evidence model

### 6.1 Declared Snapshot Guarantee Profile (DSGP)

DSGP = (owner_ref, implementation_ref, interface_ref, configuration_digest, topology_ref, operation_scope, model_ref, legal_history_spec, allowed_anomalies, forbidden_anomalies, failure_model_ref, temporal_assumptions, validity_window, evidence_refs, version)

### 6.2 Snapshot Conformance Test Matrix (SCTM)

SCTM partitions coverage across operation classes, consistency dimensions, data scopes, concurrent workloads, replica paths, failures, version/configuration variants and model-specific anomalies. Each cell is REQUIRED, OPTIONAL, NOT_APPLICABLE_WITH_REASON, UNTESTED or TESTED_WITH_EVIDENCE. No single percentage can conceal a missing mandatory cell.

### 6.3 Operation history

A history contains invocation and completion boundaries, operation type, client/session identity, arguments, result, observed version, owner/replica path, sequence metadata and causal dependencies. An incomplete history cannot be silently treated as a legal history. A timeout is UNKNOWN unless owner evidence establishes the outcome.

### 6.4 Evidence independence

Evidence is assessed across separate dimensions: test generator, execution path, checker implementation, oracle specification, fault controller, clocks, data path, control plane, reviewer and source of expected behavior. Shared code or infrastructure creates correlation even if the tools are named differently. AL-626 provides the general producer/verifier framework.

### 6.5 Conformance verdicts

- **CONFORMS_WITHIN_SCOPE:** every mandatory tested history is accepted by the named checker, required coverage is met, independence is adequate and no unresolved in-scope counterexample exists.
- **CONFORMS_WITH_RESTRICTIONS:** only a narrower scope/configuration/workload is supported; restrictions are explicit.
- **DECLARED_ONLY:** owner declaration exists but independent conformance evidence is insufficient.
- **EVIDENCE_INCOMPLETE:** mandatory evidence or coverage is missing.
- **VIOLATION_OBSERVED:** at least one valid in-scope history violates a forbidden property.
- **INCONCLUSIVE:** history, checker, clock or failure evidence cannot support a verdict.
- **MODEL_INCOMPARABLE:** compared model labels do not establish an ordering or implication.
- **VERSION_UNBOUND:** test evidence cannot be tied to the current implementation/configuration.
- **CONTRACT_DRIFT:** current owner behavior/configuration differs materially from assessed profile.
- **STALE:** validity window expired or a drift trigger invalidated evidence.
- **CONFLICTED:** materially contradictory evidence remains unresolved.
- **REVOKED:** owner or governance authority withdrew the contract or evidence.

A verdict always states its conclusion ceiling. Finite tests with no counterexample do not prove universal correctness. A valid in-scope counterexample is sufficient to refute a universal guarantee claim within that scope.

## 7. Conformance assessment algorithm

1. Freeze SGAC and exact owner implementation/configuration identity.
2. Normalize the declared model using its normative definition.
3. Decompose the guarantee into operation, object, transaction, session, temporal and failure dimensions.
4. Define legal histories and forbidden anomaly predicates.
5. Build SCTM and identify mandatory uncovered cells.
6. Assess workload representativeness and checker fitness.
7. Map producer, checker, oracle, fault controller, clock, data path and reviewer dependencies.
8. Acquire already-produced test histories and exact test environment receipts; AL-628 does not run tests.
9. Validate history integrity and completeness.
10. Evaluate each history against the declared model and scope.
11. Preserve counterexamples, inconclusive results and disagreements.
12. Compare tested version/configuration with the currently declared owner version.
13. Apply expiry and drift triggers.
14. Issue per-dimension verdicts and an exact conclusion ceiling.
15. Publish SGCR to AL-614 and assurance evidence references to AL-626/AL-602.
16. Retire or suspend the profile when evidence expires, implementation changes or a counterexample invalidates its scope.

## 8. Required failure semantics

| Condition | Required result |
|---|---|
| Owner says "strong consistency" without model definition | DECLARED_ONLY / CONTRACT_AMBIGUOUS |
| Test environment cannot be bound to current build | VERSION_UNBOUND |
| Checker cannot distinguish unknown from absent | CHECKER_LIMITED |
| Test histories omit invocation/completion intervals | HISTORY_INCOMPLETE |
| Mandatory anomaly class is not covered | EVIDENCE_INCOMPLETE |
| Owner tests and independent tests share the same unexamined oracle | INDEPENDENCE_INSUFFICIENT |
| One valid in-scope history violates a forbidden property | VIOLATION_OBSERVED |
| Model names are not formally comparable | MODEL_INCOMPARABLE |
| Configuration or replica route changed | CONTRACT_DRIFT / REASSESSMENT_REQUIRED |
| Clock assumptions exceed tested bounds | CLOCK_ASSUMPTION_UNVERIFIED |
| Only healthy-path tests exist | CONFORMS_WITH_RESTRICTIONS or DECLARED_ONLY |
| Profile expiry or material trigger occurred | STALE |
| Conflicting in-scope results remain | CONFLICTED |
| AL-614 asks for a guarantee stronger than this profile | AL-614 must downgrade or mark the context UNVERIFIABLE |

## 9. Twenty-seven detailed procedures

### AL628.01 — Declare the snapshot guarantee assessment scope

**Purpose:** Define the exact owner, interface, data scope, read operation and intended consistency claim to assess.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Bind canonical owner identity, object/partition scope, API operation, query shape, workload class, deployment topology, failure model, policy and assessment purpose. Separate owner-local snapshot behavior from cross-owner claims. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Snapshot Guarantee Assessment Contract (SGAC). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Ambiguous scope yields SCOPE_UNRESOLVED; no generic guarantee is inferred. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Every later test and conclusion is bounded to one explicit operation and owner scope. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.02 — Resolve the canonical snapshot owner and implementation

**Purpose:** Ensure the assessed behavior belongs to the exact canonical implementation, not a proxy, cache or similarly named service.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Resolve owner, service, storage engine, API endpoint, replica role, version/build, configuration, schema, deployment and routing path. Record intermediary caches and gateways separately. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Snapshot Implementation Identity (SII). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Unbound version, endpoint or replica identity yields VERSION_UNBOUND. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Every evidence item is tied to the exact owner implementation and access path. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.03 — Collect the owner-declared consistency contract

**Purpose:** Capture what the owner explicitly promises, including the conditions and exclusions.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Extract consistency model, read/write semantics, object scope, transaction scope, replica behavior, visibility bounds, causal/session guarantees, anomaly allowances, failure behavior and documented limitations. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Declared Snapshot Guarantee Profile (DSGP). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Missing or ambiguous guarantee wording yields DECLARED_ONLY or CONTRACT_AMBIGUOUS. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** The declared profile is preserved verbatim by reference and normalized without strengthening it. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.04 — Normalize consistency model vocabulary

**Purpose:** Map local terminology to precise model definitions without assuming that similar labels mean identical guarantees.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Resolve model definition, operation histories admitted by the model, real-time constraints, causal closure, session guarantees, transaction isolation and anomaly set. Record incompatible or incomparable models explicitly. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Normalized Consistency Model (NCM). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Unmappable terminology yields MODEL_UNRESOLVED; incomparable models remain incomparable. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Every normalized label points to a normative definition and exact interpretation. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.05 — Decompose guarantee dimensions

**Purpose:** Prevent one broad label from concealing different guarantees for different operations or data scopes.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Assess separately read-your-writes, monotonic reads, monotonic writes, session order, causal visibility, atomic visibility, repeatable reads, snapshot isolation, serializability, linearizability, durability and bounded staleness where applicable. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Guarantee Dimension Matrix (GDM). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Unspecified dimension remains UNKNOWN, not PASS. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Every dimension is independently classified with operation, scope and evidence. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.06 — Specify the declared failure model

**Purpose:** Identify which failures the guarantee claims to tolerate and which invalidate it.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Record node crash, process pause, network partition, delayed/reordered/duplicated messages, clock skew, replica lag, leader change, storage restart, restore, compaction, schema migration, backup recovery and partial region failure. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Failure Model Profile (FMP). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Unspecified failure domain limits the claim to the tested healthy conditions. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** No conclusion extends beyond explicitly represented failure assumptions. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.07 — Bind the guarantee to a configuration and topology

**Purpose:** Ensure the guarantee is not detached from the configuration that makes it true.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Pin replication factor, quorum/read-write policy, isolation settings, consistency flags, cache policy, routing, failover, topology, clock assumptions, durability settings and feature flags. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Configuration Binding Record (CBR). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Configuration drift or incomplete capture yields CONFIGURATION_UNBOUND. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** The conformance result applies only to the pinned configuration digest. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.08 — Define observable operations and history semantics

**Purpose:** Make the behavior testable as a history of invocations, completions, results and version observations.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Define read/write/compare-and-set/transaction/session operations; record invocation and completion intervals, client identity, process/session order, response, version token and causal metadata. Distinguish timeout, error, unknown and successful acknowledgement. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Operation History Contract (OHC). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Missing operation boundaries or ambiguous response semantics yields HISTORY_INCOMPLETE. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** The same operation history can be checked against a declared model without hidden assumptions. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.09 — Define model-specific legal histories and forbidden anomalies

**Purpose:** Translate the owner promise into falsifiable history constraints.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Specify legal sequential/causal/linearizable/snapshot/serializable histories as appropriate; enumerate forbidden lost updates, stale reads, fractured reads, write skew, read skew, causality violations, non-monotonic visibility and acknowledged-write loss. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** History Conformance Oracle Specification (HCOS). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** No precise oracle yields ORACLE_UNRESOLVED. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Every verdict names the model, operation subset, assumptions and checked anomaly classes. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.10 — Establish evidence independence and oracle fitness

**Purpose:** Prevent the owner from validating its own claim solely through the same unexamined mechanism.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Classify documentation, owner self-tests, implementation inspection, independent workload generator, external checker, fault-injection controller, result reviewer and shared dependencies. Assess common code, shared clocks, shared control plane, shared data path and correlated failure. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Conformance Evidence Independence Assessment (CEIA). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Correlated producer/oracle path or unqualified checker yields INDEPENDENCE_INSUFFICIENT. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Independence is multidimensional; a separate process or model name alone does not establish it. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.11 — Construct a versioned conformance test matrix

**Purpose:** Ensure tests cover every required guarantee dimension and failure class.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Cross product operation class, consistency dimension, topology, failure model, concurrency pattern, version/configuration and expected oracle. Mark required, optional, not applicable and untested cells with rationale. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Snapshot Conformance Test Matrix (SCTM). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** A mandatory uncovered cell yields COVERAGE_INCOMPLETE. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Coverage is explicit by dimensions and cannot be hidden by a single pass rate. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.12 — Assess test workload representativeness

**Purpose:** Determine whether the workload can expose the anomalies the contract forbids.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Compare generated operations, concurrency, key/partition distribution, transaction shape, session dependencies, duration, retry behavior, read/write ratios and fault timing with declared production use. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Workload Representativeness Assessment (WRA). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Workload mismatch limits the conclusion to the fixture workload. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Every coverage claim states workload boundaries and known blind spots. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.13 — Assess checker completeness and soundness limits

**Purpose:** Establish what the conformance oracle can and cannot detect.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Review model formalization, operation parser, unknown handling, incomplete history treatment, search bounds, partial-order reasoning, checker version, false-positive/negative risks and test fixtures. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Checker Fitness Record (CFR). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Checker limits or unbounded state-space truncation yield CHECKER_LIMITED. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** A checker pass proves only the checked history conforms under the checker model and assumptions. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.14 — Reconcile observed histories against declared guarantees

**Purpose:** Compare actual operation histories with legal histories and forbidden anomaly predicates.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Consume independently recorded histories, exact binary/configuration, fault schedule, clock/sequence metadata and checker result. Distinguish observed violation, inconclusive history, legal history within test scope and untested behavior. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Observed Conformance Finding (OCF). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Malformed, incomplete or unverifiable history yields INCONCLUSIVE. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** One observed counterexample is sufficient to refute a universal guarantee within its stated scope; absence of counterexamples in finite tests is not proof of universal correctness. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.15 — Separate consistency from availability and durability

**Purpose:** Prevent a strong read guarantee from being misrepresented as a complete storage guarantee.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Assess availability during partition/failure, acknowledged-write durability, persistence after restart, recovery point, recovery time and read consistency independently. Bind each to separate evidence. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Consistency-Durability-Availability Separation (CDAS). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Missing independent evidence keeps each dimension UNKNOWN. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** No dimension is inferred from another dimension's pass. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.16 — Assess clock and timestamp assumptions

**Purpose:** Prevent timestamp ordering from being treated as causal or linearizable evidence without a valid clock model.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Record clock source, monotonicity, synchronization, offset bounds, drift, precision, leap behavior, timestamp assignment point, logical clock or version vector semantics, and failure under clock discontinuity. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Clock Assumption Assessment (CAA). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Unknown clock domain or unbounded offset blocks time-based ordering claims. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Wall-clock order alone never proves causality or a linearization point. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.17 — Assess replica and cache semantics

**Purpose:** Ensure the tested read path is the same path that the guarantee covers.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Identify leader/follower/replica selection, stale-read options, cache layers, invalidation, read repair, quorum routing, replica lag, session stickiness and fallback routing. Record whether tests bypass any production intermediary. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Replica and Cache Path Assessment (RCPA). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Unobserved intermediary yields PATH_INCOMPLETE. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** A guarantee is scoped to the complete observed read path, not only the storage engine in isolation. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.18 — Assess transaction and multi-object boundaries

**Purpose:** Determine whether a guarantee for one object extends to a multi-object or multi-partition read.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Test read sets, write sets, transaction boundaries, cross-partition visibility, predicate reads, write skew, phantom behavior, read-only transaction snapshots and atomic visibility of multi-object updates. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Multi-Object Guarantee Assessment (MOGA). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** No evidence for cross-object behavior limits claim to single-object operations. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Single-key linearizability cannot be generalized to multi-key serializability. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.19 — Assess causal and session guarantees

**Purpose:** Verify dependency visibility across sessions, clients and replicas.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Track happens-before relations, read-from dependencies, write propagation, session tokens, causal metadata, read-your-writes and monotonic-read sequences. Distinguish causal consistency from total ordering and real-time ordering. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Causal and Session Conformance Record (CSCR). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Missing dependency edges yields CAUSALITY_UNVERIFIABLE. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Only observed or owner-declared causal dependencies may be used; no causal edge is invented from timestamps alone. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.20 — Assess failover and recovery conformance

**Purpose:** Check whether guarantees survive topology and leadership transitions.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Test failover, leader replacement, replica catch-up, process restart, storage recovery, stale replica rejoin, membership change, backup restore and resynchronization against the declared contract. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Failover Conformance Assessment (FCA). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Untested transitions remain OUT_OF_SCOPE or UNKNOWN. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** A guarantee observed before failover cannot automatically be assumed after failover. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.21 — Assess schema and implementation version drift

**Purpose:** Detect when evidence no longer applies to the deployed implementation.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Bind source revision, binary digest, storage engine version, API schema, migration revision, feature flags, dependencies and runtime configuration. Compare current identity with the assessed identity. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Snapshot Contract Drift Report (SCDR). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Any material unassessed change yields REASSESSMENT_REQUIRED. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Evidence is never silently carried across materially different versions or configurations. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.22 — Assess temporal validity and evidence expiry

**Purpose:** Determine when a conformance claim ceases to be usable.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Set validity window, review triggers, release changes, configuration changes, topology changes, known incidents, checker updates, threat-model changes, evidence age and owner contract revision. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Conformance Validity Envelope (CVE). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Expired or trigger-invalidated evidence yields STALE or REASSESSMENT_REQUIRED. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** A prior pass is historical evidence, not perpetual proof of current behavior. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.23 — Reconcile contradictory evidence and counterexamples

**Purpose:** Preserve disagreements between documentation, owner tests, independent tests and production observations.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Bind each result to exact environment and model. Classify direct counterexample, scope mismatch, stale result, checker disagreement, configuration mismatch, reproduction failure and unresolved conflict. Retain all competing evidence. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Conformance Conflict Dossier (CCD). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Unresolved contradiction yields CONFLICTED; no majority vote or score resolves it. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** A valid in-scope counterexample cannot be outvoted by many non-equivalent pass reports. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.24 — Produce a bounded conformance verdict

**Purpose:** State the strongest conclusion justified by the evidence.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Combine scope, normalized model, version/configuration binding, test coverage, oracle fitness, independence, observed histories, drift and unresolved conflicts. Issue per-dimension verdicts and explicit excluded claims. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Snapshot Guarantee Conformance Verdict (SGCV). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Insufficient evidence yields DECLARED_ONLY, INCONCLUSIVE or UNKNOWN. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Every verdict includes exact scope, version, assumptions, evidence and conclusion ceiling. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.25 — Publish evidence to AL-614 and AL-626 without replacing them

**Purpose:** Make assessed capability available to context consistency evaluation and independent outcome verification.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Expose read-only profile and evidence references for AL-614 CCE/CCA assessment; expose producer/verifier independence and checker evidence references to AL-626/AL-602. Notify canonical owner when contract drift or a counterexample is observed. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Snapshot Guarantee Capability Receipt (SGCR). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Missing owner acknowledgement leaves propagation pending under existing owners. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** Consumers use only the exact profile revision and validity envelope; no guarantee is strengthened during handoff. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.26 — Audit, reproduce and close the conformance assessment

**Purpose:** Ensure the verdict can be independently reconstructed and properly retired.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Reassemble exact profile, implementation identity, test matrix, histories, fault schedule, checker, independence analysis, findings, drift events, review and closure references. Record all unresolved dimensions and next review triggers. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Snapshot Guarantee Audit Bundle (SGAB). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Missing evidence, reviewer or scope binding yields AUDIT_INCOMPLETE. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** An auditor can reconstruct why a guarantee was accepted, limited, rejected or retired. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

### AL628.27 — Govern liveness, retest scheduling and escalation

**Purpose:** Ensure material drift and counterexamples trigger review without implying automatic conformance.

**Inputs:** Canonical owner identity and interface contract; exact implementation/build and configuration; declared consistency guarantee and normative model; operation and transaction scope; topology and replica routing; clock/version semantics; failure assumptions; owner-produced histories and test evidence; checker and oracle versions; AL-626 independence findings; AL-602 verification receipts; AL-130/145/182/183 provenance; AL-614 context contract and AL-615 binding references where applicable.

**Operations:** Evaluate review deadlines, evidence expiry, owner change notices, incident triggers, resource limits and retest requests. Route work to AL-420 and canonical owners with stable references; preserve pending state. Preserve the exact owner claim, implementation identity, test history, model definition, checker, failure schedule, evidence dependencies and limitations. Separate owner declaration from independently observed behavior. No test is executed and no canonical owner data is changed by this documentary stage.

**Output:** Conformance Review and Escalation Assessment (CREA). Output is a read-only conformance assessment and evidence reference. It is not a runtime guarantee, snapshot token, authorization, context envelope or proof of correctness outside its exact scope.

**Failure and recovery:** Exhausted resources or unavailable reviewer yields SUSPENDED/REVIEW_REQUIRED. Preserve failed, incomplete, contradictory and inconclusive evidence. Reassess only against the exact revised owner contract and implementation. A new implementation or configuration does not inherit an earlier pass without explicit compatibility evidence.

**Verification obligation:** No timeout, scheduled review or owner silence can renew a conformance verdict. Test the declared model against legal and forbidden histories, including concurrency, replica routing, clock uncertainty, crashes, partitions, failover, stale reads, retries, multi-object transactions and version/configuration drift. Structural checks are not empirical conformance tests; all scenarios remain NOT_STARTED until executed and independently reviewed.

## 10. Integration contracts

- **AL-614:** consumes the exact SGCR revision to bound CCE/CCA consistency claims. A missing or expired profile causes a downgrade or UNVERIFIABLE result; it never creates an automatic pass.
- **AL-615:** binds the exact AL-614 envelope and records actual reasoning use. AL-628 does not duplicate the RIB/IUR.
- **AL-627:** supplies transaction publication capability references where a snapshot assessment depends on revision commits; transaction prepare capability does not imply read consistency.
- **AL-626/AL-602:** provide producer/verifier independence and assurance receipt boundaries; AL-628 contributes owner-specific conformance evidence without creating a second verifier authority.
- **AL-595/207:** supply clock, temporal and causal semantics. AL-628 consumes them and does not implement a clock or temporal reasoning engine.
- **AL-086/087:** retain external audit and integrated assurance case ownership.

## 11. Explicit non-goals

AL-628 does not create a snapshot database, temporal database, event log, history store, context assembler, context envelope, retrieval engine, cache invalidator, transaction coordinator, test runner, fault injector, consistency checker service, clock service, schema registry, deployment controller, CI workflow, GitHub Actions pipeline, assurance-case engine or second mind. It does not run tests against production or mutate canonical owner data. It does not guarantee that any existing owner is linearizable, serializable, causally consistent or correct; those are assessed only with version-bound evidence.

## 12. Maturity and acceptance

L1 documentary assurance specification. Structural acceptance requires 27 detailed procedures with six mandatory sections each, 260 unique invariants, 26 read-only projections, 104 validation scenarios, ten research sources and README/source-index registration. All 104 scenarios remain NOT_STARTED. No empirical conformance, formal proof, benchmark, runtime integration, database migration, test execution, CI or GitHub Actions run is claimed.

The stage is accepted only as a specification of how to assess declared snapshot guarantees. A future implementation requires owner-specific interface agreements, exact deployment identities, independent test histories, qualified model checkers, failure-injection infrastructure and reviewer authorization. No current owner receives a stronger guarantee merely because AL-628 exists.
