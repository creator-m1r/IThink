# AL083-SW-DATA — Машинно-читаемые контракты программных изменений и семантика переходов

**Профиль:** AL083-SW-PROFILE-001  
**Идентификатор спецификации:** AL083-SW-DATA-001  
**Владелец:** AL-AR04-083  
**Версия:** 1.0.0-draft  
**Дата:** 2026-12-23  
**Статус:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Схема:** \`schemas/change-control/al083-sw-contracts.schema.json\`  
**Основание:** AL083-SW, Research 236, JSON Schema Draft 2020-12  
**Нормативное правило:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`

---

## 1. Назначение

Документ определяет типизированную модель данных, связи, семантические ограничения и правила переходов для программного профиля AL083-SW. Цель — сделать программное изменение машиночитаемым и проверяемым без смешивания независимых фактов:

- какое требование инициировало изменение;
- какой AL-083 ChangeRecord владеет им;
- какой репозиторий и какие исходные ревизии затронуты;
- какие файлы и объекты фактически изменены;
- какие требования и архитектурные владельцы затронуты;
- кто и каким инструментом внёс вклад;
- какие проверки реально выполнены;
- кто одобрил точный кандидат и в пределах каких полномочий;
- из какого source revision, build definition и dependency closure получен артефакт;
- какой пакет запечатан для выпуска;
- куда он был направлен, что реально установлено и что наблюдалось после установки;
- какое восстановление фактически состоялось.

Эта спецификация является контрактом данных и семантики. Она не реализует validator, database, event store, signature service, build service, deployment controller или approval service.

## 2. Архитектурная граница

