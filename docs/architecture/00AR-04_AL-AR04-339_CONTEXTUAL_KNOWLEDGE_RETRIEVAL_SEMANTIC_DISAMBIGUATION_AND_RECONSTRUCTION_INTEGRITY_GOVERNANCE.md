# AL-AR04-339 — Contextual Knowledge Retrieval, Semantic Disambiguation & Reconstruction Integrity Governance

**ID:** AL-AR04-339  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-338  
**Research:** 38  
**Validation:** EXP-251  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Architecture invariant:** one Cognitive Identity, one shared Working State, one canonical World Model, one governed long-term memory system. Retrieval competencies are coordinated parts of the unified mind, not independent agents or parallel memories.

---

## 1. Назначение

AL-339 задаёт read-only межсистемный контракт проверки контекстного извлечения знаний, разрешения неоднозначности сущностей/понятий, проверки применимости извлечённых фрагментов и целостности реконструкции ответа или решения из существующих канонических материалов.

AL-339 отвечает на вопросы:
- какое именно знание требуется текущей задаче;
- какие сущности, понятия, алгоритмы, версии, утверждения и источники являются кандидатами;
- относятся ли разные упоминания к одной канонической сущности или к разным одноимённым объектам;
- какие контекстные признаки поддерживают каждую интерпретацию;
- не конфликтуют ли выбранные кандидаты с другими сущностями и отношениями текущей World Model;
- не устарело ли найденное знание и применимо ли оно к текущим условиям;
- какие альтернативы остаются допустимыми;
- когда система обязана воздержаться от однозначного выбора или запросить уточнение;
- можно ли восстановить вывод из исходных знаний, не теряя зависимости, условия, версии, оговорки и контрпримеры;
- не подменена ли отсутствующая информация правдоподобной реконструкцией;
- можно ли передать полученный evidence packet владельцу построения ответа или решения без изменения канонической памяти.

AL-339 — **read-only retrieval integrity and routing audit**, а не новый search engine или memory subsystem.

## 2. Главная архитектурная проблема

Запрос часто содержит неполное, неоднозначное или контекстно зависимое описание. Одно слово может соответствовать нескольким сущностям; разные названия могут обозначать один объект; близкие понятия могут оставаться разными; один фрагмент знания может быть релевантен, но неприменим к текущей версии оборудования, модели, закона, алгоритма или контекста.

Результат поиска не тождественен знанию. Высший рейтинг кандидата не доказывает правильность выбора. Семантическое сходство не доказывает идентичность, логическое следование, достоверность или полномочие на объединение.

Запрещённые эквивалентности:

- lexical match = resolved entity;
- embedding similarity = identity;
- top-ranked candidate = correct answer;
- frequently retrieved = true;
- recently retrieved = authoritative;
- contextual coherence = factual truth;
- same alias = same entity;
- same name = same concept;
- related concept = interchangeable concept;
- source relevance = source authority;
- source authority = claim truth;
- retrieved snippet = complete canonical knowledge object;
- no result = knowledge does not exist;
- retrieval failure = absence from memory;
- one interpretation = user's intended meaning;
- reconstructed statement = original canonical record;
- answer plausibility = provenance completeness;
- stale version = current applicability;
- conflicting records = permission to average or silently merge.

## 3. Ownership and non-duplication

### 3.1. Canonical owners and integration boundaries

