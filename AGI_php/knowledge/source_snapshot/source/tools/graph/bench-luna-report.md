# bench-luna — воспроизводимый стенд

Дата замера: `2026-11-20`, PHP `8.5.10`, macOS. Стенд добавлен отдельными
файлами и не меняет `Rita/var/code/deepseek/*`, память Риты или журналы.

## Что измеряется

`bench-luna.php` запускает `deterministic.php` дочерним процессом:

* `tokenization` — точная токенизация, обратное декодирование и круговой ход без
  морфемного кэша;
* `cache` — тот же проход с `morph.sqlite`, отдельно видны `cache_hits` и
  `unknown_words`;
* `cold_seconds` — новый PHP-процесс на один вопрос;
* `hot_batch_seconds` — один новый процесс, пять вопросов JSONL batch. Это
  горячий внутри процесса batch, а не прогрев весов;
* `cold_max_rss_bytes` и `hot_max_rss_bytes` — максимум RSS дочернего процесса
  через macOS `/usr/bin/time -l`;
* `roundtrip_ok` и `deterministic_ok` — техническая правильность слоя;
* `model_call_required` — только сигнал, что детерминированный слой оставил
  пробелы модели. Это не вызов модели и не качество ответа.

Классы вопросов в текущем коротком наборе: факт, арифметика, определение,
неизвестное слово, сравнение.

## Команда

```bash
php Rita/tools/graph/bench-luna.php --json
php Rita/tests/bench-luna.test.php
```

Пути можно заменить:

```bash
php Rita/tools/graph/bench-luna.php \
  --db=.../model.sqlite --rules=.../rules.sqlite --morph=.../morph.sqlite \
  --limit=5 --json
```

### Фактический замер

Команда по умолчанию использовала:

```text
Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/model.sqlite
Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/rules.sqlite
Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/morph.sqlite
```

| слой | cold, с | hot batch, с | cold RSS | hot RSS | roundtrip | deterministic | cache hits | unknown |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| tokenization | 0.168586 | 0.171266 | 126631936 | 126943232 | 5/5 | 5/5 | 0 | 0 |
| cache | 0.172220 | 0.174713 | 126926848 | 127139840 | 5/5 | 5/5 | 7 | 13 |

Это один короткий прогон, а не статистически устойчивый benchmark:
планировщик, файловый кэш ОС и фоновые процессы не контролируются.

## Фактическая генерация модели

По умолчанию **не запускается**: `generation.status=not-run`. Для явного
короткого испытания нужен уже подготовленный порт и ограничение шагов:

```bash
php Rita/tools/graph/bench-luna.php \
  --model-out=/path/to/qwen-port --model-steps=1 --json
```

При этом стенд сообщает только wall time, RSS, код завершения и хвост вывода
`qwen.php`. Скорость токенов в секунду генерации намеренно не вычисляется из
скорости токенизации, ChatML-шаблона или числа `steps`. Долгие весовые прогоны
не выполнялись.

## Ограничения и смысловые предостережения

* Технический `roundtrip` не означает правильность ответа на вопрос.
* `deterministic_ok` означает отсутствие проверенных пробелов слоя, а не
  истинность факта, арифметики или определения.
* `model_call_required` показывает необходимость внешней генерации, но модель
  этим стендом не вызывается.
* Морфемный кэш эвристичен: известная форма, корень-кандидат или попадание
  кэша не означает известный ответ и не превращается в факт знания.
* Без явного `--model-out` метрики фактической генерации и качества ответа
  недоступны; это зафиксировано, а не заменено оценкой по шаблону.
* Память измеряется только для дочернего PHP-процесса на данном macOS;
  RSS настоящих весов, GPU-память и пиковая память внешнего рантайма не
  измеряются.

## B04–B13

