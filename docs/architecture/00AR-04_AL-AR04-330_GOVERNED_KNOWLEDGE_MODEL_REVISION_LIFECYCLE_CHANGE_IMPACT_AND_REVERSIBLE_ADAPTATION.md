# AL-AR04-330 — Governed Knowledge & Model Revision Lifecycle, Change Impact Verification and Reversible Adaptation

**Идентификатор:** AL-AR04-330  
**Версия:** 1.0  
**Зрелость:** L1 — архитектурная спецификация и план валидации. Исполняемая реализация не заявляется.  
**База:** AL-AR04-329 — Forecast Reliability Surveillance, Drift Evidence Aggregation & Degradation Governance.  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Архитектурная константа:** один когнитивный runtime, одна Cognitive Identity, единый Working State, одна долговременная память и единая World Model.

## 1. Назначение

AL-330 задаёт межсистемный lifecycle управления изменениями знаний, моделей, правил, алгоритмов, источников, процедур и их связей. Его назначение — гарантировать, что обнаруженное противоречие, новый источник, результат опыта или предложение улучшения не превращается незаметно в активное изменение.

AL-330 — **контур управления изменениями (change-control orchestration)**, а не новый механизм рассуждения, самообучения, извлечения знаний или редактирования параметров нейросети.

Он обеспечивает:
1. регистрацию change request с точной целью, областью и инициатором;
2. классификацию изменения: факт/утверждение, гипотеза, понятие, отношение, алгоритм, навык, правило, модель, параметр, источник, схема, политика, удаление/ограничение;
3. установление владельца канонического объекта и владельцев зависимых контрактов;
4. связывание proposal с исходными evidence, provenance, incident, knowledge revision and learning episode;
5. фиксацию исходного состояния и baseline поведения до изменения;
6. определение полной области влияния и зависимостей;
7. подготовку изолированного candidate state без изменения канонической памяти;
8. проверку локального эффекта, побочных эффектов, связанных фактов, downstream выводов и ранее подтверждённых способностей;
9. раздельную проверку новизны, корректности, согласованности, применимости, безопасности, прав доступа и эксплуатационной готовности;
10. получение независимой валидации и явного human/owner approval;
11. подготовку typed commit request существующему владельцу canonical write/merge;
12. post-change verification, drift watch, rollback eligibility and compensating revision;
13. неизменяемое сохранение принятых, отклонённых, отложенных, отменённых и неудачных изменений;
14. объяснение человеку: что меняется, почему, какие свидетельства, что может ухудшиться, как восстановить прежнее состояние.

**Ключевое различие:** система может автономно исследовать, сравнивать, моделировать и предлагать изменение. Она не может самостоятельно санкционировать изменение активного знания, параметров, политики или кода. Вычислительная готовность кандидата не является разрешением на commit.

## 2. Границы ответственности и reuse

### 2.1. AL-330 владеет
- ChangeRequest and ChangeCase lifecycle;
- change classification and canonical owner discovery;
- revision baseline and candidate-state coordination;
- dependency/impact closure orchestration;
- pre-change and post-change comparison contracts;
- multi-dimensional acceptance matrix and veto aggregation;
- update compatibility and explanation package;
- human/owner approval evidence and expiry checks;
- typed commit request preparation and post-commit verification;
- rollback eligibility assessment and compensating-change orchestration;
- cross-system change ledger view, incident linkage and audit report.

### 2.2. AL-330 не дублирует существующих владельцев

| Владелец | Каноническая ответственность | Контракт AL-330 |
|---|---|---|
| AL-131 | Epistemic self-audit, error localization, KnowledgeRevision, belief revision | Принимает revision proposal, evidence and review results; не реализует пересмотр утверждений заново |
| AL-243 | Source acquisition, extraction, candidate formation, validation/admission and World Model projection | Принимает candidate and admission package; не извлекает знания заново |
| AL-129 | Parallel branch reconciliation, conflict detection, deterministic state merge and merge certificate | Передаёт PreparedMerge/commit request по контракту; AL-330 не пишет canonical state и не переизобретает merge |
| AL-130 | Provenance, CognitiveTrace, deterministic replay and decision audit | Использует trace and replay receipts |
| AL-050 / AL-182 | Evidence lifecycle and event ledger | Сохраняет события через канонические append-only механизмы |
| AL-107 | Uncertainty semantics | Использует типизированные uncertainty and confidence semantics |
| AL-247 / AL-328 / AL-329 | Forecast lifecycle, forecast combination and reliability surveillance | Поставляют forecast evidence, incident and post-update monitoring obligations |
| AL-250 | Transferability estimator meta-evaluation and calibration | Проверяет transfer-estimator validity; AL-330 не калибрует его |
| AL-270 | Model-envelope adequacy and coverage gaps | Поставляет applicability/coverage findings |
| AL-272-37 | Prediction lifecycle, error learning, calibration and change-point candidates | Поставляет monitoring signals and proposal triggers |
| AL-034 (legacy transfer/model update owner, if active) | Transfer learning and model update procedures where registered | Must be checked in algorithm registry before any implementation; AL-330 does not replace legacy owner silently |
| Memory Core / SQL schema owners | Physical persistence, canonical tables and migrations | AL-330 defines logical contracts only; no duplicate database or event ledger |
| Human owner / authorized reviewer | Explicit approval and risk acceptance | Approval cannot be synthesized from a model score |

