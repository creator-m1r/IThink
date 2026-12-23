# AL-AR04-256 — Допуск целевого узла для независимого воспроизведения

**Версия:** 1.0.0  
**Дата:** 2026-12-22  
**Статус:** L1 implementation authored; runtime validation NOT RUN.  
**Связанные алгоритмы:** AL-182…186, AL-185, AL-254, AL-255.  
**Принцип:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-256 оценивает, может ли конкретная целевая вычислительная среда быть передана на человеческое рассмотрение для независимого повторения уже зарегистрированного эксперимента. Компонент повторно проверяет AL-255 request, валидирует target EnvironmentManifest, использует существующий AL-186 EnvironmentIndependenceAssessor и выполняет ограниченную проверку совместимости runner и ресурсов.

AL-256 разделяет три вопроса, которые нельзя сводить к одному баллу:

1. **Совместимость:** подтверждены ли явно поддерживаемые требования к runtime и ресурсам.
2. **Независимость:** какие измерения среды совпадают, отличаются или остаются неизвестными; какие common-cause связи возможны.
3. **Допуск:** можно ли передать пакет человеку на рассмотрение либо следует удержать его до получения недостающих свидетельств.

Никакой общий independence score не рассчитывается. Структурно валидный manifest не удостоверяет истинность измерений, физическую идентичность компьютера, независимость администратора или отсутствие общей инфраструктуры.

## 2. Граница ответственности

| Существующий компонент | AL-256 использует его для |
|---|---|
| AL-255 `IndependentReplayPreparation` | повторной проверки request digest и полного source bundle |
| AL-186 `EnvironmentManifestValidator` | структурной проверки target manifest |
| AL-186 `EnvironmentIndependenceAssessor` | сравнения десяти измерений и оценки требований без scalar score |
| AL-186 `ReplayPlanValidator` | canonical JSON и неизменяемого sealed plan, уже проверенного AL-255 |
| AL-186 `WorkflowDefinitionValidator` | workflow schema, уже проверенной AL-255 |

AL-256 не создаёт второй EnvironmentManifest, второй independence assessor, новый ReplayPlan, новый package format, event ledger, SQL migration или механизм хранения решений. Он не меняет исходный AL-182 event history.

## 3. Входной контракт

Метод `ReplayNodeAdmissionGate::assess(array $input)` принимает:

- `request` — точный AL-255 replay request;
- `source_bundle` — исходный bundle, необходимый для полного повторного rebuild/verification request;
- `target_manifest` — EnvironmentManifest целевого узла, сформированный существующим capture contract.

Отсутствие любого обязательного поля, неверная форма, невалидный request, неподтверждённый digest или некорректный target manifest приводит к отказу до формирования допуска.

Target manifest должен сохранять observation envelopes: `OBSERVED`, `DECLARED`, `INFERRED`, `UNKNOWN`, `REDACTED` и другие статусы не взаимозаменяемы. Только `OBSERVED` значения используются как сравнимые наблюдения. Декларация версии не считается наблюдением установленного runtime.

## 4. Конвейер допуска

1. Проверить наличие трёх входов и их типы.
2. Вызвать AL-255 `verifyRequest()` с исходным bundle. Не доверять одному request self-digest.
3. Валидировать target EnvironmentManifest существующим AL-186 validator.
4. Из source bundle извлечь только уже связанные с request ReplayPlan, original manifest и workflow.
5. Сравнить original и target manifests существующим EnvironmentIndependenceAssessor с требованиями запечатанного ReplayPlan.
6. Оценить runner compatibility только для зарегистрированного адаптера `runner:php-cli`: наблюдаемые language=PHP, SAPI=cli и совпадающие major/minor версии.
7. Оценить только явно поддерживаемое ресурсное требование `max_memory_bytes` по OBSERVED `resource_limits.process_memory_limit_bytes`. Общий объём RAM не подменяет лимит процесса.
8. Неизвестные/неподдерживаемые runner и resource constraints получают NOT_EVALUATED/UNKNOWN и не считаются совместимыми.
9. Сверить выполнение environment requirements с результатом AL-186. `allow_unknown=true` сохраняется как явно разрешённое неизвестное наблюдение, но никогда не преобразуется в DISTINCT или доказанную независимость.
10. Вычислить итоговые статусы совместимости, независимости и admission отдельно.
11. Сформировать approval request только при `HUMAN_REVIEW_REQUIRED`.
12. Вычислить SHA-256 отчёта по canonical JSON тела отчёта до добавления поля `report_sha256`.

