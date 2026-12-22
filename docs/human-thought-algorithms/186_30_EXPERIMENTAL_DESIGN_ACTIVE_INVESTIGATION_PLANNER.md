# AL-186.30 — Experimental Design and Active Investigation Planner

**ID:** AL-186.30  
**Version:** 1.0.0  
**Component:** `AGI_php/src/ExperimentalDesignActiveInvestigationPlanner.php`  
**Parent:** AL-186.29 Evidence Synthesis and Contradiction Resolution Framework  
**Validation:** EXP-118, T18630-01–T18630-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.30 converts a research question, a set of competing hypotheses, explicit candidate experiment designs and declared resource/safety constraints into an auditable comparative plan.

The planner answers:
- Which candidate design can distinguish the largest number of declared hypothesis pairs?
- Which hypothesis pairs remain indistinguishable or have incomplete predictions?
- Which designs violate declared resource, run, cost, duration, control or safety-review constraints?
- Which candidate is preferred under a fully disclosed deterministic ranking policy?
- What must remain unapproved and unexecuted?

This version evaluates and ranks candidate designs supplied by an upstream design generator, a researcher or another approved planning component. It does **not** invent factor levels, construct factorial matrices, infer response models, generate randomization schedules, estimate statistical power, or autonomously create laboratory procedures. These require separate validated design-generation components and domain-specific assumptions.

## 2. Research basis

The NIST/SEMATECH Engineering Statistics Handbook describes design of experiments as deliberate variation of process factors to observe response variables, with planning beginning from objectives and factor selection. It emphasizes that a well-chosen design can increase the information obtained for a given experimental effort.

NIST distinguishes comparative, screening, response-surface and regression-design objectives. The objective and number of factors influence design selection; resource limits and the consequences of incorrect decisions also matter. NIST's process-modeling guidance includes capacity for both primary and alternative models, replication and randomization. Its discussion of randomized blocks explains how known nuisance factors can be blocked while remaining factors are addressed through randomization. NIST also documents situations where classical designs are infeasible and computer-aided designs may be appropriate.

Sources:
- NIST/SEMATECH, What is experimental design?: https://itl.nist.gov/div898/handbook/pri/section1/pri11.htm
- NIST/SEMATECH, How do you select an experimental design?: https://www.itl.nist.gov/div898/handbook/pri/section3/pri33.htm
- NIST/SEMATECH, General design principles for process modeling: https://itl.nist.gov/div898/handbook/pmd/section3/pmd33.htm
- NIST/SEMATECH, Randomized block designs: https://www.itl.nist.gov/div898/handbook/pri/section3/pri332.htm
- NIST/SEMATECH, When classical designs do not work: https://itl.nist.gov/div898/handbook/pri/section5/pri51.htm

The NIST material provides design principles, not a universal algorithm. AL-186.30 therefore records design metadata and compares explicit candidates; it does not pretend that one ranking formula replaces statistical design expertise.

## 3. API

```php
$planner = new ExperimentalDesignActiveInvestigationPlanner();
$report = $planner->plan(
    $researchQuestion,
    $hypotheses,
    $candidateDesigns,
    $constraints
);
```

All collections are ordered lists. Associative objects are used for named fields and prediction maps.

## 4. Research question

Required:
- `question_id`: stable non-empty identifier;
- `description`: precise question to investigate;
- `target_observables`: non-empty list of observable quantities or phenomena.

The question is caller-authored and must remain linked to the unresolved comparison or research issue that motivated it in the integrating layer. This component does not rewrite the question or assert that it is scientifically well-posed.

## 5. Hypothesis model

Each hypothesis requires:
- unique `hypothesis_id`;
- non-empty `statement`;
- associative `predictions` map reserved for future extension and provenance-compatible hypothesis descriptions.

