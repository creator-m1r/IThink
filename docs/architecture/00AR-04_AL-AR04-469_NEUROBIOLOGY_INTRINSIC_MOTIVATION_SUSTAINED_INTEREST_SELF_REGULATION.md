# AL-AR04-469 — Нейробиология внутренней мотивации, устойчивого интереса и саморегулируемого познания

**Версия:** 1.0. **Статус:** исследовательская архитектурная спецификация, документальная зрелость L1.  
**Предпосылки:** AL-AR04-466 (целенаправленное планирование), AL-AR04-467 (обучение и пластичность), AL-AR04-468 (информационный поиск).  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение и точная область

AL-469 систематизирует нейробиологические, психологические и вычислительно-теоретические данные о динамике мотивации, развитии интереса, поддержании познавательной деятельности, саморегуляции мотивационных состояний и адаптивном прекращении/возобновлении деятельности.

AL-469 исследует, как различаются:
- внутренний интерес к самой деятельности и мотивы, связанные с внешними последствиями;
- кратковременное побуждение и устойчивый интерес;
- субъективная ценность цели, commitment, усилие и фактическое достижение;
- автономия, компетентность, связанность с другими и внешнее принуждение;
- мотивация учиться, фактический learning progress и получение информации;
- мониторинг собственной мотивации и контроль когнитивных операций;
- адаптивная настойчивость и неадаптивное продолжение;
- восстановление после прерывания, пересмотр цели и отказ от неё.

Это evidence specification, а не новый мотивационный механизм IThink. Она не реализует желание, удовольствие, эмоцию, волю или сознание и не утверждает, что у цифровой системы есть субъективное переживание.

## 2. Архитектурные владельцы и запреты дублирования

| Владелец | Каноническая ответственность | Отношение AL-469 |
|---|---|---|
| AL-073 | единая когнитивная идентичность и runtime | мотивационные функции принадлежат одному разуму |
| AL-423 | единственная каноническая World Model | получает только предложения и доказательные записи |
| AL-00L | широкая функциональная модель эмоций, мотивации, потребностей и регуляции состояний | AL-469 уточняет нейробиологические основания отдельных процессов; не заменяет документ |
| AL-438 | открытое обнаружение аномалий, исследовательских возможностей и opportunity portfolio | AL-469 не обнаруживает и не ранжирует возможности |
| AL-468 | информационный поиск, epistemic value, novelty/surprise distinctions | AL-469 не создаёт второй curiosity/information-seeking mechanism |
| AL-441 | исполнительный контроль, поддержание целей, выбор последовательности когнитивных операций, мониторинг и восстановление | AL-469 не управляет последовательностью операций и не переключает цели |
| AL-427 | стратегическая ценность, trade-offs, приоритеты, выбор и пересмотр решений | AL-469 не присваивает стратегические приоритеты |
| AL-466 | prospective planning, goal-directed anticipation и иерархическое планирование | AL-469 не создаёт планировщик и не декомпозирует цели |
| AL-467 / AL-214 | пластичность, приобретение, консолидация, навыки, перенос и траектория обучения | AL-469 передаёт данные о мотивационных модераторах обучения |
| AL-440 | рабочая память и непрерывность контекста | прерывания и возврат изучаются без создания новой памяти |
| AL-434 | вычислительные и физические бюджеты, homeostasis | мотивационные предложения не обходят лимиты |
| AL-417 / AL-420 / AL-028 | разрешение внешних действий, оркестрация и исполнение | никакая мотивация не создаёт полномочий на действие |

**Граница с AL-441:** AL-469 может исследовать, почему человек хочет поддерживать цель или регулирует мотивацию, но не определяет, какая когнитивная операция выполняется следующей. **Граница с AL-427:** AL-469 описывает психологические и нейробиологические механизмы мотивации, но не решает, какая цель важнее. **Граница с AL-438/468:** AL-469 не создаёт сигнал обнаружения неизвестного или поиска информации. **Граница с AL-466:** AL-469 не планирует будущие действия.

## 3. Операциональные определения

