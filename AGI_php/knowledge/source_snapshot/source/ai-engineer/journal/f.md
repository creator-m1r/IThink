## f5-1-1 — 2026-11-14

Сделано: ступени 1–3 движка суперпозиции классов (`Rita/docs/79-GENERATIVE-PROTOTYPING.md`, раздел 4).

- `RitaWorldClass` — объект класса картины мира: создаётся из строк (`of`), разворачивает слоты вверх по `is_a` по видам
  из `rita_proto_slot_kind` (наследование и исключения `polarity '-'` берёт из `RitaWorld::relations`), считает части,
  функциональную сигнатуру `FuncRole(p) = (used_for, содержательный род)` и эволюционную дистанцию/общий предок по графу
  `is_a`. Факты (`facts()`) — единые записи-кандидаты для связи и величины с происхождением и статусом знания.
- `RitaSlotAligner` — выравнивание слотов m родителей: общие, дополняющие (со свободным кандидатом `none`), спорные по
  единственному полю (материал, величина) и несовместимые (`opposite_of`, `disjoint`). Доли `alpha_r` нормализуются;
  порядок слотов детерминирован. Части со схожим назначением («ножка» и «стойка») ложатся в один слот как конкуренты.
- `RitaSlotSpec` и `RitaSlotCandidate` — договор слота и кандидата (том 14, раздел 1); `align()` отдаёт их развёрнутыми
  в простые записи — единый вид движка.
- Виды слотов — данные: `Rita/kb/99-proto-ops.sql`, таблица `rita_proto_slot_kind` (9 строк: части/назначение/умения/
  материал/свойства/нужды; наборное против единственного; выравнивание по роли для частей).

Файлы (свои): `Rita/brain/reasoning/proto/RitaWorldClass.php`, `Rita/brain/reasoning/proto/RitaSlotAligner.php`,
`Rita/brain/reasoning/proto/RitaSlotSpec.php`, `Rita/brain/reasoning/proto/RitaSlotCandidate.php`,
`Rita/kb/99-proto-ops.sql`, `Rita/tests/rita-superposition.test.mjs`, строка о файлах в
`Rita/brain/reasoning/README.md`.

Проверки:
- `node --test Rita/tests/rita-superposition.test.mjs` — 5/5: данные `99-proto-ops.sql`; минимальная картина мира
  (`obj:widget` 0.75 + `obj:gadget` 0.25) — общий слот опоры `rel:has_part:role:uses:act:hold`, дополняющий со свободным
  `none`, спорный `rel:made_of` (сталь/стекло), несовместимые `has_prop` (непрозрачное/прозрачное) с причиной
  `opposite_of`, дистанция 2 через `obj:base`; детерминизм; реальная база — `obj:table` + `obj:chair` дают общий слот
  опоры `uses:act:hold_up` (ножка), каждая ветвь с доказательством.
- `php -l` четырёх PHP-файлов — чисто.
- `php Rita/tools/layers.php --file=RitaWorldClass|RitaSlotAligner|RitaSlotSpec|RitaSlotCandidate` — слой `reasoning`,
  связей вверх нет, README называет файлы; `php Rita/tools/layers.php` — по моим файлам ни одной русской строки.
- `php Rita/tools/ports.php --check` — все стыки держат контракт (портов не добавлял).
- `RITA_AUTOSYNC=off node Rita/tools/build-kb.mjs --check` — снимок и каталоги совпадают (новая таблица вне снимка,
  пересборка не нужна).

Ограничения: настоящего входа-порта пока нет — это задача f5-1-2 (`RitaSuperposition::combine` + порт `eng.synth`); сейчас
движок проверяется прямым вызовом на развёрнутой базе (как прочие модули `reasoning`). Свёртка, мутации и ворота готовности
— f5-1-2…f5-1-4. Структурный род `obj:part` в сигнатуре роли записан кодом — вынести в данные в f5-1-4 (записано в
`Rita/docs/DOUBTS.md`).

## f5-1-1 — повторный прогон 2026-11-14 (доведение)

Ступени 1–3 уже были сданы прошлым прогоном; аудит по документу 14 (разделы 1–2) и 79 (раздел 4) подтвердил полноту.
Доведено одно непокрытое мерило — «дистанция ветвей»: в `Rita/tests/rita-superposition.test.mjs` добавлен случай
`RitaSlotAligner::distance()`/`RitaWorldClass::distanceTo()` — 2 шага через общего предка, 0 до себя, `null` и `null`
общего предка у несводимых ветвей. Правок кода не потребовалось.

Проверки: `node --test Rita/tests/rita-superposition.test.mjs` — 6/6; `php -l` четырёх `proto/*.php` — чисто;
`layers.php --file=RitaWorldClass|RitaSlotAligner` — слой `reasoning` без замечаний. `ports.php --check` падает на чужой
незакоммиченной правке `RitaFrameSolver` (`positive()` ещё не добавлен) — запись L-266f, к дорожке f не относится.

Осталось из подорожки: f5-1-2 (`RitaSuperposition` + порт), f5-1-3 (`RitaSlotBinder`/`RitaProtoMutator`), f5-1-4
(`RitaProtoReadiness`/`RitaProtoJournal`, вынос структурных родов в данные).

## f5-1-2 — 2026-11-14

Сделано: ступени 4–5 движка суперпозиции классов (`Rita/docs/79-GENERATIVE-PROTOTYPING.md`, раздел 4; том 09, раздел 2).

- `RitaSuperposition` — объект суперпозиции: `combine(parents, alphas, aligner)` выравнивает родителей (RitaSlotAligner) и
  хранит нормализованные доли `alpha_r`; `collapse(situationSpec, portRules, maxPrototypes)` сворачивает суперпозицию:
  1. **унарная фильтрация ситуацией** — запреты (`forbid`) снимают кандидатов по значению и роду; привязки (`pins`)
  оставляют одно значение; границы величин (`bounds`) отсекают `param:*`; требования (`require`/`environment`)
  снимают противоположное (`opposite_of`/`disjoint`) и привязывают слот, где требуемое значение единственно;
  2. **дуговая совместность AC-3** — очередь дуг `requires`/`conflicts` (явный список или поставщик `arcs()`);
  кандидат остаётся, только если у него есть совместимый сосед в домене конца дуги; сужение домена возвращает дуги;
  пустой обязательный слот — `required_empty`, пропавшее требование — `require_missing`;
  3. **детерминированный A*** — аддитивный штраф слота `1 − доля родителя` плюс штраф переходных узлов, допустимая
  эвристика `h` (сумма наименьших штрафов оставшихся слотов) и лексикографический тай-брейк; бюджет узлов из данных.
  Рецепт несёт значения слотов, фактические доли родителей, отклонение от `alpha`, свободные слоты, переходные узлы,
  доказательство-адреса и `needs_mutation` (неразрешённые противоположности — их снимает мутация, ступень 6).
- Нормы свёртки — данные `Rita/kb/99-proto-ops.sql`, таблица `rita_proto_weight` (`adapter`, `nodes`).
- `RitaWorldClass` — добавлены читающие доступы `mem()`, `world()`, `trace()` (нужны движку, чтобы читать нормы и
  проверять роды/противоположности).

Файлы (свои): `Rita/brain/reasoning/proto/RitaSuperposition.php`, правка `Rita/brain/reasoning/proto/RitaWorldClass.php`,
`Rita/kb/99-proto-ops.sql`, `Rita/tests/rita-superposition.test.mjs`, строка о файле в `Rita/brain/reasoning/README.md`.

Проверки:
- `node --test Rita/tests/rita-superposition.test.mjs` — 12/12: combine собирает слоты и доли; свёртка без ситуации даёт
  рецепты (материал — сталь сильного родителя, опора — стойка); запрет стекла оставляет сталь; требование прозрачного
  снимает непрозрачное и привязывает слот; AC-3 через привязку к стеклу оставляет ножку (`requires`) и свободный слот
  (`conflicts`); противоречие ситуации — `required_empty`, пропавшее требование — `require_missing`; повтор даёт тот же
  порядок рецептов; реальная база: стол+стул дают целостный рецепт с ножкой.
