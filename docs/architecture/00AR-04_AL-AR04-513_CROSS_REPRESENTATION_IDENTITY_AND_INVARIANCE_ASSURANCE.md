# AL-AR04-513 — Cross-Representation Identity and Invariance Assurance

**Статус:** архитектурная спецификация; runtime и эмпирическая валидация не заявляются.  
**Зависимость:** AL-AR04-512, ветка `al-ar04-512-reality-correspondence-understanding-contract`, PR #278.  
**Ветка разработки:** `al-ar04-513-cross-representation-identity-invariance`.

## 1. Назначение

AL-513 определяет контракт проверки того, как несколько представлений соотносятся с одним предполагаемым референтом, друг с другом и с его временными версиями. Он нужен, когда единый цифровой мозг сопоставляет текст, фотографию, чертёж, CAD-модель, 3D-скан, измерения, телеметрию, симуляцию, производственную документацию и физический экземпляр.

Главная задача — не установить сходство файлов и не создать ещё один механизм распознавания объектов. Задача — выдать ограниченное и трассируемое заключение: **какая именно связь существует между конкретными версиями представлений, какие свойства сохраняются, какие преобразованы или потеряны, при каких условиях вывод допустим и чего заключение не доказывает**.

AL-513 предотвращает опасную подмену:
- один физический объект = один файл;
- одинаковое имя = один referent;
- похожая геометрия = тот же экземпляр;
- одна и та же CAD-модель = неизменный физический объект;
- производное изображение = независимое подтверждение;
- совпадающая функция = идентичность;
- преобразование координат = изменение объекта;
- визуальная эквивалентность = метрологическая эквивалентность;
- сохранение части свойств = полная эквивалентность.

## 2. Архитектурный тезис

**Тождество референта, тождество артефакта, тождество версии и эквивалентность содержания — разные отношения.** Их нельзя сводить к одному идентификатору или одному score.

Для любого сопоставления AL-513 фиксирует:
1. какие именно source и target representations сравниваются;
2. какие версии и временные области рассматриваются;
3. какой внешний или концептуальный referent предполагается общим;
4. какая операция породила каждое представление;
5. какие свойства сравниваются;
6. какие преобразования и потери произошли;
7. какие свойства сохраняются в заданном scope;
8. какие альтернативные объяснения остаются;
9. какие owner receipts поддерживают вывод;
10. какие утверждения остаются запрещёнными.

AL-513 — **coordination and assurance contract**, а не runtime recognition engine, canonical registry, geometry kernel, metrology system или world model.

## 3. Границы владения и недублирование

| Владелец | Каноническая ответственность | Роль AL-513 |
|---|---|---|
| AL-055 | Semantic entities, concepts, ontology, versioned meaning | Читает typed semantic refs и mapping receipts |
| AL-103 | Language grounding и shared reference | Читает language/reference outcomes |
| AL-113 | Entity hypotheses, state estimation, coordinate systems, World Model | Использует snapshots; не оценивает состояние повторно |
| AL-114 | Perception и object-recognition candidates | Использует qualified perception outputs |
| AL-115 | Multisensory binding и source segregation | Использует fusion/source-dependence receipts |
| AL-116 | Persistent physical entity correspondence | Получает owner decision о физической идентичности |
| AL-171 | Symbol grounding и referent binding | Использует grounding/reference receipts |
| AL-173 | Sensorimotor calibration и instrument mapping | Использует calibration/transform receipts |
| AL-199 | RepresentationRecord, perspective, transformation chain, RealityStatus, scale alignment и reality/model discrepancy | Не создаёт альтернативную representation lineage; запрашивает и проверяет owner receipts |
| AL-041 | Model adequacy и scientific interpretation | Получает model adequacy limitations |
| AL-436 | Integrated meaning construction and understanding tests | Передаёт scoped correspondence outcomes для интеграции |
| AL-510 | Cross-representation semantic change coordination | Получает typed deltas и change obligations |
| AL-512 | Claim–target–evidence correspondence qualification | Использует identity/equivalence decision как вход к claim correspondence |
| AL-087 | Assurance cases, independent review, residual risk acceptance | Получает dossier как evidence input; не сертифицирует его |

