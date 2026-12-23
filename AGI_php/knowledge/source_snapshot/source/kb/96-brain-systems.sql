-- Рита: системы систем и организационные модели (Rita/docs/29-SYSTEMS.md). Модель — роли, поток шагов, цель; части
-- основы заполняют роли. Код — Rita/brain/reasoning/RitaSystem.php. Метка строк — имя файла (docs/engineering/INTEGRATION.md).

DELETE FROM rita_sys_func WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_org_model WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_org_applies WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_org_role WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_org_part WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_org_step WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_concept WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_relation WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_sense WHERE source = 'kb:96-brain-systems';

-- Универсальные функции — вершина: то, что делает любая система, из какого бы мира она ни была.
REPLACE INTO rita_sys_func (func, ord, title_ru, source) VALUES
  ('energy', 1, 'энергия и питание', 'kb:96-brain-systems'),
  ('transport', 2, 'передача и перенос', 'kb:96-brain-systems'),
  ('work', 3, 'рабочее действие', 'kb:96-brain-systems'),
  ('control', 4, 'управление', 'kb:96-brain-systems'),
  ('structure', 5, 'основа', 'kb:96-brain-systems'),
  ('protection', 6, 'защита', 'kb:96-brain-systems'),
  ('info', 7, 'чувства и связь', 'kb:96-brain-systems'),
  ('memory', 8, 'память', 'kb:96-brain-systems'),
  ('waste', 9, 'вывод отходов', 'kb:96-brain-systems'),
  ('production', 10, 'производство нового', 'kb:96-brain-systems'),
  ('care', 11, 'забота о людях', 'kb:96-brain-systems'),
  ('exchange', 12, 'обмен с внешним миром', 'kb:96-brain-systems');

-- Организационные модели: роли, поток, цель. Модели родов (техническая, организм…) и модели учреждений.
REPLACE INTO rita_org_model (id, title_ru, goal_ru, source) VALUES
  ('org:info', 'вычислительная система', 'получать данные, обрабатывать, хранить и выводить результат', 'kb:96-brain-systems'),
  ('org:settlement', 'система поселения', 'давать людям жильё, снабжение, дороги, работу, безопасность и заботу', 'kb:96-brain-systems'),
  ('org:ecosystem', 'экосистема', 'замыкать круговорот веществ: растения создают, животные потребляют, разрушители возвращают в почву', 'kb:96-brain-systems'),
  ('org:organism', 'живая система — организм', 'жить: получать пищу и воздух, превращать их в энергию движения и роста, беречь себя и продолжать род', 'kb:96-brain-systems'),
  ('org:technical', 'техническая система', 'выполнять работу: энергия источника через передачу доходит до рабочего органа, а управление направляет', 'kb:96-brain-systems'),
  ('org:fastfood', 'ресторан быстрого питания', 'быстро делать одинаковые бургеры по одним инструкциям и менять их на оплату', 'kb:96-brain-systems'),
  ('org:court', 'суд', 'разбирать дело по закону и выносить решение', 'kb:96-brain-systems');

