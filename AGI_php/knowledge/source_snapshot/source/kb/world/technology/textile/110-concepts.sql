-- Текстиль и одежда: новые понятия о волокнах, переплетениях, слоях и свойствах материалов.
-- Метка строк — source = 'world:textile/110'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Текстильные волокна», «Ткани» и «Отделка»;
-- учебник «Материаловедение швейного производства».

DELETE FROM rita_concept WHERE source = 'world:textile/110';
DELETE FROM rita_relation WHERE source = 'world:textile/110';
DELETE FROM rita_essence WHERE source = 'world:textile/110';
DELETE FROM rita_domain_member WHERE source = 'world:textile/110';

-- Вопрос без контекста о «раскрое» относится к текстильному значению, а не к раскрою листового материала.
REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('раскрой', 1, 'obj:cloth_cutting', 'object', 'common', 'kb', 'world:textile/110', 'раскрой текстильного материала');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:cotton_fiber', 'object', 'волокно', 'хлопковый', '', 'n', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:wool_fiber', 'object', 'волокно', 'шерстяной', '', 'n', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:polyamide_fiber', 'object', 'волокно', 'полиамидный текстильный', '', 'n', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:blended_fabric', 'object', 'ткань', 'смесовый', '', 'f', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:plain_weave', 'object', 'переплетение', 'полотняный', '', 'n', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:twill_weave', 'object', 'переплетение', 'саржевый', '', 'n', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:satin_weave', 'object', 'переплетение', 'сатиновый', '', 'n', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:knit_loop', 'object', 'петля', 'трикотажный', '', 'f', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:lining', 'object', 'подкладка', '', '', 'f', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:interlining', 'object', 'прокладка', 'текстильный', '', 'f', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:textile_insulation', 'object', 'утеплитель', 'текстильный', '', 'm', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:water_repellent_finish', 'object', 'отделка', 'водоотталкивающий текстильный', '', 'f', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:colorfastness', 'object', 'устойчивость', 'цветовой', '', 'f', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:shrinkage', 'object', 'усадка', 'текстильный', '', 'f', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:air_permeability', 'object', 'проницаемость', 'воздухопроницаемый текстильный', '', 'f', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:abrasion_resistance', 'object', 'стойкость', 'износостойкий текстильный', '', 'f', 'kb', 'world:textile/110', 'kb', NULL),
  ('obj:care_label', 'object', 'ярлык', 'текстильный', 'уход:gen_sg', 'm', 'kb', 'world:textile/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cotton_fiber', 'is_a', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:wool_fiber', 'is_a', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:polyamide_fiber', 'is_a', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:blended_fabric', 'is_a', 'obj:fabric', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:plain_weave', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:twill_weave', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:satin_weave', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:knit_loop', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:lining', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:interlining', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:textile_insulation', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:water_repellent_finish', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:colorfastness', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:shrinkage', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:air_permeability', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:abrasion_resistance', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:care_label', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:blended_fabric', 'made_from', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:lining', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:interlining', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:textile_insulation', 'used_for', 'act:keep_warm', NULL, 1, 'kb', 'world:textile/110', 'kb'),
  ('obj:water_repellent_finish', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cotton_fiber', 1, 'essential', 'is_a', 'obj:textile_fiber', 'хлопковое волокно — текстильное волокно, которое получают из волокон на семенах хлопчатника', 'world:textile/110'),
  ('obj:wool_fiber', 1, 'essential', 'is_a', 'obj:textile_fiber', 'шерстяное волокно — текстильное волокно животного происхождения, получаемое из шерсти животных', 'world:textile/110'),
  ('obj:polyamide_fiber', 1, 'essential', 'is_a', 'obj:textile_fiber', 'полиамидное текстильное волокно — химическое волокно из полиамида, применяемое в прочных и эластичных изделиях', 'world:textile/110'),
  ('obj:blended_fabric', 1, 'essential', 'is_a', 'obj:fabric', 'смесовая ткань — ткань, изготовленная из смеси волокон разного происхождения или состава', 'world:textile/110'),
  ('obj:plain_weave', 1, 'essential', 'is_a', 'obj:feature', 'полотняное переплетение — переплетение, в котором каждая нить основы проходит попеременно над и под нитями утка', 'world:textile/110'),
  ('obj:twill_weave', 1, 'essential', 'is_a', 'obj:feature', 'саржевое переплетение — переплетение нитей, образующее на ткани заметный диагональный рубчик', 'world:textile/110'),
  ('obj:satin_weave', 1, 'essential', 'is_a', 'obj:feature', 'сатиновое переплетение — переплетение с длинными перекрытиями нитей на лицевой поверхности ткани', 'world:textile/110'),
  ('obj:knit_loop', 1, 'essential', 'is_a', 'obj:part', 'трикотажная петля — элемент трикотажного полотна, образованный изгибом нити и связанный с соседними петлями', 'world:textile/110'),
  ('obj:lining', 1, 'essential', 'is_a', 'obj:material', 'подкладка — внутренний слой материала в одежде, закрывающий изнанку и улучшающий удобство изделия', 'world:textile/110'),
  ('obj:interlining', 1, 'essential', 'is_a', 'obj:material', 'текстильная прокладка — внутренний слой материала для укрепления, формоустойчивости или утепления детали', 'world:textile/110'),
  ('obj:textile_insulation', 1, 'essential', 'is_a', 'obj:material', 'текстильный утеплитель — слой волокнистого материала, уменьшающий передачу тепла через одежду', 'world:textile/110'),
  ('obj:water_repellent_finish', 1, 'essential', 'is_a', 'obj:activity', 'водоотталкивающая текстильная отделка — обработка материала, уменьшающая смачивание его поверхности водой', 'world:textile/110'),
  ('obj:colorfastness', 1, 'essential', 'is_a', 'obj:feature', 'цветовая устойчивость — способность текстильного материала сохранять окраску при световом, влажном и механическом воздействии', 'world:textile/110'),
  ('obj:shrinkage', 1, 'essential', 'is_a', 'obj:feature', 'текстильная усадка — уменьшение размеров материала после обработки или эксплуатации', 'world:textile/110'),
  ('obj:air_permeability', 1, 'essential', 'is_a', 'obj:feature', 'воздухопроницаемая текстильная проницаемость — способность материала пропускать воздух через свою толщину', 'world:textile/110'),
  ('obj:abrasion_resistance', 1, 'essential', 'is_a', 'obj:feature', 'износостойкая текстильная стойкость — способность материала сопротивляться разрушению при трении и повторном использовании', 'world:textile/110'),
  ('obj:care_label', 1, 'essential', 'is_a', 'obj:part', 'текстильный ярлык ухода — деталь изделия с обозначениями состава материала и правил ухода', 'world:textile/110'),
  ('obj:cotton_fiber', 2, 'fact', 'fact', '', 'Хлопковое волокно состоит главным образом из целлюлозы.', 'world:textile/110'),
  ('obj:blended_fabric', 2, 'fact', 'fact', '', 'Смесовая ткань может объединять свойства разных волокон.', 'world:textile/110'),
  ('obj:twill_weave', 2, 'fact', 'fact', '', 'Джинсовую ткань обычно изготавливают саржевым переплетением.', 'world:textile/110'),
  ('obj:lining', 2, 'fact', 'fact', '', 'Подкладка уменьшает трение одежды о тело и закрывает внутренние швы.', 'world:textile/110'),
  ('obj:care_label', 2, 'fact', 'fact', '', 'Обозначения ухода на ярлыке помогают выбрать режим стирки, отбеливания, сушки и глажения.', 'world:textile/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.textile', 'obj:cotton_fiber', 'world:textile/110'),
  ('dom:technology.textile', 'obj:wool_fiber', 'world:textile/110'),
  ('dom:technology.textile', 'obj:polyamide_fiber', 'world:textile/110'),
  ('dom:technology.textile', 'obj:blended_fabric', 'world:textile/110'),
  ('dom:technology.textile', 'obj:plain_weave', 'world:textile/110'),
  ('dom:technology.textile', 'obj:twill_weave', 'world:textile/110'),
  ('dom:technology.textile', 'obj:satin_weave', 'world:textile/110'),
  ('dom:technology.textile', 'obj:knit_loop', 'world:textile/110'),
  ('dom:technology.textile', 'obj:lining', 'world:textile/110'),
  ('dom:technology.textile', 'obj:interlining', 'world:textile/110'),
  ('dom:technology.textile', 'obj:textile_insulation', 'world:textile/110'),
  ('dom:technology.textile', 'obj:water_repellent_finish', 'world:textile/110'),
  ('dom:technology.textile', 'obj:colorfastness', 'world:textile/110'),
  ('dom:technology.textile', 'obj:shrinkage', 'world:textile/110'),
  ('dom:technology.textile', 'obj:air_permeability', 'world:textile/110'),
  ('dom:technology.textile', 'obj:abrasion_resistance', 'world:textile/110'),
  ('dom:technology.textile', 'obj:care_label', 'world:textile/110');
