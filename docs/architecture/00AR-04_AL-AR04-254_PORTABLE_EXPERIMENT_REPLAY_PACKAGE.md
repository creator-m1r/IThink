# AL-AR04-254 — Переносимый пакет воспроизведения эксперимента

**Версия:** 1.0.0  
**Дата:** 2026-12-22  
**Статус:** PHP L1 package codec added; runtime tests NOT RUN.

## 1. Назначение

AL-254 формирует самодостаточный контейнер, позволяющий другому экземпляру IThink проверить и повторить AL-252 transfer evaluation без доступа к исходной SQL базе. Пакет сохраняет:
- точную историю AL-182 и expected head;
- точные байты всех referenced artifacts;
- provenance envelope;
- environment envelope;
- полный AL-252 report и версию replay engine;
- детерминированные package ID и SHA-256.

AL-254 не создаёт новый ledger, memory store, experiment runner или научный verifier.

## 2. Source audit and integration boundary

Фактически проверено:
- `ExperimentEventLedger::verifyExportedHistory(array $events, string $expectedHeadHash, ?string $expectedExperimentId = null)`;
- `ExperimentEventLedger::canonicalJson(array|object $value)`;
- `ExperimentalStateProjector::project(array $events, ?string $sourceHeadHash = null)`;
- `TransferEvaluationReplay::replay(array $events, string $expectedHeadHash)`;
- PSR-4 autoload mapping `IThink\\AgiPhp\\*` → `AGI_php/src`.

AL-182 экспортная проверка не требует PDO; это даёт независимую проверку detached event history. Artifact refs уже включают artifact ID, SHA-256, media type, byte length, locator и role. Одного locator недостаточно для переносимости: AL-254 требует фактические bytes.

**Важная граница AL-185/AL-186:** в текущем аудите не подтверждены реальные публичные PHP API или точные доменные схемы provenance/environment manifest. Поэтому L1 принимает versioned envelopes с `schema_id` и `schema_version`, сохраняет их как opaque data и вычисляет canonical digest. Это не считается полной валидацией AL-185 provenance или AL-186 environment. Подключать доменные валидаторы можно только после чтения точных спецификаций и контрактов этих алгоритмов.

## 3. Реализация

Файл: `AGI_php/src/ExperimentReplayPackage.php`.

### 3.1. Build

`build(events, expectedHeadHash, artifactBytes, provenanceManifest, environmentManifest)`

1. Проверяет detached AL-182 history.
2. Собирает closure всех artifact_refs.
3. Требует bytes каждого referenced artifact.
4. Проверяет SHA-256, byte length, media type и role.
5. Сохраняет versioned provenance/environment envelopes с canonical digests.
6. Повторно запускает AL-252.
7. Собирает пакет с точными событиями, artifacts и report.
8. Вычисляет package_id и package_sha256.

### 3.2. Verify

`verify(package)`

1. Проверяет schema/codec version и внешние digests.
2. Проверяет event count и experiment identity.
3. Повторно вызывает AL-182 detached history verifier.
4. Проверяет canonical digests provenance/environment envelopes.
5. Декодирует и проверяет каждый embedded artifact.
6. Повторно выполняет AL-252.
7. Сравнивает полный canonical JSON отчёта.
8. Возвращает verification status и явные ограничения.

### 3.3. Package digest definition

Пусть (P_0) — canonical package без `package_id` и `package_sha256`.

[
package\_id=SHA256(CanonicalJSON(P_0))
]

Пусть (P_1=P_0\cup\{package\_id\}).

[
package\_sha256=SHA256(CanonicalJSON(P_1))
]

Верификатор воспроизводит оба шага. Digest не включает сам себя.

## 4. Структура пакета