- `php -l` `RitaSuperposition.php` и `RitaWorldClass.php` — чисто.
- `php Rita/tools/layers.php --file=RitaSuperposition` — слой `reasoning`, связей вверх нет, README называет файл.
- `php Rita/tools/ports.php --check` — все стыки держат контракт (портов не добавлял).
- `node Rita/tools/build-kb.mjs --check` — снимок и каталоги совпадают (новая таблица вне снимка).

Ограничения: настоящего входа-порта пока нет — `eng.synth` по каталогу задач принадлежит f5-3-4 (дорожка L3), а не f5-1-2;
сейчас движок проверяется прямым вызовом `combine`/`collapse` (как прочие модули `reasoning`). Дуги AC-3 берутся явным
списком: связь `rita_eng_port`/`rita_rule_link` со слотами и порт — f5-3-4. Противоположности между слотами свёртка не
разрешает, а помечает `needs_mutation` — оператор мутации в f5-1-3. Записано в `Rita/docs/DOUBTS.md` (D-f03-01).
`rita-layers.test.mjs` падает на чужой строке `RitaDimsFull.php` (дорожка c) — запись L-268f, к f не относится.


## f5-1-3 — 2026-11-14

Сделано: ступени 5–6 движка суперпозиции классов (`Rita/docs/79-GENERATIVE-PROTOTYPING.md`, раздел 4).

- `RitaSlotBinder` — заполнение свободных и спорных слотов картиной мира. Кандидаты слота собираются по роду значения
  (`rita_class_slot.range_ids`): для связи — значения, которыми поле пользуется в картине мира (`rita_relation`), и виды
  самого рода вглубь по `is_a`; для величины — числа `rita_measure` по имени параметра. Отбор по признакам задачи
  (`forbid` с родами, `require`, `pins`) и по функциональной роли части (`FuncRole`, как у `RitaWorldClass`) — значение
  дополняющего слота получает вес свободного `none`; удачное связывание убирает `none` (слот заполнен), спорный слот
  только приобретает альтернативы. Каждое связанное значение несёт происхождение `kb:bind` и доказательство-адрес.
- `RitaProtoMutator` — исполнитель операторов `rita_proto_op` (данные, 7 приёмов): `replace_neighbor` (заменить значение
  соседом по роду, снимающим противоположность), `split` (развести противоположное по двум узлам), `merge` (слить в один
  носитель), `invert` (инвертировать расположение), `shift` (сдвинуть величину к границе диапазона). Для каждой пары
  конфликта подбирается первый подходящий по виду слота оператор по `ord`; удачное действие меняет значения рецепта и
  снимает противоречие, неразрешённое возвращается в `unhandled`. Вид слота — из `rita_proto_slot_kind` по `rel`.
- `RitaSuperposition` — ступени 5–6 подключены к настоящему пути: `combine(..., ?RitaSlotBinder $binder, array $bindSpec)`
  связывает слоты сразу после выравнивания; `collapse(..., ?RitaProtoMutator $mutator)` разбирает каждый рецепт с
  `needs_mutation` мутацией (`prototype['mutation']`), а сводка связывания идёт в `collapse()['bindings']`.
- `Rita/kb/99-proto-ops.sql` — новая таблица данных `rita_proto_op` (вид слота, действие, порядок, границы, title_ru).

Файлы (свои): `Rita/brain/reasoning/proto/RitaSlotBinder.php`, `Rita/brain/reasoning/proto/RitaProtoMutator.php`, правка
`Rita/brain/reasoning/proto/RitaSuperposition.php`, `Rita/kb/99-proto-ops.sql`, `Rita/tests/rita-superposition.test.mjs`,
две строки о файлах в `Rita/brain/reasoning/README.md`.

Проверки:
- `node --test Rita/tests/rita-superposition.test.mjs` — 19/19: данные `rita_proto_op` (7 приёмов); связывание материала —
  к спору `obj:steel`/`obj:glass` добавлены `obj:alloy`/`obj:bronze` рода `obj:material` с `kb:bind` и доказательством,
  запрет снимает бронзу и её виды, дополняющий слот с чужой ролью (`panel`) не связывается и хранит `none`, связывание
  детерминировано и видно в `collapse()['bindings']`; мутация заменяет `obj:clear` соседом `obj:frosted` (снимает
  `opposite_of`), раздвоение разводит противоположное по двум узлам, слияние сводит слот в один носитель, сдвиг уводит
  величину 50→30 (границы 10..30), без соседа по роду срабатывает раздвоение, пины противоположностей в `collapse`
  разбираются мутацией (`needs_mutation` → `false`).
- `php -l` трёх `proto/*.php` — чисто.
- `php Rita/tools/layers.php --file=RitaSlotBinder|RitaProtoMutator` — слой `reasoning`; новые связи вверх только внутри
  зоны (`RitaSuperposition` — reasoning); `php Rita/tools/layers.php` — по моим файлам русских строк нет, связей вверх
  не прибавилось (база 33).
- `php Rita/tools/ports.php --check --db=:memory:` — все стыки держат контракт (портов не добавлял).
- `node Rita/tools/build-kb.mjs --check` — снимок и каталоги совпадают (`rita_proto_op` вне hot snapshot).
- `node --test Rita/tests/rita-audit-core.test.mjs` — 2/2.

Ограничения: настоящего входа-порта пока нет — `eng.synth` по каталогу задач принадлежит f5-3-4; сейчас связывание и
мутация проверяются прямым вызовом `combine`/`collapse` (как прочие модули `reasoning`). Род значения слота-связи
берётся из `rita_class_slot` класса-родителя; при пустом роде связывание идёт по значениям поля в картине мира без
фильтра рода. `invert` считает противоречие разрешённым после перестановки расположения (значения остаются
противоположными) — записано в `Rita/docs/DOUBTS.md` (D-f04-01). `rita-layers.test.mjs` падает на чужой строке
`RitaDimsFull.php` (дорожка c) — запись L-268f, к f не относится.

## f6-4-1 — 2026-11-14

Сделано: спецификация ГОСТ 2.106 из дерева сборки, стандартных изделий и масс тел (ai-engineer/06 §2.5, 17 §4,
CODEBASE-BLUEPRINT-40K №58).

- `RitaBomBuilder` — сборка спецификации изделия: `build(assembly, opts)` раскладывает составные части по разделам
  документация → сборочные единицы → детали → стандартные изделия → материалы; разделы и их русские названия — данные
  `rita_draw_rule` (`bom.sections`, `bom.section.*`); строки сортируются по обозначению (покупные — по алфавиту
  наименований, затем по стандарту и возрастанию размера, ГОСТ 2.106); номера позиций сквозные по разделам сборочных
  единиц → деталей → стандартных изделий (материалы и документация — без номера).
- Масса: деталь — из тел B-Rep ΣρV (`rho` из `rita_eng_material`, объём мм³, кг), покупное — из
  `rita_eng_std_part.mass_kg`; масса основной надписи = сумма разделов, сверяется с заявленной массой изделия; каждая
  деталь сверяется с телом B-Rep, расхождение сверх нормы даёт нарушителя и `total_mass_mismatch`; недостающее тело,
  неизвестные материал или покупное изделие — замечаниями (`issues`), а не тишиной. Норма расхождения — данными
  `rita_draw_rule.mass_tolerance_pct`, пока запасные 5 % (D-f6-4-1).
- `EngEskdPort` (`eng.eskd`) — настоящий вход ядра: вход `{bom_items, spec?, candidate?, solver_results?}` → выход
  `rita-bom/1` по контракту `eng-eskd` (имя контракта `eng-eskd`, как `research`→`research-gap`).

Файлы (свои): `Rita/brain/competences/engineering/eskd/RitaBomBuilder.php`,
`Rita/brain/competences/engineering/eskd/README.md`, `Rita/brain/ports/EngEskdPort.php`, `Rita/contracts/eng-eskd.json`,
`Rita/tests/rita-eskd-release.test.mjs`. Минимально (для подключения): строка `eng.eskd` в `Rita/brain/ports/RitaPorts.php`
(регистр портов) и строка о файле в `Rita/brain/ports/README.md` (закон `layers.php`).

