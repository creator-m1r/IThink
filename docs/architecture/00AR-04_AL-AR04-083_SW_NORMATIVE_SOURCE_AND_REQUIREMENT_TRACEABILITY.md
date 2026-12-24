# AL083-SW-TRACE-001 — Нормативная трассировка источников, требований и полномочий

**Profile:** AL083-SW-PROFILE-001  
**Policy model:** AL083-SW-POLICY-001  
**Data contract:** AL083-SW-DATA-001  
**Validator:** AL083-SW-VALIDATOR-001  
**Canonical owner:** AL-AR04-083  
**Version:** 1.0.0-draft  
**Date:** 2026-12-23  
**Status:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Maturity:** documentary specification; no traceability runtime  
**Normative rule:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`

---

## 1. Purpose

This profile defines a source-to-requirement-to-policy-to-owner-to-evidence traceability contract for software-change governance. It makes normative authority inspectable without transferring authority to the policy bundle, validator, evaluator, contributor, or any internal skill.

The required trace chain is:

\`Normative source snapshot → source clause → normalized requirement binding → canonical owner → policy rule → transition gate → required evidence/check → validation result → human/owner decision → AL-083 ChangeRecord\`.

Every edge is explicit, versioned, scoped and digest-bound. A label, filename, heading, hyperlink, summary, model-generated paraphrase or matching keyword is not sufficient evidence that the underlying requirement has been preserved or satisfied.

This is a subordinate profile of AL-AR04-083. It does not create a new AL stage, independent governance authority, second change registry, parallel policy registry, alternate source of truth, independent Cognitive Identity, approval ledger, evidence store or execution controller.

## 2. Normative boundary and authority

### 2.1. The source documents have different jobs

1. **Constitution** defines the target architecture and constitutional invariants of one Cognitive Identity, shared state/memory/world model, unified executive/decision control and accountability.
2. **AGENTS.md** defines mandatory repository-wide conduct: no simplification, source-first editing, preservation of IDs and details, traceability, exception authorization, review and unified-mind rules.
3. **CL** defines a concrete repository-wide operational prohibition: GitHub Actions must not run without prior direct owner authorization, and local/manual validation must be preferred and honestly reported.
4. **AL-AR04-083** owns the general governed-learning, capability-change and ChangeRecord lifecycle, including change classes, control levels, authority, independent review, dual control, approval, staged rollout, monitoring and recovery.
5. **AL083-SW** specializes AL-083 for software artifacts and binds source revisions, artifact manifests, requirements, architecture impact, provenance, verification, human decisions, build/release/deployment and migration evidence.
6. **AL083-SW-POLICY** expresses the applicable, already-authorized requirements as versioned machine-readable policy. It cannot change the source requirement or grant itself authority.

### 2.2. Precedence is not guessed

The Constitution section 12 explicitly establishes its interpretation priority relative to AL-073, base functional specifications 00C–00Z, specialized AL-AR04 documents, README, roadmap and examples. AGENTS.md separately states that it is mandatory across repository participants and that local instructions cannot cancel its requirements. CL is an active normative rule that operates with AGENTS.md and the no-simplification constant. AL-083 defines canonical owner responsibilities for its domain.

This profile does not invent a total ordering between every source where the source documents do not explicitly define one. The following distinctions are mandatory:

- constitutional requirements cannot be weakened by a subordinate profile or policy;
- repository-wide AGENTS.md requirements cannot be silently removed by a local document, template, agent or policy bundle;
- CL's specific prohibition cannot be bypassed by convenience, a generic task request, a validator result or a local policy exception;
- AL-083 owns the governed change lifecycle in its domain; AL083-SW and AL083-SW-POLICY remain subordinate specializations;
- where two applicable mandatory requirements cannot be reconciled using an explicit source-defined precedence rule, the result is CONFLICT / OWNER_REVIEW_REQUIRED, not an inferred override;
- a more specific policy rule does not gain authority merely because it is more specific, newer, machine-readable or easier to execute.

A policy bundle records the precedence actually supported by source authority. It does not create precedence by assigning a numeric rank. The P0–P5 policy priority classes are evaluation controls, not a power to rewrite the source hierarchy.

### 2.3. Normative source classes

| Source class | Examples | What the class authorizes |
|---|---|---|
| CONSTITUTIONAL | Constitution, explicit constitutional amendments | Defines constitutional constraints; change requires the owner-governed process and cannot be self-authorized by a policy |
| REPOSITORY_ROOT_GOVERNANCE | AGENTS.md | Defines repository-wide participant obligations and change discipline |
| REPOSITORY_NORMATIVE_RULE | CL and other explicitly active CL documents | Defines a bounded mandatory repository rule within its stated scope |
| CANONICAL_AL_OWNER | AL-AR04-083 | Owns its change-governance domain and canonical lifecycle |
| SPECIALIZED_OWNER_PROFILE | AL083-SW | Refines the canonical owner's domain; cannot contradict or replace its owner |
| POLICY_PROJECTION | AL083-SW-POLICY PolicyBundleRecord | Machine-readable projection of already authorized source requirements |
| CHANGE_SPECIFIC | approved ChangeRecord decisions and exact-scope conditions | Constrains one exact change within delegated authority |
| ADVISORY | guidance, examples, non-normative research | Informs but cannot satisfy or waive a mandatory requirement |

### 2.4. No silent source promotion

A document's class is established by its explicit status, owner, source history and applicable governance—not by its title, directory, capitalization, age, line count or presence in the repository. A draft, proposal, research note, open PR or NOT_STARTED validation plan is not automatically an active normative rule.

The current profile itself is PROPOSED. It cannot be used as evidence that the traceability mechanism is already enforced.

## 3. Frozen source snapshot

The initial source inventory is pinned to the PR #417 head snapshot, commit:

\`a322a5c7d277504e9a7bc37e6397f8092ef86480\`.

| Source ID | Canonical path | Source blob SHA | Frozen source tree SHA | Authority class | Source status | Version / maturity |
|---|---|---|---|---|
| SRC-CONST-001 | `docs/architecture/00_UNIFIED_MIND_ARCHITECTURE_CONSTITUTION.md` | `c720196ff3a0077e88aba8c31c65c64986b87e87` | `fdd1b7864af85092692024a6c8d318a06b0be434` | CONSTITUTIONAL | NORMATIVE | architecture specification v1.0 |
| SRC-AGENTS-001 | `AGENTS.md` | `7edb8cf90a1bb8f62268f3174305d489ab811003` | `fdd1b7864af85092692024a6c8d318a06b0be434` | REPOSITORY_ROOT_GOVERNANCE | NORMATIVE | repository-wide root instructions |
| SRC-CL-001 | `docs/governance/CL_GITHUB_ACTIONS_PROHIBITION_AND_LOCAL_VALIDATION.md` | `493a57e3ada086c55ede9e5c33f03f0c1580de4b` | `fdd1b7864af85092692024a6c8d318a06b0be434` | REPOSITORY_NORMATIVE_RULE | NORMATIVE_ACTIVE | CL / 2026-12-19 |
| SRC-AL083-001 | `docs/architecture/00AR-04_AL-AR04-083_UNIFIED_COGNITIVE_LEARNING_GOVERNANCE_SAFE_SELF_MODIFICATION_CAPABILITY_CHANGE_CONTROL.md` | `157ca5e2b05221ab82dee3772bdcad5e34c965e8` | `fdd1b7864af85092692024a6c8d318a06b0be434` | CANONICAL_AL_OWNER | UNKNOWN | L1 / v1.0 architecture specification; approval status not inferred |
| SRC-SW-001 | `docs/architecture/00AR-04_AL-AR04-083_SW_SOFTWARE_ARTIFACT_CHANGE_CONTROL_PROFILE.md` | `91c0fa1aaba81c710635cb7737b63dba7a6cfd83` | `fdd1b7864af85092692024a6c8d318a06b0be434` | SPECIALIZED_OWNER_PROFILE | PROPOSED | L1 / OWNER_REVIEW_REQUIRED |
| SRC-POL-001 | `docs/architecture/00AR-04_AL-AR04-083_SW_POLICY_MODEL_AND_TRANSITION_GOVERNANCE.md` | `a59a230eab9efe0528960322a802d2151cc372dd` | `fdd1b7864af85092692024a6c8d318a06b0be434` | POLICY_PROJECTION | PROPOSED | L1 / OWNER_REVIEW_REQUIRED |

The frozen source tree SHA is `fdd1b7864af85092692024a6c8d318a06b0be434` for commit `a322a5c7d277504e9a7bc37e6397f8092ef86480`. Blob SHA is the repository's immutable Git object identifier, not a claim that the source has been cryptographically signed or independently authenticated. The canonical source-manifest digest and clause-level content digests have not yet been computed; no PolicyBundleRecord instance has been created. The table is a documentary inventory, not a cryptographically attested bundle. A later source revision creates a new source snapshot and new bindings; it must not overwrite this historical inventory.
`SRC-AL083-001` deliberately has `sourceStatus=UNKNOWN`: its L1 architectural maturity and canonical ownership do not by themselves prove an explicit approval/activation state. `SRC-SW-001`, `SRC-POL-001` and this trace profile are PROPOSED and cannot be treated as active authority until their owner-governed status changes.

`NTR-POL-001…004` describe constraints of the proposed policy profile itself. They cannot be used to self-authorize that profile or bootstrap its own ACTIVE state; until owner authorization they are design constraints only.


The source snapshot itself must include repository identity, commit SHA, tree SHA, path, blob SHA, file mode, source status/version, retrieval time semantics and digest algorithm. A branch name alone is not a source identity.

## 4. Canonical requirement identifiers

The following IDs are introduced by this profile as stable trace identifiers. They do not replace section numbers, invariant IDs, AL procedure IDs or existing source text. Each ID points to a source anchor and a faithful requirement interpretation. The complete original source text remains authoritative.

### 4.1. Constitution requirements

| Requirement ID | Source anchor | Normative obligation | Policy/validator consequence |
|---|---|---|---|
| NTR-CONST-001 | Constitution §1 | IThink has one continuous Cognitive Identity and one logical subject; internal functions and execution nodes do not become independent minds | reject policy/evidence models that create independent internal identity or autonomous policy authority |
| NTR-CONST-002 | Constitution §2.1–2.9 | goals, Working State, Long-Term Memory, World Model, Executive Control, Decision & Action Control, Learning & Consolidation and Accountability Trace are system-wide shared functions | architecture impact closure must identify affected shared contracts and owners |
| NTR-CONST-003 | Constitution §3 | skills are versioned procedures called by the unified runtime; they do not own independent memory, global goals, policy or self-modification authority | skill output is evidence/candidate input, never global authorization |
| NTR-CONST-004 | Constitution §4 | parallel execution remains under one Cognitive Identity and exact task/context/skill/execution versioning | parallel work must retain one identity and context lineage |
| NTR-CONST-005 | Constitution §5 | external participants remain external; consensus among external systems is not proof of truth | source independence and external provenance are explicit |
| NTR-CONST-006 | Constitution §6 | memory preserves source/observation/claim/hypothesis/inference/interpretation/summary distinctions and status/time/provenance | source text, normalized requirement, inference and summary must be distinct record classes |
| NTR-CONST-007 | Constitution §7 | the unified cognitive cycle checks evidence, applicability, limits, risks, authority and effects before action and consolidation | policy eligibility cannot replace decision/action control or effect verification |
| NTR-CONST-008 | Constitution §8 | independent checking requires independent methods/data/sources, not internal voting or repeated correlated outputs | review independence requires evidence of method/source independence |
| NTR-CONST-009 | Constitution §10–11 | migration preserves IDs, steps, branches, errors, recovery, sources, examples, metrics and tests; listed invariants remain binding | every migration/change requires completeness and semantic-preservation evidence |
| NTR-CONST-010 | Constitution §12 | Constitution has explicit interpretation priority over AL-073, base 00C–00Z, specialized AL-AR04, README, roadmap and examples | subordinate policy cannot reverse constitutional precedence |

### 4.2. AGENTS.md requirements

| Requirement ID | Source anchor | Normative obligation | Policy/validator consequence |
|---|---|---|---|
| NTR-AGENT-001 | AGENTS §1–3 | \`ITHINK_NO_SIMPLIFICATION = TRUE\`; no unapproved shortening, deletion or semantic compression | changed-content completeness check is mandatory |
| NTR-AGENT-002 | AGENTS §4.1–4.4 | read source/dependencies first; preserve original wording and IDs; add formalization rather than replace source; preserve every operation, condition, branch, check and recovery path | exact source baseline and content-preservation map required |
| NTR-AGENT-003 | AGENTS §4.5–4.10 | maintain source→new location→change type→reason→preservation verification; mark unknowns; record version/author/reason/scope/compatibility/checks; inspect dependent artifacts | RequirementTraceMap and dependency closure mandatory |
| NTR-AGENT-004 | AGENTS §5 | exception to no-simplification requires prior direct, specific owner permission with target, allowed transformation, reason, preservation and verification scope | no implicit waiver; exact human authority and decision binding |
| NTR-AGENT-005 | AGENTS §6 | detect and block lost IDs, branches, criteria, errors, recovery, limitations and source trace; do not accept defective change | loss of normative content blocks transition |
| NTR-AGENT-006 | AGENTS §7 | completeness outranks brevity; verifiability outranks speed; summary is an additional navigation layer only | summary cannot be the sole normative evidence |
| NTR-AGENT-007 | AGENTS §8 | every participant reads AGENTS before modifying repository materials; reviewers check it | contributor/agent acknowledgment and review evidence |
| NTR-AGENT-008 | AGENTS §9 | one Cognitive Identity, shared Working State/Long-Term Memory/World Model and one accountable cognitive system; no competing skill memories or independent internal agents | constitutional architecture checks apply to software and policy changes |
| NTR-AGENT-009 | AGENTS §10 | subject skills do not redesign core mind or duplicate core algorithms; registry and authoring boundaries are checked | owner routing and duplicate-owner scan required for new capability IDs |
| NTR-AGENT-010 | AGENTS §11 | GitHub Actions prohibited without prior direct owner permission; local validation preferred; results reported honestly | CL binding required; no policy can auto-authorize Actions |
| NTR-AGENT-011 | AGENTS §12–22 | historical knowledge transfer, source anchors, append-only evidence and SQL memory structure have additional specific preservation constraints | when affected, add exact section-specific requirements; do not treat unrelated sections as applicable without scope evidence |

### 4.3. CL requirements

| Requirement ID | Source anchor | Normative obligation | Policy/validator consequence |
|---|---|---|---|
| NTR-CL-001 | CL §1 | no workflow, job, rerun or automatic trigger without prior direct owner authorization | default execution permission is DENY / NOT_AUTHORIZED |
| NTR-CL-002 | CL §1, §5 | general requests to continue, check or finish do not constitute permission | authorization must identify exact action/scope |
| NTR-CL-003 | CL §3–4 | finish a coherent package; perform available local checks and avoid duplicate/intermediate CI runs | validation plan identifies local checks and package boundary |
| NTR-CL-004 | CL §5 | permission is prior, direct, specific, limited to a workflow/package and bounded number of runs | human decision binding includes workflow/ref/commit/jobs/run-count |
| NTR-CL-005 | CL §6 | workflow configuration and triggers remain governed; workflow_dispatch is not permission by itself | presence of dispatch capability never satisfies authorization |
| NTR-CL-006 | CL §7 | never report an unrun check as PASS or CI success | verification evidence distinguishes NOT_RUN, local PASS and CI PASS |
| NTR-CL-007 | CL §8–9 | violations are process defects; CL operates with AGENTS and no-simplification requirements | mandatory CL rule and AGENTS lineage retained together |

### 4.4. AL-AR04-083 requirements

| Requirement ID | Source anchor | Normative obligation | Policy/validator consequence |
|---|---|---|---|
| NTR-AL083-001 | AL-083 §1–3 | one unified change-governance process and shared identity; specialized executors do not become independent change authorities | one parent ChangeRecord and one accountable identity |
| NTR-AL083-002 | AL-083 §4 | classify C0–C7 and control L0–L4 by impact, irreversibility, privilege and scope | most restrictive applicable classification wins |
| NTR-AL083-003 | AL-083 §5 | data/source rights, provenance and allowed use are explicit | rights/provenance evidence required where relevant |
| NTR-AL083-004 | AL-083 §6–8 | learning and self-modification require controlled evidence, resistance to poisoning, leakage, overfitting, backdoors and harmful optimization | relevant risk checks cannot be removed by a software profile |
| NTR-AL083-005 | AL-083 §9 | ChangeRecord lifecycle states and transitions remain canonical | software-specific statuses remain subordinate projections |
| NTR-AL083-006 | AL-083 §10 steps 01–06 | preserve intent, classify change, baseline, identify owner/authority and impact closure | source intent, owner and architecture impact must resolve before later gates |
| NTR-AL083-007 | AL-083 §10 steps 07–24 | data, poisoning, leakage, hypothesis, criteria, baseline, isolated candidate, ability/regression/forgetting/distribution/backdoor/security/rights/reversibility/compatibility checks | applicable owner evidence and checks must be mapped, not summarized away |
| NTR-AL083-008 | AL-083 §10 steps 25–30 | independent review, dual control, human approval, staged/canary plan and comparison | review and approval are separate authority/evidence edges |
| NTR-AL083-009 | AL-083 §10 steps 31–46 | promotion, monitoring, drift response, rollback/freeze, model/memory update, dependency review, lessons, archive, revalidation and closure | transition matrix retains post-change obligations and recovery |
| NTR-AL083-010 | AL-083 §11–14 | preserve normative invariants, acceptance scenarios, metrics, failure and recovery behavior | source requirements map to exact invariants/scenarios; no unsupported PASS |
| NTR-AL083-011 | AL-083 §15–17 | unresolved questions remain explicit; no autonomous policy/authority boundary changes | unresolved owner, authority or safety boundary yields BLOCKED/UNKNOWN |

### 4.5. AL083-SW requirements

| Requirement ID | Source anchor | Normative obligation | Policy/validator consequence |
|---|---|---|---|
| NTR-SW-001 | SW profile §1–3 | software changes are one child package under the AL-083 ChangeRecord; no second registry or authority | package must bind parent ChangeRecord |
| NTR-SW-002 | SW profile §3.6–3.7 | Constitution, AGENTS and CL are normative; declared rule is not proof of technical enforcement | separate normative status from observed technical enforcement |
| NTR-SW-003 | SW profile §4 | classify source, tests, interfaces, schemas, migrations, policy, workflow, dependencies, data, build/release/deployment; choose strictest impact class | artifact-level classification and aggregate risk |
| NTR-SW-004 | SW profile §5 | exact source revision, manifest, authorship, requirement map, impact closure, dependencies, verification, build, migration, human decision and release evidence are distinct | exact artifact and evidence bindings |
| NTR-SW-005 | SW profile §6 | software lifecycle cannot collapse approval, merge, build, release, deployment, observation and acceptance | each transition has its own gate and receipt |
| NTR-SW-006 | SW profile §7–11 | AL083-SW-01…24 procedures retain their inputs, operations, outputs, failure/recovery and verification duties | procedure-level trace IDs preserved |
| NTR-SW-007 | SW profile §12 | INV083-SW-001…064 remain binding; in particular one ChangeRecord and no autonomous governance-boundary changes | policy references exact invariant IDs |
| NTR-SW-008 | SW profile §13–15 | missing, unknown, stale, mismatched and unverified evidence blocks or limits transition; unresolved engineering questions remain open | no inference from absence; unknown is not pass |
| NTR-SW-009 | SW profile §17 | no autonomous source changes, approval, merge, migration, build, release, deployment, rollback, CI or permission changes | explicit prohibited actions and authority separation |

### 4.6. Policy projection requirements

| Requirement ID | Source anchor | Normative obligation | Policy/validator consequence |
|---|---|---|---|
| NTR-POL-001 | AL083-SW-POLICY §1–3 | policy is a subordinate projection of already-authorized requirements and cannot become a new source of truth | every normative rule points to a source binding and requirement ID |
| NTR-POL-002 | AL083-SW-POLICY §4–10 | scope, priority, conflict, transition, unknown, exception, lifecycle and deterministic evaluation semantics remain explicit | no missing policy dimensions or implicit wildcard |
| NTR-POL-003 | AL083-SW-POLICY §11–18 | policy decision is separate from human decision, execution, lifecycle and enforcement | decision receipt never grants action authority |
| NTR-POL-004 | AL083-SW-POLICY §19 | profile remains proposed; no engine/enforcement/approval or activation claimed | policy activation is blocked until owner authorization and evidence |

## 5. Requirement-to-policy mapping contract

Every mandatory policy rule must carry:
- one or more exact \`normativeRequirementIds\`;
- exact \`normativeSourceBindingIds\`;
- exact source clause anchors and source snapshot digests through those bindings;
- canonical owner domain and owner evidence reference;
- applicability scope and reason;
- mandatory/advisory classification inherited from the source, not invented by the policy author;
- effect and transition gates;
- required evidence and check IDs;
- unknown/missing evidence behavior;
- waiver/non-waivable state derived from source authority;
- source-defined exception authority, if any;
- verification scenarios and result status.

A policy rule with no source binding is not normative. It may be retained as ADVISORY only if its advisory nature is explicit and it cannot satisfy a mandatory gate.

A source requirement that has no policy rule is not automatically omitted from the system. It must be classified as:
- \`NOT_APPLICABLE_WITH_REASON\` with evidence of a true scope mismatch;
- \`OWNER_REVIEW_REQUIRED\` when no canonical owner/rule mapping exists;
- \`UNMAPPED_MANDATORY\` and BLOCKED when it is mandatory and applicable;
- \`NOT_YET_MACHINE_EXPRESSIBLE\` when it remains a human-review obligation and is explicitly routed to the owner.

No source requirement is silently deleted because it is difficult to encode.

## 6. Trace coverage and completeness

Coverage is not a single percentage that can hide critical omissions. It is a vector:

1. source inventory coverage;
2. source clause extraction coverage;
3. requirement identity coverage;
4. canonical owner coverage;
5. policy rule coverage;
6. transition gate coverage;
7. evidence/check coverage;
8. exception authority coverage;
9. validation scenario coverage;
10. runtime/technical enforcement observability coverage.

Each dimension reports numerator, denominator, excluded elements, exclusion reason, source snapshot digest, method, reviewer and uncertainty. A weighted average or percentage must never override a missing mandatory requirement, unowned authority, unresolved precedence conflict, unverified exception or prohibited operation.

Completeness statuses:
- \`COMPLETE_FOR_DECLARED_SCOPE\`;
- \`PARTIAL_WITH_EXPLICIT_GAPS\`;
- \`BLOCKED_BY_UNMAPPED_MANDATORY\`;
- \`CONFLICTED_BY_SOURCE_AUTHORITY\`;
- \`UNKNOWN_SOURCE_INVENTORY\`;
- \`STALE_SOURCE_SNAPSHOT\`;
- \`NOT_ASSESSED\`.

The declared scope includes all mandatory sections of the six source documents in §3, not merely the rows displayed in a report. A row-based table is an initial canonical mapping, not permission to ignore unlisted paragraphs, lists, tables, code blocks, footnotes or linked normative dependencies. Structural extraction and normative semantic decomposition follow AL083-SW-REQ-INTERPRETATION-001; every source block is represented or retained as an explicit unsupported/unclassified gap.

## 7. Source change, drift and invalidation

When any source path, blob SHA, commit/tree snapshot, source status, authority owner or source-defined precedence changes:

1. create a new immutable source snapshot;
2. compare the old and new source contents at clause level;
3. preserve old requirement IDs when semantics remain stable;
4. create a new requirement version/identity when meaning, scope, authority or conditions change;
5. record added, changed, removed, moved, split, merged and superseded source clauses;
6. identify all dependent policy rules, transition rules, exception bindings, validator receipts, change packages and open approvals;
7. invalidate or mark STALE every dependent decision whose exact source lineage no longer matches;
8. obtain owner review for semantic changes, removals, conflicts or changed exception authority;
9. do not reactivate policy from a mutable branch name or newly updated source without a new authorized policy lifecycle event.

A changed source does not retroactively rewrite the historical basis of an earlier decision. Historical decisions retain the source snapshot they actually used.

## 8. Authority and exception rules

- The validator may verify source bindings but cannot authorize a source change.
- The policy author cannot promote a draft source to normative status.
- A policy approver cannot waive a requirement owned by another canonical owner unless that owner explicitly delegated the authority in an exact, verifiable source.
- No exception may weaken the Constitution, one-Cognitive-Identity boundary, AGENTS no-simplification rule, CL's prior-owner-authorization prohibition, legal/rights obligations or a source-declared non-waivable constraint.
- The AGENTS.md §5 no-simplification exception requires direct, prior, specific owner authorization and preservation evidence; it cannot be synthesized from a PolicyExceptionBinding alone.
- CL authorization to run Actions must be direct, prior, specific and exact-scope; a policy bundle, validator PASS, workflow_dispatch setting or generic task request cannot substitute.
- AL-083 owner approval, software owner review, human approval, merge, build, release and deployment remain separate events and authority domains.
- Where an authority grant, delegation or source owner cannot be authenticated and scope-checked, return UNKNOWN/BLOCKED.

## 9. Validator integration algorithm

The validator's normative trace phase executes before transition eligibility is calculated:

1. Freeze repository identity, commit SHA, tree SHA, source paths, blob SHAs, source statuses and policy digest.
2. Resolve each NormativeSourceBinding to exact source identity; reject mutable or ambiguous references.
3. Verify source status and authority class from the source metadata and authorized history; do not infer ACTIVE from filename or existence.
4. Resolve all declared source anchors and compare the bound clause content/digest.
5. Resolve each NormativeRequirementBinding and verify stable ID, source anchor, semantic interpretation, owner, scope and status.
6. Verify that every mandatory policy rule has one or more source requirement IDs and source binding IDs.
7. Verify that every applicable mandatory source requirement is represented by a rule or an explicit owner-routed human-review obligation.
8. Verify no rule claims stronger authority, broader scope, fewer conditions or weaker controls than its source.
9. Verify waiverability and exception authority against the exact source clause and owner delegation.
10. Detect contradictory source requirements; apply only explicit source-defined precedence, otherwise return CONFLICT.
11. Calculate the multidimensional coverage vector and preserve denominators and exclusions.
12. Compare source snapshots with prior receipts; invalidate dependent decisions on drift.
13. Produce a NormativeTraceAssessment with clause-level gaps, owner routing, coverage, conflicts and invalidation reasons.
14. If any applicable mandatory source requirement is unmapped, unowned, stale or conflicted, prevent transition eligibility.
15. Bind the NormativeTraceAssessment into the PolicyDecisionReceipt and ValidationAssessmentReceipt.

This phase is read-only. It does not fetch arbitrary external URLs, mutate sources, edit policy, approve changes, execute transitions or update the AL-083 ChangeRecord without its authorized write path.

## 10. Required outputs

A normative trace assessment must include:
- repository identity, commit SHA, tree SHA and source snapshot digest;
- exact source bindings and their source status/authority class;
- clause-level source IDs and requirement IDs;
- source text digest and source locator;
- normalized requirement interpretation and semantic-preservation note;
- canonical owner, delegation evidence and decision scope;
- linked policy rule IDs, transition gate IDs and evidence/check IDs;
- applicability result and scope proof;
- non-waivable/waivable status and source-grounded exception authority;
- per-requirement outcome and reason codes;
- source conflicts, missing owners, unmapped requirements and stale dependencies;
- multidimensional coverage vector with denominators/exclusions;
- reviewer/authority receipts and exact candidate/context digests;
- limitations, unknowns and non-claims.

## 11. Invariants

- **INV-TRACE-001:** no policy rule can become normative without exact source lineage.
- **INV-TRACE-002:** source path without immutable revision and content digest is insufficient.
- **INV-TRACE-003:** source existence does not prove normative activation.
- **INV-TRACE-004:** source status and owner authority are separate properties.
- **INV-TRACE-005:** summaries never replace the complete source clause.
- **INV-TRACE-006:** no simplification or content loss is permitted without exact prior owner permission.
- **INV-TRACE-007:** source requirements preserve original IDs and stable trace IDs.
- **INV-TRACE-008:** requirement interpretation cannot silently broaden, narrow or reverse source meaning.
- **INV-TRACE-009:** every mandatory rule has a canonical owner and source-backed authority.
- **INV-TRACE-010:** every mandatory source requirement is mapped or explicitly BLOCKED/OWNER_REVIEW_REQUIRED.
- **INV-TRACE-011:** no implicit wildcard applies to source scope.
- **INV-TRACE-012:** no source authority is inferred from recency, specificity, machine readability or file location.
- **INV-TRACE-013:** Constitution cannot be overridden by subordinate policy.
- **INV-TRACE-014:** AGENTS.md and CL cannot be bypassed by generic task wording or a local policy.
- **INV-TRACE-015:** CL run authorization is direct, prior and exact-scope.
- **INV-TRACE-016:** AL083-SW remains subordinate to AL-083 and uses one ChangeRecord.
- **INV-TRACE-017:** internal skills/evaluators do not acquire independent Cognitive Identity or global authority.
- **INV-TRACE-018:** source conflicts are preserved; they are not averaged or voted away.
- **INV-TRACE-019:** missing mandatory source mappings block eligibility.
- **INV-TRACE-020:** NOT_APPLICABLE requires positive scope-mismatch evidence.
- **INV-TRACE-021:** unknown source status or authority never becomes PASS.
- **INV-TRACE-022:** source drift invalidates dependent policy decisions and approvals.
- **INV-TRACE-023:** historical decisions retain the exact source snapshot used.
- **INV-TRACE-024:** exception authority is inherited from the source owner, never created by the policy bundle.
- **INV-TRACE-025:** policy evaluation is separate from human approval and action execution.
- **INV-TRACE-026:** coverage percentages cannot conceal missing mandatory obligations.
- **INV-TRACE-027:** no validator/evaluator self-authorization or policy self-activation.
- **INV-TRACE-028:** all source additions/removals/changes retain an append-only change history.
- **INV-TRACE-029:** every reported result includes method, scope, evidence and limitations.
- **INV-TRACE-030:** the trace profile itself remains proposed until explicitly reviewed and authorized.

## 12. Read-only projections

1. SourceSnapshotProjection.
2. SourceAuthorityProjection.
3. SourceStatusProjection.
4. SourceClauseProjection.
5. RequirementIdentityProjection.
6. RequirementOwnerProjection.
7. RequirementApplicabilityProjection.
8. RequirementPolicyCoverageProjection.
9. TransitionGateCoverageProjection.
10. EvidenceCoverageProjection.
11. ExceptionAuthorityProjection.
12. SourceConflictProjection.
13. SourceDriftProjection.
14. NormativeCompletenessProjection.
15. UnmappedMandatoryProjection.
16. HistoricalDecisionLineageProjection.
17. TechnicalEnforcementObservabilityProjection.

Each projection must be reproducible from the same frozen source snapshot and the same evaluator semantics version. Projections are views, not independent registries or mutable authority stores.

## 13. Normative requirement interpretation and semantic preservation

[AL083-SW-REQ-INTERPRETATION-001](00AR-04_AL-AR04-083_SW_REQUIREMENT_INTERPRETATION_AND_SEMANTIC_PRESERVATION.md) defines the subordinate procedure for exact source segmentation, structural/context closure, normative candidate parsing, deontic and logical semantics, atomic decomposition, semantic preservation and omission detection. This profile retains ownership of source-to-requirement traceability; the interpretation profile does not create a second requirement registry or change normative authority.

Every NormativeRequirementBinding produced by the interpretation process must bind exact sourceSegmentIds, structureNodeIds, parent/child ARU identities, logicalDependencyRefs, SemanticPreservationAssessment and RequirementExtractionAssessment. Missing source blocks, ambiguous semantics, unsupported content, parser truncation or unreviewed normative force remain explicit gaps and cannot be treated as complete coverage.

AL-624 retains its safety-specific Atomic Closure Obligation and requirement-to-runtime safety evidence closure. AL-034/050/067/072/074 retain learning, knowledge consolidation, conflict arbitration, accountability and memory ownership respectively.

## 14. Maturity and non-claims

- This document is a proposed L1 specification.
- The six source files were read at the pinned PR #417 head snapshot; source bindings are documentary and require independent owner confirmation.
- The initial matrix is not a claim that every paragraph in every source has already been extracted into machine-readable form.
- No normative source parser, requirement extraction runtime, semantic preservation evaluator, policy compiler, traceability runtime, signature verifier or enforcement service was implemented.
- No legal assessment, formal proof, completeness proof, NIST certification or security certification is claimed.
- No policy was approved, activated or applied.
- No tests, GitHub Actions, CI, builds, migrations, releases, deployments or rollbacks were run.
- All future validation scenarios begin NOT_STARTED.
- The profile cannot amend Constitution, AGENTS.md, CL or AL-083; changes to those sources require their existing owner-governed procedures.
