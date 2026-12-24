# AL-AR04-083-SW — Профиль управления изменениями программных артефактов, исходного кода и архитектуры

**Идентификатор профиля:** AL083-SW-PROFILE-001  
**Владелец:** AL-AR04-083 — Unified Cognitive Learning Governance, Safe Self-Modification & Capability Change Control  
**Тип:** специализированный профиль существующего владельца; не новый AL-AR04 этап и не самостоятельная подсистема  
**Версия:** 1.0.0-draft  
**Дата:** 2026-12-23  
**Статус:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Нормативные ограничения:** Конституция единого разума IThink; AGENTS.md; ITHINK_NO_SIMPLIFICATION = TRUE; CL  
**Алгоритмы профиля:** AL083-SW-01…AL083-SW-24  
**Инварианты:** INV083-SW-001…INV083-SW-064  
**Проект валидации:** EXP-083-SW, 48 сценариев SWT-001…SWT-048, все NOT_STARTED  
**Исследовательское основание:** Research 235

---

## 1. Назначение

Профиль конкретизирует применение существующего AL-AR04-083 к изменениям программного обеспечения, исходного кода, архитектурных интерфейсов, схем хранения, миграций, конфигураций, системных политик, сборочных процессов и выпускаемых программных артефактов.

AL-083 уже владеет общей управляемой самомодификацией, классификацией C0–C7, уровнями контроля L0–L4, ChangeRecord, baseline, независимой оценкой, двойным контролем, одобрением, staged/canary rollout, мониторингом, откатом и периодической ревалидацией. Настоящий профиль НЕ создаёт второй Change Registry, новый центр принятия решений, второй механизм авторизации или независимый контур изменения архитектуры. Он задаёт специализированные типы доказательств, идентичности артефактов и процедурные обязательства для программных изменений внутри существующего ChangeRecord AL-083.

Центральный вопрос:

**Может ли IThink доказать, что конкретный исходный код и конкретная версия архитектуры были предложены, проверены, одобрены, собраны, выпущены и введены в действие в точности в разрешённом объёме — с сохранением происхождения, совместимости, безопасности, обратимости и ответственности — и не принять за доказательство ни текст PR, ни успешную сборку, ни один тест, ни подпись, ни сам факт слияния?**

Профиль охватывает как изменения, подготовленные человеком, так и изменения, для которых использовались внешние модели или ИИ-помощники. Происхождение предложения, фактическое авторство, вклад инструмента, проверка человеком, полномочие на утверждение и ответственность за выпуск должны оставаться раздельными фактами.

## 2. Архитектурная граница и единство разума

1. Единая Cognitive Identity IThink остаётся единственным субъектом внутреннего проектирования и обучения. Репозитории, ветви, workers, IDE, сборщики, тестовые среды и внешние модели не являются самостоятельными разумами.
2. AL-083 остаётся единственным владельцем общего жизненного цикла изменения способностей и архитектуры. AL083-SW уточняет только программный профиль этого цикла.
3. SoftwareChangePackage — дочерний, версионируемый артефакт ChangeRecord AL-083. Он не создаёт независимый реестр заявок, approvals, версий или политик.
4. Канонические записи происхождения и событий остаются у AL-130/182 и соответствующих владельцев. Профиль не создаёт собственный event ledger, provenance graph или универсальный журнал.
5. Слияние ветвей и семантика branch reconciliation остаются у AL-129. Сборка и выпуск не подменяют merge authority.
6. Архитектурная идентичность, lineage компонентов и проверка непрерывности способностей остаются у AL-390 как read-only аудиторе. AL-390 не изменяет архитектуру.
7. Изменения знаний и моделей остаются в пределах AL-330 только в той области, которую его спецификация действительно определяет. AL-330 не превращается в универсального владельца исходного кода.
8. Права, безопасность, нормы, согласие, полномочия и фактическое исполнение остаются у соответствующих владельцев: 00AC, 00AD, AL-075, AL-079/080, AL-257 и других канонических процедур.
9. Ни один внутренний навык, генератор, ревьюер, оценщик, сборщик или исполнитель не может самостоятельно одобрить собственное изменение, расширить свой scope или выдать себе право слияния, выпуска либо развёртывания.
10. Создание SoftwareChangePackage, подготовка diff, сбор доказательств и формирование рекомендации не являются разрешением изменять защищённую ветвь или производственную среду.

## 3. Результаты аудита существующих владельцев

### 3.1. AL-083 — действующий канонический владелец

AL-083 уже определяет классы C0–C7, уровни контроля L0–L4 и 46 последовательных шагов ChangeRecord. В частности:
- C4 охватывает изменение архитектуры, интерфейсов и механизмов;
- C6 охватывает нормативные политики, правила, пороги и ограничения;
- C7 охватывает необратимые изменения;
- L3 требует двойного контроля для C4–C6 и рискованных C3;
- L4 применяется к C7 и изменениям, затрагивающим права;
- шаги AL-083 уже включают baseline, совместимость, независимую проверку, двойной контроль, одобрение, staged rollout, canary, мониторинг и rollback.

Следовательно, новый AL-AR04 владелец «самоизменения архитектуры» был бы дубликатом. Недостаёт не общей политики изменения, а программно-артефактной конкретизации: как доказать идентичность исходной ревизии, diff, review, build, release, migration и deployment.

### 3.2. AL-330 — ограниченный смежный владелец, проект ещё не принят

PR #89 (AL-AR04-330: Governed Knowledge & Model Revision Lifecycle) открыт, Draft, не объединён. Его ChangeRequest/ChangeCase, CandidateRevision, ImpactClosure, CompatibilityEvidence и PreparedCommitRequest относятся к управляемой ревизии знаний и моделей. Спецификация прямо оставляет физическую persistence и SQL migrations каноническим владельцам и не создаёт общий software release controller.

AL-330 полезен как смежный контракт для изменений знаний/моделей, но не считается объединённой частью текущей базовой ветви и не используется как разрешение на изменение исходного кода.

### 3.3. AL-390 — read-only аудит эволюции архитектуры, проект ещё не принят

PR #151 (AL-AR04-390) открыт, Draft, не объединён. Он проверяет идентичность компонентов, split/merge/replacement, capability continuity, migration semantics и invalidation of old evidence. AL-390 явно не принимает и не исполняет архитектурные изменения, не мигрирует, не развёртывает и не откатывает.

Профиль использует его будущие read-only receipts только после согласования и принятия соответствующего контракта; до этого ссылка на AL-390 означает проектируемый интерфейс, а не работающий сервис.

### 3.4. AL-257/258/259 — не универсальная процедура approvals и releases

AL-257 записывает криптографическое решение человека в контексте допуска конкретного независимого scientific replay. AL-258 выполняет один ограниченный replay по точному AL-257 permit, AL-255 request, AL-256 admission и target manifest. AL-259 независимо проверяет доказательства этого replay.

Эти компоненты не дают общего approval API для исходного кода, не утверждают PR, не разрешают merge, не подписывают программные релизы и не дают deployment permission. Их нельзя переиспользовать вне исходного scope только из-за сходства терминов approval/execute.

### 3.5. AL-386/387 и AL-641 — аудиторы/assurance, не исполнительные владельцы

AL-386 — read-only аудит перехода от доказательств к решению и operational deployment. PR #147 открыт, Draft, не объединён. AL-387 — read-only аудит опыта и последствий; PR #148 открыт, Draft, не объединён. AL-641 — read-only assurance восстановления, обратимости и компенсации. Ни один из них не выдаёт разрешение на изменение исходного кода и не выполняет release/deployment/rollback.

