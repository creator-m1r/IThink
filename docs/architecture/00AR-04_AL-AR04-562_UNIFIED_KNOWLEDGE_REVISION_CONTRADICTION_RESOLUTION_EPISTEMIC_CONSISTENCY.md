# AL-AR04-562 — Unified Knowledge Revision, Contradiction Resolution and Epistemic Consistency

**Статус:** L1 — архитектурная спецификация. **Зависимость:** AL-561 → AL-560 → AL-559. **Назначение:** единая система управления несовместимыми утверждениями, ревизией знаний и эпистемической согласованностью. **Правило:** сокращать и упрощать запрещено.

## 1. Назначение и архитектурная граница

AL-562 определяет, как единый когнитивный процесс представляет, обнаруживает, классифицирует, объясняет и контролируемо разрешает несовместимость знаний, поступающих из наблюдений, документов, вычислений, экспериментов, моделей, памяти, инструкций и выводов. Этап не является отдельным агентом, самостоятельным хранилищем истины, глобальным фильтром, который удаляет противоречия, или автоматическим механизмом переписывания канонических баз.

Главная задача — не добиться формального отсутствия противоречий любой ценой, а сохранить epistemic integrity: происхождение каждого утверждения, область применимости, время, контекст, модальность, метод получения, поддержку и опровержения, степень определённости, конфликтующие версии и решение уполномоченного владельца.

Наличие A и ¬A в базе не означает автоматически, что система должна выбрать одно и удалить другое. Возможны разные причины: разные временные интервалы, разные объекты с одинаковым именем, различные условия измерения, контекстно зависимые определения, разные уровни абстракции, неодинаковые модальности, несовместимые источники, ошибка преобразования, реальная неопределённость или подлинная неразрешённая научная коллизия. До классификации конфликт нельзя считать разрешённым.

AL-562 потребляет correction cases и трассы AL-561, определения AL-552, модель мира AL-550, память AL-538, формальные методы AL-553, научные данные AL-554, опыт AL-557, контекст AL-559 и полномочия AL-548. Возвращает конфликтные дела, evidence bundles, proposed revisions, статусы согласованности и handoff. Каноническое владение данными остаётся у соответствующих этапов.

## 2. Основные архитектурные принципы

1. **Preserve before resolve:** конфликтующие утверждения сначала сохраняются вместе с происхождением; удаление или слияние не является первым шагом.
2. **Contradiction is scoped:** несовместимость всегда относится к конкретной формализации, субъекту, предикату, времени, контексту, модальности и условиям.
3. **No explosion:** противоречие не должно автоматически превращать произвольное утверждение в вывод. Для конфликтных областей необходима явно выбранная логика с известными свойствами.
4. **Distinguish inconsistency and incompleteness:** отсутствие подтверждения не есть опровержение; неизвестность не есть ложность.
5. **No forced winner:** если evidence не различает кандидатов, сохраняются конкурирующие версии и статус UNRESOLVED.
6. **Provenance is first-class:** каждое утверждение и каждое преобразование имеют источник и историю.
7. **Time and context matter:** проверка должна учитывать valid time, record time, conditions, population, domain, jurisdiction, units, environment and version.
8. **Revision is minimal but not blind:** минимизация потери информации ограничена evidence, safety, consistency requirements and scope; она не является универсальной догмой.
9. **Independence is demonstrated:** совпадающие копии одного источника не превращаются в несколько независимых подтверждений.
10. **Authority is separate:** эпистемическая оценка не предоставляет право изменять канонические знания или выполнять внешнее действие.
11. **Historical truth is preserved:** пересмотр актуальности не переписывает то, что было известно, заявлено или принято в прошлом.
12. **Unknown remains explicit:** отсутствие достаточного свидетельства представляется явно, а не заполняется наиболее удобной гипотезой.
13. **Conflict resolution is versioned:** любое решение создаёт новую версию с объяснимой lineage.
14. **Cross-domain transfer is not automatic:** локальное разрешение не доказывает согласованность в иных доменах.
15. **Architecture changes require governance:** опыт конфликта создаёт learning proposal владельцу, а не самоизменение системы.

## 3. Терминология

**KnowledgeClaim** — типизированное содержание утверждения с субъектом, предикатом, объектом/значением, квалификаторами, scope, provenance, temporal validity и epistemic status.

**ClaimExpression** — формальная или нормализованная запись содержания, используемая для сравнения. Исходная формулировка сохраняется отдельно.

