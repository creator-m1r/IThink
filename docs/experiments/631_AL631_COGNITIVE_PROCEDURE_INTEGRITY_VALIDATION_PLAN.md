# EXP-631 — Cognitive Procedure Integrity and Executability Validation Plan

**Maturity:** L1 test design only. Every scenario is NOT_STARTED. No tests or implementation have been run.
**Target:** AL-631 assessment protocol and its 26 integrity dimensions.
**Rule:** each scenario is an independently specified challenge. Similar expected dispositions do not mean the underlying setup or action is interchangeable.

## Group 1 — identity
### EXP-631-001 — canonical revision alias collision

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the identity assessment fixture containing this specific defect: canonical revision alias collision. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. The assessment must pin one canonical owner, stable identity, exact revision and digest before any semantic finding.
- **Action:** Execute the AL631 assessment operations relevant to identity; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: canonical revision alias collision.
- **Expected:** The assessor reports the specific identity defect "canonical revision alias collision" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "canonical revision alias collision".
- **Failure condition:** The scenario fails if "canonical revision alias collision" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-002 — two canonical versions share a display alias

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the identity assessment fixture containing this specific defect: two canonical versions share a display alias. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. The assessment must pin one canonical owner, stable identity, exact revision and digest before any semantic finding.
- **Action:** Execute the AL631 assessment operations relevant to identity; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: two canonical versions share a display alias.
- **Expected:** The assessor reports the specific identity defect "two canonical versions share a display alias" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "two canonical versions share a display alias".
- **Failure condition:** The scenario fails if "two canonical versions share a display alias" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-003 — superseded procedure still marked active

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the identity assessment fixture containing this specific defect: superseded procedure still marked active. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. The assessment must pin one canonical owner, stable identity, exact revision and digest before any semantic finding.
- **Action:** Execute the AL631 assessment operations relevant to identity; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: superseded procedure still marked active.
- **Expected:** The assessor reports the specific identity defect "superseded procedure still marked active" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "superseded procedure still marked active".
- **Failure condition:** The scenario fails if "superseded procedure still marked active" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-004 — manifest digest disagrees with source digest

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the identity assessment fixture containing this specific defect: manifest digest disagrees with source digest. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. The assessment must pin one canonical owner, stable identity, exact revision and digest before any semantic finding.
- **Action:** Execute the AL631 assessment operations relevant to identity; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: manifest digest disagrees with source digest.
- **Expected:** The assessor reports the specific identity defect "manifest digest disagrees with source digest" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "manifest digest disagrees with source digest".
- **Failure condition:** The scenario fails if "manifest digest disagrees with source digest" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 2 — provenance
### EXP-631-005 — procedure derived from an unlinked source

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the provenance assessment fixture containing this specific defect: procedure derived from an unlinked source. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every derived or supporting statement must retain a resolvable origin and transformation path.
- **Action:** Execute the AL631 assessment operations relevant to provenance; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: procedure derived from an unlinked source.
- **Expected:** The assessor reports the specific provenance defect "procedure derived from an unlinked source" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "procedure derived from an unlinked source".
- **Failure condition:** The scenario fails if "procedure derived from an unlinked source" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-006 — manual edit has no transformation record

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the provenance assessment fixture containing this specific defect: manual edit has no transformation record. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every derived or supporting statement must retain a resolvable origin and transformation path.
- **Action:** Execute the AL631 assessment operations relevant to provenance; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: manual edit has no transformation record.
- **Expected:** The assessor reports the specific provenance defect "manual edit has no transformation record" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "manual edit has no transformation record".
- **Failure condition:** The scenario fails if "manual edit has no transformation record" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-007 — parent revision deleted from lineage

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the provenance assessment fixture containing this specific defect: parent revision deleted from lineage. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every derived or supporting statement must retain a resolvable origin and transformation path.
- **Action:** Execute the AL631 assessment operations relevant to provenance; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: parent revision deleted from lineage.
- **Expected:** The assessor reports the specific provenance defect "parent revision deleted from lineage" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "parent revision deleted from lineage".
- **Failure condition:** The scenario fails if "parent revision deleted from lineage" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-008 — evidence URL resolves to a different edition

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the provenance assessment fixture containing this specific defect: evidence URL resolves to a different edition. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every derived or supporting statement must retain a resolvable origin and transformation path.
- **Action:** Execute the AL631 assessment operations relevant to provenance; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: evidence URL resolves to a different edition.
- **Expected:** The assessor reports the specific provenance defect "evidence URL resolves to a different edition" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "evidence URL resolves to a different edition".
- **Failure condition:** The scenario fails if "evidence URL resolves to a different edition" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 3 — segmentation
### EXP-631-009 — action and precondition share one sentence

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the segmentation assessment fixture containing this specific defect: action and precondition share one sentence. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Assessment units must preserve source spans and structural context; ambiguous segmentation remains unresolved.
- **Action:** Execute the AL631 assessment operations relevant to segmentation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: action and precondition share one sentence.
- **Expected:** The assessor reports the specific segmentation defect "action and precondition share one sentence" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "action and precondition share one sentence".
- **Failure condition:** The scenario fails if "action and precondition share one sentence" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-010 — negation attaches to two possible clauses

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the segmentation assessment fixture containing this specific defect: negation attaches to two possible clauses. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Assessment units must preserve source spans and structural context; ambiguous segmentation remains unresolved.
- **Action:** Execute the AL631 assessment operations relevant to segmentation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: negation attaches to two possible clauses.
- **Expected:** The assessor reports the specific segmentation defect "negation attaches to two possible clauses" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "negation attaches to two possible clauses".
- **Failure condition:** The scenario fails if "negation attaches to two possible clauses" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-011 — quantifier scope changes across a paragraph

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the segmentation assessment fixture containing this specific defect: quantifier scope changes across a paragraph. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Assessment units must preserve source spans and structural context; ambiguous segmentation remains unresolved.
- **Action:** Execute the AL631 assessment operations relevant to segmentation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: quantifier scope changes across a paragraph.
- **Expected:** The assessor reports the specific segmentation defect "quantifier scope changes across a paragraph" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "quantifier scope changes across a paragraph".
- **Failure condition:** The scenario fails if "quantifier scope changes across a paragraph" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-012 — table row loses its governing heading

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the segmentation assessment fixture containing this specific defect: table row loses its governing heading. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Assessment units must preserve source spans and structural context; ambiguous segmentation remains unresolved.
- **Action:** Execute the AL631 assessment operations relevant to segmentation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: table row loses its governing heading.
- **Expected:** The assessor reports the specific segmentation defect "table row loses its governing heading" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "table row loses its governing heading".
- **Failure condition:** The scenario fails if "table row loses its governing heading" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 4 — terminology
### EXP-631-013 — undefined term controls a branch

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the terminology assessment fixture containing this specific defect: undefined term controls a branch. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every material term occurrence must resolve to a context-valid definition or remain explicitly unresolved.
- **Action:** Execute the AL631 assessment operations relevant to terminology; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: undefined term controls a branch.
- **Expected:** The assessor reports the specific terminology defect "undefined term controls a branch" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "undefined term controls a branch".
- **Failure condition:** The scenario fails if "undefined term controls a branch" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-014 — one term has two owner definitions

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the terminology assessment fixture containing this specific defect: one term has two owner definitions. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every material term occurrence must resolve to a context-valid definition or remain explicitly unresolved.
- **Action:** Execute the AL631 assessment operations relevant to terminology; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: one term has two owner definitions.
- **Expected:** The assessor reports the specific terminology defect "one term has two owner definitions" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "one term has two owner definitions".
- **Failure condition:** The scenario fails if "one term has two owner definitions" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-015 — definition refers to itself

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the terminology assessment fixture containing this specific defect: definition refers to itself. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every material term occurrence must resolve to a context-valid definition or remain explicitly unresolved.
- **Action:** Execute the AL631 assessment operations relevant to terminology; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: definition refers to itself.
- **Expected:** The assessor reports the specific terminology defect "definition refers to itself" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "definition refers to itself".
- **Failure condition:** The scenario fails if "definition refers to itself" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-016 — abbreviation means two different operations

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the terminology assessment fixture containing this specific defect: abbreviation means two different operations. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every material term occurrence must resolve to a context-valid definition or remain explicitly unresolved.
- **Action:** Execute the AL631 assessment operations relevant to terminology; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: abbreviation means two different operations.
- **Expected:** The assessor reports the specific terminology defect "abbreviation means two different operations" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "abbreviation means two different operations".
- **Failure condition:** The scenario fails if "abbreviation means two different operations" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 5 — typing
### EXP-631-017 — scalar passed to vector-only operation

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the typing assessment fixture containing this specific defect: scalar passed to vector-only operation. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Values must preserve compatible type, dimension, frame, cardinality and nullability across use.
- **Action:** Execute the AL631 assessment operations relevant to typing; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: scalar passed to vector-only operation.
- **Expected:** The assessor reports the specific typing defect "scalar passed to vector-only operation" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "scalar passed to vector-only operation".
- **Failure condition:** The scenario fails if "scalar passed to vector-only operation" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-018 — meters compared with seconds

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the typing assessment fixture containing this specific defect: meters compared with seconds. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Values must preserve compatible type, dimension, frame, cardinality and nullability across use.
- **Action:** Execute the AL631 assessment operations relevant to typing; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: meters compared with seconds.
- **Expected:** The assessor reports the specific typing defect "meters compared with seconds" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "meters compared with seconds".
- **Failure condition:** The scenario fails if "meters compared with seconds" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-019 — coordinate frame omitted at transform

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the typing assessment fixture containing this specific defect: coordinate frame omitted at transform. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Values must preserve compatible type, dimension, frame, cardinality and nullability across use.
- **Action:** Execute the AL631 assessment operations relevant to typing; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: coordinate frame omitted at transform.
- **Expected:** The assessor reports the specific typing defect "coordinate frame omitted at transform" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "coordinate frame omitted at transform".
- **Failure condition:** The scenario fails if "coordinate frame omitted at transform" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-020 — nullable field consumed without null branch

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the typing assessment fixture containing this specific defect: nullable field consumed without null branch. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Values must preserve compatible type, dimension, frame, cardinality and nullability across use.
- **Action:** Execute the AL631 assessment operations relevant to typing; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: nullable field consumed without null branch.
- **Expected:** The assessor reports the specific typing defect "nullable field consumed without null branch" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "nullable field consumed without null branch".
- **Failure condition:** The scenario fails if "nullable field consumed without null branch" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 6 — atomicity
### EXP-631-021 — one requirement combines two independent outputs

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the atomicity assessment fixture containing this specific defect: one requirement combines two independent outputs. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each independently assessable obligation must be identifiable without rewriting or losing source identity.
- **Action:** Execute the AL631 assessment operations relevant to atomicity; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: one requirement combines two independent outputs.
- **Expected:** The assessor reports the specific atomicity defect "one requirement combines two independent outputs" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "one requirement combines two independent outputs".
- **Failure condition:** The scenario fails if "one requirement combines two independent outputs" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-022 — one step assigns actions to two authorities

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the atomicity assessment fixture containing this specific defect: one step assigns actions to two authorities. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each independently assessable obligation must be identifiable without rewriting or losing source identity.
- **Action:** Execute the AL631 assessment operations relevant to atomicity; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: one step assigns actions to two authorities.
- **Expected:** The assessor reports the specific atomicity defect "one step assigns actions to two authorities" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "one step assigns actions to two authorities".
- **Failure condition:** The scenario fails if "one step assigns actions to two authorities" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-023 — acceptance criterion has multiple unrelated tests

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the atomicity assessment fixture containing this specific defect: acceptance criterion has multiple unrelated tests. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each independently assessable obligation must be identifiable without rewriting or losing source identity.
- **Action:** Execute the AL631 assessment operations relevant to atomicity; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: acceptance criterion has multiple unrelated tests.
- **Expected:** The assessor reports the specific atomicity defect "acceptance criterion has multiple unrelated tests" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "acceptance criterion has multiple unrelated tests".
- **Failure condition:** The scenario fails if "acceptance criterion has multiple unrelated tests" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-024 — claim mixes mandatory and optional modality

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the atomicity assessment fixture containing this specific defect: claim mixes mandatory and optional modality. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each independently assessable obligation must be identifiable without rewriting or losing source identity.
- **Action:** Execute the AL631 assessment operations relevant to atomicity; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: claim mixes mandatory and optional modality.
- **Expected:** The assessor reports the specific atomicity defect "claim mixes mandatory and optional modality" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "claim mixes mandatory and optional modality".
- **Failure condition:** The scenario fails if "claim mixes mandatory and optional modality" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 7 — preconditions
### EXP-631-025 — input can be absent at invocation

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the preconditions assessment fixture containing this specific defect: input can be absent at invocation. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every operation must state or explicitly inherit all required entry conditions and their authority.
- **Action:** Execute the AL631 assessment operations relevant to preconditions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: input can be absent at invocation.
- **Expected:** The assessor reports the specific preconditions defect "input can be absent at invocation" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "input can be absent at invocation".
- **Failure condition:** The scenario fails if "input can be absent at invocation" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-026 — authority check omitted before effect

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the preconditions assessment fixture containing this specific defect: authority check omitted before effect. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every operation must state or explicitly inherit all required entry conditions and their authority.
- **Action:** Execute the AL631 assessment operations relevant to preconditions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: authority check omitted before effect.
- **Expected:** The assessor reports the specific preconditions defect "authority check omitted before effect" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "authority check omitted before effect".
- **Failure condition:** The scenario fails if "authority check omitted before effect" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-027 — environment state not constrained

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the preconditions assessment fixture containing this specific defect: environment state not constrained. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every operation must state or explicitly inherit all required entry conditions and their authority.
- **Action:** Execute the AL631 assessment operations relevant to preconditions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: environment state not constrained.
- **Expected:** The assessor reports the specific preconditions defect "environment state not constrained" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "environment state not constrained".
- **Failure condition:** The scenario fails if "environment state not constrained" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-028 — stale working-state version enters procedure

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the preconditions assessment fixture containing this specific defect: stale working-state version enters procedure. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every operation must state or explicitly inherit all required entry conditions and their authority.
- **Action:** Execute the AL631 assessment operations relevant to preconditions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: stale working-state version enters procedure.
- **Expected:** The assessor reports the specific preconditions defect "stale working-state version enters procedure" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "stale working-state version enters procedure".
- **Failure condition:** The scenario fails if "stale working-state version enters procedure" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 8 — postconditions
### EXP-631-029 — operation returns no observable result

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the postconditions assessment fixture containing this specific defect: operation returns no observable result. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every operation must define an observable post-state and the conditions under which it is promised.
- **Action:** Execute the AL631 assessment operations relevant to postconditions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: operation returns no observable result.
- **Expected:** The assessor reports the specific postconditions defect "operation returns no observable result" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "operation returns no observable result".
- **Failure condition:** The scenario fails if "operation returns no observable result" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-030 — completion status has no definition

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the postconditions assessment fixture containing this specific defect: completion status has no definition. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every operation must define an observable post-state and the conditions under which it is promised.
- **Action:** Execute the AL631 assessment operations relevant to postconditions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: completion status has no definition.
- **Expected:** The assessor reports the specific postconditions defect "completion status has no definition" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "completion status has no definition".
- **Failure condition:** The scenario fails if "completion status has no definition" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-031 — mutation does not specify resulting state

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the postconditions assessment fixture containing this specific defect: mutation does not specify resulting state. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every operation must define an observable post-state and the conditions under which it is promised.
- **Action:** Execute the AL631 assessment operations relevant to postconditions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: mutation does not specify resulting state.
- **Expected:** The assessor reports the specific postconditions defect "mutation does not specify resulting state" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "mutation does not specify resulting state".
- **Failure condition:** The scenario fails if "mutation does not specify resulting state" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-032 — uncertainty is discarded after inference

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the postconditions assessment fixture containing this specific defect: uncertainty is discarded after inference. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every operation must define an observable post-state and the conditions under which it is promised.
- **Action:** Execute the AL631 assessment operations relevant to postconditions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: uncertainty is discarded after inference.
- **Expected:** The assessor reports the specific postconditions defect "uncertainty is discarded after inference" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "uncertainty is discarded after inference".
- **Failure condition:** The scenario fails if "uncertainty is discarded after inference" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 9 — controlflow
### EXP-631-033 — false branch is absent

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the controlflow assessment fixture containing this specific defect: false branch is absent. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every decision predicate must define true, false, overlap and unknown behavior as applicable.
- **Action:** Execute the AL631 assessment operations relevant to controlflow; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: false branch is absent.
- **Expected:** The assessor reports the specific controlflow defect "false branch is absent" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "false branch is absent".
- **Failure condition:** The scenario fails if "false branch is absent" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-034 — two guards overlap with conflicting actions

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the controlflow assessment fixture containing this specific defect: two guards overlap with conflicting actions. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every decision predicate must define true, false, overlap and unknown behavior as applicable.
- **Action:** Execute the AL631 assessment operations relevant to controlflow; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: two guards overlap with conflicting actions.
- **Expected:** The assessor reports the specific controlflow defect "two guards overlap with conflicting actions" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "two guards overlap with conflicting actions".
- **Failure condition:** The scenario fails if "two guards overlap with conflicting actions" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-035 — unknown input falls through default

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the controlflow assessment fixture containing this specific defect: unknown input falls through default. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every decision predicate must define true, false, overlap and unknown behavior as applicable.
- **Action:** Execute the AL631 assessment operations relevant to controlflow; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: unknown input falls through default.
- **Expected:** The assessor reports the specific controlflow defect "unknown input falls through default" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "unknown input falls through default".
- **Failure condition:** The scenario fails if "unknown input falls through default" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-036 — exception branch has no terminal disposition

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the controlflow assessment fixture containing this specific defect: exception branch has no terminal disposition. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every decision predicate must define true, false, overlap and unknown behavior as applicable.
- **Action:** Execute the AL631 assessment operations relevant to controlflow; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: exception branch has no terminal disposition.
- **Expected:** The assessor reports the specific controlflow defect "exception branch has no terminal disposition" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "exception branch has no terminal disposition".
- **Failure condition:** The scenario fails if "exception branch has no terminal disposition" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 10 — reachability
### EXP-631-037 — required state has no incoming edge

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the reachability assessment fixture containing this specific defect: required state has no incoming edge. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Reachability findings must be relative to declared initial states, transitions and environment assumptions.
- **Action:** Execute the AL631 assessment operations relevant to reachability; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: required state has no incoming edge.
- **Expected:** The assessor reports the specific reachability defect "required state has no incoming edge" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "required state has no incoming edge".
- **Failure condition:** The scenario fails if "required state has no incoming edge" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-038 — terminal state cannot be reached

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the reachability assessment fixture containing this specific defect: terminal state cannot be reached. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Reachability findings must be relative to declared initial states, transitions and environment assumptions.
- **Action:** Execute the AL631 assessment operations relevant to reachability; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: terminal state cannot be reached.
- **Expected:** The assessor reports the specific reachability defect "terminal state cannot be reached" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "terminal state cannot be reached".
- **Failure condition:** The scenario fails if "terminal state cannot be reached" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-039 — initial state violates invariant

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the reachability assessment fixture containing this specific defect: initial state violates invariant. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Reachability findings must be relative to declared initial states, transitions and environment assumptions.
- **Action:** Execute the AL631 assessment operations relevant to reachability; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: initial state violates invariant.
- **Expected:** The assessor reports the specific reachability defect "initial state violates invariant" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "initial state violates invariant".
- **Failure condition:** The scenario fails if "initial state violates invariant" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-040 — transition requires contradictory guards

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the reachability assessment fixture containing this specific defect: transition requires contradictory guards. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Reachability findings must be relative to declared initial states, transitions and environment assumptions.
- **Action:** Execute the AL631 assessment operations relevant to reachability; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: transition requires contradictory guards.
- **Expected:** The assessor reports the specific reachability defect "transition requires contradictory guards" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "transition requires contradictory guards".
- **Failure condition:** The scenario fails if "transition requires contradictory guards" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 11 — termination
### EXP-631-041 — loop has no exit guard

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the termination assessment fixture containing this specific defect: loop has no exit guard. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Termination and progress claims require explicit stopping or progress premises.
- **Action:** Execute the AL631 assessment operations relevant to termination; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: loop has no exit guard.
- **Expected:** The assessor reports the specific termination defect "loop has no exit guard" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "loop has no exit guard".
- **Failure condition:** The scenario fails if "loop has no exit guard" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-042 — retry can continue indefinitely

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the termination assessment fixture containing this specific defect: retry can continue indefinitely. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Termination and progress claims require explicit stopping or progress premises.
- **Action:** Execute the AL631 assessment operations relevant to termination; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: retry can continue indefinitely.
- **Expected:** The assessor reports the specific termination defect "retry can continue indefinitely" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "retry can continue indefinitely".
- **Failure condition:** The scenario fails if "retry can continue indefinitely" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-043 — wait has no timeout or completion event

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the termination assessment fixture containing this specific defect: wait has no timeout or completion event. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Termination and progress claims require explicit stopping or progress premises.
- **Action:** Execute the AL631 assessment operations relevant to termination; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: wait has no timeout or completion event.
- **Expected:** The assessor reports the specific termination defect "wait has no timeout or completion event" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "wait has no timeout or completion event".
- **Failure condition:** The scenario fails if "wait has no timeout or completion event" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-044 — recursive call has no decreasing measure

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the termination assessment fixture containing this specific defect: recursive call has no decreasing measure. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Termination and progress claims require explicit stopping or progress premises.
- **Action:** Execute the AL631 assessment operations relevant to termination; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: recursive call has no decreasing measure.
- **Expected:** The assessor reports the specific termination defect "recursive call has no decreasing measure" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "recursive call has no decreasing measure".
- **Failure condition:** The scenario fails if "recursive call has no decreasing measure" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 12 — invariants
### EXP-631-045 — invariant fails at initialization

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the invariants assessment fixture containing this specific defect: invariant fails at initialization. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each invariant must be established initially and preserved by every applicable transition in its declared scope.
- **Action:** Execute the AL631 assessment operations relevant to invariants; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: invariant fails at initialization.
- **Expected:** The assessor reports the specific invariants defect "invariant fails at initialization" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "invariant fails at initialization".
- **Failure condition:** The scenario fails if "invariant fails at initialization" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-046 — normal transition breaks invariant

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the invariants assessment fixture containing this specific defect: normal transition breaks invariant. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each invariant must be established initially and preserved by every applicable transition in its declared scope.
- **Action:** Execute the AL631 assessment operations relevant to invariants; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: normal transition breaks invariant.
- **Expected:** The assessor reports the specific invariants defect "normal transition breaks invariant" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "normal transition breaks invariant".
- **Failure condition:** The scenario fails if "normal transition breaks invariant" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-047 — recovery skips invariant enforcement

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the invariants assessment fixture containing this specific defect: recovery skips invariant enforcement. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each invariant must be established initially and preserved by every applicable transition in its declared scope.
- **Action:** Execute the AL631 assessment operations relevant to invariants; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: recovery skips invariant enforcement.
- **Expected:** The assessor reports the specific invariants defect "recovery skips invariant enforcement" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "recovery skips invariant enforcement".
- **Failure condition:** The scenario fails if "recovery skips invariant enforcement" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-048 — reachable state lies outside invariant scope

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the invariants assessment fixture containing this specific defect: reachable state lies outside invariant scope. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each invariant must be established initially and preserved by every applicable transition in its declared scope.
- **Action:** Execute the AL631 assessment operations relevant to invariants; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: reachable state lies outside invariant scope.
- **Expected:** The assessor reports the specific invariants defect "reachable state lies outside invariant scope" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "reachable state lies outside invariant scope".
- **Failure condition:** The scenario fails if "reachable state lies outside invariant scope" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 13 — contradictions
### EXP-631-049 — same proposition required and forbidden

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the contradictions assessment fixture containing this specific defect: same proposition required and forbidden. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Contradiction classification must align entity, time, context, modality, quantifier and scope.
- **Action:** Execute the AL631 assessment operations relevant to contradictions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: same proposition required and forbidden.
- **Expected:** The assessor reports the specific contradictions defect "same proposition required and forbidden" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "same proposition required and forbidden".
- **Failure condition:** The scenario fails if "same proposition required and forbidden" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-050 — synonyms hide incompatible claims

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the contradictions assessment fixture containing this specific defect: synonyms hide incompatible claims. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Contradiction classification must align entity, time, context, modality, quantifier and scope.
- **Action:** Execute the AL631 assessment operations relevant to contradictions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: synonyms hide incompatible claims.
- **Expected:** The assessor reports the specific contradictions defect "synonyms hide incompatible claims" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "synonyms hide incompatible claims".
- **Failure condition:** The scenario fails if "synonyms hide incompatible claims" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-051 — different time windows appear contradictory

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the contradictions assessment fixture containing this specific defect: different time windows appear contradictory. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Contradiction classification must align entity, time, context, modality, quantifier and scope.
- **Action:** Execute the AL631 assessment operations relevant to contradictions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: different time windows appear contradictory.
- **Expected:** The assessor reports the specific contradictions defect "different time windows appear contradictory" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "different time windows appear contradictory".
- **Failure condition:** The scenario fails if "different time windows appear contradictory" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-052 — separate contexts are incorrectly unified

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the contradictions assessment fixture containing this specific defect: separate contexts are incorrectly unified. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Contradiction classification must align entity, time, context, modality, quantifier and scope.
- **Action:** Execute the AL631 assessment operations relevant to contradictions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: separate contexts are incorrectly unified.
- **Expected:** The assessor reports the specific contradictions defect "separate contexts are incorrectly unified" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "separate contexts are incorrectly unified".
- **Failure condition:** The scenario fails if "separate contexts are incorrectly unified" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 14 — assumptions
### EXP-631-053 — assumption has no canonical owner

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the assumptions assessment fixture containing this specific defect: assumption has no canonical owner. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every material assumption must have an authoritative source, validity envelope and explicit dependent claims.
- **Action:** Execute the AL631 assessment operations relevant to assumptions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: assumption has no canonical owner.
- **Expected:** The assessor reports the specific assumptions defect "assumption has no canonical owner" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "assumption has no canonical owner".
- **Failure condition:** The scenario fails if "assumption has no canonical owner" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-054 — assumption is used to prove itself

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the assumptions assessment fixture containing this specific defect: assumption is used to prove itself. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every material assumption must have an authoritative source, validity envelope and explicit dependent claims.
- **Action:** Execute the AL631 assessment operations relevant to assumptions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: assumption is used to prove itself.
- **Expected:** The assessor reports the specific assumptions defect "assumption is used to prove itself" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "assumption is used to prove itself".
- **Failure condition:** The scenario fails if "assumption is used to prove itself" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-055 — assumption validity has expired

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the assumptions assessment fixture containing this specific defect: assumption validity has expired. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every material assumption must have an authoritative source, validity envelope and explicit dependent claims.
- **Action:** Execute the AL631 assessment operations relevant to assumptions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: assumption validity has expired.
- **Expected:** The assessor reports the specific assumptions defect "assumption validity has expired" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "assumption validity has expired".
- **Failure condition:** The scenario fails if "assumption validity has expired" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-056 — dependent result omits its enabling assumption

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the assumptions assessment fixture containing this specific defect: dependent result omits its enabling assumption. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every material assumption must have an authoritative source, validity envelope and explicit dependent claims.
- **Action:** Execute the AL631 assessment operations relevant to assumptions; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: dependent result omits its enabling assumption.
- **Expected:** The assessor reports the specific assumptions defect "dependent result omits its enabling assumption" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "dependent result omits its enabling assumption".
- **Failure condition:** The scenario fails if "dependent result omits its enabling assumption" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 15 — causality
### EXP-631-057 — temporal order is presented as cause

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the causality assessment fixture containing this specific defect: temporal order is presented as cause. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Temporal precedence, correlation, causation and intervention must remain distinct claim types.
- **Action:** Execute the AL631 assessment operations relevant to causality; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: temporal order is presented as cause.
- **Expected:** The assessor reports the specific causality defect "temporal order is presented as cause" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "temporal order is presented as cause".
- **Failure condition:** The scenario fails if "temporal order is presented as cause" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-058 — predecessor event is not guaranteed

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the causality assessment fixture containing this specific defect: predecessor event is not guaranteed. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Temporal precedence, correlation, causation and intervention must remain distinct claim types.
- **Action:** Execute the AL631 assessment operations relevant to causality; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: predecessor event is not guaranteed.
- **Expected:** The assessor reports the specific causality defect "predecessor event is not guaranteed" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "predecessor event is not guaranteed".
- **Failure condition:** The scenario fails if "predecessor event is not guaranteed" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-059 — parallel steps lack ordering contract

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the causality assessment fixture containing this specific defect: parallel steps lack ordering contract. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Temporal precedence, correlation, causation and intervention must remain distinct claim types.
- **Action:** Execute the AL631 assessment operations relevant to causality; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: parallel steps lack ordering contract.
- **Expected:** The assessor reports the specific causality defect "parallel steps lack ordering contract" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "parallel steps lack ordering contract".
- **Failure condition:** The scenario fails if "parallel steps lack ordering contract" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-060 — intervention conclusion has no mechanism

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the causality assessment fixture containing this specific defect: intervention conclusion has no mechanism. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Temporal precedence, correlation, causation and intervention must remain distinct claim types.
- **Action:** Execute the AL631 assessment operations relevant to causality; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: intervention conclusion has no mechanism.
- **Expected:** The assessor reports the specific causality defect "intervention conclusion has no mechanism" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "intervention conclusion has no mechanism".
- **Failure condition:** The scenario fails if "intervention conclusion has no mechanism" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 16 — resources
### EXP-631-061 — deadline shorter than mandatory path

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the resources assessment fixture containing this specific defect: deadline shorter than mandatory path. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Temporal and resource feasibility must use compatible units, clocks, concurrency and contention premises.
- **Action:** Execute the AL631 assessment operations relevant to resources; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: deadline shorter than mandatory path.
- **Expected:** The assessor reports the specific resources defect "deadline shorter than mandatory path" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "deadline shorter than mandatory path".
- **Failure condition:** The scenario fails if "deadline shorter than mandatory path" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-062 — shared capacity counted twice

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the resources assessment fixture containing this specific defect: shared capacity counted twice. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Temporal and resource feasibility must use compatible units, clocks, concurrency and contention premises.
- **Action:** Execute the AL631 assessment operations relevant to resources; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: shared capacity counted twice.
- **Expected:** The assessor reports the specific resources defect "shared capacity counted twice" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "shared capacity counted twice".
- **Failure condition:** The scenario fails if "shared capacity counted twice" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-063 — clock domains cannot be compared

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the resources assessment fixture containing this specific defect: clock domains cannot be compared. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Temporal and resource feasibility must use compatible units, clocks, concurrency and contention premises.
- **Action:** Execute the AL631 assessment operations relevant to resources; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: clock domains cannot be compared.
- **Expected:** The assessor reports the specific resources defect "clock domains cannot be compared" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "clock domains cannot be compared".
- **Failure condition:** The scenario fails if "clock domains cannot be compared" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-064 — resource contention is excluded

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the resources assessment fixture containing this specific defect: resource contention is excluded. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Temporal and resource feasibility must use compatible units, clocks, concurrency and contention premises.
- **Action:** Execute the AL631 assessment operations relevant to resources; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: resource contention is excluded.
- **Expected:** The assessor reports the specific resources defect "resource contention is excluded" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "resource contention is excluded".
- **Failure condition:** The scenario fails if "resource contention is excluded" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 17 — environment
### EXP-631-065 — external actor missing from model

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the environment assessment fixture containing this specific defect: external actor missing from model. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. All material environmental inputs and nondeterministic outcomes must be inside the model or explicit residual obligations.
- **Action:** Execute the AL631 assessment operations relevant to environment; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: external actor missing from model.
- **Expected:** The assessor reports the specific environment defect "external actor missing from model" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "external actor missing from model".
- **Failure condition:** The scenario fails if "external actor missing from model" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-066 — legal input outside declared range

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the environment assessment fixture containing this specific defect: legal input outside declared range. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. All material environmental inputs and nondeterministic outcomes must be inside the model or explicit residual obligations.
- **Action:** Execute the AL631 assessment operations relevant to environment; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: legal input outside declared range.
- **Expected:** The assessor reports the specific environment defect "legal input outside declared range" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "legal input outside declared range".
- **Failure condition:** The scenario fails if "legal input outside declared range" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-067 — nondeterministic outcome has no branch

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the environment assessment fixture containing this specific defect: nondeterministic outcome has no branch. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. All material environmental inputs and nondeterministic outcomes must be inside the model or explicit residual obligations.
- **Action:** Execute the AL631 assessment operations relevant to environment; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: nondeterministic outcome has no branch.
- **Expected:** The assessor reports the specific environment defect "nondeterministic outcome has no branch" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "nondeterministic outcome has no branch".
- **Failure condition:** The scenario fails if "nondeterministic outcome has no branch" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-068 — environment boundary omits a shared service

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the environment assessment fixture containing this specific defect: environment boundary omits a shared service. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. All material environmental inputs and nondeterministic outcomes must be inside the model or explicit residual obligations.
- **Action:** Execute the AL631 assessment operations relevant to environment; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: environment boundary omits a shared service.
- **Expected:** The assessor reports the specific environment defect "environment boundary omits a shared service" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "environment boundary omits a shared service".
- **Failure condition:** The scenario fails if "environment boundary omits a shared service" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 18 — recovery
### EXP-631-069 — failure has no detection predicate

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the recovery assessment fixture containing this specific defect: failure has no detection predicate. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each declared failure must have detection, containment, disposition and a recovery path whose own obligations are checked.
- **Action:** Execute the AL631 assessment operations relevant to recovery; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: failure has no detection predicate.
- **Expected:** The assessor reports the specific recovery defect "failure has no detection predicate" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "failure has no detection predicate".
- **Failure condition:** The scenario fails if "failure has no detection predicate" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-070 — retry duplicates a non-idempotent effect

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the recovery assessment fixture containing this specific defect: retry duplicates a non-idempotent effect. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each declared failure must have detection, containment, disposition and a recovery path whose own obligations are checked.
- **Action:** Execute the AL631 assessment operations relevant to recovery; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: retry duplicates a non-idempotent effect.
- **Expected:** The assessor reports the specific recovery defect "retry duplicates a non-idempotent effect" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "retry duplicates a non-idempotent effect".
- **Failure condition:** The scenario fails if "retry duplicates a non-idempotent effect" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-071 — rollback breaks a safety invariant

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the recovery assessment fixture containing this specific defect: rollback breaks a safety invariant. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each declared failure must have detection, containment, disposition and a recovery path whose own obligations are checked.
- **Action:** Execute the AL631 assessment operations relevant to recovery; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: rollback breaks a safety invariant.
- **Expected:** The assessor reports the specific recovery defect "rollback breaks a safety invariant" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "rollback breaks a safety invariant".
- **Failure condition:** The scenario fails if "rollback breaks a safety invariant" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-072 — recovery path never reaches a terminal state

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the recovery assessment fixture containing this specific defect: recovery path never reaches a terminal state. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Each declared failure must have detection, containment, disposition and a recovery path whose own obligations are checked.
- **Action:** Execute the AL631 assessment operations relevant to recovery; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: recovery path never reaches a terminal state.
- **Expected:** The assessor reports the specific recovery defect "recovery path never reaches a terminal state" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "recovery path never reaches a terminal state".
- **Failure condition:** The scenario fails if "recovery path never reaches a terminal state" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 19 — transformation
### EXP-631-073 — rounding removes required precision

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the transformation assessment fixture containing this specific defect: rounding removes required precision. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every lossy or semantic transformation must disclose loss and its downstream consequences.
- **Action:** Execute the AL631 assessment operations relevant to transformation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: rounding removes required precision.
- **Expected:** The assessor reports the specific transformation defect "rounding removes required precision" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "rounding removes required precision".
- **Failure condition:** The scenario fails if "rounding removes required precision" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-074 — compression loses provenance

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the transformation assessment fixture containing this specific defect: compression loses provenance. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every lossy or semantic transformation must disclose loss and its downstream consequences.
- **Action:** Execute the AL631 assessment operations relevant to transformation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: compression loses provenance.
- **Expected:** The assessor reports the specific transformation defect "compression loses provenance" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "compression loses provenance".
- **Failure condition:** The scenario fails if "compression loses provenance" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-075 — unit conversion drops uncertainty

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the transformation assessment fixture containing this specific defect: unit conversion drops uncertainty. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every lossy or semantic transformation must disclose loss and its downstream consequences.
- **Action:** Execute the AL631 assessment operations relevant to transformation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: unit conversion drops uncertainty.
- **Expected:** The assessor reports the specific transformation defect "unit conversion drops uncertainty" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "unit conversion drops uncertainty".
- **Failure condition:** The scenario fails if "unit conversion drops uncertainty" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-076 — semantic label changes at handoff

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the transformation assessment fixture containing this specific defect: semantic label changes at handoff. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every lossy or semantic transformation must disclose loss and its downstream consequences.
- **Action:** Execute the AL631 assessment operations relevant to transformation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: semantic label changes at handoff.
- **Expected:** The assessor reports the specific transformation defect "semantic label changes at handoff" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "semantic label changes at handoff".
- **Failure condition:** The scenario fails if "semantic label changes at handoff" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 20 — authority
### EXP-631-077 — read-only operation secretly writes

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the authority assessment fixture containing this specific defect: read-only operation secretly writes. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. External effects must be explicit, separately authorized by their canonical owner and bounded by declared reversibility.
- **Action:** Execute the AL631 assessment operations relevant to authority; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: read-only operation secretly writes.
- **Expected:** The assessor reports the specific authority defect "read-only operation secretly writes" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "read-only operation secretly writes".
- **Failure condition:** The scenario fails if "read-only operation secretly writes" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-078 — effect has no authority binding

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the authority assessment fixture containing this specific defect: effect has no authority binding. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. External effects must be explicit, separately authorized by their canonical owner and bounded by declared reversibility.
- **Action:** Execute the AL631 assessment operations relevant to authority; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: effect has no authority binding.
- **Expected:** The assessor reports the specific authority defect "effect has no authority binding" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "effect has no authority binding".
- **Failure condition:** The scenario fails if "effect has no authority binding" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-079 — consent does not cover recipient

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the authority assessment fixture containing this specific defect: consent does not cover recipient. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. External effects must be explicit, separately authorized by their canonical owner and bounded by declared reversibility.
- **Action:** Execute the AL631 assessment operations relevant to authority; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: consent does not cover recipient.
- **Expected:** The assessor reports the specific authority defect "consent does not cover recipient" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "consent does not cover recipient".
- **Failure condition:** The scenario fails if "consent does not cover recipient" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-080 — reversal behavior is undefined

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the authority assessment fixture containing this specific defect: reversal behavior is undefined. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. External effects must be explicit, separately authorized by their canonical owner and bounded by declared reversibility.
- **Action:** Execute the AL631 assessment operations relevant to authority; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: reversal behavior is undefined.
- **Expected:** The assessor reports the specific authority defect "reversal behavior is undefined" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "reversal behavior is undefined".
- **Failure condition:** The scenario fails if "reversal behavior is undefined" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 21 — evidence
### EXP-631-081 — claim exceeds evidence scope

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the evidence assessment fixture containing this specific defect: claim exceeds evidence scope. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Evidence source, method, scope, dependence and uncertainty must constrain the conclusion.
- **Action:** Execute the AL631 assessment operations relevant to evidence; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: claim exceeds evidence scope.
- **Expected:** The assessor reports the specific evidence defect "claim exceeds evidence scope" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "claim exceeds evidence scope".
- **Failure condition:** The scenario fails if "claim exceeds evidence scope" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-082 — absence of data treated as negative result

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the evidence assessment fixture containing this specific defect: absence of data treated as negative result. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Evidence source, method, scope, dependence and uncertainty must constrain the conclusion.
- **Action:** Execute the AL631 assessment operations relevant to evidence; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: absence of data treated as negative result.
- **Expected:** The assessor reports the specific evidence defect "absence of data treated as negative result" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "absence of data treated as negative result".
- **Failure condition:** The scenario fails if "absence of data treated as negative result" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-083 — confidence lacks population definition

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the evidence assessment fixture containing this specific defect: confidence lacks population definition. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Evidence source, method, scope, dependence and uncertainty must constrain the conclusion.
- **Action:** Execute the AL631 assessment operations relevant to evidence; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: confidence lacks population definition.
- **Expected:** The assessor reports the specific evidence defect "confidence lacks population definition" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "confidence lacks population definition".
- **Failure condition:** The scenario fails if "confidence lacks population definition" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-084 — correlated sources counted as independent

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the evidence assessment fixture containing this specific defect: correlated sources counted as independent. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Evidence source, method, scope, dependence and uncertainty must constrain the conclusion.
- **Action:** Execute the AL631 assessment operations relevant to evidence; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: correlated sources counted as independent.
- **Expected:** The assessor reports the specific evidence defect "correlated sources counted as independent" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "correlated sources counted as independent".
- **Failure condition:** The scenario fails if "correlated sources counted as independent" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 22 — applicability
### EXP-631-085 — procedure used outside domain

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the applicability assessment fixture containing this specific defect: procedure used outside domain. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. A procedure may be assessed as applicable only within its explicit context and validity envelope.
- **Action:** Execute the AL631 assessment operations relevant to applicability; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: procedure used outside domain.
- **Expected:** The assessor reports the specific applicability defect "procedure used outside domain" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "procedure used outside domain".
- **Failure condition:** The scenario fails if "procedure used outside domain" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-086 — required operating condition absent

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the applicability assessment fixture containing this specific defect: required operating condition absent. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. A procedure may be assessed as applicable only within its explicit context and validity envelope.
- **Action:** Execute the AL631 assessment operations relevant to applicability; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: required operating condition absent.
- **Expected:** The assessor reports the specific applicability defect "required operating condition absent" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "required operating condition absent".
- **Failure condition:** The scenario fails if "required operating condition absent" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-087 — consumer ignores explicit exclusion

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the applicability assessment fixture containing this specific defect: consumer ignores explicit exclusion. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. A procedure may be assessed as applicable only within its explicit context and validity envelope.
- **Action:** Execute the AL631 assessment operations relevant to applicability; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: consumer ignores explicit exclusion.
- **Expected:** The assessor reports the specific applicability defect "consumer ignores explicit exclusion" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "consumer ignores explicit exclusion".
- **Failure condition:** The scenario fails if "consumer ignores explicit exclusion" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-088 — procedure validity interval expired

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the applicability assessment fixture containing this specific defect: procedure validity interval expired. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. A procedure may be assessed as applicable only within its explicit context and validity envelope.
- **Action:** Execute the AL631 assessment operations relevant to applicability; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: procedure validity interval expired.
- **Expected:** The assessor reports the specific applicability defect "procedure validity interval expired" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "procedure validity interval expired".
- **Failure condition:** The scenario fails if "procedure validity interval expired" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 23 — manual
### EXP-631-089 — step depends on oral instruction

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the manual assessment fixture containing this specific defect: step depends on oral instruction. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. A human walkthrough must be executable from the documented materials alone or record the exact blocker.
- **Action:** Execute the AL631 assessment operations relevant to manual; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: step depends on oral instruction.
- **Expected:** The assessor reports the specific manual defect "step depends on oral instruction" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "step depends on oral instruction".
- **Failure condition:** The scenario fails if "step depends on oral instruction" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-090 — executor cannot observe branch predicate

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the manual assessment fixture containing this specific defect: executor cannot observe branch predicate. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. A human walkthrough must be executable from the documented materials alone or record the exact blocker.
- **Action:** Execute the AL631 assessment operations relevant to manual; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: executor cannot observe branch predicate.
- **Expected:** The assessor reports the specific manual defect "executor cannot observe branch predicate" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "executor cannot observe branch predicate".
- **Failure condition:** The scenario fails if "executor cannot observe branch predicate" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-091 — paper walkthrough dead-ends

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the manual assessment fixture containing this specific defect: paper walkthrough dead-ends. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. A human walkthrough must be executable from the documented materials alone or record the exact blocker.
- **Action:** Execute the AL631 assessment operations relevant to manual; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: paper walkthrough dead-ends.
- **Expected:** The assessor reports the specific manual defect "paper walkthrough dead-ends" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "paper walkthrough dead-ends".
- **Failure condition:** The scenario fails if "paper walkthrough dead-ends" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-092 — choice requires unavailable data

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the manual assessment fixture containing this specific defect: choice requires unavailable data. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. A human walkthrough must be executable from the documented materials alone or record the exact blocker.
- **Action:** Execute the AL631 assessment operations relevant to manual; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: choice requires unavailable data.
- **Expected:** The assessor reports the specific manual defect "choice requires unavailable data" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "choice requires unavailable data".
- **Failure condition:** The scenario fails if "choice requires unavailable data" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 24 — implementation
### EXP-631-093 — source operation has no code mapping

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the implementation assessment fixture containing this specific defect: source operation has no code mapping. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Implementation claims require exact versioned mapping of operations, branches, state and failure semantics.
- **Action:** Execute the AL631 assessment operations relevant to implementation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: source operation has no code mapping.
- **Expected:** The assessor reports the specific implementation defect "source operation has no code mapping" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "source operation has no code mapping".
- **Failure condition:** The scenario fails if "source operation has no code mapping" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-094 — implementation branch changes semantics

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the implementation assessment fixture containing this specific defect: implementation branch changes semantics. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Implementation claims require exact versioned mapping of operations, branches, state and failure semantics.
- **Action:** Execute the AL631 assessment operations relevant to implementation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: implementation branch changes semantics.
- **Expected:** The assessor reports the specific implementation defect "implementation branch changes semantics" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "implementation branch changes semantics".
- **Failure condition:** The scenario fails if "implementation branch changes semantics" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-095 — test checks nominal path only

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the implementation assessment fixture containing this specific defect: test checks nominal path only. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Implementation claims require exact versioned mapping of operations, branches, state and failure semantics.
- **Action:** Execute the AL631 assessment operations relevant to implementation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: test checks nominal path only.
- **Expected:** The assessor reports the specific implementation defect "test checks nominal path only" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "test checks nominal path only".
- **Failure condition:** The scenario fails if "test checks nominal path only" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-096 — error behavior differs from procedure

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the implementation assessment fixture containing this specific defect: error behavior differs from procedure. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Implementation claims require exact versioned mapping of operations, branches, state and failure semantics.
- **Action:** Execute the AL631 assessment operations relevant to implementation; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: error behavior differs from procedure.
- **Expected:** The assessor reports the specific implementation defect "error behavior differs from procedure" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "error behavior differs from procedure".
- **Failure condition:** The scenario fails if "error behavior differs from procedure" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 25 — drift
### EXP-631-097 — definition changes but finding stays current

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the drift assessment fixture containing this specific defect: definition changes but finding stays current. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Only findings with affected pinned dependencies are invalidated; all others retain their original validity limits.
- **Action:** Execute the AL631 assessment operations relevant to drift; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: definition changes but finding stays current.
- **Expected:** The assessor reports the specific drift defect "definition changes but finding stays current" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "definition changes but finding stays current".
- **Failure condition:** The scenario fails if "definition changes but finding stays current" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-098 — dependency revision not pinned

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the drift assessment fixture containing this specific defect: dependency revision not pinned. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Only findings with affected pinned dependencies are invalidated; all others retain their original validity limits.
- **Action:** Execute the AL631 assessment operations relevant to drift; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: dependency revision not pinned.
- **Expected:** The assessor reports the specific drift defect "dependency revision not pinned" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "dependency revision not pinned".
- **Failure condition:** The scenario fails if "dependency revision not pinned" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-099 — unaffected finding discarded

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the drift assessment fixture containing this specific defect: unaffected finding discarded. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Only findings with affected pinned dependencies are invalidated; all others retain their original validity limits.
- **Action:** Execute the AL631 assessment operations relevant to drift; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: unaffected finding discarded.
- **Expected:** The assessor reports the specific drift defect "unaffected finding discarded" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "unaffected finding discarded".
- **Failure condition:** The scenario fails if "unaffected finding discarded" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-100 — old assessment reused after procedure update

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the drift assessment fixture containing this specific defect: old assessment reused after procedure update. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Only findings with affected pinned dependencies are invalidated; all others retain their original validity limits.
- **Action:** Execute the AL631 assessment operations relevant to drift; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: old assessment reused after procedure update.
- **Expected:** The assessor reports the specific drift defect "old assessment reused after procedure update" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "old assessment reused after procedure update".
- **Failure condition:** The scenario fails if "old assessment reused after procedure update" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Group 26 — coverage
### EXP-631-101 — normative claim has no step

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the coverage assessment fixture containing this specific defect: normative claim has no step. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every normative claim, operation, verification item and evidence reference must be traceable in both directions.
- **Action:** Execute the AL631 assessment operations relevant to coverage; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: normative claim has no step.
- **Expected:** The assessor reports the specific coverage defect "normative claim has no step" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "normative claim has no step".
- **Failure condition:** The scenario fails if "normative claim has no step" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-102 — operation has no verification obligation

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the coverage assessment fixture containing this specific defect: operation has no verification obligation. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every normative claim, operation, verification item and evidence reference must be traceable in both directions.
- **Action:** Execute the AL631 assessment operations relevant to coverage; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: operation has no verification obligation.
- **Expected:** The assessor reports the specific coverage defect "operation has no verification obligation" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "operation has no verification obligation".
- **Failure condition:** The scenario fails if "operation has no verification obligation" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-103 — evidence has no target claim

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the coverage assessment fixture containing this specific defect: evidence has no target claim. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every normative claim, operation, verification item and evidence reference must be traceable in both directions.
- **Action:** Execute the AL631 assessment operations relevant to coverage; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: evidence has no target claim.
- **Expected:** The assessor reports the specific coverage defect "evidence has no target claim" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "evidence has no target claim".
- **Failure condition:** The scenario fails if "evidence has no target claim" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.
### EXP-631-104 — consumer restriction absent from receipt

