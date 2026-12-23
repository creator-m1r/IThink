-- Тепловые процессы: нагрев, остывание и способы передачи теплоты.
-- Метка строк: world:dynamics/dth/10. Числа приведены с источником; условия сцены задаются --set.
DELETE FROM rita_concept WHERE source = 'world:dynamics/dth/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dth/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dth/10';
DELETE FROM rita_measure WHERE source LIKE 'world:dynamics/dth/10%';
DELETE FROM rita_phys_law WHERE source = 'world:dynamics/dth/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dth/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dth/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dth/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dth/10';
DELETE FROM rita_param_sym WHERE sym IN ('Q_heat', 'c_heat', 'T_body', 'T_target', 'k_cool', 'epsilon_T');
DELETE FROM rita_process_role WHERE process IN ('proc:heating', 'proc:cooling', 'proc:thermal_conduction', 'proc:convection', 'proc:thermal_radiation');
DELETE FROM rita_process_rule WHERE process IN ('proc:heating', 'proc:cooling', 'proc:thermal_conduction', 'proc:convection', 'proc:thermal_radiation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:heating', 'proc:cooling', 'proc:thermal_conduction', 'proc:convection', 'proc:thermal_radiation');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:heating_process', 'object', 'нагрев', '', '', 'm', 'kb', 'world:dynamics/dth/10', 'kb', 'нагрев — повышение температуры тела при получении количества теплоты от источника'),
  ('obj:cooling_process', 'object', 'остывание', '', '', 'n', 'kb', 'world:dynamics/dth/10', 'kb', 'остывание — понижение температуры тела при передаче теплоты более холодной среде');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:heating_process', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:dynamics/dth/10', 'kb'),
  ('obj:cooling_process', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:dynamics/dth/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:heating_process', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'нагрев — повышение температуры тела при получении теплоты от источника', 'world:dynamics/dth/10'),
  ('obj:cooling_process', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'остывание — понижение температуры тела при передаче теплоты более холодной среде', 'world:dynamics/dth/10');

-- Удельная теплоёмкость при обычных условиях. Источник: А. В. Перышкин, «Физика. 8 класс»,
-- таблица удельных теплоёмкостей; для дерева — справочная таблица теплофизических свойств древесины.
REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water', 'specific_heat_capacity', 'удельная теплоёмкость воды', 4200, 1, 'Дж/(кг·К)', 'для воды при обычных условиях', 'kb', 'world:dynamics/dth/10 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплоёмкостей'),
  ('obj:iron', 'specific_heat_capacity', 'удельная теплоёмкость железа', 460, 1, 'Дж/(кг·К)', 'для железа при комнатной температуре', 'kb', 'world:dynamics/dth/10 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплоёмкостей'),
  ('obj:aluminium', 'specific_heat_capacity', 'удельная теплоёмкость алюминия', 920, 1, 'Дж/(кг·К)', 'для алюминия при комнатной температуре', 'kb', 'world:dynamics/dth/10 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплоёмкостей'),
  ('obj:copper', 'specific_heat_capacity', 'удельная теплоёмкость меди', 390, 1, 'Дж/(кг·К)', 'для меди при комнатной температуре', 'kb', 'world:dynamics/dth/10 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплоёмкостей'),
  ('obj:air', 'specific_heat_capacity', 'удельная теплоёмкость воздуха', 1000, 1, 'Дж/(кг·К)', 'для воздуха при обычных условиях', 'kb', 'world:dynamics/dth/10 — справочная таблица теплофизических свойств воздуха'),
  ('obj:wood', 'specific_heat_capacity', 'удельная теплоёмкость древесины', 1700, 1, 'Дж/(кг·К)', 'ориентировочно для сухой древесины; зависит от породы и влажности', 'kb', 'world:dynamics/dth/10 — USDA Forest Products Laboratory, Wood Handbook, thermal properties'),
  ('obj:glass', 'specific_heat_capacity', 'удельная теплоёмкость стекла', 840, 1, 'Дж/(кг·К)', 'для обычного натрий-кальциевого стекла при комнатной температуре', 'kb', 'world:dynamics/dth/10 — Большая российская энциклопедия, статья «Стекло»');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('Q_heat', 'quantity_heat', 'количество теплоты', 'Дж', 1),
  ('c_heat', 'specific_heat_capacity', 'удельная теплоёмкость', 'Дж/(кг·К)', 1),
  ('T_body', 'temperature', 'температура тела', 'К', 1),
  ('T_target', 'target_temperature', 'целевая температура', 'К', 1),
  ('k_cool', 'cooling_coefficient', 'коэффициент охлаждения', '1/с', 1),
  ('epsilon_T', 'temperature_tolerance', 'допуск температуры', 'К', 1);

REPLACE INTO rita_phys_law (id, n, name_ru, expr, note_ru, status, source) VALUES
  ('newton_cooling', 64, 'закон охлаждения Ньютона', 'dT/dt = -k*(T - T_medium)', 'скорость изменения температуры тела пропорциональна разности температур тела и среды', 'kb', 'world:dynamics/dth/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:heating', 'нагрев', 'thermal', 'источник передаёт телу количество теплоты; температура возрастает согласно Q = c·m·ΔT', 'world:dynamics/dth/10'),
  ('proc:cooling', 'остывание', 'thermal', 'тело передаёт теплоту среде; разность температур убывает по закону охлаждения Ньютона, равновесие — температура среды', 'world:dynamics/dth/10'),
  ('proc:thermal_conduction', 'теплопроводность', 'thermal', 'теплота распространяется внутри тела или между соприкасающимися телами без переноса вещества', 'world:dynamics/dth/10'),
  ('proc:convection', 'конвекция', 'thermal', 'теплота переносится потоками жидкости или газа вместе с движением вещества', 'world:dynamics/dth/10'),
  ('proc:thermal_radiation', 'тепловое излучение', 'thermal', 'энергия передаётся электромагнитным излучением и не требует материальной среды', 'world:dynamics/dth/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:heating', 'agent', 'obj:heat', 'источник теплоты'), ('proc:heating', 'object', 'obj:body', 'нагреваемое тело'),
  ('proc:cooling', 'object', 'obj:body', 'остывающее тело'), ('proc:cooling', 'medium', 'obj:air', 'окружающая среда'),
  ('proc:thermal_conduction', 'object', 'obj:body', 'тело'), ('proc:thermal_conduction', 'medium', 'obj:substance', 'соприкасающееся вещество'),
  ('proc:convection', 'object', 'obj:heat', 'переносимая теплота'), ('proc:convection', 'medium', 'obj:substance', 'жидкость или газ'),
  ('proc:thermal_radiation', 'agent', 'obj:radiation', 'излучение'), ('proc:thermal_radiation', 'object', 'obj:body', 'поглощающее тело');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:heating', 1, 'agent.Q', 'object.c * object.m * object.dT', 'Дж', 'количество теплоты при нагревании: Q = c·m·ΔT; А. В. Перышкин, «Физика. 8 класс», таблица формул тепловых явлений'),
  ('proc:heating', 2, 'object.T', 'object.T + object.dT', 'К', 'температура тела увеличивается на изменение температуры'),
  ('proc:cooling', 1, 'object.T', 'object.T - object.k * (object.T - exec.T) * dt', 'К', 'закон охлаждения Ньютона: скорость изменения температуры пропорциональна разности температур тела и среды');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:heating', 1, 'object.T >= object.T_target', 'object', 'нагрето', '', 1, 'тело нагрелось до {object.T} К; получено количество теплоты {agent.Q} Дж'),
  ('proc:cooling', 1, 'abs(object.T - exec.T) <= object.epsilon', 'object', 'равновесие', '', 1, 'тело достигло равновесия со средой: температура {object.T} К');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:heating', 'is_a', 'proc:a_accumulation', 'тепловая энергия накапливается в теле', 'world:dynamics/dth/10'),
  ('proc:heating', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dth/10'),
  ('proc:heating', 'concept', 'obj:heating_process', NULL, 'world:dynamics/dth/10'),
  ('proc:heating', 'law', 'heat', 'Q = c·m·ΔT', 'world:dynamics/dth/10'),
  ('proc:cooling', 'is_a', 'proc:a_decay', 'разность температур затухает', 'world:dynamics/dth/10'),
  ('proc:cooling', 'is_a', 'proc:a_equilibrium', 'конечное равновесие имеет температуру среды exec.T', 'world:dynamics/dth/10'),
  ('proc:cooling', 'concept', 'obj:cooling_process', NULL, 'world:dynamics/dth/10'),
  ('proc:cooling', 'law', 'newton_cooling', 'закон охлаждения Ньютона', 'world:dynamics/dth/10'),
  ('proc:heating', 'causes', 'proc:cooling', 'после прекращения источника тело может остывать', 'world:dynamics/dth/10'),
  ('proc:thermal_conduction', 'is_a', 'proc:a_spread', 'теплота распространяется по веществу', 'world:dynamics/dth/10'),
  ('proc:thermal_conduction', 'is_a', 'proc:a_transfer', NULL, 'world:dynamics/dth/10'),
  ('proc:thermal_conduction', 'concept', 'obj:thermal_conduction', NULL, 'world:dynamics/dth/10'),
  ('proc:convection', 'is_a', 'proc:a_transfer', 'поток вещества переносит теплоту', 'world:dynamics/dth/10'),
  ('proc:convection', 'is_a', 'proc:a_spread', NULL, 'world:dynamics/dth/10'),
  ('proc:convection', 'concept', 'obj:convection', NULL, 'world:dynamics/dth/10'),
  ('proc:thermal_radiation', 'is_a', 'proc:a_transfer', 'излучение переносит энергию', 'world:dynamics/dth/10'),
  ('proc:thermal_radiation', 'is_a', 'proc:a_spread', NULL, 'world:dynamics/dth/10'),
  ('proc:thermal_radiation', 'concept', 'obj:radiation', NULL, 'world:dynamics/dth/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:heating', 'proc:a_accumulation', 'object.q', 'agent.Q', 'world:dynamics/dth/10'),
  ('proc:cooling', 'proc:a_equilibrium', 'object.q', 'object.T', 'world:dynamics/dth/10'),
  ('proc:cooling', 'proc:a_equilibrium', 'object.q_eq', 'medium.T', 'world:dynamics/dth/10'),
  ('proc:cooling', 'proc:a_decay', 'object.rate', 'object.k', 'world:dynamics/dth/10'),
  ('proc:thermal_conduction', 'proc:a_spread', 'object.q', 'object.T', 'world:dynamics/dth/10'),
  ('proc:convection', 'proc:a_transfer', 'object.flow', 'medium.flow', 'world:dynamics/dth/10'),
  ('proc:thermal_radiation', 'proc:a_transfer', 'object.q', 'agent.Q', 'world:dynamics/dth/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:body', 'холодное', 'нагретое', 'proc:heating', 'температура тела достигла целевой температуры', 'self.T >= self.T_target', 1, 'world:dynamics/dth/10'),
  ('obj:body', 'нагретое', 'равновесное', 'proc:cooling', 'температура тела сравнялась с температурой среды', 'abs(self.T - exec.T) <= self.epsilon', 1, 'world:dynamics/dth/10');