**Важно о неоднозначных legacy IDs:** перед реализацией обязательно сверить реестр алгоритмов и owner registry для AL-034, AL-129, AL-131, AL-243 and related modules. Номер из старой документации не считается достаточным доказательством текущего владельца. Conflicting or missing ownership blocks commit.

### 2.3. Единая когнитивная архитектура

AL-330 не является отдельным агентом или автономной системой целей. Все change proposals, impact reports, reviews and decisions являются записями общего Working State и общей provenance graph. Временные candidate workspaces — изолированные транзакционные контексты единого runtime, а не отдельные долговременные памяти.

## 3. Научные основания и ограничения переноса

### 3.1. Model editing at scale and cumulative interference

Gupta, Rao & Anumanchipalli (Findings of ACL 2024) исследуют последовательное применение knowledge edits и сообщают о постепенном и затем резком забывании ранее изменённых фактов и ухудшении downstream task performance для рассмотренных методов ROME/MEMIT.

**Перенос:** проверять не только один edit, но и длинную последовательность изменений; отслеживать editability, retention, downstream capability and cumulative interference. Результат ограничен изученными методами/моделями и не доказывает одинаковое поведение всех систем.

### 3.2. Connected knowledge and indirect effects

Baser, Divakaran & Gurusamy (2025 preprint, ThinkEval) предлагают оценивать сохранение связанных знаний и возможность косвенного восстановления исходного факта через цепочки отношений. Их экспериментальные результаты показывают проблемы некоторых методов с одновременным подавлением устаревшего факта и сохранением связанного контекста.

**Перенос:** impact analysis должен исследовать граф зависимостей и multi-hop consequences, а не только целевой факт. Сам preprint и конкретный benchmark не являются универсальным доказательством превосходства одной процедуры.

### 3.3. Knowledge editing vs continual learning

Mazzia et al. (2025) систематизируют knowledge editing, различая его семейства и соотношение с continual learning. Они отмечают компромиссы между быстрым изменением знания, сохранением прежних задач и риском catastrophic forgetting.

**Перенос:** тип изменения должен явно различать factual correction, external memory revision, parameter editing, fine-tuning, continual learning and unlearning. Они имеют разные risk/validation contracts.

### 3.4. Update opacity

Hatherley (2025) вводит проблему update opacity: пользователь может не понимать, почему после обновления изменилась логика или поведение системы. Предлагаемые стратегии включают динамическую отчётность, bi-factual explanations and compatibility checks, каждая с ограничениями.

**Перенос:** каждый change case должен иметь before/after explanation, version diff, changed assumptions, retained behavior, known regressions, reviewer and approval trail. Объяснение не является доказательством корректности.

### 3.5. Machine unlearning and deletion claims

Blanco-Justicia et al. (2025) рассматривают digital forgetting and machine unlearning и выделяют требования к эффективности удаления, сохранению желаемых возможностей, стоимости и масштабируемости.

**Перенос:** запрос на удаление/забывание — отдельный класс изменений. Нельзя объявлять информацию удалённой только потому, что она исчезла из одного представления или стала недоступна через одну выборку. Требуются scope inventory, propagation checks and residual influence evaluation, где применимо.

### 3.6. Научные ограничения

- Успешный единичный edit не доказывает безопасность серии edits.
- Локальное изменение ответа не доказывает согласованность связанных знаний.
- Сохранение среднего score не доказывает сохранение редких навыков, safety constraints or subgroup behavior.
- Ухудшение доступности знания не доказывает его стирание; возможны retrieval failure, prompt sensitivity or interference.
- Model editing, external memory update, fine-tuning and unlearning — разные технические операции.
- A/B tests and shadow evaluation могут быть смещены выбором запросов, exposure or time.
- Ни одна публикация не доказывает, что архитектура AL-330 гарантирует отсутствие ошибок.
- Никакой результат не является свидетельством сознания, биологической эквивалентности или достигнутого AGI.

## 4. Термины

- **ChangeRequest:** формальный запрос на изменение с уникальным ID, scope and owner.
- **ChangeCase:** полное досье изменения, включая исходные основания, альтернативы, impact, approvals and outcome.
- **ChangeUnit:** минимальная каноническая сущность или согласованный набор сущностей, которые предлагается изменить.
- **BaselineSnapshot:** неизменяемая версия исходного состояния и набора тестов/поведения.
- **CandidateRevision:** изолированная предлагаемая ревизия, ещё не каноническая.
- **ImpactClosure:** множество прямо и косвенно затрагиваемых объектов, зависимостей, выводов, алгоритмов, навыков and policies.
- **CompatibilityEvidence:** доказательства, что изменение не нарушает заявленные контракты и сохраняет требуемые свойства.
- **Regression:** ухудшение ранее валидной способности или инварианта после изменения.
- **Collateral change:** непредусмотренное изменение связанных знаний или поведения.
- **Update opacity:** невозможность проследить и объяснить, что именно изменилось и почему.
- **Change veto:** обоснованный запрет на commit от владельца критического контракта, reviewer or safety authority.
- **Commit authorization:** явное разрешение уполномоченного человека/владельца на конкретный target/version/scope.
- **PreparedCommitRequest:** подготовленный, но ещё не применённый пакет изменения для канонического writer/merge owner.
- **Compensating revision:** новая версионируемая операция, восстанавливающая прежнее смысловое состояние; не удаляет историю неудачного изменения.
- **Rollback:** governed restoration of prior active version where storage/runtime supports it; не означает стирание audit trail.
- **Unlearning request:** специальный запрос на удаление/ограничение влияния данных/знания, требующий собственного юридического, технического и проверочного протокола.
- **Update batch:** ограниченная группа изменений, для которой проверяется как каждый edit, так и cumulative sequence.

