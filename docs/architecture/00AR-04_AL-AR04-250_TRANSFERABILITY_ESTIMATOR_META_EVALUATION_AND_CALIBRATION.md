# AL-AR04-250 — Метаоценка и калибровка прогнозов переносимости знаний

**Версия:** 1.0.0  
**Дата:** 2026-12-22  
**Статус:** L1 — архитектурная спецификация; реализация и независимая валидация не заявляются.  
**Научная основа:** [Research 21](../sources/21_TRANSFERABILITY_ESTIMATION_META_CALIBRATION_AND_NEGATIVE_TRANSFER.md).

## 1. Назначение

AL-250 оценивает не сам перенос знаний, а надёжность методов, которыми IThink заранее оценивает ожидаемую успешность такого переноса.

Целевые вопросы:
- насколько прогноз transfer gain соответствует фактическому исходу;
- умеет ли estimator различать positive, negative, null и inconclusive transfer;
- переносится ли качество самой оценки на новые домены, семейства задач и периоды;
- когда score допустимо интерпретировать как вероятность, а когда требуется воздержание;
- каковы цена ложного принятия и цена ложного отказа;
- какие метрики/оценщики пригодны для конкретной постановки.

AL-250 не является универсальным метаобучением и не меняет автоматически исследовательскую политику.

## 2. Границы ответственности и reuse

| Подсистема | Ответственность |
|---|---|
| AL-018 | История исследовательских эпизодов, MetaExperience, TransferAssessment, метаобучение стратегий |
| AL-034 | Перенос/обновление модели, target validation, negative transfer, governance |
| AL-163 | Аналогическое mapping и validation |
| AL-165 | Причинная модульность и инвариантность между средами |
| AL-249 | Сертификат конкретного переноса и его область |
| AL-016 / AL-082 | Калибровка уверенности и самомодель |
| AL-250 | Проверка надёжности estimator/score, калибровка прогнозов переносимости и meta-evaluation |

Не создаются новые TransferAssessment, MetaExperience, transfer registry, causal graph store, experiment scheduler, SQL migration или параллельный архив. AL-250 читает версии и события из существующих контрактов, создаёт отчёты оценки и передаёт append-only evidence владельцам соответствующих подсистем.

## 3. Разделение оцениваемых величин

1. Transferability prediction — прогноз до переноса.
2. Transfer outcome — фактический target result относительно baseline.
3. Causal transportability — допустимость причинного вывода при явных предпосылках.
4. Decision utility — польза решения с учётом риска, затрат и альтернатив.

Не выводить одну величину из другой без отдельной модели и доказательства.

## 4. Режимы оценки

- SOURCE_FREE;
- SOURCE_DEPENDENT;
- ZERO_SHOT;
- FEW_SHOT;
- TARGET_ADAPTATION;
- DOMAIN_GENERALIZATION;
- TASK_TRANSFER;
- ANALOGICAL_TRANSFER;
- CAUSAL_TRANSPORTABILITY.

Один эпизод может иметь несколько ортогональных признаков, но результаты разных режимов не агрегируются без явного обоснования.

## 5. Контракт оценки estimator

Логический TransferEstimatorEvaluation содержит:
- evaluation_id/version;
- estimator_id/version/configuration;
- source/target domain and task refs;
- regime and estimand;
- evidence_cutoff;
- input feature lineage;
- score/rank/probability and uncertainty;
- outcome definition and horizon;
- development/calibration/final-test cohort refs;
- split unit and leakage audit;
- baseline estimator/model refs;
- predictions_locked_at;
- outcome refs and censoring status;
- transfer gain/loss;
- ranking/calibration/discrimination/selective-risk metrics;
- subgroup/domain calibration;
- cost/risk report;
- limitations, dissent and reviewer;
- applicability scope and status.

Статусы:
- UNCALIBRATED;
- CALIBRATED_FOR_SCOPE;
- DEGRADED;
- OUT_OF_SCOPE;
- INSUFFICIENT_EVIDENCE;
- SUSPENDED.

Контракт является логической схемой отчёта, а не требованием создать новую таблицу.

## 6. Главный цикл

