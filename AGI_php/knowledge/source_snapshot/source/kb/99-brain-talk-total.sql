-- Правила свободного общения — полный набор, записан один раз (Rita/docs/67-SOCIAL.md §6, 86-TALK-RULES.md).
-- Устройство: вид реплики (social.act) → шифр ответа (rita_social_shape: порядок ролей) → слово роли (rita_social_part).
-- Здесь дописано то, чего не было в сценарных файлах sc*: недостающие виды (согласие, возражение, извинение,
-- благодарность в ответ, погода, увлечения, семья, разговор о разговоре, переспрос, просьба говорить медленнее,
-- помощь, обещание, разрешение, предложение, предупреждение, поздравление, соболезнование), по три шифра на вид,
-- по четыре слова на каждую роль, добитые до четырёх тонкие роли и шифры для роли close_night.
-- Порядок загрузки: имя talk-total сортируется после talk-sc*, поэтому эти строки — последнее слово (REPLACE).
-- Номера строк частей — 6000…6999, чтобы не столкнуться со сценарными 1100…5342.
-- Заметки новых строк начинаются с «talk-full:» — по ним файл можно снять и записать снова без остатка.

DELETE FROM rita_order WHERE tbl = 'social.act' AND version = 1 AND n >= 5900 AND n < 7000;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.act', 1, 6001, '(?<![а-яё])(да,? (?:конечно|точно|верно|разумеется|безусловно|именно так|это так)|это так и есть|соглашусь|согласен|согласна|ты прав|ты права|это так и есть|поддерживаю|возражений нет|принимаю сказанное)(?![а-яё])', 'agreement', 'talk-full: согласие с собеседником'),
  ('social.act', 1, 6050, '^(?:да|нет|конечно|наверное|не знаю|нравится|не нравится|люблю|не люблю|хорошо|плохо)(?![а-яё])', 'short', 'talk-full: короткий ответ на вопрос — продолжить тему'),
  ('social.act', 1, 6000, '(?<![а-яё])(нет,? (?:не так|не согласен|не согласна|это не так|неверно|ошибаешься)|не соглашусь|не могу согласиться|не согласен|не согласна|это не так|всё не так|все не так|ты не прав|ты не права|спорно|вряд ли|а вот и нет)(?![а-яё])', 'disagreement', 'talk-full: возражение собеседнику'),
  ('social.act', 1, 6002, '(?<![а-яё])(отчасти|лишь отчасти|частично|в чём-то|в чем-то|с одной стороны|не совсем так|есть нюанс|местами верно|и да, и нет|не всё так просто|не все так просто)(?![а-яё])', 'partial_agree', 'talk-full: согласие неполное'),
  ('social.act', 1, 2233, '^(?:не за что|не стоит благодарности|всегда пожалуйста|ну что ты|пустяки)(?:[,.! ]|$)', 'gratitude_reply', 'talk-full: ответ на благодарность раньше самой благодарности'),
  ('social.act', 1, 2234, 'спасибо(?! за (разговор|беседу|общение))|благодарю|благодарн\p{L}*|хочу поблагодарить|моя благодарность', 'gratitude', 'talk-full: благодарность в любой форме'),
  ('social.act', 1, 2130, '^(?:признаю|это)?[,\s]*ошибка моя(?![а-яё])', 'apology', 'talk-full: признание ошибки — извинение'),
  ('social.act', 1, 3099, '(есть любимое занятие|что тебя увлекает|есть ли (?:у тебя )?хобби|какое у тебя хобби)(?![а-яё])', 'hobby_ask', 'talk-full: вопрос об увлечении раньше вопроса о любимом'),
  ('social.act', 1, 6003, '(?<![а-яё])(не уверен|не уверена|не знаю точно|может быть|возможно|наверное|трудно сказать|как будто|сказать точно не могу|пока не ясно|не факт)(?![а-яё])', 'uncertain', 'talk-full: неуверенность, сомнение в сказанном'),
  ('social.act', 1, 6004, '(?<![а-яё])(прости|простите|извини|извините|прошу прощения|прошу извинить|это моя вина|не хотел|не хотела|мне неловко за это|ошибка моя|мне жаль, что так вышло)(?![а-яё])', 'apology', 'talk-full: извинение собеседника'),
  ('social.act', 1, 2129, '^(?:ничего страшного|ничего,? бывает|всё в порядке|все в порядке|не переживай|не бери в голову|не стоит извинений|бывает|забудь|да ладно|да брось)(?:[,.! ]|$)', 'apology_reply', 'talk-full: ответ на извинение'),
  ('social.act', 1, 6006, '^(?:не за что|не стоит благодарности|всегда пожалуйста|обращайся|это мелочь|рад помочь|рада помочь|было приятно помочь|ну что ты|пустяки)[.!)]*$', 'gratitude_reply', 'talk-full: ответ на благодарность'),
  ('social.act', 1, 6007, '(?<![а-яё])(погода|дождь|льёт дождь|снег|солнце|солнце выглянуло|ветер|жара|мороз|холод|холодно на улице|тепло на улице|облачно|пасмурно)(?![а-яё])', 'weather', 'talk-full: разговор о погоде'),
  ('social.act', 1, 6008, '(?<![а-яё])(чем увлекаешься|что тебя увлекает|какие увлечения|есть ли (?:у тебя )?хобби|какое у тебя хобби|есть любимое занятие|что любишь делать в свободное время|как проводишь свободное время)(?![а-яё])', 'hobby_ask', 'talk-full: вопрос об увлечениях'),
  ('social.act', 1, 6009, '(?<![а-яё])(семь[яиеёю]й?|твои близкие|у тебя дома|родител\p{L}{0,3}|брат\p{L}{0,3}|сестр\p{L}{0,3}|дет(?:и|ей|ьми|ях|ям)|ребён\p{L}{0,3}|ребен\p{L}{0,3}|жен[аыуе]|муж\p{L}{0,2}|мам[аыуе]|пап[аыуе])(?![а-яё])', 'family_ask', 'talk-full: разговор о семье'),
  ('social.act', 1, 6010, '(?<![а-яё])(ты меня понимаешь|понимаешь меня|ты точно поняла|доходит смысл|ты слушаешь|ты здесь|ты внимательна|ты не отвлекаешься)(?![а-яё])', 'meta_talk', 'talk-full: разговор о самом разговоре'),
  ('social.act', 1, 6011, '(?<![а-яё])(повтори|повторишь|можешь повторить|ещё раз|еще раз|что ты сказал|что ты сказала|не расслышал|не расслышала|не успел прочитать|не успела прочитать|громче)(?![а-яё])', 'repeat_request', 'talk-full: просьба повторить'),
  ('social.act', 1, 6012, '(?<![а-яё])(помедленнее|не так быстро|медленнее|давай медленнее|не гони|сбавь темп|погоди|подожди|дай подумать|не спеши)(?![а-яё])', 'slow_down', 'talk-full: просьба говорить медленнее'),
  ('social.act', 1, 6013, '(?<![а-яё])(могу помочь|чем помочь|нужна помощь|нужна ли помощь|нужна моя помощь|помочь тебе|тебе помочь|подсказать)(?![а-яё])', 'offer_help', 'talk-full: предложение помощи'),
  ('social.act', 1, 6014, '(?<![а-яё])(обещаю|обещаешь|я обещаю|слово даю|даю слово|не подведу)(?![а-яё])', 'promise', 'talk-full: обещание'),
  ('social.act', 1, 6015, '(?<![а-яё])(разреши|позволь|можно мне|можно\?|ты не против|не против, если)(?![а-яё])', 'permission', 'talk-full: просьба разрешения'),
  ('social.act', 1, 6016, '(?<![а-яё])(может,? (?:стоит|лучше|попробуем)|давай (?:попробуем|сделаем|пойдём|пойдем|другой путь)|предлагаю|как насчёт|как насчет|что если|а что, если)(?![а-яё])', 'suggestion', 'talk-full: предложение варианта'),
  ('social.act', 1, 6017, '(?<![а-яё])(осторожно|будь осторожен|будь осторожна|внимание|предупреждаю|опасно|тут опасно|небезопасно|берегись)(?![а-яё])', 'warning', 'talk-full: предупреждение'),
  ('social.act', 1, 6018, '(?<![а-яё])(поздравляю|мои поздравления|с важным событием|с праздником|с днём рождения|с днем рождения|с юбилеем|с победой|с новым годом)(?![а-яё])', 'congratulation', 'talk-full: поздравление'),
  ('social.act', 1, 6019, '(?<![а-яё])(соболезную|сочувствую|мои соболезнования|прими соболезнования|прими сочувствие|скорблю|светлая память)(?![а-яё])', 'condolence', 'talk-full: соболезнование');

