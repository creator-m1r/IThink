# AL-AR04-630 — Cross-Owner Contract Composition, Compatibility and End-to-End Guarantee Derivation

**Maturity:** L1 documentary architecture and proof-obligation specification. **Status:** Draft; no implementation or empirical conformance claim.

## 1. Architectural purpose and accepted gap

IThink already has canonical contracts and owner-specific assurance. AL-071 owns evidence applicability/revocation; AL-075 authority boundaries; AL-087 assurance cases and assumption governance; AL-602 verification receipt interoperability; AL-604 reasoning artifact interchange; AL-612 epistemic lifecycle correspondence; AL-616 result semantics; AL-617 recovery admissibility; AL-625 runtime assumption validity; AL-627 revision publication; AL-628 owner-local snapshot guarantee conformance; AL-629 causal propagation and dependency-closed visibility.

These do not, by themselves, provide one explicit owner-neutral protocol for determining whether assumptions and guarantees of several heterogeneous canonical contracts compose into a requested end-to-end property. Individually conforming components do not automatically form a conforming composition: local guarantees are conditional on environment assumptions, and the composed environment must satisfy those assumptions. Composition must preserve interface types, scopes, failure semantics, timing, resources, uncertainty and evidence limitations.

AL-630 specifies this missing assessment layer. It does not own underlying contracts, verify implementations, issue permissions, run solvers, execute components or publish knowledge. It constructs a version-bound, read-only composition assessment from canonical owner records and explicit proof obligations.

## 2. Scope and unit of assessment

The unit is one **composition candidate**: exact canonical component contracts, directed interfaces, an environment boundary, explicit composition topology/operator, a requested top-level property and pinned contract/configuration revisions. It is not a runtime service; it assesses whether exact contracts compose under explicit assumptions and whether the requested system-level guarantee follows.

Every candidate MUST identify exact owners and contract/interface/schema/implementation/configuration revisions; topology and operator; environment boundary, external actors and shared resources; typed assumptions and guarantees with scope, modality, quantifiers, units, horizon and validity; separate safety, progress, performance, availability, durability, security, privacy and epistemic dimensions; proof obligations/evidence; intended consumer and purpose. A receipt is not authorization.

## 3. Normative contract semantics

A component contract is conditional: under declared environment assumptions, component behavior satisfies declared guarantees. AL-630 MUST NOT treat assumptions as unconditional facts or guarantees as unconditional promises when the native contract is conditional.

Conceptually Cᵢ = (Aᵢ, Gᵢ, Iᵢ, Sᵢ, Vᵢ), where A is typed assumptions, G typed guarantees, I interface, S scope/failure semantics and V exact version/configuration binding. This is semantic notation, not a new storage schema.

Composition is admissible only when (1) every required interface is connected to the correct producer/consumer role; (2) connected guarantees and declared environment entail each participant's assumptions; (3) circular assumptions have a sound independently grounded base or valid circular assume-guarantee rule; (4) composed behavior entails the requested property within same or narrower scope; (5) weakest applicable safety, liveness, timing, uncertainty, failure and evidence limitations are preserved; and (6) every mandatory proof obligation is discharged or the verdict remains restricted/incomplete/unknown.

Assumption satisfaction is not inferred from a component's own guarantee unless a sound explicit composition rule establishes the connection. Similar labels do not establish predicate equivalence. Aggregation, renaming, averaging and summaries cannot strengthen guarantees.

## 4. Composition algebra and limits

### 4.1 Interface matching

Compatibility is typed and directional. Compare producer output with consumer input for semantic type, schema, units, coordinate frame, cardinality, modality, nullability, error behavior, timing, security label, purpose and version. Name equality is not type compatibility. Conversion requires an explicit versioned transformation contract and evidence that required properties are preserved.

### 4.2 Assume-guarantee closure

For each participant, establish whether its composed environment entails its assumptions. If A guarantees a predicate that B assumes, verify exact implication/equivalence, scope, temporal horizon and configuration. Unproven assumptions remain open obligations.

### 4.3 Operators

