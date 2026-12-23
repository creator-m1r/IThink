-- Медицина: бытовые травмы и острые состояния — события и причины (справочно).
-- Горячий чайник и ожог, мокрый пол и ушиб, солнце без шапки и тепловой удар, мороз и обморожение, порез и
-- кровотечение, носовое кровотечение, отравление испорченной едой, обморок в душной комнате, переохлаждение
-- в холодной воде. Как избежать травмы: вытереть мокрый пол; руки моют — микробов меньше (события мытья рук
-- и смывания микробов уже заведены в world:medicine/30, здесь они не повторяются).
-- Только справочно (Rita/docs/23-SAFETY.md): без доз, схем лечения и назначений.
-- Понятия травм и средств помощи уже созданы ветвями (world:medicine/60, world:everyday/90, world:medicine/70) —
-- здесь они только участники событий; заново понятия не создаются. Ожог и бытовой чайник — понятия быта
-- (obj:burn, obj:electric_kettle из world:everyday/90 и world:everyday/60).
-- Метка строк — source = 'world:medicine/80'; договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Основы безопасности жизнедеятельности», правила бытовой безопасности; Большая российская
-- энциклопедия, статьи «Ожог», «Обморожение», «Тепловой удар», «Кровотечение».

DELETE FROM rita_event WHERE source = 'world:medicine/80';
DELETE FROM rita_causal WHERE source = 'world:medicine/80';
DELETE FROM rita_wordform_exception WHERE lemma = 'пол' AND gram = 'prep_sg';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hot_kettle_tipped', 'word:кто-то', 'sg', 'опрокидывать/опрокинуть', 'чайник:acc_sg', 0, NULL, 'world:medicine/80'),
  ('ev:electric_kettle_tips80', 'obj:electric_kettle', 'sg', 'опрокидываться/опрокинуться', '', 0, NULL, 'world:medicine/80'),
  ('ev:hot_water_spills_on_skin', 'obj:water', 'sg', 'проливаться/пролиться', 'на кожа:acc_sg', 0, NULL, 'world:medicine/80'),
  ('ev:steam_touches_skin', 'word:пар', 'sg', 'попадать/попасть', 'на кожа:acc_sg', 0, NULL, 'world:medicine/80'),
  ('ev:water_spilled_on_floor', 'word:кто-то', 'sg', 'разливать/разлить', 'вода:acc_sg на пол:acc_sg', 0, NULL, 'world:medicine/80'),
  ('ev:person_slips', 'obj:human', 'sg', 'скользить/поскользнуться', 'на мокрый:prep_sg_m пол:prep_sg', 0, NULL, 'world:medicine/80'),
  ('ev:person_falls', 'obj:human', 'sg', 'падать/упасть', '', 0, NULL, 'world:medicine/80'),
  ('ev:bruise_appears', 'obj:bruise', 'sg', 'появляться/появиться', 'на тело:prep_sg', 0, NULL, 'world:medicine/80'),
  ('ev:human_long_in_sun', 'obj:human', 'sg', 'находиться', 'долго на солнце:prep_sg без шапка:gen_sg', 0, NULL, 'world:medicine/80'),
  ('ev:body_overheats', 'obj:organism', 'sg', 'перегреваться/перегреться', '', 0, NULL, 'world:medicine/80'),
  ('ev:heat_stroke_appears', 'obj:heat_stroke', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:medicine/80'),
  ('ev:frost_comes', 'word:мороз', 'sg', 'наступать/наступить', '', 1, NULL, 'world:medicine/80'),
  ('ev:mittens_wet', 'word:варежки', 'pl', 'промокать/промокнуть', '', 0, 'мокрый', 'world:medicine/80'),
  ('ev:hands_freeze', 'obj:hand', 'pl', 'замерзать/замёрзнуть', '', 0, NULL, 'world:medicine/80'),
  ('ev:frostbite_appears', 'obj:frostbite', 'sg', 'возникать/возникнуть', 'на кожа:prep_sg', 0, NULL, 'world:medicine/80'),
  ('ev:person_falls_height', 'obj:human', 'sg', 'падать/упасть', 'с высота:gen_sg', 0, NULL, 'world:medicine/80'),
  ('ev:fracture_appears', 'obj:bone_fracture', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:medicine/80'),
  ('ev:sharp_movement', 'word:кто-то', 'sg', 'делать/сделать', 'резкий:acc_sg_n движение:acc_sg', 0, NULL, 'world:medicine/80'),
  ('ev:dislocation_appears', 'obj:dislocation', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:medicine/80'),
  ('ev:knife_cuts_finger', 'obj:knife', 'sg', 'резать/порезать', 'палец:acc_sg', 0, NULL, 'world:medicine/80'),
  ('ev:cut_appears', 'obj:cut', 'sg', 'появляться/появиться', 'на кожа:prep_sg', 0, NULL, 'world:medicine/80'),
  ('ev:bleeding_starts', 'obj:bleeding', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:medicine/80'),
  ('ev:nose_hit', 'word:кто-то', 'sg', 'ударять/ударить', 'нос:acc_sg', 0, NULL, 'world:medicine/80'),
  ('ev:nosebleed_starts', 'obj:nosebleed', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:medicine/80'),
  ('ev:spoiled_food_eaten', 'obj:human', 'sg', 'есть', 'несвежий:acc_sg_f еда:acc_sg', 0, NULL, 'world:medicine/80'),
  ('ev:poisoning_appears', 'obj:poisoning', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:medicine/80'),
  ('ev:human_in_stuffy_room', 'obj:human', 'sg', 'находиться', 'долго в душный:prep_sg_f комната:prep_sg', 0, NULL, 'world:medicine/80'),
  ('ev:fainting_appears', 'obj:fainting', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:medicine/80'),
  ('ev:human_in_cold_water', 'obj:human', 'sg', 'находиться', 'долго в холодный:prep_sg_f вода:prep_sg', 0, NULL, 'world:medicine/80'),
  ('ev:hypothermia_appears', 'obj:hypothermia', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:medicine/80'),
  ('ev:floor_wiped80', 'word:кто-то', 'sg', 'вытирать/вытереть', 'пол:acc_sg', 0, NULL, 'world:medicine/80'),
  ('ev:floor_dry80', 'word:пол', 'sg', 'становиться/стать', 'сухой:ins_sg_m', 0, 'сухой', 'world:medicine/80'),
  ('ev:dry_mittens_worn80', 'obj:human', 'sg', 'надевать/надеть', 'сухой:acc_pl варежка:acc_pl', 0, NULL, 'world:medicine/80'),
  ('ev:hands_stay_warm80', 'obj:hand', 'pl', 'оставаться', 'тёплый:ins_pl', 0, 'тёплый', 'world:medicine/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hot_kettle_tipped', 'ev:electric_kettle_tips80', 1, 'world:medicine/80'),
  ('ev:electric_kettle_tips80', 'ev:hot_water_spills_on_skin', 1, 'world:medicine/80'),
  ('ev:hot_water_spills_on_skin', 'ev:burn_appears', 1, 'world:medicine/80'),
  ('ev:steam_touches_skin', 'ev:burn_appears', 2, 'world:medicine/80'),
  ('ev:water_spilled_on_floor', 'ev:person_slips', 1, 'world:medicine/80'),
  ('ev:person_slips', 'ev:person_falls', 1, 'world:medicine/80'),
  ('ev:person_falls', 'ev:bruise_appears', 1, 'world:medicine/80'),
  ('ev:human_long_in_sun', 'ev:body_overheats', 1, 'world:medicine/80'),
  ('ev:body_overheats', 'ev:heat_stroke_appears', 1, 'world:medicine/80'),
  ('ev:frost_comes', 'ev:hands_freeze', 1, 'world:medicine/80'),
  ('ev:mittens_wet', 'ev:hands_freeze', 2, 'world:medicine/80'),
  ('ev:hands_freeze', 'ev:frostbite_appears', 1, 'world:medicine/80'),
  ('ev:person_falls_height', 'ev:fracture_appears', 1, 'world:medicine/80'),
  ('ev:sharp_movement', 'ev:dislocation_appears', 1, 'world:medicine/80'),
  ('ev:knife_cuts_finger', 'ev:cut_appears', 1, 'world:medicine/80'),
  ('ev:cut_appears', 'ev:bleeding_starts', 1, 'world:medicine/80'),
  ('ev:nose_hit', 'ev:nosebleed_starts', 1, 'world:medicine/80'),
  ('ev:spoiled_food_eaten', 'ev:poisoning_appears', 1, 'world:medicine/80'),
  ('ev:human_in_stuffy_room', 'ev:fainting_appears', 1, 'world:medicine/80'),
  ('ev:human_in_cold_water', 'ev:hypothermia_appears', 1, 'world:medicine/80'),
  ('ev:floor_wiped80', 'ev:floor_dry80', 1, 'world:medicine/80'),
  ('ev:dry_mittens_worn80', 'ev:hands_stay_warm80', 1, 'world:medicine/80');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('пол', 'prep_sg', 'полу', 'форма предложного падежа слова «пол» — поверхность в помещении');
