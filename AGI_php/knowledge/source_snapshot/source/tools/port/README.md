# Порт открытых моделей на CPU — инструменты

Принцип и лицензии — [Rita/docs/96-PORTING-OPEN-MODELS.md](../../docs/96-PORTING-OPEN-MODELS.md). Коротко: только
разрешающие лицензии (MIT, Apache 2.0 и подобные), модель остаётся работой авторов, LICENSE и README лежат рядом,
ответы подписаны моделью. Это подстройка под наше железо, не пиратство.

## Одна команда

```bash
php Rita/tools/port.php install Qwen/Qwen2.5-0.5B-Instruct
```

Делает по порядку: проверку лицензии → скачивание со сверкой SHA-256 (`hf-fetch.sh`, 8 потоков) → базу знаний SQL
(нейроны, настройки, словарь) → сборку исполнителей C++ и Swift → самопроверку («What is 12 * 7?», скорость).
Модель ложится в `~/mir-models/<имя>/` (`raw/` — LICENSE, README, настройки авторов; `out/` — база; `bin/` —
исполнители; `port.json` — паспорт: чья модель, лицензия, шаблон разговора, слова-остановки).

```bash
php Rita/tools/port.php ask qwen--qwen2.5-0.5b-instruct "Напиши функцию на PHP, которая суммирует массив"
php Rita/tools/port.php ask qwen--qwen2.5-0.5b-instruct "…" --engine=swift --steps=300 --threads=10
php Rita/tools/port.php list
php Rita/tools/port.php serve qwen--qwen2.5-0.5b-instruct --port=8770   # служба: модель в памяти, ask идёт через неё
```

Служба для сайта: `GET http://127.0.0.1:8770/gen?ids=<номера>&steps=200&penalty=1.1&stop=151645,151643` →
`{"ids":[…],"seconds":…}`; номера и текст — PHP-токенизатор (`txEncode` / `txDecode` из `ds_text.php`). Запросы
выполняются по одному (очередь — у системы); загрузка модели — один раз при запуске.

## Три исполнителя — одна программа, одни данные

| Исполнитель | Файл | Зачем | Qwen2.5-0.5B на M4 Pro |
| --- | --- | --- | --- |
| PHP | `Rita/var/code/deepseek/qw_model.php` (Рита собирает из шифра `Rita/learn/deepseek/7-qwen.cipher`) | эталон, листинг команд, поиск причины ошибки | ~13,5 с на токен |
| C++ быстрый (`--fast`, по умолчанию) | `Rita/tools/port/mir_run.cpp` | рабочая скорость: float32, 16 частичных сумм (NEON / AVX), BF16 в памяти | ~56 ток/с, 1,3 ГБ |
| C++ точный (`--exact`) | тот же файл | бит в бит с PHP | ~20 ток/с, 2,5 ГБ |
| Swift | `Rita/tools/port/mir_run.swift` | то же для приложений Apple | ~19 ток/с |

Быстрый режим детерминирован (один вход — один выход на одной машине: порядок сложения задан), но с PHP совпадает
«почти всегда», а не бит в бит: float32 вместо double. Проверено: ответ из 150 токенов совпал с точным режимом номер
в номер. PHP с JIT (`-d opcache.enable_cli=1 -d opcache.jit=tracing -d opcache.jit_buffer_size=128M`) быстрее лишь
в 1,2 раза — остаётся эталоном.

Все трое читают одну базу (`ds_config`, `ds_part`, `ds_neuron`, `ds_value`) и считают одинаково: числа double, сумма
слева направо, нейроны одной части делятся между ядрами — **выход совпадает бит в бит** (проверка: одинаковые номера
токенов). C++ и Swift принимают номера токенов, словарь и шаблон разговора — у `port.php` (PHP-токенизатор
`ds_text.php`, шифр `4-text`).

Сборка вручную:

```bash
clang++ -O2 -std=c++17 -o mir_run Rita/tools/port/mir_run.cpp -lsqlite3 -lpthread
swiftc -O -o mir_run_swift Rita/tools/port/mir_run.swift
./mir_run ~/mir-models/<имя>/out --ids=… --steps=50 --threads=10 --penalty=1.1 --stop=151645,151643
```

