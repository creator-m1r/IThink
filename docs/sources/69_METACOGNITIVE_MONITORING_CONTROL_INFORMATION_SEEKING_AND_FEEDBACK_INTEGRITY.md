# Research 69 — Metacognitive Monitoring, Control, Information Seeking & Feedback Integrity

**Research ID:** 69  
**Related architecture:** AL-AR04-370  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

Which findings support a computational distinction between monitoring one's own ongoing process, estimating uncertainty/confidence, selecting a control action, seeking additional information and evaluating later outcomes? Which limitations matter when translating these findings into a multi-owner digital cognitive architecture?

Research 69 is used narrowly. It does not propose a new metacognition subsystem: AL-105, AL-220, AL-221, AL-272-35 and AL-272-56 already own those functions. The research supports an audit of whether information and feedback retain their semantics while crossing owner boundaries.

## 2. Nelson & Narens (1990): monitoring and control as distinct relations

Thomas O. Nelson and Louis Narens. *Metamemory: A Theoretical Framework and New Findings*. The Psychology of Learning and Motivation, 26, 125–173 (1990).  
https://doi.org/10.1016/S0079-7421(08)60053-5

The framework distinguishes an object level where cognitive processes occur from a meta level that monitors and controls them. Monitoring supplies information about object-level processes; control changes those processes. The distinction prevents a monitoring estimate from being confused with the operation that follows.

**Engineering transfer:** preserve separate producer/consumer records for monitoring and control. A signal is not itself a control action, and a control action must not be retroactively treated as proof that the monitoring estimate was correct.

**Boundary:** this is a theoretical framework for metamemory and metacognition, not a software bus protocol or proof that a particular artificial system has metacognition.

## 3. Fleming (2024): metacognition and confidence

Stephen M. Fleming. *Metacognition and Confidence: A Review and Synthesis*. Annual Review of Psychology, 75, 241–268 (2024).  
https://doi.org/10.1146/annurev-psych-022423-032425

The review discusses computational, psychological and neural bases of confidence and uncertainty, distinguishing local uncertainty representations from personal-level beliefs about one's own performance. Metacognitive judgments are inferential and can diverge from actual task performance.

**Engineering transfer:** do not treat confidence as a privileged introspective truth. Bind it to a proposition and task, preserve its estimator and scope, and evaluate it against later independently verified outcomes.

**Boundary:** confidence models do not provide unrestricted access to internal computation and do not establish subjective experience in an artificial system.

## 4. Schulz, Fleming & Dayan (2023): metacognitive computations for information search

Lion Schulz, Stephen M. Fleming and Peter Dayan. *Metacognitive computations for information search: Confidence in control*. Psychological Review, 130(3), 604–639 (2023).  
https://doi.org/10.1037/rev0000401

The work models action, confidence and information search jointly, showing how confidence and monitoring can influence whether additional information is worth acquiring. Monitoring and control are coupled but remain analytically distinct. Information search has a cost and its value depends on whether it can change a downstream choice.

**Engineering transfer:** preserve the chain from proposition-bound monitoring estimate to the exact control request, selected information-seeking action, resource/deadline constraints and later outcome. AL-370 audits this chain; AL-105 and AL-272-35 retain the actual policy and resource decisions.

**Boundary:** normative models depend on assumptions about action, confidence and information costs; they are not universal control policies.

## 5. Neural mechanisms of information seeking (2024)

*Neural mechanisms of information seeking*. Neuron, 112(11), 1741–1756 (5 June 2024).  
https://www.sciencedirect.com/science/article/pii/S0896627324002460

The review describes information seeking as a decision process in its own right and discusses the subjective value of information, expanding beyond a simple exploration/exploitation framing.

**Engineering transfer:** a request for more information is itself a decision with an explicit target, expected decision relevance, cost and outcome. The audit should verify that the requested information and its eventual feedback return to the same proposition/episode.

**Boundary:** neural findings do not directly specify software information-retrieval policy or prove a single biological mechanism.

## 6. Steyvers & Peters (2025): metacognition and uncertainty communication in humans and LLMs

Mark Steyvers and Megan A. K. Peters. *Metacognition and Uncertainty Communication in Humans and Large Language Models*. 2025.  
https://arxiv.org/abs/2504.14045

The review surveys what is known about metacognitive capacities and uncertainty communication in humans and LLMs, emphasizing meaningful similarities but also important differences and limits.

**Engineering transfer:** verbalized confidence must not be treated as an independent measurement of internal reliability. Evaluation should rely on externally scored behavior, calibration and task-specific tests; the system's own narrative is not its ground truth.

**Boundary:** the review is a synthesis of a developing research field; its observations do not warrant attributing human-like subjective metacognition to LLMs.

## 7. Lee et al. (2025): metacognitive sensitivity and AI trust