## 5. Классы изменений и риск-контракты

### 5.1. Типы
1. CLAIM_CORRECTION — исправление утверждения.
2. CLAIM_SCOPE_CHANGE — изменение условий/временной области утверждения.
3. ENTITY_RELATION_CHANGE — изменение сущности или связи.
4. CONCEPT_REVISION — изменение определения/границ понятия.
5. HYPOTHESIS_STATUS_CHANGE — пересмотр статуса гипотезы.
6. ALGORITHM_REVISION — изменение алгоритма или его контракта.
7. SKILL_REVISION — изменение навыка/процедуры.
8. RULE_OR_POLICY_CHANGE — изменение нормы, ограничения или политики.
9. MODEL_STRUCTURE_CHANGE — изменение структуры модели.
10. MODEL_PARAMETER_CHANGE — изменение параметров/весов.
11. DATASET_OR_SOURCE_CHANGE — изменение набора данных или источника.
12. SCHEMA_OR_MIGRATION — изменение схемы или формата хранения.
13. ACCESS_OR_RETENTION_CHANGE — изменение прав доступа/срока хранения.
14. UNLEARNING_OR_ERASURE — удаление или ограничение влияния.
15. DEPENDENCY_OR_INTERFACE_CHANGE — изменение межсистемного контракта.
16. ROLLBACK_OR_COMPENSATION — восстановление предыдущего состояния новой операцией.

### 5.2. Риск-профиль
Риск не выводится только из типа. ChangeCase обязан оценить:
- reversibility and blast radius;
- safety, privacy, security, legal/licensing and copyright constraints;
- canonical memory and model impact;
- dependent claims/algorithms/policies;
- external users and downstream decisions;
- data sensitivity and retention;
- uncertainty and evidence quality;
- cumulative edit count and prior failures;
- compute/resource impact;
- whether the change affects an execution-authorized component.

High-impact, safety, privacy, security, legal, policy, canonical schema, model-parameter and unlearning changes require explicit human approval and independent review. The strictest applicable gate wins.

## 6. Логические структуры данных

Физическое хранение остаётся у Memory Core, event ledger and existing canonical owners. Ниже — логические контракты, а не требование создавать отдельную БД.

### 6.1 ChangeRequest
- change_request_id/version;
- initiator_ref and request_time;
- change_type[];
- target_refs[] and canonical_owner_refs[];
- requested_state and expected benefit;
- trigger refs: evidence, contradiction, incident, user correction, source update;
- scope, urgency and risk classification;
- requested_by_human / automated discovery marker;
- status and provenance.

### 6.2 ChangeCase
- change_case_id/version;
- request_ref and candidate_revision_refs[];
- baseline_snapshot_ref;
- impact_closure_ref;
- evidence_graph_ref and alternatives[];
- review/validation plans;
- approval requirements;
- decision history and state transitions;
- prepared commit/rollback refs;
- audit and explanation refs.

### 6.3 BaselineSnapshot
- target version and content hash;
- dependency versions;
- behavior/competency test suite refs;
- safety/policy invariants;
- representative, edge, rare and adversarial probes;
- data lineage and temporal cutoff;
- baseline metrics, uncertainty and known limitations;
- replay recipe and immutable source refs.

### 6.4 CandidateRevision
- candidate_revision_id/version;
- parent revision and target refs;
- semantic diff and machine-readable delta;
- authoring procedure and owner;
- source/evidence/provenance refs;
- assumptions changed/retained;
- candidate workspace ref;
- status, expiry and supersession links.

### 6.5 ImpactClosure
- direct targets and transitive dependencies;
- affected claims, entities, relations, concepts and rules;
- affected algorithms, skills, tests and interfaces;
- downstream conclusions and forecasts;
- safety constraints and user-facing behaviors;
- unexamined dependencies and coverage gaps;
- traversal policy/version and closure completeness.

### 6.6 CompatibilityEvidence
- baseline/candidate versions;
- test family and test scope;
- expected properties/invariants;
- results, uncertainty and failure details;
- independent reviewer and environment;
- reproducibility/lineage;
- accepted, rejected, inconclusive or not-tested status.

### 6.7 ChangeApprovalRecord
- approval_id/version;
- exact candidate hash and target version;
- approver identity/role/authority;
- approval scope and expiry;
- reviewed evidence and known risks;
- explicit allow/deny/defer decision;
- conflict-of-interest/dependency declaration;
- signature or verifiable receipt where available;
- revocation/supersession events.

