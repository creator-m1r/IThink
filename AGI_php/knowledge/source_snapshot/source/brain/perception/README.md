# Восприятие — сенсорные области коры

Знаки, числа, единицы и образы превращаются в единицы смысла, с которыми работает язык. Первая стадия цикла ([05-SENTENCE](../../docs/05-SENTENCE.md), уровень 0).

| Файл | Что делает |
| --- | --- |
| [`RitaDecode.php`](RitaDecode.php) | Коннектор декодирования (D-311r): книга, PDF, скан → текст страниц с источником и уверенностью; поставщики — данные `decode.provider`. |
| [`RitaInput.php`](RitaInput.php) | Первый слой мышления (20-PHP-BRAIN, раздел 6.5): что за ввод пришёл и как его разложить. |
| [`RitaPerceive.php`](RitaPerceive.php) | Восприятие (уровень 0, 05-SENTENCE): знаки → единицы. Слова, числа (целые и десятичные — точной дробью), |
| [`RitaRecognize.php`](RitaRecognize.php) | Сверка увиденного с воображаемым — зрение без обучения (Rita/docs/30-IMAGINATION.md, раздел 8; D-231m). Объект кадра |
| [`RitaSee.php`](RitaSee.php) | Мышление над увиденным (Rita/docs/26-VISION.md): сцена rita-vision-scene/1 от зрения на устройстве (Rita/js/rita-see.mjs) |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
