# EXP-124 — Валидация AL-AR04-249: междоменный перенос причинных механизмов

**Статус:** план испытаний; все сценарии NOT_STARTED.  
**Спецификация:** [AL-AR04-249](../architecture/00AR-04_AL-AR04-249_CAUSAL_MECHANISM_TRANSFER_AND_TRANSPORTABILITY_GOVERNANCE.md).  
**Научная основа:** [Research 20](../sources/20_CAUSAL_MECHANISM_TRANSFER_AND_CROSS_DOMAIN_VALIDATION.md).

## 1. Цель

Проверить, может ли IThink отличать действительно переносимые причинные механизмы от поверхностных аналогий, корректно выявлять сдвиги доменов, оценивать условия инвариантности и ограничивать выводы проверенной областью.

## 2. Методика

- Синтетические source/target causal models с известными ground truth.
- Раздельные серии: representation, measurement, noise, parameter, mechanism, selection, intervention и scale shifts.
- Сравнение transfer model, target-local model, naive pooled и simple baseline.
- Независимый target holdout; прогнозы фиксируются до раскрытия результатов.
- Отрицательные аналогии и дисаналогии обязательны.
- Отдельные метрики causal structure, parameter error, predictive accuracy, calibration, causal effect, decision utility и false acceptance.
- Проверки AL-248 для активных различающих экспериментов.
- Без физического исполнения без authorization и safety review.
- GitHub Actions/CI не запускать без отдельного разрешения владельца.

## 3. Реестр сценариев