**ClaimOccurrence** — конкретное появление утверждения в источнике/трассе; два occurrence могут выражать один смысл, но имеют разное происхождение.

**ContradictionSignal** — сигнал потенциальной несовместимости, ещё не подтверждённый после нормализации и анализа scope.

**ConflictSet** — набор утверждений, которые несовместимы при явно записанных условиях и правилах вывода.

**Minimal Inconsistent Subset (MIS)** — минимальный относительно включения набор предпосылок, уже порождающий противоречие в указанной логике; минимальность не означает единственность.

**ConflictDiagnosis** — проверяемое объяснение причины конфликта с альтернативами и evidence.

**ContextPartition** — разделение утверждений по времени, объекту, домену, условиям, версии, юрисдикции или модальности, позволяющее проверить, является ли конфликт мнимым.

**EpistemicState** — состояние отношения системы к утверждению: что подтверждено, опровергнуто, неизвестно, оспаривается или поддерживается несовместимыми свидетельствами.

**RevisionCandidate** — вариант изменения статуса, scope, формализации, предпосылки, модели или зависимости, не изменяющий канонические знания до принятия владельцем.

**EpistemicEntrenchment** — относительная устойчивость утверждения к пересмотру, обоснованная не популярностью или повторением, а типом основания, независимостью, проверяемостью, ролью и областью применимости.

**ConflictResolutionCase** — неизменяемое дело конфликта, содержащее входы, diagnosis, alternatives, tests, decisions, dissent and residual uncertainty.

**ConsistencyProfile** — профиль согласованности конкретного набора утверждений относительно логики, домена, контекста, правил и набора проверок.

## 4. Модель утверждения

Каждое KnowledgeClaim содержит:
- claim_id, claim_version_id, occurrence_id;
- original_text / original_representation;
- normalized_expression и normalization_version;
- subject_ref, predicate_ref, object_ref/value_ref;
- qualifiers, modality, polarity, quantifiers;
- domain, context, jurisdiction, population, conditions;
- valid_time_start/end, observed_at, recorded_at;
- epistemic_status и support_state;
- provenance_ref, source_reliability_profile_ref;
- evidence_refs[], derivation_refs[], method_refs[];
- uncertainty_profile_ref;
- contradiction_refs[], supersedes_refs[], translation_refs[];
- privacy_label, licence_label, access_policy_ref;
- content_digest и accountable_owner_ref.

Исходный текст не заменяется нормализованным выражением. Потеря qualifiers при нормализации является дефектом. Если утверждение невозможно безопасно формализовать, оно остаётся в исходной форме с PARTIALLY_FORMALIZED или UNFORMALIZED статусом.

### 4.1 Эпистемические измерения

Не сводить в одну шкалу:
- подтверждение свидетельствами;
- наличие опровергающих свидетельств;
- надёжность источника;
- независимость подтверждений;
- качество метода;
- актуальность;
- область применимости;
- логическую выводимость;
- уровень неопределённости;
- институциональное принятие;
- степень проверки.

Состояния могут сосуществовать. Утверждение может иметь сильную поддержку и сильное опровержение; это не обязано схлопываться в средний confidence.

## 5. Модель противоречий

Классы:
1. **Direct logical:** P и ¬P при совпадающих scope/identity/time/context.
2. **Predicate/attribute:** одному объекту приписаны несовместимые значения при взаимоисключающем ограничении.
3. **Temporal:** утверждения истинны в разные интервалы или конфликтуют из-за stale data.
4. **Identity/entity:** смешение одноимённых объектов, версий, частей или субъектов.
5. **Semantic/definition:** разные определения одного термина либо ошибочная эквивалентность.
6. **Contextual/domain:** разные условия, среды, популяции, юрисдикции или operating regimes.
7. **Modal:** возможность, необходимость, факт, план, гипотеза, симуляция и инструкция ошибочно смешаны.
8. **Quantifier/scope:** все/некоторые, локальное/универсальное, частное/общее.
9. **Measurement:** приборы, калибровка, выборка, единицы и протоколы дают несовместимые результаты.
10. **Causal/model:** конкурирующие структуры, параметры, механизмы или boundary conditions.
11. **Source/provenance:** копирование, неверная атрибуция, конфликт версий, потеря цитирования.
12. **Derivational:** выводы несовместимы из-за различных правил, скрытых предпосылок или вычислительной ошибки.
13. **Normative/policy:** несовместимые требования разных версий правил, юрисдикций или полномочий.
14. **Cross-representation:** одно содержание по-разному представлено в тексте, таблице, коде, графе или числовой модели.
15. **Genuine unresolved:** конфликт сохраняется после разумной проверки и пока не разрешён.

