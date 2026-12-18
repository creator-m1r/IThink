# 136. Neurobiology-derived algorithms IV (2026-12-17)

**Статус:** L1 research specification.  
**Источник:** thalamic reticular nucleus gating of attention, Default Mode Network dynamics at cognitive transitions, amygdala emotional tagging of memory consolidation.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Связь:** расширяет attention/selection, context representation, memory modulation.

---

## AL-NEW-12. Таламический гейтинг внимания через reticular nucleus

**Научная основа:** Thalamic reticular nucleus (TRN / RE) как ключевой сайт attentional control. Top-down входы на RE эффективно регулируют gain таламических relay-нейронов; PFC взаимодействует с sensory thalamus через TRN для выбора релевантной модальности/локации и подавления дистракторов.

**Вход**  
- Bottom-up сенсорные сигналы (разных модальностей / локаций)  
- Top-down attentional signals (от PFC / task sets)  
- Текущее состояние TRN и thalamocortical (TC) популяций  

**Цель**  
Выбрать релевантные сенсорные каналы, усилить их передачу в кору и подавить дистракторы на уровне таламуса до того, как информация широко распространится.

**Действия**  
1. Принять top-down bias на соответствующие субпопуляции TRN (например, visual vs auditory TRN).  
2. TRN оказывает feedforward inhibition на TC-нейроны: повысить inhibition на нерелевантных каналах → снизить их gain.  
3. На релевантных каналах снизить TRN-inhibition → повысить gain и улучшить readout в коре.  
4. Различать top-down vs bottom-up модулялы по геометрии активности (отсутствие excitatory connectivity между TC облегчает разделение).  
5. При смене attentional set быстро перенастроить паттерн TRN-inhibition.  
6. Поддерживать возможность burst-режима (при низкой активности) как «wake-up call» для салиентных неожиданных стимулов.  

**Выход**  
- Модулированные TC-выходы (selected channels amplified, distractors suppressed)  
- Текущая карта attentional gain по модальностям/локациям  
- Сигнал о разделении top-down / bottom-up  

**Проверка**  
- Релевантный канал действительно имеет более высокий gain?  
- Дистракторы подавлены на таламическом уровне?  
- Смена attentional set приводит к быстрому переключению паттерна TRN?  

**Возврат**  
Если top-down сигналы конфликтуют или TRN-контроль недостаточен → эскалация конфликта на кортикальный уровень (conflict monitoring) или запрос на усиление task set.

---

## AL-NEW-13. Переключение DMN / task-positive сетей и представление контекста на переходах

**Научная основа:** Default Mode Network (DMN) активна при внутренне ориентированной обработке и при крупных когнитивных переходах (task switches, restarts after rest). DMN кодирует scene/episode/context; активность на switches зависит от иерархической структуры task-set (chunk boundaries).

**Вход**  
- Текущий task set / goal hierarchy  
- Сигнал о необходимости перехода (switch, rest, restart)  
- История instruction order / chunk structure задач  
- Состояние DMN и task-positive сетей  

**Цель**  
На крупных когнитивных переходах активировать контекстное представление (scene/episode/task-chunk), обновить привязку к текущему контексту и подготовить систему к новому режиму работы.

**Действия**  
1. Обнаружить transition event (task switch, rest onset, restart after rest, chunk boundary).  
2. Повысить активность Core DMN; представить текущий context / scene / higher-order task grouping.  
3. Использовать иерархическое представление: individual tasks → domains → instruction-order chunks.  
4. На границах высокоуровневых chunks давать максимальную DMN-активацию (re-reference to broader context).  
5. После перехода снизить DMN и восстановить task-positive сеть для focused execution.  
6. Сохранять возможность конкурентных отношений между internally-oriented и externally-oriented сетями (thalamic control может участвовать в выборе).  

**Выход**  
- Активированное контекстное представление (chunk / scene / episode)  
- Сигнал готовности к новому task set  
- Обновлённая привязка текущего действия к иерархии целей  

**Проверка**  
- DMN действительно повышается именно на крупных переходах, а не на каждом мелком switch?  
- Представление отражает instruction-order structure?  
- После перехода task-positive сеть успешно берёт контроль?  

**Возврат**  
Если context representation нестабильна или switch cost остаётся высоким → увеличить время на transition, явно восстановить task-set cues или снизить сложность текущей иерархии.

---

## AL-NEW-14. Эмоциональное тегирование памяти через амигдалу

**Научная основа:** Emotional tagging — активация амигдалы при эмоционально значимых событиях модулирует консолидацию в других структурах (гиппокамп, кора, стриатум). Noradrenergic (arousal) и dopaminergic (motivation) пути; эффект зависит от интенсивности, timing и возможности coping.

**Вход**  
- Текущий эпизод / событие  
- Сигнал эмоциональной значимости / arousal / valence  
- Состояние амигдалы и её проекций  
- Временное окно относительно события (предшествующие и последующие элементы)  

**Цель**  
Пометить эмоционально значимый опыт так, чтобы его консолидация в других областях была усилена (или, при определённых условиях, ослаблена), включая соседние по времени нейтральные элементы.

**Действия**  
1. Обнаружить эмоционально ароusal-событие (или prediction error высокой значимости).  
2. Активировать амигдалу; запустить noradrenergic (и при необходимости dopaminergic) модуляцию.  
3. «Тегировать» синапсы недавно активированных нейронов в гиппокампе / коре (synaptic tag-and-capture-подобная логика).  
4. Распространить модуляцию на события в ограниченном временном окне до и после (carry-over).  
5. Учитывать интенсивность и coping: умеренный arousal усиливает, чрезмерный или неконтролируемый может нарушать консолидацию.  
6. Во время последующего сна / offline-replay приоритезировать тегированные эпизоды (связь с AL-NEW-02 и AL-NEW-10).  

**Выход**  
- Набор эмоционально тегированных эпизодов / элементов  
- Оценка силы тега (arousal × significance × timing)  
- Модулированный приоритет консолидации  

**Проверка**  
- Тегированные элементы действительно показывают усиленную последующую память?  
- Нейтральные элементы в temporal window получают boost?  
- При чрезмерном arousal эффект не инвертируется в impairment?  

**Возврат**  
Если тег слишком сильный и вызывает генерализацию страха / over-consolidation → активировать extinction / regulation circuits (mPFC–amygdala) или metacognitive downregulation.

---

## Примечания по интеграции

- AL-NEW-12 уточняет low-level attentional selection и связывает с precision / gain control.  
- AL-NEW-13 даёт механизм context re-anchoring на переходах и иерархии task sets.  
- AL-NEW-14 расширяет memory tagging (вместе с SPW-R и synaptic homeostasis) эмоциональным измерением.

Все алгоритмы — L1-спецификации.
