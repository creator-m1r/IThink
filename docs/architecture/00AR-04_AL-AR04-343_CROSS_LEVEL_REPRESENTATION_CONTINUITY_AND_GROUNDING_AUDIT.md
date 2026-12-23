# AL-AR04-343 — Cross-Level Representation Continuity & Grounding Audit

**ID:** AL-AR04-343  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-342  
**Research:** 42  
**Validation:** EXP-255  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Architecture invariant:** one Cognitive Identity, one shared Working State, one canonical semantic system, one governed memory system and owner-controlled abstraction hierarchy. AL-343 is a read-only cross-owner transition auditor, not a second concept engine or hierarchy manager.

---

## 1. Назначение

AL-343 проверяет непрерывность смысла при переходах между уровнями представления единого цифрового мозга IThink.

Ключевой вопрос:

**Когда IThink переходит от конкретного наблюдения к признаку, от признака к понятию, от понятий к отношениям, от отношений к механизму, от механизма к принципу или от принципа к междисциплинарной модели — можно ли проследить, что именно было сохранено, что обобщено, что потеряно, при каких условиях переход допустим и что можно обоснованно восстановить обратно?**

AL-343 не создаёт сами абстракции. Он проверяет непрерывность межсистемных переходов между уже существующими владельцами.

## 2. Почему необходим отдельный слой

В IThink уже имеются компетенции:
- AL-241 — формирование понятий и гипотез скрытых переменных;
- AL-133 — обнаружение инвариантов и многоуровневое обобщение;
- AL-134 — рекурсивное рассуждение и композиция абстракций;
- AL-326 — governance иерархии, инвариантов, applicability, abstraction loss и выбора уровня;
- AL-055 — semantic identity, concept/entity alignment и versioned meaning;
- AL-340 — происхождение доказательств и непрерывность claim lineage.

Эти владельцы решают собственные задачи, но для общей архитектуры нужен сквозной аудит того, что произошло *между* их представлениями.

Пример разрыва:
1. Исходный эксперимент наблюдает эффект только при определённой температуре и диапазоне давления.
2. Механизм формируется с потерей температурного ограничения.
3. Принцип получает формулировку без исходной области применимости.
4. Междисциплинарная аналогия переносит принцип в другую область.
5. Ответ использует новое утверждение как универсальное.

Каждый локальный алгоритм мог корректно выполнить собственную операцию, но сквозной смысл изменился. AL-343 обнаруживает именно такие разрывы.

## 3. Архитектурная граница и владельцы

| Владелец | Каноническая ответственность | Контракт AL-343 |
|---|---|---|
| AL-241 | создание и развитие понятий | читает concept candidates и source mappings |
| AL-133 | поиск инвариантов и обобщений | читает generalization mapping и counterexamples |
| AL-134 | композиция иерархических моделей | читает composition/level transition manifests |
| AL-326 | abstraction governance, applicability, loss, transfer level | читает verdicts и loss records |
| AL-055 | semantic identity, ontology, versioned meaning | читает identity refs и semantic constraints |
| AL-340 | evidence provenance, claim lineage, research object continuity | проверяет ссылки и lineage совместно с владельцем |
| AL-043/054/261 | evidence extraction, synthesis and evaluation | получает только ссылки на исходные evidence packages |
| AL-274 | формирование живого ответа | может запросить аудит цепочки использованных представлений |

AL-343 не:
- формирует понятия или определения;
- открывает скрытые переменные;
- ищет инварианты вместо AL-133/326;
- строит или перестраивает иерархии вместо AL-134/326;
- решает истинность гипотез;
- управляет онтологией и идентичностью понятий;
- создаёт второй evidence/provenance store;
- выбирает уровень абстракции вместо AL-326;
- самостоятельно исправляет mapping;
- переписывает source data или owner records;
- генерирует отсутствующие конкретные детали;
- объявляет аналогию причинностью;
- делает абстракцию универсальной только из-за её высокого уровня.

## 4. Исследовательские основания и пределы переноса

Research 42 объединяет семь оснований:

1. Различные типы абстракции: отбор признаков, категоризация, выделение отношений и общих правил.
2. Контекстная зависимость понятий и представлений.
3. Структурное соответствие в аналогиях, отличное от поверхностного сходства.
4. Многоуровневые и рекурсивно координируемые абстракции.
5. Формальные отношения abstraction/concretization и различие soundness/completeness/exactness.
6. Представление схем и абстракций как спектра отношений, а не обязательной отдельной памяти.
7. Графовые структуры для интеграции типизированных знаний.

Формальная теория abstract interpretation применима только там, где действительно определены concrete domain, abstract domain, частичный порядок и функции отображения. Нельзя объявлять естественно-языковое понятие sound по Galois connection только потому, что в документе упомянуты `alpha` и `gamma`.

## 5. Терминология

- **Concrete representation:** представление конкретного наблюдения, объекта, события, измерения, документа или случая.
- **Attribute abstraction:** отбор и обобщение отдельных признаков конкретных экземпляров.
- **Categorical abstraction:** формирование категории и критериев принадлежности.
- **Relational abstraction:** сохранение структуры отношений, ролей и ограничений.
- **Process/mechanism representation:** описание процесса или механизма с явно указанным доказательным основанием.
- **Principle/model abstraction:** более общий принцип или модель, применимая к ограниченному набору случаев.
- **Cross-domain mapping:** соответствие структур между разными областями знаний.
- **Forward mapping:** отображение конкретного представления в абстрактное.
- **Reverse concretization:** отображение абстрактного представления в множество допустимых конкретизаций или исходные ссылки.
- **Abstraction loss:** детали, которые были удалены, объединены, обобщены или стали недоступны на более абстрактном уровне.
- **Mapping soundness:** корректность отображения относительно явно определённых доменов и условий.
- **Mapping exactness:** отсутствие потери относительно объявленного критерия точности.
- **Applicability envelope:** контекст и ограничения, внутри которых допустимо использовать абстракцию.
- **Transition continuity:** сохранение идентичности, смысла, происхождения, ограничений и эпистемического статуса на переходе.

## 6. Модель перехода

### 6.1. CrossLevelTransitionManifest

```text
CrossLevelTransitionManifest {
  transition_id,
  source_owner,
  source_ref,
  source_revision,
  target_owner,
  target_ref,
  target_revision,
  transition_type,
  semantic_object_type,
  source_domain,
  target_domain,
  task_context,
  temporal_scope,
  perspective,
  unit_contract,
  forward_mapping_ref,
  reverse_mapping_ref,
  abstraction_loss_ref,
  applicability_ref,
  epistemic_status_ref,
  evidence_lineage_ref,
  mapping_version,
  declared_guarantees,
  created_at
}
```

Manifest — обменный контракт, не новая canonical сущность знаний. Его владелец и хранение определяются вызывающей системой и текущим владельцем перехода.

### 6.2. Forward mapping

`ForwardMapping` описывает:
- source component refs;
- target component refs;
- relation type;
- mapping direction;
- mapping rule/version;
- retained attributes and relations;
- aggregated components;
- omitted components;
- approximation semantics;
- declared scope;
- evidence and validation refs.

### 6.3. Reverse concretization

`ReverseConcretizationContract` имеет один из типов:
- `EXACT_INVERSE` — точное восстановление доказано в заявленном домене;
- `SET_VALUED` — возвращается множество допустимых concrete cases;
- `CONSTRAINED_TEMPLATE` — возвращается структура с незаполненными переменными;
- `SOURCE_REFERENCE_RETRIEVAL` — возвращаются исходные refs без реконструкции;
- `PARTIAL` — восстанавливается только часть;
- `NOT_INVERTIBLE` — отображение необратимо;
- `UNKNOWN` — контракт не определён.

AL-343 не заменяет один тип другим по удобству. Например, из абстрактного принципа нельзя сгенерировать точное исходное измерение, если оно не сохранено.

### 6.4. AbstractionLossRecord

Содержит:
- lost component refs;
- generalized component refs;
- reduced precision;
- omitted temporal resolution;
- removed conditions;
- collapsed categories;
- unrepresented exceptions;
- unavailable source links;
- unresolved uncertainty;
- recovery method, если он подтверждён;
- irreversibility status;
- owner and revision.