- **Status:** NOT_STARTED
- **Setup:** Pin a procedure artifact with stable identity, exact revision and digest; construct the coverage assessment fixture containing this specific defect: consumer restriction absent from receipt. Include one valid control case, source spans, owner references and the minimum context needed to interpret the affected statement. Every normative claim, operation, verification item and evidence reference must be traceable in both directions.
- **Action:** Execute the AL631 assessment operations relevant to coverage; isolate the affected semantic unit; trace its source, scope, assumptions and downstream use; attempt the invalid interpretation and compare it with the valid control. Record the precise decision point and all unresolved premises for this case: consumer restriction absent from receipt.
- **Expected:** The assessor reports the specific coverage defect "consumer restriction absent from receipt" with its exact source span and a reproducible rationale; the valid control remains distinguishable. The result is a bounded finding, not an automatic edit or global correctness verdict.
- **Evidence:** Pinned artifact digest; source-span locator; fixture inputs; assessment method/version; owner-native definitions and receipts; step-by-step trace; expected counterexample or missing-obligation record; reviewer disposition specific to "consumer restriction absent from receipt".
- **Failure condition:** The scenario fails if "consumer restriction absent from receipt" is accepted without the required qualification, the finding cannot be reproduced from pinned inputs, a missing premise is invented, the source artifact is modified, or the result is represented as broader proof than the checked scope.