1. **AL-083 остаётся единственным владельцем жизненного цикла изменений.** Все записи этого документа — дочерние артефакты и свидетельства одного родительского ChangeRecord.
2. **Нет второго реестра.** \`SoftwareChangePackage\` — агрегирующий документ/представление, не отдельная система заявок, approvals или состояний.
3. **Нет собственной истории событий.** Источники событий и история остаются у канонических владельцев AL-130/182 и соответствующих доменных процедур. Здесь определены только ссылки и необходимые семантические условия.
4. **Нет нового права на изменение.** Наличие валидного JSON не даёт разрешения на commit, merge, build, release, migration, deployment или rollback.
5. **Нет автоматической самомодификации.** Внутренний исполнитель может подготовить candidate и доказательства, но не расширяет собственные полномочия и не утверждает собственное изменение.
6. **Один разум.** Модели, инструменты, workers, репозитории и сборщики являются средствами и источниками данных одной Cognitive Identity, а не самостоятельными субъектами разума.
7. **Канонические владельцы сохраняются.** AL-129 владеет branch merge/reconciliation; AL-390 — read-only архитектурной непрерывностью; AL-330 — только заявленным жизненным циклом знаний/моделей; AL-083 — change governance.
8. **Внешние форматы не переизобретаются.** Для attestation и build provenance используются совместимые внешние структуры там, где они подходят; локальная обёртка не объявляется заменой in-toto/SLSA.

## 3. Состав контракта

Машинно-читаемая схема определяет шестнадцать корневых типов:

1. \`SoftwareChangePackage\` — агрегирующая запись конкретного программного изменения.
2. \`RepositoryIdentityRecord\` — идентичность репозитория и наблюдения его enforcement-настроек.
3. \`SourceRevisionBinding\` — точная привязка baseline и candidate source revisions.
4. \`ChangedArtifactManifest\` — полный состав изменённых исходных объектов.
5. \`AuthorshipAndContributionRecord\` — человеческий, модельный и инструментальный вклад с provenance.
6. \`RequirementTraceMap\` — трассировка требований, артефактов, проверок и выходов.
7. \`ArchitectureImpactClosure\` — затронутые компоненты, домены влияния и receipts владельцев.
8. \`DependencyAndLicenseManifest\` — зависимости, версии, digests, лицензии, уязвимости и SBOM reference.
9. \`VerificationEvidenceBundle\` — результаты фактически исполненных проверок.
10. \`HumanDecisionBinding\` — решение человека, привязанное к точному кандидату и scope.
11. \`BuildProvenanceRecord\` — происхождение конкретных выходов сборки.
12. \`MigrationSafetyEnvelope\` — условия, backup, совместимость и границы recovery для миграций.
13. \`ReleaseManifest\` — точный состав пакета выпуска.
14. \`ValidationAssessmentReceipt\` — неизменяемая оценка результата валидации, фаз, проверок, invalidation, blockers и transition eligibility.
15. \`PolicyBundleRecord\` — неизменяемая версия нормативного набора правил, приоритетов, transition matrix и exception policy.
16. \`PolicyExceptionBinding\` — отдельное, ограниченное по scope и сроку исключение из конкретного waivable rule.

Общие типы \`Digest\`, \`EvidenceRef\`, \`IdentityClaim\`, \`ChangeRecordRef\`, \`RepositoryRef\`, \`RevisionRef\` и \`RecordHeader\` повторно используются через \`$defs\`. Они не являются самостоятельными хранилищами.

### 3.1. RecordHeader

Каждая запись содержит:
- \`recordKind\` — неизменяемый тип записи;
- \`recordId\` — уникальный в рамках домена идентификатор;
- \`recordVersion\` — версия содержимого по SemVer;
- \`createdAt\` — время создания с timezone;
- \`createdBy\` — claim о субъекте создания и состоянии аутентификации;
- \`parentChangeRecord\` — ссылка на канонический ChangeRecord AL-083;
- \`supersedes\` — необязательная ссылка на запись, которую эта запись заменяет;
- \`evidenceRefs\` — ссылки на первичные свидетельства.

RecordHeader не доказывает подлинность creator, точность времени или неизменность содержимого. Эти свойства требуют отдельной проверки источника и доверенной attestation.

### 3.2. Digest

В текущем профиле структурно определён SHA-256:
- \`algorithm = "sha256"\`;
- \`value\` — ровно 64 lowercase hexadecimal characters.

Digest означает отпечаток определённой последовательности байтов по указанной процедуре. Он не означает, что объект безопасен, корректен, авторизован, полон или получен доверенным способом.

Не допускается:
- сравнивать digest, вычисленные для разных представлений одного объекта, без указания canonicalization;
- подменять digest коротким commit abbreviation;
- считать branch name, PR number, tag или release label содержимым объекта;
- использовать digest одного объекта как digest другого объекта (например, tree digest как package digest).

### 3.3. EvidenceRef

Ссылка содержит тип, ID, версию и content digest целевой записи. Ссылка не копирует содержимое и не создаёт независимую запись.

Проверяющий обязан:
1. разрешить ссылку к каноническому источнику;
2. получить указанную версию;
3. вычислить digest по объявленной процедуре;
4. сравнить digest с ссылкой;
5. проверить полномочия и происхождение источника;
6. проверить, не superseded/revoked/expired ли запись;
7. проверить совместимость записи с конкретным candidate и ChangeRecord.

Недоступная ссылка — UNKNOWN, не PASS. Отсутствующая ссылка — MISSING, не NOT_APPLICABLE.

### 3.4. IdentityClaim

\`IdentityClaim\` — claim о субъекте, а не сертификат личности. \`AUTHENTICATED\` разрешается только при наличии \`authenticationEvidence\`, которое проверено по соответствующей политике доверия. \`displayLabel\` не является идентификатором полномочий.

Типы субъектов:
- HUMAN;
- SERVICE;
- MODEL;
- TOOL;
- UNKNOWN.

Model/tool contribution не становится человеческим авторством; авторство не становится approval; approval не становится ответственностью за исполнение.

## 4. Типизированные записи

### 4.1. SoftwareChangePackage

Агрегирует ссылки на:
- родительский ChangeRecord;
- repository identity;
- source revision binding;
- artifact manifest;
- authorship/contribution record;
- requirement trace map;
- architecture impact closure;
- dependency/license manifest;
- verification bundles;
- human decisions;
- build provenance records;
- release manifests;
- migration envelope при наличии миграции;
- переходные свидетельства;
- открытые обязательства.

\`currentState\` — проекция текущего состояния из канонической истории, а не самостоятельный изменяемый truth source. Если проекция расходится с историей, история и owner receipts имеют приоритет; пакет переводится в CONFLICTED/UNKNOWN до разрешения.

### 4.2. RepositoryIdentityRecord

Содержит stable repository ID, provider и canonical URI. \`ownerAndName\` является удобным locator, не stable identity.

\`enforcementObservations\` раздельно фиксируют:
- OBSERVED_ENABLED;
- OBSERVED_DISABLED;
- NOT_OBSERVED;
- INACCESSIBLE;
- UNKNOWN.

Нельзя выводить OBSERVED_ENABLED из наличия AGENTS.md, README, CODEOWNERS без наблюдения конкретного server-side control. Нельзя выводить OBSERVED_DISABLED из ошибки доступа. В каждом observation обязательны control name, фактическое наблюдение, состояние evidence и ссылка на источник, если он доступен.

### 4.3. SourceRevisionBinding

Содержит:
- repository identity reference;
- exact base commit SHA и tree SHA;
- exact candidate commit SHA и tree SHA;
- parent commit lineage;
- mutable ref names только как дополнительную навигацию;
- diff digest;
- состояние binding.

\`BOUND\` допустим только после проверки, что candidate действительно основан на заявленном base и diff рассчитан между этими точными ревизиями. Неоднозначная или неполная parent lineage означает INCOMPLETE/UNKNOWN.

Изменение branch ref само по себе не меняет уже зафиксированную ревизию. Новая ревизия candidate требует новой SourceRevisionBinding и новой проверки зависимых свидетельств.

### 4.4. ChangedArtifactManifest

Каждая запись объекта содержит path, operation, objectKind, старые/новые object IDs и digest, patch digest, размер, reviewability и generatedBy при наличии.

Полный manifest включает:
- added, modified, deleted, renamed, moved;
- generated code and generated outputs;
- binaries and resources;
- submodules and LFS pointers;
- schema and migration files;
- dependency/lockfiles;
- configuration and workflow files;
- documentation and policy artifacts.

\`UNCHANGED_CONTEXT\` разрешён только как явно маркированный контекст, не как изменённый объект. Manifest digest охватывает детерминированно упорядоченный полный список записей и их полей. Порядок в массиве не должен зависеть от случайного порядка обхода файловой системы.

Отсутствующий blob, неразрешённый rename, скрытый generated output или бинарный объект без способа проверки оставляет manifest INCOMPLETE.

### 4.5. AuthorshipAndContributionRecord

Запись фиксирует вклад человека, модели, инструмента или службы, связанный с конкретной source revision. Contribution kind и disclosure state разделены: факт использования модели не означает, что вся работа создана моделью; commit actor не доказывает автора каждой строки; reviewer не становится автором; ни один contributor не получает approval authority из факта вклада.

Каждый contribution может ссылаться на конкретные artifact paths и provenance evidence. Неизвестное или частичное происхождение остаётся явно неразрешённым.

### 4.6. RequirementTraceMap

Для каждого requirement сохраняются owner reference, invariant references, artifact paths, review criteria, verification check IDs, release artifact names и trace state. Карта должна быть двунаправленной: каждый обязательный requirement имеет артефакт/проверку либо OPEN/UNKNOWN, а каждый изменённый artifact объяснён требованием или явным rationale.

Необъяснённый diff не удаляется из карты. Пустая карта не считается полным покрытием.

### 4.7. ArchitectureImpactClosure

Содержит прямые, транзитивные и потенциальные зависимости, затронутые домены (API, schema, data, memory, skills, identity, policy, permissions, security, privacy, safety, performance, resources, failure, build/release), владельца и его receipt, состояние оценки и rationale.

Исключение компонента требует обоснования. Отсутствие найденной связи не является доказательством отсутствия влияния. Неразрешённые зависимости сохраняются в closure.

### 4.8. DependencyAndLicenseManifest

Для каждой зависимости фиксируются имя, точная версия, package URL/source URI, digest, scope (direct/transitive/build/runtime/development), license expression/state, vulnerability state и provenance reference.

Completeness указывает, что именно охвачено: COMPLETE_WITHIN_DECLARED_SCOPE, PARTIAL, UNKNOWN или NOT_CREATED. SBOM reference — ссылка на внешний документ SPDX/CycloneDX, а не утверждение, что SBOM автоматически полон или безопасен.

Unknown license/vulnerability state не преобразуется в «чисто». Уязвимость не исчезает из-за того, что сканер недоступен.

### 4.9. MigrationSafetyEnvelope

Содержит migration ID/digest, from/to schema versions, preconditions, data inventory reference, backup reference/state, forward/rollback/compensation procedure references, mixed-version compatibility state, recovery state, destructive flag, data preservation criteria и execution state.

VERIFIED_RESTORABLE отличается от CREATED_NOT_RESTORED; COMPENSATION_ONLY отличается от REVERSIBLE_VERIFIED; NOT_AUTHORIZED отличается от NOT_RUN. Наличие migration script или backup file не доказывает восстановимость. Для C7 требуется соответствующий L4 допуск AL-083.

### 4.10. VerificationEvidenceBundle

Содержит точную candidate binding, заранее закреплённый plan reference, execution mode, environment reference и per-check outcomes.

Допустимые состояния:
- PASS;
- FAIL;
- PARTIAL;
- BLOCKED;
- UNKNOWN;
- NOT_RUN;
- NOT_APPLICABLE_WITH_REASON.

Каждая проверка привязана к exact candidate commit SHA. Для исполнявшихся проверок фиксируются команда, время, exit code, log digest и output references там, где применимо. Для непроведённых — NOT_RUN и причина, если известна.

Правила:
- NOT_RUN никогда не преобразуется в PASS;
- exit code 0 не доказывает семантическую корректность;
- local PASS не является CI PASS;
- skipped test не исчезает из знаменателя;
- flaky/conflicting results остаются видимыми;
- результат с другого commit/tree является STALE/MISMATCH;
- отсутствие логов ограничивает воспроизводимость и силу утверждения.

### 4.11. HumanDecisionBinding

Решение должно быть привязано к:
- точной candidate revision reference;
- candidate digest;
- base revision;
- scope;
- target branch/environment;
- decision maker identity;
- authority evidence;
- decision timestamp;
- expiry, если применимо;
- conditions;
- signature evidence, если оно реально существует;
- supersession/revocation link.

Decision values:
- APPROVE;
- REJECT;
- REQUEST_MORE_EVIDENCE;
- REVOKE;
- EXPIRE.

Decision scopes:
- REVIEW_ACCEPTANCE;
- MERGE_ONLY;
- RELEASE_ONLY;
- DEPLOY_ONLY;
- MIGRATION_ONLY;
- POLICY_CHANGE;
- OTHER_EXPLICIT_SCOPE.

Нельзя считать \`APPROVE\` универсальным разрешением. Решение MERGE_ONLY не даёт разрешения на release/deploy. Решение для candidate A не распространяется на candidate B. Наличие signatureEvidenceRef не доказывает валидность подписи, доверие к ключу, отсутствие отзыва ключа или полномочия подписанта.

### 4.12. BuildProvenanceRecord

Содержит source revision reference, builder identity, digest build definition, toolchain, materials, external parameters digest, outputs и trust assessment.

Для каждого output обязательны name, media type и digest. Если один build производит несколько outputs, каждый имеет собственный digest.

\`provenanceTrust\`:
- TRUSTED_VERIFIED;
- AUTHENTICATED_LIMITED;
- SELF_ASSERTED;
- UNVERIFIED;
- UNKNOWN.

Это оценка доказательной силы, не SLSA level. Ни одна запись не получает TRUSTED_VERIFIED только потому, что JSON schema прошла валидацию или attestation self-signed неизвестным ключом.

\`reproducibility\` отдельно фиксирует:
- REPRODUCED_MATCH;
- REPRODUCED_MISMATCH;
- NOT_ATTEMPTED;
- NOT_APPLICABLE_WITH_REASON;
- UNKNOWN.

Повторяемость сборки и доверенность provenance — разные свойства.

### 4.13. ReleaseManifest

Содержит release version, source revision, build provenance, package digests, SBOM references, signature references, migration reference, target environments, release state и known limitations.

\`SEALED\` означает, что точный release candidate был собран и зафиксирован в пределах установленного процесса. Это не означает deployment или acceptance.

SBOM reference должен быть привязан к конкретному package digest. SBOM от предыдущего релиза, даже если версия похожа, не является доказательством состава текущего пакета.

### 4.14. ValidationAssessmentReceipt

ValidationAssessmentReceipt фиксирует результат конкретного запуска AL083-SW-VALIDATOR-001. Это typed assessment, а не approval, merge event, build receipt, release authorization или deployment receipt.

Запись содержит:
- точный request ID, parent ChangeRecord и SoftwareChangePackage reference;
- exact candidate binding и context digest;
- schema, validator specification/implementation, exact PolicyBundleRecord reference and trust-store references;
- nested PolicyDecisionReceipt with policy context digest, evaluator identity, per-rule results, precedence trace, exception references, mandatory gate vector and transition eligibility;
- requested transition и execution mode;
- evaluation time и состояние источника времени;
- фазовые receipts и индивидуальные CheckResult;
- dependency graph digest и invalidation state;
- список stale evidence;
- eligibility projection;
- blockers с reason code, canonical owner, required evidence и resolution state;
- explanation nodes, связывающие conclusion → gate → check → evidence → source;
- limitations, unresolved questions и superseded assessment reference.

PolicyDecisionReceipt обязателен для каждой ValidationAssessmentReceipt, использующей policyRef. Он связывает конкретный policy bundle и frozen policy context digest с evaluator version, applicable rule IDs, typed per-rule results, precedence trace, exception references, mandatory gates, final policy outcome и transition eligibility. Вложенный NormativeTraceAssessment обязателен и должен иметь тот же sourceSnapshotDigest, что и PolicyBundleRecord; он содержит source bindings, requirement results, coverage vector, unmapped mandatory requirements, source conflicts и stale dependencies. ALLOW_ELIGIBILITY не является человеческим approval или разрешением выполнить действие.

Каждый CheckResult сохраняет typed outcome: PASS, FAIL, PARTIAL, BLOCKED, UNKNOWN, NOT_RUN, STALE, REVOKED, CONFLICT или NOT_APPLICABLE_WITH_REASON. Summary не скрывает вектор результатов и не превращает отсутствие доказательств в PASS.

Каждый blocker обязан содержать причину, описание, состояние owner routing и resolution state. WAIVED_BY_AUTHORIZED_OWNER допустим только при наличии отдельного authority-bound evidence и применимой политики; простое текстовое пояснение не является waiver.

ExplanationNodes связываются через parentNodeId; циклы запрещены семантическим validator. Порядок отображения задаётся явно и не меняет фактическую причинную зависимость.

ValidationAssessmentReceipt append-only и supersedable. Изменение candidate, schema, policy, trust store или dependency context требует новой оценки; старая запись сохраняется со статусом STALE/SUPERSEDED. Receipt записывается только в существующую каноническую линию AL-083.

### 4.15. PolicyBundleRecord

PolicyBundleRecord является версионируемым policy artifact в evidence lineage существующего AL-083 ChangeRecord. Он не создаёт независимый policy registry.

Обязательные поля:
- policyId и policySemanticsVersion;
- lifecycleState;
- policyScope;
- priorityClasses;
- rules;
- transitionRules;
- exceptionRules;
- precedencePolicy;
- evaluationLimits;
- effectiveAt;
- nonWaivableRuleIds;
- sourceSnapshotCommitSha, sourceSnapshotTreeSha and sourceSnapshotDigest;
- normativeSourceBindings and normativeRequirementBindings;
- sourceHierarchy as evidence-backed partial-order SourceAuthorityRelation records;
- traceCompletenessPolicy and source authority conflict references.

Каждый PolicyRule содержит ruleId/version, domain, scope, priorityClass, effect, declarative condition tree, required evidence/checks/owner domains, unknownBehavior, canonical owner reference, нормативные requirement IDs и source binding IDs, rationale, waivable flag, mandatory flag и временные границы.

TransitionRule фиксирует fromStates, requestedTransition, targetState, actor classes, required rule IDs, evidence kinds, owner domains, human decision scope, mandatory checks, prohibited predecessor states, freshness, unknown behavior, rollback/compensation requirements и non-waivable flag.

PolicyScope обязан явно описывать repository, artifact classes, transitions, environments, risk classes и owner domains. Отсутствие селектора не является wildcard. Wildcard требует явного разрешения и owner-defined maximum scope.

Условия являются декларативным ограниченным AST. Исполняемый код, shell, SQL, сетевые вызовы, файловые side effects, dynamic imports, callbacks и произвольная загрузка плагинов не допускаются. Семантический validator обязан проверять соответствие operator/nodeType/operand, арность ALL/ANY/NOT, уникальность rule IDs, ссылки owner/source, временные интервалы, отсутствие policy dependency cycles и точную привязку scope.

Приоритеты фиксированы:
P0 Constitution/identity/non-negotiable safety;
P1 binding law/rights;
P2 canonical owner governance;
P3 project/repository;
P4 change-specific;
P5 advisory.
Низший класс не может отменять высший. Конфликт mandatory правил одного класса даёт CONFLICT. Специфичность scope не повышает authority.

Поле sourceHierarchy является набором явных SourceAuthorityRelation (PRECEDENCE_OVER, SUBORDINATE_TO, SAME_AUTHORITY_DOMAIN, DOMAIN_SPECIFIC, NO_PRECEDENCE_DECLARED, CONFLICTING_DECLARATIONS), а не отсортированным списком классов. Каждая relation ссылается на доказательства исходного источника, область действия и состояние разрешения. Отсутствие ребра не означает автоматически ни равенство, ни подчинение; неразрешённый конфликт даёт CONFLICT.

PolicyBundleRecord lifecycle: DRAFT → OWNER_REVIEW → HUMAN_AUTHORIZED → SCHEDULED → ACTIVE → SUPERSEDED/REVOKED/EXPIRED/WITHDRAWN. Lifecycle является проекцией авторизованной append-only истории, а не произвольно редактируемым полем.

### 4.16. PolicyExceptionBinding

PolicyExceptionBinding представляет отдельное ограниченное исключение; оно не изменяет исходное правило или policy bundle.

Обязательные поля:
- exact PolicyBundleRecord reference;
- ruleId;
- targetPackageRef и candidateDigest;
- requestedTransition и exceptionScope;
- reason и riskAssessment;
- compensatingControlRefs;
- requestedAt/effectiveAt/expiresAt;
- maxUses и useCount;
- state;
- authorityEvidenceRef и humanDecisionRef.

Состояния: REQUESTED, GRANTED, REJECTED, REVOKED, EXPIRED, CONSUMED, SUPERSEDED.

Семантическая проверка подтверждает, что rule действительно waivable, исключение не касается non-waivable P0/P1/P2 constraint, approver имеет полномочия, decision привязан к точным policy/rule/candidate/operation digests, compensating controls доказаны, срок и число использований не превышены, exception не отозван и не потреблён.

PolicyExceptionBinding не может выдавать полномочия самому инициатору, ИИ или evaluator, менять Конституцию/identity boundary, обходить обязательное человеческое решение, скрывать evidence либо удалять audit history. Снятие блокировки текстовым комментарием не является исключением.

### 4.17. NormativeSourceBinding

NormativeSourceBinding закрепляет точный источник требования: repository identity, commit/tree, path, Git blob SHA, content digest, digest algorithm, source version/status, authority class, owner domain и source clause anchors. Source clause хранит locator, digest исходного фрагмента, heading path, список requirement IDs, sourceSegmentIds, structureNodeIds и classificationCoverage. Каждый source segment сохраняет точные byte/page/cell coordinates, raw digest, extraction method/version, source order, completeness state и исходный контекст. Неразобранные и unclassified блоки остаются в inventory.

Source status и authority class — разные измерения. Наличие файла не доказывает нормативную активность; PROPOSED/DRAFT/RESEARCH/EXAMPLE не становятся NORMATIVE_ACTIVE по желанию автора policy. Git blob SHA идентифицирует объект репозитория, но не является доказательством подписи или авторизации.

### 4.18. NormativeRequirementBinding

NormativeRequirementBinding связывает стабильный NTR requirement ID и его версию с точным source binding и source anchor. Запись содержит тип требования, authority class, нормативный уровень либо UNRESOLVED, digest исходного текста, точные sourceSegmentIds и structureNodeIds, parent/child ARU identities, parseAlternativeIds, logicalDependencyRefs, deontic modality, semantic interpretation, applicability, owner domain/evidence, semantic preservation assessment, extraction assessment reference, decomposition/interpretation state, policy rule IDs, transition rule IDs, required evidence/check IDs, mapping status, waivability/non-waivability, exception authority и validation scenario IDs.

Интерпретация не заменяет исходный текст. Любое расширение, сужение, перенос, разделение, объединение или изменение смысла должно иметь собственную трассу и owner review.

### 4.19. NormativeTraceAssessment

NormativeTraceAssessment — read-only результат сопоставления frozen source snapshot, clauses, source segments, structure graph, extracted requirement candidates, atomic requirement units, semantic-preservation assessments, owners, policy rules, transition gates и evidence. Он включает source snapshot digest/commit/tree, extraction assessments, exact source bindings, per-requirement results, multidimensional coverage vector, unresolved gaps, unmapped mandatory requirements, source conflicts, stale dependencies, owner routing и explanation graph.

Coverage vector содержит отдельные измерения source inventory, clause extraction, requirement identity, owner, policy rule, transition gate, evidence/check, exception authority, validation scenario и enforcement observability. Denominators, exclusions и причины исключений обязательны. Один процент покрытия не может скрывать незакрытое обязательное требование.

Completeness outcomes: COMPLETE_FOR_DECLARED_SCOPE, PARTIAL_WITH_EXPLICIT_GAPS, BLOCKED_BY_UNMAPPED_MANDATORY, CONFLICTED_BY_SOURCE_AUTHORITY, UNKNOWN_SOURCE_INVENTORY, STALE_SOURCE_SNAPSHOT, NOT_ASSESSED.

PolicyDecisionReceipt обязан включать NormativeTraceAssessment и sourceSnapshotDigest. Любое применимое mandatory requirement без точной трассы, владельца или допустимого owner-routed human-review obligation блокирует eligibility.


### 4.20. SourceTextSegment

SourceTextSegment — неизменяемая производная ссылка на точный диапазон исходного материала. Обязательны segmentId, sourceBindingId, sourceClauseId, locator kind, start/end coordinates, coordinateSystem, rawTextDigest, structuralKind, sourceOrder, extractionMethod, extractorVersion и completenessState. Для каждого сегмента сохраняется исходный текст или sourceTextRef; декодированный/OCR текст не подменяет исходные байты/изображение. PDF page/region, таблица/строка/ячейка, JSON pointer, XML path и AST node имеют разные типы locator. Segment может быть PARTIAL, UNSUPPORTED, UNCLASSIFIED, TRUNCATED или UNKNOWN; отсутствие сегмента не интерпретируется как отсутствие требования.

### 4.21. NormativeStructureNode

NormativeStructureNode представляет структурный элемент документа и его parent/child/order relations. Типы включают DOCUMENT, SECTION, CLAUSE, PARAGRAPH, LIST_ITEM, TABLE, TABLE_ROW, TABLE_CELL, NOTE, WARNING, EXAMPLE, DEFINITION, FORMULA, FIGURE, FOOTNOTE, ANNEX, CROSS_REFERENCE, CODE_BLOCK и UNCLASSIFIED_BLOCK. Для таблиц сохраняются row/column headers, merged-cell context, caption и footnote references. Структурный узел не определяет нормативную силу.

### 4.22. RequirementParseAlternative

RequirementParseAlternative хранит отдельную интерпретацию спорной конструкции: candidate ID, semantic expression, exact source segments, ambiguity state, rationale, assumptions и status. Несколько альтернатив сохраняются одновременно. Ни parser confidence, ни голосование моделей не выбирают авторитетную трактовку.

### 4.23. AtomicRequirementUnit

AtomicRequirementUnit — дочерняя единица проверки, сохраняющая parent requirement ID/version, unit ID/version, source spans, deontic modality, subject, predicate, target object, required result, applicability, scope, exceptions, logicalContextPath, quantifiers, numeric/temporal constraints, evidence/verification obligations, dependencies и decomposition rationale. ARU не является новым источником нормативной силы или отдельным requirement registry. Родительское обязательство считается покрытым только при закрытии всех обязательных дочерних ветвей согласно исходной логике.

### 4.24. SemanticPreservationAssessment

SemanticPreservationAssessment сравнивает оригинал и производную интерпретацию по dimensionResults. Каждое измерение содержит dimension, typed status, sourceSegmentIds, targetFieldPaths, rationale и при необходимости reviewerRef. Статусы: PRESERVED, PARTIALLY_PRESERVED, OMITTED, DISTORTED, INVENTED, UNRESOLVED, NOT_PRESENT, NOT_APPLICABLE_WITH_REASON. Outcome не может быть PASS при обязательном OMITTED/DISTORTED/INVENTED/UNRESOLVED. Coverage ratios диагностические и не заменяют dimension results.

### 4.25. RequirementExtractionAssessment

RequirementExtractionAssessment фиксирует frozen source snapshot, parserSemanticsVersion, source bindings, source segments, structure nodes, parse alternatives, requirement candidates, atomic units, preservation assessments, coverageVector, unresolvedGaps, completenessOutcome и время. Это immutable assessment внутри существующей AL-083 evidence lineage; он не создаёт второй Change Registry и не является командой консолидации в AL-074.


### 4.26. SemanticRoleBinding

SemanticRoleBinding связывает участника пропозиции с семантической ролью, entity reference и точными sourceSegmentIds. resolutionState различает EXPLICIT, COREFERENCE_RESOLVED, ELLIPTICAL_INFERENCE, AMBIGUOUS и UNRESOLVED; provenanceKind отделяет SOURCE_EXPLICIT от SOURCE_IMPLICIT, OWNER_INTERPRETATION, MODEL_INFERENCE и UNKNOWN. Восстановленная по контексту роль не маскируется под явно записанную.

### 4.27. DiscourseRelation

DiscourseRelation фиксирует причинные, целевые, условные, контрастные, уступительные, последовательные, временные, речевые, эпистемические, определительные, кореферентные и групповые связи. Она сохраняет source spans, target refs, speaker, epistemic status, provenance kind и resolution state. Цитируемое мнение, гипотеза, пример или вывод модели не превращается автоматически в утверждение автора или нормативное требование.

## 5. Канонизация, digest и подпись

### 5.1. Разделение четырёх операций

1. **Structural validation:** объект соответствует JSON Schema.
2. **Canonicalization:** определено однозначное представление байтов для хеширования/подписи.
3. **Digest verification:** фактический digest совпадает с заявленным.
4. **Authentication/authorization verification:** подпись, субъект, ключ, доверие, полномочие и scope подтверждены соответствующим владельцем.

Успех предыдущего пункта не доказывает следующий.

### 5.2. Канонизация JSON

Для будущего вычисления digest JSON-записей предлагается RFC 8785 JCS как кандидат на единое каноническое представление. Это решение требует отдельного утверждения владельцем AL-083 до реализации. До утверждения нельзя предполагать, что произвольный JSON serialization является canonical.

Требования к будущему профилю:
- запрет duplicate object member names;
- сохранение Unicode string values без нормализации, если это меняет байты/значение;
- детерминированная сортировка property names по JCS;
- соблюдение I-JSON ограничений;
- числовые величины, не представимые безопасно в interoperable JSON number, сериализуются строкой с отдельным типом/единицей;
- digest вычисляется над canonical bytes, а не над self-referential полем digest;
- signature envelope хранится отдельно от подписываемого payload либо исключается по точному правилу.

JCS — Informational RFC, а не утверждение о криптографической безопасности всего процесса.

### 5.3. Self-reference и digest graph

Запись не должна включать собственный digest в тот же payload, который хешируется. Внешняя ссылка/attestation может связывать:
- canonical record bytes;
- digest;
- signer identity;
- signature envelope;
- signing time/verification metadata.

Для связанных записей строится DAG ссылок. Циклические digest references запрещены. Если две записи должны взаимно ссылаться, создаётся отдельный relation/attestation record, не самоссылочный digest.

## 6. Семантика межзаписных проверок

JSON Schema проверяет форму и локальные ограничения. Следующие проверки требуют семантического validator, который в этой спецификации не реализован:

1. \`parentChangeRecord.ownerId = AL-AR04-083\` и точное совпадение ID/revision с канонической записью.
2. Все EvidenceRef разрешаются и их digest совпадают.
3. \`SourceRevisionBinding.repositoryIdentityRef\` относится к тому же repository, что и candidate.
4. Candidate commit действительно descendant от заявленного base либо lineage имеет явно одобренное исключение.
5. Diff digest рассчитан именно для пары base/candidate.
6. Manifest покрывает полный tree diff; все пути нормализованы и уникальны в пределах snapshot.
7. Каждый changed artifact имеет requirement/impact/review routing либо явное объяснение отсутствия.
8. Verification bundle привязан к тому же candidate digest, что и пакет.
9. Каждый check result связан с конкретным commit; смешение ревизий запрещено.
10. \`HUMAN_APPROVED\` требует APPROVE от HUMAN с аутентифицированной идентичностью и проверенным authority scope.
11. Approval scope включает требуемый переход; более узкий scope не расширяется.
12. Decision не истёк, не отозван, не superseded и не относится к другой ревизии.
13. Build provenance source revision совпадает с approved/merged source revision.
14. Все build materials перечислены в пределах заявленной полноты; отсутствующие материалы отражаются явно.
15. Output digest совпадает с фактическим package digest.
16. ReleaseManifest package digest совпадает с build output digest.
17. SBOM subject digest совпадает с package digest.
18. Release target environment входит в разрешённый scope.
19. Deployment observation относится к тому же release digest и target.
20. Recovery/rollback evidence проверяет фактическое состояние после операции, а не только наличие плана.



### 6.1. Policy contract semantic closure

- Every \`PolicyBundleRecord\` has unique rule IDs within its version and resolves every owner/source/policy dependency to exact references and digests.
- Every policy rule's condition AST is type-correct: PREDICATE has exactly one supported operator and compatible operand; ALL/ANY have at least one child; NOT has exactly one child; unsupported operators are BLOCKED.
- Every \`TransitionRule\` resolves all required rules/checks/owners and names an explicit source/target state.
- A policy scope omission never becomes an implicit wildcard.
- Precedence is fixed P0→P5; same-class mandatory contradiction is CONFLICT; advisory cannot satisfy mandatory gates.
- Policy lifecycle is reconstructed from authorized history; a raw ACTIVE enum without activation evidence is not active.
- Policy bundle self-authorization and cyclic policy dependencies are rejected.
- \`PolicyExceptionBinding\` is checked against exact bundle/rule/package/candidate/transition/scope digests, approver authority, expiry, usage limit, compensating controls, revocation and consumption state.
- Exception grants do not mutate the source policy or erase the original blocking rule.
- A policy decision of ALLOW_ELIGIBILITY is not a transition execution receipt and cannot replace a separate HumanDecisionBinding or executor-side checks.


### 6.2. Normative source and requirement closure

- Every source binding resolves to exact repository identity, commit/tree, path, blob SHA and content digest; branch-only references are rejected.
- Source status and authority class are independently evidenced. File existence does not imply normative activation.
- Every source clause anchor resolves to the bound source snapshot and clause digest.
- Every source block is represented by SourceTextSegment/NormativeStructureNode or an explicit unsupported/unclassified gap.
- Every extracted segment preserves exact source locator, raw digest, extraction method/version and completeness state.
- Every requirement candidate preserves modality, subject, predicate, target, condition, scope, logical operators, quantifiers, negation, numeric/temporal constraints, exceptions and context when present.
- Entity/coreference roles, ellipsis, speaker attribution, epistemic status and inferred-versus-explicit provenance remain separately typed.
- Every AtomicRequirementUnit retains parent identity, source spans, logical context and dependency edges; decomposition cannot weaken parent semantics.
- Every requirement binding links a SemanticPreservationAssessment and RequirementExtractionAssessment.
- Mandatory semantic omissions, distortions, invented obligations or unresolved critical dimensions prevent trace completeness.
- Every normative requirement ID is unique within its source/version and retains its source anchor and original text digest.
- Every mandatory PolicyRule names one or more exact normative requirement IDs and source binding IDs.
- Every applicable mandatory requirement maps to a rule or an explicit owner-routed human-review obligation; unmapped mandatory requirements block eligibility.
- A policy interpretation cannot widen, narrow or reverse the source obligation without a separately authorized source change.
- Authority hierarchy is derived from source-defined precedence. Missing precedence between conflicting mandatory sources yields CONFLICT.
- AGENTS.md no-simplification exception and CL Actions authorization cannot be created by PolicyExceptionBinding alone.
- Trace coverage is a vector with denominators and exclusions; percentages cannot override mandatory gaps.
- Source drift invalidates dependent policy decisions, approvals and eligibility receipts.
- Historical decisions retain the exact source snapshot and requirement versions they consumed.

## 7. Семантика состояний и переходов

### 7.1. Состояния

Основной путь AL083-SW:
\`DRAFTED → CLASSIFIED → BASELINE_PINNED → SOURCE_PACKAGE_BOUND → IMPACT_REVIEWED → CANDIDATE_ISOLATED → DIFF_REVIEWED → VERIFICATION_RECORDED → SECURITY_REVIEWED → OWNER_REVIEWED → HUMAN_APPROVED → MERGE_ELIGIBLE → MERGED → BUILD_VERIFIED → RELEASE_SEALED → STAGED → DEPLOYED → OBSERVED → ACCEPTED\`.

Дополнительные состояния:
\`BLOCKED, UNKNOWN, CONFLICTED, REJECTED, WITHDRAWN, SUPERSEDED, QUARANTINED, ROLLBACK_REQUIRED, ROLLBACK_EXECUTED, ROLLBACK_VERIFIED, COMPENSATION_REQUIRED, COMPENSATED, CLOSED_WITH_LIMITATIONS\`.

Эти значения не создают новую машину состояний AL-083; они уточняют программную часть ChangeRecord.

### 7.2. Переходные условия

| Переход | Минимальные обязательства | Запрещённая подмена |
|---|---|---|
| DRAFTED → CLASSIFIED | ChangeIntent, полный первичный scope | название PR вместо классификации |
| CLASSIFIED → BASELINE_PINNED | repository identity, exact base commit/tree, baseline digest | branch name вместо commit |
| BASELINE_PINNED → SOURCE_PACKAGE_BOUND | exact candidate, diff digest, artifact manifest | неполный diff |
| SOURCE_PACKAGE_BOUND → IMPACT_REVIEWED | dependency closure, owner routing, open unknowns | отсутствие найденной зависимости как доказательство отсутствия |
| IMPACT_REVIEWED → CANDIDATE_ISOLATED | точная base lineage, scope isolation | наличие branch name как доказательство изоляции |
| CANDIDATE_ISOLATED → DIFF_REVIEWED | полный reviewable manifest, semantic preservation | review заголовков/выборки файлов |
| DIFF_REVIEWED → VERIFICATION_RECORDED | pinned criteria, per-check results, exact commit | план проверки вместо результата |
| VERIFICATION_RECORDED → SECURITY_REVIEWED | security/rights/privacy review на exact digest | общий security policy текст вместо review |
| SECURITY_REVIEWED → OWNER_REVIEWED | canonical owner receipts или reasoned N/A | самоназначение владельца |
| OWNER_REVIEWED → HUMAN_APPROVED | human identity, authority, candidate digest, explicit scope | AI recommendation вместо human decision |
| HUMAN_APPROVED → MERGE_ELIGIBLE | scope permits merge, approval fresh, branch controls assessed | approval без target/scope |
| MERGE_ELIGIBLE → MERGED | exact merge event and source lineage | draft PR или local merge plan |
| MERGED → BUILD_VERIFIED | trusted build evidence and output digest | успешный build exit code |
| BUILD_VERIFIED → RELEASE_SEALED | exact release package, provenance, SBOM/rights gates | build artifact как автоматически разрешённый release |
| RELEASE_SEALED → STAGED | target-specific deployment approval and plan | release approval вместо deployment permit |
| STAGED → DEPLOYED | execution receipt and target observation | dispatch/request accepted |
| DEPLOYED → OBSERVED | runtime telemetry/inspection bound to release and target | факт установки вместо наблюдения |
| OBSERVED → ACCEPTED | acceptance criteria and accountable owner decision | отсутствие замечаний как acceptance |

Переходы могут быть пропущены только если каноническая AL-083 процедура допускает это, исключение записано, scope не нарушен и все обязательства явно закрыты. Профиль не вводит упрощённые обходные переходы.

### 7.3. Invalidation graph

Изменение исходного свидетельства инвалидирует только зависимые от него свидетельства, но всегда по dependency graph, а не по произвольному правилу «всё старое».

Обязательные зависимости:
- изменился base/candidate commit/tree → invalidate diff, artifact manifest, reviews, verification, approval, build provenance, release manifest;
- изменился один changed artifact → invalidate manifest digest, affected review receipts, checks covering that artifact, approval, build and release;
- изменился verification plan → результаты, собранные по прежним критериям, не доказывают новый план; требуется явная compatibility assessment или повтор;
- изменился dependency closure/toolchain/build definition → invalidate affected build provenance, output digest binding, SBOM and release;
- изменился target environment or deployment scope → invalidate target-specific approval and deployment readiness;
- approval revoked/expired/superseded → block only transitions that depend on that approval; preserve historical event;
- signature key revoked or trust root changed → re-evaluate attestations within the affected trust scope.

Invalidation не удаляет исходное свидетельство. Оно помечается STALE/REVOKED/SUPERSEDED с причиной и сохраняет историческую пригодность для реконструкции уже совершённых событий.

## 8. Версионирование и совместимость схемы

1. JSON Schema dialect закреплён как Draft 2020-12.
2. Каждая запись имеет recordVersion; каждая schema release имеет отдельную версию.
3. Patch version допускает исправления, не меняющие смысл или набор обязательных полей.
4. Minor version добавляет совместимые поля/варианты при сохранении старого смысла.
5. Major version меняет обязательность, семантику, допустимые состояния или интерпретацию digest/identity.
6. Нельзя менять семантику поля без major version.
7. Нельзя silently coerce unknown enum values в ближайшее известное значение.
8. Unknown field/value для внутреннего AL083-SW schema version означает schema mismatch до обновления валидатора; нельзя просто отбросить критические поля.
9. Внешние in-toto/SLSA payloads разбираются по собственным правилам их версий, а не по правилам локальной закрытой схемы.
10. Consumer обязан объявлять поддерживаемые schema versions и отказываться от неподдерживаемой major version без потери исходного payload.

## 9. Структурная и семантическая валидация

### 9.1. Структурная валидация

Проверяет:
- JSON syntax;
- JSON Schema Draft 2020-12;
- required fields;
- types, enums, patterns, arrays;
- digest shape;
- timestamps/URI syntax при включённом assertion;
- отсутствие неожиданных полей в текущей версии внутренней схемы.

Наличие \`format\` в JSON Schema не гарантирует, что реализация валидатора включает format-assertion vocabulary. Реализация должна явно зафиксировать режим.

### 9.2. Семантическая валидация

Проверяет:
- ссылки и digest resolution;
- owner authority;
- source ancestry and diff completeness;
- approval scope and freshness;
- state transition legality;
- cross-record consistency;
- dependency closure;
- attestation trust;
- output/release/deployment digest matching;
- revocation, supersession and invalidation.

### 9.3. Человеческая проверка

Нужна для:
- смысла требований;
- корректности архитектурного impact analysis;
- достаточности evidence;
- адекватности классификации риска;
- правовых и privacy решений;
- acceptance и остаточного риска.

Машинная валидность не заменяет человеческое решение. Человеческое решение не исправляет неверный digest или некорректную структуру.

## 10. Межоперабельность с внешними форматами

- JSON Schema 2020-12 задаёт локальную форму записи.
- in-toto Statement связывает attestation с точным subject digest и predicate type.
- SLSA Provenance описывает происхождение build outputs, builder, build definition, source/materials и параметры исполнения.
- CycloneDX или SPDX могут представлять SBOM.
- RFC 8785 JCS может использоваться для детерминированной сериализации перед digest/signature, если это отдельно утверждено.

Локальные записи не объявляются официальными in-toto predicate, SLSA attestation или SPDX/CycloneDX document без полного соответствия выбранной спецификации и её проверок.

## 11. Инварианты

- **INV-DATA-001:** каждый software record принадлежит ровно одному parent ChangeRecord AL-083.
- **INV-DATA-002:** никакой record не создаёт самостоятельный change authority.
- **INV-DATA-003:** recordId не переиспользуется для другого содержимого.
- **INV-DATA-004:** новая версия содержимого получает новую recordVersion и supersession relation.
- **INV-DATA-005:** evidence reference содержит kind, ID, version и digest.
- **INV-DATA-006:** digest всегда привязан к конкретному объекту и представлению.
- **INV-DATA-007:** branch name не заменяет commit SHA.
- **INV-DATA-008:** commit SHA не заменяет tree SHA.
- **INV-DATA-009:** tree/diff digest не заменяет package digest.
- **INV-DATA-010:** package digest не заменяет installed runtime identity.
- **INV-DATA-011:** source revision binding содержит точную repository identity.
- **INV-DATA-012:** changed artifact manifest покрывает весь diff.
- **INV-DATA-013:** generated/binary/submodule/LFS объекты не исключаются молча.
- **INV-DATA-014:** author identity не выводится из display label.
- **INV-DATA-015:** tool/model contribution не является human approval.
- **INV-DATA-016:** structural validation не доказывает semantic validity.
- **INV-DATA-017:** semantic validity не доказывает authorization.
- **INV-DATA-018:** approval всегда bound к candidate digest.
- **INV-DATA-019:** approval scope не расширяется автоматически.
- **INV-DATA-020:** approval не равен merge event.
- **INV-DATA-021:** merge event не равен trusted source provenance.
- **INV-DATA-022:** build success не равен build provenance.
- **INV-DATA-023:** build provenance не доказывает correctness.
- **INV-DATA-024:** release manifest не доказывает deployment.
- **INV-DATA-025:** dispatch receipt не доказывает installed runtime.
- **INV-DATA-026:** deployment не доказывает observation.
- **INV-DATA-027:** observation не доказывает acceptance.
- **INV-DATA-028:** NOT_RUN никогда не становится PASS.
- **INV-DATA-029:** local PASS не становится CI PASS.
- **INV-DATA-030:** неизвестное значение не coercеится в PASS/false/empty.
- **INV-DATA-031:** inaccessible evidence остаётся UNKNOWN.
- **INV-DATA-032:** stale approval не применяется к новой ревизии.
- **INV-DATA-033:** invalidation сохраняет исходное свидетельство.
- **INV-DATA-034:** supersession не переписывает историю.
- **INV-DATA-035:** revoked approval не удаляется из lineage.
- **INV-DATA-036:** release package digest совпадает с build output digest.
- **INV-DATA-037:** SBOM subject digest совпадает с package digest.
- **INV-DATA-038:** rollback plan не является rollback execution.
- **INV-DATA-039:** rollback execution не является rollback verification.
- **INV-DATA-040:** compensation не называется exact rollback.
- **INV-DATA-041:** schema migration проверяет семантику, не только row count.
- **INV-DATA-042:** неизвестный owner не считается отсутствующим impact.
- **INV-DATA-043:** machine-readable state не даёт полномочия на действие.
- **INV-DATA-044:** no automatic self-approval or self-authorization.
- **INV-DATA-045:** один общий ChangeRecord, одна Cognitive Identity, один change governance owner.
- **INV-DATA-046:** source segments preserve exact immutable source locators and digests.
- **INV-DATA-047:** every source block is classified or retained as an explicit gap.
- **INV-DATA-048:** structural extraction does not establish normative force.
- **INV-DATA-049:** original wording is never replaced by normalized interpretation.
- **INV-DATA-050:** logical operators, quantifiers, negation, modality and exception scope are preserved.
- **INV-DATA-051:** atomic units retain parent identity and dependency graph.
- **INV-DATA-052:** semantic preservation is dimension-wise; scalar scores cannot override mandatory gaps.
- **INV-DATA-053:** extraction assessment is immutable and bound to source/parser semantics versions.
- **INV-DATA-054:** extraction alone cannot activate policy or consolidate knowledge.
- **INV-DATA-055:** explicit, coreferential and inferred semantic roles are distinguishable.
- **INV-DATA-056:** reported speech, examples, beliefs and model inferences cannot be silently promoted to source-asserted normative propositions.

## 12. Read-only projections

Следующие проекции могут быть вычислены из записей и канонической истории. Они не являются источниками истины и не имеют write authority:

1. **ChangePackageCompletenessProjection** — полнота обязательных записей и ссылок.
2. **SourceRevisionIntegrityProjection** — совпадение repository/base/candidate/tree/diff identities.
3. **ArtifactCoverageProjection** — покрытие всех changed objects.
4. **RequirementTraceabilityProjection** — двунаправленная трассировка требований.
5. **OwnerImpactClosureProjection** — статус owner receipts и unresolved dependencies.
6. **AuthorshipProvenanceProjection** — происхождение contributions и неизвестные атрибуции.
7. **VerificationCoverageProjection** — pass/fail/partial/not-run per check и знаменатель.
8. **DecisionAuthorityProjection** — субъект, полномочия, scope, freshness, revocation.
9. **BuildLineageProjection** — source → materials → builder → outputs.
10. **ReleaseCompositionProjection** — package digests, SBOM, signatures, migration.
11. **TransitionEligibilityProjection** — выполнены ли обязательства следующего перехода.
12. **InvalidationImpactProjection** — зависимые stale/revoked/superseded records.

## 13. Обязательные запреты и границы исполнения

- Не создавать отдельную БД/таблицу/registry специально для этого профиля в обход канонического хранилища AL-083.
- Не создавать собственную identity authority, signing key service, approval endpoint или merge controller.
- Не считать схему JSON рабочим validator без реализации и проверок.
- Не запускать GitHub Actions/CI без отдельного прямого разрешения владельца на конкретный workflow и ref.
- Не менять branch protection, rulesets, secrets, permissions или workflows этой спецификацией.
- Не выполнять миграции, сборки, релизы, развёртывания или rollback.
- Не присваивать SLSA level и не заявлять secure-development certification.
- Не менять Конституцию или нормативные полномочия через software profile.
- Не упрощать процедуры, состояния, доказательства, исключения и ограничения.

## 14. Зрелость и статус

- Архитектурная спецификация: подготовлена, требует owner review.
- JSON Schema file: создан как draft schema artifact; независимая валидация не выполнена.
- Semantic validator: NOT_IMPLEMENTED.
- Canonicalization implementation: NOT_IMPLEMENTED; RFC 8785 пока candidate, не утверждённый обязательный механизм.
- Signature verification: NOT_IMPLEMENTED.
- State-transition engine: NOT_IMPLEMENTED.
- Database integration: NOT_IMPLEMENTED.
- Test fixtures: NOT_CREATED.
- Validation scenarios: NOT_STARTED.
- Runtime enforcement: NOT_OBSERVED.
- Production authorization: NOT_GRANTED.

---

## 15. Исследовательское основание

1. JSON Schema Draft 2020-12 Core and Validation — разделение структуры схемы, vocabulary и правил проверки.
2. in-toto Attestation Framework v1 — разделение Statement, Subject, Predicate, Envelope and Bundle.
3. SLSA v1.2 Provenance — связь output artifacts с builder, build definition, source and materials.
4. RFC 8785 — каноническая сериализация JSON для воспроизводимого hashing/signing.

Источники и ограничения подробно записаны в Research 236. Наличие стандарта не подтверждает соответствие IThink этому стандарту.

## 16. Условия дальнейшего продвижения

Перед реализацией требуется отдельное решение владельца AL-083 по каждому вопросу:
1. утверждение JSON Schema Draft 2020-12 как локального dialect;
2. утверждение RFC 8785 как canonicalization method или выбор альтернативы;
3. определение canonical repository/record IDs и их owner;
4. подтверждение места хранения записей в существующей AL-083 persistence;
5. утверждение identity/authentication and authority trust roots;
6. выбор in-toto/SLSA integration profile and verifier;
7. выбор SPDX/CycloneDX format and SBOM completeness policy;
8. утверждение semantic validator responsibilities;
9. согласование migration/rollback evidence with data owners;
10. отдельное разрешение на любой runtime implementation and test execution.

До закрытия этих вопросов статус остаётся L1 / PROPOSED / OWNER_REVIEW_REQUIRED.


## 17. Алгоритм проверки

Машинно-читаемые контракты и правила переходов проверяются подчинённым алгоритмическим профилем [AL083-SW-VALIDATOR-001](00AR-04_AL-AR04-083_SW_VALIDATOR_ALGORITHM.md). Он задаёт порядок admission, structural validation, record/reference resolution, source/artifact binding, impact closure, contribution provenance, verification, human authority, build/release evidence, invalidation, temporal consistency and transition explanation.

Алгоритм не создаёт новый AL-владелец и не получает полномочий выполнять переходы. Его ValidationAssessmentReceipt является read-only оценкой в существующей линии AL-083. План будущей проверки: [EXP-083-SW-VALIDATOR](../experiments/083_SW_VALIDATOR_ALGORITHM_VALIDATION_PLAN.md), 46 сценариев VAL-001…VAL-046, все NOT_STARTED.



## 18. Policy governance profile

Полная нормативная модель областей действия, приоритетов, конфликтов, исключений, lifecycle, deterministic evaluation и policy decision evidence определена в [AL083-SW-POLICY-001](00AR-04_AL-AR04-083_SW_POLICY_MODEL_AND_TRANSITION_GOVERNANCE.md). Это подчинённый профиль AL-083, не отдельный владелец. Машинно-читаемые контракты добавляют PolicyBundleRecord и PolicyExceptionBinding как 15-й и 16-й root record types.



## 19. Normative source traceability profile

[AL083-SW-TRACE-001](00AR-04_AL-AR04-083_SW_NORMATIVE_SOURCE_AND_REQUIREMENT_TRACEABILITY.md) defines the source-to-clause-to-requirement-to-owner-to-rule-to-gate-to-evidence chain. It is a subordinate AL-083 profile, not a new owner or registry. The schema adds reusable definitions NormativeSourceBinding, NormativeRequirementBinding, RequirementTraceResult, TraceCoverageDimension and NormativeTraceAssessment; root record count remains 16.

## 20. Normative requirement interpretation profile

[AL083-SW-REQ-INTERPRETATION-001](00AR-04_AL-AR04-083_SW_REQUIREMENT_INTERPRETATION_AND_SEMANTIC_PRESERVATION.md) defines exact source segmentation, structural/context closure, normative candidate parsing, deontic/logical semantics, atomic decomposition, semantic-preservation assessment and omission detection. It is subordinate to AL083-SW-TRACE-001 and AL-083; it does not replace AL-624 safety ACO, AL-050 consolidation or AL-074 memory lifecycle.

The schema adds six reusable nested definitions: SourceTextSegment, NormativeStructureNode, RequirementParseAlternative, AtomicRequirementUnit, SemanticPreservationAssessment and RequirementExtractionAssessment. The root record count remains 16; these definitions are not new root records or registries.

## 21. Discourse semantics and semantic completeness

The requirement interpretation profile additionally preserves semantic-role bindings, coreference, ellipsis, speaker attribution, epistemic status and causal/temporal discourse relations. It uses the D-643m semantic completeness research note as a design input for reversibility, canonical invariance and question-answer coverage; this research note does not become normative authority and does not replace deontic requirement review.


## 22. Semantic representation and canonicalization profile

[AL083-SW-SEMANTIC-CANONICALIZATION-001](00AR-04_AL-AR04-083_SW_SEMANTIC_CANONICALIZATION_AND_RECONSTRUCTION.md) defines the typed semantic representation, deterministic canonicalization, scoped equivalence, formal/human-readable reconstruction and round-trip preservation. It is subordinate to AL083-SW-REQ-INTERPRETATION-001 and AL-083; it does not create a new owner, ontology authority, World Model, memory, or decision controller.

The schema adds six reusable nested definitions: SemanticRepresentation, SemanticNode, SemanticRelation, CanonicalizationAssessment, SemanticEquivalenceAssessment and SemanticReconstructionAssessment. Root record count remains 16. Existing RequirementParseAlternative, RequirementExtractionAssessment and NormativeRequirementBinding gain optional references to these nested assessments. The new references are not independent root records or registries.

The profile distinguishes structural identity, formal equivalence, domain equivalence, pragmatic similarity, directional entailment, refinement, NOT_EQUIVALENT and UNKNOWN/UNRESOLVED. Canonical digest is an identifier for a frozen serialization profile, not proof of semantic correctness. RFC 8785 remains a candidate pending explicit AL-083 owner approval. No canonicalizer or equivalence runtime is claimed.


## 23. Reasoning evidence admission and owner handoff

[AL083-SW-REASONING-ADMISSION-001](00AR-04_AL-AR04-083_SW_REASONING_EVIDENCE_ADMISSION_AND_OWNER_HANDOFF.md) defines package-scoped admission of reasoning artifacts and routing to existing canonical owners. It does not create a proof engine, claim registry, truth-maintenance system, dependency graph, evidence store, contradiction ledger, World Model or memory.

The schema adds four reusable nested definitions: ReasoningArtifactBinding, ReasoningHandoffRequest, OwnerDispositionReceipt and ReasoningAdmissionAssessment. Existing SoftwareChangePackage may reference handoff requests; existing ValidationAssessmentReceipt may carry read-only admission assessments. The root record count remains 16. These definitions do not create new root record kinds, independent registries or decision authorities.

Native owners retain all domain semantics: AL-584/598/599 formal reasoning, source fidelity and formal evidence admission; AL-603/604 argument construction and interchange; AL-097/435 belief revision and epistemic claim identity/status; AL-186.54–.56 truth maintenance/dependency recalculation; AL-600 cross-owner impact coordination; AL-479/520 evidence appraisal; AL-521 contradictions; AL-067 semantic conflict; AL-624 safety closure; AL-588 candidate promotion; AL-113 the single World Model; AL-575/586 action authorization and execution governance.

Admission completeness is not proof of truth, owner approval, merge eligibility or execution permission. Missing owner receipts remain UNKNOWN/BLOCKED. No owner decision is inferred or fabricated.


## 24. Canonical owner interface compatibility

[AL083-SW-OWNER-INTERFACE-COMPATIBILITY-001](00AR-04_AL-AR04-083_SW_OWNER_INTERFACE_COMPATIBILITY.md) defines directional, package-scoped compatibility assessment for interfaces consumed from or provided to canonical knowledge owners. It checks contract identity, schema dialect, surface inventory, field mapping, type/cardinality, epistemic and semantic meaning, provenance, scope, time, units, lifecycle, error/abstention, privacy/license, authority, evolution and transformation loss.

The schema adds five reusable nested definitions: InterfaceContractBinding, InterfaceSurfaceBinding, FieldCompatibilityMapping, CompatibilityFinding and CompatibilityAssessment. Existing SoftwareChangePackage may carry pinned owner contract bindings and package-local assessments; existing ValidationAssessmentReceipt may carry the same read-only assessment. Root record count remains 16. No global contract registry, new owner, authority or root record is created.

Compatibility is directional and bound to exact producer/consumer revisions, operations and scope. Structural schema validity is not semantic compatibility. Semantic equivalence, proof, provenance, safety closure, memory governance and authority remain with their canonical owners. AL083 cannot modify owner contracts, activate transformations, perform migrations or authorize transitions.


## 25. Transformation chain integrity and admission

[AL083-SW-TRANSFORMATION-CHAIN-ASSURANCE-001](00AR-04_AL-AR04-083_SW_TRANSFORMATION_CHAIN_ASSURANCE.md) defines package-scoped admission of end-to-end transformation chains. It verifies exact hop/receipt identity, directed topology, intermediate boundary continuity, owner mapping, implementation pinning, chain-wide invariant coverage, typed loss composition, AL-601 uncertainty lineage, scope/epistemic/time/unit continuity, branch/merge closure, reconstruction level, replay class and owner dispositions.

The schema adds five reusable nested definitions: TransformationChainBinding, TransformationHopBinding, ChainInvariantCoverage, ChainLossRecord and TransformationChainAssessment. Existing SoftwareChangePackage may reference chain bindings; existing ValidationAssessmentReceipt may carry read-only chain assessments. Root record count remains 16. No new root record, transform registry, transformation engine or owner authority is created.

Canonical owners retain their algorithms and receipts: AL-148 semantic IR/canonicalization; AL-530 compositional transformation contracts; AL-513 cross-representation correspondence/invariance; AL-601 uncertainty preservation; AL-209 representation selection; AL-055 canonical concepts/entities; AL-436 integrated meaning. AL083 only checks package-specific chain closure and references owner-native evidence. Chain admission is not proof of truth, global semantic equivalence, runtime permission, merge/deployment approval, memory write or action authorization.


## 26. Cognitive state change impact assurance

[AL083-SW-COGNITIVE-STATE-CHANGE-IMPACT-001](00AR-04_AL-AR04-083_SW_COGNITIVE_STATE_CHANGE_IMPACT_ASSURANCE.md) defines a package-scoped evidence-closure profile for software changes that affect the shared cognitive Working State, branch isolation/merge, read-write dependencies, snapshot guarantees, causal visibility, cross-owner publication, recovery/resume or unified identity lineage.

This is deliberately not a new cognitive-state owner. Repository audit [Parallel Cognition Coordination](audits/ARCHITECTURE_GAP_AUDIT_PARALLEL_COGNITION_COORDINATION_2026-12-23.md) explicitly rejects a new AL-643 owner because AL-129/545/571/559/560/570/614/616/617/627/628/629/630/632/633 already own the relevant mechanisms and assurance. AL083 only checks that a software change package identifies the affected owners, pins exact contracts/receipts, includes candidate-specific evidence, preserves invariant coverage and routes invalidation. It never creates or mutates Working State, merges branches, resolves semantic conflicts, assembles snapshots, publishes cross-owner transactions or resumes cycles.

The schema adds four reusable nested definitions: CognitiveStateChangeImpactBinding, StateOwnerEvidenceBinding, StateInvariantCoverage and CognitiveStateChangeAssessment. Existing SoftwareChangePackage may carry the package impact binding; existing ValidationAssessmentReceipt may carry the read-only assessment. Root record count remains 16.


## 27. Cross-owner contract composition change-impact assurance

[AL083-SW-COMPOSITION-IMPACT-001](00AR-04_AL-AR04-083_SW_COMPOSITION_IMPACT_ASSURANCE.md) defines a package-scoped assessment for software changes that may invalidate or alter an existing AL-630 composition candidate, participant contract, assumption, guarantee, interface, operator, environment, proof obligation, proof evidence, validity envelope or consumer admission.

**AL-630 remains the sole canonical owner** of contract composition, assume-guarantee closure, composition algebra, proof-obligation semantics, top-level guarantee derivation, composition verdicts, validity and recomposition decisions. AL083 only determines whether a software change affects a composition candidate, pins exact before/after revisions and ensures that current AL-630 dispositions are attached to the package. It does not duplicate AL-630's CCCA/CPM/TAP/TGP/ICM/ASO/GEO/COR/CPOS/PEB/TLGD/CDIA/RDR/CCAR records.

The schema adds three nested AL083 package-assurance definitions: CompositionChangeImpactBinding, CompositionParticipantImpactBinding and ContractCompositionImpactAssessment. Existing SoftwareChangePackage and ValidationAssessmentReceipt carry references/assessment; root record count remains 16. AL-630's canonical records remain external owner references, not new AL083 root records.
