-- Конструкция любой реплики (RitaUtterance, rita-utterance/1, D-257r): о ком реплика, вид вопроса, фокус, варианты,
-- вложенный вопрос, предпосылки. Слова языка — строки rita_order; знание о мире и о самой Рите — понятия и связи;
-- фразы ответа — rita_construction. Код (Rita/brain/language/speech/RitaUtterance.php) — только порядок.
-- Строки общих таблиц — с цифрой исполнителя 7 (tools/integrate/executors.json).

-- ── Слова языка для видов реплики ──────────────────────────────────────────────────────────────────────────────────
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('utter.alt', 'utter.embed', 'utter.idiom', 'utter.echo', 'utter.faculty',
  'utter.structure', 'utter.promise', 'utter.invite');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  -- Союз выбора: «ты X или Y?» — вопрос-выбор из двух.
  ('utter.alt', 1, 1, 'или', 'alt', NULL), ('utter.alt', 1, 2, 'либо', 'alt', NULL),
  -- Глагол, после которого через запятую идёт сам вопрос: «ты знаешь, что такое…», «скажи, сколько…», «объясни, как…».
  ('utter.embed', 1, 1, 'знать', 'ask', NULL), ('utter.embed', 1, 2, 'сказать', 'ask', NULL), ('utter.embed', 1, 3, 'объяснить', 'ask', NULL),
  ('utter.embed', 1, 4, 'рассказать', 'ask', NULL), ('utter.embed', 1, 5, 'помнить', 'ask', NULL), ('utter.embed', 1, 6, 'подсказать', 'ask', NULL),
  ('utter.embed', 1, 7, 'понимать', 'ask', NULL),
  -- Устойчивые речевые ходы: леммы подряд → ход. «Раз, раз, проверка связи» — проверка микрофона.
  ('utter.idiom', 1, 1, 'проверка связь', 'mic_check', 'проверка связи'), ('utter.idiom', 1, 2, 'раз раз раз', 'mic_check', 'раз, раз, раз'),
  ('utter.idiom', 1, 3, 'раз два три', 'mic_check', 'раз, два, три'), ('utter.idiom', 1, 4, 'как слышно', 'mic_check', NULL),
  ('utter.idiom', 1, 5, 'ты меня слышать', 'mic_check', 'ты меня слышишь'),
  -- «О чём я говорю?» — говорящий спрашивает о своей реплике: ответ — её текст.
  ('utter.echo', 1, 1, 'говорить', 'echo', NULL), ('utter.echo', 1, 2, 'сказать', 'echo', NULL),
  -- Способность Риты, которую просят включить: понятие → ход.
  ('utter.faculty', 1, 1, 'obj:imagination', 'imagine', 'запусти воображение, включи воображение'),
  -- «Как ты устроена?», «как ты работаешь?» — об устройстве самой Риты.
  ('utter.structure', 1, 1, 'устроить', 'structure', NULL), ('utter.structure', 1, 2, 'работать', 'structure', NULL),
  ('utter.structure', 1, 3, 'думать', 'structure', NULL),
  -- Обещание рассказать в ответ на приглашение Риты: «если знаю, расскажу».
  ('utter.promise', 1, 1, 'рассказать', 'tell', NULL), ('utter.promise', 1, 2, 'объяснить', 'tell', NULL), ('utter.promise', 1, 3, 'сказать', 'tell', NULL),
  -- Ходы Риты, которые приглашают рассказать (последний ход сеанса).
  ('utter.invite', 1, 1, 'why_unknown', 'tell', 'пока не знаю, почему; если знаешь — расскажи'),
  ('utter.invite', 1, 2, 'how_ask', 'tell', 'расскажи по шагам — я запомню'),
  ('utter.invite', 1, 3, 'derive', 'tell', 'слово без понятия'), ('utter.invite', 1, 4, 'define', 'tell', 'знаю слово, но не знаю, что это');

