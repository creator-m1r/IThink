-- Физика: события и причины — нагревание и расширение, трение и нагрев, колебания и звук, отражение и преломление
-- света, электрический ток и магнит, электризация тел, падение тел под действием тяготения, давление воздуха.
-- Метка строк — source = 'world:physics/30'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: А. В. Перышкин, «Физика. 7 класс»; А. В. Перышкин, «Физика. 8 класс»; И. В. Савельев, «Курс общей физики».

DELETE FROM rita_event WHERE source = 'world:physics/30';
DELETE FROM rita_causal WHERE source = 'world:physics/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:friction_heats', 'obj:friction', 'sg', 'нагревать', 'предмет:acc_sg', 0, NULL, 'world:physics/30'),
  ('ev:heat_transfers', 'obj:heat', 'sg', 'передаваться', 'предмет:dat_sg', 0, NULL, 'world:physics/30'),
  ('ev:body_heats', 'obj:thing', 'sg', 'нагреваться', '', 0, NULL, 'world:physics/30'),
  ('ev:iron_heats', 'obj:iron', 'sg', 'нагреваться', '', 0, NULL, 'world:physics/30'),
  ('ev:iron_expands', 'obj:iron', 'sg', 'расширяться', '', 0, NULL, 'world:physics/30'),
  ('ev:body_vibrates', 'obj:thing', 'sg', 'колебаться', '', 0, NULL, 'world:physics/30'),
  ('ev:sound_appears', 'obj:sound', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:physics/30'),
  ('ev:sound_spreads', 'obj:sound', 'sg', 'распространяться', '', 0, NULL, 'world:physics/30'),
  ('ev:light_hits_surface', 'obj:light', 'sg', 'падать', 'на поверхность:acc_sg', 0, NULL, 'world:physics/30'),
  ('ev:light_reflects', 'obj:light', 'sg', 'отражаться', 'от поверхность:gen_sg', 0, NULL, 'world:physics/30'),
  ('ev:light_enters_water', 'obj:light', 'sg', 'переходить', 'из воздух:gen_sg в вода:acc_sg', 0, NULL, 'world:physics/30'),
  ('ev:light_refracts', 'obj:light', 'sg', 'преломляться', 'в вода:prep_sg', 0, NULL, 'world:physics/30'),
  ('ev:current_heats', 'obj:electric_current', 'sg', 'нагревать', 'провод:acc_sg', 0, NULL, 'world:physics/30'),
  ('ev:bodies_rub', 'word:кто-то', 'sg', 'тереть', 'предмет:acc_sg', 0, NULL, 'world:physics/30'),
  ('ev:body_electrified', 'obj:thing', 'sg', 'электризоваться', '', 0, 'наэлектризованный', 'world:physics/30'),
  ('ev:body_falls', 'obj:thing', 'sg', 'падать', '', 0, NULL, 'world:physics/30'),
  ('ev:air_presses', 'obj:air', 'sg', 'давить', 'на предмет:acc_sg', 0, NULL, 'world:physics/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:bodies_rub', 'ev:friction_heats', 1, 'world:physics/30'),
  ('ev:fire_burns', 'ev:heat_transfers', 1, 'world:physics/30'),
  ('ev:friction_heats', 'ev:body_heats', 1, 'world:physics/30'),
  ('ev:heat_transfers', 'ev:body_heats', 2, 'world:physics/30'),
  ('ev:iron_heats', 'ev:iron_expands', 1, 'world:physics/30'),
  ('ev:body_vibrates', 'ev:sound_appears', 1, 'world:physics/30'),
  ('ev:sound_appears', 'ev:sound_spreads', 1, 'world:physics/30'),
  ('ev:light_hits_surface', 'ev:light_reflects', 1, 'world:physics/30'),
  ('ev:light_enters_water', 'ev:light_refracts', 1, 'world:physics/30'),
  ('ev:current_flows', 'ev:current_heats', 1, 'world:physics/30'),
  ('ev:bodies_rub', 'ev:body_electrified', 1, 'world:physics/30'),
  ('ev:gravity', 'ev:body_falls', 1, 'world:physics/30'),
  ('ev:gravity', 'ev:air_presses', 2, 'world:physics/30');