## 5. Статусы

### 5.1 Совместимость

- `COMPATIBLE` — все поддерживаемые проверки явно пройдены.
- `INCOMPATIBLE` — хотя бы одно наблюдаемое обязательное требование нарушено.
- `UNKNOWN` — необходимое значение не OBSERVED.
- `NOT_EVALUATED` — нет адаптера/алгоритма для конкретного runner или ограничения.

Неизвестные и неоценённые условия не считаются PASS. Неподдерживаемые resource constraints не игнорируются: они переводят общую оценку совместимости в UNKNOWN.

### 5.2 Независимость

AL-256 сохраняет исходные статусы AL-186: SHARED, DISTINCT, PARTIALLY_SHARED, PARTIALLY_KNOWN, UNKNOWN и общие причинные рёбра. Требование `INDEPENDENT` сопоставляется с наблюдаемым `DISTINCT` ровно в указанном измерении. Даже DISTINCT — это не аутентификация физически отдельного компьютера.

### 5.3 Admission

- `HUMAN_REVIEW_REQUIRED` — request повторно проверен, target manifest валиден, поддерживаемая совместимость установлена, а требования независимости совпали либо содержат явно разрешённое неизвестное.
- `HOLD` — отсутствует обязательное свидетельство, требование не совпало, совместимость UNKNOWN/NOT_EVALUATED/INCOMPATIBLE либо independence assessment неполон.
- `AL256_ADMISSION_REJECTED` — входной request/source/manifest не прошёл структурную или криптографическую проверку.

`HUMAN_REVIEW_REQUIRED` не является APPROVED. Approval request содержит только допустимые варианты решения: APPROVE, REJECT, REQUEST_MORE_EVIDENCE. Ни подпись, ни авторизация, ни запуск не создаются.

## 6. Ограниченный runner adapter

Первая реализация знает только контракт `runner:php-cli`. Для него требуются три OBSERVED поля target manifest:

- `runtime.language = PHP`;
- `runtime.sapi = cli`;
- major/minor `runtime.interpreter_version` совпадает с версией runner в frozen WorkflowDefinition.

Сравнение major/minor намеренно не утверждает совместимость расширений, ABI, системных библиотек или бинарных файлов. Эти факты остаются в независимом AL-186 assessment и требуют отдельных точных требований/адаптеров. Другие runner IDs не выводятся из argv, имени executable или PATH.

## 7. Ресурсный adapter

Поддерживается только `max_memory_bytes` и только при наличии OBSERVED целевого `resource_limits.process_memory_limit_bytes`, представленного целым числом. Сравнивается именно лимит процесса. `compute.memory_total_bytes` не является заменой доступной памяти процесса и не используется как fallback. Текущий `EnvironmentManifestBuilder` оставляет `process_memory_limit_bytes` UNKNOWN; поэтому план, содержащий `max_memory_bytes`, закономерно получает HOLD до появления доверенного capture adapter.

Любое неизвестное имя ресурсного ограничения фиксируется как NOT_EVALUATED и переводит итоговую совместимость в UNKNOWN. Невалидное значение требования должно блокировать допуск; оно не должно приводить к неявному приведению типов.

## 8. Human review request

Запрос на рассмотрение привязывается к:

- AL-255 `request_sha256`;
- `target_environment_id`;
- canonical SHA-256 target manifest;
- SHA-256 отчёта AL-256.

