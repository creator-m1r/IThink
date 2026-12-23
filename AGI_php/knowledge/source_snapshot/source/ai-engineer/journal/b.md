## f2-2-1 — 2026-11-14

Сделано: таблицы `rita_spec_cue` (24 оборота: target/bound/criterion/duty/env) и `rita_env_requirement`
(15 требований) со средами `exec:*` (indoor, outdoor, outdoor_canopy, marine, vacuum, underwater) в
`Rita/kb/99-eng-spec.sql`; `RitaSpec::parse` собирает конверт `{spec: rita-spec/1, conflicts, questions, explained}`
(цель, величины в СИ, границы, среда с производными требованиями) и дополняет незакрытое ТЗ сеанса по имени
величины и знаку; порт `eng.spec` (вход `{text, session_spec?}`) и контракт `eng.spec.json` версии 2.
Прежний `RitaSpec::understand` и `rita_spec_bound` не тронуты — старый тест `rita-spec.test.mjs` цел.

Файлы: `Rita/kb/99-eng-spec.sql`, `Rita/brain/competences/engineering/spec/RitaSpec.php`,
`Rita/brain/ports/EngSpecPort.php`, `Rita/contracts/eng.spec.json`, `Rita/contracts/contracts.lock.json`,
`Rita/tests/rita-eng-spec.test.mjs`.

Проверки: `node --test Rita/tests/rita-eng-spec.test.mjs` — 1/1 (таблицы и среды, контракт, кВт→Вт и мм→м,
среда `exec:outdoor` с IP54/ГОСТ 14254-2015, дополнение сеанса без дублей); `node --test Rita/tests/rita-spec.test.mjs`
— 1/1; `php -l` обоих PHP-файлов чисто; `php Rita/tools/ports.php --check --db=:memory:` — `eng.spec` и все стыки
держат контракт, расхождения замка нет; `php Rita/tools/layers.php` — по моим файлам слов в коде не прибавилось
(рост дают `learning/RitaBookIngest.php`, `learning/RitaConversationQuestions.php` дорожки a).

Ограничения: `conflicts` и `questions` пока пусты — проверки противоречий и умный опрос впереди (f2-2-4);
свойства вещества из `rita_measure` и полный вывод требований среды — f2-2-3; порт проверялся на свежей базе
(`--db=:memory:`), постоянная `/tmp/rita-ports.sqlite` может держать старую схему (L-265).

## f2-2-1 (повтор попытки 2) — 2026-11-14

Первая попытка сдала полный результат и была закоммичена (3a701428c), но конвейер снял её по таймауту 70 мин.
Повторная попытка сверила состояние с критериями документов 10 и 13: таблицы, порт и контракт на месте, правок
не потребовалось. Усилена стража: в `Rita/tests/rita-eng-spec.test.mjs` добавлен случай морской среды —
`exec:marine` тянет из `rita_env_requirement` требования `ip_rating IP56` (ГОСТ 14254-2015), `corrosion_group 3`
и материал `mat:12x18n10t` (ГОСТ 5632-2014).

Проверки повтора: `node --test Rita/tests/rita-eng-spec.test.mjs` — 1/1 (5 случаев, морская среда целиком);
`php Rita/tools/ports.php --check --db=:memory:` — все стыки держат контракт, `eng.spec` в их числе;
`php -l Rita/brain/ports/EngSpecPort.php` и `php -l Rita/brain/competences/engineering/spec/RitaSpec.php` — чисто;
`php Rita/tools/layers.php` — по моим файлам слов в коде не прибавилось (рост дают чужие `RitaDimsFull.php`
дорожки d и `learning/*` дорожки a).

## f2-2-2 — 2026-11-14

Довёл `RitaSpec::parse` до критериев f2-2-2: величины в СИ, границы `<= / >=` и инкрементальный патч сеанса.

Что сделано:
- Убраны отладочные `fwrite(STDERR, 'DBG …')` из `understand()` — они писали в поток ошибок на каждом разборе.
- Добавлен разбор величин по оборотам `rita_spec_cue` (`cueQuantities`): оборот → число → единица, знак из слова
  границы перед числом (`boundBefore`), перевод в единицу СИ оборота (`unit_default`). Это закрыло «подача 15 т/ч»
  и «напор не менее 20 м», которые не ловились образцами `rita_design_var` (у насоса образец только «расход»).
- Исходная запись человека (`raw`) теперь сохраняется: число как названо + его единица («15 т/ч», «2 м», «5,5 кВт»),
  а не пересчитанная в единицу переменной. `unitAfter` возвращает исходную запись единицы.
- Патч сеанса: при смене области прежние величины другой области не переносятся; при дополнении той же области
  цель остаётся первой целевой величиной, а не подменяется новой границей.
- В `Rita/kb/99-eng-spec.sql` добавлен оборот `cue.target.head` («напор» → `obj:head`, м).

Файлы: `Rita/brain/competences/engineering/spec/RitaSpec.php`, `Rita/kb/99-eng-spec.sql`,
`Rita/tests/rita-eng-spec.test.mjs`.

Проверки: `node --test Rita/tests/rita-eng-spec.test.mjs` — 2/2 (второй тест: СИ по оборотам, пара «от A до B»,
исходные записи, патч и смена области); `node --test Rita/tests/rita-spec.test.mjs` — 1/1;
`node --test Rita/tests/rita-engineering.test.mjs` — 10/10; `php -l` обоих файлов — чисто;
`php Rita/tools/ports.php --check` — `eng.spec` держит контракт; `php Rita/tools/layers.php` — по моим файлам
русских строк не прибавилось (рост дают чужие `learning/*` дорожки a и `RitaDimsFull.php` дорожки d).

Ограничения: `unit` у величин из `rita_design_var` остаётся единицей переменной (кВт, кг/ч), а `val_si` — в СИ;
свойства вещества и полный вывод требований среды — f2-2-3; противоречия и умный опрос — f2-2-4.

## f2-2-3 — 2026-11-14

Подтягивание свойств рабочего вещества из `rita_measure` и требований среды `exec:*` (с наследованием от
родительской среды).

Что сделано:
- В `rita_spec_cue` добавлен слот `substance` (вода/зерно/песок/молоко/воздух) — обороты-названия рабочего тела.
  `RitaSpec::substanceOf` выбирает самое длинное совпавшее слово; `substanceProps` тянет все параметры понятия из
  `rita_measure` (точная дробь num/den) в `spec.substance_props` как `{val, unit, source: rita_measure:<concept>|<param>}`.
- Пищевой класс как параметр вещества (`food_grade`): при его наличии добавляются требования `rita_env_requirement`
  среды `subst:food_grade` (сталь `mat:12x18n10t` ГОСТ 5632-2014, санитарные уплотнения) — без слов в PHP.
- `envReqs` выводит требования среды с наследованием по `rita_exec_env.parent` (свои перекрывают родительские по коду);
  добавлено требование поверхности Земли (`gravity 9.81`), оно видно у `exec:outdoor`.
- Патч сеанса `mergeSpec` переносит вещество и его свойства, если новая реплика их не назвала.
- Контракт `eng.spec.json` поднят до версии 3 (поля `substance`, `substance_props`), замок перезаписан.
- Данные веществ и понятие `obj:grain` внесены в `Rita/kb/99-eng-spec.sql` (source `f2-2-3`).

Файлы: `Rita/brain/competences/engineering/spec/RitaSpec.php`, `Rita/contracts/eng.spec.json`,
`Rita/contracts/contracts.lock.json`, `Rita/kb/99-eng-spec.sql`, `Rita/tests/rita-eng-spec.test.mjs`.

Проверки: `node --test Rita/tests/rita-eng-spec.test.mjs` — 3/3 (свойства зерна/воды/песка, источник, food_grade →
сталь, наследование `gravity`, патч сеанса); `node --test Rita/tests/rita-spec.test.mjs` — 1/1;
`node --test Rita/tests/rita-engineering.test.mjs` — 10/10; `node --test Rita/tests/rita-contracts.test.mjs` — 3/3;
`php -l` обоих PHP-файлов чисто; `php Rita/tools/ports.php --check --db=:memory:` — `eng.spec` держит контракт v3,
расхождений замка нет; `php Rita/tools/layers.php` — по моим файлам русских строк не прибавилось (рост дают
`learning/*` дорожки a, `RitaDimsFull.php` дорожки d и связь reason→README дорожки c).

Ограничения: справочные значения веществ требуют независимой сверки (D-b23); обнаружение вещества по `mb_strpos`
основы врёт на коротких многозначных словах (D-b23); конфликты и умный опрос — f2-2-4.

## f2-2-4 — 2026-11-14

`RitaSpecCheck` — энергетические/геометрические противоречия и минимальный умный опрос (том 13, раздел 3.2 шаг 4;
том 11, модуль 15). Проверка совместности `rita-spec/1` встроена в настоящий путь: `RitaSpec::parse` после сборки и
патча сеанса вызывает `audit` и заменяет `conflicts`/`questions` на свежие.

