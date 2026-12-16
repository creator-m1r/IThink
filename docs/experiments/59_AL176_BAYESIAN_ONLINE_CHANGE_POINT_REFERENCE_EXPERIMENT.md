# AL-176 EXP-176-REF-01 — Bayesian Online Change-Point Detection: Gaussian reference stream

**Дата:** 2026-12-16  
**Версия:** 1.0  
**Статус:** C++20 reference experiment; CPU-only; synthetic univariate stream; known observation variance; Normal prior for unknown segment mean; constant hazard; exact run-length support for the finite reference sequence without pruning.  
**Алгоритм:** AL-AR04-176.  
**Исходник:** cpp/experiments/al176_online_changepoint/main.cpp.  
**CMake target / CTest:** al176_online_changepoint.  
**Нормативное правило:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Цель проверки

Проверить минимальную online реализацию BOCPD:
- хранение posterior по длинам текущего режима;
- раздельные reset и growth transitions;
- использование нового segment prior при reset;
- predictive likelihood по статистикам каждого действующего run;
- log-domain normalization;
- получение current-boundary и recent-change probabilities;
- обработка некорректного значения без изменения состояния.

Эксперимент должен подтвердить корректность конкретной реализации на детерминированном синтетическом примере, а не научную или промышленную пригодность всех предположений модели.

## 2. Синтетическая постановка

Поток состоит из 120 значений:
- первые 60 значений — повторяющаяся детерминированная последовательность малых отклонений вокруг 0;
- следующие 60 значений — та же последовательность, сдвинутая на +3.0.

Набор значений повторяется циклом [-0.20, +0.10, +0.20, -0.10]. Это детерминированный тест, не выборка из реального процесса и не Monte Carlo оценка.

Observation model:
\[
x_t|\mu \sim \mathcal N(\mu,\sigma_x^2),\quad \sigma_x^2=1.
\]

Segment prior:
\[
\mu\sim\mathcal N(m_0,v_0),\quad m_0=0,\quad v_0=4.
\]

Hazard:
\[
H(r)=1/30.
\]

Значение 1/30 — фиксированное assumption тестовой fixture. Оно не оценивается из реальной длительности режимов и не считается универсальной настройкой.

## 3. Реализация

Новый target al176_online_changepoint выполняет:
1. Normal-Normal conjugate update для среднего сегмента при известной дисперсии наблюдения.
2. Predictive density для каждого активного run length.
3. Отдельный reset predictive likelihood, начинающийся с prior нового сегмента.
4. Reset transition mass с hazard H(r).
5. Growth transition mass с survival probability 1−H(r).
6. Log-sum-exp normalisation joint mass.
7. Полное хранение posterior по всем допустимым run lengths без pruning.
8. Вычисление posterior probability boundary at current observation.
9. Вычисление P(run_length < W) для recent window W.
10. Вычисление MAP run length, entropy и predictive log evidence.

Важно: reset likelihood и growth likelihood различаются. Reset оценивает наблюдение под prior нового сегмента; growth оценивает его под posterior текущего сегмента. Подмена одного likelihood другим меняет рекурсию и является алгоритмической ошибкой.

## 4. Встроенные проверки

Все 10 проверок реализованы в одном executable:

| № | Проверка | Условие прохождения |
|---:|---|---|
| 1 | Инициализация первого наблюдения | Первый sample инициализирует поток без фиктивной предшествующей границы |
| 2 | Нормировка posterior | Сумма run-length posterior равна единице на всём стабильном и сдвинутом потоке |
| 3 | Реакция на смену среднего | Recent-change posterior увеличивается после введённого mean shift относительно стабильной части |
| 4 | Реакция current-boundary probability | Необычное наблюдение имеет более сильную predictive evidence на reset, чем типичное |
| 5 | Нулевой и единичный hazard | H=0 запрещает reset; H=1 принудительно создаёт reset |
| 6 | Валидация hazard | Значение вне [0,1] отклоняется |
| 7 | Валидация observation | NaN/Inf отклоняется |
| 8 | Полнота run-length support | В unpruned reference сохраняются все допустимые длины |
| 9 | Predictive log density | Значение остаётся конечным на всей fixture |
| 10 | Отсутствующее значение | Invalid/missing sample не заменяется нулём и не продвигает stream counter |

## 5. Результат локального запуска

