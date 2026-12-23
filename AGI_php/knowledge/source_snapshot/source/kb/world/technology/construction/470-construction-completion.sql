-- Строительство, задача lw-construction-9: значения и связи существующих понятий.
-- Метка строк — source = 'world:construction/470'.

DELETE FROM rita_relation WHERE source = 'world:construction/470';
DELETE FROM rita_essence WHERE source = 'world:construction/470';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_pile_cap', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_floor_slab', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_stair_flight', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_skylight', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_chimney', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_elevator_shaft', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_scaffold', 'can', 'act:build_houses', NULL, 5, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_screed', 'used_for', 'act:build_houses', NULL, 6, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_excavation', 'used_for', 'act:build_houses', NULL, 7, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_trench', 'used_for', 'act:build_houses', NULL, 8, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_surveying', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_site_plan', 'used_for', 'act:design', NULL, 2, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_pile_driver', 'can', 'act:build_houses', NULL, 6, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_concrete_mixer', 'can', 'act:build_houses', NULL, 7, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_vibrator', 'can', 'act:build_houses', NULL, 8, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_insulation_layer', 'has_quality', 'obj:thermal_conductivity', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_fire_partition', 'used_for', 'act:build_houses', NULL, 9, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_seismic_joint', 'used_for', 'act:build_houses', NULL, 10, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_pile_cap', 'made_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_floor_slab', 'made_of', 'obj:reinforced_concrete', NULL, 2, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_stair_flight', 'has_part', 'obj:step', 1, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_skylight', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_chimney', 'has_quality', 'obj:stability', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_elevator_shaft', 'has_quality', 'obj:stability', NULL, 2, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_scaffold', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_screed', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_insulation_layer', 'part_of', 'obj:wall', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_fire_partition', 'part_of', 'obj:building', NULL, 9, 'kb', 'world:construction/470', 'kb'),
  ('obj:construction_seismic_joint', 'part_of', 'obj:building', NULL, 10, 'kb', 'world:construction/470', 'kb'),
  ('obj:building_part', 'disjoint', 'obj:place', NULL, 1, 'kb', 'world:construction/470', 'kb'),
  ('obj:machine', 'disjoint', 'obj:notion', NULL, 1, 'kb', 'world:construction/470', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_pile_cap', 2, 'fact', 'fact', '', 'Ростверк объединяет оголовки свай и распределяет нагрузку здания между ними.', 'world:construction/470'),
  ('obj:construction_floor_slab', 2, 'fact', 'fact', '', 'Плитное перекрытие передаёт нагрузку на стены, балки или колонны.', 'world:construction/470'),
  ('obj:construction_stair_flight', 2, 'fact', 'fact', '', 'Лестничный марш обеспечивает переход между площадками по наклонному ряду ступеней.', 'world:construction/470'),
  ('obj:construction_skylight', 2, 'fact', 'fact', '', 'Зенитный фонарь пропускает дневной свет через покрытие здания.', 'world:construction/470'),
  ('obj:construction_chimney', 2, 'fact', 'fact', '', 'Дымовая труба отводит продукты сгорания из здания наружу.', 'world:construction/470'),
  ('obj:construction_elevator_shaft', 2, 'fact', 'fact', '', 'Лифтовая шахта направляет движение кабины между этажами.', 'world:construction/470'),
  ('obj:construction_scaffold', 2, 'fact', 'fact', '', 'Строительные леса создают рабочие ярусы у фасада или внутри здания.', 'world:construction/470'),
  ('obj:construction_screed', 2, 'fact', 'fact', '', 'Строительная стяжка выравнивает основание пола перед укладкой покрытия.', 'world:construction/470'),
  ('obj:construction_excavation', 2, 'fact', 'fact', '', 'Строительный котлован образуют удалением грунта до проектной отметки.', 'world:construction/470'),
  ('obj:construction_trench', 2, 'fact', 'fact', '', 'Строительную траншею устраивают для фундамента или подземной сети.', 'world:construction/470'),
  ('obj:construction_surveying', 2, 'fact', 'fact', '', 'Геодезическая разбивка переносит проектные оси и отметки на местность.', 'world:construction/470'),
  ('obj:construction_site_plan', 2, 'fact', 'fact', '', 'Генеральный план показывает размещение зданий, дорог и сетей на участке.', 'world:construction/470'),
  ('obj:construction_pile_driver', 2, 'fact', 'fact', '', 'Копровая установка погружает сваи в грунт ударом, вибрацией или вдавливанием.', 'world:construction/470'),
  ('obj:construction_concrete_mixer', 2, 'fact', 'fact', '', 'Бетонный смеситель перемешивает компоненты до получения однородной смеси.', 'world:construction/470'),
  ('obj:construction_vibrator', 2, 'fact', 'fact', '', 'Строительный вибратор уменьшает пустоты в уложенной бетонной смеси.', 'world:construction/470'),
  ('obj:construction_insulation_layer', 2, 'fact', 'fact', '', 'Теплоизоляционный слой уменьшает передачу тепла через ограждение.', 'world:construction/470'),
  ('obj:construction_fire_partition', 2, 'fact', 'fact', '', 'Противопожарная перегородка ограничивает распространение огня и дыма между помещениями.', 'world:construction/470'),
  ('obj:construction_seismic_joint', 2, 'fact', 'fact', '', 'Сейсмический шов разделяет части здания и уменьшает передачу деформаций.', 'world:construction/470');
