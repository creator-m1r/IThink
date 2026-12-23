# Планирование опытов и анализ измерений

**Отдел:** Cerebellum (точные процедурные расчёты).  
**Код:** [`ExperimentDesignEngine.php`](../../../AGI_php/src/Brain/Cerebellum/ExperimentDesignEngine.php).  
**Процедура runtime:** `cerebellum.experiment_design` версии `1.0.0`.  
**Источник переноса:** [`RitaLabDirector.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaLabDirector.php).  
**Тест:** `php AGI_php/tests/counterfactual_selfmode_workspace_design_capabilities.php`.

## Назначение

Детерминированные расчёты планирования и разбора опытов: углы гиперкуба, латинский гиперкуб, отбор Парето, дихотомия по явным интервалам допустимости, план Бокса–Бенкена, квадратичная поверхность отклика, контроль сетки, сетка углов и приговор проворота механизма, а также явное хранилище планов (record/finish/plan/recent). Опыты не запускаются, БД и внешний мост не используются.

## Вход и операции

- **corners**: `factors = map<имя,[lo,hi]>` (1..4 фактора, `lo<=hi`). Перебор масок `0..2^k−1`: бит `i` → `hi`, иначе `lo`.
- **lhs**: `factors`, `runs` (обрезка `1..16`). Для столбца `j` смещение `offset=j+1`; шаг — первое `s>=3` взаимно простое с `runs` (иначе 1); ранг `(step·i + offset−1) mod runs`; значение `round(lo + (rank+0.5)/runs·(hi−lo), 6)`.
- **evaluate**: `runs` (`values`, `metrics`), `maximize = map<метрика, направление>` (>0 — больше лучше, иначе меньше). Все метрики должны встречаться хотя бы в одном прогоне, иначе ошибка. Доминирование: `a` не хуже `b` по всем и строго лучше хотя бы по одной (или массивы равны); `pareto` — недоминируемые; сортировка по сумме `direction·metric` по убыванию; `best` — первый или `null` для пустого списка.
- **dichotomy**: `factor` (ровно один), `feasible` — список интервалов `[lo,hi]`/`{lo,hi}` (адаптация callable-предиката источника); `probes` (обрезка `2..20`). Сначала проверяется `hi`, затем `lo`; далее середина остатка, пока число точек меньше лимита и интервал сужается. Возвращает `{name, lo, hi, found, verdict: confirmed|infeasible, probes, points}`.
- **box_behnken**: 2–3 фактора, `centers` (обрезка `1..5`): для каждой пары факторов — 4 сочетания `±1`, остальные в середине, затем центры.
- **fit_quadratic**: `runs`, `metric`, `factors`; кодирование `(x−mid)/half` (при `half=0` → 0); признаки `[1, x_i, x_i·x_j]`; нормальные уравнения; решение методом Гаусса с выбором главного элемента; вырожденная матрица (`<1e-12`) или строк меньше числа членов → `null`; коэффициенты округляются до 9 знаков; метки `b0`, `b_имя`, `b_имя1:имя2`.
- **predict_quadratic**: `model`, `values`; отсутствие фактора — ошибка; сумма коэффициентов по меткам модели (или вычисленным меткам) на кодированных признаках.
- **mesh_convergence**: `coarse`, `fine`, `tol>0`; пиковое напряжение берётся из `metrics`/`static`/корня по ключам `p99, p99_mises_mpa, mises, max_mises_mpa, maxStressMPa` (первое положительное); `delta=|fine−coarse|/coarse`; `verdict=confirmed` при `delta<=tol`, иначе `mesh_sensitive`; `conserve=fine/coarse` только при росте, иначе `1.0`.
- **refine_mesh**: `spec.element_mm>0`, `factor>1`; `element_mm = round(h/factor, 6)`, остальные поля сохраняются.
- **kinematics_angles**: `from_deg`, `to_deg>=from_deg`, `step_deg>0`, `inclusive`; сетка `from + i·step` до `to+1e-9`, не более 720 точек; `closed` при размахе `>=360−1e-9`; при `!inclusive && closed` удаляется последняя точка.
- **kinematics_verdict**: `rows` (`deg`, `ok?`, `locked?`, `muDeg?`, `gapMm?`), `min_transmission_deg>=0`, `min_gap>=0`. Строки с `ok=false` или `locked` → `locked[]`; иначе считаются `ok`, минимумы `muDeg`/`gapMm`; `muDeg < min_transmission_deg` → `dead_points`, `gapMm < min_gap` → `collisions`. Приговор по приоритету: `jamming` → `dead_point` → `collision` → `confirmed`; `full_turn` — нет заклиниваний, строк больше одной и размах `>=360−1e-9`.
- **record**: `session`, `bench`, `hypothesis`, `factors`, `runs`, `verdict='pending'`, `surrogate=''`, `now`; id `lp:` + первые 16 hex SHA-1 от `session\0bench\0json(factors)\0count(runs)\0now`; запись в `state.plans`.
- **record_kinematics**: `plan.angles`, `rows`; факторы `['phi'=>[первый угол, последний угол]]`, bench `kinematics`; вызывает `record`.
- **finish**: `plan_id`, `verdict ∈ {pending, confirmed, refuted, mesh_sensitive, infeasible}`, `surrogate`, `runs`; обновляет существующий план (`updated=true`) или сообщает `updated=false`.
- **plan**: возвращает `{plan_id, session, bench, hypothesis, factors, runs, verdict, surrogate}` или `null`.
- **recent**: планы сеанса по `created_at↓, plan_id↑`, предел `1..50`; `{plan_id, bench, hypothesis, verdict, runs: count}`.

## Выход

Формат `ithink-experiment-design/1`: `result` операции и обновлённое `state`; `experiments_executed=false`, `persisted=false`, `truth_verified=false`.

## Ошибки и ограничения

- Неизвестная операция, неверные факторы/интервалы/метрики/модель/сетка/приговор → `InvalidArgumentException`.
- Callable-предикат дихотомии заменён явными интервалами допустимости; запись планов идёт только в явное состояние.
- Расчёты и приговоры — кандидатные; физическая корректность, оптимальность и независимая проверка не заявляются.
