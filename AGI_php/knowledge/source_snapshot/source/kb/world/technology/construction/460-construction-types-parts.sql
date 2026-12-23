-- Строительство, задача lw-construction-8: виды, части, приборы и методы.
-- Метка строк — source = 'world:construction/460'.

DELETE FROM rita_concept WHERE source = 'world:construction/460';
DELETE FROM rita_relation WHERE source = 'world:construction/460';
DELETE FROM rita_essence WHERE source = 'world:construction/460';
DELETE FROM rita_domain_member WHERE source = 'world:construction/460';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:construction_rebar', 'object', 'арматура', 'строительный', '', 'f', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_pile_foundation', 'object', 'фундамент', 'свайный', '', 'm', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_column', 'object', 'колонна', 'строительный', '', 'f', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_beam', 'object', 'балка', 'строительный', '', 'f', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_masonry', 'object', 'кладка', 'стеновой', '', 'f', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_plaster', 'object', 'штукатурка', 'строительный', '', 'f', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_insulation', 'object', 'изоляция', 'тепловой', '', 'f', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_waterproofing', 'object', 'изоляция', 'гидроизоляционный', '', 'f', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_excavator', 'object', 'экскаватор', 'строительный', '', 'm', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_theodolite', 'object', 'теодолит', 'геодезический', '', 'm', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_level', 'object', 'нивелир', 'строительный', '', 'm', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_concrete_vibrator', 'object', 'вибратор', 'глубинный бетонный', '', 'm', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_expansion_joint', 'object', 'шов', 'деформационный', '', 'm', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_welding', 'object', 'сварка', 'строительный', '', 'f', 'kb', 'world:construction/460', 'kb', NULL),
  ('obj:construction_concrete_compaction', 'object', 'уплотнение', 'бетонный', '', 'n', 'kb', 'world:construction/460', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_rebar', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_rebar', 'part_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_pile_foundation', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_pile_foundation', 'part_of', 'obj:house', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_column', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_column', 'part_of', 'obj:frame', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_beam', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_beam', 'part_of', 'obj:frame', NULL, 2, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_masonry', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_masonry', 'part_of', 'obj:wall', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_plaster', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_plaster', 'part_of', 'obj:wall', NULL, 2, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_insulation', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_insulation', 'part_of', 'obj:wall', NULL, 3, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_waterproofing', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_waterproofing', 'part_of', 'obj:roof', NULL, 3, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_excavator', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_excavator', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_theodolite', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_theodolite', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_level', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_level', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_concrete_vibrator', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_concrete_vibrator', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_expansion_joint', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_welding', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_welding', 'used_for', 'act:build_houses', NULL, 5, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_concrete_compaction', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/460', 'kb'),
  ('obj:construction_concrete_compaction', 'used_for', 'act:build_houses', NULL, 6, 'kb', 'world:construction/460', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_rebar', 1, 'essential', 'is_a', 'obj:building_part', 'Строительная арматура — часть железобетона, воспринимающая растягивающие усилия.', 'world:construction/460'),
  ('obj:construction_pile_foundation', 1, 'essential', 'is_a', 'obj:building_part', 'Свайный фундамент — нижняя часть здания, передающая нагрузку на грунт через сваи.', 'world:construction/460'),
  ('obj:construction_column', 1, 'essential', 'is_a', 'obj:building_part', 'Строительная колонна — вертикальная часть каркаса, передающая нагрузку на основание.', 'world:construction/460'),
  ('obj:construction_beam', 1, 'essential', 'is_a', 'obj:building_part', 'Строительная балка — несущая часть конструкции, работающая преимущественно на изгиб.', 'world:construction/460'),
  ('obj:construction_masonry', 1, 'essential', 'is_a', 'obj:building_part', 'Стеновая кладка — часть стены, выполненная соединением отдельных камней или блоков.', 'world:construction/460'),
  ('obj:construction_plaster', 1, 'essential', 'is_a', 'obj:building_part', 'Строительная штукатурка — покрытие поверхности раствором для выравнивания и защиты.', 'world:construction/460'),
  ('obj:construction_insulation', 1, 'essential', 'is_a', 'obj:building_part', 'Тепловая изоляция — строительный слой, уменьшающий передачу тепла через ограждение.', 'world:construction/460'),
  ('obj:construction_waterproofing', 1, 'essential', 'is_a', 'obj:building_part', 'Гидроизоляционная изоляция — строительный слой, ограничивающий проникновение воды в конструкцию.', 'world:construction/460'),
  ('obj:construction_excavator', 1, 'essential', 'is_a', 'obj:machine', 'Строительный экскаватор — машина для разработки и перемещения грунта рабочим оборудованием.', 'world:construction/460'),
  ('obj:construction_theodolite', 1, 'essential', 'is_a', 'obj:tool', 'Геодезический теодолит — прибор для измерения горизонтальных и вертикальных углов.', 'world:construction/460'),
  ('obj:construction_level', 1, 'essential', 'is_a', 'obj:tool', 'Строительный нивелир — прибор для определения превышения одной точки над другой.', 'world:construction/460'),
  ('obj:construction_concrete_vibrator', 1, 'essential', 'is_a', 'obj:machine', 'Глубинный бетонный вибратор — машина для уплотнения бетонной смеси вибрацией внутри слоя.', 'world:construction/460'),
  ('obj:construction_expansion_joint', 1, 'essential', 'is_a', 'obj:building_part', 'Деформационный шов — предусмотренный разрыв конструкции, допускающий взаимное перемещение её частей.', 'world:construction/460'),
  ('obj:construction_welding', 1, 'essential', 'is_a', 'obj:activity', 'Строительная сварка — деятельность по неразъёмному соединению деталей нагревом или давлением.', 'world:construction/460'),
  ('obj:construction_concrete_compaction', 1, 'essential', 'is_a', 'obj:activity', 'Бетонное уплотнение — деятельность по удалению пустот из уложенной бетонной смеси.', 'world:construction/460');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_rebar', 2, 'fact', 'fact', '', 'Строительная арматура воспринимает растягивающие усилия в железобетоне.', 'world:construction/460'),
  ('obj:construction_pile_foundation', 2, 'fact', 'fact', '', 'Свайный фундамент передаёт нагрузку на более глубокие слои грунта.', 'world:construction/460'),
  ('obj:construction_column', 2, 'fact', 'fact', '', 'Строительная колонна передаёт сжимающую нагрузку от вышележащих частей.', 'world:construction/460'),
  ('obj:construction_beam', 2, 'fact', 'fact', '', 'Строительная балка передаёт нагрузку на опоры.', 'world:construction/460'),
  ('obj:construction_masonry', 2, 'fact', 'fact', '', 'Стеновая кладка образует стену соединением рядов камней или блоков.', 'world:construction/460'),
  ('obj:construction_plaster', 2, 'fact', 'fact', '', 'Строительная штукатурка выравнивает поверхность основания.', 'world:construction/460'),
  ('obj:construction_insulation', 2, 'fact', 'fact', '', 'Тепловая изоляция снижает тепловой поток через ограждающую конструкцию.', 'world:construction/460'),
  ('obj:construction_waterproofing', 2, 'fact', 'fact', '', 'Гидроизоляционная изоляция защищает конструкцию от проникновения воды.', 'world:construction/460'),
  ('obj:construction_excavator', 2, 'fact', 'fact', '', 'Строительный экскаватор разрабатывает грунт ковшом или другим рабочим органом.', 'world:construction/460'),
  ('obj:construction_theodolite', 2, 'fact', 'fact', '', 'Геодезический теодолит позволяет устанавливать направление по измеренным углам.', 'world:construction/460'),
  ('obj:construction_level', 2, 'fact', 'fact', '', 'Строительный нивелир используют для передачи отметки между точками.', 'world:construction/460'),
  ('obj:construction_concrete_vibrator', 2, 'fact', 'fact', '', 'Глубинный бетонный вибратор уменьшает количество пустот в бетонной смеси.', 'world:construction/460'),
  ('obj:construction_expansion_joint', 2, 'fact', 'fact', '', 'Деформационный шов снижает передачу перемещений между частями конструкции.', 'world:construction/460'),
  ('obj:construction_welding', 2, 'fact', 'fact', '', 'Строительная сварка образует неразъёмное соединение деталей.', 'world:construction/460'),
  ('obj:construction_concrete_compaction', 2, 'fact', 'fact', '', 'Бетонное уплотнение повышает плотность уложенной бетонной смеси.', 'world:construction/460');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_rebar', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_pile_foundation', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_column', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_beam', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_masonry', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_plaster', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_insulation', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_waterproofing', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_excavator', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_theodolite', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_level', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_concrete_vibrator', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_expansion_joint', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_welding', 'world:construction/460'),
  ('dom:technology.construction', 'obj:construction_concrete_compaction', 'world:construction/460');
