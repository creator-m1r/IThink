-- Сборка ответа из графа утверждений исследования в rita-answer/1 (Rita/ai-engineer/37 §4, 36 §4; подорожка Ф10-L4,
-- задача f10-4-1). Фразы происхождения и уверенности, заголовки разделов и шаги хода мысли — строки данных: в PHP
-- только порядок сборки, слова берутся отсюда. Таблицы новые, чужих не трогают.
-- Идемпотентно для SQLite и MySQL: CREATE TABLE IF NOT EXISTS и REPLACE INTO, без условной вставки.

-- Порядковые словари сборки ответа: пределы, подписи разделов и шаги свёрнутого хода мысли.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'research.answer';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.answer', 1, 10, 'max_alternatives', '3', 'сколько других утверждений показывать рядом с главным'),
  ('research.answer', 1, 20, 'max_caveats', '6', 'предел числа оговорок в ответе'),
  ('research.answer', 1, 30, 'caveat_assumption', 'допущение: {x}', 'как произносится допущение утверждения'),
  ('research.answer', 1, 40, 'caveat_condition', 'при условии: {x}', 'как произносится условие истинности утверждения'),
  ('research.answer', 1, 50, 'caveat_applicability', 'область применимости: {x}', 'как произносится область применимости'),
  ('research.answer', 1, 60, 'caveat_open', 'остаётся выяснить: {x}', 'как произносится открытый вопрос утверждения'),
  ('research.answer', 1, 70, 'caveat_contrary', 'есть и противоположное мнение: {x}', 'как произносится опровергающее свидетельство'),
  ('research.answer', 1, 80, 'alternative_prefix', 'возможен и другой ответ: {x}', 'как произносится другое утверждение'),
  ('research.answer', 1, 90, 'source_title', 'Источники', 'заголовок блока источников'),
  ('research.answer', 1, 100, 'caveat_title', 'Оговорки', 'заголовок списка оговорок'),
  ('research.answer', 1, 110, 'alternative_title', 'Другие варианты', 'заголовок списка других утверждений'),
  ('research.answer', 1, 120, 'model_label', 'модель', 'как назвать внешнюю модель, когда имени нет'),
  ('research.answer', 1, 130, 'no_data', 'точных сведений нет, но поиск можно продолжить', 'ответ, когда утверждений нет вовсе'),
  ('research.answer', 1, 140, 'thought_gap', 'замечен пробел знания', 'шаг следа: пробел'),
  ('research.answer', 1, 150, 'thought_claims', 'собраны утверждения с источниками', 'шаг следа: утверждения'),
  ('research.answer', 1, 160, 'thought_verify', 'сверены независимые источники и происхождение', 'шаг следа: сверка'),
  ('research.answer', 1, 170, 'thought_answer', 'главное выбрано по силе и уверенности', 'шаг следа: сборка ответа'),
  -- Низкая уверенность и отказ искать (f10-4-2, 37 §4): порог, причина сомнения, план проверки и код отказа.
  ('research.answer', 1, 200, 'low_c', '0.6', 'уверенность c ниже — ответ с честной оговоркой и планом проверки'),
  ('research.answer', 1, 210, 'max_plan', '4', 'предел числа шагов плана проверки'),
  ('research.answer', 1, 215, 'low_found', 'вот что я нашла: {claim}. Уверена примерно на {pct} %: {why}. Чтобы проверить, нужно: {check}', 'найдено в источниках при низкой уверенности: вариант, процент, причина и план (L-291m)'),
  ('research.answer', 1, 220, 'low_confidence', 'точно не знаю; вероятнее всего {claim}, потому что {why}; чтобы проверить, нужно: {check}', 'честная фраза низкой уверенности: вариант остаётся, причина и план названы'),
  ('research.answer', 1, 230, 'why_single', 'у меня пока только один независимый источник', 'причина сомнения: единственный независимый голос'),
  ('research.answer', 1, 240, 'why_model', 'это только предложение внешней модели, а не проверенные данные', 'причина сомнения: опора — предложение модели'),
  ('research.answer', 1, 250, 'why_conflict', 'источники расходятся между собой', 'причина сомнения: есть опровергающее свидетельство'),
  ('research.answer', 1, 260, 'why_none', 'свидетельств пока мало', 'причина сомнения: мало свидетельств'),
  ('research.answer', 1, 270, 'plan_title', 'Как проверить', 'заголовок плана проверки при отказе искать'),
  ('research.answer', 1, 280, 'plan_source', 'открыть первоисточник и сверить цитату', 'шаг плана: первоисточник и цитата'),
  ('research.answer', 1, 290, 'plan_independent', 'найти второй независимый источник', 'шаг плана: второй независимый голос'),
  ('research.answer', 1, 300, 'plan_norm', 'сверить с нормой или справочником', 'шаг плана: норма или справочник'),
  ('research.answer', 1, 310, 'plan_compute', 'посчитать величину по формулам', 'шаг плана: расчёт величины'),
  ('research.answer', 1, 320, 'plan_model', 'сверить предложение модели с источником или расчётом', 'шаг плана: предложение модели сверяется с источником, число — расчётом'),
  ('research.answer', 1, 330, 'plan_ask', 'уточнить у тебя исходные данные', 'шаг плана: не хватает исходных данных'),
  ('research.answer', 1, 340, 'plan_tail', '— чтобы проверить, нужно: {check}', 'хвост плана, когда честная фраза происхождения уже сказана'),
  ('research.answer', 1, 350, 'plan_sep', '; ', 'разделитель шагов плана'),
  ('research.answer', 1, 360, 'plan_unknown', 'проверить ещё раз', 'шаг плана, когда других шагов нет'),
  ('research.answer', 1, 370, 'refuse_unknown', 'на поиск наложен запрет', 'отказ искать: общий запрет'),
  ('research.answer', 1, 380, 'refuse_person', 'ты просил не искать в открытых источниках', 'отказ искать: запрет человека'),
  ('research.answer', 1, 390, 'refuse_network', 'сейчас нет связи с открытыми источниками', 'отказ искать: нет сети'),
  ('research.answer', 1, 400, 'refuse_safety', 'вопрос опасен по правилам безопасности, поэтому искать не буду', 'отказ искать: опасный вопрос'),
  ('research.answer', 1, 410, 'refuse_nothing', 'своих сведений по этому вопросу у меня пока нет', 'что Рита знает сама при отказе: ничего'),
  ('research.answer', 1, 420, 'refuse_knows', 'что у меня есть по этому вопросу: {claim}', 'что Рита знает сама при отказе'),
  ('research.answer', 1, 430, 'refuse_next', 'если поиск разрешат, я первым делом проверю: {check}', 'что Рита проверит, если поиск разрешат'),
  ('research.answer', 1, 440, 'thought_plan', 'намечен план проверки', 'шаг следа: план проверки');

