# 34-R0. Инвентаризация опор исследовательского синтеза (без кода)

**Статус:** R0 документ 33 §3 и §3.1. Код не писался и не менялся.
**Дата сверки:** 14.11.2026, рабочая копия `main` (дорожка b, solo-конвейер `rita-ai-engineer`).
**Метод:** пройден фактический код и DDL, а не только тексты документов: `Rita/kb/*.sql` и
`Rita/kb/world/**`, классы `Rita/brain/**`, порты `Rita/brain/ports/**`, контракты `Rita/contracts/**`,
инструменты `Rita/tools/**`, тесты `Rita/tests/**`. Сверивались модули Ф5–Ф8 на момент R0.

**Вывод в одну строку:** у Риты уже есть всё сырьё (источники, кандидаты, сомнения, свидетельства,
классы, решения, лаборатория), но нет ни одного носителя самих логических сущностей исследовательского
контура (пробел, утверждение, доказательный пакет, кандидатная модель, вариант, случай улучшения).
Поэтому R1 не строит параллельную базу, а **достраивает недостающие поля и таблицы над существующей
структурой** и переносит лестницу состояний E0–E7 в данные.

---

## 1. Сводная карта (сущность → опора → вердикт)

| Логическая сущность | Есть в main | Вердикт R1 |
| --- | --- | --- |
| ResearchGap | `rita_conscious_recipe`, `rita_subgoal`, `rita_doubt`, `rita_error`, `RitaSeek`, `rita_book_ingest_source`, `rita_order` (`seek.*`) | **Дополнить**: новый носитель паспорта пробела в `kb/99-research.sql`; поиск уже есть |
| Claim | `rita_fact`, `rita_relation`, `rita_know_statement`, `rita_know_prop`, `rita_design_var`, `rita_measure`, `rita_law` | **Дополнить** отдельной таблицей утверждений исследования; при допуске — импорт в существующие таблицы |
| Evidence | `rita_evidence`, `rita_evidence_event`, `rita_source_trust`, `rita_error`; `rita_knowledge_source`, `rita_know_source`, `rita_book_ingest_*`; `RitaCandidateStore` (SQLite); `rita_source_trust` | **Переиспользовать** доверие источника и изолированный склад кандидатов; **добавить** связь «утверждение ↔ свидетельство» и граф независимости |
| EntityModel | `RitaWorldClass` (proto), `rita_concept`, `rita_relation`, `rita_essence`, `rita_class_slot`, `rita_entity_layer`, `rita_proto_*`; статусы в `rita_evidence`/`rita_design_rule`/`rh_journal` | **Дополнить**: носитель кандидатной модели в исследовательском хранилище; допущенное уходит в `rita_concept`/`rita_relation` |
| Состояния E0–E7 | `rita_evidence.status`, `rita_design_rule.status`, `rh_journal.state`, `rita_conscious_candidate.state`, `rita_doubt.status`, `rita_error.status` | **Создать** жизненный цикл как данные (порядок + журнал переходов); **не переименовывать** чужие статусы |
| DesignCandidate | `rita_design_*` (чертёжная область!), `rita_proto_*`, `RitaSuperposition`/`RitaProtoJournal` (план), `RitaParetoSet` (план), `cad-pareto-panel.mjs` (план), `rita_decision_criterion` | **Создать** дерево вариантов под **другим** префиксом (не `rita_design_*`); карточка варианта |
| ImprovementCase | `rita_error`, `rita_learned_log`, `rita_doubt`, `rita_decision_log`, `tests/quarantine.json` | **Создать** append-only журнал улучшений; baseline/challenger, holdout, откат |

---

## 2. Разбор по сущностям

### 2.1. ResearchGap (пробел знания вместо выдумки)

**Требует документ** (30 §4.1, 90): предмет, контекст задачи, недостающие утверждения, последствия
незнания, требуемая точность, ограничения времени и стоимости, критерии завершения; причина открытия
(нет класса, свойства конфликтуют, решатель вернул `unsupported`/`out_of_domain`, просьба человека).

**Фактические опоры.**
- `Rita/brain/language/understanding/RitaKnow.php` и `Rita/brain/knowledge/**` — разбор прочитанного.
- Поиск вместо «не знаю» — документ 70, `Rita/tools/seek.php`, ступень работает частично (E-48…E-52).
  Обороты извлечения и остановка поиска — строки `rita_order` (`seek.pattern`, `seek.stop`,
  `seek.deverbal`, `seek.rel_alias`) в `Rita/kb/99-brain-seek.sql`.
