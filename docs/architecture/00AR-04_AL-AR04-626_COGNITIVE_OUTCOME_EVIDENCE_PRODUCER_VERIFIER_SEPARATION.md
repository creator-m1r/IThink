# AL-AR04-626 — Cognitive Outcome Evidence Producer–Verifier Separation

**Status:** L1 documentary architecture specification; read-only cross-owner outcome assurance assessment.  
**Parent:** AL-AR04-625 — Runtime Assumption Validity and Context Reconciliation.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity and one unified mind; multiple methods, evidence paths and owner roles do not imply multiple autonomous minds.

## 1. Repository audit and accepted architectural gap

The repository already has canonical owners for adjacent responsibilities:

- **AL-575** owns execution, preflight, runtime supervision, fallback, independent outcome verification and action closure.
- **AL-602** owns verification/assurance receipts and their admission semantics.
- **AL-599** owns formal artifact integrity, proof provenance and formal-evidence admission.
- **AL-620** owns reconciliation and independence semantics for external witness checkpoints.
- **AL-619** owns answerability, account-giving and the evidence-backed response to a legitimate challenge.
- **AL-087** owns the assurance case, claim/evidence argument, residual-risk acceptance and lifecycle review.
- **AL-086** owns external audit, regulatory evidence governance and independent oversight.
- **AL-075** owns authority, delegation and responsibility boundaries.
- **AL-130 / AL-145** retain provenance, trace integrity and diagnostic findings.
- **AL-084 / AL-085** retain participant standing, contestability and review pathways.
- **AL-623 / AL-624 / AL-625** respectively assess monitor trustworthiness, requirement-to-effect evidence closure and runtime assumption validity.

These owners can each provide a valid local record while a more general cognitive failure remains possible: the same producer can generate an artifact, generate the expected answer, run a self-check, select favorable evidence and then present the resulting self-confirmation as independent proof. This can occur in code generation, mathematical derivation, scientific analysis, planning, knowledge extraction, model evaluation, test generation, proof construction and task reporting—not only in physical action execution.

**Accepted gap:** no dedicated cross-owner contract assesses the *producer-to-verifier separation and oracle independence for each cognitive outcome claim*, across the whole unified mind and its tools, before a result is represented as independently corroborated to downstream reasoning.

This is not a demand for a second autonomous agent. The unified mind may perform self-checks and multiple verification methods. The key distinction is epistemic and architectural: a producer's assertion, self-test or explanation is not independent corroboration merely because it is emitted through another interface, process, model call or software component. Independence must be evidenced across relevant dimensions: method, implementation, oracle, data, environment, lineage, authority, custody, incentives and timing. For critical claims, an owner policy may require a competent human, separate organization or external assessor.

**AL-626 contribution:** a read-only assessment of the exact outcome, producer lineage, verifier, normative oracle, evaluation criteria, information exposure, method/data/environment separation, coverage, adversarial challenge, conflicts, custody, version binding and conclusion limits. It publishes a bounded outcome-assurance handoff to canonical owners. It does not execute verification, create another verifier, rewrite canonical results, certify truth or authorize action.

The 2026 Outcome Assurance research explicitly warns that an executing agent may participate in generating evidence but should not unilaterally establish that the conditions for its own successful completion have been satisfied. AL-626 generalizes that separation principle while preserving one unified cognitive identity. See Research 214.

## 2. Scope and canonical ownership

| Owner | Canonical responsibility | AL-626 consumes / returns |
|---|---|---|
| AL-575 | Execution, supervision, fallback and action outcome verification | Exact execution and outcome records; no duplicate execution verifier |
| AL-602 | Verification and assurance receipts | Receipt identity, admission and limitations |
| AL-599 | Formal artifact integrity and proof admission | Proof/checker binding, axioms and trust boundary |
| AL-620 | External witness checkpoint reconciliation and independence | Witness receipts and bounded external-witness conclusions |
| AL-619 | Accountability and account-giving | Challenge, response and answerability records |
| AL-087 | Integrated assurance case and claim/evidence argument | Claim context and assurance-use boundary |
| AL-086 | External audit and regulatory evidence governance | Independent audit requirements and findings |
| AL-075 | Authority, delegation and responsibility | Evaluator authority and role constraints |
| AL-130 / AL-145 | Provenance, trace and diagnostics | Artifact lineage, custody, source identity and diagnostic records |
| AL-084 / AL-085 | Participant standing and contestability | Challenge standing, reviewer and appeal route |
| AL-623 / AL-624 / AL-625 | Monitor assurance, requirement closure and assumption validity | Related bounded evidence and unresolved limitations |

