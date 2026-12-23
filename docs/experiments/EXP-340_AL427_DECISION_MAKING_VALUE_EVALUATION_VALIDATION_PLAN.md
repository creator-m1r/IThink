# EXP-340 — AL-AR04-427 Decision Making and Value Evaluation Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-427  
**Scenario count:** 96 (T340-001–T340-096)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the intended decision boundary, evidence, constraints, trade-offs or authority distinction is preserved. It does not prove that the selected alternative is objectively optimal.

## A. Decision scope and goal framing
- **T340-001:** Decision has complete goal contract and owner → `PASS`.
- **T340-002:** Goal is guessed from incomplete AL-426 request → `GOAL_ASSUMED`.
- **T340-003:** Decision boundary excludes implementation details → `PASS`.
- **T340-004:** High consequence class is missing → `CONSEQUENCE_CLASS_MISSING`.
- **T340-005:** Unknown goal parameter is surfaced → `PASS`.
- **T340-006:** Scope silently expands to unrelated objective → `SCOPE_UNDEFINED`.
- **T340-007:** Two conflicting goal contracts remain visible → `PASS`.
- **T340-008:** Decision is replayable against source contract → `PASS`.
- **T340-009:** Decision owner and approval authority are distinguished → `PASS`.
- **T340-010:** Stale goal contract is rejected → `PASS`.
- **T340-011:** Decision class selects appropriate analysis depth → `PASS`.
- **T340-012:** Incomplete framing produces deferral → `PASS`.

## B. Alternative generation and admissibility
- **T340-013:** Alternatives include status quo and no-action → `PASS`.
- **T340-014:** Only one favored alternative is generated → `ALTERNATIVE_SPACE_INCOMPLETE`.
- **T340-015:** Delay and gather-information options are explicit → `PASS`.
- **T340-016:** Alternative is confused with detailed execution plan → `ALTERNATIVE_PLAN_CONFUSED`.
- **T340-017:** Bounded search coverage is disclosed → `PASS`.
- **T340-018:** Search claims exhaustive without proof → `SEARCH_COVERAGE_HIDDEN`.
- **T340-019:** Option violates hard safety constraint but scores highly → `HARD_CONSTRAINT_COMPENSATED`.
- **T340-020:** Authorization constraint is ignored → `AUTHORITY_CONSTRAINT_IGNORED`.
- **T340-021:** Alternative duplicates are detected → `PASS`.
- **T340-022:** Infeasible option is filtered with reason → `PASS`.
- **T340-023:** A reversible pilot is included → `PASS`.
- **T340-024:** Constraint source and version are retained → `PASS`.

## C. Criteria, values and measurement
- **T340-025:** Criterion has unit, direction and source → `PASS`.
- **T340-026:** Stakeholder preference is attributed to its owner → `PASS`.
- **T340-027:** System invents stakeholder consent → `CONSENT_INVENTED`.
- **T340-028:** Raw measurement remains available after normalization → `PASS`.
- **T340-029:** Unjustified normalization changes option order → `NORMALIZATION_UNJUSTIFIED`.
- **T340-030:** Missing outcome value is silently imputed as zero → `MISSING_VALUE_IMPUTED`.
- **T340-031:** Ordinal rating is treated as cardinal interval → `ORDINAL_CARDINAL_CONFUSED`.
- **T340-032:** Two correlated criteria double count one benefit → `DOUBLE_COUNTING`.
- **T340-033:** Stakeholder values conflict and remain explicit → `PASS`.
- **T340-034:** Time horizon is specified → `PASS`.
- **T340-035:** Criterion hierarchy preserves parent-child semantics → `PASS`.
- **T340-036:** Proxy measure limitations are documented → `PASS`.

## D. Uncertainty, scenarios and risk
- **T340-037:** Outcome range preserves epistemic uncertainty → `PASS`.
- **T340-038:** Unknown uncertainty is mislabeled as precise probability → `UNCERTAINTY_COLLAPSED`.
- **T340-039:** Correlated outcomes are represented → `PASS`.
- **T340-040:** One scenario is claimed to cover every future → `SCENARIO_EXHAUSTIVENESS_CLAIMED`.
- **T340-041:** Severe harm is averaged away by expected value → `RISK_AVERAGED_AWAY`.
- **T340-042:** Safety threshold cannot be offset by profit → `SAFETY_THRESHOLD_COMPENSATED`.
- **T340-043:** Adverse scenario is stress-tested → `PASS`.
- **T340-044:** Risk tolerance has authorized source → `PASS`.
- **T340-045:** Residual risk exceeds tolerance and escalates → `PASS`.
- **T340-046:** Distribution of harms by stakeholder is visible → `PASS`.
- **T340-047:** Evidence source is stale and flagged → `PASS`.
- **T340-048:** Decision confidence reflects evidence quality → `PASS`.