Проверки:
- `node --test Rita/tests/rita-eskd-release.test.mjs` — 8/8: разделы и их названия из базы; позиции 1–5, у материалов и
  документации номера нет; масса деталей `7820·200000·1e-9·2 + 7850·1000000·1e-9 = 10,978` кг, покупных
  `0,288·2 + 0,064·8`, материалов 1,2 → основная надпись 13,266 кг; нарушитель при заявленной 9,0 против 7,85 (14,65 %)
  и `total_mass_mismatch` при заниженной массе изделия; деталь без тела и неизвестные материал/изделие — замечаниями;
  покупные по алфавиту и по размеру, одинаковые обозначения сливаются; порт `eng.eskd` в строгом режиме.
- `php -l` модуля и порта — чисто.
- `php Rita/tools/ports.php --lock` + `--check` — все порты, в том числе `eng.eskd`, держат контракт.
- `node --test Rita/tests/rita-contracts.test.mjs` — 3/3; `rita-audit-core.test.mjs` — 2/2.
- `php Rita/tools/layers.php --file=RitaBomBuilder|EngEskdPort` — слои `competences`/`ports`, связей вверх нет, русских
  строк нет, README называет файлы. Полный `php Rita/tools/layers.php` красный на чужих `RitaVerifyClaim.php` (дорожка e)
  и `RitaShaftSolver.php` (дорожка c) — запись L-270f, к f не относится.

Ограничения: норма расхождения масс — запасным числом в коде (данных нет, D-f6-4-1); `designation` покупных в
`rita_eng_std_part` латиницей, поэтому наименование берётся из входных данных (D-f6-4-1). Расчётная записка
`rita-calc-note/1` — f6-4-2, чертёжный план и выгрузка PDF/DOCX/DXF — f6-4-3, приёмка на 15 сборках — f6-4-4.

## f6-4-2 — 2026-11-14

Сделано: расчётно-пояснительная записка ЕСКД (ai-engineer/06 §3, 17 §4, CODEBASE-BLUEPRINT-40K №59).

- `RitaCalcNote` — сборка `rita-calc-note/1` из задания (`rita-spec/1` или обёртка `eng.spec`), спецификации
  (`rita-bom/1`), выбранного варианта и ответов решателей: шесть разделов — техническое задание и исходные
  данные, обоснование схемы, энергетический и кинематический расчёт, прочностные и ресурсные расчёты, размерные
  цепи и собираемость, сводная ведомость норм. Блоки разделов — таблица, список, расчёт (формула, подстановка
  чисел с единицами, результат, предел, запас, ссылка на норму), эпюра inline-SVG, текст.
- Формулы берутся из проверок решателей (поля `formula_tex`, `have`, `limit`, `safety_factor`, `required_safety`,
  `standard`); подстановка — «предел / получено = запас» с единицей по виду проверки; сводка проверок —
  `checks_summary`; провал проверки — замечание `check_failed`. Эпюры — из `diagrams` вала (`Mz`/`My`/`T` по
  станциям) или из усилий рамы (`forces[].M`), каждая — настоящий `<svg>` с полилинией и точками.
- Все заголовки, подписи, шапки таблиц, названия эпюр, единицы, состояния и тексты-заглушки — данные
  `rita_draw_rule` (`calc.section.*`, `calc.label.*`, `calc.col.*`, `calc.diagram.*`, `calc.unit.*`,
  `calc.status.*`, `calc.text.*`; новый файл `Rita/kb/99-eng-eskd-note.sql`, 53 строки). Нет данных —
  замечания `spec_missing`, `candidate_missing`, `no_checks`, `energy_empty`, `formula_missing`, а не догадка.
  Рядом с `rita-calc-note/1` собирается текст записки в Markdown (эпюры inline) — `renderMarkdown`.
- `EngEskdPort` (`eng.eskd`) — настоящий вход: при данных задания, варианта или расчёта к выходу `rita-bom/1`
  добавляются `calc_note` (`rita-calc-note/1`) и `calc_note_md` (текст). Контракт `eng-eskd` поднят до v2
  (поля `calc_note` и `calc_note_md` необязательные), замок `contracts.lock.json` обновлён.

Файлы (свои): `Rita/brain/competences/engineering/eskd/RitaCalcNote.php`,
`Rita/kb/99-eng-eskd-note.sql`, правка `Rita/brain/competences/engineering/eskd/README.md`,
`Rita/brain/ports/EngEskdPort.php`, `Rita/contracts/eng-eskd.json`, `Rita/contracts/contracts.lock.json` (замок
контракта), `Rita/tests/rita-eskd-release.test.mjs`. Минимально (для подключения): строка `calc_note` в
`Rita/brain/ports/README.md`.

Проверки:
- `node --test Rita/tests/rita-eskd-release.test.mjs` — 13/13: разделы и их названия из базы; подстановки
  прогиба `5 мм / 3.2 мм = 1.5625` и по Мизесу `200 МПа / 120 МПа = 1.6667`; сводка
  `{total:2, passed:1, failed:1, min_safety:1.5625}` и `check_failed` на `F2`; 2 эпюры `Mz`/`T` по 3 точки,
  ступенчатая эпюра рамы из `forces`; нормы `ГОСТ 2.105-95`, `sp20.13330.2016`, `sp16.13330.2017/8.2.1`; записка
  через порт `eng.eskd` в строгом режиме; замечания при отсутствии данных; устойчивость записки.
- `php -l` `RitaCalcNote.php` и `EngEskdPort.php` — чисто.
- `php Rita/tools/ports.php --check` — все порты, в том числе `eng.eskd`, держат контракт (нет строки дрейфа
  контрактов).
- `node --test Rita/tests/rita-contracts.test.mjs` — 3/3; `rita-draw-rules.test.mjs` — 1/1;
  `rita-layers.test.mjs` — 1/1; `rita-audit-core.test.mjs` — 2/2.
- `php Rita/tools/layers.php` — `✓` (слова 5033/5033, связей вверх 33/33, мои файлы слов не добавили);
  `php Rita/tools/layers.php --file=RitaCalcNote|EngEskdPort` — слои `competences`/`ports`, связей вверх нет.

Ограничения: `node Rita/tools/build-kb.mjs --check` устарел — новые строки `rita_draw_rule` входят в снимок
`Rita/snapshot/kb.json`; снимок пересобирает интегратор (L-275f). Подстановка «предел / получено = запас»
верна не для всякой проверки (усталостный запас — комбинированный, D-f6-4-2). Название нормы-кода решателя
(`sp16.13330.2017/8.2.1`) в данных не найдено — графа пуста. Записка отдаётся вложенным полем `calc_note`, а не
отдельным контрактом: решить при f6-4-3 (выгрузка комплекта `ПЗ + СП + Чертежи`). Приёмка на 15 сборках — f6-4-4.

## f6-4-3 — 2026-11-14

Сделано: выгрузка комплекта `ПЗ + СП + Чертежи` и порт `eng.eskd` (ai-engineer/06 §2.5, ai-engineer/17 §4).

- `RitaEskdRelease` — чертёжный план из спецификации (сборочный лист и детальные с позициями), перечень документов и выгрузка: чертежи SVG + DXF R12 со слоями ЕСКД, спецификация и записка в PDF, DOCX и HTML. PDF — объекты, таблица ссылок, шрифт Type0/Identity-H с картой ToUnicode; DOCX — OOXML, упакованный хранимым ZIP; у каждого файла размер и отпечаток sha256. Содержимое — из блоков (таблицы, формулы-проверки), все слова — данные `rita_draw_rule` (`release.*`).
- Порт `eng.eskd` получил вход `release` и выход `release` (`rita-eskd-release/1`); контракт `eng-eskd` — версия 3.
- Данные — новый файл `Rita/kb/99-eng-eskd-release.sql` (названия документов, графы спецификации, подписи листа, тексты пробелов).
- README зоны `eskd` назвал новый файл.

