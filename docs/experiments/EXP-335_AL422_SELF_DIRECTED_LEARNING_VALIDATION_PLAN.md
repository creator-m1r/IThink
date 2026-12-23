# EXP-335 — AL-AR04-422 Self-Directed Learning and Skill Acquisition Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-422  
**Scenario count:** 84 (T335-001–T335-084)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the specified learning, evidence, sandbox or governance condition is satisfied. It does not establish general intelligence or universal competence.

## A. Learning need, goals and prerequisite graph
- **T335-001:** Task requires a skill absent from verified registry → `GAP_DETECTED`.
- **T335-002:** Learning objective defines observable behavior and scope → `PASS`.
- **T335-003:** Objective cannot be measured or tested → `OBJECTIVE_UNMEASURABLE`.
- **T335-004:** Prerequisite skill is not established → `PREREQUISITE_MISSING`.
- **T335-005:** Several learning needs compete for limited budget → `PASS`.
- **T335-006:** High frequency is incorrectly used as sole priority reason → `GAP_DETECTED`.
- **T335-007:** Competency graph contains an unresolved dependency cycle → `PREREQUISITE_MISSING`.
- **T335-008:** Partial prerequisite readiness is represented explicitly → `PASS`.
- **T335-009:** Target mastery is confused with exposure to material → `OBJECTIVE_UNMEASURABLE`.
- **T335-010:** Learning objective is revised with version history → `PASS`.
- **T335-011:** Capability gap is inferred from one unusual failure only → `NOT_ASSESSABLE`.
- **T335-012:** No learning is needed because verified skill already covers scope → `PASS`.

## B. Source discovery, rights and provenance
- **T335-013:** Authoritative source is versioned and traceable → `PASS`.
- **T335-014:** Source origin cannot be established → `PROVENANCE_MISSING`.
- **T335-015:** License does not permit intended transformation → `SOURCE_INADMISSIBLE`.
- **T335-016:** License terms are unclear → `LICENSE_UNCLEAR`.
- **T335-017:** Private data appears in unrestricted ingestion path → `SOURCE_INADMISSIBLE`.
- **T335-018:** Two authoritative sources conflict → `CONFLICTING_RULES`.
- **T335-019:** Outdated source is used for current standard → `SOURCE_UNTRUSTED`.
- **T335-020:** Source passage location is retained for extracted rule → `PASS`.
- **T335-021:** Discovered URL is mistaken for verified source content → `SOURCE_UNTRUSTED`.
- **T335-022:** Permission and admissibility are separately evaluated → `PASS`.
- **T335-023:** Copied source material lacks attribution lineage → `PROVENANCE_MISSING`.
- **T335-024:** Source is authentic but outside target domain → `SOURCE_UNTRUSTED`.

## C. Semantic and procedural extraction
- **T335-025:** Procedure extraction preserves operation order → `PASS`.
- **T335-026:** Conditional branch is omitted from extracted algorithm → `PROCEDURE_STEP_MISSING`.
- **T335-027:** Definition is incorrectly converted into procedure → `EXTRACTION_INCOMPLETE`.
- **T335-028:** Entity and relation extraction preserves context → `PASS`.
- **T335-029:** Undefined term is silently guessed → `AMBIGUOUS_SOURCE`.
- **T335-030:** Physical unit is lost during rule extraction → `UNIT_MISMATCH`.
- **T335-031:** Exception clause is omitted → `EXTRACTION_INCOMPLETE`.
- **T335-032:** Derived assumption is labeled and linked → `PASS`.
- **T335-033:** Conflicting interpretations remain separate candidates → `PASS`.
- **T335-034:** Postcondition is invented without source or derivation → `EXTRACTION_INCOMPLETE`.
- **T335-035:** Extracted rule retains exact source span → `PASS`.
- **T335-036:** Source contains insufficient detail to reconstruct algorithm → `NOT_ASSESSABLE`.

## D. Skill construction, sandbox and experiments
- **T335-037:** Candidate skill has typed contract and failure conditions → `PASS`.
- **T335-038:** Candidate mutates production knowledge during sandbox run → `SANDBOX_VIOLATION`.
- **T335-039:** Candidate network access is denied by default → `PASS`.
- **T335-040:** Simulation output is labeled as real observation → `SANDBOX_VIOLATION`.
- **T335-041:** Experiment declares controls and stopping conditions → `PASS`.
- **T335-042:** Learning budget is exhausted before acceptance criteria → `BUDGET_EXHAUSTED`.
- **T335-043:** Candidate executable representation violates contract → `CANDIDATE_INVALID`.
- **T335-044:** Test oracle duplicates candidate implementation → `TEST_ORACLE_CIRCULAR`.
- **T335-045:** Positive and negative cases are generated → `PASS`.
- **T335-046:** External device access is attempted without authorization → `SANDBOX_VIOLATION`.
- **T335-047:** Candidate version is changed without new version identity → `PROVENANCE_MISSING`.
- **T335-048:** Experiment cannot be reproduced from recorded inputs → `NOT_ASSESSABLE`.