REPLACE INTO rita_org_applies (model, genus, ord, source) VALUES
  ('org:info', 'obj:computer', 1, 'kb:96-brain-systems'),
  ('org:settlement', 'obj:settlement', 2, 'kb:96-brain-systems'),
  ('org:settlement', 'obj:country', 2, 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:nat_community', 3, 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:natural_zone', 3, 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:ecosystem', 3, 'kb:96-brain-systems'),
  ('org:organism', 'obj:living', 4, 'kb:96-brain-systems'),
  ('org:technical', 'obj:machine', 5, 'kb:96-brain-systems'),
  ('org:technical', 'obj:vehicle', 5, 'kb:96-brain-systems'),
  ('org:technical', 'obj:device', 5, 'kb:96-brain-systems'),
  ('org:technical', 'obj:artifact', 6, 'kb:96-brain-systems'),
  ('org:fastfood', 'obj:fast_food_restaurant', 1, 'kb:96-brain-systems'),
  ('org:fastfood', 'name:макдональдс', 1, 'kb:96-brain-systems'), ('org:fastfood', 'obj:restaurant', 2, 'kb:96-brain-systems'),
  ('org:court', 'obj:court', 1, 'kb:96-brain-systems');

-- Роли моделей. required — закон полноты частей: без этой роли система не работает.
REPLACE INTO rita_org_role (model, role, func, ord, required, title_ru, performer, source) VALUES
  ('org:technical', 'energy', 'energy', 1, 1, 'источник энергии', NULL, 'kb:96-brain-systems'),
  ('org:technical', 'transmission', 'transport', 2, 1, 'передача', NULL, 'kb:96-brain-systems'),
  ('org:technical', 'working', 'work', 3, 1, 'рабочий орган', NULL, 'kb:96-brain-systems'),
  ('org:technical', 'control', 'control', 4, 1, 'управление', NULL, 'kb:96-brain-systems'),
  ('org:technical', 'frame', 'structure', 5, 0, 'основа', NULL, 'kb:96-brain-systems'),
  ('org:technical', 'safety', 'protection', 6, 0, 'безопасность', NULL, 'kb:96-brain-systems'),
  ('org:technical', 'signal', 'info', 7, 0, 'сигналы и обзор', NULL, 'kb:96-brain-systems'),
  ('org:info', 'energy', 'energy', 1, 0, 'питание', NULL, 'kb:96-brain-systems'),
  ('org:info', 'input', 'info', 2, 1, 'ввод', NULL, 'kb:96-brain-systems'),
  ('org:info', 'processing', 'work', 3, 1, 'обработка', NULL, 'kb:96-brain-systems'),
  ('org:info', 'memory', 'memory', 4, 1, 'память', NULL, 'kb:96-brain-systems'),
  ('org:info', 'output', 'info', 5, 1, 'вывод', NULL, 'kb:96-brain-systems'),
  ('org:info', 'control', 'control', 6, 1, 'управление', NULL, 'kb:96-brain-systems'),
  ('org:organism', 'nutrition', 'energy', 1, 1, 'питание', NULL, 'kb:96-brain-systems'),
  ('org:organism', 'breathing', 'energy', 2, 0, 'дыхание', NULL, 'kb:96-brain-systems'),
  ('org:organism', 'circulation', 'transport', 3, 0, 'перенос веществ', NULL, 'kb:96-brain-systems'),
  ('org:organism', 'movement', 'work', 4, 1, 'движение и опора', NULL, 'kb:96-brain-systems'),
  ('org:organism', 'control', 'control', 5, 1, 'управление', NULL, 'kb:96-brain-systems'),
  ('org:organism', 'protection', 'protection', 6, 0, 'защита', NULL, 'kb:96-brain-systems'),
  ('org:organism', 'senses', 'info', 7, 0, 'органы чувств', NULL, 'kb:96-brain-systems'),
  ('org:organism', 'excretion', 'waste', 8, 0, 'выделение', NULL, 'kb:96-brain-systems'),
  ('org:organism', 'reproduction', 'production', 9, 0, 'размножение', NULL, 'kb:96-brain-systems'),
  ('org:settlement', 'governance', 'control', 1, 1, 'управление', NULL, 'kb:96-brain-systems'),
  ('org:settlement', 'supply', 'energy', 2, 1, 'снабжение', NULL, 'kb:96-brain-systems'),
  ('org:settlement', 'transport', 'transport', 3, 1, 'транспорт', NULL, 'kb:96-brain-systems'),
  ('org:settlement', 'housing', 'structure', 4, 1, 'жильё', NULL, 'kb:96-brain-systems'),
  ('org:settlement', 'economy', 'work', 5, 0, 'хозяйство и торговля', NULL, 'kb:96-brain-systems'),
  ('org:settlement', 'safety', 'protection', 6, 0, 'безопасность', NULL, 'kb:96-brain-systems'),
  ('org:settlement', 'care', 'care', 7, 0, 'здоровье, учёба и отдых', NULL, 'kb:96-brain-systems'),
  ('org:ecosystem', 'producers', 'energy', 1, 1, 'производители — растения', NULL, 'kb:96-brain-systems'),
  ('org:ecosystem', 'consumers', 'work', 2, 1, 'потребители — животные', NULL, 'kb:96-brain-systems'),
  ('org:ecosystem', 'decomposers', 'waste', 3, 1, 'разрушители — грибы и бактерии', NULL, 'kb:96-brain-systems'),
  ('org:ecosystem', 'environment', 'structure', 4, 1, 'среда — почва, вода, воздух', NULL, 'kb:96-brain-systems'),
  ('org:fastfood', 'cashier', 'exchange', 1, 1, 'кассир', 'obj:human', 'kb:96-brain-systems'),
  ('org:fastfood', 'bun_bottom', 'work', 2, 1, 'сборщик низа булочки', 'obj:human', 'kb:96-brain-systems'),
  ('org:fastfood', 'patty', 'work', 3, 1, 'сборщик котлеты', 'obj:human', 'kb:96-brain-systems'),
  ('org:fastfood', 'salad', 'work', 4, 1, 'сборщик салата', 'obj:human', 'kb:96-brain-systems'),
  ('org:fastfood', 'bun_top', 'work', 5, 1, 'сборщик верха булочки', 'obj:human', 'kb:96-brain-systems'),
  ('org:fastfood', 'supply', 'energy', 6, 1, 'поставка продуктов', NULL, 'kb:96-brain-systems'),
  ('org:fastfood', 'manager', 'control', 7, 1, 'управляющий', 'obj:human', 'kb:96-brain-systems'),
  ('org:fastfood', 'standard', 'memory', 8, 1, 'инструкции и стандарты', NULL, 'kb:96-brain-systems'),
  ('org:court', 'judge', 'control', 1, 1, 'судья', 'obj:human', 'kb:96-brain-systems'),
  ('org:court', 'prosecutor', 'work', 2, 1, 'обвинитель', 'obj:human', 'kb:96-brain-systems'),
  ('org:court', 'lawyer', 'protection', 3, 1, 'защитник', 'obj:human', 'kb:96-brain-systems'),
  ('org:court', 'secretary', 'memory', 4, 1, 'секретарь', 'obj:human', 'kb:96-brain-systems'),
  ('org:court', 'law', 'memory', 5, 1, 'закон', NULL, 'kb:96-brain-systems'),
  ('org:court', 'parties', 'exchange', 6, 1, 'стороны дела', 'obj:client', 'kb:96-brain-systems');

-- Какие части основы заполняют роли (часть или её род).
REPLACE INTO rita_org_part (model, part, role, source) VALUES
  ('org:technical', 'obj:engine', 'energy', 'kb:96-brain-systems'),
  ('org:technical', 'obj:car_battery', 'energy', 'kb:96-brain-systems'),
  ('org:technical', 'obj:fuel_tank', 'energy', 'kb:96-brain-systems'),
  ('org:technical', 'obj:pedal', 'energy', 'kb:96-brain-systems'),
  ('org:technical', 'obj:gearbox', 'transmission', 'kb:96-brain-systems'),
  ('org:technical', 'obj:clutch', 'transmission', 'kb:96-brain-systems'),
  ('org:technical', 'obj:bike_chain', 'transmission', 'kb:96-brain-systems'),
  ('org:technical', 'obj:wheel', 'working', 'kb:96-brain-systems'),
  ('org:technical', 'obj:tire', 'working', 'kb:96-brain-systems'),
  ('org:technical', 'obj:steering_wheel', 'control', 'kb:96-brain-systems'),
  ('org:technical', 'obj:rudder', 'control', 'kb:96-brain-systems'),
  ('org:technical', 'obj:brake', 'control', 'kb:96-brain-systems'),
  ('org:technical', 'obj:brake_system', 'control', 'kb:96-brain-systems'),
  ('org:technical', 'obj:frame', 'frame', 'kb:96-brain-systems'),
  ('org:technical', 'obj:suspension', 'frame', 'kb:96-brain-systems'),
  ('org:technical', 'obj:airbag', 'safety', 'kb:96-brain-systems'),
  ('org:technical', 'obj:seat_belt', 'safety', 'kb:96-brain-systems'),
  ('org:technical', 'obj:headrest', 'safety', 'kb:96-brain-systems'),
  ('org:technical', 'obj:headlight', 'signal', 'kb:96-brain-systems'),
  ('org:technical', 'obj:turn_signal', 'signal', 'kb:96-brain-systems'),
  ('org:technical', 'obj:rear_view_mirror', 'signal', 'kb:96-brain-systems'),
  ('org:info', 'obj:keyboard', 'input', 'kb:96-brain-systems'),
  ('org:info', 'obj:computer_mouse', 'input', 'kb:96-brain-systems'),
  ('org:info', 'obj:processor', 'processing', 'kb:96-brain-systems'),
  ('org:info', 'obj:computer_memory', 'memory', 'kb:96-brain-systems'),
  ('org:info', 'obj:hard_disk', 'memory', 'kb:96-brain-systems'),
  ('org:info', 'obj:screen', 'output', 'kb:96-brain-systems'),
  ('org:info', 'obj:operating_system', 'control', 'kb:96-brain-systems'),
  ('org:organism', 'obj:digestive_system', 'nutrition', 'kb:96-brain-systems'),
  ('org:organism', 'obj:stomach', 'nutrition', 'kb:96-brain-systems'),
  ('org:organism', 'obj:intestine', 'nutrition', 'kb:96-brain-systems'),
  ('org:organism', 'obj:liver', 'nutrition', 'kb:96-brain-systems'),
  ('org:organism', 'obj:root', 'nutrition', 'kb:96-brain-systems'),
  ('org:organism', 'obj:leaf', 'nutrition', 'kb:96-brain-systems'),
  ('org:organism', 'obj:lung', 'breathing', 'kb:96-brain-systems'),
  ('org:organism', 'obj:respiratory_system', 'breathing', 'kb:96-brain-systems'),
  ('org:organism', 'obj:circulatory_system', 'circulation', 'kb:96-brain-systems'),
  ('org:organism', 'obj:blood', 'circulation', 'kb:96-brain-systems'),
  ('org:organism', 'obj:vessel', 'circulation', 'kb:96-brain-systems'),
  ('org:organism', 'obj:heart', 'circulation', 'kb:96-brain-systems'),
  ('org:organism', 'obj:stem', 'circulation', 'kb:96-brain-systems'),
  ('org:organism', 'obj:musculoskeletal_system', 'movement', 'kb:96-brain-systems'),
  ('org:organism', 'obj:skeleton', 'movement', 'kb:96-brain-systems'),
  ('org:organism', 'obj:bone', 'movement', 'kb:96-brain-systems'),
  ('org:organism', 'obj:muscle', 'movement', 'kb:96-brain-systems'),
  ('org:organism', 'obj:paw', 'movement', 'kb:96-brain-systems'),
  ('org:organism', 'obj:nervous_system', 'control', 'kb:96-brain-systems'),
  ('org:organism', 'obj:nerve', 'control', 'kb:96-brain-systems'),
  ('org:organism', 'obj:brain', 'control', 'kb:96-brain-systems'),
  ('org:organism', 'obj:immune_system', 'protection', 'kb:96-brain-systems'),
  ('org:organism', 'obj:skin', 'protection', 'kb:96-brain-systems'),
  ('org:organism', 'obj:fur', 'protection', 'kb:96-brain-systems'),
  ('org:organism', 'obj:eye', 'senses', 'kb:96-brain-systems'),
  ('org:organism', 'obj:ear', 'senses', 'kb:96-brain-systems'),
  ('org:organism', 'obj:kidney', 'excretion', 'kb:96-brain-systems'),
  ('org:organism', 'obj:flower', 'reproduction', 'kb:96-brain-systems'),
  ('org:organism', 'obj:seed', 'reproduction', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:capital', 'governance', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:power_grid', 'supply', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:gas_supply', 'supply', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:heat_supply', 'supply', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:water_supply', 'supply', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:street', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:road', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:bridge', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:intersection', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:bus_stop', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:house', 'housing', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:apartment_building', 'housing', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:housing_service', 'housing', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:district', 'housing', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:market', 'economy', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:shop', 'economy', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:factory', 'economy', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:police', 'safety', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:fire_service', 'safety', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:emergency_service', 'safety', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:border', 'safety', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:hospital', 'care', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:school', 'care', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:park', 'care', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:playground', 'care', 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:plant', 'producers', 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:animal', 'consumers', 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:fungus', 'decomposers', 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:bacteria', 'decomposers', 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:microorganism', 'decomposers', 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:worm', 'decomposers', 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:soil', 'environment', 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:water', 'environment', 'kb:96-brain-systems'),
  ('org:ecosystem', 'obj:air', 'environment', 'kb:96-brain-systems');

-- Поток: кто что делает и что передаёт дальше (инструкция исполнителя — его шаги).
REPLACE INTO rita_org_step (model, n, role, action_ru, gives_ru, source) VALUES
  ('org:technical', 1, 'energy', 'даёт энергию — вращение или усилие', 'энергию', 'kb:96-brain-systems'),
  ('org:technical', 2, 'transmission', 'передаёт её дальше', 'движение', 'kb:96-brain-systems'),
  ('org:technical', 3, 'working', 'делает работу', 'результат', 'kb:96-brain-systems'),
  ('org:technical', 4, 'control', 'направляет и останавливает', '', 'kb:96-brain-systems'),
  ('org:info', 1, 'input', 'принимает данные', 'данные', 'kb:96-brain-systems'),
  ('org:info', 2, 'processing', 'обрабатывает их', 'результат', 'kb:96-brain-systems'),
  ('org:info', 3, 'memory', 'хранит данные и результат', '', 'kb:96-brain-systems'),
  ('org:info', 4, 'output', 'показывает результат', 'результат', 'kb:96-brain-systems'),
  ('org:info', 5, 'control', 'управляет порядком работы', '', 'kb:96-brain-systems'),
  ('org:organism', 1, 'nutrition', 'получает пищу и превращает её в вещества', 'вещества', 'kb:96-brain-systems'),
  ('org:organism', 2, 'breathing', 'получает воздух', 'кислород', 'kb:96-brain-systems'),
  ('org:organism', 3, 'circulation', 'разносит вещества по телу', 'вещества и кислород', 'kb:96-brain-systems'),
  ('org:organism', 4, 'movement', 'двигает тело', '', 'kb:96-brain-systems'),
  ('org:organism', 5, 'control', 'управляет всем телом', '', 'kb:96-brain-systems'),
  ('org:organism', 6, 'excretion', 'выводит лишнее', '', 'kb:96-brain-systems'),
  ('org:settlement', 1, 'supply', 'доводит до домов воду, тепло, газ и свет', 'снабжение', 'kb:96-brain-systems'),
  ('org:settlement', 2, 'housing', 'даёт людям жильё', '', 'kb:96-brain-systems'),
  ('org:settlement', 3, 'transport', 'связывает районы дорогами', '', 'kb:96-brain-systems'),
  ('org:settlement', 4, 'economy', 'даёт работу и товары', '', 'kb:96-brain-systems'),
  ('org:settlement', 5, 'safety', 'бережёт порядок и спасает', '', 'kb:96-brain-systems'),
  ('org:settlement', 6, 'governance', 'управляет городским хозяйством', '', 'kb:96-brain-systems'),
  ('org:ecosystem', 1, 'producers', 'из света, воды и воздуха создают вещество', 'пищу', 'kb:96-brain-systems'),
  ('org:ecosystem', 2, 'consumers', 'питаются растениями и друг другом', 'остатки', 'kb:96-brain-systems'),
  ('org:ecosystem', 3, 'decomposers', 'разлагают остатки', 'питание почвы', 'kb:96-brain-systems'),
  ('org:ecosystem', 4, 'environment', 'отдаёт питание растениям — круг замыкается', '', 'kb:96-brain-systems'),
  ('org:fastfood', 1, 'cashier', 'принимает заказ', 'заказ', 'kb:96-brain-systems'),
  ('org:fastfood', 2, 'bun_bottom', 'берёт низ булочки и передаёт дальше', 'низ булочки', 'kb:96-brain-systems'),
  ('org:fastfood', 3, 'patty', 'кладёт котлету', 'булочку с котлетой', 'kb:96-brain-systems'),
  ('org:fastfood', 4, 'salad', 'кладёт салат', 'булочку с котлетой и салатом', 'kb:96-brain-systems'),
  ('org:fastfood', 5, 'bun_top', 'накрывает верхом булочки', 'готовый бургер', 'kb:96-brain-systems'),
  ('org:fastfood', 6, 'cashier', 'отдаёт бургер и получает оплату', 'прибыль', 'kb:96-brain-systems'),
  ('org:court', 1, 'parties', 'приносят спор или обвинение', 'дело', 'kb:96-brain-systems'),
  ('org:court', 2, 'prosecutor', 'излагает обвинение', 'доводы', 'kb:96-brain-systems'),
  ('org:court', 3, 'lawyer', 'защищает', 'доводы', 'kb:96-brain-systems'),
  ('org:court', 4, 'secretary', 'ведёт протокол', '', 'kb:96-brain-systems'),
  ('org:court', 5, 'judge', 'взвешивает доводы по закону и выносит решение', 'решение', 'kb:96-brain-systems');

-- Учреждения из примера владельца: ресторан быстрого питания и суд — одно здание, разные модели.
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:restaurant', 'object', 'ресторан', '', '', 'm', 'kb', 'kb:96-brain-systems', 'kb', NULL),
  ('obj:fast_food_restaurant', 'object', 'ресторан', '', 'быстрый:gen_sg_n питание:gen_sg', 'm', 'kb', 'kb:96-brain-systems', 'kb', NULL),
  ('obj:court', 'object', 'суд', '', '', 'm', 'kb', 'kb:96-brain-systems', 'kb', NULL);
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:restaurant', 'is_a', 'obj:enterprise', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:fast_food_restaurant', 'is_a', 'obj:restaurant', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:court', 'is_a', 'obj:enterprise', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:restaurant', 'has_part', 'obj:kitchen', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:restaurant', 'has_part', 'obj:building', NULL, 2, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:court', 'has_part', 'obj:building', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb');
REPLACE INTO rita_sense (lemma, n, concept, class, register, lang, status, source, note_ru) VALUES
  ('ресторан', 1, 'obj:restaurant', 'object', 'common', 'ru', 'kb', 'kb:96-brain-systems', NULL),
  ('суд', 1, 'obj:court', 'object', 'common', 'ru', 'kb', 'kb:96-brain-systems', NULL);

-- Вопросы о системах: слова каждого вида (лемма или слово как сказано). Порядок проверки — в коде: смена модели,
-- перенос, сходство, управление, полнота, надсистема, общий взгляд.
DELETE FROM rita_order WHERE version = 1 AND tbl LIKE 'sys.ask.%';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.view', 1, 1, 'система', 'asc', 'рассмотри автомобиль как систему'), ('sys.ask.view', 1, 2, 'устроить', 'asc', 'как устроен город'),
  ('sys.ask.view', 1, 3, 'устроен', 'asc', NULL), ('sys.ask.view', 1, 4, 'устроена', 'asc', NULL), ('sys.ask.view', 1, 5, 'устроено', 'asc', NULL),
  ('sys.ask.view', 1, 6, 'организационный', 'asc', 'организационная модель'), ('sys.ask.view', 1, 7, 'модель', 'asc', NULL),
  ('sys.ask.view', 1, 8, 'структура', 'asc', NULL), ('sys.ask.view', 1, 9, 'работать', 'asc', 'как работает ресторан — у учреждений'),
  ('sys.ask.transfer', 1, 2, 'повторить', 'asc', 'повторить ресторан в другом городе; «такой же» — в коде'),
  ('sys.ask.transfer', 1, 3, 'перенести', 'asc', NULL), ('sys.ask.transfer', 1, 4, 'копия', 'asc', NULL),
  ('sys.ask.repurpose', 1, 1, 'превратить', 'asc', 'превратить ресторан в суд'), ('sys.ask.repurpose', 1, 2, 'стать', 'asc', NULL),
  ('sys.ask.repurpose', 1, 3, 'переделать', 'asc', NULL), ('sys.ask.repurpose', 1, 4, 'сделать', 'asc', NULL),
  ('sys.ask.analogy', 1, 1, 'похожий', 'asc', 'чем организм похож на город'), ('sys.ask.analogy', 1, 2, 'похож', 'asc', NULL),
  ('sys.ask.analogy', 1, 3, 'похожа', 'asc', NULL), ('sys.ask.analogy', 1, 4, 'общий', 'asc', NULL), ('sys.ask.analogy', 1, 5, 'сходство', 'asc', NULL),
  ('sys.ask.control', 1, 1, 'управлять', 'asc', 'что управляет автомобилем'), ('sys.ask.control', 1, 2, 'управляться', 'asc', NULL),
  ('sys.ask.complete', 1, 1, 'хватать', 'asc', 'чего не хватает велосипеду'), ('sys.ask.complete', 1, 2, 'недоставать', 'asc', NULL),
  ('sys.ask.super', 1, 1, 'входить', 'asc', 'в какую систему входит колесо'), ('sys.ask.super', 1, 2, 'надсистема', 'asc', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 133;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 133, 'has(sys_ask)', 'out:sys', NULL, 'системы и организационные модели: как устроен, перенос, смена модели, сходство, управление, полнота', 'human', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 450 AND 463;
DELETE FROM rita_construction WHERE lang = 'ru' AND id LIKE 'sys\_%' ESCAPE '\';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 450, 'kind = sys_kind', 'out:sys_kind', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 451, 'kind = sys_goal', 'out:sys_goal', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 452, 'kind = sys_role', 'out:sys_role', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 453, 'kind = sys_roles', 'out:sys_roles', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 454, 'kind = sys_flow', 'out:sys_flow', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 455, 'kind = sys_missing', 'out:sys_missing', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 456, 'kind = sys_whole', 'out:sys_whole', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 457, 'kind = sys_super', 'out:sys_super', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 458, 'kind = sys_control', 'out:sys_control', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 459, 'kind = sys_analogy', 'out:sys_analogy', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 460, 'kind = sys_pair', 'out:sys_pair', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 461, 'kind = sys_transfer', 'out:sys_transfer', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 462, 'kind = sys_local', 'out:sys_local', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 463, 'kind = sys_repurpose', 'out:sys_repurpose', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'sys_kind', 1, 's:name', 'cap', 'req', 'Автомобиль — техническая система'),
  ('ru', 'sys_kind', 2, 'p:—', '', 'req', NULL),
  ('ru', 'sys_kind', 3, 's:title', '', 'req', NULL),
  ('ru', 'sys_goal', 1, 'w:Её', '', 'req', 'Её цель: быстро делать одинаковые бургеры'),
  ('ru', 'sys_goal', 2, 'w:цель', '', 'req', NULL),
  ('ru', 'sys_goal', 3, 'p:—', '', 'req', NULL),
  ('ru', 'sys_goal', 4, 's:goal', '', 'req', NULL),
  ('ru', 'sys_role', 1, 's:role', 'cap', 'req', 'Источник энергии: двигатель и аккумулятор'),
  ('ru', 'sys_role', 2, 'p::', '', 'req', NULL),
  ('ru', 'sys_role', 3, 'l:items', 'case=nom', 'req', NULL),
  ('ru', 'sys_roles', 1, 'w:Роли', '', 'req', 'Роли: кассир, сборщики, управляющий'),
  ('ru', 'sys_roles', 2, 'p::', '', 'req', NULL),
  ('ru', 'sys_roles', 3, 's:list', '', 'req', NULL),
  ('ru', 'sys_flow', 1, 'w:Поток', '', 'req', 'Поток: кассир принимает заказ → …'),
  ('ru', 'sys_flow', 2, 'p::', '', 'req', NULL),
  ('ru', 'sys_flow', 3, 's:flow', '', 'req', NULL),
  ('ru', 'sys_missing', 1, 'w:До', '', 'req', 'До полной системы в моей картине мира не записано: управление'),
  ('ru', 'sys_missing', 2, 'w:полной', '', 'req', NULL),
  ('ru', 'sys_missing', 3, 'w:системы', '', 'req', NULL),
  ('ru', 'sys_missing', 4, 'w:в', '', 'req', NULL),
  ('ru', 'sys_missing', 5, 'w:моей', '', 'req', NULL),
  ('ru', 'sys_missing', 6, 'w:картине', '', 'req', NULL),
  ('ru', 'sys_missing', 7, 'w:мира', '', 'req', NULL),
  ('ru', 'sys_missing', 8, 'w:не', '', 'req', NULL),
  ('ru', 'sys_missing', 9, 'w:хватает', '', 'req', NULL),
  ('ru', 'sys_missing', 10, 'p::', '', 'req', NULL),
  ('ru', 'sys_missing', 11, 's:list', '', 'req', NULL),
  ('ru', 'sys_whole', 1, 'w:Свойство', '', 'req', 'Свойство целого — перевозить людей: этого не может ни одна часть автомобиля поодиночке'),
  ('ru', 'sys_whole', 2, 'w:целого', '', 'req', NULL),
  ('ru', 'sys_whole', 3, 'p:—', '', 'req', NULL),
  ('ru', 'sys_whole', 4, 'l:items', '', 'req', NULL),
  ('ru', 'sys_whole', 5, 'p::', '', 'req', NULL),
  ('ru', 'sys_whole', 6, 'w:этого', '', 'req', NULL),
  ('ru', 'sys_whole', 7, 'w:не', '', 'req', NULL),
  ('ru', 'sys_whole', 8, 'w:может', '', 'req', NULL),
  ('ru', 'sys_whole', 9, 'w:ни', '', 'req', NULL),
  ('ru', 'sys_whole', 10, 'w:одна', '', 'req', NULL),
  ('ru', 'sys_whole', 11, 'w:часть', '', 'req', NULL),
  ('ru', 'sys_whole', 12, 'c:theme', 'case=gen', 'req', NULL),
  ('ru', 'sys_whole', 13, 'w:поодиночке', '', 'req', NULL),
  ('ru', 'sys_super', 1, 'c:theme', 'case=nom cap', 'req', 'Колесо входит в автомобиль'),
  ('ru', 'sys_super', 2, 'w:входит', '', 'req', NULL),
  ('ru', 'sys_super', 3, 'w:в', '', 'req', NULL),
  ('ru', 'sys_super', 4, 's:chain', '', 'req', NULL),
  ('ru', 'sys_control', 1, 'c:theme', 'case=ins cap', 'req', 'Автомобилем управляют руль и тормоз'),
  ('ru', 'sys_control', 2, 'w:управляют', '', 'req', NULL),
  ('ru', 'sys_control', 3, 'l:items', 'case=nom', 'req', NULL),
  ('ru', 'sys_analogy', 1, 's:a', 'cap', 'req', 'Организм и город устроены сходно — по одним функциям'),
  ('ru', 'sys_analogy', 2, 'w:и', '', 'req', NULL),
  ('ru', 'sys_analogy', 3, 's:b', '', 'req', NULL),
  ('ru', 'sys_analogy', 4, 'w:устроены', '', 'req', NULL),
  ('ru', 'sys_analogy', 5, 'w:сходно', '', 'req', NULL),
  ('ru', 'sys_analogy', 6, 'p:—', '', 'req', NULL),
  ('ru', 'sys_analogy', 7, 'w:по', '', 'req', NULL),
  ('ru', 'sys_analogy', 8, 'w:одним', '', 'req', NULL),
  ('ru', 'sys_analogy', 9, 'w:функциям', '', 'req', NULL),
  ('ru', 'sys_pair', 1, 's:func', 'cap', 'req', 'Управление: мозг — администрация'),
  ('ru', 'sys_pair', 2, 'p::', '', 'req', NULL),
  ('ru', 'sys_pair', 3, 's:x', '', 'req', NULL),
  ('ru', 'sys_pair', 4, 'p:—', '', 'req', NULL),
  ('ru', 'sys_pair', 5, 's:y', '', 'req', NULL),
  ('ru', 'sys_transfer', 1, 'w:Переносится', '', 'req', 'Переносится организационная модель: роли, порядок работы, инструкции и стандарты'),
  ('ru', 'sys_transfer', 2, 'w:организационная', '', 'req', NULL),
  ('ru', 'sys_transfer', 3, 'w:модель', '', 'req', NULL),
  ('ru', 'sys_transfer', 4, 'p::', '', 'req', NULL),
  ('ru', 'sys_transfer', 5, 's:what', '', 'req', NULL),
  ('ru', 'sys_local', 1, 'w:На', '', 'req', 'На месте берут основу: здание, кухню, людей и продукты'),
  ('ru', 'sys_local', 2, 'w:месте', '', 'req', NULL),
  ('ru', 'sys_local', 3, 'w:берут', '', 'req', NULL),
  ('ru', 'sys_local', 4, 'w:основу', '', 'req', NULL),
  ('ru', 'sys_local', 5, 'p::', '', 'req', NULL),
  ('ru', 'sys_local', 6, 's:what', '', 'req', NULL),
  ('ru', 'sys_repurpose', 1, 'w:Основа', '', 'req', 'Основа остаётся: здание и люди. Меняется организационная модель. Было: кассир… Стало: судья…'),
  ('ru', 'sys_repurpose', 2, 'w:остаётся', '', 'req', NULL),
  ('ru', 'sys_repurpose', 3, 'p::', '', 'req', NULL),
  ('ru', 'sys_repurpose', 4, 's:keep', '', 'req', NULL),
  ('ru', 'sys_repurpose', 5, 'p:.', '', 'req', NULL),
  ('ru', 'sys_repurpose', 6, 'w:Меняется', '', 'req', NULL),
  ('ru', 'sys_repurpose', 7, 'w:организационная', '', 'req', NULL),
  ('ru', 'sys_repurpose', 8, 'w:модель', '', 'req', NULL),
  ('ru', 'sys_repurpose', 9, 'p:.', '', 'req', NULL),
  ('ru', 'sys_repurpose', 10, 'w:Роли', '', 'req', NULL),
  ('ru', 'sys_repurpose', 11, 'w:были', '', 'req', NULL),
  ('ru', 'sys_repurpose', 12, 'p::', '', 'req', NULL),
  ('ru', 'sys_repurpose', 13, 's:from', '', 'req', NULL),
  ('ru', 'sys_repurpose', 14, 'p:.', '', 'req', NULL),
  ('ru', 'sys_repurpose', 15, 'w:Станут', '', 'req', NULL),
  ('ru', 'sys_repurpose', 16, 'p::', '', 'req', NULL),
  ('ru', 'sys_repurpose', 17, 's:to', '', 'req', NULL);

-- Иерархия ролей: кто кому подчиняется.
DELETE FROM rita_org_report WHERE source = 'kb:96-brain-systems';
REPLACE INTO rita_org_report (model, role, boss, source) VALUES
  ('org:fastfood', 'cashier', 'manager', 'kb:96-brain-systems'), ('org:fastfood', 'bun_bottom', 'manager', 'kb:96-brain-systems'),
  ('org:fastfood', 'patty', 'manager', 'kb:96-brain-systems'), ('org:fastfood', 'salad', 'manager', 'kb:96-brain-systems'),
  ('org:fastfood', 'bun_top', 'manager', 'kb:96-brain-systems'), ('org:fastfood', 'supply', 'manager', 'kb:96-brain-systems'),
  ('org:court', 'secretary', 'judge', 'kb:96-brain-systems'),
  ('org:settlement', 'supply', 'governance', 'kb:96-brain-systems'), ('org:settlement', 'transport', 'governance', 'kb:96-brain-systems'),
  ('org:settlement', 'housing', 'governance', 'kb:96-brain-systems'), ('org:settlement', 'safety', 'governance', 'kb:96-brain-systems'),
  ('org:settlement', 'care', 'governance', 'kb:96-brain-systems'),
  ('org:organism', 'movement', 'control', 'kb:96-brain-systems'), ('org:organism', 'senses', 'control', 'kb:96-brain-systems');

-- Учёба модели из рассказа: функция роли по глаголу её шага; глаголы подчинения.
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('sys.func_verbs', 'sys.boss_verbs', 'sys.ask.bottleneck', 'sys.ask.boss');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.func_verbs', 1, 1, 'продавать', 'exchange', 'продавец продаёт хлеб — обмен'),
  ('sys.func_verbs', 1, 2, 'принимать', 'exchange', 'принимает заказ'), ('sys.func_verbs', 1, 3, 'получать', 'exchange', NULL),
  ('sys.func_verbs', 1, 4, 'руководить', 'control', NULL), ('sys.func_verbs', 1, 5, 'управлять', 'control', NULL),
  ('sys.func_verbs', 1, 6, 'проверять', 'control', NULL), ('sys.func_verbs', 1, 7, 'привозить', 'energy', 'поставка'),
  ('sys.func_verbs', 1, 8, 'поставлять', 'energy', NULL), ('sys.func_verbs', 1, 9, 'доставлять', 'transport', NULL),
  ('sys.func_verbs', 1, 10, 'передавать', 'transport', NULL), ('sys.func_verbs', 1, 11, 'охранять', 'protection', NULL),
  ('sys.func_verbs', 1, 12, 'записывать', 'memory', NULL), ('sys.func_verbs', 1, 13, 'учить', 'care', NULL),
  ('sys.func_verbs', 1, 14, 'лечить', 'care', NULL), ('sys.func_verbs', 1, 15, 'убирать', 'waste', NULL),
  ('sys.boss_verbs', 1, 1, 'руководить', 'asc', 'управляющий руководит кассиром'), ('sys.boss_verbs', 1, 2, 'управлять', 'asc', NULL),
  ('sys.boss_verbs', 1, 3, 'командовать', 'asc', NULL),
  ('sys.ask.bottleneck', 1, 1, 'узкий', 'asc', 'где узкое место (не «тормозит» — это о причинах)'),
  ('sys.ask.boss', 1, 1, 'подчиняться', 'asc', 'кому подчиняется кассир'), ('sys.ask.boss', 1, 2, 'руководить', 'asc', 'кто руководит сборщиками'),
  ('sys.ask.boss', 1, 3, 'начальник', 'asc', NULL), ('sys.ask.boss', 1, 4, 'главный', 'asc', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 464 AND 469;
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('sys_learned', 'sys_bottleneck', 'sys_serial', 'sys_boss', 'sys_subordinates', 'sys_spof');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 464, 'kind = sys_learned', 'out:sys_learned', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 465, 'kind = sys_bottleneck', 'out:sys_bottleneck', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 466, 'kind = sys_serial', 'out:sys_serial', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 467, 'kind = sys_boss', 'out:sys_boss', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 468, 'kind = sys_subordinates', 'out:sys_subordinates', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 469, 'kind = sys_spof', 'out:sys_spof', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'sys_learned', 1, 'w:Запомнила', '', 'req', 'Запомнила организационную модель: пекарня'),
  ('ru', 'sys_learned', 2, 'w:организационную', '', 'req', NULL),
  ('ru', 'sys_learned', 3, 'w:модель', '', 'req', NULL),
  ('ru', 'sys_learned', 4, 'p::', '', 'req', NULL),
  ('ru', 'sys_learned', 5, 's:name', '', 'req', NULL),
  ('ru', 'sys_bottleneck', 1, 'w:Узкое', '', 'req', 'Узкое место — кассир: на нём два шага потока'),
  ('ru', 'sys_bottleneck', 2, 'w:место', '', 'req', NULL),
  ('ru', 'sys_bottleneck', 3, 'p:—', '', 'req', NULL),
  ('ru', 'sys_bottleneck', 4, 's:role', '', 'req', NULL),
  ('ru', 'sys_bottleneck', 5, 'p::', '', 'req', NULL),
  ('ru', 'sys_bottleneck', 6, 's:why', '', 'req', NULL),
  ('ru', 'sys_serial', 1, 'w:Поток', '', 'req', 'Поток последовательный: шесть шагов друг за другом — задержка одного задерживает всех'),
  ('ru', 'sys_serial', 2, 'w:последовательный', '', 'req', NULL),
  ('ru', 'sys_serial', 3, 'p::', '', 'req', NULL),
  ('ru', 'sys_serial', 4, 's:count', '', 'req', NULL),
  ('ru', 'sys_serial', 5, 'w:друг', '', 'req', NULL),
  ('ru', 'sys_serial', 6, 'w:за', '', 'req', NULL),
  ('ru', 'sys_serial', 7, 'w:другом', '', 'req', NULL),
  ('ru', 'sys_serial', 8, 'p:—', '', 'req', NULL),
  ('ru', 'sys_serial', 9, 'w:задержка', '', 'req', NULL),
  ('ru', 'sys_serial', 10, 'w:одного', '', 'req', NULL),
  ('ru', 'sys_serial', 11, 'w:задерживает', '', 'req', NULL),
  ('ru', 'sys_serial', 12, 'w:всех', '', 'req', NULL),
  ('ru', 'sys_spof', 1, 'w:Без', '', 'req', 'Без замены опасно потерять: управляющего — над ним никого, под ним все роли'),
  ('ru', 'sys_spof', 2, 'w:замены', '', 'req', NULL),
  ('ru', 'sys_spof', 3, 'w:опасно', '', 'req', NULL),
  ('ru', 'sys_spof', 4, 'w:потерять', '', 'req', NULL),
  ('ru', 'sys_spof', 5, 'p::', '', 'req', NULL),
  ('ru', 'sys_spof', 6, 's:what', '', 'req', NULL),
  ('ru', 'sys_boss', 1, 'w:Над', '', 'req', 'Над кассиром — управляющий'),
  ('ru', 'sys_boss', 2, 's:role', '', 'req', NULL),
  ('ru', 'sys_boss', 3, 'p:—', '', 'req', NULL),
  ('ru', 'sys_boss', 4, 's:boss', '', 'req', NULL),
  ('ru', 'sys_subordinates', 1, 's:boss', 'cap', 'req', 'Управляющий руководит: кассиром, сборщиками'),
  ('ru', 'sys_subordinates', 2, 'w:руководит', '', 'req', NULL),
  ('ru', 'sys_subordinates', 3, 'p::', '', 'req', NULL),
  ('ru', 'sys_subordinates', 4, 's:list', '', 'req', NULL);

-- Город целиком: водоканал, уборка и транспорт — тоже роли поселения.
REPLACE INTO rita_org_role (model, role, func, ord, required, title_ru, performer, source) VALUES
  ('org:settlement', 'cleaning', 'waste', 8, 0, 'уборка и вывоз отходов', NULL, 'kb:96-brain-systems');
REPLACE INTO rita_org_part (model, part, role, source) VALUES
  ('org:settlement', 'obj:water_utility', 'supply', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:public_transport', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:station', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:sidewalk', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:traffic_light', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:road_service', 'transport', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:waste_removal', 'cleaning', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:street_cleaning', 'cleaning', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:public_garden', 'care', 'kb:96-brain-systems'),
  ('org:settlement', 'obj:yard', 'housing', 'kb:96-brain-systems');

-- Время шагов ресторана быстрого питания, секунды.
DELETE FROM rita_org_time WHERE source = 'kb:96-brain-systems';
REPLACE INTO rita_org_time (model, n, seconds, source) VALUES
  ('org:fastfood', 1, 30, 'kb:96-brain-systems'), ('org:fastfood', 2, 5, 'kb:96-brain-systems'),
  ('org:fastfood', 3, 10, 'kb:96-brain-systems'), ('org:fastfood', 4, 5, 'kb:96-brain-systems'),
  ('org:fastfood', 5, 5, 'kb:96-brain-systems'), ('org:fastfood', 6, 20, 'kb:96-brain-systems');

-- Что модели нужно от места.
DELETE FROM rita_org_need WHERE source = 'kb:96-brain-systems';
REPLACE INTO rita_org_need (model, need, title_ru, genus, ord, source) VALUES
  ('*', 'premises', 'помещение', 'obj:house|obj:apartment_building|obj:building', 1, 'kb:96-brain-systems'),
  ('*', 'power', 'электричество', 'obj:power_grid', 2, 'kb:96-brain-systems'),
  ('*', 'water', 'вода', 'obj:water_utility|obj:water_supply', 3, 'kb:96-brain-systems'),
  ('*', 'people', 'люди на роли', 'people', 4, 'kb:96-brain-systems'),
  ('*', 'access', 'подъезд и посетители', 'obj:street|obj:public_transport', 5, 'kb:96-brain-systems'),
  ('org:fastfood', 'premises', 'помещение', 'obj:house|obj:apartment_building|obj:building', 1, 'kb:96-brain-systems'),
  ('org:fastfood', 'power', 'электричество', 'obj:power_grid', 2, 'kb:96-brain-systems'),
  ('org:fastfood', 'water', 'вода', 'obj:water_utility|obj:water_supply', 3, 'kb:96-brain-systems'),
  ('org:fastfood', 'heat', 'газ или тепло для кухни', 'obj:gas_supply|obj:heat_supply', 4, 'kb:96-brain-systems'),
  ('org:fastfood', 'food', 'продукты', 'obj:market|obj:shop', 5, 'kb:96-brain-systems'),
  ('org:fastfood', 'people', 'люди на роли', 'people', 6, 'kb:96-brain-systems'),
  ('org:fastfood', 'access', 'подъезд и посетители', 'obj:street|obj:public_transport', 7, 'kb:96-brain-systems'),
  ('org:fastfood', 'waste', 'вывоз отходов', 'obj:waste_removal', 8, 'kb:96-brain-systems'),
  ('org:court', 'premises', 'помещение', 'obj:house|obj:apartment_building|obj:building', 1, 'kb:96-brain-systems'),
  ('org:court', 'power', 'электричество', 'obj:power_grid', 2, 'kb:96-brain-systems'),
  ('org:court', 'people', 'люди на роли', 'people', 3, 'kb:96-brain-systems'),
  ('org:court', 'order', 'охрана порядка', 'obj:police', 4, 'kb:96-brain-systems'),
  ('org:court', 'access', 'подъезд и посетители', 'obj:street|obj:public_transport', 5, 'kb:96-brain-systems');

DELETE FROM rita_order WHERE version = 1 AND tbl = 'sys.ask.synth';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.synth', 1, 1, 'открыть', 'asc', 'открой ресторан в Казани — из того, что есть на месте'),
  ('sys.ask.synth', 1, 2, 'построить', 'asc', NULL), ('sys.ask.synth', 1, 3, 'создать', 'asc', NULL),
  ('sys.ask.synth', 1, 4, 'запустить', 'asc', NULL), ('sys.ask.synth', 1, 5, 'организовать', 'asc', NULL),
  ('sys.ask.bottleneck', 1, 2, 'ускорить', 'asc', 'как ускорить ресторан'), ('sys.ask.bottleneck', 1, 3, 'быстрее', 'asc', NULL),
  ('sys.ask.bottleneck', 1, 4, 'пропускать', 'asc', 'сколько заказов пропускает за час');

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 470 AND 473;
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('sys_timing', 'sys_speedup', 'sys_synth', 'sys_synth_missing');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 470, 'kind = sys_timing', 'out:sys_timing', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 471, 'kind = sys_speedup', 'out:sys_speedup', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 472, 'kind = sys_synth', 'out:sys_synth', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 473, 'kind = sys_synth_missing', 'out:sys_synth_missing', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'sys_timing', 1, 'w:По', '', 'req', 'По времени узкое место — кассир: 50 секунд на заказ'),
  ('ru', 'sys_timing', 2, 'w:времени', '', 'req', NULL),
  ('ru', 'sys_timing', 3, 'w:узкое', '', 'req', NULL),
  ('ru', 'sys_timing', 4, 'w:место', '', 'req', NULL),
  ('ru', 'sys_timing', 5, 'p:—', '', 'req', NULL),
  ('ru', 'sys_timing', 6, 's:what', '', 'req', NULL),
  ('ru', 'sys_speedup', 1, 'w:Чтобы', '', 'req', 'Чтобы ускорить: разделить шаги кассира между двумя людьми'),
  ('ru', 'sys_speedup', 2, 'w:ускорить', '', 'req', NULL),
  ('ru', 'sys_speedup', 3, 'p::', '', 'req', NULL),
  ('ru', 'sys_speedup', 4, 's:how', '', 'req', NULL),
  ('ru', 'sys_synth', 1, 'w:Из', '', 'req', 'Из того, что есть на месте: электричество — электросеть; вода — водоканал'),
  ('ru', 'sys_synth', 2, 'w:того', '', 'req', NULL),
  ('ru', 'sys_synth', 3, 'p:,', '', 'req', NULL),
  ('ru', 'sys_synth', 4, 'w:что', '', 'req', NULL),
  ('ru', 'sys_synth', 5, 'w:есть', '', 'req', NULL),
  ('ru', 'sys_synth', 6, 's:where', '', 'req', NULL),
  ('ru', 'sys_synth', 7, 'p::', '', 'req', NULL),
  ('ru', 'sys_synth', 8, 's:pairs', '', 'req', NULL),
  ('ru', 'sys_synth_missing', 1, 'w:Не', '', 'req', 'Не нашла на месте: вывоз отходов — это нужно организовать'),
  ('ru', 'sys_synth_missing', 2, 'w:нашла', '', 'req', NULL),
  ('ru', 'sys_synth_missing', 3, 'w:на', '', 'req', NULL),
  ('ru', 'sys_synth_missing', 4, 'w:месте', '', 'req', NULL),
  ('ru', 'sys_synth_missing', 5, 'p::', '', 'req', NULL),
  ('ru', 'sys_synth_missing', 6, 's:list', '', 'req', NULL),
  ('ru', 'sys_synth_missing', 7, 'p:—', '', 'req', NULL),
  ('ru', 'sys_synth_missing', 8, 'w:это', '', 'req', NULL),
  ('ru', 'sys_synth_missing', 9, 'w:нужно', '', 'req', NULL),
  ('ru', 'sys_synth_missing', 10, 'w:организовать', '', 'req', NULL);

-- Модель в модели. Сеть ресторанов быстрого питания: офис задаёт модель, рестораны её повторяют.
DELETE FROM rita_org_contains WHERE source = 'kb:96-brain-systems';
REPLACE INTO rita_org_model (id, title_ru, goal_ru, source) VALUES
  ('org:fastfood_chain', 'сеть ресторанов быстрого питания', 'повторять одну модель ресторана во многих местах так, чтобы везде было одинаково', 'kb:96-brain-systems');
REPLACE INTO rita_org_role (model, role, func, ord, required, title_ru, performer, source) VALUES
  ('org:fastfood_chain', 'standards', 'memory', 1, 1, 'офис стандартов и инструкций', 'obj:human', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'training', 'care', 2, 1, 'обучение персонала', 'obj:human', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'supply', 'energy', 3, 1, 'единые поставки', NULL, 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'brand', 'info', 4, 0, 'марка и реклама', NULL, 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'control', 'control', 5, 1, 'проверка качества', 'obj:human', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'restaurant', 'work', 6, 1, 'рестораны', NULL, 'kb:96-brain-systems');
REPLACE INTO rita_org_step (model, n, role, action_ru, gives_ru, source) VALUES
  ('org:fastfood_chain', 1, 'standards', 'пишет модель ресторана — роли, поток и инструкции', 'модель', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 2, 'training', 'учит людей каждого ресторана этой модели', 'обученных людей', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 3, 'supply', 'возит во все рестораны одинаковые продукты', 'продукты', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 4, 'restaurant', 'работают по модели и делают одинаковые бургеры', 'выручку', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 5, 'control', 'проверяет, что везде одинаково', 'замечания', 'kb:96-brain-systems');
REPLACE INTO rita_org_contains (model, sub, many, source) VALUES
  ('org:fastfood_chain', 'org:fastfood', 1, 'kb:96-brain-systems'),
  ('org:settlement', 'org:fastfood', 1, 'kb:96-brain-systems'),
  ('org:settlement', 'org:court', 0, 'kb:96-brain-systems');
REPLACE INTO rita_org_report (model, role, boss, source) VALUES
  ('org:fastfood_chain', 'training', 'standards', 'kb:96-brain-systems'), ('org:fastfood_chain', 'supply', 'standards', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'control', 'standards', 'kb:96-brain-systems'), ('org:fastfood_chain', 'restaurant', 'control', 'kb:96-brain-systems');
REPLACE INTO rita_org_need (model, need, title_ru, genus, ord, source) VALUES
  ('org:fastfood_chain', 'premises', 'помещения для ресторанов и офиса', 'obj:house|obj:apartment_building|obj:building', 1, 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'roads', 'дороги для единых поставок', 'obj:street|obj:road', 2, 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'people', 'люди на роли', 'people', 3, 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'food', 'продукты', 'obj:market|obj:shop', 4, 'kb:96-brain-systems');

DELETE FROM rita_order WHERE version = 1 AND tbl = 'sys.ask.network';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.network', 1, 1, 'сеть', 'asc', 'сеть Макдональдс — система выше ресторана'), ('sys.ask.network', 1, 2, 'франшиза', 'asc', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 474 AND 475;
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('sys_inner', 'sys_outer');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 474, 'kind = sys_inner', 'out:sys_inner', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 475, 'kind = sys_outer', 'out:sys_outer', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'sys_inner', 1, 'w:Это', '', 'req', 'Это система систем: внутри — ресторан быстрого питания, повторяется многократно'),
  ('ru', 'sys_inner', 2, 'w:система', '', 'req', NULL),
  ('ru', 'sys_inner', 3, 'w:систем', '', 'req', NULL),
  ('ru', 'sys_inner', 4, 'p::', '', 'req', NULL),
  ('ru', 'sys_inner', 5, 'w:внутри', '', 'req', NULL),
  ('ru', 'sys_inner', 6, 'p:—', '', 'req', NULL),
  ('ru', 'sys_inner', 7, 's:list', '', 'req', NULL),
  ('ru', 'sys_outer', 1, 'w:Уровнем', '', 'req', 'Уровнем выше: сеть ресторанов быстрого питания и поселение'),
  ('ru', 'sys_outer', 2, 'w:выше', '', 'req', NULL),
  ('ru', 'sys_outer', 3, 'p::', '', 'req', NULL),
  ('ru', 'sys_outer', 4, 's:list', '', 'req', NULL);

-- Связи уровней: что сеть и город дают ресторану и суду и что получают назад.
DELETE FROM rita_org_link WHERE source = 'kb:96-brain-systems';
REPLACE INTO rita_org_link (model, sub, dir, ord, what_ru, source) VALUES
  ('org:fastfood_chain', 'org:fastfood', 'down', 1, 'модель ресторана и стандарты', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'org:fastfood', 'down', 2, 'обучение людей', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'org:fastfood', 'down', 3, 'единые продукты', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'org:fastfood', 'down', 4, 'марка, которую знают покупатели', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'org:fastfood', 'up', 1, 'доля выручки', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'org:fastfood', 'up', 2, 'отчёты', 'kb:96-brain-systems'),
  ('org:fastfood_chain', 'org:fastfood', 'up', 3, 'соблюдение стандартов', 'kb:96-brain-systems'),
  ('org:settlement', 'org:fastfood', 'down', 1, 'снабжение — свет, вода, тепло', 'kb:96-brain-systems'),
  ('org:settlement', 'org:fastfood', 'down', 2, 'работники и покупатели', 'kb:96-brain-systems'),
  ('org:settlement', 'org:fastfood', 'down', 3, 'дороги и порядок', 'kb:96-brain-systems'),
  ('org:settlement', 'org:fastfood', 'up', 1, 'налоги', 'kb:96-brain-systems'),
  ('org:settlement', 'org:fastfood', 'up', 2, 'рабочие места', 'kb:96-brain-systems'),
  ('org:settlement', 'org:fastfood', 'up', 3, 'еда для жителей', 'kb:96-brain-systems'),
  ('org:settlement', 'org:court', 'down', 1, 'законы и помещение', 'kb:96-brain-systems'),
  ('org:settlement', 'org:court', 'down', 2, 'дела жителей', 'kb:96-brain-systems'),
  ('org:settlement', 'org:court', 'up', 1, 'справедливые решения и порядок', 'kb:96-brain-systems');

DELETE FROM rita_order WHERE version = 1 AND tbl IN ('sys.ask.link', 'sys.give_verbs');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.link', 1, 1, 'давать', 'asc', 'что сеть даёт ресторану'), ('sys.ask.link', 1, 2, 'получать', 'asc', NULL),
  ('sys.ask.link', 1, 3, 'отдавать', 'asc', NULL), ('sys.ask.link', 1, 4, 'связывать', 'asc', 'что связывает сеть и ресторан'),
  ('sys.ask.link', 1, 5, 'зачем', 'asc', 'зачем ресторану сеть'),
  ('sys.give_verbs', 1, 1, 'давать', 'asc', 'сеть даёт ресторанам продукты'), ('sys.give_verbs', 1, 2, 'отдавать', 'asc', NULL),
  ('sys.give_verbs', 1, 3, 'передавать', 'asc', NULL), ('sys.give_verbs', 1, 4, 'платить', 'asc', NULL),
  ('sys.give_verbs', 1, 5, 'поставлять', 'asc', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 476;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'sys_link';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 476, 'kind = sys_link', 'out:sys_link', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'sys_link', 1, 's:giver', 'cap', 'req', 'Сеть ресторанов быстрого питания даёт ресторану быстрого питания: обучение людей'),
  ('ru', 'sys_link', 2, 'w:даёт', '', 'req', NULL),
  ('ru', 'sys_link', 3, 's:receiver', '', 'req', NULL),
  ('ru', 'sys_link', 4, 'p::', '', 'req', NULL),
  ('ru', 'sys_link', 5, 's:list', '', 'req', NULL);

-- «Сеть» (предприятий): без понятия слово правилось как опечатка «сесть».
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:business_network', 'object', 'сеть', '', '', 'f', 'kb', 'kb:96-brain-systems', 'kb', 'сеть предприятий: офис и много одинаковых точек');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:business_network', 'is_a', 'obj:enterprise', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb');
REPLACE INTO rita_sense (lemma, n, concept, class, register, lang, status, source, note_ru) VALUES
  ('сеть', 1, 'obj:business_network', 'object', 'common', 'ru', 'kb', 'kb:96-brain-systems', NULL);

-- Род действий — довод значения по роли: «жарит рыбу» — рыба, которую готовят (жарить — способ готовить).
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('act:fry', 'action', 'жарить', '', '', NULL, 'kb', 'kb:96-brain-systems', 'kb', 'готовить на огне в масле');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('act:fry', 'is_a', 'act:cook_food', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('act:boil', 'is_a', 'act:cook_food', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('act:bake', 'is_a', 'act:cook_food', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb');


-- Совместное назначение: ситуации, где вещи работают вместе, и занятия в них.
DELETE FROM rita_together WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_together_part WHERE source = 'kb:96-brain-systems';
DELETE FROM rita_together_act WHERE source = 'kb:96-brain-systems';
REPLACE INTO rita_together (id, frame_ru, source) VALUES
  ('tog:sit_at_table', 'человек сидит на стуле за столом', 'kb:96-brain-systems'),
  ('tog:cook', 'на доске ножом нарезают продукты, в кастрюле на плите их варят', 'kb:96-brain-systems'),
  ('tog:eat', 'за столом едят из тарелки ложкой и вилкой, режут ножом', 'kb:96-brain-systems'),
  ('tog:computer', 'за компьютером печатают на клавиатуре, водят мышью и смотрят на экран', 'kb:96-brain-systems'),
  ('tog:drive', 'автомобиль едет по дороге', 'kb:96-brain-systems'),
  ('tog:read', 'за столом при лампе читают книгу', 'kb:96-brain-systems');
REPLACE INTO rita_together_part (scene, concept, role_ru, source) VALUES
  ('tog:sit_at_table', 'obj:chair', 'на чём сидят', 'kb:96-brain-systems'), ('tog:sit_at_table', 'obj:table', 'за чем сидят', 'kb:96-brain-systems'),
  ('tog:cook', 'obj:stove', 'на чём варят', 'kb:96-brain-systems'), ('tog:cook', 'obj:pot', 'в чём варят', 'kb:96-brain-systems'),
  ('tog:cook', 'obj:knife', 'чем нарезают', 'kb:96-brain-systems'), ('tog:cook', 'obj:cutting_board', 'на чём нарезают', 'kb:96-brain-systems'),
  ('tog:eat', 'obj:table', 'за чем едят', 'kb:96-brain-systems'), ('tog:eat', 'obj:plate', 'из чего едят', 'kb:96-brain-systems'),
  ('tog:eat', 'obj:spoon', 'чем едят', 'kb:96-brain-systems'), ('tog:eat', 'obj:fork', 'чем едят', 'kb:96-brain-systems'),
  ('tog:eat', 'obj:knife', 'чем режут', 'kb:96-brain-systems'),
  ('tog:computer', 'obj:computer', 'что работает', 'kb:96-brain-systems'), ('tog:computer', 'obj:keyboard', 'чем печатают', 'kb:96-brain-systems'),
  ('tog:computer', 'obj:computer_mouse', 'чем указывают', 'kb:96-brain-systems'), ('tog:computer', 'obj:screen', 'на что смотрят', 'kb:96-brain-systems'),
  ('tog:drive', 'obj:car', 'что едет', 'kb:96-brain-systems'), ('tog:drive', 'obj:road', 'по чему едут', 'kb:96-brain-systems'),
  ('tog:read', 'obj:book', 'что читают', 'kb:96-brain-systems'), ('tog:read', 'obj:lamp', 'что светит', 'kb:96-brain-systems'),
  ('tog:read', 'obj:table', 'за чем читают', 'kb:96-brain-systems');
REPLACE INTO rita_together_act (scene, ord, act_ru, source) VALUES
  ('tog:sit_at_table', 1, 'поесть', 'kb:96-brain-systems'), ('tog:sit_at_table', 2, 'выполнить задание', 'kb:96-brain-systems'),
  ('tog:sit_at_table', 3, 'поработать или поиграть за компьютером', 'kb:96-brain-systems'),
  ('tog:sit_at_table', 4, 'посидеть с семьёй', 'kb:96-brain-systems'), ('tog:sit_at_table', 5, 'провести переговоры', 'kb:96-brain-systems'),
  ('tog:cook', 1, 'приготовить еду', 'kb:96-brain-systems'), ('tog:cook', 2, 'сварить суп', 'kb:96-brain-systems'),
  ('tog:eat', 1, 'позавтракать, пообедать или поужинать', 'kb:96-brain-systems'),
  ('tog:computer', 1, 'работать', 'kb:96-brain-systems'), ('tog:computer', 2, 'учиться', 'kb:96-brain-systems'), ('tog:computer', 3, 'играть', 'kb:96-brain-systems'),
  ('tog:drive', 1, 'ездить на работу', 'kb:96-brain-systems'), ('tog:drive', 2, 'перевозить грузы', 'kb:96-brain-systems'), ('tog:drive', 3, 'путешествовать', 'kb:96-brain-systems'),
  ('tog:read', 1, 'читать вечером', 'kb:96-brain-systems'), ('tog:read', 2, 'учиться', 'kb:96-brain-systems');

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 477;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'together';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 477, 'kind = together', 'out:together', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'together', 1, 'w:По', '', 'req', 'По назначению они работают вместе: человек сидит на стуле за столом, чтобы поесть, поработать'),
  ('ru', 'together', 2, 'w:назначению', '', 'req', NULL),
  ('ru', 'together', 3, 'w:они', '', 'req', NULL),
  ('ru', 'together', 4, 'w:работают', '', 'req', NULL),
  ('ru', 'together', 5, 'w:вместе', '', 'req', NULL),
  ('ru', 'together', 6, 'p::', '', 'req', NULL),
  ('ru', 'together', 7, 's:frame', '', 'req', NULL),
  ('ru', 'together', 8, 'p:,', '', 'req', NULL),
  ('ru', 'together', 9, 'w:чтобы', '', 'req', NULL),
  ('ru', 'together', 10, 's:acts', '', 'req', NULL);

-- Учёба ситуаций совместного назначения из рассказа: роль вещи — по предлогу и падежу; глаголы положения — не занятия.
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('together.roles', 'together.pose_verbs');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('together.roles', 1, 1, 'на|prep', 'на чём', 'сидит на стуле'), ('together.roles', 1, 2, 'за|ins', 'за чем', 'за партой'),
  ('together.roles', 1, 3, '|ins', 'чем', 'пишет ручкой'), ('together.roles', 1, 4, 'в|prep', 'в чём', 'в тетради'),
  ('together.roles', 1, 5, 'из|gen', 'из чего', 'ест из тарелки'), ('together.roles', 1, 6, 'по|dat', 'по чему', 'едет по дороге'),
  ('together.roles', 1, 7, 'с|ins', 'с чем', NULL), ('together.roles', 1, 8, 'под|ins', 'под чем', NULL),
  ('together.roles', 1, 9, 'у|gen', 'у чего', NULL), ('together.roles', 1, 10, 'перед|ins', 'перед чем', NULL),
  ('together.pose_verbs', 1, 1, 'сидеть', 'asc', 'положение, а не занятие'), ('together.pose_verbs', 1, 2, 'стоять', 'asc', NULL),
  ('together.pose_verbs', 1, 3, 'лежать', 'asc', NULL), ('together.pose_verbs', 1, 4, 'находиться', 'asc', NULL),
  ('together.pose_verbs', 1, 5, 'быть', 'asc', NULL), ('together.pose_verbs', 1, 6, 'висеть', 'asc', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 478;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'learned_together';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 478, 'kind = learned_together', 'out:learned_together', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'learned_together', 1, 'w:Запомнила', '', 'req', 'Запомнила, как вещи работают вместе: парта, стул, ручка и тетрадь — чтобы писать'),
  ('ru', 'learned_together', 2, 'p:,', '', 'req', NULL),
  ('ru', 'learned_together', 3, 'w:как', '', 'req', NULL),
  ('ru', 'learned_together', 4, 'w:вещи', '', 'req', NULL),
  ('ru', 'learned_together', 5, 'w:работают', '', 'req', NULL),
  ('ru', 'learned_together', 6, 'w:вместе', '', 'req', NULL),
  ('ru', 'learned_together', 7, 'p::', '', 'req', NULL),
  ('ru', 'learned_together', 8, 's:parts', '', 'req', NULL),
  ('ru', 'learned_together', 9, 'p:—', '', 'req', NULL),
  ('ru', 'learned_together', 10, 'w:чтобы', '', 'req', NULL),
  ('ru', 'learned_together', 11, 's:acts', '', 'req', NULL);

-- Слой признаков (D-185l): прилагательное — довод значения многозначного слова.
-- feature.sphere_root — корни картины мира и сфера: вещи и природа, живое, мир понятий, внутренний мир, общество;
--   у понятия — все сферы корней на пути вверх (язык-орган — живое и вещь природы).
-- feature.sphere_adj — признак, который бывает только у одной сферы: «шершавый» — у вещи, «английский» — у понятия.
-- feature.adj_rule — производное прилагательное: суффикс → часть речи и окончания основы («шерстяной» — шерсть).
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('feature.sphere_root', 'feature.sphere_adj', 'feature.adj_rule');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('feature.sphere_root', 1, 1, 'obj:artifact', 'material', 'вещи, сделанные человеком'),
  ('feature.sphere_root', 1, 2, 'obj:matter', 'material', 'вещество'),
  ('feature.sphere_root', 1, 3, 'obj:living_nature', 'living', 'живая природа: тела и органы; она же — вещи природы'),
  ('feature.sphere_root', 1, 4, 'obj:nature', 'material', NULL),
  ('feature.sphere_root', 1, 5, 'obj:notion', 'idea', 'понятия'),
  ('feature.sphere_root', 1, 6, 'obj:idea_world', 'idea', NULL),
  ('feature.sphere_root', 1, 7, 'obj:inner_world', 'inner', 'чувства и состояния'),
  ('feature.sphere_root', 1, 8, 'obj:society', 'society', NULL),
  ('feature.sphere_adj', 1, 1, 'шершавый', 'material', 'на ощупь'), ('feature.sphere_adj', 1, 2, 'гладкий', 'material', NULL),
  ('feature.sphere_adj', 1, 3, 'мягкий', 'material', NULL), ('feature.sphere_adj', 1, 4, 'твёрдый', 'material', NULL),
  ('feature.sphere_adj', 1, 5, 'жёсткий', 'material', NULL), ('feature.sphere_adj', 1, 6, 'тёплый', 'material', NULL),
  ('feature.sphere_adj', 1, 7, 'холодный', 'material', NULL), ('feature.sphere_adj', 1, 8, 'горячий', 'material', NULL),
  ('feature.sphere_adj', 1, 9, 'мокрый', 'material', NULL), ('feature.sphere_adj', 1, 10, 'влажный', 'material', NULL),
  ('feature.sphere_adj', 1, 11, 'сухой', 'material', NULL), ('feature.sphere_adj', 1, 12, 'тяжёлый', 'material', NULL),
  ('feature.sphere_adj', 1, 13, 'липкий', 'material', NULL), ('feature.sphere_adj', 1, 14, 'пушистый', 'material', NULL),
  ('feature.sphere_adj', 1, 15, 'колючий', 'material', NULL), ('feature.sphere_adj', 1, 16, 'скользкий', 'material', NULL),
  ('feature.sphere_adj', 1, 17, 'прозрачный', 'material', 'на вид'), ('feature.sphere_adj', 1, 18, 'блестящий', 'material', NULL),
  ('feature.sphere_adj', 1, 19, 'ржавый', 'material', NULL), ('feature.sphere_adj', 1, 20, 'красный', 'material', NULL),
  ('feature.sphere_adj', 1, 21, 'синий', 'material', NULL), ('feature.sphere_adj', 1, 22, 'зелёный', 'material', NULL),
  ('feature.sphere_adj', 1, 23, 'жёлтый', 'material', NULL), ('feature.sphere_adj', 1, 24, 'белый', 'material', NULL),
  ('feature.sphere_adj', 1, 25, 'чёрный', 'material', NULL), ('feature.sphere_adj', 1, 26, 'розовый', 'material', NULL),
  ('feature.sphere_adj', 1, 27, 'толстый', 'material', 'по размеру'), ('feature.sphere_adj', 1, 28, 'тонкий', 'material', NULL),
  ('feature.sphere_adj', 1, 29, 'круглый', 'material', 'по форме'), ('feature.sphere_adj', 1, 30, 'квадратный', 'material', NULL),
  ('feature.sphere_adj', 1, 31, 'английский', 'idea', 'язык, народ, культура'), ('feature.sphere_adj', 1, 32, 'русский', 'idea', NULL),
  ('feature.sphere_adj', 1, 33, 'немецкий', 'idea', NULL), ('feature.sphere_adj', 1, 34, 'французский', 'idea', NULL),
  ('feature.sphere_adj', 1, 35, 'китайский', 'idea', NULL), ('feature.sphere_adj', 1, 36, 'испанский', 'idea', NULL),
  ('feature.sphere_adj', 1, 37, 'иностранный', 'idea', NULL), ('feature.sphere_adj', 1, 38, 'родной', 'idea', NULL),
  ('feature.sphere_adj', 1, 39, 'государственный', 'idea', NULL), ('feature.sphere_adj', 1, 40, 'письменный', 'idea', NULL),
  ('feature.sphere_adj', 1, 41, 'устный', 'idea', NULL), ('feature.sphere_adj', 1, 42, 'научный', 'idea', NULL),
  ('feature.sphere_adj', 1, 43, 'литературный', 'idea', NULL), ('feature.sphere_adj', 1, 44, 'разговорный', 'idea', NULL),
  ('feature.sphere_adj', 1, 45, 'простой', 'idea', 'простое предложение'), ('feature.sphere_adj', 1, 46, 'сложный', 'idea', NULL),
  ('feature.sphere_adj', 1, 47, 'вопросительный', 'idea', NULL), ('feature.sphere_adj', 1, 48, 'повествовательный', 'idea', NULL),
  ('feature.sphere_adj', 1, 49, 'восклицательный', 'idea', NULL), ('feature.sphere_adj', 1, 50, 'душевный', 'inner', 'душевные силы'),
  ('feature.sphere_adj', 1, 51, 'живой', 'living', 'живая ткань'), ('feature.sphere_adj', 1, 52, 'выгодный', 'society', 'выгодное предложение — рынок'),
  ('feature.adj_rule', 1, 1, 'еный', 'VERB:ить', 'жареный — тот, который жарят'),
  ('feature.adj_rule', 1, 2, 'ёный', 'VERB:ить', 'варёный'),
  ('feature.adj_rule', 1, 3, 'енный', 'VERB:ить', 'копчённый, сушенный'),
  ('feature.adj_rule', 1, 4, 'анный', 'VERB:ать', 'писанный'),
  ('feature.adj_rule', 1, 5, 'ающий', 'VERB:ать', 'летающий — тот, который летает'),
  ('feature.adj_rule', 1, 6, 'яющий', 'VERB:ять', NULL),
  ('feature.adj_rule', 1, 7, 'ящий', 'VERB:ить|еть', 'режущий'),
  ('feature.adj_rule', 1, 8, 'ащий', 'VERB:ить|ать|еть', NULL),
  ('feature.adj_rule', 1, 20, 'ующий', 'VERB:овать|евать', 'рисующий'),
  ('feature.adj_rule', 1, 21, 'вший', 'VERB:ть', 'упавший'),
  ('feature.adj_rule', 1, 22, 'емый', 'VERB:ать|ять|еть', 'читаемый'),
  ('feature.adj_rule', 1, 23, 'имый', 'VERB:ить|еть', 'видимый'),
  ('feature.adj_rule', 1, 9, 'янный', 'NOUN:о|а', 'деревянный — из дерева'),
  ('feature.adj_rule', 1, 10, 'яной', 'NOUN:ь|а', 'шерстяной — из шерсти'),
  ('feature.adj_rule', 1, 11, 'яный', 'NOUN:а|ь', 'глиняный'),
  ('feature.adj_rule', 1, 12, 'аный', 'NOUN:а', 'кожаный'),
  ('feature.adj_rule', 1, 13, 'овый', 'NOUN:|а', 'фруктовый'),
  ('feature.adj_rule', 1, 14, 'овой', 'NOUN:|а', NULL),
  ('feature.adj_rule', 1, 15, 'евый', 'NOUN:ь|й|я', NULL),
  ('feature.adj_rule', 1, 16, 'ский', 'NOUN:е|о|а|', 'морской — от моря'),
  ('feature.adj_rule', 1, 17, 'ской', 'NOUN:е|о|а|', NULL),
  ('feature.adj_rule', 1, 18, 'ный', 'NOUN:а|о|ь|', 'рыбный, водный'),
  ('feature.adj_rule', 1, 19, 'ной', 'NOUN:а|о|ь|', 'лесной');

-- Что с вещью делают (D-187l): связь undergoes — вещь, над которой совершают действие (дополнение «кого? что?»,
-- страдательное причастие). «Нарезанная рыба» — еда: еду режут. Наследуется от рода к виду.
REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES
  ('undergoes', 26, 1, 0, 'с ним делают', 'Действие над вещью: еду режут и моют, металл плавят и куют. Довод значения по дополнению.');
DELETE FROM rita_relation WHERE rel = 'undergoes' AND source = 'kb:96-brain-systems';
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food', 'undergoes', 'act:cut', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:food', 'undergoes', 'act:wash', NULL, 2, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:food', 'undergoes', 'act:cook_food', NULL, 3, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:food', 'undergoes', 'act:store', NULL, 4, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:food_product', 'undergoes', 'act:sell', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:material', 'undergoes', 'act:cut', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:material', 'undergoes', 'act:process', NULL, 2, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:material', 'undergoes', 'act:measure', NULL, 3, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:metal', 'undergoes', 'act:melt', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:metal', 'undergoes', 'act:forge', NULL, 2, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:metal', 'undergoes', 'act:weld', NULL, 3, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:clothing', 'undergoes', 'act:sew', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:clothing', 'undergoes', 'act:wash', NULL, 2, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:artifact', 'undergoes', 'act:repair', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:artifact', 'undergoes', 'act:make_things', NULL, 2, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:book', 'undergoes', 'act:read', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:text', 'undergoes', 'act:read', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:text', 'undergoes', 'act:write', NULL, 2, 'kb', 'kb:96-brain-systems', 'kb');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 483;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'learned_undergoes';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 483, 'kind = learned_undergoes', 'out:learned_undergoes', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'learned_undergoes', 1, 'c:theme', 'case=acc cap num=count', 'req', 'Рыбу жарят; мышей ловят'),
  ('ru', 'learned_undergoes', 2, 'x:verb', 'gram=3p', 'req', NULL);

-- Вопросы о том, что с вещью делают (D-188l): «что жарят?», «что можно резать?», «что делают с рыбой?».
DELETE FROM rita_branch WHERE version = 1 AND ((tbl = 'think.query' AND n = 163) OR (tbl = 'speak.construction' AND n IN (493, 503, 513, 523)));
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('und_what', 'und_what_none', 'und_with', 'und_with_none');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 163, 'has(und_ask)', 'out:undergo', NULL, 'что жарят? что можно резать? что делают с рыбой? — связь undergoes', 'human', NULL),
  ('speak.construction', 1, 493, 'kind = und_what', 'out:und_what', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 503, 'kind = und_what_none', 'out:und_what_none', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 513, 'kind = und_with', 'out:und_with', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 523, 'kind = und_with_none', 'out:und_with_none', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'und_what', 1, 'x:verb', 'gram=3p cap', 'req', 'Жарят рыбу'),
  ('ru', 'und_what', 2, 'l:items', 'case=acc', 'req', NULL),
  ('ru', 'und_what_none', 1, 'w:пока', 'cap', 'req', 'Пока не знаю, что жарят'),
  ('ru', 'und_what_none', 2, 'w:не', '', 'req', NULL),
  ('ru', 'und_what_none', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'und_what_none', 4, 'p:,', '', 'req', NULL),
  ('ru', 'und_what_none', 5, 'w:что', '', 'req', NULL),
  ('ru', 'und_what_none', 6, 'x:verb', 'gram=3p', 'req', NULL),
  ('ru', 'und_with', 1, 'c:theme', 'case=acc cap', 'req', 'Рыбу жарят, режут и моют'),
  ('ru', 'und_with', 2, 's:verbs', '', 'req', NULL),
  ('ru', 'und_with_none', 1, 'w:пока', 'cap', 'req', 'Пока не знаю, что делают с рыбой'),
  ('ru', 'und_with_none', 2, 'w:не', '', 'req', NULL),
  ('ru', 'und_with_none', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'und_with_none', 4, 'p:,', '', 'req', NULL),
  ('ru', 'und_with_none', 5, 'w:что', '', 'req', NULL),
  ('ru', 'und_with_none', 6, 'w:делают', '', 'req', NULL),
  ('ru', 'und_with_none', 7, 'w:с', '', 'req', NULL),
  ('ru', 'und_with_none', 8, 'c:theme', 'case=ins', 'req', NULL);

