-- Строительство, задача lw-construction-51: значения и связи для существующих понятий.
-- Источники: СП 48.13330.2019, СП 70.13330.2012, СП 63.13330.2018.

DELETE FROM rita_relation WHERE source = 'world:construction/890';
DELETE FROM rita_essence WHERE source = 'world:construction/890';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_880_sliding_support', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_facade_cassette', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_profiled_membrane', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_nonshrink_grout', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_self_drilling_anchor', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_soil_nail', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_thermal_break', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_acoustic_panel', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_deformation_profile', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_building_sealant', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:construction_880_film_forming_compound', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:building', 'has_part', 'obj:construction_880_facade_cassette', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:building', 'has_part', 'obj:construction_880_thermal_break', NULL, 1, 'kb', 'world:construction/890', 'kb'),
  ('obj:building_part', 'disjoint', 'obj:material', NULL, 1, 'kb', 'world:construction/890', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_880_sliding_support', 3, 'fact', 'fact', '', 'Скользящая опора допускает относительное перемещение соединённых элементов.', 'world:construction/890'),
  ('obj:construction_880_facade_cassette', 2, 'fact', 'fact', '', 'Фасадную кассету крепят к подсистеме навесного фасада.', 'world:construction/890'),
  ('obj:construction_880_profiled_membrane', 3, 'fact', 'fact', '', 'Профилированная мембрана отводит воду по дренажным каналам.', 'world:construction/890'),
  ('obj:construction_880_masonry_mesh', 3, 'fact', 'fact', '', 'Кладочная сетка распределяет растягивающие усилия в растворном шве.', 'world:construction/890'),
  ('obj:construction_880_nonshrink_grout', 2, 'fact', 'fact', '', 'Безусадочный раствор заполняет зазор между опорной деталью и основанием.', 'world:construction/890'),
  ('obj:construction_880_self_drilling_anchor', 2, 'fact', 'fact', '', 'Самобуровой анкер одновременно образует скважину и устанавливается в основание.', 'world:construction/890'),
  ('obj:construction_880_soil_nail', 2, 'fact', 'fact', '', 'Грунтовый гвоздь передаёт усилия от армируемого грунта на закреплённую часть стержня.', 'world:construction/890'),
  ('obj:construction_880_geosynthetic_grid', 2, 'fact', 'fact', '', 'Геосинтетическая решётка повышает сопротивление сдвигу армированного грунта.', 'world:construction/890'),
  ('obj:construction_880_thermal_break', 2, 'fact', 'fact', '', 'Тепловой разрыв уменьшает тепловой поток через соединение элементов ограждения.', 'world:construction/890'),
  ('obj:construction_880_acoustic_panel', 2, 'fact', 'fact', '', 'Акустическая панель уменьшает отражение звука в помещении.', 'world:construction/890'),
  ('obj:construction_880_deformation_profile', 2, 'fact', 'fact', '', 'Деформационный профиль сохраняет защиту шва при перемещении его краёв.', 'world:construction/890'),
  ('obj:construction_880_building_sealant', 2, 'fact', 'fact', '', 'Строительный герметик сохраняет водонепроницаемость стыка при небольшом перемещении.', 'world:construction/890'),
  ('obj:construction_880_film_forming_compound', 2, 'fact', 'fact', '', 'Плёнкообразующий состав после высыхания образует защитный слой на поверхности.', 'world:construction/890'),
  ('obj:construction_880_concrete_maturity', 3, 'fact', 'fact', '', 'Бетонная зрелость учитывает совместное влияние времени и температуры твердения.', 'world:construction/890'),
  ('obj:construction_880_differential_settlement', 3, 'fact', 'fact', '', 'Неравномерная осадка создаёт дополнительные усилия в конструкциях здания.', 'world:construction/890');