AL-626 owns no canonical artifact, task, execution, proof, claim, evidence item, external witness, human credential or authority record. Its output is a read-only assessment projection.

## 3. Fundamental distinctions

1. **Producer ≠ verifier.** A producer's self-description is not an independent evaluation.
2. **Self-check ≠ independent corroboration.** Another function, process or model call may share the same method, data and failure mode.
3. **One mind ≠ one method.** A unified cognitive identity can use diverse verification methods without spawning separate autonomous agents.
4. **Different agent labels ≠ independence.** Multiple agents may share prompts, weights, data, tools, oracle, host and incentives.
5. **Different code ≠ independent oracle.** Two implementations may encode the same mistaken specification.
6. **Passing test ≠ correct oracle.** A defective oracle can systematically approve wrong outputs.
7. **Proof checked ≠ premises true.** A proof establishes only its formal statement under its axioms, semantics and trusted checker.
8. **Artifact validity ≠ task success.** Syntactic correctness, conformance, user-goal achievement and physical effect are distinct.
9. **No counterexample found ≠ proof of absence.** Search power and coverage limit the conclusion.
10. **Human signature ≠ meaningful review.** Competence, access, authority, time and freedom to reject matter.
11. **External witness ≠ full independent verification.** Witnessing existence or checkpoint inclusion does not establish semantic correctness.
12. **Agreement ≠ independence.** Correlated methods and common-cause defects can agree on the same wrong answer.
13. **Reproducibility ≠ truth.** A repeatable method can repeat a shared defect.
14. **Confidence score ≠ assurance argument.** A scalar must not conceal missing mandatory dimensions.
15. **Assessment ≠ authorization.** AL-626 never grants authority or operational permission.

## 4. Core model

### 4.1 Outcome Assurance Subject (OAS)

`OAS = (owner_ref, subject_id, revision, intended_claim, intended_use, success_predicate, system_subject, lifecycle_epoch, provenance)`

OAS references the canonical artifact/result/task outcome. AL-626 does not create a competing result registry.

### 4.2 Producer Contribution Map (PCM)

`PCM = (producer_ref, role, capability, model_or_tool_revision, input_refs, transformation_refs, delegated_contributors, selection_actions, execution_refs, provenance)`

The map distinguishes authorship, transformation, execution, selection, aggregation and packaging. Unknown contributors remain explicit.

### 4.3 Verifier Evaluation Anchor (VEA)

`VEA = (evaluator_ref, authority_ref, method_ref, method_revision, oracle_ref, criteria_revision, input_snapshot, environment_ref, evaluation_scope, result_ref, provenance)`

A VEA is an owner-native verifier reference, not a new verification service.

### 4.4 Producer-Verifier Independence Profile (PVIP)

`PVIP = (role, method, implementation, oracle, data, environment, toolchain, provenance_custody, authority, incentives, timing, information_flow, common_causes, evidence_refs)`

Independence is multidimensional. No universal scalar independence score is defined. A critical dimension may be mandatory for a given assurance level; if it is unknown or shared, the conclusion is restricted.

### 4.5 Outcome Oracle Contract (OOC)

`OOC = (normative_source, owner, authority, revision, success_predicate, acceptance_boundary, ambiguity, derivation_lineage, change_history)`

The oracle may be a formal specification, approved requirement, mathematical definition, physical law, validated reference, contract, user need or competent human judgment. Its authority and limits are explicit.

### 4.6 Outcome Assurance Handoff (OAH)

