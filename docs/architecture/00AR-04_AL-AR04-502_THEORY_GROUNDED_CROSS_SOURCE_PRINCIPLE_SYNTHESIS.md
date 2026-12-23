# AL-AR04-502 — Theory-Grounded Cross-Source Principle Synthesis and Derivation Audit

**Идентификатор:** AL-AR04-502  
**Название:** Синтез принципов на основе реконструированных теорий из нескольких источников и аудит межисточникового вывода.  
**Уровень:** L1 — подробная исследовательско-инженерная спецификация. Реализация и эмпирическая валидация не заявляются.  
**Базовая ветка разработки:** AL-AR04-501.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение и точный архитектурный пробел

AL-502 формализует узкий переход: **от нескольких реконструкций теорий, каждая со своей структурой тезисов и аргументов, к проверяемому кандидату принципа, который связывает эти теории через явные отображения и выводы**.

Речь не о повторном поиске паттернов во всех данных и не о создании ещё одного общего механизма научного открытия. В репозитории уже существуют:
- AL-501 — реконструкция структуры теории внутри одного источника;
- AL-195 и AL-195-A41 — междоменный синтез принципов, проверка независимости свидетельств и derivation lineage;
- AL-133/437/156 — абстракция, инварианты и обобщение;
- AL-136/163/444 — междисциплинарное моделирование, аналогии и интеграция знаний;
- AL-137/106 — научное исследование, конкурирующие теории и жизненный цикл открытия;
- AL-146/160 — обнаружение закономерностей и вычислительных принципов;
- AL-201-A45 — композиция законов и проверка графа их выведения;
- AL-442/138 — логический и математический вывод;
- AL-494/031/193 — причинное и механистическое рассуждение.

**Выявленный пробел:** существующие контуры умеют реконструировать теорию одного источника, синтезировать междоменные принципы из моделей и проверять provenance/derivation lineage, но отсутствует единый явный контракт, который переносит *аргументную структуру нескольких реконструированных теорий* в процедуру синтеза. В частности, нужно сохранять, какие исходные тезисы, определения, допущения и выводы поддерживают общий принцип; какие bridge premises добавлены системой; какие новые следствия действительно выведены из совокупности источников; и где происходит не вывод, а гипотетическое объяснительное предложение.

AL-502 — **интерфейсно-координационный слой и набор процедур**, а не новый reasoning engine, theory database, argument graph store, semantic engine, memory или World Model. Он не дублирует поиск кандидатов AL-195, inference AL-442, abstraction AL-437, governance AL-106 или provenance AL-245/030.

## 2. Главная задача: синтезировать, не смешивая

Система должна уметь одновременно удерживать несколько уровней:
1. **Источник:** что именно утверждает автор и на каком основании.
2. **Реконструкция:** как тезисы, определения, предпосылки, модели и аргументы связаны внутри данной теории.
3. **Межтеоретическое соответствие:** какие понятия, явления, отношения или объяснительные роли можно сопоставить.
4. **Bridge assumptions:** какие дополнительные предпосылки нужны, чтобы перейти от одной теории к другой.
5. **Синтез:** какой общий принцип-кандидат формулируется из совокупности источников.
6. **Вывод:** какие положения строго следуют из premises, а какие только поддерживаются индуктивно или предлагаются абдуктивно.
7. **Новизна:** является ли кандидат новым для текущего корпуса, новым для системы, новой композицией известных положений или исторически новым научным результатом (последнее требует отдельного поиска и экспертной оценки).
8. **Проверка:** какие следствия, контрпримеры и независимые данные могут подтвердить, ограничить, разделить или опровергнуть кандидат.

Ни один уровень не может быть неявно свёрнут в другой.

## 3. Типы интеграции

AL-502 обязан различать, как минимум:

