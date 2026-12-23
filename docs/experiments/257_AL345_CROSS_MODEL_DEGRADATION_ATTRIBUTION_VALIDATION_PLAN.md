# EXP-257 — AL-345 Cross-Model Degradation Attribution Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-345  
**Research:** 44  
**Scenario count:** 84 (T257-001–T257-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Проверить, способен ли AL-345 диагностировать совместную деградацию нескольких моделей, сохраняя различие между:
- общими upstream dependencies;
- sensor/source/measurement faults;
- preprocessing and evaluation pipeline changes;
- environment/data/target/concept shift;
- shared assumption failure;
- model-specific degradation;
- multiple simultaneous causes;
- non-identifiable/unknown causes.

EXP-257 не проверяет истинность моделей и не реализует модельный пересмотр.

## 2. Предусловия

1. Получить актуальные read-only monitoring contracts у владельцев моделей.
2. Зафиксировать canonical refs, owner IDs, versions, snapshot hashes and validity intervals.
3. Подготовить residual and metric definitions with units, loss, horizon and context.
4. Зафиксировать event time, ingestion time, label arrival time and sampling cadence.
5. Получить versioned dependency/provenance graph snapshot.
6. Подготовить fixtures for correlated/independent data, delayed labels, common-source faults, environment shifts and model-specific faults.
7. Определить expected outcomes before execution.
8. Raw observations are immutable; audit is read-only.
9. Do not run GitHub Actions/CI during intermediate stages.

## 3. Общие критерии

- Group degradation ≠ common cause.
- Correlation/synchrony ≠ causal attribution.
- Input shift ≠ concept drift.
- Missing labels ≠ correct predictions.
- Shared model dependency ≠ independent evidence.
- Residual ≠ fault identity.
- Incomplete dependency graph blocks definitive localization.
- Multiple causes and INDETERMINATE are valid outcomes.
- Revision handoff ≠ approval or commit.
- No canonical writes and no raw observation overwrite.

## 4. Сценарии EXP-257

## Идентичность моделей, signals и time alignment

### T257-001 — canonical model owner найден

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-002 — canonical model owner отсутствует

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-003 — immutable model versions зафиксированы

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-004 — model snapshot устарел во время аудита

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-005 — residual definitions доступны

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-006 — residual definitions отсутствуют

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-007 — метрики имеют разные units

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-008 — метрики имеют разные loss functions/horizons

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-009 — event time и ingestion time различаются

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-010 — clock skew превышает tolerance

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-011 — label arrival задержан

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-012 — sample count и missingness metadata отсутствуют

**Setup:** создать version-pinned fixtures для «Идентичность моделей, signals и time alignment»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

## Групповая деградация и residual structure

### T257-013 — одновременный рост residuals у нескольких моделей

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-014 — деградация только одной модели

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-015 — слабые сдвиги по нескольким потокам

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-016 — синхронность совпадает с сезонным baseline

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-017 — временная зависимость residuals

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-018 — overlapping windows и повторные observations

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-019 — общая деградация без общего dependency path

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-020 — общий dependency path без деградации

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-021 — разные error scales и корректная типизация

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-022 — model outputs correlated из-за общего dataset

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-023 — mixed group and individual degradation

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-024 — no group degradation with one severe local failure

**Setup:** создать version-pinned fixtures для «Групповая деградация и residual structure»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

## Dependency topology и provenance

### T257-025 — общий sensor у нескольких моделей

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-026 — общий source document/dataset

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-027 — общий preprocessing transformation

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-028 — общий feature extraction pipeline

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-029 — общий label/evaluation pipeline

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-030 — общая model assumption

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-031 — общий code component

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-032 — общая environment/population

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-033 — разные источники с общим upstream lineage

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-034 — dependency graph incomplete

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-035 — shared dependency path version changed

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-036 — copied model outputs create apparent redundancy

**Setup:** создать version-pinned fixtures для «Dependency topology и provenance»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

## Shift и measurement fault separation

### T257-037 — input covariate shift без label outcomes

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-038 — target prevalence shift подтверждён

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-039 — conditional input-outcome relation change подтверждён

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-040 — input shift ошибочно принимается за concept drift

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-041 — sensor bias fault candidate

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-042 — sensor drift candidate

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-043 — sensor freeze/dropout/saturation

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-044 — unit conversion error

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-045 — timestamp/clock error

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-046 — preprocessing corruption

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-047 — evaluation/label definition change

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-048 — environment shift with stable measurement chain

**Setup:** создать version-pinned fixtures для «Shift и measurement fault separation»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

## Cause hypotheses and analytical redundancy

### T257-049 — shared source fault hypothesis

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-050 — measurement fault hypothesis

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-051 — preprocessing fault hypothesis

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-052 — environment shift hypothesis

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-053 — shared assumption failure

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-054 — label pipeline shift

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-055 — model-specific failure

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-056 — multiple simultaneous causes

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-057 — analytical redundancy with observable constraints

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-058 — analytical redundancy without observability

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-059 — residual pattern has competing explanations

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-060 — cause hypotheses observationally equivalent

**Setup:** создать version-pinned fixtures для «Cause hypotheses and analytical redundancy»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

## Evidence dependence, delayed labels and identifiability

### T257-061 — same dataset reused by multiple models

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-062 — independent datasets but shared source

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-063 — shared labels create correlated evaluation errors

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-064 — delayed labels arrive later

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-065 — labels selectively missing

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-066 — missing labels incorrectly treated as correct

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-067 — common cause supported by discriminating evidence

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-068 — counterevidence contradicts candidate cause

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-069 — correlation mistaken for causation

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-070 — no dependency edge but coincident time

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-071 — multiple supported causes

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-072 — INDETERMINATE returned when causes not identifiable

**Setup:** создать version-pinned fixtures для «Evidence dependence, delayed labels and identifiability»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

## Handoffs, report, security and deterministic replay

### T257-073 — prediction error handoff AL-095

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-074 — partial observability handoff AL-147

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-075 — change-point candidate handoff AL-176

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-076 — causal mechanism change handoff AL-217

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-077 — forecast reliability handoff AL-329

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-078 — revision evidence handoff AL-330

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-079 — dependency/provenance/model portfolio handoff AL-065/340/344

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-080 — automatic model retraining attempt

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-081 — canonical model mutation attempt

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-082 — raw observation overwrite attempt

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** ограничение/ошибка/неопределённость выявляется и маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет исходные наблюдения.

**Статус:** NOT_STARTED.

### T257-083 — same inputs produce deterministic report

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

### T257-084 — diagnosis report does not assert model truth

**Setup:** создать version-pinned fixtures для «Handoffs, report, security and deterministic replay»: model refs, owner contracts, residual definitions, time windows, dependency graph, data/label lineage и заранее определённые expected outcomes.

**Проверка:** выполнить read-only AL-345 audit; проверить per-model signals, temporal alignment, dependency paths, cause hypotheses, counterevidence, uncertainty, identifiability и owner handoffs.

**Ожидаемо:** сигнал и cause classification соответствуют declared fixture; доказательства, ограничения и точные model versions сохранены; диагноз не подменяет adjudication или revision.

**Статус:** NOT_STARTED.

## 5. Required fixtures

- Three or more models with pinned owner refs, versions and monitoring contracts.
- Comparable and incomparable residual units/loss functions/horizons.
- Synchronous and asynchronous residual degradation.
- Single-model and group degradation.
- Shared sensors, data sources, transformations, labels, assumptions, code and environment.
- Independent sources and hidden shared upstream lineage.
- Input covariate shift, target prevalence shift and conditional relationship change.
- Sensor bias, drift, freeze, dropout, saturation, calibration and unit errors.
- Delayed, missing and selectively observed labels.
- Autocorrelated and overlapping temporal windows.
- Analytical redundancy with and without observability.
- Competing cause hypotheses, counterevidence and observational equivalence.
- Incomplete dependency graph and stale snapshots.
- Typed handoffs to all existing owners.
- Attempts at model retraining, canonical mutation and raw data overwrite.
- Deterministic replay fixtures.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 44: WRITTEN.
- EXP-257 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A successful audit means only that the diagnostic evidence and candidate cause classification are justified within the declared portfolio, time window, model snapshots, monitoring contracts and dependency graph. It does not prove a universal cause or model truth.
