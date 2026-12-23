# AL-AR04-344 — Explanatory Model Portfolio Coverage & Complementarity Audit

**ID:** AL-AR04-344  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-343  
**Research:** 43  
**Validation:** EXP-256  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

AL-344 формирует проверяемую карту покрытия явления несколькими объяснительными моделями и классифицирует отношения между ними.

Его задача — не определить победителя среди моделей, а ответить на вопросы:
- какие стороны явления описывает каждая модель;
- какие аспекты модели покрывают совместно;
- какие аспекты остаются без достаточного представления;
- какие модели дополняют друг друга;
- где модели пересекаются и потенциально конкурируют;
- где одна модель является специализированной или более детализированной;
- где модели несовместимы по предпосылкам, масштабу или назначению;
- какие условия необходимы для безопасной интеграции;
- какие отношения пока нельзя классифицировать.

**Основной принцип:** единый разум не обязан сводить всё знание к одной модели. Он обязан знать, какую сторону явления каждая модель представляет, где заканчивается её применимость и как она соотносится с другими моделями.

## 2. Архитектурная проблема

Один объект исследования может требовать нескольких моделей:
- геометрической модели формы;
- кинематической модели движения;
- динамической модели сил;
- тепловой модели;
- статистической модели наблюдений;
- причинной модели механизмов;
- функциональной модели назначения;
- агентной/поведенческой модели;
- модели управления;
- модели на другом масштабе или уровне организации.

Они не обязательно конкурируют. Модель движения может дополнять тепловую модель; две динамические модели могут конкурировать в общей области; одна модель может быть специализированной для ограниченного режима; две модели могут использовать несовместимые идеализации.

Если IThink заранее выбирает одну модель, он рискует потерять объяснительные аспекты. Если он без проверки объединяет все модели, он рискует получить несовместимую систему предпосылок.

AL-344 вводит task-scoped портфельный аудит, не создавая новый canonical реестр моделей.

## 3. Существующие владельцы и границы

| Компонент | Каноническая ответственность | Что делает AL-344 |
|---|---|---|
| AL-193 | причинные семейства моделей, механизмы, идентификация и различающие предсказания | читает causal model refs и передаёт туда causal comparisons |
| AL-231 | анализ конкурирующих гипотез и матрица свидетельств | передаёт сопоставимые hypothesis/model refs |
| AL-054 | синтез свидетельств, противоречия, confidence calibration, knowledge promotion | не повторяет evidence synthesis |
| AL-272-59 | когнитивное разрешение конфликтов и evidence arbitration | передаёт конфликтные model relations |
| AL-261 | независимая оценка научных утверждений | использует только ссылки на verdicts |
| AL-340 | происхождение свидетельств и зависимостей | сверяет source/data lineage |
| AL-326 | abstraction governance и applicability | получает applicability references |
| AL-343 | continuity между уровнями представления | использует mapping continuity refs |
| AL-344 | task-scoped model portfolio coverage и typed complementarity map | единственный владелец этой производной audit projection |

AL-344 не:
- генерирует модели, гипотезы или механизмы;
- решает истинность моделей;
- вычисляет победителя;
- меняет confidence или epistemic status;
- выполняет причинную идентификацию;
- разрешает логические/эмпирические конфликты;
- синтезирует данные или объединяет likelihoods;
- автоматически сливает модели;
- создаёт постоянную память или второй canonical model registry;
- объявляет портфель полным без ограниченного universe и cutoff.

## 4. Исследовательские основания и пределы переноса

Research 43 объединяет научный плюрализм, model pluralism, computational mental models, argumentation frameworks, исследование complementary perspectives и интегративного плюрализма.

Из них следуют инженерные ограничения:
1. Модели должны рассматриваться в контексте цели и истории использования.
2. Разные модели могут быть полезны для разных аспектов одного явления.
3. Несогласованность между моделями не означает, что каждая локальная модель внутренне некорректна.
4. Дополнительная модель полезна, если добавляет различимую информацию или покрытие.
5. Интеграция требует явных мостовых предпосылок.
6. Модельная независимость не тождественна независимости источников и данных.
7. Портфельный аудит не должен превращаться в арбитраж доказательств.

