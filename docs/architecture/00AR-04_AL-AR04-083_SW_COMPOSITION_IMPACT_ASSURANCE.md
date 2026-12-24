# AL083-SW-COMPOSITION-IMPACT-001 — Assurance of software-change impact on cross-owner contract composition

**Profile:** subordinate package-assurance profile of AL083-SW  
**Canonical composition owner:** AL-AR04-630  
**Parent lifecycle:** AL-083 / AL083-SW  
**Maturity:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Implementation:** NOT_IMPLEMENTED  
**Normative effect:** NONE until explicit owner approval  
**No-simplification rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Purpose and accepted boundary

This profile addresses a narrow change-governance gap: a software change may alter a participant contract, interface, assumption, guarantee, operator, environment, proof model, evidence binding or consumer without changing the AL-630 composition engine itself. Existing AL-630 composition assessments may then become stale, incomplete or invalid. AL083 must identify the affected composition candidates, bind exact changes to the canonical dependency evidence, require the correct owner-native recomposition/disposition and prevent an obsolete top-level guarantee from being reused for a changed candidate.

**AL-630 remains the sole canonical owner of cross-owner contract composition, compatibility, assume-guarantee reasoning, composition algebra, proof-obligation semantics, top-level guarantee derivation, composition verdicts, validity envelopes, drift impact and recomposition decisions.** AL-630's current specification is L1 documentary architecture; its 27 procedures, 260 invariants, 26 read-only views and 104 prospective validation scenarios do not establish an implemented composition runtime or empirical conformance.

AL083 performs only software-change package impact closure and evidence admission. It does not construct a composition topology, interpret or prove predicates, evaluate assume-guarantee obligations, resolve circularity, derive a top-level guarantee, run solvers/checkers, issue AL-630 verdicts, decide recomposition strategy or admit a consumer. It consumes AL-630's exact artifacts and outcomes and ensures that software-change governance does not treat them as timeless or transferable to a different candidate.

This is not a new AL stage, contract model, ontology, registry, proof graph, solver, composition engine, event store, dependency engine, interface broker, adapter runtime, orchestration service, capability registry, authority, memory, World Model or second cognitive identity.

## 2. Canonical AL-630 contract surface

AL083 consumes, without redefining, the following AL-630 artifacts:
- CCCA — Canonical Contract Composition Anchor.
- CPM — Contract Participant Manifest.
- TAP/TGP — Typed Assumption / Guarantee Predicate.
- ICM — Interface Compatibility Matrix.
- ASO/GEO — Assumption Satisfaction / Guarantee Entailment Obligation.
- COR — Composition Operator Record.
- ECA — Environment Closure Assessment.
- CWA — Circularity and Well-Foundedness Assessment.
- CRR — Contract Refinement Relation.
- FDCR — Failure and Degradation Composition Record.
- TRBC — Temporal and Resource Budget Composition.
- UCA — Uncertainty Composition Assessment.
- SSCA — Safety and Security Composition Assessment.
- CCA — Causal Compatibility Assessment.
- VSC — Verification Semantics Compatibility.
- AODR — Assumption Ownership and Discharge Record.
- CPOS/PEB — Composition Proof Obligation Set / Proof Evidence Binding.
- TLGD — Top-Level Guarantee Derivation.
- CVE/CDIA — Composition Validity Envelope / Contract Drift Impact Assessment.
- RDR — Recomposition Decision Record.
- CCAR/CACB — Consumer Composition Admission Receipt / Composition Audit and Challenge Bundle.

These are references to AL-630 canonical owner records and projections. This profile MUST NOT create shadow records with competing identifiers or semantics. If an AL-630 artifact is not implemented or available, the corresponding integration is UNKNOWN/BLOCKED, not simulated by AL083.

## 3. Trigger conditions and change classes

Impact assessment is required when the candidate changes or may change:
1. a canonical owner contract, schema, interface, predicate, assumption, guarantee, validity or revocation semantics;
2. participant identity, role, topology, endpoint, direction, required/optional status or operator tree;
3. environment boundary, external actor, shared resource, timing, clock, capacity, fairness or concurrency assumption;
4. adapter, semantic transformation, unit/frame conversion, failure mapping or degradation path;
5. uncertainty, probabilistic dependence, safety, security, privacy, authorization or physical-safety premise;
6. causal propagation, snapshot guarantee, verification receipt meaning, proof model, axioms, checker, tool or independent-review method;
7. composition candidate identity, requested top-level property, intended consumer, purpose or validity envelope;
8. consumer admission, exception, owner disposition, evidence applicability or downstream dependency.

Trigger classes: DIRECT, TRANSITIVE, POTENTIAL, NON_IMPACT_WITH_RATIONALE, UNKNOWN. DIRECT and TRANSITIVE require exact dependency paths. POTENTIAL remains unresolved until owner evidence narrows it. NON_IMPACT requires an artifact-level explanation and complete-enough dependency inventory. UNKNOWN is never coerced into non-impact.

## 4. Separation of the two assessments

The distinction is mandatory:

- **AL-630 composition assessment:** Does this exact set of canonical contracts, interfaces, assumptions, guarantees, topology and environment entail the requested top-level property under its declared proof model?
- **AL083 composition-change impact assessment:** Did this exact software change invalidate, alter or leave reusable any existing AL-630 composition candidate, obligation, evidence binding, validity envelope or consumer admission, and has the canonical AL-630 owner issued the required disposition?

