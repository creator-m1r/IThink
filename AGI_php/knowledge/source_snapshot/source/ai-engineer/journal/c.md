## f3-2-1 — 2026-11-14

Сделано: общее линейное ядро `RitaDenseMatrix` (ai-engineer/11, строка 29; ai-engineer/21, раздел 5) — плотная
квадратная матрица в одном плоском `SplFixedArray` с доступом `[i·N + j]` и четыре алгоритма: (1) сборка, сложение,
умножение, главная подматрица по списку индексов; (2) разложение Холецкого `K = L·Lᵀ` с **детектором механизма** —
диагональ на шаге i сравнивается с `tol`, умноженным на норму своей строки исходной матрицы (безразмерный порог, L-236,
D-327r), при вырождении возвращается индекс степени свободы и деления на ноль нет; (3) QR по отражениям Хаусхолдера и
решение наименьшими квадратами; (4) метод обратных итераций с частным Рэлея для первой частоты `f₁` пары `(K, M)` с
детерминированным несимметричным стартовым вектором. Ядро встроено в **настоящий путь**: `RitaFrameSolver` собирает
глобальную матрицу жёсткости и решает её через `RitaDenseMatrix` (`zeros`, `add`, `subarray`, `solveSymmetric`,
`matVec`), собственные `cholesky`/`choleskySolve` удалены. Добавлены 6 тестов ядра в `rita-frame-solver.test.mjs`;
строка решателя добавлена в `brain/competences/engineering/README.md`.

Файлы: `Rita/brain/competences/engineering/solvers/RitaDenseMatrix.php` (новый, 410 строк),
`Rita/brain/competences/engineering/solvers/RitaFrameSolver.php` (переведён на ядро),
`Rita/brain/competences/engineering/README.md` (строка списка),
`Rita/tests/rita-frame-solver.test.mjs` (8 прежних + 6 новых случаев),
`Rita/docs/EXPERIMENTS.md` (E-c01), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-c1), `Rita/docs/DOUBTS.md`.

Проверки: `node --test Rita/tests/rita-frame-solver.test.mjs` — 14 из 14 (8 прежних случаев рамы + 6 ядра: Холецкий 3×3,
механизм на вырожденной матрице, `f₁` цепи двух степеней свободы `√(k/m)/2π`, частное Рэлея сверху и точно на собственной
форме, отказ на вырожденной `K`, QR и ортогональность `Q`); `node --test Rita/tests/rita-solvers-parity.test.mjs` —
7 из 7 (PHP↔JS на 11 сценах, расхождение 0 при пороге 1e-6); `node --test rita-frame3d-solver` — 5 из 5,
`rita-beam-solver` — 3 из 3 (не задеты); `php -l` обоих файлов — без ошибок; `php Rita/tools/ports.php --check` —
`solver.frame` стык держит; `php Rita/tools/frame.php --scene=…` — реальный путь, прогиб консоли `7,9365` мм совпал с
`F·L³/(3·E·I)`, момент `1,0·10⁶` Н·мм.

Ограничения: в пороге детектора остался абсолютный пол `max(1, …)` (открытый остаток L-236); начальный вектор обратных
итераций детерминированный, без дефляции и перезапуска; QR только для квадратных матриц. Подробнее — DOUBTS (дорожка c).
Дальше по подорожке: f3-2-2 — балка Тимошенко 12×12 в `RitaFrameSolver` тем же ядром, f3-2-3 — проверки норм, f3-2-4 —
порт и подбор профиля.

## f3-2-2 — 2026-11-14

Сделано: балка Тимошенко, собственный вес и конденсация шарниров в обоих решателях рам. В плоском
`RitaFrameSolver` изгиб стал балкой Тимошенко (жёсткости делятся на `(1 + Φ)`, `Φ = 12·E·I/(G·As·L²)`; без `G` и `As`
остаётся точная Эйлера — Бернулли и прежние числа), добавлен собственный вес (`rho` кг/мм³ + `gravity` мм/с², число —
вниз по −y, пара — вектор; нагрузка `ρ·A·g/1000` по местным осям, множитель 1000 — перевод кг·мм/с² в Н), эквивалентная
нагрузка обобщена на осевую и поперечную составляющие, конденсация шарниров перенесена в общий вид по размеру матрицы.
В пространственном `RitaFrame3DSolver` тот же сдвиг по двум плоскостям (`Asy`, `Asz` → `Φy`, `Φz`), собственный вес и
равномерная нагрузка `q` (ось y) и `qz` (ось z), шарниры-релизы (`releases`, ранее открытые в L-230) через статическую
конденсацию, концевое усилие теперь очищается от эквивалентной нагрузки, а момент в середине — с поправкой `±q·L²/8`.

Файлы: `Rita/brain/competences/engineering/solvers/RitaFrameSolver.php`,
`Rita/brain/competences/engineering/solvers/RitaFrame3DSolver.php`,
`Rita/tests/rita-frame-solver.test.mjs` (6 новых случаев),
`Rita/brain/competences/engineering/README.md` (две строки),
`Rita/docs/84-ENG-SOLVERS.md` (сцена, границы, §10),
`Rita/docs/EXPERIMENTS.md` (E-c02), `Rita/docs/LIMITS.md` (L-230, L-234 — «исправлено»).

Проверки: `node --test Rita/tests/rita-frame-solver.test.mjs` — 20 из 20 (14 прежних + Тимошенко, собственный вес,
отказ `gravity`, 3D Тимошенко, 3D собственный вес, 3D конденсация шарниров); прогиб Тимошенко совпал с
`F·L³/(3EI) + F·L/(G·As)` точно (плоско и 3D), шарнирная балка 3D — `F·L³/(48EI)` точно, собственный вес — реакции
`w·L/2` и момент `w·L²/8` точно (плоско и 3D); `node --test rita-frame3d-solver` — 5 из 5 (прежние), `rita-solvers-parity`
— 18 из 18 (плоская рама PHP↔JS не задета); вместе 46 из 46. `php -l` обоих файлов чисто; `php Rita/tools/ports.php
--check --db=:memory:` — все стыки, включая `solver.frame` и `solver.frame3d`, держат; `php Rita/tools/frame.php` и
`frame3d.php` — реальный путь, прогиб консоли `F·L³/(3EI)`.

Ограничения: в 3D распределённая нагрузка только равномерная по местным осям, момент в середине — по формуле среднего с
поправкой (сверка с объёмным МКЭ `src/fea` не делалась); в плоском решателе по-прежнему нет изгиба из плоскости и
трёхмерной постановки; порог детектора механизма в 3D остался с абсолютным полом `max(1, …)`. `ports.php --check` без
`--db=:memory:` падал на устаревшей базе `/tmp/rita-ports.sqlite` (`rita_eng_material.alpha_k`) из-за параллельной правки
`Rita/kb/99-eng-standards.sql` дорожкой k — к правке дорожки c не относится.

Дальше по подорожке: f3-2-3 — проверки Мизеса, прогибов, устойчивости сжатых стержней и частоты `f₁`; f3-2-4 — порт
`solver.frame` и автоподбор профиля.

## f3-2-3 — 2026-11-14

Сделано: проверки предельных состояний встроены в тот же прогон `RitaFrameSolver::solve()`, без второго решения.
(1) Мизес: σэкв = √((|N|/A + |M|/W)² + 3·(Q/As)²) в трёх сечениях (начало, середина, конец), предел `Ry·γc/[n]`;
(2) устойчивость сжатого стержня (N < −1 Н): λ = μ·L/√(I/A), λ̄ = λ·√(Ry/E), φ по формуле СП 16.13330
(`φ = 1 − (0,073 − 5,53·Ry/E·λ̄)·λ̄²`, при λ̄ ≤ 0,4 φ = 1, отрицательное значение обрезается нулём),
несущая способность `φ·A·Ry·γc`;
(3) прогиб `max_deflection ≤ deflection_limit`; (4) первая частота f₁ обратными итерациями `RitaDenseMatrix` по
сосредоточенным массам (`masses` узлов, `mass`/`rho` стержней) с сокращением Гайяна безмассовых поворотов и при
`excitation_frequency` — отстройка от резонанса `|f₁/f_возб−1| ≥ 0,3`. Проверки собираются, только если у стержня
есть `yield`/`Ry` и `W`/`Wy`; при `checks: true` нехватка данных — отказ `check.section`, а не тихий пропуск. Старые
сцены без прочностных данных не изменились (контракт расширен необязательными полями, версия 3).

Файлы: `Rita/brain/competences/engineering/solvers/RitaFrameSolver.php` (проверки, φ, массы, f₁; +265 строк),
`Rita/contracts/solver.frame.json` (v3: необязательные `frequency`, `checks`), `Rita/contracts/contracts.lock.json`
(замок после подъёма версии), `Rita/tests/rita-frame-solver.test.mjs` (1 новый случай на все проверки),
`Rita/docs/EXPERIMENTS.md` (E-c03), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-c3), `Rita/docs/DOUBTS.md`.

Проверки: `node --test Rita/tests/rita-frame-solver.test.mjs` — 21 из 21 (20 прежних + Мизес/прогиб/устойчивость/f₁:
σэкв = √37 = 6,0828 МПа и запас 38,63; прогиб 7,9365 мм проходит при пределе 10 и не проходит при 5; λ = 100,
λ̄ = 3,3452, φ = 0,41475, несущая способность 48 733 Н, запас 48,73; короткая стойка λ = 10 даёт φ = 1; f₁ = 5,64944 Гц
для массы 100 кг на конце — точное совпадение с `√(3EI/(L³m))/2π`; отстройка 0 при резонансе и 0,883 при 3 Гц);
`node --test Rita/tests/rita-solvers-parity.test.mjs` — 18 из 18 (плоская рама PHP↔JS не задета); `php -l` — чисто;
`php Rita/tools/ports.php --lock` — 34 контракта; `php Rita/tools/ports.php --check --db=:memory:` — все стыки, включая
`solver.frame`, держат; `php Rita/tools/frame.php --scene=Rita/tests/fixtures/frame-cantilever.json` — реальный путь,
ответ без новых полей для старой сцены.

Ограничения: φ взята по классической формуле СП 16.13330 (наследник СНиП II-23-81*) с условной гибкостью
λ̄ = λ√(Ry/E); табличная сверка по действующей редакции не делалась — DOUBTS; коэффициенты формулы и тексты норм
остаются в PHP (стандарт отдаётся кодом `sp16.13330.2017/…`), вынос в SQL — следующий шаг; массы сосредоточенные,
инерция поворота не учитывается, сходимость f₁ для распределённой массы не проверена; проверки Мизеса и устойчивости
только в плоскости рамы, в 3D — открыто; `W` и `Ry` задаются сценой/стержнем, сортамент к ним не подключается до f3-2-4.

## f3-2-3 — доводка до критериев (2026-11-14)

Сделано: приёмка предыдущего прохода нашла расхождение документов с кодом и неполноту контракта — исправлено.
(1) `DOUBTS.md`: запись дорожки c описывала отменённую реализацию φ по кривой b EN 1993-1-1 (`φ = 1/(Φ+√(Φ²−λ̄²))`,
α = 0,34, φ = 0,0809); заменена на **действующую** формулу СП 16.13330 (`φ = 1 − (0,073 − 5,53·Ry/E·λ̄)·λ̄²`,
φ = 0,41478 при λ̄ = 3,3452) с сохранением самого сомнения (табличная сверка и вынос кривой в SQL). (2) `EXPERIMENTS.md`
E-c03: «кривой b … φ=0,0809» → «формуле СП 16.13330 … φ=0,41478». (3) `84-ENG-SOLVERS.md`: §3 дополнен полями
`frequency`/`checks`, добавлен §4.1 с формулами проверок, §5 и §8 больше не утверждают отсутствие проверки
устойчивости стержня, «Открыто» сужено до 3D и собственных значений. (4) `LIMITS.md` L-231: отмечено закрытие
сжатого стержня плоской рамы и `f₁` (f3-2-3), в 3D — открыто. (5) `RitaFrameSolver`: поле контракта `governing_vars`
теперь заполняется величинами условия каждой проверки (было всегда `[]`), а норма прогиба и отстройки от резонанса
исправлена с ложной `sp16.13330.2017/…` на `sp20.13330.2016` (СП 20.13330, как в `Rita/kb/99-draw-dm8-*`).

