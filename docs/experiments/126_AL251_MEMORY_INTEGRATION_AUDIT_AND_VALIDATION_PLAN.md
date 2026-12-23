# EXP-126 — Аудит интеграции AL-250 с SQL Memory Core и AL-182

**Дата:** 2026-12-22  
**Статус:** READ-ONLY REPOSITORY AUDIT COMPLETED; runtime integration NOT IMPLEMENTED.  
**Связанный документ:** [AL-AR04-251](../architecture/00AR-04_AL-AR04-251_EXISTING_MEMORY_INTEGRATION_AND_TRANSFER_EVALUATION_TRACEABILITY.md).

## 1. Цель и границы

Проверить, какие реальные SQL/PHP структуры уже могут хранить transfer estimator predictions, outcomes, evaluation reports and reliability profiles. Аудит выполнен чтением default branch GitHub. Никакие файлы приложения, базы данных или миграции не изменялись. GitHub Actions/CI не запускались.

## 2. Проверенные файлы и fingerprints

| Файл | SHA (blob) | Факт |
|---|---|---|
| `database/schema/001_memory_core.sql` | `34614e68a61c66c88b960f815bd5ac0456e7da5b` | Memory records, versions, sources, evidence, episodes, observations, hypotheses, events, relations; append-only triggers |
| `database/schema/007_hypothesis_evidence_memory.sql` | `92d788225b8855a54519346a1cc3c79ea69ece67` | Versioned hypotheses, immutable evidence, source independence group, typed links |
| `database/schema/009_experiment_event_ledger.sql` | `949f52f8cccec3e603a2d0c176aa3b646115d24a` | AL-182 event heads and immutable hash-chained events |
| `AGI_php/src/ExperimentEventLedger.php` | `6f5ecbbb97d74f6d8a2fc8a2431926f56d91f6c3` | Allowed event types, CAS append, canonical hash, integrity verification |
| `AGI_php/src/ForecastLedger.php` | `efe1783336af180de5dee05d743cb9832e43f7cd` | In-memory prospective forecast registration, outcome matching, censoring and MAE calibration |
| `docs/architecture/00AR-04_AL-AR04-018_META_LEARNING_OF_INQUIRY_STRATEGIES.md` | `783d45c8c3f40c5acbf0be9feb32a6bd38b78468` | MetaExperience, TransferAssessment and strategy meta-learning contracts |
| `docs/architecture/00AR-04_AL-AR04-034_CONTINUAL_LEARNING_GOVERNANCE_MODEL_UPDATE_VALIDATION_KNOWLEDGE_TRANSFER_CONTROL.md` | `b14d91dff3970e4420b2a7c59ce847390813b005` | TransferReport, negative transfer, target baseline and update governance |
| `docs/architecture/00AR-04_AL-AR04-163_STRUCTURAL_ANALOGY_CAUSAL_MAPPING_AND_GOVERNED_CROSS_DOMAIN_TRANSFER.md` | `c4598064e147300541b2e681a5ccf344ba1ba898` | TransferValidationRecord and prospective validation |
| `docs/architecture/00AR-04_AL-AR04-165_CAUSAL_MECHANISM_MODULARITY_AUTONOMY_AND_ENVIRONMENTAL_INVARIANCE.md` | `(read from default branch during audit)` | HeldOutEnvironmentValidation and environment-level holdout |
| `docs/architecture/00AR-04_AL-AR04-249_CAUSAL_MECHANISM_TRANSFER_AND_TRANSPORTABILITY_GOVERNANCE.md` | `41c31f17d73515806ac5c548636bb9efab697ca5` | Logical Transfer Certificate |
| `docs/architecture/00AR-04_AL-AR04-250_TRANSFERABILITY_ESTIMATOR_META_EVALUATION_AND_CALIBRATION.md` | `4cd914ca4a2a79525f6a73442ec1eb36840a25f1` | TransferEstimatorEvaluation and meta-profile contract |

## 3. Confirmed findings

### F-01 — Existing versioned memory is sufficient for profile snapshots

`memory_records` stores logical record identity and current version pointer; `memory_record_versions` stores immutable content snapshots. This can represent versioned EstimatorMetaProfile and Transfer Certificate without a new table.

### F-02 — Existing source/evidence model is sufficient for lineage

`memory_sources`, `memory_record_sources`, `memory_evidence` preserve source identity and evidence attached to records. The hypothesis-specific layer adds source independence group and exact hypothesis-version links.

### F-03 — Existing experiment ledger is suitable for the primary evaluation chronology

