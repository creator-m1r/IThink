# AL-129 EXP-129-HD-05 — чувствительность выбора эксперимента к prior и уровню измерительного шума

**Дата:** 2026-12-16  
**Версия:** 1.0  
**Статус:** исполняемая C++20 reference fixture; 20 детерминированных синтетических сочетаний prior/noise, 10 встроенных проверок после расширения; без эмпирической калибровки и без физического эксперимента.  
**Связанные алгоритмы:** AL-129 — оценка гипотез и экспериментальных свидетельств; AL-123 — робастность к ошибке модели и неопределённости предположений; AL-130 — диагностика структурированного расхождения. Критерии полезности и ограничений остаются у AL-032, AL-039, AL-040 и AL-096.  
**Исходник:** cpp/experiments/al129_information_design/main.cpp.  
**CMake target / CTest:** al129_information_design.  
**Нормативное правило:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Исследовательский вопрос

Сохраняется ли выбор действия по EIG и EVSI, когда меняются:
- распределение prior между теми же пятью гипотезами;
- масштаб предполагаемого измерительного шума в Gaussian likelihood?

Проверка необходима потому, что прежний результат был получен только при одном неравномерном prior и одном значении sigma. Одна точка параметров не показывает устойчивость ранжирования и не даёт основания считать выбранный эксперимент универсально лучшим.

Научное основание:
- Go & Isaac (2022) показывают чувствительность ранжирования экспериментов по EIG к изменению prior и предлагают отдельную формализацию Robust EIG через ambiguity sets. Настоящая fixture не реализует REIG и не выдаёт себя за него.
- Sloman, Cavagnaro & Broomell (2024) анализируют последствия неверно заданного prior для adaptive design optimization; в их постановках prior misspecification может искажать выбор дизайна и модельные выводы. Это исследование не доказывает, что всякая чувствительность обязательно ведёт к неправильному решению, но обосновывает обязательность проверки зависимости от prior.

## 2. Что именно варьируется

Набор гипотез, предсказания действий A/B, Gaussian likelihood, вычислительный алгоритм и число интеграционных ячеек остаются теми же, что в EXP-129-HD-04. Меняется только явно названная часть предположений.

### 2.1. Пять сценариев prior

Исходный prior:

\[
p_0=(0.0433,\;0.0979,\;0.0202,\;0.7377,\;0.1009)
\]

Порядок компонент: H0 no-damping; H1 viscous-damping; H2 force-bias; H3 mass-mismatch; H4 sensor-bias.

| ID сценария | Правило построения | Важное ограничение |
|---|---|---|
| baseline_declared | исходный неравномерный prior p0 | исходное допущение fixture |
| uniform | 0.2 для каждой гипотезы | стресс-сценарий равных prior, не утверждение о равной истинности |
| flattened_10pct | 0.9·p0 + 0.1·uniform | частичное сглаживание исходного prior |
| mass_shifted_to_H1 | 0.15 переносится с H3 на H1 | однонаправленное изменение концентрации |
| concentrated_on_H3 | H3=0.9; каждая прочая гипотеза=0.025 | стресс-сценарий сильной концентрации |

Все prior в таблице неотрицательны, согласованы по ID и суммируются к единице. Они намеренно заданы как конечные стресс-сценарии, а не оценены по данным реального мира.

### 2.2. Четыре уровня измерительного шума

\[
\sigma\in\{0.25,\;0.5,\;1.0,\;2.0\}\;m/s
\]

Likelihood остаётся:

\[
Y\mid h_i,a\sim\mathcal N(\mu_i(a),\sigma^2).
\]

Sigma — параметр синтетической модели измерения, а не измеренный шум конкретного сенсора. Изменение sigma не означает, что физическая вариативность действительно Gaussian или стационарна.

Всего получается 5 × 4 = 20 случаев. Для каждого случая отдельно вычисляются EIG и EVSI_0-1 для действий A и B.

## 3. Сохраняемые критерии

EIG:

\[
EIG(a)=\mathbb E_{Y\mid a}
\left[D_{KL}(p(H\mid Y,a)\parallel p(H))\right].
\]

EVSI для нулевой/единичной полезности правильной классификации:

\[
EVSI_{0-1}(a)=
\mathbb E_{Y\mid a}[\max_h p(h\mid Y,a)]
-\max_h p(h).
\]

Ни EIG, ни EVSI не переопределяются внутри stress sweep. Используется тот же алгоритм интегрирования по интервалам Gaussian CDF, те же хвостовые ячейки и те же контрольные критерии нормировки.

## 4. Результаты всех 20 сценариев

В таблице EIG и EVSI приведены как пары (A, B). Победитель выбирается независимо для каждого критерия.

