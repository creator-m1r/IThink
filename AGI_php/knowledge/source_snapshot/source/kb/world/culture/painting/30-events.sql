-- Живопись: события и причины — свет и быстрая работа импрессиониста, медленное высыхание масла и поправки,
-- растекание акварели по мокрой бумаге, испарение растворителя и густеющая краска, высыхание акварели и гуаши,
-- выцветание на солнце, соединение краски со штукатуркой во фреске, грунт и холст, кисть и красочный слой,
-- смешение пигмента со связующим, пожелтение масла и картины, точки пуантилиста и оптическое смешение пигментов.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:painting/30'.
-- Исполнитель дорожки «Живопись», задача 3. Сведения: учебное пособие по живописи, разделы «Материалы живописи»
-- и «Техника живописи»; общие сведения о живописи — Большая российская энциклопедия.

DELETE FROM rita_event WHERE source = 'world:painting/30';
DELETE FROM rita_causal WHERE source = 'world:painting/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ptg_light_changes', 'obj:light', 'sg', 'меняться', '', 0, NULL, 'world:painting/30'),
  ('ev:ptg_impressionist_paints_fast', 'word:импрессионист', 'sg', 'писать/написать', 'быстро', 0, NULL, 'world:painting/30'),
  ('ev:ptg_linseed_oil_dries_slow', 'obj:linseed_oil', 'sg', 'сохнуть', 'медленно', 0, NULL, 'world:painting/30'),
  ('ev:ptg_artist_corrects_painting', 'word:художник', 'sg', 'поправлять/поправить', 'картина:acc_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_water_wets_paper', 'obj:water', 'sg', 'смачивать', 'бумага:acc_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_watercolor_spreads', 'obj:watercolor', 'sg', 'растекаться', 'по бумага:dat_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_paper_warps', 'obj:paper', 'sg', 'коробиться', '', 0, NULL, 'world:painting/30'),
  ('ev:ptg_solvent_evaporates', 'obj:solvent', 'sg', 'испаряться', '', 0, NULL, 'world:painting/30'),
  ('ev:ptg_paint_thickens', 'obj:paint', 'sg', 'густеть', '', 0, NULL, 'world:painting/30'),
  ('ev:ptg_watercolor_dries', 'obj:watercolor', 'sg', 'высыхать', '', 0, NULL, 'world:painting/30'),
  ('ev:ptg_gouache_dries', 'obj:gouache', 'sg', 'высыхать', '', 0, NULL, 'world:painting/30'),
  ('ev:ptg_gouache_lightens', 'obj:gouache', 'sg', 'светлеть', '', 0, 'светлый', 'world:painting/30'),
  ('ev:ptg_paint_fades', 'obj:paint', 'sg', 'выцветать', '', 0, NULL, 'world:painting/30'),
  ('ev:ptg_artist_paints_on_wet_plaster', 'word:художник', 'sg', 'писать/написать', 'по штукатурка:dat_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_paint_joins_plaster', 'obj:paint', 'sg', 'соединяться', 'со штукатурка:ins_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_fresco_holds_long', 'obj:fresco', 'sg', 'держаться', 'долго', 0, NULL, 'world:painting/30'),
  ('ev:ptg_artist_grounds_canvas', 'word:художник', 'sg', 'грунтовать/загрунтовать', 'холст:acc_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_ground_protects_canvas', 'obj:ground', 'sg', 'защищать', 'холст:acc_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_brush_applies_paint', 'obj:brush', 'sg', 'наносить', 'краска:acc_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_paint_lands_on_canvas', 'obj:paint', 'sg', 'ложиться', 'на холст:acc_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_artist_mixes_pigment', 'word:художник', 'sg', 'смешивать/смешать', 'пигмент:acc_sg', 0, NULL, 'world:painting/30'),
  ('ev:ptg_paint_appears', 'obj:paint', 'sg', 'появляться', '', 0, NULL, 'world:painting/30'),
  ('ev:ptg_linseed_oil_yellows', 'obj:linseed_oil', 'sg', 'желтеть', '', 0, 'жёлтый', 'world:painting/30'),
  ('ev:ptg_painting_yellows', 'obj:painting_work', 'sg', 'желтеть', '', 0, 'жёлтый', 'world:painting/30'),
  ('ev:ptg_pointillist_applies_dots', 'word:пуантилист', 'sg', 'наносить', 'точка:acc_pl', 0, NULL, 'world:painting/30'),
  ('ev:ptg_pigments_merge', 'obj:pigment', 'pl', 'смешиваться/смешаться', 'оптически', 0, NULL, 'world:painting/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ptg_light_changes', 'ev:ptg_impressionist_paints_fast', 1, 'world:painting/30'),
  ('ev:ptg_linseed_oil_dries_slow', 'ev:ptg_artist_corrects_painting', 1, 'world:painting/30'),
  ('ev:ptg_water_wets_paper', 'ev:ptg_watercolor_spreads', 1, 'world:painting/30'),
  ('ev:ptg_water_wets_paper', 'ev:ptg_paper_warps', 2, 'world:painting/30'),
  ('ev:ptg_solvent_evaporates', 'ev:ptg_paint_thickens', 1, 'world:painting/30'),
  ('ev:water_evaporates', 'ev:ptg_watercolor_dries', 1, 'world:painting/30'),
  ('ev:water_evaporates', 'ev:ptg_gouache_dries', 2, 'world:painting/30'),
  ('ev:ptg_gouache_dries', 'ev:ptg_gouache_lightens', 1, 'world:painting/30'),
  ('ev:sun_shines', 'ev:ptg_paint_fades', 1, 'world:painting/30'),
  ('ev:ptg_artist_paints_on_wet_plaster', 'ev:ptg_paint_joins_plaster', 1, 'world:painting/30'),
  ('ev:ptg_paint_joins_plaster', 'ev:ptg_fresco_holds_long', 1, 'world:painting/30'),
  ('ev:ptg_artist_grounds_canvas', 'ev:ptg_ground_protects_canvas', 1, 'world:painting/30'),
  ('ev:ptg_brush_applies_paint', 'ev:ptg_paint_lands_on_canvas', 1, 'world:painting/30'),
  ('ev:ptg_artist_mixes_pigment', 'ev:ptg_paint_appears', 1, 'world:painting/30'),
  ('ev:ptg_linseed_oil_yellows', 'ev:ptg_painting_yellows', 1, 'world:painting/30'),
  ('ev:ptg_pointillist_applies_dots', 'ev:ptg_pigments_merge', 1, 'world:painting/30');
