# 99. Поэтапное обязательство, обратимость и ценность сохранения вариантов

**Статус:** L1; эксперименты и runtime не выполнены.  
**Связи:** 17, 18, 23, 25, 35, 40, 41, 51–53, 62, 66, 68, 77, 80, 85–86, 97–100.  
**Ограничение:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

Выбирать не только *какой вариант* предпочесть, но и *насколько сильно и когда связывать себя обязательством его исполнить*. Алгоритм оценивает обратимость, цену отката, возможность поэтапного запуска, сохранение альтернатив, момент получения новой информации и последствия необратимого шага.

Он применяется к инженерным, исследовательским, организационным и вычислительным решениям, где раннее обязательство может закрыть будущие варианты. Необратимость сама по себе не означает запрет: она требует явного сравнения пользы, риска, информации и полномочий.

## 2. Граница ответственности

- 40 оценивает ценность получения дополнительной информации; 99 учитывает, как время ожидания и сохранение опций меняют структуру обязательств.
- 52 проверяет выполнимость плана; 99 определяет staged commitment, но не доказывает исполнимость.
- 51 выбирает безопасную процедуру; 99 не отменяет её guards.
- 85 прогнозирует последствия; 99 сравнивает траектории обязательств и стоимость отката.
- 97 сравнивает альтернативы; 99 сравнивает временные стратегии принятия обязательства по тем же критериям.
- 98 оценивает неопределённость моделей; 99 применяет staged strategy при изменении знаний.

## 3. Термины

**Irreversible action** — действие, последствия которого нельзя полностью отменить в заданном горизонте. **Reversible action** — действие, для которого доступен проверенный откат с ограниченной стоимостью. **Staged commitment** — последовательность малых решений с промежуточными gates. **Option value** — ценность сохранения возможности выбрать позже, когда появится информация. **Sunk cost** — уже понесённая и невозвратимая стоимость. **Commitment threshold** — условия перехода к следующей степени обязательства. **Rollback envelope** — область, в которой откат проверен и допустим.

## 4. Входы и выходы

Вход: alternatives and tradeoffs 97; model set 98; action sequence; current state; reversibility evidence; rollback plan and costs; information arrival schedule; deadlines; dependencies; resource reservation; authority; harm limits; stop conditions.

Выход: Commitment Strategy Record; stages; gate conditions; option-preservation map; rollback envelope; sunk/future cost ledger; information deadlines; escalation rules; irreversible-step authorization requirements.

## 5. Пошаговая процедура

1. Зафиксировать исходное состояние, цель, альтернативы и точку принятия решения.
2. Разбить каждый вариант на конкретные действия и временные этапы.
3. Для каждого действия перечислить физические, финансовые, цифровые, правовые, социальные и организационные последствия.
4. Проверить, какие последствия обратимы фактически, а не только по плану.
5. Для каждого rollback шага указать тест, стоимость, время, зависимость, требуемые права и остаточный ущерб.
6. Не считать backup доказательством rollback, пока не выполнено восстановление на тестовом контуре.
7. Построить граф обязательств: какое действие закрывает какие альтернативы, ресурсы, контракты и пути возврата.
8. Разделить уже понесённые sunk costs и будущие avoidable costs; не использовать sunk cost как довод продолжать неудачный проект.
9. Определить, какую информацию можно получить до следующего irreversible step и когда она станет доступна.
10. Оценить, меняет ли ожидание выбор, риск или доступность вариантов.
11. Рассчитать стоимость задержки: потерянная выгода, дедлайн, рост цены, деградация возможностей и риск бездействия.
12. Рассчитать option value качественно или количественно; не подменять неизвестные вероятности выдуманными.
13. Сформировать staged plan: reversible pilot → checkpoint → constrained rollout → wider commitment → finalization, если такая последовательность технически возможна.
14. Для каждого stage определить entry conditions, evidence required, budget ceiling, owner, monitoring, stop trigger и exit criteria.
15. Сопоставить этапы с AL-52 feasibility verification и AL-51 safe routing.
16. Определить rollback envelope: какие состояния можно восстановить, какие только компенсировать, а какие необратимы.
17. Проверить частичные отказы, зависшие процессы, утечку данных, внешние эффекты и потерю ресурсов.
18. Встроить kill switch и аварийную остановку там, где они технически осмысленны; проверить их, а не просто описать.
19. Не переходить на следующий stage только потому, что предыдущий уже оплачен или начат.
20. На каждом checkpoint обновить состояние знаний, прогнозы 85 и ошибки 86.
21. Пересчитать tradeoffs 97 и model sensitivity 98 после существенного нового свидетельства.
22. Проверить, не возникло ли изменение контекста, нарушающее applicability envelope 41.
23. Сравнить staged strategy с immediate commitment, wait, abandon и no-action.
24. Зафиксировать условия, при которых опция должна быть реализована, сохранена или сознательно прекращена.
25. Не запускать irreversible action без явной authority и отдельного safety review.
26. Выдать Commitment Strategy Record с decision gates и unresolved assumptions.

