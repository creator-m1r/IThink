# EXP-328 — AL-AR04-415 Unified Logical, Causal & Counterfactual Reasoning Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-415  
**Scenario count:** 84 (T328-001–T328-084)  
**Execution status:** authored plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; CI NOT_RUN by repository rule.

PASS means the specified reasoning integrity obligation is met. It does not prove that the premises describe reality or authorize action.

## A. Formal logic, premises and proof obligations
- **T328-001:** Conclusion is derived from source-linked premises with named inference rules → `PASS`.
- **T328-002:** Undeclared premise is introduced as fact → `UNDECLARED_PREMISE`.
- **T328-003:** Temporary assumption is properly discharged → `PASS`.
- **T328-004:** Assumption remains active after its scope ends → `ASSUMPTION_SCOPE_LEAK`.
- **T328-005:** Inference rule version is recorded → `PASS`.
- **T328-006:** Conclusion is valid only under a missing side condition → `PROOF_OBLIGATION_UNMET`.
- **T328-007:** Forward and backward reasoning converge on same bounded result → `PASS`.
- **T328-008:** Subgoal expansion creates an unbounded dependency cycle → `DEPENDENCY_CYCLE`.
- **T328-009:** Logical object types are consistent across rule application → `PASS`.
- **T328-010:** Type error is silently coerced to fit a rule → `TYPE_COERCION_UNJUSTIFIED`.
- **T328-011:** Contradictory premises remain separately represented → `PASS`.
- **T328-012:** Classical explosion derives arbitrary conclusion from contradiction → `PARACONSISTENCY_FAILURE`.

## B. Problem decomposition, constraints and argumentation
- **T328-013:** Complex target is decomposed into traceable subgoals → `PASS`.
- **T328-014:** Subgoal decomposition drops original safety constraint → `CONSTRAINT_DROPPED`.
- **T328-015:** Constraint propagation records every domain reduction → `PASS`.
- **T328-016:** Constraint conflict is reported with minimal conflict set → `PASS`.
- **T328-017:** Argument graph distinguishes support and rebuttal → `PASS`.
- **T328-018:** Undercutting attack is confused with premise negation → `ATTACK_TYPE_COLLAPSE`.
- **T328-019:** Competing explanations retain discriminating predictions → `PASS`.
- **T328-020:** Explanation ranking relies on undocumented score → `OPAQUE_EXPLANATION_RANK`.
- **T328-021:** Counterexample defeats a universal rule candidate → `PASS`.
- **T328-022:** Counterexample is discarded because it conflicts with favored hypothesis → `COUNTEREXAMPLE_SUPPRESSED`.
- **T328-023:** Bounded search reports resource truncation → `PASS`.
- **T328-024:** Resource exhaustion is misreported as proof of impossibility → `SEARCH_COMPLETENESS_OVERCLAIM`.

## C. Causal structure and identification
- **T328-025:** Temporal succession is not asserted as causal proof → `PASS`.
- **T328-026:** Observed association is mislabeled intervention effect → `OBSERVATION_INTERVENTION_COLLAPSE`.
- **T328-027:** Intervention do(X) is distinguished from conditioning on X → `PASS`.
- **T328-028:** Causal graph edge lacks provenance or status → `CAUSAL_EDGE_UNGROUNDED`.
- **T328-029:** Confounder and mediator roles are distinguished → `PASS`.
- **T328-030:** Collider conditioning bias is recognized in graph review → `PASS`.
- **T328-031:** Unobserved confounding limitation is declared → `PASS`.
- **T328-032:** Non-identifiable query is given unsupported point estimate → `NONIDENTIFIABLE_POINT_ESTIMATE`.
- **T328-033:** Identification conditions are satisfied and recorded → `PASS`.
- **T328-034:** Target population differs from data population without transport argument → `POPULATION_TRANSPORT_UNJUSTIFIED`.
- **T328-035:** Structural mechanism and exogenous variables are versioned → `PASS`.
- **T328-036:** Causal claim exceeds the available design and assumptions → `CAUSAL_OVERCLAIM`.

## D. Counterfactual reasoning
- **T328-037:** Counterfactual query defines factual case and alternative intervention → `PASS`.
- **T328-038:** Counterfactual result is written into observed history → `COUNTERFACTUAL_FACTUALIZED`.
- **T328-039:** Counterfactual conclusion names structural assumptions → `PASS`.
- **T328-040:** Individual counterfactual is inferred from population average alone → `INDIVIDUAL_COUNTERFACTUAL_OVERREACH`.
- **T328-041:** Twin-model construction preserves factual evidence → `PASS`.
- **T328-042:** Alternative intervention changes multiple variables without declaration → `INTERVENTION_SCOPE_DRIFT`.
- **T328-043:** Counterfactual is bounded where point identification fails → `PASS`.
- **T328-044:** Counterfactual certainty is claimed despite unidentified mechanism → `COUNTERFACTUAL_UNIDENTIFIED`.
- **T328-045:** Factual and counterfactual worlds remain separately addressable → `PASS`.
- **T328-046:** Counterfactual comparison respects temporal and unit identity → `PASS`.
- **T328-047:** Hypothetical premise is mistaken for historical event → `HYPOTHETICAL_HISTORY_COLLAPSE`.
- **T328-048:** Counterfactual explanation exposes what would discriminate models → `PASS`.

