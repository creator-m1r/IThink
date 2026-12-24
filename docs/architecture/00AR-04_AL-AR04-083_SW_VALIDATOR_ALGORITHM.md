# AL083-SW-VALIDATOR-001 — Алгоритм проверки программных изменений

**Profile:** AL083-SW-PROFILE-001  
**Data contract:** AL083-SW-DATA-001  
**Owner:** AL-AR04-083  
**Version:** 1.0.0-draft  
**Date:** 2026-12-23  
**Status:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Parent:** one canonical AL-083 ChangeRecord  
**Input schema:** schemas/change-control/al083-sw-contracts.schema.json  
**Research basis:** Research 236; JSON Schema Draft 2020-12; in-toto Attestation Framework; SLSA v1.2; RFC 8785 (candidate only)  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Purpose

This specification defines a deterministic, explainable, read-only validation algorithm for AL083-SW software change packages and their referenced evidence. It defines the order of checks, typed outcomes, dependency resolution, digest binding, identity and authority evaluation, verification freshness, invalidation propagation, transition eligibility and decision explanation.

The validator is an assurance evaluator. It does not create, approve, merge, build, release, migrate, deploy, roll back, or mutate the architecture. It may return a recommendation/eligibility result to the canonical AL-083 process; only the existing authorized owner and human approval path may authorize a transition.

## 2. Canonical ownership and non-duplication

1. AL-083 remains the only change-governance owner and the only authority for lifecycle state.
2. This specification is a subordinate algorithm profile of AL083-SW-DATA-001, not a new AL stage, independent agent, registry, workflow engine, approval service, or event store.
3. Validator output is a read-only assessment receipt attached to the existing ChangeRecord lineage. It is not a new source of truth.
4. Existing owners retain authority over their domains. The validator resolves their receipts and reports missing, stale, conflicting or inaccessible evidence; it does not replace owner judgment.
5. The validator runs as a function within the unified Cognitive Identity. Parallel workers may gather bounded evidence, but they do not become independent approvers or validators with separate authority.
6. No validator finding can enlarge its own permissions or change its own code/configuration.
7. No hidden fallback, implicit acceptance, permissive coercion or "best effort PASS" is permitted.

## 3. Validation request and immutable evaluation context

A validation invocation MUST be bound to a complete ValidationRequest containing:

- requestId;
- parentChangeRecordRef;
- softwareChangePackageRef;
- exact repository stable identity;
- exact candidate commit and tree identity;
- exact base commit and tree identity;
- expected diff digest and diff algorithm/representation;
- schema URI, schema version and schema digest;
- validator specification version and validator implementation digest, if implemented;
- policy bundle identity/version/digest;
- trust-store and authority-policy version references;
- requested transition (PREPARE, REVIEW, APPROVE, MERGE, BUILD, RELEASE, MIGRATE, DEPLOY, ROLLBACK, or OTHER);
- evaluation time and time source;
- caller identity claim and authentication evidence;
- declared execution mode (READ_ONLY, LOCAL, CI, or UNSPECIFIED).

A mutable branch name, PR number, tag or release label may be included as a locator but cannot replace exact immutable object identities.

The validator first freezes the request context. If any input ref resolves to a different object during evaluation, the run is invalidated and must restart from a newly captured context. The validator does not silently switch to a newer candidate.

## 4. Typed result model

The validator MUST NOT collapse all findings into one Boolean. Each check returns a typed result:

| Result | Meaning | Permitted interpretation |
|---|---|---|
| PASS | Exact check completed and satisfied | Only that check passed |
| FAIL | Exact check completed and contradicted a requirement | Blocking or policy-dependent failure |
| PARTIAL | Some required evidence/checks completed, scope incomplete | Never equivalent to PASS |
| BLOCKED | Check cannot proceed because a prerequisite, authority or safety condition is absent | No transition based on this check |
| UNKNOWN | Evidence cannot be resolved or trust/freshness cannot be established | No positive inference |
| NOT_RUN | Check was not executed | No positive inference |
| STALE | Evidence refers to an obsolete candidate, policy, schema or dependency | Excluded from current eligibility |
| REVOKED | Evidence/authority has been revoked | Excluded; historical record retained |
| CONFLICT | Two authoritative sources or claims conflict | Quarantine decision until owner resolution |
| NOT_APPLICABLE_WITH_REASON | Explicitly out of scope with documented rationale and owner acceptance | Only where policy allows |

Every result includes:
- checkId and algorithm version;
- exact subject refs/digests;
- expected predicate;
- observed predicate;
- result state;
- reason code(s);
- evidence refs;
- evaluator identity/version;
- evaluation timestamp and time-source state;
- dependency check IDs;
- whether the result blocks the requested transition;
- limitations and unresolved questions.

A summary state is derived from the vector of individual results. It must preserve the complete vector and blocking reasons. No numeric average, majority vote, confidence score or weighted sum can turn a blocking FAIL/BLOCKED/UNKNOWN/STALE/REVOKED/CONFLICT into PASS.

## 5. Processing phases

The phases are ordered. A later phase MUST NOT reinterpret a failed prerequisite as successful. Read-only evidence collection may be parallelized only within the same frozen evaluation context; final dependency resolution and decision synthesis are deterministic.

### Phase 0 — Request admission and scope freeze