-- «Что делают в школе?» (D-189l): для чего место, кто там работает и что делает, порядок работы заведения.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (533, 543, 553, 563);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('place_acts', 'place_workers', 'place_flow', 'und_place_none');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 533, 'kind = place_acts', 'out:place_acts', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 543, 'kind = place_workers', 'out:place_workers', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 553, 'kind = place_flow', 'out:place_flow', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 563, 'kind = und_place_none', 'out:und_place_none', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'place_acts', 1, 's:where', '', 'req', 'В школе учатся'),
  ('ru', 'place_acts', 2, 's:verbs', '', 'req', NULL),
  ('ru', 'place_workers', 1, 'w:там', 'cap', 'req', 'Там учитель учит'),
  ('ru', 'place_workers', 2, 's:list', '', 'req', NULL),
  ('ru', 'place_flow', 1, 'w:работа', 'cap', 'req', 'Работа идёт по порядку: кассир принимает заказ → …'),
  ('ru', 'place_flow', 2, 'w:идёт', '', 'req', NULL),
  ('ru', 'place_flow', 3, 'w:по', '', 'req', NULL),
  ('ru', 'place_flow', 4, 'w:порядку', '', 'req', NULL),
  ('ru', 'place_flow', 5, 'p::', '', 'req', NULL),
  ('ru', 'place_flow', 6, 's:flow', '', 'req', NULL),
  ('ru', 'und_place_none', 1, 'w:пока', 'cap', 'req', 'Пока не знаю, что делают в лесу'),
  ('ru', 'und_place_none', 2, 'w:не', '', 'req', NULL),
  ('ru', 'und_place_none', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'und_place_none', 4, 'p:,', '', 'req', NULL),
  ('ru', 'und_place_none', 5, 'w:что', '', 'req', NULL),
  ('ru', 'und_place_none', 6, 'w:делают', '', 'req', NULL),
  ('ru', 'und_place_none', 7, 's:where', '', 'req', NULL);