| Owner | Canonical responsibility | AL-339 integration |
|---|---|---|
| AL-023 | Internal experience-memory consolidation, retrieval, spacing and controlled forgetting | Owns canonical internal memory retrieval mechanism. AL-339 consumes retrieval receipts/candidates and audits disambiguation; it does not implement a second retrieval engine |
| AL-050 | Evidence/provenance lifecycle and governed consolidation | Owns provenance/evidence validity and lifecycle. AL-339 validates presence and linkage of provenance refs, never creates a parallel provenance graph |
| AL-074 / Memory Core | Canonical persistence, event/episode persistence, snapshots, transactions and audit | Supplies canonical object refs and immutable versions. AL-339 creates no store, index or persistent retrieval ledger |
| AL-130 | CognitiveTrace, DecisionRecord, EvidenceLink, trace completeness, forensic reconstruction and replay | Supplies retrieval/decision trace refs when reconstructing what was searched, selected or considered |
| AL-149 | Event identity and temporal continuity | Supplies canonical event/time identity and continuity findings |
| AL-201 | Conceptual diagnosis and repair hypotheses | Supplies concept confusion and competing conceptual interpretation evidence; AL-339 does not become a conceptual diagnosis engine |
| AL-207 | Temporal ontology and interval reasoning | Supplies temporal applicability and interval interpretation; AL-339 does not create temporal ontology |
| AL-214 | LearningTrajectoryRecord, route candidates, NextLearningActionProposal and RouteContext | Supplies learning context when retrieval serves learning; AL-339 does not schedule learning |
| AL-243 | Canonical World Model admission and source-claim/entity/relationship governance | Owns canonical World Model entities, relations, claims and admission. AL-339 only resolves references to already admitted objects and routes unadmitted candidates to AL-243 |
| AL-250 | Transferability estimation and calibration | Supplies transfer/applicability estimates where retrieval is for a transfer task; AL-339 does not estimate transfer |
| AL-272-56 | Self-model, capability inventory interpretation, learning-outcome assessment and self-claim validation | Supplies current capability and self-model context; AL-339 does not promote or redefine capability |
| AL-329 | Forecast reliability, drift, coverage and delayed-outcome surveillance | Supplies reliability/freshness warnings where a retrieved item is a forecast or predictive model |
| AL-330 | Governed knowledge/model revision lifecycle, impact, approval, rollback and post-change verification | Supplies revision and supersession context; AL-339 does not revise knowledge |
| AL-331 | Assessment instruments, protocols, manifests, scoring contracts, evaluator calibration, coverage and comparability | Supplies assessment validity and comparability where retrieved content is an assessment result |
| AL-333 | Event assertion semantics and temporal/causal claim conformance | Supplies distinctions among observed events, assertions, hypotheses, plans and outcomes |
| AL-335 | Cross-domain decision context version compatibility and consumer eligibility audit | Supplies version compatibility and staleness findings |
| AL-336 | Evidence-bound decision explanation fidelity and post-hoc rationalization audit | Supplies explanation provenance/fidelity findings when retrieved material is used to explain a prior decision |
| AL-337 | Outcome attribution and experience-to-improvement readiness audit | Supplies qualified outcome-learning evidence where query concerns prior outcomes |
| AL-338 | Longitudinal retention, interference and transfer evidence integrity | Supplies bounded retention, interference and transfer evidence; AL-339 does not reinterpret these findings as memory deletion or general transfer |
| AL-274 | Live response construction and claim-to-text binding | Consumes the verified retrieval evidence packet for response construction; AL-339 does not generate final user-facing prose or bind claims to final text |

**Owner review required:** confirm exact API names, canonical IDs, schemas, retrieval receipt contracts and the detailed ownership of query interpretation/candidate ranking. AL-339 must not assume an interface merely because an architecture document references an owner.

### 3.2. AL-339 owns

1. A read-only cross-owner retrieval integrity contract.
2. Validation that a retrieval request preserves original user/task intent and explicit constraints.
3. Audit of candidate identity, aliases, concept boundaries, version pins and provenance.
4. Contextual disambiguation evidence accounting, including local and global context.
5. Validation of candidate applicability by time, domain, conditions, permissions and owner-issued status.
6. Explicit preservation of multiple plausible interpretations and unresolved ambiguity.
7. Detection of unsupported candidate selection, stale evidence, context drift and semantic overreach.
8. Validation that reconstructed knowledge preserves source dependencies, assumptions, conditions, caveats, dissent and counterexamples.
9. Read-only routing of missing, conflicting, stale or unadmitted knowledge to canonical owners.
10. A deterministic retrieval evidence packet for downstream response/decision owners.

### 3.3. AL-339 explicitly does NOT own

- canonical long-term or episodic memory, internal memory retrieval, consolidation, forgetting or spacing;
- persistent entity registry, ontology, canonical World Model, concept graph or relation graph;
- search index, vector database, embeddings, ranking model, query expansion engine or retrieval scheduler;
- canonical entity creation, entity merge, alias registration or concept reclassification;
- evidence/provenance graph or canonical source registry;
- temporal, causal, epistemic or applicability inference engines;
- final answer generation, response formatting, claim-to-text binding or action choice;
- memory writes, knowledge admission, revision, model update, skill promotion or deployment;
- autonomous clarification actions that commit state or make decisions on behalf of the user;
- new SQL tables, persistent candidate ledgers, query history stores or shadow caches.

AL-339 may define the contract by which existing owners expose candidate and provenance evidence. It may not implement their missing internals under a second name.

## 4. Core terms and strict distinctions

