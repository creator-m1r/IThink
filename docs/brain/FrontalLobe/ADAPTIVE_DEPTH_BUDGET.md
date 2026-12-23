# Адаптивный бюджет глубины размышления

**Отдел:** FrontalLobe (исполнительный контроль и распределение когнитивного усилия).  
**Код:** [`AdaptiveDepthBudget.php`](../../../AGI_php/src/Brain/FrontalLobe/AdaptiveDepthBudget.php).  
**Процедура runtime:** `executive.depth_budget` версии `1.0.0`.  
**Тест:** `php AGI_php/tests/extended_brain_capabilities.php` (локально PASS).

## Назначение

Преобразует выбранный уровень глубины (`fast`, `normal`, `deep`, `max` по умолчанию) в явные числовые бюджеты, переданные как данные. Значение `0` означает отсутствие явного ограничения и представляется как `unlimited=true, effective=null`. Неизвестный уровень откатывается к объявленному `default_level`; отсутствие бюджета для итогового уровня — ошибка, а не догадка.

## Вход и выход

`resolve(string $level, array $budgets, array $levels = [...], string $defaultLevel = 'normal'): array`

- `budgets`: `уровень => {ключ_бюджета => целое >= 0}`;
- `levels`: непустой список уникальных непустых строк, содержит `defaultLevel`;
- все ключи бюджета — непустые строки; значения — неотрицательные целые.

Выход `ithink-adaptive-depth-budget/1`: `requested_level`, `resolved_level`, `fallback_applied`, `default_level`, `levels`, `budget_keys` (отсортированы), `budgets` (`raw`, `unlimited`, `effective`), `interpretation`, `resource_authorization_granted=false`.

## Алгоритм

1. Проверить `levels`, уникальность, наличие `defaultLevel`.
2. Проверить, что каждый ключ `budgets` объявлен в `levels`, каждое значение — массив непустых ключей с целыми `>= 0`.
3. `resolvedLevel = in_array(level, levels) ? level : defaultLevel`.
4. Если `budgets[resolvedLevel]` отсутствует — `InvalidArgumentException`.
5. Для каждого ключа по алфавиту: `unlimited = (raw === 0)`, `effective = raw === 0 ? null : raw`.
6. Вернуть отчёт; внешние полномочия и ресурсы не предоставляются.

## Ошибки

`INVALID_LEVELS`, `DUPLICATE_LEVEL`, `UNDECLARED_BUDGET_LEVEL`, `INVALID_BUDGET_KEY`, `INVALID_BUDGET_VALUE`, `MISSING_BUDGET_FOR_RESOLVED_LEVEL` (классы исключений — `InvalidArgumentException`).