Файлы (свои): `Rita/brain/competences/engineering/eskd/RitaEskdRelease.php`, `Rita/brain/ports/EngEskdPort.php`, `Rita/contracts/eng-eskd.json`, `Rita/kb/99-eng-eskd-release.sql`, `Rita/tests/rita-eskd-release.test.mjs`, `Rita/brain/competences/engineering/eskd/README.md`.

Проверки:
- `node --test Rita/tests/rita-eskd-release.test.mjs` — 23/23 (13 прежних + 10 новых): план из спецификации (сборочный A1, позиции 1..5, два детальных A4), 13 файлов с верными sha256 и размерами, PDF читается `rita-pdf.mjs` без искажений, DOCX — `docxToText`, DXF R12 со слоями и окружностями позиций, заданные листы и графика берутся как есть, неизвестный вид листа — замечание, устойчивость, порт в строгом режиме, замечания при отсутствии данных.
- `php -l` `RitaEskdRelease.php` и `EngEskdPort.php` — чисто.
- `php Rita/tools/layers.php` — ✓ (слова 5033/5033, связей вверх 33/33, длинных файлов 0).
- `php Rita/tools/ports.php --check` — `eng.eskd` держит контракт.
- `node --test Rita/tests/rita-contracts.test.mjs` — 3/3; `rita-layers.test.mjs` — 1/1; `rita-engineering.test.mjs` — 10/10.

Ограничения: снимок `build-kb --check` устарел из-за новых строк `rita_draw_rule` — пересобирает интегратор (L-275f). PDF без встраивания гарнитуры, DXF в UTF-8, сборочный лист без геометрии тел при отсутствии `drawings[].entities` (D-f6-4-3). Приёмка комплекта на 15 сборках — f6-4-4.

## f6-4-4 — 2026-11-14

Сделано: полная приёмка комплекта ЕСКД на 15 сборочных единицах (ai-engineer/06 §4, ai-engineer/17 §3–4,
CODEBASE-BLUEPRINT-40K №58–59).

- `RitaEskdAcceptance` — контролёр листа и комплекта `rita-eskd-acceptance/1` поверх `rita-eskd-release/1`:
  полнота документов и обязательных форматов (чертёж SVG+DXF, СП HTML+DOCX+PDF, ПЗ MD+HTML+DOCX+PDF) и ссылок
  на файлы; целостность каждого файла (размер и sha256 против содержимого, сигнатура PDF/DOCX/SVG/DXF/HTML);
  позиции сборочного листа 1-в-1 со строками спецификации, дубли, лишние и потерянные позиции, чертёж каждой
  оригинальной детали; масса основной надписи против ΣρV и масса детального листа против графы спецификации;
  наложения подписей листа (2D AABB overlap = 0, ширина — число символов × кегль × 0,62) и выход за поле;
  разомкнутость размерных цепей (граф — лес без циклов); полнота проверок записки (у каждой есть норма, провалов
  нет). Слова — строки `rita_draw_rule` (`accept.*`), в PHP только порядок и арифметика.
- `RitaEskdRelease` получил вход `dimensions` (цепи по коду листа или обозначению) и поле `dimensions` в листе
  плана — приёмке есть что проверять на разомкнутость (ГОСТ 2.307).
- Порт `eng.eskd` при запросе выпуска кладёт приёмку в `release.acceptance`; контракт `eng-eskd` — версия 4
  (поля `acceptance` и `dimensions`), замок обновлён `ports.php --lock`.
- Тест `Rita/tests/rita-eskd-release.test.mjs` дополнен четырьмя: принятый комплект `КРН.00.000` (7 проверок,
  13 файлов, 3 листа, 5 позиций, 2 ребра цепи), порча (замкнутая цепь + подменённый sha256 + потерянная позиция 3
  → `closed_chain`/`file_corrupt`/`position_missing`, приговор «не принят»), приёмка через порт `eng.eskd`,
  и флот из 15 разных сборочных единиц (кран, редуктор, тележка, кантователь, конвейер, пресс, вентилятор, насос,
  рама, стенд, захват, поворотный стол, траверса, кронштейн, опора) — 15/15 приняты, 0 ошибок и предупреждений.

Файлы (свои): `Rita/brain/competences/engineering/eskd/RitaEskdAcceptance.php`,
`Rita/brain/competences/engineering/eskd/RitaEskdRelease.php`, `Rita/brain/ports/EngEskdPort.php`,
`Rita/contracts/eng-eskd.json`, `Rita/kb/99-eng-eskd-acceptance.sql`,
`Rita/brain/competences/engineering/eskd/README.md`, `Rita/brain/ports/README.md`,
`Rita/tests/rita-eskd-release.test.mjs`.

Проверки:
- `node --test Rita/tests/rita-eskd-release.test.mjs` — 27/27: 23 прежних + 4 новых (комплект принят; порча названа;
  приёмка через порт; 15/15 сборочных единиц, сводно листов ≥ 45, файлов ≥ 195, позиций ≥ 50, повтор даёт те же
  сводки).
- `php -l` `RitaEskdAcceptance.php`, `RitaEskdRelease.php`, `EngEskdPort.php` — чисто.
- `php Rita/tools/layers.php` — ✓ (слова 5033/5033, связей вверх 33/33, длинных файлов 0); `--file=RitaEskdAcceptance`
  — слой `competences`, зависит только от `RitaMemory`, от него зависит `EngEskdPort`.
- `php Rita/tools/ports.php --lock` + `--check` — 40 контрактов, `eng.eskd` держит контракт v4.
- `node --test Rita/tests/rita-contracts.test.mjs` — 3/3; `rita-engineering.test.mjs` — 10/10;
  `rita-audit-core.test.mjs` — 2/2.

Ограничения: `node --test Rita/tests/rita-layers.test.mjs` красный не из-за этой задачи — `reasoning/README.md`
не называет `proto/RitaProtoJournal.php` и `proto/RitaProtoReadiness.php` (L-280f). Снимок `build-kb --check`
устарел из-за строк `accept.*` — пересобирает интегратор (L-280f). Ширина подписи в приёмке — оценка по числу
символов, а не штриховой шрифт ГОСТ 2.304; цепи проверяются при явном входе `dimensions`; PDF/DOCX проверяются
по сигнатуре, обратное чтение — отдельные тесты f6-4-3 (D-f6-4-4).

## f7-2-1 — 2026-11-14

Сделано: `RitaChiefEngineer` теперь исполняет каждый разрешённый этап атомарным `RitaHeart::engineeringBeat`, сохраняя порядок данных `rita_chief_stage`, бюджет тактов, отказоустойчивый след каскадов, Парето и выпуск ЕСКД через `eng.eskd`. Добавлен сквозной тест с двумя кандидатами: свидетельства И4/F2 отбраковывают коллизионный вариант, годный вариант выбирается, отсутствие `eng.repair` не скрывается.

Файлы: `Rita/brain/core/RitaHeart.php`, `Rita/brain/core/engineer/RitaChiefEngineer.php`, `Rita/tests/rita-chief-engineer.test.mjs`.

Проверки: `node --test Rita/tests/rita-chief-engineer.test.mjs` — 2/2; `php -l Rita/brain/core/RitaHeart.php` — чисто; `php -l Rita/brain/core/engineer/RitaChiefEngineer.php` — чисто.

Ограничения: `eng.synth` и `eng.repair` ещё не зарегистрированы в реестре портов соседних задач, поэтому тест намеренно проверяет их отсутствие как явный исход, а готовые кандидаты и свидетельства проходят реальный `RitaChiefEngineer`.

## f7-2-2 — 2026-11-14

Сделано: добавлен `RitaIndependentAudit` как регулятор S3*: независимые векторные балансы сил и моментов, энергетический баланс, масса через сумму `rho * volume`, робастность при нагрузке `+20%` и чистая геометрическая проверка clash. `RitaChiefEngineer` запускает аудит перед И5 и блокирует выпуск при отказе или неполном запрошенном свидетельстве; отсутствие входа оставляет совместимый статус `not_requested`. Пороги вынесены в `rita_order`.