An AL-630 composition verdict is not a software-change approval. An AL083 package closure is not a composition proof. A successful local test is neither. The two artifacts bind to one another by exact revision, digest, candidate, scope and validity, but remain distinct owner decisions.

## 5. Impact and evidence binding

For every affected composition candidate, bind:
- exact ChangeRecord, repository, base/candidate commit and tree, diff digest and changed-artifact manifest;
- AL-630 profile revision, invariant/view revision and validation-plan revision;
- CCCA identity, CPM digest, participant owner/contract/interface/schema/implementation/configuration revisions;
- before/after typed assumption and guarantee references;
- directed interface edges, transformations, operator tree, environment boundary and shared resources;
- affected ASO/GEO obligations and exact CPOS/PEB dependencies;
- affected derivation nodes and requested top-level property in TLGD;
- evidence freshness, applicability, revocation and validity envelope;
- AL-630 CDIA and RDR dispositions, restrictions and recomposition requirements;
- owner dispositions, consumer admission changes and downstream invalidation references;
- candidate-specific verification, immutable assessment digest and supersession lineage.

Every impact relation must have a canonical evidence source. A source diff alone does not prove which compositions consume an artifact; a dependency index alone does not prove semantic equivalence; a schema parse does not prove contract compatibility.

## 6. Typed delta and invalidation semantics

Contract delta classification must preserve semantic dimensions: predicate identity; type; modality; quantifier; polarity; negation; exception; units; coordinate frame; time horizon; scope; validity; conditionality; epistemic class; source attribution; nullability; error behavior; security/privacy labels; and status semantics. Addition/removal, strengthening/weakening, narrowing/broadening and incomparable change are separate dispositions.

Impact propagation is obligation-specific. A changed participant may invalidate only the dependent AL-630 obligations whose dependency is established. Unaffected subproofs may be reused only where AL-630's exact dependency closure, premise digests, model/checker identity, validity and owner disposition establish reuse. A missing edge is not proof of independence. A change to proof axioms/checker can invalidate a result even when every component contract is unchanged.

AL083 records whether the canonical AL-630 decision requires REUSE, RECHECK, RECOMPOSE, RESTRICT, DEFER or REJECT. It does not choose among them. It does not itself mark a proof obligation discharged or invalidated inside AL-630's store.

## 7. Status and verdict preservation

AL083 must preserve the AL-630 native verdict and limitations without strengthening them:
- COMPOSES_WITHIN_SCOPE;
- COMPOSES_WITH_RESTRICTIONS;
- INTERFACE_INCOMPATIBLE;
- ASSUMPTION_UNSATISFIED;
- CIRCULARITY_UNRESOLVED;
- GUARANTEE_NOT_ENTAILED;
- EVIDENCE_INCOMPLETE / UNKNOWN;
- CONFLICTED;
- STALE / VERSION_UNBOUND / DRIFTED / REVOKED;
- NOT_COMPOSABLE.

A restricted result remains restricted. UNKNOWN, stale, revoked, version-unbound, conflicted or incomplete is not PASS. A consumer admission receipt is bounded to exact purpose, property, topology, environment, participant revisions and validity. A new candidate cannot inherit an old receipt by name, branch label or similar topology.

## 8. Cross-profile integration

Where triggered, AL083 consumes:
- OIC for directional producer/consumer interface compatibility;
- TCA for end-to-end transformation-chain integrity and loss lineage;
- CSCIA for software-change impact on shared cognitive state and concurrency-related owner evidence;
- RA for reasoning-artifact admission and canonical owner handoff;
- AL-071 for evidence applicability/revocation;
- AL-075/087 for authority and assurance-case assumptions;
- AL-600 for dependency impact and invalidation routing;
- AL-602/626/599 for verification semantics, independence and formal evidence admission;
- AL-614/615/617/625/627/628/629 for context, exact inputs, recovery, runtime assumptions, publication, snapshot and causal guarantees;
- AL-624 for safety closure.

No cross-profile assessment replaces AL-630's composition decision. No profile may recursively certify itself using a downstream AL-083 assessment that depends on the very composition result being certified. Cyclic evidence dependencies remain explicit blockers unless AL-630 supplies a sound well-founded composition rule.

## 9. Detailed procedures

### AL083.CCIA.01 — Change trigger and scope qualification

**Purpose:** Change trigger and scope qualification.

**Inputs:** AL-083 ChangeRecord, base/candidate tree and diff, ArchitectureImpactClosure, requested transition.

**Operations:** Classify changed surfaces: owner contract, interface/schema, assumption/guarantee, topology/operator, environment, adapter/transform, failure/time/resource/uncertainty/safety/security/causal/verification semantics, proof model/checker, validity, consumer or policy. Distinguish direct, transitive and explicitly non-impacting changes. Require artifact-level rationale; paths and keywords are hints, not proof.

**Output:** CompositionChangeImpactBinding with trigger matrix and exact candidate identity.

**Failure and recovery:** Unknown diff coverage or ambiguous change scope remains UNKNOWN/BLOCKED; no absence-of-impact inference.

**Verification obligation:** Every composition-sensitive changed artifact is accounted for or has a reasoned non-impact disposition.

### AL083.CCIA.02 — Canonical AL-630 ownership and revision resolution

