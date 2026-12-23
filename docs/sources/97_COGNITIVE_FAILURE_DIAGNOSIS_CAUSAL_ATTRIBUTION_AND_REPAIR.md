# Research 97 — Диагностика когнитивных отказов, причинная атрибуция и проверка исправлений

**Назначение:** научные основания AL-509. Источники описывают разные домены; перенос на архитектуру IThink является проектной гипотезой и требует отдельной проверки.

## 1. Библиография

1. **Kıcıman & Subramanian — A Root-cause Localization Model for Large-scale Systems.** https://cs.nyu.edu/~lakshmi/Lakshmi/Pubs/A%20Root-cause%20Localization%20Model%20for%20Large-scale%20Systems.pdf
   - Релевантность: Общая модель локализации причин по внешним наблюдениям; различает локализацию и объяснение причины.

2. **Zhang et al. (2019) — The Inflection Point Hypothesis: A Principled Debugging Approach for Locating the Root Cause of a Failure.** https://www.eecg.toronto.edu/~stumm/Papers/Zhang-sosp-19.pdf
   - Релевантность: Поиск первого расхождения и реконструкция исполнения; применимость зависит от доступных сравнительных трасс.

3. **Kohavi & Longbotham (2017) — Online Controlled Experiments and A/B Testing.** https://doi.org/10.1007/978-1-4939-6560-5_12
   - Релевантность: Экспериментальный контроль и ограничения причинной интерпретации сравнений.

4. **Pearl (2009) — Causality: Models, Reasoning, and Inference.** https://doi.org/10.1017/CBO9780511803161
   - Релевантность: Структурные причинные модели, вмешательства и контрфактуалы.

5. **Bareinboim & Pearl (2016) — Causal inference and the data-fusion problem.** https://doi.org/10.1214/16-STS549
   - Релевантность: Ограничения объединения данных из различных сред и источников.

6. **Zhang et al. (2025) — Root Cause Analysis of Failures from Partial Causal Structures.** https://engineering.purdue.edu/dcsl/publications/papers/2025/root-cause-analysis_uai25.pdf
   - Релевантность: Причинная диагностика при неполной структуре; множественные причины и тестовая сложность.

7. **Riddell et al. (2026) — Stalled, Biased, and Confused: Uncovering Reasoning Failures in LLMs for Cloud-Based Root Cause Analysis.** https://doi.org/10.1145/3793655.3793732
   - Релевантность: Траекторная оценка диагностического рассуждения, ошибки evidence selection, temporal ordering и belief revision.

8. **Scavotto (2026) — One Reflex, Two Answers: Model Judges Weakly Discriminate Localized from Distributed Causes in Agent Failure Attribution.** https://doi.org/10.3390/make8090275
   - Релевантность: Ограничения LLM-as-judge при различении локальных и распределённых причин.

9. **Diehl & Ramirez-Amaro (2023) — A causal-based approach to explain, predict and prevent failures in robotic tasks.** https://doi.org/10.1016/j.robot.2023.104376
   - Релевантность: Причинные модели для прогнозирования и предотвращения ошибок в роботизированных задачах; требует domain-specific validation.

10. **Elmishali, Stern & Kalech (2018) — An Artificial Intelligence paradigm for troubleshooting software bugs.** https://doi.org/10.1016/j.engappai.2017.12.011
   - Релевантность: Связка learning, diagnosis и planning дополнительных тестов.

11. **Pei et al. (2022) — Actionable and Interpretable Fault Localization for Recurring Failures in Online Service Systems.** https://doi.org/10.1145/3540250.3549092
   - Релевантность: Интерпретируемая локализация повторяющихся отказов и зависимости компонентов.

12. **Tange et al. (2025) — A Survey on Failure Analysis and Fault Injection in AI Systems.** https://floritange.github.io/files/tosem25/tosem25_AIFailure.pdf
   - Релевантность: Многоуровневая классификация отказов AI systems и fault injection.

13. **Lu et al. (2026) — Beyond Fault Localization: A Trajectory-Level Study of LLM Agents for Microservice Root Cause Analysis.** https://arxiv.org/abs/2608.21310
   - Релевантность: Оценка не только финальной локализации, но и диагностической траектории и доказательной опоры.

## 2. Синтезы

### S97-01 — Локализация не равна причинному объяснению
Найти компонент или временную точку, где проявился симптом, недостаточно для доказательства механизма. Необходимо восстановить цепочку событий, проверить альтернативы и показать, какие наблюдения различают причины. First-divergence heuristics полезны только при корректной реконструкции и сопоставимых контрольных исполнениях.

### S97-02 — Диагностика должна оцениваться по траектории
Правильный конечный ответ может быть получен случайно или при ошибочной аргументации. Поэтому следует оценивать полноту обзора evidence, временную последовательность, выбор проверок, обновление гипотез после противоречий и трассировку propagation path.

### S97-03 — Множественные причины и неполные графы
Реальные системы могут иметь несколько взаимодействующих причин, а причинная структура может быть неполной. Система должна сохранять competing explanations и явно показывать causal identifiability limits, вместо обязательного single-root-cause результата.

### S97-04 — Исправление требует независимой проверки
После correction необходимо проверить исходный criterion, регрессии, side effects и recurrence. Самооценка исправляющего агента не заменяет независимую проверку. Успешный тест в одной конфигурации не доказывает универсальную устойчивость.

## 3. Методологические ограничения

1. Root-cause localization по внешним сигналам может определить возможные места проблемы, но не всегда механизм «почему».
2. Replay и trace reconstruction зависят от полноты логирования, временной синхронизации и воспроизводимости.
3. Причинные графы могут быть неполными; отсутствие ребра не доказывает отсутствие причинной связи.
4. Контрфактуальные выводы требуют явно обозначенных предпосылок и не равны реальным интервенциям.
5. LLM-as-a-judge имеет ограничения в различении локальных и распределённых причин; независимость и human validation должны быть заданы отдельно.
6. Метрики endpoint correctness не отражают полноту диагностической траектории.
7. Результаты робототехники, cloud operations и software debugging не переносятся автоматически на cognition или general intelligence.
8. Fault injection проверяет заданные fault models, но не гарантирует покрытие неизвестных классов отказов.

## 4. Архитектурное применение

- AL-035: наблюдение и генерация диагностических исследований.
- AL-081: outcome attribution и controlled adaptation.
- AL-095/507: prediction discrepancy и evidence attribution.
- AL-131: knowledge claim audit and governed belief revision.
- AL-145: canonical causal fault localization and repair verification.
- AL-508: competence/applicability boundary.
- AL-509: межмодульная координация диагностических пакетов, owner routing и closure evidence.