**Запрет дублирования:** AL-513 не создаёт вторые Entity, RepresentationRecord, coordinate transform registry, geometry comparison engine, ontology mapping store, object tracker, digital thread database, lifecycle manager, model validation score или canonical evidence store. Все структуры ниже — версии и проекции dossier, а не новый источник истины.

## 4. Термины и строгие различения

- **Referent:** объект, процесс, событие, концепт или иной предмет, к которому отсылает представление.
- **Representation artifact:** конкретный цифровой/информационный артефакт: файл, набор измерений, изображение, CAD-модель, схема, документ.
- **Representation version:** неизменяемая ревизия конкретного артефакта.
- **View:** целенаправленная проекция некоторого объекта/модели: например, вид сверху, функциональная схема, BOM, разрез, упрощённая геометрия.
- **Representation lineage:** история происхождения, преобразований и зависимостей представления; канонический владелец AL-199.
- **Correspondence:** заявленная связь двух представлений или представления с референтом.
- **Equivalence scope:** множество свойств, условий, допусков и контекстов, в которых допускается эквивалентность.
- **Invariant profile:** свойства, которые должны сохраняться при конкретном преобразовании.
- **Loss profile:** свойства, детали и связи, которые были утрачены, агрегированы, округлены, скрыты или не представлены.
- **Identity decision:** owner-qualified вывод о физической/логической идентичности; не равен similarity score.
- **Derivation:** происхождение одного артефакта из другого через деятельность/преобразование; derivation не доказывает эквивалентность.

Различать как минимум:
1. identity of referent;
2. identity of representation artifact;
3. identity of representation version;
4. identity of view;
5. semantic equivalence in scope;
6. geometric equivalence in tolerance;
7. topological/structural equivalence;
8. functional equivalence;
9. measurement equivalence;
10. derivation/provenance relation.

## 5. Таксономия отношений между представлениями

Отношение должно быть направленным или симметричным согласно его формальной семантике. Минимальный словарь:
- `depicts`: визуально изображает;
- `represents`: представляет в заданной семантической роли;
- `view_of`: является проекцией более полного представления;
- `derived_from`: получено из другого артефакта;
- `generated_by`: создано определённой activity;
- `version_of`: ревизия того же логического артефакта;
- `supersedes`: заменяет предшествующую версию в указанном scope;
- `component_of` / `assembled_from`: компонентная/сборочная связь;
- `conforms_to`: соответствует заданной спецификации/стандарту;
- `equivalent_in_scope`: эквивалентно только в явно перечисленной области;
- `partially_corresponds`: соответствует по ограниченному набору свойств;
- `approximates`: приближает исходное описание в заданной метрике;
- `contradicts_in_scope`: несовместимо в совпадающем scope;
- `unresolved`: данных недостаточно.

`same_as` не является универсальным отношением. Система не должна использовать его для связи файла и детали, двух похожих изделий, модели и физического объекта или двух версий с различающейся конфигурацией.

## 6. Контрактные структуры

### 6.1 CrossRepresentationCorrespondenceCase (CRCC)

Координационная проекция:
- case_id, revision, intended_use, domain, requester;
- source_representation_ref + exact revision;
- target_representation_ref + exact revision;
- referent_ref (nullable/ambiguous), candidate_referents[];
- representation_owner_refs[];
- source/target RealityStatus;
- source/target temporal validity;
- source/target modality, scale, resolution, coordinate frame;
- source/target provenance refs;
- proposed correspondence relation;
- property_mapping_refs[];
- invariant_profile_ref;
- loss_profile_ref;
- transformation_chain_refs[];
- identity_receipt_refs[];
- semantic_mapping_refs[];
- measurement/calibration refs[];
- competing_mappings[];
- challenge_set_ref;
- decision, limitations, reviewer, created_at, supersedes_case_ref.

