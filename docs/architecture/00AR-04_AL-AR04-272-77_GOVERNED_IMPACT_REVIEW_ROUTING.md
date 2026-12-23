# AL-AR04-272-77 — Governed Impact Review Routing

**Version:** 1.0.0  
**Status:** PARTIAL IMPLEMENTATION AUTHORED; PHP lint/tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-75, AL-272-76, AL-AR04-257.  
**Principle:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-272-77 converts a verified dependency-impact assessment into deterministic, evidence-bound review-route proposals. It identifies the declared canonical owner, resolves the declared competency requirements against controlled registries, creates stable review obligations, detects assignment conflicts, and establishes a fail-closed human-approval boundary for later review dispatch.

The algorithm does not decide scientific truth, declare a claim false, change a DID, select a new source revision, send a message, dispatch a review, execute an experiment, or promote knowledge.

## 2. Research basis and modeling constraints

The W3C PROV Model Primer defines agents broadly: a person, software, organization or other entity may bear responsibility for an activity. It describes qualified associations as a way to state the role an agent played in an activity and describes delegation while preserving responsibility of the delegating agent. PROV roles are application-specific; PROV does not prescribe a universal scientific-review competency taxonomy.

Accordingly, AL-272-77:
- keeps the exact DID revision as the provenance entity being reviewed;
- treats the review obligation as a distinct proposed activity;
- treats the canonical owner and the reviewer/competency as distinct concepts;
- retains the declared role/review type rather than inferring it from a person's title;
- does not equate an owner with a qualified reviewer;
- does not infer a delegation chain from an email address or display name;
- requires explicit, versioned competency registry entries.

W3C references:
- PROV-O: https://www.w3.org/TR/prov-o/
- PROV Primer, especially Agents and Responsibility, Roles, and Plans: https://www.w3.org/TR/prov-primer/

## 3. Trust boundaries

The planner accepts only an assessment produced by the exact-revision impact assessment pipeline. Its verified dossier entries contain:
- exact four-field DID ObjectRef;
- canonical dossier content SHA-256;
- bounded review-routing declaration extracted from that exact verified dossier body.

The planner does not accept a free-form owner or competency guess. Owner and competency directories are explicit inputs from the trusted deployment configuration. Their entries are identifiers and references, not communication endpoints. No email, webhook, task queue, external service, or network dispatch is performed.

The current implementation uses an in-process typed contract between AL-272-76 and AL-272-77. It computes a deterministic routing_policy_digest over the supplied owner and competency registries, includes that digest in each obligation identity, and returns the complete exact owner-directory and competency-registry snapshots in the route-plan envelope. AL-272-78 persists these snapshots with the plan in Memory Core. It does not yet cryptographically seal the complete assessment object or authenticate registry snapshots for cross-process transport. A future persisted review-plan record must pin the assessment digest and exact directory/taxonomy revisions before leaving this trust boundary.

## 4. Versioned DID routing declaration

A DID may optionally declare this normalized top-level field:

```php
'review_routing' => [
    'schema_version' => '1.0.0',
    'canonical_owner_id' => 'owner-id',
    'requirements' => [
        [
            'requirement_id' => 'stable-requirement-id',
            'review_type' => 'CAUSAL_REVIEW',
            'competency_ids' => ['causal-inference', 'experimental-design'],
            'reason_code' => 'CAUSAL_DERIVATION_DEPENDENCY',
        ],
    ],
]
```

This is a routing declaration, not a proof of the owner's authority or a reviewer qualification. The declaration is read only after the DID body's exact revision and canonical hash have been verified. Its schema is normalized and sorted before it is exposed to the route planner.

Missing declaration produces `NOT_DECLARED`. Malformed declaration produces `DECLARATION_INVALID`. Neither state is replaced with inferred defaults.

The DID schema adapter must map domain-specific validation ownership and review requirements into this normalized contract. It must not manufacture a declaration where the source dossier has none.

