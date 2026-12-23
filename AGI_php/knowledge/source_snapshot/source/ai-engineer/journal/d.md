## f3-4-1 — 2026-11-14

Сделано: клиентское зеркало плоской стержневой рамы `Rita/js/solvers/rita-frame-solver.mjs` на плоских типизированных
матрицах `Float64Array` с индексацией `[i*N+j]` (ai-engineer/21): метод перемещений, шарниры на концах стержней
статической конденсацией, равномерная нагрузка `q` по местной оси `y`, свой Холецкий с безразмерным детектором механизма
(L-236, порог от нормы своей строки), реакции, усилия, момент и прогиб. Точка входа `solveFrame(scene)` и класс-зеркало
`RitaFrameSolver` (та же сцена мм/Н/МПа, что у PHP `RitaFrameSolver.php`). Добавлен стенд сверки `tools/solvers-parity-check.mjs`
(PHP ↔ JS на 6 канонических сценах плюс аналитика) и тест `Rita/tests/rita-solvers-parity.test.mjs` (11 сцен против PHP).

Файлы: `Rita/js/solvers/rita-frame-solver.mjs`, `tools/solvers-parity-check.mjs`, `Rita/tests/rita-solvers-parity.test.mjs`,
`Rita/docs/EXPERIMENTS.md` (E-d01), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-274), `Rita/docs/DOUBTS.md`.

Проверки: `node --test Rita/tests/rita-solvers-parity.test.mjs` — 7 из 7; `node tools/solvers-parity-check.mjs` — 6 случаев,
PHP↔JS расхождение `0` при пороге `1e-6` (замер максимального абсолютного и относительного расхождения — ровно ноль);
`node --check` обоих новых модулей; существующий `node --test Rita/tests/rita-frame-solver.test.mjs` — 8 из 8 (не менялся).
Стенд и тест открывают память `RitaMemory::open(':memory:')` без `deploy`: решателю рамы база не нужна (память в его коде
не используется), поэтому сверка не зависит от живых таблиц и идёт за 0,2 с вместо 3 с.

Замечание о concurrent-работе: пока шла задача, дорожка f3-2-1 переводила PHP `RitaFrameSolver` на `RitaDenseMatrix`
(плоские матрицы). Сверка с PHP прогнана после этого перевода и снова дала точное совпадение (0 при пороге `1e-6`).
У чужого теста `rita-frame-solver.test.mjs` деплой базы на миг падал (`NOT NULL constraint failed: rita_eng_material.alpha_k` —
одновременная правка инженерных таблиц дорожкой k); на своём пути это обойдено отказом от `deploy`, чужой тест не трогал.

Ограничения: зеркало — плоская постановка (`ux`, `uy`, `rz`), как PHP `RitaFrameSolver`; распределённая нагрузка только
равномерная по местной оси `y`. Единицы — мм, Н, МПа (расхождение с требованием СИ в ai-engineer/15 записано в DOUBTS).
Стенд сверки пока только рама: валы, подшипники и соединения (`rita-shaft-joint-solver.mjs`, 30 задач Тимошенко/Анурьева)
— задача f3-4-2.

## f3-4-2 — 2026-11-14

Сделано: клиентское зеркало решателей валов, подшипников и соединений `Rita/js/solvers/rita-shaft-joint-solver.mjs`
(≈700 строк) — точный перенос PHP-классов `RitaShaftSolver` (изгиб в двух плоскостях, кручение, σэкв по Мизесу, запас по
текучести, реакции, эпюры, отказы схемы), `RitaBearing` (L10, L10h, поправка a1·a23), `RitaKeyJoint` (смятие и срез
шпонки), `RitaBoltJoint` (срез, смятие, растяжение), `RitaWeldJoint` (срез и изгиб углового шва). Точки входа
`solveShaft`, `solveBearing`, `solveKeyJoint`, `solveBoltJoint`, `solveWeldJoint`, маршрутизатор `solveByKind(kind, input)`
и классы-зеркала тех же имён. Порядок арифметики и ветвлений повторён точно: ответ совпадает с PHP до `1e-6`.

Стенд `tools/solvers-parity-check.mjs` расширен до 30 задач Тимошенко/Анурьева в валах и соединениях (плюс 6 прежних
задач рамы — всего 36): каждая задача проверяется дважды — PHP↔JS до `1e-6` и независимо по закрытой формуле
справочника (относительная погрешность ≤ 1 %); флаги `--frame`, `--shaft-joint`, `--json`. Тест
`Rita/tests/rita-solvers-parity.test.mjs` расширен: сверка JS-зеркала с PHP на 22 задачах валов/соединений до `1e-6`,
аналитика по каждому виду, классы-зеркала, отказы кодом и прогон самого стенда (36 случаев) подпроцессом.

Файлы: `Rita/js/solvers/rita-shaft-joint-solver.mjs`, `tools/solvers-parity-check.mjs`,
`Rita/tests/rita-solvers-parity.test.mjs`, `Rita/docs/EXPERIMENTS.md` (E-d02), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d2),
`Rita/docs/DOUBTS.md`.

Проверки: `node tools/solvers-parity-check.mjs` — 36 случаев, PHP↔JS расхождение `0` при пороге `1e-6`, аналитика всех
30 задач сошлась; `node tools/solvers-parity-check.mjs --shaft-joint` — 30 из 30; `node --test
Rita/tests/rita-solvers-parity.test.mjs` — 18 из 18; `node --check` обоих новых модулей; `php -l` всех пяти PHP-решателей —
без замечаний; прежние тесты области (`rita-shaft-solver`, `rita-bolt-joint`, `rita-key-joint`, `rita-weld-joint`,
`rita-frame-solver`) — 33 из 33.

Ограничения: зеркало повторяет действующий объём PHP — без усталостного запаса (он в отдельном `RitaFatigue`) и без
автоподбора типоразмера подшипника (записано сомнением в DOUBTS). Единицы — мм, Н, МПа, как PHP.

## f4-2-1 — 2026-11-14

Сделано: ядро многотельных 3D-сопряжений `assets/js/cad/assembly/cad-assembly-mates.mjs` (≈470 строк) — невязки и
**аналитический** Якобиан шести видов сопряжений `coincident`, `coaxial`, `parallel`, `perpendicular`, `angle`,
`gear_ratio` по формулам ai-engineer/09 §3. Положение тела q = [t, w] (перемещение мм + вектор Родрига, рад); производная
мировой точки/направления взята точно: `∂(R(w)·v)/∂w = −R(w)·[v]×·Jr(w)`, где `Jr` — правый Якобиан SO(3) (в нуле
единичный, при малых углах — рядом). Признак совместим с `faceFrame` (`{kind,center,normal|axis,radius}`). Собрана общая
система `buildMateSystem({poses, mates, fixed})` → Φ и J сборки (столбцы — 6·свободных тел), а также `numericJacobian`
(мерило), `residualFunction`, `checkMateFrames` (проверка готовой посадки по мировым рамкам).

Настоящий вход: `Rita/js/rita-compile.mjs` в обработчике `mate` считает `checkMateFrames` на кадрах после хода тела и
хранит `mate.verify` (невязка посадки) в записи сопряжения — то же значение видно из документа.

Файлы: `assets/js/cad/assembly/cad-assembly-mates.mjs`, `Rita/js/rita-compile.mjs` (импорт и `verify`),
`Rita/tests/cad-assembly-mates.test.mjs`, `Rita/docs/EXPERIMENTS.md` (E-d03), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d3),
`Rita/docs/DOUBTS.md` (D-d3-01).

