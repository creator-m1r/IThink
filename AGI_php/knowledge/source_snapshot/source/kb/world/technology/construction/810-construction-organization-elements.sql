-- Строительство, задача lw-construction-43: организация работ и элементы строительной площадки.
-- Метка строк — source = 'world:construction/810'.
-- Источники: СП 48.13330.2019, СП 70.13330.2012, СП 20.13330.2016 и учебные материалы по технологии строительства.

DELETE FROM rita_concept WHERE source = 'world:construction/810';
DELETE FROM rita_relation WHERE source = 'world:construction/810';
DELETE FROM rita_essence WHERE source = 'world:construction/810';
DELETE FROM rita_domain_member WHERE source = 'world:construction/810';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:construction_810_work_front', 'object', 'фронт', 'рабочий', '', 'm', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_execution_documentation', 'object', 'документация', 'исполнительный', '', 'f', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_author_supervision', 'object', 'надзор', 'авторский', '', 'm', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_temporary_road', 'object', 'дорога', 'временный', '', 'f', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_temporary_fence', 'object', 'ограждение', 'временный', '', 'n', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_crane_runway', 'object', 'путь', 'крановый', '', 'm', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_fire_cutoff', 'object', 'отсечка', 'противопожарный', '', 'f', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_waterstop', 'object', 'шпонка', 'гидроизоляционный', '', 'f', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_curing_compound', 'object', 'состав', 'уходовый бетонный', '', 'm', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_dewatering', 'object', 'водопонижение', '', '', 'n', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_layout_axis', 'object', 'ось', 'разбивочный', '', 'f', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_planning_elevation', 'object', 'отметка', 'планировочный', '', 'f', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_pile_load_test', 'object', 'испытание', 'свайный', '', 'n', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_safety_harness', 'object', 'привязь', 'страховочный', '', 'f', 'kb', 'world:construction/810', 'kb', NULL),
  ('obj:construction_810_temporary_support', 'object', 'опора', 'временный', '', 'f', 'kb', 'world:construction/810', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_810_work_front', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_execution_documentation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_author_supervision', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_temporary_road', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_temporary_fence', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_crane_runway', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_fire_cutoff', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_waterstop', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_curing_compound', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_dewatering', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_layout_axis', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_planning_elevation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_pile_load_test', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_safety_harness', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:construction/810', 'kb'),
  ('obj:construction_810_temporary_support', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/810', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_810_work_front', 1, 'essential', 'is_a', 'obj:notion', 'Рабочий фронт — часть строительного объекта, доступная бригаде для выполнения работ.', 'world:construction/810'),
  ('obj:construction_810_execution_documentation', 1, 'essential', 'is_a', 'obj:notion', 'Исполнительная документация — совокупность документов о фактическом выполнении строительных работ.', 'world:construction/810'),
  ('obj:construction_810_author_supervision', 1, 'essential', 'is_a', 'obj:activity', 'Авторский надзор — деятельность по проверке соответствия строительства проектным решениям.', 'world:construction/810'),
  ('obj:construction_810_temporary_road', 1, 'essential', 'is_a', 'obj:building_part', 'Временная дорога — строительный элемент площадки для движения транспорта на период работ.', 'world:construction/810'),
  ('obj:construction_810_temporary_fence', 1, 'essential', 'is_a', 'obj:building_part', 'Временное ограждение — строительный элемент, отделяющий площадку или опасную зону на период работ.', 'world:construction/810'),
  ('obj:construction_810_crane_runway', 1, 'essential', 'is_a', 'obj:building_part', 'Крановый путь — строительный элемент из рельсов и основания для перемещения башенного крана.', 'world:construction/810'),
  ('obj:construction_810_fire_cutoff', 1, 'essential', 'is_a', 'obj:building_part', 'Противопожарная отсечка — строительный элемент, ограничивающий распространение огня и дыма.', 'world:construction/810'),
  ('obj:construction_810_waterstop', 1, 'essential', 'is_a', 'obj:building_part', 'Гидроизоляционная шпонка — строительный элемент в шве, препятствующий проходу воды через бетонную конструкцию.', 'world:construction/810'),
  ('obj:construction_810_curing_compound', 1, 'essential', 'is_a', 'obj:material', 'Бетонный уходовый состав — материал, образующий защитный слой для сохранения влаги в свежеуложенном бетоне.', 'world:construction/810'),
  ('obj:construction_810_dewatering', 1, 'essential', 'is_a', 'obj:activity', 'Водопонижение — строительная деятельность по снижению уровня грунтовых вод на участке.', 'world:construction/810'),
  ('obj:construction_810_layout_axis', 1, 'essential', 'is_a', 'obj:notion', 'Разбивочная ось — условная линия, задающая положение строительного элемента на площадке.', 'world:construction/810'),
  ('obj:construction_810_planning_elevation', 1, 'essential', 'is_a', 'obj:notion', 'Планировочная отметка — заданная высота поверхности или точки после планировки территории.', 'world:construction/810'),
  ('obj:construction_810_pile_load_test', 1, 'essential', 'is_a', 'obj:activity', 'Свайное испытание — строительная деятельность по определению поведения сваи под нагрузкой.', 'world:construction/810'),
  ('obj:construction_810_safety_harness', 1, 'essential', 'is_a', 'obj:tool', 'Страховочная привязь — средство индивидуальной защиты для удержания работника при падении с высоты.', 'world:construction/810'),
  ('obj:construction_810_temporary_support', 1, 'essential', 'is_a', 'obj:building_part', 'Временная опора — строительный элемент, воспринимающий нагрузку до устройства постоянной конструкции.', 'world:construction/810');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_810_work_front', 2, 'fact', 'fact', '', 'Рабочий фронт определяет объём и место работы бригады.', 'world:construction/810'),
  ('obj:construction_810_work_front', 3, 'fact', 'fact', '', 'Рабочий фронт расширяют по мере готовности соседних участков.', 'world:construction/810'),
  ('obj:construction_810_execution_documentation', 2, 'fact', 'fact', '', 'Исполнительная документация подтверждает фактическое положение и качество выполненных работ.', 'world:construction/810'),
  ('obj:construction_810_execution_documentation', 3, 'fact', 'fact', '', 'К исполнительной документации относят акты освидетельствования скрытых работ.', 'world:construction/810'),
  ('obj:construction_810_author_supervision', 2, 'fact', 'fact', '', 'Авторский надзор не заменяет строительный контроль подрядчика.', 'world:construction/810'),
  ('obj:construction_810_author_supervision', 3, 'fact', 'fact', '', 'Результаты авторского надзора фиксируют в журнале.', 'world:construction/810'),
  ('obj:construction_810_temporary_road', 2, 'fact', 'fact', '', 'Временную дорогу устраивают с учётом нагрузки от строительного транспорта.', 'world:construction/810'),
  ('obj:construction_810_temporary_road', 3, 'fact', 'fact', '', 'После окончания работ временную дорогу разбирают или используют в благоустройстве.', 'world:construction/810'),
  ('obj:construction_810_temporary_fence', 2, 'fact', 'fact', '', 'Временное ограждение ограничивает доступ посторонних на строительную площадку.', 'world:construction/810'),
  ('obj:construction_810_temporary_fence', 3, 'fact', 'fact', '', 'На временном ограждении размещают предупреждающие знаки.', 'world:construction/810'),
  ('obj:construction_810_crane_runway', 2, 'fact', 'fact', '', 'Крановый путь передаёт нагрузку от колёс крана на основание.', 'world:construction/810'),
  ('obj:construction_810_crane_runway', 3, 'fact', 'fact', '', 'Перед работой проверяют прямолинейность и состояние кранового пути.', 'world:construction/810'),
  ('obj:construction_810_fire_cutoff', 2, 'fact', 'fact', '', 'Противопожарная отсечка разделяет полости или участки ограждающей конструкции.', 'world:construction/810'),
  ('obj:construction_810_fire_cutoff', 3, 'fact', 'fact', '', 'Противопожарную отсечку выполняют из материала с требуемой огнестойкостью.', 'world:construction/810'),
  ('obj:construction_810_waterstop', 2, 'fact', 'fact', '', 'Гидроизоляционную шпонку устанавливают по линии рабочего или деформационного шва.', 'world:construction/810'),
  ('obj:construction_810_waterstop', 3, 'fact', 'fact', '', 'Гидроизоляционная шпонка должна быть непрерывной в пределах шва.', 'world:construction/810'),
  ('obj:construction_810_curing_compound', 2, 'fact', 'fact', '', 'Уходовый состав уменьшает испарение воды с поверхности бетона.', 'world:construction/810'),
  ('obj:construction_810_curing_compound', 3, 'fact', 'fact', '', 'Уходовый состав наносят после отделки поверхности бетона.', 'world:construction/810'),
  ('obj:construction_810_dewatering', 2, 'fact', 'fact', '', 'Водопонижение облегчает выполнение земляных работ ниже уровня грунтовых вод.', 'world:construction/810'),
  ('obj:construction_810_dewatering', 3, 'fact', 'fact', '', 'Схему водопонижения выбирают с учётом водопроницаемости грунта.', 'world:construction/810'),
  ('obj:construction_810_layout_axis', 2, 'fact', 'fact', '', 'Разбивочные оси переносят с геодезической основы на строительную площадку.', 'world:construction/810'),
  ('obj:construction_810_layout_axis', 3, 'fact', 'fact', '', 'Положение осей контролируют до начала монтажа конструкций.', 'world:construction/810'),
  ('obj:construction_810_planning_elevation', 2, 'fact', 'fact', '', 'Планировочную отметку сравнивают с фактической отметкой поверхности.', 'world:construction/810'),
  ('obj:construction_810_planning_elevation', 3, 'fact', 'fact', '', 'Планировочные отметки определяют объёмы выемки и насыпи грунта.', 'world:construction/810'),
  ('obj:construction_810_pile_load_test', 2, 'fact', 'fact', '', 'Свайное испытание позволяет оценить несущую способность сваи.', 'world:construction/810'),
  ('obj:construction_810_pile_load_test', 3, 'fact', 'fact', '', 'При свайном испытании измеряют нагрузку и перемещение сваи.', 'world:construction/810'),
  ('obj:construction_810_safety_harness', 2, 'fact', 'fact', '', 'Страховочную привязь соединяют с анкерной точкой или страховочной системой.', 'world:construction/810'),
  ('obj:construction_810_safety_harness', 3, 'fact', 'fact', '', 'Страховочную привязь проверяют перед использованием.', 'world:construction/810'),
  ('obj:construction_810_temporary_support', 2, 'fact', 'fact', '', 'Временную опору устанавливают до удаления постоянной опоры или элемента.', 'world:construction/810'),
  ('obj:construction_810_temporary_support', 3, 'fact', 'fact', '', 'Временную опору удаляют после передачи нагрузки на постоянную конструкцию.', 'world:construction/810');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_810_work_front', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_execution_documentation', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_author_supervision', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_temporary_road', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_temporary_fence', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_crane_runway', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_fire_cutoff', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_waterstop', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_curing_compound', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_dewatering', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_layout_axis', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_planning_elevation', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_pile_load_test', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_safety_harness', 'world:construction/810'),
  ('dom:technology.construction', 'obj:construction_810_temporary_support', 'world:construction/810');
