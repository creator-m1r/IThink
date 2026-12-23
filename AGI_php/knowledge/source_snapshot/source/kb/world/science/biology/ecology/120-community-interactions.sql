-- Экология, раунд 18, задача 2: сообщества, трофические роли,
-- взаимодействия организмов и экологические сукцессии.
-- Метка строк — source = 'world:ecology/120'.
-- Источники: Большая российская энциклопедия, статьи «Биоценоз»,
-- «Сукцессия», «Конкуренция», «Хищничество», «Разложение»;
-- учебник биологии для 9 класса, разделы «Сообщества» и «Экосистемы».

DELETE FROM rita_concept WHERE source = 'world:ecology/120';
DELETE FROM rita_relation WHERE source = 'world:ecology/120';
DELETE FROM rita_essence WHERE source = 'world:ecology/120';
DELETE FROM rita_domain_member WHERE source = 'world:ecology/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ecological_community', 'object', 'сообщество', 'экологический', '', 'n', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:trophic_guild', 'object', 'гильдия', 'трофический', '', 'f', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:eco_decomposer', 'object', 'редуцент', '', '', 'm', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:detritivore', 'object', 'потребитель', '', 'детрит:gen_sg', 'm', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:commensalism', 'object', 'комменсализм', '', '', 'm', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:ecological_predation', 'object', 'хищничество', 'экологический', '', 'n', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:ecological_succession', 'object', 'сукцессия', 'экологический', '', 'f', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:primary_succession', 'object', 'сукцессия', 'первичный', '', 'f', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:secondary_succession', 'object', 'сукцессия', 'вторичный', '', 'f', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:climax_community', 'object', 'климакс', '', 'сообщество:gen_sg', 'm', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:community_structure', 'object', 'структура', '', 'сообщество:gen_sg', 'f', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:species_evenness', 'object', 'выравненность', 'видовой', '', 'f', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:ecological_dominance', 'object', 'доминирование', 'экологический', '', 'n', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:resource_partitioning', 'object', 'разделение', 'ресурсный', '', 'n', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:ecological_network', 'object', 'сеть', 'экологический', '', 'f', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:invasion_pressure', 'object', 'давление', 'инвазионный', '', 'n', 'kb', 'world:ecology/120', 'kb', NULL),
  ('obj:habitat_quality', 'object', 'качество', '', 'местообитание:gen_sg', 'n', 'kb', 'world:ecology/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecological_community', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:trophic_guild', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:eco_decomposer', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:detritivore', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:commensalism', 'is_a', 'obj:symbiosis', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_predation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_succession', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:primary_succession', 'is_a', 'obj:ecological_succession', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:secondary_succession', 'is_a', 'obj:ecological_succession', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:climax_community', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:community_structure', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:species_evenness', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_dominance', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:resource_partitioning', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_network', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:invasion_pressure', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:habitat_quality', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_community', 'has_part', 'obj:eco_producer', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_community', 'has_part', 'obj:eco_consumer', NULL, 2, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_community', 'has_part', 'obj:eco_decomposer', NULL, 3, 'kb', 'world:ecology/120', 'kb'),
  ('obj:eco_decomposer', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:detritivore', 'part_of', 'obj:ecological_community', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:trophic_guild', 'part_of', 'obj:ecological_community', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_community', 'has_part', 'obj:trophic_guild', NULL, 4, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_network', 'has_part', 'obj:food_web', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:food_web', 'part_of', 'obj:ecological_network', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_community', 'has_quality', 'obj:community_structure', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_community', 'has_quality', 'obj:species_evenness', NULL, 2, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_community', 'has_quality', 'obj:ecological_dominance', NULL, 3, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_community', 'has_quality', 'obj:habitat_quality', NULL, 4, 'kb', 'world:ecology/120', 'kb'),
  ('obj:resource_partitioning', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_network', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/120', 'kb'),
  ('obj:ecological_succession', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ecological_community', 1, 'essential', 'is_a', 'obj:nat_community', 'экологическое сообщество — совокупность популяций разных видов, совместно обитающих на территории и связанных между собой', 'world:ecology/120'),
  ('obj:trophic_guild', 1, 'essential', 'is_a', 'obj:nat_community', 'трофическая гильдия — группа организмов, использующих сходные пищевые ресурсы и занимающих сходное положение в пищевых связях', 'world:ecology/120'),
  ('obj:eco_decomposer', 1, 'essential', 'is_a', 'obj:organism', 'редуцент — организм, разлагающий мёртвое органическое вещество до более простых неорганических соединений', 'world:ecology/120'),
  ('obj:eco_decomposer', 2, 'fact', 'fact', '', 'К редуцентам относятся многие бактерии и грибы.', 'world:ecology/120'),
  ('obj:detritivore', 1, 'essential', 'is_a', 'obj:organism', 'потребитель детрита — организм, питающийся мёртвым органическим веществом и его частицами', 'world:ecology/120'),
  ('obj:commensalism', 1, 'essential', 'is_a', 'obj:symbiosis', 'комменсализм — форма совместного существования, при которой один организм получает пользу, а другой не получает заметной пользы или вреда', 'world:ecology/120'),
  ('obj:ecological_predation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'экологическое хищничество — взаимодействие, при котором один организм ловит и поедает другой организм', 'world:ecology/120'),
  ('obj:ecological_succession', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'экологическая сукцессия — закономерная смена сообществ на одной территории во времени', 'world:ecology/120'),
  ('obj:primary_succession', 1, 'essential', 'is_a', 'obj:ecological_succession', 'первичная сукцессия — развитие сообщества на участке, где прежде не было почвы и живого сообщества', 'world:ecology/120'),
  ('obj:secondary_succession', 1, 'essential', 'is_a', 'obj:ecological_succession', 'вторичная сукцессия — восстановительная смена сообществ на участке, где после нарушения сохранились почва или живые организмы', 'world:ecology/120'),
  ('obj:climax_community', 1, 'essential', 'is_a', 'obj:nat_community', 'климакс сообщества — относительно устойчивое сообщество, формирующееся на поздней стадии сукцессии', 'world:ecology/120'),
  ('obj:community_structure', 1, 'essential', 'is_a', 'obj:feature', 'структура сообщества — состав видов и характер распределения их численности и ролей в сообществе', 'world:ecology/120'),
  ('obj:species_evenness', 1, 'essential', 'is_a', 'obj:feature', 'видовая выравненность — степень близости численности разных видов в сообществе', 'world:ecology/120'),
  ('obj:ecological_dominance', 1, 'essential', 'is_a', 'obj:feature', 'экологическое доминирование — преобладание вида по численности, биомассе или влиянию в сообществе', 'world:ecology/120'),
  ('obj:resource_partitioning', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'ресурсное разделение — использование конкурирующими видами разных частей общего ресурса или разных условий', 'world:ecology/120'),
  ('obj:ecological_network', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'экологическая сеть — совокупность взаимодействий между организмами и условиями среды в экосистеме', 'world:ecology/120'),
  ('obj:invasion_pressure', 1, 'essential', 'is_a', 'obj:feature', 'инвазионное давление — влияние инвазивного вида на местные виды и связи сообщества', 'world:ecology/120'),
  ('obj:habitat_quality', 1, 'essential', 'is_a', 'obj:feature', 'качество местообитания — совокупность условий, определяющих пригодность местообитания для жизни и размножения организма', 'world:ecology/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.ecology', 'obj:ecological_community', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:trophic_guild', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:eco_decomposer', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:detritivore', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:commensalism', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:ecological_predation', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:ecological_succession', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:primary_succession', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:secondary_succession', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:climax_community', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:community_structure', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:species_evenness', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:ecological_dominance', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:resource_partitioning', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:ecological_network', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:invasion_pressure', 'world:ecology/120'),
  ('dom:science.biology.ecology', 'obj:habitat_quality', 'world:ecology/120');