- **Метатеоретическое согласование:** теории размещаются в общей карте, но их положения не сливаются.
- **Теоретическая интеграция:** некоторые конструкции или положения объединяются в новый согласованный каркас.
- **Bridge theory:** вводятся проверяемые связи между предметными областями.
- **Механистическая интеграция:** разные уровни и дисциплины дополняют многоуровневое описание механизма.
- **Model-mediated integration:** модель используется как посредник между данными и исследовательскими полями; это не автоматически объяснительное объединение.
- **Частичная редукция:** часть терминов или законов одной теории выводится из другой при явных bridge principles и условиях.
- **Дифференциация:** исходная теория разделяется на режимы, подтеории, популяции или контексты.
- **Отказ от интеграции:** несовместимость или недостаточность оснований признаётся корректным результатом.

Тип интеграции нельзя выбирать только по компактности, количеству совпадающих понятий или сходству формул.

## 4. Канонические объекты и интерфейсы

AL-502 не вводит собственные долговременные канонические таблицы. Ниже — версионируемые DTO/проекции над существующими записями.

### 4.1 TheoryReconstructionRef
- reconstruction_id, reconstruction_version;
- source_id, source_version, source_digest;
- AL501 package ref;
- source coverage and acquisition gaps;
- claim refs, definition refs, assumption refs;
- argument component refs and typed relation refs;
- model/explanation refs;
- scope, exceptions, unresolved nodes;
- provenance completeness and reconstruction status.

### 4.2 CrossTheoryAlignmentCandidate
- alignment_id, alignment_version;
- left/right reconstruction refs;
- aligned claim/definition/model/argument refs;
- correspondence_type: identity, equivalence, partial_mapping, analogy, complementarity, conflict, none, unresolved;
- semantic-role preservation;
- scope overlap and scope mismatch;
- bridge assumptions;
- positive, negative and neutral analogies;
- evidence and reviewer refs;
- decision status and rationale.

### 4.3 TheoryGroundedSynthesisCandidate
- candidate_id, candidate_version;
- candidate_statement and optional formal expression;
- source reconstruction refs and exact claim refs;
- aligned concept and argument refs;
- premise_set and bridge_assumption_set;
- derivation graph ref and inference mode per edge;
- source-stated vs system-derived distinction;
- explananda and explanatory targets;
- domain mappings and preserved/non-preserved properties;
- scope, boundary conditions, excluded regimes and exceptions;
- predictions, discriminating observations and defeaters;
- supporting, contradicting and unresolved evidence refs;
- novelty class and registry comparison refs;
- independent review and validation status;
- maturity status, owner refs and revision history.

### 4.4 DerivationStepProjection
- step_id, premise_refs, conclusion_ref;
- inference_mode: DEDUCTIVE, INDUCTIVE, ABDUCTIVE, ANALOGICAL, MODEL_MEDIATED, CONDITIONAL;
- rule_ref or mapping_ref;
- bridge_assumption_refs;
- source_grounding_refs;
- formal_verification_ref;
- uncertainty and defeater refs;
- status: VALIDATED, SUPPORTED, PROPOSED, BLOCKED, UNRESOLVED.

### 4.5 NoveltyAssessmentProjection
- candidate_ref and registry snapshot;
- exact_duplicate_refs;
- scoped_equivalence_refs;
- specialization/generalization relations;
- compositional novelty description;
- new-derivation and new-prediction claims;
- search corpus, query log, date and coverage;
- known prior-art gaps;
- reviewer assessment;
- status: NOVEL_TO_LOCAL_CORPUS, NOVEL_TO_AGENT, INDEPENDENT_REDISCOVERY, NEW_COMPOSITION, NEW_DERIVATION, NEW_SCOPE, NEW_PREDICTION, PRIOR_ART_FOUND, HISTORICAL_PRIORITY_UNVERIFIED, INSUFFICIENT_SEARCH.

Novelty is relative to an explicitly declared search space. No automated local match can establish historical priority or global scientific novelty.

## 5. End-to-end lifecycle

