# EXP-259 — AL-347 Evidence-to-Skill Contract Traceability & Assurance Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-347  
**Research:** 46  
**Scenario count:** 84 (T259-001–T259-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Проверить, что доказательное основание сохраняется при переходе от scientific/engineering evidence and canonical claims к requirements, skill contract clauses, implementation and verification/validation artifacts.

EXP-259 не оценивает научную истинность claim, не утверждает skill, не выполняет code review, test run, formal proof, safety approval or runtime admission.

## 2. Предусловия

1. Получить canonical owner schemas/refs от AL-042, AL-050, AL-071, AL-073, AL-121, AL-330, AL-334 and AL-335.
2. Зафиксировать immutable source snapshots and exact target skill version.
3. Подготовить typed clauses: assumptions, preconditions, invariants, guarantees, postconditions, limitations, prohibitions and verification obligations.
4. Подготовить trace graph evidence→claim→requirement→clause→implementation→verification.
5. Подготовить independent test oracle refs and V&V distinction.
6. Задать expected findings before audit execution.
7. Проверить owner routing and prohibit canonical mutations.
8. No GitHub Actions/CI during intermediate stages.

## 3. Общие критерии

- Bidirectional traceability is inspectable.
- Canonical IDs, revisions and provenance are preserved.
- Semantic strengthening and scope widening are detected.
- Assumptions remain assumptions.
- Guarantees are not stronger than their evidence/inference.
- Applicability and uncertainty remain explicit.
- Implementation and tests map to authorized requirements.
- Verification and validation are not conflated.
- Composition, runtime eligibility, claim lifecycle and provenance remain with canonical owners.
- AL-347 is read-only and deterministic.

## 4. Сценарии EXP-259

## Identity, ownership and immutable provenance

### T259-001 — canonical claim and evidence refs resolve

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-002 — claim text matches but canonical IDs differ

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-003 — evidence source provenance missing

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-004 — source custody/hash mismatch

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-005 — claim revision changed after snapshot

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-006 — claim suspended or retracted

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-007 — evidence expired at audit cutoff

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-008 — source competence unknown

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-009 — same evidence appears through derivative publications

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-010 — evidence relation is contextual not supporting

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-011 — owner registry returns conflicting writer

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-012 — narrative-only evidence package

**Setup:** build a version-pinned synthetic fixture for Identity, ownership and immutable provenance, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

## Claim-to-requirement derivation and semantic fidelity

### T259-013 — requirement traces to exact claim revision

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-014 — requirement has no supporting claim

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-015 — claim omitted without disposition

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-016 — quantifier all silently changed to most

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-017 — probabilistic claim strengthened to certainty

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-018 — operating condition omitted

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-019 — unit conversion loses dimensional meaning

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-020 — temporal validity widened

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-021 — population scope widened

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-022 — exclusion/counterexample dropped

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-023 — requirement contains extra unsupported behavior

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-024 — inference bridge rationale missing

**Setup:** build a version-pinned synthetic fixture for Claim-to-requirement derivation and semantic fidelity, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

## Contract clause typing and evidence strength

### T259-025 — assumption explicitly typed

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-026 — assumption silently treated as guarantee

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-027 — precondition has canonical requirement

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-028 — guarantee lacks evidence chain

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-029 — invariant lacks measurable definition

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-030 — postcondition has observable oracle

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-031 — postcondition is not observable but marked verified

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-032 — limitation omitted from skill contract

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-033 — prohibition has no policy owner ref

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-034 — verification obligation has no method

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-035 — guarantee exceeds source evidence strength

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-036 — multiple evidence items jointly support clause

**Setup:** build a version-pinned synthetic fixture for Contract clause typing and evidence strength, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

## Applicability, assumptions and uncertainty

### T259-037 — claim and skill applicability scopes match

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-038 — skill scope wider than evidence domain

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-039 — environmental assumptions preserved

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-040 — hidden configuration assumption discovered

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-041 — uncertainty interval lost

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-042 — measurement accuracy omitted

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-043 — source credibility unknown preserved

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-044 — OOD behavior routes to owner

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-045 — assumption monitorability declared

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-046 — unmonitorable assumption explicitly scoped

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-047 — risk tier demands independent review

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-048 — reviewer lacks required domain competence

**Setup:** build a version-pinned synthetic fixture for Applicability, assumptions and uncertainty, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

## Implementation and verification traceability

### T259-049 — contract clause traces to implementation

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-050 — implementation element has no requirement

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-051 — requirement has no implementation

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-052 — test traces to requirement and code

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-053 — test has no independent oracle

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-054 — unit test mistaken for domain validation

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-055 — static analysis evidence version pinned

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-056 — formal proof scope differs from deployed code

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-057 — test fixture omits real-world condition

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-058 — test pass misrepresented as safety proof

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-059 — verification artifact expired after code change

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-060 — validation evidence missing for intended use

**Setup:** build a version-pinned synthetic fixture for Implementation and verification traceability, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

## Composition, runtime and lifecycle impact

### T259-061 — component evidence status preserved in composition

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-062 — composition treated as evidence upgrade

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-063 — AL-121 composition verdict missing

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-064 — AL-071 runtime contract ref resolved

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-065 — runtime eligibility fabricated by audit

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-066 — AL-073 skill identity/version mismatch

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-067 — AL-335 context compatibility fails

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-068 — AL-334 transition contract unresolved

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-069 — claim retraction impacts dependent skill clauses

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-070 — evidence expiry requires owner impact review

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-071 — changed implementation invalidates test trace

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-072 — change impact routed to AL-330 without mutation

**Setup:** build a version-pinned synthetic fixture for Composition, runtime and lifecycle impact, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

## Audit integrity, completeness and deterministic replay

### T259-073 — forward trace complete

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-074 — backward trace complete

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-075 — orphan requirement detected

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-076 — orphan implementation detected

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-077 — orphan test detected

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-078 — multiple trace paths preserve distinct rationales

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-079 — duplicate edges do not inflate coverage

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-080 — missing critical edge blocks readiness

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-081 — report retains all unresolved obligations

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-082 — same snapshots produce same digest

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the declared trace is preserved with exact identities, versions, rationale, scope and provenance; the audit does not infer scientific truth or execution permission.

**Status:** NOT_STARTED.

### T259-083 — audit does not mutate canonical records

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

### T259-084 — human approval receipt required but absent

**Setup:** build a version-pinned synthetic fixture for Audit integrity, completeness and deterministic replay, including exact source/claim/requirement/skill/implementation/test refs, owner declarations, scope, uncertainty and provenance.

**Check:** run the read-only AL-347 audit and inspect both forward and backward trace paths, clause semantics, evidence strength, applicability, verification scope and owner routing.

**Expected:** the defect is detected and typed; no missing evidence, approval or semantic link is invented; canonical objects remain unchanged.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Canonical claims with versioned revisions and status transitions.
- Evidence items with provenance, source competence, uncertainty, limitations and conflicting relations.
- Requirements with source claim and transformation rationale.
- Skill contracts with all clause types.
- Implementation modules/functions/configuration with source refs.
- Tests, independent oracles, static analysis, formal proof and review receipts.
- Applicability contracts and runtime contexts.
- Composite skill packages and AL-121 verification outputs.
- Retraction/expiry/scope restriction events.
- Human/domain review requirements and approval receipts.
- Broken, circular, duplicate and semantically strengthening trace paths.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 46: WRITTEN.
- EXP-259 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A successful audit means only that the traceability and assurance structure is sufficiently complete for the declared skill version, evidence snapshot and intended scope. It does not prove that the underlying claim is true, the implementation defect-free, the skill safe, or the skill authorized for execution.
