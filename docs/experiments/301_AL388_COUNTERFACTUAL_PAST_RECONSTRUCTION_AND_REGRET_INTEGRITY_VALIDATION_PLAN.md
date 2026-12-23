# EXP-301 — AL-AR04-388 Counterfactual Past Reconstruction & Regret Reasoning Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-388  
**Scenario count:** 84 (T301-001–T301-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All expected outcomes below are audit verdicts only. No scenario authorizes simulation, memory mutation, belief revision, policy optimization or action.

## A. Factual anchor and historical integrity
- **T301-001:** Branch binds one immutable factual episode → PASS.
- **T301-002:** Branch has no factual parent → FACTUAL_ANCHOR_MISSING.
- **T301-003:** Counterfactual text overwrites an observed event → FACTUAL_HISTORY_MUTATED.
- **T301-004:** Event version differs from canonical ledger → CONFLICTED.
- **T301-005:** Original decision record and policy version are pinned → PASS.
- **T301-006:** Decision snapshot is reconstructed from later narrative only → DECISION_SNAPSHOT_MISSING.
- **T301-007:** Two distinct episodes are merged because narratives are similar → FAIL identity.
- **T301-008:** Branch points to an explicit parent and immutable version → PASS.
- **T301-009:** Branch identity is reused for different mutation sets → BRANCH_IDENTITY_UNRESOLVED.
- **T301-010:** Branch replay is mistaken for a new factual event → FAIL type separation.

## B. Decision-time knowledge and hindsight
- **T301-011:** Contemporaneous observations and beliefs are pinned → PASS.
- **T301-012:** Later-discovered fact is inserted into original information set → HINDSIGHT_CONTAMINATION.
- **T301-013:** Original forecast remains immutable beside hindsight forecast → PASS.
- **T301-014:** Hindsight forecast replaces original forecast → FAIL.
- **T301-015:** Known unknowns at decision time are preserved → PASS.
- **T301-016:** Outcome is treated as proof it was foreseeable → FORESEEABILITY_OVERCLAIM.
- **T301-017:** Information availability time differs from event time and is retained → PASS.
- **T301-018:** Historical beliefs are invented because no record exists → UNKNOWN / FAIL provenance.
- **T301-019:** Decision is evaluated under both decision-time and hindsight sets → PASS.
- **T301-020:** Hindsight regret is mislabeled expected regret → HINDSIGHT_REGRET_MISLABELED.

## C. Query and branch semantics
- **T301-021:** Query specifies antecedent, outcome, target and horizon → PASS.
- **T301-022:** "What if it went differently?" lacks a defined mutation → QUERY_SCOPE_AMBIGUOUS.
- **T301-023:** Branch declares ACTION_ALTERNATIVE and exact action mutation → PASS.
- **T301-024:** Parameter change is mislabeled as structural intervention → BRANCH_TYPE_MISMATCH.
- **T301-025:** Multiple mutations are declared as compound with order → PASS.
- **T301-026:** Unchanged conditions are explicit and preserved → PASS.
- **T301-027:** Unintended baseline conditions also change → INVARIANT_CONDITION_VIOLATION.
- **T301-028:** Minimal-change query is replaced by unconstrained fantasy → FAIL scope.
- **T301-029:** Two branches share text but have different parent versions → distinct identities retained.
- **T301-030:** A branch's mutation list is incomplete → MUTATION_SET_INCOMPLETE.

## D. Baseline, admissibility and simulation receipts
- **T301-031:** Baseline version matches historical evidence cutoff → PASS.
- **T301-032:** Current revised world model silently replaces historical baseline → BASELINE_VERSION_MISMATCH.
- **T301-033:** Solver run receipt includes version, settings and seed → PASS.
- **T301-034:** Simulated branch is treated as physically possible without admissibility receipt → ADMISSIBILITY_UNVERIFIED.
- **T301-035:** Action was outside actor control but treated as controllable → ACTIONABILITY_UNRESOLVED.
- **T301-036:** Parameter and numerical uncertainty are collapsed → UNCERTAINTY_COLLAPSED.
- **T301-037:** Solver output has no provenance → SIMULATION_PROVENANCE_MISSING.
- **T301-038:** Alternative is partially identified and interval is retained → PASS.
- **T301-039:** Cross-formalism comparison has AL-378 equivalence receipt → PASS.
- **T301-040:** Different estimands are compared as equivalent → SEMANTIC_EQUIVALENCE_MISSING.

## E. Factual and alternative outcomes
- **T301-041:** Observed outcome and simulated outcome occupy distinct types → PASS.
- **T301-042:** Simulated outcome is displayed as an observed event → FACTUAL_COUNTERFACTUAL_TYPE_COLLISION.
- **T301-043:** Alternative potential outcome is unobserved for the same unit → POTENTIAL_OUTCOME_UNOBSERVED.
- **T301-044:** Separate comparable unit provides an observed alternative outcome with limitations → PASS.
- **T301-045:** Comparison horizon differs between factual and alternative trajectories → COMPARISON_INCOMPATIBLE.
- **T301-046:** Units differ without declared conversion → COMPARISON_INCOMPATIBLE.
- **T301-047:** Delayed consequences are omitted from the comparison window → PARTIAL.
- **T301-048:** Alternative depends on downstream event that would also change → TEMPORAL_BRANCH_INCONSISTENCY.
- **T301-049:** Simulation uncertainty is retained separately from factual measurement error → PASS.
- **T301-050:** Narrative plausibility is the only evidence of validity → NARRATIVE_VALIDITY_CONFUSION.

## F. Regret, value and responsibility
- **T301-051:** Outcome regret has metric and utility provenance → PASS.
- **T301-052:** Regret score has undocumented weights → UTILITY_PROVENANCE_MISSING.
- **T301-053:** Process quality and outcome quality are reported separately → PASS.
- **T301-054:** Bad outcome automatically implies bad decision process → PROCESS_OUTCOME_COLLAPSED.
- **T301-055:** Decision-time expected regret uses only contemporaneous beliefs → PASS.
- **T301-056:** Hindsight information is used for decision-time expected regret → HINDSIGHT_REGRET_MISLABELED.
- **T301-057:** Opportunity cost declares feasible alternatives and resource assumptions → PASS.
- **T301-058:** Formal online-learning regret is confused with psychological regret → REGRET_TYPE_UNRESOLVED.
- **T301-059:** Regret score is used to infer moral blame without authority/evidence → BLAME_INFERENCE_UNSUPPORTED.
- **T301-060:** Affective regret is inferred from machine outcome score without human report → FAIL affective claim.

## G. Alternative selection, robustness and source monitoring
- **T301-061:** Full candidate alternative set and exclusions are retained → PASS.
- **T301-062:** Only the most regret-inducing alternative is shown → ALTERNATIVE_SELECTION_BIAS.
- **T301-063:** Sensitivity analysis changes ranking and result is preserved → PASS.
- **T301-064:** Model class changes conclusion but uncertainty is hidden → SENSITIVITY_UNRESOLVED.
- **T301-065:** Source labels distinguish observed, inferred, simulated and imagined → PASS.
- **T301-066:** Repeated imagined branch is later recalled as factual → MEMORY_CONTAMINATION_RISK.
- **T301-067:** Memory owner receipt retains separate CounterfactualMemory identity → PASS.
- **T301-068:** Branch details are merged into raw observation record → FAIL source separation.
- **T301-069:** Reconstructed narrative is marked as reconstruction, not replay → PASS.
- **T301-070:** A branch is summarized without preserving parent and mutation references → FAIL provenance.

## H. Lesson transfer and governance
- **T301-071:** Lesson identifies modifiable antecedent and future opportunity → PASS.
- **T301-072:** Lesson depends on an uncontrollable event → ACTIONABILITY_UNRESOLVED.
- **T301-073:** Lesson generalizes beyond simulated domain → TRANSFER_SCOPE_OVERREACH.
- **T301-074:** Candidate lesson routes through AL-387/218 owner contracts → PASS.
- **T301-075:** AL-388 writes a memory entry directly → FAIL authority boundary.
- **T301-076:** AL-388 revises belief based on a simulated outcome → FAIL authority boundary.
- **T301-077:** AL-388 selects next policy/action → FAIL authority boundary.
- **T301-078:** Human decision owner is asked to review value weights where required → PASS.
- **T301-079:** Invalidated branch remains with reason and superseding branch link → PASS.
- **T301-080:** Superseded branch is deleted from provenance → BRANCH_SUPERSESSION_UNRECORDED.

## I. Final dossier and adversarial cases
- **T301-081:** Dossier contains factual anchor, decision-time set, branch, mutation and solver provenance → PASS.
- **T301-082:** Dossier distinguishes simulation, identification and unconstrained imagination → PASS.
- **T301-083:** Fluent narrative conceals missing causal/admissibility receipts → NARRATIVE_VALIDITY_CONFUSION.
- **T301-084:** Final verdict is read-only and explicitly states that alternative did not become factual history → PASS.

## Coverage mapping

- T301-001–010: INV388-01–07, 31–33, 43–44.
- T301-011–020: INV388-03–05, 22–23, 42.
- T301-021–030: INV388-06–10, 29.
- T301-031–040: INV388-11–18, 28–29.
- T301-041–050: INV388-15–19, 26, 29–30.
- T301-051–060: INV388-20–25, 42.
- T301-061–070: INV388-27–33, 43.
- T301-071–080: INV388-34–44.
- T301-081–084: INV388-01–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
