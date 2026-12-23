# Проверка данных по явному контракту-дереву

**Отдел:** Cerebellum (точная процедурная проверка структур).  
**Код:** [`ContractShapeValidator.php`](../../../AGI_php/src/Brain/Cerebellum/ContractShapeValidator.php).  
**Процедура runtime:** `cerebellum.contract_validate` версии `1.0.0`.  
**Источник переноса:** [`RitaContract.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/infra/RitaContract.php).  
**Тест:** `php AGI_php/tests/contract_consent_shapecore_chain_capabilities.php`.

## Назначение

Пассивная проверка значения по явному дереву формы данных: объект с полями/необязательными полями, список, примитивы, перечисления и дроби. Возвращает список нарушений с путями; значение не изменяется и типы не приводятся.

## Форма (`shape`)

- `{type:'object', fields:{имя:<shape>}, optional?:[имена]}` — объект: пустой массив или ассоциативный массив (или любой массив, если `fields` пуст);
- `{type:'list', items:<shape>}` — список (индексы `0..n-1`);
- `{type:'string'|'int'|'number'|'bool'|'any'|'yesno'|'fraction'|'enum', nullable?, values?}`:
  - `number` — `int` или `float`; `yesno` — строго `'yes'` или `'no'`;
  - `fraction` — массив из ровно двух `int`;
  - `enum` — значение входит в `values` строго;
  - `nullable:true` разрешает `null`; для `any` `null` допустим всегда.
- `optional` должен перечислять только существующие поля.

## Алгоритм

1. Проверить форму рекурсивно (неизвестный тип, неверные `fields`/`items`/`optional`/`values` → `InvalidArgumentException`).
2. `walk(shape, value, path)`:
   - `value === null`: если не `nullable` и тип не `any` → нарушение `"<path>: null, expected <type>"`; вернуть.
   - Проверить тип; при несовпадении → нарушение `"<path>: <debug type>, expected <type>"`; вернуть.
   - `list`: рекурсивно проверить каждый элемент с путём `<path>[i]`; после элемента, если нарушений `> 20`, остановиться.
   - `object`: для каждого поля из `fields`: если ключа нет — при отсутствии в `optional` нарушение `"<path>.<field>: missing field"`; иначе рекурсивно проверить значение.
3. Вернуть `{format, name, valid, violations, violation_count, coercion_performed:false, input_mutated:false}`.

Процедура принимает `{shape, value, name?}`; `name` (по умолчанию `value`) — корень пути.

## Ошибки и ограничения

- Некорректная форма, отсутствие `value`, неверное имя пути → `InvalidArgumentException`.
- Проверяется только форма; доменная истинность не доказывается, строгий режим окружения и загрузка файлов контрактов не переносились.
- Вход не мутируется; результат детерминирован.