CRCC не становится самостоятельным registry. Это dossier, содержащий ссылки на канонические записи владельцев.

### 6.2 PropertyCorrespondenceRecord (PCR)

- property_mapping_id;
- source_property_ref, target_property_ref;
- relation: exact / transformed / aggregated / derived / approximated / omitted / contradicted / unavailable / unknown;
- source/target units and datatypes;
- transform parameters and owner receipt;
- temporal validity and context;
- uncertainty/tolerance;
- provenance and evidence refs;
- permitted inference;
- prohibited inference.

### 6.3 InvariantProfile (IP)

- profile_id, transformation_class, domain;
- required_invariants[];
- conditional_invariants[];
- non_invariants[];
- test_owner_refs[];
- tolerance definitions;
- preconditions;
- excluded regimes;
- failure handling;
- profile version and reviewer.

Профиль не объявляет свойства универсально инвариантными. Он фиксирует, что именно должно сохраниться при конкретной операции и в конкретной области.

### 6.4 LossProfile (LP)

- profile_id, source_revision, derived_revision;
- lost_features[], aggregated_features[], rounded_values[];
- omitted_relations[], hidden_regions[], unknown_regions[];
- irreversibility_status;
- recoverability conditions;
- estimated error bounds;
- known unsupported operations;
- provenance refs.

### 6.5 CorrespondenceDecisionReceipt (CDR)

- receipt_id, case_id/revision;
- relation_decision;
- referent_identity_status;
- equivalence_status_by_property[];
- scope and temporal interval;
- evidence and owner receipts;
- unresolved alternatives;
- confidence basis (не голое число);
- limitations and prohibited conclusions;
- approval/reviewer;
- valid_until/reopen triggers.

## 7. Статусы решений

### Идентичность референта
`OWNER_CONFIRMED_SAME`, `OWNER_CONFIRMED_DISTINCT`, `CANDIDATE_SAME`, `AMBIGUOUS`, `NOT_ESTABLISHED`, `NOT_APPLICABLE`, `STALE`, `CONFLICTED`.

### Эквивалентность по свойствам
`EQUIVALENT_WITHIN_TOLERANCE`, `EQUIVALENT_BY_DEFINITION`, `PARTIALLY_EQUIVALENT`, `APPROXIMATE`, `NON_EQUIVALENT`, `NOT_COMPARABLE`, `UNKNOWN`, `STALE`, `CONFLICTED`.

### Потери представления
`LOSSLESS_IN_DECLARED_SCOPE`, `LOSSY_BUT_BOUNDED`, `LOSSY_UNBOUNDED`, `IRREVERSIBLE`, `LOSS_UNKNOWN`.

Статусы независимы: подтверждение общего referent не означает геометрической эквивалентности; полная геометрическая эквивалентность не означает один физический экземпляр; lossless file conversion не означает точности исходной модели относительно реальности.

## 8. Сквозной контрактный цикл

1. Зафиксировать intended use и точные revisions.
2. Получить owner receipts и определить канонические источники.
3. Разделить referent, artifact, version, view, process и concept.
4. Выбрать тип correspondence relation.
5. Зафиксировать scope, valid time, units, frames, scale and resolution.
6. Получить provenance и transformation lineage.
7. Построить property mapping и invariant/loss profiles.
8. Проверить независимость свидетельств и альтернативы.
9. Запустить owner validators и получить version-pinned receipts.
10. Сформировать decision per property, а не единый нерасшифрованный score.
11. Сохранить ограничения, конфликты и запрещённые выводы.
12. При изменении canonical records передать typed delta в AL-510.
13. Архивировать dossier и условия повторной проверки.

## 9. Тридцать процедур AL513.01–AL513.30

### AL513.01 — Зафиксировать задачу сопоставления
Определить intended use, объект исследования, домен, временной диапазон, требуемые решения и последствия ошибочного сопоставления. Ограничить dossier конкретной парой или набором версий представлений; не создавать глобальную задачу идентификации.

