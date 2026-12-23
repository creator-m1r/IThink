# AL-AR04-470 — Нейробиология метапознания, уверенности и мониторинга ошибок

**Версия:** 1.0. **Статус:** исследовательское дополнение L1; документальная спецификация, не реализация.  
**Предпосылки:** AL-AR04-435 (эпистемическое состояние и метакогнитивный интеллект), AL-105 (confidence monitoring/calibration), AL-107 (uncertainty/ignorance), AL-097 (evidence integration), AL-247 (internal models/prediction error), AL-441 (executive control).  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение и критически важное ограничение

AL-470 исследует нейробиологические и когнитивные основания того, как организм оценивает качество собственных решений, воспоминаний и когнитивных операций; как выражает неопределённость и уверенность; как замечает ошибки без внешней обратной связи; как различает правильность ответа и точность собственной самооценки.

**AL-470 — evidence supplement, а не новый владелец метапознания.** Каноническое интегрированное эпистемическое состояние, карта знания/незнания, компетенций и понимания остаётся в AL-435. Мониторинг confidence, калибровка и метакогнитивные сигналы принадлежат AL-105; типы неопределённости — AL-107. AL-470 добавляет научно ограниченные различия, источники, алгоритмы оценки публикаций и проекции доказательств.

Нельзя трактовать этот документ как доказательство сознания, субъективного опыта, полного доступа системы к собственным внутренним процессам или достижения AGI. Метакогнитивный функциональный отчёт — это измеряемая/вычисляемая оценка, а не доказательство феноменального переживания.

## 2. Архитектурная конституция и владельцы

IThink — один когнитивный субъект с одной идентичностью, общим Working State, единой логической долговременной памятью и одной канонической World Model. Алгоритмы AL-470 — процедуры анализа доказательств, принадлежащие этому разуму; это не ансамбль независимых наблюдателей.

| Владелец | Каноническая ответственность | Граница AL-470 |
|---|---|---|
| AL-073 | единая Cognitive Identity/runtime | AL-470 не создаёт независимый метакогнитивный субъект |
| AL-435 | интегрированная epistemic self-model: claims, gaps, competence, understanding, verification obligations | AL-470 передаёт нейронаучные различия; не создаёт второй registry/self-model |
| AL-105 | confidence monitoring, metacognitive signals, calibration and cognitive-control interface | не реализует второй confidence estimator |
| AL-107 | uncertainty taxonomy, ignorance map, epistemic risk and abstention | не создаёт вторую модель неопределённости |
| AL-097 | evidence integration and belief revision | не меняет статус знания и не объединяет доказательства самостоятельно |
| AL-095/100 | prediction error and causal-model revision | не создаёт второй prediction-error engine |
| AL-247 | internal models, prediction and counterfactual reasoning | использует его traces как вход evidence review |
| AL-106/429 | open inquiry, hypothesis competition, evidence lifecycle and scientific experiment design | не создаёт inquiry scheduler |
| AL-441 | executive cognitive control, sequencing, monitoring and recovery | не выбирает следующую операцию и не управляет контролем |
| AL-427 | strategic valuation, trade-offs, priorities and choice | не присваивает стратегические приоритеты |
| AL-439 | attention allocation | не распределяет внимание |
| AL-440 | working memory and context continuity | не владеет активным когнитивным состоянием |
| AL-182/183 + canonical provenance services | source/event provenance and immutable lineage | не создаёт второй provenance graph |
| AL-417; AL-420/028 | external action authorization; workflow/execution | метакогнитивная оценка не даёт разрешения на действие |

**Проверка границ:** AL-470 может описывать, какие сигналы связаны с уверенностью, ошибкой и мониторингом, но не вычисляет production confidence; не устанавливает истину; не принимает стратегические решения; не переключает когнитивные операции; не изменяет память или политику. Все предложения возвращаются соответствующему владельцу с источником, ограничениями и статусом.