AL-182 event rows are immutable and hash chained; append requires the observed head hash. Existing event types can express registration, protocol freeze, analysis, result classification, review, correction, replication and withdrawal. AL-250 payload schema can be carried inside the existing event payload without changing the SQL schema or enum for the first implementation.

### F-04 — ForecastLedger is not durable

`ForecastLedger` owns process-local arrays `records`, `evaluations` and `prospective`. Restart loses its state unless a caller separately persists it. AL-250 must use AL-182 for durable prospective predictions and outcomes. AL-85 matching/censoring principles are reusable, not its storage.

### F-05 — Transfer objects have mixed implementation maturity

AL-018/034/163/165/249 define useful logical entities and report contracts. The audit did not establish that each named object exists as a dedicated SQL table or PHP class. Integration must use exact refs and existing artifact/record mechanisms, not infer implementation from document names.

### F-06 — Integrity is not authenticity or scientific validity

AL-182 documentation and code explicitly limit hash-chain guarantees. A valid chain detects certain internal modifications against a trusted head; it does not prove measurement truth, source authenticity, completeness, correct causal attribution, or independence of evidence.

## 4. Canonical integration map

| AL-250 concept | Canonical existing owner | Storage / linkage |
|---|---|---|
| Source inquiry episode | AL-018 | Existing episode and source refs |
| MetaExperience | AL-018 | Existing experience/outcome lineage; do not clone |
| TransferAssessment | AL-018 | Existing transfer assessment ref |
| TransferReport | AL-034 | Versioned artifact/report ref |
| TransferValidationRecord | AL-163 | Validation artifact + event refs |
| HeldOutEnvironmentValidation | AL-165 | Environment-level holdout artifact + cohort manifest |
| Transfer Certificate | AL-249 | memory_records + memory_record_versions + evidence links |
| Locked estimator prediction | AL-182 | ANALYSIS_EXECUTED payload after PROTOCOL_FROZEN |
| Target outcome | AL-182 | RESULT_CLASSIFIED payload and independent evidence ref |
| Calibration/ranking report | AL-250 | Derived artifact with event lineage |
| EstimatorMetaProfile | AL-250 | Versioned memory record snapshot, evidence-backed |
| Reliability hypothesis | Existing hypothesis store | memory_hypothesis_versions + evidence + typed links |

## 5. Recommended AL-182 event sequence

1. EXPERIMENT_REGISTERED — evaluation run identity and versioned references.
2. PROTOCOL_FROZEN — estimand, event definition, baseline, cohort split, evidence cutoff and estimator version.
3. ANALYSIS_EXECUTED — locked prediction with score/rank/probability, uncertainty and feature lineage.
4. RESULT_CLASSIFIED — target outcome, baseline outcome, comparability/censoring and transfer gain/loss.
5. ANALYSIS_EXECUTED — derived calibration/ranking/selective-risk metrics with implementation version.
6. REVIEW_DECISION_RECORDED — review status only; no automatic policy activation.
7. CORRECTION_APPENDED — append correction, never rewrite original event.
8. REPLICATION_LINKED — link independent replication.
9. DATA_WITHDRAWAL_RECORDED — retain withdrawal history.

No new event enum is required for L1. Event payload must contain `payload_schema=AL250` and `payload_version`.

## 6. Risks and open questions

- Exact runtime serialization of AL-018 TransferAssessment/MetaExperience requires code-level discovery.
- Need verify how artifacts are materialized and referenced by AL-182 callers.
- Need define stable mapping from evaluation_id to experiment_id.
- Need define whether all transfer estimates are experiment runs or whether deterministic offline evaluations use a separate existing event pattern.
- Need avoid duplicating full AL-182 payloads into memory_events.
- Need test append concurrency, replay, correction and export integrity.
- Need external signed checkpoint/backup strategy if stronger tamper evidence is required.
- Need cohort independence metadata and source independence group consistency.
- Need ensure privacy and data minimization in payloads.

## 7. Next implementation slice

1. Read-only adapter: fetch existing AL-182 events and relevant memory records.
2. Deterministic replay: reconstruct prediction/outcome/report from one synthetic evaluation event stream.
3. Typed AL250 payload validator, no schema migration.
4. Append-only writer using existing ExperimentEventLedger.
5. Idempotency, stale-head, correction, censored outcome and non-comparable tests.
6. Profile projection into existing memory_records/versions after explicit schema mapping.
7. No CI until owner authorizes a full validation batch.

## 8. Execution state

- Repository read audit: COMPLETED.
- New SQL migration: NOT CREATED.
- Runtime code changes: NOT MADE.
- DB mutation: NOT PERFORMED.
- Unit/integration tests: NOT RUN.
- GitHub Actions/CI: NOT RUN.
