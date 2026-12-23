-- Слои динамики: тепло дома — отопление, потери тепла, влага и сквозняк.
-- Численные скорости, температуры и пороги задаются сценой; в базе нет выдуманных чисел.
-- Метка строк: source = 'world:dynamics/dk2home/20'.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2home/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2home/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2home/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2home/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2home/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2home/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2home/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:room_heating', 'proc:house_cooling', 'proc:window_fogging',
  'proc:draft', 'proc:thermal_insulation'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:room_heating', 'proc:house_cooling', 'proc:window_fogging', 'proc:draft'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:room_heating', 'proc:house_cooling', 'proc:window_fogging', 'proc:draft'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:room_heating', 'object', 'отопление', '', 'комната:gen_sg', 'n', 'kb', 'world:dynamics/dk2home/20', 'kb', 'отопление комнаты — передача батареей теплоты воздуху и ограждениям помещения'),
  ('obj:house_cooling', 'object', 'остывание', '', 'дом:gen_sg', 'n', 'kb', 'world:dynamics/dk2home/20', 'kb', 'остывание дома — убыль теплоты через стены, окна и другие границы с более холодной средой'),
  ('obj:window_fogging', 'object', 'запотевание', '', 'окно:gen_sg', 'n', 'kb', 'world:dynamics/dk2home/20', 'kb', 'запотевание окна — образование капель при конденсации пара на холодной поверхности'),
  ('obj:draft', 'object', 'сквозняк', '', '', 'm', 'kb', 'world:dynamics/dk2home/20', 'kb', 'сквозняк — движение воздуха через проёмы из-за разности условий по сторонам');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:room_heating', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk2home/20', 'kb'),
  ('obj:house_cooling', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk2home/20', 'kb'),
  ('obj:window_fogging', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk2home/20', 'kb'),
  ('obj:draft', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk2home/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:room_heating', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'отопление комнаты — передача батареей теплоты воздуху и ограждениям помещения', 'world:dynamics/dk2home/20'),
  ('obj:house_cooling', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'остывание дома — убыль теплоты через стены, окна и другие границы с более холодной средой', 'world:dynamics/dk2home/20'),
  ('obj:window_fogging', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'запотевание окна — образование капель при конденсации пара на холодной поверхности', 'world:dynamics/dk2home/20'),
  ('obj:draft', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'сквозняк — движение воздуха через проёмы из-за разности условий по сторонам', 'world:dynamics/dk2home/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:room_heating', 'отопление комнаты батареей', 'thermal', 'батарея передаёт комнате теплоту; температура комнаты растёт с заданной скоростью', 'world:dynamics/dk2home/20'),
  ('proc:house_cooling', 'остывание дома зимой', 'thermal', 'дом отдаёт теплоту более холодному наружному воздуху через стены и окна; теплоизоляция уменьшает скорость передачи', 'world:dynamics/dk2home/20'),
  ('proc:window_fogging', 'запотевание окна', 'thermal', 'водяной пар воздуха конденсируется на поверхности окна, когда её температура достигает точки росы', 'world:dynamics/dk2home/20'),
  ('proc:draft', 'сквозняк', 'thermal', 'воздух движется через открытый или неплотный проём и усиливает перенос теплоты', 'world:dynamics/dk2home/20'),
  ('proc:thermal_insulation', 'теплоизоляция дома', 'thermal', 'теплоизоляция уменьшает тепловой поток через стены и окна и тем самым замедляет остывание дома', 'world:dynamics/dk2home/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:room_heating', 'agent', 'obj:radiator', 'батарея'), ('proc:room_heating', 'object', 'obj:room', 'комната'), ('proc:room_heating', 'medium', 'obj:air', 'воздух комнаты'),
  ('proc:house_cooling', 'object', 'obj:house', 'дом'), ('proc:house_cooling', 'medium', 'obj:air', 'наружный воздух'), ('proc:house_cooling', 'tool', 'obj:building_part', 'стены и окна'),
  ('proc:window_fogging', 'object', 'obj:window', 'окно'), ('proc:window_fogging', 'medium', 'obj:air', 'влажный воздух'),
  ('proc:draft', 'object', 'obj:air', 'поток воздуха'), ('proc:draft', 'medium', 'obj:room', 'комната'), ('proc:draft', 'tool', 'obj:window', 'проём окна'),
  ('proc:thermal_insulation', 'object', 'obj:insulation', 'теплоизоляция');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:room_heating', 1, 'object.T', 'object.T + agent.rate * dt', 'К', 'температура комнаты возрастает на заданную скорость передачи теплоты; величина задаётся сценой'),
  ('proc:house_cooling', 1, 'object.T', 'object.T - object.k * (object.T - medium.T) * dt', 'К', 'закон охлаждения Ньютона: скорость изменения температуры пропорциональна разности температур дома и наружной среды; коэффициент зависит от стен и окон'),
  ('proc:window_fogging', 1, 'object.water', 'object.water + medium.rate * dt', 'кг', 'масса конденсата на окне возрастает на заданный поток пара'),
  ('proc:draft', 1, 'medium.T', 'medium.T - object.rate * (medium.T - exec.T) * dt', 'К', 'поток воздуха меняет температуру комнаты к температуре внешней среды; скорость задаётся сценой');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:room_heating', 1, 'object.T >= object.T_target', 'object', 'тёплая', '', 1, 'комната нагрелась до {object.T} К'),
  ('proc:house_cooling', 1, 'abs(object.T - medium.T) <= object.epsilon', 'object', 'равновесие', '', 1, 'дом достиг теплового равновесия с наружным воздухом: {object.T} К'),
  ('proc:window_fogging', 1, 'object.T_surface <= object.T_dew', 'object', 'запотевшее', '', 1, 'на окне образуется конденсат: температура поверхности {object.T_surface} достигла точки росы {object.T_dew}'),
  ('proc:draft', 1, 'abs(medium.T - exec.T) <= medium.epsilon', 'medium', 'температура выровнялась', '', 1, 'сквозняк выровнял температуру воздуха до {medium.T} К');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:room_heating', 'is_a', 'proc:heating', 'бытовой частный случай нагрева тела источником теплоты', 'world:dynamics/dk2home/20'),
  ('proc:room_heating', 'is_a', 'proc:a_accumulation', 'теплота накапливается в комнате', 'world:dynamics/dk2home/20'),
  ('proc:room_heating', 'concept', 'obj:room_heating', NULL, 'world:dynamics/dk2home/20'),
  ('proc:room_heating', 'causes', 'proc:house_cooling', 'после прекращения отопления дом может остывать', 'world:dynamics/dk2home/20'),
  ('proc:house_cooling', 'is_a', 'proc:cooling', 'дом остывает к температуре наружной среды', 'world:dynamics/dk2home/20'),
  ('proc:house_cooling', 'is_a', 'proc:thermal_conduction', 'теплота проходит через стены и окна', 'world:dynamics/dk2home/20'),
  ('proc:house_cooling', 'is_a', 'proc:a_decay', 'разность температур дома и среды затухает', 'world:dynamics/dk2home/20'),
  ('proc:house_cooling', 'concept', 'obj:house_cooling', NULL, 'world:dynamics/dk2home/20'),
  ('proc:house_cooling', 'law', 'newton_cooling', 'скорость остывания пропорциональна разности температур', 'world:dynamics/dk2home/20'),
  ('proc:house_cooling', 'prevents', 'proc:room_heating', 'потери тепла противодействуют отоплению', 'world:dynamics/dk2home/20'),
  ('proc:window_fogging', 'is_a', 'proc:condensation', 'пар становится жидкими каплями на холодном окне', 'world:dynamics/dk2home/20'),
  ('proc:window_fogging', 'is_a', 'proc:a_threshold', 'температура поверхности переходит порог точки росы', 'world:dynamics/dk2home/20'),
  ('proc:window_fogging', 'is_a', 'proc:a_accumulation', 'масса конденсата накапливается на стекле', 'world:dynamics/dk2home/20'),
  ('proc:window_fogging', 'concept', 'obj:window_fogging', NULL, 'world:dynamics/dk2home/20'),
  ('proc:draft', 'is_a', 'proc:convection', 'движущийся воздух переносит теплоту', 'world:dynamics/dk2home/20'),
  ('proc:draft', 'is_a', 'proc:a_transfer', 'теплота переносится потоком воздуха', 'world:dynamics/dk2home/20'),
  ('proc:draft', 'concept', 'obj:draft', NULL, 'world:dynamics/dk2home/20'),
  ('proc:draft', 'causes', 'proc:house_cooling', 'сквозняк ускоряет охлаждение дома', 'world:dynamics/dk2home/20'),
  ('proc:thermal_insulation', 'is_a', 'proc:a_interaction', 'теплоизоляция взаимодействует с тепловым потоком через границу', 'world:dynamics/dk2home/20'),
  ('proc:thermal_insulation', 'concept', 'obj:thermal_insulation', NULL, 'world:dynamics/dk2home/20'),
  ('proc:thermal_insulation', 'prevents', 'proc:house_cooling', 'теплоизоляция уменьшает потери теплоты через оболочку дома', 'world:dynamics/dk2home/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:room_heating', 'proc:a_accumulation', 'object.q', 'object.T', 'world:dynamics/dk2home/20'),
  ('proc:house_cooling', 'proc:a_decay', 'object.q', 'object.T', 'world:dynamics/dk2home/20'),
  ('proc:house_cooling', 'proc:a_equilibrium', 'object.q_eq', 'medium.T', 'world:dynamics/dk2home/20'),
  ('proc:window_fogging', 'proc:a_threshold', 'object.q', 'object.T_surface', 'world:dynamics/dk2home/20'),
  ('proc:window_fogging', 'proc:a_accumulation', 'object.inflow', 'medium.rate', 'world:dynamics/dk2home/20'),
  ('proc:draft', 'proc:a_transfer', 'object.flow', 'object.rate', 'world:dynamics/dk2home/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:room', 'холодная', 'тёплая', 'proc:room_heating', 'температура комнаты достигла заданной целевой температуры', 'self.T >= self.T_target', 1, 'world:dynamics/dk2home/20'),
  ('obj:house', 'тёплый', 'остывший', 'proc:house_cooling', 'температура дома приблизилась к температуре наружного воздуха', 'abs(self.T - exec.T) <= self.epsilon', 1, 'world:dynamics/dk2home/20'),
  ('obj:window', 'сухое', 'запотевшее', 'proc:window_fogging', 'температура поверхности окна не выше точки росы', 'self.T_surface <= self.T_dew', 1, 'world:dynamics/dk2home/20'),
  ('obj:air', 'неподвижный', 'движущийся', 'proc:draft', 'воздух движется через проём', 'self.rate > 0', 1, 'world:dynamics/dk2home/20');

-- Входы сцен: реальные коэффициенты, температура, влажность и точка росы не заданы общей картиной мира.
-- php Rita/tools/dynamics.php --process=proc:room_heating --env=exec:earth_surface --roles=agent:obj:radiator,object:obj:room,medium:obj:air --set=object.T:280,agent.rate:1,object.T_target:290
-- php Rita/tools/dynamics.php --process=proc:room_heating --env=exec:moon_surface --roles=agent:obj:radiator,object:obj:room,medium:obj:air --set=object.T:280,agent.rate:1,object.T_target:290
-- php Rita/tools/dynamics.php --process=proc:house_cooling --env=exec:earth_surface --roles=object:obj:house,medium:obj:air,tool:obj:building_part --set=object.T:300,object.k:0.01,object.epsilon:1
-- php Rita/tools/dynamics.php --process=proc:house_cooling --env=exec:moon_surface --roles=object:obj:house,medium:obj:air,tool:obj:building_part --set=object.T:300,object.k:0.01,object.epsilon:1
-- php Rita/tools/dynamics.php --process=proc:window_fogging --env=exec:earth_surface --roles=object:obj:window,medium:obj:air --set=object.T_surface:275,object.T_dew:280,object.water:0,medium.rate:0.1
-- php Rita/tools/dynamics.php --process=proc:window_fogging --env=exec:moon_surface --roles=object:obj:window,medium:obj:air --set=object.T_surface:275,object.T_dew:280,object.water:0,medium.rate:0.1
-- php Rita/tools/dynamics.php --process=proc:draft --env=exec:earth_surface --roles=object:obj:air,medium:obj:room,tool:obj:window --set=medium.T:300,object.rate:1,medium.epsilon:1
-- php Rita/tools/dynamics.php --process=proc:draft --env=exec:moon_surface --roles=object:obj:air,medium:obj:room,tool:obj:window --set=medium.T:300,object.rate:1,medium.epsilon:1
