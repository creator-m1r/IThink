-- Биология: царства живого и группы животных — микроорганизмы, бактерии, грибы, насекомые, позвоночные и
-- беспозвоночные, млекопитающие, рептилии (пресмыкающиеся), земноводные, хищники, травоядные, динозавры.
-- Метка строк — source = 'world:biology/10'.
-- Источники: Encyclopaedia Britannica, статьи «Bacteria», «Insect», «Mammal», «Dinosaur»;
-- International Commission on Stratigraphy, International Chronostratigraphic Chart, граница мела и палеогена.

DELETE FROM rita_concept WHERE source = 'world:biology/10';
DELETE FROM rita_relation WHERE source = 'world:biology/10';
DELETE FROM rita_essence WHERE source = 'world:biology/10';
DELETE FROM rita_domain_member WHERE source = 'world:biology/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:microorganism', 'object', 'микроорганизм', '', '', 'm', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:bacteria', 'object', 'бактерия', '', '', 'f', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:fungus', 'object', 'гриб', '', '', 'm', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:insect', 'object', 'насекомое', '', '', 'n', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:mammal', 'object', 'млекопитающее', '', '', 'n', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:reptile', 'object', 'рептилия', '', '', 'f', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:amphibian', 'object', 'земноводное', '', '', 'n', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:vertebrate', 'object', 'животное', 'позвоночный', '', 'n', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:invertebrate', 'object', 'животное', 'беспозвоночный', '', 'n', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:predator', 'object', 'хищник', '', '', 'm', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:herbivore', 'object', 'животное', 'травоядный', '', 'n', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:dinosaur', 'object', 'динозавр', '', '', 'm', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:wild_animal', 'object', 'животное', 'дикий', '', 'n', 'kb', 'world:biology/10', 'kb', NULL),
  ('obj:domestic_animal', 'object', 'животное', 'домашний', '', 'n', 'kb', 'world:biology/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:microorganism', 'is_a', 'obj:living', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:bacteria', 'is_a', 'obj:living', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:fungus', 'is_a', 'obj:living', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:vertebrate', 'is_a', 'obj:animal', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:invertebrate', 'is_a', 'obj:animal', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:insect', 'is_a', 'obj:invertebrate', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:insect', 'is_a', 'obj:animal', NULL, 2, 'kb', 'world:biology/10', 'kb'),
  ('obj:mammal', 'is_a', 'obj:vertebrate', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:mammal', 'is_a', 'obj:animal', NULL, 2, 'kb', 'world:biology/10', 'kb'),
  ('obj:reptile', 'is_a', 'obj:vertebrate', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:reptile', 'is_a', 'obj:animal', NULL, 2, 'kb', 'world:biology/10', 'kb'),
  ('obj:amphibian', 'is_a', 'obj:vertebrate', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:amphibian', 'is_a', 'obj:animal', NULL, 2, 'kb', 'world:biology/10', 'kb'),
  ('obj:predator', 'is_a', 'obj:animal', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:herbivore', 'is_a', 'obj:animal', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:dinosaur', 'is_a', 'obj:reptile', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:wild_animal', 'is_a', 'obj:animal', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:domestic_animal', 'is_a', 'obj:animal', NULL, 1, 'kb', 'world:biology/10', 'kb'),
  ('obj:cat', 'is_a', 'obj:mammal', NULL, 3, 'kb', 'world:biology/10', 'kb'),
  ('obj:dog', 'is_a', 'obj:mammal', NULL, 3, 'kb', 'world:biology/10', 'kb'),
  ('obj:bird', 'is_a', 'obj:vertebrate', NULL, 3, 'kb', 'world:biology/10', 'kb'),
  ('obj:fish', 'is_a', 'obj:vertebrate', NULL, 3, 'kb', 'world:biology/10', 'kb'),
  ('obj:cat', 'is_a', 'obj:domestic_animal', NULL, 4, 'kb', 'world:biology/10', 'kb'),
  ('obj:dog', 'is_a', 'obj:domestic_animal', NULL, 4, 'kb', 'world:biology/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:microorganism', 1, 'essential', 'is_a', 'obj:microorganism', 'микроорганизм — организм, обычно слишком малый для рассмотрения невооружённым глазом; к микроорганизмам относятся многие бактерии и одноклеточные грибы', 'world:biology/10'),
  ('obj:microorganism', 2, 'fact', 'fact', '', 'Микроорганизмы есть почти везде: в почве, воде, воздухе и в телах других живых существ.', 'world:biology/10'),
  ('obj:bacteria', 1, 'essential', 'is_a', 'obj:bacteria', 'бактерия — организм без оформленного клеточного ядра, обычно одноклеточный и микроскопический; бактерии составляют отдельную от архей группу прокариот', 'world:biology/10'),
  ('obj:bacteria', 2, 'fact', 'fact', '', 'Бактерии — одни из самых древних живых организмов на Земле.', 'world:biology/10'),
  ('obj:fungus', 1, 'essential', 'is_a', 'obj:fungus', 'гриб — живое существо, которое питается готовыми органическими веществами и обычно растёт грибницей в почве или другой среде', 'world:biology/10'),
  ('obj:fungus', 2, 'fact', 'fact', '', 'Грибы не растения и не животные: учёные выделяют их в отдельное царство.', 'world:biology/10'),
  ('obj:insect', 1, 'essential', 'is_a', 'obj:insect', 'насекомое — беспозвоночное животное, взрослые особи которого обычно имеют шесть ног и тело из трёх отделов: головы, груди и брюшка', 'world:biology/10'),
  ('obj:insect', 2, 'fact', 'fact', '', 'Насекомые — самая многочисленная группа животных: описано больше миллиона видов.', 'world:biology/10'),
  ('obj:mammal', 1, 'essential', 'is_a', 'obj:mammal', 'млекопитающее — позвоночное животное, которое выкармливает детёнышей молоком: молоко вырабатывают молочные железы самок; для млекопитающих характерен волосяной покров', 'world:biology/10'),
  ('obj:mammal', 2, 'fact', 'fact', '', 'К млекопитающим относятся киты, дельфины и летучие мыши.', 'world:biology/10'),
  ('obj:reptile', 1, 'essential', 'is_a', 'obj:reptile', 'рептилия — позвоночное животное из группы пресмыкающихся; современные рептилии имеют кожу с роговыми чешуями или щитками', 'world:biology/10'),
  ('obj:reptile', 2, 'fact', 'fact', '', 'К рептилиям относятся ящерицы, змеи, черепахи и крокодилы.', 'world:biology/10'),
  ('obj:amphibian', 1, 'essential', 'is_a', 'obj:amphibian', 'земноводное — позвоночное животное, у многих видов которого развитие включает водную личиночную стадию и метаморфоз', 'world:biology/10'),
  ('obj:amphibian', 2, 'fact', 'fact', '', 'К земноводным относятся лягушки, жабы и тритоны.', 'world:biology/10'),
  ('obj:vertebrate', 1, 'essential', 'is_a', 'obj:vertebrate', 'позвоночное животное — животное из группы хордовых, для представителей которой характерны череп и позвоночник или его зачатки', 'world:biology/10'),
  ('obj:vertebrate', 2, 'fact', 'fact', '', 'У большинства позвоночных позвоночник состоит из костных или хрящевых позвонков.', 'world:biology/10'),
  ('obj:invertebrate', 1, 'essential', 'is_a', 'obj:invertebrate', 'беспозвоночное животное — животное без позвоночника; к беспозвоночным относятся насекомые, моллюски, черви и ракообразные', 'world:biology/10'),
  ('obj:invertebrate', 2, 'fact', 'fact', '', 'Большинство видов животных на Земле — беспозвоночные.', 'world:biology/10'),
  ('obj:predator', 1, 'essential', 'is_a', 'obj:predator', 'хищник — животное, которое охотится на других животных и питается ими', 'world:biology/10'),
  ('obj:predator', 2, 'fact', 'fact', '', 'Хищники сами могут становиться добычей других животных.', 'world:biology/10'),
  ('obj:herbivore', 1, 'essential', 'is_a', 'obj:herbivore', 'травоядное животное — животное, которое питается в основном растениями', 'world:biology/10'),
  ('obj:herbivore', 2, 'fact', 'fact', '', 'Травоядные служат пищей хищникам и влияют на рост растений.', 'world:biology/10'),
  ('obj:dinosaur', 1, 'essential', 'is_a', 'obj:dinosaur', 'динозавр — представитель группы пресмыкающихся, возникшей в мезозойскую эру и включающей современных птиц', 'world:biology/10'),
  ('obj:dinosaur', 2, 'fact', 'fact', '', 'Нептичьи динозавры вымерли около шестидесяти шести миллионов лет назад.', 'world:biology/10'),
  ('obj:wild_animal', 1, 'essential', 'is_a', 'obj:wild_animal', 'дикое животное — животное, принадлежащее к неодомашненной популяции', 'world:biology/10'),
  ('obj:domestic_animal', 1, 'essential', 'is_a', 'obj:domestic_animal', 'домашнее животное — животное одомашненной популяции, изменённой человеком на протяжении поколений', 'world:biology/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:microorganism', 'world:biology/10'),
  ('dom:science.biology', 'obj:bacteria', 'world:biology/10'),
  ('dom:science.biology', 'obj:fungus', 'world:biology/10'),
  ('dom:science.biology', 'obj:insect', 'world:biology/10'),
  ('dom:science.biology', 'obj:mammal', 'world:biology/10'),
  ('dom:science.biology', 'obj:reptile', 'world:biology/10'),
  ('dom:science.biology', 'obj:amphibian', 'world:biology/10'),
  ('dom:science.biology', 'obj:vertebrate', 'world:biology/10'),
  ('dom:science.biology', 'obj:invertebrate', 'world:biology/10'),
  ('dom:science.biology', 'obj:predator', 'world:biology/10'),
  ('dom:science.biology', 'obj:herbivore', 'world:biology/10'),
  ('dom:science.biology', 'obj:dinosaur', 'world:biology/10'),
  ('dom:science.biology', 'obj:wild_animal', 'world:biology/10'),
  ('dom:science.biology', 'obj:domestic_animal', 'world:biology/10'),
  ('dom:science.biology', 'obj:cat', 'world:biology/10'),
  ('dom:science.biology', 'obj:dog', 'world:biology/10'),
  ('dom:science.biology', 'obj:bird', 'world:biology/10'),
  ('dom:science.biology', 'obj:fish', 'world:biology/10');
