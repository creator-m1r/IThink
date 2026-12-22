# EXP-129 — Проверка воспроизводимости AL-252

**Статус:** 68 сценариев NOT_STARTED.  
**Испытуемый компонент:** `AGI_php/src/TransferEvaluationReplay.php`.  
**Test harness:** `AGI_php/tests/al252_transfer_evaluation_replay.php`.  
**Связанные алгоритмы:** AL-182, AL-183, AL-186, AL-252, AL-253.

## Цель

Проверить integrity, lifecycle, lineage, numeric domains, outcome censoring, metric direction, deterministic report digest and read-only boundary.

## Сценарии

| ID | Сценарий | Ожидаемый результат | Статус |
| EXP129-001 | Empty event list | Input rejected before verifier | NOT_STARTED |
| EXP129-002 | Associative map instead of list | Input rejected | NOT_STARTED |
| EXP129-003 | Malformed expected head | Input rejected | NOT_STARTED |
| EXP129-004 | Wrong expected head | AL-182 verification rejects | NOT_STARTED |
| EXP129-005 | Valid detached history | Integrity passes | NOT_STARTED |
| EXP129-006 | Tampered event payload | Hash mismatch | NOT_STARTED |
| EXP129-007 | Tampered event type | Hash mismatch or closed-vocabulary rejection | NOT_STARTED |
| EXP129-008 | Tampered previous hash | Chain mismatch | NOT_STARTED |
| EXP129-009 | Missing middle event | Sequence/head verification rejects | NOT_STARTED |
| EXP129-010 | Duplicated event ID | AL-182 rejects | NOT_STARTED |
| EXP129-011 | Mixed experiment IDs | AL-182 rejects | NOT_STARTED |
| EXP129-012 | Unknown event type | AL-182 rejects | NOT_STARTED |
| EXP129-013 | Unsupported format version | AL-182 rejects | NOT_STARTED |
| EXP129-014 | Invalid timestamp | AL-182 rejects | NOT_STARTED |
| EXP129-015 | Invalid actor/reason | AL-182 rejects | NOT_STARTED |
| EXP129-016 | Malformed artifact ref | AL-182 rejects | NOT_STARTED |
| EXP129-017 | Artifact hash changed | AL-182 rejects | NOT_STARTED |
| EXP129-018 | Event count mismatch | AL-253 blocks projection | NOT_STARTED |
| EXP129-019 | Associative array event input | Normalization preserves values and projection passes | NOT_STARTED |
| EXP129-020 | Object event input | Projection passes with unchanged canonical meaning | NOT_STARTED |
| EXP129-021 | List/object ambiguity in nested payload | Normalization test verifies type preservation | NOT_STARTED |
| EXP129-022 | Null payload field | Null remains null | NOT_STARTED |
| EXP129-023 | Unicode payload | Canonical digest remains stable | NOT_STARTED |
| EXP129-024 | Different object key insertion order | Canonical digest remains equal | NOT_STARTED |
| EXP129-025 | Different list element order | Canonical digest differs | NOT_STARTED |
| EXP129-026 | AL-183 projector invalid sequence | AL-253 blocks scoring | NOT_STARTED |
| EXP129-027 | AL-183 source head mismatch | Projection binding rejects | NOT_STARTED |
| EXP129-028 | AL-183 version changed | Report provenance records changed version | NOT_STARTED |
| EXP129-029 | No frozen protocol event | AL-252/253 rejects | NOT_STARTED |
| EXP129-030 | Multiple evaluation envelopes | Ambiguity blocks scoring | NOT_STARTED |
| EXP129-031 | Prediction only in result payload | Prospective lock rejects | NOT_STARTED |
| EXP129-032 | Prediction changed but event hash not updated | AL-182 rejects | NOT_STARTED |
| EXP129-033 | Estimator version omitted | Spec rejects | NOT_STARTED |
| EXP129-034 | Source domain ref omitted | Spec rejects | NOT_STARTED |
| EXP129-035 | Target domain ref omitted | Spec rejects | NOT_STARTED |
| EXP129-036 | Baseline ref omitted | Spec rejects | NOT_STARTED |
| EXP129-037 | Unknown evaluation schema | Spec rejects | NOT_STARTED |
| EXP129-038 | Probability numeric string | Spec rejects | NOT_STARTED |
| EXP129-039 | Probability NaN | Spec rejects | NOT_STARTED |
| EXP129-040 | Probability infinity | Spec rejects | NOT_STARTED |
| EXP129-041 | Probability below zero | Spec rejects | NOT_STARTED |
| EXP129-042 | Probability above one | Spec rejects | NOT_STARTED |
| EXP129-043 | Strict boolean target | Outcome accepted | NOT_STARTED |
| EXP129-044 | Integer target 0/1 | Outcome rejected | NOT_STARTED |
| EXP129-045 | Metric NaN/infinity | Outcome rejects | NOT_STARTED |
| EXP129-046 | Run ID mismatch | AL-183/AL-252 rejects | NOT_STARTED |
| EXP129-047 | Analysis event ref mismatch | AL-183 rejects | NOT_STARTED |
| EXP129-048 | Evaluation ID mismatch | AL-252 rejects | NOT_STARTED |
| EXP129-049 | HIGHER_IS_BETTER positive gain | Positive class | NOT_STARTED |
| EXP129-050 | HIGHER_IS_BETTER negative gain | Negative class | NOT_STARTED |
| EXP129-051 | LOWER_IS_BETTER positive gain | Sign reversed correctly | NOT_STARTED |
| EXP129-052 | LOWER_IS_BETTER negative gain | Negative class | NOT_STARTED |
| EXP129-053 | Gain exactly at tolerance | Null class | NOT_STARTED |
| EXP129-054 | Gain inside tolerance | Null class | NOT_STARTED |
| EXP129-055 | Gain outside tolerance | Positive or negative class | NOT_STARTED |
| EXP129-056 | Censored with reason | Incomplete, no metrics | NOT_STARTED |
| EXP129-057 | Censored without reason | Outcome rejects | NOT_STARTED |
| EXP129-058 | Non-comparable with reason | Incomplete, no metrics | NOT_STARTED |
| EXP129-059 | Non-comparable without reason | Outcome rejects | NOT_STARTED |
| EXP129-060 | Repeat identical replay 100 times | Same report digest | NOT_STARTED |
| EXP129-061 | Reorder input events | Integrity rejects | NOT_STARTED |
| EXP129-062 | Change replay engine version | Provenance/digest changes | NOT_STARTED |
| EXP129-063 | Change AL-183 version | Provenance/digest changes | NOT_STARTED |
| EXP129-064 | Inspect claims after successful replay | No truth/authenticity/calibration claim | NOT_STARTED |
| EXP129-065 | Inspect claims after failure | No success or knowledge promotion | NOT_STARTED |
| EXP129-066 | No database configured | Detached read-only replay has no DB dependency | NOT_STARTED |
| EXP129-067 | Read-only audit | No SQL mutation or event append | NOT_STARTED |
| EXP129-068 | CI policy | No GitHub Actions run | NOT_STARTED |

## Обязательная запись выполнения

До исполнения статус NOT_STARTED. Для каждого запуска сохранять commit SHA, PHP version, extensions, ОС, команду, stdout/stderr, exit code, duration, peak memory, fixture SHA-256, event head, event count, report digest and repeated digest.

Не использовать GitHub Actions/CI без отдельного разрешения владельца. Не менять статусы сценариев без реальных execution records.