**Purpose:** Canonical AL-630 ownership and revision resolution.

**Inputs:** AL-630 owner declaration, exact composition profile revision, participant manifest, CCCA and canonical owner map.

**Operations:** Resolve AL-630 as sole authority for composition candidate, operator semantics, typed predicates, proof obligations, validity, drift and consumer admission. Resolve every affected participant to its own canonical owner. Pin exact AL-630 spec, invariants/views, validation-plan revision and participant contract/interface revisions.

**Output:** Canonical owner map and exact AL-630 profile binding.

**Failure and recovery:** Missing owner, stale profile or ambiguous canonical source blocks positive closure.

**Verification obligation:** AL083 consumes AL-630 outputs and never reimplements its reasoning.

### AL083.CCIA.03 — Composition candidate inventory

**Purpose:** Composition candidate inventory.

**Inputs:** AL-630 CCCA, CPM, topology and composition candidate inventory; AL-600 dependency impact.

**Operations:** Enumerate only composition candidates actually referencing changed owners/artifacts or established dependencies. Bind candidate IDs, purpose, consumer, requested top-level property, topology revision, boundary and participant-manifest digest. Preserve unknown candidate inventory coverage.

**Output:** Affected composition candidate manifest.

**Failure and recovery:** An incomplete candidate inventory remains PARTIAL/UNKNOWN; no guessed candidate is created.

**Verification obligation:** Candidate enumeration is sourced from canonical dependency evidence.

### AL083.CCIA.04 — Changed-artifact to composition dependency mapping

**Purpose:** Changed-artifact to composition dependency mapping.

**Inputs:** ChangedArtifactManifest, source revision binding, AL-630 CPM/TAP/TGP/ICM/COR/CPOS/PEB/TLGD and dependency receipts.

**Operations:** Map each changed artifact to exact participant contracts, interfaces, assumptions, guarantees, operator nodes/edges, environment clauses, resource/failure assumptions, proof obligations, evidence bindings, derivation nodes, validity conditions and consumers. Preserve direct and transitive paths separately.

**Output:** Composition dependency impact matrix.

**Failure and recovery:** A missing edge in dependency evidence cannot be treated as proof that no downstream composition is affected.

**Verification obligation:** Every impact edge has a source reference and canonical dependency owner.

### AL083.CCIA.05 — Typed contract delta classification

**Purpose:** Typed contract delta classification.

**Inputs:** Before/after exact owner-native contract revisions and AL-630 typed predicate refs.

**Operations:** Classify additions, removals, strengthening, weakening, narrowing, broadening, modality/quantifier/unit/scope/horizon changes, assumption/guarantee polarity, conditionality, exception, nullability, error and status changes. Do not compare labels or normalized text as semantic equivalence.

**Output:** Typed contract delta dossier.

**Failure and recovery:** Unresolved semantic delta remains UNKNOWN and is routed to AL-630/contract owner.

**Verification obligation:** No owner predicate is rewritten or silently normalized by AL083.

### AL083.CCIA.06 — Interface and transformation impact routing

**Purpose:** Interface and transformation impact routing.

**Inputs:** AL-083 OIC and TCA assessments; AL-630 ICM and exact transformation receipts.

**Operations:** For changed endpoints, bind directed producer/consumer operation and scope; require owner-approved mapping or AL083 OIC assessment; for changed conversion, require AL083 transformation chain evidence plus AL-630 preservation proof. Distinguish schema validity from semantic compatibility.

**Output:** Interface and transformation impact binding.

**Failure and recovery:** Implicit coercion, unapproved adapter, or incomplete boundary evidence blocks positive closure.

**Verification obligation:** OIC owns directional interface compatibility; TCA owns chain integrity; AL-630 composes their implications.

### AL083.CCIA.07 — Assumption ownership and discharge invalidation

**Purpose:** Assumption ownership and discharge invalidation.

**Inputs:** AL-630 TAP/AODR/ASO; AL-071 evidence applicability/revocation; AL-087 assumption governance; AL-625 runtime assumption validity.

**Operations:** Identify assumptions whose owner, evidence, scope, validity, revocation, discharge event or environment support changed. Trace dependent guarantees and top-level claims. Preserve assumptions as conditional obligations; do not convert absence of evidence into falsehood or satisfaction.

**Output:** Assumption impact and re-discharge matrix.

**Failure and recovery:** Stale, revoked, circular or owner-unresolved support cannot discharge a mandatory assumption.

**Verification obligation:** Assumption lifecycle and authority remain with canonical owners and AL-630.

### AL083.CCIA.08 — Guarantee and top-level derivation impact

**Purpose:** Guarantee and top-level derivation impact.

**Inputs:** AL-630 TGP/GEO/TLGD and exact proof dependency lineage.

**Operations:** Trace changed guarantees through entailment obligations, composition operators and the requested top-level property. Detect guarantee strengthening/weakening, unsupported inference, changed scope and proof premise loss. Keep safety, liveness, performance, availability, durability, security, privacy and epistemic claims distinct.

**Output:** Top-level guarantee impact map.

**Failure and recovery:** A changed premise cannot retain an old top-level conclusion without an AL-630-supported reuse/recomposition disposition.

**Verification obligation:** AL083 never derives a new system guarantee.

### AL083.CCIA.09 — Composition topology and operator impact

**Purpose:** Composition topology and operator impact.

