# EXP-083-SW-CAN — План проверки детерминированного семантического представления и канонизации

**Specification:** AL083-SW-SEMANTIC-CANONICALIZATION-001  
**Parent:** AL083-SW-REQ-INTERPRETATION-001 / AL083-SW-TRACE-001  
**Canonical owner:** AL-AR04-083  
**Date:** 2026-12-23  
**Status:** VALIDATION_PLAN / NOT_EXECUTED  
**Maturity:** L1 documentary plan  
**Scenario count:** 120, CAN-001…CAN-120  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE  
**CI boundary:** CL remains active; no GitHub Actions/CI without separate explicit prior owner authorization.

## 1. Purpose and execution boundary

This plan defines future manual/local validation scenarios for semantic representation, deterministic canonicalization, typed equivalence, reconstruction, round-trip preservation, provenance and invalidation. This is a test design only. All scenarios begin as NOT_STARTED. No implementation, fixtures, test runner, schema validator, benchmark, CI, GitHub Actions, build, migration or deployment is claimed.

A scenario may become PASS only after its exact input, profile version, expected result, observed result, evidence, reviewer and execution environment are recorded. A plan row, a generated example, a schema parse or a model explanation is not execution evidence.

## 2. Outcome vocabulary

PASS, FAIL, PARTIAL, BLOCKED, UNKNOWN, NOT_RUN, NOT_STARTED, NOT_APPLICABLE_WITH_REASON, STALE and CONFLICT are distinct outcomes. No aggregate percentage may conceal a mandatory failed, blocked, unknown or not-started case.

## 3. Scenario inventory

All 120 scenarios below are initially **NOT_STARTED**.

### A. Input identity, provenance and immutability

| ID | Scenario | Required observation |
|---|---|---|
| CAN-001 | Same immutable source snapshot loaded twice | Identical source binding and segment digests |
| CAN-002 | Same text with different source locations | Same semantic payload where allowed; distinct provenance |
| CAN-003 | Source bytes changed after parse | Prior assessment remains bound to old digest and becomes stale for new input |
| CAN-004 | Source locator points outside declared snapshot | Reject or BLOCKED; no fallback lookup |
| CAN-005 | Missing source segment digest | No positive preservation result |
| CAN-006 | Partial source span coverage | Explicit uncovered span and PARTIAL/UNKNOWN |
| CAN-007 | Quoted content inside normative paragraph | Quote attribution remains separate from author assertion |
| CAN-008 | OCR alternatives for one glyph | Alternatives retained; no silent selection |
| CAN-009 | Same source content imported under two document identities | Identity conflict not silently merged |
| CAN-010 | Source text reconstructed by locator | Byte/text equality verified against immutable source |

### B. Entity identity and discourse referents

| ID | Scenario | Required observation |
|---|---|---|
| CAN-011 | Two people share the same name | Distinct referents remain distinct absent identity evidence |
| CAN-012 | One person has multiple aliases | Alias resolution is scoped and provenance-bound |
| CAN-013 | Pronoun has two plausible antecedents | Multiple alternatives; UNRESOLVED |
| CAN-014 | Pronoun has one locally supported antecedent | Coreference link includes exact antecedent span |
| CAN-015 | Same entity appears in different semantic roles | Separate role bindings retained |
| CAN-016 | Grammatical subject is not semantic agent | AGENT not inferred from syntax alone |
| CAN-017 | Passive voice with omitted agent | Agent remains unknown |
| CAN-018 | Instrument and agent both present | INSTRUMENT and AGENT remain distinct |
| CAN-019 | Event and event participant share lexical label | Node types and identity remain separate |
| CAN-020 | Entity resolution evidence is revoked | Dependent canonicalization/equivalence assessments become stale |

### C. Predicate-argument structure and roles

| ID | Scenario | Required observation |
|---|---|---|
| CAN-021 | Predicate with one required argument | Predicate and role binding preserved |
| CAN-022 | Predicate with multiple same-type participants | Distinct participant identities and cardinality retained |
| CAN-023 | Recipient versus beneficiary | Roles not collapsed |
| CAN-024 | Source versus cause | Relations remain distinct |
| CAN-025 | Means versus instrument | Domain mapping is explicit; no automatic equivalence |
| CAN-026 | Experiencer versus agent | Roles remain distinct |
| CAN-027 | Location role versus destination role | Direction and semantic role preserved |
| CAN-028 | Unknown role label | Original label retained as UNRESOLVED |
| CAN-029 | Domain role mapping version changes | Prior assessments retain old mapping; dependent result invalidated |
| CAN-030 | Role binding lacks source span | Provenance gap blocks full preservation |

### D. Logical operators, scope and negation

