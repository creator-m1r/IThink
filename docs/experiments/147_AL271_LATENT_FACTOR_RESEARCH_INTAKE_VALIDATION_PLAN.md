# EXP-147 — AL-271 Evidence-Gated Latent-Factor Research Intake

**Experiment ID:** EXP-147  
**Algorithm:** AL-AR04-271  
**Pipeline stage:** AL-123-07  
**Status:** NOT_STARTED  
**Harness:** `AGI_php/tests/al271_latent_factor_research_intake_compiler.php`  
**Authored assertions:** 54 (34 direct checks + 20 rejection scenarios); NOT RUN  
**PHP lint:** NOT RUN  
**GitHub Actions/CI:** NOT INVOKED  
**Execution:** no physical, simulated or external experiment.

## Objective

**Architecture correction:** AL-089 is not a latent-factor discovery competence. The AL-241 retrospective audit identifies AL-089 as emergency authority/safe-stop ownership. Candidate generation and model comparison are assigned to AL-122-07/08; AL-164 owns dynamic-state reconstruction after model contracts exist; AL-210 owns multi-method construct validity. EXP-147 validates the corrected AL-122 route.

Validate AL-271's narrow integration contract: recompute and verify AL-270 parent digest and original input manifests; preserve one-to-one observation lineage; select only AL-270 coverage-gap rows; group exact context records deterministically; require a complete AL-122/AL-130 alternative-explanation audit; enforce a predeclared residual baseline and frozen, unused holdout; emit intake-only routing to the verified AL-122-07/08 ownership boundary without generating latent entities, causal edges, hypotheses or knowledge updates.

## Fixture design

The fixture contains three observations under one AL-270 candidate. Two are coverage-gap observations in the same exact candidate/time-window/conditions group but have distinct variable/outcome/unit dimensions. One is compatible and must be excluded. Prediction and observation arrays are sealed into AL-270-style canonical input manifests. A seven-class alternative audit includes evidence and review references. The holdout protocol is frozen before candidate generation and declared unused.

Variants alter alternative audit statuses, baseline status, holdout flags, parent digest, input manifests, observation-result coverage, candidate identity and grouping context.

## Forty scenarios

1. Accept valid AL-270 parent assessment.
2. Reject invalid parent format.
3. Reject invalid parent algorithm identity.
4. Reject tampered parent assessment digest.
5. Reject closed-world parent assumption.
6. Accept exact observation manifest digest.
7. Reject tampered observation manifest digest.
8. Accept exact prediction manifest digest.
9. Reject tampered prediction manifest digest.
10. Reject observation count mismatch.
11. Reject prediction count mismatch.
12. Reject malformed alternative audit envelope.
13. Reject missing alternative audit class.
14. Reject unknown alternative audit class.
15. Reject duplicate alternative audit class.
16. Reject invalid alternative status.
17. Reject assessed alternative without evidence refs.
18. Reject assessed alternative without review ref.
19. Preserve UNKNOWN alternative as blocking.
20. Preserve NOT_ASSESSED alternative as blocking.
21. Block when measurement artifact is assessed present.
22. Block when selection bias is assessed present.
23. Block when source dependence is assessed present.
24. Block when regime shift is assessed present.
25. Block when known functional-form/interactions remain present.
26. Block when parameter mismatch remains present.
27. Block when stochastic/multiple-search alternative remains present.
28. Reject malformed holdout protocol.
29. Reject missing residual baseline status.
30. Block readiness when residual baseline is not established.
31. Reject missing holdout references.
32. Block when holdout was not frozen before candidate generation.
33. Block when holdout was used for candidate generation.
34. Reject duplicate original observation IDs.
35. Reject duplicate/unknown parent result IDs or incomplete result coverage.
36. Reject parent/original candidate identity mismatch.
37. Include only unexplained-by-all-in-scope-model observations.
38. Group exact context and preserve all observed dimensions and evidence refs.
39. Keep different contexts/time windows in separate intake cases.
40. Verify deterministic digest and all no-discovery/no-causal/no-authorization/no-promotion boundaries.

## Acceptance criteria

EXP-147 may be completed only after the focused harness and PHP lint actually run, each scenario has retained execution evidence, and an independent reviewer confirms:
- the AL-270 input lineage is exact;
- a ready intake case is not represented as a discovered latent factor;
- co-occurrence is not represented as correlation or causation;
- alternative explanations and holdout controls cannot be bypassed;
- no active knowledge or model is modified.

The current harness contains 54 authored assertions. They are NOT execution evidence. The 40 planned scenarios are NOT PASSED.

## Scientific boundaries

This experiment validates software contracts and deterministic routing only. It does not validate AL-122-07/08 scientific candidate-generation and model-comparison methods, AL-122's causal inference, AL-130's fault diagnosis, measurement instruments, selection assumptions, statistical residual structure, latent variable existence or causal graph identifiability. It does not establish an AGI capability.
