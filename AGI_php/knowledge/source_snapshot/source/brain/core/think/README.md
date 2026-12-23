# Цикл мышления — RitaThink

Одна точка входа для любой реплики: `(new RitaThink($memory))->think($session, $text)`. Класс
[`RitaThink.php`](RitaThink.php) держит только свойства, конструктор и список частей; каждая часть — файл-трейт PHP
в подпапке по смыслу: какое действие она выполняет и какое решение принимает. Методы — части одного класса
(общие свойства, `$this`), поэтому вынос не менял поведение (D-297r, журнал `Rita/docs/MOVES.json`, M-3).

Порядок стадий — [07-THINKING](../../../docs/07-THINKING.md): восприятие → слово → предложение → связывание →
компетенция → осмысление → ход → смысловой план → порождение → опыт.

| Папка | Что решает |
| --- | --- |
| `cycle/` | вход и одна мысль: разбить реплику, понять, выбрать ход по таблицам ветвлений |
| `memory/` | рабочая память разговора |
| `answer/` | ответ на вопрос: что это, почему, чем похоже |
| `reasoning/` | размышление, системы, планы и процессы, места и цели |
| `learning/` | обучение со слов человека |
| `perception/` | зрение, образ, масштаб и смысл слова |
| `speech/` | свободная речь: живая формулировка ответа от советчика под проверкой ядра (`speech/RitaThinkVoice.php`, D-306r) |
| `commands/` | команды (сцена процесса, абстракция, чтение текста) и разговор о произведении с советчиком |
| `mind/` | сторожа понимания и речи, осознанность, знание сеанса (спецификации `Rita/fable-vsemogushchiy`, D-390p) |

