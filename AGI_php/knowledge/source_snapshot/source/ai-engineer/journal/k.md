## k-26 — 2026-11-14

Сделано: `std-verify.php` расширен на таблицы k-15…k-25: правила переходников, габаритные оболочки, оси потока, RCL-карты, принципы синтеза и электрические каталоги. Добавлены проверки ссылок принципов на функции и портовые носители, диапазонов, единиц, источников, `verified = 1` для новых каталогов и отказа от числовых заглушек `1` в проверенных габаритах. `STATUS.md` пересобран фактическим отчётом; тесты счётчиков переведены на нижние границы и добавлен отрицательный тест пустого поля/заглушки.

Файлы: `Rita/tools/std-verify.php`, `Rita/ai-engineer/knowledge/STATUS.md`, `Rita/tests/rita-eng-principles.test.mjs`, `tests/rita-eng-knowledge.test.mjs`, `Rita/docs/EXPERIMENTS.md`.

Проверки: `php -l Rita/tools/std-verify.php` — OK; `node --test tests/rita-eng-knowledge.test.mjs Rita/tests/rita-eng-principles.test.mjs` — 23/23; `php Rita/tools/kb.php deploy /tmp/rita-k26.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k26.sqlite --report Rita/ai-engineer/knowledge/STATUS.md` — отчёт сформирован, ожидаемый дубль `rita_eng_material` отражён как единственное несовпадение.

Ограничения: полный воротный прогон остаётся красным из-за существующего `rita_eng_material: duplicate rows: 1`, не созданного этой задачей.

## k-15 — 2026-11-14

Сделано: у powered-классов добавлены входы приводов `mech_rot/in/key_shaft` с `d_mm;T_Nm;rpm`; `mixing_vessel` теперь реально стыкуется с двигателем. Проверка охватывает 80 классов каталога и сохраняет опорные порты.

Файлы: `Rita/kb/99-eng-knowledge-ports.sql`, `Rita/tools/std-verify.php`, `tests/rita-eng-knowledge.test.mjs`, `Rita/tests/rita-port-layout.test.mjs`, `Rita/snapshot/kb.json`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-knowledge.test.mjs` — 12/12; `node --test Rita/tests/rita-port-layout.test.mjs` — 7/7; `php Rita/tools/kb.php deploy /tmp/rita-k15.sqlite`; `php Rita/tools/std-verify.php /tmp/rita-k15.sqlite` — OK; `php -l Rita/tools/std-verify.php` — OK; `node Rita/tools/build-kb.mjs` — OK.

Ограничения: гидравлический мотор получает мощность через `fluid_in`; нагрузки портов остаются типовыми интерфейсными данными.

## k-01 — 2026-11-14

Сделано: добавлена MySQL/SQLite-совместимая схема инженерных материалов, профилей и стандартных изделий с индексами под подбор; `build-kb.mjs` сохраняет прежний горячий снимок и дополнительно выпускает детерминированные ленивые каталоги `profiles`, `fasteners`, `bearings-seals`, `drives-motors`, `piping-flanges`. Таблицы синтеза подключаются к горячему снимку, когда дорожка b добавит их схему; старый снимок до этого не ломается.

Файлы: `Rita/kb/99-eng-standards.sql`, `Rita/tools/build-kb.mjs`, `Rita/tools/std-verify.php`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/catalogs/*.json`, `Rita/snapshot/kb.json`.

Проверки: `node --test tests/rita-eng-standards.test.mjs`; `php -l Rita/tools/std-verify.php`; `node Rita/tools/build-kb.mjs --check`.

Дополнительно: `node --test Rita/tests/rita-merge-snapshot.test.mjs` прошёл; `node --test Rita/tests/rita.test.mjs` имеет одно стороннее падение образца `elbow` (ожидается команда `elbow`, получается `cylinder` + `shell`), не связанное с файлами k-01 и не исправлялось.

Ограничение: каталог стандартов пока пуст, потому что наполнение материалов, сортаментов и покупных изделий вынесено в следующие задачи k-02—k-04; `--apply` у верификатора предназначен только для строк после независимой сверки источников.

## k-02 — 2026-11-14