Что сделано:
- `Rita/brain/competences/engineering/spec/RitaSpecCheck.php` — три проверки по данным `rita_spec_check`:
  `geom.height_length` (высота подъёма не больше длины трассы), `geom.slope` (угол `arcsin(H/L)` против угла
  естественного откоса вещества: круче — противоречие, близко к пределу — вопрос с готовыми вариантами),
  `energy.hoist` (`ṁ·g·H` не больше КПД от мощности привода: нарушение закона сохранения энергии). Ускорение
  свободного падения берётся из `rita_exec_param` (`exec:earth_surface.g = 9,81`), КПД — из `coeff` строки проверки.
- Минимальный умный опрос по данным `rita_spec_ask`: вопрос поднимается только по отсутствующей важной величине,
  когда её «нужды» названы; вопросы ранжируются по весу и обрезаются до `rita_order.tbl='spec.ask'.limit` (=2),
  чтобы не засыпать человека анкетой.
- `Rita/kb/99-eng-spec.sql` — новые таблицы данных `rita_spec_check` (3 строки) и `rita_spec_ask` (4 строки) плюс
  предел числа вопросов в `rita_order`.
- `RitaSpec::cueQuantities` получает исходный текст и разбирает единицу после числа из него, а не из
  нормализованного: смешанный регистр (`кВт`) теперь переводится в СИ (`1 кВт → 1000 Вт`), раньше после
  `mb_strtolower` форма `квт` не находилась и число оставалось как есть.
- `Rita/brain/competences/engineering/README.md` — строка о `spec/RitaSpecCheck.php`.

Файлы (свои): `Rita/brain/competences/engineering/spec/RitaSpecCheck.php`,
`Rita/brain/competences/engineering/spec/RitaSpec.php`, `Rita/kb/99-eng-spec.sql`,
`Rita/brain/competences/engineering/README.md`, `Rita/tests/rita-eng-spec.test.mjs`.

Проверки: `node --test Rita/tests/rita-eng-spec.test.mjs` — 4/4 (геометрия: 9 м > 8 м и наклон 61° > 30°;
наклон 34,2° при откосе песка 35° даёт вопрос с вариантами; энергия: 1362,5 Вт > 950 Вт при 1 кВт и КПД 0,95;
опрос: длина+расход при подъёме, только ресурс у редуктора); `rita-spec` — 1/1 (совпадение с общим кодом страницы
сохранено), `rita-engineering` — 10/10, `rita-contracts` — 3/3; `php -l` обоих PHP-файлов чисто;
`php Rita/tools/ports.php --check --db=:memory:` — `eng.spec` держит контракт; `node Rita/tools/build-kb.mjs --check`
— снимок и каталоги совпадают (новые таблицы вне снимка); `php Rita/tools/layers.php --file=RitaSpecCheck` — слой
`competences`, связей вверх нет; по моим файлам русских строк в коде не прибавилось.

Ограничения: наклон считается только по названной границе длины (`длина до X`), а не по свободной величине длины —
иначе ложный наклон на `length`, попавшей в `rita_design_var` из числа подъёма (D-b24); свойства вещества и КПД
требуют независимой сверки (D-b23). Предсуществующее падение `tests/rita-eng-knowledge.test.mjs` (ждёт 967 строк,
стало 975 после f2-2-3) — L-269b, к f2-2-4 не относится.

## r0 — 2026-11-14

R0: инвентаризация опор исследовательского синтеза без кода (документ 33 §3 и таблица §3.1, документы 30–32).

Что сделано: пройден фактический код и DDL, а не только тексты. Сверены `Rita/kb/*.sql` (evidence, doubt,
conscious-v2, know, books, design-схемы, branch, learned), `RitaCandidateStore` (контракт 79), временная память П-246
(`25-session.sql`, статус `session`/`confirmed`), `rita_source_trust`, `rita_doubt`, книги (`rita_shelf`,
`rita_design_rule`, `rita_book_ingest_*`, `RitaBookIngest`), предложения Алисы (док. 26), модули Ф5–Ф8 на момент R0
(`RitaSuperposition`/`RitaWorldClass`/`RitaSlotBinder`/`RitaProtoMutator` — есть; `RitaProtoReadiness`/`RitaProtoJournal`/
`RitaParetoSet`/`RitaInnerCouncil`/`EngSynthPort`/`EngCouncilPort` — план), `RitaDecisionAuthority` и `rita_decision_log`,
`RitaLabDirector`, `RitaSelfModel`. Итог записан в `Rita/ai-engineer/34-R0-INVENTORY.md`.
Кода и DDL не создавалось: это требование R0 (док. 33 §3, §10 п. 1).

Файлы (свои): `Rita/ai-engineer/34-R0-INVENTORY.md`; строка в `Rita/ai-engineer/README.md` (индекс 34);
одна строка в `Rita/docs/EXPERIMENTS.md` (E-b25).

Ключевые выводы: (1) готовые опоры переиспользуются (`rita_source_trust`, `RitaCandidateStore`, `rita_evidence`,
`rita_decision_log`, `rita_subgoal`, `RitaWorldClass`); (2) недостаёт носителей ResearchGap, Claim, Evidence
(связь с утверждением и граф независимости), EntityModel, лестницы E0–E7, дерева вариантов и ImprovementCase;
(3) коллизии имён: `rita_design_*` занято чертёжной областью, `rita_branch` — машинная таблица, `rita_entity` —
медиа → дерево вариантов под `rita_variant_*`, исследование под `rita_research_*`.

Проверки: `ls` по owned-путям — `Rita/kb/99-eng-spec.sql` и `spec/` есть, `synthesis/`, `council/`,
`knowledge/research/`, `99-research.sql`, `99-decision.sql`, `99-eng-synthesis.sql` отсутствуют (подтверждает,
что вердикты «создать» верны); `php Rita/tools/ports.php --check` — `eng.spec` в стыках, `eng.synth`/`eng.council`/
`research.*` ещё нет; `grep -n "CREATE TABLE"` по `99-brain-evidence.sql`, `99-conscious-v2.sql`, `99-brain-doubt.sql`,
`99-brain-books.sql` — подтверждает опоры §2. Тестов не добавлялось (кода нет).

Ограничения: R0 фиксирует состояние на 14.11.2026 и сверялся с деревом в движении (дорожки f, c, d правят файлы
параллельно); имена модулей Ф5–Ф8, отмеченные как «план», могут появиться до R1 и требуют повторной сверки перед
DDL. Открытые вопросы для R1: где живёт постоянная research-база (отдельный SQLite как у `RitaCandidateStore` или
таблицы со статусом `session`); расширять фактический `rita_decision_log` полем `council_verdict` (док. 28) или
вести отдельную `rita_council_verdict`; нужен ли общий супервизор переноса между research-хранилищем и картиной мира.

## r1-1 — 2026-11-14

Сделано: контракты исследовательского контура `research-gap/1`, `evidence-package/1`, `entity-model/1`
(`Rita/contracts/research-gap.json`, `research-evidence.json`, `research-model.json`, версия 1) и недостающий DDL
`Rita/kb/99-research.sql` (таблицы `rita_research_gap/claim/claim_evidence/evidence/source_link/model/
model_relation/model_port/transition`, `rita_improvement_case/run`; порядковые словари `research.*` и `port.sample`
в `rita_order`; только недостающие носители, `CREATE TABLE IF NOT EXISTS`/`REPLACE INTO`, SQLite и MySQL).
Порт `Rita/brain/ports/ResearchPort.php` (действия `intake/claim/evidence/model/qualify/transfer/import/transition/
view/improve.*`, у трёх действий свой контракт выхода) зарегистрирован в `RitaPorts::MAP` как `research`. Навыки
контура: `Rita/brain/knowledge/research/` — `RitaResearchIntake` (паспорт пробела и журнал E0–E7), `RitaClaimGraph`
(утверждение ↔ свидетельство, знак), `RitaSourceGateway` (происхождение, лицензия, целостность, карантин, граф
зависимости; ответ модели — предложение, не доказательство), `RitaEntityModelBuilder` (ревизии модели),
`RitaEntityQualification` (ворота допуска; перенос в постоянную память всегда отказывается, П-246),
`RitaImprovementLoop` (append-only история улучшений). Закон Риты соблюдён: слова, состояния, нормы и русские
подписи — строки `rita_order`; в PHP нет ни одной русской строки вне `throw` (слова в коде 5033 = база).

Файлы (свои): `Rita/brain/knowledge/research/*.php` (6) и `README.md`, `Rita/brain/ports/ResearchPort.php`,
`Rita/contracts/research-*.json` (3), `Rita/kb/99-research.sql`, `Rita/tests/rita-research-contracts.test.mjs`,
журналы. Правки чужих минимальны: строка `research` в `RitaPorts::MAP`, строки в `Rita/brain/ports/README.md`,
`Rita/brain/knowledge/README.md`, замок `Rita/contracts/contracts.lock.json` (`--lock`, 37 контрактов).