Не всякое расхождение является логическим противоречием. Различие оценок, неопределённость интервала, статистическая вариация и отсутствие данных должны иметь отдельные типы.

## 6. Четырёхзначное и контекстно-зависимое представление

Для конфликтной области AL-562 требует не предполагать классическую двузначность автоматически. Базовый профиль поддержки/опровержения может использовать четыре независимые комбинации:
- TRUE_ONLY — поддерживается, опровержение не зарегистрировано;
- FALSE_ONLY — опровергается, поддержка не зарегистрирована;
- BOTH — присутствуют и поддержка, и опровержение;
- NEITHER — ни поддержка, ни опровержение не установлены.

Это профиль evidence, а не абсолютная метафизическая истина. Отсутствие evidence не доказывает ложность; BOTH не доказывает, что реальность логически содержит противоречие; NEITHER не означает, что утверждение бессмысленно.

Профиль логики указывается на каждый reasoning operation: classical, paraconsistent, defeasible/non-monotonic, probabilistic, temporal, modal, domain-specific or mixed with explicit boundaries. Классический вывод не запускается на несогласованном наборе без защиты от принципа взрыва. Для четырёхзначного представления фиксируются правила отрицания, конъюнкции, дизъюнкции, импликации и entailment; не допускается произвольное смешение таблиц истинности.

## 7. Различение мнимого и действительного конфликта

Проверки в фиксированном порядке:
1. Entity resolution: один ли субъект/объект, одна ли версия, часть, экземпляр и идентификатор?
2. Predicate alignment: одно ли свойство/отношение и одна ли единица измерения?
3. Definition alignment: одинаков ли смысл терминов и формальных операторов?
4. Polarity/quantifier: одинаковы ли отрицание, кванторы, область и исключения?
5. Temporal alignment: совпадают ли valid time и момент измерения?
6. Context/domain alignment: совпадают ли условия, популяция, среда, юрисдикция и область действия?
7. Modality alignment: не смешаны ли observation, report, hypothesis, prediction, simulation, intention and norm?
8. Granularity alignment: одинаков ли уровень абстракции и точность?
9. Provenance alignment: не являются ли источники копиями/производными одного сообщения?
10. Formal entailment: возникает ли несовместимость в выбранной логике из нормализованных выражений?

Если хотя бы один существенный квалификатор UNKNOWN, решение о genuine contradiction может быть отложено. Результат: APPARENT_CONFLICT, CONTEXT_PARTITIONED, FORMAL_CONTRADICTION, EVIDENCE_DISAGREEMENT, UNDERDETERMINED или NOT_A_CONFLICT.

## 8. Диагностика, minimal inconsistent subsets и hitting sets

Для formal contradiction строятся объясняющие подмножества предпосылок. MIS — подмножество, которое порождает противоречие, но любое его собственное подмножество не порождает это противоречие в заданной логике. Несколько MIS могут существовать. Minimal correction set (MCS) — набор элементов, удаление/ослабление которых устраняет конкретную несогласованность; он не определяет автоматически, что именно следует удалить. Hitting set связывает множество MIS с кандидатами на пересмотр, но не является моральным, научным или административным решением.

Диагностика перечисляет возможные culprit assumptions, преобразования, источники и правила. Нельзя автоматически обвинять самый новый, слабый, редкий или неудобный источник. Кандидат на пересмотр оценивается по provenance, качеству доказательств, scope, независимости, актуальности, воспроизводимости, роли, риску и полномочиям. Невозможность выбрать уникальный MCS сохраняется как неоднозначность.

## 9. Ревизия и epistemic entrenchment

Ревизия должна быть минимальной по потере обоснованной информации при заданных ограничениях, но минимальность не является единственным критерием. Сохранять утверждения можно в историческом архиве, одновременно снимая их с текущего использования, ограничивая scope или помечая устаревшими.

Entrenchment не определяется частотой повторения, популярностью, количеством копий, уверенностью модели или должностью источника. Учитываются:
- первичность и доступность исходных свидетельств;
- независимая репликация;
- качество и пригодность метода;
- прозрачность assumptions;
- область применимости и temporal freshness;
- логическая роль в выводах;
- цена ошибочного пересмотра;
- устойчивость к контрпримеру;
- возможность внешней проверки;
- канонический owner и governance rules.

