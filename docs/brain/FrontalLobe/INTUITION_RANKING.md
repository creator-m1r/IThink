# Ранжирование догадки: вероятные виды вопросов

**Отдел:** FrontalLobe (быстрая гипотеза до полного вывода).  
**Код:** [`QuestionHintRanker.php`](../../../AGI_php/src/Brain/FrontalLobe/QuestionHintRanker.php).  
**Процедура runtime:** `frontal.intuition_rank` версии `1.0.0`.  
**Источник переноса:** [`RitaIntuition.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaIntuition.php).  
**Тест:** `php AGI_php/tests/council_quality_impasse_intuition_capabilities.php`.

## Назначение

По явному решению ветвления и явным наборам свидетельств по темам ранжирует кандидатные виды вопросов в гипотезу-догадку: приоритет основания, точное сравнение дробей, порядок видов, топ-5 кандидатов, подготовленный ответ (если передан) и текст подсказки. Результат всегда `hypothesis` или `unknown`; истинность не подтверждается.

## Вход

- `branch`: `{kind, value}` — решение ветвления. Если отсутствует или `kind === 'out'` или `value !== 'guess'` → ранний `unknown` (без обработки тем).
- `text` — строка для поля `input` (по умолчанию `''`).
- `topics` — список `{id, name?|head?}`, берутся первые 3.
- `subject` — строка или `null`.
- `asked` — `{kind, address?}` (по умолчанию address `'asked'`).
- `evidence` — карта `topic_id => basis => kind => {score: [n,d], evidence?: list<string>}`; `basis ∈ {experience, sibling, typical, relation, analogy}`; `score`: целые `n >= 0`, `d > 0`.
- `labels` — карта `kind => подпись`; виды без подписи игнорируются.
- `kind_order` — карта `kind => int` (по умолчанию `999`).
- `hints` — `{guess?, none?}` с подстановками `{label}`, `{topic}`.
- `prepared` — карта `"topic_id|kind" => array` (готовый ответ со своим статусом).

## Алгоритм

1. Ранняя проверка ветвления: `branch = kind:value`; при отключённом ветвлении вернуть `unknown` с пустыми темами/кандидатами.
2. Взять первые 3 темы; если тем нет — `unknown`.
3. Накопление кандидатов (`candidates[kind]`):
   - `asked` добавляется с основанием `asked`, дробью `[1,1]`, уликой `[address]`, темой первой темы;
   - для каждой темы:
     - `experience`: все кандидаты добавляются с основанием `experience`;
     - если `experience` пуст — `sibling` с основанием `sibling`;
     - `typical` всегда;
     - `relation` всегда;
     - если `experience` пуст и `relation` пуст — `analogy`.
   - при добавлении вида, который уже есть: новый кандидат заменяет старого, если ранг основания меньше (`asked 0 < experience 1 < sibling 2 < typical 3 < relation 4 < analogy 5`) либо ранг равен и новая дробь строго больше (`n1*d2 > n2*d1`).
4. Если кандидатов нет — `unknown`.
5. Сортировка: ранг основания; при равенстве — большая дробь; при равенстве — `kind_order[kind] ?? 999`.
6. Взять первые 5; для каждого выставить `prepared` из карты по ключу `"topic|kind"` (или `null`).
7. Верхний кандидат задаёт `hint`: шаблон `hints.guess` с `{label}` и `{topic}`; `{topic}` = `subject`, иначе имя темы верхнего кандидата, иначе её id. `status='hypothesis'`.

## Выход

`ithink-intuition/1`: `status` (`hypothesis|unknown`), `input`, `topics`, `subject`, `likely` (кандидаты `{kind,label,basis,score,evidence,topic,status,prepared}`), `hint`, `branch`, `truth_verified=false`, `fact_promotion=false`, `input_mutated=false`.

## Ошибки и ограничения

- Неизвестное поле, неверные типы, неизвестное основание, неверная дробь, неизвестные ключи подсказок → `InvalidArgumentException`.
- Распознавание тем/слов, поиск по лексикону и миру, готовые ответы из БД источником не подключаются — всё передаётся явно.
- Догадка не идёт в вывод как знание и не подтверждается ранжированием.
- Вход не мутируется; результат детерминирован.
