-- Рита: фундамент картины мира на уровне родов (Rita/docs/25-MIND.md, раздел 7). Знание, записанное у рода, наследует
-- каждое понятие ниже — поэтому новое понятие сразу получает ответы о строении, происхождении и слабых местах, даже
-- если о нём самом записано только «X — это Y». Пишет руководитель: строки соединяют ветви наук и техники.
--
--   строение: изделие → материал → вещество → молекулы → атомы …; живое → органы и части тела → ткани → клетки → молекулы;
--   происхождение: у изделий, веществ, живых существ, животных, растений, небесных тел, водоёмов, еды — своё событие
--   появления, связанное со стыками родословной (90-links);
--   слабые места: общие для рода — износ изделий, разрушение материала, болезни живого (только справочно, 23-SAFETY).
--
-- Источники: Большая российская энциклопедия, статьи «Ткань (биол.)», «Клетка», «Белки», «Вещество», «Материал»,
-- «Износ»; учебник «Биология. 9 класс» (строение организма: клетки → ткани → органы).

DELETE FROM rita_concept WHERE source = 'world:foundation';
DELETE FROM rita_relation WHERE source = 'world:foundation';
DELETE FROM rita_essence WHERE source = 'world:foundation';
DELETE FROM rita_event WHERE source = 'world:foundation';
DELETE FROM rita_causal WHERE source = 'world:foundation';
DELETE FROM rita_weakness WHERE source LIKE 'world:foundation%';
DELETE FROM rita_remedy WHERE source LIKE 'world:foundation%';
DELETE FROM rita_sense WHERE source = 'world:foundation';
DELETE FROM rita_domain_member WHERE source = 'world:foundation';


REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:classification', 'object', 'классификация', '', '', 'f', 'kb', 'world:foundation', 'kb', NULL),
  ('obj:interaction', 'object', 'взаимодействие', '', '', 'n', 'kb', 'world:foundation', 'kb', NULL);

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:classification', 1, 'essential', 'is_a', 'obj:notion', 'классификация — распределение предметов, явлений или понятий по классам на основе общих существенных признаков', 'world:foundation'),
  ('obj:interaction', 1, 'essential', 'is_a', 'obj:process', 'взаимодействие — процесс взаимного действия тел, частиц, систем или людей друг на друга', 'world:foundation');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:world', 'obj:classification', 'world:foundation'),
  ('dom:world', 'obj:interaction', 'world:foundation');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  -- Роды
  ('obj:classification', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:interaction', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:paw', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:leaf', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:foundation', 'kb'),
  -- Строение живого: органы и части тела → ткани → клетки → молекулы
  ('obj:organ', 'has_part', 'obj:tissue', NULL, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:body_part', 'has_part', 'obj:tissue', NULL, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:tissue', 'has_part', 'obj:cell', NULL, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:cell', 'has_part', 'obj:molecule', NULL, 2, 'kb', 'world:foundation', 'kb'),
  ('obj:living', 'has_part', 'obj:cell', NULL, 9, 'kb', 'world:foundation', 'kb'),
  ('obj:fur', 'has_part', 'obj:protein', NULL, 1, 'kb', 'world:foundation', 'kb'),
  -- Строение неживого: изделие → материал → вещество → молекулы; элемент → атомы
  ('obj:artifact', 'made_of', 'obj:material', NULL, 9, 'kb', 'world:foundation', 'kb'),
  ('obj:material', 'made_from', 'obj:substance', NULL, 9, 'kb', 'world:foundation', 'kb'),
  ('obj:chemical_element', 'has_part', 'obj:atom', NULL, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:armchair', 'has_part', 'obj:back', 1, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:armchair', 'has_part', 'obj:leg', 4, 2, 'kb', 'world:foundation', 'kb'),
  ('obj:bed', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:building', 'has_part', 'obj:wall', 4, 8, 'kb', 'world:foundation', 'kb'),
  ('obj:building', 'has_part', 'obj:roof', 1, 9, 'kb', 'world:foundation', 'kb'),
  ('obj:door', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:foundation', 'kb'),
  ('obj:celestial_body', 'made_from', 'obj:substance', NULL, 9, 'kb', 'world:foundation', 'kb');




-- Происхождение родов: событие появления каждого рода, связанное с главной линией родословной.
REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:artifacts_appear', 'obj:artifact', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:substances_appear', 'obj:substance', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:living_appear', 'obj:living', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:animals_appear', 'obj:animal', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:plants_appear', 'obj:plant', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:celestial_appear', 'obj:celestial_body', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:water_bodies_appear', 'obj:water_body', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:food_appears', 'obj:food', 'sg', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:particles_appear', 'obj:particle', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:living_units_appear', 'obj:living_unit', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:organs_appear', 'obj:organ', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:activities_appear', 'obj:activity', 'sg', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:notions_appear', 'obj:notion', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:phenomena_appear', 'obj:natural_phenomenon', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:feelings_appear', 'obj:feeling', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:values_appear', 'obj:value', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:time_begins', 'obj:time', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:foundation'),
  ('ev:groups_appear', 'obj:group_people', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:places_appear', 'obj:place', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:communities_appear', 'obj:nat_community', 'pl', 'появляться/появиться', '', 0, NULL, 'world:foundation'),
  ('ev:atmosphere_forms', 'obj:atm_state', 'sg', 'появляться/появиться', '', 0, NULL, 'world:foundation');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:stone_tools_made', 'ev:artifacts_appear', 1, 'world:foundation'),
  ('ev:cloud_enriched', 'ev:substances_appear', 1, 'world:foundation'),
  ('ev:first_cells_appear', 'ev:living_appear', 1, 'world:foundation'),
  ('ev:multicellular_appear', 'ev:animals_appear', 1, 'world:foundation'),
  ('ev:multicellular_appear', 'ev:plants_appear', 2, 'world:foundation'),
  ('ev:stars_form', 'ev:celestial_appear', 1, 'world:foundation'),
  ('ev:earth_forms', 'ev:water_bodies_appear', 1, 'world:foundation'),
  ('ev:agriculture_begins', 'ev:food_appears', 1, 'world:foundation'),
  ('ev:big_bang', 'ev:particles_appear', 3, 'world:foundation'),
  ('ev:first_cells_appear', 'ev:living_units_appear', 2, 'world:foundation'),
  ('ev:multicellular_appear', 'ev:organs_appear', 3, 'world:foundation'),
  ('ev:humans_appear', 'ev:activities_appear', 2, 'world:foundation'),
  ('ev:humans_appear', 'ev:notions_appear', 3, 'world:foundation'),
  ('ev:earth_forms', 'ev:phenomena_appear', 2, 'world:foundation'),
  ('ev:mammals_evolve', 'ev:feelings_appear', 2, 'world:foundation'),
  ('ev:humans_appear', 'ev:values_appear', 4, 'world:foundation'),
  ('ev:big_bang', 'ev:time_begins', 4, 'world:foundation'),
  ('ev:humans_appear', 'ev:groups_appear', 5, 'world:foundation'),
  ('ev:settlements_grow', 'ev:places_appear', 1, 'world:foundation'),
  ('ev:living_appear', 'ev:communities_appear', 1, 'world:foundation'),
  ('ev:earth_forms', 'ev:atmosphere_forms', 3, 'world:foundation');

-- Общие слабые места родов: наследует каждое изделие, материал, живое существо.
REPLACE INTO rita_weakness (concept, n, part, failure, cause_ev, note_ru, source) VALUES
  ('obj:artifact', 1, '', 'obj:wear', 'ev:friction_wears', 'любое изделие со временем изнашивается — особенно там, где детали трутся и где на них приходится нагрузка', 'world:foundation'),
  ('obj:material', 1, '', 'obj:fracture', 'ev:load_exceeds_strength', 'материал разрушается, когда нагрузка превышает его прочность', 'world:foundation'),
  ('obj:living', 1, '', 'obj:disease', '', 'живой организм уязвим для болезней, травм, голода и холода', 'world:foundation');

REPLACE INTO rita_remedy (failure, n, target, kind, obj, note_ru, source) VALUES
  ('obj:wear', 2, '*', 'process', '', 'смазывать трущиеся детали, вовремя менять изношенные и не перегружать изделие', 'world:foundation'),
  ('obj:disease', 1, '*', 'process', '', 'питание, сон, движение и забота, а при болезни — помощь врача или ветеринара', 'world:foundation');