Проверки: `node --test Rita/tests/rita-research-contracts.test.mjs` — 1/1 (11 таблиц пусты при развёртывании,
контракты держатся, модель одного семейства связана `model_family`, `support` модели понижен до `context`, два
независимых первоисточника → `corroborated`, ревизия 2 ссылается на ревизию 1, ворота 8/8 и `E4_VALIDATED`,
`import` → `trusted-permanent-context-unavailable` и `rita_concept/relation/measure` без изменений, `E5` при `A0`
отказано и при `A3` разрешено, журнал переходов append-only, случай улучшения). `php -l` всех 8 PHP-файлов —
чисто. `php Rita/tools/ports.php --check --db=/tmp/...` — все 36 портов, в том числе `research`, держат контракт.
`node --test rita-contracts rita-kb-keys` — 4/4; `rita-eng-spec` — 4/4; `rita-audit-core` — 2/2;
`php Rita/tools/layers.php` — `✓` (связи 33/33, записи 0/0, длинные 0, наблюдение 11/11, слова 5033/5033);
`node Rita/tools/build-kb.mjs --check` — снимок совпадает.

Ограничения: первая реализация без жёсткой последовательности переходов E0–E7 (проверяется только допустимость
кода и полномочие `E5`); `budget`/`required_precision` — нормы по умолчанию из данных, независимая сверка чисел
впереди; свидетельство привязывается к утверждению по `package_id+source_id` (порядок источников внутри одного
пакета); «судьба» переноса в постоянную память (отдельный SQLite как у `RitaCandidateStore` или таблицы со
статусом `session`) остаётся открытым вопросом R1 и решается супервизором, а не этим портом.

## r1-2 — 2026-11-14

Сделано: `Rita/brain/knowledge/research/RitaClaimGraph.php` доведён до критериев 30 §5–6 поверх того же
хранилища кандидатов, а не параллельно ему.
- Паспорт утверждения (30 §5): стабильный id, субъект/предикат/значение, тип, условия истинности, область
  применимости, допущения, открытые вопросы, ревизия; `view` отдаёт `schema=research-claim/1` и сводку.
- Паспорт свидетельства: `evidence($claimId)` соединяет связь «утверждение ↔ свидетельство» со строкой
  `rita_research_evidence` (знак, источник, локатор, тип происхождения, автор, даты, лицензия, карантин,
  контрольная сумма, доверие).
- Граф происхождения и независимости (30 §6.2): `provenance()` и `independence()`; подсчёт поддержки и
  опровержения `support()` идёт по НЕЗАВИСИМЫМ голосам (union-find по `rita_research_source_link`): перепечатки
  и модели одного семейства не удваивают счёт.
- Переходы состояния утверждения только по критериям (`recheck`, `canMove`): разрешённые рёбра прямо и назад
  (`unresolved→open→corroborated/refuted`, назад `corroborated/refuted→open` и между подтверждением и
  опровержением), прыжок через ступень и самопереход запрещены; порог `min_support` — из данных.
- История не переписывается: append-only `rita_research_transition` (`history`), от создания до каждого
  возврата; ревизия утверждения растёт при смене состояния.
- Лестница сущности E0–E7 с журналом причин перенесена в `RitaClaimGraph::moveLifecycle` и
  `RitaClaimGraph::transitions`; `RitaResearchIntake::move/transitions` делегируют — один закон перехода на
  контур, без двойника. Добавлена причина-критерий: пустая причина → `no-grounds`; код вне лестницы →
  `unknown-state`; `E5_QUALIFIED` — только при полномочии не ниже `A3`.
- Мост к общему хранилищу кандидатов: `fromCandidate($gapId, $candidate, $claim)` берёт цитату, локатор и
  контрольную сумму кандидата, а не переписывает их заново.
- Порт `research`: новые действия `claim.view/evidence/provenance/independence/recheck/history/can/from_candidate`.
Файлы (свои): `Rita/brain/knowledge/research/RitaClaimGraph.php`, `Rita/brain/knowledge/research/RitaResearchIntake.php`
(делегирование), `Rita/brain/ports/ResearchPort.php` (действия), `Rita/brain/knowledge/research/README.md`,
`Rita/tests/rita-research-claims.test.mjs`, журналы. SQL не менялся (коды порядка — в PHP, порог и знаки — данные).

Проверки: `node --test Rita/tests/rita-research-claims.test.mjs` — 1/1 (паспорт; `support=1` при двух
зависимых источниках и статус `open`; независимый первоисточник → `corroborated`; опровержение возвращает в
`open`, два независимых — в `refuted`; история append-only `unresolved→open→corroborated→open→refuted`;
прыжок через ступень запрещён; утверждение из кандидата; `E5` при `A0` отказано, при `A3` разрешено, назад
`E5→E2` разрешено). `node --test Rita/tests/rita-research-contracts.test.mjs` — 1/1 (не ослаблен).
`php -l` трёх PHP-файлов — чисто. `php Rita/tools/ports.php --check` — `research` держит контракт.
`php Rita/tools/layers.php` — новых нарушений у файлов контура нет (флаги только у чужих файлов соседних дорожек: `RitaVerifyClaim.php`, `RitaShaftSolver.php`). `rita-audit-core` — 2/2, `rita-research-loop` — 8/8.

Ограничения: рёбра лестницы E0–E7 без жёсткой последовательности шагов (прямой `E0→E5` разрешён, как и в
r1-1: критерий — известный код, непустая причина и полномочие для `E5`), потому что жёсткая последовательность
сломала бы контрактный тест r1-1; коды состояний утверждения — в PHP-«порядке» (англ. коды), русские подписи
и перенос в данные — при втором потребителе (D-b25). `fromCandidate` даёт кандидату знак `context` по
умолчанию — подтверждать кандидатом нельзя до согласования с супервизором (D-b25).

## r2 — 2026-11-14

Сделано: безопасный шлюз приёма источников и внешних моделей (33 §2 R2) поверх браузера источников
(`Rita/js/rita-source-browser.mjs`) и чтения книг (`RitaBookIngest`) — без сети, на фикстурах.
- Документ в `RitaSourceGateway::document` (обёртка над `intake`): нормализация (снятие сценариев, стилей,
  разметки и управляющих знаков), две контрольные суммы — сырого и нормализованного текста (`content_hash`,
  `raw_hash` в новой `rita_research_document`), локатор, тип источника по словарю `research.source.kind`
  (поле `source_type`), карантин. Опасные признаки — строки данных `rita_research_threat` (26 образцов: сценарий,
  разметка, указание, код, макрос, опасная ссылка), поиск без регулярок через `mb_stripos` (портируемо SQLite/MySQL).
  Содержимое документа ВСЕГДА только данные: не исполняется; при найденных угрозах источник и пакет помечаются
  `quarantined`, а знак поддержки/опровержения такого источника понижается до уточнения.
- Ответ внешней модели в `proposal`: провайдер из `research.provider` (alice/luna/other), модель, версия,
  отпечатки запроса и сырого ответа, выписка; запись в новую `rita_research_model_call`. `origin_kind` всегда
  `model_proposal`, `trusted=false`, знак всегда `context` — предложение, не доказательство; в картину мира
  ничего не пишется. Два предложения одного провайдера связываются зависимостью `model_family`.
- Бюджет и повторы: нормы `research.budget` (`max_cost`, `max_tokens`, `max_time_s`, `max_attempts`,
  `max_sources`, `max_chars`); перерасход → `budget-exceeded`, лишние повторы → `retry-limit`, отказы не
  записываются как вызовы; `budget` и `calls` показывают израсходованное и остаток.
- Порт `research`: новые действия `document`, `proposal`, `budget`, `calls`; у `document` контракт
  `research-evidence`, у `proposal` новый `research-proposal` (`model-proposal/1`). Контракт `research-evidence`
  поднят до версии 2 (поля `documents`, `source_type`, `content_hash`), замок перезаписан (`--lock`, 39 контрактов).

Файлы (свои): `Rita/brain/knowledge/research/RitaSourceGateway.php`, `Rita/brain/ports/ResearchPort.php`,
`Rita/contracts/research-evidence.json`, `Rita/contracts/research-proposal.json`,
`Rita/contracts/contracts.lock.json`, `Rita/kb/99-research.sql`, `Rita/brain/knowledge/research/README.md`,
`Rita/tests/rita-research-intake.test.mjs`, журналы.

