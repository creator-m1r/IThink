# AL-AR04-252 — Детерминированное воспроизведение оценки переносимости

**Версия:** 1.0.0  
**Дата:** 2026-12-22  
**Статус:** L1 — первый PHP read-only vertical slice добавлен; runtime tests NOT RUN.

## 1. Назначение и границы

AL-252 связывает три уже существующих компонента:
- AL-182 `ExperimentEventLedger` — проверка detached hash-chained event history;
- AL-183 `ExperimentalStateProjector` — проверка последовательности и жизненного цикла эксперимента;
- AL-250 — предметная семантика transfer estimator evaluation.

AL-252 не реализует второй event ledger, второй lifecycle projector или общий replay engine. Его ответственность — проверить AL-250 payload и восстановить transfer-specific evaluation report из проверенной истории.

**Фактический PHP компонент:** `AGI_php/src/TransferEvaluationReplay.php`.  
**Фокусный тест:** `AGI_php/tests/al252_transfer_evaluation_replay.php`.  
**Тест-раннер:** тест включён в `AGI_php/tests/run.php`, но не запускался.

## 2. Входной контракт

`TransferEvaluationReplay::replay(array $events, string $expectedHeadHash): array`

Вход — detached export AL-182, а не произвольный JSON. События должны пройти `ExperimentEventLedger::verifyExportedHistory`; после этого нормализуются к объектам и передаются в `ExperimentalStateProjector::project`.

### 2.1. Frozen evaluation envelope

В payload события `PROTOCOL_FROZEN` поле `al250_transfer_evaluation` содержит:
- `schema_id = ithink.al250.transfer-evaluation`;
- `schema_version = 1.0.0`;
- `evaluation_id`;
- точные versioned refs: `estimator_ref`, `source_domain_ref`, `target_domain_ref`, `baseline_ref`;
- `estimand`, `outcome_definition`;
- `predicted_success_probability` в [0,1];
- `metric_direction`: HIGHER_IS_BETTER / LOWER_IS_BETTER;
- `null_effect_tolerance` — конечное неотрицательное число.

Спецификация и вероятность фиксируются в PROTOCOL_FROZEN до анализа и исхода. В L1 vertical slice ranking-only score не поддерживается как вероятность; для него нужен отдельный estimand/metric contract, а не приведение к [0,1].

### 2.2. Outcome envelope

В payload `RESULT_CLASSIFIED` поле `al250_transfer_outcome` содержит:
- `evaluation_id`;
- `outcome_status`: OBSERVED / CENSORED / NON_COMPARABLE;
- при OBSERVED: boolean `target_success`, finite numeric `target_metric`, finite numeric `baseline_metric`;
- при CENSORED/NON_COMPARABLE: обязательная причина `reason`.

Outcome ID должен совпасть с frozen evaluation ID. Analysis и result должны относиться к одному run; AL-183 дополнительно проверяет, что результат ссылается на ранее зарегистрированный analysis event того же run.

## 3. Последовательность обработки

1. AL-182 detached history verification.
2. Безопасная нормализация событий.
3. AL-183 lifecycle projection с source head hash.
4. Поиск ровно одного PROTOCOL_FROZEN, ANALYSIS_EXECUTED и RESULT_CLASSIFIED.
5. Проверка AL-250 schema/version, estimator/domain/baseline refs и estimand.
6. Проверка probability, direction и null tolerance.
7. Проверка evaluation/run/analysis lineage.
8. Проверка prospective event order.
9. Обработка OBSERVED/CENSORED/NON_COMPARABLE без принудительного бинарного заполнения.
10. Для OBSERVED — per-case Brier loss и direction-adjusted paired target-vs-baseline difference.
11. Классификация POSITIVE / NEGATIVE / NULL_WITHIN_DECLARED_TOLERANCE.
12. Формирование canonical report и SHA-256 digest.

## 4. Интерпретация метрик

Для binary target (y \in \{0,1\}) и предварительной вероятности (p \in [0,1]):

\[
Brier_{case}=(p-y)^2
\]

