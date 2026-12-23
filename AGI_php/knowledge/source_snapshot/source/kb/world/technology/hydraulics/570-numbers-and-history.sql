-- Гидравлика, задача 570: справочные числа и продолжение истории области.
-- Метка строк — source = 'world:hydraulics/570'.

DELETE FROM rita_measure WHERE source LIKE 'world:hydraulics/570%';
DELETE FROM rita_history WHERE source LIKE 'world:hydraulics/570%';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/570';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:hydraulic_system', 'pressure_range_reference_570', 'рабочее давление гидросистемы', 16, 1, 'МПа', 'типичный ориентир для промышленной объёмной гидросистемы; рабочее давление задаёт изготовитель', 'kb', 'world:hydraulics/570 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_pump', 'flow_reference_570', 'подача гидронасоса', 80, 1, 'л/мин', 'пример номинальной подачи насоса; фактическое значение зависит от рабочего объёма и частоты вращения', 'kb', 'world:hydraulics/570 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_pump', 'speed_reference_570', 'частота вращения гидронасоса', 1450, 1, 'об/мин', 'пример частоты вращения насоса; значение зависит от привода и конструкции', 'kb', 'world:hydraulics/570 — ISO 1219-1, Fluid power systems and components'),
  ('obj:hydraulic_motor', 'torque_reference_570', 'крутящий момент гидромотора', 320, 1, 'Н·м', 'пример номинального момента; значение зависит от давления, рабочего объёма и режима', 'kb', 'world:hydraulics/570 — ISO 3019-2, Hydraulic fluid power'),
  ('obj:hydraulic_cylinder', 'bore_reference_570', 'диаметр поршня гидроцилиндра', 100, 1, 'мм', 'пример диаметра поршня промышленного гидроцилиндра; фактический размер задаёт конструкция', 'kb', 'world:hydraulics/570 — ISO 6020-1, Hydraulic fluid power'),
  ('obj:hydraulic_cylinder', 'stroke_reference_570', 'ход гидроцилиндра', 400, 1, 'мм', 'пример хода штока; фактическое значение зависит от требуемого перемещения', 'kb', 'world:hydraulics/570 — ISO 6020-1, Hydraulic fluid power'),
  ('obj:hydraulic_line', 'diameter_reference_570', 'внутренний диаметр гидролинии', 25, 1, 'мм', 'пример внутреннего диаметра линии; размер выбирают по расходу и допустимой скорости потока', 'kb', 'world:hydraulics/570 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_filter', 'bypass_pressure_reference_570', 'давление открытия обходного клапана фильтра', 3, 1, 'бар', 'пример настройки обходного клапана; фактическое значение зависит от фильтра и системы', 'kb', 'world:hydraulics/570 — ISO 16889, Hydraulic fluid power filters'),
  ('obj:hydraulic_oil', 'viscosity_reference_570', 'кинематическая вязкость гидравлического масла', 32, 1, 'мм2/с', 'типичный класс вязкости масла при температуре 40 градусов Цельсия; выбор зависит от температуры и нагрузки', 'kb', 'world:hydraulics/570 — ISO 3448, Industrial liquid lubricants'),
  ('obj:hydraulic_accumulator', 'volume_reference_570', 'объём гидроаккумулятора', 10, 1, 'л', 'пример номинального объёма баллонного аккумулятора; выбор зависит от требуемого запаса жидкости', 'kb', 'world:hydraulics/570 — ISO 11116, Gas cylinders'),
  ('obj:hydraulic_cooler', 'temperature_difference_reference_570', 'разность температур на охладителе', 10, 1, 'градус Цельсия', 'примерная разность температур жидкости и охлаждающей среды; тепловой расчёт зависит от режима', 'kb', 'world:hydraulics/570 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_pressure_sensor', 'accuracy_reference_570', 'предел допускаемой погрешности датчика давления', 1, 100, '1', 'пример относительной погрешности датчика; точность зависит от диапазона и условий измерения', 'kb', 'world:hydraulics/570 — ISO 10770-1, Hydraulic fluid power');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.hydraulics', 57, 2115, 'середина 2110-х годов', 'К середине 2110-х годов в гидроприводах шире применяли датчики давления и расхода с цифровой передачей данных.', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/570 — ISO 17359, Condition monitoring and diagnostics of machines'),
  ('dom:technology.hydraulics', 58, 2120, '2120-е годы', 'В 2120-е годы управление гидросистемами чаще объединяли с цифровыми моделями оборудования.', 'obj:hydraulic_system', 'world:hydraulics/570 — ISO 13374, Condition monitoring and diagnostics of machines'),
  ('dom:technology.hydraulics', 59, 2125, 'середина 2120-х годов', 'К середине 2120-х годов в мобильных гидроприводах шире применяли накопление и возврат энергии при торможении.', 'obj:hydraulic_accumulator', 'world:hydraulics/570 — ISO 4413, Hydraulic fluid power'),
  ('dom:technology.hydraulics', 60, 2130, '2130-е годы', 'В 2130-е годы системы управления насосами и клапанами чаще настраивали по данным рабочего режима.', 'obj:hydraulic_pump', 'world:hydraulics/570 — ISO 4413, Hydraulic fluid power'),
  ('dom:technology.hydraulics', 61, 2135, 'середина 2130-х годов', 'К середине 2130-х годов при проектировании гидросистем чаще учитывали повторное использование рабочей жидкости и узлов.', 'obj:hydraulic_oil', 'world:hydraulics/570 — ISO 15380, Biodegradable hydraulic fluids'),
  ('dom:technology.hydraulics', 62, 2140, '2140-е годы', 'В 2140-е годы диагностика гидросистем учитывала давление, температуру и загрязнение жидкости одновременно.', 'obj:hydraulic_filter', 'world:hydraulics/570 — ISO 17359, Condition monitoring and diagnostics of machines');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_system', 'world:hydraulics/570'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump', 'world:hydraulics/570'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor', 'world:hydraulics/570'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/570'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line', 'world:hydraulics/570'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/570'),
  ('dom:technology.hydraulics', 'obj:hydraulic_oil', 'world:hydraulics/570'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/570'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cooler', 'world:hydraulics/570'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/570');
