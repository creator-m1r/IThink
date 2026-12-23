# Research 71 — Selective Retrieval, Memory Competition & Active Forgetting

**Research ID:** 71  
**Related architecture:** AL-AR04-372  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

What is known about competition among memories, selective retrieval, inhibitory accounts of forgetting, interference-based alternatives, and the potential adaptive benefits/costs of reducing competitor accessibility? Which findings can responsibly inform an auditable software availability model?

Research 71 is not a specification for a biological inhibition emulator. It deliberately distinguishes observed behavior from competing causal explanations.

## 2. Active forgetting and inhibitory control

Anderson, M. C., & Hulbert, J. C. (2021). **Active Forgetting: Adaptation of Memory by Prefrontal Control.** *Annual Review of Psychology*, 72, 1–36.  
https://doi.org/10.1146/annurev-psych-072720-094140

The review surveys active forgetting accounts involving control over competing memories, stopping retrieval, broader mnemonic processes and context representations. It emphasizes that memory accessibility can be adaptively regulated, while also discussing costs and the complexity of the underlying mechanisms.

**Engineering transfer:** reduced accessibility must be represented as a state with an owner, target, scope and lifecycle; it must not be conflated with canonical deletion. A software audit should retain the difference between observed reduced retrieval and a proposed inhibitory mechanism.

**Boundary:** the review concerns biological memory and neural control. It does not define a software suppression algorithm, and a behavioral effect alone does not identify a unique mechanism.

## 3. Interference and inhibition are distinct explanatory families

Kliegl, O., & Bäuml, K.-H. T. (2021). **The Mechanisms Underlying Interference and Inhibition: A Review of Current Behavioral and Neuroimaging Research.** *Brain Sciences*, 11(9), 1246.  
https://doi.org/10.3390/brainsci11091246

The review distinguishes interference-based forgetting, in which additional information impedes later access, from inhibition-based accounts involving more active, goal-directed control. It reviews evidence and empirical gaps rather than treating all retrieval failure as a single mechanism.

**Engineering transfer:** AL-372 keeps RETRIEVAL_COMPETITION, LOCALLY_SUPPRESSED, NOT_RETRIEVED and CANONICAL_LOSS as distinct audit states. If source evidence cannot discriminate the mechanism, the result stays UNKNOWN.

**Boundary:** the debate is not settled by a single test or metric. AL-372 must not label a software event "inhibition" solely because a competitor was not returned.

## 4. Retrieval-induced forgetting and its possible adaptive benefit

Kuhl, B. A., Dudukovic, N. M., Kahn, I., & Wagner, A. D. (2007). **Decreased demands on cognitive control reveal the neural processing benefits of forgetting.** *Nature Neuroscience*, 10, 908–914.  
https://doi.org/10.1038/nn1918

In a selective retrieval task, repeated retrieval of target memories was associated with later reductions in cognitive-control demands during target remembering; the authors related this to reduced competition from memories that were not selected.

**Engineering transfer:** selective access policies can have downstream effects on competitors; therefore, testing only target retrieval success is insufficient. Evaluation should include non-target/competitor accessibility and residual interference.

**Boundary:** the result is tied to a specific experimental paradigm and does not justify globally weakening or deleting competing knowledge in a software system.

## 5. Retrieval competition and inhibitory control

Levy, B. J., & Anderson, M. C. (2002). **Inhibitory processes and the control of memory retrieval.** *Trends in Cognitive Sciences*, 6(7), 299–305.  
https://doi.org/10.1016/S1364-6613(02)01923-X

The article reviews evidence that cues often activate multiple related traces, creating competition during selective retrieval, and discusses inhibitory control as one possible way to resolve interference.

**Engineering transfer:** preserve the complete candidate/competitor set and the selection trace when available. A winning target does not prove competitors were inhibited; rejected alternatives and their subsequent availability must remain inspectable.

**Boundary:** theoretical accounts and neural correlates should not be converted into a deterministic software mechanism without direct validation.

## 6. Evidence for competitor activation

