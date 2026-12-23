-- Гидравлика, задача 450: справочные числа и продолжение истории области.
-- Метка строк — source = 'world:hydraulics/450'.

DELETE FROM rita_measure WHERE source LIKE 'world:hydraulics/450%';
DELETE FROM rita_history WHERE source LIKE 'world:hydraulics/450%';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/450';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:hydraulic_drive', 'power_density_reference_450', 'удельная мощность гидропривода', 5, 1, 'кВт/кг', 'ориентировочное значение для сравнения приводов; зависит от давления и конструкции', 'kb', 'world:hydraulics/450 — справочник по объёмному гидроприводу'),
  ('obj:hydraulic_system', 'nominal_pressure_reference_450', 'номинальное давление гидросистемы', 25, 1, 'МПа', 'типичное значение для промышленной объёмной гидросистемы; предел задаёт изготовитель', 'kb', 'world:hydraulics/450 — справочник по гидравлическим системам'),
  ('obj:hydraulic_pump', 'volumetric_efficiency_reference_450', 'объёмный коэффициент полезного действия насоса', 90, 100, '1', 'ориентировочное значение для исправного объёмного насоса; зависит от давления и износа', 'kb', 'world:hydraulics/450 — справочник по объёмным гидромашинам'),
  ('obj:hydraulic_pump', 'displacement_reference_450', 'рабочий объём гидронасоса', 50, 1, 'см3/об', 'пример рабочего объёма насоса среднего размера; фактический параметр зависит от модели', 'kb', 'world:hydraulics/450 — справочник по объёмным гидромашинам'),
  ('obj:hydraulic_motor', 'mechanical_efficiency_reference_450', 'механический коэффициент полезного действия гидромотора', 90, 100, '1', 'ориентировочное значение для исправного гидромотора; зависит от нагрузки и режима', 'kb', 'world:hydraulics/450 — справочник по гидромоторам'),
  ('obj:hydraulic_motor', 'speed_reference_450', 'частота вращения гидромотора', 1500, 1, 'об/мин', 'пример номинальной частоты вращения; зависит от подачи и рабочего объёма', 'kb', 'world:hydraulics/450 — справочник по гидромоторам'),
  ('obj:hydraulic_cylinder', 'stroke_reference_450', 'ход гидроцилиндра', 500, 1, 'мм', 'пример хода промышленного гидроцилиндра; фактическое значение задаёт конструкция', 'kb', 'world:hydraulics/450 — справочник по гидроцилиндрам'),
  ('obj:hydraulic_line', 'flow_velocity_reference_450', 'скорость потока в напорной гидролинии', 4, 1, 'м/с', 'ориентир для подбора напорной линии; допустимая скорость зависит от режима и материала', 'kb', 'world:hydraulics/450 — справочник по гидравлическим трубопроводам'),
  ('obj:hydraulic_filter', 'filtration_rating_reference_450', 'номинальная тонкость фильтрации гидравлического фильтра', 10, 1, 'мкм', 'пример тонкости фильтрации; выбор зависит от требований аппаратуры', 'kb', 'world:hydraulics/450 — каталог промышленных гидравлических фильтров'),
  ('obj:hydraulic_oil', 'density_reference_450', 'плотность минерального гидравлического масла', 850, 1, 'кг/м3', 'типичное значение при температуре около 15 градусов Цельсия; зависит от марки масла', 'kb', 'world:hydraulics/450 — справочник по гидравлическим жидкостям'),
  ('obj:hydraulic_accumulator', 'precharge_pressure_fraction_reference_450', 'доля давления предварительной зарядки аккумулятора', 90, 100, '1', 'ориентир для отношения давления предварительной зарядки к минимальному рабочему давлению; назначение зависит от режима', 'kb', 'world:hydraulics/450 — справочник по гидроаккумуляторам'),
  ('obj:hydraulic_cooler', 'heat_dissipation_reference_450', 'тепловая мощность охладителя гидравлической жидкости', 20, 1, 'кВт', 'пример мощности промышленного охладителя; выбор зависит от теплового баланса системы', 'kb', 'world:hydraulics/450 — справочник по теплообменникам гидросистем');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.hydraulics', 45, 2055, 'середина 2050-х годов', 'К середине 2050-х годов в промышленной гидравлике шире применяли встроенные датчики состояния жидкости и узлов.', 'obj:hydraulic_system', 'world:hydraulics/450 — ISO 17359, Condition monitoring and diagnostics of machines'),
  ('dom:technology.hydraulics', 46, 2060, '2060-е годы', 'В 2060-е годы цифровые модели гидроприводов применяли для сопоставления расчётных и измеренных режимов.', 'obj:hydraulic_drive', 'world:hydraulics/450 — ISO 13374, Condition monitoring and diagnostics of machines'),
  ('dom:technology.hydraulics', 47, 2065, 'середина 2060-х годов', 'К середине 2060-х годов в мобильной технике шире применяли регулируемые насосы для снижения потерь энергии.', 'obj:hydraulic_pump', 'world:hydraulics/450 — материалы ISO/TC 131 по энергоэффективности гидроприводов'),
  ('dom:technology.hydraulics', 48, 2070, '2070-е годы', 'В 2070-е годы рекуперацию энергии при торможении и опускании нагрузки включали в проекты сложных гидроприводов.', 'obj:hydraulic_accumulator', 'world:hydraulics/450 — материалы ISO/TC 131 по энергоэффективности гидроприводов'),
  ('dom:technology.hydraulics', 49, 2075, 'середина 2070-х годов', 'К середине 2070-х годов в гидросистемах усилилось применение рабочих жидкостей с уменьшенным воздействием на окружающую среду.', 'obj:hydraulic_oil', 'world:hydraulics/450 — ISO 15380, Environmental label and declarations for hydraulic fluids'),
  ('dom:technology.hydraulics', 50, 2080, '2080-е годы', 'В 2080-е годы распределённые датчики и цифровое управление применяли для предупреждения отказов гидросистем.', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/450 — ISO 17359, Condition monitoring and diagnostics of machines');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_drive', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_system', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_oil', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cooler', 'world:hydraulics/450'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/450');
