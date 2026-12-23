# Глобальное рабочее пространство: внимание, фокус и аукцион

**Отдел:** FrontalLobe (управление активной сценой).  
**Код:** [`GlobalWorkspaceAttention.php`](../../../AGI_php/src/Brain/FrontalLobe/GlobalWorkspaceAttention.php).  
**Процедура runtime:** `frontal.global_workspace` версии `1.0.0`.  
**Источник переноса:** [`RitaGlobalWorkspace.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/core/conscious/RitaGlobalWorkspace.php).  
**Тест:** `php AGI_php/tests/counterfactual_selfmode_workspace_design_capabilities.php`.

## Назначение

Ведёт активную сцену сеанса: ограниченный набор коалиций (`goal_active`, `impasse_alert`, `contradiction`, `insight`, `assumption_risk`, `self_gap`) с весом внимания, затуханием при неподвижности и рефрактерным периодом; детерминированно выбирает фокус, поддерживает жизненный цикл (`open/active/resolved/deferred`), принимает явные заявки на оператор и хранит журнал широковещания. Вся сцена — явное состояние, без БД и объектов-портов.

## Вход и состояние

- `operation`: `score | submit | refresh | focus | items | salience | best_of | main | resolve | defer | snapshot | subscribers | auction | broadcast | last_broadcast`.
- `session`: идентификатор сеанса (обязателен при первом вызове; состояние привязано к одному сеансу).
- `state`: `{session, items: map<item_id, item>, broadcasts: list, config}`; при отсутствии создаётся пустое состояние.
- `config`: переопределение параметров внимания: `human=3.0, urg=2.5, voi=1.5, nov=1.2, decay=0.8, stale_settle=8.0, scene_size=7.0, keep_items=200.0, human_dominance=1.0, stall_ticks=3.0, refractory=0.5, max_cost=8.0, keep_broadcasts=100.0, subscribers='analysis|planning|learning', no_operator='idle'`.
- Коалиция: `{kind, salience, human_prio, stale_cycles, state, payload, proof, created_cycle, updated_cycle}`.
- `bids`: список `{item_id, module?, operator, cost?, ready?}`.

## Алгоритм

- **score(kind, human_prio, payload, stale_cycles)**: для неизвестного вида — `0.0`; `hp=clamp(human_prio,0,1)`, `s = human·hp + (hp>=1 ? human·max(0,human_dominance) : 0) + urg·[blocks_goal] + voi·clamp(payload.voi,0,1) + nov·clamp(payload.novelty,0,1) − decay·min(1, stale/max(1,stale_settle))`; при `stale >= stall_ticks` умножается на `clamp(refractory,0,1)`; результат `round(max(0,s),4)`.
- **submit**: вид проверяется, `item_id` обрезается до 80 символов; повтор обновляет запись, сохраняя `created_cycle` и `stale_cycles`, но не создаёт дубль; новый элемент получает `created_cycle=cycle, stale=0`; `proof` приводится к строкам; после записи `prune` удаляет самые старые закрытые элементы сверх `max(20, keep_items)`, открытые не удаляются.
- **refresh(cycle)**: для открытых/активных (по `item_id`): если `updated_cycle < cycle`, `stale++`; вес пересчитывается; `updated_cycle` не меняется.
- **focus(limit=0)**: открытые/активные, сортировка `salience↓, stale_cycles↑, kind↑, item_id↑`; размер — `limit` или `scene_size`, ограничен `1..50`.
- **items(kind, limit=5)**: неизвестный вид → `[]`; сортировка `salience↓, item_id↑`; предел `1..50`.
- **salience(item_id)**: `0.0`, если нет или не open/active. **best_of(ids)**: максимальный вес среди перечисленных, при равенстве — первый; `null`, если максимальный вес `<= 0`. **main**: первый элемент `focus(1)`.
- **resolve/defer**: `resolve` ставит `resolved` и вес `0.0`, `defer` — `deferred`; возвращают `changed=false` для отсутствующего id.
- **snapshot**: сеанс, `scene_size`, `focus`, число `open`, `resolved`, `broadcasts`.
- **auction(cycle, bids, at?)**: победитель — `focus(1)`; заявки нормализуются (пропуск `ready=false` и пустых id/operator; обрезка id/module/operator, `cost=max(0,int)`); при победителе выбирается самая дешёвая заявка той же коалиции с `cost <= max_cost`, при равенстве — по `module`, затем `operator`. Если победителя нет — `winner=null`, оператор `no_operator`. При победителе запись добавляется в `broadcasts`, старые с `cycle <= cycle−max(10,keep_broadcasts)` удаляются. Результат: `{cycle, winner, module, operator, cost, bids, heard:[]}`.
- **broadcast**: вызывает аукцион; при отсутствии победителя → `null`; иначе добавляет `delivered:[]` (доставка портам в этой адаптации отсутствует).
- **last_broadcast(limit=10)**: журнал сеанса по `cycle↓, item_id↑`, предел `1..100`.

## Выход

Формат `ithink-global-workspace/1`: `result` операции и обновлённое `state`; `persisted=false`, `truth_verified=false`.

## Ошибки и ограничения

- Неизвестная операция/вид, конфликт сеанса состояния, некорректные bid/state/config → `InvalidArgumentException`.
- Порты и внешняя доставка не вызываются; широковещание — только выбор оператора и запись в явное состояние.
- Вес и выбор фокуса — детерминированная политика внимания, а не доказательство истины или разрешение действия.