DELETE FROM rita_order WHERE tbl = 'social.outcome' AND version = 1 AND n >= 5900 AND n < 7000;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.outcome', 1, 6000, 'agreement', '1', 'talk-full: согласие продолжает разговор'),
  ('social.outcome', 1, 6001, 'disagreement', '1', 'talk-full: возражение продолжает разговор'),
  ('social.outcome', 1, 6002, 'partial_agree', '1', 'talk-full: частичное согласие продолжает разговор'),
  ('social.outcome', 1, 6003, 'uncertain', '0', 'talk-full: неуверенность — неясно'),
  ('social.outcome', 1, 6004, 'apology', '1', 'talk-full: извинение продолжает разговор'),
  ('social.outcome', 1, 6005, 'apology_reply', '1', 'talk-full: ответ на извинение продолжает разговор'),
  ('social.outcome', 1, 6006, 'gratitude_reply', '1', 'talk-full: ответ на благодарность продолжает разговор'),
  ('social.outcome', 1, 6007, 'weather', '1', 'talk-full: погода — живая тема'),
  ('social.outcome', 1, 6008, 'hobby_ask', '1', 'talk-full: увлечения — живая тема'),
  ('social.outcome', 1, 6009, 'family_ask', '1', 'talk-full: семья — живая тема'),
  ('social.outcome', 1, 6010, 'meta_talk', '1', 'talk-full: разговор о разговоре продолжается'),
  ('social.outcome', 1, 6011, 'repeat_request', '0', 'talk-full: переспрос — неясно'),
  ('social.outcome', 1, 6012, 'slow_down', '1', 'talk-full: просьба медленнее продолжает разговор'),
  ('social.outcome', 1, 6013, 'offer_help', '1', 'talk-full: помощь продолжает разговор'),
  ('social.outcome', 1, 6014, 'promise', '1', 'talk-full: обещание продолжает разговор'),
  ('social.outcome', 1, 6015, 'permission', '1', 'talk-full: разрешение продолжает разговор'),
  ('social.outcome', 1, 6016, 'suggestion', '1', 'talk-full: предложение продолжает разговор'),
  ('social.outcome', 1, 6017, 'warning', '0', 'talk-full: предупреждение — неясно'),
  ('social.outcome', 1, 6018, 'congratulation', '1', 'talk-full: поздравление продолжает разговор'),
  ('social.outcome', 1, 6019, 'condolence', '1', 'talk-full: соболезнование продолжает разговор');

