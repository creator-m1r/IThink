# Research 37 — Longitudinal Retention, Interference, Transfer & Continual-Learning Evaluation

**Consumers:** AL-AR04-338  
**Status:** literature-grounded architecture input; not a claim that human memory mechanisms directly implement machine cognition.  
**Purpose:** distinguish durable learning from transient performance, retention from retrieval, interference from forgetting, and transfer from similarity-based task reuse.

## 1. Research-to-engineering interpretation

### R37.01 — Distributed practice and retention interval

**Source:** Cepeda, N. J., Pashler, H., Vul, E., Wixted, J. T., & Rohrer, D. (2006). “Distributed Practice in Verbal Recall Tasks: A Review and Quantitative Synthesis.” *Psychological Bulletin*, 132(3), 354–380. DOI: https://doi.org/10.1037/0033-2909.132.3.354. Open record: https://pubmed.ncbi.nlm.nih.gov/16719566/; full text: https://wixtedlab.ucsd.edu/publications/wixted/Cepeda_et_al_%282006%29.pdf.

**Finding:** meta-analysis of 839 assessments from 317 experiments across 184 articles. Spacing and retention interval jointly influence later retention; the interval associated with maximal retention changes with the desired retention interval.

**Engineering implication:** a single fixed revisit interval must not be assumed universally optimal. AL-338 checks whether a schedule is explicit, versioned, outcome-informed and validated for the relevant task class and target horizon. It does not own the spacing scheduler.

**Limit:** verbal recall studies do not establish an optimal schedule for every skill, procedural competency, machine model or cognitive subsystem.

### R37.02 — Learning is not immediate performance

**Source:** Soderstrom, N. C., & Bjork, R. A. (2015). “Learning Versus Performance: An Integrative Review.” *Perspectives on Psychological Science*, 10(2), 176–199. DOI: https://doi.org/10.1177/1745691615569000. Open author copy: https://bjorklab.psych.ucla.edu/wp-content/uploads/sites/13/2016/11/soderstorm_ra_learningvsperformance.pdf; record: https://pubmed.ncbi.nlm.nih.gov/25910388/.

**Finding:** performance observed during or immediately after acquisition can be an unreliable index of relatively durable learning. Some conditions improve immediate performance without corresponding long-term retention; other conditions may depress immediate performance while supporting later learning.

**Engineering implication:** acquisition-time success, response fluency, confidence and immediate benchmark score cannot by themselves establish retained competence. AL-338 requires delayed assessment and transfer evidence appropriate to the claim.

**Limit:** conclusions are grounded primarily in human verbal and motor learning; direct machine-system analogies require independent validation.

### R37.03 — Transfer is multidimensional

**Source:** Barnett, S. M., & Ceci, S. J. (2002). “When and Where Do We Apply What We Learn? A Taxonomy for Far Transfer.” *Psychological Bulletin*, 128(4), 612–637. DOI: https://doi.org/10.1037/0033-2909.128.4.612. Record: https://pubmed.ncbi.nlm.nih.gov/12081085/.

**Finding:** transfer cannot be represented adequately by a single near/far label or one universal effect estimate. The authors distinguish multiple dimensions along which transfer contexts differ.

**Engineering implication:** a transfer claim must state which dimensions changed: knowledge domain, physical/contextual setting, task, function, modality, temporal interval, social context or distance in underlying principles. “Works on a similar task” is not evidence of broad generalization.

**Limit:** taxonomy structures claims and comparisons; it does not itself establish transfer or supply a universal transfer score.

### R37.04 — Retrieval can both measure and change memory

**Source:** Roediger, H. L., & Karpicke, J. D. (2006). “Test-Enhanced Learning: Taking Memory Tests Improves Long-Term Retention.” *Psychological Science*, 17(3), 249–255. DOI: https://doi.org/10.1111/j.1467-9280.2006.01693.x. Record: https://pubmed.ncbi.nlm.nih.gov/16507066/.

**Finding:** retrieval tests can improve later retention; the effect differs by delay, and immediate performance/confidence can diverge from delayed retention.

**Engineering implication:** assessment itself may be an intervention. AL-338 requires test exposure, feedback, hints and rehearsal to be recorded as potential learning events. Repeatedly testing the same items can contaminate later measurement of unaided retention.

**Limit:** experimental findings on human memory do not establish identical effects for software agents or stored symbolic records.

### R37.05 — Proactive and retroactive interference

**Source:** Unsworth, N., Brewer, G. A., & Spillers, G. J. (2013). “Focusing the Search: Proactive and Retroactive Interference and the Dynamics of Free Recall.” *Journal of Experimental Psychology: Learning, Memory, and Cognition*, 39(6), 1742–1756. DOI: https://doi.org/10.1037/a0033743. Record: https://pubmed.ncbi.nlm.nih.gov/23855548/.