| Prior | sigma | EIG(A) | EIG(B) | Winner EIG | EVSI(A) | EVSI(B) | Winner EVSI |
|---|---:|---:|---:|---|---:|---:|---|
| baseline_declared | 0.25 | 0.648021 | 0.368128 | A | 0.171533 | 0.098590 | A |
| baseline_declared | 0.50 | 0.359808 | 0.301336 | A | 0.079095 | 0.086779 | B |
| baseline_declared | 1.00 | 0.126747 | 0.145658 | B | 0.010975 | 0.032171 | B |
| baseline_declared | 2.00 | 0.035211 | 0.043964 | B | 0.000102 | 0.001962 | B |
| uniform | 0.25 | 0.930455 | 0.645278 | A | 0.477286 | 0.324324 | A |
| uniform | 0.50 | 0.591738 | 0.504593 | A | 0.321404 | 0.254308 | A |
| uniform | 1.00 | 0.270402 | 0.264772 | A | 0.182241 | 0.168400 | A |
| uniform | 2.00 | 0.085772 | 0.086453 | B | 0.094530 | 0.092536 | A |
| flattened_10pct | 0.25 | 0.723038 | 0.407870 | A | 0.192636 | 0.110963 | A |
| flattened_10pct | 0.50 | 0.404480 | 0.327167 | A | 0.092587 | 0.096684 | B |
| flattened_10pct | 1.00 | 0.145586 | 0.159218 | B | 0.014911 | 0.038742 | B |
| flattened_10pct | 2.00 | 0.040990 | 0.048500 | B | 0.000236 | 0.003149 | B |
| mass_shifted_to_H1 | 0.25 | 0.862860 | 0.605969 | A | 0.323058 | 0.249042 | A |
| mass_shifted_to_H1 | 0.50 | 0.538842 | 0.523785 | A | 0.209758 | 0.230832 | B |
| mass_shifted_to_H1 | 1.00 | 0.213263 | 0.273462 | B | 0.077839 | 0.132537 | B |
| mass_shifted_to_H1 | 2.00 | 0.063019 | 0.088589 | B | 0.013430 | 0.038022 | B |
| concentrated_on_H3 | 0.25 | 0.317316 | 0.152773 | A | 0.046328 | 0.025800 | A |
| concentrated_on_H3 | 0.50 | 0.154054 | 0.111509 | A | 0.013378 | 0.019929 | B |
| concentrated_on_H3 | 1.00 | 0.046695 | 0.046495 | A | 0.000290 | 0.002997 | B |
| concentrated_on_H3 | 2.00 | 0.012146 | 0.012756 | B | 0.000000 | 0.000006 | B |

Units: EIG is in nats. EVSI_0-1 is the expected increase in probability of correct classification, dimensionless. Values shown as 0.000000 may be small positive values rounded to six decimal places.

### 4.1. Aggregate counts

Across the 20 fixed scenarios:
- EIG selects A in 12 cases and B in 8 cases.
- EVSI_0-1 selects A in 8 cases and B in 12 cases.
- EIG and EVSI_0-1 select different actions in 6 cases.
- The two criteria agree in 14 cases.

These frequencies are not probabilities that an action is globally optimal. They are counts in the explicitly enumerated 20-cell grid.

### 4.2. Direct rank reversals

For the baseline prior:
- at sigma=0.25, EIG selects A;
- at sigma=1.0 and 2.0, EIG selects B.

At the same sigma=0.5:
- baseline prior leads EVSI_0-1 to select B;
- uniform prior leads EVSI_0-1 to select A.

Thus the prior and the assumed observation noise can independently alter which experiment ranks first. The exact crossover locations are specific to the finite fixture and the tested values; no continuous threshold is inferred.

## 5. Implementation and regression checks

The C++ reference fixture adds:
- explicit constructors for the five prior scenarios;
- deterministic iteration over four sigma values;
- preservation of both action scores for each scenario;
- independent EIG and EVSI winner selection;
- per-case diagnostic output;
- fixed aggregate regression counts.

The original eight checks from EXP-129-HD-04 remain in place. Two additional checks verify:
1. the selected sensitivity cases include the expected prior and noise rank reversals;
2. the 20-case grid reproduces EIG-A=12, EVSI-A=8 and disagreement=6.

The resulting executable contains 10 internal checks. CMake continues to register the same C++ target, so the existing CI build and CTest path exercises the extended executable.

## 6. Интерпретация без ложной робастности

Результат показывает **чувствительность**, а не робастность в смысле доказанной гарантии.

Необходимо различать:
- **sensitivity analysis:** проверить, как исход меняется в заранее выбранных сценариях;
- **robust optimization:** определить критерий для множества допустимых prior/model perturbations и оптимизировать worst-case или иной заранее заданный робастный функционал;
- **posterior robustness:** проверить изменение posterior выводов при допустимых альтернативах предположений;
- **empirical calibration:** оценить prior/noise model на независимых данных;
- **external validation:** проверить результат на новой среде и независимых источниках.

Данная fixture выполняет только первую задачу. Она не реализует KL ambiguity set, Robust Expected Information Gain (REIG), maximin robust design или вероятностные интервалы неопределённости ранжирования.

## 7. Разделение ответственности с уже существующими алгоритмами

