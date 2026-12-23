# parity-luna: P04–P19

## Состояние

Очередь выполнена в пределах владения parity. Статусы относятся к фактам
этой рабочей папки, а не к целевой эквивалентности «на любых вопросах».

| Этап | Статус | Результат и доказательство |
| --- | --- | --- |
| P04 | done | `parity-luna.php` строит паспорт `rita-qwen-passport/1` и SHA-256 fingerprint. Включены config, tokenizer, веса, исполнитель, полный prompt, steps, penalty и stop. Изменение steps меняет fingerprint. |
| P05 | done | Подключён существующий Node `tokenizer-oracle.mjs`; проверяются ChatML-примеры, а не копируется его логика в PHP. SQL/PHP-слой отдельно помечен общим примитивом. |
| P06 | done | `recover.php` принимает только неотрицательные целые ID, различает special и байтовый токен, сохраняет hex и смещения, обрабатывает пустой ввод и отмечает неизвестность NFC при вводе только ID. |
| P07 | done | `corpus.php` хранит полный исходный документ одним фрагментом: CRLF, пустые строки, кодовые блоки и крайние пробелы не удаляются. В документе есть BLOB, sha256, размер, источник, model DB и fingerprint токенизатора. |
| P08 | done | Транзакции, внешние ключи и каскадные ссылки добавлены. `--check` повторно читает ID, сверяет токен с моделью, декодирует, проверяет текст, хеши, размеры и сборку документа; `roundtrip` не является основанием приёмки. |
| P09 | done | В `parity-luna.php` есть импортируемые `plEvidenceSchema`, `plEvidenceWrite`, `plEvidenceRead`. SQL-свидетельство связано с полным паспортом и запросом; чужой fingerprint не даёт exact replay. |
| P10 | partial | Точный прогон поддерживает несколько вопросов, output IDs, trace, параметры и первый различающийся шаг. Ограничение: текущий набор — пять фиксированных вопросов, многоходовая история ещё не отдельной структурой. |
| P11 | done | Проверены отрицательные/дробные/bool/null ID и пустой ввод. Повреждение корпуса ловится повторной проверкой; пути с пробелами передаются обычным аргументом. |
| P12 | done | `require parity-luna.php` не запускает CLI и не меняет cwd/глобальные настройки. PHP-интерфейс паспорта и SQL-свидетельств доступен импортом. |
| P13 | done | Отчёт содержит команды, ограничения, hashes и различие общего примитива/оракула. |
| P14 | done | Паспорт импорта проверяет доступность SQL, внешнего `raw/tokenizer.json`, `out/ds.sqlite`, config и executor; недоступность получает `unavailable`. |
| P15 | partial | Точный PHP backend доступен через read-only `qw_model.php` + `logic.php`/`mgForward` при наличии внешних весов. Самостоятельная поставка пока требует этого backend и внешней папки весов; скрытых Python/Node вызовов в генерации нет. |
| P16 | done | SQL-свидетельства содержат полный request, output IDs, passport, source и verification. Неполный паспорт не принимается `plEvidenceRead`. |
| P17 | partial | Поддержан delayed-сравнитель нескольких вопросов и `first_diff_step`/`stop_equal`; полная многоходовая отложенная выборка не заявляется. |
| P18 | done | Правила ограничены codec/tokenizer scope. Они не выводят поведение весов, неизвестное остаётся blocker/`needs_inference`; словарь не считается ответом модели. |
| P19 | partial | Локальные PHP-команды и контракт bench документированы ниже. Самостоятельный продукт без внешнего backend и доказанной скорости 50 000 output tok/s не поставлен. |

## P20–P25

| Этап | Статус | Результат и доказательство |
| --- | --- | --- |
| P20 | done (timeout/inconclusive) | PID `76315` проверен по владельцу и точной командной строке, затем остановлен только этот процесс через `SIGTERM` после 25:30. Exit 143, JSON результата пуст. Код `qwRun`/`mgForward` имеет цикл `pos < count(prompt)+steps` и выбор при `pos >= count(prompt)-1`: при `steps=0` выполняется весь prefill и фактически планируется один новый токен. Поэтому steps=0 не подтверждает output parity. |
| P21 | partial (timeout/inconclusive) | Один новый опыт: вопрос `arith`, один prompt, `steps=0` (= один фактически планируемый output), deadline 15 000 ms. Exit 124; diagnostics: `load_weights` завершён примерно за 1,1 с, `reference_start` начат, output count и first mismatch отсутствуют. Повтор не выполнялся. |
| P22 | done | Добавлен `parity-luna-backend.php` с импортируемыми PHP-функциями точного backend; runtime не требует Python/Node/облако. |
| P23 | not_run | Первый/последующие токены, EOS и multi-turn ждут завершения P20. Одинаковые веса у `qwRun` и `mgForward` — проверка двух реализаций, не независимый аудит исходного поставщика. |
| P24 | not_run | Профили новых выходных токенов не запускаются параллельно с текущим процессом. План — два коротких cold/warm прогона с wall time, peak memory, actual count и output tok/s только при совпадении ID. |
| P25 | partial | Интеграционный пример bench и контракт backend добавлены; точность ненулевой генерации и цель 50 000 output tok/s пока не подтверждены. |

