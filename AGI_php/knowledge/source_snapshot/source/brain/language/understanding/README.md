# Понимание речи — зона Вернике

Слова → предложение → конструкция смысла: синтаксис, роли, намерение, суть текста ([39-COMPREHEND](../../../docs/39-COMPREHEND.md)).

| Файл | Что делает |
| --- | --- |
| [`RitaAmbiguity.php`](RitaAmbiguity.php) | Разрешение неоднозначности текста по известным сущностям снимка. |
| [`RitaBoard.php`](RitaBoard.php) | Лист разбора реплики (Rita/docs/39-COMPREHEND.md, раздел 10): общая рабочая память одной реплики. Текст разбирается |
| [`RitaClause.php`](RitaClause.php) | Дерево сложного предложения (Ф9-L2, f9-2-1): части по подчинительным союзам и относительным словам (изъяснительные, определительные, обстоятельственные — условные, уступительные, причинные, целевые, временные, местные, сравнительные), однородные члены, обособления (причастный и деепричастный обороты) и вводные слова; слова и виды — `rita_clause_marker`, `rita_intro_word`, `rita_clause_kind`. |
| [`RitaClauseSemantics.php`](RitaClauseSemantics.php) | Смысл части предложения (Ф9-L2, f9-2-2; контракт `rita-dialogue-semantics/1`): участники с ролями и рамкой предиката, область отрицания и кванторов, модальность, время и вид; слова и нормы — `rita_frame_role`, `rita_semantic_marker`, `rita_verb_aspect`. |
| [`RitaContextLink.php`](RitaContextLink.php) | Связь с контекстом разговора (Ф9-L2, f9-2-3): местоимения и указания на прежние сущности по `rita_board`, эллипсис короткой реплики, тема и рема, пересчёт «а если в два раза больше?», лучшее чтение с весами альтернатив; слова и веса — `rita_context_pronoun`, `rita_context_scale`, `rita_context_cue`, `rita_context_weight`. |
| [`RitaCompose.php`](RitaCompose.php) | Исследование состава (Rita/docs/39-COMPREHEND.md, раздел 14): база «в объёме». Обычная картина мира плоская — || [`RitaComprehend.php`](RitaComprehend.php) | Понимание как конструкция (Rita/docs/39-COMPREHEND.md): реплика человека → намерение → конструкция (сущности, роли, |
| [`RitaConnect.php`](RitaConnect.php) | Коннекторы представлений (Rita/docs/39-COMPREHEND.md, раздел 3): одна сущность — много представлений в слоях. |
| [`RitaExtract.php`](RitaExtract.php) | Понимание текста (Rita/docs/27-UNDERSTANDING.md): разобранное предложение (RitaSentence) → связи картины мира. |
| [`RitaKnow.php`](RitaKnow.php) | Декодер смысла в базу знаний ([78-KNOWLEDGE-SORT](../../../docs/78-KNOWLEDGE-SORT.md), D-393p): факты базы смысла → сущности, свойства, события на шкале времени, утверждения, путь к знанию, сортировка по смыслу и предметной области; правила — `rita_know_rule` |
| [`RitaKnowBase.php`](RitaKnowBase.php) | Чтение базы знаний из прочитанного: карточка сущности, шкала времени, путь к знанию, полка области |
| [`RitaHomonymSense.php`](RitaHomonymSense.php) | Омонимы между клаузами (Rita/ai-engineer/02, закон 4 С4-7): контрастные части одного слова, выбор смысла по локальному окну клаузы через `RitaWorld::senseFeatures`, ответ о различии/тождестве и развилка уточнения. |
| [`RitaGist.php`](RitaGist.php) | База смысла (Rita/docs/60-PROCESS-ABSTRACTION.md, раздел 7, D-295r). Слово владельца: не хранить произведение как оно; смысл текста разговора (D-392p): о чём он, смысл предложения по ролям, вопрос по ролям и причина |
| [`RitaGistLinks.php`](RitaGistLinks.php) | Межпредложные причинные, условные и временные рёбра между фактами базы смысла; сигналы — `rita_gist_link_cue`. |
| [`RitaIntentCode.php`](RitaIntentCode.php) | Намерение кодом (Rita/docs/60-PROCESS-ABSTRACTION.md, раздел 8, D-295r). Слово владельца: леммы — слой предсортировки; |
| [`RitaMeaning.php`](RitaMeaning.php) | Смысл прочитанного текста (Rita/docs/27-UNDERSTANDING.md, раздел «Смысл»): не слова и не символы, а содержание. |
| [`RitaParse.php`](RitaParse.php) | Разбор рассказа в три варианта (D-183m): учитель раскладывает свой рассказ в псевдокод, Рита — своим разбором, |
| [`RitaRestore.php`](RitaRestore.php) | Восстановление смысла предложения (Rita/docs/46-RESTORE.md, D-265m): в предложении нет одного–трёх слов (пропуск в |
| [`RitaRestoreCorpus.php`](RitaRestoreCorpus.php) | Корпус восстановления (Rita/docs/46-RESTORE.md, D-265m): что Рита прочла сама — книги book/, лекции Академии |
| [`RitaRestoreDrill.php`](RitaRestoreDrill.php) | Упражнения восстановления (Rita/docs/46-RESTORE.md, D-265m): Рита сама портит свои предложения — прячет одно–три слова |
| [`RitaTalkGraph.php`](RitaTalkGraph.php) | Разговорная память: сказанное как связи с отрицанием, ссылки «он», «это» (спецификация 71) |
| [`RitaReplySense.php`](RitaReplySense.php) | Смысловой разбор реплики до выбора обработчика: намерения, главное, вид вопроса, тема (спецификация 71) |
| [`RitaDialogueSemantics.php`](RitaDialogueSemantics.php) | Консервативный адаптер `RitaReplySense` к контракту документа 88 с явными неразрешёнными полями. |
| [`RitaDialogueRuleMatcher.php`](RitaDialogueRuleMatcher.php) | Предварительный просмотр совпадений правил по переданным смысловым признакам; все кандидаты и недостающие признаки сохраняются. |
| [`RitaDialogueFactProjector.php`](RitaDialogueFactProjector.php) | Предварительные признаки вида вопроса из адаптированного разбора и просмотр кандидатов правил с указанием источника. |
| [`RitaDialogueRoute.php`](RitaDialogueRoute.php) | Смысловой маршрут реплики (Ф9-L2, f9-2-4; Rita/docs/89 §5): признаки из живой реплики (действие, вид вопроса, полярность и область, отношение) → проверенные правила `rita_dialogue_semantic_rule` (`status = verified`) → вид хода; подключён к `RitaThink` и `RitaSocial`, слова и разметка — `rita_dialogue_question_form`, `rita_dialogue_preference`, `rita_dialogue_act_marker`, `rita_dialogue_option_marker`, `rita_dialogue_kind_act`. |
| [`RitaRoles.php`](RitaRoles.php) | Роли вопроса (Rita/docs/28-THINKING-ROLES.md, раздел 2): вопрос — это действие, у которого один участник спрошен. |
| [`RitaScale.php`](RitaScale.php) | Слои масштаба контекста (Rita/docs/39-COMPREHEND.md, раздел 13). Сущность — контейнер: пустой или наполненный |
| [`RitaSense.php`](RitaSense.php) | Значение многозначного слова по контексту (Rita/docs/25-MIND.md, раздел 4.7): у слова несколько понятий — «сила» |
| [`RitaSentence.php`](RitaSentence.php) | Предложение (уровни 2–5, 05-SENTENCE): конструкции слов → именные группы → роли → ситуация и её признаки. |
| [`RitaSyntax.php`](RitaSyntax.php) | Правила восприятия предложения (Rita/docs/39-COMPREHEND.md, раздел 2): как части речи связываются между собой. |
| [`RitaTextEntities.php`](RitaTextEntities.php) | Текст → сущности (Т6 трансформера на сущностях, Rita/docs/57-ENTITY-TRANSFORMER.md, раздел 9, D-291r): готовый результат |
| [`RitaFrame.php`](RitaFrame.php) | Рамка смысла реплики (fable-vsemogushchiy, 01; D-390p): содержательные слова и покрытие хода, канон отношения `rita_rel_word` (одно отношение — много слов), квантор вопроса, просьба о форме ответа. |
| [`RitaReadingCandidate.php`](RitaReadingCandidate.php) | Контракт двухфазного чтения реплики (`propose`/`execute`) и обёртка старого шлюза кандидатом (`RitaReadingGate`), расчёт покрытия содержательных токенов (`RitaReadingCoverage`) для арбитра прочтений. |
| [`RitaMorphAnalysis.php`](RitaMorphAnalysis.php) | Полный морфологический разбор слова (Ф9-L1, f9-1-1): лемма, часть речи, все граммемы с русскими названиями и ударение; незнакомое слово — разбор по морфемам и аналогии парадигмы с пометкой guess и уверенностью. |
| [`RitaMorphGuess.php`](RitaMorphGuess.php) | Разбор незнакомого слова по морфемам (приставка, корень, суффикс) и аналогии парадигмы (RitaWord::guessLemma): лемма, часть речи, парадигма и уверенность догадки из накопленных опор. |
| [`RitaMorphWordForm.php`](RitaMorphWordForm.php) | Словообразование правилами (Ф9-L1, f9-1-2): значение производного слова из корня и аффиксов по rita_wf_rule_value, когда готового слова нет в словаре — членение на словообразующие морфемы, способ словообразования и шаблон значения. |
| [`RitaNormalize.php`](RitaNormalize.php) | Нормализация ввода (Ф9-L1, f9-1-3): опечатки по клавиатуре и звучанию, латиница вместо кириллицы, разговорные формы, слитно-раздельно по правилам rita_typo_map; каждая правка записана в разбор полем fixed_from. |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