### 3.6. AGENTS.md, Конституция и CL

AGENTS.md нормативно требует предварительного чтения зависимостей, сохранения исходных ID, трассируемости, фиксации автора/причины/совместимости/проверок и явного разрешения владельца для исключений. Конституция закрепляет одну Cognitive Identity. CL запрещает запуск GitHub Actions без предварительного прямого разрешения владельца и требует локальной проверки цельного пакета.

Это нормативные правила, но наличие текста в AGENTS.md само по себе не доказывает техническое enforcement в настройках Source Control System.

### 3.7. Наблюдаемое состояние GitHub на дату аудита

По read-only метаданным репозитория creator-m1r/IThink:
- ветка main возвращает protected=false;
- endpoint списка repository rulesets возвращает пустой список;
- сведения о branch protection endpoint недоступны используемой интеграции (403), поэтому нельзя утверждать, что все возможные настройки защиты были независимо проверены;
- .github/workflows/validate.yml подчиняется CL; наличие workflow_dispatch не разрешает запуск;
- автоматический CI/Actions не запускается в рамках настоящего профиля.

**Вывод:** в наблюдаемом состоянии не подтверждено серверное enforcement обязательного review, запрета force-push, обязательных status checks или разделения полномочий для main. Нормативное правило владельца существует, но его автоматическая техническая блокировка не доказана. Никакие настройки репозитория этим документом не изменяются.

## 4. Область применения и классификация

Профиль применяется к:
- исходному коду, тестам, скриптам, build scripts, генераторам и инструментам разработки;
- архитектурным документам, интерфейсам, схемам, реестрам, форматам и протоколам;
- SQL migrations, структурам памяти, индексам, миграциям файловых и объектных хранилищ;
- конфигурациям runtime, зависимостям, lockfiles, toolchains и compiler/build flags;
- workflows, release pipelines, packaging, installers, binaries, model artifacts and SBOM;
- правилам безопасности, авторизации, правам доступа, нормативным ограничениям и настройкам защиты репозитория;
- deployment manifests, feature flags, rollout configuration, monitoring and rollback definitions.

Класс AL-083 присваивается по наиболее строгому влиянию, а не по расширению файла:
- изменение кода, алгоритма, интерфейса, схемы или механизма обычно не ниже C4;
- изменение нормативных правил, security policy, permission boundary или approval policy — C6;
- изменение с необратимой потерей данных, истории, прав или функций — C7;
- изменение, затрагивающее несколько классов, сохраняет все классы и получает самый строгий уровень контроля;
- документация не является «только текстом», если меняет нормативное требование, архитектурный контракт или разрешённое поведение.

Для C4–C6 сохраняется L3 AL-083: независимая проверка и двойной контроль. Для C7 и затрагивания прав применяется L4. Для Constitution, AGENTS.md, security/authorization boundaries, identity invariants, protected governance rules and irrecoverable memory/schema changes прямое решение владельца проекта обязательно; техническая проверка не заменяет его полномочие.

## 5. Модель программного изменения

### 5.1. Единственная каноническая заявка

Каждое изменение связывается с одним существующим ChangeRecord AL-083:
- change_record_id, change_record_version;
- классификация C0–C7 и уровень L0–L4;
- инициатор, владелец, назначенный reviewer, уполномоченный approver;
- исходная цель, причина, ожидаемая способность/изменение и критерии;
- baseline, candidate, scope, dependencies, risk, rollback and monitoring;
- ссылки на дочерний SoftwareChangePackage.

Не допускается создание отдельного software change registry, который конкурирует с Change Registry AL-083.

### 5.2. SoftwareChangePackage

Дочерний пакет программного изменения содержит неизменяемые версии следующих групп:

1. **RepositoryIdentity:** stable repository ID, canonical repository URI, owner/name, source-control provider, repository visibility and trust boundary.
2. **SourceRevisionBinding:** base branch/ref, exact base commit SHA, candidate branch/ref, exact candidate commit SHA, tree SHA, parent commits, PR identity, tag/release refs where applicable.
3. **ChangedArtifactManifest:** exact path, object type, mode, old/new blob IDs, content digest, patch digest, generated/binary marker, deletion/rename/move lineage.
4. **AuthorshipAndContribution:** authenticated contributor identities where available, human/AI/tool contribution disclosure, generation/edit/review history, provenance limitations. Tool attribution is not proof of semantic correctness.
5. **RequirementTraceMap:** source requirement/decision/owner/invariant → changed artifact → review criterion → verification evidence → release artifact.
6. **ArchitectureImpactClosure:** direct/transitive components, interfaces, schemas, data formats, memory records, skills, policies, permissions, consumers and affected capabilities.
7. **DependencyAndLicenseManifest:** direct/transitive dependency identities, exact versions/digests, package sources, license obligations, vulnerability evidence, exceptions and unresolved items.
8. **VerificationEvidenceBundle:** exact candidate binding, commands, tools, environment, test scope/denominator, results, logs, artifacts, reviewer and timestamp semantics.
9. **BuildProvenanceRecord:** builder identity, build definition, source revision, dependencies, toolchain, flags, environment, external parameters, output artifact digests and provenance attestation reference.
10. **MigrationSafetyEnvelope:** migration IDs, from/to schema versions, preconditions, data inventory, backup identity, mapping, compatibility window, forward/rollback/compensation procedure and verification.
11. **HumanDecisionBinding:** exact candidate digest, base revision, target branch/environment, decision scope, conditions, signer identity/authority, expiry and supersession/revocation state.
12. **ReleaseAndDeploymentManifest:** release version, source commit, binary/package digests, SBOM, signatures/attestations, target environments, staged exposure, monitoring, stop and rollback obligations.

Каждая группа имеет собственную версию и provenance. Отсутствующий обязательный элемент получает MISSING, UNKNOWN, NOT_APPLICABLE_WITH_REASON или NOT_CREATED; он не заполняется предположением.

### 5.3. Идентичность исходной ревизии

Нельзя отождествлять:
- имя ветки и immutable commit;
- commit SHA и tree SHA;
- source tree и build artifact;
- build artifact и release package;
- release package и фактически установленный runtime;
- PR number и содержимое конкретной версии PR;
- авторство коммита и полномочие автора;
- успешное слияние и approval;
- approval и execution/deployment permit.

Любое изменение candidate branch после review формирует новую ревизию пакета. Approval, tests, build provenance, review receipts и release candidate, привязанные к предыдущему commit/tree/diff, автоматически не переносятся.

## 6. Жизненный цикл и статусы

AL-083 ChangeRecord остаётся родительским жизненным циклом. Ниже приведены дочерние статусы software-профиля; они не образуют вторую систему изменения:

DRAFTED → CLASSIFIED → BASELINE_PINNED → SOURCE_PACKAGE_BOUND → IMPACT_REVIEWED → CANDIDATE_ISOLATED → DIFF_REVIEWED → VERIFICATION_RECORDED → SECURITY_REVIEWED → OWNER_REVIEWED → HUMAN_APPROVED → MERGE_ELIGIBLE → MERGED → BUILD_VERIFIED → RELEASE_SEALED → STAGED → DEPLOYED → OBSERVED → ACCEPTED.

Дополнительные состояния:
BLOCKED, UNKNOWN, CONFLICTED, REJECTED, WITHDRAWN, SUPERSEDED, QUARANTINED, ROLLBACK_REQUIRED, ROLLBACK_EXECUTED, ROLLBACK_VERIFIED, COMPENSATION_REQUIRED, COMPENSATED, CLOSED_WITH_LIMITATIONS.