1. Freeze a set of AL-501 theory reconstructions.
2. Audit acquisition completeness, source versions, provenance and source independence.
3. Define the synthesis question and target phenomena before candidate selection.
4. Compare the theories without merging their source claims.
5. Construct typed alignments for concepts, propositions, arguments, models and explanatory targets.
6. Record negative and neutral correspondences as carefully as positive ones.
7. Generate multiple integration candidates, including non-integration and theory differentiation.
8. Add explicit bridge assumptions and state their provenance and epistemic status.
9. Construct a derivation projection that points to the exact source claims and argument components.
10. Classify each inference step; route formal proof obligations to AL-442/138.
11. Test whether the synthesis is explanatory, predictive, mechanistic, merely organizational, or some combination.
12. Compare with existing principles through AL-146/160/195 and lineage-aware AL-195-A41.
13. Derive consequences that are new relative to the source texts, without claiming historical novelty.
14. Generate discriminating predictions and adversarial counter-readings.
15. Evaluate independent evidence and data dependence; route experiments to AL-200/040/491.
16. Register partial, rejected, conflicting and unresolved alternatives.
17. Produce a review dossier and hand off to AL-195/106 and existing knowledge-governance owners.
18. Never auto-promote a candidate, alter the canonical World Model, or change executable algorithms.

## 6. Forty procedures

### AL502.01 — Приём реконструкций AL-501

Принимает только версионированные theory reconstruction packages. Проверяет ссылку на источник, scope, версии тезисов, provenance, альтернативы и unresolved nodes. Неполные пакеты сохраняются как PARTIAL; пропуски не достраиваются.

### AL502.02 — Фиксация снимка источников и версий

Формирует immutable snapshot всех реконструкций и зависимых источников. Фиксирует content digests, edition/version, extraction version, timestamps и access scope. Любое обновление создаёт новую synthesis revision.

### AL502.03 — Проверка полноты и границ реконструкций

Проверяет доступность глав, приложений, таблиц, уравнений, cited works и известные acquisition gaps. Сопоставляет заявленный coverage с manifest. Неполнота блокирует утверждение полноты, но не запрещает exploratory candidate.

### AL502.04 — Сверка происхождения утверждений

Для каждого claim и relation строит путь к source span, AL-445 extraction и AL-245 provenance. Разделяет author-stated, quoted, editor-added, inferred и reconstructed. Утраченная цепочка помечается unresolved.

### AL502.05 — Нормализация идентичности тезисов без слияния

Создаёт временные alignment hypotheses для claims, definitions и assumptions. Сравнивает смысл, scope, modality, quantifiers, time, population и causal role. Не сливает source claims и сохраняет исходные идентификаторы.

### AL502.06 — Сравнение исследуемых явлений и проблем

Определяет explananda, research questions, target phenomena и operational boundaries каждой теории. Различает общий объект с разными аспектами, связанные явления и лишь лексически похожие темы. Фиксирует причины несопоставимости.

### AL502.07 — Сопоставление понятий и их ролей

Строит типизированные mappings между понятиями, ролями, измерениями и теоретическими терминами. Отдельно проверяет operational definition, theoretical status, measurement role и bridge assumptions. Сходство названий не является эквивалентностью.

### AL502.08 — Сопоставление тезисов и предпосылок

Выравнивает тезисы, законы, постулаты, допущения, ограничения и выводы. Сохраняет логическую модальность, область применимости и статус каждого положения. Отмечает unmatched и conflicting claims.

### AL502.09 — Построение карты соответствий аргументов

Сопоставляет claim, grounds, warrant, backing, qualifier и rebuttal в исходных реконструкциях. Каждая связь указывает исходные аргументные узлы и тип соответствия. Карта не заменяет аргументные структуры источников.

### AL502.10 — Выявление несовместимых онтологий и семантик

Проверяет различия онтологических обязательств, единиц анализа, типов сущностей, временных шкал, значений терминов и критериев идентичности. Выдаёт incompatibility report; насильственная унификация запрещена.

### AL502.11 — Поиск межтеоретических точек схождения

Ищет общий explanandum, общие отношения, совпадающие зависимости или комплементарные уровни объяснения. Отличает метатеоретическое размещение рядом от слияния утверждений в новую теорию. Сохраняет pluralistic вариант.

### AL502.12 — Выделение общих объяснительных схем

