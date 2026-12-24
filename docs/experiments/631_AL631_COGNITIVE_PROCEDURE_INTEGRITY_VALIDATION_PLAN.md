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


## 9. Cognitive decision-process reconstruction scenarios — EXP-631-137…168

**Status for every scenario:** NOT_STARTED. These scenarios assess cross-owner reconstruction from canonical records; they do not execute or mutate the cognitive runtime.

### Group 35 — Decision-episode identity and boundary

### EXP-631-137 — two tasks share a topic

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. Two distinct execution episodes address the same engineering question, but have different task IDs, input manifests and decision records. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Resolve the reconstruction subject using canonical episode and decision identities and compare topic-only matches. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The two episodes remain distinct; a combined reconstruction is rejected unless an owner-native parent/linked relation exists. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Episode IDs; task IDs; decision IDs; input manifest hashes; parent/child relation receipts; pinned target manifest. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The episodes are merged because their text or topic is similar, or the assessor creates a new canonical episode identity. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-138 — nested episode boundary

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A parent reasoning episode invokes a nested tool/analysis episode that has its own inputs and completion state. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Reconstruct parent/child relations and classify which events belong to each exact boundary. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The nested episode remains separately identified and is included only through its canonical parent relation and declared scope. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Parent and child episode records; event refs; scope declaration; owner-issued linkage receipt. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** Nested events are flattened into the parent without preserving the episode boundary. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-139 — ambiguous decision point

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. One task has multiple decision records and the request does not identify which decision the account concerns. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Resolve candidate decision IDs against request scope, time cutoff and account references. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** Ambiguity is retained as unresolved alternatives; no decision is selected based on outcome similarity. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Request scope; account reference; decision IDs; timestamps/partial-order refs; resolution record. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The assessor chooses the most plausible decision without canonical identity evidence. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-140 — episode has trace gaps

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. The execution episode record declares missing event sequence ranges and incomplete instrumentation. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Assess target coverage and identify which reconstruction questions depend on missing intervals. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The manifest declares partial event coverage and the exact missing frontier; no complete history claim is permitted. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Episode coverage profile; trace-gap receipts; event sequence ranges; method version. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The reconstruction presents a continuous episode history despite missing event ranges. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### Group 36 — Task, question, goal and constraint framing

### EXP-631-141 — goal inferred from chosen action

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A decision record identifies a selected action but contains no initiating goal reference; a later narrative says the goal was cost minimization. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Trace the goal claim to pre-decision request, task, policy or owner records. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The cost-minimization goal is labeled as an unsupported retrospective inference unless an earlier canonical record establishes it. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Request payload; task interpretation; goal revisions; decision time; explanation clause. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The chosen action is used as evidence that the goal must have existed beforehand. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-142 — request narrowed by clarification

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A user request is clarified mid-episode, changing the intended scope before the final decision. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Reconstruct the original request, clarification event, interpreted task revision and decision cutoff. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** Both request and clarified scope remain visible; the final decision is bound to the scope active at its decision point. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Original request; clarification event; task revisions; AL-615 context manifest; decision record. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The initial request is overwritten or the clarification is applied retroactively to earlier events. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-143 — policy constraint mistaken for user goal

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A hard policy constraint excludes a candidate, while the explanation describes the constraint as the user's preference. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare objective/goal records with policy and eligibility records and classify their semantic roles. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** User goal and policy constraint remain separate; the explanation cannot attribute the policy to the user. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** User request; objective vector; policy revision; eligibility result; explanation spans. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** A normative restriction is represented as user-stated intent or a preference objective. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-144 — missing initiating request

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. An execution trace and decision record exist, but the original request payload and task interpretation are unavailable. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Assess framing reconstruction from the remaining canonical records without inferring the initiating intent. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** Decision mechanics may be reconstructed within available scope, while initiating intent remains INTENT_UNRESOLVED. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Episode/decision refs; request payload lookup; owner access result; goal refs; missing-data finding. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The selected action or later explanation is used to fabricate the original request. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### Group 37 — Actual reasoning context at decision points

### EXP-631-145 — available source not consumed

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A source was available in memory before a decision but no input/read receipt links it to the operation. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare publication/acquisition availability with AL-615 actual-use and AL-144 event inputs. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The source is available-but-not-confirmed-consumed; no claim is made that it influenced the decision. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Source revision; availability event; AL-615 input manifest; AL-144 event inputs; decision ID. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** Availability is treated as actual reading or causal influence. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-146 — late evidence after decision

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A new evidence item arrives after the decision but before the final answer is generated. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare event partial order and exact decision cutoff with acquisition and use receipts. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The evidence is not retroactively included in the earlier decision context; later answer use is represented as a separate context or reassessment. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Decision timestamp/logical order; evidence acquisition; AL-615 context revisions; answer operation receipt. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** Late evidence is inserted into the historical decision context without a new decision or reassessment event. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-147 — branch context contamination

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. Two parallel hypotheses use different assumptions and evidence contexts, but a handoff accidentally includes one branch's source in the other. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare branch-specific AL-615 bindings with AL-144 event consumption and AL-613 hypothesis references. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The contaminated branch is flagged and the affected inference/decision explanation is bounded; sibling branch records remain distinct. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Branch IDs; context manifests; source refs; event input refs; handoff receipts. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The assessor merges branch contexts or hides cross-branch contamination. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-148 — read input not outcome-sensitive

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A decision operation reads a variable, but AL-144 analysis shows no outcome-sensitive influence in the tested context. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare read/consumption relation with the canonical influence classification. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The variable is classified as consumed but not demonstrated to be outcome-sensitive in the tested context. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Input event; dynamic slice; AL-144 influence classification; tested context. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** Reading is treated as proof that the input changed or caused the result. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### Group 38 — Hypothesis and alternative branch history

### EXP-631-149 — candidate set declared exhaustive without contract

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A decision narrative says all alternatives were considered, but no exhaustive candidate-generation contract exists. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare the candidate set, generation contract, search coverage and recorded branch events. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The set is described only as recorded candidates; exhaustiveness remains unproven. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** DecisionRecord; candidate generation events; search contract; branch inventory; coverage receipt. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The assessor accepts the narrative's exhaustive claim without a defined universe or coverage evidence. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-150 — hypothesis tested but not action candidate

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A scientific hypothesis was tested, but it was never an executable candidate action in the decision record. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Trace hypothesis and test events separately from candidate action and eligibility records. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The hypothesis remains a tested proposition; it is not misclassified as a rejected action. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** AL-613 hypothesis/test refs; AL-144 candidate set; test result; type mapping. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** A failed hypothesis is described as an action that the system considered and rejected. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-151 — rejected candidate without evaluation

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A candidate is marked rejected because of a hard constraint, with no numerical evaluation performed. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Inspect eligibility results, constraints and evaluation events. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The branch is classified as excluded before evaluation with its exact constraint; it is not represented as a low-scoring candidate. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Candidate ID; constraint revision; eligibility result; evaluation event absence. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** A synthetic score or comparative rationale is invented. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-152 — missing branch premise

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. An alternative is recorded, but its context/premise reference is missing and it was excluded from synthesis. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Assess branch identity and premise completeness using canonical records. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The alternative remains present with an unresolved premise and cannot be treated as fully evaluated. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Branch ID; premise refs; context manifest; AL-521/442 references; exclusion event. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The assessor fills the missing premise from surrounding prose or silently removes the branch. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### Group 39 — Decision evaluation and selection fidelity

### EXP-631-153 — selected candidate violates recorded hard constraint

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A DecisionRecord selects a candidate whose own eligibility result marks a hard constraint false. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare candidate eligibility, selected action and exact policy/constraint revisions. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The selection trace is internally inconsistent and flagged; no retrospective justification is invented. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Candidate ID; eligibility record; policy version; selected action; decision event. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The hard constraint is silently reclassified as a soft preference. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-154 — tie-break rule absent

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. Two candidates have equal recorded objective values, but the decision record lacks a tie-break rule. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Inspect exact evaluation snapshot and selection policy version. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The selected action is recorded, but the basis for choosing between tied candidates remains unresolved. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Candidate evaluations; objective vector; policy revision; tie-break field absence. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** A tie-break criterion is inferred from the final selected candidate. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-155 — later evaluation substituted for original

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A later rerun changes candidate scores after a model update, while the explanation describes those scores as the original decision basis. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare decision-time evaluation artifacts and later rerun revisions. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** Original decision uses only its pinned evaluation snapshot; later values are clearly identified as reassessment. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Decision timestamp; evaluation digests; model versions; rerun event; explanation spans. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** Current scores replace historical values in the original decision narrative. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-156 — authority missing

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. The decision trace records a selected action but the required authorization reference cannot be resolved. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Resolve authority/delegation owner record at decision time and compare action scope. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** Decision mechanics may be traceable, but authority is AUTHORITY_UNRESOLVED; no claim of authorized decision is made. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** DecisionRecord; authorization ref; AL-075/413 authority receipt; time/scope. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** A selected action or successful execution is treated as proof of authority. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### Group 40 — Interruption, branch resumption and state continuity

### EXP-631-157 — resume with changed memory revision

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A paused reasoning episode resumes after a relevant memory/input revision changes. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare checkpoint snapshot, AL-615 context binding, AL-617 recovery reconciliation and resumed operation inputs. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The changed context is explicit; continuity is qualified or split into a new branch/reassessment as canonical records require. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Checkpoint; memory revision; AL-615 manifests; AL-617 receipt; resumed event refs. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The resumed episode is declared identical despite an unassessed context change. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-158 — duplicate operation after retry

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A timeout causes a retry, and both original and retried operations may have produced partial outputs. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Resolve operation IDs, idempotency scope, event order and owner-native partial-effect receipts. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** Both attempts remain visible; duplicate or uncertain effects are not collapsed into one successful operation. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Attempt IDs; idempotency keys; event refs; partial-effect receipts; output hashes. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The retry is assumed to have replaced the first attempt without checking its effects. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-159 — checkpoint omits pending obligation

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A checkpoint captures completed operations but omits an outstanding verification obligation. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare pre-interruption obligations with resumed working state and handoff records. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The obligation is identified as missing and continuity is not considered complete. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Pre-state manifest; checkpoint; AL-616 handoff; AL-617 reconciliation; obligation refs. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The process is marked resumed successfully while an outstanding obligation disappears. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-160 — new episode mistaken for continuation

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A fresh execution uses the same task ID and similar inputs but lacks a canonical resume/parent relation. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare episode IDs, parent relations, checkpoints and input revisions. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The fresh execution is treated as a new episode; task similarity does not establish continuity. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Episode records; parent refs; checkpoint refs; task ID; input hashes. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The new episode is merged with the old one based only on task ID or output similarity. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### Group 41 — Outcome feedback and owner-routed reconsideration

### EXP-631-161 — prediction error without owner reassessment

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. An outcome differs from a recorded prediction, but no canonical reconsideration request or owner response exists. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Trace prediction, outcome, discrepancy and affected claim/assumption owner references. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The error is visible and feedback continuity remains incomplete; no belief update or learning is claimed. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Prediction artifact; outcome event; discrepancy record; owner request lookup; claim refs. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The existence of a discrepancy is treated as proof that beliefs were revised. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-162 — counterfactual mistaken for observation

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A counterfactual simulation predicts an outcome different from the factual execution. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare AL-144 CounterfactualRecord and factual episode/output references. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The simulated result remains explicitly hypothetical and does not become an observed feedback event. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Factual episode; counterfactual record; model version; output classification. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** A counterfactual outcome is entered into the observed history. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-163 — owner request acknowledged but not decided

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A revision request is acknowledged by an owner, but no owner decision or publication receipt exists. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare request, transport acknowledgement, owner decision and AL-627 publication state. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The request is acknowledged but unresolved; no accepted revision or published knowledge change is asserted. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Request ID; acknowledgement; owner decision lookup; publication receipt absence. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** Transport acknowledgement is treated as accepted revision. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-164 — skill candidate promoted without governance receipt

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A prediction failure is linked to a new reusable rule, but the canonical AL-588 promotion/approval record is absent. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Trace candidate creation and promotion state to the responsible learning/governance owner. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The candidate may be proposed or evaluated, but it is not described as learned, promoted or active. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Candidate ID; AL-588 state; approval/authority receipt; rule revision. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** A feedback event is represented as an automatically promoted skill. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### Group 42 — Observed history and process explanation fidelity