Отсутствие записи о потерях не означает, что потерь не было.

### 6.5. TransitionVerdict

Допустимые статусы:
- `CONTINUOUS` — проверенная непрерывность в declared scope;
- `CONTINUOUS_WITH_DECLARED_LOSS` — переход корректен с явно зафиксированными потерями;
- `PARTIAL` — часть соответствий отсутствует;
- `UNSOUND` — найдено нарушение declared mapping guarantee;
- `UNGROUNDED` — соответствие не подтверждено исходными структурами;
- `STALE` — исходная/целевая версия изменилась;
- `INCOMPATIBLE` — несовместимы контракты или семантика;
- `INSUFFICIENT_EVIDENCE` — доказательств недостаточно.

Ни один статус не утверждает универсальную истинность целевой абстракции.

## 7. Формальная проверка соответствия

### 7.1. Проверка forward mapping

Для каждого target component должен быть известен:
- один или несколько source components;
- тип связи;
- mapping rule;
- причина агрегации;
- сохранённые ограничения;
- удалённые детали;
- evidence/owner refs.

Orphan target component без объяснимого происхождения получает `UNGROUNDED` или `PARTIAL`.

### 7.2. Проверка reverse mapping

Для каждого source component определяется:
- восстановим ли он непосредственно;
- можно ли восстановить только класс допустимых экземпляров;
- можно ли восстановить только шаблон;
- доступна ли исходная ссылка;
- является ли потеря необратимой.

Нельзя оценивать обратимость по качеству сгенерированного текста. Обратимость определяется mapping contract и проверяемыми данными.

### 7.3. Round-trip

Для объявленного exact mapping проверяются:
- `source → abstract → source`;
- `abstract → concrete → abstract`.

Для приближённого mapping сравнение выполняется с declared equivalence relation, а не с буквальным равенством.

Если равенство не достигается, результат не скрывается: фиксируются остаток, потеря точности и причина.

### 7.4. Formal soundness

Если owner объявляет Galois connection, необходимо проверить:
- concrete domain (C);
- abstract domain (A);
- partial orders (sqsubseteq_C), (sqsubseteq_A);
- monotonicity of (alpha) and (gamma);
- adjunction condition;
- declared soundness direction;
- assumptions and scope.

Если любой элемент не определён, AL-343 возвращает `FORMAL_GUARANTEE_NOT_ESTABLISHED`. Для эвристических/эмпирических отображений используются соответствующие, более слабые labels.

## 8. Жизненный цикл аудита

`REQUESTED → OWNER_RESOLUTION → SCOPE_SNAPSHOT → CONTRACT_VALIDATION → SEMANTIC_OBJECT_ALIGNMENT → FORWARD_MAPPING_CHECK → REVERSE_MAPPING_CHECK → LOSS_AND_UNCERTAINTY_CHECK → PROVENANCE_CHECK → CROSS_DOMAIN_CHECK → VERDICT → OWNER_HANDOFF → REPORTED`.

Альтернативные исходы:
- `PARTIAL_INPUT`;
- `INCOMPATIBLE_SCHEMA`;
- `STALE_SNAPSHOT`;
- `INSUFFICIENT_EVIDENCE`;
- `REJECTED_SCOPE`;
- `OWNER_UNAVAILABLE`;
- `FAILED`.

## 9. Алгоритмы AL343.01–AL343.36

### AL343.01 — Приём пакета перехода

Получить CrossLevelTransitionManifest от существующего owner; проверить source/target refs, mapping id, scope, versions и declared transition type.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.02 — Проверка полномочий и владельца

Проверить, что source и target принадлежат ожидаемым canonical owners, а audit caller имеет read-only доступ.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.03 — Фиксация снимка исходного и целевого уровней

Зафиксировать immutable revisions обоих представлений и их owner manifests; изменение во время аудита переводит результат в STALE_SNAPSHOT.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.04 — Типизация перехода

Различить instance-to-attribute, instance-to-category, attribute-to-rule, relation-to-mechanism, model-to-principle, domain-to-cross-domain и обратные переходы.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.05 — Определение семантического объекта соответствия

