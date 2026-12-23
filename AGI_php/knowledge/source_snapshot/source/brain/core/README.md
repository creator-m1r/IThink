# Ядро — цикл мышления

Одна точка входа: `RitaThink::think($session, $text)` (папка `think/`) проводит реплику через стадии цикла ([07-THINKING](../../docs/07-THINKING.md)). Сознание и сердце — фоновый такт: цели, кандидаты, самопроверка. Реестр компетенций выбирает навык по словам. Ядро зовёт зоны ниже, его самого не зовёт никто, кроме портов и входов.

| Папка | Что |
| --- | --- |
| [`think/`](think/README.md) | цикл мышления `RitaThink`: класс и его части по смыслу (вход, одна мысль, память, ответы, рассуждение, обучение, восприятие, команды) |
| [`conscious/`](conscious/README.md) | сознание 2.0 (D-424m): активная сцена внимания, подцели тупиков, калибровка надёжности и полномочия самостоятельных решений |

| Файл | Что делает |
| --- | --- |
| [`RitaBrainMap.php`](RitaBrainMap.php) | Карта мозга Риты (Rita/docs/46-BRAIN-MAP.md, D-263r): устройство, построенное из данных, — модули из реестра портов, |
| [`RitaCell.php`](RitaCell.php) | Режим редактирования (Rita/docs/15-TRACE.md, раздел 6): ошибку ищут в конкретной ячейке памяти, исправляют и |
| [`RitaCompetence.php`](RitaCompetence.php) | Компетенции (Rita/docs/48-COMPETENCES.md, D-267v): профессиональный навык — своя область памяти, свои алгоритмы и |
| [`RitaConsciousness.php`](RitaConsciousness.php) | Слой сознания (35-CONSCIOUSNESS): активный сеанс владельца — запуск, пауза, остановка, состояние по запросу, |
| [`RitaCore.php`](RitaCore.php) | Ядро Риты — принятие решений слоя сознания (35-CONSCIOUSNESS, раздел 17). Сердце (RitaHeart) задаёт такт и |
| [`RitaHeart.php`](RitaHeart.php) | Сердце Риты — такт и действие слоя сознания (35-CONSCIOUSNESS, раздел 17). Как сердце приводит в движение тело, |
| [`RitaLive.php`](RitaLive.php) | Живое общение (Rita/docs/09-DIALOGUE.md, раздел «Живое общение»; D-228l): реплики разговора, на которые справочник |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
* `engineer/RitaIndependentAudit.php` — independent S3* force, energy, mass, robustness and clean-geometry checks.
