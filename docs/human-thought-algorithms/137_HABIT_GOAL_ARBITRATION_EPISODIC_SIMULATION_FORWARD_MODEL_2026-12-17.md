# 137. Neurobiology-derived algorithms V (2026-12-17)

**Статус:** L1 research specification.  
**Источник:** cortico-striatal habit vs goal-directed arbitration, constructive episodic simulation / compositional hippocampal maps, cerebellar forward models and efference copy.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Связь:** расширяет action selection, planning, motor control и memory-based imagination.

---

## AL-NEW-15. Арбитраж goal-directed vs habit систем (DMS / DLS)

**Научная основа:** Дорсомедиальный стриатум (DMS) — goal-directed / model-based обучение на RPE и outcome representations (PFC → DMS). Дорсолатеральный стриатум (DLS) — habit / stimulus–response обучение на salience signals (premotor → DLS). Арбитраж по relative reliability предсказаний.

**Вход**  
- Текущие stimulus / state  
- Outcome representations (PFC)  
- Premotor / action representations  
- Недавние prediction errors обеих систем (RPE для DMS, state/reward reliability для DLS)  

**Цель**  
Динамически взвешивать вклад гибкой goal-directed системы и быстрой habitual системы в выбор действия, отдавая предпочтение более надёжной в текущем контексте.

**Действия**  
1. DMS обновляет ассоциации state–outcome / action–outcome на основе RPE.  
2. DLS обновляет stimulus–response ассоциации на основе salience / recency of reward.  
3. Отслеживать reliability каждой системы (скользящее среднее |prediction error|).  
4. Вычислить вес: \(w_{goal} \propto \text{reliability}_{DMS}\), \(w_{habit} \propto \text{reliability}_{DLS}\).  
5. Скомбинировать action values: \(V = w_{goal} V_{DMS} + w_{habit} V_{DLS}\).  
6. При devaluation / contingency change — если DMS reliability высока, поведение должно перестроиться; если доминирует DLS — поведение остаётся резистентным (habit).  

**Выход**  
- Взвешенные action values  
- Текущие веса goal vs habit  
- Выбранное действие  
- Флаг: goal-directed / habitual dominance  

**Проверка**  
- После devaluation goal-directed система снижает ценность?  
- При высокой overtraining DLS доминирует и поведение становится нечувствительным к devaluation?  
- При ухудшении PFC outcome representation goal-directed вклад падает?  

**Возврат**  
Если обе системы имеют низкую reliability → увеличить exploration, запросить дополнительные данные или переключиться на explicit deliberation.

---

## AL-NEW-16. Конструктивная эпизодическая симуляция (compositional future thinking)

**Научная основа:** Гиппокамп поддерживает не только воспроизведение прошлого, но и конструирование возможных будущих / контрфактических сценариев путём композиции примитивов (building blocks). Replay участвует в построении и консолидации compositional memories, позволяя обобщать политики на новые комбинации без нового обучения.

**Вход**  
- Набор примитивов / building blocks (места, объекты, отношения, действия, награды)  
- Цель симуляции (будущее событие, контрфакт, план)  
- Текущие hippocampal / cortical representations  

**Цель**  
Сконструировать связный возможный сценарий (или несколько) из существующих элементов памяти, оценить его и использовать для планирования / принятия решений.

**Действия**  
1. Извлечь релевантные primitives из кортикальных и гиппокампальных запасов.  
2. Композиционно связать их в новое state-space / episode (binding в hippocampal conjunctions).  
3. Использовать offline replay для укрепления новой композиции и вывода implied actions / policies.  
4. Оценить симулированный сценарий (value, feasibility, novelty, risk).  
5. При необходимости итерировать: генерировать альтернативы, сравнивать, уточнять.  
6. Закодировать удачную симуляцию как новый compositional memory, доступный для будущего retrieval.  

**Выход**  
- Сконструированный сценарий (последовательность состояний / действий)  
- Оценка ценности / вероятности / риска  
- Обновлённые compositional memories  
- Рекомендуемая политика, выведенная из симуляции  

**Проверка**  
- Симуляция использует реальные primitives, а не галлюцинирует несуществующие элементы?  
- Новые композиции позволяют действовать в новых комбинациях без дополнительного обучения?  
- Replay действительно усиливает remote fields / новые conjunctions?  

**Возврат**  
Если симуляция нестабильна или primitives недостаточны → запросить дополнительные эпизодические данные, упростить цель симуляции или перейти к model-free политике.

---

## AL-NEW-17. Мозжечковая forward-модель и efference copy (предиктивный моторный контроль)

**Научная основа:** Мозжечок как locus internal forward models и/или associative feedforward control policies. Efference copy моторной команды используется для предсказания сенсорных последствий; сравнение с реальной feedback даёт sensory prediction error для быстрой коррекции и обучения.

**Вход**  
- Моторная команда (efference copy)  
- Текущая оценка состояния эффектора  
- Сенсорная feedback (с задержкой)  
- Цель движения  

**Цель**  
Предсказывать сенсорные последствия собственных действий, компенсировать задержку feedback, обеспечивать быстрые online-коррекции и поддерживать sense of agency.

**Действия**  
1. При генерации моторной команды сформировать efference copy.  
2. Forward model (cerebellar circuit) предсказывает ожидаемые сенсорные последствия.  
3. Сравнить предсказание с фактической (задержанной) sensory feedback → sensory prediction error.  
4. Использовать ошибку для:  
   - быстрой online-коррекции текущего движения;  
   - обновления параметров forward model / feedforward policy;  
   - сенсорной аттенюации ожидаемых последствий (self-generated stimuli).  
5. При систематическом mismatch — сигнал нарушения agency или необходимости переобучения.  
6. Поддерживать возможность как explicit state prediction, так и model-free associative mapping sensorimotor context → corrective command.  

**Выход**  
- Предсказанное сенсорное состояние  
- Sensory prediction error  
- Корректирующий моторный сигнал  
- Сигнал agency (match / mismatch)  

**Проверка**  
- Предсказание опережает и компенсирует задержку feedback?  
- Self-generated stimuli аттенюируются относительно внешних?  
- После адаптации prediction error уменьшается?  

**Возврат**  
Если prediction error остаётся высоким и коррекции не улучшают результат → снизить скорость/амплитуду движения, перейти на более feedback-dependent контроль или инициировать явное переобучение модели.

---

## Примечания по интеграции

- AL-NEW-15 уточняет dual-system action selection и связывается с AL-NEW-03 (RPE) и AL-NEW-08 (control).  
- AL-NEW-16 расширяет hippocampal constructive functions и связывается с path integration (AL-NEW-09) и ToM (AL-NEW-11).  
- AL-NEW-17 даёт низкоуровневый предиктивный контур моторного контроля и agency, дополняя higher-level predictive coding.

Все алгоритмы — L1-спецификации.
