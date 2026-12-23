# Инфраструктура — программирование

Хранилище SQL (MySQL на сервере, SQLite на устройстве), след мысли, синхронизация выученного, контракты модулей, настройки, поставщики моделей. Никакого мышления.

| Папка | Что |
| --- | --- |
| [`mirror/`](mirror/README.md) | Зеркало |

| Файл | Что делает |
| --- | --- |
| [`RitaAccess.php`](RitaAccess.php) | Области прав админ-панели Риты (этап 49): просмотр, создание кандидатов, подтверждение, активация и откат. |
| [`RitaAudit.php`](RitaAudit.php) | Журнал аудита админ-панели Риты (этап 48): история действий реестра алгоритмов и настроек, manifest доверенных |
| [`RitaConsent.php`](RitaConsent.php) | Согласие человека на память о нём (Rita/docs/42-DIRECTION.md, раздел 3.4; D-261r). При первом контакте Рита |
| [`RitaContract.php`](RitaContract.php) | Контракты модулей (Rita/docs/40-MODULES.md): модули соединяются через прослойки с закреплённым видом данных. Контракт — |
| [`RitaErrors.php`](RitaErrors.php) | Единый набор кодов ошибок админ-панели Риты (этап 52): один код — один HTTP-статус, русское название и |
| [`RitaMemory.php`](RitaMemory.php) | Память Риты (11-MEMORY, 19-DATABASE): доступ к ячейкам MySQL или SQLite через PDO и развёртывание SQL-ветки. |
| [`RitaModel.php`](RitaModel.php) | The language model behind Rita. Swappable: tests use a fake, production uses Claude. |
| [`RitaSchema.php`](RitaSchema.php) | Миграция схемы реестра Риты (этап 58 админ-панели). |
| [`RitaSecrets.php`](RitaSecrets.php) | Маскирование секретов и абсолютных путей в ответах админ-панели Риты (этап 50). |
| [`RitaSettings.php`](RitaSettings.php) | Разрешённые параметры разбора и обучения; остальные строки БД не раскрываются. |
| [`RitaSnapshot.php`](RitaSnapshot.php) | Снимок реестра для отдельного зеркала (этап 56 админ-панели). |
| [`RitaSync.php`](RitaSync.php) | Согласование живой памяти и SQL-ветки (11-MEMORY): выученное и опыт из MySQL/SQLite выгружаются в |
| [`RitaTrace.php`](RitaTrace.php) | След мысли (15-TRACE): каждый шаг стадии — алгоритм, прочитанные и записанные адреса ячеек, исход. |
| [`RitaErrorLog.php`](RitaErrorLog.php) | Журнал ошибок разговора `rita_error`: неверный ход, пустой ответ, дефект речи — строкой с классом и адресом правила (fable-vsemogushchiy, 04, раздел 6). |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