Файлы: `Rita/brain/core/engineer/RitaIndependentAudit.php`, `Rita/brain/core/engineer/RitaChiefEngineer.php`, `Rita/brain/core/README.md`, `Rita/kb/99-proto-ops.sql`, `Rita/tests/rita-chief-engineer.test.mjs`.

Проверки: `node --test Rita/tests/rita-chief-engineer.test.mjs`; `php -l Rita/brain/core/engineer/RitaIndependentAudit.php`; `php -l Rita/brain/core/engineer/RitaChiefEngineer.php`; `php Rita/tools/ports.php --check`.

Ограничения: аудит не вычисляет clash из B-Rep сам, а принимает только отдельное свидетельство `clean_clash`/`clean_core`; источник геометрии должен быть реализован клиентским чистым ядром.

## f7-2-3 — 2026-11-14

Сделано: 11 старых связей `ядро→навык` переведены на реальные порты. Математические операции ядра собраны в `math`, области мира в `domain`, токены подключены через `solver.mind`, а объяснение рамок через `solver.algo`; `layers-baseline.json` теперь имеет пустой `watch`.

Файлы: `Rita/brain/ports/MathPort.php`, `Rita/brain/ports/DomainPort.php`, `Rita/brain/ports/RitaPorts.php`, `Rita/brain/ports/MindSolverPort.php`, `Rita/brain/ports/AlgoSolverPort.php`, `Rita/brain/core/RitaCore.php`, `Rita/brain/core/RitaHeart.php`, `Rita/brain/core/think/RitaThink.php`, `Rita/brain/core/think/learning/RitaThinkLearn.php`, `Rita/brain/core/think/reasoning/RitaThinkMind.php`, `Rita/brain/core/think/cycle/RitaThinkOne.php`, `Rita/brain/core/think/answer/RitaThinkQuery.php`, `Rita/contracts/layers-baseline.json`, `Rita/brain/ports/README.md`.

Проверки: `php Rita/tools/layers.php --json` — `watch: 0`; `node --test Rita/tests/rita-chief-engineer.test.mjs` — 5/5; `php Rita/tools/ports.php --check` — новые `math`/`domain` держат стык, общий lock имеет чужой незаписанный `solver.flow`; `php -l` целевых PHP — чисто. Общий `rita-brain` ограничен чужим TypeError в `RitaSpeechPlan::$rulesGen`.

## f7-2-4 — 2026-11-14

Сделано: алгедонический канал (регулятор S5 модели Бира, Rita/docs/72-VSM-RITA.md) встроен в круг главного
инженера. После каждого `run()` канал сводит мерила круга (варианты, годные, фронт, проверки, запас выбранного,
аудит S3*, тупики, такты, выпуск) и причины тревоги (коды `infeasible_norms`, `port_absent`, `stage_failed`,
`audit_blocked`, `no_viable_candidate`, `no_candidates`, `budget_exhausted`, `thin_margin`, `unreleased`). Важность
берётся из `rita_health_rule`, порог тревоги и надбавка запаса — из `rita_order chief.health`. При важности не ниже
порога сигнал ложится строкой в `rita_health_signal` — прямой сигнал владельцу в обход журнала; читать —
`RitaChiefEngineer::signals()`, закрывать — `acknowledge()`. Прежняя сдача f7-2-4 (коммит 7ef12d8c8) была пустой:
тронут только README, кода не было.

Файлы: `Rita/brain/core/engineer/RitaChiefEngineer.php`, `Rita/brain/core/engineer/README.md` (папка `engineer/`
теперь описана своим README — заодно снят долг `layers.php` по `RitaChiefEngineer.php`),
`Rita/kb/99-chief-engineer.sql` (нормы `chief.health`, таблицы `rita_health_rule` и `rita_health_signal`),
`Rita/tests/rita-chief-engineer.test.mjs`.

Проверки: `node --test Rita/tests/rita-chief-engineer.test.mjs` — 8/8; `node --test --test-name-pattern="сквозной круг главного инженера" Rita/tests/rita-port-layout.test.mjs` — 1/1; `php -l Rita/brain/core/engineer/RitaChiefEngineer.php` — чисто; `php Rita/tools/layers.php` — слов в коде 5033/5033, связей вверх 33/33, под наблюдением 0; `php Rita/tools/ports.php --check` — все стыки держат контракты.

Ограничения: снимок `Rita/snapshot/kb.json` устарел (не только из-за меня: параллельные дорожки правят `Rita/kb`)
— пересобирает интегратор (`node Rita/tools/build-kb.mjs --check` красен, как и до задачи). Русские фразы сводки
и советы — строки `rita_health_rule`; в PHP только коды (латиница). Алгедонический сигнал пока читает владелец через
`signals()` — окно/MCP (`cad_eng_*`, f7-3-3) подхватит позже; связь с прошлым прогоном (рост падений) не считается:
мерила живут в одной строке сигнала.

## f8-2-1 — 2026-11-14

Сделано: `RitaGlobalWorkspace` доведён до раздела 1.2 документа 25 — к сцене 7±2 и весу `W(c)` добавлены
рефрактерное затухание (после `stall_ticks` без движения вес умножается на `refractory`), аукцион внимания и
широковещание. Победившая коалиция рассылается подписанным портам из `rita_order conscious.broadcast`; порт,
умеющий `gwBid`, отвечает оператором продвижения и ценой в тактах, порт с `gwAccept` принимает фокус. Выбирается
самый дешёвый готовый оператор в пределах `max_cost`, чужие коалиции и непригодные заявки отбрасываются; каждый
круг ложится в журнал `rita_gw_broadcast`. `RitaHeart` сам собирает честные заявки внутренних модулей (ядро/подцель/
надсмысл/лаборатория/аналогия) и широковещает фокус в живом круге; `RitaConsciousness::v2Status` отдаёт последние
широковещания. Схема дополнена таблицей `rita_gw_broadcast` и нормами `conscious.attention`
(`stall_ticks`, `refractory`) и `conscious.broadcast` (`subscribers`, `max_cost`, `keep_broadcasts`, `no_operator`).

Файлы: `Rita/brain/core/conscious/RitaGlobalWorkspace.php`, `Rita/brain/core/RitaHeart.php`,
`Rita/brain/core/RitaConsciousness.php`, `Rita/kb/99-conscious-v2.sql`, `Rita/tests/rita-conscious-v2.test.mjs`.

Проверки: `node --test Rita/tests/rita-conscious-v2.test.mjs` — 6/6; `php -l` целевых PHP — чисто;
`php Rita/tools/layers.php` — слов 5033/5033, связей 33/33, под наблюдением 0 (красный по чужому README
`Rita/brain/reasoning/proto/*`); `php Rita/tools/ports.php --check` — все стыки держат контракты.

Ограничения: готовые порты пока не объявляют `gwBid`/`gwAccept`, поэтому в аукционе участвуют заявки внутренних
модулей `RitaHeart`, а порты отмечены `listening`; протокол подключения порта — один метод, без правки портов.
`Rita/tests/rita-consciousness.test.mjs` — 9/12: три падения на `database or disk is full` (свободно ~288 МБ),
не связано с кодом задачи.

## f8-2-2 — 2026-11-14

Сделано: `RitaImpasseResolver` доведён до раздела 4 документа 24 — Soar-цикл «тупик → подцель → chunking».
Успешно разрешённая подцель сжимается в рецепт «условие тупика → оператор разрешения → проверочный итог» и
ложится в новую таблицу `rita_learned_recipe` — временную память машины (П-246, не в SQL-ветке). Совпавший рецепт
подтверждается (`confirmations`), на пороге `conscious.recipe.confirm` (3) становится `confirmed`; подтверждённый
рецепт в `raise()` закрывает тот же тупик в один шаг (`reused`, исход `from_recipe`), не открывая подцели. Подпись
рецепта — вид тупика и схема ситуации: разные предметы одной ситуации делят рецепт (обобщение). Повторный тупик
того же предмета снова открывает подцель (раньше после решения она молча оставалась закрытой). Четыре канонических
вида тупика (нет правила, варианты равны, правила спорят, отказ исполнения) плюс `insufficient_evidence`; стратегии
по-прежнему из данных `rita_order subgoal.strategy`. Порог/предел/переиспользование — данные
`rita_order conscious.recipe`; старые рецепты сверх `keep` вытесняются. `RitaConsciousness::v2Status` отдаёт
`recipes`, так что закреплённый опыт виден в статусе.