### AL513.02 — Получить version-pinned owner receipts
Запросить у AL-199 RepresentationRecord, perspective, transformation chain и RealityStatus; у AL-116 — identity hypotheses; у AL-055 — semantic entity/concept refs; у AL-113 — временные state snapshots; у AL-510 — change dossier, если имеется. Сохранить exact IDs, revisions, timestamps и authority.

### AL513.03 — Разделить типы идентичности
Для каждого элемента явно различить physical referent identity, logical entity identity, representation artifact identity, representation-version identity, view identity, component identity и event/process identity. Не выводить один тип из другого.

### AL513.04 — Определить носитель и референт
Установить, описывает ли запись физический объект, цифровой артефакт, модель, документ, измерение, изображение, концепт, процесс или воображаемый объект. Зафиксировать relation к referent без подмены представления самим объектом.

### AL513.05 — Классифицировать связь представлений
Выбрать точное отношение: depicts, represents, derived_from, generated_from, view_of, conforms_to, approximates, equivalent_in_scope, partially_corresponds, supersedes, version_of, component_of, assembled_from или unresolved. Не использовать generic same_as для всех случаев.

### AL513.06 — Зафиксировать scope эквивалентности
Определить домен, свойства, единицы, координатную систему, временную валидность, допущения, допустимую погрешность и исключения, в пределах которых два представления могут считаться эквивалентными.

### AL513.07 — Построить карту свойств
Сопоставить свойства и отношения источника и цели: exact, transformed, aggregated, derived, approximated, omitted, contradicted, unavailable или unknown. Для каждой связи сохранить направление и provenance.

### AL513.08 — Проверить идентификаторы и aliases
Сопоставить устойчивые ID, serial/tag numbers, product/part identifiers, document IDs, external aliases и временные ключи. Имя, файл, hash, embedding или геометрическое сходство сами по себе не доказывают идентичность referent.

### AL513.09 — Проверить происхождение и derivation
Восстановить цепочку entity–activity–agent: какие версии использованы, какая операция породила производное представление, какие параметры и программные версии действовали, что было вручную изменено.

### AL513.10 — Проверить временную совместимость
Сопоставить valid time, observation time, creation time, revision time и retrieval time. Представления одного объекта в разные периоды не объявлять противоречивыми без проверки реального изменения и временной области.

### AL513.11 — Проверить пространственную и координатную совместимость
Получить frame, origin, axes, handedness, units, scale, transform version и uncertainty от AL-199. Не выполнять собственное преобразование координат; блокировать сравнение при несовместимых frames или недоступной transform lineage.

### AL513.12 — Квалифицировать масштаб и разрешение
Определить пространственное, временное, числовое и семантическое разрешение каждого представления. Зафиксировать детали, которые исчезают при агрегации, дискретизации, упрощении или визуализации.

### AL513.13 — Проверить геометрическое соответствие
Для геометрических артефактов получить owner-computed сравнения поверхностей, топологии, размеров, допусков и систем координат. Отличать геометрическую эквивалентность от функциональной, производственной и физической идентичности.

### AL513.14 — Проверить структурное и композиционное соответствие
Сопоставить состав, части, сборочные отношения, версии компонентов и конфигурацию. Проверить, не изменились ли границы объекта, комплектность или структура изделия между представлениями.

### AL513.15 — Проверить функциональное соответствие
Сопоставить назначение, функции, режимы, входы/выходы и ограничения. Одинаковая геометрия не гарантирует одинаковую функцию; функциональная эквивалентность не гарантирует идентичность физического экземпляра.

### AL513.16 — Проверить измерительные представления
Проверить измеряемую величину, операциональное определение, метод, прибор, калибровку, единицы, неопределённость и диапазон. Не сравнивать числа без размерностей и не считать визуально одинаковые значения метрологически эквивалентными.

### AL513.17 — Проверить семантическую эквивалентность
Сопоставить понятия, предикаты, отрицание, модальность, кванторы, qualifiers, domain и temporal scope через AL-055/171. Лексическая близость и одинаковые labels не являются доказательством совпадения смысла.

