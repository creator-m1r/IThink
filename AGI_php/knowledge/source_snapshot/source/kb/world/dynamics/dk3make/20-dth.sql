-- Соединение и сборка изделий: сварка, пайка, клёпка, резьба, склеивание и сборка.
-- Владелец существующих proc:welding и proc:combination находится в dlink/dabs;
-- здесь им добавляются только связи. Численные режимы оставлены входами сцен:
-- универсальных значений для температуры плавления и силы затяжки нет.
-- Метка строк: source = 'world:dynamics/dk3make/20'.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3make/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3make/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3make/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3make/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3make/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3make/20';
DELETE FROM rita_process_role WHERE process IN (
  'proc:welding_melting', 'proc:soldering', 'proc:riveting',
  'proc:threaded_connection', 'proc:threaded_tightening', 'proc:gluing', 'proc:assembly'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:welding_melting', 'proc:soldering', 'proc:riveting',
  'proc:threaded_connection', 'proc:threaded_tightening', 'proc:gluing', 'proc:assembly'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:welding_melting', 'proc:soldering', 'proc:riveting',
  'proc:threaded_connection', 'proc:threaded_tightening', 'proc:gluing', 'proc:assembly'
);
DELETE FROM rita_param_sym WHERE sym IN ('heat_rate', 'F_clamp', 'F_limit', 'tightening_rate');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:joining_threshold', 'порог соединения нагревом', 'T >= T_melt', 'нагреваемая область достигает температуры плавления материала; источник: учебник физики о фазовом переходе и сварке', 'world:dynamics/dk3make/20'),
  ('law:clamp_force_threshold', 'порог силы затяжки', 'F_clamp >= F_limit', 'соединение считается затянутым, когда сила стяжки достигает заданного расчётного предела; источник: учебник «Детали машин», резьбовые соединения', 'world:dynamics/dk3make/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:joining_threshold', 1, 'obj:temperature', 'T', '°C', 'world:dynamics/dk3make/20'),
  ('law:clamp_force_threshold', 1, 'obj:force', 'F', 'Н', 'world:dynamics/dk3make/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:welding_melting', 'нагрев при сварке до плавления', 'thermal', 'нагрев соединяемой области при сварке продолжается до перехода через температуру плавления материала', 'world:dynamics/dk3make/20'),
  ('proc:soldering', 'пайка', 'chemical', 'детали соединяются расплавленным припоем, который заполняет зазор и после охлаждения образует соединение', 'world:dynamics/dk3make/20'),
  ('proc:riveting', 'клёпка', 'load', 'детали соединяются заклёпкой: конец стержня деформируется и образует удерживающую головку', 'world:dynamics/dk3make/20'),
  ('proc:threaded_connection', 'резьбовое соединение', 'load', 'детали соединяются крепёжными элементами с резьбой и стягиваются затяжкой', 'world:dynamics/dk3make/20'),
  ('proc:threaded_tightening', 'затяжка резьбового соединения', 'load', 'сила стяжки резьбового соединения возрастает до заданного предела', 'world:dynamics/dk3make/20'),
  ('proc:gluing', 'склеивание', 'chemical', 'поверхности деталей соединяются слоем клея, который затем затвердевает', 'world:dynamics/dk3make/20'),
  ('proc:assembly', 'сборка изделия из деталей', 'load', 'отдельные детали устанавливаются и соединяются в изделие по заданной последовательности', 'world:dynamics/dk3make/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:welding_melting', 'agent', 'obj:specialist', 'сварщик'),
  ('proc:welding_melting', 'object', 'obj:material', 'нагреваемый материал'),
  ('proc:welding_melting', 'tool', 'obj:device', 'сварочное устройство'),
  ('proc:soldering', 'agent', 'obj:specialist', 'паяльщик'),
  ('proc:soldering', 'object', 'obj:joint', 'паяное соединение'),
  ('proc:soldering', 'tool', 'obj:material', 'припой'),
  ('proc:riveting', 'agent', 'obj:specialist', 'сборщик'),
  ('proc:riveting', 'object', 'obj:construction', 'соединяемая конструкция'),
  ('proc:riveting', 'tool', 'obj:rivet', 'заклёпка'),
  ('proc:threaded_connection', 'agent', 'obj:specialist', 'сборщик'),
  ('proc:threaded_connection', 'object', 'obj:joint', 'резьбовое соединение'),
  ('proc:threaded_connection', 'tool', 'obj:bolt', 'болт'),
  ('proc:threaded_tightening', 'agent', 'obj:specialist', 'сборщик'),
  ('proc:threaded_tightening', 'object', 'obj:joint', 'резьбовое соединение'),
  ('proc:threaded_tightening', 'tool', 'obj:tool', 'инструмент затяжки'),
  ('proc:gluing', 'agent', 'obj:specialist', 'сборщик'),
  ('proc:gluing', 'object', 'obj:joint', 'клеевое соединение'),
  ('proc:gluing', 'tool', 'obj:glue', 'клей'),
  ('proc:assembly', 'agent', 'obj:specialist', 'сборщик'),
  ('proc:assembly', 'object', 'obj:assembly', 'собираемое изделие'),
  ('proc:assembly', 'tool', 'obj:device', 'сборочное оборудование');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:welding_melting', 1, 'object.T', 'object.T + agent.heat_rate * dt', '°C', 'температура материала растёт при подводе теплоты; источник: уравнение нагревания, учебник физики'),
  ('proc:threaded_tightening', 1, 'object.F_clamp', 'min(object.F_limit, agent.tightening_rate * t)', 'Н', 'сила стяжки возрастает при затяжке до расчётного предела; источник: учебник «Детали машин», резьбовые соединения');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:welding_melting', 1, 'object.T >= object.T_melt', 'object', 'расплавлен в зоне соединения', '', 1, 'нагрев при сварке достиг температуры плавления: {object.T} °C и {object.T_melt} °C'),
  ('proc:threaded_tightening', 1, 'object.F_clamp >= object.F_limit', 'object', 'затянуто', '', 1, 'резьбовое соединение затянуто: сила стяжки {object.F_clamp} Н достигла предела {object.F_limit} Н');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('heat_rate', 'heating_rate', 'скорость нагрева', '°C/с', 1),
  ('F_clamp', 'clamping_force', 'сила стяжки', 'Н', 1),
  ('F_limit', 'clamping_force_limit', 'предел силы стяжки', 'Н', 1),
  ('tightening_rate', 'tightening_rate', 'скорость затяжки', 'Н/с', 1);