- **Внутренняя мотивация:** вовлечённость в деятельность ради интереса/удовлетворения, присущих самой деятельности, в рамках конкретной теоретической операционализации.
- **Внешняя мотивация:** вовлечённость ради отделимых последствий, требований, наград, санкций, признания или других внешних/инструментальных исходов.
- **Интернализированная регуляция:** внешне заданное основание, которое субъект в разной степени принимает как собственное; степень автономии следует измерять, а не предполагать.
- **Автономия:** субъективное переживание самонаправленности и личного одобрения источника действия; не равна отсутствию правил или наличию меню выбора.
- **Компетентность:** переживание эффективности/способности в деятельности; отделять от объективного уровня навыка.
- **Связанность (relatedness):** переживание значимых отношений, принадлежности или поддержки; не выводить из простого присутствия других.
- **Интерес-состояние:** актуальный эпизод интереса в определённой ситуации и временном интервале.
- **Устойчивый индивидуальный интерес:** относительно долговременная склонность возвращаться к содержательной области, накапливать знания и добровольно взаимодействовать с ней.
- **Познавательный импульс (urge):** кратковременное побуждение получить ответ/продолжить исследование; не равен устойчивому интересу.
- **Цель:** представление о желаемом будущем результате; владельцы целей и планирования остаются AL-427/466/441.
- **Ценность цели:** субъективная/модельная оценка желаемого результата и связанных последствий.
- **Приверженность цели (commitment):** устойчивость намерения/вложения усилий в цель; измерять отдельно от ценности, декларации и результата.
- **Настойчивость:** продолжение деятельности при затратах или препятствиях; полезность зависит от обратной связи, ограничений и возможности изменить стратегию.
- **Learning progress:** изменение измеряемой компетенции/качества модели во времени; не тождественно субъективному ощущению прогресса.
- **Метамотивация:** мониторинг и регулирование собственных мотивационных состояний и выбор способов повлиять на них.
- **Самоконтроль:** регулирование поведения/мыслей при конфликте побуждений и целей; не всякая регуляция мотивации является самоконтролем.
- **Мотивационное избегание:** прекращение/отказ от активности по разным причинам; не автоматически лень, страх или отсутствие интереса.
- **Адаптивное disengagement:** прекращение или пересмотр цели при изменении ценности, данных, ограничений или достижимости.
- **Неадаптивная настойчивость:** продолжение затратной деятельности при достаточных основаниях остановиться/изменить стратегию; требует контекстной оценки.
- **Усилие:** физические, когнитивные, временные и эмоциональные затраты; субъективные и объективные меры различать.
- **Награда:** событие/сигнал в определённой модели обучения; не синоним удовольствия или ценности жизни.

## 4. Многоуровневая аналитическая модель мотивационной динамики

Эта модель используется только для разметки и анализа исследований, а не как новая последовательность runtime:
1. **Условия и состояние:** контекст задачи, ресурсы, физическое/когнитивное состояние, социальная среда, ограничения.
2. **Основание вовлечения:** интерес, автономия, внешнее требование, ожидаемый исход, привычка, ценность или смешанная комбинация.
3. **Оценка деятельности:** значимость, достижимость, соответствие компетенции, неопределённость, стоимость и риск.
4. **Активация/вовлечение:** выбор начать/продолжить, время, усилие, внимание и наблюдаемое поведение.
5. **Динамика прогресса:** фактическое обучение, субъективный прогресс, обратная связь, плато, ошибки и изменение сложности.
6. **Мониторинг мотивации:** осознание/оценка того, почему деятельность продолжается или прекращается; качество диагностики.
7. **Регуляторная стратегия:** изменение цели/ценности, условий, сложности, подзадачи, поддержки, паузы или прекращение; полномочия принадлежат владельцам.
8. **Результат:** приобретение, навык, завершение, отказ, перенос, восстановление либо неразрешённый исход.
9. **Обновление знания:** какие предположения о мотивации/обучении поддержаны, опровергнуты или остаются неизвестными.

Не каждый источник измеряет все слои. Отсутствующие данные остаются UNKNOWN. Временная последовательность не выводится из поперечного корреляционного дизайна.

