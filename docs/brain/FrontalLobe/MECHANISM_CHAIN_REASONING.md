# Цепь механизма по явным событиям и причинным связям

**Отдел:** FrontalLobe (рассуждение о работе системы).  
**Код:** [`MechanismChainReasoner.php`](../../../AGI_php/src/Brain/FrontalLobe/MechanismChainReasoner.php).  
**Процедура runtime:** `frontal.mechanism_chain` версии `1.0.0`.  
**Источник переноса:** [`RitaMechanism.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaMechanism.php).  
**Тест:** `php AGI_php/tests/structural_and_prototype_capabilities.php`.

## Назначение

По явной таблице событий и причинных рёбер строит **кандидатную** самую длинную цепь передачи действия внутри системы: само целое плюс его явные собственные части. События появления/изготовления исключаются списком `origin_verbs`. Прямые внешние причины событий частей добавляются как возможные начальные толчки. Циклы отсекаются по пути; порядок не объявляется валидным временем.

## Вход

`analyze(array $input): array`

- `whole` — непустая строка.
- `parts` — список непустых уникальных строк (собственные части целого); по умолчанию `[]`.
- `events` — список `{event_id, subject, verb}` с уникальными `event_id`; `subject` непустой; `verb` строка (может быть пустой).
- `causal_edges` — список `{cause, effect}`, оба идентификатора должны существовать в `events`.
- `origin_verbs` — список префиксов глаголов; по умолчанию `[]`. Префикс глагола — часть до первого `/`.
- `max_events` — целое `1..10000`, по умолчанию `2000`; превышение числа событий — ошибка без усечения.

## Алгоритм (бумага и PHP)

1. Проверить входы; построить `eventsById`, `causesOf`, `effectsOf`.
2. `isWork(id)` = префикс `verb` до `/` не входит в `origin_verbs`.
3. `members = [whole] + parts`.
4. Активное множество `active`: события в порядке входа, чей `subject ∈ members` и `isWork=true`. События членов с `isWork=false` получить в `excluded_origin_event_ids`.
5. Для каждого события из снимка `active` добавить его прямые причины `cause`, если они ещё не активны и `isWork(cause)`; добавленные записать в `external_triggers`.
6. Построить `next`: для каждого активного `e` и каждого его `effect`, если `effect` активен, добавить `e → effect`; пометить `hasCause[effect]`.
7. Кандидаты в корни — активные события без входящего ребра (в порядке активного множества).
8. Для каждого корня найти самую длинную простую цепь итеративным DFS с отсечениемAlreadySeen по текущему пути; хранить лучший путь.
9. Ключ сравнения пути: `[длина, число различных subject ∈ members]`; выбирается максимум; при полном равенстве остаётся первый по порядку активного множества.
10. Если длина лучшей цепи `< 2`, вернуть `chain=[]` и `status=NO_CHAIN_FOUND`; иначе цепь событий с полем `subject_is_member`.

## Выход

`ithink-mechanism-chain/1`: `status` (`MECHANISM_CHAIN_CANDIDATE_ONLY` | `NO_CHAIN_FOUND`), `whole`, `members`, `origin_verbs`, `chain`, `chain_length`, `distinct_members_involved`, `evaluated_roots`, `external_triggers`, `excluded_origin_event_ids`, `cycles_are_cut=true`, `ordering_is_valid_time=false`, `truth_verified=false`, `input_mutated=false`.

## Ошибки и ограничения

- Дубликат `event_id`, пустой `subject`, причинное ребро на необъявленное событие, превышение `max_events`, неверные типы → `InvalidArgumentException`.
- Поиск простой longest-path в общем случае экспоненциален; размер входа ограничен `max_events`, а циклы отсекаются. Это не бенчмарк и не гарантия производительности.
- Цепь — кандидат по предоставленным рёбрам; отсутствие ребра не доказывает отсутствие причинности.
- Вход не мутируется, результат детерминирован.