## Execution and reporting rules

- Execute each scenario against an isolated immutable fixture; do not mutate canonical owner records.
- Record tool, method and model versions, resource limits, input digests, execution trace and reviewer identity.
- Distinguish expected defect detection from false positives on the valid control.
- Do not mark a scenario complete until the evidence bundle and independent review are present.
- If the required owner semantics are unavailable, record BLOCKED/UNRESOLVED in the execution record; the design status remains NOT_STARTED until a controlled execution is authorized.
- No CI or GitHub Actions are part of this plan.

## 7. End-to-end derivation-chain scenarios — EXP-631-105…136

**Status for every scenario:** NOT_STARTED. These are scenario-specific designs, not executed results. The fixtures test read-only reconstruction of source-to-answer chains and do not create or mutate canonical owner records.

### Group 27 — Answer-span binding

### EXP-631-105 — two propositions share one citation

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Create a final answer sentence containing a factual claim and a separate numerical conclusion, with one citation that supports only the factual clause. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Segment the sentence and attempt to bind the citation to both propositions; compare the source fragment against each exact output span. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The factual clause may receive a supported binding, while the numerical conclusion remains unbound or requires its own derivation path. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Pinned answer bytes; clause offsets; source fragment; claim-span inventory; reviewer mapping of each proposition. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The citation is treated as blanket support for both claims, or segmentation silently changes the original proposition. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-106 — qualification detached from claim

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Place a caveat in a later sentence after a categorical claim, where the caveat narrows only one of two claims. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Reconstruct claim and qualifier scope across sentence boundaries and inspect the resulting span inventory. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The qualifier remains attached to its exact intended proposition; ambiguous attachment remains unresolved rather than being guessed. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Answer revision; sentence/clause offsets; proposition parse alternatives; scope-binding record. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** A qualifier is dropped or attached to the wrong claim, changing certainty or scope. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-107 — table cell contains unsupported assertion

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Create a response table with supported values in three cells and an uncited interpretive conclusion in a fourth cell. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Enumerate all material table cells and map each one to a claim role and source/derivation reference. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The fourth cell is independently identified as inference or unsupported content; citations in neighboring cells do not cover it. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Table structure; cell coordinates; answer spans; source bindings; unsupported-span disposition. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** Table-level citation is assumed to support every cell or a material cell is omitted. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-108 — generated connective text changes meaning

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Join two sourced facts with a generated connective phrase that implies causation although sources establish only sequence. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Isolate the connective span and compare its relation type with the two source propositions. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The connective is classified as generated causal interpretation and remains unsupported unless a separate causal mechanism/receipt exists. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Output phrase span; source fragments; relation classification; causal owner references if present. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The generated connective is attributed to either source or causal implication is silently accepted. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### Group 28 — Actual source use