-- Фразы происхождения (37 §4, 36 §4): код происхождения → шаблон речи. Подстановки {claim}, {n}, {model} делает
-- порядок сборки; сами слова — здесь. verified — постоянная память и проверено; derived — выведено Ритой;
-- found — найдено в источниках и сверено; model_proposal — предложение внешней модели, не доказательство;
-- none — свидетельств нет, есть только версия.
CREATE TABLE IF NOT EXISTS rita_provenance_say (
  key_name VARCHAR(40) NOT NULL,
  n        INTEGER      NOT NULL,
  say      TEXT         NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (key_name, n)
);
DELETE FROM rita_provenance_say;
REPLACE INTO rita_provenance_say (key_name, n, say, note_ru) VALUES
  ('verified', 1, 'по моим данным, {claim}', 'проверено независимыми источниками, состояние corroborated'),
  ('derived', 1, 'я рассчитала: {claim}', 'выведено или рассчитано Ритой'),
  ('found', 1, 'вот что я нашла (источников: {n}): {claim}', 'найдено в источниках и сверено'),
  ('model_proposal', 1, '{model} предполагает, что {claim} — я это не проверяла', 'предложение внешней модели, не доказательство'),
  ('model_answer', 1, '{model} отвечает: {claim}. Я это не проверяла', 'ответ модели не в виде определения — цитатой (D-479m)'),
  ('none', 1, 'точно не знаю, но вероятнее всего {claim}', 'свидетельств нет, есть только версия');

-- Шлюз «пробел знаний» (задача f10-4-3): ход не знает, а вопрос — общее «связи нет» о понятии картины мира; вместо
-- голого «не знаю» заводится пробел исследования и запускается план Ф10-L1 (rita-plan/1, шаблон вида задачи research).
-- Включатель слоя — guard seek; виды пробелов, цель и бюджет плана и фразы речи — строки данных research.seek.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'guard' AND key_name = 'seek';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guard', 1, 145, 'seek', 'on', 'шлюз «пробел знаний»: вместо «не знаю» — план поиска Ф10-L1 и ответ с происхождением (f10-4-3)');

