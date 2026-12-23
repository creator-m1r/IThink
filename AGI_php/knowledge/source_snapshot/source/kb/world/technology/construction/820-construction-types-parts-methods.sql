-- Строительство, задача lw-construction-44: дополнительные виды, части, приборы и методы.
-- Метка строк — source = 'world:construction/820'. Источники: СП 48.13330.2019,
-- СП 70.13330.2012, СП 20.13330.2016 и учебные материалы по строительству.

DELETE FROM rita_concept WHERE source = 'world:construction/820';
DELETE FROM rita_relation WHERE source = 'world:construction/820';
DELETE FROM rita_essence WHERE source = 'world:construction/820';
DELETE FROM rita_domain_member WHERE source = 'world:construction/820';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:construction_820_half_timber', 'object', 'фахверк', '', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_bay_window', 'object', 'эркер', '', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_canopy', 'object', 'козырёк', '', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_rebar_projection', 'object', 'выпуск', 'арматурный', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_embedded_part', 'object', 'деталь', 'закладной', '', 'f', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_anchor_group', 'object', 'группа', 'анкерный', '', 'f', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_roof_purlin', 'object', 'прогон', 'кровельный', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_brace', 'object', 'раскос', 'строительный', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_injection_curtain', 'object', 'завеса', 'инъекционный', '', 'f', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_mortar_pump', 'object', 'насос', 'растворонагнетательный', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_vibrating_plate', 'object', 'плита', 'вибрационный', '', 'f', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_building_thermal_imager', 'object', 'тепловизор', 'строительный', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_blinding_concrete', 'object', 'бетон', 'подготовительный', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_buttress', 'object', 'контрфорс', '', '', 'm', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_waterproof_mastic', 'object', 'мастика', 'гидроизоляционный', '', 'f', 'kb', 'world:construction/820', 'kb', NULL),
  ('obj:construction_820_pile_field', 'object', 'поле', 'свайный', '', 'n', 'kb', 'world:construction/820', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_820_half_timber', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_bay_window', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_canopy', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_rebar_projection', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_embedded_part', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_anchor_group', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_roof_purlin', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_brace', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_injection_curtain', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_mortar_pump', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_vibrating_plate', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_building_thermal_imager', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_blinding_concrete', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_buttress', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_waterproof_mastic', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_pile_field', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_half_timber', 'has_part', 'obj:construction_820_brace', 1, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_roof_purlin', 'part_of', 'obj:roofing', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_mortar_pump', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_vibrating_plate', 'can', 'act:build_houses', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_building_thermal_imager', 'can', 'act:measure', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_injection_curtain', 'can', 'act:process', NULL, 1, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_blinding_concrete', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/820', 'kb'),
  ('obj:construction_820_waterproof_mastic', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/820', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_820_half_timber', 1, 'essential', 'is_a', 'obj:building_part', 'Фахверк — каркасная строительная система с заполнением промежутков между стойками и ригелями.', 'world:construction/820'),
  ('obj:construction_820_bay_window', 1, 'essential', 'is_a', 'obj:building_part', 'Эркер — выступающая часть фасада, увеличивающая пространство помещения и его освещённость.', 'world:construction/820'),
  ('obj:construction_820_canopy', 1, 'essential', 'is_a', 'obj:building_part', 'Козырёк — нависающая конструкция над входом или проёмом, защищающая от осадков.', 'world:construction/820'),
  ('obj:construction_820_rebar_projection', 1, 'essential', 'is_a', 'obj:building_part', 'Арматурный выпуск — выступающий из бетонного элемента участок арматуры для соединения с последующей конструкцией.', 'world:construction/820'),
  ('obj:construction_820_embedded_part', 1, 'essential', 'is_a', 'obj:building_part', 'Закладная деталь — стальная деталь, заранее установленная в конструкции для присоединения другого элемента.', 'world:construction/820'),
  ('obj:construction_820_anchor_group', 1, 'essential', 'is_a', 'obj:building_part', 'Анкерная группа — совокупность анкеров, передающих усилие от закрепляемого элемента основанию.', 'world:construction/820'),
  ('obj:construction_820_roof_purlin', 1, 'essential', 'is_a', 'obj:building_part', 'Кровельный прогон — продольный элемент покрытия, поддерживающий кровельный настил.', 'world:construction/820'),
  ('obj:construction_820_brace', 1, 'essential', 'is_a', 'obj:building_part', 'Строительный раскос — наклонный элемент, воспринимающий продольные или поперечные усилия в каркасе.', 'world:construction/820'),
  ('obj:construction_820_injection_curtain', 1, 'essential', 'is_a', 'obj:activity', 'Инъекционная завеса — способ создания водонепроницаемой зоны нагнетанием состава в массив.', 'world:construction/820'),
  ('obj:construction_820_mortar_pump', 1, 'essential', 'is_a', 'obj:device', 'Растворонагнетательный насос — устройство для подачи строительного раствора по трубопроводу.', 'world:construction/820'),
  ('obj:construction_820_vibrating_plate', 1, 'essential', 'is_a', 'obj:device', 'Вибрационная плита — машина с вибрирующей рабочей плитой для уплотнения грунта или покрытия.', 'world:construction/820'),
  ('obj:construction_820_building_thermal_imager', 1, 'essential', 'is_a', 'obj:device', 'Строительный тепловизор — прибор для измерения распределения инфракрасного излучения на поверхности конструкции.', 'world:construction/820'),
  ('obj:construction_820_blinding_concrete', 1, 'essential', 'is_a', 'obj:material', 'Подготовительный бетон — слой бетона под фундаментом или другой конструкцией, создающий ровное основание.', 'world:construction/820'),
  ('obj:construction_820_buttress', 1, 'essential', 'is_a', 'obj:building_part', 'Контрфорс — выступающая опорная часть стены, повышающая её устойчивость к боковым усилиям.', 'world:construction/820'),
  ('obj:construction_820_waterproof_mastic', 1, 'essential', 'is_a', 'obj:material', 'Гидроизоляционная мастика — вязкий материал для создания водонепроницаемого покрытия строительной поверхности.', 'world:construction/820'),
  ('obj:construction_820_pile_field', 1, 'essential', 'is_a', 'obj:building_part', 'Свайное поле — группа свай, размещённых по плану для передачи нагрузки сооружения грунту.', 'world:construction/820');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_820_half_timber', 2, 'fact', 'fact', '', 'Фахверк передаёт нагрузку через каркас, а заполнение ограждает помещение.', 'world:construction/820'),
  ('obj:construction_820_bay_window', 2, 'fact', 'fact', '', 'Эркер соединяют с несущей конструкцией здания.', 'world:construction/820'),
  ('obj:construction_820_canopy', 2, 'fact', 'fact', '', 'Козырёк отводит дождевую воду от входа или проёма.', 'world:construction/820'),
  ('obj:construction_820_rebar_projection', 2, 'fact', 'fact', '', 'Арматурный выпуск связывает ранее выполненный элемент с новым бетонированием.', 'world:construction/820'),
  ('obj:construction_820_embedded_part', 2, 'fact', 'fact', '', 'Закладную деталь фиксируют до бетонирования окружающего элемента.', 'world:construction/820'),
  ('obj:construction_820_anchor_group', 2, 'fact', 'fact', '', 'Анкерную группу устанавливают по проектному положению и проверяют до передачи нагрузки.', 'world:construction/820'),
  ('obj:construction_820_roof_purlin', 2, 'fact', 'fact', '', 'Кровельный прогон передаёт нагрузку от настила на фермы или балки.', 'world:construction/820'),
  ('obj:construction_820_brace', 2, 'fact', 'fact', '', 'Строительный раскос повышает пространственную жёсткость каркаса.', 'world:construction/820'),
  ('obj:construction_820_injection_curtain', 2, 'fact', 'fact', '', 'Инъекционную завесу применяют для ограничения фильтрации воды через грунт или бетон.', 'world:construction/820'),
  ('obj:construction_820_mortar_pump', 2, 'fact', 'fact', '', 'Растворонагнетательный насос перемещает раствор к месту укладки или инъекции.', 'world:construction/820'),
  ('obj:construction_820_vibrating_plate', 2, 'fact', 'fact', '', 'Вибрационная плита уплотняет материал повторным воздействием колебаний.', 'world:construction/820'),
  ('obj:construction_820_building_thermal_imager', 2, 'fact', 'fact', '', 'Строительный тепловизор выявляет участки поверхности с различающейся температурой.', 'world:construction/820'),
  ('obj:construction_820_blinding_concrete', 2, 'fact', 'fact', '', 'Подготовительный бетон отделяет фундамент от грунта и облегчает устройство арматуры.', 'world:construction/820'),
  ('obj:construction_820_buttress', 2, 'fact', 'fact', '', 'Контрфорс уменьшает изгибающие усилия в поддерживаемой стене.', 'world:construction/820'),
  ('obj:construction_820_waterproof_mastic', 2, 'fact', 'fact', '', 'Гидроизоляционную мастику наносят на подготовленную сухую или влажную поверхность по требованиям материала.', 'world:construction/820'),
  ('obj:construction_820_pile_field', 2, 'fact', 'fact', '', 'Свайное поле рассчитывают с учётом совместной работы свай и ростверка.', 'world:construction/820');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_820_half_timber', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_bay_window', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_canopy', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_rebar_projection', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_embedded_part', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_anchor_group', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_roof_purlin', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_brace', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_injection_curtain', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_mortar_pump', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_vibrating_plate', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_building_thermal_imager', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_blinding_concrete', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_buttress', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_waterproof_mastic', 'world:construction/820'),
  ('dom:technology.construction', 'obj:construction_820_pile_field', 'world:construction/820');
