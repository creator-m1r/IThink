-- Философия, задача 80: связи понятий и причинные цепочки философского рассуждения.
-- Новых понятий нет: используются сущности задач 10, 20, 30, 50, 60 и 70.
-- Источник: Большая российская энциклопедия, статьи «Философия», «Познание», «Этика»,
-- «Причинность», «Гипотеза», «Диалог», «Ответственность»; учебник обществознания.
-- Метка строк — world:philosophy/80.

DELETE FROM rita_relation WHERE source = 'world:philosophy/80';
DELETE FROM rita_event WHERE source = 'world:philosophy/80';
DELETE FROM rita_causal WHERE source = 'world:philosophy/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:philosophy', 'has_part', 'obj:ontology', NULL, 4, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:philosophy', 'has_part', 'obj:epistemology', NULL, 5, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:philosophy', 'has_part', 'obj:axiology', NULL, 6, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:philosophy', 'has_part', 'obj:social_philosophy', NULL, 7, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:philosophy', 'has_part', 'obj:philosophy_of_science', NULL, 8, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:philosophy', 'has_part', 'obj:philosophy_of_law', NULL, 9, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:philosophy', 'has_part', 'obj:philosophy_of_religion', NULL, 10, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:epistemology', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:ontology', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:causality', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:principle', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:reflection_phil', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:philosophical_question', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:hypothesis', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:philosophy_of_science', 'has_part', 'obj:epistemology', NULL, 1, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:philosophy_of_science', 'has_part', 'obj:causality', NULL, 2, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:ethics', 'has_quality', 'obj:responsibility', NULL, 5, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:ethics', 'has_quality', 'obj:good', NULL, 6, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:ethics', 'has_quality', 'obj:justice', NULL, 7, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:freedom_phil', 'has_quality', 'obj:responsibility', NULL, 1, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:worldview', 'has_part', 'obj:knowledge', NULL, 1, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:worldview', 'has_part', 'obj:value', NULL, 2, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:inference', 'used_for', 'act:learn_new', NULL, 3, 'kb', 'world:philosophy/80', 'kb'),
  ('obj:counterexample', 'used_for', 'act:reason', NULL, 3, 'kb', 'world:philosophy/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:phil80_question_appears', 'obj:philosophical_question', 'sg', 'появляться/появиться', '', 1, NULL, 'world:philosophy/80'),
  ('ev:phil80_human_asks', 'obj:human', 'sg', 'спрашивать/спросить', 'почему', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_reason_searches', 'obj:reason', 'sg', 'искать/найти', 'основание:acc_sg', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_hypothesis_tested', 'obj:hypothesis', 'sg', 'проверяться', '', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_counterexample_refutes', 'obj:counterexample', 'sg', 'опровергать', 'утверждение:acc_sg', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_reflection_starts', 'obj:reflection_phil', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_definition_clears', 'obj:definition_phil', 'sg', 'помогать', 'понимание:dat_sg', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_dialogue_connects', 'obj:dialogue_method', 'sg', 'помогать', 'понимание:dat_sg', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_knowledge_grows', 'obj:knowledge', 'sg', 'расти', '', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_freedom_requires', 'obj:freedom_phil', 'sg', 'требовать', 'ответственность:gen_sg', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_person_answers', 'obj:human', 'sg', 'отвечать/ответить', 'за поступок:acc_sg', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_justice_restores', 'obj:justice', 'sg', 'восстанавливать', 'доверие:acc_sg', 0, NULL, 'world:philosophy/80'),
  ('ev:phil80_good_helps', 'obj:good', 'sg', 'помогать', 'человек:dat_sg', 0, NULL, 'world:philosophy/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:phil80_question_appears', 'ev:phil80_human_asks', 1, 'world:philosophy/80'),
  ('ev:phil80_human_asks', 'ev:phil80_reason_searches', 1, 'world:philosophy/80'),
  ('ev:phil80_reason_searches', 'ev:phil80_hypothesis_tested', 1, 'world:philosophy/80'),
  ('ev:phil80_hypothesis_tested', 'ev:phil80_knowledge_grows', 1, 'world:philosophy/80'),
  ('ev:phil80_counterexample_refutes', 'ev:phil80_hypothesis_tested', 2, 'world:philosophy/80'),
  ('ev:phil80_reflection_starts', 'ev:phil80_reason_searches', 2, 'world:philosophy/80'),
  ('ev:phil80_definition_clears', 'ev:phil80_knowledge_grows', 2, 'world:philosophy/80'),
  ('ev:phil80_dialogue_connects', 'ev:phil80_knowledge_grows', 3, 'world:philosophy/80'),
  ('ev:phil80_freedom_requires', 'ev:phil80_person_answers', 1, 'world:philosophy/80'),
  ('ev:phil80_person_answers', 'ev:phil80_justice_restores', 1, 'world:philosophy/80'),
  ('ev:phil80_good_helps', 'ev:phil80_justice_restores', 2, 'world:philosophy/80'),
  ('ev:phil80_knowledge_grows', 'ev:phil80_reason_searches', 3, 'world:philosophy/80');