Doyeon Lee, Joseph Pruitt, Tianyu Zhou, Jing Du and Brian Odegaard. *Metacognitive sensitivity: The key to calibrating trust and optimal decision making with AI*. PNAS Nexus, 4(5), pgaf133 (2025).  
https://doi.org/10.1093/pnasnexus/pgaf133

The article argues that metacognitive sensitivity can help people calibrate reliance on AI advice, because confidence displays can otherwise influence trust even when system accuracy is poor.

**Engineering transfer:** separate the system's confidence estimate, observed correctness, calibration sensitivity and human reliance/override. A human override is a governance event with its own authority and rationale, not automatically a verified ground-truth label for the system's prior prediction.

**Boundary:** the article motivates evaluation and human-AI decision design; it does not supply a universal confidence threshold or prove that any confidence display improves outcomes.

## 8. Recht et al. (2025): adaptive curiosity about metacognitive ability

Samuel Recht, Canqi Li, Yifan Yang and Kaiki Chiu. *Adaptive Curiosity About Metacognitive Ability*. Journal of Experimental Psychology: General, 154(3), 852–863 (2025).  
https://doi.org/10.1037/xge0001690

Across three experiments, the study reports human curiosity about the quality of one's own metacognition and strategic feedback seeking that can increase when metacognitive judgments may be inaccurate.

**Engineering transfer:** the audit should preserve the difference between seeking information about the world/task and seeking feedback about the reliability of the system's own monitoring. Both require distinct targets and outcome criteria.

**Boundary:** human experimental findings do not establish that a computational agent has curiosity or that the same strategy is optimal for software.

## 9. Calibration and selective feedback limitations

Metacognitive calibration requires proposition-bound estimates, a stable outcome definition and observed outcomes. Selective prediction and abstention introduce missingness: the system may receive feedback only on answered cases, while abstained or deferred cases remain unlabelled. Delayed and censored outcomes further complicate calibration.

**Engineering transfer:** feedback absence must remain distinct from a negative outcome. Preserve abstained, rejected, cancelled, delayed, censored and unobservable cases; do not silently calibrate only on convenient outcomes. Distinguish the policy version that generated a prediction from the version receiving the later feedback.

**Boundary:** statistical correction for selective labels depends on assumptions about the feedback-generation mechanism. AL-370 only checks lineage and missingness declarations; it does not perform causal correction or calibration.

## 10. Synthesis for IThink

1. Monitoring, control, execution and feedback are separate semantic events.
2. Every monitoring assessment is bound to an exact proposition, task, process, context and outcome definition.
3. A control decision records the exact assessment and policy version it consumed.
4. Missing, stale, correlated and conflicting signals are not silently converted into certainty.
5. A control recommendation does not grant authority or permission.
6. A computation ticket is not evidence of execution.
7. Actual execution outcome must be linked to the exact operation, branch and strategy.
8. Feedback must return to the same proposition, calibration domain, system/policy version and episode.
9. No feedback is not success, failure or evidence of correctness.
10. Selective outcome availability and abstention must remain visible.
11. Self-evaluation and dependent evaluation are not independent confirmation.
12. Human overrides retain their authority and rationale; they are not automatically truth labels.
13. Resource allocation and metacognitive control remain owned by existing subsystems.
14. The audit must report field-level handoff failures, not a universal metacognition score.
15. A complete handoff trace does not prove that the monitoring estimate or control policy was optimal.
16. Biological and human cognitive findings are functional analogies, not evidence of artificial consciousness.

## 11. Mapping to AL-370

AL-370 consumes:
- AL-105 monitoring, confidence, control, strategy and episode outcome receipts;
- AL-220 uncertainty decomposition, calibration, verification and abstention receipts;
- AL-221 self-model/capability/runtime state;
- AL-272-35 compute/resource allocation and scheduler receipts;
- AL-272-56 cognitive episode, monitoring and self-regulation receipts;
- AL-107 uncertainty semantics;
- AL-071/089 authority and safe-stop receipts;
- AL-028 orchestration/execution receipts;
- AL-130 trace/provenance;
- AL-131/330 belief and governed revision receipts;
- AL-356 execution conformance;
- AL-367 downstream exposure/correction findings;
- AL-368/369 context and inference-path assurance.

It checks that these canonical records form a semantically intact, version-pinned handoff/feedback chain. It creates no monitoring signal, control policy, scheduler, execution event, outcome label, calibration update or self-model record.

## 12. Research limitations

The literature supports separating monitoring from control, linking confidence to outcomes, and treating information seeking as a decision with costs. It also documents limits of verbal confidence and the complications of selective feedback. It does not prove complete introspective access, universal optimal thresholds, causal attribution from ordinary traces or human-like metacognition in software. AL-370 therefore limits itself to auditable handoff and feedback integrity.
