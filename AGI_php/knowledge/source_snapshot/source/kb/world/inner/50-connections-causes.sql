-- Внутренний мир: связи понятий мышления и причинные цепочки познания.
-- Источник общих определений: Большая российская энциклопедия, статьи «Мышление»,
-- «Познание», «Решение»; учебник обществознания. Метка строк — world:inner/50.

DELETE FROM rita_relation WHERE source = 'world:inner/50';
DELETE FROM rita_event WHERE source = 'world:inner/50';
DELETE FROM rita_causal WHERE source = 'world:inner/50';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mind', 'has_part', 'obj:thought', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:mind', 'has_part', 'obj:memory', NULL, 2, 'kb', 'world:inner/50', 'kb'),
  ('obj:mind', 'can', 'act:reason', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:thought', 'needs', 'obj:knowledge', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:thought', 'gives', 'obj:inner_idea', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_question', 'needs', 'obj:inner_answer', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_question', 'gives', 'obj:inner_idea', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_answer', 'needs', 'obj:inner_question', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_answer', 'gives', 'obj:knowledge', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_idea', 'needs', 'obj:thought', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_idea', 'gives', 'obj:inner_decision', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_decision', 'needs', 'obj:inner_question', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_decision', 'needs', 'obj:inner_answer', NULL, 2, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_decision', 'gives', 'obj:intention', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:intention', 'needs', 'obj:inner_decision', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:intention', 'gives', 'obj:inner_deed', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_deed', 'needs', 'obj:intention', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_deed', 'gives', 'obj:inner_example', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_example', 'gives', 'obj:knowledge', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_example', 'needs', 'obj:inner_truth', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_truth', 'needs', 'obj:inner_answer', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:inner_truth', 'gives', 'obj:conviction', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:conviction', 'needs', 'obj:inner_truth', NULL, 1, 'kb', 'world:inner/50', 'kb'),
  ('obj:introspection', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:inner/50', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:inner_question_appears', 'obj:inner_question', 'sg', 'появляться/появиться', '', 1, NULL, 'world:inner/50'),
  ('ev:human_asks_inner_question', 'obj:human', 'sg', 'задавать/задать', 'вопрос:acc_sg', 0, NULL, 'world:inner/50'),
  ('ev:thought_forms', 'obj:thought', 'sg', 'возникать/возникнуть', '', 1, NULL, 'world:inner/50'),
  ('ev:mind_reasons', 'obj:mind', 'sg', 'рассуждать', '', 0, NULL, 'world:inner/50'),
  ('ev:inner_answer_appears', 'obj:inner_answer', 'sg', 'появляться/появиться', '', 1, NULL, 'world:inner/50'),
  ('ev:human_checks_inner_answer', 'obj:human', 'sg', 'проверять/проверить', 'ответ:acc_sg', 0, NULL, 'world:inner/50'),
  ('ev:inner_truth_understood', 'obj:human', 'sg', 'понимать/понять', 'правда:acc_sg', 0, NULL, 'world:inner/50'),
  ('ev:inner_idea_appears', 'obj:inner_idea', 'sg', 'появляться/появиться', '', 1, NULL, 'world:inner/50'),
  ('ev:inner_decision_appears', 'obj:inner_decision', 'sg', 'появляться/появиться', '', 1, NULL, 'world:inner/50'),
  ('ev:intention_appears', 'obj:intention', 'sg', 'появляться/появиться', '', 1, NULL, 'world:inner/50'),
  ('ev:human_creates_inner_deed', 'obj:human', 'sg', 'создавать/создать', 'дело:acc_sg', 0, NULL, 'world:inner/50'),
  ('ev:inner_example_remains', 'obj:inner_example', 'sg', 'оставаться/остаться', '', 0, NULL, 'world:inner/50');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:inner_question_appears', 'ev:human_asks_inner_question', 1, 'world:inner/50'),
  ('ev:human_asks_inner_question', 'ev:thought_forms', 1, 'world:inner/50'),
  ('ev:thought_forms', 'ev:mind_reasons', 1, 'world:inner/50'),
  ('ev:mind_reasons', 'ev:inner_answer_appears', 1, 'world:inner/50'),
  ('ev:inner_answer_appears', 'ev:human_checks_inner_answer', 1, 'world:inner/50'),
  ('ev:human_checks_inner_answer', 'ev:inner_truth_understood', 1, 'world:inner/50'),
  ('ev:inner_truth_understood', 'ev:inner_idea_appears', 1, 'world:inner/50'),
  ('ev:inner_idea_appears', 'ev:inner_decision_appears', 1, 'world:inner/50'),
  ('ev:inner_decision_appears', 'ev:intention_appears', 1, 'world:inner/50'),
  ('ev:intention_appears', 'ev:human_creates_inner_deed', 1, 'world:inner/50'),
  ('ev:human_creates_inner_deed', 'ev:inner_example_remains', 1, 'world:inner/50'),
  ('ev:inner_example_remains', 'ev:thought_forms', 2, 'world:inner/50'),
  ('ev:human_checks_inner_answer', 'ev:inner_answer_appears', 2, 'world:inner/50'),
  ('ev:mind_reasons', 'ev:inner_idea_appears', 2, 'world:inner/50'),
  ('ev:inner_truth_understood', 'ev:inner_decision_appears', 2, 'world:inner/50');
