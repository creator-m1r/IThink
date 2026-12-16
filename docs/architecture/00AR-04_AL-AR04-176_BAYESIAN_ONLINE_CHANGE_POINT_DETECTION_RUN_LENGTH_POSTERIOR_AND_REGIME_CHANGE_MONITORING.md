# AL-AR04-176 — Bayesian Online Change-Point Detection, Run-Length Belief и мониторинг смены статистического режима

**Идентификатор:** AL-AR04-176  
**Контур:** последовательная обработка информации; вероятностное обнаружение смены статистического режима; фильтрация распределения длины текущего режима; оценка неопределённости времени перехода; передача кандидата смены режима в событийную сегментацию и диагностику.  
**Версия:** 1.0  
**Дата:** 2026-12-16  
**Статус:** L1 — полная архитектурная спецификация и C++20 reference implementation для одномерного Gaussian mean-change fixture; локальная компиляция и 10/10 встроенных проверок пройдены. Независимая реализация, физическая калибровка и production integration не заявляются.  
**Основной научный метод:** Bayesian Online Change-Point Detection (BOCPD), Adams & MacKay (2007), с posterior over run length.  
**Нормативная константа:** ITHINK_NO_SIMPLIFICATION = TRUE.  
**Исходный код:** cpp/experiments/al176_online_changepoint/main.cpp.  
**CMake/CTest:** al176_online_changepoint.

---

## 1. Назначение

AL-176 обнаруживает возможную смену статистического режима в поступающем последовательном потоке данных, не ожидая завершения всего временного ряда. Вместо немедленного вывода одной точной точки смены алгоритм поддерживает вероятностное распределение возможной длины текущего режима и обновляет его при поступлении каждого нового наблюдения.

Основной вопрос алгоритма:

**Насколько вероятно, что наблюдаемое значение принадлежит новому статистическому сегменту, и как распределена неопределённость относительно времени последней смены режима?**

Алгоритм не превращает изменение среднего, дисперсии, частоты событий или структуры зависимостей в окончательное объяснение. Он оценивает соответствие последовательных данных piecewise-stationary модели с явно заданным likelihood и prior продолжительности сегментов.

AL-176 возвращает не только точечный сигнал, но и:
- posterior распределение run length;
- вероятность смены режима на текущем шаге;
- вероятность того, что последний переход находится внутри заданного недавнего окна;
- MAP run length;
- энтропию posterior;
- predictive log evidence;
- используемую hazard function и версию observation model;
- ограничения идентифицируемости и качества потока;
- основание для последующей проверки, а не автоматическое объявление причинного или семантического события.

## 2. Проблема и мотивация

Поток, поступающий в когнитивную систему, может сохранять непрерывную регистрацию при изменении статистических свойств источника:
- среднее значение может измениться;
- дисперсия или ковариационная структура может измениться;
- изменяется частота появления событий;
- меняется режим работы внешнего механизма;
- меняется измерительная система;
- меняется среда или нагрузка;
- один поток начинает содержать смесь нескольких ранее различимых состояний.

Если система использует одну стационарную модель на всём горизонте, прошлые наблюдения могут влиять на оценку текущего режима после фактического изменения процесса. Если система немедленно отбрасывает всю историю после одного необычного значения, единичный выброс может вызвать ложное переключение. Если система хранит только одну наиболее вероятную дату перехода, альтернативные временные реконструкции исчезают.

AL-176 решает более узкую задачу: **фильтрует неопределённость о времени последнего статистического перехода и параметрах текущего сегмента на каждом шаге последовательного наблюдения**.

Алгоритм предназначен для одного Cognitive Runtime IThink. Он не создаёт независимую личность, отдельную долгосрочную память, автономного исследователя или отдельный мир. Состояние фильтра является частью общей версии Working State и возвращается в общий runtime вместе с provenance и ограничениями.

## 3. Научные основания и подтверждённые положения

### 3.1. Bayesian Online Change-Point Detection

Adams и MacKay (2007) сформулировали Bayesian online inference для последней точки смены режима. Состояние фильтра — run length, то есть число последовательных наблюдений с момента последнего change point. При поступлении следующего наблюдения вероятность каждого run-length гипотезы обновляется через предсказательную вероятность наблюдения и hazard — условную вероятность того, что сегмент завершится при данной длине.

В исходной постановке параметры разных сегментов рассматриваются как независимые, а наблюдения внутри сегмента задаются выбранной вероятностной моделью. Рекурсия сохраняет альтернативные длины текущего сегмента и даёт online posterior, а не только ретроспективный список точек смены.

Переносимая идея для IThink — хранить неопределённость о последней смене режима в виде вероятностного распределения и обновлять её последовательно. Не переносится утверждение, что любая реальная динамика является независимыми iid сегментами.

### 3.2. Современная multivariate online change-point detection

Pishchagina, Romano, Fearnhead, Runge и Rigaill (2025; выпуск журнала 2026) разработали online multivariate changepoint detection, используя связи с computational geometry. В статье показано, что наивный последовательный likelihood-based подход может быть вычислительно дорогим; для отдельных low-dimensional постановок предложен точный расчёт likelihood-ratio статистик, в том числе при sparse changes, а для более высокой размерности — приближённый вариант с явно указанным ограничением применимости. Результаты включают теоретический анализ и эмпирические данные.

Перенос в IThink: многомерный детектор не следует строить как безусловное независимое повторение одномерного фильтра по каждому каналу. Межканальные зависимости и изменение только части координат требуют отдельной совместной модели либо специализированного sparse multivariate detector.

### 3.3. Обзор deep learning change-point detection

