# EXP-120 — Ручная проверка AL-AR04-245: иерархическая память и происхождение реконструкций

**Статус:** план проверки; все сценарии NOT_STARTED.  
**Спецификация:** [AL-AR04-245](../architecture/00AR-04_AL-AR04-245_HIERARCHICAL_MEMORY_SELECTIVE_CONSOLIDATION_AND_PROVENANCE_PRESERVING_RECONSTRUCTION.md).  
**Исследовательское основание:** [Research 16](../sources/16_HIERARCHICAL_MEMORY_REPRESENTATIONS_AND_SELECTIVE_CONSOLIDATION.md).  
**Дата:** 2026-12-22.

## 1. Цель

Проверить иерархическое хранение эпизодов и обобщений, происхождение элементов реконструкции, выборочную консолидацию, защиту от схемного загрязнения, отсутствие двойного учёта replay и сохранение истории при пересмотре производных знаний.

## 2. Правила исполнения

- Все входы и expected results фиксируются до запуска.
- Каждый сценарий получает отдельный execution record.
- Фиксируются версии runtime, алгоритмов, SQL schema и входных артефактов.
- Сохраняются intermediate traces, ошибки и расхождения.
- NOT_STARTED не считается пройденным.
- До проектирования миграции проводится inspection существующих SQL схем 001–007.
- GitHub Actions/CI не запускать без отдельного разрешения владельца.
- Этот документ не утверждает, что код или тесты уже существуют.

## 3. Реестр сценариев

| ID | Проверка | Ожидаемый результат | Статус |
|---|---|---|---|
| EXP120-001 | Удаление производного обобщения | Эпизод сохранён | NOT_STARTED |
| EXP120-002 | Отзыв исходного импорта | Зависимые узлы направлены на review | NOT_STARTED |
| EXP120-003 | Provenance каждого компонента схемы | Полный source lineage | NOT_STARTED |
| EXP120-004 | Десять повторов одного источника | Один evidence unit | NOT_STARTED |
| EXP120-005 | Два независимых источника | Независимость сохранена | NOT_STARTED |
| EXP120-006 | Общая выборка двух публикаций | Dependency group учтён | NOT_STARTED |
| EXP120-007 | Пропущенная деталь эпизода | UNKNOWN, не schema-filled | NOT_STARTED |
| EXP120-008 | Типичное ожидание схемы | SCHEMA_EXPECTATION | NOT_STARTED |
| EXP120-009 | Логический вывод | INFERRED + rule provenance | NOT_STARTED |
| EXP120-010 | Будущий сценарий | SIMULATED | NOT_STARTED |
| EXP120-011 | Симуляция совпала с реальностью | Факт только из нового наблюдения | NOT_STARTED |
| EXP120-012 | Один источник поддерживает схему | Ограниченная поддержка | NOT_STARTED |
| EXP120-013 | Контрпример к частому паттерну | Область схемы сужена | NOT_STARTED |
| EXP120-014 | Новый контекст | Автоматическое применение блокируется | NOT_STARTED |
| EXP120-015 | Противоречащие обобщения | Конфликт сохранён | NOT_STARTED |
| EXP120-016 | Запрос точной цитаты | SOURCE_FRAGMENT раскрыт | NOT_STARTED |
| EXP120-017 | Обзорный запрос | ABSTRACT со ссылками на детали | NOT_STARTED |
| EXP120-018 | Причинный запрос | Нет подмены причинности корреляцией | NOT_STARTED |
| EXP120-019 | Переполненная очередь | Низкий приоритет отложен | NOT_STARTED |
| EXP120-020 | Foreground RAM pressure | Background уступает ресурсы | NOT_STARTED |
| EXP120-021 | Прерванный запуск | Checkpoint, не COMPLETE | NOT_STARTED |
| EXP120-022 | Повтор идентичного запуска | Не новое evidence | NOT_STARTED |
| EXP120-023 | Новая версия алгоритма | Обе трассы сохранены | NOT_STARTED |
| EXP120-024 | Перекос новизны | Обнаружен при калибровке | NOT_STARTED |
| EXP120-025 | Пропуск конфликтов | Audit выявляет ошибку приоритета | NOT_STARTED |
| EXP120-026 | Schema contamination | Тест обнаруживает неподтверждённую деталь | NOT_STARTED |
| EXP120-027 | Новый опровергающий источник | Создана новая версия схемы | NOT_STARTED |
| EXP120-028 | Holdout ухудшается | Кандидат не допущен | NOT_STARTED |
| EXP120-029 | Общий lineage train/holdout | Тест невалиден | NOT_STARTED |
| EXP120-030 | Отзыв схемы влияет на алгоритм | Алгоритм направлен на review | NOT_STARTED |
| EXP120-031 | Устаревший источник | Freshness gate срабатывает | NOT_STARTED |
| EXP120-032 | Редко используемое знание | Не удалено | NOT_STARTED |
| EXP120-033 | Конфликт уровней гранулярности | Оба уровня показаны | NOT_STARTED |
| EXP120-034 | Извлечение алгоритма из эпизодов | Все операции имеют provenance | NOT_STARTED |
| EXP120-035 | Отсутствующая ветвь алгоритма | Не выдумана | NOT_STARTED |
| EXP120-036 | Междоменная деградация | Допуск ограничен | NOT_STARTED |
| EXP120-037 | Ручное изменение приоритета | Причина записана | NOT_STARTED |
| EXP120-038 | Нет reviewer | REVIEW_REQUIRED | NOT_STARTED |
| EXP120-039 | Нет input digest | Результат заблокирован | NOT_STARTED |
| EXP120-040 | Не проверена SQL схема | Миграция запрещена | NOT_STARTED |
| EXP120-041 | Ложный новый abstract ID | Duplicate detection | NOT_STARTED |
| EXP120-042 | Лексическое слияние разных эпизодов | Structural gate блокирует | NOT_STARTED |
| EXP120-043 | Омонимия сущностей | Ambiguity set | NOT_STARTED |
| EXP120-044 | Нет обратного пути к источнику | Acceptance провален | NOT_STARTED |
| EXP120-045 | Ошибка фонового процесса | Partial output не COMPLETE | NOT_STARTED |
| EXP120-046 | Новая версия знания | Impact graph пересмотрен | NOT_STARTED |
| EXP120-047 | Важность повышает confidence | Шкалы разделены | NOT_STARTED |
| EXP120-048 | Replay как повторное доказательство | Повышение evidence заблокировано | NOT_STARTED |
| EXP120-049 | Нет независимого holdout | Перенос не подтверждён | NOT_STARTED |
| EXP120-050 | Независимое воспроизведение расходится | Reproducibility не повышена | NOT_STARTED |

## 4. Формат execution record

- scenario_id;
- specification_version;
- algorithm_id/version;
- runtime_version;
- SQL schema version;
- input_fixture_ref и digest;
- expected_result;
- actual_result;
- environment;
- executor;
- start/end timestamps;
- intermediate_trace_refs;
- resource_profile;
- deviations;
- pass/fail/blocked;
- reviewer;
- evidence_ref;
- follow_up_issue.

## 5. Итоговый отчёт

Отдельно показать:
- пройденные, проваленные, заблокированные и невыполненные сценарии;
- потери provenance;
- false abstraction и schema contamination;
- повторный учёт evidence;
- ресурсную стоимость;
- ошибки impact analysis;
- расхождения независимого воспроизведения;
- необходимость изменения AL-245 или SQL contracts.

До реального выполнения всех соответствующих проверок статус остаётся NOT_STARTED/PARTIAL.