The planner does not derive predictions from prose. Candidate designs carry explicit `predicted_outcomes` keyed by hypothesis ID. A prediction is considered known for discrimination only when its value is a non-empty string. Equal prediction labels mean the caller asserts that the hypotheses predict the same observable outcome under that candidate; different labels mean the caller asserts distinguishable outcomes. These labels are not probabilities, effect sizes, or measured facts.

The prediction map is an intentionally narrow first representation. Rich typed prediction objects, numerical distributions, uncertainty models, causal graphs and conditional predictions require a future version with explicit schemas.

## 6. Candidate design model

Every candidate requires:
- unique `design_id`;
- `design_type`: DISCRIMINATION, COMPARATIVE, SCREENING, FACTORIAL, REPLICATION, CALIBRATION, OBSERVATIONAL or OTHER;
- positive integer `run_count`;
- non-negative finite `estimated_cost`;
- non-negative finite `estimated_duration_hours`;
- lists `factors`, `resources`, `controls`, `prohibited_condition_exposure`;
- associative `predicted_outcomes`;
- `safety_review_status`.

Safety review statuses:
- `NOT_REVIEWED`;
- `REQUIRES_REVIEW`;
- `REVIEWED_WITH_RESTRICTIONS`;
- `REVIEWED`.

Only `REVIEWED` candidates pass the planner's safety-review eligibility gate. This is a recorded review status, not a permission to execute. The plan output always has `execution_authorized = false`.

The component records factors and controls as supplied. It does not infer that a factor is safe, controllable, measurable, randomized, blocked, calibrated or independent. Such claims require explicit structured metadata and a domain-specific reviewer.

## 7. Constraints

Optional constraints:
- `max_runs`: maximum permitted run count;
- `max_cost`: budget in the caller's declared cost unit;
- `max_duration_hours`: time budget;
- `available_resources`: resources confirmed as available;
- `required_controls`: mandatory controls that each eligible candidate must contain;
- `prohibited_conditions`: conditions that must not be exposed in a candidate.

No currency conversion, resource substitution, duration estimation, safety classification or cost estimation is performed. Cost and duration must be estimated upstream and retain their provenance in the integrating research record.

## 8. Feasibility gates

A candidate becomes ineligible when any declared gate fails:
1. run budget exceeded;
2. cost budget exceeded;
3. duration budget exceeded;
4. required resource unavailable;
5. required control missing;
6. prohibited condition exposure present;
7. safety review is not complete.

Every failure is returned as an explicit reason. A candidate is not silently removed from the report. An ineligible candidate remains visible with its reasons and its computed discrimination diagnostics, if structurally valid.

## 9. Hypothesis discrimination

For every unordered pair of hypotheses:
- if both have a non-empty predicted outcome label and the labels differ, increment `distinguished_hypothesis_pairs`;
- if either prediction is absent or invalid for the candidate, increment `unknown_prediction_pairs`;
- if both labels are equal, the candidate does not distinguish that pair.

This is a deterministic count of caller-declared distinctions. It is not expected information gain, Shannon entropy, Bayesian utility, statistical power, likelihood, posterior probability or a guarantee that an experiment will separate the hypotheses in real data.

The planner never invents prediction labels and never fills missing predictions with a default outcome.

## 10. Deterministic ranking policy

Candidate ordering is lexicographic:
1. eligible before ineligible;
2. more distinguished hypothesis pairs first;
3. fewer unknown prediction pairs first;
4. fewer experimental runs first;
5. lower estimated cost first;
6. shorter estimated duration first;
7. lexicographically smaller stable design ID as final tie-breaker.

The complete policy is returned in `ranking_policy`. This is a transparent prioritization policy, not a universal optimum. The user or future policy component may choose a different objective after documenting why.

No arbitrary weighted sum combines information, cost, time and safety. Eligibility is a hard gate, not a score component.

## 11. Output

Top-level statuses:
- `PLANNED`: inputs passed structural validation and candidates were evaluated;
- `INVALID_INPUT`: required top-level input shape or question data is invalid;
- `INVALID_GRAPH`: hypothesis, candidate, constraint or reference validation failed.