### AL513.18 — Проверить соответствие между модальностями
Связать текст, чертёж, CAD, фото, видео, point cloud, измерения, телеметрию и симуляцию только через owner-qualified references. Сохранять modality-specific omissions, ambiguity и conflict.

### AL513.19 — Классифицировать изменения объекта
Различить состояние изменилось; часть заменена; объект отремонтирован; объект разделён/собран; экземпляр уничтожен/создан; изменилось только представление; изменился метод измерения; неизвестно. Для физической истории требовать evidence и owner decision.

### AL513.20 — Классифицировать изменения представления
Различить форматную конверсию, смену проекции, повышение/снижение разрешения, упрощение, редактирование, параметрическую ревизию, переименование, повторную реконструкцию и новую модель. Указать, какие свойства могли измениться.

### AL513.21 — Проверить сохраняемые инварианты
Для конкретного преобразования получить заранее заданный invariant profile: единицы, топология, размеры, отношения, ограничения, функциональные свойства или иные релевантные характеристики. Не объявлять все свойства инвариантными.

### AL513.22 — Проверить допустимые потери
Сформировать loss profile: отброшенные детали, округление, агрегация, неопределённые участки, скрытые части, пропущенные атрибуты, потерянные связи и невозможность обратного преобразования. Loss не маскируется как эквивалентность.

### AL513.23 — Проверить обратимость преобразования
Получить owner receipt о том, является ли преобразование обратимым, условно обратимым или необратимым. Указать остаточную ошибку и утраченные степени свободы; не обещать восстановление исходника из lossy derivative.

### AL513.24 — Сформировать альтернативные соответствия
Сохранить competing mappings: тот же referent, близкий аналог, компонент другого объекта, новая версия, независимый экземпляр, частичное соответствие и unresolved. Не выбирать единственный вариант при недостаточном основании.

### AL513.25 — Проверить независимость подтверждений
Определить, не происходят ли сравниваемые представления из одного исходного файла, одного сканирования, одной CAD-модели, одной калибровки или одной модели. Производные артефакты не считать независимой репликацией.

### AL513.26 — Сформировать challenge set
Подготовить пары, которые должны быть различены: одинаковая форма/разные объекты; один объект/разные ракурсы; один объект/разные версии; похожие детали; изменённая геометрия; смена масштаба; потеря единиц; несовпадающие временные состояния.

### AL513.27 — Выполнить контрактные проверки владельцами
Запросить только результаты соответствующих owner validators: AL-199 для frame/lineage, AL-116 для physical identity, AL-055/171 для semantic/reference mapping, AL-113 для state/time, AL-041 и профильных инженеров для model adequacy. Не выполнять эти движки повторно.

### AL513.28 — Сформировать scoped correspondence decision
Выдать тип связи, область, поддержанные/неподдержанные свойства, evidence refs, неопределённость, альтернативы, запрещённые выводы, дату и версии. Если доказательств недостаточно — оставить PARTIAL или UNRESOLVED.

### AL513.29 — Передать semantic delta и пересмотр
Если выявлена новая версия, смена состава, изменение свойств или ошибочное mapping, подготовить owner-routed delta для AL-510. Не обновлять canonical Entity, RepresentationRecord, WorldState или ontology самостоятельно.

### AL513.30 — Архивировать dossier и reopen triggers
Сохранить входные snapshots, receipts, decisions, reviewer, lineage, unresolved items и triggers повторной проверки: новые измерения, изменившийся объект, новая версия стандарта, исправление source, transform или owner model.

## 10. Примеры корректного рассуждения

### 10.1 Один двигатель: фотография, CAD, чертёж и физический экземпляр

Фотография может изображать конкретный двигатель, CAD — проектную конфигурацию, чертёж — нормативно заданную геометрию, измерения — состояние экземпляра на дату измерения. Все четыре представления могут ссылаться на один референт, но не обязаны быть эквивалентны. CAD может описывать design intent, а не as-built состояние; фотография не подтверждает внутренние размеры; чертёж может иметь допуски, а не фактические значения.

