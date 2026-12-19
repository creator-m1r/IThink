# Verification Checklist — IThink Knowledge Base

Этот чек-лист используется для верификации базы знаний и правильности работы AGI_php.

## 1. Синтаксис JSON файлов

```bash
# rules.json
php -r 'json_decode(file_get_contents("knowledge/rules/rules.json"), true); echo "OK\n";'

# episodes.json
php -r 'json_decode(file_get_contents("knowledge/episodes/episodes.json"), true); echo "OK\n";'

# knowledge_base.json
php -r 'json_decode(file_get_contents("knowledge/knowledge_base.json"), true); echo "OK\n";'
```

## 2. Структура правил (rules.json)

- [ ] Всего правил: **8**
- [ ] Активных правил: **4** (status == "active")
- [ ] Кандидатских правил: **4** (status == "candidate")
- [ ] У каждого правила есть: `rule`, `conditions`, `status`, `boundary`, `source`, `created`, `verification`

## 3. Структура эпизодов (episodes.json)

- [ ] Всего эпизодов: **4**
- [ ] Активных эпизодов: **1** (status == "active")
- [ ] Кандидатских эпизодов: **3** (status == "candidate")
- [ ] У каждого эпизода есть: `episode_id`, `timestamp`, `tick`, `goal`, `sense`, `workspace_active`, `processor`, `action`, `error`, `resolution`, `status`, `boundary`, `verification_status`

## 4. Запуск тестов AGI_php

```bash
cd /Users/sergejstepovoj/Desktop/IThink/AGI_php
php tests/run.php
```

Ожидаемый результат:
```
=== Results: 181 passed, 0 failed ===
```

## 5. Проверка вертикального среза (00BC §6)

```bash
php bin/ithink.php slice --output text
```

Ожидаемый результат:
- Contract: PASS
- Audit: PASS
- Diagnosis: PASS
- Candidate: предложение дельты модели
- Holdout: MAE baseline и candidate
- Governance: PENDING (активное состояние не меняется без одобрения)
- Limits: зафиксированы

## 5. Проверка Batch-2 среза (slice2)

```bash
php bin/ithink.php slice2 --output text
```

Ожидаемый результат (после исправления вывода):

```
Contract: COMPATIBLE
Audit: 1 events
Diagnosis: OK
Candidate: LC-s2-gain-1
Holdout MAE baseline: n/a (synthetic) candidate: LC-s2-gain-1
Governance: UNKNOWN (active unchanged without approval: yes)
```

## 6. Проверка демо-последовательности

```bash
php bin/ithink.php demo
```

Ожидаемый результат: 3 тика без ошибок, последний тик показывает `error: OpenGL контекст создан`.

## 7. Проверка тика с пользовательскими леммами

```bash
php bin/ithink.php tick --goal "Тест знаний" \
  --lemmas '[{"id":"L-1","formulation":"Тестовая лемма","type":"F","source":"knowledge"}]'
```

Ожидаемый результат: корректный JSON-ответ с полями `tick`, `goal`, `sense`, `workspaceActive`, `processor`, `predict`, `act`, `error`, `confidence`, `stop_condition`, `episodeId`, `learnNotes`.

## 8. Проверка соответствия спецификациям

- [ ] StructuredStore правила соответствуют `docs/human-thought-algorithms/14_COMPLEMENTARY_MEMORY_AND_LEARNING.md`
- [ ] EpisodicBuffer эпизоды соответствуют `docs/human-thought-algorithms/14_COMPLEMENTARY_MEMORY_AND_LEARNING.md`
- [ ] AL-107 Episode Linking соответствует `docs/human-thought-algorithms/107_EPISODE_LINKING_AND_SITUATION_CONTINUITY_ACROSS_GAPS.md`
- [ ] AL-139 Self-Model записи соответствуют `docs/experiments/32_AL139_*.md`

## 9. Критерий успеха

Все пункты выше пройдены → **Knowledge Base VERIFIED**.
