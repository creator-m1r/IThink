DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3story/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3story/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3story/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3story/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3story/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3story/20';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3story/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:detective', 'object', 'детектив', '', '', 'm', 'kb', 'world:dynamics/dk3story/20', 'kb', NULL),
  ('obj:adventure', 'object', 'приключение', '', '', 'n', 'kb', 'world:dynamics/dk3story/20', 'kb', NULL),
  ('obj:science_fiction', 'object', 'фантастика', 'научная', '', 'f', 'kb', 'world:dynamics/dk3story/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:detective', 'is_a', 'obj:literary_genre', NULL, 1, 'kb', 'world:dynamics/dk3story/20', 'kb'),
  ('obj:adventure', 'is_a', 'obj:literary_genre', NULL, 1, 'kb', 'world:dynamics/dk3story/20', 'kb'),
  ('obj:science_fiction', 'is_a', 'obj:literary_genre', NULL, 1, 'kb', 'world:dynamics/dk3story/20', 'kb'),
  ('obj:biography', 'is_a', 'obj:literary_genre', NULL, 2, 'kb', 'world:dynamics/dk3story/20', 'kb'),
  ('obj:detective', 'has_part', 'obj:plot', NULL, 1, 'kb', 'world:dynamics/dk3story/20', 'kb'),
  ('obj:adventure', 'has_part', 'obj:plot', NULL, 1, 'kb', 'world:dynamics/dk3story/20', 'kb'),
  ('obj:science_fiction', 'has_part', 'obj:plot', NULL, 1, 'kb', 'world:dynamics/dk3story/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:detective', 1, 'essential', 'is_a', 'obj:literary_genre', 'детектив — литературный жанр, в котором раскрытие тайны или преступления организует развитие сюжета', 'world:dynamics/dk3story/20 — учебник литературы, 5–9 класс'),
  ('obj:adventure', 1, 'essential', 'is_a', 'obj:literary_genre', 'приключение — литературный жанр, в котором герой проходит опасные или необычные события на пути к цели', 'world:dynamics/dk3story/20 — учебник литературы, 5–9 класс'),
  ('obj:science_fiction', 1, 'essential', 'is_a', 'obj:literary_genre', 'научная фантастика — литературный жанр, который строит повествование на допущениях о науке, технике или возможном будущем', 'world:dynamics/dk3story/20 — учебник литературы, 5–9 класс');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.literature', 'obj:detective', 'world:dynamics/dk3story/20'),
  ('dom:culture.literature', 'obj:adventure', 'world:dynamics/dk3story/20'),
  ('dom:culture.literature', 'obj:science_fiction', 'world:dynamics/dk3story/20'),
  ('dom:culture.literature', 'obj:biography', 'world:dynamics/dk3story/20');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:narrative', 'concept', 'obj:novel', 'роман разворачивает повествование через последовательность событий', 'world:dynamics/dk3story/20'),
  ('proc:plot_arc', 'concept', 'obj:novel', 'роман обычно организует сюжетную линию от завязки к развязке', 'world:dynamics/dk3story/20'),
  ('proc:narrative', 'concept', 'obj:novelette', 'повесть разворачивает повествование через последовательность событий', 'world:dynamics/dk3story/20'),
  ('proc:plot_arc', 'concept', 'obj:novelette', 'повесть обычно организует сюжетную линию от завязки к развязке', 'world:dynamics/dk3story/20'),
  ('proc:narrative', 'concept', 'obj:detective', 'детектив строит повествование вокруг раскрытия тайны', 'world:dynamics/dk3story/20'),
  ('proc:story_quest', 'concept', 'obj:detective', 'поиск улики или ответа движет детективный сюжет', 'world:dynamics/dk3story/20'),
  ('proc:plot_arc', 'concept', 'obj:detective', 'детективный сюжет ведёт от тайны к раскрытию', 'world:dynamics/dk3story/20'),
  ('proc:story_hero_path', 'concept', 'obj:adventure', 'приключенческий жанр часто строится как путь героя через испытания', 'world:dynamics/dk3story/20'),
  ('proc:story_trials', 'concept', 'obj:adventure', 'приключение обычно включает опасные испытания', 'world:dynamics/dk3story/20'),
  ('proc:story_journey_return', 'concept', 'obj:adventure', 'приключение может завершаться возвращением героя', 'world:dynamics/dk3story/20'),
  ('proc:narrative', 'concept', 'obj:science_fiction', 'научная фантастика разворачивает повествование вокруг научного или технического допущения', 'world:dynamics/dk3story/20'),
  ('proc:story_hero_path', 'concept', 'obj:science_fiction', 'научно-фантастический сюжет может вести героя через необычный мир и испытания', 'world:dynamics/dk3story/20'),
  ('proc:narrative', 'concept', 'obj:biography', 'биография организует повествование о последовательности событий жизни человека', 'world:dynamics/dk3story/20');
