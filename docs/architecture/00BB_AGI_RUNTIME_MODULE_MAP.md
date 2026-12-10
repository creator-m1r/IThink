# Карта модулей AGI-runtime (IThink Unified Brain)

**Версия:** 0.1  
**Дата:** 2026-12-10  
**Статус:** спецификация переноса  
**Связь:** `00BA` (теория) · рецепты `07`–`21` · такт `15`

---

## 1. Назначение

Свести функциональные алгоритмы единого мозга в **карту runtime**, которую можно:

1. исполнять на бумаге (карточки = состояние модулей);  
2. реализовать на ЭВМ (модули + шины + лог);  
3. наращивать до агента без смены контрактов.

Это не заявленная «готовая AGI-система». Это **чертёж переносимого каркаса**.

---

## 2. Принципы runtime

1. **Один такт** (`15`) — единица времени.  
2. **Workspace** — единственная глобальная витрина активного содержимого.  
3. **Broadcast** — единственный легальный выход наружу и в другие такты.  
4. **Episodic log** — полный след каждого такта.  
5. **Hard preferences** — не нарушаются молча.  
6. **Субстрат сменяем** — те же имена модулей на бумаге и в коде.

---

## 3. Модули (логический состав)

### 3.1. Core loop

| Модуль | Алгоритм | Рецепт |
|--------|----------|--------|
| **Ticker** | запуск фаз такта | `15` |
| **GoalStack** | mission/goal/subgoal/option | `18` |
| **Workspace** | active / deferred / capacity | `12`, `09` |
| **Attention** | scoring и select | `16` |
| **Router** | выбор процессора | `13` |
| **ActionSelector** | Go/NoGo, explore/exploit | `13` |
| **Broadcast** | публикация итога | `12`, `04` |

### 3.2. World & inference processors

| Модуль | Роль | Рецепт |
|--------|------|--------|
| **Sense/Parse** | вход → леммы / speech-act hyp. | `01`, `21` |
| **Model** | состояние мира, схемы | pipeline, `07` |
| **PredictiveLoop** | predict / error / update | `11` |
| **Alternatives** | Alt + Counter | `07` |
| **Verify** | свидетельства | pipeline |
| **Decide** | выбор | `04` |

### 3.3. Value & social

| Модуль | Роль | Рецепт |
|--------|------|--------|
| **Preferences** | hard/soft/epistemic P | `17` |
| **OtherModels** | ToM по агентам | `19` |
| **Language** | produce / repair speech acts | `21` |

### 3.4. Memory & meta

| Модуль | Роль | Рецепт |
|--------|------|--------|
| **EpisodicMemory** | быстрые следы тактов | `14` |
| **StructuredMemory** | правила, антипаттерны | `14`, `08` |
| **SelfModel** | confidence, load, stuck, competence | `20` |
| **MetaControl** | monitoring → control | `20` |
| **Policy** | обновление Go/NoGo и router tips | `13`, `17` |

### 3.5. Environment adapters

| Модуль | Роль |
|--------|------|
| **HumanPaperAdapter** | UI карточек / markdown |
| **ToolAdapter** | файлы, поиск, код, API |
| **MultiAgentBus** | сообщения другим агентам |

---

## 4. Шины данных (минимальные)

```text
[Env/Sensors/Tools]
        ↓ Sense
   Workspace.active  ← Attention ← Preferences, Errors, GoalStack
        ↓
     Router → Processor.* → local_result
        ↓
   ActionSelector → Act → Env / Language
        ↓
   PredictiveLoop.compare
        ↓
   Broadcast ──→ Human / Agents / Log
        ↓
   EpisodicMemory + Policy + (sometimes) StructuredMemory
        ↓
   MetaControl → maybe GoalStack / Router change
```

**Запрещено:** процессору писать в глобальный world_state в обход Workspace/Broadcast/Verify.

---

## 5. Состояние агента (snapshot)

Минимальный JSON-подобный снимок (и бумажный оглавление):

```text
goal_stack, preferences, workspace, models_world, models_other,
self_model, policies, pending_options, last_broadcast, episode_cursor
```

Любой такт читает snapshot и пишет новый + episode record.

---

## 6. Уровни реализации

| Уровень | Что считается успехом |
|---------|----------------------|
| **L0 Бумага** | человек ведёт такт по шаблону `15` |
| **L1 Помощник** | софт хранит карточки, не принимает решений молча |
| **L2 Полуавтомат** | Router/Attention предлагают, человек утверждает |
| **L3 Автономный контур** | такт в коде, hard P и handoff обязательны |
| **L4 Мультиагент** | OtherModels + Language + Bus |

Сейчас проект документально готов к **L0–L1** и специфицирует **L2–L4**.

---

## 7. Критерии, что runtime «тот же алгоритм»

1. Есть episode на каждый такт.  
2. Predict до outcome (или помечен как ретро).  
3. Alternatives для сильных гипотез.  
4. Capacity-bounded workspace.  
5. Hard P не нарушены без лога.  
6. confidence от evidence-записи.  
7. Other-beliefs отделены от world.  
8. Meta умеет stop/handoff.

Если пункт выкинут «для скорости» — это уже **другой** агент, не IThink-контракт.

---

## 8. Ближайшие инженерные шаги

1. Шаблон episode JSON = поля карточки такта `15`.  
2. CLI/notebook L1: хранение workspace + goal_stack + episodes.  
3. Один demo-агент: разбор короткого текста до Broadcast по MVP.  
4. Тест инвариантов (unit tests на запреты).  
5. Затем Language + OtherModel на диалоге.

---

## 9. Главная формула

**Модули = рецепты.  
Шина = Workspace + Broadcast + Episode.  
Время = такт.  
AGI-путь = наращивание автономности без ломки контракта.**
