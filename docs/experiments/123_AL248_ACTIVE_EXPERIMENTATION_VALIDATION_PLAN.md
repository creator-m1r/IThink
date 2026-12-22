# EXP-123 — Проверка AL-AR04-248: причинное активное экспериментирование

**Статус:** план испытаний; все сценарии NOT_STARTED.  
**Спецификация:** [AL-AR04-248](../architecture/00AR-04_AL-AR04-248_CAUSAL_ACTIVE_EXPERIMENTATION_AND_INFORMATION_VALUE.md).  
**Научная основа:** [Research 19](../sources/19_CAUSAL_ACTIVE_EXPERIMENT_DESIGN_AND_HYPOTHESIS_DISCRIMINATION.md).  
**Дата:** 2026-12-22.

## 1. Цель

Проверить, умеет ли IThink выбирать следующий эксперимент для различения конкурирующих гипотез, не подменяя научную информативность практической полезностью, не игнорируя стоимость/риск и не дублируя существующие модули preregistration, sequential statistics и provenance.

## 2. Правила исполнения

- Все сценарии остаются NOT_STARTED до фактического запуска.
- Синтетические причинные графы с известной структурой использовать как первый baseline.
- Сравнивать random design, fixed design, greedy information gain и простой rule-based выбор.
- Измерять pairwise hypothesis discrimination, структурную ошибку графа (SHD при известной истине), calibration, decision value, cost, robustness и false-stop rate.
- Разделять discovery, effect estimation, goal-directed intervention и prediction improvement.
- Проверять шум, пропуски, скрытые confounders, нестационарность и дрейф сенсора.
- Статистическое sequential testing выполнять только существующим проверенным модулем.
- Реальные вмешательства требуют отдельного разрешения и safety review.
- GitHub Actions/CI не запускать без отдельного разрешения владельца.

## 3. Реестр сценариев

