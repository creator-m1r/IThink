-- Рита: понимание текста (D-224a) — обороты энциклопедических рассказов Алисы, которые уходили в «рассказ», а не в
-- связи картины мира: даёт и производит, измеряется в, нуждается в, образовался из, располагается и водится в.
-- Найдены замером на рассказах Алисы и эталоне Rita/tests/fixtures/understand-eval.json (php Rita/tools/understand-eval.php).
-- Идёт после 93-го и 98-го: 93-й очищает таблицу и пишет свои строки; номера ord — с последней цифрой исполнителя 2.
DELETE FROM rita_extract_rule WHERE note_ru LIKE 'kb:99-brain-understand-more%';
REPLACE INTO rita_extract_rule (scheme, head, prep, gram, rel, theme, ord, note_ru) VALUES
  ('verb', 'производить', '', 'acc', 'gives', 'subj', 52, 'kb:99-brain-understand-more · пчела производит мёд'),
  ('verb', 'давать', '', 'acc', 'gives', 'subj', 62, 'kb:99-brain-understand-more · корова даёт молоко'),
  ('verb', 'излучать', '', 'acc', 'gives', 'subj', 72, 'kb:99-brain-understand-more · звезда излучает свет'),
  ('verb', 'выделять', '', 'acc', 'gives', 'subj', 82, 'kb:99-brain-understand-more · растение выделяет кислород'),
  ('verb', 'вырабатывать', '', 'acc', 'gives', 'subj', 92, 'kb:99-brain-understand-more · печень вырабатывает желчь'),
  ('verb', 'измеряться', 'в', 'prep', 'measured_in', 'subj', 102, 'kb:99-brain-understand-more · температура измеряется в градусах'),
  ('verb', 'измерять', 'в', 'prep', 'measured_in', 'obj', 112, 'kb:99-brain-understand-more · расстояние измеряют в метрах'),
  ('verb', 'нуждаться', 'в', 'prep', 'needs', 'subj', 122, 'kb:99-brain-understand-more · растение нуждается в воде'),
  ('verb', 'образоваться', 'из', 'gen', 'made_from', 'subj', 132, 'kb:99-brain-understand-more · звёзды образовались из газа'),
  ('verb', 'образовываться', 'из', 'gen', 'made_from', 'subj', 142, 'kb:99-brain-understand-more · облако образуется из капель'),
  ('verb', 'располагаться', 'в', 'prep', 'lives_in', 'subj', 152, 'kb:99-brain-understand-more · город располагается в долине'),
  ('verb', 'располагаться', 'на', 'prep', 'lives_in', 'subj', 162, 'kb:99-brain-understand-more · город располагается на берегу'),
  ('verb', 'водиться', 'в', 'prep', 'lives_in', 'subj', 172, 'kb:99-brain-understand-more · щука водится в озёрах'),
  ('verb', 'жить', 'на', 'prep', 'lives_in', 'subj', 182, 'kb:99-brain-understand-more · тюлень живёт на льдине');

-- Использует (D-226l): «люди научились использовать огонь» — поле «использует» псевдокода Алисы.
REPLACE INTO rita_extract_rule (scheme, head, prep, gram, rel, theme, ord, note_ru) VALUES
  ('verb', 'использовать', '', 'acc', 'uses_tool', 'subj', 192, 'kb:99-brain-understand-more · люди используют огонь'),
  ('verb', 'применять', '', 'acc', 'uses_tool', 'subj', 202, 'kb:99-brain-understand-more · рыбак применяет сеть'),
  ('verb', 'происходить', 'в', 'prep', 'lives_in', 'subj', 212, 'kb:99-brain-understand-more · фотосинтез происходит в листьях'),
  ('verb', 'протекать', 'в', 'prep', 'lives_in', 'subj', 222, 'kb:99-brain-understand-more · процесс протекает в клетке');

-- Вспомогательные глаголы (D-226l): правило ищется по главному глаголу-инфинитиву — «может происходить», «начали
-- развивать», «научились обрабатывать», «стали создавать», «помогает определить».
DELETE FROM rita_order WHERE tbl = 'extract.aux' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('extract.aux', 1, 12, 'мочь', 'aux', NULL), ('extract.aux', 1, 22, 'начать', 'aux', NULL), ('extract.aux', 1, 32, 'начинать', 'aux', NULL),
  ('extract.aux', 1, 42, 'стать', 'aux', NULL), ('extract.aux', 1, 52, 'становиться', 'aux', NULL), ('extract.aux', 1, 62, 'научиться', 'aux', NULL),
  ('extract.aux', 1, 72, 'учиться', 'aux', NULL), ('extract.aux', 1, 82, 'уметь', 'aux', NULL), ('extract.aux', 1, 92, 'продолжать', 'aux', NULL),
  ('extract.aux', 1, 102, 'продолжить', 'aux', NULL), ('extract.aux', 1, 112, 'перестать', 'aux', NULL), ('extract.aux', 1, 122, 'любить', 'aux', NULL),
  ('extract.aux', 1, 132, 'стараться', 'aux', NULL), ('extract.aux', 1, 142, 'пытаться', 'aux', NULL), ('extract.aux', 1, 152, 'помогать', 'aux', NULL),
  ('extract.aux', 1, 162, 'позволять', 'aux', NULL), ('extract.aux', 1, 172, 'успеть', 'aux', NULL), ('extract.aux', 1, 182, 'должен', 'aux', NULL);

-- Место и вхождение оборотами (D-226l): «обучение может проходить в школе», «стороны бывают у предметов» (у X бывает Y —
-- Y входит в X).
REPLACE INTO rita_extract_rule (scheme, head, prep, gram, rel, theme, ord, note_ru) VALUES
  ('verb', 'проходить', 'в', 'prep', 'lives_in', 'subj', 232, 'kb:99-brain-understand-more · обучение проходит в школе'),
  ('verb', 'проходить', 'на', 'prep', 'lives_in', 'subj', 242, 'kb:99-brain-understand-more · практика проходит на заводе'),
  ('verb', 'быть', 'у', 'gen', 'part_of', 'subj', 252, 'kb:99-brain-understand-more · стороны бывают у предметов'),
  ('verb', 'бывать', 'у', 'gen', 'part_of', 'subj', 262, 'kb:99-brain-understand-more · рога бывают у оленей');