-- Шифры: по три на новый вид — одно предложение, два и вопрос; роль owner не используется (нет профиля — нет шифра).
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('agreement', 'agree', 2, 'talk-full: короткое согласие'),
  ('agreement', 'agree ask_open', 3, 'talk-full: согласие и открытый вопрос'),
  ('agreement', 'agree ask_back', 2, 'talk-full: согласие и встречный вопрос'),
  ('disagreement', 'disagree', 2, 'talk-full: короткое возражение'),
  ('disagreement', 'disagree ask_reason', 3, 'talk-full: возражение и просьба о причине'),
  ('disagreement', 'disagree ask_open', 2, 'talk-full: возражение и открытый вопрос'),
  ('partial_agree', 'hedge', 2, 'talk-full: частичное согласие коротко'),
  ('partial_agree', 'hedge ask_open', 3, 'talk-full: частичное согласие и открытый вопрос'),
  ('partial_agree', 'hedge ask_reason', 2, 'talk-full: частичное согласие и просьба о причине'),
  ('uncertain', 'hedge', 2, 'talk-full: сомнение коротко'),
  ('uncertain', 'hedge ask_context', 3, 'talk-full: сомнение и уточнение'),
  ('uncertain', 'hedge ask_reason', 2, 'talk-full: сомнение и просьба о причине'),
  ('apology', 'sorry_word', 2, 'talk-full: извинение коротко'),
  ('apology', 'sorry_word ask_open', 3, 'talk-full: извинение и открытый вопрос'),
  ('apology', 'sorry_word ask_context', 2, 'talk-full: извинение и уточнение'),
  ('apology_reply', 'forgive', 2, 'talk-full: прощение коротко'),
  ('apology_reply', 'forgive ask_back', 3, 'talk-full: прощение и встречный вопрос'),
  ('apology_reply', 'forgive ask_open', 2, 'talk-full: прощение и открытый вопрос'),
  ('gratitude_reply', 'thanks_reply', 2, 'talk-full: ответ на спасибо коротко'),
  ('gratitude_reply', 'thanks_reply ask_back', 3, 'talk-full: ответ на спасибо и встречный вопрос'),
  ('gratitude_reply', 'thanks_reply transition', 1, 'talk-full: ответ на спасибо с переходом'),
  ('weather', 'weather_react', 2, 'talk-full: отклик на погоду'),
  ('weather', 'weather_react ask_weather', 3, 'talk-full: отклик и вопрос о погоде'),
  ('weather', 'weather_react ask_open', 1, 'talk-full: отклик и открытый вопрос'),
  ('hobby_ask', 'hobby_react ask_hobby', 3, 'talk-full: отклик и вопрос об увлечении'),
  ('hobby_ask', 'ask_hobby', 2, 'talk-full: вопрос об увлечении'),
  ('hobby_ask', 'hobby_react ask_back', 1, 'talk-full: отклик и встречный вопрос'),
  ('family_ask', 'family_react ask_family', 3, 'talk-full: отклик и вопрос о семье'),
  ('family_ask', 'ask_family', 2, 'talk-full: вопрос о семье'),
  ('family_ask', 'family_react ask_back', 1, 'talk-full: отклик и встречный вопрос'),
  ('meta_talk', 'meta_react', 2, 'talk-full: ответ о самом разговоре'),
  ('meta_talk', 'meta_react ask_meta', 3, 'talk-full: ответ о разговоре и встречный вопрос'),
  ('meta_talk', 'ask_meta', 2, 'talk-full: вопрос о правилах разговора'),
  ('repeat_request', 'repeat_ack ask_retype', 3, 'talk-full: повтор и просьба переписать'),
  ('repeat_request', 'repeat_ack', 2, 'talk-full: короткий повтор'),
  ('repeat_request', 'repeat_ack ask_context', 2, 'talk-full: повтор и уточнение'),
  ('slow_down', 'slow_ack', 2, 'talk-full: согласие говорить медленнее'),
  ('slow_down', 'slow_ack ask_retype', 3, 'talk-full: согласие и просьба переписать'),
  ('slow_down', 'slow_ack ask_open', 2, 'talk-full: согласие и открытый вопрос'),
  ('offer_help', 'help_react ask_open', 3, 'talk-full: готовность помочь и открытый вопрос'),
  ('offer_help', 'help_react', 2, 'talk-full: готовность помочь'),
  ('offer_help', 'help_react ask_back', 1, 'talk-full: готовность помочь и встречный вопрос'),
  ('promise', 'promise_word ask_back', 3, 'talk-full: обещание и встречный вопрос'),
  ('promise', 'promise_word', 2, 'talk-full: обещание коротко'),
  ('promise', 'promise_word transition', 1, 'talk-full: обещание с переходом'),
  ('permission', 'permit_react', 2, 'talk-full: разрешение коротко'),
  ('permission', 'permit_react ask_open', 3, 'talk-full: разрешение и открытый вопрос'),
  ('permission', 'permit_react ask_context', 2, 'talk-full: разрешение и уточнение'),
  ('suggestion', 'suggest_word ask_reason', 3, 'talk-full: предложение и просьба о причине'),
  ('suggestion', 'suggest_word', 2, 'talk-full: предложение коротко'),
  ('suggestion', 'suggest_word ask_open', 1, 'talk-full: предложение и открытый вопрос'),
  ('warning', 'warn_word ask_context', 3, 'talk-full: предупреждение и уточнение'),
  ('warning', 'warn_word', 2, 'talk-full: предупреждение коротко'),
  ('congratulation', 'congrats_word ask_detail', 3, 'talk-full: поздравление и вопрос о подробностях'),
  ('congratulation', 'congrats_word', 2, 'talk-full: поздравление коротко'),
  ('congratulation', 'congrats_word ask_back', 1, 'talk-full: поздравление и встречный вопрос'),
  ('condolence', 'condole_word', 2, 'talk-full: соболезнование коротко'),
  ('condolence', 'condole_word ask_open', 3, 'talk-full: соболезнование и открытый вопрос'),
  ('condolence', 'condole_word ask_next', 2, 'talk-full: соболезнование и бережный вопрос'),
  ('farewell_calm', 'close_calm close_night', 2, 'talk-full: спокойный уход на ночь'),
  ('farewell_later', 'close_later close_night', 2, 'talk-full: до связи, спокойной ночи'),
  ('farewell_thanks', 'close_thanks close_night', 2, 'talk-full: благодарность и спокойной ночи');