## E. Simulation, model checking and uncertainty
- **T328-049:** Simulation records model version, initial state and seed → `PASS`.
- **T328-050:** Simulation output is described as direct observation → `SIMULATION_OBSERVATION_COLLAPSE`.
- **T328-051:** Model prediction is compared under aligned boundary conditions → `PASS`.
- **T328-052:** Good fit is treated as proof of causal structure → `FIT_CAUSALITY_OVERCLAIM`.
- **T328-053:** Sensitivity analysis includes model-form alternatives → `PASS`.
- **T328-054:** Only parameter values are varied while structural assumptions are hidden → `SENSITIVITY_INCOMPLETE`.
- **T328-055:** Uncertainty dependencies are preserved during propagation → `PASS`.
- **T328-056:** Unsupported probability is emitted without defined model → `PROBABILITY_UNGROUNDED`.
- **T328-057:** Out-of-domain input triggers qualification → `PASS`.
- **T328-058:** Stochastic simulation can be replayed from recorded seed → `PASS`.
- **T328-059:** Model discrepancy is retained as unresolved evidence → `PASS`.
- **T328-060:** Simulation failure is silently dropped from report → `FAILED_RUN_SUPPRESSED`.

## F. Revision, explanation and information gathering
- **T328-061:** New evidence retracts defeasible conclusion but preserves history → `PASS`.
- **T328-062:** Retraction erases prior reasoning trace → `HISTORY_ERASURE`.
- **T328-063:** Explanation lists premises, rules and assumptions → `PASS`.
- **T328-064:** Explanation hides a failed branch material to conclusion → `FAILED_BRANCH_HIDDEN`.
- **T328-065:** Next experiment distinguishes two live causal hypotheses → `PASS`.
- **T328-066:** Suggested experiment exceeds authority or safety boundary → `UNAUTHORIZED_EXPERIMENT`.
- **T328-067:** Stopping condition explains unresolved uncertainty → `PASS`.
- **T328-068:** No conclusion is forced when evidence is insufficient → `PASS`.
- **T328-069:** Decision alternatives are compared against explicit criteria → `PASS`.
- **T328-070:** Analysis recommendation is mistaken for authorized decision → `AUTHORITY_COLLAPSE`.
- **T328-071:** Reasoning branches merge with explicit conflict reconciliation → `PASS`.
- **T328-072:** Parallel branch provenance is lost during merge → `BRANCH_PROVENANCE_LOSS`.

## G. Reproducibility, governance and integration
- **T328-073:** Full reasoning run can be replayed from immutable inputs → `PASS`.
- **T328-074:** Rule update silently changes historical derivation → `HISTORICAL_RULE_DRIFT`.
- **T328-075:** Generated trace is not used as independent corroboration → `PASS`.
- **T328-076:** System cites its own conclusion as external evidence → `SELF_CORROBORATION`.
- **T328-077:** Unknown and non-identifiable states remain distinct → `PASS`.
- **T328-078:** High-consequence output requests domain review → `PASS`.
- **T328-079:** Reasoning output self-authorizes physical action → `AUTONOMOUS_AUTHORITY_BREACH`.
- **T328-080:** Read-only projections do not mutate knowledge records → `PASS`.
- **T328-081:** Search limit is declared and respected → `PASS`.
- **T328-082:** Resource bound is bypassed without audit record → `RESOURCE_BOUND_BREACH`.
- **T328-083:** Consciousness is claimed from successful reasoning benchmark → `CONSCIOUSNESS_OVERCLAIM`.
- **T328-084:** Integrated dossier includes alternatives, caveats and unresolved items → `PASS`.

## Coverage mapping

- T328-001–012: formal logic, premises and proof obligations; INV415-01–10.
- T328-013–024: decomposition, constraints and argumentation; INV415-11–14, INV415-36, INV415-44–45.
- T328-025–036: causal structure and identification; INV415-15–23.
- T328-037–048: counterfactual reasoning; INV415-24–26, INV415-34, INV415-43.
- T328-049–060: simulation, model checking and uncertainty; INV415-27–33, INV415-45–47.
- T328-061–072: revision, explanation and information gathering; INV415-34–43.
- T328-073–084: reproducibility, governance and integration; INV415-35–50. T328-074 covers versioned rule/model history (INV415-49); T328-083 covers the consciousness/non-universality boundary (INV415-50).

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
