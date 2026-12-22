# EXP-130 — Проверка интеграции AL-254 с AL-185 и AL-186

**Статус:** 60 сценариев NOT_STARTED.  
**Испытуемые компоненты:** `TransferEvaluationEvidenceBinder`, `ResearchObjectPackager`, `TransferEvaluationReplay`, `ReproducibilityEvidenceVerifier`.

## Цель

Подтвердить, что AL-254 не дублирует package/reproducibility frameworks, а связывает их без потери исходных данных и без повышения статусов доказательств.

## Сценарии

| ID | Сценарий | Ожидаемый результат | Статус |
| EXP130-001 | Same valid event history for AL-252 and AL-186 | Binding accepted | NOT_STARTED |
| EXP130-002 | Different event order in AL-186 bundle | Binding rejected | NOT_STARTED |
| EXP130-003 | Different AL-182 head | Binding rejected | NOT_STARTED |
| EXP130-004 | Tampered event payload | AL-182 rejects | NOT_STARTED |
| EXP130-005 | AL-252 replay fails | No supplement | NOT_STARTED |
| EXP130-006 | AL-252 outcome censored | Incomplete transfer status preserved | NOT_STARTED |
| EXP130-007 | AL-186 bundle complete and reproduced | Separate positive AL-186 status preserved | NOT_STARTED |
| EXP130-008 | AL-186 bundle incomplete | AL254_EVIDENCE_BINDING_INCOMPLETE | NOT_STARTED |
| EXP130-009 | AL-186 bundle invalid | Invalid report preserved; no reproduction claim | NOT_STARTED |
| EXP130-010 | AL-186 verifier report malformed | Binding rejected | NOT_STARTED |
| EXP130-011 | Artifact bytes map missing | Binding rejected | NOT_STARTED |
| EXP130-012 | Artifact bytes map empty list | Binding rejected | NOT_STARTED |
| EXP130-013 | Artifact IDs sorted | Deterministic supplement | NOT_STARTED |
| EXP130-014 | AL-185 package without supplemental payload | Normal legacy package still valid | NOT_STARTED |
| EXP130-015 | Supplemental payload valid JSON object | Accepted | NOT_STARTED |
| EXP130-016 | Supplement path traversal | Rejected | NOT_STARTED |
| EXP130-017 | Supplement path outside data/supplemental | Rejected | NOT_STARTED |
| EXP130-018 | Supplement non-JSON extension | Rejected | NOT_STARTED |
| EXP130-019 | Supplement non-array payload | Rejected | NOT_STARTED |
| EXP130-020 | Supplement path duplicate | Rejected | NOT_STARTED |
| EXP130-021 | Supplement file write failure | Package build fails and staging removed | NOT_STARTED |
| EXP130-022 | Supplement SHA-256 payload manifest | Included | NOT_STARTED |
| EXP130-023 | Supplement SHA-512 payload manifest | Included | NOT_STARTED |
| EXP130-024 | Supplement RO-Crate hasPart | Included | NOT_STARTED |
| EXP130-025 | Supplement package-report digest | Included | NOT_STARTED |
| EXP130-026 | Legacy AL-185 call with six arguments | Backward-compatible | NOT_STARTED |
| EXP130-027 | BagIt manifest tampered | AL-185 rejects | NOT_STARTED |
| EXP130-028 | RO-Crate hasPart omits supplement | AL-185 rejects coverage | NOT_STARTED |
| EXP130-029 | Supplement modified after packaging | AL-185 rejects payload digest | NOT_STARTED |
| EXP130-030 | Supplement metadata digest changed | AL-254 rejects package binding | NOT_STARTED |
| EXP130-031 | Missing experiment-events.json | AL-254 rejects | NOT_STARTED |
| EXP130-032 | Missing package-report.json | AL-254 rejects | NOT_STARTED |
| EXP130-033 | Package experiment ID mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-034 | Package source head mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-035 | Supplement digest mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-036 | Unsupported supplement schema | AL-254 rejects | NOT_STARTED |
| EXP130-037 | AL-252 engine version mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-038 | AL-252 report content changed | AL-254 rejects | NOT_STARTED |
| EXP130-039 | AL-186 verifier version mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-040 | AL-186 report content changed | AL-254 rejects | NOT_STARTED |
| EXP130-041 | Required AL-186 artifact absent from package | AL-254 rejects | NOT_STARTED |
| EXP130-042 | Artifact path traversal | AL-254 rejects | NOT_STARTED |
| EXP130-043 | Artifact symlink | AL-185/AL-254 rejects | NOT_STARTED |
| EXP130-044 | Artifact bytes modified | AL-185 rejects or AL-186 recheck fails | NOT_STARTED |
| EXP130-045 | Artifact map exact ID set | AL-254 accepts | NOT_STARTED |
| EXP130-046 | Artifact map has missing ID | AL-254 rejects | NOT_STARTED |
| EXP130-047 | Artifact map has extra ID | AL-254 rejects closure mismatch | NOT_STARTED |
| EXP130-048 | Package verified without source database | AL254_RESEARCH_OBJECT_VERIFIED | NOT_STARTED |
| EXP130-049 | Package moved to another directory | Verification remains path-independent | NOT_STARTED |
| EXP130-050 | Package copied to another machine | Verification succeeds when runtime/schema compatible | NOT_STARTED |
| EXP130-051 | Different PHP runtime | Environment difference retained by AL-186 | NOT_STARTED |
| EXP130-052 | Different OS/hardware | EnvironmentIndependenceAssessor reports dimensions | NOT_STARTED |
| EXP130-053 | AL-185 package valid but AL-186 incomplete | Statuses remain separate | NOT_STARTED |
| EXP130-054 | AL-185 package valid but AL-252 report invalid | AL-254 rejects supplement replay | NOT_STARTED |
| EXP130-055 | AL-186 reproduction established | No scientific validity claim added | NOT_STARTED |
| EXP130-056 | No signature/trusted timestamp | No authenticity claim | NOT_STARTED |
| EXP130-057 | No SQL database | Detached verification remains possible | NOT_STARTED |
| EXP130-058 | Read-only binder | No SQL/event/memory writes | NOT_STARTED |
| EXP130-059 | Read-only package verification | No experiment execution | NOT_STARTED |
| EXP130-060 | GitHub Actions/CI policy | No CI started | NOT_STARTED |

## Обязательная запись выполнения

Фиксировать commit SHA, PHP version, extensions, OS, exact package ID/path, AL-185 verifier report, AL-182 event head, event count, artifact IDs/SHA-256/byte lengths, supplemental digest, AL-252 report digest, AL-186 evidence report digest/status, stdout/stderr, exit code, duration, peak memory and independent host identity.

Не менять NOT_STARTED на PASS без реального execution record. Не запускать GitHub Actions/CI без отдельного разрешения владельца.
