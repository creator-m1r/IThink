# Research 226 — Computational Self-Models, Competence Awareness and Introspective Evidence

**Scope:** evidence and limitations for computational metacognitive architectures, competence awareness in unfamiliar tasks, behavioral evaluation of model self-assessment, introspective mechanism probes, and evidence/provenance governance.

**Architectural use:** AL-AR04-634 procedures AL634.01–08. This dossier complements Research 22 and AL-435; it does not replace the canonical self-model, Skill Registry, competence boundaries, process-trace interfaces, confidence/uncertainty owners or memory governance.

**Evidence rule:** distinguish peer-reviewed systematic reviews, peer-reviewed research, preprints, engineering frameworks and IThink implementation evidence. Research on selected LLMs or autonomous-agent tasks does not prove that IThink has the same capability. No source establishes subjective consciousness from functional self-assessment.

## 1. How metacognitive architectures remember their own thoughts: a systematic scoping review

**Source:** Robin Nolte et al. (2026), *Artificial Intelligence Review*, 59, article 213. Published 27 August 2026. DOI: https://doi.org/10.1007/s10462-026-11669-5

The systematic scoping review examines computational metacognitive architectures that model, store, remember and process episodic metacognitive experiences. It includes 101 reports describing 35 distinct architectures. The review reports substantial diversity in representations and algorithms, inconsistent terminology and limited quantitative evaluation: only 17% of the reviewed architectures were quantitatively evaluated for the focal metacognitive-memory topic.

**AL-634 consequence:** self-model and metacognitive claims require explicit canonical ownership, stable semantics, versioned evidence and measurable validation obligations. A collection of differently named self-assessment records is not automatically a coherent self-model.

**Limitations:** the review reports a heterogeneous research field and a scoping methodology with stated search/data limitations. It does not prescribe one universal self-model schema or establish IThink behavior.

## 2. Metacognition for Unknown Situations and Environments (MUSE)

**Source:** Rodolfo Valiente and Praveen K. Pilly (2026), *Neural Networks*, 194, article 108131. DOI: https://doi.org/10.1016/j.neunet.2025.108131

MUSE focuses on competence awareness and strategy selection for autonomous agents in unfamiliar situations. The paper presents implementations using world modeling and LLMs and reports that self-assessment can guide strategy selection and improve performance on novel/out-of-distribution tasks in the evaluated settings.

**AL-634 consequence:** capability awareness should be assessed against the actual task and operating conditions, especially when conditions differ from the evidence used to establish a skill. Competence awareness is useful only when linked to measurable task outcomes and bounded strategy/skill applicability.

**Limitations:** the reported results are specific to the MUSE implementations and evaluated tasks. They do not establish universal competence awareness, a general self-model, or a mechanism that can be copied without validation. AL-634 does not implement MUSE or add a new strategy selector.

## 3. Metacognition and Uncertainty Communication in Humans and Large Language Models

**Source:** Mark Steyvers and Megan A. K. Peters (2025; journal issue 2026), *Current Directions in Psychological Science*, 35(3). First published online 18 November 2025. DOI: https://doi.org/10.1177/09637214251391158

The review compares human and LLM metacognitive capacities and examines explicit confidence reports and implicit uncertainty signals. It highlights differences between human and LLM metacognition and notes that findings about model knowledge boundaries vary with the methods used and with the meanings assigned to confidence and uncertainty.

**AL-634 consequence:** self-report, confidence, uncertainty and measured correctness must remain separate. Capability awareness must be evaluated using task outcomes, task-specific reference classes and the actual version/context, not accepted from verbal claims alone.

**Limitations:** the review does not provide a complete introspection algorithm. Confidence reports are context-sensitive and may not disclose the source of uncertainty or hidden computation.

## 4. Evidence for Limited Metacognition in LLMs

**Source:** Christopher Ackerman (2025), arXiv preprint. https://arxiv.org/abs/2509.21545

The preprint proposes behavioral tests that do not rely solely on verbal self-reports. It studies whether models strategically use information about their own likely performance and internal state, reporting some metacognitive behaviors while also finding limits in resolution and context dependence.

**AL-634 consequence:** self-assessment should be tested through behavior and outcomes—for example, whether a system can appropriately distinguish task conditions where its performance differs—not merely through asking it to describe its competence. The assessment must retain task context and limitations.

