-- Город, задача 460: городские процессы, жильё и общественная среда.

DELETE FROM rita_concept WHERE source = 'world:city/460';
DELETE FROM rita_relation WHERE source = 'world:city/460';
DELETE FROM rita_essence WHERE source = 'world:city/460';
DELETE FROM rita_domain_member WHERE source = 'world:city/460';
DELETE FROM rita_wordform_exception WHERE lemma IN ('джентрификация', 'вакантность') AND gram = 'nom_sg_f';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:gentrification', 'object', 'процесс', 'городской', 'джентрификация:gen_sg', 'm', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:mixed_use_development', 'object', 'застройка', 'смешанный', '', 'f', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:green_infrastructure', 'object', 'инфраструктура', 'зелёный', '', 'f', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:housing_cooperative', 'object', 'кооператив', 'жилищный', '', 'm', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:rent_control', 'object', 'регулирование', 'арендный', '', 'n', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:homelessness', 'object', 'бездомность', '', '', 'f', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:social_mixing', 'object', 'смешение', 'социальный', '', 'n', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:neighborhood_watch', 'object', 'патруль', 'соседский', '', 'm', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:transit_oriented_development', 'object', 'развитие', 'транспортный ориентированный', '', 'n', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:complete_street', 'object', 'улица', 'комплексный', '', 'f', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:urban_regeneration', 'object', 'регенерация', 'городской', '', 'f', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:community_land_trust', 'object', 'траст', 'земельный общественный', '', 'm', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:food_desert', 'object', 'пустыня', 'продовольственный', '', 'f', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:urban_inequality', 'object', 'неравенство', 'городской', '', 'n', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:housing_vacancy', 'object', 'состояние', 'жилищный', 'вакантность:gen_sg', 'n', 'kb', 'world:city/460', 'kb', NULL),
  ('obj:urban_mobility', 'object', 'мобильность', 'городской', '', 'f', 'kb', 'world:city/460', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gentrification', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:mixed_use_development', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:green_infrastructure', 'is_a', 'obj:network', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:housing_cooperative', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:rent_control', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:homelessness', 'is_a', 'obj:quality', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:social_mixing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:neighborhood_watch', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:transit_oriented_development', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:complete_street', 'is_a', 'obj:street', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:urban_regeneration', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:community_land_trust', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:food_desert', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:urban_inequality', 'is_a', 'obj:quality', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:housing_vacancy', 'is_a', 'obj:quality', NULL, 1, 'kb', 'world:city/460', 'kb'),
  ('obj:urban_mobility', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/460', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:gentrification', 1, 'essential', 'is_a', 'obj:activity', 'джентрификация — преобразование городского района, при котором растут инвестиции и стоимость жилья, а прежние жители могут вытесняться', 'world:city/460'),
  ('obj:mixed_use_development', 1, 'essential', 'is_a', 'obj:activity', 'смешанная застройка — развитие территории с сочетанием жилья, рабочих мест, торговли или услуг в близком пространстве', 'world:city/460'),
  ('obj:green_infrastructure', 1, 'essential', 'is_a', 'obj:network', 'зелёная инфраструктура — сеть природных и озеленённых элементов, которая поддерживает экологические функции города', 'world:city/460'),
  ('obj:housing_cooperative', 1, 'essential', 'is_a', 'obj:group_people', 'жилищный кооператив — объединение людей, совместно владеющее или управляющее жилым имуществом', 'world:city/460'),
  ('obj:rent_control', 1, 'essential', 'is_a', 'obj:activity', 'арендное регулирование — установление или ограничение правил изменения платы за наём жилья', 'world:city/460'),
  ('obj:homelessness', 1, 'essential', 'is_a', 'obj:quality', 'бездомность — состояние человека, не имеющего постоянного пригодного для проживания жилья', 'world:city/460'),
  ('obj:social_mixing', 1, 'essential', 'is_a', 'obj:activity', 'социальное смешение — размещение и взаимодействие групп с разным доходом или социальным положением в общей городской среде', 'world:city/460'),
  ('obj:neighborhood_watch', 1, 'essential', 'is_a', 'obj:activity', 'соседский патруль — добровольная деятельность жителей по наблюдению за безопасностью района и сообщению о происшествиях', 'world:city/460'),
  ('obj:transit_oriented_development', 1, 'essential', 'is_a', 'obj:activity', 'транспортно ориентированное развитие — планирование плотной застройки и смешанных функций рядом с остановками общественного транспорта', 'world:city/460'),
  ('obj:complete_street', 1, 'essential', 'is_a', 'obj:street', 'комплексная улица — улица, приспособленная для безопасного движения пешеходов, велосипедистов, общественного транспорта и автомобилей', 'world:city/460'),
  ('obj:urban_regeneration', 1, 'essential', 'is_a', 'obj:activity', 'городская регенерация — восстановление и преобразование деградировавшей городской территории с сохранением или заменой её функций', 'world:city/460'),
  ('obj:community_land_trust', 1, 'essential', 'is_a', 'obj:group_people', 'общественный земельный траст — организация, которая владеет землёй в интересах сообщества и отделяет её от владения зданиями', 'world:city/460'),
  ('obj:food_desert', 1, 'essential', 'is_a', 'obj:place', 'продовольственная пустыня — территория, где жителям трудно получить доступ к разнообразным и доступным продуктам питания', 'world:city/460'),
  ('obj:urban_inequality', 1, 'essential', 'is_a', 'obj:quality', 'городское неравенство — различие между группами жителей в доступе к доходам, жилью, услугам и городской среде', 'world:city/460'),
  ('obj:housing_vacancy', 1, 'essential', 'is_a', 'obj:quality', 'жилищная вакантность — наличие жилых помещений, которые не заняты постоянными жильцами', 'world:city/460'),
  ('obj:urban_mobility', 1, 'essential', 'is_a', 'obj:notion', 'городская мобильность — перемещение людей и товаров по городской территории с использованием разных видов транспорта', 'world:city/460');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:gentrification', 2, 'fact', 'fact', '', 'Джентрификация может улучшать здания и услуги района, но повышать стоимость проживания.', 'world:city/460'),
  ('obj:gentrification', 3, 'fact', 'fact', '', 'Вытеснение прежних жителей не является обязательным признаком каждого изменения района.', 'world:city/460'),
  ('obj:mixed_use_development', 2, 'fact', 'fact', '', 'Смешанная застройка сокращает расстояние между жильём, работой и повседневными услугами.', 'world:city/460'),
  ('obj:mixed_use_development', 3, 'fact', 'fact', '', 'Смешанная застройка требует согласования транспортных и санитарных условий.', 'world:city/460'),
  ('obj:green_infrastructure', 2, 'fact', 'fact', '', 'Зелёная инфраструктура может задерживать дождевую воду и снижать перегрев городской среды.', 'world:city/460'),
  ('obj:green_infrastructure', 3, 'fact', 'fact', '', 'К зелёной инфраструктуре относятся парки, зелёные коридоры и дождевые сады.', 'world:city/460'),
  ('obj:housing_cooperative', 2, 'fact', 'fact', '', 'Члены жилищного кооператива участвуют в принятии решений об общем имуществе.', 'world:city/460'),
  ('obj:housing_cooperative', 3, 'fact', 'fact', '', 'Жилищный кооператив распределяет расходы на содержание общего имущества между участниками по установленным правилам.', 'world:city/460'),
  ('obj:rent_control', 2, 'fact', 'fact', '', 'Арендное регулирование может ограничивать размер или темп повышения платы за жильё.', 'world:city/460'),
  ('obj:rent_control', 3, 'fact', 'fact', '', 'Правила арендного регулирования устанавливаются законом или решением уполномоченного органа.', 'world:city/460'),
  ('obj:homelessness', 2, 'fact', 'fact', '', 'Бездомность может быть связана с потерей жилья, низким доходом или недостатком доступной помощи.', 'world:city/460'),
  ('obj:homelessness', 3, 'fact', 'fact', '', 'Наличие временного ночлега не всегда означает наличие постоянного жилья.', 'world:city/460'),
  ('obj:social_mixing', 2, 'fact', 'fact', '', 'Социальное смешение может поддерживаться разнообразием типов жилья и общественных мест.', 'world:city/460'),
  ('obj:social_mixing', 3, 'fact', 'fact', '', 'Одно соседство само по себе не гарантирует равного доступа разных групп к городским ресурсам.', 'world:city/460'),
  ('obj:neighborhood_watch', 2, 'fact', 'fact', '', 'Соседский патруль наблюдает за обстановкой и передаёт сведения компетентным службам.', 'world:city/460'),
  ('obj:neighborhood_watch', 3, 'fact', 'fact', '', 'Соседский патруль не заменяет профессиональную полицию и экстренные службы.', 'world:city/460'),
  ('obj:transit_oriented_development', 2, 'fact', 'fact', '', 'Транспортно ориентированное развитие уменьшает зависимость от поездок на личном автомобиле.', 'world:city/460'),
  ('obj:transit_oriented_development', 3, 'fact', 'fact', '', 'Для транспортно ориентированного развития важны частый транспорт, безопасные маршруты и доступ к остановкам.', 'world:city/460'),
  ('obj:complete_street', 2, 'fact', 'fact', '', 'Комплексная улица распределяет пространство с учётом потребностей разных участников движения.', 'world:city/460'),
  ('obj:complete_street', 3, 'fact', 'fact', '', 'Безопасность комплексной улицы поддерживают тротуары, переходы, освещение и снижение скорости.', 'world:city/460'),
  ('obj:urban_regeneration', 2, 'fact', 'fact', '', 'Городская регенерация может включать ремонт зданий, замену сетей и создание общественных пространств.', 'world:city/460'),
  ('obj:urban_regeneration', 3, 'fact', 'fact', '', 'Городская регенерация требует учитывать интересы жителей и владельцев территории.', 'world:city/460'),
  ('obj:community_land_trust', 2, 'fact', 'fact', '', 'Общественный земельный траст может сохранять участки для доступного жилья или общественных нужд.', 'world:city/460'),
  ('obj:community_land_trust', 3, 'fact', 'fact', '', 'Общественный земельный траст обычно отделяет право на землю от права на здание.', 'world:city/460'),
  ('obj:food_desert', 2, 'fact', 'fact', '', 'Продовольственная пустыня часто возникает там, где мало магазинов с доступными свежими продуктами.', 'world:city/460'),
  ('obj:food_desert', 3, 'fact', 'fact', '', 'Общественный транспорт влияет на доступ жителей к продовольственным магазинам.', 'world:city/460'),
  ('obj:urban_inequality', 2, 'fact', 'fact', '', 'Городское неравенство может проявляться в различиях между районами по доходам, жилью и качеству услуг.', 'world:city/460'),
  ('obj:urban_inequality', 3, 'fact', 'fact', '', 'Городская политика может уменьшать неравенство через развитие услуг и доступного жилья.', 'world:city/460'),
  ('obj:housing_vacancy', 2, 'fact', 'fact', '', 'Жилищная вакантность может быть временной или длительной.', 'world:city/460'),
  ('obj:housing_vacancy', 3, 'fact', 'fact', '', 'Длительная жилищная вакантность может сочетаться с дефицитом доступного жилья в том же городе.', 'world:city/460'),
  ('obj:urban_mobility', 2, 'fact', 'fact', '', 'Городскую мобильность обеспечивают ходьба, велосипед, общественный транспорт и личный транспорт.', 'world:city/460'),
  ('obj:urban_mobility', 3, 'fact', 'fact', '', 'На городскую мобильность влияют планировка улиц, расстояния, стоимость поездок и доступность транспорта.', 'world:city/460');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:gentrification', 'world:city/460'),
  ('dom:society.city', 'obj:mixed_use_development', 'world:city/460'),
  ('dom:society.city', 'obj:green_infrastructure', 'world:city/460'),
  ('dom:society.city', 'obj:housing_cooperative', 'world:city/460'),
  ('dom:society.city', 'obj:rent_control', 'world:city/460'),
  ('dom:society.city', 'obj:homelessness', 'world:city/460'),
  ('dom:society.city', 'obj:social_mixing', 'world:city/460'),
  ('dom:society.city', 'obj:neighborhood_watch', 'world:city/460'),
  ('dom:society.city', 'obj:transit_oriented_development', 'world:city/460'),
  ('dom:society.city', 'obj:complete_street', 'world:city/460'),
  ('dom:society.city', 'obj:urban_regeneration', 'world:city/460'),
  ('dom:society.city', 'obj:community_land_trust', 'world:city/460'),
  ('dom:society.city', 'obj:food_desert', 'world:city/460'),
  ('dom:society.city', 'obj:urban_inequality', 'world:city/460'),
  ('dom:society.city', 'obj:housing_vacancy', 'world:city/460'),
  ('dom:society.city', 'obj:urban_mobility', 'world:city/460');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('джентрификация', 'nom_sg_f', 'джентрификация', 'world:city/460'),
  ('вакантность', 'nom_sg_f', 'вакантность', 'world:city/460');