1. Получить transfer prediction task.
2. Зафиксировать outcome/estimand и baseline.
3. Определить evaluation regime.
4. Зафиксировать evidence cutoff и estimator version.
5. Построить независимые domain/task/time cohorts.
6. Провести selection, confounder и leakage audit.
7. Получить locked estimator predictions.
8. Открыть независимые outcomes после фиксации прогноза.
9. Рассчитать transfer gain/loss и неопределённость.
10. Оценить ranking, calibration, discrimination и abstention отдельно.
11. Проверить калибровку по доменам/задачам/сдвигам.
12. Сравнить с naive, target-only, random и simple baselines.
13. Провести temporal/domain/task holdout и независимую репликацию.
14. Рассчитать цену ошибок и вычислительную стоимость.
15. Сформировать ограниченный meta profile.
16. Передать evidence в AL-018/034/163/165/249; governance и promotion остаются у них.

## 7. Алгоритмы AL-250

### AL250-01 — Определение оцениваемого прогноза

**Вход:** transfer request, estimator output.  
**Действия:** Указать, прогнозируется ли transfer gain, final target performance, causal transportability, ranking, risk или decision utility; не смешивать estimands.  
**Выход:** EstimatorEvaluationContract.  
**Проверка:** У события прогноза есть операциональное определение.

### AL250-02 — Фиксация исходного baseline

**Вход:** target task, baseline registry.  
**Действия:** Определить target-only, naive/no-transfer, pooled и применимые simple baselines до оценки; сохранить их версии и бюджет.  
**Выход:** BaselineManifest.  
**Проверка:** Перенос оценивается относительно релевантной альтернативы.

### AL250-03 — Регистрация transfer estimator

**Вход:** estimator artifact/configuration.  
**Действия:** Зарегистрировать метод, версию, входные сведения, выходной тип, вычислительную стоимость и known limitations; неизвестные поля оставить UNKNOWN.  
**Выход:** TransferEstimatorRecord.  
**Проверка:** Score воспроизводим и имеет происхождение.

### AL250-04 — Классификация постановки

**Вход:** source/target availability, task contract.  
**Действия:** Разделить source-free/source-dependent, zero-shot/few-shot/adaptation, unseen-domain/generalization и causal transportability; не смешивать когорты.  
**Выход:** EvaluationRegime.  
**Проверка:** Метод оценивается в заявленной постановке.

### AL250-05 — Фиксация evidence cutoff

**Вход:** timestamped evidence, prediction request.  
**Действия:** Записать, какие данные были доступны оценщику на момент прогноза; запретить использование поздних target outcomes и производных от них.  
**Выход:** EvidenceCutoffRecord.  
**Проверка:** Невозможна скрытая утечка будущего.

### AL250-06 — Формирование независимых когорт

**Вход:** domain/task/time lineage.  
**Действия:** Создать development, calibration и final test cohorts по независимым доменам/задачам/времени; группировать зависимые наблюдения.  
**Выход:** CohortManifest.  
**Проверка:** Независимость соответствует реальной единице переноса.

### AL250-07 — Аудит selection и survivorship bias

**Вход:** cohort manifest, episode history.  
**Действия:** Найти исключённые, незавершённые, цензурированные и неудачные попытки; сравнить включённые и исключённые; зарегистрировать механизм отбора.  
**Выход:** SelectionBiasReport.  
**Проверка:** Неудачные и пропущенные эпизоды не исчезают.

### AL250-08 — Аудит task confounders

**Вход:** task/domain covariates, causal hypotheses.  
**Действия:** Проверить общие причины между task descriptors, estimator score и outcome; сохранить альтернативные объяснения и границы идентификации.  
**Выход:** TaskConfounderReport.  
**Проверка:** Корреляция score/outcome не трактуется автоматически причинно.

### AL250-09 — Проверка estimator feature leakage

**Вход:** feature lineage, target outcomes.  
**Действия:** Проследить lineage каждого признака; выявить post-outcome features, target labels, duplicated entities и derived leakage; блокировать загрязнённый прогон.  
**Выход:** LeakageAudit.  
**Проверка:** Final test не влияет на estimator output.