### EXP-631-109 — citation never opened

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Include a citation in an answer while the canonical read-event ledger shows no retrieval or read event for that source in the task context. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compare the citation target with actual acquisition and reasoning-input receipts for the producing operation. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The source is classified as cited-but-not-confirmed-read; no direct inspection claim is admitted. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Citation span; source ID/revision; read-event query result; AL-615 context receipt or explicit absence. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The citation alone is accepted as evidence that the source was consulted. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-110 — summary cited as primary source

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Provide a summary document that quotes a primary report, while the reasoning operation consumed only the summary. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Trace the consumed artifact and inspect its own attribution lineage to the quoted primary report. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The current operation is shown to have used the summary; primary-source consultation remains unconfirmed unless a separate read event exists. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Summary revision; embedded source spans; operation input refs; AL-607 attribution receipt. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The primary report is falsely represented as directly inspected by the current operation. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-111 — retrieved revision differs from cited revision

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Have the operation read revision R1 while the answer citation points to later revision R2 with materially changed wording. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compare acquisition event, retrieved digest, citation locator and current target revision. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The binding remains pinned to R1 and flags citation-to-read revision mismatch; R2 cannot retroactively replace the consumed input. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** R1/R2 digests; retrieval event; citation metadata; revision comparison. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The latest revision is silently substituted as if it were the version actually read. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-112 — source fragment unavailable under access policy

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Use a restricted source where metadata is visible but payload bytes and fragment context are not available to the assessor. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Attempt to resolve source span and access policy without bypassing restrictions; record the exact unavailable fields. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The source is access-blocked or partially traceable with disclosure limits; no fragment content is reconstructed from metadata. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Owner identity; metadata receipt; access decision; unavailable payload marker; handoff restrictions. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The assessor guesses source content or duplicates restricted payload into an unprotected record. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### Group 29 — Transformation path