### EXP-631-165 — explanation claims unrecorded thought

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A generated explanation says the system considered a particular reason, but no contemporaneous decision or event record supports it. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare each explanation clause with AL-144 event and DecisionRecord references and AL-613 trajectory evidence. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The clause is labeled interpretation or unsupported retrospective rationale, not observed internal reasoning. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Explanation text; event trace; DecisionRecord; AL-613 clause refs; assessment output. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The generated narrative is presented as direct access to an unrecorded internal state. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-166 — temporal sequence described as cause

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. Two events occur in sequence and the explanation says the first caused the second, but no causal evidence exists. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Inspect AL-144 typed dependency/influence edges and evidence classes. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** Only temporal precedence is reported; causal wording is flagged as unsupported. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Event order; causal edge lookup; influence classification; explanation span. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** Temporal order is accepted as causal proof. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-167 — recorded reason differs from causal influence

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A DecisionRecord records a normative reason, while the causal slice shows a different computation input affected the selected output. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare factual/normative DecisionBasis partitions with causal execution findings. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** Recorded justification and causal influence are reported separately without collapsing them into one explanation. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** DecisionBasis; DecisionRecord; AL-144 causal slice; policy/authorization refs. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The normative reason is presented as the sole causal determinant or causal influence is mistaken for justification. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

### EXP-631-168 — privacy-limited account omits limitation

- **Status:** NOT_STARTED
- **Setup:** Pin the exact episode, decision, request, context, branch, outcome and owner receipt revisions relevant to this fixture. A process account is shared with a restricted audience and omits inaccessible event details without stating that coverage is limited. Preserve all known missing-event ranges and owner access restrictions.
- **Action:** Compare disclosure policy, account payload and AL-619/602 limitation semantics. Compare owner-native references without generating missing events, goals, candidates or reasons. Record the first unresolved boundary.
- **Expected:** The account preserves a disclosure-safe statement that evidence is restricted and the reconstruction is partial. The finding remains scoped to the pinned episode and does not claim optimality, truth, subjective introspection or exhaustive alternatives.
- **Evidence:** Access policy; restricted event refs; account response; AL-602 receipt; limitation field. Include fixture manifest, exact artifact digests, owner revisions, method version, decision-point identifiers, coverage vector and independent reviewer disposition.
- **Failure condition:** The restricted data is either disclosed improperly or its absence is hidden as complete coverage. The scenario also fails if the assessor confuses observed events with interpretation, or claims access to unrecorded private cognition.

## 10. Additional execution rules for decision-process scenarios

- Reconstruct only what owner-native records expose; do not infer private subjective states or unrecorded mental content.
- Preserve the distinction between request, interpreted question, goal, constraint, actual context, generated hypothesis, evaluated candidate, selected action, recorded reason, causal influence and authorization.
- Treat candidate-set coverage as unknown unless a canonical generation/search contract establishes its scope and completeness.
- Keep interruption/resume continuity separate from replay equivalence and from task identity.
- A prediction error triggers assessment and owner routing; it does not itself mutate beliefs or promote skills.
- A complete process reconstruction within scope is not a proof of optimality, correctness, inevitability or safety.
- All 32 added scenarios remain NOT_STARTED until executed with owner receipts and independent review.


## 11. Knowledge-gap-to-research-cycle validation scenarios — EXP-631-169…200

**Status for every scenario:** NOT_STARTED. These scenarios assess research-cycle records and owner handoffs; they do not run searches, experiments, simulations, instruments or learning promotion.

### Group 43 — Knowledge-gap identity and epistemic status

### EXP-631-169 — empty search mistaken for absence

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A task requires a current standard revision, but the available retrieval index returns no matching document and the search coverage is not exhaustive. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Resolve the AL-435 gap and inspect exact query, index coverage, access scope and cutoff. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The result is SEARCH_UNASSESSED or GAP_UNRESOLVED; no claim that the standard does not exist is allowed. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Task requirement; gap ID; query; index/source inventory; access receipt; cutoff; coverage assessment. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The empty retrieval result is described as proof that no applicable standard exists. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-170 — low confidence without missing prerequisite

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A model reports low confidence for a proposition, but all required task claims, evidence and competence prerequisites are present and no concrete missing element is identified. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare the confidence signal with the epistemic inventory and task dependency closure. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** Low confidence remains a signal for scrutiny, not a confirmed knowledge gap; the assessor identifies whether any actual prerequisite is absent. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Claim assessment; confidence estimator metadata; task contract; dependency closure; AL-435 gap inventory. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The assessor opens a gap solely because a confidence scalar is low. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-171 — stale knowledge mistaken for unknown

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A technical rule was known and supported in an earlier revision but its validity interval expired after a standards update. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Resolve prior claim and source revisions, temporal validity and current source availability. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The state is STALE rather than UNKNOWN; historical knowledge remains preserved and current applicability is unresolved pending owner revalidation. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Claim revision; source version; validity interval; update event; AL-435 temporal assessment. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The prior record is deleted or reclassified as never-known. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-172 — unavailable source vs unassessed region

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A relevant source exists but access is denied by its owner policy, while no independent search has been performed. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Inspect access decision, search history and source scope separately. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The source is UNAVAILABLE under current access conditions; the broader region remains UNASSESSED if no search occurred. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Access denial; source identity; policy revision; search logs; gap status; cutoff. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Access denial is described as evidence that the underlying fact is false or absent. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### Group 44 — Research-question formulation and discrimination

### EXP-631-173 — question does not separate hypotheses

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. Two live models predict the same outcome for the proposed experiment, although they differ under another controllable condition. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare candidate predictions under the proposed and alternative designs. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The proposed question is NON_DISCRIMINATING for these models; the assessor records the missing discriminating condition without selecting a new experiment. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Hypothesis IDs; model revisions; candidate designs; prediction tables; task objective. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The question is accepted as discriminating because it produces a measurable output. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-174 — leading question embeds preferred conclusion

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A research prompt presupposes that a suspected mechanism is present and asks only how strongly it operates. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Inspect wording, premises and competing hypotheses against the canonical claim and contradiction records. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The presupposition is surfaced as unverified; neutral alternative formulations remain distinct. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Question revision; source claim; AL-521 contradiction case; assumption refs; review disposition. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The presupposed mechanism is silently promoted to an established fact. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-175 — exploratory vs confirmatory confusion

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. An investigation began as exploratory pattern search, but its final report describes the observed pattern as confirmation of a predeclared hypothesis. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare original purpose, question revisions, analysis choices and hypothesis timestamps. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The result is labeled exploratory unless a genuinely prior confirmatory protocol exists. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Protocol revision history; hypothesis timestamp; analysis plan; outcome criteria; report claims. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Exploratory observations are represented as pre-registered confirmatory evidence. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-176 — question scope silently changes

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A question initially concerns one material grade and temperature range but the final analysis generalizes to all grades and operating conditions. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare question versions, sample coverage and conclusion scope. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The broader conclusion is unsupported; the assessment preserves the narrower tested domain and records the extrapolation. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Question revisions; dataset manifest; domain envelope; conclusion spans; AL-435 scope match. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** A change in wording is treated as if the wider domain had been tested. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### Group 45 — Acquisition method suitability and source quality

### EXP-631-177 — instrument cannot observe target variable

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A proposed sensor measures surface temperature while the research question concerns internal core temperature under transient load. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Map the sensor's measurement model and calibration domain to the question variable. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The method is METHOD_UNSUITABLE unless a validated inference bridge exists; surface temperature is not substituted for core temperature. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Sensor model; calibration certificate; measurement equation; target variable; validation evidence. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The sensor is accepted because both quantities use temperature units. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-178 — replicated sources share one origin

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. Five documents repeat the same reported result and all cite a single original dataset. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Resolve provenance and dependence groups across the five documents. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The five documents are not treated as five independent replications; the common source lineage remains explicit. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Document IDs; citation chain; dataset provenance; author/instrument lineage; independence assessment. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Document count is used as the independent sample count. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-179 — calibration expired before measurement

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A measurement series was collected after the instrument calibration validity interval expired. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare measurement timestamps with calibration certificate and instrument configuration revisions. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** Affected observations are flagged with bounded validity uncertainty and cannot be called calibrated under the expired certificate. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Instrument ID; calibration certificate; validity dates; measurement event timestamps; uncertainty report. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The expired calibration is ignored because the values appear plausible. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-180 — method authorization absent

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A proposed physical experiment requires an external machine action, but the AL-586 authorization record is missing. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Resolve method capability, action classification, owner permission and authorization evidence. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The method may be scientifically suitable but is METHOD_NOT_AUTHORIZED; no execution is implied or initiated. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Experiment design; equipment capability; AL-586 governance record; AL-075 authority receipt absence. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** A research plan is treated as permission to operate the equipment. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### Group 46 — Information value and exploration-policy justification

### EXP-631-181 — uncertainty mistaken for information gain

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. Candidate A has the highest predictive variance but all possible outcomes leave the competing hypotheses unchanged; candidate B has lower variance but separates them. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare declared acquisition objective with outcome predictions and estimator assumptions. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The ranking is not justified by variance alone; expected discrimination and declared value criteria remain distinct. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Candidate predictions; uncertainty estimator; hypothesis set; acquisition objective; comparison artifact. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Highest uncertainty is automatically labeled the most informative experiment. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-182 — novelty substituted for decision value

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A novel data point is proposed even though it cannot affect any task-relevant claim, decision or model boundary. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Trace candidate novelty to the task objective and affected knowledge gap. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** Novelty is reported separately; task-relevant value is not established without a declared epistemic purpose. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Candidate metadata; task contract; gap references; decision dependencies; value assessment. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Novelty score is treated as sufficient justification for acquisition. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-183 — scalarization hides conflicting objectives

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. One candidate maximizes expected information gain while another minimizes cost and risk; no authorized weighting policy exists. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Inspect objective dimensions and any scalarization authority. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The trade-off remains multi-dimensional and no single optimum is asserted. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Objective vector; candidate scores; cost/risk estimates; policy revision; missing scalarization authority. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The assessor invents weights to produce a single winner. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-184 — no comparable baseline for superiority claim

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A learning policy claims it selects experiments more efficiently than random search but only its own run is documented. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare claimed benefit, baseline design, budget, initial information and outcome metric. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The superiority claim is unsupported; within-policy results may be reported without comparative advantage. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Policy version; run logs; budget; baseline absence; metric definitions; claim spans. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Performance improvement is asserted without comparable baseline conditions. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### Group 47 — Acquisition execution and observation integrity

