# EXP-103 — Competing Hypothesis Evidence Matrix Validation

**Contract:** ALG-LOGIC-003 / AL-AR04-231  
**Status:** NOT_STARTED. No local PHP lint/runtime validation is claimed.  
**Automation:** GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-103-01 | Two hypotheses and one evidence item | Full two-cell matrix | NOT_STARTED |
| EXP-103-02 | One hypothesis only | Input rejected | NOT_STARTED |
| EXP-103-03 | No evidence records | Input rejected | NOT_STARTED |
| EXP-103-04 | Duplicate hypothesis ID | Input rejected | NOT_STARTED |
| EXP-103-05 | Duplicate evidence ID | Input rejected | NOT_STARTED |
| EXP-103-06 | Duplicate relation ID | Input rejected | NOT_STARTED |
| EXP-103-07 | Relation references unknown hypothesis | Input rejected | NOT_STARTED |
| EXP-103-08 | Relation references unknown evidence | Input rejected | NOT_STARTED |
| EXP-103-09 | Invalid relation enum | Input rejected | NOT_STARTED |
| EXP-103-10 | Invalid diagnosticity enum | Input rejected | NOT_STARTED |
| EXP-103-11 | Missing relation rationale | Input rejected | NOT_STARTED |
| EXP-103-12 | Missing coder ID | Input rejected | NOT_STARTED |
| EXP-103-13 | Empty predictions/falsifiers | Hypothesis retained with incomplete operationalization status | NOT_STARTED |
| EXP-103-14 | Missing cell | MISSING_CODING; not negative evidence | NOT_STARTED |
| EXP-103-15 | UNKNOWN relation | Remains UNKNOWN, not NEUTRAL | NOT_STARTED |
| EXP-103-16 | NOT_APPLICABLE relation | Remains distinct from NEUTRAL | NOT_STARTED |
| EXP-103-17 | Same relation for every hypothesis | NON_DIFFERENTIATING | NOT_STARTED |
| EXP-103-18 | CONSISTENT vs INCONSISTENT | CONTRASTING | NOT_STARTED |
| EXP-103-19 | CONSISTENT vs NEUTRAL | DIFFERENTIATING, not CONTRASTING | NOT_STARTED |
| EXP-103-20 | Multiple coders agree | Both assignments retained | NOT_STARTED |
| EXP-103-21 | Multiple coders disagree | CODING_DISAGREEMENT surfaced | NOT_STARTED |
| EXP-103-22 | Contradictory evidence for one hypothesis | Recorded contradiction; no auto-falsification | NOT_STARTED |
| EXP-103-23 | All hypotheses have recorded contradictions | New branch recommended; none rejected | NOT_STARTED |
| EXP-103-24 | One hypothesis has only consistent evidence | No winner selected | NOT_STARTED |
| EXP-103-25 | Shared source-independence group | Group retained | NOT_STARTED |
| EXP-103-26 | Missing independence group | No independence claim emitted | NOT_STARTED |
| EXP-103-27 | NOT_OBSERVED_WITHOUT_CAPABILITY | Not converted to negative relation | NOT_STARTED |
| EXP-103-28 | NOT_COLLECTED observation | Not converted to evidence of absence | NOT_STARTED |
| EXP-103-29 | REJECTED evidence record | Retained with REJECTED status | NOT_STARTED |
| EXP-103-30 | DISPUTED evidence record | Retained with DISPUTED status | NOT_STARTED |
| EXP-103-31 | Same input in different order | Same matrix version and sorted result | NOT_STARTED |
| EXP-103-32 | Changed rationale or relation assignment | Matrix version changes | NOT_STARTED |
| EXP-103-33 | More than maxHypotheses | Input rejected before partial output | NOT_STARTED |
| EXP-103-34 | More than maxEvidence | Input rejected before partial output | NOT_STARTED |
| EXP-103-35 | More than maxRelations | Input rejected before partial output | NOT_STARTED |
| EXP-103-36 | Multiple relation labels in one cell | All assignments retained and disagreement surfaced | NOT_STARTED |
| EXP-103-37 | Same evidence is consistent with multiple hypotheses | Not over-counted as a unique discriminator | NOT_STARTED |
| EXP-103-38 | Matrix does not infer truth from relation counts | ranking/probabilities null, decision NO_HYPOTHESIS_SELECTED | NOT_STARTED |
| EXP-103-39 | All hypotheses have contradictions only from unverified/rejected/disputed evidence | Contradictions retained as provisional; no verified-contradiction branch trigger | NOT_STARTED |
| EXP-103-40 | Explicit UNKNOWN relation in a matrix cell | Cell listed in unknown_cells and matrix status remains unresolved | NOT_STARTED |
| EXP-103-41 | VERIFIED evidence has conflicting coder assignments | Contradiction remains unresolved and does not trigger verified-contradiction escalation | NOT_STARTED |

## Acceptance

- [ ] Every evidence–hypothesis pair is represented, including missing cells.
- [ ] Unknown, neutral, not-applicable, and missing coding remain distinct.
- [ ] Every assignment retains rationale, coder and diagnosticity label.
- [ ] Reviewer disagreement is preserved and cannot be promoted into a verified contradiction.
- [ ] Source-independence groups are visible without assuming unknown sources are independent.
- [ ] Contradictions remain review items, not automatic falsification.
- [ ] Provisional contradictions never trigger the all-hypotheses verified-contradiction flag.
- [ ] Explicit UNKNOWN cells remain visible and keep the matrix unresolved.
- [ ] All-hypotheses contradiction only opens a new inquiry branch.
- [ ] No numeric score, ranking, posterior probability, or winner is generated.
- [ ] Matrix version is deterministic and input-order invariant.
- [ ] All 41 scenarios are manually executed before changing validation status.
