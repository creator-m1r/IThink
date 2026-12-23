-- Техника: прочность и слабые места — прочность, твёрдость, износ, излом, усталость металла; события отказов
-- (нагрузка, трение, влага, вибрация) и их причины; признак сломанной и изношенной детали.
-- Метка строк — source = 'world:technology/40'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:technology/40';
DELETE FROM rita_relation WHERE source = 'world:technology/40';
DELETE FROM rita_essence WHERE source = 'world:technology/40';
DELETE FROM rita_domain_member WHERE source = 'world:technology/40';
DELETE FROM rita_event WHERE source = 'world:technology/40';
DELETE FROM rita_causal WHERE source = 'world:technology/40';
DELETE FROM rita_measure WHERE source LIKE 'world:technology/40%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:strength', 'object', 'прочность', '', '', 'f', 'kb', 'world:technology/40', 'kb', NULL),
  ('obj:hardness', 'object', 'твёрдость', '', '', 'f', 'kb', 'world:technology/40', 'kb', NULL),
  ('obj:wear', 'object', 'износ', '', '', 'm', 'kb', 'world:technology/40', 'kb', NULL),
  ('obj:fracture', 'object', 'излом', '', '', 'm', 'kb', 'world:technology/40', 'kb', NULL),
  ('obj:metal_fatigue', 'object', 'усталость', '', 'металл:gen_sg', 'f', 'kb', 'world:technology/40', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:strength', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:technology/40', 'kb'),
  ('obj:hardness', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:technology/40', 'kb'),
  ('obj:wear', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:technology/40', 'kb'),
  ('obj:fracture', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:technology/40', 'kb'),
  ('obj:metal_fatigue', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:technology/40', 'kb'),
  ('obj:material', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:technology/40', 'kb'),
  ('obj:material', 'has_quality', 'obj:hardness', NULL, 2, 'kb', 'world:technology/40', 'kb'),
  ('obj:steel', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:technology/40', 'kb'),
  ('obj:steel', 'has_quality', 'obj:hardness', NULL, 2, 'kb', 'world:technology/40', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:strength', 1, 'essential', 'is_a', 'prop:property', 'прочность — свойство материала сопротивляться разрушению под действием нагрузки', 'world:technology/40'),
  ('obj:strength', 2, 'fact', 'has_quality', 'obj:steel', 'При испытании на растяжение временное сопротивление определяют по наибольшей силе, отнесённой к первоначальной площади поперечного сечения образца.', 'world:technology/40'),
  ('obj:hardness', 1, 'essential', 'is_a', 'prop:property', 'твёрдость — свойство материала сопротивляться вдавливанию в него другого, более твёрдого тела', 'world:technology/40'),
  ('obj:hardness', 2, 'fact', 'has_quality', 'obj:steel', 'Твёрдость и прочность связаны, но не совпадают: закалённая сталь твёрже мягкой, хотя может быть хрупкой.', 'world:technology/40'),
  ('obj:wear', 1, 'essential', 'is_a', 'obj:feature', 'износ — результат постепенного изменения размеров, формы или состояния поверхности детали при трении', 'world:technology/40'),
  ('obj:fracture', 1, 'essential', 'is_a', 'obj:feature', 'излом — поверхность, образующаяся при разрушении твёрдого тела', 'world:technology/40'),
  ('obj:fracture', 2, 'fact', 'is_a', 'obj:feature', 'Исследование поверхности излома помогает установить механизм разрушения детали.', 'world:technology/40'),
  ('obj:metal_fatigue', 1, 'essential', 'is_a', 'obj:feature', 'усталость металла — накопление повреждений в металле при многократно повторяющейся нагрузке', 'world:technology/40'),
  ('obj:metal_fatigue', 2, 'fact', 'is_a', 'obj:feature', 'Усталостная трещина часто начинается там, где есть резкий переход формы, царапина или след обработки.', 'world:technology/40');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:strength', 'world:technology/40'),
  ('dom:technology', 'obj:hardness', 'world:technology/40'),
  ('dom:technology', 'obj:wear', 'world:technology/40'),
  ('dom:technology', 'obj:fracture', 'world:technology/40'),
  ('dom:technology', 'obj:metal_fatigue', 'world:technology/40');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:load_exceeds_strength', 'word:напряжение', 'sg', 'превышать/превысить', 'предел:acc_sg прочность:gen_sg', 0, NULL, 'world:technology/40'),
  ('ev:part_breaks', 'obj:part', 'sg', 'ломаться/сломаться', '', 0, 'сломанный', 'world:technology/40'),
  ('ev:friction_wears', 'word:трение', 'sg', 'изнашивать/износить', 'деталь:acc_sg', 0, NULL, 'world:technology/40'),
  ('ev:part_wears', 'obj:part', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:technology/40'),
  ('ev:knife_cuts', 'obj:knife', 'sg', 'резать', 'материал:acc_sg', 0, NULL, 'world:technology/40'),
  ('ev:knife_blunts', 'obj:knife', 'sg', 'тупиться/затупиться', '', 0, 'тупой', 'world:technology/40'),
  ('ev:part_rusts', 'obj:part', 'sg', 'ржаветь', '', 0, 'ржавый', 'world:technology/40'),
  ('ev:part_weakens', 'obj:part', 'sg', 'ослабевать/ослабеть', '', 0, NULL, 'world:technology/40'),
  ('ev:vibration_starts', 'word:вибрация', 'sg', 'появляться/появиться', '', 1, NULL, 'world:technology/40'),
  ('ev:vibration_loosens', 'word:вибрация', 'sg', 'расшатывать/расшатать', 'соединение:acc_sg', 0, NULL, 'world:technology/40'),
  ('ev:bolt_unscrews', 'obj:bolt', 'sg', 'откручиваться/открутиться', '', 0, NULL, 'world:technology/40'),
  ('ev:nut_unscrews', 'obj:nut', 'sg', 'откручиваться/открутиться', '', 0, NULL, 'world:technology/40'),
  ('ev:repeated_load', 'word:нагрузка', 'sg', 'повторяться/повториться', '', 0, NULL, 'world:technology/40'),
  ('ev:crack_appears', 'obj:part', 'sg', 'трескаться/треснуть', '', 0, 'треснувший', 'world:technology/40'),
  ('ev:bearing_wears', 'obj:bearing', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:technology/40');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:load_exceeds_strength', 'ev:part_breaks', 1, 'world:technology/40'),
  ('ev:friction_wears', 'ev:part_wears', 1, 'world:technology/40'),
  ('ev:friction_wears', 'ev:knife_blunts', 2, 'world:technology/40'),
  ('ev:knife_cuts', 'ev:knife_blunts', 1, 'world:technology/40'),
  ('ev:water_on_iron', 'ev:part_rusts', 1, 'world:technology/40'),
  ('ev:iron_rusts', 'ev:part_rusts', 2, 'world:technology/40'),
  ('ev:part_rusts', 'ev:part_weakens', 1, 'world:technology/40'),
  ('ev:part_weakens', 'ev:part_breaks', 2, 'world:technology/40'),
  ('ev:vibration_starts', 'ev:vibration_loosens', 1, 'world:technology/40'),
  ('ev:vibration_loosens', 'ev:bolt_unscrews', 1, 'world:technology/40'),
  ('ev:vibration_loosens', 'ev:nut_unscrews', 2, 'world:technology/40'),
  ('ev:repeated_load', 'ev:crack_appears', 1, 'world:technology/40'),
  ('ev:crack_appears', 'ev:part_breaks', 3, 'world:technology/40'),
  ('ev:friction_wears', 'ev:bearing_wears', 3, 'world:technology/40');
