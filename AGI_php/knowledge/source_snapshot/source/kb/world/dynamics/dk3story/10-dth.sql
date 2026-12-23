-- Понятия повествования: недостающие обратные связи и мост между уже
-- существующими процессами. Понятия и процессы принадлежат владельцам
-- world:literature/* и world:dynamics/dk2story/*, поэтому здесь не дублируются.
-- Метка строк: world:dynamics/dk3story/10.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3story/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3story/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3story/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3story/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3story/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3story/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3story/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3story/10';

-- Обратные связи явно показывают состав сюжета. Обратные part_of уже
-- записаны владельцами понятий; эти строки не заменяют их.
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:plot', 'has_part', 'obj:action_development', NULL, 6, 'kb', 'world:dynamics/dk3story/10', 'kb'),
  ('obj:plot', 'has_part', 'obj:literary_conflict', NULL, 7, 'kb', 'world:dynamics/dk3story/10', 'kb');

-- Повествование организует сюжетную линию; оба процесса определены
-- владельцем world:dynamics/dk2story/10, здесь добавляется только связь.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:narrative', 'enables', 'proc:plot_arc', 'повествование задаёт рамку, в которой сюжет проходит свои стадии', 'world:dynamics/dk3story/10');