-- «Кто живёт в лесу?», «что растёт в лесу?», «кто работает в больнице?» (D-190l): глагол → связь места.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'place.who_verbs';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('place.who_verbs', 1, 1, 'жить', 'lives', 'lives_in и живые части места'), ('place.who_verbs', 1, 2, 'обитать', 'lives', NULL),
  ('place.who_verbs', 1, 3, 'водиться', 'lives', NULL), ('place.who_verbs', 1, 4, 'расти', 'grows', 'только растения'),
  ('place.who_verbs', 1, 5, 'работать', 'works', 'works_in'), ('place.who_verbs', 1, 6, 'трудиться', 'works', NULL);
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (573, 583);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('dwellers', 'dwellers_none');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 573, 'kind = dwellers', 'out:dwellers', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 583, 'kind = dwellers_none', 'out:dwellers_none', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'dwellers', 1, 's:where', '', 'req', 'В лесу живут лось, медведь и белка'),
  ('ru', 'dwellers', 2, 's:vform', '', 'req', NULL),
  ('ru', 'dwellers', 3, 's:list', '', 'req', NULL),
  ('ru', 'dwellers_none', 1, 'w:пока', 'cap', 'req', 'Пока не знаю, кто живёт в океане'),
  ('ru', 'dwellers_none', 2, 'w:не', '', 'req', NULL),
  ('ru', 'dwellers_none', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'dwellers_none', 4, 'p:,', '', 'req', NULL),
  ('ru', 'dwellers_none', 5, 's:qword', '', 'req', NULL),
  ('ru', 'dwellers_none', 6, 's:vform', '', 'req', NULL),
  ('ru', 'dwellers_none', 7, 's:where', '', 'req', NULL);
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 593;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'lives_kinds';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 593, 'kind = lives_kinds', 'out:lives_kinds', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'lives_kinds', 1, 'w:смотря', 'cap', 'req', 'Смотря какой медведь: бурый медведь — в лесу и тайге; белый медведь — в Арктике'),
  ('ru', 'lives_kinds', 2, 'x:какой', 'agree=theme', 'req', 'какой медведь, какая рыба'),
  ('ru', 'lives_kinds', 3, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'lives_kinds', 4, 'p::', '', 'req', NULL),
  ('ru', 'lives_kinds', 5, 's:list', '', 'req', NULL);

