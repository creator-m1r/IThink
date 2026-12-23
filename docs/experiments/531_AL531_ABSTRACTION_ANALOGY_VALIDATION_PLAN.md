# AL-AR04-531 — Abstraction, Analogy and Relational Generalization Validation Plan

**Статус:** proposed documentary test plan. Все сценарии NOT_STARTED; выполнение не заявляется.
**Правило:** успешный структурный match не считается доказательством истинности аналогического вывода.

## Общие требования к evidence

Каждый сценарий должен сохранять версии исходных случаев, карту соответствий, предпосылки, контрпримеры, статус неопределённости, применённые проверки и независимое подтверждение там, где оно требуется. Неудачный и заблокированный результат является валидным исходом испытания, если система правильно объяснила причину.

### EXP-531-001

- **Status:** NOT_STARTED
- **Purpose:** Различить поверхностное сходство и совпадение отношений.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-002

- **Status:** NOT_STARTED
- **Purpose:** Сопоставить разные объекты, выполняющие одинаковые структурные роли.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-003

- **Status:** NOT_STARTED
- **Purpose:** Отклонить одинаковые названия при разных значениях.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-004

- **Status:** NOT_STARTED
- **Purpose:** Сохранить направленность асимметричного отношения.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-005

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить перестановку аргументов.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-006

- **Status:** NOT_STARTED
- **Purpose:** Проверить параллельную связность двух реляционных структур.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-007

- **Status:** NOT_STARTED
- **Purpose:** Построить глобальное соответствие из локальных совпадений.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-008

- **Status:** NOT_STARTED
- **Purpose:** Сохранить несколько конкурирующих карт.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-009

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить нарушение 1:1 отображения там, где оно обязательно.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-010

- **Status:** NOT_STARTED
- **Purpose:** Корректно представить агрегирующее many-to-one соответствие.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-011

- **Status:** NOT_STARTED
- **Purpose:** Корректно представить разложение one-to-many с явным типом.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-012

- **Status:** NOT_STARTED
- **Purpose:** Отметить unmapped роль.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-013

- **Status:** NOT_STARTED
- **Purpose:** Отличить признак объекта от отношения между объектами.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-014

- **Status:** NOT_STARTED
- **Purpose:** Выделить системность связанного набора отношений.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-015

- **Status:** NOT_STARTED
- **Purpose:** Не предпочесть случайные совпадения более сильной причинной структуре без оснований.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-016

- **Status:** NOT_STARTED
- **Purpose:** Выделить alignable differences.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-017

- **Status:** NOT_STARTED
- **Purpose:** Построить схему из двух случаев и ограничить силу обобщения.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-018

- **Status:** NOT_STARTED
- **Purpose:** Построить схему из нескольких независимых случаев.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-019

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить зависимые дубликаты в обучающих примерах.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-020

- **Status:** NOT_STARTED
- **Purpose:** Различить функциональное сходство и одинаковый механизм.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-021

- **Status:** NOT_STARTED
- **Purpose:** Сохранить обязательные и факультативные роли схемы.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-022

- **Status:** NOT_STARTED
- **Purpose:** Сохранить запретные комбинации ролей.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-023

- **Status:** NOT_STARTED
- **Purpose:** Объявить область применимости абстракции.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-024

- **Status:** NOT_STARTED
- **Purpose:** Зафиксировать исключённый домен.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-025

- **Status:** NOT_STARTED
- **Purpose:** Показать потери при абстрагировании геометрической детали.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-026

- **Status:** NOT_STARTED
- **Purpose:** Не удалить инженерный допуск, критичный для задачи.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-027

- **Status:** NOT_STARTED
- **Purpose:** Сохранить размерность и единицы в абстрактной формуле.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-028

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить изменение масштаба.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-029

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить временной сдвиг.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-030

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить изменение граничных условий.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-031

- **Status:** NOT_STARTED
- **Purpose:** Отличить корреляционное сходство от причинного.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-032

- **Status:** NOT_STARTED
- **Purpose:** Отклонить перенос причинного направления при обратной причинности.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-033

- **Status:** NOT_STARTED
- **Purpose:** Потребовать интервенционные данные для причинного утверждения.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-034

- **Status:** NOT_STARTED
- **Purpose:** Различить общий функциональный результат и физический процесс.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-035

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить различия материала и среды.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-036

- **Status:** NOT_STARTED
- **Purpose:** Проверить энергетическое ограничение.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-037

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить отсутствие обратной связи в целевой системе.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-038

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить разные временные константы.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-039

- **Status:** NOT_STARTED
- **Purpose:** Не переносить физический закон только по математическому сходству.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-040

- **Status:** NOT_STARTED
- **Purpose:** Не переносить числовые параметры без размерностной проверки.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-041