## 3. Операциональные определения

- **First-order task process:** исходное восприятие, извлечение памяти, решение, вычисление или иная предметная операция, результат которой оценивается.
- **Second-order metacognitive judgment:** оценка качества/вероятной точности конкретного результата первой операции.
- **Confidence:** субъективная или вычислительная оценка определённого решения/утверждения/действия при конкретном контексте и доступной информации; не тождественна вероятности истины без калиброванной модели.
- **Uncertainty:** неопределённость относительно состояния, исхода, параметра, модели или доступной информации; типизация принадлежит AL-107.
- **Calibration:** соответствие предсказанной уверенности эмпирической частоте правильности в заданном reference class и условиях.
- **Metacognitive sensitivity/discrimination:** способность различать собственные правильные и ошибочные ответы по уровню confidence; не тождественна среднему уровню confidence.
- **Confidence bias/criterion:** систематическая склонность использовать шкалу уверенности выше/ниже без обязательного изменения чувствительности.
- **Metacognitive efficiency:** отношение/связь metacognitive sensitivity с first-order performance в рамках конкретной модели и предпосылок; не универсальная единица способности.
- **Error occurrence:** объективное расхождение результата с заданным критерием/ground truth в определённой задаче.
- **Error awareness/report:** поведенческая или субъективная регистрация ошибки; отсутствие отчёта не доказывает отсутствие внутренних сигналов.
- **Error monitoring:** оценка наличия, направления, величины или последствий ошибки; может быть бинарной или метрической.
- **Feeling of knowing:** прогноз возможности извлечь ответ до успешного воспроизведения; не само воспоминание и не точность будущего ответа.
- **Judgment of learning:** оценка вероятности будущего запоминания/воспроизведения; не равна фактическому recall.
- **Prospective uncertainty:** оценка неопределённости до ответа/действия.
- **Retrospective confidence:** оценка после ответа, иногда после feedback; temporal position обязательна.
- **Online monitoring:** оценка во время/сразу после когнитивной операции, пока ещё доступно вмешательство.
- **Post-hoc explanation:** последующий рассказ о процессе; не автоматически достоверная причинная трасса.
- **Evaluator independence:** независимость процедуры/данных/критерия оценки от проверяемого вывода; не количество проверяющих.
- **Reference class:** определённый набор случаев, по которому калибруется уверенность; без него calibration claim неполон.

## 4. Разведение метрик: обязательное

| Конструкт | На что отвечает | Что не доказывает |
|---|---|---|
| Accuracy | Насколько первый ответ соответствует критерию | Насколько субъект знает, что он прав |
| Mean confidence | Насколько высока средняя самооценка | Калибровку или чувствительность |
| Calibration | Соответствует ли частота успеха заявленной уверенности | Умение ранжировать свои ответы |
| Sensitivity/discrimination | Отличает ли confidence правильные ответы от неправильных | Соответствие шкалы абсолютным вероятностям |
| Bias/criterion | Насколько смещена шкала ответов | Фактическую accuracy |
| Metacognitive efficiency | Связь метакогнитивной чувствительности с first-order performance при выбранной модели | Универсальную способность метапознания |
| Error awareness | Замечена/сообщена ли ошибка | Полное осознание механизма ошибки |
| Error magnitude monitoring | Оценена ли величина/направление ошибки | Правильность причинного объяснения ошибки |
| Confidence update | Изменилась ли уверенность после информации | Что изменение было рациональным или улучшило точность |

Каждая публикация должна быть разобрана с учётом задачи, выборки, масштаба, критерия правильности, response bias, количества trials, base rate, обратной связи и статистической неопределённости. Не сравнивать сырые confidence scores из разных шкал без обоснованного преобразования.

## 5. Многоуровневая схема метакогнитивной оценки