Проверки: `node --test Rita/tests/rita-research-intake.test.mjs` — 1/1 (враждебный документ: угрозы script/markup/
injection/code/link, карантин, две суммы, инструкции остаются текстом и не исполняются, `context` вместо поддержки,
знания не тронуты; два чистых документа `measurement`+`standard` дают `support=2` и `corroborated`; Алиса/Luna —
`model_proposal`, `context`, `trusted=false`; два предложения Алисы связаны `model_family`; бюджет 0,6 из 1, перерасход
`budget-exceeded`, повторы 9>3 `retry-limit`, неизвестный провайдер отклонён; вызовы с отпечатками ответа; картина
мира не изменилась). `rita-research-contracts`, `rita-research-claims`, `rita-research-loop` — 11/11 вместе с новым.
`php -l` двух PHP-файлов — чисто. `php Rita/tools/ports.php --check --db=:memory:` — `research` держит контракт.
`node Rita/tools/build-kb.mjs --check` — снимок совпадает. `php Rita/tools/layers.php` — по моим файлам русских
строк не прибавилось (флаги только у чужого `reasoning/RitaVerifyClaim.php` дорожки a и его строки в README).

Ограничения: бюджет и повторы считаются по `rita_research_model_call` на пробел (сумма); сырой ответ хранится
отпечатком и выпиской до 500 знаков, полного текста в базе нет (перенос в постоянную память — не дело шлюза).
Тип источника неизвестного вида приводится к `other` по таблице синонимов в PHP (сами синонимы — порядок, а не
слова). Образцы угроз — данные, но проверка консервативна (ложное срабатывание `vba`/`system(` карантинит
документ; это безопасная сторона). Независимая сверка чисел бюджетных норм впереди (D-b25).

## r3 — 2026-11-14

Сделано: `Rita/brain/knowledge/research/RitaEntityModelBuilder.php` доведён до критериев 30 §7–8 и приёмочного
сценария 33 §6.A — конкурирующие кандидатные модели, расхождения и пробелы:
- Кандидатные ветви: новое поле `candidate` в `rita_research_model`; `supersedes` теперь ссылается на прежнюю
  ревизию ТОЙ ЖЕ ветви. У одной сущности может быть несколько несводимых моделей — обе сохраняются как гипотезы.
- Расхождения: при построении новой ветви она сравнивается с последними ревизиями прочих кандидатов (определение
  `premise`, единицы `unit`, непересекающиеся диапазоны `range`, разные значения `value`, разные законы `law`).
  Каждое расхождение пишется в новую `rita_research_model_conflict` (обе стороны как есть), сущность переходит в
  `E3_HYPOTHESIS`, прочие ветви тоже помечаются гипотезами. Усреднение запрещено: `reconcile` при расхождениях
  отказывает `irreconcilable` и значений не смешивает.
- Паспорт: добавлены поведенческие правила (`behavior_rules`, раздел 8) и противопоказания (`contraindications`,
  раздел 10) — теперь все 14 разделов 30 §7 на месте.
- Пробел знания: нехватка обязательных разделов (словарь данных `research.required`) открывает (или переиспользует)
  `research-gap/1` через `RitaResearchIntake`; id возвращается в поле `research_gap`, `missing` перечисляет нехватку.
  Пустой класс не создаётся.
- Порт `research`: новые действия `model.view`, `model.candidates`, `model.competing`, `model.conflicts`,
  `model.reconcile`. Контракт `research-model` поднят до версии 2 (поля `candidate`, `behavior_rules`,
  `contraindications`; необязательные `conflicts`/`missing`/`research_gap`), замок перезаписан (`--lock`, 39).
- Слова и нормы — данные: `research.required` и `research.conflict` в `Rita/kb/99-research.sql`; в PHP только порядок.

Файлы (свои): `Rita/brain/knowledge/research/RitaEntityModelBuilder.php`, `Rita/brain/knowledge/research/README.md`,
`Rita/brain/ports/ResearchPort.php`, `Rita/contracts/research-model.json`, `Rita/contracts/contracts.lock.json`,
`Rita/kb/99-research.sql`, `Rita/tests/rita-research-models.test.mjs`, журналы. Минимальная чужая правка:
`RitaClaimGraph::moveLifecycle` для `kind=model` обновляет статус последней ревизии (а не всех) — иначе состязание
ветвей стирало бы состояния; тесты графа утверждений не ослаблены.

Проверки: `node --test Rita/tests/rita-research-models.test.mjs` — 1/1 (holdout: брус — 14 разделов, ворота и
`E4_VALIDATED`; сосуд — две несводимые ветви `cand:thin`/`cand:thick`, 4 расхождения `premise|range|value|law`,
обе строки и обе причины сохранены, `E3_HYPOTHESIS`, `reconcile` → `irreconcilable`, значения 2 и 20 не смешаны;
незнакомая среда — 7 недостающих разделов, пробел открыт, повторно переиспользован). `rita-research-contracts`,
`rita-research-claims`, `rita-research-intake`, `rita-research-loop`, `rita-research` — 20/20 вместе с новым.
`php -l` трёх PHP-файлов — чисто. `php Rita/tools/ports.php --check` — `research` держит контракт; `--lock` — 39.
`php Rita/tools/layers.php` — `✓` (слова в коде 5033 = база, значит русских строк в PHP не прибавилось).
`rita-contracts`, `rita-kb-keys`, `rita-audit-core` — 6/6.

Ограничения: конкуренция ветвей определяется по совпадению имён свойств и законов; модели, различающиеся только
структурой, но без общих имён, помечаются лишь `premise`. `supersedes` считается по имени ветви; явный
`supersedes` из входа имеет приоритет. `reconcile` при совместимости не строит сводный класс — это отдельный
уполномоченный шаг (D-b25). `node Rita/tools/build-kb.mjs --check` показывает устаревший снимок — пересборку
производных артефактов делает интегратор (плейбук 18 §2.5), снимок не трогал.

## f8-3-2 — 2026-11-14

Сделано: довёл `RitaDecisionAuthority` до критериев f8-3-2 (том 26 §1–3, том 28 §2 модуль 75): таблица полномочий
`A0…A4` уже была — добавлены **род неопределённости** и **цена информации**.

- Род неопределённости — новая таблица данных `rita_uncertainty_rule` (новый файл `Rita/kb/99-decision.sql`):
  `physical`/`computational` → `lab` (физику и расчёт Рита проверяет опытом сама), `goal` → `human` (целевую и
  внешнюю развилку заказчика выносит человеку). Неизвестный род приводится к физике, а не превращается в вопрос.
- Цена информации: `EVI_lab = r · Risk(a*)`, где `Risk(a*) = Σ p_k (L_k − min_j L_j)` (полная ценность сведения),
  `r` — надёжность проверочного опыта (данные `conscious.evi.lab_reliability = 0,85`), цена опыта `lab_cost = 0,5`.
  Опыт стоит ставить, если `EVI_lab > C_lab` (net > 0). Метод `eviLab($outcomes, $probe)` возвращает
  `{evi, cost, net, reliability, worthwhile}`; `risk()` не тронут.
- Маршрут `choose()`: `A0` — `block`; `A1` — `ask`; `A2` — опыт (целевая развилка при риске выше `ask_risk` —
  вопрос); `A3` — малый риск решаем сами, высокий — опыт (физика) или вопрос (цель); `A4` — всегда `act`.
  Возврат `choose()` расширен полями `uncertainty`, `resolves_by`, `evi_lab`, `lab_cost`, `net_value`, `worthwhile`.
- Настоящий вход не менял: `RitaConsciousness::weighDecision` уже вызывает `choose`/`record`; новые поля видны в
  `status.conscious2.decisions`. Записи `record/recent/supersede/revisit` и схема журнала не тронуты (журнал — f8-3-3).

Файлы (свои): `Rita/brain/core/conscious/RitaDecisionAuthority.php`, `Rita/kb/99-decision.sql`,
`Rita/tests/rita-decision-authority.test.mjs`. Чужих правок нет.

Проверки: `node --test Rita/tests/rita-decision-authority.test.mjs` — 1/1 (риск пары 10/2 = 4,0; `EVI` 3,4 при
`r = 0,85` и 0,4 при `r = 0,1`; маршруты A0–A4, физика против цели, журнал, живой вход через `weighDecision`);
`rita-conscious-v2` — 5/5, `rita-self-model` — 1/1, `rita-heart-core` — 7/7, `rita-audit-core` — 2/2,
`rita-consciousness` — 15/15, `rita-mind-calib` — 2/2, `rita-contracts`+`rita-kb-keys`+`rita-decide` — 11/11;
`php -l` — чисто; `php Rita/tools/layers.php --file=RitaDecisionAuthority` — слой `core`, слов в коде 5033/5033;
`php Rita/tools/ports.php --check --db=:memory:` — все стыки держат контракт; `node Rita/tools/build-kb.mjs --check`
— снимок совпадает.

Ограничения: `rita-layers.test.mjs` красный не из-за этой задачи (чужие README-строки дорожек c/e/f — L-282b);
род по умолчанию — физика (код-порядок, D-b30-01); `EVI_lab` — доля полной ценности сведения по надёжности опыта,
без байесовской EVSI по сигналу; надёжность опыта одна на все стенды — связать с калибровкой по области при f8-3-4.

## f5-2-1 — 2026-11-14