`OAH = (oas_ref, pcm_ref, vea_refs, ooc_ref, independence_profile, coverage, challenge_refs, evidence_lineage, revision_binding, conclusion, restrictions, uncertainty, reviewer_disposition, expiry, provenance)`

### 4.7 Conclusion vocabulary

- **INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE:** required independent dimensions are supported and the exact claim is corroborated within declared scope.
- **CORROBORATED_WITH_RESTRICTIONS:** some independent support exists but one or more scope, coverage or method limitations remain.
- **PRODUCER_ONLY:** evidence originates from the producer or a materially shared producer lineage.
- **SELF_ATTESTED:** the producer asserts success without an independent evaluation adequate for the claim.
- **INDEPENDENCE_INSUFFICIENT:** required independence dimensions are missing or share a material common cause.
- **ORACLE_UNRESOLVED:** no adequate normative source or expected-result method is established.
- **COVERAGE_INCOMPLETE:** mandatory input/state/context regions remain untested or unevaluated.
- **CONFLICTED:** material evaluator findings disagree.
- **UNVERIFIED:** no adequate evaluation exists.
- **STALE:** result, criteria, verifier, oracle or artifact revision no longer matches the claimed subject.
- **REVIEW_REQUIRED:** competent human, external assessor or canonical owner disposition is required.

These states are not a universal pass/fail judgment. The exact conclusion must be scoped to the intended claim and use.

## 5. Independence model for a unified mind

AL-626 does not require independent minds as the default. It requires the architecture to state which independence properties a claim needs and whether the available evidence actually supplies them.

- **Role separation:** producer and reviewer duties are distinguishable; one identity may perform both but cannot call the second role independent without additional evidence.
- **Method separation:** verification uses a genuinely different derivation or checking method where practicable.
- **Implementation separation:** verifier does not merely re-execute the same code path under a new label.
- **Oracle separation:** acceptance criteria are anchored in an authoritative source not invented after seeing the output.
- **Data separation:** evaluation data and labels are not leaked from producer training, tuning or generation.
- **Environment separation:** shared host, permissions, libraries, caches and infrastructure are documented.
- **Lineage separation:** evaluator input and result provenance are traceable; producer cannot silently rewrite the verifier record.
- **Authority separation:** a verifier has standing and power to reject or escalate.
- **Incentive separation:** incentives and conflicts are declared and mitigated.
- **Information-flow separation:** blinding or controlled exposure is used when useful and feasible.
- **External independence:** a competent independent human, laboratory or organization is required when the relevant owner policy or integrity level demands it.

A second LLM call with the same model, prompt family, retrieved context and acceptance oracle is not automatically independent. Conversely, an independent formal checker, alternate derivation, calibrated instrument, blind expert review or external witness can add distinct evidence even when the same unified mind coordinates the overall process.

## 6. Assessment lifecycle

1. Identify exact outcome and claim.
2. Reconstruct producer lineage and all contributors.
3. Resolve the verifier and its authority.
4. Establish normative oracle and frozen acceptance criteria.
5. Map independence dimensions and shared causes.
6. Assess data, method, implementation and environment separation.
7. Assess evaluator exposure, blinding and conflicts.
8. Bind exact versions, inputs, toolchain and evidence custody.
9. Assess oracle fitness, coverage and counterexample search.
10. Reconcile formal, test, human and external evidence.
11. Separate artifact conformance from actual task or physical outcome.
12. Bound the conclusion and residual uncertainty.
13. Route challenges and mandatory independent review.
14. Publish a read-only handoff to canonical owners.

The lifecycle is one cognitive assessment function in IThink, not a second autonomous verifier or independent agent platform.

## 7. Oracle and evidence semantics

The oracle problem is fundamental: a test cannot establish correctness unless its expected-result mechanism is itself adequately justified. An oracle may be derived from requirements, formal specifications, mathematical properties, physical measurements, independently produced reference implementations, metamorphic relations or expert judgment. Each method has limits.

