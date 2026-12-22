# AL-AR04-257 — Криптографически подтверждённая запись человеческого решения

**Версия:** 1.0.0  
**Дата:** 2026-12-22  
**Статус:** L1 implementation authored; runtime validation NOT RUN.  
**Связанные алгоритмы:** AL-182, AL-185, AL-186, AL-254, AL-255, AL-256.  
**Принцип:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-257 принимает решение человека по конкретному AL-256 admission report, проверяет криптографическую цепочку доверия и записывает решение в уже существующий append-only AL-182 event ledger.

AL-257 не создаёт личность из display name, email или actor_id. Личность и полномочия подтверждаются только если:

1. публичный ключ доверенного корня закреплён в конфигурации deployment вне входного approval envelope;
2. сертификат субъекта подписан этим закреплённым корнем;
3. сертификат связывает subject_id, key_id, Ed25519 public key, роль, permission, scope и validity window;
4. субъект подписал точное решение своим сертифицированным ключом;
5. решение связано с конкретными request/report/target digests;
6. срок решения не истёк, nonce не использовался, а AL-182 ledger целостен;
7. append выполняется с AL-182 compare-and-swap по проверенной голове журнала.

**AL-257 фиксирует человеческое одобрение, но не выдаёт разрешение executor.** Даже при APPROVE поле `execution_authorized` остаётся false. Реальное исполнение требует отдельного AL-258.

## 2. Аудит существующих механизмов и решение об интеграции

Аудит текущего репозитория обнаружил:

- AL-182 уже допускает типы событий `AUTHORIZATION_RECORDED` и `REVIEW_DECISION_RECORDED`;
- `ExperimentEventLedger::appendEvent()` проверяет тип события, целостность входных полей, текущую голову журнала и выполняет compare-and-swap;
- AL-182 не удостоверяет личность actor_id, не проверяет подпись, полномочия, scope или семантику approval;
- AL-182 hash chain подтверждает внутреннюю согласованность истории, но не защищает от администратора, который может заменить базу и контрольные значения;
- отдельного действующего PKI, signer registry, role/permission engine, certificate revocation service или human approval record API в проверенных компонентах не обнаружено.

Поэтому AL-257 использует существующий AL-182 event type `REVIEW_DECISION_RECORDED` и не создаёт новую SQL migration, вторую event ledger или параллельную систему авторизации.

## 3. Модель доверия

### 3.1 Trust anchor

AL-257 получает Base64 Ed25519 public key доверенного корня через конструктор:

`HumanApprovalRecord(ExperimentEventLedger $ledger, string $trustAnchorPublicKeyBase64)`.

Ключ должен быть закреплён deployment administrator вне данных пользователя, запроса, сертификата и admission report. Передача произвольного root key вместе с решением уничтожила бы смысл цепочки доверия.

AL-257 не генерирует root key, не хранит private key и не выполняет enrollment. Root private key должен находиться вне IThink runtime, предпочтительно в аппаратном или ином защищённом signing environment.

### 3.2 Сертификат approver

Подписанный root-ключом certificate claims включает:

- schema_id/version;
- certificate_id;
- subject_id;
- key_id;
- public_key_base64 (Ed25519, 32 bytes);
- roles, включая `REPLAY_APPROVER`;
- permissions, включая `ithink.replay.approve`;
- exact allowlists experiment IDs, workflow IDs и target environment IDs;
- valid_from и valid_until.

Срок сертификата ограничен 90 днями. Wildcard scope не поддерживается: каждый идентификатор должен быть явно указан. Сертификат подписывается root detached Ed25519 signature по canonical JSON claims.

### 3.3 Human decision envelope

Решение подписывается private key, соответствующим ключу в root-certified certificate. Claims включают:

- schema_id/version и decision_id;
- subject_id/key_id;
- decision: APPROVE, REJECT или REQUEST_MORE_EVIDENCE;
- issued_at, expires_at;
- nonce — 32–64 случайных байта в hex-представлении;
- reason;
- request_sha256;
- admission_report_sha256;
- target_manifest_sha256 и target_environment_id;
- experiment_id;
- workflow_id и workflow_sha256;
- action = `INDEPENDENT_REPLAY_ONCE`;
- max_attempts = 1.

Решение не может разрешить другой workflow, другой target node, другой admission report или повторные попытки.

## 4. Входной контракт

`verifyAndRecord(array $input)` принимает:

