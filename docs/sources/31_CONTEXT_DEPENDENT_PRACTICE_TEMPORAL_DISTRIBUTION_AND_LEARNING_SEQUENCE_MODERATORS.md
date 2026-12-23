# Research 31 — Context-Dependent Practice, Temporal Distribution & Learning-Sequence Moderators

**Связь:** AL-AR04-332.  
**Назначение:** научное основание для сохранения контекста и fidelity в межалгоритмических handoff. Это не спецификация универсального расписания обучения.

## R31-001 — Meta-analysis of retrieval, distributed and interleaved practice in authentic classrooms (2026)

**Ruitenburg, S. K., Goos, M., Lambert, G., Kirschner, P. A., Jarodzka, H., & Camp, G. (2026).** *A Meta-Analysis of the Effectiveness and Boundary Conditions of Retrieval Practice, Distributed Practice, and Interleaved Practice in Authentic School Classrooms*. Educational Psychology Review 38, Article 137.  
DOI: https://doi.org/10.1007/s10648-026-10225-5  
Open access: https://link.springer.com/article/10.1007/s10648-026-10225-5

**Finding:** Three-level meta-analysis of 233 effect sizes from 53 studies published 2006–2024, with 7,303 participants. Reported mean effects: retrieval/testing g=0.37, distributed practice g=0.20, interleaving g=0.40. Moderator patterns include knowledge type, post-test format, retention interval, inter-study interval relative to retention interval, and feedback provision/timing. Authors emphasize that the underlying cognitive processes must be elicited and that context-dependent application is needed.

**Supports:** preserve task/knowledge type, actual temporal distribution, feedback timing, practice/test format and execution fidelity in the episode record.

**Does not establish:** an optimal interval for an individual, universal superiority of interleaving, or transfer to IThink's symbolic/robotic/autonomous-software tasks.

## R31-002 — The Distributed Practice Effect on Classroom Learning (2025)

**Mawson, R. D., & Kang, S. H. K. (2025).** *The Distributed Practice Effect on Classroom Learning: A Meta-Analytic Review of Applied Research*. Behavioral Sciences 15(6), 771.  
DOI: https://doi.org/10.3390/bs15060771  
Open access: https://www.mdpi.com/2076-328X/15/6/771

**Finding:** The review screened more than 3,000 articles and included 22 reports with 31 effect sizes and more than 3,000 learners. It reports a moderate average effect favoring distributed over massed practice (d=0.54; 95% CI [0.31, 0.77]). Moderator analysis was limited by the number of studies.

**Supports:** distinguish planned spacing from actually observed spacing; preserve session counts, elapsed intervals and interruptions.

**Does not establish:** a universal scheduling formula or an interval that should be used across all cognitive tasks.

## R31-003 — The optimal sequence for learning can depend on one's strategy (2025)

**Authors:** *The optimal sequence for learning can depend on one's strategy: An individual differences approach*. Learning and Individual Differences 120 (2025), 102684.  
DOI: https://doi.org/10.1016/j.lindif.2025.102684  
Open access: https://www.sciencedirect.com/science/article/pii/S1041608025000603

**Finding:** Across three experiments in category learning, the relative advantage of interleaved vs blocked presentation depended on whether participants relied on memorization/similarity or rule abstraction. Authors explicitly limit the task materials and discuss educational implications.

**Supports:** preserve the strategy rationale, task structure and sequencing conditions chosen by AL-235/AL-214; do not normalize all routes to one order.

**Does not establish:** fixed learner traits, universal individualization rules or a general result for all domains.

## 4. Engineering synthesis

1. An episode record must preserve the goal, task family, target construct and retention horizon.
2. Planned schedule and actual timestamps are different evidence.
3. Sequence, feedback and assistance level may moderate the interpretation of an outcome.
4. A handoff that drops context can make a later evaluation uninterpretable even if the payload remains syntactically valid.
5. Meta-analytic average effects must not be used as per-user/per-skill causal predictions.
6. AL-332 is an interoperability layer. It does not select spacing, retrieval, interleaving, blocking or practice dose.

## 5. Existing owner map and anti-duplication

- AL-019 — adaptive skill acquisition, curriculum, deliberate practice and skill evidence.
- AL-214 — learning trajectory and interval/activity planning.
- AL-216 — retrieval practice, self-explanation and delayed retrieval.
- AL-235 — strategy composition, compatibility, sequencing and interference.
- AL-230 — within-learner strategy efficacy experiments and causal evaluation.
- AL-272-28 — competency acquisition plan and verified learning path.
- AL-272-56 — self-model, learning-outcome assessment and capability evidence.
- AL-331 — evaluation instrument governance and measurement comparability.
- AL-332 — cross-owner episode identity, typed handoff, lifecycle consistency, execution reconciliation and evidence lineage.

## 6. Open questions

1. Which canonical owner should issue the root episode ID in each runtime pathway?
2. Which current owner schemas already expose idempotency keys and cancellation receipts?
3. Can all existing practice/retrieval/evaluation events be referenced without duplicating payloads?
4. Which owner is responsible for a partially completed cross-owner episode when multiple segments fail?
5. How should the system represent overlapping practice sessions without merging their independent goals?
6. How are consent and learner control propagated through asynchronous delayed retrieval?
7. How can actual temporal intervals be reconstructed when event clocks differ?
8. What is the minimum trace required to reproduce an episode without retaining unnecessary sensitive content?
9. How should schema migrations coexist with long-running learning episodes?
10. Which resource reservation owner provides a canonical reservation receipt?

## 7. Evidence boundaries

- A meta-analysis average is not an individualized treatment effect.
- A planned learning session is not an executed session.
- A successful retrieval attempt is not durable retention.
- Retention is not transfer.
- Transfer is not automatically robust competence.
- An episode lifecycle that closes successfully is not proof of learning efficacy.
