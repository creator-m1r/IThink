# Research 48 — Capability Gap Diagnosis Validity, Assessment Evidence & False-Gap Prevention

**Research ID:** 48  
**Target:** AL-AR04-349 — Capability Gap Diagnosis Validity & False-Gap Prevention Audit  
**Status:** RESEARCH_GROUNDED / DOMAIN_TRANSFER_LIMITS_EXPLICIT

## 1. Research question

How can a system determine whether a reported capability gap is a warranted conclusion from the available assessment evidence, rather than a false inference caused by construct underrepresentation, invalid task sampling, evaluator failure, inaccessible tools, missing observations, context mismatch or an inconclusive assessment?

The target is not a new capability-gap detector or assessment instrument. It is an audit of the inference from an existing canonical gap report to a claim that a capability is absent, insufficient or unverified.

## 2. Research sources and findings

### 2.1. Validity argument for assessment interpretation

Mislevy, R. J., Steinberg, L. S., Breyer, F. J., Almond, R. G. & Johnson, L. (1999). *A cognitive task analysis with implications for designing simulation-based performance assessment*. Computers in Human Behavior, 15(3–4), 335–374.  
DOI: https://doi.org/10.1016/S0747-5632(99)00027-8  
https://www.sciencedirect.com/science/article/abs/pii/S0747-5632(99)00027-8

The work emphasizes that a simulation-based assessment must elicit and interpret observable evidence about targeted knowledge in a principled and defensible manner, relative to its purpose. A task environment that does not elicit relevant evidence cannot support the same inference as a successful assessment.

**Architecture transfer:** a failed or inaccessible probe must not be interpreted as proof that the capability is absent. The audit checks whether the assessment task actually elicited evidence relevant to the declared construct.

**Limit:** this is assessment methodology, not an algorithm for autonomous machine capability diagnosis.

### 2.2. Multimodal task analysis for complex skills

*Development and application of a multi-modal task analysis to support intelligent tutoring of complex skills* (International Journal of Educational Technology in Higher Education, 2018).  
DOI: https://doi.org/10.1186/s40594-018-0108-5  
https://link.springer.com/article/10.1186/s40594-018-0108-5

The paper describes task analysis that decomposes complex skills into cognitive, perceptual and psychomotor components, including cues, preconditions, postconditions, context and errors. Its approach was iteratively refined and qualitatively validated for a complex training task.

**Architecture transfer:** one surface task may fail to reveal which constituent operation is missing. A gap diagnosis should map assessment observations to the relevant sub-operations and cues, and explicitly identify unobserved components.

**Limit:** human training tasks and their modality structure do not automatically map to software capability taxonomies.

### 2.3. Thought Process Trees and explicit reasoning models

*Educational models for cognition: Methodology of modeling intellectual skills for intelligent tutoring systems* (Cognitive Systems Research, 2024), article 101261.  
DOI: https://doi.org/10.1016/j.cogsys.2024.101261  
https://www.sciencedirect.com/science/article/pii/S138904172400055X

The article presents Thought Process Trees as a formalizable and executable language for representing reasoning processes, classifying problems and identifying deficiencies in a learner's reasoning path.

**Architecture transfer:** the audit should compare the observed execution trace with a declared task/skill model, not rely only on a final answer or binary success flag. Intermediate reasoning/operation evidence and alternative valid paths must be considered where available.

**Limit:** an explicit process tree is a model of expected reasoning, not proof that the modeled path is exhaustive or uniquely correct.

### 2.4. Prerequisite structure discovery and uncertainty

Annabi, L. & Nguyen, S. (2023). *Prerequisite Structure Discovery in Intelligent Tutoring Systems*. IEEE International Conference on Development and Learning.  
DOI: https://doi.org/10.1109/ICDL55364.2023.10364416  
https://www.researchgate.net/publication/374779629_Prerequisite_structure_discovery_in_intelligent_tutoring_systems

The work explores discovery of prerequisite relations from learner interaction/performance data rather than assuming a fully known expert-authored structure. It discusses skill knowledge components and prerequisite graphs.

**Architecture transfer:** prerequisite maps may be incomplete or mistaken. A failure on a complex task cannot automatically be attributed to one presumed prerequisite unless the dependency relation is independently grounded and its alternatives are considered.

**Limit:** learned prerequisite graphs in educational data do not establish causal prerequisites in arbitrary engineering or AI tasks.

### 2.5. Self-directed learning and assessment limitations

*Developing Self-Directed Learners* (2020), PMCID: PMC7159015.  
https://pmc.ncbi.nlm.nih.gov/articles/PMC7159015/