Эта схема — карта для чтения исследований, не последовательный runtime:
1. **Объект оценки:** конкретный ответ, claim revision, inference step, memory retrieval или action prediction.
2. **Первичный результат:** результат предметной операции и доступный объективный критерий.
3. **Локальные сигналы:** качество входа, неопределённость представления, конкуренция альтернатив, latency, ошибка прогноза и контекст.
4. **Метакогнитивное суждение:** confidence, feeling-of-knowing, judgment-of-learning, error report или другое операциональное измерение.
5. **Качество самооценки:** calibration, sensitivity, criterion/bias, temporal accuracy, evaluator reliability.
6. **Обнаруженная проблема:** overconfidence, underconfidence, uncertainty, conflict, unassessed region, evaluator failure или missing criterion.
7. **Возможная регуляция:** verify, retrieve, re-compute, clarify, defer, abstain, escalate; решение и исполнение остаются у AL-105/107/435/441/427 и внешних авторизаторов.
8. **Фактический результат:** позже доступный feedback/ground truth и обновлённая оценка качества мониторинга.
9. **Документирование:** immutable provenance, version, method, limits, negative evidence and unresolved alternatives.

Не каждый эксперимент измеряет все слои. Пропущенный слой остаётся UNKNOWN/UNASSESSED, а не заполняется предположением.

## 6. Нейробиологические данные: распределённые процессы

| Наблюдаемые области/сигналы | Что исследуется | Ограничение |
|---|---|---|
| Anterior/rostrolateral/dorsolateral prefrontal cortex | confidence judgments, self-evaluation, integration of task evidence | неоднородные участки и задачи; нет единого метакогнитивного модуля |
| Dorsomedial prefrontal cortex | оценка качества предпочтительных/ценностных суждений, monitoring | результат зависит от определения правильности при субъективных предпочтениях |
| Anterior insula | interoceptive/salience/uncertainty-related contributions and metacognitive evaluation | activation не является специфическим маркером уверенности |
| Anterior cingulate / sgACC | conflict, prediction-response consistency, error and control signals | эти процессы не тождественны сознательному осознанию ошибки |
| Striatum / putamen | confidence-related coding under decision/prediction congruence, action/value learning | нельзя смешивать confidence, value, reward and action selection |
| EEG/ERP ERN/Ne, Pe and related signals | time-resolved error-related activity and post-response processing | ERP components зависят от reference, task, timing, preprocessing and report |
| Distributed sensory/motor circuits | local uncertainty representations and first-order evidence quality | локальная неопределённость не тождественна абстрактной самооценке |

Обзор Fleming (2024) предлагает связывать локальные представления неопределённости с более абстрактной уверенностью в собственном решении через модели когнитивной системы; обзор Fleming (2026) расширяет интегративный взгляд на межвидовые данные и преобразование локальной неопределённости в self-evaluation. Эти работы дают исследовательскую рамку, а не готовую нейроархитектуру IThink. <https://doi.org/10.1146/annurev-psych-022423-032425> <https://doi.org/10.1038/s41583-026-01081-x>

В исследовании Liu & Yu (2024) неинформативные предсказания смещали решения и confidence, показывая, почему уверенность должна оцениваться относительно валидности сигнала и фактической точности. В Human Brain Mapping (2024) авторы специально различали метакогнитивную оценку предпочтений и объективную точность восприятия. <https://doi.org/10.1016/j.neuroimage.2024.120670> <https://doi.org/10.1002/hbm.26651>

## 7. Тридцать шесть алгоритмов анализа научных доказательств

Каждый алгоритм — процедура анализа источника/исследования, а не исполняемый механизм метапознания. Входы, операции, выходы, отказ и проверки раскрываются полностью; отсутствие данных не восполняется догадкой.

### AL470.01 — Construct decomposition and level separation

Input: task, judgment, confidence report, outcome and cognitive trace. Separate first-order task processing, second-order evaluation, metacognitive knowledge, online monitoring, control decision and retrospective explanation. Preserve which level each measure targets. Output: construct graph with operational definitions. Verify no second-order claim is inferred from first-order accuracy alone.

