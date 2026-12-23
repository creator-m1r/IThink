# Концентраторы напряжений и запас усталости по ГОСТ 25.504

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`StressConcentrationSolver.php`](../../../AGI_php/src/Brain/Cerebellum/StressConcentrationSolver.php).  
**Процедура runtime:** `cerebellum.stress_concentration` версии `1.0.0`.  
**Источник переноса:** [`RitaStressConcentration.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaStressConcentration.php).  
**Тест:** `php AGI_php/tests/engineering_core_capabilities.php`.

## Назначение

Эффективные коэффициенты концентрации `K_sigma`, `K_tau`, масштабные факторы `epsilon_sigma`, `epsilon_tau`, поверхностный фактор `beta` и запас сопротивления усталости опасного сечения вала по ГОСТ 25.504. В исходнике кривые, материалы, асимметрия и допустимые запасы читались из памяти; при переносе передаются явными таблицами. SQL и файлы не используются.

## Вход

- `curves` — строки `factor_kind, feature, x, value, verified`; ключ `factor_kind|feature` приводится к нижнему регистру.
- `materials` — `id, sigma_endur, tau_endur, category, verified` (пределы в Па; делятся на `1e6` для МПа).
- `asymmetry` — `material_category, psi_sigma, psi_tau, verified`.
- `allowable` — `material_id, load_kind, safety_factor, verified`.
- `operation` — `interpolate`, `feature_of`, `argument_of`, `coefficients`, `safety`, `endurance`, `asymmetry`, `required_safety`.

## Алгоритм

1. **Интерполяция кривой** (`interpolate`): точки сортируются по `x`. Вне диапазона `[lo−TOL, hi+TOL]` (`TOL=1e-9`) возвращается `null` — экстраполяция запрещена. Внутри — линейная интерполяция между соседними узлами; при одной точке или нулевом шаге возвращается узловое значение.
2. **Признак аргумента** (`featureOf`): `shoulder → shoulder_r_over_d`, `keyway → keyway_depth_over_d`, `fit → interference_over_d`, `thread → thread_depth_over_d`, иначе `null`.
3. **Аргумент** (`argumentOf`): при `d <= 0` → `NAN`; для `shoulder` — `r/d`, для `keyway`/`thread` — `depth/d`, для `fit` — `interference/d`, иначе `0`.
4. **Коэффициенты** (`coefficients`):
   - `d <= 0` или не число → отказ `fatigue.diameter`;
   - вид `none` — гладкий вал (`K=1`); неизвестный вид → `fatigue.kind`;
   - вычисляется `x`; при `x < 0` или не числе → `fatigue.notch`;
   - `K_sigma`/`K_tau` из явных полей `site` или из кривых; отсутствие значения → `fatigue.k_sigma`/`fatigue.k_tau`;
   - `epsilon_sigma`/`epsilon_tau` из явных полей или кривых `diameter_mm`; отсутствие или `<= 0` → `fatigue.epsilon_sigma`/`fatigue.epsilon_tau`;
   - `K <= 0` → соответствующий `fatigue.k_sigma`/`fatigue.k_tau`;
   - `beta` из явного значения; иначе из `roughness_ra`; иначе `1.0`; при `<= 0` или не числе → `fatigue.beta`.
   - При отказе возвращаются единичные коэффициенты и код ошибки.
5. **Запас** (`safety`):
   - `n_sigma = sigma_1 / ((K_sigma/(epsilon_sigma·beta))·sigma_a + psi_sigma·sigma_m)`;
   - `n_tau = tau_1 / ((K_tau/(epsilon_tau·beta))·tau_a + psi_tau·tau_m)`;
   - `n = n_sigma·n_tau / sqrt(n_sigma² + n_tau²)`;
   - знаменатель должен быть `> 1e-9` и соответствующий предел `> 0`, иначе компонент `null`; при обоих нулевых вкладах запас `null` (бесконечность не выдумывается); при одном компоненте запас равен ему.
6. **Предел выносливости** (`endurance`): первая подтверждённая строка материала; `sigma_1=sigma_endur/1e6`, `tau_1=tau_endur/1e6`.
7. **Асимметрия** (`asymmetry`): первая подтверждённая строка категории; при отсутствии — нули.
8. **Требуемый запас** (`requiredSafety`): первая подтверждённая строка материала и вида нагрузки; иначе `null`.
9. Значения по модулю `< 1e-12` в запасе приводятся к `0.0`.

## Выход

- `analyze` возвращает `{format:'ithink-stress-concentration/1', operation, result, sql_used:false, input_mutated:false}`.
- `coefficients` → `{ok, K_sigma, K_tau, epsilon_sigma, epsilon_tau, beta, error, x}`.
- `safety` → `{n_sigma, n_tau, safety}`; остальные операции — скаляр/массив/`null`.

## Ограничения

- Кривые, материалы и допустимые запасы не встроены в код; передаются как данные.
- Вне узлов кривой расчёт отказывает; экстраполяция не выполняется.
- Результат — кандидатный расчёт, не нормативное заключение о прочности.
