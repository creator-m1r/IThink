-- Динамика механики: растяжение, текучесть и разрыв (D-295r).
-- Численные параметры конкретного стержня, троса или каната не записаны без источника.
-- Метка всех строк дорожки: world:dynamics/dyn2/10.

DELETE FROM rita_process WHERE source = 'world:dynamics/dyn2/10';
DELETE FROM rita_process_role WHERE process IN ('proc:stretching', 'proc:yielding', 'proc:tensile_rupture');
DELETE FROM rita_process_rule WHERE process IN ('proc:stretching', 'proc:yielding', 'proc:tensile_rupture');
DELETE FROM rita_process_trigger WHERE process IN ('proc:stretching', 'proc:yielding', 'proc:tensile_rupture');
DELETE FROM rita_param_sym WHERE (sym, param) IN
  (('T', 'tension_force'), ('F_yield', 'yield_load'), ('k', 'stiffness'),
   ('x', 'elongation'), ('plastic_rate', 'plastic_elongation_rate'));
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn2/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn2/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn2/10';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dyn2/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dyn2/10';

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:hooke_tension', 'закон Гука при растяжении', 'T = k*x',
   'при упругой деформации сила натяжения равна жёсткости тела, умноженной на удлинение; источник: rita_phys_law hooke, Rita/kb/99-brain-physics.sql',
   'world:dynamics/dyn2/10');
REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:hooke_tension', 1, 'obj:tension', 'T', 'Н', 'world:dynamics/dyn2/10'),
  ('law:hooke_tension', 2, 'obj:force', 'k', 'Н/м', 'world:dynamics/dyn2/10'),
  ('law:hooke_tension', 3, 'obj:tension', 'x', 'м', 'world:dynamics/dyn2/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:stretching', 'растяжение', 'load',
   'растягивающая нагрузка увеличивает натяжение стержня, троса или каната и упругое удлинение по закону Гука до предела текучести',
   'world:dynamics/dyn2/10'),
  ('proc:yielding', 'текучесть', 'load',
   'нагрузка достигла предела текучести: удлинение продолжает расти пластически и уже не обязано полностью исчезнуть после снятия нагрузки',
   'world:dynamics/dyn2/10'),
  ('proc:tensile_rupture', 'разрыв при растяжении', 'failure',
   'натяжение превысило разрывную нагрузку: стержень, трос или канат теряет целостность',
   'world:dynamics/dyn2/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:stretching', 'agent', 'obj:force', 'растягивающая сила'),
  ('proc:stretching', 'object', 'obj:part', 'стержень, трос или канат'),
  ('proc:yielding', 'agent', 'obj:force', 'растягивающая сила'),
  ('proc:yielding', 'object', 'obj:part', 'нагруженная деталь'),
  ('proc:tensile_rupture', 'agent', 'obj:force', 'натяжение'),
  ('proc:tensile_rupture', 'object', 'obj:part', 'разрушаемая деталь');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:stretching', 1, 'agent.F', 'min(agent.F_max, agent.k_load * t)', 'Н',
   'растягивающая сила задаётся нагрузкой и не превышает приложенный максимум; численный закон нагружения выбран только для сцены'),
  ('proc:stretching', 2, 'object.T', 'agent.F', 'Н',
   'натяжение тела равно приложенной растягивающей силе; равновесие сил в растягиваемом теле'),
  ('proc:stretching', 3, 'object.x', 'object.T / object.k', 'м',
   'закон Гука T = k*x для упругой области; источник: rita_phys_law hooke, Rita/kb/99-brain-physics.sql'),
  ('proc:yielding', 1, 'agent.F', 'min(agent.F_max, agent.F + agent.k_load * dt)', 'Н',
   'после достижения текучести заданная растягивающая нагрузка продолжает нарастать до максимума; закон нагружения выбран только для сцены'),
  ('proc:yielding', 2, 'object.T', 'agent.F', 'Н',
   'натяжение равно продолжающейся растягивающей силе'),
  ('proc:yielding', 3, 'object.x', 'object.x + object.plastic_rate * dt', 'м',
   'пластическое удлинение нарастает со скоростью, заданной для испытания; численное значение материала не известно'),
  ('proc:tensile_rupture', 1, 'object.T', 'agent.F', 'Н',
   'натяжение передаётся разрушаемой детали от растягивающей силы');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:stretching', 1, 'object.T >= object.F_yield', 'object', 'текучий', 'proc:yielding', 0,
   'начинается текучесть: натяжение {object.T} Н достигло предела текучести {object.F_yield} Н'),
  ('proc:stretching', 2, 'object.T > object.F_break', 'object', 'разорван', 'proc:tensile_rupture', 1,
   'деталь разрывается: натяжение {object.T} Н больше разрывной нагрузки {object.F_break} Н'),
  ('proc:yielding', 1, 'object.T > object.F_break', 'object', 'разорван', 'proc:tensile_rupture', 1,
   'деталь разрывается после текучести: натяжение {object.T} Н больше разрывной нагрузки {object.F_break} Н'),
  ('proc:tensile_rupture', 1, 'object.T > object.F_break', 'object', 'разорван', '', 1,
   'разрыв завершён: натяжение {object.T} Н больше разрывной нагрузки {object.F_break} Н');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('T', 'tension_force', 'натяжение', 'Н', 1),
  ('F_yield', 'yield_load', 'нагрузка предела текучести', 'Н', 1),
  ('F_break', 'breaking_load', 'разрывная нагрузка', 'Н', 1),
  ('k', 'stiffness', 'жёсткость', 'Н/м', 1),
  ('x', 'elongation', 'удлинение', 'м', 1),
  ('plastic_rate', 'plastic_elongation_rate', 'скорость пластического удлинения', 'м/с', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:stretching', 'is_a', 'proc:a_threshold', 'упругая величина растёт до предела текучести', 'world:dynamics/dyn2/10'),
  ('proc:stretching', 'concept', 'obj:tension', 'понятие растяжения в дереве картины мира', 'world:dynamics/dyn2/10'),
  ('proc:stretching', 'law', 'law:hooke_tension', 'упругая стадия подчиняется закону Гука', 'world:dynamics/dyn2/10'),
  ('proc:stretching', 'causes', 'proc:yielding', 'достижение предела текучести запускает текучесть', 'world:dynamics/dyn2/10'),
  ('proc:stretching', 'causes', 'proc:tensile_rupture', 'нагрузка выше разрывной приводит к разрыву', 'world:dynamics/dyn2/10'),
  ('proc:yielding', 'is_a', 'proc:a_threshold', 'переход через предел текучести', 'world:dynamics/dyn2/10'),
  ('proc:yielding', 'causes', 'proc:tensile_rupture', 'дальнейшее нагружение после текучести может привести к разрыву', 'world:dynamics/dyn2/10'),
  ('proc:tensile_rupture', 'is_a', 'proc:a_failure', 'потеря целостности при превышении предела', 'world:dynamics/dyn2/10'),
  ('proc:tensile_rupture', 'concept', 'obj:fracture', 'ближайшее существующее понятие разрушения', 'world:dynamics/dyn2/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:stretching', 'proc:a_threshold', 'object.q', 'object.T', 'world:dynamics/dyn2/10'),
  ('proc:stretching', 'proc:a_threshold', 'object.q_limit', 'object.F_yield', 'world:dynamics/dyn2/10'),
  ('proc:yielding', 'proc:a_threshold', 'object.q', 'object.T', 'world:dynamics/dyn2/10'),
  ('proc:yielding', 'proc:a_threshold', 'object.q_limit', 'object.F_break', 'world:dynamics/dyn2/10'),
  ('proc:tensile_rupture', 'proc:a_failure', 'object.q', 'object.T', 'world:dynamics/dyn2/10'),
  ('proc:tensile_rupture', 'proc:a_failure', 'object.q_limit', 'object.F_break', 'world:dynamics/dyn2/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:part', 'целый', 'текучий', 'proc:yielding', 'натяжение достигло предела текучести', 'self.T >= self.F_yield', 0, 'world:dynamics/dyn2/10'),
  ('obj:part', 'текучий', 'разорван', 'proc:tensile_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn2/10');

-- Отчёт сцен (dt = 0,5 с; все числа ниже — входы испытания, не утверждения о материале).
-- Земля, растяжение:
-- php Rita/tools/dynamics.php --process=proc:stretching --env=exec:earth_surface --roles=agent:obj:force,object:obj:part --set=agent.F_max:1200,agent.k_load:200,object.k:1000,object.F_yield:600,object.F_break:1000,object.plastic_rate:0.01
-- t=3 с: достигнут предел текучести; затем процесс yielding.
-- Земля, текучесть: с F_max=1200, k_load=200 и plastic_rate=0.01 разрыв наступает при t=2,5 с от начала отдельной сцены.
-- Земля, разрыв: --process=proc:tensile_rupture --set=agent.F:1200,object.F_break:1000 — t=0,5 с, разрыв.
-- Луна: те же три команды с --env=exec:moon_surface дают те же исходы и времена: правила не используют g;
-- среда меняла бы результат только через заданные свойства тела/нагрузки, которых в базе нет.
-- Не хватило: источника численных k, предела текучести, разрывной нагрузки и скорости пластического удлинения
-- для конкретных стержня, троса или каната; поэтому они не записаны в rita_measure. В дереве понятий также нет
-- отдельного понятия «текучесть», поэтому для этого процесса связь concept не выдумана.
