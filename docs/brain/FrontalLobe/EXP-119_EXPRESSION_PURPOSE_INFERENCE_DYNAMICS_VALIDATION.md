# EXP-119 — Безопасные формулы, ролевые назначения, вывод знаний и динамические сцены

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Безопасное вычисление формул | [`ExpressionEvaluator.php`](../../../AGI_php/src/Brain/Cerebellum/ExpressionEvaluator.php) | Cerebellum | `cerebellum.expression_eval` | [EXPRESSION_EVALUATION.md](../Cerebellum/EXPRESSION_EVALUATION.md) |
| Ролевое сопоставление назначений | [`PurposeRoleMatcher.php`](../../../AGI_php/src/Brain/FrontalLobe/PurposeRoleMatcher.php) | FrontalLobe | `frontal.purpose_roles` | [PURPOSE_ROLE_MATCHING.md](PURPOSE_ROLE_MATCHING.md) |
| Вывод знаний и сопоставление с законами | [`KnowledgeInferenceEngine.php`](../../../AGI_php/src/Brain/TemporalLobe/KnowledgeInferenceEngine.php) | TemporalLobe | `temporal.knowledge_infer` | [KNOWLEDGE_INFERENCE_AND_LAWS.md](../TemporalLobe/KNOWLEDGE_INFERENCE_AND_LAWS.md) |
| Динамическая сцена | [`DynamicsSceneSimulator.php`](../../../AGI_php/src/Brain/FrontalLobe/DynamicsSceneSimulator.php) | FrontalLobe | `frontal.dynamics_scene` | [DYNAMICS_SCENE_SIMULATION.md](DYNAMICS_SCENE_SIMULATION.md) |

Каталог содержит **59** встроенных процедур.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/knowledge/rules/RitaExpression.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/knowledge/rules/RitaExpression.php) — разбор арифметических формул без `eval`, переменные, `pi`, функции `min,max,round,floor,ceil,abs,sqrt,sin,cos,ifz,step,tab`, лимит длины 4096 и глубины 64.
- [`brain/reasoning/RitaPurpose.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaPurpose.php) — `requirements`, `plan`, `fit`, `choose`, `compare`, `synthesize`, `needOf`, `say`; роли `CAPACITY`/`TARGET`, словари количеств, стоп-слов и заголовков.
- [`brain/reasoning/RitaKnowInfer.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaKnowInfer.php) — правила `cond`/`make`, вычисления `span`/`century`/`domain`, основы слов `stem`, слова `wordsOf`, сопоставление идей с законами по имени, терминам и автору, метки `known`/`new` и связи `same_as`.
- [`brain/imagination/RitaDynamics.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/imagination/RitaDynamics.php) — окружения с наследованием, величины среды и сцены, правила процесса, триггеры переходов, `entityValue`, `paramRules`, условия, вычисление выражений, `narrate`, `fmt`.

### Явные адаптации и сохранённые границы

1. Все зависимости от SQL, таблиц мира, БД и глобального состояния заменены явными входными структурами; ни один компонент не пишет в память и не изменяет вход.
2. `ExpressionEvaluator` не использует `eval` и вызовы PHP-функций из строки; при делении на ноль и неконечном результате выбрасывается `InvalidArgumentException`. Режим `validate` проверяет синтаксис, арность и объявленные имена, но не исполняет вычисление.
3. `PurposeRoleMatcher` принимает словари количеств, стоп-слов, условий, заголовков, ролей и `isa` явными данными; текстовые формулировки заменены структурными кодами (`fits_fully`, `hypothesis_borrow`, `roles_missing`) и данными; синтез остаётся гипотезой и не создаёт понятие.
4. `KnowledgeInferenceEngine` не читает и не пишет долговременную память; выведенные свойства несут `role`/`source`/`fact=-1`, спорные атрибуты блокируют вывод, связи `same_as` строятся только по явно заданным правилам и не выбирают закон при неоднозначности.
5. `DynamicsSceneSimulator` не выполняет физическую валидацию и не сохраняет состояние; отсутствующие величины попадают в `missing`, числа не выдумываются, `INF` при делении на ноль во встроенном парсере сохраняется как в исходном поведении, результат помечен `DYNAMICS_SCENE_CANDIDATE_ONLY` и `persisted=false`.
6. Процедуры `temporal.knowledge_infer`, `frontal.purpose_roles`, `cerebellum.expression_eval`, `frontal.dynamics_scene` зарегистрированы в `InternalProcedureCatalog` и вызываются только через `UnifiedMindRuntime`.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/Cerebellum/ExpressionEvaluator.php
php -l AGI_php/src/Brain/FrontalLobe/PurposeRoleMatcher.php
php -l AGI_php/src/Brain/TemporalLobe/KnowledgeInferenceEngine.php
php -l AGI_php/src/Brain/FrontalLobe/DynamicsSceneSimulator.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php -l AGI_php/tests/expression_purpose_inference_dynamics_capabilities.php
php AGI_php/tests/expression_purpose_inference_dynamics_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected` для всех 6 файлов.
- `php AGI_php/tests/expression_purpose_inference_dynamics_capabilities.php`: `PASS: expression, purpose, inference and dynamics capability fixtures.`
- Все 33 capability/unified тест: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `cerebellum.expression_eval`, `frontal.purpose_roles`, `temporal.knowledge_infer`, `frontal.dynamics_scene` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: проверено 1381, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: SQL-таблицы мира и законов, запись выведенных свойств/связей/меток в память, диалоговая речь, произвольные PHP-выражения и внешние действия.
- Результаты остаются кандидатами/самопроверенными отчётами; научная истинность, размерность формул, физическая корректность сцен и полнота мира не подтверждаются.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
