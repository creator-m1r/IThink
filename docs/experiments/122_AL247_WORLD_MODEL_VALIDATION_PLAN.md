# EXP-122 — Проверка AL-AR04-247: внутренняя модель мира и предсказание

**Статус:** план испытаний; все сценарии NOT_STARTED.  
**Спецификация:** [AL-AR04-247](../architecture/00AR-04_AL-AR04-247_INTERNAL_WORLD_MODEL_PREDICTION_AND_COUNTERFACTUAL_SIMULATION.md).  
**Исследовательское основание:** [Research 18](../sources/18_INTERNAL_MODELS_PREDICTION_ERROR_AND_COUNTERFACTUAL_REASONING.md).  
**Дата:** 2026-12-22.

## 1. Цель

Проверить ограниченность области модели, сохранение происхождения, разделение фактов и симуляций, прогнозирование траекторий, контрфактические вмешательства, оценку неопределённости, регистрацию прогноза до наблюдения, типизацию ошибок и контролируемое обновление модели.

## 2. Правила исполнения

- Все сценарии NOT_STARTED до фактического исполнения.
- Фиксировать model version, scope, inputs, initial state, seed, runtime и ресурсы.
- Сравнивать с persistence/no-change, frequency, simple transition и rule-based causal baselines.
- Разделять train, calibration и temporal holdout.
- Измерять accuracy, calibration, interval coverage, Brier/log score где применимо, planning regret, causal intervention error, compute cost и robustness under shift.
- Сохранять отрицательные результаты и все версии моделей.
- Симуляция не заменяет физическое испытание или safety review.
- GitHub Actions/CI не запускать без отдельного разрешения владельца.

## 3. Реестр сценариев

