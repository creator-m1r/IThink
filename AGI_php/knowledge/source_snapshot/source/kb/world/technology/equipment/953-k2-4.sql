-- Диаметр отверстия и цилиндрическая поверхность отверстия.
-- Метка строк — source = 'world:technology/equipment/953'.

DELETE FROM rita_concept WHERE source = 'world:technology/equipment/953';
DELETE FROM rita_relation WHERE source = 'world:technology/equipment/953';
DELETE FROM rita_essence WHERE source = 'world:technology/equipment/953';
DELETE FROM rita_domain_member WHERE source = 'world:technology/equipment/953';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hole_diameter', 'object', 'диаметр', '', 'отверстие:gen_sg', 'm', 'kb', 'world:technology/equipment/953', 'kb', NULL),
  ('obj:cylindrical_surface', 'object', 'поверхность', 'цилиндрическая', '', 'f', 'kb', 'world:technology/equipment/953', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hole_diameter', 'is_a', 'obj:diameter', NULL, 1, 'kb', 'world:technology/equipment/953', 'kb'),
  ('obj:cylindrical_surface', 'is_a', 'obj:surface', NULL, 1, 'kb', 'world:technology/equipment/953', 'kb'),
  ('obj:cylindrical_surface', 'has_quality', 'obj:hole_diameter', NULL, 1, 'kb', 'world:technology/equipment/953', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hole_diameter', 1, 'essential', 'is_a', 'obj:diameter', 'диаметр отверстия — диаметр круглого поперечного сечения отверстия', 'world:technology/equipment/953'),
  ('obj:cylindrical_surface', 1, 'essential', 'is_a', 'obj:surface', 'цилиндрическая поверхность — поверхность отверстия, образующая его стенку вдоль оси', 'world:technology/equipment/953'),
  ('obj:cylindrical_surface', 2, 'fact', 'fact', '', 'Цилиндрическая поверхность отверстия характеризуется диаметром отверстия в поперечном сечении.', 'world:technology/equipment/953');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:hole_diameter', 'world:technology/equipment/953'),
  ('dom:technology.equipment', 'obj:cylindrical_surface', 'world:technology/equipment/953');