## P26–P30

| Этап | Статус | Результат и доказательство |
| --- | --- | --- |
| P26 | done | Собственный PID `76315` подтверждён, завершён `SIGTERM` после 25:30, exit 143; timeout сохранён. Код показывает: `steps=0` — полный prefill и один запланированный выбор, а не ноль вычислений и не успех parity. |
| P27 | done | `Rita/tools/graph/parity-luna-data-manifest.json` содержит разрешённые пути, формат, размер, SHA-256 и `unavailable` для неизвестного. Внешние файлы не копировались. |
| P28 | done | В собственной подпапке получен SQL через существующие `graph.php build` и `unpack.php`; дублирующая архитектура не создана. Команды приведены ниже. |
| P29 | partial (timeout/inconclusive) | Один опыт `arith`, один полный ChatML prompt, `steps=0` (один фактически планируемый output), deadline 60 секунд. Exit 124 на `reference_start`; output ID, равенство и mismatch отсутствуют. Повтор не выполнялся. |
| P30 | partial | В backend реализован безопасный cache уже загруженного `(ds.sqlite, logic.php)` без изменения результата. Фактический профиль локализовал матоперации `qwRun` после загрузки; before/after output-token benchmark не проведён из-за timeout. 50 000 output tok/s не достигнуты. |

## Реальный источник эталона

Разрешённый путь найден в конфигурационных материалах проекта и проверен:

```text
/Users/sergejstepovoj/mir-models/qwen--qwen2.5-0.5b-instruct
/Users/sergejstepovoj/mir-models/qwen--qwen2.5-0.5b-instruct/out/ds.sqlite
/Users/sergejstepovoj/mir-models/qwen--qwen2.5-0.5b-instruct/raw/tokenizer.json
```

`port.json` подтверждает Qwen/Qwen2.5-0.5B-Instruct, ChatML, Apache-2.0,
stop `[151645,151643]` и penalty `1.1`. Это не недоступный эталон:
веса доступны для строгого локального прогона. `Rita/var/code/deepseek/*`
не изменялся; `qw_model.php` используется только как read-only существующий
PHP-адаптер эталона.

## Что реально сравнивалось

Локальный набор содержит пять вопросов: арифметика, русский текст, PHP-код,
Unicode/NFC и английский вопрос. Для каждого строится полный ChatML prompt,
сохраняются все входные ID, `steps` и `penalty`. Сравнение генерации означает:

```text
qwRun(weights, config, prompt_ids, steps)
    ↔
mgForward(weights, config, prompt_ids, steps, penalty)
```

Сравниваются output ID целиком, stop/eos-факт, первый diff-шаг и полный
`qw_trace` с нулевым допуском. SQL/PHP tokenizer и Node `tokenizer-oracle.mjs`
являются отдельной проверкой кодека; они не доказывают поведение весов.

## Команды

```bash
php -l Rita/tools/graph/parity-luna.php
php -l Rita/tools/graph/recover.php
php -l Rita/tools/graph/corpus.php
node --test Rita/tests/graph-parity-luna.test.mjs

php Rita/tools/graph/parity-luna.php --json \
  --oracle-model=/Users/sergejstepovoj/mir-models/qwen--qwen2.5-0.5b-instruct \
  --weights-out=/Users/sergejstepovoj/mir-models/qwen--qwen2.5-0.5b-instruct/out \
  --evidence-db=Rita/var/graph/luna-parity/evidence.sqlite
```

Корпус:

```bash
php Rita/tools/graph/corpus.php --build \
  --db=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/model.sqlite \
  --rules=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/rules.sqlite \
  --corpus=Rita/var/graph/luna-parity/parity-corpus.txt \
  --out=Rita/var/graph/luna-parity/corpus.sqlite
php Rita/tools/graph/corpus.php --check \
  --db=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/model.sqlite \
  --corpus=Rita/var/graph/luna-parity/corpus.sqlite
```

SQL из разрешённого исходника для morph/bench:

```bash
php Rita/tools/graph/graph.php build \
  --model=/Users/sergejstepovoj/mir-models/qwen--qwen2.5-0.5b-instruct \
  --db=Rita/var/graph/luna-parity/qwen-graph.sqlite --force
php Rita/tools/graph/unpack.php \
  --db=Rita/var/graph/luna-parity/qwen-graph.sqlite \
  --out=Rita/var/graph/luna-parity/unpacked
```

`out/ds.sqlite` — SQL-представление весов внешнего разрешённого порта. В
папке внешнего порта нет `model.sqlite`: это не потеря весов и не повод
выдумывать файл. `unpacked/model.sqlite` — отдельный экспорт tokenizer/graph
слоя, полученный `unpack.php`; его происхождение и hash находятся в manifest.

## Контракт для bench

Запрос должен содержать `passport_fingerprint`, полные `prompt_ids`,
`steps`, `penalty`, stop/eos и состояние разговора. Ответ обязан содержать
`output_ids`, `source`, `verification`, `first_diff_step` и различать
`exact_replay`, `reference_model`, `needs_inference`. Отсутствующий backend —
`blocker`, не rule-hit. Скорость измеряется только в `output_tokens_per_second`
с раздельными cold/warm, новыми/повторными вопросами и проверкой ID.

### Импортируемый PHP backend

```php
require_once 'Rita/tools/graph/parity-luna-backend.php';
$backend = parityLunaBackendLoad(
    '/Users/sergejstepovoj/mir-models/qwen--qwen2.5-0.5b-instruct/out',
    'Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/logic.php'
);
$outputIds = parityLunaBackendGenerate($backend, $promptIds, 1, 1.1);
```

Сигнатуры:

- `parityLunaBackendLoad(string $weightsOut, string $logicPath): array`
- `parityLunaBackendGenerate(array $backend, array $promptIds, int $steps, float $penalty = 1.1, string $tracePath = ''): array`
- `parityLunaBackendArmDeadline(int $milliseconds, string $diagnosticPath): void`
- `parityLunaBackendContract(): array`

`promptIds` — полный ChatML prompt как integer ID. `steps=0` означает ноль
новых шагов после prefill и не заменяет проверку `steps>0`. При отсутствии
весов или `mgForward` backend бросает исключение, а не выдумывает ответ.
Deadline backend/runner возвращает exit 124 и сохраняет промежуточную стадию.

## Ограничения

- Паспорт и веса существуют, но это ещё не самостоятельный переносимый пакет:
  backend зависит от существующего read-only PHP-адаптера и внешнего `out`.
- Совпадение конечной выборки не доказывает общей эквивалентности.
- Токенизатор, merges, морфологические кандидаты и кэш не заменяют веса или
  позиционно-зависимое состояние.
- Цель 50 000 output tok/s не достигнута и не измерялась этим исполнителем.
- Общие журналы, `deterministic.php`, `solo-queue.php`, `morphcache.php` и
  `Rita/var/code/deepseek/*` не изменялись. Commit не создавался.

## Диагностика P20–P21 и освобождение ресурса

Сохранены собственные артефакты:

```text
Rita/var/graph/luna-parity/pid-76315-before.txt
Rita/var/graph/luna-parity/pid-76315-after.txt
Rita/var/graph/luna-parity/process-timeout-utc.txt
Rita/var/graph/luna-parity/short-run-diagnostics.json
Rita/var/graph/luna-parity/short-run-output.json
```

В `short-run-diagnostics.json`:

```json
{"status":"timeout","deadline_ms":15000,"stage":"reference_start",
 "question":"arith","timeout_signal":"SIGALRM","elapsed_ms":15004}
```

Реальный bottleneck локализован не в токенизаторе: `qwLoad`/инициализация
закончились, затем PHP reference backend выполнял полный prompt через 24 слоя
и матричные операции. При `steps=0` это всё равно не пустой проход. Раннер
теперь поддерживает `--deadline-ms`, `--diagnostics`, `--question` и
`--max-questions`, пишет промежуточную стадию и завершает опыт с кодом 124.
Ресурс после SIGTERM/timeout освобождён; чужие процессы и данные не удалялись.