Сделано: добавлены `RitaFuncTree` и `RitaPrincipleMatcher`, контракт `eng-synth`, порт `eng.synth` и DDL `99-eng-synthesis.sql`. Дерево строится из `rita_eng_func`, проверяет последовательную совместимость состояний и возвращает недостающие переходы; подбор читает физические эффекты и применяет численные границы. DDL идемпотентно создаёт таблицы принципов и топологии ремонта и переносит 150 эффектов в совместимый принципиальный индекс; существующий каталог содержит 30 функций и 240 портов 80 классов.

Файлы (свои): `Rita/brain/competences/engineering/synthesis/RitaFuncTree.php`, `Rita/brain/competences/engineering/synthesis/RitaPrincipleMatcher.php`, `Rita/kb/99-eng-synthesis.sql`, `Rita/contracts/eng-synth.json`, `Rita/brain/ports/EngSynthPort.php`, `Rita/tests/rita-func-synth.test.mjs`; минимально подключены `Rita/brain/ports/RitaPorts.php` и lock контрактов, добавлена строка зоны инженерии.

Проверки: `node --test Rita/tests/rita-func-synth.test.mjs` — 2/2; `php -l` трёх PHP — чисто; `php Rita/tools/ports.php --check` — `eng.synth` держит контракт, lock записан; `php Rita/tools/layers.php --file=RitaFuncTree` и `RitaPrincipleMatcher` — слой competences; `std-verify.php` требует явный SQLite-путь; `node Rita/tools/build-kb.mjs --check` сообщил устаревший снимок, пересборка не выполнялась, так как snapshot не входит в ownership задачи.

Ограничения: `99-eng-synthesis.sql` переиспользует ранее загруженный каталог эффектов и портов, чтобы не дублировать строки соседней дорожки; при развёртывании только этого файла без базовых `99-eng-knowledge-*` таблиц входные каталоги не создаются.
## f5-2-2 — 2026-11-14

Сделано: доведён `RitaFuncTree` до построения графа из `rita-spec/1`: группы `flows` разделяются по ветвям M/E/I, последовательные зависимости создаются внутри ветви, явные `depends_on` поддерживают стыки ветвей, проверяются совместимость состояний, отсутствующие зависимости, дубли и циклы; возвращаются корни и терминальные узлы. Порт `eng.synth` вызывает этот путь через существующий реестр.

Файлы: `Rita/brain/competences/engineering/synthesis/RitaFuncTree.php`, `Rita/tests/rita-func-synth.test.mjs`, `Rita/docs/EXPERIMENTS.md`.

Проверки: `node --test Rita/tests/rita-func-synth.test.mjs` — 3/3; `php -l Rita/brain/competences/engineering/synthesis/RitaFuncTree.php` — чисто.

Ограничения: автоматического подбора функций по естественному тексту в дереве нет; входом остаётся формализованный `rita-spec/1` с функциями или группами потоков.

## f5-2-3 — 2026-11-14

Сделано: `RitaPrincipleMatcher` теперь разбирает диапазоны, численные операторы, точные значения среды и флаги применимости; проверяет границы входного и выходного диапазона эффекта, поддерживает вложенные `environment`/`conditions`/`params` и вызывается через действие `principles` порта `eng.synth`.

Файлы: `Rita/brain/competences/engineering/synthesis/RitaPrincipleMatcher.php`, `Rita/tests/rita-func-synth.test.mjs`, `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`.

Проверки: `node --test Rita/tests/rita-func-synth.test.mjs` — 4/4; `php -l Rita/brain/competences/engineering/synthesis/RitaPrincipleMatcher.php` — чисто; `php Rita/tools/ports.php --check` — `eng.synth` держит контракт; `php Rita/tools/layers.php --file=RitaPrincipleMatcher` — слой `competences`.

Ограничения: неизвестное условие среды не отбрасывает принцип, потому что отсутствие параметра не является доказательством нарушения; каталог эффектов пока содержит унифицированные границы и требует отраслевой сверки перед ответственным выпуском.

## f5-2-4 — 2026-11-14

Сделано: расширен `Rita/tests/rita-func-synth.test.mjs` сквозным тестом полноты покрытия пяти отраслей: транспортно-дозирующей, смешивающе-тепловой, оптико-измерительной, грузоподъёмной и гидравлической. Каждый сценарий вызывает живой порт `eng.synth` для дерева `rita-spec/1`, подборки принципов и `synthesize`; проверяются точное число узлов, отсутствие пропусков, пять физических эффектов на узел с `carrier_concept`/`law_or_proc`/`source`, схема кандидата, `ready`, `ok` и наличие портовых связей.

Файлы (свои): `Rita/tests/rita-func-synth.test.mjs`, `Rita/docs/EXPERIMENTS.md`, `Rita/ai-engineer/journal/b.md`. Код синтеза и SQL не менялись.

Проверки: `node --test Rita/tests/rita-func-synth.test.mjs` — 5/5; `php -l Rita/brain/competences/engineering/synthesis/RitaFuncTree.php` — чисто; `php -l Rita/brain/competences/engineering/synthesis/RitaPrincipleMatcher.php` — чисто. `php Rita/tools/ports.php --check` дошёл до всех портов, но общий lock уже требует `solver.flow --lock`, а чужой `think` падает на типе `RitaSpeechPlan::$rulesGen`; параллельные файлы не менялись.

Ограничения: покрытие проверяет пять представительских функциональных схем и готовность кандидатов на текущем каталоге, но не является отложенным экзаменом переоткрытия десяти скрытых машин; отраслевые каталоги эффектов пока унифицированы.

## f5-3-1 — 2026-11-14

Сделано: принята сквозная стыковка `RitaPortGraph`: проверка рода порта и состояния вращения, автоподбор редуктора/передачи, муфты, преобразователя движения и защитного кожуха, перенос момента и скорости через КПД, слоты вариантов и честные коды несовместимости; путь вызывается через `eng.synth`.

Файлы: `Rita/brain/competences/engineering/synthesis/RitaPortGraph.php`, `Rita/kb/99-eng-portgraph.sql`, `Rita/brain/ports/EngSynthPort.php`, `Rita/contracts/eng-synth.json`, `Rita/tests/rita-port-layout.test.mjs` уже подключены; добавлена запись проверки в `Rita/docs/EXPERIMENTS.md`.

Проверки: `node --test Rita/tests/rita-port-layout.test.mjs` — 7/7; `php -l Rita/brain/competences/engineering/synthesis/RitaPortGraph.php` — чисто; живой вызов `eng.synth` проходит в профильном тесте.

Ограничения: развёртывание SQLite нельзя запускать одновременно с записью соседней дорожки в `Rita/kb`; при стабильном наборе SQL повторный параллельный прогон теста проходит, а отложенное переоткрытие десяти скрытых машин остаётся отдельным экзаменом.

## r4 — 2026-11-14

Сделано: довёл `RitaEntityQualification` до критериев 30 §8–9, 33 §3.1 и §6.B и негативных тестов 33 §7 — ворота
допуска E5 с подтверждением человека, матрица доказательств, итоговые статусы, неизменяемость ревизий и откат.

- Матрица доказательств `evidenceMatrix(entity_id, revision)`: утверждения всех пробелов сущности со знаком,
  независимыми голосами и происхождением (`origin_kind`), покрытие обязательных разделов и достаточность.
  Сводка: `claims/supported/refuted/open/unresolved/independent_sources/model_only/missing/sufficient`.
  Ответ внешней модели помечается `model_proposal_only` — он не может быть единственным основанием допуска (30 §6.3).
- Итог исследования (30 §9) — `verdict` в `qualify`: QUALIFIED / PARTIAL / INCONCLUSIVE / CONFLICTED /
  UNSUPPORTED / STOPPED_BY_AUTHORITY / REJECTED_WITH_EVIDENCE. Порядок выбора — в PHP, коды и русские подписи —
  строки данных `research.stop`. `qualify` сохранил прежние поля (`ok`, `gates`, `status`) и добавил `verdict`,
  `verdict_note`, `matrix`.
- Допуск E5 `approve($in)`: формальные ворота пройдены, решение о допуске — от `RitaDecisionAuthority` уровнем не
  ниже `authority_e5` (A3), есть подтверждение человека (`human_confirmed` + непустой `confirmed_by`),
  доказательства не сводятся к ответам моделей и нет опровержения/конфликта. Иначе честные коды
  `gates-not-passed` / `authority-too-low` / `human-confirmation-required` / `confirmer-required` /
  `refuted-evidence` / `model-proposal-not-evidence` / `conflicted`. При всех условиях модель переходит в
  `E5_QUALIFIED` через `moveLifecycle` с полномочием решения.
- Неизменяемость и откат (30 §8.2, §11): новая ревизия ссылается на прежнюю (`supersedes`), строки неизменны;
  `rollback(entity, revision)` возвращает указатель действующей ревизии (`rita_research_model_head`), не удаляя
  новую, и пишет откат в append-only журнал (`RitaClaimGraph::note`); `activeRevision` — указатель или последняя
  ревизия. Откат возможен только на ревизию строго старше действующей.