DELETE FROM rita_order WHERE version = 1 AND tbl = 'research.seek';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.seek', 1, 10, 'gap_kinds', 'no_relation|no_count', 'виды утверждений-пробелов, при которых включается план поиска'),
  ('research.seek', 1, 20, 'plan_goal', 'узнать: {subject}', 'цель плана Ф10-L1 для пробела знания'),
  ('research.seek', 1, 30, 'plan_sep', ' → ', 'разделитель названий шагов плана в речи'),
  ('research.seek', 1, 40, 'seek_lead', 'Своих сведений об этом пока нет. План, как узнать: {plan}.', 'ответ при пустом пробеле: план поиска'),
  ('research.seek', 1, 50, 'seek_check', 'Чтобы проверить: {check}', 'проверка после поиска при пустом пробеле'),
  ('research.seek', 1, 60, 'max_plan_show', '7', 'сколько шагов плана называть в речи'),
  ('research.seek', 1, 70, 'plan_seconds', '120', 'бюджет плана Ф10-L1 по времени, секунды'),
  ('research.seek', 1, 80, 'ask_kinds', 'not_parsed|not_understood|unknown_word|word_known|scene_unknown_prop|scene_unknown_at|no_relation|no_count|why_unknown|gate_author', 'вопрос без ответа: виды «не знаю», при которых Рита ищет до уточнения (L-291m)'),
  ('research.seek', 1, 90, 'ask_silent', 'offer|ritual|corrected', 'служебные утверждения, не мешающие поиску'),
  ('research.seek', 1, 100, 'providers', 'wikipedia-ru', 'где искать в разговоре (rita_search_provider)'),
  ('research.seek', 1, 110, 'search_limit', '5', 'сколько результатов поиска смотреть'),
  ('research.seek', 1, 120, 'max_queries', '1', 'сколько запросов на тему (быстрый ответ в разговоре)'),
  ('research.seek', 1, 130, 'read_n', '2', 'сколько найденных страниц читать'),
  ('research.seek', 1, 140, 'term_pos', 'NOUN', 'части речи, которые становятся темами поиска'),
  ('research.seek', 1, 150, 'intent_terms', 'стоить:цена|весить:масса|изобрести:изобретение', 'глагол-намерение → тема поиска'),
  ('research.seek', 1, 160, 'max_terms', '3', 'сколько тем в одном запросе'),
  ('research.seek', 1, 170, 'stem_len', '5', 'длина основы при сравнении заголовка с незнакомым словом'),
  ('research.seek', 1, 180, 'main_kinds', 'definition|model_proposal', 'виды найденных утверждений, которые Рита говорит вслух (L-298m): определения и предложения модели, без сырых записей извлечения'),
  ('research.seek', 1, 190, 'guess_proof', 'rita_adj_axis:', 'ответ по угаданному слову: при таком доказательстве и слове, разобранном только правилом, Рита ищет'),
  ('research.seek', 1, 200, 'context_preps', 'в|во|на|для|при', 'предлоги уточнения среды вопроса («циклон в промышленности»)'),
  ('research.seek', 1, 210, 'disambig', 'значения', 'страница-список значений не читается как определение'),
  ('research.seek', 1, 220, 'intro_min', '40', 'вступление короче — не определение (страница-перечень «Пласт:»)'),
  ('research.seek', 1, 230, 'max_senses', '3', 'сколько других значений слова называть'),
  ('research.seek', 1, 240, 'other_senses', 'Есть и другие значения: {list}.', 'другие значения слова после найденного'),
  ('research.seek', 1, 250, 'medium_split', 'В моей картине мира «{word}» — это {genus} из области «{domain}», а {context} — другое значение.', 'среда вопроса другая: найдено значение в среде вопроса'),
  ('research.seek', 1, 270, 'models', '', 'у кого спросить, если источники ничего не дали (rita_search_model): ответ — предложение модели, не знание'),
  ('research.seek', 1, 280, 'model_prompt', 'Вопрос: {question} Ответь по-русски одним-двумя предложениями, начни с определения вида «{subject} — это …». Если не знаешь точно — ответь только словами «не знаю».', 'запрос к модели в разговоре'),
  ('research.seek', 1, 290, 'model_system', 'Ты — справочник. Отвечай коротко, точно и только общеизвестными фактами, без выдумок.', 'роль модели в разговоре'),
  ('research.seek', 1, 305, 'model_unknown_max', '40', 'ответ «не знаю» короче — пустой; длиннее — с причиной, чего не хватает, он передаётся'),
  ('research.seek', 1, 310, 'define_queries', 'define|what|word_known', 'вопросы-определения: модель просят начать с «X — это …»; остальные уходят ей целиком'),
  ('research.seek', 1, 320, 'model_prompt_q', 'Вопрос: {question} Ответь по-русски коротко и точно, одним-тремя предложениями. Если в вопросе неверная посылка или такого не бывает — прямо скажи об этом и объясни почему. Если не знаешь — ответь только словами «не знаю».', 'запрос к модели для вопроса не об определении (L-304m)'),
  ('research.seek', 1, 330, 'model_prompt_follow', 'Разговор идёт о предмете «{subject}». Вопрос: {question} Ответь по-русски коротко и точно об этом предмете, одним-тремя предложениями. Если не знаешь — ответь только словами «не знаю».', 'продолжение разговора о найденном (L-301m)'),
  ('research.seek', 1, 340, 'gate_seek', 'author', 'готовые «не знаю» входа диалога, перед которыми Рита ищет (L-306m)'),
  ('research.seek', 1, 350, 'modifier_queries', 'history_of|inventor|author', 'вопросы, где признак предмета («вечный») меняет предмет (L-304m)'),
  ('research.seek', 1, 300, 'model_unknown', '^[^а-яё]*не знаю', 'ответ модели «не знаю» — предложения нет (регулярное выражение)'),
  ('research.seek', 1, 260, 'medium_none', 'В моей картине мира «{word}» — это {genus} из области «{domain}». Что такое {word} {context}, я пока не знаю: это другое значение, и смешивать их не буду.', 'среда вопроса другая, значение не найдено');

