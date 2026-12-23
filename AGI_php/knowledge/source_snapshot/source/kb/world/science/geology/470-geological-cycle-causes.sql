-- Геология: связи и причинные цепочки геологического цикла.
-- Источник: учебные материалы по общей геологии и USGS.

DELETE FROM rita_relation WHERE source = 'world:geology/470';
DELETE FROM rita_essence WHERE source = 'world:geology/470';
DELETE FROM rita_domain_member WHERE source = 'world:geology/470';
DELETE FROM rita_event WHERE source = 'world:geology/470';
DELETE FROM rita_causal WHERE source = 'world:geology/470';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:rock_cycle', 'has_part', 'obj:weathering', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:rock_cycle', 'has_part', 'obj:erosion', NULL, 2, 'kb', 'world:geology/470', 'kb'),
  ('obj:rock_cycle', 'has_part', 'obj:deposition', NULL, 3, 'kb', 'world:geology/470', 'kb'),
  ('obj:rock_cycle', 'has_part', 'obj:metamorphism', NULL, 4, 'kb', 'world:geology/470', 'kb'),
  ('obj:rock_cycle', 'has_part', 'obj:melting', NULL, 5, 'kb', 'world:geology/470', 'kb'),
  ('obj:rock_cycle', 'has_part', 'obj:crystallization', NULL, 6, 'kb', 'world:geology/470', 'kb'),
  ('obj:weathering', 'can', 'act:process', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:erosion', 'can', 'act:move', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:deposition', 'can', 'act:store', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:sediment', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:sedimentary_rock', 'made_of', 'obj:sediment', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:metamorphism', 'used_for', 'act:transform', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:metamorphic_rock', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:melting', 'used_for', 'act:transform', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:crystallization', 'used_for', 'act:process', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:igneous_rock', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:igneous_rock', 'part_of', 'obj:rock_cycle', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:sedimentary_rock', 'part_of', 'obj:rock_cycle', NULL, 2, 'kb', 'world:geology/470', 'kb'),
  ('obj:metamorphic_rock', 'part_of', 'obj:rock_cycle', NULL, 3, 'kb', 'world:geology/470', 'kb'),
  ('obj:uplift', 'can', 'act:move', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:magma', 'part_of', 'obj:earth_mantle', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:weathering', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/470', 'kb'),
  ('obj:rock_cycle', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/470', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:weathering', 2, 'fact', 'fact', '', 'Выветривание разрушает горную породу на поверхности Земли.', 'world:geology/470'),
  ('obj:erosion', 2, 'fact', 'fact', '', 'Эрозия переносит частицы горной породы водой, ветром или льдом.', 'world:geology/470'),
  ('obj:deposition', 2, 'fact', 'fact', '', 'Отложение накапливает частицы там, где поток среды теряет скорость.', 'world:geology/470'),
  ('obj:sedimentary_rock', 2, 'fact', 'fact', '', 'Осадочная порода образуется при уплотнении и цементации осадка.', 'world:geology/470'),
  ('obj:uplift', 2, 'fact', 'fact', '', 'Поднятие выносит глубинные породы ближе к поверхности Земли.', 'world:geology/470'),
  ('obj:melting', 2, 'fact', 'fact', '', 'Плавление превращает горную породу в расплав.', 'world:geology/470'),
  ('obj:crystallization', 2, 'fact', 'fact', '', 'Кристаллизация образует минералы при охлаждении расплава.', 'world:geology/470');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:rock_cycle', 'world:geology/470'),
  ('dom:science.geology', 'obj:weathering', 'world:geology/470'),
  ('dom:science.geology', 'obj:erosion', 'world:geology/470'),
  ('dom:science.geology', 'obj:deposition', 'world:geology/470'),
  ('dom:science.geology', 'obj:sediment', 'world:geology/470'),
  ('dom:science.geology', 'obj:sedimentary_rock', 'world:geology/470'),
  ('dom:science.geology', 'obj:metamorphism', 'world:geology/470'),
  ('dom:science.geology', 'obj:metamorphic_rock', 'world:geology/470'),
  ('dom:science.geology', 'obj:uplift', 'world:geology/470'),
  ('dom:science.geology', 'obj:melting', 'world:geology/470'),
  ('dom:science.geology', 'obj:magma', 'world:geology/470'),
  ('dom:science.geology', 'obj:crystallization', 'world:geology/470'),
  ('dom:science.geology', 'obj:igneous_rock', 'world:geology/470'),
  ('dom:science.geology', 'obj:lava', 'world:geology/470');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:geology470_weathering_starts', 'obj:weathering', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_rock_erodes', 'obj:rock', 'sg', 'разрушаться/разрушиться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_particles_move', 'obj:erosion', 'sg', 'перемещаться/переместиться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_sediment_deposits', 'obj:sediment', 'sg', 'откладываться/отложиться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_sediment_compacts', 'obj:sediment', 'sg', 'уплотняться/уплотниться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_sedimentary_forms', 'obj:sedimentary_rock', 'sg', 'образоваться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_rock_buries', 'obj:rock', 'sg', 'погружаться/погрузиться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_rock_metamorphoses', 'obj:metamorphic_rock', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_rock_uplifts', 'obj:uplift', 'sg', 'поднимать/поднять', 'порода:acc_sg', 0, NULL, 'world:geology/470'),
  ('ev:geology470_rock_melts', 'obj:rock', 'sg', 'плавиться/расплавиться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_magma_crystallizes', 'obj:magma', 'sg', 'кристаллизоваться/закристаллизоваться', '', 0, NULL, 'world:geology/470'),
  ('ev:geology470_igneous_forms', 'obj:igneous_rock', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:geology/470');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:geology470_weathering_starts', 'ev:geology470_rock_erodes', 1, 'world:geology/470'),
  ('ev:geology470_rock_erodes', 'ev:geology470_particles_move', 1, 'world:geology/470'),
  ('ev:geology470_particles_move', 'ev:geology470_sediment_deposits', 1, 'world:geology/470'),
  ('ev:geology470_sediment_deposits', 'ev:geology470_sediment_compacts', 1, 'world:geology/470'),
  ('ev:geology470_sediment_compacts', 'ev:geology470_sedimentary_forms', 1, 'world:geology/470'),
  ('ev:geology470_sedimentary_forms', 'ev:geology470_rock_buries', 1, 'world:geology/470'),
  ('ev:geology470_rock_buries', 'ev:geology470_rock_metamorphoses', 1, 'world:geology/470'),
  ('ev:geology470_rock_metamorphoses', 'ev:geology470_rock_uplifts', 1, 'world:geology/470'),
  ('ev:geology470_rock_uplifts', 'ev:geology470_rock_erodes', 2, 'world:geology/470'),
  ('ev:geology470_rock_metamorphoses', 'ev:geology470_rock_melts', 2, 'world:geology/470'),
  ('ev:geology470_rock_melts', 'ev:geology470_magma_crystallizes', 1, 'world:geology/470'),
  ('ev:geology470_magma_crystallizes', 'ev:geology470_igneous_forms', 1, 'world:geology/470');
