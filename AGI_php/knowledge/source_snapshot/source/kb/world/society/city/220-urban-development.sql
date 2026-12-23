-- Город, задача 220: понятия устойчивого городского развития и городской политики.

DELETE FROM rita_concept WHERE source = 'world:city/220';
DELETE FROM rita_relation WHERE source = 'world:city/220';
DELETE FROM rita_essence WHERE source = 'world:city/220';
DELETE FROM rita_domain_member WHERE source = 'world:city/220';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:urban_sprawl', 'object', 'разрастание', 'городской', '', 'n', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:walkability', 'object', 'доступность', 'пешеходный', '', 'f', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:smart_city', 'object', 'город', 'умный', '', 'm', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:city_resilience', 'object', 'устойчивость', 'городской', '', 'f', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:affordable_housing', 'object', 'жильё', 'доступный', '', 'n', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:social_housing', 'object', 'жильё', 'социальный', '', 'n', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:urban_planner', 'object', 'планировщик', 'градостроительный', '', 'm', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:land_use_plan', 'object', 'план', 'использование городской', '', 'm', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:bus_rapid_transit', 'object', 'транспорт', 'автобусный скоростной', '', 'm', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:bike_sharing', 'object', 'прокат', 'велосипедный', '', 'm', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:car_sharing', 'object', 'прокат', 'автомобильный', '', 'm', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:participatory_budget', 'object', 'бюджет', 'участия', '', 'm', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:city_climate_plan', 'object', 'план', 'климатический городской', '', 'm', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:urban_compactness', 'object', 'компактность', 'городской', '', 'f', 'kb', 'world:city/220', 'kb', NULL),
  ('obj:informal_settlement', 'object', 'поселение', 'неформальный', '', 'n', 'kb', 'world:city/220', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:urban_sprawl', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:walkability', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:smart_city', 'is_a', 'obj:city', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:city_resilience', 'is_a', 'obj:quality', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:affordable_housing', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:social_housing', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:urban_planner', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:land_use_plan', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:bus_rapid_transit', 'is_a', 'obj:city_service', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:bike_sharing', 'is_a', 'obj:city_service', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:car_sharing', 'is_a', 'obj:city_service', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:participatory_budget', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:city_climate_plan', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:urban_compactness', 'is_a', 'obj:quality', NULL, 1, 'kb', 'world:city/220', 'kb'),
  ('obj:informal_settlement', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/220', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:urban_sprawl', 1, 'essential', 'is_a', 'obj:activity', 'городское разрастание — расширение застроенной территории города на окружающие земли', 'world:city/220'),
  ('obj:walkability', 1, 'essential', 'is_a', 'obj:notion', 'пешеходная доступность — степень удобства, с которой люди могут добираться пешком до нужных мест', 'world:city/220'),
  ('obj:smart_city', 1, 'essential', 'is_a', 'obj:city', 'умный город — город, который применяет данные и цифровые технологии для управления службами и улучшения жизни жителей', 'world:city/220'),
  ('obj:city_resilience', 1, 'essential', 'is_a', 'obj:quality', 'городская устойчивость — способность города сохранять работу и восстанавливаться после нарушений', 'world:city/220'),
  ('obj:affordable_housing', 1, 'essential', 'is_a', 'obj:building', 'доступное жильё — жильё, стоимость которого соразмерна доходам целевой группы жителей', 'world:city/220'),
  ('obj:social_housing', 1, 'essential', 'is_a', 'obj:building', 'социальное жильё — жильё, предоставляемое по социальной программе людям, которым трудно оплатить его на рынке', 'world:city/220'),
  ('obj:urban_planner', 1, 'essential', 'is_a', 'obj:human', 'градостроительный планировщик — специалист, который разрабатывает решения по развитию городской территории', 'world:city/220'),
  ('obj:land_use_plan', 1, 'essential', 'is_a', 'obj:notion', 'использование городской план — документ, который устанавливает, для каких целей предназначены участки территории', 'world:city/220'),
  ('obj:bus_rapid_transit', 1, 'essential', 'is_a', 'obj:city_service', 'автобусный скоростной транспорт — городская служба с автобусами, движущимися по выделенным коридорам и остановкам', 'world:city/220'),
  ('obj:bike_sharing', 1, 'essential', 'is_a', 'obj:city_service', 'велосипедный прокат — городская служба кратковременного предоставления велосипедов', 'world:city/220'),
  ('obj:car_sharing', 1, 'essential', 'is_a', 'obj:city_service', 'автомобильный прокат — городская служба кратковременного доступа к автомобилям без их постоянного владения', 'world:city/220'),
  ('obj:participatory_budget', 1, 'essential', 'is_a', 'obj:notion', 'участия бюджет — часть бюджета, направление которой жители выбирают через установленную процедуру', 'world:city/220'),
  ('obj:city_climate_plan', 1, 'essential', 'is_a', 'obj:notion', 'климатический городской план — документ с мерами города по снижению выбросов и адаптации к изменению климата', 'world:city/220'),
  ('obj:urban_compactness', 1, 'essential', 'is_a', 'obj:quality', 'городская компактность — степень близости жилья, работы, услуг и транспорта в городской территории', 'world:city/220'),
  ('obj:informal_settlement', 1, 'essential', 'is_a', 'obj:place', 'неформальное поселение — место проживания людей, возникшее без полного соблюдения официальных правил планирования и регистрации', 'world:city/220');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:urban_sprawl', 2, 'fact', 'fact', '', 'Городское разрастание увеличивает расстояния между жильём, работой и услугами.', 'world:city/220'),
  ('obj:urban_sprawl', 3, 'fact', 'fact', '', 'Городское разрастание часто приводит к росту зависимости от автомобиля.', 'world:city/220'),
  ('obj:walkability', 2, 'fact', 'fact', '', 'Пешеходную доступность повышают связная сеть тротуаров и близость услуг.', 'world:city/220'),
  ('obj:walkability', 3, 'fact', 'fact', '', 'Пешеходная доступность зависит от безопасности улиц и качества переходов.', 'world:city/220'),
  ('obj:smart_city', 2, 'fact', 'fact', '', 'Умный город использует датчики и информационные системы для управления транспортом и коммунальными службами.', 'world:city/220'),
  ('obj:smart_city', 3, 'fact', 'fact', '', 'Цифровые технологии умного города не заменяют необходимость городского управления и участия жителей.', 'world:city/220'),
  ('obj:city_resilience', 2, 'fact', 'fact', '', 'Городскую устойчивость повышают резервные системы, разнообразие источников снабжения и подготовка служб.', 'world:city/220'),
  ('obj:city_resilience', 3, 'fact', 'fact', '', 'Наводнение, авария или отключение энергии проверяют городскую устойчивость.', 'world:city/220'),
  ('obj:affordable_housing', 2, 'fact', 'fact', '', 'Доступность жилья оценивают с учётом дохода домохозяйства и расходов на жильё.', 'world:city/220'),
  ('obj:affordable_housing', 3, 'fact', 'fact', '', 'Недостаток доступного жилья может вытеснять жителей с низким доходом на периферию.', 'world:city/220'),
  ('obj:social_housing', 2, 'fact', 'fact', '', 'Социальное жильё предоставляют по правилам, установленным государством или муниципалитетом.', 'world:city/220'),
  ('obj:social_housing', 3, 'fact', 'fact', '', 'Социальное жильё предназначено для людей, которые не могут решить жилищный вопрос только покупкой или арендой на рынке.', 'world:city/220'),
  ('obj:urban_planner', 2, 'fact', 'fact', '', 'Градостроительный планировщик учитывает транспорт, жильё, общественные места и инженерную инфраструктуру.', 'world:city/220'),
  ('obj:urban_planner', 3, 'fact', 'fact', '', 'Градостроительный планировщик работает с картами, нормативами и предложениями жителей.', 'world:city/220'),
  ('obj:land_use_plan', 2, 'fact', 'fact', '', 'План использования городской земли различает жилые, промышленные, общественные и природные территории.', 'world:city/220'),
  ('obj:land_use_plan', 3, 'fact', 'fact', '', 'План использования городской земли помогает согласовать строительство дорог, жилья и объектов обслуживания.', 'world:city/220'),
  ('obj:bus_rapid_transit', 2, 'fact', 'fact', '', 'Автобусный скоростной транспорт сокращает задержки за счёт выделенных полос и организованных остановок.', 'world:city/220'),
  ('obj:bus_rapid_transit', 3, 'fact', 'fact', '', 'Автобусный скоростной транспорт может перевозить пассажиров по коридору с оплатой до посадки.', 'world:city/220'),
  ('obj:bike_sharing', 2, 'fact', 'fact', '', 'Велосипедный прокат размещает велосипеды на станциях или в зонах доступа по мобильному приложению.', 'world:city/220'),
  ('obj:bike_sharing', 3, 'fact', 'fact', '', 'Велосипедный прокат используют для коротких поездок и связи с общественным транспортом.', 'world:city/220'),
  ('obj:car_sharing', 2, 'fact', 'fact', '', 'Автомобильный прокат позволяет оплачивать поездку или время пользования автомобилем.', 'world:city/220'),
  ('obj:car_sharing', 3, 'fact', 'fact', '', 'Автомобильный прокат отделяет доступ к автомобилю от его постоянного владения.', 'world:city/220'),
  ('obj:participatory_budget', 2, 'fact', 'fact', '', 'В бюджете участия жители предлагают и выбирают проекты для своего города или района.', 'world:city/220'),
  ('obj:participatory_budget', 3, 'fact', 'fact', '', 'Проекты бюджета участия финансируют после проверки их соответствия установленным правилам.', 'world:city/220'),
  ('obj:city_climate_plan', 2, 'fact', 'fact', '', 'Городской климатический план может включать утепление зданий, развитие общественного транспорта и озеленение.', 'world:city/220'),
  ('obj:city_climate_plan', 3, 'fact', 'fact', '', 'Городской климатический план задаёт цели и сроки климатических мер.', 'world:city/220'),
  ('obj:urban_compactness', 2, 'fact', 'fact', '', 'Городскую компактность повышают близость жилья к работе, услугам и остановкам.', 'world:city/220'),
  ('obj:urban_compactness', 3, 'fact', 'fact', '', 'Слишком высокая городская компактность без общественных пространств может ухудшать условия жизни.', 'world:city/220'),
  ('obj:informal_settlement', 2, 'fact', 'fact', '', 'Неформальное поселение часто имеет недостаточный доступ к воде, санитарии, дорогам или электричеству.', 'world:city/220'),
  ('obj:informal_settlement', 3, 'fact', 'fact', '', 'Улучшение неформального поселения может включать легализацию участков и проведение инфраструктуры.', 'world:city/220');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:urban_sprawl', 'world:city/220'),
  ('dom:society.city', 'obj:walkability', 'world:city/220'),
  ('dom:society.city', 'obj:smart_city', 'world:city/220'),
  ('dom:society.city', 'obj:city_resilience', 'world:city/220'),
  ('dom:society.city', 'obj:affordable_housing', 'world:city/220'),
  ('dom:society.city', 'obj:social_housing', 'world:city/220'),
  ('dom:society.city', 'obj:urban_planner', 'world:city/220'),
  ('dom:society.city', 'obj:land_use_plan', 'world:city/220'),
  ('dom:society.city', 'obj:bus_rapid_transit', 'world:city/220'),
  ('dom:society.city', 'obj:bike_sharing', 'world:city/220'),
  ('dom:society.city', 'obj:car_sharing', 'world:city/220'),
  ('dom:society.city', 'obj:participatory_budget', 'world:city/220'),
  ('dom:society.city', 'obj:city_climate_plan', 'world:city/220'),
  ('dom:society.city', 'obj:urban_compactness', 'world:city/220'),
  ('dom:society.city', 'obj:informal_settlement', 'world:city/220');