Обязательные разделения:
- HUMAN_APPROVED не означает MERGE_ELIGIBLE;
- MERGED не означает BUILD_VERIFIED;
- BUILD_VERIFIED не означает RELEASE_SEALED;
- RELEASE_SEALED не означает DEPLOYED;
- DEPLOYED не означает OBSERVED;
- OBSERVED не означает ACCEPTED;
- ROLLBACK_REQUIRED не означает, что rollback исполнен;
- ROLLBACK_EXECUTED не означает, что исходное семантическое состояние восстановлено;
- COMPENSATED не стирает факт неудачного изменения.

Переход разрешается только при наличии всех обязательных owner receipts и точного digest-binding. Отсутствие свидетельства не преобразуется в PASS. При неизвестном статусе или несовпадающей ревизии переход блокируется.

## 7. Подробные процедуры AL083-SW

Каждая процедура исполняется внутри общего AL-083 ChangeRecord. Внутренние шаги не получают независимых полномочий. Для каждой процедуры сохраняются входы, операция, выход, отказ/восстановление и проверяемое обязательство.

### AL083-SW-01 — Регистрация намерения программного изменения

**Цель:** зафиксировать, какое программное свойство предлагается изменить.  
**Вход:** пользовательское/владельческое требование, AL-083 ChangeRecord, исходные архитектурные и продуктовые ограничения.  
**Действия:** сохранить исходную формулировку; выделить проблему, желаемое поведение, наблюдаемый эффект, исключения, запреты и критерии; определить, является ли изменение дефектом, расширением, исправлением безопасности, миграцией, рефакторингом, заменой компонента или нормативной правкой; связать каждый пункт с canonical owner.  
**Выход:** versioned ChangeIntent и первичный RequirementTraceMap.  
**Отказ/восстановление:** неоднозначная цель, неустановленный владелец или конфликт требований дают BLOCKED/OWNER_REVIEW_REQUIRED; запрос уточняется, а не интерпретируется по догадке.  
**Проверка:** независимый читатель может восстановить исходную цель и отличить её от предложенного решения.

### AL083-SW-02 — Классификация артефактов и уровня риска

**Цель:** присвоить реальный класс AL-083 каждому изменяемому артефакту и общему пакету.  
**Вход:** ChangeIntent, список файлов/артефактов, их роли, затрагиваемые контракты, данные, права и окружения.  
**Действия:** классифицировать каждый артефакт как code, test, interface, schema, migration, configuration, policy, workflow, dependency, model/data, build, release или deployment; установить C0–C7 и L0–L4 по последствиям; оценить blast radius, reversibility, privilege and data-loss impact; вычислить самый строгий общий класс.  
**Выход:** ArtifactClassificationMatrix и ChangeRiskBinding.  
**Отказ/восстановление:** неизвестный эффект, спорная классификация или попытка назвать архитектурную правку конфигурацией переводит пакет в UNKNOWN/REVIEW_REQUIRED и повышает контроль до разрешения вопроса.  
**Проверка:** классификация согласуется с фактическим diff и затронутыми зависимостями, а не только с названием задачи.

### AL083-SW-03 — Фиксация baseline и точной исходной ревизии

**Цель:** закрепить состояние, относительно которого предлагается изменение.  
**Вход:** repository identity, canonical base ref, source-control metadata, AL-083 baseline.  
**Действия:** сохранить stable repository ID/URI, base branch, exact base commit SHA, tree SHA, parent lineage, baseline file manifest, relevant tags/releases, dependency lockfiles, schema/configuration versions и текущие проверки; получить digest baseline manifest; определить, какие доказательства относятся к какой ревизии.  
**Выход:** immutable SourceBaselineSnapshot.  
**Отказ/восстановление:** branch ref, commit или file manifest недоступны/неоднозначны — BLOCKED; запрещено использовать текущее имя ветки как замену commit identity.  
**Проверка:** другой исполнитель может получить тот же source snapshot и подтвердить совпадение идентификаторов.

### AL083-SW-04 — Аудит правил репозитория и enforcement

**Цель:** установить реальные, а не предполагаемые ограничения Source Control System.  
**Вход:** repository identity, branch protection/rulesets metadata, access roles, workflow configuration, AGENTS.md, CL.  
**Действия:** проверить branch protection, rulesets, required reviews, CODEOWNERS, signed commit requirements, force-push/deletion restrictions, required checks, tag protection, workflow triggers, actor permissions и доступность audit evidence; отдельно записать technically enforced, normatively declared, not observed и inaccessible.  
**Выход:** SourceControlEnforcementAssessment.  
**Отказ/восстановление:** недоступная настройка остаётся UNKNOWN; пустой ruleset list или protected=false фиксируется буквально и не компенсируется предположением о настройках.  
**Проверка:** каждый вывод связан с наблюдаемым ответом Source Control System, временем и scope.

### AL083-SW-05 — Формирование манифеста исходных артефактов

**Цель:** точно определить, какие исходные объекты входят в candidate.  
**Вход:** baseline snapshot и candidate revision.  
**Действия:** перечислить каждый добавленный, изменённый, удалённый, переименованный, перемещённый, сгенерированный и бинарный объект; сохранить old/new blob IDs, mode, path, byte length, digest, patch digest и тип содержимого; отдельно отметить submodules, LFS, vendored code и generated outputs.  
**Выход:** ChangedArtifactManifest.  
**Отказ/восстановление:** неполный diff, отсутствующий blob, неразрешённый rename или бинарный объект без provenance — INCOMPLETE; candidate нельзя считать полностью просмотренным.  
**Проверка:** сумма объектов и digest manifest воспроизводятся из exact base/candidate revisions.

### AL083-SW-06 — Происхождение авторства и ИИ-вклада

**Цель:** сохранить честную историю создания программного изменения.  
**Вход:** commit metadata, author/contributor records, инструменты и модели, история редактирования, review records.  
**Действия:** отдельно записать автора исходной идеи, автора конкретных строк/файлов там, где это достоверно, исполнителя commit, использованные генераторы/модели/версии, существенные AI-generated portions, человеческое редактирование, reviewer и approver; не выводить авторство из email/display name без аутентификации.  
**Выход:** AuthorshipAndContributionRecord.  
**Отказ/восстановление:** неустановленное происхождение отмечается UNKNOWN; запрещено утверждать, что код полностью написан человеком или полностью сгенерирован моделью без доказательств.  
**Проверка:** provenance различает contribution, authorship, review, approval и accountability.

### AL083-SW-07 — Трассировка требований к изменённым объектам

**Цель:** доказать, что каждое изменение отвечает определённому требованию и не содержит необъяснённой побочной правки.  
**Вход:** ChangeIntent, ChangedArtifactManifest, AL-083 invariants, canonical owner contracts.  
**Действия:** связать requirement → artifact → semantic change → reviewer criterion → verification scenario → release component; указать изменённые и сохранённые предположения, не затронутые требования и исключения; выявить diff без требования и требование без реализации/проверки.  
**Выход:** bidirectional RequirementTraceMap.  
**Отказ/восстановление:** unexplained diff или unimplemented requirement остаётся OPEN; не удалять его из карты для получения формального PASS.  
**Проверка:** каждый diff имеет объяснение, а каждый обязательный пункт требования имеет проверяемый результат или честный UNKNOWN.

### AL083-SW-08 — Закрытие архитектурных и зависимых влияний

