# 61. Передача работы D-295r: процессы, база смысла, плеер, намерение кодом, конвейеры

Документ для следующего исполнителя. Всё перечисленное влито в `main` 03.11.2026 **как есть, без финальных проверок и
оптимизации** (слово владельца: лимиты кончаются, сначала передать). Ниже — что сделано, где лежит, как проверять, что
не доделано, что делать дальше. Подробности устройства — [60](60-PROCESS-ABSTRACTION.md) (разделы 1–8), динамика — [59](59-DYNAMICS.md).

## 0. Состояние на момент передачи

| Что | Состояние |
| --- | --- |
| Код процессов, абстракции, плеера, базы смысла, намерения | в `main`; тесты `rita-process-abstract`, `rita-gist`, `rita-dynamics`, `rita-text-entities`, `rita-code` проходили до последних правок; после последних правок (раздел 9) — не прогонялись |
| Конвейер Luna | раунды dk (38 заданий) и dk2 (39) приняты и проверены; dk3 (39) и lex1 (3) — влиты незавершёнными, без проверки; исполнители могут ещё работать |
| Конвейер DeepSeek (архитектуры программ ds1–ds6) | влит незавершённым; ds1-1 (`queue`) проверен и работает на трёх языках |
| Полный набор тестов, world-check с пробами | **не прогонялись** после слияния |
| Push на GitHub | не сделан — владелец из своего терминала (`git push origin main`) |

Первое, что сделать следующему: `node Rita/tools/world-check.mjs Rita/kb/world` (7 с), `php Rita/tools/dynamics-check.php`,
`node --test Rita/tests/rita-gist.test.mjs Rita/tests/rita-process-abstract.test.mjs Rita/tests/rita-dynamics.test.mjs Rita/tests/rita-text-entities.test.mjs Rita/tests/rita-code.test.mjs`,
затем `node Rita/tools/test-run.mjs` (полный, ~25 мин, в фоне). Ошибки данных — `php Rita/tools/quarantine.php --auto`.

## 1. Карта файлов

| Часть | Код | Данные и схема | Инструменты | Тест |
| --- | --- | --- | --- | --- |
| Процессы как система систем, схемы `proc:a_*`, аналогия, подпись | `Rita/brain/knowledge/world/RitaProcessAbstract.php` | `Rita/kb/99-brain-process-links.sql` (начало файла) | `php Rita/tools/dynamics-check.php` (мосты, лишние роды, сверка подписи) | `Rita/tests/rita-process-abstract.test.mjs` |
| Память абстракций и плеер воображения | `RitaProcessAbstract::compress/recall`, `Rita/brain/imagination/RitaPlayer.php`, `RitaImagine::objectOf`, `Rita/js/rita-imagine.mjs` (motion `track`) | `rita_abstract_mem` | `php Rita/tools/player.php "текст" [--bind=роль:понятие] [--env=exec:…] [--memory]` | там же |
| База смысла произведений | `Rita/brain/language/understanding/RitaGist.php` | `rita_gist_work`, `rita_gist_ent`, `rita_gist_fact`, `rita_gist_rule`, `rita_case_role`, `rita_order` (`gist.*`, `name.marker`, `verb.object_control`, `word.purpose`, `word.negation`, `gist.frame`, `gist.source_word`) | `gist-debug.php`, `gist-eval.php`, `gist-gaps.php`, `gist-check.php` | `Rita/tests/rita-gist.test.mjs` |
| Намерение кодом | `Rita/brain/language/understanding/RitaIntentCode.php` | `rita_intent_frame`, `rita_intent_log`, `rita_intent_learn`, `rita_order` (`intent.q`, `intent.name`, `gist.and`, `gist.work`, `gist.pron`, `gist.size`, `gist.unit`) | — | в `rita-gist` (разговор) |
| Разговор | `RitaThink::gistTalk`, `abstractCommand`, `processSceneCommand` (сжатие в память) | — | `php Rita/tools/rita-chat.php` (с `RITA_AUTOSYNC=off`) | — |
| Разбор текста (правки) | `RitaTextEntities::frames` — однородное сказуемое, отрицание `word.negation` | `99-brain-process-links.sql` | — | `rita-text-entities` |
| Догоняющая схема памяти | `RitaMemory::catchUpColumns` (ALTER TABLE ADD COLUMN при загрузке) | — | — | — |
| Архитектуры программ | `Rita/brain/competences/code/src/RitaCodePlan.php` (любая архитектура из данных), `RitaCodeUnderstand::features` (`arch:<id>`, `arch_chosen`) | `Rita/brain/competences/code/kb/00-schema.sql` (`rc_code_arch_probe`), `70-rules.sql` (records — `entity !arch_chosen`), `75-arch-ds*-N.sql` (DeepSeek) | `php Rita/tools/code-arch-check.php <файл>` | `Rita/tests/rita-code.test.mjs` |
| Конвейер | `tools/conveyor/rita-domains/solo.mjs` (пауза по квоте, сторож диска), `tools/integrate/dedupe-process.py` | задания `tasks/dk*-N.md`, `dk2*`, `dk3*`, `lex1-*`, `ds*-N.md`, `gaps-academy.md` | — | — |
| Права исполнителей | `tools/conveyor/opencode-permissions.json` (проверочные инструменты разрешены) | — | — | — |

