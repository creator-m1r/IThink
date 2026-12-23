## f2-1-1 — 2026-11-14

Сделано: контракт двухфазного чтения `RitaReadingCandidate` (`propose` — чистое чтение, `execute` — действие
победителя) с обёрткой старого шлюза `RitaReadingGate` и расчётом покрытия содержательных токенов
`RitaReadingCoverage`. Единый арбитр `RitaArbitrator`: соревнование входных шлюзов, где каждое чтение строится на
пробе (`SAVEPOINT rita_cand_probe` при открытой транзакции, своя транзакция и откат при одиночном вызове) — любые
побочные записи шлюза немедленно откатываются; исполняется только победитель. Законы арбитра: запрет обучения на
вопросе (штраф `learn_on_ask` по данным `arbitrator.learn_gate`/`arbitrator.weight`), запрет самоцитирования
(жёсткий отказ), минимум необъяснённых содержательных слов с разрешением равного счёта по точности рамки, честная
неоднозначность двух смыслов одного понятия при близком счёте (`ambig_delta` → вопрос человеку). Подключено к
настоящему входу `RitaThinkEntry::thinkGuarded` перед шлюзом чтения текста: пока кандидат один — явная команда
«разбери текст»; прочие шлюзы подключаются по одному (f2-1-2, f2-1-3), до тех пор прежний порядок журнала держит
поведение. Веса, шлюзы записи и выключатель `guard.arbitrator` — строки данных `Rita/kb/99-eng-spec.sql`.

Файлы: `Rita/brain/language/understanding/RitaReadingCandidate.php`, `Rita/brain/core/think/mind/RitaArbitrator.php`,
`Rita/brain/core/think/cycle/RitaThinkEntry.php`, `Rita/kb/99-eng-spec.sql`, `Rita/tests/rita-arbitrator-harness.php`,
`Rita/tests/rita-arbitrator.test.mjs`; README зон `language/understanding` и `core/think`; `Rita/docs/EXPERIMENTS.md`
(E-a01), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-a1), `Rita/docs/LIMITS.md` (L-263a).

Проверки: `node --test Rita/tests/rita-arbitrator.test.mjs` — 2 из 2 (стенд: откат пробы, запись победителя, четыре
закона, покрытие; настоящий вход: команда чтения текста идёт через арбитра, обычный вопрос — прежним путём);
`php -l` всех трёх файлов — без замечаний; `php Rita/tools/comprehend-eval.php` — 68 из 68, 34 мс (порог 55 мс не
затронут); `node Rita/tools/chat-eval.mjs --part=dev` — 28 из 28. `php Rita/tools/layers.php` новых нарушений от
моих файлов не даёт (слова в PHP — 0); зависимости арбитра — core → language/infra только вниз.

Ограничения: реальных кандидатов пока один (чтение текста) — остальные 14 шлюзов остаются на прежнем порядке и
подключаются в f2-1-2/f2-1-3; поле `specificity` (float, точность рамки) в счёте пока только разрешает равный счёт,
а бонус даёт категория `spec` (formal/deduce/world) — согласование с f2-1-2. `php Rita/tools/ports.php --check` в
общем каталоге падал на развёртывании из-за одновременной правки чужих данных (`Rita/kb/99-eng-standards.sql`,
оператор `^` вне строки) — к дорожке a не относится, записано в LIMITS (L-263a).

## f2-1-2 — 2026-11-14

Сделано (проверено и доведено до критериев документа): счёт покрытия содержательных токенов в арбитре — доля покрытых
слов (`arbitrator.weight.cov`), штраф за каждое необъяснённое существительное/глагол/число (`unexpl`), объяснение
словами через `covered_lemmas` (`RitaReadingCoverage::explainLemmas`/`explained`) и точность рамки из данных
`arbitrator.gate` (`spec` = formal|deduce|world с весами `spec_*`, `specificity` из номера строки). Ранняя остановка
соревнования `dominates`: чтение с полным покрытием, без темы двух смыслов и не ниже верхней границы оставшихся шлюзов
завершает перебор — поздние пробы (и их побочная работа) не нужны. Первые семь смысловых шлюзов `RitaThinkEntry`
подключены адаптерами `RitaReadingGate` (проба откатывается, действие исполняется только победителем):
`process_scene`, `know_early`, `text`, `know_late`, `aware`, `dialog`, `gist` — плюс восьмое чтение `text_read`
(«Разбери текст»). Прежний порядок журнала сохранён точностью рамки, поэтому `comprehend-eval` и `chat-eval` не
изменились; после соревнования повтор шлюзов нужен только для их постоянных записей (рассказ, ожидание основания).