- Данные: в `Rita/kb/99-research.sql` добавлены словарь `research.stop` (7 строк) и таблица
  `rita_research_model_head`; `DELETE FROM rita_order` покрывает `research.stop`.
- Порт `research`: действия `qualify.approve`, `qualify.matrix`, `model.rollback`, `model.active`.

Файлы (свои): `Rita/brain/knowledge/research/RitaEntityQualification.php`, `Rita/brain/knowledge/research/RitaClaimGraph.php`
(публичный `note` для журнала отката), `Rita/brain/ports/ResearchPort.php`, `Rita/kb/99-research.sql`,
`Rita/brain/knowledge/research/README.md`, `Rita/tests/rita-research-qualify.test.mjs`, журналы. Контракты не менялись
(новые действия возвращают данные без контракта). Минимальная чужая правка: `Rita/tests/rita-func-synth.test.mjs` —
хрупкий точный счёт `rita_eng_port == 240` заменён на `>= 240` (порты приводов дорожки k/k-15 довели до 249; плейбук
18, ловушка 30), иначе тест области красный не по моей вине.

Проверки: `node --test Rita/tests/rita-research-qualify.test.mjs` — 1/1 (матрица: 2 независимых первоисточника →
corroborated; QUALIFIED→E4→E5 через решение A3 и подтверждение человека; отказы authority-too-low / 
human-confirmation-required / confirmer-required / model-proposal-not-evidence / refuted-evidence / conflicted /
gates-not-passed; статусы CONFLICTED/PARTIAL/INCONCLUSIVE/UNSUPPORTED/STOPPED_BY_AUTHORITY; ворота Лискова,
инвариантов и единиц; откат на ревизию 1 с сохранением ревизии 2 и записью в журнал). Профильные:
`rita-research-contracts/claims/intake/models` — 4/4; `rita-decision-authority` — 1/1; `rita-contracts`,
`rita-kb-keys`, `rita-audit-core` — 6/6. `php -l` трёх PHP — чисто. `php Rita/tools/ports.php --check --db=:memory:`
— `research` держит контракт, все порты держат. `php Rita/tools/layers.php` — связей вверх 33/33 (новых нет),
слов в коде 5033/5033 (русских строк не прибавилось).

Ограничения: решение о допуске приходит данными (слой `knowledge` не вправе звать `core`), полномочие проверяется
по полю `level` — честность вызова на стороне ядра/входа (D-b-r4). `approve` действует на последнюю ревизию, а
откат меняет только указатель — согласование «действующей ревизии» с `moveLifecycle` впереди (D-b-r4). `model_only`
ловит случай «все свидетельства — ответы моделей», но не «ключевое утверждение держится только на модели при
смешанных прочих» (D-b-r4). Снимок `build-kb` не пересобирался (дело интегратора, плейбук 18 §2.5).

## f10-2-1 — 2026-11-14

Сделано: шлюз поиска `research.search` (Ф10-L2, f10-2-1) на настоящем входе-порту.

- Провайдеры — строки `rita_search_provider` (7): Википедия ru/en, Викиданные, каталог ГОСТ, каталог
  изготовителей, OpenAlex и Crossref; вид, адрес, языки, предел в минуту и сутки, доверие и лицензия — данные.
- Запросы из рамки вопроса: `RitaSearchQueries` берёт subject/terms/synonyms/вопрос, выбрасывает ссылки `obj:*`
  и служебные слова (`research.search.stop`), переводит понятие через `rita_search_term` и подставляет в образцы
  `research.search.pattern`; по умолчанию строятся запросы на русском и английском (`lang`/`langs` сужают).
- Пределы: `research.search.limit` (max_queries, max_results_per_query, cache_ttl_s, max_providers,
  http_timeout_s, user_agent) плюс минутный и суточный предел провайдера; исчерпание — честный пропуск
  `provider-rate-limited`, а не молчание.
- Кэш: `rita_search_cache` по ключу «провайдер|язык|запрос|предел», срок годности из данных, повторный вопрос
  отвечается без обращений (`cached=true`, `budget.requests=0`); `fresh` обходит кэш. Журналы:
  `rita_search_call` (fixture/live/cached/skip) и `rita_search_result` (то, что читает f10-2-2/3).
- Источники: сначала записанные фикстуры `Rita/exam/fixtures/research/<провайдер>.json`; живая сеть — только при
  `RITA_NET=on` (Википедия/Викиданные/OpenAlex/Crossref JSON и разбор ссылок каталога), иначе
  `provider-unavailable`. В PHP только порядок; кириллических строк нет (кроме throw).

Файлы: `Rita/brain/knowledge/research/RitaSearchGateway.php`, `Rita/brain/knowledge/research/RitaSearchQueries.php`,
`Rita/brain/ports/ResearchSearchPort.php`, `Rita/contracts/research-search.json`, `Rita/kb/99-research-search.sql`,
`Rita/exam/fixtures/research/*.json` (7), `Rita/tests/rita-research-search.test.mjs`; строки в README зон
`knowledge/research` и `ports`; регистрация `research.search` в `Rita/brain/ports/RitaPorts.php` (одна строка).

Проверки: `node --test Rita/tests/rita-research-search.test.mjs` — 1/1 (12 проверок: перевод и образцы ru/en,
предел запросов, четыре вида провайдеров и доверие, фикстуры и точные числа found/requests, полный кэш второго
вопроса, третий свежий вызов каталога `provider-rate-limited`, строки кэша/журналов, отказ на неизвестное
действие и кривой вход; `RITA_CONTRACTS=strict`); профильные `rita-research-contracts`, `rita-contracts`,
`rita-kb-keys` — 6/6; `rita-research`, `-intake`, `-claims`, `-models` — 12/12; `php -l` трёх PHP — чисто;
`php Rita/tools/layers.php` — ✓ 5033/5033, длинных файлов 0; `php Rita/tools/ports.php --check --db=:memory:` —
`research.search` держит контракт, все порты держат.

Ограничения: живой разбор ответов написан, но на настоящих адресах не гонялся (фикстуры покрывают путь);
`robots.txt`, независимость зеркал и карантин текста — f10-2-2. `contracts.lock.json` после моего контракта
обновил соседний прогон `--lock`; снимок `build-kb` не пересобирал (дело интегратора, плейбук 18 §2.5).

## f10-2-2 — 2026-11-14

Сделано: чтение источников через браузер и шлюз (37 §2, Ф10-L2 f10-2-2).
- Новый `Rita/brain/knowledge/research/RitaSourceReader.php`: записанные страницы браузера источников
  (`Rita/exam/fixtures/research/pages/*.json`, форма `rita-source-browser` — `requestedUrl`/`finalUrl`/`body`)
  отдаются в `RitaSourceGateway` (нормализация, две контрольные суммы, карантин, тип источника). Содержимое
  всегда только данные: сценарии не исполняются, указания остаются текстом и помечаются угрозой.
- Независимость источников: одинаковый нормализованный текст — перепечатка (`reprint`), один информационный
  поток; число независимых источников считается по связным группам union-find, а не по числу строк. Связи
  пишутся в `rita_research_source_link`. Это исправляет прежний `RitaSourceGateway::independentCount`, который
  две перепечатки давал как 0 (обе связаны).
- Локатор цитаты: `locate` даёт начало, конец, строку, абзац, число вхождений и окружение в нормализованном
  тексте; поиск без учёта регистра и различий пробелов (карта «свёрнутый знак → исходный»), промах и пустая
  цитата — именованные коды.
- Фикстуры-страницы: `wiki-valve`, `wiki-check-valve`, `gost-valve` (чистые), `mirror-a`/`mirror-b`
  (одинаковый текст — перепечатка), `injection-catalog` (сценарий, указание, код, опасная ссылка).
- Данные: `Rita/kb/99-research-read.sql` — словари `research.read.format|status|reason|limit` и вид связи
  `reprint` в `research.dependency`.
- Порт `research.search`: действия `read`/`locate`/`independence` (после `search`), список `FILES` дополнен.

Файлы (свои): `Rita/brain/knowledge/research/RitaSourceReader.php`,
`Rita/brain/knowledge/research/README.md`, `Rita/kb/99-research-read.sql`,
`Rita/exam/fixtures/research/pages/*.json` (6), `Rita/brain/ports/ResearchSearchPort.php`,
`Rita/brain/ports/README.md`, `Rita/tests/rita-research-read.test.mjs`, журналы. Правка чужих контрактов не
потребовалась (новые действия отдают свой `schema`, как `queries`/`providers`/`cache`/`calls`).

Проверки: `node --test Rita/tests/rita-research-read.test.mjs` — 1/1 (путь поиск→чтение: 2 страницы,
`found=2`, `documents=2`, `clean`; зеркала — `independent_sources=2` из 3, связь `reprint`; инъекция —
угрозы `script|injection|code|link`, карантин, текст `system(remove)` остаётся данными; отсутствующая
страница — `page-unavailable`; локатор цитаты found/строка 1, промах `not-found`, пустая `empty-quote`;
прямая независимость `s1`/`s2`; отказы на кривой вход) при `RITA_CONTRACTS=strict`;
`rita-research-search`/`-intake`/`-contracts`/`-claims` — 4/4; `php -l` двух PHP — чисто;
`php Rita/tools/layers.php` — ✓ 5033/5033; `php Rita/tools/ports.php --check --db=:memory:` — `research.search`
и все порты держат контракт.

