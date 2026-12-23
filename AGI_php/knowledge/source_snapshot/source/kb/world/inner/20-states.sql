-- Внутренний мир: состояния человека, которые называют теми же словами, что и понятия других наук (многозначность,
-- Rita/docs/25-MIND.md, раздел 4.7). «Силы восстанавливаются» — силы человека, а не физическая сила; значение
-- выбирает контекст (RitaSense): событие с глаголом фразы, кольца близости к теме разговора.
-- Метка строк — source = 'world:inner/20'. Источник: Большая российская энциклопедия, статьи «Утомление», «Сон».

DELETE FROM rita_concept WHERE source = 'world:inner/20';
DELETE FROM rita_relation WHERE source = 'world:inner/20';
DELETE FROM rita_essence WHERE source = 'world:inner/20';
DELETE FROM rita_domain_member WHERE source = 'world:inner/20';
DELETE FROM rita_sense WHERE source = 'world:inner/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:vigor', 'object', 'сила', '', '', 'f', 'kb', 'world:inner/20', 'kb', NULL),
  ('obj:fatigue', 'object', 'усталость', '', '', 'f', 'kb', 'world:inner/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:vigor', 'is_a', 'obj:mood_state', NULL, 1, 'kb', 'world:inner/20', 'kb'),
  ('obj:fatigue', 'is_a', 'obj:mood_state', NULL, 1, 'kb', 'world:inner/20', 'kb'),
  ('obj:vigor', 'needs', 'obj:sleep', NULL, 1, 'kb', 'world:inner/20', 'kb'),
  ('obj:vigor', 'needs', 'obj:health', NULL, 2, 'kb', 'world:inner/20', 'kb'),
  ('obj:vigor', 'opposite_of', 'obj:fatigue', NULL, 1, 'kb', 'world:inner/20', 'kb'),
  ('obj:fatigue', 'opposite_of', 'obj:vigor', NULL, 1, 'kb', 'world:inner/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:vigor', 1, 'essential', 'needs', 'obj:sleep', 'сила человека — запас бодрости, с которым он может работать, думать и двигаться', 'world:inner/20'),
  ('obj:fatigue', 1, 'essential', 'opposite_of', 'obj:vigor', 'усталость — состояние, когда силы человека на время убывают и ему нужен отдых', 'world:inner/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:inner', 'obj:mood_state', 'world:inner/20');

-- Значения слова «сила» по порядку: физическая величина — первым (как было), силы человека — вторым.
REPLACE INTO rita_sense (lemma, n, concept, class, register, lang, status, source, note_ru) VALUES
  ('сила', 1, 'obj:force', 'object', 'common', 'ru', 'kb', 'world:inner/20', 'физическая величина'),
  ('сила', 2, 'obj:vigor', 'object', 'common', 'ru', 'kb', 'world:inner/20', 'силы человека');