## 5. Components implemented

### 5.1 ExactDependentDossierResolver extension

The resolver now extracts only the normalized `review_routing_declaration` projection from the verified DID body. The aggregate impact assessment carries that projection and the exact content hash; it still excludes the full DID body.

### 5.2 CanonicalOwnerResolver

Resolves the declared `canonical_owner_id` against an explicit owner directory. An owner entry must match its key, provide a non-empty owner type and authority reference, and have status ACTIVE. Missing, malformed, suspended or revoked owners are unresolved. No fallback owner is selected.

### 5.3 CompetencyRequirementResolver

Resolves each explicitly declared competency ID against a versioned controlled taxonomy. Each accepted entry has an exact competency ID, taxonomy version, definition reference and ACTIVE status. Unknown, deprecated, retired or malformed competencies remain unresolved. No competency is inferred from free text.

### 5.4 ReviewObligationBuilder

Builds a deterministic obligation identity from:
- exact target DID ObjectRef;
- exact target DID content hash;
- impact-assessment digest;
- stable requirement ID.

The obligation retains review type, reason code, canonical owner reference, resolved and unresolved competencies, and impact-path identifiers.

A proposal is `ROUTE_PROPOSAL_READY` only if all declared competencies resolve. Otherwise it is `ROUTE_PROPOSAL_BLOCKED`.

Every obligation explicitly states:
- `human_decision_required=true`;
- `approval_status=NOT_REQUESTED`;
- `dispatch_status=NOT_DISPATCHED`;
- `execution_authorized=false`;
- `canonical_promotion=NOT_AUTHORIZED`.

### 5.5 ReviewRouteConflictAnalyzer

Detects duplicate obligation groups and conflicts where the same exact target and requirement resolve to different owners or competency sets. It reports conflicts; it never chooses a winner or silently merges distinct declarations.

### 5.6 ImpactReviewRoutePlanner

Composes the owner resolver, competency resolver, obligation builder and conflict analyzer. It emits deterministically sorted proposals, unroutable DID records, conflict diagnostics and counts.

A plan is complete only when:
- the upstream dependency-impact assessment is complete;
- there are no unresolved dossiers;
- every verified dossier has an explicit valid routing declaration;
- every canonical owner resolves;
- every required competency resolves;
- no route conflict is present.

A route plan is a proposal only. No external action occurs.

### 5.7 HumanApprovalBoundary

The boundary is separate from route planning. It requires a `HumanReviewDecisionVerifier` adapter that must verify a signed decision bound to the exact obligation ID, exact DID ObjectRef, exact content hash and review type. Missing approval, rejected decisions, stale/mismatched bindings, malformed proof or verifier errors fail closed.

The boundary can authorize only the later dispatch of that exact review obligation. Even a verified APPROVE result never sets `execution_authorized=true` and never authorizes canonical promotion.

AL-AR04-257 is not reused as a generic review approval API: its current contract is scoped to one-time experiment replay approval. A dedicated implementation of `HumanReviewDecisionVerifier` must be built against an explicitly defined review-decision certificate and ledger contract before review dispatch can be enabled. The current fake verifier in the focused test validates the boundary contract only; it is not cryptographic validation. AL-272-78 persists route-plan snapshots but does not implement signed human-decision verification or dispatch.

## 6. Deterministic algorithm

1. Validate the upstream impact assessment envelope and exact DID entries.
2. Compute the canonical impact-assessment digest from status, graph, counts, verified DID references/hashes/declarations and unresolved entries.
3. For each exact verified DID, read only its verified routing declaration projection.
4. If the declaration is missing or invalid, record the DID as unroutable.
5. Resolve its declared canonical owner using the explicit owner directory.
6. If the owner is missing or not ACTIVE, record the DID as unroutable.
7. For each declared review requirement, resolve all competency IDs against the explicit versioned taxonomy.
8. Collect exact dependency path identifiers terminating at the DID revision.
9. Build one deterministic obligation for each DID revision and requirement.
10. Mark the obligation ready only when every required competency is active and resolved.
11. Analyze duplicate and conflicting assignments without selecting a preferred route.
12. Sort obligations and unresolved entries deterministically.
13. Return COMPLETE only if upstream closure and all routing prerequisites are complete.
14. Keep dispatch, human approval, execution and canonical promotion as separate states.