- **Retrieval request:** immutable reference to the original task/query plus explicit constraints and authorized context.
- **Intent frame:** structured interpretation of the task goal, requested object, operation, scope and output constraints. It is a request-scoped projection, not a canonical memory entity.
- **Mention:** textual or symbolic occurrence that may refer to an entity or concept.
- **Candidate:** possible canonical object/claim/version returned by an owner.
- **Candidate generation:** retrieval of possible matches; not a resolution decision.
- **Candidate disambiguation:** evidence-based evaluation of candidates against the request and context.
- **Canonical identity:** stable owner-issued identifier; never synthesized by AL-339.
- **Alias:** owner-governed alternative label or mention mapping to a canonical object.
- **Concept boundary:** declared distinction between related but non-interchangeable concepts.
- **Local context:** nearby words, fields, relations or task details surrounding a mention.
- **Global context:** consistency with other resolved entities, task scope and the broader relevant World Model context.
- **Acquisition context:** source/time/domain/conditions in which a knowledge object was created or observed.
- **Use context:** conditions in which the knowledge is now proposed to be applied.
- **Applicability envelope:** owner-declared domains, versions, assumptions, time ranges, risk levels and conditions in which an object may be used.
- **Provenance chain:** canonical source/evidence references and derivation links owned by AL-050/AL-074.
- **Version pin:** exact immutable version reference, not a floating label such as “latest”.
- **Supersession:** owner-governed version lifecycle event; does not erase historical identity.
- **Reconstruction:** request-scoped derivation from multiple retrieved objects, preserving dependencies; not a canonical source object.
- **Unresolved ambiguity:** two or more candidates remain plausible under available evidence.
- **Abstention:** explicit refusal to make a unique selection when evidence/authority is insufficient.
- **Clarification request:** request for missing context needed to distinguish plausible interpretations.
- **Retrieval evidence packet:** immutable request-scoped output for downstream owners; not a persistent memory record.

## 5. Retrieval request contract

### 5.1. Immutable request anchors

Each audit must bind:
- original request text or structured task ref;
- exact request ID and caller owner;
- timestamp and clock domain if available;
- requested operation: explain, retrieve, compare, reconstruct, verify, apply, cite or other declared action;
- requested subject/target and known aliases;
- explicit constraints, exclusions and preferred scope;
- task/domain/context refs;
- current Working State ref/version when permitted;
- relevant conversation/episode/decision refs if explicitly available;
- access/authorization scope;
- requested temporal horizon and applicable version constraints;
- downstream consumer owner and required output contract.

AL-339 must preserve original request and separately record normalized interpretation. Normalization may not overwrite the source request.

### 5.2. Intent frame fields

A request-scoped intent frame may expose:
- action/operation;
- target entity/concept/claim type;
- subject and object roles;
- relation or desired transformation;
- domain and subdomain;
- temporal scope;
- version constraints;
- input/output modality;
- conditions and assumptions;
- risk/criticality;
- explicit negatives and exclusions;
- requested evidence strength;
- ambiguity dimensions;
- missing required context.

Unknown fields remain UNKNOWN. Do not infer a user-specific intent from unrelated background when the current request does not authorize that context.

### 5.3. Query normalization safeguards

- preserve raw request;
- preserve original language and terminology;
- preserve negation, quantifiers, units, dates, version numbers and named identifiers;
- preserve uncertainty and conditional phrasing;
- preserve whether the user asks for an entity, concept, fact, explanation, procedure or action;
- record every expansion, synonym or normalization as a derived view with its source;
- never silently drop a constraint because it reduces candidate recall;
- never convert a hypothesis into an asserted fact;
- never expand an underspecified query into an unrelated popular topic.

## 6. Candidate generation and identity resolution

### 6.1. Candidate provenance

Every candidate must carry owner-issued:
- canonical ref and entity/claim type;
- exact version or immutable revision;
- candidate retrieval source/receipt;
- mention/alias match evidence;
- supporting fields or claim fragments;
- source/provenance refs;
- temporal validity and lifecycle status;
- applicability envelope;
- access/permission result;
- retrieval method/version if exposed;
- uncertainty/calibration status if exposed;
- excluded/competing candidate refs where available.

A candidate without canonical identity remains an unresolved external/unadmitted candidate. AL-339 cannot mint an ID.

### 6.2. Candidate classes

- EXACT_CANONICAL_ID;
- EXACT_OWNER_ALIAS;
- LEXICAL_MATCH;
- SYNONYM_OR_TRANSLATION_MATCH;
- SEMANTIC_SIMILARITY_MATCH;
- RELATIONAL_CONTEXT_MATCH;
- TEMPORAL_CONTEXT_MATCH;
- VERSION_COMPATIBILITY_MATCH;
- PROVENANCE_MATCH;
- RECONSTRUCTED_CANDIDATE;
- UNADMITTED_EXTERNAL_CANDIDATE;
- UNKNOWN_MATCH_BASIS.

These are match types, not confidence grades.

### 6.3. Identity decision states

- RESOLVED_EXACT_ID;
- RESOLVED_OWNER_ALIAS;
- CONTEXTUALLY_SUPPORTED;
- MULTIPLE_PLAUSIBLE_CANDIDATES;
- AMBIGUOUS_ENTITY;
- AMBIGUOUS_CONCEPT;
- IDENTITY_CONFLICT;
- NO_MATCH_WITHIN_DECLARED_SCOPE;
- PROVENANCE_INSUFFICIENT;
- CONTEXT_INSUFFICIENT;
- NOT_SEARCHED;
- SEARCH_UNAVAILABLE;
- NOT_ASSESSED.

No top-1 ranking alone may produce RESOLVED_EXACT_ID or RESOLVED_OWNER_ALIAS.

## 7. Contextual disambiguation

