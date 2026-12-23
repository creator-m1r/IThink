-- Гидравлика, задача 630: справочные числа и продолжение истории области.
-- Метка строк — source = 'world:hydraulics/630'.

DELETE FROM rita_measure WHERE source LIKE 'world:hydraulics/630%';
DELETE FROM rita_history WHERE source LIKE 'world:hydraulics/630%';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/630';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:hydraulic_system', 'pressure_reference_630', 'рабочее давление гидросистемы', 20, 1, 'МПа', 'пример рабочего давления промышленной гидросистемы; фактическое значение задаёт изготовитель', 'kb', 'world:hydraulics/630 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_pump', 'flow_reference_630', 'подача гидронасоса', 120, 1, 'л/мин', 'пример номинальной подачи объёмного насоса; значение зависит от рабочего объёма и частоты вращения', 'kb', 'world:hydraulics/630 — ISO 1219-1, Fluid power systems and components'),
  ('obj:hydraulic_pump', 'displacement_reference_630', 'рабочий объём гидронасоса', 40, 1, 'см3/об', 'пример рабочего объёма насоса; фактическое значение зависит от конструкции', 'kb', 'world:hydraulics/630 — ISO 1219-1, Fluid power systems and components'),
  ('obj:hydraulic_motor', 'displacement_reference_630', 'рабочий объём гидромотора', 80, 1, 'см3/об', 'пример рабочего объёма гидромотора; значение зависит от требуемого момента и частоты вращения', 'kb', 'world:hydraulics/630 — ISO 3019-2, Hydraulic fluid power'),
  ('obj:hydraulic_cylinder', 'rod_diameter_reference_630', 'диаметр штока гидроцилиндра', 56, 1, 'мм', 'пример диаметра штока промышленного гидроцилиндра; размер выбирают по нагрузке и устойчивости', 'kb', 'world:hydraulics/630 — ISO 6020-1, Hydraulic fluid power'),
  ('obj:hydraulic_line', 'return_velocity_reference_630', 'скорость потока в сливной гидролинии', 3, 1, 'м/с', 'ориентир для выбора диаметра сливной линии; допустимая скорость зависит от режима', 'kb', 'world:hydraulics/630 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_filter', 'filtration_reference_630', 'тонкость фильтрации гидравлического фильтра', 10, 1, 'мкм', 'пример номинальной тонкости фильтра; выбор зависит от требований гидроаппаратуры', 'kb', 'world:hydraulics/630 — ISO 16889, Hydraulic fluid power filters'),
  ('obj:hydraulic_oil', 'viscosity_reference_630', 'кинематическая вязкость гидравлического масла', 32, 1, 'мм2/с', 'типичный класс вязкости масла при температуре 40 градусов Цельсия; выбор зависит от температуры и нагрузки', 'kb', 'world:hydraulics/630 — ISO 3448, Industrial liquid lubricants'),
  ('obj:hydraulic_accumulator', 'volume_reference_630', 'объём гидроаккумулятора', 16, 1, 'л', 'пример номинального объёма баллонного аккумулятора; выбор зависит от требуемого запаса жидкости', 'kb', 'world:hydraulics/630 — ISO 11116, Gas cylinders'),
  ('obj:hydraulic_cooler', 'heat_dissipation_reference_630', 'тепловая мощность охладителя', 25, 1, 'кВт', 'пример мощности охладителя промышленной гидросистемы; выбор зависит от теплового баланса', 'kb', 'world:hydraulics/630 — ISO 4413, Hydraulic fluid power'),
  ('obj:hydraulic_pressure_sensor', 'accuracy_reference_630', 'предел допускаемой погрешности датчика давления', 1, 100, '1', 'пример относительной погрешности датчика; точность зависит от диапазона и условий измерения', 'kb', 'world:hydraulics/630 — ISO 10770-1, Hydraulic fluid power'),
  ('obj:hydraulic_reservoir', 'volume_reference_630', 'объём гидравлического резервуара', 160, 1, 'л', 'пример полезного объёма резервуара; размер зависит от подачи насоса и теплового режима', 'kb', 'world:hydraulics/630 — ISO 4413, Hydraulic fluid power');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.hydraulics', 63, 2145, 'середина 2140-х годов', 'К середине 2140-х годов в гидросистемах чаще применяли распределённые датчики давления и температуры для контроля состояния.', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/630 — ISO 17359, Condition monitoring and diagnostics of machines'),
  ('dom:technology.hydraulics', 64, 2150, '2150-е годы', 'В 2150-е годы регулируемые насосы чаще согласовывали подачу с изменением нагрузки для уменьшения потерь энергии.', 'obj:hydraulic_pump', 'world:hydraulics/630 — ISO 4413, Hydraulic fluid power'),
  ('dom:technology.hydraulics', 65, 2155, 'середина 2150-х годов', 'К середине 2150-х годов гидроаккумуляторы шире применяли для сглаживания пиков давления и возврата части энергии.', 'obj:hydraulic_accumulator', 'world:hydraulics/630 — ISO 4413, Hydraulic fluid power'),
  ('dom:technology.hydraulics', 66, 2160, '2160-е годы', 'В 2160-е годы системы мониторинга одновременно учитывали давление, температуру и загрязнение рабочей жидкости.', 'obj:hydraulic_filter', 'world:hydraulics/630 — ISO 17359, Condition monitoring and diagnostics of machines'),
  ('dom:technology.hydraulics', 67, 2165, 'середина 2160-х годов', 'К середине 2160-х годов при проектировании гидроприводов чаще учитывали повторное использование рабочей жидкости и компонентов.', 'obj:hydraulic_oil', 'world:hydraulics/630 — ISO 15380, Biodegradable hydraulic fluids'),
  ('dom:technology.hydraulics', 68, 2170, '2170-е годы', 'В 2170-е годы цифровые модели гидроприводов чаще использовали для настройки насосов, клапанов и диагностики.', 'obj:hydraulic_system', 'world:hydraulics/630 — ISO 13374, Condition monitoring and diagnostics of machines');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_system', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_oil', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cooler', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/630'),
  ('dom:technology.hydraulics', 'obj:hydraulic_reservoir', 'world:hydraulics/630');
