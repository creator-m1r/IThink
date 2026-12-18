# AL-AR04-316 — Optimization, Search and Resource-Aware Problem Solving

**Статус:** L1 — архитектурная спецификация и проектные тестовые сценарии.  
**Версия:** 1.0  
**Область:** формулирование задач оптимизации, поиск, точные и эвристические методы, многокритериальные решения, доказательство оптимальности, управление вычислительными ресурсами.

## 1. Назначение

AL316 определяет общий контур, который переводит формальную задачу в пространство допустимых решений, организует поиск, поддерживает один или несколько методов решения, учитывает ресурсы и публикует результат с точным уровнем доказанности. Оптимизатор не должен смешивать качество найденного решения с доказанностью того, что лучше уже не существует.

Основная модель задачи задаётся как `OptimizationProblem = (X, D, C, F, Direction, U, Preferences, Scope, Provenance, Budget, Version)`, где X — переменные решения, D — их домены, C — ограничения, F — один или несколько критериев, U — модель неопределённости, Preferences — правила компромисса, Budget — вычислительные ограничения.

## 2. Классы результата и статусы

- **FEASIBLE:** кандидат удовлетворяет исходным hard constraints в рамках объявленной численной семантики.
- **BEST_KNOWN:** лучший кандидат, обнаруженный в текущем поиске/архиве; глобальная оптимальность не установлена.
- **LOCALLY_OPTIMAL:** критерий локальной оптимальности выполнен для конкретно указанной окрестности, набора допустимых ходов и метода проверки.
- **GLOBALLY_OPTIMAL:** доказано, что нет допустимого решения с лучшим значением для всей заявленной области модели; необходимы валидные глобальные границы, полное доказательство или исчерпывающий поиск.
- **PARETO_NONDOMINATED:** кандидат не доминируется в текущем сравнительном множестве; это не доказывает глобальную Pareto-оптимальность.
- **PARETO_OPTIMAL:** доказано отсутствие допустимого доминирующего решения для полной модели.
- **INFEASIBLE:** отсутствие допустимых решений доказано для формальной модели.
- **UNBOUNDED:** целевая функция не ограничена в допустимом направлении, что установлено корректным свидетельством.
- **PARTIAL / UNKNOWN / RESOURCE_EXHAUSTED:** поиск не завершён или результат не установлен.

`BEST_KNOWN` не означает `OPTIMAL`. `PARETO_NONDOMINATED` в конечном архиве не означает полноту Pareto front. Невозможность найти решение в пределах времени не означает INFEASIBLE. Результат относится к точной версии модели и предпосылок.

## 3. Формулирование и валидация задачи

Контракт должен явно задавать переменные решения, домены, единицы, дискретность, допустимые значения, hard constraints, objective functions, направление оптимизации, временной горизонт, сценарии, неопределённость, предпочтения и ресурсные лимиты. Исходная постановка сохраняется неизменяемо. Нормализация не имеет права менять смысл ограничений, единицы или знаки целей.

Hard constraints отделяются от preferences. Ограничения безопасности, физической допустимости, закона, прав и договорных обязательств не могут превращаться в штрафы objective function без отдельного человеческого решения и доказательства того, что такой компромисс вообще допустим. Penalty formulation не гарантирует эквивалентность исходной constrained problem без соответствующих условий.

До оптимизации выполняется feasibility analysis. Приоритет — получить допустимый incumbent либо корректно установить infeasibility. Для крупных задач поиск feasible solution и доказательство optimality могут иметь совершенно разные вычислительные бюджеты и стратегии.

## 4. Архитектура поиска

Поиск разделён на следующие независимые контуры:

1. **Candidate generation:** формирование потенциальных решений.
2. **Feasibility validation:** проверка всех исходных ограничений.
3. **Objective evaluation:** вычисление критериев с единицами, precision и сценариями.
4. **Incumbent/archive management:** сохранение лучших допустимых вариантов.
5. **Bound construction:** получение валидных lower/upper bounds.
6. **Search control:** выбор следующего узла, кандидата или neighborhood.
7. **Proof/termination:** установление локального/глобального результата либо фиксация незавершённости.
8. **Resource scheduling:** распределение CPU, RAM, I/O, времени и параллельных слотов.

Эти контуры взаимодействуют через типизированные события и версионированное состояние. Эвристический генератор не может самостоятельно пометить свой результат как допустимый, а оценщик не может объявить оптимальность без доказательной части.

## 5. Семейства методов

Метод выбирается по структуре задачи, а не по моде или названию:

- enumeration и dynamic programming для конечных/структурированных пространств;
- SAT/SMT, CSP и pseudo-Boolean optimization для логических и дискретных ограничений;
- LP/MILP и branch-and-bound для линейных непрерывных/целочисленных моделей;
- branch-and-cut и decomposition для больших структурированных задач;
- convex optimization и conic methods при подтверждённой выпуклости;
- nonlinear/global optimization с релаксациями, интервальными оценками и spatial branch-and-bound;
- local search, tabu, simulated annealing, evolutionary и swarm methods для поиска хороших кандидатов без автоматической гарантии оптимальности;
- Bayesian optimization и surrogate-assisted methods для дорогих black-box evaluations;
- multiobjective evolutionary/decomposition methods для приближённого построения trade-off set;
- robust/stochastic optimization для неопределённости, если distribution/set semantics заданы.

Метод сопровождается declaration of guarantees: полнота, сходимость, допустимость, тип bound, доказуемость gap, чувствительность к округлению и применимые предположения.

## 6. Branch-and-bound, bounds и доказательство оптимальности

Branch-and-bound хранит открытые узлы, допустимый incumbent, bound каждого узла, branching decisions и причины fathoming. Для minimization valid lower bound не может превышать истинный минимум соответствующей области; для maximization используется симметричная верхняя граница. Любое отсечение требует математически обоснованного условия.