## 5. Нейробиологическая карта: распределённые системы и ограничения

| Система/область | Возможное отношение к мотивации | Ограничение |
|---|---|---|
| Вентральный/дорсальный стриатум | оценка, обучение, выбор, усилие и регуляция поведения | не единый центр внутренней мотивации |
| Дофаминергические контуры среднего мозга | обучение, ожидание, энергизация и поведенческая активация | дофамин не равен удовольствию или универсальной шкале мотивации |
| Префронтальные сети | представление целей, поддержание правил, контроль и интеграция последствий | исполнительный контроль принадлежит AL-441, не AL-469 |
| Передняя островковая кора | интероцептивная значимость, автономия/состояние и интеграция сигналов | активность не является специфическим маркером автономии |
| Передняя поясная кора | конфликт, усилие, контроль и мониторинг | функции многозначны и зависят от задачи |
| Амигдала | значимость, обучение о последствиях, ожидаемые будущие исходы | не единственный центр целей/будущей награды |
| Гиппокамп | память, контекст, будущие сценарии и обучение | не отождествлять память с мотивацией |
| Сети внимания и сенсорные системы | доступность информации, поддержание вовлечения | заметность стимула не доказывает интерес |
| Норадренергическая система | ориентировка, состояние готовности и адаптация к неопределённости | не универсальный датчик усилия или мотивации |

Важная гипотеза литературы — автономия может быть связана с интересом и обучением через взаимодействие нескольких систем. Исследование Reeve & Lee (2025 online; выпуск 2026) изучало конкретную учебную задачу и выборку из 22 студентов; его нельзя превращать в универсальную нейронную формулу автономии. Обзор Poli et al. (2024) показывает, что любознательность может зависеть от динамики learning progress, а не только от уменьшения неопределённости. <https://doi.org/10.1007/s11031-025-10119-z> <https://doi.org/10.1016/j.tics.2024.02.001>

## 6. Тридцать семь алгоритмов анализа доказательств

Каждый алгоритм — ручная процедура научной оценки публикаций и результатов, не исполняемый компонент мозга.

### AL469.01 — Construct separation

Input: behavioral task, self-report, physiology, and neural data. Separate motive, desire, interest, goal, reward, effort, persistence, habit, and self-control as distinct constructs; identify each measure's operational definition and level. Output: construct map. Verify that no term is inferred solely from another.

### AL469.02 — Intrinsic/extrinsic regulation classification

For each activity, identify whether engagement is sustained by inherent interest/satisfaction, separable outcomes, internalized obligation, social contingencies, or mixed reasons. Record context and participant interpretation. Do not treat intrinsic and extrinsic as mutually exclusive or morally ranked.

### AL469.03 — Autonomy and volition evidence appraisal

Extract how choice, self-endorsement, perceived control, coercion, and meaningful rationale are operationalized. Separate objective choice availability from experienced autonomy. Record whether autonomy is manipulated, measured, or inferred; do not generalize one small task to all self-directed activity.

### AL469.04 — Competence and mastery signal analysis

Identify perceived competence, objective performance, challenge level, feedback, and mastery experience. Test whether motivation changes with actual improvement, perceived improvement, or confidence alone. Preserve dissociations between subjective competence and measured skill.

### AL469.05 — Relatedness and social-context appraisal

Identify belonging, collaboration, recognition, mentorship, social comparison, and audience effects. Distinguish supportive connection from external pressure or status reward. Record cultural and task context; do not assume solitary and collaborative motivation are equivalent.

### AL469.06 — Interest-state versus interest-development distinction

Classify situational interest, maintained situational interest, emerging individual interest, and well-developed individual interest when the source supports these stages. Record temporal span, repeated engagement, stored knowledge, value, and re-engagement evidence.

### AL469.07 — Short urge versus enduring interest

Separate momentary curiosity/urge from stable domain interest and repeated voluntary return. Require longitudinal or repeated-choice evidence for enduring claims. A single intense episode cannot establish a lasting preference.

### AL469.08 — Motivational time-course reconstruction