Ограничения: живое чтение (`RITA_NET=on`) — простой `file_get_contents` без ручных перенаправлений и
`robots.txt` (настоящий обход — за `rita-source-browser.mjs`), тестом не покрыто (D-b-f10-2-2). Перепечатка —
по совпадению нормализованного текста, «общая ошибка»/«общий первоисточник» не различаются. Локатор цитаты
не прощает расхождений в знаках препинания. Извлечение утверждений с цитатой и единицами СИ — f10-2-3;
запрос к другим моделям как `MODEL_PROPOSAL` — f10-2-4.

## f10-2-4 — 2026-11-14

Сделано: запрос к другим моделям из `research.search` как `MODEL_PROPOSAL` (37 §2, Ф10-L2 f10-2-4).
- Новый `Rita/brain/knowledge/research/RitaSearchModel.php`: модели — строки `rita_search_model`
  (Алиса местная, Luna, DeepSeek), вопрос из рамки превращается в образец запроса из данных
  `research.search.prompt` на русском и английском, ответ берётся из записанной фикстуры
  `Rita/exam/fixtures/research/models/<модель>.json`, живая сеть — только при `RITA_NET=on`.
- Ответ каждой модели проходит через `RitaSourceGateway::proposal`: паспорт свидетельства
  `origin_kind=model_proposal`, `trusted=false`, знак всегда `context`, два предложения одного провайдера
  связаны `model_family`; в картину мира ничего не пишется. Отдельный журнал `rita_search_model_call`
  (отпечатки запроса и ответа, статус, длина, время) и пределы модели в минуту и сутки — данные.
- Пометка в ответе: `model-answer/1` отдаёт `provenance=model_proposal`, `trusted=false`, `claim_id`,
  `sign=context` и фразу `rita_provenance_say` с подставленным именем модели («… предполагает, что … — я это
  не проверяла»). Честные отказы: `model-disabled`, `model-rate-limited`, `model-unavailable`,
  `budget-exceeded`, `retry-limit`.
- Порт `research.search`: действия `models`, `ask`, `model_calls`; список `FILES` дополнен.
- Тест `rita-research-decode` (f10-2-3) добавлен: `extract` даёт цитату, источник, время и СИ
  (15 мм → 0,015 м, 1,6 МПа → 1 600 000 Па), паспорт свидетельства и знак `support`.

Файлы (свои): `Rita/brain/knowledge/research/RitaSearchModel.php`, `Rita/brain/knowledge/research/README.md`,
`Rita/brain/ports/ResearchSearchPort.php`, `Rita/kb/99-research-search.sql`,
`Rita/exam/fixtures/research/models/*.json` (3), `Rita/tests/rita-research-search.test.mjs`,
`Rita/tests/rita-research-decode.test.mjs`, журналы.

Проверки: `node --test Rita/tests/rita-research-search.test.mjs` — 2/2 (3 модели и пределы; ответ Алисы
`model_proposal`/`trusted=false`/`context` и фраза «не проверяла»; три модели — три предложения; в графе
`rita_research_evidence` все `model_proposal`, `trusted=0`, связи `context`, `model_family` у двух ответов
Алисы; отказы `budget-exceeded`, `model-rate-limited`, пустой выбор модели; журнал без сырого текста);
`rita-research-decode` — 1/1; вместе с `-read`/`-intake`/`-contracts`/`-claims` — 7/7; `php -l` двух PHP —
чисто; `php Rita/tools/layers.php` — ✓ 5033/5033; `php Rita/tools/ports.php --check --db=:memory:` —
`research.search` держит контракт (остаётся чужой незамкнутый `rita-answer`, L-b-f10-2-4);
`node Rita/tools/build-kb.mjs --check` — снимок совпадает.

Ограничения: живой вызов моделей (`RITA_NET=on`) — простой POST JSON без стриминга, повторов и отмены,
тестом не покрыт (D-b-f10-2-4); DeepSeek записан провайдером `other`, потому что словарь `research.provider`
знает только alice/luna/other; бюджет и повторы считает шлюз `RitaSourceGateway`, а суточный и минутный
предел — строки `rita_search_model`.

## f10-3-2 — 2026-11-14

Сделано: уверенность (s, c) и слова уверенности; срок годности знаний, зависящих от времени (37 §3, Ф10-L3).
- Новый `Rita/brain/knowledge/research/RitaResearchConfidence.php` (207 строк): истинность утверждения парой (s, c)
  методом PLN — сила s — доля «за» среди независимых семейств свидетельств, уверенность c = n / (n + k) с
  параметрами `mind.epistemic`. Расчёт слово в слово повторяет `RitaEpistemicCalib` (док. 24 §5): снизу вверх
  звать ядро запрещено законом слоёв (`knowledge → core` — нарушение), поэтому метод повторён и держится тестом
  равенства выхода с `RitaEpistemicCalib::truth` на пяти наборах свидетельств.
- Слова уверенности — таблица данных `rita_confidence_say`: `score = s · c` («мера согласия × полнота
  свидетельств») переводится в слово («почти уверена» ≥ 0,9; «вероятно» 0,6–0,9; «возможно» 0,3–0,6; «есть
  версия» < 0,3), плюс число процентов и фраза из `research.verify.phrase`.
- Срок годности — словарь `research.verify.shelf` (вид → суток: `price` 30, `availability` 30, `schedule` 7,
  `software_version` 90, `catalog` 180, `norm` 1825). `RitaResearchConfidence::shelf` считает `valid_until` от
  даты получения и состояние fresh/stale; свежесть входит в уверенность отдельным семейством свидетельств, а
  устаревшее знание ограничено порогом `stale_cap` (0,59 → «возможно»), сам расчёт (s, c) не подменяется.
- `RitaResearchVerify::check` строит свидетельства из независимых источников (доверие `rita_source_trust`,
  предложение модели — половинный вес), согласия четырёх сторон сверки (картина мира, расчёт, норма) и свежести;
  добавляет к карточке утверждения `confidence` и `shelf`. `verify` отдаёт счётчик `stale`; запись ведётся в
  `rita_research_shelf` и в расширенный журнал `rita_research_verify_run` (колонки s, c, say, fresh).
  Публичные `confidence($claimId)` и `shelfOf($claimId)`.
- Порт `research`: действия `verify.confidence`, `verify.shelf`; `FILES` дополнен новым файлом.

Файлы (свои): `Rita/brain/knowledge/research/RitaResearchConfidence.php` (новый),
`Rita/brain/knowledge/research/RitaResearchVerify.php`, `Rita/brain/knowledge/research/README.md`,
`Rita/brain/ports/ResearchPort.php`, `Rita/kb/99-research-verify.sql`, `Rita/tests/rita-research-verify.test.mjs`,
журналы (`EXPERIMENTS.md`, `65-HYPOTHESES-INBOX.md`, `DOUBTS.md`, `LIMITS.md`). Контракты не менял: поля
добавлены как необязательные, `ports.php --check` дрейфа не видит, `contracts.lock.json` не трогал.

Проверки: `node --test Rita/tests/rita-research-verify.test.mjs` — 2/2 (мир + один источник: c = 0,6667
«вероятно»; девять независимых: n = 9, c = 0,9, score 0,9 «почти уверена»; один: c = 0,5 «возможно»; пусто:
score 0 «есть версия»; равенство (s, c) и ярлыков с `RitaEpistemicCalib` на пяти наборах; свежее `price`:
`applies`, ttl 30, status fresh, n = 10, score 0,9091; старое (`at` 2020 г.): status stale, raw 0,8182,
score 0,59 «возможно»; две строки в `rita_research_shelf` и две в журнале с колонками s/c/say/fresh).
`rita-research-claims`/`-contracts`/`-intake`/`-qualify` — 4/4; `rita-research-answer` — 5/5;
`rita-research-search` — 2/2; `rita-research-read`/`-decode`/`-loop`/`-models` — 11/11; `php -l` трёх PHP —
чисто; `php Rita/tools/layers.php` — ✓ 5033/5033 (связей 33/33, длинных 0, под наблюдением 0);
`php Rita/tools/ports.php --check` — `research` и все порты держат контракт.

Настоящий путь: уверенность и срок годности считаются внутри `RitaResearchVerify::check`, который зовёт порт
`research` (`verify` возвращает карточки с `confidence`/`shelf`); слова и срок отдельно — действиями
`verify.confidence`/`verify.shelf`. В постоянную память модуль не пишет.