**Цель:** определить полное множество потенциально затронутых компонентов и обязательств.  
**Вход:** component registry, interface map, dependency manifests, schema/skill/policy owners, change manifest.  
**Действия:** определить прямые и транзитивные зависимости; оценить входы/выходы, side effects, state transitions, permissions, memory, identity, security, safety, privacy, performance, resource and failure envelopes; направить каждый вопрос каноническому владельцу; сохранить unresolved dependency.  
**Выход:** ArchitectureImpactClosure с owner receipts и неизвестными.  
**Отказ/восстановление:** отсутствие dependency evidence не означает отсутствие зависимости; неполное closure ограничивает или блокирует изменение.  
**Проверка:** reviewer может реконструировать, почему каждый owner включён или исключён.

### AL083-SW-09 — Изоляция candidate и рабочей ветви

**Цель:** исключить незаметное смешивание candidate с baseline и посторонними изменениями.  
**Вход:** SourceBaselineSnapshot, approved scope, branch policy, candidate manifest.  
**Действия:** создать отдельную candidate branch/PR/worktree в рамках доступного инструментария; закрепить base commit; запретить force update, если соответствующий control установлен; отделить unrelated changes; сохранить историю parent commits; не изменять защищённую ветвь до разрешённого merge transition.  
**Выход:** CandidateIsolationRecord.  
**Отказ/восстановление:** candidate основан на неверной базе, содержит посторонний diff или branch protection отсутствует — BLOCKED/REVIEW_REQUIRED; отсутствующее enforcement нельзя выдавать за успешно изолированное состояние.  
**Проверка:** candidate manifest содержит только разрешённый scope и имеет точную parent lineage.

### AL083-SW-10 — Проверка полноты и семантики diff

**Цель:** проверить, что reviewer видит все содержательные изменения.  
**Вход:** base/candidate commit, tree manifests, patch, RequirementTraceMap.  
**Действия:** проверить полный file diff, binary changes, generated artifacts, file modes, rename/delete, dependency lock changes, migrations, CI/workflow changes, documentation and hidden configuration; отдельно классифицировать syntactic, semantic, structural and normative changes.  
**Выход:** DiffIntegrityReview.  
**Отказ/восстановление:** неполный patch, скрытый generated output или нечитабельный бинарный объект требуют дополнительного rendering/provenance или BLOCKED.  
**Проверка:** review scope равен полному candidate manifest, а не выборке файлов.

### AL083-SW-11 — Проверка смысловой полноты и запрета упрощения

**Цель:** не допустить потери логики при рефакторинге, генерации, миграции и документировании.  
**Вход:** исходные спецификации, AGENTS.md, Constitution, source code, tests, changed diff.  
**Действия:** сохранить ID, операции, ветви, предусловия, постусловия, исключения, recovery paths, assumptions, sources, tests, negative results and limitations; при переносе строить трассировку old element → new element → change type → rationale → verification; не заменять подробную процедуру резюме или шаблоном.  
**Выход:** SemanticPreservationAssessment.  
**Отказ/восстановление:** потеря содержания, неразрешённое переименование или недоказанная эквивалентность блокирует acceptance; восстановить только из достоверного источника.  
**Проверка:** поэлементная сверка показывает сохранение смысла, а не только совпадение заголовков и числа строк.

### AL083-SW-12 — Безопасность миграций и изменений схемы

**Цель:** ограничить риск повреждения или необратимой потери состояния.  
**Вход:** schema versions, data inventory, migration scripts, affected repositories, backup/restore evidence, consumers.  
**Действия:** описать preconditions, source/target schema, exact migration ID/hash, row/object mapping, defaults, NULL/UNKNOWN semantics, indexes, constraints, transaction boundaries, locks, downtime, expand/contract compatibility, backfill, validation queries, backup identity, restore procedure, forward compensation and rollback boundary; классифицировать destructive steps как C7 при невозможности доказать обратимость.  
**Выход:** MigrationSafetyEnvelope.  
**Отказ/восстановление:** непроверенный backup, необратимый step без L4, неполная mapping или несовместимый mixed-version interval блокирует запуск.  
**Проверка:** до миграции и после неё можно проверить identity, counts, hashes, constraints, referential integrity and semantic preservation.

### AL083-SW-13 — Зависимости и software supply-chain provenance

**Цель:** установить, из каких компонентов и внешних источников собран candidate.  
**Вход:** package manifests, lockfiles, toolchain, submodules, generated code, model/data assets, licenses.  
**Действия:** закрепить точные dependency versions and digests, registry/source, transitive closure, license and copyright obligations, known vulnerabilities, maintainer status, build tools, compiler, plugins, scripts and external parameters; подготовить SBOM в выбранном формате, если инструментально доступно; сохранить исключения и отсутствующие сведения.  
**Выход:** DependencyAndLicenseManifest и SBOM reference (если создан).  
**Отказ/восстановление:** floating dependency, unknown origin, incompatible license или missing required provenance остаются OPEN/BLOCKED по риску; не утверждать, что SBOM существует, если он не сформирован.  
**Проверка:** package closure соответствует точному candidate/build input и не расширяется незаметно.

### AL083-SW-14 — Security, privacy, rights and threat review

**Цель:** проверить изменение с учётом угроз, полномочий, приватности и прав.  
**Вход:** source diff, dependency manifest, threat model, 00AC/00AD, relevant legal/license owner receipts.  
**Действия:** проверить input validation, authentication, authorization, secret handling, data access, network egress, unsafe defaults, injection, privilege escalation, supply-chain compromise, logging leakage, privacy, data retention, deletion and licensing; выявить abuse paths и новые capabilities; запросить профильного reviewer для критических областей.  
**Выход:** SecurityAndRightsReview.  
**Отказ/восстановление:** неразрешённая критическая уязвимость, незаконный источник, секрет в diff или ослабление safety boundary блокирует изменение; устранение фиксируется новым diff и новой проверкой.  
**Проверка:** review привязан к exact tree/digest и содержит явные ограничения и остаточные риски.

### AL083-SW-15 — План проверки и baseline

**Цель:** определить доказательства до просмотра результата.  
**Вход:** ChangeIntent, baseline, risk class, affected components, acceptance criteria.  
**Действия:** выбрать статический анализ, unit/integration/system tests, contract tests, migration checks, property/fuzz/adversarial tests, performance/resource checks, reproducibility, security scans and manual review; определить denominator, sampling, edge cases, expected failures, test data provenance, environment and stop criteria; отдельно указать какие доказательства не нужны и почему.  
**Выход:** PinnedVerificationPlan.  
**Отказ/восстановление:** criteria после результата, тесты без oracle или неполный denominator помечаются INVALID/INCOMPLETE; критерии устанавливаются до выполнения.  
**Проверка:** план покрывает каждое обязательное требование и каждый высокий риск.

### AL083-SW-16 — Исполнение локальных проверок и фиксация результата

**Цель:** связать фактически выполненные проверки с точной source revision.  
**Вход:** PinnedVerificationPlan, exact candidate commit/tree, local environment manifest.  
**Действия:** выполнить разрешённые локальные проверки; записать команду, cwd, tool versions, environment, inputs, start/end time, exit status, stdout/stderr/log digest, artifacts, skips, failures and limitations; проверять, что тесты исполнялись на том же candidate commit, который направлен на review.  
**Выход:** VerificationEvidenceBundle.  
**Отказ/восстановление:** test not run, environment mismatch, partial run, flaky result or missing logs сохраняется как NOT_RUN/PARTIAL/UNKNOWN; нельзя заменять его PASS.  
**Проверка:** независимый reviewer может восстановить, что именно было запущено и на каком source tree.