The review discusses goal-setting, planning, assessment, resource selection and feedback in self-directed learning, while noting that assessing self-directed learning itself is challenging and self-report is common.

**Architecture transfer:** self-reported capability, generated explanations and self-assessment should not be treated as independent demonstration. The diagnostic audit separates declarations from observed task evidence and external verification.

**Limit:** educational learner assessment is not identical to machine self-model evaluation.

### 2.6. Cognitive architecture and task decomposition

*40 years of cognitive architectures: core cognitive abilities and practical applications* (2018).  
https://link.springer.com/article/10.1007/s10462-018-9646-y

The review discusses task decomposition, planning, learning, reactive action and multiple planning forms in cognitive architectures.

**Architecture transfer:** capability diagnosis should be tied to the level of task decomposition actually evaluated; success/failure of a compound task does not directly identify the status of each primitive skill.

**Limit:** the survey is descriptive of cognitive architectures and does not provide a validated universal capability-gap classifier.

## 3. Synthesis into engineering constraints

1. AL-349 consumes a pinned AL-272-27 gap/coverage report; it does not detect or redefine canonical gaps.
2. AL-331 remains owner of assessment instruments, protocols, validity arguments, evaluator reliability and measurement comparability.
3. AL-272-56 remains owner of self-modeling, capability evidence ladder, confidence calibration, capability-boundary detection and learning outcome assessment.
4. AL-272-28 remains owner of acquisition-path planning.
5. AL-019 remains owner of the broader skill acquisition, formation, verification, transfer and maintenance lifecycle.
6. AL-349 audits whether the *specific inference* "capability is absent/insufficient/unverified" is supported by admissible evidence and valid assessment conditions.
7. Distinguish capability absence, insufficient proficiency, unavailable access, not-run, evaluator failure, task/construct mismatch, insufficient coverage, stale evidence, and unknown.
8. An unobserved operation is not a failed operation.
9. A failed compound task is not sufficient to localize a missing primitive skill without trace evidence.
10. A successful answer is not proof of all underlying operations if alternative paths or tool assistance are possible.
11. Self-report is not independent performance evidence.
12. A gap diagnosis is context-, version-, instrument-, evaluator- and time-bound.
13. Negative evidence only supports the scope and conditions actually tested.
14. No gap closure, capability promotion, learning plan, skill mutation or runtime authorization is performed by AL-349.
15. If evidence cannot discriminate among explanations, the audit must abstain.

## 4. Existing-owner boundaries

- AL-272-27 owns canonical competency coverage and capability gap detection.
- AL-331 owns assessment instrument governance, measurement validity, evaluator reliability, coverage matrices and comparability.
- AL-272-56 owns self-model, capability evidence ladder, confidence/calibration, capability-boundary detection and learning outcome assessment.
- AL-272-28 owns the governed acquisition/learning path.
- AL-019 owns broad adaptive skill acquisition and competence development.
- AL-214 owns target-constrained learning trajectory planning and replanning.
- AL-243 owns autonomous knowledge acquisition and world-model/memory evolution.
- AL-349 is a read-only *gap-diagnosis inference audit* that checks whether the gap classification is warranted by the exact assessment evidence, execution trace, construct mapping and owner validity records. It does not duplicate the detector, instrument governance or acquisition planner.

## 5. Open questions

- What exact evidence schema binds an AL-272-27 gap to the AL-331 instrument run and AL-272-56 capability evidence?
- How are alternative valid task strategies represented in canonical skill contracts?
- What minimum task/construct coverage is required before a capability absence claim is admissible?
- Which evaluator independence metadata is available in current schemas?
- How are assistance, tools, retries and external delegation represented in execution traces?
- What domain-specific rules distinguish "not capable" from "not accessible"?
- How should partial operation evidence be localized without over-attributing root cause?
- Which canonical owner accepts the audit receipt and updates a gap status, if warranted?

## 6. References

1. Mislevy et al. (1999): https://doi.org/10.1016/S0747-5632(99)00027-8
2. Multi-modal task analysis (2018): https://doi.org/10.1186/s40594-018-0108-5
3. Educational models for cognition (2024): https://doi.org/10.1016/j.cogsys.2024.101261
4. Annabi & Nguyen (2023): https://doi.org/10.1109/ICDL55364.2023.10364416
5. Developing Self-Directed Learners (2020): https://pmc.ncbi.nlm.nih.gov/articles/PMC7159015/
6. 40 years of cognitive architectures (2018): https://doi.org/10.1007/s10462-018-9646-y