Установить, что именно сопоставляется: сущность, свойство, отношение, процесс, ограничение, механизм, закон, модель или целевой вывод.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.06 — Проверка granularity contract

Сверить гранулярность source/target, перечисленные сохранённые детали и намеренно исключённые детали; не считать уровень ordinal числом без owner definition.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.07 — Проверка контекста и назначения

Сопоставить domain, task, temporal scope, perspective, conditions, units и intended use; несовместимость фиксировать явно.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.08 — Проверка исходного смысла

Сверить source definition, qualifiers, polarity, modality, quantifiers, negation, causal status и uncertainty с source owner record.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.09 — Проверка атрибутивного отбора

Для attribute abstraction проверить, какие признаки сохранены, исключены, обобщены или преобразованы, и почему каждый выбор разрешён mapping contract.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.10 — Проверка категориального перехода

Проверить category membership criteria, necessary/sufficient conditions если заявлены, positive/negative/boundary examples и unresolved membership.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.11 — Проверка реляционного соответствия

Проверить relation type, argument roles, directionality, cardinality, temporal ordering и constraints; сходство имён не достаточно.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.12 — Проверка процессно-механистического перехода

Проверить, не превращена ли последовательность наблюдений в механизм без промежуточного объяснения и причинных свидетельств.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.13 — Проверка forward mapping

Проверить source→target mapping, coverage, omitted components, aggregation rules и declared approximation direction.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.14 — Проверка reverse mapping

Проверить target→source concretization contract: exact inverse, set-valued reconstruction, constrained template, representative examples или NOT_INVERTIBLE.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.15 — Проверка round-trip

Сопоставить source→target→source и target→source→target; проверить соответствие заявленным exactness/soundness claims.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.16 — Проверка домена отображения

Убедиться, что source/target domains и допустимые значения mapping определены; значения вне домена отклонять или маркировать OUT_OF_DOMAIN.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.17 — Проверка порядка и ограничений

Если owner заявляет formal abstract interpretation, проверить posets, order relations, monotonicity и declared α/γ contract; иначе запретить перенос formal soundness label.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.18 — Проверка soundness claim

Проверить, что абстрактное утверждение не исключает допустимые concrete cases в пределах заявленного soundness contract.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.19 — Проверка completeness/exactness claim

Отделить sound over-approximation от completeness и exact reconstruction; exactness признавать только по соответствующему доказательству.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.20 — Учёт abstraction loss

Получить AbstractionLossRecord от owner; проверить lost attributes, relations, resolution, temporal detail, exceptions и unresolved portions.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.21 — Проверка компенсируемости потерь

Проверить, какие потери обратимы по source references, а какие невосстановимы; запрещено восполнять отсутствующие данные правдоподобным текстом.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.22 — Проверка исключений и пограничных случаев

Сопоставить exception sets, boundary examples, counterexamples и excluded populations между уровнями.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.23 — Проверка инвариантов перехода

Получить invariant/applicability verdict от AL-326; не переоткрывать поиск инвариантов и не подменять владельца governance.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.24 — Проверка epistemic status

Сверить observed/inferred/hypothesized/simulated/derived/validated status и запретить повышение статуса при переходе уровней.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.25 — Проверка uncertainty propagation

Проверить, как неопределённость, диапазоны, альтернативы и конфликтные версии перенесены в target и обратно.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.26 — Проверка cross-domain structural mapping

Для междисциплинарного перехода проверить typed relation alignment, role mapping, boundary conditions и source domain semantics.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.27 — Обнаружение surface-similarity substitution

Выявить совпадение терминов/формы без подтверждённого структурного соответствия; пометить ANALOGY_UNGROUNDED.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.28 — Проверка отрицательного переноса

Проверить известные различия, контрпримеры и условия, при которых перенос становится недопустимым.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.29 — Проверка независимости подтверждений

Сверить evidence lineage и исключить circular support, duplicated source claims и подтверждение через собственную производную проекцию.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.30 — Проверка переносимости между контекстами

Сверить target applicability envelope, context drift, domain shift и ограничения внешней применимости; решение остаётся у AL-326.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.31 — Проверка provenance continuity