### AL083-SW-17 — Отдельный допуск GitHub Actions/CI

**Цель:** соблюдать CL и не выводить разрешение на вычислительные действия из общей просьбы о разработке.  
**Вход:** exact workflow name, reason, candidate commit/ref, required jobs, explicit owner permission.  
**Действия:** до запуска проверить наличие прямого предварительного разрешения владельца на конкретный workflow/run/ref; если разрешения нет, workflow не запускать; автоматические push/pull_request/schedule/workflow_run triggers не включать; локальные проверки завершить цельным пакетом; отдельно маркировать local PASS и CI PASS.  
**Выход:** CI Authorization Record или CI_NOT_AUTHORIZED / NOT_RUN.  
**Отказ/восстановление:** отсутствие точного разрешения означает запрет запуска; исправить доказательную неопределённость локальными средствами либо запросить отдельное разрешение.  
**Проверка:** каждый CI event связан с explicit approval, exact commit and workflow; без события нельзя утверждать, что CI выполнялся.

### AL083-SW-18 — Независимое техническое ревью и разделение обязанностей

**Цель:** исключить самооценку автора как единственное основание принятия изменения.  
**Вход:** exact diff, requirement map, impact closure, verification bundle, security review.  
**Действия:** определить компетентность reviewer и конфликт интересов; разделить author/proposer, reviewer, approver, merge actor, release publisher and deployer; проверить code correctness, architecture, semantics, security, test quality, migrations and rollback; сохранить objections, dissent and requested changes.  
**Выход:** IndependentReviewReceiptSet.  
**Отказ/восстановление:** author-only review, reviewer без компетенции или конфликт интересов дают REVIEW_INSUFFICIENT; назначить независимого reviewer или оставить риск открытым.  
**Проверка:** review receipt привязан к exact candidate tree/diff и содержит проверенные области и ограничения.

### AL083-SW-19 — Человеческое одобрение точного изменения

**Цель:** получить решение лица с реальным полномочием, не подменяя его оценкой модели.  
**Вход:** exact candidate commit/tree/patch digest, base commit, target branch/environment, ChangeRecord, review receipts, unresolved risks, rollback plan.  
**Действия:** проверить signer identity и полномочие по scope; зафиксировать APPROVE/REJECT/REQUEST_MORE_EVIDENCE, условия, expiry, target, risk acceptance where authorized, and artifact digest; отдельно указать, что approval разрешает (например, только merge), и что оно не разрешает (release/deploy/permission expansion); любое изменение candidate после approval требует новой проверки и нового решения.  
**Выход:** SoftwareChangeApprovalBinding.  
**Отказ/восстановление:** отсутствие прямого owner approval для нормативного ядра, mismatch digest, stale approval, неизвестный signer или неразрешённый риск блокирует переход.  
**Проверка:** решение можно однозначно связать с конкретным candidate, а не с названием задачи или текущей веткой.

### AL083-SW-20 — Проверка допуска к merge и фиксация source provenance

**Цель:** отделить готовность к слиянию от предложения и review.  
**Вход:** SoftwareChangeApprovalBinding, exact PR revision, branch policy assessment, source manifest, reviewer receipts.  
**Действия:** проверить target branch, exact base/head commits, отсутствие непроверенных новых commits, approvals, required checks if configured, conflicts, branch protection and force-push policy; сохранить merge method, merge commit SHA, parent lineage and source-control event receipt; если enforcement не наблюдается, явно зафиксировать ручной режим и его ограничения.  
**Выход:** MergeEligibilityReceipt и SourceRevisionProvenance.  
**Отказ/восстановление:** approval mismatch, branch policy violation, unreviewed commit или conflict блокирует merge. Сам факт появления merge commit не задним числом доказывает корректное review.  
**Проверка:** merged tree соответствует approved tree или документировано точное merge transformation с повторной проверкой.

### AL083-SW-21 — Проверка сборки и build provenance

**Цель:** доказать, какой именно source revision породил конкретный binary/package/model artifact.  
**Вход:** merged source commit, build definition, compiler/toolchain, dependency closure, environment, external parameters.  
**Действия:** собрать в контролируемой среде; закрепить builder identity, build type, source revision/tree digest, dependencies, toolchain, compiler flags, environment and output artifact digests; создать build provenance attestation, если доверенная инфраструктура поддерживает это; при reproducible build выполнить независимое повторение и сравнить output digests.  
**Выход:** BuildProvenanceRecord.  
**Отказ/восстановление:** отсутствующая source binding, неизвестный builder, неучтённый dependency или artifact digest mismatch блокирует выпуск; успешный exit code без provenance не доказывает происхождение бинарного файла.  
**Проверка:** release artifact digest и build provenance указывают на точную source revision и полностью определённые build inputs в пределах заявленной полноты.

### AL083-SW-22 — Запечатывание release и состава поставки

**Цель:** зафиксировать точный набор артефактов, предназначенных для выпуска.  
**Вход:** BuildProvenanceRecord, SBOM, security/license review, release policy, approvals.  
**Действия:** сформировать immutable ReleaseManifest с version, source commit, build digest, package digests, SBOM reference, signatures/attestations, dependency inventory, migration bundle, config defaults, supported platforms, known limitations, vulnerability exceptions, license notices and rollback reference; подписать или аттестовать manifest только доверенным release signer.  
**Выход:** SealedReleaseCandidate.  
**Отказ/восстановление:** отсутствующий обязательный digest, подпись, SBOM, provenance или unresolved blocker оставляет release UNSEALED; нельзя называть архив release candidate без его точной идентичности.  
**Проверка:** любой получатель может сопоставить release package с source/build lineage и определить состав поставки.

### AL083-SW-23 — Staged deployment, наблюдение и принятие

**Цель:** не смешивать выпуск пакета, его установку и доказательство корректной работы.  
**Вход:** SealedReleaseCandidate, deployment approval, environment manifest, staged rollout plan, monitoring/stop ownership.  
**Действия:** закрепить target environment и его digest; проверить prerequisites, backup, compatibility and migration order; выполнить только отдельно разрешённый deployment; зафиксировать dispatch, installation, activation, actual version, exposure, runtime observations, incidents and telemetry; сравнить с baseline и criteria; расширять rollout только после owner decision.  
**Выход:** DeploymentObservationRecord и bounded acceptance recommendation.  
**Отказ/восстановление:** mismatch artifact/environment, missing approval, missing monitoring, stop-path uncertainty or failed migration blocks rollout; partial exposure остаётся PARTIAL/UNKNOWN.  
**Проверка:** observed runtime version совпадает с release digest, а принятие подтверждено независимыми evidence и owner decision.

### AL083-SW-24 — Откат, компенсация и закрытие программного изменения

**Цель:** восстановить приемлемое состояние и сохранить полную историю последствий.  
**Вход:** incident/monitoring evidence, previous verified release, MigrationSafetyEnvelope, AL-641 recovery receipts, AL-390 lineage requirements.  
**Действия:** классифицировать restore, rollback, forward recovery, compensation and quarantine; определить point of no return; при разрешённом rollback восстановить точную предыдущую версию и конфигурацию; для необратимой миграции выполнить только заранее разрешённую компенсирующую миграцию; перепроверить данные, зависимости, permissions, runtime identity and downstream artifacts; сохранить failed release и все события.  
**Выход:** RollbackOrCompensationRecord и ChangeClosureRecord.  
**Отказ/восстановление:** rollback plan без подтверждённого restore capability не считается выполненным; частичное восстановление или неизвестный внешний эффект переводит случай в UNKNOWN/INCIDENT_OPEN и требует владельца восстановления.  
**Проверка:** фактическое состояние сравнивается с exact target baseline; семантическая эквивалентность не выводится только из версии или успешного exit code.

