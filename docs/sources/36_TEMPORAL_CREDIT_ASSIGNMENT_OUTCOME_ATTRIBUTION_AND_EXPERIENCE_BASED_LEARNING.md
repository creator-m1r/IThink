# Research 36 — Temporal Credit Assignment, Outcome Attribution & Experience-Based Learning

**Связь:** AL-AR04-337 — Outcome Attribution & Experience-to-Improvement Readiness Governance.  
**Назначение:** научные основания для осторожного связывания отложенных результатов с решениями, действиями и условиями; разделения вклада решения, исполнения и внешней среды; защиты от ошибочного обучения на случайных совпадениях.  
**Статус:** открытые публикации и проверяемые исследовательские выводы; перенос в IThink является инженерной гипотезой и требует отдельной валидации.

## 1. Pignatelli et al. (2024) — A Survey of Temporal Credit Assignment in Deep Reinforcement Learning

**Источник:** Eduardo Pignatelli, Johan Ferret, Matthieu Geist, Thomas Mesnard, Hado van Hasselt, Olivier Pietquin, Laura Toni. “A Survey of Temporal Credit Assignment in Deep Reinforcement Learning.” *Transactions on Machine Learning Research*, 2024.  
OpenReview: https://openreview.net/forum?id=bNtr6SLgZf  
arXiv: https://arxiv.org/abs/2312.01072

### Подтверждённое положение

Обзор рассматривает temporal credit assignment как задачу связывания действий с долгосрочными последствиями при шумной, задержанной и часто малоинформативной обратной связи. Обсуждаются delayed effects, последовательности действий, transpositions и отсутствие/слабость влияния конкретного действия на outcome. Авторы отдельно отмечают, что математическое понимание credit и его практическая оценка остаются сложными.

### Перенос в IThink

- Нельзя присваивать весь outcome последнему действию или всей последовательности без явной модели зависимости.
- Для каждой оценки вклада сохраняются временной горизонт, delay, промежуточные события, конкурирующие воздействия и неопределённость.
- Credit attribution должен иметь метод и assumptions; простая эвристика «после этого — значит из-за этого» запрещена.
- Оценка вклада может быть распределённой, неоднозначной или NOT_IDENTIFIABLE.
- Методы credit assignment сравниваются на заранее определённых протоколах и задачах, а не только по одному итоговому reward.

### Ограничения

Обзор посвящён deep RL и не доказывает, что человеческое обучение, научное рассуждение, инженерная диагностика или весь IThink могут быть сведены к одной RL-формализации. Формулы и алгоритмы переносятся только при соответствии формальной постановки.

## 2. Moran, Dayan & Dolan (2021) — Human Subjects Exploit a Cognitive Map for Credit Assignment

**Источник:** Rani Moran, Peter Dayan, Raymond J. Dolan. “Human subjects exploit a cognitive map for credit assignment.” *Proceedings of the National Academy of Sciences*, 118(4), e2016884118, 2021.  
https://www.pnas.org/doi/full/10.1073/pnas.2016884118  
DOI: https://doi.org/10.1073/pnas.2016884118  
Open access: https://pmc.ncbi.nlm.nih.gov/articles/PMC7848688/

### Подтверждённое положение

В экспериментальной задаче dual-outcome bandit исследователи изучали, как знание структуры задачи влияет на credit assignment. Результаты показывают, что когнитивная карта может фильтровать обратную связь: релевантность исхода для выбора и внимание к исходу во время deliberation по-разному связаны с обновлением model-free и model-based компонентов в данной экспериментальной постановке.

### Перенос в IThink

- Значимость результата зависит от структуры задачи и его отношения к выбранному действию, а не только от временной близости.
- Нужно сохранять карту зависимостей между целью, выбором, промежуточными состояниями и исходом.
- Внимание к свидетельству и причинная связь с решением — разные отношения.
- Перенос credit на другие элементы графа требует declared dependency path and evidence; нельзя распространять reward на все соседние узлы.