**Limitations:** preprint evidence is not equivalent to a broad independently replicated result. The experiments cover selected models and paradigms; they do not prove general introspection, subjective awareness or reliable access to all internal states.

## 5. Mechanisms of Introspective Awareness

**Source:** Uzay Macar, Li Yang, Atticus Wang, Peter Wallich, Emmanuel Ameisen and Jack Lindsey (2026), arXiv preprint. https://arxiv.org/abs/2603.21396

The paper studies whether selected open-source language models can detect and identify injected steering-vector concepts and investigates computational mechanisms associated with that narrow task. It reports behaviorally measurable anomaly-detection effects and distributed mechanisms in the evaluated models.

**AL-634 consequence:** mechanism-level introspection claims require an explicit intervention/measurement design, negative controls and evidence that separates detection from identification. Ordinary text explanations cannot substitute for measurements of internal model state.

**Limitations:** injected-vector detection is a narrow experimental setting. It does not imply unrestricted access to model internals, faithful introspective narratives, generalized self-knowledge or consciousness. Findings must not be generalized to untested model families or IThink.

## 6. NIST AI Risk Management Framework (AI RMF 1.0)

**Source:** National Institute of Standards and Technology (2023), NIST AI 100-1. https://doi.org/10.6028/NIST.AI.100-1

The framework organizes AI risk management around GOVERN, MAP, MEASURE and MANAGE, emphasizing context, documentation, measurement, validity, reliability, monitoring and response to changing risks.

**AL-634 consequence:** self-model claims should be linked to intended use, operating context, measurement evidence, accountable owners, limitations and ongoing revalidation when system conditions change.

**Limitations:** AI RMF is a voluntary risk-management framework, not an epistemic logic, self-model schema, competence test or proof of correctness.

## 7. W3C PROV Data Model (PROV-DM)

**Source:** W3C Recommendation (2013). https://www.w3.org/TR/prov-dm/

PROV-DM provides a domain-agnostic representation for entities, activities, agents, derivations, attribution, association, bundles and collections. It supports reconstructing which artifacts were used or generated and by which activities and responsible agents.

**AL-634 consequence:** every self-model claim and evaluation should resolve to existing canonical provenance records and exact evidence revisions. The assurance layer must not create a parallel provenance graph.

**Limitations:** provenance records how artifacts are related; it does not establish truth, reliability, independence or competence. A fully traceable claim can still be false.

## 8. Metacognition and Confidence: A Review and Synthesis

**Source:** Stephen M. Fleming (2024), *Annual Review of Psychology*, 75, 241–268. DOI: https://doi.org/10.1146/annurev-psych-022423-032425

The review discusses confidence and uncertainty as metacognitive judgments that depend on task performance and higher-level evaluation. Metacognitive judgments are inferential and can diverge from objective task accuracy.

**AL-634 consequence:** confidence is not equivalent to capability, correctness or complete self-knowledge. Competence boundaries must be grounded in task-specific outcomes, while calibration and evaluator limitations remain explicit.

**Limitations:** biological metacognitive findings do not establish identical artificial mechanisms, and no confidence report provides transparent access to all internal processes.

## Synthesis for AL-634

The sources support the following bounded engineering requirements:

- A self-model must be versioned and linked to canonical identity, configuration, skills, evidence and known limitations.
- Capability claims require task-specific demonstrations and an explicit operating envelope; benchmark success does not imply universal competence.
- Self-assessment should be evaluated behaviorally against outcomes and reference classes, not accepted from verbal confidence alone.
- Observed behavior, internal instrumentation, inferred mechanism and retrospective explanation are distinct evidence classes.
- Evaluator independence requires tracing common models, data, sources, methods and assumptions.
- Unknown, not tested, not observable, unavailable and not present are distinct states.
- Material changes in skill, model, tools, data, schema, runtime or environment require freshness and revalidation assessment.
- A finite self-model can document known limitations and the scope of its inspection; it cannot prove that every unknown unknown is known.
- Functional metacognitive or introspective evidence is not evidence of subjective consciousness.

**Architectural boundary:** AL-634 is a read-only assurance consumer of the existing self-model in Long-Term Memory, the AL-AR04-073 Skill Registry/passports, 00AR process-trace and self-explanation interfaces, AL-435 metacognitive evaluation, AL-105 confidence/calibration and AL-107 uncertainty/ignorance. It creates no second self-model, identity, registry, provenance graph, evaluator, introspection agent, confidence engine or independent mind.