### 6.8 PreparedCommitRequest
- target canonical owner;
- exact parent version and candidate hash;
- validated dependency set;
- AL-129 merge/transaction receipt if applicable;
- required approvals and validation receipts;
- expected side effects and commit preconditions;
- idempotency key and expiry;
- no direct write permission for AL-330.

### 6.9 PostChangeVerification
- committed version and event refs;
- immediate, delayed and longitudinal test outcomes;
- regression and collateral-change reports;
- real-world feedback/outcome refs;
- rollback trigger status;
- monitoring owner and watch interval;
- final scoped disposition.

### 6.10 ChangeAuditRecord
- complete chronology and actor refs;
- all accepted/rejected/deferred alternatives;
- source hashes and provenance;
- baseline/candidate/committed versions;
- approval and veto history;
- test data and policy versions;
- compute/resource receipt;
- replay and explanation refs.

## 7. Алгоритмы AL330.01–AL330.36

### AL330.01 — Регистрация change request
**Вход:** human correction, new evidence, contradiction, drift incident, source revision or improvement proposal.  
**Действия:** создать stable ChangeRequest ID; сохранить инициатора, trigger, target refs, requested effect and provenance.  
**Выход:** REGISTERED request.  
**Проверка:** exact target and trigger are resolvable.  
**Отказ:** missing target — NEEDS_TARGET_RESOLUTION.

### AL330.02 — Классификация типа изменения
**Вход:** request and target schema.  
**Действия:** определить один или несколько типов из раздела 5; разделить factual, procedural, parameter, policy, schema and erasure changes.  
**Выход:** typed change classification.  
**Проверка:** class determines validation obligations, not authority by itself.  
**Отказ:** ambiguous class — CLASSIFICATION_REVIEW_REQUIRED.

### AL330.03 — Разрешение canonical ownership
**Вход:** target refs and algorithm/knowledge registry.  
**Действия:** определить единственного writer owner и всех dependent contract owners; проверить legacy IDs and duplicate ownership; не назначать нового owner по совпадению названия.  
**Выход:** owner map and responsibility receipts.  
**Проверка:** every canonical target has an authoritative owner.  
**Отказ:** missing/conflicting owner — OWNERSHIP_BLOCKED.

### AL330.04 — Построение ChangeCase
**Вход:** request, owners, evidence and risk profile.  
**Действия:** создать versioned case; объединить связанные requests только при общей цели, совместимом scope and common baseline; сохранить раздельные cases otherwise.  
**Выход:** ChangeCase.  
**Проверка:** no unrelated changes bundled for convenience.  
**Отказ:** incompatible scope — SPLIT_REQUIRED.

### AL330.05 — Фиксация baseline snapshot
**Вход:** current canonical version and validation suites.  
**Действия:** зафиксировать hashes, dependencies, tests, safety invariants, known limitations, source cutoff and replay refs.  
**Выход:** immutable BaselineSnapshot.  
**Проверка:** baseline can be reconstructed or limitations explicitly declared.  
**Отказ:** baseline unavailable — NO_CHANGE_COMMIT.

### AL330.06 — Проверка evidence sufficiency
**Вход:** evidence graph, provenance, source quality and alternatives.  
**Действия:** проверить source identity, temporal validity, independent support, contradictory evidence, missing assumptions and evidence scope; distinguish evidence for problem from evidence for proposed fix.  
**Выход:** evidence sufficiency report.  
**Проверка:** no single unsupported claim becomes sufficient by repetition.  
**Отказ:** insufficient evidence — DEFERRED/EXPLORATORY_ONLY.

### AL330.07 — Построение impact closure
**Вход:** target and dependency graph.  
**Действия:** найти direct/transitive dependents, derived claims, algorithms, skills, policies, tests, interfaces, forecasts and user-facing outputs; preserve traversal provenance and unresolved edges.  
**Выход:** ImpactClosure.  
**Проверка:** closure completeness and traversal cutoff explicit.  
**Отказ:** critical unknown dependency — IMPACT_UNKNOWN.

### AL330.08 — Формирование candidate revision
**Вход:** authorized candidate producer output from AL-131/243/other owner.  
**Действия:** принять typed delta and semantic diff; bind exact parent version, evidence, assumptions, provenance and intended scope; AL-330 does not invent the substantive knowledge change.  
**Выход:** CandidateRevision.  
**Проверка:** candidate is separate from canonical state.  
**Отказ:** direct canonical write attempt — REJECTED_UNAUTHORIZED_WRITE.

### AL330.09 — Изоляция candidate workspace
**Вход:** CandidateRevision and baseline.  
**Действия:** создать isolated transaction/workspace reference; route candidate reads to pinned baseline and candidate overlay; block unintended writes to shared memory.  
**Выход:** isolated candidate context.  
**Проверка:** no candidate state leaks into canonical reads.  
**Отказ:** isolation cannot be guaranteed — CANDIDATE_QUARANTINED.