### AL470.02 — Confidence object binding

Bind every confidence estimate to one exact proposition, decision, action, memory retrieval or inference step; include scope, task, time, evidence snapshot and evaluator. Reject free-floating confidence values. Output: claim-bound confidence record. Verify the referent and revision are resolvable.

### AL470.03 — Confidence scale and response-format audit

Record binary/ordinal/continuous response format, anchors, calibration instructions, scale range, response mapping and missing-value behavior. Detect scale changes across studies or tasks. Never compare raw values across incompatible instruments without validated transformation.

### AL470.04 — Metacognitive sensitivity versus confidence bias

Separate ability to discriminate correct from incorrect judgments from overall tendency to report high/low confidence. Identify criterion, bias, sensitivity and first-order performance measures. Output separate metrics and uncertainty intervals. Verify confidence mean is not reported as metacognitive accuracy.

### AL470.05 — Calibration curve reconstruction

Partition predictions into predeclared confidence bins or use a justified continuous calibration model; compare predicted confidence with empirical frequency in the same reference class; report sample counts, uncertainty and binning sensitivity. Do not equate calibration with discrimination.

### AL470.06 — Resolution and discrimination analysis

Assess whether higher confidence ranks better-supported/correct outcomes above weaker/incorrect ones. Record ROC/AUC or suitable metric, class balance, ties, sample size and task dependence. Do not infer probability calibration from ranking ability.

### AL470.07 — Metacognitive efficiency appraisal

Where suitable, assess metacognitive sensitivity relative to first-order performance using an explicitly justified estimator and assumptions. Preserve limitations, model fit and alternative metrics; do not treat one scalar as universal metacognitive capacity.

### AL470.08 — Type-1/type-2 performance separation

Identify first-order response and second-order confidence/error report for each trial or episode. Preserve temporal order and missingness. Verify the metacognitive measure is not accidentally computed from the same criterion it is meant to predict without acknowledging dependence.

### AL470.09 — Prospective uncertainty versus retrospective confidence

Separate uncertainty estimated before committing to a response from confidence reported after response, feedback or outcome. Record what information was available at each time. Do not use post-outcome confidence as if it were pre-decision confidence.

### AL470.10 — Error awareness without external feedback

Identify whether participant detects and reports an error before external correctness feedback. Record objective error criterion, awareness latency, report criterion and false alarms. Distinguish error occurrence from conscious/behavioral error report.

### AL470.11 — Error magnitude and directional monitoring

For continuous temporal, spatial or numerical responses, preserve direction and magnitude of error, not only correct/incorrect category. Assess whether self-monitoring tracks signed deviation, absolute deviation or category. Do not infer precision from binary error awareness.

### AL470.12 — Confidence updating after feedback

Trace confidence before and after feedback, feedback reliability, source, delay, congruence and outcome. Separate appropriate updating, underreaction, overreaction and regression to the mean. Do not interpret change alone as learning.

### AL470.13 — Prediction-induced confidence bias

Analyze how prior expectations or cues influence response and subsequent confidence even when cue is non-informative. Preserve cue validity, randomization, task difficulty and congruence. Test whether apparent confidence improvement reflects actual accuracy or response bias.

### AL470.14 — Fluency and familiarity confound analysis

Identify processing fluency, retrieval ease, repetition, familiarity, speed and subjective confidence. Test whether these cues predict correctness in the evaluated task. Record cases where fluency raises confidence without improving accuracy.

### AL470.15 — Source reliability and confidence attribution

Separate confidence in a source, confidence in extracted content, confidence in interpretation and confidence in the final claim. Record source track record, independence, access, incentives, provenance and corroboration. Do not propagate source confidence unchanged through inference.

### AL470.16 — Evidence aggregation and confidence inheritance