## 2. Процессы в картине мира (D-295r, раздел 2–4 документа 60)

- `rita_process_link (process, rel, target)`: `is_a` (род, до 20 схем `proc:a_*`), `concept`, `event`, `law`, `part_of`,
  `causes`, `enables`, `prevents`, `opposite`. `rita_process_map` — отображение величин на схему (`object.q`, `object.q_limit`…).
  `rita_state_trans` — состояния сущности и переходы (наследуются видами).
- `RitaProcessAbstract`: `ancestors`, `schemas`, `descendants`, `common`, `analogy`, `mapping`, `signature` (выведенная схема
  по правилам `abstract.sig`), `audit`, `entityDynamics`, `consequences`, `find` (процесс по названию).
- В разговоре: «Что общего у X и Y?», «Что бывает с X?», «К чему приводит X?», «Проиграй: …», «Что ты помнишь о процессах?».
- Данные Luna: 656 процессов, 46 сред, 126 постоянных (после dk2), дальше — dk3. Дубли процессов при слиянии —
  `python3 tools/integrate/dedupe-process.py` (владелец — предметная дорожка, повторы в карантин
  `Rita/kb/doubts/quarantine/dynamics-duplicate-process.sql.off`).
- Открыто: 64+ заметки сверки «по устройству — …, а среди родов нет» (признак `rule_self_add` слишком общий — E-27);
  разбор — задание dk2abs-2 (сделано Luna, не разобрано руководителем).

## 3. Плеер воображения (раздел 6 документа 60)

Прямой путь: текст → `RitaProcessScene::build` → `RitaProcessAbstract::compress` (роль обобщается до общего рода примеров,
неполный опыт не пишется) → `rita_abstract_mem`. Обратный: `RitaPlayer::play` — memory → concrete → dynamics → space
(`RitaProcessScene::layout`, теперь public) → model3d (каркас `RitaImagine::objectOf`, изделие `RitaRepr::product`) → animate
(сцена `rita-imagine/1`, движение `track`). Открыто: L-76 (нет каркаса у троса, камня — сцена без образа).

## 4. База смысла произведений (раздел 7 документа 60)

Слово владельца: хранить не текст, а суть кодами; из кодов — обратно в текст на любом языке, в 3D, в ответы; суть
формировать **из полного текста правилами**, а не записывать готовые пересказы (задания gb сняты).

Ход `RitaGist::read` (по порядку):
1. `RitaTextEntities::read` — сущности и кадры предложений; эпизоды — абзацы (`ep`).
2. На кадр: деятель, действие (`act:*`, иначе `verb:лемма`), объекты (не больше 2), участники с ролью по падежу
   (`caseRole`, таблица `rita_case_role`: предлог × падеж × признак сущности → роль; источник «по Плутарху» — `source`).
3. Правила скрытых ролей: цель «чтобы» (`word.purpose`, связь не root/conj); объектный контроль (`verb.object_control`:
   «попросила кошку поймать») и субъектный («стал ждать»); однородное сказуемое; неопределённо-личное («рассказывают» —
   `how=indef`); местоимение с предлогом не подлежащее; имя по маркеру («по имени», `name.marker`, имя без предлога);
   «он» — последнее имя-деятель; рамка (`gist.frame`: время, единицы) не деятель; принцип B («дала ей»); слово без
   уточнения — общее понятие (`sentenceRefs`); соседние имена — одно; имена одной основы — одно (`nameAliases`).
4. Внимание для пустого деятеля (`recover`): значимость × близость × сходство действий; итог сверяется с правилом
   `agent.prev` (`rita_gist_rule`; активируется при 90 % на 20 случаях — веса → правило).