- **Sequential:** each predecessor postcondition must satisfy the next precondition after the exact adapter transformation.
- **Parallel:** shared resources, interference, shared state and joint assumptions are explicit; local correctness does not establish interference freedom.
- **Feedback:** cycles require a sound fixed-point, assume-guarantee or well-founded proof; no informal mutual support.
- **Hierarchical:** child contracts refine the parent and every parent requirement maps to child obligations.
- **Shared-resource:** capacity, contention, fairness, reservation and failure assumptions are jointly evaluated.
- **Mixed:** operator tree and evaluation order are explicit; no silent reassociation.

### 4.4 Refinement and substitutability

A replacement refines a contract only if its assumptions are no stronger than those available in the target environment and its guarantees are at least as strong as required, with matching scope and interface. New behavior outside the old scope is not covered. Refinement is a relation between exact revisions, not a label.

### 4.5 Non-equivalent property dimensions

Safety, progress/liveness, availability, durability, latency, throughput, probabilistic reliability, confidentiality, integrity, authorization, epistemic correctness and physical safety remain separate. Probabilities compose only under explicit dependence and population assumptions. Unknown correlation is not independence.

## 5. Composition data references and records

These are typed assessment artifacts/projections over canonical owner records, not parallel authoritative registries:

- **CCCA — Canonical Contract Composition Anchor:** composition ID, requester/purpose, topology revision, boundary, requested property, validity and participant-manifest digest.
- **CPM — Contract Participant Manifest:** canonical owner/contract/interface/configuration refs, role, topology node, required/optional status and revision.
- **TAP / TGP — Typed Assumption / Guarantee Predicate:** native predicate ref, structured meaning, scope, modality, horizon, evidence, status and validity.
- **ICM — Interface Compatibility Matrix:** directed endpoints, type/units/schema/frame mapping, conversion proof and incompatibilities.
- **ASO / GEO — Assumption Satisfaction / Guarantee Entailment Obligation:** exact predicate, support/premises, proof relation, evidence and disposition.
- **COR — Composition Operator Record:** exact operator tree, participant ordering, shared resources and algebraic assumptions.
- **ECA — Environment Closure Assessment:** included/excluded actors, shared dependencies and residual unmodeled influences.
- **CWA — Circularity and Well-Foundedness Assessment:** dependency cycles, base obligations, fixed-point rule and unresolved cycles.
- **CRR — Contract Refinement Relation:** source/target revisions, assumption/guarantee implication, interface relation and proof result.
- **FDCR — Failure and Degradation Composition Record:** fault model, propagation, fallback, partial operation and degraded guarantees.
- **TRBC — Temporal and Resource Budget Composition:** timing, clocks, capacity, concurrency, fairness and resource assumptions.
- **UCA — Uncertainty Composition Assessment:** probability spaces, dependencies, epistemic unknowns, intervals and calibration limitations.
- **SSCA — Safety and Security Composition Assessment:** cross-boundary safety/security/privacy/authority obligations and owner evidence.
- **CCA — Causal Compatibility Assessment:** exact AL-629 causal receipts and whether required ordering/visibility is supported.
- **VSC — Verification Semantics Compatibility:** exact AL-602 receipt meanings, method, scope, independence and status-preserving mappings.
- **AODR — Assumption Ownership and Discharge Record:** canonical owner, evidence source, lifecycle, discharge event and downstream dependents.
- **CPOS / PEB — Composition Proof Obligation Set / Proof Evidence Binding:** finite obligation inventory and exact model, contract digests, checker/tool version, assumptions, result, reviewer and reproducibility boundary.
- **TLGD — Top-Level Guarantee Derivation:** derivation tree from exact component premises to one requested property.
- **CVE / CDIA — Composition Validity Envelope / Contract Drift Impact Assessment:** participant versions, topology, configuration, environment, validity and affected obligations.
- **RDR — Recomposition Decision Record:** reuse, recheck, recompose, restrict, defer or reject.
- **CCAR / CACB — Consumer Composition Admission Receipt / Composition Audit and Challenge Bundle:** exact conclusion, restrictions, validity and auditable evidence references.

## 6. Verdict semantics