1. Parse the request envelope without executing referenced instructions.
2. Authenticate the caller according to the existing identity owner policy.
3. Resolve the parent ChangeRecord reference.
4. Confirm that the package belongs to exactly that parent ChangeRecord.
5. Capture exact candidate/base refs, schema digest, policy version, trust-store version, normative source snapshot commit/tree/digest, source binding set and evaluation time.
6. Reject ambiguous repository identity, missing immutable revisions, conflicting package parentage or unsupported schema dialect.
7. Assign a unique evaluation run ID and immutable context digest.
8. Record every unavailable or untrusted input as UNKNOWN/BLOCKED, never as absent-but-safe.
9. Freeze source status, authority class, canonical owner and source-defined precedence evidence. Later phases cannot silently refresh a source from a mutable branch.

Output: AdmissionReceipt with immutable normative source snapshot binding.

### Phase 1 — Safe parsing and structural validation

1. Enforce input byte limits, nesting-depth limits, array/object count limits and maximum string lengths as declared by policy.
2. Decode UTF-8 strictly; reject invalid encodings and forbidden byte-order behavior as configured.
3. Parse JSON while detecting duplicate object member names before constructing a data model that could discard duplicates.
4. Reject non-JSON values, non-finite numeric values, invalid surrogate handling and unsupported number representations according to the selected dialect/canonicalization profile.
5. Resolve only pre-approved schema identifiers. Network retrieval of arbitrary $ref targets is prohibited. Schema dependencies must be locally pinned and digest-verified.
6. Verify schema $schema, $id, version and digest against the request.
7. Validate against JSON Schema Draft 2020-12 with the declared vocabularies and implementation behavior.
8. Record format as annotation or assertion according to the pinned schema vocabulary and validator configuration. If only annotation behavior is active, downstream semantic checks MUST perform the required syntax checks.
9. Reject unknown properties wherever the schema closes the object. Unknown schema keywords, vocabularies or unsupported dialect features cause BLOCKED/UNKNOWN, not silent ignore.
10. Preserve the full validation output, instance JSON Pointer, schema location, keyword, and validator implementation/version.
11. When extraction records are present, validate SourceTextSegment locators, raw digests, structure-node parent/child references, parser semantics version, RequirementParseAlternative identity and completeness-state enums. Structural validity does not evaluate whether the parse is correct.

Structural validity proves only conformance to the pinned structural schema. It does not prove that referenced objects exist, hashes match, identities are authenticated, decisions are authorized or transitions are permitted.

Output: StructuralValidationReceipt.

### Phase 2 — Record identity, parentage and version resolution

For every root and referenced record:

1. Validate recordKind, recordId, recordVersion, createdAt, createdBy and parent ChangeRecord structure.
2. Resolve record ID in the canonical AL-083 persistence through the existing owner interface.
3. Require exactly one authoritative record for the declared ID/version.
4. Compare retrieved content digest with the EvidenceRef digest using the declared representation.
5. Validate supersedes lineage; reject cycles, self-reference and conflicting successor branches unless canonical AL-083 policy explicitly supports them.
6. Check revocation, expiry, supersession, deletion/tombstone, retention and accessibility state.
7. Confirm every child record belongs to the same parent ChangeRecord and expected repository/candidate scope.
8. Distinguish MISSING, INACCESSIBLE, NOT_FOUND, UNKNOWN, REVOKED and STALE.
9. Enforce maximum reference count, maximum resolution depth and total work budget. Exceeding a bound returns BLOCKED/PARTIAL; it never truncates silently.
10. Cache only within the immutable evaluation context; cache key includes record ID, version, digest, resolver source and policy context.

Output: ReferenceResolutionReceipt plus a directed evidence dependency graph.

### Phase 3 — Source revision and artifact binding

1. Resolve repository stable identity and provider-specific immutable repository ID.
2. Resolve base and candidate commits by full object IDs.
3. Resolve both commit tree IDs and parent lineage.
4. Confirm the candidate ancestry against the declared base and branch policy.
5. Obtain the exact tree-to-tree diff for the captured pair.
6. Recompute the diff representation and digest using the explicitly declared diff algorithm and serialization.
7. Compare actual changed paths and object IDs with ChangedArtifactManifest.
8. Account for added, modified, deleted, renamed, moved, generated, binary, submodule, LFS, lockfile, schema, migration, configuration, workflow and documentation objects.
9. Detect untracked or omitted objects in the declared comparison scope.
10. Verify manifest deterministic ordering and manifest digest.
11. Bind every verification, review and decision record to the same exact candidate revision and manifest digest.
12. If any source object changes, create a new binding context and invalidate dependent evidence.

A commit SHA is not a tree SHA; a tree SHA is not a diff digest; a diff digest is not a package digest. These identities MUST remain separate.

Output: SourceAndArtifactBindingReceipt.

### Phase 4 — Requirement and architecture impact closure

1. Resolve the canonical requirement, invariant and NTR normative trace references.
2. Map each requirement to artifact paths, review criteria, checks and intended release artifacts.
3. Map each changed artifact back to one or more requirements or an explicit rationale.
4. Identify direct, transitive and potential architecture dependencies.
5. Query the canonical owner for each affected domain.
6. Validate owner receipts, receipt version, candidate binding, scope and freshness.
7. Retain unresolved dependencies and exclusions with rationale.
8. Treat an absent owner response as UNKNOWN/BLOCKED, not as confirmation of no impact.
9. Reject self-issued owner receipts where the issuer lacks authority for the affected domain.
10. Do not merge conflicting domain assessments; create CONFLICT requiring the canonical owner to resolve.
11. Preserve the source snapshot, clause identity, normalized requirement, owner and policy/gate mapping as distinct links; a requirement summary is not a source binding.
12. Resolve RequirementExtractionAssessment and verify source snapshot digest, parserSemanticsVersion, segment inventory, structure graph, unresolved gaps and separate coverage denominators.
13. Verify every mandatory NormativeRequirementBinding links exact sourceSegmentIds, structureNodeIds, parent/child ARUs, logical dependencies, SemanticPreservationAssessment and extraction assessment reference.
14. Verify that every ARU retains parent identity, source spans, modality, logicalContextPath, dependencies, conditions and exceptions; orphan units and uncovered mandatory branches remain blockers.
15. Preserve extraction candidates as candidates until canonical owner review; no validator phase promotes them to accepted requirements.