| этап | статус | команда/основание | ограничение |
| --- | --- | --- | --- |
| B04 | done | `deterministic.php --json`: `codec_verified=true`, `answer_verified=false`, новый вопрос → `needs_inference` | ответ не доказывается словарём |
| B05 | done | replay с несовпадающим identity не выбирается; совпадающий identity → `exact_replay` | reference/rita адаптеры не предоставлены |
| B06 | partial | `--replay` — внедряемый JSON-интерфейс; morph читается из SQLite | API соседних дорожек пока не имеет подтверждённого общего вызова |
| B07 | done | JSONL читается через `fgets`; пустая и битая строки дают отдельную структурированную ошибку | строки ограничены ресурсами PHP, общий лимит строки не задан |
| B08 | partial | solo-queue больше не принимает `orphan`/`roundtrip` как единственный gate, pipeline проверяет JSON-поля | часть legacy-проверок остаётся текстовой из-за CLI соседей |
| B09 | partial | lock-файл, атомарная запись `.tmp → rename`, timeout 300 с, cap лога 64 KiB | полноценное возобновление по уже завершённым задачам ещё не реализовано |
| B10 | partial | monotonic, cold/warm, p50/p95, RSS и stage ns присутствуют | replay/prefill/decode модели: `unavailable`/`not_run` |
| B11 | partial | пять классов вопросов и технический hit/roundtrip разделены | семантическая верность без backend недоступна |
| B12 | partial | lazy загрузка данных один раз на процесс, полный prompt сохраняется | prefix/KV переиспользование не интегрировано |
| B13 | partial | этот отчёт и команды ниже | сквозной ответ исходной модели требует backend/весов |

## B14–B19: локальный PHP + SQL продукт

Добавлен единый вход `Rita/tools/graph/bench-luna-cli.php`. Он не требует
Node, Python, облака или сервиса во время исполнения:

```bash
php Rita/tools/graph/bench-luna-cli.php check
php Rita/tools/graph/bench-luna-cli.php prepare \
  --out=Rita/var/graph/luna-bench/product.sqlite \
  --model-db=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/model.sqlite \
  --rules=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/rules.sqlite \
  --morph=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/morph.sqlite
php Rita/tools/graph/bench-luna-cli.php ask \
  --db=Rita/var/graph/luna-bench/product.sqlite \
  --text="Что такое вода?"
php Rita/tools/graph/bench-luna-cli.php bench \
  --db=Rita/var/graph/luna-bench/product.sqlite
```

Фактически выполнено:

* `check`: PHP `8.5.10`, `pdo_sqlite=true`, `mbstring=true`, network `not used`;
* `prepare`: `product.sqlite`, schema `bench-luna-product/1`, replay records `0`;
* `ask`: `codec_verified=true`, `route=needs_inference`,
  `answer_verified=false`, `model_call_required=true`;
* `bench --repeat=3`: для tokenization cold p50/p95 `0.179894/0.185984`
  с, hot `0.176427/0.180477` с, RSS до `127385600` байт; для cache cold
  `0.180294/0.182691` с, hot `0.182291/0.183594` с, RSS до `127582208` байт.

| этап | статус | достигнуто | не достигнуто |
| --- | --- | --- | --- |
| B14 CLI | partial | единый check/prepare/ask/bench, SQL-манифест и replay | точный новый ответ без PHP-прохода весов |
| B15 установка | done | локальная проверка расширений и атомарная подготовка SQLite | импорт весов в SQL не выполняется этим CLI |
| B16 fallback | done | полный исходный текст и `input_ids` сохраняются; леммы не подменяют prompt; blocker виден | внешний reference backend не подключён |
| B17 скорость | partial | cold/warm, p50/p95, RSS, отдельные технические стадии | `50000` выходных токенов/с не достигнуто и не заявляется; новые decode токены не измерены |
| B18 приёмка | partial | изменение хэша model/rules/morph блокирует продукт; повреждённая база не принимается | полноценный deferred backend-пакет не выполнен |
| B19 поставка | partial | инструкция и фактические команды находятся здесь | исходная модель как автономный генератор ответов не доказана |

Итог по целям продукта: **точность — частично**, только для
подтверждённого replay; **самостоятельность — частично**, CLI локален, но
новая генерация требует доступного PHP backend и весов; **скорость — не
достигнута**, измерены только кодек/морфология, а не новые выходные токены.
`50000` — цель для отдельного доказанного пути, не результат чтения SQL,
ChatML или токенизации.

## B20–B30