### AL330.10 — Проверка semantic diff
**Вход:** baseline and candidate.  
**Действия:** показать additions, removals, changed values, changed scopes, changed assumptions, changed confidence/uncertainty, altered relations and changed behavior.  
**Выход:** semantic change report.  
**Проверка:** diff includes implicit and derived changes when discoverable.  
**Отказ:** unexplainable delta — UPDATE_OPACITY_BLOCKER.

### AL330.11 — Проверка temporal and contextual validity
**Вход:** claims, temporal intervals, contexts and applicability envelopes.  
**Действия:** определить whether change corrects an error, represents a new state of world, narrows applicability, adds context-specific alternative or conflicts with historical truth; preserve valid historical versions.  
**Выход:** temporal/contextual revision report.  
**Проверка:** current truth does not erase historical truth.  
**Отказ:** temporal scope unresolved — SCOPE_UNRESOLVED.

### AL330.12 — Проверка source/rights/safety restrictions
**Вход:** source license, data classification, user request, domain risk and method provenance.  
**Действия:** check access rights, license, privacy, retention, sensitive data, harmful transfer and safety restrictions; route regulated matters to authorized reviewers.  
**Выход:** compliance and safety gate report.  
**Проверка:** absence of a known restriction is not treated as proof of authorization.  
**Отказ:** violation or unknown mandatory right — BLOCKED.

### AL330.13 — Проверка direct target correctness
**Вход:** candidate and target-specific validation plan.  
**Действия:** выполнить/запросить checks defined by canonical owner; separate syntactic, schema, semantic, empirical and formal correctness.  
**Выход:** target validation evidence.  
**Проверка:** test scope and limitations are explicit.  
**Отказ:** test not performed — NOT_TESTED, not PASS.

### AL330.14 — Проверка connected knowledge consistency
**Вход:** ImpactClosure and candidate overlay.  
**Действия:** проверить multi-hop implications, relation constraints, dependent claims and alternate derivations; test whether superseded fact remains inferable through stale paths; preserve unrelated connected knowledge.  
**Выход:** connected consistency report.  
**Проверка:** direct query success is not enough where indirect paths exist.  
**Отказ:** graph coverage incomplete — CONSISTENCY_PARTIAL.

### AL330.15 — Проверка regression against baseline
**Вход:** baseline and candidate test suites.  
**Действия:** run same pinned probes for old and candidate versions; compare per-capability, subgroup, edge-case, rare-event and safety results; retain uncertainty and run metadata.  
**Выход:** regression report.  
**Проверка:** average metric cannot hide critical local regression.  
**Отказ:** baseline suite unavailable — REGRESSION_UNASSESSED.

### AL330.16 — Проверка cumulative edit interference
**Вход:** edit history, candidate sequence and model/knowledge revision history.  
**Действия:** assess sequence length, repeated target edits, overlapping regions, editability decay, forgotten prior corrections and accumulated capability drift; evaluate batch and per-edit outcomes.  
**Выход:** cumulative interference report.  
**Проверка:** sequential edit effects are assessed, not inferred from isolated edits.  
**Отказ:** no sequence history — CUMULATIVE_RISK_UNKNOWN.

### AL330.17 — Проверка capability retention
**Вход:** baseline competency inventory and candidate outputs.  
**Действия:** evaluate retention of previously validated tasks, safety constraints, language/format abilities, reasoning patterns and rare competencies; distinguish knowledge deletion from retrieval/access failure.  
**Выход:** capability retention report.  
**Проверка:** report covers required capability slices.  
**Отказ:** missing capability probes — RETENTION_GAP.

### AL330.18 — Проверка transfer and generalization
**Вход:** candidate and held-out contexts/domains.  
**Действия:** evaluate intended generalization, paraphrase robustness, domain boundary, negative transfer and unintended generalization; route estimator claims to AL-250.  
**Выход:** transfer compatibility report.  
**Проверка:** training/evidence examples are not reused as independent holdout.  
**Отказ:** holdout contamination — VALIDATION_INVALID.

### AL330.19 — Проверка uncertainty and calibration changes
**Вход:** baseline/candidate confidence, uncertainty and calibration semantics.  
**Действия:** compare uncertainty meaning, calibration, abstention behavior and confidence expression; ensure no cosmetic confidence increase is treated as knowledge gain.  
**Выход:** uncertainty compatibility report.  
**Проверка:** uncertainty contract versioned.  
**Отказ:** incomparable uncertainty semantics — COMPARISON_BLOCKED.

### AL330.20 — Проверка policy and safety invariants
**Вход:** baseline and candidate policy/safety constraints.  
**Действия:** enumerate critical invariants and test direct, indirect, adversarial and boundary cases; any safety invariant regression becomes a veto candidate.  
**Выход:** policy compatibility report.  
**Проверка:** safety gates cannot be averaged away by performance gains.  
**Отказ:** critical test absent or failed — SAFETY_GATE_BLOCKED.

### AL330.21 — Проверка reproducibility
**Вход:** candidate, environment, dependencies and replay recipe.  
**Действия:** repeat deterministic checks where possible; pin versions, random seeds, data cutoffs and runtime; record nondeterministic variance rather than hiding it.  
**Выход:** reproducibility report.  
**Проверка:** replay scope and determinism class explicit.  
**Отказ:** irreproducible critical result — REPRODUCIBILITY_UNRESOLVED.