| ID | Проверка | Ожидаемый результат | Статус |
| EXP122-001 | Детерминированная модель | Одинаковые входы дают одинаковый прогноз | NOT_STARTED |
| EXP122-002 | Изменение параметра | Изменение выхода объяснимо | NOT_STARTED |
| EXP122-003 | Отсутствующий параметр | Не заменён нулём | NOT_STARTED |
| EXP122-004 | Несовместимые единицы | Вычисление блокируется | NOT_STARTED |
| EXP122-005 | Несовместимые временные метки | Сравнение блокируется | NOT_STARTED |
| EXP122-006 | Нет scope | Прогноз не принимается | NOT_STARTED |
| EXP122-007 | Модель вне домена | MODEL_OUT_OF_SCOPE | NOT_STARTED |
| EXP122-008 | Baseline no-op | Baseline сохранён | NOT_STARTED |
| EXP122-009 | Один шаг вперёд | Состояние трассируется | NOT_STARTED |
| EXP122-010 | Многошаговая последовательность | Вся трасса сохранена | NOT_STARTED |
| EXP122-011 | Нарушение инварианта | Rollout остановлен | NOT_STARTED |
| EXP122-012 | Стохастический rollout | Seed и метод записаны | NOT_STARTED |
| EXP122-013 | Повторный запуск | Воспроизводимость проверена | NOT_STARTED |
| EXP122-014 | Два сценария | Одинаковые критерии сравнения | NOT_STARTED |
| EXP122-015 | Большой branching factor | Бюджет соблюдён | NOT_STARTED |
| EXP122-016 | Дубли сценариев | Дубликаты выявлены | NOT_STARTED |
| EXP122-017 | Разные горизонты | Uncertainty различается | NOT_STARTED |
| EXP122-018 | Рост горизонта | Ложная точность отсутствует | NOT_STARTED |
| EXP122-019 | Контрфактическая ветвь | Фактическая история неизменна | NOT_STARTED |
| EXP122-020 | Два вмешательства | Раздельные ветви | NOT_STARTED |
| EXP122-021 | Неизменяемые условия | Зафиксированы | NOT_STARTED |
| EXP122-022 | Корреляция без intervention | Причинность остаётся гипотезой | NOT_STARTED |
| EXP122-023 | Возможный confounder | Альтернативные модели перечислены | NOT_STARTED |
| EXP122-024 | Несколько причин | Сравнение альтернатив | NOT_STARTED |
| EXP122-025 | Неизвестный фактор | В uncertainty report | NOT_STARTED |
| EXP122-026 | Sensitivity analysis | Критические параметры выявлены | NOT_STARTED |
| EXP122-027 | Резкий порог | Порог обнаружен | NOT_STARTED |
| EXP122-028 | Вход OOD | Предупреждение | NOT_STARTED |
| EXP122-029 | Непокрытый физический риск | Требуется реальная проверка | NOT_STARTED |
| EXP122-030 | Rollouts не меняют решение | Объяснимая остановка | NOT_STARTED |
| EXP122-031 | Rollout меняет решение | Value of information учтена | NOT_STARTED |
| EXP122-032 | Прогноз до исхода | Timestamp и digest | NOT_STARTED |
| EXP122-033 | Изменение задним числом | Блокируется | NOT_STARTED |
| EXP122-034 | Нет фактического наблюдения | Нет ложного failure | NOT_STARTED |
| EXP122-035 | Частичное наблюдение | INCOMPLETE | NOT_STARTED |
| EXP122-036 | Несовпадение времени | Сравнение отклонено | NOT_STARTED |
| EXP122-037 | Разные единицы | Проверка преобразования | NOT_STARTED |
| EXP122-038 | Ошибка измерения | Отделена от model error | NOT_STARTED |
| EXP122-039 | Ошибка initial state | Отделена от transition error | NOT_STARTED |
| EXP122-040 | Внешний фактор изменился | Контекстный сдвиг | NOT_STARTED |
| EXP122-041 | Ошибка исполнения | Отделена от прогноза | NOT_STARTED |
| EXP122-042 | Ошибка модели | Новая candidate revision | NOT_STARTED |
| EXP122-043 | Регрессионное ухудшение | Ревизия не допускается | NOT_STARTED |
| EXP122-044 | Train лучше, holdout хуже | Модель не проходит | NOT_STARTED |
| EXP122-045 | Калибровка вероятностей | Отдельный calibration set | NOT_STARTED |
| EXP122-046 | Интервалы прогноза | Coverage проверяется | NOT_STARTED |
| EXP122-047 | Persistence baseline | Сравнение выполнено | NOT_STARTED |
| EXP122-048 | Transition baseline | Сравнение выполнено | NOT_STARTED |
| EXP122-049 | Rule-based causal baseline | Сравнение выполнено | NOT_STARTED |
| EXP122-050 | Редкое критическое событие | Риск не скрыт средним | NOT_STARTED |
| EXP122-051 | Ограниченный CPU | Rollout count адаптирован | NOT_STARTED |
| EXP122-052 | Ограниченная RAM | Состояние сохранено | NOT_STARTED |
| EXP122-053 | Прерванная симуляция | Termination/checkpoint записан | NOT_STARTED |
| EXP122-054 | Повторная трасса | Inputs/model/seed сопоставимы | NOT_STARTED |
| EXP122-055 | Прогноз против проверенного факта | Приоритет факта сохранён | NOT_STARTED |
| EXP122-056 | Несколько ветвей с одинаковым исходом | Различия сохранены | NOT_STARTED |
| EXP122-057 | Инженерный узел | Параметры и единицы заданы | NOT_STARTED |
| EXP122-058 | Прогноз столкновения станка | Независимая проверка обязательна | NOT_STARTED |
| EXP122-059 | Действие предложено | Без authorization не исполняется | NOT_STARTED |
| EXP122-060 | Полный цикл | Воспроизводимый forecast-to-revision trace | NOT_STARTED |

## 4. Формат execution record

- scenario_id;
- specification_version;
- model_id и model_version;
- scope_contract_ref;
- input_fixture_ref и digest;
- initial_state_ref и digest;
- transition_rule_refs;
- seed и simulation method;
- prediction_record_ref;
- actual_observation_ref;
- uncertainty report;
- expected_result и actual_result;
- environment/hardware/runtime;
- CPU/RAM/time usage;
- provenance refs;
- deviations;
- pass/fail/blocked;
- reviewer;
- follow_up_issue.

## 5. Итоговый отчёт

Отдельно показать:
- пройденные, проваленные, заблокированные и невыполненные сценарии;
- качество прогноза на holdout;
- calibration и interval coverage;
- ошибку при вмешательствах;
- out-of-domain ошибки;
- ошибки измерения, начального состояния, модели и исполнения;
- устойчивость к изменению параметров;
- вычислительную стоимость rollouts;
- результаты сравнения с baseline;
- изменения модели и регрессии.

До фактического выполнения статус остаётся NOT_STARTED/PARTIAL.
