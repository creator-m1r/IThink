-- Быт: безопасность в жизни — связи и события. Новых понятий нет: безопасность, пожарная безопасность,
-- электробезопасность, пожарная сигнализация, эвакуация, каска, защитные перчатки, страховка и спасательный жилет
-- заведены в файле 110, огнетушитель — в 90, датчик дыма — в 60, аптечка — в ветви медицины и транспорта,
-- правила дорожного движения — в ветви транспорта; «очки защитные» — то же понятие obj:glasses с главным словом «очки».
-- Здесь только связи и цепочки причин: работа без очков → стружка в глаз; лёд тонкий → человек проваливается; дым → сигнализация
-- звенит → люди выходят по плану эвакуации; ребёнок выбегает на дорогу → водитель тормозит; падение в воду →
-- человек тонет; порез → аптечка → повязка; провод без изоляции → ток через тело; каска принимает удар.
-- Метка строк — source = 'world:everyday/130'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник «Основы безопасности жизнедеятельности», 8 класс; правила пожарной безопасности и
-- безопасности на воде и на льду; Правила дорожного движения Российской Федерации; Большая российская
-- энциклопедия; Encyclopaedia Britannica.

DELETE FROM rita_concept WHERE source = 'world:everyday/130';
DELETE FROM rita_relation WHERE source = 'world:everyday/130';
DELETE FROM rita_essence WHERE source = 'world:everyday/130';
DELETE FROM rita_domain_member WHERE source = 'world:everyday/130';
DELETE FROM rita_event WHERE source = 'world:everyday/130';
DELETE FROM rita_causal WHERE source = 'world:everyday/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:evacuation', 'used_for', 'act:move', NULL, 3, 'kb', 'world:everyday/130', 'kb'),
  ('obj:safety_sign', 'used_for', 'act:move', NULL, 4, 'kb', 'world:everyday/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:s130_works_without_goggles', 'obj:human', 'sg', 'работать', 'без очки:gen_pl', 0, NULL, 'world:everyday/130'),
  ('ev:s130_chip_flies', 'word:стружка', 'sg', 'лететь/полететь', 'в глаз:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_eye_injured', 'obj:eye', 'sg', 'болеть', '', 0, 'больной', 'world:everyday/130'),
  ('ev:s130_ice_becomes_thin', 'obj:ice', 'sg', 'становиться/стать', 'тонкий:ins_sg_m', 0, 'тонкий', 'world:everyday/130'),
  ('ev:s130_person_falls_through_ice', 'obj:human', 'sg', 'проваливаться/провалиться', 'под лёд:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_person_calls_for_help', 'obj:human', 'sg', 'звать', 'на помощь:acc_sg', 0, 'испуганный', 'world:everyday/130'),
  ('ev:s130_rescuer_throws_rope', 'word:спасатель', 'sg', 'бросать/бросить', 'верёвка:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_person_holds_rope', 'obj:human', 'sg', 'хвататься/схватиться', 'за верёвка:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_person_saved', 'obj:human', 'sg', 'выбираться/выбраться', 'на берег:acc_sg', 0, 'живой', 'world:everyday/130'),
  ('ev:s130_fire_alarm_rings', 'obj:fire_alarm', 'sg', 'звенеть/зазвенеть', '', 0, NULL, 'world:everyday/130'),
  ('ev:s130_people_leave_by_plan', 'obj:human', 'pl', 'выходить/выйти', 'по план:dat_sg эвакуация:gen_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_people_gather_outside', 'obj:human', 'pl', 'собираться/собраться', 'на улица:prep_sg', 0, 'живой', 'world:everyday/130'),
  ('ev:s130_pedestrian_looks_both_ways', 'word:пешеход', 'sg', 'смотреть/посмотреть', 'по сторона:dat_pl', 0, NULL, 'world:everyday/130'),
  ('ev:s130_child_runs_onto_road', 'obj:child', 'sg', 'выбегать/выбежать', 'на дорога:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_driver_brakes_sharply', 'obj:driver', 'sg', 'тормозить/затормозить', 'резко', 0, NULL, 'world:everyday/130'),
  ('ev:s130_car_stops_before_child', 'obj:car', 'sg', 'останавливаться/остановиться', 'перед ребёнок:ins_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_child_safe', 'obj:child', 'sg', 'оставаться/остаться', '', 0, 'живой', 'world:everyday/130'),
  ('ev:s130_person_falls_into_water', 'obj:human', 'sg', 'падать/упасть', 'в вода:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_person_sinks', 'obj:human', 'sg', 'тонуть/утонуть', '', 0, NULL, 'world:everyday/130'),
  ('ev:s130_person_puts_on_life_jacket', 'obj:human', 'sg', 'надевать/надеть', 'спасательный:acc_sg_m жилет:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_person_stays_afloat', 'obj:human', 'sg', 'держаться', 'на вода:prep_sg', 0, 'живой', 'world:everyday/130'),
  ('ev:s130_person_cuts_finger', 'obj:human', 'sg', 'резать/порезать', 'палец:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_person_opens_first_aid_kit', 'obj:human', 'sg', 'открывать/открыть', 'аптечка:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_person_bandages_wound', 'obj:human', 'sg', 'перевязывать/перевязать', 'рана:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_bleeding_stops', 'obj:bleeding', 'sg', 'останавливаться/остановиться', '', 0, NULL, 'world:everyday/130'),
  ('ev:s130_hand_touches_bare_wire', 'obj:hand', 'pl', 'касаться/коснуться', 'провод:gen_sg без изоляция:gen_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_worker_wears_hard_hat', 'obj:human', 'sg', 'надевать/надеть', 'каска:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_brick_falls', 'obj:brick', 'sg', 'падать/упасть', 'сверху', 0, NULL, 'world:everyday/130'),
  ('ev:s130_hard_hat_takes_hit', 'obj:hard_hat', 'sg', 'принимать/принять', 'удар:acc_sg', 0, NULL, 'world:everyday/130'),
  ('ev:s130_head_protected', 'word:голова', 'sg', 'оставаться/остаться', '', 0, 'целый', 'world:everyday/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:s130_works_without_goggles', 'ev:s130_chip_flies', 1, 'world:everyday/130'),
  ('ev:s130_chip_flies', 'ev:s130_eye_injured', 1, 'world:everyday/130'),
  ('ev:ice_melts', 'ev:s130_ice_becomes_thin', 1, 'world:everyday/130'),
  ('ev:s130_ice_becomes_thin', 'ev:s130_person_falls_through_ice', 1, 'world:everyday/130'),
  ('ev:s130_person_falls_through_ice', 'ev:s130_person_calls_for_help', 1, 'world:everyday/130'),
  ('ev:s130_person_calls_for_help', 'ev:s130_rescuer_throws_rope', 1, 'world:everyday/130'),
  ('ev:s130_rescuer_throws_rope', 'ev:s130_person_holds_rope', 1, 'world:everyday/130'),
  ('ev:s130_person_holds_rope', 'ev:s130_person_saved', 1, 'world:everyday/130'),
  ('ev:smoke_fills_room', 'ev:s130_fire_alarm_rings', 1, 'world:everyday/130'),
  ('ev:s130_fire_alarm_rings', 'ev:s130_people_leave_by_plan', 1, 'world:everyday/130'),
  ('ev:s130_people_leave_by_plan', 'ev:s130_people_gather_outside', 1, 'world:everyday/130'),
  ('ev:s130_pedestrian_looks_both_ways', 'ev:pedestrian_crosses', 1, 'world:everyday/130'),
  ('ev:s130_child_runs_onto_road', 'ev:s130_driver_brakes_sharply', 1, 'world:everyday/130'),
  ('ev:s130_driver_brakes_sharply', 'ev:s130_car_stops_before_child', 1, 'world:everyday/130'),
  ('ev:s130_car_stops_before_child', 'ev:s130_child_safe', 1, 'world:everyday/130'),
  ('ev:s130_person_falls_into_water', 'ev:s130_person_sinks', 1, 'world:everyday/130'),
  ('ev:s130_person_puts_on_life_jacket', 'ev:s130_person_stays_afloat', 1, 'world:everyday/130'),
  ('ev:s130_person_stays_afloat', 'ev:human_glad', 1, 'world:everyday/130'),
  ('ev:s130_person_cuts_finger', 'ev:s130_person_opens_first_aid_kit', 1, 'world:everyday/130'),
  ('ev:s130_person_opens_first_aid_kit', 'ev:s130_person_bandages_wound', 1, 'world:everyday/130'),
  ('ev:s130_person_bandages_wound', 'ev:s130_bleeding_stops', 1, 'world:everyday/130'),
  ('ev:insulation_wears', 'ev:s130_hand_touches_bare_wire', 1, 'world:everyday/130'),
  ('ev:s130_hand_touches_bare_wire', 'ev:current_through_body', 1, 'world:everyday/130'),
  ('ev:human_works', 'ev:s130_worker_wears_hard_hat', 1, 'world:everyday/130'),
  ('ev:s130_brick_falls', 'ev:s130_hard_hat_takes_hit', 1, 'world:everyday/130'),
  ('ev:s130_worker_wears_hard_hat', 'ev:s130_hard_hat_takes_hit', 2, 'world:everyday/130'),
  ('ev:s130_hard_hat_takes_hit', 'ev:s130_head_protected', 1, 'world:everyday/130');