-- Клиент учреждения (D-191l): не работает, а приходит за результатом — «стороны дела», «покупатель», «пациент».
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:client', 'object', 'клиент', '', '', 'm', 'kb', 'kb:96-brain-systems', 'kb', 'тот, кто приходит в учреждение за его результатом');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:client', 'is_a', 'obj:human', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb');
REPLACE INTO rita_sense (lemma, n, concept, class, register, lang, status, source, note_ru) VALUES
  ('клиент', 1, 'obj:client', 'object', 'common', 'ru', 'kb', 'kb:96-brain-systems', NULL);
REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES
  ('visits', 27, 1, 0, 'приходит в', 'Клиент места: пациент — в больницу, покупатель — в магазин, ученик — в школу.');
DELETE FROM rita_order WHERE version = 1 AND (tbl = 'org.client_words' OR (tbl = 'place.who_verbs' AND n IN (7, 8, 9)));
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('place.who_verbs', 1, 7, 'приходить', 'visits', 'клиенты: visits и роли-клиенты модели'), ('place.who_verbs', 1, 8, 'ходить', 'visits', NULL),
  ('place.who_verbs', 1, 9, 'обращаться', 'visits', NULL),
  ('org.client_words', 1, 1, 'покупатель', 'asc', 'роль из рассказа — клиент, не работник'), ('org.client_words', 1, 2, 'клиент', 'asc', NULL),
  ('org.client_words', 1, 3, 'посетитель', 'asc', NULL), ('org.client_words', 1, 4, 'пациент', 'asc', NULL),
  ('org.client_words', 1, 5, 'пассажир', 'asc', NULL), ('org.client_words', 1, 6, 'зритель', 'asc', NULL),
  ('org.client_words', 1, 7, 'гость', 'asc', NULL), ('org.client_words', 1, 8, 'заказчик', 'asc', NULL);
