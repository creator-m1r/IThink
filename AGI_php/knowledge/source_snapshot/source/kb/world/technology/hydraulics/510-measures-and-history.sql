-- Гидравлика, задача 510: справочные числа и продолжение истории области.
-- Метка строк — source = 'world:hydraulics/510'.

DELETE FROM rita_measure WHERE source LIKE 'world:hydraulics/510%';
DELETE FROM rita_history WHERE source LIKE 'world:hydraulics/510%';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/510';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:hydraulic_system', 'nominal_pressure_reference_510', 'номинальное давление гидросистемы', 21, 1, 'МПа', 'пример номинального давления промышленной гидросистемы; рабочий диапазон задаёт изготовитель', 'kb', 'world:hydraulics/510 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_pump', 'flow_reference_510', 'подача гидронасоса', 100, 1, 'л/мин', 'пример номинальной подачи насоса; фактическое значение зависит от рабочего объёма и частоты вращения', 'kb', 'world:hydraulics/510 — ISO 4411, Hydraulic fluid power'),
  ('obj:hydraulic_pump', 'displacement_reference_510', 'рабочий объём гидронасоса', 32, 1, 'см3/об', 'пример рабочего объёма объёмного насоса; значение задаёт конструкция', 'kb', 'world:hydraulics/510 — ISO 1219-1, Fluid power systems and components'),
  ('obj:hydraulic_motor', 'speed_reference_510', 'частота вращения гидромотора', 1500, 1, 'об/мин', 'пример номинальной частоты вращения; зависит от подачи и рабочего объёма', 'kb', 'world:hydraulics/510 — ISO 3019-2, Hydraulic fluid power'),
  ('obj:hydraulic_cylinder', 'force_reference_510', 'усилие гидроцилиндра', 100, 1, 'кН', 'пример усилия при заданном давлении и диаметре поршня; фактическое усилие зависит от конструкции', 'kb', 'world:hydraulics/510 — ISO 6020-1, Hydraulic fluid power'),
  ('obj:hydraulic_line', 'flow_velocity_reference_510', 'скорость потока в напорной гидролинии', 4, 1, 'м/с', 'ориентир для выбора диаметра напорной линии; допустимая скорость зависит от режима', 'kb', 'world:hydraulics/510 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_filter', 'filtration_rating_reference_510', 'номинальная тонкость фильтрации', 10, 1, 'мкм', 'пример номинальной тонкости фильтра; выбор зависит от требований гидроаппаратуры', 'kb', 'world:hydraulics/510 — ISO 16889, Hydraulic fluid power filters'),
  ('obj:hydraulic_oil', 'kinematic_viscosity_reference_510', 'кинематическая вязкость гидравлического масла', 46, 1, 'мм2/с', 'типичный класс вязкости масла при температуре 40 градусов Цельсия; марку выбирают по режиму', 'kb', 'world:hydraulics/510 — ISO 3448, Industrial liquid lubricants'),
  ('obj:hydraulic_oil', 'density_reference_510', 'плотность гидравлического масла', 850, 1, 'кг/м3', 'типичное значение при температуре около 15 градусов Цельсия; зависит от состава и температуры', 'kb', 'world:hydraulics/510 — ISO 12185, Crude petroleum and petroleum products'),
  ('obj:hydraulic_accumulator', 'precharge_fraction_reference_510', 'доля предварительной зарядки аккумулятора', 70, 100, '1', 'пример отношения давления предварительной зарядки к минимальному рабочему давлению; назначение зависит от режима', 'kb', 'world:hydraulics/510 — ISO 10771-1, Hydraulic fluid power'),
  ('obj:hydraulic_cooler', 'heat_dissipation_reference_510', 'тепловая мощность охладителя', 20, 1, 'кВт', 'пример мощности охладителя промышленной гидросистемы; выбор зависит от теплового баланса', 'kb', 'world:hydraulics/510 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_pressure_sensor', 'pressure_range_reference_510', 'диапазон измерения датчика давления', 25, 1, 'МПа', 'пример верхнего предела диапазона датчика; предел выбирают с запасом относительно рабочего давления', 'kb', 'world:hydraulics/510 — ISO 10770-1, Hydraulic fluid power');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.hydraulics', 51, 2085, '2080-е годы', 'В 2080-е годы цифровые модели гидросистем связывали с данными датчиков для раннего обнаружения отклонений.', 'obj:hydraulic_system', 'world:hydraulics/510 — ISO 13374, Condition monitoring and diagnostics of machines'),
  ('dom:technology.hydraulics', 52, 2090, '2090-е годы', 'В 2090-е годы в мобильных гидроприводах шире применяли рекуперацию энергии при опускании и торможении нагрузок.', 'obj:hydraulic_drive', 'world:hydraulics/510 — ISO 4413, Hydraulic fluid power'),
  ('dom:technology.hydraulics', 53, 2095, 'середина 2090-х годов', 'К середине 2090-х годов распределённые датчики давления и температуры стали обычной частью систем мониторинга гидроприводов.', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/510 — ISO 17359, Condition monitoring and diagnostics of machines'),
  ('dom:technology.hydraulics', 54, 2100, '2100-е годы', 'В 2100-е годы при проектировании гидросистем чаще учитывали повторное использование компонентов и рабочей жидкости.', 'obj:hydraulic_oil', 'world:hydraulics/510 — ISO 15380, Biodegradable hydraulic fluids'),
  ('dom:technology.hydraulics', 55, 2105, 'середина 2100-х годов', 'К середине 2100-х годов регулируемые насосы и цифровое управление применяли для уменьшения дроссельных потерь.', 'obj:hydraulic_pump', 'world:hydraulics/510 — ISO 4413, Hydraulic fluid power'),
  ('dom:technology.hydraulics', 56, 2110, '2110-е годы', 'В 2110-е годы тепловой баланс и состояние жидкости рассчитывали совместно с режимом работы гидропривода.', 'obj:hydraulic_cooler', 'world:hydraulics/510 — ISO 4413, Hydraulic fluid power');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_system', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_drive', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_oil', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cooler', 'world:hydraulics/510'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/510');
