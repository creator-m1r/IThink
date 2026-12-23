-- Литература: связи между автором, текстом, композицией и читателем; причины создания,
-- распространения и понимания литературного произведения.
-- Новых понятий нет: используются сущности задач 1–5 и общей картины мира.
-- Сведения: учебник литературы для 5–9 класса; Большая российская энциклопедия,
-- статьи «Композиция», «Повествование», «Литературный жанр», «Чтение».
-- Метка строк — source = 'world:literature/230'.

DELETE FROM rita_relation WHERE source = 'world:literature/230';
DELETE FROM rita_event WHERE source = 'world:literature/230';
DELETE FROM rita_causal WHERE source = 'world:literature/230';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:literary_text', 'has_part', 'obj:literary_composition', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_text', 'has_part', 'obj:literary_image', NULL, 2, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_text', 'has_part', 'obj:literary_style', NULL, 3, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_text', 'has_part', 'obj:literary_theme', NULL, 4, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_text', 'has_part', 'obj:literary_idea', NULL, 5, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_text', 'has_part', 'obj:plot', NULL, 6, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_text', 'has_part', 'obj:personage', NULL, 7, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_composition', 'has_part', 'obj:literary_conflict', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_composition', 'has_part', 'obj:literary_time', NULL, 2, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_composition', 'has_part', 'obj:literary_retrospection', NULL, 3, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_composition', 'has_part', 'obj:literary_foreshadowing', NULL, 4, 'kb', 'world:literature/230', 'kb'),
  ('obj:author', 'can', 'act:write', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:writer', 'can', 'act:write', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:poet', 'can', 'act:write', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_text', 'used_for', 'act:read', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_text', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_theme', 'part_of', 'obj:literary_composition', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_idea', 'part_of', 'obj:literary_composition', NULL, 2, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_conflict', 'part_of', 'obj:plot', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:narrative_perspective', 'used_for', 'act:read', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:authorial_position', 'used_for', 'act:read', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_motif', 'part_of', 'obj:literary_text', NULL, 1, 'kb', 'world:literature/230', 'kb'),
  ('obj:literary_direction', 'part_of', 'obj:literature', NULL, 1, 'kb', 'world:literature/230', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:lit230_author_forms_theme', 'obj:author', 'sg', 'определять/определить', 'тема:acc_sg', 0, NULL, 'world:literature/230'),
  ('ev:lit230_author_forms_idea', 'obj:author', 'sg', 'формулировать/сформулировать', 'идея:acc_sg', 0, NULL, 'world:literature/230'),
  ('ev:lit230_author_creates_text', 'obj:author', 'sg', 'создавать/создать', 'текст:acc_sg', 0, NULL, 'world:literature/230'),
  ('ev:lit230_text_gets_composition', 'obj:literary_text', 'sg', 'получать/получить', 'композиция:acc_sg', 0, NULL, 'world:literature/230'),
  ('ev:lit230_text_gets_style', 'obj:literary_text', 'sg', 'получать/получить', 'стиль:acc_sg', 0, NULL, 'world:literature/230'),
  ('ev:lit230_narrator_selects_perspective', 'obj:narrator', 'sg', 'выбирать/выбрать', 'точка:acc_sg зрение:gen_sg', 0, NULL, 'world:literature/230'),
  ('ev:lit230_text_is_published', 'obj:literary_text', 'sg', 'публиковать/опубликовать', '', 0, NULL, 'world:literature/230'),
  ('ev:lit230_reader_reads_work', 'word:читатель', 'sg', 'читать/прочитать', 'произведение:acc_sg', 0, NULL, 'world:literature/230'),
  ('ev:lit230_reader_recognizes_theme', 'word:читатель', 'sg', 'распознавать/распознать', 'тема:acc_sg', 0, NULL, 'world:literature/230'),
  ('ev:lit230_reader_understands_idea', 'word:читатель', 'sg', 'понимать/понять', 'идея:acc_sg', 0, NULL, 'world:literature/230'),
  ('ev:lit230_text_translated', 'obj:literary_text', 'sg', 'переводиться/перевестись', 'на другой язык:acc_sg', 0, NULL, 'world:literature/230');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:lit230_author_forms_theme', 'ev:lit230_author_forms_idea', 1, 'world:literature/230'),
  ('ev:lit230_author_forms_idea', 'ev:lit230_author_creates_text', 2, 'world:literature/230'),
  ('ev:lit230_author_creates_text', 'ev:lit230_text_gets_composition', 3, 'world:literature/230'),
  ('ev:lit230_author_creates_text', 'ev:lit230_text_gets_style', 4, 'world:literature/230'),
  ('ev:lit230_text_gets_composition', 'ev:lit230_narrator_selects_perspective', 5, 'world:literature/230'),
  ('ev:lit230_narrator_selects_perspective', 'ev:lit230_text_is_published', 6, 'world:literature/230'),
  ('ev:lit230_text_is_published', 'ev:lit230_reader_reads_work', 7, 'world:literature/230'),
  ('ev:lit230_reader_reads_work', 'ev:lit230_reader_recognizes_theme', 8, 'world:literature/230'),
  ('ev:lit230_reader_recognizes_theme', 'ev:lit230_reader_understands_idea', 9, 'world:literature/230'),
  ('ev:lit230_reader_reads_work', 'ev:lit230_text_translated', 10, 'world:literature/230'),
  ('ev:lit230_text_translated', 'ev:lit230_reader_reads_work', 11, 'world:literature/230'),
  ('ev:lit230_reader_understands_idea', 'ev:human_learns_new', 12, 'world:literature/230');