- **COMPOSES_WITHIN_SCOPE:** every mandatory compatibility and proof obligation is discharged for the exact candidate/property.
- **COMPOSES_WITH_RESTRICTIONS:** only a narrower scope, environment, topology, failure model or property is supported.
- **INTERFACE_INCOMPATIBLE:** mandatory interface mismatch is established.
- **ASSUMPTION_UNSATISFIED:** a required assumption is not established by the composed environment.
- **CIRCULARITY_UNRESOLVED:** circular reasoning lacks an admissible base/fixed-point argument.
- **GUARANTEE_NOT_ENTAILED:** available guarantees do not establish the requested property.
- **EVIDENCE_INCOMPLETE / UNKNOWN:** mandatory evidence or semantics are insufficient.
- **CONFLICTED:** canonical records or proof results materially disagree.
- **STALE / VERSION_UNBOUND / DRIFTED / REVOKED:** validity or exact binding has failed.
- **NOT_COMPOSABLE:** candidate cannot compose under declared operators and constraints.

A successful local test is not a universal proof. A theorem is conditional on axioms, model, checker and scope. The verdict never exceeds the weakest mandatory premise.

## 7. Canonical ownership and boundaries

- **AL-071:** evidence applicability, invalidation and revocation; AL-630 consumes outcomes.
- **AL-075/548/586:** authority, agency, permission and governed execution; receipts never authorize actions.
- **AL-083/065/600:** change impact and dependency closure; AL-630 consumes references and creates no graph.
- **AL-087:** assurance case and assumption governance; AL-630 supplies findings but does not edit it.
- **AL-602/626/599:** verification receipt semantics, producer/verifier independence and formal proof admission remain canonical.
- **AL-604/608/612/616:** artifact, semantic, lifecycle and result-handoff meaning remain canonical.
- **AL-614/615:** task context snapshot and exact reasoning-input binding remain canonical.
- **AL-617:** recovery admissibility; resumed candidate must use current composition validity.
- **AL-623/624/625:** safety monitor assurance, requirement closure and runtime assumption validity remain canonical.
- **AL-627:** epistemic revision publication/recovery; composition is not a multi-owner commit.
- **AL-628:** owner-local snapshot conformance; AL-630 consumes exact profiles.
- **AL-629:** causal propagation and dependency-closed visibility; AL-630 consumes exact receipts.
- **AL-130/145/182/183:** provenance, diagnosis, event and lineage remain canonical.
- **AL-420:** workflow sequencing only; no composition scheduler or solver is introduced.

## 8. Required failure and recovery semantics

Every mismatch preserves the original owner-native contract and identifies the failed obligation. The assessment may restrict, defer, reject or request a new owner revision; it cannot edit the owner contract. A changed participant, interface, adapter, environment, assumption, guarantee, operator tree, proof model or configuration invalidates only dependent obligations whose dependency is established. Unaffected obligations may be reused only when exact dependency closure and validity are demonstrated. Circularity, missing evidence, incompatible units, stale assumptions and unknown correlation are never silently defaulted.

No global composition cache, contract registry, proof database, solver, interface broker, adapter runtime, orchestration service, capability registry or second identity is created.

## 9. Twenty-seven detailed procedures

### AL630.01 — Declare composition candidate and requested property

**Purpose:** Create a bounded assessment request for one exact composition candidate.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Create a stable candidate identity; state one requested property in typed, bounded terms; declare assessment purpose, consumer, environment boundary, exclusions and mandatory participants; reject compound requests that conflate non-equivalent properties..

**Output:** CCCA/CPM.

**Failure and recovery:** Reject unbounded scope, ambiguous owner or conflated properties. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.02 — Resolve canonical contract and interface revisions

**Purpose:** Pin each participant to its canonical owner and exact contract, interface and implementation revisions.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Resolve every participant reference through its declared canonical owner; pin contract, interface, schema, implementation and configuration revisions; record immutable digests and resolution time; mark unresolved, ambiguous or mutable references VERSION_UNBOUND..

**Output:** Pinned participant manifest.

**Failure and recovery:** VERSION_UNBOUND or UNKNOWN if mandatory identity cannot be resolved. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.03 — Extract typed assumptions and guarantees

**Purpose:** Normalize owner-native predicates without changing their meaning or conditionality.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Read native assumption and guarantee predicates without rewriting their semantics; extract type, modality, quantifiers, units, scope, horizon, conditions, uncertainty and failure behavior; retain source predicate references and mark predicates that cannot be compared losslessly..

**Output:** Typed TAP/TGP.

**Failure and recovery:** Reject lossy normalization or mark NOT_COMPARABLE. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.04 — Build directed interface topology

