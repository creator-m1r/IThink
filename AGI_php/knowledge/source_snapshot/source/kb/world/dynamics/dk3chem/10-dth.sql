-- Слои динамики: скорость химической реакции.
-- Скорость зависит от концентрации реагента, температуры и катализатора;
-- реагент расходуется до исчерпания. Численные параметры реакции не
-- универсальны и передаются сценой через --set.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3chem/10';
DELETE FROM rita_process_role WHERE process IN ('proc:reaction_rate', 'proc:catalysis');
DELETE FROM rita_process_rule WHERE process IN ('proc:reaction_rate', 'proc:catalysis');
DELETE FROM rita_process_trigger WHERE process IN ('proc:reaction_rate', 'proc:catalysis');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3chem/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3chem/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3chem/10';
DELETE FROM rita_process_verb WHERE process IN ('proc:reaction_rate', 'proc:catalysis');
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3chem/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3chem/10';
DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3chem/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3chem/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3chem/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3chem/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:catalysis', 'object', 'катализ', '', '', 'm', 'kb', 'world:dynamics/dk3chem/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:catalysis', 'is_a', 'obj:chemical_reaction', NULL, 1, 'kb', 'world:dynamics/dk3chem/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:catalysis', 1, 'essential', 'is_a', 'obj:chemical_reaction',
   'катализ — изменение скорости химической реакции под действием катализатора, который не расходуется в суммарном уравнении реакции',
   'world:dynamics/dk3chem/10 — ИЮПАК Gold Book, статья «catalysis»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:catalysis', 'world:dynamics/dk3chem/10');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:reaction_rate', 'скорость химической реакции',
   'rate = k * concentration * catalyst_factor * vh_factor ^ ((T - T_ref) / vh_interval)',
   'Скорость реакции возрастает с концентрацией реагирующих веществ; катализатор изменяет скорость, а при повышении температуры на каждые 10 градусов скорость во многих реакциях возрастает примерно в 2–4 раза (правило Вант-Гоффа). Коэффициент и температурный интервал в сцене являются параметрами конкретной реакции. Источник: ИЮПАК Gold Book, «rate of reaction»; ИЮПАК Gold Book, «catalysis»; учебник химии, раздел «Скорость химических реакций».',
   'world:dynamics/dk3chem/10');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:reaction_rate', 1, 'obj:reaction_rate', 'rate', 'моль/(л·с)', 'world:dynamics/dk3chem/10'),
  ('law:reaction_rate', 2, 'obj:chemical_concentration', 'concentration', 'моль/л', 'world:dynamics/dk3chem/10'),
  ('law:reaction_rate', 3, 'obj:catalyst', 'catalyst_factor', '', 'world:dynamics/dk3chem/10'),
  ('law:reaction_rate', 4, 'obj:temperature', 'T', 'К', 'world:dynamics/dk3chem/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:reaction_rate', 'скорость химической реакции', 'chemical',
   'Реакция протекает с темпом, зависящим от концентрации реагента, температуры и действия катализатора; реагент расходуется до исчерпания.',
   'world:dynamics/dk3chem/10'),
  ('proc:catalysis', 'катализ', 'chemical',
   'Катализатор изменяет скорость химической реакции и не расходуется в её суммарном уравнении.',
   'world:dynamics/dk3chem/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:reaction_rate', 'agent', 'obj:chemical_reaction', 'химическая реакция'),
  ('proc:reaction_rate', 'object', 'obj:substance', 'реагент'),
  ('proc:reaction_rate', 'medium', 'obj:catalyst', 'катализатор'),
  ('proc:catalysis', 'agent', 'obj:catalyst', 'катализатор'),
  ('proc:catalysis', 'object', 'obj:chemical_reaction', 'химическая реакция');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:reaction_rate', 1, 'agent.rate',
   'agent.k * object.c * medium.cat_factor * agent.vh_factor ^ ((exec.T - agent.T_ref) / agent.vh_interval)',
   'моль/(л·с)',
   'скорость реакции пропорциональна концентрации и множителю катализатора; температурная зависимость записана по правилу Вант-Гоффа. Источник: ИЮПАК Gold Book, «rate of reaction»; учебник химии, раздел «Скорость химических реакций».'),
  ('proc:reaction_rate', 2, 'object.q', 'max(0, object.q - agent.rate * dt)', 'моль/л',
   'запас реагента убывает на скорость реакции до нуля; схема proc:a_depletion.');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:reaction_rate', 1, 'object.q <= 0', 'object', 'израсходован', '', 1,
   'реакция остановилась: реагент израсходован, его запас {object.q}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:reaction_rate', 'is_a', 'proc:a_transformation', 'реагент превращается в продукты химической реакции', 'world:dynamics/dk3chem/10'),
  ('proc:reaction_rate', 'is_a', 'proc:a_depletion', 'запас реагента убывает до исчерпания', 'world:dynamics/dk3chem/10'),
  ('proc:reaction_rate', 'concept', 'obj:reaction_rate', 'понятие дерева скорости реакции', 'world:dynamics/dk3chem/10'),
  ('proc:reaction_rate', 'law', 'law:reaction_rate', 'зависимость скорости от концентрации, температуры и катализатора', 'world:dynamics/dk3chem/10'),
  ('proc:catalysis', 'is_a', 'proc:a_interaction', 'катализатор взаимодействует с ходом химической реакции', 'world:dynamics/dk3chem/10'),
  ('proc:catalysis', 'concept', 'obj:catalysis', 'понятие дерева катализа', 'world:dynamics/dk3chem/10'),
  ('proc:catalysis', 'enables', 'proc:reaction_rate', 'катализатор делает изменение скорости реакции возможным', 'world:dynamics/dk3chem/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:reaction_rate', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dk3chem/10'),
  ('proc:reaction_rate', 'proc:a_depletion', 'object.outflow', 'agent.rate', 'world:dynamics/dk3chem/10'),
  ('proc:reaction_rate', 'proc:a_transformation', 'object.q', 'object.c', 'world:dynamics/dk3chem/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:substance', 'реагент', 'израсходованный реагент', 'proc:reaction_rate',
   'запас реагента уменьшился до нуля', 'self.q <= 0', 0, 'world:dynamics/dk3chem/10');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('c_react', 'chemical_concentration', 'концентрация реагента', 'моль/л', 1),
  ('rate_react', 'reaction_rate', 'скорость реакции', 'моль/(л·с)', 1),
  ('k_react', 'reaction_rate_constant', 'константа скорости реакции', '1/с', 1),
  ('T_ref', 'reference_temperature', 'опорная температура реакции', 'К', 1),
  ('vh_factor', 'vanthoff_factor', 'температурный множитель Вант-Гоффа', '', 1),
  ('vh_interval', 'vanthoff_temperature_interval', 'температурный интервал Вант-Гоффа', 'К', 1),
  ('cat_factor', 'catalyst_factor', 'множитель действия катализатора', '', 1);

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:reaction_rate', 'реагировать'), ('proc:reaction_rate', 'прореагировать'),
  ('proc:catalysis', 'катализировать');

-- Пример хода с одними входами на двух средах:
-- php Rita/tools/dynamics.php --process=proc:reaction_rate --env=exec:earth_surface --roles=agent:obj:chemical_reaction,object:obj:substance,medium:obj:catalyst --set=agent.k:0.1,agent.T_ref:278,agent.vh_factor:2,agent.vh_interval:10,object.c:2,object.q:10,medium.cat_factor:1 --t=30 --dt=1
-- php Rita/tools/dynamics.php --process=proc:reaction_rate --env=exec:moon_surface --roles=agent:obj:chemical_reaction,object:obj:substance,medium:obj:catalyst --set=agent.k:0.1,agent.T_ref:278,agent.vh_factor:2,agent.vh_interval:10,object.c:2,object.q:10,medium.cat_factor:1 --t=500 --dt=1
