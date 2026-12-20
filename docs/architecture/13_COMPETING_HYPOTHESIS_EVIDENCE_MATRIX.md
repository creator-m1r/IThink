# ALG-LOGIC-003 — Competing Hypothesis Evidence Matrix

**Version:** 1.0.0  
**Status:** Source implementation published; local validation NOT_STARTED.  
**Implementation:** \`AGI_php/src/Analysis/CompetingHypothesisMatrixAnalyzer.php\`  
**Normative source:** \`docs/architecture/00AR-04_AL-AR04-231_ANALYSIS_OF_COMPETING_HYPOTHESES_AND_EVIDENCE_MATRIX.md\`  
**Execution and action authorization:** prohibited.

## 1. Purpose and relationship to existing IThink components

This implementation is the bounded executable matrix layer for AL-AR04-231. It does not replace:
- \`HypothesisRecord\` or \`HypothesisStatus\`, which hold hypothesis lifecycle information;
- \`DiscrepancyHypothesisSynthesis\` / AL-131, which creates candidate explanations and falsification plans;
- \`ConflictAnalyzer\`, which detects structured claim conflicts;
- \`EvidenceGroundedInferenceEngine\` / ALG-LOGIC-002, which performs evidence-gated rule inference;
- AL-AR04-054, which specifies broader evidence synthesis, dependency analysis, calibration and knowledge-promotion governance.

The new analyzer accepts already registered hypotheses, atomic evidence records and explicit reviewer-coded relations. It creates a reproducible comparison matrix and highlights unresolved work. It does not create hypotheses from natural language or write to long-term memory.

## 2. Input contracts

### 2.1 Hypotheses

Each hypothesis has:
- stable \`id\` and \`version\`;
- exact statement;
- scope array;
- predicted observations;
- falsifiers;
- assumptions.

An empty predictions or falsifiers array is retained and marked \`INCOMPLETE_PREDICTIONS_OR_FALSIFIERS\`. It is not silently treated as a testable hypothesis.

### 2.2 Atomic evidence

Each evidence record has:
- stable ID and description;
- review status: \`VERIFIED\`, \`UNVERIFIED\`, \`REJECTED\`, \`DISPUTED\`, or \`UNKNOWN\`;
- observation state: \`OBSERVED\`, \`NOT_OBSERVED_WITH_CAPABILITY\`, \`NOT_OBSERVED_WITHOUT_CAPABILITY\`, \`NOT_COLLECTED\`, or \`UNKNOWN\`;
- optional source reference, source-independence group and observation time.

The analyzer retains all statuses. It does not upgrade evidence review status. An absence of observation without observation capability, an uncollected observation, and an unknown state are distinct from an observed negative result.

### 2.3 Evidence–hypothesis relation

Each relation assignment requires:
- unique relation ID;
- hypothesis ID and evidence ID;
- relation: \`CONSISTENT\`, \`INCONSISTENT\`, \`NEUTRAL\`, \`NOT_APPLICABLE\`, or \`UNKNOWN\`;
- diagnosticity: \`HIGH\`, \`MEDIUM\`, \`LOW\`, or \`UNKNOWN\`;
- written rationale;
- coder ID;
- optional assumptions.

The analyzer does not infer a relation from text. A reviewer must record why the evidence is consistent or inconsistent with a hypothesis's predicted consequences under its declared scope and assumptions. Multiple coders' assignments are preserved as separate records.

## 3. Matrix semantics

The matrix is the Cartesian product of supplied evidence and hypotheses. Each cell contains zero or more reviewer assignments:
- no assignment → \`MISSING_CODING\`;
- one relation value → that relation;
- multiple different relation values → \`CODING_DISAGREEMENT\`, with every assignment retained.

\`UNKNOWN\` and \`NOT_APPLICABLE\` are never rewritten as \`NEUTRAL\`. A missing cell is not evidence against a hypothesis. Contradictory assignments are not averaged.

Evidence diagnostic status is derived only from coded relation categories:
- \`CONTRASTING\`: at least one hypothesis is coded CONSISTENT and another INCONSISTENT;
- \`DIFFERENTIATING\`: relation categories differ without a consistent/inconsistent contrast;
- \`NON_DIFFERENTIATING\`: all determinate relation categories are the same;
- \`INDETERMINATE\`: missing cells, UNKNOWN/NOT_APPLICABLE, or coding disagreement prevent a complete comparison.

This status is structural. It is not a probability, causal effect, or universal measure of evidence quality. The supplied diagnosticity label and rationale remain visible in each cell; they are not collapsed into a numeric score.

## 4. Contradictions and alternative hypotheses

Every INCONSISTENT assignment is retained as a recorded contradiction requiring contextual review. It does not automatically falsify a hypothesis: the contradiction may depend on measurement assumptions, time, scope, source quality or auxiliary premises. Contradictions linked to VERIFIED evidence are separated from provisional contradictions linked to UNVERIFIED, REJECTED, DISPUTED or UNKNOWN evidence. Both remain visible; only the former can trigger the all-hypotheses contradiction review flag.

If every supplied hypothesis has at least one contradiction linked to VERIFIED evidence, the output recommends opening a new hypothesis branch. Provisional contradictions remain visible but do not trigger this flag. This does not reject the existing hypotheses and does not prove that the set is incomplete; it is a review trigger only.

No ranking or probability is emitted. A hypothesis with more consistent rows is not automatically better: evidence reliability, dependence, scope, diagnosticity, measurement quality and missingness require domain-level synthesis.

## 5. Provenance, dependence and reproducibility

Evidence may declare a \`source_independence_group\`. The output groups records sharing a declared group so downstream synthesis can avoid treating them as independent confirmations. Missing group metadata is not interpreted as independence.

A deterministic \`matrix_version\` is computed from canonicalized hypotheses, evidence and relation assignments. It changes when any of those supplied inputs change. The analyzer does not mutate prior versions; persistent storage and revision history belong to a separate SQL repository layer.

## 6. Bounds and deterministic behavior

Defaults:
- maximum 32 hypotheses;
- maximum 256 evidence records;
- maximum 8,192 relation assignments.

Over-limit input is rejected before matrix construction; no partial result is returned. IDs are unique within each input class, references must resolve, enumerated values are checked, and outputs are sorted deterministically. Runtime and memory are bounded by input caps and the matrix product \(H \times E\).

## 7. Output

- \`matrix_version\`: deterministic content identity;
- \`matrix\`: one row per evidence record and one cell per hypothesis;
- \`hypothesis_profiles\`: evidence references grouped by coded relation, with no ranking;
- \`diagnostic_contradictions\`: all INCONSISTENT assignments;
- \`missing_cells\`: uncoded evidence–hypothesis pairs;
- \`coding_disagreements\`: cells with divergent reviewer assignments;
- \`source_independence_groups\`: declared shared-lineage groups;
- \`new_hypothesis_branch_recommended\`: conservative review trigger;
- \`ranking=null\`, \`probabilities=null\`, \`decision=NO_HYPOTHESIS_SELECTED\`.

## 8. Safety and epistemic invariants

1. Original hypothesis and evidence content is retained.
2. A hypothesis is not promoted to fact by matrix position or relation count.
3. No majority vote, popularity, opaque confidence or numeric ranking is used.
4. Unknown is not neutral; missing is not negative. Unknown cells are surfaced as unresolved.
5. Lack of observation capability is not evidence of absence.
6. Source dependence is not erased.
7. Coder disagreement remains visible.
8. Contradictions are not auto-resolved.
9. All hypotheses contradicted triggers further inquiry, not automatic rejection.
10. No source retrieval, external action, code execution, SQL mutation or autonomous self-modification occurs.
11. Human/domain review and downstream governance retain decision authority.

## 9. Integration example

\`\`\`php
use IThink\AgiPhp\Analysis\CompetingHypothesisMatrixAnalyzer;

$hypotheses = [
    [
        'id' => 'H-A', 'version' => '1',
        'statement' => 'Mechanism A explains the observation',
        'scope' => ['system' => 'test-rig-1'],
        'predictions' => ['signal rises under condition X'],
        'falsifiers' => ['signal remains unchanged under condition X'],
        'assumptions' => ['sensor calibration is valid'],
    ],
    [
        'id' => 'H-B', 'version' => '1',
        'statement' => 'Measurement drift explains the observation',
        'scope' => ['system' => 'test-rig-1'],
        'predictions' => ['reference channel drifts with temperature'],
        'falsifiers' => ['reference channel remains stable'],
        'assumptions' => [],
    ],
];
$evidence = [
    [
        'id' => 'E-1', 'description' => 'Reference channel measurement',
        'review_status' => 'VERIFIED', 'observation_state' => 'OBSERVED',
        'source_ref' => 'dataset:run-17', 'source_independence_group' => 'dataset:run-17',
        'observed_at' => '2026-12-19T10:00:00Z',
    ],
];
$relations = [
    [
        'id' => 'R-1', 'hypothesis_id' => 'H-A', 'evidence_id' => 'E-1',
        'relation' => 'INCONSISTENT', 'diagnosticity' => 'HIGH',
        'rationale' => 'Observed reference channel is incompatible with the preregistered prediction.',
        'coder_id' => 'reviewer-1',
    ],
    [
        'id' => 'R-2', 'hypothesis_id' => 'H-B', 'evidence_id' => 'E-1',
        'relation' => 'CONSISTENT', 'diagnosticity' => 'HIGH',
        'rationale' => 'Observed reference channel matches the preregistered prediction.',
        'coder_id' => 'reviewer-1',
    ],
];
$report = (new CompetingHypothesisMatrixAnalyzer())->analyze($hypotheses, $evidence, $relations);
\`\`\`

All example records are illustrative. A production integration must use the repository's authoritative IDs and independent review workflow.


## 10. Temporal source comparison boundary

The MIR Web temporal integration includes a separate `TemporalHypothesisComparisonEngine` for comparing provenance-bound state-value candidates over an exact valid-time interval. It is intentionally not a replacement for this AL-AR04-231 reviewer-coded matrix.

The temporal comparator can establish structural facts only: whether two candidates refer to the same exact scope, whether their value fingerprints differ, which evidence references overlap, which source assertions support each candidate, and whether explicitly declared evidence classes required by a caller are missing. It does not interpret evidence content and does not create `CONSISTENT` or `INCONSISTENT` reviewer relations.

A differing value fingerprint is therefore an `ASSERTION_VALUE_DISAGREEMENT` requiring review, not an automatic AL-AR04-231 `INCONSISTENT` assignment. A future adapter may present temporal comparison records to authorized reviewers for coding into the matrix, preserving the original temporal candidate IDs, assertion IDs, evidence IDs, reviewer identity, rationale and matrix version. It must not manufacture reviewer decisions or silently translate structural disagreement into a coded contradiction.

The temporal comparator also has separate exact-scope and valid-time comparability rules. Different temporal scopes are `NOT_COMPARABLE`; they must not be forced into one matrix row as if they were the same question. Persistent temporal comparison history is not implemented by that pure component. Any future persistence adapter must preserve immutable comparison versions and link them to the exact hypothesis and evidence versions already governed by the hypothesis evidence memory specification.