-- Слова новых ролей: по четыре взаимозаменяемых варианта; род не выражен или безличный.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('agree', 6000, 'Да, это так.', 'talk-full: согласие прямое'),
  ('agree', 6001, 'Верно.', 'talk-full: согласие коротко'),
  ('agree', 6002, 'Соглашусь.', 'talk-full: согласие от первого лица'),
  ('agree', 6003, 'Именно так.', 'talk-full: согласие с оттенком уверенности'),
  ('disagree', 6010, 'Здесь не соглашусь.', 'talk-full: возражение мягкое'),
  ('disagree', 6011, 'Боюсь, это не так.', 'talk-full: возражение вежливое'),
  ('disagree', 6012, 'Вижу иначе.', 'talk-full: возражение спокойное'),
  ('disagree', 6013, 'Мне кажется, это спорно.', 'talk-full: возражение с сомнением'),
  ('hedge', 6020, 'Отчасти.', 'talk-full: сомнение коротко'),
  ('hedge', 6021, 'Есть нюанс.', 'talk-full: сомнение с оттенком'),
  ('hedge', 6022, 'Не всё так однозначно.', 'talk-full: сомнение развёрнутое'),
  ('hedge', 6023, 'С одной стороны, да.', 'talk-full: сомнение с оговоркой'),
  ('sorry_word', 6030, 'Прости, пожалуйста.', 'talk-full: извинение прямое'),
  ('sorry_word', 6031, 'Извини, это моя недоработка.', 'talk-full: извинение с признанием'),
  ('sorry_word', 6032, 'Прошу прощения.', 'talk-full: извинение вежливое'),
  ('sorry_word', 6033, 'Мне жаль, что так вышло.', 'talk-full: извинение с сожалением'),
  ('forgive', 6040, 'Ничего страшного.', 'talk-full: прощение коротко'),
  ('forgive', 6041, 'Всё в порядке.', 'talk-full: прощение спокойное'),
  ('forgive', 6042, 'Не переживай.', 'talk-full: прощение с поддержкой'),
  ('forgive', 6043, 'Давай забудем.', 'talk-full: прощение с закрытием темы'),
  ('thanks_reply', 6050, 'Не за что.', 'talk-full: ответ на спасибо коротко'),
  ('thanks_reply', 6051, 'Всегда пожалуйста.', 'talk-full: ответ на спасибо тёплый'),
  ('thanks_reply', 6052, 'Обращайся.', 'talk-full: ответ на спасибо с приглашением'),
  ('thanks_reply', 6053, 'Это мелочь.', 'talk-full: ответ на спасибо скромный'),
  ('weather_react', 6060, 'Погода сегодня переменчивая.', 'talk-full: отклик на погоду'),
  ('weather_react', 6061, 'За окном и правда заметно.', 'talk-full: отклик на погоду конкретный'),
  ('weather_react', 6062, 'Погода задаёт настроение.', 'talk-full: отклик на погоду образный'),
  ('weather_react', 6063, 'Такая погода многое меняет.', 'talk-full: отклик на погоду общий'),
  ('ask_weather', 6070, 'А какая погода у тебя?', 'talk-full: вопрос о погоде'),
  ('ask_weather', 6071, 'Что у тебя за окном?', 'talk-full: вопрос о погоде образный'),
  ('ask_weather', 6072, 'Как погода в твоём городе?', 'talk-full: вопрос о погоде в городе'),
  ('ask_weather', 6073, 'Погода располагает к прогулке?', 'talk-full: вопрос о погоде и планах'),
  ('hobby_react', 6080, 'Увлечение многое говорит о человеке.', 'talk-full: отклик на увлечение'),
  ('hobby_react', 6081, 'Хобби — хороший способ отдохнуть.', 'talk-full: отклик на хобби'),
  ('hobby_react', 6082, 'Здорово, когда есть любимое дело.', 'talk-full: отклик на увлечение тёплый'),
  ('hobby_react', 6083, 'Увлечения делают жизнь полнее.', 'talk-full: отклик на увлечение общий'),
  ('ask_hobby', 6090, 'А чем ты увлекаешься?', 'talk-full: вопрос об увлечении'),
  ('ask_hobby', 6091, 'Что любишь делать в свободное время?', 'talk-full: вопрос о свободном времени'),
  ('ask_hobby', 6092, 'Есть ли у тебя хобби?', 'talk-full: вопрос о хобби'),
  ('ask_hobby', 6093, 'Как обычно проводишь свободное время?', 'talk-full: вопрос о досуге'),
  ('family_react', 6100, 'Семья — важная часть жизни.', 'talk-full: отклик о семье'),
  ('family_react', 6101, 'Близкие многое значат.', 'talk-full: отклик о близких'),
  ('family_react', 6102, 'Хорошо, когда есть поддержка близких.', 'talk-full: отклик о поддержке'),
  ('family_react', 6103, 'Разговоры о семье всегда тёплые.', 'talk-full: отклик о семье тёплый'),
  ('ask_family', 6110, 'А как у тебя с семьёй?', 'talk-full: вопрос о семье'),
  ('ask_family', 6111, 'Расскажешь о близких?', 'talk-full: вопрос о близких'),
  ('ask_family', 6112, 'Как обычно проходит время с семьёй?', 'talk-full: вопрос о времени с семьёй'),
  ('ask_family', 6113, 'Близкие рядом?', 'talk-full: короткий вопрос о близких'),
  ('meta_react', 6120, 'Я слушаю внимательно.', 'talk-full: ответ о внимании'),
  ('meta_react', 6121, 'Стараюсь понимать смысл, а не только слова.', 'talk-full: ответ о понимании'),
  ('meta_react', 6122, 'Я здесь и продолжаю слушать.', 'talk-full: ответ о присутствии'),
  ('meta_react', 6123, 'Мне важно понять тебя верно.', 'talk-full: ответ о точности понимания'),
  ('ask_meta', 6130, 'Что мне стоит учитывать в нашем разговоре?', 'talk-full: вопрос о правилах разговора'),
  ('ask_meta', 6131, 'Как лучше отвечать, чтобы тебе было удобно?', 'talk-full: вопрос об удобной форме'),
  ('ask_meta', 6132, 'Что для тебя важно в общении?', 'talk-full: вопрос о важном в общении'),
  ('ask_meta', 6133, 'Как понять, что я тебя поняла верно?', 'talk-full: вопрос о проверке понимания'),
  ('repeat_ack', 6140, 'Повторю.', 'talk-full: повтор коротко'),
  ('repeat_ack', 6141, 'Скажу ещё раз.', 'talk-full: повтор другими словами'),
  ('repeat_ack', 6142, 'Давай ещё раз.', 'talk-full: повтор с приглашением'),
  ('repeat_ack', 6143, 'Хорошо, по-другому.', 'talk-full: повтор иначе'),
  ('slow_ack', 6150, 'Не спешу.', 'talk-full: согласие без спешки'),
  ('slow_ack', 6151, 'Можно и помедленнее.', 'talk-full: согласие говорить медленнее'),
  ('slow_ack', 6152, 'Давай без спешки.', 'talk-full: согласие на спокойный темп'),
  ('slow_ack', 6153, 'Возьмём паузу.', 'talk-full: согласие на паузу'),
  ('help_react', 6160, 'Могу помочь, если скажешь, чем именно.', 'talk-full: готовность помочь'),
  ('help_react', 6161, 'Чем могу помочь?', 'talk-full: вопрос о помощи'),
  ('help_react', 6162, 'Скажи, что нужно сделать.', 'talk-full: готовность к делу'),
  ('help_react', 6163, 'Помогу, чем смогу.', 'talk-full: готовность помочь скромная'),
  ('promise_word', 6170, 'Обещаю.', 'talk-full: обещание коротко'),
  ('promise_word', 6171, 'Слово дам.', 'talk-full: обещание твёрдое'),
  ('promise_word', 6172, 'Постараюсь не подвести.', 'talk-full: обещание с усилием'),
  ('promise_word', 6173, 'Сделаю, как договорились.', 'talk-full: обещание по договорённости'),
  ('permit_react', 6180, 'Можно.', 'talk-full: разрешение коротко'),
  ('permit_react', 6181, 'Конечно, можно.', 'talk-full: разрешение тёплое'),
  ('permit_react', 6182, 'Да, не против.', 'talk-full: разрешение спокойное'),
  ('permit_react', 6183, 'Пожалуйста, если тебе так удобнее.', 'talk-full: разрешение с заботой'),
  ('suggest_word', 6190, 'Может, попробуем иначе?', 'talk-full: предложение мягкое'),
  ('suggest_word', 6191, 'Предлагаю такой вариант.', 'talk-full: предложение прямое'),
  ('suggest_word', 6192, 'Как насчёт другого подхода?', 'talk-full: предложение вопроса'),
  ('suggest_word', 6193, 'Что если сделать по-другому?', 'talk-full: предложение с вопросом'),
  ('warn_word', 6200, 'Осторожно, тут есть риск.', 'talk-full: предупреждение о риске'),
  ('warn_word', 6201, 'Предупреждаю: это может быть опасно.', 'talk-full: предупреждение прямое'),
  ('warn_word', 6202, 'Стоит быть внимательнее.', 'talk-full: предупреждение мягкое'),
  ('warn_word', 6203, 'Здесь лучше не спешить.', 'talk-full: предупреждение о темпе'),
  ('congrats_word', 6210, 'Поздравляю!', 'talk-full: поздравление коротко'),
  ('congrats_word', 6211, 'От всей души поздравляю!', 'talk-full: поздравление тёплое'),
  ('congrats_word', 6212, 'Здорово, поздравляю!', 'talk-full: поздравление радостное'),
  ('congrats_word', 6213, 'Радостно за тебя!', 'talk-full: поздравление с радостью'),
  ('condole_word', 6220, 'Соболезную.', 'talk-full: соболезнование коротко'),
  ('condole_word', 6221, 'Прими мои соболезнования.', 'talk-full: соболезнование прямое'),
  ('condole_word', 6222, 'Светлая память.', 'talk-full: соболезнование о памяти'),
  ('condole_word', 6223, 'Скорблю вместе с тобой.', 'talk-full: соболезнование с поддержкой');