### Ограничения

Экспериментальная задача не доказывает универсальную нейрокогнитивную архитектуру и не даёт готового алгоритма для произвольных инженерных, научных или организационных процессов. Различие model-free/model-based здесь — исследовательская модель, а не требование создавать в IThink две отдельные личности или памяти.

## 3. McDougle et al. (2016) — Credit Assignment in Movement-Dependent Reinforcement Learning

**Источник:** Samuel D. McDougle, Matthew J. Boggess, Matthew J. Crossley, Darius Parvin, Richard B. Ivry, Jordan A. Taylor. “Credit assignment in movement-dependent reinforcement learning.” *PNAS*, 113(25), 6796–6801, 2016.  
https://www.pnas.org/doi/10.1073/pnas.1523661113  
DOI: https://doi.org/10.1073/pnas.1523661113  
Open PDF: https://actcompthink.org/pubs/McDougleEtAl_PNAS_2016.pdf

### Подтверждённое положение

В исследовании моторные ошибки и сигналы исполнения влияли на обучение в задаче выбора. Работа показывает важность различения ошибки выбора/решения и ошибки выполнения движения: отсутствие ожидаемого результата не обязательно объясняется неверным выбором.

### Перенос в IThink

- Outcome decomposition обязана различать decision quality и execution fidelity.
- Если решение было корректным при исходных условиях, но исполнитель нарушил процедуру, обучение не должно автоматически ухудшать оценку самой стратегии.
- Если исполнение соответствует плану, а результат не наступил, необходимо проверять модель среды, условия и случайную вариативность.
- Наблюдаемые execution deviations должны быть связаны с exact runtime/actuation trace, а не предполагаться по итоговому результату.

### Ограничения

Исследование относится к моторной задаче и не доказывает, что любой производственный, программный или социальный сбой можно разложить тем же способом. Для каждого домена требуется собственная схема исполнения и проверяемые признаки.

## 4. Mesnard et al. (2021) — Counterfactual Credit Assignment in Model-Free Reinforcement Learning

**Источник:** Thomas Mesnard et al. “Counterfactual Credit Assignment in Model-Free Reinforcement Learning.” *Proceedings of the 38th International Conference on Machine Learning*, PMLR 139, 2021.  
https://proceedings.mlr.press/v139/mesnard21a.html  
PDF: https://proceedings.mlr.press/v139/mesnard21a/mesnard21a.pdf

### Подтверждённое положение

Работа изучает оценку влияния действия на будущие rewards и пытается отделять skill from luck с помощью trajectory-specific counterfactual estimates. Авторы подчёркивают ограничения: hindsight information должна быть ограничена, чтобы не внести bias, а model-free методы могут учиться только на действиях, фактически присутствующих в полученной траектории.

### Перенос в IThink

- Контрфактическая оценка альтернативы не становится наблюдённым outcome.
- Контрфактуал должен сохранять фактическую траекторию, изменённые переменные, фиксированные условия, метод и ограничения.
- Нельзя использовать будущую информацию так, будто она была доступна в момент исходного выбора.
- Сравнение альтернатив допустимо только при сопоставимости условий и явной модели.
- Если для альтернативы нет достаточных данных, результат — NOT_IDENTIFIABLE/NOT_ASSESSABLE, а не выдуманная оценка.

### Ограничения

Предложенный метод относится к определённым RL постановкам и не является универсальной причинной оценкой. Он не разрешает приписывать реальный результат невыполненному действию.

## 5. Moran et al. (2019) — Retrospective Model-Based Inference Guides Model-Free Credit Assignment

**Источник:** Rani Moran, Mehdi Keramati, Peter Dayan, Raymond J. Dolan et al. “Retrospective model-based inference guides model-free credit assignment.” *Nature Communications*, 10, 750, 2019.  
https://www.nature.com/articles/s41467-019-08662-8  
DOI: https://doi.org/10.1038/s41467-019-08662-8  
Open access: https://pmc.ncbi.nlm.nih.gov/articles/PMC6375980/

