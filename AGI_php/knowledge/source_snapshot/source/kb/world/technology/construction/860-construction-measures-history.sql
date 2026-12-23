-- Строительство, задача lw-construction-48: числовые ориентиры и продолжение истории.
-- Метка строк — source = 'world:construction/860'.
-- Источники: СП 20.13330.2016, СП 50.13330.2012, СП 54.13330.2016,
-- СП 63.13330.2018, СП 17.13330.2017, ГОСТ 530-2012 и справочники материалов.

DELETE FROM rita_domain_member WHERE source = 'world:construction/860';
DELETE FROM rita_measure WHERE source LIKE 'world:construction/860%';
DELETE FROM rita_history WHERE source LIKE 'world:construction/860%';

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:concrete', 'world:construction/860'),
  ('dom:technology.construction', 'obj:reinforced_concrete', 'world:construction/860'),
  ('dom:technology.construction', 'obj:foundation', 'world:construction/860'),
  ('dom:technology.construction', 'obj:building', 'world:construction/860'),
  ('dom:technology.construction', 'obj:roof', 'world:construction/860'),
  ('dom:technology.construction', 'obj:column', 'world:construction/860'),
  ('dom:technology.construction', 'obj:building_beam', 'world:construction/860'),
  ('dom:technology.construction', 'obj:brick', 'world:construction/860'),
  ('dom:technology.construction', 'obj:insulation', 'world:construction/860'),
  ('dom:technology.construction', 'obj:stairs', 'world:construction/860'),
  ('dom:technology.construction', 'obj:floor_slab', 'world:construction/860'),
  ('dom:technology.construction', 'obj:construction_insulation_layer', 'world:construction/860');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:concrete', 'slump_reference', 'осадка конуса бетонной смеси', 10, 1, 'см', 'примерная подвижность смеси для обычных монолитных работ; состав выбирают по проекту', 'kb', 'world:construction/860 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:reinforced_concrete', 'reinforcement_cover_reference', 'защитный слой бетона железобетонного элемента', 20, 1, 'мм', 'учебный ориентир для внутреннего элемента; назначение зависит от условий эксплуатации', 'kb', 'world:construction/860 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:foundation', 'width_reference', 'примерная ширина ленточного фундамента', 40, 1, 'см', 'учебный ориентир для небольшого здания; размер назначают по расчёту основания', 'kb', 'world:construction/860 — СП 22.13330.2016, основания зданий и сооружений'),
  ('obj:building', 'floor_height_reference', 'высота типового этажа здания', 28, 10, 'м', 'распространённый проектный ориентир от пола до пола', 'kb', 'world:construction/860 — СП 54.13330.2016, здания жилые многоквартирные'),
  ('obj:roof', 'pitch_reference', 'примерный уклон скатной кровли', 30, 1, '%', 'учебный ориентир для скатной кровли; зависит от покрытия и климата', 'kb', 'world:construction/860 — СП 17.13330.2017, кровли'),
  ('obj:column', 'section_width_reference', 'ширина сечения железобетонной колонны', 30, 1, 'см', 'примерный размер для учебного каркасного здания; сечение назначают расчётом', 'kb', 'world:construction/860 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:building_beam', 'span_reference', 'примерный пролёт строительной балки', 6, 1, 'м', 'распространённый проектный ориентир для каркасного здания', 'kb', 'world:construction/860 — СП 20.13330.2016, нагрузки и воздействия'),
  ('obj:brick', 'mortar_joint_reference', 'толщина горизонтального растворного шва кладки', 10, 1, 'мм', 'типовой размер шва кирпичной кладки', 'kb', 'world:construction/860 — СП 15.13330.2012, каменные и армокаменные конструкции'),
  ('obj:insulation', 'thermal_resistance_reference', 'сопротивление теплопередаче слоя утепления', 3, 1, 'м²·К/Вт', 'учебный ориентир для ограждающей конструкции; точное значение определяют расчётом', 'kb', 'world:construction/860 — СП 50.13330.2012, тепловая защита зданий'),
  ('obj:stairs', 'riser_reference', 'высота подступёнка лестницы', 15, 1, 'см', 'примерный размер удобной лестницы; геометрию проверяют по проекту', 'kb', 'world:construction/860 — СП 54.13330.2016, здания жилые многоквартирные'),
  ('obj:floor_slab', 'thickness_reference', 'примерная толщина плиты перекрытия', 20, 1, 'см', 'учебный ориентир для монолитной железобетонной плиты; толщину назначают расчётом', 'kb', 'world:construction/860 — СП 63.13330.2018, бетонные и железобетонные конструкции'),
  ('obj:construction_insulation_layer', 'thickness_reference', 'примерная толщина слоя утеплителя', 10, 1, 'см', 'учебный ориентир; точную толщину выбирают теплотехническим расчётом', 'kb', 'world:construction/860 — СП 50.13330.2012, тепловая защита зданий');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.construction', 45, 2045, '2045', 'В 2045 году цифровые модели зданий продолжали объединять проектные данные и сведения о строительстве.', 'obj:building', 'world:construction/860 — ISO 19650, организация информации о зданиях и сооружениях'),
  ('dom:technology.construction', 46, 2046, '2046', 'В 2046 году оценку жизненного цикла продолжали применять при выборе материалов и проектных решений.', 'obj:building', 'world:construction/860 — ISO 14040, оценка жизненного цикла'),
  ('dom:technology.construction', 47, 2047, '2047', 'В 2047 году сборные элементы продолжали изготавливать в производственных условиях и монтировать на площадке.', 'obj:construction_site', 'world:construction/860 — Encyclopaedia Britannica, статья «prefabrication»'),
  ('dom:technology.construction', 48, 2048, '2048', 'В 2048 году расчёт конструкций продолжали выполнять по сочетаниям нагрузок и предельным состояниям.', 'obj:building_regulation', 'world:construction/860 — СП 20.13330.2016, нагрузки и воздействия'),
  ('dom:technology.construction', 49, 2049, '2049', 'В 2049 году теплоизоляцию зданий продолжали выбирать по расчёту сопротивления теплопередаче.', 'obj:insulation', 'world:construction/860 — СП 50.13330.2012, тепловая защита зданий'),
  ('dom:technology.construction', 50, 2050, '2050', 'В 2050 году послойное изготовление бетонных элементов продолжали применять в аддитивном строительстве.', 'obj:concrete', 'world:construction/860 — Encyclopaedia Britannica, статья «3D printing»');