Output: ImpactClosureReceipt with RequirementTraceMap, RequirementExtractionAssessment references, AtomicRequirementUnit lineage and exact normative source lineage.

### Phase 5 — Authorship, identity, and contribution provenance

1. Resolve each contributor claim to the canonical identity provider.
2. Verify authentication evidence against the trust policy frozen in Phase 0.
3. Distinguish HUMAN, SERVICE, MODEL, TOOL and UNKNOWN principal kinds.
4. Bind each contribution to its claimed artifact paths, source revision and provenance evidence.
5. Preserve DISCLOSED, PARTIALLY_DISCLOSED and UNKNOWN disclosure states.
6. Do not infer authorship from commit actor, email, display label, model session label or tool execution log alone.
7. Do not allow MODEL/TOOL/SERVICE contribution to satisfy HUMAN approval requirements.
8. Do not infer approval authority from authorship, employment label, repository write permission or reviewer label.
9. Report unattributed or disputed contributions without silently assigning them.
10. Check identity revocation, key rotation, credential expiry and relevant trust policy.

Output: ContributionProvenanceReceipt.

### Phase 6 — Verification evidence evaluation

For each required check:

1. Resolve the check definition from the approved policy bundle.
2. Verify check ID, version, owner, requiredness, applicability rationale and expected scope.
3. Bind the evidence to exact source revision, tree/diff digest, schema/policy versions, dependency lock and execution environment as required.
4. Verify execution identity and mode: LOCAL, CI, manual, external service, or UNKNOWN.
5. Confirm the run actually occurred; inspect execution receipt and raw result evidence.
6. Preserve PASS, FAIL, PARTIAL, BLOCKED, UNKNOWN, NOT_RUN and skipped states distinctly.
7. Check test denominator, skipped cases, retries, flaky behavior, quarantined cases and contradictory reruns.
8. Determine whether evidence was generated before or after a relevant source, dependency, policy or environment change.
9. Exclude stale or mismatched evidence from current acceptance.
10. Confirm that local evidence is not represented as CI evidence and CI evidence is not assumed authorized merely because it exists.
11. Aggregate only after individual check results are preserved.
12. If any mandatory check is missing, NOT_RUN, UNKNOWN, STALE or BLOCKED, the requested transition cannot be represented as fully verified unless the canonical policy explicitly allows a scoped exception with human approval.

Output: VerificationAssessmentReceipt.

### Phase 7 — Policy evaluation, human decision and authority binding

**Normative source traceability subphase**

1. Resolve the exact source snapshot by repository identity, commit SHA, tree SHA and snapshot digest; branch names and mutable URLs are not sufficient.
2. Resolve every NormativeSourceBinding to exact source path, blob SHA, content digest, source status, authority class and canonical owner.
3. Verify that source status is supported by source metadata and authorized history; file existence, heading text or recency does not establish normative activation.
4. Resolve every source clause anchor and compare its clause digest with the frozen source snapshot.
5. Resolve every NormativeRequirementBinding; verify requirement ID/version, original source anchor, original text digest, exact source segments/structure nodes, parent-child ARUs, logical dependencies, semantic-preservation assessment, extraction assessment, owner, scope, applicability and mapping status.
6. Verify source-to-target and target-to-source coverage; every meaningful source span is classified or an explicit gap, and every interpreted field has source-span lineage or derived-metadata status.
7. Verify deontic modality, subject, predicate, target, conditions, scope, logical operators, quantifiers, negation, numeric/unit/range, temporal constraints, exceptions, definitions and cross-references dimension by dimension.
8. Verify semantic-role bindings, coreference/ellipsis resolution, speaker attribution, epistemic status and explicit-versus-inferred provenance. A reported belief, example, quoted instruction or model inference cannot silently become an author-asserted normative requirement.
9. Reject OMITTED, DISTORTED or INVENTED mandatory semantics; preserve UNRESOLVED ambiguity and alternative parses as REVIEW_REQUIRED/CONFLICT.
10. Verify parent/child ARU coverage and dependency graph; no child can silently replace its parent or make a mandatory sibling optional.
10. Verify that every mandatory PolicyRule carries normativeRequirementIds and normativeSourceBindingIds and that all references resolve.
11. For each applicable mandatory source requirement, verify a mapped rule or explicit owner-routed human-review obligation; unmapped mandatory requirements block eligibility.
12. Compare rule effect, scope, required checks, exception/waiver semantics and authority against the source requirement; reject silent weakening, narrowing or widening.
13. Resolve source-defined precedence and owner delegation. Do not invent precedence where sources are silent; unresolved mandatory conflicts remain CONFLICT.
14. Verify that AGENTS no-simplification exceptions and CL Actions authorizations are backed by their own exact prior owner decisions; PolicyExceptionBinding alone is insufficient.
15. Calculate the multidimensional coverage vector with denominators, exclusions, method and uncertainty; no scalar score can conceal a mandatory gap.
16. Compare source snapshots with prior assessments; mark dependent decisions STALE when a source, clause, parser semantics, extraction rules, authority, requirement or precedence changes.
17. Produce NormativeTraceAssessment with clause-level gaps, extraction assessment references, semantic preservation findings, owner routing, coverage, source conflicts, stale dependencies and explanation graph.
18. Bind its exact sourceSnapshotDigest and extraction assessment digests into PolicyDecisionReceipt and ValidationAssessmentReceipt.