-- Родственные процессы, принадлежащие другим владельцам, здесь только связываются.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:welding', 'is_a', 'proc:a_threshold', 'сварка включает нагрев соединяемой зоны через порог плавления', 'world:dynamics/dk3make/20'),
  ('proc:welding', 'law', 'law:joining_threshold', 'порог плавления определяет стадию нагрева сварки', 'world:dynamics/dk3make/20'),
  ('proc:welding_melting', 'is_a', 'proc:a_threshold', 'нагрев до температуры плавления является переходом через порог', 'world:dynamics/dk3make/20'),
  ('proc:welding_melting', 'is_a', 'proc:a_accumulation', 'температура накапливает подведённую теплоту до порога', 'world:dynamics/dk3make/20'),
  ('proc:welding_melting', 'part_of', 'proc:welding', 'нагрев до плавления — стадия сварки', 'world:dynamics/dk3make/20'),
  ('proc:welding_melting', 'causes', 'proc:welding', 'расплавление зоны позволяет получить сварное соединение', 'world:dynamics/dk3make/20'),
  ('proc:welding_melting', 'law', 'law:joining_threshold', 'температура материала достигает порога плавления', 'world:dynamics/dk3make/20'),
  ('proc:soldering', 'is_a', 'proc:a_combination', 'припой соединяет детали в целое', 'world:dynamics/dk3make/20'),
  ('proc:soldering', 'part_of', 'proc:manufacturing', 'пайка является операцией изготовления', 'world:dynamics/dk3make/20'),
  ('proc:soldering', 'concept', 'obj:soldered_joint', 'результат пайки — паяное соединение', 'world:dynamics/dk3make/20'),
  ('proc:riveting', 'is_a', 'proc:a_combination', 'заклёпка соединяет детали в целое', 'world:dynamics/dk3make/20'),
  ('proc:riveting', 'part_of', 'proc:manufacturing', 'клёпка является операцией изготовления', 'world:dynamics/dk3make/20'),
  ('proc:riveting', 'concept', 'obj:rivet', 'заклёпка называет средство процесса клёпки', 'world:dynamics/dk3make/20'),
  ('proc:threaded_connection', 'is_a', 'proc:a_combination', 'резьбовые детали соединяются в целое', 'world:dynamics/dk3make/20'),
  ('proc:threaded_connection', 'part_of', 'proc:manufacturing', 'резьбовое соединение является операцией изготовления', 'world:dynamics/dk3make/20'),
  ('proc:threaded_connection', 'concept', 'obj:joint', 'результат процесса — соединение деталей', 'world:dynamics/dk3make/20'),
  ('proc:threaded_tightening', 'is_a', 'proc:a_threshold', 'затяжка завершается достижением силы стяжки', 'world:dynamics/dk3make/20'),
  ('proc:threaded_tightening', 'part_of', 'proc:threaded_connection', 'затяжка — стадия резьбового соединения', 'world:dynamics/dk3make/20'),
  ('proc:threaded_tightening', 'law', 'law:clamp_force_threshold', 'сила стяжки достигает заданного предела', 'world:dynamics/dk3make/20'),
  ('proc:gluing', 'is_a', 'proc:a_combination', 'клей соединяет поверхности деталей', 'world:dynamics/dk3make/20'),
  ('proc:gluing', 'part_of', 'proc:manufacturing', 'склеивание является операцией изготовления', 'world:dynamics/dk3make/20'),
  ('proc:gluing', 'concept', 'obj:glued_joint', 'результат склеивания — клеевое соединение', 'world:dynamics/dk3make/20'),
  ('proc:assembly', 'is_a', 'proc:a_combination', 'сборка объединяет детали в изделие', 'world:dynamics/dk3make/20'),
  ('proc:assembly', 'part_of', 'proc:manufacturing', 'сборка является стадией изготовления', 'world:dynamics/dk3make/20'),
  ('proc:assembly', 'concept', 'obj:assembly', 'сборка называет изделие, полученное соединением деталей', 'world:dynamics/dk3make/20'),
  ('proc:combination', 'causes', 'proc:assembly', 'соединение деталей приводит к сборке изделия', 'world:dynamics/dk3make/20'),
  ('proc:combination', 'enables', 'proc:threaded_connection', 'общая схема соединения включает резьбовое соединение', 'world:dynamics/dk3make/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:welding_melting', 'proc:a_threshold', 'object.q', 'object.T', 'world:dynamics/dk3make/20'),
  ('proc:welding_melting', 'proc:a_threshold', 'object.q_limit', 'object.T_melt', 'world:dynamics/dk3make/20'),
  ('proc:welding_melting', 'proc:a_accumulation', 'object.q', 'object.T', 'world:dynamics/dk3make/20'),
  ('proc:welding_melting', 'proc:a_accumulation', 'object.inflow', 'agent.heat_rate', 'world:dynamics/dk3make/20'),
  ('proc:threaded_tightening', 'proc:a_threshold', 'object.q', 'object.F_clamp', 'world:dynamics/dk3make/20'),
  ('proc:threaded_tightening', 'proc:a_threshold', 'object.q_limit', 'object.F_limit', 'world:dynamics/dk3make/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:material', 'твёрдый', 'расплавлен в зоне соединения', 'proc:welding_melting', 'температура материала достигла температуры плавления', 'self.T >= self.T_melt', 1, 'world:dynamics/dk3make/20'),
  ('obj:joint', 'раздельное', 'паяное', 'proc:soldering', 'расплавленный припой заполнил зазор и затвердел', '', 0, 'world:dynamics/dk3make/20'),
  ('obj:construction', 'раздельное', 'склёпанное', 'proc:riveting', 'заклёпка деформирована и удерживает детали', '', 0, 'world:dynamics/dk3make/20'),
  ('obj:joint', 'раздельное', 'затянутое', 'proc:threaded_tightening', 'сила стяжки достигла заданного предела', 'self.F_clamp >= self.F_limit', 1, 'world:dynamics/dk3make/20'),
  ('obj:joint', 'раздельное', 'клеевое', 'proc:gluing', 'клей затвердел между поверхностями деталей', '', 0, 'world:dynamics/dk3make/20'),
  ('obj:assembly', 'детали раздельны', 'собрано', 'proc:assembly', 'детали установлены и соединены в изделие', '', 0, 'world:dynamics/dk3make/20');

-- Сцены (числа здесь только входы испытаний, не параметры картины мира):
-- php Rita/tools/dynamics.php --process=proc:welding_melting --env=exec:earth_surface --roles=agent:obj:specialist,object:obj:material,tool:obj:device --set=object.T:20,agent.heat_rate:50,object.T_melt:100
-- php Rita/tools/dynamics.php --process=proc:welding_melting --env=exec:moon_surface --roles=agent:obj:specialist,object:obj:material,tool:obj:device --set=object.T:20,agent.heat_rate:50,object.T_melt:100
-- php Rita/tools/dynamics.php --process=proc:threaded_tightening --env=exec:earth_surface --roles=agent:obj:specialist,object:obj:joint,tool:obj:tool --set=agent.tightening_rate:200,object.F_limit:1000
-- php Rita/tools/dynamics.php --process=proc:threaded_tightening --env=exec:moon_surface --roles=agent:obj:specialist,object:obj:joint,tool:obj:tool --set=agent.tightening_rate:200,object.F_limit:1000
