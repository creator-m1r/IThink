-- Металлоконструкции: справочные числа и связи для проверки ученика.
-- Метка строк — source = 'world:steelwork/150'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: СП 16.13330.2017 «Стальные конструкции»; ГОСТ 25772-2021;
-- ГОСТ 23120-2016; ГОСТ 24045-2016; справочник проектировщика металлических конструкций.

DELETE FROM rita_relation WHERE source = 'world:steelwork/150';
DELETE FROM rita_measure WHERE source = 'world:steelwork/150';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel_tower', 'has_part', 'obj:steel_column', NULL, 1, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_tower', 'has_part', 'obj:brace', NULL, 2, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_tower', 'has_part', 'obj:steel_platform', NULL, 3, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_hangar', 'has_part', 'obj:steel_roof_frame', NULL, 1, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_hangar', 'has_part', 'obj:steel_column', NULL, 2, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_hangar', 'has_part', 'obj:steel_panel', NULL, 3, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_warehouse', 'has_part', 'obj:steel_roof_frame', NULL, 1, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_warehouse', 'has_part', 'obj:steel_column', NULL, 2, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_warehouse', 'has_part', 'obj:steel_panel', NULL, 3, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_platform', 'has_part', 'obj:steel_grating', NULL, 1, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_platform', 'has_part', 'obj:steel_support', NULL, 2, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_deck', 'has_part', 'obj:steel_grating', NULL, 1, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_deck', 'has_part', 'obj:steel_support', NULL, 2, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_pipe_rack', 'has_part', 'obj:steel_column', NULL, 1, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_pipe_rack', 'has_part', 'obj:brace', NULL, 2, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_panel', 'has_part', 'obj:steel_sheet', NULL, 1, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_panel', 'has_part', 'obj:frame', NULL, 2, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_grating', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_support', 'used_for', 'act:design', NULL, 1, 'kb', 'world:steelwork/150', 'kb'),
  ('obj:steel_panel', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:steelwork/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:steel', 'density', 'плотность стали', 7850, 1, 'кг/м³', 'справочное значение для расчёта собственной массы стальных конструкций; марка стали и температура могут изменить значение', 'kb', 'world:steelwork/150 — справочник проектировщика металлических конструкций, физические свойства стали'),
  ('obj:steel', 'elastic_modulus', 'модуль упругости стали', 206000, 1, 'МПа', 'расчётное справочное значение при обычной температуре для конструкционной стали', 'kb', 'world:steelwork/150 — СП 16.13330.2017 «Стальные конструкции», физико-механические характеристики стали'),
  ('obj:steel', 'poisson_ratio', 'коэффициент Пуассона стали', 3, 10, '—', 'справочное значение для упругого расчёта конструкционной стали', 'kb', 'world:steelwork/150 — СП 16.13330.2017 «Стальные конструкции», физико-механические характеристики стали'),
  ('obj:steel', 'thermal_expansion', 'коэффициент линейного расширения стали', 12, 1000000, '1/°C', 'среднее справочное значение в обычном диапазоне температур', 'kb', 'world:steelwork/150 — справочник проектировщика металлических конструкций, физические свойства стали'),
  ('obj:steel', 'shear_modulus', 'модуль сдвига стали', 79000, 1, 'МПа', 'справочное значение, связанное с модулем упругости и коэффициентом Пуассона', 'kb', 'world:steelwork/150 — справочник проектировщика металлических конструкций, физические свойства стали'),
  ('obj:steel', 'specific_heat', 'удельная теплоёмкость стали', 600, 1, 'Дж/(кг·°C)', 'ориентировочное значение при обычной температуре; оно меняется при нагреве', 'kb', 'world:steelwork/150 — справочник проектировщика металлических конструкций, теплофизические свойства стали'),
  ('obj:steel_sheet', 'thickness_common', 'типичная толщина стального листа', 4, 1, 'мм', 'часто применяемая толщина листа в элементах строительных конструкций; окончательное значение задают проектом', 'kb', 'world:steelwork/150 — ГОСТ 19903-2015 «Прокат листовой горячекатаный»'),
  ('obj:steel_column', 'base_plate_thickness_typical', 'типичная толщина опорной плиты колонны', 20, 1, 'мм', 'ориентировочное значение для предварительной компоновки; окончательную толщину определяют расчётом', 'kb', 'world:steelwork/150 — справочник проектировщика металлических конструкций, опорные узлы колонн'),
  ('obj:steel_grating', 'bar_spacing_typical', 'типичный шаг несущих полос решётки', 34, 1, 'мм', 'значение распространённого сварного настила; конкретный тип решётки выбирают по нагрузке', 'kb', 'world:steelwork/150 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:roof_guardrail', 'height_min', 'минимальная высота ограждения крыши', 600, 1, 'мм', 'для стального ограждения крыши по общим требованиям стандарта; конкретное решение зависит от здания', 'kb', 'world:steelwork/150 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:railing_infill', 'opening_max', 'наибольший размер просвета заполнения ограждения', 100, 1, 'мм', 'для безопасного заполнения ограждения; проект проверяют по назначению и условиям эксплуатации', 'kb', 'world:steelwork/150 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:handrail', 'height_min', 'минимальная высота поручня лестницы', 900, 1, 'мм', 'от уровня проступи или площадки до верха поручня', 'kb', 'world:steelwork/150 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:corrugated_sheet', 'wave_height_c20', 'высота гофра профлиста С20', 18, 1, 'мм', 'номинальное значение для профиля С20', 'kb', 'world:steelwork/150 — ГОСТ 24045-2016 «Профили стальные листовые гнутые с трапециевидными гофрами для строительства»'),
  ('obj:corrugated_sheet', 'wave_pitch_c20', 'шаг гофра профлиста С20', 200, 1, 'мм', 'номинальное значение для профиля С20', 'kb', 'world:steelwork/150 — ГОСТ 24045-2016 «Профили стальные листовые гнутые с трапециевидными гофрами для строительства»'),
  ('obj:site_welding', 'leg_min_thin', 'минимальный катет углового шва для тонких элементов', 4, 1, 'мм', 'для соединяемых элементов толщиной около 4–5 мм; значение уточняют расчётом и стандартом', 'kb', 'world:steelwork/150 — СП 16.13330.2017 «Стальные конструкции», угловые сварные швы'),
  ('obj:purlin', 'spacing_typical', 'типичный шаг прогонов навеса', 1500, 1, 'мм', 'ориентировочное значение для кровли из профилированного листа; окончательный шаг назначают расчётом', 'kb', 'world:steelwork/150 — СП 16.13330.2017 «Стальные конструкции»; типовые проекты навесов');