- `admission_report` — полный AL-256 report, включая report_sha256;
- `replay_request` — полный AL-255 request, включая request_sha256;
- `signer_certificate` — `claims` и `signature_base64`;
- `decision_envelope` — `claims` и `signature_base64`.

Trust anchor не входит в input. Он задаётся при создании экземпляра компонента из доверенной конфигурации.

## 5. Конвейер проверки

1. Убедиться, что PHP Sodium Ed25519 verification доступен.
2. Проверить схему и статус AL-256: только `HUMAN_REVIEW_REQUIRED`.
3. Пересчитать AL-255 request digest по canonical JSON без поля request_sha256.
4. Пересчитать AL-256 report digest по canonical JSON без поля report_sha256.
5. Сверить request/report/approval_request bindings и целевой manifest digest.
6. Проверить, что source request не объявляет исполнение или авторизацию.
7. Проверить root signature сертификата закреплённым trust anchor.
8. Проверить schema, key length, сертификатные даты, срок не более 90 дней, роль, permission и allowlists.
9. Проверить Ed25519 подпись decision claims сертифицированным ключом субъекта.
10. Проверить, что decision присутствует в allowed_decisions AL-256 report.
11. Проверить точное совпадение всех scope fields и одноразового action.
12. Проверить временное окно решения: issued_at не в будущем, expires_at ещё не наступил, TTL не более 900 секунд, сертификат действителен на всём интервале решения.
13. Проверить локальную целостность AL-182 event ledger.
14. Найти nonce среди уже записанных `REVIEW_DECISION_RECORDED` событий данного experiment.
15. Сформировать immutable approval record с оригинальными claims, signatures и certificate.
16. Добавить `REVIEW_DECISION_RECORDED` через AL-182 appendEvent с текущим head hash.
17. При stale head или любом отказе append не повторять автоматически: требуется заново загрузить историю и перепроверить все входы.

## 6. Состояния решения

| Подписанное решение | human_approval_status | execution_authorized |
|---|---|---|
| APPROVE | APPROVED_REVOCATION_UNCHECKED | false |
| REJECT | REJECTED_REVOCATION_UNCHECKED | false |
| REQUEST_MORE_EVIDENCE | MORE_EVIDENCE_REQUIRED_REVOCATION_UNCHECKED | false |

`APPROVED_REVOCATION_UNCHECKED` означает, что подпись субъекта и scope прошли криптографическую проверку и решение записано, но состояние отзыва сертификата неизвестно. Это не означает, что executor проверил sandbox, что node identity аутентифицирован или что запуск разрешён текущей политикой.

## 7. Одноразовость и защита от replay

Nonce проверяется по уже загруженным AL-182 событиям данного experiment. Решение добавляется через compare-and-swap к текущей голове.

Если два параллельных запроса попытаются записать одинаковый nonce:

- оба могут прочитать одинаковую предыдущую историю;
- только один append может пройти с этим head hash;
- второй получит stale-head rejection;
- повторная попытка обязана перечитать историю, где nonce уже будет найден.

AL-257 не выполняет автоматический retry со старой головой. Это сохраняет однозначность истории и исключает повторное использование одного decision envelope в рамках данного experiment.

Уникальность nonce проверяется в пределах experiment ledger. Глобальная уникальность nonce между разными experiment namespaces не заявляется; random nonce должен иметь достаточную энтропию. decision_id дополнительно защищён глобальным UNIQUE event_id в AL-182 schema.

## 8. Сохранение доказательства

Событие `REVIEW_DECISION_RECORDED` содержит:

- полный approval record;
- digest approval record;
- nonce;
- request_sha256;
- admission_report_sha256;
- target_manifest_sha256;
- target_environment_id.

В record сохраняются сертификат, обе подписи, fingerprint закреплённого trust anchor (SHA-256) и проверочные результаты; сам root public key повторно не публикуется. Это позволяет повторно проверить подписи, когда trust anchor и сертификатная политика доступны.

AL-182 event hash связывает запись с историей. Это не внешний timestamp, не независимый signed checkpoint и не защита от privileged database rewrite.

## 9. Криптография и границы

Используется Ed25519 через PHP Sodium. AL-257 только проверяет подписи; signing keys не создаются и не используются внутри компонента.

Ограничения текущего среза:

