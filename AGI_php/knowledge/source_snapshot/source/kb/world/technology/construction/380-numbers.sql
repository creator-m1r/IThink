-- Строительство и архитектура, задача 5 раунда 21: числа и связи для проверки ученика.
-- Метка строк — source = 'world:construction/380'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: СП 20.13330.2016, СП 50.13330.2012, СП 63.13330.2018;
-- учебник «Технология» для основной школы, раздел «Строительство»; справочник строительных материалов.

DELETE FROM rita_relation WHERE source = 'world:construction/380';
DELETE FROM rita_measure WHERE source = 'world:construction/380';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:foundation', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/380', 'kb'),
  ('obj:floor_slab', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/380', 'kb'),
  ('obj:column', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/380', 'kb'),
  ('obj:construction_load_bearing_wall', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/380', 'kb'),
  ('obj:roofing', 'used_for', 'act:build_houses', NULL, 5, 'kb', 'world:construction/380', 'kb'),
  ('obj:stairs', 'used_for', 'act:build_houses', NULL, 6, 'kb', 'world:construction/380', 'kb'),
  ('obj:insulation', 'used_for', 'act:build_houses', NULL, 7, 'kb', 'world:construction/380', 'kb'),
  ('obj:construction_bridge_span', 'used_for', 'act:build_houses', NULL, 8, 'kb', 'world:construction/380', 'kb'),
  ('obj:construction_ventilation_channel', 'used_for', 'act:build_houses', NULL, 9, 'kb', 'world:construction/380', 'kb'),
  ('obj:construction_sewer_pipeline', 'used_for', 'act:build_houses', NULL, 10, 'kb', 'world:construction/380', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:concrete', 'density_typical', 'плотность обычного бетона', 2400, 1, 'кг/м³', 'ориентировочное значение для тяжёлого бетона при обычном расчёте массы конструкций', 'kb', 'world:construction/380 — учебник «Технология» для основной школы, раздел «Строительство», справочник строительных материалов'),
  ('obj:reinforced_concrete', 'density_typical', 'плотность железобетона', 2500, 1, 'кг/м³', 'ориентировочное значение для определения собственного веса железобетонных конструкций', 'kb', 'world:construction/380 — СП 20.13330.2016 «Нагрузки и воздействия», таблица удельных весов материалов'),
  ('obj:brick', 'density_ceramic_typical', 'плотность керамического кирпича', 1800, 1, 'кг/м³', 'ориентировочное значение для полнотелого керамического кирпича', 'kb', 'world:construction/380 — ГОСТ 530-2012 «Кирпич и камень керамические», справочные характеристики материала'),
  ('obj:steel', 'density', 'плотность стали', 7850, 1, 'кг/м³', 'справочное значение для расчёта массы стальных строительных элементов', 'kb', 'world:construction/380 — учебник «Технология» для основной школы, раздел «Металлы», справочная таблица плотности'),
  ('obj:wood', 'density_coniferous', 'плотность хвойной древесины', 500, 1, 'кг/м³', 'ориентировочное значение для сухой хвойной древесины; плотность зависит от породы и влажности', 'kb', 'world:construction/380 — справочник строительных материалов, раздел «Древесина»'),
  ('obj:construction_floor_slab', 'typical_thickness', 'типичная толщина железобетонной плиты перекрытия', 2, 25, 'м', 'ориентировочное значение для монолитной плиты; окончательную толщину назначают расчётом', 'kb', 'world:construction/380 — учебник «Технология» для основной школы, раздел «Перекрытия», СП 63.13330.2018'),
  ('obj:construction_insulation_layer', 'typical_thickness', 'типичная толщина теплоизоляционного слоя', 1, 10, 'м', 'ориентировочное значение для наружной стены; точную толщину выбирают по теплотехническому расчёту', 'kb', 'world:construction/380 — СП 50.13330.2012 «Тепловая защита зданий», пример подбора теплоизоляции'),
  ('obj:construction_load_bearing_wall', 'thickness_two_bricks', 'толщина несущей кирпичной стены в два кирпича', 51, 100, 'м', 'с учётом раствора в швах, без слоя утеплителя', 'kb', 'world:construction/380 — ГОСТ 530-2012 «Кирпич керамический», размеры кирпича; СП 15.13330.2012'),
  ('obj:column', 'typical_grid_spacing', 'типичный шаг сетки колонн', 6, 1, 'м', 'распространённое проектное значение для каркасных зданий; конкретный шаг выбирают по расчёту и назначению здания', 'kb', 'world:construction/380 — учебник «Технология» для основной школы, раздел «Каркас здания»'),
  ('obj:building_beam', 'typical_span', 'типичный пролёт строительной балки', 6, 1, 'м', 'примерное значение для балки перекрытия; допустимый пролёт зависит от материала, сечения и нагрузки', 'kb', 'world:construction/380 — СП 20.13330.2016 «Нагрузки и воздействия», СП 63.13330.2018'),
  ('obj:construction_bridge_span', 'example_span', 'примерная длина малого мостового пролёта', 20, 1, 'м', 'учебный пример для различения пролёта и полной длины моста; фактический размер назначают проектом', 'kb', 'world:construction/380 — учебник «Технология» для основной школы, раздел «Мосты»'),
  ('obj:construction_building_volume', 'example_volume', 'объём небольшого здания в учебном примере', 240, 1, 'м³', 'пример для расчёта количества материалов: десять метров на восемь метров на три метра', 'kb', 'world:construction/380 — учебник «Технология» для основной школы, раздел «Расчёт материалов»');