DELETE FROM rita_relation WHERE rel = 'visits' AND source = 'kb:96-brain-systems';
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:patient', 'object', 'пациент', '', '', 'm', 'kb', 'kb:96-brain-systems', 'kb', 'тот, кого лечат'),
  ('obj:buyer', 'object', 'покупатель', '', '', 'm', 'kb', 'kb:96-brain-systems', 'kb', 'тот, кто покупает'),
  ('obj:pupil', 'object', 'ученик', '', '', 'm', 'kb', 'kb:96-brain-systems', 'kb', 'тот, кто учится'),
  ('obj:passenger', 'object', 'пассажир', '', '', 'm', 'kb', 'kb:96-brain-systems', 'kb', 'тот, кого везут');
REPLACE INTO rita_sense (lemma, n, concept, class, register, lang, status, source, note_ru) VALUES
  ('пациент', 1, 'obj:patient', 'object', 'common', 'ru', 'kb', 'kb:96-brain-systems', NULL),
  ('покупатель', 1, 'obj:buyer', 'object', 'common', 'ru', 'kb', 'kb:96-brain-systems', NULL),
  ('ученик', 1, 'obj:pupil', 'object', 'common', 'ru', 'kb', 'kb:96-brain-systems', NULL),
  ('пассажир', 1, 'obj:passenger', 'object', 'common', 'ru', 'kb', 'kb:96-brain-systems', NULL);
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:patient', 'is_a', 'obj:client', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:buyer', 'is_a', 'obj:client', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:pupil', 'is_a', 'obj:client', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:passenger', 'is_a', 'obj:client', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:patient', 'visits', 'obj:hospital', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:buyer', 'visits', 'obj:shop', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:buyer', 'visits', 'obj:restaurant', NULL, 2, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:pupil', 'visits', 'obj:school', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:passenger', 'visits', 'obj:station', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:spectator', 'visits', 'obj:theatre', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb');

