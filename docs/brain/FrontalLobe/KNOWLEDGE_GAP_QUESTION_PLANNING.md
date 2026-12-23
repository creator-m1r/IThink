# Планирование вопросов по пробелам знания

**Отдел:** FrontalLobe (исполнительный контур, постановка вопросов и исследовательское планирование).  
**Код:** [`KnowledgeGapQuestionPlanner.php`](../../../AGI_php/src/Brain/FrontalLobe/KnowledgeGapQuestionPlanner.php).  
**Процедура runtime:** `planning.knowledge_gap_questions` версии `1.0.0`.  
**Тест:** `php AGI_php/tests/extended_brain_capabilities.php` (локально PASS).

## Назначение

Алгоритм превращает явно заданные пробелы в структуре концептов (незаполненные слоты, бедные связи, неизвестное назначение, неизвестный мотив, непонятные фрагменты) в ограниченный список **кандидатов вопросов**. Он не ищет ответы во внешнем мире, не придумывает факты и не повышает вопрос до проверенного знания.

## Вход

`plan(array $input): array`

- `concepts` — список объектов:
  - `concept_id` (обязательно, непустая строка);
  - `label` (строка, по умолчанию `concept_id`);
  - либо `slots` — список `{slot, rel?, range?, filled?}`, либо `slots_total`/`slots_filled` (целые, `0 <= filled <= total`);
  - `relation_count` — целое `>= 0` (по умолчанию 0);
  - `is_artifact` (bool), `purpose_known` (bool, отсутствует = неизвестно);
  - `has_actions` (bool), `motive_known` (bool, отсутствует = неизвестно).
- `unclear` — список строк или `{text|question}` непустых фрагментов.
- `limit` — целое `1..1000`, по умолчанию `3`.
- `templates` — необязательная карта ключ → строка шаблона; подстановка `%s` или `{label}`.
- `config` — необязательные числовые параметры:
  - `field_weight` = 0.6;
  - `architecture_weight` = 0.4;
  - `relation_scale` = 6 (> 0);
  - `arch_threshold` = 3 (> 0);
  - `arch_priority_bonus` = 0.05;
  - `motive_weight` = 0.9;
  - `unclear_poverty` = 0.5.

## Алгоритм (бумага и PHP)

1. Проверить типы и границы всех входов; при нарушении вернуть `InvalidArgumentException` с кодом причины, не частичный результат.
2. Для каждого концепта вычислить `filled_ratio = total == 0 ? 1 : filled / total` и `relation_coverage = min(1, relation_count / relation_scale)`.
3. Вычислить `poverty = round((1 - filled_ratio) * field_weight + (1 - relation_coverage) * architecture_weight, 6)`.
4. Порождать кандидатов пробелов:
   - `field`: первый незаполненный слот; `template_key = field:<rel>` при наличии `rel`, иначе `field`; `score = poverty`;
   - `arch`: если `relation_count < arch_threshold`; `score = round(poverty + arch_priority_bonus, 6)`;
   - `purpose`: если `is_artifact == true` и `purpose_known !== true`; `score = poverty`; `rel=used_for`, `range=artifact-purpose`;
   - `motive`: если `has_actions == true` и `motive_known !== true`; `score = round(poverty * motive_weight, 6)`;
   - `unclear`: для каждого фрагмента, `concept_id=null`, `score = unclear_poverty`, `origin=UNCLARIFIED_INPUT_CANDIDATE`.
5. Отсортировать все кандидаты по убыванию `score`, затем по порядку вида пробела (`field, arch, purpose, motive, unclear`), `concept_id`, `template_key`.
6. Оставить не более одного вопроса на концепт (для `unclear` — один общий ключ `__unclear__`). Если кандидат не проходит из-за `limit`, увеличить `skipped_after_limit`; не отбрасывать молча.
7. Для каждого выбранного вопроса подставить шаблон (сначала `template_key`, затем `fallback_template_key`); если шаблона нет — `question = null`, структурированные поля сохраняются.
8. Вернуть отчёт `ithink-knowledge-gap-question-plan/1` с `total_candidate_gaps`, `selected_count`, `skipped_after_limit`, `questions` (rank, concept_id, gap, poverty, priority_score, slot, rel, range, template_key, question, origin, status=`QUESTION_CANDIDATE_ONLY`), флагами `external_lookup_performed=false`, `truth_inference_performed=false`, `input_mutated=false`.

## Ошибки и ограничения

- Некорректный концепт/слот/дубликат слота/неверный лимит/неизвестный ключ конфигурации → явное исключение.
- Пробел означает отсутствие данных, а не отрицательный факт.
- Вопрос не является ответом, доказательством или разрешением действовать.
- Вход не мутируется; результат детерминирован.