Trace how confidence is combined across premises, evidence, tools and inference steps. Identify dependence, shared data, common assumptions and duplicated sources. Reject naive averaging or multiplication when independence and model assumptions are unsupported.

### AL470.17 — Confidence under conflicting evidence

Represent confidence for competing hypotheses separately; preserve evidence polarity, dependence, scope and unresolved conflict. Determine whether confidence should be withheld, partitioned by scope or recalculated by an existing owner. Do not erase disagreement through averaging.

### AL470.18 — Knowledge-of-ignorance and uncertainty taxonomy

Distinguish known unknown, unassessed region, unavailable evaluator, ambiguous referent, missing evidence, model uncertainty, stochastic variability, disagreement and unknown unknown. Map epistemic categories to AL-107; do not claim exhaustive ignorance detection.

### AL470.19 — Confidence in memory retrieval

Separate feeling of knowing before retrieval, judgment of learning, retrospective confidence after recall and actual later recall accuracy. Record delay, cue, interference and feedback. Do not treat familiarity as successful retrieval.

### AL470.20 — Confidence in reasoning steps

Bind confidence separately to premises, transformations, intermediate results and conclusion. Identify the weakest unsupported dependency and whether a conclusion relies on unverified steps. Do not collapse a multi-step derivation into one unqualified score.

### AL470.21 — Confidence transfer across domains

Assess whether calibration in one task, modality, population or domain predicts another. Require held-out target-domain evidence and record domain shift. No global confidence calibration is inferred from a narrow benchmark.

### AL470.22 — Evaluator competence and independence

Assess the evaluator's domain expertise, access to ground truth, blind spots, calibration, incentives, dependence on the original answer and method. Record independent validation. Self-assessment alone cannot certify evaluator quality.

### AL470.23 — Metacognitive monitoring versus control

Separate detection/assessment of uncertainty from action to seek information, defer, abstain, re-check or change strategy. Map monitoring signals to AL-105/435 and control transitions to AL-441/427. Do not create a new controller.

### AL470.24 — Abstention threshold evidence review

Analyze when abstention, qualification, clarification or further checking improves outcomes under task-specific costs. Record false acceptance, false abstention, risk and authorization policy. Do not set universal thresholds in AL-470.

### AL470.25 — Rechecking and information-seeking trigger

Identify evidence that triggers verification, source retrieval, recalculation, experiment or human escalation. Record expected benefit, cost, delay and stop condition; delegate inquiry to AL-106/429 and information search to AL-468.

### AL470.26 — Confidence and decision utility separation

Distinguish belief confidence from decision utility, risk tolerance, preference and action threshold. A low-confidence claim can still support a low-risk reversible action under policy; a high-confidence claim can be insufficient for high-impact action.

### AL470.27 — Post-error adaptation and error attribution

Separate detection, acknowledgment, localization, causal diagnosis, correction proposal and generalization. Distinguish self-caused error from noisy input, tool failure, environment change and evaluator error. No automatic policy rewrite.

### AL470.28 — Error-related neural signal appraisal

For ERN/Ne, Pe, EEG/ERP, fMRI and other measures, record timing, reference, task, preprocessing, reliability and alternative interpretation. Neural correlates are not direct readouts of subjective awareness.

### AL470.29 — Prefrontal metacognition evidence appraisal

Evaluate anterior/rostrolateral/dorsolateral/dorsomedial prefrontal findings by task, lesion/stimulation/imaging method, population and dependent measure. Avoid treating prefrontal cortex as a single metacognitive module.

### AL470.30 — Anterior insula and cingulate evidence appraisal

Separate interoceptive salience, uncertainty, conflict, error monitoring and self-evaluation interpretations. Record task-specific evidence and competing functions; activation does not identify a unique psychological process.

### AL470.31 — Striatal and confidence coding evidence appraisal