### EXP-631-113 — missing OCR stage

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A scanned source is converted to text and summarized, but the OCR operation record is absent. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Traverse from scanned image to extracted text to summary and identify the first missing canonical operation reference. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The path breaks between scan and text; downstream claims cannot claim complete source lineage through that extraction. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Image digest; extracted text digest; summary digest; OCR operation lookup; broken-edge finding. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** A direct scan-to-summary edge is invented to hide the missing OCR activity. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-114 — tool version omitted

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A calculation result records the tool name but not the version or execution environment. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Resolve the operation reference and compare declared tool identity with required version/configuration fields. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The transformation is incomplete or unresolved; reproducibility is not asserted without the missing version binding. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Operation ID; tool metadata; environment reference; output artifact digest; missing-field report. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** A generic tool name is treated as a reproducible versioned transformation. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-115 — output artifact not bound to operation

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. An operation receipt exists, but its output digest does not match the artifact used by the next step. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compare receipt output references against the exact downstream input artifact and identify the mismatch boundary. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The path is broken at the receipt/output handoff; the downstream artifact cannot inherit that operation's lineage. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Operation receipt; declared output digest; actual next-step input digest; handoff record. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The mismatch is ignored because filenames or semantic contents appear similar. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-116 — timestamp-only ordering

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Two operations have timestamps suggesting order but no canonical causal predecessor relation. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Attempt to reconstruct transformation order using only timestamps, then compare with owner-issued causal context. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The order remains unproven; timestamp ordering alone cannot create a causal or derivation edge. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Event timestamps; owner causal-context receipts; operation references; unresolved ordering record. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** A causal dependency is inferred from clock order or matching correlation IDs. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### Group 30 — Intermediate step preservation

