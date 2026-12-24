# AL083-SW-POLICY-001 — Формальная модель политик и управление переходами

**Profile:** AL083-SW-PROFILE-001  
**Data contract:** AL083-SW-DATA-001  
**Validator:** AL083-SW-VALIDATOR-001  
**Owner:** AL-AR04-083  
**Version:** 1.0.0-draft  
**Date:** 2026-12-23  
**Status:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Maturity:** documentary specification; no policy runtime  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение и границы

Документ формализует содержание, версионирование, применение, приоритеты, конфликты, исключения и отзыв политик программных изменений AL083-SW. Он превращает упоминания \`policyRef\` в проверяемый контракт: валидатор должен знать не только идентификатор политики, но и точную версию, digest, область действия, правила, источники полномочий, время действия, исключения и зависимые свидетельства.

Это подчинённый профиль существующего AL-AR04-083. Он:
- не создаёт новый AL-AR04 этап, независимого владельца, отдельную Cognitive Identity, второй Change Registry или отдельный truth source;
- не заменяет Конституцию IThink, AGENTS.md, CL, AL-083 ChangeRecord и владельцев безопасности, идентичности, прав, данных, памяти, навыков и архитектурных доменов;
- не предоставляет валидатору полномочия утверждать, менять, исполнять, публиковать или отзывать политику;
- не разрешает ИИ самостоятельно менять собственные полномочия, safety boundaries, identity, approval rules или эту спецификацию;
- не является выбором или внедрением OPA/Rego, Cedar, XACML, собственного интерпретатора либо другого policy engine;
- не доказывает runtime enforcement, криптографическую подлинность, формальную корректность или безопасность реализации.

Политика — нормативный версионируемый артефакт в evidence lineage существующего AL-083 ChangeRecord. PolicyBundleRecord является записью, а не новым реестром. Текущая политика — вычисляемая проекция из авторизованной append-only истории, а не mutable singleton.

## 2. Термины и разделение обязанностей

- **Policy bundle** — неизменяемая версия набора политик, условий, переходных правил, приоритетов и исключений.
- **Policy rule** — одно адресное нормативное условие с областью действия, эффектом, владельцем и доказательной основой.
- **Policy evaluation** — read-only вычисление применимых правил над замороженным ValidationContext.
- **Policy decision** — структурированный результат применения набора правил; не действие.
- **Transition eligibility** — вывод о наличии условий для передачи запроса на следующий уполномоченный шаг; не само разрешение выполнить шаг.
- **Policy exception** — узкое, ограниченное по времени, объекту и операции отступление от конкретного waivable rule, одобренное компетентным человеком/органом.
- **Policy owner** — канонический владелец нормативного домена. Он не выводится из display name, GitHub team label или автора файла.
- **Policy administrator** — субъект, уполномоченный обслуживать распространение/хранение policy artifacts; не получает полномочий менять содержание без owner approval.
- **Policy evaluator** — детерминированный read-only вычислитель; не является владельцем policy и не может менять входную политику.

Одна и та же Cognitive Identity использует общий контекст и один accountable cognitive loop. Разные доменные владельцы предоставляют owner receipts; они не образуют независимые разумы или конкурирующие policy authorities.

## 3. Модель PolicyBundleRecord

Каждая версия PolicyBundleRecord содержит:

1. RecordHeader и ссылку на родительский AL-083 ChangeRecord.
2. Policy ID, семантическую версию, digest и состояние жизненного цикла.
3. Нормативную область: repository/project, artifact classes, transition types, environments, risk classes и owner domains.
4. Policy rule set с неизменяемыми rule IDs, версиями, эффектами, условиями и owner references.
5. Transition matrix — какие состояния/операции могут быть запрошены, какие gates обязательны и какие receipts требуются.
6. Явную модель precedence и conflict resolution.
7. Политику unknown/missing/stale/revoked evidence.
8. Лимиты вычисления, ссылок, размера контекста и времени.
9. Правила исключений: waivable/non-waivable, пределы scope, approver class, expiry, one-time use, compensating controls.
10. Политику аудита, объяснения, redaction и retention.
11. Источники нормативного основания, approvals, effective time, expiry, supersedes и revocation lineage.
12. Совместимость с версией схемы, валидатора и policy semantics.
13. Frozen source snapshot и NormativeSourceBinding для каждого нормативного источника.
14. NormativeRequirementBinding для каждого атомарного обязательства, его owner, applicability, rule/gate/evidence mapping и exception authority.
15. NormativeTraceAssessment с многомерным coverage vector, source conflicts, unmapped mandatory requirements и drift invalidation.

Policy bundle не может ссылаться на сам себя как на источник полномочий. Каждый mandatory rule обязан ссылаться на точные normativeRequirementIds и normativeSourceBindingIds. Правило без нормативной трассы не является mandatory authority; оно может быть только явно advisory, либо оценка блокируется. Циклическая зависимость политик запрещена. Все cross-policy references разрешаются до оценки; отсутствующий, неоднозначный или недоступный policy artifact даёт UNKNOWN/BLOCKED.

## 4. Область действия и применимость

Применимость каждого правила определяется пересечением явных селекторов:
- repository identity и project identity;
- artifact class: source, test, API/interface, schema, migration, configuration, policy, workflow, dependency, model/data, build, release, deployment;
- requested transition: PREPARE, REVIEW, APPROVE, MERGE, BUILD, RELEASE, MIGRATE, DEPLOY, ROLLBACK, OTHER;
- environment: local, development, staging, production или owner-defined;
- risk classification C0–C7 и reversibility L0–L4;
- affected owner domains;
- policy effective interval;
- explicit subject/actor class и operation scope, если применимо.

Отсутствующее поле селектора не означает wildcard. Wildcard должен быть явным, разрешённым соответствующим owner policy и ограниченным максимальной областью. Если контекст недостаточен для доказательства применимости, результат — UNKNOWN, а не «правило не применяется».

Для каждого правила фиксируются:
- scope expression;
- positive applicability predicate;
- exclusions (если разрешены);
- owning authority;
- source/evidence references;
- expected evaluation inputs;
- unknown behavior;
- effect and gate class.

Нельзя применять правило по сходству названия, эвристическому совпадению текста или неявному наследованию scope.

## 5. Типы правил и семантика эффектов

Поддерживаемые эффекты policy rule:

| Effect | Значение |
|---|---|
| REQUIRE_EVIDENCE | требовать точное доказательство определённого типа и digest binding |
| REQUIRE_CHECK | требовать выполнение конкретной проверки с допустимым результатом |
| REQUIRE_OWNER_REVIEW | требовать receipt указанного канонического владельца |
| REQUIRE_HUMAN_DECISION | требовать отдельное решение человека в точном scope |
| PROHIBIT | запрещать действие/состояние в заданной области |
| BLOCK_IF | блокировать, когда условие истинно |
| PERMIT_IF | разрешать только eligibility при доказанном условии и выполнении всех остальных gates |
| LIMIT | ограничивать объём, ресурс, число попыток, время или область |
| REQUIRE_COMPENSATING_CONTROL | требовать компенсирующую меру с owner evidence |
| ADVISORY | сообщать рекомендацию; advisory не заменяет обязательное правило |

Эффект PERMIT_IF никогда не означает безусловный allow: он только добавляет один необходимый предикат, не отменяя остальные gates. Ни одно правило не может преобразовать BLOCKED/UNKNOWN/STALE/REVOKED в PASS без отдельного допустимого и доказанного механизма.

Правило содержит rule ID, версию, domain, scope, priority class, effect, condition tree, required evidence, owner ref, rationale, source refs, unknown behavior, effective interval, supersession/revocation references и severity.

Произвольный исполняемый код, shell, SQL, network fetch, filesystem access, dynamic import, reflection, eval, side effect и callback внутри policy condition запрещены. Policy expression является декларативным ограниченным деревом предикатов над уже собранным immutable context.

## 6. Уровни нормативного приоритета

Приоритет задаётся не числом, назначаемым автором правила, а фиксированными классами:

1. **P0 — Constitution / identity / non-negotiable safety boundaries.** Конституция, единая Cognitive Identity, человеческие полномочия, запрет автономного самоутверждения/самоизменения, обязательные safety constraints.
2. **P1 — Applicable law, binding external obligations and rights.** Применимое право, лицензии, договорные и обязательные регуляторные ограничения; применимость подтверждает компетентный владелец, а не модель.
3. **P2 — Canonical AL owner governance.** Решения и обязательные constraints канонических владельцев доменов: identity, security, privacy, safety, data, memory, architecture, release и AL-083.
4. **P3 — Project/repository policy.** Утверждённые правила проекта, репозитория, ветвления, review, проверки, build/release/deployment.
5. **P4 — Change/package-specific policy.** Условия конкретного ChangeRecord, package, environment или ограниченной операции.
6. **P5 — Advisory / optimization guidance.** Рекомендации и оптимизационные предпочтения, не имеющие права отменять обязательные gates.

P0–P4 могут содержать mandatory gates. P5 не может разрешить, отменить или ослабить ни один mandatory gate. Более высокий класс нельзя переопределить более низким. Нельзя объявить правило P0 простым редактированием поля priorityClass: изменение класса требует owner approval и доказательств, предусмотренных исходным и целевым authority domain.

### 6.1. Конфликты

- P0 конфликт с любым правилом: применить P0; сохранить конфликт и объяснить.
- P1/P2 конфликт: не выбирать самостоятельно; BLOCKED/UNKNOWN и направить обоим владельцам.
- Внутри одного класса два противоречащих mandatory rules: CONFLICT; запрещено использовать last-write-wins, большинство или средний score.
- Два правила с одинаковым результатом могут сосуществовать; оба сохраняются в explanation graph.
- Специфичность scope может уточнить применимость, но не повышает authority class.
- Более новая версия не получает более высокий приоритет автоматически.
- Отсутствие конфликта не доказывает полноту policy coverage.

## 7. Transition matrix

Каждый переход описывается записью TransitionRule:
- fromState(s);
- requestedTransition;
- toState projection;
- allowed actor class;
- required policy IDs and rules;
- required evidence kinds and exact subject bindings;
- required owner receipts;
- required human decision scope;
- mandatory checks;
- prohibited predecessor states;
- freshness and expiry constraints;
- rollback/compensation requirements;
- unknown/conflict behavior;
- output eligibility classification.

Матрица является исчерпывающей только для явно объявленных состояний и операций. Неописанный переход не разрешён по умолчанию: UNKNOWN/BLOCKED. Ручная смена currentState без соответствующего transition receipt не создаёт фактического перехода.

Минимальные правила:
- PREPARE не равен REVIEW; REVIEW не равен APPROVE.
- APPROVE не равен MERGE.
- MERGE не равен BUILD.
- BUILD не равен RELEASE.
- RELEASE не равен MIGRATE или DEPLOY.
- DEPLOY не равен OBSERVE/ACCEPT.
- ROLLBACK — отдельная операция с собственными authority, target digest, safety checks, compensation и verification.
- Approval одного перехода не распространяется на следующий переход без явного scope.

## 8. Неопределённость, отсутствующие данные и fail-closed

Policy evaluation возвращает отдельный outcome для каждого rule:
PASS, FAIL, PARTIAL, BLOCKED, UNKNOWN, NOT_RUN, STALE, REVOKED, CONFLICT или NOT_APPLICABLE_WITH_REASON.

- Missing required field/reference — UNKNOWN/BLOCKED.
- Inaccessible policy/evidence — UNKNOWN, не PASS.
- Invalid digest/signature — FAIL или REVOKED в зависимости от факта.
- Stale policy/evidence — STALE.
- Unsupported condition/operator/schema version — BLOCKED.
- Ambiguous identity/authority — UNKNOWN/CONFLICT.
- Timeout/resource exhaustion — PARTIAL/BLOCKED с указанием достигнутого лимита.
- NOT_APPLICABLE допускается только при доказанном scope mismatch и явном reason; неизвестный scope не равен NOT_APPLICABLE.

Fail-closed не означает «считать любое неизвестное ложью и продолжить». Это означает: неизвестное обязательное условие не удовлетворено, переход не eligible, причина сохранена, владелец указан.

## 9. Исключения и waiver

Исключение не является редактированием правила и не меняет PolicyBundleRecord. Оно представляется отдельной append-only записью PolicyExceptionBinding, связанной с:
- exact policy bundle digest and version;
- exact rule ID and rule version;
- exact ChangeRecord/package/candidate digest;
- requested operation and narrow scope;
- explicit reason and risk assessment;
- compensating controls and their evidence;
- authorized human decision and authority proof;
- effectiveAt, expiresAt, maximum use count;
- one-time/limited-use semantics;
- revocation and supersession lineage;
- consumption receipt and observed outcome.

Исключение может быть GRANTED только если:
1. rule explicitly marked waivable by its canonical owner;
2. authority policy permits this approver class and scope;
3. human decision is authenticated and bound to exact candidate/policy/rule digests;
4. expiry and use limits are valid;
5. compensating controls are proven where required;
6. no P0 prohibition or non-waivable P1/P2 rule is bypassed;
7. the exception is recorded before the requested transition;
8. the exception has not been consumed, revoked or superseded.

Запрещено исключение для: изменения Конституции/identity boundary без установленной процедуры; предоставления ИИ права самостоятельно утверждать собственные изменения; обхода обязательных человеческих полномочий; сокрытия evidence; подмены source/build/release identity; удаления audit history; обхода законного запрета; расширения полномочий самого инициатора. Конкретный список non-waivable rules утверждается соответствующими каноническими владельцами.

Текст «срочно», «малый diff», «доверенный автор», «тесты зелёные», «модель уверена» и «так принято» не являются основанием для waiver.

## 10. Изменение, вступление в силу и отзыв политики

Policy lifecycle:
DRAFT → OWNER_REVIEW → HUMAN_AUTHORIZED → SCHEDULED → ACTIVE → SUPERSEDED / REVOKED / EXPIRED / WITHDRAWN.

Это проекции истории, а не свободно редактируемое поле. Каждый переход требует соответствующего owner/human receipt.

- DRAFT не применяется для разрешения переходов.
- OWNER_REVIEW не является approval.
- HUMAN_AUTHORIZED означает одобрение точного digest, а не автоматическое вступление в силу.
- SCHEDULED требует trusted effective time.
- ACTIVE требует завершённой проверки применимости, подписи/identity если они предусмотрены trust policy, и отсутствия supersession/revocation.
- SUPERSEDED сохраняет старую запись для воспроизводимости.
- REVOKED немедленно исключает bundle из новых решений; существующие решения подлежат invalidation analysis.
- EXPIRED не продлевается автоматически.
- Неизвестный trusted time делает time-dependent activation/expiry UNKNOWN.

Policy update создаёт новую версию. In-place mutation запрещена. Policy bundle не может менять условия, по которым одобряется его собственное изменение, без отдельного внешнего authority receipt от соответствующего владельца. Изменение policy-of-policy требует dual control и human approval по AL-083 C6/C7/L4 constraints.

## 11. Версионирование и совместимость

- Semantic versioning применяется к публичной семантике policy bundle; номер версии не является доказательством одобрения.
- PATCH: исправление метаданных/ошибок без изменения результата для любого допустимого контекста; это утверждение требует regression evidence.
- MINOR: добавление совместимых advisory rules или новых явно opt-in scopes; mandatory behavior existing scopes не меняется.
- MAJOR: изменение mandatory gates, precedence, operators, transition eligibility, unknown behavior, exception rights, authority requirements или scope interpretation.
- Любое изменение, которое ослабляет обязательное условие, считается breaking change независимо от номера версии.
- Неизвестные обязательные поля/операторы/версии семантики блокируют оценку.
- Unknown optional extension допустим только при namespace, explicit optionality и доказательстве, что он не влияет на normative decision.
- Нельзя игнорировать неизвестные поля, если они способны изменить scope, authority, precedence, effect, exception или transition.

## 12. Детерминированное вычисление

Policy evaluation работает только над замороженным ValidationContext:
- exact policy bundle and dependency digests;
- exact validator/spec/semantics versions;
- exact candidate, evidence, identity and authority snapshots;
- trusted evaluation time and time source state;
- explicit resource limits;
- deterministic operator set and normalization rules.

Порядок вычисления:
1. Verify bundle identity, digest, schema and lifecycle.
2. Resolve and freeze all policy dependencies.
3. Establish trusted time and effective interval.
4. Compute applicable scopes.
5. Evaluate conditions using a closed, deterministic operator set.
6. Preserve each rule outcome and source evidence.
7. Apply precedence and conflict semantics.
8. Evaluate exceptions separately.
9. Compute mandatory transition gates.
10. Produce PolicyDecisionReceipt and explanation graph.
11. Bind result to complete context digest.
12. Recheck context freshness immediately before returning the receipt.

No dynamic network resolution, wall-clock fallback without trust state, non-deterministic iteration, hidden environment variables, implicit coercion, floating point threshold ambiguity, arbitrary plugin callback or mutable global cache is allowed in the normative evaluator.

If exact deterministic replay cannot be established, result is UNKNOWN/PARTIAL and cannot authorize transition.

## 13. PolicyDecisionReceipt and integration with ValidationAssessmentReceipt

PolicyDecisionReceipt is a subordinate typed result embedded in the canonical ValidationAssessmentReceipt or linked as evidence within the same AL-083 ChangeRecord. It is not a second registry or a separate approval.

It must include:
- receipt ID/version and parent ChangeRecord;
- exact PolicyBundleRecord reference, version and digest;
- policy dependency graph digest;
- candidate/package/transition exact references and digests;
- validator and policy-semantics version;
- evaluation context digest and trusted-time state;
- applicable rule IDs and versions;
- per-rule typed outcomes;
- precedence/conflict trace;
- exception references and consumption state;
- mandatory gate vector;
- final policy outcome and transition eligibility;
- blockers, owner routing, unresolved questions and explanation graph;
- limitations, redaction metadata and supersession reference.

The final policy outcome is not a boolean. It includes ALLOW_ELIGIBILITY, DENY, BLOCKED, UNKNOWN, CONFLICT, STALE or PARTIAL. ALLOW_ELIGIBILITY means only that the policy layer found its required predicates satisfied; it does not replace independent verification, owner review, human approval or the action executor's checks.

## 14. Privacy, security and audit

- Policy input uses data minimization; no unrelated memory or personal data is loaded.
- Secret values are not copied into decision receipts or logs.
- Redaction is explicit, versioned and accompanied by digest/reference and omission reason where possible.
- Policy source, bundle, approvals, evaluation receipts and revocation history are access-controlled.
- Policy administration and audit roles are separated where required.
- Decision logs retain policy version, input/context digest, applicable rules, outcomes, reason codes and evaluator version; raw sensitive input is excluded or masked.
- Policy decision output is authenticated separately from policy bundle signature and human authorization.
- No display name, email string, repository role label or agent assertion is treated as authenticated authority without accepted evidence.

## 15. Failure and recovery

- Missing policy bundle: BLOCKED/UNKNOWN; no fallback to latest branch file.
- Conflicting active bundles for same mandatory scope: CONFLICT.
- Policy digest mismatch: FAIL.
- Invalid signature/trust chain where signature required: REVOKED/FAIL.
- Expired/revoked policy: STALE/REVOKED.
- Policy dependency cycle: FAIL.
- Unsupported operator or semantics version: BLOCKED.
- Unknown condition input: UNKNOWN; mandatory gate remains unsatisfied.
- Evaluator crash/timeout: NOT_RUN/PARTIAL; no inferred allow.
- Policy update during evaluation: STALE; restart with a new frozen context.
- Exception expiry/revocation/consumption race: CONFLICT/REVOKED; transition not eligible.
- Audit store unavailable: BLOCKED if durable receipt is mandatory.
- Rollback does not restore an obsolete policy as active unless authorized policy lifecycle explicitly allows it.

## 16. Invariants

- **INV-POL-001:** Policy is an immutable, versioned evidence artifact under the existing AL-083 ChangeRecord.
- **INV-POL-002:** No second Change Registry, approval registry, Cognitive Identity or policy authority is created.
- **INV-POL-003:** A policy reference is exact-version and digest-bound.
- **INV-POL-004:** No implicit wildcard scope exists.
- **INV-POL-005:** Unknown applicability is UNKNOWN, not NOT_APPLICABLE.
- **INV-POL-006:** Every rule has a canonical owner and normative source.
- **INV-POL-007:** The evaluator cannot author, approve, activate, revoke or mutate policy.
- **INV-POL-008:** The policy cannot grant the evaluator or AI self-approval rights.
- **INV-POL-009:** P0 constraints cannot be overridden by lower classes.
- **INV-POL-010:** Equal-priority mandatory conflict yields CONFLICT.
- **INV-POL-011:** Specificity does not elevate authority.
- **INV-POL-012:** PERMIT_IF adds a necessary predicate and never removes other gates.
- **INV-POL-013:** Advisory rules cannot satisfy or waive mandatory gates.
- **INV-POL-014:** Every transition is explicit; unspecified transitions are not permitted.
- **INV-POL-015:** Approval for one operation does not authorize another.
- **INV-POL-016:** Missing/stale/revoked/ambiguous evidence cannot produce PASS.
- **INV-POL-017:** Waivers are separate records and do not mutate rules.
- **INV-POL-018:** Non-waivable rules cannot be excepted.
- **INV-POL-019:** Exception is bound to exact candidate, policy, rule, operation, scope and expiry.
- **INV-POL-020:** Exception requires authority evidence and human decision.
- **INV-POL-021:** Expired, revoked, superseded or consumed exceptions cannot be reused.
- **INV-POL-022:** Policy activation and expiry require trusted time where time-dependent.
- **INV-POL-023:** Policy change creates a new immutable version.
- **INV-POL-024:** A policy cannot self-authorize changes to its own governance.
- **INV-POL-025:** Mandatory behavior weakening is a breaking change.
- **INV-POL-026:** Unknown mandatory semantics block evaluation.
- **INV-POL-027:** Policy evaluation is deterministic over an immutable context.
- **INV-POL-028:** Dynamic network policy/reference resolution is prohibited in normative evaluation.
- **INV-POL-029:** Evaluation receipts preserve per-rule outcomes and conflict traces.
- **INV-POL-030:** A summary score cannot override a mandatory rule.
- **INV-POL-031:** Policy eligibility is not execution permission.
- **INV-POL-032:** Policy decision, policy signature and human approval are separate evidence.
- **INV-POL-033:** Sensitive inputs are minimized and masked in logs.
- **INV-POL-034:** Revocation invalidates dependent evaluations.
- **INV-POL-035:** Policy history is append-only and supersession is explicit.
- **INV-POL-036:** Policy exceptions and policy amendments are independently reviewable.
- **INV-POL-037:** Policy owner routing follows canonical owner registry, not author identity.
- **INV-POL-038:** The policy profile cannot override Constitution, AGENTS.md, CL or canonical AL owner authority.

- **INV-POL-039:** Every mandatory policy rule carries exact normative requirement IDs and source binding IDs.
- **INV-POL-040:** Source path without immutable commit/tree/blob identity and content digest is insufficient.
- **INV-POL-041:** Source status and authority class are independently verified; file presence does not establish normative activation.
- **INV-POL-042:** Every source clause anchor resolves to the frozen source snapshot and clause digest.
- **INV-POL-043:** Applicable mandatory source requirements without a rule or explicit owner-routed human-review obligation block transition eligibility.
- **INV-POL-044:** A policy interpretation cannot silently widen, narrow or reverse its source requirement.
- **INV-POL-045:** Policy priority does not create source authority or invent a precedence relationship absent from authoritative sources.
- **INV-POL-046:** Unresolved conflict between applicable mandatory source requirements remains CONFLICT and requires canonical owner resolution.
- **INV-POL-047:** AGENTS.md no-simplification exception requires its own direct prior owner authorization; PolicyExceptionBinding alone is insufficient.
- **INV-POL-048:** CL GitHub Actions permission requires its own direct prior exact-scope owner authorization; generic policy eligibility cannot substitute.
- **INV-POL-049:** Coverage percentages and weighted scores cannot override an unmapped mandatory requirement, unowned authority or unresolved source conflict.
- **INV-POL-050:** Source drift invalidates dependent policy decisions and preserves historical source snapshots.

## 17. Read-only projections

The following projections may be derived from append-only evidence history; none is an independently mutable source of truth:
1. ActivePolicyProjection.
2. ApplicablePolicyProjection.
3. PolicyCoverageProjection.
4. PolicyConflictProjection.
5. PolicyPrecedenceProjection.
6. TransitionEligibilityProjection.
7. MandatoryGateProjection.
8. ExceptionValidityProjection.
9. PolicyExpiryProjection.
10. PolicyRevocationImpactProjection.
11. PolicyDependencyGraphProjection.
12. PolicyDecisionExplanationProjection.
13. PolicyChangeHistoryProjection.
14. OwnerObligationProjection.

## 18. Open questions for canonical owner review

1. Confirm exact mapping from IThink Constitution / CL / AGENTS.md clauses to P0 rule identifiers.
2. Confirm canonical owner registry identifiers for security, privacy, rights, identity, memory, architecture, build/release and safety.
3. Approve the closed condition-operator vocabulary and its typed operand rules.
4. Decide whether policy semantics remain implementation-neutral or adopt a specific evaluator only after separate threat/performance/compatibility assessment.
5. Define authoritative trusted-time sources and maximum clock skew.
6. Define retention and redaction rules for decision evidence.
7. Define non-waivable P1/P2 constraints with their respective owners.
8. Define the formal human authority classes and dual-control mapping for C6/C7/L4.
9. Define how owner receipts are authenticated across local and distributed environments.
10. Decide the migration strategy for existing policyRef evidence that is not yet a PolicyBundleRecord.

## 19. Validation status and non-claims

- This document is a proposed L1 specification.
- PolicyBundleRecord and PolicyExceptionBinding schema definitions are added in the associated data-contract update.
- No policy engine was selected or implemented.
- No Rego/Cedar/XACML interpreter, policy compiler, signature verifier, authority service or exception workflow exists by virtue of this document.
- No policy fixture was executed.
- No tests, CI, GitHub Actions, build, migration, release, deployment or rollback was run.
- No policy is activated or approved by this PR.
- No claim of complete legal compliance, security certification or formal verification is made.


## 20. Normative source and requirement traceability

The source authority and requirement lineage is specified by [AL083-SW-TRACE-001](00AR-04_AL-AR04-083_SW_NORMATIVE_SOURCE_AND_REQUIREMENT_TRACEABILITY.md). The canonical chain is source snapshot → clause → requirement → canonical owner → policy rule → transition gate → evidence/check → validation result → human/owner decision → AL-083 ChangeRecord.

The initial source set pins Constitution, AGENTS.md, CL, AL-AR04-083, AL083-SW and this policy profile to immutable repository objects. Source hierarchy is a set of scoped authority relations, not a total rank list; missing precedence edges remain unresolved until source evidence or canonical owner review establishes them. The source set is a documented initial scope, not a claim that every paragraph has already been extracted or independently verified.

Policy bundle requirements:
- sourceSnapshotCommitSha, sourceSnapshotTreeSha and sourceSnapshotDigest;
- normativeSourceBindings and normativeRequirementBindings;
- explicit sourceHierarchy and traceCompletenessPolicy;
- exact source-defined authority and exception lineage;
- no silent source promotion, omission, simplification or policy override.

PolicyDecisionReceipt embeds NormativeTraceAssessment. If a mandatory applicable source requirement is unmapped, unowned, stale or conflicted, policy outcome cannot be ALLOW_ELIGIBILITY. If the source hierarchy does not define precedence for a conflict, the result is CONFLICT / OWNER_REVIEW_REQUIRED.

The trace profile does not authorize edits to the Constitution, AGENTS.md, CL or AL-083. Such changes must use their existing owner-governed processes.

