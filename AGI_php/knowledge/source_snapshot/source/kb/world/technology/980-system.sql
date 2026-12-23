-- Техника: изделие как система элементов и связей (Rita/docs/25-MIND.md, раздел 4.10) — что делает каждая часть и на
-- какой части держится сущность целого. Нужно для рассуждения «что будет, если убрать…».
-- Метка строк — source = 'world:technology/980'. Источники: Большая российская энциклопедия, статьи «Автомобиль»,
-- «Колесо», «Двигатель», «Мебель»; ГОСТ 20400-2013.

DELETE FROM rita_concept WHERE source = 'world:technology/980';
DELETE FROM rita_relation WHERE source = 'world:technology/980';
DELETE FROM rita_essence WHERE source = 'world:technology/980';
DELETE FROM rita_domain_member WHERE source = 'world:technology/980';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('act:rotate_wheels', 'action', 'вращать', '', 'колесо:acc_pl', NULL, 'kb', 'world:technology/980', 'kb', NULL),
  ('act:hold_up', 'action', 'держать', '', 'столешница:acc_sg на высота:prep_sg', NULL, 'kb', 'world:technology/980', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('act:rotate_wheels', 'is_a', 'act:action', NULL, 1, 'kb', 'world:technology/980', 'kb'),
  ('act:hold_up', 'is_a', 'act:action', NULL, 1, 'kb', 'world:technology/980', 'kb'),
  ('obj:wheel', 'used_for', 'act:move', NULL, 1, 'kb', 'world:technology/980', 'kb'),
  ('obj:engine', 'used_for', 'act:rotate_wheels', NULL, 1, 'kb', 'world:technology/980', 'kb'),
  ('obj:leg', 'used_for', 'act:hold_up', NULL, 1, 'kb', 'world:technology/980', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('act:rotate_wheels', 1, 'essential', 'is_a', 'act:action', 'вращать колёса — передавать колёсам движение от двигателя', 'world:technology/980'),
  ('act:hold_up', 1, 'essential', 'is_a', 'act:action', 'держать столешницу на высоте — не давать ей опуститься под нагрузкой', 'world:technology/980'),
  ('obj:table', 91, 'essential', 'has_part', 'obj:support', 'стол стоит на опоре: без неё столешница не поднята над полом', 'world:technology/980');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'act:rotate_wheels', 'world:technology/980'),
  ('dom:technology', 'act:hold_up', 'world:technology/980');

-- «Машина» — и машина вообще, и автомобиль; значение выбирает контекст (RitaSense): с колёсами и двигателем — автомобиль.
DELETE FROM rita_sense WHERE source = 'world:technology/980';
REPLACE INTO rita_sense (lemma, n, concept, class, register, lang, status, source, note_ru) VALUES
  ('машина', 2, 'obj:car', 'object', 'common', 'ru', 'kb', 'world:technology/980', 'автомобиль');

-- Как работает: события частей, связанные причинами, — цепь передачи действия внутри системы (RitaMechanism).
-- Звенья вплетены в события общей картины мира (kb:89, физика): «человек крутит педали», «велосипед едет», «ток течёт по
-- проводам»; цепь автомобиля (бензин сгорает → двигатель работает → колёса крутятся → автомобиль едет) уже есть там.
DELETE FROM rita_event WHERE source = 'world:technology/980';
DELETE FROM rita_causal WHERE source = 'world:technology/980';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:pedal', 'object', 'педаль', '', '', 'f', 'kb', 'world:technology/980', 'kb', NULL),
  ('obj:bike_chain', 'object', 'цепь', 'велосипедный', '', 'f', 'kb', 'world:technology/980', 'kb', NULL),
  ('obj:filament', 'object', 'нить', '', 'накал:gen_sg', 'f', 'kb', 'world:technology/980', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pedal', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:technology/980', 'kb'),
  ('obj:bike_chain', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:technology/980', 'kb'),
  ('obj:filament', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:technology/980', 'kb'),
  ('obj:bicycle', 'has_part', 'obj:pedal', 2, 2, 'kb', 'world:technology/980', 'kb'),
  ('obj:bicycle', 'has_part', 'obj:bike_chain', 1, 3, 'kb', 'world:technology/980', 'kb'),
  ('obj:lamp', 'has_part', 'obj:filament', 1, 1, 'kb', 'world:technology/980', 'kb'),
  ('obj:pedal', 'used_for', 'act:move', NULL, 1, 'kb', 'world:technology/980', 'kb'),
  ('obj:filament', 'used_for', 'act:light', NULL, 1, 'kb', 'world:technology/980', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:pedal', 1, 'essential', 'is_a', 'obj:part', 'педаль — рычаг, на который нажимают ногой, чтобы привести механизм в движение', 'world:technology/980'),
  ('obj:bike_chain', 1, 'essential', 'is_a', 'obj:part', 'велосипедная цепь — звенья, которые передают вращение от педалей к заднему колесу', 'world:technology/980'),
  ('obj:filament', 1, 'essential', 'is_a', 'obj:part', 'нить накала — тонкая проволока лампы, которая светится, раскаляясь от тока', 'world:technology/980');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:pedal', 'world:technology/980'),
  ('dom:technology', 'obj:bike_chain', 'world:technology/980'),
  ('dom:technology', 'obj:filament', 'world:technology/980');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:pedals_pull_chain', 'obj:pedal', 'pl', 'тянуть', 'цепь:acc_sg', 0, NULL, 'world:technology/980'),
  ('ev:chain_turns_wheel', 'obj:bike_chain', 'sg', 'вращать', 'задний:acc_sg_n колесо:acc_sg', 0, NULL, 'world:technology/980'),
  ('ev:wheel_rolls', 'obj:wheel', 'sg', 'катиться', 'по дорога:dat_sg', 0, NULL, 'world:technology/980'),
  ('ev:filament_heats', 'obj:filament', 'sg', 'нагреваться/нагреться', '', 0, NULL, 'world:technology/980'),
  ('ev:filament_glows', 'obj:filament', 'sg', 'светиться', '', 0, NULL, 'world:technology/980');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:pedals_turn', 'ev:pedals_pull_chain', 1, 'world:technology/980'),
  ('ev:pedals_pull_chain', 'ev:chain_turns_wheel', 1, 'world:technology/980'),
  ('ev:chain_turns_wheel', 'ev:wheel_rolls', 1, 'world:technology/980'),
  ('ev:wheel_rolls', 'ev:bicycle_goes', 1, 'world:technology/980'),
  ('ev:current_flows', 'ev:filament_heats', 1, 'world:technology/980'),
  ('ev:filament_heats', 'ev:filament_glows', 1, 'world:technology/980');
