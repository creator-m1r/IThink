# AL-186.53 — Inference Rule Semantics and AND/OR Proof Calculus

**Status:** implementation draft; static review only.  
**Parent:** AL-186.52 / PR #43.  
**Component:** `AGI_php/src/InferenceRuleAndOrProofCalculus.php`.  
**EXP-118:** T18653-01–T18653-40, global scenario numbers 1895–1934.

## 1. Purpose

Introduce explicit inference-rule semantics so the system can distinguish conjunction inside a rule from alternative rules deriving the same conclusion.

- One rule's premise list is AND: every listed premise must be established.
- Multiple rules with the same conclusion are OR: any one complete rule can establish that conclusion.
- Explicit known facts are base supports.

This is a finite positive rule system. It does not yet support negation, defaults, exceptions, non-monotonic reasoning, probabilities or closed-world inference.

## 2. Data model

Known facts: an explicit list of stable proposition identifiers.

Rule:
- `rule_id`: unique non-empty identifier;
- `conclusion_id`: proposition established by the rule;
- `premises`: list of proposition identifiers, interpreted conjunctively.

An empty premise list is an explicit axiom in this model and derives its conclusion without base facts. This is a powerful operation and callers must only supply such rules when an axiom is intended. Rule provenance and authority are caller-owned data and future extensions.

## 3. Proof-set calculation

For a proposition P:
1. If P is a known fact, return the singleton support set {P}.
2. Otherwise inspect every rule concluding P.
3. For each rule, recursively obtain proof sets for each premise.
4. Combine premise sets by Cartesian product (AND).
5. Combine complete rule alternatives (OR).
6. Deduplicate sets and remove strict supersets.
7. Stop at explicit derivation budget and mark result INCOMPLETE.

The returned sets are inclusion-minimal under the declared positive rules and within the explored bounded search. Cyclic proof branches terminate without deriving themselves. A separate acyclic alternative can still derive the target.

## 4. Counterfactual fact ablation

The counterfactual operation removes selected known fact identifiers from a temporary input list and runs the same calculus again. It compares derivability and minimal premise sets. Rules and caller inputs remain unchanged.

This is a model-level ablation, not a physical intervention or a claim about real-world causation.

## 5. Assurance boundaries

A derivation is valid relative to the supplied rules and facts. The engine does not establish:
- that a rule is sound or applicable in reality;
- that a base fact is true;
- that sources are independent;
- that the knowledge base is complete;
- that a causal relationship exists.

No rule confidence, automatic source ranking, hypothesis deletion or winner selection is introduced.

## 6. Complexity and limits

Proof-set generation can grow combinatorially due to Cartesian products of premise alternatives. The derivation budget bounds combination work. Inclusion-minimal filtering is quadratic in the number of candidate sets and proportional to set size. Memoization reuses proposition results within one call. Recursive depth depends on rule graph depth. Cyclic branches are cut using the active recursion stack.

## 7. EXP-118 scenarios T18653-01–T18653-40

01. Empty fact/rule set does not derive target. 02. Known target fact derives directly. 03. One-premise rule derives conclusion. 04. Two-premise rule requires both facts. 05. Missing one AND premise prevents that rule. 06. Alternative rules implement OR. 07. Either alternative rule can derive target. 08. Multiple alternatives produce multiple support sets. 09. Duplicate premise IDs are normalized. 10. Duplicate rule IDs are reported. 11. Invalid rule shape is reported. 12. Invalid premise identifier is reported. 13. Invalid known fact identifier is reported. 14. Empty-premise rule acts as explicit axiom. 15. Axiom behavior is documented. 16. A known fact takes direct support path. 17. Direct fact and derived support alternatives coexist. 18. Superset support sets are removed. 19. Equal support sets deduplicate. 20. Multi-premise AND creates Cartesian combinations. 21. Multiple OR rules combine alternatives. 22. Recursive derivation terminates on cycle. 23. Cyclic branch does not self-derive. 24. Acyclic alternative remains usable beside a cycle. 25. Derivation budget is validated. 26. Budget exhaustion reports INCOMPLETE. 27. Untruncated derivation reports DERIVED. 28. No derivation reports NOT_DERIVED. 29. Counterfactual removal of required fact breaks derivability. 30. Removing one alternative premise preserves other OR route. 31. Removing irrelevant fact preserves result. 32. Counterfactual reports lost support sets. 33. Counterfactual reports gained support sets if applicable. 34. Original known facts are not mutated. 35. Original rules are not mutated. 36. No rule soundness is claimed. 37. No real-world truth is claimed. 38. No source independence is claimed. 39. Repeated calls are deterministic. 40. Human review of rules and evidence remains required.

All scenarios remain NOT_STARTED until manually executed.

## 8. Maturity

AL-186.53 is L1 implementation draft. Static source/documentation review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run.