**Purpose:** Describe all producer-consumer endpoints, shared resources and feedback edges.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Construct directed producer-to-consumer edges from declared endpoints; distinguish data, control, temporal and causal relations; enumerate feedback, fan-in, fan-out and shared-resource edges; reject inferred edges based only on names or temporal proximity..

**Output:** COR topology and ICM input.

**Failure and recovery:** Unresolved endpoint or ownership ambiguity prevents composition. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.05 — Check semantic type and schema compatibility

**Purpose:** Compare semantic types, units, schemas, modalities, nullability and error behavior.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** For each directed edge, compare semantic type, schema version, units, coordinate frame, cardinality, nullability, modality, security label and error/timeout semantics; require an owner-backed transformation contract for every conversion and prove preservation of required predicates..

**Output:** ICM per-edge disposition.

**Failure and recovery:** Mandatory mismatch yields INTERFACE_INCOMPATIBLE absent a proven adapter. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.06 — Verify assumption ownership and provenance

**Purpose:** Identify the canonical authority for each assumption and its discharge evidence.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Resolve the authority that owns each assumption; bind its original justification, evidence, validity interval, revocation state and discharge event; distinguish owner declaration from independent support and preserve ownership conflicts as unresolved..

**Output:** AODR per mandatory assumption.

**Failure and recovery:** Owner ambiguity or conflicting ownership remains CONFLICTED. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.07 — Establish environment closure

**Purpose:** Determine whether all material environmental actors and dependencies are within scope.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Enumerate external actors, services, operators, infrastructure, shared resources, environmental conditions and hidden dependencies that can affect the requested property; compare them with the declared boundary and produce explicit residual-environment obligations for omissions..

**Output:** ECA and residual-environment obligations.

**Failure and recovery:** Material unmodeled dependency prevents unrestricted composition. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.08 — Match environment guarantees to component assumptions

**Purpose:** Check whether guarantees supplied by neighboring components entail each consumer assumption.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** For every mandatory consumer assumption, identify candidate upstream guarantees and environment premises; prove typed implication with matching scope, time horizon and configuration; do not count the assumption itself or a merely similar label as its support..

**Output:** ASO per mandatory assumption.

**Failure and recovery:** Unsupported assumption yields ASSUMPTION_UNSATISFIED or EVIDENCE_INCOMPLETE. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.09 — Derive component guarantee entailment

**Purpose:** Check whether exact component guarantees entail each requested intermediate property.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** For every required intermediate property, construct a derivation from exact producer guarantees and discharged assumptions; check logical implication, quantifier direction, units, scope narrowing and failure conditions; retain countermodels or missing premises when entailment fails..

**Output:** GEO per required property transition.

**Failure and recovery:** Missing premise yields GUARANTEE_NOT_ENTAILED. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.10 — Compose sequential contracts

**Purpose:** Verify postcondition-to-precondition compatibility along sequential paths.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Order sequential participants and verify each predecessor postcondition entails the next participant's precondition after the exact interface transformation; propagate failure, timeout, cancellation and partial-result semantics across every boundary..

**Output:** Sequential proof obligations.

**Failure and recovery:** Broken boundary blocks the claim or restricts it to a verified prefix. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.11 — Compose parallel contracts

**Purpose:** Check interference, shared state and resource contention across parallel components.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Identify concurrently executing participants and shared mutable state/resources; analyze interference, race conditions, isolation, capacity, fairness and joint assumptions; do not infer parallel composition from independent local correctness..

**Output:** Parallel obligations and interaction findings.

**Failure and recovery:** Unmodeled interference yields UNKNOWN or NOT_COMPOSABLE. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.12 — Compose feedback and cyclic contracts

**Purpose:** Evaluate feedback cycles without circularly assuming the desired result.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Identify feedback strongly connected components; select an explicitly supported fixed-point or circular assume-guarantee rule; prove its side conditions and grounded base obligations; otherwise classify the cycle CIRCULARITY_UNRESOLVED..

**Output:** CWA and cycle-specific obligations.

**Failure and recovery:** Unjustified cycle yields CIRCULARITY_UNRESOLVED. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.13 — Check refinement and substitutability

