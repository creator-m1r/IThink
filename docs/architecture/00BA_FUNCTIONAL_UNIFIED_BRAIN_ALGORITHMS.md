# Функциональные алгоритмы единого мозга

**Версия:** 0.2  
**Статус:** исследовательская спецификация  
**Дата обновления:** 2026-12-10  
**Связь:** практические рецепты `docs/human-thought-algorithms/11`–`16`

---

## 1. Главный принцип

Не копируем нейроны и биохимию.  
Описываем **функциональные алгоритмы** по внешним и системным признакам → исполняем на бумаге → переносим контракт на ЭВМ.

**Формула:** признаки познания → алгоритм → бумага → проверка → ЭВМ / AGI-runtime.

---

## 2. Три уровня (не смешивать)

| Уровень | Роль |
|---------|------|
| Биологический | источник гипотез |
| Функциональный | объект спецификации |
| Операционный (IThink) | исполнимые шаги и логи |

---

## 3. Научные опоры (зёрна)

1. **Predictive processing** → Predict / Error / Update  
2. **Global workspace** → Select / Broadcast / Inhibit  
3. **Cognitive architectures** → модули, цикл, память  
4. **BG-inspired selection** → Go/NoGo, RPE-функционал, explore–exploit  
5. **Complementary Learning Systems** → episodic fast / structured slow  
6. **Attention as selection** → усиление / подавление / switch  
7. **Comparative cognition** → лимиты WM/attention substrate-independent  
8. **Active inference (функционально)** → действие как проверка и приближение предпочтительного

Детали якорей: `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`

---

## 4. Ядро алгоритмов → рецепты

| Алгоритм | Рецепт |
|----------|--------|
| Predictive Loop | `11_PREDICTIVE_LOOP.md` |
| Workspace Broadcast | `12_WORKSPACE_BROADCAST.md` |
| Modular routing + action selection | `13_MODULAR_ROUTING_AND_ACTION_SELECTION.md` |
| Complementary memory + learning | `14_COMPLEMENTARY_MEMORY_AND_LEARNING.md` |
| **Unified cognitive cycle (такт)** | `15_UNIFIED_COGNITIVE_CYCLE.md` |
| Attention as selection | `16_ATTENTION_AS_SELECTION.md` |
| Alternatives / counterexamples | `07_...` |
| WM load | `09_...` |
| Primitives | `10_...` |

---

## 5. Центральная формула такта

```text
Goal → Sense → Workspace → Route → Predict → Process → Act → Error → Broadcast → Learn → Meta
```

См. полный разбор в `15_UNIFIED_COGNITIVE_CYCLE.md`.

---

## 6. Правила переноса на ЭВМ

1. Операционный контракт (входы/выходы/инварианты) первичен.  
2. Бумага — первый исполнитель.  
3. Код реализует тот же контракт, без молчаливых решений.  
4. Трассируемость такта (episode log).  
5. Субстрат не священен.

---

## 7. AGI-направление

IThink не заявляет «уже AGI».  
IThink задаёт метод: **общий интеллект из проверяемых переносимых алгоритмов агентности**.

Следующие инженерные шаги: реализация runtime по `15`, испытания тактов на золотых примерах, накопление structured rules из эпизодов.

---

## 8. Осторожность

Научные теории — опоры, не догма.  
Полезность процедуры поднимать испытаниями (B/A).  
«Мозг = flowchart» держать на уровне ориентира (D/C).