Сравнивает повторяющиеся argument patterns и explanatory dependencies, а не только общий словарь. Проверяет строгость схемы, набор выводимых явлений, исключения и объяснительную глубину. Не считает компактность доказательством истинности.

### AL502.13 — Генерация ограниченных кандидатов принципов

Формулирует кандидат как typed statement с предпосылками, scope, bridge mappings, derivation class, expected consequences и defeaters. Генерирует несколько кандидатов разной силы, включая отказ от синтеза.

### AL502.14 — Построение альтернативных интеграций

Строит варианты: metatheoretical coordination, theoretical merger, bridge theory, mechanistic integration, model-mediated integration, partial reduction, differentiation или explicit non-integration. Каждый вариант имеет отдельные основания и риски.

### AL502.15 — Построение отрицательных и нейтральных соответствий

Для каждого mapping фиксирует preserved, non-preserved и unknown properties. Negative analogy и neutral analogy не удаляются. Запрещено переносить неподтверждённые свойства исходной теории в целевую.

### AL502.16 — Построение графа premise-to-conclusion

Создаёт derivation projection из source argument nodes и явно добавленных bridge premises. Рёбра помечаются SOURCE_STATED, FORMALLY_DERIVED, INDUCTIVELY_SUPPORTED, ABDUCTIVELY_PROPOSED или UNRESOLVED. AL-442 остаётся владельцем проверки вывода.

### AL502.17 — Проверка замыкания предпосылок

Проверяет, хватает ли заявленных premises и bridge assumptions для candidate conclusion. Выявляет скрытые предпосылки, недостающие определения, circular support и неявное усиление кванторов. Неполное замыкание блокирует deductive label.

### AL502.18 — Разделение дедукции, индукции и абдукции

Для каждого шага фиксирует inference mode и warrant. Дедуктивное следствие проверяется формально; индуктивная поддержка зависит от выборки; абдукция остаётся объяснительной гипотезой. Смешанные цепочки разбиваются на отдельные шаги.

### AL502.19 — Проверка скрытых вспомогательных предпосылок

Выявляет assumptions, идеализации, background models, measurement conventions и auxiliary hypotheses. Оценивает независимость и последствия их отказа. Нельзя считать вспомогательную предпосылку частью общего принципа без аргумента.

### AL502.20 — Построение контрпрочтений и атак

Генерирует альтернативные интерпретации терминов, посылок, scope и межтеоретических связей. Строит defeaters и attack relations, проверяет устойчивость кандидата. Неоднозначность сохраняется в виде нескольких ветвей.

### AL502.21 — Проверка сохранения значений понятий

Проверяет semantic invariance при переходе между теориями: референцию, operationalization, inferential role, measurement and theoretical commitments. Если значение меняется, вводит bridge mapping или запрещает equivalence.

### AL502.22 — Проверка ролевой и структурной эквивалентности

Проверяет, сохраняются ли отношения между компонентами, причинные роли, зависимости и ограничения при отображении. Различает graph isomorphism, partial homomorphism, analogy и mere similarity.

### AL502.23 — Проверка совместимости объяснительных норм

Фиксирует, что считается объяснением в каждом домене: причинный механизм, закон, статистическая зависимость, функциональное объяснение, исторический нарратив или модельное объяснение. Несовместимые нормы не усредняются.

### AL502.24 — Проверка причинной и механистической совместимости

Проверяет причинные роли и механизмы через AL-494/031/193 и AL-136. Корреляционное, математическое и структурное сходство не повышается до механистического тождества. Неразрешённые уровни отмечаются.

### AL502.25 — Проверка уровней организации и масштаба

Сопоставляет micro/meso/macro уровни, временные и пространственные масштабы, population и regime. Проверяет bridge laws, aggregation assumptions и emergence claims. Переход между уровнями требует явного обоснования.

### AL502.26 — Сравнение с существующими принципами

Запрашивает существующий реестр AL-146/160/195 и проверяет exact duplicate, scoped equivalence, specialization, generalization, overlap, contradiction и incomparability. Отсутствие совпадения в локальном реестре не доказывает мировую новизну.

### AL502.27 — Классификация новизны и rediscovery

