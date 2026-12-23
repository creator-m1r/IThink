-- Философия, задача 30: события и причины в мышлении — сомнение ведёт к поиску доказательства, вопрос «почему?»
-- углубляет рассуждение, уважительный спор помогает найти лучший ответ, поступок и ответственность растят доверие,
-- определение и рефлексия проясняют понятие, контрпример опровергает утверждение, гипотеза проверяется,
-- сократический диалог ведёт к взаимному пониманию. Связь с математикой: найденное доказательство делает знание
-- надёжным (события математики ev:proof_built, ev:knowledge_reliable); с психологией — неизвестное и любопытство
-- (ev:psy_unknown_appears, ev:psy_curiosity_grows). Понятия задачи 10 и 20 уже есть; здесь только события и причины.
-- Метка строк — world:philosophy/30. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Сомнение», «Доказательство», «Спор», «Доверие»,
-- «Ответственность», «Справедливость», «Свобода», «Гипотеза», «Контрпример», «Рефлексия», «Диалог»;
-- учебник обществознания для средней школы.

DELETE FROM rita_event WHERE source = 'world:philosophy/30';
DELETE FROM rita_causal WHERE source = 'world:philosophy/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:phil_doubt_appears', 'obj:doubt', 'sg', 'появляться/появиться', '', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_search_for_proof', 'obj:human', 'sg', 'нуждаться', 'в доказательство:prep_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_proof_found', 'obj:proof', 'sg', 'строиться/построиться', '', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_why_asked', 'obj:human', 'sg', 'спрашивать/спросить', 'почему', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_reasoning_deepens', 'word:рассуждение', 'sg', 'становиться/стать', 'глубокий:ins_sg_n', 0, 'глубокий', 'world:philosophy/30'),
  ('ev:phil_argument_respectful', 'obj:human', 'pl', 'спорить', 'уважительно', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_best_answer_found', 'obj:human', 'pl', 'находить/найти', 'ответ:acc_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_person_answers', 'obj:human', 'sg', 'отвечать/ответить', 'за поступок:acc_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_trust_grows', 'word:доверие', 'sg', 'расти', '', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_freedom_requires_responsibility', 'obj:freedom_phil', 'sg', 'требовать', 'ответственность:gen_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_justice_restores_trust', 'obj:justice', 'sg', 'восстанавливать', 'доверие:acc_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_good_act', 'obj:human', 'sg', 'помогать/помочь', 'человек:dat_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_definition_given', 'obj:human', 'sg', 'давать/дать', 'определение:acc_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_concept_clear', 'word:понятие', 'sg', 'становиться/стать', 'ясный:ins_sg_n', 0, 'ясный', 'world:philosophy/30'),
  ('ev:phil_counterexample_refutes', 'obj:counterexample', 'sg', 'опровергать', 'утверждение:acc_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_claim_rejected', 'word:утверждение', 'sg', 'отвергаться', '', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_hypothesis_tested', 'obj:hypothesis', 'sg', 'проверяться', '', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_hypothesis_confirmed', 'obj:hypothesis', 'sg', 'подтверждаться/подтвердиться', '', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_reflection_helps', 'obj:reflection_phil', 'sg', 'помогать', 'мышление:dat_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_dialogue_connects', 'obj:dialogue_method', 'sg', 'помогать', 'понимание:dat_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_mutual_understanding', 'word:понимание', 'sg', 'расти', '', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_question_opens_dialogue', 'obj:philosophical_question', 'sg', 'открывать', 'диалог:acc_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_life_meaning_sought', 'obj:human', 'sg', 'задумываться', 'о смысл:prep_sg', 0, NULL, 'world:philosophy/30'),
  ('ev:phil_reflection_begins', 'obj:reflection_phil', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:philosophy/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:psy_unknown_appears', 'ev:phil_doubt_appears', 1, 'world:philosophy/30'),
  ('ev:psy_curiosity_grows', 'ev:phil_why_asked', 1, 'world:philosophy/30'),
  ('ev:phil_doubt_appears', 'ev:phil_search_for_proof', 1, 'world:philosophy/30'),
  ('ev:phil_search_for_proof', 'ev:phil_proof_found', 1, 'world:philosophy/30'),
  ('ev:phil_proof_found', 'ev:knowledge_reliable', 2, 'world:philosophy/30'),
  ('ev:phil_why_asked', 'ev:phil_reasoning_deepens', 1, 'world:philosophy/30'),
  ('ev:phil_reasoning_deepens', 'ev:phil_best_answer_found', 1, 'world:philosophy/30'),
  ('ev:phil_argument_respectful', 'ev:phil_best_answer_found', 2, 'world:philosophy/30'),
  ('ev:phil_argument_respectful', 'ev:phil_trust_grows', 1, 'world:philosophy/30'),
  ('ev:phil_best_answer_found', 'ev:phil_concept_clear', 3, 'world:philosophy/30'),
  ('ev:phil_freedom_requires_responsibility', 'ev:phil_person_answers', 1, 'world:philosophy/30'),
  ('ev:phil_person_answers', 'ev:phil_trust_grows', 2, 'world:philosophy/30'),
  ('ev:phil_justice_restores_trust', 'ev:phil_trust_grows', 3, 'world:philosophy/30'),
  ('ev:phil_good_act', 'ev:phil_trust_grows', 4, 'world:philosophy/30'),
  ('ev:phil_definition_given', 'ev:phil_concept_clear', 1, 'world:philosophy/30'),
  ('ev:phil_reflection_helps', 'ev:phil_concept_clear', 2, 'world:philosophy/30'),
  ('ev:phil_concept_clear', 'ev:knowledge_reliable', 3, 'world:philosophy/30'),
  ('ev:phil_counterexample_refutes', 'ev:phil_claim_rejected', 1, 'world:philosophy/30'),
  ('ev:phil_why_asked', 'ev:phil_hypothesis_tested', 1, 'world:philosophy/30'),
  ('ev:phil_doubt_appears', 'ev:phil_hypothesis_tested', 2, 'world:philosophy/30'),
  ('ev:phil_hypothesis_tested', 'ev:phil_hypothesis_confirmed', 1, 'world:philosophy/30'),
  ('ev:phil_question_opens_dialogue', 'ev:phil_dialogue_connects', 1, 'world:philosophy/30'),
  ('ev:phil_dialogue_connects', 'ev:phil_mutual_understanding', 1, 'world:philosophy/30'),
  ('ev:phil_mutual_understanding', 'ev:phil_trust_grows', 5, 'world:philosophy/30'),
  ('ev:phil_life_meaning_sought', 'ev:phil_reflection_begins', 1, 'world:philosophy/30'),
  ('ev:phil_reflection_begins', 'ev:phil_reflection_helps', 1, 'world:philosophy/30');