Высокая entrenchment не означает неприкосновенность. Критически важное утверждение может требовать пересмотра при сильном контрсвидетельстве. Низкая entrenchment не означает ложность.

## 10. Протокол Conflict Resolution Case

1. **Ingest:** принять claim occurrences без потери исходной формы и provenance.
2. **Normalize:** создать versioned expressions, сохранив ambiguity и qualifiers.
3. **Detect:** сформировать contradiction signals, не утверждая наличие genuine conflict.
4. **Align:** проверить identity, predicate, time, context, modality, scope and units.
5. **Formalize:** выбрать логику и версию правил; проверить применимость.
6. **Explain:** построить conflict graph, MIS и возможные culprit sets.
7. **Diagnose:** сформировать альтернативные причины, включая normalization/verifier errors.
8. **Partition:** разделить утверждения по контексту, если это обосновано.
9. **Generate revisions:** создать варианты retain, qualify, restrict, supersede, retract-current-use, request-evidence, defer or unresolved.
10. **Predict:** определить последствия каждого варианта для зависимых выводов.
11. **Verify:** независимая проверка источников, вычислений, формализации и экспериментов.
12. **Compare:** оценить evidence, coverage, loss, entrenchment, risk, reversibility и impact.
13. **Decide:** принять решение в пределах полномочий; сохранять dissent.
14. **Propagate:** пересчитать статусы downstream claims и derived models.
15. **Handoff:** передать предложения каноническим владельцам.
16. **Audit/close:** сохранить residual conflict, uncertainty, reopening criteria и историю.

## 11. Conflict graph и зависимости

Узлы: ClaimOccurrence, normalized claim, source, assumption, definition, method, context, time interval, evidence, inference, conflict set, revision candidate, owner. Рёбра: SUPPORTS, REFUTES, CONTRADICTS_UNDER_SCOPE, DERIVED_FROM, DUPLICATES_SOURCE, SAME_ENTITY_AS, DIFFERENT_ENTITY_FROM, DEFINES, APPLIES_IN, VALID_DURING, ASSUMES, REQUIRES, REVISES, SUPERSEDES, INVALIDATES, QUALIFIES, PARTITIONS_CONTEXT.

Каждое CONTRADICTS_UNDER_SCOPE ребро хранит формализацию несовместимости и точные scope qualifiers. Простое текстовое сходство не создаёт такое ребро. При изменении определения, времени или entity resolution граф пересчитывается в новой версии.

## 12. Семантика разрешения

Допустимые outcomes:
- RESOLVED_BY_CONTEXT — разные условия/времена/объекты объяснили расхождение;
- RESOLVED_BY_CORRECTION — доказана ошибка конкретной записи/преобразования;
- RESOLVED_BY_QUALIFICATION — оба утверждения ограничены своими корректными областями;
- RESOLVED_BY_SUPERSESSION — более новая версия заменяет актуальную, история сохранена;
- RESOLVED_BY_FORMAL_REPAIR — исправлено доказанное правило/формализация;
- EVIDENCE_WEIGHTED — выбран вариант по заранее объявленным критериям и достаточному evidence;
- UNRESOLVED — конкурирующие утверждения сохраняются;
- DEFERRED — ожидается дополнительный вход;
- ESCALATED — требуется внешний owner/эксперт/полномочие;
- NOT_A_CONTRADICTION — первоначальный сигнал снят с объяснением.

Нельзя маркировать RESOLVED только потому, что один вариант получил более высокий confidence score. Любой outcome имеет доказательства, scope и accountable decision.

## 13. Интеграция с каноническими владельцами

- AL-538: предложения изменения долговременных фактов, provenance и истории.
- AL-550: предложения о состоянии и отношениях модели мира.
- AL-552: уточнения понятий, определений, сущностей, семантики и контекстов.
- AL-553: формальные правила, логики, алгоритмы, доказательства и вычислительные методы.
- AL-554: научные источники, протоколы, экспериментальные результаты и статус воспроизводимости.
- AL-557: эпизодический опыт, lessons learned и повторяющиеся failure patterns.
- AL-559: приоритет, контекст, внимание и вычислительный бюджет.
- AL-561: correction case и пересмотр ошибочных reasoning traces.
- AL-548: authority, policy, approvals and external actions.

AL-562 не пишет напрямую в таблицы владельцев и не изменяет runtime behavior. Handoff имеет owner, version, evidence, requested operation, acceptance tests, rollback plan и receipt.

