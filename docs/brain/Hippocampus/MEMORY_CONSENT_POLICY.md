# Политика согласия на память

**Отдел:** Hippocampus (управление памятью и приватностью).  
**Код:** [`MemoryConsentPolicy.php`](../../../AGI_php/src/Brain/Hippocampus/MemoryConsentPolicy.php).  
**Процедура runtime:** `memory.consent_policy` версии `1.0.0`.  
**Источник переноса:** [`RitaConsent.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/infra/RitaConsent.php).  
**Тест:** `php AGI_php/tests/contract_consent_shapecore_chain_capabilities.php`.

## Назначение

Чистая политика уровней согласия на память:
- `allows(level, kind)` — какие виды записей разрешены и разрешён ли текст;
- `reduce(level, kind, body)` — сворачивание тела записи на уровне `minimal`;
- `parse(text, pending, lexicon, answers)` — разбор реплики по явному словарю фраз в действие согласия.

Политика не удаляет и не переписывает хранимые данные; фактические операции забывания/очистки остаются явными внешними действиями.

## Уровни

`full` — всё, текст разрешён; `medium` — виды `block:intent, block:segments, block:solve, block:construct, block:cause, block:person, block:scale, block:quiz` без текста; `minimal` — виды `block:intent, block:segments, block:solve` без текста; `none` — ничего.

- `allows`: возвращает `{allowed, text_allowed}`.
- `reduce`: при `level !== 'minimal'` или не-массиве возвращает тело без изменений; на `minimal`:
  - `block:intent` → `{kind, verb}`;
  - `block:segments` → список `{kind}` по элементам;
  - `block:solve` → `{solver, ok}`;
  - иной вид → `[]`.
- `parse`:
  1. Привести текст: нижний регистр, `ё → е`, обрезать пробелы и `. ! ?`; пустой или длиннее 80 знаков → `null`.
  2. Если `pending=true` и текст — ровно цифра `1..4` → `{do:'set', level: LEVELS[digit-1]}`.
  3. Взять строки `lexicon` (+ `answers` при `pending=true`), заменить `ё → е` в фразе; отсортировать по убыванию длины фразы (при равенстве — порядок входа).
  4. Первая фраза, встречающаяся в тексте как отдельное слово (`(?<!\p{L})фраза(?!\p{L})`), определяет действие:
     - `forget` или `ask` → `{do: action}`;
     - значение из `full|medium|minimal|none` → `{do:'set', level: action}`;
     - иное действие — строка пропускается.
  5. Нет совпадения → `null`.

## Вход процедуры

`{operation: allows|reduce|parse, level?, kind?, body?, text?, pending?, lexicon?, answers?}`. Результат в `output.consent.result`.

## Ошибки и ограничения

- Неизвестный уровень, пустой вид записи, некорректная строка словаря → `InvalidArgumentException`.
- Фразы словаря ожидаются нормализованными (нижний регистр, без `ё`); само удаление/сжатие хранилища не выполняется.
- Вход не мутируется; результат детерминирован.
