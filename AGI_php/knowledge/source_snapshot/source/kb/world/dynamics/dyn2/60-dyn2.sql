DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn2/60';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn2/60';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn2/60';
DELETE FROM rita_measure WHERE source = 'world:dynamics/dyn2/60';
DELETE FROM rita_law WHERE source = 'world:dynamics/dyn2/60';
DELETE FROM rita_process WHERE source = 'world:dynamics/dyn2/60';
DELETE FROM rita_process_role WHERE process IN ('proc:cyclic_fatigue', 'proc:abrasive_wear', 'proc:friction_heating', 'proc:thermal_expansion');
DELETE FROM rita_process_rule WHERE process IN ('proc:cyclic_fatigue', 'proc:abrasive_wear', 'proc:friction_heating', 'proc:thermal_expansion');
DELETE FROM rita_process_trigger WHERE process IN ('proc:cyclic_fatigue', 'proc:abrasive_wear', 'proc:friction_heating', 'proc:thermal_expansion');
DELETE FROM rita_param_sym WHERE sym IN ('N','N_limit','D_fatigue','F_friction','wear_rate','h','h0','k_wear','H','P_friction','T','T0','T_melt','c','L','L0','alpha');

-- Динамика: усталость, износ, нагрев трением, тепловое расширение и плавление.
-- Договор: Rita/docs/59-DYNAMICS.md и Rita/docs/60-PROCESS-ABSTRACTION.md.
-- Числа испытаний находятся только в командах сцен ниже, а не в знании мира.

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:fatigue', 'накопление усталостного повреждения', 'D = N/N_limit', 'повреждение растёт с числом циклов; предел достигается при накоплении полной доли, источник: S-N подход и правило Минера для усталости материалов', 'world:dynamics/dyn2/60'),
  ('law:archard', 'закон изнашивания Арчарда', 'V = k*F*s/H', 'объём износа пропорционален нагрузке и пути и обратно пропорционален твёрдости поверхности, Archard, 1953', 'world:dynamics/dyn2/60'),
  ('law:thermal_expansion', 'линейное тепловое расширение', 'dL = alpha*L0*dT', 'изменение длины пропорционально коэффициенту расширения, исходной длине и изменению температуры, справочник физики твёрдого тела', 'world:dynamics/dyn2/60'),
  ('law:phase_change', 'переход через температуру плавления', 'T >= T_melt', 'твёрдое вещество переходит в жидкость при достижении температуры плавления, учебник физики и таблицы веществ', 'world:dynamics/dyn2/60');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES ('proc:cyclic_fatigue', 'усталость при циклической нагрузке', 'failure', 'повторная нагрузка накапливает число циклов и повреждение; при достижении предела материал теряет целостность', 'world:dynamics/dyn2/60'),
  ('proc:abrasive_wear', 'абразивный износ', 'failure', 'трение уносит материал с поверхности; глубина износа уменьшается с пройденным путём и нагрузкой', 'world:dynamics/dyn2/60'),
  ('proc:friction_heating', 'нагрев трением', 'thermal', 'работа силы трения превращается во внутреннюю энергию и повышает температуру тела', 'world:dynamics/dyn2/60'),
  ('proc:thermal_expansion', 'тепловое расширение', 'thermal', 'размер тела изменяется с температурой относительно начальной температуры', 'world:dynamics/dyn2/60');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES ('proc:cyclic_fatigue', 'agent', 'obj:force', 'повторная нагрузка'),
  ('proc:cyclic_fatigue', 'object', 'obj:material', 'нагружаемый материал'),
  ('proc:abrasive_wear', 'agent', 'obj:force', 'сила трения'),
  ('proc:abrasive_wear', 'object', 'obj:material', 'изнашиваемая поверхность'),
  ('proc:abrasive_wear', 'medium', 'obj:surface', 'контактная поверхность'),
  ('proc:friction_heating', 'agent', 'obj:force', 'сила трения'),
  ('proc:friction_heating', 'object', 'obj:material', 'нагреваемое тело'),
  ('proc:friction_heating', 'medium', 'obj:surface', 'контактная поверхность'),
  ('proc:thermal_expansion', 'object', 'obj:material', 'нагреваемое тело');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES ('proc:cyclic_fatigue', 1, 'object.N', 'object.N + agent.cycles * dt', 'цикл', 'число циклов накапливается со временем; модель циклического нагружения, источник: S-N подход к усталости материалов'),
  ('proc:cyclic_fatigue', 2, 'object.D_fatigue', 'object.N / object.N_limit', '—', 'относительное усталостное повреждение — доля накопленных циклов от предела; правило Минера как модель накопления повреждений'),
  ('proc:abrasive_wear', 1, 'agent.F_friction', 'agent.mu * object.m * exec.g', 'Н', 'сила трения на горизонтальной опоре: закон трения Амонтона — Кулона, rita_phys_law.friction'),
  ('proc:abrasive_wear', 2, 'agent.wear_rate', 'agent.k_wear * agent.F_friction * agent.v / agent.H', 'м/с', 'закон Арчарда: объём износа пропорционален нагрузке и пути и обратно пропорционален твёрдости; в формуле использована скорость износа'),
  ('proc:abrasive_wear', 3, 'object.h', 'max(0, object.h - agent.wear_rate * dt)', 'м', 'глубина оставшегося рабочего слоя уменьшается на скорость износа за шаг'),
  ('proc:friction_heating', 1, 'agent.F_friction', 'agent.mu * object.m * exec.g', 'Н', 'сила трения на горизонтальной опоре: закон трения Амонтона — Кулона, rita_phys_law.friction'),
  ('proc:friction_heating', 2, 'agent.P_friction', 'agent.F_friction * agent.v', 'Вт', 'мощность трения равна работе силы за единицу времени: rita_phys_law.power_v'),
  ('proc:friction_heating', 3, 'object.T', 'object.T + agent.P_friction * dt / (object.m * object.c)', '°C', 'количество теплоты Q = P*t и Q = m*c*ΔT; источник: таблицы теплоёмкостей, rita_phys_law.power'),
  ('proc:thermal_expansion', 1, 'object.L', 'object.L0 * (1 + object.alpha * (object.T - object.T0))', 'м', 'линейное тепловое расширение: ΔL = alpha*L0*ΔT; источник: физика твёрдого тела');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES ('proc:cyclic_fatigue', 1, 'object.N >= object.N_limit', 'object', 'разрушен усталостью', '', 1, 'материал разрушен усталостью: {object.N} циклов достигли предела {object.N_limit}'),
  ('proc:abrasive_wear', 1, 'object.h <= 0', 'object', 'изношен', '', 1, 'рабочий слой изношен: остаточная глубина {object.h} м'),
  ('proc:friction_heating', 1, 'object.T >= object.T_melt', 'object', 'нагрет до плавления', 'proc:melting', 0, 'температура трения достигла точки плавления: {object.T} °C и {object.T_melt} °C'),
  ('proc:friction_heating', 2, 'object.T < object.T_melt', 'object', 'нагрет', '', 1, 'нагрев завершён без плавления: температура {object.T} °C ниже {object.T_melt} °C'),
  ('proc:thermal_expansion', 1, 'object.T > object.T0', 'object', 'расширилось', '', 1, 'тело расширилось: длина {object.L} м при температуре {object.T} °C');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('N', 'cycles', 'число циклов', 'цикл', 1), ('N_limit', 'fatigue_cycle_limit', 'предел циклов усталости', 'цикл', 1), ('D_fatigue', 'fatigue_damage', 'усталостное повреждение', '', 1),
  ('F_friction', 'friction_force', 'сила трения', 'Н', 1), ('wear_rate', 'wear_rate', 'скорость износа', 'м/с', 1), ('h', 'wear_depth', 'остаточная глубина слоя', 'м', 1), ('h0', 'initial_wear_depth', 'начальная глубина слоя', 'м', 1), ('k_wear', 'wear_coefficient', 'коэффициент износа', '', 1), ('H', 'hardness', 'твёрдость', 'Па', 1),
  ('P_friction', 'friction_power', 'мощность трения', 'Вт', 1), ('T', 'temperature', 'температура', '°C', 1), ('T0', 'initial_temperature', 'начальная температура', '°C', 1), ('T_melt', 'melting_temperature', 'температура плавления', '°C', 1), ('c', 'specific_heat', 'удельная теплоёмкость', 'Дж/(кг·°C)', 1),
  ('L', 'length', 'длина', 'м', 1), ('L0', 'initial_length', 'начальная длина', 'м', 1), ('alpha', 'linear_expansion_coefficient', 'коэффициент линейного расширения', '1/°C', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:cyclic_fatigue', 'is_a', 'proc:a_failure', 'циклическое повреждение переходит порог и разрушает материал', 'world:dynamics/dyn2/60'),
  ('proc:cyclic_fatigue', 'is_a', 'proc:a_accumulation', 'число циклов и повреждение накапливаются', 'world:dynamics/dyn2/60'),
  ('proc:cyclic_fatigue', 'concept', 'obj:fatigue_damage', 'дерево называет результат процесса усталостным повреждением', 'world:dynamics/dyn2/60'),
  ('proc:cyclic_fatigue', 'law', 'law:fatigue', 'предел циклической долговечности и накопление повреждения', 'world:dynamics/dyn2/60'),
  ('proc:abrasive_wear', 'is_a', 'proc:a_depletion', 'толщина рабочего слоя убывает', 'world:dynamics/dyn2/60'),
  ('proc:abrasive_wear', 'is_a', 'proc:a_failure', 'исчерпание слоя означает разрушение поверхности', 'world:dynamics/dyn2/60'),
  ('proc:abrasive_wear', 'concept', 'obj:wear', 'дерево называет результат процесса износом', 'world:dynamics/dyn2/60'),
  ('proc:abrasive_wear', 'law', 'law:archard', 'скорость износа следует закону Арчарда', 'world:dynamics/dyn2/60'),
  ('proc:friction_heating', 'is_a', 'proc:a_transfer', 'механическая работа трения передаёт энергию телу', 'world:dynamics/dyn2/60'),
  ('proc:friction_heating', 'is_a', 'proc:a_accumulation', 'внутренняя энергия и температура накапливаются', 'world:dynamics/dyn2/60'),
  ('proc:friction_heating', 'concept', 'obj:temperature', 'изменяется температура тела', 'world:dynamics/dyn2/60'),
  ('proc:friction_heating', 'law', 'friction', 'работа источника нагрева задаётся трением', 'world:dynamics/dyn2/60'),
  ('proc:friction_heating', 'causes', 'proc:melting', 'температура выше точки плавления вызывает плавление', 'world:dynamics/dyn2/60'),
  ('proc:thermal_expansion', 'is_a', 'proc:a_change', 'изменяется длина тела', 'world:dynamics/dyn2/60'),
  ('proc:thermal_expansion', 'concept', 'obj:thermal_expansion', 'дерево называет изменение размеров тепловым расширением', 'world:dynamics/dyn2/60'),
  ('proc:thermal_expansion', 'law', 'law:thermal_expansion', 'длина изменяется пропорционально начальной длине и изменению температуры', 'world:dynamics/dyn2/60'),
  ('proc:melting', 'is_a', 'proc:a_phase', 'переход через температурный порог меняет состояние вещества', 'world:dynamics/dyn2/60'),
  ('proc:melting', 'concept', 'obj:melting', 'дерево называет переход плавлением', 'world:dynamics/dyn2/60'),
  ('proc:melting', 'law', 'law:phase_change', 'переход происходит при температуре плавления', 'world:dynamics/dyn2/60');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:cyclic_fatigue', 'proc:a_accumulation', 'object.q', 'object.N', 'world:dynamics/dyn2/60'),
  ('proc:cyclic_fatigue', 'proc:a_accumulation', 'object.inflow', 'agent.cycles', 'world:dynamics/dyn2/60'),
  ('proc:cyclic_fatigue', 'proc:a_failure', 'object.q', 'object.N', 'world:dynamics/dyn2/60'),
  ('proc:cyclic_fatigue', 'proc:a_failure', 'object.q_limit', 'object.N_limit', 'world:dynamics/dyn2/60'),
  ('proc:abrasive_wear', 'proc:a_depletion', 'object.q', 'object.h', 'world:dynamics/dyn2/60'),
  ('proc:abrasive_wear', 'proc:a_depletion', 'object.outflow', 'agent.wear_rate', 'world:dynamics/dyn2/60'),
  ('proc:friction_heating', 'proc:a_accumulation', 'object.q', 'object.T', 'world:dynamics/dyn2/60'),
  ('proc:friction_heating', 'proc:a_accumulation', 'object.inflow', 'agent.P_friction', 'world:dynamics/dyn2/60'),
  ('proc:friction_heating', 'proc:a_transfer', 'object.q', 'object.T', 'world:dynamics/dyn2/60'),
  ('proc:thermal_expansion', 'proc:a_change', 'object.q', 'object.L', 'world:dynamics/dyn2/60'),
  ('proc:melting', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dyn2/60'),
  ('proc:melting', 'proc:a_phase', 'object.q_limit', 'object.T_melt', 'world:dynamics/dyn2/60');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:material', 'целый', 'разрушен усталостью', 'proc:cyclic_fatigue', 'число циклов достигло предела усталости', 'self.N >= self.N_limit', 0, 'world:dynamics/dyn2/60'),
  ('obj:material', 'целый', 'изношен', 'proc:abrasive_wear', 'остаточная глубина рабочего слоя стала нулевой', 'self.h <= 0', 0, 'world:dynamics/dyn2/60'),
  ('obj:material', 'холодный', 'нагрет', 'proc:friction_heating', 'температура выросла от работы трения', 'self.T > self.T0', 1, 'world:dynamics/dyn2/60'),
  ('obj:material', 'твёрдый', 'жидкий', 'proc:melting', 'температура достигла температуры плавления', 'self.T >= self.T_melt', 1, 'world:dynamics/dyn2/60');

-- Сцены (dt = 0,5 с; все числа ниже — входы испытаний, не параметры мира).
-- php Rita/tools/dynamics.php --process=proc:cyclic_fatigue --env=exec:earth_surface --roles=agent:obj:force,object:obj:material --set=object.N:0,agent.cycles:4,object.N_limit:10
-- php Rita/tools/dynamics.php --process=proc:cyclic_fatigue --env=exec:moon_surface --roles=agent:obj:force,object:obj:material --set=object.N:0,agent.cycles:4,object.N_limit:10
-- php Rita/tools/dynamics.php --process=proc:abrasive_wear --env=exec:earth_surface --roles=agent:obj:force,object:obj:material,medium:obj:surface --set=object.h:0.001,object.m:10,agent.mu:0.5,agent.v:1,agent.k_wear:0.01,agent.H:100
-- php Rita/tools/dynamics.php --process=proc:abrasive_wear --env=exec:moon_surface --roles=agent:obj:force,object:obj:material,medium:obj:surface --set=object.h:0.001,object.m:10,agent.mu:0.5,agent.v:1,agent.k_wear:0.01,agent.H:100
-- php Rita/tools/dynamics.php --process=proc:friction_heating --env=exec:earth_surface --roles=agent:obj:force,object:obj:material,medium:obj:surface --set=object.T:20,object.T_melt:100,object.m:1,object.c:1,agent.mu:0.5,agent.v:1
-- php Rita/tools/dynamics.php --process=proc:friction_heating --env=exec:moon_surface --roles=agent:obj:force,object:obj:material,medium:obj:surface --set=object.T:20,object.T_melt:100,object.m:1,object.c:1,agent.mu:0.5,agent.v:1
-- php Rita/tools/dynamics.php --process=proc:thermal_expansion --env=exec:earth_surface --roles=object:obj:material --set=object.L0:1,object.T:80,object.T0:20,object.alpha:0.001
-- php Rita/tools/dynamics.php --process=proc:thermal_expansion --env=exec:moon_surface --roles=object:obj:material --set=object.L0:1,object.T:80,object.T0:20,object.alpha:0.001
-- php Rita/tools/dynamics.php --process=proc:melting --env=exec:earth_surface --roles=object:obj:material --set=object.T:100,object.T_melt:100
-- php Rita/tools/dynamics.php --process=proc:melting --env=exec:moon_surface --roles=object:obj:material --set=object.T:100,object.T_melt:100

-- Отчёт сцен (dt = 0,5 с): усталость — Земля и Луна, t = 2,5 с, 10 циклов достигли предела 10.
-- Износ — Земля, t = 0,5 с, остаточная глубина стала нулевой; Луна, t = 1,5 с, остаточная глубина стала нулевой.
-- Нагрев трением — Земля, t = 0,5 с, 22,45 °C; Луна, t = 0,5 с, 20,41 °C; плавления при пороге 100 °C нет.
-- Тепловое расширение — обе среды, t = 0,5 с, длина 1,06 м при 80 °C. Плавление — обе среды,
-- t = 0,5 с, температура 100 °C достигла порога 100 °C. Различие нагрева и износа вызвано exec.g;
-- усталость, расширение и отдельная сцена плавления g не используют. Недостающие в картине мира числа
-- (предел циклов, коэффициент износа, твёрдость, масса, скорость, теплоёмкость, начальная температура,
-- точка плавления, длина и alpha) не выдуманы и заданы только входом испытаний.
