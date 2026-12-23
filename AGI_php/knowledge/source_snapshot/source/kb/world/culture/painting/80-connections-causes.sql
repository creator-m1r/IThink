-- Живопись: связи элементов произведения и причинная цепочка создания картины.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Новых понятий и параметров нет.
-- Метка строк — source = 'world:painting/80'. Сведения: учебник живописи, разделы
-- «Композиция», «Материалы живописи» и «Техника живописи».

DELETE FROM rita_relation WHERE source = 'world:painting/80';
DELETE FROM rita_event WHERE source = 'world:painting/80';
DELETE FROM rita_causal WHERE source = 'world:painting/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:painting_work', 'has_part', 'obj:painting_theme', NULL, 4, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_motif', NULL, 5, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_subject', NULL, 6, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:chiaroscuro', NULL, 7, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:linear_perspective', NULL, 8, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:aerial_perspective', NULL, 9, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_silhouette', NULL, 10, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:coloristic', NULL, 4, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:tonal_structure', NULL, 5, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:painting_texture', NULL, 6, 'kb', 'world:painting/80', 'kb'),
  ('obj:landscape', 'has_quality', 'obj:linear_perspective', NULL, 1, 'kb', 'world:painting/80', 'kb'),
  ('obj:landscape', 'has_quality', 'obj:aerial_perspective', NULL, 2, 'kb', 'world:painting/80', 'kb'),
  ('obj:portrait', 'has_quality', 'obj:chiaroscuro', NULL, 1, 'kb', 'world:painting/80', 'kb'),
  ('obj:oil_painting', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:painting/80', 'kb'),
  ('obj:watercolor', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:painting/80', 'kb'),
  ('obj:plein_air', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:painting/80', 'kb'),
  ('obj:underpainting', 'used_for', 'act:process', NULL, 2, 'kb', 'world:painting/80', 'kb'),
  ('obj:glaze_painting', 'used_for', 'act:process', NULL, 3, 'kb', 'world:painting/80', 'kb'),
  ('obj:brushstroke', 'part_of', 'obj:painting_layer', NULL, 2, 'kb', 'world:painting/80', 'kb'),
  ('obj:painting_layer', 'part_of', 'obj:painting_work', NULL, 2, 'kb', 'world:painting/80', 'kb'),
  ('obj:palette', 'used_for', 'act:process', NULL, 3, 'kb', 'world:painting/80', 'kb'),
  ('obj:easel', 'used_for', 'act:work', NULL, 2, 'kb', 'world:painting/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ptg80_artist_chooses_theme', 'word:художник', 'sg', 'выбирать/выбрать', 'тема:acc_sg', 0, NULL, 'world:painting/80'),
  ('ev:ptg80_artist_plans_subject', 'word:художник', 'sg', 'намечать/наметить', 'сюжет:acc_sg', 0, NULL, 'world:painting/80'),
  ('ev:ptg80_artist_selects_format', 'word:художник', 'sg', 'выбирать/выбрать', 'формат:acc_sg', 0, NULL, 'world:painting/80'),
  ('ev:ptg80_artist_grounds_canvas', 'word:художник', 'sg', 'грунтовать/загрунтовать', 'холст:acc_sg', 0, NULL, 'world:painting/80'),
  ('ev:ptg80_artist_lays_underpainting', 'word:художник', 'sg', 'наносить', 'подмалёвок:acc_sg', 0, NULL, 'world:painting/80'),
  ('ev:ptg80_brush_leaves_stroke', 'obj:brush', 'sg', 'оставлять/оставить', 'мазок:acc_sg', 0, NULL, 'world:painting/80'),
  ('ev:ptg80_layer_dries', 'obj:painting_layer', 'sg', 'высыхать', '', 0, NULL, 'world:painting/80'),
  ('ev:ptg80_artist_adds_glaze', 'word:художник', 'sg', 'наносить', 'лессировка:acc_sg', 0, NULL, 'world:painting/80'),
  ('ev:ptg80_artist_finishes_work', 'word:художник', 'sg', 'завершать/завершить', 'картина:acc_sg', 0, NULL, 'world:painting/80'),
  ('ev:ptg80_work_appears', 'obj:painting_work', 'sg', 'появляться', '', 0, NULL, 'world:painting/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ptg80_artist_chooses_theme', 'ev:ptg80_artist_plans_subject', 1, 'world:painting/80'),
  ('ev:ptg80_artist_plans_subject', 'ev:ptg80_artist_selects_format', 2, 'world:painting/80'),
  ('ev:ptg80_artist_selects_format', 'ev:ptg80_artist_grounds_canvas', 3, 'world:painting/80'),
  ('ev:ptg80_artist_grounds_canvas', 'ev:ptg80_artist_lays_underpainting', 4, 'world:painting/80'),
  ('ev:ptg80_artist_lays_underpainting', 'ev:ptg80_brush_leaves_stroke', 5, 'world:painting/80'),
  ('ev:ptg80_brush_leaves_stroke', 'ev:ptg80_layer_dries', 6, 'world:painting/80'),
  ('ev:ptg80_layer_dries', 'ev:ptg80_artist_adds_glaze', 7, 'world:painting/80'),
  ('ev:ptg80_artist_adds_glaze', 'ev:ptg80_artist_finishes_work', 8, 'world:painting/80'),
  ('ev:ptg80_artist_finishes_work', 'ev:ptg80_work_appears', 9, 'world:painting/80'),
  ('ev:ptg80_artist_chooses_theme', 'ev:ptg80_work_appears', 10, 'world:painting/80');