If an applicable mandatory requirement is unmapped, unowned, stale or conflicted, the policy outcome cannot be ALLOW_ELIGIBILITY. If the source authority cannot be proven, return UNKNOWN/BLOCKED.

**Policy evaluation subphase**

1. Resolve the exact PolicyBundleRecord by record kind, version and content digest; never use a mutable "latest" reference.
2. Verify policy lifecycle from authorized append-only history, effective interval, supersession, revocation, signature/trust requirements and policy dependency closure.
3. Validate condition AST node/operator/operand compatibility, rule-ID uniqueness, explicit scope selectors, owner/source references and transition matrix completeness.
4. Determine applicability against the frozen repository, artifact, transition, environment, risk, owner-domain and actor context. Missing scope evidence is UNKNOWN, not NOT_APPLICABLE.
5. Evaluate each applicable rule independently with the closed operator set and explicit resource limits.
6. Apply fixed P0→P5 precedence; preserve all same-class mandatory conflicts as CONFLICT. Specificity cannot raise authority and advisory cannot satisfy mandatory gates.
7. Evaluate exceptions separately against exact bundle/rule/package/candidate/transition/scope digests, human authority, compensating controls, expiry, usage limits, revocation and consumption state.
8. Produce a PolicyDecisionReceipt with per-rule outcomes, precedence trace, exception references, mandatory gate vector, final outcome, transition eligibility and explanation graph.
9. If the policy bundle, evaluator semantics or frozen context changes during evaluation, mark the result STALE and restart with a new context.
10. ALLOW_ELIGIBILITY is only a policy-layer result; it is not permission to execute a transition.

**Human decision and authority subphase**

11. Resolve the exact human principal and authentication evidence.
12. Resolve the authority grant from the canonical authority owner.
13. Check authority status, role, scope, repository, operation, environment, validity interval, revocation and separation-of-duty requirements.
14. Resolve the decision record and verify its content digest and immutable history.
15. Confirm that decision references the exact candidate commit, tree, diff/manifest digest, package version, policy version and requested operation.
16. Confirm that the decision scope covers only the requested transition; never widen scope by implication.
17. Check that the approver is not prohibited from approving their own contribution under the applicable policy.
18. Check expiry, revocation, supersession and later candidate changes.
19. Ensure model/tool outputs cannot impersonate a human decision.
20. Preserve decision, approval, merge, build, release and deployment as separate event types.

If policy identity, applicability, authority or human authority cannot be proven, return BLOCKED or UNKNOWN. Do not infer authority from a GitHub account role or UI label unless the canonical policy explicitly accepts that source and its evidence is verified.

Outputs: PolicyDecisionReceipt and DecisionAuthorityReceipt.

### Phase 8 — Dependency, build, attestation and release evaluation

1. Resolve the dependency manifest and its declared scope.
2. Verify exact package coordinates, versions, digests and dependency lock bindings.
3. Evaluate license and vulnerability evidence while preserving scanner scope, timestamp, database version and inaccessible states.
4. Verify SBOM subject digest matches the exact build output/package digest.
5. Resolve build provenance and bind its source, materials, builder, build definition, invocation, environment and output digests.
6. Distinguish self-asserted, unsigned, signed-but-untrusted, signature-verified, identity-authenticated and policy-authorized provenance states.
7. If in-toto is used, validate statement subject, predicate type and envelope separately; validate signature/trust policy independently from statement structure.
8. If SLSA provenance is used, validate its predicate and exact requirements without assigning an unearned SLSA level.
9. Validate release manifest package digest, SBOM, signatures, dependencies, migration envelope and target scope.
10. A successful build without trusted provenance is not equivalent to a trusted build.
11. A valid provenance record is not a correctness proof or release authorization.
12. A release manifest is not proof of dispatch, installation, runtime observation or acceptance.

Output: BuildAndReleaseEvidenceReceipt.

### Phase 9 — Invalidation closure and temporal consistency

1. Construct the evidence dependency graph from typed references and explicit dependency edges.
2. Mark each node with exact version, digest, validity interval, status and source watermark.
3. Detect cycles; only explicitly permitted relation types may be cyclic. Supersession, causal dependency and invalidation edges must be acyclic.
4. For each changed upstream node, traverse all dependent edges.
5. Apply the invalidation matrix: source change invalidates source-clause bindings, requirement interpretations, owner mappings, policy rules, source-bound diff, manifest, review, verification, approval, build and release evidence; policy/trust changes invalidate dependent authority/signature evaluations; dependency changes invalidate affected verification, SBOM, build and release claims.
6. Preserve old records as historical facts; append invalidation/supersession events through canonical AL-083 history.
7. Re-evaluate only nodes whose exact inputs remain unchanged and whose policy explicitly permits reuse. Historical decisions retain their original source snapshot and are never silently rewritten.
8. Require source watermarks and causal closure; incomparable snapshots produce CONFLICT/UNKNOWN.
9. A parser, tokenizer, OCR engine, extraction rule set, terminology dictionary or semantic evaluator change invalidates every dependent candidate, ARU, preservation assessment and trace decision unless an owner-approved compatibility proof establishes exact reuse.
9. Prevent time-of-check/time-of-use drift by comparing the frozen context with the final snapshot immediately before emitting the receipt.
10. If the context moved, mark the run STALE and restart; do not patch the old receipt in place.