-- Зачем приходят в место (D-192l): цель клиента — связь comes_for («приходит, чтобы»).
REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES
  ('comes_for', 28, 1, 0, 'приходит, чтобы', 'Цель клиента: пациент — лечиться, покупатель — покупать, ученик — учиться.');
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('act:get_treated', 'action', 'лечиться', '', '', NULL, 'kb', 'kb:96-brain-systems', 'kb', 'получать лечение'),
  ('act:buy', 'action', 'покупать', '', '', NULL, 'kb', 'kb:96-brain-systems', 'kb', 'получать вещь за деньги'),
  ('act:watch', 'action', 'смотреть', '', '', NULL, 'kb', 'kb:96-brain-systems', 'kb', 'смотреть представление');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('act:get_treated', 'is_a', 'act:action', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('act:buy', 'is_a', 'act:action', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('act:watch', 'is_a', 'act:action', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:patient', 'comes_for', 'act:get_treated', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:buyer', 'comes_for', 'act:buy', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:pupil', 'comes_for', 'act:learn', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:passenger', 'comes_for', 'act:ride', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:spectator', 'comes_for', 'act:watch', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (603, 613, 623);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('visit_goal', 'visit_goal_model', 'visit_goal_none');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 603, 'kind = visit_goal', 'out:visit_goal', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 613, 'kind = visit_goal_model', 'out:visit_goal_model', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 623, 'kind = visit_goal_none', 'out:visit_goal_none', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'visit_goal', 1, 's:where', '', 'req', 'В больницу приходят, чтобы лечиться'),
  ('ru', 'visit_goal', 2, 's:vform', '', 'req', NULL),
  ('ru', 'visit_goal', 3, 'p:,', '', 'req', NULL),
  ('ru', 'visit_goal', 4, 'w:чтобы', '', 'req', NULL),
  ('ru', 'visit_goal', 5, 's:goals', '', 'req', NULL),
  ('ru', 'visit_goal_model', 1, 's:where', '', 'req', 'В суд приходят за тем, что он даёт: разбирать дело по закону и выносить решение'),
  ('ru', 'visit_goal_model', 2, 's:vform', '', 'req', NULL),
  ('ru', 'visit_goal_model', 3, 'w:за', '', 'req', NULL),
  ('ru', 'visit_goal_model', 4, 'w:тем', '', 'req', NULL),
  ('ru', 'visit_goal_model', 5, 'p:,', '', 'req', NULL),
  ('ru', 'visit_goal_model', 6, 'w:что', '', 'req', NULL),
  ('ru', 'visit_goal_model', 7, 'w:там', '', 'req', NULL),
  ('ru', 'visit_goal_model', 8, 'w:делают', '', 'req', NULL),
  ('ru', 'visit_goal_model', 9, 'p::', '', 'req', NULL),
  ('ru', 'visit_goal_model', 10, 's:goal', '', 'req', NULL),
  ('ru', 'visit_goal_none', 1, 'w:пока', 'cap', 'req', 'Пока не знаю, зачем приходят в лес'),
  ('ru', 'visit_goal_none', 2, 'w:не', '', 'req', NULL),
  ('ru', 'visit_goal_none', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'visit_goal_none', 4, 'p:,', '', 'req', NULL),
  ('ru', 'visit_goal_none', 5, 'w:зачем', '', 'req', NULL),
  ('ru', 'visit_goal_none', 6, 's:vform', '', 'req', NULL),
  ('ru', 'visit_goal_none', 7, 's:where', '', 'req', NULL);

-- Ради чего ходят в место, из рассказа (D-193l): visited_for — «в лес ходят за грибами», «в музей — чтобы смотреть».
REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES
  ('visited_for', 29, 1, 0, 'туда ходят ради', 'Цель прихода в место: в лес — за грибами, в пекарню — за хлебом.');
DELETE FROM rita_order WHERE version = 1 AND tbl = 'place.who_verbs' AND n IN (10, 11);
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('place.who_verbs', 1, 10, 'приезжать', 'visits', NULL), ('place.who_verbs', 1, 11, 'ездить', 'visits', NULL);
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (633, 643);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('learned_visit', 'visit_told');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 633, 'kind = learned_visit', 'out:learned_visit', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 643, 'kind = visit_told', 'out:visit_told', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'learned_visit', 1, 's:text', '', 'req', 'В пекарню приходят за хлебом (после «Запомнила.»)'),
  ('ru', 'visit_told', 1, 's:text', '', 'req', 'В лес ходят за грибами');

-- «Куда ходят за хлебом?» (D-194l): вопросительное «куда» — направление.
REPLACE INTO rita_lemma (lemma, pos, paradigm, stem, stem_past, gender, anim, aspect, trans, note_ru) VALUES
  ('куда', 'ADV', 'indecl', 'куда', NULL, NULL, NULL, NULL, NULL, 'вопрос о направлении');
REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('куда', 1, 'q:where_to', 'question', 'common', 'kb', 'kb:96-brain-systems', 'куда ходят за хлебом?');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (653, 663);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('place_by_goal', 'place_by_goal_none');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 653, 'kind = place_by_goal', 'out:place_by_goal', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 663, 'kind = place_by_goal_none', 'out:place_by_goal_none', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'place_by_goal', 1, 's:text', '', 'req', 'За хлебом ходят в пекарню'),
  ('ru', 'place_by_goal_none', 1, 'w:пока', 'cap', 'req', 'Пока не знаю, куда ходят за грибами'),
  ('ru', 'place_by_goal_none', 2, 'w:не', '', 'req', NULL),
  ('ru', 'place_by_goal_none', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'place_by_goal_none', 4, 'p:,', '', 'req', NULL),
  ('ru', 'place_by_goal_none', 5, 'w:куда', '', 'req', NULL),
  ('ru', 'place_by_goal_none', 6, 's:vform', '', 'req', NULL),
  ('ru', 'place_by_goal_none', 7, 's:goal', '', 'req', NULL);

-- Следствия в системе (D-195l): потеря роли или части — что выпадет, что встанет, что делать; «зачем роль?».
DELETE FROM rita_order WHERE version = 1 AND tbl = 'sys.ask.loss';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.loss', 1, 1, 'заболеть', 'asc', 'что будет, если кассир заболеет?'), ('sys.ask.loss', 1, 2, 'исчезнуть', 'asc', NULL),
  ('sys.ask.loss', 1, 3, 'уволиться', 'asc', NULL), ('sys.ask.loss', 1, 4, 'пропасть', 'asc', NULL),
  ('sys.ask.loss', 1, 5, 'уйти', 'asc', NULL), ('sys.ask.loss', 1, 6, 'отсутствовать', 'asc', NULL),
  ('sys.ask.loss', 1, 7, 'без', 'asc', 'что будет без печника?'), ('sys.ask.loss', 1, 8, 'погибнуть', 'asc', NULL),
  ('sys.ask.loss', 1, 9, 'вымереть', 'asc', NULL), ('sys.ask.loss', 1, 10, 'потерять', 'asc', NULL);
DELETE FROM rita_order WHERE version = 1 AND tbl = 'sys.ask.bottleneck' AND key_name IN ('очередь', 'долго', 'медленно');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.bottleneck', 1, 13, 'очередь', 'asc', 'длинная очередь — признак узкого места'), ('sys.ask.bottleneck', 1, 23, 'долго', 'asc', NULL),
  ('sys.ask.bottleneck', 1, 33, 'медленно', 'asc', NULL);
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 673;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'sys_text';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 673, 'kind = sys_text', 'out:sys_text', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'sys_text', 1, 's:text', '', 'req', 'Без печника выпадет шаг «печник печёт хлеб»');

