# Полномочия решения и ожидаемая потеря

**Отдел:** FrontalLobe (исполнительный контроль, оценка риска и рекомендация действия).  
**Код:** [`DecisionAuthorityEvaluator.php`](../../../AGI_php/src/Brain/FrontalLobe/DecisionAuthorityEvaluator.php).  
**Процедура runtime:** `frontal.decision_authority` версии `1.0.0`.  
**Источник переноса:** [`RitaDecisionAuthority.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaDecisionAuthority.php).  
**Тест:** `php AGI_php/tests/calibration_and_decision_capabilities.php`.

## Назначение

По явным упорядоченным правилам и порогам классифицирует решение в уровень `A0..A4`, считает ожидаемую потерю (риск), ожидаемую ценность проверочного опыта (`EVI_lab`) и рекомендует одно из действий: `block`, `ask`, `experiment`, `act`. Правила, пороги и карта родов неопределённости — данные вызывающей стороны. Класс не исполняет действие и не ведёт журнал решений.

## Уровни и действия

- `A0` — стоп-кран безопасности и норм → `block`.
- `A1` — затрагивает заданные человеком границы → `ask`.
- `A2` — меняет схему (низкая обратимость): физика/расчёт → `experiment`; цель человека → `ask` при риске выше порога, иначе `act`.
- `A3` — выбор между допустимыми: малый риск → `act`; высокий риск и цель человека → `ask`; высокий риск и вычислимая/физическая неопределённость → `experiment`, если опыт выгоден (`net > 0`), иначе `act`.
- `A4` — однозначно следует из расчёта/закона → `act`.

## Вход `evaluate(array $input)`

- `rules` — упорядоченный список `{id, level, safety, touches_external, reversibility, norm, note?}`:
  - `level ∈ {A0..A4}`; `safety`/`touches_external` — bool или `0/1`;
  - `reversibility ∈ {high, medium, low, any}`; `norm ∈ {strict_law, tradeoff, any}`.
- `thresholds` — необязательные переопределения: `auto_risk=0.35`, `ask_risk=1.0`, `lab_cost=0.5`, `lab_reliability=0.85` (числа `>=0`; `lab_reliability` в `0..1`). `auto_risk` сохраняется в выходе, но в логике действий исходного модуля не используется.
- `uncertainty_rules` — карта `род => кто разрешает` (например `goal => human`); неизвестный род → `lab`.
- `decision` — `{safety?, touches_external?, reversibility?='high', norm?='strict_law', uncertainty?, outcomes?, probe?, point?}`:
  - `outcomes` — список `{p, loss}`;
  - `probe` — `{reliability?, cost?}`.

## Алгоритм (бумага и PHP)

1. **Классификация (`classify`)**:
   - если правил нет: `safety → A0`, иначе `touches_external → A1`, иначе `A3` (rule=`fallback`);
   - первый проход по правилам: правило с `safety=1` при `safety` → его уровень; правило с `safety=0, touches_external=1` при `external` и `!safety` → его уровень;
   - второй проход: пропустить правила с `safety=1` или `touches_external=1`; подходят правила, где `reversibility` равно `any` или фактическому, и `norm` равно `any` или фактической; первое подходящее возвращается;
   - иначе `A3` / `fallback`.
2. **Риск (`risk`)**: `best = min(loss)`, `S = Σ max(0,p)`; при `S<=0` → `0`; иначе `Risk = Σ (max(0,p)/S) * max(0, loss - best)`, округление до 4 знаков.
3. **Неопределённость (`uncertainty`)**: род приводится к нижнему регистру; допустимы `physical`, `computational`, `goal`; иное → `physical`; `resolves_by = uncertainty_rules[kind] ?? 'lab'`.
4. **Проверочный опыт (`eviLab`)**: `reliability = clamp(probe.reliability ?? lab_reliability, 0..1)`; `cost = max(0, probe.cost ?? lab_cost)`; `evi = round(reliability * risk, 4)`; `net = round(evi - cost, 4)`; `worthwhile = net > 0`.
5. **Выбор (`choose`)**: классифицировать; вычислить риск, род неопределённости, `eviLab`; действие по уровню:
   - `A0 → block`, `A1 → ask`;
   - `A2`: `resolves_by === 'human' ? (risk > ask_risk ? 'ask' : 'act') : 'experiment'`;
   - `A3`: если `risk <= ask_risk` → `'act'`; иначе если `resolves_by === 'human'` → `'ask'`; иначе `worthwhile ? 'experiment' : 'act'`;
   - `A4`/иное → `act`.
6. **Пересмотр (`revisit`)**: условия `{param, op, value}`; `op ∈ {>, >=, <, <=, ==, !=}`; если параметра нет — пропустить; числовое сравнение, если оба значения `is_numeric` (float), иначе строковое; первое сработавшее условие → `true`.

## Выход

`evaluate`: `ithink-decision-authority/1` с `classification`, `risk`, `uncertainty`, `evi_lab`, `choice` (`level`, `action`, `risk`, `rule`, `note`, `uncertainty`, `resolves_by`, `evi_lab`, `lab_cost`, `net_value`, `worthwhile`), `thresholds`, `rule_count`, `action_executed=false`, `external_action_authorized=false`, `input_mutated=false`.

Процедура `frontal.decision_authority`:
- `operation='evaluate'` (по умолчанию) — вход как выше;
- `operation='revisit'` — вход `{conditions, params}`, выход `{operation:'revisit', revisit_required:bool}`.

## Ошибки и ограничения

- Некорректные правила/уровень/флаги/пороги/исходы/условия/операция → `InvalidArgumentException`.
- Результат — рекомендация-кандидат; исполнение действия и внешние права не предоставляются. Политические правила и пороги требуют проверки владельцем.
- Каскадный пересмотр, `flatten` ТЗ, журнал решений и `supersede` не входят в этот слой (явная граница адаптации).
- Вход не мутируется, результат детерминирован.