### AL250-10 — Проверка прогнозного ranking

**Вход:** scores, independent outcomes.  
**Действия:** Оценить порядок кандидатов метриками ранжирования и top-k regret; сравнить с random и простым baseline; учитывать ties и малые выборки.  
**Выход:** RankingEvaluation.  
**Проверка:** Хороший rank не выдаётся за калиброванную вероятность.

### AL250-11 — Проверка вероятностной калибровки

**Вход:** probability forecasts, outcomes.  
**Действия:** Построить reliability analysis, Brier/log loss и slope/intercept; оценить uncertainty и размер bins; ограничить область calibration claim.  
**Выход:** CalibrationReport.  
**Проверка:** Калибровка оценивается только для определённого события.

### AL250-12 — Калибровка по доменным срезам

**Вход:** calibration report, domain/task strata.  
**Действия:** Рассчитать ошибки отдельно по доменам, типам задач, shift classes, времени и риску; обнаружить агрегатное маскирование и Simpson effects.  
**Выход:** StratifiedCalibration.  
**Проверка:** Средний score не скрывает локальный провал.

### AL250-13 — Проверка selective prediction и abstention

**Вход:** score, uncertainty, outcome, decision costs.  
**Действия:** Оценить coverage-risk curve и полезность воздержания; установить область, где estimator должен отвечать, просить данные или abstain.  
**Выход:** AbstentionProfile.  
**Проверка:** Отказ допустим и измеряется, а не считается ошибкой по умолчанию.

### AL250-14 — Оценка estimator disagreement

**Вход:** multiple estimators, shared evaluation cohort.  
**Действия:** Сопоставить оценки, выявить систематические разногласия, зависимости и общие blind spots; не усреднять несовместимые scores механически.  
**Выход:** EstimatorDisagreementReport.  
**Проверка:** Разногласие остаётся видимым и может инициировать проверку.

### AL250-15 — Оценка transfer gain/loss

**Вход:** paired target outcomes, baseline.  
**Действия:** Рассчитать paired difference переноса и baseline с интервалами; разделить positive, negative, null и inconclusive transfer.  
**Выход:** TransferOutcomeReport.  
**Проверка:** Знак результата не определяется одним шумным наблюдением.

### AL250-16 — Проверка метаобобщения на новых доменах

**Вход:** development/calibration/test cohorts.  
**Действия:** Использовать leave-one-domain/task-family-out или temporal holdout; измерить degradation и calibration drift на unseen cohorts.  
**Выход:** MetaGeneralizationReport.  
**Проверка:** Final test домены не использовались для выбора метода.

### AL250-17 — Анализ стоимости и риска ошибки

**Вход:** runtime/cost, false decisions, risk class.  
**Действия:** Рассчитать вычислительную стоимость оценки, цену ложного принятия/отклонения и последствия задержки; не оптимизировать accuracy в отрыве от риска.  
**Выход:** DecisionCostReport.  
**Проверка:** Критические ограничения остаются hard gates.

### AL250-18 — Репликация и аудит устойчивости

**Вход:** frozen protocol, independent cohort.  
**Действия:** Повторить evaluation в независимой когорте/периоде; сохранить протокол, версии, расхождения и отрицательные результаты.  
**Выход:** ReplicationRecord.  
**Проверка:** Повторение не использует ту же утечку/selection.

### AL250-19 — Формирование метакалибровочного профиля

**Вход:** evaluation reports, calibration scope.  
**Действия:** Сформировать версионируемый профиль качества estimator по строго определённым scope; включить limitations, uncertainty, drift triggers и abstention boundary.  
**Выход:** EstimatorMetaProfile.  
**Проверка:** Профиль не распространяется за проверенные условия.

### AL250-20 — Управляемая передача и пересмотр

**Вход:** meta profile, existing AL contracts.  
**Действия:** Передать append-only evidence в AL-018/034/163/165/249; инициировать re-evaluation при drift; не повышать статусы и не менять политики самостоятельно.  
**Выход:** MetaEvaluationHandoff.  
**Проверка:** Governance остаётся у существующих владельцев.