- certificate revocation list / OCSP / key-compromise emergency revocation пока не реализованы;
- немедленный отзыв сертификата невозможен до появления отдельного подписанного revocation snapshot/adapter;
- system wall clock должен быть доверенным и защищённым от ручного перевода;
- root public key pinning и root key rotation выполняются вне компонента;
- один root trust domain используется для сертификатов данного deployment;
- проверка подписи доказывает владение закрытым ключом, но не физическое присутствие человека у компьютера;
- MFA, аппаратное подтверждение и защита от malware на клиенте не входят в AL-257;
- AL-182 локальная hash chain не доказывает подлинность записи против привилегированного администратора.

До production применения необходимы отдельная политика отзыва, защищённое root key custody, управляемое enrollment/revocation и проверяемый trusted time.

## 9.1 Граница доказанности admission report и статуса сертификата

AL-257 пересчитывает self-digest AL-256 report и сверяет его bindings, но AL-256 report в текущем контракте не имеет отдельной подписи доверенного gate. Поэтому AL-257 доказывает целостность представленного report относительно его digest, но **не доказывает, что report действительно произведён доверенным экземпляром AL-256**. Подпись человека фиксирует решение по точному digest, а не происхождение вычисления. AL-258 обязан заново выполнить AL-255 source verification и AL-256 assessment на исходном bundle и target manifest и сравнить полный report перед любым исполнением.

Сертификатная подпись и срок действия проверяются, но revocation service пока отсутствует. Поэтому результат APPROVE записывается как `APPROVED_REVOCATION_UNCHECKED`; он не становится полноценным execution permit. Аналогично проверка срока использует системные часы deployment, которые AL-257 не аутентифицирует. В record явно сохраняются `certificate_revocation_checked=false`, `trusted_time_source_authenticated=false` и `admission_report_provenance_authenticated=false`.

## 10. Запреты

AL-257:

- не создаёт или не подписывает human decision;
- не принимает неподписанные решения;
- не принимает trust anchor из пользовательского input;
- не использует display name/email как proof of identity;
- не выдаёт wildcard scope;
- не продлевает approval и не меняет target;
- не выполняет workflow;
- не запускает shell/PATH;
- не устанавливает зависимости и не обращается к сети;
- не меняет исходный experiment/run;
- не пишет отдельную SQL таблицу;
- не продвигает знания и гипотезы;
- не устанавливает execution_authorized=true.

## 11. Реализация L1

- `AGI_php/src/HumanApprovalRecord.php` — Ed25519 certificate/decision verifier и AL-182 decision recorder.
- `AGI_php/src/ExperimentEventLedger.php` — existing event append, integrity verification, CAS head; reuse without changes.
- `AGI_php/src/ReplayNodeAdmissionGate.php` — existing AL-256 report; source binding is checked again by report/request digest.
- `AGI_php/tests/al257_human_approval_record.php` — synthetic fixture harness, 11 assertion calls authored; NOT RUN.
- SQL migrations: none.
- GitHub Actions/CI: not run.

## 12. Архитектурные алгоритмы

### AL257-01 — Pinned Trust Anchor
Принимать только root public key из deployment configuration, не из approval input.

### AL257-02 — Ed25519 Availability Gate
Отказывать, если PHP Sodium Ed25519 verification недоступен.

### AL257-03 — Admission Report Digest Verification
Пересчитывать AL-256 report SHA-256 по canonical JSON.

### AL257-04 — Replay Request Digest Verification
Пересчитывать AL-255 request SHA-256 по canonical JSON.

### AL257-05 — Source/Report Binding
Сверять request digest между request, report и approval request.

### AL257-06 — Target Binding
Связывать решение с target environment ID и manifest digest.

### AL257-07 — Workflow Binding
Связывать решение с workflow ID и неизменяемым workflow definition digest.

### AL257-08 — Root-Certified Signer Key
Проверять подпись сертификата закреплённым root key.

### AL257-09 — Certificate Schema Validation
Проверять certificate schema, subject, key ID, key encoding и validity fields.

### AL257-10 — Certificate Lifetime Bound
Ограничивать срок сертификата 90 днями.

### AL257-11 — Role and Permission Check
Требовать REPLAY_APPROVER и ithink.replay.approve.

### AL257-12 — Exact Scope Allowlist
Требовать точного experiment/workflow/target membership без wildcard.

### AL257-13 — Human Decision Signature
Проверять Ed25519 подпись canonical decision claims.

### AL257-14 — Decision Allowlist
Разрешать только APPROVE, REJECT и REQUEST_MORE_EVIDENCE, указанные AL-256.