Файлы: `Rita/brain/competences/engineering/solvers/RitaFrameSolver.php`,
`Rita/tests/rita-frame-solver.test.mjs` (+7 утверждений о `governing_vars` и нормах),
`Rita/brain/competences/engineering/README.md`, `Rita/docs/84-ENG-SOLVERS.md`, `Rita/docs/LIMITS.md`,
`Rita/docs/EXPERIMENTS.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test Rita/tests/rita-frame-solver.test.mjs` — 21 из 21 (в т. ч. проверки Мизеса/прогиба/устойчивости/f₁
и новые утверждения о `governing_vars`); `node --test Rita/tests/rita-solvers-parity.test.mjs` — 18 из 18;
`php -l RitaFrameSolver.php` — чисто; `php Rita/tools/ports.php --check --db=:memory:` — все стыки, включая
`solver.frame`, держат; `php Rita/tools/frame.php --scene=Rita/tests/fixtures/frame-cantilever.json` — реальный путь,
прогиб консоли 7,9365 мм, ответ старой сцены без новых полей.

Ограничения: без изменений (φ — аппроксимация, не таблица; массы сосредоточенные; устойчивость и Мизес только в
плоскости; коэффициенты φ и тексты норм ещё в PHP — DOUBTS). Внешние `layers.php`/`ports.php --check` без
`--db=:memory:` падают на чужих незакоммиченных правках соседних дорожек (L-231m, L-266f) — к этой задаче не относятся.

## f3-2-4 — 2026-11-14

Что сделано: подбор оптимального профиля из справочника `rita_eng_profile` и подключение его к порту `solver.frame`.
(1) Новый `RitaProfilePicker` (`solvers/`): читает `rita_eng_profile` одним индексированным запросом (`verified = 1`,
сортировка по массе), кэш строго по `mem->tableGen('rita_eng_profile')`; нормализует строку в рабочую геометрию
`A, Iy, Iz, Wy, Wz, J, mass, rho`. Где в таблице заглушка (моменты равны единице — у двутавров, у Wy/Wz всех видов),
геометрия выводится из габаритов по той же модели сечения, что в `std-verify.php` (двутавр, труба квадратная и
круглая, швеллер, уголок). `pick()` отдаёт самый лёгкий профиль по требованию `{kind, min_Wy, min_Iy, max_h, max_mass}`.
(2) `RitaFrameSolver`: если у стержня нет чисел сечения, а есть требование `profile`, сечение берётся из справочника;
новый метод `design(scene)` перебирает ряд профилей по возрастанию массы, решает раму с проверками и отдаёт первый,
у которого прошли все проверки предельных состояний (самый лёгкий), иначе — самый тяжёлый из перебранных с
`selected:false`; ответ несёт `profile`, `profile_id`, `profile_label`, `attempts`. Поле `profiles` в ответе `solve`
появляется только когда подбор был, поэтому обычная сцена не меняет вид ответа (parity держится).
(3) `FrameSolverPort`: сцена с `auto_profile` идёт путём `design`, без него — прежним `solve`; в `FILES` добавлен
`RitaProfilePicker.php`.

