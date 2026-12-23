# LimbicSystem — ценности, значимость и предпочтения

**Функция:** вычисление ценностного баланса по явным правилам и фактам без встроенного списка ценностей, без выбора действия и без выдачи полномочий; послойное разрешение мотивов и движущих причин по явным записям.

## Код

- [`ValueRuleEvaluator.php`](../../../AGI_php/src/Brain/LimbicSystem/ValueRuleEvaluator.php) — процедура `values.evaluate_rules`.
- [`MotiveResolver.php`](../../../AGI_php/src/Brain/LimbicSystem/MotiveResolver.php) — процедура `limbic.motive_resolve`.

## Спецификации и проверка

- [Вычисление ценностных правил](VALUE_RULE_EVALUATION.md)
- [Послойное разрешение мотива](MOTIVE_RESOLUTION.md)
- Тесты: `php AGI_php/tests/extended_brain_capabilities.php`, `php AGI_php/tests/planning_motive_consistency_revision_capabilities.php`
- Связанная базовая спецификация: [AL-AR04-108 — ценности и нормативный выбор](../../architecture/00AR-04_AL-AR04-108_UNIFIED_VALUE_PREFERENCE_FORMATION_NORMATIVE_CHOICE_GOVERNANCE.md)

## Связанные базовые файлы ядра

- [ConfidenceAssessor.php](../../../AGI_php/src/ConfidenceAssessor.php), [BeliefState.php](../../../AGI_php/src/BeliefState.php), [AffordanceModel.php](../../../AGI_php/src/AffordanceModel.php).
