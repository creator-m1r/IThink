-- Слои динамики: бытовые процессы кухни.
-- Численные пороги и скорости конкретного продукта или рецепта задаются сценой.
-- Метка строк: source = 'world:dynamics/dk2home/10'.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2home/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2home/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2home/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2home/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2home/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2home/10';

DELETE FROM rita_process_role WHERE process IN (
  'proc:egg_coagulation', 'proc:dough_rising', 'proc:milk_foam_overflow',
  'proc:salting', 'proc:fruit_drying'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:egg_coagulation', 'proc:dough_rising', 'proc:milk_foam_overflow',
  'proc:salting', 'proc:fruit_drying'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:egg_coagulation', 'proc:dough_rising', 'proc:milk_foam_overflow',
  'proc:salting', 'proc:fruit_drying'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:protein_coagulation', 'object', 'свёртывание', '', 'белок:gen_sg', 'n', 'kb', 'world:dynamics/dk2home/10', 'kb', 'свёртывание белка — изменение белка при нагревании с образованием более плотной структуры'),
  ('obj:dough_rising', 'object', 'подъём', 'теста', '', 'm', 'kb', 'world:dynamics/dk2home/10', 'kb', 'подъём теста — увеличение объёма теста из-за газа, образующегося при брожении'),
  ('obj:milk_foam_overflow', 'object', 'убегание', '', 'молоко:gen_sg', 'n', 'kb', 'world:dynamics/dk2home/10', 'kb', 'убегание молока — выход пены за край посуды при кипячении'),
  ('obj:salting', 'object', 'засолка', '', '', 'f', 'kb', 'world:dynamics/dk2home/10', 'kb', 'засолка — переход соли в продукт и увеличение содержания соли в нём'),
  ('obj:fruit_drying', 'object', 'сушка', '', 'фрукт:gen_pl', 'f', 'kb', 'world:dynamics/dk2home/10', 'kb', 'сушка фруктов — убыль воды из плода с переходом воды в окружающий воздух');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:protein_coagulation', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk2home/10', 'kb'),
  ('obj:dough_rising', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk2home/10', 'kb'),
  ('obj:milk_foam_overflow', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk2home/10', 'kb'),
  ('obj:salting', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:dynamics/dk2home/10', 'kb'),
  ('obj:fruit_drying', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:dynamics/dk2home/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:protein_coagulation', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'свёртывание белка — изменение белка при нагревании с образованием более плотной структуры', 'world:dynamics/dk2home/10'),
  ('obj:dough_rising', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'подъём теста — увеличение объёма теста из-за газа, образующегося при брожении', 'world:dynamics/dk2home/10'),
  ('obj:milk_foam_overflow', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'убегание молока — выход пены за край посуды при кипячении', 'world:dynamics/dk2home/10'),
  ('obj:salting', 1, 'essential', 'is_a', 'obj:food', 'засолка — переход соли в продукт и увеличение содержания соли в нём', 'world:dynamics/dk2home/10'),
  ('obj:fruit_drying', 1, 'essential', 'is_a', 'obj:food', 'сушка фруктов — убыль воды из плода с переходом воды в окружающий воздух', 'world:dynamics/dk2home/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:egg_coagulation', 'свёртывание белка яйца', 'thermal', 'при нагревании белок яйца переходит из жидкого состояния в свёрнутое; порог зависит от состава и условий', 'world:dynamics/dk2home/10'),
  ('proc:dough_rising', 'подъём теста', 'chemical', 'брожение образует газ, и его пузырьки увеличивают объём теста; предел зависит от теста и рецепта', 'world:dynamics/dk2home/10'),
  ('proc:milk_foam_overflow', 'убегание молока', 'thermal', 'при кипячении пена молока накапливается и выходит за край посуды, если достигает её вместимости', 'world:dynamics/dk2home/10'),
  ('proc:salting', 'засолка', 'chemical', 'соль переходит в продукт и накапливается в нём до заданного содержания', 'world:dynamics/dk2home/10'),
  ('proc:fruit_drying', 'сушка фруктов', 'thermal', 'вода убывает из плода и переходит в окружающий воздух; скорость зависит от условий сушки', 'world:dynamics/dk2home/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:egg_coagulation', 'agent', 'obj:heat', 'теплота'), ('proc:egg_coagulation', 'object', 'obj:protein', 'белок яйца'),
  ('proc:dough_rising', 'agent', 'obj:fermentation', 'брожение'), ('proc:dough_rising', 'object', 'obj:dough', 'тесто'),
  ('proc:milk_foam_overflow', 'agent', 'obj:heat', 'подводимая теплота'), ('proc:milk_foam_overflow', 'object', 'obj:milk', 'молоко'), ('proc:milk_foam_overflow', 'tool', 'obj:pot', 'кастрюля'),
  ('proc:salting', 'agent', 'obj:salt', 'соль'), ('proc:salting', 'object', 'obj:food', 'продукт'),
  ('proc:fruit_drying', 'agent', 'obj:air', 'воздух'), ('proc:fruit_drying', 'object', 'obj:fruit', 'фрукт');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:egg_coagulation', 1, 'object.T', 'object.T + agent.rate * dt', 'К', 'температура белка изменяется на заданную скорость нагрева; порог задаётся сценой'),
  ('proc:dough_rising', 1, 'object.V', 'object.V + agent.rate * dt', 'м³', 'объём теста растёт на скорость газообразования; скорость задаётся сценой'),
  ('proc:milk_foam_overflow', 1, 'object.foam', 'object.foam + agent.rate * dt', 'м³', 'объём пены растёт при кипячении; скорость задаётся сценой'),
  ('proc:salting', 1, 'object.salt', 'object.salt + agent.rate * dt', 'кг', 'содержание соли в продукте растёт на поток соли; скорость задаётся сценой'),
  ('proc:fruit_drying', 1, 'object.water', 'max(0, object.water - agent.rate * dt)', 'кг', 'запас воды во фрукте убывает на поток испарения; скорость задаётся сценой');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:egg_coagulation', 1, 'object.T >= object.T_limit', 'object', 'свёрнутый', '', 1, 'белок свернулся: температура {object.T} К достигла порога {object.T_limit} К'),
  ('proc:dough_rising', 1, 'object.V >= object.V_limit', 'object', 'поднявшееся', '', 1, 'тесто поднялось: объём {object.V} м³ достиг предела {object.V_limit} м³'),
  ('proc:milk_foam_overflow', 1, 'object.foam >= tool.capacity', 'object', 'убежало', '', 1, 'молочная пена достигла вместимости кастрюли: {object.foam} м³'),
  ('proc:salting', 1, 'object.salt >= object.salt_limit', 'object', 'солёный', '', 1, 'продукт достиг заданного содержания соли: {object.salt} кг'),
  ('proc:fruit_drying', 1, 'object.water <= 0', 'object', 'сухой', '', 1, 'вода из фрукта ушла: фрукт сухой');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:egg_coagulation', 'is_a', 'proc:a_threshold', 'температура белка переходит порог изменения состояния', 'world:dynamics/dk2home/10'),
  ('proc:egg_coagulation', 'is_a', 'proc:a_accumulation', 'температура белка накапливает изменение при нагревании', 'world:dynamics/dk2home/10'),
  ('proc:egg_coagulation', 'is_a', 'proc:a_transformation', 'жидкий белок становится свёрнутым', 'world:dynamics/dk2home/10'),
  ('proc:egg_coagulation', 'concept', 'obj:protein_coagulation', NULL, 'world:dynamics/dk2home/10'),
  ('proc:egg_coagulation', 'part_of', 'proc:cooking', 'свёртывание белка является стадией варки яйца', 'world:dynamics/dk2home/10'),
  ('proc:dough_rising', 'is_a', 'proc:a_growth', 'объём теста растёт до заданного предела', 'world:dynamics/dk2home/10'),
  ('proc:dough_rising', 'is_a', 'proc:a_threshold', 'объём теста переходит предел подъёма', 'world:dynamics/dk2home/10'),
  ('proc:dough_rising', 'concept', 'obj:dough_rising', NULL, 'world:dynamics/dk2home/10'),
  ('proc:fermentation', 'part_of', 'proc:baking', 'брожение теста предшествует выпечке хлеба', 'world:dynamics/dk2home/10'),
  ('proc:dough_rising', 'causes', 'proc:baking', 'поднявшееся тесто поступает к выпечке', 'world:dynamics/dk2home/10'),
  ('proc:milk_foam_overflow', 'is_a', 'proc:a_threshold', 'объём пены переходит вместимость посуды', 'world:dynamics/dk2home/10'),
  ('proc:milk_foam_overflow', 'is_a', 'proc:a_accumulation', 'объём пены накапливается при кипячении', 'world:dynamics/dk2home/10'),
  ('proc:milk_foam_overflow', 'concept', 'obj:milk_foam_overflow', NULL, 'world:dynamics/dk2home/10'),
  ('proc:boiling', 'causes', 'proc:milk_foam_overflow', 'кипячение молока может привести к накоплению пены и убеганию', 'world:dynamics/dk2home/10'),
  ('proc:salting', 'is_a', 'proc:a_accumulation', 'содержание соли в продукте накапливается', 'world:dynamics/dk2home/10'),
  ('proc:salting', 'is_a', 'proc:a_threshold', 'содержание соли переходит заданный предел', 'world:dynamics/dk2home/10'),
  ('proc:salting', 'is_a', 'proc:a_transfer', 'соль переносится в продукт', 'world:dynamics/dk2home/10'),
  ('proc:salting', 'concept', 'obj:salting', NULL, 'world:dynamics/dk2home/10'),
  ('proc:fruit_drying', 'is_a', 'proc:a_depletion', 'запас воды во фрукте убывает', 'world:dynamics/dk2home/10'),
  ('proc:fruit_drying', 'is_a', 'proc:a_transfer', 'вода переходит из фрукта в воздух', 'world:dynamics/dk2home/10'),
  ('proc:fruit_drying', 'concept', 'obj:fruit_drying', NULL, 'world:dynamics/dk2home/10'),
  ('proc:fruit_drying', 'opposite', 'proc:condensation', 'сушка удаляет воду из продукта, конденсация возвращает её в жидкость', 'world:dynamics/dk2home/10'),
  ('proc:frying', 'part_of', 'proc:cooking', 'жарка является способом тепловой обработки продукта', 'world:dynamics/dk2home/10'),
  ('proc:baking', 'part_of', 'proc:cooking', 'выпечка является способом тепловой обработки продукта', 'world:dynamics/dk2home/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:egg_coagulation', 'proc:a_threshold', 'object.q', 'object.T', 'world:dynamics/dk2home/10'),
  ('proc:egg_coagulation', 'proc:a_threshold', 'object.q_limit', 'object.T_limit', 'world:dynamics/dk2home/10'),
  ('proc:dough_rising', 'proc:a_growth', 'object.q', 'object.V', 'world:dynamics/dk2home/10'),
  ('proc:dough_rising', 'proc:a_growth', 'object.q_limit', 'object.V_limit', 'world:dynamics/dk2home/10'),
  ('proc:milk_foam_overflow', 'proc:a_threshold', 'object.q', 'object.foam', 'world:dynamics/dk2home/10'),
  ('proc:milk_foam_overflow', 'proc:a_threshold', 'object.q_limit', 'tool.capacity', 'world:dynamics/dk2home/10'),
  ('proc:salting', 'proc:a_accumulation', 'object.q', 'object.salt', 'world:dynamics/dk2home/10'),
  ('proc:salting', 'proc:a_accumulation', 'object.inflow', 'agent.rate', 'world:dynamics/dk2home/10'),
  ('proc:fruit_drying', 'proc:a_depletion', 'object.q', 'object.water', 'world:dynamics/dk2home/10'),
  ('proc:fruit_drying', 'proc:a_depletion', 'object.outflow', 'agent.rate', 'world:dynamics/dk2home/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:protein', 'жидкий', 'свёрнутый', 'proc:egg_coagulation', 'температура белка достигла порога свёртывания', 'self.T >= self.T_limit', 0, 'world:dynamics/dk2home/10'),
  ('obj:dough', 'неподнявшееся', 'поднявшееся', 'proc:dough_rising', 'объём теста достиг предела подъёма', 'self.V >= self.V_limit', 1, 'world:dynamics/dk2home/10'),
  ('obj:milk', 'кипящее', 'убежавшее', 'proc:milk_foam_overflow', 'объём пены достиг вместимости кастрюли', 'self.foam >= self.foam_limit', 0, 'world:dynamics/dk2home/10'),
  ('obj:food', 'несолёный', 'солёный', 'proc:salting', 'содержание соли достигло заданного предела', 'self.salt >= self.salt_limit', 1, 'world:dynamics/dk2home/10'),
  ('obj:fruit', 'свежий', 'сухой', 'proc:fruit_drying', 'запас воды во фрукте стал нулевым', 'self.water <= 0', 1, 'world:dynamics/dk2home/10');

-- Сцены с входами, без выдуманных чисел в базе знаний:
-- php Rita/tools/dynamics.php --process=proc:egg_coagulation --env=exec:earth_surface --roles=agent:obj:heat,object:obj:protein --set=object.T:20,agent.rate:10,object.T_limit:70
-- php Rita/tools/dynamics.php --process=proc:egg_coagulation --env=exec:moon_surface --roles=agent:obj:heat,object:obj:protein --set=object.T:20,agent.rate:10,object.T_limit:70
-- php Rita/tools/dynamics.php --process=proc:dough_rising --env=exec:earth_surface --roles=agent:obj:fermentation,object:obj:dough --set=object.V:1,agent.rate:0.2,object.V_limit:2
-- php Rita/tools/dynamics.php --process=proc:dough_rising --env=exec:moon_surface --roles=agent:obj:fermentation,object:obj:dough --set=object.V:1,agent.rate:0.2,object.V_limit:2
-- php Rita/tools/dynamics.php --process=proc:milk_foam_overflow --env=exec:earth_surface --roles=agent:obj:heat,object:obj:milk,tool:obj:pot --set=object.foam:0,agent.rate:0.3,tool.capacity:1
-- php Rita/tools/dynamics.php --process=proc:milk_foam_overflow --env=exec:moon_surface --roles=agent:obj:heat,object:obj:milk,tool:obj:pot --set=object.foam:0,agent.rate:0.3,tool.capacity:1
-- php Rita/tools/dynamics.php --process=proc:salting --env=exec:earth_surface --roles=agent:obj:salt,object:obj:food --set=object.salt:0,agent.rate:0.1,object.salt_limit:0.5
-- php Rita/tools/dynamics.php --process=proc:salting --env=exec:moon_surface --roles=agent:obj:salt,object:obj:food --set=object.salt:0,agent.rate:0.1,object.salt_limit:0.5
-- php Rita/tools/dynamics.php --process=proc:fruit_drying --env=exec:earth_surface --roles=agent:obj:air,object:obj:fruit --set=object.water:1,agent.rate:0.2
-- php Rita/tools/dynamics.php --process=proc:fruit_drying --env=exec:moon_surface --roles=agent:obj:air,object:obj:fruit --set=object.water:1,agent.rate:0.2
