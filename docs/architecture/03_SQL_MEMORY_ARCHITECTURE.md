# IThink SQL Memory Core v1 — архитектура долговременной памяти

**Статус:** первая исполняемая архитектурная основа; локальное выполнение ещё не подтверждено.  
**Назначение:** отделить знания ИИ от исходного кода и обеспечить единое долговременное SQL-хранилище для PHP runtime.

## 1. Основной принцип

Программный код отвечает за операции над памятью, а не за хранение постоянно растущего содержания знаний.

Запрещённая модель:
- факты и определения в PHP-константах;
- списки знаний в PHP-массивах, которые выступают рабочей базой;
- предметные правила, добавляемые через новые ветви switch/case;
- алгоритмы и навыки, жёстко вшитые в runtime как каталог содержимого;
- ручное копирование накопленных эпизодов из SQL обратно в PHP-файлы.

Целевая модель:
- PHP: соединение, транзакции, проверки, сериализация, поиск, чтение, запись, миграции;
- отдельные файлы: SQL-схемы, инфраструктурная конфигурация, инструкции и импортные seed-пакеты;
- SQL: все динамически накапливаемые знания и опыт.

Добавление нового факта, понятия, правила, источника, эпизода или алгоритма не требует изменения исполняемого PHP-кода. Новые типы знаний требуют изменения схемы только тогда, когда для них действительно нужна новая специализированная таблица или индексируемые поля.

## 2. Слои памяти

### 2.1 Рабочая память процесса

Краткоживущие данные одного cognitive tick: текущая цель, активное окно внимания, промежуточные кандидаты, состояние маршрутизации и незавершённые вычисления. Они могут оставаться в оперативной памяти и сбрасываться согласно алгоритму цикла.

### 2.2 Эпизодическая долговременная память

Каждый завершённый или прерванный tick записывает эпизод в `memory_episodes`: время, номер тика, контекстный хеш, статус, полный сериализованный след и content hash. Эпизоды не перезаписываются. Исправление интерпретации создаёт связанное новое знание или отдельную запись, но не меняет исторический эпизод.

### 2.3 Семантическая долговременная память

Знания представлены общим идентификатором в `memory_records` и неизменяемыми версиями в `memory_record_versions`. Специализированные типовые таблицы хранят индексируемые проекции:
- `memory_concepts` — понятия и определения;
- `memory_facts` — факты, предикаты, объекты и интервалы применимости;
- `memory_rules` — правила, условия, область действия и статус проверки;
- `memory_algorithms` — контракты входа, последовательности операций, выходные контракты;
- `memory_skills` — версии спецификаций компетенций и навыков.

Полное содержание каждой редакции остаётся в `memory_record_versions.content_json`; специализированная таблица не заменяет полную версию.

### 2.4 Контекст и происхождение

- `memory_namespaces` — области/пространства знаний;
- `memory_sources` — первичные источники;
- `memory_record_sources` — связь знания с источниками и ролью источника;
- `memory_episode_sources` — связь эпизодов с источниками их импорта или наблюдения;
- `memory_evidence` — отдельные фрагменты доказательств, локаторы и оценка;
- `memory_relations` — явные связи между знаниями;
- `memory_observations` — наблюдения;
- `memory_hypotheses` — гипотезы и их статусы;
- `memory_events` — журнал операций памяти;
- `memory_schema_migrations` — версия установленной структуры.

Отсутствие источника не должно заменяться выдуманной ссылкой. Отсутствие доказательств и неизвестный статус должны храниться как неизвестность, а не как подтверждение.

## 3. Табличная структура

| Таблица | Назначение | Историческая политика |
|---|---|---|
| memory_namespaces | Области знаний | Справочник |
| memory_sources | Источники | Append-only |
| memory_records | Текущая проекция записи | Обновляется только указатель версии и статус |
| memory_record_versions | Полные версии знаний | Append-only |
| memory_concepts | Индексируемые понятия | Проекция текущей версии |
| memory_facts | Структурированные факты | Проекция текущей версии |
| memory_rules | Семантические правила | Проекция текущей версии |
| memory_algorithms | Алгоритмы | Проекция текущей версии |
| memory_skills | Навыки | Проекция текущей версии |
| memory_relations | Связи | Append-only |
| memory_record_sources | Связи с источниками | Append-only |
| memory_evidence | Доказательства | Append-only |
| memory_episodes | Эпизоды | Append-only |
| memory_observations | Наблюдения | Append-only |
| memory_hypotheses | Гипотезы | Append-only на уровне записей |
| memory_events | Журнал операций | Append-only |
| memory_schema_migrations | Версии схемы | Идемпотентный реестр миграций |

## 4. Версионирование

1. Новая запись создаёт `memory_records` и версию 1 в `memory_record_versions`.
2. Пересмотр добавляет версию N+1.
3. Старые версии не обновляются и не удаляются; это дополнительно запрещают SQLite triggers.
4. `memory_records.current_version` указывает на актуальную версию.
5. Каждая версия имеет canonical JSON и SHA-256 content hash.
6. Каждая операция записи создаёт событие в `memory_events`.
7. Хеш payload события подтверждает целостность payload при проверке, но v1 ещё не является внешне подписанной цепочкой доверия.