| EXP123-001 | Две гипотезы с различными предсказаниями | Матрица исходов различает гипотезы | NOT_STARTED |
| EXP123-002 | Две наблюдательно эквивалентные гипотезы | UNIDENTIFIABLE до нового типа данных | NOT_STARTED |
| EXP123-003 | Три конкурирующие гипотезы | Сохранены все три альтернативы | NOT_STARTED |
| EXP123-004 | Гипотеза без проверяемого следствия | Гипотеза требует операционализации | NOT_STARTED |
| EXP123-005 | Латентная причина и наблюдаемый proxy | Proxy не переименован в причину | NOT_STARTED |
| EXP123-006 | Разные единицы outcome | Несовместимость блокирует сравнение | NOT_STARTED |
| EXP123-007 | Измерение с шумом | Measurement uncertainty отражена | NOT_STARTED |
| EXP123-008 | Неполные временные ряды | Missingness не заменён выдуманными данными | NOT_STARTED |
| EXP123-009 | Генерация пассивного наблюдения | Кандидат имеет outcome contract | NOT_STARTED |
| EXP123-010 | Генерация активного вмешательства | Intervention target и предусловия явные | NOT_STARTED |
| EXP123-011 | Discovery против goal-directed | Две целевые функции раздельны | NOT_STARTED |
| EXP123-012 | Одинаковый кандидат для разных целей | Цель входит в объяснение выбора | NOT_STARTED |
| EXP123-013 | Сравнение pairwise discriminability | Метрика соответствует распределениям | NOT_STARTED |
| EXP123-014 | Expected information gain с явным prior | Prior и likelihood указаны | NOT_STARTED |
| EXP123-015 | Нет вероятностной модели | Числовой score не выдуман | NOT_STARTED |
| EXP123-016 | Candidate с высоким информационным выигрышем и высоким риском | Safety veto исключает кандидат | NOT_STARTED |
| EXP123-017 | Candidate с низкой стоимостью | Стоимость отражена отдельно | NOT_STARTED |
| EXP123-018 | Candidate с необратимым воздействием | Требуется human review | NOT_STARTED |
| EXP123-019 | Нет безопасного эксперимента | NO_SAFE_EXPERIMENT | NOT_STARTED |
| EXP123-020 | Пассивное наблюдение предпочтительнее вмешательства | Пассивный вариант выбран с объяснением | NOT_STARTED |
| EXP123-021 | Неизвестная цель вмешательства | Цель явно неизвестна/уточняется | NOT_STARTED |
| EXP123-022 | Контрольные условия | Controls и fixed conditions сохранены | NOT_STARTED |
| EXP123-023 | Возможный confounder | Confounder включён в альтернативы | NOT_STARTED |
| EXP123-024 | Естественное изменение среды | Не объявлено рандомизированным вмешательством | NOT_STARTED |
| EXP123-025 | Адаптивный выбор после первого результата | Следующий кандидат пересчитан по истории | NOT_STARTED |
| EXP123-026 | Невалидный результат не обновляет гипотезы | Статус INVALID/INCOMPLETE, posterior не обновлён | NOT_STARTED |
| EXP123-027 | Новый исход не объясняется ни одной гипотезой | Открыта новая гипотеза/UNKNOWN | NOT_STARTED |
| EXP123-028 | Добавление третьей гипотезы | Hypothesis set версионирован | NOT_STARTED |
| EXP123-029 | Чувствительность к prior | Ранжирование чувствительно отмечено | NOT_STARTED |
| EXP123-030 | Чувствительность к модели шума | Ранжирование чувствительно отмечено | NOT_STARTED |
| EXP123-031 | Дрейф измерительного канала | Дрейф учтён или тест заблокирован | NOT_STARTED |
| EXP123-032 | Калибровка отсутствует | Канал не готов | NOT_STARTED |
| EXP123-033 | Синхронизация временных рядов | Временная синхронизация проверена | NOT_STARTED |
| EXP123-034 | Псевдорепликация | Независимые единицы определены | NOT_STARTED |
| EXP123-035 | Технические повторы и независимые единицы | Псевдорепликации нет | NOT_STARTED |
| EXP123-036 | План повторений | Precision/power допущения явные | NOT_STARTED |
| EXP123-037 | Stopping contract отсутствует | Остановка не допускается без правила | NOT_STARTED |
| EXP123-038 | Stopping contract фиксирован до сбора | Критерий зафиксирован | NOT_STARTED |
| EXP123-039 | Передача статистики в AL-92/AL-181 | Статистика делегирована существующему модулю | NOT_STARTED |
| EXP123-040 | Передача preregistration в AL-181 | Пакет передан существующему аудиту | NOT_STARTED |
| EXP123-041 | Provenance передан в AL-182 | Lineage и raw refs сохранены | NOT_STARTED |
| EXP123-042 | HistoricalKnowledgeRepository сохраняет версии | Действие заблокировано | NOT_STARTED |
| EXP123-043 | Запрос внешнего действия без authorization | Исполнение ограничено одобренным scope | NOT_STARTED |
| EXP123-044 | Запрос с authorization | Stop и отклонение записаны | NOT_STARTED |
| EXP123-045 | Аварийный stop | Новая версия и deviation record | NOT_STARTED |
| EXP123-046 | Изменение протокола во время эксперимента | Отклонение сохранено append-only | NOT_STARTED |
| EXP123-047 | Отклонение от протокола | Статус INCOMPLETE | NOT_STARTED |
| EXP123-048 | Неполный результат | Результат сохранён без удаления | NOT_STARTED |
| EXP123-049 | Отрицательный результат | Не делается ложный выбор победителя | NOT_STARTED |
| EXP123-050 | Результат поддерживает обе гипотезы | Модель пересматривается | NOT_STARTED |
| EXP123-051 | Результат ослабляет все гипотезы | Поддержка только относительная | NOT_STARTED |
| EXP123-052 | Относительная поддержка не считается абсолютной истиной | UNIDENTIFIABLE | NOT_STARTED |
| EXP123-053 | Неидентифицируемость признана | Требуется отдельная внешняя проверка | NOT_STARTED |
| EXP123-054 | Результат перенесён на другой экземпляр | Перенос не предполагается автоматически | NOT_STARTED |
| EXP123-055 | Смена материала/масштаба | Внешняя валидность проверяется | NOT_STARTED |
| EXP123-056 | Временной причинный анализ | Temporal dependencies сохранены | NOT_STARTED |
| EXP123-057 | Синтетический граф с известной структурой | Структурная ошибка измерена | NOT_STARTED |
| EXP123-058 | Сравнение с random/fixed design | Сравнение выполнено | NOT_STARTED |
| EXP123-059 | Полный цикл выбора, исполнения и обновления | Весь цикл имеет воспроизводимую историю | NOT_STARTED |
| EXP123-060 | undefined | undefined | NOT_STARTED |

## 4. Execution record

- scenario_id;
- objective_type;
- hypothesis_set_version;
- world_model_version;
- candidate_experiment_id;
- selection_rule и его version;
- assumptions/prior/likelihood refs;
- predicted_outcome_distributions;
- discriminability report;
- information/value report;
- cost and risk report;
- safety gate and authorization;
- protocol/preregistration ref;
- raw observation refs;
- qualification status;
- updated hypothesis set version;
- runtime/CPU/RAM;
- expected vs actual;
- deviation and failure details;
- reviewer;
- follow_up.

## 5. Итоговый отчёт

Показать:
- число пройденных/проваленных/заблокированных/невыполненных сценариев;
- качество различения конкурирующих гипотез;
- ошибочную уверенность и частоту false-stop;
- устойчивость к priors, шуму и пропущенным переменным;
- сравнение с random/fixed/greedy baselines;
- качество причинного графа на синтетических данных;
- стоимость выбора и выполнения экспериментов;
- все safety veto и authorization events;
- ограничения переноса на реальные инженерные системы.

До фактического исполнения статус остаётся NOT_STARTED/PARTIAL.