Xu et al. (2025) систематизируют supervised и unsupervised deep-learning методы change-point detection, используемые на высокоразмерных потоках из разных доменов. Обзор отмечает остающиеся проблемы интерпретируемости, переносимости и практической реализации. Этот материал поддерживает необходимость сравнительного набора методов, но не является доказательством того, что нейросетевой детектор всегда превосходит вероятностную online модель.

IThink не делает deep learning обязательным условием обнаружения смены режима. BOCPD является алгоритмическим baseline, который должен быть исполним на CPU и сохранять интерпретируемое вероятностное состояние.

### 3.4. Online false discovery rate для нескольких точек смены

Cui, Ren, Wang и Zou (2025) рассматривают online multiple changepoint detection как задачу последовательного множественного тестирования. Авторы предлагают data-fission процедуру для получения валидных p-values после обнаружения точек и показывают finite-sample false discovery rate control для соответствующих online FDR-процедур в заявленных условиях.

Архитектурный вывод: кандидатная точка смены, posterior probability BOCPD и статистически подтверждённое множество объявленных точек — разные объекты. Нельзя считать posterior probability автоматическим p-value, а многократное последовательное тестирование требует отдельной процедуры контроля ложных открытий.

### 3.5. Online detection при heavy-tailedness и contamination

Tang, Chen, Li и Yu (2026), arXiv:2606.09737, рассматривают online mean change-point detection при динамической Huber contamination и тяжёлых хвостах распределения inlier данных. Работа анализирует задержку обнаружения, влияние размера сигнала и уровня contamination, а для многомерного случая строит robust mean testing procedure. На дату спецификации доступна версия preprint; результаты не считаются peer-reviewed подтверждением и не переносятся на IThink как готовая гарантия.

Архитектурный вывод: Gaussian likelihood в reference fixture не является достаточным универсальным observation model. Выбросы, heavy tails и contamination требуют отдельного robust likelihood или независимой robust change-point процедуры.

### 3.6. Нейрокогнитивные исследования событийной сегментации

Nguyen, Etzel, Bezdek и Zacks (eLife, 7 июля 2026) исследуют две вычислительно различимые модели границы события: error-driven boundary и uncertainty-driven boundary. В их fMRI и computational modeling исследовании два сигнала связаны с частично различными, частично перекрывающимися динамиками мозговых паттернов. Авторы подчёркивают различие prediction error и prediction uncertainty.

Эта работа поддерживает важное архитектурное разделение сигналов качества прогноза. Она не доказывает, что человеческая событийная сегментация равна статистическому BOCPD, и не задаёт прямую программную архитектуру IThink.

## 4. Область применения и границы ответственности

### 4.1. AL-176 отвечает за

1. Online update posterior распределения run length.
2. Условную вероятность новой статистической границы при заданном hazard.
3. Оценку вероятности последнего перехода внутри заданного недавнего окна.
4. Predictive likelihood каждой действующей run-length гипотезы.
5. Нормировку posterior и контроль сохранения вероятностной массы.
6. Сохранение alternative run-length hypotheses, а не только MAP результата.
7. Вычисление posterior entropy и predictive log evidence.
8. Выдачу типизированного кандидата смены статистического режима.
9. Контроль применимости выбранного likelihood, hazard и схемы дискретизации.
10. Воспроизводимую последовательную трассу и deterministic replay в пределах сохранённых входов и версий.

### 4.2. AL-176 не отвечает за

- классификацию смысла события;
- определение того, изменился ли внешний объект, цель, участник или намерение;
- установление причины статистического перехода;
- идентификацию механизма, вызвавшего переход;
- коррекцию датчика, измерительного тракта, clock drift или sampling aliasing;
- доказательство того, что гипотеза о новой модели лучше любой неучтённой модели;
- оценку полезности вмешательства;
- выбор опасного или физического действия;
- автоматическое изменение World Model;
- подтверждение истинности единственной точки change point;
- определение сознательного состояния, субъективного опыта или AGI.

### 4.3. Взаимодействие с существующими алгоритмами

- **AL-130:** предоставляет provenance, execution trace и диагностику расхождений; принимает candidate regime-change record и связывает его с возможными measurement, action, environment и model faults.
- **AL-146:** использует run-length posterior как отдельную составляющую temporal/model uncertainty; проверяет calibration, drift и применимость likelihood.
- **AL-149:** владеет временной онтологией, временными интервалами, порядком и идентичностью событий. AL-176 не переопределяет time semantics.
- **AL-150:** принимает статистическую границу как один из входных сигналов, но сохраняет собственную semantic/event-boundary evaluation. Изменение распределения сенсорных значений не автоматически является новым осмысленным событием.
- **AL-164:** владеет observability-aware latent-state reconstruction. AL-176 обнаруживает границу статистического режима потока и не заменяет оценивание скрытого состояния.
- **AL-166:** проверяет временную разрешимость, sampling rate, aliasing, clock offset/drift, latency и temporal identifiability. AL-176 обязан принимать результат этой проверки как ограничение.
- **AL-130 / AL-123:** принимают сведения о model discrepancy и model adequacy. Смена статистического режима не является доказательством новой причинной модели.
- **AL-142:** использует проверенные последствия смены режима при обновлении модели мира; исходное обнаружение не даёт разрешения на автоматическую консолидацию.

## 5. Термины

**Change point** — предполагаемая граница между двумя последовательными сегментами, в которых параметры выбранной модели данных могут различаться.

**Regime / segment** — последовательный интервал, внутри которого данные описываются выбранной сегментной моделью с заданными параметрами и предположениями.

**Run length r_t** — число наблюдений текущего сегмента на момент t согласно выбранному соглашению индексации. В этой реализации после обработки первого наблюдения начальный run length равен нулю; после каждого последующего наблюдения он увеличивается при переходе growth или сбрасывается к нулю при transition.

