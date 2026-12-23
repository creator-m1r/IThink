-- Нервный импульс и мышца: возбуждение, синаптическая передача, сокращение и рефлекторная дуга.
-- Источники: OpenStax Biology 2e, разделы « neurons » и « The Nervous System »;
-- Campbell Biology, разделы « Neurons, Synapses, and Signaling » и « Muscles ».
-- Числовые параметры не заданы: порог, амплитуда и сила сокращения зависят от конкретной сущности.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3cell/20';
DELETE FROM rita_param_sym WHERE sym IN ('excitation_q', 'excitation_limit', 'contraction_q');
DELETE FROM rita_process_role WHERE process IN (
  'proc:nerve_impulse', 'proc:synaptic_transmission', 'proc:muscle_contraction', 'proc:reflex',
  'proc:reflex_reception', 'proc:reflex_afferent', 'proc:reflex_central',
  'proc:reflex_efferent', 'proc:reflex_response'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:nerve_impulse', 'proc:synaptic_transmission', 'proc:muscle_contraction', 'proc:reflex',
  'proc:reflex_reception', 'proc:reflex_afferent', 'proc:reflex_central',
  'proc:reflex_efferent', 'proc:reflex_response'
);
DELETE FROM rita_process_trigger WHERE process IN ('proc:nerve_impulse', 'proc:synaptic_transmission', 'proc:muscle_contraction');
DELETE FROM rita_process_verb WHERE process IN ('proc:nerve_impulse', 'proc:synaptic_transmission', 'proc:muscle_contraction', 'proc:reflex');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:nerve_impulse', 'object', 'импульс', 'нервный', '', 'm', 'kb', 'world:dynamics/dk3cell/20', 'kb', NULL),
  ('obj:synaptic_transmission', 'object', 'передача', '', '', 'f', 'kb', 'world:dynamics/dk3cell/20', 'kb', NULL),
  ('obj:muscle_contraction', 'object', 'сокращение', 'мышечный', '', 'n', 'kb', 'world:dynamics/dk3cell/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:nerve_impulse', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3cell/20', 'kb'),
  ('obj:synaptic_transmission', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3cell/20', 'kb'),
  ('obj:muscle_contraction', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3cell/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:nerve_impulse', 1, 'essential', 'is_a', 'obj:process', 'нервный импульс — распространяющееся возбуждение нервной клетки или волокна, передающее сигнал', 'world:dynamics/dk3cell/20'),
  ('obj:synaptic_transmission', 1, 'essential', 'is_a', 'obj:process', 'передача через синапс — переход сигнала от передающей клетки к принимающей', 'world:dynamics/dk3cell/20'),
  ('obj:muscle_contraction', 1, 'essential', 'is_a', 'obj:process', 'мышечное сокращение — изменение состояния мышечного волокна под действием возбуждения', 'world:dynamics/dk3cell/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:nerve_impulse', 'world:dynamics/dk3cell/20'),
  ('dom:science.biology', 'obj:synaptic_transmission', 'world:dynamics/dk3cell/20'),
  ('dom:science.biology', 'obj:muscle_contraction', 'world:dynamics/dk3cell/20');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:all_or_none', 'закон всё или ничего', 'response = 0 if q < q_limit else response_max', 'При пороге возбуждения ответ возникает полностью, а не постепенно; источник: Campbell Biology, раздел «Neurons, Synapses, and Signaling».', 'world:dynamics/dk3cell/20'),
  ('law:synaptic_signal_transfer', 'передача сигнала через синапс', 'signal_out = signal_in', 'Сигнал передаётся от пресинаптической клетки к постсинаптической через синаптическую щель; химические синапсы используют нейромедиатор. Источник: OpenStax Biology 2e, раздел «How Neurons Communicate».', 'world:dynamics/dk3cell/20');
REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:all_or_none', 1, 'obj:nerve_impulse', 'response', '', 'world:dynamics/dk3cell/20'),
  ('law:all_or_none', 2, 'obj:nerve_impulse', 'q', '', 'world:dynamics/dk3cell/20'),
  ('law:synaptic_signal_transfer', 1, 'obj:information', 'signal_in', '', 'world:dynamics/dk3cell/20'),
  ('law:synaptic_signal_transfer', 2, 'obj:information', 'signal_out', '', 'world:dynamics/dk3cell/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:nerve_impulse', 'нервный импульс', 'electric', 'возбуждение нейрона достигает порога и распространяется по нервному волокну; ответ подчиняется правилу всё или ничего', 'world:dynamics/dk3cell/20'),
  ('proc:synaptic_transmission', 'передача через синапс', 'electric', 'сигнал передаётся от одной клетки к другой через синапс; передающая клетка и принимающая клетка разделены синаптической щелью', 'world:dynamics/dk3cell/20'),
  ('proc:muscle_contraction', 'сокращение мышцы', 'life', 'возбуждение мышечного волокна запускает его сокращение и изменение состояния мышцы', 'world:dynamics/dk3cell/20'),
  ('proc:reflex', 'рефлекс', 'life', 'быстрый ответ организма на раздражитель по рефлекторной дуге: рецептор, чувствительный путь, центральное звено, двигательный путь и эффектор', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_reception', 'восприятие раздражителя', 'life', 'рецептор воспринимает изменение среды и превращает его в нервный сигнал', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_afferent', 'афферентное проведение', 'life', 'сигнал идёт от рецептора к центральной нервной системе по чувствительному пути', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_central', 'центральная обработка рефлекса', 'life', 'сигнал проходит через центральное звено рефлекторной дуги', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_efferent', 'эфферентное проведение', 'life', 'команда идёт от центральной нервной системы к эффектору по двигательному пути', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_response', 'ответ эффектора', 'life', 'эффектор выполняет ответ на раздражитель, например мышца сокращается', 'world:dynamics/dk3cell/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:nerve_impulse', 'agent', 'obj:neuron', 'возбуждающийся нейрон'), ('proc:nerve_impulse', 'object', 'obj:nerve_impulse', 'нервный импульс'),
  ('proc:synaptic_transmission', 'agent', 'obj:neuron', 'передающая клетка'), ('proc:synaptic_transmission', 'object', 'obj:neuron', 'принимающая клетка'), ('proc:synaptic_transmission', 'medium', 'obj:synapse', 'синапс'),
  ('proc:muscle_contraction', 'agent', 'obj:nerve_impulse', 'возбуждение'), ('proc:muscle_contraction', 'object', 'obj:muscle_fiber', 'мышечное волокно'),
  ('proc:reflex', 'agent', 'obj:receptor', 'рецептор'), ('proc:reflex', 'object', 'obj:muscle', 'эффектор-мышца'),
  ('proc:reflex_reception', 'agent', 'obj:receptor', 'рецептор'), ('proc:reflex_reception', 'object', 'obj:nerve_impulse', 'возникший импульс'),
  ('proc:reflex_afferent', 'agent', 'obj:nerve', 'чувствительный нерв'), ('proc:reflex_afferent', 'object', 'obj:nerve_impulse', 'проводимый импульс'),
  ('proc:reflex_central', 'agent', 'obj:nervous_system', 'центральное звено'), ('proc:reflex_central', 'object', 'obj:nerve_impulse', 'обработанный сигнал'),
  ('proc:reflex_efferent', 'agent', 'obj:nerve', 'двигательный нерв'), ('proc:reflex_efferent', 'object', 'obj:nerve_impulse', 'двигательный импульс'),
  ('proc:reflex_response', 'agent', 'obj:nerve_impulse', 'команда'), ('proc:reflex_response', 'object', 'obj:muscle', 'сокращающаяся мышца');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:nerve_impulse', 1, 'object.response', '0', '', 'до порога возбуждение не вызывает нервный импульс; закон всё или ничего, источник: law:all_or_none'),
  ('proc:nerve_impulse', 2, 'object.response', 'object.response_max', '', 'после достижения порога возникает полный ответ; закон всё или ничего, источник: law:all_or_none'),
  ('proc:synaptic_transmission', 1, 'object.signal_out', 'agent.signal_in', '', 'сигнал передаётся через синапс от передающей клетки к принимающей; источник: law:synaptic_signal_transfer'),
  ('proc:muscle_contraction', 1, 'object.q', 'agent.response', '', 'возбуждение задаёт изменение состояния мышечного волокна; источник: Campbell Biology, раздел «Muscles»');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:nerve_impulse', 1, 'agent.q < agent.q_limit', 'object', 'не возник', '', 1, 'нервный импульс не возник: возбуждение ниже порога'),
  ('proc:nerve_impulse', 2, 'agent.q >= agent.q_limit', 'object', 'возник', 'proc:synaptic_transmission', 0, 'нервный импульс возник: возбуждение достигло порога'),
  ('proc:synaptic_transmission', 1, 'object.signal_out > 0', 'object', 'передан', 'proc:muscle_contraction', 0, 'сигнал передан через синапс'),
  ('proc:muscle_contraction', 1, 'object.q > 0', 'object', 'сокращается', '', 1, 'мышечное волокно сокращается');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:nerve_impulse', 'is_a', 'proc:a_threshold', 'возбуждение пересекает порог и даёт ответ всё или ничего', 'world:dynamics/dk3cell/20'),
  ('proc:nerve_impulse', 'is_a', 'proc:a_spread', 'возбуждение распространяется по нервному волокну', 'world:dynamics/dk3cell/20'),
  ('proc:nerve_impulse', 'concept', 'obj:nerve_impulse', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:nerve_impulse', 'law', 'law:all_or_none', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:nerve_impulse', 'causes', 'proc:synaptic_transmission', 'импульс достигает синапса и запускает передачу', 'world:dynamics/dk3cell/20'),
  ('proc:synaptic_transmission', 'is_a', 'proc:a_transfer', 'сигнал переходит от одной клетки к другой', 'world:dynamics/dk3cell/20'),
  ('proc:synaptic_transmission', 'concept', 'obj:synaptic_transmission', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:synaptic_transmission', 'law', 'law:synaptic_signal_transfer', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:synaptic_transmission', 'enables', 'proc:muscle_contraction', 'сигнал возбуждает мышечное волокно', 'world:dynamics/dk3cell/20'),
  ('proc:muscle_contraction', 'is_a', 'proc:a_change', 'мышечное волокно меняет состояние', 'world:dynamics/dk3cell/20'),
  ('proc:muscle_contraction', 'concept', 'obj:muscle_contraction', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:muscle_contraction', 'causes', 'proc:reflex_response', 'сокращение является ответом эффектора', 'world:dynamics/dk3cell/20'),
  ('proc:reflex', 'is_a', 'proc:a_interaction', 'организм отвечает на раздражитель через нервную систему', 'world:dynamics/dk3cell/20'),
  ('proc:reflex', 'is_a', 'proc:a_cycle', 'рефлекторная дуга связывает восприятие и ответ в последовательность', 'world:dynamics/dk3cell/20'),
  ('proc:reflex', 'concept', 'obj:reflex', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:reflex', 'part_of', 'proc:reflex_response', 'ответ эффектора завершает рефлекс', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_reception', 'is_a', 'proc:reflex', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:reflex_reception', 'part_of', 'proc:reflex', 'первая стадия дуги', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_reception', 'causes', 'proc:reflex_afferent', 'рецепция запускает чувствительное проведение', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_afferent', 'is_a', 'proc:reflex', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:reflex_afferent', 'part_of', 'proc:reflex', 'вторая стадия дуги', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_afferent', 'causes', 'proc:reflex_central', 'сигнал достигает центрального звена', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_central', 'is_a', 'proc:reflex', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:reflex_central', 'part_of', 'proc:reflex', 'третья стадия дуги', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_central', 'causes', 'proc:reflex_efferent', 'центральная обработка запускает двигательный путь', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_efferent', 'is_a', 'proc:reflex', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:reflex_efferent', 'part_of', 'proc:reflex', 'четвёртая стадия дуги', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_efferent', 'causes', 'proc:reflex_response', 'двигательный импульс достигает эффектора', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_response', 'is_a', 'proc:reflex', NULL, 'world:dynamics/dk3cell/20'),
  ('proc:reflex_response', 'part_of', 'proc:reflex', 'пятая стадия дуги', 'world:dynamics/dk3cell/20'),
  ('proc:reflex_response', 'causes', 'proc:muscle_contraction', 'мышца выполняет двигательный ответ', 'world:dynamics/dk3cell/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:nerve_impulse', 'proc:a_threshold', 'object.q', 'agent.q', 'world:dynamics/dk3cell/20'),
  ('proc:nerve_impulse', 'proc:a_threshold', 'object.q_limit', 'agent.q_limit', 'world:dynamics/dk3cell/20'),
  ('proc:nerve_impulse', 'proc:a_spread', 'object.q', 'object.response', 'world:dynamics/dk3cell/20'),
  ('proc:synaptic_transmission', 'proc:a_transfer', 'object.q', 'object.signal_out', 'world:dynamics/dk3cell/20'),
  ('proc:synaptic_transmission', 'proc:a_transfer', 'object.flow', 'agent.signal_in', 'world:dynamics/dk3cell/20'),
  ('proc:muscle_contraction', 'proc:a_change', 'object.q', 'object.q', 'world:dynamics/dk3cell/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:neuron', 'покоящийся', 'возбуждённый', 'proc:nerve_impulse', 'возбуждение достигло порога', 'self.q >= self.q_limit', 1, 'world:dynamics/dk3cell/20'),
  ('obj:nerve_impulse', 'не возник', 'распространяется', 'proc:nerve_impulse', 'порог возбуждения пройден', 'self.q >= self.q_limit', 0, 'world:dynamics/dk3cell/20'),
  ('obj:synapse', 'не передаёт', 'передаёт', 'proc:synaptic_transmission', 'сигнал достиг передающей стороны и вызвал передачу', 'self.signal_in > 0', 1, 'world:dynamics/dk3cell/20'),
  ('obj:muscle_fiber', 'расслаблено', 'сокращается', 'proc:muscle_contraction', 'мышечное волокно получило возбуждение', 'self.q > 0', 1, 'world:dynamics/dk3cell/20'),
  ('obj:reflex', 'не вызван', 'осуществляется', 'proc:reflex', 'раздражитель воспринят рецептором', '', 1, 'world:dynamics/dk3cell/20');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('excitation_q', 'excitation', 'величина возбуждения', '', 1),
  ('excitation_limit', 'excitation_threshold', 'порог возбуждения', '', 1),
  ('contraction_q', 'contraction_state', 'величина сокращения', '', 1);

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:nerve_impulse', 'возбуждаться'), ('proc:nerve_impulse', 'проводить'),
  ('proc:synaptic_transmission', 'передаваться'), ('proc:synaptic_transmission', 'передать'),
  ('proc:muscle_contraction', 'сокращаться'), ('proc:muscle_contraction', 'сократить'),
  ('proc:reflex', 'реагировать'), ('proc:reflex', 'отдёргиваться');

-- Качественные сцены без выдуманных чисел; для порога входы задаются явно.
-- php Rita/tools/dynamics.php --process=proc:nerve_impulse --env=exec:earth_surface --roles=agent:obj:neuron,object:obj:nerve_impulse --set=agent.q:2,agent.q_limit:1,object.response_max:1
-- php Rita/tools/dynamics.php --process=proc:nerve_impulse --env=exec:moon_surface --roles=agent:obj:neuron,object:obj:nerve_impulse --set=agent.q:2,agent.q_limit:1,object.response_max:1