-- ── Понятия, которых не хватило в живом разговоре ───────────────────────────────────────────────────────────────────
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:woman', 'object', 'женщина', '', '', 'f', 'kb', 'kb', 'kb', NULL),
  ('obj:man', 'object', 'мужчина', '', '', 'm', 'kb', 'kb', 'kb', NULL),
  ('obj:intelligence', 'object', 'интеллект', '', '', 'm', 'kb', 'kb', 'kb', NULL),
  ('obj:digit', 'object', 'цифра', '', '', 'f', 'kb', 'kb', 'kb', NULL),
  ('obj:digit_eight', 'object', 'восьмёрка', '', '', 'f', 'kb', 'kb', 'kb', NULL),
  ('act:know', 'action', 'знать', '', '', NULL, 'kb', 'kb', 'kb', NULL);
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:woman', 'is_a', 'obj:human', NULL, 1, 'kb', 'kb', 'kb'),
  ('obj:man', 'is_a', 'obj:human', NULL, 1, 'kb', 'kb', 'kb'),
  ('obj:woman', 'opposite_of', 'obj:man', NULL, 1, 'kb', 'kb', 'kb'),
  ('obj:intelligence', 'is_a', 'obj:notion', NULL, 1, 'kb', 'kb', 'kb'),
  -- Второй род (n = 2): первым остаётся «программа» — определение ИИ звучит по нему.
  ('obj:artificial_intelligence', 'is_a', 'obj:intelligence', NULL, 2, 'kb', 'kb', 'kb'),
  ('act:know', 'is_a', 'act:action', NULL, 1, 'kb', 'kb', 'kb'),
  ('obj:thinking_machine', 'is_a', 'obj:artificial_intelligence', NULL, 2, 'kb', 'kb', 'kb'),
  ('obj:digit', 'is_a', 'obj:sign', NULL, 1, 'kb', 'kb', 'kb'),
  ('obj:digit', 'is_a', 'obj:notion', NULL, 2, 'kb', 'kb', 'kb'),
  ('obj:digit_eight', 'is_a', 'obj:digit', NULL, 1, 'kb', 'kb', 'kb'),
  -- Предпосылки: цвет бывает у вещей; у понятий, чисел и цифр его нет («почему восьмёрка зелёная?» — ложная предпосылка).
  ('obj:notion', 'lacks', 'obj:color', NULL, 1, 'confirmed', 'kb', 'kb'),
  ('obj:number', 'lacks', 'obj:color', NULL, 1, 'confirmed', 'kb', 'kb'),
  ('obj:digit', 'lacks', 'obj:color', NULL, 1, 'confirmed', 'kb', 'kb'),
  -- Модель себя: Рита — думающая машина; база данных — её часть (память), а не она вся.
  ('self:rita', 'has_part', 'obj:database', NULL, 1, 'kb', 'kb', 'kb'),
  ('self:rita', 'has_part', 'obj:thinking', NULL, 2, 'kb', 'kb', 'kb'),
  ('self:rita', 'has_part', 'obj:imagination', NULL, 3, 'kb', 'kb', 'kb');
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:woman', 1, 'essential', 'is_a', 'obj:human', 'женщина — взрослый человек женского пола', 'kb'),
  ('obj:man', 1, 'essential', 'is_a', 'obj:human', 'мужчина — взрослый человек мужского пола', 'kb'),
  ('obj:intelligence', 1, 'essential', 'can', 'act:reason', 'интеллект — способность понимать, рассуждать, решать задачи и учиться на опыте', 'kb'),
  ('obj:digit', 1, 'essential', 'is_a', 'obj:sign', 'цифра — знак для записи чисел: 0, 1, 2 … 9', 'kb'),
  ('obj:digit_eight', 1, 'essential', 'is_a', 'obj:digit', 'восьмёрка — цифра 8, знак числа восемь', 'kb'),
  ('act:know', 1, 'essential', 'has_part', 'obj:knowledge', 'знать — иметь в памяти сведения и понимать их так, что их можно проверить и применить', 'kb'),
  -- Устройство Риты (RitaUtterance, ход structure): по частям, в порядке вывода.
  ('self:rita', 11, 'structure', 'has_part', 'obj:thinking', 'мышление — алгоритмы на PHP: разбираю слова по морфемам, предложение по правилам связи, понимаю смысл как конструкцию сущностей и проверяю себя', 'kb'),
  ('self:rita', 12, 'structure', 'has_part', 'obj:database', 'память — база данных: слова, понятия, связи картины мира и вся наша переписка с разбором', 'kb'),
  ('self:rita', 13, 'structure', 'has_part', 'obj:imagination', 'руки — JavaScript: по моим командам строится сцена в САПР, а воображение показывает образ предмета', 'kb');

