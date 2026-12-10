# 28. Схемы и скрипты

**Версия:** 0.1  
**Статус:** рабочий рецепт (слой «единый мозг»)  
**Дата:** 2026-12-10  
**Основание:**  
- schema theory (Bartlett → современная когнитивная психология): сжатые структуры знания, ожидающие слоты;  
- scripts (Schank & Abelson): стереотипные последовательности событий (ресторан и т.п.);  
- event schemas + situation model (`26`);  
- CLS (`14`): скрипты живут в **structured** памяти, наполняются из эпизодов;  
- predictive processing: схема = prior для слотов и следующего шага;  
- для AGI: переиспользуемые пакеты ожидания, не жёсткие if-else без error.

---

## 1. Назначение

Без схем каждый такт строится с нуля.  
Со схемами агент:

1. быстро заполняет ожидаемые слоты;  
2. замечает **аномалию** (незаполненный/ломающий слот);  
3. запускает script-option — цепочку типичных действий;  
4. учит новые схемы медленно из серии событий.

Схема ≠ истина. Схема = **сильный prior**, обязанный проходить Predictive Loop.

---

## 2. Карточка схемы

| Поле | Смысл |
|------|--------|
| ID / имя | `causal_claim_from_before_after` |
| Тип | object / event / social / process / text-genre |
| Слоты | обязательные и опциональные |
| Defaults | обычные заполнения |
| Next-step priors | что обычно дальше |
| Anomaly tests | что ломает схему |
| Source episodes | из каких эпизодов выросла |
| Confidence | low/med/high |
| Version | vN |

### Пример (IThink-текст про причинность)

Слоты: intervention, time_order, outcome_metric, claimed_mechanism, controls, alternative_causes.  
Anomaly: есть claim_mechanism без controls → epistemic gap.

### Пример script

`script_clarify_causal_claim`:

1. extract timeline;  
2. list alternatives;  
3. seek controls;  
4. Broadcast limits.

Exit: две модели + список недостающих данных.

---

## 3. Пошаговый рецепт использования

### Sc1. Retrieve

По признакам входа (тема, жанр, тип Goal) извлечь 1–3 кандидат-схемы из StructuredMemory.

### Sc2. Bind slots

Заполнить слоты леммами. Пустые обязательные → gaps для Curiosity (`22`).

### Sc3. Predict

Схема генерирует ожидания ситуации и следующего события (`26`, `11`).

### Sc4. Detect anomaly

Факт против default/prior → не «игнорировать», а:

- local patch сцены; или  
- отвергнуть схему; или  
- создать exception-case.

### Sc5. Launch script-option (если уместно)

Option (`18`) = тело скрипта с exit.  
Dual control (`25`): частый успешный script может стать process-habit, но anomaly возвращает к MB.

### Sc6. Learn (медленно)

После серии эпизодов:

- новый script;  
- правка слотов;  
- понижение confidence схемы, если часто врёт.

Не учить схему от **одного** эпизода (`14`).

---

## 4. Опасности схем (антипаттерны)

| Риск | Защита |
|------|--------|
| Подгонка фактов под схему | сначала Observe, потом bind |
| Слепота к аномалии | обязательный Sc4 |
| Ложная уверенность | confidence схемы ≠ confidence вывода |
| Стереотип о людях | ToM-карточка важнее social-script |
| Жёсткий script в новом мире | MB + curiosity |

---

## 5. Перенос на ЭВМ

```text
Schema = {slots, defaults, next_priors, anomaly_tests, confidence}
bind(schema, lemmas) -> filled, gaps
predict(schema, situation) -> expectations
if anomaly: escalate MB / new_event
script = Option derived from schema
structured.integrate(schema) only from multiple episodes
```

---

## 6. Уровни уверенности

| Зерно | Уровень |
|-------|--------|
| Слоты + defaults + anomaly | B |
| Scripts как последовательности | B (Schank-линия функционально) |
| Медленное извлечение из эпизодов | B (CLS) |
| Конкретные нейро-репрезентации схем | C/D |

---

## 7. Главная формула

**Схема ускоряет ожидание.  
Аномалия важнее удобства.  
Скрипт — помощник, не судья истины.**