**Hazard H(r)** — условная вероятность, что текущий сегмент завершится на следующем шаге при текущем run length r.

**Growth transition** — переход от run length r к r+1 при сохранении текущего сегмента.

**Reset transition** — переход к run length 0 при начале нового сегмента.

**Run-length posterior** — распределение P(r_t | x_1:t), сохраняющее неопределённость о длине текущего сегмента.

**Current-boundary posterior** — posterior вероятность reset transition на текущем шаге в рамках выбранной hazard и likelihood.

**Recent-change posterior** — сумма posterior по run lengths, соответствующим переходам внутри заранее определённого окна недавних наблюдений.

**Predictive likelihood** — вероятность нового наблюдения при гипотезе текущего сегмента и её накопленной статистике.

**CandidateRegimeChange** — типизированный результат, указывающий на статистическое свидетельство возможной смены режима. Это ещё не подтверждённое событие, причинный механизм или разрешённое действие.

**False alarm** — объявленный change point, не соответствующий заранее определённому эталонному переходу в проверяемой постановке.

**Detection delay** — количество наблюдений между истинной сменой режима и моментом, когда процедура выдала критерий обнаружения.

## 6. Входные и выходные данные

### 6.1. StreamObservation

Каждая запись содержит:
- observation_id;
- stream_id;
- source_id;
- episode_id;
- sequence_index;
- process_time_ref;
- observation_time_ref;
- ingestion_time_ref;
- value или typed vector;
- unit;
- coordinate_frame;
- measurement_channel;
- sensor_id;
- calibration_version;
- observation_model_id;
- missingness_status;
- quality_flags;
- censoring/clipping status;
- source_provenance_ref;
- previous_observation_ref;
- schema_version.

Нельзя заменять пропуск нулём или интерполированным значением без создания отдельного derived observation с явным способом получения и lineage.

### 6.2. SegmentObservationModel

Содержит:
- model_id и model_version;
- likelihood family;
- параметризацию сегмента;
- prior параметров нового сегмента;
- posterior sufficient statistics для каждого активного run length;
- единицы и scale;
- область применимости;
- independence / dependence assumptions;
- допустимые missingness semantics;
- численные tolerance;
- методы обновления и predictive density;
- известные failure modes.

### 6.3. HazardProfile

Содержит:
- hazard_profile_id;
- hazard function H(r);
- segment-duration prior;
- источник или способ задания prior продолжительности;
- calibration dataset или explicit expert assumption;
- область применимости;
- temporal context;
- версия;
- review trigger;
- unknown/uncalibrated status.

Если H(r) константна, это соответствует геометрическому prior длительности сегмента. Это предположение должно быть явно обозначено, а не скрыто за удобной константой.

### 6.4. RunLengthPosteriorState

Содержит:
- stream_id;
- observation_index;
- posterior vector по run lengths;
- sufficient statistics для каждого run length;
- log posterior weights;
- normalization evidence;
- observation model version;
- hazard profile version;
- last processed observation id;
- numerical status;
- truncation/pruning metadata (если когда-либо добавлены);
- provenance snapshot;
- deterministic replay reference.

Reference implementation AL-176 сохраняет все допустимые run lengths без pruning. Поэтому при t обработанных наблюдений размер run-length state равен t.

### 6.5. ChangePointSummary

Содержит:
- observation_index;
- probability_at_current_boundary;
- probability_change_within_recent_window;
- recent_window_length;
- MAP run length;
- run-length posterior entropy;
- predictive log density;
- total posterior mass;
- full run-length posterior;
- model/hazard versions;
- limitations;
- epistemic status.

### 6.6. CandidateRegimeChange

Содержит:
- candidate_id;
- stream_id;
- interval or boundary-time uncertainty;
- posterior run-length distribution reference;
- current-boundary probability;
- recent-change probability;
- predictive surprise / log evidence;
- affected channels/features;
- candidate shift type (mean / variance / rate / covariance / unknown);
- observation-model adequacy status;
- competing explanations;
- outlier/contamination warning;
- measurement/clock/sampling validity status;
- threshold policy version;
- false-alarm budget reference;
- support and contradiction links;
- status: candidate / pending_confirmation / supported / weakened / rejected / unresolved / model_inadequate;
- created_at, last_updated_at;
- reviewer / authority reference when required.

## 7. Математическая модель

Пусть наблюдения последовательности обозначены:

\[
x_{1:t}=(x_1,\ldots,x_t).
\]

Текущая длина режима:

\[
r_t \in \{0,1,\ldots,t-1\}.
\]

Фильтр хранит:

\[
P(r_t\mid x_{1:t}).
\]

Каждый run length задаёт свой набор наблюдений сегмента и соответствующую posterior sufficient statistics. Для следующего наблюдения вычисляется predictive likelihood:

\[
\pi_t^{(r)}
=
P(x_t\mid r_{t-1}=r,\ x^{(r)}_{t-1}).
\]

Hazard function:

\[
H(r)=P(\text{change at next step}\mid r_{t-1}=r).
\]

Joint reset transition:

\[
\widetilde P(r_t=0,x_{1:t})
=
P(x_t\mid \text{new-segment prior})
\sum_r P(r_{t-1}=r,x_{1:t-1})H(r).
\]

Joint growth transition:

\[
\widetilde P(r_t=r+1,x_{1:t})
=
P(x_t\mid r,\ x^{(r)}_{t-1})
P(r_{t-1}=r,x_{1:t-1})(1-H(r)).
\]

Общая evidence для очередного наблюдения:

\[
P(x_t\mid x_{1:t-1})
=
\sum_{r_t}\widetilde P(r_t,x_{1:t}).
\]

Posterior:

\[
P(r_t\mid x_{1:t})
=
\frac{\widetilde P(r_t,x_{1:t})}
{P(x_t\mid x_{1:t-1})}.
\]

