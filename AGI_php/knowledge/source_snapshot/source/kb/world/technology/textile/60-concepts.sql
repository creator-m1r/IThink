-- Текстиль и одежда: новые понятия о волокнах, строении полотна, отделке и деталях одежды.
-- Метка строк — source = 'world:textile/60'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Текстильные волокна», «Ткачество» и «Отделка»;
-- учебник «Материаловедение швейного производства».

DELETE FROM rita_concept WHERE source = 'world:textile/60';
DELETE FROM rita_relation WHERE source = 'world:textile/60';
DELETE FROM rita_essence WHERE source = 'world:textile/60';
DELETE FROM rita_domain_member WHERE source = 'world:textile/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:textile_fiber', 'object', 'волокно', 'текстильный', '', 'n', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:textile_warp', 'object', 'нить', 'основной текстильный', '', 'f', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:textile_weft', 'object', 'нить', 'уточный текстильный', '', 'f', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:carding', 'object', 'чесание', '', '', 'n', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:combing', 'object', 'гребнечесание', '', '', 'n', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:roving', 'object', 'ровница', '', '', 'f', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:fabric_printing', 'object', 'печать', 'текстильный', '', 'f', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:bleaching', 'object', 'отбеливание', '', '', 'n', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:textile_finishing', 'object', 'отделка', 'текстильный', '', 'f', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:felting', 'object', 'валяние', '', '', 'n', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:nonwoven_fabric', 'object', 'полотно', 'нетканый', '', 'n', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:lace', 'object', 'кружево', '', '', 'n', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:embroidery', 'object', 'вышивка', '', '', 'f', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:collar', 'object', 'воротник', '', '', 'm', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:sleeve', 'object', 'рукав', '', '', 'm', 'kb', 'world:textile/60', 'kb', NULL),
  ('obj:pocket', 'object', 'карман', '', '', 'm', 'kb', 'world:textile/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:textile_fiber', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:textile_warp', 'is_a', 'obj:textile_thread', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:textile_weft', 'is_a', 'obj:textile_thread', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:carding', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:combing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:roving', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:fabric_printing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:bleaching', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:textile_finishing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:felting', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:nonwoven_fabric', 'is_a', 'obj:fabric', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:lace', 'is_a', 'obj:fabric', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:embroidery', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:collar', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:sleeve', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:pocket', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:carding', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:combing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:fabric_printing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:bleaching', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:textile_finishing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:felting', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:embroidery', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:nonwoven_fabric', 'made_from', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/60', 'kb'),
  ('obj:lace', 'made_from', 'obj:textile_thread', NULL, 1, 'kb', 'world:textile/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:textile_fiber', 1, 'essential', 'is_a', 'obj:material', 'текстильное волокно — гибкое тонкое тело растительного, животного или химического происхождения, из которого получают нити и полотна', 'world:textile/60'),
  ('obj:textile_warp', 1, 'essential', 'is_a', 'obj:textile_thread', 'основная текстильная нить — продольная нить ткани, натянутая на ткацком станке до переплетения с утком', 'world:textile/60'),
  ('obj:textile_weft', 1, 'essential', 'is_a', 'obj:textile_thread', 'уточная текстильная нить — поперечная нить ткани, которую проводят между нитями основы', 'world:textile/60'),
  ('obj:carding', 1, 'essential', 'is_a', 'obj:activity', 'чесание — обработка волокнистого материала игольчатыми поверхностями для распрямления и очистки волокон', 'world:textile/60'),
  ('obj:combing', 1, 'essential', 'is_a', 'obj:activity', 'гребнечесание — обработка волокон гребнями для их выравнивания и удаления коротких волокон', 'world:textile/60'),
  ('obj:roving', 1, 'essential', 'is_a', 'obj:material', 'ровница — рыхлый слегка скрученный продукт подготовки волокон перед прядением', 'world:textile/60'),
  ('obj:fabric_printing', 1, 'essential', 'is_a', 'obj:activity', 'текстильная печать — нанесение на полотно красителя или красящего состава с образованием рисунка', 'world:textile/60'),
  ('obj:bleaching', 1, 'essential', 'is_a', 'obj:activity', 'отбеливание — обработка текстильного материала для удаления природной окраски и осветления', 'world:textile/60'),
  ('obj:textile_finishing', 1, 'essential', 'is_a', 'obj:activity', 'текстильная отделка — обработка материала для изменения его внешнего вида и полезных свойств', 'world:textile/60'),
  ('obj:felting', 1, 'essential', 'is_a', 'obj:activity', 'валяние — уплотнение волокон с образованием войлочного материала без тканого переплетения', 'world:textile/60'),
  ('obj:nonwoven_fabric', 1, 'essential', 'is_a', 'obj:fabric', 'нетканое полотно — текстильное полотно из волокон, соединённых механическим, химическим или термическим способом без ткачества', 'world:textile/60'),
  ('obj:lace', 1, 'essential', 'is_a', 'obj:fabric', 'кружево — ажурное текстильное полотно с узором и просветами между нитями', 'world:textile/60'),
  ('obj:embroidery', 1, 'essential', 'is_a', 'obj:activity', 'вышивка — украшение материала узором, который создают иглой и нитями или другими текстильными материалами', 'world:textile/60'),
  ('obj:collar', 1, 'essential', 'is_a', 'obj:part', 'воротник — деталь одежды, которая оформляет и частично окружает вырез у шеи', 'world:textile/60'),
  ('obj:sleeve', 1, 'essential', 'is_a', 'obj:part', 'рукав — деталь одежды, покрывающая руку полностью или частично', 'world:textile/60'),
  ('obj:pocket', 1, 'essential', 'is_a', 'obj:part', 'карман — деталь одежды или изделия для размещения небольших предметов', 'world:textile/60'),
  ('obj:textile_fiber', 2, 'fact', 'fact', '', 'Текстильные волокна делят на натуральные и химические.', 'world:textile/60'),
  ('obj:textile_warp', 2, 'fact', 'fact', '', 'Нити основы обычно располагают вдоль ткани.', 'world:textile/60'),
  ('obj:textile_weft', 2, 'fact', 'fact', '', 'Нити утка обычно проходят поперёк ткани.', 'world:textile/60'),
  ('obj:nonwoven_fabric', 2, 'fact', 'fact', '', 'Нетканое полотно может изготавливаться из волокон иглопробиванием, склеиванием или термическим соединением.', 'world:textile/60'),
  ('obj:lace', 2, 'fact', 'fact', '', 'Кружево используют для отделки одежды и бытовых текстильных изделий.', 'world:textile/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.textile', 'obj:textile_fiber', 'world:textile/60'),
  ('dom:technology.textile', 'obj:textile_warp', 'world:textile/60'),
  ('dom:technology.textile', 'obj:textile_weft', 'world:textile/60'),
  ('dom:technology.textile', 'obj:carding', 'world:textile/60'),
  ('dom:technology.textile', 'obj:combing', 'world:textile/60'),
  ('dom:technology.textile', 'obj:roving', 'world:textile/60'),
  ('dom:technology.textile', 'obj:fabric_printing', 'world:textile/60'),
  ('dom:technology.textile', 'obj:bleaching', 'world:textile/60'),
  ('dom:technology.textile', 'obj:textile_finishing', 'world:textile/60'),
  ('dom:technology.textile', 'obj:felting', 'world:textile/60'),
  ('dom:technology.textile', 'obj:nonwoven_fabric', 'world:textile/60'),
  ('dom:technology.textile', 'obj:lace', 'world:textile/60'),
  ('dom:technology.textile', 'obj:embroidery', 'world:textile/60'),
  ('dom:technology.textile', 'obj:collar', 'world:textile/60'),
  ('dom:technology.textile', 'obj:sleeve', 'world:textile/60'),
  ('dom:technology.textile', 'obj:pocket', 'world:textile/60');