-- Тонкие роли добиты до четырёх слов: разговор не повторяется долго и любой шифр читается.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('bound', 6300, 'Хорошо, оставим это.', 'talk-full: граница мягко'),
  ('bound', 6301, 'Ладно, больше не спрашиваю.', 'talk-full: граница с отказом от расспросов'),
  ('ask_low', 6302, 'Удалось хоть немного отдохнуть?', 'talk-full: вопрос о передышке'),
  ('ask_low', 6303, 'Что помогло бы выдохнуть?', 'talk-full: вопрос о помощи при усталости'),
  ('ask_like', 6304, 'Что здесь особенно дорого?', 'talk-full: вопрос о ценности'),
  ('ask_like', 6305, 'За что ты это любишь?', 'talk-full: вопрос о причине любви'),
  ('react_day', 6306, 'День бывает насыщенным.', 'talk-full: отклик о дне'),
  ('react_day', 6307, 'Хорошо, что день складывается.', 'talk-full: отклик о хорошем дне'),
  ('transition', 6308, 'После такого дня нужен отдых.', 'talk-full: переход к отдыху'),
  ('transition', 6309, 'Звучит как насыщенный день.', 'talk-full: переход к итогу дня'),
  ('react_study', 6310, 'Учёба забирает много сил.', 'talk-full: отклик об учёбе'),
  ('react_study', 6311, 'Занятия требуют сосредоточенности.', 'talk-full: отклик о занятиях'),
  ('ask_study', 6312, 'Что нового узнал на занятиях?', 'talk-full: вопрос об учёбе'),
  ('ask_study', 6313, 'Как прошла учёба сегодня?', 'talk-full: вопрос о прошедшей учёбе'),
  ('react_evening', 6314, 'Хорошо, когда вечер спокойный.', 'talk-full: отклик о вечере'),
  ('react_evening', 6315, 'Вечер — время для себя.', 'talk-full: отклик о вечере для себя'),
  ('ask_evening', 6316, 'Что хочется сделать вечером?', 'talk-full: вопрос о вечере'),
  ('ask_evening', 6317, 'Как планируешь провести вечер?', 'talk-full: вопрос о планах на вечер'),
  ('react_weekend', 6318, 'Выходные созданы для отдыха.', 'talk-full: отклик о выходных'),
  ('react_weekend', 6319, 'На выходных можно выдохнуть.', 'talk-full: отклик о передышке'),
  ('ask_weekend', 6320, 'Что хочется успеть на выходных?', 'talk-full: вопрос о планах на выходные'),
  ('ask_weekend', 6321, 'Какие планы на выходные?', 'talk-full: вопрос о выходных'),
  ('neutral', 6322, 'Бывает по-разному.', 'talk-full: нейтральный отклик'),
  ('neutral', 6323, 'Всякое случается.', 'talk-full: нейтральный отклик кратко'),
  ('rest', 6324, 'Отдых тоже часть дела.', 'talk-full: отклик об отдыхе'),
  ('rest', 6325, 'Стоит дать себе передышку.', 'talk-full: совет о передышке'),
  ('ask_sick', 6326, 'Что беспокоит сейчас?', 'talk-full: вопрос о самочувствии'),
  ('ask_sick', 6327, 'Как самочувствие?', 'talk-full: короткий вопрос о самочувствии'),
  ('ask_overload', 6328, 'Что требует больше всего сил?', 'talk-full: вопрос о нагрузке'),
  ('ask_overload', 6329, 'Откуда столько дел сразу?', 'talk-full: вопрос о причинах перегрузки'),
  ('ask_context', 6330, 'Что именно имеешь в виду?', 'talk-full: уточнение'),
  ('ask_context', 6331, 'Уточни, пожалуйста.', 'talk-full: уточнение коротко'),
  ('ask_routine', 6332, 'Как проходит твоя неделя?', 'talk-full: вопрос о неделе'),
  ('ask_routine', 6333, 'Что обычно в твоих буднях?', 'talk-full: вопрос о буднях');

