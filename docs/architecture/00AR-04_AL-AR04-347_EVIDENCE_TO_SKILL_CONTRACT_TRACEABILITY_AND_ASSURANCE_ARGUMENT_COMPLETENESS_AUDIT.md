# AL-AR04-347 — Evidence-to-Skill Contract Traceability & Assurance Argument Completeness Audit

**ID:** AL-AR04-347  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-346  
**Research:** 46  
**Validation:** EXP-259  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

AL-347 проверяет, не теряет ли IThink доказательное основание, смысл, неопределённость и границы применимости, когда утверждение из научной/инженерной базы знаний используется для обоснования функционального навыка.

Проверяемая цепочка:

`source → evidence → canonical claim → requirement → skill contract clause → implementation → verification/validation artifact`.

Главный вопрос:

**Может ли IThink показать, почему конкретный навык имеет именно такие предусловия, гарантии, постусловия, ограничения и проверки, и не заявляет ли навык больше, чем позволяют исходные свидетельства?**

AL-347 — request-scoped read-only audit. Он не пишет claims, не создаёт навыки, не утверждает требования, не доказывает корректность кода и не разрешает исполнение.

## 2. Архитектурный пробел

В IThink существуют отдельные владельцы:
- AL-042 — lifecycle scientific/engineering claims and evidence-governed promotion;
- AL-050 — evidence provenance and knowledge governance;
- AL-073 — unified cognitive runtime, skill registry/invocation and shared state;
- AL-121 — compositional skill contracts and verification;
- AL-071 — applicability contracts, runtime guardrails, monitoring and safe revocation;
- AL-330 — governed knowledge/model revision and change impact.

Однако эти владельцы отвечают за собственные канонические объекты и процессы. AL-347 не заменяет их; он проверяет **сквозную доказательную трассу** между знанием и операционным контрактом навыка. Наличие локально корректных артефактов не гарантирует, что их связь сохранена, а вывод не усилился при переходе между представлениями.

## 3. Архитектурная граница и владельцы

| Владелец | Каноническая ответственность | Контракт AL-347 |
|---|---|---|
| AL-042 | claim identity, evidence admission, lifecycle and governed promotion | источник canonical claim refs/status |
| AL-050 | evidence provenance and knowledge governance | источник provenance and custody |
| AL-071 | knowledge applicability, runtime gate, monitoring and safe revocation | consumer of scoped applicability findings; AL-347 не выдаёт admission |
| AL-073 | unified runtime, skill registry/invocation, shared state | владелец skill identity/version and registry |
| AL-121 | compositional skill contracts, proof obligations and composition verification | владелец composition verdict; AL-347 проверяет continuity of evidence |
| AL-330 | knowledge/model revision, impact and reversible adaptation | принимает change-impact dossier |
| AL-334 | generic state-transition contract completeness | общий transition contract остаётся у AL-334 |
| AL-335 | cross-domain version/context compatibility and consumer eligibility | общий compatibility verdict остаётся у AL-335 |
| AL-347 | evidence-to-operational-skill-contract traceability audit | read-only cross-layer traceability and assurance completeness |

AL-347 не:
- создаёт Claim/Evidence/Requirement/Skill registries;
- меняет статус утверждения или evidence;
- выводит научную истинность из наличия тестов;
- генерирует или редактирует skill contract;
- реализует runtime, skill invocation or memory;
- доказывает composition вместо AL-121;
- выдаёт runtime admission вместо AL-071;
- создаёт approval или certification;
- выполняет code review/test execution/formal verification;
- изменяет maturity/competency status AL-073;
- создаёт новый persistent trace database, SQL schema or event ledger;
- автоматически обновляет знания или навыки.

## 4. Исследовательские основания и пределы переноса

Research 46 рассматривает:
1. pre-requirements traceability: происхождение требований должно сохраняться;
2. dependable software chain of evidence: assumptions and required properties должны проходить через successive representations без смыслового повреждения;
3. assurance arguments: claims, strategies, contexts, assumptions, justifications and evidence должны быть связаны явно;
4. lifecycle evidence management: изменение одного артефакта может сделать связанное доказательство неадекватным;
5. research software V&V: requirements/design/code/tests, input assumptions, expert review and user qualification — разные элементы assurance;
6. software validation traceability: design, implementation, risk analysis and tests должны быть связаны.

Научные публикации обосновывают traceability and assurance engineering. Они не доказывают, что граф ссылок сам по себе гарантирует корректность, безопасность, сертификацию или научную истинность.