Научные публикации мотивируют архитектурные гипотезы, но не доказывают, что описанный механизм будет обладать человеческим мышлением или AGI.

## 5. Терминология

- **Model portfolio:** task-scoped набор ссылок на canonical модели и их manifest snapshots.
- **Aspect:** различимая сторона/свойство/процесс/масштаб/выход явления, относящаяся к вопросу.
- **Coverage:** declared отношение модели к аспекту.
- **Complementarity:** взаимное дополнение моделей, когда каждая добавляет релевантный аспект или информацию, не представленные эквивалентно другой.
- **Overlap:** область аспектов, которую модели покрывают совместно.
- **Competition:** потенциальная конкуренция моделей в сопоставимой области вопроса и scope; фактическое разрешение принадлежит AL-193/231/272-59.
- **Specialization:** более узкая область применения или детализированная модель с дополнительными условиями.
- **Refinement:** уточнение представления в пределах объявленной связи и scope; не автоматическая замена исходной модели.
- **Redundancy candidate:** предполагаемое дублирование покрытия; не означает бесполезность или ложность модели.
- **Incompatibility:** несовместимость assumptions, units, ontology, boundary conditions или outputs, препятствующая прямому объединению.
- **Bridge assumption:** явно заданное предположение/соответствие, необходимое для связывания двух моделей.
- **Aspect taxonomy:** версия ограниченного набора аспектов, используемого для данного аудита.
- **Portfolio completeness:** покрытие заявленного aspect universe известными model manifests на заданном cutoff; не универсальная полнота знания.

## 6. Модель данных

### 6.1. PortfolioAuditRequest

```text
PortfolioAuditRequest {
  audit_id,
  target_phenomenon_ref,
  original_question_ref,
  normalized_question,
  intended_purpose,
  declared_scope,
  aspect_taxonomy_ref,
  aspect_taxonomy_version,
  candidate_model_refs[],
  candidate_universe_definition,
  source_cutoff,
  requested_at,
  requester
}
```

### 6.2. ModelManifestSnapshot

```text
ModelManifestSnapshot {
  canonical_model_ref,
  canonical_owner,
  model_version,
  model_family,
  intended_purposes[],
  target_phenomena[],
  scope,
  variables_and_entities[],
  aspects_covered[],
  outputs[],
  assumptions[],
  idealizations[],
  boundary_conditions[],
  exclusions[],
  known_limitations[],
  data_dependencies[],
  derivation_lineage[],
  applicability_ref,
  provenance_ref,
  snapshot_hash
}
```

Отсутствующие поля должны оставаться UNKNOWN/NOT_PROVIDED. AL-344 не дополняет manifest догадками.

### 6.3. AspectCoverageCell

```text
AspectCoverageCell {
  model_ref,
  aspect_ref,
  coverage_status,
  coverage_kind,
  mapping_ref,
  evidence_ref,
  scope_match,
  semantics_match,
  owner_attestation,
  limitations[],
  snapshot_hash
}
```

Допустимые coverage status:
- DIRECT;
- INDIRECT;
- PARTIAL;
- OUT_OF_SCOPE;
- UNKNOWN;
- NOT_ASSESSED;
- NOT_APPLICABLE.

UNKNOWN не равен OUT_OF_SCOPE.

### 6.4. ModelRelationRecord

```text
ModelRelationRecord {
  model_a_ref,
  model_b_ref,
  relation_type,
  compared_question_ref,
  scope_intersection,
  shared_aspects[],
  unique_aspects_a[],
  unique_aspects_b[],
  assumption_differences[],
  bridge_assumptions[],
  dependency_refs[],
  evidence_refs[],
  relation_basis,
  unresolved_conditions[],
  taxonomy_version,
  model_versions[],
  audit_revision
}
```

Relation types:
- COMPLEMENTARY;
- PARTIALLY_COMPLEMENTARY;
- OVERLAPPING;
- COMPETING_CANDIDATE;
- SPECIALIZATION;
- REFINEMENT;
- REDUNDANCY_CANDIDATE;
- ORTHOGONAL;
- INCOMPATIBLE;
- COMPOSABLE_WITH_BRIDGE;
- NON_COMPARABLE;
- UNKNOWN.

