-- Сельское хозяйство: новые машины, сооружения и методы — культиватор, опрыскиватель,
-- косилка, пресс-подборщик, картофелесажалка, картофелеуборочный комбайн, зерноочистительная
-- машина, зерносушилка, кормоуборочный комбайн, кормораздатчик, доильная машина, кормоцех,
-- тепличный комплекс, семеноводство, сельскохозяйственный сорт, сельскохозяйственный гибрид,
-- агроэкосистема и агротехническое обслуживание. Метка строк — world:agriculture/70.
-- Источники сведений: Большая российская энциклопедия, статьи «Культиватор», «Опрыскиватель»,
-- «Косилка», «Пресс-подборщик», «Картофелесажалка», «Картофелеуборочный комбайн», «Зерноочистительная
-- машина», «Зерносушилка», «Кормоуборочный комбайн», «Кормораздатчик», «Доильная машина», «Кормоцех»,
-- «Семеноводство», «Сорт», «Гибрид», «Агроэкосистема»; учебники «Механизация растениеводства» и
-- «Технология производства продукции растениеводства».

DELETE FROM rita_concept WHERE source = 'world:agriculture/70';
DELETE FROM rita_relation WHERE source = 'world:agriculture/70';
DELETE FROM rita_essence WHERE source = 'world:agriculture/70';
DELETE FROM rita_domain_member WHERE source = 'world:agriculture/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:cultivator', 'object', 'культиватор', '', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:agri_sprayer', 'object', 'опрыскиватель', 'сельскохозяйственный', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:agri_mower', 'object', 'косилка', 'сельскохозяйственный', '', 'f', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:baler', 'object', 'пресс-подборщик', '', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:potato_planter', 'object', 'картофелесажалка', '', '', 'f', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:potato_harvester', 'object', 'комбайн', 'картофелеуборочный', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:grain_cleaner', 'object', 'машина', 'зерноочистительный', '', 'f', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:grain_dryer', 'object', 'зерносушилка', '', '', 'f', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:forage_harvester', 'object', 'комбайн', 'кормоуборочный', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:feed_dispenser', 'object', 'кормораздатчик', '', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:milking_machine', 'object', 'машина', 'доильный', '', 'f', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:feed_mill', 'object', 'цех', 'кормовой', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:greenhouse_complex', 'object', 'комплекс', 'тепличный', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:seed_production', 'object', 'семеноводство', '', '', 'n', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:crop_variety', 'object', 'сорт', 'сельскохозяйственный', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:crop_hybrid', 'object', 'гибрид', 'сельскохозяйственный', '', 'm', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:agroecosystem', 'object', 'агроэкосистема', '', '', 'f', 'kb', 'world:agriculture/70', 'kb', NULL),
  ('obj:agri_service', 'object', 'обслуживание', 'агротехнический', '', 'n', 'kb', 'world:agriculture/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cultivator', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:agri_sprayer', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:agri_mower', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:baler', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:potato_planter', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:potato_harvester', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:grain_cleaner', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:grain_dryer', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:forage_harvester', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:feed_dispenser', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:milking_machine', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:feed_mill', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:greenhouse_complex', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:seed_production', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:crop_variety', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:crop_hybrid', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:agroecosystem', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:agri_service', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:cultivator', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:agri_sprayer', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:agri_mower', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:baler', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:potato_planter', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:potato_harvester', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:grain_cleaner', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:grain_dryer', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:forage_harvester', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:feed_dispenser', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:milking_machine', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:feed_mill', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:greenhouse_complex', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:seed_production', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:agri_service', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:greenhouse_complex', 'has_part', 'obj:greenhouse', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:agroecosystem', 'has_part', 'obj:field', NULL, 1, 'kb', 'world:agriculture/70', 'kb'),
  ('obj:agroecosystem', 'has_part', 'obj:soil', NULL, 2, 'kb', 'world:agriculture/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cultivator', 1, 'essential', 'is_a', 'obj:tool', 'культиватор — сельскохозяйственный инструмент для рыхления почвы и уничтожения сорняков между рядами растений', 'world:agriculture/70 — Большая российская энциклопедия, статья «Культиватор»'),
  ('obj:agri_sprayer', 1, 'essential', 'is_a', 'obj:machine', 'сельскохозяйственный опрыскиватель — машина для распыления жидкостей на растения или почву', 'world:agriculture/70 — Большая российская энциклопедия, статья «Опрыскиватель»'),
  ('obj:agri_mower', 1, 'essential', 'is_a', 'obj:machine', 'сельскохозяйственная косилка — машина для скашивания травы и других стеблевых растений', 'world:agriculture/70 — Большая российская энциклопедия, статья «Косилка»'),
  ('obj:baler', 1, 'essential', 'is_a', 'obj:machine', 'пресс-подборщик — машина для подбора и прессования сена, соломы или другой растительной массы в тюки', 'world:agriculture/70 — Большая российская энциклопедия, статья «Пресс-подборщик»'),
  ('obj:potato_planter', 1, 'essential', 'is_a', 'obj:machine', 'картофелесажалка — машина для укладки клубней картофеля в почву с заданным расстоянием между растениями', 'world:agriculture/70 — Большая российская энциклопедия, статья «Картофелесажалка»'),
  ('obj:potato_harvester', 1, 'essential', 'is_a', 'obj:machine', 'картофелеуборочный комбайн — машина для выкапывания клубней картофеля, отделения почвы и сбора клубней', 'world:agriculture/70 — Большая российская энциклопедия, статья «Картофелеуборочный комбайн»'),
  ('obj:grain_cleaner', 1, 'essential', 'is_a', 'obj:machine', 'зерноочистительная машина — машина для отделения от зерна примесей по размеру, массе или аэродинамическим свойствам', 'world:agriculture/70 — Большая российская энциклопедия, статья «Зерноочистительная машина»'),
  ('obj:grain_dryer', 1, 'essential', 'is_a', 'obj:machine', 'зерносушилка — машина или установка для снижения влажности зерна потоком нагретого воздуха', 'world:agriculture/70 — Большая российская энциклопедия, статья «Зерносушилка»'),
  ('obj:forage_harvester', 1, 'essential', 'is_a', 'obj:machine', 'кормоуборочный комбайн — машина для скашивания, измельчения и погрузки кормовых растений', 'world:agriculture/70 — Большая российская энциклопедия, статья «Кормоуборочный комбайн»'),
  ('obj:feed_dispenser', 1, 'essential', 'is_a', 'obj:machine', 'кормораздатчик — машина для дозированной выдачи корма сельскохозяйственным животным', 'world:agriculture/70 — Большая российская энциклопедия, статья «Кормораздатчик»'),
  ('obj:milking_machine', 1, 'essential', 'is_a', 'obj:machine', 'доильная машина — машина для получения молока с помощью вакуумного воздействия на вымя животного', 'world:agriculture/70 — Большая российская энциклопедия, статья «Доильная машина»'),
  ('obj:feed_mill', 1, 'essential', 'is_a', 'obj:building', 'кормовой цех — производственное помещение для приготовления и смешивания кормов', 'world:agriculture/70 — Большая российская энциклопедия, статья «Кормоцех»'),
  ('obj:greenhouse_complex', 1, 'essential', 'is_a', 'obj:building', 'тепличный комплекс — группа сооружений и оборудования для выращивания растений в защищённом грунте', 'world:agriculture/70 — учебник «Овощеводство защищённого грунта»'),
  ('obj:seed_production', 1, 'essential', 'is_a', 'obj:activity', 'семеноводство — отрасль производства, которая выращивает, сортирует и сохраняет семена сельскохозяйственных растений', 'world:agriculture/70 — Большая российская энциклопедия, статья «Семеноводство»'),
  ('obj:crop_variety', 1, 'essential', 'is_a', 'obj:plant', 'сельскохозяйственный сорт — группа культурных растений с наследственно закреплёнными признаками, отобранная для выращивания', 'world:agriculture/70 — Большая российская энциклопедия, статья «Сорт»'),
  ('obj:crop_hybrid', 1, 'essential', 'is_a', 'obj:plant', 'сельскохозяйственный гибрид — растение, полученное скрещиванием генетически различающихся родительских форм', 'world:agriculture/70 — Большая российская энциклопедия, статья «Гибрид»'),
  ('obj:agroecosystem', 1, 'essential', 'is_a', 'obj:nat_community', 'агроэкосистема — экосистема сельскохозяйственного поля или хозяйства, которой человек управляет для получения продукции', 'world:agriculture/70 — учебник «Агроэкология»'),
  ('obj:agri_service', 1, 'essential', 'is_a', 'obj:activity', 'агротехническое обслуживание — выполнение работ и применение средств для выращивания и защиты сельскохозяйственных культур', 'world:agriculture/70 — учебник «Общее земледелие»');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cultivator', 2, 'fact', 'fact', '', 'Культиватор может рыхлить почву без переворачивания пласта.', 'world:agriculture/70 — учебник «Механизация растениеводства»'),
  ('obj:grain_cleaner', 2, 'fact', 'fact', '', 'Очистка зерна уменьшает количество примесей перед хранением и переработкой.', 'world:agriculture/70 — учебник «Технология хранения и переработки зерна»'),
  ('obj:crop_variety', 2, 'fact', 'fact', '', 'Сорт сохраняет свои основные признаки при размножении семенами в установленных условиях.', 'world:agriculture/70 — Большая российская энциклопедия, статья «Сорт»'),
  ('obj:agroecosystem', 2, 'fact', 'fact', '', 'В агроэкосистеме человек регулирует состав культур, обработку почвы и водный режим.', 'world:agriculture/70 — учебник «Агроэкология»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.agriculture', 'obj:cultivator', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:agri_sprayer', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:agri_mower', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:baler', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:potato_planter', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:potato_harvester', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:grain_cleaner', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:grain_dryer', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:forage_harvester', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:feed_dispenser', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:milking_machine', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:feed_mill', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:greenhouse_complex', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:seed_production', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:crop_variety', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:crop_hybrid', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:agroecosystem', 'world:agriculture/70'),
  ('dom:technology.agriculture', 'obj:agri_service', 'world:agriculture/70');