Separate value, action selection, learning, response congruence and confidence-related activity. Record direction and task interaction; do not label striatal activation as confidence itself without convergent evidence.

### AL470.32 — Neural method causal-strength classification

Classify fMRI/EEG associations, lesion evidence, stimulation, pharmacological manipulation and animal interventions separately. Record confounds, spatial/temporal resolution and causal scope. Do not promote correlational localization to causal architecture.

### AL470.33 — Cross-species metacognition transfer audit

Separate behavioral uncertainty monitoring in animals from human verbal reports and subjective phenomenology. Record task design, training, alternative associative explanations and criterion. No direct equivalence of subjective experience is assumed.

### AL470.34 — Temporal granularity and monitoring latency

Determine whether monitoring is trial-level, step-level, episode-level, retrospective or longitudinal. Record detection latency and opportunity to intervene. Do not assume one monitoring timescale explains all cognition.

### AL470.35 — Metacognitive bias and self-deception analysis

Identify overconfidence, underconfidence, hindsight bias, confirmation bias, motivated reasoning and evaluator dependence as distinct mechanisms or candidate explanations. Require behavioral evidence; do not diagnose bias from disagreement alone.

### AL470.36 — Research synthesis and architecture handoff

Synthesize evidence by construct, task, measure, species, neural method, causal strength and limitations. Map findings to AL-105, AL-107, AL-435, AL-097, AL-095/100, AL-441 and AL-423. Label analogy, hypothesis or validated result; no new runtime owner.

## 8. Передача результатов каноническим владельцам

| Владелец | Что получает | Что AL-470 не делает |
|---|---|---|
| AL-435 | evidence по self-model, claims, gaps, understanding, evaluator limitations | не создаёт второй epistemic registry |
| AL-105 | различия calibration/sensitivity/bias, temporal confidence and error signals | не реализует второй estimator/controller |
| AL-107 | evidence о типах uncertainty, unknown/unassessed/unavailable и abstention limitations | не заменяет uncertainty taxonomy |
| AL-097 | evidence dependence/conflict and belief-revision limitations | не принимает knowledge verdict |
| AL-095/100/247 | prediction-response mismatch, prediction bias, error traces | не создаёт prediction-error engine |
| AL-106/429 | исследовательские вопросы и discriminating tests | не управляет inquiry lifecycle |
| AL-441 | evidence о мониторинге процесса, задержке и corrective opportunity | не выбирает следующую операцию |
| AL-427 | различие confidence, utility, risk and preference | не принимает стратегическое решение |
| AL-182/183 | требования к provenance binding и revision-specific lineage | не создаёт отдельную provenance system |
| AL-423/073 | только проверенные, версионированные предложения | не меняет World Model или cognitive identity |

Передача — read-only/evidence proposal. Получатель принимает собственное решение о включении данных в нормативную спецификацию. AL-470 не обладает правом записи в каноническую память, принятия знания, управления вниманием, изменения целей, исполнения действий или самоизменения.

## 9. Семьдесят восемь инвариантов

