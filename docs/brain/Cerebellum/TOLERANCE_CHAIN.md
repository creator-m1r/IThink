# Размерная цепь 1D, извлечение цепей сборки и подбор посадок

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`ToleranceChainSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ToleranceChainSolver.php).  
**Процедура runtime:** `cerebellum.tolerance_chain` версии `1.0.0`.  
**Источник переноса:** [`RitaToleranceChain.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaToleranceChain.php).  
**Тест:** `php AGI_php/tests/tolerance_chain_capabilities.php`.

## Назначение

Расчёт замыкающего звена плоской размерной цепи 1D методом максимума-минимума или вероятностным методом (ГОСТ 16320), автоматическое извлечение 1D-цепей вдоль осей сборки из графа сопряжений, проверка пределов зазора и подбор посадок ГОСТ 25346/25347 из явного справочника. Единицы цепей и сборок — мм; посадки — мкм. Все величины цепи преобразуются в целые доли `1e-9` мм, поэтому номинал и отклонения не накапливают двоичную погрешность. SQL, база данных и внешние файлы не открываются: цепь, сборка и справочник посадок передаются явными массивами.

## Операции `analyze`

`analyze(array $input)` принимает только поля `operation`, `chain`, `gaps`, `assembly`, `options`, `need`, `catalog`; неизвестное поле или неверный тип — `InvalidArgumentException`. Операция по умолчанию — `solve`.

| Операция | Вход | Результат |
|---|---|---|
| `solve` | `chain`, необязательный `gaps` | `solve(chain, gaps)` |
| `extract` | `assembly`, `options` | `extract(assembly, options)` |
| `solve_assembly` | `assembly`, `options` | `solveAssembly(assembly, options)` |
| `select_fits` | `need`, `catalog` | `selectFits(need, catalog)` |

Ответ обёртки: `{format:'ithink-tolerance-chain/1', operation, result, sql_used:false, input_mutated:false}`.

## Расчёт готовой цепи: `solve`

Вход: `['links'=>[['nominal'=>мм,'es'=>мм,'ei'=>мм,'sign'=>+1|-1],...], 'mode'=>'min_max'|'probabilistic', 'risk'=>t, 'scatter'=>[имя=>k], 'gap_min'=>мм, 'gap_max'=>мм]`. Допускаются альтернативные ключи списка `chain` или числовые ключи; пределы зазора — в `limits` или вторым аргументом `gaps`.

Алгоритм:

1. Если звеньев нет — отказ `empty chain`.
2. Режим: `null`/пусто — `min_max`; синонимы `min_max`, `minmax`, `min-max`, `max_min`, `maxmin`, `worst_case`, `worst` — `min_max`; `probabilistic`, `prob`, `probabilistic_16320`, `statistical`, `g16320` — `probabilistic`; иначе отказ `mode`.
3. Пределы зазора: `gap_min`/`gap_max` берутся из `gaps`, иначе из `limits` или полей цепи; нечисловое значение → `gap_min is not a number` / `gap_max is not a number`; `gap_min > gap_max` → `gap_min is greater than gap_max`.
4. Для каждого звена:
   - не объект → `link {i}: not an object`;
   - `nominal`, `es` (по умолчанию 0), `ei` (по умолчанию 0) переводятся в целые доли; нечисловое/неконечное/булево → `link {i}: nominal is not a number` или `link {i}: deviation is not a number`;
   - `sign` по умолчанию `+1`; допустимы только `+1` и `-1`, иначе `link {i}: sign must be +1 or -1`;
   - `T_i = es - ei`; при `T_i < 0` — отказ `negative tolerance`;
   - накопление: `nominal += sign*nominal_i`; `mid += sign*(es_i+ei_i)` (удвоенная середина поля); `tolMax += T_i`;
   - в вероятностном режиме `k_i` берётся из явного поля `k`, иначе из `distribution`/`dist`/`law` (по умолчанию `normal`) по карте `SCATTER` (`normal`/`gauss`=1.0, `uniform`/`equal`=1.73, `triangular`/`triangle`=1.22), дополненной/переопределённой полем `scatter` цепи (значения `>0`); неизвестное распределение → `link {i}: distribution`; накопление дисперсии `variance += k_i^2 * T_i^2`.
5. Минимум-максимум: `tolerance = tolMax`; `es = intdiv(mid + tolerance, 2)`; `ei = intdiv(mid - tolerance, 2)`.
6. Вероятностный: `risk` из цепи, если число `>0`, иначе `3.0`; `sigma = sqrt(variance)/3`; `tolerance = round(risk*sigma)`; `es = round((mid+tolerance)/2)`; `ei = round((mid-tolerance)/2)`; `prob_reject = 1 - erf(risk/sqrt(2))` (приближение Абрамовица — Стегана, точность ~`1.5e-7`).
7. Если `es < ei` — отказ `negative tolerance`.
8. Абсолютные пределы: `min_abs = nominal + ei`, `max_abs = nominal + es`. Если задан хотя бы один предел: `pass = (gap_min===null || min_abs>=gap_min) && (gap_max===null || max_abs<=gap_max)`, иначе `pass=null`.
9. Малые значения (`|x| < 1e-12`) приводятся к `0.0`. Любое исключение внутри расчёта → `ok=false`, `error='calculation error: ...'`.

Ответ: `{ok, nominal, es, ei, tolerance, min_abs, max_abs, gap_min, gap_max, pass, mode, risk, sigma, prob_reject, error}`.

## Извлечение цепей сборки: `extract`