В реализации вычисления выполняются в log domain с log-sum-exp нормировкой, чтобы уменьшить риск underflow на длинных последовательностях.

### 7.1. Current-boundary probability

\[
P(r_t=0\mid x_{1:t})
\]

представляет вероятность reset transition на текущем шаге в рамках выбранных hazard и likelihood. Эта величина не тождественна p-value, не является автоматически FDR-controlled alarm и не должна использоваться без анализа prior и calibration.

### 7.2. Recent-change probability

Для окна W:

\[
P(r_t<W\mid x_{1:t})
=
\sum_{r=0}^{W-1}P(r_t=r\mid x_{1:t}).
\]

Эта величина отвечает на вопрос, насколько вероятен недавний переход в пределах W наблюдений. Значение W задаётся заранее под задачу; оно не является универсальной длительностью события.

### 7.3. Posterior entropy

\[
H_t=-\sum_r P(r_t=r\mid x_{1:t})\log P(r_t=r\mid x_{1:t}).
\]

Энтропия описывает неопределённость распределения длины режима, но не заменяет форму полного posterior и не должна трактоваться как вероятность ошибки.

## 8. Reference observation model: Normal likelihood с известной дисперсией

В C++20 reference implementation используется одномерная нормальная модель с неизвестным средним и известной дисперсией наблюдений:

\[
x_t\mid\mu\sim\mathcal N(\mu,\sigma_x^2),
\]

\[
\mu\sim\mathcal N(m_0,v_0).
\]

Для каждого run length сохраняются posterior mean m и variance v параметра среднего. Предсказательное распределение:

\[
x_{t+1}\mid r_t,x_{1:t}
\sim\mathcal N(m,\sigma_x^2+v).
\]

Обновление после наблюдения x:

\[
v'=
\left(\frac1v+\frac1{\sigma_x^2}\right)^{-1},
\]

\[
m'=v'\left(\frac m v+\frac x{\sigma_x^2}\right).
\]

Для новой сегментной гипотезы при reset используется исходный prior (m0,v0), а не posterior старого сегмента. Каждый run-length hypothesis сохраняет собственный posterior parameters.

Это простой reference likelihood для проверки run-length recursion. Он не моделирует неизвестную дисперсию, heavy tails, autocorrelation, heteroscedasticity, multimodal observations, sensor saturation или correlated channels.

## 9. Hazard и prior длительности

Hazard задаёт prior продолжительности сегмента. В reference fixture для демонстрации используется constant hazard:

\[
H(r)=h=\frac{1}{\lambda},
\]

где λ — ожидаемая длительность сегмента при геометрическом распределении в принятой дискретной конвенции.

Это не измеренная частота изменений. Выбор λ должен обосновываться:
- предметной областью;
- историей частоты режимных переходов;
- независимым calibration dataset;
- заданным пользователем временным горизонтом;
- либо явно помеченным экспертным предположением.

Возможна duration-dependent hazard H(r), если данные поддерживают негеометрическое распределение длительностей. Hazard не должен подгоняться на test stream после просмотра результата.

Hazard=0 означает, что переход запрещён моделью. Hazard=1 означает, что на следующем переходе новый сегмент обязателен. Эти граничные значения используются в тестах семантики переходов, но в production задаются предметными ограничениями и проверками.

## 10. Основная процедура AL-176

### Этап 1. Регистрация потока

1. Получить stream_id и immutable schema version.
2. Проверить идентичность источника, measurement channel, units и temporal semantics.
3. Проверить observation index, process_time, observation_time и ingestion_time.
4. Получить из AL-166 temporal sampling assessment, включая clock offsets, latency, sampling rate, aggregation и aliasing limitations.
5. Получить из AL-030/097 provenance evidence и dependency group.
6. Установить, является ли поток univariate, multivariate, irregular, event-driven или aggregated.
7. Если временной порядок неоднозначен, вернуть STREAM_ORDER_UNRESOLVED; не переставлять наблюдения по ingestion time без основания.
8. Если данные не сопоставимы по единицам, каналам или калибровке, вернуть NON_COMPARABLE_STREAM.

### Этап 2. Выбор observation model

9. Указать likelihood family до вычисления posterior.
10. Зарегистрировать segment parameter prior и достаточные статистики.
11. Проверить, соответствует ли likelihood предполагаемому типу наблюдения: real-valued, count, categorical, vector, event-time или censored.
12. Указать conditional independence / within-segment dependence assumptions.
13. Если likelihood не обоснован, установить MODEL_ASSUMPTION_UNCALIBRATED; числовой результат можно хранить как гипотезу, но нельзя повышать в подтверждённый режим.
14. Если поток содержит известную тяжёлохвостую вариативность, contamination или outlier mechanism, не применять Gaussian reference likelihood как якобы робастный detector.
15. Если многомерные каналы коррелированы, не считать независимые одномерные детекторы эквивалентом joint multivariate model.

### Этап 3. Регистрация hazard

16. Получить hazard profile и его provenance.
17. Проверить конечность и диапазон H(r) от 0 до 1 для всех используемых run lengths.
18. Сохранить предположение о распределении длительности сегментов.
19. Если используется constant hazard, явно пометить geometric duration assumption.
20. Зафиксировать calibration split и область применимости профиля.
21. Если hazard не установлен, не подставлять произвольное значение без маркировки.

### Этап 4. Инициализация

22. Для первого наблюдения инициализировать новый stream state из prior новой сегментной модели.
23. Не объявлять границу до начала зарегистрированного потока.
24. Сохранить первый predictive log density и posterior parameters первого сегмента.
25. Зафиксировать initial condition и версии всех профилей.

### Этап 5. Predictive step

