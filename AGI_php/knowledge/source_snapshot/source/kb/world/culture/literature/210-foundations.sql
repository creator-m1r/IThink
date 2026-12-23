-- Литература: базовые понятия о тексте, направлениях и стихотворном размере.
-- Метка строк — source = 'world:literature/210'.
-- Сведения: учебник литературы для средней школы; Большая российская энциклопедия,
-- статьи «Реализм», «Романтизм», «Модернизм», «Хронотоп».

DELETE FROM rita_concept WHERE source = 'world:literature/210';
DELETE FROM rita_relation WHERE source = 'world:literature/210';
DELETE FROM rita_essence WHERE source = 'world:literature/210';
DELETE FROM rita_domain_member WHERE source = 'world:literature/210';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:literary_text', 'object', 'текст', 'литературный', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:literary_detail', 'object', 'деталь', 'художественный', '', 'f', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:literary_direction', 'object', 'направление', 'литературный', '', 'n', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:literary_realism', 'object', 'реализм', '', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:literary_romanticism', 'object', 'романтизм', '', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:literary_modernism', 'object', 'модернизм', '', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:literary_motif', 'object', 'мотив', 'литературный', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:narrative_perspective', 'object', 'точка', 'повествовательный', 'зрение:gen_sg', 'f', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:authorial_position', 'object', 'позиция', 'авторский', '', 'f', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:metrical_foot', 'object', 'стопа', 'стихотворный', '', 'f', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:iamb', 'object', 'ямб', '', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:trochee', 'object', 'хорей', '', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:dactyl', 'object', 'дактиль', '', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:amphibrach', 'object', 'амфибрахий', '', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:anapest', 'object', 'анапест', '', '', 'm', 'kb', 'world:literature/210', 'kb', NULL),
  ('obj:rhyme_scheme', 'object', 'схема', '', 'рифмовка:gen_sg', 'f', 'kb', 'world:literature/210', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:literary_text', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:literary_text', 'part_of', 'obj:literature', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:literary_detail', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:literary_direction', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:literary_direction', 'part_of', 'obj:literature', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:literary_realism', 'is_a', 'obj:literary_direction', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:literary_romanticism', 'is_a', 'obj:literary_direction', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:literary_modernism', 'is_a', 'obj:literary_direction', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:literary_motif', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:narrative_perspective', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:authorial_position', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:metrical_foot', 'is_a', 'obj:literary_meter', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:iamb', 'is_a', 'obj:metrical_foot', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:trochee', 'is_a', 'obj:metrical_foot', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:dactyl', 'is_a', 'obj:metrical_foot', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:amphibrach', 'is_a', 'obj:metrical_foot', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:anapest', 'is_a', 'obj:metrical_foot', NULL, 1, 'kb', 'world:literature/210', 'kb'),
  ('obj:rhyme_scheme', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/210', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:literary_text', 1, 'essential', 'is_a', 'obj:text', 'литературный текст — словесное произведение, созданное как художественное целое', 'world:literature/210'),
  ('obj:literary_text', 2, 'fact', 'fact', '', 'Литературный текст может быть написан в прозе или в стихах.', 'world:literature/210'),
  ('obj:literary_detail', 1, 'essential', 'is_a', 'obj:literary_device', 'художественная деталь — значимая подробность, которая помогает раскрыть образ или смысл произведения', 'world:literature/210'),
  ('obj:literary_detail', 2, 'fact', 'fact', '', 'Деталью может быть предмет, жест, черта внешности или особенность речи героя.', 'world:literature/210'),
  ('obj:literary_direction', 1, 'essential', 'is_a', 'obj:notion', 'литературное направление — совокупность произведений с общими принципами изображения мира и художественными особенностями', 'world:literature/210'),
  ('obj:literary_direction', 2, 'fact', 'fact', '', 'К литературным направлениям относят реализм, романтизм и модернизм.', 'world:literature/210'),
  ('obj:literary_realism', 1, 'essential', 'is_a', 'obj:literary_direction', 'реализм — литературное направление, изображающее жизнь в её узнаваемых общественных и исторических формах', 'world:literature/210'),
  ('obj:literary_realism', 2, 'fact', 'fact', '', 'Русский реализм представлен произведениями Льва Толстого, Фёдора Достоевского и Антона Чехова.', 'world:literature/210'),
  ('obj:literary_romanticism', 1, 'essential', 'is_a', 'obj:literary_direction', 'романтизм — литературное направление, противопоставляющее идеал и мечту повседневной действительности', 'world:literature/210'),
  ('obj:literary_romanticism', 2, 'fact', 'fact', '', 'Для романтизма характерен исключительный герой в необычных обстоятельствах.', 'world:literature/210'),
  ('obj:literary_modernism', 1, 'essential', 'is_a', 'obj:literary_direction', 'модернизм — совокупность литературных направлений, стремившихся обновить художественный язык и способы изображения мира', 'world:literature/210'),
  ('obj:literary_modernism', 2, 'fact', 'fact', '', 'К модернизму относят символизм, футуризм и другие направления.', 'world:literature/210'),
  ('obj:literary_motif', 1, 'essential', 'is_a', 'obj:notion', 'литературный мотив — повторяющийся образ или смысловой элемент, который проходит через произведение или ряд произведений', 'world:literature/210'),
  ('obj:literary_motif', 2, 'fact', 'fact', '', 'Мотив дороги часто обозначает путь героя и изменение его жизни.', 'world:literature/210'),
  ('obj:narrative_perspective', 1, 'essential', 'is_a', 'obj:notion', 'повествовательная точка зрения — положение, с которого рассказчик или персонаж воспринимает и сообщает события', 'world:literature/210'),
  ('obj:narrative_perspective', 2, 'fact', 'fact', '', 'Точка зрения влияет на то, какие события и мысли доступны читателю.', 'world:literature/210'),
  ('obj:authorial_position', 1, 'essential', 'is_a', 'obj:notion', 'авторская позиция — отношение автора к изображённым событиям, героям и проблемам произведения', 'world:literature/210'),
  ('obj:authorial_position', 2, 'fact', 'fact', '', 'Авторская позиция выражается не только прямо, но и через сюжет, детали и речь персонажей.', 'world:literature/210'),
  ('obj:metrical_foot', 1, 'essential', 'is_a', 'obj:literary_meter', 'стихотворная стопа — повторяющееся сочетание ударных и безударных слогов, образующее основу стихотворного размера', 'world:literature/210'),
  ('obj:iamb', 1, 'essential', 'is_a', 'obj:metrical_foot', 'ямб — двусложная стихотворная стопа с ударением на втором слоге', 'world:literature/210'),
  ('obj:trochee', 1, 'essential', 'is_a', 'obj:metrical_foot', 'хорей — двусложная стихотворная стопа с ударением на первом слоге', 'world:literature/210'),
  ('obj:dactyl', 1, 'essential', 'is_a', 'obj:metrical_foot', 'дактиль — трёхсложная стихотворная стопа с ударением на первом слоге', 'world:literature/210'),
  ('obj:amphibrach', 1, 'essential', 'is_a', 'obj:metrical_foot', 'амфибрахий — трёхсложная стихотворная стопа с ударением на втором слоге', 'world:literature/210'),
  ('obj:anapest', 1, 'essential', 'is_a', 'obj:metrical_foot', 'анапест — трёхсложная стихотворная стопа с ударением на третьем слоге', 'world:literature/210'),
  ('obj:rhyme_scheme', 1, 'essential', 'is_a', 'obj:notion', 'схема рифмовки — порядок рифм в стихотворных строках строфы', 'world:literature/210'),
  ('obj:rhyme_scheme', 2, 'fact', 'fact', '', 'Основные виды рифмовки — парная, перекрёстная и кольцевая.', 'world:literature/210');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.literature', 'obj:literary_text', 'world:literature/210'),
  ('dom:culture.literature', 'obj:literary_detail', 'world:literature/210'),
  ('dom:culture.literature', 'obj:literary_direction', 'world:literature/210'),
  ('dom:culture.literature', 'obj:literary_realism', 'world:literature/210'),
  ('dom:culture.literature', 'obj:literary_romanticism', 'world:literature/210'),
  ('dom:culture.literature', 'obj:literary_modernism', 'world:literature/210'),
  ('dom:culture.literature', 'obj:literary_motif', 'world:literature/210'),
  ('dom:culture.literature', 'obj:narrative_perspective', 'world:literature/210'),
  ('dom:culture.literature', 'obj:authorial_position', 'world:literature/210'),
  ('dom:culture.literature', 'obj:metrical_foot', 'world:literature/210'),
  ('dom:culture.literature', 'obj:iamb', 'world:literature/210'),
  ('dom:culture.literature', 'obj:trochee', 'world:literature/210'),
  ('dom:culture.literature', 'obj:dactyl', 'world:literature/210'),
  ('dom:culture.literature', 'obj:amphibrach', 'world:literature/210'),
  ('dom:culture.literature', 'obj:anapest', 'world:literature/210'),
  ('dom:culture.literature', 'obj:rhyme_scheme', 'world:literature/210');