- If the specification is ambiguous, a passing test does not resolve the ambiguity.
- If the producer writes both the implementation and the expected answer, the result is producer-derived evidence unless an independent basis is shown.
- If two implementations share the same requirement interpretation or training corpus, their agreement may be correlated.
- Metamorphic consistency establishes only the tested relations, not all intended behavior.
- Formal proof is relative to axioms, definitions, theorem statement and trusted checker.
- A human oracle must be competent, informed and authorized; subjective judgment is not automatically ground truth.
- A benchmark result is bounded by sample, population, task distribution, contamination and evaluation protocol.
- An external witness can establish a bounded event or checkpoint claim without establishing semantic correctness of the artifact.

## 8. Coverage, challenge and adversarial robustness

Every evaluation names its input domain, partitions, boundary conditions, temporal scope, exclusions, stopping rule and known blind spots. Coverage is not reduced to a percentage if mandatory cases are absent. Counterexample search and adversarial challenge are recorded as attempts, not proofs of universal absence.

Where relevant, tests include:
- boundary and equivalence-class partitions;
- negative controls and mutation sensitivity;
- metamorphic relations and invariants;
- independently implemented reference calculations;
- differential testing across genuinely distinct implementations;
- adversarial inputs and malformed/ambiguous specifications;
- distribution shift and data contamination;
- partial completion, timeouts, nondeterminism and resource exhaustion;
- evaluator failure and corrupted test harness;
- common-cause defects in oracle, toolchain and data.

## 9. Consumer contracts

- **AL-575:** retains canonical execution and outcome verification; AL-626 only assesses the producer/verifier evidence boundary for claims derived from execution.
- **AL-602:** retains receipt issuance/admission; AL-626 consumes receipts and checks whether their producer/verifier lineage is adequate for the intended claim.
- **AL-599:** retains proof integrity and formal evidence admission; AL-626 records theorem, axioms and checker trust boundaries.
- **AL-620:** retains external witness reconciliation; AL-626 does not reinterpret witness inclusion as semantic correctness.
- **AL-619:** retains answerability and account-giving; AL-626 supplies challenge/evaluation lineage.
- **AL-087/086/075:** retain assurance argument, audit and authority.
- **AL-130/145:** retain provenance, trace and diagnostics.
- **AL-084/085:** retain standing and contestability.
- **AL-623/624/625:** retain monitor assurance, requirement closure and assumption validity.

No consumer may infer a stronger conclusion than the OAH explicitly permits.

## 10. Security, safety, privacy and human oversight

AL-626 is read-only. It does not execute code, run experiments, contact external parties, alter artifacts, operate machinery or authorize actions. Synthetic test fixtures and isolated evidence manifests are sufficient for structural validation. Access to source code, model prompts, training data, human review records and proprietary artifacts remains subject to existing owner authority and privacy controls. Sensitive personal information is not required for a producer/verifier assessment unless an authorized and lawful domain process specifically requires it.

## 11. Explicit non-goals

AL-626 does not create a second mind, multi-agent verifier team, evaluator service, test runner, proof checker, benchmark registry, oracle database, evidence store, event ledger, provenance graph, identity system, permission service, audit service, task registry or action controller. It does not replace AL-575, AL-602, AL-599, AL-620, AL-619, AL-087, AL-086, AL-075, AL-130 or AL-145. It does not certify truth, safety, legal compliance, task success or physical recovery.

## 12. Twenty-seven detailed procedures

### AL626.01 — Establish the exact outcome subject and intended claim

**Purpose:** Identify the artifact, action result, model output, proof, analysis, plan, test result or external effect whose correctness is being asserted.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Resolve the canonical owner record, stable identity, exact revision, intended use, success predicate, acceptance boundary, system subject and lifecycle epoch. Preserve whether the subject is a cognitive artifact, software artifact, external effect or physical outcome. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Outcome Assurance Subject (OAS). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Missing subject identity or undefined success predicate yields SUBJECT_UNRESOLVED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Every assessment names one exact outcome, one intended claim and one revision; no ambiguous 'latest result'. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.02 — Identify the outcome producer and every contributing role