26. Для каждого активного run length r получить его segment posterior sufficient statistics.
27. Рассчитать predictive likelihood следующего наблюдения при каждой run-length гипотезе.
28. Отдельно рассчитать predictive likelihood нового сегмента из исходного segment prior.
29. Сохранить per-run predictive likelihoods, численные значения, применённые единицы и likelihood version.
30. Не заменять отсутствующий predictive likelihood нулём или бесконечной уверенностью.

### Этап 6. Reset transition

31. Для каждого предыдущего run length рассчитать reset contribution:
   prior run weight × hazard × predictive likelihood нового сегмента.
32. Просуммировать reset contributions в log domain.
33. Обновить sufficient statistics нового сегмента по текущему наблюдению, начиная именно с исходного segment prior.
34. Создать run length 0 с суммарной reset mass.
35. Сохранить, какие предшествующие run hypotheses внесли вклад в reset mass.

### Этап 7. Growth transition

36. Для каждого предыдущего run length рассчитать growth contribution:
   prior run weight × survival probability × predictive likelihood текущего сегмента.
37. Создать новый run length r+1 для каждой допустимой growth гипотезы.
38. Обновить sufficient statistics этого сегмента с использованием его собственного posterior и нового наблюдения.
39. Не переносить posterior parameters из одного run hypothesis в другой.
40. Не схлопывать разные run-length hypotheses в одну только из-за близких средних значений.

### Этап 8. Нормировка и posterior

41. Рассчитать predictive evidence как сумму всех reset и growth contributions.
42. Использовать log-sum-exp для стабильной нормировки.
43. Получить полный posterior P(r_t|x_1:t).
44. Проверить сумму вероятностей и конечность всех значений.
45. Если нормировка нарушена, вернуть NUMERICAL_POSTERIOR_FAILURE и не выдавать candidate boundary.
46. Сохранить posterior vector, posterior entropy и predictive log evidence.

### Этап 9. Change-point summary

47. Вычислить current-boundary posterior из run length 0.
48. Вычислить recent-change posterior для заранее заданного окна W.
49. Вычислить MAP run length.
50. Сохранить неопределённость времени последней границы, а не только MAP индекс.
51. Сравнить posterior с зарегистрированным baseline / prior expectation, если такой comparison предусмотрен.
52. Создать CandidateRegimeChange только при выполнении заранее зафиксированных detection policy conditions.

### Этап 10. Кандидат, подтверждение и управление

53. Разделить статистический candidate, подтверждённую change-point annotation и semantic event boundary.
54. Для повторяющихся последовательных заявлений учитывать online multiple testing и false discovery budget.
55. Не преобразовывать posterior probability в p-value.
56. Передать candidate в AL-130 для проверки measurement, action, sensor, environment и model discrepancy explanations.
57. Передать temporal status и resolution limitations в AL-166.
58. Передать boundary candidate в AL-150, где он оценивается с учётом цели, участников, контекста, предсказаний и семантики события.
59. Передать temporal uncertainty и calibration status в AL-146.
60. Не менять active World Model до выполнения соответствующего governed update procedure.
61. Сохранить отрицательные результаты, пропуски, неоднозначные сегменты и неразрешимые случаи.
62. При появлении нового объяснения создать отдельную версию кандидата; не переписывать исходный posterior и историю.

## 11. Missingness, задержки и временная целостность

Missing value не является нулевым наблюдением. Пропущенное измерение:
- регистрируется как отдельное missingness event;
- не обновляет likelihood и run-length posterior обычным способом;
- не увеличивает счётчик фактически обработанных observation values;
- передаётся в AL-166 для оценки влияния пропуска на temporal resolution;
- может инициировать отдельный gap model только при его явной спецификации.

Позднее поступившее наблюдение не вставляется в текущий online posterior задним числом без явной версии reconstruction. Оно может инициировать:
- deterministic replay из сохранённого checkpoint;
- исправленную версию posterior;
- запись о том, какие промежуточные outputs были доступны системе на момент решения.

Out-of-order observations требуют temporal ordering resolution в AL-149/166. Ingestion time не заменяет process time.

## 12. Различение смены режима, выброса, дрейфа и семантического события

Статистический change point может быть вызван:
- реальным изменением процесса;
- измерительным смещением;
- сменой сенсора или калибровки;
- пропущенным контекстным фактором;
- selection bias;
- единичным экстремальным наблюдением;
- изменением sampling schedule;
- изменением likelihood;
- переходом к иному статистическому состоянию при неизменной семантике события.

Поэтому AL-176 не устанавливает причину.

**Изолированный выброс:** Gaussian BOCPD может повысить вероятность reset при экстремальном значении. Без contamination model или persistence/confirmation checks это может оказаться ложной сменой режима.

**Постепенный дрейф:** piecewise-stationary change-point model может представлять постепенное движение параметра серией коротких сегментов. Это не доказывает, что физический процесс имеет дискретные границы. Для gradual drift применяется отдельная state-space / trend model и сравнение моделей.

**Семантическая граница:** event boundary может быть создана изменением цели или ожиданий даже без скачка в сенсорном распределении. AL-150 должен сохранять такие варианты, а AL-176 не имеет права подавлять их.

**Причинная смена механизма:** statistical distribution change не означает причинный переход. Для вывода о механизме нужны AL-123, AL-135/155/165 и предметно корректные различающие свидетельства.

## 13. Ограничения вычислительной сложности

Reference implementation сохраняет все feasible run lengths. При t наблюдениях имеется O(t) run-length hypotheses. Один online update требует O(t) predictive calculations и O(t) memory state. Полная обработка T наблюдений в unpruned reference имеет worst-case O(T²) арифметических операций и O(T) состояния на шаг.

Это намеренно прозрачная reference implementation; она не маскирует вычислительную цену.