## 5. Термины

- **Source evidence:** исходный документ, наблюдение, эксперимент, измерение, dataset, replication, proof, review or other artifact.
- **Canonical claim:** версионируемое утверждение AL-042 с точной семантикой и scope.
- **Requirement:** утверждённое требование к поведению/свойству skill, имеющее owner and version.
- **Skill contract clause:** типизированное утверждение о предусловии, гарантии, инварианте, постусловии, ограничении или проверке навыка.
- **Inference bridge:** явное обоснование перехода от evidence/claim к requirement/contract clause.
- **Assurance argument:** структура claims, strategies, contexts, assumptions, justifications and evidence.
- **Verification:** проверка соответствия реализации заданной спецификации.
- **Validation:** проверка пригодности спецификации/системы для заявленного назначения и контекста.
- **Traceability gap:** отсутствие обязательной связи между артефактами.
- **Semantic strengthening:** несанкционированное усиление исходного утверждения при его преобразовании.
- **Orphan artifact:** артефакт без ожидаемой связи к основанию или потребителю.
- **Evidence maturity:** статус свидетельства у его canonical owner; не выводится AL-347.

## 6. Формальная модель

Пусть:
- (E) — immutable evidence artifacts;
- (C) — canonical claims;
- (R) — requirements;
- (K) — skill contract clauses;
- (I) — implementation artifacts;
- (V) — verification/validation artifacts;
- (T) — versioned trace edges and transformation rules.

Audit строит граф:

[
G=(Ecup Ccup Rcup Kcup Icup V,T)
]

Для каждого целевого contract clause (k) проверяется наличие требуемого пути к evidence и canonical claim, а также явного inference bridge. Для каждого required claim проверяется downstream disposition: used, scoped-out with rationale, superseded or not-applicable.

[
TraceCoverage =
rac{	ext{eligible clauses with complete required trace}}
{	ext{all eligible clauses}}
]

Coverage — диагностическая метрика, не доказательство корректности. Critical unsupported guarantees, missing approval and invalid scope remain blocking findings независимо от среднего coverage.

Каждое ребро содержит:
- source and target canonical refs/versions;
- relation type;
- transformation rule/version;
- rationale/justification ref;
- scope/context;
- uncertainty and assumptions;
- owner and review status;
- timestamp and immutable digest.

## 7. Типы skill contract clauses

| Clause type | Смысл | Минимальная трасса |
|---|---|---|
| ASSUMPTION | непроверенное или внешнее условие | источник/основание + owner + способ проверки/ограничение |
| PRECONDITION | условие допустимого старта | requirement + applicability + measurable predicate |
| INVARIANT | условие, сохраняемое в ходе исполнения | formal/operational definition + verification method |
| GUARANTEE | обещанное свойство результата | evidence + inference + implementation + verification |
| POSTCONDITION | проверяемое состояние после исполнения | observable predicate + oracle + tolerance |
| LIMITATION | известная граница возможностей | evidence/claim + exact scope |
| PROHIBITION | запрещённое поведение | policy/authority/risk owner ref |
| VERIFICATION_OBLIGATION | обязательная проверка | method + acceptance criterion + artifact ref |

Нельзя превращать assumption в guarantee простым переносом текста. Нельзя выводить postcondition из unit test без независимого определения expected behavior.

## 8. Bidirectional traceability

Проверяются оба направления.

### 8.1. Forward trace

`evidence → claim → requirement → contract clause → implementation → verification`

Проверяется, что заявленное знание действительно обосновывает конкретное operational requirement, а requirement реализован и проверен.

### 8.2. Backward trace

`implementation/test/contract clause → requirement → claim → evidence/source`

Проверяется, что код, тесты и гарантии не появились без утверждённого основания, а каждый тест имеет независимый oracle и связь с требованием.

### 8.3. Disposition for unused claims

Не каждый claim обязан применяться в каждом skill. Но исключение должно быть явным: OUT_OF_SCOPE, NOT_REQUIRED, DEFERRED, SUPERSEDED or REJECTED_BY_OWNER. Молчаливое исчезновение claim запрещено.

## 9. Семантическое сохранение

Для каждой трансформации сравниваются:
- subject and predicate;
- quantifier (all/some/most/at least);
- modality (must/may/can/likely);
- conditions and exclusions;
- units and measurement semantics;
- population/object and operating regime;
- temporal validity;
- spatial/context scope;
- uncertainty and evidence maturity;
- applicability domain;
- exceptions and counterexamples.