Global optimality может быть объявлена только когда все оставшиеся области корректно исключены, либо когда глобальные bounds совпали с incumbent в рамках доказанной численной семантики/сертификата. Gap вычисляется по зафиксированной формуле, знаку, масштабу и единицам. Нельзя сравнивать абсолютный gap одной шкалы с относительным gap другой, не показывая формулу.

Эвристика выбора ветви может ускорить поиск, но не должна отбрасывать proof-relevant узлы. Learned branching, node selection, primal heuristics и solver configuration допустимы как guidance layer; correctness остается у проверяемого solver core. Сертификаты оптимальности сохраняются и независимо проверяются, когда формат доступен.

## 7. Локальный поиск и метаэвристики

Локальный поиск задаёт neighborhood, move operators, feasibility policy, acceptance criteria, tabu/visited state и termination rule. Локальная оптимальность требует проверить всё множество ходов, определённое критерием, либо применить алгоритм с соответствующей гарантией. Случайная выборка соседей не доказывает отсутствие улучшающего хода.

Метаэвристики могут быстро находить качественные решения в огромных пространствах, но обычно не дают доказательства глобальной оптимальности. Для каждого запуска сохраняются seed, параметры, версия оператора, траектория, критерии остановки и распределение результатов повторных запусков. Повторные запуски с одинаковым seed не считаются независимыми экспериментами.

## 8. Многокритериальная оптимизация

Для нескольких критериев система хранит вектор целей, направления, масштабы и Pareto archive. Dominance определяется на согласованной системе направлений и с явной численной tolerance. Недоминируемость в найденном конечном архиве означает только, что кандидат не доминируется текущими архивными элементами.

Полная Pareto front может быть бесконечной или вычислительно недоступной. Поэтому приближённый фронт описывается coverage, spread/diversity, epsilon indicator, hypervolume reference point, sampling budget и известными пробелами. Скаляризация, веса, lexicographic preferences, epsilon-constraint и aspiration levels являются явными политиками предпочтений, а не нейтральным математическим фактом. Изменение предпочтений создаёт новую decision record.

## 9. Неопределённость, робастность и чувствительность

Робастная оптимизация должна назвать семантику неопределённости: uncertainty set, probability distribution, scenario set, correlation structure, confidence level или ambiguity set. Worst-case optimization, chance constraints, stochastic programming и distributionally robust optimization не взаимозаменяемы.

Результат сопровождается чувствительностью к параметрам, структурным предположениям и scenario weights. Изменение данных или среды за пределами validity envelope требует revalidation. Оптимальное решение ошибочной модели может быть хуже допустимого инженерного решения, поэтому AL316 не подменяет model validation AL301–304.

## 10. Resource-aware orchestration

Resource scheduler управляет CPU quotas, RAM, I/O, энергией, временем, solver slots и deadline slack. Для каждой задачи задаются priority, criticality, preemption policy, minimum useful budget и resume policy. Система может распределять ресурсы по expected value of computation, urgency, proof importance и fairness, но не должна лишать обязательные safety/verification процессы минимально необходимого ресурса.

При дефиците ресурсов допускается снизить параллелизм, выбрать memory-light solver, сохранить checkpoint, остановить эвристическую ветвь или вернуть best-known incumbent. Нельзя скрытно ослабить constraints или понизить критерий доказательства. Результат после timeout — это состояние поиска, а не математический вывод об отсутствии решения.

## 11. Checkpoint, resume и воспроизводимость

Checkpoint атомарно фиксирует model digest, incumbent, objective vector, active frontier, bounds, random state, solver/version, configuration, resource budget, worker ownership и event cursor. Resume проверяет совместимость модели, solver и checkpoint schema. Если часть состояния не воспроизводима, система явно сообщает, какие свойства resume гарантирует: exact replay, deterministic continuation или best-effort recovery.

Параллельный поиск требует уникального владения узлами/partition, duplicate detection, корректной публикации incumbent и восстановления после отказа worker. Потеря worker не должна приводить к потере неучтённой части proof frontier, если заявляется полнота.

## 12. Benchmarking и настройка алгоритмов

Сравнение методов использует заранее определённые instance sets, training/validation/test splits, повторные seeds, hardware profile, timeouts, memory limits и censoring-aware statistics. Публикуются не только средние runtime, но и feasibility rate, objective quality, gap trajectory, time-to-first-feasible, time-to-target, proof completion rate и resource consumption.

Algorithm configuration может оптимизировать runtime или solution quality; обе цели могут конфликтовать. Настройка на одной выборке не гарантирует перенос на другую структуру или размер экземпляров. Learned configuration и solver heuristics проходят held-out evaluation и не меняют математические гарантии базового алгоритма.

## 13. Постпроверка и доказательное досье

Перед публикацией candidate независимо проверяется по исходной модели, а objective vector пересчитывается отдельным evaluation path. Досье включает исходную постановку, model version, решение, feasibility report, objective values, lower/upper bounds, gap formula, Pareto/robustness status, solver configuration, seeds, resource usage, checkpoint lineage, stop reason, certificates, hardware profile и known limitations.

## 14. Интеграции

- AL315 предоставляет формальные ограничения, proof certificates и математические проверки; AL316 использует их для доказательства bounds и оптимальности.
- AL301–304 предоставляют модели физических процессов и ограничений; их эмпирическая валидность остаётся отдельной обязанностью.
- AL308 формирует цели и приоритеты; AL316 не меняет цель скрытно.
- AL309 должен быть отдельным контуром авторизации внешних действий; наличие оптимального плана не является разрешением на его исполнение.
- AL310 оценивает исходы и drift; AL311 сохраняет provenance и epistemic status.
- AL314 может предлагать переносимые стратегии поиска, но они остаются гипотезами/эвристиками до validation.
- AL300/306/307 обеспечивают metacognitive control, recovery, checkpoint lineage и continuity.

## 15. Процедуры AL316.01–AL316.50