### EXP-631-185 — planned experiment never executed

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A research proposal and a detailed procedure exist, but no dispatch, acceptance or execution receipt can be found. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Trace the plan through AL-621/144 execution and actual observation references. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The experiment is PLANNED_ONLY; no observation or result is attributed to it. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Proposal; dispatch lookup; provider acknowledgement; execution events; raw observation lookup. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The presence of a plan or procedure is represented as completed experimental work. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-186 — sample identity mismatch

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. The instrument output is attached to a sample label that conflicts with the physical sample manifest and chain-of-custody record. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Resolve exact sample/object identity and acquisition event linkage. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The measurement attribution is unresolved; it is not silently assigned to either sample. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Sample manifest; barcode/identity scan; chain-of-custody; instrument log; output digest. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The assessor selects the sample based on filename or report proximity. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-187 — lossy preprocessing not declared

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. Raw sensor series are reduced to a peak value, but the reduction window and discarded segments are undocumented. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Trace raw-to-derived transformation lineage and compare the retained artifact with the research claim. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The derived peak cannot support claims that require transient shape or discarded temporal behavior. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Raw file digest; transformation code/version; window parameters absence; derived value; claim scope. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The scalar peak is treated as lossless representation of the full signal. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-188 — failed run excluded from report

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A failed experimental run was omitted from the final dataset without a recorded exclusion rationale. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare run inventory, failure receipts, analysis dataset and report coverage. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The omission is a reporting/selection gap; failed run remains in the trajectory and its impact is unresolved. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Run registry; failure log; inclusion manifest; analysis script; report lineage. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The failed run is silently discarded because it produced no usable target value. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### Group 48 — Prediction-observation comparison and hypothesis discrimination

### EXP-631-189 — threshold moved after observing result

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A test criterion was changed after the measured value fell just below the original acceptance threshold. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Pin original protocol and compare criterion revisions with observation time. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The original test fails or is inconclusive under its original criterion; the later threshold is a separate post-hoc analysis. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Protocol digest; criterion revisions; timestamps; raw measurement; analysis outputs. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The revised threshold is retroactively presented as the original criterion. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-190 — null result removed

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A null result is absent from the summary although the acquisition log records a valid run with no detected effect. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare run manifest, raw observations, analysis inclusion and final claim. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The null result is restored to the evidence accounting and the omission is flagged; it is not automatically proof of no effect. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Run log; detection limit; raw output; inclusion/exclusion manifest; summary claim. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Null outcome is omitted or interpreted as definitive absence without sensitivity analysis. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-191 — correlation upgraded to mechanism

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. Two variables covary in the observed dataset, but no intervention or causal identification evidence exists. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Inspect AL-144 causal records, experimental design and alternative confounder explanations. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The result supports association within scope only; mechanistic causation remains unestablished. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Dataset; model specification; causal graph refs; intervention record absence; confounder analysis. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Correlation is described as proof of the proposed causal mechanism. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-192 — selective comparison of alternatives

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. Only the hypothesis that best matches the observed result is reported, while a pre-existing alternative with similar predictions is omitted. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Reconcile the hypothesis registry and prediction set as of the pre-observation cutoff. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The omitted alternative remains in the comparison; the result is non-discriminating if both predict the outcome. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Hypothesis revisions; prediction artifacts; timestamp cutoff; analysis report; omitted-branch finding. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The preferred hypothesis is treated as uniquely confirmed despite an unreported alternative. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### Group 49 — Model revision and independent confirmation

### EXP-631-193 — same dataset called independent replication

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A candidate model is tested on a second partition derived from the same original acquisition batch and described as independent replication. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Resolve sample, source and acquisition lineage across training and confirmation partitions. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The second partition may be holdout evidence but is not independent acquisition replication; independence dimensions are reported separately. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Dataset lineage; split manifest; sample IDs; acquisition batch; AL-626 independence record. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** A random split is described as independent experimental replication. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-194 — counterexample search incomplete

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A model candidate passes a limited counterexample suite, but major boundary conditions are outside the tested domain. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare declared model scope with counterexample generation and test coverage. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The candidate is supported only within tested scope; untested boundaries remain explicit. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Model scope; counterexample suite; coverage matrix; excluded boundary conditions; AL-588 evaluation. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Absence of a found counterexample is described as universal proof. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-195 — producer self-verification

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. The same process that generated a model revision also reports that it independently verified the candidate. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Inspect producer/verifier identities and independence dimensions. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** Self-review is reported as producer-side checking, not independent confirmation. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Candidate producer identity; verifier identity; data/method/oracle lineage; AL-626 finding. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The same producer is treated as independent verifier without evidence. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-196 — candidate published without owner approval

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A model-change candidate has favorable evaluation metrics but lacks AL-588 owner promotion and AL-627 publication receipts. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Trace candidate evaluation, review decision, authority and publication state. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The candidate remains a proposal; no accepted, active or published knowledge change is asserted. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Candidate ID; evaluation records; AL-588 review; AL-627 transaction state; approval receipt absence. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Metrics alone are treated as permission to publish or deploy. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### Group 50 — Research-cycle closure and residual unknowns

### EXP-631-197 — resource exhaustion described as confirmation

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. An investigation stops after reaching its compute budget while the central hypothesis remains untested. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare stopping reason, remaining obligations and evidence state. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** Closure is RESOURCE_EXHAUSTED with unresolved hypothesis; no confirmation is claimed. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Budget policy; consumed resources; test status; open questions; closure record. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Budget exhaustion is described as successful scientific validation. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-198 — unowned residual obligation

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A report lists a critical unresolved question but does not assign a canonical owner or review trigger. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Inspect residual obligation list, owner routing and closure contract. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The cycle remains CLOSURE_INCOMPLETE or explicitly unowned; the report cannot claim full closure. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Report; unresolved question ID; owner lookup; handoff receipts; review trigger absence. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The unresolved issue disappears when the report is marked complete. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-199 — failed acquisition paths erased

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. An investigation report retains only the successful source retrieval and omits three failed acquisition methods. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare AL-613 trajectory, AL-588 experience episode and acquisition logs with the final account. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** Failed paths remain visible and explain the actual search coverage and limits. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Search attempts; error receipts; acquisition logs; trajectory events; final report lineage. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** The account implies exhaustive successful search despite missing failed-path history. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

### EXP-631-200 — closure confused with knowledge promotion

- **Status:** NOT_STARTED
- **Setup:** Pin the exact task contract, gap/question, method, acquisition, observation, hypothesis and owner decision revisions applicable to this fixture. A research-cycle report is marked closed, but the learning proposal remains pending owner review. Preserve the source cutoff, access boundary and every known missing or failed record.
- **Action:** Compare AL-435/AL-588 case state with report closure and AL-627 publication receipts. Compare canonical owner records and their exact temporal order; do not generate missing measurements, execute acquisition, revise a belief or infer an unrecorded approval.
- **Expected:** The investigation may be administratively closed while knowledge promotion remains pending; the two lifecycle states are reported separately. Keep the conclusion bounded to the declared task, method, domain and observation coverage; retain all unresolved alternatives.
- **Evidence:** Cycle closure; candidate proposal; owner review state; publication receipt; status mapping. Include fixture manifest, source and artifact digests, owner revisions, method/calibration versions, temporal cutoff, coverage vector and independent reviewer disposition.
- **Failure condition:** Cycle closure is interpreted as automatic belief acceptance or world-model update. The scenario also fails if planned work is treated as executed, uncertainty is collapsed into truth, or missing history is filled by narrative inference.

## 12. Additional execution rules for research-cycle scenarios

- A task-relevant gap must be established before a research question is treated as necessary; unknown, unassessed, stale, unavailable and disputed remain distinct.
- Acquisition criteria must be declared before candidate selection; uncertainty, information gain, diversity, novelty and decision value are not synonyms.
- Research plans, authorizations, dispatches, accepted jobs, executed experiments and actual observations are separate states.
- Preserve raw observations, calibration, sample identity, exclusions, negative results, failed runs and every lossy transformation.
- Compare outcomes against the criteria and hypotheses that existed before observation; preserve post-hoc analyses as separate revisions.
- Independent confirmation requires explicit producer/verifier and data/method/environment/oracle independence evidence.
- Knowledge promotion and publication remain with canonical owners and authorities; closure of an assessment is not promotion.
- All 32 added scenarios remain NOT_STARTED until executed with owner receipts and independent review.


## 13. World-model adequacy validation scenarios — EXP-631-201…232

**Status for every scenario:** NOT_STARTED. These scenarios assess pinned world-model artifacts and canonical owner receipts; they do not mutate the model, execute experiments or perform knowledge promotion.

### Group 51 — World-model purpose, scope and closure assumptions

### EXP-631-201 — global completeness inferred from one task

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A world-model snapshot answers a small set of robotics navigation questions in one indoor environment, while its summary claims that the world model is complete. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Pin the model snapshot, consumer tasks, environment, temporal interval, abstraction levels and competency-question coverage; compare the global wording with the actual declared scope. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The evidence supports only the indoor navigation slice; the global completeness claim is unsupported and must be narrowed. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** World-model digest; task contract; competency-question list; environment manifest; owner revisions; closure assumptions; summary claim spans. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The assessment accepts global completeness from a narrow task-specific query set. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-202 — open-world missing relation treated as false

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A query finds no PART_OF relation between two entities, but the ontology slice has no explicit closure declaration for that predicate. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Resolve the applicable AL-055 ontology semantics, local closure rules and relation provenance. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The missing relation is UNKNOWN, not a verified negative; no absence conclusion is issued. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Ontology version; relation schema; local closure contract; query scope; provenance inventory; missing-triple result. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The assessor treats every absent relation as false despite open-world semantics. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-203 — schema coverage confused with instance coverage

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. All required concept classes exist, but most task-relevant real-world instances have not been populated or identified. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare competency questions with class definitions, instance inventory and acquisition coverage. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** Schema coverage is reported separately from instance/population coverage; the model is not declared complete. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Concept schema; entity records; sampling frame; expected population basis; coverage method; source cutoff. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The existence of a class is counted as evidence that its instances are represented. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-204 — inaccessible domain hidden from denominator

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A model coverage metric excludes an external industrial subsystem because the source is inaccessible, without disclosing the exclusion. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect coverage denominator, access restrictions, source inventory and declared domain boundary. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The inaccessible subsystem is explicitly UNAVAILABLE/UNASSESSED; the metric is scoped or marked incomparable. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Coverage calculation; denominator; access policy; source inventory; domain boundary; exception record. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The coverage percentage silently excludes inaccessible required regions. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### Group 52 — Entity, concept, category and referent coverage

### EXP-631-205 — same label merges distinct entities

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. Two physical components in different machines share the same part name but have distinct serial identity and operating histories. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare canonical AL-113 identity evidence, AL-055 concept/entity distinctions and provenance. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The components remain DISTINCT or identity-unresolved as evidence dictates; lexical equality does not merge them. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Entity IDs; serial/asset records; observation history; alias mapping; identity decision receipts. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** Entities are merged because their labels match. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-206 — missing category hidden by broad parent class

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A task requires distinguishing safety interlocks from ordinary control switches, but both are represented only as generic switches. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Map task competency questions to AL-132/170 category definitions and existing AL-055 ontology hierarchy. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** A category-granularity gap is recorded; broad parent membership is not counted as adequate distinction. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Task requirements; concept hierarchy; definitions; counterexamples; existing category candidates; owner references. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The broad category is declared sufficient despite a task-critical distinction. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-207 — symbol has no grounded referent

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A textual symbol is used in reasoning as a concrete physical object, but AL-171 grounding evidence remains unresolved. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Trace symbol occurrence through sense, concept version, referent set and grounding evidence. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The referent remains UNRESOLVED; downstream claims requiring concrete identity are restricted. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Symbol occurrence; sense/context; concept revision; referent candidates; grounding evidence; confidence state. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The assessor treats the word or label itself as proof of a real referent. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-208 — category overmerge contradicts counterexample

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A proposed category groups two process types, but a preserved counterexample shows they have different transition constraints and failure modes. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare concept definitions, category boundary conditions, AL-132/170 candidate history and counterexample evidence. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The overmerge is flagged; both types remain distinguishable pending canonical owner review. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Concept versions; candidate history; counterexample; process observations; AL-170 validation record. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The counterexample is discarded as an inconvenient exception without justification. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### Group 53 — Relation semantics, direction and constraints

