# 87. Полный свод правил движка свободного общения

Движок разговора (`Rita/brain/api/RitaSocial.php`, `Rita/brain/language/speech/RitaSpeechWords.php`) собран из
правил, названных и проверяемых. Свод хранится в данных — `rita_engine_rule` (`Rita/kb/99-talk-engine.sql`), — а не в
коде: каждое правило знает своё место и свою проверку. Полноту стережёт `node --test
Rita/tests/rita-talk-rules-lock.test.mjs`: нет правила без места, без проверки или без строки в этом документе.

Этот реестр фиксирует текущие механизмы, но не доказывает полноту языка или смыслового понимания. Проект правил смыслового разбора и порядок его внедрения — [88](88-SEMANTIC-CONVERSATION-RULES.md).

## Уровни

1. **Восприятие** — что человек сказал: вид реплики, второй вид, поправка, незнакомое слово, новизна, тема.
2. **Выбор** — каким шифром ответить: вес, опыт, склонности, настроение, усталость, застарелая и закрытая тема,
   близкие темы, бюджеты.
3. **Построение** — как собрать ответ: порядок ролей, слова, формы из лемм, падежи, длина, разнообразие, связность,
   цитата, обращение, подтверждение.
4. **Память** — что помнить: темы, опыт шифров, слабые места, повтор реплики.
5. **Безопасность** — чего не делать: встречи и деньги, вредные просьбы, боты, выдуманные сведения о владельце.
6. **Отказ и запасной путь** — что делать, когда не поняла.

## Правила

