-- Электрические устройства: зарядка телефона и связи электрического питания с бытовыми приборами.
-- Числа устройств не заданы: мощность, начальная и предельная энергия приходят из сцены.
-- Процессы электромотора и лампы, холодильника, плиты и утюга принадлежат другим файлам;
-- здесь только связи с ними, без повторного объявления ролей, правил и переходов.
-- Метка строк: source = 'world:dynamics/dk2el/30'.

DELETE FROM rita_law WHERE source = 'world:dynamics/dk2el/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk2el/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2el/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2el/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2el/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2el/30';
DELETE FROM rita_param_sym WHERE sym IN ('charge_energy', 'charge_limit', 'input_power');
DELETE FROM rita_process_role WHERE process IN ('proc:phone_charging');
DELETE FROM rita_process_rule WHERE process IN ('proc:phone_charging');
DELETE FROM rita_process_trigger WHERE process IN ('proc:phone_charging');
DELETE FROM rita_process_verb WHERE process IN ('proc:phone_charging');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dk2el_power_energy', 'энергия по мощности и времени', 'E = P*t',
   'переданная энергия равна мощности, умноженной на время; источник: учебник физики, раздел «Работа и мощность»',
   'world:dynamics/dk2el/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dk2el_power_energy', 1, 'obj:energy', 'E', 'Дж', 'world:dynamics/dk2el/30'),
  ('law:dk2el_power_energy', 2, 'obj:power', 'P', 'Вт', 'world:dynamics/dk2el/30'),
  ('law:dk2el_power_energy', 3, 'obj:time', 't', 'с', 'world:dynamics/dk2el/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:phone_charging', 'зарядка телефона', 'electric',
   'электрическая энергия передаётся телефону; запас энергии растёт по мощности зарядного устройства и времени до предела заряда',
   'world:dynamics/dk2el/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:phone_charging', 'agent', 'obj:device', 'зарядное устройство'),
  ('proc:phone_charging', 'object', 'obj:phone', 'телефон'),
  ('proc:phone_charging', 'medium', 'obj:electricity', 'электричество');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:phone_charging', 1, 'object.E', 'object.E + agent.P * dt', 'Дж',
   'запас энергии телефона увеличивается на мощность зарядки за шаг; E = P*t, источник: law:dk2el_power_energy');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:phone_charging', 1, 'object.E >= object.E_full', 'object', 'заряжен', '', 1,
   'телефон заряжен: запас энергии {object.E} Дж достиг предела {object.E_full} Дж');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:phone_charging', 'is_a', 'proc:a_accumulation', 'запас энергии телефона накапливается', 'world:dynamics/dk2el/30'),
  ('proc:phone_charging', 'is_a', 'proc:a_transfer', 'энергия переходит от зарядного устройства к телефону через электричество', 'world:dynamics/dk2el/30'),
  ('proc:phone_charging', 'concept', 'obj:phone', 'телефон как устройство, претерпевающее зарядку', 'world:dynamics/dk2el/30'),
  ('proc:phone_charging', 'law', 'law:dk2el_power_energy', 'мощность и время определяют переданную энергию', 'world:dynamics/dk2el/30'),
  ('proc:refrigeration', 'causes', 'proc:cooling', 'работа холодильника отводит тепло и вызывает охлаждение', 'world:dynamics/dk2el/30'),
  ('proc:thermostat_feedback', 'prevents', 'proc:engine_overheating', 'термостатная обратная связь предотвращает перегрев при достижении предела', 'world:dynamics/dk2el/30'),
  ('proc:electric_motor_transformation', 'causes', 'proc:heating', 'потери электродвигателя переходят в тепло', 'world:dynamics/dk2el/30'),
  ('proc:electric_lamp_transformation', 'causes', 'proc:heating', 'часть энергии лампы превращается в тепло', 'world:dynamics/dk2el/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:phone_charging', 'proc:a_accumulation', 'object.q', 'object.E', 'world:dynamics/dk2el/30'),
  ('proc:phone_charging', 'proc:a_accumulation', 'object.inflow', 'agent.P', 'world:dynamics/dk2el/30'),
  ('proc:phone_charging', 'proc:a_transfer', 'object.q', 'object.E', 'world:dynamics/dk2el/30'),
  ('proc:phone_charging', 'proc:a_transfer', 'object.flow', 'agent.P', 'world:dynamics/dk2el/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:phone', 'разряжен', 'заряжается', 'proc:phone_charging', 'к телефону подведена положительная мощность', 'self.E < self.E_full and self.P > 0', 1, 'world:dynamics/dk2el/30'),
  ('obj:phone', 'заряжается', 'заряжен', 'proc:phone_charging', 'запас энергии телефона достиг предела заряда', 'self.E >= self.E_full', 1, 'world:dynamics/dk2el/30');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('charge_energy', 'energy', 'запас энергии телефона', 'Дж', 1),
  ('charge_limit', 'full_energy', 'предел энергии заряда', 'Дж', 1),
  ('input_power', 'power', 'мощность зарядки', 'Вт', 1);

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:phone_charging', 'заряжаться'),
  ('proc:phone_charging', 'зарядить'),
  ('proc:phone_charging', 'заряжать');

-- Сцены с одинаковыми входными данными на двух средах:
-- php Rita/tools/dynamics.php --process=proc:phone_charging --env=exec:earth_surface --roles=agent:obj:device,object:obj:phone,medium:obj:electricity --set=agent.P:10,object.E:0,object.E_full:100
-- php Rita/tools/dynamics.php --process=proc:phone_charging --env=exec:moon_surface --roles=agent:obj:device,object:obj:phone,medium:obj:electricity --set=agent.P:10,object.E:0,object.E_full:100
