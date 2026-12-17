# 138. Neurobiology-derived algorithms VI (2026-12-17)

**Статус:** L1 research specification.  
**Источник:** locus coeruleus–norepinephrine (LC–NE) arousal and neural gain, basal ganglia gating of prefrontal working memory, hierarchical predictive coding in language comprehension.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Связь:** расширяет arousal/precision, working memory control и linguistic prediction.

---

## AL-NEW-18. LC–NE модуляляция arousal и neural gain

**Научная основа:** Locus coeruleus — основной источник норадреналина. Phasic и tonic LC-активность связаны с pupil size и глобальным arousal. NE модулирует neural gain: усиливает салиентные / приоритетные сигналы и подавляет низкоприоритетные (adaptive gain theory).

**Вход**  
- Текущий уровень tonic arousal  
- Phasic events (unexpected, salient, task-relevant)  
- Карта приоритетов / saliency текущих представлений  
- Pupil / arousal proxy (если доступен)  

**Цель**  
Динамически настраивать глобальный и локальный gain обработки: при оптимальном arousal — высокая селективность; при слишком низком/высоком — деградация performance (Yerkes–Dodson-подобная кривая).

**Действия**  
1. Отслеживать tonic LC-уровень (baseline arousal).  
2. При phasic event (novelty, error, reward, threat) генерировать phasic NE-burst.  
3. Модулировать neural gain: увеличить влияние высокоприоритетных / салиентных каналов, снизить влияние низкоприоритетных.  
4. Связать phasic ответы с task utility (adaptive gain): усиливать обработку, когда ожидаемая выгода от внимания высока.  
5. Использовать pupil (или аналог) как online-индикатор текущего LC-состояния.  
6. При хронически высоком tonic arousal — снизить чувствительность к новым phasic events; при слишком низком — повысить explorative gain.  

**Выход**  
- Текущий tonic arousal level  
- Phasic gain-modulation signal  
- Обновлённые priority weights по каналам / представлениям  
- Индикатор «оптимальности» arousal для текущей задачи  

**Проверка**  
- Phasic events коррелируют с временным увеличением selectivity?  
- При экстремальных tonic уровнях performance падает?  
- Приоритетные сигналы действительно усиливаются относительно distractors?  

**Возврат**  
Если arousal выходит из рабочего диапазона → инициировать regulatory actions (отдых, изменение task demand, metacognitive downregulation).

---

## AL-NEW-19. Гейтинг рабочей памяти базальными ганглиями (PFC update / output gating)

**Научная основа:** Basal ganglia обеспечивают dynamic gating для prefrontal working memory: Go-сигналы разрешают обновление (update) или вывод (output) содержимого PFC; NoGo защищает текущее содержимое. Dopamine модулирует устойчивость up/down состояний стриатума и «запирает» gate.

**Вход**  
- Текущее содержимое PFC working memory buffers  
- Кандидат на обновление (новый item / context)  
- Сигнал о необходимости output (использование содержимого для действия)  
- Dopamine / RPE-модулирующие сигналы  

**Цель**  
Контролировать, когда содержимое WM обновляется, когда оно защищается от вмешательства и когда оно используется для управления действием — без гомункулуса.

**Действия**  
1. Поддерживать параллельные PFC-буферы (разные strips / loops).  
2. При Go (direct pathway) — разрешить update: записать новый item в соответствующий буфер (или output-gate: выпустить содержимое для action selection).  
3. При NoGo (indirect pathway) — защитить текущее содержимое от перезаписи.  
4. Dopamine в стриатуме модулирует устойчивость up/down состояний: высокий DA «запирает» выбранный gate.  
5. Обучать, когда гейтить, через trial-and-error (RPE-driven learning of gating policies).  
6. Разделять input-gating (обновление) и output-gating (использование для действия).  

**Выход**  
- Обновлённое (или защищённое) содержимое WM  
- Сигнал output-gated contents для action selection  
- Состояние gate (open / locked) по буферам  

**Проверка**  
- Релевантная информация обновляется, а иррелевантная защищается?  
- Output-gating выбирает правильный subset для текущего действия?  
- При нарушении DA-модуляции gate становится нестабильным или ригидным?  

**Возврат**  
Если gating policy систематически ошибается (пропуск нужных updates / проникновение distractors) → увеличить exploration gating, пересмотреть saliency computation или эскалировать на metacognitive уровень.

---

## AL-NEW-20. Иерархическое предиктивное кодирование языка

**Научная основа:** Во время восприятия речи мозг одновременно предсказывает на нескольких уровнях (phoneme, lexical, syntactic, semantic) и на разных временных масштабах. Высокоуровневые предсказания информируют низкоуровневые (hierarchical predictive processing). Frontoparietal области — более длинные и контекстные прогнозы; temporal — более короткие и поверхностные.

**Вход**  
- Текущий речевой / языковой поток (phonemes → words → phrases)  
- Иерархия языковых generative models (phonemic, lexical, syntactic, semantic)  
- Контекст (предыдущие слова, дискурс)  

**Цель**  
Непрерывно генерировать и обновлять предсказания на всех уровнях языковой иерархии, минимизируя prediction error и используя top-down constraints.

**Действия**  
1. На каждом уровне вычислить предсказание следующего элемента (phoneme / word / syntactic category / semantic continuation).  
2. Сравнить с фактическим входом → prediction error (surprisal) на каждом уровне.  
3. Высокоуровневые предсказания (семантика, синтаксис) модулируют низкоуровневые (phoneme predictions informed by lexical context).  
4. Разные уровни работают на разных timescales: низкие — сотни мс, высокие — секунды и дольше.  
5. Обновлять generative models на основе ошибок (learning).  
6. При высокой неопределённости на высоком уровне — увеличивать exploratory sampling / reanalysis.  

**Выход**  
- Иерархия текущих предсказаний и surprisal  
- Обновлённые языковые модели  
- Сигнал о необходимости reanalysis / garden-path recovery  

**Проверка**  
- Surprisal на разных уровнях коррелирует с нейронными ответами соответствующих областей?  
- Иерархическая модель (с top-down) лучше объясняет данные, чем плоская?  
- Длинные контекстные предсказания локализованы выше по иерархии?  

**Возврат**  
Если residual surprisal остаётся высоким на нескольких уровнях → инициировать re-parsing, запросить уточнение или снизить confidence в текущей интерпретации.

---

## Примечания по интеграции

- AL-NEW-18 связывает arousal с precision/gain control (AL-NEW-01, AL-NEW-12).  
- AL-NEW-19 уточняет механизм контроля WM (AL-NEW-04) через BG–PFC loops.  
- AL-NEW-20 специализирует predictive coding (AL-NEW-01) для языковой иерархии.

Все алгоритмы — L1-спецификации.