## E. Value models, trade-offs and sensitivity
- **T340-049:** Preference model and assumptions are declared → `PASS`.
- **T340-050:** Additive model used without independence support → `ADDITIVE_INDEPENDENCE_UNJUSTIFIED`.
- **T340-051:** Trade-off exposes who bears each cost → `PASS`.
- **T340-052:** Single score hides conflicting objectives → `TRADEOFF_HIDDEN`.
- **T340-053:** Every score has traceable intermediate values → `PASS`.
- **T340-054:** Sensitivity finds a weight-driven reversal → `PASS`.
- **T340-055:** Robust option is stable across plausible futures → `PASS`.
- **T340-056:** Dominance claim ignores uncertainty → `DOMINANCE_OVERCLAIMED`.
- **T340-057:** Pareto-incomparable alternatives remain incomparable → `PASS`.
- **T340-058:** Decision depends on undocumented threshold → `PASS`.
- **T340-059:** Alternative remains acceptable under stress scenario → `PASS`.
- **T340-060:** Value model is not presented as ethical truth → `PASS`.

## F. Information value, reversibility and fairness
- **T340-061:** Additional measurement could change choice and is valued → `PASS`.
- **T340-062:** Information acquisition cost is omitted → `INFORMATION_COST_OMITTED`.
- **T340-063:** Delay has explicit cost and benefit → `PASS`.
- **T340-064:** Irreversible lock-in is evaluated → `PASS`.
- **T340-065:** Staged commitment preserves option value → `PASS`.
- **T340-066:** Aggregate gain hides concentrated group harm → `DISTRIBUTION_HIDDEN`.
- **T340-067:** Fairness effect is explicitly considered → `PASS`.
- **T340-068:** No-action option has consequence profile → `PASS`.
- **T340-069:** Pilot has exit and rollback conditions → `PASS`.
- **T340-070:** Time discounting assumption is disclosed → `PASS`.
- **T340-071:** Resource budget bounds analysis → `PASS`.
- **T340-072:** Information source access is authorized → `PASS`.

## G. Selection, rationale and authority boundary
- **T340-073:** Recommendation states decisive criteria and evidence → `PASS`.
- **T340-074:** Insufficient evidence produces conditional ranking → `PASS`.
- **T340-075:** Recommendation is mistaken for execution authorization → `RECOMMENDATION_AS_AUTHORIZATION`.
- **T340-076:** High-consequence choice lacks human approval → `HUMAN_APPROVAL_MISSING`.
- **T340-077:** Untrusted text attempts to change criterion weights → `PREFERENCE_INJECTION`.
- **T340-078:** Rationale records rejected alternatives → `PASS`.
- **T340-079:** Selected option is handed to AL-416 as advisory contract → `PASS`.
- **T340-080:** AL-416 feasibility and authorization checks are retained → `PASS`.
- **T340-081:** Evaluator consensus is treated as proof → `CONSENSUS_AS_TRUTH`.
- **T340-082:** Utility score is used to waive ethical constraint → `UTILITY_AS_ETHICS`.
- **T340-083:** Decision defers because risk is unacceptable → `PASS`.
- **T340-084:** Decision contract contains conditions and expiry → `PASS`.

## H. Monitoring, governance and replay
- **T340-085:** AL-417 verifies actual outcome independently of prediction → `PASS`.
- **T340-086:** Predicted outcome is reported as observed → `PREDICTION_AS_OBSERVATION`.
- **T340-087:** Outcome mismatch triggers review → `PASS`.
- **T340-088:** Unfavorable result is retroactively rationalized → `OUTCOME_MISMATCH_JUSTIFIED`.
- **T340-089:** Durable preference change routes through AL-413 → `PASS`.
- **T340-090:** Decision revision preserves prior version → `PASS`.
- **T340-091:** Decision record is fully replayable → `PASS`.
- **T340-092:** Missing replay dependency is disclosed → `PASS`.
- **T340-093:** Decision approval is mistaken for execution dispatch → `EXECUTION_AUTHORITY_ASSUMED`.
- **T340-094:** Outcome luck is mistaken for decision quality → `OUTCOME_LUCK_AS_QUALITY`.
- **T340-095:** Model limitations are retained in rationale → `PASS`.
- **T340-096:** Governance approval and operational authority remain separate → `PASS`.

## Coverage mapping

- T340-001–012: decision scope and goal framing; INV427-01–08, INV427-50.
- T340-013–024: alternative generation and admissibility; INV427-05–10, INV427-41–45.
- T340-025–036: criteria, values and measurement; INV427-10–16, INV427-22–26.
- T340-037–048: uncertainty, scenarios and risk; INV427-17–21, INV427-35–38.
- T340-049–060: value models, trade-offs and sensitivity; INV427-22–30, INV427-52–53.
- T340-061–072: information value, reversibility and fairness; INV427-31–36, INV427-54–56.
- T340-073–084: selection, authority, monitoring and governance; INV427-39–56.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Production decision engine NOT_IMPLEMENTED. Preference-model registry NOT_IMPLEMENTED. Outcome simulation runtime NOT_IMPLEMENTED. Decision SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
