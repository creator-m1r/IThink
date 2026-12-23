-- Материаловедение: события и причины — защита металлов от коррозии (хром в нержавеющей стали, цинковое покрытие,
-- оксидные плёнки алюминия и титана), твердение бетона, намокание и разбухание дерева и древесных плит, дубение
-- резины на морозе, старение пластика под ультрафиолетом, запекание порошковой краски, пожелтение лака и потемнение
-- латуни. Метка строк — source = 'world:materials/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7;
-- события картины мира (ev:iron_rusts, ev:sun_shines) — из Rita/kb/89-brain-world-picture.sql.
-- Источники сведений: Большая российская энциклопедия, статьи «Коррозия металлов», «Нержавеющая сталь», «Цинкование»,
-- «Бетон», «Древесина», «Резина», «Старение полимеров», «Порошковая краска», «Лак», «Латунь»; ГОСТ 9.908-85
-- (коррозия металлов); ГОСТ 5632-2014 (нержавеющие стали); учебник химии, 9 класс (оксидные плёнки металлов).

DELETE FROM rita_event WHERE source = 'world:materials/30';
DELETE FROM rita_causal WHERE source = 'world:materials/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:mat_stainless_contains_chromium', 'obj:stainless_steel', 'sg', 'содержать', 'хром:acc_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_stainless_passivates', 'obj:stainless_steel', 'sg', 'покрываться/покрыться', 'защитный:ins_sg_f плёнка:ins_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_stainless_resists', 'obj:stainless_steel', 'sg', 'сопротивляться', 'коррозия:dat_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_zinc_covers', 'obj:galvanized_steel', 'sg', 'покрываться/покрыться', 'цинк:ins_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_zinc_protects', 'obj:galvanized_steel', 'sg', 'защищать', 'сталь:acc_sg от коррозия:gen_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_galvanized_resists', 'obj:galvanized_steel', 'sg', 'сопротивляться', 'коррозия:dat_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_coating_damaged', 'word:покрытие', 'sg', 'повреждаться', '', 0, NULL, 'world:materials/30'),
  ('ev:mat_zinc_depletes', 'word:цинк', 'sg', 'расходоваться', '', 0, NULL, 'world:materials/30'),
  ('ev:mat_concrete_cement_hydrates', 'word:цемент', 'sg', 'взаимодействовать', 'с вода:ins_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_concrete_gains_strength', 'obj:concrete', 'sg', 'набирать/набрать', 'прочность:acc_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_concrete_hardens', 'obj:concrete', 'sg', 'твердеть/затвердеть', '', 0, 'твёрдый', 'world:materials/30'),
  ('ev:mat_wood_gets_wet', 'obj:wood', 'sg', 'намокать/намокнуть', '', 0, 'мокрый', 'world:materials/30'),
  ('ev:mat_wood_swells', 'obj:wood', 'sg', 'разбухать/разбухнуть', '', 0, NULL, 'world:materials/30'),
  ('ev:mat_frost_comes', 'word:мороз', 'sg', 'наступать/наступить', '', 1, NULL, 'world:materials/30'),
  ('ev:mat_rubber_hardens', 'obj:rubber', 'sg', 'становиться/стать', 'жёсткий:ins_sg_f', 0, 'жёсткий', 'world:materials/30'),
  ('ev:mat_uv_acts', 'word:ультрафиолет', 'sg', 'облучать', 'пластмасса:acc_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_plastic_ages', 'obj:plastic', 'sg', 'стареть/состариться', '', 0, 'старый', 'world:materials/30'),
  ('ev:mat_powder_heats', 'obj:powder_coat', 'sg', 'нагреваться/нагреться', '', 0, NULL, 'world:materials/30'),
  ('ev:mat_powder_bakes', 'obj:powder_coat', 'sg', 'запекаться/запечься', '', 0, NULL, 'world:materials/30'),
  ('ev:mat_coating_strong', 'obj:powder_coat', 'sg', 'становиться/стать', 'прочный:ins_sg_f', 0, 'прочный', 'world:materials/30'),
  ('ev:mat_plywood_gets_wet', 'obj:plywood', 'sg', 'намокать/намокнуть', '', 0, 'мокрый', 'world:materials/30'),
  ('ev:mat_plywood_delaminates', 'obj:plywood', 'sg', 'расслаиваться/расслоиться', '', 0, NULL, 'world:materials/30'),
  ('ev:mat_dsp_gets_wet', 'obj:particleboard', 'sg', 'намокать/намокнуть', '', 0, 'мокрый', 'world:materials/30'),
  ('ev:mat_dsp_swells', 'obj:particleboard', 'sg', 'разбухать/разбухнуть', '', 0, NULL, 'world:materials/30'),
  ('ev:mat_varnish_yellows', 'obj:varnish', 'sg', 'желтеть/пожелтеть', '', 0, 'жёлтый', 'world:materials/30'),
  ('ev:mat_brass_oxidizes', 'obj:brass', 'sg', 'окисляться/окислиться', '', 0, NULL, 'world:materials/30'),
  ('ev:mat_brass_darkens', 'obj:brass', 'sg', 'темнеть/потемнеть', '', 0, 'тёмный', 'world:materials/30'),
  ('ev:mat_aluminium_oxidizes', 'obj:aluminium', 'sg', 'окисляться/окислиться', '', 0, NULL, 'world:materials/30'),
  ('ev:mat_aluminium_film', 'obj:aluminium', 'sg', 'покрываться/покрыться', 'оксидный:ins_sg_f плёнка:ins_sg', 0, NULL, 'world:materials/30'),
  ('ev:mat_aluminium_resists', 'obj:aluminium', 'sg', 'сопротивляться', 'коррозия:dat_sg', 0, NULL, 'world:materials/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:mat_stainless_contains_chromium', 'ev:mat_stainless_passivates', 1, 'world:materials/30'),
  ('ev:mat_stainless_passivates', 'ev:mat_stainless_resists', 1, 'world:materials/30'),
  ('ev:mat_zinc_covers', 'ev:mat_zinc_protects', 1, 'world:materials/30'),
  ('ev:mat_zinc_protects', 'ev:mat_galvanized_resists', 1, 'world:materials/30'),
  ('ev:mat_coating_damaged', 'ev:mat_zinc_depletes', 1, 'world:materials/30'),
  ('ev:mat_zinc_depletes', 'ev:iron_rusts', 3, 'world:materials/30'),
  ('ev:mat_concrete_cement_hydrates', 'ev:mat_concrete_gains_strength', 1, 'world:materials/30'),
  ('ev:mat_concrete_gains_strength', 'ev:mat_concrete_hardens', 1, 'world:materials/30'),
  ('ev:mat_wood_gets_wet', 'ev:mat_wood_swells', 1, 'world:materials/30'),
  ('ev:mat_frost_comes', 'ev:mat_rubber_hardens', 1, 'world:materials/30'),
  ('ev:mat_uv_acts', 'ev:mat_plastic_ages', 1, 'world:materials/30'),
  ('ev:mat_powder_heats', 'ev:mat_powder_bakes', 1, 'world:materials/30'),
  ('ev:mat_powder_bakes', 'ev:mat_coating_strong', 1, 'world:materials/30'),
  ('ev:mat_plywood_gets_wet', 'ev:mat_plywood_delaminates', 1, 'world:materials/30'),
  ('ev:mat_dsp_gets_wet', 'ev:mat_dsp_swells', 1, 'world:materials/30'),
  ('ev:sun_shines', 'ev:mat_varnish_yellows', 1, 'world:materials/30'),
  ('ev:mat_brass_oxidizes', 'ev:mat_brass_darkens', 1, 'world:materials/30'),
  ('ev:mat_aluminium_oxidizes', 'ev:mat_aluminium_film', 1, 'world:materials/30'),
  ('ev:mat_aluminium_film', 'ev:mat_aluminium_resists', 1, 'world:materials/30');
