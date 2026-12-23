-- Строительство, задача lw-construction-37: дополнительные понятия и связи.
-- Метка строк — source = 'world:construction/750'.

DELETE FROM rita_concept WHERE source = 'world:construction/750';
DELETE FROM rita_relation WHERE source = 'world:construction/750';
DELETE FROM rita_essence WHERE source = 'world:construction/750';
DELETE FROM rita_domain_member WHERE source = 'world:construction/750';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:construction_riser', 'object', 'ступень', 'лестничный вертикальный', '', 'f', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_joist', 'object', 'балка', 'напольный', '', 'f', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_glazing', 'object', 'остекление', '', '', 'n', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_air_barrier', 'object', 'защита', 'воздушный', '', 'f', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_prefabrication', 'object', 'сборность', '', '', 'f', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_soil_concrete', 'object', 'грунтобетон', '', '', 'm', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_fire_resistance', 'object', 'огнестойкость', '', '', 'f', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_seismic_resistance', 'object', 'сейсмостойкость', '', '', 'f', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_sound_absorption', 'object', 'звукопоглощение', '', '', 'n', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_technical_supervision', 'object', 'технадзор', '', '', 'm', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_site_general_plan', 'object', 'план', 'площадочный строительный', '', 'm', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_anchoring', 'object', 'закрепление', 'анкерный', '', 'n', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_concrete_pumping', 'object', 'подача', 'бетонный', '', 'f', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_crack_resistance', 'object', 'стойкость', 'трещиностойкий', '', 'f', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_frost_resistance', 'object', 'морозостойкость', '', '', 'f', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_glass_unit', 'object', 'стеклопакет', '', '', 'm', 'kb', 'world:construction/750', 'kb', NULL),
  ('obj:construction_drainage_tray', 'object', 'лоток', 'водоотводный', '', 'm', 'kb', 'world:construction/750', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_riser', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_joist', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_glazing', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_air_barrier', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_prefabrication', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_soil_concrete', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_fire_resistance', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_seismic_resistance', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_sound_absorption', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_technical_supervision', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_site_general_plan', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_anchoring', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_concrete_pumping', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_crack_resistance', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_frost_resistance', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_glass_unit', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_drainage_tray', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_riser', 'part_of', 'obj:stairwell', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_joist', 'part_of', 'obj:frame', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_glass_unit', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:construction/750', 'kb'),
  ('obj:construction_drainage_tray', 'part_of', 'obj:drainage_system', NULL, 1, 'kb', 'world:construction/750', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_riser', 1, 'essential', 'is_a', 'obj:building_part', 'Подступенок — строительный элемент лестницы, закрывающий вертикальный промежуток между ступенями.', 'world:construction/750'),
  ('obj:construction_joist', 1, 'essential', 'is_a', 'obj:building_part', 'Лага — строительный элемент, поддерживающий пол и передающий его нагрузку на опоры.', 'world:construction/750'),
  ('obj:construction_glazing', 1, 'essential', 'is_a', 'obj:building_part', 'Остекление — строительный элемент, заполняющий проём светопрозрачным материалом.', 'world:construction/750'),
  ('obj:construction_air_barrier', 1, 'essential', 'is_a', 'obj:building_part', 'Воздухозащита — строительный элемент, ограничивающий движение воздуха через ограждающую конструкцию.', 'world:construction/750'),
  ('obj:construction_prefabrication', 1, 'essential', 'is_a', 'obj:activity', 'Сборность — строительная деятельность, при которой элементы изготовляют заранее и монтируют на месте.', 'world:construction/750'),
  ('obj:construction_soil_concrete', 1, 'essential', 'is_a', 'obj:material', 'Грунтобетон — строительный материал из грунта, связующего и воды, уплотнённый до заданных свойств.', 'world:construction/750'),
  ('obj:construction_fire_resistance', 1, 'essential', 'is_a', 'obj:notion', 'Огнестойкость — свойство строительной конструкции сохранять несущую способность и ограничивать распространение огня заданное время.', 'world:construction/750'),
  ('obj:construction_seismic_resistance', 1, 'essential', 'is_a', 'obj:notion', 'Сейсмостойкость — свойство здания сохранять требуемую работоспособность при сейсмическом воздействии.', 'world:construction/750'),
  ('obj:construction_sound_absorption', 1, 'essential', 'is_a', 'obj:notion', 'Звукопоглощение — свойство материала или поверхности уменьшать отражённую звуковую энергию.', 'world:construction/750'),
  ('obj:construction_technical_supervision', 1, 'essential', 'is_a', 'obj:activity', 'Технадзор — строительная деятельность по проверке соответствия работ проекту и установленным требованиям.', 'world:construction/750'),
  ('obj:construction_site_general_plan', 1, 'essential', 'is_a', 'obj:notion', 'Стройгенплан — строительная схема размещения временных зданий, дорог, складов и инженерных сетей на площадке.', 'world:construction/750'),
  ('obj:construction_anchoring', 1, 'essential', 'is_a', 'obj:activity', 'Анкеровка — строительная деятельность по закреплению элемента в основании или другой конструкции анкерами.', 'world:construction/750'),
  ('obj:construction_concrete_pumping', 1, 'essential', 'is_a', 'obj:activity', 'Бетоноподача — строительная деятельность по перемещению бетонной смеси к месту укладки.', 'world:construction/750'),
  ('obj:construction_crack_resistance', 1, 'essential', 'is_a', 'obj:notion', 'Трещиностойкость — свойство строительной конструкции ограничивать образование и раскрытие трещин.', 'world:construction/750'),
  ('obj:construction_frost_resistance', 1, 'essential', 'is_a', 'obj:notion', 'Морозостойкость — свойство строительного материала сохранять характеристики после повторных замораживаний и оттаиваний.', 'world:construction/750'),
  ('obj:construction_glass_unit', 1, 'essential', 'is_a', 'obj:building_part', 'Стеклопакет — строительный элемент из двух или более стёкол, разделённых герметичной прослойкой.', 'world:construction/750'),
  ('obj:construction_drainage_tray', 1, 'essential', 'is_a', 'obj:building_part', 'Водоотводный лоток — строительный элемент, собирающий и направляющий поверхностную воду в водоотвод.', 'world:construction/750');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_riser', 2, 'fact', 'fact', '', 'Подступенок уменьшает открытый просвет между соседними ступенями.', 'world:construction/750'),
  ('obj:construction_joist', 2, 'fact', 'fact', '', 'Лаги устанавливают с шагом, выбранным по нагрузке и жёсткости пола.', 'world:construction/750'),
  ('obj:construction_glazing', 2, 'fact', 'fact', '', 'Остекление пропускает дневной свет через оконный или фасадный проём.', 'world:construction/750'),
  ('obj:construction_air_barrier', 2, 'fact', 'fact', '', 'Воздухозащиту размещают со стороны ограждения, подверженной ветровому давлению.', 'world:construction/750'),
  ('obj:construction_prefabrication', 2, 'fact', 'fact', '', 'Сборность сокращает объём операций на строительной площадке.', 'world:construction/750'),
  ('obj:construction_soil_concrete', 2, 'fact', 'fact', '', 'Грунтобетон применяют для укрепления оснований и устройства слоёв дорожных конструкций.', 'world:construction/750'),
  ('obj:construction_fire_resistance', 2, 'fact', 'fact', '', 'Огнестойкость оценивают по времени достижения предельного состояния конструкции.', 'world:construction/750'),
  ('obj:construction_seismic_resistance', 2, 'fact', 'fact', '', 'Сейсмостойкость повышают связностью элементов и правильным распределением жёсткости здания.', 'world:construction/750'),
  ('obj:construction_sound_absorption', 2, 'fact', 'fact', '', 'Звукопоглощение обычно повышают пористые и волокнистые материалы.', 'world:construction/750'),
  ('obj:construction_technical_supervision', 2, 'fact', 'fact', '', 'Технадзор проверяет качество скрытых работ до их закрытия последующими слоями.', 'world:construction/750'),
  ('obj:construction_site_general_plan', 2, 'fact', 'fact', '', 'Стройгенплан учитывает безопасные проходы и движение строительной техники.', 'world:construction/750'),
  ('obj:construction_anchoring', 2, 'fact', 'fact', '', 'Анкеровка передаёт усилия от закреплённого элемента в основание.', 'world:construction/750'),
  ('obj:construction_concrete_pumping', 2, 'fact', 'fact', '', 'Бетоноподача насосом позволяет укладывать смесь на расстоянии от места разгрузки.', 'world:construction/750'),
  ('obj:construction_crack_resistance', 2, 'fact', 'fact', '', 'Трещиностойкость зависит от армирования, усадки и условий эксплуатации конструкции.', 'world:construction/750'),
  ('obj:construction_frost_resistance', 2, 'fact', 'fact', '', 'Морозостойкость важна для материала, который насыщается водой и подвергается замораживанию.', 'world:construction/750'),
  ('obj:construction_glass_unit', 2, 'fact', 'fact', '', 'Герметичная прослойка стеклопакета уменьшает теплопередачу через остекление.', 'world:construction/750'),
  ('obj:construction_drainage_tray', 2, 'fact', 'fact', '', 'Водоотводный лоток устанавливают с уклоном к месту выпуска воды.', 'world:construction/750');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_riser', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_joist', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_glazing', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_air_barrier', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_prefabrication', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_soil_concrete', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_fire_resistance', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_seismic_resistance', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_sound_absorption', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_technical_supervision', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_site_general_plan', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_anchoring', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_concrete_pumping', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_crack_resistance', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_frost_resistance', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_glass_unit', 'world:construction/750'),
  ('dom:technology.construction', 'obj:construction_drainage_tray', 'world:construction/750');
