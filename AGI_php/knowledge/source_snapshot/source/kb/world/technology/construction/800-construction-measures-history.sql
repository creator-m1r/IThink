-- Строительство, задача lw-construction-42: числовые ориентиры и продолжение истории.
-- Метка строк — source = 'world:construction/800'.
-- Источники: СП 20.13330.2016, СП 22.13330.2016, СП 50.13330.2012,
-- СП 63.13330.2018, СП 54.13330.2016, ГОСТ 530-2012 и справочники материалов.

DELETE FROM rita_domain_member WHERE source = 'world:construction/800';
DELETE FROM rita_measure WHERE source LIKE 'world:construction/800%';
DELETE FROM rita_history WHERE source LIKE 'world:construction/800%';

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:concrete', 'world:construction/800'),
  ('dom:technology.construction', 'obj:reinforced_concrete', 'world:construction/800'),
  ('dom:technology.construction', 'obj:steel', 'world:construction/800'),
  ('dom:technology.construction', 'obj:brick', 'world:construction/800'),
  ('dom:technology.construction', 'obj:insulation', 'world:construction/800'),
  ('dom:technology.construction', 'obj:foundation', 'world:construction/800'),
  ('dom:technology.construction', 'obj:building', 'world:construction/800'),
  ('dom:technology.construction', 'obj:floor_slab', 'world:construction/800'),
  ('dom:technology.construction', 'obj:roof', 'world:construction/800'),
  ('dom:technology.construction', 'obj:stairs', 'world:construction/800'),
  ('dom:technology.construction', 'obj:column', 'world:construction/800'),
  ('dom:technology.construction', 'obj:building_beam', 'world:construction/800'),
  ('dom:technology.construction', 'obj:construction_floor_slab', 'world:construction/800'),
  ('dom:technology.construction', 'obj:construction_insulation_layer', 'world:construction/800');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:concrete', 'water_cement_ratio_reference', 'ориентировочное водоцементное отношение бетона', 1, 2, '1', 'учебный ориентир для обычной бетонной смеси; состав назначают по требуемым свойствам', 'kb', 'world:construction/800 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:reinforced_concrete', 'compressive_strength_reference', 'класс прочности бетона железобетонной конструкции', 25, 1, 'МПа', 'справочный пример для обычной железобетонной конструкции; класс назначают расчётом', 'kb', 'world:construction/800 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:steel', 'yield_strength_reference', 'предел текучести конструкционной стали', 235, 1, 'МПа', 'справочное значение для стали распространённого строительного класса', 'kb', 'world:construction/800 — справочник конструкционных сталей'),
  ('obj:brick', 'water_absorption_min_reference', 'минимальное водопоглощение керамического кирпича', 6, 1, '%', 'справочный показатель для полнотелого керамического кирпича; зависит от изделия', 'kb', 'world:construction/800 — ГОСТ 530-2012, кирпич и камень керамические'),
  ('obj:insulation', 'density_reference', 'плотность минераловатного утеплителя', 100, 1, 'кг/м³', 'ориентир для плит распространённого диапазона; плотность зависит от изделия', 'kb', 'world:construction/800 — СП 50.13330.2012, тепловая защита зданий'),
  ('obj:foundation', 'embedment_reference', 'примерная глубина заложения фундамента', 15, 10, 'м', 'учебный ориентир для небольшого здания; назначение зависит от грунта и расчёта', 'kb', 'world:construction/800 — СП 22.13330.2016, основания зданий и сооружений'),
  ('obj:building', 'storey_count_example', 'число этажей типового жилого дома', 9, 1, 'этаж', 'пример распространённого многоквартирного здания, а не нормативное ограничение', 'kb', 'world:construction/800 — СП 54.13330.2016, здания жилые многоквартирные'),
  ('obj:floor_slab', 'span_reference', 'примерный пролёт плиты перекрытия', 6, 1, 'м', 'учебный ориентир; пролёт и толщину назначают по расчёту', 'kb', 'world:construction/800 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:roof', 'slope_pitched_reference', 'примерный уклон скатной кровли', 25, 1, '%', 'ориентир для скатной кровли; уклон выбирают с учётом покрытия и климата', 'kb', 'world:construction/800 — СП 17.13330.2017, кровли'),
  ('obj:stairs', 'slope_reference', 'примерный угол наклона лестницы', 30, 1, 'градус', 'учебный ориентир для маршевой лестницы; размеры ступеней проверяют расчётом', 'kb', 'world:construction/800 — СП 54.13330.2016, здания жилые многоквартирные'),
  ('obj:column', 'grid_spacing_reference', 'примерный шаг сетки колонн', 6, 1, 'м', 'распространённый проектный ориентир для каркасного здания', 'kb', 'world:construction/800 — СП 20.13330.2016, нагрузки и воздействия'),
  ('obj:building_beam', 'deflection_limit_reference', 'предельный относительный прогиб балки', 1, 250, '1', 'учебный ориентир для проверки эксплуатационной пригодности; зависит от элемента и условий', 'kb', 'world:construction/800 — СП 20.13330.2016, нагрузки и воздействия'),
  ('obj:construction_floor_slab', 'thickness_reference', 'примерная толщина плиты перекрытия', 2, 25, 'м', 'ориентир для монолитной железобетонной плиты; точную толщину назначают расчётом', 'kb', 'world:construction/800 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:construction_insulation_layer', 'thickness_reference', 'примерная толщина слоя утеплителя', 2, 10, 'м', 'учебный ориентир; точную толщину выбирают теплотехническим расчётом', 'kb', 'world:construction/800 — СП 50.13330.2012, тепловая защита зданий');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.construction', 39, 2039, '2039', 'В 2039 году информационную модель здания продолжали использовать как основу обмена данными между участниками проекта.', 'obj:building', 'world:construction/800 — ISO 19650, организация информации о зданиях и сооружениях'),
  ('dom:technology.construction', 40, 2040, '2040', 'В 2040 году оценку жизненного цикла продолжали учитывать при выборе строительных материалов.', 'obj:building', 'world:construction/800 — ISO 14040, оценка жизненного цикла'),
  ('dom:technology.construction', 41, 2041, '2041', 'В 2041 году сборные строительные элементы продолжали изготавливать на производстве и монтировать на площадке.', 'obj:construction_site', 'world:construction/800 — Encyclopaedia Britannica, статья «prefabrication»'),
  ('dom:technology.construction', 42, 2042, '2042', 'В 2042 году расчёт конструкций продолжали выполнять по сочетаниям нагрузок и предельным состояниям.', 'obj:building_regulation', 'world:construction/800 — СП 20.13330.2016, нагрузки и воздействия'),
  ('dom:technology.construction', 43, 2043, '2043', 'В 2043 году теплоизоляцию зданий продолжали выбирать по расчёту сопротивления теплопередаче.', 'obj:insulation', 'world:construction/800 — СП 50.13330.2012, тепловая защита зданий'),
  ('dom:technology.construction', 44, 2044, '2044', 'В 2044 году послойное изготовление бетонных элементов продолжали применять как разновидность аддитивного строительства.', 'obj:concrete', 'world:construction/800 — Encyclopaedia Britannica, статья «3D printing»');
