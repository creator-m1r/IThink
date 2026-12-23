-- Химия: электрохимия и коррозия, понятия задачи 1.
-- Метка строк: world:chemistry/110. Источники: И. И. Кузнецов и др., «Химия. 9 класс»;
-- Encyclopaedia Britannica, статьи «Electrochemistry», «Electrolysis», «Corrosion»;
-- IUPAC Gold Book, статьи «electrolyte», «electrode», «redox reaction».

DELETE FROM rita_concept WHERE source = 'world:chemistry/110';
DELETE FROM rita_relation WHERE source = 'world:chemistry/110';
DELETE FROM rita_essence WHERE source = 'world:chemistry/110';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:electrochemistry', 'object', 'электрохимия', '', '', 'f', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:electrolyte', 'object', 'электролит', '', '', 'm', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:electrolysis', 'object', 'электролиз', '', '', 'm', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:galvanic_cell', 'object', 'элемент', 'гальванический', '', 'm', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:electrode', 'object', 'электрод', '', '', 'm', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:anode', 'object', 'анод', '', '', 'm', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:cathode', 'object', 'катод', '', '', 'm', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:redox_reaction', 'object', 'реакция', 'окислительно-восстановительный', '', 'f', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:galvanics', 'object', 'гальванизация', '', '', 'f', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:chromium_plating', 'object', 'хромирование', '', '', 'n', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:cathodic_protection', 'object', 'защита', 'протекторный', '', 'f', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:rust', 'object', 'ржавчина', '', '', 'f', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:alkaline_battery', 'object', 'аккумулятор', 'щелочной', '', 'm', 'kb', 'world:chemistry/110', 'kb', NULL),
  ('obj:lithium_ion_battery', 'object', 'аккумулятор', 'литий-ионный', '', 'm', 'kb', 'world:chemistry/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrochemistry', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:electrolyte', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:electrolysis', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:galvanic_cell', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:electrode', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:anode', 'is_a', 'obj:electrode', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:cathode', 'is_a', 'obj:electrode', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:redox_reaction', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:galvanics', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:chromium_plating', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:cathodic_protection', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:rust', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:alkaline_battery', 'is_a', 'obj:battery', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:lithium_ion_battery', 'is_a', 'obj:battery', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:galvanic_cell', 'has_part', 'obj:anode', NULL, 1, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:galvanic_cell', 'has_part', 'obj:cathode', NULL, 2, 'kb', 'world:chemistry/110', 'kb'),
  ('obj:galvanic_cell', 'has_part', 'obj:electrolyte', NULL, 3, 'kb', 'world:chemistry/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electrochemistry', 1, 'essential', 'is_a', 'obj:science', 'электрохимия — раздел химии, изучающий связь химических превращений с электрическими явлениями', 'world:chemistry/110'),
  ('obj:electrolyte', 1, 'essential', 'is_a', 'obj:substance', 'электролит — вещество, раствор или расплав которого проводит электрический ток благодаря движению ионов', 'world:chemistry/110'),
  ('obj:electrolysis', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'электролиз — вызываемое электрическим током химическое превращение вещества на электродах', 'world:chemistry/110'),
  ('obj:galvanic_cell', 1, 'essential', 'is_a', 'obj:device', 'гальванический элемент — устройство, в котором энергия самопроизвольной окислительно-восстановительной реакции превращается в электрическую энергию', 'world:chemistry/110'),
  ('obj:electrode', 1, 'essential', 'is_a', 'obj:material', 'электрод — проводник, через который электрический ток входит в электрохимическую систему или выходит из неё', 'world:chemistry/110'),
  ('obj:anode', 1, 'essential', 'is_a', 'obj:electrode', 'анод — электрод, на котором протекает окисление', 'world:chemistry/110'),
  ('obj:cathode', 1, 'essential', 'is_a', 'obj:electrode', 'катод — электрод, на котором протекает восстановление', 'world:chemistry/110'),
  ('obj:redox_reaction', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'окислительно-восстановительная реакция — химическая реакция, в которой изменяются степени окисления атомов и происходит перенос электронов', 'world:chemistry/110'),
  ('obj:galvanics', 1, 'essential', 'is_a', 'obj:activity', 'гальванизация — нанесение металлического покрытия электрохимическим способом; слово «гальваника» обозначает это направление техники и химии', 'world:chemistry/110'),
  ('obj:chromium_plating', 1, 'essential', 'is_a', 'obj:activity', 'хромирование — нанесение слоя хрома на поверхность изделия, обычно электролизом', 'world:chemistry/110'),
  ('obj:cathodic_protection', 1, 'essential', 'is_a', 'obj:activity', 'протекторная защита — защита металла от коррозии подключением к нему более активного металла, который окисляется вместо защищаемого металла', 'world:chemistry/110'),
  ('obj:rust', 1, 'essential', 'is_a', 'obj:substance', 'ржавчина — рыхлые продукты коррозии железа и его сплавов во влажной окислительной среде', 'world:chemistry/110'),
  ('obj:alkaline_battery', 1, 'essential', 'is_a', 'obj:battery', 'щелочной аккумулятор — перезаряжаемый электрохимический источник тока с щелочным электролитом', 'world:chemistry/110'),
  ('obj:lithium_ion_battery', 1, 'essential', 'is_a', 'obj:battery', 'литий-ионный аккумулятор — перезаряжаемый электрохимический источник тока, в котором при работе перемещаются ионы лития', 'world:chemistry/110'),
  ('obj:electrolyte', 2, 'fact', 'fact', '', 'Электролитами могут быть растворы солей, кислот и оснований, а также некоторые расплавы.', 'world:chemistry/110'),
  ('obj:galvanic_cell', 2, 'fact', 'fact', '', 'В гальваническом элементе анод является местом окисления, а катод — местом восстановления.', 'world:chemistry/110'),
  ('obj:rust', 2, 'fact', 'fact', '', 'Ржавчина не является одним чистым веществом с постоянным составом.', 'world:chemistry/110'),
  ('obj:lithium_ion_battery', 2, 'fact', 'fact', '', 'В литий-ионном аккумуляторе ионы лития перемещаются между электродами через электролит.', 'world:chemistry/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:electrochemistry', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:electrolyte', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:electrolysis', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:galvanic_cell', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:electrode', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:anode', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:cathode', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:redox_reaction', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:galvanics', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:chromium_plating', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:cathodic_protection', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:corrosion', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:rust', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:alkaline_battery', 'world:chemistry/110'),
  ('dom:science.chemistry', 'obj:lithium_ion_battery', 'world:chemistry/110');