Parity подтвердил локальные веса Qwen и PHP-путь `qwRun ↔ mgForward`.
`bench-luna-cli.php prepare` принимает единый manifest с раздельными путями
`model_db`, `rules`, `morph`, `model_root`, `weights_out` и `logic`, сохраняет
passport fingerprint и хэши. Наличие файла backend само по себе не считается
готовностью: проверяются `ds.sqlite`, `logic.php`, fingerprint и хэши.

| этап | статус | evidence / ограничение |
| --- | --- | --- |
| B20 | partial | опубликованный parity report подтверждает реальные веса; первый запуск упёрся в `128M`, собственный CLI переведён на `12G`; итоговый весовой прогон выполняется одним процессом |
| B21 | done | `ask` вызывает только PHP worker `bench-luna-backend.php`, внутри `qwRun` и `mgForward`; Node/Python/API не нужны |
| B22 | done | `prepare` создаёт связанную `product.sqlite` с manifest model/rules/weights/passport, не отдельную replay-демо |
| B23 | partial | новый путь сохраняет ненулевые output IDs и bl_replay; exact replay проверяется полным prompt + passport identity; финальный повторный прогон ожидает завершения текущего worker |
| B24 | partial | worker считает output count, total wall time, TTFT и RSS; decode throughput недоступен без per-token timer; cold/warm p50/p95 для generation ещё не выполнены |
| B25 | partial | рецепт ниже; точность/автономность разделены, 50000 не заявлены |
| B26 | done | единый manifest допускает разные пути БД и проверяет доступность рабочего вывода, а не только наличие файла |
| B27 | partial | parity backend интегрирован; morph product/interpreter API опубликованы, но product/2 не подключён в один runtime без подтверждённой совместимой версии |
| B28 | partial | runtime PHP-only, full history/settings в prompt и identity, fail-closed hashes; worker timeout 300 с и log cap 64 KiB |
| B29 | not_run | согласованный новый+replay прогон нельзя завершить до текущего единственного worker; второй тяжёлый процесс не запускается |
| B30 | partial | один рецепт и матрица ниже; фактический разрыв скорости появится только после завершённого generation measurement |

### Рецепт

```bash
php Rita/tools/graph/bench-luna-cli.php check
php Rita/tools/graph/bench-luna-cli.php prepare \
  --out=Rita/var/graph/luna-bench/product-qwen.sqlite \
  --model-root=/Users/sergejstepovoj/mir-models/qwen--qwen2.5-0.5b-instruct \
  --weights-out=/Users/sergejstepovoj/mir-models/qwen--qwen2.5-0.5b-instruct/out \
  --logic=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/logic.php \
  --model-db=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/model.sqlite \
  --rules=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/rules.sqlite \
  --morph=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/morph.sqlite \
  --steps=4 --penalty=1.1
php Rita/tools/graph/bench-luna-cli.php ask \
  --db=Rita/var/graph/luna-bench/product-qwen.sqlite \
  --steps=4 --penalty=1.1 --text="Сколько будет 2 + 2?"
php Rita/tools/graph/bench-luna-cli.php bench \
  --db=Rita/var/graph/luna-bench/product-qwen.sqlite
```

`ask` сохраняет полный ChatML prompt и IDs; неизвестные слова не вырезаются.
Повтор того же вопроса при неизменных history/settings/weights должен идти
через `exact_replay`; изменение любого отпечатка даёт miss или blocker.

### Матрица финальных требований

| требование | статус | evidence |
| --- | --- | --- |
| автономность runtime | partial | PHP/SQLite worker, сеть не используется; веса пока внешняя локальная папка |
| реальный импорт | done | `prepare` manifest связывает model/rules/morph/weights/passport |
| новый ответ | partial | parity worker подготовлен и ограничен 4 steps; результат текущего процесса ещё не зафиксирован |
| token parity | partial | worker сравнивает `qwRun` и `mgForward` полными output IDs |
| exact replay | done (контракт) | `bl_replay` ключуется полными input IDs + passport identity |
| 50000 output tok/s | not achieved | decode timer отсутствует; bottleneck — загрузка весов/CPU PHP, численный разрыв не выдумывается |