### AL316.01 — Register optimization contract

**Назначение:** Capture decision variables, domains, hard constraints, objectives, direction, units, uncertainty, horizon, acceptance thresholds and proof requirements.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Capture decision variables, domains, hard constraints, objectives, direction, units, uncertainty, horizon, acceptance thresholds and proof requirements.

### AL316.02 — Classify problem structure

**Назначение:** Identify continuous, integer, mixed-integer, combinatorial, stochastic, dynamic, multiobjective, black-box or hybrid structure.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Identify continuous, integer, mixed-integer, combinatorial, stochastic, dynamic, multiobjective, black-box or hybrid structure.

### AL316.03 — Validate mathematical formulation

**Назначение:** Check variable domains, constraint dimensions, objective semantics, feasibility assumptions and omitted decision dependencies.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Check variable domains, constraint dimensions, objective semantics, feasibility assumptions and omitted decision dependencies.

### AL316.04 — Separate hard constraints from preferences

**Назначение:** Encode safety, legal, physical and contractual limits as non-negotiable constraints; never convert them into weighted penalties without explicit approval.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Encode safety, legal, physical and contractual limits as non-negotiable constraints; never convert them into weighted penalties without explicit approval.

### AL316.05 — Normalize objective directions and scales

**Назначение:** Convert maximize/minimize conventions consistently while preserving original units and reporting transformations.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Convert maximize/minimize conventions consistently while preserving original units and reporting transformations.

### AL316.06 — Detect redundant and dominated constraints

**Назначение:** Identify provably redundant constraints and dominated options; retain provenance and require equivalence-preserving proof before removal.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Identify provably redundant constraints and dominated options; retain provenance and require equivalence-preserving proof before removal.

### AL316.07 — Analyze feasibility before optimization

**Назначение:** Find a feasible point or establish infeasibility for the modeled domain; do not confuse failure to find with proof of absence.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Find a feasible point or establish infeasibility for the modeled domain; do not confuse failure to find with proof of absence.

### AL316.08 — Construct an initial feasible incumbent

**Назначение:** Use constructive heuristics, greedy procedures or known feasible patterns; validate every candidate against the original constraints.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Use constructive heuristics, greedy procedures or known feasible patterns; validate every candidate against the original constraints.

### AL316.09 — Build relaxation hierarchy

**Назначение:** Create valid lower/upper bounds through LP, convex, Lagrangian, semidefinite or problem-specific relaxations with documented validity.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Create valid lower/upper bounds through LP, convex, Lagrangian, semidefinite or problem-specific relaxations with documented validity.

### AL316.10 — Select exact or heuristic solver family

**Назначение:** Choose methods by problem class, proof needs, scale, data availability, resource limits and acceptable optimality gap.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Choose methods by problem class, proof needs, scale, data availability, resource limits and acceptable optimality gap.

### AL316.11 — Generate candidate solutions

**Назначение:** Enumerate or construct candidate decisions while recording their generation strategy, seed, parent and evaluation status.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Enumerate or construct candidate decisions while recording their generation strategy, seed, parent and evaluation status.

### AL316.12 — Evaluate objective vector

**Назначение:** Compute all objectives using declared functions, units, scenario set, precision and uncertainty model.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Compute all objectives using declared functions, units, scenario set, precision and uncertainty model.

### AL316.13 — Check candidate feasibility

**Назначение:** Evaluate every hard constraint independently and retain violation magnitudes, tolerances and numerical safeguards.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Evaluate every hard constraint independently and retain violation magnitudes, tolerances and numerical safeguards.

### AL316.14 — Maintain incumbent archive

**Назначение:** Store best feasible candidate, objective values, decision vector, proof status and immutable evaluation provenance.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Store best feasible candidate, objective values, decision vector, proof status and immutable evaluation provenance.

### AL316.15 — Apply branch-and-bound

**Назначение:** Maintain active nodes, incumbent, valid bounds, branching decisions and fathoming reasons; preserve correctness conditions.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Maintain active nodes, incumbent, valid bounds, branching decisions and fathoming reasons; preserve correctness conditions.

### AL316.16 — Select branching variables

**Назначение:** Use deterministic structural criteria or learned scores as ordering hints; never let a heuristic score invalidate valid bounds.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Use deterministic structural criteria or learned scores as ordering hints; never let a heuristic score invalidate valid bounds.

### AL316.17 — Generate valid cutting planes

**Назначение:** Add only cuts whose validity for the original feasible set is established; record derivation and scope.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Add only cuts whose validity for the original feasible set is established; record derivation and scope.

### AL316.18 — Apply constraint propagation and presolve

**Назначение:** Tighten domains and simplify formulation only with sound transformations or explicit non-certifying labels.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Tighten domains and simplify formulation only with sound transformations or explicit non-certifying labels.

### AL316.19 — Run local search

**Назначение:** Explore neighborhoods using defined move operators, acceptance criteria, tabu/visited memory and termination budget.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Explore neighborhoods using defined move operators, acceptance criteria, tabu/visited memory and termination budget.

### AL316.20 — Run metaheuristic search

**Назначение:** Apply evolutionary, annealing, swarm or other approximate search with explicit stochasticity, seed, diversity and stopping rules.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Apply evolutionary, annealing, swarm or other approximate search with explicit stochasticity, seed, diversity and stopping rules.

### AL316.21 — Configure solver portfolio

**Назначение:** Select and schedule complementary solvers based on instance features, prior validated performance and runtime overhead.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Select and schedule complementary solvers based on instance features, prior validated performance and runtime overhead.

### AL316.22 — Tune algorithm parameters

**Назначение:** Optimize configuration on training instances with held-out validation and safeguards against instance leakage.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Optimize configuration on training instances with held-out validation and safeguards against instance leakage.

### AL316.23 — Perform multi-start exploration

