# Сопоставление назначений по ролям

**Отдел:** FrontalLobe (анализ и синтез назначений сущностей).  
**Код:** [`PurposeRoleMatcher.php`](../../../AGI_php/src/Brain/FrontalLobe/PurposeRoleMatcher.php).  
**Процедура runtime:** `frontal.purpose_roles` версии `1.0.0`.  
**Источник переноса:** [`RitaPurpose.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaPurpose.php).  
**Тест:** `php AGI_php/tests/expression_purpose_inference_dynamics_capabilities.php`.

## Назначение

Ролевая модель назначения: требования выводятся из явных лемм/понятий/чисел, пригодность назначения оценивается по ролям (вместимость с планом числа единиц и заполнения, числовой диапазон, понятия-цели, слова условий), виды рода ранжируются, два понятия сравниваются по ролям, а при нехватке ролей у лучшего вида строится гипотеза-синтез с заимствованием ролей у других видов.

## Операции

`evaluate(input)` → `ithink-purpose-roles/1`, `{operation, result, input_mutated:false}`.

- `requirements`: `{lemmas, concepts?, numbers?, quantity_lexicon?, stop_words?, quantity_condition_lemmas?, heads?}`.
  - `range`: последнее слово из `quantity_lexicon` (если нет явного числа) перекрывается последним положительным числом (`number > 0` или дробь `[n,d]` → `round(n/max(1,d))`).
  - `words`: уникальные первые 4 символа (нижний регистр) лемм длиной `>2`, не входящих в `stop_words`, не являющихся понятием задачи (`heads[concept]`) и не являющихся словом количества (кроме случая `hasNumber` и лемма входит в `quantity_condition_lemmas`).
  - `concepts`: уникальные id.
- `plan`: `{need:int, capacity:int}` → `{units, util, pct, verdict}`; `units=max(1,ceil(need/max(1,cap)))`, `util=need/(units·max(1,cap))`, `pct=round(100·util)`, `verdict`: `util>=0.6 ? (units>5 ? 'many_units' : 'efficient') : (util>=0.3 ? 'half' : 'empty')`.
- `fit`: `{id, requirements, purpose_of, heads, isa?}`. `purpose_of[id]` — карта `действие → роль → [текст|null, число|null]`.
  1. Совпадение слов требований с началом `heads[act]` (нижний регистр) → `+1`, `why['action']=head`.
  2. Если есть `range` и числовые роли: для роли из `CAPACITY = capacity|volume|load` — `plan(need(range), cap)`, `score += 3·util/(1+0.3·(units−1))`, `why[role]=plan`, при `util<0.3` — `missing[role]=plan`. Иначе `cap` в `[range0, max(range0,range1)·1.5]` → `+3`, `why[role]={cap,fits:true}`, иначе `missing[role]={cap,needed_range:range}`.
  3. Для каждой роли с непустым текстом: слова значения (нижний регистр, разделители `,` и пробелы). Для ролей `TARGET = object|for_whom` совпадение первых 4 символов слова со словом `heads[concept]` (длина слова >2) → `+2`, `why[role]=value`. Для слов требований совпадение `word.starts_with(stem)` или `stem.starts_with(word)` (длина >2, роль ещё не объяснена, слово-требование ещё не использовано) → `+1`, `why[role]=value`, отметка использования.
  4. Лучшее действие — строго больший `score` (округление до 2 знаков); при равенстве остаётся первое.
- `choose`: `{genus, requirements, purpose_of, heads, isa}` — перебрать концепты `purpose_of` (порядок входа), исключить `id===genus` и не-виды (транзитивное `isa`), вычислить `fit`, оставить `score>0`, отсортировать по `score` убыванию.
- `compare`: `{a, b, purpose_of, heads, isa?, role_titles}` — для общих действий и ролей из `role_titles` (в порядке карты) вывести различающиеся значения: `{role,title,a,b,act}`; `say([val,num])`: при `num` — `'1'` или `'up to N'`, иначе текст.
- `synthesize`: `{genus, requirements, purpose_of, heads, isa}` — взять `choose`; если пусто → `null`; база — лучший вид; если `missing` пуст → `{base, borrow:[], note:'fits_fully'}`; иначе для каждой недостающей роли найти первый другой вид, где роль есть и не помечена missing, и заимствовать `{role, from, value}`; `note='hypothesis_borrow'` или `'roles_missing'`.

## Ошибки и ограничения

- Некорректные типы, пустые ключи, неверные диапазоны/числа/роли → `InvalidArgumentException`.
- Словари количеств, стоп-слова, заголовки и роли передаются явно; в PHP нет предметного словаря. Формулировки объяснений/заметок заменены структурными кодами и данными.
- Синтез — гипотеза-кандидат, не создающая и не сохраняющая новое понятие.
- Вход не мутируется; результат детерминирован.