- Тупики и подцели: `rita_subgoal` (`impasse.kind`, `subject_ref`, `strategy`, `state`, `attempts`,
  `outcome`) и стратегии `subgoal.strategy` в `Rita/kb/99-conscious-v2.sql`; классы
  `brain/core/conscious/RitaImpasseResolver.php`.
- Проверенный путь-рецепт: `rita_conscious_recipe` (signature, chain, target, verified, state).
- Задания Луне из журнала поиска: `Rita/tools/seek.php --askeval --gaps=…`.
- Книжный «вопрос вместо знания»: `rita_book_ingest_source`, `rita_book_ingest_candidate`, вопросы —
  `Rita/brain/learning/RitaBookIngest.php` (`questions`, `answerQuestion`, `deferQuestion`).
- Сомнение как результат нестыковки: `rita_doubt` (99-brain-doubt.sql).

**Чего не хватает.** Нет носителя **паспорта пробела**: `missing_claims[]`, `risk_level`,
`required_precision`, `budget`, `acceptance_criteria[]`, `created_from` — ничего этого нет ни в одной
таблице. `rita_subgoal` живёт в локальной памяти сеанса (сознание 2.0) и не является постоянной
исследовательской записью; `rita_book_ingest_*` привязан к книге, а не к предметной нужде.

**Решение R1.** Таблица `rita_research_gap` в `kb/99-research.sql` (поля контракта `research-gap/1` из
док. 33 §5.1) + индекс `(state, subject)`. `created_from` ссылается на существующий источник (`rita_doubt`
id, `rita_error` id, `rita_subgoal`, реплику, `rita_conscious_candidate`). Причины открытия — строки
данных, не код.

**Окончательное имя модуля.** `Rita/brain/knowledge/research/RitaResearchIntake.php`; порт
`Rita/brain/ports/ResearchPort.php`; контракт `Rita/contracts/research-gap.json`.

**Риски дублей.** Не заводить вторую базу кандидатов: `RitaCandidateStore` уже изолирована и по контракту
79-CANDIDATE-STORE-CONTRACT всегда отказывает в переносе (L-240m). Не смешивать паспорт пробела с
`rita_subgoal` (сеанс) и `rita_doubt` (сомнение владельцу) — это разные роли, ссылки, а не слияние.

### 2.2. Claim (атомарное утверждение)

**Требует документ** (30 §5): стабильный `claim_id`; субъект, предикат, значение и объект/единица; тип
(идентичность, геометрия, материал, закон, диапазон, интерфейс, поведение, безопасность); условия
истинности и область применимости; дата и ревизия; статус проверки; ссылки на источники и испытания;
поддерживающие и опровергающие свидетельства; допущения и открытые вопросы.

**Фактические опоры.**
- Картина мира уже хранит атомарные утверждения: `rita_relation` (subject, rel, object), `rita_essence`
  (понятие, суть), `rita_concept`, `rita_measure` (число как дробь num/den с единицей), `rita_law`,
  `rita_class_slot`, `rita_entity_layer` (слой масштаба).
- Медийные факты: `rita_fact` (subject, predicate, object, src) и `rita_entity` в `kb/20-knowledge-schema.sql`
  и `kb/30-reason-schema.sql`.
- Заявления из прочитанного: `rita_know_statement`, `rita_know_prop`, `rita_know_link` (`kb/99-know.sql`).
- Инженерные величины: `rita_design_var`/`rita_design_limit` (`kb/99-design-00-schema.sql`), `rita_spec_cue`
  (`kb/99-eng-spec.sql`).
- Вес-свидетельство на строку: `rita_evidence` / `rita_evidence_event` с адресом строки в формате следа
  (`rita_relation:…|is_a|…`), `kb/99-brain-evidence.sql`.

**Чего не хватает.** Нет утверждения как **самостоятельной единицы исследования**: у существующих строк нет
стабильного `claim_id` с поддержкой/опровержением **по утверждению** (сейчас свидетельство вешается на
адрес готовой строки картины мира), нет полей «условия истинности», «область применимости», «допущения»,
«открытые вопросы», нет ревизии утверждения.