Файлы: `Rita/brain/core/think/cycle/RitaThinkEntry.php`, `Rita/brain/core/think/mind/RitaArbitrator.php`,
`Rita/brain/language/understanding/RitaReadingCandidate.php`, `Rita/tests/rita-arbitrator-harness.php`,
`Rita/tests/rita-arbitrator.test.mjs`; `Rita/docs/EXPERIMENTS.md` (E-a02), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-a2),
`Rita/docs/DOUBTS.md` (D-a02).

Проверки: `node --test Rita/tests/rita-arbitrator.test.mjs` — 2 из 2 (стенд: откат пробы, запись победителя, четыре
закона, покрытие решает соревнование, объяснение леммами; настоящий вход: `text_read`, `process_scene` и `dialog`
идут через арбитра с посчитанным покрытием, обычный вопрос — прежним путём); `php -l` трёх файлов — чисто;
`php Rita/tools/comprehend-eval.php` — 68 из 68, 32 мс (порог 55 мс не затронут); `node Rita/tools/chat-eval.mjs
--part=dev` — 28 из 28; `php Rita/tools/layers.php` новых нарушений от моих файлов не даёт (слова в PHP — 0, рост
слов +9 — чужие `learning/RitaBookIngest.php` и `learning/RitaConversationQuestions.php`, не дорожка a).

Ограничения: старый шлюз признаёт реплику своей целиком и не сообщает, какие именно слова разобрал, поэтому его
чтение заявляет полное покрытие, а соревнование разрешается точностью рамки (прежний порядок журнала). Точный
счёт по словам заработает, когда шлюзы начнут называть объяснённые слова сами (f2-1-3 и далее); проверка самого
счёта на подставных чтениях уже есть в стенде. Ранняя остановка `dominates` считает in-memory побочные эффекты
пробы неоткатываемыми (откат — только записи базы): для подключённых шлюзов это подтверждено пробами, общий случай
записан в `DOUBTS.md` (D-a02).

## f2-1-4 — 2026-11-14

Сделано (проверено и доведено до критериев документа): тест отсутствия регрессий скорости и проб у арбитра прочтений.
Новый стенд `Rita/tests/rita-arbitrator-speed.php` меряет полный отклик `RitaThink::think` на прогретой памяти
(развёртывание и первая реплика не считаются) — шесть кругов по пяти репликам обычного разговора (чтение текста,
вопрос по картине мира, обучение-утверждение, причина, продолжение сцены) — и отдельно чистое соревнование арбитра на
16 подставных шлюзах. Стенд умеет `--arb=off`: та же память, но соревнование выключено (`guard.arbitrator = off`) —
разница медиан и есть цена арбитра. Стенд также проверяет пробы под повторением: шлюз-писатель вставляет строку в
`rita_wm` на каждой пробе, две сотни соревнований подряд — и ни одной оставшейся строки, время последней сотни не
растёт против первой. В тест `Rita/tests/rita-arbitrator.test.mjs` добавлен четвертый случай: медиана и девяностый
процентиль прогретой реплики ≤ 55 мс (бюджет `21-IMPL-PERFORMANCE-DB-AND-PORTABILITY.md`, раздел 3), реплика с
арбитром не дороже реплики без него (запас 25 мс), соревнование из 16 шлюзов дешёвое, пробы не оставляют мусора и не
деградируют, а ранняя остановка `dominates` пробует не все шлюзы. Для детерминированной (не зависящей от машины)
проверки ранней остановки решение `RitaArbitrator::decide` теперь возвращает `probed` — число вызванных проб, и оно
проброшено в `reading` входа `RitaThinkEntry::arbitrateReading`.