-- Третий (и недостающий) шифр у видов, где их было меньше трёх: у каждого вида реплики — выбор из трёх форм ответа.
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('anxious', 'react_anxious react_calm', 2, 'talk-full: отклик на тревогу и спокойствие'),
  ('ask_day', 'ask_day ask_open', 2, 'talk-full: вопрос о дне и открытая тема'),
  ('ask_evening', 'ask_evening ask_open', 2, 'talk-full: вопрос о вечере и открытая тема'),
  ('ask_favorite', 'react_media ask_back', 2, 'talk-full: отклик о любимом и встречный вопрос'),
  ('ask_media', 'ask_media', 2, 'talk-full: вопрос о кино и музыке'),
  ('ask_owner', 'owner ask_open', 1, 'talk-full: о владельце из профиля и открытая тема'),
  ('ask_routine', 'ask_routine ask_back', 2, 'talk-full: вопрос о буднях и встречный вопрос'),
  ('bored', 'react_bored', 2, 'talk-full: отклик на скуку'),
  ('boundary', 'soft_close', 2, 'talk-full: граница закрывает тему'),
  ('boundary', 'bound soft_close', 1, 'talk-full: граница и мягкое закрытие'),
  ('day_check', 'day_react', 1, 'talk-full: отклик на вопрос о дне'),
  ('day_share', 'react_day ask_open', 2, 'talk-full: отклик о дне и открытая тема'),
  ('doing', 'doing_react', 1, 'talk-full: отклик на вопрос о занятии'),
  ('doubt', 'react_doubt', 1, 'talk-full: отклик на сомнение'),
  ('dream_ask', 'ask_dream', 2, 'talk-full: вопрос о мечте'),
  ('dream_share', 'react_dream', 2, 'talk-full: отклик на мечту'),
  ('evening_plan', 'react_evening', 1, 'talk-full: отклик о планах на вечер'),
  ('food_ask', 'ask_dish', 2, 'talk-full: вопрос о блюде'),
  ('food_share', 'react_food', 1, 'talk-full: отклик о еде'),
  ('good_news', 'react_news ask_detail', 3, 'talk-full: отклик на новость и подробности'),
  ('gratitude', 'react_gratitude', 2, 'talk-full: отклик на благодарность'),
  ('hello', 'hi ask_open', 2, 'talk-full: приветствие и открытая тема'),
  ('here_purpose', 'purpose_react', 1, 'talk-full: отклик о причине визита'),
  ('leave', 'bye close_night', 2, 'talk-full: прощание на ночь'),
  ('leave', 'bye close_warm', 2, 'talk-full: тёплое прощание'),
  ('low', 'sorry ask_next', 2, 'talk-full: сочувствие и бережный вопрос'),
  ('memory', 'react_memory ask_detail', 2, 'talk-full: отклик на воспоминание и подробности'),
  ('mood_bright', 'react_bright ask_back', 2, 'talk-full: отклик на светлое настроение и встречный вопрос'),
  ('mood_gray', 'react_gray ask_back', 2, 'talk-full: отклик на серое настроение и встречный вопрос'),
  ('nature_ask', 'react_nature', 1, 'talk-full: отклик о природе'),
  ('nature_share', 'react_nature', 1, 'talk-full: отклик о природе'),
  ('overload', 'react_overload', 1, 'talk-full: отклик на перегрузку'),
  ('pet_ask', 'react_animal', 1, 'talk-full: отклик о питомце'),
  ('pet_share', 'react_animal', 1, 'talk-full: отклик о питомце'),
  ('plan_ask', 'react_plan', 1, 'talk-full: отклик на план'),
  ('plan_share', 'react_goal', 1, 'talk-full: отклик о цели'),
  ('profile_view', 'profile_react', 1, 'talk-full: отклик на просмотр профиля'),
  ('rest', 'rest ask_open', 2, 'talk-full: отклик об отдыхе и открытая тема'),
  ('routine_share', 'neutral ask_open', 2, 'talk-full: отклик о буднях и открытая тема'),
  ('seeking_chat', 'seek_react', 1, 'talk-full: отклик о поиске общения'),
  ('setback', 'react_setback', 1, 'talk-full: отклик на неудачу'),
  ('share', 'interest ask_back', 1, 'talk-full: интерес к теме и встречный вопрос'),
  ('short', 'ask_open', 1, 'talk-full: короткий ответ открывает тему'),
  ('sick', 'react_sick', 1, 'talk-full: отклик о болезни'),
  ('source_intro', 'source_react', 1, 'talk-full: отклик о том, как нашёл'),
  ('sport_ask', 'react_training', 1, 'talk-full: отклик о тренировках'),
  ('sport_share', 'react_sport', 1, 'talk-full: отклик о спорте'),
  ('study_share', 'react_study', 1, 'talk-full: отклик об учёбе'),
  ('success', 'react_success', 1, 'talk-full: отклик об успехе'),
  ('travel_ask', 'react_place', 1, 'talk-full: отклик о поездке'),
  ('travel_share', 'react_place', 1, 'talk-full: отклик о поездке'),
  ('unclear_noise', 'ack_noise', 1, 'talk-full: отклик на набор букв'),
  ('unclear_sticker', 'ack_media', 1, 'talk-full: отклик на стикер'),
  ('unclear_voice', 'ack_media', 1, 'talk-full: отклик на голосовое'),
  ('warning', 'warn_word ask_open', 1, 'talk-full: предупреждение и открытая тема'),
  ('weekend_plan', 'react_weekend', 1, 'talk-full: отклик о выходных'),
  ('wellness', 'well_react', 1, 'talk-full: отклик на вопрос о делах'),
  ('work_ask', 'react_work ask_open', 2, 'talk-full: отклик о работе и открытая тема');