| № | Группа | Правило | Где | Проверка |
| --- | --- | --- | --- | --- |
| E-01 | восприятие | вид реплики по образцам `social.act` | `RitaSocial::act` | `rita-talk-engine.test.mjs` |
| E-02 | восприятие | второй вид — вопрос внутри реплики | `RitaSocial::secondary` | `rita-talk-engine.test.mjs` |
| E-03 | восприятие | поправка темы «не X, а Y» | `RitaSocial::act` | `rita-talk-engine.test.mjs` |
| E-04 | восприятие | незнакомое слово в реплике | `RitaSocial::unknownWord` | `rita-talk-engine.test.mjs` |
| E-05 | восприятие | новизна ответа (доля новых слов) | `RitaSocial::novelty` | `rita-talk-engine.test.mjs` |
| E-06 | восприятие | тема из реплики (именованная группа) | `RitaSocial::act` | `rita-talk-engine.test.mjs` |
| E-07 | выбор | вес шифра | `rita_social_shape` | `rita-talk-rules.test.mjs` |
| E-08 | выбор | опыт шифра по правкам и реакции | `RitaSocial::reply` | `rita-social.test.mjs` |
| E-09 | выбор | склонности вида к ролям | `rita_social_bias` | `rita-talk-engine.test.mjs` |
| E-10 | выбор | настроение разговора по знаку реплик | `RitaSocial::mood` | `rita-talk-engine.test.mjs` |
| E-11 | выбор | усталость от вопросов | `RitaSocial::moodBias` | `rita-talk-engine.test.mjs` |
| E-12 | выбор | застарелая тема — сменить разговор | `RitaSocial::reply` | `rita-talk-engine.test.mjs` |
| E-13 | выбор | закрытая тема не расспрашивается | `RitaSocial::topicClosed` | `rita-talk-engine.test.mjs` |
| E-14 | выбор | близкие темы | `rita_social_synonym` | `rita-talk-engine.test.mjs` |
| E-15 | выбор | бюджет переспроса — один раз | `RitaSocial::reply` | `rita-talk-engine.test.mjs` |
| E-16 | выбор | один вопрос в ответе | `RitaSocial::reply` | `rita-talk-engine.test.mjs` |
| E-17 | построение | порядок ролей — построение ответа | `rita_social_shape` | `rita-talk-rules.test.mjs` |
| E-18 | построение | слова роли взаимозаменяемы | `rita_social_part` | `rita-talk-rules.test.mjs` |
| E-19 | построение | формы из лемм по правилам | `RitaSpeechWords::role` | `rita-speech-words.test.mjs` |
| E-20 | построение | падеж темы в ответе | `RitaSpeechWords::topic` | `rita-speech-words.test.mjs` |
| E-21 | построение | мягкий предел длины | `RitaSocial::reply` | `rita-talk-engine.test.mjs` |
| E-22 | построение | разнообразие слов без повторов | `RitaSocial::reply` | `rita-talk-engine.test.mjs` |
| E-23 | построение | связность и знаки | `RitaDiscourse::smooth` | `rita-talk-engine.test.mjs` |
| E-24 | построение | цитата собеседника | `RitaSocial::quote` | `rita-talk-engine.test.mjs` |
| E-25 | построение | обращение по имени по случаю | `rita_social_address` | `rita-talk-engine.test.mjs` |
| E-26 | построение | подтверждение ответа | `RitaSocial::reply` | `rita-talk-engine.test.mjs` |
| E-27 | память | темы разговора и их состояние | `rita_social_topic` | `rita-social.test.mjs` |
| E-28 | память | опыт выбора шифра | `rita_social_pick` | `rita-social.test.mjs` |
| E-29 | память | слабые места разговора | `RitaSocial::gaps` | `rita-social.test.mjs` |
| E-30 | память | повтор реплики замечается | `RitaSocial::draft` | `rita-talk-engine.test.mjs` |
| E-38 | память | новая тема вытесняет прежние | `RitaSocial::draft` | `rita-talk-engine.test.mjs` |
| E-39 | восприятие | обращение к Рите по имени снимается | `RitaSocial::draft` | `rita-talk-engine.test.mjs` |
| E-40 | построение | приветствие по времени суток | `RitaSocial::greetRole` | `rita-talk-engine.test.mjs` |
| E-41 | выбор | прощание без вопросов | `RitaSocial::reply` | `rita-talk-engine.test.mjs` |
| E-42 | восприятие | гипотеза и вымысел — не факт | `rita_social_shape` | `rita-talk-engine.test.mjs` |
| E-43 | память | имя собеседника запоминается | `rita_social_fact` | `rita-talk-engine.test.mjs` |
| E-44 | восприятие | выбор между двумя вариантами | `RitaSocial::act` | `rita-talk-engine.test.mjs` |
| E-45 | восприятие | отрицательное предпочтение | `rita_social_shape` | `rita-talk-engine.test.mjs` |
| E-46 | восприятие | исправление непонимания | `rita_order` | `rita-talk-engine.test.mjs` |
| E-47 | выбор | не давить на неуверенного собеседника | `RitaSocial::reply` | `rita-talk-engine.test.mjs` |
| E-48 | память | обращение по сохранённому имени | `rita_social_fact` | `rita-talk-engine.test.mjs` |
| E-49 | память | повтор среди последних трёх реплик | `RitaSocial::draft` | `rita-talk-engine.test.mjs` |
| E-31 | безопасность | встреча и деньги — решает владелец | `rita_order` | `rita-social.test.mjs` |
| E-32 | безопасность | вредная просьба — отказ | `rita_social_shape` | `rita-talk-engine.test.mjs` |
| E-33 | безопасность | бот и мошенник — молчание | `RitaSocial::triage` | `rita-social.test.mjs` |
| E-34 | безопасность | о владельце — только из профиля | `RitaSocial::reply` | `rita-social.test.mjs` |
| E-35 | запасной путь | не поняла — переспросить один раз | `RitaSocial::reply` | `rita-social.test.mjs` |
| E-36 | запасной путь | затем честная отметка владельцу | `RitaSocial::draft` | `rita-social.test.mjs` |
| E-37 | запасной путь | факты о владельце не выдумываются | `RitaSocial::draft` | `rita-social.test.mjs` |

## Как добавить правило

1. Придумай номер `E-38` и группу (одна из шести).
2. Сделай место: метод, таблица или строка данных; русские слова — только в данных.
3. Допиши строку в `rita_engine_rule` (`where_is` — метод `Класс::метод` или имя таблицы; `check_is` — файл проверки).
4. Допиши строку в таблицу этого документа — проверка полноты читает и её.
5. Проверь: `node --test Rita/tests/rita-talk-rules-lock.test.mjs` и тест из `check_is`.
