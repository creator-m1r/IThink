-- Строительство, задача lw-construction-13: дополнительные материалы, элементы и операции.
-- Источники: СП 22.13330.2016, СП 24.13330.2021, СП 63.13330.2018 и строительные энциклопедии.

DELETE FROM rita_concept WHERE source = 'world:construction/510';
DELETE FROM rita_relation WHERE source = 'world:construction/510';
DELETE FROM rita_essence WHERE source = 'world:construction/510';
DELETE FROM rita_domain_member WHERE source = 'world:construction/510';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:construction_reinforcement_mesh', 'object', 'сетка', 'арматурный', '', 'f', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_vapor_barrier', 'object', 'пароизоляция', '', '', 'f', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_cantilever', 'object', 'консоль', '', '', 'f', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_sheet_pile', 'object', 'шпунт', '', '', 'm', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_wellpoint', 'object', 'иглофильтр', '', '', 'm', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_soil_anchor', 'object', 'анкер', 'грунтовый', '', 'm', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_rebar_spacer', 'object', 'фиксатор', 'арматурный', '', 'm', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_concrete_admixture', 'object', 'добавка', 'бетонный', '', 'f', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_bitumen', 'object', 'битум', '', '', 'm', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_survey_benchmark', 'object', 'репер', 'геодезический', '', 'm', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_shotcrete', 'object', 'бетон', 'набрызг', '', 'm', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_micropile', 'object', 'свая', 'микро', '', 'f', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_caisson', 'object', 'кессон', 'строительный', '', 'm', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_diaphragm_wall', 'object', 'диафрагма', 'грунтовый', '', 'f', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_geogrid', 'object', 'сетка', 'гео', '', 'f', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_sand_cushion', 'object', 'подушка', 'песчаный', '', 'f', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_grouting', 'object', 'цементация', 'грунтовый', '', 'f', 'kb', 'world:construction/510', 'kb', NULL),
  ('obj:construction_rebar_lap', 'object', 'стык', 'арматурный', '', 'm', 'kb', 'world:construction/510', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_reinforcement_mesh', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_reinforcement_mesh', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_vapor_barrier', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_cantilever', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_sheet_pile', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_sheet_pile', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_wellpoint', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_soil_anchor', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_soil_anchor', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_rebar_spacer', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_concrete_admixture', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_bitumen', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_survey_benchmark', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_shotcrete', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_micropile', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_caisson', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_diaphragm_wall', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_geogrid', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_sand_cushion', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_grouting', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/510', 'kb'),
  ('obj:construction_rebar_lap', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/510', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_reinforcement_mesh', 1, 'essential', 'is_a', 'obj:building_part', 'Арматурная сетка — часть железобетонной конструкции из пересекающихся стержней, соединённых в сетчатое полотно.', 'world:construction/510'),
  ('obj:construction_vapor_barrier', 1, 'essential', 'is_a', 'obj:building_part', 'Пароизоляция — строительный слой, ограничивающий перенос водяного пара через ограждение.', 'world:construction/510'),
  ('obj:construction_cantilever', 1, 'essential', 'is_a', 'obj:building_part', 'Консоль — часть конструкции, закреплённая с одной стороны и выступающая за опору.', 'world:construction/510'),
  ('obj:construction_sheet_pile', 1, 'essential', 'is_a', 'obj:building_part', 'Шпунт — строительный элемент с продольным замком для образования сплошной подпорной стенки.', 'world:construction/510'),
  ('obj:construction_wellpoint', 1, 'essential', 'is_a', 'obj:tool', 'Иглофильтр — устройство для понижения уровня грунтовых вод через систему скважин.', 'world:construction/510'),
  ('obj:construction_soil_anchor', 1, 'essential', 'is_a', 'obj:building_part', 'Грунтовый анкер — элемент, закрепляющий конструкцию передачей усилия в грунт.', 'world:construction/510'),
  ('obj:construction_rebar_spacer', 1, 'essential', 'is_a', 'obj:artifact', 'Арматурный фиксатор — деталь, удерживающая арматуру на заданном расстоянии от поверхности бетона.', 'world:construction/510'),
  ('obj:construction_concrete_admixture', 1, 'essential', 'is_a', 'obj:material', 'Бетонная добавка — материал, вводимый в бетонную смесь для изменения её свойств.', 'world:construction/510'),
  ('obj:construction_bitumen', 1, 'essential', 'is_a', 'obj:material', 'Битум — материал из органических связующих, применяемый для гидроизоляции и изготовления вяжущих составов.', 'world:construction/510'),
  ('obj:construction_survey_benchmark', 1, 'essential', 'is_a', 'obj:artifact', 'Геодезический репер — закреплённая точка с известной высотной отметкой.', 'world:construction/510'),
  ('obj:construction_shotcrete', 1, 'essential', 'is_a', 'obj:material', 'Набрызг бетон — бетонная смесь, наносимая на поверхность струёй под давлением.', 'world:construction/510'),
  ('obj:construction_micropile', 1, 'essential', 'is_a', 'obj:building_part', 'Микро свая — тонкая свая малого диаметра, передающая нагрузку на грунт через основание и боковую поверхность.', 'world:construction/510'),
  ('obj:construction_caisson', 1, 'essential', 'is_a', 'obj:building_part', 'Строительный кессон — замкнутая камера или конструкция для работ ниже уровня воды или грунта.', 'world:construction/510'),
  ('obj:construction_diaphragm_wall', 1, 'essential', 'is_a', 'obj:building_part', 'Грунтовая диафрагма — подземная сплошная стена, ограничивающая перемещение грунта и воды.', 'world:construction/510'),
  ('obj:construction_geogrid', 1, 'essential', 'is_a', 'obj:material', 'Гео сетка — сетчатый полимерный материал для армирования и разделения слоёв грунта.', 'world:construction/510'),
  ('obj:construction_sand_cushion', 1, 'essential', 'is_a', 'obj:building_part', 'Песчаная подушка — слой уплотнённого песка под фундаментом или покрытием для выравнивания и распределения нагрузки.', 'world:construction/510'),
  ('obj:construction_grouting', 1, 'essential', 'is_a', 'obj:activity', 'Грунтовая цементация — деятельность по нагнетанию цементного раствора в грунт для его укрепления или уплотнения.', 'world:construction/510'),
  ('obj:construction_rebar_lap', 1, 'essential', 'is_a', 'obj:building_part', 'Арматурный стык — участок соединения концов стержней с перекрытием для передачи усилий между ними.', 'world:construction/510');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_reinforcement_mesh', 2, 'fact', 'fact', '', 'Арматурная сетка распределяет усилия в плите или стене.', 'world:construction/510'),
  ('obj:construction_vapor_barrier', 2, 'fact', 'fact', '', 'Пароизоляция уменьшает увлажнение утеплителя водяным паром.', 'world:construction/510'),
  ('obj:construction_cantilever', 2, 'fact', 'fact', '', 'Консоль передаёт нагрузку на закреплённую опору.', 'world:construction/510'),
  ('obj:construction_sheet_pile', 2, 'fact', 'fact', '', 'Шпунт образует ограждение котлована или набережной.', 'world:construction/510'),
  ('obj:construction_wellpoint', 2, 'fact', 'fact', '', 'Иглофильтр отводит воду из водонасыщенного грунта.', 'world:construction/510'),
  ('obj:construction_soil_anchor', 2, 'fact', 'fact', '', 'Грунтовый анкер удерживает подпорную конструкцию от смещения.', 'world:construction/510'),
  ('obj:construction_rebar_spacer', 2, 'fact', 'fact', '', 'Арматурный фиксатор обеспечивает защитный слой бетона вокруг арматуры.', 'world:construction/510'),
  ('obj:construction_concrete_admixture', 2, 'fact', 'fact', '', 'Бетонная добавка может изменять подвижность или время схватывания смеси.', 'world:construction/510'),
  ('obj:construction_bitumen', 2, 'fact', 'fact', '', 'Битум не пропускает воду после нанесения сплошного слоя.', 'world:construction/510'),
  ('obj:construction_survey_benchmark', 2, 'fact', 'fact', '', 'Геодезический репер используют как исходную точку для нивелирования.', 'world:construction/510'),
  ('obj:construction_shotcrete', 2, 'fact', 'fact', '', 'Набрызгбетон формирует слой на вертикальной или наклонной поверхности.', 'world:construction/510'),
  ('obj:construction_micropile', 2, 'fact', 'fact', '', 'Микросвая применяется для усиления основания при ограниченном доступе.', 'world:construction/510'),
  ('obj:construction_caisson', 2, 'fact', 'fact', '', 'Строительный кессон защищает рабочее пространство от воды и грунта.', 'world:construction/510'),
  ('obj:construction_diaphragm_wall', 2, 'fact', 'fact', '', 'Грунтовая диафрагма может служить постоянной стеной подземной части здания.', 'world:construction/510'),
  ('obj:construction_geogrid', 2, 'fact', 'fact', '', 'Геосетка повышает устойчивость слоя грунта к сдвигу.', 'world:construction/510'),
  ('obj:construction_sand_cushion', 2, 'fact', 'fact', '', 'Песчаная подушка уменьшает неравномерность передачи нагрузки на грунт.', 'world:construction/510'),
  ('obj:construction_grouting', 2, 'fact', 'fact', '', 'Грунтовая цементация заполняет пустоты и трещины раствором.', 'world:construction/510'),
  ('obj:construction_rebar_lap', 2, 'fact', 'fact', '', 'Арматурный стык передаёт усилие через сцепление стержней с бетоном.', 'world:construction/510');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_reinforcement_mesh', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_vapor_barrier', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_cantilever', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_sheet_pile', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_wellpoint', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_soil_anchor', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_rebar_spacer', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_concrete_admixture', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_bitumen', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_survey_benchmark', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_shotcrete', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_micropile', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_caisson', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_diaphragm_wall', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_geogrid', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_sand_cushion', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_grouting', 'world:construction/510'),
  ('dom:technology.construction', 'obj:construction_rebar_lap', 'world:construction/510');
