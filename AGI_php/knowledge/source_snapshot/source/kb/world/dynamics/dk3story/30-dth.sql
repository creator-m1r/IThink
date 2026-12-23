-- Виды произведений и носителей: распознавание по формату и способу восприятия.
-- Источники описаний: Большая российская энциклопедия, статьи «Статья», «Доклад»,
-- «Телевизионная передача», «Подкаст»; связи с действиями — смысловая модель картины мира.
-- Метка строк: world:dynamics/dk3story/30.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3story/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3story/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3story/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3story/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3story/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3story/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3story/30';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3story/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:work_consumption', 'proc:work_reading', 'proc:work_viewing',
  'proc:work_listening', 'proc:work_identification'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:work_consumption', 'proc:work_reading', 'proc:work_viewing',
  'proc:work_listening', 'proc:work_identification'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:work_consumption', 'proc:work_reading', 'proc:work_viewing',
  'proc:work_listening', 'proc:work_identification'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:work_consumption', 'proc:work_reading', 'proc:work_viewing',
  'proc:work_listening', 'proc:work_identification'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:video', 'object', 'видео', '', '', 'n', 'kb', 'world:dynamics/dk3story/30', 'kb', NULL),
  ('obj:article', 'object', 'статья', '', '', 'f', 'kb', 'world:dynamics/dk3story/30', 'kb', NULL),
  ('obj:report', 'object', 'доклад', '', '', 'm', 'kb', 'world:dynamics/dk3story/30', 'kb', NULL),
  ('obj:broadcast', 'object', 'передача', '', '', 'f', 'kb', 'world:dynamics/dk3story/30', 'kb', NULL),
  ('obj:podcast', 'object', 'подкаст', '', '', 'm', 'kb', 'world:dynamics/dk3story/30', 'kb', NULL),
  ('act:listen', 'action', 'слушать', '', '', NULL, 'kb', 'world:dynamics/dk3story/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:video', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:article', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:report', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:broadcast', 'is_a', 'obj:communication', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:podcast', 'is_a', 'obj:communication', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('act:listen', 'is_a', 'act:action', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:video', 'used_for', 'act:watch', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:article', 'used_for', 'act:read', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:report', 'used_for', 'act:listen', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:broadcast', 'used_for', 'act:watch', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:broadcast', 'used_for', 'act:listen', NULL, 2, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:podcast', 'used_for', 'act:listen', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:film', 'used_for', 'act:watch', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb'),
  ('obj:lecture', 'used_for', 'act:listen', NULL, 1, 'kb', 'world:dynamics/dk3story/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:video', 1, 'essential', 'is_a', 'obj:thing', 'видео — произведение или запись, передающая движущиеся изображения, обычно с сопровождающим звуком', 'world:dynamics/dk3story/30 — Большая российская энциклопедия, статья «Видео»'),
  ('obj:article', 1, 'essential', 'is_a', 'obj:text', 'статья — небольшое самостоятельное произведение или сообщение в периодическом или ином издании', 'world:dynamics/dk3story/30 — Большая российская энциклопедия, статья «Статья»'),
  ('obj:report', 1, 'essential', 'is_a', 'obj:text', 'доклад — сообщение, в котором изложены сведения о теме, исследовании или результатах работы', 'world:dynamics/dk3story/30 — Большая российская энциклопедия, статья «Доклад»'),
  ('obj:broadcast', 1, 'essential', 'is_a', 'obj:communication', 'передача — подготовленное содержание, распространяемое для аудитории средствами радио, телевидения или сети', 'world:dynamics/dk3story/30 — Большая российская энциклопедия, статьи «Радиовещание» и «Телевидение»'),
  ('obj:podcast', 1, 'essential', 'is_a', 'obj:communication', 'подкаст — выпуск аудиосодержания, который распространяется в сети и доступен для прослушивания', 'world:dynamics/dk3story/30 — Большая российская энциклопедия, статья «Подкаст»');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('act:listen', 1, 'essential', 'is_a', 'act:action', 'слушать — воспринимать слухом звучащую речь, музыку или другой звук', 'world:dynamics/dk3story/30 — Большая российская энциклопедия, статья «Слух»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture', 'obj:video', 'world:dynamics/dk3story/30'),
  ('dom:culture', 'obj:article', 'world:dynamics/dk3story/30'),
  ('dom:culture', 'obj:report', 'world:dynamics/dk3story/30'),
  ('dom:culture', 'obj:broadcast', 'world:dynamics/dk3story/30'),
  ('dom:culture', 'obj:podcast', 'world:dynamics/dk3story/30'),
  ('dom:culture', 'obj:book', 'world:dynamics/dk3story/30'),
  ('dom:culture', 'obj:film', 'world:dynamics/dk3story/30'),
  ('dom:culture', 'obj:lecture', 'world:dynamics/dk3story/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:work_consumption', 'восприятие произведения', 'social', 'человек получает содержание произведения чтением, просмотром или слушанием', 'world:dynamics/dk3story/30'),
  ('proc:work_reading', 'чтение произведения', 'social', 'человек воспринимает содержание книги, статьи или доклада через письменный текст', 'world:dynamics/dk3story/30'),
  ('proc:work_viewing', 'просмотр произведения', 'social', 'человек воспринимает содержание фильма, видео или передачи через изображение', 'world:dynamics/dk3story/30'),
  ('proc:work_listening', 'слушание произведения', 'social', 'человек воспринимает содержание лекции, доклада, передачи или подкаста через звучащую речь', 'world:dynamics/dk3story/30'),
  ('proc:work_identification', 'узнавание произведения', 'social', 'человек связывает упоминание с произведением по его виду и способу восприятия', 'world:dynamics/dk3story/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:work_consumption', 'agent', 'obj:human', 'воспринимающий человек'),
  ('proc:work_consumption', 'object', 'obj:thing', 'произведение или носитель'),
  ('proc:work_reading', 'agent', 'obj:human', 'читатель'),
  ('proc:work_reading', 'object', 'obj:thing', 'читаемое произведение'),
  ('proc:work_viewing', 'agent', 'obj:human', 'зритель'),
  ('proc:work_viewing', 'object', 'obj:thing', 'просматриваемое произведение'),
  ('proc:work_listening', 'agent', 'obj:human', 'слушатель'),
  ('proc:work_listening', 'object', 'obj:thing', 'слушаемое произведение'),
  ('proc:work_identification', 'agent', 'obj:human', 'узнающий человек'),
  ('proc:work_identification', 'object', 'obj:thing', 'узнаваемое произведение');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:work_consumption', 'is_a', 'proc:a_transfer', 'содержание переходит от произведения к воспринимающему человеку', 'world:dynamics/dk3story/30'),
  ('proc:work_consumption', 'is_a', 'proc:a_interaction', 'человек взаимодействует с произведением', 'world:dynamics/dk3story/30'),
  ('proc:work_consumption', 'concept', 'obj:edition', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_reading', 'is_a', 'proc:work_consumption', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_reading', 'part_of', 'proc:work_consumption', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_reading', 'concept', 'obj:book', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_reading', 'enables', 'proc:work_identification', 'текстовые признаки помогают узнать произведение', 'world:dynamics/dk3story/30'),
  ('proc:work_viewing', 'is_a', 'proc:work_consumption', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_viewing', 'part_of', 'proc:work_consumption', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_viewing', 'concept', 'obj:film', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_viewing', 'enables', 'proc:work_identification', 'изображение помогает узнать произведение', 'world:dynamics/dk3story/30'),
  ('proc:work_listening', 'is_a', 'proc:work_consumption', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_listening', 'part_of', 'proc:work_consumption', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_listening', 'concept', 'obj:lecture', NULL, 'world:dynamics/dk3story/30'),
  ('proc:work_listening', 'enables', 'proc:work_identification', 'звучащая речь помогает узнать произведение', 'world:dynamics/dk3story/30'),
  ('proc:work_identification', 'is_a', 'proc:a_change', 'упоминание переходит из состояния неизвестного в состояние узнанного', 'world:dynamics/dk3story/30'),
  ('proc:work_identification', 'concept', 'obj:edition', NULL, 'world:dynamics/dk3story/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:thing', 'не узнано', 'узнано', 'proc:work_identification', 'человек сопоставил вид произведения и действие восприятия с памятью', '', 1, 'world:dynamics/dk3story/30');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:work_reading', 'читать'), ('proc:work_reading', 'прочитать'), ('proc:work_reading', 'прочесть'),
  ('proc:work_viewing', 'смотреть'), ('proc:work_viewing', 'посмотреть'),
  ('proc:work_listening', 'слушать'), ('proc:work_listening', 'послушать'),
  ('proc:work_identification', 'узнать'), ('proc:work_identification', 'распознать');