**Назначение:** Launch independent or stratified starting points; distinguish independent trajectories from repeated identical seeds.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Launch independent or stratified starting points; distinguish independent trajectories from repeated identical seeds.

### AL316.24 — Use large-neighborhood search

**Назначение:** Destroy and repair selected parts of a solution while preserving feasibility checks and recording neighborhood provenance.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Destroy and repair selected parts of a solution while preserving feasibility checks and recording neighborhood provenance.

### AL316.25 — Manage search frontier

**Назначение:** Prioritize nodes or candidates by bound, promise, diversity, age or resource policy without silently dropping proof-relevant nodes.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Prioritize nodes or candidates by bound, promise, diversity, age or resource policy without silently dropping proof-relevant nodes.

### AL316.26 — Prune search regions

**Назначение:** Discard a region only when infeasibility, dominance or a valid bound proves it cannot improve the required result.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Discard a region only when infeasibility, dominance or a valid bound proves it cannot improve the required result.

### AL316.27 — Track global lower and upper bounds

**Назначение:** Maintain certified bounds and derive optimality gap using consistent objective scaling and sign conventions.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Maintain certified bounds and derive optimality gap using consistent objective scaling and sign conventions.

### AL316.28 — Verify local optimality

**Назначение:** Define neighborhood and local-optimality criterion; evaluate all required moves or provide method-specific guarantee.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Define neighborhood and local-optimality criterion; evaluate all required moves or provide method-specific guarantee.

### AL316.29 — Verify global optimality

**Назначение:** Require exhaustive proof, valid global bound convergence, certificate or complete enumeration under declared assumptions.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Require exhaustive proof, valid global bound convergence, certificate or complete enumeration under declared assumptions.

### AL316.30 — Represent multiobjective trade-offs

**Назначение:** Maintain objective vectors and nondominated candidates without collapsing conflicting criteria into an unapproved scalar score.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Maintain objective vectors and nondominated candidates without collapsing conflicting criteria into an unapproved scalar score.

### AL316.31 — Approximate Pareto frontier

**Назначение:** Use decomposition, epsilon-constraint, evolutionary or other methods; report coverage, spread, approximation and missing regions.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Use decomposition, epsilon-constraint, evolutionary or other methods; report coverage, spread, approximation and missing regions.

### AL316.32 — Apply preference articulation

**Назначение:** Capture stakeholder priorities, lexicographic order, aspiration levels or utility functions with provenance and revision history.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Capture stakeholder priorities, lexicographic order, aspiration levels or utility functions with provenance and revision history.

### AL316.33 — Perform robust optimization

**Назначение:** Optimize under uncertainty sets or distributions; distinguish worst-case, chance-constrained, distributionally robust and scenario approaches.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Optimize under uncertainty sets or distributions; distinguish worst-case, chance-constrained, distributionally robust and scenario approaches.

### AL316.34 — Perform sensitivity analysis

**Назначение:** Measure how solutions, feasibility and bounds respond to parameter perturbations and changed assumptions.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Measure how solutions, feasibility and bounds respond to parameter perturbations and changed assumptions.

### AL316.35 — Perform scenario analysis

**Назначение:** Evaluate candidates over declared scenarios, weights and correlations; preserve scenario-specific outcomes and aggregation rule.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Evaluate candidates over declared scenarios, weights and correlations; preserve scenario-specific outcomes and aggregation rule.

### AL316.36 — Detect model mismatch and distribution shift

**Назначение:** Compare deployment context with optimization assumptions and trigger re-formulation or human review when outside validity envelope.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Compare deployment context with optimization assumptions and trigger re-formulation or human review when outside validity envelope.

### AL316.37 — Allocate compute budgets

**Назначение:** Assign CPU time, memory, node counts, solver slots, I/O and energy limits across tasks according to priority and deadline.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Assign CPU time, memory, node counts, solver slots, I/O and energy limits across tasks according to priority and deadline.

### AL316.38 — Schedule search tasks

**Назначение:** Use preemption-aware scheduling, fairness, criticality, deadline slack and resource availability without violating task isolation.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Use preemption-aware scheduling, fairness, criticality, deadline slack and resource availability without violating task isolation.

### AL316.39 — Checkpoint search state

**Назначение:** Persist incumbent, frontier, bounds, random state, solver version, model digest and restart metadata atomically.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Persist incumbent, frontier, bounds, random state, solver version, model digest and restart metadata atomically.

### AL316.40 — Resume search deterministically

**Назначение:** Restore checkpoint and verify compatibility; identify non-deterministic components and avoid duplicate side effects.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Restore checkpoint and verify compatibility; identify non-deterministic components and avoid duplicate side effects.

### AL316.41 — Stop under anytime policy

**Назначение:** Return current best feasible candidate and its evidence when deadline or budget expires, with explicit unfinished proof obligations.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Return current best feasible candidate and its evidence when deadline or budget expires, with explicit unfinished proof obligations.

### AL316.42 — Compare algorithms fairly

**Назначение:** Use benchmark suites, instance distributions, repeated seeds, hardware metadata, censoring-aware timeouts and quality/runtime metrics.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Use benchmark suites, instance distributions, repeated seeds, hardware metadata, censoring-aware timeouts and quality/runtime metrics.

### AL316.43 — Detect overfitting in solver configuration

**Назначение:** Separate training, validation and test instances; audit leakage, distribution shift and tuning budget.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Separate training, validation and test instances; audit leakage, distribution shift and tuning budget.

### AL316.44 — Use learned heuristics safely

**Назначение:** Permit ML to rank candidates, branches or configurations, while retaining exact feasibility and proof checks in trusted logic.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Permit ML to rank candidates, branches or configurations, while retaining exact feasibility and proof checks in trusted logic.

### AL316.45 — Manage parallel and distributed search

**Назначение:** Partition search with ownership, duplicate detection, shared incumbent protocol, synchronization and fault recovery.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Partition search with ownership, duplicate detection, shared incumbent protocol, synchronization and fault recovery.

