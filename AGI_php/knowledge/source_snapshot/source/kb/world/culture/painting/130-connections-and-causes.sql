-- Живопись: связи между средствами изображения и причинная цепочка работы над произведением.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:painting/130'.
-- Новых понятий, параметров и шагов истории нет. Сведения: учебник живописи, разделы
-- «Композиция», «Светотень», «Материалы и техника живописи».

DELETE FROM rita_relation WHERE source = 'world:painting/130';
DELETE FROM rita_event WHERE source = 'world:painting/130';
DELETE FROM rita_causal WHERE source = 'world:painting/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:painting_work', 'has_part', 'obj:painting_layer', NULL, 18, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:brushstroke', NULL, 19, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_silhouette', NULL, 20, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:coloristic', NULL, 21, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:chiaroscuro', NULL, 9, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:painting_texture', NULL, 10, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:tonal_structure', NULL, 11, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:painting_composition', NULL, 12, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:painting_proportion', NULL, 13, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_theme', NULL, 22, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_motif', NULL, 23, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_subject', NULL, 24, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_format', NULL, 25, 'kb', 'world:painting/130', 'kb'),
  ('obj:landscape', 'has_quality', 'obj:aerial_perspective', NULL, 3, 'kb', 'world:painting/130', 'kb'),
  ('obj:landscape', 'has_quality', 'obj:linear_perspective', NULL, 4, 'kb', 'world:painting/130', 'kb'),
  ('obj:portrait', 'has_part', 'obj:painting_silhouette', NULL, 1, 'kb', 'world:painting/130', 'kb'),
  ('obj:still_life', 'has_part', 'obj:painting_theme', NULL, 1, 'kb', 'world:painting/130', 'kb'),
  ('obj:oil_painting', 'has_part', 'obj:painting_layer', NULL, 1, 'kb', 'world:painting/130', 'kb'),
  ('obj:watercolor', 'used_for', 'act:process', NULL, 4, 'kb', 'world:painting/130', 'kb'),
  ('obj:brush', 'used_for', 'act:process', NULL, 4, 'kb', 'world:painting/130', 'kb'),
  ('obj:palette', 'used_for', 'act:process', NULL, 4, 'kb', 'world:painting/130', 'kb'),
  ('obj:easel', 'used_for', 'act:work', NULL, 3, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_exhibition', 'used_for', 'act:work', NULL, 1, 'kb', 'world:painting/130', 'kb'),
  ('obj:painting_frame', 'part_of', 'obj:painting_work', NULL, 1, 'kb', 'world:painting/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ptg130_artist_selects_subject', 'word:художник', 'sg', 'выбирать/выбрать', 'сюжет:acc_sg', 0, NULL, 'world:painting/130'),
  ('ev:ptg130_artist_composes', 'word:художник', 'sg', 'строить/построить', 'композиция:acc_sg', 0, NULL, 'world:painting/130'),
  ('ev:ptg130_artist_draws_contour', 'word:художник', 'sg', 'намечать/наметить', 'контур:acc_sg', 0, NULL, 'world:painting/130'),
  ('ev:ptg130_artist_applies_underpainting', 'word:художник', 'sg', 'наносить', 'подмалёвок:acc_sg', 0, NULL, 'world:painting/130'),
  ('ev:ptg130_artist_adds_color', 'word:художник', 'sg', 'наносить', 'краска:acc_sg', 0, NULL, 'world:painting/130'),
  ('ev:ptg130_layer_dries', 'obj:painting_layer', 'sg', 'высыхать', '', 0, NULL, 'world:painting/130'),
  ('ev:ptg130_artist_adds_glaze', 'word:художник', 'sg', 'наносить', 'лессировка:acc_sg', 0, NULL, 'world:painting/130'),
  ('ev:ptg130_light_forms_shadow', 'obj:light', 'sg', 'создавать/создать', 'тень:acc_sg', 0, NULL, 'world:painting/130'),
  ('ev:ptg130_artist_finishes_work', 'word:художник', 'sg', 'завершать/завершить', 'картина:acc_sg', 0, NULL, 'world:painting/130'),
  ('ev:ptg130_work_enters_exhibition', 'obj:painting_work', 'sg', 'попадать/попасть', 'на выставка:prep_sg', 0, NULL, 'world:painting/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ptg130_artist_selects_subject', 'ev:ptg130_artist_composes', 1, 'world:painting/130'),
  ('ev:ptg130_artist_composes', 'ev:ptg130_artist_draws_contour', 2, 'world:painting/130'),
  ('ev:ptg130_artist_draws_contour', 'ev:ptg130_artist_applies_underpainting', 3, 'world:painting/130'),
  ('ev:ptg130_artist_applies_underpainting', 'ev:ptg130_artist_adds_color', 4, 'world:painting/130'),
  ('ev:ptg130_artist_adds_color', 'ev:ptg130_layer_dries', 5, 'world:painting/130'),
  ('ev:ptg130_layer_dries', 'ev:ptg130_artist_adds_glaze', 6, 'world:painting/130'),
  ('ev:ptg130_artist_adds_glaze', 'ev:ptg130_light_forms_shadow', 7, 'world:painting/130'),
  ('ev:ptg130_light_forms_shadow', 'ev:ptg130_artist_finishes_work', 8, 'world:painting/130'),
  ('ev:ptg130_artist_finishes_work', 'ev:ptg130_work_enters_exhibition', 9, 'world:painting/130'),
  ('ev:ptg130_artist_selects_subject', 'ev:ptg130_work_enters_exhibition', 10, 'world:painting/130');