**Finding:** competing memory lists can reduce recall probability, increase intrusions and lengthen recall latency. Both earlier material interfering with later material (proactive) and later material interfering with earlier material (retroactive) are relevant.

**Engineering implication:** distinguish at least:
- proactive interference: earlier knowledge/algorithm intrudes on retrieval or execution of a later target;
- retroactive interference: newly acquired or revised knowledge degrades access/accuracy for earlier material;
- representational conflict: two records or procedures compete despite both remaining retrievable;
- retrieval competition: wrong candidate is selected;
- actual erasure/overwrite: canonical evidence demonstrates content loss.

A wrong answer alone does not establish that the underlying knowledge was erased.

**Limit:** observed recall competition does not establish the internal data structure or mechanism of a digital system.

### R37.06 — Continual learning and catastrophic forgetting

**Source:** Zhou, D.-W., Sun, H.-L., Ning, J., Ye, H.-J., & Zhan, D.-C. (2024). “Continual Learning with Pre-Trained Models: A Survey.” *Proceedings of IJCAI 2024*, 8363–8371. DOI: https://doi.org/10.24963/ijcai/2024/924. Open proceedings: https://ijcai.org/proceedings/2024/924.

**Finding:** continual learning addresses sequentially arriving data/tasks while retaining performance on prior tasks; catastrophic forgetting is a central failure mode. Methods and trade-offs depend on model architecture and adaptation strategy.

**Engineering implication:** each governed revision should be evaluated not only on its target capability but also on a declared set of prior competencies, dependencies and safety invariants. A local improvement can be a global regression.

**Limit:** survey coverage is centered on pretrained machine-learning models, especially vision transformers; it is not a direct recipe for IThink's symbolic, algorithmic and SQL-backed knowledge architecture.

## 2. Cross-source synthesis

1. **Durability requires delayed evidence.** Immediate performance is a noisy proxy for long-term learning.
2. **Assessment may alter the assessed system.** Retrieval, feedback, hinting and repeated exposure must be treated as interventions.
3. **Retention is horizon-relative.** “Retained” must identify when, under which retrieval conditions and against which criterion.
4. **Forgetting is not one phenomenon.** Retrieval failure, interference, changed cue/context, skill decay, supersession, deletion and inaccessible storage must remain distinct.
5. **Interference has direction and target.** New learning can disrupt older competence; older routines can intrude into new tasks.
6. **Transfer is a vector, not a scalar.** Similarity along one dimension does not imply transfer along all dimensions.
7. **Continual updates create regression risk.** New capability must be evaluated against a preserved historical baseline.
8. **A benchmark can be contaminated by repeated exposure.** Reuse, memorization, feedback leakage and test adaptation must be disclosed.
9. **Human memory analogies are hypotheses for engineering.** No direct neural-to-software equivalence is assumed.
10. **Missing assessment is not forgetting.** No test, inaccessible evaluator or unobserved skill yields NOT_ASSESSED/UNKNOWN, not failure.

## 3. Operational distinctions required by AL-338

| Observation | Permitted interpretation | Forbidden shortcut |
|---|---|---|
| No retrieval attempt | NOT_ASSESSED | Forgotten |
| Retrieval fails once | Retrieval failure observed | Knowledge erased |
| Correct with hint | Assisted retrieval/performance | Independent mastery |
| Correct immediately after study | Acquisition performance | Durable retention |
| Correct on delayed independent test | Retention evidence within scope | Universal competence |
| Old task declines after update | Regression signal | Proven catastrophic forgetting without baseline/controls |
| New task succeeds in same domain | Local transfer evidence | Far transfer |
| Old answer intrudes | Interference candidate | Canonical overwrite |
| Canonical record superseded | Version/lifecycle event | Memory loss |
| Benchmark reused during tuning | Exposure/contamination | Independent validation |

## 4. Sources and citation URLs

- Cepeda et al. (2006): https://doi.org/10.1037/0033-2909.132.3.354
- Soderstrom & Bjork (2015): https://doi.org/10.1177/1745691615569000
- Barnett & Ceci (2002): https://doi.org/10.1037/0033-2909.128.4.612
- Roediger & Karpicke (2006): https://doi.org/10.1111/j.1467-9280.2006.01693.x
- Unsworth et al. (2013): https://doi.org/10.1037/a0033743
- Zhou et al. (2024): https://doi.org/10.24963/ijcai/2024/924

## 5. Evidence limitations

- These studies do not validate an IThink retention algorithm.
- No single spacing interval, forgetting curve or transfer metric is prescribed.
- Human memory effects are not presumed to map one-to-one onto symbolic memory, SQL storage, procedural algorithms or model parameters.
- A longitudinal benchmark is valid only if task identity, evaluator version, exposure history, hints, feedback, domain conditions and retention interval are controlled or explicitly modeled.
- Transfer evidence must be scoped to the tested dimensions and domain.
- AL-338 is an audit/coordination specification, not a new memory engine, evaluator, scheduler, transfer estimator or continual-learning optimizer.