Он не содержит bearer token, credential, secret, команду исполнения или подпись. Решение человека должно быть отдельным последующим объектом с идентификацией субъекта, полномочием, точной областью действия, временем, одноразовой привязкой к request/report и проверяемым подтверждением. AL-256 не реализует такой объект и не считает нажатие/текстовое значение подписью.

## 9. Execution isolation — отдельный обязательный барьер

В отчёте `execution_isolation.status = NOT_ASSESSED`. Target EnvironmentManifest сам по себе не подтверждает, что executor сможет принудительно ограничить:

- сетевой доступ;
- файловую систему и рабочую директорию;
- системные вызовы и запуск дочерних процессов;
- доступ к секретам и credentials;
- CPU, память, диск, wall-clock и число попыток;
- устройства, внешние сервисы и побочные эффекты.

Перед любым реальным запуском необходимы отдельный trusted control-plane adapter, sandbox policy enforcement, проверка фактического состояния изоляции и независимая авторизация. AL-256 не имеет права подменять эти проверки декларациями workflow.

## 10. Детерминизм и provenance

- Source request повторно собирается AL-255 из полного исходного bundle.
- Target manifest валидируется до сравнения.
- Independence assessor не изменяется и не дублируется.
- Canonical JSON берётся из существующего ReplayPlanValidator.
- Report digest охватывает всё тело отчёта до поля digest; рекурсивного self-reference нет.
- Порядок исходных map-полей не должен менять digest.
- Timestamp target manifest является частью manifest digest; два разных capture observations закономерно дают разные digest.
- SHA-256 подтверждает целостность относительно представленного значения, но не подлинность источника.

## 11. Безопасность, приватность и запреты

AL-256 не читает произвольные локальные файлы, не исполняет argv/shell, не вызывает PATH, не скачивает пакеты, не подключается к внешним сервисам, не устанавливает зависимости, не записывает SQL, не добавляет AL-182 события, не сохраняет human decision и не запускает replay.

Не следует собирать hostname, machine ID, serial number, UUID или environment variables сверх явно разрешённой политики. Manifest capture остаётся отдельной операцией и обязан соблюдать AL-186 privacy contract. В AL-256 нельзя трактовать одинаковый capture tool как независимое подтверждение среды: это потенциальная общая причина наблюдения.

## 12. Реализация L1

- `AGI_php/src/ReplayNodeAdmissionGate.php` — orchestration gate.
- `AGI_php/src/IndependentReplayPreparation.php` — повторная source binding verification, reuse.
- `AGI_php/src/EnvironmentManifestValidator.php` — target schema validation, reuse.
- `AGI_php/src/EnvironmentIndependenceAssessor.php` — independence comparison, reuse.
- `AGI_php/src/ReplayPlanValidator.php` — canonicalization, reuse.
- `AGI_php/tests/al186_reproducibility_evidence.php` — добавлены восемь AL-256 fixture assertions; общий authored count этого harness — 52, execution NOT RUN.

Реализация текущего среза намеренно поддерживает один runner adapter и один resource constraint. Она не доказывает исполнимость каждого argv, наличие всех исполняемых файлов/библиотек, полную dependency closure, sandbox enforcement или физическую независимость.

## 13. Архитектурные алгоритмы

### AL256-01 — Source Request Rebinding
Повторно проверить AL-255 request на исходном bundle; не доверять request digest без rebuild.

### AL256-02 — Target Manifest Validation
Проверить schema и observation envelopes через EnvironmentManifestValidator.

### AL256-03 — Original/Target Environment Comparison
Вызвать существующий EnvironmentIndependenceAssessor; не копировать его алгоритмы.

### AL256-04 — Requirement Preservation
Передать environment requirements из sealed ReplayPlan без изменения статусов и rationale.

### AL256-05 — Unknown Preservation
Сохранить UNKNOWN, PARTIALLY_KNOWN, REDACTED, DECLARED и INFERRED как отдельные состояния.

