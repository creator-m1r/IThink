# Разбор текста задачи в упорядоченный план-кандидат

**Отдел:** FrontalLobe (планирование задач).  
**Код:** [`TaskPlanParser.php`](../../../AGI_php/src/Brain/FrontalLobe/TaskPlanParser.php).  
**Процедура runtime:** `frontal.task_plan` версии `1.0.0`.  
**Источник переноса:** [`RitaPlanner.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaPlanner.php).  
**Тест:** `php AGI_php/tests/planning_motive_consistency_revision_capabilities.php`.

## Назначение

Чистая функция текста и **явного словаря** `vocab`: разбирает цель через двоеточие, маркеры порядка, условия с цепочкой ветвей, циклы «повтори N раз» и «пока C, повтори X», затем сопоставляет шаги с действиями/ядром и рендерит план. Память не читается и не пишется; шаги остаются кандидатами, несопоставленные шаги дают явный вопрос.

## Вход

`vocab`: `{word: map<role,list<string>>, label: map<string,string>, kernel: map<stem,command>}`. Роли слов: `purpose`, `first`, `next`, `last`, `else`, `if`, `then`, `while`, `repeat`, `times`, `or`, `conj`. Отсутствующие роли допустимы (соответствующие ветви не срабатывают; для `conj=[]` логика «и» не применяется). Подписи `label` подставляют `{key}`; при отсутствии ключа используется сам ключ.

- `plan(string $task, array $vocab): array` — разбор текста.
- `bind(array $plan, array $vocab, callable $resolve): array` — `$resolve(текст шага) → ['act' => id|null]`.
- `kernelOf(string $text, array $vocab): ?string` — первая основа `kernel`, с которой начинается слово шага.
- `signalled(array $plan): bool` — есть ли признак плана.
- `render(array $plan, array $vocab): string` — текст по номерам с подписями.

Процедура runtime:
- `operation='plan'`: `{task, vocab}`;
- `operation='bind'`: `{plan, vocab, act_map?}` — `act_map` заменяет callable: `map<text,act_id|null>`;
- `operation='render'`: `{plan, vocab}`;
- `operation='signalled'`: `{plan}`.

## Алгоритм (бумага и PHP)

1. **Нормализация**: заменить табуляции/множественные пробелы на один, обрезать края; пустой текст → `shape=empty`, вопрос `label(empty)`.
2. Если текст начинается со слова роли `purpose` (с границей `\s,:` или концом) → `shape=purpose`, шагов нет.
3. Разбиение на пункты:
   - разделители: `;`, перевод строки, знаки `.!?` с последующей заглавной буквой (не после цифры), начало нумерованного пункта `\d+[.)]`;
   - пункт, начинающийся со слова `else`, присоединяется к предыдущему через `, `;
   - снять ведущий маркер `\d+[.)]` или `[-—•]`.
4. **Цель через двоеточие**: если пункт совпадает с `^([^:]{2,80}):\s*(.+)$` и левая часть не начинается с маркера порядка/`if`/`while`/`repeat` — добавить шаг `goal` (первая буква заглавная), `signals++`, сбросить `prev`, продолжить разбор правой части.
5. Разбиение пункта по маркерам порядка (`first`, `next`, `last`, сначала длинные слова) с сохранением маркера в начале фрагмента; в начале фрагмента маркер снимается, `signals++`, `first` даёт `after=[]`, иначе `after=prev`.
6. Снять хвостовой союз из `word.conj`.
7. **Цикл N раз**: `repeat\S* (.+?) (\d+) times\S*` → шаг `loop` с `loop={times:N}`, `signals++`.
8. **Пока**: `while C, [repeat] X` → шаг `loop` с `text=X` (с заглавной), `loop={while:C}` (с заглавной), `signals++`.
9. **Условие**: `if ...`:
   - разбить по `,?\s+else\s+`; для каждого фрагмента:
     - если `if C, do X`: `logic` и `parts` из `logic(C)` (`or` → `or`; иначе `conj` → `and`; иначе `null`); условие получает `after = (первый ? after : [falseFrom])` и `branch = (первый || falseFrom===null ? null : {if:falseFrom,on:false})`; ветка «да» получает `after=[condId]`, `branch={if:condId,on:true}`; `falseFrom=condId`, `open=true`, `lastCond=condId`;
     - иначе ветка «иначе»: `after = (falseFrom!==null ? [falseFrom] : [])`, `branch = (falseFrom!==null ? {if:falseFrom,on:false} : null)`, `open=false`.
   - если `open` остался — добавить вопрос `label(q_else, {c: текст условия})`.
   - `prev = концы ветвей`.
10. Иначе — обычный шаг `action` с `after=prev`.
11. Если шагов нет → `shape=empty` + вопрос `empty`.
12. Для шагов `action` без пробела и длиной `<4` — вопрос `q_short`.
13. Если шагов `> MAX_STEPS (20)` → `shape=too_large`, оставить первые 20, вопрос `q_long` с `{max}`.
14. `shape`: `looping`, если есть `loop`; иначе `branching`, если есть условие/ветвь; иначе `single` (1 шаг) или `linear`.

`bind`: для каждого шага, кроме `condition`: `act = resolve(text).act`, `kernel = kernelOf(text)`, `status = act? 'act' : (kernel? 'kernel' : 'unknown')`; для `unknown` не-goal добавить вопрос `q_unknown`; вопросы уникальны.
`signalled`: `signals !== 0 && (шагов >= 2 || есть loop)`.
`render`: строки `<id>. <tag><text><by>` с подписями; затем вопросы с `? `. Для condition-ветви с `branch.on=false` тег `no (if id)`.

## Выход `plan`

`ithink-task-plan/1`: `{shape, steps, questions, signals}`; шаг: `{id, text, kind: goal|action|condition|loop, after, branch, logic, loop, act, kernel, status}` (+ `parts` у условия).

## Ошибки и ограничения

- Некорректный словарь (`word` не списки строк, пустые слова/основы), отсутствие `steps`/`questions`/`signals` в плане, неверный тип шага → `InvalidArgumentException`.
- Вся предметная лексика находится в данных `vocab`; в PHP только порядок разбора.
- Парсер не исполняет шаги и не подтверждает, что план корректен; шаги — кандидаты.
- Чистая функция, вход не мутируется; результат детерминирован.
