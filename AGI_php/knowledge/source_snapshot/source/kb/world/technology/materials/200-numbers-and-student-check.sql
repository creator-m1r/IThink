-- Материаловедение: дополнительные численные параметры и связи для проверки знаний.
-- Новых понятий нет. Метка строк — source = 'world:materials/200'.
-- Источники: ГОСТ 380-2005, ГОСТ 19281-2014, ГОСТ 5632-2014, ГОСТ 4543-2016,
-- ГОСТ 4784-2019, СП 63.13330.2018, Большая российская энциклопедия, статьи
-- «Титан», «Графит», «Цемент», «Стекло», «Пластмассы» и справочные таблицы материалов.

DELETE FROM rita_relation WHERE source = 'world:materials/200';
DELETE FROM rita_measure WHERE source LIKE 'world:materials/200%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:graphite', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:cement', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:glass_material', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:rubber_material', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:ceramic_material', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:laminate', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:thermoplastic', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:thermoset', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:metal_foam', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:elastomer', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:heat_resistant_material', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb'),
  ('obj:wear_resistant_material', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/200', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:steel_st3', 'specific_heat_capacity', 'удельная теплоёмкость', 460, 1, 'Дж/(кг·К)', 'ориентировочное значение для стали Ст3 при комнатной температуре', 'kb', 'world:materials/200 — справочные данные по теплофизическим свойствам стали Ст3'),
  ('obj:steel_09g2s', 'specific_heat_capacity', 'удельная теплоёмкость', 470, 1, 'Дж/(кг·К)', 'ориентировочное значение для стали 09Г2С при комнатной температуре', 'kb', 'world:materials/200 — справочные данные по теплофизическим свойствам стали 09Г2С'),
  ('obj:steel_12h18n10t', 'specific_heat_capacity', 'удельная теплоёмкость', 500, 1, 'Дж/(кг·К)', 'ориентировочное значение для стали 12Х18Н10Т при комнатной температуре', 'kb', 'world:materials/200 — справочные данные по теплофизическим свойствам нержавеющей стали'),
  ('obj:steel_40h', 'specific_heat_capacity', 'удельная теплоёмкость', 460, 1, 'Дж/(кг·К)', 'ориентировочное значение для стали 40Х при комнатной температуре', 'kb', 'world:materials/200 — справочные данные по теплофизическим свойствам легированной стали'),
  ('obj:alloy_amg6', 'specific_heat_capacity', 'удельная теплоёмкость', 900, 1, 'Дж/(кг·К)', 'ориентировочное значение для отожжённого сплава АМг6 при комнатной температуре', 'kb', 'world:materials/200 — справочные данные по теплофизическим свойствам сплава АМг6'),
  ('obj:alloy_d16', 'specific_heat_capacity', 'удельная теплоёмкость', 880, 1, 'Дж/(кг·К)', 'ориентировочное значение для сплава Д16Т при комнатной температуре', 'kb', 'world:materials/200 — справочные данные по теплофизическим свойствам сплава Д16'),
  ('obj:titanium', 'specific_heat_capacity', 'удельная теплоёмкость', 520, 1, 'Дж/(кг·К)', 'ориентировочное значение для технически чистого титана при комнатной температуре', 'kb', 'world:materials/200 — Большая российская энциклопедия, статья «Титан»'),
  ('obj:graphite', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 120, 1, 'Вт/(м·К)', 'ориентировочное значение для плотного графита при комнатной температуре; зависит от направления', 'kb', 'world:materials/200 — Большая российская энциклопедия, статья «Графит»'),
  ('obj:cement', 'specific_heat_capacity', 'удельная теплоёмкость', 800, 1, 'Дж/(кг·К)', 'ориентировочное значение для сухого цемента при комнатной температуре', 'kb', 'world:materials/200 — Большая российская энциклопедия, статья «Цемент»'),
  ('obj:glass_material', 'specific_heat_capacity', 'удельная теплоёмкость', 840, 1, 'Дж/(кг·К)', 'ориентировочное значение для обычного натрий-кальциевого стекла при комнатной температуре', 'kb', 'world:materials/200 — Большая российская энциклопедия, статья «Стекло»'),
  ('obj:ceramic_material', 'specific_heat_capacity', 'удельная теплоёмкость', 800, 1, 'Дж/(кг·К)', 'ориентировочное значение для плотного керамического материала; зависит от состава', 'kb', 'world:materials/200 — Большая российская энциклопедия, статья «Керамика»'),
  ('obj:thermoplastic', 'softening_temperature', 'температура размягчения', 120, 1, '°C', 'ориентировочное значение для термопластичной пластмассы; зависит от полимера', 'kb', 'world:materials/200 — Большая российская энциклопедия, статья «Пластмассы»'),
  ('obj:polyethylene', 'thermal_expansion_coefficient', 'коэффициент линейного расширения', 200, 1000000, '1/К', 'ориентировочное значение для полиэтилена при комнатной температуре', 'kb', 'world:materials/200 — Большая российская энциклопедия, статья «Полиэтилен»'),
  ('obj:nylon', 'thermal_expansion_coefficient', 'коэффициент линейного расширения', 80, 1000000, '1/К', 'ориентировочное значение для полиамида 6 без наполнителей при комнатной температуре', 'kb', 'world:materials/200 — Encyclopaedia Britannica, статья «Nylon»'),
  ('obj:concrete', 'thermal_expansion_coefficient', 'коэффициент линейного расширения', 10, 1000000, '1/К', 'ориентировочное значение для тяжёлого бетона при обычной температуре', 'kb', 'world:materials/200 — СП 63.13330.2018, тяжёлый бетон');
