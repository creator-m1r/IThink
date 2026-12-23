-- Психология: связи понятий и психические явления — процессы, качества, отдых и напряжение.
-- Понятия созданы в 10-concepts.sql; здесь — связи, факты, членство, события и причины.
-- Метка строк — world:psychology/20. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Стресс», «Внимание», «Творчество», «Воля» и «Эмоции»;
-- учебник психологии для средней школы.

DELETE FROM rita_relation WHERE source = 'world:psychology/20';
DELETE FROM rita_essence WHERE source = 'world:psychology/20';
DELETE FROM rita_domain_member WHERE source = 'world:psychology/20';
DELETE FROM rita_event WHERE source = 'world:psychology/20';
DELETE FROM rita_causal WHERE source = 'world:psychology/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:thinking', 'can', 'act:understand_essence', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:attention', 'can', 'act:learn', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:perception', 'can', 'act:see', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:imagination', 'used_for', 'act:design', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:concentration', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:concentration', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:psychology/20', 'kb'),
  ('obj:curiosity', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:interest', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:creativity', 'used_for', 'act:design', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:skill', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:habit', 'used_for', 'act:work', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:will', 'used_for', 'act:work', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:motivation', 'used_for', 'act:work', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:confidence', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:psychology', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:psychology/20', 'kb'),
  ('act:rest', 'used_for', 'act:work', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:attention', 'has_quality', 'obj:concentration', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:character', 'has_quality', 'obj:temperament', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:motivation', 'has_quality', 'obj:interest', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:will', 'has_quality', 'obj:character', NULL, 1, 'kb', 'world:psychology/20', 'kb'),
  ('obj:fear', 'is_a', 'obj:emotion', NULL, 2, 'kb', 'world:psychology/20', 'kb'),
  ('obj:joy', 'is_a', 'obj:emotion', NULL, 2, 'kb', 'world:psychology/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('act:rest', 1, 'essential', 'is_a', 'act:action', 'отдыхать — прекращать работу или напряжение для восстановления сил', 'world:psychology/20'),
  ('act:rest', 2, 'fact', 'fact', '', 'Отдых уменьшает накопившееся утомление и помогает восстановить работоспособность.', 'world:psychology/20'),
  ('obj:stress', 2, 'fact', 'fact', '', 'Термин «стресс» был введён Гансом Селье в научное употребление в двадцатом веке для обозначения общей реакции организма на предъявленное ему требование.', 'world:psychology/20'),
  ('obj:concentration', 2, 'fact', 'fact', '', 'На концентрацию влияют состояние человека и обстановка: шум и частые переключения могут мешать сосредоточенности.', 'world:psychology/20'),
  ('obj:curiosity', 2, 'fact', 'fact', '', 'Любопытство побуждает человека исследовать окружающее и задавать вопросы.', 'world:psychology/20'),
  ('obj:creativity', 2, 'fact', 'fact', '', 'Творческие задачи допускают несколько способов решения и требуют создания нового сочетания идей.', 'world:psychology/20'),
  ('obj:confidence', 2, 'fact', 'fact', '', 'Уверенность может опираться на знания, опыт и оценку собственных возможностей.', 'world:psychology/20'),
  ('obj:fear', 2, 'fact', 'fact', '', 'Страх — эмоциональная реакция на воспринимаемую угрозу, которая может направлять поведение на защиту.', 'world:psychology/20'),
  ('obj:joy', 2, 'fact', 'fact', '', 'Радость обычно сопровождает переживание желательного или значимого события.', 'world:psychology/20'),
  ('obj:interest', 2, 'fact', 'fact', '', 'Интерес поддерживает направленность внимания на объект или деятельность.', 'world:psychology/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.psychology', 'obj:fear', 'world:psychology/20'),
  ('dom:science.psychology', 'obj:joy', 'world:psychology/20'),
  ('dom:science.psychology', 'obj:interest', 'world:psychology/20'),
  ('dom:science.psychology', 'act:rest', 'world:psychology/20');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:stress_arises', 'obj:stress', 'sg', 'возникать/возникнуть', '', 1, NULL, 'world:psychology/20'),
  ('ev:human_rests', 'obj:human', 'sg', 'отдыхать', '', 0, 'бодрый', 'world:psychology/20'),
  ('ev:stress_fades', 'obj:stress', 'sg', 'проходить/пройти', '', 1, NULL, 'world:psychology/20'),
  ('ev:concentration_falls', 'obj:concentration', 'sg', 'снижаться/снизиться', '', 0, NULL, 'world:psychology/20'),
  ('ev:confidence_grows', 'obj:confidence', 'sg', 'расти', '', 0, NULL, 'world:psychology/20'),
  ('ev:curiosity_arises', 'obj:curiosity', 'sg', 'появляться', '', 1, NULL, 'world:psychology/20'),
  ('ev:creativity_arises', 'obj:creativity', 'sg', 'появляться', '', 1, NULL, 'world:psychology/20');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:human_tired', 'ev:stress_arises', 1, 'world:psychology/20'),
  ('ev:stress_arises', 'ev:concentration_falls', 1, 'world:psychology/20'),
  ('ev:human_rests', 'ev:stress_fades', 1, 'world:psychology/20'),
  ('ev:stress_fades', 'ev:mood_improves', 1, 'world:psychology/20'),
  ('ev:human_learns', 'ev:confidence_grows', 1, 'world:psychology/20'),
  ('ev:confidence_grows', 'ev:tasks_solved', 1, 'world:psychology/20'),
  ('ev:human_learns_new', 'ev:curiosity_arises', 1, 'world:psychology/20'),
  ('ev:tasks_solved', 'ev:creativity_arises', 1, 'world:psychology/20'),
  ('ev:creativity_arises', 'ev:joy_appears', 1, 'world:psychology/20');