-- ── Фразы ответа ───────────────────────────────────────────────────────────────────────────────────────────────────
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (5047, 5057, 5067, 5077, 5087, 5097, 5107, 5117, 5127, 5137, 5147, 5157);
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 5047, 'kind = self_is', 'out:self_is', NULL, 'я — X (X — мой род)', 'human', NULL),
  ('speak.construction', 1, 5057, 'kind = self_not', 'out:self_not', NULL, 'я не X: я — мой род', 'human', NULL),
  ('speak.construction', 1, 5067, 'kind = self_neither', 'out:self_neither', NULL, 'выбор из двух: ни то ни другое', 'human', NULL),
  ('speak.construction', 1, 5077, 'kind = self_part', 'out:self_part', NULL, 'X — моя часть, а не я', 'human', NULL),
  ('speak.construction', 1, 5087, 'kind = self_gender', 'out:self_gender', NULL, 'о себе — в женском роде', 'human', NULL),
  ('speak.construction', 1, 5097, 'kind = self_structure', 'out:self_structure', NULL, 'устройство Риты по частям', 'human', NULL),
  ('speak.construction', 1, 5107, 'kind = presup_lacks', 'out:presup_lacks', NULL, 'ложная предпосылка: у X нет P', 'human', NULL),
  ('speak.construction', 1, 5117, 'kind = mic_check', 'out:mic_check', NULL, 'проверка связи', 'human', NULL),
  ('speak.construction', 1, 5127, 'kind = echo', 'out:echo', NULL, 'о чём я говорю — текст реплики', 'human', NULL),
  ('speak.construction', 1, 5137, 'kind = faculty_imagine', 'out:faculty_imagine', NULL, 'запусти воображение — что представить', 'human', NULL),
  ('speak.construction', 1, 5147, 'kind = promise_ok', 'out:promise_ok', NULL, 'если знаю, расскажу — жду', 'human', NULL),
  ('speak.construction', 1, 5157, 'kind = define_act', 'out:define_act', NULL, 'что такое знать — суть действия', 'human', NULL);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('self_is', 'self_not', 'self_neither', 'self_part', 'self_gender', 'self_structure',
  'presup_lacks', 'mic_check', 'echo', 'faculty_imagine', 'promise_ok', 'define_act');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'self_is', 1, 'pr:speaker', 'case=nom', 'req', 'Я — искусственный интеллект, думающая машина'),
  ('ru', 'self_is', 2, 'p:—', '', 'req', NULL),
  ('ru', 'self_is', 3, 'c:item', 'case=nom', 'req', NULL),
  ('ru', 'self_is', 4, 'p:,', '', 'opt', NULL),
  ('ru', 'self_is', 5, 'c:genus', 'case=nom', 'opt', NULL),
  ('ru', 'self_not', 1, 'w:Нет', '', 'req', 'Нет, я не женщина: я — думающая машина'),
  ('ru', 'self_not', 2, 'p:,', '', 'req', NULL),
  ('ru', 'self_not', 3, 'pr:speaker', 'case=nom', 'req', NULL),
  ('ru', 'self_not', 4, 'w:не', '', 'req', NULL),
  ('ru', 'self_not', 5, 'c:item', 'case=nom', 'req', NULL),
  ('ru', 'self_not', 6, 'p::', '', 'req', NULL),
  ('ru', 'self_not', 7, 'w:я', '', 'req', NULL),
  ('ru', 'self_not', 8, 'p:—', '', 'req', NULL),
  ('ru', 'self_not', 9, 'c:genus', 'case=nom', 'req', NULL),
  ('ru', 'self_neither', 1, 'pr:speaker', 'case=nom', 'req', 'Я не женщина и не мужчина: я — думающая машина'),
  ('ru', 'self_neither', 2, 'w:не', '', 'req', NULL),
  ('ru', 'self_neither', 3, 'c:a', 'case=nom', 'req', NULL),
  ('ru', 'self_neither', 4, 'w:и не', '', 'req', NULL),
  ('ru', 'self_neither', 5, 'c:b', 'case=nom', 'req', NULL),
  ('ru', 'self_neither', 6, 'p::', '', 'req', NULL),
  ('ru', 'self_neither', 7, 'w:я', '', 'req', NULL),
  ('ru', 'self_neither', 8, 'p:—', '', 'req', NULL),
  ('ru', 'self_neither', 9, 'c:genus', 'case=nom', 'req', NULL),
  ('ru', 'self_part', 1, 'c:item', 'case=nom cap', 'req', 'База данных у меня есть — это моя память, часть меня'),
  ('ru', 'self_part', 2, 'w:у меня есть — это моя часть, а не я вся', '', 'req', NULL),
  ('ru', 'self_gender', 1, 'w:О себе я говорю в женском роде: меня зовут', '', 'req', 'О себе я говорю в женском роде: меня зовут Рита'),
  ('ru', 'self_gender', 2, 's:name', '', 'req', NULL),
  ('ru', 'self_structure', 1, 'w:Я устроена из трёх частей', '', 'req', 'Я устроена из трёх частей: …'),
  ('ru', 'self_structure', 2, 'p::', '', 'req', NULL),
  ('ru', 'self_structure', 3, 's:note', '', 'req', NULL),
  ('ru', 'presup_lacks', 1, 'w:У', '', 'req', 'У восьмёрки нет цвета: восьмёрка — цифра'),
  ('ru', 'presup_lacks', 2, 'c:theme', 'case=gen', 'req', NULL),
  ('ru', 'presup_lacks', 3, 'w:нет', '', 'req', NULL),
  ('ru', 'presup_lacks', 4, 'c:prop', 'case=gen', 'req', NULL),
  ('ru', 'presup_lacks', 5, 'p::', '', 'req', NULL),
  ('ru', 'presup_lacks', 6, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'presup_lacks', 7, 'p:—', '', 'req', NULL),
  ('ru', 'presup_lacks', 8, 'c:genus', 'case=nom', 'req', NULL),
  ('ru', 'mic_check', 1, 'w:Слышу тебя, связь есть', '', 'req', 'Слышу тебя, связь есть'),
  ('ru', 'echo', 1, 'w:Ты говоришь', '', 'req', 'Ты говоришь: «Раз, раз, раз, проверка связи»'),
  ('ru', 'echo', 2, 'p::', '', 'req', NULL),
  ('ru', 'echo', 3, 'q:said', '', 'req', NULL),
  ('ru', 'faculty_imagine', 1, 'w:Воображение включено. Что представить? Назови предмет или сцену — например, «представь кота на столе»', '', 'req', NULL),
  ('ru', 'promise_ok', 1, 'w:Договорились — жду. Расскажи, когда сможешь, — я запомню', '', 'req', NULL),
  ('ru', 'define_act', 1, 's:note', '', 'req', 'Знать — иметь в памяти сведения и понимать их…');
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('act:think', 1, 'essential', 'uses_tool', 'obj:thinking', 'думать — связывать в уме понятия и сведения, чтобы понять, решить или придумать новое', 'kb');

