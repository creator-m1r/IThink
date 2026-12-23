# Исполнитель доверенной цепочки алгоритмов

**Отдел:** FrontalLobe (планирование и ограниченное исполнение процедур).  
**Код:** [`AlgorithmChainEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/AlgorithmChainEngine.php).  
**Процедура runtime:** `frontal.algorithm_chain` версии `1.0.0`.  
**Источник переноса:** [`RitaChain.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaChain.php).  
**Тест:** `php AGI_php/tests/contract_consent_shapecore_chain_capabilities.php`.

## Назначение

Цепочка — данные ограниченного языка: шаги ссылаются на зарегистрированные PHP-алгоритмы и результаты уже выполненных шагов через `{$step, path}`. Исполнитель проверяет направленный ациклический граф, вычисляет глубину, считает SHA-256 отпечаток определения, останавливается по бюджетам (глубина, шаги, время) или отмене, возвращает частичный результат с причиной и следующим шагом, поддерживает возобновление по снимку, привязанному к отпечатку цепочки. Произвольный код/пути из данных не исполняются; callables передаются PHP-вызывающим.

## Реестр (`registry`)

По явному списку алгоритмов `{id, version, environment?, state?, sourceHash?, dependencies?: [{id,version}], inputs?, output?, limitations?}`:
- учитываются только записи с `environment='php'` (по умолчанию `php`); дубликат ключа `algorithm:<id>@<version>` → ошибка;
- узлы: синтетический `algorithm:ithink.chain.run@1` + алгоритмы;
- рёбра `uses` по `dependencies` (если целевой узел отсутствует — в `missingDependencies`); рёбра `composes` от узла цепочки ко всем алгоритмам;
- ключи узлов/рёбер/пропусков сортируются; циклы ищутся замыканием достижимости по компонентам взаимной достижимости.

Выход: `ithink-chain-registry/1`: `nodes`, `edges`, `cycles`, `missingDependencies`.

## Спецификация цепочки

`spec = {steps: list<step>, limits?: {maxDepth?, maxSteps?, maxMillis?}}`; `step = {id, algorithm, args?, dependsOn?}`.
- `id` — `/^[A-Za-z0-9_-]{1,40}$/`, уникален; шагов `1..64`;
- `algorithm` — зарегистрированный PHP-алгоритм; `args` — массив; `dependsOn` — список id без себя;
- ссылки в `args`: только `{$step: id, path?: list<string|int>}`; ссылка добавляет зависимость; неизвестная ссылка/ссылка на себя → ошибка;
- топологический порядок (Kahn, готовые узлы сортируются по id); цикл → ошибка с перечнем; глубина шага = `1 + max(глубина зависимостей)`, предел `MAX_DEPTH=64`;
- пределы по умолчанию `maxDepth=32`, `maxSteps=32`, `maxMillis=5000`; максимумы `64/64/60000`; значения — целые `>=0`.

## Исполнение (`run(spec, resume?, cancel=false)`)

1. Нормализовать шаги, пределы, вычислить отпечаток: канонический JSON `{format:'ithink-chain-spec/1', steps:[{id,algorithm,args,dependsOn}]}` (ключи ассоциативных массивов отсортированы рекурсивно) → SHA-256.
2. Проверить снимок `resume`: формат `ithink-chain-resume/1`, совпадение `chain` с отпечатком, `done` — объект известных шагов, образующих непрерывный префикс топологического порядка, `used.steps === |done|`, `elapsedMs >= 0`.
3. Для каждого шага по порядку:
   - выполненные шаги пропускаются (`status='resumed'`);
   - проверить отмену → `cancelled`; глубину → `depth_limit`; число шагов → `step_limit`; прошедшее время → `time_limit` (проверка до шага);
   - раскрыть ссылки `{$step,path}` из уже выполненных результатов (отсутствие шага/пути → ошибка);
   - вызвать `invoke(algorithm, args)`; `InvalidArgumentException|TypeError` оборачивается с id шага; `stepsUsed++`;
   - после шага, если время исчерпано и остались невыполненные шаги → `time_limit`.
4. `next` — первый невыполненный шаг; `partial = stop !== 'complete' || next !== null`. Если `next === null`, остановка считается `complete`.
5. Сформировать `steps` со статусами `done|resumed|pending` и результатами, `used {steps,maxDepth,elapsedMs}`, `resume` (при partial): `{format:'ithink-chain-resume/1', chain, done, used:{steps,elapsedMs}}`.

## Выход

`ithink-chain/1`: `chain`, `steps`, `results`, `partial`, `stop` (`complete|depth_limit|step_limit|time_limit|cancelled`), `reason`, `next`, `limits`, `used`, `resume`.

`validate(spec, resume?)`: `ithink-chain-spec/1`, `status=VALID_CHAIN_SPEC`, `chain`, `steps`, `step_count`, `max_depth`, `limits`, `resumed_done_ids`, `resume_used`, `execution_performed=false`.

Процедура `frontal.algorithm_chain`: `operation ∈ {validate, registry}`; исполнение с callables доступно напрямую классу `AlgorithmChainEngine::run()`.

## Ошибки и ограничения

- Неверные шаги/ссылки/пределы/снимок/неизвестный алгоритм/цикл → `InvalidArgumentException`.
- Время проверяется между шагами, не внутри вызова; снимок не подписан и не доказывает истинность восстановленных результатов.
- Процедура JSON не исполняет цепочку (нет callables), только валидирует или строит реестр.
- Вход не мутируется; при фиксированных часах результат детерминирован.