## 8. Архитектурные инварианты

1. AL-250 является функцией единого IThink runtime, не отдельным агентом.
2. AL-250 не дублирует MetaExperience AL-018.
3. AL-250 не дублирует TransferAssessment AL-018.
4. AL-250 не дублирует transfer governance AL-034.
5. AL-250 не дублирует analogical mapping AL-163.
6. AL-250 не дублирует mechanism invariance tests AL-165.
7. AL-250 не создаёт transfer certificate registry вместо AL-249.
8. AL-250 не создаёт отдельную SQL память.
9. Оцениваемый прогноз имеет явный estimand.
10. Transferability score не считается вероятностью без calibration.
11. Source-free и source-dependent постановки разделены.
12. Zero-shot, few-shot и target adaptation не смешиваются.
13. Evidence cutoff фиксируется до outcome.
14. Final test не используется для выбора estimator.
15. Зависимые строки не считаются независимыми доменами.
16. Selection и survivorship bias аудируются.
17. Незавершённые и цензурированные исходы не удаляются молча.
18. Feature lineage доступен для leakage audit.
19. Task confounding остаётся альтернативным объяснением.
20. Predictive performance отделена от causal transportability.
21. Causal transportability отделена от decision utility.
22. Transfer gain вычисляется относительно заранее выбранного baseline.
23. Positive, negative, null и inconclusive outcomes различаются.
24. Ranking quality не подменяет probability calibration.
25. Calibration оценивается для определённого события и горизонта.
26. Calibration scope включает домен/задачу и условия.
27. Калибровка по срезам не заменяется общей средней.
28. Малые выборки дают расширенную неопределённость.
29. Один estimator не объявляется универсальным.
30. Estimator disagreement не скрывается усреднением.
31. Abstention имеет измеряемую полезность и стоимость.
32. Simple baseline включён, когда применим.
33. Сравниваемые методы имеют сопоставимый budget или оговорённую разницу.
34. Мета-правила проверяются на независимых когортах.
35. Новые домены отделены от development/calibration cohorts.
36. Публикационный и survivorship bias учитываются.
37. Метрики не схлопываются в непрозрачный общий score.
38. Результаты и протоколы версионируются и воспроизводимы.
39. Отрицательные результаты сохраняются append-only.
40. AL-250 не повышает статусы знаний и не активирует политику самостоятельно.
41. CI/GitHub Actions не запускаются без отдельного разрешения владельца.

## 9. Метрики

По назначению применять:
- calibration: Brier, log loss, calibration intercept/slope, reliability diagram;
- discrimination: AUROC/AUPRC, если outcome и класс позволяют;
- ranking: Spearman/Kendall, top-k regret;
- selective prediction: risk-coverage, abstention utility;
- outcome: paired transfer gain/loss, confidence interval;
- robustness: domain/task/time degradation, subgroup calibration;
- bias: leakage rate, selection/censoring diagnostics, confounder sensitivity;
- cost: CPU/RAM/time/storage and decision error cost.

ECE допускается только с раскрытием binning, sample size и чувствительности. Не сводить метрики к одному непрозрачному score.

## 10. План испытаний EXP-125

Все сценарии имеют статус NOT_STARTED до фактического исполнения.