Возможные последующие оптимизации:
- tail-mass-controlled pruning;
- approximate run-length merging;
- particle filtering;
- dyadic/functional pruning в моделях, где применимы соответствующие доказательства;
- sparse multivariate change-point algorithms;
- bounded-history approximations с оценкой потери posterior mass.

Любая pruning оптимизация должна:
1. объявлять критерий удаления гипотезы;
2. сохранять суммарную отброшенную массу;
3. измерять влияние удаления на posterior, detection delay и false alarms;
4. проверять, может ли малая текущая масса позднее стать значимой;
5. не объявлять приближённый алгоритм точным BOCPD;
6. предоставлять fallback / full replay при превышении error budget.

## 14. Выходные статусы

- INITIALIZED — зарегистрирован первый элемент потока и создан начальный run state.
- TRACKING — posterior обновляется, существенная boundary evidence пока не зарегистрирована.
- CHANGE_CANDIDATE — statistical posterior удовлетворяет предписанному candidate criterion.
- RECENT_CHANGE_SUPPORTED — posterior указывает на высокую вероятность недавнего reset, но причинная/семантическая интерпретация ещё не решена.
- PENDING_CONFIRMATION — требуется persistence, independent evidence или отдельный statistical confirmation.
- MODEL_ASSUMPTION_UNCALIBRATED — выбранная likelihood/hazard не имеет достаточного calibration basis.
- MODEL_INADEQUATE — наблюдения не согласуются с текущим сегментным likelihood или структура потока нарушает предположения.
- NON_COMPARABLE_STREAM — нарушены units, channel semantics, sampling/timestamp compatibility.
- STREAM_ORDER_UNRESOLVED — порядок observations не установлен.
- NUMERICAL_POSTERIOR_FAILURE — нормировка или predictive update не прошли проверки.
- GAP_DETECTED — пропуск/разрыв потока зарегистрирован отдельно; posterior не обновлён отсутствующим значением.
- UNRESOLVED — допустимые модели и свидетельства не позволяют выбрать интерпретацию.
- CLOSED — поток или версия исследования завершена с сохранением итоговой неопределённости.

Ни один статус не изменяет внешнюю систему и не запускает действие.

## 15. Ошибки, условия отказа и восстановление

1. NaN/Inf observation: отклонить запись, не менять posterior и observation counter; сохранить invalid input event.
2. Неположительная observation variance: отклонить model profile.
3. Неположительная prior variance: отклонить model profile.
4. Hazard не в [0,1] или не finite: остановить update и пометить HazardProfile invalid.
5. Ненормированный previous posterior: не продолжать recursion; восстановить из последнего валидного checkpoint.
6. Неполная run-length statistics: отказать dimension/state consistency.
7. Невалидная temporal ordering: передать в AL-149/166, не переупорядочивать молча.
8. Смена unit/calibration/sensor: новый channel/model regime record; не трактовать как физическую смену без проверки.
9. Вероятностная масса потеряна при pruning: алгоритм должен выдать approximation failure или full replay, а не нормировать усечённый массив без отчёта.
10. Ложное обнаружение на outlier: сохранить кандидат, проверить contamination/outlier model и подтвердить/ослабить по дальнейшей последовательности.
11. Persistent residuals без change candidate: проверить likelihood misspecification и hazard, не ослаблять порог постфактум.
12. Слишком длинный поток для текущего CPU budget: checkpoint/resume через AL-128/130; сохранять unprocessed sequence и не терять temporal ordering.
13. Повторный input ID: обработать как duplicate delivery, не удваивать наблюдение.
14. Смена model/hazard version: начать versioned comparison либо controlled replay; не смешивать posterior, рассчитанные в несовместимых моделях.
15. Неопределённость true transition location: вернуть полный posterior / credible interval, не создавать фиктивную точность одной датой.

## 16. Инварианты AL-176

1. Posterior run-length hypotheses всегда относятся к одному stream_id и одной версии temporal schema.
2. Каждый observation имеет immutable source provenance.
3. Process time, observation time и ingestion time не смешиваются.
4. Первый элемент потока инициализирует модель и не подтверждает переход до начала зарегистрированного потока.
5. Каждый существующий run length имеет собственные sufficient statistics.
6. Reset transition использует new-segment prior.
7. Growth transition использует posterior текущего run.
8. Reset и growth contributions суммируются до нормировки.
9. Run-length posterior нормируется к единице в пределах объявленной numerical tolerance.
10. Non-finite observation не может изменить posterior.
11. Missing observation не подменяется нулём.
12. Hazard принадлежит диапазону [0,1].
13. Hazard version сохраняется вместе с posterior.
14. Constant hazard означает geometric segment-duration assumption.
15. Hazard prior не объявляется эмпирическим без calibration evidence.
16. Ликelihood family и все её параметры версионируются.
17. Новое наблюдение оценивается при каждом активном run-length predictive model.
18. Predictive likelihood нового сегмента не заменяется likelihood старого сегмента.
19. Run-length hypotheses не схлопываются без отдельно проверенного approximation.
20. Pruning не может скрывать отброшенную posterior mass.
21. Current-boundary posterior не называется p-value.
22. Recent-change posterior не называется точной семантической границей события.
23. Posterior probability не является автоматически FDR-controlled alarm.
24. Sequential multiple testing учитывается отдельной policy.
25. False-alarm thresholds калибруются на отдельной процедуре, а не выбираются после просмотра test stream.
26. Detection delay измеряется относительно заранее определённой ground truth boundary.
27. Outlier не объявляется подтверждённым regime change без проверки альтернатив.
28. Gradual drift не обязан моделироваться как последовательность истинных скачков.
29. Temporal aliasing не исправляется статистическим change-point detector.
30. Clock drift и sensor latency не интерпретируются как смена физического режима без аудита.
31. Statistical change не означает causal mechanism change.
32. Statistical change не означает semantic event boundary.
33. Semantic event boundary может существовать без statistical change.
34. Изменение sampling schedule регистрируется отдельно.
35. Correlated sensor channels не считаются независимыми без evidence.
36. Разные каналы одной физической величины не дублируют независимые свидетельства автоматически.
37. Measurement uncertainty переносится вместе с результатом.
38. Неполная provenance chain сохраняется как gap, не реконструируется догадкой.
39. Model inadequacy может быть результатом, а не ошибкой, которую следует скрыть.
40. Неизвестный механизм не превращается в «нет изменения».
41. MAP run length не заменяет полный posterior.
42. Posterior entropy не заменяет uncertainty vector.
43. Predictive log evidence сохраняется на каждом шаге.
44. State replay использует ту же observation sequence, model version и hazard version.
45. Out-of-order observation не вставляется в историю без новой версии replay.
46. Отрицательные и неоднозначные результаты сохраняются.
47. Detection candidate не повышается в verified fact автоматически.
48. Active World Model не меняется без governance handoff.
49. Внешнее действие не разрешается результатом AL-176.
50. Внутренние computational workers не образуют независимые когнитивные идентичности.
51. AL-176 является функцией единого IThink runtime.
52. Качество detection оценивается вместе с false alarms и detection delay.
53. Threshold policy включает временной и ресурсный контекст.
54. Остановка анализа не стирает хвост posterior uncertainty.
55. Все output records имеют schema version.
56. Изменение likelihood требует отдельного versioned assessment.
57. Изменение hazard требует отдельного versioned assessment.
58. Недостающие calibration data помечаются явно.
59. Reference implementation не считается multivariate или robust heavy-tailed implementation.
60. Ни один результат AL-176 не является доказательством сознания или AGI.