1. AL-470 is a documentary neuroscience and evidence specification, not an executable metacognition subsystem.
2. AL-073 remains the sole owner of cognitive identity and shared runtime.
3. AL-423 remains the sole canonical World Model.
4. AL-435 remains the canonical integrated epistemic self-model and metacognitive intelligence owner.
5. AL-105 retains confidence monitoring, metacognitive signals, calibration and cognitive control interfaces.
6. AL-107 retains uncertainty classes, ignorance mapping, epistemic risk and abstention ownership.
7. AL-097 retains evidence integration and belief revision.
8. AL-095/100 retain prediction-error and causal-model revision ownership.
9. AL-106/429 retain open inquiry, scientific hypotheses, evidence lifecycle and experimental design.
10. AL-247 retains internal models, prediction error and counterfactual reasoning.
11. AL-441 retains executive cognitive control, operation sequencing, goal maintenance and recovery.
12. AL-427 retains strategic valuation, trade-offs, prioritization and choice.
13. AL-439 retains attention allocation and access control.
14. AL-440 retains working memory and context continuity.
15. AL-182/183 and canonical provenance services retain source/event provenance.
16. AL-470 does not create a second confidence estimator, metacognitive controller, epistemic state registry or provenance graph.
17. Confidence must bind to an exact proposition, action, retrieval or inference step.
18. Unbound confidence values are invalid for consequential claim assessment.
19. Confidence, correctness, truth, evidence quality and decision utility are distinct.
20. High confidence does not establish truth.
21. Low confidence does not establish falsity.
22. Calibration and discrimination/sensitivity are different properties.
23. Calibration is reference-class, task, time and condition dependent.
24. Raw confidence scales from different instruments are not automatically comparable.
25. Confidence means cannot replace calibration analysis.
26. Metacognitive sensitivity cannot be inferred from first-order accuracy alone.
27. First-order task performance and second-order evaluation remain separately recorded.
28. Prospective uncertainty and retrospective confidence are different temporal measures.
29. Post-feedback confidence cannot be treated as pre-decision confidence.
30. Error occurrence and error awareness/report are different events.
31. Absence of error report does not prove absence of internal error signal.
32. Error awareness without feedback requires a defined objective error criterion.
33. Binary correctness measures do not capture directional or magnitude error monitoring.
34. Confidence updates must retain feedback source, reliability and timing.
35. Prediction cues can bias confidence independently of information validity.
36. Fluency and familiarity are not proof of correctness.
37. Source confidence is not automatically inherited by derived claims.
38. Evidence dependence must be assessed before aggregation.
39. Duplicated citations do not constitute independent replications.
40. Conflicting evidence remains visible until resolved under the appropriate owner.
41. Unknown, unassessed, unavailable and disputed remain distinct epistemic states.
42. Unknown unknowns cannot be claimed to be exhaustively enumerated.
43. Confidence in memory retrieval differs from actual recall accuracy.
44. Judgment of learning differs from retrospective recall confidence.
45. Confidence in premises, inference steps and conclusion must not be collapsed without justification.
46. Calibration does not transfer globally across domains without target-domain evidence.
47. Evaluator quality requires independent validation where consequential.
48. Self-assessment alone cannot certify evaluator reliability.
49. Metacognitive monitoring is distinct from control action.
50. AL-470 does not select next cognitive operations or alter goals.
51. Abstention thresholds are task-specific and remain with AL-107 and authorized policies.
52. Verification triggers do not authorize external actions.
53. Information retrieval remains with AL-468 and inquiry owners.
54. Decision utility and confidence are distinct variables.
55. Risk tolerance and action authorization remain outside AL-470.
56. Error detection, localization, causal diagnosis and correction are separate stages.
57. One observed error does not justify automatic general-rule modification.
58. Neural error signals are not direct readouts of subjective awareness.
59. ERN/Ne and Pe are operational EEG/ERP measures with task- and method-dependent interpretations.
60. Prefrontal regions are functionally heterogeneous; no single metacognitive center is asserted.
61. Anterior insula and cingulate activations are not uniquely diagnostic of metacognition.
62. Striatal activity must be interpreted in task context and alternative functions.
63. fMRI association does not establish causal mechanism.
64. Lesion, stimulation, pharmacological and animal evidence retain method-specific limits.
65. Animal uncertainty monitoring does not establish human-like subjective experience.
66. Human metacognitive findings do not establish equivalent artificial phenomenology.
67. Monitoring operates at multiple temporal scales.
68. Retrospective and online metacognition must remain distinguishable.
69. Overconfidence, underconfidence, hindsight and confirmation bias are not interchangeable labels.
70. Disagreement alone does not prove bias or self-deception.
71. All assessments preserve task, population, method, sample and uncertainty.
72. Conflicting studies and negative results remain visible.
73. Read-only projections cannot mutate canonical claims, memory, goals or policies.
74. AL-470 cannot bypass AL-417 action authorization.
75. AL-470 cannot bypass AL-028/420 execution and workflow ownership.
76. All EXP-383 review scenarios begin NOT_STARTED.
77. Structural/documentary checks do not establish empirical or biological validity.
78. AL-470 must not claim AGI, consciousness, subjective introspection or complete self-knowledge.

