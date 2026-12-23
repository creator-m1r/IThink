-- Динамика тела ребёнка: рост, смена зубов, развитие речи и ходьбы.
-- Численные возрастные нормы не задаются: они зависят от источника, пола,
-- индивидуального развития и конкретной величины; сцена принимает их явно.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2body/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2body/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2body/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2body/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2body/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2body/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2body/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:child_growth', 'proc:tooth_replacement',
  'proc:speech_development', 'proc:walking_development'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:child_growth', 'proc:tooth_replacement',
  'proc:speech_development', 'proc:walking_development'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:child_growth', 'proc:tooth_replacement',
  'proc:speech_development', 'proc:walking_development'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:child_growth', 'object', 'рост', '', 'ребёнок:gen_sg', 'm', 'kb', 'world:dynamics/dk2body/20', 'kb', 'рост ребёнка — увеличение размеров тела ребёнка в ходе развития'),
  ('obj:tooth_replacement', 'object', 'смена', '', 'зуб:gen_pl', 'f', 'kb', 'world:dynamics/dk2body/20', 'kb', 'смена зубов — последовательная замена молочных зубов постоянными'),
  ('obj:speech_development', 'object', 'развитие', '', 'речь:gen_sg', 'n', 'kb', 'world:dynamics/dk2body/20', 'kb', 'развитие речи — освоение ребёнком звуков, слов и грамматических средств языка'),
  ('obj:walking_development', 'object', 'развитие', '', 'ходьба:gen_sg', 'n', 'kb', 'world:dynamics/dk2body/20', 'kb', 'развитие ходьбы — переход ребёнка от освоения самостоятельных шагов к устойчивому перемещению');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:child_growth', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2body/20', 'kb'),
  ('obj:tooth_replacement', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2body/20', 'kb'),
  ('obj:speech_development', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2body/20', 'kb'),
  ('obj:walking_development', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2body/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:child_growth', 1, 'essential', 'is_a', 'obj:process', 'рост ребёнка — процесс увеличения размеров тела ребёнка в ходе развития', 'world:dynamics/dk2body/20'),
  ('obj:tooth_replacement', 1, 'essential', 'is_a', 'obj:process', 'смена зубов — процесс последовательной замены молочных зубов постоянными', 'world:dynamics/dk2body/20'),
  ('obj:speech_development', 1, 'essential', 'is_a', 'obj:process', 'развитие речи — процесс освоения ребёнком звуков, слов и грамматических средств языка', 'world:dynamics/dk2body/20'),
  ('obj:walking_development', 1, 'essential', 'is_a', 'obj:process', 'развитие ходьбы — процесс освоения ребёнком самостоятельного и устойчивого перемещения', 'world:dynamics/dk2body/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:child_growth', 'рост ребёнка', 'life', 'тело ребёнка изменяется в размерах и пропорциях по мере развития; конкретные возрастные величины задаются источником или сценой', 'world:dynamics/dk2body/20'),
  ('proc:tooth_replacement', 'смена зубов', 'life', 'молочные зубы последовательно сменяются постоянными в ходе развития ребёнка; сроки зависят от индивидуального развития', 'world:dynamics/dk2body/20'),
  ('proc:speech_development', 'развитие речи', 'life', 'ребёнок последовательно осваивает звуковую, словарную и грамматическую стороны речи', 'world:dynamics/dk2body/20'),
  ('proc:walking_development', 'развитие ходьбы', 'life', 'ребёнок осваивает самостоятельные шаги и постепенно делает ходьбу устойчивым способом перемещения', 'world:dynamics/dk2body/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:child_growth', 'object', 'obj:child', 'ребёнок'),
  ('proc:tooth_replacement', 'object', 'obj:tooth', 'зубы ребёнка'),
  ('proc:speech_development', 'object', 'obj:child', 'ребёнок'),
  ('proc:walking_development', 'object', 'obj:child', 'ребёнок');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:child_growth', 'is_a', 'proc:development', 'рост ребёнка — телесная часть развития человека', 'world:dynamics/dk2body/20'),
  ('proc:child_growth', 'part_of', 'proc:human_lifecycle', 'рост ребёнка проходит в стадиях детства человека', 'world:dynamics/dk2body/20'),
  ('proc:child_growth', 'concept', 'obj:child_growth', NULL, 'world:dynamics/dk2body/20'),
  ('proc:child_growth', 'enables', 'proc:speech_development', 'созревание организма создаёт основу для дальнейшего развития речи', 'world:dynamics/dk2body/20'),
  ('proc:child_growth', 'enables', 'proc:walking_development', 'созревание тела создаёт основу для освоения ходьбы', 'world:dynamics/dk2body/20'),
  ('proc:tooth_replacement', 'is_a', 'proc:development', 'смена зубов — телесное изменение в развитии человека', 'world:dynamics/dk2body/20'),
  ('proc:tooth_replacement', 'is_a', 'proc:a_transformation', 'зубной ряд переходит от молочных зубов к постоянным', 'world:dynamics/dk2body/20'),
  ('proc:tooth_replacement', 'part_of', 'proc:human_lifecycle', 'смена зубов является стадией жизненного цикла человека', 'world:dynamics/dk2body/20'),
  ('proc:tooth_replacement', 'concept', 'obj:tooth_replacement', NULL, 'world:dynamics/dk2body/20'),
  ('proc:speech_development', 'is_a', 'proc:development', 'речь усложняется по мере развития ребёнка', 'world:dynamics/dk2body/20'),
  ('proc:speech_development', 'part_of', 'proc:human_lifecycle', 'развитие речи является стадией жизненного цикла человека', 'world:dynamics/dk2body/20'),
  ('proc:speech_development', 'concept', 'obj:speech_development', NULL, 'world:dynamics/dk2body/20'),
  ('proc:speech_development', 'enables', 'proc:education', 'освоенная речь делает возможным участие в обучении', 'world:dynamics/dk2body/20'),
  ('proc:walking_development', 'is_a', 'proc:development', 'ходьба осваивается как двигательный навык ребёнка', 'world:dynamics/dk2body/20'),
  ('proc:walking_development', 'is_a', 'proc:a_motion', 'результатом становится самостоятельное перемещение тела', 'world:dynamics/dk2body/20'),
  ('proc:walking_development', 'part_of', 'proc:human_lifecycle', 'развитие ходьбы является стадией жизненного цикла человека', 'world:dynamics/dk2body/20'),
  ('proc:walking_development', 'concept', 'obj:walking_development', NULL, 'world:dynamics/dk2body/20'),
  ('proc:walking_development', 'enables', 'proc:walking', 'освоение навыка делает возможной обычную ходьбу', 'world:dynamics/dk2body/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:child_growth', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dk2body/20'),
  ('proc:speech_development', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dk2body/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:human', 'младенец', 'ребёнок', 'proc:human_lifecycle', 'человек завершил младенческую стадию и перешёл к детству', '', 0, 'world:dynamics/dk2body/20'),
  ('obj:human', 'ребёнок', 'подросток', 'proc:human_lifecycle', 'человек завершил детскую стадию и вступил в подростковый период', '', 0, 'world:dynamics/dk2body/20'),
  ('obj:child', 'без самостоятельной ходьбы', 'идущий', 'proc:walking_development', 'ребёнок освоил самостоятельные шаги', '', 1, 'world:dynamics/dk2body/20'),
  ('obj:child', 'предречевой', 'говорящий', 'proc:speech_development', 'ребёнок начал использовать речь для общения', '', 0, 'world:dynamics/dk2body/20'),
  ('obj:tooth', 'молочный', 'постоянный', 'proc:tooth_replacement', 'молочный зуб сменился постоянным зубом', '', 0, 'world:dynamics/dk2body/20');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:human_lifecycle', 'causes', 'proc:child_growth', 'стадии жизненного цикла включают рост ребёнка', 'world:dynamics/dk2body/20'),
  ('proc:human_lifecycle', 'causes', 'proc:tooth_replacement', 'детские стадии жизненного цикла включают смену зубов', 'world:dynamics/dk2body/20'),
  ('proc:human_lifecycle', 'causes', 'proc:speech_development', 'детские стадии жизненного цикла включают развитие речи', 'world:dynamics/dk2body/20'),
  ('proc:human_lifecycle', 'causes', 'proc:walking_development', 'детские стадии жизненного цикла включают развитие ходьбы', 'world:dynamics/dk2body/20');
