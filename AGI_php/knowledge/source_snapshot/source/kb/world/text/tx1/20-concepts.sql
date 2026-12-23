-- Вторая половина очереди сущностей живого текста Академии: позиции 31–60.
-- Метка строк — source = 'world:tx1/20'.

DELETE FROM rita_concept WHERE source = 'world:tx1/20';
DELETE FROM rita_relation WHERE source = 'world:tx1/20';
DELETE FROM rita_essence WHERE source = 'world:tx1/20';
DELETE FROM rita_domain_member WHERE source = 'world:tx1/20';
DELETE FROM rita_sense WHERE source = 'world:tx1/20';

REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('сутки', 1, 'obj:day', 'object', 'common', 'kb', 'world:tx1/20', 'Синонимическая форма существующего понятия obj:day.'),
  ('суть', 1, 'obj:essence', 'object', 'common', 'kb', 'world:tx1/20', 'Синонимическая форма существующего понятия obj:essence.'),
  ('механика', 1, 'obj:mechanics', 'object', 'common', 'kb', 'world:tx1/20', 'Существующее понятие области физики.');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:drawing_compass', 'object', 'циркуль', '', '', 'm', 'kb', 'world:tx1/20', 'kb', 'Циркуль — не компас: английское compass — омоним (E-80); суть раньше затирала суть компаса.'),
  ('obj:mathematical_difference', 'object', 'разность', '', '', 'f', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:latin_language', 'object', 'латынь', '', '', 'f', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:monk', 'object', 'монах', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:parabola', 'object', 'парабола', '', '', 'f', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:priest', 'object', 'жрец', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:essay', 'object', 'сочинение', '', '', 'n', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:three', 'object', 'тройка', '', '', 'f', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:page', 'object', 'страница', '', '', 'f', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:student', 'object', 'студент', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:badge', 'object', 'значок', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:token', 'object', 'жетон', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:english_person', 'object', 'англичанин', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:turn', 'object', 'поворот', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:approximation', 'object', 'приближение', '', '', 'n', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:addend', 'object', 'слагаемое', '', '', 'n', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:decomposition', 'object', 'разложение', '', '', 'n', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:decade', 'object', 'десятилетие', '', '', 'n', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:multiplier', 'object', 'множитель', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:increment', 'object', 'приращение', '', '', 'n', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:meridian', 'object', 'меридиан', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:calculator', 'object', 'вычислитель', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:construction_process', 'object', 'построение', '', '', 'n', 'kb', 'world:tx1/20', 'kb', NULL),
  ('obj:physicist', 'object', 'физик', '', '', 'm', 'kb', 'world:tx1/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:drawing_compass', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:mathematical_difference', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:latin_language', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:monk', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:parabola', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:priest', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:essay', 'is_a', 'obj:work_product', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:three', 'is_a', 'obj:number', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:page', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:student', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:badge', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:token', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:english_person', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:turn', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:approximation', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:addend', 'is_a', 'obj:number', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:decomposition', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:decade', 'is_a', 'obj:interval', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:multiplier', 'is_a', 'obj:number', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:increment', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:meridian', 'is_a', 'obj:line', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:calculator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:construction_process', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:physicist', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:tx1/20', 'kb'),
  ('obj:calculator', 'used_for', 'act:count', NULL, 1, 'kb', 'world:tx1/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mathematical_difference', 1, 'essential', 'is_a', 'obj:quantity', 'разность — результат вычитания одного числа из другого', 'world:tx1/20'),
  ('obj:latin_language', 1, 'essential', 'is_a', 'obj:language', 'латынь — язык древнего Рима, использовавшийся в науке и образовании', 'world:tx1/20'),
  ('obj:monk', 1, 'essential', 'is_a', 'obj:human', 'монах — человек, посвятивший жизнь религиозной общине и её правилам', 'world:tx1/20'),
  ('obj:parabola', 1, 'essential', 'is_a', 'obj:curve', 'парабола — плоская кривая, каждая точка которой равноудалена от точки и прямой', 'world:tx1/20'),
  ('obj:priest', 1, 'essential', 'is_a', 'obj:human', 'жрец — служитель культа в древнем обществе', 'world:tx1/20'),
  ('obj:essay', 1, 'essential', 'is_a', 'obj:work_product', 'сочинение — письменная работа, в которой автор излагает мысли на тему', 'world:tx1/20'),
  ('obj:three', 1, 'essential', 'is_a', 'obj:number', 'тройка — число три или группа из трёх предметов', 'world:tx1/20'),
  ('obj:page', 1, 'essential', 'is_a', 'obj:document', 'страница — одна сторона листа книги или документа с текстом и изображениями', 'world:tx1/20'),
  ('obj:student', 1, 'essential', 'is_a', 'obj:human', 'студент — учащийся высшего или среднего специального учебного заведения', 'world:tx1/20'),
  ('obj:badge', 1, 'essential', 'is_a', 'obj:sign', 'значок — небольшой знак или предмет с изображением, обозначающий принадлежность или награду', 'world:tx1/20'),
  ('obj:token', 1, 'essential', 'is_a', 'obj:sign', 'жетон — небольшой предмет, служащий знаком, пропуском или заменой монеты', 'world:tx1/20'),
  ('obj:english_person', 1, 'essential', 'is_a', 'obj:human', 'англичанин — человек, происходящий из Англии', 'world:tx1/20'),
  ('obj:turn', 1, 'essential', 'is_a', 'obj:event', 'поворот — изменение направления движения или положения', 'world:tx1/20'),
  ('obj:approximation', 1, 'essential', 'is_a', 'obj:method', 'приближение — замена точного значения близким значением, удобным для вычисления', 'world:tx1/20'),
  ('obj:addend', 1, 'essential', 'is_a', 'obj:number', 'слагаемое — число, которое складывают с другими числами', 'world:tx1/20'),
  ('obj:decomposition', 1, 'essential', 'is_a', 'obj:process', 'разложение — представление целого как соединения или суммы более простых частей', 'world:tx1/20'),
  ('obj:decade', 1, 'essential', 'is_a', 'obj:interval', 'десятилетие — промежуток времени длительностью десять лет', 'world:tx1/20'),
  ('obj:multiplier', 1, 'essential', 'is_a', 'obj:number', 'множитель — число или выражение, на которое умножают другое', 'world:tx1/20'),
  ('obj:increment', 1, 'essential', 'is_a', 'obj:quantity', 'приращение — изменение величины при переходе от одного значения к другому', 'world:tx1/20'),
  ('obj:meridian', 1, 'essential', 'is_a', 'obj:line', 'меридиан — линия на поверхности Земли, проходящая через оба полюса', 'world:tx1/20'),
  ('obj:calculator', 1, 'essential', 'is_a', 'obj:device', 'вычислитель — устройство или человек, выполняющий вычисления', 'world:tx1/20'),
  ('obj:construction_process', 1, 'essential', 'is_a', 'obj:process', 'построение — процесс создания фигуры, объекта или рассуждения по заданным правилам', 'world:tx1/20'),
  ('obj:physicist', 1, 'essential', 'is_a', 'obj:specialist', 'физик — специалист, изучающий физические явления, свойства материи и законы природы', 'world:tx1/20'),
  ('obj:drawing_compass', 1, 'essential', 'is_a', 'obj:tool', 'циркуль — чертёжный инструмент для проведения окружностей и измерения расстояний', 'world:tx1/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics', 'obj:mathematical_difference', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:latin_language', 'world:tx1/20'), ('dom:science.mathematics', 'obj:monk', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:parabola', 'world:tx1/20'), ('dom:science.mathematics', 'obj:priest', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:essay', 'world:tx1/20'), ('dom:science.mathematics', 'obj:three', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:page', 'world:tx1/20'), ('dom:science.mathematics', 'obj:student', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:badge', 'world:tx1/20'), ('dom:science.mathematics', 'obj:token', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:english_person', 'world:tx1/20'), ('dom:science.mathematics', 'obj:turn', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:approximation', 'world:tx1/20'), ('dom:science.mathematics', 'obj:addend', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:decomposition', 'world:tx1/20'), ('dom:science.mathematics', 'obj:decade', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:drawing_compass', 'world:tx1/20'), ('dom:science.mathematics', 'obj:multiplier', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:increment', 'world:tx1/20'), ('dom:science.mathematics', 'obj:meridian', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:calculator', 'world:tx1/20'), ('dom:science.mathematics', 'obj:construction_process', 'world:tx1/20'),
  ('dom:science.mathematics', 'obj:physicist', 'world:tx1/20'), ('dom:science.mathematics', 'obj:mechanics', 'world:tx1/20');