Файлы: `Rita/brain/core/think/mind/RitaArbitrator.php` (поле `probed`), `Rita/brain/core/think/cycle/RitaThinkEntry.php`
(`reading.probed`), `Rita/tests/rita-arbitrator-speed.php` (новый), `Rita/tests/rita-arbitrator.test.mjs`;
`Rita/docs/EXPERIMENTS.md` (E-a04), `Rita/docs/65-HYPOTHESES-INBOX.md` (П-a4), `Rita/docs/DOUBTS.md` (D-a04).

Проверки: `node --test Rita/tests/rita-arbitrator.test.mjs` — 4 из 4 (в том числе скорость: медиана 5,2 мс, девяностый
процентиль 12,3 мс против 5,3 мс без арбитра; проб 9–15 из 16; 0,07 мс на соревнование; 0 строк мусора); `node --test`
прогнан дважды — стабильно; `php -l` всех изменённых PHP-файлов — чисто; `php Rita/tests/rita-arbitrator-speed.php
--arb=on|off` — оба режима дают ожидаемое; `php Rita/tools/layers.php` новых нарушений от моих файлов не даёт (слова
в PHP — 0; прежние `learning/RitaBookIngest.php`, `learning/RitaConversationQuestions.php` и строка README
`RitaDimsFull` — чужие, L-268).

Ограничения: мерило скорости зависит от машины и загрузки — бюджет берётся на прогретой памяти (без развёртывания и
первой реплики) и проверяется медианой/процентилем, а ранняя остановка — детерминированно по `probed`, а не по
времени (D-a04). Предел на телефоне (120 мс) и на машине с чужой нагрузкой этим тестом не проверяется; при росте числа
шлюзов следить за `probed`.

## au-a1 — 2026-11-14
Исправлено: сохранение `RitaBoard` перед ранним возвратом победившего шлюза; определение слова теперь проходит через тот же стеммер, что и условие правила; `dialogDefine` выполняется до `dialogRule`, чтобы правило не перехватывало запись нового слова. Файлы: `Rita/brain/core/think/cycle/RitaThinkEntry.php`, `Rita/brain/core/think/memory/RitaThinkDialog.php`, `Rita/brain/language/understanding/RitaTalkGraph.php`, журналы `Rita/docs/EXPERIMENTS.md`, `Rita/docs/65-HYPOTHESES-INBOX.md`. Проверки: целевые `rita-reply-talk` 9/9, `rita-comprehend` 8/8, `rita-arbitrator` 4/4, `rita-verify-deduce` 2/2; `php -l` изменённых PHP — чисто. Ограничения: запускать с `RITA_AUTOSYNC=off`, отдельной памятью теста; полную серию тестов не запускал.

## f2-3-4 — 2026-11-14

Сделано: `RitaGistLinks` извлекает межпредложные рёбра `condition`, `cause`, `effect` и `time` из фактов и сигналов `rita_gist_link_cue`; вызван из `RitaGist::read`, а `RitaKnow::sort` переносит рёбра в существующую `rita_know_link`. Сигналы и формы вынесены в `Rita/kb/99-speech-plan.sql`; добавлена строка зоны понимания. Файлы: `Rita/brain/language/understanding/RitaGistLinks.php`, `RitaGist.php`, `RitaKnow.php`, `README.md`, `Rita/kb/99-speech-plan.sql`, `Rita/tests/rita-verify-deduce.test.mjs`.

 Проверки: `node --test Rita/tests/rita-verify-deduce.test.mjs` — 3/3; `node --test Rita/tests/rita-gist.test.mjs` — 1/1; `php -l` трёх изменённых PHP — чисто; `php Rita/tools/layers.php --file=RitaGistLinks` — слой language, нарушений нет. Ограничение: форма «когда» классифицируется как временная, а не условная, если автор не использует явное «если».

## f2-4-1 — 2026-11-14

Сделано: `RitaSpeechPlan` отбирает, ранжирует и удаляет дубли утверждений по статусу, доказательствам, адресату (`general`, `engineer`, `schoolchild`) и форме ответа; правила и маркеры хранятся в `rita_speech_plan`. Планировщик подключён перед порождением речи в `RitaThinkGuard::speechPlan`.

