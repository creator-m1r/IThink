# Свободный контур гипотез связей

**Отдел:** FrontalLobe (порождение и проверка гипотез).  
**Код:** [`HypothesisLoopEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/HypothesisLoopEngine.php).  
**Процедура runtime:** `frontal.hypothesis_loop` версии `1.0.0`.  
**Источник переноса:** [`RitaHypothesis.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaHypothesis.php).  
**Тест:** `php AGI_php/tests/abduction_reflection_teacher_hypothesis_capabilities.php`.

## Назначение

Свободный контур гипотез над графом только для чтения: сеанс-срез окрестности семян, распространение активации, поиск правил путей (AMIE-подобные `тело ⇒ связь`), генераторы кандидатов (правила, общие соседи, активация, внешний предсказатель), жёсткие проверки, журнал гипотез и собственная картина мира. В отличие от источника, SQLite-таблицы, журнал и собственная картина представлены **явным состоянием** `state`, которое передаётся и возвращается каждым вызовом; общий граф не изменяется.

## Вход и состояние

- `operation`: одна из `layer, open, close, slice, activate, mine_rules, check, part_rank, propose, configurations, chains, slice_fan, session_rules, kinds, global_fan, quantity_graph, quantity_chain, remember, journal, journal_summary, cfg`.
- `graph` (для `open`, `check`, `propose`, `part_rank`, `kinds`, `global_fan`): `{out: map<subj, map<rel, list<obj>>>, doubted_edges?: list<[subj,rel,obj]>}`; `in` и распределение префиксов объектов по связям выводятся из `out`.
- `state`: `{sessions, journal, own, next_session, next_journal, config}`; при отсутствии создаётся начальное состояние (`next_*=1`, параметры источника: `hops=3, max_nodes=2000, hub=250, path_len=3, branch=40, min_support=2, min_conf=0.05, inferred_conf=0.6, inferred_support=3, decay=0.5, act_limit=400, w_rule=1.0, w_link=0.2, w_act=0.0, w_base=1.0, w_rule_max=0.0, checks=1, genus_kinds=0, own_picture=0, own_min=0.0`).
- `config`: необязательное переопределение числовых/булевых параметров (сохраняется в состоянии).
- `base_scores`: `map<"subj|rel", list<{value,score}>>` — явная замена callable-предсказателя основной системы.

Сессия состояния: `{task, goal, seeds, hop, adj, edges, hide, rules, config_edges, trace}`. Журнал — append-only список записей; `own` — список `{subj,rel,obj,confidence,origin,at}`.

## Операции

- `layer(rel)`: `structure | function | causal | time | information | control | other` по явным спискам связей.
- `open(task, seeds, hide?, goal?)`: BFS-срез до `hops` шагов, не более `max_nodes` узлов; узел с веером `> hub` входит, но на шаге `>1` не раскрывается; `hide` — `[subj,rel]` или `[subj,rel,obj]`; рёбра среза дают `adj[subj] = [rel,obj]` и `adj[obj] = [rel~,subj]`; при `own_picture` добавляются `own` с `confidence >= own_min`, если оба конца в срезе; запись trace `copy`.
- `close(session_id)`: удаляет сессию, сохраняя журнал и `own`.
- `slice`: число узлов и рёбер сессии.
- `activate(session_id, from?)`: `a(seed)=1`, шаг `hops+1`, передача `v·decay/ln(e+веер)`, сумма по путям, фронт ограничен `act_limit`, семена исключаются из результата, сортировка по убыванию.
- `mine_rules(session_id, rel, exclude?)`: для субъектов с известной `rel` (до 300, исключая `exclude`) собираются пути длины `1..path_len`; тело `r1/r2~/r3`; `support` — пути, попавшие в известные цели `rel`, `count` — все пути; правило проходит при `support >= min_support && conf >= min_conf`, `conf=support/count` (4 знака); сортировка `conf↓`; в сессию пишутся первые 50; trace `rules`. Возвращаются все прошедшие правила.
- `check(session_id, subj, rel, obj, origin, conf, support?)`:
  - `self`: `obj !== subj`.
  - `range`: доля префикса объекта (до `:`) среди значений `rel` в графе, либо при отсутствии данных `true`; порог `0.01`.
  - `kind_part`: для `has_part`/`part_of` ни один из объектов не является предком другого по `is_a`.
  - `contradiction`: нет открытого сомнения `subj|rel|obj`, и для асимметричных связей (`has_part, part_of, made_of, made_from, is_a`) нет обратной видимой связи `obj rel subj` (скрытое в сессии не считается).
  - для `has_part`/`part_of` вычисляется `part_whole_hint` (только подсказка, не жёсткая проверка): `part_rank` = (раз частью − раз целым) по `has_part`/`part_of` без скрытого; при количестве упоминаний `>=3` у обоих и разнице `>=3` добавляется `true/false`.
  - при `genus_kinds > 0` для `is_a`: число других видимых видов рода `obj` `>= genus_kinds`.
  - `rejected_before`: в журнале нет записи `REJECTED` для этой связи.
  - при `checks=0` все проверки принудительно `true`.
  - `KNOWN`/`duplicate`, если связь уже видима в графе и не скрыта; `REJECTED` с категорией `contradiction`, `duplicate` (при `rejected_before`) или `rejected-rule`; иначе `INFERRED` для `origin=path_rule` при `conf >= inferred_conf && support >= inferred_support`, иначе `HYPOTHESIS`.