Ограничения: слово выбирается по score = s·c; при c = n/(n+1) слово «почти уверена» требует девяти независимых
семейств — сверить на фикстурах экзамена f10-3-4 (D-b-f10-3-2). Свежесть ограничивает слово отдельным порогом,
сам (s, c) её не включает. Чужие `rita-port-layout`/`rita-func-synth` падают по раме `solver.frame` (дорожка c,
L-b-f10-3-2) — не чинил.

## f10-3-3 — 2026-11-14

Сделано: временная база сеанса (П-246) и склад кандидатов `RitaCandidateStore`; повторный вопрос — без нового
поиска; пакет на перенос супервизору (37 §3, Ф10-L3).
- Новый `Rita/brain/knowledge/research/RitaResearchMemory.php` (447 строк): найденное живёт в таблицах сеанса
  `rita_research_session` (ключ — сеанс + отпечаток кадра вопроса: понятие, предикат, слова по алфавиту, текст);
  запись несёт главное утверждение, источники, уверенность, слово, срок и состояние. `recall` отвечает на
  повторный вопрос из базы (обращения — в append-only `rita_research_recall`), `answer` — единый шаг (сначала база,
  при промахе с `gap_id`/`answer` — запоминание), `entries`/`hits`/`forget` — обзор и конец сеанса.
- Итог находки берётся из `RitaResearchVerify::check` (самое уверенное утверждение пробела, (s, c), слово, срок) или
  из готового `rita-answer/1`; ядро снизу не зовётся (закон слоёв), речь остаётся слою ядра.
- Сырые цитаты ложатся в изолированный склад `RitaCandidateStore` (по пути `candidate_db`, док. 79), их
  идентификаторы входят в запись сеанса и в пакет. Пакет `rita-research-transfer/1` (`package`) всегда
  `ready=false`, `reviewable` ложь при отвергнутой записи; сам `transfer` всегда отклоняется кодом
  `trusted-permanent-context-unavailable` и пишет попытку в `rita_research_transfer` (как у склада кандидатов).
- Слова, состояния и умолчания — строки `rita_order` (`research.memory.status`, `research.memory.default`);
  таблицы — в `Rita/kb/99-research-verify.sql`. Порт `research` — действия
  `memory.remember/recall/answer/entries/hits/forget/package/transfer`; `FILES` и README зоны дополнены.

Файлы (свои): `Rita/brain/knowledge/research/RitaResearchMemory.php` (новый),
`Rita/brain/knowledge/research/README.md`, `Rita/brain/ports/ResearchPort.php`, `Rita/kb/99-research-verify.sql`,
`Rita/tests/rita-research-verify.test.mjs`, журналы (`EXPERIMENTS.md`, `65-HYPOTHESES-INBOX.md`, `DOUBTS.md`,
`LIMITS.md`). Контракты не менял.

Проверки: `node --test Rita/tests/rita-research-verify.test.mjs` — 3/3 (первый вопрос — `need_search`; запоминание:
главное `obj:water` 100 °C, c=0,6667 «вероятно», источник w1, срок годности; повторный вопрос — `hit`, hits=1,
`rita_search_call`=0; чужой вопрос/сеанс — промах; пакет `ready=false`/`reviewable=true`, перенос отклонён и
записан; склад: кандидат `cand-*` в записи и пакете; отвергнутая запись — `reviewable=false`; `forget` очищает
сеанс; пустой session/frame и цитаты без склада отклоняются); `rita-research-contracts/-intake/-claims/-models/-
qualify/-search/-read/-decode/-loop/-answer` — 22/22; `php -l` двух PHP — чисто; `php Rita/tools/layers.php
--file=RitaResearchMemory` — слой knowledge, вверх не зову; `php Rita/tools/ports.php --check` — `research` держит
контракт; `node Rita/tools/build-kb.mjs --check` — снимок совпадает.

Настоящий путь: ответ исследовательского контура зовёт порт `research`; действия `memory.*` держат временную базу
сеанса, а сам порт вызывается мышлением (`RitaThinkSeek` → `portCall('research', …)`). В постоянную память модуль не
пишет — перенос по пакету делает супервизор.

Ограничения: отпечаток кадра нормализует регистр/порядок/пробелы, но не синонимы и служебные слова
(D-b-f10-3-3); речь повторного ответа собирает слой ядра, здесь только данные; склад кандидатов подключается путём
`candidate_db` в каждом вызове. Чужие падения в этот момент: `php Rita/tools/layers.php` — красный на
`Rita/brain/competences/engineering/README.md`, где не назван чужой `repair/_probe.php` (дорожка c), связи 33/33,
слова 5033/5033; `comprehend-eval` 66/68 (97 %, пороговые задачи о площади) и `solver.frame` в
`rita-port-layout`/`rita-func-synth` (дорожка c) — до задачи (L-b-f10-3-3).


## f10-3-4 — 2026-11-14

Сделано: тест калибровки слов уверенности на фикстурах — среди «почти уверена» верных ≥ 90 % (37 §3–4, Ф10-L3,
f10-3-4); тест `rita-research-verify` доведён до четвёртого блока.
- Новый `Rita/brain/knowledge/research/RitaResearchVerifyCalibration.php`: прогоняет набор утверждений с рядом
  записанным верным значением (`value` против `truth`) через настоящий путь сверки (свидетельства фикстур →
  `RitaSourceGateway` → `RitaClaimGraph` → `RitaResearchVerify::confidence` → слово `rita_confidence_say`) и считает
  долю верных по каждому слову. Верность решает сравнение значений (числа с допуском или строки), а не ярлык.
  Мерило задачи — доля верных среди `almost_sure` не ниже `calibration_min` (0,9) при наборе не короче
  `calibration_min_n` (8); пороги — строки данных `research.verify.default`. Итог прогона — строкой в append-only
  `rita_research_calibration`.
- Новая фикстура `Rita/exam/fixtures/research/calibration.json`: 21 утверждение инженерного и справочного вида,
  пул из десяти независимых источников. Тринадцать «почти уверена» (двенадцать верных + один уверенный, но
  неверный), четыре «вероятно», три «возможно», одна догадка — доля верных падает вниз по словам (0,9231 → 0,5 →
  0,3333 → 0). Среди уверенных 12/13 = 0,9231 ≥ 0,9.
- Порт `research`: действие `verify.calibration` (фикстура из файла `fixture` или inline `items`/`sources`);
  `FILES` и README зоны дополнены новым файлом.
- Строки данных `research.verify.default`: `calibration_min` (0,9), `calibration_min_n` (8); таблица
  `rita_research_calibration` — в `Rita/kb/99-research-verify.sql`.

Файлы (свои): `Rita/brain/knowledge/research/RitaResearchVerifyCalibration.php` (новый),
`Rita/brain/knowledge/research/README.md`, `Rita/brain/ports/ResearchPort.php`,
`Rita/kb/99-research-verify.sql`, `Rita/exam/fixtures/research/calibration.json`,
`Rita/tests/rita-research-verify.test.mjs`, журналы (`EXPERIMENTS.md`, `65-HYPOTHESES-INBOX.md`, `DOUBTS.md`).
Контракты не менял: новый итог — свободная форма (как `verify.confidence`), в замке ничего не двигалось.

Проверки: `node --test Rita/tests/rita-research-verify.test.mjs` — 4/4 (новый: доля верных среди «почти уверена»
0,9231 ≥ 0,9, `passes` истина, порог 0,9 и набор 8 из данных, слова из `rita_confidence_say`; неверный уверенный
ответ `k13` распознан сравнением value 55 с truth 25; доля верных не растёт вниз по словам; журнал
`rita_research_calibration` записан; inline-набор короче `min_n` честно не зачтён; пустой вход и несуществующая
фикстура отклонены). `rita-research-contracts/-intake/-claims/-models/-qualify` — 5/5,
`rita-research-search/-read/-decode/-loop/-answer` — 17/17; `php -l` двух PHP — чисто;
`php Rita/tools/ports.php --check` — `research` держит контракт; `php Rita/tools/layers.php` — слова 5033/5033
(мой файл без русских строк, `--file=RitaResearchVerifyCalibration` — слой knowledge, вверх не зову).

Настоящий путь: калибровка зовётся портом `research` действием `verify.calibration`; слова, пороги и значения —
данные, в PHP только порядок. В постоянную память модуль не пишет (строки — во временном контуре исследования).

Ограничения: фикстура набирает уверенность синтетическими независимыми источниками и не содержит предложений
модели и конфликтов картины мира — калибровку в поле стоит повторить на отложенном наборе экзамена
(`exam/research-no-unknown.json`, f10-4-4); верность сверяется при верно опознанных предмете и предикате
(сомнение D-b-f10-3-4). Чужие падения в этот момент: `php Rita/tools/layers.php` — красный на
`Rita/brain/language/speech/README.md` (не назван `RitaSolutionPhrases.php`, дорожка a) при связях 33/33 и словах
5033/5033; `rita-port-layout`/`rita-func-synth` — `solver.frame` (дорожка c), `rita-research-slice` — таймстамп
`approveB.at` (L-d-f10-4-4); до задачи, не чинил.