Тип отношения всегда ограничен указанным question, scope и model versions.

### 6.5. PortfolioAuditVerdict

- PORTFOLIO_MAPPED;
- COMPLEMENTARY_WITHIN_SCOPE;
- PARTIAL_COVERAGE;
- OVERLAP_REQUIRES_REVIEW;
- NON_COMPARABLE;
- INCOMPLETE;
- INSUFFICIENT_DATA;
- STALE.

Verdict не является рейтингом истины, качества или научной ценности моделей.

## 7. Матрица покрытия

Матрица строится для конкретного вопроса и версии taxonomy:

`Coverage[model_ref, aspect_ref] → status + mapping_ref + limitations`.

Портфельный отчёт должен показывать:
- аспекты, покрываемые одной моделью;
- аспекты, покрываемые несколькими моделями;
- аспекты с частичным покрытием;
- аспекты, не покрытые в пределах candidate universe;
- аспекты, для которых coverage неизвестно;
- несовместимые определения/масштабы;
- модельные зависимости;
- непроверенные manifest cells.

Не допускается превращать UNKNOWN в ноль или автоматически считать отсутствующий аспект доказанным пробелом.

## 8. Типизация отношений моделей

### 8.1. Complementary

Модели отвечают на разные, но относящиеся к одному вопросу аспекты. Должно быть указано, какую дополнительную сторону явления каждая добавляет и почему это не эквивалентное дублирование.

### 8.2. Partially complementary / overlapping

Есть общая область и уникальные области. Совпадающую часть необходимо сопоставить по определениям, единицам, масштабу, operationalization и outputs.

### 8.3. Competing candidate

Модели отвечают на сопоставимый вопрос в перекрывающейся области, но дают несовместимые предсказания/объяснения. AL-344 только формирует candidate и передаёт его AL-193/231/272-59.

### 8.4. Specialization / refinement

Одна модель предназначена для более узкого режима или более детального представления. Узкая модель не заменяет широкую за пределами собственной области.

### 8.5. Redundancy candidate

Модели могут покрывать те же аспекты и давать эквивалентные результаты. Это гипотеза о дублировании, а не основание удалить модель.

### 8.6. Incompatible

Прямая интеграция невозможна без явного преобразования, если несовместимы онтологии, единицы, boundary conditions, scales, assumptions или target semantics.

### 8.7. Composable with bridge

Модели потенциально связываемы, но интеграция требует bridge assumptions и самостоятельной проверки. AL-344 фиксирует prerequisites, но не выполняет композицию.

## 9. Алгоритмы AL344.01–AL344.36

### AL344.01 — Приём запроса портфельного аудита

Получить target phenomenon, question, purpose, scope, aspect taxonomy version, candidate model refs и cutoff; отсутствующие обязательные поля не домысливать.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.02 — Разрешение canonical model owners

Для каждой модели определить canonical owner, stable ID, version и разрешённый read-only интерфейс; не копировать модель в портфель.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.03 — Фиксация снимков моделей

Зафиксировать immutable revisions и время снимка всех model manifests; изменение ревизии во время аудита даёт STALE.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.04 — Нормализация целевого явления

Сопоставить entity/phenomenon refs, temporal/spatial bounds, population/system boundary, operating conditions и excluded cases.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.05 — Нормализация исследовательского вопроса

Разложить question на проверяемые aspects или outputs, сохраняя исходную формулировку и purpose.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.06 — Проверка scope comparability

Определить, относятся ли модели к одному объекту и сопоставимому вопросу; несовпадающие scopes не объявлять конфликтом.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.07 — Сбор model purpose profile

Получить от owner предназначение модели: explain, predict, describe, control, simulate, classify, design или explore; не выводить назначение только по имени.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.08 — Сбор assumption profile

Извлечь declared assumptions, idealizations, boundary conditions, exclusions, causal commitments и domain restrictions.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.09 — Сбор aspect coverage manifests

Получить список аспектов, переменных, процессов, масштабов, режимов, outputs и явных blind spots каждой модели.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.10 — Построение aspect universe