## 5. Конфигурация и размещение

- `AGI_php/config/memory.php` содержит только драйвер, путь к БД и busy timeout.
- `database/schema/001_memory_core.sql` — отдельный файл структуры SQL.
- По умолчанию рабочая БД: `AGI_php/var/memory/ithink.sqlite`.
- SQLite-файл, WAL и SHM не должны попадать в Git.
- Путь к базе можно изменить конфигурацией без изменения кода.
- SQLite выбран как начальный локальный backend; интерфейс доступа изолирован в MemoryRepository, чтобы позднее добавить другой SQL backend без переноса предметных знаний в PHP.

## 6. Импорт прежней памяти

`AGI_php/knowledge/rules/rules.json` и `episodes/episodes.json` сохранены как исторические seed-файлы. `MemoryBootstrap` переносит их в SQL:
- правила — в `memory_records`, версии и `memory_rules`;
- эпизоды — в `memory_episodes`;
- повторный импорт не должен создавать повторные записи.

CLI импортирует seed-пакет автоматически только при полностью пустой SQL-памяти. Для ручной установки предусмотрен `php bin/memory-init.php`. После первичного импорта runtime не использует JSON как рабочую память. Файлы seed сохраняются до отдельной сверки переноса и резервного копирования.

## 7. Подключение к Engine

- CLI открывает SQL БД и создаёт MemoryRepository.
- Engine получает репозиторий через `memoryRepository` dependency injection.
- EpisodicBuffer сохраняет эпизоды в `memory_episodes` и читает их из SQL.
- StructuredStore сохраняет правила как versioned records и читает текущие активные/кандидатские записи из SQL.
- `Engine::reset()` очищает только временное состояние цикла; долговременная SQL-память сохраняется.
- Unit tests и изолированные вызовы могут передать Engine без MemoryRepository и получить in-memory test adapter. Это не production режим CLI.

## 8. Границы текущей реализации

- Первая версия использует SQLite/PDO.
- Поиск — простой SQL LIKE по заголовку и JSON-представлению; семантический индекс, векторный поиск и ассоциативное извлечение не заявляются.
- Слияние/консолидация, забывание, компрессия, рабочая память с бюджетом и автоматическое извлечение понятий не реализуются этим слоем.
- Внешнее резервное копирование и восстановление не реализованы.
- Таблицы специализированных знаний созданы; API typed projections v1 обслуживает concept/fact/rule/algorithm/skill, остальные записи хранятся как versioned memory_records.
- Старый HistoricalKnowledgeRepository остаётся специализированным append-only lineage ledger. Его объединение с SQL Memory Core — отдельная миграция, не скрытая в этом этапе.
- Наличие кода и тестовых assertions не означает, что PHP lint или тесты выполнены.

## 9. Инварианты

- Новое знание не должно требовать редактирования PHP-файлов.
- Знания и опыт не должны жить только в файлах исходного кода.
- Никакая старая версия не удаляется при пересмотре.
- Кандидат не становится подтверждённым автоматически.
- Любое утверждение сохраняет статус проверки, область применимости и происхождение.
- Временное состояние tick не следует путать с долговременной памятью.
- Ошибка SQL-записи должна быть явной; нельзя молча переключаться на volatile memory.


## 10. Repository document memory and source-preserving ingestion

Migration `002_memory_documents.sql` adds:
- `memory_documents`: stable document identity by repository-relative path and current-version pointer;
- `memory_document_versions`: full immutable text, SHA-256, source row, repository ref, optional Git blob SHA, line/byte counts, identity extraction JSON, metadata, importer version;
- `memory_document_ingestion_runs`: append-only run manifest and import outcome.

A changed file appends a new document version. The current pointer may advance, but old text, hashes and source references remain immutable. The document source row is separately retained in `memory_sources`.

The explicit `DocumentMemoryImporter` scans Markdown and TXT files under selected repository-relative roots. By default it scans `docs/` and `skills/`. It preserves complete text, classifies document families, computes SHA-256, and runs the existing read-only `DocumentIdentityExtractor`. Identity results remain unresolved; filename candidates and body mentions are not promoted to declarations or canonical identity decisions.

Repository inventory snapshot dated 2026-12-19 found 684 Markdown/TXT candidates under `docs/` and `skills/`:
- 357 architecture documents;
- 151 human-thought algorithm documents;
- 104 experiment records;
- 48 skill-package documents;
- 24 other documents (development, governance, principles, roadmap, sources, skill registry/templates).

This is a repository tree inventory only. It does not mean the documents have already been imported into a local SQLite database. Run explicitly from a local checkout:
`php bin/memory-import-docs.php`

The importer does not automatically extract every paragraph into facts or algorithms. Full text is first preserved as a source document. A later extraction stage must create typed knowledge records with exact document-version references, provenance, claim boundaries, verification status, counterevidence and human review. No document text is automatically treated as true, executable, or validated.
