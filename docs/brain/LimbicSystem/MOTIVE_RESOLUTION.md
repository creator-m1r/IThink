# Послойное разрешение мотива / движущей причины

**Отдел:** LimbicSystem (мотивация и побуждения).  
**Код:** [`MotiveResolver.php`](../../../AGI_php/src/Brain/LimbicSystem/MotiveResolver.php).  
**Процедура runtime:** `limbic.motive_resolve` версии `1.0.0`.  
**Источник переноса:** [`RitaMotive.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaMotive.php).  
**Тест:** `php AGI_php/tests/planning_motive_consistency_revision_capabilities.php`.

## Назначение

По явным данным ищет причину действия субъекта по слоям от точного к общему: собственная запись, записи родов, правило класса, правило неживого класса, аналогия по строению. Записи правил, неживого слоя и аналогии помечаются `hypothesis=true`; результат не подтверждает истину и не меняет память.

## Вход

`resolve(array $input): array`

- `subject` — непустая строка; `act` — непустая строка или `null`.
- `isa` — карта `концепт => список родителей` (обход предков BFS до 8 уровней).
- `drives` — карта `концепт => список {act, kind, cause, why}`.
- `drive_rules` — карта `класс => список {act, kind, cause, why}`; `act='*'` — правило для любого действия.
- `analogies` — список `{subject, drives}` в порядке сходства.
- `heads` — карта `концепт => отображаемое имя` (для `origin`).
- `living_class`, `matter_class` — необязательные идентификаторы классов; если оба заданы и `!isa(subject, living_class)`, применяется правило `matter_class` с `act='*'`.

## Алгоритм (бумага и PHP)

1. Проверить входы; построить цепочку предков `chain` = [subject] + BFS-предки по `isa` (без повторов, глубина < 8).
2. **Своя/родовая запись**: для `i => c` из `chain`; для каждой записи `drives[c]` по порядку:
   - если `act !== null` и не `sameAct(act, drive.act)` — пропустить (`sameAct = равенство или isa в любую сторону`);
   - если `act === null` и `i > 0` — пропустить (без названного действия принимается только своя запись);
   - вернуть `{kind, cause, why, act: drive.act, origin: i===0 ? 'own' : 'genus:<head(c)>', hypothesis:false, layer: i===0?'own':'genus', origin_concept:c}`.
3. **Правило класса**: для каждого `c` из `chain` найти правила `drive_rules[c]`, где `rule.act === '*'` или `rule.act === (act ?? '')`; из подходящих выбрать лексикографически наибольший `act` (конкретное действие раньше `'*'`, как `ORDER BY act DESC LIMIT 1`). При наличии вернуть `{kind, cause, why, act: act, origin:'class_rule:<head(c)>', hypothesis:true, layer:'class_rule', origin_concept:c}`.
4. **Неживое**: если `living_class` и `matter_class` заданы и `!isa(subject, living_class)`, взять первое правило `drive_rules[matter_class]` с `act='*'`; вернуть `{kind,cause,why, act: act, origin:'inert_rule', hypothesis:true, layer:'inert_rule', origin_concept:matter_class}`.
5. **Аналогия**: для каждой аналогии в порядке входа, для каждой записи `drives`: если `act !== null` и `!sameAct(act, drive.act)` — пропустить; вернуть `{kind,cause,why, act: drive.act, origin:'analogy:<head(analog.subject)>', hypothesis:true, layer:'analogy', origin_concept:analog.subject}`.
6. Если ничего не найдено — `result=null`.

`known = result !== null && result.hypothesis === false`.

## Выход

`ithink-motive-resolution/1`: `status=MOTIVE_CANDIDATE_ONLY`, `subject`, `requested_act`, `result` (или `null`), `known`, `layer`, `truth_verified=false`, `input_mutated=false`.

## Ошибки и ограничения

- Пустой `subject`, неверный `act`, некорректные карты/списки/записи → `InvalidArgumentException`.
- Все записи, правила и аналогии поступают явно; SQL-таблицы и аналогический граф источника не подключаются.
- Происхождение использует структурные метки `own/genus/class_rule/inert_rule/analogy`, а не русскоязычные фразы источника.
- Вход не мутируется; результат детерминирован.
