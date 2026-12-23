# Структурная аналогия по снимку графа

**Отдел:** ParietalLobe (структурное сопоставление подграфов).  
**Код:** [`StructuralAnalogyEngine.php`](../../../AGI_php/src/Brain/ParietalLobe/StructuralAnalogyEngine.php).  
**Процедура runtime:** `parietal.structural_analogy` версии `1.0.0`.  
**Источник переноса:** [`RitaAssociation.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaAssociation.php).  
**Тест:** `php AGI_php/tests/analogy_weakness_review_bind_capabilities.php`.

## Назначение

Ограниченное детерминированное сопоставление двух узлов явного снимка графа. Обход начинается с пары `source → target` и идёт по одноимённым связям; соседи сортируются, поэтому результат воспроизводим. Совпавшие рёбра — структурное свидетельство, а не вывод о мире. Отсутствующее у цели ребро, чей сосед уже сопоставлен, возвращается как **гипотеза переноса** с основанием. При нехватке общих связей возвращается вопрос, а не догадка.

## Вход

`analyze(array $input, ?callable $clock = null): array`

- `source`, `target` — непустые строки до 60 знаков, различаются.
- `limit` — целое `1..100`, по умолчанию `100`.
- `snapshot` — `{version?, entities?, links?}` или `{version?, tables:{entity,link}}`:
  - сущность: `{id, title?|label?|head?}` (невалидные записи без строкового `id` пропускаются);
  - связь: `{from_id|from, to_id|to, rel}` (записи без непустых `from/to/rel` пропускаются).
- `clock` — необязательный PHP-callable для секунд; по умолчанию `microtime(true)`.
- Другие поля верхнего уровня запрещены.

## Алгоритм (бумага и PHP)

Константы: `MAX_NODES = 100`, `MAX_TRANSFERS = 20`, `MAX_MILLIS = 2000`.

1. Проверить поля, `source`, `target`, `limit`; построить карты сущностей и рёбер `from → rel → [to]`; проверить наличие `source` и `target`.
2. `mapping = [[source,target]]`, `known = {source: target}`, `used = {target: true}`, `matched = []`, `start = clock()`.
3. Цикл `i = 0 .. count(mapping)-1` (динамически растущий список):
   - если `clock() - start > 2.0` с — `time_budget_exceeded=true`, остановить обход;
   - `left, right = mapping[i]`; взять рёбра `left` и `right`; `relations` отсортировать по строке;
   - для каждой связи, присутствующей у обеих сторон:
     - соседей обеих сторон отсортировать по строке;
     - для каждого индекса `idx`: `rightNeighbor = rightNeighbors[idx] ?? null`; если `null` — прервать;
     - добавить в `matched` пару `source_edge = left:rel:leftNeighbor`, `target_edge = right:rel:rightNeighbor`;
     - если `leftNeighbor` ещё не в `known`, `rightNeighbor` не в `used`, и `count(mapping) < limit`: сопоставить пару, пометить, добавить в `mapping`.
4. Переносы: для каждой связи `source`, отсутствующей у `target`, для каждого соседа `neighbor`: если `neighbor` сопоставлен (`known`) и `count(transfers) < 20`, создать `{id: 't<k>', proposition: {subject: target, predicate: rel, object: known[neighbor]}, based_on: ['source:rel:neighbor', 'mapping:<source>:<target>'], status: 'hypothesis'}`.
5. Вопрос:
   - `matched` пуст → `question_kind = no_common_links`, текст с заголовками;
   - иначе при `transfers` не пустом → `question_kind = verify_transfers`, текст со списком `predicate -> object`;
   - иначе `question = null`, `question_kind = null`.
6. `elapsed_ms = round((clock() - start) * 1000)`.

## Выход

`ithink-structural-analogy/1`: `status=ANALOGY_HYPOTHESIS_ONLY`, `snapshot` (версия или `null`), `source`, `target`, `mapping`, `matched`, `transfers`, `question`, `question_kind`, `limits {nodes, transfers}`, `used {nodes, edges, elapsed_ms}`, `time_budget_exceeded`, `truth_verified=false`, `fact_promotion=false`, `input_mutated=false`.

## Ошибки и ограничения

- Неизвестное поле, неверные идентификаторы, одинаковые `source`/`target`, отсутствующая сущность, неверные `limit`/`snapshot` → `InvalidArgumentException`.
- Время `elapsed_ms` информативное и зависит от часов; при фиксированном `clock` результат полностью детерминирован.
- Переносы остаются гипотезами; совпадение структуры не доказывает истинность свойств цели.