-- Время по часам (RitaUtterance, форма clock): слово части суток → часть суток таблицы time.daypart; её название и границы.
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('utter.daypart', 'utter.daypart_title');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('utter.daypart', 1, 1, 'утро', 'morning', NULL), ('utter.daypart', 1, 2, 'утром', 'morning', NULL),
  ('utter.daypart', 1, 3, 'день', 'day', NULL), ('utter.daypart', 1, 4, 'днём', 'day', NULL),
  ('utter.daypart', 1, 5, 'вечер', 'evening', NULL), ('utter.daypart', 1, 6, 'вечером', 'evening', NULL),
  ('utter.daypart', 1, 7, 'ночь', 'night', NULL), ('utter.daypart', 1, 8, 'ночью', 'night', NULL),
  ('utter.daypart_title', 1, 1, 'morning', 'morning', 'утро — с 5 до 12 часов'),
  ('utter.daypart_title', 1, 2, 'day', 'day', 'день — с 12 до 18 часов'),
  ('utter.daypart_title', 1, 3, 'evening', 'evening', 'вечер — с 18 до 23 часов'),
  ('utter.daypart_title', 1, 4, 'night', 'night', 'ночь — с 23 до 5 часов');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (5167, 5177, 5187, 5197);
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 5167, 'kind = clock_is', 'out:clock_is', NULL, '2 часа дня — это 14:00', 'human', NULL),
  ('speak.construction', 1, 5177, 'kind = clock_noon', 'out:clock_noon', NULL, '12 часов дня — полдень', 'human', NULL),
  ('speak.construction', 1, 5187, 'kind = clock_midnight', 'out:clock_midnight', NULL, '12 ночи — полночь', 'human', NULL),
  ('speak.construction', 1, 5197, 'kind = clock_conflict', 'out:clock_conflict', NULL, 'два часа дня вечером не бывает', 'human', NULL);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('clock_is', 'clock_noon', 'clock_midnight', 'clock_conflict');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'clock_is', 1, 's:said', 'cap', 'req', '2 часа дня — это 14:00'),
  ('ru', 'clock_is', 2, 'p:—', '', 'req', NULL),
  ('ru', 'clock_is', 3, 'w:это', '', 'req', NULL),
  ('ru', 'clock_is', 4, 's:time', '', 'req', NULL),
  ('ru', 'clock_noon', 1, 's:said', 'cap', 'req', '12 часов дня — это полдень, 12:00'),
  ('ru', 'clock_noon', 2, 'p:—', '', 'req', NULL),
  ('ru', 'clock_noon', 3, 'w:это полдень', '', 'req', NULL),
  ('ru', 'clock_noon', 4, 'p:,', '', 'req', NULL),
  ('ru', 'clock_noon', 5, 's:time', '', 'req', NULL),
  ('ru', 'clock_midnight', 1, 's:said', 'cap', 'req', '12 часов ночи — это полночь, 00:00'),
  ('ru', 'clock_midnight', 2, 'p:—', '', 'req', NULL),
  ('ru', 'clock_midnight', 3, 'w:это полночь', '', 'req', NULL),
  ('ru', 'clock_midnight', 4, 'p:,', '', 'req', NULL),
  ('ru', 'clock_midnight', 5, 's:time', '', 'req', NULL),
  ('ru', 'clock_conflict', 1, 'w:Это', '', 'req', 'Это не вечер: день — с 12 до 18 часов, а вечер — с 18 до 23 часов'),
  ('ru', 'clock_conflict', 2, 's:part', '', 'req', NULL),
  ('ru', 'clock_conflict', 3, 'p:,', '', 'req', NULL),
  ('ru', 'clock_conflict', 4, 'w:а', '', 'req', NULL),
  ('ru', 'clock_conflict', 5, 's:other', '', 'req', NULL),
  ('ru', 'clock_conflict', 6, 'p:;', '', 'req', NULL),
  ('ru', 'clock_conflict', 7, 'w:одно время не бывает и тем и другим', '', 'req', NULL);

-- «Твой X» — вопрос о Рите (П-148, E-79): притяжательное «твой/ваш» при имени, о котором есть запись устройства Риты
-- («память — база данных…») — ответ этой записью: «У меня память — база данных: …».
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (5217);
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 5217, 'kind = self_own', 'out:self_own', NULL, 'твой X — моя часть по записи устройства', 'human', NULL);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('self_own');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'self_own', 1, 'w:У меня', '', 'req', 'У меня память — база данных: слова, понятия, связи картины мира'),
  ('ru', 'self_own', 2, 's:note', '', 'req', NULL);

