# Граф мира — семантическая память

Понятия, связи, сути, стороны явления, процессы, ценности ([06-WORLD-GRAPH](../../../docs/06-WORLD-GRAPH.md)).

| Файл | Что делает |
| --- | --- |
| [`RitaActivation.php`](RitaActivation.php) | Активация сущности (Rita/docs/56-COGNITIVE-ARCHITECTURES.md, D-281r) — переосмысление декларативной памяти ACT-R |
| [`RitaArch.php`](RitaArch.php) | Архитектурный слой (Rita/docs/27-BRAIN-ENTITIES.md, раздел 5; D-160): строение сущностей картины мира, их сравнение |
| [`RitaAspect.php`](RitaAspect.php) | Стороны явления (Rita/docs/53-ASPECTS.md, D-275r): предметная сущность (физическое, химическое, биологическое…) и среды |
| [`RitaCross.php`](RitaCross.php) | Перекрёстные связи (Rita/docs/50-CROSS-LINKS.md, D-271r): смыслы одного слова в разных слоях знания и одинаково |
| [`RitaGraph.php`](RitaGraph.php) | Граф знаний по снимку RitaEngine::snapshot(). |
| [`RitaLineage.php`](RitaLineage.php) | Родословная понятия (Rita/docs/24-WORLD-DOMAINS.md, раздел 3; Rita/docs/20-PHP-BRAIN.md, раздел 6.11): откуда оно |
| [`RitaLearned.php`](RitaLearned.php) | Ворота записи выученного в картину мира (D-300r): основание (told, self, stage, hypothesis, law, human), запрет статусов базы, `confirmed` — только по закону или слову человека, защита базовых строк при удалении, журнал `rita_learned_log` |
| [`RitaMeasure.php`](RitaMeasure.php) | Параметры понятий (rita_measure) — значение точной дробью, единица, условие, источник (Rita/docs/20-PHP-BRAIN.md, |
| [`RitaProcessAbstract.php`](RitaProcessAbstract.php) | Процессы как система систем и высокая абстракция (Rita/docs/60-PROCESS-ABSTRACTION.md, D-295r). |
| [`RitaRepr.php`](RitaRepr.php) | Представления сущности (Rita/docs/51-ENTITY-MODEL.md, этапы 22 и 24, D-273r) — аналог мультимодальности: одна сущность |
| [`RitaRings.php`](RitaRings.php) | Кольца близости (06-WORLD-GRAPH, раздел 10) — внимание без весов: что в картине мира рядом с понятиями реплики. |
| [`RitaSelf.php`](RitaSelf.php) | Самоизученное (Rita/docs/25-READING.md, раздел 5): знания, которые Рита записала себе сама — из книг, уроков и |
| [`RitaValues.php`](RitaValues.php) | Философия Риты (20-PHP-BRAIN, раздел 6.9): ценности как правила. Каждую реплику Рита пропускает через свои ценности — |
| [`RitaWorld.php`](RitaWorld.php) | Граф осознания мира (06-WORLD-GRAPH): контейнеры rita_concept, связи rita_relation со статусом знания, сущность |
| [`RitaProse.php`](RitaProse.php) | Знак связи из прозы (fable-vsemogushchiy, 02, раздел 4; D-390p): «Пингвины не летают», «нелетающая птица» в сути понятия читаются как исключения `cannot` и `lacks`; в таблицы не пишется, доказательство — адрес строки сути. |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