**Purpose:** Determine whether a replacement contract is a valid refinement and substitute.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Compare source and target contract revisions in both directions required by refinement: target assumptions must not be stronger than the available environment, and target guarantees must entail the required source guarantees; preserve interface and failure-semantic compatibility..

**Output:** CRR and revalidation obligations.

**Failure and recovery:** Invalid refinement blocks reuse of prior proof. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.14 — Compose failure and degradation semantics

**Purpose:** Propagate fault, fallback, partial and degraded semantics across the composition.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Compose fault models across edges; trace propagation, containment, fallback, degraded modes, recovery and partial availability; calculate no aggregate reliability unless probability spaces, dependence and population assumptions are explicit..

**Output:** FDCR and failure-specific GEOs.

**Failure and recovery:** Unmodeled failure yields restricted or unknown result. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.15 — Compose temporal and resource budgets

**Purpose:** Compose timing, deadline, clock, capacity and fairness constraints.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Build a temporal/resource constraint model from owner-declared bounds; check clock domains, latency composition, deadlines, concurrency, capacity, contention, fairness and reservation assumptions; keep unknown bounds unresolved rather than inventing budgets..

**Output:** TRBC and temporal/resource obligations.

**Failure and recovery:** Incompatible or unbounded budgets prevent progress/performance claims. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.16 — Compose uncertainty and probabilistic claims

**Purpose:** Combine uncertainty only under compatible probability and dependence assumptions.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Identify each uncertainty representation and its semantics; distinguish aleatoric, epistemic, interval, statistical and logical uncertainty; compose only under declared dependence/calibration assumptions and reject unsupported independence or probability aggregation..

**Output:** UCA and uncertainty derivation.

**Failure and recovery:** Unknown dependence or incompatible populations yields UNKNOWN/RESTRICTED. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.17 — Compose safety, security and privacy properties

**Purpose:** Check end-to-end safety, security, privacy and authority obligations.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Map safety, security, privacy, integrity, confidentiality and authority obligations across each boundary; verify noninterference and information-flow constraints where specified; preserve distinct property classes and route canonical decisions to their owners..

**Output:** SSCA and owner-routed obligations.

**Failure and recovery:** A boundary gap blocks the relevant end-to-end claim. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.18 — Check causal and snapshot compatibility

**Purpose:** Verify that causal ordering and snapshot assumptions are supported by exact owner evidence.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Consume exact AL-629 causal lineage and visibility receipts for required paths; verify that predecessor evidence is causally closed and version-compatible; distinguish causal compatibility from provenance, trace correlation and consistency guarantees..

**Output:** CCA with exact AL-629/628 receipts.

**Failure and recovery:** Incomparable or stale guarantees yield UNKNOWN/RESTRICTED. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.19 — Check verification and epistemic semantics compatibility

**Purpose:** Preserve verification method, target, scope, status and independence semantics.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Resolve owner-native AL-602 verification receipts; compare method, claim, artifact, scope, status, limitations and independence semantics; reject lossy status mapping and do not treat a receipt as permission or universal proof..

**Output:** VSC and semantic mapping findings.

**Failure and recovery:** Receipt conflict or non-equivalence remains CONFLICTED/NOT_COMPARABLE. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.20 — Detect circular assumptions and proof dependencies

**Purpose:** Detect circular dependencies and require a sound rule or independent base.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Build a directed graph of assumption and proof dependencies solely as an assessment-local representation; detect cycles, identify independent base premises, and verify any declared circular rule's soundness conditions; do not create or persist a second canonical dependency graph..

**Output:** CWA with cycle classifications.

**Failure and recovery:** Unjustified circularity blocks dependent claims. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.21 — Check operator ordering and associativity

**Purpose:** Check whether operator ordering and parenthesization preserve semantics.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Evaluate whether the chosen composition operator is associative, commutative or order-sensitive under the exact declared semantics; compare alternative parenthesizations only when a theorem permits it; preserve evaluation order where reassociation is not proven..

**Output:** Composition algebra assessment.

**Failure and recovery:** Unproved reassociation is prohibited. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.22 — Compose nonfunctional guarantees

**Purpose:** Evaluate availability, durability, latency, throughput and efficiency separately.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Compose nonfunctional properties separately, including latency, throughput, capacity, availability, durability, maintainability and resource use; state trade-offs and Pareto constraints without collapsing unlike dimensions into one score..