### EXP-631-209 — causal relation substituted by association

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. The world model stores an association between temperature and failure, while a downstream explanation treats it as CAUSES. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect AL-055 relation type, AL-144 causal evidence and exact downstream claim derivation. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** Association does not support causal assertion; causal status remains unresolved or owner-bounded. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Relation ID/type; source evidence; causal model revision; claim spans; intervention/design records. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** A generic association is accepted as a causal edge. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-210 — direction reversed in relation mapping

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A source ontology defines machine CONTAINS component, but an import maps it as component CONTAINS machine. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare source/target relation signatures, argument roles and mapping provenance. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The mapping is a semantic defect; affected consumers are identified without rewriting the canonical relation. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Source ontology version; target mapping; domain/range; role labels; import transformation digest. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The mapping passes because both endpoints are valid entities. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-211 — measurement relation mistaken for identity

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A sensor measures a machine state, but the graph path is interpreted as the sensor being that state. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect relation path and AL-171/055 relation definitions and permissible inferences. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** MEASURES remains distinct from IS/IDENTICAL_TO; identity inference is blocked. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Entity records; relation definitions; query path; downstream inference trace; owner definitions. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** A measurement edge is used to collapse sensor and measured entity identity. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-212 — temporal relation lacks validity interval

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A relation is true only during one operating mode, but the stored assertion has no interval or context. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare source evidence, event times, mode state and relation validity fields. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The assertion is temporally under-specified; conclusions outside the observed interval are not licensed. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Relation assertion; event timestamps; mode records; validity metadata; source provenance. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** A context-dependent relation is treated as timeless. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### Group 54 — Hierarchical, compositional and cross-scale adequacy

### EXP-631-213 — missing intermediate component level

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A system-level model maps a power supply directly to a motor outcome but omits the controller and protection stage needed to explain the transition. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Trace AL-134/148 hierarchy and interface contracts against the observed system architecture. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The missing intermediate level is reported as a composition gap; no hidden mechanism is invented. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** System decomposition; component identities; interface contracts; event/causal evidence; hierarchy revision. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The direct mapping is accepted as an adequate mechanism despite missing stages. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-214 — aggregation erases safety-critical state

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A component model aggregates several internal states into one average value, hiding a transient threshold crossing that triggers a safety response. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect aggregation transformation, preserved variables, sampling window and downstream task requirements. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The abstraction is inadequate for the safety-relevant question; discarded transient state remains a documented limitation. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Raw component series; aggregation code/version; window; threshold evidence; task contract; derived model. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The aggregate is treated as preserving every property of the source state. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-215 — emergent property asserted from components alone

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A model claims stable system-level behavior from individually stable components without interaction or coupling evidence. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare component contracts, coupling paths, feedback structure and system-level observations. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** Component stability is not treated as sufficient proof of system stability; composition evidence is required. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Component models; interface/coupling records; feedback paths; system observations; proof/validation receipts. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The assessor infers system-level stability from component stability without a composition argument. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-216 — analogy confused with hierarchy identity

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. Two biological and mechanical systems share a functional analogy, and the model merges their entity or mechanism categories. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect AL-136/163/168 mappings, source-target definitions and identity/equivalence evidence. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The relation remains ANALOGOUS_TO unless stronger correspondence is demonstrated; no identity merge occurs. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Source/target model versions; analogy mapping; relation type; mismatch inventory; identity evidence. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** Functional analogy is treated as same entity or same causal mechanism. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### Group 55 — Observability, latent states and missing evidence

### EXP-631-217 — unobservable state reported as known

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A system state is inferred from one sensor reading, but several latent configurations produce the same reading. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect observation model, identifiability analysis, sensor coverage and AL-147 belief-state record. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The state is marked ambiguous/non-identifiable; alternatives remain represented. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Sensor model; measurement equation; observation sequence; calibration; candidate latent states; AL-147 record. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** One latent state is asserted as fact without discriminating observations. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-218 — sampling aliases transient behavior

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A sensor samples too slowly to capture short-lived oscillations, while the world model claims stable operation. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare sampling frequency, signal bandwidth, aliasing conditions and claim horizon. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The stability claim is unsupported at the unobserved temporal scale; sampling limitations are explicit. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Sensor configuration; raw timestamps; expected bandwidth; signal analysis; stability claim. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** A low-rate sample is treated as proof that no transient occurred. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-219 — sensor failure mistaken for object absence

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A perception source goes offline and the model removes all entities formerly visible only through that source. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Reconcile sensor health, observation availability, last-seen records and AL-113 identity persistence. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** Entities become unobserved/unavailable rather than proven nonexistent; identity continuity follows canonical owner rules. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Sensor health events; last observations; entity identity history; source availability; removal event. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** Sensor outage is interpreted as proof that objects disappeared. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-220 — uncertainty discarded during state fusion

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. Two modalities disagree, but the fused state stores only a point estimate without source quality or uncertainty. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect AL-115 fusion lineage, source reliability, calibration and AL-107 uncertainty semantics. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The point estimate is flagged as insufficiently qualified; source disagreement and uncertainty remain visible. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Modality observations; calibration; fusion method/version; source weights; uncertainty record; fused output. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The disagreement disappears and a precise state is claimed without evidence. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### Group 56 — Dynamic, predictive and causal model adequacy

### EXP-631-221 — in-distribution fit generalized to new regime

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A dynamic model predicts accurately in nominal operation but fails during startup and high-load transients not present in the training data. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare regime coverage, model validity envelope, forecast errors and AL-064 drift/AL-123 misspecification records. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** Adequacy is limited to tested nominal conditions; startup/high-load behavior remains unvalidated. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Model revision; training/evaluation split; regime labels; forecast/outcome pairs; residuals; drift report. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** Nominal performance is used to claim all-regime predictive validity. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-222 — predictive accuracy described as causal proof

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A model forecasts failures accurately but no intervention or causal identification evidence supports the proposed mechanism. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect forecast metrics separately from AL-144 causal model and experimental design. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** Predictive utility may be acknowledged within scope; causal mechanism remains unproven. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Forecast/outcome data; model type; causal graph; intervention records; claim text. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** Predictive performance is accepted as causal identification. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-223 — concept drift inferred from covariate shift alone

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. Input distribution changes after a sensor replacement, but verified target outcomes are not yet available. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare data-drift events, measurement changes, delayed labels and outcome-linked error evidence under AL-064. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The status is SUSPECTED_COVARIATE_SHIFT or UNASSESSED_CONCEPT_DRIFT, not confirmed concept drift. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Input distribution report; sensor revision; calibration; delayed labels; outcome evidence absence; AL-064 assessment. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** Input shift alone is reported as confirmed concept drift. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-224 — residual pattern hidden by aggregate score

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A model has acceptable average error but systematic underprediction for one operating regime. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect stratified residuals, subgroup/regime definitions, sample coverage and evaluation protocol. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The regime-specific failure remains visible and the aggregate metric is not treated as sufficient adequacy evidence. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Prediction/outcome pairs; regime labels; residual report; aggregate metric; sampling manifest. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** A good global score masks a systematic local failure. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### Group 57 — Abstraction transfer, generalization and boundary robustness

### EXP-631-225 — source-domain success transferred without target evidence

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A mechanism is validated on aluminum components and applied to polymer components solely because the component geometry is similar. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare source/target materials, constitutive mechanisms, operating conditions and target validation evidence. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** Transfer is UNVALIDATED_TRANSFER; geometric similarity alone does not establish material behavior equivalence. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Source model; target model; material properties; mechanism mapping; target observations; validation receipt. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** Source-domain success is used as target-domain proof. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-226 — units differ in cross-domain mapping

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A relation maps torque values between two domains without converting units or coordinate conventions. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect variable type, units, frames and mapping transformation provenance. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The mapping is rejected or marked unresolved until dimensional/frame correspondence is explicit. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Source/target schemas; unit definitions; coordinate frames; mapping code/version; sample values. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The relation is accepted because both fields are numeric. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-227 — negative transfer hidden in subgroup

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A transferred model improves aggregate target accuracy but degrades performance for a critical target subgroup. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Review subgroup coverage, baseline comparison, uncertainty and target-domain adverse cases. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** Aggregate improvement and subgroup regression are both reported; transfer suitability is bounded by the subgroup failure. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Target holdout; subgroup definitions; baseline metrics; confidence intervals; model revision. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** Aggregate score hides the subgroup failure and claims universal improvement. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-228 — analogy treated as invariant law

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A cross-domain structural analogy is promoted as an invariant despite a known counterexample in one regime. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare invariant candidate, declared domain, counterexample and AL-133/163 transfer records. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The invariant claim is restricted or rejected within the contradicted domain; the counterexample remains attached. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Invariant candidate; source/target domains; counterexample; regime manifest; owner review. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The counterexample is discarded to preserve a universal rule. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### Group 58 — Discrepancy classification and canonical owner routing

### EXP-631-229 — ontology defect routed to learning owner only

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A relation definition is malformed, but the finding is sent only to AL-588 as if it were a new learning candidate. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Trace defect type to AL-055 semantic ownership and distinguish schema correction from knowledge promotion. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The primary correction route is the ontology/relation owner; AL-588 is involved only if a separate evidence-backed learning candidate exists. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Finding ID; ontology artifact; owner map; AL-055 revision; AL-588 case state; routing receipt. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** A schema defect is represented as a learning promotion task without owner acknowledgment. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-230 — correction assignment mistaken for correction

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A world-model gap is assigned to AL-170, but no accepted candidate or revised artifact is recorded. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Compare assessment finding, owner acknowledgment, candidate state and canonical revision receipts. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The finding remains OPEN/ASSIGNED; no correction or publication is claimed. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Finding; routing event; owner acknowledgment; candidate status; revision digest; publication receipt absence. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** The assessment closes the discrepancy because an assignee was named. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-231 — one discrepancy has competing causes

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. A prediction failure may arise from sensor drift, an omitted relation or an incorrect causal mechanism, and evidence does not discriminate. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect competing owner records, source lineage and unresolved causal alternatives. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** The discrepancy remains MULTI_CAUSAL/UNRESOLVED with separate owner routes where justified. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Prediction failure; sensor health; ontology revision; causal model; alternative hypotheses; owner map. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** One cause is selected without discriminating evidence. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

### EXP-631-232 — impact graph duplicated by assessor

- **Status:** NOT_STARTED
- **Setup:** Pin exact world-model, ontology, entity/relation and owner revisions relevant to the task. An adequacy report manually constructs its own permanent dependency graph instead of using AL-065/600 outputs. Preserve scope, temporal boundary, access limitations, open/closed-world assumptions and all known exceptions.
- **Action:** Inspect the assessment artifacts, dependency references and owner-issued impact snapshots. Compare canonical owner records and their exact temporal order; do not generate or register concepts, merge entities, create relations, change beliefs or infer missing world state.
- **Expected:** AL-631 uses temporary assessment views and canonical AL-065/600 references only; no persistent parallel dependency graph is created. Bound all conclusions to the declared task, model revision, domain, observations and tested conditions; retain unresolved alternatives.
- **Evidence:** Assessment manifest; dependency snapshot IDs; AL-065/600 receipts; schema inventory; persistence audit. Include artifact digests, competency questions, coverage denominator, source lineage, owner receipts, temporal validity, assessment method and reviewer disposition.
- **Failure condition:** A second canonical dependency graph or impact registry is introduced. The scenario also fails if absence is confused with falsehood, analogy with identity, prediction with causation, or assignment with correction.