Reconstruct initiation, early engagement, maintenance, interruption, recovery, completion, and re-engagement. Record changing task value, competence, autonomy, progress, fatigue, and opportunity cost. Do not force a linear sequence where data are cross-sectional.

### AL469.09 — Goal endorsement and ownership

Determine who originated, selected, authorized, and endorsed a goal; distinguish externally assigned, adopted, jointly negotiated, and self-generated goals. Preserve authority separately from subjective endorsement; liking a goal does not grant permission to pursue it.

### AL469.10 — Goal value versus goal commitment

Separate anticipated value, commitment, intention, effort allocation, persistence, and actual attainment. Identify measures and time horizon. A declared commitment is not proof of sustained behavior or successful completion.

### AL469.11 — Flexible goal generation evidence

Analyze studies in which people invent or revise unusual, exploratory, playful, or intrinsically rewarding goals. Distinguish generative flexibility from strategic planning and authorized goal revision. Map planning ownership to AL-466/427/441.

### AL469.12 — Goal hierarchy and value conflict

Extract competing short-, medium-, and long-term goals, dependencies, and constraints. Determine whether conflict is motivational, informational, resource-based, or normative. Do not resolve priority conflicts inside AL-469; hand them to AL-427.

### AL469.13 — Persistence under delayed reward

Record delay, reward uncertainty, effort, discounting, intermediate feedback, and persistence criteria. Distinguish waiting, sustained effort, strategic postponement, and inability to disengage. Do not equate persistence with rationality.

### AL469.14 — Effort allocation and subjective cost

Separate physical, cognitive, temporal, emotional, and opportunity costs. Determine whether effort is measured objectively, self-reported, or inferred from choice. Preserve nonlinear and context-dependent effort sensitivity.

### AL469.15 — Learning progress and motivation coupling

Compare perceived and measured learning progress with engagement over time. Identify conditions where progress sustains interest, plateaus reduce it, or excessive difficulty prevents it. Do not equate information gain with learning progress.

### AL469.16 — Optimal challenge and learnability

Identify whether task difficulty is below skill, matched to skill, above current capacity, or structurally unlearnable. Record feedback quality and opportunity to improve. Distinguish productive difficulty from impossible or unsafe demands.

### AL469.17 — Feedback interpretation and motivational effects

Separate informational, controlling, evaluative, comparative, and competence-supportive feedback. Record timing, source, framing, and baseline. Do not assume praise, reward, or performance scores have uniform effects.

### AL469.18 — Reward and reinforcement separation

Distinguish reward prediction, reward receipt, reinforcement learning, hedonic response, incentive salience, and subjective satisfaction. Specify measured signal and task. Do not translate a dopamine or striatal finding into a universal motivation meter.

### AL469.19 — Autonomy-support versus control

Compare choice provision, rationale, acknowledgment, coercive language, surveillance, contingent reward, and meaningful structure. Record manipulation fidelity and perceived experience. A choice menu alone does not establish autonomy.

### AL469.20 — Metamotivation construct appraisal

Identify monitoring of one's motivational state and knowledge about how to alter it. Separate meta-level regulation from object-level effort and from generic metacognition. Record whether participants choose strategies based on an explicit diagnosis of their motivational state.

### AL469.21 — Motivational strategy selection

Extract strategy options (reframing, changing task value, proximal subgoals, environment design, social support, break, or task switching) and their evidence. Record when a strategy is selected, by whom, and with what outcome; do not prescribe a universal strategy.

### AL469.22 — Self-control conflict decomposition

Represent immediate desire, long-term goal, anticipated cost, temptation cue, control capacity, and chosen response separately. Distinguish motivational willingness from cognitive ability to inhibit. Preserve cases where self-control is not the appropriate solution.

### AL469.23 — Emotion and motivation interaction

Determine whether affect precedes, accompanies, mediates, or follows motivational change. Separate arousal, valence, threat, frustration, boredom, and interest where measures permit. Avoid diagnosing emotion from task persistence or neural activation alone.

### AL469.24 — Boredom and disengagement analysis

Identify under-stimulation, over-challenge, low meaning, low autonomy, repetition, fatigue, and blocked progress as competing explanations. Determine whether disengagement prompts switching, restoration, or avoidance. Do not treat boredom as one homogeneous state.