**Inputs:** AL-630 COR, directed topology, shared-resource records and operator tree.

**Operations:** Detect changed nodes/edges, fan-in/fan-out, order, parallel interference, feedback cycles, hierarchy, shared resources and mixed operators. Preserve exact evaluation order and algebraic assumptions. Do not infer reassociation, commutativity or associativity.

**Output:** Topology/operator impact dossier.

**Failure and recovery:** Unproven topology/operator equivalence requires recomposition or UNKNOWN.

**Verification obligation:** Operator algebra remains exclusively AL-630.

### AL083.CCIA.10 — Environment, failure and nonfunctional impact

**Purpose:** Environment, failure and nonfunctional impact.

**Inputs:** AL-630 ECA, FDCR, TRBC, UCA, SSCA and owner-native evidence.

**Operations:** Assess changes to external actors, shared resources, capacity, contention, fairness, clocks, timing, fault model, degradation, fallback, uncertainty, probabilistic dependence, security, privacy, safety and physical boundaries. Preserve dimensions separately and disclose unknown correlation.

**Output:** Environment and cross-dimension impact matrix.

**Failure and recovery:** Missing environmental actor or unmodeled influence prevents unconditional closure.

**Verification obligation:** AL083 routes evidence; AL-630 evaluates composition semantics; domain owners retain domain authority.

### AL083.CCIA.11 — Causal, snapshot and verification evidence impact

**Purpose:** Causal, snapshot and verification evidence impact.

**Inputs:** AL-630 CCA/VSC; AL-629, AL-628, AL-614, AL-602, AL-626 and AL-599 receipts.

**Operations:** Pin exact causal visibility, snapshot guarantee, verification receipt semantics, method, checker, independence, scope and status. Reassess when producer/verifier meaning, evidence freshness, causal frontier, clock assumptions or snapshot guarantees change.

**Output:** Causal/snapshot/verification impact bindings.

**Failure and recovery:** A local pass or status mapping cannot strengthen a composed guarantee.

**Verification obligation:** Causal, snapshot and verification authorities remain with canonical owners.

### AL083.CCIA.12 — Proof obligation and evidence invalidation closure

**Purpose:** Proof obligation and evidence invalidation closure.

**Inputs:** AL-630 CPOS/PEB, proof model/checker/tool revisions, AL-071 and AL-600 invalidation/dependency receipts.

**Operations:** Determine which proof obligations and evidence bindings depend on changed artifacts. Invalidate only proven dependents; reuse unaffected subproofs only with exact dependency closure, immutable digest, validity and compatible assumptions. Record checker/tool, model, axioms, limits and independent review.

**Output:** Proof obligation invalidation and reuse matrix.

**Failure and recovery:** Unresolved dependency closure yields PARTIAL/UNKNOWN; stale evidence cannot be reused.

**Verification obligation:** AL083 does not execute solvers, checkers or proof verification.

### AL083.CCIA.13 — Recomposition decision and candidate handoff

**Purpose:** Recomposition decision and candidate handoff.

**Inputs:** AL-630 CDIA/RDR, composition validity envelope, owner dispositions and consumer admission contract.

**Operations:** Consume AL-630 decision to reuse, recheck, recompose, restrict, defer or reject. Verify exact changed candidate and whether new composition revision, obligation set, proof evidence, or consumer admission is required. Preserve conditional/restricted verdicts and unresolved obligations.

**Output:** Recomposition handoff binding.

**Failure and recovery:** AL083 cannot choose a recomposition strategy when AL-630 has not issued one.

**Verification obligation:** AL-630 alone determines composition verdict and recomposition semantics.

### AL083.CCIA.14 — Cross-profile integration and duplicate-authority prevention

**Purpose:** Cross-profile integration and duplicate-authority prevention.

**Inputs:** AL083 OIC, TCA, CSCIA, RA and canonical AL-630 owner boundaries.

**Operations:** Check that interface compatibility, transformation-chain, cognitive-state and reasoning-admission assessments are referenced as inputs only where triggered. Prevent duplicate owner ledgers, duplicated obligations with divergent IDs, contradictory status vocabularies and circular self-approval.

**Output:** Cross-profile composition integration assessment.

**Failure and recovery:** Conflicting profiles or circular evidence dependency remain CONFLICT/BLOCKED.

**Verification obligation:** No second contract registry, proof graph, dependency engine, truth store or authority is created.

### AL083.CCIA.15 — Owner disposition, change approval and policy boundary

**Purpose:** Owner disposition, change approval and policy boundary.

**Inputs:** AL-630 owner dispositions, AL-071/075/087 authority evidence, AL083 policy and human-decision bindings.

**Operations:** Verify each required owner reviewed exact contract/participant revisions, candidate digest, changed obligations, scope, validity, conditions and exceptions. Distinguish technical compatibility, composition verdict, owner approval, human decision and requested transition eligibility.

**Output:** Owner disposition and authority closure.

**Failure and recovery:** Silence, expired approval, partial review or unsupported exception is not approval.

**Verification obligation:** AL083 records change governance; owners approve their semantics; human authority remains explicit.

### AL083.CCIA.16 — Immutable assessment, drift and final package closure

**Purpose:** Immutable assessment, drift and final package closure.

**Inputs:** All prior bindings, AL-630 CACB/CCAR, AL083 ValidationAssessmentReceipt and ChangeRecord lineage.