### AL256-06 — PHP CLI Runner Matching
Сопоставить только runner:php-cli с OBSERVED PHP language, CLI SAPI и major/minor.

### AL256-07 — Unsupported Runner Abstention
Не выводить совместимость для неизвестных runner IDs.

### AL256-08 — Process Memory Constraint Check
Сопоставить max_memory_bytes только с OBSERVED process_memory_limit_bytes.

### AL256-09 — Unsupported Resource Constraint Abstention
Любое нераспознанное ограничение оставить NOT_EVALUATED и блокировать admission.

### AL256-10 — Independence Requirement Gate
Требовать совпадения всех sealed environment requirements; явно разрешённый UNKNOWN не преобразовывать в DISTINCT.

### AL256-11 — Compatibility Aggregation
INCOMPATIBLE доминирует; UNKNOWN/NOT_EVALUATED не повышаются до COMPATIBLE.

### AL256-12 — Admission State Machine
Выдавать только HUMAN_REVIEW_REQUIRED, HOLD или AL256_ADMISSION_REJECTED.

### AL256-13 — Human Review Request Construction
Создавать запрос только для HUMAN_REVIEW_REQUIRED; разрешение всегда false.

### AL256-14 — Decision Separation
Не принимать и не подписывать APPROVE/REJECT в AL-256.

### AL256-15 — Execution Isolation Non-Claim
Всегда маркировать sandbox enforcement как NOT_ASSESSED.

### AL256-16 — Target Manifest Content Digest
Вычислять canonical SHA-256 всего manifest.

### AL256-17 — Admission Report Self-Digest
Вычислять digest тела отчёта без поля report_sha256.

### AL256-18 — Claim Boundary Preservation
Все claims о физической независимости, аутентификации, запуске и воспроизведении остаются false.

### AL256-19 — Fail-Closed Input Handling
Отклонять недостающие, malformed и неподтверждённые source/target данные.

### AL256-20 — No Side Effects
Не выполнять процессы, network, package install, SQL writes, event append или filesystem mutation.

## 14. Архитектурные инварианты

