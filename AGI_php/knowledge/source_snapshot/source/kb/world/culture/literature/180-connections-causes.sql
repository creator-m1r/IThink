-- Литература: связи частей текста и причинная цепочка создания и восприятия произведения.
-- Новых понятий нет: используются сущности задач 1–5 и общей картины мира.
-- Сведения: учебник литературы, 5–9 класс; Большая российская энциклопедия, статьи
-- «Композиция», «Сюжет», «Повествование», «Художественный образ».
-- Метка строк — source = 'world:literature/180'.

DELETE FROM rita_relation WHERE source = 'world:literature/180';
DELETE FROM rita_event WHERE source = 'world:literature/180';
DELETE FROM rita_causal WHERE source = 'world:literature/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:literary_composition', 'has_part', 'obj:literary_exposition', NULL, 1, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_composition', 'has_part', 'obj:plot_start', NULL, 2, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_composition', 'has_part', 'obj:action_development', NULL, 3, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_composition', 'has_part', 'obj:climax', NULL, 4, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_composition', 'has_part', 'obj:denouement', NULL, 5, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_narration', 'has_part', 'obj:literary_dialogue', NULL, 1, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_narration', 'has_part', 'obj:literary_monologue', NULL, 2, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_narration', 'has_part', 'obj:literary_image', NULL, 3, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_time', 'part_of', 'obj:literary_narration', NULL, 1, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_theme', 'part_of', 'obj:literary_composition', NULL, 1, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_idea', 'part_of', 'obj:literary_composition', NULL, 2, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_conflict', 'part_of', 'obj:literary_composition', NULL, 3, 'kb', 'world:literature/180', 'kb'),
  ('obj:plot_start', 'part_of', 'obj:plot', NULL, 4, 'kb', 'world:literature/180', 'kb'),
  ('obj:action_development', 'part_of', 'obj:plot', NULL, 5, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_exposition', 'used_for', 'act:read', NULL, 2, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_portrait', 'used_for', 'act:read', NULL, 3, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_landscape', 'used_for', 'act:read', NULL, 4, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_symbol', 'used_for', 'act:read', NULL, 5, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_style', 'used_for', 'act:read', NULL, 6, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_retrospection', 'part_of', 'obj:literary_composition', NULL, 6, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_foreshadowing', 'part_of', 'obj:literary_composition', NULL, 7, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_meter', 'part_of', 'obj:poetry', NULL, 3, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_rhythm', 'part_of', 'obj:poetry', NULL, 4, 'kb', 'world:literature/180', 'kb'),
  ('obj:literary_image', 'part_of', 'obj:literature', NULL, 10, 'kb', 'world:literature/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:lit180_author_writes_text', 'obj:author', 'sg', 'писать/написать', 'текст:acc_sg', 0, NULL, 'world:literature/180'),
  ('ev:lit180_narrator_tells_events', 'obj:narrator', 'sg', 'рассказывать/рассказать', 'событие:acc_pl', 0, NULL, 'world:literature/180'),
  ('ev:lit180_exposition_shows_heroes', 'obj:literary_exposition', 'sg', 'показывать/показать', 'герой:acc_pl', 0, NULL, 'world:literature/180'),
  ('ev:lit180_conflict_arises', 'obj:literary_conflict', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:literature/180'),
  ('ev:lit180_action_develops', 'obj:action_development', 'sg', 'усиливаться/усилиться', '', 0, NULL, 'world:literature/180'),
  ('ev:lit180_climax_arises', 'obj:climax', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:literature/180'),
  ('ev:lit180_denouement_resolves_conflict', 'obj:denouement', 'sg', 'разрешать/разрешить', 'конфликт:acc_sg', 0, NULL, 'world:literature/180'),
  ('ev:lit180_reader_reads_text', 'word:читатель', 'sg', 'читать/прочитать', 'текст:acc_sg', 0, NULL, 'world:literature/180'),
  ('ev:lit180_reader_imagines_image', 'word:читатель', 'sg', 'представлять/представить', 'образ:acc_sg', 0, NULL, 'world:literature/180'),
  ('ev:lit180_reader_understands_idea', 'word:читатель', 'sg', 'понимать/понять', 'идея:acc_sg', 0, NULL, 'world:literature/180'),
  ('ev:lit180_symbol_expresses_idea', 'obj:literary_symbol', 'sg', 'выражать/выразить', 'идея:acc_sg', 0, NULL, 'world:literature/180'),
  ('ev:lit180_style_forms_image', 'obj:literary_style', 'sg', 'создавать/создать', 'образ:acc_sg', 0, NULL, 'world:literature/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:lit180_author_writes_text', 'ev:lit180_narrator_tells_events', 1, 'world:literature/180'),
  ('ev:lit180_narrator_tells_events', 'ev:lit180_exposition_shows_heroes', 2, 'world:literature/180'),
  ('ev:lit180_exposition_shows_heroes', 'ev:lit180_conflict_arises', 3, 'world:literature/180'),
  ('ev:lit180_conflict_arises', 'ev:lit180_action_develops', 4, 'world:literature/180'),
  ('ev:lit180_action_develops', 'ev:lit180_climax_arises', 5, 'world:literature/180'),
  ('ev:lit180_climax_arises', 'ev:lit180_denouement_resolves_conflict', 6, 'world:literature/180'),
  ('ev:lit180_author_writes_text', 'ev:lit180_reader_reads_text', 7, 'world:literature/180'),
  ('ev:lit180_reader_reads_text', 'ev:lit180_reader_imagines_image', 8, 'world:literature/180'),
  ('ev:lit180_symbol_expresses_idea', 'ev:lit180_reader_understands_idea', 9, 'world:literature/180'),
  ('ev:lit180_reader_imagines_image', 'ev:lit180_reader_understands_idea', 10, 'world:literature/180'),
  ('ev:lit180_style_forms_image', 'ev:lit180_reader_imagines_image', 11, 'world:literature/180'),
  ('ev:lit180_denouement_resolves_conflict', 'ev:lit180_reader_understands_idea', 12, 'world:literature/180');