## 10. Десять read-only проекций

### IM470-P01 — Claim-bound confidence ledger

Confidence observations bound to exact claim/action/retrieval/inference revisions, task, time, evidence snapshot, scale, assessor and provenance.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.
### IM470-P02 — Calibration and sensitivity profile

Separate calibration, discrimination, bias, resolution, metacognitive efficiency, sample counts, uncertainty intervals and reference class.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.
### IM470-P03 — First-order/second-order performance view

Paired task outcomes and metacognitive judgments with timing, feedback availability, missingness and objective criterion.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.
### IM470-P04 — Error awareness and magnitude profile

Error occurrence, detection/report, latency, false alarms, direction, magnitude, feedback and temporal resolution.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.
### IM470-P05 — Confidence updating timeline

Pre-feedback and post-feedback confidence, feedback reliability, congruence, update size and later outcome.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.
### IM470-P06 — Evidence dependence and conflict map

Source lineage, common datasets/methods, duplicated citations, conflicting hypotheses and unresolved dependence.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.
### IM470-P07 — Ignorance and evaluator boundary map

Known unknowns, unassessed regions, unavailable evaluators, ambiguity, evaluator validation and blind spots.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.
### IM470-P08 — Monitoring-to-control handoff

Monitoring evidence, proposed verification/abstention request, cost, policy owner and authorized control transition; read-only.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.
### IM470-P09 — Neural evidence atlas

Region/circuit, signal, method, species, task, timing, causal strength, alternative functions and limitations.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.
### IM470-P10 — Architecture and evidence maturity map

Source-to-algorithm traceability, evidence level, owner mapping, unresolved questions and prohibited subsystem duplication.

**Режим:** read-only evidence view. Проекция не меняет canonical claim, confidence state, memory, World Model, goal, policy, learning trajectory или action permission.

## 11. Критерии документальной зрелости L1

- 36 алгоритмов AL470.01–AL470.36.
- 78 инвариантов.
- 10 read-only проекций IM470-P01–P10.
- EXP-383 содержит 96 уникальных сценариев T383-001–T383-096, восемь групп по двенадцать, все NOT_STARTED.
- Research 58 содержит 10 библиографических записей (включая одну явно помеченную full-text duplicate entry) и 3 синтезирующие записи.
- Каждый источник имеет URL/DOI, тип, вклад, ограничения и архитектурную область применимости.
- Все нейронаучные утверждения различают ассоциацию, причинное вмешательство, вычислительную модель и теоретическую интерпретацию.
- Нет нового runtime, SQL schema, confidence engine, metacognitive controller, self-model, memory или World Model.
- Не заявляются человеческие/животные эксперименты, нейрозаписи, стимуляции, lesion-процедуры, клиническая оценка, независимые репликации, benchmark, CI или GitHub Actions.
- Структурные проверки документов не доказывают научную истинность, нейронную причинность, субъективное сознание или эквивалентность человеческому метапознанию.


## AL-507 interface adoption — cross-owner outcome evidence

AL-470 remains a neurobiological and cognitive evidence supplement. It does not own production confidence estimation, calibration, runtime monitoring or policy changes; these remain with AL-105 and other canonical owners. AL-507 may reference AL-470's distinctions and evidence when defining calibration target types, evaluator limitations and metacognitive measures. Research evidence preserves population, task, method, measurement, causal strength and uncertainty. Neural correlation or analogy cannot prove that an IThink software mechanism exists or is calibrated.