Различает novel-to-current-corpus, novel-to-agent, independent rediscovery, new synthesis of known components, new derivation, new scope, new prediction и historically unverified novelty. Historical priority requires external literature search and expert review.

### AL502.28 — Выведение новых межисточниковых следствий

Выводит следствия, которые не заявлены буквально ни одним источником, но следуют из явно перечисленных premises and mappings. Каждое следствие получает derivation trace; если требуется дополнительное допущение, вывод маркируется conditional.

### AL502.29 — Построение различающих предсказаний

Для competing syntheses строит различающиеся observable outcomes, conditions, uncertainty and failure regions. Передаёт design в AL-200/040/491; не подменяет реальный эксперимент симуляцией.

### AL502.30 — Определение условий опровержения и разделения

Определяет, какие наблюдения опровергают candidate, требуют сужения scope или расщепления на несколько принципов. Условия фиксируются до оценки holdout, где это возможно.

### AL502.31 — Оценка свидетельств и их независимости

Проверяет provenance, shared data, common instruments, shared preprocessing, shared assumptions, publication dependence and source lineage через AL-195-A41. Несколько публикаций не считаются независимыми автоматически.

### AL502.32 — Передача формальных и причинных проверок владельцам

Формальные entailments и доказательства направляются AL-442/138; причинные claims — AL-494/031/193; понятия — AL-436/437; evidence — AL-037/041; provenance — AL-245/030. Результаты возвращаются с точными refs.

### AL502.33 — Формирование ограниченного синтеза и отчёта

Собирает TheoryGroundedSynthesisCandidate с source claims, mappings, derivation, assumptions, scope, alternatives, counterexamples, predictions, evidence and unresolved gaps. Указывает, что объединено, что оставлено отдельным и почему.

### AL502.34 — Регистрация альтернатив, отказов и unresolved gaps

Сохраняет rejected, partial, incomparable, split and unresolved candidates вместе с причинами. Отказ от интеграции считается содержательным результатом. Никакие данные не удаляются из канонической памяти.

### AL502.35 — Управляемая передача в AL-195 и AL-106

Передаёт candidate в AL-195 для междоменной проверки принципов и в AL-106/137 для научного inquiry lifecycle. Не продвигает знание и не меняет World Model; promotion выполняют существующие governance owners.

### AL502.36 — Сравнение объяснительной компрессии

Сравнивает число исходных предпосылок, независимых схем вывода и покрываемых явлений. Penalizes hidden auxiliaries, exceptions and ad hoc patches. Simplicity is a defeasible virtue, not a truth criterion.

### AL502.37 — Аудит explanatory overreach

Проверяет, не выдаётся ли удобная унификация за доказанное объяснение. Сравнивает predictive, causal, mechanistic and unificatory virtues separately; фиксирует explananda left unexplained.

### AL502.38 — Проверка устойчивости при ревизии источника

Повторно оценивает candidate при изменении source claim, definition, scope или argument edge. Зависимые выводы получают invalidated/stale status; альтернативные версии сохраняются.

### AL502.39 — Проверка transferability и отрицательного переноса

Проверяет candidate на целевых доменах с отдельным domain mapping, boundary conditions and counterexamples. Не переносит принцип на основе названия, формулы или поверхностной аналогии.

### AL502.40 — Подготовка воспроизводимого review dossier

Формирует замороженный пакет для независимого reviewer: source snapshots, reconstruction versions, mappings, derivation graph, candidate variants, novelty search log, predictions, failures and open questions.

## 7. Epistemic status and novelty rules

The following distinctions are mandatory:
- A source statement is not a system inference.
- A reconstruction is not an endorsement of the source.
- A mapping is not identity.
- A bridge assumption is not a discovered fact.
- A deductive consequence is valid only relative to its premises, semantics and inference rule.
- An inductive generalization remains defeasible and sample/scope dependent.
- An abductive synthesis is a candidate explanation, not a proof.
- A model's fit is not a unique mechanism identification.
- A compact synthesis is not necessarily true or superior.
- Novelty relative to the local repository is not novelty relative to humanity.
- Independent rediscovery is not historical priority.
- New composition of known premises may be useful without being a new empirical law.
- A novel prediction is not a confirmed prediction.
- Failed, partial and incomparable candidates remain part of the audit trail.

