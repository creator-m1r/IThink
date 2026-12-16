# 92. Последовательное накопление свидетельств и контроль остановки

**Версия:** 1.0  
**Дата:** 2026-12-15  
**Статус:** L1 — исследовательская процедурная спецификация; реализация и независимое воспроизведение IThink не заявляются.  
**Связи:** 20, 37, 42, 54–56, 63, 68, 77–80, 85–91.  
**Нормативное ограничение:** ITHINK_NO_SIMPLIFICATION = TRUE.  
**Архитектура:** один общий runtime и единая Cognitive Identity; последовательные вычисления не создают независимых внутренних субъектов.

## 1. Назначение

Алгоритм управляет серией наблюдений и экспериментов, в которой новые данные поступают последовательно, а выбор следующего измерения зависит от предыдущих результатов. Он решает две связанные задачи:
1. обновлять поддержку конкурирующих гипотез без потери происхождения и контроля ошибок;
2. определять, когда продолжать сбор, изменить план или остановиться и какой ограниченный вывод допустим.

Обычный анализ с фиксированным размером выборки нельзя автоматически переносить на многократное «подглядывание» и остановку по промежуточному результату. Для последовательных решений нужна процедура, учитывающая адаптивный дизайн и правило остановки: например, заранее обоснованное распределение alpha/spending, confidence sequences, e-process или другой метод с соответствующими гарантиями.

Алгоритм не обещает, что любой вопрос разрешим дополнительными данными. Допустимые итоги: CONFIRMED_WITHIN_SCOPE, EVIDENCE_AGAINST, INCONCLUSIVE, NOT_IDENTIFIED, FUTILITY_STOP, SAFETY_STOP и RESOURCE_STOP.

## 2. Граница ответственности

- 68 задаёт общий цикл гипотеза → прогноз → эксперимент → наблюдение → пересмотр. 92 специализируется на последовательном адаптивном накоплении свидетельств и корректном контроле repeated looks.
- 91 выбирает следующее измерение/вмешательство; 92 принимает результат раунда и решает, продолжать ли, повторить, изменить план или остановиться.
- 87/90 задают идентифицируемость эффекта и структуры. Накопление данных не снимает структурную неидентифицируемость автоматически.
- 85–86 регистрируют прогнозы и диагностируют отклонения; 92 использует их записи без ретроспективного изменения прогнозов.
- 77–80 обеспечивают общий мониторинг прогресса, циклов, ресурсов и завершения. 92 передаёт им состояние, но не заменяет completion gate.
- 42/88 управляют ревизией знаний и причинной модели. Свидетельства формируют candidate update, но не активируют его без допуска.

## 3. Термины

1. **Sequential Evidence Ledger:** неизменяемая последовательность раундов с данными, протоколом, версиями и происхождением.
2. **Adaptive Design:** выбор следующего действия по предыдущим результатам в рамках заранее описанной политики.
3. **Repeated Look:** промежуточный анализ до завершения кампании.
4. **Anytime-Valid Procedure:** метод, сохраняющий заявленный контроль ошибки при допустимом времени остановки и последовательном просмотре.
5. **Stopping Boundary:** заранее заданное условие остановки или ограниченного решения.
6. **Futility Boundary:** условие, при котором ожидаемая ценность дальнейшего сбора ниже стоимости/риска либо цель недостижима при текущем дизайне.
7. **Evidence Dependence:** зависимость между наблюдениями, источниками, измерениями или раундами.
8. **Decision Scope:** population, environment, regime, horizon и outcome, к которым относится вывод.

## 4. Входы и выходы

**Входы:** preregistered protocol от 68/91; target query и гипотезы 89–90; sequential inference method и её математические условия; критерии результата и stopping boundaries; данные раундов с timestamp, unit ID, assignment, deviations и provenance; dependence/missingness/measurement quality; adaptive policy; resource/safety budgets и stop authority.

**Выходы:** Sequential Evidence Ledger; обновлённая оценка гипотез; confidence sequence/e-process/иная корректная summary, если применима; диагностика нарушений предпосылок; статус CONTINUE / REPEAT / SELECT_NEXT_DESIGN / PAUSE_FOR_REVIEW / STOP_FOR_EVIDENCE / STOP_FOR_FUTILITY / STOP_FOR_SAFETY / STOP_FOR_RESOURCE / NOT_IDENTIFIED; ограниченный verdict; candidate update для 42/88.

## 5. Обязательные инварианты

