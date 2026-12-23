-- Общество и экономика: связи и факты области — назначение хозяйственных понятий и учреждений, устройство общества.
-- Метка строк — source = 'world:society/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятия уже заведены в 10-concepts.sql (одно понятие — один владелец), здесь только связи, факты и членство.
-- Сведения: обществознание, 8 класс; Большая российская энциклопедия (статьи «Экономика», «Рынок»,
-- «Заработная плата», «Прибыль», «Налог», «Банк»). Нейтрально, без политики и оценок государств
-- (Rita/docs/23-SAFETY.md).

DELETE FROM rita_relation WHERE source = 'world:society/20';
DELETE FROM rita_essence WHERE source = 'world:society/20';
DELETE FROM rita_domain_member WHERE source = 'world:society/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:enterprise', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:labor', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:service', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:wage', 'used_for', 'act:live', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:profit', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:tax', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:family_budget', 'used_for', 'act:live', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:contract', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:law', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:society', 'has_part', 'obj:human', NULL, 1, 'kb', 'world:society/20', 'kb'),
  ('obj:society', 'has_part', 'obj:enterprise', NULL, 2, 'kb', 'world:society/20', 'kb'),
  ('obj:society', 'has_part', 'obj:economy', NULL, 3, 'kb', 'world:society/20', 'kb'),
  ('obj:society', 'has_part', 'obj:law', NULL, 4, 'kb', 'world:society/20', 'kb'),
  ('obj:enterprise', 'part_of', 'obj:society', NULL, 5, 'kb', 'world:society/20', 'kb'),
  ('obj:bank', 'part_of', 'obj:society', NULL, 6, 'kb', 'world:society/20', 'kb'),
  ('obj:school', 'part_of', 'obj:society', NULL, 7, 'kb', 'world:society/20', 'kb'),
  ('obj:university', 'part_of', 'obj:society', NULL, 8, 'kb', 'world:society/20', 'kb'),
  ('obj:library', 'part_of', 'obj:society', NULL, 9, 'kb', 'world:society/20', 'kb'),
  ('obj:museum', 'part_of', 'obj:society', NULL, 10, 'kb', 'world:society/20', 'kb'),
  ('obj:contract', 'part_of', 'obj:society', NULL, 11, 'kb', 'world:society/20', 'kb'),
  ('obj:wage', 'part_of', 'obj:economy', NULL, 3, 'kb', 'world:society/20', 'kb'),
  ('obj:goods', 'part_of', 'obj:economy', NULL, 4, 'kb', 'world:society/20', 'kb'),
  ('obj:service', 'part_of', 'obj:economy', NULL, 5, 'kb', 'world:society/20', 'kb'),
  ('obj:profit', 'part_of', 'obj:economy', NULL, 6, 'kb', 'world:society/20', 'kb'),
  ('obj:tax', 'part_of', 'obj:economy', NULL, 7, 'kb', 'world:society/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:society', 3, 'fact', 'fact', '', 'Общество меняется со временем: меняются орудия труда, знания и правила совместной жизни.', 'world:society/20'),
  ('obj:enterprise', 3, 'fact', 'fact', '', 'Предприятие может выпускать товары или оказывать услуги, а его работа строится на разделении труда.', 'world:society/20'),
  ('obj:bank', 3, 'fact', 'fact', '', 'За пользование кредитом заёмщик платит банку проценты.', 'world:society/20'),
  ('obj:school', 3, 'fact', 'fact', '', 'В школе уроки идут по расписанию, а знания проверяют на контрольных и самостоятельных работах.', 'world:society/20'),
  ('obj:university', 3, 'fact', 'fact', '', 'В университете студенты учатся несколько лет и защищают выпускную работу по своей специальности.', 'world:society/20'),
  ('obj:library', 3, 'fact', 'fact', '', 'В библиотеке книги расставлены по разделам, а читателю помогает библиотекарь.', 'world:society/20'),
  ('obj:museum', 3, 'fact', 'fact', '', 'Музеи бывают исторические, художественные, научные и технические.', 'world:society/20'),
  ('obj:economy', 3, 'fact', 'fact', '', 'Экономика изучает, как общество производит, распределяет и потребляет товары и услуги.', 'world:society/20'),
  ('obj:labor', 3, 'fact', 'fact', '', 'Труд бывает ручным и машинным: машины облегчают тяжёлую работу, но ими управляет человек.', 'world:society/20'),
  ('obj:exchange', 3, 'fact', 'fact', '', 'При натуральном обмене товар меняют на товар, а с появлением денег обмен стал удобнее.', 'world:society/20'),
  ('obj:market', 3, 'fact', 'fact', '', 'Рынки бывают местными и мировыми: на мировом рынке товары продают между странами.', 'world:society/20'),
  ('obj:price', 3, 'fact', 'fact', '', 'Если товара не хватает, а покупателей много, цена обычно растёт.', 'world:society/20'),
  ('obj:wage', 3, 'fact', 'fact', '', 'Размер заработной платы зависит от квалификации работника, сложности труда и условий работы.', 'world:society/20'),
  ('obj:demand', 3, 'fact', 'fact', '', 'Спрос зависит от цены товара, доходов покупателей и их потребностей.', 'world:society/20'),
  ('obj:supply', 3, 'fact', 'fact', '', 'Предложение растёт, когда производители могут изготовить больше товара и продать его с выгодой.', 'world:society/20'),
  ('obj:goods', 3, 'fact', 'fact', '', 'Товары бывают потребительскими, для личного использования, и производственными, для предприятий.', 'world:society/20'),
  ('obj:service', 3, 'fact', 'fact', '', 'Услуги оказывают врачи, учителя, парикмахеры, водители и многие другие работники.', 'world:society/20'),
  ('obj:profit', 3, 'fact', 'fact', '', 'Часть прибыли предприятие направляет на развитие, а часть может выплатить владельцам.', 'world:society/20'),
  ('obj:tax', 3, 'fact', 'fact', '', 'Налоги платят люди и предприятия, а собранные средства идут на общие нужды.', 'world:society/20'),
  ('obj:family_budget', 3, 'fact', 'fact', '', 'В бюджете семьи расходы не должны превышать доходы, иначе появляется долг.', 'world:society/20'),
  ('obj:contract', 3, 'fact', 'fact', '', 'В договоре указывают стороны, предмет, сроки и обязанности.', 'world:society/20'),
  ('obj:law', 3, 'fact', 'fact', '', 'Законы регулируют важные стороны жизни общества и защищают права людей.', 'world:society/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'obj:work', 'world:society/20'),
  ('dom:society', 'obj:profession', 'world:society/20'),
  ('dom:society', 'obj:shop', 'world:society/20');
