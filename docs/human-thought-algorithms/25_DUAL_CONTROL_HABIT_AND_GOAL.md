# 25. Двойной контроль: привычка и целенаправленность

**Версия:** 0.1  
**Статус:** рабочий рецепт (слой «единый мозг»)  
**Дата:** 2026-12-10  
**Основание:**  
- dual-system control: goal-directed (model-based) vs habitual (model-free) — линии Dickinson, Balleine, Daw, Dayan, O’Doherty и др.;  
- внешние признаки: чувствительность к изменению ценности исхода и к изменению причинности действие→эффект;  
- арбитраж систем при неопределённости и давлении времени;  
- comparative: привычные vs гибкие политики у животных в инструментальных задачах;  
- для AGI: только model-based медленно; только model-free хрупко и слепо к изменению целей.

---

## 1. Две политики (функционально)

| Система | Что хранит | Когда хороша | Риск |
|---------|------------|--------------|------|
| **Goal-directed (model-based)** | модель действие→эффект→ценность | мир/цели изменились; цена ошибки высока | медленно, нагрузка на Workspace |
| **Habitual (model-free)** | выученные scores контекст→действие | стабильная среда; повторяемые успехи | игнорирует, что исход больше не ценен / связь сломалась |

Это **не** « rational vs irrational». Это два алгоритма с разными данными.

---

## 2. Внешние тесты (как отличить, какая система ведёт)

Классические функциональные пробы (на бумаге — мысленно/в разборе; на ЭВМ — тесты политики):

1. **Outcome devaluation:** исход больше не нужен / вреден.  
   - Goal-directed: действие падает.  
   - Habit: действие продолжает всплывать в том же контексте.

2. **Contingency degradation:** действие больше не вызывает эффект.  
   - Goal-directed: снижает Act после error заземления (`23`).  
   - Habit: долго продолжает по старому score.

3. **Goal change:** сменился top-of-stack (`18`).  
   - Goal-directed: пересчитывает через модель.  
   - Habit: предлагает старый Act «по привычке контекста».

---

## 3. Структуры данных

### Model-based запись

```text
context → actions → expected_effects → value(P) → choose
```

Требует PredictiveLoop + Action-Effect + Preferences.

### Model-free запись

```text
context_key → action → strength (из истории RPE)
```

Без развёрнутой модели эффектов; обновление по факту награды/ошибки ценности (`17`).

---

## 4. Алгоритм арбитража

### D1. Оценить надежность модели мира

- Высокая (эффекты предсказуемы, error низок) → можно MB.  
- Низкая → либо epistemic action (`22`), либо осторожный MF с low stake.

### D2. Оценить стабильность контекста и stakes

| Условие | Сдвиг арбитража |
|---------|-----------------|
| Высокий P-harm / P-truth | → goal-directed |
| Новый Goal / devaluation | → goal-directed |
| Много успехов MF в том же context_key | → habit допустим |
| Time pressure + low stakes | → habit |
| Conflict signal (`24`) | → goal-directed / Meta |

### D3. Выбрать режим явно

Записать в такт: `control_mode = MB | MF | hybrid`.

Hybrid: habit предлагает кандидата, MB проверяет expected_effects и P.

### D4. Исполнить и пометить

Если сработал MF — всё равно **после** Act сравнить эффект (даже привычка должна оставлять след error, иначе невозможен возврат к MB).

### D5. Обновить обе системы

- MB: patch модели.  
- MF: strength(context, action).  
- При devaluation event — **подавить** MF-силу явно (не ждать тысячи шагов).

---

## 5. Привычки в IThink (полезные)

Примеры *полезных* habits на бумаге/в runtime:

- всегда писать Predict до Act;  
- всегда выделять леммы с источником;  
- при low confidence не ставить high confidence в Broadcast.

Это MF-политики процесса (process habits), согласованные с hard P — их можно усиливать.

Вредные habits: пропускать Alt; додумывать факты; отвечать вместо handoff.

Meta (`20`) + StructuredMemory (`14`) хранят «habitual antipatterns».

---

## 6. Перенос на ЭВМ

```text
MB.choose(state) -> action via model.rollout + P
MF.choose(state) -> action via cached Q/strength
arbitrate(uncertainty, stakes, goal_change, conflict) -> mode
if mode == hybrid: MB.filter(MF.proposals)
on_devaluation(outcome): MF.suppress(actions_leading_to_outcome)
# never skip effect-check entirely
```

---

## 7. Уровни уверенности

| Зерно | Уровень |
|-------|--------|
| Две политики + арбитраж по stakes/uncertainty | B |
| Devaluation / contingency как диагностические признаки | B (эксперим. традиция) |
| Конкретная анатомия dorsomedial/dorsolateral striatum | C/D ориентир |

---

## 8. Главная формула

**Привычка ускоряет стабильное.  
Модель спасает, когда мир или цель изменились.  
Арбитр обязан быть явным — и привычка обязана оставлять след ошибки.**
