# EXP-114 — Структурная аналогия, слабые места, метарассмотр гипотезы и связывание слотов

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Структурная аналогия | [`StructuralAnalogyEngine.php`](../../../AGI_php/src/Brain/ParietalLobe/StructuralAnalogyEngine.php) | ParietalLobe | `parietal.structural_analogy` | [STRUCTURAL_ANALOGY.md](../ParietalLobe/STRUCTURAL_ANALOGY.md) |
| Слабые места и средства | [`WeaknessRemedyAnalyzer.php`](../../../AGI_php/src/Brain/FrontalLobe/WeaknessRemedyAnalyzer.php) | FrontalLobe | `frontal.weakness_remedies` | [WEAKNESS_REMEDY_ANALYSIS.md](WEAKNESS_REMEDY_ANALYSIS.md) |
| Метарассмотр гипотезы | [`HypothesisMetaReviewer.php`](../../../AGI_php/src/Brain/FrontalLobe/HypothesisMetaReviewer.php) | FrontalLobe | `frontal.hypothesis_meta_review` | [HYPOTHESIS_META_REVIEW.md](HYPOTHESIS_META_REVIEW.md) |
| Связывание слотов прототипа | [`PrototypeSlotBinder.php`](../../../AGI_php/src/Brain/ParietalLobe/PrototypeSlotBinder.php) | ParietalLobe | `parietal.prototype_slot_bind` | [PROTOTYPE_SLOT_BINDING.md](../ParietalLobe/PROTOTYPE_SLOT_BINDING.md) |

Каталог содержит **31** встроенную процедуру.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/reasoning/RitaAssociation.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaAssociation.php) — детерминированное сопоставление подграфов, гипотезы переноса, вопрос при нехватке связей, лимиты узлов/переносов/времени.
- [`brain/reasoning/RitaWeakness.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaWeakness.php) — источники слабостей (понятие, роды, части, материалы), средства по виду отказа, выбор более прочного материала рациональным сравнением.
- [`brain/reasoning/RitaMeta.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaMeta.php) — вердикт `grounded/weak/suspect`, изъяны `low_conf/single_chain/base_only/thin_margin`, заметки `hub_path/generic_value`, причины и последствия.
- [`brain/reasoning/proto/RitaSlotBinder.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaSlotBinder.php) — заполнение дополняющих и спорных слотов кандидатами по роду/роли, запреты, требования, привязки, оценки и лимит.

### Явные адаптации и сохранённые границы

1. Все SQL/мир-зависимости заменены явными входными структурами: снимок графа, отношения/признаки/измерения, статистика правил и цепочки, пулы кандидатов.
2. `StructuralAnalogyEngine`: `MirProblem 404` заменён на `InvalidArgumentException`; вопрос формируется структурным английским шаблоном (в источнике — русская речь), добавлен `question_kind`; `elapsed_ms` зависит от часов и при фиксированном `clock` детерминирован.
3. `WeaknessRemedyAnalyzer`: предметный класс материала в источнике (`obj:material`) вынесен во входной параметр `material_class`; при его отсутствии проверка «само вещество — материал» не выполняется. `title_ru` источника передан как `title`.
4. `HypothesisMetaReviewer`: журнал `rm_journal`, SQLite-хранилище и накопление статистик не переносились; вход полностью явный; вердикт остаётся кандидатным.
5. `PrototypeSlotBinder`: пул кандидатов и функциональные роли передаются явно; `pins` используются как список значений (как в источнике); секретов и мира в PHP нет.
6. Ни одна возможность не пишет в память, не выбирает истину, не исполняет действий и не повышает факты.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/ParietalLobe/StructuralAnalogyEngine.php
php -l AGI_php/src/Brain/ParietalLobe/PrototypeSlotBinder.php
php -l AGI_php/src/Brain/FrontalLobe/WeaknessRemedyAnalyzer.php
php -l AGI_php/src/Brain/FrontalLobe/HypothesisMetaReviewer.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php AGI_php/tests/analogy_weakness_review_bind_capabilities.php
php AGI_php/tests/run.php
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected`.
- `php AGI_php/tests/analogy_weakness_review_bind_capabilities.php`: `PASS: analogy, weakness, meta-review and slot binding capability fixtures.`
- Все 33 capability/unified тестов: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `parietal.structural_analogy`, `frontal.weakness_remedies`, `frontal.hypothesis_meta_review`, `parietal.prototype_slot_bind` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- Проверка markdown-ссылок: 1121 проверено, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: SQL-таблицы мира/гипотез/мета-журнала, порты и внешние сервисы, русскоязычные речевые шаблоны.
- Результаты всех четырёх компонентов — кандидаты; они не заменяют независимую проверку.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
