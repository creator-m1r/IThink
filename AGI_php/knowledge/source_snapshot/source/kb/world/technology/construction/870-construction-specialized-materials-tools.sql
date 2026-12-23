-- Строительство, задача lw-construction-49: специализированные материалы, узлы и оснастка.
-- Метка строк — source = 'world:construction/870'.
-- Источники: СП 70.13330.2012, СП 63.13330.2018, СП 48.13330.2019 и учебные материалы по строительству.

DELETE FROM rita_concept WHERE source = 'world:construction/870';
DELETE FROM rita_relation WHERE source = 'world:construction/870';
DELETE FROM rita_essence WHERE source = 'world:construction/870';
DELETE FROM rita_domain_member WHERE source = 'world:construction/870';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:construction_870_fiber_concrete', 'object', 'бетон', 'фибровый', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_self_compacting_concrete', 'object', 'бетон', 'самоуплотняющийся', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_high_strength_concrete', 'object', 'бетон', 'высокопрочный', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_chemical_anchor', 'object', 'анкер', 'химический', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_injection_packer', 'object', 'пакер', 'инъекционный', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_bentonite_mat', 'object', 'мат', 'бентонитовый', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_thermal_profile', 'object', 'профиль', 'термический', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_drip_edge', 'object', 'капельник', '', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_reinforcement_belt', 'object', 'пояс', 'армированный', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_facade_dowel', 'object', 'дюбель', 'фасадный', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_mounting_jig', 'object', 'кондуктор', 'монтажный', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_lifting_traverse', 'object', 'траверса', 'грузовая', '', 'f', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_concrete_bucket', 'object', 'бадья', 'бетонная', '', 'f', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_formwork_clamp', 'object', 'зажим', 'опалубочный', '', 'm', 'kb', 'world:construction/870', 'kb', NULL),
  ('obj:construction_870_temporary_support', 'object', 'опора', 'временный', '', 'f', 'kb', 'world:construction/870', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_870_fiber_concrete', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_self_compacting_concrete', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_high_strength_concrete', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_chemical_anchor', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_injection_packer', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_bentonite_mat', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_thermal_profile', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_drip_edge', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_reinforcement_belt', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_facade_dowel', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_mounting_jig', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_lifting_traverse', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_concrete_bucket', 'is_a', 'obj:container', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_formwork_clamp', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_temporary_support', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_chemical_anchor', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_injection_packer', 'used_for', 'act:process', NULL, 1, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_mounting_jig', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_lifting_traverse', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/870', 'kb'),
  ('obj:construction_870_concrete_bucket', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/870', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_870_fiber_concrete', 1, 'essential', 'is_a', 'obj:material', 'Фибровый бетон — бетон с равномерно распределёнными волокнами, повышающими трещиностойкость материала.', 'world:construction/870'),
  ('obj:construction_870_self_compacting_concrete', 1, 'essential', 'is_a', 'obj:material', 'Самоуплотняющийся бетон — бетонная смесь, заполняющая форму под действием собственного веса без вибрирования.', 'world:construction/870'),
  ('obj:construction_870_high_strength_concrete', 1, 'essential', 'is_a', 'obj:material', 'Высокопрочный бетон — бетон с повышенной прочностью по сравнению с обычным бетоном.', 'world:construction/870'),
  ('obj:construction_870_chemical_anchor', 1, 'essential', 'is_a', 'obj:artifact', 'Химический анкер — крепёж, передающий усилие основанию через затвердевший связующий состав.', 'world:construction/870'),
  ('obj:construction_870_injection_packer', 1, 'essential', 'is_a', 'obj:tool', 'Инъекционный пакер — устройство для герметичного нагнетания ремонтного состава в трещину или шов.', 'world:construction/870'),
  ('obj:construction_870_bentonite_mat', 1, 'essential', 'is_a', 'obj:material', 'Бентонитовый мат — гидроизоляционный материал с гранулами бентонита между слоями основы.', 'world:construction/870'),
  ('obj:construction_870_thermal_profile', 1, 'essential', 'is_a', 'obj:building_part', 'Термический профиль — строительный профиль, уменьшающий передачу тепла через узел конструкции.', 'world:construction/870'),
  ('obj:construction_870_drip_edge', 1, 'essential', 'is_a', 'obj:building_part', 'Капельник — элемент, отводящий воду от края строительной поверхности и не позволяющий ей стекать по стене.', 'world:construction/870'),
  ('obj:construction_870_reinforcement_belt', 1, 'essential', 'is_a', 'obj:building_part', 'Армированный пояс — непрерывный железобетонный элемент, связывающий стены и распределяющий нагрузку.', 'world:construction/870'),
  ('obj:construction_870_facade_dowel', 1, 'essential', 'is_a', 'obj:artifact', 'Фасадный дюбель — крепёжный элемент для присоединения теплоизоляции или облицовки к основанию.', 'world:construction/870'),
  ('obj:construction_870_mounting_jig', 1, 'essential', 'is_a', 'obj:tool', 'Монтажный кондуктор — приспособление, фиксирующее положение деталей при сборке конструкции.', 'world:construction/870'),
  ('obj:construction_870_lifting_traverse', 1, 'essential', 'is_a', 'obj:tool', 'Грузовая траверса — грузозахватное приспособление, распределяющее усилие подъёма между точками подвеса.', 'world:construction/870'),
  ('obj:construction_870_concrete_bucket', 1, 'essential', 'is_a', 'obj:container', 'Бетонная бадья — контейнер для подъёма и подачи бетонной смеси к месту укладки.', 'world:construction/870'),
  ('obj:construction_870_formwork_clamp', 1, 'essential', 'is_a', 'obj:artifact', 'Опалубочный зажим — крепёжное приспособление, удерживающее элементы опалубки в проектном положении.', 'world:construction/870'),
  ('obj:construction_870_temporary_support', 1, 'essential', 'is_a', 'obj:building_part', 'Временная опора — вспомогательный элемент, воспринимающий нагрузку до завершения работы постоянной конструкции.', 'world:construction/870');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_870_fiber_concrete', 2, 'fact', 'fact', '', 'Фибровый бетон применяют в элементах, где важно ограничить образование трещин.', 'world:construction/870'),
  ('obj:construction_870_fiber_concrete', 3, 'fact', 'fact', '', 'Волокна в фибровом бетоне бывают стальными, полимерными или минеральными.', 'world:construction/870'),
  ('obj:construction_870_self_compacting_concrete', 2, 'fact', 'fact', '', 'Самоуплотняющийся бетон заполняет густо армированные участки без глубинного вибратора.', 'world:construction/870'),
  ('obj:construction_870_self_compacting_concrete', 3, 'fact', 'fact', '', 'Подвижность самоуплотняющегося бетона обеспечивают подбором состава и добавок.', 'world:construction/870'),
  ('obj:construction_870_high_strength_concrete', 2, 'fact', 'fact', '', 'Высокопрочный бетон применяют для элементов, воспринимающих большие нагрузки.', 'world:construction/870'),
  ('obj:construction_870_high_strength_concrete', 3, 'fact', 'fact', '', 'Прочность бетона подтверждают испытанием образцов после твердения.', 'world:construction/870'),
  ('obj:construction_870_chemical_anchor', 2, 'fact', 'fact', '', 'Химический анкер устанавливают в очищенное отверстие с использованием связующего состава.', 'world:construction/870'),
  ('obj:construction_870_chemical_anchor', 3, 'fact', 'fact', '', 'Нагрузку на химический анкер передают после отверждения состава.', 'world:construction/870'),
  ('obj:construction_870_injection_packer', 2, 'fact', 'fact', '', 'Инъекционный пакер соединяют с насосом или подающей трубкой.', 'world:construction/870'),
  ('obj:construction_870_injection_packer', 3, 'fact', 'fact', '', 'Пакеры располагают вдоль трещины по схеме ремонта конструкции.', 'world:construction/870'),
  ('obj:construction_870_bentonite_mat', 2, 'fact', 'fact', '', 'При увлажнении бентонит в мате набухает и снижает водопроницаемость слоя.', 'world:construction/870'),
  ('obj:construction_870_bentonite_mat', 3, 'fact', 'fact', '', 'Бентонитовый мат укладывают с перекрытием полотен и защищают от повреждения.', 'world:construction/870'),
  ('obj:construction_870_thermal_profile', 2, 'fact', 'fact', '', 'Термический профиль устанавливают в узле ограждающей конструкции по проекту.', 'world:construction/870'),
  ('obj:construction_870_thermal_profile', 3, 'fact', 'fact', '', 'Термический профиль уменьшает площадь теплопроводного включения.', 'world:construction/870'),
  ('obj:construction_870_drip_edge', 2, 'fact', 'fact', '', 'Капельник образует отрыв струи воды от края элемента.', 'world:construction/870'),
  ('obj:construction_870_drip_edge', 3, 'fact', 'fact', '', 'Капельник применяют на карнизах, подоконниках и выступающих краях.', 'world:construction/870'),
  ('obj:construction_870_reinforcement_belt', 2, 'fact', 'fact', '', 'Армированный пояс связывает стены по периметру здания.', 'world:construction/870'),
  ('obj:construction_870_reinforcement_belt', 3, 'fact', 'fact', '', 'Армированный пояс воспринимает и перераспределяет часть горизонтальных усилий.', 'world:construction/870'),
  ('obj:construction_870_facade_dowel', 2, 'fact', 'fact', '', 'Фасадный дюбель закрепляют в несущем основании через теплоизоляционный слой.', 'world:construction/870'),
  ('obj:construction_870_facade_dowel', 3, 'fact', 'fact', '', 'Несущая способность фасадного дюбеля зависит от основания и глубины заделки.', 'world:construction/870'),
  ('obj:construction_870_mounting_jig', 2, 'fact', 'fact', '', 'Монтажный кондуктор ускоряет повторяющуюся установку однотипных деталей.', 'world:construction/870'),
  ('obj:construction_870_mounting_jig', 3, 'fact', 'fact', '', 'Кондуктор задаёт положение детали относительно базовых поверхностей.', 'world:construction/870'),
  ('obj:construction_870_lifting_traverse', 2, 'fact', 'fact', '', 'Грузовую траверсу подвешивают к крюку подъёмного механизма.', 'world:construction/870'),
  ('obj:construction_870_lifting_traverse', 3, 'fact', 'fact', '', 'Траверса уменьшает перекос поднимаемого элемента при равномерном расположении строп.', 'world:construction/870'),
  ('obj:construction_870_concrete_bucket', 2, 'fact', 'fact', '', 'Бетонную бадью перемещают краном или другим подъёмным механизмом.', 'world:construction/870'),
  ('obj:construction_870_concrete_bucket', 3, 'fact', 'fact', '', 'Затвор бетонной бадьи открывают для дозированной подачи смеси.', 'world:construction/870'),
  ('obj:construction_870_formwork_clamp', 2, 'fact', 'fact', '', 'Опалубочный зажим стягивает щиты и воспринимает давление бетонной смеси.', 'world:construction/870'),
  ('obj:construction_870_formwork_clamp', 3, 'fact', 'fact', '', 'Зажим снимают после достижения бетоном требуемой прочности.', 'world:construction/870'),
  ('obj:construction_870_temporary_support', 2, 'fact', 'fact', '', 'Временную опору устанавливают до передачи нагрузки на постоянный элемент.', 'world:construction/870'),
  ('obj:construction_870_temporary_support', 3, 'fact', 'fact', '', 'Устойчивость временной опоры проверяют до начала работ.', 'world:construction/870');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_870_fiber_concrete', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_self_compacting_concrete', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_high_strength_concrete', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_chemical_anchor', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_injection_packer', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_bentonite_mat', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_thermal_profile', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_drip_edge', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_reinforcement_belt', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_facade_dowel', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_mounting_jig', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_lifting_traverse', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_concrete_bucket', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_formwork_clamp', 'world:construction/870'),
  ('dom:technology.construction', 'obj:construction_870_temporary_support', 'world:construction/870');
