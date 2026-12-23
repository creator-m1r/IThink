DELETE FROM rita_process WHERE source = 'world:dynamics/dk3chem/30';
DELETE FROM rita_process_role WHERE process IN ('proc:lime_slaking', 'proc:lime_hydration', 'proc:cement_hardening', 'proc:cement_hydration', 'proc:photochemical_reaction', 'proc:photochemical_activation', 'proc:silver_tarnishing', 'proc:candle_burning');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3chem/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3chem/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3chem/30';
DELETE FROM rita_process_verb WHERE process IN ('proc:lime_slaking', 'proc:lime_hydration', 'proc:cement_hardening', 'proc:cement_hydration', 'proc:photochemical_reaction', 'proc:photochemical_activation', 'proc:silver_tarnishing', 'proc:candle_burning');
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3chem/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3chem/30';
DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3chem/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3chem/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3chem/30';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3chem/30';

-- Качественные процессы: численные скорости и температуры не заданы без состава,
-- влажности, доступа воздуха и иных условий конкретного опыта.

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:lime_slaking', 'object', 'гашение', '', 'известь:gen_sg', 'n', 'kb', 'world:dynamics/dk3chem/30', 'kb', NULL),
  ('obj:cement_hardening', 'object', 'твердение', '', 'цемент:gen_sg', 'n', 'kb', 'world:dynamics/dk3chem/30', 'kb', NULL),
  ('obj:photochemical_reaction', 'object', 'реакция', 'фотохимическая', '', 'f', 'kb', 'world:dynamics/dk3chem/30', 'kb', NULL),
  ('obj:silver_tarnishing', 'object', 'потемнение', '', 'серебро:gen_sg', 'n', 'kb', 'world:dynamics/dk3chem/30', 'kb', NULL),
  ('obj:candle_burning', 'object', 'горение', '', 'свеча:gen_sg', 'n', 'kb', 'world:dynamics/dk3chem/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lime_slaking', 'is_a', 'obj:chemical_reaction', NULL, 1, 'kb', 'world:dynamics/dk3chem/30', 'kb'),
  ('obj:cement_hardening', 'is_a', 'obj:chemical_reaction', NULL, 1, 'kb', 'world:dynamics/dk3chem/30', 'kb'),
  ('obj:photochemical_reaction', 'is_a', 'obj:chemical_reaction', NULL, 1, 'kb', 'world:dynamics/dk3chem/30', 'kb'),
  ('obj:silver_tarnishing', 'is_a', 'obj:chemical_reaction', NULL, 1, 'kb', 'world:dynamics/dk3chem/30', 'kb'),
  ('obj:candle_burning', 'is_a', 'obj:combustion', NULL, 1, 'kb', 'world:dynamics/dk3chem/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lime_slaking', 1, 'essential', 'is_a', 'obj:chemical_reaction', 'гашение извести — химическая реакция оксида кальция с водой с образованием гидроксида кальция и выделением теплоты', 'world:dynamics/dk3chem/30 — учебник химии, раздел «Оксиды и основания»'),
  ('obj:cement_hardening', 1, 'essential', 'is_a', 'obj:chemical_reaction', 'твердение цемента — последовательное взаимодействие компонентов цемента с водой, при котором образуется прочная связанная структура', 'world:dynamics/dk3chem/30 — Encyclopaedia Britannica, статья «cement»'),
  ('obj:photochemical_reaction', 1, 'essential', 'is_a', 'obj:chemical_reaction', 'фотохимическая реакция — химическая реакция, вызываемая поглощением света веществом', 'world:dynamics/dk3chem/30 — ИЮПАК Gold Book, статья «photochemical reaction»'),
  ('obj:silver_tarnishing', 1, 'essential', 'is_a', 'obj:chemical_reaction', 'потемнение серебра — образование на поверхности серебра тёмного продукта взаимодействия с веществами окружающей среды', 'world:dynamics/dk3chem/30 — Encyclopaedia Britannica, статья «tarnish»'),
  ('obj:candle_burning', 1, 'essential', 'is_a', 'obj:combustion', 'горение свечи — горение паров воска у фитиля с выделением теплоты и света', 'world:dynamics/dk3chem/30 — учебник химии, раздел «Горение»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:lime_slaking', 'world:dynamics/dk3chem/30'),
  ('dom:science.chemistry', 'obj:cement_hardening', 'world:dynamics/dk3chem/30'),
  ('dom:science.chemistry', 'obj:photochemical_reaction', 'world:dynamics/dk3chem/30'),
  ('dom:science.chemistry', 'obj:silver_tarnishing', 'world:dynamics/dk3chem/30'),
  ('dom:science.chemistry', 'obj:candle_burning', 'world:dynamics/dk3chem/30');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:lime_hydration', 'гидратация негашёной извести', 'CaO + H2O -> Ca(OH)2 + heat', 'Оксид кальция реагирует с водой с образованием гидроксида кальция и выделением теплоты. Источник: учебник химии, раздел «Оксиды и основания».', 'world:dynamics/dk3chem/30'),
  ('law:cement_hydration', 'гидратация цемента', 'cement_components + H2O -> hydrates + heat', 'Твердение цемента связано с гидратацией его минеральных компонентов и образованием гидратов; состав и скорость зависят от вида цемента и условий. Источник: Encyclopaedia Britannica, «cement»; Portland Cement Association, «Hydration of Portland Cement».', 'world:dynamics/dk3chem/30'),
  ('law:photochemical_activation', 'фотохимическое возбуждение', 'substance + light -> excited_substance', 'Фотохимическая реакция начинается после поглощения света реагирующим веществом; энергия фотона переводит его в возбуждённое состояние. Источник: ИЮПАК Gold Book, «photochemical reaction» и «photochemical process».', 'world:dynamics/dk3chem/30'),
  ('law:silver_tarnishing', 'потускнение серебра', 'silver + reactive_air_components -> surface_product', 'Потускнение серебра вызывается образованием поверхностного продукта при взаимодействии серебра с реакционноспособными примесями воздуха; состав среды определяет продукт. Источник: Encyclopaedia Britannica, «tarnish»; Royal Society of Chemistry, «Silver».', 'world:dynamics/dk3chem/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:lime_hydration', 1, 'obj:substance', 'CaO', '', 'world:dynamics/dk3chem/30'),
  ('law:lime_hydration', 2, 'obj:water', 'H2O', '', 'world:dynamics/dk3chem/30'),
  ('law:cement_hydration', 1, 'obj:cement', 'cement_components', '', 'world:dynamics/dk3chem/30'),
  ('law:cement_hydration', 2, 'obj:water', 'H2O', '', 'world:dynamics/dk3chem/30'),
  ('law:photochemical_activation', 1, 'obj:substance', 'substance', '', 'world:dynamics/dk3chem/30'),
  ('law:photochemical_activation', 2, 'obj:light', 'light', '', 'world:dynamics/dk3chem/30'),
  ('law:silver_tarnishing', 1, 'obj:silver', 'silver', '', 'world:dynamics/dk3chem/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:lime_slaking', 'гашение извести', 'chemical', 'Негашёная известь соединяется с водой; образуется гашёная известь и выделяется теплота.', 'world:dynamics/dk3chem/30'),
  ('proc:lime_hydration', 'гидратация извести', 'chemical', 'Гидратация оксида кальция водой является химической стадией гашения извести.', 'world:dynamics/dk3chem/30'),
  ('proc:cement_hardening', 'твердение цемента', 'chemical', 'Цемент взаимодействует с водой, образует гидраты, постепенно связывает смесь и приобретает твёрдость.', 'world:dynamics/dk3chem/30'),
  ('proc:cement_hydration', 'гидратация цемента', 'chemical', 'Вода вступает в реакции с минеральными компонентами цемента; гидраты образуют связующую структуру.', 'world:dynamics/dk3chem/30'),
  ('proc:photochemical_reaction', 'фотохимическая реакция', 'chemical', 'Вещество поглощает свет, переходит в возбуждённое состояние и затем превращается в продукты реакции.', 'world:dynamics/dk3chem/30'),
  ('proc:photochemical_activation', 'фотохимическое возбуждение', 'chemical', 'Поглощение света переводит реагирующее вещество в состояние, из которого возможна химическая реакция.', 'world:dynamics/dk3chem/30'),
  ('proc:silver_tarnishing', 'потемнение серебра', 'chemical', 'На поверхности серебра постепенно образуется тёмный продукт взаимодействия с реакционноспособными компонентами воздуха.', 'world:dynamics/dk3chem/30'),
  ('proc:candle_burning', 'горение свечи', 'chemical', 'Воск плавится, поднимается по фитилю, испаряется и горит в кислороде воздуха; теплота поддерживает процесс, свет виден как пламя.', 'world:dynamics/dk3chem/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:lime_slaking', 'object', 'obj:substance', 'оксид кальция'), ('proc:lime_slaking', 'medium', 'obj:water', 'вода'),
  ('proc:lime_hydration', 'object', 'obj:substance', 'оксид кальция'), ('proc:lime_hydration', 'medium', 'obj:water', 'вода'),
  ('proc:cement_hardening', 'object', 'obj:cement', 'цемент'), ('proc:cement_hardening', 'medium', 'obj:water', 'вода'),
  ('proc:cement_hydration', 'object', 'obj:cement', 'компоненты цемента'), ('proc:cement_hydration', 'medium', 'obj:water', 'вода'),
  ('proc:photochemical_reaction', 'object', 'obj:substance', 'реагирующее вещество'), ('proc:photochemical_reaction', 'agent', 'obj:light', 'свет'),
  ('proc:photochemical_activation', 'object', 'obj:substance', 'реагирующее вещество'), ('proc:photochemical_activation', 'agent', 'obj:light', 'свет'),
  ('proc:silver_tarnishing', 'object', 'obj:silver', 'серебро'), ('proc:silver_tarnishing', 'medium', 'obj:substance', 'компоненты воздуха'),
  ('proc:candle_burning', 'object', 'obj:candle', 'свеча'), ('proc:candle_burning', 'agent', 'obj:oxygen', 'кислород');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:lime_slaking', 'is_a', 'proc:a_combination', 'оксид кальция и вода соединяются в продукт реакции', 'world:dynamics/dk3chem/30'),
  ('proc:lime_slaking', 'concept', 'obj:lime_slaking', NULL, 'world:dynamics/dk3chem/30'),
  ('proc:lime_slaking', 'law', 'law:lime_hydration', NULL, 'world:dynamics/dk3chem/30'),
  ('proc:lime_slaking', 'causes', 'proc:lime_hydration', 'гашение включает гидратацию извести', 'world:dynamics/dk3chem/30'),
  ('proc:lime_hydration', 'is_a', 'proc:a_transformation', 'оксид кальция превращается в гидроксид кальция', 'world:dynamics/dk3chem/30'),
  ('proc:lime_hydration', 'part_of', 'proc:lime_slaking', 'гидратация — химическая стадия гашения', 'world:dynamics/dk3chem/30'),
  ('proc:cement_hardening', 'is_a', 'proc:a_transformation', 'исходные компоненты превращаются в гидраты', 'world:dynamics/dk3chem/30'),
  ('proc:cement_hardening', 'concept', 'obj:cement_hardening', NULL, 'world:dynamics/dk3chem/30'),
  ('proc:cement_hardening', 'law', 'law:cement_hydration', NULL, 'world:dynamics/dk3chem/30'),
  ('proc:cement_hardening', 'causes', 'proc:cement_hydration', 'твердение вызывается гидратацией компонентов', 'world:dynamics/dk3chem/30'),
  ('proc:cement_hydration', 'is_a', 'proc:a_transformation', 'компоненты цемента превращаются в гидраты', 'world:dynamics/dk3chem/30'),
  ('proc:cement_hydration', 'part_of', 'proc:cement_hardening', 'гидратация — стадия твердения', 'world:dynamics/dk3chem/30'),
  ('proc:photochemical_reaction', 'is_a', 'proc:a_transformation', 'вещество превращается под действием света', 'world:dynamics/dk3chem/30'),
  ('proc:photochemical_reaction', 'concept', 'obj:photochemical_reaction', NULL, 'world:dynamics/dk3chem/30'),
  ('proc:photochemical_reaction', 'law', 'law:photochemical_activation', NULL, 'world:dynamics/dk3chem/30'),
  ('proc:photochemical_reaction', 'causes', 'proc:photochemical_activation', 'реакции предшествует поглощение света', 'world:dynamics/dk3chem/30'),
  ('proc:photochemical_activation', 'is_a', 'proc:a_change', 'поглощение света меняет состояние вещества', 'world:dynamics/dk3chem/30'),
  ('proc:photochemical_activation', 'part_of', 'proc:photochemical_reaction', 'возбуждение — начальная стадия фотохимической реакции', 'world:dynamics/dk3chem/30'),
  ('proc:silver_tarnishing', 'is_a', 'proc:corrosion', 'потемнение — поверхностное химическое взаимодействие серебра со средой', 'world:dynamics/dk3chem/30'),
  ('proc:silver_tarnishing', 'concept', 'obj:silver_tarnishing', NULL, 'world:dynamics/dk3chem/30'),
  ('proc:silver_tarnishing', 'law', 'law:silver_tarnishing', NULL, 'world:dynamics/dk3chem/30'),
  ('proc:silver_tarnishing', 'enables', 'proc:corrosion', 'поверхностная реакция относится к коррозионному взаимодействию', 'world:dynamics/dk3chem/30'),
  ('proc:candle_burning', 'is_a', 'proc:combustion', 'пары воска горят в кислороде воздуха', 'world:dynamics/dk3chem/30'),
  ('proc:candle_burning', 'concept', 'obj:candle_burning', NULL, 'world:dynamics/dk3chem/30'),
  ('proc:candle_burning', 'part_of', 'proc:combustion', 'горение свечи — частный случай горения', 'world:dynamics/dk3chem/30'),
  ('proc:candle_burning', 'causes', 'proc:melting', 'теплота пламени плавит воск', 'world:dynamics/dk3chem/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:lime_slaking', 'proc:a_transformation', 'object.q', 'object', 'world:dynamics/dk3chem/30'),
  ('proc:cement_hardening', 'proc:a_transformation', 'object.q', 'object', 'world:dynamics/dk3chem/30'),
  ('proc:photochemical_reaction', 'proc:a_transformation', 'object.q', 'object', 'world:dynamics/dk3chem/30'),
  ('proc:silver_tarnishing', 'proc:a_transformation', 'object.q', 'object', 'world:dynamics/dk3chem/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:substance', 'негашёная известь', 'гашёная известь', 'proc:lime_slaking', 'оксид кальция соприкоснулся с водой и прореагировал', '', 0, 'world:dynamics/dk3chem/30'),
  ('obj:cement', 'порошок', 'твёрдый камень', 'proc:cement_hardening', 'цемент смешан с водой, гидратация образовала связанную структуру', '', 0, 'world:dynamics/dk3chem/30'),
  ('obj:substance', 'невозбуждённое', 'возбуждённое', 'proc:photochemical_activation', 'вещество поглотило свет подходящей энергии', '', 1, 'world:dynamics/dk3chem/30'),
  ('obj:silver', 'блестящее', 'потемневшее', 'proc:silver_tarnishing', 'на поверхности образовался тёмный продукт реакции со средой', '', 0, 'world:dynamics/dk3chem/30'),
  ('obj:wax', 'твёрдый', 'жидкий', 'proc:melting', 'теплота пламени нагрела воск выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk3chem/30'),
  ('obj:candle', 'незажжённая', 'горящая', 'proc:candle_burning', 'пары воска у фитиля достигли условий горения и есть кислород', '', 1, 'world:dynamics/dk3chem/30');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:lime_slaking', 'гасить'), ('proc:lime_slaking', 'гаситься'),
  ('proc:cement_hardening', 'твердеть'), ('proc:cement_hardening', 'затвердевать'),
  ('proc:photochemical_reaction', 'облучать'), ('proc:photochemical_reaction', 'превращаться'),
  ('proc:silver_tarnishing', 'темнеть'), ('proc:silver_tarnishing', 'тускнеть'),
  ('proc:candle_burning', 'гореть'), ('proc:candle_burning', 'сгорать');