- `schema_id`, `schema_version`, `package_codec_version`;
- `experiment_id`;
- `source.event_count`, `source.head_hash`, `source.events[]`;
- `artifacts[]`: artifact ID, SHA-256, byte length, media type, role, base64 bytes;
- `provenance`: envelope type, original content, canonical SHA-256;
- `environment`: envelope type, original content, canonical SHA-256;
- `replay.engine_version`, status, full report;
- claims and limitations;
- `package_id`, `package_sha256`.

Base64 обеспечивает перенос байтов внутри JSON, но не encryption, signature или authenticity.

## 5. Алгоритмы AL-254

### AL254-01 — Фиксация исходной истории

**Вход:** Ordered AL-182 events and expected head.  
**Действия:** Проверить detached history canonical verifier-ом AL-182; сохранить event count, experiment ID, head hash.  
**Выход:** VerifiedHistory.  
**Критерий:** Без успешной проверки пакет не строится.

### AL254-02 — Разрешение внешних зависимостей

**Вход:** Verified event history.  
**Действия:** Извлечь все artifact_refs, собрать уникальные artifact_id и проверить согласованность повторных ссылок.  
**Выход:** ArtifactClosure.  
**Критерий:** Все referenced artifacts должны присутствовать.

### AL254-03 — Получение байтов артефактов

**Вход:** Artifact closure and supplied byte map.  
**Действия:** Для каждого artifact_id получить точные bytes; запрещено заменять их locator-ом или текстовым описанием.  
**Выход:** ArtifactBytes.  
**Критерий:** Нет bytes — package incomplete.

### AL254-04 — Проверка артефактов

**Вход:** Bytes and AL-182 refs.  
**Действия:** Сравнить SHA-256, byte_length, media_type и role с каждой ссылкой события.  
**Выход:** ArtifactIntegrity.  
**Критерий:** Любое расхождение блокирует упаковку.

### AL254-05 — Сортировка артефактов

**Вход:** Verified artifact payloads.  
**Действия:** Упорядочить записи по artifact_id; не менять порядок байтов внутри файла.  
**Выход:** CanonicalArtifactSet.  
**Критерий:** Одинаковый набор даёт одинаковый порядок.

### AL254-06 — Приём provenance envelope

**Вход:** Versioned provenance object.  
**Действия:** Проверить наличие schema_id/schema_version и canonical JSON; сохранить исходное содержимое без преобразования.  
**Выход:** ProvenanceEnvelope.  
**Критерий:** На этом этапе доменная валидация AL-185 не заявляется.

### AL254-07 — Приём environment envelope

**Вход:** Versioned environment object.  
**Действия:** Проверить schema_id/schema_version и canonical JSON; сохранить runtime/OS/dependency сведения как исходный объект.  
**Выход:** EnvironmentEnvelope.  
**Критерий:** На этом этапе доменная валидация AL-186 не заявляется.

### AL254-08 — Хеширование provenance

**Вход:** Canonical provenance JSON.  
**Действия:** Вычислить SHA-256 от канонического содержимого, не от форматированного текста.  
**Выход:** ProvenanceDigest.  
**Критерий:** Digest привязан к точным полям.

### AL254-09 — Хеширование environment

**Вход:** Canonical environment JSON.  
**Действия:** Вычислить SHA-256 от канонического содержимого среды.  
**Выход:** EnvironmentDigest.  
**Критерий:** Любое изменение среды меняет digest.

### AL254-10 — Повтор replay

**Вход:** Verified history and AL-252 engine.  
**Действия:** Вызвать существующий TransferEvaluationReplay на той же истории и head.  
**Выход:** ReplayReport.  
**Критерий:** Новый replay engine не создаётся.

### AL254-11 — Сверка replay состояния

**Вход:** Replay result.  
**Действия:** Принимать только AL252_REPLAY_COMPLETE или AL252_REPLAY_INCOMPLETE с полным report.  
**Выход:** ReplayAcceptance.  
**Критерий:** Отказы AL-252 не упаковываются как успешные результаты.

### AL254-12 — Формирование source section