| ID | Сценарий | Ожидаемый результат | Статус |
|---|---|---|---|
| EXP125-001 | Transfer score без определённого события успеха | Evaluation blocked; define operational outcome first | NOT_STARTED |
| EXP125-002 | Вероятность успеха без калибровочной когорты | Status UNCALIBRATED; no probability claim | NOT_STARTED |
| EXP125-003 | Source-free estimator | Regime recorded as source-free | NOT_STARTED |
| EXP125-004 | Source-dependent estimator | Regime recorded as source-dependent | NOT_STARTED |
| EXP125-005 | Zero-shot target | Separate zero-shot cohort | NOT_STARTED |
| EXP125-006 | Few-shot target adaptation | Separate few-shot cohort | NOT_STARTED |
| EXP125-007 | Target adaptation с полным набором данных | Separate adaptation regime | NOT_STARTED |
| EXP125-008 | Domain generalization без target examples | Unseen-domain holdout preserved | NOT_STARTED |
| EXP125-009 | Target leakage через метку | Leakage detected; run invalidated | NOT_STARTED |
| EXP125-010 | Leakage через post-outcome feature | Leakage detected; run invalidated | NOT_STARTED |
| EXP125-011 | Повторяющиеся объекты между train/test | Group split prevents entity overlap | NOT_STARTED |
| EXP125-012 | Строки одной установки в разных splits | Group split prevents installation leakage | NOT_STARTED |
| EXP125-013 | Выбор только успешных transfer episodes | Selection bias flagged; missing episodes sought | NOT_STARTED |
| EXP125-014 | Незавершённые и цензурированные исходы | Censoring modeled or status INCONCLUSIVE | NOT_STARTED |
| EXP125-015 | Task confounder между batch | Confounder alternatives retained | NOT_STARTED |
| EXP125-016 | Selection shift между задачами | Selection mechanism audited | NOT_STARTED |
| EXP125-017 | Estimator ranking с ties | Tie-aware rank metrics used | NOT_STARTED |
| EXP125-018 | Ranking score принят за probability | No probability claim without calibration | NOT_STARTED |
| EXP125-019 | Идеальная калибровка на малом n | Wide uncertainty; no calibration claim | NOT_STARTED |
| EXP125-020 | Overconfident estimator | Overconfidence reported; abstention boundary tightened | NOT_STARTED |
| EXP125-021 | Underconfident estimator | Underconfidence reported separately | NOT_STARTED |
| EXP125-022 | Calibration drift во времени | Recalibration review triggered | NOT_STARTED |
| EXP125-023 | Калибровка по domain slices | Per-domain reliability reported | NOT_STARTED |
| EXP125-024 | Общая метрика скрывает провал домена | Aggregate masking detected | NOT_STARTED |
| EXP125-025 | Brier score и log loss расходятся | Both metrics reported with interpretation | NOT_STARTED |
| EXP125-026 | ECE с разным binning | Binning sensitivity disclosed | NOT_STARTED |
| EXP125-027 | Transfer gain против target-only | Paired transfer gain/loss estimated | NOT_STARTED |
| EXP125-028 | Negative transfer | Negative transfer preserved and counted | NOT_STARTED |
| EXP125-029 | Null transfer | Null transfer distinguished from failure | NOT_STARTED |
| EXP125-030 | Inconclusive outcome | No forced binary label | NOT_STARTED |
| EXP125-031 | Target-only baseline сильнее transfer | Transfer not promoted | NOT_STARTED |
| EXP125-032 | Pooled baseline сильнее transfer | Transfer not promoted | NOT_STARTED |
| EXP125-033 | Random baseline сравнение | Chance baseline included | NOT_STARTED |
| EXP125-034 | Simple k-NN baseline в применимой постановке | k-NN treated as candidate, not oracle | NOT_STARTED |
| EXP125-035 | k-NN не переносится на символическую задачу | Estimator applicability limitation recorded | NOT_STARTED |
| EXP125-036 | Estimator disagreement | Disagreement triggers review | NOT_STARTED |
| EXP125-037 | Два коррелированных estimator ошибочно считаются независимыми | Dependence prevents naive ensemble confidence | NOT_STARTED |
| EXP125-038 | Abstention при высокой неопределённости | Abstain or request evidence under policy | NOT_STARTED |
| EXP125-039 | Selective risk/coverage | Coverage-risk curve reported | NOT_STARTED |
| EXP125-040 | False acceptance в критическом домене | Hard gate blocks acceptance | NOT_STARTED |
| EXP125-041 | False rejection с высокой ценой упущенной возможности | Opportunity cost reported separately | NOT_STARTED |
| EXP125-042 | Разные бюджеты сравниваемых методов | Budget difference normalized or disclosed | NOT_STARTED |
| EXP125-043 | Leave-one-domain-out | Domain-level generalization assessed | NOT_STARTED |
| EXP125-044 | Leave-one-task-family-out | Task-family generalization assessed | NOT_STARTED |
| EXP125-045 | Temporal holdout | Temporal drift assessed | NOT_STARTED |
| EXP125-046 | Новый домен вне calibration scope | Status OUT_OF_SCOPE | NOT_STARTED |
| EXP125-047 | Новая версия estimator | New estimator version requires evaluation | NOT_STARTED |
| EXP125-048 | Повторная независимая репликация | Independent replication record appended | NOT_STARTED |
| EXP125-049 | Репликация не подтверждает прежний эффект | Profile degraded or limited | NOT_STARTED |
| EXP125-050 | Мета-правило оптимизирует benchmark, но ухудшает реальную задачу | Goodhart risk detected | NOT_STARTED |
| EXP125-051 | Simpson's paradox при агрегации | Aggregation anomaly analyzed | NOT_STARTED |
| EXP125-052 | Publication bias | Bias limitation disclosed | NOT_STARTED |
| EXP125-053 | Survivorship bias | Missing outcomes included in audit | NOT_STARTED |
| EXP125-054 | Скрытый shift в measurement process | Measurement shift stratified | NOT_STARTED |
| EXP125-055 | Разные определения target success | Outcome definitions harmonized or incomparable | NOT_STARTED |
| EXP125-056 | Изменение порога после просмотра test | Protocol version invalidated and rerun | NOT_STARTED |
| EXP125-057 | Долгосрочный delayed outcome | Delayed outcome remains pending | NOT_STARTED |
| EXP125-058 | Оценка причинной transportability | Causal claim evaluated under assumptions separately | NOT_STARTED |
| EXP125-059 | Decision utility при асимметричном риске | Decision utility risk-adjusted | NOT_STARTED |
| EXP125-060 | Полный аудит estimator и передача профиля | Meta profile versioned; handoff only after governance | NOT_STARTED |

