# Сравнение отчётов проверки по случаям

**Отдел:** Cerebellum (точное процедурное исполнение, контроль регрессий).  
**Код:** [`EvaluationRunComparator.php`](../../../AGI_php/src/Brain/Cerebellum/EvaluationRunComparator.php).  
**Процедура runtime:** `cerebellum.quality_compare` версии `1.0.0`.  
**Источник переноса:** [`RitaQuality.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/evaluate/RitaQuality.php).  
**Тест:** `php AGI_php/tests/council_quality_impasse_intuition_capabilities.php`.

## Назначение

Строгая нормализация представленного отчёта проверки и по-случайное сравнение базового и кандидатного отчётов. Улучшение на одних случаях не скрывает регресс на других. Внешние отчёты не подтверждают происхождение и не разрешают активацию; повреждённый отчёт не становится успешной проверкой.

## Формат отчёта (`ithink-quality-run/1`)

`{format, suite:{id,hash,evaluator_hash,total}, environment:{runtime,platform,storage,budget}, artifact_hash, complete:bool, cases: list<{id,status}>}`

Требования `normalize`:
- `format` точный; `cases` — список, не более `MAX_CASES = 500`; `complete` — bool;
- `suite.id` — `/^[A-Za-z0-9_.:-]{1,80}$/`; `hash`, `evaluator_hash`, `artifact_hash` — 64 hex-символа нижнего регистра;
- `suite.total` — целое `1..500`;
- `environment.runtime/platform/storage` — непустые строки до 80 знаков; `budget` — целое `1..10000000`;
- каждый случай: `id` — `/^[A-Za-z][A-Za-z0-9_.:-]{0,79}$/`, уникальный; `status ∈ {pass, fail, error, skipped}`;
- `count(cases) <= total`, а при `complete=true` — строго равно `total`;
- результат: `cases` — карта `id => status`, отсортированная по `id` (`ksort SORT_STRING`); остальные поля нормализованы.

## Сравнение `compare({base, candidate})`

Каждый отчёт предварительно проходит `fromStored`: принимается как исходный отчёт со списком случаев, так и сохранённая карта `id => status`; затем выполняется `normalize` (повторная проверка, повреждение → исключение).

1. Результат по умолчанию: `verdict='insufficient_evidence'`, `source='submitted_reports'`, `verified=false`, `activation_allowed=false`.
2. Если `suite` или `environment` не совпадают → `not_comparable`, причина `different_suite_or_environment`.
3. Если наборы ключей случаев различаются → `not_comparable`, причина `different_cases`.
4. Подсчитать `baseline_passed` и `candidate_passed`; для каждого случая:
   - статус не из `{pass, fail}` у любой стороны → `incomplete[]`;
   - `pass → fail` → `regressed[]`;
   - `fail → pass` → `improved[]`.
5. Итог:
   - одинаковый `artifact_hash`, но разные случаи → `inconsistent`, причина `same_artifact_different_results`;
   - есть регресс → `regressed`, причина `case_regression`;
   - неполный запуск (`complete=false` или есть `incomplete`) → вердикт остаётся `insufficient_evidence`, причина `incomplete_run`;
   - есть улучшения → `improved`, причина `no_regressions_on_reported_cases`;
   - иначе → `equal`, причина `no_case_improved`.

## Выход

- `normalize`: нормализованный отчёт.
- `compare`: `ithink-quality-comparison/1` с `verdict`, `reason`, `suite`, `baseline_artifact`, `candidate_artifact`, `improved`, `regressed`, `incomplete`, `baseline_passed`, `candidate_passed`, `total`, `source='submitted_reports'`, `verified=false`, `activation_allowed=false`.

Процедура `cerebellum.quality_compare`: `operation ∈ {normalize, compare}`.

## Ошибки и ограничения

- Любое нарушение формата/хеша/имени/дубликата/количества → `InvalidArgumentException`.
- Сравнение не проверяет подлинность отчётов и не выполняет активацию изменений; это явная граница источника.
- Вход не мутируется; результат детерминирован.
