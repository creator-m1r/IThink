# Предметные области — навык

Указатели областей науки и техники.

Дерево областей повторяет дерево картины мира `Rita/kb/world`: в каждой папке — указатель `index.php`.

| Указатель | Область |
| --- | --- |
| `inner/index.php` | внутренний мир: чувства, связи между людьми, ценности, разум и творчество |
| `science/index.php` | наука — указатель ветвей |
| `science/physics/index.php` | физика |
| `science/chemistry/index.php` | химия |
| `science/biology/index.php` | биология |
| `science/medicine/index.php` | медицина — справочно, с правилами безопасности (23-SAFETY) |
| `science/history/index.php` | история |
| `science/mathematics/index.php` | математика |
| `technology/index.php` | техника: материалы → обработка → изделия → устройства → машины |

| Файл | Что делает |
| --- | --- |
| [`RitaDomain.php`](RitaDomain.php) | Область мира (Rita/docs/24-WORLD-DOMAINS.md): узел дерева — папка с указателем index.php и данными |
| [`index.php`](index.php) | Корень дерева областей: мир. Указатель ведёт в науку, технику и другие области по таблице domain.route и понятиям |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