Файлы: `Rita/brain/language/speech/RitaSpeechPlan.php`, `Rita/brain/core/think/RitaThink.php`, `Rita/brain/core/think/mind/RitaThinkGuard.php`, `Rita/brain/language/speech/README.md`, `Rita/kb/99-speech-plan.sql`, `Rita/tests/rita-speech-verify.test.mjs`.

Проверки: `node --test Rita/tests/rita-speech-verify.test.mjs`, `php -l` изменённых PHP-файлов. Ограничения: адресат пока передаётся в общем входе как `general`; инженерный и школьный режимы доступны прямому модулю, обратная проверка текста относится к f2-4-3.

## f9-2-2 — 2026-11-14

Роли и рамки, область отрицания и кванторов, модальность, время и вид в контракте rita-dialogue-semantics/1.

Сделано: новый RitaClauseSemantics над деревом RitaSyntax/RitaClause для каждой части даёт предикат и участников с ролями (agent, patient, recipient, instrument, place, time, source, goal, cause, owner, topic, without, together, attribute, complement, modifier), область отрицания (predicate, argument, focus: «не люблю» — предикат, «не чай, а кофе» — участник, «не только … но и» — выделение, не отрицание), кванторы (universal, existential, negative, frequency), модальность (possibility, necessity, desire, ability, prohibition, permission, intention), время (past, present, future) и вид (perfective, imperfective, iterative, durative). Неизвестное не выдумывается: unknown и строка в unresolved. Слова и нормы — строки SQL (rita_frame_role, rita_semantic_marker, rita_verb_aspect), в PHP только порядок, русских строк нет. Подключено к настоящему пути: RitaClause::analyze кладёт semantics в свой выход, RitaSyntax::tree отдаёт поле semantics (его видят порт syntax и RitaSentence::understand).

Файлы: Rita/brain/language/understanding/RitaClauseSemantics.php (новый), RitaClause.php (вызов semantics), RitaSyntax.php (поле semantics), Rita/kb/99-lang-syntax.sql (таблицы rita_frame_role/rita_semantic_marker/rita_verb_aspect), Rita/exam/lang-paraphrase.json (группы roles/negation/quantifiers/modality/tense/aspect/bare), Rita/tests/rita-lang-sentence.test.mjs (проверки смысла части и порта), Rita/brain/language/understanding/README.md; журналы E-a-f9-2-2, П-a-f9-2-2, D-a-f9-2-2, L-a-f9-2-2.

Проверки: node --test Rita/tests/rita-lang-sentence.test.mjs — 1/1; rita-dialogue-semantics/-semantic-rules/-rule-matcher/-fact-projector — 4/4; rita-lang-normalize/-word и rita-reply-talk — 12/12; php -l трёх PHP — чисто; php Rita/tools/layers.php — ✓ (связей 33/33, слова 4844/5033, мой файл без русских строк); php Rita/tools/ports.php --check — дрейфа нет, syntax держит контракт. Чужие падения comprehend-eval 66/68 («20/18 квадратных метров») и rita-comprehend 2/8 — до задачи (L-a-f9-1-3), проверено A/B с semantics=null.

Ограничения: роль по предлогу и первому разбору падежа (омонимия «школы» → unknown); вид — словарь лемм, а не словообразование (незнакомый глагол — unknown); область отрицания-предиката включает подлежащее; поле semantics не описано в контракте syntax.tree (замок не трогал).

## f9-3-1 — 2026-11-14

Смысловой план ответа доведён до критериев документа: помимо уже сданного `RitaDiscoursePlan` (части главное → обоснование → детали → оговорки → следующий шаг, объём по намерению и сложности, настоящий вход `RitaThinkGuard::speechPlan`) добавлены отложенный набор `Rita/exam/lang-compose.json` (21 вид вопроса → вид ответа, 10 полных планов с проверкой полного и ужатого объёма, 6 случаев сложности, 8 случаев объёма), расширена карта `discourse.kind` для настоящих кодов вопросов (can_check, learn_isa, clarify_gap, unknown_words, time_order, when_event, imagine, remove, weakness, domain_of, domain_history, transform, transform_goal, make, lineage_more, likes_ask, like_tell, reflect), тест `rita-lang-compose` читает набор и проверяет вид, порядок частей, раскладку утверждений, сложность, объём и ужатие по намерению; тест изолирован временной памятью через `Rita/tests/_tmp.mjs`. Пустой `catch` в настоящем входе заменён следом `discourse.plan.err@1`.