-- Выбор из вариантов по цели (D-196l): «что лучше для резки хлеба: нож или пила?».
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 173;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 173, 'has(opt_ask)', 'out:options', NULL, 'что лучше для резки хлеба: нож или пила? — по назначению вариантов', 'human', NULL);
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('act:drive_in', 'action', 'забивать', '', '', NULL, 'kb', 'kb:96-brain-systems', 'kb', 'вбивать ударами: гвозди, колья'),
  ('act:saw_wood', 'action', 'пилить', '', '', NULL, 'kb', 'kb:96-brain-systems', 'kb', 'резать пилой');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('act:drive_in', 'is_a', 'act:strike', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('act:saw_wood', 'is_a', 'act:cut', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:saw', 'used_for', 'act:saw_wood', NULL, 2, 'kb', 'kb:96-brain-systems', 'kb');

-- Процесс от действия (D-197l): «что будет, если нагреть лёд?» — семейство действия: глаголы, подлежащие-причины,
-- ключ объяснения в rita_cause.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'process.family';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('process.family', 1, 1, 'heat', 'verbs=нагреть,нагревать,нагреваться,греть,греться,разогреть,разогревать,разогреваться,подогреть,подогревать,гореть;subj=obj:sun,obj:fire,obj:stove,obj:spring,obj:thaw,obj:energy;note=нагрев', 'нагрев'),
  ('process.family', 1, 2, 'cool', 'verbs=охладить,охлаждать,охлаждаться,остудить,остужать,остывать,заморозить,замораживать;subj=obj:winter,obj:frost,obj:cold;note=охлажд', 'охлаждение');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 183;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 183, 'has(proc_ask)', 'out:process', NULL, 'что будет, если нагреть лёд? — события, вызванные действием этого семейства', 'human', NULL);

-- Задача → цель → средства (D-198l): состояние или желание и цель; основные средства (means) — из данных.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'problem.goal';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('problem.goal', 1, 1, 'сломаться', 'goal=act:repair;say=починить;obj=yes;means=obj:glue', 'сломался стул — починить'),
  ('problem.goal', 1, 2, 'сломать', 'goal=act:repair;say=починить;obj=yes;means=obj:glue', NULL),
  ('problem.goal', 1, 3, 'разбиться', 'goal=act:repair;say=починить;obj=yes;means=obj:glue', NULL),
  ('problem.goal', 1, 4, 'порваться', 'goal=act:sew;say=зашить;obj=yes;means=obj:needle', 'порвалась куртка — зашить'),
  ('problem.goal', 1, 5, 'холодно', 'goal=act:keep_warm;say=согреться;means=obj:clothing,obj:heater', 'мне холодно — согреться'),
  ('problem.goal', 1, 6, 'замёрзнуть', 'goal=act:keep_warm;say=согреться;means=obj:clothing,obj:heater', NULL),
  ('problem.goal', 1, 7, 'мёрзнуть', 'goal=act:keep_warm;say=согреться;means=obj:clothing,obj:heater', NULL),
  ('problem.goal', 1, 8, 'голодный', 'goal=act:eat;say=поесть;means=obj:food', 'хочу есть — поесть'),
  ('problem.goal', 1, 9, 'заболеть', 'goal=act:get_treated;say=вылечиться;service=act:treat_people;means=obj:drug', 'заболел — лечиться'),
  ('problem.goal', 1, 10, 'болеть', 'goal=act:get_treated;say=вылечиться;service=act:treat_people;means=obj:drug', NULL),
  ('problem.goal', 1, 11, 'испачкаться', 'goal=act:wash;say=помыть;obj=yes;means=obj:soap', NULL),
  ('problem.goal', 1, 12, 'грязный', 'goal=act:wash;say=помыть;obj=yes;means=obj:soap', NULL),
  ('problem.goal', 1, 13, 'темно', 'goal=act:light;say=осветить комнату;means=obj:lamp', 'темно — свет'),
  ('problem.goal', 1, 14, 'проголодаться', 'goal=act:eat;say=поесть;means=obj:food', 'и для «хочу есть» — основные средства');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 193;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 193, 'has(prob_ask)', 'out:problem', NULL, 'сломался стул, мне холодно, хочу есть, что делать? — цель и средства', 'human', NULL);
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('act:drink', 'action', 'пить', '', '', NULL, 'kb', 'kb:96-brain-systems', 'kb', 'пить воду, чай, молоко');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('act:drink', 'is_a', 'act:action', NULL, 1, 'kb', 'kb:96-brain-systems', 'kb'),
  ('obj:water', 'used_for', 'act:drink', NULL, 5, 'kb', 'kb:96-brain-systems', 'kb');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('problem.goal', 1, 15, 'жажда', 'goal=act:drink;say=напиться;means=obj:water', 'и для «хочу пить» — вода');

-- Решение из рассказа (D-199l): состояние → действие (solved_by) — «если холодно, надо надеть свитер».
REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES
  ('solved_by', 30, 0, 0, 'решается так', 'Состояние или задача → действие-решение: холодно — надеть свитер.');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 33;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 33, 'has(sol_told)', 'out:problem', NULL, 'если скучно, надо почитать книгу — выученное правило раньше поддержки настроения', 'human', NULL);

-- Сравнение живых и вещей по величине (D-200l): «что больше: слон или мышь?», «кто сильнее: медведь или волк?» — по массе
-- (сила зверя — оценка по массе), «кто быстрее» — по скорости. Масса — после плотности («тяжелее» у материалов).
REPLACE INTO rita_measure_word (word, param, dir, note_ru) VALUES
  ('тяжелее', 'mass', 'more', 'у живых и вещей — масса'), ('легче', 'mass', 'less', NULL),
  ('больше', 'mass', 'more', 'по величине — масса'), ('меньше', 'mass', 'less', NULL),
  ('крупнее', 'mass', 'more', NULL), ('мельче', 'mass', 'less', NULL),
  ('сильнее', 'mass', 'more', 'сила зверя — оценка по массе'), ('слабее', 'mass', 'less', NULL),
  ('быстрее', 'speed', 'more', NULL), ('медленнее', 'speed', 'less', NULL),
  ('длиннее', 'body_length', 'more', NULL), ('дольше', 'lifespan', 'more', 'дольше живёт');
REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:mouse', 'mass', 'масса', 1, 50, 'кг', 'домовая мышь, около двадцати граммов, оценка', 'kb', 'kb:96-brain-systems');
REPLACE INTO rita_lemma (lemma, pos, paradigm, stem, stem_past, gender, anim, aspect, trans, note_ru) VALUES
  ('дольше', 'ADV', 'indecl', 'дольше', NULL, NULL, NULL, NULL, NULL, 'сравнение по времени: дольше живёт'),
  ('крупнее', 'ADV', 'indecl', 'крупнее', NULL, NULL, NULL, NULL, NULL, NULL),
  ('медленнее', 'ADV', 'indecl', 'медленнее', NULL, NULL, NULL, NULL, NULL, NULL);

-- План для цели без рассказанных шагов (D-201l): шаблон шагов, места заполняются из картины мира.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'plan.template';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.template', 1, 1, 'act:repair', 'осмотреть {obj_acc} и найти, что сломалось: {parts}|приготовить {means}|починить или заменить сломанную часть|проверить, что {obj} снова цел и можно {use}', 'как починить'),
  ('plan.template', 1, 2, 'act:sew', 'вдеть нитку в иглу и завязать узелок|сложить края дыры|зашить мелкими стежками|закрепить нитку узлом и обрезать', 'как зашить'),
  ('plan.template', 1, 3, 'act:wash', 'намочить {obj_acc} водой|намылить: поможет {means_nom}|потереть и смыть водой|вытереть насухо', 'как помыть'),
  ('plan.template', 1, 4, 'act:keep_warm', 'надеть тёплую одежду|выпить горячего чая|включить обогреватель или укрыться пледом', 'как согреться'),
  ('plan.template', 1, 5, 'act:cut', 'положить {obj_acc} на доску|взять нож за рукоять|резать от себя, придерживая пальцы', 'как нарезать');

-- Спряжение «печь» (глагол) — в большом словаре неверно («пеет») (D-202l).
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('печь', '1s', 'пеку', 'verb'), ('печь', '2s', 'печёшь', 'verb'), ('печь', '3s', 'печёт', 'verb'),
  ('печь', '1p', 'печём', 'verb'), ('печь', '2p', 'печёте', 'verb'), ('печь', '3p', 'пекут', 'verb');
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('sys.ask.after', 'sys.ask.before', 'sys.ask.count');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.after', 1, 1, 'после', 'asc', 'кто работает после пекаря?'), ('sys.ask.after', 1, 2, 'следом', 'asc', NULL),
  ('sys.ask.before', 1, 1, 'перед', 'asc', 'кто работает перед продавцом?'), ('sys.ask.before', 1, 2, 'до', 'asc', NULL),
  ('sys.ask.count', 1, 1, 'сколько', 'asc', 'сколько ролей в пекарне?');

-- О себе (D-203l): «чему ты хочешь научиться?» — своя очередь нового; «что делать, если не знаешь?» — свой способ.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'self.strategy';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('self.strategy', 1, 1, 'honest', 'asc', 'честно скажу, что пока не знаю'),
  ('self.strategy', 1, 2, 'queue', 'asc', 'запишу вопрос в свою очередь нового'),
  ('self.strategy', 1, 3, 'ask', 'asc', 'спрошу тебя или попрошу рассказать по шагам'),
  ('self.strategy', 1, 4, 'research', 'asc', 'поищу сама и покажу источник — статью, цитату и ссылку'),
  ('self.strategy', 1, 5, 'confirm', 'asc', 'а запомню, когда ты подтвердишь');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 203;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 203, 'has(self_gap)', 'out:self_gaps', NULL, 'чему ты хочешь научиться? что делать, если не знаешь ответа? — своя очередь нового и свой способ', 'human', NULL),
  ('think.query', 1, 202, 'has(self_books)', 'out:self_books', NULL, 'что ты прочитала? откуда ты это знаешь? — полка книг и источники ответа (D-311r)', 'human', NULL);

-- Результат действия (D-204l): «что будет, если надеть куртку?» — куртка служит, чтобы греть: станет теплее.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'act.result';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('act.result', 1, 1, 'act:keep_warm', 'asc', 'станет теплее'), ('act.result', 1, 2, 'act:light', 'asc', 'станет светло'),
  ('act.result', 1, 3, 'act:wash', 'asc', 'станет чисто'), ('act.result', 1, 4, 'act:clean', 'asc', 'станет чисто'),
  ('act.result', 1, 5, 'act:cut', 'asc', 'получатся части'), ('act.result', 1, 6, 'act:repair', 'asc', 'вещь снова будет служить'),
  ('act.result', 1, 7, 'act:drink', 'asc', 'жажда пройдёт'), ('act.result', 1, 8, 'act:eat', 'asc', 'голод пройдёт');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('process.family', 1, 3, 'wet', 'verbs=намочить,мочить,смочить,смачивать,залить,заливать,полить,поливать,попадать,попасть;subj=obj:water,obj:rain,obj:acid_rain;subjverbs=попадать,попасть,смачивать,смочить,выпадать,выпасть,идти,литься,течь,заливать;note=влаг', 'намокание (D-205l)'),
  ('process.family', 1, 4, 'hit', 'verbs=ударить,ударять,ударяться,удариться,стукнуть,стучать;subj=obj:hammer;note=удар', 'удар (D-205l)');

-- Рост числа вида (D-209l): «что будет, если волков станет больше?».
DELETE FROM rita_order WHERE version = 1 AND tbl = 'sys.ask.surge';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.surge', 1, 1, 'размножиться', 'asc', 'волки размножатся'), ('sys.ask.surge', 1, 2, 'расплодиться', 'asc', NULL),
  ('sys.ask.surge', 1, 3, 'больше', 'asc', 'станет больше');

-- Значимость ролей учреждения (D-210l): «кто важнее в пекарне?».
DELETE FROM rita_order WHERE version = 1 AND tbl = 'sys.ask.importance';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.importance', 1, 1, 'важнее', 'asc', 'кто важнее в пекарне?'), ('sys.ask.importance', 1, 2, 'важный', 'asc', 'самая важная роль'),
  ('sys.ask.importance', 1, 3, 'главный', 'asc', NULL), ('sys.ask.importance', 1, 4, 'незаменимый', 'asc', NULL);

-- Сходство и отличие систем (D-212l): «похожи», «чем отличается».
REPLACE INTO rita_lemma (lemma, pos, paradigm, stem, stem_past, gender, anim, aspect, trans, note_ru) VALUES
  ('похожи', 'ADV', 'indecl', 'похожи', NULL, NULL, NULL, NULL, NULL, 'краткое мн.: чем похожи');
DELETE FROM rita_order WHERE version = 1 AND (tbl = 'sys.ask.differ' OR (tbl = 'sys.ask.analogy' AND n IN (16, 17)));
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.analogy', 1, 16, 'похожи', 'asc', 'чем похожи пекарня и ресторан'), ('sys.ask.analogy', 1, 17, 'сходный', 'asc', NULL),
  ('sys.ask.differ', 1, 1, 'отличаться', 'asc', 'чем пекарня отличается от ресторана'), ('sys.ask.differ', 1, 2, 'отличие', 'asc', NULL),
  ('sys.ask.differ', 1, 3, 'различие', 'asc', NULL), ('sys.ask.differ', 1, 4, 'разница', 'asc', NULL);

-- «Барсук ест червей» — запомнила: питается (D-213l).
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 683;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'learned_eats';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 683, 'kind = learned_eats', 'out:learned_eats', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'learned_eats', 1, 'c:theme', 'case=nom cap', 'req', 'Барсук питается червями'),
  ('ru', 'learned_eats', 2, 'v:питаться', 'subj=theme', 'req', NULL),
  ('ru', 'learned_eats', 3, 'l:items', 'case=ins num=auto', 'req', NULL);

-- Поправка собеседника (D-214l): снятая догадка, спор с картиной мира — без «Запомнила».
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 693;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'learned_fix';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 693, 'kind = learned_fix', 'out:learned_fix', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'learned_fix', 1, 's:text', '', 'req', 'Поняла, исправила: больше не считаю, что детёныши питаются молоком');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 13;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 13, 'has(fix_last)', 'out:fix_last', NULL, '«неправда», «нет, это не так» — снять последнюю догадку', 'human', NULL);

-- Исключение из умений рода (D-215l): «пингвин не умеет летать».
REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES
  ('cannot', 31, 1, 0, 'не умеет', 'Исключение из умений рода: пингвин — птица, но не летает. Важнее унаследованного can.');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.template', 1, 7, 'act:make_things', 'подготовить материал: {material}|сделать части: {parts_all}|соединить части шурупами или клеем|проверить, что всё держится и можно {use}', 'как сделать вещь (D-217l)');

-- Новое понятие через «это» (D-218l): урок рода раньше сцены — «бонсай — это маленькое дерево в горшке».
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 93;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 93, 'has(isa_new)', 'out:learn_isa', NULL, 'бонсай — это маленькое дерево в горшке — урок рода, а не сцена', 'human', NULL);

-- Оценка решения (D-220l): «что будет, если поставить второго кассира?» — пересчёт узкого места.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'sys.ask.add';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.add', 1, 1, 'второй', 'asc', 'поставить второго кассира'), ('sys.ask.add', 1, 2, 'добавить', 'asc', NULL),
  ('sys.ask.add', 1, 3, 'нанять', 'asc', NULL), ('sys.ask.add', 1, 4, 'ещё', 'asc', 'ещё одного печника');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sys.ask.add', 1, 5, 'второго', 'asc', 'форма как сказана'), ('sys.ask.add', 1, 6, 'вторую', 'asc', NULL),
  ('sys.ask.add', 1, 7, 'одного', 'asc', 'ещё одного');
