# EXP-128 — План проверки AL-AR04-252: детерминированное воспроизведение transfer evaluation

**Дата:** 2026-12-22  
**Статус:** 60 сценариев NOT_STARTED. Код добавлен, но не исполнялся.  
**Implementation:** `AGI_php/src/TransferEvaluationReplay.php`.  
**Focused test:** `AGI_php/tests/al252_transfer_evaluation_replay.php`.

## Цель

Проверить композицию AL-182 integrity verification, AL-183 lifecycle projection и AL-250 transfer-specific payload evaluation без дублирования их обязанностей.

## Сценарии

| ID | Сценарий | Ожидаемый результат | Статус |
| EXP128-001 | Valid chain, valid lifecycle and observed outcome | AL252_REPLAY_COMPLETE; report and metrics produced | NOT_STARTED |
| EXP128-002 | Same history replayed twice | Identical report digest | NOT_STARTED |
| EXP128-003 | Prediction probability exactly zero | Accepted; Brier loss computed | NOT_STARTED |
| EXP128-004 | Prediction probability exactly one | Accepted; Brier loss computed | NOT_STARTED |
| EXP128-005 | Prediction probability below zero | Spec rejected | NOT_STARTED |
| EXP128-006 | Prediction probability above one | Spec rejected | NOT_STARTED |
| EXP128-007 | NaN probability | Spec rejected | NOT_STARTED |
| EXP128-008 | Infinite probability | Spec rejected | NOT_STARTED |
| EXP128-009 | Probability supplied as numeric string | Spec rejected | NOT_STARTED |
| EXP128-010 | Estimator ref missing | Spec rejected | NOT_STARTED |
| EXP128-011 | Estimator ref missing version | Spec rejected | NOT_STARTED |
| EXP128-012 | Source domain ref missing | Spec rejected | NOT_STARTED |
| EXP128-013 | Target domain ref missing | Spec rejected | NOT_STARTED |
| EXP128-014 | Source and target are identical IDs | Retained as explicit pair; no implicit equivalence claim | NOT_STARTED |
| EXP128-015 | Baseline ref missing | Spec rejected | NOT_STARTED |
| EXP128-016 | Estimand missing | Spec rejected | NOT_STARTED |
| EXP128-017 | Outcome definition missing | Spec rejected | NOT_STARTED |
| EXP128-018 | Unknown AL250 schema ID | Spec rejected | NOT_STARTED |
| EXP128-019 | Unknown AL250 schema version | Spec rejected | NOT_STARTED |
| EXP128-020 | No PROTOCOL_FROZEN event | Required event missing | NOT_STARTED |
| EXP128-021 | Two PROTOCOL_FROZEN events | Replay rejected as ambiguous | NOT_STARTED |
| EXP128-022 | No ANALYSIS_EXECUTED event | Required event missing | NOT_STARTED |
| EXP128-023 | Two ANALYSIS_EXECUTED events | Replay rejected for this L1 vertical slice | NOT_STARTED |
| EXP128-024 | No RESULT_CLASSIFIED event | Required event missing | NOT_STARTED |
| EXP128-025 | Two RESULT_CLASSIFIED events | Replay rejected for this L1 vertical slice | NOT_STARTED |
| EXP128-026 | Analysis before frozen protocol | AL183 lifecycle or AL252 order gate rejects | NOT_STARTED |
| EXP128-027 | Result before analysis | AL183 lifecycle or AL252 order gate rejects | NOT_STARTED |
| EXP128-028 | Prediction after result | Event order gate rejects | NOT_STARTED |
| EXP128-029 | Tampered event payload with old hash | AL182 verification rejects | NOT_STARTED |
| EXP128-030 | Wrong expected head hash | AL182 verification rejects | NOT_STARTED |
| EXP128-031 | Missing event in sequence | AL182 verification rejects | NOT_STARTED |
| EXP128-032 | Duplicate event ID | AL182 verification rejects | NOT_STARTED |
| EXP128-033 | Mixed experiment IDs | AL182 verification rejects | NOT_STARTED |
| EXP128-034 | Unsupported event format version | AL182 verification rejects | NOT_STARTED |
| EXP128-035 | Malformed canonical JSON | AL182 verification rejects | NOT_STARTED |
| EXP128-036 | Valid hash chain but invalid lifecycle | AL183 projection rejects | NOT_STARTED |
| EXP128-037 | Run without authorization | AL183 projection rejects | NOT_STARTED |
| EXP128-038 | Run without frozen protocol | AL183 projection rejects | NOT_STARTED |
| EXP128-039 | Analysis input artifact not registered | AL183 projection rejects | NOT_STARTED |
| EXP128-040 | Analysis references artifact from another run | AL183 projection rejects | NOT_STARTED |
| EXP128-041 | Unassessed deviation before completion | AL183 projection rejects | NOT_STARTED |
| EXP128-042 | Invalidating deviation followed by completion | AL183 projection rejects | NOT_STARTED |
| EXP128-043 | Outcome evaluation ID mismatch | AL252 lineage rejects | NOT_STARTED |
| EXP128-044 | Outcome run ID differs from analysis run | AL252 lineage rejects | NOT_STARTED |
| EXP128-045 | Outcome missing binary target | Outcome rejects | NOT_STARTED |
| EXP128-046 | Outcome target value numeric instead of boolean | Outcome rejects | NOT_STARTED |
| EXP128-047 | Outcome target metric missing | Outcome rejects | NOT_STARTED |
| EXP128-048 | Outcome baseline metric missing | Outcome rejects | NOT_STARTED |
| EXP128-049 | Outcome metric is NaN or infinite | Outcome rejects | NOT_STARTED |
| EXP128-050 | Metric direction unknown | Spec rejects | NOT_STARTED |
| EXP128-051 | Negative null-effect tolerance | Spec rejects | NOT_STARTED |
| EXP128-052 | Null transfer within tolerance | NULL_WITHIN_DECLARED_TOLERANCE | NOT_STARTED |
| EXP128-053 | Positive transfer above tolerance | POSITIVE | NOT_STARTED |
| EXP128-054 | Negative transfer below negative tolerance | NEGATIVE | NOT_STARTED |
| EXP128-055 | LOWER_IS_BETTER direction | Difference sign is inverted correctly | NOT_STARTED |
| EXP128-056 | Censored outcome with reason | Incomplete; no metrics | NOT_STARTED |
| EXP128-057 | Censored outcome without reason | Outcome rejects | NOT_STARTED |
| EXP128-058 | Non-comparable outcome with reason | Incomplete; no metrics | NOT_STARTED |
| EXP128-059 | Unknown outcome status | Outcome rejects | NOT_STARTED |
| EXP128-060 | No SQL database connection supplied | Replay still works on detached verified export | NOT_STARTED |
| EXP128-061 | Report digest excludes itself and remains stable | Canonical digest reproducible | NOT_STARTED |
| EXP128-062 | Scientific validity claim inspected | Always false; no overclaim | NOT_STARTED |
| EXP128-063 | Calibration claim inspected on one case | Always false; no overclaim | NOT_STARTED |

## Execution record

Записывать PHP version, extensions, commit SHA, exact fixture bytes/hash, AL-182 head, AL-183 projector version, AL-252 engine version, test stdout/stderr, exit code, report digest, resource use and reviewer. До фактического запуска статус остаётся NOT_STARTED. GitHub Actions/CI не запускать без отдельного разрешения владельца.