**Output:** Property-specific GEO records.

**Failure and recovery:** Unsupported aggregation leaves only local claims. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.23 — Generate and bind proof obligations

**Purpose:** Enumerate finite proof obligations and assign canonical owners and methods.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Enumerate finite proof obligations for each requested property; bind every obligation to premises, rule, exact contract digests, model and intended checker; classify obligations as discharged, refuted, open or not applicable with rationale..

**Output:** CPOS with stable identities and dependencies.

**Failure and recovery:** Unowned or omitted mandatory obligation prevents complete verdict. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.24 — Evaluate evidence and proof admissibility

**Purpose:** Bind evidence to exact contracts, models, checkers, scope and validity.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Check admissibility of each proof/evidence item against AL-599/602/626 semantics; verify artifact integrity, checker identity, version, assumptions, scope, independence and reproducibility boundary; reject stale, circular or producer-self-certified evidence where independence is required..

**Output:** PEB entries and obligation dispositions.

**Failure and recovery:** Stale, weak, circular or scope-mismatched evidence is rejected or downgraded. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.25 — Derive the top-level guarantee

**Purpose:** Derive the requested top-level property from all mandatory premises.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Construct the top-level derivation tree from only discharged premises and sound composition rules; verify every leaf and inference step; derive the narrowest justified property and scope; return GUARANTEE_NOT_ENTAILED when any mandatory premise is missing..

**Output:** TLGD and bounded composition verdict.

**Failure and recovery:** Missing premise or non-entailment prevents COMPOSES_WITHIN_SCOPE. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.26 — Assess validity and drift

**Purpose:** Determine validity and invalidate only proof obligations affected by demonstrated drift.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Compare current participant, topology, adapter, environment, assumption, guarantee, proof-model and configuration revisions with the pinned validity envelope; identify exactly which obligations are affected; invalidate only proven dependents and request targeted recomposition..

**Output:** CVE and CDIA.

**Failure and recovery:** Mandatory drift yields DRIFTED/STALE until revalidated. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

### AL630.27 — Issue consumer admission and audit bundle

**Purpose:** Issue a bounded read-only receipt and preserve a challengeable audit bundle.

**Inputs:** Canonical owner/contract/interface/configuration references; typed assumptions and guarantees; exact topology; environment and requested property; AL-602/625/628/629 receipts where applicable.

**Operations:** Create a consumer-scoped receipt containing verdict, exact revisions, supported property, restrictions, validity, unresolved obligations and evidence references; assemble a challenge bundle and ensure consumers cannot interpret the receipt as authorization, certification or broader proof..

**Output:** CCAR and CACB.

**Failure and recovery:** Unauthorized purpose, stale evidence or missing limitations blocks admission. Preserve owner-native evidence and route correction to its canonical authority; do not mutate source contracts.

**Verification obligation:** Reconstruct exact input revisions, scope, operator, premises and proof obligations; demonstrate that no conclusion exceeds its premises and unresolved conditions remain explicit.

## 10. Explicit non-goals

AL-630 does not create a second contract registry, assumption ledger, proof database, dependency graph or evidence store; duplicate AL-065/083/600 change impact; replace AL-087 assurance governance or AL-625 runtime assumption monitoring; redefine AL-602 receipts or AL-626 independence; create a theorem prover, SMT solver, model checker, synthesis engine, test runner or benchmark; execute adapters, orchestrate components, schedule resources, monitor production or authorize effects; infer missing environment behavior, independence, causal order, probability distributions or guarantees; equate composability with implementation conformance, empirical correctness, safety certification or legal permission.

## 11. Research basis and limitations

Research 218 records contract-composition and assume-guarantee foundations. Formal results are framework-specific; no algebra or theorem is universal across arbitrary contract languages. Owner-declared semantics and applicable composition/refinement rules are prerequisites to every system-level derivation. This documentary specification does not itself prove a composition.

## 12. Maturity and acceptance gate

L1. All EXP-630 scenarios remain NOT_STARTED. Structural document checks are not execution, proof, certification or implementation conformance. Future implementation requires explicit approval, canonical owner interface review, a separately scoped proof/checking environment and independent validation. No CI, GitHub Actions, database migration, runtime integration or merge is part of this stage.
