# Research 21 — Оценка переносимости, метакалибровка и отрицательный перенос

**Дата:** 2026-12-22  
**Назначение:** научное основание для AL-AR04-250.  
**Статус:** обзор опубликованных исследований; предложенная система оценки IThink требует независимой валидации.

## 1. Архитектурная граница

В репозитории уже есть:
- AL-018 — метаобучение исследовательских стратегий, MetaExperience, TransferAssessment T0–T4, оценка стоимости, причинная атрибуция, калибровка прогнозов эффективности и переносимости.
- AL-034 — управление обновлениями/переносом, positive/negative/zero-shot transfer, target baseline, transfer gain/loss, calibration, retention, governance.
- AL-163 — аналогическое сопоставление, отрицательный перенос, prospective prediction calibration, независимые target tests.
- AL-165 — причинная модульность и инвариантность, environment-level holdout, false invariance rate, power и sensitivity.
- AL-249 — доказательный сертификат конкретного переноса, область применимости, условия и отзыв.

AL-250 не повторяет эти процессы и не создаёт собственную память эпизодов, TransferAssessment, causal graph, certificate registry, transfer engine или SQL таблицы. Он специализируется на **оценке надёжности самих методов/оценок переносимости**: насколько score, rank, вероятность успеха или решение о применимости предсказывают фактическую полезность переноса на новых задачах/доменах.

## 2. Transferability Estimation: обзор методов и постановок (2024)

Ding, Y., Jiang, B., Yu, A., Zheng, A., Liang, J. (2024). *Which Model to Transfer? A Survey on Transferability Estimation*. arXiv:2402.15231.  
https://arxiv.org/abs/2402.15231

Обзор разделяет source-free и source-dependent model transferability estimation, task transferability estimation, прогноз generalization gap и OOD error. Методы используют разные доступные сведения и имеют разные целевые величины. Transferability score должен соотноситься с фактическим результатом после переноса, а не трактоваться как универсальная вероятность успеха.

**Для IThink:** оценка должна сопровождаться типом задачи, доступностью source/target данных, target metric и областью калибровки. Несопоставимые scores нельзя ранжировать напрямую.

## 3. Масштабная проверка метрик переносимости (2025)

Sorkhei, M., Matsoukas, C., Haslum, J. F., Konuk, E., Smith, K. (2025). *k-NN as a Simple and Effective Estimator of Transferability*.  
https://arxiv.org/abs/2503.18528

Авторы сравнили 23 метрики в более чем 42 000 экспериментах на 16 наборах данных, изучая domain shift, различие задач и архитектур. Ни одна из рассмотренных метрик не показала устойчиво хорошего результата во всех условиях; в исследованной постановке простой k-NN подход оказался сильнее по ряду критериев.

**Ограничение:** работа оценивает transfer learning representations и downstream performance, а не универсальную причинную переносимость механизмов в инженерных/биологических системах. Нельзя просто принять k-NN score за критерий истины IThink.

**Для IThink:** любая метрика переносимости — кандидат, который должен сравниваться с простыми baseline и проверяться на новых доменах; никакая одна метрика не назначается универсальным oracle.

## 4. Отрицательный перенос и task confounders (IJCAI 2024)

Wang, J., Ren, Y., Song, Z., Zhang, J., Zheng, C., Qiang, W. (2024). *Hacking Task Confounder in Meta-Learning*. Proceedings of IJCAI-24, 5064–5072. DOI: 10.24963/ijcai.2024/560.  
https://www.ijcai.org/proceedings/2024/560

Авторы обнаружили отрицательный перенос между задачами в исследованной meta-learning постановке и связывают его с task-specific confounders и spurious correlations, которые различались между batch. Они предлагают causal representation learning подход для этой задачи.

**Для IThink:** агрегированный успех на наборе задач может скрывать задачно-специфические конфаундеры. Оценивать переносимость необходимо по срезам контекста и источникам данных, сохраняя конкурирующие объяснения.

## 5. Meta-learning для domain generalization (2024)

Khoee, A. G., Yu, Y., Feldt, R. (2024). *Domain generalization through meta-learning: a survey*. Artificial Intelligence Review 57, 285.  
https://doi.org/10.1007/s10462-024-10922-z

Обзор систематизирует meta-learning для domain generalization и подчёркивает разницу между domain adaptation (доступны данные target) и domain generalization (target domain examples во время обучения отсутствуют). Это разные постановки и разные возможности проверки.

**Для IThink:** разделять prospective unseen-domain evaluation, few-shot target adaptation и full target-data adaptation; не смешивать их метрики и не допускать утечки target.

## 6. Метаисследования и качество научных практик (2024/2025)

Ioannidis, J. P. A. (first published 16 Oct 2024). *What meta-research has taught us about research and changes to research practices*. Journal of Economic Surveys 39(4), 1823–1834. DOI: 10.1111/joes.12666.  
https://doi.org/10.1111/joes.12666

Обзор метаисследований рассматривает реальные эффекты и систематические смещения, репликацию, воспроизводимость, прозрачность, peer review и publication bias. Автор отмечает, что рекомендации по улучшению научных практик нередко внедряются без достаточных свидетельств их собственной эффективности и соотношения пользы/вреда.