Сформировать task-scoped набор аспектов из вопроса и owner manifests; версионировать taxonomy и помечать неполноту.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.11 — Построение coverage matrix

Сопоставить model refs с аспектами: DIRECT, INDIRECT, PARTIAL, OUT_OF_SCOPE, UNKNOWN, NOT_ASSESSED; каждую ячейку обосновать owner mapping.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.12 — Обнаружение coverage gaps

Найти аспекты без DIRECT/PARTIAL coverage; различать реальный gap, отсутствующие данные и аспект вне заявленной цели.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.13 — Обнаружение coverage overlap

Найти общие аспекты и проверить сопоставимость semantics, units, scale, operationalization и output target.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.14 — Классификация purpose relation

Классифицировать отношения назначения: same-purpose, complementary-purpose, nested-purpose, incompatible-purpose или unknown.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.15 — Классификация scope relation

Классифицировать scope: equal, subset, superset, partial-overlap, disjoint, shifted или unknown.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.16 — Классификация coverage relation

Классифицировать coverage: complementary, overlapping, redundant-candidate, gap-filling, orthogonal, partial или unknown; не делать truth verdict.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.17 — Классификация specialization/refinement

Проверить, является ли модель специализированной версией другой по более узкому scope, дополнительным assumptions или детализации; не трактовать как глобальную замену.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.18 — Классификация competing-model candidate

Передать предполагаемую конкуренцию в AL-193/231/272-59 только если models address comparable outputs/aspects under overlapping scope; AL-344 не adjudicates.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.19 — Классификация incompatibility

Отделить несовместимые предпосылки, единицы, онтологии, границы системы и форматы outputs от фактического противоречия.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.20 — Классификация bridge/composition candidate

Выявить потенциальную связь между моделями и требуемые bridge assumptions; не синтезировать интегрированную модель.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.21 — Проверка complementarity claim

Разрешить claim о взаимном дополнении только при явных неперекрывающихся/дополняющих аспектах и обоснованном дополнительном покрытии.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.22 — Проверка non-duplicative contribution

Проверить, приносит ли модель информацию/аспект, не представленный эквивалентно другими; отличать разные реализации от нового покрытия.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.23 — Проверка модельной независимости

Сопоставить происхождение формализма, assumptions, derivation и model lineage; не приравнивать модельную независимость к независимости evidence.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.24 — Проверка data/source dependency

Получить dependency refs от AL-340/owners и обнаружить общий dataset/source, derived outputs и circular reuse; не считать несколько моделей несколькими независимыми источниками.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.25 — Проверка local coherence boundary

Зафиксировать внутренние assumptions/consistency scope модели; глобальное несогласие между моделями не превращать автоматически в локальную ошибку каждой.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.26 — Проверка integration preconditions

Сформировать список нужных semantic bridges, unit mappings, shared variables, scale links, boundary conditions и validation requirements для возможной интеграции.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.27 — Проверка false-unification risk

Обнаружить попытку слить модели при несовместимых ontologies, scales, purposes, idealizations или невалидированных bridge assumptions.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.28 — Проверка portfolio completeness claim

Проверить declared candidate universe, aspect taxonomy, source cutoff, search coverage и missing owners; без них completeness запрещена.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.29 — Проверка time/version drift

Сопоставить versions, validity intervals, supersession links и изменения scope; не заменять historical model snapshot последней версией.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.30 — Проверка robustness of relation labels

Проверить, меняется ли классификация отношений при допустимом изменении aspect taxonomy, question scope или model revision; нестабильность явно отметить.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.31 — Сбор нерешённых различий

Собрать unknowns, disagreements, gaps, non-comparable cells, missing manifests и unsupported complementarity claims.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.32 — Подготовка owner-specific handoffs

Маршрутизировать causal model comparisons в AL-193, hypotheses в AL-231, evidence synthesis в AL-054, conflict arbitration в AL-272-59, claim assessment в AL-261.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.33 — Формирование portfolio map

Сформировать transient map: models, aspects, coverage cells, typed relations, scopes, assumptions, dependencies и limitations; не создавать canonical model registry.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.34 — Формирование scoped audit verdict