**Operations:** Aggregate per-candidate results without averaging; preserve owner verdicts, restrictions, blockers, unknowns, invalidated/reused obligations, recomposition decision and non-claims. Bind exact package digest, supersession, expiry and validity. Any material drift creates a superseding assessment.

**Output:** ContractCompositionImpactAssessment.

**Failure and recovery:** No positive closure if mandatory candidate, proof, owner or validity obligations remain open.

**Verification obligation:** Assessment is read-only and grants no merge/build/release/migration/deployment/action authority.

## 10. Normative invariants

- **CCIA-INV-001 (authority-and-identity):** AL-630 remains the sole canonical owner of cross-owner contract composition and top-level guarantee derivation.
- **CCIA-INV-002 (authority-and-identity):** AL083 assesses software-change impact and does not become a second composition engine.
- **CCIA-INV-003 (authority-and-identity):** Every composition candidate is identified by its canonical AL-630 identity, not a local AL083 identifier.
- **CCIA-INV-004 (authority-and-identity):** Every participant resolves to its canonical owner and exact contract revision.
- **CCIA-INV-005 (authority-and-identity):** AL-630 profile, invariant/view set and validation-plan revisions are pinned independently.
- **CCIA-INV-006 (authority-and-identity):** Owner contract revision, interface revision, implementation revision and configuration revision remain distinct.
- **CCIA-INV-007 (authority-and-identity):** An AL083 assessment does not amend, supersede or reinterpret an AL-630 owner record.
- **CCIA-INV-008 (authority-and-identity):** An AL630 receipt is not a permission, approval or deployment authorization.
- **CCIA-INV-009 (authority-and-identity):** An AL630 documentary specification is not runtime conformance evidence.
- **CCIA-INV-010 (authority-and-identity):** Unknown owner or unresolved canonical reference remains UNKNOWN.
- **CCIA-INV-011 (authority-and-identity):** AL083 does not create a contract registry, proof database or global composition graph.
- **CCIA-INV-012 (authority-and-identity):** Owner silence, timeout or inaccessible API is not owner approval.
- **CCIA-INV-013 (authority-and-identity):** Human approval and policy gates remain independent of technical composition.
- **CCIA-INV-014 (authority-and-identity):** One package assessment cannot silently widen the requested transition or authority scope.
- **CCIA-INV-015 (trigger-and-impact-scope):** Every trigger decision binds the exact base and candidate revisions.
- **CCIA-INV-016 (trigger-and-impact-scope):** Changed-artifact coverage is established independently of file names and keyword matches.
- **CCIA-INV-017 (trigger-and-impact-scope):** Direct impact and transitive impact are represented separately.
- **CCIA-INV-018 (trigger-and-impact-scope):** An explicit no-impact conclusion requires a reasoned artifact-level rationale.
- **CCIA-INV-019 (trigger-and-impact-scope):** Absence of a discovered dependency is not proof of no dependency unless inventory completeness is established.
- **CCIA-INV-020 (trigger-and-impact-scope):** Each affected composition candidate is traced to an exact source dependency.
- **CCIA-INV-021 (trigger-and-impact-scope):** Composition candidates outside established impact closure are not invented.
- **CCIA-INV-022 (trigger-and-impact-scope):** Unknown candidate inventory completeness remains PARTIAL or UNKNOWN.
- **CCIA-INV-023 (trigger-and-impact-scope):** Impact scope includes consumer purpose and requested top-level property.
- **CCIA-INV-024 (trigger-and-impact-scope):** Changes to a shared schema trigger all affected participants only where dependency evidence supports the relation.
- **CCIA-INV-025 (trigger-and-impact-scope):** Changes to a proof checker or model are considered even when component contracts are unchanged.
- **CCIA-INV-026 (trigger-and-impact-scope):** Changes to policy, validity or authority are not reduced to structural schema changes.
- **CCIA-INV-027 (trigger-and-impact-scope):** An unrelated documentation-only change may be classified non-impacting only with evidence of no semantic change.
- **CCIA-INV-028 (trigger-and-impact-scope):** One candidate's impact result cannot be generalized to all compositions.
- **CCIA-INV-029 (exact-contract-and-delta):** Every affected contract is pinned by owner, identifier, revision and immutable digest.
- **CCIA-INV-030 (exact-contract-and-delta):** Before and after revisions are both retained.
- **CCIA-INV-031 (exact-contract-and-delta):** Contract and schema version changes are not conflated.
- **CCIA-INV-032 (exact-contract-and-delta):** Assumptions and guarantees remain separate typed predicates.
- **CCIA-INV-033 (exact-contract-and-delta):** Conditionality and enabling assumptions are preserved.
- **CCIA-INV-034 (exact-contract-and-delta):** Quantifiers, modality, polarity, exceptions and negation are compared explicitly.
- **CCIA-INV-035 (exact-contract-and-delta):** Units, coordinate frames, time horizons and validity intervals are preserved.
- **CCIA-INV-036 (exact-contract-and-delta):** Scope narrowing and broadening are separately classified.
- **CCIA-INV-037 (exact-contract-and-delta):** Strengthening and weakening are not inferred from textual similarity.
- **CCIA-INV-038 (exact-contract-and-delta):** Name equality does not establish semantic predicate equivalence.
- **CCIA-INV-039 (exact-contract-and-delta):** Unknown or incomparable predicate mappings remain unresolved.
- **CCIA-INV-040 (exact-contract-and-delta):** Owner-native predicates are not rewritten by AL083.
- **CCIA-INV-041 (exact-contract-and-delta):** Removed predicates remain visible in historical impact lineage.
- **CCIA-INV-042 (exact-contract-and-delta):** Contract delta classification binds the exact comparison method and version.
- **CCIA-INV-043 (interface-and-transformation-routing):** Producer-to-consumer direction is explicit for each affected interface.
- **CCIA-INV-044 (interface-and-transformation-routing):** Schema validity is distinct from semantic interface compatibility.
- **CCIA-INV-045 (interface-and-transformation-routing):** OIC results are consumed for directional owner-interface compatibility.
- **CCIA-INV-046 (interface-and-transformation-routing):** Implicit coercion is not accepted as a verified adapter.
- **CCIA-INV-047 (interface-and-transformation-routing):** Every conversion binds an exact owner-approved transformation contract.
- **CCIA-INV-048 (interface-and-transformation-routing):** TCA chain closure does not alone establish contract composition.
- **CCIA-INV-049 (interface-and-transformation-routing):** Transformation loss is evaluated against affected downstream predicates.
- **CCIA-INV-050 (interface-and-transformation-routing):** Units, nullability, error behavior, modality and security labels remain explicit.
- **CCIA-INV-051 (interface-and-transformation-routing):** An adapter change invalidates only dependencies established by the canonical impact map.
- **CCIA-INV-052 (interface-and-transformation-routing):** Unapproved interface exceptions remain BLOCKED.
- **CCIA-INV-053 (interface-and-transformation-routing):** An interface mapping does not establish top-level guarantee entailment.
- **CCIA-INV-054 (interface-and-transformation-routing):** AL-630 evaluates composition after owner-native interface evidence is available.
- **CCIA-INV-055 (interface-and-transformation-routing):** Missing mapping evidence is UNKNOWN, not compatible by default.
- **CCIA-INV-056 (interface-and-transformation-routing):** Interface and transformation receipts retain exact versions and digests.
- **CCIA-INV-057 (assumption-and-guarantee-lineage):** Every changed assumption is traced to its canonical owner and discharge evidence.
- **CCIA-INV-058 (assumption-and-guarantee-lineage):** An assumption remains a conditional obligation until owner-native discharge is established.
- **CCIA-INV-059 (assumption-and-guarantee-lineage):** An owner declaration alone is not independent evidence of assumption satisfaction.
- **CCIA-INV-060 (assumption-and-guarantee-lineage):** Stale or revoked evidence cannot discharge a current assumption.
- **CCIA-INV-061 (assumption-and-guarantee-lineage):** Scope-exceeding evidence cannot satisfy a narrower or broader predicate by label alone.
- **CCIA-INV-062 (assumption-and-guarantee-lineage):** Circular assumptions require AL-630's admissible well-foundedness treatment.
- **CCIA-INV-063 (assumption-and-guarantee-lineage):** Every changed guarantee is traced through its dependent entailment obligations.
- **CCIA-INV-064 (assumption-and-guarantee-lineage):** Top-level derivation nodes retain exact premise identities.
- **CCIA-INV-065 (assumption-and-guarantee-lineage):** Loss of one premise invalidates dependent derivations unless AL-630 proves safe reuse.
- **CCIA-INV-066 (assumption-and-guarantee-lineage):** Guarantee weakening cannot retain an old stronger top-level claim.
- **CCIA-INV-067 (assumption-and-guarantee-lineage):** Guarantee strengthening is not inferred from implementation optimism or test counts.
- **CCIA-INV-068 (assumption-and-guarantee-lineage):** Safety, liveness, performance, availability, durability and epistemic properties remain distinct.
- **CCIA-INV-069 (assumption-and-guarantee-lineage):** Probabilistic claims preserve population, dependence and calibration assumptions.
- **CCIA-INV-070 (assumption-and-guarantee-lineage):** AL083 does not prove assumption satisfaction or guarantee entailment.
- **CCIA-INV-071 (topology-environment-and-operator):** Topology changes bind exact before/after operator trees.
- **CCIA-INV-072 (topology-environment-and-operator):** Directed producer/consumer edges cannot be inferred from names alone.
- **CCIA-INV-073 (topology-environment-and-operator):** Sequential composition preserves predecessor/postcondition relations.
- **CCIA-INV-074 (topology-environment-and-operator):** Parallel composition accounts for interference and shared resources.
- **CCIA-INV-075 (topology-environment-and-operator):** Feedback cycles retain explicit well-foundedness/fixed-point obligations.
- **CCIA-INV-076 (topology-environment-and-operator):** Hierarchical refinement maps parent requirements to child obligations.
- **CCIA-INV-077 (topology-environment-and-operator):** Shared-resource changes preserve capacity, fairness, reservation and contention assumptions.
- **CCIA-INV-078 (topology-environment-and-operator):** Mixed operator trees preserve declared evaluation order.
- **CCIA-INV-079 (topology-environment-and-operator):** Associativity and commutativity are not assumed without a valid proof.
- **CCIA-INV-080 (topology-environment-and-operator):** Environment closure identifies included and excluded external actors.
- **CCIA-INV-081 (topology-environment-and-operator):** Unmodeled environmental influence remains an explicit limitation.
- **CCIA-INV-082 (topology-environment-and-operator):** Failure and degradation paths preserve their conditional guarantees.
- **CCIA-INV-083 (topology-environment-and-operator):** Temporal/resource budgets retain clock and resource assumptions.
- **CCIA-INV-084 (topology-environment-and-operator):** AL083 does not create a scheduler, resource manager or operator evaluator.
- **CCIA-INV-085 (proof-evidence-and-invalidation):** Every affected AL-630 proof obligation has an explicit impact disposition.
- **CCIA-INV-086 (proof-evidence-and-invalidation):** Proof evidence binds exact contract, model, axioms, checker/tool and configuration revisions.
- **CCIA-INV-087 (proof-evidence-and-invalidation):** Candidate-specific evidence is required for claims about candidate implementation behavior.
- **CCIA-INV-088 (proof-evidence-and-invalidation):** A local test result is not a universal proof.
- **CCIA-INV-089 (proof-evidence-and-invalidation):** Producer self-report is not independent verification.
- **CCIA-INV-090 (proof-evidence-and-invalidation):** Common-mode evidence dependence is disclosed.
- **CCIA-INV-091 (proof-evidence-and-invalidation):** Changed premises invalidate dependent proof evidence.
- **CCIA-INV-092 (proof-evidence-and-invalidation):** Unaffected proof evidence may be reused only with exact dependency closure.
- **CCIA-INV-093 (proof-evidence-and-invalidation):** Unproven dependency closure prevents a reuse claim.
- **CCIA-INV-094 (proof-evidence-and-invalidation):** Checker or proof-model drift invalidates affected proof results.
- **CCIA-INV-095 (proof-evidence-and-invalidation):** Revoked, expired or scope-mismatched evidence is not admissible.
- **CCIA-INV-096 (proof-evidence-and-invalidation):** Unknown or partial proof outcomes are not upgraded to discharged.
- **CCIA-INV-097 (proof-evidence-and-invalidation):** Counterexamples and unresolved assumptions remain visible.
- **CCIA-INV-098 (proof-evidence-and-invalidation):** AL083 does not execute a solver, model checker or proof checker.
- **CCIA-INV-099 (verdict-recomposition-and-validity):** AL-630 owns composition verdict vocabulary and semantics.
- **CCIA-INV-100 (verdict-recomposition-and-validity):** AL083 preserves owner verdicts without strengthening them.
- **CCIA-INV-101 (verdict-recomposition-and-validity):** COMPOSES_WITH_RESTRICTIONS remains restricted at every downstream handoff.
- **CCIA-INV-102 (verdict-recomposition-and-validity):** UNKNOWN, EVIDENCE_INCOMPLETE, CONFLICTED, STALE and REVOKED are not PASS.
- **CCIA-INV-103 (verdict-recomposition-and-validity):** Recomposition decisions are consumed from AL-630, not invented by AL083.
- **CCIA-INV-104 (verdict-recomposition-and-validity):** Reuse, recheck, recompose, restrict, defer and reject remain distinct decisions.
- **CCIA-INV-105 (verdict-recomposition-and-validity):** A changed participant may invalidate only dependent obligations when closure is proven.
- **CCIA-INV-106 (verdict-recomposition-and-validity):** Composition validity binds participants, topology, environment, assumptions and configuration.
- **CCIA-INV-107 (verdict-recomposition-and-validity):** Expired or revoked owner dispositions invalidate dependent composition closure.
- **CCIA-INV-108 (verdict-recomposition-and-validity):** Drift creates a superseding immutable assessment rather than rewriting history.
- **CCIA-INV-109 (verdict-recomposition-and-validity):** An old CCAR cannot admit a changed candidate without exact validity evidence.
- **CCIA-INV-110 (verdict-recomposition-and-validity):** Consumer admission is limited to exact purpose, property and scope.
- **CCIA-INV-111 (verdict-recomposition-and-validity):** Assessment closure does not authorize merge, release or runtime operation.
- **CCIA-INV-112 (verdict-recomposition-and-validity):** Unresolved mandatory obligation blocks positive package closure.
- **CCIA-INV-113 (governance-and-integration):** OIC, TCA, CSCIA and RA remain separate owner-aware evidence profiles.
- **CCIA-INV-114 (governance-and-integration):** Cross-profile references preserve exact versions, scopes and digests.
- **CCIA-INV-115 (governance-and-integration):** An OIC compatibility finding is not an AL-630 composition verdict.
- **CCIA-INV-116 (governance-and-integration):** A TCA chain assessment is not an AL-630 top-level guarantee proof.
- **CCIA-INV-117 (governance-and-integration):** A CSCIA state-impact assessment is not proof of composition correctness.
- **CCIA-INV-118 (governance-and-integration):** A reasoning-admission receipt does not authorize changing canonical claims.
- **CCIA-INV-119 (governance-and-integration):** Duplicate obligation identifiers with divergent semantics are a blocking conflict.
- **CCIA-INV-120 (governance-and-integration):** Conflicting owner dispositions remain CONFLICT.
- **CCIA-INV-121 (governance-and-integration):** Exceptions are owner-approved, exact, bounded and expiring.
- **CCIA-INV-122 (governance-and-integration):** Privacy, licensing, safety and security restrictions survive aggregation.
- **CCIA-INV-123 (governance-and-integration):** Policy decision and owner disposition are separate evidence classes.
- **CCIA-INV-124 (governance-and-integration):** Human decision binds the exact candidate and requested transition.
- **CCIA-INV-125 (governance-and-integration):** Every result retains limitations, non-claims and provenance.
- **CCIA-INV-126 (governance-and-integration):** All changes remain subject to AL083 lifecycle governance.