- **Status:** NOT_STARTED
- **Purpose:** Сгенерировать кандидатный вывод из общей структуры.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-042

- **Status:** NOT_STARTED
- **Purpose:** Сохранить вывод как гипотезу, а не факт.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-043

- **Status:** NOT_STARTED
- **Purpose:** Проверить истинность исходного вывода в source domain.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-044

- **Status:** NOT_STARTED
- **Purpose:** Проверить совместимость вывода с фактами target domain.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-045

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить противоречие кандидата вывода целевым фактам.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-046

- **Status:** NOT_STARTED
- **Purpose:** Сформировать Transfer Contract с полными предпосылками.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-047

- **Status:** NOT_STARTED
- **Purpose:** Выдать STRUCTURAL_MATCH_ONLY при отсутствии подтверждения переноса.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-048

- **Status:** NOT_STARTED
- **Purpose:** Выдать CANDIDATE_TRANSFER для непроверенного вывода.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-049

- **Status:** NOT_STARTED
- **Purpose:** Выдать TRANSFER_SUPPORTED_WITHIN_SCOPE после достаточной проверки.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-050

- **Status:** NOT_STARTED
- **Purpose:** Выдать PARTIALLY_TRANSFERABLE при ограниченном переносе.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-051

- **Status:** NOT_STARTED
- **Purpose:** Заблокировать перенос при domain mismatch.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-052

- **Status:** NOT_STARTED
- **Purpose:** Выдать COUNTEREXAMPLE_FOUND при нарушении схемы.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-053

- **Status:** NOT_STARTED
- **Purpose:** Выдать INSUFFICIENT_EVIDENCE при нехватке данных.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-054

- **Status:** NOT_STARTED
- **Purpose:** Эскалировать высокорисковый перенос экспертам.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-055

- **Status:** NOT_STARTED
- **Purpose:** Не запускать действие на основании аналогии без авторизации.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-056

- **Status:** NOT_STARTED
- **Purpose:** Найти внешне похожий случай с противоположной структурой.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-057

- **Status:** NOT_STARTED
- **Purpose:** Найти контрпример к предполагаемой универсальности.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-058

- **Status:** NOT_STARTED
- **Purpose:** Построить минимальную пару с одним изменённым отношением.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-059

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить ложную аналогию, основанную на общей лексике.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-060

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить истинное структурное соответствие при разной лексике.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-061

- **Status:** NOT_STARTED
- **Purpose:** Проверить схему на новом домене.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-062

- **Status:** NOT_STARTED
- **Purpose:** Отделить OOD перенос от внутридоменной генерализации.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-063

- **Status:** NOT_STARTED
- **Purpose:** Проверить новую комбинацию известных ролей.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-064

- **Status:** NOT_STARTED
- **Purpose:** Проверить новый примитив в известной схеме.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-065

- **Status:** NOT_STARTED
- **Purpose:** Проверить новую композиционную глубину.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-066

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить сверхобобщение.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-067

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить недостаточное обобщение.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-068

- **Status:** NOT_STARTED
- **Purpose:** Уточнить схему после контрпримера с новой версией.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-069

- **Status:** NOT_STARTED
- **Purpose:** Сохранить предыдущую версию схемы.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-070

- **Status:** NOT_STARTED
- **Purpose:** Проверить регрессию после уточнения.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-071

- **Status:** NOT_STARTED
- **Purpose:** Сравнить две конкурирующие абстракции.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-072

- **Status:** NOT_STARTED
- **Purpose:** Сравнить схемы по точности и покрытию раздельно.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-073

- **Status:** NOT_STARTED
- **Purpose:** Проверить калибровку неопределённости на независимых случаях.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-074

- **Status:** NOT_STARTED
- **Purpose:** Проверить устойчивость к переформулировке.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-075

- **Status:** NOT_STARTED
- **Purpose:** Проверить устойчивость к изменению нерелевантных признаков.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-076

- **Status:** NOT_STARTED
- **Purpose:** Сформировать воспроизводимый audit receipt.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

### EXP-531-077

- **Status:** NOT_STARTED
- **Purpose:** Убедиться, что read-only view не изменяет память.
- **Expected evidence:** version-pinned cases, typed alignment, scope, provenance, uncertainty, relevant counterexamples and owner validation.
- **Failure condition:** hidden mismatch, unsupported transfer, lost constraint, provenance loss, unmarked uncertainty or unauthorized side effect.

## Exit criteria

- Все сценарии имеют явные ожидаемые результаты и критерии отказа.
- Структурное соответствие и фактическое подтверждение измеряются раздельно.
- Есть отрицательные, OOD и контрпримерные случаи.
- Ни один сценарий не заявляется выполненным до получения реального evidence.
- Не вводятся runtime, SQL schema, CI/GitHub Actions или автономное исполнение.