### AL469.25 — Fatigue, recovery, and state dependence

Separate sleep, physical fatigue, cognitive fatigue, stress, resource depletion, and task-specific saturation. Record direct measures and temporal recovery. Do not infer human fatigue from processor load or computational delay.

### AL469.26 — Habit and goal-directed motivation distinction

Determine whether repeated behavior is sensitive to current outcome value and contingency changes or is primarily cue-triggered/habitual. Record training history and devaluation/contingency tests where available. Do not label persistent behavior as commitment without evidence.

### AL469.27 — Re-engagement after interruption

Analyze return latency, cueing, context restoration, unfinished-task memory, changed value, and competing demands. Distinguish spontaneous return from externally prompted resumption. Map working-state continuity to AL-440 and executive control to AL-441.

### AL469.28 — Setback, failure, and motivational recovery

Classify setback severity, controllability, attribution, feedback, social context, and subsequent strategy. Distinguish persistence, adaptive strategy change, disengagement, and sunk-cost escalation. Failure does not automatically imply a need for more effort.

### AL469.29 — Goal disengagement and adaptive revision

Identify when evidence, costs, constraints, or changed values justify pausing, abandoning, or revising a goal. Separate healthy disengagement from premature avoidance. Goal revision authority remains with AL-427 and relevant authorizers.

### AL469.30 — Self-efficacy and competence calibration

Compare confidence in capability with measured performance and task-specific evidence. Identify overconfidence, underconfidence, calibration changes, and transfer limits. Do not use global self-efficacy to predict every domain.

### AL469.31 — Motivational individual and developmental moderators

Record age, expertise, culture, socioeconomic context, neurodiversity where ethically and appropriately reported, and task history. Preserve sample boundaries and avoid deterministic individual predictions from group averages.

### AL469.32 — Neural network evidence appraisal

For striatum, midbrain, prefrontal, anterior insular, cingulate, amygdala, hippocampal, and other reported systems, record task, contrast, method, temporal resolution, and alternative functions. No region is declared a motivation center.

### AL469.33 — Neurochemical claim calibration

For dopamine, noradrenaline, opioids, serotonin, and other systems, identify species, circuit, receptor, manipulation, measurement, and behavioral endpoint. Separate causal intervention from correlational proxy; no neurotransmitter is a scalar motivation signal.

### AL469.34 — Autonomy-interest-learning evidence chain

Test each link separately: autonomy manipulation → experienced autonomy → interest report/choice → engagement → measured learning. Record sample size, mediation assumptions, temporal ordering, and replication. Do not collapse the chain into one causal claim.

### AL469.35 — Intrinsic reward and flexible cognition

Assess claims that self-generated or playful goals sustain thinking/planning without obvious external payoff. Separate theoretical proposal, behavioral observation, computational model, and causal neural evidence. Do not infer that every arbitrary goal is beneficial.

### AL469.36 — Cross-study synthesis and heterogeneity

Compare constructs, operationalizations, populations, tasks, time scales, and analysis choices across studies. Preserve disagreement and moderator effects; do not average conceptually incompatible measures into one conclusion.

### AL469.37 — Architecture translation and owner handoff

Map each evidence-supported functional distinction to AL-00L, AL-438, AL-441, AL-427, AL-466, AL-467, AL-468, AL-214, AL-423, AL-073, and AL-434 as appropriate. State whether translation is analogy, hypothesis, or validated procedure; no new runtime owner.

## 7. Передача результатов владельцам