## 11. Read-only projections

1. CompositionChangeTriggerAndScope
2. CanonicalAL630ProfileBinding
3. AffectedCompositionCandidateManifest
4. ChangedArtifactToCompositionDependencyMatrix
5. TypedContractDeltaDossier
6. DirectedInterfaceAndTransformationImpact
7. AssumptionOwnershipAndDischargeImpact
8. GuaranteeAndTopLevelDerivationImpact
9. TopologyAndOperatorTreeImpact
10. EnvironmentFailureAndNonfunctionalImpact
11. CausalSnapshotAndVerificationImpact
12. ProofObligationInvalidationAndReuseMatrix
13. RecompositionDecisionAndValidityEnvelope
14. CrossProfileEvidenceIntegration
15. OwnerDispositionAndAuthorityClosure
16. ConsumerAdmissionImpact
17. ImmutableAssessmentAndSupersession
18. CompositionChangeBlockerAndNonClaimView

Every projection is a derived view over the immutable AL083 assessment and canonical AL-630 owner evidence. No projection has write authority or creates an independent registry.

## 12. Machine-readable contract integration

Three nested schema definitions are introduced:
- CompositionChangeImpactBinding — package-level trigger, candidate revision and affected composition references.
- CompositionParticipantImpactBinding — exact AL-630 candidate/participant/owner contract binding and impact disposition.
- ContractCompositionImpactAssessment — read-only package assessment with owner-native AL-630 outcomes, obligation impact, recomposition receipt, blockers and validity.

