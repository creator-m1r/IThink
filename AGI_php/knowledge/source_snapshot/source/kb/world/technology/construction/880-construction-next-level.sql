-- Строительство, задача lw-construction-50: дополнительные виды, части, приборы, методы и явления.
-- Метка строк — source = 'world:construction/880'. Источники: СП 48.13330.2019,
-- СП 70.13330.2012, СП 63.13330.2018 и учебные материалы по строительству.

DELETE FROM rita_concept WHERE source = 'world:construction/880';
DELETE FROM rita_relation WHERE source = 'world:construction/880';
DELETE FROM rita_essence WHERE source = 'world:construction/880';
DELETE FROM rita_domain_member WHERE source = 'world:construction/880';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:construction_880_sliding_support', 'object', 'опора', 'скользящий', '', 'f', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_facade_cassette', 'object', 'кассета', 'фасадный', '', 'f', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_profiled_membrane', 'object', 'мембрана', 'профилированный', '', 'f', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_masonry_mesh', 'object', 'сетка', 'кладочный', '', 'f', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_nonshrink_grout', 'object', 'раствор', 'безусадочный', '', 'm', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_self_drilling_anchor', 'object', 'анкер', 'буровой', '', 'm', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_soil_nail', 'object', 'гвоздь', 'грунтовый', '', 'm', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_geosynthetic_grid', 'object', 'решётка', 'армирующий', '', 'f', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_thermal_break', 'object', 'разрыв', 'тепловой', '', 'm', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_acoustic_panel', 'object', 'панель', 'акустический', '', 'f', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_deformation_profile', 'object', 'профиль', 'деформационный', '', 'm', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_building_sealant', 'object', 'герметик', 'строительный', '', 'm', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_film_forming_compound', 'object', 'состав', 'плёнкообразующий', '', 'm', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_concrete_maturity', 'object', 'зрелость', 'бетонный', '', 'f', 'kb', 'world:construction/880', 'kb', NULL),
  ('obj:construction_880_differential_settlement', 'object', 'осадка', 'неравномерный', '', 'f', 'kb', 'world:construction/880', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_880_sliding_support', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_facade_cassette', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_profiled_membrane', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_masonry_mesh', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_nonshrink_grout', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_self_drilling_anchor', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_soil_nail', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_geosynthetic_grid', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_thermal_break', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_acoustic_panel', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_deformation_profile', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_building_sealant', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_film_forming_compound', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_concrete_maturity', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_differential_settlement', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_sliding_support', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_facade_cassette', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_profiled_membrane', 'part_of', 'obj:building', NULL, 3, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_masonry_mesh', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_nonshrink_grout', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_self_drilling_anchor', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/880', 'kb'),
  ('obj:construction_880_geosynthetic_grid', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/880', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_880_sliding_support', 1, 'essential', 'is_a', 'obj:building_part', 'Скользящая опора — часть конструкции, которая передаёт нагрузку и допускает перемещение элемента в заданном направлении.', 'world:construction/880'),
  ('obj:construction_880_facade_cassette', 1, 'essential', 'is_a', 'obj:building_part', 'Фасадная кассета — облицовочная часть здания из профилированного листа, закреплённая на подсистеме фасада.', 'world:construction/880'),
  ('obj:construction_880_profiled_membrane', 1, 'essential', 'is_a', 'obj:material', 'Профилированная мембрана — гидроизоляционный материал с выступами, образующими дренажный зазор.', 'world:construction/880'),
  ('obj:construction_880_masonry_mesh', 1, 'essential', 'is_a', 'obj:material', 'Кладочная сетка — металлическое или композитное полотно, которое армирует растворный шов кладки.', 'world:construction/880'),
  ('obj:construction_880_nonshrink_grout', 1, 'essential', 'is_a', 'obj:material', 'Безусадочный раствор — строительный раствор, сохраняющий объём при затвердевании и заполнении зазора.', 'world:construction/880'),
  ('obj:construction_880_self_drilling_anchor', 1, 'essential', 'is_a', 'obj:artifact', 'Самобуровой анкер — крепёжный элемент, который бурит основание и закрепляется в нём без отдельной обсадной операции.', 'world:construction/880'),
  ('obj:construction_880_soil_nail', 1, 'essential', 'is_a', 'obj:artifact', 'Грунтовый гвоздь — стержневой элемент, закрепляющий массив грунта при армировании откоса или выемки.', 'world:construction/880'),
  ('obj:construction_880_geosynthetic_grid', 1, 'essential', 'is_a', 'obj:material', 'Геосинтетическая решётка — сетчатый материал для армирования грунта и дорожных слоёв.', 'world:construction/880'),
  ('obj:construction_880_thermal_break', 1, 'essential', 'is_a', 'obj:building_part', 'Тепловой разрыв — часть ограждающей конструкции из материала с низкой теплопроводностью, уменьшающая передачу тепла через мостик холода.', 'world:construction/880'),
  ('obj:construction_880_acoustic_panel', 1, 'essential', 'is_a', 'obj:building_part', 'Акустическая панель — часть помещения или облицовки, поглощающая либо рассеивающая звуковую энергию.', 'world:construction/880'),
  ('obj:construction_880_deformation_profile', 1, 'essential', 'is_a', 'obj:building_part', 'Деформационный профиль — строительная деталь, закрывающая и защищающая деформационный шов при перемещении его краёв.', 'world:construction/880'),
  ('obj:construction_880_building_sealant', 1, 'essential', 'is_a', 'obj:material', 'Строительный герметик — материал, заполняющий стык и препятствующий проникновению воды и воздуха.', 'world:construction/880'),
  ('obj:construction_880_film_forming_compound', 1, 'essential', 'is_a', 'obj:material', 'Плёнкообразующий состав — материал, который после нанесения образует защитную плёнку на поверхности.', 'world:construction/880'),
  ('obj:construction_880_concrete_maturity', 1, 'essential', 'is_a', 'obj:property', 'Бетонная зрелость — показатель накопленного эффекта времени и температуры твердения бетона.', 'world:construction/880'),
  ('obj:construction_880_differential_settlement', 1, 'essential', 'is_a', 'obj:phenomenon', 'Неравномерная осадка — явление, при котором разные части основания или здания опускаются на разные величины.', 'world:construction/880'),
  ('obj:construction_880_profiled_membrane', 2, 'fact', 'fact', '', 'Профилированная мембрана отводит воду по дренажному зазору и защищает гидроизоляцию от повреждения.', 'world:construction/880'),
  ('obj:construction_880_masonry_mesh', 2, 'fact', 'fact', '', 'Кладочную сетку укладывают в растворные швы для повышения связности кладки.', 'world:construction/880'),
  ('obj:construction_880_concrete_maturity', 2, 'fact', 'fact', '', 'Бетонная зрелость увеличивается при продолжении твердения и зависит от температуры бетона.', 'world:construction/880'),
  ('obj:construction_880_differential_settlement', 2, 'fact', 'fact', '', 'Неравномерная осадка может вызвать трещины в стенах и перекос проёмов.', 'world:construction/880');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_880_sliding_support', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_facade_cassette', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_profiled_membrane', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_masonry_mesh', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_nonshrink_grout', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_self_drilling_anchor', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_soil_nail', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_geosynthetic_grid', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_thermal_break', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_acoustic_panel', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_deformation_profile', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_building_sealant', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_film_forming_compound', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_concrete_maturity', 'world:construction/880'),
  ('dom:technology.construction', 'obj:construction_880_differential_settlement', 'world:construction/880'),
  ('dom:technology.construction', 'obj:building_part', 'world:construction/880'),
  ('dom:technology.construction', 'obj:material', 'world:construction/880'),
  ('dom:technology.construction', 'obj:artifact', 'world:construction/880'),
  ('dom:technology.construction', 'obj:property', 'world:construction/880'),
  ('dom:technology.construction', 'obj:phenomenon', 'world:construction/880');
