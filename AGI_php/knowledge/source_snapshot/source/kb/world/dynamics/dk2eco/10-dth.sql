-- Динамика пищевых цепей: перенос энергии между трофическими уровнями,
-- взаимодействие хищника и жертвы и связь цепи с экосистемой.
-- Источник правила десяти процентов: R. L. Lindeman, The trophic-dynamic
-- aspect of ecology, Ecology, 1942, 23(4), 399-417.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2eco/10';
DELETE FROM rita_process_role WHERE process IN ('proc:food_chain', 'proc:food_chain_transfer');
DELETE FROM rita_process_rule WHERE process IN ('proc:food_chain_transfer');
DELETE FROM rita_process_trigger WHERE process IN ('proc:food_chain_transfer');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2eco/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2eco/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2eco/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2eco/10';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk2eco/10';
DELETE FROM rita_measure WHERE source = 'world:dynamics/dk2eco/10';
DELETE FROM rita_param_sym WHERE sym IN ('eta_trophic');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:food_chain', 'пищевая цепь', 'life',
   'последовательность питания, в которой вещество и энергия переходят от производителя к потребителям; цепи леса, луга, водоёма и океана различаются составом организмов',
   'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'перенос энергии по пищевой цепи', 'life',
   'энергия органического вещества переходит от одного трофического уровня к следующему при питании; для учебной модели используется правило десяти процентов Линдемана',
   'world:dynamics/dk2eco/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:food_chain', 'agent', 'obj:eco_producer', 'производитель'),
  ('proc:food_chain', 'object', 'obj:eco_consumer', 'потребитель'),
  ('proc:food_chain', 'medium', 'obj:ecosystem', 'экосистема'),
  ('proc:food_chain_transfer', 'agent', 'obj:eco_producer', 'предыдущий трофический уровень'),
  ('proc:food_chain_transfer', 'object', 'obj:eco_consumer', 'следующий трофический уровень'),
  ('proc:food_chain_transfer', 'tool', 'obj:ecosystem_energy_flow', 'энергетический поток экосистемы'),
  ('proc:food_chain_transfer', 'medium', 'obj:ecosystem', 'экосистема');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:lindeman_ten_percent', 'правило десяти процентов Линдемана', 'E_next = E_level / 10',
   'в среднем к следующему трофическому уровню переходит около десяти процентов энергии предыдущего уровня; правило является приближённым, источник: R. L. Lindeman, The trophic-dynamic aspect of ecology, Ecology, 1942, 23(4), 399-417',
   'world:dynamics/dk2eco/10');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:lindeman_ten_percent', 1, 'obj:energy', 'E_next', 'Дж', 'world:dynamics/dk2eco/10');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:ecosystem_energy_flow', 'trophic_transfer_efficiency', 'доля энергии, переходящая на следующий трофический уровень', 1, 10, '—',
   'приближённое правило десяти процентов; источник: R. L. Lindeman, 1942', 'kb', 'world:dynamics/dk2eco/10');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('eta_trophic', 'trophic_transfer_efficiency', 'эффективность переноса между трофическими уровнями', '—', 1);

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:food_chain_transfer', 1, 'object.E', 'agent.E * tool.eta_trophic', 'Дж',
   'энергия следующего трофического уровня равна энергии предыдущего, умноженной на эффективность переноса; правило десяти процентов Линдемана, источник: R. L. Lindeman, 1942');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:food_chain_transfer', 1, 'object.E > 0', 'object', 'получил энергию', '', 1,
   'следующий трофический уровень получил {object.E} Дж энергии');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:food_chain', 'is_a', 'proc:a_transfer', 'пищевая цепь состоит из последовательных переносов вещества и энергии', 'world:dynamics/dk2eco/10'),
  ('proc:food_chain', 'concept', 'obj:food_chain', NULL, 'world:dynamics/dk2eco/10'),
  ('proc:food_chain', 'is_a', 'proc:a_interaction', 'звенья цепи связаны взаимодействиями организмов', 'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'is_a', 'proc:food_chain', 'перенос энергии является звеном пищевой цепи', 'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'is_a', 'proc:a_transfer', NULL, 'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'concept', 'obj:ecosystem_energy_flow', NULL, 'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'law', 'law:lindeman_ten_percent', NULL, 'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'law', 'law:energy_conservation', 'энергия не исчезает, а рассеивается и переходит между формами', 'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'part_of', 'proc:food_chain', NULL, 'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'enables', 'proc:predator_prey', 'передача энергии поддерживает потребителя и делает возможным взаимодействие хищника и жертвы', 'world:dynamics/dk2eco/10'),
  ('proc:photosynthesis', 'enables', 'proc:food_chain', 'фотосинтез создаёт органическое вещество для первого звена цепи', 'world:dynamics/dk2eco/10'),
  ('proc:nutrition', 'part_of', 'proc:food_chain', 'питание реализует переход вещества и энергии между звеньями', 'world:dynamics/dk2eco/10'),
  ('proc:predator_prey', 'part_of', 'proc:food_chain', 'хищник и жертва образуют связь соседних трофических уровней', 'world:dynamics/dk2eco/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:food_chain_transfer', 'proc:a_transfer', 'agent.q', 'agent.E', 'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'proc:a_transfer', 'object.q', 'object.E', 'world:dynamics/dk2eco/10'),
  ('proc:food_chain_transfer', 'proc:a_transfer', 'object.flow', 'object.E', 'world:dynamics/dk2eco/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:eco_consumer', 'не получивший энергию', 'получивший энергию', 'proc:food_chain_transfer',
   'следующий трофический уровень получил энергию от предыдущего уровня', 'self.E > 0', 1, 'world:dynamics/dk2eco/10');