Это loss одного случая. Один случай не позволяет утверждать, что estimator calibrated.

Для target metric (m_t), baseline (m_b):

\[
Gain=\begin{cases}
m_t-m_b,& HIGHER\_IS\_BETTER\\
m_b-m_t,& LOWER\_IS\_BETTER
\end{cases}
\]

- POSITIVE: Gain > tolerance;
- NEGATIVE: Gain < -tolerance;
- NULL_WITHIN_DECLARED_TOLERANCE: иначе.

L1 не вычисляет confidence intervals, population calibration, domain generalization, causal identification или decision utility. Эти оценки требуют когорты, дизайна выборки, неопределённости и AL-250 higher-level workflow.

## 5. Выходной контракт

Report содержит:
- source experiment ID, event count, expected head hash;
- exact refs на frozen protocol, analysis и outcome events;
- estimator/source-domain/target-domain refs и estimand;
- outcome status;
- metrics (или null для censored/non-comparable);
- AL-183 lifecycle projection summary;
- claims and limitations;
- canonical report SHA-256.

Claims намеренно ограничены:
- hash chain verified — true только после AL-182;
- lifecycle valid — true только после AL-183;
- measurement truth/source authenticity/scientific validity/causal transportability/calibration — false;
- meta profile written/knowledge promoted/execution authorized — false.

## 6. Алгоритмы AL-252

### AL252-01 — Приём detached history

**Вход:** Ordered AL-182 events and expected head.  
**Действия:** Accept only ordered list of event objects/associative records; no DB writes or implicit current-head lookup.  
**Выход:** DetachedEventInput.  
**Проверка:** Input is a finite ordered sequence.

### AL252-02 — Проверка формата события

**Вход:** AL-182 event schema.  
**Действия:** Delegate hash, identity, sequence, allowed event type, canonical JSON and head checks to ExperimentEventLedger::verifyExportedHistory.  
**Выход:** IntegrityReport.  
**Проверка:** Only AL182_EXPORTED_HISTORY_VERIFIED proceeds.

### AL252-03 — Нормализация представления

**Вход:** Verified events.  
**Действия:** Convert associative event arrays to stdClass while preserving list order and JSON types; reject malformed shapes.  
**Выход:** NormalizedEvents.  
**Проверка:** Normalization does not change canonical event content.

### AL252-04 — Проекция жизненного цикла

**Вход:** Normalized events and head hash.  
**Действия:** Delegate state transitions to ExperimentalStateProjector; do not implement a second lifecycle state machine.  
**Выход:** LifecycleProjection.  
**Проверка:** Only AL183_STATE_VALID proceeds.

### AL252-05 — Поиск transfer evaluation envelope

**Вход:** PROTOCOL_FROZEN payload.  
**Действия:** Find exactly one preregistered AL250 transfer evaluation spec attached to frozen protocol event.  
**Выход:** FrozenTransferSpec.  
**Проверка:** Prediction parameters are fixed before analysis and result.

### AL252-06 — Проверка версии transfer schema

**Вход:** AL250 schema_id/version.  
**Действия:** Require exact supported schema ID and version; unknown versions return explicit unsupported status.  
**Выход:** SchemaDecision.  
**Проверка:** No silent forward/backward compatibility.

### AL252-07 — Проверка estimator identity

**Вход:** estimator_ref.  
**Действия:** Require exact non-empty versioned estimator reference.  
**Выход:** EstimatorVersionRef.  
**Проверка:** No latest-version substitution.

### AL252-08 — Проверка domain lineage

**Вход:** source_domain_ref/target_domain_ref.  
**Действия:** Require exact versioned source and target domains; retain their distinction.  
**Выход:** DomainPair.  
**Проверка:** Source and target are not collapsed.

### AL252-09 — Проверка baseline lineage

**Вход:** baseline_ref.  
**Действия:** Require exact versioned target-only or other predeclared baseline identity.  
**Выход:** BaselineRef.  
**Проверка:** No post-outcome baseline selection.

### AL252-10 — Проверка estimand