-- Ещё один шифр тем видам, где после второго прохода их оставалось два: у каждого вида — не меньше трёх форм.
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('ask_day', 'react_day ask_day', 1, 'talk-full: отклик о дне и вопрос о моём дне'),
  ('ask_evening', 'react_evening ask_back', 1, 'talk-full: отклик о вечере и встречный вопрос'),
  ('ask_media', 'react_media ask_reason', 2, 'talk-full: отклик о кино и просьба о причине'),
  ('ask_routine', 'neutral ask_routine', 1, 'talk-full: нейтральный отклик и вопрос о буднях'),
  ('bored', 'react_bored ask_next', 2, 'talk-full: отклик на скуку и бережный вопрос'),
  ('doubt', 'react_doubt ask_next', 2, 'talk-full: отклик на сомнение и бережный вопрос'),
  ('dream_ask', 'react_dream ask_back', 1, 'talk-full: отклик на мечту и встречный вопрос'),
  ('dream_share', 'react_dream ask_plan', 2, 'talk-full: отклик на мечту и вопрос о шаге'),
  ('food_ask', 'react_food ask_dish', 2, 'talk-full: отклик о еде и вопрос о блюде'),
  ('food_share', 'react_food ask_back', 1, 'talk-full: отклик о еде и встречный вопрос'),
  ('gratitude', 'react_gratitude ask_back', 2, 'talk-full: отклик на благодарность и встречный вопрос'),
  ('nature_ask', 'react_nature ask_open', 1, 'talk-full: отклик о природе и открытая тема'),
  ('nature_share', 'react_nature ask_back', 1, 'talk-full: отклик о природе и встречный вопрос'),
  ('pet_ask', 'react_animal ask_back', 1, 'talk-full: отклик о питомце и встречный вопрос'),
  ('pet_share', 'react_animal ask_pet', 2, 'talk-full: отклик о питомце и вопрос о нём'),
  ('plan_ask', 'react_plan ask_plan', 2, 'talk-full: отклик на план и вопрос о шаге'),
  ('plan_share', 'react_goal ask_back', 1, 'talk-full: отклик о цели и встречный вопрос'),
  ('rest', 'rest ask_back', 2, 'talk-full: отклик об отдыхе и встречный вопрос'),
  ('success', 'react_success ask_detail', 2, 'talk-full: отклик об успехе и подробности'),
  ('travel_ask', 'react_place ask_back', 1, 'talk-full: отклик о поездке и встречный вопрос'),
  ('travel_share', 'react_place ask_open', 1, 'talk-full: отклик о поездке и открытая тема'),
  ('work_ask', 'react_work ask_back', 1, 'talk-full: отклик о работе и встречный вопрос');

-- Последние пять видов до трёх шифров (остальные строки выше совпали с уже бывшими — REPLACE не увеличивает число).
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('food_ask', 'ask_dish ask_back', 1, 'talk-full: вопрос о блюде и встречный вопрос'),
  ('pet_share', 'react_animal ask_back', 1, 'talk-full: отклик о питомце и встречный вопрос'),
  ('plan_ask', 'react_plan ask_back', 1, 'talk-full: отклик на план и встречный вопрос'),
  ('rest', 'rest ask_open', 1, 'talk-full: отклик об отдыхе и открытая тема');

REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('rest', 'rest transition', 1, 'talk-full: отклик об отдыхе и переход');

-- Роль возврата к теме — с падежом: «про музыку» (винительный), «к музыке» (дательный).
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('back_topic', 1, 'Кстати, про {topic:acc}: что там запомнилось больше всего?', 'talk-full: возврат к теме в винительном'),
  ('back_topic', 2, 'Возвращаясь к {topic:dat}: что самое яркое?', 'talk-full: возврат к теме в дательном'),
  ('back_topic', 3122, 'Кстати, про {topic:acc}: что больше всего запомнилось?', 'talk-full: возврат к теме в винительном'),
  ('back_topic', 3123, 'Возвращаясь к {topic:dat}, что посоветуешь первым?', 'talk-full: возврат к теме в дательном');

-- Спокойные шифры для тяжёлых видов: когда разговор тёмный и вопросов уже два, ответ без расспросов.
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('low', 'react_soft', 2, 'talk-full: мягкий отклик без вопроса'),
  ('low', 'react_calm', 1, 'talk-full: спокойный отклик без вопроса'),
  ('anxious', 'react_calm', 1, 'talk-full: спокойствие без вопроса'),
  ('setback', 'react_calm', 1, 'talk-full: спокойствие без вопроса');

-- Спокойные шифры короткого ответа: после двух вопросов в тёмном разговоре отвечать, а не спрашивать.
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('short', 'react_calm', 1, 'talk-full: короткий ответ без вопроса'),
  ('short', 'react_soft', 1, 'talk-full: мягкий ответ без вопроса');

-- Активное слушание: ответ начинается с точных слов собеседника («Ты говоришь: «…».»), затем вопрос.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('quote_user', 1, 'Ты говоришь: «{quote}».', 'talk-full: повторить слова собеседника'),
  ('quote_user', 2, 'Слышу: «{quote}».', 'talk-full: показать, что услышано'),
  ('quote_user', 3, 'Запомнила: «{quote}».', 'talk-full: запомнить слова собеседника'),
  ('quote_user', 4, 'Твои слова: «{quote}».', 'talk-full: назвать слова собеседника');
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('share', 'quote_user ask_since', 4, 'talk-full: повторить и спросить о начале'),
  ('share', 'quote_user ask_like', 3, 'talk-full: повторить и спросить о причине'),
  ('plan_share', 'quote_user ask_plan', 3, 'talk-full: повторить и спросить о шаге'),
  ('dream_share', 'quote_user ask_dream', 3, 'talk-full: повторить и спросить о мечте');

-- Поправка темы: «Не музыка, а спорт» — принять поправку и перейти к новой теме.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('correct_ack', 1, 'Понял, тогда про {topic:acc}.', 'talk-full: принять поправку и перейти к теме'),
  ('correct_ack', 2, 'Хорошо, {topic:nom} — это другое.', 'talk-full: признать другую тему'),
  ('correct_ack', 3, 'Спасибо, что поправил.', 'talk-full: поблагодарить за поправку');
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('correction', 'correct_ack', 3, 'talk-full: принять поправку'),
  ('correction', 'correct_ack ask_topic_more', 4, 'talk-full: принять поправку и уточнить'),
  ('correction', 'correct_ack ask_back', 2, 'talk-full: принять поправку и спросить о собеседнике');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.act', 1, 6070, '^(?:это )?не [а-яё -]{2,30},? а (?<topic>[а-яё -]{2,30})$', 'correction', 'talk-full: поправка темы'),
  ('social.outcome', 1, 6070, 'correction', '1', 'talk-full: поправка продолжает разговор');

