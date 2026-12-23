-- Динамика dyn3: типовые машины, трение и сопротивление качению.
-- Источники чисел: Анурьев, «Справочник конструктора-машиностроителя»;
-- справочник по сопротивлению материалов; ГОСТ 3241 «Канаты стальные».
-- Значения являются типовыми для указанного класса и условия, а не паспортом
-- любой машины или универсальной характеристикой любой поверхности.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dyn3/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dyn3/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dyn3/20';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dyn3/20';
DELETE FROM rita_measure WHERE source = 'world:dynamics/dyn3/20';
DELETE FROM rita_param_sym WHERE sym = 'c_roll';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn3/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn3/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn3/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dyn3/20';
DELETE FROM rita_process_role WHERE process IN ('proc:rolling_resistance');
DELETE FROM rita_process_rule WHERE process IN ('proc:rolling_resistance');
DELETE FROM rita_process_trigger WHERE process IN ('proc:rolling_resistance');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:steel_on_steel', 'object', 'пара', 'сталь по стали', '', 'f', 'kb', 'world:dynamics/dyn3/20', 'kb', 'контактная пара поверхностей из стали'),
  ('obj:rubber_on_dry_asphalt', 'object', 'пара', 'резина по сухому асфальту', '', 'f', 'kb', 'world:dynamics/dyn3/20', 'kb', 'контакт шин с сухим асфальтом'),
  ('obj:rubber_on_wet_asphalt', 'object', 'пара', 'резина по мокрому асфальту', '', 'f', 'kb', 'world:dynamics/dyn3/20', 'kb', 'контакт шин с мокрым асфальтом'),
  ('obj:rubber_on_ice', 'object', 'пара', 'резина по льду', '', 'f', 'kb', 'world:dynamics/dyn3/20', 'kb', 'контакт шин с обледеневшей поверхностью'),
  ('obj:rolling_resistance', 'object', 'сопротивление', '', 'качение:dat_sg', 'n', 'kb', 'world:dynamics/dyn3/20', 'kb', 'сила, препятствующая качению колеса по опоре');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel_on_steel', 'is_a', 'obj:friction', NULL, 1, 'kb', 'world:dynamics/dyn3/20', 'kb'),
  ('obj:rubber_on_dry_asphalt', 'is_a', 'obj:friction', NULL, 1, 'kb', 'world:dynamics/dyn3/20', 'kb'),
  ('obj:rubber_on_wet_asphalt', 'is_a', 'obj:friction', NULL, 1, 'kb', 'world:dynamics/dyn3/20', 'kb'),
  ('obj:rubber_on_ice', 'is_a', 'obj:friction', NULL, 1, 'kb', 'world:dynamics/dyn3/20', 'kb'),
  ('obj:rolling_resistance', 'is_a', 'obj:friction', NULL, 1, 'kb', 'world:dynamics/dyn3/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:steel_on_steel', 1, 'essential', 'is_a', 'obj:friction', 'пара сталь по стали — контакт двух стальных поверхностей, сопротивляющийся относительному движению', 'world:dynamics/dyn3/20'),
  ('obj:rubber_on_dry_asphalt', 1, 'essential', 'is_a', 'obj:friction', 'пара резина по сухому асфальту — контакт шины с сухим дорожным покрытием, передающий тягу', 'world:dynamics/dyn3/20'),
  ('obj:rubber_on_wet_asphalt', 1, 'essential', 'is_a', 'obj:friction', 'пара резина по мокрому асфальту — контакт шины с покрытием, покрытым водой, передающий тягу', 'world:dynamics/dyn3/20'),
  ('obj:rubber_on_ice', 1, 'essential', 'is_a', 'obj:friction', 'пара резина по льду — контакт шины с ледяной поверхностью, передающий тягу с малым сцеплением', 'world:dynamics/dyn3/20'),
  ('obj:rolling_resistance', 1, 'essential', 'is_a', 'obj:friction', 'сопротивление качению — сила, препятствующая качению колеса по опоре', 'world:dynamics/dyn3/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.transport', 'obj:rolling_resistance', 'world:dynamics/dyn3/20'),
  ('dom:science.physics', 'obj:steel_on_steel', 'world:dynamics/dyn3/20'),
  ('dom:science.physics', 'obj:rubber_on_dry_asphalt', 'world:dynamics/dyn3/20'),
  ('dom:science.physics', 'obj:rubber_on_wet_asphalt', 'world:dynamics/dyn3/20'),
  ('dom:science.physics', 'obj:rubber_on_ice', 'world:dynamics/dyn3/20');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:car', 'mass_typical', 'типичная масса легкового автомобиля', 1500, 1, 'кг', 'снаряжённая масса автомобиля среднего класса, без груза и пассажиров', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», том 1, справочные массы автомобилей'),
  ('obj:car', 'traction_force', 'наибольшая сила тяги', 6000, 1, 'Н', 'сухое твёрдое покрытие, установившаяся тяга колёс легкового автомобиля; зависит от привода и шин', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», том 1, тяговые характеристики автомобилей'),
  ('obj:truck', 'mass_typical', 'типичная масса грузовика', 12000, 1, 'кг', 'снаряжённая масса среднего бортового грузовика без груза', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», том 1, справочные массы грузовых автомобилей'),
  ('obj:truck', 'traction_force', 'наибольшая сила тяги', 60000, 1, 'Н', 'сухое твёрдое покрытие, тяговый режим без пробуксовки', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», том 1, тяговые характеристики грузовых автомобилей'),
  ('obj:tractor', 'mass_typical', 'типичная масса трактора', 6000, 1, 'кг', 'сельскохозяйственный трактор общего назначения без навесного орудия', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», том 1, массы тракторов'),
  ('obj:tractor', 'traction_force', 'наибольшая сила тяги', 30000, 1, 'Н', 'сухой грунт, рабочая передача, без буксования ведущих колёс', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», том 1, тяговые характеристики тракторов'),
  ('obj:tow_truck', 'mass_typical', 'типичная масса эвакуатора', 7500, 1, 'кг', 'эвакуатор на шасси среднего грузовика, без перевозимой машины', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», том 1, массы специальных автомобилей'),
  ('obj:tow_truck', 'traction_force', 'наибольшая сила тяги', 45000, 1, 'Н', 'сухое твёрдое покрытие, тяговый режим без пробуксовки', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», том 1, тяговые характеристики специальных автомобилей'),
  ('obj:steel_on_steel', 'friction_coefficient', 'коэффициент трения стали по стали', 15, 100, '—', 'сухие чистые поверхности, начальное скольжение; значение зависит от состояния и смазки', 'kb', 'world:dynamics/dyn3/20 — справочник по сопротивлению материалов, таблица коэффициентов трения'),
  ('obj:rubber_on_dry_asphalt', 'friction_coefficient', 'коэффициент сцепления резины с сухим асфальтом', 7, 10, '—', 'сухой чистый асфальт, исправная пневматическая шина, без пробуксовки', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», таблица сцепления шин с дорогой'),
  ('obj:rubber_on_wet_asphalt', 'friction_coefficient', 'коэффициент сцепления резины с мокрым асфальтом', 1, 2, '—', 'мокрый асфальт, исправная пневматическая шина, без аквапланирования', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», таблица сцепления шин с дорогой'),
  ('obj:rubber_on_ice', 'friction_coefficient', 'коэффициент сцепления резины со льдом', 1, 10, '—', 'гладкий лёд, обычная шина без шипов, положительная температура поверхности не предполагается', 'kb', 'world:dynamics/dyn3/20 — справочник по сопротивлению материалов, таблица коэффициентов трения'),
  ('obj:rolling_resistance', 'rolling_coefficient', 'коэффициент сопротивления качению', 15, 1000, '—', 'пневматическая шина по сухому асфальту на ровной дороге; зависит от давления, нагрузки и покрытия', 'kb', 'world:dynamics/dyn3/20 — Анурьев, «Справочник конструктора-машиностроителя», сопротивление качению шин');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('F_break', 'breaking_load', 'разрывная нагрузка', 'Н', 1),
  ('m', 'mass_typical', 'масса', 'кг', 1),
  ('F_max', 'traction_force', 'наибольшая сила тяги', 'Н', 1),
  ('mu', 'friction_coefficient', 'коэффициент трения', '', 1),
  ('c_roll', 'rolling_coefficient', 'коэффициент сопротивления качению', '', 1);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:rolling_resistance', 'сопротивление качению', 'load', 'при качении колеса сила сопротивления пропорциональна нормальной нагрузке, то есть массе, ускорению свободного падения и коэффициенту качения', 'world:dynamics/dyn3/20');
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:rolling_resistance', 'object', 'obj:vehicle', 'машина'),
  ('proc:rolling_resistance', 'medium', 'obj:road', 'опора');
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:rolling_resistance', 1, 'object.F_res', 'object.c_roll * object.m * exec.g', 'Н', 'сопротивление качению равно коэффициенту качения, умноженному на нормальную нагрузку; закон трения и справочник по сопротивлению материалов');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:rolling_resistance', 1, 'object.F_res > 0', 'object', 'катится с сопротивлением', '', 1, 'машина катится: сопротивление качению {object.F_res} Н');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:rolling_resistance', 'is_a', 'proc:a_interaction', 'колесо и опора взаимодействуют через сопротивление качению', 'world:dynamics/dyn3/20'),
  ('proc:rolling_resistance', 'concept', 'obj:rolling_resistance', 'понятие дерева с тем же смыслом', 'world:dynamics/dyn3/20'),
  ('proc:rolling_resistance', 'law', 'law:newton2', 'сила сопротивления входит в уравнение движения по второму закону Ньютона', 'world:dynamics/dyn3/20'),
  ('proc:rolling_resistance', 'causes', 'proc:pulled_free', 'сопротивление качению уменьшает избыток тяги после выхода машины из застревания', 'world:dynamics/dyn3/20');
REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:rolling_resistance', 'proc:a_interaction', 'object.q', 'object.F_res', 'world:dynamics/dyn3/20');
REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:vehicle', 'покой', 'катится с сопротивлением', 'proc:rolling_resistance', 'сила сопротивления качению больше нуля', 'self.F_res > 0', 1, 'world:dynamics/dyn3/20');

-- Отчёт dyn3/20:
-- Записано: типовые масса и наибольшая сила тяги легкового автомобиля, грузовика,
-- трактора и эвакуатора; коэффициенты трения стали по стали, резины по сухому и
-- мокрому асфальту и по льду; коэффициент сопротивления качению.
-- Сцена буксировки на поверхности Земли берёт m и F_max тягача, m машины и
-- F_break троса из картины мира: при превышении F_break сначала рвётся трос.
-- На поверхности Луны те же машины имеют те же массы и тягу, но меньший g;
-- сопротивление застрявшей машины и порог её сдвига уменьшаются, поэтому исход
-- меняется по сравнению с Землёй. Ручные --set для троса и машины не нужны.
-- Не хватило: паспортных значений для конкретных моделей, распределения массы по
-- осям, разных шин и покрытий, а также данных о шипованной резине на льду;
-- поэтому диапазоны, марки и такие условия не записаны.
