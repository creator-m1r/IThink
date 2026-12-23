# Разрешение тупиков: подцель → стратегия → рецепт

**Отдел:** FrontalLobe (преодоление тупиков и закрепление опыта).  
**Код:** [`ImpasseResolutionEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/ImpasseResolutionEngine.php).  
**Процедура runtime:** `frontal.impasse_resolve` версии `1.0.0`.  
**Источник переноса:** [`RitaImpasseResolver.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaImpasseResolver.php).  
**Тест:** `php AGI_php/tests/council_quality_impasse_intuition_capabilities.php`.

## Назначение

Чистая машина состояний «тупик → подцель → стратегия → попытки → разрешение → рецепт (chunking)». Состояние (подцели и рецепты) передаётся явно и возвращается новым; БД не используется. Повторный тупик увеличивает попытки, после `MAX_ATTEMPTS = 5` открытая подцель становится `infeasible`, а не забывается. Подтверждённый рецепт закрывает тупик в один шаг. В долговременную память ничего не повышается.

## Виды тупика и стратегии

`KINDS = no_operator, operator_tie, operator_conflict, execution_failure, insufficient_evidence`.

Стратегии по умолчанию: `execution_failure → repair_then_retry`, `no_operator → analogy_or_seek`, `operator_tie → lab_compare`, `operator_conflict → repair_topology`, `insufficient_evidence → gather_evidence`. Переопределяются `config.strategies`.

## Состояние

`state = {subgoals: map<id,row>, recipes: map<signature,row>}`.

Подцель (`row`): `{id, session_id, impasse_kind, subject_ref, strategy, state, attempts, outcome, created_at, updated_at}`; представление (`view`): `{id, impasse_kind, subject_ref, strategy, state, attempts, outcome}`.

Рецепт (`row`): `{signature, session_id, impasse_kind, subject_ref, strategy, operator, chain, proof, confirmations, state, created_at, updated_at}`; представление: без `session_id`, `created_at`, `updated_at`.

## Операции процедуры

`operation` ∈ `from_outcome`, `strategy`, `raise`, `attempt`, `chunk`, `resolve`, `reuse`, `open`.

- `from_outcome`: `goal_failed → execution_failure`; `insufficient_evidence|no_change` при `evidence.blocked === true → insufficient_evidence`; иначе `null`.
- `strategy`: стратегия вида тупика с учётом `config.strategies`.
- `raise({state, session, impasse_kind, subject_ref, evidence, now, config})`:
  1. `subject = mb_substr(trim(subject_ref), 0, 160)`; пусто → ошибка; `schema = evidence.schema ?? null`.
  2. `id = 'sg:' + substr(sha1(session + "\0" + kind + "\0" + subject), 0, 16)`.
  3. Если есть подтверждённый рецепт по подписи `sha1('recipe:' + kind + "\0" + (schema ?? subject))[0..40]` и `recipe_reuse !== false`: исход `{from_recipe, strategy, operator}` рецепта; новая подцель — `resolved`, `attempts=1`; существующая — `attempts+1`, `strategy`, `state=resolved`, `outcome`, `updated_at`; вернуть `subgoal` и `reused=true`.
  4. Иначе стратегия по виду; `outcome = {evidence: array_values(array_map('strval', evidence))}`; новая подцель — `open`, `attempts=1`; существующая — `attempts+1`, `strategy`, `state=open`, `outcome`, `updated_at`; вернуть `subgoal` и `reused=false`.
- `attempt({state, id, now})`: если подцель не найдена — ошибка; если `state='open'`: `attempts+1`, `updated_at=now`; при `attempts >= 5` → `state='infeasible'`.
- `resolve({state, session, subject_ref, outcome, now})`: найти все `open` подцели сеанса с этим `subject_ref`; если нет — `resolved_count=0`; иначе пометить `resolved`, `outcome`, `updated_at`; для каждой исходной открытой подцели выполнить `chunk` с `proof=outcome`; вернуть `resolved_count`, `closed_subgoals` (представления до закрытия) и новое состояние.
- `chunk({state, session, subgoal, proof, now, config})`:
  - проверить `impasse_kind` и непустой `subject_ref`; `strategy = subgoal.strategy ?? стратегия(kind)`;
  - `schema = proof.schema ?? subject`; `operator = mb_substr(proof.operator ?? '', 0, 80)`;
  - `signature = sha1('recipe:'+kind+"\0"+schema)[0..40]`;
  - `chain = {condition:{impasse_kind,schema,subject}, operator:strategy, resolution:operator, outcome:proof}`;
  - новый рецепт: `confirmations=1`, `state = 1 >= recipe_confirm ? 'confirmed' : 'candidate'`; добавить и применить `trim`;
  - существующий: `confirmations+1`, `state = confirmations >= recipe_confirm ? 'confirmed' : прежний`, обновить поля и `updated_at` (без смены `session_id`/`created_at`).
- `reuse`: поиск подтверждённого рецепта (с учётом `recipe_reuse`).
- `open`: открытые подцели сеанса, сортировка `attempts` убыв., `updated_at` убыв., `id` возр., лимит `1..100`.

## Конфигурация и закрепление

`config = {strategies?, recipe_confirm?=3, recipe_reuse?=true, recipe_keep?=200}`.

`trim` при превышении `recipe_keep`: удаляются самые слабые рецепты; **адаптация**: кандидаты удаляются раньше подтверждённых, затем по возрастанию `confirmations`, `updated_at`, `signature` (в исходном SQL порядок `CASE` противоречил комментарию «подтверждённые не сносятся первыми»; сохранена заявленная цель — подтверждённые сохраняются).

## Выход

`ithink-impasse-resolution/1`: `operation`, `result` (`state` + `subgoal`/`recipe`/`resolved_count`/etc.), `input_mutated=false`.

## Ошибки и ограничения

- Неверное состояние/конфигурация, неизвестный вид тупика, пустой субъект, отсутствующая подцель, нескалярные улики → `InvalidArgumentException`.
- Временные метки задаются явно `now` (по умолчанию 0), чтобы результат был детерминирован.
- `rita_conscious_candidate`, `escalate`, `remember` и SQL-журналы источника не переносились.
- Вход не мутируется; результат детерминирован.