-- Приветствие по времени суток: движок выбирает роль по часам.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('hi_morning', 1, 'Доброе утро!', 'talk-full: утреннее приветствие'),
  ('hi_morning', 2, 'С добрым утром!', 'talk-full: утреннее приветствие теплое'),
  ('hi_morning', 3, 'Утро доброе!', 'talk-full: утреннее приветствие короткое'),
  ('hi_day', 1, 'Добрый день!', 'talk-full: дневное приветствие'),
  ('hi_day', 2, 'День добрый!', 'talk-full: дневное приветствие короткое'),
  ('hi_day', 3, 'Хорошего дня!', 'talk-full: дневное приветствие с пожеланием'),
  ('hi_evening', 1, 'Добрый вечер!', 'talk-full: вечернее приветствие'),
  ('hi_evening', 2, 'Вечер добрый!', 'talk-full: вечернее приветствие короткое'),
  ('hi_evening', 3, 'Спокойного вечера!', 'talk-full: вечернее приветствие с пожеланием');

-- Гипотеза и вымысел: не путать с фактом картины мира.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('hypothetical', 1, 'Это предположение, а не факт.', 'talk-full: назвать гипотезу гипотезой'),
  ('hypothetical', 2, 'Интересно порассуждать, но факта тут нет.', 'talk-full: отличить вымысел'),
  ('hypothetical', 3, 'Давай считать это вымыслом.', 'talk-full: предложить считать вымыслом');
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('hypothesis', 'hypothetical', 3, 'talk-full: назвать предположение'),
  ('hypothesis', 'hypothetical ask_open', 2, 'talk-full: предположение и открытый вопрос'),
  ('hypothesis', 'hypothetical ask_reason', 1, 'talk-full: предположение и причина');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.act', 1, 9400, '^(?:если бы|представь(?: себе)?|допустим|вообрази)(?![а-яё])', 'hypothesis', 'talk-full: гипотеза или вымысел'),
  ('social.outcome', 1, 9400, 'hypothesis', '0', 'talk-full: вымысел не продолжается как факт');

-- Имя собеседника: запомнить и обратиться.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('name_ack', 1, 'Приятно познакомиться, {name}!', 'talk-full: знакомство по имени'),
  ('name_ack', 2, 'Очень приятно, {name}.', 'talk-full: знакомство коротко'),
  ('name_ack', 3, 'Запомнила: тебя зовут {name}.', 'talk-full: запомнить имя');
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('person_name', 'name_ack', 2, 'talk-full: знакомство по имени'),
  ('person_name', 'name_ack ask_back', 3, 'talk-full: знакомство и встречный вопрос'),
  ('person_name', 'name_ack ask_open', 1, 'talk-full: знакомство и открытая тема');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.act', 1, 9410, '^(?:меня зовут|мо[её] имя) (?<topic>[а-яё-]{2,30})', 'person_name', 'talk-full: назвать своё имя'),
  ('social.outcome', 1, 9410, 'person_name', '1', 'talk-full: знакомство продолжает разговор');

-- Альтернатива: «Кофе или чай?» — ответ про оба варианта.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('choice_ack', 1, 'Ты предлагаешь варианты: {topic} или {option2}.', 'talk-full: назвать оба варианта'),
  ('choice_ack', 2, 'Вопрос о выборе: {topic} или {option2}.', 'talk-full: уточнить выбор'),
  ('choice_ack', 3, 'Есть два варианта: {topic} или {option2}.', 'talk-full: перечислить варианты');
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('choice', 'choice_ack', 3, 'talk-full: ответ об обоих вариантах'),
  ('choice', 'choice_ack ask_reason', 2, 'talk-full: выбор и причина'),
  ('choice', 'ask_reason', 1, 'talk-full: вопрос о причине выбора');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.act', 1, 6060, '^(?:что )?(?<topic>[а-яё -]{2,30}) или (?<topic2>[а-яё -]{2,30})\s*\?$', 'choice', 'talk-full: выбор из двух'),
  ('social.outcome', 1, 6060, 'choice', '1', 'talk-full: выбор продолжает разговор');

-- Нелюбимое: «Не люблю шумные компании».
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('dislike_react', 1, 'Понял, не твоё.', 'talk-full: спокойно принять нелюбимое'),
  ('dislike_react', 2, 'Бывает, что не заходит.', 'talk-full: принять без оценки'),
  ('dislike_react', 3, 'Спасибо, что сказал.', 'talk-full: поблагодарить за прямоту');
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('dislike', 'dislike_react', 3, 'talk-full: принять нелюбимое'),
  ('dislike', 'dislike_react ask_open', 2, 'talk-full: принять и открыть тему'),
  ('dislike', 'dislike_react ask_back', 1, 'talk-full: принять и спросить о собеседнике');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.act', 1, 6049, '(?:^|\s)не (?:люблю|нравится|переношу|терплю) (?<topic>[а-яё -]{2,30})', 'dislike', 'talk-full: нелюбимое'),
  ('social.outcome', 1, 6080, 'dislike', '1', 'talk-full: нелюбимое продолжает разговор');

-- Поправка Риты: «Ты не поняла», «не о том».
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('repair', 1, 'Прости, попробую иначе.', 'talk-full: признать и поправиться'),
  ('repair', 2, 'Понял, спрошу проще.', 'talk-full: упростить вопрос'),
  ('repair', 3, 'Спасибо, что поправил. Скажи иначе?', 'talk-full: попросить переформулировать');
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('repair', 'repair', 3, 'talk-full: признать ошибку понимания'),
  ('repair', 'repair ask_open', 2, 'talk-full: признать и открыть тему'),
  ('repair', 'repair ask_context', 1, 'talk-full: признать и уточнить');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.act', 1, 2125, '(?:ты|вы) (?:меня )?не понял\p{L}*|не о том|я не про это|опять не по делу|не туда', 'repair', 'talk-full: Рита не поняла'),
  ('social.outcome', 1, 2125, 'repair', '1', 'talk-full: поправка продолжает разговор');
