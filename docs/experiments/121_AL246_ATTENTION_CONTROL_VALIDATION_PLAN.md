# EXP-121 — Ручная проверка AL-AR04-246: внимание и управление когнитивными ресурсами

**Статус:** план испытаний; все сценарии NOT_STARTED.  
**Спецификация:** [AL-AR04-246](../architecture/00AR-04_AL-AR04-246_ATTENTION_CONTROL_AND_COGNITIVE_RESOURCE_ALLOCATION.md).  
**Исследовательское основание:** [Research 17](../sources/17_ATTENTION_PRIORITY_SELECTION_AND_COGNITIVE_CONTROL.md).  
**Дата:** 2026-12-22.

## 1. Цель

Проверить удержание цели, обнаружение значимых событий, многофакторный выбор приоритета, защиту от чрезмерных прерываний, starvation, сохранение контекста, согласование с реальным scheduler и локальную обработку с сохранением provenance.

## 2. Правила исполнения

- Все сценарии NOT_STARTED до реального исполнения.
- До запуска фиксируются входы, версия policy, runtime и ресурсы.
- Сравниваются FIFO, round-robin, fixed-priority и earliest-deadline-first.
- Измеряются latency, missed deadlines, starvation, interruption overhead, context restoration loss, CPU/RAM/I/O, goal completion и полнота локальной фильтрации.
- Все результаты и неудачи сохраняются.
- Не заявлять, что внимание реализовано, пока код и испытания не проверены.
- GitHub Actions/CI не запускать без отдельного разрешения владельца.

## 3. Реестр сценариев

