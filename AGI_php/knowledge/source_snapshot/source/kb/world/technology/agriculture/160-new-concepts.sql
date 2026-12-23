-- Сельское хозяйство: новые понятия о защите растений, почвенных процессах,
-- животноводстве, переработке и обращении с ресурсами.
-- Метка строк — source = 'world:agriculture/160'.
-- Источники: Большая российская энциклопедия, статьи «Болезни растений»,
-- «Вредители сельскохозяйственных культур», «Эрозия почвы», «Животноводство»,
-- «Пчеловодство»; учебники «Агроэкология», «Общее земледелие», «Растениеводство»
-- и «Технология производства продукции животноводства».

DELETE FROM rita_concept WHERE source = 'world:agriculture/160';
DELETE FROM rita_relation WHERE source = 'world:agriculture/160';
DELETE FROM rita_essence WHERE source = 'world:agriculture/160';
DELETE FROM rita_domain_member WHERE source = 'world:agriculture/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:agri_crop_disease', 'object', 'болезнь', 'сельскохозяйственный', 'растение:gen_pl', 'f', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:agri_pest', 'object', 'вредитель', 'сельскохозяйственный', 'растение:gen_pl', 'm', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:soil_erosion_agri', 'object', 'эрозия', '', 'почва:gen_sg', 'f', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:soil_moisture_agri', 'object', 'влажность', 'почвенный', '', 'f', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:mulching_agri', 'object', 'мульчирование', '', '', 'n', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:seed_treatment_agri', 'object', 'обработка', 'предпосевной', 'семя:gen_pl', 'f', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:harvest_residue_agri', 'object', 'остаток', 'растительный', '', 'm', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:agri_processing', 'object', 'переработка', 'сельскохозяйственный', '', 'f', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:cattle_farming_agri', 'object', 'скотоводство', '', '', 'n', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:agri_cattle', 'object', 'скот', 'крупный рогатый', '', 'm', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:agri_poultry', 'object', 'птица', 'сельскохозяйственный', '', 'f', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:beekeeping_agri', 'object', 'пчеловодство', '', '', 'n', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:fish_farming_agri', 'object', 'рыбоводство', '', '', 'n', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:agri_cooperative', 'object', 'кооператив', 'сельскохозяйственный', '', 'm', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:agri_waste', 'object', 'отход', 'сельскохозяйственный', '', 'm', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:biological_control_agri', 'object', 'контроль', 'биологический', '', 'm', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:agri_water_management', 'object', 'управление', 'сельскохозяйственный', 'ресурс:ins_pl', 'n', 'kb', 'world:agriculture/160', 'kb', NULL),
  ('obj:agri_product_quality', 'object', 'качество', 'сельскохозяйственный', 'продукт:gen_sg', 'n', 'kb', 'world:agriculture/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:agri_crop_disease', 'is_a', 'obj:disease', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_pest', 'is_a', 'obj:animal', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:soil_erosion_agri', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:soil_moisture_agri', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:mulching_agri', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:seed_treatment_agri', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:harvest_residue_agri', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_processing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:cattle_farming_agri', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_cattle', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_poultry', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:beekeeping_agri', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:fish_farming_agri', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_cooperative', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_waste', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:biological_control_agri', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_water_management', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_product_quality', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:mulching_agri', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:seed_treatment_agri', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_processing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:cattle_farming_agri', 'has_part', 'obj:agri_cattle', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:cattle_farming_agri', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:beekeeping_agri', 'has_part', 'obj:bee', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:fish_farming_agri', 'has_part', 'obj:fish', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_cooperative', 'has_part', 'obj:farm_agri', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_waste', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:biological_control_agri', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/160', 'kb'),
  ('obj:agri_water_management', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:agri_crop_disease', 1, 'essential', 'is_a', 'obj:disease', 'сельскохозяйственная болезнь растений — нарушение жизнедеятельности растения, вызванное возбудителем или неблагоприятными условиями', 'world:agriculture/160 — Большая российская энциклопедия, статья «Болезни растений»'),
  ('obj:agri_pest', 1, 'essential', 'is_a', 'obj:animal', 'сельскохозяйственный вредитель растений — животное, которое повреждает культурные растения или их продукцию', 'world:agriculture/160 — Большая российская энциклопедия, статья «Вредители сельскохозяйственных культур»'),
  ('obj:soil_erosion_agri', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'эрозия почвы — разрушение и перенос верхнего слоя почвы водой или ветром', 'world:agriculture/160 — Большая российская энциклопедия, статья «Эрозия почвы»'),
  ('obj:soil_moisture_agri', 1, 'essential', 'is_a', 'obj:physical_quantity', 'почвенная влажность — количество воды, содержащейся в почве', 'world:agriculture/160 — учебник «Общее земледелие»'),
  ('obj:mulching_agri', 1, 'essential', 'is_a', 'obj:activity', 'мульчирование — покрытие поверхности почвы материалом для сохранения влаги и защиты от сорняков', 'world:agriculture/160 — учебник «Общее земледелие»'),
  ('obj:seed_treatment_agri', 1, 'essential', 'is_a', 'obj:activity', 'предпосевная обработка семян — подготовка семян перед посевом для защиты и улучшения прорастания', 'world:agriculture/160 — учебник «Растениеводство»'),
  ('obj:harvest_residue_agri', 1, 'essential', 'is_a', 'obj:material', 'растительный остаток — часть растения, оставшаяся на поле после уборки урожая', 'world:agriculture/160 — учебник «Общее земледелие»'),
  ('obj:agri_processing', 1, 'essential', 'is_a', 'obj:activity', 'сельскохозяйственная переработка — изменение сельскохозяйственного сырья для получения продукта или сохранения его свойств', 'world:agriculture/160 — учебник «Технология хранения и переработки зерна»'),
  ('obj:cattle_farming_agri', 1, 'essential', 'is_a', 'obj:activity', 'скотоводство — отрасль сельского хозяйства, которая разводит крупный рогатый скот для получения молока и мяса', 'world:agriculture/160 — Большая российская энциклопедия, статья «Скотоводство»'),
  ('obj:agri_cattle', 1, 'essential', 'is_a', 'obj:mammal', 'крупный рогатый скот — сельскохозяйственные жвачные млекопитающие, которых разводят для получения молока и мяса', 'world:agriculture/160 — Большая российская энциклопедия, статья «Крупный рогатый скот»'),
  ('obj:agri_poultry', 1, 'essential', 'is_a', 'obj:bird', 'сельскохозяйственная птица — домашняя птица, которую разводят для получения мяса, яиц или пуха', 'world:agriculture/160 — Большая российская энциклопедия, статья «Птицеводство»'),
  ('obj:beekeeping_agri', 1, 'essential', 'is_a', 'obj:activity', 'пчеловодство — отрасль сельского хозяйства, которая разводит пчёл для получения мёда и других продуктов пчеловодства', 'world:agriculture/160 — Большая российская энциклопедия, статья «Пчеловодство»'),
  ('obj:fish_farming_agri', 1, 'essential', 'is_a', 'obj:activity', 'рыбоводство — разведение и выращивание рыбы в управляемых человеком водоёмах', 'world:agriculture/160 — учебник «Рыбоводство»'),
  ('obj:agri_cooperative', 1, 'essential', 'is_a', 'obj:group_people', 'сельскохозяйственный кооператив — объединение производителей для совместной работы, снабжения или сбыта продукции', 'world:agriculture/160 — учебник «Экономика сельского хозяйства»'),
  ('obj:agri_waste', 1, 'essential', 'is_a', 'obj:substance', 'сельскохозяйственный отход — остаток производства и переработки сельскохозяйственной продукции, который можно повторно использовать или переработать', 'world:agriculture/160 — учебник «Агроэкология»'),
  ('obj:biological_control_agri', 1, 'essential', 'is_a', 'obj:activity', 'биологический контроль вредителей — ограничение численности вредителей с помощью их естественных врагов или биологических средств', 'world:agriculture/160 — учебник «Агроэкология»'),
  ('obj:agri_water_management', 1, 'essential', 'is_a', 'obj:activity', 'сельскохозяйственное управление ресурсами — планирование подачи, распределения и отвода воды для нужд хозяйства', 'world:agriculture/160 — учебник «Орошение сельскохозяйственных культур»'),
  ('obj:agri_product_quality', 1, 'essential', 'is_a', 'obj:physical_quantity', 'сельскохозяйственное качество продукта — совокупность свойств продукции, определяющих её пригодность для использования и хранения', 'world:agriculture/160 — учебник «Технология хранения и переработки сельскохозяйственной продукции»');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:agri_crop_disease', 2, 'fact', 'fact', '', 'Болезни растений могут снижать урожайность и ухудшать качество продукции.', 'world:agriculture/160 — Большая российская энциклопедия, статья «Болезни растений»'),
  ('obj:soil_erosion_agri', 2, 'fact', 'fact', '', 'Растительный покров и правильная обработка почвы уменьшают смыв и выдувание почвы.', 'world:agriculture/160 — учебник «Агроэкология»'),
  ('obj:mulching_agri', 2, 'fact', 'fact', '', 'Мульча уменьшает испарение воды с поверхности почвы.', 'world:agriculture/160 — учебник «Общее земледелие»'),
  ('obj:cattle_farming_agri', 2, 'fact', 'fact', '', 'К основным направлениям животноводства относят скотоводство, свиноводство, овцеводство и птицеводство.', 'world:agriculture/160 — Большая российская энциклопедия, статья «Животноводство»'),
  ('obj:beekeeping_agri', 2, 'fact', 'fact', '', 'Пчёлы опыляют многие сельскохозяйственные растения.', 'world:agriculture/160 — Большая российская энциклопедия, статья «Пчеловодство»'),
  ('obj:agri_waste', 2, 'fact', 'fact', '', 'Часть сельскохозяйственных отходов используют для получения удобрений, кормов или энергии.', 'world:agriculture/160 — учебник «Агроэкология»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.agriculture', 'obj:agri_crop_disease', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:agri_pest', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:soil_erosion_agri', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:soil_moisture_agri', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:mulching_agri', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:seed_treatment_agri', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:harvest_residue_agri', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:agri_processing', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:cattle_farming_agri', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:agri_cattle', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:agri_poultry', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:beekeeping_agri', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:fish_farming_agri', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:agri_cooperative', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:agri_waste', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:biological_control_agri', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:agri_water_management', 'world:agriculture/160'),
  ('dom:technology.agriculture', 'obj:agri_product_quality', 'world:agriculture/160');