Этот эксперимент не создаёт ещё один механизм принятия решений:
- **AL-032** владеет decision utility, оценкой последствий и риск-чувствительным выбором.
- **AL-039** владеет cost-aware acquisition и NetVOI для получения информации.
- **AL-040** владеет адаптивным выбором эксперимента и различением гипотез.
- **AL-096** владеет общим циклом активного исследования, hard safety/authorization gates, стоимостью, риском, длительностью и обратимостью.
- **AL-123** владеет анализом чувствительности к model misspecification и robust ranking для исследовательского выбора.
- **AL-129** в данном протоколе поставляет ограниченную вычислительную оценку EIG/EVSI для фиксированного набора гипотез.
- **AL-130** принимает структурированные расхождения и разбирает возможные причины, включая measurement fault, drift и regime change.

Новая C++ fixture не разрешает физические воздействия, не оценивает безопасность устройства, не определяет предпочтения владельца и не меняет active world model. При объединении с AL-032/039/096 показатели должны передаваться типизированными полями, а не сводиться в непрозрачный общий score.

## 8. Что подтверждено и что остаётся открытым

Подтверждается:
- конкретная реализация вычисляет EIG и EVSI_0-1 для 20 перечисленных сочетаний;
- в этих сценариях наблюдаются rank reversals;
- исходный расчёт для baseline prior и sigma=0.5 сохранён;
- старые проверки EXP-129-HD-04 продолжают входить в тот же тестовый executable;
- число выборов и расхождений критериев воспроизводимо в фиксированной synthetic fixture.

Не подтверждается:
- истинность либо эмпирическая обоснованность любого из пяти prior;
- корректность Gaussian likelihood для реального датчика;
- независимость ошибок измерения;
- поведение при неизвестной гипотезе или ошибочной форме всех моделей;
- непрерывная робастность между тестовыми точками;
- оптимальность относительно всех возможных действий;
- устойчивость на другом наборе гипотез, другой физической системе или ином домене;
- реальная цена, риск, длительность и обратимость физических вмешательств;
- production runtime integration или научная валидность IThink в целом.

## 9. Следующие рубежи

1. Расширить prior scenarios до параметризованного набора и описать основание/допустимую область каждой perturbation.
2. Сравнить обычный EIG с корректно определённым REIG на ambiguity set; не называть простое среднее по сценариям REIG.
3. Выполнить independent implementation для численного интегрирования и сравнить с текущей CDF-grid реализацией.
4. Раздельно оценить aleatory measurement noise и epistemic model uncertainty; добавить correlated channels только при заданной совместной модели.
5. Получить calibration data и оценить noise model по независимой процедуре; сохранение synthetic sigma не является калибровкой.
6. Подключать cost, duration, reversibility, risk, utility и authorization только через контракты AL-032/039/040/096; hard safety gates должны предшествовать оптимизации.
7. Добавить многомерное наблюдение и альтернативные decision utility functions; сохранить раздельные EIG, EVSI, ENBS/NetVOI и hard-constraint status.
8. Проверить replay и полную provenance трассу с версиями prior, likelihood, numerical integration, action set и кода.
9. Выполнить cross-compiler/device conformance для перечисленных профилей.

## 10. Научные источники

1. **Go, J. & Isaac, T. (2022).** *Robust Expected Information Gain for Optimal Bayesian Experimental Design Using Ambiguity Sets*. Proceedings of the Thirty-Eighth Conference on Uncertainty in Artificial Intelligence, Proceedings of Machine Learning Research 180, 728–737. https://proceedings.mlr.press/v180/go22a.html. Авторы анализируют чувствительность EIG к prior и формализуют REIG через ambiguity sets в KL-окрестности. В этой fixture метод REIG не реализован.
2. **Sloman, S. J., Cavagnaro, D. R. & Broomell, S. B. (2024).** *Knowing what to know: Implications of the choice of prior distribution on the behavior of adaptive design optimization*. Behavior Research Methods, 56, 7102–7125. https://doi.org/10.3758/s13428-024-02410-7. Анализирует последствия prior misspecification в adaptive design optimization; в задачах выбора модели неверно заданный prior может искажать ранжирование/вывод. Результаты зависят от рассмотренных задач и не превращаются в универсальное утверждение о любых Bayesian designs.

## 11. История изменений

- **1.0 — 2026-12-16:** добавлена исполняемая сетка пяти prior scenarios × четырёх sigma levels; 20 детерминированных случаев; 2 новых regression checks; сохранены исходные 8 проверок EXP-129-HD-04.


## 12. Дополнение 2026-12-16: от sensitivity grid к KL ambiguity set

EXP-129-HD-05 остаётся конечным sensitivity analysis: пять prior scenarios × четыре Gaussian sigma levels. Он не реализует REIG и не является robust optimization.

В EXP-129-HD-06 добавлен affine-relaxation REIG по KL ambiguity ball вокруг reference prior. Формула, условия, режимы KKT/boundary, worst-case priors и ограничения описаны в [58_AL129_ROBUST_EXPECTED_INFORMATION_GAIN_KL_AMBIGUITY_SET.md](58_AL129_ROBUST_EXPECTED_INFORMATION_GAIN_KL_AMBIGUITY_SET.md). Текущий REIG меняет prior при фиксированном likelihood; sigma не включён в ambiguity set и не становится случайной/неопределённой величиной внутри этого REIG.