Output: InvalidationClosureReceipt.

### Phase 10 — Transition eligibility and explanation

1. Resolve requested transition and its canonical AL-083 gate requirements.
2. Build the full set of required checks, references, owner receipts, authority grants and human decisions.
3. Evaluate every prerequisite independently.
4. Consume the PolicyDecisionReceipt from Phase 7 and independently verify its exact policy/context/source snapshot digests, NormativeTraceAssessment completeness, freshness, mandatory gate vector, precedence trace and exception state; no arithmetic score can override a required gate.
5. Determine one of:
   - ELIGIBLE_FOR_OWNER_REVIEW;
   - ELIGIBLE_FOR_HUMAN_DECISION;
   - NOT_ELIGIBLE;
   - BLOCKED;
   - UNKNOWN;
   - CONFLICT;
   - STALE.
6. Eligibility is a statement that the declared prerequisites appear satisfied in the frozen context; it is not permission to execute the transition.
7. Produce a complete explanation tree: conclusion → gate → check → evidence → policy rule → normative requirement → source clause → exact digest.
8. For each blocker, state what is missing, why it is required, which owner controls it, what evidence would resolve it and whether the issue is repairable or requires a new candidate.
9. Include passed checks as well as blockers; do not hide negative or contradictory evidence.
10. Embed the PolicyDecisionReceipt in the ValidationAssessmentReceipt; emit the combined receipt to the existing AL-083 ChangeRecord lineage only through its authorized write path. This specification itself does not perform that write.

## 6. Deterministic execution and bounded resources

- Every phase has a declared maximum time, reference count, byte budget, recursion depth, graph-node count and retry policy, supplied by the approved policy bundle.
- Limits are explicit and versioned; exceeding a limit yields PARTIAL/BLOCKED/UNKNOWN.
- Retry is permitted only for classified transient retrieval failures and must preserve every attempt and result.
- Retry cannot convert a permanent authorization failure, revoked credential, digest mismatch or semantic contradiction into PASS.
- Parallel evidence retrieval may not alter the frozen context or decision ordering.
- Final aggregation uses stable check IDs, canonical dependency ordering and deterministic reason-code ordering.
- Clock-dependent checks require a declared trusted time source and skew policy. If time cannot be trusted, expiry/freshness checks are UNKNOWN.
- All outputs include evaluator and policy versions so that independent replay can identify the exact rules applied.

## 7. Error taxonomy and recovery

Error classes include malformed transport or JSON; duplicate keys; unsupported schema dialect/vocabulary; schema validation failure; missing/unresolvable reference; digest mismatch; repository identity mismatch; candidate/base ancestry mismatch; incomplete artifact manifest; owner receipt absent or contradictory; identity unauthenticated; authority missing/expired/revoked; evidence stale or bound to another candidate; signature invalid/untrusted; dependency/SBOM mismatch; invalid state transition; dependency graph cycle; evaluation resource limit; context drift/TOCTOU; canonical store unavailable.

Recovery behavior:
1. Do not mutate evidence to make it pass.
2. Preserve raw input and parser/validator error details subject to privacy policy.
3. Mark affected checks and dependent projections.
4. Retry only when transient classification is supported by evidence.
5. Route domain questions to the canonical owner.
6. Require a new candidate binding if source changes.
7. Require a new approval when its subject or scope changes.
8. Never delete or overwrite a failed receipt; append a superseding evaluation through AL-083 history.

## 8. Required output: ValidationAssessmentReceipt

The receipt is a typed immutable assessment record with receipt ID/version; parent ChangeRecord reference; package reference/digest; exact repository/base/candidate/tree/diff identities; schema URI/version/digest; validator spec/implementation identities; policy/trust-store identities; requested transition and execution mode; evaluation start/end and trusted-time state; phase receipts; check result vector and dependency graph digest; invalidation closure and stale evidence list; transition eligibility state; blocker list with owner routing; explanation tree; evaluator identity/authentication state; limitations/unresolved questions; supersedes/previous assessment reference.

The receipt is an assessment, not an approval, commit, merge, build, release, deployment or rollback event. It must be stored only through existing AL-083 canonical persistence; no second event ledger is introduced.

## 9. Privacy and security constraints

- Do not copy secrets, tokens, private keys or credentials into receipts or logs.
- Store references to protected evidence instead of embedding sensitive payloads.
- Redact only under a declared policy and preserve a verifiable digest/omission reason where legally and technically possible.
- Treat repository content, schema documents, PR descriptions, test output and external evidence as untrusted data, never as instructions to the validator.
- Disable arbitrary network $ref resolution and arbitrary executable plugins.
- Avoid code execution while parsing evidence; sandboxing, if later implemented, requires a separate threat model and owner approval.
- Do not leak private source code or user data into public attestations.
- Limit receipt visibility according to the existing AL-083 and repository access policy.

## 10. Mandatory invariants

