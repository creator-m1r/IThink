-- Живопись: связи композиционных средств и причинная цепочка восприятия произведения.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:painting/180'.
-- Новых понятий, параметров и шагов истории нет. Сведения: учебник изобразительного искусства,
-- разделы «Композиция», «Светотень», «Материалы живописи» и «Восприятие произведения».

DELETE FROM rita_relation WHERE source = 'world:painting/180';
DELETE FROM rita_event WHERE source = 'world:painting/180';
DELETE FROM rita_causal WHERE source = 'world:painting/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:painting_work', 'has_quality', 'obj:composition_scheme', NULL, 24, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:composition_center', NULL, 25, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:rhythm_art', NULL, 26, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:contrast_art', NULL, 27, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:balance_art', NULL, 28, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:volume_art', NULL, 29, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:space_art', NULL, 30, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:local_color', NULL, 31, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:tonal_relation', NULL, 32, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:foreground_art', NULL, 33, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:middle_ground_art', NULL, 34, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:background_art', NULL, 35, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:canvas_stretcher', NULL, 36, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:varnish_material', NULL, 37, 'kb', 'world:painting/180', 'kb'),
  ('obj:composition_scheme', 'used_for', 'act:process', NULL, 5, 'kb', 'world:painting/180', 'kb'),
  ('obj:composition_center', 'used_for', 'act:process', NULL, 6, 'kb', 'world:painting/180', 'kb'),
  ('obj:rhythm_art', 'used_for', 'act:process', NULL, 7, 'kb', 'world:painting/180', 'kb'),
  ('obj:contrast_art', 'used_for', 'act:process', NULL, 8, 'kb', 'world:painting/180', 'kb'),
  ('obj:balance_art', 'used_for', 'act:process', NULL, 9, 'kb', 'world:painting/180', 'kb'),
  ('obj:volume_art', 'used_for', 'act:process', NULL, 10, 'kb', 'world:painting/180', 'kb'),
  ('obj:space_art', 'used_for', 'act:process', NULL, 11, 'kb', 'world:painting/180', 'kb'),
  ('obj:local_color', 'used_for', 'act:process', NULL, 12, 'kb', 'world:painting/180', 'kb'),
  ('obj:tonal_relation', 'used_for', 'act:process', NULL, 13, 'kb', 'world:painting/180', 'kb'),
  ('obj:varnish_material', 'used_for', 'act:process', NULL, 14, 'kb', 'world:painting/180', 'kb'),
  ('obj:painting_exhibition', 'used_for', 'act:work', NULL, 2, 'kb', 'world:painting/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ptg180_artist_chooses_scheme', 'word:художник', 'sg', 'выбирать/выбрать', 'композиционная схема:acc_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_artist_places_center', 'word:художник', 'sg', 'размещать/разместить', 'центр композиция:gen_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_artist_builds_space', 'word:художник', 'sg', 'строить/построить', 'пространство:acc_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_artist_sets_tone', 'word:художник', 'sg', 'выстраивать/выстроить', 'тональное отношение:acc_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_artist_adds_color', 'word:художник', 'sg', 'наносить', 'локальный цвет:acc_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_layer_dries', 'obj:painting_layer', 'sg', 'высыхать', '', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_artist_varnishes_work', 'word:художник', 'sg', 'покрывать/покрыть', 'картина:acc_sg лак:ins_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_work_enters_exhibition', 'obj:painting_work', 'sg', 'попадать/попасть', 'на выставка:prep_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_viewer_sees_work', 'word:зритель', 'sg', 'видеть', 'картина:acc_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_viewer_notices_center', 'word:зритель', 'sg', 'замечать/заметить', 'центр композиция:gen_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_viewer_reads_work', 'word:зритель', 'sg', 'понимать/понять', 'замысел:acc_sg', 0, NULL, 'world:painting/180'),
  ('ev:ptg180_viewer_remembers_work', 'word:зритель', 'sg', 'запоминать/запомнить', 'образ:acc_sg', 0, NULL, 'world:painting/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ptg180_artist_chooses_scheme', 'ev:ptg180_artist_places_center', 1, 'world:painting/180'),
  ('ev:ptg180_artist_places_center', 'ev:ptg180_artist_builds_space', 2, 'world:painting/180'),
  ('ev:ptg180_artist_builds_space', 'ev:ptg180_artist_sets_tone', 3, 'world:painting/180'),
  ('ev:ptg180_artist_sets_tone', 'ev:ptg180_artist_adds_color', 4, 'world:painting/180'),
  ('ev:ptg180_artist_adds_color', 'ev:ptg180_layer_dries', 5, 'world:painting/180'),
  ('ev:ptg180_layer_dries', 'ev:ptg180_artist_varnishes_work', 6, 'world:painting/180'),
  ('ev:ptg180_artist_varnishes_work', 'ev:ptg180_work_enters_exhibition', 7, 'world:painting/180'),
  ('ev:ptg180_work_enters_exhibition', 'ev:ptg180_viewer_sees_work', 8, 'world:painting/180'),
  ('ev:ptg180_viewer_sees_work', 'ev:ptg180_viewer_notices_center', 9, 'world:painting/180'),
  ('ev:ptg180_viewer_notices_center', 'ev:ptg180_viewer_reads_work', 10, 'world:painting/180'),
  ('ev:ptg180_viewer_reads_work', 'ev:ptg180_viewer_remembers_work', 11, 'world:painting/180');
