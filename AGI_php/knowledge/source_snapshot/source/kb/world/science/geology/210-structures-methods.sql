-- Геология: дополнительные структуры, формы рельефа, приборы и методы.
-- Источник: Большая российская энциклопедия и учебные материалы по геологии.

DELETE FROM rita_concept WHERE source = 'world:geology/210';
DELETE FROM rita_relation WHERE source = 'world:geology/210';
DELETE FROM rita_essence WHERE source = 'world:geology/210';
DELETE FROM rita_domain_member WHERE source = 'world:geology/210';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:stratigraphic_column', 'object', 'колонка', 'стратиграфический', '', 'f', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:unconformity', 'object', 'несогласие', 'геологический', '', 'n', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:ocean_trench', 'object', 'понижение', 'океанический глубокий', '', 'n', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:geothermal_field', 'object', 'поле', 'геотермальный', '', 'n', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:fumarole', 'object', 'источник', 'вулканический газовый', '', 'm', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:sinkhole', 'object', 'воронка', 'карстовый', '', 'f', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:canyon', 'object', 'каньон', '', '', 'm', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:delta_landform', 'object', 'дельта', 'речной', '', 'f', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:alluvial_plain', 'object', 'равнина', 'аллювиальный', '', 'f', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:volcanic_bomb', 'object', 'бомба', 'вулканический', '', 'f', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:lapillus', 'object', 'обломок', 'вулканический мелкий', '', 'm', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:geological_compass', 'object', 'компас', 'геологический', '', 'm', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:seismometer', 'object', 'сейсмометр', '', '', 'm', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:geochemical_analysis', 'object', 'анализ', 'геохимический', '', 'm', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:thin_section', 'object', 'шлиф', 'петрографический', '', 'm', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:geological_petrology', 'object', 'изучение', 'петрографический', '', 'n', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:rock_cycle', 'object', 'цикл', 'геологический', '', 'm', 'kb', 'world:geology/210', 'kb', NULL),
  ('obj:plate_boundary_fault', 'object', 'разлом', 'тектонический', '', 'm', 'kb', 'world:geology/210', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:stratigraphic_column', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:unconformity', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:ocean_trench', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:geothermal_field', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:fumarole', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:sinkhole', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:canyon', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:delta_landform', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:alluvial_plain', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:volcanic_bomb', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:lapillus', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:geological_compass', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:seismometer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:geochemical_analysis', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:thin_section', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:geological_petrology', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:rock_cycle', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:plate_boundary_fault', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:stratigraphic_column', 'has_part', 'obj:stratigraphic_layer', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:ocean_trench', 'part_of', 'obj:earth_crust', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:geothermal_field', 'has_part', 'obj:hot_spring', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:delta_landform', 'made_of', 'obj:sediment', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:alluvial_plain', 'made_of', 'obj:sediment', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:volcanic_bomb', 'made_of', 'obj:lava', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:lapillus', 'made_of', 'obj:volcanic_ash', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:geological_compass', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/210', 'kb'),
  ('obj:seismometer', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/210', 'kb'),
  ('obj:geochemical_analysis', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:geology/210', 'kb'),
  ('obj:thin_section', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:geology/210', 'kb'),
  ('obj:geological_petrology', 'used_for', 'act:learn', NULL, 5, 'kb', 'world:geology/210', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stratigraphic_column', 1, 'essential', 'is_a', 'obj:thing', 'стратиграфическая колонка — схематическое изображение последовательности и относительного положения геологических слоёв', 'world:geology/210'),
  ('obj:unconformity', 1, 'essential', 'is_a', 'obj:thing', 'геологическое несогласие — поверхность разрыва между слоями, показывающая перерыв в накоплении или разрушение пород', 'world:geology/210'),
  ('obj:ocean_trench', 1, 'essential', 'is_a', 'obj:landform', 'океаническое глубокое понижение — узкое глубокое понижение дна океана, обычно связанное с погружением литосферной плиты', 'world:geology/210'),
  ('obj:geothermal_field', 1, 'essential', 'is_a', 'obj:landform', 'геотермальное поле — участок, где тепло недр связано с нагретыми подземными водами и выходами тепла', 'world:geology/210'),
  ('obj:fumarole', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'вулканический газовый источник — отверстие в вулканической области, из которого выходят горячие газы и пар', 'world:geology/210'),
  ('obj:sinkhole', 1, 'essential', 'is_a', 'obj:landform', 'карстовая воронка — замкнутое углубление поверхности, возникшее при растворении пород или провале грунта', 'world:geology/210'),
  ('obj:canyon', 1, 'essential', 'is_a', 'obj:landform', 'каньон — глубокая узкая долина с крутыми склонами, выработанная главным образом текучей водой', 'world:geology/210'),
  ('obj:delta_landform', 1, 'essential', 'is_a', 'obj:landform', 'речная дельта — форма рельефа у устья реки, сложенная наносами и пересечённая рукавами', 'world:geology/210'),
  ('obj:alluvial_plain', 1, 'essential', 'is_a', 'obj:landform', 'аллювиальная равнина — равнина, созданная накоплением речных наносов', 'world:geology/210'),
  ('obj:volcanic_bomb', 1, 'essential', 'is_a', 'obj:rock', 'вулканическая бомба — крупный обломок вязкой лавы, выброшенный при извержении и округлившийся в полёте', 'world:geology/210'),
  ('obj:lapillus', 1, 'essential', 'is_a', 'obj:rock', 'вулканический мелкий обломок — небольшой обломок вулканического материала, выброшенный при извержении', 'world:geology/210'),
  ('obj:geological_compass', 1, 'essential', 'is_a', 'obj:device', 'геологический компас — прибор для измерения ориентировки плоскостей и линий в горных породах', 'world:geology/210'),
  ('obj:seismometer', 1, 'essential', 'is_a', 'obj:device', 'сейсмометр — прибор, регистрирующий колебания земной поверхности', 'world:geology/210'),
  ('obj:geochemical_analysis', 1, 'essential', 'is_a', 'obj:activity', 'геохимический анализ — исследование химического состава горной породы, минерала или природной среды', 'world:geology/210'),
  ('obj:thin_section', 1, 'essential', 'is_a', 'obj:thing', 'петрографический шлиф — тонкая пластинка горной породы для изучения под микроскопом', 'world:geology/210'),
  ('obj:geological_petrology', 1, 'essential', 'is_a', 'obj:activity', 'петрографическое изучение — исследование состава, строения и происхождения горных пород', 'world:geology/210'),
  ('obj:rock_cycle', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'геологический цикл — совокупность превращений горных пород при их образовании, разрушении и преобразовании', 'world:geology/210'),
  ('obj:plate_boundary_fault', 1, 'essential', 'is_a', 'obj:thing', 'тектонический разлом — трещина или зона трещин, вдоль которой блоки земной коры смещаются', 'world:geology/210');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stratigraphic_column', 2, 'fact', 'fact', '', 'Стратиграфическая колонка помогает сопоставлять последовательности слоёв в разных местах.', 'world:geology/210'),
  ('obj:ocean_trench', 2, 'fact', 'fact', '', 'Океанические желоба относятся к самым глубоким формам рельефа Земли.', 'world:geology/210'),
  ('obj:fumarole', 2, 'fact', 'fact', '', 'Состав и температура фумарольных газов зависят от вулканической активности.', 'world:geology/210'),
  ('obj:seismometer', 2, 'fact', 'fact', '', 'Сейсмометры регистрируют колебания, вызванные землетрясениями и другими источниками.', 'world:geology/210'),
  ('obj:geochemical_analysis', 2, 'fact', 'fact', '', 'Геохимический анализ помогает выявлять распределение химических элементов в породах.', 'world:geology/210'),
  ('obj:rock_cycle', 2, 'fact', 'fact', '', 'Одна и та же горная порода может переходить в другой тип под действием природных процессов.', 'world:geology/210');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:stratigraphic_column', 'world:geology/210'),
  ('dom:science.geology', 'obj:unconformity', 'world:geology/210'),
  ('dom:science.geology', 'obj:ocean_trench', 'world:geology/210'),
  ('dom:science.geology', 'obj:geothermal_field', 'world:geology/210'),
  ('dom:science.geology', 'obj:fumarole', 'world:geology/210'),
  ('dom:science.geology', 'obj:sinkhole', 'world:geology/210'),
  ('dom:science.geology', 'obj:canyon', 'world:geology/210'),
  ('dom:science.geology', 'obj:delta_landform', 'world:geology/210'),
  ('dom:science.geology', 'obj:alluvial_plain', 'world:geology/210'),
  ('dom:science.geology', 'obj:volcanic_bomb', 'world:geology/210'),
  ('dom:science.geology', 'obj:lapillus', 'world:geology/210'),
  ('dom:science.geology', 'obj:geological_compass', 'world:geology/210'),
  ('dom:science.geology', 'obj:seismometer', 'world:geology/210'),
  ('dom:science.geology', 'obj:geochemical_analysis', 'world:geology/210'),
  ('dom:science.geology', 'obj:thin_section', 'world:geology/210'),
  ('dom:science.geology', 'obj:geological_petrology', 'world:geology/210'),
  ('dom:science.geology', 'obj:rock_cycle', 'world:geology/210'),
  ('dom:science.geology', 'obj:plate_boundary_fault', 'world:geology/210');