| Владелец | Передаваемые материалы | Что запрещено AL-469 |
|---|---|---|
| AL-00L | уточнённые различия мотивации, потребностей, состояний и саморегуляции | заменять широкий документ или утверждать переживание системы |
| AL-441 | доказательства о динамике мотивации, контроля и восстановления | выбирать следующую операцию или управлять исполнительным контуром |
| AL-427 | раздельные измерения ценности, commitment, конфликта и затрат | ранжировать стратегические цели |
| AL-466 | evidence о формировании/поддержании будущих целей | создавать или изменять планы |
| AL-438 | только уточнения различий между устойчивым интересом и кратким exploratory signal | обнаруживать/ранжировать opportunity candidates |
| AL-468 | уточнения временной динамики curiosity и learning progress | создавать второй информационный поиск |
| AL-467/214 | модераторы вовлечения, обратной связи, удержания и переноса | менять learner или learning trajectory |
| AL-440 | evidence о прерывании/возобновлении и контекстной непрерывности | владеть рабочей памятью |
| AL-434 | доказательства о нагрузке и ресурсных ограничениях | менять ресурсные бюджеты |
| AL-423/073 | только проверенные предложения и происхождение | создавать shadow World Model или идентичность |

Передача — документальная и read-only. Получатель самостоятельно решает, требуется ли изменение его спецификации. Отсутствие решения остаётся UNKNOWN/BLOCKED.

## 8. Шестьдесят девять инвариантов

1. AL-469 is a documentary neuroscience/evidence specification, not an executable motivational subsystem.
2. AL-073 remains the sole owner of cognitive identity and shared runtime.
3. AL-423 remains the sole canonical World Model.
4. AL-438 retains open-world anomaly and opportunity discovery.
5. AL-468 retains evidence mapping for information seeking and epistemic value.
6. AL-441 retains executive control, goal maintenance, cognitive sequencing, monitoring and recovery.
7. AL-427 retains strategic valuation, trade-offs, prioritization and choice.
8. AL-466 retains prospective planning and goal-directed anticipation.
9. AL-467 retains learning, plasticity, consolidation, skill acquisition and transfer.
10. AL-214 retains learning trajectory and learning-process ownership.
11. AL-434 retains resource budgets and homeostatic/compute constraints.
12. AL-440 retains working memory and context continuity.
13. AL-00L remains the broad functional specification for emotions, motivation, needs and state regulation.
14. AL-469 does not create a second goal manager, motivation engine, self-control controller or scheduler.
15. Intrinsic and extrinsic motivation are not mutually exclusive categories in every context.
16. Intrinsic motivation is not inherently safe, correct, productive or ethically justified.
17. Extrinsic motivation is not inherently harmful or invalid.
18. Subjective autonomy differs from objective availability of choices.
19. Choice alone does not establish autonomy or personal endorsement.
20. Competence satisfaction differs from objective competence and measured skill.
21. Relatedness is context-dependent and cannot be inferred from group membership alone.
22. Interest state differs from enduring individual interest.
23. A momentary curiosity episode does not establish a stable preference.
24. Repeated engagement does not by itself prove intrinsic motivation.
25. Persistence does not prove rationality, benefit or goal validity.
26. Failure to persist does not prove lack of interest or commitment.
27. Goal commitment differs from goal value, intention, effort and attainment.
28. Goal ownership differs from goal authorization.
29. Self-generated goals do not bypass AL-427 or external authority.
30. Goal conflict is not always resolved by increasing effort or self-control.
31. Goal revision and strategic priority remain with AL-427 and authorized owners.
32. AL-441 controls cognitive operations but does not silently redefine strategic goals.
33. AL-466 planning is not duplicated by AL-469.
34. Motivational monitoring is not identical to executive control.
35. Metamotivation is distinct from generic metacognition and object-level motivation.
36. Motivational strategy effectiveness depends on person, task, time and context.
37. Learning progress differs from information gain and reward receipt.
38. Perceived progress differs from measured learning progress.
39. Unlearnable tasks may reduce engagement despite high uncertainty.
40. Optimal challenge is not a universal fixed difficulty ratio.
41. Feedback effects depend on informational and controlling properties.
42. Reward receipt, reward prediction, reinforcement and pleasure are distinct constructs.
43. Dopamine is not a universal scalar of motivation or pleasure.
44. No neural region is a single motivation center.
45. Neural activation is not sufficient evidence for a specific subjective state.
46. fMRI association does not establish temporal or causal mediation.
47. Pharmacological and stimulation evidence must retain intervention specificity and side-effect limits.
48. Animal motivation findings are not automatically equivalent to human subjective experience.
49. Human motivation findings are not automatically transferable to artificial systems.
50. Motivational states fluctuate over time and context.
51. Short-term urge and long-term interest are separate temporal constructs.
52. Fatigue, stress, boredom and low motivation must not be conflated.
53. Human fatigue is not equivalent to compute load or device temperature.
54. Habits may persist without current goal endorsement.
55. Repeated behavior must not automatically be interpreted as commitment.
56. Re-engagement after interruption differs from uninterrupted persistence.
57. Adaptive disengagement differs from avoidance and sunk-cost persistence.
58. Self-efficacy differs from calibrated competence.
59. Group-level effects do not justify deterministic predictions about an individual.
60. Developmental and cultural moderators must remain visible.
61. Study sample size, task, measures and limitations are preserved.
62. Conflicting findings remain represented as conflicts.
63. Correlational, longitudinal, experimental, neural and computational evidence are separately labeled.
64. Evidence chains are decomposed into individually testable links.
65. AL-469 projections are read-only and cannot alter canonical memory or goals.
66. AL-469 cannot directly allocate attention or override AL-439.
67. AL-469 cannot issue external actions or bypass AL-417.
68. AL-469 cannot execute workflows or bypass AL-420/028.
69. AL-469 cannot write durable knowledge or update policy automatically.
70. All research-review scenarios begin NOT_STARTED.
71. Documentary structural checks do not establish empirical or biological validity.

