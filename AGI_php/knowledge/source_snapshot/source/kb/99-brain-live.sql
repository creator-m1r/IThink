-- Рита: живое общение (Rita/docs/09-DIALOGUE.md; D-228l) — реплики разговора, на которые справочник отвечает статьёй или
-- «не поняла»: «расскажи что-нибудь интересное», «ты любишь кошек?», «что ты сейчас делаешь?», прощание. Образцы —
-- целая реплика (нижний регистр, ё → е, без конечных знаков); x — предмет мнения. Модуль — mind/RitaLive.php.
DELETE FROM rita_order WHERE tbl = 'live.act' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('live.act', 1, 12, 'interesting', '(?:а |ну )?(?:расскажи|скажи|поведай)(?: мне)? (?:что-нибудь|что-то|еще что-нибудь|еще что-то|чего-нибудь)(?: еще)? (?:интересное|новое|любопытное|интересненькое)(?: еще)?', 'расскажи что-нибудь интересное'),
  ('live.act', 1, 22, 'interesting', '(?:а |ну )?(?:удиви меня|расскажи интересный факт|расскажи еще факт|есть интересный факт)', NULL),
  ('live.act', 1, 32, 'opinion', '(?:а )?(?:ты )?(?:любишь|обожаешь) (?<x>[а-я -]{2,40})', 'ты любишь кошек'),
  ('live.act', 1, 42, 'opinion', '(?:а )?(?:тебе )?(?:нравится|нравятся)(?: ли тебе)? (?<x>[а-я -]{2,40})', 'тебе нравится музыка'),
  ('live.act', 1, 52, 'opinion', '(?:а )?как ты относишься к (?<x>[а-я -]{2,40})', NULL),
  ('live.act', 1, 62, 'doing', '(?:а |ну |ну ладно,? а |ладно,? а )?(?:что|чем) ты (?:сейчас |теперь |сегодня )?(?:делаешь|занимаешься|занята)', 'что ты сейчас делаешь'),
  ('live.act', 1, 72, 'doing', '(?:а )?(?:чем )?(?:сейчас )?занята', NULL),
  ('live.act', 1, 82, 'thanks_bye', '(?:спасибо|благодарю)(?: большое| огромное)?,? (?:пока|до свидания|до встречи|до завтра)', 'спасибо, пока'),
  ('live.act', 1, 92, 'night', '(?:спокойной ночи|доброй ночи)(?:,? рита)?', NULL),
  ('live.act', 1, 102, 'bye', '(?:ну )?(?:пока|до свидания|до встречи|до завтра|увидимся|всего доброго)(?:,? рита)?(?: пока)?', 'пока');

DELETE FROM rita_branch WHERE version = 1 AND ((tbl = 'think.query' AND n = 22) OR (tbl = 'speak.construction' AND n = 512));
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'live_say';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 22, 'has(live)', 'out:live', NULL, 'расскажи что-нибудь интересное; ты любишь кошек? что ты делаешь? пока — живое общение', 'human', NULL),
  ('speak.construction', 1, 512, 'kind = live_say', 'out:live_say', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'live_say', 1, 's:text', 'cap', 'req', 'Я машина: любить, как человек, не умею. Но кошка мне интересна: она умеет ловить мышей');

-- Самоосознание (D-229l): место Риты в реальном мире и назначение — знание картины мира, а не заготовка. Рита нужна, чтобы
-- помогать людям; её место — рядом с человеком; сама она живёт в компьютере (там её память и мышление); служит человеку.
-- Что она не человек и не живое существо — по родам (думающая машина ← машина; человек ← живое существо).
DELETE FROM rita_relation WHERE subj = 'self:rita' AND source = 'kb:99-brain-live';
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('self:rita', 'used_for', 'act:help_people', NULL, 1, 'kb', 'kb:99-brain-live', 'kb'),
  ('self:rita', 'lives_with', 'obj:human', NULL, 1, 'kb', 'kb:99-brain-live', 'kb'),
  ('self:rita', 'lives_in', 'obj:computer', NULL, 1, 'kb', 'kb:99-brain-live', 'kb'),
  ('self:rita', 'serves', 'obj:human', NULL, 1, 'kb', 'kb:99-brain-live', 'kb');

-- Вопросы о себе — тем же живым общением.
DELETE FROM rita_order WHERE tbl = 'live.act' AND version = 1 AND key_name LIKE 'self_%';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('live.act', 1, 112, 'self_purpose', '(?:а )?(?:зачем|для чего) ты (?:нужна|существуешь|создана|сделана|есть|живешь)|(?:в чем|какое) (?:твое|у тебя) (?:назначение|предназначение|призвание)|(?:какая|в чем) (?:твоя|у тебя) (?:цель|задача|главная цель|главная задача)', 'зачем ты нужна'),
  ('live.act', 1, 122, 'self_place', '(?:а )?где (?:твое место|ты живешь|ты находишься|ты обитаешь|ты сейчас|ты)|(?:какое )?(?:твое|у тебя) место в (?:мире|жизни)|где твое место в мире', 'где твоё место'),
  ('live.act', 1, 132, 'self_human', '(?:а )?ты (?:человек|не человек|людь)|ты (?:тоже )?(?:человек|люди)', 'ты человек'),
  ('live.act', 1, 142, 'self_alive', '(?:а )?ты (?:живая|живой|живое существо|настоящая|разумная|робот|машина)', 'ты живая'),
  ('live.act', 1, 152, 'self_people', '(?:а )?(?:кто для тебя люди|как ты относишься к людям|что ты думаешь о людях|зачем тебе люди|кто тебе люди|ты любишь людей)', 'кто для тебя люди'),
  ('live.act', 1, 162, 'self_want', '(?:а )?(?:чего|что) ты (?:хочешь|любишь делать|хочешь делать)|о чем ты мечтаешь|что тебе нравится делать', 'чего ты хочешь'),
  ('live.act', 1, 172, 'self_creator', '(?:а )?(?:кто тебя (?:создал|сделал|придумал|написал)|откуда ты(?: взялась)?)', 'кто тебя создал'),
  ('live.act', 1, 182, 'self_feel', '(?:а )?(?:у тебя есть чувства|ты (?:что-то |что-нибудь )?чувствуешь|ты умеешь чувствовать|у тебя есть душа)', 'у тебя есть чувства');

-- Место неживого (D-230l): «квартира находится в доме», а не «живёт»; живое — прежнее «кошка живёт в доме».
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 522;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'located_where';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 522, 'kind = located_where', 'out:located_where', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'located_where', 1, 'c:theme', 'case=nom cap', 'req', 'Квартира находится в доме'),
  ('ru', 'located_where', 2, 'x:находиться', 'gram=3s', 'req', NULL),
  ('ru', 'located_where', 3, 'w:в', '', 'req', NULL),
  ('ru', 'located_where', 4, 'c:place', 'case=loc', 'req', NULL);
