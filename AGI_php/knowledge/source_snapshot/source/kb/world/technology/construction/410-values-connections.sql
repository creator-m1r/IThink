-- Строительство, задача lw-construction-3: значения и связи существующих понятий.
-- Метка строк — source = 'world:construction/410'.

DELETE FROM rita_relation WHERE source = 'world:construction/410';
DELETE FROM rita_essence WHERE source = 'world:construction/410';
DELETE FROM rita_domain_member WHERE source = 'world:construction/410';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:formwork', 'can', 'act:build_houses', NULL, 1, 'kb', 'world:construction/410', 'kb'),
  ('obj:rafter', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/410', 'kb'),
  ('obj:parapet', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/410', 'kb'),
  ('obj:strip_foundation', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/410', 'kb'),
  ('obj:slab_foundation', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:construction/410', 'kb'),
  ('obj:reinforced_concrete', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:construction/410', 'kb'),
  ('obj:concrete_pump', 'can', 'act:build_houses', NULL, 1, 'kb', 'world:construction/410', 'kb'),
  ('obj:soil_compactor', 'can', 'act:build_houses', NULL, 2, 'kb', 'world:construction/410', 'kb'),
  ('obj:laser_level', 'can', 'act:measure', NULL, 1, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_fence', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/410', 'kb'),
  ('obj:soil_compaction', 'can', 'act:build_houses', NULL, 3, 'kb', 'world:construction/410', 'kb'),
  ('obj:waterproof_membrane', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_400_column', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_400_arch', 'has_quality', 'obj:strength', NULL, 5, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_400_formwork_panel', 'part_of', 'obj:formwork', NULL, 1, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_400_drainage_layer', 'used_for', 'act:build_houses', NULL, 5, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_400_total_station', 'can', 'act:measure', NULL, 2, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_400_construction_lift', 'can', 'act:build_houses', NULL, 4, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_400_safety_net', 'used_for', 'act:build_houses', NULL, 6, 'kb', 'world:construction/410', 'kb'),
  ('obj:foundation', 'disjoint', 'obj:machine', NULL, 1, 'kb', 'world:construction/410', 'kb'),
  ('obj:material', 'disjoint', 'obj:activity', NULL, 1, 'kb', 'world:construction/410', 'kb'),
  ('obj:tool', 'disjoint', 'obj:material', NULL, 2, 'kb', 'world:construction/410', 'kb'),
  ('obj:building_part', 'disjoint', 'obj:activity', NULL, 3, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_400_brick', 'made_of', 'obj:clay', NULL, 3, 'kb', 'world:construction/410', 'kb'),
  ('obj:construction_400_roof_tile', 'made_of', 'obj:clay', NULL, 4, 'kb', 'world:construction/410', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:formwork', 3, 'fact', 'fact', '', 'Опалубка удерживает бетонную смесь в заданной форме до её затвердевания.', 'world:construction/410'),
  ('obj:parapet', 3, 'fact', 'fact', '', 'Парапет снижает риск падения людей с края конструкции.', 'world:construction/410'),
  ('obj:strip_foundation', 3, 'fact', 'fact', '', 'Ленточный фундамент располагают непрерывно под несущими стенами.', 'world:construction/410'),
  ('obj:slab_foundation', 3, 'fact', 'fact', '', 'Плитный фундамент распределяет нагрузку здания по площади основания.', 'world:construction/410'),
  ('obj:concrete_pump', 3, 'fact', 'fact', '', 'Бетононасос подаёт бетонную смесь по трубопроводу к месту укладки.', 'world:construction/410'),
  ('obj:soil_compactor', 3, 'fact', 'fact', '', 'Почвоуплотнитель уменьшает объём пустот в грунте механическим воздействием.', 'world:construction/410'),
  ('obj:laser_level', 3, 'fact', 'fact', '', 'Лазерный уровень проецирует линию или плоскость для проверки положения конструкции.', 'world:construction/410'),
  ('obj:construction_fence', 3, 'fact', 'fact', '', 'Строительное ограждение ограничивает доступ на строительную площадку.', 'world:construction/410'),
  ('obj:waterproof_membrane', 3, 'fact', 'fact', '', 'Гидроизоляционная мембрана уменьшает проникновение воды через конструкцию.', 'world:construction/410'),
  ('obj:construction_400_column', 3, 'fact', 'fact', '', 'Строительная колонна передаёт нагрузку на фундамент или другую опору.', 'world:construction/410'),
  ('obj:construction_400_drainage_layer', 3, 'fact', 'fact', '', 'Дренажный слой пропускает воду и отводит её от конструкции.', 'world:construction/410'),
  ('obj:construction_400_total_station', 3, 'fact', 'fact', '', 'Тахеометр измеряет углы и расстояния до точек местности.', 'world:construction/410'),
  ('obj:construction_400_construction_lift', 3, 'fact', 'fact', '', 'Строительный подъёмник перемещает людей или грузы по вертикали.', 'world:construction/410'),
  ('obj:construction_400_safety_net', 3, 'fact', 'fact', '', 'Защитная сетка задерживает падающие предметы при работах на высоте.', 'world:construction/410');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:formwork', 'world:construction/410'),
  ('dom:technology.construction', 'obj:parapet', 'world:construction/410'),
  ('dom:technology.construction', 'obj:strip_foundation', 'world:construction/410'),
  ('dom:technology.construction', 'obj:slab_foundation', 'world:construction/410'),
  ('dom:technology.construction', 'obj:concrete_pump', 'world:construction/410'),
  ('dom:technology.construction', 'obj:soil_compactor', 'world:construction/410'),
  ('dom:technology.construction', 'obj:laser_level', 'world:construction/410'),
  ('dom:technology.construction', 'obj:construction_fence', 'world:construction/410'),
  ('dom:technology.construction', 'obj:waterproof_membrane', 'world:construction/410'),
  ('dom:technology.construction', 'obj:construction_400_column', 'world:construction/410'),
  ('dom:technology.construction', 'obj:construction_400_drainage_layer', 'world:construction/410'),
  ('dom:technology.construction', 'obj:construction_400_total_station', 'world:construction/410'),
  ('dom:technology.construction', 'obj:construction_400_construction_lift', 'world:construction/410'),
  ('dom:technology.construction', 'obj:construction_400_safety_net', 'world:construction/410');
