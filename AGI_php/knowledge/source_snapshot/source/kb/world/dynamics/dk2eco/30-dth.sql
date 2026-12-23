-- Сезонные процессы в живой природе: листопад, спячка, линька,
-- миграция, нерест и цветение; переходы состояний связаны с сезоном,
-- длиной дня и температурой без численных порогов.
-- Источник качественной связи сезонных ритмов с фотопериодом и температурой:
-- Campbell Biology, раздел «Animal Behavior» и раздел «Plant Responses to Signals».

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2eco/30';
DELETE FROM rita_process_role WHERE process IN ('proc:seasonal_life_response', 'proc:leaf_fall', 'proc:hibernation', 'proc:molt', 'proc:spawning');
DELETE FROM rita_process_rule WHERE process IN ('proc:seasonal_life_response', 'proc:leaf_fall', 'proc:hibernation', 'proc:molt', 'proc:spawning');
DELETE FROM rita_process_trigger WHERE process IN ('proc:seasonal_life_response', 'proc:leaf_fall', 'proc:hibernation', 'proc:molt', 'proc:spawning');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2eco/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2eco/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2eco/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk2eco/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2eco/30';

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:seasonal_cues', 'сезонные сигналы', 'response = f(day_length, temperature)',
   'сезонные состояния и сроки процессов живых организмов зависят от длины дня и температуры; источник: Campbell Biology, разделы «Animal Behavior» и «Plant Responses to Signals»',
   'world:dynamics/dk2eco/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:seasonal_cues', 1, 'obj:day', 'day_length', 'с', 'world:dynamics/dk2eco/30'),
  ('law:seasonal_cues', 2, 'obj:temperature', 'temperature', '°C', 'world:dynamics/dk2eco/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:seasonal_life_response', 'сезонный ответ живой природы', 'life',
   'живые организмы меняют состояние и поведение в течение года под действием сезонных изменений длины дня и температуры',
   'world:dynamics/dk2eco/30'),
  ('proc:leaf_fall', 'листопад', 'life',
   'дерево сезонно отделяет листья перед неблагоприятным периодом; процесс уменьшает потери воды и прекращается с наступлением нового периода роста',
   'world:dynamics/dk2eco/30'),
  ('proc:hibernation', 'спячка', 'life',
   'животное переходит в длительное состояние покоя в неблагоприятный сезон, а затем возвращается к активности',
   'world:dynamics/dk2eco/30'),
  ('proc:molt', 'сезонная линька', 'life',
   'животное заменяет старый покров новым в сезонный период роста и обновления',
   'world:dynamics/dk2eco/30'),
  ('proc:spawning', 'нерест', 'life',
   'рыбы переходят к размножению и выпускают половые продукты в подходящей водной среде в сезонный период',
   'world:dynamics/dk2eco/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:seasonal_life_response', 'object', 'obj:organism', 'живой организм'),
  ('proc:seasonal_life_response', 'medium', 'obj:season', 'сезон'),
  ('proc:leaf_fall', 'object', 'obj:tree', 'дерево'),
  ('proc:leaf_fall', 'tool', 'obj:leaf', 'лист'),
  ('proc:hibernation', 'object', 'obj:animal', 'животное'),
  ('proc:molt', 'object', 'obj:animal', 'животное'),
  ('proc:spawning', 'object', 'obj:fish', 'рыба'),
  ('proc:spawning', 'medium', 'obj:water_body', 'водоём');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:seasonal_life_response', 'is_a', 'proc:a_lifecycle', 'сезонные состояния повторяются в жизненном цикле', 'world:dynamics/dk2eco/30'),
  ('proc:seasonal_life_response', 'is_a', 'proc:a_cycle', 'сезонные изменения возвращаются с годовым циклом', 'world:dynamics/dk2eco/30'),
  ('proc:seasonal_life_response', 'law', 'law:seasonal_cues', 'длина дня и температура служат сезонными сигналами', 'world:dynamics/dk2eco/30'),
  ('proc:seasonal_life_response', 'causes', 'proc:leaf_fall', 'осеннее сокращение светового дня и охлаждение могут запускать листопад', 'world:dynamics/dk2eco/30'),
  ('proc:seasonal_life_response', 'causes', 'proc:hibernation', 'сезонные изменения условий могут запускать спячку', 'world:dynamics/dk2eco/30'),
  ('proc:seasonal_life_response', 'causes', 'proc:molt', 'сезонный ритм может запускать линьку', 'world:dynamics/dk2eco/30'),
  ('proc:seasonal_life_response', 'causes', 'proc:spawning', 'сезонные сигналы могут запускать нерест', 'world:dynamics/dk2eco/30'),
  ('proc:seasonal_life_response', 'enables', 'proc:season_cycle', 'сезонный цикл создаёт повторяющийся порядок условий для живых организмов', 'world:dynamics/dk2eco/30'),
  ('proc:leaf_fall', 'is_a', 'proc:a_change', 'состояние дерева и его листьев меняется', 'world:dynamics/dk2eco/30'),
  ('proc:leaf_fall', 'part_of', 'proc:seasonal_life_response', NULL, 'world:dynamics/dk2eco/30'),
  ('proc:hibernation', 'is_a', 'proc:a_lifecycle', 'спячка является повторяющейся стадией жизненного цикла', 'world:dynamics/dk2eco/30'),
  ('proc:hibernation', 'part_of', 'proc:seasonal_life_response', NULL, 'world:dynamics/dk2eco/30'),
  ('proc:hibernation', 'opposite', 'proc:seasonal_life_response', 'активный сезонный ответ противоположен входу в покой', 'world:dynamics/dk2eco/30'),
  ('proc:molt', 'is_a', 'proc:a_transformation', 'старый покров заменяется новым', 'world:dynamics/dk2eco/30'),
  ('proc:molt', 'part_of', 'proc:seasonal_life_response', NULL, 'world:dynamics/dk2eco/30'),
  ('proc:spawning', 'is_a', 'proc:a_lifecycle', 'нерест связан с воспроизводством поколения', 'world:dynamics/dk2eco/30'),
  ('proc:spawning', 'part_of', 'proc:seasonal_life_response', NULL, 'world:dynamics/dk2eco/30'),
  ('proc:season_cycle', 'causes', 'proc:seasonal_life_response', 'смена сезона меняет длину дня и температуру среды', 'world:dynamics/dk2eco/30'),
  ('proc:migration', 'part_of', 'proc:seasonal_life_response', 'миграция птиц и рыб часто приурочена к сезонному циклу', 'world:dynamics/dk2eco/30'),
  ('proc:plant_flowering', 'part_of', 'proc:seasonal_life_response', 'цветение растения может быть сезонной стадией', 'world:dynamics/dk2eco/30'),
  ('proc:bird_lifecycle', 'enables', 'proc:seasonal_life_response', 'жизненный цикл птицы включает сезонно повторяющиеся состояния', 'world:dynamics/dk2eco/30'),
  ('proc:seasonal_life_response', 'concept', 'obj:season', 'сезон задаёт общий порядок сезонных изменений', 'world:dynamics/dk2eco/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:seasonal_life_response', 'proc:a_lifecycle', 'object.q', 'medium.q', 'world:dynamics/dk2eco/30'),
  ('proc:leaf_fall', 'proc:a_change', 'object.q', 'tool.q', 'world:dynamics/dk2eco/30'),
  ('proc:hibernation', 'proc:a_lifecycle', 'object.q', 'object.q', 'world:dynamics/dk2eco/30'),
  ('proc:molt', 'proc:a_transformation', 'object.q', 'object.q', 'world:dynamics/dk2eco/30'),
  ('proc:spawning', 'proc:a_lifecycle', 'object.q', 'object.q', 'world:dynamics/dk2eco/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:tree', 'с листьями', 'без листьев', 'proc:leaf_fall', 'осень сократила длину дня и температура снизилась', '', 1, 'world:dynamics/dk2eco/30'),
  ('obj:animal', 'активный', 'спящий', 'proc:hibernation', 'холодный сезон и сокращение доступной пищи сделали покой выгодным', '', 1, 'world:dynamics/dk2eco/30'),
  ('obj:animal', 'со старым покровом', 'с новым покровом', 'proc:molt', 'сезонный рост требует заменить старый покров', '', 1, 'world:dynamics/dk2eco/30'),
  ('obj:fish', 'не нерестящийся', 'нерестящийся', 'proc:spawning', 'длина дня и температура воды достигли сезонных условий нереста', '', 1, 'world:dynamics/dk2eco/30'),
  ('obj:fish', 'нерестящийся', 'не нерестящийся', 'proc:spawning', 'сезон нереста завершился и условия изменились', '', 1, 'world:dynamics/dk2eco/30');
