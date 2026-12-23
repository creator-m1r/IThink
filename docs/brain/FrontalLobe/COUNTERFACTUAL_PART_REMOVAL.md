# Контрфактическое рассуждение «что если убрать часть»

**Отдел:** FrontalLobe (качественное рассуждение о последствиях).  
**Код:** [`CounterfactualPartRemoval.php`](../../../AGI_php/src/Brain/FrontalLobe/CounterfactualPartRemoval.php).  
**Процедура runtime:** `frontal.counterfactual_removal` версии `1.0.0`.  
**Источник переноса:** [`RitaRemove.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaRemove.php).  
**Тест:** `php AGI_php/tests/structural_and_prototype_capabilities.php`.

## Назначение

По явным данным о частях, существенных признаках вида `has_part`, родовых соседях, назначениях и (необязательно) цепи механизма оценивает, что произойдёт с целым при удалении одной части: остаётся ли частью целого, нарушается ли существенный признак, чем может стать остаток, какие назначения теряются и где обрывается цепь работы. Результат — только кандидат; событие не воспроизводится, состояние мира не меняется.

## Вход

`analyze(array $input): array`

- `whole`, `part` — непустые строки.
- `parts_of` — карта `концепт => список частей` (включая унаследованные, если они должны учитываться).
- `essential_parts` — карта `концепт => список {part, note?}` (существенные признаки вида `has_part`).
- `essential_notes` — карта `концепт => строка` (первое существенное примечание для сообщения).
- `genus`, `siblings`, `functions`, `isa` — карты `концепт => строка` или `список строк`; `siblings` — явный список кандидатов-соседей (предел 50 задаёт вызывающая сторона), `functions` — назначения (`used_for`).
- `mechanism_chain` — необязательный список событий `{..., subject}` в порядке цепи.

## Алгоритм (бумага и PHP)

1. Проверить типы; построить предикат `isa(x,y)` — равенство или достижимость по явным рёбрам `isa` (с защитой от циклов).
2. Найти совпадение удаляемой части среди `parts_of[whole]`:
   - сначала точное `p === part` или `isa(p, part)`;
   - затем `isa(part, p)` (удаляемая часть — подвид хранимой части; совпадением считается хранимая часть `p`).
   - Если совпадения нет: `part_of=false`, остальные поля пустые/`null`, вернуть результат.
3. `remain` — части без совпавшей; `matched_part = hit`.
4. Проверить существенные признаки `essential_parts[whole]`: если `hit === e.part` или `isa(hit, e.part)` → `broken=true`, `broken_note=e.note`; первый сработавший признак останавливает поиск.
5. Если `broken=true`:
   - кандидаты `cands = siblings[whole]` + `[genus[whole]]`, если род задан; иначе пусто;
   - для каждого кандидата `c`:
     - `need = essential_parts[c]`; пустой список пропускается;
     - все `need` должны быть покрыты `remain` (`p === e.part` или `isa(p, e.part)`) и `hit` не должен удовлетворять ни одному `e.part`;
     - `parts_of[c]` не должен требовать `hit` (`p === hit` или `isa(hit, p)`);
     - первый подходящий `c`: `to=c`, `to_note=essential_notes[c] ?? null`, остановиться.
6. Если `broken=false`:
   - собрать назначения оставшихся частей; `lost` — назначения `functions[hit]`, отсутствующие у остальных (строгое сравнение);
   - если передана `mechanism_chain`: найти первое событие с `subject === hit` (позиция `at`); если найдено:
     - `breaks` — первое событие при проходе от конца к `at+1` с `subject !== hit`;
     - `part_note = essential_notes[hit] ?? null`.
7. Вернуть отчёт.

## Выход

`ithink-counterfactual-part-removal/1`: `status=COUNTERFACTUAL_CANDIDATE_ONLY`, `whole`, `requested_part`, `matched_part`, `part_of`, `broken`, `broken_note`, `to`, `to_note`, `remain`, `lost`, `breaks`, `part_note`, `mechanism_chain_provided`, `truth_verified=false`, `fact_promotion=false`, `input_mutated=false`.

## Ошибки и ограничения

- Некорректные карты, пустой `part` у существенного признака, нестроковые примечания, событие цепи без `subject` → `InvalidArgumentException`.
- Выбор `to` не является доказательством превращения; это кандидат по явным данным.
- Цепь механизма передаётся вызывающей стороной (например, из `frontal.mechanism_chain`); скрытого вызова мира нет.
- Вход не мутируется, результат детерминирован.