Выдать PORTFOLIO_MAPPED, COMPLEMENTARY_WITHIN_SCOPE, PARTIAL_COVERAGE, OVERLAP_REQUIRES_REVIEW, NON_COMPARABLE, INCOMPLETE или INSUFFICIENT_DATA.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.35 — Объяснение портфельной структуры

Показать, какие аспекты покрыты какой моделью, где есть overlap/gaps и почему relation label назначен; каждое утверждение связывать с owner manifest.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.

### AL344.36 — Детерминированное завершение аудита

Зафиксировать inputs, revisions, taxonomy version, rules, coverage cells, relation evidence, owner handoffs и output hash; никаких canonical writes.

**Выход:** read-only typed observation с model refs, owner, revisions, scope, taxonomy version, provenance refs и reason codes. Алгоритм не меняет canonical model records.


## 10. Инварианты INV344-01–INV344-44

- **INV344-01:** Каждый portfolio audit имеет явный target phenomenon, question, purpose и scope.
- **INV344-02:** Каждая модель представлена canonical ref и owner, а не дублированной копией.
- **INV344-03:** Модельные snapshots и versions фиксируются до сравнения.
- **INV344-04:** Изменение snapshot во время аудита делает результат STALE.
- **INV344-05:** AL-344 не создаёт и не изменяет canonical models.
- **INV344-06:** AL-344 не формирует гипотезы и не создаёт новые объяснительные модели.
- **INV344-07:** AL-344 не решает истинность, качество или превосходство моделей.
- **INV344-08:** AL-344 не ранжирует модели по универсальному scalar score.
- **INV344-09:** AL-193 сохраняет ownership причинных модельных семейств и adjudication.
- **INV344-10:** AL-231 сохраняет ownership competing hypothesis matrix.
- **INV344-11:** AL-054 сохраняет ownership evidence synthesis и confidence calibration.
- **INV344-12:** AL-272-59 сохраняет ownership cognitive conflict arbitration.
- **INV344-13:** AL-261 сохраняет ownership independent scientific claim assessment.
- **INV344-14:** AL-340 сохраняет ownership evidence/source provenance.
- **INV344-15:** AL-326 сохраняет ownership applicability and abstraction governance.
- **INV344-16:** Различие моделей не означает автоматически конфликт.
- **INV344-17:** Совпадение феномена не означает сопоставимость исследовательского вопроса.
- **INV344-18:** Scope несовместимость классифицируется отдельно от логического противоречия.
- **INV344-19:** Purpose каждой модели берётся из owner contract либо помечается UNKNOWN.
- **INV344-20:** Assumptions, idealizations и exclusions каждой модели сохраняются.
- **INV344-21:** Aspect taxonomy имеет явную версию и declared scope.
- **INV344-22:** Coverage cell имеет один из явных статусов, включая UNKNOWN и NOT_ASSESSED.
- **INV344-23:** Отсутствие coverage data не трактуется как отсутствие покрытия.
- **INV344-24:** Coverage gap ограничен заявленным вопросом и taxonomy.
- **INV344-25:** Coverage overlap не доказывает эквивалентность моделей.
- **INV344-26:** Complementarity claim требует указания дополнительного аспекта/информации.
- **INV344-27:** Разные названия или формализмы сами по себе не доказывают complementarity.
- **INV344-28:** Модельная независимость отделена от независимости источников и данных.
- **INV344-29:** Общий dataset не превращается в несколько независимых подтверждений.
- **INV344-30:** Specialization/refinement не означает глобальную замену родительской модели.
- **INV344-31:** Competing-model candidate направляется владельцам сравнения, AL-344 не adjudicates.
- **INV344-32:** Incompatibility assumptions не маскируется как empirical contradiction.
- **INV344-33:** Integration требует explicit bridge assumptions и отдельной проверки.
- **INV344-34:** Глобальная унификация не удаляет локально полезные модели.
- **INV344-35:** Portfolio completeness не заявляется без candidate universe и cutoff.
- **INV344-36:** Модельная история и версии не перезаписываются новейшими snapshots.
- **INV344-37:** Relation labels сопровождаются доказательными refs и scope.
- **INV344-38:** Неустойчивые relation labels получают REVIEW/UNKNOWN.
- **INV344-39:** Все projections являются transient и read-only.
- **INV344-40:** Owner handoff содержит конкретную причину и unresolved questions.
- **INV344-41:** Отсутствующий owner/manifest не заменяется генеративной догадкой.
- **INV344-42:** Audit verdict не повышает epistemic status модели.
- **INV344-43:** Portfolio map не становится второй canonical model registry.
- **INV344-44:** Детерминированный повтор на одинаковых snapshots/taxonomy/rules даёт идентичный результат.
- **INV344-45:** Полнота покрытия оценивается только относительно declared scope и аспектов.