**Purpose:** Establish who or what generated, transformed, selected, executed or assembled the result.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Resolve producer identity, role, capability, tool/model/version, prompt or instruction context where admissible, source inputs, delegated contributors, subcontractors and transformations from owner-native records. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Producer Contribution Map (PCM). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Unknown contributor, hidden transformation or unresolved delegation yields PRODUCER_LINEAGE_INCOMPLETE. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Producer attribution distinguishes direct generation, editing, execution, selection and packaging. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.03 — Identify the verifier and the scope of its evaluation

**Purpose:** Establish which method, person, process, tool or owner record evaluates the outcome.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Resolve evaluator identity and authority, evaluation method/version, specification, input set, access to producer artifacts, execution context, declared scope and review independence. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Verifier Evaluation Anchor (VEA). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** No identifiable verifier or evaluation method yields VERIFIER_UNRESOLVED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** An output's producer cannot be silently relabeled as an independent verifier. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.04 — Construct a multidimensional independence profile

**Purpose:** Assess independence as a set of concrete separations rather than a binary label or number of agents.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Evaluate role, method, implementation, oracle/specification, data, execution environment, toolchain, provenance custody, authority, incentives, timing and information-flow dimensions. Record dependencies and common causes. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Producer-Verifier Independence Profile (PVIP). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Unknown or shared critical dimension yields INDEPENDENCE_INSUFFICIENT for claims requiring that dimension. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** No scalar independence score; every dimension and its evidence remain inspectable. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.05 — Resolve the normative oracle for correctness

**Purpose:** Determine what authoritative source distinguishes correct, incorrect, incomplete and indeterminate outcomes.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Bind the expected behavior to owner-approved requirements, contracts, specifications, physical laws, mathematical definitions, acceptance criteria, user intent or competent human judgment. Identify authority, version and ambiguity. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Outcome Oracle Contract (OOC). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Missing, circular, ambiguous or producer-authored-only oracle yields ORACLE_UNRESOLVED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** The oracle is independent of the result's mere assertion and has an explicit source of authority. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.06 — Separate producer-authored expectations from independent acceptance criteria

**Purpose:** Prevent the producer from defining success after observing its own result.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Compare criteria frozen before generation with post hoc criteria; record changes, rationale, approval and possible outcome-dependent adaptation. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Criteria Independence Record (CIR). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Unapproved post hoc success criteria yield CRITERIA_CONTAMINATED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** A criterion changed after seeing the result cannot be presented as preregistered or independent. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.07 — Assess evaluator information exposure and blinding

**Purpose:** Determine whether the evaluator's knowledge of producer identity, desired result or prior conclusion can bias judgment.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Record blinded, partially blinded and unblinded conditions; identify leakage through filenames, metadata, comments, ordering, prompts, intermediate outputs and human communication. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Evaluator Exposure Assessment (EEA). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Material unrecorded exposure yields BLINDING_STATUS_UNKNOWN. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Blinding is a documented condition, not a claim inferred from role labels. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.08 — Assess execution-environment separation

**Purpose:** Determine whether verification is exposed to the same faults or manipulations as production.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Compare runtime, host, account, process, permissions, dependencies, libraries, network, configuration, caches, toolchain and resource constraints; identify shared infrastructure and failure domains. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Execution Separation Assessment (ESA). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Shared or untrusted execution substrate remains a common-cause limitation. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** An evaluator on the same host is not automatically independent merely because it uses another process. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.09 — Assess data separation and leakage

**Purpose:** Determine whether evaluator data or reference answers are contaminated by producer training, tuning, prompt context or development exposure.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Trace dataset origin, partitioning, duplicates, near-duplicates, temporal leakage, label provenance, contamination checks, synthetic data generation and holdout custody. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Data Independence Assessment (DIA). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Unknown leakage or reused evaluation data yields DATA_INDEPENDENCE_UNKNOWN. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Train, tune, validation and locked evaluation sets remain distinguishable with provenance. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.10 — Assess reproducibility and exact rerun identity