### AL257-15 — One-Operation Scope
Требовать INDEPENDENT_REPLAY_ONCE и max_attempts=1.

### AL257-16 — Decision Time Window
Проверять issued_at, expires_at, TTL ≤900 секунд и validity сертификата.

### AL257-17 — Event Ledger Integrity Gate
Требовать AL182_INTEGRITY_VERIFIED_LOCAL до записи.

### AL257-18 — Nonce Replay Detection
Искать nonce в предыдущих REVIEW_DECISION_RECORDED событиях.

### AL257-19 — Compare-and-Swap Decision Append
Добавлять решение через существующий AL-182 head CAS.

### AL257-20 — Stale-Head Abstention
Не повторять append автоматически при stale head.

### AL257-21 — Immutable Decision Evidence
Сохранять claims, signatures, certificate и digest в event payload.

### AL257-22 — Decision/Execution Separation
Даже APPROVE не переводит execution_authorized в true.

### AL257-23 — Rejection and More-Evidence Recording
REJECT и REQUEST_MORE_EVIDENCE также сохраняются как подписанные решения и потребляют nonce.

### AL257-24 — Canonical Serialization
Использовать существующий ReplayPlanValidator canonical JSON, не второй serializer.

### AL257-25 — Fail-Closed Verification
Любая ошибка digest, подписи, scope, времени, nonce или ledger блокирует запись.

## 13. Архитектурные инварианты