### 10.2 Один артефакт в разных масштабах

Упрощённая модель может сохранять внешние габариты, но терять резьбу, фаски, микрогеометрию и контактные поверхности. Она эквивалентна исходнику только для тех расчётов/задач, где эти свойства не влияют на результат и это отдельно проверено.

### 10.3 Один объект во времени

Две версии CAD, созданные до и после замены подшипника, могут быть версиями одного design artifact, но описывать разные конфигурации изделия. Физический экземпляр может оставаться тем же после ремонта, но его component lineage изменится. Решение о непрерывности физического экземпляра принадлежит AL-116/AL-113, а не similarity score.

### 10.4 Разные объекты с одинаковой геометрией

Два изделия, изготовленные по одному чертежу, могут быть геометрически эквивалентны в допуске, но оставаться разными физическими экземплярами. Product type, design definition и manufactured individual нельзя сливать.

### 10.5 Разные представления и общий источник

Скриншот CAD, экспортированная mesh и отчёт, построенный из той же модели, не являются тремя независимыми подтверждениями правильности геометрии. Это три производных представления одной исходной гипотезы.

## 11. Ошибки, угрозы и восстановление

- **False identity merge:** откатить mapping candidate; запросить AL-116; сохранить обе ветви.
- **False split:** не объединять канонические Entity локально; передать evidence владельцу identity.
- **Version confusion:** заморозить revisions и временные границы; пересоздать case.
- **Frame mismatch:** остановить геометрическое сравнение; запросить AL-199/173 transform receipt.
- **Unit mismatch:** пометить NOT_COMPARABLE; повторить сравнение после owner-approved normalization.
- **Lossy conversion hidden:** создать/обновить LossProfile; запретить claims о полном восстановлении.
- **Common-source confirmation:** понизить независимость evidence; запросить независимый канал.
- **Scope leakage:** отозвать широкое заключение; оставить только доказанную область.
- **Temporal contradiction:** проверить valid time и состояние объекта; не усреднять разные моменты.
- **Representation mistaken for reality:** вернуть RealityStatus и применить AL-512.
- **Unauthorized canonical mutation:** остановить handoff; направить в AL-510 governance.
- **Stale owner receipt:** переоткрыть case; не переносить решение на новые revisions автоматически.

## 12. Псевдокод

```text
function assess_correspondence(source_ref, target_ref, intended_use):
    source = resolve_owner_record(source_ref)
    target = resolve_owner_record(target_ref)

    require_exact_revision(source)
    require_exact_revision(target)

    owner_receipts = collect_identity_lineage_semantic_state_receipts(
        source, target, intended_use
    )

    identity_kinds = separate_identity_dimensions(source, target)
    relation_candidates = classify_representation_relations(
        source, target, owner_receipts
    )

    scope = declare_equivalence_scope(
        domain, time, units, frames, resolution,
        operating_conditions, tolerances, exclusions
    )

    property_map = request_property_correspondence(
        source, target, scope, owner_receipts
    )
    invariants = request_owner_invariant_profile(
        transformation_chain, property_map, scope
    )
    losses = request_owner_loss_profile(
        source, target, transformation_chain
    )

    alternatives = preserve_competing_correspondence_hypotheses()
    independence = inspect_shared_provenance_and_dependencies()
    challenge = build_contrastive_challenge_set()

    validations = request_owner_validators(
        identity, semantics, geometry, metrology,
        frames, lifecycle, model_adequacy
    )

    decision = produce_scoped_per_property_decision(
        relation_candidates, property_map, invariants,
        losses, alternatives, independence, challenge, validations
    )

    prohibit_unsupported_inferences(decision)
    emit_versioned_decision_receipt(decision)

    if canonical_semantics_or_lineage_changed:
        route_typed_delta_to_AL510()

    return decision
```

## 13. Требования к зрелости и приемке

