# morph-luna: отчёт M04–M25

Статусы отражают выполненные действия, а не предполагаемый результат будущих
прогонов. Общие журналы не менялись; коммит не выполнялся.

| Этап | Статус | Реализация и основание | Не закрыто |
| --- | --- | --- | --- |
| M04 | done | Аудит legacy `morphcache.php`: позиции слов были локальными относительно `trim`-абзаца; `UNIQUE(source_id,start_byte,end_byte)` сталкивался между абзацами; `ORDER BY id DESC` выбирал последнюю запись; повторный build не удалял старые источники. Исправлено добавлением абсолютного смещения фрагмента. | Полный воспроизводимый корпусный прогон не выполнен: подходящей model/rules пары в рабочем каталоге не найдено. |
| M05 | partial | `morph-luna-cache.php` использует отдельный протокол `morph-luna-cache/1`, identity модели/правил и точный hash входа; чтение старой схемы не объявляется совместимым. | Миграция legacy `mc_*` намеренно не выполняется автоматически; требуется отдельный операторский импорт. |
| M06 | partial | `mlMorphLookup()` read-only читает настоящие `rita_lemma` и `rita_lemma_cand`, возвращает `source/status`; отсутствующие таблицы дают `unavailable`. | Полный разбор словоформ через `rita_ending`, исключения и парадигмы не подменён упрощённым SQL; нужен снимок/адаптер `RitaMemory` для полного анализа. |
| M07 | partial | Сохраняются все аффиксные кандидаты и `ambiguous`; candidate не становится confirmed. Словарь отделён от корня/основы/BPE. | Полные граммемы, чередования и омонимия требуют настоящего `RitaMorphAnalysis`, не реализованы в lazy read-only адаптере. |
| M08 | done | `morph-luna-discovery.php` раздельно обрабатывает discovery/held-out и пишет SQL-кандидаты для частот/n-грамм, суффиксных парадигм и энтропии продолжений с метриками/происхождением. | Прогон на корпусах не выполнен (`not_run`); кандидаты не объявлены доказанными правилами. |
| M09 | partial | Полный вход кэшируется вместе с NFC, pre-tokenizer, special, leading-space кусками и BPE ids; отдельные морфемы не конкатенируются. Identity меняет ключ. | Ограничитель размера/TTL и измерение cold/warm на реальном кодеке ещё не закрыты. |
| M10 | done | `mlLookup()` выполняет read-only exact lookup без загрузки `tokenizer.php`, `textlayers.php` или весов; miss возвращается явно. | Проверка на тяжёлом production-кодеке не выполнена. |
| M11 | done | Импортируемые `mlOpen`, `mlLookup`, `mlCachedEncode`, `mlMorphLookup` имеют `morph-luna/api/1`, различают hit/miss, ошибки identity и `model_call_required=true`. | Интеграция с `bench` не выполнялась: файл bench принадлежит другой дорожке. |
| M12 | not_run | Подготовлены тестовые инварианты cold/hot, identity invalidation, API и read-only morphology. | Нет численных cold/warm, покрытия, p50/p95, размера/памяти, corruption/concurrency и held-out метрик. |
| M13 | partial | Документированы API, команды, ограничения и неподтверждённые проверки; новые файлы имеют префикс `morph-luna`. | Следующий агент должен прогнать реальные model/rules/corpus и отдельно оценить benchmark. |
| M14 | done | `morph-luna-product.php` импортирует доступные `ux_token`, `ux_merge`, special/byte-данные, морфологические строки и optional replay JSONL в версионированную SQL-базу `morph-luna/product/2` с происхождением. Веса и генерация явно `unavailable`. | Реальный импорт не выполнен: доступный model.sqlite не найден в рабочей копии. |
| M15 | done | SQL-схема содержит rules, prerequisites, results, evidence, status, morphology и structure; PHP не содержит ответов на вопросы. | Полный набор production-свидетельств не загружен. |
| M16 | partial | Импортёр компилирует повторяющиеся двух- и трёхграммы исходных token ids в `mlp_structure`, сохраняя BPE-границы. | Не доказано, что это сокращает вычисления; размер и экономия не измерены. |
| M17 | done | `morph-luna-interpreter.php` проверяет версию базы, exact replay identity/input, применяет только совпавшие предпосылки и выдаёт trace/miss; альтернативы не схлопываются. | Rule-result путь пока возвращает свидетельства правил, а не генерацию модели. |
| M18 | partial | `morph-luna-product-check.php` подготовлен для held-out сравнения полных output ids и трассы первого маршрута/miss. | Held-out прогон не выполнен; статистическая поддержка не объявлена эквивалентностью. |
| M19 | partial | Переносимая поставка, команды импорта/проверки, capability passport и контракт bench добавлены в собственные файлы. | Фактические покрытие, память, размер, p50/p95 и 50000 output tok/s не измерены. |
| M20 | done | Проверен cwd и точный проектный путь `Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/`; найдены и integrity-checked `model.sqlite`/`rules.sqlite`/`morph.sqlite`. Реальный импорт выполнен потоково: 151665 токенов, 151387 merges, 43 rules, 1346 morphology rows. | Passport fingerprint parity не был выдуман; веса не копировались. |
| M21 | partial | `morph-luna-parity-adapter.php` принимает опубликованный `rita-qwen-passport/1` и evidence DB, различает `available_from_parity`, доступность morph-сессии и отсутствие callable morph backend. Parity-файлы не изменялись. | Паспорт parity не был прочитан как JSON-артефакт: опубликован только отчёт; fingerprint/evidence rows в morph не импортированы. |
| M22 | partial | Реальная product/2 база импортирована дважды; `PRAGMA integrity_check=ok`, `foreign_key_check` пуст, counts/checksums совпали: 151665/151387/43/1346, размер 87855104 bytes. | Конкурентное чтение и искусственная порча не испытывались. |
| M23 | partial | На реальном `verify.json` (input `[151643]`, expected output `[89012]`) exact replay честно дал miss из-за недоступной полной identity; 43 candidate rules получили `candidate_rejected`, rule result не выдан. | Настоящий exact hit невозможен без parity evidence DB/fingerprint; equivalence rules не доказана. |
| M24 | partial | Held-out пакет из реального `verify.json`: 1 новый вопрос, exact hits 0, misses 1, coverage 0, false rule hits 0. SQL replay cold 267750 ns / 3734.8 ops/s, warm 9333 ns / 107146.7 ops/s, peak 2097152 bytes, DB 87855104 bytes. | Это операции replay, не output tokens; generation и 50000 output tok/s не измерялись. |
| M25 | done | `morph-luna-bench-adapter.php` публикует один build/open/query контракт, принимает product/2, отклоняет несовместимую схему без data-loss migration; реальный open=ok и replay/rule queries возвращают явные маршруты. | Bench-файлы не менялись; parity backend не подключён к morph. |

