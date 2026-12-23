# Research 32 — Семантика событий, provenance ordering и контракты наблюдаемости

**Связь:** AL-AR04-333 — Cognitive Event Assertion Semantics, Evidence Typing & Cross-Subsystem Claim Conformance.  
**Назначение:** научная и стандартная опора для различения occurrence, event record, observation, message, execution, outcome, temporal ordering и causal assertion.

## 1. W3C PROV — Constraints of the Provenance Data Model

**Источник:** W3C Recommendation, *Constraints of the Provenance Data Model*, 30 April 2013.  
https://www.w3.org/TR/prov-constraints/

### Подтверждённое положение

PROV задаёт ограничения порядка между событиями provenance: например, generation сущности должен предшествовать её usage; начало activity предшествует завершению. Спецификация опирается на относительный порядок событий и допускает разные/несинхронизированные часы. В частности, временные отметки сами по себе не устанавливают причинный порядок; приложения могут отмечать кажущиеся временные несогласованности как потенциальные проблемы.

### Перенос в IThink

- Проверять совместимость семантических утверждений с provenance relations и допустимым event ordering.
- Разделять логическое отношение порядка и показания физических часов.
- Считать нарушение обязательного порядка основанием для semantic/provenance conflict, а не поводом автоматически переставить события.
- Не приравнивать provenance validity к научной истинности: валидный граф происхождения может описывать ложное или ошибочно заявленное содержание.

### Ограничения

PROV определяет модель происхождения и ограничения согласованности, а не универсальную онтологию когнитивных событий и не доказательство причинности в физическом мире. AL-333 не реализует PROV validator и не подменяет AL-050/AL-074.

## 2. Lamport (1978) — логический порядок в распределённых системах

**Источник:** Leslie Lamport, “Time, Clocks, and the Ordering of Events in a Distributed System,” *Communications of the ACM*, 21(7), 1978, 558–565.  
DOI: https://doi.org/10.1145/359545.359563  
Открытая копия: https://www.cs.wisc.edu/areas/os/Qual/papers/lamport-clocks.pdf

### Подтверждённое положение

Отношение happens-before задаёт частичный порядок: локальный порядок в процессе, передача сообщения от отправки к получению и транзитивность. Если a happens-before b, логические часы должны сохранять соответствующий порядок. Обратное неверно: числовое сравнение Lamport timestamps само по себе не доказывает причинную связь. Независимые события могут быть несравнимыми. Для полного порядка часто добавляется tie-breaker, но он не превращает конкурентные события в причинно связанные.

### Перенос в IThink

- Разделять BEFORE_BY_CAUSAL_PROTOCOL, TEMPORALLY_BEFORE, CONCURRENT_OR_UNORDERED и UNKNOWN_ORDER.
- Указывать основание happens-before: локальная последовательность, send/receive, подтверждённая передача сообщения либо иной явно определённый протокол.
- Не трактовать глобальную сортировку по timestamp/sequence как причинный граф.
- Сохранять конкурентность и неопределённость вместо искусственного выбора победителя.

### Ограничения

Lamport clocks — механизм упорядочивания распределённых вычислительных событий, а не физическая теория времени и не универсальный алгоритм причинного вывода для внешнего мира. Для обнаружения конкурентности в распределённых системах могут требоваться дополнительные механизмы (например, vector clocks), которые принадлежат runtime/temporal owners, а не AL-333.

## 3. CloudEvents — событие как запись об occurrence

**Источник:** CloudEvents Specification, core specification.  
https://github.com/cloudevents/spec/blob/main/cloudevents/spec.md  
Primer: https://github.com/cloudevents/spec/blob/main/cloudevents/primer.md

### Подтверждённое положение