**Решение R1.** `rita_research_claim` (+ `rita_research_claim_evidence`) в `kb/99-research.sql`, индекс
`(subject, status)`. Разделять два мира явно: **исследовательские утверждения** живут в research-хранилище;
**квалифицированные** импортируются в `rita_relation`/`rita_measure`/`rita_essence` транзакционно, через
`RitaLearned` и `world-check --strict-new` (док. 30 §10). Происхождение — из `rita_knowledge_source` /
`RitaCandidateStore`.

**Окончательное имя модуля.** `Rita/brain/knowledge/research/RitaClaimGraph.php`.

**Риски дублей.** Три «хранилища фактов» уже есть (`rita_fact`, `rita_relation`, `rita_know_statement`) —
четвёртого быть не должно. Research-утверждения — временный контур; не писать в них напрямую из речи.

### 2.3. Evidence (свидетельство и происхождение)

**Требует документ** (30 §5–6): источник и точный локатор (URL, DOI, стандарт, страница, раздел, версия);
автор/организация, дата публикации и получения; тип источника; независимость от других; извлечённый
фрагмент или контрольная сумма; лицензия и разрешённость хранения; связь с утверждениями; применимость.
Отдельно — граф происхождения (`source_dependencies`) и независимость. Ответ нейросети — свидетельство,
что модель предложила утверждение, но не доказательство утверждения. Приоритет источников (6.1), экономика
поиска (6.5), безопасность приёма (6.4), маркировка `MODEL_PROPOSAL` (6.3).

**Фактические опоры.**
- Доверие источнику: `rita_source_trust` (`source`, `agree`, `disagree`, `trust`) — **переиспользуется
  напрямую**; читается `Rita/brain/knowledge/weights/RitaEvidence.php`.
- Вес-свидетельство строки: `rita_evidence` (`support`, `refute`, `sources`, `weight`, `status`),
  `rita_evidence_event` (addr, source, ref, kind, sign, share) — учёт уже детерминированный и повторяемый.
- Журнал ошибок: `rita_error` (at, kind, source, ref, input, expected, got, trace, status).
- Источник выученного с подтверждением человека: `rita_knowledge_source` (`kb/00-schema.sql`) —
  `kind`, `name`, `source_name`, `title`, `url`, `quote`, `author`, `at`; интерфейс
  `Rita/js/rita-research.mjs` (порядок загрузки Википедии, `rita.answer` с `source`).
- Источник знания из сеанса: `rita_know_source` (`kb/99-know.sql`), статус `session`/`confirmed` (П-246).
- Книги: `rita_shelf`, `rita_design_rule` (с цитатой, `book.promote`: 1 книга — `hypothesis`, 2 — `stage`,
  3 — кандидат в `law`); `Rita/brain/learning/RitaBookIngest.php` и таблицы `rita_book_ingest_source`
  (`source`, `final_source`, `book`, `author`, `format`, `assess`, `know`, `status`, `metadata`),
  `rita_book_ingest_sentence`, `rita_book_ingest_candidate` (quote, position, assertion, relation,
  classification, parse_score, status).
- Изолированный склад кандидатов: `Rita/brain/knowledge/RitaCandidateStore.php` — SQLite с таблицами
  `candidate` (source_json: url/finalUrl/title/author/format/extractionVersion; fingerprint sha256; quote;
  chapter_page; position_json; entities_json; relations_json; scope; sorting_rule; status; basis_refs_json),
  `candidate_decision`, `candidate_journal`. Контракт — док. 79-CANDIDATE-STORE-CONTRACT.
- Браузер источников: `Rita/js/rita-source-browser.mjs` (`crawl`, `planTopic`, `downloadBook`,
  `createSovietLibrary`) — пока не соединён с чтением (док. 79-SOURCE-BROWSER, L-223/L-225).

**Чего не хватает.** 1) Нет связи «свидетельство ↔ **утверждение**»: `rita_evidence_event.addr` указывает
на адрес строки картины мира, а не на `claim_id`. 2) Нет графа независимости источников
(`source_dependencies`): «пять сайтов, перепечатавших один каталог» не отличаются от пяти независимых.
3) Нет лицензии/разрешённости хранения, `retrieved_at`, `integrity_hash` документа, `quarantine_status` —
   это есть лишь частично в `RitaCandidateStore` (fingerprint цитаты, а не документа). 4) Нет единой
   маркировки `MODEL_PROPOSAL` для Алисы, Luna и прочих моделей (док. 26 — предложения Алисы).

