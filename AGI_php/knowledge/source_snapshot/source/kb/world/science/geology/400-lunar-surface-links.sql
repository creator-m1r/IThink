-- Геология Луны: дополнительные значения и связи для ударных форм поверхности.
-- Источник: NASA Lunar Reconnaissance Orbiter, USGS Astrogeology и учебные материалы по геологии Луны.

DELETE FROM rita_relation WHERE source = 'world:geology/400';
DELETE FROM rita_essence WHERE source = 'world:geology/400';
DELETE FROM rita_domain_member WHERE source = 'world:geology/400';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:anorthosite', 'part_of', 'obj:lunar_highland', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:mascon', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:ejecta_blanket', 'has_part', 'obj:impact_melt', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:crater_chain', 'has_part', 'obj:crater', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:rayed_crater', 'has_part', 'obj:ejecta_blanket', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:volatile_deposit', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:pyroclastic_deposit', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:space_weathering', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:micrometeorite', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:impact_gardening', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:lunar_swirl', 'used_for', 'act:observe', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:mascon', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:anorthosite', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:rock', 'disjoint', 'obj:landform', NULL, 1, 'kb', 'world:geology/400', 'kb'),
  ('obj:meteorite', 'disjoint', 'obj:sediment', NULL, 1, 'kb', 'world:geology/400', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:anorthosite', 3, 'fact', 'fact', '', 'Анортозит образуется при кристаллизации магмы и преобладает в древней лунной коре.', 'world:geology/400'),
  ('obj:mascon', 3, 'fact', 'fact', '', 'Маскон создаёт локальную положительную гравитационную аномалию.', 'world:geology/400'),
  ('obj:ejecta_blanket', 3, 'fact', 'fact', '', 'Ударный покров выброса окружает свежий крупный кратер.', 'world:geology/400'),
  ('obj:impact_melt', 3, 'fact', 'fact', '', 'Ударный расплав застывает в пределах и вокруг ударного кратера.', 'world:geology/400'),
  ('obj:crater_chain', 3, 'fact', 'fact', '', 'Кратерная цепочка состоит из нескольких ударных кратеров, расположенных примерно по одной линии.', 'world:geology/400'),
  ('obj:lunar_swirl', 3, 'fact', 'fact', '', 'Лунный вихрь не является возвышенностью или впадиной, а представляет собой рисунок яркости поверхности.', 'world:geology/400'),
  ('obj:space_weathering', 3, 'fact', 'fact', '', 'Космическое выветривание вызывают солнечный ветер и мелкие метеоритные удары.', 'world:geology/400'),
  ('obj:micrometeorite', 3, 'fact', 'fact', '', 'Микрометеорит оставляет небольшой ударный след на поверхности без атмосферы.', 'world:geology/400'),
  ('obj:volatile_deposit', 3, 'fact', 'fact', '', 'Летучее отложение на Луне может включать водяной лёд.', 'world:geology/400'),
  ('obj:impact_gardening', 3, 'fact', 'fact', '', 'Ударное перемешивание превращает верхний слой реголита в неоднородную смесь обломков.', 'world:geology/400'),
  ('obj:wrinkle_ridge', 3, 'fact', 'fact', '', 'Морщинистый хребет обычно образуется при сжатии и деформации базальтовой равнины.', 'world:geology/400'),
  ('obj:rayed_crater', 3, 'fact', 'fact', '', 'Лучевые полосы кратера постепенно становятся менее заметными из-за космического выветривания.', 'world:geology/400'),
  ('obj:pyroclastic_deposit', 3, 'fact', 'fact', '', 'Пирокластическое отложение содержит частицы, выброшенные при взрывном вулканизме.', 'world:geology/400');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:anorthosite', 'world:geology/400'),
  ('dom:science.geology', 'obj:mascon', 'world:geology/400'),
  ('dom:science.geology', 'obj:ejecta_blanket', 'world:geology/400'),
  ('dom:science.geology', 'obj:impact_melt', 'world:geology/400'),
  ('dom:science.geology', 'obj:crater_chain', 'world:geology/400'),
  ('dom:science.geology', 'obj:lunar_swirl', 'world:geology/400'),
  ('dom:science.geology', 'obj:space_weathering', 'world:geology/400'),
  ('dom:science.geology', 'obj:micrometeorite', 'world:geology/400'),
  ('dom:science.geology', 'obj:volatile_deposit', 'world:geology/400'),
  ('dom:science.geology', 'obj:impact_gardening', 'world:geology/400'),
  ('dom:science.geology', 'obj:wrinkle_ridge', 'world:geology/400'),
  ('dom:science.geology', 'obj:rayed_crater', 'world:geology/400'),
  ('dom:science.geology', 'obj:pyroclastic_deposit', 'world:geology/400');