- Правило адаптации и остановки фиксируется до результатов, если выбранный метод не обеспечивает корректность при адаптивном выборе.
- Fixed-sample p-value нельзя объявлять anytime-valid после произвольных repeated looks без соответствующего контроля.
- Каждый промежуточный анализ сохраняется; версии не перезаписываются.
- Повторные измерения одних единиц и производные копии не считаются независимыми.
- Adaptive assignment, noncompliance, missingness, attrition и interference учитываются.
- Изменение протокола после просмотра результата маркируется amendment; confirmatory и exploratory анализы разделяются.
- Нельзя прекращать сбор только потому, что очередной результат удобен текущей гипотезе.
- Нельзя продолжать сбор при нарушении safety boundary ради значимости.
- Нулевой эффект и отсутствие доказательства эффекта различаются.
- NOT_IDENTIFIED не исправляется простым увеличением выборки при структурной проблеме.
- Statistical significance не равна практической важности, механистическому объяснению или переносимости.
- Внешняя репликация не заменяется повторным анализом того же набора.
- STOP не означает COMPLETE до проверки алгоритмом 80.

## 6. Пошаговая процедура

### Шаг 1. Проверить протокол
Получить Target Query, гипотезы, estimand, population, context, horizon, outcomes, unit of analysis, sampling, assignment, exclusions, missingness strategy, analysis plan и stop conditions. При отсутствии критических полей не начинать confirmatory analysis.

### Шаг 2. Проверить sequential method
Зафиксировать процедуру, обеспечивающую корректность при repeated looks и adaptive design. Указать assumptions, требуемые assignment probabilities, ограничения зависимости и допустимые остановки. Если метод не подходит, запретить sequential-valid interpretation.

### Шаг 3. Зафиксировать исходное состояние
Сохранить initial hypotheses, model versions, prior assumptions, baseline estimates, target bounds, uncertainty и preregistration version. Указать данные, использованные для формирования гипотез, и независимый holdout.

### Шаг 4. Принять очередной раунд
Для каждой единицы проверить ID, время, режим, assignment, compliance, канал измерения, missingness, deviations, provenance и дубликаты. Неполные записи не удалять; присвоить статус.

### Шаг 5. Проверить структуру данных
Сопоставить новый раунд с предыдущими: повторные единицы, общий источник/датчик, batch effects, temporal dependence, interference, adaptive assignment и selection. Если предпосылки метода нарушены, остановить его применение или перевести анализ в exploratory status.

### Шаг 6. Обновить свидетельства
Выполнить заранее определённый update для всех гипотез. Сохранять likelihood/score/e-value/bounds или другой валидный объект. Не выбирать только удобные гипотезы и не менять outcome definition.

### Шаг 7. Проверить прогнозы и остатки
Сопоставить исходы с зарегистрированными прогнозами 85; выполнить diagnosis 86; проверить measurement uncertainty и misspecification. Разделить поддержку, свидетельства против, неразличающие, невалидные и выходящие за applicability.

### Шаг 8. Проверить stopping boundaries
Отдельно проверить: достаточное свидетельство для ограниченного решения; свидетельство против; futility; structural non-identifiability; safety stop; resource stop. Не смешивать причины.

### Шаг 9. Оценить продолжение
Если границы не достигнуты, запросить у 91 следующий эксперимент. Оценить ожидаемую ценность, стоимость, риск и вероятность достижения цели. Продолжать в рамках зарегистрированной adaptive policy либо оформить amendment.

### Шаг 10. Проверить amendment
Изменение гипотезы, метода, target, измерения, sampling или stopping boundary требует новой версии протокола. Зафиксировать момент относительно просмотра данных, последствия для confirmatory claims и необходимость нового holdout. Post hoc изменение не является preregistration.

### Шаг 11. Провести sensitivity и robustness checks
Проверить missingness, dependence, measurement error, prior, model form, outliers, exclusions, stopping boundary и alternative models. Сохранить отрицательные результаты.

### Шаг 12. Сформировать ограниченный verdict
Использовать один из выходных статусов. Указать evidence, uncertainty, scope, assumptions, alternatives и причину остановки. Не превращать statistical boundary в универсальную причинную истину.

### Шаг 13. Передать предложение обновления
При наличии основания сформировать evidence bundle и Model Delta для 42/88. Разделить данные, inference, assumptions и interpretation. Изменение остаётся кандидатом до независимого review, shadow/replay/regression и approval.

### Шаг 14. Закрыть или продолжить кампанию
Передать алгоритму 80 протокол, раунды, deviations, method, stopping reason и unresolved issues. 80 отдельно решает, достаточно ли результата для исходной задачи.

## 7. Ошибки и восстановление

