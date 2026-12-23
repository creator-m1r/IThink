-- Гидравлика, задача 100: числовые параметры и связи для учебной проверки.
-- Новых понятий нет: используются сущности предыдущих задач ветви.
-- Метка строк — source = 'world:hydraulics/100'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Гидравлика и гидропривод», справочники по объёмному гидроприводу,
-- ГОСТ 2405-88 и ISO 3448.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/100';
DELETE FROM rita_measure WHERE source = 'world:hydraulics/100';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_system', 'has_part', 'obj:working_fluid', 1, 9, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:hydraulic_drive', 'has_part', 'obj:working_fluid', 1, 9, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:hydraulic_pump', 'has_part', 'obj:hydraulic_line', 1, 2, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:hydraulic_motor', 'has_part', 'obj:hydraulic_line', 1, 4, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:hydraulic_cylinder', 'used_for', 'act:work', NULL, 2, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:hydraulic_press', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:jack', 'used_for', 'act:work', NULL, 2, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:manometer', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:filter', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:hydraulic_tank', 'used_for', 'act:work', NULL, 2, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:hydraulic_oil', 'used_for', 'act:move', NULL, 2, 'kb', 'world:hydraulics/100', 'kb'),
  ('obj:flow_meter', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:hydraulics/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:hydraulic_system', 'working_pressure_typical', 'типичное рабочее давление гидросистемы', 16, 1, 'МПа', 'ориентировочное давление гидросистемы общего назначения; конкретное значение задаёт изготовитель', 'kb', 'world:hydraulics/100 — учебник «Гидравлика и гидропривод», раздел о рабочих давлениях'),
  ('obj:hydraulic_drive', 'power_typical', 'типичная мощность гидропривода', 30, 1, 'кВт', 'ориентировочная мощность промышленного гидропривода среднего размера; зависит от нагрузки', 'kb', 'world:hydraulics/100 — справочник по объёмному гидроприводу, энергетические параметры'),
  ('obj:hydraulic_station', 'power_typical', 'типичная мощность гидравлической станции', 30, 1, 'кВт', 'ориентировочная мощность насосного агрегата станции среднего размера; зависит от расхода и давления', 'kb', 'world:hydraulics/100 — справочник по гидростанциям и насосным агрегатам'),
  ('obj:hydraulic_pump', 'flow_typical', 'типичный расход гидронасоса', 100, 1, 'л/мин', 'ориентировочный номинальный расход насоса промышленной гидросистемы среднего размера', 'kb', 'world:hydraulics/100 — справочник по объёмному гидроприводу, параметры насосов'),
  ('obj:hydraulic_motor', 'speed_typical', 'типовая частота вращения гидромотора', 1500, 1, 'об/мин', 'ориентировочная частота вращения при номинальном режиме; зависит от рабочего объёма и расхода', 'kb', 'world:hydraulics/100 — учебник «Гидравлика и гидропривод», раздел о гидромоторах'),
  ('obj:hydraulic_cylinder', 'stroke_typical', 'типичный ход гидроцилиндра', 500, 1, 'мм', 'ориентировочный ход цилиндра общего назначения; строительные машины используют разные длины хода', 'kb', 'world:hydraulics/100 — справочник по гидроцилиндрам'),
  ('obj:hydraulic_press', 'piston_area_typical', 'типичная площадь поршня гидравлического пресса', 1, 100, 'м²', 'ориентировочная площадь рабочего поршня пресса среднего размера; зависит от требуемого усилия', 'kb', 'world:hydraulics/100 — справочник по кузнечно-прессовому оборудованию'),
  ('obj:jack', 'lifting_height_typical', 'типичная высота подъёма домкрата', 150, 1, 'мм', 'ориентировочная высота подъёма гидравлического бутылочного домкрата', 'kb', 'world:hydraulics/100 — справочник по грузоподъёмному оборудованию'),
  ('obj:hydraulic_tank', 'volume_typical', 'типичный объём гидравлического бака', 200, 1, 'л', 'ориентировочный объём бака установки среднего размера; бак выбирают по расходу и режиму работы', 'kb', 'world:hydraulics/100 — справочник по гидростанциям'),
  ('obj:hydraulic_accumulator', 'volume_typical', 'типичный объём гидроаккумулятора', 10, 1, 'л', 'ориентировочный объём баллона для сглаживания пульсаций в гидросистеме среднего размера', 'kb', 'world:hydraulics/100 — учебник «Гидравлика и гидропривод», раздел о гидроаккумуляторах'),
  ('obj:flow_meter', 'flow_range_typical', 'типичный верхний предел измерения расходомера', 100, 1, 'л/мин', 'ориентировочный верхний предел для расходомера промышленной гидросистемы среднего размера', 'kb', 'world:hydraulics/100 — справочник по расходомерам рабочей жидкости'),
  ('obj:hydraulic_line', 'nominal_diameter_typical', 'типичный внутренний диаметр гидролинии', 25, 1, 'мм', 'ориентировочный диаметр напорной линии при расходе около ста литров в минуту; размер зависит от допустимой скорости', 'kb', 'world:hydraulics/100 — справочник по гидравлическим трубопроводам'),
  ('obj:hydraulic_oil', 'flash_point_typical', 'типичная температура вспышки гидравлического масла', 200, 1, '°C', 'ориентировочная температура вспышки минерального масла; зависит от марки и метода испытания', 'kb', 'world:hydraulics/100 — справочник по гидравлическим маслам'),
  ('obj:manometer', 'measurement_range_typical', 'типичный верхний предел шкалы манометра', 25, 1, 'МПа', 'ориентировочный верхний предел шкалы технического манометра для гидросистемы среднего давления', 'kb', 'world:hydraulics/100 — ГОСТ 2405-88 «Манометры. Общие технические условия»'),
  ('obj:filter', 'pressure_drop_typical', 'типичный перепад давления на фильтре', 1, 5, 'МПа', 'ориентировочный перепад на чистом фильтре при номинальном расходе; при засорении он увеличивается', 'kb', 'world:hydraulics/100 — справочник по фильтрации рабочей жидкости');
