# Интуиция Риты — отчёт исполнителя (solo-конвейер, D-240k)

## Задача
Сделать интуицию Риты настоящей: по готовой части текста (событие `typing`) предсказывать вероятную тему и вид
вопроса, поднимать готовый ответ из памяти с его настоящим статусом или честно отвечать, что зацепиться не за что.
Догадка — всегда `hypothesis`, знанием не становится, опыт не пишет; работа — в новых модулях, без правки
`RitaDeduce.php` и `31-DEDUCE.md`.

## Сделано
- **Событие `typing`.** `RitaThink::think` пропускает `event: typing` настоящим путём: `reply` пуст, `input_kind` и
  `act` — `typing`, рядом `intuition`; эпизод не пишется, обучение не запускается. `POST /rita/think` принимает
  `event: typing` и отдаёт `intuition`. CLI: `rita-chat --event=typing --json`.
- **Слой интуиции.** `Rita/brain/reasoning/RitaIntuition.php` — `guess()` → `rita-intuition/1`: `status`, `topics`,
  `subject`, `likely` (до пяти: `kind`, `label`, `basis`, точная дробь `score`, `evidence`, `topic`,
  `status: hypothesis`, `prepared`), `hint`, `branch`. Основания по силе: слова вопроса → свой опыт сеанса →
  сходные случаи опыта ближайшего рода → типичные поля класса → связи графа → аналогия. Готовый ответ — только
  через `RitaWorld::relations()`, с настоящим статусом и посылками.
- **Данные.** `Rita/kb/99-brain-intuition.sql`: строка `layer.estimate.intuition`, виды `intuition.kind`, готовые слова
  `intuition.word`, карты `intuition.query`/`rel`/`prepare`, шаблоны `hint`, пропуски `skip`.
- **Проводка.** `Rita/brain/api/RitaEngineRouter.php` (допуск `typing`, поле `intuition`),
  `Rita/tools/fill-helper.php` (событие и `intuition` для проверок).
- **Документация.** `Rita/docs/34-INTUITION.md`, строка в `Rita/docs/README.md`, запись в `17-ROADMAP.md`,
  `01-CURRENT-STATE.md`, решение `D-240k` в `13-DECISIONS.md`, этот отчёт.

## Проверено
- `Rita/tests/rita-intuition.test.mjs` — 7/7: тема и подсказка по готовым словам, отрезанная основа «кош»,
  «Мурка — кош…» с подлежащим, опыт и дробь `[2,3]`, сходные случаи (собака → кошка), типичные поля и связи,
  честные отказы на мусоре, детерминизм, отсутствие эпизода после `typing`. Мерило: 6 угаданных тем с верным видом
  вопроса из 10 готовых частей и 4 честных отказа.
- Профильные: `rita-merge-schema`, `rita-merge-docs`, `rita-deduce`, `rita-brain` — 53/53.
- Весь `Rita/tests`: 969 тестов, 924 pass, 2 fail (прежние `rita-grammar.test.mjs:985` и
  `rita-thinking-roles.test.mjs:38`, к интуиции не относятся), 42 todo.
- `php -l` — `RitaIntuition.php`, `RitaThink.php`, `RitaEngineRouter.php`, `fill-helper.php` — без ошибок.
- `node Rita/tools/build-kb.mjs --check` — снимок базы совпадает с `Rita/kb/*.sql`.

## Не сделано (честно)
- Показа подсказки на странице (`web/rita.html`) нет: догадка доступна в ответе мышления и в CLI. Страница не
  менялась, `code-modules` и `sync` не требовались.
- Один ближайший род; несколько родов и дальние аналогии — дальше.
- Мерило на живых наборах (реальные части фраз человека) не снималось; тест даёт детерминированное мерило на
  десяти готовых частях.
- Опыт читается по сеансу и по роду; личная память человека с опытом не смешивается по замыслу.

## Что проверить руководителю
- Диффом: новые файлы `Rita/kb/99-brain-intuition.sql`, `Rita/brain/reasoning/RitaIntuition.php`,
  `Rita/tests/rita-intuition.test.mjs`, `Rita/docs/34-INTUITION.md`, отчёт; точечные правки `RitaThink.php`,
  `RitaEngineRouter.php`, `fill-helper.php`, `README.md`, `17-ROADMAP.md`, `01-CURRENT-STATE.md`, `13-DECISIONS.md`.
- `RitaDeduce.php` и `31-DEDUCE.md` не тронуты.
- Номера строк общей таблицы ветвлений и данные — с цифрой исполнителя `1`; решение — `D-240k`.
- Коммит не делался — по правилам его делает руководитель.
