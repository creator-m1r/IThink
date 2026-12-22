# EXP-130 — Проверка переносимого пакета AL-254

**Статус:** 60 сценариев NOT_STARTED.  
**Испытуемый компонент:** `AGI_php/src/ExperimentReplayPackage.php`.  
**Связанный replay:** AL-252.  
**Authority:** AL-182 event verifier, AL-183 lifecycle projector.

## Цель

Проверить полноту пакета, целостность встроенных артефактов, проверку provenance/environment envelopes, независимый повтор AL-252 и отсутствие скрытых побочных эффектов.

## Сценарии

| ID | Сценарий | Ожидаемый результат | Статус |
| EXP130-001 | Valid package build | AL254_PACKAGE_BUILT | NOT_STARTED |
| EXP130-002 | Valid package verification on detached host | AL254_PACKAGE_VERIFIED | NOT_STARTED |
| EXP130-003 | Empty source history | AL-182 rejects | NOT_STARTED |
| EXP130-004 | Tampered source event | AL-182 rejects | NOT_STARTED |
| EXP130-005 | Wrong source head | AL-182 rejects | NOT_STARTED |
| EXP130-006 | Experiment ID mismatch | AL-182 rejects | NOT_STARTED |
| EXP130-007 | Missing artifact bytes | Package build incomplete | NOT_STARTED |
| EXP130-008 | Empty artifact bytes with zero-length ref | Accepted only if hash and length match | NOT_STARTED |
| EXP130-009 | Artifact bytes changed | Artifact hash mismatch | NOT_STARTED |
| EXP130-010 | Artifact length mismatch | Package build rejects | NOT_STARTED |
| EXP130-011 | Artifact media type mismatch | Package build rejects | NOT_STARTED |
| EXP130-012 | Artifact role mismatch | Package build rejects | NOT_STARTED |
| EXP130-013 | Duplicate artifact ID same digest | Single deduplicated payload | NOT_STARTED |
| EXP130-014 | Duplicate artifact ID different digest | Package build rejects | NOT_STARTED |
| EXP130-015 | Unreferenced artifact payload | Package verification rejects | NOT_STARTED |
| EXP130-016 | Missing embedded artifact | Package verification rejects | NOT_STARTED |
| EXP130-017 | Invalid base64 | Package verification rejects | NOT_STARTED |
| EXP130-018 | Provenance schema ID missing | Envelope rejects | NOT_STARTED |
| EXP130-019 | Provenance version missing | Envelope rejects | NOT_STARTED |
| EXP130-020 | Environment schema ID missing | Envelope rejects | NOT_STARTED |
| EXP130-021 | Environment version missing | Envelope rejects | NOT_STARTED |
| EXP130-022 | Provenance content modified | Envelope digest mismatch | NOT_STARTED |
| EXP130-023 | Environment content modified | Envelope digest mismatch | NOT_STARTED |
| EXP130-024 | Unknown package schema ID | Package rejects | NOT_STARTED |
| EXP130-025 | Unknown package schema version | Package rejects | NOT_STARTED |
| EXP130-026 | Unknown package codec version | Package rejects | NOT_STARTED |
| EXP130-027 | Package ID altered | Package digest rejects | NOT_STARTED |
| EXP130-028 | Package SHA altered | Package digest rejects | NOT_STARTED |
| EXP130-029 | Package field altered | Package digest rejects | NOT_STARTED |
| EXP130-030 | Event order changed | Package digest and AL-182 reject | NOT_STARTED |
| EXP130-031 | Event count altered | Package source section rejects | NOT_STARTED |
| EXP130-032 | Head hash altered | Package digest or AL-182 rejects | NOT_STARTED |
| EXP130-033 | Report removed | Replay report mismatch | NOT_STARTED |
| EXP130-034 | Report metric modified | Package digest or replay comparison rejects | NOT_STARTED |
| EXP130-035 | Report engine version changed | Package rejects | NOT_STARTED |
| EXP130-036 | Replay report regenerated on second host | Canonical report comparison passes when same engine/inputs | NOT_STARTED |
| EXP130-037 | Different AL-252 engine version | Explicit unsupported version / replay mismatch | NOT_STARTED |
| EXP130-038 | Artifact bytes are portable without original locator | Embedded bytes verify | NOT_STARTED |
| EXP130-039 | Original database unavailable | Verification still succeeds | NOT_STARTED |
| EXP130-040 | External locator unavailable | Verification still succeeds when bytes embedded | NOT_STARTED |
| EXP130-041 | Provenance envelope is opaque but hash-valid | Integrity passes; domain_validated remains false | NOT_STARTED |
| EXP130-042 | Environment envelope is opaque but hash-valid | Integrity passes; domain_validated remains false | NOT_STARTED |
| EXP130-043 | Environment differs across hosts | Difference retained in environment digest | NOT_STARTED |
| EXP130-044 | No scientific validity claim | Claim remains false | NOT_STARTED |
| EXP130-045 | No source authenticity claim | Claim remains false | NOT_STARTED |
| EXP130-046 | No author signature | Package makes no identity/authorship claim | NOT_STARTED |
| EXP130-047 | No package encryption | Confidentiality not claimed | NOT_STARTED |
| EXP130-048 | Censored AL-252 report | Package may preserve incomplete replay report | NOT_STARTED |
| EXP130-049 | Non-comparable outcome | Package preserves incomplete outcome | NOT_STARTED |
| EXP130-050 | Package with no artifacts referenced | Empty artifact list accepted | NOT_STARTED |
| EXP130-051 | Same package built twice | Identical package ID and package digest | NOT_STARTED |
| EXP130-052 | Different JSON key order in manifest | Canonical envelope digest unchanged | NOT_STARTED |
| EXP130-053 | Different list order in manifest | Canonical envelope digest changes | NOT_STARTED |
| EXP130-054 | Different artifact bytes same length | Artifact hash rejects | NOT_STARTED |
| EXP130-055 | Package digest recomputed after tampering | Inner AL-182/artifact/replay checks still reject | NOT_STARTED |
| EXP130-056 | Package has additional unknown top-level field | Digest binds it; schema policy must explicitly decide compatibility | NOT_STARTED |
| EXP130-057 | Malformed package section type | Verifier rejects | NOT_STARTED |
| EXP130-058 | Read-only package build | No SQL/event/memory writes | NOT_STARTED |
| EXP130-059 | Read-only package verify | No SQL/event/memory writes | NOT_STARTED |
| EXP130-060 | No GitHub Actions execution | No CI started | NOT_STARTED |

## Обязательная запись выполнения

Для каждого запуска: commit SHA, PHP version, extensions, OS, exact command, stdout/stderr, exit code, duration, peak memory, package schema, package_id, package_sha256, source head, event count, artifact IDs and hashes, provenance/environment digests, replay report digest, verifier version and independent-host identity.

Не менять NOT_STARTED на PASS без реального execution record. Не запускать GitHub Actions/CI без отдельного разрешения владельца.
