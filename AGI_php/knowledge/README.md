# IThink Knowledge Base — Инструкции по запуску и проверке

Эта база знаний организует работу кода AGI_php согласно спецификациям IThink
(recipes 00, 11, 12, 13, 14, 15, 63, 103, 107–129, 130–138, AL-139).

## Структура

```
knowledge/
├── knowledge_base.json      — индекс и описание компонентов базы
├── rules/                    — правила для StructuredStore (14)
│   └── rules.json
├── episodes/                 — эпизоды для EpisodicBuffer (14)
│   └── episodes.json
└── reports/                  — инструкции по верификации
    └── verification_checklist.md
```

## Запуск

### 1. Базовые тесты

```bash
cd /Users/sergejstepovoj/Desktop/IThink/AGI_php
php tests/run.php
```

Ожидаемый результат: **181 passed, 0 failed**.

### 2. Один тик (tick)

```bash
php bin/ithink.php tick --goal "Почему не создаётся OpenGL контекст?" \
  --lemmas '[{"id":"L-1","formulation":"OpenGL контекст не создаётся","type":"O","source":"log.txt"}]'
```

### 3. Демо (встроенная последовательность тиков)

```bash
php bin/ithink.php demo
```

### 4. Вертикальный срез (00BC §6, AL-74/75/85/86/106/108/109/110/111/112/128/129)

```bash
php bin/ithink.php slice --output text
```

### 5. Batch-2 срез (AL-107..127 на одном тике)

```bash
php bin/ithink.php slice2 --output text
```

Ожидаемый результат (после исправления вывода):

```
=== IThink Batch2 Slice (AL-107..127 chain, Engine tick) ===
Contract: COMPATIBLE
Audit: 1 events
Diagnosis: OK
Candidate: LC-s2-gain-1
Holdout MAE baseline: n/a (synthetic) candidate: LC-s2-gain-1
Governance: UNKNOWN (active unchanged without approval: yes)
Limits: synthetic scenario only — ...
```

## Проверка знаний базы

1. Проверить JSON-файлы на синтаксис (`php -r 'json_decode(file_get_contents(...))'`).
2. Убедиться, что `rules.json` содержит 8 правил (4 активных, 4 кандидатских).
3. Убедиться, что `episodes.json` содержит 4 эпизода (3 кандидатских, 1 активный).
4. Убедиться, что проверка базы через `php tests/run.php` даёт 181 passed, 0 failed.
5. Убедиться, что вертикальный срез даёт PASS для всех шагов и активное состояние системы не меняется без одобрения.

## Связанные спецификации

- `docs/human-thought-algorithms/00_MVP_CYCLE.md`
- `docs/human-thought-algorithms/14_COMPLEMENTARY_MEMORY_AND_LEARNING.md`
- `docs/human-thought-algorithms/107_EPISODE_LINKING_AND_SITUATION_CONTINUITY_ACROSS_GAPS.md`
- `docs/human-thought-algorithms/111_METACOGNITIVE_PROCESS_OBSERVABILITY_AND_SELF_AUDIT.md`
- `PROPOSALS/recipes/195_...md` (пример дополнения)


## Граница между seed-файлами и рабочей памятью (SQL Memory Core)

Начиная с SQL Memory Core v1, этот каталог не является рабочим хранилищем памяти ИИ.

- `rules/rules.json` и `episodes/episodes.json` — исторические seed-файлы для однократного первоначального импорта.
- Импорт выполняется командой `php bin/memory-init.php` либо автоматически при первом запуске CLI, если SQL-память полностью пуста.
- После импорта рабочие чтение и запись эпизодов и семантических правил выполняются через SQLite.
- Изменения знаний в рабочем режиме не должны записываться обратно в эти JSON-файлы.
- `knowledge_base.json` — описательный индекс старого пакета, а не runtime-база и не источник истины о текущем количестве знаний.
- Повторный запуск импорта не создаёт дубликаты эпизодов и правил.
- Эти файлы сохраняются как исходный материал миграции; удалять их до отдельного аудита переноса запрещено.

Основная рабочая база по умолчанию: `AGI_php/var/memory/ithink.sqlite`. Она исключена из Git и должна резервироваться отдельной процедурой.