**Решение R1.** Переиспользовать `rita_source_trust` (доверие) и `RitaCandidateStore` (сырьё, цитата,
позиция, изоляция). Добавить `rita_research_evidence` (локатор, тип, `retrieved_at`, `integrity_hash`,
`license_status`, `quarantine_status`, `source_id`) + `rita_research_source_link` (`source_a`, `source_b`,
`kind`: цитирует/общий первоисточник/совпадающая ошибка) для `source_dependencies`; `rita_research_claim_evidence`
связывает свидетельство с `claim_id` и знаком. Маркировка внешних моделей — поле `origin_kind`
(`model_proposal`) в evidence-таблице + адаптер `RitaModelAdapter`, ответы — только в research-хранилище
(док. 30 §6.3: запрет прямой записи в kb).

**Окончательные имена модулей.** `Rita/brain/knowledge/research/RitaSourceGateway.php` (безопасный приём,
карантин, лимиты, `MODEL_PROPOSAL`-маркировка) и `RitaEvidenceEvaluator.php` (полнота, независимость,
качество). Порт `ResearchPort`; контракт `research-evidence.json`.

**Риски дублей.** Пять «источниковых» сущностей уже есть: `rita_knowledge_source`, `rita_know_source`,
`rita_book_ingest_source`, `rita_shelf`/`rita_design_rule`, `RitaCandidateStore`. Шестую не создавать без
моста происхождения. Не смешивать `Evidence` исследовательского контура с `rita_evidence` (вес строки
картины мира) — разные смыслы одного слова; их ясно разводить в именах (`rita_research_evidence`).

### 2.4. EntityModel (кандидатная модель сущности)

**Требует документ** (30 §7–8, 14 пунктов): каноническое имя и идентификаторы; определение и отличие;
таксономия; свойства с типами/единицами/диапазонами; структурные отношения и состав; входные/выходные
порты; физические и математические законы; поведенческие правила; условия применимости; противопоказания
и режимы отказа; неизвестные параметры; доказательная карта; план проверки; версия схемы и происхождение.
Условия допуска нового базового класса (30 §8): подстановка Лисков, запрет множественного наследования,
неизменяемость и ревизии (`supersedes`, diff).

**Фактические опоры.**
- Класс картины мира как объект: `Rita/brain/reasoning/proto/RitaWorldClass.php` (разворот слотов вверх по
  `is_a`, `polarity '-'`, функциональная роль `FuncRole`, эволюционная дистанция); `RitaSlotAligner.php`,
  `RitaSuperposition.php`, `RitaSlotBinder.php`, `RitaProtoMutator.php` — выравнивание, связывание, мутация.
- Слоты класса: `rita_class_slot` (`kb/80-brain-schema.sql`), виды слотов `rita_proto_slot_kind`,
  операторы `rita_proto_op`, нормы `rita_proto_weight` (`kb/99-proto-ops.sql`).
- Понятия и связи: `rita_concept`, `rita_relation`, `rita_essence`, `rita_branch` (машинные правила).
- Слои масштаба: `rita_scale`, `rita_entity_layer` (`kb/99-brain-scale.sql`).
- Кандидаты-гипотезы: `rita_mask_hypothesis` (`kb/99-brain-vector.sql`), инбокс гипотез
  `Rita/docs/65-HYPOTHESES-INBOX.md`, модуль гипотез `Rita/brain/reasoning/RitaHypothesis.php`
  (`rh_*` временная память, `rh_journal` append-only, состояния `HYPOTHESIS`/`REJECTED`).
- Статусы: `rita_evidence.status` (candidate/confirmed/doubtful/rejected), `rita_design_rule.status`
  (hypothesis/stage/law), `rita_know_source.status` (session/confirmed), `rh_journal.category`
  (accepted/no-algorithm/contradiction/…).
- Ворота готовности данных (план): `RitaProtoReadiness`, `RitaProtoJournal` — ещё **не созданы** (f5-1-4).

**Чего не хватает.** Нет носителя **кандидатной модели** с 14 разделами паспорта: `applicability`,
`failure_modes[]`, `unknowns[]`, `evidence_refs[]`, `validation_plan[]`, `definition`, `taxonomy`,
`revision`/`supersedes`, `schema_version`. Существующие таблицы — либо готовые строки картины мира
(постоянный контур), либо сеансовые гипотезы (`rh_*`, `rita_mask_hypothesis`), либо слоты для синтеза.