## 17. Запланированные эксперименты

### 17.1. Базовые статистические тесты

- **EXP-176-01:** стабильный Gaussian stream без смены среднего; измерить распределение false candidate posterior.
- **EXP-176-02:** один abrupt mean shift; оценить posterior run-length response.
- **EXP-176-03:** два повторных mean shift; проверить восстановление и повторное начало сегмента.
- **EXP-176-04:** изменение дисперсии без изменения среднего; подтвердить ограничения текущего mean-only likelihood.
- **EXP-176-05:** изменение частоты Poisson events; отдельная likelihood model.
- **EXP-176-06:** изменение binary event rate; Bernoulli-Beta segment model.
- **EXP-176-07:** variable hazard и geometric hazard сравнение.
- **EXP-176-08:** hazard sensitivity и prior duration misspecification.
- **EXP-176-09:** posterior normalization на длинных потоках.
- **EXP-176-10:** numerical stability для log likelihood большого диапазона.

### 17.2. Выбросы, шум и загрязнение

- **EXP-176-11:** один экстремальный outlier без persistent shift.
- **EXP-176-12:** серия outliers с разной плотностью.
- **EXP-176-13:** heavy-tailed inlier distribution.
- **EXP-176-14:** dynamic Huber contamination.
- **EXP-176-15:** постепенный linear drift без скачка.
- **EXP-176-16:** variance inflation / heteroscedasticity.
- **EXP-176-17:** correlated residuals внутри сегмента.
- **EXP-176-18:** missing blocks и irregular sampling.
- **EXP-176-19:** clipping, censoring и sensor saturation.
- **EXP-176-20:** изменение sensor calibration без изменения физического процесса.

### 17.3. Многомерные и архитектурные тесты

- **EXP-176-21:** sparse mean shift только в одном из p каналов.
- **EXP-176-22:** covariance shift без независимого изменения marginal means.
- **EXP-176-23:** общий cause вызывает согласованный сдвиг нескольких датчиков.
- **EXP-176-24:** один датчик меняется, остальные остаются стабильными.
- **EXP-176-25:** временная агрегация скрывает краткий regime change.
- **EXP-176-26:** aliased signal; показать, что точка перехода неидентифицируема.
- **EXP-176-27:** сравнение statistical boundary и semantic event boundary.
- **EXP-176-28:** prediction error driven vs uncertainty driven boundary; не объединять два сигнала.
- **EXP-176-29:** online multiple testing с FDR control после candidate generation.
- **EXP-176-30:** cross-channel dependency and provenance; запрет двойного учёта общего первоисточника.

### 17.4. Производительность и перенос

- **EXP-176-31:** CPU memory/time scaling для unpruned O(T²) reference.
- **EXP-176-32:** truncation и tail-mass controlled pruning; сравнение с полным posterior.
- **EXP-176-33:** checkpoint/resume и deterministic replay.
- **EXP-176-34:** независимая реализация рекурсии на другом языке.
- **EXP-176-35:** cross-compiler/device conformance и детерминированность.

## 18. Метрики и критерии оценки

Обязательные:
- negative log predictive density;
- posterior normalization error;
- boundary probability calibration;
- run-length posterior log score;
- detection delay;
- false alarm rate per observation/time;
- false discovery rate при множественном объявлении;
- missed change rate;
- precision/recall/F1 на заранее определённой tolerance policy;
- mean absolute boundary localization error;
- credible interval coverage for change location;
- posterior mass lost by pruning;
- CPU time per update;
- peak memory;
- replay equivalence error;
- sensitivity to hazard misspecification;
- sensitivity to likelihood misspecification;
- outlier-induced false candidate rate;
- robustness under missingness and irregular sampling.

Каждая метрика публикуется с:
- размером потока;
- количеством и силой настоящих изменений;
- hazard;
- likelihood;
- signal-to-noise ratio;
- missingness/contamination profile;
- threshold policy;
- confidence interval or uncertainty estimate, если метрика статистическая;
- scope и version.