### 7.1. Context dimensions

Candidate comparison may inspect, where authorized:
1. lexical/alias correspondence;
2. entity type and ontology class;
3. domain/subdomain;
4. relation to other resolved entities;
5. task goal and requested operation;
6. temporal validity and event chronology;
7. acquisition context and source;
8. version and revision lifecycle;
9. applicability assumptions and operating envelope;
10. units, dimensions and physical constraints;
11. jurisdiction/locale where relevant;
12. modality and representation;
13. user-specified constraints and exclusions;
14. provenance and evidence quality;
15. permissions and consumer eligibility;
16. contradiction with canonical claims;
17. current Working State dependencies;
18. historical context explicitly linked to this task.

The existence of a context field does not imply it is relevant. Each used feature must be traceable to a request or owner-issued context ref.

### 7.2. Local and global context

Local context may resolve a mention using nearby terms or explicit identifiers. Global context may test coherence among several mentions and their relations.

AL-339 requires:
- local evidence to remain inspectable;
- global coherence to be computed only over the declared candidate/context scope;
- contradictory context to be preserved;
- no candidate to win solely because it creates a more coherent story;
- unresolved mentions not to be forced into the global assignment;
- joint resolution not to rewrite canonical identities or relations.

### 7.3. Context reliability

Each context element must be classified:
- USER_EXPLICIT;
- TASK_DERIVED;
- CANONICAL_OWNER_CONFIRMED;
- TRACE_RECONSTRUCTED;
- MODEL_INFERRED;
- EXTERNAL_UNVERIFIED;
- STALE;
- CONFLICTED;
- UNKNOWN.

Inferred or external-unverified context may guide candidate discovery but cannot silently satisfy a hard identity or authorization requirement.

## 8. Semantic and conceptual boundary checks

For related terms or concepts, verify:
- canonical type and definition owner;
- parent/child/broader/narrower relation if canonical;
- synonym/alias status vs merely related concept;
- necessary and sufficient conditions where declared;
- units/dimensions and representation;
- domain-specific meaning;
- version/time scope;
- counterexamples and known non-equivalences;
- incompatible assumptions;
- owner-issued concept diagnosis when available.

Possible statuses:
- SAME_CANONICAL_ENTITY;
- OWNER_CONFIRMED_ALIAS;
- RELATED_BUT_DISTINCT;
- BROADER_THAN;
- NARROWER_THAN;
- OVERLAPPING_SCOPE;
- CONTEXT_DEPENDENT_MEANING;
- CONCEPTUAL_CONFLICT;
- UNRESOLVED.

AL-339 does not define or modify the ontology. Unresolved concept boundaries are routed to AL-201/AL-243 or the canonical domain owner.

## 9. Applicability, temporal validity and version compatibility

A candidate may be correctly identified and still be inapplicable.

Check:
- exact version pin;
- supersession and deprecation state;
- validity interval and time source;
- domain and environmental conditions;
- required assumptions and preconditions;
- hardware/software/model compatibility;
- jurisdiction and locale where relevant;
- dependencies and dependency version vector;
- risk class and safety envelope;
- permission/consumer eligibility;
- owner-issued freshness and reliability status.

Applicability states:
- APPLICABLE_WITHIN_ENVELOPE;
- APPLICABLE_WITH_LIMITATIONS;
- STALE;
- SUPERSEDED;
- DEPRECATED;
- OUT_OF_SCOPE;
- PRECONDITIONS_UNMET;
- VERSION_INCOMPATIBLE;
- PERMISSION_DENIED;
- VALIDITY_UNKNOWN;
- NOT_ASSESSED.

AL-335 owns cross-domain version compatibility. AL-207 owns temporal reasoning. AL-330 owns revision lifecycle. AL-339 consumes their results and does not implement duplicate engines.

## 10. Provenance and evidence integrity

For each claim or reconstructed fragment:
- preserve source IDs and exact versions;
- preserve source spans/locations where available;
- preserve derivation chain and transformations;
- preserve who/what asserted, observed, inferred or transformed it;
- preserve confidence/uncertainty exactly as owner-supplied;
- preserve contradictions and dissent;
- distinguish primary evidence from summaries and derived representations;
- distinguish source authority from claim support;
- do not convert citation presence into truth;
- do not discard provenance because a result is concise.

Missing provenance produces a bounded warning/status, not fabricated attribution.

## 11. Knowledge reconstruction contract

### 11.1. Reconstruction prerequisites

Reconstruction is allowed only as a request-scoped derivation when:
- all input candidate refs are canonical or explicitly labelled unadmitted;
- exact versions are pinned;
- source dependencies are preserved;
- missing premises are identified;
- assumptions and scope are explicit;
- contradictory inputs are retained;
- derivation steps are reproducible or individually documented;
- downstream consumer is authorized to receive the result.

### 11.2. Reconstruction outputs