| Файл | Что решает | Строк | Методы |
| --- | --- | --- | --- |
| [`answer/RitaThinkDescribe.php`](answer/RitaThinkDescribe.php) | Что это такое и как сказать: определение, место, связи, перечни, события | 374 | structureFallback, notKnown, wordMeaning, graphConcept, relationSpeechKind, relationListClaims, relClaims, nextOffer, dimsText, genderOfConcept, togetherClaims, sayAs, describe, ev, roleClaim, effectsClaim, whenceClaim, placeClaim, exprText, flat |
| [`answer/RitaThinkExplain.php`](answer/RitaThinkExplain.php) | Почему и чем похожи: объяснение, цепочка родов, сравнение, аналогия, догадка, второе мнение | 287 | analogyClaim, guess, secondThought, explainClaim, explainChain, explainIsa, compareClaims, derive |
| [`answer/RitaThinkQuery.php`](answer/RitaThinkQuery.php) | Ответ на вопрос по графу мира: вид вопроса → утверждения | 1086 | query |
| [`commands/RitaThinkCommands.php`](commands/RitaThinkCommands.php) | Команды: сцена процесса, абстракция и плеер, продолжение сцены, чтение текста | 184 | processSceneCommand, abstractCommand, sceneFollowup, readTextCommand |
| [`commands/RitaThinkGist.php`](commands/RitaThinkGist.php) | разговор о произведении через базу смысла и советчик — нейросетевой слой (D-297r) | 140 | neural, gistTalk |
| [`cycle/RitaThinkEntry.php`](cycle/RitaThinkEntry.php) | Вход цикла: реплика целиком → части → ответ; решение задачи текста пониманием | 304 | think, thinkReply, comprehension, solveText, thinkSegments, utterance |
| [`cycle/RitaThinkOne.php`](cycle/RitaThinkOne.php) | Одна мысль: понять реплику, выбрать ход по таблицам ветвлений, собрать ответ | 766 | thinkOne, scope, listCommon, facts |
| [`learning/RitaThinkLearn.php`](learning/RitaThinkLearn.php) | Обучение в разговоре: «X — это Y», связи со слов человека, тест, урок, глаз | 302 | quiz, countForm, teach, learnLinkTold, learnIsa, learnEye, eyeLearn |
| [`memory/RitaThinkDialog.php`](memory/RitaThinkDialog.php) | Живой разговор: что собеседник сказал о себе, поставить задачу, открытый вывод, честный отказ |
| [`memory/RitaThinkMemory.php`](memory/RitaThinkMemory.php) | Рабочая память разговора: что сказано, о ком, оценка человека, причины | 133 | aboutPerson, contentLemmas, causeMemory, verdict, told, topicOf, wmGet, wmSet |
| [`perception/RitaThinkScale.php`](perception/RitaThinkScale.php) | Масштаб и смысл слова: слой собеседника, та же величина, контекст значения | 122 | inScale, scale, scaleOf, scaleShift, sameQuantity, senseContext |
| [`perception/RitaThinkVision.php`](perception/RitaThinkVision.php) | Зрение и образ: кадр → сцена смысла, ядро образов, воображение | 119 | seenName, seenObj, npProps, seeToScene, see, shapeCore, imagine |
| [`reasoning/RitaThinkMind.php`](reasoning/RitaThinkMind.php) | Размышление: «что ты думаешь о…» — факты, связи, вывод | 544 | mindFacts, mind |
| [`reasoning/RitaThinkPlaces.php`](reasoning/RitaThinkPlaces.php) | Места и цели: кто где бывает, зачем ходят, роли учреждения | 283 | placeWho, visitGoal, learnVisitTold, placeByGoal, learnProcessTold, visitText, modelRoles, placeActs |
| [`reasoning/RitaThinkPlan.php`](reasoning/RitaThinkPlan.php) | Задачи и процессы: план шагов, что с предметом делают, последствия действия, варианты | 489 | undergoAsk, problemAsk, planTask, narrativeSteps, planAct, planFor, actPhrase, learnSolutionTold, processAsk, actionConsequence, optionsAsk |
| [`reasoning/RitaThinkSystems.php`](reasoning/RitaThinkSystems.php) | Системы: из чего состоит, что нужно для цели, что будет без элемента | 596 | systemAsk, sysName, systemAnswer, titleIn, orList, andList, needQty, goalWords, needWord |
| [`mind/RitaThinkGuard.php`](mind/RitaThinkGuard.php) | Сторожа понимания и речи (fable-vsemogushchiy, D-390p): покрытие слов вопроса, рамка смысла, арбитр при незнании, вопросы с квантором, три вида «не знаю», форма ответа, план речи, запрет пустого ответа | — | guardQuery, frameApply, mindQuant, unknownKinds, speechPlan, shapeStrip, shapeApply, offerFits, ellipsisByFrame, theyEntities |
| [`mind/RitaThinkAware.php`](mind/RitaThinkAware.php) | Осознанность: запись основания хода, вопросы «откуда знаешь», «насколько уверена», «почему так ответила», операции над своим ответом, ответы о себе из состояния системы | — | basisSave, basisAnswer, metaOp, awareGate, awareAfter |
| [`mind/RitaThinkTold.php`](mind/RitaThinkTold.php) | Знание сеанса со слов человека: связи о незнакомом слове, ответ из них, пересмотр с отчётом | — | toldStore, toldAnswer, toldRevise |
| [`mind/RitaThinkKnow.php`](mind/RitaThinkKnow.php) | Разговор по базе знаний из прочитанного (D-394p): вопрос о названной сущности базы — карточка, путь к открытию, суть идеи, автор, годы, что раньше; правила вопросов — `rita_know_ask` |
| [`mind/RitaThinkText.php`](mind/RitaThinkText.php) | Смысл текста в разговоре (D-392p): узнаёт текст в реплике («Прочитай текст: …», кавычки, рассказ и вопрос о нём), кодирует его в базу смысла и отвечает из смысла — о чём, кто что сделал, где, зачем и почему, чем кончилось, смысл предложения по ролям | — | textGate |
| [`mind/RitaThinkSeekAnswer.php`](mind/RitaThinkSeekAnswer.php) | Сборка ответа из графа утверждений исследования в `rita-answer/1` (f10-4-1): истинность (s, c) по независимым свидетельствам, главное утверждение, оговорки, альтернативы, блок источников и фразы происхождения `rita_provenance_say` | — | build, assemble |
| [`mind/RitaThinkSeek.php`](mind/RitaThinkSeek.php) | Точка входа цикла для ответа с происхождением (f10-4-1): `seekAnswer` собирает `rita-answer/1` по пробелу знания и пишет след мысли; шлюз «пробел знаний» (f10-4-3): при общем «связи нет» вместо «не знаю» заводит пробел исследования и запускает план Ф10-L1 — `seekGap`, `lastSeek`, `seekPlan`, `seekSpeech`; шлюзы «вопрос без ответа» `seekAsk` (поиск, чтение, сверка, другие значения) и «среда вопроса» `seekMedium` | — | seekAnswer, seekGap, seekAsk, seekMedium, lastSeek |
| [`mind/RitaThinkMedium.php`](mind/RitaThinkMedium.php) | Среда вопроса (L-298m, D-477m): уточнение реплики («в промышленности») → области картины мира; среда понятия — его области; не пересекаются — другое значение слова, знание из чужой среды не отвечает (шлюз `seekMedium`) | — | contexts, conceptDomains, overlap, stems |
| [`mind/RitaThinkSeekHonest.php`](mind/RitaThinkSeekHonest.php) | Честные формулировки низкой уверенности и отказа искать (f10-4-2): причина сомнения, план проверки по устройству свидетельств и формулировка отказа «что знаю сама и почему не ищу»; слова — `rita_order` `research.answer` | — | low, why, plan, lowText, planTail, refusal |
| [`mind/RitaArbitrator.php`](mind/RitaArbitrator.php) | Арбитр прочтений (Rita/ai-engineer/02, 13): двухфазное соревнование входных шлюзов — проба каждого чтения в SAVEPOINT с откатом, счёт покрытия содержательных слов, запрет обучения на вопросе и самоцитирования, честная неоднозначность; веса — данные `rita_order` | — | add, decide, commit, run, probe |

Самые длинные части — `answer/RitaThinkQuery.php` (один метод `query`, ответ по виду вопроса) и
`cycle/RitaThinkOne.php` (`thinkOne`): следующий шаг — разделить их по видам вопроса и ходам (L-84).
| `mind/RitaMindHooks.php` | точки подключения мышления (D-518m): модули, написанные Ритой по шифрам (`Rita/learn/mind`), вызываются на стадии reply; учёт пользы и ошибок, три ошибки подряд — выключение; данные `rita_mind_hook` |