Нельзя сравнивать detector только по F1. Нельзя объявлять алгоритм лучшим при сокращении detection delay, если false alarm rate вырос сверх заданного бюджета.

## 19. Критерии приёмки reference implementation

В C++20 fixture реализованы:
1. Normal-Normal update для unknown mean при known observation variance.
2. Predictive likelihood для каждого run length.
3. Separate reset predictive likelihood нового сегмента.
4. Growth transition с собственным sufficient statistics.
5. Reset transition с исходным segment prior.
6. Log-domain normalization.
7. Full run-length posterior без pruning.
8. MAP run length.
9. Recent-change posterior.
10. Posterior entropy и predictive log evidence.
11. Валидация hazard.
12. Валидация finite observations и model variance.
13. Проверка сохранения состояния при invalid observation.
14. Synthetic stable/shifted stream tests.

Локальная сборка GCC C++20 с флагами -Wall -Wextra -Wpedantic -Wconversion -Wsign-conversion выполнена без предупреждений. Все 10 встроенных проверок прошли.

Это подтверждает только эталонную реализацию одномерного Gaussian mean-change BOCPD на синтетических данных. Это не подтверждает production use, multivariate detection, calibrated false alarm guarantees или применимость модели к физическому оборудованию.

## 20. Научные источники

1. **Adams, R. P. & MacKay, D. J. C. (2007).** *Bayesian Online Changepoint Detection*. arXiv:0710.3742. https://arxiv.org/abs/0710.3742. Исходная online run-length filtering formulation; hazard, predictive likelihood and message-passing recursion. Авторы подчёркивают зависимость подхода от выбранного segment model.
2. **Pishchagina, L., Romano, G., Fearnhead, P., Runge, V. & Rigaill, G. (2025; journal issue 2026).** *Online multivariate changepoint detection: leveraging links with computational geometry*. Journal of the Royal Statistical Society Series B: Statistical Methodology, 88(1), 171–194. Published online 6 August 2025. https://doi.org/10.1093/jrsssb/qkaf046. Online likelihood-ratio method for multivariate streams, exact sparse low-dimensional solutions and an approximate high-dimensional procedure; complexity and applicability depend on p and model assumptions.
3. **Xu, R. et al. (2025).** *Change-point detection with deep learning: A review*. Frontiers of Engineering Management, 12, 154–176. Published 24 January 2025. https://doi.org/10.1007/s42524-025-4109-z. Обзор supervised/unsupervised deep-learning CPD, datasets, evaluation and challenges in interpretability/generalization.
4. **Cui, X.-L., Ren, H., Wang, Z. & Zou, C. (2025).** *Online Multiple Changepoint Detection With False Discovery Rate Control*. IEEE Transactions on Information Theory, 71(11), 8697–8722. Published 16 September 2025. https://doi.org/10.1109/TIT.2025.3610613. Online multiple testing and data fission for post-detection uncertainty quantification; finite-sample false discovery rate control under the stated assumptions.
5. **Tang, E. Y. N., Chen, Y., Li, M. & Yu, Y. (2026).** *Online change point detection under heavy-tailedness and contamination*. arXiv:2606.09737, version 2 submitted 13 December 2026. https://arxiv.org/abs/2606.09737. Preprint on robust mean change detection under dynamic Huber contamination and heavy-tailed inlier distributions. Status: preprint; no independent replication by IThink claimed.
6. **Nguyen, T. T., Etzel, J. A., Bezdek, M. A. & Zacks, J. M. (2026).** *Multiple event segmentation mechanisms in the human brain*. eLife, 14, RP107955. Published 7 July 2026. https://doi.org/10.7554/eLife.107955. Experimental and computational study of error-driven and uncertainty-driven event boundaries with partially distinct neural dynamics. It is not a statistical change-point algorithm and does not establish a direct neural-program mapping.

## 21. История изменений

- **1.0 — 2026-12-16:** создана отдельная online statistical change-point specification; проверены границы AL-130/146/149/150/164/166; добавлены Bayesian run-length recursion, hazard, predictive likelihood, reset/growth transition, uncertainty output, failure/recovery, 60 invariants and 35 planned experiments; добавлена C++20 univariate Gaussian reference implementation with 10 internal tests. Implementation remains reference-grade and non-production.


## 22. GitHub Actions verification

Исправный C++ target включён в root CMake и проверен удалённым workflow:
- Run #1060: https://github.com/creator-m1r/IThink/actions/runs/49824265113
- Commit: e7a6a839061c15727d77b3e518396885913da0b1.
- Structural documentation validation: success.
- CMake configuration: success.
- C++ build: success; лог содержит сборку al176_online_changepoint и Built target al176_online_changepoint.
- CTest: 4/4 targets passed, включая al176_online_changepoint.
- Machine-readable validation report uploaded successfully.
- Workflow conclusion: success.

Сама AL-176 executable сохраняет 10 встроенных проверок. CTest показывает успешное завершение четвёртой цели; run не предоставляет отдельный отчёт по каждому встроенному assertion, поэтому 10/10 подтверждается локальным запуском executable, а CI дополнительно подтверждает сборку и успешный exit code этого target.

После фиксации научного каталога, runtime map и integration audit:
- Run #1066: https://github.com/creator-m1r/IThink/actions/runs/49825022154
- Commit: bf9b3ee729d9114071df223bb0cc64374f87503a.
- Documentation structural validation, C++ configuration/build/integration fixture and artifact upload: success.
- Workflow conclusion: success.

Таким образом, reference implementation и включение в C++ suite подтверждены CI. Это не является независимой научной репликацией, физической калибровкой, production deployment или подтверждением семантической/причинной интерпретации change point.