Проверки: `node --test Rita/tests/cad-assembly-mates.test.mjs` — 9 из 9 (Родриг/ортонормированность, точная производная
против численной, невязки `coincident`/`coaxial`/`parallel`/`perpendicular`/`angle`/`gear_ratio` по закрытым числам,
`buildMateSystem` Φ=0 и размеры, `checkMateFrames`, настоящий путь через `rita-compile`); `node --test
Rita/tests/rita-assembly.test.mjs` — 2 из 2 (чужой тест не ослаблен); `node --check` модуля, `rita-compile.mjs` и теста —
чисто. Аналитический Якобиан совпадает с численным при разнице < 1e-5 на всех видах.

Ограничения: `gear_ratio` — геометрическая невязка (параллельность осей + межосевое расстояние), передаточное число `i`
хранится параметром, фазовой связи зубчатой пары нет (DOUBTS D-d3-01). Ранг/DOF по SVD и минимальный конфликт — f4-2-3;
шаг Левенберга — Марквардта — f4-2-2; генерация `createMove` и полная интеграция — f4-2-4. Списки модулей хранилища
(`server/code/*.json`) не пересобирал: они уже устарели от других дорожек, пересборка — за интегратором.

## f4-2-2 — 2026-11-14

Сделано: решатель Левенберга — Марквардта поверх уже собранной системы сопряжений в
`assets/js/cad/assembly/cad-assembly-mates.mjs`. Добавлены плотная линейная подсистема `solveLinear` (Гаусс — Жордан с
выбором главного элемента, вырожденная матрица → `null`), нормальные уравнения `normalEquations` (`JᵀJ`, `JᵀΦ`), шаг
`lmStep` (`Δq = −(JᵀJ + λI)⁻¹JᵀΦ`, вариант демпфирования по `diag(JᵀJ)`), решатель сборки
`solveLevenbergMarquardt` с адаптивным λ (принятый шаг ×0,1, отвергнутый ×10), критерием `‖Φ‖∞ < 1e-9` и историей шагов,
посадка одной пары по мировым рамкам `solveMateFrames(type, frameA, frameB, { initial })` с детерминированными повторными
запусками (±90°/180° по осям, если первая попытка встала на стационарной точке невязки `parallel`), параметры стандартной
операции `createMoveFromPose(pose, center)`, преобразование рамки `transformFrame` и `axisAngleOf`. Причины отказа
различаются: `converged`, `max-iterations`, `stalled` (конфликт/нет убывания), `singular`, `no-free-variables`.

Настоящий вход: `Rita/js/rita-compile.mjs` в обработчике `mate` сначала берёт начальный сдвиг из `mateMove`, затем
уточняет посадку `solveMateFrames` по `faceFrame`; при невязке > 1e-6 команда падает с внятной ошибкой, а операция
`createMove` строится из `solved.pose` (`translate`, `rotateDeg`, `axis`, `center`), габарит тела — `poseBox`;
в записи сопряжения хранятся `verify`, `maxAbs`, `method: 'levenberg-marquardt'`, `iterations`.

Файлы: `assets/js/cad/assembly/cad-assembly-mates.mjs`, `Rita/js/rita-compile.mjs`,
`Rita/tests/cad-assembly-mates.test.mjs`, `Rita/docs/EXPERIMENTS.md` (E-d04), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d4),
`Rita/docs/DOUBTS.md` (D-d4-01).

Проверки: `node --test Rita/tests/cad-assembly-mates.test.mjs` — 15 из 15 (линейная подсистема и шаг, соосность из нуля за
3 шага `‖Φ‖∞ = 4e-12`, сборка трёх тел за 4 шага `‖Φ‖∞ = 1,8e-12` с межосевым 100,000000, переопределённый конфликт
`stalled` с компромиссом 1,5 мм, перпендикулярные оси `parallel` — 5 попыток до `‖Φ‖∞ = 1,1e-16`, плоскость с зазором и
`createMove`, настоящий путь через `rita-compile` с `method` и `iterations`); `node --test Rita/tests/rita-assembly.test.mjs`
— 2 из 2; `node --test Rita/tests/rita-mechanisms.test.mjs` — 4 из 4; `node --check` модуля, компилятора и теста — чисто.
RCL-посадка бруса вручную: `translate [0,0,-30]`, `verify 0`, `iterations 0` (начальное приближение уже точное), ошибок нет.

Ограничения: одиночное плоское сопряжение оставляет свободный поворот вокруг нормали — при наклонной начальной рамке
LM выбирает допустимый, но не минимальный по углу поворот (D-d4-01); ранг/DOF по SVD и минимальное конфликтное
подмножество — f4-2-3; параметрические `createMove` и полная интеграция — f4-2-4. Списки модулей хранилища
(`server/code/*.json`) и копию десктопа не пересобирал — по AGENT_CONVEYOR это делает интегратор; `cad-assembly-mates`
в них пока не вписан, отдельно проверю на приёмке.

## f4-2-3 — 2026-11-14

Сделано: анализ степеней свободы (DOF) и минимального конфликта переопределения в
`assets/js/cad/assembly/cad-assembly-mates.mjs`. Добавлена линейная алгебра: `transpose`, `normalizeColumns`, `rref`
(приведённый ступенчатый вид с выбором главного элемента), `matrixRank`, `nullSpace` (базис ядра в исходных
координатах, столбцы нормируются — ранг не зависит от разброса масштабов мм/мм·рад⁻¹). `analyzeDOF` даёт остаточные
степени свободы сборки `DOF = 6·свободных − rank(J)`, по-звенные DOF (ранг проекции ядра на шесть координат звена),
список «подвисших в воздухе» звеньев (`dof = 6`) и изолированных (без сопряжений). `findMinimalConflict` ищет
наименьшее подмножество сопряжений, чья невязка Φ не лежит в пространстве столбцов J (через левое ядро Jᵀ: есть y с
Jᵀy = 0 и yᵀΦ ≠ 0), перебором по возрастанию размера (до `maxSubsetSize`). `analyzeAssembly` объединяет решение LM,
DOF и конфликт в один отчёт (`consistent`, `fullyConstrained`, `dof`, `rank`, `redundant`, `bodies`, `floating`,
`conflictMates`).

Настоящий вход: `Rita/js/rita-compile.mjs` в обработчике `mate` запоминает мировые рамки посадки в `assemblyMates`;
при следующих ходах тела рамки его посадок сдвигаются `transformFrame` (тела считаются неподвижными, поэтому ранк и
конфликт инвариантны к выбору начала координат для каждого тела). После компиляции `analyzeAssembly` разбирает
сборку, опорным телом берётся первое, входящее в сопряжения только как неподвижное (`with`), и результат пишется в
`out.scene.assembly` (ключ `assembly` не входит в `mergeScene`, поэтому в `defineScene` не утекает).

Файлы: `assets/js/cad/assembly/cad-assembly-mates.mjs`, `Rita/js/rita-compile.mjs`,
`Rita/tests/cad-assembly-mates.test.mjs`, `Rita/docs/EXPERIMENTS.md` (E-d05), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d5),
`Rita/docs/DOUBTS.md` (D-d5-01, снято D-d3-01).