**Purpose:** Determine whether another authorized evaluator can reproduce the claimed result under the same declared conditions.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Bind inputs, environment, dependencies, seeds, versions, tool parameters, execution logs, nondeterminism, hardware and output hashes where relevant. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Reproduction Contract (RC). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Missing critical inputs or uncontrolled nondeterminism yields REPRODUCIBILITY_LIMITED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** A reproducibility claim is scoped to the exact captured environment and method. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.11 — Select differential, metamorphic and cross-implementation checks

**Purpose:** Use structurally different checks where a direct oracle is incomplete or vulnerable to shared defects.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Identify independently derived implementations, invariant relations, metamorphic transformations, reference calculations, alternative solvers and cross-checks; document their assumptions and shared dependencies. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Diverse Check Portfolio (DCP). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Checks sharing the same specification defect or implementation lineage do not count as independent corroboration. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Agreement is evidence only to the extent that methods and failure modes are sufficiently distinct. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.12 — Evaluate formal proof and checker trust boundaries

**Purpose:** Determine exactly what a proof or formal verification result establishes and what remains trusted.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Consume AL-599 admission, proof artifact, theorem statement, checker identity/version, axioms, assumptions, trusted computing base, proof replay receipt and claim binding. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Formal Verification Boundary Assessment (FVBA). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Untrusted checker, missing axioms or mismatched theorem binding yields FORMAL_EVIDENCE_LIMITED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Proof validity is not proof of premises, implementation correspondence or physical truth. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.13 — Evaluate the correctness of the test oracle itself

**Purpose:** Assess whether the expected-result mechanism can produce false positives, false negatives or blind spots.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Inspect oracle origin, independent derivation, mutation sensitivity, known counterexamples, ambiguity, test placement, error propagation and human review. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Oracle Fitness Assessment (OFA). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Weak oracle sensitivity or unresolved specification ambiguity yields ORACLE_WEAK/UNKNOWN. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** A passing test under a defective oracle cannot establish correctness. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.14 — Assess coverage and untested regions

**Purpose:** Identify which dimensions, inputs, states, boundaries, contexts and failure modes were actually evaluated.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Bind coverage to declared scope, partitions, boundary values, temporal windows, rare events, adversarial cases, exclusions and stopping criteria. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Evaluation Coverage Profile (ECP). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Uncovered mandatory region yields COVERAGE_INCOMPLETE. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** A coverage percentage cannot hide a missing mandatory case or justify extrapolation without evidence. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.15 — Challenge the result with adversarial and counterexample search

**Purpose:** Test whether the outcome survives plausible attempts to falsify the producer's claim.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Resolve threat model, counterexample classes, edge cases, negative controls, mutation tests, adversarial inputs and independent challenge records; retain failed attempts and limitations. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Counterexample Challenge Record (CCR). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** No challenge evidence yields NOT_CHALLENGED, not PASS. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Failure to find a counterexample is not proof that none exists. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.16 — Reconcile conflicting verifier findings

**Purpose:** Preserve disagreements among evaluators, tools, reviewers and reference implementations.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Compare methods, oracle versions, scope, data, environment, competence, timing and shared dependencies; retain each result and adjudication authority. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Verifier Conflict Set (VCS). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Unresolved material disagreement yields CONFLICTED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** A disagreement remains visible even after a decision; resolution adds a disposition rather than erasing evidence. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.17 — Classify producer-generated self-evidence

**Purpose:** Distinguish a producer's explanation, internal check, assertion, self-test and independent corroboration.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Label evidence by producer involvement, derivation, verification path and authority; trace whether the same model, prompt, code, dataset or execution produced both result and confirmation. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Self-Evidence Classification (SEC). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Evidence with shared producer lineage is PRODUCER_ONLY or SELF_ATTESTED unless another independent basis exists. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Self-attestation may support transparency but cannot alone satisfy a required independent verification obligation. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.18 — Assess evaluator conflicts of interest and incentives