## 11. Временные read-only проекции

### 1. `PortfolioRequestProjection`

phenomenon, question, purpose, scope, taxonomy version, candidate universe и cutoff. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

### 2. `CanonicalModelReferenceProjection`

owner, canonical model ref, version, status и read-only manifest. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

### 3. `ModelPurposeAndAssumptionProjection`

назначение, assumptions, idealizations, exclusions и limitations. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

### 4. `AspectUniverseProjection`

task-scoped aspect taxonomy, definitions, version и unresolved aspects. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

### 5. `ModelAspectCoverageMatrix`

модель × аспект со статусами DIRECT/PARTIAL/INDIRECT/UNKNOWN/OUT_OF_SCOPE. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

### 6. `ModelRelationProjection`

typed relation, scope, basis, counterconditions и confidence status. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

### 7. `DependencyAndIndependenceProjection`

model lineage, shared data, shared sources, derived outputs и dependency refs. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

### 8. `IntegrationPreconditionProjection`

bridge assumptions, unit/scale mappings, boundary conditions и validation requirements. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

### 9. `CoverageGapAndOverlapProjection`

gaps, overlaps, blind spots, redundancies и unassessed cells. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

### 10. `PortfolioAuditReportProjection`

scoped verdict, map, limitations, unresolved items и owner handoffs. Проекция существует в пределах конкретного audit snapshot; не является canonical model store.

## 12. Интеграционные контракты

### 12.1. AL-193
Передать causal model family refs, shared/unique aspects и candidate relation labels. Причинные предпосылки, идентификация и adjudication остаются у AL-193.

### 12.2. AL-231
Передать только сопоставимые model/hypothesis references и question scope. ACH matrix и analysis of competing hypotheses остаются у AL-231.

### 12.3. AL-054
Не выполнять evidence synthesis. Передавать ссылки на evidence bundles и dependency notes для owner-side synthesis.

### 12.4. AL-272-59
Передавать model relation candidates и unresolved disagreement. Argument graph, arbitration, conflict disposition и belief revision остаются у AL-272-59.

### 12.5. AL-261
Получать независимые claim assessment refs, не интерпретировать их как model portfolio rank.

### 12.6. AL-340
Сверять data/source/derivation lineage. Модельная множественность не доказывает независимость свидетельств.

### 12.7. AL-326 / AL-343
Использовать applicability envelopes и cross-level continuity records. Не пересчитывать abstraction governance или переходы уровней.

## 13. Жизненный цикл аудита

`REQUESTED → OWNER_RESOLUTION → SNAPSHOT_CAPTURE → QUESTION_SCOPE_NORMALIZATION → ASPECT_TAXONOMY_RESOLUTION → MANIFEST_EXTRACTION → COVERAGE_MATRIX → GAP_OVERLAP_ANALYSIS → RELATION_CLASSIFICATION → DEPENDENCY_AUDIT → INTEGRATION_PRECONDITION_AUDIT → VERDICT → OWNER_HANDOFF → REPORTED`.

Альтернативные состояния:
- PARTIAL_INPUT;
- OWNER_UNAVAILABLE;
- TAXONOMY_INCOMPATIBLE;
- STALE_SNAPSHOT;
- NON_COMPARABLE;
- INSUFFICIENT_DATA;
- FAILED.

## 14. Ошибки и защитные реакции

