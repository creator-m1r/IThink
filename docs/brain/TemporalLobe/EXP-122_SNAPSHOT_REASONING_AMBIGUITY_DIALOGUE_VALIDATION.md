# EXP-122 — Рассуждение по снимку, разрешение неоднозначности и символический диалог

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Вопросы, объяснение, сравнение, аналогия, достижимость и вывод по снимку | [`SnapshotKnowledgeReasoner.php`](../../../AGI_php/src/Brain/TemporalLobe/SnapshotKnowledgeReasoner.php) | TemporalLobe | `temporal.snapshot_reason` | [SNAPSHOT_KNOWLEDGE_REASONING.md](SNAPSHOT_KNOWLEDGE_REASONING.md) |
| Разрешение упоминаний сущностей с явной неоднозначностью | [`EntityAmbiguityResolver.php`](../../../AGI_php/src/Brain/TemporalLobe/EntityAmbiguityResolver.php) | TemporalLobe | `temporal.resolve_ambiguity` | [ENTITY_AMBIGUITY_RESOLUTION.md](ENTITY_AMBIGUITY_RESOLUTION.md) |
| Многоходовой символический диалог по явному состоянию | [`SymbolicDialogueEngine.php`](../../../AGI_php/src/Brain/TemporalLobe/SymbolicDialogueEngine.php) | TemporalLobe | `temporal.symbolic_dialogue` | [SYMBOLIC_DIALOGUE_ENGINE.md](SYMBOLIC_DIALOGUE_ENGINE.md) |

Каталог содержит **62** встроенные процедуры.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/reasoning/RitaReason.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaReason.php) — `findEntity`, `bornForm`, `qa`, `explain`, `compare`, `analogy`, `deduce`, `infer`, `dialogue`.
- [`brain/language/understanding/RitaAmbiguity.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/language/understanding/RitaAmbiguity.php) — `run`, `mentions`, `words`, `wordMatches`, `normalize`, `kindLabels`.
- [`brain/reasoning/RitaDialogue.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaDialogue.php) — состояние диалога, вопросы/ответы, сравнение, описание, аналогия, ответ о предмете, модель-ветка.

### Явные адаптации и сохранённые границы

1. SQL-база исходника заменена явным снимком `{tables: {entity, link, fact, reason, answer_tpl, lemma, ending}}`; отсутствующая таблица равна пустой. Ни один компонент не открывает PDO и не читает файлы снимка.
2. `SnapshotKnowledgeReasoner` сохраняет порядок шаблонов, предикатов, сортировок и русские тексты ответов исходника. Отсутствие сущности/вопроса даёт явный отказ или «Не знаю ответа на этот вопрос.».
3. `EntityAmbiguityResolver` сохраняет префиксное сопоставление словоформ (порог 4 символа и 75% длины) и сортировку по весу; смыслы — только найденные сущности снимка; ни один смысл не выбирается при неоднозначности.
4. `SymbolicDialogueEngine` заменяет сессионное хранилище исходника явным входным/возвращаемым состоянием. Внешний провайдер модели не подключается; при `use_model = true` непокрытый случай возвращает `source = unknown` и не создаёт скрытых фактов.
5. Процедуры `temporal.snapshot_reason`, `temporal.resolve_ambiguity`, `temporal.symbolic_dialogue` зарегистрированы в `InternalProcedureCatalog` и вызываются через `UnifiedMindRuntime`.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/TemporalLobe/SnapshotKnowledgeReasoner.php
php -l AGI_php/src/Brain/TemporalLobe/EntityAmbiguityResolver.php
php -l AGI_php/src/Brain/TemporalLobe/SymbolicDialogueEngine.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php -l AGI_php/tests/snapshot_reason_ambiguity_dialogue_capabilities.php
php AGI_php/tests/snapshot_reason_ambiguity_dialogue_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected` для всех 5 файлов.
- `php AGI_php/tests/snapshot_reason_ambiguity_dialogue_capabilities.php`: `PASS: snapshot knowledge reasoning, ambiguity resolution and symbolic dialogue capability fixtures.`
- Все 34 capability/unified теста: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `temporal.snapshot_reason`, `temporal.resolve_ambiguity`, `temporal.symbolic_dialogue` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: проверено 1484 ссылки, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: SQLite-база знаний, файловые журналы диалога и вопросы-ответы вне явного состояния, сетевой вызов языковой модели, произвольный естественно-языковой разбор.
- `RitaReason` перенесён в границах операций над снимком; NL-разбор вопросов ограничен словами-маркерами и префиксным поиском сущностей исходника.
- `RitaSystem`, `RitaProblem`, `RitaMethodLibrary`/`RitaMethodDeterminize` и другие кандидаты остаются не перенесёнными до явной адаптации зависимостей.
- Ответы и сравнения остаются кандидатными расчётами по снимку; научная истинность и проверка фактов не заявляются.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