Файлы: `Rita/brain/core/conscious/RitaImpasseResolver.php`, `Rita/kb/99-conscious-v2.sql`,
`Rita/brain/core/RitaConsciousness.php`, `Rita/tests/rita-conscious-v2.test.mjs`, `Rita/brain/core/conscious/README.md`.

Проверки: `node --test Rita/tests/rita-conscious-v2.test.mjs` — 7/7 (новый тест chunking: рост кандидата до
`confirmed` на третьем совпадении, переиспользование в один шаг, обобщение по схеме, чужой вид тупика не
подхватывает рецепт); `node --test Rita/tests/rita-autonomy-exam.test.mjs` — 3/3; `node --test
Rita/tests/rita-problem.test.mjs` — 5/5; `node --test Rita/tests/rita-audit-core.test.mjs` — 2/2; `php -l`
целевых PHP — чисто; `php Rita/tools/ports.php --check` — стыки держат контракты; `php Rita/tools/layers.php` —
слов 5033/5033, связей 33/33, правок 0 (красный по чужому README `Rita/brain/reasoning/proto/*` — как и до задачи).

Ограничения: `rita_learned_recipe` — временная память машины, в `RitaSync::LAYERS` не выгружается (как и прочие
`99-conscious-v2` таблицы); снимок `kb.json` и копию десктопа пересобирает интегратор. Заявка на норму
`conscious.recipe` — данные этого же файла, чужой `rita_order` не трогал.

## f8-2-3 — 2026-11-14

Сделано: `RitaMetaProject` доведён до раздела 6 документа 24 — два детектора поверх одного круга, названные в
задаче: **болтанка ремонта** (`oscillation`) и **глубина допущений** (`unverified_chain_depth`). Болтанка теперь
ловится не только как «у одного предмета подцели разных видов тупика», но и по журналу решений:
у одной точки решения выбранное значение ходит туда-обратно циклом длины 2…4 (наименьший период, повторённый не
меньше двух раз, при не менее двух разных значениях в периоде). Глубина допущений — цепочка решений, опирающихся
друг на друга адресами `decision:<seq>`, длиннее `chain_depth` звеньев, где хотя бы одно звено несёт допущение
(`assumed`) и ни одно не опирается на твёрдое требование человека (префиксы `human_ground`: `rita-spec`, `spec:`,
`hard:`, `human:`, `rita_spec`); находка ставится на последнем (максимальном) звене. Оба детектора — строки
`rita_project_watch` через общий механизм наблюдения (новые/изменившиеся открываются, исчезнувшие закрываются).
Пороги, окна и префиксы — данные `rita_order meta.project` (новые ключи `osc_window`, `osc_period`, `chain_depth`,
`chain_window`, `human_ground`); в PHP слов не прибавилось. В настоящем пути находки уже подхватываются кругом
`RitaHeart::beat` (коалиции `contradiction`/`self_gap`) — код детектора к реальному входу подключён.

Файлы: `Rita/brain/core/conscious/RitaMetaProject.php`, `Rita/kb/99-conscious-v2.sql`,
`Rita/brain/core/conscious/README.md`, `Rita/tests/rita-conscious-v2.test.mjs`, журналы.

Проверки: `node --test Rita/tests/rita-conscious-v2.test.mjs` — 8/8 (новый тест: цикл `250↔240` даёт
`oscillation` с `period=2` и рядом значений от старого к новому; ровный рост не болтанка; цепочка пяти решений на
допущениях без требования человека даёт `unverified_chain_depth` глубины 5 на последнем звене; та же цепочка с
опорой `rita-spec/1` находкой не считается; выбывшее звено закрывает находку); профильные `rita-mind-calib`,
`rita-decision-authority`, `rita-audit-core` — 11/12 (единственное падение — чужое, речь аналогии f8-1-2);
`php -l RitaMetaProject.php` — чисто; `php Rita/tools/layers.php` — слов 5033/5033 (красный по чужому README
`reasoning/proto/*`); `php Rita/tools/ports.php --check` — стыки держат контракты; `php Rita/tools/decision-audit.php`
— оснований без маркера 0 (0,0 %).

Ограничения: детектор `local_trap` (вырождение Парето: серия мутаций меняет массу меньше чем на 0,5 %) из
документов 24 §6 / 28 §2 в этом модуле не реализован — нет источника истории мутаций кандидатов (таблицы
суперпозиции массу по тактам не ведёт); см. L-f-f8-2-3. `human_ground` — список префиксов адресов, а не проверка
происхождения записи, поэтому «твердость» требования держится на соглашении об имени адреса. Снимок `kb.json` и
копию десктопа пересобирает интегратор (плейбук 18 §2.5).

## f8-2-4 — 2026-11-14

Что сделано: четыре режима пульса `RitaHeart` связаны с настоящим кругом и состоянием сеанса.
`RitaHeart::choosePulse` выбирает `IMMEDIATE` (работа человека — следующая порция сразу), `LAB` (незавершённый план
`rita_lab_plan` или опыт круга — короткая пауза), `CONSOLIDATE` (человек молчит дольше `human_idle`, есть открытые
подцели/находки/сравнения/кандидаты — внутренний рост с шагом 15→30→60 с) и `REST` (работы нет — покой с
удвоением 30→60→120→240→300 с). Режим, пауза, ступень замедления и время касания человеком хранятся в новой таблице
`rita_pulse_state`; пауза пишется в `rita_conscious_session.next_tick`, режим — в результат круга (`pulse`) и в
`RitaConsciousness::status` (`pulse`). Исчерпанное место по-прежнему даёт паузу 300 с. Человеческое касание
(`start`, `command`, `addGoal`, `cancelGoal`, `goalReport`, `dismiss`, `submitComparison`, `weighDecision`)
сбрасывает ступени и удерживает сеанс от ухода в рост. Все числа — `rita_order conscious.pulse`; в PHP только коды
режимов и порядок.

Файлы: `Rita/brain/core/RitaHeart.php`, `Rita/brain/core/RitaConsciousness.php`, `Rita/kb/99-conscious-v2.sql`,
`Rita/tests/rita-conscious-v2.test.mjs`, журналы.

Проверки: `node --test Rita/tests/rita-conscious-v2.test.mjs` — 9/9 (новый тест: `IMMEDIATE` gap 0 и
`next_tick = now`; план лаборатории — `LAB` gap 1; открытая подцель при тишине человека — `CONSOLIDATE` 15→30→60;
пустой покой — `REST` 30→60→120→240→300, `rest_level` 4); `node --test Rita/tests/rita-heart-core.test.mjs` — 7/7;
`node --test Rita/tests/rita-consciousness.test.mjs` — 12/12; `php -l` обоих PHP — чисто.

Ограничения: `LAB` ускоряет удар только по незавершённому плану `rita_lab_plan` и следу круга, отдельного счётчика
запущенных стендов нет. Ступень замедления хранится на сеанс, не на вид работы; при появлении человека сбрасывается.
Снимок `kb.json` пересобирает интегратор.


## f10-1-1 — 2026-11-14

Сделано: контракт `rita-plan/1`, виды шагов `rita_plan_step_kind` и шаблоны планов `rita_plan_template` по виду
задачи (данные), каталог и проверка контракта.

- `RitaThinkPlanCatalog` — читает данные: 11 видов шагов (recall, derive, compute, search, read, ask_model, verify,
  compare, synthesize, ask_human, answer; порт, параллельность, цена, терминальность), 5 шаблонов (question,
  engineering, comparison, design, research) с `needs`, `if`, `optional`, нормы `rita_order` (`plan.replan`,
  `plan.budget`); собирает заготовку `rita-plan/1` из шаблона; проверяет сами данные (виды известны, зависимости
  назад, конец — ответ). Кэш привязан к `tableGen`.
