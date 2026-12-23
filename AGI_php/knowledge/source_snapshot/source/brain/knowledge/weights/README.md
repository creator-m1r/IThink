# Веса — синаптические веса

Веса-доказательства строк, векторы с названными осями, внимание, предсказание скрытой роли ([51-ENTITY-MODEL](../../../docs/51-ENTITY-MODEL.md)). Вес — советчик: выбор делают правила.

| Файл | Что делает |
| --- | --- |
| [`RitaEvidence.php`](RitaEvidence.php) | Вес-доказательство (Rita/docs/51-ENTITY-MODEL.md, этапы 1–3 и 7, D-273r) — аналог весов LLM, но у строки с адресом: |
| [`RitaGuess.php`](RitaGuess.php) | История догадок (Rita/docs/57-ENTITY-TRANSFORMER.md, Т4, D-290r): откуда у Риты каждое значение. |
| [`RitaIntent.php`](RitaIntent.php) | Намерение в контексте (Rita/docs/53-ASPECTS.md, раздел 6, D-275r): что с предметом делают в контексте ради намерения — |
| [`RitaLearnStep.php`](RitaLearnStep.php) | Шаг исправления (Rita/docs/51-ENTITY-MODEL.md, этапы 8–9, D-273r) — аналог градиентного спуска на правилах |
| [`RitaMask.php`](RitaMask.php) | Предобучение «предскажи скрытую роль» (Rita/docs/51-ENTITY-MODEL.md, этап 10, D-273r) — аналог «предскажи следующий |
| [`RitaPredict.php`](RitaPredict.php) | Испытание гипотез вывода связей (Rita/docs/52-HYPOTHESES.md, D-274r): несколько способов восстановить скрытое значение |
| [`RitaVector.php`](RitaVector.php) | Вектор сущности (Rita/docs/51-ENTITY-MODEL.md, этапы 4–5, D-273r) — аналог эмбеддинга LLM: разреженный набор |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