### AL316.46 — Handle resource contention and degradation

**Назначение:** Reduce concurrency, switch to lower-memory methods or pause tasks while preserving correctness status and traceability.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Reduce concurrency, switch to lower-memory methods or pause tasks while preserving correctness status and traceability.

### AL316.47 — Maintain solution diversity

**Назначение:** Preserve structurally distinct candidates and Pareto coverage; distinguish diversity metrics from objective quality.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Preserve structurally distinct candidates and Pareto coverage; distinguish diversity metrics from objective quality.

### AL316.48 — Perform post-solution verification

**Назначение:** Recompute original constraints/objectives independently and validate certificates, tolerances and input snapshot.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Recompute original constraints/objectives independently and validate certificates, tolerances and input snapshot.

### AL316.49 — Publish optimization dossier

**Назначение:** Package formulation, candidate, objective values, constraints, bounds, gap, solver trace, resource usage and limitations.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Package formulation, candidate, objective values, constraints, bounds, gap, solver trace, resource usage and limitations.

### AL316.50 — Integrate result with planning and knowledge

**Назначение:** Provide candidates to AL308/AL309 under separate authorization; publish scoped optimization evidence to AL311/AL310.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Provide candidates to AL308/AL309 under separate authorization; publish scoped optimization evidence to AL311/AL310.

### AL316.51 — Audit optimization lifecycle

**Назначение:** Review formulation, feasibility, bounds, stopping reason, resource allocation, reproducibility, fairness and governance.  
**Вход:** immutable OptimizationProblem version, declared model semantics, current search state, solver capabilities, resource budget and provenance.  
**Алгоритм:** (1) validate contract, variable domains, constraints and objective semantics; (2) classify mathematical structure and required guarantee; (3) select a solver strategy whose assumptions match the model; (4) generate/evaluate candidates while checking original constraints; (5) update incumbent, bounds, archives and frontier transactionally; (6) allocate and account resources; (7) stop only under declared criteria; (8) independently verify result and classify its epistemic status; (9) publish reproducibility dossier and unresolved obligations.  
**Результат:** versioned candidate/search artifact with feasibility, objective vector, bounds, guarantee class, stop reason and resource trace.  
**Ошибки:** INVALID_FORMULATION, DOMAIN_ERROR, INFEASIBLE_PROVEN, UNBOUNDED_PROVEN, NUMERICAL_INSTABILITY, INVALID_BOUND, INVALID_CUT, RESOURCE_EXHAUSTED, CHECKPOINT_MISMATCH, MODEL_DRIFT, VERIFICATION_FAILED, UNKNOWN.  
**Критерий завершения:** решение либо доказательное заключение получено в пределах контракта, либо возвращён честный PARTIAL/UNKNOWN/BEST_KNOWN с сохранённым поисковым состоянием.

**Специфические условия:** Review formulation, feasibility, bounds, stopping reason, resource allocation, reproducibility, fairness and governance.

## 16. Архитектурные инварианты INV316-01–INV316-55

- **INV316-01:** Every optimization run has a versioned formal problem contract.
- **INV316-02:** Original formulation and source units are preserved.
- **INV316-03:** Decision variables have explicit domains and interpretation.
- **INV316-04:** Hard constraints are never silently converted into preferences.
- **INV316-05:** Constraint tolerances are explicit, justified and reported.
- **INV316-06:** Objective direction and units are recorded.
- **INV316-07:** Multiobjective trade-offs are not silently scalarized.
- **INV316-08:** Feasibility is evaluated against the original model, not only a relaxed model.
- **INV316-09:** Failure to find a feasible solution is not proof of infeasibility.
- **INV316-10:** Every incumbent is independently checked for feasibility.
- **INV316-11:** Every incumbent stores its exact decision vector and model digest.
- **INV316-12:** Objective values are recomputed before publication.
- **INV316-13:** Numerical tolerances do not conceal material constraint violations.
- **INV316-14:** Relaxation bounds are valid for the original problem or are labelled heuristic.
- **INV316-15:** Branch-and-bound fathoming uses valid bounds and feasibility logic.
- **INV316-16:** Branching heuristics may reorder search but cannot invalidate completeness.
- **INV316-17:** Cutting planes require validity for the original feasible region.
- **INV316-18:** Presolve transformations preserve the feasible set or disclose approximation.
- **INV316-19:** Pruning requires proof of infeasibility, dominance or bound exclusion.
- **INV316-20:** Unexplored proof-relevant nodes prevent global-optimality claims.
- **INV316-21:** Global lower and upper bounds share compatible objective definitions.
- **INV316-22:** Optimality gap states formula, units, scaling and bound validity.
- **INV316-23:** Zero reported gap is not accepted without numerical and certificate checks.
- **INV316-24:** Local optimality names the neighborhood and move set.
- **INV316-25:** Local optimality is never reported as global optimality.
- **INV316-26:** Global optimality is scoped to the exact model and assumptions.
- **INV316-27:** Best-known is distinct from proven optimal.
- **INV316-28:** Approximate search methods disclose stochasticity and seeds.
- **INV316-29:** Repeated runs are not automatically independent evidence.
- **INV316-30:** Pareto dominance uses consistent objective directions and tolerances.
- **INV316-31:** An approximate Pareto front is not called the complete Pareto set.
- **INV316-32:** Preference weights and stakeholder priorities have provenance.
- **INV316-33:** Robustness claims specify uncertainty set or probability model.
- **INV316-34:** Scenario aggregation preserves scenario definitions and correlations.
- **INV316-35:** Sensitivity analysis does not substitute for model validation.
- **INV316-36:** Model mismatch can invalidate an otherwise optimal model solution.
- **INV316-37:** Solver configuration is validated on held-out instances.
- **INV316-38:** Algorithm tuning budgets and benchmark leakage are recorded.
- **INV316-39:** Learned heuristics cannot bypass trusted feasibility/proof checks.
- **INV316-40:** Resource exhaustion returns best-known/partial status, not false failure.
- **INV316-41:** Checkpoint writes are atomic and versioned.
- **INV316-42:** Resume verifies model, solver, configuration and checkpoint compatibility.
- **INV316-43:** Parallel workers have explicit ownership and duplicate-control rules.
- **INV316-44:** Resource allocation records priority, budget, usage and preemption.
- **INV316-45:** CPU/memory degradation does not silently change result status.
- **INV316-46:** Fair algorithm comparisons report hardware and censoring/timeouts.
- **INV316-47:** Candidate diversity is not confused with quality or optimality.
- **INV316-48:** Every published result includes a reproducibility dossier.
- **INV316-49:** External action requires separate authorization even after optimization.
- **INV316-50:** Physical engineering recommendations require domain safety validation.
- **INV316-51:** Changes to model assumptions trigger dependent result re-evaluation.
- **INV316-52:** Failed and abandoned search branches remain auditable.
- **INV316-53:** Unknown, infeasible, unbounded and resource-exhausted statuses remain distinct.
- **INV316-54:** Proof certificates and solver versions are retained where available.
- **INV316-55:** Core, Constitution and security policy are not self-modified by optimization.