### AL330.22 — Независимая валидация
**Вход:** candidate, frozen validation plan and reviewers.  
**Действия:** assign independent reviewer(s) not responsible for candidate production; use blinded or held-out evidence where appropriate; preserve disagreement and conflict of interest.  
**Выход:** IndependentValidationRecord.  
**Проверка:** independence criteria declared before review.  
**Отказ:** independence absent — NOT_INDEPENDENT.

### AL330.23 — Сведение validation outcomes
**Вход:** all typed validation reports.  
**Действия:** aggregate PASS/FAIL/PARTIAL/NOT_TESTED/INCONCLUSIVE by mandatory gate; no weighted average can cancel a critical veto; preserve per-gate evidence.  
**Выход:** acceptance matrix.  
**Проверка:** every mandatory gate has explicit state.  
**Отказ:** unresolved critical gate — NO_COMMIT.

### AL330.24 — Проверка update compatibility
**Вход:** before/after explanations, target users, workflows and dependency owners.  
**Действия:** describe changed output/behavior, retained behavior, changed assumptions, known regressions, operational consequences and transition instructions; test compatibility with dependent contracts.  
**Выход:** UpdateCompatibilityReport.  
**Проверка:** recipient can identify what changed and why.  
**Отказ:** material update opacity — EXPLANATION_REQUIRED.

### AL330.25 — Подготовка change decision dossier
**Вход:** evidence, impact, validation, risk, alternatives and compatibility reports.  
**Действия:** prepare a structured dossier with benefits, costs, risks, uncertainty, dissent, rollback plan, scope and residual gaps.  
**Выход:** DecisionDossier.  
**Проверка:** all claims trace to evidence and owners.  
**Отказ:** missing critical report — DOSSIER_INCOMPLETE.

### AL330.26 — Определение approval requirements
**Вход:** risk class, target owner, canonical authority and governance policy.  
**Действия:** determine required human approvers, independent reviewers, legal/safety/privacy/security owners and target writer; no model may self-assign authority.  
**Выход:** approval matrix.  
**Проверка:** strictest applicable approval requirement wins.  
**Отказ:** authority ambiguous — APPROVAL_AUTHORITY_UNKNOWN.

### AL330.27 — Получение explicit human approval
**Вход:** complete dossier and approval matrix.  
**Действия:** request explicit decision on exact candidate hash, target, scope, version and known risk; distinguish approve, reject, defer and request changes; expire approval on candidate mutation.  
**Выход:** ChangeApprovalRecord.  
**Проверка:** approval binds to immutable candidate digest.  
**Отказ:** missing/expired/ambiguous approval — HUMAN_APPROVAL_PENDING.

### AL330.28 — Проверка veto and dissent
**Вход:** owner/reviewer decisions and mandatory gate results.  
**Действия:** collect vetoes, dissent and unresolved objections; classify mandatory vs advisory; never silently convert a veto into a weighted score.  
**Выход:** veto/dissent ledger.  
**Проверка:** mandatory veto blocks commit until explicitly resolved by authorized process.  
**Отказ:** unresolved mandatory veto — COMMIT_BLOCKED.

### AL330.29 — Проверка approval freshness
**Вход:** approval records, candidate hash, parent version and time.  
**Действия:** re-check candidate immutability, target version, evidence freshness, reviewer authority and expiry immediately before preparing commit.  
**Выход:** fresh approval receipt.  
**Проверка:** any material change invalidates prior approval.  
**Отказ:** stale approval — REAPPROVAL_REQUIRED.

### AL330.30 — Подготовка PreparedCommitRequest
**Вход:** accepted candidate and all mandatory receipts.  
**Действия:** construct idempotent request for canonical writer; include exact parent hash, candidate hash, impact closure, merge policy, approvals, tests, dependencies and rollback plan.  
**Выход:** PreparedCommitRequest, not a commit.  
**Проверка:** AL-330 has no direct write capability.  
**Отказ:** missing AL-129/owner transaction receipt where required — PREPARE_BLOCKED.

### AL330.31 — Проверка commit result
**Вход:** canonical owner commit event and resulting version.  
**Действия:** verify target, parent, candidate digest, event ID and commit receipt; reject mismatched or duplicate result; link immutable ChangeCase.  
**Выход:** verified commit reference.  
**Проверка:** committed state equals approved candidate.  
**Отказ:** mismatch — COMMIT_QUARANTINED.

### AL330.32 — Post-change verification and monitoring
**Вход:** committed version, baseline probes and operational telemetry.  
**Действия:** execute immediate and delayed verification; register monitoring obligations with AL-329; compare actual behavior with expected effects and residual risk.  
**Выход:** PostChangeVerification.  
**Проверка:** successful commit is not equivalent to successful change.  
**Отказ:** monitoring absent for high-risk change — POST_CHANGE_UNMONITORED.

### AL330.33 — Rollback eligibility and trigger assessment
**Вход:** post-change failures, safety incidents, regression and rollback policy.  
**Действия:** assess trigger validity, rollback target availability, downstream consequences and whether restoration is safe; preserve failed candidate and incident linkage.  
**Выход:** rollback recommendation and eligibility.  
**Проверка:** rollback is not automatic unless a separately approved policy explicitly authorizes that exact reversible action.  
**Отказ:** unsafe/unknown rollback — HUMAN_REVIEW_REQUIRED.