For each candidate, output includes:
- stable design ID and type;
- eligibility and every ineligibility reason;
- distinguished and unknown hypothesis-pair counts;
- run count, estimated cost and duration;
- recorded safety review status;
- prediction coverage;
- explicit statement that predictions were caller supplied;
- `execution_authorized = false`.

The top-level report includes all candidates, the number eligible, the preferred eligible candidate ID (or null), ranking policy, and explicit epistemic and execution boundaries.

## 12. Active investigation cycle

The integrating IThink workflow should connect AL-186.30 to earlier components:

1. AL-186.27 provides evidence and claim provenance.
2. AL-186.28 provides multidimensional quality and recorded independence analysis.
3. AL-186.29 identifies comparison conflicts and preserves competing explanations.
4. A question-construction stage creates a precise research question and explicit hypotheses.
5. A design-generation stage proposes alternative candidate designs with factors, levels, controls, predictions, resources and estimates.
6. AL-186.30 checks declared feasibility and ranks candidates.
7. A human reviewer inspects the plan, verifies safety and approves or rejects execution separately.
8. The approved experiment receives a stable experiment ID and is registered in AL-186.26 before execution.
9. Actual observations, including null, negative, failed and inconclusive outcomes, are appended as immutable artifacts and events.
10. AL-186.27 links the resulting evidence to claims; AL-186.28 and AL-186.29 reassess quality, independence and contradictions.

An experiment must not be executed merely because it ranks first. A preferred candidate is a recommendation under declared inputs and constraints, not authorization.

## 13. Negative, null and failed outcomes

The planner requires downstream integrations to preserve:
- no observable effect;
- result inconsistent with every declared prediction;
- instrument or process failure;
- missing or invalid measurement;
- protocol deviation;
- incomplete run;
- inconclusive result.

These outcomes are distinct. A failed instrument is not evidence that a scientific hypothesis is false. A null result is not automatically proof of absence. The archive must retain raw records, protocol version, deviations, calibration and analysis provenance.

## 14. Error handling

Structured issues identify invalid question fields, duplicate hypothesis/design IDs, malformed predictions, invalid estimates, malformed constraints, invalid design type, invalid safety-review status and invalid serialization.

No successful planning result is returned if structural validation fails.

## 15. Procedures AL18630.01–AL18630.40

01. Validate research question identifier. 02. Require research question description. 03. Require target observables. 04. Require a non-empty hypothesis list. 05. Require candidate design list. 06. Validate unique hypothesis IDs. 07. Require hypothesis statements. 08. Validate hypothesis prediction map shape. 09. Validate unique design IDs. 10. Validate design type. 11. Validate positive run count. 12. Validate finite non-negative cost. 13. Validate finite non-negative duration. 14. Validate factor list. 15. Validate resource list. 16. Validate control list. 17. Validate prohibited-exposure list. 18. Validate predicted-outcome map. 19. Validate safety-review status. 20. Validate run budget. 21. Validate cost budget. 22. Validate duration budget. 23. Validate available resources. 24. Validate required controls. 25. Validate prohibited conditions. 26. Detect run-budget violations. 27. Detect cost-budget violations. 28. Detect duration violations. 29. Detect unavailable resources. 30. Detect missing required controls. 31. Detect prohibited condition exposure. 32. Require completed safety review for eligibility. 33. Count hypothesis pairs with distinct predictions. 34. Count pairs with unknown predictions. 35. Preserve equal-prediction pairs as not distinguished. 36. Rank eligible candidates by declared lexicographic policy. 37. Preserve ineligible candidates and reasons. 38. Emit preferred candidate without execution authorization. 39. Require downstream archival of negative and failed results. 40. Emit explicit non-claims and provenance boundaries.

## 16. Invariants INV18630-01–INV18630-40