| ID | Сценарий | Ожидаемый результат | Статус |
| EXP124-001 | Идентичные механизмы, разные имена переменных | Mapping создан на типизированных определениях | NOT_STARTED |
| EXP124-002 | Одинаковые имена, разная семантика | Mapping отвергнут/разветвлён по контексту | NOT_STARTED |
| EXP124-003 | Единицы измерения различаются | Несовместимость устранена явным преобразованием | NOT_STARTED |
| EXP124-004 | Датчики имеют разные калибровки | Measurement shift учтён | NOT_STARTED |
| EXP124-005 | Общая функция, разные параметры | Переоценены параметры | NOT_STARTED |
| EXP124-006 | Общая функция, разные шумы | Разделены function и noise | NOT_STARTED |
| EXP124-007 | Скрытый confounder только в target | Transportability ограничена confounding | NOT_STARTED |
| EXP124-008 | Дополнительный target mechanism | Перенос отклонён либо расширена модель | NOT_STARTED |
| EXP124-009 | Изменение causal parent | Mechanism shift выявлен | NOT_STARTED |
| EXP124-010 | Изменение направления связи | Структурный конфликт зафиксирован | NOT_STARTED |
| EXP124-011 | Доменный сдвиг без интервенции | Domain shift не назван intervention | NOT_STARTED |
| EXP124-012 | Интервенция без смены домена | Intervention зарегистрирована отдельно | NOT_STARTED |
| EXP124-013 | Selection shift | Selection mechanism отражён | NOT_STARTED |
| EXP124-014 | Population shift | Состав популяции учтён отдельно | NOT_STARTED |
| EXP124-015 | Изменение режима и масштаба | Перенос ограничен режимом | NOT_STARTED |
| EXP124-016 | Перенос между уровнями абстракции | Проверены abstraction mapping и residual | NOT_STARTED |
| EXP124-017 | Несовпадающие временные масштабы | Временные координаты согласованы явно | NOT_STARTED |
| EXP124-018 | Разные границы системы | Границы согласованы/перенос отклонён | NOT_STARTED |
| EXP124-019 | Нарушение баланса вещества/энергии | Перенос заблокирован до физического аудита | NOT_STARTED |
| EXP124-020 | Целевая область вне source support | Экстраполяция помечена OOD | NOT_STARTED |
| EXP124-021 | OOD без известной причины | Причина OOD не выдумана | NOT_STARTED |
| EXP124-022 | Ложная аналогия по названию | Семантическая ложная аналогия отвергнута | NOT_STARTED |
| EXP124-023 | Ложная аналогия по форме графа | Структурная ложная аналогия отвергнута | NOT_STARTED |
| EXP124-024 | Дисаналогия с общим результатом | Дисаналогия сохранена | NOT_STARTED |
| EXP124-025 | Проверка инвариантности на нескольких условиях | Условия инвариантности покрыты | NOT_STARTED |
| EXP124-026 | Единственное совпадение без повторов | Инвариантность не принята | NOT_STARTED |
| EXP124-027 | Прогноз зафиксирован до holdout | Forecast immutable до раскрытия | NOT_STARTED |
| EXP124-028 | Утечка holdout при построении mapping | Leakage обнаружена и тест инвалидирован | NOT_STARTED |
| EXP124-029 | Target-only baseline сильнее transfer | Transfer не объявлен лучшим | NOT_STARTED |
| EXP124-030 | Naive pooled baseline сильнее transfer | Transfer не объявлен лучшим | NOT_STARTED |
| EXP124-031 | Transfer улучшает прогноз, но не причинную оценку | Метрики разведены | NOT_STARTED |
| EXP124-032 | Transfer улучшает causal model, но не прогноз | Метрики разведены | NOT_STARTED |
| EXP124-033 | Высокая точность при плохой калибровке | Calibration failure показан | NOT_STARTED |
| EXP124-034 | Невалидный измерительный канал | Причинная оценка заблокирована | NOT_STARTED |
| EXP124-035 | Независимый holdout противоречит переносу | Сертификат приостановлен/отклонён | NOT_STARTED |
| EXP124-036 | Новый контрпример после принятия | История и откат сохранены | NOT_STARTED |
| EXP124-037 | Изменение материала оборудования | Target-specific validation required | NOT_STARTED |
| EXP124-038 | Изменение вида/биологического контекста | Domain-specific limits retained | NOT_STARTED |
| EXP124-039 | Изменение партии сырья | Context-specific parameter re-estimation | NOT_STARTED |
| EXP124-040 | Многосенсорные данные нескольких станков | Domain labels and sensor mapping explicit | NOT_STARTED |
| EXP124-041 | Общая и индивидуальная части механизма | Common/individual mechanisms separated | NOT_STARTED |
| EXP124-042 | Невозможно идентифицировать единственный механизм | UNIDENTIFIABLE | NOT_STARTED |
| EXP124-043 | Несколько допустимых причинных графов | Equivalence class preserved | NOT_STARTED |
| EXP124-044 | Перенос физического закона с неверными границами | AL-136 блокирует перенос | NOT_STARTED |
| EXP124-045 | Безразмерное подобие при разных режимах | Scale/regime limits explicit | NOT_STARTED |
| EXP124-046 | Потеря информации в абстракции | Loss of abstraction measured | NOT_STARTED |
| EXP124-047 | Проверка семантического mapping | Semantic correspondence has evidence | NOT_STARTED |
| EXP124-048 | Сдвиг шума ошибочно принят за смену механизма | Noise shift classification corrected | NOT_STARTED |
| EXP124-049 | Смена механизма ошибочно принята за шум | Mechanism shift classification corrected | NOT_STARTED |
| EXP124-050 | Отсутствие безопасного эксперимента | NO_SAFE_TRANSFER/validation | NOT_STARTED |
| EXP124-051 | Передача проверки в AL-248 | Validation routed via AL-248 | NOT_STARTED |
| EXP124-052 | Сертификат CONDITIONAL | Scope and residual uncertainty explicit | NOT_STARTED |
| EXP124-053 | Сертификат ACCEPTED_FOR_SCOPE | Acceptance limited to validated scope | NOT_STARTED |
| EXP124-054 | Сертификат REJECTED | Negative result preserved | NOT_STARTED |
| EXP124-055 | Мониторинг drift после переноса | Monitoring triggers revalidation | NOT_STARTED |
| EXP124-056 | Отзыв сертификата и сохранение истории | Append-only revocation event | NOT_STARTED |
| EXP124-057 | Сравнение с несколькими baseline | Comparison reproducible | NOT_STARTED |
| EXP124-058 | Новый домен без независимых данных | VALIDATION_PENDING | NOT_STARTED |
| EXP124-059 | Полный цикл переноса и аудита | Certificate, provenance and limits complete | NOT_STARTED |
| EXP124-060 | Повторная проверка сертификата после накопления новых данных | Certificate version incremented; prior decision preserved | NOT_STARTED |

## 4. Execution record

Для каждого запуска сохранить:
- scenario_id;
- source/target domain refs;
- source/target model versions;
- mapping and transfer component refs;
- invariance assumptions;
- shift profile;
- locked predictions;
- target holdout refs;
- baseline versions;
- causal/predictive/calibration metrics;
- uncertainty and residuals;
- certificate status and scope;
- counterexamples;
- reviewer and decision;
- runtime/CPU/RAM;
- failures/deviations;
- provenance refs.

## 5. Итоговый отчёт

Отчёт должен показывать:
- false acceptance и false rejection;
- качество распознавания типов domain shift;
- качество mapping;
- причинную структурную ошибку на synthetic ground truth;
- target predictive performance и calibration;
- сравнение с target-local/pooled/naive baselines;
- robustness при скрытых confounders и selection shift;
- стоимость валидации;
- число conditional, accepted, rejected, suspended и revoked сертификатов;
- границы переноса и нерешённые вопросы.

До фактического исполнения статус остаётся NOT_STARTED/PARTIAL.