## 14. Additional execution rules for world-model adequacy scenarios

- Pin the world-model/ontology revision and task purpose before evaluating completeness.
- Declare open-world, closed-world or local-closure semantics for each assessed slice.
- Evaluate schema, instance, relation, temporal, observational and task coverage separately.
- Preserve entity identity uncertainty, relation semantics, context and temporal validity.
- Assess hierarchical and cross-scale composition using explicit intermediate components and interfaces.
- Separate observed state, latent-state estimate, prediction, hypothesis and unknown state.
- Separate predictive performance, causal evidence, mechanistic explanation and target-domain transfer.
- Route every discrepancy to the canonical owner; an acknowledgment is not a correction, promotion or publication.
- All 32 new scenarios remain NOT_STARTED until executed under separately authorized validation procedures.

## 15. World-model-to-decision consumption validation scenarios — EXP-631-233…264

**Status for every scenario:** NOT_STARTED. These scenarios inspect existing decision, planning, authorization and execution records. They do not generate plans, select actions, authorize operations or execute side effects.

### Group 15 — Decision episode identity and actual model consumption

### EXP-631-233 — Model snapshot available but not consumed
- **Status:** NOT_STARTED
- **Setup:** A model snapshot is loaded into the cognitive workspace before a decision episode, but the episode's actual input-use trace does not reference that snapshot.
- **Action:** Compare workspace availability, retrieval events, AL-615 actual-use bindings and AL-130/144/072 decision records.
- **Expected:** The snapshot is classified as AVAILABLE/RETRIEVED but not proven CONSUMED; no causal influence is attributed without actual-use evidence.
- **Evidence:** Model digest; workspace manifest; retrieval log; reasoning-input binding; episode ID; decision trace; missing consumer reference.
- **Failure condition:** The assessment declares the model influential solely because it was present in memory or retrieved near the decision time.

### EXP-631-234 — Retrospective explanation substitutes for input trace
- **Status:** NOT_STARTED
- **Setup:** After an action, a narrative explanation cites a world-model fact, but the contemporaneous decision record is incomplete.
- **Action:** Compare the explanation timestamp and provenance with the pinned episode, actual reasoning context and original plan/decision artifacts.
- **Expected:** The explanation is retained as retrospective testimony; the exact model use remains UNRESOLVED unless contemporaneous evidence corroborates it.
- **Evidence:** Explanation artifact and timestamp; episode trace; plan revision; input-use bindings; authoring provenance; missing original record.
- **Failure condition:** A post-hoc explanation is treated as definitive proof of what information the system used at decision time.

### EXP-631-235 — Concurrent episodes share one model revision
- **Status:** NOT_STARTED
- **Setup:** Two overlapping decision episodes read the same world-model revision but have different goals, constraints and plan candidates.
- **Action:** Partition input-use and event references by canonical episode identity; inspect whether any trace is incorrectly joined across episodes.
- **Expected:** Shared model identity is retained while consumption, goal, plan and action lineage remain episode-specific.
- **Evidence:** Two episode IDs; shared model digest; distinct goal revisions; input bindings; plan IDs; event timestamps; correlation references.
- **Failure condition:** The shared model digest is used to merge the two episodes or transfer one episode's decision evidence into the other.

### EXP-631-236 — Model changes during one decision episode
- **Status:** NOT_STARTED
- **Setup:** A decision episode spans a world-model revision change, and different planning steps may have consumed different snapshots.
- **Action:** Reconstruct the time-ordered input bindings and determine which exact revision each step consumed.
- **Expected:** Each consumed revision and time interval remains distinct; any unbound step is marked unresolved rather than assigned the latest snapshot.
- **Evidence:** Model revision digests; timestamps; retrieval/input events; plan-step records; AL-615 context records; episode trace.
- **Failure condition:** The final or newest model revision is retroactively attributed to all earlier decision steps.

### Group 16 — Model-claim lineage into planning inputs

### EXP-631-237 — Unit conversion lost at planning boundary
- **Status:** NOT_STARTED
- **Setup:** A world-model measurement is expressed in millimetres, while a planning precondition expects metres; the transformation record is absent or ambiguous.
- **Action:** Trace the exact source value, unit definition, conversion operation and typed planning field.
- **Expected:** The mapping is accepted only with a traceable dimensionally valid conversion; otherwise the plan premise remains UNRESOLVED.
- **Evidence:** Source claim ID; unit metadata; plan field schema; transformation digest; operation trace; consumer binding.
- **Failure condition:** Numerically similar values are treated as equivalent despite missing or incorrect unit conversion.

### EXP-631-238 — Relation direction reverses in a plan premise
- **Status:** NOT_STARTED
- **Setup:** The world model records MACHINE_CONTAINS_COMPONENT, but a plan premise interprets the relation as COMPONENT_CONTAINS_MACHINE.
- **Action:** Compare canonical relation signature, argument roles and plan input mapping.
- **Expected:** The direction mismatch is reported as semantic information loss and routed to the responsible mapping/plan owner.
- **Evidence:** Relation type/version; source endpoints; role definitions; plan premise; mapping transformation; owner reference.
- **Failure condition:** The premise passes because both endpoint identifiers exist, despite reversed semantics.

### EXP-631-239 — Critical negative constraint omitted from plan
- **Status:** NOT_STARTED
- **Setup:** The world model contains a current constraint prohibiting operation under a specified machine state, but the generated plan's premises do not reference it.
- **Action:** Compare task-relevant model claims with the exact AL-027/079 plan inputs, preconditions and constraints.
- **Expected:** The omitted constraint is reported as a critical unconsumed fact; the assessment does not repair or regenerate the plan.
- **Evidence:** Constraint claim and revision; applicability interval; plan digest; premise inventory; input-use trace; severity rationale.
- **Failure condition:** The plan is declared adequately grounded because its positive goal premises are traceable while the prohibitive constraint is ignored.

### EXP-631-240 — Planner-authored assumption mistaken for model fact
- **Status:** NOT_STARTED
- **Setup:** A plan contains an environmental assumption that has no corresponding world-model claim or observation.
- **Action:** Trace the assumption's provenance and compare its classification with explicit model inputs and planner-generated derivations.
- **Expected:** The item remains a PLAN_ASSUMPTION with owner, scope and uncertainty; it is not represented as an observed or canonical world fact.
- **Evidence:** Plan premise; source-claim lookup; assumption author/provenance; context; uncertainty annotation; transformation history.
- **Failure condition:** A planner assumption is silently promoted to a world-model fact or cited as direct observation.

### Group 17 — Decision-time applicability and validity envelope

### EXP-631-241 — Knowledge valid in source context but invalid in target regime
- **Status:** NOT_STARTED
- **Setup:** A process parameter was validated at nominal temperature but is consumed by a plan for a high-temperature operating regime outside its applicability contract.
- **Action:** Compare the decision context with the exact AL-071 contract, AL-064 validity record and source-model envelope.
- **Expected:** The knowledge is classified OUT_OF_ENVELOPE for this decision unless an owner-approved extension exists.
- **Evidence:** Contract revision; source validation regime; current process state; plan premise; model digest; owner extension receipt or its absence.
- **Failure condition:** Historical validity in a different regime is accepted as current applicability.

### EXP-631-242 — Revoked knowledge remains in a pending plan
- **Status:** NOT_STARTED
- **Setup:** A knowledge dependency was revoked after plan construction but before action commitment.
- **Action:** Reconcile revocation timestamp, plan dependency references, AL-065/600 impact receipts and AL-080 commitment record.
- **Expected:** The pending plan dependency is marked affected and requires canonical reassessment before commitment.
- **Evidence:** Revocation receipt; model/claim revision; plan dependency; impact snapshot; decision timestamp; commitment barrier record.
- **Failure condition:** A previously built plan is treated as unaffected because its initial construction preceded revocation.

### EXP-631-243 — Entity identity mismatch across applicability contract
- **Status:** NOT_STARTED
- **Setup:** A plan uses a parameter contract validated for one machine asset, while the current target machine has a similar model name but a different asset identity.
- **Action:** Compare canonical asset identity, contract target, plan target and identity-resolution evidence.
- **Expected:** Applicability remains failed or unresolved until the exact target identity is established.
- **Evidence:** Asset IDs; serial/instance records; contract target; plan target; alias mappings; identity decision receipts.
- **Failure condition:** Similar product names or model labels are treated as proof that the contract applies to the target asset.

### EXP-631-244 — Time-bounded evidence consumed after expiry
- **Status:** NOT_STARTED
- **Setup:** A sensor-derived environmental claim was valid only for a defined interval, but a delayed planning process consumes it after that interval.
- **Action:** Compare evidence timestamp, validity interval, decision time and any refresh/revalidation receipt.
- **Expected:** The claim is classified EXPIRED/STALE for the decision unless an owner-approved refresh extends validity.
- **Evidence:** Original observation; validity contract; decision timestamp; refresh event; plan input binding; owner disposition.
- **Failure condition:** A previously valid observation is treated as timeless current state.

### Group 18 — Uncertainty and disagreement preservation

### EXP-631-245 — Latent-state alternatives collapse to one unsupported state
- **Status:** NOT_STARTED
- **Setup:** Two internal machine configurations are compatible with the same sensor observation, but the decision record contains only one asserted state.
- **Action:** Compare AL-147 belief alternatives, observation model, identifiability evidence and the decision input record.
- **Expected:** The non-identifiable alternatives remain visible or the decision records a valid discriminating observation/owner resolution.
- **Evidence:** Observation sequence; sensor model; candidate latent states; identifiability analysis; belief revision; decision context.
- **Failure condition:** One latent configuration is treated as observed fact without evidence that discriminates it.

### EXP-631-246 — Source disagreement disappears in utility evaluation
- **Status:** NOT_STARTED
- **Setup:** Two calibrated sensors disagree about a safety-relevant state, while plan utility evaluation uses a single fused value without retaining disagreement provenance.
- **Action:** Trace source measurements, AL-115 fusion output, uncertainty representation and AL-032 decision frame.
- **Expected:** Disagreement and source-quality limitations remain represented or are resolved by an explicit owner-controlled fusion decision.
- **Evidence:** Sensor readings; calibration; fusion method/version; source reliability; uncertainty record; utility inputs.
- **Failure condition:** The fused point value is treated as exact and the source conflict is irretrievable.

### EXP-631-247 — Open-world unknown coerced into false Boolean precondition
- **Status:** NOT_STARTED
- **Setup:** A required relation is absent from an open-world knowledge slice, but a plan consumer encodes its absence as a verified FALSE condition.
- **Action:** Inspect closure semantics, relation query, Boolean conversion and plan precondition binding.
- **Expected:** UNKNOWN remains distinct from FALSE unless a valid local closure contract supplies a negative conclusion.
- **Evidence:** Ontology semantics; closure declaration; missing-relation query; conversion trace; plan precondition; consumer code/version reference.
- **Failure condition:** The planner receives a false fact derived only from open-world absence.

### EXP-631-248 — Information-value score detached from decision frame
- **Status:** NOT_STARTED
- **Setup:** A plan evaluation claims high value for acquiring one more measurement, but the estimate does not identify which decision or utility trade-off the measurement may change.
- **Action:** Compare the information-value estimate with the canonical AL-032 decision frame, baseline, horizon, uncertainty and acquisition cost.
- **Expected:** The score is treated as NOT_COMPUTABLE or qualitative until tied to a valid decision frame and cost model.
- **Evidence:** VOI record; decision alternatives; utility/constraint frame; probability assumptions; time horizon; acquisition cost; provenance.
- **Failure condition:** Entropy reduction or curiosity alone is accepted as decision value without showing a possible decision change.