**Для IThink:** метаправило о том, как улучшать познание, само нуждается в evaluation. Успех внедрения практики не следует из её привлекательного обоснования.

## 7. Различать четыре разных объекта оценки

1. **Transferability prediction:** прогноз результата до переноса.
2. **Transfer outcome:** фактическая разница между переносом и заранее определённым baseline.
3. **Causal transportability:** допустимость переноса причинного вывода при явных предпосылках идентификации.
4. **Decision utility:** ценность решения, принятого с использованием переноса, с учётом риска и стоимости.

Один объект не заменяет другой. Высокая предсказательная точность не доказывает причинную транспортируемость; causal validity не гарантирует лучшую predictive accuracy; положительный outcome на одном target не доказывает универсальную пригодность.

## 8. Рекомендуемая модель оценки

Каждая оценка переносимости имеет:
- estimator_id/version и метод;
- source/target task/domain refs;
- постановку (source-free/source-dependent, zero-shot/few-shot/adaptation);
- доступные признаки и evidence cutoff;
- прогнозируемую целевую величину;
- score/rank/probability и uncertainty;
- calibration cohort и область применимости;
- baseline estimators;
- preregistered outcome definition;
- independent outcome record;
- transfer gain/loss и confidence interval;
- domain/task/time split;
- confounder and leakage audit;
- estimator disagreement;
- decision threshold и cost model;
- status: UNCALIBRATED, CALIBRATED_FOR_SCOPE, DEGRADED, OUT_OF_SCOPE, INSUFFICIENT_EVIDENCE.

Оценка не может быть «вероятностью успеха» без определения события успеха, калибровочной выборки, временного горизонта и условий.

## 9. Калибровка и сравнение

Для вероятностного прогноза проверять:
- reliability diagram;
- Brier score;
- log loss;
- calibration intercept/slope;
- expected calibration error только с раскрытием binning и ограничений;
- discrimination (например, AUROC/AUPRC, если постановка подходит);
- ranking quality (например, Spearman/Kendall или top-k regret);
- selective risk/coverage при воздержании;
- calibration by domain/task/shift/risk strata;
- confidence intervals и размер выборки.

Не использовать одну метрику для всех типов задач. Для малой выборки показывать широкую неопределённость и не объявлять калибровку доказанной.

## 10. Дизайн независимой meta-evaluation

- Фиксировать единицу независимости: domain, task family, equipment instance, time period, source lineage.
- Разделять данные по группам/времени/доменам, а не случайным строкам, если строки зависимы.
- Выделять development, calibration и final test cohorts.
- Применять leave-one-domain-out / leave-one-task-family-out / temporal holdout по смыслу задачи.
- Не использовать final test для выбора estimator, thresholds или calibration method.
- Фиксировать estimator predictions до открытия outcome.
- Сравнивать с naive, random, source-only, target-only и simple baseline по применимости.
- Считать стоимость оценки и стоимость ошибочного решения.
- Реплицировать выводы в независимых контекстах.
- Сохранять отрицательные и неубедительные результаты.

## 11. Основные угрозы валидности

- target leakage;
- selection bias и survivorship bias;
- публикационное смещение;
- task/domain confounding;
- повторное использование test cohorts;
- зависимые наблюдения, ошибочно посчитанные независимыми;
- изменение definition of success после результата;
- Simpson's paradox при агрегировании доменов;
- calibration drift;
- metric gaming / Goodhart effects;
- малые выборки и переобучение calibration;
- estimator/model version drift;
- смещение из-за отсутствующих или цензурированных исходов;
- скрытая разница в вычислительном/экспериментальном бюджете.

## 12. Условия передачи результата в IThink

AL-250 может передать в AL-018 метаопыт о том, какие исследовательские стратегии полезны; в AL-034 — evidence о риске/результате переноса; в AL-163 — калибровку прогноза аналогического переноса; в AL-165 — оценку инвариантности; в AL-249 — evidence для конкретного transfer certificate.

Передача является append-only evidence event. AL-250 не повышает статус знаний и не активирует политику самостоятельно. Решение о принятии остаётся у соответствующего governance gate.

## 13. Открытые вопросы

1. Как оценить калибровку при малом числе независимых доменов?
2. Как измерять переносимость символического правила, а не обученной модели?
3. Как отделить estimator failure от недостаточной мощности target validation?
4. Как учесть задержанные исходы и цензурирование?
5. Как выявлять task confounders без недоступных латентных переменных?
6. Как не переобучить calibration cohort?
7. Когда score должен заменяться abstention?
8. Как сравнивать estimator при разных целевых метриках?
9. Как оценивать пользу переноса с учётом затрат и риска?
10. Как переносить калибровку самой оценки на новые классы доменов?

## 14. Приёмочные ограничения

- Никакой estimator не считается универсальным.
- Score без calibration scope не является probability.
- Predictive outcome, causal validity и decision utility разделены.
- Все прогнозы фиксируются до открытия outcome.
- Используются независимые domain/task/time splits.
- Есть отрицательный перенос и null transfer.
- Есть target-only, naive и простые baseline.
- Есть калибровка по срезам и uncertainty.
- Сохраняются отказ, неопределённость и out-of-scope.
- Мета-правила сами проверяются на независимых данных.
