-- Литература: понятия литературного анализа — тема, идея, конфликт, композиция,
-- части сюжета, повествовательные формы, художественный образ и стиль.
-- Метка строк — source = 'world:literature/160'.

DELETE FROM rita_concept WHERE source = 'world:literature/160';
DELETE FROM rita_relation WHERE source = 'world:literature/160';
DELETE FROM rita_essence WHERE source = 'world:literature/160';
DELETE FROM rita_domain_member WHERE source = 'world:literature/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:literary_theme', 'object', 'тема', 'литературный', '', 'f', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:literary_idea', 'object', 'идея', 'литературный', '', 'f', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:literary_conflict', 'object', 'конфликт', 'литературный', '', 'm', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:literary_composition', 'object', 'композиция', 'литературный', '', 'f', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:literary_exposition', 'object', 'экспозиция', 'литературный', '', 'f', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:plot_start', 'object', 'завязка', '', '', 'f', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:action_development', 'object', 'развитие', '', 'действие:gen_sg', 'n', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:fabula', 'object', 'фабула', '', '', 'f', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:literary_space', 'object', 'пространство', 'литературный', '', 'n', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:literary_dialogue', 'object', 'диалог', 'литературный', '', 'm', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:literary_monologue', 'object', 'монолог', 'литературный', '', 'm', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:remark', 'object', 'ремарка', '', '', 'f', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:lyrical_hero', 'object', 'герой', 'лирический', '', 'm', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:literary_image', 'object', 'образ', 'художественный', '', 'm', 'kb', 'world:literature/160', 'kb', NULL),
  ('obj:literary_style', 'object', 'стиль', 'литературный', '', 'm', 'kb', 'world:literature/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:literary_theme', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_idea', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_conflict', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_composition', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_exposition', 'is_a', 'obj:literary_composition', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:plot_start', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:action_development', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:fabula', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_space', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_dialogue', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_monologue', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:remark', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:lyrical_hero', 'is_a', 'obj:personage', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_image', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_style', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_exposition', 'part_of', 'obj:literary_composition', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:plot_start', 'part_of', 'obj:plot', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:action_development', 'part_of', 'obj:plot', NULL, 2, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_conflict', 'part_of', 'obj:plot', NULL, 3, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_theme', 'part_of', 'obj:literature', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_idea', 'part_of', 'obj:literature', NULL, 2, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_composition', 'part_of', 'obj:literature', NULL, 3, 'kb', 'world:literature/160', 'kb'),
  ('obj:fabula', 'part_of', 'obj:literature', NULL, 4, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_space', 'part_of', 'obj:literature', NULL, 5, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_dialogue', 'part_of', 'obj:literature', NULL, 6, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_monologue', 'part_of', 'obj:literature', NULL, 7, 'kb', 'world:literature/160', 'kb'),
  ('obj:remark', 'part_of', 'obj:play', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:lyrical_hero', 'part_of', 'obj:lyric', NULL, 1, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_image', 'part_of', 'obj:literature', NULL, 8, 'kb', 'world:literature/160', 'kb'),
  ('obj:literary_style', 'part_of', 'obj:literature', NULL, 9, 'kb', 'world:literature/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:literary_theme', 1, 'essential', 'is_a', 'obj:notion', 'литературная тема — круг жизненных явлений и вопросов, который изображён в произведении', 'world:literature/160'),
  ('obj:literary_theme', 2, 'fact', 'fact', '', 'Тема произведения может быть связана с историей, природой, любовью или выбором человека.', 'world:literature/160'),
  ('obj:literary_idea', 1, 'essential', 'is_a', 'obj:notion', 'литературная идея — главная мысль произведения, выражающая авторское осмысление темы', 'world:literature/160'),
  ('obj:literary_idea', 2, 'fact', 'fact', '', 'Идея раскрывается через события, образы и речь персонажей.', 'world:literature/160'),
  ('obj:literary_conflict', 1, 'essential', 'is_a', 'obj:notion', 'литературный конфликт — столкновение сил, интересов или взглядов, которое движет действие произведения', 'world:literature/160'),
  ('obj:literary_conflict', 2, 'fact', 'fact', '', 'Конфликт бывает внешним между персонажами и внутренним в сознании героя.', 'world:literature/160'),
  ('obj:literary_composition', 1, 'essential', 'is_a', 'obj:notion', 'литературная композиция — построение произведения и связь его частей в единое целое', 'world:literature/160'),
  ('obj:literary_composition', 2, 'fact', 'fact', '', 'Композиция может включать повтор, контраст, рамку, пролог и эпилог.', 'world:literature/160'),
  ('obj:literary_exposition', 1, 'essential', 'is_a', 'obj:literary_composition', 'литературная экспозиция — часть сюжета, которая знакомит с местом, временем и героями до начала основного конфликта', 'world:literature/160'),
  ('obj:plot_start', 1, 'essential', 'is_a', 'obj:part_notion', 'завязка — часть сюжета, в которой возникает основное событие или конфликт', 'world:literature/160'),
  ('obj:action_development', 1, 'essential', 'is_a', 'obj:part_notion', 'развитие действия — часть сюжета, в которой конфликт постепенно усиливается и приводит к кульминации', 'world:literature/160'),
  ('obj:fabula', 1, 'essential', 'is_a', 'obj:notion', 'фабула — события произведения в их последовательности и причинной связи', 'world:literature/160'),
  ('obj:literary_space', 1, 'essential', 'is_a', 'obj:notion', 'литературное пространство — изображённая в произведении система мест и отношений между ними', 'world:literature/160'),
  ('obj:literary_dialogue', 1, 'essential', 'is_a', 'obj:text', 'литературный диалог — разговор двух или нескольких персонажей, переданный в тексте произведения', 'world:literature/160'),
  ('obj:literary_monologue', 1, 'essential', 'is_a', 'obj:text', 'литературный монолог — развернутая речь одного персонажа в произведении', 'world:literature/160'),
  ('obj:remark', 1, 'essential', 'is_a', 'obj:text', 'ремарка — авторское пояснение в пьесе о месте действия, движении, интонации или состоянии героя', 'world:literature/160'),
  ('obj:lyrical_hero', 1, 'essential', 'is_a', 'obj:personage', 'лирический герой — образ переживающего героя, чьи чувства и мысли выражены в лирическом произведении', 'world:literature/160'),
  ('obj:literary_image', 1, 'essential', 'is_a', 'obj:notion', 'художественный образ — созданное словом конкретно-чувственное представление о человеке, предмете или явлении', 'world:literature/160'),
  ('obj:literary_style', 1, 'essential', 'is_a', 'obj:notion', 'литературный стиль — своеобразие языка и художественных средств, характерное для автора или произведения', 'world:literature/160');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.literature', 'obj:literary_theme', 'world:literature/160'),
  ('dom:culture.literature', 'obj:literary_idea', 'world:literature/160'),
  ('dom:culture.literature', 'obj:literary_conflict', 'world:literature/160'),
  ('dom:culture.literature', 'obj:literary_composition', 'world:literature/160'),
  ('dom:culture.literature', 'obj:literary_exposition', 'world:literature/160'),
  ('dom:culture.literature', 'obj:plot_start', 'world:literature/160'),
  ('dom:culture.literature', 'obj:action_development', 'world:literature/160'),
  ('dom:culture.literature', 'obj:fabula', 'world:literature/160'),
  ('dom:culture.literature', 'obj:literary_space', 'world:literature/160'),
  ('dom:culture.literature', 'obj:literary_dialogue', 'world:literature/160'),
  ('dom:culture.literature', 'obj:literary_monologue', 'world:literature/160'),
  ('dom:culture.literature', 'obj:remark', 'world:literature/160'),
  ('dom:culture.literature', 'obj:lyrical_hero', 'world:literature/160'),
  ('dom:culture.literature', 'obj:literary_image', 'world:literature/160'),
  ('dom:culture.literature', 'obj:literary_style', 'world:literature/160');
