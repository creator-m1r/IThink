# ALG-LOGIC-002 — Evidence-Grounded Forward Inference

**Version:** 1.0.0  
**Status:** Source implementation published; local validation NOT_STARTED.  
**Implementation:** \`AGI_php/src/Analysis/EvidenceGroundedInferenceEngine.php\`  
**Execution and action authorization:** prohibited.

## 1. Purpose

Derive new signed Boolean facts from explicit observed facts and explicit inference rules while preserving an auditable support graph. A conclusion is never emitted as an unsupported assertion: each derivation points to the exact rule, premise fact records, and source-evidence identifiers used.

This is forward chaining over a finite propositional fact vocabulary. It is not unrestricted reasoning, a source verifier, or an autonomous truth oracle.

## 2. Input model

### 2.1 Evidence registry

Each evidence record has a stable unique ID and status:
- \`VERIFIED\`: an upstream human or controlled review process asserts that the source and locator were checked;
- \`UNVERIFIED\`: source has not completed review;
- \`REJECTED\`: source was rejected;
- \`DISPUTED\`: source is contested.

Optional metadata includes source type, source reference, and locator. The engine does not fetch, authenticate, hash, or interpret external sources. The word VERIFIED is a trust-boundary assertion from the caller, not a result produced by this engine.

### 2.2 Observed facts

A fact is \`(id, atom, polarity, evidence_ids)\`. Polarity is Boolean. Atom IDs are opaque stable identifiers; they are not natural-language interpretations. An observed fact is admitted only if at least one referenced evidence record is VERIFIED. Facts supported only by other statuses remain visible as \`admitted=false\`, but cannot trigger rules.

### 2.3 Rules

A rule contains:
- unique ID;
- non-empty list of signed premises \`(atom, polarity)\`;
- one signed conclusion;
- one or more evidence IDs.

A rule is active only if at least one of its evidence records is VERIFIED. A rule with no verified support is listed in \`blocked_rules\`. This gate does not establish logical validity of a domain rule; review must establish that separately.

## 3. Inference semantics

A rule fires when every signed premise has at least one admitted fact with exactly the same atom ID and polarity. The engine does not use closed-world reasoning: missing positive facts do not create negative facts, and missing negative facts do not create positive facts.

Each combination of premise fact IDs produces a distinct support record. Support IDs are deterministic hashes of the rule ID and sorted premise fact IDs. Premises are normalized into deterministic order before combinations are enumerated. Derived fact IDs are deterministic hashes of the signed conclusion. Multiple independent derivations can support the same derived fact.

A derived support records:
- conclusion fact ID;
- rule ID;
- exact premise fact IDs;
- verified evidence IDs attached to this rule only;
- inference round.

Evidence is deliberately not flattened into a union on derived facts. An observed fact carries its own source-evidence IDs; a derived fact points to one or more support IDs; each support points to its premise fact IDs and rule-evidence IDs. Following these references recursively reconstructs the provenance graph without merging evidence from independent alternative proofs into one synthetic chain.

Derived facts can be used as premises in later rounds. Cyclic rules do not create endlessly new fact identities: once a support signature exists, it is not added again.

## 4. Contradictions

If an admitted positive and admitted negative fact exist for the same atom, the engine emits \`CONFLICT_UNRESOLVED\` with both sets of fact IDs. It does not choose a winner, average confidence, or delete either side.

A contradiction may be supported by different sources or derivation chains. Resolving it requires a separate explicit review procedure; this engine does not decide source credibility.

## 5. Bounded execution

Two hard bounds are mandatory:
- \`maxRounds\` (default 64);
- \`maxDerivations\` (default 10,000).

The engine returns \`INCOMPLETE_BOUNDED_INFERENCE\` if a bound prevents reaching a fixed point. Only \`FIXED_POINT_REACHED\` indicates that this run exhausted all currently reachable derivations within the model and limits. It does not imply the knowledge base is complete.

The engine enumerates combinations of matching premise fact records. Large numbers of alternative supports can grow combinatorially; callers must set conservative bounds on constrained hardware.

## 6. Output interpretation

- \`facts\`: observed and derived records, admission state, evidence IDs, and support IDs;
- \`supports\`: proof edges connecting rule, premise facts, evidence, and conclusion;
- \`conflicts\`: unresolved opposite-polarity support;
- \`blocked_rules\`: rules without verified evidence;
- \`evidence_registry\`: supplied evidence metadata and review statuses;
- \`status\`: fixed point, conflicts, or bounded incompleteness.

\`truth_status=SUPPORTED_DERIVATION_NOT_UNIVERSAL_TRUTH\` is intentional. A derivation means only: given these admitted records and this reviewed rule, this conclusion has a traceable support.

## 7. Non-goals and safeguards

No automatic source verification, web retrieval, natural-language extraction, fuzzy matching, atom equivalence, arithmetic, probability, Bayesian weighting, negation-as-failure, rule discovery, self-modification, SQL writes, code execution, or external action is performed.

Do not turn unverified evidence into verified status because it agrees with another statement. Evidence review and rule approval remain explicit upstream responsibilities.

## 8. Integration example

\`\`\`php
use IThink\\AgiPhp\\Analysis\\EvidenceGroundedInferenceEngine;

$evidence = [
    ['id' => 'SRC-1', 'status' => 'VERIFIED', 'source_type' => 'manual', 'source_ref' => 'procedure-A', 'locator' => 'section-2'],
    ['id' => 'SRC-2', 'status' => 'VERIFIED', 'source_type' => 'manual', 'source_ref' => 'rulebook-B', 'locator' => 'rule-7'],
];
$facts = [
    ['id' => 'FACT-1', 'atom' => 'sensor_ready', 'polarity' => true, 'evidence_ids' => ['SRC-1']],
];
$rules = [
    [
        'id' => 'RULE-1',
        'premises' => [['atom' => 'sensor_ready', 'polarity' => true]],
        'conclusion' => ['atom' => 'system_permitted', 'polarity' => true],
        'evidence_ids' => ['SRC-2'],
    ],
];
$report = (new EvidenceGroundedInferenceEngine())->infer($facts, $rules, $evidence);
\`\`\`

All identifiers and review statuses are illustrative. A production caller must link evidence IDs to an independently maintained source-review process.

## 9. Validation

EXP-102 defines 36 manual scenarios. All remain NOT_STARTED until locally executed. GitHub Actions (CL) must not be used without explicit owner approval.