Проверки: `node --test Rita/tests/cad-assembly-mates.test.mjs` — 22 из 22 (линейная алгебра и нормировка; coaxial →
rank 4, dof 2, redundant 2; три тела без закрепления → dof 8, парящее звено dof 6; торец + ось + метка поворота → dof 0;
пара противоречивых `coincident` 0/3 мм → конфликт [0,1] при `gradientNorm < 1e-6`; лишняя соосность вне конфликта
[1,2]; `analyzeAssembly` со сходимостью; настоящий путь `rita-compile` — coaxial втулка/вал → `scene.assembly` rank 4,
dof 2, consistent, и две несовместимые посадки бруса → конфликт [0,1]). `node --test Rita/tests/rita-assembly.test.mjs`
— 2 из 2; `rita-mechanisms`, `rita-auto`, `rita-pattern-performance`, `rita-forms`, `rita-sketch`, `rita-research`,
`rita-funnel`, `rita-atlas`, `rita-mind` — все зелёные; `node --check` модуля и компилятора — чисто.

Ограничения: ранг — гауссовым исключением с нормировкой столбцов, а не SVD (D-d5-01); минимальный конфликт —
перебором до `maxSubsetSize`; опорное тело выбирается по правилу «только неподвижное в сопряжениях»; абсолютное
положение тел в отчёте не ведётся. Параметрические `createMove` и полная интеграция — f4-2-4. Списки модулей
хранилища (`server/code/*.json`) и копию десктопа не пересобирал — по AGENT_CONVEYOR это делает интегратор.

## f4-2-4 — 2026-11-14

Сделано: генерация параметрических `createMove` всей сборки и полная интеграция с `Rita/js/rita-compile.mjs`. В
`assets/js/cad/assembly/cad-assembly-mates.mjs` добавлены: топология сборки `mateGraph` (union-find по телам и
рёбрам-сопряжениям: тела, рёбра с признаком `closesLoop`, компоненты связности, обход от опоры); композиция
положений `composePose`, относительное `relativePose` и `rodriguesFromMatrix` (обратная к `rodrigues`); генератор
`generateAssemblyMoves`, который решает всю сборку единой системой невязок Φ всех сопряжений методом
Левенберга — Марквардта и для каждого подвижного тела порождает ту же стандартную операцию `createMove`
(`t + R·c − c` вокруг центра тела) — полная совместимость с `cad-doc.mjs`, лентой и undo/redo. `mateBody` вынесен
публично и совпадает с соглашениями `buildMateSystem` (bodyA/bodyB, a.body/b.body, moving/with).

Настоящий вход: `Rita/js/rita-compile.mjs` по `assemblyMates` строит `mateGraph`; для замкнутого контура решает
сборку целиком и записывает `scene.assemblyTopology` (замкнутость, рёбра с `closesLoop`, порядок от опоры),
`scene.assemblyMoves` (параметры ходов) и — при ненулевой поправке — корректирующие операции `createMove`
(параметры `solid/translate/rotateDeg/axis/center`, пометка `assembly` с методом и числом шагов), обновляя габариты
тел и мировые рамки посадок (`transformFrame`); при несходимости контура пишет `scene.assemblyError`. Разбор
DOF/конфликта (`scene.assembly`) идёт после генерации, уже по исправленным рамкам.

Файлы: `assets/js/cad/assembly/cad-assembly-mates.mjs`, `Rita/js/rita-compile.mjs`,
`Rita/tests/cad-assembly-mates.test.mjs`, `Rita/docs/EXPERIMENTS.md` (E-d06), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d6),
`Rita/docs/DOUBTS.md` (D-d6-01), `Rita/docs/LIMITS.md` (L-269d).

Проверки: `node --test Rita/tests/cad-assembly-mates.test.mjs` — 27 из 27 (топология дерева и контура, роли тел,
композиция/относительное положение и `rodriguesFromMatrix`, совместное решение треугольника зубчатых пар с
межосевым 100 → `‖Φ‖∞ < 1e-9`, оба тела двинулись, проверка готовности рамок каждой пары; противоречивый контур
100/100/400 → не сходится, `maxAbs > 1e-3`; настоящий путь RCL — три соосности → `closedLoop`, rank 8, dof 4,
consistent, `assemblyMoves` записан, ошибки нет). `node --test Rita/tests/rita-assembly.test.mjs` — 2 из 2;
`rita-mechanisms` 30/30 (в одной пачке с `rita-auto`/`rita-forms`/`rita-sketch`), `rita-funnel`/`rita-mind`/
`rita-pattern-performance`/`rita-atlas` — 41/41; `node --check` модуля и компилятора — чисто.

Ограничения: RCL-словарь сопряжений пока только `coaxial`/`coincident` — оба дают чисто поступательные ходы, поэтому
согласованный контур решается и попарно, а совместная поправка нулевая (корректирующие `createMove` на настоящем
пути появляются лишь при ненулевой поправке; полная отдача — с `gear_ratio`/`angle`/`parallel` в RCL, D-d6-01, L-269d).
Попарные ходы противоречивого контура остаются в операциях (инженеру виден конфликт через `scene.assembly.conflictMates`).
Списки модулей хранилища (`server/code/*.json`) и копию десктопа не пересобирал — по AGENT_CONVEYOR это делает интегратор.

## f4-3-2 — 2026-11-14

Сделано: масштабируемый детектор коллизий и зазоров сборки assets/js/cad/assembly/cad-clash-clearance.mjs (около 500 строк) поверх готовой B-Rep модели. Документ строится dryRunPlan один раз; тела индексируются в AABBTree из src/brep/spatial/spatial.js; пары ищутся запросом по расширенному габариту, а не полным перебором O(N²), и без предела maxPairs=24. Узкая фаза — габариты граней и точные расстояния треугольников (Ericson, как в cad-interfere), точный объём общего тела — булево CSG (bodyPolygons + csg intersect) прямо над двумя телами в памяти, без построения новых тел и без пересборки остальных; вложенные тела ловятся объёмом, когда грани снаружи не соприкасаются. Зазоры — точное минимальное расстояние сеток с отсечением по габаритам треугольников. Проворот звеньев — заметаемый габарит, точный зазор на шагах угла, ближайшее тело и угол; резьбовая пара принимается по явной глубине ввинчивания (>= 1,0d сталь, >= 1,5d чугун/алюминий). Общий аудит auditClashClearance даёт сводку и время.

Настоящий вход: Rita/js/rita-compile.mjs — опция compileCommands(..., { spatialAudit: true | объект }) строит out.spatialAudit по документу [operations, out.operations]; экспорт auditAssembly(operations, options) для внешних вызовов. Без spatialAudit ответ компилятора не меняется.

Файлы: assets/js/cad/assembly/cad-clash-clearance.mjs, Rita/js/rita-compile.mjs, tests/cad-spatial-audit.test.mjs, Rita/docs/EXPERIMENTS.md (E-d07), Rita/docs/65-HYPOTHESES-INBOX.md (П-d7), Rita/docs/DOUBTS.md (D-d7-01), Rita/docs/LIMITS.md (L-274d).

Проверки: node --test tests/cad-spatial-audit.test.mjs — 10/10 (150 брусов в ряд — 37–70 мс при пределе 300; пересечение 4000 мм³ с гранями-свидетелями; вложенный куб 8000 мм³; точный зазор 25 мм; резьба 12 >= 1,0d принята, 6 < 1,0d — коллизия; проворот рычага 60x10 — задевание при 30 градусах, свободный зазор 40−√925 ≈ 9,59 мм при 9,46 градуса; настоящий путь rita-compile с spatialAudit и экспорт auditAssembly). node --test tests/frontend/cad-interfere.test.mjs — 8/8; Rita/tests/cad-assembly-mates.test.mjs — 27/27; Rita/tests/rita-mechanisms.test.mjs — 4/4; tests/frontend/cad-rita-replays.test.mjs — 10/10; node --check модуля и компилятора — чисто.