**Вход:** estimand/outcome_definition.  
**Действия:** Require explicit operational event and estimand; do not infer success from vague scores.  
**Выход:** EstimandContract.  
**Проверка:** Outcome semantics are explicit.

### AL252-11 — Проверка probability

**Вход:** predicted_success_probability.  
**Действия:** Accept only finite numeric probability in [0,1]; reject rank/score values masquerading as probability.  
**Выход:** LockedProbability.  
**Проверка:** Range and numeric type are verified.

### AL252-12 — Проверка paired metric direction

**Вход:** metric_direction/null_effect_tolerance.  
**Действия:** Require declared HIGHER_IS_BETTER or LOWER_IS_BETTER and non-negative finite null tolerance.  
**Выход:** MetricComparisonContract.  
**Проверка:** Direction and practical-null band are preregistered.

### AL252-13 — Поиск результата

**Вход:** RESULT_CLASSIFIED payload.  
**Действия:** Find exactly one result classification with AL250 outcome envelope; preserve classification and limitations.  
**Выход:** TransferOutcome.  
**Проверка:** Missing or duplicate results block scoring.

### AL252-14 — Проверка связности

**Вход:** evaluation_id/run_id/analysis_event_id.  
**Действия:** Require matching evaluation ID and run ID; analysis and outcome must be linked by AL183 event references.  
**Выход:** EvaluationLineage.  
**Проверка:** No cross-run or cross-evaluation outcome joins.

### AL252-15 — Проверка порядка

**Вход:** protocol/analysis/result sequence.  
**Действия:** Require frozen protocol before analysis and analysis before result; use ledger sequence, not wall-clock guesswork.  
**Выход:** ProspectiveOrderDecision.  
**Проверка:** No retrospective prediction enters prospective replay.

### AL252-16 — Классификация цензурирования

**Вход:** OBSERVED/CENSORED/NON_COMPARABLE.  
**Действия:** Keep censored and non-comparable outcomes as incomplete; never coerce missing outcome to zero.  
**Выход:** OutcomeAvailability.  
**Проверка:** Only OBSERVED is scored.

### AL252-17 — Детерминированный расчёт

**Вход:** Probability, binary target, target and baseline metrics.  
**Действия:** Compute per-case Brier loss and direction-adjusted paired metric gain; classify POSITIVE/NEGATIVE/NULL using preregistered tolerance.  
**Выход:** CaseMetrics.  
**Проверка:** Single-case loss is not a calibration estimate.

### AL252-18 — Сборка отчёта

**Вход:** Integrity, lifecycle, lineage, spec and metrics.  
**Действия:** Build canonical report with source event IDs, hashes, versions, claims and limitations; digest canonical JSON.  
**Выход:** TransferReplayReport.  
**Проверка:** Identical verified input yields identical report digest.

## 7. Архитектурные инварианты