01. Research question has stable ID. 02. Question description is retained. 03. Target observables are explicit. 04. Hypotheses are explicit. 05. Hypothesis IDs are unique. 06. Hypothesis statements are preserved. 07. Predictions are never inferred from prose. 08. Candidate designs are explicit records. 09. Candidate IDs are unique. 10. Design type is declared. 11. Run count is positive. 12. Cost estimate is finite and non-negative. 13. Duration estimate is finite and non-negative. 14. Factors remain caller supplied. 15. Resources remain caller supplied. 16. Controls remain caller supplied. 17. Prohibited exposures remain visible. 18. Safety review status is explicit. 19. Missing safety review blocks eligibility. 20. Review status is not execution permission. 21. Resource constraints are explicit. 22. Budget constraints are explicit. 23. Required controls are enforced. 24. Prohibited conditions are enforced. 25. Ineligible candidates are not hidden. 26. Ineligibility reasons are preserved. 27. Predictions are caller supplied. 28. Missing predictions remain unknown. 29. Equal predictions do not distinguish a pair. 30. Distinct predictions count only declared discrimination. 31. Discrimination count is not probability. 32. Discrimination count is not information gain. 33. Ranking policy is returned. 34. Ranking is deterministic. 35. No weighted utility is invented. 36. No experiment is executed. 37. No hypothesis is declared true. 38. Negative results must be archived. 39. Failed runs are not scientific falsification. 40. Human authorization remains separate.

## 17. Test scenarios T18630-01–T18630-40

01. Missing question ID rejected. 02. Missing question description rejected. 03. Empty target observables rejected. 04. Empty hypotheses rejected. 05. Empty candidate designs rejected. 06. Duplicate hypothesis ID rejected. 07. Missing hypothesis statement rejected. 08. Invalid prediction map rejected. 09. Duplicate design ID rejected. 10. Unknown design type rejected. 11. Zero run count rejected. 12. Negative cost rejected. 13. Infinite cost rejected. 14. Negative duration rejected. 15. Invalid factor list rejected. 16. Invalid resource list rejected. 17. Invalid controls list rejected. 18. Invalid prohibited exposure list rejected. 19. Invalid predicted outcome map rejected. 20. Unknown safety-review status rejected. 21. Run budget violation marks candidate ineligible. 22. Cost budget violation marks candidate ineligible. 23. Duration budget violation marks candidate ineligible. 24. Unavailable resource marks candidate ineligible. 25. Missing required control marks candidate ineligible. 26. Prohibited condition marks candidate ineligible. 27. Unreviewed safety status marks candidate ineligible. 28. Reviewed candidate is not execution-authorized. 29. Distinct predictions distinguish a hypothesis pair. 30. Equal predictions do not distinguish a pair. 31. Missing prediction increments unknown pair count. 32. More distinguished pairs rank earlier among eligible designs. 33. Fewer unknown pairs break a tie. 34. Fewer runs break a tie. 35. Cost breaks a remaining tie. 36. Duration breaks a remaining tie. 37. Stable design ID breaks a complete tie. 38. Ineligible candidates remain in output. 39. No candidate is automatically executed. 40. No hypothesis truth is established and negative outcomes remain archival obligations.

## 18. Complexity

Let H be hypothesis count, D candidate design count, and F the total factor/control/resource metadata size. Validation is O(H + D + F). For each candidate, pairwise hypothesis discrimination is O(H²); total discrimination is O(D·H²). Sorting candidate evaluations is O(D log D). Memory is O(H + D + F).

This initial version does not generate a combinatorial design matrix. It only evaluates a finite caller-provided candidate set, avoiding hidden exponential search and unreviewed assumptions about feasible factor combinations.

## 19. Acceptance and maturity

Acceptance requires manual review of prediction semantics, candidate eligibility gates, safety-review handling, lexicographic ranking, resource/budget checks, and integration with the immutable archive. PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.30 remains L1.

**Conclusion:** AL-186.30 gives IThink a deterministic and inspectable way to prioritize alternative investigations by declared hypothesis discrimination and explicit constraints, while preserving uncertainty, negative-result obligations and human control over experiment execution.