**Вход:** Verified history.  
**Действия:** Вложить точную последовательность событий, event count, experiment ID и head hash.  
**Выход:** SourceSection.  
**Критерий:** Нельзя включать только краткое резюме.

### AL254-13 — Формирование artifact section

**Вход:** Verified artifact set.  
**Действия:** Вложить base64 представление точных байтов, digest, byte length, media type и role.  
**Выход:** ArtifactSection.  
**Критерий:** Base64 — транспортное кодирование, не криптографическая защита.

### AL254-14 — Формирование report section

**Вход:** Replay report.  
**Действия:** Вложить точный AL-252 report и версию replay engine.  
**Выход:** ReplaySection.  
**Критерий:** Отчёт не пересчитывается вручную.

### AL254-15 — Формирование package identity

**Вход:** Package without identity fields.  
**Действия:** Вычислить package_id из canonical JSON пакета без package_id/package_sha256.  
**Выход:** PackageId.  
**Критерий:** Идентификатор детерминирован для одинакового содержимого.

### AL254-16 — Формирование package digest

**Вход:** Package including package_id.  
**Действия:** Вычислить package_sha256 из canonical JSON с package_id, но без package_sha256.  
**Выход:** PackageDigest.  
**Критерий:** Digest не включает само себя.

### AL254-17 — Проверка внешнего пакета

**Вход:** Untrusted package object.  
**Действия:** Сначала проверить schema/version и package digests; затем source chain, envelopes, artifacts и replay.  
**Выход:** PackageVerification.  
**Критерий:** Проверка идёт от внешнего контейнера к содержимому.

### AL254-18 — Повторное вычисление отчёта

**Вход:** Verified package source and current AL-252 engine.  
**Действия:** Повторно выполнить AL-252 и сравнить canonical JSON полного отчёта с вложенным report.  
**Выход:** ReplayEquivalence.  
**Критерий:** Один digest без сравнения структуры недостаточен.

### AL254-19 — Отчёт о расхождении

**Вход:** Any failed verification stage.  
**Действия:** Вернуть точный stage/status/errors; не исправлять пакет и не выбирать «более новый» вариант автоматически.  
**Выход:** VerificationFailure.  
**Критерий:** Повреждённые пакеты сохраняют диагностическую информацию.

### AL254-20 — Запрет скрытых побочных эффектов

**Вход:** All package operations.  
**Действия:** Не подключаться к исходной БД, не изменять SQL, события, память, estimator или политику.  
**Выход:** ReadOnlyPackageOperation.  
**Критерий:** Упаковка и проверка — чистые операции над переданными данными.

## 6. Архитектурные инварианты