**Purpose:** Determine whether evaluator incentives or dependencies could distort an adverse finding.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Record design/supply responsibility, performance targets, compensation, ownership, deadlines, approval pressure, reporting freedom, organizational dependence and conflict mitigation. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Evaluator Conflict Assessment (ECA). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Unmitigated material conflict yields IMPARTIALITY_UNRESOLVED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** A conflict declaration is not a substitute for competence, access and freedom to report. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.19 — Assess human reviewer competence, access and authority

**Purpose:** Ensure human review is performed by a competent person with sufficient information and standing.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Resolve domain competence, training, current authorization, access to raw evidence, time/resources, independence, review scope and ability to reject or escalate. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Human Review Qualification (HRQ). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Missing competence, access or authority yields HUMAN_REVIEW_INSUFFICIENT. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** A human signature alone is not evidence of meaningful review. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.20 — Determine when external independent assessment is required

**Purpose:** Identify assurance levels for which internal checks are insufficient and a separate competent assessor is required.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Consume integrity/risk classification and authority policy from AL-075/AL-086 and domain-specific owner rules; record rationale for internal, cross-functional or external review. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Independent Assessment Requirement (IAR). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Unresolved mandatory independence requirement yields EXTERNAL_REVIEW_REQUIRED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Required independence level is owner/standard-defined, not chosen by the producer. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.21 — Preserve evidence custody and immutable evaluation lineage

**Purpose:** Ensure that the artifact evaluated is exactly the artifact later claimed to have passed.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Bind content identity, hashes where appropriate, storage location, custody transfers, access logs, transformation chain, evaluator inputs and result artifact using AL-130/145/620 owner records. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Evaluation Evidence Lineage (EEL). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Custody gap or artifact substitution yields EVIDENCE_IDENTITY_UNRESOLVED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** A verifier result cannot be transferred to a changed artifact without an explicit equivalence assessment. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.22 — Pin versions and prevent evaluation-result drift

**Purpose:** Keep evaluation findings attached to the exact producer, oracle, evaluator, tools and environment revisions.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Record all version identities, dependency manifests, configuration epochs, source commits, model/checkpoint revisions, criteria and evidence snapshots. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Evaluation Revision Binding (ERB). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Any material revision mismatch yields STALE or REVALIDATION_REQUIRED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** No 'same product' assumption replaces exact version binding. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.23 — Separate artifact correctness from task and real-world outcome

**Purpose:** Prevent correctness of a generated artifact from being mistaken for success of the task or a real-world effect.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Distinguish syntactic validity, specification conformance, user-goal satisfaction, execution success, physical effect, safety, and downstream usefulness; consume AL-575/223/624 records where relevant. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Outcome Layer Separation (OLS). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Unobserved downstream effect remains UNKNOWN even when the artifact passes tests. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Each claim is limited to the outcome layer actually assessed. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.24 — Classify failures, partial success and uncertainty

**Purpose:** Represent what failed and what remains unverified without forcing a binary verdict.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Separate producer defect, oracle defect, evaluator defect, environment failure, test harness failure, data issue, nondeterminism, partial completion and external dependency failure. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Evaluation Failure Taxonomy (EFT). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Ambiguous failure cause remains UNRESOLVED with all plausible explanations. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Partial success never becomes complete success through aggregation. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.25 — Bound confidence and conclusion strength

**Purpose:** Ensure that the final conclusion is no stronger than its evidence and independence supports.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Combine owner-approved criteria, evidence quality, oracle fitness, coverage, independence dimensions, uncertainty and unresolved conflicts without an arbitrary scalar trust score. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Bounded Outcome Assurance Conclusion (BOAC). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Weak oracle, critical shared cause, insufficient coverage or unresolved conflict caps the conclusion. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Conclusion scope, confidence rationale, exclusions and residual uncertainty are explicit. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.26 — Enable challenge, correction and appeal

**Purpose:** Provide a governed route for contesting producer or evaluator findings without erasing the original record.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Bind challenge standing, evidence submission, response deadline if owner-defined, reviewer authority, correction history, appeal path and disposition through AL-084/085/086. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Outcome Assurance Challenge Route (OACR). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** No competent reviewer or unacknowledged challenge yields REVIEW_REQUIRED. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** A correction preserves the original claim, evidence and dissenting findings. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL626.27 — Publish the outcome assurance handoff to canonical owners

