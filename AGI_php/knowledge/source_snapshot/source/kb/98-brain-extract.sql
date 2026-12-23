-- Рита: дополнительные правила разбора (D-184m) — «глагол + предлог + падеж → связь» для полей псевдокода, которых
-- не было в 93-brain-understand.sql: пища, место работы, вхождение, место роста, свойство, содержимое. Найдены по
-- пропускам разбора рассказов (журнал слабых мест, вид «пропуск»). Остальное Рита выводит сама на примерах учителя
-- (rita_extract_learn). Идёт после 93-го: тот очищает таблицу и пишет свои строки.
REPLACE INTO rita_extract_rule (scheme, head, prep, gram, rel, theme, ord, note_ru) VALUES
  ('verb', 'питаться', '', 'ins', 'eats', 'subj', 30, 'kb:98-brain-extract · лиса питается мышами'),
  ('verb', 'кормиться', '', 'ins', 'eats', 'subj', 31, 'kb:98-brain-extract · птицы кормятся семенами'),
  ('verb', 'есть', '', 'acc', 'eats', 'subj', 32, 'kb:98-brain-extract · заяц ест траву'),
  ('verb', 'поедать', '', 'acc', 'eats', 'subj', 33, 'kb:98-brain-extract · гусеницы поедают листья'),
  ('verb', 'работать', 'в', 'prep', 'works_in', 'subj', 34, 'kb:98-brain-extract · пекарь работает в пекарне'),
  ('verb', 'работать', 'на', 'prep', 'works_in', 'subj', 35, 'kb:98-brain-extract · сварщик работает на заводе'),
  ('verb', 'трудиться', 'в', 'prep', 'works_in', 'subj', 36, 'kb:98-brain-extract · врач трудится в больнице'),
  ('verb', 'входить', 'в', 'acc', 'part_of', 'subj', 37, 'kb:98-brain-extract · поршень входит в двигатель'),
  ('verb', 'расти', 'в', 'prep', 'lives_in', 'subj', 38, 'kb:98-brain-extract · клюква растёт в болоте'),
  ('verb', 'расти', 'на', 'prep', 'lives_in', 'subj', 39, 'kb:98-brain-extract · мох растёт на камнях'),
  ('verb', 'находиться', 'в', 'prep', 'lives_in', 'subj', 40, 'kb:98-brain-extract · сердце находится в груди'),
  ('verb', 'находиться', 'на', 'prep', 'lives_in', 'subj', 41, 'kb:98-brain-extract · кнопка находится на панели'),
  ('verb', 'встречаться', 'в', 'prep', 'lives_in', 'subj', 42, 'kb:98-brain-extract · окунь встречается в реках'),
  ('verb', 'обладать', '', 'ins', 'has_quality', 'subj', 43, 'kb:98-brain-extract · сталь обладает прочностью'),
  ('verb', 'содержать', '', 'acc', 'made_from', 'subj', 44, 'kb:98-brain-extract · молоко содержит белок'),
  ('verb', 'включать', '', 'acc', 'has_part', 'subj', 45, 'kb:98-brain-extract · набор включает ключи'),
  ('part_word', 'часть', '', 'gen', 'part_of', 'subj', 50, 'kb:98-brain-extract · монитор является частью компьютера'),
  ('part_word', 'элемент', '', 'gen', 'part_of', 'subj', 51, 'kb:98-brain-extract · поршень — элемент двигателя'),
  ('part_word', 'компонент', '', 'gen', 'part_of', 'subj', 52, 'kb:98-brain-extract · белок — компонент пищи'),
  ('part_word', 'звено', '', 'gen', 'part_of', 'subj', 53, 'kb:98-brain-extract · заяц — звено пищевой цепи'),
  ('part_word', 'деталь', '', 'gen', 'part_of', 'subj', 54, 'kb:98-brain-extract · шестерня — деталь механизма');

-- Не части (D-186m): после «иметь» эти слова — устойчивый оборот или свойство, а не часть («имеет важное значение»,
-- «имеют достижения», «имеет право»). Читает RitaRead::frameOk.
DELETE FROM rita_order WHERE tbl = 'extract.not_part' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('extract.not_part', 1, 1, 'значение', 'skip', 'kb:98-brain-extract · имеет важное значение'),
  ('extract.not_part', 1, 2, 'смысл', 'skip', 'kb:98-brain-extract · имеет смысл'),
  ('extract.not_part', 1, 3, 'право', 'skip', 'kb:98-brain-extract · имеет право'),
  ('extract.not_part', 1, 4, 'возможность', 'skip', 'kb:98-brain-extract · имеет возможность'),
  ('extract.not_part', 1, 5, 'достижение', 'skip', 'kb:98-brain-extract · имеют достижения'),
  ('extract.not_part', 1, 6, 'вклад', 'skip', 'kb:98-brain-extract · имеет вклад'),
  ('extract.not_part', 1, 7, 'влияние', 'skip', 'kb:98-brain-extract · имеет влияние'),
  ('extract.not_part', 1, 8, 'отношение', 'skip', 'kb:98-brain-extract · имеет отношение'),
  ('extract.not_part', 1, 9, 'вид', 'skip', 'kb:98-brain-extract · имеет вид'),
  ('extract.not_part', 1, 10, 'форма', 'skip', 'kb:98-brain-extract · имеет форму — свойство'),
  ('extract.not_part', 1, 11, 'цвет', 'skip', 'kb:98-brain-extract · имеет цвет — свойство'),
  ('extract.not_part', 1, 12, 'размер', 'skip', 'kb:98-brain-extract · имеет размер — свойство'),
  ('extract.not_part', 1, 13, 'опыт', 'skip', 'kb:98-brain-extract · имеет опыт'),
  ('extract.not_part', 1, 14, 'успех', 'skip', 'kb:98-brain-extract · имеет успех'),
  ('extract.not_part', 1, 15, 'популярность', 'skip', 'kb:98-brain-extract · имеет популярность'),
  ('extract.not_part', 1, 16, 'история', 'skip', 'kb:98-brain-extract · имеет долгую историю');

-- Вопрос о частях со словом «какой» (D-188m, экзамен: 0 из 25): «Из каких частей состоит велосипед?» шёл в признак из
-- сцены (строка 170 «какая лампа?»); глагол «состоять» решает — это вопрос о частях. Строка с цифрой исполнителя 8.
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 168, 'qword = q:which and verb = состоять', 'out:has_part', NULL, 'из каких частей состоит велосипед? — части, а не признак', 'human', 'Из каких частей состоит велосипед?');
