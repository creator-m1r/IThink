-- Ботаника: дополнительные органы, вещества и процессы растений.
-- Метка строк — source = 'world:botany/730'.

DELETE FROM rita_concept WHERE source = 'world:botany/730';
DELETE FROM rita_relation WHERE source = 'world:botany/730';
DELETE FROM rita_essence WHERE source = 'world:botany/730';
DELETE FROM rita_domain_member WHERE source = 'world:botany/730';
DELETE FROM rita_lemma_cand WHERE source = 'world:botany/730';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:botany/730';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:stolon', 'object', 'столон', '', '', 'm', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:corm', 'object', 'клубнелуковица', '', '', 'f', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:tendril', 'object', 'усик', '', '', 'm', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:phyllode', 'object', 'филлодий', '', '', 'm', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:cytokinin', 'object', 'цитокинин', '', '', 'm', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:abscisic_acid', 'object', 'кислота', 'абсцизовая', '', 'f', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:ethylene', 'object', 'этилен', '', '', 'm', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:apical_dominance', 'object', 'доминирование', 'апикальное', '', 'n', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:circadian_rhythm', 'object', 'ритм', 'циркадный', '', 'm', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:plasmodesma', 'object', 'плазмодесма', '', '', 'f', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:cell_wall', 'object', 'стенка', 'клеточная', '', 'f', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:lignin', 'object', 'лигнин', '', '', 'm', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:stomatal_conductance', 'object', 'проводимость', 'устьичная', '', 'f', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:phloem_loading', 'object', 'загрузка', 'флоэмная', '', 'f', 'kb', 'world:botany/730', 'kb', NULL),
  ('obj:transpiration_stream', 'object', 'поток', 'транспирационный', '', 'm', 'kb', 'world:botany/730', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:stolon', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:corm', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:tendril', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:phyllode', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:cytokinin', 'is_a', 'obj:plant_hormone', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:abscisic_acid', 'is_a', 'obj:plant_hormone', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:ethylene', 'is_a', 'obj:plant_hormone', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:apical_dominance', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:circadian_rhythm', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:plasmodesma', 'is_a', 'obj:cell', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:cell_wall', 'is_a', 'obj:cell', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:lignin', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:stomatal_conductance', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:phloem_loading', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:transpiration_stream', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/730', 'kb'),
  ('obj:stolon', 'part_of', 'obj:plant', NULL, 2, 'kb', 'world:botany/730', 'kb'),
  ('obj:corm', 'part_of', 'obj:plant', NULL, 2, 'kb', 'world:botany/730', 'kb'),
  ('obj:cell_wall', 'made_of', 'obj:cellulose', NULL, 2, 'kb', 'world:botany/730', 'kb'),
  ('obj:cell_wall', 'has_part', 'obj:plasmodesma', NULL, 3, 'kb', 'world:botany/730', 'kb'),
  ('obj:phloem_loading', 'part_of', 'obj:phloem', NULL, 2, 'kb', 'world:botany/730', 'kb'),
  ('obj:transpiration_stream', 'part_of', 'obj:xylem', NULL, 2, 'kb', 'world:botany/730', 'kb');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('цитокинин', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:botany/730', 'kb'),
  ('плазмодесма', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:botany/730', 'kb');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('цитокинин', 'nom_sg', 'цитокинин', 'world:botany/730'),
  ('плазмодесма', 'nom_sg', 'плазмодесма', 'world:botany/730');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stolon', 1, 'essential', 'is_a', 'obj:plant_organ', 'столон — ползучий побег, образующий новые растения из почек или узлов', 'world:botany/730'),
  ('obj:stolon', 2, 'fact', 'fact', '', 'У земляники столоны образуют дочерние розетки.', 'world:botany/730'),
  ('obj:stolon', 3, 'fact', 'fact', '', 'Столон может укореняться в узлах.', 'world:botany/730'),
  ('obj:corm', 1, 'essential', 'is_a', 'obj:plant_organ', 'клубнелуковица — укороченный утолщённый подземный побег, запасающий вещества', 'world:botany/730'),
  ('obj:corm', 2, 'fact', 'fact', '', 'Клубнелуковица окружена сухими чешуевидными листьями.', 'world:botany/730'),
  ('obj:corm', 3, 'fact', 'fact', '', 'Из почек клубнелуковицы развиваются новые побеги.', 'world:botany/730'),
  ('obj:tendril', 1, 'essential', 'is_a', 'obj:plant_organ', 'усик — тонкий орган растения, который закрепляет побег на опоре', 'world:botany/730'),
  ('obj:tendril', 2, 'fact', 'fact', '', 'У гороха усики являются видоизменёнными частями листа.', 'world:botany/730'),
  ('obj:tendril', 3, 'fact', 'fact', '', 'Усик обвивается вокруг опоры при соприкосновении с ней.', 'world:botany/730'),
  ('obj:phyllode', 1, 'essential', 'is_a', 'obj:plant_organ', 'филлодий — расширенный листовидный черешок, заменяющий листовую пластинку', 'world:botany/730'),
  ('obj:phyllode', 2, 'fact', 'fact', '', 'Филлодий содержит хлорофилл и может фотосинтезировать.', 'world:botany/730'),
  ('obj:cytokinin', 1, 'essential', 'is_a', 'obj:plant_hormone', 'цитокинин — гормон растения, стимулирующий деление клеток и развитие побегов', 'world:botany/730'),
  ('obj:cytokinin', 2, 'fact', 'fact', '', 'Цитокинины замедляют старение листьев.', 'world:botany/730'),
  ('obj:abscisic_acid', 1, 'essential', 'is_a', 'obj:plant_hormone', 'абсцизовая кислота — гормон растения, участвующий в покое семян и реакции на засуху', 'world:botany/730'),
  ('obj:abscisic_acid', 2, 'fact', 'fact', '', 'Абсцизовая кислота способствует закрытию устьиц при недостатке воды.', 'world:botany/730'),
  ('obj:ethylene', 1, 'essential', 'is_a', 'obj:plant_hormone', 'этилен — газообразный гормон растения, регулирующий созревание плодов и старение органов', 'world:botany/730'),
  ('obj:ethylene', 2, 'fact', 'fact', '', 'Этилен ускоряет созревание многих плодов.', 'world:botany/730'),
  ('obj:apical_dominance', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'апикальное доминирование — подавление роста боковых почек верхушечной почкой побега', 'world:botany/730'),
  ('obj:apical_dominance', 2, 'fact', 'fact', '', 'Удаление верхушечной почки может усилить рост боковых побегов.', 'world:botany/730'),
  ('obj:circadian_rhythm', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'циркадный ритм — повторяющееся примерно суточное изменение процессов растения', 'world:botany/730'),
  ('obj:circadian_rhythm', 2, 'fact', 'fact', '', 'Открывание устьиц у многих растений меняется в течение суток.', 'world:botany/730'),
  ('obj:plasmodesma', 1, 'essential', 'is_a', 'obj:cell', 'плазмодесма — тонкий канал между соседними растительными клетками через клеточные стенки', 'world:botany/730'),
  ('obj:plasmodesma', 2, 'fact', 'fact', '', 'Плазмодесмы обеспечивают обмен сигналами и веществами между клетками.', 'world:botany/730'),
  ('obj:cell_wall', 1, 'essential', 'is_a', 'obj:cell', 'клеточная стенка — прочный наружный слой растительной клетки, поддерживающий её форму', 'world:botany/730'),
  ('obj:cell_wall', 2, 'fact', 'fact', '', 'Основу клеточной стенки растений составляет целлюлоза.', 'world:botany/730'),
  ('obj:lignin', 1, 'essential', 'is_a', 'obj:material', 'лигнин — сложное органическое вещество, укрепляющее стенки одревесневших клеток', 'world:botany/730'),
  ('obj:lignin', 2, 'fact', 'fact', '', 'Лигнин придаёт древесине жёсткость.', 'world:botany/730'),
  ('obj:stomatal_conductance', 1, 'essential', 'is_a', 'obj:feature', 'устьичная проводимость — мера лёгкости прохождения газов через устьица листа', 'world:botany/730'),
  ('obj:stomatal_conductance', 2, 'fact', 'fact', '', 'Устьичная проводимость обычно уменьшается при закрытии устьиц.', 'world:botany/730'),
  ('obj:phloem_loading', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'флоэмная загрузка — перенос растворённых продуктов фотосинтеза в ситовидные трубки', 'world:botany/730'),
  ('obj:phloem_loading', 2, 'fact', 'fact', '', 'При флоэмной загрузке сахароза поступает из листа в проводящую систему.', 'world:botany/730'),
  ('obj:transpiration_stream', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'транспирационный поток — движение воды от корней к листьям, связанное с испарением воды', 'world:botany/730'),
  ('obj:transpiration_stream', 2, 'fact', 'fact', '', 'Транспирационный поток проходит главным образом по ксилеме.', 'world:botany/730');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:stolon', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:corm', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:tendril', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:phyllode', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:cytokinin', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:abscisic_acid', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:ethylene', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:apical_dominance', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:circadian_rhythm', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:plasmodesma', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:cell_wall', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:lignin', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:stomatal_conductance', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:phloem_loading', 'world:botany/730'),
  ('dom:science.biology.botany', 'obj:transpiration_stream', 'world:botany/730');