Примеры запрещённого усиления:
- «наблюдалось в нескольких испытаниях» → «всегда работает»;
- «при температуре 20–25 °C» → «при любой температуре»;
- «вероятность отказа оценена ниже заданной границы при модели X» → «отказ невозможен»;
- «тест проходит на mock input» → «система пригодна для реального оборудования»;
- «модель прогнозирует поведение в домене D» → «навык гарантирует поведение вне D».

## 10. Алгоритмы AL347.01–AL347.36

### AL347.01 — Разрешение target skill

Получить exact skill_id/version and owning registry ref from AL-073; отсутствующая или конфликтующая identity блокирует audit.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.02 — Разрешение canonical claim/evidence owners

Получить owner-issued claim/evidence refs from AL-042/050; не создавать локальную копию registry.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.03 — Фиксация immutable baseline

Сохранить hashes/versions claims, evidence, contract, skill, implementation, tests and context snapshot.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.04 — Построение source-to-skill trace

Построить направленный trace graph от source/evidence через claim и requirement до skill clause.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.05 — Проверка двунаправленной достижимости

Для каждой contract clause проверить путь назад к обоснованию; для каждого обязательного claim проверить путь вперёд к целевому use или explicit unused disposition.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.06 — Проверка provenance continuity

Сопоставить evidence refs, transformations, authorship, source competence, custody and integrity; разрыв не заполнять пересказом.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.07 — Проверка claim identity

Сопоставить canonical claim IDs and exact revisions; similarity текста не заменяет identity.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.08 — Проверка claim status eligibility

Получить AL-042 status, promotion scope, expiry, suspension/retraction and usage permissions; audit не меняет статус.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.09 — Проверка evidence-to-claim relation

Проверить supporting, contradicting, contextual, derived, replication and limitation relations; не считать наличие ссылки доказательством поддержки.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.10 — Проверка inference bridge

Для каждого перехода evidence→claim→requirement проверить явную reasoning/justification ref, inference type and unresolved assumptions.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.11 — Проверка requirement derivation

Сопоставить каждый requirement с claim, purpose, risk, source and transformation rationale; выявить требования без основания.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.12 — Проверка semantic preservation

Сравнить subject, predicate, quantifier, modality, conditions, units, temporal scope and exclusions source claim vs requirement.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.13 — Классификация contract clause

Для каждой skill clause определить ASSUMPTION, PRECONDITION, INVARIANT, GUARANTEE, POSTCONDITION, LIMITATION, PROHIBITION or VERIFICATION_OBLIGATION.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.14 — Проверка clause-to-claim mapping

Проверить exact requirement/claim support для каждой precondition, invariant and guarantee; непокрытая clause становится orphan.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.15 — Проверка guarantee strength

Сопоставить силу guarantee с evidence and inference; вероятностное свидетельство не превращать в безусловную гарантию.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.16 — Проверка assumption explicitness

Выявить скрытые assumptions в prose, constants, code, tests, configuration and environment; unresolved assumptions остаются obligations.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.17 — Проверка precondition completeness

Сопоставить preconditions с declared domain, operating envelope, input types, resource limits and context.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.18 — Проверка postcondition observability

Проверить, можно ли наблюдать/измерить postconditions, определены ли oracle, units, tolerance and observation timing.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.19 — Проверка applicability scope

Сопоставить claim scope, evidence scope, skill domain, context, population, configuration and environmental envelope.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.20 — Проверка uncertainty preservation

Сохранить uncertainty types, intervals/distributions, confidence semantics, source credibility and measurement accuracy.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.21 — Проверка assumption-monitorability

Определить, какие assumptions can be checked before/during execution, which require offline validation and which remain unmonitorable.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.22 — Проверка OOD and boundary behavior

Проверить behavior outside evidence-supported domain; ensure fallback/abstention/refusal routes are specified by owners.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.23 — Проверка risk-to-evidence proportionality

Сопоставить consequence severity, reversibility and exposure with required evidence rigor and independent review requirements.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.24 — Проверка human/domain review obligation

Проверить required reviewer competence, approval authority, dissent and review receipt; отсутствие receipt не означает approval.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.25 — Проверка implementation trace

Сопоставить contract clauses to implementation modules/functions/configuration using exact source refs and versions.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.26 — Проверка bidirectional code traceability

