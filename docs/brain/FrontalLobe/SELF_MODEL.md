# Самомодель по опыту и навыкам

**Отдел:** FrontalLobe (метакогнитивная сводка).  
**Код:** [`SelfModelEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/SelfModelEngine.php).  
**Процедура runtime:** `frontal.self_model` версии `1.0.0`.  
**Источник переноса:** [`RitaSelfModel.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/core/conscious/RitaSelfModel.php).  
**Тест:** `php AGI_php/tests/counterfactual_selfmode_workspace_design_capabilities.php`.

## Назначение

Строит сводку сильных и слабых классов задач по явным счётчикам калибровки, выдаёт код речи и подстановки для шаблона, а также находит доступный навык по леммам запроса с учётом объявленных портов и опыта.

## Вход

- `operation`: `summary | say_code | vars | skills | skill`.
- `calibration_state`: `map<key_name, counters>`, где `counters` — счётчики событий `SelfReliabilityCalibrator` (`first_pass`, `progress`, `repaired`, `blocked`, `human_fixed`, `lab_confirmed`).
- `weights`: необязательное переопределение весов калибратора.
- `min_cases`: целое, по умолчанию 1.
- `task_labels`: `map<код, человекочитаемое имя>` (код получается снятием префикса `task:`/`goal:`).
- `skills`: список `{id, port, task, note, cue, n?}`; `ports`: карта доступных портов; `lemmas`: список лемм.

## Операции

- **summary**: строки калибровки с `n >= max(1, min_cases)`; если пусто — `{strong:null, weak:null, keys:0, cases:0, reliable:0}`. Пул сильного/слабого — строки с `n >= 3` (если таких нет — все отфильтрованные); `strong` — первая, `weak` — последняя в порядке калибратора (надёжность по убыванию, затем ключ). `reliable` — число строк с надёжностью `>= 0.85`.
- **say_code**: `self.weak.none` при пустой сводке, иначе `self.weak`.
- **vars**: подстановки `strong`, `strong_pct`, `strong_n`, `weak`, `weak_pct`, `weak_n`, `keys`, `cases`, `reliable`; имена — из `task_labels` или код без префикса, проценты — целое `round(100·reliability)`, все значения строки.
- **skills**: строки навыков сортируются по `n`, затем `id`; остаются только те, чей `port` есть в `ports`; возвращаются `{id, port, task, note, cue}`.
- **skill**: все группы `cue` (разделитель `;`) должны иметь хотя бы один вариант (разделитель `|`, trim) среди лемм в нижнем регистре. Для первого подходящего навыка ищется калибровка `task:<task>`: возвращается навык + `n` (0, если опыта нет) и `reliability` (`null`, если опыта нет). Если нет доступного навыка — `null`.

## Выход

Формат `ithink-self-model/1`; `world_mutated=false`, `truth_verified=false`.

## Ошибки и ограничения

- Неверные типы, неизвестная операция, некорректные счётчики/навыки/порты → `InvalidArgumentException`.
- Реестр портов и навыки передаются явно; интроспекция кода и БД не выполняются.
- Надёжность — описательная статистика прошлого опыта, не гарантия будущего результата.
