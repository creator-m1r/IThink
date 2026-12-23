# EXP-148 — AL-272 Typed Latent-Candidate and Model-Comparison Preflight

**Experiment ID:** EXP-148  
**Algorithm:** AL-AR04-272  
**Status:** NOT_STARTED  
**Harness:** `AGI_php/tests/al272_latent_candidate_comparison_preflight_compiler.php`  
**Authored assertions:** 81 (39 check assertions + 42 rejection scenarios); NOT RUN  
**PHP lint:** NOT RUN  
**GitHub Actions/CI:** NOT INVOKED  
**Execution:** no statistical model fit; no physical, simulated or external experiment.

## Objective

Validate the AL-272 software boundary between AL-271 evidence-gated intake and the existing scientific procedures AL-122-07/08. The compiler must verify parent lineage, reproducible residual evidence and its provenance, candidate records with domain basis/assumptions/influence paths/falsifiable implications, a no-latent baseline, candidate model comparability, explicit scoring assumptions, preregistration and holdout controls.

The test does not evaluate whether any proposed candidate is scientifically true or whether a latent factor exists.

## Fixture

A sealed AL-271 intake case contains two observed dimensions. Four residual records are linked to original observation IDs, two variables, explicit units, time keys, finite time order, residual formula and evidence references. A typed mathematical latent-variable proposal includes two influence paths, assumptions, domain evidence and falsifiable implications. The comparison protocol contains a no-latent baseline, a candidate model, common model/target/data contracts, MDL and cross-validation criteria, and frozen holdout controls.

The fixture is a software-contract fixture, not evidence of a real common cause.

## Forty scenarios

1. Accept valid AL-271 intake.
2. Reject invalid parent intake format.
3. Reject tampered intake digest.
4. Reject missing intake case.
5. Reject blocked intake case.
6. Reject altered latent-factor epistemic status.
7. Accept verified residual evidence.
8. Reject non-reproducible residual status.
9. Reject unknown residual-pattern status.
10. Reject absent shared-dependence assessment.
11. Reject uncleared measurement audit.
12. Reject uncleared selection audit.
13. Reject residual evidence for another case.
14. Reject missing residual formula reference.
15. Reject duplicate residual IDs.
16. Reject residual observation outside intake.
17. Reject residual variable outside intake dimensions.
18. Reject residual unit mismatch.
19. Reject missing time order.
20. Reject non-finite time order.
21. Reject non-finite residual value.
22. Reject formula-reference mismatch.
23. Reject missing per-record evidence reference.
24. Reject missing residual dimension coverage.
25. Reject residual-set digest mismatch.
26. Reject empty candidate registry.
27. Reject duplicate candidate IDs.
28. Reject unsupported candidate type.
29. Reject unsupported representation kind.
30. Reject candidate with fewer than two target variables.
31. Reject candidate target outside residual set.
32. Reject missing domain basis or derivation trace.
33. Reject missing assumptions or assumption evidence.
34. Reject missing influence path coverage.
35. Reject missing falsifiable implication.
36. Reject missing no-latent baseline.
37. Reject candidate model with mismatched target/variables/model class/preprocessing/loss.
38. Reject candidate without a model and model with unknown candidate ID.
39. Reject holdout leakage or missing preregistration.
40. Reject missing MDL encoding/penalty, Bayesian prior/likelihood or predictive metric/split specification.

## Acceptance criteria

EXP-148 may be completed only after the focused harness and PHP lint actually run, every scenario has retained execution evidence, and an independent reviewer verifies:
- parent intake lineage and residual digest handling;
- explicit separation between mathematical latent variables and real-world entity hypotheses;
- complete candidate assumptions, influence paths and falsifiable implications;
- fair comparison of a no-latent baseline and candidate models on the same target/data/model contract;
- no holdout leakage;
- no scores, rankings, probabilities or scientific claims emitted by the preflight compiler.

The 77 assertions are authored checks, not execution evidence. The 40 planned scenarios are NOT PASSED.

## Scientific boundaries

AL-272 validates typed contracts and deterministic preflight only. It does not execute AL-122-07/08, fit factor models, estimate covariance/correlation, calculate MDL or Bayesian scores, infer causal graphs, assess identifiability from raw data, or validate AL-130, AL-164 or AL-210. It does not establish a real-world latent entity or an AGI capability.
