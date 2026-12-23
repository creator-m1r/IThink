-- Группы свойств над осями признаков (слово владельца 05.11.2026, L-39): ось — вид свойства (цвет, форма), группа — раздел
-- (внешний вид, физика, время). По слову вопроса находится ось, по оси — признаки: «какого цвета» → цвет → рыжий.
CREATE TABLE IF NOT EXISTS rita_axis_group (
  axis    VARCHAR(60) PRIMARY KEY,
  grp     VARCHAR(30) NOT NULL,
  word    VARCHAR(40),
  title   TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS rita_axis_group_grp ON rita_axis_group (grp);
CREATE INDEX IF NOT EXISTS rita_axis_group_word ON rita_axis_group (word);
CREATE INDEX IF NOT EXISTS rita_adj_axis_axis ON rita_adj_axis (axis);
DELETE FROM rita_axis_group;
REPLACE INTO rita_axis_group (axis, grp, word, title) VALUES
  ('obj:color', 'вид', 'цвет', 'цвет'), ('axis:brightness', 'вид', 'яркость', 'яркость'), ('axis:shape', 'вид', 'форма', 'форма'), ('axis:texture', 'вид', 'ощупь', 'поверхность'),
  ('obj:quantity', 'размер', 'размер', 'величина'), ('obj:length', 'размер', 'длина', 'длина'), ('obj:width', 'размер', 'ширина', 'ширина'), ('obj:height', 'размер', 'высота', 'высота'),
  ('obj:depth', 'размер', 'глубина', 'глубина'), ('axis:thickness', 'размер', 'толщина', 'толщина'),
  ('obj:mass', 'физика', 'вес', 'вес'), ('obj:temperature', 'физика', 'температура', 'температура'), ('obj:hardness', 'физика', 'твёрдость', 'твёрдость'), ('obj:strength', 'физика', 'прочность', 'прочность'),
  ('obj:density', 'физика', 'плотность', 'плотность'), ('obj:speed', 'физика', 'скорость', 'скорость'), ('obj:force', 'физика', 'сила', 'сила'), ('obj:loudness', 'физика', 'громкость', 'громкость'),
  ('obj:time', 'время', 'время', 'время'), ('obj:age', 'время', 'возраст', 'возраст'), ('obj:season', 'время', 'сезон', 'время года'), ('obj:frequency', 'время', 'частота', 'частота'), ('obj:order', 'время', 'порядок', 'порядок'),
  ('obj:distance', 'место', 'расстояние', 'расстояние'), ('axis:direction', 'место', 'сторона', 'сторона света'), ('axis:side', 'место', NULL, 'сторона'),
  ('obj:value', 'оценка', 'оценка', 'ценность'), ('axis:importance', 'оценка', 'важность', 'важность'), ('axis:danger', 'оценка', 'опасность', 'опасность'), ('axis:purity', 'оценка', 'чистота', 'чистота'),
  ('axis:complexity', 'оценка', 'сложность', 'сложность'), ('axis:fame', 'оценка', 'известность', 'известность'),
  ('axis:mind', 'характер', 'ум', 'ум и характер'), ('axis:mood', 'характер', 'настроение', 'настроение'), ('axis:life', 'характер', NULL, 'живое'),
  ('axis:truth', 'логика', 'истинность', 'истинность'), ('axis:certainty', 'логика', 'определённость', 'определённость'), ('axis:possibility', 'логика', 'возможность', 'возможность'),
  ('axis:generality', 'логика', 'общность', 'общность'), ('obj:similarity', 'логика', 'сходство', 'сходство'), ('axis:completeness', 'логика', 'полнота', 'полнота'), ('axis:finiteness', 'логика', NULL, 'конечность'),
  ('obj:amount', 'число', 'количество', 'количество'), ('axis:sign', 'число', 'знак', 'знак'), ('axis:parity', 'число', 'чётность', 'чётность'), ('obj:measurement_accuracy', 'число', 'точность', 'точность'),
  ('axis:freedom', 'отношение', NULL, 'доступность'), ('axis:deixis', 'отношение', NULL, 'указание');
DELETE FROM rita_adj_axis WHERE source = 'kb:99-prop-groups';
REPLACE INTO rita_adj_axis (lemma, axis, pole, note_ru, source) VALUES
  ('рыжий', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('бурый', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('бордовый', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('бежевый', 'obj:color', 0, NULL, 'kb:99-prop-groups'),
  ('малиновый', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('бирюзовый', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('сиреневый', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('лиловый', 'obj:color', 0, NULL, 'kb:99-prop-groups'),
  ('алый', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('золотистый', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('серебристый', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('пятнистый', 'obj:color', 0, NULL, 'kb:99-prop-groups'),
  ('полосатый', 'obj:color', 0, NULL, 'kb:99-prop-groups'), ('пушистый', 'axis:texture', 0, NULL, 'kb:99-prop-groups'), ('шершавый', 'axis:texture', 0, NULL, 'kb:99-prop-groups'), ('кислый', 'obj:taste', 0, 'вкус', 'kb:99-prop-groups'),
  ('сладкий', 'obj:taste', 0, NULL, 'kb:99-prop-groups'), ('горький', 'obj:taste', 0, NULL, 'kb:99-prop-groups'), ('солёный', 'obj:taste', 0, NULL, 'kb:99-prop-groups');
REPLACE INTO rita_axis_group (axis, grp, word, title) VALUES ('obj:taste', 'вид', 'вкус', 'вкус');
