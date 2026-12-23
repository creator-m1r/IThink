-- Динамика лекарства в организме: всасывание, распределение, выведение,
-- экспоненциальное уменьшение концентрации и переход через порог передозировки.
-- Источники форм: FDA, Guidance for Industry: Bioavailability and Bioequivalence
-- Studies (2003); FDA, Guidance for Industry: Pharmacokinetic Studies in Patients
-- with Impaired Renal Function (2010); FDA, Clinical Pharmacology Data Standards.
-- Числовые параметры конкретного препарата не обобщаются: их задаёт сцена.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3med/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3med/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3med/10';
DELETE FROM rita_measure WHERE source = 'world:dynamics/dk3med/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3med/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3med/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3med/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3med/10';
DELETE FROM rita_param_sym WHERE sym IN ('drug_flow_absorption', 'drug_flow_distribution', 'drug_outflow', 'drug_concentration', 'drug_concentration_limit', 'drug_rate', 'drug_half_life');
DELETE FROM rita_process_role WHERE process IN ('proc:drug_absorption', 'proc:drug_distribution', 'proc:drug_excretion', 'proc:drug_concentration_decay', 'proc:drug_overdose');
DELETE FROM rita_process_rule WHERE process IN ('proc:drug_absorption', 'proc:drug_distribution', 'proc:drug_excretion', 'proc:drug_concentration_decay', 'proc:drug_overdose');
DELETE FROM rita_process_trigger WHERE process IN ('proc:drug_absorption', 'proc:drug_distribution', 'proc:drug_excretion', 'proc:drug_concentration_decay', 'proc:drug_overdose');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:drug_concentration', 'object', 'концентрация', 'лекарственного вещества', '', 'f', 'kb', 'world:dynamics/dk3med/10', 'kb', 'концентрация лекарства — количество лекарственного вещества в единице объёма среды'),
  ('obj:overdose', 'object', 'передозировка', '', '', 'f', 'kb', 'world:dynamics/dk3med/10', 'kb', 'передозировка — поступление или накопление лекарства выше порога безопасности');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:drug_concentration', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:dynamics/dk3med/10', 'kb'),
  ('obj:overdose', 'is_a', 'obj:acute_condition', NULL, 1, 'kb', 'world:dynamics/dk3med/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:drug_concentration', 1, 'essential', 'is_a', 'obj:physical_quantity', 'концентрация лекарства — отношение количества лекарства к объёму среды', 'world:dynamics/dk3med/10'),
  ('obj:overdose', 1, 'essential', 'is_a', 'obj:acute_condition', 'передозировка — превышение индивидуального или установленного порога воздействия лекарства', 'world:dynamics/dk3med/10');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('drug_flow_absorption', 'absorption_rate', 'скорость всасывания лекарства', 'мг/с', 1),
  ('drug_flow_distribution', 'distribution_rate', 'скорость распределения лекарства', 'мг/с', 1),
  ('drug_outflow', 'elimination_rate', 'скорость выведения лекарства', 'мг/с', 1),
  ('drug_concentration', 'concentration', 'концентрация лекарства', 'мг/л', 1),
  ('drug_concentration_limit', 'concentration_limit', 'порог концентрации', 'мг/л', 1),
  ('drug_rate', 'decay_rate', 'скорость затухания концентрации', '1/с', 1),
  ('drug_half_life', 'elimination_half_life', 'период полувыведения', 'с', 1);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:drug_absorption', 'всасывание лекарства', 'life', 'лекарство переходит из места введения во внутреннюю среду организма и становится доступным в крови', 'world:dynamics/dk3med/10'),
  ('proc:drug_distribution', 'распределение лекарства', 'life', 'лекарство переносится кровью к тканям и органам', 'world:dynamics/dk3med/10'),
  ('proc:drug_excretion', 'выведение лекарства', 'life', 'лекарство удаляется из организма через органы выведения; конкретный путь зависит от препарата', 'world:dynamics/dk3med/10'),
  ('proc:drug_concentration_decay', 'затухание концентрации лекарства', 'life', 'концентрация лекарства в крови убывает пропорционально оставшейся концентрации; период полувыведения является параметром конкретного препарата', 'world:dynamics/dk3med/10'),
  ('proc:drug_overdose', 'передозировка лекарства', 'failure', 'концентрация или поступившее количество лекарства превышает заданный порог безопасности', 'world:dynamics/dk3med/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:drug_absorption', 'agent', 'obj:drug', 'лекарство'), ('proc:drug_absorption', 'object', 'obj:blood', 'кровь'), ('proc:drug_absorption', 'medium', 'obj:organism', 'организм'),
  ('proc:drug_distribution', 'agent', 'obj:blood', 'кровь'), ('proc:drug_distribution', 'object', 'obj:organism', 'ткани организма'), ('proc:drug_distribution', 'medium', 'obj:drug', 'лекарство'),
  ('proc:drug_excretion', 'agent', 'obj:organism', 'организм'), ('proc:drug_excretion', 'object', 'obj:drug', 'лекарство'),
  ('proc:drug_concentration_decay', 'object', 'obj:drug_concentration', 'концентрация в крови'),
  ('proc:drug_overdose', 'agent', 'obj:drug_concentration', 'концентрация лекарства'), ('proc:drug_overdose', 'object', 'obj:organism', 'организм');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:drug_absorption', 1, 'object.q', 'object.q + agent.flow * dt', 'мг', 'количество лекарства в крови увеличивается на поток всасывания; фармакокинетика, FDA Guidance for Industry: Bioavailability and Bioequivalence Studies (2003)'),
  ('proc:drug_distribution', 1, 'object.q', 'object.q + medium.flow * dt', 'мг', 'количество доступного лекарства в тканях увеличивается на поток распределения; фармакокинетика, FDA Guidance for Industry: Bioavailability and Bioequivalence Studies (2003)'),
  ('proc:drug_excretion', 1, 'object.q', 'max(0, object.q - object.outflow * dt)', 'мг', 'количество лекарства убывает на поток выведения; фармакокинетический баланс массы, FDA Guidance for Industry: Pharmacokinetic Studies in Patients with Impaired Renal Function (2010)'),
  ('proc:drug_concentration_decay', 1, 'object.q', 'max(0, object.q - object.rate * object.q * dt)', 'мг/л', 'убыль концентрации пропорциональна оставшейся концентрации; скорость связана с периодом полувыведения конкретного препарата, FDA Guidance for Industry: Pharmacokinetic Studies in Patients with Impaired Renal Function (2010)'),
  ('proc:drug_overdose', 1, 'object.q', 'agent.q', 'мг/л', 'концентрация организма определяется концентрацией лекарства; порог задаётся клиническим источником конкретного препарата');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:drug_absorption', 1, 'object.q >= object.q_limit', 'object', 'лекарство всосалось', 'proc:drug_distribution', 0, 'лекарство достигло заданного количества в крови: {object.q} мг'),
  ('proc:drug_distribution', 1, 'object.q >= object.q_limit', 'object', 'лекарство распределилось', '', 1, 'лекарство достигло заданного количества в тканях: {object.q} мг'),
  ('proc:drug_excretion', 1, 'object.q <= 0', 'object', 'лекарство выведено', '', 1, 'лекарство выведено из заданного запаса'),
  ('proc:drug_concentration_decay', 1, 'object.q <= object.q_limit', 'object', 'концентрация снизилась', '', 1, 'концентрация лекарства снизилась до {object.q} мг/л'),
  ('proc:drug_overdose', 1, 'object.q > object.q_limit', 'object', 'передозировка', '', 1, 'концентрация {object.q} мг/л превысила порог {object.q_limit} мг/л');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:drug_absorption', 'is_a', 'proc:a_transfer', 'лекарство переносится в кровь', 'world:dynamics/dk3med/10'),
  ('proc:drug_absorption', 'is_a', 'proc:a_accumulation', 'количество лекарства в крови накапливается', 'world:dynamics/dk3med/10'),
  ('proc:drug_absorption', 'is_a', 'proc:a_threshold', 'всасывание завершается при достижении заданного количества', 'world:dynamics/dk3med/10'),
  ('proc:drug_distribution', 'is_a', 'proc:a_transfer', 'лекарство переносится от крови к тканям', 'world:dynamics/dk3med/10'),
  ('proc:drug_distribution', 'is_a', 'proc:a_accumulation', 'количество лекарства в тканях накапливается', 'world:dynamics/dk3med/10'),
  ('proc:drug_distribution', 'is_a', 'proc:a_threshold', 'распределение завершается при достижении заданного количества', 'world:dynamics/dk3med/10'),
  ('proc:drug_excretion', 'is_a', 'proc:a_depletion', 'запас лекарства убывает при выведении', 'world:dynamics/dk3med/10'),
  ('proc:drug_concentration_decay', 'is_a', 'proc:a_decay', 'концентрация убывает пропорционально оставшейся', 'world:dynamics/dk3med/10'),
  ('proc:drug_overdose', 'is_a', 'proc:a_threshold', 'концентрация переходит порог безопасности', 'world:dynamics/dk3med/10'),
  ('proc:drug_absorption', 'concept', 'obj:drug', 'лекарство как вещество процесса', 'world:dynamics/dk3med/10'),
  ('proc:drug_distribution', 'concept', 'obj:drug', 'лекарство как переносимое вещество', 'world:dynamics/dk3med/10'),
  ('proc:drug_excretion', 'concept', 'obj:drug', 'лекарство как выводимое вещество', 'world:dynamics/dk3med/10'),
  ('proc:drug_concentration_decay', 'concept', 'obj:drug_concentration', 'концентрация лекарства', 'world:dynamics/dk3med/10'),
  ('proc:drug_overdose', 'concept', 'obj:overdose', 'передозировка', 'world:dynamics/dk3med/10'),
  ('proc:drug_absorption', 'causes', 'proc:drug_distribution', 'появление лекарства в крови делает возможным его распределение', 'world:dynamics/dk3med/10'),
  ('proc:drug_distribution', 'enables', 'proc:drug_excretion', 'распределённое лекарство становится доступным для выведения', 'world:dynamics/dk3med/10'),
  ('proc:drug_concentration_decay', 'prevents', 'proc:drug_overdose', 'снижение концентрации уменьшает вероятность превышения порога', 'world:dynamics/dk3med/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:drug_absorption', 'proc:a_accumulation', 'object.q', 'agent.flow', 'world:dynamics/dk3med/10'),
  ('proc:drug_distribution', 'proc:a_transfer', 'object.q', 'medium.flow', 'world:dynamics/dk3med/10'),
  ('proc:drug_excretion', 'proc:a_depletion', 'object.q', 'object.outflow', 'world:dynamics/dk3med/10'),
  ('proc:drug_concentration_decay', 'proc:a_decay', 'object.q', 'object.q', 'world:dynamics/dk3med/10'),
  ('proc:drug_concentration_decay', 'proc:a_decay', 'object.rate', 'object.rate', 'world:dynamics/dk3med/10'),
  ('proc:drug_overdose', 'proc:a_threshold', 'object.q', 'agent.q', 'world:dynamics/dk3med/10'),
  ('proc:drug_overdose', 'proc:a_threshold', 'object.q_limit', 'object.q_limit', 'world:dynamics/dk3med/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:drug', 'введённое', 'всосавшееся', 'proc:drug_absorption', 'количество лекарства в крови достигло заданного значения', 'self.q >= self.q_limit', 0, 'world:dynamics/dk3med/10'),
  ('obj:drug', 'всосавшееся', 'распределённое', 'proc:drug_distribution', 'количество лекарства в тканях достигло заданного значения', 'self.q >= self.q_limit', 0, 'world:dynamics/dk3med/10'),
  ('obj:drug', 'распределённое', 'выведенное', 'proc:drug_excretion', 'количество лекарства в заданном запасе стало нулевым', 'self.q <= 0', 0, 'world:dynamics/dk3med/10'),
  ('obj:drug_concentration', 'высокая', 'снижающаяся', 'proc:drug_concentration_decay', 'концентрация убывает по закону затухания', 'self.q > self.q_limit', 1, 'world:dynamics/dk3med/10'),
  ('obj:organism', 'обычное состояние', 'передозировка', 'proc:drug_overdose', 'концентрация лекарства выше порога безопасности', 'self.q > self.q_limit', 0, 'world:dynamics/dk3med/10');