## Что поддержано

- Устройство llama / qwen2 / mistral (плотные слои, внимание GQA, сдвиги q/k/v, поворот половинами), веса BF16 и F32.
- DeepSeek V2 / V3 (внимание MLA, эксперты, FP8) — пока только PHP: `php Rita/tools/deepseek.php` (шифр `2-model`).
- Старый формат llama2.c (stories15M) — `php Rita/tools/tiny.php`: листинг, свёртка, декомпиляция в PHP, сверка с run.c.

## Если помощник ошибся

1. Повторить тот же вопрос — ответ детерминирован, ошибка воспроизводится.
2. Сравнить исполнители (`--engine=php` и `cpp`): разные номера — ошибка порта, ищется по листингу PHP; одинаковые — это
   предел самой модели (так, «фунция» вместо «функция» у 0.5B — её уровень, не порт).
3. Ошибку порта — в `Rita/docs/LIMITS.md` и исправление в шифре или исполнителе, с повторной сверкой.

## Памятка: работать самому (без Claude)

| Что | Команда |
| --- | --- |
| включить модели для OpenCode | `sh Rita/tools/port/opencode.sh` → в OpenCode модель «Порт моделей на CPU (МИР) → Qwen2.5-0.5B-Instruct» |
| спросить из терминала | `php Rita/tools/port.php ask qwen--qwen2.5-0.5b-instruct "вопрос"` |
| поставить другую модель | `php Rita/tools/port.php install Qwen/Qwen2.5-1.5B-Instruct` (Apache 2.0, ~3 ГБ; умнее), затем `sh Rita/tools/port/opencode.sh qwen--qwen2.5-1.5b-instruct` |
| список моделей | `php Rita/tools/port.php list` |
| остановить службы | `pkill -f mir_run; pkill -f port/openai.php` |
| перенос R1 (идёт сам) | ход — `tail ~/mir-deepseek/log.txt`; перезапуск после сна или ошибки — `nohup caffeinate -i sh Rita/tools/deepseek-all.sh ~/mir-deepseek/raw ~/mir-deepseek/out 20 >> ~/mir-deepseek/log.txt 2>&1 &` (готовое пропускается) |
| gpt-oss-20b: после скачивания сам переносится и включается (`~/mir-models/openai--gpt-oss-20b/after.log`); в OpenCode — агент **oss-researcher** (`~/.config/opencode/agent/oss-researcher.md`): ищет открытые модели и алгоритмы через браузер, проверяет гипотезы, пишет `Rita/docs/97-OSS-RESEARCH-LOG.md` | |
| gpt-oss-20b (Apache 2.0, качается, ~13,8 ГБ) | ход — `tail ~/mir-models/openai--gpt-oss-20b/fetch.log`; перезапуск — `nohup caffeinate -i sh ~/mir-models/openai--gpt-oss-20b/fetch.sh >> ~/mir-models/openai--gpt-oss-20b/fetch.log 2>&1 &`; исполнитель C++ (эксперты 32 по 4, MXFP4, внимание с «приёмниками») — следующий шаг |
| R1 (на паузе с 18.11, 2 файла в базе) | продолжить — команда строкой выше про перенос R1 |
| V2-Lite (на паузе) | `nohup caffeinate -i sh Rita/tools/deepseek-all.sh ~/mir-v2lite/raw ~/mir-v2lite/out 20 deepseek-ai/DeepSeek-V2-Lite 4 keep >> ~/mir-v2lite/log.txt 2>&1 &` (лучше после R1 или вместо — канал один) |

Ограничения: малые модели (0.5B, 1.5B) ошибаются в фактах и счёте — это их уровень (проверено: три исполнителя
дают одно и то же). Инструменты OpenCode (правка файлов, команды) такой модели не по силам — для разговора и черновиков.
R1 на этом ноутбуке целиком не поместится (~28 файлов из 163 до остановки по месту) и в C++ пока не запускается —
исполнитель DeepSeek (MLA, эксперты, FP8) для C++ — следующий шаг.