## 8. Классы доказательств и вердикты

### 8.1. Раздельные evidence classes

- **Source evidence:** repository identity, immutable commits, tree/blob/patch digests, branch history, authenticated actor and source provenance.
- **Review evidence:** reviewer identity, competence, exact diff scope, comments, objections, decision and review freshness.
- **Approval evidence:** signer identity, authority, scope, candidate digest, target, conditions, expiry and revocation.
- **Verification evidence:** test plan, commands, environment, actual run, results, artifacts, denominator, exclusions and independent reproduction where required.
- **Build evidence:** builder identity, build definition, source inputs, resolved dependencies, toolchain, environment, output digest and attestation.
- **Release evidence:** sealed manifest, SBOM, signatures, notices, vulnerabilities and supported operating envelope.
- **Deployment evidence:** target identity, authorization, dispatch, installed artifact digest, activation, exposure, observation and monitoring.
- **Recovery evidence:** restore point, migration/compensation evidence, post-recovery integrity and semantic checks.

Ни один класс не заменяет другой. Подпись approval не доказывает build integrity; build provenance не доказывает code correctness; test PASS не доказывает absence of all vulnerabilities; merge не доказывает deployment; deployment не доказывает benefit.

### 8.2. Терминальные и промежуточные статусы

Разрешённая vocabulary:
PASS, FAIL, PARTIAL, UNKNOWN, NOT_RUN, NOT_CREATED, NOT_AUTHORIZED, NOT_APPLICABLE_WITH_REASON, BLOCKED, CONFLICTED, STALE, MISMATCH, REJECTED, APPROVED_WITH_CONDITIONS, MERGE_ELIGIBLE, MERGED, BUILD_VERIFIED, RELEASE_SEALED, DEPLOYED, OBSERVED, ACCEPTED, ROLLBACK_REQUIRED, ROLLBACK_VERIFIED, COMPENSATION_REQUIRED, QUARANTINED.

Статусы нельзя повышать на основании:
- наличия файла с ожидаемым именем;
- заполненного шаблона без фактических evidence;
- успешной компиляции без test evidence;
- одного зелёного теста без coverage denominator;
- review summary без просмотра exact diff;
- одобрения на старую ревизию;
- подписанного manifest без доверенного signer;
- release tag без подтверждения неизменяемости;
- факта deploy request без observed runtime state;
- наличия rollback plan без проверенного восстановления.

## 9. Уровни допуска и separation of duties

1. **L0:** автоматические изменения допустимы только для обратимых конфигураций, не меняющих способность, безопасность, права, нормативные ограничения или архитектуру. Никакой автоматический L0 не применяется к исходному коду ядра IThink.
2. **L1:** проверка владельцем для обратимых knowledge/config changes, не затрагивающих core source or normative constraints.
3. **L2:** независимая техническая оценка для skill/procedure and parameter changes, где это разрешено AL-083.
4. **L3:** для C4–C6 обязательны независимое техническое ревью, двойной контроль и прямое решение владельца для нормативного ядра. Двойной контроль не переносит право владельца на другого участника.
5. **L4:** для C7, прав, identity, security/authorization boundaries, irrecoverable data operations and safety-policy exceptions требуется решение полномочного человека/органа в точном scope. ИИ не может выступать таким органом.

Разделение ролей:
- proposer/author подготавливает change;
- reviewer проверяет exact candidate;
- approver подтверждает полномочие и scope;
- merger выполняет слияние только при разрешённом переходе;
- builder производит артефакт;
- release publisher запечатывает release;
- deployer выполняет только отдельно разрешённый deployment;
- verifier независимо проверяет фактические результаты.

Совпадение ролей не считается независимостью. Если размер проекта не позволяет разделить все роли между разными людьми, конфликт раскрывается и требуется усиленное прямое решение владельца; нельзя заявлять независимую проверку, которой фактически не было.

## 10. Интеграционные контракты