**Решение R1.** `rita_research_model` (паспорт) + `rita_research_model_relation`, `rita_research_model_port`
в `kb/99-research.sql`. Квалифицированная модель при допуске раскладывается на готовую структуру:
`rita_concept`, `rita_relation`, `rita_essence`, `rita_class_slot`, `rita_measure`. Ревизии —
поле `supersedes` + append-only история; старые проекты держат ссылку на прежнюю ревизию (30 §8.2).

**Окончательные имена модулей.** `Rita/brain/knowledge/research/RitaEntityModelBuilder.php` и
`RitaEntityQualification.php` (формальные ворота допуска, проверка Лисков и конфликта инвариантов).

**Риски дублей.** Имя `rita_entity` **занято** (`kb/20-knowledge-schema.sql` и `kb/30-reason-schema.sql`:
люди/произведения/места) и `rita_know_entity` (имена и экземпляры) — модель сущности нельзя класть туда.
Не перегружать `rita_concept`/`rita_relation` кандидатными моделями.

### 2.5. Состояния E0–E7 (жизненный цикл)

**Требует документ** (30 §4): E0_DISCOVERED, E1_COLLECTING, E2_CANDIDATE, E3_HYPOTHESIS, E4_VALIDATED,
E5_QUALIFIED, E6_SUSPENDED, E7_RETIRED. Переходы только по критериям и подтверждающим записям; переходы
назад разрешены; история не переписывается (append-only); E5_QUALIFIED — только человек/уполномоченный
процесс (33 §3.1).

**Фактические опоры (разрозненные словари состояний).**

| Таблица | Поле | Значения |
| --- | --- | --- |
| `rita_evidence` | `status` | candidate / confirmed / doubtful / rejected |
| `rita_design_rule` | `status` | hypothesis / stage / law (закрепление по числу книг) |
| `rita_know_source` | `status` | session / confirmed |
| `rita_book_ingest_source`/`_candidate` | `status` | строки книги |
| `rh_journal` | `state`, `category` | HYPOTHESIS/REJECTED; accepted/no-algorithm/contradiction |
| `rita_conscious_candidate` | `state` | локальный кандидат сеанса |
| `rita_doubt` | `status`, `action` | open/decided; kept/moved/quarantined/changed/asked |
| `rita_error` | `status` | open / fixed / wontfix |
| `rita_gw_item`, `rita_subgoal` | `state` | open |
| `rita_authority_rule` | `level` | A0…A4 |

**Чего не хватает.** Единой упорядоченной лестницы E0–E7 нет. Есть **шесть независимых словарей статусов**,
никак не связанных с исследовательским циклом. Нет журнала переходов (кто/когда/на каком основании) и нет
данных о критериях перехода.

**Решение R1.** Не переименовывать и не ломать существующие статусы (это чужой код и чужие тесты). Ввести
`state` в `rita_research_model`/`rita_research_gap` и **append-only** `rita_research_transition`
(`entity_ref`, `from_state`, `to_state`, `grounds`, `actor`, `at`). Соответствие E-состояний существующим
статусам — строки data-таблицы (например `rita_order.tbl='research.state.map'`), по закону «слова в SQL».
`E5_QUALIFIED` ставится только через `RitaDecisionAuthority` уровня не ниже A3 и подтверждение человека.

**Риски дублей.** Множественность статусов — главный источник путаницы. Не вводить ещё один словарь
статусов там, где уже есть осмысленный; E-лестница — **отдельный** жизненный цикл исследовательской
модели, а не замена `rita_evidence.status` или `rita_design_rule.status`.

### 2.6. DesignCandidate (вариант проекта)

**Требует документ** (31 §6, §10): карточка варианта (id/ветвь, принцип, состав, 3D/ревизия, входные
условия, предпосылки, параметры+единицы, результаты решателей и лаборатории, столкновения/предупреждения,
производственные ограничения, стоимость+метод+неопределённость, происхождение каждого компонента и
параметра, статус достоверности, diff от родителя, открытые вопросы). Уровни: DesignProblem, DesignSpace,
DesignCandidate, Branch, BranchParent, Operation, Metric, ConstraintResult, ExperimentLink, Decision,
Release. Дерево ветвей неизменяемо, перекомпоновка создаёт **дочернюю** ветвь + анализ влияния (31 §7).

