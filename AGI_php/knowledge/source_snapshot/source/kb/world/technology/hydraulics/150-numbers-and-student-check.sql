-- Гидравлика, задача 150: учебные числа и проверочные связи элементов системы.
-- Новых понятий нет: используются сущности предыдущих задач ветви.
-- Метка строк — source = 'world:hydraulics/150'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Гидравлика и гидропривод», разделы о рабочих жидкостях,
-- гидролиниях и объёмных гидроприводах; ISO 3448 и справочники по гидрооборудованию.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/150';
DELETE FROM rita_measure WHERE source = 'world:hydraulics/150';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_accumulator', 1, 10, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:flow_meter', 1, 11, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:manometer', 1, 12, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_return_filter', 1, 10, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_suction_line', 1, 11, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_test_point', 1, 12, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_pump', 'used_for', 'act:move', NULL, 3, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_motor', 'used_for', 'act:move', NULL, 3, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_cylinder', 'used_for', 'act:move', NULL, 3, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_accumulator', 'used_for', 'act:store', NULL, 1, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_temperature_sensor', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_level_sensor', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_return_filter', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/150', 'kb'),
  ('obj:hydraulic_suction_filter', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:hydraulic_oil', 'density_nominal', 'номинальная плотность гидравлического масла', 870, 1, 'кг/м³', 'учебное значение для минерального масла при температуре около 15 °C, точная плотность зависит от марки', 'kb', 'world:hydraulics/150 — справочник по гидравлическим маслам, физические свойства минеральных масел'),
  ('obj:hydraulic_oil', 'kinematic_viscosity_grade', 'кинематическая вязкость масла класса ISO VG 46', 46, 1, 'мм²/с', 'номинальное значение при 40 °C по классификации ISO VG, фактическая вязкость зависит от температуры', 'kb', 'world:hydraulics/150 — ISO 3448, Industrial liquid lubricants — ISO viscosity classification'),
  ('obj:hydraulic_oil', 'recommended_temperature', 'рекомендуемая температура рабочей жидкости', 50, 1, '°C', 'учебное значение для штатного режима промышленной гидросистемы, предел задаёт изготовитель', 'kb', 'world:hydraulics/150 — учебник «Гидравлика и гидропривод», раздел о тепловом режиме'),
  ('obj:hydraulic_line', 'flow_velocity_nominal', 'номинальная скорость потока в напорной гидролинии', 4, 1, 'м/с', 'ориентировочное учебное значение, допустимая скорость зависит от типа линии, давления и потерь', 'kb', 'world:hydraulics/150 — справочник по гидравлическим трубопроводам, выбор скорости потока'),
  ('obj:volumetric_flow', 'one_litre_per_minute', 'единица объёмного расхода', 1, 1, 'л/мин', 'один литр жидкости проходит через сечение за одну минуту', 'kb', 'world:hydraulics/150 — учебник «Гидравлика и гидропривод», раздел о расходе'),
  ('obj:hydraulic_pump', 'displacement_nominal', 'номинальный рабочий объём гидронасоса', 50, 1, 'см³/об', 'учебное значение объёма жидкости за один оборот, конкретный насос имеет собственную характеристику', 'kb', 'world:hydraulics/150 — справочник по объёмным гидронасосам'),
  ('obj:hydraulic_motor', 'displacement_nominal', 'номинальный рабочий объём гидромотора', 50, 1, 'см³/об', 'учебное значение объёма жидкости за один оборот, конкретный мотор имеет собственную характеристику', 'kb', 'world:hydraulics/150 — справочник по объёмным гидромоторам'),
  ('obj:hydraulic_cylinder', 'piston_diameter_nominal', 'номинальный диаметр поршня гидроцилиндра', 100, 1, 'мм', 'учебный размер для расчёта усилия, реальный размер выбирают по нагрузке и давлению', 'kb', 'world:hydraulics/150 — справочник по гидроцилиндрам, размеры поршней'),
  ('obj:hydraulic_cylinder', 'rod_diameter_nominal', 'номинальный диаметр штока гидроцилиндра', 50, 1, 'мм', 'учебный размер для расчёта устойчивости штока, реальный размер зависит от нагрузки и хода', 'kb', 'world:hydraulics/150 — справочник по гидроцилиндрам, размеры штоков'),
  ('obj:hydraulic_press', 'working_force_example', 'пример рабочего усилия гидравлического пресса', 1000, 1, 'кН', 'иллюстративное учебное значение, усилие определяется давлением и площадью поршня', 'kb', 'world:hydraulics/150 — учебник «Гидравлика и гидропривод», раздел о гидравлическом прессе'),
  ('obj:jack', 'rated_load_example', 'пример номинальной нагрузки домкрата', 20, 1, 'т', 'иллюстративное значение для учебного расчёта, грузоподъёмность указывает изготовитель', 'kb', 'world:hydraulics/150 — справочник по грузоподъёмному оборудованию'),
  ('obj:hydraulic_accumulator', 'precharge_pressure_example', 'пример давления предварительной зарядки гидроаккумулятора', 10, 1, 'МПа', 'иллюстративное значение для аккумулятора среднего давления, его задают по рабочему циклу', 'kb', 'world:hydraulics/150 — учебник «Гидравлика и гидропривод», раздел о гидроаккумуляторах'),
  ('obj:hydraulic_pressure_sensor', 'measurement_range_example', 'пример верхнего предела измерения датчика давления', 25, 1, 'МПа', 'иллюстративный предел для датчика гидросистемы среднего давления, диапазон выбирают по контуру', 'kb', 'world:hydraulics/150 — справочник по датчикам давления и гидроаппаратуре'),
  ('obj:hydraulic_temperature_sensor', 'measurement_range_example', 'пример верхнего предела измерения датчика температуры', 100, 1, '°C', 'иллюстративный предел для контроля рабочей жидкости, диапазон выбирают по тепловому режиму', 'kb', 'world:hydraulics/150 — справочник по датчикам температуры для гидросистем'),
  ('obj:hydraulic_return_filter', 'filter_rating_example', 'пример тонкости фильтрации возвратного фильтра', 10, 1, 'мкм', 'иллюстративное значение размера задерживаемых частиц, точность фильтра задаёт изготовитель', 'kb', 'world:hydraulics/150 — справочник по фильтрации рабочей жидкости');
