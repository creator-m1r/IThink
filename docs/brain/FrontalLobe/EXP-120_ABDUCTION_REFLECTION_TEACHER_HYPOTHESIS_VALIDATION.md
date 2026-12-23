# EXP-120 — Абдукция, линии размышления, самопроверка учителя и свободный контур гипотез

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Абдукция и различающая проверка | [`AbductiveExplanationEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/AbductiveExplanationEngine.php) | FrontalLobe | `frontal.abduction` | [ABDUCTIVE_EXPLANATION.md](ABDUCTIVE_EXPLANATION.md) |
| Линии размышления о понятии | [`ReflectionLineEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/ReflectionLineEngine.php) | FrontalLobe | `frontal.reflect_lines` | [REFLECTION_LINES.md](REFLECTION_LINES.md) |
| Самопроверка учителя T1–T10 | [`TeacherSelfCheckEngine.php`](../../../AGI_php/src/Brain/Hippocampus/TeacherSelfCheckEngine.php) | Hippocampus | `memory.teacher_self_check` | [TEACHER_SELF_CHECK.md](../Hippocampus/TEACHER_SELF_CHECK.md) |
| Свободный контур гипотез связей | [`HypothesisLoopEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/HypothesisLoopEngine.php) | FrontalLobe | `frontal.hypothesis_loop` | [HYPOTHESIS_LOOP.md](HYPOTHESIS_LOOP.md) |

Каталог содержит **59** встроенных процедур.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/core/conscious/RitaAbduction.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/core/conscious/RitaAbduction.php) — обратный/прямой обход причинно-процессной сети, noisy-OR с утечкой, штраф Оккама, составные гипотезы и различающая проверка по приросту информации.
- [`brain/reasoning/RitaReflect.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaReflect.php) — линии `essence/needs/gives/opposite/cause/structure/weak/law/example/cycle/place/analogy/value/thought`, учёт сказанного (`told`), лимит линий и `reflect_ask`/`reflect_done`.
- [`brain/learning/RitaTeacherCheck.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/learning/RitaTeacherCheck.php) — правила T1–T10, слова-вместилища, анализ определения, области/ветви, омонимы, переворот связей, самоподтверждение, правило о мире, недоверие учителю.
- [`brain/reasoning/RitaHypothesis.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaHypothesis.php) — сеанс-срез, активация, правила путей, жёсткие проверки, предложения, конфигурации управления, цепочки, граф величин, собственная картина и журнал.

### Явные адаптации и сохранённые границы

1. Все SQL-таблицы, файлы и глобальные зависимости заменены явными входными данными и состоянием; ни один компонент не открывает БД, не пишет в мир и не изменяет вход.
2. `AbductiveExplanationEngine` получает причинные рёбра, триггеры процессов, связи процессов, события и `isa` явно; вероятностные параметры — явная карта. Это не научная верификация причин.
3. `ReflectionLineEngine` получает снимок знаний (понятия, связи, эссенции, события, законы, величины, места, шаги декомпозиции, слабые места) явно; для линий `analogy`/`value` используется уже перенесённый `KnowledgeGraphRingTraversal`. Доказательства используют нейтральные адреса `source_essence`, `source_relation`, `source_causal`, `source_law`, `source_measure`.
4. `TeacherSelfCheckEngine` получает понятия, связи, области, морфологический разбор и историю стадий явно; статус долговременного понятия приведён к нейтральному `long_term` (вместо исходного проектного обозначения), проектные имена в тексте правил нейтрализованы. Решение о допуске не принимается.
5. `HypothesisLoopEngine` представляет сессии, журнал, собственную картину и параметры как JSON-совместимое `state`, передаваемое и возвращаемое каждым вызовом. Внешний предсказатель заменён явной картой `base_scores`; SQLite и callable не используются. Журнал append-only, повтор не повышает уверенность, общий граф только читается.
6. Процедуры `frontal.abduction`, `frontal.reflect_lines`, `memory.teacher_self_check`, `frontal.hypothesis_loop` зарегистрированы в `InternalProcedureCatalog` и вызываются через `UnifiedMindRuntime`.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/FrontalLobe/AbductiveExplanationEngine.php
php -l AGI_php/src/Brain/FrontalLobe/ReflectionLineEngine.php
php -l AGI_php/src/Brain/FrontalLobe/HypothesisLoopEngine.php
php -l AGI_php/src/Brain/Hippocampus/TeacherSelfCheckEngine.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php -l AGI_php/tests/abduction_reflection_teacher_hypothesis_capabilities.php
php AGI_php/tests/abduction_reflection_teacher_hypothesis_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected` для всех 6 файлов.
- `php AGI_php/tests/abduction_reflection_teacher_hypothesis_capabilities.php`: `PASS: abduction, reflection, teacher self-check and hypothesis loop capability fixtures.`
- Все 33 capability/unified теста: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `frontal.abduction`, `frontal.reflect_lines`, `memory.teacher_self_check`, `frontal.hypothesis_loop` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: проверено 1418, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: SQLite-персистентность сессий/журнала/собственной картины, shell-команды и файловые журналы столов/лабораторий гипотез, произвольные callable-предсказатели, обработка естественного языка для утверждений и самообучение по корпусу.
- `RitaSelfLearn`, `RitaVerifyClaim`, `RitaHypothesisDesk`, `RitaHypothesisLab` остаются не перенесёнными: они требуют явной адаптации парсера/лексикона, файловой истории или внешних измерителей.
- Все результаты остаются кандидатами и самопроверенными отчётами; научная истинность, подтверждение причин и допуск знаний не заявляются.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