1. AL-252 is a specialization/composition of existing AL-182, AL-183 and AL-250, not a second event ledger.
2. AL-252 does not duplicate AL-183 lifecycle transitions.
3. AL-252 does not duplicate AL-186 replay-plan or reproducibility comparators.
4. AL-252 does not write SQL memory or event history.
5. No new SQL migration is introduced.
6. AL-182 remains the canonical event chronology.
7. AL-182 exported-history verification must pass before projection.
8. AL-183 lifecycle projection must pass before AL-250 scoring.
9. Hash-chain integrity is not source authenticity.
10. Hash-chain integrity is not scientific validity.
11. Event arrays are normalized without changing canonical content.
12. Unknown AL-182 event formats are rejected by the owning verifier.
13. Unknown AL-250 schema versions are rejected explicitly.
14. Exactly one AL250 transfer spec is accepted per evaluation run.
15. Transfer spec is stored in PROTOCOL_FROZEN event payload.
16. Estimator prediction is fixed before analysis and outcome.
17. Estimator reference is exact and versioned.
18. Source and target domain references remain distinct and versioned.
19. Baseline identity is preregistered and versioned.
20. Estimand and operational outcome definition are mandatory.
21. Probability values must be finite and within [0,1].
22. Ranking scores are never interpreted as probabilities.
23. Metric direction is preregistered.
24. Null-effect tolerance is finite and non-negative.
25. Exactly one primary analysis event is accepted for the vertical slice.
26. Exactly one result classification is accepted for the vertical slice.
27. Analysis and result must belong to the same run.
28. Outcome evaluation_id must equal the frozen evaluation_id.
29. Event sequence, not wall-clock ordering, governs prospective replay.
30. Retrospective forecasts are not accepted as prospective predictions.
31. CENSORED outcomes do not become zero.
32. NON_COMPARABLE outcomes are not scored.
33. Only OBSERVED outcomes receive per-case Brier loss.
34. One Brier loss is not a calibration estimate.
35. Transfer gain is computed against a predeclared baseline.
36. Metric direction is applied explicitly to paired difference.
37. Positive, negative and null transfer remain separate classes.
38. Null tolerance is not inferred after seeing the outcome.
39. Report includes source head hash and exact event references.
40. Report digest uses canonical JSON and is deterministic.
41. Replay does not authenticate external measurements.
42. Replay does not promote hypotheses, profiles or policies.
43. Replay does not authorize or execute experiments.
44. AL-252 remains a read-only projection until a separately reviewed writer stage.
45. PHP test cases are added but are not claimed executed until run in runtime.
46. GitHub Actions/CI are not run without explicit owner approval.

## 8. Реализованные файлы

| Файл | Назначение |
|---|---|
| `AGI_php/src/TransferEvaluationReplay.php` | Read-only AL-252 replay engine |
| `AGI_php/tests/al252_transfer_evaluation_replay.php` | Detached synthetic chain, deterministic digest, tampering, censoring, invalid probability, lifecycle failure, LOWER_IS_BETTER, negative/null transfer, invalid outcome, schema version, run mismatch; 29 assertions authored; includes AL-254 binding and portable AL-185 package verification |
| `AGI_php/tests/run.php` | Фокусный тест подключён к общему runner |
| `AGI_php/README.md` | Описание компонента и команда запуска |

Не создавались SQL migrations, новые таблицы, отдельная память, event types или writer. AL-182 remains source chronology; AL-183 remains lifecycle authority.

## 9. Условия приёмки

- Invalid chain blocks replay before projection.
- Invalid lifecycle blocks transfer scoring.
- Prediction comes from frozen protocol event before outcome.
- Exact versioned refs and explicit estimand are mandatory.
- Probability is finite and bounded.
- Censored/non-comparable outcomes remain unscored.
- Same input produces identical report digest.
- Single-case Brier loss is not called calibration.
- No SQL writes, event append, memory mutation or knowledge promotion.
- Focused test and complete suite pass on an authorized local runtime before status changes.
- CI/GitHub Actions remain disabled absent explicit owner authorization.

Independent source and reproducibility audit is documented in [AL-AR04-253](00AR-04_AL-AR04-253_INDEPENDENT_REPLAY_REPRODUCIBILITY_AUDIT.md) and [EXP-129](../experiments/129_AL253_REPLAY_REPRODUCIBILITY_VALIDATION_PLAN.md). AL-254 now binds this report to the existing AL-185 BagIt/RO-Crate package and AL-186 reproduction evidence; see [AL-AR04-254](00AR-04_AL-AR04-254_PORTABLE_EXPERIMENT_REPLAY_PACKAGE.md) and [EXP-130](../experiments/130_AL254_PORTABLE_REPLAY_PACKAGE_VALIDATION_PLAN.md).

## 10. Реальный статус

- PHP implementation committed: YES.
- Focused tests added: YES.
- Test runner registration: YES.
- PHP syntax check: NOT RUN.
- Focused test: NOT RUN.
- Full suite: NOT RUN.
- Database writes: NONE.
- SQL migrations: NONE.
- GitHub Actions/CI: NOT RUN.

Следующий этап — runtime execution in a controlled local environment, resolve any failures, then integrate report artifacts into existing memory versioning only after a separate review.