5. Значимость: упоминания × конкретность (`spec`: виды/10) × рамка (`frameWeight`); герой — имя или живое (`animate`).
6. Оценка факта × доверие (`text` 1 … `attend` 0,6, `indef` 0,3); ключевой факт эпизода (`is_key`); вектор по осям ролей.

Декодирование: `tell` (ключевые факты главных эпизодов; `codes` — язык-независимо; `en` — слоя нет, L-75), `expand`
(эпизод полностью), `answer` (hero, where, why, end, lesson, what; вопрос — частичный вектор, `attend`), `factText`
(источник вводным оборотом, связка — творительный, один зависимый глагол, флаг `assumed`).

Мерила: `php -d memory_limit=3G Rita/tools/gist-eval.php [--show]` — охват сути по описаниям тем каталога Академии
(только оценка): исходно 53,4 %, после правил ~53 % при более строгом мериле; герой — лицо в 9–10 из 31 темы с именем в
заголовке. Ограничитель — разбор предложения (L-74). Пробелы картины мира — `gist-gaps.php` (2187 слов, 200 самых частых —
задания lex1).

## 5. Намерение кодом и свободный разговор (раздел 8 документа 60)

`RitaIntentCode::encode` → код `{act, obj, q, ref}` (опечатка исправляется `RitaWord::correct`), `match` (веса каркасов +
выученная поправка `rita_intent_learn`, исключающие веса, обязательные оси), `understand` (порог, журнал `rita_intent_log`),
`learn` (перцептрон по ответу на уточнение). `RitaThink::gistTalk`: оболочка и опечатки — `RitaComprehend::intent`;
ссылки — название произведения в реплике (база смысла, `rita_book`, `rita_reading`), указание (`gist.pron`), герой
произведения разговора; несколько просьб — по частям (`gist.and`); почти равные каркасы — вопрос «Уточни: … или …?»
(рабочая память `gist_ask`), ответ человека учит веса; допущения проговариваются.

## 6. Компетенция «Программирование»: короткий код → полный проект

Слово владельца: знание — опыт, по которому короткий код разворачивается в полную систему. Архитектура — данные:
`rc_code_arch`, `rc_code_part` (части на языке сущностей с местами шаблона, роль `cli|main|app` — вход), `rc_code_word`
(основы слов вида `arch`), `rc_code_rule` (n < 30: `arch:<id> entity` → `arch=<id>`), `rc_code_arch_probe` (пробы).
Планировщик собирает любую такую архитектуру (`RitaCodePlan::make`). Проверка — `code-arch-check.php`: по каждой пробе
проект на python, javascript, php: выбрана архитектура, синтаксис, тесты прошли. DeepSeek (ds1–ds6) пишет 18 архитектур:
queue, workflow, ledger, stock, ranking, booking, loans, voting, budget, quiz, history, cache, schedule, routes, pipeline,
events, turns, habits. Влито как есть; проверить каждый файл `75-arch-*.sql` проверкой, упавшие — в карантин.

## 7. Конвейеры

- Luna: `node tools/conveyor/rita-domains/solo.mjs --name=<имя> --worktree=<папка> --model=openai/gpt-5.6-luna --timeout=50 <дорожки…>`;
  копии — `~/Desktop/mir_web-worktrees/<имя>`; ход — `tasks/logs/solo-<имя>.json`, отметки `.done/.failed`; стоп — файл
  `tasks/logs/solo-<имя>.stop`. Пауза по квоте (30 мин, до 8 раз) и сторож диска (< 3 ГБ — пауза 10 мин) — в `solo.mjs`.
- Приёмка: `git merge world/<ветка>` (документы — объединяющим слиянием: временно `*.md merge=union` в
  `.git/info/attributes`), `dedupe-process.py`, `dynamics-check`, `world-check`, тесты; копии слитых дорожек удалять
  (`git worktree remove --force`) — диск переполнялся (L-81).
- Ожидание процессов — по PID или `ps -axo command | grep -c '^node tools/conveyor/rita-domains/solo.mjs'`, не `pgrep -f`
  внутри `bash -c` (находит себя, L-80).
- Временные базы проверок удаляются вместе с `-wal`/`-shm` (L-81); старые: `find "$(php -r 'echo sys_get_temp_dir();')" -maxdepth 1 -name 'rita-*' -mmin +10 -delete`.

## 8. Нейросетевой слой как элемент системы — спецификация (сделано: `Rita/brain/neural`, D-297r)

Слово владельца: нейросетевой слой нужен — не основа, а элемент общей системы. Оценка предложения Grok: взять
подчинённость, статус не выше `hypothesis`, журнал, версию, бюджет, работу без слоя, тесты запретов; изменить:

1. **Единый договор `RitaNeural`** (новый класс): `ask(purpose, request, budgetMs) → {hypotheses: [{value, confidence}],
   source: 'модель@версия', status: 'hypothesis', raw, ms}`. Методов записи в знания нет вовсе (проверка — тест, который
   ищет в файле класса записи в таблицы знаний).
2. **Повторяемость через журнал-кэш**, а не seed: `rita_neural_call (id = хеш(модель, версия, назначение, запрос), …,
   ответ)`; тот же запрос — записанный ответ. Это же — аудит.
3. **Поставщики по порядку**: свои обученные части (быстро, локально): поиск по прошлым кодам `rita_intent_log` (ближайшие
   соседи), перцептрон `rita_intent_learn`, внимание `rita_attn`, векторы `RitaVector`; затем внешняя модель (`RitaModel`
   через `AiProvider` или команда `RITA_NEURAL_CMD`: JSON на вход, JSON на выход) — только в бюджете времени.
4. **Проверка символьным ядром по назначению**: `intent` — гипотеза допустима, только если у каркаса есть обязательные оси;
   `typo` — исправленное слово есть в словаре; `role` — роль совместима с падежом (`rita_case_role`); `fact` — связь проходит
   законы `rita_rel_law`; `phrase` (формулировка ответа) — **обратный разбор**: текст модели разбирается своим парсером в
   коды и сравнивается с фактами; не совпало — отвергнуть.
5. **Доверие по источнику**: `rita_neural_trust (source, purpose, proposed, accepted, rejected)`; доля подтверждённых
   решает, спрашивать ли источник (как T9 у учителя, `RitaTeacherCheck`).
6. **Конфликт** символьного и гипотезы — не тихое «символьное победило»: запись в сомнения (`rita_doubt`), в ответе —
   «предполагаю…» или вопрос.
7. **Выключатель** `rita_order neural.on` / `RITA_NEURAL=off`; тест: с выключенным слоем ответы эталона не хуже.
8. Места: намерение (нет каркаса или ничья) → гипотеза; разбор (низкая уверенность) → кандидаты ролей; кандидаты правил
   и связей → `candidate` → проверка на эталонах → активация с откатом (`RitaLearnStep`); формулировки → обратный разбор.

## 9. Последние правки, не проверенные тестами

- `RitaIntentCode`: исправление опечатки в `encode`, `learn`, выученная поправка в `match`.
- `RitaThink::gistTalk`: `RitaComprehend::intent` для оболочки, несколько просьб, уточнение и обучение, допущения.
- `RitaGist`: `$assumed`, падежные роли, источник вводным оборотом.
- `RitaMemory::catchUpColumns` — затрагивает загрузку любой памяти: проверить на MySQL (`SHOW COLUMNS`) и на старой базе.
- Живой разговор проверен вручную: «Вот тебе сказка: …», «Слушай, а можешь перескжи её коротко и скажи, кто там главный
  герой?» (два ответа), «Зачем Иван поехал в город и чем всё кончилось?» (два ответа), «Расскажи о кошке» — не перехват.

## 10. Что делать дальше (по приоритету)

1. Проверки раздела 0; починить упавшее; принять dk3, lex1, ds1–ds6 (каждый `75-arch-*.sql` — `code-arch-check`).
2. Разбор предложения по группам ошибок `gist-debug` (L-74): приложение имени («студент Раскольников»), страдательный
   оборот, однородные подлежащие, «у + род.» как место, исправление опечаток в имена народов («греки» → «грелки», L-78).
3. `RitaNeural` по разделу 8, сначала поставщики-свои (ближайшие соседи по журналу кодов) и тесты запретов.
4. Слой английского языка для декодирования кодов (L-75).
5. Каркасы по роли процесса для плеера (L-76).
6. Набор тестов на шумную разговорную речь (оболочки, опечатки, несколько просьб, уточнения) — по замечанию Grok.
7. Полный прогон тестов и world-check с пробами; заливка `git push origin main` — владелец.

Номера: решения D-295r (этот блок), опыты E-25…E-30, ограничения L-72…L-82 (L-82 — догоняющая схема, см. ниже).

| L-82 | Новая колонка в существующей таблице ломала развёрнутую память («table … has no column named ep»): `CREATE TABLE IF NOT EXISTS` колонки не добавляет | исправлено: `RitaMemory::catchUpColumns` при загрузке знаний; проверить на MySQL |