1. AL-254 is a portable container/verification codec, not a new event ledger.
2. AL-182 remains the canonical event-chain verifier.
3. AL-183 remains the lifecycle authority through AL-252.
4. AL-252 remains the sole transfer-evaluation engine.
5. AL-185 provenance and AL-186 environment content are accepted as opaque versioned envelopes in L1.
6. Opaque envelope hash validity does not establish domain validity.
7. Provenance and environment envelope adapters must be replaced only after their actual AL-185/AL-186 contracts are audited.
8. Package schema ID and version are explicit.
9. Package identity is deterministic and independent of wall-clock time.
10. Package digest excludes its own digest field.
11. Package ID excludes both identity and digest fields.
12. Source history is embedded in original event order.
13. Source event count equals the embedded event list length.
14. Source head hash is exact and reverified.
15. All event references remain exact; no ref is replaced by a display name.
16. Every referenced artifact is included as exact bytes or package build fails.
17. Artifact bytes are verified against SHA-256.
18. Artifact byte length is checked exactly.
19. Artifact media type and role match AL-182 reference.
20. Duplicate artifact IDs with conflicting digests are rejected.
21. Unreferenced artifact payloads are rejected during verification.
22. Artifact payloads are sorted by artifact ID for canonical packaging.
23. Base64 is transport encoding, not encryption or authenticity proof.
24. Provenance envelope preserves source content unchanged.
25. Environment envelope preserves source content unchanged.
26. Envelope digests use canonical JSON.
27. Unknown package schema versions are rejected.
28. Unknown AL-252 report engine versions are rejected.
29. Replay report is generated by AL-252, not hand-authored.
30. Verifier reruns AL-252 over the embedded event sequence.
31. Verifier compares full canonical report content, not only one metric.
32. Verifier requires exact event head and experiment identity.
33. Package verification is possible without source database access.
34. Package verification is deterministic for fixed package and algorithm versions.
35. Any package mutation invalidates package digest unless fully rebuilt.
36. Any artifact byte mutation invalidates artifact verification.
37. Missing artifact bytes make package incomplete, never silently external.
38. External artifact locators are retained as provenance but not relied upon for portable replay.
39. Hash-chain verification does not establish source authenticity.
40. Package digest does not establish author identity.
41. Environment equality does not guarantee bitwise determinism of every dependency.
42. Environment difference is reported, not automatically normalized away.
43. One-case Brier loss is not calibration.
44. Single transfer gain is not population transportability.
45. Censored and non-comparable AL-252 outcomes remain incomplete.
46. Package builder and verifier perform no SQL writes.
47. Package builder and verifier append no AL-182 events.
48. Package builder and verifier mutate no memory or hypothesis.
49. Package builder and verifier do not execute experiments.
50. Package builder and verifier do not authorize actions.
51. Package builder and verifier do not promote knowledge.
52. Runtime tests remain NOT_RUN until execution evidence is recorded.
53. CI/GitHub Actions remain disabled without explicit owner approval.

## 7. Реализованные файлы и тесты

| Файл | Назначение |
|---|---|
| `AGI_php/src/ExperimentReplayPackage.php` | Portable package build/verify |
| `AGI_php/src/TransferEvaluationReplay.php` | Existing AL-252 replay engine |
| `AGI_php/tests/al252_transfer_evaluation_replay.php` | Added AL-254 round-trip, artifact completeness, tamper, opaque envelope checks |
| `AGI_php/tests/run.php` | Existing AL-252 test harness registration; new assertions are in that harness |
| `AGI_php/README.md` | Component documentation |

Тестовые утверждения AL-254 проверяют package build, detached verification, artifact count, no-scientific-truth claim, missing artifact rejection, tamper rejection and invalid environment envelope. Их наличие не означает исполнение.

## 8. План EXP-130

60 сценариев; все NOT_STARTED. Включают package build/verify, source tampering, artifact completeness, envelope integrity, report equivalence, portability without DB, environment differences, no-authenticity and read-only boundary.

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

## 9. Условия приёмки

- Package contains exact AL-182 event history and head.
- Every referenced artifact is embedded as exact bytes or build fails.
- Artifact hashes and lengths match event references.
- Provenance/environment envelopes remain byte-semantically intact under canonical representation.
- Package and inner digests are deterministic.
- Verification works without source database.
- AL-182 chain and AL-252 report are independently recomputed.
- Full canonical report content matches.
- Domain-specific AL-185/AL-186 validation is not claimed until exact contracts are integrated.
- No SQL writes, event appends, memory mutations, experiment execution or knowledge promotion.
- PHP lint/focused/full suite must be run locally and recorded before PASS.
- CI/GitHub Actions remain disabled without owner approval.

## 10. Текущий статус

- PHP package codec committed: YES.
- AL-254 assertions added to focused harness: YES.
- Autoload integration: PSR-4 existing mapping; no manual registration expected.
- PHP syntax: NOT RUN.
- Focused tests: NOT RUN.
- Full suite: NOT RUN.
- Package runtime round-trip: NOT RUN.
- Database writes: NONE.
- SQL migrations: NONE.
- CI/GitHub Actions: NOT RUN.

Следующий этап — audit exact AL-185 and AL-186 source contracts, replace opaque envelope acceptance with their real validators/adapters, then run portable round-trip tests on two independently provisioned environments.
