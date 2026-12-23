# Анализ слабых мест, средств усиления и более прочного материала

**Отдел:** FrontalLobe (качественное рассуждение о слабых местах и средствах).  
**Код:** [`WeaknessRemedyAnalyzer.php`](../../../AGI_php/src/Brain/FrontalLobe/WeaknessRemedyAnalyzer.php).  
**Процедура runtime:** `frontal.weakness_remedies` версии `1.0.0`.  
**Источник переноса:** [`RitaWeakness.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaWeakness.php).  
**Тест:** `php AGI_php/tests/analogy_weakness_review_bind_capabilities.php`.

## Назначение

По явным отношениям, признакам слабости и средствам собирает слабые места понятия, его родов, частей и материалов; для каждого подбирает подходящие средства и, если задан параметр отказа и рациональные измерения, — материал сильнее исходного. Ничего не придумывает: отсутствующие измерения и средства остаются отсутствующими.

## Вход

- `topic` — непустая строка.
- `relations` — список `{concept, rel, object, from?}`: строка отношения, уже разрешённая к понятию `concept`; `from` (по умолчанию `concept`) — владелец отношения (для унаследованных строк `has_part` может отличаться).
- `isa` — карта `концепт => список родителей`.
- `weaknesses` — список `{concept, part?, failure, cause?, note?, addr?}`; порядок сохраняется; адрес по умолчанию `weakness:<concept>#<номер строки этого concept>`.
- `remedies` — список `{failure, target, ...}`; строка возвращается в результат как есть; `target = '*'` — универсальное средство.
- `weakness_params` — карта `failure => param`.
- `measures` — список `{concept, param, num, den?, unit, title?}`; `num`, `den` — целые, `den > 0` (по умолчанию 1); сравнение дробей без деления.
- `material_class` — необязательный идентификатор класса материала (в источнике `obj:material`); если не задан, проверка «само вещество является материалом» не выполняется.

## Алгоритм (бумага и PHP)

1. Проверить входы, сгруппировать отношения по `concept`, слабости по `concept`, средства по `failure`.
2. `genera(topic)`: BFS вверх по `isa` (ближайшие первыми, без повторов).
3. `sources(topic)`:
   - `list = [topic] + первые 2 рода`;
   - для `rel` в порядке `has_part`, `made_of`, `made_from`:
     - для каждого отношения `topic` этой связи: пропустить, если `from !== topic` и `rel !== 'has_part'`;
     - добавить `object`; для `has_part` взять первое отношение `made_of` объекта, у которого `from === object`, и добавить его `object` (материал части);
   - вернуть уникальные `list + остальные роды (с 2-го)`.
4. Для каждого `concept` из `sources` и каждой его слабости:
   - дедупликация по ключу `part|failure|concept` (первая запись остаётся);
   - `where = part !== '' ? part : concept`;
   - `genus = concept !== topic && isa(topic, concept)`;
   - `remedies(failure, where)`: перебрать средства `failure`; подходит, если `target === '*'`, `target === where`, `isa(where,target)` или `target` входит в `made_from` понятия `where`;
   - `alt = stronger(failure, where)`.
5. `stronger(failure, where)`:
   - `param = weakness_params[failure]`; нет — `null`;
   - `mat` = первый `made_of(where)`; иначе если `material_class` задан и `isa(where, material_class)` — сам `where`; иначе `null`;
   - `mine`: измерения `concept === mat` с `param` равным `param` или начинающимся с `param . '_'`, отсортированные по `param`; первое; нет — `null`;
   - пул: измерения с `unit === mine.unit`, `concept !== mat`, тем же условием параметра, отсортированные по `concept`, затем `param`;
   - среди пула только `isa(concept, material_class)`; выбрать лучшее, где `num * mine.den > mine.num * den` и (`best === null` или `num * best.den > best.num * den`);
   - вернуть `{mat, alt: best.concept, title: mine.title, unit, v_mat: [num,den], v_alt: [num,den]}` или `null`.
6. Вернуть отчёт.

## Выход

`ithink-weakness-remedy/1`: `status=WEAKNESS_CANDIDATE_ONLY`, `topic`, `count`, `weaknesses` (элементы `{where, owner, genus, part, failure, cause, note, remedies, alt, addr}`), `material_class`, `world_lookup_performed=false`, `truth_verified=false`, `input_mutated=false`.

## Ошибки и ограничения

- Некорректные типы, пустые обязательные поля, `den <= 0`, нецелые `num/den`, нестроковые `title` → `InvalidArgumentException`.
- Все отношения, признаки и измерения должны быть переданы явно; скрытого доступа к БД мира нет.
- `material_class` намеренно вынесен в данные, чтобы не зашивать предметный класс в код.
- Вход не мутируется; результат детерминирован.