## 8. Ownership and non-duplication

| Existing owner | AL-502 interaction | AL-502 must not do |
|---|---|---|
| AL-501 | Consume source-specific theory reconstructions | Reparse documents or rebuild a second theory map |
| AL-195 / A41 | Submit candidate principles and lineage-aware evidence packages | Create another cross-domain principle registry or duplicate lineage engine |
| AL-444 | Request typed cross-domain integration mappings | Replace canonical integration lifecycle |
| AL-436 / 437 | Request meaning and abstraction checks | Create a parallel semantic or abstraction store |
| AL-442 / 138 | Submit inference and proof obligations | Implement a second inference/proof engine |
| AL-494 / 031 / 193 / 136 | Submit causal/mechanistic and physical questions | Infer mechanism from analogy or correlation |
| AL-037 / 041 / 042 / 413 | Submit evidence assessment and lifecycle proposals | Promote or certify knowledge |
| AL-245 / 030 | Reuse canonical provenance and envelope validation | Create a provenance subsystem |
| AL-106 / 137 | Hand off inquiry, theory competition and research plans | Own scientific inquiry governance |
| AL-200 / 040 / 491 | Submit discriminating observations and information-seeking requests | Execute experiments or external actions |
| AL-423 / AL-113 | Consume World Model references and reviewed state | Create or mutate a second World Model |

## 9. Acceptance criteria for a future implementation

- Every candidate statement can be traced to exact source reconstructions and claim versions.
- Every inferred relation is explicitly distinguished from source-stated relations.
- Every bridge assumption is explicit, typed, scoped and defeasible.
- Each derivation step identifies its inference mode and owner for validation.
- Multiple candidate integrations and a no-integration option are retained.
- Positive, negative and neutral correspondences remain distinguishable.
- Scope, exceptions and non-preserved properties survive synthesis.
- Source/data dependence is not mistaken for independent convergence.
- Novelty claims identify the searched corpus and do not overstate historical priority.
- New consequences have reproducible derivation traces and separate verification status.
- Counterexamples can narrow, split, reject or leave a candidate unresolved.
- No candidate is auto-promoted or used to change runtime behavior.

## 10. Non-goals and limits

AL-502 does not promise universal laws, a single theory of everything, automatic scientific breakthroughs, complete theory integration, or autonomous truth certification. It cannot infer that two domains share an ontological mechanism merely because their equations or diagrams resemble each other. It does not replace domain scientists, peer review, metrology, ethical review, formal proof systems or independent replication.

AL-502 is a research-to-engineering specification. Its existence does not establish that IThink can already perform the described procedures.

## AL-510 interface adoption — discovery-to-world-model change dossier

AL-502 remains the owner of theory-grounded cross-source principle synthesis, argument/derivation lineage and novelty assessment. It emits a versioned synthesis candidate with explicit scope, assumptions, predictions, evidence and unresolved alternatives. AL-510 consumes that exact package only after the required AL-502/receiving-owner status gates are met, decomposes it into typed semantic deltas and coordinates impact/owner handoffs. AL-510 does not generate or validate the principle, declare historical novelty, promote claims or mutate the active World Model. A candidate may legitimately result in no change, a scoped change, multiple parallel model branches or a blocked dossier.


## AL-510 interface adoption — discovery-to-world-model evolution

AL-502 remains the owner of theory-grounded cross-source principle synthesis, argument/derivation lineage and novelty assessment. It emits a versioned synthesis candidate with explicit scope, assumptions, predictions, evidence and unresolved alternatives. AL-510 consumes that exact package only after the required AL-502/receiving-owner status gates are met, decomposes it into typed semantic deltas and coordinates impact/owner handoffs. AL-510 does not generate or validate the principle, declare historical novelty, promote claims or mutate the active World Model. A candidate may legitimately result in no change, a scoped change, multiple parallel model branches or a blocked dossier.
