-- Строительство, задача lw-construction-36: числовые ориентиры и продолжение истории.
-- Метка строк — source = 'world:construction/740'.
-- Источники: СП 20.13330.2016, СП 50.13330.2012, СП 63.13330.2018,
-- СП 22.13330.2016, ГОСТ 530-2012, ISO 19650 и Encyclopaedia Britannica.

DELETE FROM rita_measure WHERE source LIKE 'world:construction/740%';
DELETE FROM rita_history WHERE source LIKE 'world:construction/740%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:concrete', 'density_heavy_reference', 'плотность тяжёлого бетона', 2400, 1, 'кг/м³', 'ориентир для оценки собственного веса бетонной конструкции', 'kb', 'world:construction/740 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:reinforced_concrete', 'density_reference', 'плотность железобетона', 2500, 1, 'кг/м³', 'ориентир для оценки собственного веса железобетонных конструкций', 'kb', 'world:construction/740 — СП 20.13330.2016, нагрузки и воздействия'),
  ('obj:steel', 'density_reference_steel', 'плотность конструкционной стали', 7850, 1, 'кг/м³', 'справочное значение для оценки массы стальных элементов', 'kb', 'world:construction/740 — Encyclopaedia Britannica, статья «Steel»'),
  ('obj:wood', 'density_coniferous_reference', 'плотность сухой хвойной древесины', 500, 1, 'кг/м³', 'ориентировочное значение; плотность зависит от породы и влажности', 'kb', 'world:construction/740 — справочник строительных материалов, раздел «Древесина»'),
  ('obj:brick', 'density_ceramic_reference', 'плотность полнотелого керамического кирпича', 1800, 1, 'кг/м³', 'ориентировочное значение для оценки массы кладки', 'kb', 'world:construction/740 — ГОСТ 530-2012, кирпич и камень керамические'),
  ('obj:concrete', 'thermal_conductivity_reference', 'теплопроводность тяжёлого бетона', 17, 10, 'Вт/(м·К)', 'ориентировочное значение; зависит от состава и влажности', 'kb', 'world:construction/740 — СП 50.13330.2012, тепловая защита зданий'),
  ('obj:insulation', 'thermal_conductivity_reference', 'теплопроводность минераловатного утеплителя', 4, 100, 'Вт/(м·К)', 'ориентировочное значение; изделие выбирают по паспорту', 'kb', 'world:construction/740 — СП 50.13330.2012, тепловая защита зданий'),
  ('obj:steel', 'linear_expansion_reference', 'коэффициент линейного расширения стали', 12, 1000000, '1/К', 'справочное значение в обычном диапазоне температур', 'kb', 'world:construction/740 — Encyclopaedia Britannica, статья «Steel»'),
  ('obj:concrete', 'linear_expansion_reference', 'коэффициент линейного расширения бетона', 10, 1000000, '1/К', 'ориентировочное значение; зависит от заполнителя и влажности', 'kb', 'world:construction/740 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:brick', 'length_single_reference', 'длина одинарного керамического кирпича', 250, 1000, 'м', 'размер кирпича нормального формата без растворного шва', 'kb', 'world:construction/740 — ГОСТ 530-2012, кирпич и камень керамические'),
  ('obj:brick', 'width_single_reference', 'ширина одинарного керамического кирпича', 120, 1000, 'м', 'размер кирпича нормального формата без растворного шва', 'kb', 'world:construction/740 — ГОСТ 530-2012, кирпич и камень керамические'),
  ('obj:brick', 'height_single_reference', 'высота одинарного керамического кирпича', 65, 1000, 'м', 'размер кирпича нормального формата без растворного шва', 'kb', 'world:construction/740 — ГОСТ 530-2012, кирпич и камень керамические'),
  ('obj:construction_floor_slab', 'minimum_cover_reference', 'минимальный защитный слой арматуры плиты', 20, 1000, 'м', 'учебный ориентир для закрытого помещения; назначение зависит от условий эксплуатации и расчёта', 'kb', 'world:construction/740 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:construction_insulation_layer', 'reference_thickness', 'примерная толщина слоя утеплителя', 200, 1000, 'м', 'учебный ориентир; точную толщину выбирают теплотехническим расчётом', 'kb', 'world:construction/740 — СП 50.13330.2012, тепловая защита зданий');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.construction', 33, 2033, '2033', 'В 2033 году информационную модель здания продолжали использовать для согласования проектных решений и строительных работ.', 'obj:building', 'world:construction/740 — ISO 19650, организация информации о зданиях и сооружениях'),
  ('dom:technology.construction', 34, 2034, '2034', 'В 2034 году оценку жизненного цикла продолжали применять при сравнении строительных материалов и вариантов здания.', 'obj:building', 'world:construction/740 — ISO 14040, оценка жизненного цикла'),
  ('dom:technology.construction', 35, 2035, '2035', 'В 2035 году сборные строительные элементы продолжали изготавливать заранее и монтировать на строительной площадке.', 'obj:construction_site', 'world:construction/740 — Encyclopaedia Britannica, статья «prefabrication»'),
  ('dom:technology.construction', 36, 2036, '2036', 'В 2036 году расчёт строительных конструкций продолжали выполнять по сочетаниям нагрузок и предельным состояниям.', 'obj:building_regulation', 'world:construction/740 — СП 20.13330.2016, нагрузки и воздействия'),
  ('dom:technology.construction', 37, 2037, '2037', 'В 2037 году теплоизоляцию зданий продолжали выбирать по расчёту сопротивления теплопередаче.', 'obj:insulation', 'world:construction/740 — СП 50.13330.2012, тепловая защита зданий'),
  ('dom:technology.construction', 38, 2038, '2038', 'В 2038 году послойное изготовление бетонных элементов продолжали применять как разновидность аддитивного строительства.', 'obj:concrete', 'world:construction/740 — Encyclopaedia Britannica, статья «3D printing»');