| ID | Проверка | Ожидаемый результат | Статус |
|---|---|---|---|
| EXP121-001 | Одна активная задача | Фокус удерживается | NOT_STARTED |
| EXP121-002 | Нерелевантное новое событие | Нет необоснованного прерывания | NOT_STARTED |
| EXP121-003 | Значимое событие по цели | Reorientation proposal | NOT_STARTED |
| EXP121-004 | Аварийное событие | Утверждённая emergency policy | NOT_STARTED |
| EXP121-005 | Высокая новизна, низкий риск | Нет автоматического preemption | NOT_STARTED |
| EXP121-006 | Высокая срочность, низкая уверенность | Неопределённость сохранена | NOT_STARTED |
| EXP121-007 | Несопоставимые критерии | Альтернативы сохранены | NOT_STARTED |
| EXP121-008 | Блокировка критического пути | Dependency учитывается | NOT_STARTED |
| EXP121-009 | Долгое ожидание | Starvation mitigation | NOT_STARTED |
| EXP121-010 | Mandatory task | Защищена политикой | NOT_STARTED |
| EXP121-011 | Дубли событий | Нет лавины переключений | NOT_STARTED |
| EXP121-012 | Два события подряд | Оба контекста сохранены | NOT_STARTED |
| EXP121-013 | Безопасная точка прерывания | Checkpoint валиден | NOT_STARTED |
| EXP121-014 | Необратимый side effect | Нет небезопасного переключения | NOT_STARTED |
| EXP121-015 | Восстановление после перезапуска | Digest и версии проверены | NOT_STARTED |
| EXP121-016 | Уже выполненный side effect | Повтор блокируется | NOT_STARTED |
| EXP121-017 | Изменённые входы | Revalidation требуется | NOT_STARTED |
| EXP121-018 | Отказ scheduler | Задача не запускается | NOT_STARTED |
| EXP121-019 | Частичное выделение | План адаптирован | NOT_STARTED |
| EXP121-020 | RAM pressure | Фоновая задача уступает | NOT_STARTED |
| EXP121-021 | CPU pressure | Лимит соблюдён | NOT_STARTED |
| EXP121-022 | I/O saturation | Нагрузка ограничена | NOT_STARTED |
| EXP121-023 | Внешняя квота исчерпана | Действие не имитируется | NOT_STARTED |
| EXP121-024 | Длительная продуктивная задача | Не остановлена только по времени | NOT_STARTED |
| EXP121-025 | Циклические шаги | Stagnation detection | NOT_STARTED |
| EXP121-026 | Подмена цели метрикой | Goal drift обнаружен | NOT_STARTED |
| EXP121-027 | Редкая аномалия потеряна фильтром | Coverage test выявляет потерю | NOT_STARTED |
| EXP121-028 | Раскрытие локального агрегата | Исходный фрагмент доступен | NOT_STARTED |
| EXP121-029 | Повтор replay | Нет нового evidence | NOT_STARTED |
| EXP121-030 | Исторический bias | Baseline выявляет смещение | NOT_STARTED |
| EXP121-031 | У невыбранной задачи нет результата | Не объявлена неуспешной | NOT_STARTED |
| EXP121-032 | Новизна против низкой ценности | Приоритет объясним | NOT_STARTED |
| EXP121-033 | Нет provenance | Автопереключение заблокировано | NOT_STARTED |
| EXP121-034 | Дубликат с изменённым payload | Слияние требует проверки | NOT_STARTED |
| EXP121-035 | Изменение policy | Версия и diff сохранены | NOT_STARTED |
| EXP121-036 | Одновременное изменение входов и policy | Нет ложной воспроизводимости | NOT_STARTED |
| EXP121-037 | Research budget исчерпан | Ожидание следующего бюджета | NOT_STARTED |
| EXP121-038 | Защита mandatory budget | Обязательная работа защищена | NOT_STARTED |
| EXP121-039 | Консолидация конкурирует с foreground | Бюджет соблюдён | NOT_STARTED |
| EXP121-040 | Конфликт целей | Goal Hierarchy разрешает | NOT_STARTED |
| EXP121-041 | Высокая неопределённость | Запрос дополнительных данных | NOT_STARTED |
| EXP121-042 | Внешняя блокировка | Отличена от внутреннего цикла | NOT_STARTED |
| EXP121-043 | Частые переключения | Oscillation detector | NOT_STARTED |
| EXP121-044 | Cooldown и критическое событие | Критическое событие не скрыто | NOT_STARTED |
| EXP121-045 | Повреждённый checkpoint | Восстановление запрещено | NOT_STARTED |
| EXP121-046 | Объяснение решения | Соответствует ledger и allocation | NOT_STARTED |
| EXP121-047 | FIFO baseline лучше | Нет заявления об улучшении | NOT_STARTED |
| EXP121-048 | Fixed priority и starvation | Сравнение aging policy | NOT_STARTED |
| EXP121-049 | Round-robin overhead | Стоимость измерена | NOT_STARTED |
| EXP121-050 | EDF и исследовательские задачи | Trade-off зафиксирован | NOT_STARTED |
| EXP121-051 | Лучше latency, хуже редкие сигналы | Policy не проходит | NOT_STARTED |
| EXP121-052 | Лучше CPU, хуже checkpoint loss | Policy не проходит | NOT_STARTED |
| EXP121-053 | Экономия CPU, потеря деталей | Policy не проходит | NOT_STARTED |
| EXP121-054 | Train лучше, holdout хуже | Policy не допускается | NOT_STARTED |
| EXP121-055 | Повтор с одинаковыми входами | Решение воспроизводимо | NOT_STARTED |
| EXP121-056 | Слабое hardware | Профиль CPU/RAM сохранён | NOT_STARTED |
| EXP121-057 | Interactive latency | Защита foreground соблюдена | NOT_STARTED |
| EXP121-058 | Завершение сессии | Открытые задачи сохранены | NOT_STARTED |
| EXP121-059 | Смена цели владельцем | Управляющее событие записано | NOT_STARTED |
| EXP121-060 | Полный цикл внимания | Воспроизводимая трасса | NOT_STARTED |

## 4. Формат execution record

- scenario_id;
- specification_version;
- attention_policy_version;
- runtime_version;
- scheduler_version;
- input_fixture_ref и digest;
- expected_result;
- actual_result;
- environment/hardware;
- executor;
- start/end timestamps;
- focus and switching trace;
- checkpoint refs;
- resource request/grant/actual usage;
- interruption and starvation metrics;
- provenance refs;
- deviations;
- pass/fail/blocked;
- reviewer;
- follow_up_issue.

## 5. Итоговый отчёт

Отдельно показать:
- пройденные, проваленные, заблокированные и невыполненные сценарии;
- пропущенные критические события;
- необоснованные переключения и oscillation;
- starvation и missed deadlines;
- потерю контекста и повторные side effects;
- расхождения allocation request/grant/actual;
- CPU/RAM/I/O и задержки;
- потери локальной фильтрации;
- сравнение с baseline;
- необходимость изменения AL-246.

До реального выполнения статус остаётся NOT_STARTED/PARTIAL.