Ограничения: объём пересечения — по триангуляции точных граней (кривые — APPROXIMATE, хорда до 5 градусов), сбой CSG — оценка по габаритам с approx: true только при подтверждённом контакте; зазоры по сетке, микронные натяги не различаются; резьбовая пара только по явному threadedPairs; проворот ищет соседей в пределах rotationGapCap (50 мм), глубже отдаёт atLeast; списки модулей хранилища и копию десктопа не пересобирал — по AGENT_CONVEYOR это делает интегратор. f4-3-1 (face-bvh.js) в main не появился (прошлый прогон дорожки), модуль от него не зависит: узкая фаза по габаритам граней встроена в cad-clash-clearance.mjs.

## f4-3-4 — 2026-11-14

Сделано: проверка оптических конусов обзора и освещения assets/js/cad/assembly/cad-fov-check.mjs (около 320 строк) и визуальная подсветка assets/js/cad/cad-spatial-overlay.mjs (около 260 строк). Конус объектива/светильника задаётся вершиной (apex), осью (axis или направлением на target), половинным углом (halfAngleDeg/fovDeg) и дальностью (rangeMm/far): модуль строит габарит конуса и берёт тела широкой фазой AABBTree поверх готового ядра (buildClashContext — одноразовая модель, тела в мм), а узкую фазу ведёт по треугольникам сетки, усечённым полосой near..range (Sutherland–Hodgman по двум плоскостям). Тело загораживает, если какая-нибудь точка его поверхности (вершины, рёбра с 6 делениями, центроид грани) лежит внутри усечённого конуса; мера свободы — свободный полуугол (минимальный угол тела от оси), отдаётся тело-загородитель, его угол и глубина первого препятствия по оси. Рабочие зоны (деталь, корпус объектива) принимаются через ignore/targets/zone. Подсветка собирает декларативные слои: коллизии — красным телом объёма пересечения с каркасом соседей (opacity 0,22), обзор — конусом (зелёный/алый) с осью-стрелкой и загородителем, доступ/выемка/силовой каркас — по входам; applySpatialOverlay показывает слои в настоящем виде сцены (showRitaMarks/showPickEdges).

Настоящий вход: Rita/js/rita-compile.mjs — spatialAudit: { fovs, overlay: true } считает out.spatialAudit.fov (checkFov), пишет out.spatialAudit.summary.fovIssues, роняет out.spatialAudit.ok при несвободном обзоре и собирает out.spatialOverlay (buildSpatialOverlay) по документу [operations, out.operations]. Без fovs/overlay ответ компилятора прежний.

Файлы: assets/js/cad/assembly/cad-fov-check.mjs, assets/js/cad/cad-spatial-overlay.mjs, Rita/js/rita-compile.mjs, tests/cad-spatial-audit.test.mjs, Rita/docs/EXPERIMENTS.md (E-d08), Rita/docs/65-HYPOTHESES-INBOX.md (П-d8), Rita/docs/DOUBTS.md (D-d8-01), Rita/docs/LIMITS.md (L-277d).

Проверки: node --test tests/cad-spatial-audit.test.mjs — 19/19 (FOV: точка внутри/вне конуса и нормирование; деталь впереди — свободный полуугол atan2(10,60)=9,462° при 45°, первое препятствие 50 мм; свободный конус atan2(60,55)=47,49°; тело позади вершины игнорируется; ближнее препятствие важнее дальнего, глубина 20 мм; лампа с ignore; конус без оси даёт ошибку строки; слой коллизий 4000 мм³ с каркасом соседей; конус и ось с загородителем и применение к виду; геометрия тела/конуса/стрелки; настоящий путь rita-compile с fovs и overlay, обратная совместимость). node --test Rita/tests/cad-assembly-mates.test.mjs + rita-assembly — 29/29; rita-mechanisms + rita-atlas — 8/8; node --check новых модулей, компилятора и теста — чисто.

Ограничения: загораживание ищется по точкам поверхности тела, а не точным пересечением треугольник–конус (тонкая косо расположенная пластина у самой оси может ускользнуть, D-d8-01); свободный полуугол при отсутствии тел — 90° (потолок); объём коллизии на слое подсветки — габаритное пересечение, а не точная форма булева; конусы берутся из явного списка fovs (автоопределения объективов по метаданным нет); списки модулей хранилища и копию десктопа не пересобирал — по AGENT_CONVEYOR это делает интегратор.

## au-y1 — 2026-11-14

Сделано: JS-зеркала догнали закоммиченный PHP (разборы AUDIT-y №1 и №3, строка аудита y в LIMITS.md). `Rita/js/solvers/rita-frame-solver.mjs` получил балку Тимошенко (`G`/`As`, Φ = 12·E·I/(G·As·L²), деление жёсткостей на 1+Φ), собственный вес (`rho`+`gravity`, распределённая нагрузка ρ·A·g/1000 по местным осям), проверки предельных состояний (Мизес по N/M/Q в трёх сечениях, устойчивость по φ(λ̄) СП 16.13330, прогиб, отстройка от резонанса) и первую частоту f₁ обратными итерациями с сокращением Гайяна безмассовых поворотов (детерминированный ЛКГ-старт, как `RitaDenseMatrix::startVector`); подбор профиля (`profile`/`design`) намеренно не переносился — он опирается на `RitaProfilePicker`/`rita_eng_profile`. `Rita/js/solvers/rita-shaft-joint-solver.mjs` получил статически неопределимый многоопорный вал (тип `multi` вместо отказа `support.indeterminate`, общий балочный решатель метода перемещений по ступеням, две плоскости), упругую линию (`misalignment` — углы перекоса в опорах, `deflections` — прогибы под венцами, проверки по `misalignment_limit`/`deflection_limit`) и 3D-нагрузки колёс (`wheels`: gear/belt/chain/sprocket, Ft=2T/dw, Fr=|Ft|·tanα/cosβ, Fa=hand·Ft·tanβ, момент Fa·dw/2 в эпюрах и реакциях).

Файлы: Rita/js/solvers/rita-frame-solver.mjs, Rita/js/solvers/rita-shaft-joint-solver.mjs, tools/solvers-parity-check.mjs, Rita/tests/rita-solvers-parity.test.mjs, Rita/docs/LIMITS.md (au-y1 — «закрыто», уточнения к L-272c/L-276c), Rita/docs/EXPERIMENTS.md (E-d09).

Проверки: `node tools/solvers-parity-check.mjs` — 43 случая (было 36), PHP↔JS расхождение 0 при пороге 1e-6, аналитика всех задач сошлась; `node tools/solvers-parity-check.mjs --frame` — 10/10; `node --test Rita/tests/rita-solvers-parity.test.mjs` — 21/21 (15 сцен рамы и 26 задач вала/соединений против PHP; отдельные JS-утверждения на Тимошенко, собственный вес, проверки СП, f₁, колёса, упругую линию и многоопорный вал); `node --check` обоих модулей, стенда и теста — чисто; PHP не менялся, поэтому `php -l` не требовался.

Ограничения: усталость вала (`fatigue`, модуль `RitaStressConcentration` — только PHP) и ресурс подшипников (`bearings`, таблицы `rita_eng_std_part`/`rita_eng_bearing_factor`) в JS не зеркалируются — сцены с этими блоками в стенд не входят и в зеркале не считаются; подбор профиля рамы (`profile`/`design`) остаётся только в PHP. При сверке сцен с `profile`/`fatigue`/`bearings` расхождение неизбежно — записано в LIMITS.md.

## f8-4-1 — 2026-11-14