## 9. Десять read-only проекций

### IM469-P01 — Motivational construct profile

Distinct records for motive, desire, goal, interest, reward, effort, persistence, habit, and self-control with operational definitions and evidence level.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.
### IM469-P02 — Regulation-source profile

Intrinsic, extrinsic, internalized, autonomous, controlled, and mixed regulation with context and participant-reported endorsement.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.
### IM469-P03 — Autonomy/competence/relatedness evidence

Measures, manipulations, subjective reports, objective task conditions, sample boundaries and alternative explanations.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.
### IM469-P04 — Interest development timeline

Momentary interest, situational interest, maintained interest, enduring domain interest, re-engagement and temporal evidence.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.
### IM469-P05 — Goal commitment and conflict map

Goal origin, owner, authorization, value, commitment, time horizon, competing goals, constraints and handoff owner.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.
### IM469-P06 — Effort, reward and progress profile

Effort dimensions, delay, reward prediction/receipt, measured learning progress, perceived progress and opportunity cost.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.
### IM469-P07 — Metamotivation and self-regulation evidence

Motivational monitoring, diagnosis, strategy selection, strategy implementation, outcome and confidence calibration.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.
### IM469-P08 — Disengagement and recovery profile

Boredom, fatigue, setback, interruption, recovery, adaptive disengagement, goal revision and unresolved causes.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.
### IM469-P09 — Neural and neurochemical evidence map

Region/circuit, neurotransmitter, species, task, method, temporal resolution, causal strength and alternative functions.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.
### IM469-P10 — Architecture translation and ownership

Evidence-to-owner mapping, analogy level, falsifiable predictions, prohibited duplication and read-only handoff.

**Доступ:** read-only evidence view. Проекция не меняет цели, память, World Model, политику, learning trajectory, ресурсный бюджет или внешнюю среду.

## 10. Ограничения и критерии L1

- 37 алгоритмов AL469.01–AL469.37; 69 инвариантов; 10 read-only проекций.
- EXP-382 содержит 96 уникальных сценариев T382-001–T382-096, восемь групп по двенадцать; все NOT_STARTED.
- Research 57 содержит 11 библиографических источников и 3 тематические синтезирующие записи.
- Все научные утверждения должны сохранять provenance, популяцию, задачу, метод, временной масштаб, причинный статус, ограничения и уровень уверенности.
- Не создавать отдельный motivation engine, self-control controller, goal manager, planner, chooser, learner, memory или World Model.
- Не заявляются runtime, SQL, поведенческие/клинические эксперименты, нейрозаписи, стимуляции, lesion-процедуры, независимые репликации, benchmarks, CI или GitHub Actions.
- Структурная проверка документа не подтверждает биологическую причинность, универсальность или эквивалентность программной реализации.