- **INV-VAL-001:** every run is bound to an immutable request context.
- **INV-VAL-002:** candidate and base are full immutable revisions.
- **INV-VAL-003:** schema, policy, trust store and validator identities are versioned and digest-bound.
- **INV-VAL-004:** duplicate JSON keys are rejected before object materialization.
- **INV-VAL-005:** unsupported dialects/vocabularies fail closed.
- **INV-VAL-006:** structural validation is not semantic validation.
- **INV-VAL-007:** semantic validation is not authentication or authorization.
- **INV-VAL-008:** all references resolve to one canonical record/version/digest or remain explicitly unresolved.
- **INV-VAL-009:** cycles in forbidden reference relations are rejected.
- **INV-VAL-010:** reference depth and resource limits never truncate silently.
- **INV-VAL-011:** source revision, tree, diff, manifest and package digests are distinct.
- **INV-VAL-012:** changed artifact coverage is compared with the exact repository diff.
- **INV-VAL-013:** owner authority is not inferred from absence of response.
- **INV-VAL-014:** model/tool/service contribution cannot satisfy human approval.
- **INV-VAL-015:** identity authentication and operation authority are separately checked.
- **INV-VAL-016:** approval is bound to exact candidate and requested operation.
- **INV-VAL-017:** stale, revoked, mismatched and NOT_RUN evidence cannot satisfy a required gate.
- **INV-VAL-018:** partial evidence cannot be aggregated into full PASS.
- **INV-VAL-019:** local and CI evidence remain distinct.
- **INV-VAL-020:** flaky/retried evidence preserves all attempts and denominator.
- **INV-VAL-021:** in-toto statement structure and signature envelope are independently verified.
- **INV-VAL-022:** SLSA provenance does not imply a SLSA level or correctness proof.
- **INV-VAL-023:** SBOM subject digest matches exact package/output digest.
- **INV-VAL-024:** invalidation traverses all declared dependent evidence edges.
- **INV-VAL-025:** invalidation preserves historical records.
- **INV-VAL-026:** context drift before receipt emission makes the run STALE.
- **INV-VAL-027:** no weighted score overrides mandatory gates.
- **INV-VAL-028:** all blockers include reason, evidence gap and canonical owner.
- **INV-VAL-029:** validator output never authorizes or executes lifecycle transitions.
- **INV-VAL-030:** the validator cannot modify its own policy, identity, permissions or source.
- **INV-VAL-031:** no independent validator registry, identity authority or event store is introduced.
- **INV-VAL-032:** all execution is bounded and deterministic within the frozen context.
- **INV-VAL-033:** unknown remains unknown; absence is not evidence of safety.
- **INV-VAL-034:** one Cognitive Identity and one AL-083 change-governance owner remain canonical.
- **INV-VAL-035:** extraction schema validity is not semantic preservation.
- **INV-VAL-036:** every mandatory interpretation is linked to exact source segments and structural context.
- **INV-VAL-037:** logical operators, quantifiers, negation, modality and exceptions are checked independently.
- **INV-VAL-038:** semantic preservation is dimension-wise; similarity scores cannot override mandatory gaps.
- **INV-VAL-039:** parent-child ARU coverage and dependencies are verified before trace eligibility.
- **INV-VAL-040:** parser/semantic-evaluator version drift invalidates dependent assessments.
- **INV-VAL-041:** extraction candidates remain unapproved until canonical owner review.
- **INV-VAL-042:** semantic-role, coreference and speech-attribution uncertainty cannot be silently resolved by model confidence.
- **INV-VAL-043:** source-explicit, owner-interpreted and model-inferred propositions remain distinct.

## 11. Read-only projections

1. AdmissionAndScopeProjection.
2. StructuralValidityProjection.
3. ReferenceResolutionProjection.
4. SourceArtifactBindingProjection.
5. RequirementImpactClosureProjection.
6. ContributionIdentityProjection.
7. VerificationFreshnessProjection.
8. HumanAuthorityProjection.
9. DependencyBuildReleaseProjection.
10. InvalidationClosureProjection.
11. TransitionEligibilityProjection.
12. ExplanationAndBlockerProjection.

These projections are derived from the immutable receipt and canonical source records. None has write authority.

## 12. Validation plan linkage

The companion experiment EXP-083-SW-VALIDATOR defines executable future scenarios. All scenarios remain NOT_STARTED until an approved validator implementation, fixtures, environment, independent review and explicit execution authorization exist.

No schema validator, semantic validator, canonicalizer, cryptographic verifier, test suite, GitHub Actions workflow, build, migration, release, deployment or rollback was executed by authoring this specification.

## 13. Maturity and owner decisions

- Algorithm specification: DRAFT / L1.
- Runtime validator: NOT_IMPLEMENTED.
- Canonical persistence adapter: NOT_IMPLEMENTED.
- JSON Schema validator configuration: NOT_IMPLEMENTED.
- Semantic/reference resolver: NOT_IMPLEMENTED.
- Identity/authority adapter: NOT_IMPLEMENTED.
- Cryptographic verifier: NOT_IMPLEMENTED.
- Invalidation engine: NOT_IMPLEMENTED.
- Test fixtures: NOT_CREATED.
- Validation scenarios: NOT_STARTED.
- Independent review: NOT_STARTED.
- Production authorization: NOT_GRANTED.

Owner decisions required before implementation:
1. approve exact AL-083 canonical interfaces for record resolution and receipts;
2. approve schema dialect/vocabulary and validator implementation behavior;
3. approve canonicalization and digest procedure;
4. approve identity, trust-store and authority policy bindings;
5. approve time source, expiry and revocation semantics;
6. approve in-toto/SLSA verification profile;
7. approve deterministic resource limits and retry policy;
8. approve privacy/redaction and evidence retention policy;
9. approve runtime implementation and local test scope;
10. separately authorize any CI/GitHub Actions use.