- Missing model owner → OWNER_UNAVAILABLE.
- Missing purpose/scope → UNKNOWN/NON_COMPARABLE; не угадывать.
- Missing aspect manifest → UNKNOWN coverage cells.
- Incompatible taxonomy versions → TAXONOMY_INCOMPATIBLE.
- Shared source lineage → dependency annotation; не заявлять independent support.
- Different model outputs but different target aspects → не маркировать competing без overlap.
- Overlap without semantic equivalence → OVERLAP_REQUIRES_REVIEW.
- Potential complementarity without unique coverage → UNKNOWN/NOT_ESTABLISHED.
- Specialization outside parent scope → relation limited to overlap/scope.
- Bridge assumptions absent → integration blocked, models remain separate.
- Portfolio universe/cutoff absent → completeness claim prohibited.
- Stale model version → STALE.
- Attempted canonical mutation → SECURITY_VIOLATION.

## 15. EXP-256 — 84 сценария проверки

Полный набор сценариев находится в `docs/experiments/256_AL344_MODEL_PORTFOLIO_COMPLEMENTARITY_VALIDATION_PLAN.md`.

## 16. Критерии приёмки

- Все модели разрешены через canonical owner refs.
- Question, purpose, scope, taxonomy version и cutoff явны.
- Coverage matrix различает DIRECT/PARTIAL/INDIRECT/UNKNOWN/OUT_OF_SCOPE/NOT_ASSESSED.
- Gaps и overlaps ограничены declared scope.
- Complementarity обоснована уникальным аспектом/информацией.
- Model independence не подменяет evidence independence.
- Specialization и refinement не ведут к глобальному supersession.
- Competition передаётся существующим владельцам.
- Integration требует явных bridge assumptions.
- Никакой canonical model, hypothesis, evidence или memory record не меняется.
- Completeness не заявляется без ограниченного candidate universe.

## 17. Уровни зрелости

**L1 — текущий:** Research 43, архитектурная спецификация, 36 алгоритмов, 44 инварианта, 10 проекций и 84 validation scenarios.

**L2 — до реализации:**
1. Owner review AL-193, AL-231, AL-054, AL-272-59, AL-261, AL-340, AL-326 и AL-343.
2. Проверить реальные model manifest APIs и schema compatibility.
3. Определить aspect taxonomy versioning и owner attestation semantics.
4. Создать fixtures для всех relation types и unknown/missing cases.
5. Реализовать read-only adapters и portfolio audit engine.
6. Не запускать GitHub Actions/CI на промежуточных этапах.

**L3 — независимая валидация:**
- оценить точность классификации отношений;
- измерить false complementarity и false competition rates;
- проверить пропуск coverage gaps;
- проверить dependency detection и model/source independence separation;
- проверить устойчивость к изменению taxonomy и model versions;
- проверить отсутствие canonical mutations.

**L4:** расширение допускается только после ограниченной domain validation. Универсальная полнота портфеля не предполагается.

## 18. Открытые вопросы

1. Как владельцы моделей будут описывать aspect coverage без избыточной бюрократии?
2. Как сравнивать качественные модели, у которых нет числового output?
3. Как отделять genuine complementary information от просто разных словарей?
4. Как фиксировать partial overlap для моделей с разными ontologies?
5. Какие bridge assumptions принадлежат model owners, а какие — интеграционному слою?
6. Как учитывать модельную независимость при общем обучающем/измерительном датасете?
7. Как строить candidate universe для поиска альтернативных моделей, не заявляя полноту?
8. Как отслеживать изменение relations при появлении новой модели или изменении scope?

## 19. Итоговый архитектурный контракт

AL-344 отвечает на вопрос:

**«Какие модели представляют какие стороны исследуемого явления; где они дополняют друг друга, пересекаются, специализируются, дублируют покрытие или потенциально конкурируют; какие аспекты остаются неизвестными; и какие условия нужны для безопасной интеграции?»**

AL-344 не выбирает истину и не заменяет механизмы разрешения конфликтов. Он помогает единому разуму не терять разнообразие объяснительных представлений и не путать разные точки зрения с противоречием.

**Главный принцип:** единая система мышления не обязана иметь одну модель на каждое явление; она обязана понимать назначение, покрытие, ограничения и отношения всех используемых моделей.