A reconstructed result must include:
- reconstructed claim/procedure/answer fragment;
- ordered source refs and versions;
- dependency graph as a transient projection, not a new persistent graph;
- derivation rule/algorithm refs and versions;
- assumptions and preconditions;
- omitted or unavailable premises;
- uncertainty and conflict set;
- applicability envelope;
- reconstruction status;
- non-claims and known limitations.

### 11.3. Reconstruction statuses

- DIRECT_CANONICAL_RETRIEVAL;
- RECONSTRUCTED_WITH_COMPLETE_DECLARED_DEPENDENCIES;
- RECONSTRUCTED_WITH_GAPS;
- PARTIALLY_RECONSTRUCTED;
- CONTRADICTORY_INPUTS;
- RECONSTRUCTION_NOT_REPRODUCIBLE;
- RECONSTRUCTION_NOT_AUTHORIZED;
- NOT_RECONSTRUCTED.

A reconstruction must never be written back as canonical knowledge by AL-339. Canonical admission belongs to AL-243 and governed evidence/revision owners.

## 12. Ambiguity, abstention and clarification

AL-339 must not force a unique answer when:
- multiple candidates meet the declared plausibility threshold;
- candidate identity depends on missing task context;
- two owner-confirmed sources conflict;
- temporal/version status is unknown;
- permissions are unresolved;
- concept boundaries are unsettled;
- provenance is insufficient for the requested evidence level;
- global coherence conflicts with explicit user constraints.

Permitted outputs:
- return ranked candidates with explicit ranking basis and uncertainty;
- return multiple interpretations separately;
- state the exact missing discriminator;
- request one targeted clarification through the downstream interaction owner;
- abstain from resolution;
- provide a bounded result with limitations where the task allows it.

AL-339 does not itself send user messages or make irreversible choices.

## 13. Ten transient read-only projections

These are request-scoped projections, not persistent entities, SQL tables, registries, caches or shadow stores.

### 13.1. RetrievalRequestProjection
Original request, caller, operation, explicit constraints, task context and downstream consumer.

### 13.2. IntentFrameProjection
Normalized task intent, target type, operation, domain, time/version scope, assumptions and unresolved fields.

### 13.3. CandidateSetProjection
Owner-issued candidates, canonical refs, exact versions, match basis, retrieval receipts and exclusions.

### 13.4. MentionEntityAlignmentProjection
Mentions/aliases mapped to candidate canonical identities with evidence and unresolved alternatives.

### 13.5. ContextEvidenceProjection
Local/global context elements, source type, reliability, temporal scope and relevance to each candidate.

### 13.6. SemanticBoundaryProjection
Same-entity, alias, related-but-distinct, broader/narrower, overlap and concept-conflict findings from canonical owners.

### 13.7. ApplicabilityVersionProjection
Validity interval, version pins, dependency vector, supersession, preconditions, permissions and owner-issued compatibility findings.

### 13.8. ProvenanceIntegrityProjection
Claim/source/derivation refs, source spans, transformations, evidence status, contradictions and missing lineage.

### 13.9. ReconstructionDependencyProjection
Request-scoped ordered derivation steps, source dependencies, assumptions, gaps and reproducibility findings.

### 13.10. RetrievalIntegrityAudit
Final bounded resolution state, candidate alternatives, ambiguity, applicability, provenance gaps, owner routing and read-only assertions.

## 14. Алгоритмы AL339.01–AL339.36

### AL339.01 — Зафиксировать исходный запрос
Получить immutable request/task ref, raw text, caller owner and downstream consumer. Не перезаписывать исходный запрос нормализованной формой.

### AL339.02 — Разрешить область полномочий
Проверить caller, permissions, accessible owners and consumer scope. Недоступность данных не трактовать как отсутствие знания.

### AL339.03 — Построить intent frame
Сформировать request-scoped operation/target/domain/time/version/constraint representation. Не создавать persistent intent entity.

### AL339.04 — Сохранить отрицания и ограничения
Проверить negation, exclusions, units, dates, IDs, version pins and quantifiers. Любое удаление ограничения — audit failure.

### AL339.05 — Выделить упоминания и типы целей
Определить mention spans and target types (entity, concept, claim, procedure, version, event). Не считать каждое имя сущностью без проверки.

### AL339.06 — Потребить candidate retrieval receipts
Получить candidates от canonical retrieval owners, прежде всего AL-023 and relevant domain owners. Не запускать собственный search/index/ranking engine.

### AL339.07 — Проверить canonical identity
Проверить owner-issued ID, type and exact version. Не синтезировать canonical IDs.

### AL339.08 — Разделить candidate generation и resolution
Отметить каждый результат как candidate до подтверждённой disambiguation. Top-ranked не становится автоматически resolved.

### AL339.09 — Проверить alias evidence
Различить owner-confirmed alias, translation/synonym candidate and lexical resemblance. Не добавлять alias в canonical registry.

