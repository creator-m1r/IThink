# EXP-148-SNF — Deterministic Semantic Normal Form and Canonicalization Validation Plan

**Profile:** AL148-SEM-NF-001  
**Owner:** existing AL-148 semantic IR and verified transformation owner  
**Parent PR chain:** AL-148 semantic normal form extension  
**Status:** PLANNED / NOT_STARTED  
**Scenario count:** 80, SNF-001…SNF-080  
**Normative invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`

## 1. Purpose

This plan specifies future validation of deterministic semantic normal-form construction, canonicalization, rewrite discipline, scoped equivalence, reconstruction and owner boundaries. It does not report completed tests or runtime implementation.

All fixtures must be synthetic or rights-cleared, version-pinned and independently reviewed. A test result must distinguish schema validity, deterministic replay, semantic preservation, formal proof, empirical adequacy and owner authorization.

## 2. Global execution contract

Every scenario must record:
- exact source bytes/artifact references and digests;
- source-span and interpretation-candidate references;
- schema, semantic profile, context and ontology revisions;
- rewrite rule set, serializer and implementation versions;
- exact owner receipts and authority status;
- resource limits and deterministic execution environment;
- expected semantic structure and permitted variation;
- observed output, rewrite trace, dimension-wise comparison and loss profile;
- status, limitations, reviewer and reproducibility manifest.

A scenario MUST NOT mutate canonical ontology, entity registry, memory, World Model, policy or executable algorithm. No GitHub Actions/CI execution is authorized by this validation plan.

## 3. Scenario catalogue

## Deterministic serialization and version pinning

### SNF-001 — Same frozen input and pinned serializer produce byte-identical output
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** same frozen input and pinned serializer produce byte-identical output is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-002 — Serializer field ordering is independent of source insertion order
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** serializer field ordering is independent of source insertion order is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-003 — Map/set ordering is canonical only for declared unordered collections
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** map/set ordering is canonical only for declared unordered collections is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-004 — Array and argument order remains unchanged when order is semantic
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** array and argument order remains unchanged when order is semantic is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-005 — Unicode normalization preserves original code points and raw bytes
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** unicode normalization preserves original code points and raw bytes is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-006 — Quoted strings, source code and formulas are not whitespace-normalized
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** quoted strings, source code and formulas are not whitespace-normalized is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-007 — Missing, null, empty and absent extension fields remain distinct
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** missing, null, empty and absent extension fields remain distinct is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-008 — Integer, rational, decimal and floating-point serialization remain distinct
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** integer, rational, decimal and floating-point serialization remain distinct is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-009 — Context/profile/schema/rewrite version changes alter dependent digest
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** context/profile/schema/rewrite version changes alter dependent digest is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-010 — Source, interpretation, semantic payload, canonical bytes and receipt digests are distinct
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** source, interpretation, semantic payload, canonical bytes and receipt digests are distinct is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

## Operator, scope, role and attribution preservation

### SNF-011 — Alpha-renaming of bound variables is capture-avoiding
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** alpha-renaming of bound variables is capture-avoiding is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-012 — Free variables and external references remain stable
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** free variables and external references remain stable is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-013 — Commutative conjunction operands canonicalize only under declared semantics
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** commutative conjunction operands canonicalize only under declared semantics is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-014 — Non-commutative subtraction and function composition preserve operand order
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** non-commutative subtraction and function composition preserve operand order is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-015 — Associative regrouping requires a declared associative operator profile
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** associative regrouping requires a declared associative operator profile is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-016 — Universal and existential quantifier scopes remain distinct
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** universal and existential quantifier scopes remain distinct is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-017 — Negation scope over predicate versus reporting event remains distinct
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** negation scope over predicate versus reporting event remains distinct is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-018 — ONLY_IF, IF, UNLESS and EXCEPT retain distinct logical scope
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** only_if, if, unless and except retain distinct logical scope is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-019 — MAY, MUST, SHOULD and PROHIBITED retain deontic force
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** may, must, should and prohibited retain deontic force is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-020 — Active/passive paraphrase preserves semantic roles and argument identity
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** active/passive paraphrase preserves semantic roles and argument identity is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

## Canonical references and context

### SNF-021 — Canonical concept ID is consumed only from an AL-055 owner receipt
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** canonical concept id is consumed only from an al-055 owner receipt is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-022 — Lexical alias does not create entity identity
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** lexical alias does not create entity identity is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-023 — Multilingual labels map to one concept only with scoped mapping evidence
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** multilingual labels map to one concept only with scoped mapping evidence is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-024 — Homonymous terms preserve separate senses in distinct contexts
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** homonymous terms preserve separate senses in distinct contexts is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-025 — Unresolved coreference remains alternative candidates
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** unresolved coreference remains alternative candidates is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-026 — Quoted first-person pronoun remains attributed to quoted speaker
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** quoted first-person pronoun remains attributed to quoted speaker is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-027 — Reported belief is not promoted to asserted fact
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** reported belief is not promoted to asserted fact is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-028 — Question content is not automatically asserted as proposition
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** question content is not automatically asserted as proposition is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-029 — Fictional and hypothetical entities remain outside physical-world facts
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** fictional and hypothetical entities remain outside physical-world facts is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-030 — Context snapshot drift invalidates dependent normal form
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** context snapshot drift invalidates dependent normal form is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

## Rewrite rules, determinism and confluence

### SNF-031 — Rewrite precondition failure prevents application
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** rewrite precondition failure prevents application is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-032 — Rewrite side-condition failure is recorded and blocks the rule
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** rewrite side-condition failure is recorded and blocks the rule is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-033 — Overlapping rules with unresolved priority do not use incidental iteration order
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** overlapping rules with unresolved priority do not use incidental iteration order is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-034 — Critical pair with non-equivalent outcomes preserves both branches
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** critical pair with non-equivalent outcomes preserves both branches is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-035 — Confluent rewrite paths converge under declared semantics
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** confluent rewrite paths converge under declared semantics is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-036 — Rewrite cycle is detected and returns explicit failure
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** rewrite cycle is detected and returns explicit failure is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-037 — Rewrite budget exhaustion returns INCOMPLETE
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** rewrite budget exhaustion returns incomplete is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-038 — Identical frozen inputs replay to identical normal form and bytes
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** identical frozen inputs replay to identical normal form and bytes is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-039 — Environment-dependent nondeterminism is detected
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** environment-dependent nondeterminism is detected is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-040 — Deterministic tie-break does not report confluence or semantic proof
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** deterministic tie-break does not report confluence or semantic proof is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

## Numeric, temporal, spatial and relation semantics

### SNF-041 — Exact rational unit conversion preserves exact quantity
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** exact rational unit conversion preserves exact quantity is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-042 — Unit conversion with rounding records explicit loss
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** unit conversion with rounding records explicit loss is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-043 — Dimensionally invalid conversion is rejected
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** dimensionally invalid conversion is rejected is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-044 — Measurement precision and significant figures remain distinct
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** measurement precision and significant figures remain distinct is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-045 — Approximate value is not normalized to exact value
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** approximate value is not normalized to exact value is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-046 — Date-only value is not assigned an invented midnight timestamp
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** date-only value is not assigned an invented midnight timestamp is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-047 — Timezone conversion preserves local-time and instant semantics
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** timezone conversion preserves local-time and instant semantics is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-048 — Duration is not confused with absolute timestamp
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** duration is not confused with absolute timestamp is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-049 — Temporal precedence is not normalized to causal relation
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** temporal precedence is not normalized to causal relation is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-050 — Coordinate frame and transform lineage remain bound to spatial values
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** coordinate frame and transform lineage remain bound to spatial values is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

## Equality levels and difference vectors

### SNF-051 — Byte identity is not reported as semantic equivalence
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** byte identity is not reported as semantic equivalence is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-052 — Syntax-normalized identity is not reported as referent identity
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** syntax-normalized identity is not reported as referent identity is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-053 — Typed structural equivalence is scoped to schema/profile
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** typed structural equivalence is scoped to schema/profile is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-054 — Alpha-equivalence is distinguished from free-variable identity
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** alpha-equivalence is distinguished from free-variable identity is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-055 — Semantic equivalence is scoped to context and semantic profile
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** semantic equivalence is scoped to context and semantic profile is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-056 — Observation equivalence names observation model and observation set
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** observation equivalence names observation model and observation set is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-057 — Task adequacy is not reported as semantic equivalence
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** task adequacy is not reported as semantic equivalence is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-058 — Embedding similarity cannot establish E4 or E5 equivalence
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** embedding similarity cannot establish e4 or e5 equivalence is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-059 — Per-dimension mismatch survives any aggregate similarity score
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** per-dimension mismatch survives any aggregate similarity score is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-060 — Counterexample distinguishes necessary from sufficient condition
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** counterexample distinguishes necessary from sufficient condition is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

## Reconstruction and provenance

### SNF-061 — R1 exact source reconstruction requires retained original source
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** r1 exact source reconstruction requires retained original source is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-062 — R2 structural reconstruction requires source spans and parser/resource versions
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** r2 structural reconstruction requires source spans and parser/resource versions is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-063 — R3 proposition reconstruction preserves roles and operator scope
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** r3 proposition reconstruction preserves roles and operator scope is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-064 — Generated paraphrase is never labeled as original wording
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** generated paraphrase is never labeled as original wording is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-065 — Every normal-form node maps to source span or explicit derived metadata
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** every normal-form node maps to source span or explicit derived metadata is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-066 — Every rewrite step preserves before/after node mapping
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** every rewrite step preserves before/after node mapping is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-067 — Loss profile lists non-recoverable source properties
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** loss profile lists non-recoverable source properties is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-068 — Unmapped source fragments remain explicit gaps
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** unmapped source fragments remain explicit gaps is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-069 — Owner receipts retain exact revision and authority status
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** owner receipts retain exact revision and authority status is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-070 — Independent reviewer can replay the frozen normal-form package
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** independent reviewer can replay the frozen normal-form package is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

## Governance, invalidation and owner integration

### SNF-071 — AL-055 remains sole authority for canonical concept/entity IDs
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** al-055 remains sole authority for canonical concept/entity ids is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-072 — AL-414 interpretation candidate remains separate from canonical form
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** al-414 interpretation candidate remains separate from canonical form is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-073 — AL-436 integration episode consumes normal form without duplicate registry
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** al-436 integration episode consumes normal form without duplicate registry is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-074 — AL-209 task representation selection does not mutate canonical meaning
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** al-209 task representation selection does not mutate canonical meaning is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-075 — AL-513 may reject equivalence despite deterministic serialization
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** al-513 may reject equivalence despite deterministic serialization is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-076 — AL-148 normal-form candidate cannot auto-promote to memory or World Model
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** al-148 normal-form candidate cannot auto-promote to memory or world model is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-077 — Schema or rewrite version drift marks dependent form STALE
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** schema or rewrite version drift marks dependent form stale is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-078 — Revoked owner receipt invalidates dependent equivalence claim
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** revoked owner receipt invalidates dependent equivalence claim is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-079 — Normal-form result cannot authorize executable or external action
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** normal-form result cannot authorize executable or external action is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.

### SNF-080 — Single Cognitive Identity and shared cognitive cycle remain unchanged
- **Setup:** create a frozen fixture with exact source artifacts, typed semantic structure, semantic profile, schema, context and owner receipts required by the scenario.
- **Action:** apply the specified canonicalization, rewrite, comparison, reconstruction or governance operation under pinned versions.
- **Expected:** single cognitive identity and shared cognitive cycle remain unchanged is either preserved exactly under its declared scope or produces an explicit mismatch, loss, ambiguity, conflict or blocker; no unsupported stronger claim is emitted.
- **Evidence:** input manifest, profile/schema/rewrite versions, source spans, owner receipts, rewrite trace, dimension vector, output bytes/digests, counterexample and reviewer receipt where applicable.
- **Status:** NOT_STARTED.


## 4. Acceptance criteria

A scenario passes only when its exact expected property is established under its declared scope, all required evidence is retained, no hidden loss or owner-authority substitution occurs, and all unresolved dimensions remain explicit. A deterministic output is not by itself a semantic-preservation proof. A successful finite fixture does not establish universal equivalence.

A failed, partial, blocked, non-deterministic or inconclusive scenario must preserve its counterexample and remain visible; it must not be rewritten as PASS through aggregate scoring.

## 5. Status summary

- Scenarios authored: 80.
- NOT_STARTED: 80.
- PASS: 0.
- FAIL: 0.
- PARTIAL: 0.
- BLOCKED: 0.
- NOT_RUN: 80.
- Runtime implementation: NOT_IMPLEMENTED.
- Independent validation: NOT_STARTED.
- Formal proof: NOT_PROVIDED.
- GitHub Actions/CI: NOT_RUN.

