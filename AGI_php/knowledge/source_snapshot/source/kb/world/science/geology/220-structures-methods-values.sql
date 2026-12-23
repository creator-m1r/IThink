-- Геология: значения и связи для структур, форм рельефа и методов.
-- Источник: Большая российская энциклопедия и учебные материалы по геологии.

DELETE FROM rita_relation WHERE source = 'world:geology/220';
DELETE FROM rita_essence WHERE source = 'world:geology/220';
DELETE FROM rita_domain_member WHERE source = 'world:geology/220';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:unconformity', 'has_part', 'obj:stratigraphic_layer', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:geothermal_field', 'has_part', 'obj:hot_spring', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:fumarole', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:sinkhole', 'has_part', 'obj:ground', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:canyon', 'has_quality', 'obj:depth', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:delta_landform', 'has_part', 'obj:sediment', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:volcanic_bomb', 'made_of', 'obj:lava', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:lapillus', 'made_of', 'obj:volcanic_ash', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:geological_compass', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:seismometer', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:geology/220', 'kb'),
  ('obj:geochemical_analysis', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:geology/220', 'kb'),
  ('obj:thin_section', 'part_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:geological_petrology', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:rock_cycle', 'has_part', 'obj:weathering', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:plate_boundary_fault', 'part_of', 'obj:tectonic_plate', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:landform', 'disjoint', 'obj:device', NULL, 1, 'kb', 'world:geology/220', 'kb'),
  ('obj:device', 'disjoint', 'obj:activity', NULL, 2, 'kb', 'world:geology/220', 'kb'),
  ('obj:rock', 'disjoint', 'obj:activity', NULL, 3, 'kb', 'world:geology/220', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:unconformity', 2, 'fact', 'fact', '', 'Геологическое несогласие отмечает перерыв в накоплении или разрушение ранее образованных слоёв.', 'world:geology/220'),
  ('obj:geothermal_field', 2, 'fact', 'fact', '', 'Геотермальное поле связано с теплом недр и циркуляцией нагретых подземных вод.', 'world:geology/220'),
  ('obj:fumarole', 3, 'fact', 'fact', '', 'Фумарола выделяет горячий пар и вулканические газы через отверстие в вулканической области.', 'world:geology/220'),
  ('obj:sinkhole', 2, 'fact', 'fact', '', 'Карстовая воронка может возникнуть при растворении подземными водами растворимой породы.', 'world:geology/220'),
  ('obj:canyon', 2, 'fact', 'fact', '', 'Каньон обычно формируется длительным врезанием текучей воды в горные породы.', 'world:geology/220'),
  ('obj:delta_landform', 2, 'fact', 'fact', '', 'Речная дельта образуется там, где река откладывает наносы при впадении в водоём.', 'world:geology/220'),
  ('obj:alluvial_plain', 2, 'fact', 'fact', '', 'Аллювиальная равнина формируется накоплением речных наносов.', 'world:geology/220'),
  ('obj:volcanic_bomb', 2, 'fact', 'fact', '', 'Вулканическая бомба затвердевает из выброшенной вязкой лавы во время полёта.', 'world:geology/220'),
  ('obj:lapillus', 2, 'fact', 'fact', '', 'Вулканический мелкий обломок переносится извержением вместе с другими пирокластическими частицами.', 'world:geology/220'),
  ('obj:geological_compass', 2, 'fact', 'fact', '', 'Геологический компас измеряет ориентировку плоскостей и линий в горных породах.', 'world:geology/220'),
  ('obj:thin_section', 2, 'fact', 'fact', '', 'Петрографический шлиф рассматривают под микроскопом для изучения минералов и строения породы.', 'world:geology/220'),
  ('obj:geological_petrology', 2, 'fact', 'fact', '', 'Петрографическое изучение устанавливает состав, строение и происхождение горных пород.', 'world:geology/220'),
  ('obj:plate_boundary_fault', 2, 'fact', 'fact', '', 'Тектонический разлом может быть границей между участками земной коры, которые смещаются относительно друг друга.', 'world:geology/220'),
  ('obj:rock_cycle', 3, 'fact', 'fact', '', 'Геологический цикл включает образование, разрушение и преобразование горных пород.', 'world:geology/220');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:unconformity', 'world:geology/220'),
  ('dom:science.geology', 'obj:geothermal_field', 'world:geology/220'),
  ('dom:science.geology', 'obj:fumarole', 'world:geology/220'),
  ('dom:science.geology', 'obj:sinkhole', 'world:geology/220'),
  ('dom:science.geology', 'obj:canyon', 'world:geology/220'),
  ('dom:science.geology', 'obj:delta_landform', 'world:geology/220'),
  ('dom:science.geology', 'obj:alluvial_plain', 'world:geology/220'),
  ('dom:science.geology', 'obj:volcanic_bomb', 'world:geology/220'),
  ('dom:science.geology', 'obj:lapillus', 'world:geology/220'),
  ('dom:science.geology', 'obj:geological_compass', 'world:geology/220'),
  ('dom:science.geology', 'obj:seismometer', 'world:geology/220'),
  ('dom:science.geology', 'obj:geochemical_analysis', 'world:geology/220'),
  ('dom:science.geology', 'obj:thin_section', 'world:geology/220'),
  ('dom:science.geology', 'obj:geological_petrology', 'world:geology/220'),
  ('dom:science.geology', 'obj:rock_cycle', 'world:geology/220'),
  ('dom:science.geology', 'obj:plate_boundary_fault', 'world:geology/220');
