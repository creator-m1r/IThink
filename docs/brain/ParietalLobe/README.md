# ParietalLobe — отношения, структура и количественные связи

**Функция:** обход графа отношений по кольцам, поиск ближайших путей и аналогий-кандидатов, явный реестр зависимостей схем, декомпозиция понятий и выравнивание слотов прототипов.

## Код

- [`KnowledgeGraphRingTraversal.php`](../../../AGI_php/src/Brain/ParietalLobe/KnowledgeGraphRingTraversal.php) — процедура `knowledge.graph_rings`.
- [`SqlSchemaDependencyRegistry.php`](../../../AGI_php/src/Brain/ParietalLobe/SqlSchemaDependencyRegistry.php) — разрешение данных к схемам только по явным декларациям.
- [`PartDecompositionEngine.php`](../../../AGI_php/src/Brain/ParietalLobe/PartDecompositionEngine.php) — процедура `parietal.decompose_concept`.
- [`PrototypeSlotAligner.php`](../../../AGI_php/src/Brain/ParietalLobe/PrototypeSlotAligner.php) — процедура `parietal.prototype_slot_align`.
- [`PrototypeSlotBinder.php`](../../../AGI_php/src/Brain/ParietalLobe/PrototypeSlotBinder.php) — процедура `parietal.prototype_slot_bind`.
- [`StructuralAnalogyEngine.php`](../../../AGI_php/src/Brain/ParietalLobe/StructuralAnalogyEngine.php) — процедура `parietal.structural_analogy`.

## Спецификации и проверка

- [EXP-109 — кольцевой обход графа](EXP-109_MIR_WEB_GRAPH_RING_TRAVERSAL.md)
- [Декомпозиция понятия](PART_DECOMPOSITION.md)
- [Выравнивание слотов прототипов](PROTOTYPE_SLOT_ALIGNMENT.md)
- [Связывание слотов прототипов](PROTOTYPE_SLOT_BINDING.md)
- [Структурная аналогия](STRUCTURAL_ANALOGY.md)
- [EXP-112 — структурные и прототипные возможности](../FrontalLobe/EXP-112_STRUCTURAL_AND_PROTOTYPE_VALIDATION.md)
- [EXP-114 — аналогия, слабые места, метарассмотр и связывание слотов](../FrontalLobe/EXP-114_ANALOGY_WEAKNESS_META_BIND_VALIDATION.md)
- Тесты: `php AGI_php/tests/graph_ring_traversal.php`, `php AGI_php/tests/sql_schema_dependency_registry.php`, `php AGI_php/tests/structural_and_prototype_capabilities.php`, `php AGI_php/tests/analogy_weakness_review_bind_capabilities.php`

## Связанные базовые файлы ядра

- [RelationNetwork.php](../../../AGI_php/src/RelationNetwork.php), [TopologyRelationType.php](../../../AGI_php/src/TopologyRelationType.php), [SpatialMap.php](../../../AGI_php/src/SpatialMap.php), [SpatialEntity.php](../../../AGI_php/src/SpatialEntity.php).
- [CoordinateFrame.php](../../../AGI_php/src/CoordinateFrame.php), [SpatiotemporalModel.php](../../../AGI_php/src/SpatiotemporalModel.php), [GeometryType.php](../../../AGI_php/src/GeometryType.php).