Hellerstedt, R., & Johansson, M. (2014). **Electrophysiological Correlates of Competitor Activation Predict Retrieval-Induced Forgetting.** *Cerebral Cortex*, 24(6), 1619–1629.  
https://doi.org/10.1093/cercor/bht019

The study manipulated cue–competitor associative strength and reported ERP correlates associated with competitor activation and later forgetting effects.

**Engineering transfer:** candidate activation strength, cue association, selection outcome and later accessibility should remain separate measurements. A candidate's high association to a cue is not itself evidence that it should be suppressed.

**Boundary:** electrophysiological measures in the studied human task do not map one-to-one onto graph activation scores or software retrieval weights.

## 7. Retrieval-induced forgetting: critical review and alternative accounts

Raaijmakers, J. G. W., & Jakab, E. (2012). **Retrieval-Induced Forgetting and Inhibition: A Critical Review.** *Psychology of Learning and Motivation*, 56, 47–80.  
https://doi.org/10.1016/B978-0-12-394393-4.00002-9

This critical review examines the evidence and theoretical underpinnings of inhibition accounts relative to competitor-interference explanations.

**Engineering transfer:** retain competing explanations in the audit record. Do not treat an inhibitory explanation as the default merely because a target was successfully retrieved and another candidate was not.

**Boundary:** no one-to-one translation from the human retrieval-practice paradigm to IThink's associative graph or workspace lifecycle is established.

## 8. Implications for a deterministic, auditable knowledge architecture

The literature supports several cautious design requirements:

1. **Availability is multidimensional.** A canonical object can exist while not being selected, not retrieved under a cue, inaccessible under a policy, or deactivated from a task workspace.
2. **Selection is not deletion.** A target winning a competition does not imply the competitor's canonical representation was changed.
3. **Mechanism claims require evidence.** Behavioral non-retrieval does not uniquely identify inhibition, interference, cue failure or storage loss.
4. **Competitor outcomes matter.** Measuring target success alone hides possible non-target costs.
5. **Suppression can have costs.** A policy that reduces distraction may also impair later access to useful alternatives.
6. **Scope must be explicit.** Task-local control must not become a global ban on a memory or relation.
7. **Reversibility must be demonstrated.** A declared release condition is not an executed release; recovery must resolve to the exact canonical target/version.
8. **Canonical memory must be insulated.** Local attention/workspace state cannot silently mutate long-term memory, provenance or epistemic status.
9. **Safety and access are independent constraints.** Suppression policy cannot override mandatory safety or permission rules.
10. **Unknown must remain a valid outcome.** A finite test cannot establish universal retrievability or prove the underlying biological mechanism.

## 9. Mapping to AL-372

AL-372 consumes:
- AL-023/118/325 canonical retrieval, cue activation and candidate artifacts;
- AL-338 longitudinal interference and retrieval-competition findings;
- AL-272-36 attention, distraction suppression, deferral and selection receipts;
- AL-272-57 workspace deactivation, checkpoint and reactivation receipts;
- AL-109/219/246 selectivity, residual-interference and attention governance;
- AL-058 freshness/invalidation;
- AL-050/074 provenance and persistence;
- AL-335 context/version compatibility;
- AL-130 event/trace evidence;
- AL-352/371 epistemic and workspace-continuity findings.

AL-372 checks target identity, purpose, context, scope, temporal bounds, selectivity evidence, canonical preservation, release path and exact-target reactivation. It creates no memory state, inhibition mechanism, attention policy, scheduler, memory registry or restoration operation.

## 10. Scientific limitations and transfer discipline

- The reviewed studies primarily concern human memory and controlled experimental tasks.
- Retrieval-induced forgetting has multiple theoretical explanations; findings should not be overstated as proof of a single mechanism.
- Behavioral recall scores do not directly reveal canonical storage state.
- Neural correlates are not software implementation specifications.
- Adaptive benefits in one task can coexist with costs for non-target retrieval or other contexts.
- A software suppression flag is a policy/state record, not a biological inhibitory process.
- Engineering transfer must be validated with independent fixtures, alternate-cue tests, non-target controls, temporal scope tests and canonical before/after checks.