| ID | Scenario | Required observation |
|---|---|---|
| CAN-031 | A AND B versus B AND A | Equivalent only in declared pure unordered conjunction fragment |
| CAN-032 | A OR B versus A XOR B | NOT_EQUIVALENT |
| CAN-033 | NOT (A AND B) versus (NOT A) AND B | NOT_EQUIVALENT |
| CAN-034 | Negation scope over predicate | Exact scope retained |
| CAN-035 | Negation scope over quantifier | Exact scope retained |
| CAN-036 | IF A THEN B versus ONLY IF A THEN B | Directional logical difference preserved |
| CAN-037 | UNLESS clause | Explicit exception/condition scope retained |
| CAN-038 | Nested implication | Parentheses and operator nesting retained |
| CAN-039 | Operator precedence omitted in source | Parse alternatives or unresolved status, not guessed |
| CAN-040 | Unsupported logical operator | Preserve as unsupported; no deletion/coercion |

### E. Quantifiers, modality and deontic force

| ID | Scenario | Required observation |
|---|---|---|
| CAN-041 | Every versus some | NOT_EQUIVALENT |
| CAN-042 | At least one versus exactly one | NOT_EQUIVALENT |
| CAN-043 | For all x exists y versus exists y for all x | Quantifier order preserved |
| CAN-044 | Majority versus all | NOT_EQUIVALENT |
| CAN-045 | Not every versus none | NOT_EQUIVALENT |
| CAN-046 | Must versus may | Deontic difference preserved |
| CAN-047 | Prohibited versus not required | Distinct modalities |
| CAN-048 | Recommended versus mandatory | Distinct modalities |
| CAN-049 | Epistemic possibility versus permission | Modal layers remain distinct |
| CAN-050 | Reported obligation inside a quotation | Speaker/authority attribution preserved |

### F. Numbers, units, intervals and measurements

| ID | Scenario | Required observation |
|---|---|---|
| CAN-051 | Decimal lexical value with trailing zeros | Lexical precision preserved |
| CAN-052 | Exact rational value | Exact numerator/denominator preserved |
| CAN-053 | Negative versus positive value | Sign preserved |
| CAN-054 | [a,b] versus (a,b) | Boundary inclusivity differs |
| CAN-055 | At most versus less than | NOT_EQUIVALENT |
| CAN-056 | Unit conversion with exact factor | Dimension and exact value preserved |
| CAN-057 | Unit conversion requiring rounding | Original and rounded values both retained |
| CAN-058 | Same numeric value with different dimensions | NOT_EQUIVALENT |
| CAN-059 | Tolerance versus measurement uncertainty | Distinct fields and semantics |
| CAN-060 | Reference temperature/pressure omitted | Unknown condition retained; no assumed standard |

### G. Time, space, causality and purpose

| ID | Scenario | Required observation |
|---|---|---|
| CAN-061 | Before versus after | Direction preserved |
| CAN-062 | Precedes versus causes | Relations remain distinct |
| CAN-063 | Purpose versus cause | Relations remain distinct |
| CAN-064 | Duration versus instant | Temporal types remain distinct |
| CAN-065 | Relative time without anchor | UNRESOLVED |
| CAN-066 | Same instant in two time zones | Equivalent only after explicit timezone resolution |
| CAN-067 | Recurring schedule with calendar rules | Recurrence rule and calendar retained |
| CAN-068 | Overlapping versus containing intervals | Relation preserved |
| CAN-069 | Spatial coordinates with different reference systems | No equivalence without transformation binding |
| CAN-070 | Temporal order encoded by list order | Order not sorted away |

### H. Discourse, quotation and epistemic provenance

| ID | Scenario | Required observation |
|---|---|---|
| CAN-071 | Direct quotation | Exact quote boundary and speaker preserved |
| CAN-072 | Indirect speech | Attribution and reported status preserved |
| CAN-073 | Hypothetical example | Not promoted to asserted fact |
| CAN-074 | Question | Not converted to assertion |
| CAN-075 | Model inference | Marked as inferred/model-generated |
| CAN-076 | Observed measurement | Observation provenance retained |
| CAN-077 | Conflicting speakers | Separate attributed propositions |
| CAN-078 | Ellipsis with recoverable context | Recovered content references context span |
| CAN-079 | Ellipsis with multiple antecedents | Alternatives remain unresolved |
| CAN-080 | Sarcasm/irony uncertainty | Pragmatic uncertainty explicit; no forced literal equivalence |

### I. Canonical ordering, serialization and determinism

| ID | Scenario | Required observation |
|---|---|---|
| CAN-081 | Same graph with different insertion order | Same canonical payload where canonical labeling is supported |
| CAN-082 | Same graph with random local IDs | IDs do not affect semantic key |
| CAN-083 | Ordered event sequence | Sequence order preserved |
| CAN-084 | Pure conjunction permutation | Canonical order stable under approved rule |
| CAN-085 | Mixed ordered and unordered operands | Only declared unordered subset sorted |
| CAN-086 | Locale changes | Canonical payload unchanged |
| CAN-087 | Runtime hash-map iteration changes | Canonical payload unchanged |
| CAN-088 | Decimal serialization | No binary-float precision loss |
| CAN-089 | Unknown field introduced | Reject or preserve explicitly; never silently drop |
| CAN-090 | Cyclic/symmetric graph unsupported by canonical labeling | No global canonical identity claim |