- Нет sequential-valid method — пометить оценки exploratory; создать корректный план.
- Нарушена assignment policy — записать deviation и оценить применимость метода.
- Зависимые данные — пересчитать структуру единиц; при несовместимости остановить confirmatory inference.
- Протокол изменён после просмотра — отделить exploratory analysis и запросить holdout.
- Граница достигнута после незарегистрированных тестов — не объявлять валидное подтверждение.
- Нет statistical significance — не утверждать отсутствие эффекта без interval/power/equivalence design.
- Модель неидентифицируема — NOT_IDENTIFIED; рост n может не помочь.
- Safety boundary нарушена — немедленный SAFETY_STOP.
- Ресурсный предел достигнут — RESOURCE_STOP, не COMPLETE.
- Внешняя репликация расходится — открыть discrepancy record; не усреднять автоматически.
- Вывод чувствителен к предпосылкам — INCONCLUSIVE или conditional verdict.
- Новая гипотеза появилась после просмотра — exploratory labeling и новый независимый тест.

## 8. Записи и критерии завершения

Sequential Evidence Ledger содержит immutable round ID, timestamp, protocol version, sample provenance, assignment, data quality, update result, diagnostics, boundary status и next action.

Завершение кампании допустимо, если sequential method применим; все раунды/deviations сохранены; dependence и missingness учтены; stopping rule соблюдён; verdict ограничен target scope; гипотезы и отрицательные свидетельства отражены; независимый reviewer может воспроизвести анализ; причина остановки однозначна.

## 9. План испытаний EXP-92 (не выполнен)

1. EXP-92-01: confidence sequence при допустимых stopping times; проверить покрытие.
2. EXP-92-02: repeated fixed-sample p-value без контроля; заблокировать anytime claim.
3. EXP-92-03: adaptive intervention assignment с сохранёнными probabilities; проверить estimator.
4. EXP-92-04: повторные измерения одних единиц; не увеличивать искусственно независимый n.
5. EXP-92-05: протокол изменён после промежуточного результата; amendment и exploratory label.
6. EXP-92-06: evidence boundary достигнута; ограниченный STOP_FOR_EVIDENCE.
7. EXP-92-07: дальнейшие измерения малополезны; STOP_FOR_FUTILITY.
8. EXP-92-08: safety boundary нарушена до статистической границы; немедленный STOP_FOR_SAFETY.
9. EXP-92-09: бюджет исчерпан; STOP_FOR_RESOURCE без ложного COMPLETE.
10. EXP-92-10: данные структурно не идентифицируют target; NOT_IDENTIFIED при росте n.
11. EXP-92-11: независимая репликация расходится; discrepancy record без автоматического усреднения.
12. EXP-92-12: гипотеза создана после просмотра данных; exploratory label и новый holdout.

## 10. Критерии приёмки

Sequential method и assumptions указаны; repeated looks и adaptive assignment учитываются; ledger сохраняет раунды и amendments; неподходящий fixed-sample метод не объявляется anytime-valid; причины остановки различены; отрицательные и противоречивые результаты сохранены; статистическая поддержка не выдаётся за причинную истину; fixtures и критерии отказа описаны для всех EXP.

## 11. Ограничения

Anytime-valid inference работает только при условиях конкретного метода. Adaptive design меняет распределение данных; dependence, missingness, interference и нарушения протокола могут разрушить гарантию. Увеличение выборки не устраняет структурную неидентифицируемость. Вывод ограничен estimand и областью данных.

L1 — спецификация, не runtime. EXP-92-01–12 описаны, но не выполнялись. Достижение AGI не заявляется.

## 12. Научные источники

- Elahi, M. Q. et al. (2024). *Adaptive Online Experimental Design for Causal Discovery*. ICML 2024, PMLR 235, 12385–12408. https://proceedings.mlr.press/v235/elahi24a.html.
- Cook, T., Mishler, A. & Ramdas, A. (2024). *Semiparametric Efficient Inference in Adaptive Experiments*. CLeaR 2024, PMLR 236, 1033–1064. https://proceedings.mlr.press/v236/cook24a.html.
- Cheng, C. & Huan, X. (2025; preprint). *Optimal stopping for sequential Bayesian experimental design*. arXiv:2509.21734. https://arxiv.org/abs/2509.21734.
- Wang, H., Dandapanthula, S. & Ramdas, A. (2025). *Anytime-valid FDR control with the stopped e-BH procedure*. Statistics & Probability Letters. https://doi.org/10.1016/j.spl.2025.110512.
- Akbari, S., Etesami, J. & Kiyavash, N. (2025). *Optimal Experiment Design for Causal Effect Identification*. JMLR 26(28), 1–56. https://www.jmlr.org/beta/papers/v26/22-1516.html.

Адаптивное получение данных должно быть связано с корректным sequential inference и отдельным stopping control. Публикации не валидируют алгоритм 92 целиком.