**Фактические опоры.**
- **Внимание:** `rita_design_*` **уже занято** чертёжной областью — `kb/99-design-00-schema.sql` и
  `kb/99-draw-links-dl1-1.sql`: `rita_design_domain`, `_var`, `_calc`, `_limit`, `_child`, `_emit`,
  `_probe`, `_norm`. Это переменные, кальки и пределы RCL/CAD, а не варианты проекта.
- `rita_branch` (`kb/80-brain-schema.sql`) — **машинная** таблица ветвлений мышления (`tbl/version/n/cond/
  next`), не дерево вариантов.
- Суперпозиция: `rita_proto_*`, `RitaSuperposition`/`RitaProtoMutator`/`RitaSlotBinder` (фактически есть);
  `RitaProtoJournal` (журнал прототипов, 4-осевая оценка) — план f5-1-4; `RitaProtoReadiness` — план.
- Отбор вариантов: `RitaParetoSet` — **план** (док. 11 модуль 62, `competences/engineering/repair/`);
  `cad-pareto-panel.mjs` — план (Ф7-L3).
- Критерии и режимы: `rita_decision_criterion` и `rita_mode` (`decision.pareto`, `decision.max_rounds`,
  `decision.default_safety_factor`) в `kb/77-decisions.sql`; контракт `quality.comparison.json`.
- Спека и порты: `rita_spec_*` (`kb/99-eng-spec.sql`), `rita_eng_func`/`rita_eng_principle`/`rita_eng_port`
  (`kb/99-eng-synthesis.sql` — **план**), порт `eng.synth` — **план**.

**Чего не хватает.** Нет дерева вариантов: неизменяемых ветвей, ссылок родитель→потомок, операций
перекомпоновки, метрик, результатов ограничений, связи с опытами лаборатории, ревизии выпуска.

**Решение R1. Создать под другим префиксом** (не `rita_design_*` из-за коллизии): `rita_variant_problem`,
`rita_variant_space`, `rita_variant`, `rita_variant_branch`, `rita_variant_parent`, `rita_variant_operation`,
`rita_variant_metric`, `rita_variant_constraint`, `rita_variant_experiment`, `rita_variant_decision`,
`rita_variant_release` (в `kb/99-eng-synthesis.sql` или отдельном файле). Дерево ветвей **расширяет**
`RitaProtoJournal` (f5-1-4), а не дублирует его.

**Окончательные имена модулей.** `Rita/brain/competences/engineering/synthesis/RitaDesignExplorer.php`,
`RitaBranchStore.php`, `RitaRecombination.php`, `RitaImpactAnalyzer.php`. Порт `eng.synth`; контракт
`eng-synth.json`; тест `tests/rita-port-layout.test.mjs` (и `rita-func-synth.test.mjs` для функций).

**Риски дублей (высокий).** Три пересечения: (1) имена `rita_design_candidate`/`_branch`/`_metric`/
`_decision`/`_release` из док. 31 конфликтуют с занятым префиксом `rita_design_*`; (2) `rita_branch` —
машинная таблица, дерево вариантов нельзя звать так же; (3) `RitaParetoSet` (план дорожки) и
`cad-pareto-panel.mjs` (план дорожки e) — согласовать, что `RitaDesignExplorer` **вызывает** Парето-отбор,
а не строит второй. Дерево вариантов расширяет `RitaProtoJournal`, не заменяет.

### 2.7. ImprovementCase (случай улучшения)

**Требует документ** (32 §10, §3, §8): ID и дата; наблюдаемый дефект; минимальный воспроизводитель;
затронутые слои; baseline; гипотезы причин; варианты улучшения; план тестов; результаты до и после;
принятое решение; ограничения и побочные эффекты; ответственный и статус; ссылки на коммиты и ветви.
Журнал append-only; неудачный вариант остаётся частью истории. Решения: KEEP_BASELINE и др.

**Фактические опоры.**
- Журнал ошибок: `rita_error` (at, kind, source, ref, input, expected, got, trace, status) — готовый
  воспроизводитель «вход → ожидание → факт».
- Журнал ворот: `rita_learned_log` (`kb/99-brain-learned.sql`).
- Сомнения: `rita_doubt`.
- Журнал решений: `rita_decision_log` (session_id, seq, project_id, level, action, decision_point, chosen,
  rejected, grounds, assumptions, invalidation, risk, created_at, superseded_by) — **сеансовый, локальный**
  (99-conscious-v2.sql, сознание 2.0). Док. 28 §1 предлагал в той же таблице ещё `council_verdict_json`
  и автоинкремент `id`; фактическая схема иная (составной ключ `session_id, seq`; поля `action`;
  `council_verdict` пока нет).