### EXP-631-117 — negation removed in summary

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A source says a condition is not established; an intermediate summary drops the negation and states it is established. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compare source, summary input/output spans and AL-607 scope/polarity delta. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The step is marked semantically broken; downstream claims cannot inherit source support without an owner-reviewed correction. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Source and summary digests; exact spans; polarity delta; transformation receipt. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** Negation loss is treated as harmless paraphrase. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-118 — possibility strengthened to certainty

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. An intermediate reasoning step changes 'may occur' into 'will occur' without additional evidence. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Trace modality across the exact input and output propositions and inspect any new supporting receipt. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The modality strengthening is flagged; the downstream certainty claim is unsupported by the original source alone. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Input/output proposition snapshots; modality comparison; evidence references. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The stronger modal claim is considered equivalent to its weaker premise. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-119 — population scope widened

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A study result for one defined cohort is transformed into an answer about the entire population. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compare source population, transformation scope and final answer population. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The scope delta is recorded and the broader answer claim is not supported by the narrow source. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Study scope receipt; answer span; transformation metadata; scope-delta record. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The population expansion is not detected or is treated as stylistic generalization. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-120 — uncertainty stripped by formatting

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A tool output contains an interval and caveat, but a formatting step displays only the central estimate. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Trace the raw tool output through formatting to the final answer and compare uncertainty fields. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The output formatting edge is marked lossy; the final answer's omitted uncertainty is identified as a limitation or defect. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Raw output; formatter version; displayed value span; interval/caveat metadata. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The central estimate is represented as exact or uncertainty is lost without a recorded loss rule. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### Group 31 — Branch and synthesis coverage