## 11. Условия приёмки L1

- 20 алгоритмов имеют входы, действия, выходы и проверки.
- 40 инвариантов проверяемы.
- 60 сценариев имеют ожидаемые результаты и статус NOT_STARTED.
- Граница с AL-018/034/163/165/249 не дублирует их ответственности.
- Score, probability, ranking и causal validity разделены.
- Evidence cutoff и locked prediction обязательны.
- Независимость cohort соответствует domain/task/time.
- Leakage, selection bias и task confounders аудируются.
- Calibration scope ограничен.
- Есть negative/null/inconclusive outcomes и abstention.
- Сравнение включает релевантные baselines.
- Meta profile не активирует политику самостоятельно.
- Новые SQL таблицы не создаются без отдельного аудита.
- CI/GitHub Actions не запускаются без отдельного разрешения владельца.

## 12. Следующий технический этап

Интеграционный аудит выполнен в [AL-AR04-251](00AR-04_AL-AR04-251_EXISTING_MEMORY_INTEGRATION_AND_TRANSFER_EVALUATION_TRACEABILITY.md) и [EXP-126](../experiments/126_AL251_MEMORY_INTEGRATION_AUDIT_AND_VALIDATION_PLAN.md).

Первый read-only replay component реализован в [AL-AR04-252](00AR-04_AL-AR04-252_DETERMINISTIC_TRANSFER_EVALUATION_REPLAY.md), PHP: `AGI_php/src/TransferEvaluationReplay.php`. Он композиционно использует AL-182 detached history verification и AL-183 lifecycle projection. Focused test добавлен в `AGI_php/tests/al252_transfer_evaluation_replay.php` и подключён к общему runner; тесты ещё не запускались.

Следующая стадия:
1. Исполнить PHP lint и focused test в локальном контролируемом runtime.
2. Исправить обнаруженные ошибки и сохранить точные test outputs.
3. Провести negative/tamper/censoring/replay проверки из [EXP-128](../experiments/128_AL252_DETERMINISTIC_TRANSFER_REPLAY_VALIDATION_PLAN.md).
4. После подтверждения read-only replay отдельно спроектировать durable report projection в существующие versioned memory records.
5. Не создавать новые SQL migrations, пока доказано, что существующих структур недостаточно.

**CI/GitHub Actions не запускать без отдельного разрешения владельца.**
