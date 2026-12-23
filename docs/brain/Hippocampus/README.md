# Hippocampus — долговременная память, архив источников и обучение

**Функция:** единый шлюз долговременной памяти `unified_memory`, приём и сортировка кандидатов, проверка архива исходных снимков, детерминированное разбиение корпуса обучения на learn/check, триаж записей по полкам памяти и чистая политика согласия на память.

## Код

- [`UnifiedMemoryGateway.php`](../../../AGI_php/src/Brain/Hippocampus/UnifiedMemoryGateway.php)
- [`SqlCandidateMemoryImporter.php`](../../../AGI_php/src/Brain/Hippocampus/SqlCandidateMemoryImporter.php)
- [`CandidateAdmissionPolicy.php`](../../../AGI_php/src/Brain/Hippocampus/CandidateAdmissionPolicy.php), [`CandidatePackageImporter.php`](../../../AGI_php/src/Brain/Hippocampus/CandidatePackageImporter.php)
- [`SourceSnapshotScanner.php`](../../../AGI_php/src/Brain/Hippocampus/SourceSnapshotScanner.php), [`SourceSnapshotCatalog.php`](../../../AGI_php/src/Brain/Hippocampus/SourceSnapshotCatalog.php), [`GitBlobShaVerifier.php`](../../../AGI_php/src/Brain/Hippocampus/GitBlobShaVerifier.php)
- [`LearningCorpusPartitioner.php`](../../../AGI_php/src/Brain/Hippocampus/LearningCorpusPartitioner.php)
- [`MemoryShelfClassifier.php`](../../../AGI_php/src/Brain/Hippocampus/MemoryShelfClassifier.php)
- [`MemoryConsentPolicy.php`](../../../AGI_php/src/Brain/Hippocampus/MemoryConsentPolicy.php) — процедура `memory.consent_policy`.
- [`TeacherSelfCheckEngine.php`](../../../AGI_php/src/Brain/Hippocampus/TeacherSelfCheckEngine.php) — процедура `memory.teacher_self_check`.

## Спецификации и отчёты

- [Перенос и аудит возможностей](MIR_WEB_TO_ITHINK_KNOWLEDGE_TRANSFER.md)
- [Спецификация безопасного SQL-адаптера](MIR_WEB_SQL_SNAPSHOT_ADAPTER_SPEC.md)
- [Ручной и PHP-алгоритм обработки SQL-снимков](RITA_KB_FULL_TRANSFER_MANUAL_ALGORITHM.md)
- [Классификация записей по полкам памяти](MEMORY_SHELF_CLASSIFICATION.md)
- [Политика согласия на память](MEMORY_CONSENT_POLICY.md)
- [Самопроверка учителя T1–T10](TEACHER_SELF_CHECK.md)
- [EXP-118 — контракты, согласие, ядро форм и цепочка](../FrontalLobe/EXP-118_CONTRACT_CONSENT_SHAPECORE_CHAIN_VALIDATION.md)
- [EXP-120 — абдукция, размышление, самопроверка учителя и гипотезы](../FrontalLobe/EXP-120_ABDUCTION_REFLECTION_TEACHER_HYPOTHESIS_VALIDATION.md)
- [EXP-106 — приём кандидатов](EXP-106_MIR_WEB_TRANSFER_VALIDATION.md)
- [EXP-108 — разбиение корпуса](EXP-108_MIR_WEB_CORPUS_PARTITIONER.md)
- [EXP-110 — полный снимок и пассивный импорт](EXP-110_RITA_KB_FULL_TRANSFER_PIPELINE.md)

## Архив источников

Манифест и байт-точный снимок: [`AGI_php/knowledge/source_snapshot/`](../../../AGI_php/knowledge/source_snapshot/README.md). В архив не включены приватная машинная память, runtime-состояние, секреты и временные каталоги.

## Связанные базовые файлы ядра

- [MemoryRepository.php](../../../AGI_php/src/Memory/MemoryRepository.php), [MemoryDatabase.php](../../../AGI_php/src/Memory/MemoryDatabase.php), [EpisodicBuffer.php](../../../AGI_php/src/Memory/EpisodicBuffer.php), [StructuredStore.php](../../../AGI_php/src/Memory/StructuredStore.php).
- [DocumentMemoryImporter.php](../../../AGI_php/src/Memory/DocumentMemoryImporter.php), [HypothesisMemoryRepository.php](../../../AGI_php/src/Memory/HypothesisMemoryRepository.php), [KnowledgeDependencyRepository.php](../../../AGI_php/src/Memory/KnowledgeDependencyRepository.php).