Выявить implementation elements with no authorized requirement and requirements with no implementation mapping.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.27 — Проверка verification trace

Сопоставить каждый contract obligation to tests, static analysis, formal proof, simulation or review artifact; identify unverified clauses.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.28 — Разделение verification and validation

Отличить implementation conformance to contract from fitness of the contract for intended domain purpose.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.29 — Проверка test oracle lineage

Проверить expected result, tolerance and oracle provenance; test expectation не должна просто повторять implementation behavior.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.30 — Проверка evidence sufficiency boundary

Сопоставить test coverage, analysis scope, environment assumptions and residual uncertainty; не выводить total correctness from partial tests.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.31 — Проверка composition evidence continuity

Получить AL-121 composition verdict and verify component evidence status, assumptions, contracts and proof obligations remain distinct.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.32 — Проверка downstream applicability contract

Получить AL-071 contract/gate refs and AL-335 compatibility; audit не выдаёт runtime admission.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.33 — Проверка skill registry integration

Передать findings AL-073; не создавать skill or update maturity/status самостоятельно.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.34 — Проверка change impact dependency

При изменении claim/evidence/requirement/skill/test версии определить affected trace descendants and route impact analysis to AL-330/334.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.35 — Формирование assurance traceability report

Сформировать trace graph coverage, orphan clauses, unsupported guarantees, hidden assumptions, scope gaps, verification gaps and owner actions.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.

### AL347.36 — Детерминированное завершение

Зафиксировать immutable snapshot, mapping rules, owner verdicts and report digest; identical snapshots and rules yield identical audit.

**Выход:** read-only finding with exact source refs, target skill clause, trace path, mapping rule, scope, uncertainty and owner route.


## 11. Инварианты INV347-01–INV347-44

- **INV347-01:** AL-347 принимает только canonical, version-pinned owner refs; narrative-only evidence is insufficient.
- **INV347-02:** AL-347 is read-only and cannot create or mutate claim, evidence, requirement, skill or approval records.
- **INV347-03:** Claim identity is canonical ID plus revision, not text similarity.
- **INV347-04:** Evidence provenance and source custody are preserved.
- **INV347-05:** An evidence link alone does not establish support.
- **INV347-06:** Supporting, contradicting, contextual and derived evidence relations remain distinct.
- **INV347-07:** Every contract clause has an explicit clause type.
- **INV347-08:** Every guarantee has a traceable claim/evidence and inference bridge.
- **INV347-09:** An assumption is never silently converted into a fact.
- **INV347-10:** Probabilistic evidence cannot silently become an unconditional guarantee.
- **INV347-11:** Claim quantifiers and modalities are preserved during requirement derivation.
- **INV347-12:** Conditions and exclusions are preserved during requirement derivation.
- **INV347-13:** Units and measurement semantics are preserved.
- **INV347-14:** Temporal scope is preserved.
- **INV347-15:** Applicability domain is not widened without separate evidence and owner review.
- **INV347-16:** Evidence scope and skill-use scope are distinct fields.
- **INV347-17:** Uncertainty is not collapsed into one confidence score.
- **INV347-18:** Unknown source competence remains UNKNOWN.
- **INV347-19:** Missing evidence remains a gap, not an implicit PASS.
- **INV347-20:** Contradictory evidence is not discarded by majority or preferred-source selection.
- **INV347-21:** Every precondition is traceable to a source requirement, claim or justified engineering constraint.
- **INV347-22:** Every postcondition has an observable definition or is explicitly non-observable.
- **INV347-23:** Verification obligations have explicit methods and expected artifacts.
- **INV347-24:** Verification does not imply validation.
- **INV347-25:** Validation does not imply safety approval or legal certification.
- **INV347-26:** Passing tests do not prove untested behaviors.
- **INV347-27:** Test oracle is independent of implementation output or its circular restatement.
- **INV347-28:** Code without requirement trace is flagged as unauthorized/unjustified scope.
- **INV347-29:** Requirements without implementation trace are flagged as unrealized.
- **INV347-30:** Risk severity determines review rigor through canonical risk owner.
- **INV347-31:** Required domain/human review cannot be replaced by an automated score.
- **INV347-32:** Composition does not upgrade component evidence maturity.
- **INV347-33:** AL-121 owns composition proof and composition contract verification.
- **INV347-34:** AL-071 owns runtime applicability gate, monitoring and revocation.
- **INV347-35:** AL-073 owns skill registry, runtime invocation and shared state.
- **INV347-36:** AL-042 owns claim lifecycle and governed promotion.
- **INV347-37:** AL-050 owns evidence provenance and knowledge governance.
- **INV347-38:** AL-330 owns revision and change-impact lifecycle.
- **INV347-39:** AL-334/335 own generic transition and context/version compatibility contracts.
- **INV347-40:** Retraction, expiry or scope restriction triggers impact routing, not local status mutation.
- **INV347-41:** AL-347 never grants execution permission or runtime eligibility.
- **INV347-42:** All unresolved obligations remain visible in report and are not auto-resolved.
- **INV347-43:** Every mapping edge records transformation rule and provenance.
- **INV347-44:** Every report is scoped to exact snapshots, target skill version and audit cutoff.
- **INV347-45:** Identical snapshots, owner verdicts and rules produce deterministic audit output.

