# Правила — процедурная память

Таблицы ветвлений вместо весов, вывод правил, минимальная машина программ-данных ([03-MACHINE](../../../docs/03-MACHINE.md)).

| Файл | Что делает |
| --- | --- |
| [`RitaBranch.php`](RitaBranch.php) | Таблицы ветвлений вместо весов (03-MACHINE, раздел 4): строки проверяются по порядку n, решает первая выполненная. |
| [`RitaDims.php`](RitaDims.php) | Проверка размерностей формул: единица → степени M L T K A (данные dim.unit), сумма разного и результат не той размерности; скрытая постоянная g (dim.const). D-355r. |
| [`RitaExpression.php`](RitaExpression.php) | Арифметика инженерных знаний Риты. Только данные: без eval, вызовов PHP и молчаливых NaN/INF. |
| [`RitaInfer.php`](RitaInfer.php) | Вывод и открытие правил (Rita/docs/07-THINKING.md, раздел 6а; D-227l). |
| [`RitaInference.php`](RitaInference.php) | Прямой вывод по правилам и фактам (forward chaining) для символического разума Риты. |
| [`RitaMachine.php`](RitaMachine.php) | Минимальная машина Риты (Rita/docs/03-MACHINE.md): исполняет программы-данные из закрытого набора команд — |
| [`RitaMachineDb.php`](RitaMachineDb.php) | Память мозга для минимальной машины (Rita/docs/03-MACHINE.md, раздел 2.2): строки таблиц rita_* через RitaMemory — |
| [`RitaMachineText.php`](RitaMachineText.php) | Текстовая запись программ минимальной машины Риты (Rita/docs/03-MACHINE.md, раздел 3). |
| [`RitaRuleChain.php`](RitaRuleChain.php) | Цепочка «опыт → веса → алгоритм из блоков → правила → сверка с правилами людей» (Rita/docs/54-WEIGHTS-TO-RULES.md, D-280r). |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.

- `RitaDrawRules.php` — система правил инженерной графики: выбор значения, правил и порядка операций из `rita_draw_rule` по положению дел (D-322r).