Existing SoftwareChangePackage may carry composition-change impact bindings. Existing ValidationAssessmentReceipt may carry read-only composition impact assessments. The existing 16 root record types remain unchanged. The schema does not model AL-630's CCCA/CPM/TAP/TGP/ICM/ASO/GEO/COR/CPOS/PEB/TLGD/CDIA/RDR/CCAR records as new AL083-owned types; it references them through canonical EvidenceRef values.

## 13. Validator integration

The AL083 validator invokes this profile only when a trigger is present or a composition-sensitive owner obligation is declared. It resolves exact AL-630 owner/profile revisions, changed artifacts, affected candidates and canonical dependency paths; verifies exact before/after participant bindings; consumes AL-630's CDIA/RDR/validity/admission outcomes; checks that affected obligations are not treated as reusable without exact owner evidence; and binds the result to the same candidate digest and requested transition.

If AL-630's composition runtime or receipt interface is unavailable, the validator records an integration blocker. It does not synthesize a replacement verdict from prose, tests, confidence, a local graph or another AL083 profile.

## 14. Assessment outcomes

- COMPOSITION_CHANGE_CLOSED — every mandatory trigger, candidate, dependency, owner and validity obligation is closed for exact package scope.
- COMPOSITION_CHANGE_CLOSED_WITH_CONDITIONS — exact owner-approved conditions, restrictions and expiry remain attached.
- COMPOSITION_CHANGE_INCOMPLETE — required evidence or candidate inventory is missing.
- COMPOSITION_CHANGE_IMPACT_UNRESOLVED — impact or dependency closure cannot be established.
- COMPOSITION_CHANGE_RECOMPOSITION_REQUIRED — AL-630 requires recheck/recomposition before affected consumer admission.
- COMPOSITION_CHANGE_INCOMPATIBLE — candidate change conflicts with a mandatory canonical owner contract or AL-630 verdict.
- COMPOSITION_CHANGE_BLOCKED — authority, safety, privacy or owner gate is absent.
- COMPOSITION_CHANGE_UNKNOWN — evidence cannot establish or refute impact.
- COMPOSITION_CHANGE_STALE — candidate, participant, proof model, evidence or validity drifted.
- COMPOSITION_CHANGE_NOT_RUN — assessment not executed.

Outcomes are not scores and cannot be averaged. A positive package result never upgrades the AL-630 verdict or authorizes merge, build, release, migration, deployment, runtime operation, memory write or action.

## 15. Validation plan and execution boundary

The companion plan defines 96 prospective change-impact scenarios CCIA-001…CCIA-096, all NOT_STARTED. These scenarios test change-impact routing and invalidation, not AL-630's composition algebra or proof engine. AL-630's independent 104-scenario plan remains canonical for composition semantics.

No tests, solver, checker, runtime, owner API, CI, GitHub Actions, build, migration, release, deployment or production environment is contacted by authoring this profile. Static JSON parsing and internal reference checks are not JSON Schema meta-validation or semantic composition proof.

## 16. Maturity and owner decisions

Status remains L1 / PROPOSED / OWNER_REVIEW_REQUIRED. Normative effect requires AL083 owner approval and AL-630 approval for its owner interface, artifact identity, change-impact handoff and recomposition disposition semantics. All affected participant owners must approve their own contracts and evidence requirements. Human approval remains mandatory under existing policy.

No owner contract, AL-630 composition record, proof obligation, validity envelope, owner permission, workflow, secret, policy or runtime configuration is changed. No recomposition, owner approval, knowledge promotion or software transition is performed.
