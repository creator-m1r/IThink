# Внутренний совет: детерминированный обзор кандидата

**Отдел:** FrontalLobe (оценка кандидата перед решением).  
**Код:** [`InnerCouncilReviewer.php`](../../../AGI_php/src/Brain/FrontalLobe/InnerCouncilReviewer.php).  
**Процедура runtime:** `frontal.inner_council_review` версии `1.0.0`.  
**Источник переноса:** [`RitaInnerCouncil.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaInnerCouncil.php).  
**Тест:** `php AGI_php/tests/council_quality_impasse_intuition_capabilities.php`.

## Назначение

Раунд критики кандидата четырьмя явными ролями (`inventor`, `analyst`, `technologist`, `safety`) по упорядоченным правилам над признаками досье. Отсутствие обязательного свидетельства даёт `no_evidence`, а не поддержку; абсолютное вето даёт `reject`, обычное вето — `repair`. Результат — кандидатная оценка; совет не исполняет ремонт и не пишет в мир/память.

## Вход

- `operation`: `review` (по умолчанию) или `rank`.
- `dossier`: досье кандидата:
  - `id?`; `functions {required?, closed?}`; `checks [{ok?, safety?}]`; `metrics {stages?, efficiency?}`; `f2 {minSafetyFactor?}`;
  - `i4 {clash?, trapped_parts?, no_access?}`; `dfm {unmachinable?, setups?, nonstandard?}`;
  - `safety {risks?: [{closed?}], load_fall?}`.
- `rules`: список `{role, feature, op, value, force, fix?, code?}`:
  - `role ∈ {inventor, analyst, technologist, safety}`;
  - `feature` ∈ `functions_open`, `stages`, `efficiency`, `check_failed`, `min_safety`, `fea_safety`, `clash`, `trapped`, `no_access`, `unmachinable`, `setups`, `nonstandard`, `risks_open`, `load_fall`;
  - `op ∈ {>, >=, <, <=, ==}`; `value` — число; `force ∈ {absolute, veto, note}`.
- `dossiers` (для `rank`): список досье; `rules` те же.

## Признаки досье (`features`)

- `functions_open = required === null ? null : |required \ closed|`.
- `stages`, `efficiency` — числовые из `metrics` (иначе `null`).
- При непустом `checks`: `check_failed` = число проверок с `ok !== true`; `min_safety` = минимум числовых `safety`; иначе оба `null`.
- `fea_safety` — числовой `f2.minSafetyFactor` или `null`.
- При наличии `i4`: `clash = числовой clash ?? 0`, `trapped = |trapped_parts|`, `no_access = |no_access|`; иначе `null`.
- При наличии `dfm`: `unmachinable = числовой unmachinable ?? 0`, `setups`, `nonstandard`; иначе `null`.
- `risks_open`: при наличии `safety.risks` — число рисков, не являющихся массивом с непустым `closed`; иначе `null`.
- `load_fall`: при `isset(safety.load_fall)` — `1.0`/`0.0` по булеву значению; иначе `null`.

## Алгоритм `review`

1. Проверить входы; вычислить признаки; инициализировать роли `{vote:'for', findings:[], missing:[], checked:0}`.
2. Для каждого правила по порядку:
   - если значение признака `null`: при `force !== 'note'` добавить признак в `missing` роли; продолжить;
   - `checked++`; если условие не выполнено — продолжить;
   - найти `finding {code, feature, value, limit, force, fix}`; добавить в `findings` роли;
   - `absolute` → `vote='absolute_veto'`, vetoes += `{role}+finding`; `veto` → если голос не `absolute_veto`, `vote='veto'`, vetoes +=; `note` — только finding;
   - если `fix !== ''` и `force !== 'note'` — добавить `fix` в множество исправлений.
3. Роль с `vote='for'`, `checked=0` и непустым `missing` получает `vote='no_evidence'`.
4. Вердикт: есть `absolute_veto` → `reject`; иначе есть `veto` → `repair`; иначе есть `no_evidence` → `insufficient`; иначе есть любые findings (включая `note`) → `accept_notes`; иначе `accept`.
5. Очистить `missing` до уникальных значений и удалить служебное `checked` из выхода.

## Алгоритм `rank`

Обзор всех досье; сортировка по порядку вердикта `accept(0) < accept_notes(1) < insufficient(2) < repair(3) < reject(4)`, затем по числу вето, затем по `candidate` лексикографически.

## Выход

`ithink-council/1`: `status=COUNCIL_REVIEW_CANDIDATE_ONLY` или `COUNCIL_RANKING_CANDIDATE_ONLY`, `candidate`/`ranking`, `verdict`, `roles` (`{vote, findings, missing}`), `vetoes`, `fixes`, `action_executed=false`, `world_mutated=false`, `input_mutated=false`.

## Ошибки и ограничения

- Неизвестная роль/признак/оператор/сила, нечисловое значение, некорректное досье или операция → `InvalidArgumentException`.
- Пустой список правил по логике источника даёт `accept`; вызывающая сторона обязана передать правила политики.
- Правила и досье полностью явные; результат не исполняет действий и не подтверждает корректность кандидата.
- Вход не мутируется; результат детерминирован.
