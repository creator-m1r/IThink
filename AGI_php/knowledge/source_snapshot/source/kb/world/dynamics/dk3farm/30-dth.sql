-- Динамика хранения и переработки сельскохозяйственной продукции:
-- сушка зерна, хранение овощей, квашение, мукомольное производство и
-- выпечка хлеба на хлебозаводе. Количественные нормы не записаны:
-- они зависят от культуры, влажности, температуры, оборудования и рецептуры.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3farm/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3farm/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3farm/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3farm/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:grain_drying', 'proc:vegetable_storage', 'proc:sauerkraut_fermentation',
  'proc:flour_milling', 'proc:bakery_bread_production'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:grain_drying', 'proc:vegetable_storage', 'proc:sauerkraut_fermentation',
  'proc:flour_milling', 'proc:bakery_bread_production'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:grain_drying', 'proc:vegetable_storage', 'proc:sauerkraut_fermentation',
  'proc:flour_milling', 'proc:bakery_bread_production'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:grain_drying', 'сушка зерна', 'life',
   'вода удаляется из зерна потоком воздуха или нагревом, после чего зерно становится пригодным для хранения',
   'world:dynamics/dk3farm/30'),
  ('proc:vegetable_storage', 'хранение овощей', 'life',
   'овощи содержатся в условиях, замедляющих потерю качества и развитие гниения',
   'world:dynamics/dk3farm/30'),
  ('proc:sauerkraut_fermentation', 'квашение овощей', 'chemical',
   'молочнокислое брожение подготовленных овощей в присутствии соли приводит к образованию квашеного продукта',
   'world:dynamics/dk3farm/30'),
  ('proc:flour_milling', 'мукомольное производство', 'life',
   'зерно очищают и размалывают на мельнице, получая муку',
   'world:dynamics/dk3farm/30'),
  ('proc:bakery_bread_production', 'производство хлеба на хлебозаводе', 'life',
   'муку превращают в тесто, тесто выдерживают и выпекают, получая хлебобулочное изделие',
   'world:dynamics/dk3farm/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:grain_drying', 'agent', 'obj:machine', 'сушильное оборудование'),
  ('proc:grain_drying', 'object', 'obj:harvest', 'зерно'),
  ('proc:grain_drying', 'medium', 'obj:air', 'воздух'),
  ('proc:vegetable_storage', 'object', 'obj:vegetable', 'овощи'),
  ('proc:vegetable_storage', 'medium', 'obj:thing', 'хранилище'),
  ('proc:sauerkraut_fermentation', 'agent', 'obj:microorganism', 'молочнокислые микроорганизмы'),
  ('proc:sauerkraut_fermentation', 'object', 'obj:cabbage', 'капуста'),
  ('proc:sauerkraut_fermentation', 'tool', 'obj:salt', 'соль'),
  ('proc:flour_milling', 'agent', 'obj:mill', 'мельница'),
  ('proc:flour_milling', 'object', 'obj:cereal', 'зерно злаков'),
  ('proc:flour_milling', 'product', 'obj:flour', 'мука'),
  ('proc:bakery_bread_production', 'agent', 'obj:enterprise', 'хлебозавод'),
  ('proc:bakery_bread_production', 'object', 'obj:dough', 'тесто'),
  ('proc:bakery_bread_production', 'product', 'obj:bread', 'хлеб');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:grain_drying', 'is_a', 'proc:a_depletion', 'запас воды в зерне убывает', 'world:dynamics/dk3farm/30'),
  ('proc:grain_drying', 'is_a', 'proc:a_transformation', 'зерно переходит в состояние, пригодное для хранения', 'world:dynamics/dk3farm/30'),
  ('proc:grain_drying', 'part_of', 'proc:crop_farming_process', 'сушка следует за уборкой урожая', 'world:dynamics/dk3farm/30'),
  ('proc:grain_drying', 'causes', 'proc:vegetable_storage', 'подготовленная продукция может быть помещена на хранение', 'world:dynamics/dk3farm/30'),
  ('proc:grain_drying', 'concept', 'obj:harvest', 'зерно рассматривается как собранная сельскохозяйственная продукция', 'world:dynamics/dk3farm/30'),
  ('proc:vegetable_storage', 'is_a', 'proc:a_lifecycle', 'хранение имеет начало, период содержания и окончание', 'world:dynamics/dk3farm/30'),
  ('proc:vegetable_storage', 'part_of', 'proc:crop_farming_process', 'хранение продолжает путь продукции после уборки', 'world:dynamics/dk3farm/30'),
  ('proc:vegetable_storage', 'enables', 'proc:sauerkraut_fermentation', 'сохранённые овощи могут поступить на квашение', 'world:dynamics/dk3farm/30'),
  ('proc:vegetable_storage', 'prevents', 'proc:rotting', 'подходящий холод замедляет развитие гниения овощей', 'world:dynamics/dk3farm/30'),
  ('proc:sauerkraut_fermentation', 'is_a', 'proc:fermentation', 'квашение овощей является частным случаем брожения', 'world:dynamics/dk3farm/30'),
  ('proc:sauerkraut_fermentation', 'part_of', 'proc:vegetable_storage', 'квашеный продукт получают как способ переработки овощей', 'world:dynamics/dk3farm/30'),
  ('proc:sauerkraut_fermentation', 'opposite', 'proc:rotting', 'управляемое квашение отличается от нежелательного гниения', 'world:dynamics/dk3farm/30'),
  ('proc:flour_milling', 'is_a', 'proc:a_separation', 'очистка отделяет примеси, а переработка разделяет части зерна', 'world:dynamics/dk3farm/30'),
  ('proc:flour_milling', 'part_of', 'proc:bakery_bread_production', 'мука является сырьём хлебопекарного производства', 'world:dynamics/dk3farm/30'),
  ('proc:flour_milling', 'causes', 'proc:bakery_bread_production', 'мукомольное производство обеспечивает хлебозавод мукой', 'world:dynamics/dk3farm/30'),
  ('proc:bakery_bread_production', 'is_a', 'proc:a_transformation', 'сырьё и тесто превращаются в хлебобулочное изделие', 'world:dynamics/dk3farm/30'),
  ('proc:bakery_bread_production', 'part_of', 'proc:crop_farming_process', 'переработка урожая продолжается производством хлеба', 'world:dynamics/dk3farm/30'),
  ('proc:bakery_bread_production', 'causes', 'proc:baking', 'стадия выпечки завершает превращение теста в хлеб', 'world:dynamics/dk3farm/30'),
  ('proc:baking', 'part_of', 'proc:bakery_bread_production', 'выпечка является стадией хлебозаводского производства', 'world:dynamics/dk3farm/30'),
  ('proc:fermentation', 'enables', 'proc:bakery_bread_production', 'брожение теста создаёт условия для хлебопекарного производства', 'world:dynamics/dk3farm/30'),
  ('proc:rotting', 'prevents', 'proc:vegetable_storage', 'развитие гниения делает хранение овощей непригодным', 'world:dynamics/dk3farm/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:grain_drying', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dk3farm/30'),
  ('proc:vegetable_storage', 'proc:a_lifecycle', 'object.q', 'medium.q', 'world:dynamics/dk3farm/30'),
  ('proc:sauerkraut_fermentation', 'proc:a_transformation', 'object.q', 'object.q', 'world:dynamics/dk3farm/30'),
  ('proc:flour_milling', 'proc:a_transformation', 'object.q', 'product.q', 'world:dynamics/dk3farm/30'),
  ('proc:bakery_bread_production', 'proc:a_transformation', 'object.q', 'product.q', 'world:dynamics/dk3farm/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:harvest', 'влажное', 'сухое', 'proc:grain_drying', 'вода удалена из зерна сушильным оборудованием', '', 1, 'world:dynamics/dk3farm/30'),
  ('obj:vegetable', 'свежее', 'хранящееся', 'proc:vegetable_storage', 'овощ помещён в подходящие условия хранения', '', 1, 'world:dynamics/dk3farm/30'),
  ('obj:vegetable', 'свежее', 'гнилое', 'proc:rotting', 'микроорганизмы разложили органическое вещество овоща', 'self.q <= 0', 0, 'world:dynamics/dk3farm/30'),
  ('obj:cabbage', 'свежее', 'квашеное', 'proc:sauerkraut_fermentation', 'овощи подверглись молочнокислому брожению с солью', '', 1, 'world:dynamics/dk3farm/30'),
  ('obj:cereal', 'зерно', 'мука', 'proc:flour_milling', 'зерно очищено и размолото', '', 0, 'world:dynamics/dk3farm/30'),
  ('obj:dough', 'сырое', 'выпеченное', 'proc:bakery_bread_production', 'тесто прошло стадию выпечки на хлебозаводе', '', 0, 'world:dynamics/dk3farm/30');