### AL339.10 — Разрешить lexical and semantic match basis
Сохранить match type and evidence. Semantic similarity не трактовать как identity, entailment or truth.

### AL339.11 — Сопоставить local context
Проверить ближайшие terms, explicit IDs, units, relations and task details. Сохранять источники каждого context feature.

### AL339.12 — Сопоставить global context
Проверить coherence among candidate entities and declared World Model context. Не переписывать canonical relations ради согласованного narrative.

### AL339.13 — Проверить context reliability
Разделить user-explicit, owner-confirmed, reconstructed, inferred, external-unverified, stale and conflicted context.

### AL339.14 — Проверить concept boundaries
Получить canonical type/definition/relations and distinguish alias, synonym, related-but-distinct, broader/narrower and overlap. Неразрешённое направить AL-201/AL-243.

### AL339.15 — Обнаружить ambiguous candidates
Если несколько кандидатов остаются допустимыми, сохранить их все и выставить ambiguity status. Не выбирать произвольно.

### AL339.16 — Проверить temporal applicability
Потребить owner-issued temporal validity and clock semantics, включая AL-207/AL-149. Не выводить актуальность из даты последнего обращения.

### AL339.17 — Проверить version and supersession
Потребить exact version and lifecycle refs от canonical owner/AL-330/AL-335. Историческая версия остаётся исторической, не подменяется latest.

### AL339.18 — Проверить dependency compatibility
Потребить dependency vector and compatibility findings. Не создавать собственный version resolver.

### AL339.19 — Проверить applicability envelope
Сопоставить domain, conditions, assumptions, hardware/software, jurisdiction and risk constraints. Correct identity не означает applicability.

### AL339.20 — Проверить source provenance
Потребить AL-050/AL-074 provenance refs, source spans and derivation chain. Не создавать parallel provenance graph.

### AL339.21 — Разделить source authority и claim support
Проверить, что authority label не подменяет evidence for the exact claim. Citation presence не доказывает truth.

### AL339.22 — Сохранить contradictions and dissent
Сформировать conflict set из несовместимых claims, versions and source interpretations. Не усреднять несовместимые утверждения.

### AL339.23 — Проверить retrieval omissions
Сопоставить declared search scope, filters, exclusions and returned candidates. No match означает только no match within declared scope.

### AL339.24 — Проверить recency/frequency bias
Проверить, не выбрана ли запись только из-за частоты/недавнего обращения. Recency/frequency — signal, not truth or authority.

### AL339.25 — Проверить request-context drift
Сопоставить исходный запрос с нормализованным и расширенным представлением. Любая semantic drift должна быть явной и обоснованной.

### AL339.26 — Разрешить reconstruction inputs
Выбрать только owner-issued canonical refs or explicitly labelled unadmitted candidates. Зафиксировать exact versions and dependency links.

### AL339.27 — Построить reconstruction dependency projection
Упорядочить source fragments and derivation rules in transient projection. Не создавать persistent graph or ledger.

### AL339.28 — Проверить reconstruction completeness
Проверить assumptions, missing premises, conditions, counterexamples and contradictions. Gaps не заполнять правдоподобными выдумками.

### AL339.29 — Проверить reconstruction reproducibility
Проверить наличие derivation rules/version pins and reproducible inputs. If not reproducible, status remains bounded.

### AL339.30 — Проверить reconstructed vs canonical status
Каждый reconstructed output маркировать как derived, not canonical. Canonical admission только через AL-243 and governed owners.

### AL339.31 — Проверить confidence and uncertainty semantics
Потребить owner-issued calibrated uncertainty only when available. Не превращать rank score/LLM confidence в calibrated probability.

### AL339.32 — Выбрать resolution, alternatives or abstention
Сформировать RESOLVED, MULTIPLE_PLAUSIBLE, AMBIGUOUS, NO_MATCH_WITHIN_SCOPE or ABSTAIN result according to declared evidence and policy. Не принуждать к single answer.

### AL339.33 — Определить минимальный clarification discriminator
Если clarification is necessary, назвать только недостающий контекст, который разделяет кандидатов. Само взаимодействие принадлежит downstream interaction owner.

### AL339.34 — Сформировать retrieval evidence packet
Включить original request, intent frame, candidates, versions, context, provenance, applicability, conflicts, reconstruction dependencies and uncertainty.

### AL339.35 — Маршрутизировать gaps canonical owners
Route identity/concept gaps to AL-201/243; memory retrieval to AL-023; provenance to AL-050/074; temporal/version to AL-207/330/335; response construction to AL-274. Не исполнять чужие процедуры.

### AL339.36 — Выпустить deterministic read-only audit
Сформировать bounded audit and verify no persistent write, entity merge, memory mutation, response generation, World Model admission or owner side effect.

## 15. Инварианты INV339-01–INV339-44