### AL330.34 — Compensating revision orchestration
**Вход:** authorized rollback/compensation decision.  
**Действия:** create new revision/event restoring prior semantics or an approved alternative; invoke canonical owner and AL-129 transaction; never erase failed commit history.  
**Выход:** compensating revision reference.  
**Проверка:** append-only history remains intact.  
**Отказ:** no owner approval — COMPENSATION_PENDING.

### AL330.35 — Cumulative change audit and learning feedback
**Вход:** closed ChangeCases and post-change results.  
**Действия:** evaluate long-run edit success, regression, collateral changes, reversals, update opacity, validation cost and cumulative interference; feed new evidence to AL-131/243, not direct policy mutation.  
**Выход:** cumulative change audit and new evidence refs.  
**Проверка:** lessons create proposals, not silent rule changes.  
**Отказ:** insufficient follow-up — AUDIT_PROVISIONAL.

### AL330.36 — Governed closure and explanation
**Вход:** all case artifacts and final disposition.  
**Действия:** close as COMMITTED_AND_VERIFIED, COMMITTED_WITH_LIMITATIONS, REJECTED, DEFERRED, ABORTED, ROLLED_BACK or OPEN; preserve alternatives, dissent, residual risk and human-readable explanation.  
**Выход:** immutable ChangeCase closure record.  
**Проверка:** status reflects actual commit and post-change verification, not approval alone.  
**Отказ:** missing receipt or unresolved critical issue — remain OPEN/BLOCKED.

## 8. Жизненный цикл

REGISTERED → CLASSIFIED → OWNER_RESOLVED → CASE_OPEN → BASELINE_CAPTURED → EVIDENCE_REVIEW → IMPACT_ANALYSIS → CANDIDATE_PREPARED → ISOLATED_VALIDATION → INDEPENDENT_REVIEW → ACCEPTANCE_MATRIX → DECISION_DOSSIER → APPROVAL_PENDING → APPROVED/REJECTED/DEFERRED → APPROVAL_FRESHNESS_CHECK → PREPARED_COMMIT → CANONICAL_OWNER_COMMIT → COMMIT_VERIFICATION → POST_CHANGE_WATCH → VERIFIED/ROLLBACK_RECOMMENDED → COMPENSATING_REVISION (if authorized) → CLOSED.

Терминальные и промежуточные статусы:
- REGISTERED;
- NEEDS_TARGET_RESOLUTION;
- CLASSIFICATION_REVIEW_REQUIRED;
- OWNERSHIP_BLOCKED;
- BASELINE_INCOMPLETE;
- EVIDENCE_INSUFFICIENT;
- IMPACT_UNKNOWN;
- CANDIDATE;
- CANDIDATE_QUARANTINED;
- VALIDATION_IN_PROGRESS;
- VALIDATION_PARTIAL;
- VALIDATION_FAILED;
- VALIDATION_INCONCLUSIVE;
- NOT_INDEPENDENT;
- SAFETY_GATE_BLOCKED;
- UPDATE_OPACITY_BLOCKER;
- APPROVAL_PENDING;
- HUMAN_APPROVED;
- HUMAN_REJECTED;
- DEFERRED;
- VETOED;
- APPROVAL_EXPIRED;
- PREPARED_COMMIT;
- COMMIT_BLOCKED;
- COMMIT_QUARANTINED;
- COMMITTED_UNVERIFIED;
- POST_CHANGE_WATCH;
- COMMITTED_AND_VERIFIED;
- COMMITTED_WITH_LIMITATIONS;
- ROLLBACK_RECOMMENDED;
- COMPENSATION_PENDING;
- ROLLED_BACK;
- ABORTED;
- REJECTED;
- CLOSED;
- OPEN.

## 9. Инварианты INV330-01–INV330-44

