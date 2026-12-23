-- Басня и притча: сюжетная схема «ситуация → поступок → следствие → мораль».
-- Источник литературного описания: учебник литературы, 5–9 класс; связь
-- «Стрекозы и муравья» с трудом и запасом — смысловой разбор сюжета.
-- Метка строк: world:dynamics/dk2story/30.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2story/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2story/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2story/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2story/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2story/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2story/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2story/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:story_fable', 'proc:story_parable', 'proc:story_situation',
  'proc:story_action', 'proc:story_consequence', 'proc:story_moral',
  'proc:story_greed'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:story_fable', 'proc:story_parable', 'proc:story_situation',
  'proc:story_action', 'proc:story_consequence', 'proc:story_moral',
  'proc:story_greed'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:story_fable', 'proc:story_parable', 'proc:story_situation',
  'proc:story_action', 'proc:story_consequence', 'proc:story_moral',
  'proc:story_greed'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:story_fable', 'proc:story_parable', 'proc:story_situation',
  'proc:story_action', 'proc:story_consequence', 'proc:story_moral',
  'proc:story_greed'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:parable', 'object', 'притча', '', '', 'f', 'kb', 'world:dynamics/dk2story/30', 'kb', NULL),
  ('obj:story_situation', 'object', 'ситуация', 'сюжетная', '', 'f', 'kb', 'world:dynamics/dk2story/30', 'kb', NULL),
  ('obj:story_action', 'object', 'поступок', 'сюжетный', '', 'm', 'kb', 'world:dynamics/dk2story/30', 'kb', NULL),
  ('obj:story_moral', 'object', 'мораль', '', '', 'f', 'kb', 'world:dynamics/dk2story/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:parable', 'is_a', 'obj:literary_genre', NULL, 1, 'kb', 'world:dynamics/dk2story/30', 'kb'),
  ('obj:story_situation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dynamics/dk2story/30', 'kb'),
  ('obj:story_action', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dynamics/dk2story/30', 'kb'),
  ('obj:story_moral', 'is_a', 'obj:conclusion', NULL, 1, 'kb', 'world:dynamics/dk2story/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:parable', 1, 'essential', 'is_a', 'obj:literary_genre', 'притча — краткое повествовательное произведение с нравственным смыслом, выраженным через образный случай', 'world:dynamics/dk2story/30 — учебник литературы, 5–9 класс'),
  ('obj:story_situation', 1, 'essential', 'is_a', 'obj:notion', 'сюжетная ситуация — исходное положение действующих лиц, в котором возникает возможность выбора', 'world:dynamics/dk2story/30 — учебник литературы, 5–9 класс'),
  ('obj:story_action', 1, 'essential', 'is_a', 'obj:notion', 'сюжетный поступок — действие персонажа, выражающее его выбор в ситуации', 'world:dynamics/dk2story/30 — учебник литературы, 5–9 класс'),
  ('obj:story_moral', 1, 'essential', 'is_a', 'obj:conclusion', 'мораль — нравственный вывод, обобщающий смысл изображённого случая', 'world:dynamics/dk2story/30 — учебник литературы, 5–9 класс');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:story_fable', 'сюжет басни', 'social', 'басня разворачивает образную ситуацию, поступок персонажа, его следствие и нравственный вывод', 'world:dynamics/dk2story/30'),
  ('proc:story_parable', 'сюжет притчи', 'social', 'притча ведёт от образной ситуации и поступка к следствию, которое раскрывает нравственный смысл', 'world:dynamics/dk2story/30'),
  ('proc:story_situation', 'сюжетная ситуация', 'social', 'действующие лица оказываются в положении, где их выбор становится значимым', 'world:dynamics/dk2story/30'),
  ('proc:story_action', 'сюжетный поступок', 'social', 'персонаж совершает поступок, который раскрывает его выбор и запускает дальнейшее развитие сюжета', 'world:dynamics/dk2story/30'),
  ('proc:story_consequence', 'сюжетное следствие', 'social', 'поступок приводит к изменению положения персонажа или доступного ему результата', 'world:dynamics/dk2story/30'),
  ('proc:story_moral', 'нравственный вывод', 'social', 'итог сюжета обобщает связь между поступком и его следствием как мораль', 'world:dynamics/dk2story/30'),
  ('proc:story_greed', 'жадность в сюжете', 'social', 'жадный выбор направляет действие на присвоение и может привести к утрате имеющегося', 'world:dynamics/dk2story/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:story_fable', 'work', 'obj:fable', 'басня'),
  ('proc:story_fable', 'personage', 'obj:personage', 'персонаж'),
  ('proc:story_parable', 'work', 'obj:parable', 'притча'),
  ('proc:story_parable', 'personage', 'obj:personage', 'персонаж'),
  ('proc:story_situation', 'personage', 'obj:personage', 'персонаж ситуации'),
  ('proc:story_action', 'agent', 'obj:personage', 'действующий персонаж'),
  ('proc:story_consequence', 'agent', 'obj:personage', 'персонаж, испытывающий следствие'),
  ('proc:story_moral', 'work', 'obj:literary_genre', 'произведение'),
  ('proc:story_greed', 'agent', 'obj:personage', 'жадный персонаж');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:story_fable', 'is_a', 'proc:a_lifecycle', 'сюжет проходит через последовательные стадии и завершается выводом', 'world:dynamics/dk2story/30'),
  ('proc:story_fable', 'concept', 'obj:fable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_fable', 'event', 'ev:lit_fable_ends_moral', 'басня заканчивается моралью', 'world:dynamics/dk2story/30'),
  ('proc:story_parable', 'is_a', 'proc:a_lifecycle', 'сюжет проходит через последовательные стадии образного случая', 'world:dynamics/dk2story/30'),
  ('proc:story_parable', 'concept', 'obj:parable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_situation', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_situation', 'part_of', 'proc:story_fable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_situation', 'part_of', 'proc:story_parable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_situation', 'concept', 'obj:story_situation', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_action', 'is_a', 'proc:a_interaction', 'поступок изменяет положение действующих лиц', 'world:dynamics/dk2story/30'),
  ('proc:story_action', 'part_of', 'proc:story_fable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_action', 'part_of', 'proc:story_parable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_action', 'concept', 'obj:story_action', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_consequence', 'is_a', 'proc:a_change', 'следствие меняет положение персонажа', 'world:dynamics/dk2story/30'),
  ('proc:story_consequence', 'part_of', 'proc:story_fable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_consequence', 'part_of', 'proc:story_parable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_consequence', 'concept', 'obj:consequence', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_moral', 'is_a', 'proc:a_transformation', 'частный случай превращается в обобщённое знание', 'world:dynamics/dk2story/30'),
  ('proc:story_moral', 'part_of', 'proc:story_fable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_moral', 'part_of', 'proc:story_parable', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_moral', 'concept', 'obj:story_moral', NULL, 'world:dynamics/dk2story/30'),
  ('proc:story_greed', 'is_a', 'proc:a_interaction', 'жадный выбор направляет действие на присвоение', 'world:dynamics/dk2story/30'),
  ('proc:story_greed', 'causes', 'proc:a_depletion', 'жадное присвоение может уменьшить доступный запас', 'world:dynamics/dk2story/30'),
  ('proc:labor', 'causes', 'proc:a_accumulation', 'труд может создавать и накапливать запас; связь используется в сюжете о Стрекозе и Муравье', 'world:dynamics/dk2story/30'),
  ('proc:story_situation', 'causes', 'proc:story_action', 'ситуация ставит персонажа перед выбором', 'world:dynamics/dk2story/30'),
  ('proc:story_action', 'causes', 'proc:story_consequence', 'поступок вызывает следствие', 'world:dynamics/dk2story/30'),
  ('proc:story_consequence', 'enables', 'proc:story_moral', 'следствие делает нравственный вывод осмысленным', 'world:dynamics/dk2story/30'),
  ('proc:story_action', 'opposite', 'proc:story_moral', 'поступок является частным действием, мораль — его обобщением', 'world:dynamics/dk2story/30');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:story_situation', 'оказаться'), ('proc:story_situation', 'попасть'), ('proc:story_situation', 'жить'),
  ('proc:story_action', 'поступить'), ('proc:story_action', 'делать'), ('proc:story_action', 'сделать'), ('proc:story_action', 'выбирать'),
  ('proc:story_consequence', 'привести'), ('proc:story_consequence', 'потерять'), ('proc:story_consequence', 'получить'), ('proc:story_consequence', 'лишиться'),
  ('proc:story_moral', 'учить'), ('proc:story_moral', 'показывать'), ('proc:story_moral', 'заканчивать'), ('proc:story_moral', 'завершать'),
  ('proc:story_greed', 'жадничать'), ('proc:story_greed', 'захватывать'), ('proc:story_greed', 'присваивать');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:personage', 'в ситуации', 'совершивший поступок', 'proc:story_action', 'персонаж сделал выбор в исходной ситуации', '', 0, 'world:dynamics/dk2story/30'),
  ('obj:personage', 'совершивший поступок', 'испытывающий следствие', 'proc:story_consequence', 'поступок изменил положение персонажа', '', 0, 'world:dynamics/dk2story/30'),
  ('obj:fable', 'без морали', 'с моралью', 'proc:story_moral', 'сюжет завершился нравственным выводом', '', 0, 'world:dynamics/dk2story/30'),
  ('obj:parable', 'без морали', 'с моралью', 'proc:story_moral', 'сюжет завершился нравственным выводом', '', 0, 'world:dynamics/dk2story/30');