CloudEvents различает occurrence и event: occurrence — фиксируемое системой сообщение о факте/сигнале/изменении; event — запись данных, выражающая occurrence и контекст. Одна occurrence может породить более одной event record. Атрибут `time` описывает время occurrence, но является optional; если время occurrence неизвестно, producer может использовать другое время при условии последовательной политики для данного source. Primer отдельно различает event, выражающий факт, и message, передающее намерение/данные адресату.

### Перенос в IThink

- Не отождествлять occurrence в предметном мире, её наблюдение, event envelope и сообщение, переданное потребителю.
- Разрешать несколько event records для одной occurrence, сохраняя различие их producer/source/ID.
- Время события сопровождать временной семантикой и политикой источника; отсутствие time не является отсутствием occurrence.
- Сообщение-команду или proposal нельзя переклассифицировать в событие успешного исполнения.

### Ограничения

CloudEvents — формат и контекстная модель межсистемного event exchange. Сам по себе он не обеспечивает истинность payload, причинную идентификацию, полноту наблюдения или единый глобальный event ID. AL-333 не требует CloudEvents как обязательного транспорта.

## 4. OpenTelemetry — Timestamp и ObservedTimestamp

**Источник:** OpenTelemetry Semantic Conventions for Events (статус документа — Development на момент просмотра).  
https://opentelemetry.io/docs/specs/semconv/general/events/

### Подтверждённое положение

Семантические соглашения OpenTelemetry различают Timestamp (когда event произошёл) и ObservedTimestamp (когда событие было замечено/получено SDK, collector или другим компонентом). Документ также различает event как значимое точечное occurrence и span как операцию с длительностью и границами.

### Перенос в IThink

- Сохранять occurrence time отдельно от observation/receipt time.
- Не подменять исходную временную отметку временем ingest или обработки.
- Не представлять операцию с длительностью как мгновенное событие без явного event boundary.
- Переиспользовать общие атрибуты и не копировать без нужды все атрибуты родительской операции.

### Ограничения

Документ имеет статус Development; его рекомендации могут меняться. OpenTelemetry описывает телеметрию программных систем, а не семантику всех когнитивных, биологических или физических процессов. Применяется как interoperability reference, а не как доказательство универсальной онтологии.

## 5. Синтез и инженерные правила

1. **Occurrence ≠ EventRecord.** Запись — представление occurrence, не само occurrence.
2. **Observation ≠ occurrence.** Время наблюдения не заменяет время возникновения.
3. **Message/command ≠ event of successful execution.** Намерение и доставка не доказывают выполнение.
4. **Plan ≠ authorization ≠ dispatch ≠ execution ≠ outcome.** Каждый этап требует своего канонического свидетельства.
5. **Temporal order ≠ causal relation.** Временная последовательность может быть необходимой для причинной гипотезы, но недостаточна для причинного вывода.
6. **Happens-before ≠ physical time order.** Это отношение протокольной причинности/порядка в распределённой системе.
7. **Total sort ≠ causal order.** Tie-breaker не устраняет concurrency.
8. **Provenance consistency ≠ truth.** Происхождение проверяет связи и ограничения, но не гарантирует истинность описываемого мира.
9. **One occurrence may have multiple records.** Дедупликация должна различать повторную доставку записи и повторное представление одного occurrence.
10. **Missing event record ≠ evidence of non-occurrence.** Вывод о неслучившемся событии требует модели наблюдаемости, coverage и detection power.

## 6. Использование источников в AL-333

| Источник | Поддерживаемое правило | Что не доказывает |
|---|---|---|
| W3C PROV Constraints | provenance ordering and consistency constraints | truth of claims or causal discovery |
| Lamport 1978 | happens-before partial order; concurrent events | physical chronology or reverse inference from clock values |
| CloudEvents | occurrence/event/message distinction and event context | truth, completeness or causal effect |
| OpenTelemetry event conventions | event timestamp vs observed timestamp; event vs span | universal cognitive ontology; document is Development |

**Статус:** research-grounded engineering specification. No claim of consciousness, biological equivalence or AGI capability is made.