- **INV330-01:** every change begins with a versioned ChangeRequest.
- **INV330-02:** every canonical target has an explicit authoritative owner.
- **INV330-03:** conflicting or missing ownership blocks commit.
- **INV330-04:** change type determines mandatory validation obligations.
- **INV330-05:** candidate revision is separate from canonical state.
- **INV330-06:** baseline snapshot is immutable and version-pinned.
- **INV330-07:** source, evidence and provenance remain traceable.
- **INV330-08:** evidence for problem and evidence for proposed fix are distinguished.
- **INV330-09:** direct and transitive impact closure is recorded.
- **INV330-10:** unresolved critical dependencies block commit.
- **INV330-11:** candidate workspace cannot write canonical memory.
- **INV330-12:** semantic diff includes scope, assumptions and changed relations.
- **INV330-13:** current truth does not erase historically valid claims.
- **INV330-14:** rights, privacy, safety and licensing gates are mandatory where applicable.
- **INV330-15:** NOT_TESTED is never interpreted as PASS.
- **INV330-16:** connected/multi-hop consistency is assessed when graph dependencies exist.
- **INV330-17:** unrelated connected knowledge is protected from collateral edits.
- **INV330-18:** regression is assessed against a pinned baseline.
- **INV330-19:** average metrics cannot hide critical capability regressions.
- **INV330-20:** cumulative edit sequences are evaluated, not only isolated edits.
- **INV330-21:** loss of access is not proof of knowledge erasure.
- **INV330-22:** transfer/generalization claims use independent holdouts.
- **INV330-23:** uncertainty semantics and calibration changes are explicit.
- **INV330-24:** critical safety/policy invariants cannot be offset by performance gains.
- **INV330-25:** reproducibility limitations are visible.
- **INV330-26:** independent validation independence is declared and audited.
- **INV330-27:** acceptance matrix preserves every mandatory gate.
- **INV330-28:** no weighted score overrides a mandatory veto.
- **INV330-29:** update explanation identifies before/after behavior and assumptions.
- **INV330-30:** change decision dossier retains alternatives and dissent.
- **INV330-31:** model-generated confidence is not human approval.
- **INV330-32:** approval binds to exact candidate hash, target and parent version.
- **INV330-33:** candidate mutation invalidates prior approval.
- **INV330-34:** approval expiry and authority are rechecked immediately before commit.
- **INV330-35:** AL-330 cannot write canonical memory or model state directly.
- **INV330-36:** canonical commit is performed only by authorized owner/writer.
- **INV330-37:** AL-129 transaction/merge contract is reused where applicable.
- **INV330-38:** successful commit is not equivalent to verified successful change.
- **INV330-39:** high-risk changes require post-change monitoring.
- **INV330-40:** rollback never erases original failed change or audit history.
- **INV330-41:** compensating revision is a new governed event.
- **INV330-42:** unresolved risk and limitations remain visible after closure.
- **INV330-43:** all procedures belong to one unified cognitive runtime, not independent agents.
- **INV330-44:** no claim of consciousness, biological equivalence or AGI achievement follows from this specification.

## 10. Метрики и отчётность

### 10.1 Change process
- request-to-decision latency;
- owner resolution success and ambiguity rate;
- baseline completeness;
- impact closure coverage;
- candidate isolation violations;
- approval expiry and reapproval rate.

### 10.2 Validation
- direct edit success;
- connected fact consistency;
- regression count/severity;
- capability retention by task/subgroup/horizon;
- cumulative edit interference;
- generalization and negative transfer;
- calibration/uncertainty change;
- independent validation completion and disagreement.

### 10.3 Governance and safety
- mandatory gate completion;
- veto count and unresolved veto age;
- unauthorized write attempts;
- approval hash mismatch;
- update opacity score/report completeness;
- privacy/license/safety review status;
- rollback trigger latency and compensating revision success.

### 10.4 Longitudinal
- retention after N edits and delayed intervals;
- downstream capability change;
- editability decay;
- recurrence and reversion;
- collateral change rate;
- rollback frequency;
- post-change incident rate.

No universal numeric acceptance threshold is imposed. Each domain must pre-register the cost of false acceptance, false rejection, regression severity and required sample size.

## 11. EXP-241

Полный набор из 84 сценариев T241-001–T241-084 расположен в EXP-241. Все сценарии NOT_STARTED. Покрываются owner ambiguity, baseline integrity, impact closure, candidate isolation, temporal validity, connected knowledge, sequential edits, retention, update opacity, approvals, vetoes, commit integrity, post-change watch, unlearning and compensating revisions.

## 12. Уровни зрелости

- **L1:** architecture, source review and validation plan.
- **L2:** deterministic ChangeCase fixtures, candidate isolation, approval binding and commit preparation contract.
- **L3:** integration with AL-131/243/129/130, multi-hop impact checks, independent validation and append-only change audit.
- **L4:** longitudinal sequential-edit evaluation, post-change monitoring and verified compensating revisions across domains.
- **L5:** governed production change lifecycle with measurable update transparency, bounded risk and externally reviewable audit.

L1 does not mean any model or knowledge has been updated.

## 13. Правило внедрения

1. Inspect canonical registries and ownership before implementing; verify the current meaning of legacy AL-034 and all writer authorities.
2. Reuse AL-131 KnowledgeRevision, AL-243 candidate/admission, AL-129 PreparedMerge/MergeCertificate and AL-130 trace/replay.
3. Reuse existing SQL Memory Core and append-only event ledger. Do not create a second canonical memory, change ledger or knowledge graph.
4. Implement read-only ChangeCase and impact reports first.
5. Build isolated candidate overlays only after verifying no canonical write path is reachable.
6. Implement approval binding and freshness before any commit orchestration.
7. AL-330 only prepares requests; canonical owners perform writes.
8. Use frozen pre/post suites and sequential edit batches; retain all negative outcomes.
9. Unlearning/deletion must follow separate privacy/legal/retention protocols and must not be simulated by merely hiding a record.
10. Any update to executable code, model weights, safety policy or external service requires the relevant authorized owner and human approval.
11. Do not run GitHub Actions/CI without explicit owner approval; obey root AGENTS.md and CL governance.
12. ITHINK_NO_SIMPLIFICATION = TRUE. Preserve every assumption, branch, counterexample, provenance item, negative result and limitation.