- **S0 — концептуально:** термины и границы владельцев заданы.
- **S1 — специфицировано:** структуры, процедуры, инварианты, статусы и сценарии описаны.
- **S2 — contract-tested:** валидаторы owner adapters проходят искусственные и реальные test fixtures.
- **S3 — empirically validated:** заявленные классы correspondence проверены на независимых размеченных данных в указанном domain.
- **S4 — operationally governed:** revisions, provenance, approvals, rollback и reopen triggers работают в production-like условиях.

Наличие этой спецификации означает только документальный уровень. Ни один сценарий не считается пройденным без фактического исполнения и сохранённого результата.

## 14. Governance и запреты

AL-513 не вправе:
- создавать, сливать, разделять или переназначать canonical physical Entity;
- изменять canonical RepresentationRecord, ontology, claims, WorldState, SQL или память;
- утверждать, что цифровое представление точно отражает физический объект без отдельной валидации;
- объявлять свойства инвариантными вне профиля и области;
- восстанавливать потерянную информацию из lossy derivative как факт;
- превращать similarity score в identity proof;
- считать производные представления независимыми подтверждениями;
- самостоятельно запускать измерения, сканирование, производство или иные физические действия;
- обходить AL-510, owner approvals, AL-087 или safety governance.

## 15. Научные и инженерные основания

Спецификация использует существующие идеи provenance, ontology of continuants/occurrents, product lifecycle/configuration management и digital-thread representation linking. Они дают основу для моделирования происхождения, версий, отношений и изменений, но не являются доказательством готовности реализации IThink.

Ключевые источники подробно зарегистрированы в Research 101.

## 16. Следующие шаги

1. Проверить совместимость CRCC с RepresentationRecord AL-199 без копирования его полей в новый canonical store.
2. Уточнить owner adapters для AL-116, AL-055, AL-171 и AL-113.
3. Подготовить fixture library с одинаковыми/различными объектами, разными revisions и controlled lossy transformations.
4. Отдельно проверить геометрическую, семантическую, функциональную и метрологическую эквивалентность.
5. Реализовывать только после отдельного решения по storage schema, permissions и validation ownership.


## AL-514 interface contract — context-dependent property significance

AL-513 remains owner of scoped cross-representation identity, property correspondence, invariant profiles, loss profiles and representation-version equivalence. AL-514 consumes exact PropertyCorrespondenceRecord and CorrespondenceDecisionReceipt revisions to ensure that a property mapped across CAD, drawing, scan, measurement or simulation is the same typed property within a declared scope. AL-514 does not repeat representation matching, geometric comparison, measurement qualification or transformation lineage. If the mapping is partial, lossy, stale or unresolved, the significance dossier preserves that limitation.


## AL-530 interface — cross-representation identity and invariance

AL-513 remains owner of cross-representation identity, correspondence, invariant profiles and loss assurance for concrete artifacts/referents. AL-530 supplies composition-level semantic obligations and novel-combination tests; it must consume AL-513 receipts rather than create a competing correspondence ledger. Shared topic or structural similarity is not identity.


## AL-148 interface contract — canonicalization evidence versus correspondence assurance

AL-513 remains owner of cross-representation correspondence dossiers, referent/representation identity distinctions, invariant/loss profiles and scoped correspondence decisions. Existing AL-148 supplies typed normal-form artifacts, transformation contracts, deterministic rewrite traces, source lineage and declared semantic-equivalence claims. AL-513 consumes those artifacts as evidence; it independently qualifies whether the requested correspondence or equivalence claim is supported for the declared properties, context, time, scale and intended use.

AL-148 canonicalization does not replace AL-513 assurance. Byte equality, canonical digest equality, deterministic replay, alpha-equivalence or structural equivalence cannot be promoted automatically to referent identity or stronger semantic equivalence. AL-513 may return PARTIAL, UNRESOLVED or CONFLICT even when each representation is individually well-formed and deterministically serialized. AL-513 does not rerun or take ownership of the AL-148 canonicalizer.
