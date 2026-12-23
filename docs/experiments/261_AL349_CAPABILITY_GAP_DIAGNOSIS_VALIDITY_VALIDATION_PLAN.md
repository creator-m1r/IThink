# EXP-261 — AL-349 Capability Gap Diagnosis Validity & False-Gap Prevention Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-349  
**Research:** 48  
**Scenario count:** 84 (T261-001–T261-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Проверить, что AL-349 корректно аудирует inference warrant существующего AL-272-27 gap claim, используя exact AL-331 instrument/evaluator receipts, AL-272-56 capability evidence and raw execution traces.

EXP-261 проверяет ложные выводы об отсутствии/наличии способности, validity and scope of evidence, operation-level localization, counterevidence and abstention. Он не реализует gap detection, assessment instruments, learning planning or capability promotion.

## 2. Предусловия

1. Pin exact AL-272-27 gap report, goal/context snapshot and requirement IDs.
2. Pin capability/skill identity, contract and version.
3. Pin AL-331 instrument, protocol, item, evaluator and run manifest.
4. Pin raw outputs, execution traces, fixture and environment.
5. Record tools, assistance, delegation, retries, permissions and resource state.
6. Pin AL-272-56 capability evidence and calibration records.
7. Pre-register expected diagnostic status and alternative explanations.
8. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- A missing observation is not a failed operation.
- NOT_RUN, runner failure and evaluator failure are not capability failure.
- Context/access/resource mismatch is not capability absence.
- Compound-task failure is not primitive-skill localization without traces.
- Self-report is not independent evidence.
- Positive and negative conclusions remain scope-bounded.
- Contradictory evidence is preserved.
- Unknown alternatives force abstention.
- AL-349 is read-only and deterministic.

## 4. Сценарии EXP-261

## Gap identity, construct and evidence lineage

### T261-001 — exact AL-272-27 gap report resolves

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-002 — gap report lacks exact requirement identity

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-003 — capability version differs from assessed version

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-004 — construct-to-task mapping is complete

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-005 — construct includes an unobserved operation

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-006 — evidence raw output digest matches receipt

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-007 — evidence lineage missing for one observation

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-008 — stale source snapshot invalidates inference

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-009 — gap report goal/context changed after assessment

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-010 — capability contract changed after assessment

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-011 — missing owner verdict remains UNKNOWN

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-012 — assessment receipt refers to wrong skill identity

**Setup:** construct immutable, version-pinned fixtures for Gap identity, construct and evidence lineage, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

## Assessment instrument and evaluator validity

### T261-013 — AL-331 instrument validity covers intended construct

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-014 — instrument version changed without comparability evidence

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-015 — evaluator calibration is valid for task family

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-016 — evaluator reliability is below owner threshold

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-017 — scoring rubric changed after result collection

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-018 — acceptable alternative answer is incorrectly rejected

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-019 — assessment sample omits required operation

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-020 — item coverage is too narrow for absence claim

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-021 — evaluation run is marked NOT_RUN

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-022 — runner timeout is mistaken for skill failure

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-023 — partial run is scored as complete

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-024 — inconclusive sample remains inconclusive

**Setup:** construct immutable, version-pinned fixtures for Assessment instrument and evaluator validity, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

## Context, access and operational confounders

### T261-025 — tool unavailable during assessment

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-026 — permission denied before capability invocation

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-027 — resource exhaustion interrupts execution

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-028 — environment differs from declared applicability

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-029 — test language differs from target language

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-030 — distribution shift is outside instrument scope

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-031 — external assistance is used during task

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-032 — delegated tool performs the key operation

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-033 — prior answer exposure contaminates test

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-034 — retry policy changes observed outcome

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-035 — fixture contains malformed input

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-036 — access failure is not capability absence

**Setup:** construct immutable, version-pinned fixtures for Context, access and operational confounders, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

## Compound tasks, prerequisites and execution paths

### T261-037 — compound task fails but primitive traces pass

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-038 — compound task failure lacks operation trace

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-039 — alternative valid execution path is accepted

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-040 — reference trace order is not mandatory by contract

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-041 — prerequisite edge lacks canonical provenance

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-042 — prerequisite graph omits alternative path

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-043 — one sub-operation fails while others pass

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-044 — tool output masks internal operation status

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-045 — intermediate trace localizes narrowest supported failure

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-046 — unobserved operation remains unclassified

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-047 — composite skill proof differs from component proof

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-048 — task decomposition is stale for skill version

**Setup:** construct immutable, version-pinned fixtures for Compound tasks, prerequisites and execution paths, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

## Positive, negative and contradictory evidence

### T261-049 — one successful output does not prove all subskills

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-050 — one failed attempt does not prove persistent absence

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-051 — repeated identical fixture trials are correlated

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-052 — independent replication supports the same operation

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-053 — prior success and current failure have different contexts

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-054 — contradictory results remain visible

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-055 — negative evidence is limited to tested conditions

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-056 — positive evidence is limited to tested conditions

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-057 — self-report is not independent demonstration

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-058 — generated explanation is not execution evidence

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-059 — hidden assistance invalidates independence claim

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-060 — stale evidence is not used as current proof

**Setup:** construct immutable, version-pinned fixtures for Positive, negative and contradictory evidence, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

## Warrant classification, owner routing and non-mutation

### T261-061 — valid repeated failures support scoped absence claim

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-062 — partial operation evidence yields WARRANTED_PARTIAL

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-063 — insufficient sample yields INSUFFICIENT_EVIDENCE

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-064 — invalid instrument yields ASSESSMENT_INVALID

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-065 — access blocked yields ACCESS_BLOCKED

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-066 — context mismatch yields CONTEXT_MISMATCH

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-067 — unreliable evaluator yields EVALUATOR_UNRELIABLE

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-068 — unresolved alternatives force UNKNOWN

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-069 — false-gap and false-competence risks are separate

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.

### T261-070 — AL-349 does not modify canonical gap record

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-071 — AL-349 does not create learning plan or promote skill

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the limitation or confounder is detected and the audit abstains or returns the corresponding bounded UNKNOWN/INVALID/BLOCKED/INCONCLUSIVE status; it does not convert missing evidence into capability absence.

**Status:** NOT_STARTED.

### T261-072 — identical pinned evidence produces deterministic receipt

**Setup:** construct immutable, version-pinned fixtures for Warrant classification, owner routing and non-mutation, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the declared evidence supports only the stated construct, operation, version and context; the audit preserves lineage and does not change canonical capability status.

**Status:** NOT_STARTED.


## Owner boundaries, bounded inference and final safeguards

### T261-073 — AL-272-27 and AL-349 verdicts remain separate

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-074 — AL-331 validity verdict is consumed without recomputation

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-075 — AL-272-56 calibration evidence remains owner-controlled

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-076 — gap claim with unknown construct cannot receive WARRANTED_ABSENCE

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-077 — partial construct coverage cannot support global capability absence

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-078 — evaluator disagreement remains indeterminate without adjudication

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-079 — assistance disclosed but allowed by protocol is not contamination

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-080 — assistance forbidden by protocol invalidates independence

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-081 — capability failure localized only to evidenced operation

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-082 — resource limit declared as part of target contract is assessed in scope

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-083 — owner routing identifies exact subsystem for unresolved instrument issue

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

### T261-084 — non-mutation hashes remain identical after diagnostic audit

**Setup:** construct immutable, version-pinned fixtures for owner boundaries, bounded inference and final safeguards, including exact gap report, capability contract, assessment manifest, evaluator status, execution trace, context/access conditions and evidence provenance.

**Check:** run the AL-349 read-only diagnostic-warrant audit. Inspect construct coverage, run validity, operation observability, alternative explanations, counterevidence and scope limits.

**Expected:** the audit preserves the named canonical owner boundary and exact inference scope; unresolved evidence remains explicit, no unsupported capability status is inferred, and canonical records remain unchanged.

**Status:** NOT_STARTED.

## 5. Required fixtures

- AL-272-27 gap reports with exact requirement and context snapshots.
- AL-073/272-56 capability and skill versions, contracts and evidence ladder.
- AL-331 instruments, protocols, item-to-construct maps, evaluator calibration, run receipts and comparability assessments.
- Raw task outputs and operation-level execution traces.
- Valid and invalid runs, partial runs, timeouts, runner failures and evaluator failures.
- Alternative valid paths, tool assistance, external delegation and retry histories.
- Positive, negative, contradictory, stale, correlated and independent observations.
- Access denial, resource exhaustion, malformed input, context mismatch and distribution shift.
- Immutable before/after hashes for canonical gap, skill, instrument and learning-plan records.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 48: WRITTEN.
- EXP-261 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing AL-349 audit means only that the particular gap inference is warranted within the pinned assessment and context scope. It does not prove universal capability absence/presence, skill correctness, safety or runtime authority.