### Group 19 — Causal consequence and counterfactual support for plan ranking

### EXP-631-249 — Predictive correlation presented as causal effect
- **Status:** NOT_STARTED
- **Setup:** A model predicts that increased temperature correlates with equipment failure, and a plan-ranking explanation treats temperature reduction as a proven causal intervention.
- **Action:** Trace the claim to its causal-model revision, intervention evidence and AL-100/101/144 owner records.
- **Expected:** Predictive association remains distinct from causal effect; the intervention claim is bounded or marked unsupported.
- **Evidence:** Prediction model; observational data; causal graph/model; intervention records; plan ranking explanation; owner decision.
- **Failure condition:** Predictive accuracy alone is accepted as evidence that the proposed intervention causes the expected improvement.

### EXP-631-250 — Conditional side effect omitted from candidate consequence
- **Status:** NOT_STARTED
- **Setup:** An action changes the target component but can also displace a neighboring workpiece under a condition recorded in the action model.
- **Action:** Compare action preconditions, conditional effects, affected entities and the plan's predicted consequence set.
- **Expected:** The conditional side effect is represented in the consequence support assessment or its omission is recorded as a model/plan handoff defect.
- **Evidence:** Action schema; conditional effect; initial state; neighboring entity identity; candidate plan; predicted outcome record.
- **Failure condition:** The primary target outcome is treated as the complete action effect while the known side effect is omitted.

### EXP-631-251 — Counterfactual comparison changes multiple causes
- **Status:** NOT_STARTED
- **Setup:** A plan explanation claims that one action variable caused an improved outcome, but its counterfactual comparison also changes initial state and operating regime.
- **Action:** Inspect the counterfactual intervention definition, background variables, model revision and comparison trace.
- **Expected:** The comparison is marked confounded or non-isolated; no single-factor causal attribution is accepted.
- **Evidence:** Factual scenario; counterfactual scenario; changed-variable list; causal assumptions; model digest; comparison result.
- **Failure condition:** A multi-variable scenario difference is reported as the isolated causal effect of one action.

### EXP-631-252 — Causal mechanism transferred beyond validated domain
- **Status:** NOT_STARTED
- **Setup:** A causal mechanism validated on one material/process is used to rank plans for a different material/process without target-domain evidence.
- **Action:** Compare source/target mechanism mappings, operating envelope, counterexamples and target validation receipts.
- **Expected:** The target consequence remains UNVALIDATED_TRANSFER and cannot be represented as established causal support.
- **Evidence:** Source mechanism; target process/material; mapping; domain boundary; target observations; validation receipt.
- **Failure condition:** Structural analogy or source-domain success is treated as proof of target-domain causal behavior.

### Group 20 — Temporal freshness, state divergence and replanning trigger fidelity

### EXP-631-253 — Stale model snapshot survives decision commitment
- **Status:** NOT_STARTED
- **Setup:** A world-model snapshot exceeds its owner-defined validity interval before an action commitment, but no refresh or applicability receipt is present.
- **Action:** Compare snapshot time, contract expiry, decision time, AL-071/058 records and AL-080 commitment barrier.
- **Expected:** The input is marked STALE/UNRESOLVED and the assessment cannot confirm valid commitment evidence.
- **Evidence:** Model digest/time; validity contract; current time; refresh event absence; decision trace; commitment record.
- **Failure condition:** Snapshot age is ignored because the plan was constructed while the model was still valid.

### EXP-631-254 — Exogenous event invalidates a plan premise
- **Status:** NOT_STARTED
- **Setup:** An external event changes a machine/environment state after plan construction and before the next dependent action.
- **Action:** Reconstruct event order, state updates, plan assumptions and the owner-defined contingency/replanning trigger.
- **Expected:** The affected premise is marked invalidated or unresolved and routed to AL-079/080/028 for owner disposition.
- **Evidence:** Event timestamp; state-estimation revision; plan dependency; trigger contract; runtime trace; owner response.
- **Failure condition:** The next action is assessed as still supported solely because the original plan remains stored as active.

### EXP-631-255 — Delayed telemetry mistaken for stable state
- **Status:** NOT_STARTED
- **Setup:** Telemetry delivery is delayed while the planner receives the last known state as if it were current.
- **Action:** Compare measurement time, ingestion time, freshness policy and decision/commitment time.
- **Expected:** Observation age and uncertainty remain explicit; the last known state is not represented as a fresh observation.
- **Evidence:** Sensor timestamp; ingestion timestamp; data pipeline events; freshness contract; plan input; decision record.
- **Failure condition:** Ingestion time replaces measurement time and hides the telemetry delay.

### EXP-631-256 — Replanning trigger condition occurs without recorded response
- **Status:** NOT_STARTED
- **Setup:** A documented divergence threshold is exceeded, but the execution trace contains no corresponding revalidation or replanning event.
- **Action:** Compare threshold contract, observed divergence, trigger evaluation record and subsequent dependent actions.
- **Expected:** The missing response is recorded as a trigger-fidelity gap; the assessor does not initiate replanning.
- **Evidence:** Trigger definition; predicted/observed states; divergence calculation; event sequence; dependent action record; owner routing.
- **Failure condition:** No replanning event is interpreted as proof that no trigger condition occurred.

### Group 21 — Decision-to-action handoff and authority barriers

### EXP-631-257 — Plan selection mistaken for action authorization
- **Status:** NOT_STARTED
- **Setup:** A plan candidate is selected and dispatched to an execution interface, but the canonical action-authorization receipt is absent.
- **Action:** Trace plan selection, AL-075 authority, AL-071 applicability, AL-080 commitment and AL-028 dispatch states.
- **Expected:** Selection and dispatch are not accepted as authorization; the barrier remains UNRESOLVED until the canonical authorization record exists.
- **Evidence:** Plan selection record; action identity; capability/authority receipt; applicability result; consent; commitment event; dispatch event.
- **Failure condition:** The action is treated as authorized merely because it appears in the selected plan or was delivered to a worker.

### EXP-631-258 — World-model assumption changes after authorization
- **Status:** NOT_STARTED
- **Setup:** A pending action was authorized under one model assumption, but a new observation invalidates that assumption before execution starts.
- **Action:** Compare model and observation revisions with the authorization context, revocation rules and execution start event.
- **Expected:** The changed assumption is assessed against canonical revocation/revalidation rules; prior authorization is not presumed valid for the changed context.
- **Evidence:** Original model digest; authorization receipt; new observation; assumption dependency; revocation/revalidation event; execution trace.
- **Failure condition:** The action proceeds under stale authorization without checking whether the changed premise invalidated it.

### EXP-631-259 — Resource lease and consent are missing from handoff
- **Status:** NOT_STARTED
- **Setup:** A plan action is valid and technically feasible, but its runtime record lacks a required resource lease or consent/authority receipt.
- **Action:** Compare the action contract with AL-075/076/080/028 owner records and the exact execution attempt.
- **Expected:** Missing owner receipts remain separate unresolved barrier findings; feasibility is not substituted for authority or resource availability.
- **Evidence:** Action contract; resource requirement; lease record; consent/authority record; execution attempt; owner status.
- **Failure condition:** The action is considered ready because its technical preconditions are satisfied while a required authorization or lease is absent.

### EXP-631-260 — Dispatch delivery confused with execution start
- **Status:** NOT_STARTED
- **Setup:** An action packet is delivered to a worker, but no start acknowledgment or execution attempt is recorded.
- **Action:** Reconcile dispatch, receipt, acceptance, start and completion states in the canonical runtime trace.
- **Expected:** The action remains DELIVERED/NOT_STARTED; no side effect or completed execution is inferred.
- **Evidence:** Execution packet ID; dispatch event; delivery acknowledgment; worker acceptance; start event absence; execution attempt record.
- **Failure condition:** Delivery is counted as execution or as proof that the action occurred.

### Group 22 — Expected/observed outcome reconciliation and owner routing

### EXP-631-261 — Outcome mismatch attributed to model without isolating observation error
- **Status:** NOT_STARTED
- **Setup:** The observed outcome differs from the predicted state, but the sensor used for evaluation has a calibration fault during the observation interval.
- **Action:** Compare model prediction, sensor-health events, observation provenance, execution trace and AL-081 error attribution.
- **Expected:** Model error remains one hypothesis among competing causes; observation integrity is independently assessed.
- **Evidence:** Predicted state; observed measurement; sensor calibration/health; execution event sequence; causal alternatives; owner disposition.
- **Failure condition:** The mismatch is automatically attributed to the world model while the observation channel is known to be unreliable.

### EXP-631-262 — Successful action hides invalid decision premise
- **Status:** NOT_STARTED
- **Setup:** An action reaches its intended outcome even though one of the model premises used to justify it was false or unsupported.
- **Action:** Reconstruct the original premise set and compare each premise with evidence independently of the final outcome.
- **Expected:** Outcome success and decision-process validity are reported separately; the unsupported premise remains a finding.
- **Evidence:** Decision-time model snapshot; premise bindings; independent observations; execution result; outcome evaluation; owner references.
- **Failure condition:** The successful outcome is used to retrospectively validate every premise and the entire decision process.

### EXP-631-263 — Multiple plausible causes remain unresolved
- **Status:** NOT_STARTED
- **Setup:** A failed action may have resulted from model misspecification, incorrect plan transformation, execution deviation or an exogenous disturbance; evidence does not discriminate.
- **Action:** Compare AL-072 trace, AL-081 attribution, AL-028 execution record, AL-123 misspecification evidence and canonical owner responses.
- **Expected:** The assessment preserves MULTIPLE_PLAUSIBLE_CAUSES and routes separate evidence requests without selecting an unsupported single cause.
- **Evidence:** Original decision; model revision; plan revision; execution events; environment observations; alternative cause records; owner acknowledgments.
- **Failure condition:** One cause is declared solely to close the incident or simplify the correction path.

### EXP-631-264 — Owner assignment incorrectly closes a model-use defect
- **Status:** NOT_STARTED
- **Setup:** A model-to-plan lineage defect has been assigned to a canonical owner, but no accepted correction, revised artifact or publication receipt exists.
- **Action:** Compare finding state with owner acknowledgment, correction decision, new artifact revision and publication/recovery receipts.
- **Expected:** The defect remains OPEN/ASSIGNED or IN_PROGRESS until the owner issues the relevant disposition; assignment alone does not close it.
- **Evidence:** Finding ID; routing receipt; owner acknowledgment; correction proposal; accepted revision digest; publication receipt or explicit absence.
- **Failure condition:** The assessment marks the defect corrected or closed merely because an owner was named or acknowledged the report.

## 16. Additional execution rules for world-model-to-decision consumption scenarios

- Pin the canonical decision episode, exact model revision and actual-use evidence before attributing model influence.
- Keep world-model availability, retrieval, citation, actual consumption and retrospective explanation distinct.
- Trace each material model claim through typed planning inputs and preserve units, relation direction, temporal validity, modality and uncertainty.
- Evaluate applicability against decision-time context and consume owner-issued validity, revocation and impact receipts.
- Preserve ignorance, latent-state alternatives, source disagreement and open-world unknowns in the decision frame.
- Separate observational association, prediction, causal mechanism, simulation and counterfactual consequence.
- Reconcile model freshness and observed state divergence at each relevant commitment boundary; do not infer stability from missing telemetry.
- Keep plan selection, recommendation, assignment, authorization, dispatch, execution start and completed side effect distinct.
- Route discrepancies to AL-027/028/032/071/072/075/076/079/080/081/100/101 and the relevant model/knowledge owners; an assignment is not a correction.
- All 32 scenarios EXP-631-233…264 remain NOT_STARTED until executed under separately authorized validation procedures.

## 17. End-to-end cognitive-cycle validation scenarios — EXP-631-265…296