1. AL-255 request обязателен и повторно проверяется из source bundle.
2. Request self-digest без source rebuild недостаточен.
3. Target manifest обязателен и проходит AL-186 schema validation.
4. Неизвестные значения не становятся OBSERVED.
5. DECLARED/INFERRED не заменяют OBSERVED.
6. AL-186 assessor остаётся единственным владельцем environment-independence semantics.
7. AL-256 не рассчитывает общий independence score.
8. SHARED и DISTINCT не являются аутентификацией физического узла.
9. Common-cause edge остаётся гипотезой возможной общей причины.
10. Все sealed requirements сохраняют исходный смысл.
11. INDEPENDENT сопоставляется только с DISTINCT в требуемом измерении.
12. allow_unknown=true не превращает UNKNOWN в независимость.
13. Неоценённое требование блокирует допуск.
14. Поддерживаемый runner требует OBSERVED runtime facts.
15. Неподдерживаемый runner не угадывается из argv.
16. PHP CLI требует language PHP.
17. PHP CLI требует SAPI cli.
18. PHP major/minor должен совпадать с frozen runner contract.
19. Patch version не объявляется эквивалентностью полного runtime.
20. Неизвестный runner status не считается PASS.
21. max_memory_bytes проверяется только по process memory limit.
22. Host total RAM не подменяет process memory limit.
23. Unknown resource constraint блокирует совместимость.
24. Некорректное resource requirement не приводится молча к числу.
25. INCOMPATIBLE имеет приоритет над UNKNOWN.
26. UNKNOWN/NOT_EVALUATED не повышаются до COMPATIBLE.
27. HUMAN_REVIEW_REQUIRED не является APPROVED.
28. Approval request не является подписью.
29. AL-256 не записывает решение человека.
30. AL-256 не выдаёт execution authorization.
31. Execution isolation всегда NOT_ASSESSED в текущем срезе.
32. Наличие network policy в workflow не доказывает enforcement на target.
33. Отсутствие side-effect declarations не доказывает отсутствие побочных эффектов.
34. Target manifest digest не удостоверяет источник измерений.
35. SHA-256 не удостоверяет физическую идентичность компьютера.
36. Capture implementation остаётся возможной общей причиной.
37. Секреты и произвольные environment variables не собираются.
38. Не собираются hostname/serial/UUID без отдельной privacy policy.
39. AL-256 не исполняет argv/shell.
40. AL-256 не вызывает PATH.
41. AL-256 не устанавливает зависимости.
42. AL-256 не обращается к сети.
43. AL-256 не пишет SQL.
44. AL-256 не добавляет AL-182 events.
45. AL-256 не изменяет original run.
46. AL-256 не создаёт replay execution record.
47. AL-256 не выносит reproduction verdict.
48. Report digest покрывает полное тело отчёта до digest field.
49. Self-digest не содержит рекурсивную ссылку на самого себя.
50. Canonicalization failures приводят к отказу.
51. Target manifest capture time входит в manifest digest.
52. Повторный capture может закономерно давать другой digest.
53. Unsupported constraints перечисляются в отчёте.
54. Incomplete assessment сохраняет причины HOLD.
55. Admission report сохраняет source request digest.
56. Approval request связан с точным target environment ID.
57. Approval request связан с target manifest digest.
58. Approval request входит в digest-covered report body; последующее human decision должно отдельно ссылаться на report_sha256, без рекурсивного поля внутри хешируемого тела.
59. Новая версия runner adapter требует отдельного тестового профиля.
60. Новый resource adapter требует явной схемы, единиц и сравнения.
61. Любой расширенный capability check должен сохранять provenance наблюдения.
62. Никакой автоматический package installation не является частью admission.
63. Неизвестное остаётся видимым в отчёте.
64. AL-256 не создаёт новую систему хранения доказательств.
65. Следующий human approval механизм должен быть отдельным компонентом.
66. Следующий executor должен отдельно подтверждать фактическую sandbox policy.
67. Все validation scenarios остаются NOT_STARTED до ручного выполнения.
68. Никакие CI/Actions не запускаются без отдельного разрешения владельца.

## 15. Ограничения и следующий этап

Текущий gate способен подтвердить только ограниченный набор наблюдаемых условий. Для расширения требуются отдельные adapters: PHP extensions/binary digests, dependency closure, OS/ABI constraints, CPU/GPU features, filesystem quotas, CPU quota, network enforcement, sandbox capabilities, hardware devices, remote services и trusted host identity.

Следующий этап — [AL-AR04-257 Human Approval Record](00AR-04_AL-AR04-257_HUMAN_APPROVAL_RECORD.md), который проверяет root-pinned Ed25519 signer certificate и подписанное решение, но сохраняет revocation/provenance uncertainty. После него требуется отдельный trusted executor AL-258; AL-257 связывает решение с report digest, но AL-258 обязан повторно получить report из исходных AL-255/AL-256 evidence. Эти компоненты не должны объединяться с AL-256.

## 16. Проверки

Восемь AL-256 assertions добавлены в AL-186/AL-255 evidence harness:

- совместимый target допускается только к human review;
- разрешённый UNKNOWN host identity не выдаётся за физическую независимость;
- approval request не авторизует исполнение;
- report self-digest воспроизводится;
- несовпадающий PHP major/minor переводит admission в HOLD; неизвестный process memory limit переводит admission в HOLD; изменение source-bound request отклоняется; повторный расчёт идентичного отчёта детерминирован.

Harness содержит 53 assertion calls; README count was reconciled against actual assertion call sites. Ни один из них не запускался в рамках этой работы. EXP-132 содержит 70 ручных сценариев, все NOT_STARTED. GitHub Actions/CI не запускались.