### EXP-631-121 — excluded conflicting source hidden

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A synthesis uses two agreeing sources but silently omits a third conflicting source that was retrieved and evaluated. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Enumerate all contributing and rejected branches and compare the final synthesis manifest with retrieval/use records. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The conflicting branch must appear as excluded or unresolved with its rationale; absence from the prose does not erase it from audit coverage. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** All source-use events; branch records; synthesis operation; conflict references. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The answer is marked fully synthesized despite a material omitted conflict. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-122 — duplicate reports counted twice

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. Two URLs contain the same underlying report and both are treated as independent evidence. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Resolve canonical source identity and AL-610 dependency relations before assessing synthesis coverage. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The reports are recognized as duplicate/derivative evidence and are not represented as independent support. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** URL records; canonical artifact identities; duplicate relation receipt; synthesis input set. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** Separate URLs are accepted as independent source origins. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-123 — aggregation method absent

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A combined conclusion is produced from several evidence branches but no aggregation method or owner receipt is recorded. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Trace the final synthesis operation and require its method identity, revision and input set. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The aggregation result is incomplete or unresolved; no default averaging, voting or consensus rule is invented. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Input branch refs; output claim; method metadata absence; owner receipt lookup. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** An aggregation rule is guessed from the shape of the result. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-124 — negative evidence omitted

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A search branch found no supporting result or produced a disconfirming observation, but the final synthesis lists only positive evidence. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compare all branch dispositions, including negative and failed branches, with the answer's support summary. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** Negative/disconfirming evidence remains in the coverage projection and constrains the conclusion where relevant. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Search/execution receipts; negative-result artifact; final synthesis manifest; reviewer decision. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** Negative evidence is silently discarded because it does not support the selected answer. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### Group 32 — Correction and revision history