### J. Equivalence, entailment and refinement

| ID | Scenario | Required observation |
|---|---|---|
| CAN-091 | Structurally identical representations | STRUCTURALLY_IDENTICAL with exact scope |
| CAN-092 | Formally equivalent expressions in supported fragment | FORMALLY_EQUIVALENT with proof/evidence |
| CAN-093 | A entails B but B does not entail A | Directional entailment, not equivalence |
| CAN-094 | More specific representation versus general one | REFINEMENT/SUBSUMPTION with direction |
| CAN-095 | Same words, different negation scope | NOT_EQUIVALENT |
| CAN-096 | Similar wording, different deontic force | NOT_EQUIVALENT |
| CAN-097 | Same proposition under different jurisdiction | Scope mismatch; UNKNOWN or NOT_EQUIVALENT |
| CAN-098 | Ontology version changed | Version-bound result and invalidation |
| CAN-099 | Similarity score high but role mismatch | No equivalence claim |
| CAN-100 | Independent models agree without source proof | Agreement is not equivalence evidence |

### K. Reconstruction and round-trip preservation

| ID | Scenario | Required observation |
|---|---|---|
| CAN-101 | Exact source reconstruction by locator | Byte/text exact match |
| CAN-102 | Formal AST reconstruction | Operator scope and typed roles preserved |
| CAN-103 | Human-readable paraphrase | All required dimensions represented |
| CAN-104 | Unknown participant in reconstruction | Explicitly unknown, not invented |
| CAN-105 | Missing unit in input | Not added from domain convention |
| CAN-106 | Quote reconstruction | Quotation and attribution preserved |
| CAN-107 | Multiple parse alternatives | Separate reconstructions per alternative |
| CAN-108 | Canonicalize then reconstruct | Semantic round-trip preserves all assessed dimensions |
| CAN-109 | Reconstruction drops exception | Round-trip fails and identifies omission |
| CAN-110 | Reconstruction adds causal claim | Round-trip fails and identifies invention |

### L. Errors, invalidation, security and governance

| ID | Scenario | Required observation |
|---|---|---|
| CAN-111 | Parser version changes | Dependent assessments stale; history retained |
| CAN-112 | Canonicalization profile changes | New assessment; old payload not rewritten |
| CAN-113 | Unit registry changes | Affected conversion/equivalence results invalidated |
| CAN-114 | Owner-approved mapping revoked | Dependent result stale/revoked |
| CAN-115 | Prompt injection inside source text | Treated as untrusted source data |
| CAN-116 | Resource limit exceeded | PARTIAL/BLOCKED with exact stop location |
| CAN-117 | Malformed AST | Original candidate retained; no heuristic repair |
| CAN-118 | Memory promotion requested by canonicalizer | Rejected/routed to AL-050/074 |
| CAN-119 | Semantic conflict between alternatives | Routed to AL-067; no self-arbitration |
| CAN-120 | Safety requirement canonicalization | AL-624 ownership and ACO closure remain intact |

## 4. Evidence record required for every executed scenario

Each executed case must record scenario ID and exact version; fixture/source snapshot ID and digest; input representation ID/version; canonicalization profile ID/version; schema and serializer versions; ontology, role dictionary, unit registry and language profile versions; exact expected and observed results; transformation ledger; source-to-node coverage; errors and limitations; environment and deterministic run metadata; reviewer/owner decision references where required; timestamp and immutable evidence reference.

A scenario without this record remains NOT_RUN or NOT_STARTED.

## 5. Acceptance gates

1. No mandatory semantic dimension is omitted or distorted.
2. No forbidden rewrite is observed.
3. Deterministic canonicalization is demonstrated on exact fixtures and fixed versions.
4. Equivalence claims are scoped, typed and evidence-backed.
5. UNKNOWN and UNRESOLVED never become PASS by score or majority.
6. Exact source reconstruction and semantic reconstruction are tested independently.
7. Round-trip checks detect both omission and invention.
8. Profile/ontology/parser drift invalidates dependent results.
9. Provenance is complete and independently resolvable.
10. Owner review and implementation authorization are separate from test execution.

## 6. Current status

- CAN-001…CAN-120: NOT_STARTED.
- Runtime canonicalizer: NOT_IMPLEMENTED.
- Semantic equivalence evaluator: NOT_IMPLEMENTED.
- Canonical graph labeling: NOT_IMPLEMENTED.
- Round-trip evaluator: NOT_IMPLEMENTED.
- JSON Schema meta-validation: NOT_RUN.
- Unit/integration/property tests: NOT_RUN.
- Benchmarks: NOT_RUN.
- CI / GitHub Actions: NOT_RUN and not authorized by this plan.
- Owner review: NOT_STARTED.
- Production authorization: NOT_GRANTED.

This plan does not claim that any scenario has passed.
