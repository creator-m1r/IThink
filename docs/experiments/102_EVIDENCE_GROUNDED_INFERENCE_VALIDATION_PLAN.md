# EXP-102 — Evidence-Grounded Forward Inference Validation

**Contract:** ALG-LOGIC-002  
**Status:** NOT_STARTED. No local PHP lint/runtime validation is claimed.  
**Automation:** GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-102-01 | One verified observed fact | Fact admitted | NOT_STARTED |
| EXP-102-02 | One unverified observed fact | Visible but not admitted | NOT_STARTED |
| EXP-102-03 | Rejected evidence only | Fact not admitted | NOT_STARTED |
| EXP-102-04 | Disputed evidence only | Fact not admitted | NOT_STARTED |
| EXP-102-05 | Unknown fact evidence ID | Input rejected | NOT_STARTED |
| EXP-102-06 | Duplicate evidence ID | Input rejected | NOT_STARTED |
| EXP-102-07 | Duplicate fact ID | Input rejected | NOT_STARTED |
| EXP-102-08 | Missing fact polarity | Input rejected | NOT_STARTED |
| EXP-102-09 | Non-Boolean fact polarity | Input rejected | NOT_STARTED |
| EXP-102-10 | Empty fact atom | Input rejected | NOT_STARTED |
| EXP-102-11 | Rule with verified evidence | Rule admitted | NOT_STARTED |
| EXP-102-12 | Rule with unverified evidence only | Rule blocked | NOT_STARTED |
| EXP-102-13 | Rule with unknown evidence ID | Input rejected | NOT_STARTED |
| EXP-102-14 | Empty rule premises | Input rejected | NOT_STARTED |
| EXP-102-15 | Missing conclusion | Input rejected | NOT_STARTED |
| EXP-102-16 | Premise polarity mismatch | Rule does not fire | NOT_STARTED |
| EXP-102-17 | Exact single premise | Conclusion derived | NOT_STARTED |
| EXP-102-18 | Two-premise rule, both present | Conclusion derived | NOT_STARTED |
| EXP-102-19 | Two-premise rule, one missing | No conclusion | NOT_STARTED |
| EXP-102-20 | Chained rule A→B→C | C derived in later round | NOT_STARTED |
| EXP-102-21 | Two rules derive same fact | Two supports retained | NOT_STARTED |
| EXP-102-22 | Two source facts support one premise | Distinct derivation supports | NOT_STARTED |
| EXP-102-23 | Positive and negative observed facts | Unresolved conflict | NOT_STARTED |
| EXP-102-24 | Positive observed and negative derived | Unresolved conflict | NOT_STARTED |
| EXP-102-25 | Contradictory conclusion does not delete either side | Both retained | NOT_STARTED |
| EXP-102-26 | Missing positive fact | No negative fact inferred | NOT_STARTED |
| EXP-102-27 | Missing negative fact | No positive fact inferred | NOT_STARTED |
| EXP-102-28 | Self-loop rule | No infinite repeated support | NOT_STARTED |
| EXP-102-29 | Two-rule cycle | Finite support set | NOT_STARTED |
| EXP-102-30 | Rule premise order permuted | Same logical supports after canonical premise ordering | NOT_STARTED |
| EXP-102-31 | Fact input order permuted | Same fact and support identifiers | NOT_STARTED |
| EXP-102-32 | Rule input order permuted | Same derivation set | NOT_STARTED |
| EXP-102-33 | maxRounds reached before fixed point | Incomplete status | NOT_STARTED |
| EXP-102-34 | maxDerivations reached | Incomplete status | NOT_STARTED |
| EXP-102-35 | Zero or negative bounds | Input rejected | NOT_STARTED |
| EXP-102-36 | Verified evidence metadata | Evidence metadata preserved | NOT_STARTED |
| EXP-102-37 | Alternative derivations feed a later rule | Recursive premise/support links remain distinct; evidence is not flattened across alternatives | NOT_STARTED |

## Acceptance

- [ ] Unverified/rejected/disputed facts never enter the admitted fact index.
- [ ] Rules without verified support never fire.
- [ ] Every derivation records rule, exact premise fact IDs, and that rule's evidence IDs.
- [ ] Recursive support references preserve alternative proof branches without flattening their evidence.
- [ ] Multiple supports are retained.
- [ ] Opposite polarity is reported as unresolved conflict.
- [ ] Absence never implies negation.
- [ ] Cycles terminate through support identity deduplication or explicit bounds.
- [ ] Bound exhaustion is never reported as a fixed point.
- [ ] Input-order determinism is verified.
- [ ] All 37 scenarios manually executed before status changes.
