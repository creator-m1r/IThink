-- Экология, задача 1: базовые понятия о сообществах, потоках вещества и взаимодействиях организмов.
-- Метка строк — source = 'world:ecology/60'.
-- Источники: Большая российская энциклопедия, статьи «Биоценоз», «Биотоп», «Биосфера»,
-- «Экологическая ниша», «Симбиоз», «Сукцессия»; учебник биологии для 9 класса, раздел «Экология».

DELETE FROM rita_concept WHERE source = 'world:ecology/60';
DELETE FROM rita_relation WHERE source = 'world:ecology/60';
DELETE FROM rita_essence WHERE source = 'world:ecology/60';
DELETE FROM rita_domain_member WHERE source = 'world:ecology/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:biocenosis', 'object', 'биоценоз', '', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:biotope', 'object', 'биотоп', '', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:biosphere', 'object', 'биосфера', '', '', 'f', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:ecological_niche', 'object', 'ниша', 'экологический', '', 'f', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:eco_producer', 'object', 'производитель', '', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:eco_consumer', 'object', 'потребитель', '', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:decomposer', 'object', 'разрушитель', '', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:food_web', 'object', 'сеть', 'пищевой', '', 'f', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:trophic_level', 'object', 'уровень', 'трофический', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:symbiosis', 'object', 'симбиоз', '', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:mutualism', 'object', 'мутуализм', '', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:parasitism', 'object', 'паразитизм', '', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:ecological_competition', 'object', 'конкуренция', 'экологический', '', 'f', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:succession', 'object', 'сукцессия', '', '', 'f', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:limiting_factor', 'object', 'фактор', 'ограничивающий', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:invasive_species', 'object', 'вид', 'инвазивный', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL),
  ('obj:indicator_species', 'object', 'вид', 'индикаторный', '', 'm', 'kb', 'world:ecology/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:biocenosis', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:biotope', 'is_a', 'obj:habitat', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:biosphere', 'is_a', 'obj:ecosystem', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:ecological_niche', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:eco_producer', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:eco_consumer', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:decomposer', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:food_web', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:trophic_level', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:symbiosis', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:mutualism', 'is_a', 'obj:symbiosis', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:parasitism', 'is_a', 'obj:symbiosis', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:ecological_competition', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:succession', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:limiting_factor', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:invasive_species', 'is_a', 'obj:species', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:indicator_species', 'is_a', 'obj:species', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:ecosystem', 'has_part', 'obj:biocenosis', NULL, 1, 'kb', 'world:ecology/60', 'kb'),
  ('obj:ecosystem', 'has_part', 'obj:biotope', NULL, 2, 'kb', 'world:ecology/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:biocenosis', 1, 'essential', 'is_a', 'obj:nat_community', 'биоценоз — сообщество живых организмов разных видов, совместно обитающих на одной территории и связанных между собой', 'world:ecology/60'),
  ('obj:biocenosis', 2, 'fact', 'fact', '', 'В биоценоз входят растения, животные, грибы и микроорганизмы.', 'world:ecology/60'),
  ('obj:biotope', 1, 'essential', 'is_a', 'obj:habitat', 'биотоп — участок среды с относительно однородными условиями, который занимает определённое сообщество организмов', 'world:ecology/60'),
  ('obj:biotope', 2, 'fact', 'fact', '', 'К неживым условиям биотопа относятся температура, влажность, свет, почва и состав воды.', 'world:ecology/60'),
  ('obj:biosphere', 1, 'essential', 'is_a', 'obj:ecosystem', 'биосфера — оболочка Земли, заселённая живыми организмами и преобразуемая их жизнедеятельностью', 'world:ecology/60'),
  ('obj:biosphere', 2, 'fact', 'fact', '', 'Биосфера включает части атмосферы, гидросферы и верхней части литосферы.', 'world:ecology/60'),
  ('obj:ecological_niche', 1, 'essential', 'is_a', 'obj:feature', 'экологическая ниша — совокупность условий жизни вида и его роли в экосистеме', 'world:ecology/60'),
  ('obj:ecological_niche', 2, 'fact', 'fact', '', 'Два вида с полностью совпадающими экологическими нишами долго не сохраняются в одном сообществе.', 'world:ecology/60'),
  ('obj:eco_producer', 1, 'essential', 'is_a', 'obj:organism', 'производитель — организм, который создаёт органические вещества из неорганических, обычно используя энергию света', 'world:ecology/60'),
  ('obj:eco_producer', 2, 'fact', 'fact', '', 'К производителям относятся зелёные растения, водоросли и некоторые бактерии.', 'world:ecology/60'),
  ('obj:eco_consumer', 1, 'essential', 'is_a', 'obj:organism', 'потребитель — организм, который получает органические вещества, питаясь другими организмами или их остатками', 'world:ecology/60'),
  ('obj:eco_consumer', 2, 'fact', 'fact', '', 'Животные относятся к потребителям, потому что не создают пищу из неорганических веществ.', 'world:ecology/60'),
  ('obj:decomposer', 1, 'essential', 'is_a', 'obj:organism', 'разрушитель — организм, разлагающий мёртвое органическое вещество до более простых соединений', 'world:ecology/60'),
  ('obj:decomposer', 2, 'fact', 'fact', '', 'Главные разрушители в природе — многие бактерии и грибы.', 'world:ecology/60'),
  ('obj:food_web', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'пищевая сеть — совокупность связанных пищевых цепей в сообществе', 'world:ecology/60'),
  ('obj:food_web', 2, 'fact', 'fact', '', 'Один организм может быть звеном нескольких пищевых цепей.', 'world:ecology/60'),
  ('obj:trophic_level', 1, 'essential', 'is_a', 'obj:feature', 'трофический уровень — положение организма или группы организмов в пищевой цепи по способу получения пищи', 'world:ecology/60'),
  ('obj:trophic_level', 2, 'fact', 'fact', '', 'Производители занимают первый трофический уровень.', 'world:ecology/60'),
  ('obj:symbiosis', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'симбиоз — длительное совместное существование организмов разных видов', 'world:ecology/60'),
  ('obj:symbiosis', 2, 'fact', 'fact', '', 'При симбиозе отношения организмов могут быть взаимовыгодными, полезными для одного или нейтральными для другого.', 'world:ecology/60'),
  ('obj:mutualism', 1, 'essential', 'is_a', 'obj:symbiosis', 'мутуализм — форма симбиоза, при которой оба организма получают пользу', 'world:ecology/60'),
  ('obj:mutualism', 2, 'fact', 'fact', '', 'Опыление цветковых растений насекомыми часто является примером мутуализма.', 'world:ecology/60'),
  ('obj:parasitism', 1, 'essential', 'is_a', 'obj:symbiosis', 'паразитизм — форма взаимодействия, при которой паразит получает пользу, а хозяин испытывает вред', 'world:ecology/60'),
  ('obj:parasitism', 2, 'fact', 'fact', '', 'Паразит обычно использует хозяина как источник пищи и место обитания.', 'world:ecology/60'),
  ('obj:ecological_competition', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'экологическая конкуренция — взаимодействие организмов, которым нужны одни и те же ограниченные ресурсы', 'world:ecology/60'),
  ('obj:ecological_competition', 2, 'fact', 'fact', '', 'Организмы конкурируют за пищу, воду, свет, убежища и место для размножения.', 'world:ecology/60'),
  ('obj:succession', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'сукцессия — закономерная смена сообществ на одной территории с течением времени', 'world:ecology/60'),
  ('obj:succession', 2, 'fact', 'fact', '', 'После пожара на месте леса постепенно сменяют друг друга разные сообщества.', 'world:ecology/60'),
  ('obj:limiting_factor', 1, 'essential', 'is_a', 'obj:feature', 'ограничивающий фактор — условие среды, которое сдерживает рост, размножение или распространение организма', 'world:ecology/60'),
  ('obj:limiting_factor', 2, 'fact', 'fact', '', 'Для растения ограничивающим фактором может стать недостаток воды, света или минеральных веществ.', 'world:ecology/60'),
  ('obj:invasive_species', 1, 'essential', 'is_a', 'obj:species', 'инвазивный вид — вид, распространение которого за пределами исходного ареала наносит вред местным сообществам или хозяйству', 'world:ecology/60'),
  ('obj:invasive_species', 2, 'fact', 'fact', '', 'Инвазивный вид может вытеснять местные виды и изменять структуру сообщества.', 'world:ecology/60'),
  ('obj:indicator_species', 1, 'essential', 'is_a', 'obj:species', 'индикаторный вид — вид, присутствие или состояние которого показывает определённые условия среды', 'world:ecology/60'),
  ('obj:indicator_species', 2, 'fact', 'fact', '', 'По лишайникам часто оценивают загрязнение воздуха, потому что они чувствительны к его составу.', 'world:ecology/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.ecology', 'obj:biocenosis', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:biotope', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:biosphere', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:ecological_niche', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:eco_producer', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:eco_consumer', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:decomposer', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:food_web', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:trophic_level', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:symbiosis', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:mutualism', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:parasitism', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:ecological_competition', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:succession', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:limiting_factor', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:invasive_species', 'world:ecology/60'),
  ('dom:science.biology.ecology', 'obj:indicator_species', 'world:ecology/60');
