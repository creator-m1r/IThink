# OccipitalLobe — восприятие и зрение

**Функция:** перцептивные и зрительные возможности единого мозга: распознавание силуэта по явным шаблонам/контурам и интерпретация визуальной сцены по явным таблицам правил. Изображения не декодируются; результаты остаются кандидатами.

## Код

- [`SilhouetteRecognizer.php`](../../../AGI_php/src/Brain/OccipitalLobe/SilhouetteRecognizer.php) — процедура `occipital.silhouette_recognize`.
- [`VisualSceneInterpreter.php`](../../../AGI_php/src/Brain/OccipitalLobe/VisualSceneInterpreter.php) — процедура `occipital.interpret_scene`.
- [`ShapeCoreAverager.php`](../../../AGI_php/src/Brain/OccipitalLobe/ShapeCoreAverager.php) — процедура `occipital.shape_core`.

## Спецификации и проверка

- [Распознавание силуэта](SILHOUETTE_RECOGNITION.md)
- [Интерпретация визуальной сцены](VISUAL_SCENE_INTERPRETATION.md)
- [Ядро форм и скользящее среднее](SHAPE_CORE_AVERAGING.md)
- [EXP-116 — восприятие, дроби и трансформ](../FrontalLobe/EXP-116_PERCEPTION_FRACTION_TRANSFORM_VALIDATION.md)
- [EXP-118 — контракты, согласие, ядро форм и цепочка](../FrontalLobe/EXP-118_CONTRACT_CONSENT_SHAPECORE_CHAIN_VALIDATION.md)
- Тесты: `php AGI_php/tests/perception_fraction_transform_capabilities.php`, `php AGI_php/tests/contract_consent_shapecore_chain_capabilities.php`

## Связанные базовые спецификации

- [01. Получение информации и разбор на леммы](../../human-thought-algorithms/01_INPUT_AND_LEMMAS.md)
- [AL-AR04-114 — восприятие и распознавание](../../architecture/00AR-04_AL-AR04-114_UNIFIED_PERCEPTION_SENSORY_TRANSDUCTION_FEATURE_EXTRACTION_OBJECT_RECOGNITION_GOVERNANCE.md)
- [AL-AR04-115 — мультимодальная привязка](../../architecture/00AR-04_AL-AR04-115_UNIFIED_MULTISENSORY_CAUSAL_BINDING_RELIABILITY_WEIGHTED_INTEGRATION_AND_SOURCE_SEGREGATION_GOVERNANCE.md)

## Связанные базовые файлы ядра

- [ObservationModel.php](../../../AGI_php/src/ObservationModel.php), [ObservationRecord.php](../../../AGI_php/src/ObservationRecord.php), [ObservationCandidate.php](../../../AGI_php/src/ObservationCandidate.php), [ObserverCapability.php](../../../AGI_php/src/ObserverCapability.php).