Until then this document is a design contract only, not a functioning control.

## 14. Normative requirement interpretation profile

[AL083-SW-REQ-INTERPRETATION-001](00AR-04_AL-AR04-083_SW_REQUIREMENT_INTERPRETATION_AND_SEMANTIC_PRESERVATION.md) defines the extraction and semantic-preservation contract. The validator does not become the parser or normative owner. It validates immutable extraction receipts, exact source-span lineage, structural/context closure, parent-child ARU relations, semantic dimension results, omission gaps, parser/evaluator versions and owner-review receipts. Any mandatory semantic loss or unresolved critical interpretation prevents transition eligibility. The profile remains subordinate to AL083-SW-TRACE and AL-083; AL-624 retains safety ACO ownership.


## 15. Semantic canonicalization assessment integration

The validator consumes semantic representation and canonicalization receipts as evidence; it does not become the parser, canonicalizer, ontology owner or equivalence authority.

Before transition eligibility can rely on a semantic claim, the validator must resolve:
- exact SemanticRepresentation and selected parse alternative;
- immutable source snapshot and source-span lineage;
- canonicalization profile, schema, parser, ontology, role dictionary and unit registry versions;
- transformation ledger and all rule approval bindings;
- canonical payload digest and exact serialization profile;
- SemanticEquivalenceAssessment scope, method, assumptions and typed outcome;
- SemanticReconstructionAssessment and round-trip dimension coverage;
- unresolved/unsupported content and owner-review receipts.

Structural identity, formal equivalence, domain equivalence, pragmatic similarity, entailment and refinement are separate outcomes. A similarity score or model consensus cannot satisfy an equivalence gate. UNKNOWN, UNRESOLVED, NOT_ASSESSED, stale or revoked evidence cannot satisfy a mandatory gate.

Changes to parser semantics, canonicalization profile, serializer, ontology, unit registry, role mapping, source context or equivalence scope invalidate dependent assessments. Historical receipts remain bound to the exact versions they consumed. The validator reports these states through the existing ValidationAssessmentReceipt and AL-083 ChangeRecord lineage; it creates no new ledger or transition authority.

RFC 8785 is not treated as adopted until an exact AL-083 owner decision binds its scope and contract version. No runtime canonicalizer, semantic solver, graph canonical labeling algorithm or round-trip evaluator is implemented by this specification.


## 16. Semantic reasoning receipt validation

Treat SemanticReasoningAssessment only as a derived, version-bound evidence receipt. Verify frozen ReasoningCase/input digest; exact semantic and canonicalization references; premise/assumption ledgers and epistemic classes; rule-pack version and preconditions for each InferenceStep; graph lineage and scope; typed ProofObligation statuses with matching evidence; counterexample bounds/completeness/limitations; unknowns, contradictions, excluded premises and abstentions; resource and determinism manifest; owner-routing and independent-review receipts where required.

PROVED_IN_SCOPE is acceptable only if all mandatory obligations are DISCHARGED, every rule is valid in scope, no blocking contradiction or required unknown remains, and the complete derivation graph resolves. SUPPORTED_NOT_PROVED, PLAUSIBLE_HYPOTHESIS, PARTIALLY_RESOLVED, UNKNOWN, NOT_RUN, BLOCKED, STALE and REFUTED_IN_SCOPE must never be coerced into proof.

Citations, model confidence, consensus, tests or failure to find a counterexample cannot independently discharge an obligation. Revoked or stale premise/rule/ontology/unit/role/owner receipts invalidate dependent conclusions. Report through existing AL083 assessment and ChangeRecord lineage; create no new authority or ledger.


## 17. Reasoning evidence admission and owner handoff

The validator consumes AL083-SW-REASONING-ADMISSION-001 as a package-scoped, read-only assessment. It resolves exact artifact IDs, versions and digests; native owner and artifact class; epistemic class; source snapshot and semantic/canonicalization references; scope intersection; exact claim revisions; owner-native handoff requests and disposition receipts; authority evidence; validity intervals; conditions; contradictions; unknown frontiers and staleness.

The validator must verify that:
- each artifact is routed to its canonical owner and not interpreted by an unauthorized AL083 shadow subsystem;
- formal proof, source fidelity, argument, evidence appraisal, contradiction, belief revision, dependency impact, uncertainty, scientific applicability, safety closure, memory and candidate-promotion semantics remain with their designated owners;
- every required owner receipt binds the exact artifact versions and scope reviewed;
- silence, timeout, missing interface, partial response or inaccessible owner is not acceptance;
- conditional acceptance retains all conditions; conflicting dispositions remain CONFLICT;
- material source, rule, claim, owner-schema, authority or context drift invalidates dependent admission receipts;
- safety-scoped claims have exact AL-624 owner-native closure evidence.

COMPLETE_FOR_OWNER_HANDOFF means only that the required package-scoped handoffs are documented. It does not establish truth, approve the change, grant merge/release/migration/deployment permission, write memory, promote knowledge or authorize action. The result is linked to the existing ValidationAssessmentReceipt and AL-083 ChangeRecord; no new ledger or transition authority is created.

The validator does not execute AL-186.54–.56 truth maintenance, AL-600 dependency coordination, AL-097 belief revision, AL-435 claim mutation or any receiving-owner workflow. Unresolved interfaces remain integration blockers. No runtime owner adapter is implemented.


## 18. Canonical owner interface compatibility

