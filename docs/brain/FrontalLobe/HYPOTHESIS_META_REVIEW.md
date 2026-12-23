# Метарассмотр гипотезы по явным данным сеанса

**Отдел:** FrontalLobe (метакогнитивная проверка кандидатной гипотезы).  
**Код:** [`HypothesisMetaReviewer.php`](../../../AGI_php/src/Brain/FrontalLobe/HypothesisMetaReviewer.php).  
**Процедура runtime:** `frontal.hypothesis_meta_review` версии `1.0.0`.  
**Источник переноса:** [`RitaMeta.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaMeta.php).  
**Тест:** `php AGI_php/tests/analogy_weakness_review_bind_capabilities.php`.

## Назначение

По явным данным гипотезы (доказательства правил, происхождение оценки, статистика правил, цепочки, веера, альтернативы) выдаёт **кандидатный вердикт** `grounded` / `weak` / `suspect`, список изъянов и нефатальных заметок, причины с правилами и цепочками, последствие и пошаговое описание алгоритма. Не пишет журнал, не подтверждает истину и не повышает гипотезу до факта.

## Вход

- `subject`, `relation` — непустые строки.
- `hypothesis` — `{value, evidence: list<string>, origin: map<string,number>, score: number, state?: string, checks?: array}`.
- `alternatives` — список `{score}`; учитывается только `alternatives[0].score` (или `null`).
- `rules` — карта `body => [support, made, conf]` или `{support, made|count, conf}`.
- `chains` — карта `body => list<list<node>>` (список цепочек узлов).
- `slice_fans` — карта `node => number`; `global_fan` — карта `value => number`.
- `kinds` — список строк.
- `config` — числовые переопределения: `conf_ok=0.3`, `support_ok=3`, `hub_fan=120`, `generic_fan=150`, `margin=0.05`, `hops=3`, `max_nodes=2000`, `min_support=2` (допускаются дополнительные числовые ключи).

## Алгоритм (бумага и PHP)

1. Для каждого `evidence`, совпадающего с `/^rule:(.+)=>/`:
   - `body = $1`; взять статистику `rules[body] ?? [0,0,0]` → `support, made, conf`;
   - взять цепочки `chains[body] ?? []`;
   - для каждой цепочки: добавить её ключ `implode('>', chain)` в множество `chainsAll`; для индексов `i = 2, 4, … < count(chain)-1` проверить `slice_fans[node] > hub_fan` → `hub = true`;
   - если `conf > bestConf`, обновить `bestConf` и `bestSup = support`;
   - добавить в `cause` запись `{kind: path_rule, body, conf, support, made, chains}`.
2. `gens` — ключи `origin` со значением `> 0` (в порядке исходной карты).
3. Если `base ∈ gens` — добавить в `cause` `{kind: base, score: origin.base}`; если `link ∈ gens` — `{kind: link, score: round(origin.link, 3)}`.
4. `own = gens ∩ {rule, link}`.
5. Изъяны и заметки:
   - `hub` → заметка `hub_path`;
   - `own ≠ []` и `rule ∈ own` и `bestConf < conf_ok` → изъян `low_conf`;
   - `count(chainsAll) === 1` → изъян `single_chain`;
   - `own === []` и `base ∈ gens` → изъян `base_only`;
   - `global_fan[value] > generic_fan` → заметка `generic_value`;
   - `next = alternatives[0].score`; если `next !== null` и `score - next < margin * max(1e-9, score)` → изъян `thin_margin`.
6. `grounded = bestConf >= conf_ok && bestSup >= support_ok && count(chainsAll) >= 2 && base ∈ gens`.
7. `verdict = flaws === [] ? (grounded ? 'grounded' : 'weak') : 'suspect'`.
8. `consequence = {kinds: count(kinds), kinds_sample: первые 5, inverse}`; `inverse`: при `relation === 'has_part'` → `"<value> part_of <subject>"`, при `part_of` → `"<value> has_part <subject>"`, иначе `null`.
9. `algorithm` — 6 шагов: `copy` (`hops`, `max_nodes`), `mine_rules` (`head=relation`, `rules=count(rules)`, `min_support`), `apply` (`fired=count(cause)`, `chains=count(chainsAll)`), `fuse` (`score`, `parts=origin`, `next_best`), `check` (`state`, `checks`), `verdict` (`verdict`, `flaws`).

## Выход

`ithink-hypothesis-meta-review/1`: `verdict`, `flaws`, `notes`, `cause`, `consequence`, `algorithm`, `config`, `truth_verified=false`, `journal_written=false`, `fact_promotion=false`, `input_mutated=false`.

## Ошибки и ограничения

- Нечисловой `score`, неверные `evidence`/`origin`/`rules`/`chains`/`alternatives`/`config` → `InvalidArgumentException`.
- Вердикт — кандидатная оценка по явным данным; он не заменяет независимую проверку и не меняет статус гипотезы в памяти.
- Журнал, накопленные статистики и SQL-запросы источника в этот слой не входят.
- Вход не мутируется; результат детерминирован.