- Карантин тестов и групповая разборка: `Rita/tests/quarantine.json`, `Rita/tools/test-run.mjs --groups`.
- Калибровка надёжности: `rita_self_calibration` (`kb/99-conscious-v2.sql`).

**Чего не хватает.** Нет пары **baseline/challenger** с одинаковым набором входов и версиями; нет
результатов «до/после» на holdout, среднего/разброса/худших случаев; нет `reproducer` как поля, `rollback_ref`,
побочных эффектов, ответственного/статуса; нет append-only истории улучшений.

**Решение R1.** `rita_improvement_case` (ID, дата, дефект, `reproducer_ref` → `rita_error`/`rita_doubt`,
слои, `baseline`, гипотезы причин, варианты, план тестов, `decision`, `rollback_ref`, побочные эффекты,
owner, status) + `rita_improvement_run` (case_id, candidate_kind baseline|challenger, dataset, seed,
metrics_json, veredict). Append-only (`REPLACE INTO` запрещён для истории; только `INSERT`). Решение —
через существующий `RitaDecisionAuthority` (A0–A4) с записью в журнал.

**Окончательное имя модуля.** `Rita/brain/knowledge/research/RitaImprovementLoop.php` (или
`competences/engineering/`), порт `ResearchPort`/`eng.council`; контракт `research-improvement.json`.

**Риски дублей.** `rita_decision_log` — **сеансовый и локальный**; ImprovementCase — **постоянная** история
исследования. Не перегружать сеансовый журнал; отдельная таблица. `rita_error` не удалять и не заменять —
ссылаться на него как на воспроизводитель.

---

## 3. Окончательные имена модулей, портов, контрактов и данных

Ниже — то, что закрепляется за дорожкой b (инженерное ТЗ, синтез, внутренний совет). Звёздочкой (*)
отмечено уже существующее в main.

**Порты** (`Rita/brain/ports/`, контракты `Rita/contracts/`):
- `eng.spec` → `EngSpecPort.php`* + `eng-spec.json`* (v3)
- `eng.synth` → `EngSynthPort.php` (создать) + `eng-synth.json` (создать)
- `eng.council` → `EngCouncilPort.php` (создать) + `eng-council.json` (создать)
- `research.intake` / `research.evidence` / `research.model` → `ResearchPort.php` (создать) +
  `research-gap.json`, `research-evidence.json`, `research-model.json` (создать)

**Навыки** (`Rita/brain/competences/engineering/`):
- `spec/`: `RitaSpec.php`*, `RitaSpecCheck.php`*
- `synthesis/`: `RitaFuncTree.php`, `RitaPrincipleMatcher.php`, `RitaPortGraph.php`, `RitaLayoutSeed.php`,
  `RitaDesignExplorer.php`, `RitaBranchStore.php`, `RitaRecombination.php`, `RitaImpactAnalyzer.php`
  (создать)
- `council/`: `RitaInnerCouncil.php` (создать; 4 роли: `inventor`, `analyst`, `technologist`, `safety`;
  вето и протокол компромисса, док. 24 §7 и 28)

**Ядро сознания** (`Rita/brain/core/conscious/`):
- `RitaDecisionAuthority.php`* (A0–A4, `rita_decision_log`, триггеры пересмотра)
- `RitaSelfModel.php`* (калибровка надёжности по областям)

**Исследовательский контур** (`Rita/brain/knowledge/research/`, создать):
- `RitaResearchIntake.php`, `RitaSourceGateway.php`, `RitaModelAdapter.php`, `RitaClaimGraph.php`,
  `RitaEvidenceEvaluator.php`, `RitaEntityModelBuilder.php`, `RitaEntityQualification.php`,
  `RitaImprovementLoop.php`

**Данные** (`Rita/kb/`):
- `99-eng-spec.sql`* (`rita_spec_bound`, `rita_spec_cue`, `rita_env_requirement`, `rita_spec_check`,
  `rita_spec_ask`; среды — `rita_exec_env`/`rita_exec_param` из `kb/99-brain-dynamics.sql`)
