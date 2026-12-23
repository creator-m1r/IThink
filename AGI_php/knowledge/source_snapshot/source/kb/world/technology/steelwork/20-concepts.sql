-- Металлоконструкции: связи проката, узлов и элементов стального каркаса.
-- Метка строк — source = 'world:steelwork/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Новые понятия: стойка, ригель, конструктивная связь и фланец; остальные понятия принадлежат прежним ветвям.
-- Сведения: СП 16.13330.2017 «Стальные конструкции»; ГОСТ 27772-2015; учебник «Металлические конструкции».

DELETE FROM rita_concept WHERE source = 'world:steelwork/20';
DELETE FROM rita_relation WHERE source = 'world:steelwork/20';
DELETE FROM rita_essence WHERE source = 'world:steelwork/20';
DELETE FROM rita_domain_member WHERE source = 'world:steelwork/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:steel_upright', 'object', 'стойка', 'стальной', '', 'f', 'kb', 'world:steelwork/20', 'kb', NULL),
  ('obj:steel_girder', 'object', 'ригель', '', '', 'm', 'kb', 'world:steelwork/20', 'kb', NULL),
  ('obj:brace', 'object', 'связь', 'конструктивный', '', 'f', 'kb', 'world:steelwork/20', 'kb', NULL),
  ('obj:flange', 'object', 'фланец', '', '', 'm', 'kb', 'world:steelwork/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel_upright', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steel_girder', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:brace', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:flange', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steel_upright', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steel_girder', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:brace', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:flange', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steel_upright', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steel_girder', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:brace', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:flange', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steel_upright', 'used_for', 'act:work', NULL, 4, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steel_girder', 'used_for', 'act:work', NULL, 4, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:brace', 'used_for', 'act:fasten', NULL, 4, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:flange', 'used_for', 'act:fasten', NULL, 4, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:welded_structure', NULL, 1, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:frame', NULL, 2, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:truss', NULL, 3, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:steel_upright', NULL, 4, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:steel_girder', NULL, 5, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:brace', NULL, 6, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:base_plate', NULL, 7, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:anchor_bolt', NULL, 8, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:gusset', NULL, 9, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:stiffener', NULL, 10, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:flange', NULL, 11, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:channel', NULL, 12, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:i_beam', NULL, 13, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:angle_steel', NULL, 14, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:profile_pipe', NULL, 15, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:round_pipe', NULL, 16, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:steel_sheet', NULL, 17, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:steel_strip', NULL, 18, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:steelwork', 'has_part', 'obj:rebar', NULL, 19, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:welded_structure', 'has_part', 'obj:steel_upright', NULL, 1, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:welded_structure', 'has_part', 'obj:steel_girder', NULL, 2, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:frame', 'has_part', 'obj:steel_upright', NULL, 1, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:frame', 'has_part', 'obj:steel_girder', NULL, 2, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:frame', 'has_part', 'obj:brace', NULL, 3, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:truss', 'has_part', 'obj:brace', NULL, 1, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:base_plate', 'has_part', 'obj:anchor_bolt', NULL, 1, 'kb', 'world:steelwork/20', 'kb'),
  ('obj:flange', 'has_part', 'obj:anchor_bolt', NULL, 1, 'kb', 'world:steelwork/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:steel_upright', 1, 'essential', 'is_a', 'obj:part', 'стальная стойка — вертикальный элемент металлоконструкции, передающий нагрузку на опору или основание', 'world:steelwork/20'),
  ('obj:steel_girder', 1, 'essential', 'is_a', 'obj:part', 'ригель — горизонтальный элемент каркаса, соединяющий стойки и передающий нагрузку на них', 'world:steelwork/20'),
  ('obj:brace', 1, 'essential', 'is_a', 'obj:part', 'конструктивная связь — элемент металлоконструкции, повышающий пространственную жёсткость и устойчивость каркаса', 'world:steelwork/20'),
  ('obj:flange', 1, 'essential', 'is_a', 'obj:part', 'фланец — плоская деталь с отверстиями или присоединительной поверхностью для соединения элементов', 'world:steelwork/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.steelwork', 'obj:steel_upright', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:steel_girder', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:brace', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:flange', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:welded_structure', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:frame', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:truss', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:base_plate', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:anchor_bolt', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:gusset', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:stiffener', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:channel', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:i_beam', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:angle_steel', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:profile_pipe', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:round_pipe', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:steel_sheet', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:steel_strip', 'world:steelwork/20'),
  ('dom:technology.steelwork', 'obj:rebar', 'world:steelwork/20');