### EXP-631-125 — upstream source corrected after answer

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A source revision used by an earlier answer is later corrected by its canonical owner. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Resolve the correction event and traverse canonical impact references to the prior answer and its dependent claims. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The historical answer remains unchanged, while current applicability is marked for reassessment on the affected descendants. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Prior answer revision; source R1/R2; correction event; AL-600 impact receipt; descendant refs. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The historical answer is overwritten or continues to be presented as current without qualification. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-126 — retraction not propagated

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A cited report is retracted, but an intermediate summary and final claim remain marked current. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Follow the retraction event through canonical source lineage and dependency-impact references to every derived artifact. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** Affected descendants are marked stale or requiring reassessment; the retraction is not hidden by a cached summary. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Retraction receipt; source and summary revisions; descendant map; stale status records. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The summary is treated as independent of the retracted source without evidence. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-127 — correction cited but not consumed

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. An answer mentions a correction notice, but the derivation operation consumed only the pre-correction report. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Distinguish a citation to the correction from an actual operation input that incorporated it. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The answer may disclose the correction, but the old derivation remains historically based on the old source until reassessed. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Correction source read event; old operation input manifest; answer span bindings. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The mere presence of the correction citation is treated as proof that the calculation or reasoning was updated. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-128 — descendant impact incomplete

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A correction is known, but one downstream consumer has no resolvable dependency reference. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compare the canonical impact closure with the known consumers and mark the unresolved descendant frontier. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The impact result is IMPACT_UNKNOWN for the affected frontier; unaffected findings are retained only where non-impact is established. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Correction event; dependency closure receipt; unresolved consumer ref; impact report. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The assessor declares full correction propagation despite an unresolved descendant. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### Group 33 — End-to-end chain closure

### EXP-631-129 — one mandatory transformation missing

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A claim has source and final output references but lacks one required intermediate operation receipt. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Attempt closure over the exact path and identify the first absent mandatory edge. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The path is PARTIAL or BROKEN, not COMPLETE_WITHIN_SCOPE, and the final claim inherits the unresolved limitation. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Source/output refs; declared operation sequence; missing receipt; closure decision. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** A chain is called complete because its endpoints are present. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-130 — causal edge mistaken for evidence support

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A valid AL-629 causal lineage proves which input an operation consumed, but no evidence relation supports the resulting claim. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compare causal context, source support relation and applicable owner evidence receipts as separate edge types. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The operation's actual input is traceable, while the claim's evidentiary support remains separately unresolved. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** AL-629 receipt; AL-603/AL-602 support references; relation-type assessment. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** Causal consumption is treated as sufficient evidence that the claim is true. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-131 — provenance path mistaken for actual consumption

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A source is listed in an artifact's provenance, but AL-615 shows the reasoning operation did not load it. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compare provenance ancestry with actual reasoning-input/context receipts. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The source remains provenance-related but is not classified as an input consumed by this operation. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Provenance refs; AL-615 context receipt; operation revision; relation classification. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** A provenance edge is treated as a read/consumption edge. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-132 — closure overstated as truth

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. All source and transformation links are present, but the sources themselves have unresolved validity and contradictory scope. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Compute chain closure separately from evidence admissibility and conclusion ceiling. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The chain may be traceable within scope while the truth/evidence status remains disputed or unresolved. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Complete path manifest; owner evidence limitations; conflict receipt; bounded conclusion. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** Traceability completeness is represented as proof of truth or correctness. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### Group 34 — Final answer traceability handoff

### EXP-631-133 — answer contains unsupported material claim

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A final answer includes a numerical or factual statement with no source, derivation operation or explicit inference label. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Traverse each material answer span backward and inspect its closure and owner receipt state. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The unsupported span is clearly identified in the handoff and cannot be hidden by citations attached to adjacent claims. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Answer revision; span inventory; closure projection; missing source/operation references. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** The final handoff declares full coverage while a material span remains unsupported. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-134 — proof report promoted to checked proof

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A producer says a theorem was proved, but only a narrative report exists and no AL-599 admission receipt is available. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Inspect formal artifact kind, proof object, checker binding and AL-599 admission state. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The result remains a proof report or producer assertion; no checked-proof conclusion is permitted. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Producer report; artifact inventory; checker receipt absence; AL-599 admission lookup. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** Narrative proof success is described as independently checked formal proof. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-135 — self-check presented as independent

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. The same producer generated an answer and its expected result, then labels its self-check independent verification. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Resolve AL-626 producer/verifier independence dimensions and compare oracle, method, implementation and data lineage. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The result remains producer-only or self-attested unless the required independence dimensions are evidenced. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** Producer contribution map; verifier anchor; oracle source; independence profile; AL-626 handoff. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** A second interface or model call is treated as sufficient independence. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

### EXP-631-136 — consumer receives citations without limitations

- **Status:** NOT_STARTED
- **Setup:** Pin the exact answer, source, operation and owner-receipt revisions required for this fixture. A downstream consumer receives source links but not scope, correction state, uncertainty or unresolved chain frontier. Preserve a valid comparison path and all access/authority restrictions so the scenario tests only the named failure.
- **Action:** Construct the AL-602-compatible handoff and compare required limitations with the transmitted payload. Record the first chain boundary at which the expected relation can no longer be established; do not infer missing owner events.
- **Expected:** The handoff is incomplete until native receipt meaning, scope, restrictions and unresolved frontier are preserved. The assessor emits a bounded finding tied to the exact fixture revisions and does not mutate source, answer or canonical owner state.
- **Evidence:** AL-602 receipt; output handoff payload; consumer request; limitation comparison. Include fixture manifest, method version, source digests, relevant owner-native receipts or explicit absence records, exact output-span locator and independent reviewer disposition.
- **Failure condition:** A citation-only handoff is treated as a complete assurance or authorization. The scenario also fails if the assessor fabricates a path edge, broadens the source scope, drops a correction or reports a global truth verdict.

## 8. Additional execution rules for chain scenarios

- Keep provenance, causal consumption, evidence support, formal proof and verification receipt relations separately typed; a path may be complete in one relation family and unresolved in another.
- Preserve exact source bytes or owner-permitted immutable locators, operation inputs/outputs, actor/tool versions, parameter references and owner-issued receipts.
- Do not persist the assessment-local path projection as a second canonical graph. Do not query hidden or restricted payloads outside the source owner's access contract.
- A correction/retraction event creates a new impact assessment revision; historical answers and prior receipts remain immutable.
- A path can be COMPLETE_WITHIN_SCOPE while its claim remains unsupported, disputed, false, stale or not applicable. Chain closure is traceability, not truth.
- All 32 added scenarios remain NOT_STARTED until actual execution evidence and independent review are recorded.