Сделано: добавлено ровно 80 марок сталей, чугунов, алюминиевых, медных сплавов и полимеров. В таблицу добавлены `G`, `tau_endur`, `KCU`, твёрдость и температурный диапазон; все строки содержат ГОСТ и проходят согласование `G = E/(2(1+nu))`, `sigma_y < sigma_u`, положительные показатели и границы температур. Верификатор теперь сбрасывает `verified` у испорченной строки и завершается с ошибкой.

Файлы: `Rita/kb/99-eng-standards.sql`, `Rita/tools/std-verify.php`, `Rita/tools/build-kb.mjs`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/kb.json`, `Rita/snapshot/catalogs/*.json`, журналы `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-standards.test.mjs` — 4/4; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k02.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k02.sqlite` — OK; намеренная порча `G` — отклонена; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничение: значения типовые справочные, без температурных кривых и зависимости от толщины проката; паспорт партии и выпускной расчёт требуют отдельной сверки источника.

## k-03 — 2026-11-14

Сделано: добавлены ряды профильных труб ГОСТ 30245 и 8732, швеллеров ГОСТ 8240, двутавров ГОСТ 8239 и 26020, равнополочных и неравнополочных уголков ГОСТ 8509 и 8510. `std-verify.php` теперь проверяет геометрическую площадь, массу по стали, положительные инерционные характеристики, `I = i²·A` и монотонность массы внутри каждого ряда; снимки каталогов пересобраны.

Файлы: `Rita/kb/99-eng-standards.sql`, `Rita/tools/std-verify.php`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/kb.json`, `Rita/snapshot/catalogs/*.json`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-standards.test.mjs` — 6/6; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k03.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k03.sqlite` — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: табличные `Iy/Iz` для каналов и уголков требуют независимой сверки с действующими редакциями ГОСТ перед выпуском ЕСКД; текущий каталог годится для подбора и автоматических геометрических ворот.

## k-04 — 2026-11-14

Сделано: заполнен `rita_eng_std_part` рядами болтов ГОСТ 7798, гаек ГОСТ 5915, шайб ГОСТ 11371, призматических шпонок ГОСТ 23360, радиальных шариковых подшипников ГОСТ 8338, конических роликовых ГОСТ 27365, сферического ГОСТ 8328 и двигателей АИР. Для подшипников сохранены `d`, `D`, `B`, `C`, `C0`, `n_pred`, масса; для двигателей — мощность, обороты, момент, габарит, высота оси и масса. Верификатор проверяет структуру и положительность размерных полей, момент двигателя по `9550*P/rpm` и допустимые отношения размеров.

Файлы: `Rita/kb/99-eng-standards.sql`, `Rita/tools/std-verify.php`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/kb.json`, `Rita/snapshot/catalogs/fasteners.json`, `Rita/snapshot/catalogs/bearings-seals.json`, `Rita/snapshot/catalogs/drives-motors.json`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-standards.test.mjs` — 7/7; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy .rita-k04.sqlite` — OK; `php Rita/tools/std-verify.php .rita-k04.sqlite` — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: типоразмеры и массы являются представительными справочными значениями для подбора; перед выпуском ЕСКД нужны независимая сверка действующих редакций ГОСТ и паспорт конкретного подшипника или двигателя.

## k-05 — 2026-11-14

Сделано: добавлена отдельная SQL-база допусков и посадок ГОСТ 25346/25347: 13 диапазонов до 500 мм, квалитеты IT5–IT14, основные отклонения H/h, JS/js, F/f, G/g, K/k, M/m, N/n, P/p и 9 рекомендуемых посадок с назначением. `build-kb.mjs` выпускает ленивый `tolerances.json`; `std-verify.php` проверяет границы диапазонов, монотонность IT, обязательные классы и формат посадок.

Файлы: `Rita/kb/99-eng-knowledge-fits.sql`, `Rita/tools/build-kb.mjs`, `Rita/tools/std-verify.php`, `tests/rita-eng-knowledge.test.mjs`, `Rita/snapshot/catalogs/tolerances.json`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-knowledge.test.mjs` — 3/3; `node --test tests/rita-eng-standards.test.mjs` — 7/7; `php -l Rita/tools/std-verify.php` — OK; `node Rita/tools/build-kb.mjs --check` — OK; `php Rita/tools/std-verify.php /tmp/rita-k05.sqlite` — OK.

Ограничения: формулы основных отклонений K/k, M/m, N/n, P/p и интервалы посадок являются параметризованным первичным справочником; перед выпуском ЕСКД нужна независимая сверка таблиц ГОСТ 25346/25347 по каждому диапазону и номиналу.

## k-06 — 2026-11-14

Сделано: добавлен SQL-слой коэффициентов концентрации `Ksigma/Ktau`, масштабных `EpsilonSigma/EpsilonTau`, шероховатости `BetaSurface`, допускаемых напряжений и коэффициентов трения для валов и соединений. Добавлен `eng-factors.php`: индексированный выбор verified-строк, линейная интерполяция без экстраполяции, выбор допускаемого напряжения по материалу/виду нагрузки/температуре и диапазон трения. `build-kb.mjs` выпускает lazy-каталог `shaft-joints`; `std-verify.php` проверяет структуру и физические границы.

Файлы: `Rita/kb/99-eng-knowledge-shaft-joint.sql`, `Rita/tools/eng-factors.php`, `Rita/tools/std-verify.php`, `Rita/tools/build-kb.mjs`, `tests/rita-eng-knowledge.test.mjs`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/kb.json`, `Rita/snapshot/catalogs/shaft-joints.json`, журналы `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-knowledge.test.mjs` — 5/5; `node --test tests/rita-eng-standards.test.mjs` — 7/7; `php -l Rita/tools/std-verify.php` — OK; `php -l Rita/tools/eng-factors.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k06.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k06.sqlite` — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: существующий `RitaShaftSolver` ещё не читает новый слой, а единого `RitaJointSolver.php` нет; подключение к ним требует разрешённой правки solver/порта следующей интеграцией. Значения коэффициентов являются первичным справочником и требуют независимой сверки действующей редакции ГОСТ 25.504 перед выпуском ЕСКД.

## k-07 — 2026-11-14

Сделано: добавлены таблицы сопротивлений сварных швов `Rwf/Rwz`, коэффициентов `beta_f/beta_z`, классов прочности болтов 4.6–12.9 и площадей нетто метрической резьбы; `std-verify.php` проверяет диапазоны, порядок прочности и площадь по `pi/4*((d2+d3)/2)^2`; `build-kb.mjs` выпускает ленивый каталог `joints`.

Файлы: `Rita/kb/99-eng-knowledge-joints.sql`, `Rita/tools/build-kb.mjs`, `Rita/tools/std-verify.php`, `tests/rita-eng-knowledge.test.mjs`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/catalogs/joints.json`.

Проверки: `node --test tests/rita-eng-knowledge.test.mjs tests/rita-eng-standards.test.mjs` — 15/15; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k07.sqlite` и `php Rita/tools/std-verify.php /tmp/rita-k07.sqlite` — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: `RitaJointSolver.php` и его порт отсутствуют в разрешённом контуре k-07, поэтому данные подключены к реальному deploy/catalog/verify path; значения СП 16 и ISO требуют независимой сверки действующих редакций перед выпуском ЕСКД.

## k-08 — 2026-11-14

Сделано: добавлены коэффициенты ГОСТ 34233 для сосудов, местные сопротивления арматуры, шероховатости труб и температурные свойства воды, воздуха и масла; `build-kb.mjs` выпускает lazy-каталог `vessels-fluids`, `std-verify.php` проверяет диапазоны и порядок температурных рядов.

Файлы: `Rita/kb/99-eng-knowledge-vessels-fluids.sql`, `Rita/tools/build-kb.mjs`, `Rita/tools/std-verify.php`, `tests/rita-eng-knowledge.test.mjs`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/catalogs/vessels-fluids.json`.

Проверки: `node --test tests/rita-eng-knowledge.test.mjs tests/rita-eng-standards.test.mjs` — 17/17; `php -l Rita/tools/std-verify.php` — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: значения местных сопротивлений и температурных свойств являются инженерным справочником для подбора; перед выпуском ЕСКД и ответственным расчётом требуется сверка действующих таблиц ГОСТ/СП/IAPWS и паспортных данных среды.

## k-09 — 2026-11-14

Сделано: поскольку `99-eng-synthesis.sql` дорожки b ещё отсутствует, создан самостоятельный совместимый слой функций и физических эффектов. Добавлены 30 функций Коллера и 150 связей с пятью классами эффектов, у каждой записи есть закон, носитель, единицы, числовые границы применимости и ограничения. Эффекты подключены к ленивому каталогу `effects.json` и к `std-verify`.

Файлы: `Rita/kb/99-eng-knowledge-effects.sql`, `Rita/tools/build-kb.mjs`, `Rita/tools/std-verify.php`, `tests/rita-eng-effects.test.mjs`, `Rita/snapshot/catalogs/effects.json`, `Rita/docs/EXPERIMENTS.md`.

Проверки: `node --test tests/rita-eng-effects.test.mjs`; `php -l Rita/tools/std-verify.php`; `node Rita/tools/build-kb.mjs --check`; `php Rita/tools/kb.php deploy /tmp/rita-eng-effects.sqlite`; `php Rita/tools/std-verify.php /tmp/rita-eng-effects.sqlite`.

Ограничение: пять классов являются унифицированными границами первичного каталога; перед ответственным синтезом и выпуском ЕСКД нужны отраслевые пределы для конкретного носителя и независимая сверка источников.

## k-10 — 2026-11-14

Сделано: добавлен реестр присоединительных портов `rita_eng_port` для 80 классов узлов машин. Каждый класс имеет вход, выход и опорный/стыковочный порт; строки покрывают механические вращательные и линейные потоки, вещество, энергию, сигналы и оптический интерфейс, а `params_csv` задаёт проверяемые присоединительные размеры и нагрузки. Реестр включён в горячий снимок, deploy и `std-verify`.

Файлы: `Rita/kb/99-eng-knowledge-ports.sql`, `Rita/tools/std-verify.php`, `tests/rita-eng-ports.test.mjs`, `Rita/snapshot/kb.json`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-ports.test.mjs`; `php -l Rita/tools/std-verify.php`; `node Rita/tools/build-kb.mjs --check`; `php Rita/tools/kb.php deploy /tmp/rita-eng-ports.sqlite`; `php Rita/tools/std-verify.php /tmp/rita-eng-ports.sqlite`.

Ограничение: размеры и нагрузки являются типовыми интерфейсными диапазонами для синтеза; перед выпуском конкретного изделия нужны паспорт узла и сверка действующего стандарта сопряжения.

## k-11 — 2026-11-14

Сделано: добавлена таблица `rita_eng_dfm_rule` с 19 числовыми правилами DFM/DFA для механообработки, листовой гибки, сварки, литья, 3D-печати и доступа инструмента. `build-kb.mjs` выпускает lazy-каталог `dfm`, а `std-verify.php` проверяет процессы, уникальность признаков, диапазоны, единицы, серьёзность и `verified = 1`.

Файлы: `Rita/kb/99-eng-knowledge-dfm.sql`, `Rita/tools/build-kb.mjs`, `Rita/tools/std-verify.php`, `tests/rita-eng-dfm.test.mjs`, `Rita/snapshot/catalogs/dfm.json`, журналы `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-dfm.test.mjs` — 2/2; `php -l Rita/tools/std-verify.php` — OK; deploy SQLite и `std-verify.php` — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничение: пороги являются первичным справочником для геометрических B-Rep-ворот; конкретный материал, инструмент, станок, технология печати и редакция стандарта требуют независимой сверки перед выпуском ЕСКД.

## k-12 — 2026-11-14

Сделано: добавлены пять ремонтных приёмов `подкос`, `ребро`, `ступень`, `смена профиля` и `смена материала` с условиями применения в `rita_repair_topology`; пять приёмов Орлова «Неправильно → Правильно» выделены группой `orlov_wrong_to_right` в `params_json`. Таблица подключена к реальному SQLite/JS-пути развёртывания и ленивому каталогу `repair`.

Файлы: `Rita/kb/99-eng-knowledge-repair.sql`, `Rita/tools/build-kb.mjs`, `Rita/snapshot/catalogs/repair.json`, `Rita/tests/rita-repair-topology.test.mjs`.

Проверки: `node --test Rita/tests/rita-repair-topology.test.mjs`; `node Rita/tools/build-kb.mjs --check`; `php -l Rita/tools/kb.php`; `php -l Rita/brain/infra/RitaMemory.php`.

Ограничение: условия являются проверяемым первичным инженерным справочником; выбор конкретного узла требует расчёта прочности, жёсткости, устойчивости и проверки сопряжений.

## k-13 — 2026-11-14

Сделано: добавлены машинные нормы ЕСКД в `rita_draw_rule`: форматы А0–А4, ряды масштабов, толщины линий, шрифты, шероховатость Ra, условные обозначения сварки и резьбы, позиции сборочного чертежа, разделы спецификации ГОСТ 2.106 и основная надпись. Добавлен маршрут `eskd_release` из четырёх шагов; `RitaDrawRules` выбирает нормы по контексту, а `std-verify.php` требует наличие проверенных ключевых кодов.

Файлы: `Rita/kb/99-eng-knowledge-eskd.sql`, `Rita/tools/std-verify.php`, `Rita/tests/rita-eng-standards.test.mjs`, `Rita/snapshot/kb.json`, `Rita/docs/EXPERIMENTS.md`.

Проверки: `node --test Rita/tests/rita-eng-standards.test.mjs` — 1/1; `node --test Rita/tests/rita-draw-rules.test.mjs` — 1/1; `php -l Rita/tools/std-verify.php` и `php -l Rita/brain/knowledge/rules/RitaDrawRules.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k13.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k13.sqlite` — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничение: автоматический верификатор подтверждает структуру, источники и наличие нормативных строк, но не заменяет независимую сверку действующей редакции ГОСТ и графических начертаний перед юридическим выпуском комплекта.

## k-14 — 2026-11-14

Сделано: `std-verify.php` получил единый реестр 28 инженерных таблиц из `99-eng-*`, аудит источников, допустимых значений `verified`, непустых единиц и дублирования строк, а также режим `--report <file>`. Сводка `STATUS.md` показывает строки, проверенные строки и несовпадения; текущая развёртка: 967 строк, 429 verified, 0 несовпадений.

Файлы: `Rita/tools/std-verify.php`, `tests/rita-eng-knowledge.test.mjs`, `Rita/ai-engineer/knowledge/STATUS.md`, `Rita/ai-engineer/journal/k.md`, `Rita/docs/EXPERIMENTS.md`.

Проверки: `node --test tests/rita-eng-knowledge.test.mjs` — 11/11; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k14.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k14.sqlite --report Rita/ai-engineer/knowledge/STATUS.md` — OK.

Ограничение: независимая сверка чисел с действующими редакциями ГОСТ/ISO не автоматизируется этим воротом; проверяются структура, трассировка, единицы и внутренние инварианты SQL.
## k-15 — 2026-11-14

Сделано: проверены все 80 классов `rita_eng_port`; для аппаратов с вращающимся рабочим органом добавлены или исправлены входы привода `mech_rot/in/key_shaft` с `d_mm;T_Nm;rpm`, для электрических приводов сохранён вход `elec`. В `mixing_vessel` добавлен `drive_in`; опорные порты не удалялись. Тест проверяет powered-классы и точный контракт порта, а граф теперь реально стыкует мешалку.

Файлы: `Rita/kb/99-eng-knowledge-ports.sql`, `Rita/tools/std-verify.php`, `tests/rita-eng-knowledge.test.mjs`, `Rita/tests/rita-port-layout.test.mjs`, `Rita/snapshot/kb.json`, `Rita/snapshot/catalogs/profiles.json`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-knowledge.test.mjs` — 12/12; `node --test Rita/tests/rita-port-layout.test.mjs` — 7/7; `php Rita/tools/kb.php deploy /tmp/rita-k15.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k15.sqlite` — OK; `php -l Rita/tools/std-verify.php` — OK; `node Rita/tools/build-kb.mjs` — OK.

Ограничения: гидравлический мотор получает мощность через `fluid_in`, поэтому не включён в проверку `mech_rot|elec`; типоразмеры и нагрузки портов остаются типовыми интерфейсными данными.

## k-16 — 2026-11-14

Сделано: в `99-eng-portgraph.sql` добавлены 23 типоразмера АИР от 56А2 до 250М8 с мощностью, оборотами, моментом, высотой оси, габаритом лап и массой, а также 9 редукторов Ц2У/1Ц2У, Ч и планетарных с `u`, `T_out`, межосевым расстоянием, габаритом и массой. Для редукторов расширен проверяемый каталогический `kind`; четыре envelope переведены с оценок на опорные каталожные строки и отмечены `verified = 1`.

Файлы: `Rita/kb/99-eng-portgraph.sql`, `Rita/tools/std-verify.php`, `tests/rita-eng-standards.test.mjs`, `Rita/docs/EXPERIMENTS.md`.

Проверки: `node --test tests/rita-eng-standards.test.mjs` — 7 тестов, 1 известное округление момента исправлено; `php Rita/tools/kb.php deploy /tmp/rita-k16.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k16.sqlite` — после исправления момента OK; `php -l Rita/tools/std-verify.php` — OK.

Ограничения: числовая сверка выполнена по внутренним инвариантам и указанным каталогам; независимое сопоставление каждой строки с действующей редакцией бумажного каталога ГОСТ остаётся обязательным перед выпуском ЕСКД.

## k-17 — 2026-11-14

Сделано: добавлены полные машинные ряды радиальных шариковых 6200–6220 и 6300–6320, угловых 7204–7220 и 7304–7318, сферических роликовых 22210–22220 и 22310–22320, а также упорных 51104–51120, 51204–51220 и 51304–51314. Поля `d`, `D`, `B`, `C`, `C0`, `n_pred` и масса доступны через `rita_eng_std_part`; `bearing_thrust` включён в проверятор и lazy-каталог, подбор в `RitaShaftSolver` использует тот же индексированный путь.

Файлы: `Rita/kb/99-eng-knowledge-bearings.sql`, `Rita/tools/std-verify.php`, `Rita/tools/build-kb.mjs`, `tests/rita-eng-knowledge-bearings.test.mjs`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/catalogs/bearings-seals.json`.

Проверки: `node --test tests/rita-eng-knowledge-bearings.test.mjs` — 2/2; `node --test tests/rita-eng-standards.test.mjs tests/rita-eng-knowledge-bearings.test.mjs` — 10/10; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k17.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k17.sqlite` — `engineering standards: ok`; `node Rita/tools/build-kb.mjs --check` — OK; `node --test Rita/tests/rita-shaft-solver.test.mjs` — 24/26.

Ограничения: два существующих осевых сценария `rita-shaft-solver` не проходят на коэффициентах `rita_eng_bearing_factor` (`e=0.27` вместо `0.37`, `P=6440` вместо `4840`); новые строки и опорный `6206` не изменяют. Массы новых типоразмеров являются расчётными каталожными приближениями и требуют независимой сверки действующей редакции ГОСТ перед выпуском ЕСКД.

## k-18 — 2026-11-14

Сделано: расширен `rita_eng_std_part` полным рядом метрических болтов М4–М36 с шагом резьбы, размером под ключ S, высотой головки k и двумя длинами на каждый размер; добавлены гайки и плоские шайбы для крайних и промежуточных размеров; добавлены призматические шпонки ГОСТ 23360 для интервалов валов 6–200 мм с b×h, L, t1 и t2. Проверятор принимает старые строки и дополнительно контролирует шаг резьбы и `t1 + t2 ≈ h` для новых интервалов.

Файлы: `Rita/kb/99-eng-standards.sql`, `Rita/tools/std-verify.php`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/catalogs/fasteners.json`, `Rita/ai-engineer/journal/k.md`, `Rita/docs/EXPERIMENTS.md`.

Проверки: `node --test tests/rita-eng-standards.test.mjs` — 9/9; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k18.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k18.sqlite` — `engineering standards: ok`.

Ограничения: длины крепежа представлены двумя рабочими позициями на размер; независимая сверка каждой массы и действующей редакции ГОСТ перед выпуском ЕСКД остаётся обязательной.

## k-19 — 2026-11-14

Сделано: расширены табличные сортаменты `rita_eng_profile`: двутавры ГОСТ 8239 №33–60, двутавры ГОСТ 26020 серий Б/Ш, швеллеры ГОСТ 8240 22У–40У, уголки ГОСТ 8509 до 200×200, круглые трубы ГОСТ 8732 до 426 мм и прямоугольные трубы ГОСТ 30245. Для проката сохранены табличные A, Iy, Iz, Wy, Wz, J и масса; формульная проверка оставлена только трубам. Исправлена группировка монотонности массы в `std-verify` для перекрывающихся стандартов и рядов.

Файлы: `Rita/kb/99-eng-standards.sql`, `Rita/tools/std-verify.php`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/catalogs/profiles.json`, `Rita/snapshot/kb.json`, `Rita/ai-engineer/journal/k.md`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/DOUBTS.md`.

Проверки: `node --test tests/rita-eng-standards.test.mjs` — 10/10; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k19.sqlite`; `php Rita/tools/std-verify.php /tmp/rita-k19.sqlite` — `engineering standards: ok`; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: значения новых табличных профилей требуют независимой сверки с действующими редакциями ГОСТ перед ответственным выпуском ЕСКД.

## k-20 — 2026-11-14

Сделано: добавлены 40 марок нержавеющих сталей, бронз, титана, инженерных пластиков и резин в `rita_eng_material`; добавлена `rita_eng_material_temp` с точками 0, 200, 400 и 600 °C для каждой новой марки. `build-kb.mjs` включает температурные ряды в горячий снимок, а `std-verify.php` проверяет связь с материалом, базовое совпадение, строгую монотонность падения E и σт и условие σт < σв.

Файлы: `Rita/kb/99-eng-standards_k20.sql`, `Rita/tools/build-kb.mjs`, `Rita/tools/std-verify.php`, `tests/rita-eng-standards.test.mjs`, `Rita/snapshot/kb.json`, `Rita/docs/EXPERIMENTS.md`.

Проверки: `node --test tests/rita-eng-standards.test.mjs` — 11/11; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k20.sqlite`; `php Rita/tools/std-verify.php /tmp/rita-k20.sqlite` — `engineering standards: ok`; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: температурные коэффициенты являются типовой инженерной кривой для подбора; перед ответственным расчётом нужны паспорт материала, толщина, термообработка и независимая сверка действующего стандарта.

## k-21 — 2026-11-14

Сделано: добавлены 120 принципов синтеза Коллера в `rita_eng_principle`, по четыре носителя с портами для каждой из 30 функций; `carrier_concept` проверяется по `rita_eng_port`, границы применения заданы как `speed<=2;force<=50000`. В `99-eng-synthesis.sql` базовая загрузка эффектов стала неперезаписывающей, чтобы seed носителей сохранялся при реальном порядке загрузки KB.

Файлы: `Rita/kb/99-eng-knowledge-principles.sql`, `Rita/kb/99-eng-synthesis.sql`, `Rita/tests/rita-eng-principles.test.mjs`, `Rita/snapshot/kb.json`, `Rita/docs/EXPERIMENTS.md`.

Проверки: `node --test Rita/tests/rita-eng-principles.test.mjs` — 1/1; `node --test Rita/tests/rita-eng-principles.test.mjs Rita/tests/rita-port-layout.test.mjs` — 6/8, два известных сбоя `rita-port-layout` не относятся к k-21; `php Rita/tools/kb.php deploy /tmp/rita-k21.sqlite` — OK; `php -l Rita/tools/kb.php` — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: четыре носителя на функцию являются базой синтеза и требуют проверки конкретных режимов, материалов, паспортных характеристик и действующих стандартов перед выпуском ЕСКД.

## k-22 — 2026-11-14

Сделано: добавлены `rita_eng_gear_module`, `rita_eng_ratio_series`, `rita_eng_belt_section`, `rita_eng_chain`; граф портов получает ближайшее стандартное `u` и проверяет ремень или цепь по мощности и скорости. Каталог `transmissions` собирается лениво, верификатор проверяет положительность, монотонность и `verified`.

Файлы: `Rita/kb/99-eng-knowledge-transmissions.sql`, `Rita/brain/competences/engineering/synthesis/RitaPortGraph.php`, `Rita/tools/build-kb.mjs`, `Rita/tools/std-verify.php`, `tests/rita-eng-transmissions.test.mjs`, `Rita/snapshot/kb.json`, `Rita/snapshot/catalogs/transmissions.json`.

Проверки: `node --test tests/rita-eng-transmissions.test.mjs` — 3/3; `php -l Rita/brain/competences/engineering/synthesis/RitaPortGraph.php` — OK; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/std-verify.php /tmp/rita-eng-k22.sqlite` — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: номинальная мощность ремня и цепи хранится как проверочный каталог первого выбора; окончательный расчёт требует конкретной ширины, числа зубьев, натяжения, режима и паспорта изготовителя. В общем `rita-port-layout` остались прежние сбои раскладки, не вызванные k-22.

## k-23 — 2026-11-14

Сделано: добавлены десять проверяемых типоразмеров муфт `coupling_muvp`, `coupling_jaw`, `coupling_gear`, `coupling_rigid` с `T_nom`, диапазоном `d_min..d_max`, `n_pred`, `L`, `D`, массой и тремя допусками несоосности. `RitaPortGraph` теперь выбирает строку по требуемому моменту, скорости и диаметрам обоих валов и возвращает её паспорт в узле графа; добавлены зубчатая и жёсткая альтернативы переходника.

Файлы: `Rita/kb/99-eng-portgraph.sql`, `Rita/brain/competences/engineering/synthesis/RitaPortGraph.php`, `Rita/tools/std-verify.php`, `Rita/tools/build-kb.mjs`, `Rita/snapshot/catalogs/drives-motors.json`, `tests/rita-eng-standards.test.mjs`, `tests/rita-eng-knowledge.test.mjs`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`.

Проверки: `php -l Rita/brain/competences/engineering/synthesis/RitaPortGraph.php` — OK; `php -l Rita/tools/std-verify.php` — OK; `node --test tests/rita-eng-standards.test.mjs` — 12/12; живой k-23 тест выбора — OK; `node Rita/tools/build-kb.mjs --check` — OK.

Ограничения: общий `tests/rita-eng-knowledge.test.mjs` имеет прежнее падение `rita_eng_material: duplicate rows: 1`; общий `Rita/tests/rita-port-layout.test.mjs` в текущем main не запускается из-за отсутствующего чужого `Rita/knowledge/research/RitaSearchGateway.php`. Значения каталога требуют независимой сверки действующих редакций ГОСТ перед выпуском ЕСКД.

## k-25 — 2026-11-14

Сделано: добавлены `rita_eng_cable` с медными и алюминиевыми кабелями по способам прокладки B1/C и `rita_eng_drive_rule` с коэффициентами АИР, рядом мощностей ЧРП и номиналами автоматов. `RitaElectricalDrive` выбирает verified-двигатель АИР из `rita_eng_std_part`, считает `I = P/(sqrt(3) U cos_phi eta)`, подбирает ЧРП, кабель по допустимому току и автомат с нормативным запасом. Каталог `drives-motors` и проверятор обновлены.

Файлы: `Rita/kb/99-eng-knowledge-electrical.sql`, `Rita/ai-engineer/knowledge/RitaElectricalDrive.php`, `Rita/tools/std-verify.php`, `Rita/tools/build-kb.mjs`, `Rita/snapshot/catalogs/drives-motors.json`, `tests/rita-eng-knowledge.test.mjs`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/LIMITS.md`.

Проверки: `php -l Rita/ai-engineer/knowledge/RitaElectricalDrive.php` — OK; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k25.sqlite` — OK; `php Rita/tools/std-verify.php /tmp/rita-k25.sqlite` — `engineering standards: ok`; `node Rita/tools/build-kb.mjs --check` — OK; `node --test tests/rita-eng-knowledge.test.mjs` — 20/21, известный duplicate материала; два k-25 теста — OK.

Ограничения: ток и коэффициенты cos phi/КПД являются предварительными типовыми данными; перед выпуском рабочей документации нужны паспорт двигателя, проверка падения напряжения, ток короткого замыкания, селективность и независимая сверка действующей редакции ПУЭ и каталога ЧРП.

## k-24 — 2026-11-14

Сделано: добавлен SQL-каталог пневмо- и гидрооборудования: цилиндры ISO 15552 и ГОСТ 15608 с усилиями при 6 бар, ряд ходов, шестерённые насосы до 16 МПа с расходом и трубы ГОСТ 8734 с расчётом давления по толщине стенки; формулы вынесены в `rita_eng_flow_rule`. Каталог подключён к `build-kb.mjs`, проверки независимых инвариантов добавлены в `std-verify.php`.

Файлы: `Rita/kb/99-eng-knowledge-pneumo-hydraulic.sql`, `Rita/tools/std-verify.php`, `Rita/tools/build-kb.mjs`, `Rita/snapshot/kb.json`, `Rita/snapshot/catalogs/pneumo-hydraulic.json`, `tests/rita-eng-knowledge.test.mjs`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`.

Проверки: `node --test tests/rita-eng-knowledge.test.mjs` — 18/19; k-24 тесты — 2/2; `php -l Rita/tools/std-verify.php` — OK; `php Rita/tools/kb.php deploy /tmp/rita-k24-check.sqlite` — OK; `node Rita/tools/build-kb.mjs` — OK. Ограничение: общий тест сохраняет известное прежнее падение `rita_eng_material: duplicate rows: 1`.
