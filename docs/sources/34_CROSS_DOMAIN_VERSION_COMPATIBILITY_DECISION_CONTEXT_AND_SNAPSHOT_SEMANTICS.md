# Research 34 — Междоменная совместимость версий, контекст решения и семантика снимков

**Связь:** AL-AR04-335 — Cross-Domain Decision Context Version Compatibility & Consumer Eligibility Audit.  
**Назначение:** основания для проверки совместимости версий, происхождения, временных областей и контрактов потребления в составном когнитивном решении.  
**Статус:** research-grounded engineering transfer. Источники описывают provenance, распределённый порядок и транзакционные снимки; они не доказывают корректность IThink и не предписывают конкретную когнитивную реализацию.

## 1. W3C PROV-O — provenance между сущностями, действиями и агентами

**Источник:** W3C Recommendation, *PROV-O: The PROV Ontology*, 30 April 2013.  
https://www.w3.org/TR/prov-o/

### Подтверждённое положение

PROV-O задаёт классы и отношения для представления и обмена сведениями о происхождении. Среди них:
- Entity;
- Activity;
- Agent;
- wasDerivedFrom;
- used;
- wasGeneratedBy;
- wasInformedBy;
- wasAssociatedWith;
- wasAttributedTo.

Производный объект можно связать с источниками и деятельностью, породившей его. Provenance relations позволяют представить цепочки происхождения и ответственность.

### Перенос в IThink

- Decision context должен ссылаться на точные source entities, versions и transformation activities.
- Совместимость двух значений нельзя заключать только из одинаковых названий или совпадающего timestamp.
- Производная проекция должна сохранять ссылки на источники и преобразования.
- Consumer должен иметь возможность различить прямое свидетельство, производную оценку и контекстную интерпретацию.

### Ограничения

PROV-O — модель provenance, а не алгоритм проверки актуальности, семантической совместимости или истинности содержимого. AL-335 не создаёт собственный provenance graph и не меняет AL-050/AL-074.

## 2. Lamport (1978) — частичный порядок в распределённых системах

**Источник:** Leslie Lamport, “Time, Clocks, and the Ordering of Events in a Distributed System,” *Communications of the ACM*, 21(7), 1978, pp. 558–565.  
DOI: https://doi.org/10.1145/359545.359563  
Открытая копия: https://research.cs.wisc.edu/areas/os/Qual/papers/lamport-clocks.pdf

### Подтверждённое положение

Отношение happens-before задаёт частичный порядок. Не все пары событий обязаны быть сравнимы. Логические часы могут сохранять причинный порядок; они не дают точного физического времени и не превращают независимые события в причинно связанные.

### Перенос в IThink

- Версионные зависимости и причинный порядок нельзя сводить к wall-clock timestamp.
- Если два owner versions не имеют известной связи порядка, совместимость не должна предполагаться.
- Для decision context следует хранить explicit dependency refs и сравнивать версии только по контракту владельца.
- CONCURRENT/INCOMPARABLE является валидным результатом; не нужно искусственно выбирать «новейшую» версию по времени получения.

### Ограничения

Lamport clocks устанавливают причинный порядок событий, но не измеряют freshness доменных данных и не определяют семантическую совместимость версий. AL-335 не реализует логические часы и не переопределяет AL-149/AL-333.

## 3. Apache Iceberg — versioned snapshots and optimistic concurrency

**Источник:** Apache Iceberg, *Table Specification*, sections “Optimistic Concurrency” and “Sequence Numbers”.  
https://iceberg.apache.org/spec/

### Подтверждённое положение

Iceberg readers use the snapshot current when metadata is loaded and do not silently observe later changes until refreshing. Writers construct updates against a base metadata version and commit by atomically replacing the metadata pointer. If the base snapshot is no longer current, the writer must retry against the new current version under the operation's validation rules. Successful commits receive sequence numbers.

### Перенос в IThink

- Consumer context should pin the exact versions it actually consumed.
- A later update does not retroactively alter the historical meaning of a decision made on a pinned snapshot.
- A stale base version may require owner-defined revalidation/retry; a consumer compatibility audit must not perform that retry itself.
- A bundle with components read from incompatible snapshots must be reported as mixed-version or unresolved.

### Ограничения

Iceberg is a table format and transaction model, not a cognitive architecture. Its guarantees depend on its commit protocol and operation-specific validation. AL-335 does not adopt Iceberg storage or implement a transaction manager.

## 4. Архитектурный синтез для IThink

Источники поддерживают разные, не взаимозаменяемые положения:

| Основание | Что поддерживает | Чего не доказывает |
|---|---|---|
| W3C PROV-O | происхождение, derivation, использование и ответственность | истинность и свежесть производного результата |
| Lamport 1978 | частичный причинный порядок и несравнимость событий | доменную совместимость двух версий |
| Apache Iceberg | pinning snapshot, versioned reads и retry при stale base | корректность когнитивного контекста |

## 5. Инженерные правила AL-335

1. **Version equality ≠ semantic compatibility.** Равные номера версий разных владельцев не означают общего состояния.
2. **Timestamp order ≠ causal order.** Более поздний timestamp не доказывает, что версия включает все нужные зависимости.
3. **Freshness verdict ≠ context compatibility.** Все части могут быть individually fresh, но несовместимы друг с другом по scope, schema, model assumptions или valid-time.
4. **Context compatibility ≠ truth.** Совместимый пакет может содержать гипотезы, ошибочные источники или неизвестные данные.
5. **Pinned historical context ≠ current context.** Историческое решение должно сохранять исходный контекст, даже если он позже устарел.
6. **Unknown dependency ≠ compatible.** Недоступная версия или неизвестная связь дают UNKNOWN/INCOMPARABLE.
7. **Consumer eligibility ≠ authorization.** Совместимость контекста не предоставляет права на действие.
8. **Read-only audit ≠ refresh/revalidation.** AL-335 сообщает о проблеме; canonical owners решают, как обновлять данные.
9. **One global latest version is invalid.** Разные домены имеют независимые version spaces and consistency contracts.
10. **Mixed snapshots must be explicit.** Нельзя выдавать составное состояние за атомарный coherent snapshot без соответствующей гарантии.

## 6. Использование в AL-335

AL-335 получает от существующих владельцев version refs, scope, validity windows, dependency declarations, provenance refs и consistency class. Он формирует временный read-only compatibility report для конкретного consumer/task/decision scope. Он не:
- пересчитывает freshness;
- инвалидирует retrieval/cache;
- строит или фиксирует snapshot;
- выполняет transaction/retry;
- обновляет World Model или Working State;
- меняет canonical versions;
- разрешает причинные/эпистемические конфликты;
- разрешает действие.

**Итог:** AL-335 проверяет, можно ли совместно использовать уже выданные владельцами версии в одном заявленном контексте. Владельцы остаются ответственными за данные, их свежесть, транзакции, семантику и полномочия.