## Файлы

- `Rita/tools/graph/morphcache.php` — только исправление абсолютных локальных
  смещений legacy-фрагментов.
- `Rita/tools/graph/morph-luna-cache.php` — версионированный cache/API,
  identity, lazy lookup и read-only адаптер словаря.
- `Rita/tools/graph/morph-luna-discovery.php` — исследовательские кандидаты и
  held-out метрики в отдельной SQL-базе.
- `Rita/tools/graph/morph-luna-product.php` — конвертер переносимой SQL-базы
  `morph-luna/product/2`.
- `Rita/tools/graph/morph-luna-interpreter.php` — PHP-интерпретатор exact
  replay/rule miss с трассой.
- `Rita/tools/graph/morph-luna-product-check.php` — held-out проверка полных
  output ids.
- `Rita/tools/graph/morph-luna-parity-adapter.php` — read-only адаптер
  опубликованного parity-паспорта и SQL-свидетельств.
- `Rita/tools/graph/morph-luna-measure.php` — ограниченный измеритель SQL
  replay/rule path, не генерации модели.
- `Rita/tools/graph/morph-luna-bench-adapter.php` — build/open/query
  адаптер для общего bench-контракта.

## Выполненные локальные проверки

- `php -l` для всех шести PHP-модулей и legacy `morphcache.php` — успешно.
- `php Rita/tests/morph-luna-cache.test.php` — `morph-luna cache: ok`.
- На синтетической SQLite-базе импортёр вернул `morph-luna/product/1` и
  корректно пометил `weights`/`generation` как `unavailable`.
- На той же базе интерпретатор для отсутствующего replay вернул
  `needs_inference` и `exact_replay_miss`.
- Повторный синтетический импорт после добавления transaction/checksum прошёл.
- Реальный импорт в `Rita/var/graph/luna-morph/qwen-product.sqlite` и
  повторное открытие прошли; product/2 не использует synthetic counts.
- Реальный held-out input/output из проектного `verify.json` проверен как miss:
  без полной identity exact replay запрещён.
- Ограниченное cold/warm измерение SQL replay выполнено; это не throughput
  генерации.
- `Rita/tests/morph-luna-cache.test.php` — подготовленные проверки API и
  схемы.

## Команды

```bash
php -l Rita/tools/graph/morphcache.php
php -l Rita/tools/graph/morph-luna-cache.php
php -l Rita/tools/graph/morph-luna-discovery.php
php Rita/tests/morph-luna-cache.test.php
php Rita/tools/graph/morph-luna-cache.php --cache=Rita/var/graph/luna-morph/morph-luna.sqlite --check
php Rita/tools/graph/morph-luna-discovery.php --discovery=... --heldout=... --out=...
php Rita/tools/graph/morph-luna-product.php --model=... --morph=... --rules=... --answers=... --out=...
php Rita/tools/graph/morph-luna-interpreter.php --db=... --input-ids='[...]' --identity='{}'
php Rita/tools/graph/morph-luna-product-check.php --db=... --heldout=... --out=...
```

## Ограничения

- Морфологические леммы, корни и признаки не заменяют BPE ids и не гарантируют
  эквивалентный вывод модели.
- `candidate` и cache hit не означают подтверждённую морфологию.
- Недоступная identity — ошибка `identity_unavailable`, а не пустой отпечаток.
- Не заявляется скорость пятьдесят тысяч токенов в секунду: замера нет.
- Неизвестное слово не получает словарную лемму от longest-affix.
- SQL-кэш не пишет в постоянную память Риты и не загружает веса.
- Словарь, tokens и merges — только представленные данные; они не являются
  полным архивом знаний или весами исходной модели.
- Exact replay требует полного совпадения input ids и identity; похожий вопрос
  является miss.
- `rule_result` сохраняет область применения и свидетельство, но не является
  ответом модели.
- Цель пятьдесят тысяч выходных токенов в секунду не достигнута и не измерена;
  кэширование и SQL replay не считаются генерацией новых выходных токенов.
- Итоговая цель самостоятельного продукта с теми же ответами исходной модели:
  **частично** — SQL-конвертер, identity, replay и miss-контракты готовы;
  точное новое воспроизведение и `50000 output tok/s` не доказаны.