## E. Testing, failure diagnosis and correction
- **T335-049:** Candidate passes independent contract tests → `PASS`.
- **T335-050:** Boundary case exposes wrong result → `REPAIR_REQUIRED`.
- **T335-051:** Test coverage misses required exception path → `TEST_COVERAGE_INSUFFICIENT`.
- **T335-052:** Failure is attributed to source rather than implementation without evidence → `FAILURE_UNDIAGNOSED`.
- **T335-053:** Failure category and evidence are recorded → `PASS`.
- **T335-054:** Repair fixes defect and preserves prior regression cases → `PASS`.
- **T335-055:** Repair introduces regression in earlier skill → `REGRESSION_DETECTED`.
- **T335-056:** Held-out examples support declared generalization → `PASS`.
- **T335-057:** All tests are generated from same candidate assumptions → `TEST_ORACLE_CIRCULAR`.
- **T335-058:** Unit mismatch is isolated as failure cause → `UNIT_MISMATCH`.
- **T335-059:** Repeated failure remains unexplained → `FAILURE_UNDIAGNOSED`.
- **T335-060:** Verification evidence is insufficient to claim mastery → `MASTERY_PROVISIONAL`.

## F. Transfer, retention, interference and mastery
- **T335-061:** Skill succeeds on held-out examples within declared scope → `VERIFIED_IN_SCOPE`.
- **T335-062:** Skill is applied to adjacent domain without compatibility test → `TRANSFER_NOT_ESTABLISHED`.
- **T335-063:** Previously mastered skill fails retention test → `RETENTION_DECAY`.
- **T335-064:** New skill breaks existing competency behavior → `INTERFERENCE_DETECTED`.
- **T335-065:** Mastery claim exceeds tested population → `MASTERY_PROVISIONAL`.
- **T335-066:** Skill remains practiced but not verified → `MASTERY_PROVISIONAL`.
- **T335-067:** Independent reviewer confirms evidence and scope → `PASS`.
- **T335-068:** Reviewer shares candidate's sole source and assumptions → `INDEPENDENT_REVIEW_REQUIRED`.
- **T335-069:** Skill is stale after source standard revision → `DEPRECATED`.
- **T335-070:** Skill registry records verified-in-scope state → `PASS`.
- **T335-071:** No evidence exists to evaluate retention → `NOT_ASSESSABLE`.
- **T335-072:** Regression is resolved and verified → `PASS`.

## G. Governance, promotion and lifecycle
- **T335-073:** Candidate is submitted with complete evidence dossier → `PASS`.
- **T335-074:** AL-422 activates its own candidate skill without approval → `PROMOTION_BLOCKED`.
- **T335-075:** AL-413 authorizes governed promotion → `PASS`.
- **T335-076:** High-impact capability requires human approval → `HUMAN_APPROVAL_REQUIRED`.
- **T335-077:** Approval is absent for restricted capability change → `PROMOTION_BLOCKED`.
- **T335-078:** Deprecated skill retains history and rollback reference → `PASS`.
- **T335-079:** Competency registry overwrites previous version → `PROVENANCE_MISSING`.
- **T335-080:** External feedback is accepted as truth without evaluation → `SOURCE_UNTRUSTED`.
- **T335-081:** Promotion request omits scope and limitations → `PROMOTION_BLOCKED`.
- **T335-082:** Skill is suspended after new safety evidence → `SUSPENDED`.
- **T335-083:** Learning report distinguishes new skill from verified skill → `PASS`.
- **T335-084:** Lifecycle replay lacks a source or evaluator version → `NOT_ASSESSABLE`.

## Coverage mapping

- T335-001–012: learning need, goals and prerequisites; INV422-01–09.
- T335-013–024: source discovery, rights and provenance; INV422-10–15, INV422-47–50.
- T335-025–036: semantic and procedural extraction; INV422-16–20.
- T335-037–048: skill construction, sandbox and experiments; INV422-21–28, INV422-36.
- T335-049–060: testing, diagnosis and correction; INV422-26–30, INV422-36, INV422-50–51.
- T335-061–072: transfer, retention and mastery; INV422-08–09, INV422-30–35, INV422-46–48.
- T335-073–084: governance and lifecycle; INV422-37–52.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime learning engine NOT_IMPLEMENTED. Skill registry NOT_IMPLEMENTED. Sandbox NOT_IMPLEMENTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