### Подтверждённое положение

Исследование показывает в конкретной экспериментальной задаче, что позднее разрешение неопределённости о том, какое событие породило outcome, может направлять последующее присвоение credit. Ретроспективный вывод о структуре задачи изменял то, как результат связывался с ранее сделанным выбором.

### Перенос в IThink

- Позднее обнаруженное свидетельство может уточнить attribution, но не переписывает то, что было известно в момент решения.
- Система должна сохранять две временные перспективы: decision-time knowledge и post-outcome knowledge.
- Позднее уточнение attribution — новая версия оценки, связанная с исходной, но не заменяющая её.
- Изменение attribution требует provenance, reason for revision, affected claims and owner review where material.

### Ограничения

Экспериментальная демонстрация не означает, что поздняя гипотеза всегда корректна. Ретроспективное уточнение должно быть ограничено качеством новых данных и конкурирующими объяснениями.

## 6. Синтез: обязательные разделения

| Различие | Правило |
|---|---|
| Decision quality vs execution fidelity | качество выбора отдельно от точности исполнения |
| Action influence vs temporal proximity | близость во времени не доказывает влияние |
| Skill vs luck | отделять контролируемый вклад от внешней вариативности, если метод позволяет |
| Observed outcome vs counterfactual outcome | гипотетический результат не становится фактом |
| Decision-time knowledge vs hindsight knowledge | позднее знание не backdate-ится |
| Local credit vs sequence credit | вклад отдельного шага не равен вкладу всей последовательности |
| Outcome association vs causal attribution | корреляция не становится причинным выводом |
| No outcome vs negative outcome | отсутствующее/цензурированное наблюдение не является провалом |
| Calibration vs causal correctness | точность вероятностей не доказывает механизм |
| Learning proposal vs canonical update | предложение не меняет модель/политику |

## 7. Инженерные правила AL-337

1. **Outcome is not an explanation.** Результат сам по себе не устанавливает причину.
2. **Temporal adjacency is not causality.** События после действия не обязательно вызваны действием.
3. **Decision and execution are separate.** Ошибка исполнения не должна автоматически наказываться как ошибка выбора.
4. **Environment and measurement are separate.** Внешний сдвиг и дефект измерения не приписываются стратегии без проверки.
5. **Delayed feedback remains delayed.** Сохраняются delay and attribution window.
6. **No hindsight leakage.** Новые знания не становятся частью исходного decision context.
7. **Counterfactual is not observed.** Гипотетическая ветвь не подменяет фактическую историю.
8. **Credit is scoped.** Любая оценка вклада имеет объект, горизонт, метод, условия и uncertainty.
9. **Multiple causes may coexist.** Не требуется выбирать единственную причину, если данные допускают несколько.
10. **Unknown is valid.** Неидентифицируемый вклад сохраняется как неизвестный.
11. **No reward laundering.** Успех/неудача не превращаются в универсальную оценку качества всей системы.
12. **No automatic policy update.** Learning evidence does not authorize self-modification.
13. **No universal scalar.** Несопоставимые домены и типы исходов не сводятся к единой reward scale.
14. **Independent validation matters.** Улучшение на том же наборе, который использовался для подгонки, не доказывает обобщение.
15. **Negative evidence is retained.** Неудачные гипотезы и регрессии не удаляются.

**Итог:** литература поддерживает необходимость учитывать временную задержку, структуру зависимостей, внимание, исполнение, внешние факторы и контрфактические ограничения при связывании действий с результатами. Она не оправдывает безусловное обучение по принципу «после значит вследствие». AL-337 переносит эти выводы в архитектурный контракт проверяемого, ограниченного и управляемого опыта.