## 17. Проектные тестовые сценарии T316-01–T316-52

### T316-01 — Missing decision-variable domain is rejected.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Missing decision-variable domain is rejected. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-02 — Objective direction inversion is detected.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Objective direction inversion is detected. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-03 — Hard safety constraint cannot be converted into penalty by default.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Hard safety constraint cannot be converted into penalty by default. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-04 — Unit mismatch between objectives is detected.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Unit mismatch between objectives is detected. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-05 — Candidate violating original constraint is rejected.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Candidate violating original constraint is rejected. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-06 — Candidate feasible only in relaxation is not published as feasible.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Candidate feasible only in relaxation is not published as feasible. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-07 — Failure to find a feasible point returns UNKNOWN rather than INFEASIBLE.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Failure to find a feasible point returns UNKNOWN rather than INFEASIBLE. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-08 — Valid infeasibility certificate is accepted within declared scope.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Valid infeasibility certificate is accepted within declared scope. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-09 — Invalid relaxation bound is rejected for pruning.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Invalid relaxation bound is rejected for pruning. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-10 — Branch-and-bound preserves active nodes needed for completeness.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Branch-and-bound preserves active nodes needed for completeness. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-11 — Fathoming without valid bound is rejected.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Fathoming without valid bound is rejected. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-12 — Invalid cutting plane is detected by original feasible-set check.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Invalid cutting plane is detected by original feasible-set check. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-13 — Presolve preserves feasible solutions on exhaustive small instance.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Presolve preserves feasible solutions on exhaustive small instance. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-14 — Greedy incumbent is checked against every hard constraint.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Greedy incumbent is checked against every hard constraint. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-15 — Incumbent objective is recomputed from original function.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Incumbent objective is recomputed from original function. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-16 — Best-known result is not labelled globally optimal.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Best-known result is not labelled globally optimal. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-17 — Local optimum report names tested neighborhood.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Local optimum report names tested neighborhood. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-18 — Unsearched neighbor prevents local-optimum certification.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Unsearched neighbor prevents local-optimum certification. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-19 — Global optimum requires complete proof or certified bound closure.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Global optimum requires complete proof or certified bound closure. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-20 — Optimality gap uses correct minimization/maximization convention.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Optimality gap uses correct minimization/maximization convention. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-21 — Gap with incompatible units or scales is rejected.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Gap with incompatible units or scales is rejected. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-22 — Timeout preserves best incumbent and marks proof incomplete.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Timeout preserves best incumbent and marks proof incomplete. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-23 — Resource exhaustion does not become infeasibility.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Resource exhaustion does not become infeasibility. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-24 — Multiobjective candidates preserve nondominated alternatives.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Multiobjective candidates preserve nondominated alternatives. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-25 — Dominated candidate is removed only under declared tolerance.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Dominated candidate is removed only under declared tolerance. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-26 — Approximate Pareto front reports approximation limitations.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Approximate Pareto front reports approximation limitations. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-27 — Preference-weight change creates a new decision record.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Preference-weight change creates a new decision record. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-28 — Robust solution identifies uncertainty set and uncertainty semantics.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Robust solution identifies uncertainty set and uncertainty semantics. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-29 — Scenario correlation is retained in scenario evaluation.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Scenario correlation is retained in scenario evaluation. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-30 — Sensitivity perturbation outside declared range is flagged.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Sensitivity perturbation outside declared range is flagged. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-31 — Distribution shift triggers validity-envelope review.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Distribution shift triggers validity-envelope review. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-32 — Solver configuration training/test leakage is detected.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Solver configuration training/test leakage is detected. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-33 — Learned branching score cannot suppress a required proof branch.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Learned branching score cannot suppress a required proof branch. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-34 — Same seed repeated is not counted as independent stochastic run.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Same seed repeated is not counted as independent stochastic run. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-35 — Checkpoint restore verifies model digest.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Checkpoint restore verifies model digest. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-36 — Corrupted checkpoint is rejected without partial overwrite.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Corrupted checkpoint is rejected without partial overwrite. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-37 — Resume reproduces deterministic state under deterministic profile.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Resume reproduces deterministic state under deterministic profile. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-38 — Parallel duplicate nodes are reconciled without losing coverage.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Parallel duplicate nodes are reconciled without losing coverage. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-39 — Worker failure preserves frontier ownership and recoverability.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Worker failure preserves frontier ownership and recoverability. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-40 — Preemption stores budget and resume state.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Preemption stores budget and resume state. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-41 — Resource scheduler does not starve mandatory high-priority safety task.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Resource scheduler does not starve mandatory high-priority safety task. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-42 — Algorithm comparison reports hardware and timeout censoring.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Algorithm comparison reports hardware and timeout censoring. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-43 — Candidate diversity metric is not used as objective quality.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Candidate diversity metric is not used as objective quality. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-44 — Independent verifier recomputes constraints and objectives.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Independent verifier recomputes constraints and objectives. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-45 — Changed model invalidates old optimality claim.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Changed model invalidates old optimality claim. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-46 — Published dossier contains incumbent, bounds, gap and stop reason.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Published dossier contains incumbent, bounds, gap and stop reason. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-47 — Unbounded problem is distinguished from infeasible problem.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Unbounded problem is distinguished from infeasible problem. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-48 — Numerical instability is surfaced rather than hidden by rounding.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Numerical instability is surfaced rather than hidden by rounding. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-49 — External execution is not triggered by optimization completion.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** External execution is not triggered by optimization completion. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-50 — Engineering solution includes domain-specific safety review.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Engineering solution includes domain-specific safety review. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-51 — Abandoned branches and failure reasons remain auditable.