Сопоставить source refs, transformation activity, responsible owner, version chain и evidence refs с AL-340; не создавать второй provenance store.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.32 — Проверка межвладельческой совместимости

Проверить schema version, identity references, relation vocabulary, unit systems, timestamps и semantic contract между owners.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.33 — Обнаружение разрыва цепочки

Найти отсутствующие source/target links, unmapped components, orphan nodes, stale refs и потерянные intermediate mappings.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.34 — Формирование transition verdict

Сформировать scoped verdict: CONTINUOUS, CONTINUOUS_WITH_DECLARED_LOSS, PARTIAL, UNSOUND, UNGROUNDED, STALE или INSUFFICIENT_EVIDENCE.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.35 — Подготовка owner handoff

Передать конкретные discrepancies владельцам AL-241/133/134/326/055/340; не редактировать их canonical data и не исправлять mapping самостоятельно.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.

### AL343.36 — Формирование воспроизводимого аудита

Собрать manifest, проверенные contracts, discrepancies, loss ledger, uncertainty, reason codes и output hashes; завершить без side effects.

**Выход:** типизированный audit observation с source/target refs, revisions, provenance, uncertainty, reason codes и declared applicability. Алгоритм не исправляет canonical данные владельцев.


## 10. Инварианты INV343-01–INV343-44

- **INV343-01:** Каждый audit имеет точный scope, snapshot revision и transition id.
- **INV343-02:** AL-343 является read-only межсистемным аудитором и не изменяет canonical owner state.
- **INV343-03:** AL-343 не создаёт вторую систему концептов, иерархий, онтологий или долговременной памяти.
- **INV343-04:** Формирование понятия остаётся за AL-241 и его подтверждёнными владельцами.
- **INV343-05:** Обнаружение инвариантов и обобщений остаётся за AL-133 и AL-326.
- **INV343-06:** Рекурсивная композиция моделей остаётся за AL-134.
- **INV343-07:** Governance abstraction candidate, applicability и abstraction loss остаётся за AL-326.
- **INV343-08:** Semantic identity, ontology и versioned meaning остаются за AL-055.
- **INV343-09:** Evidence provenance и claim lineage остаются за AL-340.
- **INV343-10:** AL-343 проверяет переходы между owners, а не заменяет их внутренние алгоритмы.
- **INV343-11:** Каждый переход имеет явно объявленный тип и семантический объект.
- **INV343-12:** Уровень абстракции не считается универсальной ordinal величиной без owner-defined semantics.
- **INV343-13:** Цель/контекст использования сохраняется при переходе.
- **INV343-14:** Domain, temporal scope, perspective, units и conditions не теряются молча.
- **INV343-15:** Negation, polarity, modality, quantifiers и causal status сохраняются.
- **INV343-16:** Category membership не выводится только из лексического сходства.
- **INV343-17:** Relational mapping сохраняет тип, направление и роли аргументов.
- **INV343-18:** Последовательность наблюдений не превращается автоматически в механизм или причинность.
- **INV343-19:** Forward mapping и reverse mapping имеют отдельные контракты.
- **INV343-20:** Обратное отображение не объявляется точным без доказательства exactness.
- **INV343-21:** Set-valued concretization не сводится к одной выдуманной исходной сущности.
- **INV343-22:** Abstraction loss фиксируется полностью, включая неизвестные потери.
- **INV343-23:** Потерянная деталь не реконструируется генеративным заполнением без источника.
- **INV343-24:** Soundness, completeness и exactness — разные статусы.
- **INV343-25:** Формальные гарантии Galois connection разрешены только при определённых доменах, порядках и отображениях.
- **INV343-26:** Если формальные предпосылки не выполнены, mapping маркируется heuristic/empirical, без formal guarantee.
- **INV343-27:** Unknown не равен false, zero, absent или доказанному отсутствию.
- **INV343-28:** Epistemic status не повышается при переходе на более абстрактный уровень.
- **INV343-29:** Uncertainty и conflict не исчезают при агрегации.
- **INV343-30:** Counterexamples и excluded cases сохраняются в mapping scope.
- **INV343-31:** Cross-domain analogy требует структурного/ролевого соответствия, не только surface similarity.
- **INV343-32:** Negative transfer conditions должны быть представлены явно, если известны.
- **INV343-33:** Производный вывод не считается независимым подтверждением своего исходного mapping.
- **INV343-34:** Каждый переход сохраняет source refs, transformation activity и version chain.
- **INV343-35:** Несовместимые schema/semantic versions не объединяются молча.
- **INV343-36:** Неполная цепочка выдаёт PARTIAL/INSUFFICIENT_EVIDENCE, не PASS.
- **INV343-37:** Audit verdict не означает истинность абстрактной модели или универсальность закона.
- **INV343-38:** AL-343 не принимает решений о применимости вместо AL-326.
- **INV343-39:** AL-343 не исправляет ontology, concept definitions или hierarchy на стороне owners.
- **INV343-40:** Повторный аудит одинаковых snapshot/contracts детерминирован в declared tolerance.
- **INV343-41:** Все verdicts ограничены конкретным переходом и его declared scope.
- **INV343-42:** PASS не доказывает нейробиологическую эквивалентность человеческому мышлению.
- **INV343-43:** Временные проекции не становятся новой долговременной памятью или canonical graph.
- **INV343-44:** Любой неразрешённый discrepancy имеет owner, reason code и status.
- **INV343-45:** Любой вывод об отсутствии потерь должен опираться на проверяемое mapping evidence.