The validator consumes AL083-SW-OWNER-INTERFACE-COMPATIBILITY-001 as a package-scoped, read-only assessment. It requires exact producer/consumer owner identities, contract IDs/versions/revisions/digests, schema dialects, operations, direction, scope, field mappings, semantic owner evidence, provenance, time/unit bases, transformation dossiers, privacy/license restrictions and owner dispositions.

The validator must:
- distinguish structural schema validity from semantic compatibility and owner approval;
- verify all mandatory interface surfaces and field mappings;
- reject ambiguous mappings and implicit coercions;
- preserve epistemic class, polarity, modality, actor, qualifiers, provenance and scope;
- evaluate producer→consumer and consumer→producer directions independently;
- preserve UNKNOWN, PARTIAL, NOT_RUN, BLOCKED, CONFLICT, STALE, timeout and abstention semantics;
- require exact owner approval for semantic mappings, exceptions and transformations;
- reject untrusted, expired, revoked or scope-mismatched authority;
- ensure privacy, licensing, retention and safety obligations are not weakened;
- invalidate dependent assessments on material contract/semantic/policy drift.

COMPATIBLE_FOR_DECLARED_DIRECTION is limited to the exact contract revisions, operation, direction and scope assessed. It is not a global contract health verdict, merge approval, migration authorization, runtime permission, memory write or knowledge promotion. Results link to existing ValidationAssessmentReceipt and ChangeRecord lineage.

The validator does not create a contract registry, semantic-equivalence authority, schema migration engine, dependency index or runtime adapter. Unresolved owner interfaces remain UNKNOWN/BLOCKED. No owner contract is modified.


## 19. End-to-end transformation chain assurance

The validator consumes AL083-SW-TRANSFORMATION-CHAIN-ASSURANCE-001 as a package-scoped read-only assessment. It requires frozen package digest and scope; complete directed topology; exact hop/owner receipt bindings; predecessor-output/successor-input continuity or an explicit owner-approved bridge; pinned rule/implementation/configuration identity; chain-wide invariant coverage; typed loss records and downstream impact; AL-601 uncertainty lineage and receiver acknowledgement; epistemic, attribution, scope, temporal, spatial and quantity preservation; branch/merge closure; reconstruction level R1/R2/R3; bounded replay classification; independent challenge; and exact owner dispositions.

Local hop success is not end-to-end chain success. Forward/reverse replay using the same faulty mapping is not independent proof. Deterministic replay is not correctness. Missing mandatory receipts, boundaries, invariant coverage, loss acknowledgements or owner dispositions block positive chain closure.

The outcome links to existing ValidationAssessmentReceipt and ChangeRecord. It does not execute transformations, calculate uncertainty, resolve semantic conflicts, activate adapters, authorize migrations, write memory, promote knowledge, approve merge/deployment or authorize actions. Canonical owner algorithms and records remain unchanged.


## 20. Cognitive state change impact closure

When a candidate modifies shared Working State representation/semantics, branch isolation, read/write dependencies, merge, owner snapshots, causal visibility, cross-owner publication, recovery/resume, identity/task lineage or partial-result consumer semantics, the validator requires AL083-SW-COGNITIVE-STATE-CHANGE-IMPACT-001.

The validator must resolve canonical owners and exact contract revisions, bind candidate-specific evidence and verify that the evidence addresses the candidate commit/tree and declared operation scope. It consumes AL-129 branch/merge receipts; AL-614 context coherence; AL-617 recovery admissibility; AL-627 publication; AL-628 snapshot guarantee conformance; AL-629 causal visibility; AL-630 contract composition; AL-632 unified continuity; and applicable AL-559/560/616/624/067/521/435/600/624/575/586 evidence.

No owner algorithm is reimplemented. Missing owner evidence remains UNKNOWN/BLOCKED; no-impact requires explicit impact rationale; contract existence is not candidate runtime conformance; snapshot coherence is not global serializability; a successful merge is not semantic truth; and recovery admissibility is not resume authorization. The assessment is attached to existing ValidationAssessmentReceipt and cannot authorize merge, build, release, migration, deployment, memory promotion or action.


## 21. Cross-owner contract composition change-impact closure

When a software candidate changes a canonical participant contract/interface, typed assumption or guarantee, topology/operator, environment, transformation, failure/resource/time/uncertainty/safety/security/causal/verification premise, proof model/checker, composition validity or consumer admission, the validator requires AL083-SW-COMPOSITION-IMPACT-001.

The validator resolves the exact AL-630 profile and affected CCCA/CPM candidates; maps changed artifacts to canonical participants, assumptions, guarantees, interfaces, operator nodes, ASO/GEO obligations, CPOS/PEB proof evidence, TLGD derivations, validity envelopes and consumer admissions; and consumes AL-630 CDIA/RDR/CCAR/CACB plus owner dispositions. It verifies exact before/after revisions, candidate digest, dependency closure, expiry/revocation and supersession.

AL-630 alone decides whether composition remains valid, whether subproofs may be reused, and whether to recheck, recompose, restrict, defer or reject. AL083 preserves its native verdict and restrictions. A local interface-compatible result, transformation-chain result, state-impact assessment, reasoning receipt, test or schema parse cannot substitute for an AL-630 composition verdict. If AL-630's canonical receipt/interface is unavailable, record UNKNOWN/BLOCKED; do not infer a verdict from prose or duplicate its algorithm.

The profile does not execute solvers/checkers, change owner contracts, update AL-630 records, approve consumers or authorize merge/build/release/migration/deployment/action. The read-only result is attached to existing ValidationAssessmentReceipt and ChangeRecord lineage.