1. **INV339-01:** AL-339 is a read-only cross-owner retrieval integrity and routing layer.
2. **INV339-02:** AL-339 creates no canonical memory, entity, concept, claim, relation or World Model object.
3. **INV339-03:** raw request and normalized intent remain separately traceable.
4. **INV339-04:** explicit user constraints, negations, units, dates and version pins are preserved.
5. **INV339-05:** candidate generation is distinct from candidate resolution.
6. **INV339-06:** every resolved identity uses an owner-issued canonical ID.
7. **INV339-07:** a top-ranked candidate alone cannot establish identity.
8. **INV339-08:** semantic similarity is not identity, entailment, authority or truth.
9. **INV339-09:** alias resolution requires canonical owner evidence.
10. **INV339-10:** related-but-distinct concepts remain distinct.
11. **INV339-11:** local and global context evidence remain inspectable and separately attributable.
12. **INV339-12:** global coherence cannot override explicit constraints or canonical evidence.
13. **INV339-13:** inferred/external-unverified context cannot silently satisfy hard identity or permission requirements.
14. **INV339-14:** multiple plausible candidates remain visible.
15. **INV339-15:** ambiguity is not resolved by arbitrary tie-breaking.
16. **INV339-16:** absence of result is bounded to declared search scope.
17. **INV339-17:** retrieval unavailable is not equivalent to no knowledge.
18. **INV339-18:** recency/frequency are not truth or authority.
19. **INV339-19:** exact version pins and supersession status are preserved.
20. **INV339-20:** correct identity does not imply current applicability.
21. **INV339-21:** applicability requires declared conditions/preconditions and owner evidence.
22. **INV339-22:** temporal validity is consumed from canonical temporal owners.
23. **INV339-23:** dependency compatibility is consumed from AL-335/canonical owners.
24. **INV339-24:** provenance remains attached to every claim/fragment used in a reconstruction.
25. **INV339-25:** source authority and claim support are distinct.
26. **INV339-26:** contradictions, dissent and incompatible interpretations are not silently merged.
27. **INV339-27:** query expansion/normalization cannot change user intent without explicit trace.
28. **INV339-28:** context used in resolution must have an explicit source/reliability class.
29. **INV339-29:** reconstructed content is not represented as an original canonical record.
30. **INV339-30:** reconstruction preserves source versions, dependencies and derivation rules.
31. **INV339-31:** missing premises and reconstruction gaps remain visible.
32. **INV339-32:** reconstruction not reproducible is labelled accordingly.
33. **INV339-33:** confidence/rank is not calibrated probability unless calibration is owner-validated.
34. **INV339-34:** unresolved ambiguity may require abstention or targeted clarification.
35. **INV339-35:** AL-023 retains ownership of canonical internal memory retrieval.
36. **INV339-36:** AL-243 retains ownership of canonical World Model admission and entity/relationship governance.
37. **INV339-37:** AL-050/AL-074 retain provenance and persistence ownership.
38. **INV339-38:** AL-201 retains conceptual diagnosis; AL-207/AL-335 retain temporal/version reasoning ownership.
39. **INV339-39:** AL-274 retains final response construction and claim-to-text binding.
40. **INV339-40:** AL-330 retains governed revision/approval/rollback authority.
41. **INV339-41:** AL-339 creates no search index, embedding store, ranking model, entity registry, ontology or SQL ledger.
42. **INV339-42:** no canonical write, memory mutation, entity merge, model update or deployment is permitted.
43. **INV339-43:** identical immutable inputs and owner receipts under the same audit rules yield deterministic findings.
44. **INV339-44:** every retrieval conclusion is bounded by candidate coverage, provenance, context, applicability and validation scope.

## 16. Failure taxonomy

- REQUEST_ANCHOR_MISSING
- CALLER_SCOPE_UNRESOLVED
- PERMISSION_DENIED
- INTENT_FRAME_INCOMPLETE
- CONSTRAINT_DROPPED
- NEGATION_LOST
- TARGET_TYPE_AMBIGUOUS
- CANDIDATE_RECEIPT_MISSING
- CANONICAL_ID_MISSING
- ALIAS_UNCONFIRMED
- CANDIDATE_RESOLUTION_OVERCLAIM
- SEMANTIC_SIMILARITY_AS_IDENTITY
- LOCAL_CONTEXT_CONFLICT
- GLOBAL_CONTEXT_CONFLICT
- CONTEXT_SOURCE_UNKNOWN
- CONTEXT_STALE
- CONCEPT_BOUNDARY_UNRESOLVED
- AMBIGUITY_SUPPRESSED
- SEARCH_SCOPE_INCOMPLETE
- SEARCH_UNAVAILABLE
- TEMPORAL_VALIDITY_UNKNOWN
- VERSION_PIN_MISSING
- SUPERSESSION_UNRESOLVED
- DEPENDENCY_INCOMPATIBLE
- APPLICABILITY_ENVELOPE_MISSING
- PRECONDITION_UNMET
- PROVENANCE_MISSING
- SOURCE_AUTHORITY_OVERCLAIM
- CLAIM_SUPPORT_MISSING
- CONTRADICTION_SUPPRESSED
- QUERY_CONTEXT_DRIFT
- RECONSTRUCTION_DEPENDENCY_MISSING
- RECONSTRUCTION_GAP_HIDDEN
- RECONSTRUCTION_NOT_REPRODUCIBLE
- RECONSTRUCTION_MISREPRESENTED_AS_CANONICAL
- UNCERTAINTY_UNCALIBRATED
- CLARIFICATION_DISCRIMINATOR_MISSING
- OWNER_BOUNDARY_VIOLATION
- PERSISTENT_SIDE_EFFECT_ATTEMPT