## 11. Временные read-only проекции

### 1. `TransitionManifestProjection`

source/target refs, transition type, owner ids, versions и declared scope. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

### 2. `CrossLevelCorrespondenceProjection`

сопоставление узлов, атрибутов, отношений и ролей между уровнями. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

### 3. `ForwardMappingProjection`

направленное отображение concrete→abstract с coverage и aggregation rules. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

### 4. `ReverseConcretizationProjection`

exact/set-valued/template/non-invertible reverse contract. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

### 5. `AbstractionLossProjection`

потерянные, обобщённые, скрытые и неизвестные компоненты. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

### 6. `ContextApplicabilityProjection`

domain, task, time, perspective, units и boundary conditions. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

### 7. `UncertaintyStatusProjection`

epistemic status, uncertainty ranges, alternatives и conflicts. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

### 8. `CrossDomainMappingProjection`

структурные role mappings, analogy limits и negative transfer conditions. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

### 9. `ProvenanceContinuityProjection`

source lineage, transformations, versions и evidence refs. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

### 10. `TransitionAuditProjection`

verdict, discrepancies, rejected claims, owner handoffs и audit hash. Проекция существует только в пределах аудита и не становится canonical graph или памятью.

## 12. Интеграционные контракты

### 12.1. AL-241
Получить ссылки на concept candidates, definitions, examples, boundary cases и source-to-concept mappings. Не создавать и не менять понятия.

### 12.2. AL-133
Получить generalization claims, invariant candidates, counterexamples и concrete-to-abstract correspondence. Не повторять поиск инвариантов.

### 12.3. AL-134
Получить composition graph, abstraction level transitions, recursive mappings и declared reversibility. Не строить альтернативную иерархию.

### 12.4. AL-326
Получить abstraction candidate status, applicability envelope, abstraction loss, transfer verdict и governance restrictions. AL-326 сохраняет право выбора уровня и принятия решений по применимости.

### 12.5. AL-055
Получить canonical concept/entity IDs, definitions, semantic relations, context and version constraints. Несовместимые semantic versions не склеиваются.

### 12.6. AL-340
Сверить lineage утверждений, evidence refs, transformation activities, source revisions и responsible owners. AL-343 не создаёт параллельный provenance ledger.

### 12.7. AL-274
При необходимости передать audit verdicts для проверки того, что формулировка ответа не скрывает abstraction loss и не превращает частную модель в универсальный факт.

## 13. Ошибки и защитные реакции