**Purpose:** Deliver a structured conclusion that downstream reasoning can interpret without mistaking self-attestation for independent assurance.

**Inputs:** Canonical outcome/artifact/task records; AL-575 execution and outcome records; AL-602 verification receipts; AL-599 formal artifact and proof-checker admission; AL-620 external witness receipts; AL-619 answerability/challenge records; AL-087 assurance-case claim and evidence links; AL-086 audit requirements/findings; AL-075 authority/delegation; AL-130 provenance and trace; AL-145 diagnostics; AL-084/085 standing and contestability; AL-623/624/625 related monitor, requirement and assumption findings; exact producer, verifier, oracle, criteria, data, environment and version references.

**Operations:** Publish subject, producer lineage, verifier identity, oracle, independence profile, coverage, evidence lineage, findings, uncertainty, limitations, challenge state, exact revision and allowed claim strength. Preserve exact artifact identity, claim scope, source lineage, evaluator method, oracle authority, independence dimensions, shared causes, coverage, uncertainty and custody. Distinguish evidence generated by the producer from evidence independently derived or evaluated. Never infer independence from agent count, process boundaries, interface labels or mere agreement.

**Output:** Outcome Assurance Handoff (OAH). The output is a read-only OAH assessment projection with exact subject, producer lineage, verifier identity, oracle, criteria, independence profile, evidence references, coverage, conflicts, conclusion strength, restrictions and expiry. It cannot alter the canonical result, run a test or authorize an action.

**Failure and recovery:** Incomplete or stale handoff is UNVERIFIED/REVIEW_REQUIRED and cannot be promoted. Preserve the original producer result, all verifier findings and unresolved dissent. Route missing authority, oracle ambiguity, material conflict or independence insufficiency to the canonical owner or competent reviewer. Reassess only against a new exact artifact revision, evidence snapshot or authorized disposition.

**Verification obligation:** Every consumer receives the same scoped conclusion and its explicit restrictions. Test positive and adversarial cases including self-authored oracle, same-model self-check, common data, shared environment, hidden contributors, evaluator conflict, stale versions, incomplete coverage, false-positive oracle, false-negative oracle, proof premise mismatch, human review without access, and disagreement among independent methods. Scenarios remain NOT_STARTED until executed and independently recorded.

## 13. Maturity and acceptance

L1 documentary architecture only. Structural acceptance requires 27 detailed procedures with all six mandatory sections, 260 unique invariants, 26 read-only projections, 104 validation scenarios, ten research sources and README/source-index registration. No evaluator implementation, test runner, proof checker, benchmark, SQL migration, live external action, production integration, formal proof, statistical validation, certification, benchmark run, CI or GitHub Actions run is included. All 104 scenarios remain NOT_STARTED.

## 14. Research interpretation and limitations

NIST AI RMF 1.0 recommends independent review as a means to improve testing effectiveness and mitigate internal bias and conflicts of interest. IEEE 1012-2024 defines lifecycle V&V across systems, software, hardware and interfaces; NASA IV&V materials describe independent assessment of critical software and processes. ISO/IEC 17025 emphasizes competence, impartiality and consistent operation for testing and calibration laboratories. These are process foundations, not automatic certification of an IThink result.

The software testing oracle literature shows that a test result depends on the quality of the expected-result mechanism. A producer may generate both an artifact and its expected answer, yielding circular confirmation. Differential and metamorphic methods can add evidence but remain bounded by shared assumptions and the relations they test.

The 2026 Outcome Assurance paper supplies a directly relevant agentic-systems warning: an executing agent may contribute evidence but should not unilaterally establish its own success conditions. AL-626 adapts this as a producer/verifier separation contract without creating another autonomous mind.

Independence is not a binary property or scalar score. It is relative to the claim, required assurance level, methods, data, oracle, execution substrate, provenance, authority, incentives and common causes. The competent canonical owner decides which dimensions are mandatory. No source cited here proves that any specific IThink result is correct or independently verified.