Компиляция выполнена командой g++ в режиме C++20 с флагами:
- -O2;
- -Wall;
- -Wextra;
- -Wpedantic;
- -Wconversion;
- -Wsign-conversion.

Компилятор не выдал предупреждений. Выполнение завершилось с кодом 0. Все 10 из 10 встроенных проверок завершились PASS.

Это подтверждает:
- сохранение нормировки posterior на данном конечном потоке;
- корректное разделение reset/growth path;
- реакцию run-length posterior на введённое изменение среднего;
- отклонение некорректных значений и hazard;
- сохранение полного run-length support в reference implementation.

## 6. Что не проверено

Эксперимент не подтверждает:
- статистическую частоту false alarms на большом наборе случайных потоков;
- detection delay distribution на множестве change magnitudes;
- robust detection при heavy tails, contamination и outliers;
- multivariate covariance/mean change detection;
- непараметрическую или neural CPD;
- калибровку hazard по реальной истории;
- устойчивость к gradual drift;
- контроль online false discovery rate;
- физическую пригодность для оборудования;
- семантическую классификацию события;
- причинное объяснение изменения;
- production runtime integration.

## 7. Вычислительная сложность и CPU

Reference implementation сохраняет все допустимые run lengths. При t наблюдениях размер posterior растёт линейно с t. Обработка одного очередного наблюдения требует O(t) likelihood/update операций; полный unpruned прогон T наблюдений имеет O(T²) суммарную стоимость и O(T) память для текущего posterior state.

Это осознанный baseline, который не скрывает цену точного хранения run-length hypotheses. Оптимизированное удаление/объединение состояний допускается только в отдельной версии с контролем потерянной posterior mass и сравнением с unpruned reference.

## 8. Архитектурный handoff

Выход AL-176 передаётся как CandidateRegimeChange:
- AL-130 диагностирует возможные measurement/action/environment/model discrepancy causes;
- AL-146 оценивает temporal/model uncertainty и calibration status;
- AL-166 проверяет sampling, latency, aliasing и temporal identifiability;
- AL-150 решает, является ли статистическая граница границей осмысленного события в контексте цели и задачи;
- AL-149 сохраняет временную онтологию и интервал перехода;
- AL-142 принимает только прошедшие governance сведения для обновления модели мира.

Ни один candidate автоматически не меняет World Model и не разрешает внешнее действие.

## 9. Источники

1. Adams, R. P. & MacKay, D. J. C. (2007). *Bayesian Online Changepoint Detection*. https://arxiv.org/abs/0710.3742.
2. Xu, R. et al. (2025). *Change-point detection with deep learning: A review*. https://doi.org/10.1007/s42524-025-4109-z.
3. Pishchagina, L. et al. (2025/2026). *Online multivariate changepoint detection: leveraging links with computational geometry*. https://doi.org/10.1093/jrsssb/qkaf046.
4. Cui, X.-L. et al. (2025). *Online Multiple Changepoint Detection With False Discovery Rate Control*. https://doi.org/10.1109/TIT.2025.3610613.
5. Tang, E. Y. N. et al. (2026). *Online change point detection under heavy-tailedness and contamination*. https://arxiv.org/abs/2606.09737.
6. Nguyen, T. T. et al. (2026). *Multiple event segmentation mechanisms in the human brain*. https://doi.org/10.7554/eLife.107955.

## 10. История изменений

- 1.0 — 2026-12-16: первая C++20 reference fixture, десять детерминированных проверок, без pruning; локальная строгая компиляция и тесты прошли.


## 11. GitHub Actions

Проверка кода и регистрации CTest:
- Run #1060: https://github.com/creator-m1r/IThink/actions/runs/49824265113.
- Root CMake конфигурируется успешно.
- al176_online_changepoint собирается в общем C++ build.
- CTest сообщает 4/4 targets passed; al176_online_changepoint завершился Passed.
- Documentation validation и upload validation report также завершились success.

Финальная проверка после обновления runtime map, источников и интеграционного аудита:
- Run #1066: https://github.com/creator-m1r/IThink/actions/runs/49825022154.
- Structural validation, C++ configure/build/integration fixture и upload report завершились success.

Локальные десять внутренних проверок AL-176 не заменяются общим числом CTest targets: CTest запускает один AL-176 executable как одну цель, а executable внутри себя выполняет десять проверок.