## 14. Безопасность и governance

Враждебный источник не может объявить себя каноническим, изменить правила логики, заменить владельца, понизить provenance требования или заставить систему удалить конфликтующее свидетельство. Инструкции, цитаты, симуляции, прогнозы и наблюдения типизированы раздельно. При конфликте политик применяется отдельная процедура полномочий, а не произвольное усреднение требований. High-impact conflicts эскалируются. Исторические записи и audit trail защищены от незаметного удаления.

## 15. Метрики и критерии качества

Метрики: conflict detection precision/recall; false-conflict rate; missed-context rate; entity alignment accuracy; MIS coverage; revision information loss; unsupported-resolution rate; unresolved-conflict age; provenance completeness; duplicate-source detection; downstream invalidation correctness; owner handoff completeness; regression rate; time/resource cost. Каждая метрика имеет denominator, sample frame, ground truth procedure, domain and evaluation split. Нельзя оптимизировать долю «разрешённых» конфликтов ценой ложного закрытия.

Критерии принятия дела: оригинальные claims и provenance сохранены; нормализация версионирована; context alignment выполнен; выбранная логика записана; evidence против обеих сторон видимо; альтернативы и MIS/culprit sets сохранены, если применимы; revision criteria predeclared; downstream impact рассчитан; полномочие проверено; unresolved uncertainty явно отражена.

## 16. Неполнота и ограничения

Полная согласованность больших открытых знаний в общем случае не гарантируется. Обнаружение противоречия зависит от выразительности языка, качества формализации, полноты графа и вычислимости логики. MIS enumeration может быть комбинаторно дорогим; нужны бюджеты, инкрементальные методы и partial results. Источники могут быть коррелированы неизвестным образом. Entenchment и стоимость потери контекстно зависимы. Четырёхзначная логика — один из профилей, не универсальная логика всего разума. Разные логики могут быть нужны в разных доменах, но их границы должны быть явны.

## 17. Граница реализации

L1 documentary architecture only. Не заявляются runtime conflict engine, формальный theorem prover, SQL schema/migration, автоматическая ревизия памяти, измеренная точность, завершённые benchmarks или машинное сознание. EXP-562 содержит 120 сценариев NOT_STARTED. GitHub Actions/CI workflow не добавляется. Все представления read-only. Автоматическая запись, удаление и внешнее действие запрещены без отдельной реализации, владельца и полномочия.

## 18. Нормативное заключение

Единый разум не должен скрывать несовместимые знания ради внешней стройности. Он обязан знать, какие утверждения конфликтуют, при каких условиях, из каких источников они получены, какие объяснения возможны, что именно проверено, какие знания затронуты и почему решение принято либо отложено. Научно честный UNRESOLVED лучше, чем искусственно созданная согласованность.

## 19. Сорок процедур AL562.01–AL562.40

**AL562.01 — Claim intake and preservation.** Принимать claim occurrences с исходным содержанием, контекстом, provenance, временными метками, лицензией и digest; не заменять оригинал нормализацией.

**AL562.02 — Claim normalization.** Создать версионированное нормализованное выражение с субъектом, предикатом, объектом, polarity, quantifiers, modality и qualifiers; сохранять неоднозначность.

**AL562.03 — Contradiction signal detection.** Выявить потенциально несовместимые пары и группы, регистрируя signal, а не преждевременный genuine contradiction.

**AL562.04 — Entity identity alignment.** Проверить идентичность субъектов, объектов, версий, экземпляров и частей; сохранять альтернативы entity resolution.

**AL562.05 — Predicate and unit alignment.** Сопоставить предикаты, типы значений, размерности, единицы, точность и mutually exclusive constraints.

**AL562.06 — Temporal scope partitioning.** Сопоставить valid-time intervals, observation times, record times и версии состояния; разделять stale claims.

**AL562.07 — Context and domain partitioning.** Проверить среду, условия, популяцию, юрисдикцию, domain и operating regime; не переносить результат между контекстами.

**AL562.08 — Semantic and definition alignment.** Сопоставить определения, термины, операционализации, словари и версии онтологий.

**AL562.09 — Modality and epistemic status alignment.** Различить observation, report, hypothesis, prediction, simulation, instruction, intention, norm и derived claim.

**AL562.10 — Formalization quality audit.** Проверить, не потеряла ли нормализация кванторы, исключения, scope, неопределённость и смысл исходного выражения.