Файлы: Rita/kb/99-lang-compose.sql, Rita/exam/lang-compose.json (новый), Rita/tests/rita-lang-compose.test.mjs, Rita/brain/core/think/mind/RitaThinkGuard.php.

Проверки: node --test Rita/tests/rita-lang-compose.test.mjs — 4/4; node --test Rita/tests/rita-reply-talk.test.mjs — 9/9; php -l RitaDiscoursePlan.php и RitaThinkGuard.php — чисто; php Rita/tools/layers.php — ✓ (связей 33/33, слов в коде 4844/5033, роста нет). Ограничения: слова-маркеры оговорок пока пустые (это f9-3-2), связки и абзацы — следующая задача подорожки; новые виды вопросов сведены к ближайшему виду ответа по смыслу, спорные (likes_ask/like_tell) отмечены как перечень.

## f9-3-3 — 2026-11-15

Регистр и стиль ответа доведён до критериев документа 36 (раздел 3.4): обращение на «ты» (правило владельца), разговорный или технический тон по теме, термины с пояснением при первом упоминании, единицы СИ и числа по правилам (до порога — словом в разговоре, в расчёте — цифрами).

Сделано: новый `RitaComposeStyle` работает над уже собранным текстом (после абзацев и связок `RitaComposeText`) и строку мыслей не меняет. Обращение: слова-обращения и формы второго лица множественного числа (вы/вас/вам/ваш…, знаете/думаете/хотите…, скажите/расскажите…) заменяются на «ты»-формы с сохранением заглавной буквы; «выше» не трогается (граница слова по кириллице). Тон: `tone` читает тему из `rita_style_rule` (technical для measure/calc/math/when_event/mechanism/law/make/transform, talk для прочего, `*` — договор), тон задаёт режим чисел. Термины: первое вхождение термина (по основе, с учётом падежной формы) получает пояснение в скобках, уже пояснённое и повторное — нет. Единицы: латиница (kg/m/s/N/Pa/W/J) приводится к русскому канону, пробел между числом и единицей — по правилу (процент слитно), число с единицей остаётся цифрой. Числа: до порога `talk_max` в разговоре словом, в расчёте цифрами, десятичные и числа с единицей не трогаются. Все слова, пары, пояснения и нормы — строки `rita_style_rule` и `rita_order` `style.number`; русских строк в PHP нет. Настоящий вход: `RitaThinkOne::thinkOne` после сборки абзацев под сторожем `discourse_style` (`rita_order guard`) вызывает `style(...)`; сбой — след `discourse.style.err@1`, удача — `discourse.style@1` с тоном и списком применённых правил. Отложенный набор `Rita/exam/lang-compose.json` дополнен разделом style (4 обращения, 3 тона, 3 термина, 3 единицы, 4 числа, 1 полное применение).

Файлы: Rita/brain/language/speech/RitaComposeStyle.php (новый), RitaComposeStyle.php — строка в README зоны; Rita/kb/99-lang-compose.sql (таблица rita_style_rule, строки rita_order guard/style.number и данные); Rita/exam/lang-compose.json (раздел style); Rita/tests/rita-lang-compose.test.mjs (2 новых теста); Rita/brain/core/think/cycle/RitaThinkOne.php и Rita/brain/core/think/RitaThink.php (подключение).

Проверки: node --test Rita/tests/rita-lang-compose.test.mjs — 9/9 (два новых: правила по отдельности и отложенный набор style); node --test Rita/tests/rita-reply-talk.test.mjs — 9/9, включая золотой «Выше Денали: 6190 м против 5895 м» (числа с единицей не тронуты); node --test Rita/tests/rita-comprehend.test.mjs — 6/8 (те же 2 чужих падения, что до задачи, L-a-f9-1-3); php Rita/tools/comprehend-eval.php — 66/68 (97 %), как до задачи; php Rita/tools/layers.php — ✓ (связей 33/33, слов в коде 4844/5033, роста нет); php Rita/tools/ports.php --check — стыки держат контракты; php -l RitaComposeStyle.php, RitaThinkOne.php, RitaThink.php — чисто. Настоящий путь проверен живой репликой `php Rita/tools/rita-chat.php --live --trace "Что такое стол?"` — со временным термином в базе получен след `discourse.style@1 → tone=talk; term` и текст с пояснением; временная строка убрана, память машины восстановлена из HEAD.

