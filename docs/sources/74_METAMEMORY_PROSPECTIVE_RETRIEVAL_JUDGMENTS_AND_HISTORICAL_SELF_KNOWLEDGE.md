# Research 74 — Metamemory, Prospective Retrieval Judgments & Historical Self-Knowledge

**Research ID:** 74  
**Related architecture:** AL-AR04-375  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

How do people evaluate what they know, what they may be able to retrieve, and how well they have performed? How do prospective judgments made before retrieval differ from retrospective confidence judgments made after an answer? What can these distinctions responsibly contribute to an auditable computational architecture?

This review is not evidence that a software system has subjective experience. It motivates typed, time-bound, evidence-bearing operational records.

## 2. Nelson & Narens: monitoring and control

Nelson, T. O., & Narens, L. (1990). **Metamemory: A Theoretical Framework and New Findings.** In *The Psychology of Learning and Motivation*, 26, 125–173.  
https://doi.org/10.1016/S0079-7421(08)60053-5

The framework distinguishes an object level, where cognitive processes operate, from a meta level that monitors and can control object-level activity. Monitoring is the upward flow of information about cognition; control is the downward influence of meta-level decisions on cognition.

**Engineering transfer:** preserve monitoring records separately from control decisions. A recorded uncertainty estimate does not prove it affected strategy or action. Conversely, an action change does not prove a specific monitoring signal caused it.

**Boundary:** this is a theoretical framework for human metamemory, not a software architecture specification or proof of machine awareness.

## 3. Koriat: monitoring judgments and their informational basis

Koriat, A. (1997). **Monitoring One's Own Knowledge During Study: A Cue-Utilization Approach to Judgments of Learning.** *Journal of Experimental Psychology: General*, 126(4), 349–370.  
https://doi.org/10.1037/0096-3445.126.4.349

The cue-utilization approach explains judgments of learning as inferences based on cues that may be more or less diagnostic of later memory performance. A judgment can be sincere yet inaccurate if the cues used are weakly related to the actual criterion.

**Engineering transfer:** a self-assessment must identify its evidence/cue basis and its validation criterion. Fluency, familiarity, availability or response speed cannot automatically stand in for later correctness or successful retrieval.

**Boundary:** human judgment cues and their diagnosticity cannot be assumed to map directly to machine representations. Each IThink signal requires its own operational definition and empirical validation.

## 4. Fleur, Bredeweg & van den Bos: metacognitive knowledge and control

Fleur, D. S., Bredeweg, B., & van den Bos, W. (2021). **Metacognition: ideas and insights from neuro- and educational sciences.** *npj Science of Learning*, 6, 13.  
https://doi.org/10.1038/s41539-021-00089-5

The review distinguishes metacognitive knowledge/monitoring from metacognitive control/regulation and describes the relationship between object-level and meta-level processing. It also discusses differing operational definitions and measurement approaches across fields.

**Engineering transfer:** self-knowledge claims, monitoring observations, control choices and outcome evaluations must be separate typed records with explicit handoffs. A self-description alone does not demonstrate control.

**Boundary:** the review synthesizes human/educational and neuroscience research; it does not demonstrate machine consciousness or a universal metric.

## 5. Fleming: confidence is propositional and inferential

Fleming, S. M. (2024). **Metacognition and Confidence: A Review and Synthesis.** *Annual Review of Psychology*, 75, 241–268.  
https://doi.org/10.1146/annurev-psych-022423-032425

Fleming distinguishes confidence about the world or a first-order response from propositional confidence in one's own decision/action/performance. Metacognitive judgments draw on models of both the world and the cognitive system, and can diverge from actual performance.

**Engineering transfer:** type confidence by target: answer correctness, retrieval success, task performance, source reliability, world state or capability prediction. Do not copy one confidence value across targets. Evaluate predictions against the corresponding outcomes.

**Boundary:** a computational confidence estimate is not necessarily a human-like feeling; the article's synthesis does not validate any particular IThink confidence mechanism.

## 6. Fleming: integrative neuroscience of metacognition (2026)

Fleming, S. M. (2026). **Towards an integrative neuroscience of metacognition.** *Nature Reviews Neuroscience*, 27, 789–806.  
https://doi.org/10.1038/s41583-026-01081-x

