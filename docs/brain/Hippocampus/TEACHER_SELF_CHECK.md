# Самопроверка учителя: правила T1–T10

**Отдел:** Hippocampus (контроль кандидатов перед допуском).  
**Код:** [`TeacherSelfCheckEngine.php`](../../../AGI_php/src/Brain/Hippocampus/TeacherSelfCheckEngine.php).  
**Процедура runtime:** `memory.teacher_self_check` версии `1.0.0`.  
**Источник переноса:** [`RitaTeacherCheck.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/learning/RitaTeacherCheck.php).  
**Тест:** `php AGI_php/tests/abduction_reflection_teacher_hypothesis_capabilities.php`.

## Назначение

Проверяет запись песочницы учителя (понятие, связь или правило области) общими правилами до человеческого решения. Возвращает замечания с идентификаторами правил; не принимает решение о допуске и не меняет мир.

## Вход

`{operation: concept|relation|rule, row, genus_id?, existing?, subj?, rel?, obj?, world}`.

`world`:
- `concepts`: `map<id, {head, mods?, status?, source?}>`; `name(id) = trim(mods + ' ' + head)` или `id`, если понятия нет.
- `relations`: список `{subj, rel, obj}`; `isa` (необязательно) — карта родов; рёбра `is_a` из `relations` также входят в `isa`.
- `domains`: список `{concept, domain}`; `domain_parent`: карта `домен → родитель`.
- `morphology`: `map<токен, list<{pos, lemma, nominative?|gram?}>>`, где `gram`, начинающийся с `nom`, означает именительный падеж.
- `known_heads`: дополнительные известные главные слова; `empty_genera` (по умолчанию список источника `понятие, предмет, объект, вещь, сущность, общий понятие, общее понятие, явление, штука, нечто`); `holders` (слова-вместилища источника); `long_term_statuses` (по умолчанию `long_term, confirmed, given, self`).
- `stage_decisions`: список `{teacher, domain, status}` для T9.

## Правила и ветви

- **concept(row, genus_id, existing)**:
  - при `genus_id !== null`: T10 — имя рода в `empty_genera`; T1 — род `new:*` или статус не из `long_term_statuses`; иначе T2 — менее двух видов (`is_a`, субъект не `new:*`); T3 — главное слово определения после тире не совпадает с родом/видом/родом рода (слова-вместилища пропускаются к зависимому существительному; при именительном падеже; без зависимого слова вместилище не опровергает); T4 — область рода не связана с областью строки (предок/потомок), но находится с ней в одной отрасли (второй уровень дерева).
  - T5 — при `existing !== null` и непустой области строки: области `existing` (глубина 1) не связаны с областью строки и не выполняется тождество смысла (`existing == genus`, `isa(existing, genus)`, `isa(genus, genus(existing))`).
  - T9 — у учителя в области `>= 10` решений `rejected`/`transferred` и `rejected·3 > all` → «отклонено X из Y».
- **relation(row, subj, rel, obj)**:
  - `obj === null` → `null`.
  - T6: для `has_part` проверяются `obj has_part subj` и `subj part_of obj`; для `part_of` — `obj part_of subj` и `subj has_part obj`; для `is_a` — `obj is_a subj`; затем для `is_a` транзитивная проверка `isa(obj, subj)`.
  - T7 — `source` объекта равен `teacher:<teacher>:<run>` строки.
- **rule(row)**:
  - T8 — латиница `[A-Za-z]{2,}` в тексте; T8 — ни один кириллический токен длиной `>=4` не имеет существительного-леммы среди известных главных слов; T9 — то же недоверие учителю по области.
- `RULES` содержит все десять определений правил (T1–T10) с нейтрализованным текстом без проектных имён.

## Выход

`result` = `{notes: list<string>}` для `concept`/`rule` или `{note: string|null}` для `relation`. Формат `ithink-teacher-self-check/1`; `admission_decided=false`, `truth_verified=false`.

## Ошибки и ограничения

- Некорректные типы, отсутствие `world.relations`, неверная морфология/решения стадий → `InvalidArgumentException`.
- Морфологический разбор передаётся явно; встроенного лексера и БД нет.
- Замечания носят рекомендательный характер: допуск, идентичность и изменение статусов не выполняются.