Вход: `assembly` с `parts` (у каждой детали `id` и непустые `features`: имя грани → `{axis, at, es?, ei?}`) и `mates` (сопряжения `{kind, bodyA, a, bodyB, b, offset?, es?, ei?, id?}`); `options` — `axes`, `target_gap_min`, `target_gap_max`, `fits`, `fit_requests`.

Алгоритм:

1. Проверка входа: нет непустого `parts` → `input`; деталь не массив → `part.{i}`; пустой/нестроковый `id` → `part.{i}.id`; повтор `id` → `part.{i}.duplicate`; нет непустых `features` → `part.{id}.features`.
2. Грань: нестроковое/пустое имя → `part.{id}.feature`; значение не массив → `part.{id}.feature.{name}`; пустая/нестроковая ось → `...axis`; нечисловое `at` → `...at`; `es < ei` или нечисловые отклонения → `...tolerance`. Значения переводятся в доли `1e-9` мм.
3. Сопряжения: поддерживаются виды `coincident`, `distance`, `offset`, `flush` (остальные пропускаются). Не массив → предупреждение `mate.{i}`. Ссылка на отсутствующую грань → `mate.{i}.a` или `mate.{i}.b`. Разные оси граней → сопряжение не связывает. Нечисловые/противоречивые `offset`/`es`/`ei` → предупреждение `mate.{i}`. Идентификатор `id` сохраняется как строка, иначе `m{i}`.
4. Оси — все оси граней, при `options.axes` — пересечение с явным списком; сортировка.
5. Для каждой оси строятся рёбра: размер детали между соседними по `at` гранями (`nominal=b.at-a.at`, `es=b.es-a.ei`, `ei=b.ei-a.es`) и рёбра сопряжений той же оси.
6. Контуры ищутся обходом в глубину по отсортированным узлам и индексам рёбер; каждое обратное ребро даёт обход `cycleWalk` с защитой от более чем `count(edges)+1` шагов. Повтор контура отсекается по отсортированному набору номеров рёбер.
7. Замыкающее звено контура: если нет ни одного ребра детали — контур пропускается. Знак ребра `ξ=+1`, если обход идёт от `u` к `v`, иначе `-1`. Считаются `nominal = Σ ξ*A_i`, `mid = Σ ξ*(es_i+ei_i)`, `tol = Σ T_i`. При `tol < 0` — отказ `link.tolerance`. При `nominal < 0` все знаки инвертируются, `nominal` и `mid` меняют знак. `es = intdiv(mid+tol, 2)`, `ei = intdiv(mid-tol, 2)`.
8. Каждое звено результата содержит `kind`, `part`, `from`, `to`, `nominal`, `es`, `ei`, `sign`; деталь и её грани записываются в `parts`. Проверка пределов `target_gap_min/max` (из `options` или `assembly`) даёт `pass`.
9. Цепи сортируются по `[axis, nominal, link_count]`. Результат содержит `ok`, `error`, `axes`, `chains`, `fits`, `warnings`. Любое исключение → `ok=false`, `error='calculation error'`.

## Сводка по сборке: `solveAssembly`

Извлекает цепи, считает `passed`/`failed` по `pass`. В вероятностном режиме (`options.mode` или `assembly.mode`) для каждой цепи с непустыми `links` выполняется вероятностный `solve` с риском/рассеянием из `options`, в цепь добавляются `mode` и `prob_reject`, а общая доля отказа вычисляется как `1 - Π(1 - prob_reject)` с округлением до 9 знаков. Добавляет `gap_min`, `gap_max`, `passed`, `failed`, `fits`, `prob_reject`, `warnings`; `mode` по умолчанию `min_max`.

## Подбор посадок: `selectFits`

Вход `need`: `application`, `kind`, `target_clearance_um` (или `target_clearance` в мм → ×1000), `hole_class`, `shaft_class`, `limit` (по умолчанию 3, минимум 1). Справочник `catalog` — строки с `designation`, `application`, `hole_class`, `shaft_class`, `clearance_min_um`, `clearance_max_um`.

1. Плохая строка → предупреждения `fit.{i}`, пустой `designation` → `fit.{i}.designation`, нечисловые/перевёрнутые пределы → `fit.{i}.clearance`.
2. Фильтры: `application` (без учёта регистра), `hole_class`/`shaft_class` (`strcasecmp`), `kind`: `clearance|clear|gap` — `min>=0`; `transition|trans` — `min<0 && max>0`; `interference|press|tight` — `max<=0`; иное — без фильтра.
3. Оценка: `+1000` при совпадении `application`; при заданной цели вычитается `|mid - target|`, где `mid=(min+max)/2`. Сортировка по убыванию оценки, затем по `designation`; возвращаются первые `limit`, `count` — общее число подходящих.
4. Каждая посадка содержит `designation`, `hole_class`, `shaft_class`, `application`, `hole`, `shaft`, `clearance_min_um`, `clearance_max_um`, `nominal_clearance_um`, `score`. Любое исключение → `ok=false`, `error='calculation error'`.

`fitsFor` (внутри `extract`/`solveAssembly`): при наличии каталога `fits` и запросов `fit_requests` либо сопряжений с полем `application` подбирает посадки и добавляет поле `requested`.

## Ограничения

- Результаты — кандидатные расчёты; они не подтверждают нормативное проектирование, сертификацию, безопасность или готовность к применению.
- Вероятностный метод использует нормальное приближение хвоста и заданные вызывающей стороной коэффициенты риска/рассеяния.
- Извлечение цепей ограничено прямыми гранями вдоль осей и видами сопряжений `coincident|distance|offset|flush`; произвольная геометрия и нелинейные сопряжения не моделируются.
- Автоматическое повышение знаний и внешние действия не выполняются.
