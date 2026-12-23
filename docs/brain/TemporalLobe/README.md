# TemporalLobe — язык, семантика и время

**Функция:** пассивное понимание SQL-грамматики, классификация существенных/типичных/случайных признаков концепта, временные события, частичный порядок, конфликты/пробелы, гипотезы состояния и их явное сравнение, сверка утверждений и совместность во времени, рассуждение по снимку знаний, разрешение неоднозначности упоминаний и символический диалог.

## Код

- Семантика: [`EntityEssenceClassifier.php`](../../../AGI_php/src/Brain/TemporalLobe/EntityEssenceClassifier.php)
- Согласованность знаний: [`ClaimConsistencyAnalyzer.php`](../../../AGI_php/src/Brain/TemporalLobe/ClaimConsistencyAnalyzer.php) — процедура `temporal.claim_consistency`.
- Вывод знаний и законы: [`KnowledgeInferenceEngine.php`](../../../AGI_php/src/Brain/TemporalLobe/KnowledgeInferenceEngine.php) — процедура `temporal.knowledge_infer`.
- Рассуждение по снимку: [`SnapshotKnowledgeReasoner.php`](../../../AGI_php/src/Brain/TemporalLobe/SnapshotKnowledgeReasoner.php) — процедура `temporal.snapshot_reason`.
- Разрешение неоднозначности: [`EntityAmbiguityResolver.php`](../../../AGI_php/src/Brain/TemporalLobe/EntityAmbiguityResolver.php) — процедура `temporal.resolve_ambiguity`.
- Символический диалог: [`SymbolicDialogueEngine.php`](../../../AGI_php/src/Brain/TemporalLobe/SymbolicDialogueEngine.php) — процедура `temporal.symbolic_dialogue`.
- Временное рассуждение: `TemporalEventEnvelopeFactory.php`, `TemporalOrderingResolver.php`, `TemporalGapConflictAnalyzer.php`, `TemporalStateHypothesisEngine.php`, `TemporalHypothesisComparisonEngine.php`, `TemporalHypothesisComparisonWorkflow.php`, `TemporalHypothesisComparisonSqliteRepository.php`, `TemporalHypothesisReviewWorkflow.php` в [`AGI_php/src/Brain/TemporalLobe/`](../../../AGI_php/src/Brain/TemporalLobe/)
- SQL-грамматика: [`SqlStatementLexer.php`](../../../AGI_php/src/Brain/TemporalLobe/SqlStatementLexer.php), [`SqlCreateTableParser.php`](../../../AGI_php/src/Brain/TemporalLobe/SqlCreateTableParser.php), [`SqlInsertStatementParser.php`](../../../AGI_php/src/Brain/TemporalLobe/SqlInsertStatementParser.php), [`SqlUpdateStatementParser.php`](../../../AGI_php/src/Brain/TemporalLobe/SqlUpdateStatementParser.php)

## Спецификации и проверка

- [EXP-107 — семантика существенных признаков](EXP-107_MIR_WEB_ESSENCE_CLASSIFIER.md)
- [Сверка утверждений и совместность во времени](CLAIM_CONSISTENCY.md)
- [Вывод знаний по правилам и сопоставление с законами](KNOWLEDGE_INFERENCE_AND_LAWS.md)
- [Рассуждение по снимку знаний: вопросы, объяснение, сравнение, аналогия, вывод](SNAPSHOT_KNOWLEDGE_REASONING.md)
- [Разрешение неоднозначности упоминаний сущностей](ENTITY_AMBIGUITY_RESOLUTION.md)
- [Символический многоходовой диалог по снимку знаний](SYMBOLIC_DIALOGUE_ENGINE.md)
- [EXP-122 — проверка рассуждения, неоднозначности и диалога](EXP-122_SNAPSHOT_REASONING_AMBIGUITY_DIALOGUE_VALIDATION.md)
- [Ручной и PHP-алгоритм SQL-снимков](../Hippocampus/RITA_KB_FULL_TRANSFER_MANUAL_ALGORITHM.md)
- Тесты: `essence_classifier.php`, `sql_*_parser.php`, `temporal_*.php`, `planning_motive_consistency_revision_capabilities.php`, `expression_purpose_inference_dynamics_capabilities.php`, `snapshot_reason_ambiguity_dialogue_capabilities.php` в `AGI_php/tests/`

## Базовые спецификации IThink

- [106. Асинхронное выравнивание времени и реконструкция порядка событий](../../human-thought-algorithms/106_ASYNCHRONOUS_TIME_ALIGNMENT_AND_EVENT_ORDER_RECONSTRUCTION.md)
- [03. Конвейер рассуждения](../../human-thought-algorithms/03_REASONING_PIPELINE.md)

## Связанные базовые файлы ядра

- [Lemma.php](../../../AGI_php/src/Lemma.php), [InterpretHandler.php](../../../AGI_php/src/InterpretHandler.php).
- [TimeAlignment.php](../../../AGI_php/src/TimeAlignment.php), [ClockModel.php](../../../AGI_php/src/ClockModel.php), [TemporalInstant.php](../../../AGI_php/src/TemporalInstant.php), [TemporalInterval.php](../../../AGI_php/src/TemporalInterval.php).
