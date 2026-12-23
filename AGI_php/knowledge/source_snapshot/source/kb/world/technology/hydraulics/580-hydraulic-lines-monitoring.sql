-- Гидравлика, задача 580: линии, обслуживание и контроль рабочей жидкости.
-- Метка строк — source = 'world:hydraulics/580'.

DELETE FROM rita_concept WHERE source = 'world:hydraulics/580';
DELETE FROM rita_relation WHERE source = 'world:hydraulics/580';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/580';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/580';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hydraulic_return_line', 'object', 'линия', 'возвратный гидравлический', '', 'f', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_pressure_line', 'object', 'линия', 'напорный гидравлический', '', 'f', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_filler_breather', 'object', 'сапун', 'гидравлический заливной', '', 'm', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_reservoir_baffle', 'object', 'перегородка', 'гидравлическая баковая', '', 'f', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_reservoir_sight_glass', 'object', 'указатель', 'гидравлический уровня', 'жидкость:gen_sg', 'm', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_particle_counter', 'object', 'счётчик', 'гидравлический частиц', '', 'm', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_filter_indicator', 'object', 'индикатор', 'гидравлический засорения', '', 'm', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_fluid_sampling', 'object', 'отбор', 'гидравлический пробы', 'жидкость:gen_sg', 'm', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_cylinder_rod', 'object', 'шток', 'гидравлический цилиндра', '', 'm', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_cylinder_piston_ring', 'object', 'кольцо', 'гидравлическое поршневое', '', 'n', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_valve_spool_position_sensor', 'object', 'датчик', 'гидравлический положения золотника', '', 'm', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_pump_suction_port', 'object', 'порт', 'гидравлический всасывающий насоса', '', 'm', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_motor_drain_line', 'object', 'линия', 'дренажный гидромотора', '', 'f', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_fluid_air_release', 'object', 'выделение', 'гидравлическое воздуха', '', 'n', 'kb', 'world:hydraulics/580', 'kb', NULL),
  ('obj:hydraulic_hose_burst_guard', 'object', 'защита', 'гидравлическая разрыва рукава', '', 'f', 'kb', 'world:hydraulics/580', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_return_line', 'is_a', 'obj:hydraulic_line', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_pressure_line', 'is_a', 'obj:hydraulic_line', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_filler_breather', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_reservoir_baffle', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_reservoir_sight_glass', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_particle_counter', 'is_a', 'obj:sensor', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_filter_indicator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_fluid_sampling', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_cylinder_rod', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_cylinder_piston_ring', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_valve_spool_position_sensor', 'is_a', 'obj:sensor', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_pump_suction_port', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_motor_drain_line', 'is_a', 'obj:hydraulic_line', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_fluid_air_release', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_hose_burst_guard', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_return_line', 'part_of', 'obj:hydraulic_system', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_pressure_line', 'part_of', 'obj:hydraulic_system', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_filler_breather', 'part_of', 'obj:hydraulic_reservoir', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_reservoir_baffle', 'part_of', 'obj:hydraulic_reservoir', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_reservoir_sight_glass', 'part_of', 'obj:hydraulic_reservoir', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_particle_counter', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_filter_indicator', 'part_of', 'obj:hydraulic_filter', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_fluid_sampling', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_cylinder_rod', 'part_of', 'obj:hydraulic_cylinder', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_cylinder_piston_ring', 'part_of', 'obj:hydraulic_cylinder', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_valve_spool_position_sensor', 'part_of', 'obj:hydraulic_distributor', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_pump_suction_port', 'part_of', 'obj:hydraulic_pump', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_motor_drain_line', 'part_of', 'obj:hydraulic_motor', NULL, 2, 'kb', 'world:hydraulics/580', 'kb'),
  ('obj:hydraulic_hose_burst_guard', 'part_of', 'obj:high_pressure_hose', NULL, 2, 'kb', 'world:hydraulics/580', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_return_line', 1, 'essential', 'is_a', 'obj:hydraulic_line', 'Возвратная гидравлическая линия — гидролиния, по которой рабочая жидкость возвращается от исполнительных устройств в бак.', 'world:hydraulics/580'),
  ('obj:hydraulic_pressure_line', 1, 'essential', 'is_a', 'obj:hydraulic_line', 'Напорная гидравлическая линия — гидролиния, по которой насос подаёт рабочую жидкость к потребителю под давлением.', 'world:hydraulics/580'),
  ('obj:hydraulic_filler_breather', 1, 'essential', 'is_a', 'obj:device', 'Гидравлический заливной сапун — устройство бака, которое пропускает воздух и задерживает пыль при изменении уровня жидкости.', 'world:hydraulics/580'),
  ('obj:hydraulic_reservoir_baffle', 1, 'essential', 'is_a', 'obj:part', 'Гидравлическая баковая перегородка — деталь резервуара, которая отделяет зоны возврата и всасывания жидкости.', 'world:hydraulics/580'),
  ('obj:hydraulic_reservoir_sight_glass', 1, 'essential', 'is_a', 'obj:device', 'Гидравлический уровня указатель жидкости — устройство резервуара, через которое наблюдают уровень рабочей жидкости.', 'world:hydraulics/580'),
  ('obj:hydraulic_particle_counter', 1, 'essential', 'is_a', 'obj:sensor', 'Гидравлический частиц счётчик — датчик, который определяет количество частиц загрязнения в рабочей жидкости.', 'world:hydraulics/580'),
  ('obj:hydraulic_filter_indicator', 1, 'essential', 'is_a', 'obj:device', 'Гидравлический засорения индикатор — устройство, которое показывает увеличение сопротивления фильтра.', 'world:hydraulics/580'),
  ('obj:hydraulic_fluid_sampling', 1, 'essential', 'is_a', 'obj:notion', 'Гидравлический пробы отбор жидкости — операция получения части рабочей жидкости для анализа её состояния.', 'world:hydraulics/580'),
  ('obj:hydraulic_cylinder_rod', 1, 'essential', 'is_a', 'obj:part', 'Гидравлический цилиндра шток — деталь, которая передаёт усилие поршня наружу и создаёт поступательное движение.', 'world:hydraulics/580'),
  ('obj:hydraulic_cylinder_piston_ring', 1, 'essential', 'is_a', 'obj:part', 'Гидравлическое поршневое кольцо — деталь поршня, которая уплотняет зазор между поршнем и гильзой.', 'world:hydraulics/580'),
  ('obj:hydraulic_valve_spool_position_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'Гидравлический положения золотника датчик — датчик, который измеряет положение золотника распределителя.', 'world:hydraulics/580'),
  ('obj:hydraulic_pump_suction_port', 1, 'essential', 'is_a', 'obj:part', 'Гидравлический всасывающий насоса порт — деталь насоса, через которую рабочая жидкость входит в его рабочую полость.', 'world:hydraulics/580'),
  ('obj:hydraulic_motor_drain_line', 1, 'essential', 'is_a', 'obj:hydraulic_line', 'Дренажная гидромотора линия — гидролиния, которая отводит внутреннюю утечку гидромотора в бак.', 'world:hydraulics/580'),
  ('obj:hydraulic_fluid_air_release', 1, 'essential', 'is_a', 'obj:phenomenon', 'Гидравлическое воздуха выделение — явление выхода растворённого или захваченного воздуха из рабочей жидкости.', 'world:hydraulics/580'),
  ('obj:hydraulic_hose_burst_guard', 1, 'essential', 'is_a', 'obj:part', 'Гидравлическая разрыва рукава защита — деталь, которая ограничивает опасное движение рукава при его разрушении.', 'world:hydraulics/580');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_return_line', 2, 'fact', 'fact', '', 'Возвратная линия обычно соединяет исполнительный контур с баком.', 'world:hydraulics/580'),
  ('obj:hydraulic_pressure_line', 2, 'fact', 'fact', '', 'Напорная линия испытывает давление, создаваемое насосом.', 'world:hydraulics/580'),
  ('obj:hydraulic_filler_breather', 2, 'fact', 'fact', '', 'Сапун уменьшает попадание пыли в бак.', 'world:hydraulics/580'),
  ('obj:hydraulic_reservoir_baffle', 2, 'fact', 'fact', '', 'Перегородка увеличивает путь жидкости между возвратом и всасыванием.', 'world:hydraulics/580'),
  ('obj:hydraulic_reservoir_sight_glass', 2, 'fact', 'fact', '', 'Уровень жидкости проверяют по отметкам указателя.', 'world:hydraulics/580'),
  ('obj:hydraulic_particle_counter', 2, 'fact', 'fact', '', 'Счётчик частиц помогает оценивать чистоту рабочей жидкости.', 'world:hydraulics/580'),
  ('obj:hydraulic_filter_indicator', 2, 'fact', 'fact', '', 'Индикатор засорения срабатывает при росте перепада давления на фильтре.', 'world:hydraulics/580'),
  ('obj:hydraulic_fluid_sampling', 2, 'fact', 'fact', '', 'Пробу жидкости берут в чистую ёмкость, чтобы не исказить анализ.', 'world:hydraulics/580'),
  ('obj:hydraulic_cylinder_rod', 2, 'fact', 'fact', '', 'Шток передаёт силу поршня на внешнюю нагрузку.', 'world:hydraulics/580'),
  ('obj:hydraulic_cylinder_piston_ring', 2, 'fact', 'fact', '', 'Поршневое кольцо уменьшает перетекание жидкости между полостями цилиндра.', 'world:hydraulics/580'),
  ('obj:hydraulic_valve_spool_position_sensor', 2, 'fact', 'fact', '', 'Датчик положения золотника передаёт системе управления информацию о перемещении золотника.', 'world:hydraulics/580'),
  ('obj:hydraulic_pump_suction_port', 2, 'fact', 'fact', '', 'Сопротивление во всасывающем порте влияет на давление на входе насоса.', 'world:hydraulics/580'),
  ('obj:hydraulic_motor_drain_line', 2, 'fact', 'fact', '', 'Дренажная линия ограничивает рост давления во внутренней полости гидромотора.', 'world:hydraulics/580'),
  ('obj:hydraulic_fluid_air_release', 2, 'fact', 'fact', '', 'Выделение воздуха может ухудшать плавность работы гидропривода.', 'world:hydraulics/580'),
  ('obj:hydraulic_hose_burst_guard', 2, 'fact', 'fact', '', 'Защита от разрыва рукава снижает риск удара струёй жидкости.', 'world:hydraulics/580');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_return_line', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_line', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filler_breather', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_reservoir_baffle', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_reservoir_sight_glass', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_particle_counter', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter_indicator', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_sampling', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_rod', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_piston_ring', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_valve_spool_position_sensor', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_suction_port', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor_drain_line', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_air_release', 'world:hydraulics/580'),
  ('dom:technology.hydraulics', 'obj:hydraulic_hose_burst_guard', 'world:hydraulics/580');