Файлы: `Rita/brain/competences/engineering/solvers/RitaProfilePicker.php` (новый),
`Rita/brain/competences/engineering/solvers/RitaFrameSolver.php`,
`Rita/brain/ports/FrameSolverPort.php`, `Rita/tests/rita-frame-solver.test.mjs` (+6 тестов),
`Rita/brain/competences/engineering/README.md`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`,
`Rita/docs/DOUBTS.md`, `Rita/docs/LIMITS.md`.

Проверки: `node --test Rita/tests/rita-frame-solver.test.mjs` — 27 из 27 (в т. ч. подбор 40×40×3 по Мизесу и 60×60×4
по прогибу, требование `profile` у стержня, путь порта `solver.frame` с `auto_profile`); `node --test
Rita/tests/rita-solvers-parity.test.mjs` — 18 из 18 (вид ответа обычных сцен не изменился); `node --test
Rita/tests/rita-shaft-solver.test.mjs` — 6 из 6; `php -l` всех трёх PHP — чисто; `php Rita/tools/ports.php --check`
— все стыки, включая `solver.frame`, держат; `php Rita/tools/layers.php --file=RitaProfilePicker` — слой `competences`
→ `infra`, от него зависит `RitaFrameSolver`, без русских строк в коде.

Ограничения: решатель плоский (только `Iy`) — подбор идёт по сильной оси; `J`/`Wz` для 2D не проверяются; геометрия
двутавра/швеллера приближена при заглушке в справочнике (см. D-c04-01); `design` перебирает весь ряд до первого
проходящего, без отсечения по пределу «шаг назад не улучшает»; контракт `solver.frame` не менялся (новые поля ответа
необязательны и в форму не входят).

## f3-3-1 — 2026-11-14

Сделано: в `RitaShaftSolver` добавлено поле сцены `wheels` — зубчатые и ременные колёса (ai-engineer/15, §3). Колесо
диаметра `dw` с моментом `T` в точке зацепления под углом `phi` (град от +y к +z) даёт окружную силу `Ft = 2·T/dw`,
радиальную `Fr = |Ft|·tan(alpha)/cos(beta)` (к оси вала) и осевую `Fa = hand·Ft·tan(beta)`; осевая сила с плечом
`dw/2` даёт на ось вала сосредоточенный изгибающий момент `M = Fa·dw/2` (`My = R·sinφ·Fa`, `Mz = −R·cosφ·Fa`).
`kind`='gear' по умолчанию `alpha`=20°, 'belt'/'chain'/'sprocket' — 0°. Точечные силы колёс вливаются в общий список
нагрузок, момент — в новые сосредоточенные моменты эпюр; реакции статически определимой балки считаются с моментом
(равновесие по правой опоре), консоль — с моментом защемления. Знак сосредоточенного момента в эпюре зависит от
схемы (консоль накапливает справа, балка — слева), а плоскость `My` в этом решателе накапливается обратным знаком к
плоскости `Mz` — учтено. Ответ при наличии колёс получает поле `wheels` (разбор Ft, Fr, Fa, Fy, Fz, axial_moment,
Mz, My); без колёс вид ответа прежний. Порт `solver.shaft` и его пример расширены колесом.

Файлы: `Rita/brain/competences/engineering/solvers/RitaShaftSolver.php`,
`Rita/brain/ports/ShaftSolverPort.php`, `Rita/tests/rita-shaft-solver.test.mjs` (+6 тестов),
`Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`, `Rita/docs/LIMITS.md`.

Проверки: `node --test Rita/tests/rita-shaft-solver.test.mjs` — 12 из 12 (разбор колеса; балка и консоль с косозубым
колесом сверены с независимой 3D-статикой — модуль внутреннего момента в каждом сечении; прямозубое колесо совпало с
эквивалентной точечной нагрузкой; ременное — без осевого момента; ошибки `wheel.*` кодом); `node --test
Rita/tests/rita-solvers-parity.test.mjs` — 18 из 18 (сцены без колёс не изменились); `php -l` обоих PHP — чисто;
`php Rita/tools/ports.php --check` — все стыки, включая `solver.shaft`, держат контракт.

Ограничения: статически неопределимые (3+ опор) и механизмы по-прежнему не решаются (`support.indeterminate`,
`support.count`); `kind`='belt' обобщённо даёт только окружную силу (натяжение ветвей ремня не моделируется); момент
от осевой силы входит как сосредоточенный, распределение по длине ступицы не учитывается; многоопорные эпюры,
концентраторы ГОСТ 25.504 и ресурс подшипников — следующие задачи подорожки (f3-3-2…f3-3-4). `php Rita/tools/layers.php`
красный по чужому: `engineering/README.md` не называет `solvers/RitaDimsFull.php` (внесён дорожкой d/f3-4-3) и русские
строки в `learning/Rita*` — записано в LIMITS.md.

## f3-3-2 — 2026-11-14

Сделано: вал на трёх и более опорах перестал отказывать «неопределимой системой». `RitaShaftSolver` теперь строит по
всем характерным сечениям (`stations`) балочную модель и решает её общим решателем метода перемещений
`RitaFrameSolver` (ai-engineer/15, §3.2): узлы — характерные сечения, стержни — между ними с моментами инерции
`I = π·d⁴/64` и площадью `A = π·d²/4` своей ступени; опоры шарнирные (закрепляют `ux`, `uy`), консоль — защемление
левого торца (`ux`, `uy`, `rz`). Решаются две плоскости: `xy` (силы `Fy`, моменты `Mz`) и `xz` (силы `Fz`, моменты `My`).
Для многоопорного вала из этого решения берутся реакции и эпюры `Mz`/`My` (знаки согласованы с равновесием левой части),
а упругая линия (прогибы и углы) — для всех схем.

Новые поля ответа: `deflections` (прогиб под каждым венцом: `at`, `uy`, `uz`, модуль `deflection`) и `misalignment`
(угол перекоса в каждой опоре: `at`, `theta_y`, `theta_z`, модуль `theta`). При заданных сценой пределах
`misalignment_limit` (рад) и `deflection_limit` (мм) добавляется `checks` того же вида, что у `RitaFrameSolver`.
Нормы-числа в код не вписаны: пределы приходят данными (как `deflection_limit` у рамы); когда появятся — подтянутся из
базы подшипников (f3-3-4).

Файлы: `Rita/brain/competences/engineering/solvers/RitaShaftSolver.php` (+методы `frameFlexure`, `solvePlane`,
`stationIndex`, `diameterContaining`, `flexureReport`, `deformationChecks`, `checkItem`),
`Rita/contracts/solver.shaft.json` (v2: `deflections`, `misalignment`, `checks` необязательными),
`Rita/brain/ports/ShaftSolverPort.php` (описание), `Rita/brain/competences/engineering/README.md` (строка файла),
`Rita/tests/rita-shaft-solver.test.mjs` (старый тест «3+ опор — отказ» заменён на решение МКЭ; +3 теста f3-3-2),
`Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`.

Проверки: `node --test Rita/tests/rita-shaft-solver.test.mjs` — 15 из 15; `node --test Rita/tests/rita-frame-solver.test.mjs`
— 27 из 27; `node --test Rita/tests/rita-contracts.test.mjs` — 3 из 3; `php -l RitaShaftSolver.php` — чисто;
`php Rita/tools/ports.php --check` — все стыки, включая `solver.shaft`, держат контракт (после `--lock`);
`php Rita/tools/layers.php --file=RitaShaftSolver` — слой `competences`, русских строк в коде нет; реальный вход:
`RitaPorts::port('solver.shaft')->call(...)` на сцене с тремя опорами даёт реакции 406,25 / 687,5 / −93,75 Н и момент
−9375 Н·мм в средней опоре.

Числовые опоры (независимая аналитика, заложена в тесты): два равных пролёта с силой `P` посередине первого —
`R_A = 13/32·P`, `R_B = 11/16·P`, `R_C = −3/32·P`, момент в средней опоре `−3/32·P·L` (метод сил); прогиб двухопорной
балки под центральным венцом — `F·L³/(48·E·I)`, угол перекоса в опорах — `F·L²/(16·E·I)`; консоль — `F·L³/(3·E·I)`.

Ограничения: момент инерции стержня берётся по диаметру ступени, содержащей его середину (на коротком переходе ступени
ошибка мала, но явного сопряжения конусом/галтелью нет); пределы перекоса и прогиба пока из сцены, связка с БД
подшипников — f3-3-4; усталостные концентраторы — f3-3-3. Замечание: в каталоге подорожки контракт назван
`contracts/solver-shaft.json`, но фактический файл и порт используют `contracts/solver.shaft.json` (точка) — работал с
существующим, чтобы не плодить дубль.

## f3-3-3 — 2026-11-14

Сделано: усталостный запас вала по ГОСТ 25.504. Новый модуль `RitaStressConcentration` читает кривые концентраторов
`rita_eng_factor_curve` (Ksigma, Ktau, EpsilonSigma, EpsilonTau, BetaSurface) через `mem->tableGen` и интерполирует
линейно только внутри узлов, а за границей узлов отказывает с названной причиной (`fatigue.k_sigma`, `fatigue.k_tau`,
`fatigue.epsilon_sigma`, `fatigue.epsilon_tau`) — экстраполяции нет (гипотеза k-06). Вид концентратора задаётся
сценой: `shoulder` (аргумент `r/d`), `keyway` (`depth/d`), `fit` (`interference/d`), `thread` (`depth/d`), гладкий
участок — `none` (K = 1). Пределы выносливости sigma_-1, tau_-1 берутся из `rita_eng_material` (по `id` материала),
допускаемый запас [n] — из `rita_eng_allowable`, чувствительность к асимметрии psi_sigma, psi_tau — из новой таблицы
`rita_eng_asymmetry` (`Rita/kb/99-repair-shaft-concentration.sql`). Запас: n_sigma = sigma_-1 /
((K_sigma/(epsilon_sigma*beta))*sigma_a + psi_sigma*sigma_m), n_tau — так же, n = n_sigma*n_tau /
sqrt(n_sigma^2 + n_tau^2). Амплитуды: sigma_a = M/W (симметричный изгиб вращающегося вала, sigma_m = 0); кручение —
`torque_cycle` 'reversing' (tau_a = T/Wp, tau_m = 0) или 'pulsating' (tau_a = tau_m = T/(2*Wp)).

`RitaShaftSolver` получил блок сцены `fatigue` (`material`|`sigma_1`,`tau_1`,`psi_sigma`,`psi_tau`,
`roughness_ra`|`beta`,`torque_cycle`,`required_safety`,`sites`) и поле ответа `fatigue` (пределы, psi, участки с
K, epsilon, beta, амплитудами, n_sigma, n_tau, запасом; `min_safety`, `governing`, `required_safety`), а при
известном [n] — проверку `checks` вида `kind='fatigue'`, `standard='gost25.504-82'`. Блока `fatigue` нет — усталость
не выдумывается, ответ прежний. Порт `solver.shaft` и контракт v3 дополнены `fatigue`.

Файлы: `Rita/brain/competences/engineering/solvers/RitaStressConcentration.php` (новый),
`Rita/brain/competences/engineering/solvers/RitaShaftSolver.php`,
`Rita/brain/competences/engineering/README.md`, `Rita/contracts/solver.shaft.json` (v3),
`Rita/kb/99-repair-shaft-concentration.sql` (новый), `Rita/tests/rita-shaft-solver.test.mjs` (+6 тестов),
`Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`, `Rita/docs/LIMITS.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test Rita/tests/rita-shaft-solver.test.mjs` — 21/21 (галтель r/d = 0,1 в вале 30→45 с M = 50000 Н·мм
и T = 100000 Н·мм: Kσ = 1,45, Kτ = 1,25, εσ = 0,82, ετ = 0,87, β = 0,90 → nσ = 8,2297, nτ = 5,8446, n = 4,7652 при
σ1 = 305 МПа, τ1 = 176 МПа; интерполяция r/d = 0,075 → Kσ = 1,65, Kτ = 1,375; за узлом r/d = 0,15 — отказ;
d = 8 мм вне масштабной кривой — отказ; шпоночный паз depth/d = 0,1 → Kσ = 1,85, Kτ = 1,55; отнулевой цикл с
psi_tau; нет материала — `fatigue.material`); `php -l` обоих PHP — чисто; `php Rita/tools/layers.php` — своих
файлов в нарушениях нет (остаются чужие `RitaVerifyClaim.php`, `RitaDimsFull.php`); `php Rita/tools/ports.php --check`
— все стыки, включая `solver.shaft` (v3), держат контракт; `node Rita/tools/build-kb.mjs --check` — снимок совпадает
(новая таблица не входит в снимок и каталоги).

Ограничения: кривые дают K только от `r/d` — совместное влияние `D/d` и `sigma_u` (как в 15 §3) не разложено, таблица
одномерная; `psi` — справочные значения (нужна независимая сверка), новая таблица `rita_eng_asymmetry` пока не входит
в ворота `std-verify.php` (его список `$engineeringTables` — чужой файл); зеркало
`Rita/js/solvers/rita-shaft-joint-solver.mjs` (дорожка d) не расширено и с f3-3-2 расходится с PHP по `misalignment` и
многоопорным эпюрам — записано в LIMITS; усталость считается в характерных точках, распределение момента по ступице
не учитывается.

## f3-3-4 — 2026-11-14

Задача: ресурс подшипников $L_{10h}$ по ГОСТ 18855, автоподбор типоразмера из базы и порт `solver.shaft`.

Что сделано. `RitaShaftSolver` получил блок сцены `bearings`
(`rpm`, `hours`, `kind` = `ball|taper|spherical|auto`, `locating` — индекс несущей опоры, `axial` — осевые силы по
опорам или `null`, `a1`, `a23`) и поле ответа `bearings`. Для каждой опоры: радиальная нагрузка `Fr = hypot(Fy, Fz)`
из реакций; осевая `Fa` — из `axial` или (для несущей опоры `locating`) из суммы осевых сил колёс `wheels`. Типоразмер
подбирается из `rita_eng_std_part` под диаметр шейки (`key_size_mm` = посадочный размер) — самый лёгкий, чья
динамическая грузоподъёмность `C` достаточна на ресурс `hours` при `rpm`; если ни один не достаточен — сильнейший
(проверка тогда не пройдена). Эквивалентная динамическая нагрузка `P = X·Fr + Y·Fa` (при `Fa/Fr > e`, иначе
`P = Fr`; чисто осевая — `Y·Fa`) и статическая `P0 = max(Fr, X0·Fr + Y0·Fa)` берутся с коэффициентами
`X, Y, e, X0, Y0` из новой таблицы `rita_eng_bearing_factor` (по виду подшипника и `Fa/C0`, первая строка с
`fa_c0_max >= ratio`). Долговечность `L10` и `L10h` считает `RitaBearing` (переиспользован, не продублирован);
`L10h` умножается на `a1·a23`. Ответ дополняется проверками `kind='bearing'` (`L_{10h} \ge [L_{10h}]`) и
`kind='bearing_static'` (`C_0/P_0 \ge [s_0]`) со `standard='gost18855-2013'`. Блока `bearings` нет — ресурс не
выдумывается, ответ прежний. `RitaBearing` грузится лениво (`require_once` внутри метода) — иначе чужой стенд
`rita-solvers-parity` падал на повторном `require`.

Файлы: `Rita/brain/competences/engineering/solvers/RitaShaftSolver.php`,
`Rita/brain/ports/ShaftSolverPort.php` (SAMPLE с `bearings`), `Rita/contracts/solver.shaft.json` (v4),
`Rita/contracts/contracts.lock.json` (перезамок), `Rita/kb/99-repair-bearing.sql` (новый),
`Rita/tests/rita-shaft-solver.test.mjs` (+5 тестов), журналы (`EXPERIMENTS.md`, `LIMITS.md`, `65-HYPOTHESES-INBOX.md`,
`DOUBTS.md`).

Проверки: `node --test Rita/tests/rita-shaft-solver.test.mjs` — 26/26 (6206 на шейке ⌀30 при 1500 об/мин и
`F = 3000 Н`: `Fr = 1500`, `P = 1500`, `L10 = (19500/1500)^3 = 2197` млн об, `L10h = 24411,11 ч`, `C0/P0 = 7,4667`;
автоподбор на ⌀40 при 10000 ч берёт самый лёгкий достаточный 6208, вид `taper` — 30208 с `p = 10/3`; косозубое
колесо `dw = 100`, `T = 500000`, `beta = 15` даёт `Fa = 2679,49` на несущей опоре и `P = X·Fr + Y·Fa`, 6206 не тянет
10000 ч — `passed = false`; `axial = [0, 4000]` и `a1 = 0,9`, `a23 = 0,8`; отказы `bearing.rpm|hours|kind|bore`;
без блока — `bearings` отсутствует); `php -l` — чисто; `php Rita/tools/layers.php` — `✓` (слова 5033/5033,
связей вверх 33/33); `php Rita/tools/ports.php --check` — `solver.shaft` (v4) держит контракт;
`node Rita/tools/build-kb.mjs --check` — на момент проверки снимок совпадал (новая таблица вне снимка и каталогов;
текущая устарелость снимка — от чужих дорожек, пересобирает интегратор);
`node --test Rita/tests/rita-bearing.test.mjs` — 4/4.

Ограничения: коэффициенты `X, Y, e` — справочные (ГОСТ 18855-2013), требуют независимой сверки; новая таблица
`rita_eng_bearing_factor` пока не входит в ворота `std-verify.php` (его список `$engineeringTables` — чужой файл);
эквивалентная нагрузка берётся по номинальной (без `V` при вращении наружного кольца), температурный множитель и
ресурс по `C0` как критерий отказа не разложены; несущая опора принимается одна (`locating`), перераспределение
осевой силы между двумя коническими «враспор» не считается; зеркало `Rita/js/solvers/rita-shaft-joint-solver.mjs`
(дорожка d) по-прежнему отстаёт — стенд `rita-solvers-parity` красный по валам (L-272c, аудит y).

## f6-1-1 — 2026-11-14

Задача: `RitaJointSolver` — группы болтов в 3D и произвольные контуры сварных швов (ai-engineer/15, §3а).

Что сделано. Новый модуль `Rita/brain/competences/engineering/solvers/RitaJointSolver.php` решает стык по приведённым
к центру нагрузки величинам (`Fx` — отрыв, `Qy`/`Qz` — сдвиг, `Mx` — кручение в плоскости, `My`/`Mz` —
опрокидывание; единицы мм, Н, Н·мм, МПа). Два блока сцены, каждый необязателен: `bolt_group` и `weld`.

Группа болтов (`bolt_group`): координаты `[y, z]` в плоскости стыка YZ, центр группы `(ȳ, z̄)`; поперечная сила
болта `Q_k = hypot(Qy/m − Mx·(z_k−z̄)/Σr², Qz/m + Mx·(y_k−ȳ)/Σr²)`, внешний отрыв
`N_k = Fx/m + Mz·(y_k−ȳ)/Σ(y−ȳ)² + My·(z_k−z̄)/Σ(z−z̄)²`. Требуемая затяжка
`F_зат = max(seal·(1−χ)·N_max, slip·Q_max/(μ·i))` (для режима `bearing` — только первое слагаемое), расчётное
напряжение стержня `σ = (twist·F_зат + χ·N_max)/A_s`, запас `[σ]=σ_т/[n]`. Площадь по резьбе `A_s` — из
`rita_eng_thread_area`, предел текучести — из `rita_eng_bolt_class`, коэффициент трения — из `rita_eng_friction`;
коэффициенты `seal`/`twist`/`slip`/`χ` — из новой `rita_eng_joint_factor` (или из сцены). Режим `bearing`
(без зазора) добавляет проверку среза стержня `τ = Q_max/A_s` по пределу из сцены.

Контур шва (`weld`): отрезки `y1, z1, y2, z2` с катетом `leg`; расчётная толщина `β_f·k_f` (`β_f` — из
`rita_eng_weld_factor`), площадь, центр тяжести, осевые и полярный моменты инерции считаются точным
интегрированием по отрезкам (не точечной моделью). Свободный конец теряет кратер `2·k_f` (по `crater_leg_factor`).
В каждой вершине `τ_Σ = sqrt((Fx/A_w + Mz·(y−ȳ_w)/I_wz + My·(z−z̄_w)/I_wy)² + (Qy/A_w − Mx·(z−z̄_w)/J_w)² +
(Qz/A_w + Mx·(y−ȳ_w)/J_w)²) ≤ R_wf·γ_c`; `R_wf` — из `rita_eng_weld_resistance` по группе стали и толщине.
Ответ дополнен проверками вида `kind='bolt_tension'|'bolt_shear'|'weld_shear'` со стандартами `iso898-1` /
`sp16.13330.2017`.

Реальный вход: новый порт `solver.joint` (`Rita/brain/ports/JointSolverPort.php`, контракт
`Rita/contracts/solver.joint.json` v1, строка в `RitaPorts::MAP` и в README портов). Числа норм в код не вписаны —
все из `rita_eng_*` (новая таблица `Rita/kb/99-repair-joints.sql`).

Файлы: `Rita/brain/competences/engineering/solvers/RitaJointSolver.php` (новый),
`Rita/brain/ports/JointSolverPort.php` (новый), `Rita/contracts/solver.joint.json` (новый),
`Rita/brain/ports/RitaPorts.php` (регистр портов, строка `solver.joint`),
`Rita/brain/competences/engineering/README.md`, `Rita/brain/ports/README.md`,
`Rita/kb/99-repair-joints.sql` (новый), `Rita/contracts/contracts.lock.json` (перезамок),
`Rita/tests/rita-joint.test.mjs` (новый), журналы (`EXPERIMENTS.md`, `LIMITS.md`, `65-HYPOTHESES-INBOX.md`, `DOUBTS.md`).

Проверки: `node --test Rita/tests/rita-joint.test.mjs` — 7/7 (4 болта M12×1.75 кл. 8.8 в углах ±50 под
`Fx=10000, Qy=5000, Qz=3000, Mx=200000, My=100000, Mz=150000`: `Q_max=2150,5813` — болт 1, `N_max=3750` — болт 2,
`F_зат=18638,3714` по несдвигу при μ=0,15, `σ=300,7697`, запас 1,0639; чистое растяжение двух болтов — `F_зат=4550`,
`σ=87,9608`, запас 7,2761; режим `bearing` — `τ=25,5109`; замкнутый квадрат 100×100 катета 6, `β_f=0,7`, `R_wf=180` —
`A_w=1680`, `I_wy=I_wz=2 800 000`, `J_w=5 600 000`, `τ_Σ=11,0761` в углу (50,50), запас 16,2513; незамкнутый
отрезок 100 — два кратера 12, длина 76, `I_wz=t·L³/12`; отказы кодом `input|bolts|bolt.section|bolt.area|bolt.yield|
bolt.class|bolt.designation|segments|weld.group|weld.process`; вызов через `RitaPorts::port('solver.joint')`);
`php -l` всех PHP — чисто; `php Rita/tools/ports.php --lock && --check` — `solver.joint` (v1) держит контракт, все
стыки держат; `php Rita/tools/layers.php` — ✓ (слова 5033/5033, связей вверх 33/33); `node --test
Rita/tests/rita-contracts.test.mjs` — 3/3; `node --test tests/rita-eng-knowledge.test.mjs` — 11/11;
`node --test Rita/tests/rita-bolt-joint.test.mjs Rita/tests/rita-weld-joint.test.mjs` — 8/8.

Ограничения (L-279c): коэффициенты `seal`/`twist`/`slip`/`crater`/`χ` — справочные, нужна сверка; `rita_eng_joint_factor`
пока не в воротах `std-verify.php` (чужой список `$engineeringTables`); болты — одна жёсткая группа без податливости
фланца и прокладки; режим `bearing` — только срез стержня (без смятия); контур шва — ломаная без пересечений,
проверяется только металл шва (`R_wz` не проверяется); кратер «или 10 мм» из 15 §3а отнесён к стыковым швам (D-c09).
Снимок `build-kb --check` устаревает от новой таблицы — пересобирает интегратор.

## f6-1-2 — 2026-11-14

Повторная приёмка в общей рабочей папке 2026-11-14: собственные `php -l` и `layers.php --file=RitaShellVesselSolver` прошли; `rita-vessel.test.mjs` дал 6/8, а отказной и портовый тесты не дошли до решателя из-за чужой незакоммиченной вставки `ord`/`note` в `Rita/kb/99-proto-ops.sql`; `ports.php --check` остановился по той же причине. Ограничение записано как L-285c.

Задача: `RitaShellVesselSolver` — обечайки, днища, вакуум с кольцами жёсткости и штуцеры ГОСТ 34233 (ai-engineer/15, §3б).

Что сделано. Модуль `Rita/brain/competences/engineering/solvers/RitaShellVesselSolver.php` решает сосуд по сцене из
четырёх необязательных блоков (единицы мм, МПа, Н): `shell`, `head`, `vacuum`, `nozzles`; общий ответ — `ok/error`,
блоки и сводка `checks`. Обечайка: `s_r = p·D/(2·φ·[σ] − p)`, `s = s_r + c1 + c2 + c3`, `[p] = 2·φ·[σ]·(s−c)/(D+(s−c))`,
запас `[p]/p`. `[σ]` — из сцены либо материала как `min(σ_в/n_в, σ_т/n_т)` по роду (запасы из `rita_eng_vessel_stress`),
`φ` — по `weld_control` (`full_control`/`sample_control` из `rita_eng_vessel_factor`), `c1` — коррозия по скорости
(из `rita_eng_vessel_factor`) за `life_years`. Днище: радиус вершины `R = D²/(4·H)` при заданной высоте,
полусфера — `D/2`, иначе доля диаметра из `head_coefficient`; `s_r = p·R/(2·φ·[σ] − 0,5·p)`,
`[p] = 2·φ·[σ]·(s−c)/(R + 0,5·(s−c))`. Вакуум: `p_проч` по прочности, `p_упр = K_у·E·((s−c)/D)²·((s−c)/l_эф)` с
`l_эф = min(l, K_l·D)` (`K_у`, `K_l` из `rita_eng_vessel_stability`), `[p]нар = p_проч/√(1+(p_проч/p_упр)²)`; шаг
`l = L/(кольца+1)` или из `spacing`, при непрохождении называется `rings_required` — наименьшее число промежуточных
колец (а не раздувание толщины). Штуцер: `d_0 = K_n·√(D·(s−c))` (`K_n` из `rita_eng_nozzle_factor`), при `d > d_0`
площадь ослабления `A_отв = d·s_r` компенсируется избытком обечайки в зоне `b = √(D·(s−c))`, стенкой штуцера
(`2·h·(s_ш − c_ш − s_ш,r)`, длина из `length`) и накладным кольцом (`width·thickness`); запас `A_на/A_отв`. Отказы —
кодом (`input`, `shell.D|p|sigma|phi|c|s`, `head.D|p|sigma|kind|s`, `vacuum.p|length|s|E`, `nozzle.d|s|length|sigma`,
`calculation`), русских строк в PHP нет. Допускаемое напряжение `E` и запасы — только из картины мира; новые числа
норм — в `Rita/kb/99-repair-vessels.sql` (`rita_eng_vessel_stability`, `rita_eng_vessel_stress`, `rita_eng_nozzle_factor`).

Реальный вход: порт `solver.vessel` (`Rita/brain/ports/VesselSolverPort.php`, контракт `Rita/contracts/solver.vessel.json`)
уже зарегистрирован в `RitaPorts::MAP`; тест вызывает его прямо. Строки о файле добавлены в README зоны и портов.

Файлы (код был закоммичен ранее; в этой задаче доведено до критериев): `Rita/brain/competences/engineering/solvers/RitaShellVesselSolver.php`,
`Rita/kb/99-repair-vessels.sql`, `Rita/tests/rita-vessel.test.mjs`, `Rita/brain/competences/engineering/README.md`,
`Rita/brain/ports/README.md`, журналы (`EXPERIMENTS.md`, `LIMITS.md`, `65-HYPOTHESES-INBOX.md`, `DOUBTS.md`).

Проверки: `node --test Rita/tests/rita-vessel.test.mjs` — 8/8 (обечайка `D=1000, p=1.6, σ=160, φ=1, c1=1`:
`s_r=5,0251`, `s=6,0251`, `[p]=1,6`, запас 1; материал `09Г2С` полный контроль — `[σ]=212,5`, `E=200000`, `s_r=3,7734`,
выборочный — `φ=0,9`; днище при `H=250` — `R=1000`, `K=1`, `s_r=5,0125`; по справочнику `R=900`, полусфера `R=500`;
вакуум `p=0,05, L=2000`, 3 кольца — `l=500`, `p_проч=1,6`, `p_упр=0,91364`, `[p]=0,79340`, запас 15,8679, без колец
`p_упр=0,22841`, при `p=0,5` нужны кольца и проверка падает; штуцер `d=200` — `d_0=141,83`, `A_отв=1005,03`,
`A_накл=600`, `A_на=4197,99`, запас 4,177; `d=40` — укрепления не требует; толстая обечайка `s=21` держит `d=300`,
тонкая `s=6` — нет; отказы кодом; порт `solver.vessel` отдаёт три проверки). `php -l` обоих PHP — чисто;
`php Rita/tools/ports.php --check` — `solver.vessel` держит контракт; `php Rita/tools/layers.php` — строки README
обечайки и порта добавлены, остальные замечания — чужие дорожки.

Ограничения (L-283c): коэффициенты `K_у`, `K_l`, `K_n`, запасы `n_т`/`n_в`, `head_coefficient` — справочные, требуют
независимой сверки; новые таблицы не входят в ворота `std-verify.php` (чужой список `$engineeringTables` дорожки k).
Конические днища не разложены отдельно (радиус вершины через `head_coefficient`); устойчивость — только гладкая
обечайка без учёта собственного веса и осевого сжатия; кольца жёсткости считаются как изменение шага, а не как
проверка самого кольца; укрепление — одиночное отверстие без взаимного влияния и без проверки среза стенки штуцера.

## f6-1-2 — приёмка 2026-11-14 (повторная)

Задача уже выполнена и закоммичена (000cbeb37); по заданию довёл до критериев — проверил на текущем состоянии общей папки: `php -l` решателя и порта — чисто; `node --test Rita/tests/rita-vessel.test.mjs` — 8/8; `php Rita/tools/ports.php --check` — `solver.vessel` держит контракт; `php Rita/tools/layers.php --file=RitaShellVesselSolver` — слой competences, связей вверх 1/1. Все три рецепта §3б книги решателей (обечайка под внутренним давлением, вакуум с кольцами жёсткости, укрепление штуцеров) реализованы; строки проверки дописаны в EXPERIMENTS.md (E-c10a). Код не менялся.

## f6-1-3 — 2026-11-14

Сеть машин: `RitaFlowThermalSolver` решает гидравлику узловым Ньютоном — Рафсоном. Неизвестные — напоры свободных
узлов и расходы ветвей; уравнения — неразрывность `ΣQ_вых − ΣQ_вх + demand = 0` (отбор положителен) и потеря напора
ветви `H_i − H_j = R·Q|Q| + a·Q² − H0` у насоса (рабочая точка `H0 − aQ² = R·Q²` находится сразу, без внешнего цикла
по расходу). `R` собирается из Дарси — Вейсбаха (λ по Re: `64/Re` ламинарно, Суами — Джайн турбулентно), местных
потерь `ζ` и шероховатости из картины мира; явное `R` сцены имеет приоритет. Якоби аналитический, шаг дробится до
четырёх раз, сходимость по невязке `1e-9` и относительному шагу `1e-10`, не более 80 итераций. NPSH:
`NPSH_a = H_вс + (p_атм − p_пар)/(ρg) + v²/(2g)`, запас против `NPSH_r` сцены, порог 0,5 м из `rita_eng_flow_factor`.
Тепло: проводимость теплообменника `G = ε(NTU, Cr)·C_min` (противоток), стенки/рёбра `G = k·(F + η·F_рёб)`; узловая
система `ΣG(T_i − T_j) = P_i` решается `RitaDenseMatrix::solveSymmetric`, источник нагрузки берётся из сцены.
Единицы — СИ (м, м³/с, Па, К, Вт). Отказы — кодом (`input`, `fluid`, `network.nodes|branches|node|reference|branch|convergence`,
`branch.diameter|length|zeta|pump`, `thermal.ambient|node|flow|wall|singular`, `calculation`), русских строк в PHP нет.

Нормы — в `Rita/kb/99-repair-fluid-network.sql`: `rita_eng_flow_factor` (`npsh_margin_min` 0,5 м, `atmosphere_pa`
101325, `gravity` 9,80665) и `rita_eng_fluid_curve` (давление пара воды 20/40/60/80/100 °C, плотность и вязкость воды
80/100 °C, `cp` воды/воздуха/масла, масло ISO VG46). Строки намеренно не добавлялись в `rita_eng_fluid_property`:
чужой тест `tests/rita-eng-knowledge.test.mjs` проверяет там ровно 12 строк. `data()` сливает обе таблицы и
интерполирует по температуре.

Реальный вход: порт `solver.flow` (`Rita/brain/ports/FlowThermalPort.php`, контракт `Rita/contracts/solver.flow.json`,
имя через точку — как `solver.vessel` и `solver.joint`, в отличие от `solver-flow.json` в доке 10) зарегистрирован в
`RitaPorts::MAP`. Пример порта — контур «бак → насос → нагрузка → обратная линия» плюс теплообменник.

Файлы: `Rita/brain/competences/engineering/solvers/RitaFlowThermalSolver.php`,
`Rita/brain/ports/FlowThermalPort.php`, `Rita/contracts/solver.flow.json`,
`Rita/kb/99-repair-fluid-network.sql`, `Rita/tests/rita-flow-thermal.test.mjs` (10 тестов),
`Rita/brain/competences/engineering/README.md`, `Rita/brain/ports/README.md`, `Rita/brain/ports/RitaPorts.php` (одна
строка карты), журналы (`EXPERIMENTS.md` E-c11, `LIMITS.md` L-288c, `65-HYPOTHESES-INBOX.md` П-c11, `DOUBTS.md` D-c11).

Проверки: `node --test Rita/tests/rita-flow-thermal.test.mjs` — 10/10 (явное `R`: `Q = √(ΔH/R)`; неразрывность
`H = 10 − R·Q²`; насос `H0=20, a=5000, R=200000` — `Q=0,00988`, `H=19,512`, мощности; NPSH 11,40 и запас 7,40 м,
отказ 4 м; тепло 1500 Вт при `UA=250` — `T=299,17 К`, баланс; местные потери из KB — отвод `elbow_90 long_radius`;
разветвление на два свободных узла; противоточная холодная сторона 0,0005 м³/с — `ε=0,00573`; восемь отказов кодом;
порт через `RitaPorts`). `php -l` решателя, порта и `RitaPorts` — чисто. `node --test tests/rita-eng-knowledge.test.mjs`
— 11/11 (12 строк `eng_fluid_property` не тронуты). `node --test Rita/tests/rita-contracts.test.mjs` — 3/3.
`php Rita/tools/ports.php --lock` — 44 контракта; `--check --db=:memory:` — `solver.flow` держит контракт.
`php Rita/tools/layers.php` — слова 5033/5033; красным только чужие README (`core` — `engineer/RitaChiefEngineer.php`;
`reasoning` — `proto/RitaProtoJournal.php`, `proto/RitaProtoReadiness.php`). `node Rita/tools/build-kb.mjs --check` —
снимок устарел из-за новых таблиц, пересобирает интегратор.

Ограничения (L-288c): λ — без полного Колбрука; при всех заданных напорах сопротивление трения ветви берётся по
начальному расходу; теплообменник — одна ёмкость на узел; `NPSH_r` — из сцены; новые таблицы не входят в
`std-verify.php` (чужой список дорожки k), снимок `build-kb` пересобирает интегратор. Регистрация `solver.flow`,
контракт и строки README уже в main с чужим коммитом `acd36cccd` (e/f4-4-4), а класс и решатель ещё не закоммичены:
чистый main до коммита новых файлов падал бы на `RitaPorts::passports()` (L-287r).

## f6-1-2 — доведение 2026-11-14 (конические днища)

Решатель и порт уже были в main; по заданию не переписывал, а довёл до «конические/эллиптические днища» из
`11-CODEBASE-BLUEPRINT-40K.md` (строка 81). Добавлена ветка конического днища (`kind` начинается с `con`): полуугол
при вершине `α` из сцены `alpha`/`half_angle` (градусы) либо из `rita_eng_vessel_stability`
(`cone_half_angle/conical` = 30°, новая строка в `Rita/kb/99-repair-vessels.sql`), толщина
`s_r = p·D/(2·φ·[σ]·cos α − p)`, допускаемое давление `[p] = 2·φ·[σ]·cos α·(s−c)/(D+(s−c))`; в ответе — `conical`,
`alpha`, `cos_alpha`, приведённый `R = D/(2·cos α)`. Формула проверки (`formula_tex`) и `governing_vars` зависят от
вида днища. Неверный вид/угол — отказ `head.kind`, перегрузка по прочности — `head.s`. Эллиптические, отбортованные и
полусферические днища не тронуты.

Файлы: `Rita/brain/competences/engineering/solvers/RitaShellVesselSolver.php`, `Rita/kb/99-repair-vessels.sql`,
`Rita/tests/rita-vessel.test.mjs` (9 тестов), журналы (`EXPERIMENTS.md` E-c10b, `LIMITS.md` L-283c/L-285c,
`65-HYPOTHESES-INBOX.md` П-c10b, `DOUBTS.md` D-c10b).

Проверки: `php -l` решателя — чисто; `node --test Rita/tests/rita-vessel.test.mjs` — 9/9 (коническое `D=1000, p=1.6,
σ=160, φ=1, α=30`: `cos α=0,86603`, `R=577,35`, `s_r=5,80703`, `[p]=1,6`; α=45° толще; α=90° — `head.kind`; прежние
обечайка, днища, вакуум, штуцеры, отказы и порт — зелёные); `php Rita/tools/ports.php --check` — `solver.vessel` держит
контракт; `php Rita/tools/layers.php` — слов 5033/5033 (красное только по чужому `reasoning/proto` README).

Ограничения: полуугол по умолчанию 30° — типовой, не единственный (L-283c, D-c10b); краевые условия у вершины,
отбортовка и сопряжение конуса с обечайкой не считаются; прочность и устойчивость самого кольца жёсткости по-прежнему
не проверяются.

## f6-1-4 — 2026-11-14

Задача: клиентское зеркало `Rita/js/solvers/rita-flow-tol-solver.mjs` — потоки/тепло (`RitaFlowThermalSolver`) и
размерные цепи (`RitaToleranceChain`) — и порт `solver.flow` (ai-engineer/11, строка 40).

Что сделано. Новый файл `Rita/js/solvers/rita-flow-tol-solver.mjs` — общий код страницы: точное зеркало PHP-решателя
сети (узловой Ньютон — Рафсон по напорам свободных узлов и расходам ветвей, Дарси — Вейсбах с местными потерями и
шероховатостью, характеристика насоса `H0 − a·Q²`, рабочая точка, мощность, запас `NPSH_a − NPSH_r`, противоточная
эффективность `ε(NTU, C_min/C_max)`, стенка/оребрение `G = k·(F + η·F_рёбер)`, установившиеся температуры Холецким) и
размерной цепи 1D (`min-max` в целых долях `1e-9` мм, ГОСТ 16320). Ради совпадения до `1e-6` повторены не только
формулы, но и порядок ветвлений и линейное ядро: плотная матрица, QR Хаусхолдера и Холецкий с детектором механизма
(`DenseMatrix`) — зеркало `RitaDenseMatrix`, поэтому совпадают и `iterations`, и `residual`. Справочники картины мира
(плотность, вязкость, давление пара, теплоёмкость, запас NPSH, атмосфера, тяготение, местные потери, шероховатость)
клиент базой не читает: они приходят вторым аргументом `data` (строение как у PHP `data()`), собрать их из снимка
помогает `buildFlowData(tables)`; жидкость можно задать и явным блоком сцены. Экспорт: `solveFlow`, `solveTolerance`,
`solveByKind` (`flow`/`tol`), `buildFlowData`, классы `RitaFlowThermalSolver`, `RitaToleranceChain`.

Реальный вход: порт `solver.flow` (`Rita/brain/ports/FlowThermalPort.php`, контракт `Rita/contracts/solver.flow.json`)
уже зарегистрирован в `RitaPorts::MAP` и держит контракт (задача f6-1-3); зеркало сверяется с тем же PHP-решателем
истинным путём. Порт не менялся.

Файлы: `Rita/js/solvers/rita-flow-tol-solver.mjs` (новый), `Rita/tests/rita-flow-tol.test.mjs` (новый), журналы
(`EXPERIMENTS.md` E-c12, `LIMITS.md` L-289c, `65-HYPOTHESES-INBOX.md` П-c12, `DOUBTS.md` D-c12).

Проверки: `node --test Rita/tests/rita-flow-tol.test.mjs` — 9/9 (сверка PHP↔JS до `1e-6` на 14 сценах потока — отказ
и успех, включая `iterations`/`residual`: ветвь `Q=√(ΔH/R)`, неразрывность, насос+NPSH+тепло, разветвление, местные
потери `elbow_90/long_radius`, шероховатость `carbon_steel`, противоточная холодная сторона, стенка с оребрением и
пределом, семь отказов; и на 6 случаях цепи; независимая аналитика: `p=ρ·g·H`, `H=200000·Q²`, `NPSH_a`, `T=293,15+1500/G`,
ε(NTU) противотоком, `nominal=10`, `es=ei=0,1`, `tolerance=0`). `node --test Rita/tests/rita-flow-thermal.test.mjs
Rita/tests/rita-tolerance-chain.test.mjs` — 16/16 (PHP-решатели не тронуты). `node --check` зеркала — чисто.
`php -l` порта и обоих PHP-решателей — чисто. `php Rita/tools/ports.php --check` — `solver.flow` держит контракт.
`php Rita/tools/layers.php` — слов 5033/5033, связей 33/33 (красное только по чужим README `think`/`reasoning`).

Ограничения (L-289c, D-c12): зеркало работает только с переданными справочниками `data` (снимок `Rita/snapshot/kb.json`
пока не содержит `rita_eng_fluid_curve`/`flow_factor`/`local_loss`/`roughness` — в браузере их надо положить в снимок
или передать блоком); числа норм в JS не вписаны. Группа `flow` в общий стенд `tools/solvers-parity-check.mjs` не
добавлена — файл чужой дорожки d, сверка живёт в своём тесте. `nF=0`, λ без полного Колбрука, одна ёмкость на узел,
`NPSH_r` из сцены — те же упрощения, что у PHP (D-c11).

## f6-2-1 — 2026-11-14

Задача: `RitaToleranceChain` — автоизвлечение 1D-размерных цепей вдоль осей сборки из графа сопряжений (ai-engineer/04, §5;
ai-engineer/11, строка 35). Предыдущие запуски дорожки (c-f6-2-1, c-f6-2-1-r2) сдохли на нехватке кредитов, кода не
оставили — `RitaToleranceChain.php` был 145 строк (только `solve`).

Что сделано. В `RitaToleranceChain` добавлены `extract($assembly, $options)` и `solveAssembly($assembly, $options)`.
Вход — граф сопряжений: `parts[]` с именованными гранями (`axis`, `at` — номинал вдоль оси, мм, `es`/`ei` — отклонения
лица) и `mates[]` (`kind` из `coincident|distance|offset|flush`, `bodyA/bodyB`, `a/b`, `offset`, `es`/`ei`). Грань —
узел, размер между соседними по `at` гранями детали и сопряжение граней разных деталей — рёбра; цепь — замкнутый
контур (обход в глубину с меткой при заходе, фундаментальные циклы; контуры только с размером детали). Замыкающее
звено: номинал A_Δ = Σ ξᵢ Aᵢ, середина поля E_cΔ = Σ ξᵢ E_ci и допуск максимума-минимума T_Δ = Σ Tᵢ, откуда
es = E_cΔ + T_Δ/2, ei = E_cΔ − T_Δ/2; знак ξ = +1 увеличивающее / −1 уменьшающее, ориентация контура — по
неотрицательному номиналу. Всё в целых долях `1e-9` мм: половина допуска цела, так как Σξ(es+ei) ≡ ΣT (mod 2).
`solveAssembly` проверяет зазор по `target_gap_min`/`target_gap_max` (абсолютные границы `nominal+ei … nominal+es`),
считает `passed`/`failed`. Отказы — кодом без русских строк: `input`, `part.<i>.id|duplicate`, `part.<id>.features`,
`part.<id>.feature.<name>.axis|at|tolerance`, `mate.<i>.a|b`; разноосное сопряжение и неподходящий вид — в `warnings`
без падения. `solve` не тронут (см. ограничения).

Файлы: `Rita/brain/competences/engineering/solvers/RitaToleranceChain.php` (+~260 строк),
`Rita/tests/rita-tolerance.test.mjs` (новый, 8 тестов),
`Rita/brain/competences/engineering/README.md` (строка решателя дополнена),
журналы (`EXPERIMENTS.md` E-c13, `LIMITS.md` L-290c, `65-HYPOTHESES-INBOX.md` П-c13, `DOUBTS.md` D-c13).

Проверки: `node --test Rita/tests/rita-tolerance.test.mjs` — 8/8 (вал 100±0,1 в расточке корпуса и вал 99,5±0,05:
номинал 0,5, es 0,15, ei −0,15, допуск 0,3, зазор `[0,35; 0,65]`, знаки корпус +1 / вал −1; пределы `[0,35;0,65]` →
проход, `[0,4;0,65]` и `[0,35;0,6]` → отказ; две независимые цепи 0,5±0,15 и 1,0; ось y отдельной цепью;
`distance` с `offset` 0,5 даёт 2,5; дерево без контуров — цепей нет, `ok`; номинал извлечённой цепи сходится с
`solve`; 9 отказов кодом, без кириллицы). `node --test Rita/tests/rita-tolerance-chain.test.mjs` — 6/6 (не задета);
`node --test Rita/tests/rita-flow-tol.test.mjs` — 9/9 (JS-зеркало не задето); `php -l RitaToleranceChain.php` — чисто.

Ограничения (L-290c, D-c13): извлечение видит только оси граней (косые/повёрнутые и `coaxial`/`parallel`/`angle`/
`gear_ratio` к 1D-цепи не сводятся); несоседние грани одной детали через контур не связываются. Порт `solver.tol`
и связка посадок с `fits.mjs`/`cad-gdt.mjs` — задача f6-2-4; вероятностный ГОСТ 16320 и автоподбор посадок — f6-2-2;
порт в этой задаче не создавал (его файлы закреплены за f6-2-4), решатель вызывается напрямую и тестом.
`RitaToleranceChain::solve` при смешанных знаках ξ считает отклонения знаковой суммой (es = Σξ es), а не E_c ± T/2:
на образце старого теста это даёт `tolerance = 0` вместо 0,2 — оставлено как есть ради согласия с `solve`-тестом и
JS-зеркалом, правильное замыкающее звено выводит `extract`; перевести `solve` на физическую форму — f6-2-2 (D-c13).

## f6-2-1 — 2026-11-14, второй проход: ворота и настоящий вход

Прошлый проход не прошёл ворота раннера: `Rita/brain/ports/ResearchSearchPort.php` (дорожка a) требовал шлюз по
`dirname(__DIR__, 2) . '/knowledge/research/...'`, то есть `Rita/knowledge/research/…`, а файлы лежат в
`Rita/brain/knowledge/research/…`. Пока порт не загружался, не грузился и `RitaPorts`/`RitaToleranceChain` на воротах.
Правка чужая и минимальная (одна строка каждого `require`, `dirname(__DIR__)`), разрешена правилом «без этого задача не
подключается».

Чтобы решатель был на настоящем входе (а не только в тесте), добавлен порт `solver.tol` (`Rita/brain/ports/TolerancePort.php`):
`NAME='solver.tol'`, `OUT='solver-tol'`, вход `{action, assembly, options?}`, действия `extract` и `solve_assembly` —
тонкая обёртка над `RitaToleranceChain`; контракт `Rita/contracts/solver-tol.json` (v1, doc 10) описывает обе формы
(поля `mode/chain_count/gap_min/gap_max/passed/failed/fits/prob_reject` — необязательные). Порт внесён одной строкой в
`RitaPorts::MAP` и в таблицу `Rita/brain/ports/README.md`. Порт намеренно не делает посадок и вероятностного расчёта —
это f6-2-2/f6-2-4.

Файлы второго прохода: `Rita/brain/ports/ResearchSearchPort.php` (путь require), `Rita/brain/ports/TolerancePort.php`
(новый), `Rita/contracts/solver-tol.json` (новый), `Rita/contracts/contracts.lock.json` (перезаписан через
`ports.php --lock`), `Rita/brain/ports/RitaPorts.php` (+1 запись реестра), `Rita/brain/ports/README.md` (+1 строка),
журналы (`EXPERIMENTS.md` E-c14, `65-HYPOTHESES-INBOX.md` П-c14, `DOUBTS.md` D-c14).

Проверки: `php -l` на `RitaToleranceChain.php`, `TolerancePort.php`, `RitaPorts.php`, `ResearchSearchPort.php` — чисто;
`node --test Rita/tests/rita-tolerance.test.mjs` — 8/8; `rita-tolerance-chain.test.mjs` — 6/6; `rita-flow-tol` — 9/9;
`rita-solvers-parity` — 21/21; `rita-audit-core` — 2/2; `rita-contracts` + `rita-layers` — 4/4; `php Rita/tools/layers.php` —
✓ 5033/5033, длинных файлов 0; `php Rita/tools/ports.php --lock` — 47 контрактов, `--check` — `solver.tol` и все порты
«стык держит контракт», дрейфа нет.

Ограничения: порт — тонкая обёртка, плоский вход doc 10 (`chain_links`) не поддержан, вход — сборка целиком (D-c14);
`extract`/`solveAssembly` не переведены в JS-зеркало (`rita-flow-tol-solver.mjs` пока только `solve`) — это f6-2-4;
вероятностный расчёт и посадки — f6-2-2.

## f6-2-3 — 2026-11-14

Задача: `RitaRobustSweep` — матрица чувствительностей ∂g_k/∂x_i и тест перегрузки +20 % (ai-engineer/11, строка 37;
ai-engineer/04, §2; ai-engineer/07, §2, уровень 1 ремонта).

Сделано. Новый решатель `RitaRobustSweep` (многомерный анализ чувствительности и запаса робастности). Условие
предельного состояния задаётся выражением g_k(x) над переменными (`RitaExpression`), знак: g_k ≤ 0 — выполнено,
g_k > 0 — нарушено (то же соглашение, что у главного инженера). Матрица J[k][i] = ∂g_k/∂x_i считается центральной
конечной разностью с относительным шагом 1e-5·|x| (пол 1e-7); из неё — логарифмическая чувствительность
(эластичность) S_ki = (x_i/g_k)·∂g_k/∂x_i и доля влияния |S| внутри условия. Тест перегрузки: нагрузки (`kind = load`
или явный список `loads`) умножаются на (1 ± load_factor), по умолчанию +20 %; условия пересчитываются, а запас до
отказа берётся линейно по наклону slope_k = Σ (∂g_k/∂x_i)·x_i: margin₀/|slope| (вверх — при slope > 0, вниз — при
slope < 0). Статус: `violated` (уже нарушено), `fragile` (запас < порога 10 %), иначе `robust`. Методы `sweep`,
`overload`, статический `number` (число в текст формулы без экспоненты). Отказы — кодом без русских строк:
`variables`, `variable.<i>.name|value|step|duplicate`, `constraints`, `constraint.<i>.name|expression|duplicate|variable|evaluate`.

Настоящий вход. Порт `solver.tol` получил действие `robust_sweep`: из `extract` берётся цепь (первая не прошедшая
пределы), по её звеньям строятся переменные (`n<i>` номинал, `es<i>`/`ei<i>` отклонения) и выражения условий
gap_low = gap_min − min_abs, gap_high = max_abs − gap_max (min_abs = Σ_{ξ+1}(n+ei) − Σ_{ξ−1}(n+es), max_abs —
симметрично); «нагрузки» — отклонения всех звеньев (рост процесса на 20 %). Пределы `target_gap_min`/`target_gap_max`
обязательны, иначе `gap_bounds`. Контракт `solver-tol.json` поднят до v3 (добавлены необязательные поля
variables/jacobian/gradients/loads/overload/robustness); замок `contracts.lock.json` не перезаписывал — версия
отличается, дрейфа `ports.php --check` не видит.

Файлы: `Rita/brain/competences/engineering/solvers/RitaRobustSweep.php` (новый, ~370 строк),
`Rita/brain/ports/TolerancePort.php` (действие `robust_sweep`, `require`, FILES), `Rita/contracts/solver-tol.json`
(v3), `Rita/brain/competences/engineering/README.md` (строка решателя), `Rita/tests/rita-tolerance.test.mjs`
(3 новых теста), журналы (`EXPERIMENTS.md` E-c16, `LIMITS.md` L-c16, `65-HYPOTHESES-INBOX.md` П-c16, `DOUBTS.md` D-c16).

Проверки: `node --test Rita/tests/rita-tolerance.test.mjs` — 14/14 (матрица ∂g/∂x условия P·L/W: ∂/∂P = L/W,
∂/∂L = P/W, ∂/∂W = −P·L/W², эластичности −1, −1, +1; перегрузка: запас 1,0 robust, 0,05 fragile при +20 % нарушено,
базовое нарушение violated; порт robust_sweep — чувствительность нижней границы зазора к номиналам ±ξ, рост
отклонений на 20 % остаётся в поле, без пределов `gap_bounds`); `rita-tolerance-chain` 7/7, `rita-flow-tol` 9/9,
`rita-solvers-parity` 21/21, `rita-audit-core` 2/2, `rita-contracts`+`rita-layers` 4/4; `php -l` решателя и порта —
чисто; `php Rita/tools/ports.php --check --db=:memory:` — `solver.tol` и все порты держат контракт; `php Rita/tools/layers.php`
— ✓ 5033/5033, длинных файлов 0.

Ограничения (L-c16, D-c16): матрица — конечной разностью, для нелинейных условий запас до отказа линеен (пересчёт
решателем не делается — из PHP нет обратного вызова); «перегрузка» применяется к переменным `kind = load` (у порта —
к отклонениям звеньев, не к усилиям); плоский вход doc 10 (`chain_links`) не поддержан — согласуется в f6-2-4;
JS-зеркало `RitaRobustSweep` не писал (задача выражает только PHP-решатель).

## f6-2-4 — 2026-11-14

Задача: порт `solver.tol` и связка посадок с `assets/js/cad/fits.mjs` и `cad-gdt.mjs` (ai-engineer/23, Ф6-L2; ai-engineer/04, §5;
ai-engineer/06, И5 «автоматический перенос посадок из расчёта И3»). Файлы владения: `TolerancePort.php`,
`RitaToleranceChain.php`, `contracts/solver-tol.json`, `rita-flow-tol-solver.mjs`, `tests/rita-tolerance.test.mjs`,
`tests/rita-flow-tol.test.mjs`.

Что сделано. (1) **Порт `solver.tol`** (настоящий вход) получил плоский вход документа 10
`{chain_links, target_gap_min, target_gap_max, mode}` (без действия и сборки): готовая цепь звеньев идёт прямо в
`RitaToleranceChain::solve`, ключи режима (`mode`/`risk`/`scatter`) берутся из входа, затем из `options`, пределы — из
`target_gap_min/target_gap_max`/`gap_min/gap_max`. Закрыт остаток D-c14 (плоский вход не поддержан). `IN` порта
сделан необязательным (`?string`/`?array`, добавлен `chain_links`). (2) **Связка посадок с чертежом**: каждая
подобранная посадка теперь несёт и классы ГОСТ (`hole_class`/`shaft_class`), и имена сторон (`hole`/`shaft`) —
`RitaToleranceChain::selectFitsRun` (PHP) и его JS-зеркало. (3) **JS-зеркало `rita-flow-tol-solver.mjs`** дополнено
`extract`/`solveAssembly`/`selectFits` (фундаментальные циклы графа сопряжений обходом в глубину, вероятностный режим
ГОСТ 16320, подбор ГОСТ 25346) и экспортами `extractChains`/`solveAssembly`/`selectFits`; совпадение PHP↔JS до 1e-6.
(4) **Мост `Rita/js/solvers/rita-flow-tol-fits.mjs`** (новый): связывает посадку с `assets/js/cad/fits.mjs` (ISO 286 —
отклонения отверстия/вала, предельный зазор и характер через `deviations`/`fitPair`/`fitDevText`) и
`assets/js/cad/cad-gdt.mjs` (рамки `position`/`coax`/`runout`/`runout-total` через `GDT_GLYPH`/`gdtValue`). Функции:
`parseFitCode`, `fitChainLinks` (посадка → звенья цепи, отверстие +1, вал −1), `fitClearanceChain` (цепь + решение
зеркалом `RitaToleranceChain`), `fitsToDrawing` (посадки решателя → `metadata.fits` листа ЕСКД, читается `planFits`),
`gdtFrames` (рамки), `checkFitCatalog` (сверка `rita_eng_fit` с ISO 286 — совпадение/дрейф). Закон Риты соблюдён: в
коде только порядок, числа стандарта — в `fits-data.mjs`, функция сопряжения — строка `rita_eng_fit`.

Файлы: `Rita/brain/ports/TolerancePort.php`, `Rita/brain/competences/engineering/solvers/RitaToleranceChain.php`,
`Rita/contracts/solver-tol.json` (v4: плоский вход и имена сторон), `Rita/js/solvers/rita-flow-tol-solver.mjs`,
`Rita/js/solvers/rita-flow-tol-fits.mjs` (новый), `Rita/tests/rita-tolerance.test.mjs`,
`Rita/tests/rita-flow-tol.test.mjs`; журналы (`EXPERIMENTS.md` E-c17, `65-HYPOTHESES-INBOX.md` П-c17, `DOUBTS.md` D-c17).

Проверки: `node --test Rita/tests/rita-tolerance.test.mjs` — 15/15 (новая: плоский вход — замыкающее звено 10,
es 0,2, ei 0, допуск 0,2, зазор 10,0…10,2, `pass`; вероятностный — доля 0,0027; посадка несёт `hole`/`shaft`);
`node --test Rita/tests/rita-flow-tol.test.mjs` — 15/15 (3 сверки PHP↔JS: извлечение цепей на 6 сценах, сводка
сборки с вероятностным режимом, подбор посадок на 5 запросах; 3 связки: H7/k6 Ø40 — отверстие +0,025/0, вал
+0,018/+0,002, зазор −18…23 мкм, `planFits` даёт `⌀40 H7/k6` «переходная»; рамки `Ø0,05`/`0,03`; сверка справочника
— совпадение и дрейф); `rita-tolerance-chain` 7/7, `rita-solvers-parity` 21/21, `rita-audit-core` 2/2,
`rita-contracts`+`rita-layers` 4/4; `php -l` обоих PHP — чисто; `php Rita/tools/ports.php --check --db=:memory:` —
`solver.tol` держит контракт v4, дрейфа нет (версию поднял, замок не перезаписывал); `php Rita/tools/layers.php` —
✓ 5033/5033, длинных файлов 0. `assets/js`/`web/cad.html`/`src/brep` не менял — синхронизация десктопа не нужна.

Ограничения (D-c17, П-c17): номинал посадки (диаметр сопряжения) в мост передаётся снаружи — размерная цепь 1D
диаметр не выводит; сверка справочника — при одном диаметре и пороге 1 мкм; связка — клиентский модуль рядом с
движком, полное подключение в выпуск ЕСКД (передача `metadata.fits`/`metadata.gdt` в `layoutSheet`) — дорожки e/f;
`parseFitCode` делит пару по регистру буквы и не разворачивает смешанную запись `k6/H7`. Дальше по дорожке —
следующая подорожка Ф6-L1/L2 закрыта, следующие — Ф7-L1 (ремонт) по каталогу ai-engineer/23.

## f7-1-1 — 2026-11-14

Сделано: уровень 1 ремонта `RitaDesignRepair` (ai-engineer/07 §2; ai-engineer/11, строка 61) — совместный конус
эластичностей по рядам сортамента. Модуль строит граф влияния от нарушенного условия `g_k(x) > 0` к управляемым
переменным, берёт логарифмическую чувствительность `S_ki = (x_i/g_k)·∂g_k/∂x_i` (для степенного закона `g ~ x^p`
эластичность равна показателю `p`; показатели — данные `rita_repair_elasticity`, правило физики ремонта — в SQL),
считает обратный шаг `r = util^(-1/p)` и сортирует переменные по `|S| / cost_penalty`. Шаг проверяется по **совместному
конусу** допустимых сдвигов: он не ухудшает уже зажатые соседние ограничения (закрывает провал парных ходов, E-69). Из
ряда сортамента выбирается ближайший типоразмер, закрывающий нарушение и остающийся в конусе (профиль — через
`RitaProfilePicker`, число — по возрастающему ряду). Рамный кандидат (`layout.frame2d`) пересчитывается настоящим
`RitaFrameSolver` по текущему профилю `frame_profile`, а исправленная сцена с явным сечением уходит в проверку
`solver.frame` (требование `auto_profile` снимается). Модуль подключён к реальному входу — порт `eng.repair`, который
уже звал `RitaChiefEngineer` (до задачи отвечал `port_absent`). Когда ряд исчерпан или все переменные упираются в
конус — честный `level: 0` и `next_level: 2` (уровни 2 и 3 — задачи f7-1-2/f7-1-3; доказательство несовместности —
f7-1-4).

Файлы: `Rita/brain/competences/engineering/repair/RitaDesignRepair.php` (новый, ~470 строк),
`Rita/brain/ports/EngRepairPort.php` (новый), `Rita/contracts/eng-repair.json` (v1),
`Rita/kb/99-repair-elasticity.sql` (новый: таблица `rita_repair_elasticity` + нормы `repair.norm`),
`Rita/brain/ports/RitaPorts.php` (регистрация `eng.repair`),
`Rita/contracts/contracts.lock.json` (замок после новой версии),
`Rita/brain/competences/engineering/README.md`, `Rita/brain/ports/README.md` (строки о файлах),
`Rita/tests/rita-design-repair.test.mjs` (новый, 8 случаев), `Rita/tests/rita-chief-engineer.test.mjs`
(минимально: стадия repair теперь `repaired`, а не `port_absent`; такт +1).

Проверки: `node --test Rita/tests/rita-design-repair.test.mjs` — 8/8 (знание SQL, рядный шаг профиля `60×60×4 →
100×50×4` по `Iy`, конфликт конуса при зажатой отстройке от резонанса → level 0, ряд диаметра `40 → 45` по кубу
напряжения, повтор хода по `history`, рамный кандидат — сцена поднята до `100×50×4` с явным `A/Iy/Wy`, порт держит
контракт, `no_violations` без отказов); `node --test Rita/tests/rita-chief-engineer.test.mjs` — 8/8;
`node --test Rita/tests/rita-contracts.test.mjs` — 3/3; `node --test Rita/tests/rita-repair-topology.test.mjs` —
3/3; `php Rita/tools/ports.php --check` — все стыки держат, `eng.repair` в списке; `php Rita/tools/layers.php` —
✓, слов 5033/5033 (новых русских строк в PHP нет); `node Rita/tools/build-kb.mjs --check` — снимок совпадает;
`php -l` трёх новых PHP — чисто.

Ограничения: уровень 1 поднимает сечение/размер только вверх по ряду (шаг вниз поддержан лишь для чисел, у профилей
нет); характеристики профиля берутся по сильной оси `Iy`, ориентация прямоугольной трубы не проверяется; эластичности —
степенные законы из `rita_repair_elasticity`, точная матрица чувствительностей решателя не зовётся (есть у
`RitaRobustSweep`); чужой `Rita/tests/rita-port-layout.test.mjs` падает на сценарии `findings.f1` и падал до задачи
(L-k22, L-c15) — не чинил. Дальше по подорожке — f7-1-2 (уровень 2: марка стали/тип подшипника, запрет «сталь на сталь
от прогиба»).


## f7-1-2 — 2026-11-14

Сделано: уровень 2 ремонта `RitaDesignRepair` (ai-engineer/07 §2; ai-engineer/11, строка 61) — смена марки
стали/сплава и типа подшипника, с запретом «сталь на сталь от прогиба». Лестница `repair()` теперь сперва зовёт
уровень 1 (`attemptLevel1`, прежний ряд с конусом), а при провале ряда — уровень 2 (`attemptLevel2`). Уровень 2
работает по переменным `design_vars` видов `material` и `bearing` (плюс неявная марка из `material_id` кандидата
или сцены рамы) и делает один ход:
(1) **смена марки** по оси дефицитного свойства: нарушенному предельному состоянию отвечает столбец материала
(`rita_repair_material`: прочность → `sigma_y_pa`, усталость → `sigma_endur`, износ → `hardness_hb`, коррозия →
`corr_group` с рангами `rita_repair_corr`), берётся самая дешёвая проверенная марка, у которой свойство выросло не
меньше `min_gain`. Правило физики «сталь на сталь не лечит прогиб» выражено данными: отказу по прогибу отвечает
модуль упругости, одинаковый у всех сталей, поэтому выигрыш недостижим и смена честно отказывается кодом
`material.same_modulus` (запись в новом поле `refused`, `next_level 3`). Для рамы марка обновляет предел, модуль и
плотность сцены (`material.yield/E/rho`, у стержней `E/rho`), проверка `solver.frame` перепривязывается.
(2) **смена типа подшипника** в том же порту: по нарушенному виду отказа берётся порядок видов
(`rita_repair_bearing`), из `rita_eng_std_part` подбирается самый лёгкий типоразмер нужного вида при том же
посадочном диаметре и в габарите `bounds.max_D`, чья динамическая грузоподъёмность достаточна на ресурс
(эквивалентная нагрузка — `rita_eng_bearing_factor`, долговечность — `RitaBearing`). Например, шариковый 6208 при
шейке ⌀40 уступает коническому 30208. Правила и числа — в SQL, в PHP только порядок.

Файлы: `Rita/brain/competences/engineering/repair/RitaDesignRepair.php` (+~330 строк: `repair`-лестница,
`attemptLevel2`, `materialMove`, `bearingMove`, `applyLevel2`, `patchMaterial`, `patchBearing`, загрузчики правил),
`Rita/kb/99-repair-material.sql` (новый: `rita_repair_material`, `rita_repair_corr`, `rita_repair_bearing`),
`Rita/tests/rita-design-repair.test.mjs` (+7 случаев), `Rita/brain/competences/engineering/README.md` (строка о
модуле дополнена уровнем 2); журналы (`EXPERIMENTS.md` E-c-f7-1-2, `65-HYPOTHESES-INBOX.md` П-c-f7-1-2, `DOUBTS.md`
D-c-f7-1-2). Контракт `eng-repair.json` не менялся: `refused` — дополнительное поле, проверщик формы лишние поля
допускает (замок не трогал).

Проверки: `node --test Rita/tests/rita-design-repair.test.mjs` — 15/15 (8 прежних уровня 1 + 7 новых: знание SQL,
смена марки `Ст3сп → Сталь 25` по прочности, запрет по прогибу (`level 0`, `material.same_modulus`, `refused[0].property
= E_pa`, `next_level 3`), обновление сцены рамы при смене марки (`mat:16gs`, yield 315, E 200000, rho обновлены),
смена подшипника `6208 → 30208` (`C ≥ required_C`), отказ когда отказ не про подшипник (`bearing.not_governing`),
победа уровня 1 над уровнем 2); `rita-chief-engineer` 8/8; `rita-repair-topology` 3/3; `rita-contracts` 3/3;
`php -l` файла — чисто; `php Rita/tools/layers.php` — ✓ (слова 5033/5033, связей вверх 33/33, длинных 0);
`php Rita/tools/ports.php --check --db=:memory:` — `eng.repair` держит контракт; `node Rita/tools/build-kb.mjs
--check` — снимок совпадает (новые таблицы вне снимка и каталогов).

Ограничения: смена марки требует, чтобы одна марка закрыла все нарушенные оси сразу (при недостижимой оси E ход
отказывается целиком — D-c-f7-1-2); конические подшипники в справочнике только 30204/30208, для прочих шеек берётся
следующий вид; C/C0 роликовых — оценочные, независимой сверки нет; `refused` не внесён в контракт. Дальше по
подорожке — f7-1-3 (уровень 3: топологические приёмы `rita_repair_topology`) и f7-1-4 (доказательство
несовместности ТЗ и порт `eng.repair`).

## f7-1-3 — 2026-11-14

Сделано: уровень 3 ремонта RitaDesignRepair (ai-engineer/07 §2, ai-engineer/10 §1.2; ai-engineer/11 строка 61) — топологические приёмы по таблице rita_repair_topology_move. Лестница repair() зовёт уровень 1 (ряд и конус), затем уровень 2 (марка и подшипник), затем level3Plan: вид отказа превращается в правило (или его синоним) и один ход над схемой. Пять приёмов: (1) add_strut — подкос из узла наибольшего прогиба к опоре под углом к оси: сцена рамы собирается с явным сечением, решается RitaFrameSolver до и после, ход принимается только по измеренному выигрышу прогиба (на образце 60x60x4: 4,297 к 0,146 мм, выигрыш 29,4 при пороге 1,5); сцена получает узел, стержень-подкос и опору, проверка solver.frame перепривязывается. (2) split_stage — деление одной ступени передачи на несколько по логарифму отношения (25 даёт две по 5 при пределе 6,3). (3) add_ribs — рёбра охлаждения добирают недостающую площадь теплоотдачи S = Q/(alpha умножить на разность температур); на образце 343 к 322,4 K семью рёбрами при пределе 323 K. (4) offset_axis — раздвижка узла вдоль свободной оси на глубину внедрения плюс зазор (6 + 4 = 10 мм) с пересчётом длины соединительного элемента. (5) swap_socket_head — замена болта с шестигранной головкой на винт с внутренним шестигранником того же диаметра по rita_repair_socket_head (M12: ключ 18 к 10), ход берётся, только если ключ укладывается в доступную зону. Числа норм (углы, отношения, площади рёбер, зазоры, размеры ключа) — строки SQL, в PHP только порядок. next_level после провала — 4, если топологический ход был приме́ним (идёт доказательство ТЗ f7-1-4), иначе 3 или 2.

Файлы: Rita/brain/competences/engineering/repair/RitaDesignRepair.php (+около 380 строк: repair-лестница, level3, level3Plan, applyTopology, applyLevel3, strutMove, splitStageMove, ribsMove, offsetMove, socketMove, загрузчики loadTopologyMoves и loadSocketHeads, геометрия сцены), Rita/kb/99-repair-topology.sql (новый: rita_repair_topology_move — 5 приёмов, rita_repair_socket_head — 6 размеров ключа), Rita/tests/rita-design-repair.test.mjs (+8 случаев), Rita/brain/competences/engineering/README.md (строка модуля дополнена уровнем 3), журналы (EXPERIMENTS.md E-c-f7-1-3, 65-HYPOTHESES-INBOX.md П-c-f7-1-3, DOUBTS.md D-c-f7-1-3). Контракт eng-repair.json не менялся.

Проверки: node --test Rita/tests/rita-design-repair.test.mjs — 23/23 (8 новых: знание SQL, подкос, ступени, рёбра, сдвиг, винт, отказ по тесной зоне с next_level 4, повтор хода); rita-repair-topology 3/3, rita-chief-engineer 8/8, rita-contracts 3/3; php -l файла — чисто; php Rita/tools/layers.php — 5033/5033; php Rita/tools/ports.php --check --db=:memory: — eng.repair держит контракт; node Rita/tools/build-kb.mjs --check — снимок совпадает.

Ограничения: приёмы держатся в своей таблице rita_repair_topology_move, а не в занятой дорожкой k rita_repair_topology (D-c-f7-1-3); только подкос проверяется решателем, рёбра, ступени, сдвиг и винт считаются по формуле правила; guard_cond не разбирается кодом; next_level 4 — указатель на f7-1-4. Дальше по подорожке — f7-1-4 (доказательство несовместности ТЗ и порт eng.repair).

## f7-1-4 — 2026-11-14

Сделано: уровень 4 ремонта RitaDesignRepair — строгое доказательство несовместности ТЗ (ai-engineer/07 §2; порт eng.repair, f7-1-4). Логика вынесена в новый трейт `RitaRepairProofTrait` (класс уже был близок к пределу длины файла `layers.php` 1500 строк: 1335 + ~260 доказательства = 1595; после разбивки класс 1352, трейт 262). Лестница `repair()` после провала уровней 1–3 зовёт `attemptProof`. Доказательство строится ТОЛЬКО при исчерпанном пространстве решений: топологический ход был приме́ним и не помог (`$level3['applicable']`) либо для нарушенного вида отказа топологического хода нет вовсе (`topologyRow === null`); иначе — честный `level 0` с прежним `next_level` (совместный конфликт конуса и «сталь на сталь» остаются как были). Для каждого нарушенного условия берётся наилучший доступный ход и показывается, что даже он оставляет условие нарушенным:
(1) **сечение/размер** — нужный рост переменной `r = util^(-1/p)` (показатель `p` из `rita_repair_elasticity`, `p < 0`) сравнивается с достижимым ростом по ряду: наибольший профиль `series_kind` в габарите `bounds` (`RitaProfilePicker::filter`) или наибольший размер ряда; если `have·(x_max/x0)^p > limit` — несовместность, код `series.max` или `bound.limit`;
(2) **марка материала** — нужное свойство (ось дефицита из `rita_repair_material`) `current·util` сравнивается с лучшей проверенной маркой; сертификат предполагает `have ∝ 1/свойство` (прочность/выносливость/твёрдость/модуль), код `material.max_property`;
(3) **узел/крепёж** — отказ уровня 3 `socket.still_blocked` (зона теснее ключа) доказывается наименьшим ключом `rita_repair_socket_head` (M6 → 5 мм), код `wrench.no_smaller_key`.
Ответ — `level 4`, `proof_infeasible` (схема `rita-repair-proof/1`): `verdict`, `code`, `governing` (сертификаты: current/required/achievable/лучший `have`), `bound` (нужное против доступного) и `minimal_change` — минимальное изменение входного требования (`{field, from, to}`), при котором решение появляется. Порт `eng.repair` отдаёт доказательство по контракту `eng-repair.json` (форма не менялась: `proof_infeasible` уже объявлено объектом; версия не поднималась, замок не трогался). `RitaChiefEngineer` уже читает `proof_infeasible` в `stageRepair` — правок не потребовал.

Файлы: `Rita/brain/competences/engineering/repair/RitaRepairProofTrait.php` (новый, 262 строки),
`Rita/brain/competences/engineering/repair/RitaDesignRepair.php` (трейт подключён, `PROOF_SCHEMA`, вызов `attemptProof` в `repair()`),
`Rita/brain/ports/EngRepairPort.php` (докблок про уровень 4, трейт в `FILES`),
`Rita/tests/rita-design-repair.test.mjs` (+4 случая, обновлён прежний тест про тесную зону),
`Rita/brain/competences/engineering/README.md` (строка модуля про уровни 1–4 + строка трейта),
журналы (`EXPERIMENTS.md` E-c-f7-1-4, `65-HYPOTHESES-INBOX.md` П-c-f7-1-4, `DOUBTS.md` D-c-f7-1-4).
Контракт `eng-repair.json` и `contracts.lock.json` не менялись.

Проверки: `node --test Rita/tests/rita-design-repair.test.mjs` — 27/27 (4 новых: (а) ряд 40…55 не даёт нужного диаметра `d_req = 40·4^(1/3) = 63,5 > 55`, `best_have = 400·(40/55)^3 = 153,9 > 100`, `minimal_change` поднимает предел с 100 до 153,9 МПа, код `series.max`; (б) сильнейшая сталь `mat:60s2a` (σ_т = 1,1 ГПа) не держит `2,2 ГПа`, `material.max_property`, предел с 150 до 300; (в) тесная зона 4 мм меньше наименьшего ключа 5 мм, `wrench.no_smaller_key`, зона с 4 до 5 мм; (г) порт `eng.repair` отдаёт доказательство по контракту; и отдельный случай «есть неиспробованный ход — доказательства нет», `level 1`, `proof_infeasible = null`); `node --test Rita/tests/rita-chief-engineer.test.mjs` — 8/8; `rita-repair-topology` + `rita-contracts` — 6/6; `php -l` обоих PHP — чисто; `php -r 'require "RitaRepairProofTrait.php";'` — трейт грузится; `php Rita/tools/layers.php` — моих нарушений нет (длинных файлов 0; красное только чужое: README `language/speech`, `language/understanding`, `ports` и русские строки в `ports/MorphPort.php`); `php Rita/tools/layers.php --file=RitaRepairProofTrait` — слой competences, `RitaDesignRepair` зависит от него; `php Rita/tools/ports.php --check --db=:memory:` — `eng.repair` и все стыки держат контракт.

Ограничения (D-c-f7-1-4): доказывается только несовместность условия ПО ОТДЕЛЬНОСТИ (ряд/материал/узел не достигают нужного); совместная несовместимость (каждое условие разрешимо, вместе — нет, как конфликт конуса уровня 1) остаётся `level 0`, а не `proof_infeasible`; коррозионная несовместность (`corr_group` — ранг, не величина) не покрыта; связка `minimal_change` с жёсткими границами `bounds.hard` из `rita-spec/1` не сделана (это сигнал человеку, а не авторешение). `RitaParetoSet.php` из файлов владения подорожки в этой задаче не создавался — вне заголовка f7-1-4 (доказательство + порт), остаётся на подорожку Ф7-L1/следующую.