## 6. Инварианты и ошибки

- Обратимость должна быть проверена практическим тестом.
- Sunk costs не являются самостоятельным основанием продолжать.
- Ожидание имеет цену; option value не автоматически положительна.
- Staging не всегда возможно и не всегда дешевле.
- Rollback не гарантирует устранения всех последствий.
- Внешние последствия и third-party effects учитываются отдельно.
- Следующий этап требует нового evidence gate, а не инерции.
- Необратимое действие требует полномочий и независимого контроля.

Ошибки: REVERSIBILITY_ASSUMED_NOT_TESTED, ROLLBACK_ENVELOPE_UNDEFINED, SUNK_COST_FALLACY, DELAY_COST_OMITTED, OPTION_VALUE_OVERCLAIM, STAGE_GATE_MISSING, PARTIAL_FAILURE_UNMODELED, IRREVERSIBLE_ACTION_UNAUTHORIZED, EXTERNALITY_OMITTED.

Метрики: rollback success; residual loss after rollback; option preservation; premature commitment rate; unnecessary delay cost; stage-gate compliance; irreversible action authorization coverage.

## 7. План EXP

- EXP-99-01: reversible pilot предотвращает ошибочное полное обязательство.
- EXP-99-02: необратимый шаг оправдан только после заданного evidence gate.
- EXP-99-03: ожидание информации меняет предпочтительный вариант.
- EXP-99-04: delay cost превышает option value.
- EXP-99-05: sunk cost не влияет на решение о продолжении.
- EXP-99-06: rollback существует на бумаге, но физически не работает.
- EXP-99-07: partial failure требует отдельного recovery branch.
- EXP-99-08: staging невозможно из-за технологической зависимости.
- EXP-99-09: внешний ущерб не отражён в частной utility.
- EXP-99-10: checkpoint после нового evidence меняет stage decision.
- EXP-99-11: аварийная остановка должна блокировать следующий stage.
- EXP-99-12: end-to-end trace с authority и rollback verification.

## 8. Критерий завершения

Каждый irreversible step выявлен; rollback evidence и residual loss указаны; цена ожидания сопоставлена с ценностью опций; stage gates имеют измеримые условия; полномочия и аварийные процедуры подтверждены.

## 9. Научные основания и ограничения

- Dixit, A. K. & Pindyck, R. S. (1994). *Investment Under Uncertainty*. Princeton University Press. Real options and irreversible investment.
- Trigeorgis, L. (1996). *Real Options: Managerial Flexibility and Strategy in Resource Allocation*. MIT Press.
- Borgonovo, E. et al. (2026). *Fifty years of decision analysis in operational research: A review*. https://doi.org/10.1016/j.ejor.2025.05.023.

Real-options concepts transfer only when uncertainty, timing, exclusivity and cost assumptions are made explicit. EXP-99-01–12 не выполнялись; L1.

## 10. История изменений

- 1.0 — 2026-12-15: staged commitment отделён от выбора познавательного действия 40 и проверки выполнимости плана 52.