1. Trust anchor не поступает из approval request.
2. Trust anchor закреплён вне данных решения.
3. Root private key не доступен IThink runtime.
4. AL-257 не генерирует ключи.
5. AL-257 не подписывает решения.
6. Только Ed25519 signatures поддерживаются в текущем срезе.
7. Неизвестный криптографический алгоритм не принимается.
8. Отсутствие Sodium блокирует запись.
9. Сертификат должен иметь точную schema_id/version.
10. Сертификат подписан закреплённым root key.
11. Subject ID берётся из root-signed certificate.
12. Key ID берётся из root-signed certificate.
13. Public key берётся из root-signed certificate.
14. Сертификатный public key должен иметь точную длину Ed25519.
15. Сертификат действует не более 90 дней.
16. valid_until должен быть позже valid_from.
17. Сертификат содержит роль REPLAY_APPROVER.
18. Сертификат содержит permission ithink.replay.approve.
19. Пустые или отсутствующие allowlists не предоставляют scope.
20. Wildcard scope не поддерживается.
21. Experiment ID должен входить в allowlist.
22. Workflow ID должен входить в allowlist.
23. Target environment ID должен входить в allowlist.
24. Decision subject совпадает с certificate subject.
25. Decision key ID совпадает с certificate key ID.
26. Decision signature проверяется сертифицированным public key.
27. Подпись покрывает все decision claims через canonical JSON.
28. Неизвестное поле decision отклоняется для schema 1.0.0, чтобы не допустить скрытую семантику.
29. Решение ограничено allowed_decisions из AL-256.
30. Решение содержит точный request digest.
31. Решение содержит точный admission report digest.
32. Решение содержит точный target manifest digest.
33. Решение содержит точный target environment ID.
34. Решение содержит точный experiment ID.
35. Решение содержит точный workflow ID.
36. Решение содержит точный workflow definition digest.
37. Разрешён только INDEPENDENT_REPLAY_ONCE.
38. max_attempts строго равен 1.
39. Nonce содержит 256–512 бит hex entropy.
40. Decision ID становится AL-182 event ID.
41. Решение содержит непустое объяснение.
42. Approval TTL положителен.
43. Approval TTL не превышает 900 секунд.
44. issued_at не находится в будущем относительно проверяющего wall clock.
45. expires_at строго позже текущего времени.
46. Весь интервал решения находится внутри validity сертификата.
47. Certificate timestamps имеют явную timezone.
48. Decision timestamps имеют явную timezone.
49. AL-256 report digest пересчитывается перед записью.
50. AL-255 request digest пересчитывается перед записью.
51. Report/request/approval bindings должны совпасть.
52. Report status должен быть HUMAN_REVIEW_REQUIRED.
53. AL-256 approval request должен явно требовать human review.
54. AL-256 не должен объявлять execution authorized.
55. AL-255 request не должен объявлять execution authorized.
56. AL-255 request не должен объявлять workflow executed.
57. AL-255 request не должен объявлять replay attempted.
58. Локальная AL-182 integrity проверяется перед append.
59. Невалидная event history блокирует запись.
60. Nonce проверяется по истории текущего experiment.
61. Повторный nonce не записывается.
62. Параллельная запись защищена CAS head.
63. Stale head приводит к отказу без автоматического retry.
64. После stale head нужно повторно проверить всё решение.
65. Событие имеет тип REVIEW_DECISION_RECORDED.
66. Событие содержит полный approval record.
67. Событие содержит подписи и certificate.
68. Событие содержит digest approval record.
69. Событие содержит все привязанные digests.
70. APPROVE даёт только human_approval_status=APPROVED_REVOCATION_UNCHECKED.
71. REJECT даёт только human_approval_status=REJECTED_REVOCATION_UNCHECKED.
72. REQUEST_MORE_EVIDENCE даёт только MORE_EVIDENCE_REQUIRED_REVOCATION_UNCHECKED.
73. Любое решение потребляет nonce после успешной записи.
74. execution_authorized всегда false.
75. execution_performed всегда false.
76. replay_attempted всегда false.
77. reproduction_established не выводится.
78. AL-257 не исполняет argv или shell.
79. AL-257 не обращается к сети.
80. AL-257 не устанавливает зависимости.
81. AL-257 не создаёт SQL migrations.
82. AL-257 не изменяет AL-182 implementation.
83. AL-257 не изменяет исходный run.
84. AL-257 не продвигает знания.
85. Hash chain не считается внешней аутентификацией.
86. Подпись не доказывает физическое присутствие человека.
87. Подпись не доказывает отсутствие malware на signer device.
88. Certificate revocation пока не поддержан.
89. Root key rotation выполняется вне AL-257.
90. Trusted wall clock является deployment prerequisite.
91. Revocation snapshot должен быть отдельным подписанным механизмом.
92. Нельзя считать отсутствие revocation check доказательством отсутствия отзыва.
93. Все ошибки проверки блокируют append.
94. Ни один failure path не сообщает human approval recorded.
95. Ни один failure path не сообщает execution authorized.
96. AL-258 обязан повторно проверить approval record и scope.
97. AL-258 обязан атомарно потребить одноразовый permit.
98. AL-258 обязан независимо проверять sandbox enforcement.
99. AL-258 обязан отказать при истёкшем, отозванном или уже использованном решении.
100. Любое расширение ролей, scopes или алгоритмов требует отдельного review и тестов.
101. Проверка report_sha256 подтверждает целостность тела, но не происхождение AL-256 report.
102. Human signature связывает решение с точным report digest, но не удостоверяет, кто вычислил report.
103. AL-258 обязан повторно собрать AL-255 request и AL-256 report из source bundle и target manifest.
104. Certificate revocation status остаётся UNKNOWN_NOT_CHECKED до отдельного trusted revocation adapter.
105. APPROVED_REVOCATION_UNCHECKED не является executor permit и не может запускать workflow.

## 14. Следующий этап

AL-258 — Controlled Replay Executor:

- повторно проверить AL-255 request, AL-256 report и AL-257 signed decision;
- проверить certificate validity/revocation на момент исполнения;
- проверить точный target identity и trusted execution environment;
- обеспечить sandbox policy enforcement, а не только декларацию;
- атомарно потребить одноразовый nonce/permit до старта процесса;
- обеспечить exactly-once *authorization consumption*, но не обещать exactly-once процессное исполнение при crash;
- записать RUN_STARTED/RUN_COMPLETED/RUN_ABORTED в AL-182;
- сохранить stdout/stderr, exit code, resource observations, environment evidence и deviations;
- запретить автоматическое повторение после неопределённого состояния запуска.

AL-258 не должен начинать запуск, пока не реализованы проверяемая revocation policy и trusted sandbox adapter.

## 15. Проверки

В `AGI_php/tests/al257_human_approval_record.php` добавлены 11 синтетических assertion calls: создание исходного AL-182 experiment, проверка сертификата/решения, сохранение APPROVE, отсутствие execution authorization, защита от повторного nonce, отказ при изменённой подписи, tampered report, неверном trust root и повторная проверка ledger integrity.

Все assertions написаны, но не запускались. EXP-133 содержит 90 ручных сценариев, все NOT_STARTED. PHP lint, полный suite, CI и реальные human signatures не запускались.