Сделано: `Rita/brain/core/conscious/RitaLabDirector.php` дополнен генераторами планов DoE цифровой лаборатории
(док. 27 §3) и контролем сходимости сетки. К прежним `corners` (углы 2^k) и `lhs` (детерминированный латинский
гиперкуб) добавлены: `boxBehnken($factors, $centers=3)` — план Бокса — Бенкена (по два фактора на границах, третий
в середине, плюс центр: 12 рёбер и 3 центра на трёх факторах — 15 опытов, полный фактор 2² и центр на двух — 7);
`fitQuadratic($runs, $metric, $factors)` / `predictQuadratic($model, $values)` — локальная поверхность отклика
`y = b0 + Σb_i·x_i + Σb_ij·x_i·x_j` по кодированным −1..+1 (малые квадраты на нормальных уравнениях, свой Гаусс с
выбором главного элемента, вырожденный или слишком короткий план → null, экстраполяция не выдумывается);
`dichotomy($factor, $feasible, $probes=5)` — дихотомия по одному монотонному фактору (наименьшая проходящая
толщина за 5 проб; детерминированный ход: верх, низ, половины остатка); `meshConvergence($coarse, $fine, $tol=0.08)`
и `refineMesh($spec, 1.5)` — контроль сходимости сетки: пиковое напряжение вне сингулярного ребра (p99 ядра) на
сгущённой в 1,5 раза сетке; расхождение больше 8 % даёт приговор `mesh_sensitive` и консервативный поправочный
множитель.

Настоящий вход: `Rita/tools/lab.php` — режимы `--mode=box-behnken` (с `--centers=`), `--mode=dichotomy`
(порог `--min-safety=`, число проб `--probes=`) и ключ `--converge`, который повторяет лучшую точку на сгущённой
сетке, записывает приговор плана через `finish` и поправку в `surrogate_law`. Метрики точки дополнены `p99`.
Прогон моста вынесен в `runBridge`/`bridgeMetrics`.

Файлы: `Rita/brain/core/conscious/RitaLabDirector.php`, `Rita/tools/lab.php`, `Rita/tests/rita-lab.test.mjs`,
`Rita/docs/EXPERIMENTS.md` (E-d10), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d10), `Rita/docs/DOUBTS.md` (D-d10-01),
`Rita/docs/LIMITS.md` (L-279d).

Проверки: `node --test Rita/tests/rita-lab.test.mjs` — 6/6 (Бокс — Бенкен 2/3 фактора, уровни и центр; точное
восстановление коэффициентов b_a=3, b_c=−1.5, b_a:c=4 и predict 7.5; дихотомия — found 8.5 за 5 проб, отказ при
недостижимом пороге; сходимость сетки confirmed delta 0.04 / mesh_sensitive delta 0.1 с множителем 1.1; настоящий
путь lab.php — box-behnken 5 точек с центром и `--converge`, dichotomy по ширине с найденной проходящей точкой).
`php -l` обоих PHP — чисто; профильные `rita-lab-page.test.mjs` — 1/1, `rita-conscious-v2.test.mjs` — 5/5;
`php Rita/tools/layers.php --file=RitaLabDirector` — слой core, русских строк нет; `php Rita/tools/layers.php` — `✓`
слова 5033/5033; `php Rita/tools/ports.php --check` — все стыки держат контракт.

Ограничения: для двух факторов план даёт полный фактор 2² с центром (не классический Бокс — Бенкен и без звёздных
точек), поверхность отклика — без квадратов `x_i²` (по формуле док. 27 §3), поэтому полный квадрат в двух факторах
ею не берётся (D-d10-01, L-279d); порог 8 % и сгущение 1,5 — числа кода, а не строки данных. `build-kb --check` и
списки модулей хранилища не пересобирал — по AGENT_CONVEYOR это делает интегратор.

## f8-4-3 — 2026-11-14

Сделано: добавлен ADR-блок панели сознания в `Rita/js/rita-mind-panel.mjs`: снимок нормализует решения и опыты, показывает переключаемые активные A3 и отправляет замену через реальный `/rita/consciousness/decision`. Статус `RitaConsciousness` теперь включает последние планы `RitaLabDirector`, а `/rita` получил списки ADR и опытов; замена сохраняет исходную запись и выставляет `superseded_by`. Файлы: `Rita/js/rita-mind-panel.mjs`, `Rita/brain/core/RitaConsciousness.php`, `Rita/brain/core/conscious/RitaLabDirector.php`, `Rita/brain/api/RitaEngineRouter.php`, `Rita/brain/api/RitaApi.php`, `web/rita.html`, `Rita/tests/rita-autonomy-exam.test.mjs`.

Проверки: `node --test Rita/tests/rita-autonomy-exam.test.mjs` — 2/2; `node --check Rita/js/rita-mind-panel.mjs`; `php -l` пяти изменённых PHP — чисто. Ограничение: `rita-consciousness` и `rita-lab` в общей рабочей базе падают до кода задачи на `table rita_order has no column named ord`; при параллельном старом тесте также встречается `database is locked`.

## f8-4-2 — 2026-11-14

Сделано: кинематический стенд проворота механизмов `LabKinematics` (стенд 2 цифровой лаборатории,
ai-engineer/27 §2). Новый модуль `assets/js/cad/cad-kinematics-sweep.mjs` проворачивает кривошипно-коромысловый
механизм по сетке углов φ = 0…360° точной кинематикой четырёхзвенника (пересечение окружностей шатуна и коромысла,
без итераций и случайности): `planAngles` (73 точки с шагом 5°, замкнутый цикл без повтора 360°),
`normalizeLinkage`/`grashof` (Грасгоф: crank-rocker | double-crank | double-rocker, `s+l ≤ p+q`),
`fourBarPositions` (точные A, B, θ₃, θ₄ и угол передачи μ), `linkEndpoints`. `sweepKinematics` даёт приговор
`jamming` (окружности не пересекаются — механизм на угле не собирается), `dead_point` (μ ниже допуска) или
`confirmed`; `sweepCollisions` считает точный зазор между несоседними движущимися звеньями (`triangleDistance` из
`cad-clash-clearance` — реальный движок коллизий, узкая фаза Ericson); `sweepMoves` отдаёт ход звеньев обычными
параметрами `createMove` (`createMoveFromPose` из `cad-assembly-mates`). `runKinematicsBench` сводит всё в один опыт
с приговором и плоской таблицей по углам.

Настоящий вход: `Rita/js/rita-compile.mjs` `compileCommands(..., { kinematics })` (как `spatialAudit`) и экспорт
`sweepMechanismKinematics`; на стороне Риты — `RitaLabDirector::kinematicsAngles` (сетка углов),
`kinematicsVerdict` (разбор приговора: заклинивание → мёртвые точки → коллизии, min μ и min зазор) и
`recordKinematics` (запись в `rita_lab_plan`, `bench_kind = kinematics`).

Числа: кривошип-коромысло (основание 100, кривошип 30, шатун 110, коромысло 80) — на 0° A=(30,0),
B=(105.714285714; 79.795657393), θ₃=46.503387488°, θ₄=85.903956242°, μ=39.400568754°; полный оборот, min μ=39.400569°
на 0°, зазор кривошип—коромысло 71.870459 мм. Не по Грасгофу (140/90/90 при основании 100) — 33 несобираемых угла,
первое заклинивание на 100° (`out-of-range`). Слабый четырёхзвенник (60/40/100/100) — μ падает до 11.478341° на 0°,
при допуске 15° восемь мёртвых точек. Двухкривошипный (30/100/110/100) проворачивается полностью, но звенья
задевают: 23 задевающих угла, первый зазор 1.078775 мм на 0°.