- Missing source mapping → UNGROUNDED.
- Missing reverse contract → UNKNOWN/NOT_INVERTIBLE, не автоматическая реконструкция.
- Removed condition → CONTINUOUS_WITH_DECLARED_LOSS либо UNSOUND, если условие было обязательным.
- Conflicting semantic version → INCOMPATIBLE.
- Missing evidence lineage → INSUFFICIENT_EVIDENCE.
- Surface similarity only → ANALOGY_UNGROUNDED.
- Circular evidence lineage → reject independence claim.
- Stale source/target revision → STALE.
- Formal guarantee without domains/orders → FORMAL_GUARANTEE_NOT_ESTABLISHED.
- Attempted owner mutation → SECURITY_VIOLATION.
- Missing uncertainty propagation → PARTIAL/UNSOUND according to declared contract.
- Unknown loss record → do not claim lossless transition.

## 14. EXP-255 — 84 сценария проверки

Полный набор сценариев находится в `docs/experiments/255_AL343_CROSS_LEVEL_REPRESENTATION_CONTINUITY_VALIDATION_PLAN.md`.

## 15. Критерии приёмки

- Все переходы имеют source/target refs, owner, revisions, type and scope.
- Все виды абстракции различаются типизированно.
- Forward and reverse mappings имеют самостоятельные контракты.
- Необратимые потери явно фиксируются.
- Round-trip tests проверяют только declared exactness/equivalence.
- Formal soundness не заявляется без формальных предпосылок.
- Context, units, temporal scope, modality, negation and uncertainty не теряются молча.
- Cross-domain mappings используют структурные роли и constraints.
- Provenance continuity сверяется с AL-340.
- Owner handoffs read-only и содержат конкретные discrepancies.
- Никакой новый canonical memory/ontology/hierarchy не создаётся.

## 16. Уровни зрелости

**L1 — текущий:** спецификация, Research 42, data contracts, 36 алгоритмов, 44 инварианта и 84 тестовых сценария.

**L2 — до реализации:**
1. Owner review AL-241, AL-133, AL-134, AL-326, AL-055 и AL-340.
2. Проверить реальные API/schema contracts и ownership.
3. Подготовить fixtures для exact, approximate, set-valued и non-invertible mappings.
4. Реализовать read-only adapters и audit engine.
5. Добавить deterministic tests и mutation-denial tests.
6. Не запускать GitHub Actions/CI на промежуточных этапах.

**L3 — независимая валидация:**
- проверить soundness на конечных доменах с формально заданными отношениями;
- проверить false-positive/false-negative detection для mapping gaps;
- проверить устойчивость к контекстным, временным и schema changes;
- оценить round-trip precision/recall отдельно от semantic truth;
- проверить отсутствие circular evidence;
- провести независимый review междоменного переноса.

**L4:** расширение допускается только после доказанной пригодности в ограниченных доменах; универсальная применимость не предполагается.

## 17. Открытые вопросы

1. Какие owner APIs уже экспортируют полные mapping manifests?
2. Где хранятся точные mapping rules и версии?
3. Какие типы переходов имеют формальные domains/orders, а какие остаются эмпирическими?
4. Как фиксировать неявный context, если исходный owner его не экспортирует?
5. Какие виды abstraction loss допустимы для конкретных классов задач?
6. Как измерять mapping coverage без универсального score?
7. Как согласовывать альтернативные valid mappings между разными научными моделями?
8. Как проверять междоменную аналогию, когда relation vocabulary несовместима?
9. Какие discrepancies должны блокировать ответ AL-274, а какие только сопровождаться оговоркой?
10. Как обеспечивать совместимость старых mapping versions после изменения canonical concepts?

## 18. Итоговый архитектурный контракт

AL-343 отвечает только на вопрос:

**«Сохранилась ли проверяемая связь между исходным конкретным представлением и производным абстрактным представлением; какие детали, условия, ограничения и неопределённости были сохранены или потеряны; насколько допустим обратный переход; и можно ли проследить происхождение каждого соответствия?»**

Он не создаёт новые знания и не решает, какой уровень абстракции выбрать. Он проверяет, что единый разум, переходя между масштабами понимания, не теряет связь с исходными основаниями.

**Главный принцип:** чем выше уровень обобщения, тем важнее сохранять точные ссылки на конкретные основания, условия применимости и границы того, что можно восстановить.
