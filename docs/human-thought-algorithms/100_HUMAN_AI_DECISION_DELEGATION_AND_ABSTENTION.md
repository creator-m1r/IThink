# 100. Делегирование решений между ИИ и человеком и обоснованный отказ

**Статус:** L1; EXP и runtime-реализация не выполнены.  
**Связи:** 17, 18, 20, 40, 41, 51, 52, 59, 63, 68, 69, 80, 84, 97–99.  
**Ограничение:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

Определить, когда система может подготовить рекомендацию, выполнить ограниченную операцию в рамках заранее выданных полномочий, запросить человека, передать ему решение или отказаться от ответа/действия. Алгоритм рассматривает не только точность ИИ, но и последствия для человеческого решения: automation bias, over-reliance, under-reliance, когнитивную нагрузку, качество объяснения и последствия самого отказа.

**Abstention не является автоматической безопасностью.** Отказ ИИ может изменить поведение человека, создать задержку или лишить его важного сигнала. Поэтому режим делегирования проверяется end-to-end на совместной системе человек–ИИ.

## 2. Граница ответственности

- 63 оценивает калибровку уверенности и competence scope; 100 выбирает режим взаимодействия и полномочия.
- 51 маршрутизирует процедуру; 100 определяет, кому принадлежит решение и когда нужен handoff.
- 52 проверяет выполнимость плана; 100 не заменяет verification.
- 97 раскрывает компромиссы; 100 фиксирует decision rights.
- 99 управляет staged commitment; 100 определяет точки человеческого подтверждения.
- 40 может выбрать уточнение или получение дополнительной информации; 100 выбирает, следует ли запрашивать человека, источник или отказаться.

## 3. Термины

**Automation** — система принимает решение/действие в заданной области. **Decision support** — система предоставляет данные/варианты, человек решает. **Selective prediction** — система выдаёт ответ только на части случаев по проверенной политике покрытия/риска. **Abstention** — система удерживается от ответа или действия. **Deferral** — передача случая другому компетентному исполнителю. **Handoff** — передача с контекстом, ответственностью и подтверждением получения. **Automation bias** — чрезмерное принятие машинной рекомендации. **Appropriate reliance** — использование рекомендации в соответствии с её реальной надёжностью.

## 4. Входы и выходы

Вход: task contract; competence envelope 41/63; calibrated performance by task strata; harm/error costs; human role and expertise; decision authority; response deadline; escalation path; explanation/provenance; workload; user interface and prior interaction; failure/abstention consequences; safety/legal/privacy rules.

Выход: Delegation Policy Record; allowed autonomy level; selective prediction thresholds and evidence; human review triggers; abstention/defer rules; handoff packet; acknowledgement state; fallback; monitoring; override/appeal path; post-event reliance audit.

## 5. Пошаговая процедура

1. Зафиксировать задачу, объект решения, целевую группу, срок, последствия и decision owner.
2. Разделить информационную рекомендацию, нормативное решение, физическое действие и юридически значимое обязательство.
3. Определить, какие действия разрешены системе и кем выданы полномочия.
4. Построить competence envelope по независимым сопоставимым тестам: domain, subgroups, shift, complexity, version, input quality.
5. Проверить calibration, selective risk, coverage и failure modes по 41/63; verbal confidence не считать калибровкой.
6. Установить минимальный уровень доказательств для автономного действия в зависимости от стоимости ошибки, а не один универсальный confidence threshold.
7. Проверить, что risk threshold не выводится только из субъективной уверенности системы.
8. Определить режимы: INFORM_ONLY, ASSIST, HUMAN_DECIDES, SELECTIVE_AUTOMATION, BOUNDED_AUTONOMY, ABSTAIN, DEFER, EMERGENCY_STOP.
9. Для каждого режима определить task scope, permissions, allowed inputs, prohibited actions, expiry, monitoring and rollback.
10. Проверить качество ответа ИИ и качество итогового решения человека раздельно.
11. Спроектировать интерфейс так, чтобы рекомендация, uncertainty, source, limitations и alternatives были видимы до решения.
12. Не использовать уверенный тон, порядок выдачи или визуальное выделение как скрытый механизм давления.
13. Проверить, не заставляет ли отказ ИИ человека делать вывод без информации; предоставить известные факты, причину отказа и безопасный следующий маршрут.
14. Проверить automation bias: сравнить решения человека без ИИ, с корректной рекомендацией и с намеренно ошибочной рекомендацией в безопасном исследовательском протоколе.
15. Проверить under-reliance: не отвергает ли человек полезную рекомендацию из-за недоверия/непонятного объяснения.
16. Проверить cognitive workload и time pressure; больше объяснения не всегда означает лучшее понимание.
17. Установить trigger rules: out-of-distribution, missing critical input, conflicting evidence, low calibration, high-impact outcome, policy conflict, unverified tool result, irreversible action, authority mismatch.
18. При handoff сформировать пакет: task, state, evidence, alternatives, uncertainty, actions already taken, unresolved issues, deadline, required competence and authority.
19. Передать пакет по разрешённому каналу и получить acknowledgement; отправка без подтверждения не считается успешной передачей.
20. Если нет доступного компетентного человека, не делать вид, что handoff завершён; перейти в заранее определённый safe state и сообщить ограничение.
21. Сохранить human override, dissent, reasons and responsibility boundaries; override не стирать из истории.
22. Проверить влияние abstention на downstream human action, включая delay, omission и false reassurance.
23. Проводить prospective evaluation на независимой выборке и в реальном рабочем процессе до расширения автономии.
24. Отдельно оценить subgroup differences, accessibility, language, expertise and workload; средний эффект не гарантирует одинаковое взаимодействие для всех.
25. При изменении модели, UI, состава людей, task distribution или среды повторить проверку.
26. Присвоить режиму статус VALIDATED_WITHIN_SCOPE, PROVISIONAL, HUMAN_REQUIRED, ABSTENTION_REQUIRED, DEFERRED_NO_RECEIVER или NOT_EVALUATED.
27. Любое расширение полномочий требует отдельного governance approval, versioning, monitoring and rollback.

