# Контрфактические опыты: среды, порог, каскад причин

**Отдел:** FrontalLobe (мысленные опыты и причинный анализ).  
**Код:** [`CounterfactualExperimentEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/CounterfactualExperimentEngine.php).  
**Процедура runtime:** `frontal.counterfactual_experiment` версии `1.0.0`.  
**Источник переноса:** [`RitaCounterfactual.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/core/conscious/RitaCounterfactual.php).  
**Тест:** `php AGI_php/tests/counterfactual_selfmode_workspace_design_capabilities.php`.

## Назначение

Прогоняет одну динамическую сцену в нескольких явных средах и сравнивает результаты, сканирует порог изменения параметра, а также считает прямые последствия (`ripple`) и каскадную потерю/ослабление следствий (`knockout`) по явной причинной сети. Журнал опытов не ведётся, мир не изменяется.

## Вход

- `operation`: `sweep | compare | threshold_scan | ripple | knockout`.
- Для `sweep`/`threshold_scan`: данные `DynamicsSceneSimulator` (`environments`, `env_names`, `process_names`, `process_rules`, `process_triggers`, `isa`, `made_of`, `parameter_symbols`, `measures`, `param_rules`), `scene` и `envs`; для проверки процессов — `processes` и/или `process_names`.
- `causal`: список `{cause, effect, n?}` (порядок по `n`, затем по имени).
- `compare`: `a`, `b` — результаты прогонов `{state, fired, final, t_last, missing}`.
- `threshold_scan`: `scene`, `set_key`, `lo`, `hi`, `steps ∈ [2,12]`, `default_environment` (по умолчанию `env:base`).
- `ripple`: `events`, `depth ∈ [1,4]`, `width ∈ [1,6]`.
- `knockout`: `removed`, `depth ∈ [1,4]`.

## Алгоритм

- **sweep**: среды уникализируются с сохранением порядка, ограничение 8; каждая должна быть в `environments`, процесс — в известном множестве (если оно задано). Для каждой среды `DynamicsSceneSimulator` получает сцену с перекрытыми `process` и `env`. Фиксируются `state`, тексты сработавших `state`-событий (`fired`), итоговые `values`, `missing`, максимальное время событий `t_last` (3 знака). При `>= 2` средах базовая — первая; для остальных вычисляется `compare`; `diverges=null` при одной среде, иначе `true/false`, `changes[env]` — только непустые различия.
- **compare**: сравнивает `state` по строковому равенству, `fired` строго, `t_last` с допуском `1e-6`, `final` — при обоих непустых значениях и относительном отличии `> 1e-4` (шкала `max(1e-9, |a|, |b|)`). Пустые/нулевые секции опускаются.
- **threshold_scan**: `steps` точек `lo + (hi−lo)·i/(steps−1)`; в копию сцены пишется `scene.set[set_key]=x`; первый прогон задаёт базу; `changed_at` — первая точка, где изменились `state`/`fired` или `t_last` отличается более чем на `0.5`.
- **ripple**: BFS вперёд от событий; на каждом узле берутся первые `width` следствий по `n,effect`; повторы и исходные события исключаются; результат `{ev, from, depth}`.
- **knockout**: удалённые узлы помечаются мёртвыми; на каждом шаге для следствий удалённых узлов собираются оставшиеся причины: если их нет — следствие попадает в `lost` и продолжает каскад; иначе попадает в `weak` с `others`; после каскада `weak` очищается от мёртвых и пустых `others`.

## Выход

Формат `ithink-counterfactual-experiment/1`; `dynamics_persisted=false`, `truth_verified=false`. Для `threshold_scan` — `{key, points:[{value,t_last,state}], changed_at}`; для `knockout` — `{removed, lost, weak}`.

## Ошибки и ограничения

- Неизвестная операция/среда/процесс, пустые среды, неверные типы/границы, шаги вне `2..12`, некорректные причинные рёбра → `InvalidArgumentException`.
- Поведение динамики определяется только явными правилами/средами; это не физическая валидация и не доказательство причинности.
- Внешних журналов и записи в SQL нет; `RitaDynamics::remember` намеренно не переносился.