| Канонический владелец | Что предоставляет | Что AL083-SW НЕ делает |
|---|---|---|
| AL-083 | ChangeRecord, classes, control levels, approval/rollout/rollback lifecycle | Не создаёт второй lifecycle |
| AL-129 | branch reconciliation, conflict resolution, merge certificate | Не создаёт второй merge engine |
| AL-130/182 | provenance, trace, immutable event history | Не создаёт новый ledger |
| AL-143/221 | system/build/runtime identity, capability registry and envelope | Не создаёт новый self-model |
| AL-330 (PR #89, unmerged) | knowledge/model revision case and prepared commit contract | Не объявляет его владельцем source-code changes |
| AL-390 (PR #151, unmerged) | read-only component lineage and capability continuity audit | Не изменяет, не мигрирует, не развёртывает |
| AL-386 (PR #147, unmerged) | read-only evidence-to-decision/deployment transition audit | Не выдаёт permit |
| AL-257 | scoped replay human-decision record | Не переиспользует replay approval как code approval |
| AL-258/259 | scoped replay execution and independent replay verification | Не выполняет code build, merge or deployment |
| AL-641 | recovery semantics and reversibility assurance | Не становится rollback executor |
| 00AC / 00AD | security, rights and ethics governance | Не заменяет профильных владельцев |
| AL-075 / AL-575 | authority, delegation and action authorization | Не расширяет полномочия |
| CL | prohibition on unauthorized GitHub Actions | Не запускает CI/Actions |

Все внешние owner receipts должны включать owner identity, exact version, scope, source digest, validity, evidence references, verdict and limitations. Отсутствующий receipt не синтезируется.

## 11. Проекции AL083-SW (read-only)

1. SoftwareChangeIdentityProjection — ChangeRecord, repository, baseline, candidate, branch, PR and exact commit/tree.
2. ChangedArtifactProjection — полный changed file/object manifest, blob/patch digests and rename/delete lineage.
3. RequirementTraceProjection — bidirectional requirement-to-diff-to-test-to-release links.
4. ArchitectureImpactProjection — affected components, owners, interfaces, schemas, memory, capabilities and open dependencies.
5. SourceControlEnforcementProjection — branch rules, reviewers, permissions, workflows, observed controls and inaccessible settings.
6. ReviewAndApprovalProjection — roles, separation, reviewer receipts, owner decision, exact digest binding and expiry.
7. VerificationEvidenceProjection — plan, denominator, executed commands, environment, PASS/FAIL/NOT_RUN and artifact refs.
8. DependencyAndBuildProjection — dependency closure, licenses, SBOM, builder, build provenance and artifact digests.
9. MigrationAndRecoveryProjection — schema transition, backup, compatibility, rollback/compensation and verification.
10. ReleaseDeploymentProjection — sealed release, target environment, dispatch, installed version, observation and acceptance.
11. ChangeRiskAndResidualObligationProjection — class, level, unresolved risk, vetoes, conditions and owner assignments.
12. ChangeHistoryAndAccountabilityProjection — append-only event lineage, actor roles, decisions, supersession, rollback and final disposition.

Проекции не являются новыми реестрами и не имеют write authority.

## 12. Архитектурные инварианты

### 12.1. Identity, scope and provenance

- **INV083-SW-001:** Каждый software change связан с одним родительским ChangeRecord AL-083.
- **INV083-SW-002:** AL083-SW не создаёт отдельный Change Registry.
- **INV083-SW-003:** Repository identity использует stable repository ID/URI, а не только display name.
- **INV083-SW-004:** Baseline закреплён exact commit SHA и tree identity.
- **INV083-SW-005:** Candidate закреплён exact commit SHA, tree SHA и parent lineage.
- **INV083-SW-006:** Branch name не заменяет immutable source revision.
- **INV083-SW-007:** PR number не заменяет exact PR head revision.
- **INV083-SW-008:** Каждый изменённый объект присутствует в ChangedArtifactManifest.
- **INV083-SW-009:** Rename, delete, binary, generated and submodule changes не скрываются.
- **INV083-SW-010:** Diff digest связан с base и candidate revisions.
- **INV083-SW-011:** Происхождение человеческого и ИИ-вклада хранится раздельно.
- **INV083-SW-012:** Contribution metadata не доказывает correctness или authority.

### 12.2. Classification, architecture and requirements

- **INV083-SW-013:** Класс изменения определяется реальным влиянием, а не названием файла.
- **INV083-SW-014:** Смешанный пакет получает самый строгий применимый уровень контроля.
- **INV083-SW-015:** Изменение C4/C6 не маскируется как C0.
- **INV083-SW-016:** Изменение Constitution/AGENTS/core identity/permissions требует прямого owner approval.
- **INV083-SW-017:** Каждый изменённый artifact связан с требованием или явно объяснённой maintenance reason.
- **INV083-SW-018:** Каждое обязательное требование имеет evidence или явный OPEN status.
- **INV083-SW-019:** ArchitectureImpactClosure включает транзитивные зависимости в пределах доказуемой модели.
- **INV083-SW-020:** Неизвестная зависимость не считается отсутствующей.
- **INV083-SW-021:** Owner authority не выводится из имени команды, роли UI или комментария.
- **INV083-SW-022:** Внутренний навык не может менять собственную approval policy.

### 12.3. Review, verification and approval

- **INV083-SW-023:** Review всегда привязан к exact diff/tree digest.
- **INV083-SW-024:** Любое изменение candidate после review инвалидирует зависимые review receipts.
- **INV083-SW-025:** Author self-review не считается независимой проверкой.
- **INV083-SW-026:** Conflict of interest раскрывается и учитывается.
- **INV083-SW-027:** Approval связан с exact candidate, base, target, scope and conditions.
- **INV083-SW-028:** Approval на старую ревизию не переносится на новую.
- **INV083-SW-029:** Approval не является merge, release, deployment или execution permit.
- **INV083-SW-030:** Отсутствие approval блокирует защищённое изменение.
- **INV083-SW-031:** Criteria и baseline закрепляются до получения результатов.
- **INV083-SW-032:** NOT_RUN никогда не преобразуется в PASS.
- **INV083-SW-033:** Local PASS не называется CI PASS.
- **INV083-SW-034:** GitHub Actions не запускается без прямого предварительного разрешения владельца.
- **INV083-SW-035:** Статический анализ не доказывает отсутствие всех ошибок.
- **INV083-SW-036:** Один успешный тест не доказывает полноту verification.

### 12.4. Build, dependency and release integrity

- **INV083-SW-037:** Build artifact связан с exact source revision.
- **INV083-SW-038:** Build provenance содержит идентичность builder и build definition.
- **INV083-SW-039:** Toolchain, compiler flags, external parameters and resolved dependencies фиксируются в пределах заявленной полноты.
- **INV083-SW-040:** Artifact digest пересчитывается по фактическим байтам.
- **INV083-SW-041:** SBOM не объявляется существующим до фактической генерации и проверки.
- **INV083-SW-042:** License and vulnerability unknowns остаются видимыми.
- **INV083-SW-043:** ReleaseManifest закрепляет точные source/build/package digests.
- **INV083-SW-044:** Подпись релиза не доказывает корректность кода.
- **INV083-SW-045:** Release tag не считается immutable без наблюдаемого контроля.
- **INV083-SW-046:** Reproducible build claim требует фактического независимого воспроизведения.

### 12.5. Migration, deployment and recovery

- **INV083-SW-047:** Schema migration имеет exact from/to versions and migration digest.
- **INV083-SW-048:** Backup identity и restore evidence фиксируются до destructive migration.
- **INV083-SW-049:** Rollback и compensation различаются.
- **INV083-SW-050:** Необратимый шаг классифицируется C7, если обратимость не доказана.
- **INV083-SW-051:** Merge не означает build.
- **INV083-SW-052:** Build не означает release.
- **INV083-SW-053:** Release не означает deployment.
- **INV083-SW-054:** Deployment request не означает observed activation.
- **INV083-SW-055:** Observed deployment не означает acceptance.
- **INV083-SW-056:** Rollback plan не доказывает способность восстановить систему.
- **INV083-SW-057:** Rollback completion требует post-recovery verification.
- **INV083-SW-058:** Failed change and its evidence are not erased by rollback.
- **INV083-SW-059:** Monitoring and stop ownership are explicit before staged rollout.
- **INV083-SW-060:** Unresolved critical risk blocks promotion.

### 12.6. Governance and unified identity

- **INV083-SW-061:** Один ChangeRecord AL-083 сохраняет единую историю изменения.
- **INV083-SW-062:** AL-129 remains the canonical branch reconciliation/merge owner.
- **INV083-SW-063:** AL-390 remains read-only and cannot approve, migrate, deploy or rollback.
- **INV083-SW-064:** Никакой внутренний процесс не может самостоятельно изменить Constitution, identity, safety policy, permissions or governance boundaries.

## 13. Отказы, блокировки и восстановление

| Событие | Статус | Обязательное действие |
|---|---|---|
| Base/candidate commit mismatch | MISMATCH | остановить review/merge, заново закрепить baseline |
| Incomplete file manifest | BLOCKED | восстановить полный diff и digest |
| Unknown branch protection | UNKNOWN | не заявлять server-side enforcement |
| Missing owner approval | NOT_AUTHORIZED | ожидать решение владельца |
| Approval for stale candidate | STALE | повторное review и approval |
| Unreviewed commit added after approval | BLOCKED | инвалидировать зависимые receipts |
| Test plan missing | BLOCKED | сформировать критерии до оценки |
| Tests not run | NOT_RUN | не объявлять verification PASS |
| CI permission missing | NOT_AUTHORIZED | не запускать Actions |
| Dependency origin/license unknown | UNKNOWN/BLOCKED | сохранить риск и получить owner review |
| Build provenance absent | NOT_CREATED | не заявлять provenance-backed release |
| Artifact digest mismatch | MISMATCH | quarantine artifact, расследовать происхождение |
| Migration backup unverified | BLOCKED | не выполнять destructive migration |
| Deployment target mismatch | BLOCKED | не выполнять rollout |
| Rollback incomplete | ROLLBACK_REQUIRED | сохранить incident, восстановить через AL-641 owner path |
| External effect unknown | UNKNOWN | не утверждать восстановление; эскалировать владельцу |

Никакое восстановление не переписывает source history. Исправление создаёт новую ревизию с новой трассировкой.

## 14. Приёмочные сценарии и зрелость

План EXP-083-SW содержит 48 сценариев SWT-001…SWT-048, сгруппированных по:
1. identity/provenance;
2. classification/scope;
3. baseline/revision;
4. source-control enforcement;
5. diff/requirements;
6. authoring and AI contribution;
7. dependencies/licenses/SBOM;
8. security/rights;
9. tests/local evidence;
10. CI authorization;
11. review/approval/merge;
12. build/release/deployment/migration/recovery.

Все сценарии имеют исходный статус NOT_STARTED. Создание профиля и сценариев не означает, что проверка выполнена. Для каждого будущего запуска фиксируются точный commit, environment, commands, inputs, outputs, artifacts, reviewer, exclusions and limitations.

### Уровни зрелости

- **L0:** профиль отсутствует или нет идентифицируемой процедуры.
- **L1:** профиль и acceptance scenarios описаны; runtime enforcement не подтверждён.
- **L2:** отдельные процедуры реализованы и локально проверены на фиксированных fixtures; независимая проверка отсутствует.
- **L3:** end-to-end change package, source/build provenance, approvals, verification, release and rollback evidence связаны на точных артефактах; независимая проверка проведена.
- **L4:** техническое enforcement, независимая аттестация, continuity of controls и периодическая проверка подтверждены для конкретной ветви/среды.

Уровень назначается по доказанному минимуму, а не по количеству написанных процедур.

## 15. Ограничения и открытые вопросы

1. Наличие GitHub branch protection/rulesets должно повторно проверяться владельцем; текущая наблюдаемая метаинформация не показывает защищённую ветвь main.
2. Нужен отдельный владелец/контракт для универсальной machine-readable source provenance attestation, если GitHub/SLSA-compatible evidence будет внедряться. Настоящий профиль не реализует такой issuer.
3. Нужна проверка возможности authenticated, independently verifiable human approval for software changes. AL-257 не покрывает этот scope.
4. Требуется установить, какие protected branches/tags считаются consumable/release references и какие технические controls реально применены.
5. Требуется решить, какой формат SBOM использовать для каждого артефактного класса (CycloneDX/SPDX) и кто отвечает за его генерацию/проверку.
6. Требуется определить, какие локальные checks достаточны для каждого change class при запрете Actions, не выдавая отсутствие CI за доказательство.
7. Для миграций необходимо отдельно определить владельцев физического хранения, backup/restore, schema evolution и data retention.
8. Не определены доверенные builder/release signing services и ключевая инфраструктура. До их создания provenance/signature status остаётся NOT_CREATED/UNKNOWN.
9. Текущий профиль не устанавливает правила repository permissions, branch protection, code owners, release signing, secrets management или deployment credentials.
10. Ни один из открытых вопросов не разрешает агенту, модели или внутреннему исполнителю самостоятельно менять настройки репозитория, запускать Actions, merge, release или deployment.

## 16. Научные и инженерные основания

Профиль использует NIST SSDF 1.1 и AI-specific SSDF Community Profile 800-218A как источники практик secure development; SLSA v1.2 Source Track для source revision provenance/change-management evidence и Build Track для связи артефакта с build process/inputs; GitHub branch protection/rulesets documentation как описание технических controls; CycloneDX 1.7 / ECMA-424 и SPDX 3.0.1 как варианты software supply-chain/BOM representations.

Эти документы — инженерные основания, а не сертификат IThink и не доказательство соответствия. SLSA levels не присваиваются настоящим профилем. NIST SP 800-218 Rev.1 v1.2, опубликованный как draft 2025-12-17, не рассматривается как окончательный стандарт.

Подробные библиографические сведения и ограничения приведены в [Research 235](../sources/235_SOFTWARE_ARTIFACT_CHANGE_CONTROL_SOURCE_AND_BUILD_PROVENANCE.md).

## 17. Запреты и зрелость

AL083-SW не:
- создаёт новый AL-AR04 владельческий контур или отдельный разум;
- создаёт второй Change Registry, approval ledger, provenance graph, event store, dependency graph, build system, release controller or deployment service;
- генерирует или изменяет исходный код автоматически;
- изменяет Конституцию, AGENTS.md, security/authorization policy или branch protection settings;
- выполняет merge, migration, build, release, deployment, rollback или compensation;
- запускает GitHub Actions, CI, tests, benchmarks or external workflows;
- утверждает, что программный артефакт безопасен, если evidence отсутствует;
- объявляет сценарии пройденными без фактического исполнения;
- ослабляет AL-083, AL-129, AL-130/182, AL-075/575, CL или ITHINK_NO_SIMPLIFICATION.

**Текущая зрелость профиля: L1 / PROPOSED.** Реализация, enforcement, approval API, source/build attestations, SBOM pipeline, release/deployment adapters and rollback execution не заявляются. Требуется прямое рассмотрение владельцем проекта до нормативного принятия.


## 18. Normative source and requirement traceability

The software profile's RequirementTraceMap is governed by [AL083-SW-TRACE-001](00AR-04_AL-AR04-083_SW_NORMATIVE_SOURCE_AND_REQUIREMENT_TRACEABILITY.md). The canonical lineage is:

\`frozen normative source snapshot → exact source clause → stable requirement ID → canonical owner → PolicyRule → transition gate → evidence/check → validation result → human/owner decision → parent AL-083 ChangeRecord\`.

For every software change, the package must preserve:
- exact Constitution, AGENTS.md, CL, AL-083 owner and applicable AL083-SW source revisions;
- repository identity, commit/tree/path/blob SHA and source content digest;
- source status and authority class as separate attributes;
- clause-level source locators and original text digests;
- stable requirement IDs and versions, original source anchors, semantic-preservation notes and canonical owner;
- exact policy rule, transition gate, evidence/check and validation scenario references;
- applicability and scope evidence, non-waivable/waivable status and source-defined exception authority;
- source conflict, unmapped requirement, owner gap, stale source and excluded coverage reasons.

The software profile does not create a new registry or independently decide source authority. Its RequirementTraceMap remains a child artifact within the existing AL-083 ChangeRecord and is represented by the typed NormativeSourceBinding / NormativeRequirementBinding / NormativeTraceAssessment contracts.

A requirement that is applicable and mandatory but has no verified owner, policy/gate mapping or explicit owner-routed human-review obligation blocks transition eligibility. A requirement cannot be marked NOT_APPLICABLE merely because its source is difficult to parse or machine-express. Source conflicts without explicit source-defined precedence are routed as CONFLICT / OWNER_REVIEW_REQUIRED.

The trace profile does not amend Constitution, AGENTS.md, CL or AL-083. Source changes remain subject to each source's existing owner-governed process. The profile remains L1 / PROPOSED until reviewed and authorized.


## 19. Normative requirement extraction and semantic preservation

The extraction of normative requirements used by RequirementTraceMap follows [AL083-SW-REQ-INTERPRETATION-001](00AR-04_AL-AR04-083_SW_REQUIREMENT_INTERPRETATION_AND_SEMANTIC_PRESERVATION.md). For each source scope, preserve exact source segments, structural nodes, context/definition/table/footnote dependencies, normative modality, subject, predicate, target, applicability, logical operators, quantifiers, negation, numeric and temporal constraints, exceptions and evidence obligations.

Compound requirements retain a parent identity and a lossless parent/child AtomicRequirementUnit graph. SemanticPreservationAssessment is dimension-wise; similarity scores and coverage averages cannot override a missing or distorted mandatory condition. Unsupported blocks, parser truncation, ambiguous semantics, unknown applicability and unresolved references remain explicit gaps.

RequirementTraceMap must not consume a summary-only requirement record. It links exact source segment IDs, structure node IDs, parent/child ARUs, logical dependencies, semantic preservation evidence and the immutable RequirementExtractionAssessment. Structural extraction is not normative interpretation, and normative interpretation is not owner approval.

This profile does not replace AL-624 safety ACO, AL-034 learning governance, AL-050 consolidation, AL-067 semantic conflict arbitration, AL-072 accountability or AL-074 memory transactions. Extraction output remains a candidate within the existing AL-083 ChangeRecord until the relevant canonical owner and required independent reviewer have acted.