## 7. Failure and safety semantics

- A storage owner is not automatically the scientific review owner.
- A canonical owner is not automatically a qualified reviewer.
- A competency declaration is not proof that a particular person possesses that competency.
- A route proposal is not an assignment or dispatch.
- A dispatch approval is not experiment execution authorization.
- An approval for one exact DID revision/hash cannot authorize another revision/hash.
- An absent declaration is not permission to guess.
- An unknown competency is not replaced by a similar competency.
- Conflicting owners are surfaced; no priority winner is inferred.
- An incomplete upstream impact assessment cannot yield a complete route plan.
- A failed approval verifier cannot yield authorization.
- No DID, source, manifest or hypothesis is mutated.
- `scientific_validation=NOT_PERFORMED`.
- `claim_truth_changed=false`.
- `execution_authorized=false`.
- `canonical_promotion=NOT_AUTHORIZED`.

## 8. Acceptance invariants

1. Route planning consumes only DID records whose exact identity and owner/manifest canonical hashes are explicitly VERIFIED.
2. Routing declarations are read from the exact hash-verified dossier body.
3. The declaration schema version is explicit.
3a. Review type and reason code are drawn from a closed machine-readable vocabulary.
3b. A declared routing object must contain at least one review requirement.
4. Missing declarations remain unresolved.
5. Malformed declarations remain unresolved.
6. Canonical owner is resolved only by exact registry key.
7. Owner status must be ACTIVE.
8. Storage owner and canonical review owner remain distinct.
9. Reviewer competency is not inferred from owner identity.
10. Every competency has an exact taxonomy version and definition reference.
10a. All competencies within one requirement resolve against one coherent taxonomy version.
11. Non-ACTIVE competencies block proposal readiness.
12. Every obligation pins exact DID ObjectRef and content hash.
13. Obligation ID is deterministic.
14. Impact paths are retained as evidence references.
15. Duplicate obligations are detected.
16. Conflicting owner assignments are detected.
17. Conflicting competency assignments are detected.
18. No conflict is silently resolved.
19. Incomplete upstream assessment cannot produce a complete plan.
20. No email, webhook, queue or network dispatch occurs.
21. Human approval is a separate boundary.
22. Approval is bound to exact obligation, DID revision, content hash and review type.
23. Approval cannot authorize experiment execution.
24. Approval cannot authorize canonical promotion.
25. No scientific truth value is modified.
26. The routing-policy digest binds the exact supplied owner and competency registry contents.
27. The assessment must retain scientific_validation=NOT_PERFORMED at this stage.

## 9. Implementation and verification state

Authored:
- `Analysis/CanonicalOwnerResolver.php`;
- `Analysis/CompetencyRequirementResolver.php`;
- `Analysis/ReviewObligationBuilder.php`;
- `Analysis/ReviewRouteConflictAnalyzer.php`;
- `Analysis/ImpactReviewRoutePlanner.php`;
- `Analysis/HumanReviewDecisionVerifier.php`;
- `Analysis/HumanApprovalBoundary.php`;
- focused tests for route planning and approval boundary.

The exact resolver and assessment service now expose the bounded routing declaration projection. Runtime PHP lint and tests are NOT_RUN. The human approval test uses a fake verifier and does not prove cryptographic signature validation. No real review-dispatch adapter exists. Persistent review-plan storage, registry revision pinning and signed review-decision verification remain NOT_IMPLEMENTED. GitHub Actions/CI NOT_INVOKED.