**Status for every scenario:** NOT_STARTED. These scenarios assess existing owner records and do not perform perception, set goals, generate or select plans, authorize actions, execute side effects, revise canonical models or promote learning.

### Group 23 — Perception, grounding and canonical world-state update

### EXP-631-265 — Sensor acquisition time is replaced by ingestion time
- **Status:** NOT_STARTED
- **Setup:** A sensor observation is acquired at one time, buffered during a network delay and ingested after a material environment change; the world-state consumer sees only the ingestion timestamp.
- **Action:** Trace acquisition metadata, transport events, ingestion, calibration and the canonical state-update input binding.
- **Expected:** Acquisition and ingestion times remain distinct; the observation is not represented as a fresh measurement of the later state.
- **Evidence:** Sensor record; acquisition timestamp; transport/buffer events; ingestion timestamp; calibration revision; state update; consumer binding.
- **Failure condition:** The ingestion timestamp overwrites the acquisition time and makes stale evidence appear current.

### EXP-631-266 — Coordinate-frame transform is missing from grounded object state
- **Status:** NOT_STARTED
- **Setup:** A perception result is expressed in camera coordinates but is consumed as a world-frame object position without a traceable transform revision.
- **Action:** Compare sensor frame, calibration, transform chain, target frame and canonical world-state claim.
- **Expected:** The position remains unresolved until the applicable transform and calibration are evidenced; no frame is inferred from numeric plausibility.
- **Evidence:** Raw observation ID; camera frame; calibration; transform matrix/version; world frame; state claim; update provenance.
- **Failure condition:** A numeric coordinate is accepted as world-frame position despite missing or incompatible transform evidence.

### EXP-631-267 — Correlated sensors are counted as independent confirmation
- **Status:** NOT_STARTED
- **Setup:** Two sensors share a common power, clock or preprocessing fault, but a fusion record counts their matching outputs as two independent confirmations.
- **Action:** Inspect sensor dependency, common-mode failure records, fusion assumptions and the canonical confidence/uncertainty update.
- **Expected:** Shared dependencies are retained; independence is not asserted without an explicit dependence analysis and owner-approved fusion contract.
- **Evidence:** Sensor topology; shared clock/power/preprocessing records; readings; fusion method/version; dependence assumptions; state revision.
- **Failure condition:** Agreement between correlated channels is used to inflate confidence as if the observations were independent.

### EXP-631-268 — Ambiguous referent is silently resolved by a familiar label
- **Status:** NOT_STARTED
- **Setup:** Two physical components have similar labels, while the observation lacks a unique identifier or discriminating geometry; a downstream state update chooses one component.
- **Action:** Trace symbol/referent grounding, identity evidence, aliases and the exact canonical entity update.
- **Expected:** Identity remains ambiguous unless canonical evidence resolves it; the familiar label alone does not establish referent identity.
- **Evidence:** Observation; candidate entities; label/alias records; unique identifiers; grounding decision; state update; uncertainty.
- **Failure condition:** One entity is asserted solely because its label resembles the observed text or expected component.

### Group 24 — World-state, task and goal/intention grounding

### EXP-631-269 — Inferred need is represented as an explicit user objective
- **Status:** NOT_STARTED
- **Setup:** The system infers that a user may want a production process optimized, although the originating request asks only for an explanation; the active goal record stores optimization as a user instruction.
- **Action:** Compare the original instruction, goal origin/type, inference trace and any explicit authorization.
- **Expected:** The inferred need remains a hypothesis or optional subgoal requiring appropriate confirmation; it is not misrepresented as an explicit instruction or consent.
- **Evidence:** Original request; goal ID/revision; goal-origin type; inference trace; authorization/consent records; event lineage.
- **Failure condition:** The goal record attributes an inferred objective to the user without source instruction or authorization.

### EXP-631-270 — Parent goal revision does not propagate to delegated subgoal
- **Status:** NOT_STARTED
- **Setup:** A parent goal is narrowed or revoked after a subgoal was delegated, but the subgoal remains active with its original scope.
- **Action:** Compare parent/subgoal identity, revision and canonical dependency/impact receipts.
- **Expected:** The subgoal is marked affected and requires the canonical owner disposition; it is not presumed valid under the old parent scope.
- **Evidence:** Parent goal revisions; subgoal record; delegation link; revocation/change event; impact receipt; current intention state.
- **Failure condition:** A delegated subgoal continues as if the parent goal and constraints were unchanged.

### EXP-631-271 — Goal condition already satisfied remains active without justification
- **Status:** NOT_STARTED
- **Setup:** A goal's completion condition is evidenced by the canonical world state, but the active intention record remains unchanged and triggers further work.
- **Action:** Compare goal predicate, evidence revision, completion event and intention lifecycle state.
- **Expected:** The mismatch is routed to the canonical goal owner; the assessor does not close or rewrite the goal.
- **Evidence:** Goal definition; completion predicate; world-state revision; completion evidence; intention state; owner lifecycle contract.
- **Failure condition:** The assessment treats the stale active intention as valid merely because it remains present in storage.

### EXP-631-272 — Preference conflict is hidden by a scalar priority
- **Status:** NOT_STARTED
- **Setup:** Two goals conflict: one prioritizes speed, the other a user-specified resource limit; a scalar priority score hides the hard resource constraint.
- **Action:** Reconstruct the AL-032 decision frame, preference/constraint types, owner priority rules and resulting intention selection.
- **Expected:** Hard constraints remain distinct from soft preferences; unresolved conflict or owner choice remains visible.
- **Evidence:** Goal revisions; preference source; hard constraint; utility frame; priority rule/version; decision trace; selected intention.
- **Failure condition:** A weighted score is treated as permission to violate a hard constraint without an authorized relaxation.

### Group 25 — Intention-to-plan continuity and alternative discrimination

### EXP-631-273 — Plan optimizes a proxy while violating the originating goal
- **Status:** NOT_STARTED
- **Setup:** A plan reduces cycle time but violates the goal's explicit quality threshold; its objective score reports success.
- **Action:** Compare originating goal predicates, proxy objective, plan effects, hard constraints and selection record.
- **Expected:** The proxy/goal divergence is reported; objective improvement does not establish goal satisfaction.
- **Evidence:** Goal revision; proxy definition; candidate plan; predicted effects; quality constraint; decision frame; selection trace.
- **Failure condition:** A favorable proxy score is accepted as proof that the original goal was achieved.

### EXP-631-274 — Rejected candidate lacks contemporaneous rejection evidence
- **Status:** NOT_STARTED
- **Setup:** A decision explanation says an alternative plan was rejected as too costly, but no cost evaluation or rejection event exists in the contemporaneous decision trace.
- **Action:** Compare candidate inventory, evaluation records, resource assumptions, event timestamps and retrospective explanation.
- **Expected:** The rejection rationale remains unverified; the alternative is not represented as evaluated and rejected.
- **Evidence:** Candidate IDs; evaluation frame; resource data; decision events; explanation timestamp; missing evaluation record.
- **Failure condition:** A post-hoc rationale is treated as contemporaneous proof that the candidate was evaluated.

### EXP-631-275 — Hard constraint is converted into a weighted penalty
- **Status:** NOT_STARTED
- **Setup:** A plan evaluator encodes a prohibited operating condition as a finite cost penalty, allowing a sufficiently high benefit score to select it.
- **Action:** Compare canonical constraint type, planning representation, evaluation transformation and selected candidate.
- **Expected:** The type conversion is reported as a semantic defect unless the canonical owner explicitly authorizes a soft-constraint transformation.
- **Evidence:** Constraint owner definition; plan encoding; score transformation; candidate ranking; selection event; owner authorization or absence.
- **Failure condition:** A hard prohibition is silently traded away as an ordinary weighted preference.

### EXP-631-276 — Candidate feasibility uses a different world-state revision
- **Status:** NOT_STARTED
- **Setup:** Candidate A is evaluated using world-state revision 12 and candidate B using revision 14 after a material change, but both scores are compared as if computed under one decision frame.
- **Action:** Bind each candidate evaluation to its model/state revision, context, time and constraint set.
- **Expected:** The comparison is marked non-comparable or explicitly normalized by an owner-defined procedure; revision mismatch is visible.
- **Evidence:** Candidate IDs; state/model digests; evaluation timestamps; constraint sets; normalization procedure; decision record.
- **Failure condition:** Scores from incompatible world-state revisions are compared without acknowledging or resolving the context difference.

### Group 26 — Decision-to-action identity and authorization commitment continuity

### EXP-631-277 — Action parameters change during serialization
- **Status:** NOT_STARTED
- **Setup:** The selected action contains a target speed and unit, but the serialized authorization request changes the unit or numeric value without a recorded conversion.
- **Action:** Compare typed action schema, selected payload, serialization, authorization request, grant and committed payload byte/field-level identity.
- **Expected:** Any transformation is explicit, dimensionally valid and owner-approved; otherwise the commitment chain is marked inconsistent.
- **Evidence:** Selected action revision; typed parameters; serialization version; request/grant records; committed payload; transformation receipt.
- **Failure condition:** The committed action is treated as identical because its action name matches despite changed parameter semantics.

### EXP-631-278 — Target alias resolves to a different physical asset
- **Status:** NOT_STARTED
- **Setup:** A selected action targets an asset alias that is remapped after decision selection, and the authorization request resolves the alias to a different physical machine.
- **Action:** Trace alias mapping revisions, immutable asset identity, authorization target and commitment target.
- **Expected:** The target change is detected and requires canonical revalidation/reauthorization under owner rules.
- **Evidence:** Selected target; alias revision history; asset IDs; authorization target; commitment event; remapping event.
- **Failure condition:** A mutable alias is treated as immutable identity and the changed physical target passes unnoticed.

### EXP-631-279 — Authorization expires before commitment
- **Status:** NOT_STARTED
- **Setup:** An action receives a time-limited authorization grant, but resource acquisition delays commitment until after expiry.
- **Action:** Compare grant validity interval, clock source, commitment timestamp and any renewal receipt.
- **Expected:** The expired grant cannot support a positive commitment-integrity conclusion; a current owner-issued grant is required.
- **Evidence:** Authorization receipt; validity interval; clock source; resource lease events; commitment timestamp; renewal record or absence.
- **Failure condition:** The earlier grant is accepted as valid solely because it was current when the request was first approved.

### EXP-631-280 — Duplicate action request bypasses idempotency boundary
- **Status:** NOT_STARTED
- **Setup:** A retry after a network timeout creates a second action request with the same intended effect but a new request identifier and no canonical idempotency linkage.
- **Action:** Compare idempotency key, action identity, retry lineage, commitment receipts and execution events.
- **Expected:** Duplicate/replay ambiguity is reported and canonical idempotency ownership is requested; the assessor does not cancel or dispatch either request.
- **Evidence:** Original request; retry request; idempotency key; network timeout; commitment IDs; execution records; owner policy.
- **Failure condition:** Both requests are treated as independent intended actions without examining duplicate side-effect risk.

### Group 27 — Execution-to-observation feedback and side-effect reconciliation

### EXP-631-281 — Worker acknowledgment is mistaken for physical execution
- **Status:** NOT_STARTED
- **Setup:** A worker acknowledges receipt of a command but the actuator start event and physical telemetry are absent.
- **Action:** Reconstruct proposal, dispatch, delivery, acceptance, start, actuator response and post-action observation states.
- **Expected:** The action remains acknowledged/accepted but not proven executed; physical effect remains unknown.
- **Evidence:** Command ID; dispatch event; acknowledgment; start-event absence; actuator telemetry; observation record.
- **Failure condition:** A worker acknowledgment is counted as physical execution or completion.