- `99-eng-synthesis.sql` (создать: `rita_eng_func`, `rita_eng_principle`, `rita_eng_port`,
  `rita_repair_topology` — док. 10 §1.2; варианты — см. §2.6)
- `99-decision.sql` (создать: критерии и режимы решений, если выносим из `77-decisions.sql`;
  `77-decisions.sql` не трогать)
- `99-research.sql` (создать: gap, claim, claim_evidence, evidence, source_link, model, transition,
  improvement)

**Тесты** (`Rita/tests/`):
- `rita-eng-spec.test.mjs`* (есть), `rita-func-synth.test.mjs`, `rita-port-layout.test.mjs`,
  `rita-decision-authority.test.mjs`, `rita-research-*.test.mjs` (создать)

---

## 4. Риски дублей (сводно)

1. **Имя `rita_design_*` занято** чертёжной областью (`99-design-00-schema.sql`, `99-draw-links-dl1-1.sql`).
   Дерево вариантов док. 31 нельзя класть под этот префикс — брать `rita_variant_*`.
2. **`rita_branch`** — машинная таблица ветвлений мышления. Ветвь варианта — другое.
3. **`rita_entity`/`rita_know_entity`** уже заняты (медиа и имена). Кандидатная модель — в research-хранилище.
4. **Три+ хранилища источников** (`rita_knowledge_source`, `rita_know_source`, `rita_book_ingest_source`,
   `rita_shelf`, `RitaCandidateStore`). Новое свидетельство — с явным мостом происхождения, без шестой базы.
5. **Два смысла слова «evidence»**: `rita_evidence` (вес строки картины мира) и свидетельство исследования.
   Разводить именами (`rita_research_evidence`).
6. **`rita_decision_log` сеансовый и локальный**, а ImprovementCase — постоянный. Не смешивать.
7. **Шесть независимых словарей статусов** — не переименовывать чужие; E-лестница отдельная.

---

## 5. Что R0 не делает и что дальше

**R0 не меняет код и DDL.** Ни одна таблица не создана, ни один файл кода не тронут. Документ 33 §3.1
требует: переиспользовать существующее, создать только недостающее, миграции вперёд/назад, тест
SQLite/MySQL, ADR. Это работа R1.

**Порядок R1 (по документу 33 §2):**
1. Контракты и происхождение: схемы ResearchGap, Claim, Evidence, EntityModel, состояния E0–E7
   (`research-gap.json`, `research-evidence.json`, `research-model.json`, `rita_research_*`,
   `rita_research_transition`), валидатор и отрицательные тесты; импорт неизвестного запрещён.
2. Вертикальный срез (33 §10): одна сущность → один исследовательский пакет → одна квалифицированная
   модель → один синтезированный вариант → один воспроизводимый тест.

**Открытые вопросы для R1 (вход архитектору):**
- Где живёт permanent-база research (отдельный SQLite, как `RitaCandidateStore`, или таблицы в общей
  картине мира, но со статусом `session`)? По П-246 свободный контур в постоянную память не пишет —
  значит нужен отдельный файл и супервизор-перенос.
- Расширять ли фактический `rita_decision_log` полем `council_verdict` (док. 28 его предполагал) или
  вести отдельную `rita_council_verdict` по ключу `(session_id, seq)`.
- Где предел между `rita_research_model` и `RitaCandidateStore`: склад кандидатов хранит извлечённое из
  книг, а модель сущности — синтез; нужен ли общий супервизор переноса.

---

## 6. Как проверить этот документ

R0 — документ, автоматических ворот нет. Сверка фактического состояния:
- `ls Rita/kb/99-research.sql Rita/kb/99-decision.sql Rita/kb/99-eng-synthesis.sql` — не существуют;
  `ls Rita/kb/99-eng-spec.sql` — существует.
- `ls Rita/brain/competences/engineering/` — `spec/` есть, `synthesis/` и `council/` нет.
- `ls Rita/brain/knowledge/research/` — нет.
- `ls Rita/brain/core/conscious/` — `RitaDecisionAuthority.php`, `RitaSelfModel.php` есть.
- `grep -n "CREATE TABLE" Rita/kb/99-brain-evidence.sql Rita/kb/99-conscious-v2.sql Rita/kb/99-brain-doubt.sql`
  — подтверждают опоры §2.
- `php Rita/tools/ports.php --check` — `eng.spec` в стыках, `eng.synth`/`eng.council`/`research.*` ещё нет.