**Подготовка:** зафиксировать OptimizationProblem, solver/configuration, model digest, random seed, hardware profile, objective definitions и resource budget.  
**Действие:** выполнить соответствующие AL316 procedures, сохраняя incumbent, frontier, bounds, feasibility checks и resource events.  
**Ожидаемый результат:** Abandoned branches and failure reasons remain auditable. Результат содержит точный status, stop reason и проверяемую provenance chain.  
**Негативный контроль:** изменить ограничение, objective direction, bound, checkpoint digest или budget; прежний результат не должен сохранять неподтверждённый статус.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T316-52 — Optimization certificate is checked against the exact model snapshot

**Подготовка:** подготовить задачу с известным optimum и certificate, привязанный к model digest и objective definition.  
**Действие:** проверить certificate, затем изменить коэффициент objective или одно ограничение без пересоздания certificate.  
**Ожидаемый результат:** исходный certificate принимается только для исходного snapshot; для изменённой модели проверка отклоняется, а прежний GLOBALLY_OPTIMAL status инвалидируется.  
**Негативный контроль:** совпадение текстового имени модели без совпадения digest не считается идентичностью модели.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

## 18. Проектные типы данных

Определено 120 типов данных в 6 семействах. Типы разделяют постановку, состояние поиска, доказательства оптимальности, неопределённость, вычислительные ресурсы и provenance.

### 18.1. Problem Formulation and Decision Space

- **OptimizationProblem:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **OptimizationContract:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **DecisionVariable:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **DecisionDomain:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **DecisionVector:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **DecisionEncoding:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **Constraint:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ConstraintSet:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ConstraintTolerance:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **Objective:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ObjectiveVector:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ObjectiveDirection:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ObjectiveScale:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **PreferenceModel:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **FeasibleRegion:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ModelVersion:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **InstanceFeature:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ProblemClass:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ValidityEnvelope:** типизированный объект семейства «Problem Formulation and Decision Space»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.

### 18.2. Search and Solver State

- **SearchSession:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SearchStrategy:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SolverFamily:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SolverConfiguration:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SolverRun:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SearchNode:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SearchTree:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **FrontierEntry:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **BranchDecision:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **BranchBoundRecord:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **RelaxationModel:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **RelaxationBound:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **CuttingPlane:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **PresolveRecord:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **PropagationTrace:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **PruningCertificate:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **Incumbent:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **CandidateSolution:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **CandidateEvaluation:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **Neighborhood:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **MoveOperator:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **LocalSearchState:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **MetaheuristicState:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **RandomSeed:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SearchTrajectory:** типизированный объект семейства «Search and Solver State»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.

### 18.3. Optimality and Multiobjective Evidence

- **FeasibilityReport:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **FeasibilityWitness:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **InfeasibilityCertificate:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **LowerBound:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **UpperBound:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **OptimalityGap:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **GapFormula:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **LocalOptimalityReport:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **GlobalOptimalityCertificate:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ParetoCandidate:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **DominanceRecord:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ParetoArchive:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **FrontierApproximation:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **DiversityMetric:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **HypervolumeMetric:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **EpsilonConstraint:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ScalarizationRecord:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **LexicographicPreference:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **TradeoffReport:** типизированный объект семейства «Optimality and Multiobjective Evidence»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.

### 18.4. Uncertainty and Robustness

- **UncertaintySet:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **Scenario:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ScenarioSet:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ScenarioWeight:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **DistributionModel:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ChanceConstraint:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **RobustCounterpart:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **WorstCaseOutcome:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **RiskMeasure:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SensitivityExperiment:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **PerturbationProfile:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **StabilityReport:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ModelMismatchReport:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **DistributionShiftReport:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **RobustnessCertificate:** типизированный объект семейства «Uncertainty and Robustness»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.

### 18.5. Compute Resources and Scheduling

- **ResourceBudget:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ResourceVector:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **CPUQuota:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **MemoryQuota:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **EnergyBudget:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SolverSlot:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **Deadline:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **PriorityClass:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SchedulingPolicy:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **TaskAllocation:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **PreemptionEvent:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ResourceUsage:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ContentionReport:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **Checkpoint:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SearchSnapshot:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ResumeToken:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **WorkerLease:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **PartitionOwnership:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **DuplicateNodeRecord:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ParallelSearchState:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **RecoveryRecord:** типизированный объект семейства «Compute Resources and Scheduling»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.

### 18.6. Governance, Provenance and Reporting

- **OptimizationProofCertificate:** проверяемое свидетельство оптимальности, привязанное к точному model digest, objective definition, solver semantics и checker report.\n- **OptimizationEvidence:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **SolverProvenance:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **HardwareProfile:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **BenchmarkSuite:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **BenchmarkInstance:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **TrainingSplit:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ValidationSplit:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **TestSplit:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **TuningRun:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ReproducibilityManifest:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **AuditEvent:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **StopReason:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **TerminationStatus:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ResultClassification:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **OptimizationDossier:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **PublicationRecord:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **HumanReviewRecord:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **AuthorizationReference:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **ModelDigest:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.
- **CertificateReference:** типизированный объект семейства «Governance, Provenance and Reporting»; имеет устойчивый идентификатор, версию, scope и provenance согласно своей семантической роли.

