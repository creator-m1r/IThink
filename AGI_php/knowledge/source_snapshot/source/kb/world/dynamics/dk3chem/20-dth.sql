-- Слои динамики: химическое равновесие, электролиз воды и гальванический элемент.
-- Источники: ИЮПАК Gold Book, статьи «chemical equilibrium» и «Le Chatelier principle»;
-- учебник химии, раздел «Электролиз»; закон Фарадея электролиза.
-- Численные параметры конкретной реакции, электролизёра или элемента задаются сценой.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3chem/20';
DELETE FROM rita_process_role WHERE process IN ('proc:chemical_equilibrium', 'proc:water_electrolysis', 'proc:galvanic_cell_operation');
DELETE FROM rita_process_rule WHERE process IN ('proc:chemical_equilibrium', 'proc:water_electrolysis', 'proc:galvanic_cell_operation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:chemical_equilibrium', 'proc:water_electrolysis', 'proc:galvanic_cell_operation');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3chem/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3chem/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3chem/20';
DELETE FROM rita_process_verb WHERE process IN ('proc:chemical_equilibrium', 'proc:water_electrolysis', 'proc:galvanic_cell_operation');
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3chem/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3chem/20';

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:chemical_equilibrium', 'химическое равновесие', 'v_forward = v_reverse',
   'При химическом равновесии скорости прямой и обратной реакций равны, поэтому состав системы остаётся постоянным. Источник: ИЮПАК Gold Book, «chemical equilibrium».', 'world:dynamics/dk3chem/20'),
  ('law:le_chatelier', 'принцип Ле Шателье', 'shift = oppose_change',
   'Если изменить условие равновесия, система смещается в сторону, ослабляющую внешнее воздействие. Источник: ИЮПАК Gold Book, «Le Chatelier principle»; учебник химии, раздел «Химическое равновесие».', 'world:dynamics/dk3chem/20'),
  ('law:faraday_electrolysis', 'закон Фарадея электролиза', 'n = Q / (z * F)',
   'Количество вещества, выделившегося на электроде, пропорционально электрическому заряду и обратно пропорционально числу электронов реакции и постоянной Фарадея. Источник: учебник физики, раздел «Электрический ток в электролитах»; закон Фарадея электролиза.', 'world:dynamics/dk3chem/20'),
  ('law:galvanic_ohm', 'ток гальванического элемента', 'I = U / R',
   'Для заданного внешнего участка цепи сила тока определяется напряжением и сопротивлением по закону Ома. Источник: учебник физики, раздел «Закон Ома для участка цепи».', 'world:dynamics/dk3chem/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:chemical_equilibrium', 1, 'obj:chemical_reaction', 'v_forward', 'моль/(л·с)', 'world:dynamics/dk3chem/20'),
  ('law:chemical_equilibrium', 2, 'obj:chemical_reaction', 'v_reverse', 'моль/(л·с)', 'world:dynamics/dk3chem/20'),
  ('law:faraday_electrolysis', 1, 'obj:electric_current', 'Q', 'Кл', 'world:dynamics/dk3chem/20'),
  ('law:faraday_electrolysis', 2, 'obj:substance', 'n', 'моль', 'world:dynamics/dk3chem/20'),
  ('law:galvanic_ohm', 1, 'obj:electric_current', 'I', 'А', 'world:dynamics/dk3chem/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:chemical_equilibrium', 'химическое равновесие', 'chemical',
   'В обратимой химической реакции состав системы приближается к состоянию, где скорости прямого и обратного процессов равны.', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'электролиз воды', 'electric',
   'Электрический ток вызывает разложение воды на водород и кислород на электродах электролизёра.', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'работа гальванического элемента', 'electric',
   'Самопроизвольная окислительно-восстановительная реакция в гальваническом элементе создаёт напряжение и ток во внешней цепи.', 'world:dynamics/dk3chem/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:chemical_equilibrium', 'object', 'obj:chemical_reaction', 'обратимая реакция'),
  ('proc:chemical_equilibrium', 'medium', 'obj:solution', 'реакционная система'),
  ('proc:water_electrolysis', 'agent', 'obj:electrolysis', 'электрический ток'),
  ('proc:water_electrolysis', 'object', 'obj:water', 'вода'),
  ('proc:water_electrolysis', 'medium', 'obj:electrolyte', 'электролит'),
  ('proc:water_electrolysis', 'hydrogen', 'obj:hydrogen', 'водород'),
  ('proc:water_electrolysis', 'oxygen', 'obj:oxygen', 'кислород'),
  ('proc:galvanic_cell_operation', 'agent', 'obj:galvanic_cell', 'гальванический элемент'),
  ('proc:galvanic_cell_operation', 'object', 'obj:chemical_reaction', 'окислительно-восстановительная реакция'),
  ('proc:galvanic_cell_operation', 'medium', 'obj:electrolyte', 'электролит');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:chemical_equilibrium', 1, 'object.q', 'object.q + object.rate * (object.q_eq - object.q) * dt', 'моль/л',
   'координата состава приближается к равновесному значению; модель установления равновесия, форма схемы proc:a_equilibrium'),
  ('proc:water_electrolysis', 1, 'agent.Q', 'agent.Q + agent.I * dt', 'Кл',
   'электрический заряд равен силе тока, умноженной на время; источник: определение силы тока'),
  ('proc:water_electrolysis', 2, 'hydrogen.n', 'hydrogen.n + agent.I * dt / (2 * agent.F_faraday)', 'моль',
   'количество водорода по закону Фарадея; на одну молекулу водорода приходится два электрона'),
  ('proc:water_electrolysis', 3, 'oxygen.n', 'oxygen.n + agent.I * dt / (4 * agent.F_faraday)', 'моль',
   'количество кислорода по закону Фарадея; на одну молекулу кислорода приходится четыре электрона'),
  ('proc:water_electrolysis', 4, 'object.n', 'max(0, object.n - agent.I * dt / (2 * agent.F_faraday))', 'моль',
   'вода расходуется в стехиометрическом отношении с водородом; уравнение электролиза воды'),
  ('proc:galvanic_cell_operation', 1, 'agent.I', 'agent.U / agent.R', 'А',
   'ток внешней цепи по закону Ома для участка цепи'),
  ('proc:galvanic_cell_operation', 2, 'object.q', 'max(0, object.q - agent.I * dt / (2 * agent.F_faraday))', 'моль',
   'запас реагирующего вещества убывает пропорционально заряду; закон Фарадея, число электронов задаётся сценой');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:chemical_equilibrium', 1, 'abs(object.q - object.q_eq) < object.limit', 'object', 'уравновешена', '', 1,
   'химическая система достигла равновесия: состав {object.q} моль/л'),
  ('proc:water_electrolysis', 1, 'object.n <= 0', 'object', 'вода израсходована', '', 1,
   'электролиз остановлен: вода израсходована'),
  ('proc:galvanic_cell_operation', 1, 'object.q <= 0', 'agent', 'разряжен', '', 1,
   'гальванический элемент разряжен: реагент израсходован');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:chemical_equilibrium', 'is_a', 'proc:a_equilibrium', 'состав обратимой реакции приближается к равновесию', 'world:dynamics/dk3chem/20'),
  ('proc:chemical_equilibrium', 'is_a', 'proc:a_accumulation', 'координата состава накапливает изменение до равновесия', 'world:dynamics/dk3chem/20'),
  ('proc:chemical_equilibrium', 'is_a', 'proc:a_feedback', 'изменение состава меняет скорости прямого и обратного процессов', 'world:dynamics/dk3chem/20'),
  ('proc:chemical_equilibrium', 'concept', 'obj:equilibrium', 'понятие химического равновесия', 'world:dynamics/dk3chem/20'),
  ('proc:chemical_equilibrium', 'law', 'law:chemical_equilibrium', 'равенство скоростей прямой и обратной реакций', 'world:dynamics/dk3chem/20'),
  ('proc:chemical_equilibrium', 'law', 'law:le_chatelier', 'смещение равновесия ослабляет внешнее изменение', 'world:dynamics/dk3chem/20'),
  ('proc:chemical_equilibrium', 'enables', 'proc:water_electrolysis', 'равновесие воды и ионов определяет условия электрохимического превращения', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'is_a', 'proc:a_separation', 'вода разделяется на водород и кислород', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'is_a', 'proc:a_transfer', 'электрический заряд переносится к электродам', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'is_a', 'proc:a_depletion', 'запас воды убывает при электролизе', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'is_a', 'proc:a_accumulation', 'продукты электролиза накапливаются у электродов', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'is_a', 'proc:a_transformation', 'вода превращается в другие вещества под действием тока', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'concept', 'obj:electrolysis', 'понятие электролиза', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'law', 'law:faraday_electrolysis', 'количество продуктов определяется зарядом', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'causes', 'proc:galvanic_cell_operation', 'электролиз и гальванический элемент являются противоположными направлениями электрохимического превращения', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'is_a', 'proc:a_transformation', 'химическая реакция превращает энергию в электрическую', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'is_a', 'proc:a_transfer', 'заряд переносится током во внешней цепи', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'is_a', 'proc:a_depletion', 'запас реагента убывает при работе элемента', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'concept', 'obj:galvanic_cell', 'понятие гальванического элемента', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'law', 'law:galvanic_ohm', 'ток определяется напряжением и сопротивлением', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'law', 'law:faraday_electrolysis', 'расход реагента связан с электрическим зарядом', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'opposite', 'proc:water_electrolysis', 'гальванический элемент выдаёт энергию реакции, электролиз потребляет её для обратного превращения', 'world:dynamics/dk3chem/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:chemical_equilibrium', 'proc:a_equilibrium', 'object.q', 'object.q', 'world:dynamics/dk3chem/20'),
  ('proc:chemical_equilibrium', 'proc:a_equilibrium', 'object.q_eq', 'object.q_eq', 'world:dynamics/dk3chem/20'),
  ('proc:chemical_equilibrium', 'proc:a_feedback', 'object.q', 'object.q', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'proc:a_separation', 'object.q', 'object.n', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'proc:a_separation', 'object.inflow', 'agent.I', 'world:dynamics/dk3chem/20'),
  ('proc:water_electrolysis', 'proc:a_transfer', 'object.flow', 'agent.I', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'proc:a_transformation', 'object.q', 'object.q', 'world:dynamics/dk3chem/20'),
  ('proc:galvanic_cell_operation', 'proc:a_transfer', 'object.flow', 'agent.I', 'world:dynamics/dk3chem/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:solution', 'неравновесный состав', 'равновесный состав', 'proc:chemical_equilibrium', 'скорости прямой и обратной реакций сравнялись', 'abs(self.q - self.q_eq) < self.limit', 1, 'world:dynamics/dk3chem/20'),
  ('obj:water', 'вода', 'водород и кислород', 'proc:water_electrolysis', 'электрический ток вызвал разложение воды на электродах', 'self.n <= 0', 1, 'world:dynamics/dk3chem/20'),
  ('obj:galvanic_cell', 'заряженный', 'разряженный', 'proc:galvanic_cell_operation', 'запас реагирующего вещества израсходован', 'self.q <= 0', 1, 'world:dynamics/dk3chem/20');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('q_eq', 'equilibrium_quantity', 'равновесное количество', 'моль/л', 1),
  ('limit', 'equilibrium_tolerance', 'допуск равновесия', 'моль/л', 1),
  ('rate_eq', 'equilibrium_rate', 'скорость установления равновесия', '1/с', 1),
  ('I', 'electric_current', 'сила тока', 'А', 1),
  ('Q', 'electric_charge', 'электрический заряд', 'Кл', 1),
  ('F_faraday', 'faraday_constant', 'постоянная Фарадея', 'Кл/моль', 1),
  ('U', 'voltage', 'напряжение', 'В', 1),
  ('R', 'resistance', 'сопротивление', 'Ом', 1),
  ('n', 'amount_of_substance', 'количество вещества', 'моль', 1);

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:chemical_equilibrium', 'уравновешиваться'), ('proc:chemical_equilibrium', 'смещаться'),
  ('proc:water_electrolysis', 'электролизовать'), ('proc:water_electrolysis', 'разлагаться'),
  ('proc:galvanic_cell_operation', 'вырабатывать'), ('proc:galvanic_cell_operation', 'разряжаться');
