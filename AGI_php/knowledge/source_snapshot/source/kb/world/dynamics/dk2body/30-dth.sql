-- Динамика тела: суточный цикл сна и бодрствования, голод и насыщение,
-- простуда, выздоровление, заживление и профилактика инфекций.
-- Численные физиологические нормы не заданы: количественные входы сцены
-- передаются через --set, а качественные процессы описаны состояниями и связями.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2body/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2body/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2body/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2body/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2body/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2body/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2body/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:diurnal_cycle', 'proc:wakefulness', 'proc:hunger_satiety',
  'proc:common_cold', 'proc:vaccination', 'proc:hand_washing'
);
DELETE FROM rita_process_rule WHERE process IN ('proc:hunger_satiety');
DELETE FROM rita_process_trigger WHERE process IN ('proc:hunger_satiety');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:diurnal_cycle', 'object', 'цикл', 'суточный', '', 'm', 'kb', 'world:dynamics/dk2body/30', 'kb', 'суточный цикл человека включает чередование сна и бодрствования'),
  ('obj:wakefulness', 'object', 'бодрствование', '', '', 'n', 'kb', 'world:dynamics/dk2body/30', 'kb', 'бодрствование — состояние активного человека между периодами сна'),
  ('obj:hunger_satiety', 'object', 'голод', 'и насыщение', '', 'm', 'kb', 'world:dynamics/dk2body/30', 'kb', 'голод и насыщение — обратная связь между потребностью организма в пище и её поступлением'),
  ('obj:common_cold', 'object', 'простуда', '', '', 'f', 'kb', 'world:dynamics/dk2body/30', 'kb', 'простуда — инфекционное заболевание дыхательных путей с последующим выздоровлением');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:diurnal_cycle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2body/30', 'kb'),
  ('obj:wakefulness', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2body/30', 'kb'),
  ('obj:hunger_satiety', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2body/30', 'kb'),
  ('obj:common_cold', 'is_a', 'obj:disease', NULL, 1, 'kb', 'world:dynamics/dk2body/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:diurnal_cycle', 1, 'essential', 'is_a', 'obj:process', 'суточный цикл — чередование сна и бодрствования', 'world:dynamics/dk2body/30'),
  ('obj:wakefulness', 1, 'essential', 'is_a', 'obj:process', 'бодрствование — период активности человека между снами', 'world:dynamics/dk2body/30'),
  ('obj:hunger_satiety', 1, 'essential', 'is_a', 'obj:process', 'голод и насыщение — регулируемое изменение потребности в пище', 'world:dynamics/dk2body/30'),
  ('obj:common_cold', 1, 'essential', 'is_a', 'obj:disease', 'простуда — инфекционное заболевание, которое может завершиться выздоровлением', 'world:dynamics/dk2body/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:diurnal_cycle', 'суточный цикл', 'life', 'сон и бодрствование последовательно сменяют друг друга в суточном ритме', 'world:dynamics/dk2body/30'),
  ('proc:wakefulness', 'бодрствование', 'life', 'человек находится в состоянии активности между периодами сна', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'голод и насыщение', 'life', 'потребность в пище меняется под влиянием расхода и поступления пищи; результат обратной связи переводит организм между голодом и насыщением', 'world:dynamics/dk2body/30'),
  ('proc:common_cold', 'простуда', 'life', 'инфекционный процесс изменяет состояние организма и может завершиться выздоровлением', 'world:dynamics/dk2body/30'),
  ('proc:vaccination', 'вакцинация', 'life', 'профилактическое воздействие подготавливает защиту организма от определённой инфекции', 'world:dynamics/dk2body/30'),
  ('proc:hand_washing', 'мытьё рук', 'life', 'мытьё рук удаляет загрязнения и снижает возможность переноса возбудителей', 'world:dynamics/dk2body/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:diurnal_cycle', 'object', 'obj:human', 'человек'),
  ('proc:wakefulness', 'object', 'obj:human', 'бодрствующий человек'),
  ('proc:hunger_satiety', 'object', 'obj:organism', 'организм'),
  ('proc:common_cold', 'agent', 'obj:virus', 'возбудитель'),
  ('proc:common_cold', 'object', 'obj:organism', 'организм'),
  ('proc:vaccination', 'agent', 'obj:organism', 'организм'),
  ('proc:vaccination', 'tool', 'obj:vaccine', 'вакцина'),
  ('proc:hand_washing', 'agent', 'obj:human', 'человек'),
  ('proc:hand_washing', 'object', 'obj:hand', 'руки');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:hunger_satiety', 1, 'object.hunger', 'max(0, object.hunger + (object.outflow - object.inflow) * dt)', '', 'обратная связь потребности: голод растёт при превышении расхода над поступлением пищи и уменьшается при поступлении; величины задаются сценой');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:hunger_satiety', 1, 'object.hunger >= object.hunger_limit', 'object', 'голодный', '', 1, 'организм достиг заданного уровня голода: {object.hunger}'),
  ('proc:hunger_satiety', 2, 'object.hunger <= 0', 'object', 'насыщенный', '', 1, 'организм достиг состояния насыщения: {object.hunger}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:diurnal_cycle', 'is_a', 'proc:a_cycle', 'сон и бодрствование повторяются в пределах суток', 'world:dynamics/dk2body/30'),
  ('proc:diurnal_cycle', 'concept', 'obj:diurnal_cycle', NULL, 'world:dynamics/dk2body/30'),
  ('proc:sleep', 'part_of', 'proc:diurnal_cycle', 'сон — одна из стадий суточного цикла', 'world:dynamics/dk2body/30'),
  ('proc:sleep', 'opposite', 'proc:wakefulness', 'сон противоположен бодрствованию', 'world:dynamics/dk2body/30'),
  ('proc:wakefulness', 'is_a', 'proc:a_cycle', 'бодрствование — повторяющаяся стадия суточного цикла', 'world:dynamics/dk2body/30'),
  ('proc:wakefulness', 'part_of', 'proc:diurnal_cycle', NULL, 'world:dynamics/dk2body/30'),
  ('proc:wakefulness', 'concept', 'obj:wakefulness', NULL, 'world:dynamics/dk2body/30'),
  ('proc:wakefulness', 'opposite', 'proc:sleep', 'бодрствование противоположно сну', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'is_a', 'proc:a_feedback', 'итог поступления пищи изменяет дальнейшую потребность в пище', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'is_a', 'proc:a_threshold', 'достижение уровня голода переводит организм в состояние голода', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'is_a', 'proc:a_depletion', 'поступление пищи уменьшает запас голода до нуля', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'concept', 'obj:hunger_satiety', NULL, 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'enables', 'proc:nutrition', 'голод побуждает к питанию, а питание ведёт к насыщению', 'world:dynamics/dk2body/30'),
  ('proc:common_cold', 'is_a', 'proc:disease_course', 'простуда — конкретное течение инфекционной болезни', 'world:dynamics/dk2body/30'),
  ('proc:common_cold', 'concept', 'obj:common_cold', NULL, 'world:dynamics/dk2body/30'),
  ('proc:common_cold', 'part_of', 'proc:infection', 'простуда следует за заражением возбудителем', 'world:dynamics/dk2body/30'),
  ('proc:common_cold', 'causes', 'proc:recovery', 'простуда может завершиться выздоровлением', 'world:dynamics/dk2body/30'),
  ('proc:wound_healing', 'part_of', 'proc:recovery', 'заживление является телесной частью восстановления', 'world:dynamics/dk2body/30'),
  ('proc:vaccination', 'is_a', 'proc:a_interaction', 'организм взаимодействует с веществом вакцины и формирует защитный ответ', 'world:dynamics/dk2body/30'),
  ('proc:vaccination', 'concept', 'obj:vaccination', NULL, 'world:dynamics/dk2body/30'),
  ('proc:vaccination', 'prevents', 'proc:common_cold', 'профилактическая защита может препятствовать заболеванию', 'world:dynamics/dk2body/30'),
  ('proc:hand_washing', 'is_a', 'proc:a_change', 'мытьё изменяет состояние рук с загрязнённых на чистые', 'world:dynamics/dk2body/30'),
  ('proc:hand_washing', 'concept', 'obj:hand_washing', NULL, 'world:dynamics/dk2body/30'),
  ('proc:hand_washing', 'prevents', 'proc:infection', 'чистые руки уменьшают перенос возбудителей', 'world:dynamics/dk2body/30'),
  ('proc:hand_washing', 'prevents', 'proc:common_cold', 'гигиена рук снижает возможность передачи инфекции', 'world:dynamics/dk2body/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:hunger_satiety', 'proc:a_feedback', 'object.q', 'object.hunger', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'proc:a_feedback', 'object.inflow', 'object.inflow', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'proc:a_feedback', 'object.outflow', 'object.outflow', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'proc:a_threshold', 'object.q', 'object.hunger', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'proc:a_threshold', 'object.q_limit', 'object.hunger_limit', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'proc:a_depletion', 'object.q', 'object.hunger', 'world:dynamics/dk2body/30'),
  ('proc:hunger_satiety', 'proc:a_depletion', 'object.outflow', 'object.inflow', 'world:dynamics/dk2body/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:human', 'бодрствующий', 'спящий', 'proc:sleep', 'человек перешёл от бодрствования ко сну', '', 1, 'world:dynamics/dk2body/30'),
  ('obj:human', 'спящий', 'бодрствующий', 'proc:wakefulness', 'человек проснулся и вернулся к активности', '', 1, 'world:dynamics/dk2body/30'),
  ('obj:organism', 'сытый', 'голодный', 'proc:hunger_satiety', 'потребность в пище достигла заданного уровня', 'self.hunger >= self.hunger_limit', 1, 'world:dynamics/dk2body/30'),
  ('obj:organism', 'голодный', 'сытый', 'proc:nutrition', 'организм получил и усвоил пищу', '', 1, 'world:dynamics/dk2body/30'),
  ('obj:organism', 'здоровый', 'простуженный', 'proc:common_cold', 'возбудитель вызвал инфекционное заболевание', '', 1, 'world:dynamics/dk2body/30'),
  ('obj:organism', 'простуженный', 'здоровый', 'proc:recovery', 'признаки простуды исчезли и состояние организма восстановилось', '', 1, 'world:dynamics/dk2body/30'),
  ('obj:hand', 'загрязнённые', 'чистые', 'proc:hand_washing', 'руки вымыты водой с мылом', '', 1, 'world:dynamics/dk2body/30');