Ограничения: словесные числительные даны в мужской форме (один/два), поэтому «2 части» → «два части»; согласование числительного с родом и падежом существительного — следующая работа (D-a-f9-3-3). Пояснение термина действует внутри одного ответа (первое упоминание в реплике), памяти о сказанных терминах между репликами пока нет. Тон данных по кодам вопросов; тон по собеседнику (новичок/инженер) не разведён. `Rita/memory` при проверках без `RITA_AUTOSYNC=off` (сломана настройка окружения в моей оболочке) был затронут автосинхронизацией и восстановлен из HEAD.

## f9-3-4 — 2026-11-15

Обратная проверка сгенерированного текста против смыслового плана доведена до критериев документа 36 (раздел 3.5): готовый ответ читается заново и сверяется с планом по трём мерам — 100 % утверждений плана (потерянное дописывается прямым слотом, ловушка 3), сохранность чисел и единиц (дело RitaReverseVerify), согласование форм по rita_agree (прилагательное берёт у существительного род-число-падеж, сказуемое — число у подлежащего). На отложенном наборе 200 ответов — ноль расхождений согласования.

Сделано: новый `RitaComposeVerify` (разбор слов RitaWord и кэш, правила `rita_agree` по таблице поколений, порог `rita_order verify.overlap`, виды дефектов `statement_lost`/`agreement`, дописывание потерянных утверждений прямым слотом, запись дефекта в `rita_error` классом `speech_defect`; `reverse` — делегирование RitaReverseVerify). Настоящий вход: `RitaThinkGuard::speechCheck` под сторожем `discourse_verify` (прежний блок `reverse_verify` вынесен в отдельную ветку того же вида, поведение не изменено). Отложенный набор `Rita/exam/lang-compose.json` дополнен разделом verify: 6 случаев плана (полный, потерянное утверждение, перефразировка, рассогласование, потеря числа, пустой план), 8 случаев согласования (верные и битые) и 200 ответов. Тест `rita-lang-compose` дополнен двумя тестами.

Файлы: Rita/brain/language/speech/RitaComposeVerify.php (новый), RitaComposeVerify.php — строка в README зоны; Rita/kb/99-lang-compose.sql (строки rita_order guard discourse_verify и verify.overlap); Rita/exam/lang-compose.json (раздел verify); Rita/tests/rita-lang-compose.test.mjs (2 новых теста); Rita/brain/core/think/RitaThink.php и Rita/brain/core/think/mind/RitaThinkGuard.php (подключение).

Проверки: node --test Rita/tests/rita-lang-compose.test.mjs — 11/11 (два новых: чтение плана обратно, 200 ответов с нулём согласований); node --test Rita/tests/rita-speech-verify.test.mjs Rita/tests/rita-verify-deduce.test.mjs — 9/9; node --test Rita/tests/rita-audit-core.test.mjs — 2/2; php Rita/tools/comprehend-eval.php — 68/68 (100 %), 37 мс; php Rita/tools/layers.php — ✓ (связей 33/33, слов в коде 4844/5033, роста нет); php Rita/tools/ports.php --check — стыки держат контракты; php -l RitaComposeVerify.php, RitaThinkGuard.php, RitaThink.php — чисто. Падение `rita-reply-talk` («Пока не знаю, почему так.») проверено A/B со сторожем discourse_verify = on/off: падение одинаково — чужой сдвиг разбора главного намерения (L-a-f9-3-4), не от задачи.

Ограничения: согласование проверяется по соседним словам, а не по дереву зависимостей (подлежащее — только существительное слева от глагола; омонимия именительного и винительного не различается); согласование числительных с существительным намеренно не проверяется (счётная форма сложнее пары категорий) — D-a-f9-3-4. 200 отложенных ответов — короткие именные фразы в именительном и родительном падежах; прочие падежи и глагольные сказуемые проверены отдельными случаями раздела agree, большим набором не покрыты.