- `part_rank(session_id, node)`: `[ранг, число упоминаний]`.
- `propose(session_id, subj, rel, k=10)`:
  - генератор правил: `rule` объединяется по `1−(1−r)(1−conf)`, запоминаются лучший `conf`/`support`, до 3 доказательств;
  - активация: `act=v/max`; `link` — сумма `1/ln(e+веер соседа)` по общим соседям с соседями `subj` (до 200 активированных);
  - `base`: нормируется на максимум первого score; `evidence += 'base'`;
  - `score = w_rule·rule + w_rule_max·rule_max + w_link·(link/max_link) + w_act·act + w_base·base`; сортировка `score↓, value↑`; для первых `k` вызывается `check` с `origin` по ведущему генератору; `passed = state ∉ {REJECTED, KNOWN}`; trace `propose`.
- `configurations(session_id, class, state_transitions)`: переходы класса сортируются по `from_state,to_state`; из условий извлекаются переменные `self.*|exec.*|env.*`; для каждого состояния формируются `exits` и `control`, в `config_edges` сессии добавляются рёбра `controlled_by`; возвращаются `states`, `core` (управляют всеми состояниями при `n>1`), `local` (ровно в одном), `with_control`, `configs`, `structure_changes`, `same_structure`.
- `chains(session_id, start, body, target, limit=3)`: конкретные пути по телу правила до `limit`.
- `slice_fan(session_id, node)`: размер `adj` в сессии.
- `session_rules(session_id, rel)`: правила, сохранённые последним `mine_rules`.
- `kinds(node, max=200)`: обратные `is_a` обходом в глубину (до `max`).
- `global_fan(node)`: веер в общем графе.
- `quantity_graph(domain, design, pre?)`: рекурсивно до глубины 4; `design = {vars, calcs, children}`; узлы с префиксом `prefix_`, зависимости из выражений (исключая `min,max,sqrt,ceil,floor,abs,round,pow,log,exp,sin,cos,tan,pi`), из условий сравнения (`cond:...`), из `map` дочерних карт (`map:...`); возвращает `edges`, `unit`, `title`, `kind`.
- `quantity_chain(quantity_graph, from, to, max=8)`: кратчайший путь BFS с выражениями; `null`, если путь отсутствует или длиннее `max`.
- `remember(subj, rel, obj, confidence, origin, at?)`: добавление в `own` без дублей по тройке.
- `journal(session_id, subj, rel, hypothesis, note?, at?)`: append-only запись; повтор тройки с `category=accepted` становится `duplicate`, уверенность не меняется.
- `journal_summary`: счёт по категориям (по убыванию, затем по имени).
- `cfg(key?)`: значение параметра или вся карта.

## Выход

Формат `ithink-hypothesis-loop/1`: `result` операции и обновлённое `state`. `general_graph_mutated=false`, `truth_verified=false`.

## Ошибки и ограничения

- Неизвестная операция/сессия, некорректные граф, состояние, скрытые связи, база, дизайн или журнал → `InvalidArgumentException`.
- SQLite, файлы и callable не используются: сессии, журнал и собственная картина существуют только в переданном состоянии; при необходимости сохранение выполняет вызывающая сторона.
- Правила путей, кандидаты и проверки — гипотезы; жёсткие проверки не доказывают истину, а журнал не повышает уверенность при повторе.
