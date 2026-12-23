# Порождение речи — зона Брока

Смысловой план → фраза: реплика, ответ, рассказ ([08-GENERATION](../../../docs/08-GENERATION.md)).

| Файл | Что делает |
| --- | --- |
| [`RitaAsk.php`](RitaAsk.php) | Внедряемый провайдер свободной беглости для символического разума. |
| [`RitaDiscourse.php`](RitaDiscourse.php) | Связность ответа: формулы без повторов подряд (спецификация 71); повторы подлежащего убирает план речи. |
| [`RitaSpeechWords.php`](RitaSpeechWords.php) | Слова разговора из лемм по правилам словообразования: приставка + корень + суффикс + окончание; тема в падеже (86-TALK-RULES, раздел 8) |
| [`RitaSpeak.php`](RitaSpeak.php) | Порождение (08-GENERATION): пункт смыслового плана → конструкция предложения → леммы → формы слов → текст. |
| [`RitaSpeechPlan.php`](RitaSpeechPlan.php) | Отбор и ранжирование утверждений, формы объёма и устранение повторов сущностей; правила в `rita_speech_plan` и `rita_speech_volume`. |
| [`RitaDiscoursePlan.php`](RitaDiscoursePlan.php) | Смысловой план ответа (f9-3-1): части главное → обоснование → детали → оговорки → следующий шаг и объём по намерению; правила `rita_discourse_plan` и `rita_discourse_volume`. |
| [`RitaComposeText.php`](RitaComposeText.php) | Абзацы и связность (f9-3-2): сборка предложений в абзацы по частям плана, связки `rita_discourse_link`, без повторов, ритм предложений `discourse.rhythm`, пунктуация правилами `rita_discourse_punct`. |
| [`RitaComposeStyle.php`](RitaComposeStyle.php) | Регистр и стиль (f9-3-3): обращение на «ты», тон по теме (technical/talk), термины с пояснением при первом упоминании, единицы СИ и числа по правилам; данные `rita_style_rule` и `rita_order` `style.number`. |
| [`RitaReverseVerify.php`](RitaReverseVerify.php) | Обратная самопроверка речи (f2-4-3): чтение своего ответа заново, сверка чисел, единиц и маркеров догадки с планом и откат к прямому слоту при дефекте; данные `rita_reverse_verify`. |
| [`RitaComposeVerify.php`](RitaComposeVerify.php) | Обратная проверка собранного текста против плана (f9-3-4): 100 % утверждений плана читаются в ответе, согласование форм по `rita_agree`; порог `rita_order` `verify.overlap`, включение `guard discourse_verify`. |
| [`RitaStory.php`](RitaStory.php) | Рассказ по фактам и связям снимка базы знаний. |
| [`RitaUtterance.php`](RitaUtterance.php) | Конструкция любой реплики (rita-utterance/1, D-257r): понимание не только задачи. Из разбора предложения (дерево |
| [`RitaAnswer.php`](RitaAnswer.php) | Сборщик богатого ответа rita-answer/1 (f9-4-1): результат мышления → блоки text, list, table, chart, formula, model3d, code, sources, thought; вид и порядок — данные `rita_answer_block`. |
| [`RitaAnswerBlocks.php`](RitaAnswerBlocks.php) | Форма блоков ответа (f9-4-1): реестр видов `rita_answer_block`, проверка полноты блока и слова сборки `lang.answer`. |
| [`RitaAnswerForm.php`](RitaAnswerForm.php) | Правила выбора формы ответа (f9-4-2): свод `rita_answer_form_rule` — пороги форм, текстовые правила начала (да/нет, число первым), подсказка отрисовки (таблица, заголовки). |
| [`RitaAnswerVoice.php`](RitaAnswerVoice.php) | Деградация ответа в связный текст для голоса (f9-4-2): блоки `rita-answer/1` → один текст, все числа сохранены, свёрнутый ход мысли пропускается. |
| [`RitaAnswerVsLlm.php`](RitaAnswerVsLlm.php) | Слепое сравнение ответа с внешней моделью (f9-4-4): судья оценивает документ по рубрике (правильность, полнота, ясность, оформление), не зная чей он; критерии — данные `rita_answer_vs_llm_rule`, набор — `Rita/exam/answer-vs-llm.json`. |
| [`RitaSolutionPhrases.php`](RitaSolutionPhrases.php) | Фразы развёрнутого решения (f5-4-4): подсказки, названия этапов хода мысли и служебные слова — строки `rita_solution_phrase`, загрузка, кэш по поколению таблицы и подстановка мест. |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