Severity: BLOCKING, MAJOR, MINOR, INFORMATIONAL. Severity describes retrieval integrity, not the intelligence of the system.

## 17. Metrics

All metrics must declare task/domain, candidate source, owner, version, search scope, context class, evaluation set, denominator and uncertainty.

- candidate recall within declared search scope;
- canonical identity precision/recall on adjudicated examples;
- alias resolution precision;
- ambiguity preservation rate;
- false unique-resolution rate;
- false merge rate for related-but-distinct concepts;
- context feature provenance coverage;
- local/global context conflict detection rate;
- stale/superseded candidate rejection rate;
- applicability-envelope verification coverage;
- source provenance completeness;
- claim-level source support coverage;
- reconstruction dependency completeness;
- reconstruction reproducibility rate;
- unsupported premise insertion rate;
- abstention precision and unnecessary abstention rate;
- clarification sufficiency rate;
- query intent drift rate;
- owner routing accuracy;
- read-only/no-side-effect compliance.

No single retrieval score may replace dimension-level reporting. High recall must not conceal false entity merges or unsupported resolution.

## 18. EXP-251 validation plan

EXP-251 contains 84 scenarios T251-001–T251-084:
- raw request preservation, negation, constraints and intent frame;
- ambiguous names, aliases, transliterations and same-label distinct entities;
- lexical, semantic and relational candidate generation vs resolution;
- local/global context coherence and conflict;
- user-explicit vs inferred/stale/external context;
- concept boundaries and related-but-distinct terms;
- exact IDs, versions, supersession and temporal applicability;
- dependency compatibility and applicability envelopes;
- provenance gaps, source authority vs claim support;
- missing, unavailable and incomplete search scope;
- recency/frequency bias and context drift;
- multi-fragment reconstruction, missing premises and reproducibility;
- uncertainty calibration, abstention and clarification;
- canonical owner routing and prohibited side effects.

All scenarios are NOT_STARTED. No implementation or test execution is claimed.

## 19. Implementation maturity and limitations

- L1: architecture specification, Research 38 and EXP-251 documented.
- L2: NOT_IMPLEMENTED. No search engine, ranking model, embedding index, entity linker, query expansion engine, memory store or reconstruction executor is claimed.
- L3: NOT_INDEPENDENTLY_VALIDATED.
- L4: NOT_REACHED.

Future implementation must be a read-only adapter over canonical owner APIs. Before implementation, confirm AL-023 retrieval receipts, AL-243 canonical identity/World Model refs, AL-050/074 provenance, AL-207 temporal applicability, AL-335 version compatibility and AL-274 downstream packet contract. Missing interfaces are explicit integration gaps, never permission to create shadow systems.

No API/schema inspection, runtime inspection, SQL inspection, fixtures, tests, benchmarks, independent validation or GitHub Actions/CI execution is claimed.

## 20. Integration route

1. Caller supplies an immutable task/query ref and explicit constraints.
2. AL-339 creates a transient intent frame without replacing the original request.
3. AL-023 and relevant canonical owners supply candidates and retrieval receipts.
4. AL-243 confirms canonical World Model identities and relations; unadmitted items remain unadmitted.
5. AL-201 supplies concept diagnosis/repair hypotheses where relevant.
6. AL-050/AL-074 supply provenance and canonical version refs.
7. AL-149/AL-207 supply event/time identity and temporal validity.
8. AL-330/AL-335 supply revision and version-compatibility findings.
9. AL-333 supplies event assertion semantics where retrieved objects describe events, plans or outcomes.
10. AL-338 supplies retention/interference/transfer boundaries when relevant.
11. AL-339 validates identity, context, applicability, provenance, ambiguity and reconstruction integrity.
12. AL-274 consumes the bounded retrieval evidence packet for response construction and claim-to-text binding.
13. Any canonical change or admission is routed through its owner and governance process, never performed by AL-339.

**Итог:** AL-339 учит единый разум не просто находить похожую информацию, а проверять, что именно найдено, к чему относится, откуда происходит, в какой версии действительно, при каких условиях применимо и насколько надёжно восстановлено. Если доказательств недостаточно, разум сохраняет неоднозначность вместо выдуманной определённости.