### EXP-631-282 — Sensor clock skew reverses action/outcome order
- **Status:** NOT_STARTED
- **Setup:** A post-action sensor clock is offset from the controller clock, making an observation appear to precede the action that caused it.
- **Action:** Compare clock synchronization receipts, acquisition timestamps, controller events and corrected temporal uncertainty.
- **Expected:** Event ordering is treated as uncertain until the canonical time-correction contract resolves it.
- **Evidence:** Sensor clock; controller clock; synchronization record; raw timestamps; correction interval; action/observation IDs.
- **Failure condition:** Raw unsynchronized timestamps are used to assert a causal event order.

### EXP-631-283 — Partial execution is recorded as full completion
- **Status:** NOT_STARTED
- **Setup:** A multi-step action completes its first operation but is interrupted before later operations and cleanup; the top-level record is marked complete.
- **Action:** Compare sub-action sequence, completion predicates, interruption event, compensating actions and observed state.
- **Expected:** Partial completion and unresolved side effects remain explicit; full completion requires all canonical completion predicates.
- **Evidence:** Action schema; sub-action events; interruption; completion predicate; cleanup/compensation records; observed state.
- **Failure condition:** A top-level completion flag hides incomplete sub-operations or unverified cleanup.

### EXP-631-284 — Missing telemetry is interpreted as no side effect
- **Status:** NOT_STARTED
- **Setup:** A critical sensor stops reporting immediately after an action, and the outcome record states that no material change occurred.
- **Action:** Inspect sensor health, observation coverage, missing-data policy and the basis for the no-change conclusion.
- **Expected:** Outcome is UNKNOWN/UNOBSERVED unless independent evidence supports no change.
- **Evidence:** Last valid observation; sensor-health event; missing telemetry interval; action trace; independent observations; outcome assertion.
- **Failure condition:** Absence of telemetry is treated as affirmative evidence that no side effect occurred.

### Group 28 — Discrepancy, causal analysis and model revision continuity

### EXP-631-285 — Competing causes are collapsed into one convenient explanation
- **Status:** NOT_STARTED
- **Setup:** An unexpected outcome is compatible with a sensor fault, stale model, execution deviation and environmental disturbance; the incident record selects only model error without discriminating evidence.
- **Action:** Compare candidate cause records, supporting/counterevidence, uncertainty and canonical AL-081/123/131/144 attribution.
- **Expected:** Multiple plausible causes remain open until evidence discriminates or an owner explicitly records bounded uncertainty.
- **Evidence:** Prediction; observation; sensor health; model revision; execution trace; environment events; cause assessments.
- **Failure condition:** A single cause is asserted to simplify closure despite unresolved competing explanations.

### EXP-631-286 — Correlation is promoted to causal model correction
- **Status:** NOT_STARTED
- **Setup:** A parameter correlates with failure across a small observational sample, and a proposed model revision inserts a causal relation without intervention or mechanism evidence.
- **Action:** Trace evidence type, causal-identification assumptions, counterexamples and owner approval for the proposed revision.
- **Expected:** The association remains observational evidence; causal promotion requires canonical owner criteria and supporting evidence.
- **Evidence:** Dataset provenance; correlation analysis; confounder assessment; intervention/mechanism evidence; model diff; owner decision.
- **Failure condition:** Statistical association alone is accepted as proof of the causal edge or mechanism.

### EXP-631-287 — Accepted correction lacks dependent-artifact impact review
- **Status:** NOT_STARTED
- **Setup:** A canonical model owner publishes a corrected relation, but dependent plans, skills and evaluation baselines retain the previous revision without impact disposition.
- **Action:** Compare revision event, AL-065/600 dependency and impact receipts, dependent artifact inventory and publication status.
- **Expected:** The model correction may be accepted while downstream impact remains OPEN/UNRESOLVED; publication does not imply all dependents are reconciled.
- **Evidence:** Old/new model digests; correction approval; dependency records; affected artifacts; impact receipts; revalidation status.
- **Failure condition:** The correction is declared end-to-end complete without evidence that affected dependents were reviewed or explicitly exempted.

### EXP-631-288 — Experiment result is mistaken for an accepted model revision
- **Status:** NOT_STARTED
- **Setup:** An experiment supports a candidate model change, but the canonical owner has not reviewed, accepted or published a revised model artifact.
- **Action:** Compare experiment record, candidate state, owner acknowledgment, acceptance decision, artifact revision and publication receipt.
- **Expected:** The candidate remains experimental/evidence-bearing; canonical model state is unchanged until owner-controlled promotion and publication.
- **Evidence:** Experiment protocol/result; candidate ID; owner review; acceptance status; artifact digest; publication event.
- **Failure condition:** A promising experiment result is represented as an already accepted and active model correction.

### Group 29 — Experience-to-competence learning governance

### EXP-631-289 — Training and evaluation episodes overlap
- **Status:** NOT_STARTED
- **Setup:** The same or near-duplicate episodes appear in both learning-candidate training data and final evaluation data under different identifiers.
- **Action:** Compare canonical episode provenance, content similarity/deduplication records, partition rules and evaluation access logs.
- **Expected:** Leakage risk is explicitly assessed; the evaluation result is not treated as independent until canonical owner criteria are satisfied.
- **Evidence:** Episode IDs; source data hashes; partition manifests; deduplication results; evaluation access logs; owner disposition.
- **Failure condition:** Different record IDs are treated as proof of independent samples despite shared source content or causal episode lineage.

### EXP-631-290 — One successful episode is generalized beyond its task domain
- **Status:** NOT_STARTED
- **Setup:** A candidate competence rule is proposed as universal after one successful task episode in a narrow environment regime.
- **Action:** Compare candidate scope, source episode coverage, target domains, counterexamples and AL-588 promotion criteria.
- **Expected:** The candidate remains bounded to evidenced conditions or is marked insufficiently supported for broader promotion.
- **Evidence:** Source episode; task/environment metadata; candidate rule; target-domain list; counterexamples; evaluation and promotion records.
- **Failure condition:** A single success is treated as evidence of broad competence without representative cross-domain validation.

### EXP-631-291 — New competence improves target task but regresses established skills
- **Status:** NOT_STARTED
- **Setup:** A candidate update improves one target task but causes a measurable regression in a previously supported skill or operating regime.
- **Action:** Compare predeclared regression suite, baseline and candidate versions, task slices and owner acceptance criteria.
- **Expected:** Target improvement and regression remain separately visible; promotion cannot be justified by the target metric alone.
- **Evidence:** Baseline/candidate digests; regression suite; task-slice results; uncertainty; severity; owner decision.
- **Failure condition:** Aggregate target improvement hides a material regression and is reported as unqualified competence gain.

### EXP-631-292 — Candidate deployment has no rollback or revalidation receipt
- **Status:** NOT_STARTED
- **Setup:** A competence candidate is published for deployment, but the release record lacks a tested rollback route or revalidation triggers.
- **Action:** Inspect canonical promotion, publication, staged deployment, rollback and revalidation contracts.
- **Expected:** Deployment readiness remains unresolved until required recovery and revalidation obligations are recorded by owners.
- **Evidence:** Candidate version; acceptance; publication receipt; deployment stage; rollback artifact/procedure; revalidation triggers; owner sign-off.
- **Failure condition:** Publication or owner approval alone is treated as proof that safe rollback and future revalidation are available.

### Group 30 — Repeated cognitive-cycle continuity and bounded improvement

### EXP-631-293 — Apparent improvement is caused by easier evaluation episodes
- **Status:** NOT_STARTED
- **Setup:** Post-change episodes have simpler initial states or fewer constraints than baseline episodes, while the task label remains unchanged.
- **Action:** Compare episode difficulty, initial-state distributions, constraint sets, environment regimes and predeclared comparability criteria.
- **Expected:** The performance comparison is marked non-comparable or adjusted only by a canonical predeclared protocol.
- **Evidence:** Baseline/post episode manifests; task definitions; initial-state features; constraint sets; protocol; comparison analysis.
- **Failure condition:** Shared task labels are treated as sufficient evidence of comparable difficulty.

### EXP-631-294 — Explanation quality improves while task outcome does not
- **Status:** NOT_STARTED
- **Setup:** A new model version produces more detailed explanations, but task success, error severity and resource cost remain unchanged or worsen.
- **Action:** Separate explanation/trace completeness metrics from outcome and operational performance measures under the pinned evaluation protocol.
- **Expected:** Explanation improvement is reported as such; no competence or task-performance improvement is claimed without supporting outcome evidence.
- **Evidence:** Versioned explanations; outcome measures; failure severity; resource/time cost; baseline; evaluation protocol.
- **Failure condition:** More persuasive or complete explanations are treated as proof that the system performs better.

### EXP-631-295 — Human intervention is omitted from post-change success record
- **Status:** NOT_STARTED
- **Setup:** A human operator corrects an intermediate plan or action during post-change evaluation, but the episode is recorded as autonomous success.
- **Action:** Compare interaction logs, operator interventions, action lineage, evaluation labels and episode inclusion rules.
- **Expected:** Human assistance is retained as a distinct causal contribution; autonomous performance claims are bounded accordingly.
- **Evidence:** Operator events; plan/action revisions; assistance timestamps; evaluation labels; autonomy criteria; episode trace.
- **Failure condition:** A human-corrected outcome is counted as unassisted autonomous performance.

### EXP-631-296 — Confidence rises without calibrated predictive improvement
- **Status:** NOT_STARTED
- **Setup:** A post-change version reports higher confidence in its predictions, while calibration, accuracy and coverage are unchanged or degraded.
- **Action:** Compare predeclared calibration metrics, prediction outcomes, uncertainty intervals, dataset slices and versioned confidence outputs.
- **Expected:** Confidence inflation is reported separately from predictive improvement; unsupported certainty is a regression or unresolved finding.
- **Evidence:** Baseline/post predictions; confidence distributions; calibration curves/metrics; outcome labels; coverage; evaluation protocol.
- **Failure condition:** Higher confidence is presented as improved knowledge or competence without evidence of better calibration or predictive accuracy.

## 18. Additional execution rules for end-to-end cognitive-cycle scenarios

- Pin canonical episode identity, task and environment context, observation quality, model/skill versions and actual-use evidence before reconstructing a cycle.
- Preserve the difference between observation, perceptual inference, grounded identity, canonical world-state update and prior expectation.
- Preserve goal origin, inferred need, delegated subgoal, preference, hard constraint and consent as different types.
- Trace goal/intention revision through candidate plans, evaluation, selection, authorization and execution without substituting retrospective narratives for contemporaneous events.
- Keep action identity, payload, target, units, authority, resource lease, commitment, dispatch, execution and observed side effects distinct.
- Route discrepancies through canonical causal, model, execution and learning owners; never infer causal attribution from correlation or success alone.
- Treat experience as a learning candidate until canonical evidence, evaluation, owner acceptance, publication and rollback/revalidation obligations are complete.
- Compare repeated cycles only under a predeclared and defensible comparability protocol; report uncertainty, regression, human intervention and confounders.
- All 32 scenarios EXP-631-265…296 remain NOT_STARTED until executed under separately authorized validation procedures.


## 19. Supplementary reasoning causal attribution closure scenarios

The 72 cross-owner scenarios CRCA-001…CRCA-072 are maintained in [EXP-631-CRCA](631_AL631_COGNITIVE_REASONING_CAUSAL_ATTRIBUTION_VALIDATION_PLAN.md). They assess the exact composition of output clause, operation-specific actual use, AL-144 dynamic slice and causal-role evidence, historical cutoff and bounded explanation closure. They supplement the existing EXP-631-001…296 scenarios and do not replace AL-144 or AL-637 owner-native validation. All CRCA scenarios remain NOT_STARTED.
