# Планирование пересмотра решений после правки ТЗ

**Отдел:** FrontalLobe (пересмотр решений и целостность журнала).  
**Код:** [`DecisionRevisionPlanner.php`](../../../AGI_php/src/Brain/FrontalLobe/DecisionRevisionPlanner.php).  
**Процедура runtime:** `frontal.decision_revision_plan` версии `1.0.0`.  
**Источник переноса:** [`RitaDecisionAuthority.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaDecisionAuthority.php) (части `flatten`, `revisit`, `onSpecPatch`, `mentions`).  
**Тест:** `php AGI_php/tests/planning_motive_consistency_revision_capabilities.php`.

## Назначение

По явным до/после спецификации и списку решений определяет, какие действующие решения пора пересмотреть: по условию инвалидации, по упомянутой в допущении изменённой величине или каскадом через зависимость `decision:<seq>`. Сами решения не изменяются и не удаляются; журнал не пишется; результат — план проверки-кандидат.

## Вход

`analyzePatch(array $input): array`
- `before`, `after` — массивы спецификации;
- `project` — необязательная строка; если непустая, учитываются только решения этого проекта;
- `decisions` — список `{seq, point?, project?, assumptions?: list<scalar>, grounds?: list<scalar>, invalidation?: list<condition>, superseded_by?: int}`; `seq` уникальны, `>=0`; `superseded_by` по умолчанию `0` (активное решение);
- `condition`: `{param, op, value?}`; `op ∈ {>, >=, <, <=, ==, !=}`.

`flatten(array $spec, string $prefix = ''): array`
- для каждого ключа: полный ключ `prefix.key` или `key`;
- если значение — непустой ассоциативный массив (ключи не `0..n-1`) — рекурсивно добавить `flatten(value, fullKey)` через union (`+`);
- иначе значение (список/пустой массив → JSON-строка) записывается по полному ключу, и если короткий ключ ещё не занят — также по короткому ключу.

## Алгоритм `analyzePatch`

1. Проверить входы; `flatBefore = flatten(before)`, `flatAfter = flatten(after)`.
2. `changed`: для объединения ключей `flatBefore`, `flatAfter` — значения считаются равными, если оба `is_numeric` и `|x-y| <= 1e-12 * max(1, |x|)`, иначе строгое `===`; иначе ключ попадает в `changed`.
3. Если `changed === []` — вернуть пустой план без ревизий.
4. Активные решения: `superseded_by === 0` и (если `project !== ''`) `decision.project === project`.
5. Для каждого активного решения:
   - если сработало хотя бы одно условие `invalidation` на `flatAfter` — причина `invalidation`;
   - для каждого допущения: пройти `changed`; при первом ключе, упомянутом в допущении (`param` или его короткое имя после последней точки как отдельное слово, с границами `[^\p{L}\p{N}_.]` / `[^\p{L}\p{N}_]`), добавить `assumption:<key>` и прервать внутренний проход по `changed`;
   - при непустых причинах добавить `{seq, point, reasons: unique}`.
6. Каскад: повторять, пока появляются новые: для активного решения без записи в `hit` пройти `grounds`; при первом `decision:<n>` где `n` уже в `hit` — добавить `{seq, point, reasons:['depends:<n>']}` и продолжить внешний цикл.
7. Упорядочить `hit` по `seq`; каждая ревизия получает `changed`.

## Выход

`ithink-decision-revision-plan/1`: `status=REVIEW_PLAN_CANDIDATE_ONLY`, `changed`, `changed_count`, `revisions`, `revision_count`, `active_decision_count`, `project`, `decision_mutation_performed=false`, `journal_written=false`, `input_mutated=false`.

Процедура `frontal.decision_revision_plan`:
- `operation='analyze_patch'` (по умолчанию) — вход как выше, выход `{operation, revision_plan}`;
- `operation='flatten'` — `{spec}`, выход `{operation, flattened}`.

## Ошибки и ограничения

- Неверные типы, дубликат `seq`, `superseded_by < 0`, неизвестный оператор условия, нескалярное значение/допущение → `InvalidArgumentException`.
- Журнал `rita_decision_revisit`, `supersede`, `pendingRevisits` и SQL-запросы источника не переносились; решения не изменяются.
- Упоминание параметра — только лексическая проверка границ слова; оно не доказывает семантическую зависимость.
- Вход не мутируется; результат детерминирован.