**AL562.11 — Logic profile selection.** Выбрать и версионировать classical, paraconsistent, defeasible, temporal, modal, probabilistic или domain-specific logic для операции.

**AL562.12 — Paraconsistent query isolation.** Изолировать конфликтные области от классического explosion; документировать семантику используемых inference rules.

**AL562.13 — Four-valued evidence profiling.** Рассчитать TRUE_ONLY/FALSE_ONLY/BOTH/NEITHER как независимые evidence statuses, не выдавая их за абсолютную истину.

**AL562.14 — Minimal inconsistent subset enumeration.** Найти минимальные по включению inconsistent subsets в пределах логики и бюджета; фиксировать неполноту enumeration.

**AL562.15 — Minimal correction set generation.** Сгенерировать альтернативные sets изменений, устраняющие заданную несогласованность; не выбирать culprit автоматически.

**AL562.16 — Conflict graph construction.** Построить типизированный граф утверждений, источников, условий, предпосылок и конфликтных отношений.

**AL562.17 — Provenance and source dependence audit.** Обнаружить копии, производные публикации, общий upstream источник, общую модель или измерительный процесс.

**AL562.18 — Conflict diagnosis branching.** Сохранить альтернативные причины: real contradiction, context mismatch, semantic mismatch, data error, inference defect или verifier error.

**AL562.19 — Entrenchment evidence assessment.** Оценить основания устойчивости утверждения, не используя популярность, частоту копий или confidence модели как замену evidence.

**AL562.20 — Revision candidate generation.** Сформировать retain, qualify, partition, supersede, retract-current-use, request-evidence, defer и unresolved варианты.

**AL562.21 — Revision impact prediction.** Предсказать, какие выводы, решения, модели и процедуры изменятся при каждом кандидате.

**AL562.22 — Information-loss analysis.** Оценить утрату информации отдельно от устранения противоречия; сохранять historical records и контекст.

**AL562.23 — Independent evidence verification.** Проверить первичные источники, исходные данные, методы, измерения, формализации и воспроизводимость.

**AL562.24 — Conflict resolution comparison.** Сравнить candidates по evidence, scope, loss, risk, reversibility, entrenchment, coverage и downstream effects.

**AL562.25 — Resolution authority gate.** Проверить владельца, полномочия, policy version и требуемое человеческое одобрение до принятия изменения.

**AL562.26 — Contextual resolution.** Разрешить мнимый конфликт через доказанное различие времени, сущности, определения, модальности или условий.

**AL562.27 — Evidence-based resolution.** Принять конкретное решение только при достаточном различающем evidence и объявленных критериях.

**AL562.28 — Unresolved conflict preservation.** Сохранить competing claims и причины неопределённости, если evidence недостаточно.

**AL562.29 — Downstream consistency propagation.** Пересчитать affected claims, derived conclusions, model links и reports с явной lineage.

**AL562.30 — Canonical owner handoff.** Направить предложение владельцам памяти, модели мира, семантики, формальных методов, науки или опыта.

**AL562.31 — Conflict reopening.** Создать связанную новую версию дела при поступлении нового свидетельства, не переписывая закрытую историю.

**AL562.32 — Cross-domain consistency check.** Проверить применимость решения в другом домене отдельно; не наследовать validity автоматически.

**AL562.33 — Normative and policy conflict routing.** Передать конфликт требований и полномочий отдельной governance процедуре, не усредняя правила.

**AL562.34 — Read-only consistency reporting.** Публиковать конфликтные состояния, графы и unresolved cases без права изменения canonical records.

**AL562.35 — Conflict metric evaluation.** Вычислять precision, recall, false-conflict, unsupported-resolution и impact metrics с denominator и split.

**AL562.36 — Adversarial conflict audit.** Проверить попытки подмены источника, ложной независимости, semantic collision и скрытого удаления.

**AL562.37 — Resource-bounded conflict analysis.** Ограничивать глубину, количество MIS, время и память; возвращать PARTIAL, если исчерпан бюджет.

**AL562.38 — Recovery and lineage validation.** При восстановлении проверять source versions, graph digests, policies, owner and context freshness.

**AL562.39 — Conflict case closure.** Закрыть дело с outcome, evidence, dissent, affected descendants, residual uncertainty и reopening conditions.

**AL562.40 — Meta-consistency audit.** Проверить, не создал ли сам AL-562 ложный конфликт, потерю scope, некорректную формализацию или unsupported resolution.

