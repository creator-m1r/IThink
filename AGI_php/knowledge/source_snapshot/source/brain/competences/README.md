# Компетенции Риты

Профессиональный навык — отдельная область памяти со своей картиной, алгоритмами, структурами данных и правилами
([48-COMPETENCES](../../docs/48-COMPETENCES.md)). Реестр — `rita_competence` (`Rita/kb/99-brain-competence.sql`).

Навыки мышления (код в этой папке):

| Папка | Навык |
| --- | --- |
| [math](math/README.md) | математика: уравнения, анализ, геометрия, развёрнутое решение |
| [physics](physics/README.md) | физика школьного курса |
| [`chemistry/RitaChem.php`](chemistry/RitaChem.php) | химия: формулы, уравнивание реакций, окисление, расчёт по реакции (Rita/docs/74-CHEMISTRY.md) |
| [engineering](engineering/README.md) | инженерное заключение по правилам |
| [games](games/README.md) | игры и незнакомые среды |
| [modeling](modeling/README.md) | простые 3D-модели предметов из тел: сборщик и мерило (уроки Риты, D-489m) |
| [domains](domains/README.md) | указатели предметных областей |

Навыки-пакеты (своя база `kb/` и алгоритмы `src/`):

| Папка | Навык | Область в базе | Состояние |
| --- | --- | --- | --- |
| [code](code/README.md) | `code.program` — программирование: проекты по описанию на Python, JavaScript, PHP, C++, Swift, SQL; 3D в браузере | `rc_code_*` (+ наследие `rcx_*`) | активен |
| `equipment` | `cad.equipment` — проектирование оборудования | `rc_equip_*` | черновик |
| `steel` | `cad.steel` — проектирование металлоконструкций | `rc_steel_*` | черновик |
| `graphics3d` | `graphics.3d` — 3D-графика и моделирование (сейчас сущности `g:*` в области программирования) | `rc_g3d_*` | черновик |

Устройство папки навыка: `kb/*.sql` — данные только своей области (развёртывание `RitaCompetence::deploy` отказывает
при чужой таблице), `src/*.php` — алгоритмы навыка, порт — `Rita/brain/ports/<Навык>Port.php`, тест —
`Rita/tests/rita-<навык>.test.mjs`.
