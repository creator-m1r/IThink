# Входы — программирование

HTTP-маршруты `/api/v1/rita/*`, служба сервера, задачи автономной работы.

| Файл | Что делает |
| --- | --- |
| [`RitaSocial.php`](RitaSocial.php) | Рита в общении с людьми (D-312r): черновик ответа от имени владельца, память тем, границы, отсев ботов и мошенников; отправляет человек, правки — опыт. |
| [`RitaApi.php`](RitaApi.php) | Версионирование API реестра Риты (этап 55 админ-панели). |
| [`RitaCodeRouter.php`](RitaCodeRouter.php) | Студия Риты в МИР Код (/api/v1/rita/code/*, Rita/docs/48-COMPETENCES.md, раздел 16): ручной режим программирования. |
| [`RitaEngine.php`](RitaEngine.php) | Рита на сервере МИР: база знаний в MySQL (на разработке — SQLite через тот же слой), снимок для браузера, опыт |
| [`RitaEngineRouter.php`](RitaEngineRouter.php) | /api/v1/rita и /api/v2/rita — Рита на сервере (знания, опыт и структурированная инженерная проверка). |
| [`RitaHandlers.php`](RitaHandlers.php) | Инвентаризация обработчиков Риты (read-only): публичные методы доверенных классов через reflection. |
| [`RitaMirrorRouter.php`](RitaMirrorRouter.php) | Состояние зеркала памяти и алгоритмов. Только чтение метаданных с действующим RequestContext: |
| [`RitaRouter.php`](RitaRouter.php) | /api/v1/rita — status, history, ask. Rights come from the signed-in user (see RitaService). |
| [`RitaService.php`](RitaService.php) | Рита — AI-компаньон МИР (docs/social: ai-context-contract-v1, companion-context-contract-v1, |
| [`RitaTasks.php`](RitaTasks.php) | Задачи автономной работы Риты на сервере (D-33, docs/ai-cad/autonomous/16-RITA.md, «Автономная работа»): человек |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
