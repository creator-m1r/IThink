# Аудит solo-конвейера «Рита — самостоятельный ИИ-инженер», аудитор x

Дата: 2026-11-14

## Охват

Проверяются дорожки a, b и f в общей рабочей папке main. На момент начала аудита рабочая папка содержит незакоммиченные изменения активных исполнителей; их не изменяю. Охвачены коммиты `29a2c9ffd`, `0023fa77b`, `273d3b6fc`, `855f4da16`, `92b5f10ed`, `e543f1383` и текущие файлы дорожек. Просмотрено примерно 1 500 строк реализации, SQL, контрактов и тестов; дополнительно выполнены синтаксические проверки и профильные тесты.

## Находки

| № | Серьёзность (критично/важно/мелко) | Файл:строка | Что не так | Как исправить |
|---:|---|---|---|---|
| 1 | важно | `Rita/brain/learning/RitaBookIngest.php:98` | Используется `INSERT OR IGNORE INTO rita_book_ingest_candidate`. Это SQLite-синтаксис; по плейбуку (ловушка 6) SQL должен применяться и в MySQL, где такой оператор не существует. | Заменить на MySQL/SQLite-совместимый `REPLACE INTO` либо на явный `DELETE` по ключу и `INSERT`, сохранив уникальность кандидата. Проверить развёртывание обеими СУБД. |
| 2 | важно | `Rita/brain/learning/RitaBookIngest.php:62,66`; `Rita/brain/learning/RitaConversationQuestions.php:139,145` | `php Rita/tools/layers.php` сообщил: в коде прибавились русские строки, всего `5042` против базы `5033`; в указанных местах находятся пользовательские сообщения и русские служебные слова. Это нарушает закон Риты «слова в данных». | Перенести сообщения, слова и списки служебных форм в SQL-таблицы/правила и читать их через память; в PHP оставить только порядок обработки. |
| 3 | важно | `Rita/brain/reasoning/proto/RitaSlotBinder.php` и `Rita/brain/reasoning/README.md` | `php Rita/tools/layers.php` сообщил: папка не описана для людей, не назван `proto/RitaSlotBinder.php` (аналогично для `RitaProtoMutator.php`). Файл уже существует, но карта зоны не обновлена, поэтому ворот слоёв нет. | Добавить строки с назначением новых файлов в README соответствующих зон и повторить `layers.php`. |
| 4 | мелко | отсутствуют: `Rita/tests/rita-verify-deduce.test.mjs`, `Rita/tests/rita-speech-verify.test.mjs`, `Rita/tests/rita-mind-upgrade.test.mjs` | Запуск `node --test` по трём тестам из заявленного охвата завершился `Could not find`, то есть соответствующее покрытие не существует по указанным путям. Доступные соседние тесты проходят, но это не заменяет отсутствующие проверки. | Уточнить актуальные имена/пути и добавить или подключить профильные тесты для заявленных ворот дорожки a; не считать их пройденными до успешного запуска. |

## Сводка по дорожкам

### a
Хорошо: `rita-arbitrator.test.mjs` проходит оба сценария, включая реальный вход; PHP дорожки синтаксически корректен. Главные риски: нарушение закона данных в PHP, SQLite-only оператор SQL и отсутствующее заявленное покрытие трёх тестов.

### b
Хорошо: `rita-eng-spec.test.mjs` проходит, контракт `eng.spec` и `ports.php --check` проходят; синтаксис `RitaSpec` корректен. Главный риск: в проверенном срезе нет реализации synthesis/council/research-модулей, поэтому их взаимную работу подтвердить нельзя.

### f
Хорошо: `rita-superposition.test.mjs` проходит все 12 тестов, включая реальную картину мира; синтаксис прототипов корректен. Главный риск: `layers.php` не проходит из-за незаписанных в README файлов зон; часть текущих файлов f ещё находится в незакоммиченной рабочей копии.

## Проверено, ошибок нет

- `php -l` для `RitaSpec`, `RitaThinkEntry`, `RitaWorldClass`, `RitaSlotAligner`, `RitaSuperposition`, `RitaBookIngest`, `RitaConversationQuestions`, `RitaSlotBinder`, `RitaProfilePicker`: ошибок синтаксиса нет.
- `node --test Rita/tests/rita-eng-spec.test.mjs`: 1/1 прошёл.
- `node --test Rita/tests/rita-superposition.test.mjs`: 12/12 прошли.
- `node --test Rita/tests/rita-arbitrator.test.mjs`: 2/2 прошли.
- `node --test Rita/tests/rita-conscious-v2.test.mjs Rita/tests/rita-chief-engineer.test.mjs Rita/tests/rita-decision-authority.test.mjs Rita/tests/rita-port-layout.test.mjs Rita/tests/rita-eskd-release.test.mjs`: 5/5 прошли.
- `php Rita/tools/ports.php --check`: контракты держатся, включая `eng.spec`.
- `git diff --check`: ошибок форматирования не обнаружено.

## Разбор (Claude, 2026-11-14)
- №1 исправлено: `RitaBookIngest` пишет кандидатов через `REPLACE INTO` (строки книги перед этим удаляются — смысл тот же).
- №2 исправлено: связки и отрицания определения — строки `rita_order` (`learn.definition`, `99-book-questions.sql`); причины отказа чтения — коды `file.unavailable`, `text.empty`; `layers.php` — слов в коде 5033 = база.
- №3 уже исправлено дорожкой f к моменту разбора (README `reasoning/` называет файлы `proto/`).
- №4 не ошибка кода: тесты с такими именами в каталоге не заведены; остаются задачей дорожки a.
