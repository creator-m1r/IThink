-- Строительство, задача lw-construction-39: значения и связи существующих понятий.
-- Метка строк — source = 'world:construction/770'.

DELETE FROM rita_relation WHERE source = 'world:construction/770';
DELETE FROM rita_essence WHERE source = 'world:construction/770';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_760_blind_area', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_blind_area', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_mauerlat', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_mauerlat', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_mauerlat', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_valley', 'has_part', 'obj:drainage_system', 1, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_valley', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_roof_overhang', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_vent_gap', 'has_quality', 'obj:thermal_conductivity', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_vent_gap', 'used_for', 'act:build_houses', NULL, 5, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_sandwich_panel', 'has_part', 'obj:insulation', 1, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_sandwich_panel', 'used_for', 'act:build_houses', NULL, 6, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_silicate_brick', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_aerated_concrete', 'has_quality', 'obj:porosity', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_aerated_concrete', 'has_quality', 'obj:thermal_conductivity', NULL, 2, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_shotcreting', 'can', 'act:process', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_concrete_vibration', 'can', 'act:process', NULL, 2, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_nondestructive_control', 'can', 'act:measure', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_building_hygrometer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_salt_deposit', 'disjoint', 'obj:construction_760_freezing', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_roof_leak', 'disjoint', 'obj:construction_760_concrete_shrinkage', NULL, 2, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_concrete_shrinkage', 'has_quality', 'obj:force', NULL, 1, 'kb', 'world:construction/770', 'kb'),
  ('obj:construction_760_thermal_deformation', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:construction/770', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_760_blind_area', 3, 'fact', 'fact', '', 'Отмостка отводит поверхностную воду от фундамента.', 'world:construction/770'),
  ('obj:construction_760_mauerlat', 3, 'fact', 'fact', '', 'Мауэрлат передаёт нагрузку стропил на несущую стену.', 'world:construction/770'),
  ('obj:construction_760_valley', 3, 'fact', 'fact', '', 'Ендова отводит воду из внутреннего угла кровли.', 'world:construction/770'),
  ('obj:construction_760_roof_overhang', 3, 'fact', 'fact', '', 'Кровельный свес выступает за плоскость наружной стены.', 'world:construction/770'),
  ('obj:construction_760_vent_gap', 3, 'fact', 'fact', '', 'Вентиляционный зазор обеспечивает движение воздуха в ограждающей конструкции.', 'world:construction/770'),
  ('obj:construction_760_sandwich_panel', 3, 'fact', 'fact', '', 'Сэндвич-панель состоит из наружных слоёв и утеплителя между ними.', 'world:construction/770'),
  ('obj:construction_760_silicate_brick', 3, 'fact', 'fact', '', 'Силикатный кирпич применяют для кладки стен и перегородок.', 'world:construction/770'),
  ('obj:construction_760_aerated_concrete', 3, 'fact', 'fact', '', 'Поры ячеистого бетона уменьшают его плотность.', 'world:construction/770'),
  ('obj:construction_760_shotcreting', 3, 'fact', 'fact', '', 'Торкретирование наносят на поверхность под давлением.', 'world:construction/770'),
  ('obj:construction_760_concrete_vibration', 3, 'fact', 'fact', '', 'Бетонное вибрирование уплотняет уложенную смесь.', 'world:construction/770'),
  ('obj:construction_760_nondestructive_control', 3, 'fact', 'fact', '', 'Неразрушающий контроль не нарушает пригодность проверяемой конструкции.', 'world:construction/770'),
  ('obj:construction_760_digital_level', 3, 'fact', 'fact', '', 'Цифровой нивелир определяет превышение между точками.', 'world:construction/770'),
  ('obj:construction_760_building_hygrometer', 3, 'fact', 'fact', '', 'Строительный гигрометр показывает влажность воздуха или материала.', 'world:construction/770'),
  ('obj:construction_760_salt_deposit', 3, 'fact', 'fact', '', 'Солевой налёт образуется при выходе растворённых солей к поверхности.', 'world:construction/770'),
  ('obj:construction_760_freezing', 3, 'fact', 'fact', '', 'Промерзание ограждения связано с охлаждением его части до отрицательной температуры.', 'world:construction/770'),
  ('obj:construction_760_roof_leak', 3, 'fact', 'fact', '', 'Кровельная протечка пропускает воду внутрь здания.', 'world:construction/770'),
  ('obj:construction_760_concrete_shrinkage', 3, 'fact', 'fact', '', 'Бетонная усадка уменьшает объём бетона при высыхании.', 'world:construction/770'),
  ('obj:construction_760_thermal_deformation', 3, 'fact', 'fact', '', 'Температурная деформация изменяет размеры элемента при изменении температуры.', 'world:construction/770');