-- Определение «X — Y» во вступлении страницы (L-291m): голова — искомый предмет или заголовок страницы.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'research.decode.define';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.decode.define', 1, 10, 'separators', '—|–', 'разделители головы и определения'),
  ('research.decode.define', 1, 20, 'predicate', 'is', 'предикат утверждения-определения'),
  ('research.decode.define', 1, 30, 'max_len', '400', 'наибольшая длина определения, знаков'),
  ('research.decode.define', 1, 40, 'abbrev', 'лат|англ|греч|нем|франц|т|д|г|гг|в|вв|см|др|пр|им|ок|св|ст|ул|тыс|млн|млрд|руб|н|э|мм|км|кг', 'сокращения с точкой, не кончающие предложение');
DELETE FROM rita_order WHERE version = 1 AND tbl = 'research.decode.kind' AND key_name = 'definition';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.decode.kind', 1, 40, 'definition', 'definition', 'вид утверждения-определения');
DELETE FROM rita_order WHERE version = 1 AND tbl = 'research.answer' AND key_name IN ('kind_definition', 'define_join');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.answer', 1, 900, 'kind_definition', 'definition', 'вид утверждения, произносимого целиком «X — Y»'),
  ('research.answer', 1, 910, 'define_join', ' — ', 'связка предмета и определения'),
  ('research.answer', 1, 920, 'model_name_alice', 'Алиса', 'имя локальной модели в речи'),
  ('research.answer', 1, 921, 'model_name_gpt-oss', 'GPT-OSS', 'имя локальной модели в речи (D-520m)'),
  ('research.answer', 1, 922, 'model_name_other', 'локальная модель', 'имя модели без своего имени');

-- Назначение-затычка и перенос частей с рода (L-305m, D-479m): слова — данные, порядок — RitaThinkQuery.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'think.vague';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('think.vague', 1, 10, 'purpose', 'act:move|act:work', 'назначения, которые ничего не объясняют: «зачем» отвечается сутью понятия'),
  ('think.vague', 1, 20, 'purpose_marker', 'чтобы|для того|для ', 'признак факта о цели в сути понятия');
DELETE FROM rita_mind_say WHERE key_name IN ('vague.purpose', 'vague.purpose_fact', 'inherit.parts');
REPLACE INTO rita_mind_say (key_name, n, say, note_ru) VALUES
  ('vague.purpose', 1, 'Судя по тому, что это такое: {essence}.', 'зачем — по сути понятия'),
  ('vague.purpose_fact', 1, '{fact}. {essence}.', 'зачем — факт с целью и суть понятия'),
  ('inherit.parts', 1, '{subj} — {genus}, а у {genus_gen} обычно есть {items}. Свои части {subj_gen} мне не записаны — это перенос с рода, он может быть неверен.', 'части только от рода — сказать откуда');
