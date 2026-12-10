# Карта модулей AGI-runtime (IThink Unified Brain)

**Версия:** 0.2  
**Дата обновления:** 2026-12-10  
**Статус:** спецификация переноса  
**Связь:** `00BA` · рецепты `07`–`26` · такт `15`

---

## 1. Назначение

Каркас runtime: бумага (L0) → помощник (L1) → автономия (L3) → мультиагент (L4), **без ломки контракта алгоритмов**.

---

## 2. Принципы

1. Единица времени — **такт** (`15`).  
2. Глобальная витрина — **Workspace** (`12`).  
3. Легальный выход — **Broadcast**.  
4. Полный след — **Episodic**.  
5. **Hard preferences** не нарушаются молча (`17`).  
6. Действие заземлено **эффектами** (`23`).  
7. Субстрат сменяем.

---

## 3. Модули

### Core loop
Ticker `15` · GoalStack `18` · Workspace/Attention `12``16``09` · Router/ActionSelector `13` · Broadcast `04`

### Inference
Sense/Parse `01``21` · SituationModel/Events `26` · Model/Alt `07` · PredictiveLoop `11` · Verify · Decide `04`

### Value & exploration
Preferences `17` · Curiosity `22` · DualControl MB/MF `25` · ConflictControl `24`

### Social
OtherModels `19` · Language `21`

### Memory & meta
Episodic/Structured `14` · SelfModel/Meta `20` · Policy

### Adapters
HumanPaper · Tools · MultiAgentBus

---

## 4. Шина (кратко)

```text
Sense → Event/Situation update → Attention → Workspace
  → Router → Processor → ActionSelector (MB/MF arbitrate)
  → Act (grounded effects) → Compare/Error
  → Conflict? → Control
  → Broadcast → Episodic + Policy + maybe Structured
  → Meta → next tick
```

---

## 5. Инварианты (расширенные)

1. Episode на каждый такт.  
2. Predict до outcome (или ретро-метка).  
3. Alternatives для сильных гипотез.  
4. Capacity-bounded workspace.  
5. Hard P + audit.  
6. Confidence от evidence.  
7. Other-beliefs ≠ world.  
8. Meta stop/handoff.  
9. **Expected effects** у автономного Act.  
10. **Open conflicts** объявляются в Broadcast.  
11. **control_mode** MB/MF/hybrid явен.  
12. Ситуация/event_id текущие.

---

## 6. Уровни L0–L4

Как в v0.1: от бумажного такта до мультиагента.  
Документация рецептов поддерживает L0–L1 сейчас; L2+ — по этой карте.

---

## 7. Главная формула

**Событие держит контекст.  
Такт двигает агента.  
MB/MF делят скорость и гибкость.  
Контракт один — среда исполнения разная.**