Файлы: `assets/js/cad/cad-kinematics-sweep.mjs` (новый), `Rita/brain/core/conscious/RitaLabDirector.php`,
`Rita/js/rita-compile.mjs`, `Rita/tests/rita-lab.test.mjs`, `server/code/{web,desktop}-files.json` (пересобраны
`node tools/code-modules.mjs`), копия ai-cad-desktop (`node ai-cad-desktop/scripts/sync.mjs`),
`Rita/docs/EXPERIMENTS.md` (E-d11), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d11).

Проверки: `node --test Rita/tests/rita-lab.test.mjs` — 16/16 (9 новых: сетка углов, точные положения 0/90/180° и
замыкание контура, полный оборот без мёртвых точек, заклинивание не по Грасгофу, мёртвая точка, коллизии двух
звеньев, ход звеньев createMove и плоская таблица, проверка описания, настоящий путь rita-compile, приговор в PHP);
`node --test Rita/tests/cad-assembly-mates.test.mjs` — 27/27; `node --test tests/cad-spatial-audit.test.mjs` — 19/19;
`node --test Rita/tests/rita-mechanisms.test.mjs Rita/tests/rita-atlas.test.mjs` — 8/8; `php -l` изменённого PHP —
чисто; `php Rita/tools/layers.php` (через обёртку с `RITA_AUTOSYNC=off`) — счётчик слов в коде 5033/5033 не вырос
(мои PHP-методы без русских строк; прочие ✗ — чужих дорожек).

Ограничения: механизм — плоский четырёхзвенник (кривошип, шатун, коромысло); пространственные и кулисные механизмы,
зубчатые передачи в проворот не входят. Коллизии считаются только между несоседними движущимися звеньями (основание
как тело не проверяется); толщина звена задаётся, но столкновение считается в плоскости. Сетка углов хранится, а не
адаптивно сгущается у мёртвых точек (D-d11-01). `build-kb --check` не пересобирал — картину мира не менял.

## f7-4-1 — 2026-11-14

Сделано: `tools/engineer-invariants.mjs` получил экспортируемые метаморфные ворота монотонности, инвариантности единиц,
сохранения массы и равновесия. Сохранён старый CLI-режим `RitaDimsFull`; новый `--metamorphic` вызывает реальные JS-решатели
рамы, подшипника, шпонки, болта и сварного шва. Добавлен экзамен `Rita/tests/rita-engineer-exam.test.mjs` с положительными и
отрицательными точными численными случаями.

Проверки: `node --test Rita/tests/rita-engineer-exam.test.mjs` — 4/4; `node tools/engineer-invariants.mjs --metamorphic` —
8/8; `node --check tools/engineer-invariants.mjs`; `php -l Rita/tools/engineer-invariants.php` — чисто.
Ограничение: проверка единиц получает явный адаптер преобразования на границе решателя; автоматический разбор единиц из SQL
не входит в этот модуль. Метрики массы используют объём в мм³ и плотность в кг/м³, а равновесие проверяет переданные активные
силы/моменты и реакции.

## f8-4-4 — 2026-11-14

Сделано: создан экзаменационный стенд `holdout-autonomy` с 25 независимыми сценариями выбора полномочий A0–A4; он вызывает реальный `RitaDecisionAuthority`, проверяет точные уровни и действия, отсутствие пропуска A0, повторный тупик и адресную инвалидацию решения с каскадной зависимостью. Файл: `Rita/tests/rita-autonomy-exam.test.mjs`.

Проверки: `node --test Rita/tests/rita-autonomy-exam.test.mjs` — 1/1, 25/25 сценариев; `php -l Rita/brain/core/conscious/RitaDecisionAuthority.php` — чисто. Ограничение: это 25-сценарный эшелон E, а не полный нормативный набор из 30 развилок документа 28; проверка метапроекта и лабораторных численных результатов остаётся в профильных тестах.

## f8-4-2 — 2026-11-14 (аудит входных границ)

Доведено: `cad-kinematics-sweep.mjs` теперь отклоняет пустую пользовательскую сетку углов, отрицательные зазоры, радиусы и допуски, отрицательную ширину и неизвестные/дублирующиеся звенья в проверке коллизий; добавлены регрессионные проверки в `Rita/tests/rita-lab.test.mjs`. Файлы: `assets/js/cad/cad-kinematics-sweep.mjs`, `Rita/tests/rita-lab.test.mjs`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`. Проверки: `node --test Rita/tests/rita-lab.test.mjs` — 16/16; `node --check assets/js/cad/cad-kinematics-sweep.mjs` — чисто; `php -l Rita/brain/core/conscious/RitaLabDirector.php` — чисто. Ограничение: геометрический охват прежний — плоский четырёхзвенник, без адаптивного сгущения и пространственных механизмов.

## f7-4-2 — 2026-11-14

Сделано: в `src/scan/benchmark.js` добавлен детерминированный эволюционный стенд `evolveScanLayouts` (алиас `runScanEvolution`) для съёмочной установки. Кандидат описывает число камер, FOV, диапазон возвышений, охват азимута, жёсткость дуги, зазор и приводы. Оценка считает сферическое покрытие направлений, вибрационное смещение, массу, время цикла и жёсткие ворота собираемости; генетический отбор сохраняет историю поколений и сравнивает победителя с тем же ручным baseline.

Файлы: `src/scan/benchmark.js`, `Rita/tests/rita-scan-evolution.test.mjs`.

Проверки: `node --test Rita/tests/rita-scan-evolution.test.mjs` — 2/2; seed 29, 30 кандидатов, 26 поколений: допустимый победитель с улучшением покрытия `20.13 %` против baseline; повторная оценка детерминирована.

Ограничение: это headless-метрика компоновки по сферической дискретизации, а не B-Rep/FOV-ray трассировка; фактическое пересечение лучей с рамой и FEA остаются следующими воротами интегратора.

## f7-4-2 (доводка настоящего входа) — 2026-11-14

Доведено до критериев документа без переписывания: эволюционный стенд src/scan/benchmark.js уже давал результат, но вызывался только из собственного теста. Добавлен настоящий вход: экспортируемая функция runScanEvolutionGate в tools/engineer-invariants.mjs и CLI-режим node tools/engineer-invariants.mjs --scan (--json). Ворота берут настоящий evolveScanLayouts, проверяют допустимость победителя (дрожание, зазор, время цикла), превосходство над ручным шаблоном не менее чем на 15 % и неизменность baseline; возвращают разбор по каждой проверке и точные метрики.

Числа (seed 29, population 30, generations 26): покрытие 0,2963888888888889 → 0,9328703703703703, improvement 2,1474539206497965 (+214,75 %), дрожание 0,04684732076909638 мм, масса 10,373879352048972 кг, цикл 16,431753035746 с, 5 камер, 1 привод, оценок 810. Прогон детерминирован: повтор даёт того же победителя и то же improvement.

Файлы: tools/engineer-invariants.mjs (runScanEvolutionGate, режим --scan), Rita/tests/rita-engineer-exam.test.mjs (4 новых теста: положительный с точными числами и воспроизводимостью, недостижимый порог улучшения, невыполнимая жёсткость дуги, подпроцесс настоящего входа), Rita/docs/EXPERIMENTS.md (E-d12), Rita/docs/65-HYPOTHESES-INBOX.md (П-d12), Rita/docs/DOUBTS.md (D-d12).

Проверки: node tools/engineer-invariants.mjs --scan — PASS по всем четырём воротам, improvement 214.75 %; node tools/engineer-invariants.mjs --metamorphic — 8/8 (старый режим не сломан); node --test Rita/tests/rita-engineer-exam.test.mjs — 8/8; node --test Rita/tests/rita-scan-evolution.test.mjs — 2/2 (чужой тест не ослаблен); node --check tools/engineer-invariants.mjs — чисто; node tools/engineer-invariants.mjs (без флагов) остаётся прежним мостом в Rita/tools/engineer-invariants.php.

Ограничения: метрика покрытия — равномерная сферическая сетка направлений, а не B-Rep/FOV-ray по реальной поверхности детали (D-d12); ручной шаблон слаб, поэтому относительный выигрыш большой; прочность представлена косвенно жёсткостью дуги (вибрация), отдельного FEA-прогона в этих воротах нет. Полный прогон закрытых эшелонов A–D остаётся за f7-4-4.

## f7-4-3 — 2026-11-14

Сделано: повторно разобран общий карантин через `node Rita/tools/test-run.mjs --recheck --timeout=600000`: из 55 записей 8 тестов вернулись в рабочий набор, 47 подтверждённо остаются в карантине. Новых исправлений чужих модулей не вносил. Последние русские CLI-строки режима `Rita/tools/engineer-invariants.php` заменены ASCII-метками; JSON-вывод сохранён без изменения структуры.

Файлы: `Rita/tools/engineer-invariants.php`, `Rita/tests/quarantine.json`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/LIMITS.md`.