- `RitaThinkPlanContract` — проверка формы плана по контракту: схема, цель, вид задачи, известные виды шагов,
  уникальные id, зависимости без ссылок вперёд, на себя и циклов, ответ последним шагом, бюджет, причины
  перепланирования; нарушения кодами (`step.kind:s1`, `step.cycle:…`, `terminal.last`).
- `RitaThinkPlanGate` — часть цикла `RitaThink` (настоящий вход): `planKinds`, `planTaskKinds`, `planTemplate`,
  `planSkeleton` (сборка + проверка + след `plan.compose@1`), `planCheck`, `planDataCheck`.
- `Rita/contracts/rita-plan.json` — паспорт плана; `Rita/kb/99-think-plan.sql` — таблицы и строки; замок контрактов
  обновлён (`ports.php --lock`).

Файлы: `Rita/kb/99-think-plan.sql`, `Rita/contracts/rita-plan.json`, `Rita/brain/core/think/plan/RitaThinkPlanCatalog.php`,
`Rita/brain/core/think/plan/RitaThinkPlanContract.php`, `Rita/brain/core/think/plan/RitaThinkPlanGate.php`,
`Rita/brain/core/think/plan/README.md`, `Rita/tests/rita-think-plan.test.mjs`; минимально — четыре строки в
`Rita/brain/core/think/RitaThink.php` (require + use) и `Rita/contracts/contracts.lock.json` (замок).

Проверки:
- `node --test Rita/tests/rita-think-plan.test.mjs` — 5/5: 11 видов и их порядок/свойства; состав и зависимости
  пяти шаблонов (research: 9 шагов, `s6` зависит от `s2`,`s3`, `s3.if=s1.gap`, `s5.optional`); данные целостны
  (`ok`, 11/5), `plan.replan` и `plan.budget`; заготовка engineering через `RitaThink::planSkeleton` проходит
  контракт (5 шагов, бюджет 60/20/12, глубина 5); контракт ловит 10 видов нарушений кодами.
- `php -l` трёх PHP плана и `RitaThink.php` — чисто.
- `php Rita/tools/layers.php` — слов 5033/5033, длинных файлов 0; `--file=…` — слой core, связей вверх нет.
  Красный на чужих README (`RitaSearchQueries.php`, `proto/RitaProtoJournal.php`, `proto/RitaProtoReadiness.php`).
- `php Rita/tools/ports.php --lock` (45 контрактов) + `--check` — все стыки держат контракты, дрейфа нет.
- `node --test Rita/tests/rita-planner.test.mjs` — 10/10; `rita-contracts.test.mjs` — 3/3; `rita-audit-core.test.mjs` — 2/2.
- `node Rita/tools/build-kb.mjs --check` — снимок устарел не из-за этой задачи (новые таблицы вне снимка; правки
  соседних дорожек), пересобирает интегратор.

Ограничения: `planSkeleton` — заготовка по шаблону, без сокращения простого вопроса до одного шага и без глубины по
сложности/цене ошибки (f10-1-2); исполнение (граф, параллельность, бюджет, перепланирование) — f10-1-3; живой след
человеку и блок `thought` — f10-1-4. Контракт `rita-plan` пока не привязан к порту (модуль вызывается из `RitaThink`);
потребитель появится вместе с исполнителем плана.

## f10-1-2 — 2026-11-14

Построитель плана `rita-plan/1` из вида задачи и найденных пробелов разбора (`RitaThinkPlanBuild`, f10-1-2): условные
шаги шаблона включаются по кодам пробелов (`if` = `s1.gap`, `s3.found`), необязательные (`ask_model`) — по глубине,
а если шаблон условий не несёт (вопрос, инженерный расчёт, сравнение, проектирование), план расширяется шагами из
данных `rita_plan_gap` (пробел `gap` → search/read/verify) — недостающие виды добавляются перед ответом и связываются
цепочкой, уже имеющиеся не дублируются. Глубина — по сложности задачи и цене ошибки (числа `rita_order` `plan.depth`,
`low.low`…`high.high`, порог `optional_min`, `default`); простой вопрос (вид из `simple_kinds`, малая глубина,
пробелов нет) свёртывается в один шаг `answer`. Настоящий вход — `RitaThink::planBuild` (трейт шлюза плана), план
проверяется контрактом; в след идёт `plan.build@1` латинскими кодами. Русских слов в PHP нет: слова шагов и нормы —
данные.

Файлы: `Rita/brain/core/think/plan/RitaThinkPlanBuild.php` (новый), `Rita/brain/core/think/plan/RitaThinkPlanCatalog.php`
(+ `depthFor`, `optionalMin`, `simpleKinds`, `gapSteps`, `rita_plan_gap` в кэше), `Rita/brain/core/think/plan/RitaThinkPlanGate.php`
(`planBuild`), `Rita/brain/core/think/plan/README.md`, `Rita/kb/99-think-plan.sql` (+ `rita_plan_gap`, `plan.depth`),
`Rita/tests/rita-think-plan.test.mjs`; минимально — две строки в `Rita/brain/reasoning/README.md` (прото-файлы
`RitaProtoJournal`, `RitaProtoReadiness` не названы — `layers.php` красный до правки).

Проверки:
- `node --test Rita/tests/rita-think-plan.test.mjs` — 11/11: глубина из данных `[low.low=1, high.high=5, optional_min=4]`;
  простой вопрос — 1 шаг `answer` без нужд, средний вопрос — `[recall, answer]`; пробел `s1.gap` у вопроса расширяет
  план до `[recall, search, read, verify, answer]` (`expanded=3`, цепочка `needs`); у инженерного — до
  `[recall, derive, compute, verify, search, read, answer]` без дубля `verify`; исследование: `ask_model` только при
  высокой глубине, `s1.gap` включает `search` и не включает `read` (`s3.found` нет); все построенные планы проходят
  контракт.
- `php -l` трёх PHP плана — чисто.
- `php Rita/tools/layers.php` — слов 5033/5033, длинных файлов 0, связей вверх 0 (✓, после строк README прото).
- `node --test Rita/tests/rita-thinking-roles.test.mjs` — 5/5 падений (порядок фразы в ответе «как повесить полку»),
  как и до задачи: речевые формы правит параллельная дорожка a (`99-speech-plan.sql`), к плану не относится.

Ограничения: бок `build` (`complexity`, `error_cost`, `depth_target`, `gaps`, `optional`, `expanded`, `simple`) лежит
в плане сверх полей контракта `rita-plan/1` — для исполнителя f10-1-3 и живого следа f10-1-4; при жёсткой привязке к
схеме вынести отдельно. Условие `s3.found` включается кодом пробела, но кто его выставляет — исполнитель f10-1-3
(см. D-f-f10-1-1). Расширение перед ответом связывает шаги линейно; выбор параллельных ветвей — f10-1-3.

## f10-1-3 — 2026-11-14

Исполнитель плана `rita-plan/1` (f10-1-3). Новый `RitaThinkPlanRun::run(plan, runner, opts)`: план — граф
зависимостей `needs`; готовые независимые шаги собираются в волну, внутри волны подряд идут только виды с
`parallel_ok` (`ask_human`, `answer` — один). Бюджет времени, запросов и шагов (`plan.budget` или `opts`; `<= 0` —
без предела) останавливает прогон: остаток помечается `skipped` с причиной `budget`, флаги в `budget.exhausted`.
Условия `if` (коды вида `s1.gap`) разрешаются исходами шагов: шаг даёт коды `<id>.gap` (пробел), `<id>.found`
(находка), `<id>.conflict` (спор), `<id>.fail` (неудача); производитель кончился, кода нет — шаг пропускается
(`cond`), производитель идёт — ждём. Перепланирование `plan.replan`: исход с кодом `gap`/`conflict`/`fail` включает
шаги расширения `rita_plan_gap` (недостающие виды), они вставляются перед терминальным шагом и связываются цепочкой
от виновника; терминал получает их в `needs`. Каждый исход перепланируется не больше раза, общий предел — данные
`plan.run` `max_replans`/`max_waves`. Провал шага считается «решённым» для зависимых — план доходит до ответа, а
честность видна в статусе шага. Терминал сам не перепланируется (иначе цикл зависимостей). Настоящий вход —
`RitaThink::planRun` (трейт шлюза плана): без своего `runner` шаг идёт в порт из `uses` через `RitaPorts`, а
неизвестный порт честно отвечает кодом `no.port` (порты Ф10-L2/L3 ещё не все зарегистрированы). Русских слов в PHP
нет: слова шагов и нормы — данные; исходы — латинские коды. В след мысли идёт `plan.run@1`.