## 12. Временные read-only projections

### 1. `ClaimEvidenceBaselineProjection`

exact claim/evidence IDs, revisions, status, provenance, source competence and snapshot digests. Временная read-only projection; не отдельный canonical registry or persistent store.

### 2. `SourceToSkillTraceGraphProjection`

bidirectional graph: source/evidence → claim → requirement → contract clause → implementation → verification. Временная read-only projection; не отдельный canonical registry or persistent store.

### 3. `ClaimRequirementSemanticDiffProjection`

subject, predicate, quantifier, modality, conditions, units, time scope and exclusions. Временная read-only projection; не отдельный canonical registry or persistent store.

### 4. `SkillClauseTypeProjection`

assumption, precondition, invariant, guarantee, postcondition, limitation, prohibition and verification obligation. Временная read-only projection; не отдельный canonical registry or persistent store.

### 5. `ScopeAndUncertaintyProjection`

applicability domain, context, environment, uncertainty, measurement accuracy and OOD boundary. Временная read-only projection; не отдельный canonical registry or persistent store.

### 6. `AssumptionAndObligationProjection`

explicit assumptions, hidden assumptions, monitorability, unresolved proof obligations and owners. Временная read-only projection; не отдельный canonical registry or persistent store.

### 7. `ImplementationVerificationTraceProjection`

contract-to-code, code-to-requirement, requirement-to-test, test-oracle lineage and V&V distinction. Временная read-only projection; не отдельный canonical registry or persistent store.

### 8. `RiskAndReviewProjection`

risk tier, evidence rigor, domain reviewer competence, human approval and residual uncertainty. Временная read-only projection; не отдельный canonical registry or persistent store.

### 9. `CompositionAndRuntimeOwnerProjection`

AL-121 composition evidence, AL-071 runtime contract, AL-073 registry and AL-335 compatibility refs. Временная read-only projection; не отдельный canonical registry or persistent store.

### 10. `EvidenceToSkillAssuranceAudit`

trace completeness, orphan artifacts, unsupported guarantees, scope drift, gaps, impact routes and report digest. Временная read-only projection; не отдельный canonical registry or persistent store.

## 13. Интеграционные контракты

### 13.1. AL-042 / AL-050 → AL-347
Получить canonical claim/evidence refs, status, provenance, scope, source competence, uncertainty, dependencies and retraction/expiry state.

### 13.2. AL-347 → AL-073
Передать trace findings для exact skill ID/version, contract clause mapping, maturity evidence gaps and unresolved obligations. AL-073 remains skill registry/runtime owner.

### 13.3. AL-347 → AL-121
Передать evidence trace, assumptions, component evidence status and unsupported guarantees. AL-121 owns compositional proof and composition validation.

### 13.4. AL-347 → AL-071
Передать scope, applicability, uncertainty, monitorability and OOD findings. AL-071 owns runtime gate, monitoring and revocation.

### 13.5. AL-347 → AL-330
Если changed/expired/retracted evidence affects a skill contract, send immutable impact dossier to AL-330. AL-347 не меняет canonical versions or eligibility.

### 13.6. AL-334 / AL-335
Generic state-transition and context/version compatibility remain with AL-334/335. AL-347 consumes owner-issued verdicts.

## 14. Audit lifecycle

