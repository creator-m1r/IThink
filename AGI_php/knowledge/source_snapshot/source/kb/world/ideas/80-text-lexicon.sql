-- Общие понятия текста из лексикона лекций Академии, задача 80.
-- Метка строк — source = 'world:ideas/80'.

DELETE FROM rita_concept WHERE source = 'world:ideas/80';
DELETE FROM rita_relation WHERE source = 'world:ideas/80';
DELETE FROM rita_essence WHERE source = 'world:ideas/80';
DELETE FROM rita_domain_member WHERE source = 'world:ideas/80';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:quint', 'object', 'квинта', '', '', 'f', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:master', 'object', 'мастер', '', '', 'm', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:god', 'object', 'бог', '', '', 'm', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:rope', 'object', 'верёвка', '', '', 'f', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:mystery', 'object', 'тайна', '', '', 'f', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:comma', 'object', 'запятая', '', '', 'f', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:middle', 'object', 'середина', '', '', 'f', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:difference_notion', 'object', 'разница', '', '', 'f', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:message', 'object', 'сообщение', '', '', 'n', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:present_time', 'object', 'настоящее', '', '', 'n', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:notch', 'object', 'зарубка', '', '', 'f', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:x_sign', 'object', 'икс', '', '', 'm', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:image', 'object', 'изображение', '', '', 'n', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:weight', 'object', 'вес', '', '', 'm', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:row', 'object', 'строка', '', '', 'f', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:gaze', 'object', 'взгляд', '', '', 'm', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:measure_notion', 'object', 'мера', '', '', 'f', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:doubling', 'object', 'удвоение', '', '', 'n', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:interval_notion', 'object', 'промежуток', '', '', 'm', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:temple', 'object', 'храм', '', '', 'm', 'kb', 'world:ideas/80', 'kb', NULL),
  ('obj:birth', 'object', 'рождение', '', '', 'n', 'kb', 'world:ideas/80', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:quint', 'is_a', 'obj:interval', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:master', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:god', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:rope', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:mystery', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:comma', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:middle', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:difference_notion', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:message', 'is_a', 'obj:statement', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:present_time', 'is_a', 'obj:interval', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:notch', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:x_sign', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:image', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:weight', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:row', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:gaze', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:measure_notion', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:doubling', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:interval_notion', 'is_a', 'obj:interval', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:temple', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:ideas/80', 'kb'),
  ('obj:birth', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:ideas/80', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:quint', 1, 'essential', 'is_a', 'obj:interval', 'квинта — музыкальный интервал между первой и пятой ступенями диатонического звукоряда', 'world:ideas/80'),
  ('obj:master', 1, 'essential', 'is_a', 'obj:specialist', 'мастер — специалист, который хорошо владеет практическим умением или ремеслом', 'world:ideas/80'),
  ('obj:god', 1, 'essential', 'is_a', 'obj:thing', 'бог — сверхъестественное существо, которому в религии приписывают власть над миром или его частью', 'world:ideas/80'),
  ('obj:rope', 1, 'essential', 'is_a', 'obj:thing', 'верёвка — гибкое изделие из скрученных волокон или нитей', 'world:ideas/80'),
  ('obj:mystery', 1, 'essential', 'is_a', 'obj:notion', 'тайна — то, что скрыто от знания или намеренно не сообщается', 'world:ideas/80'),
  ('obj:comma', 1, 'essential', 'is_a', 'obj:sign', 'запятая — знак препинания, отделяющий части предложения или однородные члены', 'world:ideas/80'),
  ('obj:middle', 1, 'essential', 'is_a', 'obj:part_notion', 'середина — часть предмета или промежутка, равно удалённая от его краёв', 'world:ideas/80'),
  ('obj:difference_notion', 1, 'essential', 'is_a', 'obj:notion', 'разница — различие между предметами, величинами или положениями', 'world:ideas/80'),
  ('obj:message', 1, 'essential', 'is_a', 'obj:statement', 'сообщение — сведения, переданные от одного источника другому', 'world:ideas/80'),
  ('obj:present_time', 1, 'essential', 'is_a', 'obj:interval', 'настоящее — время, происходящее в данный момент', 'world:ideas/80'),
  ('obj:notch', 1, 'essential', 'is_a', 'obj:sign', 'зарубка — метка, сделанная надрезом или насечкой на поверхности', 'world:ideas/80'),
  ('obj:x_sign', 1, 'essential', 'is_a', 'obj:sign', 'икс — буквенный знак, которым в математике часто обозначают неизвестную величину', 'world:ideas/80'),
  ('obj:image', 1, 'essential', 'is_a', 'obj:sign', 'изображение — зрительное представление предмета или явления', 'world:ideas/80'),
  ('obj:weight', 1, 'essential', 'is_a', 'obj:physical_quantity', 'вес — сила, с которой тело действует на опору или подвес из-за притяжения', 'world:ideas/80'),
  ('obj:row', 1, 'essential', 'is_a', 'obj:part_notion', 'строка — последовательность знаков, расположенных на одной горизонтальной линии', 'world:ideas/80'),
  ('obj:gaze', 1, 'essential', 'is_a', 'obj:activity', 'взгляд — направленное зрительное внимание человека', 'world:ideas/80'),
  ('obj:measure_notion', 1, 'essential', 'is_a', 'obj:quantity', 'мера — величина, принятая за единицу сравнения или определения количества', 'world:ideas/80'),
  ('obj:doubling', 1, 'essential', 'is_a', 'obj:process', 'удвоение — увеличение величины или количества в два раза', 'world:ideas/80'),
  ('obj:interval_notion', 1, 'essential', 'is_a', 'obj:interval', 'промежуток — часть времени, пространства или последовательности между двумя границами', 'world:ideas/80'),
  ('obj:temple', 1, 'essential', 'is_a', 'obj:building', 'храм — здание, предназначенное для религиозных обрядов', 'world:ideas/80'),
  ('obj:birth', 1, 'essential', 'is_a', 'obj:process', 'рождение — появление на свет живого существа', 'world:ideas/80');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:ideas', 'obj:quint', 'world:ideas/80'), ('dom:ideas', 'obj:master', 'world:ideas/80'),
  ('dom:ideas', 'obj:god', 'world:ideas/80'), ('dom:ideas', 'obj:chord', 'world:ideas/80'),
  ('dom:ideas', 'obj:rope', 'world:ideas/80'), ('dom:ideas', 'obj:mystery', 'world:ideas/80'),
  ('dom:ideas', 'obj:comma', 'world:ideas/80'), ('dom:ideas', 'obj:middle', 'world:ideas/80'),
  ('dom:ideas', 'obj:difference_notion', 'world:ideas/80'), ('dom:ideas', 'obj:message', 'world:ideas/80'),
  ('dom:ideas', 'obj:present_time', 'world:ideas/80'), ('dom:ideas', 'obj:notch', 'world:ideas/80'),
  ('dom:ideas', 'obj:x_sign', 'world:ideas/80'), ('dom:ideas', 'obj:image', 'world:ideas/80'),
  ('dom:ideas', 'obj:weight', 'world:ideas/80'),
  ('dom:ideas', 'obj:row', 'world:ideas/80'), ('dom:ideas', 'obj:gaze', 'world:ideas/80'),
  ('dom:ideas', 'obj:measure_notion', 'world:ideas/80'), ('dom:ideas', 'obj:doubling', 'world:ideas/80'),
  ('dom:ideas', 'obj:interval_notion', 'world:ideas/80'), ('dom:ideas', 'obj:temple', 'world:ideas/80'),
  ('dom:ideas', 'obj:birth', 'world:ideas/80');