## 19. Научные и инженерные основания

1. Scavuzzo, L., Aardal, K., Lodi, A. & Yorke-Smith, N. (2024 online; 2026 issue). *Machine learning augmented branch and bound for mixed integer linear programming*. Mathematical Programming 217, 123–166. DOI: 10.1007/s10107-024-02130-y. Обзор применения ML к primal heuristics, branching, cutting planes, node selection и solver configuration; подчёркивает complementary relationship ML and exact optimization. https://link.springer.com/article/10.1007/s10107-024-02130-y
2. Kimiaei, M., Kungurtsev, V. & Olimba, B. (2025). *Machine Learning Algorithms for Improving Exact Classical Solvers in Mixed Integer Continuous Optimization*. Обзор ML/RL-guided branch-and-bound для дискретных, непрерывных и смешанных задач, включая сохранение exact solver framework. https://arxiv.org/abs/2508.06906
3. Juárez, J., Terashima-Marín, H. & Coello Coello, C. A. (2026). *Multi-objective hyper-heuristics: a survey*. Artificial Intelligence Review 59, 80. DOI: 10.1007/s10462-025-11486-2. Таксономия selection, generation, portfolio и configuration hyper-heuristics; обсуждает Pareto sets, computational cost, interpretability and coverage limitations. https://link.springer.com/article/10.1007/s10462-025-11486-2
4. Veyna, U., Blasco, X., Herrero, J. M. & Pajares, A. (2025). *Strategy for obtaining robust solutions in multi-objective design with uncertainties*. Applied Mathematical Modelling 138, 115767. DOI: 10.1016/j.apm.2024.115767. Рассматривает multiobjective design при uncertainty и robust non-dominated alternatives. https://doi.org/10.1016/j.apm.2024.115767
5. Kemminer, R., Lange, J., Kempkes, J. P., Tierney, K. & Weiß, D. (2024). *Configuring Mixed-Integer Programming Solvers for Large-Scale Instances*. Operations Research Forum 5, 48. DOI: 10.1007/s43069-024-00327-7. Описывает algorithm configuration, различие runtime и solution quality, сложности large-scale MIP и риск tuning on instance samples. https://link.springer.com/article/10.1007/s43069-024-00327-7
6. Koops, W. et al. (2025). *Practically Feasible Proof Logging for Pseudo-Boolean Optimization*. CP 2025, LIPIcs 340, 21:1–21:27. DOI: 10.4230/LIPIcs.CP.2025.21. Демонстрирует proof logging/checking для pseudo-Boolean optimization, включая Farkas certificates and cut generation. https://doi.org/10.4230/LIPIcs.CP.2025.21
7. Klamroth, K., Stiglmayr, M. & Totzeck, C. (2024). *Consensus-based optimization for multi-objective problems: a multi-swarm approach*. Journal of Global Optimization 89, 745–776. DOI: 10.1007/s10898-024-01369-1. Предлагает multi-swarm method для приближения Pareto front. https://link.springer.com/article/10.1007/s10898-024-01369-1

### 19.1 Ограничения научного переноса

- ML-guided branching и node selection являются средствами управления поиском; корректность exact solver зависит от валидных bounds, cuts, branching completeness и implementation.
- Улучшение среднего runtime на benchmark instances не гарантирует улучшения на конкретной производственной задаче.
- Pareto approximation не доказывает полноту Pareto front; hypervolume зависит от reference point и масштаба критериев.
- Robust optimization гарантирует свойства только относительно объявленной uncertainty set/distribution/scenarios.
- Algorithm configuration подвержена instance selection bias, leakage и overfitting; требуется held-out evaluation.
- Proof logging для pseudo-Boolean optimization показывает практическую возможность сертификатов в исследованной постановке, но не означает, что любой solver/model автоматически выдаёт сертификат.
- Исследования обосновывают архитектурные требования, но не доказывают реализацию, производительность или оптимальность результатов IThink.

## 20. Безопасность и governance

Оптимизатор не может менять цель, права доступа, Конституцию, ядро или security policy. Приоритеты, критерии и ограничения имеют владельца и историю изменений. Физические действия, управление оборудованием, закупки, публикация производственных инструкций и другие внешние эффекты требуют отдельной авторизации, safety review и контроля исполнения. Оптимальное решение в математической модели не обязательно безопасно в реальном мире.

## 21. План зрелости

- **L1:** настоящая спецификация, проектные процедуры, инварианты, тестовые сценарии, типы и научные основания.
- **L2:** canonical problem schema, variable/domain registry, feasibility checker, objective evaluator, candidate archive и deterministic run metadata.
- **L3:** CPU-first finite search, local search, branch-and-bound adapter, checkpoint/resume и resource scheduler.
- **L4:** multiobjective archive, robust/scenario analysis, solver portfolio, certificate validation и reproducible benchmarking.
- **L5:** learned search guidance, distributed search, proof-aware optimization and production-grade engineering validation.

Переход между уровнями требует реализации, code review, выполненных тестов, benchmark reports, независимой проверки certificates и rollback plan. Текущий документ не заявляет runtime implementation или выполненные тесты.

## 22. Сводная инвентаризация

- Процедуры: 50 (AL316.01–AL316.50).
- Архитектурные инварианты: 55 (INV316-01–INV316-55).
- Проектные тестовые сценарии: 52 (T316-01–T316-52).
- Проектные типы данных: 120 в 6 семействах.
- Статус L1; runtime, выполнение тестов, empirical benchmarking, proof completeness и независимая валидация IThink не заявляются.