Файлы: `Rita/brain/core/think/plan/RitaThinkPlanRun.php` (новый), `Rita/brain/core/think/plan/RitaThinkPlanGate.php`
(`planRun`, `planStepRunner`, `planTrace`), `Rita/brain/core/think/plan/RitaThinkPlanCatalog.php` (`runLimits`),
`Rita/brain/core/think/plan/README.md`, `Rita/kb/99-think-plan.sql` (расширение `fail` в `rita_plan_gap`, нормы
`plan.run`), `Rita/tests/rita-think-plan.test.mjs` (+8 тестов исполнителя).

Проверки:
- `node --test Rita/tests/rita-think-plan.test.mjs` — 19/19: линейный инженерный план — 5 волн, `executed=5`,
  бюджет `5/5/5`; независимые `p1,p2,p3` — одна волна, `parallel_max=3`; бюджет шагов `1` → `s2` `skipped`/`budget`,
  ок `false`; пробел `s1` у вопроса → перепланирование `search/read/verify` перед ответом, `conditions=['s1.gap']`;
  спор → `compare/verify`; неудача → `ask_model/verify`, терминал всё равно `done`; условие `a.gap` не выполнено →
  `b`/`c` пропущены, выполнено → `b`/`c`/`d` идут; ошибка исполнителя → `runner.error`, плохой план →
  `plan.contract_invalid`; след `plan.run@1` с `replans=1`.
- `php -l` `RitaThinkPlanRun.php`, `RitaThinkPlanGate.php`, `RitaThinkPlanCatalog.php` — чисто.
- `php Rita/tools/layers.php` — ✓ слов в коде 5033/5033 (не выросло), длинных файлов 0, связей вверх 33 (база).
- `php Rita/tools/ports.php --check` — все стыки держат контракты, дрейфа нет.
- `node --test Rita/tests/rita-planner.test.mjs Rita/tests/rita-contracts.test.mjs Rita/tests/rita-audit-core.test.mjs`
  — 15/15.
- `node --test Rita/tests/rita-brain.test.mjs` — 25/36 (11 падений мира/речи/обучения/игр от незакоммиченных правок
  параллельных дорожек, как и до задачи; записал в LIMITS L-f10-1-3).

Ограничения: волна в PHP идёт одним проходом (независимость шагов — за вызывающим); большинства портов Ф10-L2/L3
(`know`, `answer`, `research.read/verify/compare/synthesize`, `model_proposal`, `ask_human`) в `RitaPorts::MAP` ещё
нет — по умолчанию шаг честно отвечает `no.port`; перепланирование по сигналу не срабатывает, если такой сигнал уже
несёт условный шаблон (см. D-f-f10-1-3); живой след человеку и блок `thought` — f10-1-4.

## f10-1-4 — 2026-11-14

Живой след хода мысли для человека и свёрнутый блок `thought` в ответе (f10-1-4). Новый `RitaThinkPlanTrace` переводит
план `rita-plan/1` и результат прогона `RitaThinkPlanRun` в человеческие фразы: вид шага × исход → фраза из данных
`rita_plan_say` (пробел, находка, спор, неудача, пропуск, бюджет, начало), вступление/разделитель/предел показа/
заголовок/запасная цель — `rita_order` `plan.trace`. Модуль даёт: `trace` (шаги с фразой по исходу; без прогона — план
как задуман), `thought` (свёрнутый блок `answer.thought`: шаги — фразы следа, `collapsed`, заголовок), `text` (одна
строка следа для голоса) и `stream` — живой поток: план исполняется, на каждый шаг `emit` шлёт событие `step.start` и
`step.done` с фразой исхода; форма события — для `/rita` и МИР 4D. Причины пропуска (`budget`/`cond`/`blocked`) лежат в
журнале прогона и подмешиваются в след. Настоящий вход — `RitaThink::planStream`/`planThought`/`planTraceLive` (трейт
шлюза плана); след мысли — `plan.stream@1`/`plan.thought@1`/`plan.trace@1` латинскими кодами. В шлюзе «пробел знаний»
(`RitaThinkSeek::seekPlanTrace`, минимальная правка чужого файла) блок `answer.thought` заменяется построенным по плану,
а развёрнутый след уходит полями `answer.trace` и `lastSeek.trace` — так ход мысли видит человек в ответе. Русских слов
в PHP нет: все они — строки данных.

Файлы: `Rita/brain/core/think/plan/RitaThinkPlanTrace.php` (новый), `Rita/brain/core/think/plan/RitaThinkPlanGate.php`
(`planStream`, `planThought`, `planTraceLive`, `planTracer`), `Rita/brain/core/think/plan/README.md`, `Rita/kb/99-think-plan.sql`
(`rita_plan_say`, строки `plan.trace`, `plan.trace` в `DELETE`), `Rita/tests/rita-think-plan.test.mjs` (+7 тестов и
исправлен устаревший тест); минимально — `Rita/brain/core/think/mind/RitaThinkSeek.php` (`seekPlanTrace` + поле `trace`
в `lastSeek`).

Проверки:
- `node --test Rita/tests/rita-think-plan.test.mjs` — 26/26: фразы из данных (`search` начало, общий `gap`, `done`,
  `budget`, `replan`); след плана без прогона (5 шагов `[s1,search,read,verify,s2]`, исходы `start`, фразы начала);
  блок `thought` (`collapsed`, заголовок, 5 фраз, развёрнутый `trace`); строка голоса (вступление с целью, разделитель);
  живой поток (`events = executed×2`, `step.start`/`step.done`, фразы исхода); исходы `gap`/`fail`/`budget` во фразе;
  следы `plan.stream@1`/`plan.thought@1`/`plan.trace@1`. Устаревший тест `rdata.default.ok === false` исправлен: порт
  `answer` зарегистрирован соседней дорожкой (HEAD `e09992207`, b/f10-2-4), поэтому честность `no.port` проверяется на
  неизвестном порту `know`.
- `node --test Rita/tests/rita-research-answer.test.mjs` — 5/5 (шлюз f10-4-3 проходит полный цикл `think`, интеграция
  `seekPlanTrace` не ломает ответ).
- `php -l` `RitaThinkPlanTrace.php`, `RitaThinkPlanGate.php`, `RitaThinkSeek.php` — чисто.
- `php Rita/tools/layers.php` — ✓ слова 5033/5033 (не выросло), длинных файлов 0, связей вверх 33 (база).
- `php Rita/tools/ports.php --check` — все стыки держат контракты, дрейфа нет.
- `node --test Rita/tests/rita-planner.test.mjs Rita/tests/rita-contracts.test.mjs Rita/tests/rita-audit-core.test.mjs`
  — 15/15.

Ограничения: в шлюзе «пробел знаний» план не исполняется — блок `thought` показывает шаги как задуманы (фразы начала);
живой поток с исходами — `RitaThink::planStream` со своим `runner`, когда порты Ф10-L2/L3 (`know`, `research.read/verify/
compare/synthesize`, `model_proposal`) зарегистрированы. Порядок исполнения волн — на вызывающем (PHP идёт волной одним
проходом). Снимок `kb.json` (новая таблица `rita_plan_say`) пересобирает интегратор. `rita-thinking-roles` — 5/5
падений (порядок фразы в ответе «как повесить полку»), как и до задачи: правит параллельная дорожка a, к плану не
относится.
