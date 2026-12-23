-- Круговороты углерода, азота и кислорода в экосистеме.
-- Источники: Campbell Biology, разделы о круговоротах веществ;
-- учебник биологии, раздел «Биосфера и круговороты веществ».

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2eco/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2eco/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2eco/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2eco/20';
DELETE FROM rita_process_role WHERE process IN ('proc:carbon_cycle', 'proc:nitrogen_cycle', 'proc:oxygen_cycle');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2eco/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2eco/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2eco/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk2eco/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2eco/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:oxygen_cycle', 'object', 'круговорот', 'кислородный', '', 'm', 'kb', 'world:dynamics/dk2eco/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:oxygen_cycle', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk2eco/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:oxygen_cycle', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'кислородный круговорот — перемещение кислорода между атмосферой, водой, живыми организмами и веществами среды', 'world:dynamics/dk2eco/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:carbon_cycle', 'круговорот углерода', 'chemical', 'углерод переходит между атмосферой, живыми организмами, почвой, водой и горными породами; процессы фотосинтеза, дыхания, разложения и горения возвращают его в разные формы', 'world:dynamics/dk2eco/20'),
  ('proc:nitrogen_cycle', 'круговорот азота', 'chemical', 'азот переходит между атмосферой, почвой, водой и живыми организмами; разложение возвращает соединения азота в среду, а организмы включают их в вещество тела', 'world:dynamics/dk2eco/20'),
  ('proc:oxygen_cycle', 'круговорот кислорода', 'chemical', 'кислород переходит между атмосферой, водой, живыми организмами и веществами среды; фотосинтез выделяет кислород, дыхание и горение его потребляют', 'world:dynamics/dk2eco/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:carbon_cycle', 'object', 'obj:carbon', 'углерод'),
  ('proc:carbon_cycle', 'medium', 'obj:ecosystem', 'экосистема'),
  ('proc:nitrogen_cycle', 'object', 'obj:nitrogen', 'азот'),
  ('proc:nitrogen_cycle', 'medium', 'obj:ecosystem', 'экосистема'),
  ('proc:oxygen_cycle', 'object', 'obj:oxygen', 'кислород'),
  ('proc:oxygen_cycle', 'medium', 'obj:ecosystem', 'экосистема');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:carbon_cycle', 'is_a', 'proc:nutrient_cycle', 'углеродный круговорот — частный круговорот вещества', 'world:dynamics/dk2eco/20'),
  ('proc:carbon_cycle', 'is_a', 'proc:a_cycle', 'стадии возвращают углерод в доступные формы', 'world:dynamics/dk2eco/20'),
  ('proc:carbon_cycle', 'concept', 'obj:carbon_cycle', NULL, 'world:dynamics/dk2eco/20'),
  ('proc:carbon_cycle', 'law', 'law:mass_conservation', 'углерод не исчезает, а переходит между резервуарами и соединениями', 'world:dynamics/dk2eco/20'),
  ('proc:carbon_cycle', 'part_of', 'proc:nutrient_cycle', 'углеродный круговорот является круговоротом вещества', 'world:dynamics/dk2eco/20'),
  ('proc:carbon_cycle', 'causes', 'proc:photosynthesis', 'круговорот включает включение углерода в органическое вещество при фотосинтезе', 'world:dynamics/dk2eco/20'),
  ('proc:photosynthesis', 'part_of', 'proc:carbon_cycle', 'фотосинтез связывает углерод углекислого газа в органическом веществе', 'world:dynamics/dk2eco/20'),
  ('proc:respiration', 'part_of', 'proc:carbon_cycle', 'дыхание возвращает углерод органического вещества в углекислый газ', 'world:dynamics/dk2eco/20'),
  ('proc:decomposition', 'part_of', 'proc:carbon_cycle', 'разложение возвращает углерод из мёртвого вещества в среду', 'world:dynamics/dk2eco/20'),
  ('proc:combustion', 'part_of', 'proc:carbon_cycle', 'горение возвращает углерод горючего в продукты горения', 'world:dynamics/dk2eco/20'),
  ('proc:respiration', 'causes', 'proc:photosynthesis', 'углекислый газ дыхания становится исходным веществом фотосинтеза', 'world:dynamics/dk2eco/20'),
  ('proc:decomposition', 'enables', 'proc:photosynthesis', 'разложение возвращает вещества в среду, откуда их использует живое', 'world:dynamics/dk2eco/20'),
  ('proc:combustion', 'causes', 'proc:photosynthesis', 'углекислый газ продуктов горения может быть использован фотосинтезом', 'world:dynamics/dk2eco/20'),

  ('proc:nitrogen_cycle', 'is_a', 'proc:nutrient_cycle', 'азотный круговорот — частный круговорот вещества', 'world:dynamics/dk2eco/20'),
  ('proc:nitrogen_cycle', 'is_a', 'proc:a_cycle', 'стадии возвращают азот в доступные формы', 'world:dynamics/dk2eco/20'),
  ('proc:nitrogen_cycle', 'concept', 'obj:nitrogen_cycle', NULL, 'world:dynamics/dk2eco/20'),
  ('proc:nitrogen_cycle', 'law', 'law:mass_conservation', 'атомы азота переходят между соединениями и резервуарами', 'world:dynamics/dk2eco/20'),
  ('proc:nitrogen_cycle', 'part_of', 'proc:nutrient_cycle', 'азотный круговорот является круговоротом вещества', 'world:dynamics/dk2eco/20'),
  ('proc:decomposition', 'part_of', 'proc:nitrogen_cycle', 'разложение возвращает соединения азота из органического вещества в почву', 'world:dynamics/dk2eco/20'),
  ('proc:photosynthesis', 'enables', 'proc:nitrogen_cycle', 'растительный рост включает усвоение доступных соединений азота', 'world:dynamics/dk2eco/20'),
  ('proc:nitrogen_cycle', 'causes', 'proc:decomposition', 'круговорот включает возврат азота при разложении органического вещества', 'world:dynamics/dk2eco/20'),

  ('proc:oxygen_cycle', 'is_a', 'proc:nutrient_cycle', 'кислородный круговорот — частный круговорот вещества', 'world:dynamics/dk2eco/20'),
  ('proc:oxygen_cycle', 'is_a', 'proc:a_cycle', 'стадии возвращают кислород в доступную форму', 'world:dynamics/dk2eco/20'),
  ('proc:oxygen_cycle', 'concept', 'obj:oxygen_cycle', NULL, 'world:dynamics/dk2eco/20'),
  ('proc:oxygen_cycle', 'law', 'law:mass_conservation', 'кислород переходит между молекулами и резервуарами, не исчезая', 'world:dynamics/dk2eco/20'),
  ('proc:oxygen_cycle', 'part_of', 'proc:nutrient_cycle', 'кислородный круговорот является круговоротом вещества', 'world:dynamics/dk2eco/20'),
  ('proc:photosynthesis', 'part_of', 'proc:oxygen_cycle', 'фотосинтез выделяет кислород в среду', 'world:dynamics/dk2eco/20'),
  ('proc:respiration', 'part_of', 'proc:oxygen_cycle', 'дыхание потребляет кислород и образует углекислый газ', 'world:dynamics/dk2eco/20'),
  ('proc:combustion', 'part_of', 'proc:oxygen_cycle', 'горение потребляет кислород как окислитель', 'world:dynamics/dk2eco/20'),
  ('proc:photosynthesis', 'causes', 'proc:respiration', 'выделенный кислород делает аэробное дыхание возможным', 'world:dynamics/dk2eco/20'),
  ('proc:respiration', 'enables', 'proc:photosynthesis', 'углекислый газ дыхания является исходным веществом фотосинтеза', 'world:dynamics/dk2eco/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:carbon_cycle', 'proc:a_cycle', 'object.q', 'object.q', 'world:dynamics/dk2eco/20'),
  ('proc:nitrogen_cycle', 'proc:a_cycle', 'object.q', 'object.q', 'world:dynamics/dk2eco/20'),
  ('proc:oxygen_cycle', 'proc:a_cycle', 'object.q', 'object.q', 'world:dynamics/dk2eco/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:carbon', 'неорганический', 'органический', 'proc:photosynthesis', 'углерод углекислого газа включён растением в органическое вещество', '', 1, 'world:dynamics/dk2eco/20'),
  ('obj:carbon', 'органический', 'неорганический', 'proc:respiration', 'углерод органического вещества возвращён в углекислый газ при дыхании', '', 1, 'world:dynamics/dk2eco/20'),
  ('obj:nitrogen', 'органический', 'неорганический', 'proc:decomposition', 'азот органического вещества возвращён в соединения среды при разложении', '', 1, 'world:dynamics/dk2eco/20'),
  ('obj:oxygen', 'связанный', 'свободный', 'proc:photosynthesis', 'кислород выделен фотосинтезом в атмосферу или воду', '', 1, 'world:dynamics/dk2eco/20'),
  ('obj:oxygen', 'свободный', 'связанный', 'proc:respiration', 'кислород потреблён при дыхании и вошёл в продукты обмена', '', 1, 'world:dynamics/dk2eco/20');