The review synthesizes evidence across rodents, non-human primates and humans. It discusses transformations of uncertainty into self-directed evaluations, including local confidence estimates and more abstract self-beliefs, and metacognitive control across multiple timescales.

**Engineering transfer:** local task-level estimates and longitudinal/global self-model claims should not be conflated. Any aggregation requires explicit mapping, comparability and evidence that the local signals are suitable for the global claim.

**Boundary:** cross-species neuroscience does not establish that the same mechanisms exist in IThink, nor that verbal self-report grants privileged access to internal computation.

## 7. Measurement rigor and construct breadth

Katyal, S., & Fleming, S. M. (2024). **The future of metacognition research: Balancing construct breadth with measurement rigor.** *Cortex*, 171, 223–234.  
https://doi.org/10.1016/j.cortex.2023.10.012

The article discusses the need to distinguish broad metacognitive constructs from specific measurable tasks and metrics. Confidence-based paradigms provide useful measures but do not capture every aspect of metacognition.

**Engineering transfer:** every self-knowledge predicate needs a declared measurement procedure, target, criterion, scope and limitation. Do not collapse diverse claims into a universal metacognition score.

**Boundary:** a narrow operational metric cannot certify the entire construct of self-knowledge.

## 8. Prospective and retrospective judgments must remain distinct

Metamemory research distinguishes judgments made before a retrieval test (e.g. judgments of learning or feeling-of-knowing judgments) from confidence judgments made after an answer. These judgments have different temporal positions, information sets and criteria.

**Engineering transfer:**
- A prediction that a memory can be retrieved is recorded before retrieval and cannot be relabeled as a successful retrieval.
- A post-answer confidence report is tied to the answer and outcome context.
- A later explanation about what the system knew is retrospective and must not be used as contemporaneous evidence.
- The exact proposition and retrieval cue matter: recognition under one cue does not establish unrestricted recall under every cue.

## 9. Mapping to IThink owner boundaries

- AL-082: unified cognitive self-model, calibration and epistemic humility.
- AL-105: metacognitive monitoring, confidence calibration, cognitive control and strategy regulation.
- AL-143: operational self-model, capability registry and runtime introspection.
- AL-220: claim-level uncertainty, verification, calibration and abstention.
- AL-221: capability boundary, competence envelope and runtime state.
- AL-272-56: self-model schema, cognitive episodes and internal-state monitoring.
- AL-354: general cross-owner self-claim fidelity and independent evidence.
- AL-370: metacognitive control handoff and feedback integrity.
- AL-374: historical knowledge-state reconstruction.
- AL-375: exact historical self-knowledge claim ↔ episode ↔ historical layer ↔ contemporaneous metacognitive receipt audit.

## 10. Scientific limitations

- Human metamemory judgments are fallible and cue-dependent.
- Prospective judgments and retrospective confidence are not interchangeable.
- Metacognitive monitoring and control are related but distinct.
- Confidence can diverge from objective performance.
- A local estimate does not automatically support a stable global self-belief.
- Behavioral prediction does not establish mechanistic introspection.
- Self-report can be informative evidence of a report event, but does not independently prove hidden internal state.
- No source establishes subjective awareness, consciousness or human-like phenomenology in IThink.
- Engineering transfer is restricted to operationally defined records, measurable predictions, independent validation and explicit uncertainty.

## 11. Primary references

1. Nelson & Narens (1990): https://doi.org/10.1016/S0079-7421(08)60053-5
2. Koriat (1997): https://doi.org/10.1037/0096-3445.126.4.349
3. Fleur et al. (2021): https://doi.org/10.1038/s41539-021-00089-5
4. Fleming (2024): https://doi.org/10.1146/annurev-psych-022423-032425
5. Fleming (2026): https://doi.org/10.1038/s41583-026-01081-x
6. Katyal & Fleming (2024): https://doi.org/10.1016/j.cortex.2023.10.012

These sources motivate distinctions and measurement constraints. They do not prove that IThink has subjective experience, consciousness, privileged introspective access or a validated metamemory mechanism.