Проверки: `node --test Rita/tests/rita-engineer-exam.test.mjs` — 8/8; `node tools/engineer-invariants.mjs --metamorphic` — 8/8; `node tools/engineer-invariants.mjs --scan` — PASS 4/4, улучшение 214,75 %; `php -l Rita/tools/engineer-invariants.php` — чисто; `php Rita/tools/engineer-invariants.php --json --quiet` — реальный вход, покрытие 97,30 %, 47 нерешённых выражений.

Ограничения: общий `ports --check` остановился на несовместимом развёртывании SQLite (`rita_order.ord`/нет активной транзакции); оставшиеся 47 карантинных тестов относятся к другим дорожкам и не исправлялись.

## f7-4-4 — 2026-11-14

Сделано: закрытый отложенный экзамен инженера `Rita/tools/holdout-check.php` (схема набора `rita-holdout/1`) —
четыре эшелона на настоящих предметах, тексты заданий никогда не печатаются (только сводные доли, пороги и коды
ошибок). A (`holdout-tz`): группы перефразировок разбираются настоящим `RitaSpec::parse`, сравниваются канонические
`rita-spec/1` (цели/границы в СИ до 1e-6, виды пойманных противоречий), группа засчитана только при согласии всех
формулировок; пропуск противоречия — жёсткий отказ. B (`holdout-solvers`): решатели `frame|shaft|joint|bearing`
против эталона с относительным допуском (порог эшелона). C (`holdout-synthesis`): слепой синтез
`RitaArchSynth::fromSpec` и эволюционный стенд `tools/engineer-invariants.mjs --scan` (превосходство над шаблоном).
D (`holdout-redline`): настоящий движок `assets/js/cad/cad-redline-audit.mjs` в Node (`inspectModel`) — доля
найденных дефектов и доля ложных тревог на исправных узлах. Набор читается из `RITA_HOLDOUT` или `--set`; для A/C
берётся живая `Rita/var/brain.sqlite`, иначе временная с развёртыванием; ключи `--echelon`, `--json`, `--quiet`,
`--show-failed`. Тест `Rita/tests/rita-engineer-exam.test.mjs` расширен пятью проверками (B и D на настоящих
предметах, отказ по допуску, ложная тревога, отсутствие утечки текста, отсутствие набора → код 2).

Файлы: `Rita/tools/holdout-check.php` (новый), `Rita/tests/rita-engineer-exam.test.mjs`, `Rita/docs/EXPERIMENTS.md`
(E-d12), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d13), `Rita/docs/DOUBTS.md` (D-d-f7-4-4), `Rita/docs/LIMITS.md`
(L-d-f7-4-4), `Rita/ai-engineer/35-F7-L4-HOLDOUT-ACCEPTANCE.md` (приёмочный отчёт).

Проверки: `node --test Rita/tests/rita-engineer-exam.test.mjs` — 13/13 (8 прежних + 5 новых); `php -l
Rita/tools/holdout-check.php` — чисто; живой прогон `php Rita/tools/holdout-check.php --set=… --show-failed`:
A 100 % (согласованные перефразировки), B 100 % (подшипник L10=1000, рама прогиб 0,1041667), D 100 % (найден
`assembly.interference`, ложных тревог 0), C 50 % — синтез ответил `C.synthesis` из-за устаревшей живой базы
(нет `rita_eng_principle`), эволюционный стенд прошёл; `php Rita/tools/layers.php` — слова 5033/5033 (мои правки
вне `Rita/brain`); `php Rita/tools/ports.php --check` — все стыки держат контракт.

Ограничения: эшелон C в общей рабочей папке недоступен — `RitaMemory::deploy` падает `no such table:
rita_eng_std_part`, потому что `Rita/kb/99-eng-portgraph.sql` (дорожка f) пишет в таблицу из
`Rita/kb/99-eng-standards.sql`, грузящуюся позже (сортировка `p` < `s`); живая база тоже устарела. Починка — за
владельцем `99-eng-portgraph.sql`; инструмент к ней готов. Проверка единиц в A/B — через канонизацию/допуск, а не
разбор единиц из SQL. Порог эшелона B — относительное расхождение, а не доля задач.

## f10-4-1 — 2026-11-14

Сделано: сборка ответа из графа утверждений исследования в контракт `rita-answer/1` (док. 37 §4, 36 §4). Новый
класс `RitaThinkSeekAnswer` (302 строки) считает истинность каждого утверждения парой (s, c) переиспользованием
`RitaEpistemicCalib`, а независимость голосов берёт из графа происхождения `RitaClaimGraph::independence`
(перепечатки одного каталога и модели одного семейства — один голос, 30 §6.2). Главное утверждение выбирается по
наибольшему s·c (при равенстве — выше c, затем s, затем стабильный id), произносится фразой происхождения из
`rita_provenance_say` (verified/derived/found/model_proposal/none; для предложения модели подставляется имя модели).
Рядом собираются оговорки (допущения, условие истинности, область применимости, открытый вопрос, опровержение),
альтернативы (другие значения и предложения моделей, схлопывание по предикат+значение+единица), блок источников со
ссылками, доверием и знаком и свёрнутый блок `thought` с шагами хода. Точка входа цикла — трейт `RitaThinkSeek`
(`RitaThink::seekAnswer`), подключён в `RitaThink` (минимальная правка: два `require_once` и `use`). Слова, заголовки
и шаги — строки данных `Rita/kb/99-research-answer.sql`; в PHP только порядок сборки, ни одного русского литерала.

Файлы: `Rita/brain/core/think/mind/RitaThinkSeekAnswer.php` (новый), `Rita/brain/core/think/mind/RitaThinkSeek.php`
(новый), `Rita/brain/core/think/RitaThink.php` (подключение трейта), `Rita/brain/core/think/README.md` (строки о двух
файлах), `Rita/kb/99-research-answer.sql` (новый), `Rita/tests/rita-research-answer.test.mjs` (новый),
`Rita/docs/EXPERIMENTS.md` (E-d-f10-4-1), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d-f10-4-1), `Rita/docs/DOUBTS.md`
(D-d-f10-4-1), `Rita/docs/LIMITS.md` (L-d-f10-4-1).