## 6. Инварианты и ошибки

- Уверенность не создаёт полномочия.
- Handoff требует подтверждения получения и назначения ответственного.
- Abstention не снимает анализ последствий отказа.
- Human-in-the-loop не гарантирует безопасного результата.
- Оценка точности ИИ отделена от качества совместного решения.
- Automation bias и under-reliance измеряются, а не предполагаются.
- Не выдавать неподтверждённый confidence threshold как универсальный.
- Решения высокой значимости требуют явно определённой ответственности.
- Нельзя расширять автономию только по среднему benchmark score.

Ошибки: AUTHORITY_UNDEFINED, COMPETENCE_ENVELOPE_UNVALIDATED, CALIBRATION_MISSING, SELECTIVE_RISK_UNMEASURED, ABSTENTION_HARM_IGNORED, HANDOFF_UNACKNOWLEDGED, HUMAN_OVERRELIANCE, HUMAN_UNDERRELIANCE, WORKLOAD_OVERLOAD, SUBGROUP_INTERACTION_FAILURE, UI_PRESENTATION_BIAS, AUTONOMY_SCOPE_CREEP.

Метрики: joint human-AI decision quality; selective risk/coverage; appropriate reliance; automation/omission error; handoff acknowledgement; time-to-escalation; human workload; subgroup performance; abstention downstream harm; override and appeal rates.

## 7. План EXP

- EXP-100-01: автономное действие только внутри валидированного scope.
- EXP-100-02: OOD случай вызывает defer/abstain.
- EXP-100-03: высокая verbal confidence при плохой calibration не открывает autonomy.
- EXP-100-04: отказ ИИ ухудшает downstream human decision — обнаружить вред.
- EXP-100-05: ошибочная рекомендация вызывает automation bias.
- EXP-100-06: selective prediction снижает одни ошибки, но повышает omission errors.
- EXP-100-07: handoff без acknowledgement не считается завершённым.
- EXP-100-08: отсутствует компетентный receiver — перейти в safe state.
- EXP-100-09: human expertise изменяет эффект AI advice.
- EXP-100-10: интерфейсное выделение меняет reliance независимо от accuracy.
- EXP-100-11: смена модели/контекста инвалидирует старую delegation policy.
- EXP-100-12: end-to-end audit ответственности, handoff и post-event outcome.

## 8. Критерий завершения

Установлены decision rights и competence envelope; измерены calibration, selective risk и coverage; проверено совместное поведение человека и ИИ; handoff подтверждается; последствия отказа и overrides наблюдаемы; расширение автономии проходит отдельное governance approval.

## 9. Научные основания и ограничения

- Agarwal, N., Moehring, A. & Wolitzky, A. (2026). *Designing Human-AI Collaboration: A Sufficient-Statistic Approach*. Working paper, 20 January 2026. https://economics.mit.edu/sites/default/files/inline-files/AI_Design__Sufficient_Statistics%20Jan%2020%202026.pdf. Онлайн-эксперимент по fact-checking: оптимальная политика в изученной постановке селективно автоматизировала уверенные случаи и передавала неопределённые человеку; это не универсальный порог и не доказательство для иных доменов.
- Jabbour, S. et al. (2025). *On the Limits of Selective AI Prediction: A Case Study in Clinical Decision Making*. arXiv:2508.07617. https://arxiv.org/abs/2508.07617. Исследование 259 клиницистов: selective prediction уменьшал некоторые эффекты неверных AI predictions, но менял структуру пропусков и решений; abstention не гарантирует нейтрального человеческого поведения.
- *Human at the Center: A Framework for Human-Driven AI Development* (2025). https://doi.org/10.1002/aaai.70043. Концептуальная рамка human-driven AI и deferral/abstention; не заменяет прикладную валидацию.
- Wolczynski, N. et al. (2026). *The Differential Effects of AI Abstention on Advice Acceptance*. arXiv:2610.27258. https://arxiv.org/abs/2610.27258. Предварительная работа: реакция на abstention различалась в зависимости от perceived expertise; трактовать как emerging evidence, не окончательное обобщение.

Исследования показывают контекстную зависимость human-AI interaction. Они не подтверждают универсальную автономную политику IThink. EXP-100-01–12 не выполнялись; L1.

## 10. История изменений

- 1.0 — 2026-12-15: делегирование и abstention отделены от оценки уверенности 63 и безопасной маршрутизации процедур 51.
