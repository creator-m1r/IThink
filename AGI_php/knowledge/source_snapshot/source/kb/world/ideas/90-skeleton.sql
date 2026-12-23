-- Каркас общих понятий, найденный пробелом при обучении Риты Алисой (Rita/docs/25-READING.md, раздел 10): общего
-- «процесса» не было вовсе, а голое «состояние» означало только состояние атмосферы — модель ставила родом временные
-- понятия. Пишет руководитель. Метка строк — source = 'world:ideas/90'.
-- Сведения: Большая российская энциклопедия, статьи «Процесс», «Состояние».

DELETE FROM rita_concept WHERE source = 'world:ideas/90';
DELETE FROM rita_relation WHERE source = 'world:ideas/90';
DELETE FROM rita_essence WHERE source = 'world:ideas/90';
DELETE FROM rita_domain_member WHERE source = 'world:ideas/90';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:process', 'object', 'процесс', '', '', 'm', 'kb', 'world:ideas/90', 'kb', NULL),
  ('obj:state_notion', 'object', 'состояние', '', '', 'n', 'kb', 'world:ideas/90', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:process', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ideas/90', 'kb'),
  ('obj:state_notion', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ideas/90', 'kb'),
  ('obj:technological_process', 'is_a', 'obj:process', NULL, 2, 'kb', 'world:ideas/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:process', 1, 'essential', 'is_a', 'obj:notion', 'процесс — последовательная смена состояний, ход развития чего-либо во времени: рост растения, нагревание воды, обучение', 'world:ideas/90 — БРЭ, статья «Процесс»'),
  ('obj:state_notion', 1, 'essential', 'is_a', 'obj:notion', 'состояние — то, каким что-либо бывает в данный момент: вода бывает в жидком, твёрдом и газообразном состоянии, человек — в здоровом или больном', 'world:ideas/90 — БРЭ, статья «Состояние»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:ideas', 'obj:process', 'world:ideas/90'),
  ('dom:ideas', 'obj:state_notion', 'world:ideas/90');