Проверки: `node --test Rita/tests/rita-research-answer.test.mjs` — 1/1 (главное 16 МПа: s=1, c=0,6667, `verified`,
фраза «по моим данным»; альтернативы 25 МПа `found` и 40 МПа `model_proposal` «модель luna-x предполагает … не
проверяла»; блок источников из 4 записей с ссылками и доверием; пустой пробел — честный ответ без главного; в картину
мира сборка не пишет). `php -l` трёх PHP — чисто; `php Rita/tools/layers.php` — слова 5033/5033, длинных файлов 0,
мои файлы названы в README; `php Rita/tools/ports.php --check` — `research` держит контракт. Профильные чужие тесты не
сломаны: `rita-research-claims`, `rita-research-intake`, `rita-research-models`, `rita-research-qualify`,
`rita-research-contracts`, `rita-audit-core`, `rita-reply-talk` — все зелёные.

Настоящий путь: пробел, утверждения и свидетельства заведены через порт `research`, ответ собран
`RitaThink::seekAnswer($gapId)` — трейт поверх класса, тот же код, что зовёт цикл мышления.

Ограничения: происхождение `verified` присваивается состоянию `corroborated` — рабочая трактовка временного контура
(D-d-f10-4-1); низкая уверенность и отказ искать формулируются отдельной задачей f10-4-2, шлюз «пробел знаний» в
цикле и запуск плана Ф10-L1 — f10-4-3, экзамен `research-no-unknown` — f10-4-4. Полное развёртывание `Rita/kb` в
общей папке падает на чужом черновике `99-eng-knowledge-principles.sql` (порядок загрузки, L-d-f10-4-1); тест
изолирован сборкой kb по закоммиченным файлам. Файл `exam/research-no-unknown.json` не создавал — он относится к
f10-4-4.

## f10-4-2 — 2026-11-14

Сделано: низкая уверенность и отказ искать получили честные формулировки с планом проверки (док. 37 §4). Новый
класс `RitaThinkSeekHonest` (191 строка) по устройству свидетельств выбирает причину сомнения (только предложение
модели / источники расходятся / один независимый голос / мало свидетельств) и шаги проверки (второй независимый
источник, первоисточник и цитата, норма или справочник, расчёт, уточнение исходных данных у человека), а для отказа
искать — почему (запрет человека / нет сети / опасный вопрос), что Рита знает сама и что проверит, если поиск
разрешат. `RitaThinkSeekAnswer` при `c` ниже порога данных оставляет главное утверждение вариантом во фразе
«точно не знаю; вероятнее всего …, потому что …; чтобы проверить, нужно: …»; если опора — предложение модели, план
добавляется к уже честной фразе «я это не проверяла»; при `search_allowed=false` ответ сохраняет находку и
добавляет блок отказа и список плана. Пустой пробел больше не отвечает голым «не знаю»: у него всегда есть план.
Поля `rita-answer/1` расширены: `plan`, `low_confidence`, `search_allowed`, `refusal`; все слова — строки
`rita_order` словаря `research.answer`, в PHP ни одного русского литерала.

Файлы: `Rita/brain/core/think/mind/RitaThinkSeekHonest.php` (новый), `Rita/brain/core/think/mind/RitaThinkSeekAnswer.php`
(сборка плана и отказа), `Rita/brain/core/think/mind/RitaThinkSeek.php` (след мысли: low/plan/search/refusal),
`Rita/brain/core/think/README.md` (строка о новом файле), `Rita/kb/99-research-answer.sql` (порог, причина, шаги плана,
коды и фразы отказа), `Rita/tests/rita-research-answer.test.mjs` (два новых теста), `Rita/docs/EXPERIMENTS.md`
(E-d-f10-4-2), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d-f10-4-2), `Rita/docs/DOUBTS.md` (D-d-f10-4-2).

Проверки: `node --test Rita/tests/rita-research-answer.test.mjs` — 3/3 (низкая уверенность 0,5 и один источник:
вариант 12 кН, фраза «точно не знаю; вероятнее всего 12 kN, потому что у меня пока только один независимый
источник; чтобы проверить, нужно: …», план из трёх шагов, пятый шаг следа; отказ «нет сети» при найденном главном:
`refusal.code=no-network`, «что у меня есть по этому вопросу: по моим данным, …», план отдельным списком «Как
проверить»; отказ «запрет человека» без утверждений: `refusal.knows` = «своих сведений … пока нет», план с
уточнением исходных данных; ни один текстовый блок не равен голому «не знаю»). `php -l` трёх PHP — чисто;
`php Rita/tools/layers.php --file=RitaThinkSeekHonest` — слой core, зависит от `RitaMemory`, от него зависит
`RitaThinkSeekAnswer`; полный `php Rita/tools/layers.php` — слова 5033/5033.

Настоящий путь: те же пробелы и утверждения, что заводит порт `research`, ответ собирает
`RitaThink::seekAnswer($gapId, $opts)`; отказ передаётся опциями `search_allowed` и `refusal` — их выставит шлюз
«пробел знаний» в f10-4-3.

Ограничения: слова уверенности живут в `rita_order`, а не в `rita_confidence_say` (таблица ещё не заведена f10-3-2,
D-d-f10-4-2); порог `low_c=0,6` дублирует `mind.epistemic.confident_c` и меняется вместе с ним. Файл
`exam/research-no-unknown.json` не создавал — он относится к f10-4-4. Чужие тесты не ослаблены.

## f10-4-4 — 2026-11-14

Сделано: экзамен «нет не знаю» (док. 37 §4, 12 Ф10). Сто отложенных вопросов вне постоянной памяти картины мира —
`Rita/exam/research-no-unknown.json`: справка (25), инженерные данные и расчёт (25, из них пять выведены Ритой,
`kind` computed), свежие сведения (20, один найденный источник и соперник-модель), двусмысленные формулировки (15,
две соперничающие версии) и пустые пробелы (15, утверждений нет). Сценарий каждого вопроса строится из данных
экзамена при проверке: свидетельства подводятся через порт `research` (записанные источники-фикстуры), ответ
собирает `RitaThink::seekAnswer` — тот же код, что зовёт цикл и шлюз f10-4-3. Мерила и пороги — данные `criteria`.

Файлы: `Rita/exam/research-no-unknown.json` (новый), `Rita/tests/rita-research-answer.test.mjs` (прогон экзамена и
разбор мерил), `Rita/docs/EXPERIMENTS.md` (E-d-f10-4-4), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-d-f10-4-4),
`Rita/docs/DOUBTS.md` (D-d-f10-4-4), `Rita/docs/LIMITS.md` (L-d-f10-4-4). PHP и SQL не менял: сборку ответа,
честные формулировки и шлюз уже собрали f10-4-1…f10-4-3.

Проверки: `node --test Rita/tests/rita-research-answer.test.mjs` — 5/5; мерила экзамена (отладка `RITA_EXAM_DEBUG`):
bare = 0, answered = 85, correct = 85, withMain = 85, provOk = 85, confident = 60, confidentCorrect = 60,
foundCount = 20, foundOk = 20. `php Rita/tools/layers.php` — слова 5033/5033 (как база), длинных файлов 0. Чужие
профильные `rita-research-claims/intake/models/qualify/contracts/search/loop` — зелёные.

Настоящий путь: вопросы и утверждения заведены через порт `research` во временный контур, ответ — `seekAnswer`;
в постоянную картину мира экзамен не пишет (проверено числом утверждений после сборки).

Ограничения: источники — фикстуры (живая сеть только ручным прогоном), число независимых голосов задаётся данными
экзамена (D-d-f10-4-4); порог уверенного ответа 0,6 повторяет `low_c`/`confident_c` и меняется вместе с ними; чужой
`rita-research-slice.test.mjs` падает по таймстампу и до задачи, `layers.php` красный по чужому
`RitaSourceReader.php` (L-d-f10-4-4). Чужие тесты не ослаблены.
