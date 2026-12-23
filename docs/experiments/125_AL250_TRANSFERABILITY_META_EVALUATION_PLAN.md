# EXP-125 — Валидация AL-AR04-250: метаоценка переносимости

**Статус:** план; все сценарии NOT_STARTED.  
**Спецификация:** [AL-AR04-250](../architecture/00AR-04_AL-AR04-250_TRANSFERABILITY_ESTIMATOR_META_EVALUATION_AND_CALIBRATION.md).  
**Научная основа:** [Research 21](../sources/21_TRANSFERABILITY_ESTIMATION_META_CALIBRATION_AND_NEGATIVE_TRANSFER.md).

## 1. Цель

Проверить, насколько transferability estimators предсказывают реальные исходы переноса, калиброваны ли их вероятности, устойчивы ли они к domain/task/time shift и способны ли корректно воздерживаться при недостатке свидетельств.

## 2. Протокол

- До теста зафиксировать estimand, event definition, baseline, estimator version и evidence cutoff.
- Разделить development/calibration/final-test по независимым доменам, семействам задач или времени.
- Не считать зависимые строки независимыми эпизодами.
- Сохранить negative, null, censored и inconclusive outcomes.
- Прогнозы зафиксировать до раскрытия исхода.
- Сравнить с target-only, no-transfer, random и простыми применимыми baselines.
- Раздельно измерять ranking, calibration, discrimination, selective risk, causal validity и decision utility.
- Не проводить внешние/физические вмешательства без отдельной авторизации.
- Не запускать GitHub Actions/CI без отдельного разрешения владельца.

## 3. Реестр сценариев

| ID | Сценарий | Ожидаемый результат | Статус |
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

## 4. Execution record

Сохранять:
- scenario_id;
- estimator/version/config;
- evaluation regime and estimand;
- source/target task/domain refs;
- evidence cutoff and prediction timestamp;
- cohort manifests and split unit;
- feature lineage/leakage audit;
- locked score/rank/probability and uncertainty;
- outcome definition/horizon and censoring;
- target outcomes and baseline outcomes;
- transfer gain/loss with uncertainty;
- calibration/ranking/discrimination/abstention metrics;
- domain/task/time subgroup reports;
- selection/confounder audit;
- resource and decision costs;
- deviations, failures and negative results;
- reviewer, scope and handoff event.

## 5. Итоговый отчёт

Публиковать:
- calibration by scope and subgroup;
- rank quality and top-k regret;
- false acceptance/false rejection;
- negative/null/inconclusive transfer detection;
- OOD and temporal degradation;
- leakage/selection/confounder incidents;
- estimator disagreement;
- abstention coverage-risk;
- comparison to baselines;
- independent replication;
- computational and decision costs;
- limitations and domains where estimator is uncalibrated.

До фактического исполнения статус остаётся NOT_STARTED/PARTIAL.