`REQUESTED → OWNER_RESOLUTION → SNAPSHOT_CAPTURE → TRACE_GRAPH_BUILD → CLAIM_EVIDENCE_CHECK → REQUIREMENT_DERIVATION_CHECK → CLAUSE_SEMANTICS_CHECK → SCOPE_AND_UNCERTAINTY_CHECK → IMPLEMENTATION_TRACE → VERIFICATION_TRACE → COMPOSITION_AND_RUNTIME_OWNER_CHECK → GAP_CLASSIFICATION → IMPACT_ROUTING → REPORT_READY`.

Состояния:
- SOURCE_REF_REQUIRED;
- OWNER_UNRESOLVED;
- VERSION_MISMATCH;
- TRACE_GAP;
- ORPHAN_REQUIREMENT;
- ORPHAN_IMPLEMENTATION;
- ORPHAN_TEST;
- UNSUPPORTED_GUARANTEE;
- HIDDEN_ASSUMPTION;
- SEMANTIC_STRENGTHENING;
- SCOPE_WIDENING;
- UNCERTAINTY_LOSS;
- VERIFICATION_GAP;
- VALIDATION_GAP;
- COMPOSITION_EVIDENCE_GAP;
- RUNTIME_APPLICABILITY_UNKNOWN;
- HUMAN_REVIEW_REQUIRED;
- COMPLETE_WITH_LIMITS;
- BLOCKED.

## 15. Критерии приёмки

- All target skill and owner refs are canonical and version-pinned.
- Each operational clause is typed.
- Every guarantee has an explicit inference/evidence chain.
- Every assumption is explicit and scoped.
- Requirement transformations preserve semantics.
- Applicability scope and uncertainty are preserved.
- Implementation and verification artifacts are traceable in both directions.
- Verification and validation are distinguished.
- Test oracle lineage is independently inspectable.
- Composition proof remains owned by AL-121.
- Runtime admission remains owned by AL-071.
- Skill registry/status remains owned by AL-073.
- Claim lifecycle remains owned by AL-042.
- Evidence provenance remains owned by AL-050.
- No canonical state is modified.
- All gaps and owner routes remain visible.

## 16. EXP-259 — 84 сценария

Полный набор T259-001–T259-084 находится в `docs/experiments/259_AL347_EVIDENCE_TO_SKILL_CONTRACT_ASSURANCE_VALIDATION_PLAN.md`.

## 17. Уровни зрелости

**L1 — текущий:** Research 46, specification, 36 algorithms, 44 invariants, 10 read-only projections, EXP-259 84 scenarios.

**L2 — до реализации:**
1. Owner review AL-042, AL-050, AL-071, AL-073, AL-121, AL-330, AL-334 and AL-335.
2. Inspect real schemas for claims, evidence, requirements, skill contracts, code and tests.
3. Define trace edge types and owner-issued transformation/justification records.
4. Create fixtures for semantic strengthening, missing assumptions, unsupported guarantees, scope widening, stale evidence, orphan code/tests and composition gaps.
5. Implement read-only adapters and audit only after owners agree on contracts.
6. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:**
- detect broken forward/backward traces;
- detect semantic strengthening and scope widening;
- detect unsupported guarantees and hidden assumptions;
- test expired/retracted evidence impact;
- test verification-vs-validation separation;
- ensure no canonical mutation;
- deterministic replay and owner-routing completeness.

**L4:** expand only after domain-specific validation. No certification, safety guarantee or universal assurance is implied.

## 18. Открытые вопросы

1. Which canonical owner approves the transformation from claim to operational requirement?
2. How to represent multiple evidence items that jointly support one contract clause?
3. How to model probabilistic scientific claims as runtime-monitorable assumptions?
4. Which guarantees require formal proof, empirical validation, domain expert review or a combination?
5. How should the system represent non-testable but justified constraints?
6. How to keep traceability complete when a skill is composed from independently versioned components?
7. Which changes require immediate runtime suspension versus deferred review? AL-071 remains authority.
8. How to measure trace quality without rewarding a large graph of low-value links?

## 19. Итоговый архитектурный контракт

AL-347 отвечает на вопрос:

**«Может ли единый цифровой мозг доказательно объяснить, откуда взялась каждая существенная часть операционного контракта навыка, какие предположения она содержит, где она применима, как реализована и чем проверена?»**

Положительный аудит означает только, что traceability and assurance structure достаточно полны для заданного skill version, evidence snapshot and declared use. Он не доказывает научную истинность claims, отсутствие дефектов, безопасность, сертификацию или право на исполнение.

**Главный принцип:** знание не становится гарантией только потому, что его переписали в техническую спецификацию.
