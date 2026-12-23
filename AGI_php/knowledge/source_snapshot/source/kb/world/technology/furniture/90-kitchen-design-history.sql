-- Мебель: кухня и шкафы, задача 4 — проектирование кухни и история области. Понятия эргономики и планировки кухни
-- (рабочий треугольник, рабочая зона, зона мойки, зона приготовления, зона хранения, рабочая высота, глубина
-- столешницы, ширина прохода, расстояние до плиты, освещение рабочей зоны, проектирование кухни; вытяжка уже создана
-- в ветви everyday), их связи и события с причинами; продолжение истории dom:technology.furniture шагами после 1970 года.
-- Метка строк — source = 'world:furniture/90'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Кухня», «Мебель», «Эргономика»; Encyclopaedia
-- Britannica, статьи «Kitchen», «Frankfurt kitchen», «Cabinetry»; ГОСТ 13025 «Мебель бытовая. Функциональные
-- размеры»; справочник конструктора мебели; справочник по бытовой технике; каталоги кухонной мебели и мебельной
-- фурнитуры.

DELETE FROM rita_concept WHERE source = 'world:furniture/90';
DELETE FROM rita_relation WHERE source = 'world:furniture/90';
DELETE FROM rita_essence WHERE source = 'world:furniture/90';
DELETE FROM rita_domain_member WHERE source = 'world:furniture/90';
DELETE FROM rita_event WHERE source = 'world:furniture/90';
DELETE FROM rita_causal WHERE source = 'world:furniture/90';
DELETE FROM rita_history WHERE source LIKE 'world:furniture/90%';
DELETE FROM rita_measure WHERE source LIKE 'world:furniture/90%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:kitchen_ergonomics', 'object', 'эргономика', '', '', 'f', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:work_triangle', 'object', 'треугольник', 'рабочий', '', 'm', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:work_zone', 'object', 'зона', 'рабочий', '', 'f', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:work_height', 'object', 'высота', 'рабочий', '', 'f', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:stove_distance', 'object', 'расстояние', '', 'до плита:gen_sg', 'n', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:sink_zone', 'object', 'зона', '', 'мойка:gen_sg', 'f', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:cooking_zone', 'object', 'зона', '', 'приготовление:gen_sg', 'f', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:storage_zone', 'object', 'зона', '', 'хранение:gen_sg', 'f', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:worktop_depth', 'object', 'глубина', '', 'столешница:gen_sg', 'f', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:passage_width', 'object', 'ширина', '', 'проход:gen_sg', 'f', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:task_lighting', 'object', 'освещение', '', 'рабочий:gen_sg_f зона:gen_sg', 'n', 'kb', 'world:furniture/90', 'kb', NULL),
  ('obj:kitchen_design', 'object', 'проектирование', '', 'кухня:gen_sg', 'n', 'kb', 'world:furniture/90', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:kitchen_ergonomics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_triangle', 'is_a', 'obj:knowledge', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_zone', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_height', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:stove_distance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:sink_zone', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:cooking_zone', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:storage_zone', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:worktop_depth', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:passage_width', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:task_lighting', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:kitchen_design', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:kitchen', 'has_part', 'obj:work_zone', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_zone', 'has_part', 'obj:sink_zone', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_zone', 'has_part', 'obj:cooking_zone', NULL, 2, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_zone', 'has_part', 'obj:storage_zone', NULL, 3, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_triangle', 'has_part', 'obj:kitchen_sink', 1, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_triangle', 'has_part', 'obj:stove', 1, 2, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_triangle', 'has_part', 'obj:fridge', 1, 3, 'kb', 'world:furniture/90', 'kb'),
  ('obj:kitchen_set', 'has_quality', 'obj:work_height', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:kitchen_set', 'has_quality', 'obj:worktop_depth', NULL, 2, 'kb', 'world:furniture/90', 'kb'),
  ('obj:kitchen', 'has_quality', 'obj:passage_width', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:range_hood', 'has_quality', 'obj:stove_distance', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_triangle', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:work_zone', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:range_hood', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:task_lighting', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:kitchen_ergonomics', 'used_for', 'act:process', NULL, 1, 'kb', 'world:furniture/90', 'kb'),
  ('obj:kitchen_design', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:furniture/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:kitchen_ergonomics', 1, 'essential', 'is_a', 'obj:science', 'эргономика — наука о приспособлении предметов и условий труда к возможностям человека', 'world:furniture/90 — Большая российская энциклопедия, статья «Эргономика»'),
  ('obj:kitchen_ergonomics', 2, 'fact', 'fact', '', 'В 1926 году Маргарете Шютте-Лихоцки спроектировала франкфуртскую кухню — компактную кухню с продуманной последовательностью рабочих мест.', 'world:furniture/90 — Encyclopaedia Britannica, статья «Frankfurt kitchen»'),
  ('obj:work_triangle', 1, 'essential', 'is_a', 'obj:knowledge', 'рабочий треугольник — правило планирования кухни, по которому мойку, плиту и холодильник располагают вершинами удобного треугольника', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:work_triangle', 2, 'fact', 'fact', '', 'Вершины рабочего треугольника соединяют мойку, плиту и холодильник, а стороны показывают путь повара между ними.', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:work_zone', 1, 'essential', 'is_a', 'obj:place', 'рабочая зона — участок кухни, где моют посуду, готовят еду и хранят продукты', 'world:furniture/90 — Большая российская энциклопедия, статья «Кухня»'),
  ('obj:work_zone', 2, 'fact', 'fact', '', 'Рабочую зону делят на зону мойки, зону приготовления и зону хранения.', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:work_height', 1, 'essential', 'is_a', 'obj:physical_quantity', 'рабочая высота — расстояние от пола до рабочей поверхности кухни, удобное для человека', 'world:furniture/90 — ГОСТ 13025 «Мебель бытовая. Функциональные размеры»'),
  ('obj:work_height', 2, 'fact', 'fact', '', 'Рабочую высоту подбирают по росту человека, чтобы при работе не приходилось сильно наклоняться или поднимать плечи.', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:stove_distance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'расстояние до плиты — промежуток между варочной поверхностью и вытяжкой, который задают при установке', 'world:furniture/90 — руководство по установке кухонной техники'),
  ('obj:stove_distance', 2, 'fact', 'fact', '', 'Если вытяжку повесить слишком низко, она мешает готовить, а слишком высоко — хуже улавливает пар.', 'world:furniture/90 — руководство по установке кухонной техники'),
  ('obj:sink_zone', 1, 'essential', 'is_a', 'obj:place', 'зона мойки — часть рабочей зоны кухни вокруг мойки, где моют посуду и продукты', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:cooking_zone', 1, 'essential', 'is_a', 'obj:place', 'зона приготовления — часть рабочей зоны кухни вокруг плиты, где варят и жарят еду', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:storage_zone', 1, 'essential', 'is_a', 'obj:place', 'зона хранения — часть рабочей зоны кухни, где стоят шкафы и холодильник с продуктами и посудой', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:worktop_depth', 1, 'essential', 'is_a', 'obj:physical_quantity', 'глубина столешницы — расстояние от переднего края столешницы до стены, которое задаёт рабочую поверхность кухни', 'world:furniture/90 — ГОСТ 13025 «Мебель бытовая. Функциональные размеры»'),
  ('obj:worktop_depth', 2, 'fact', 'fact', '', 'Слишком глубокая столешница затрудняет доступ к дальнему краю, а слишком узкая не вмещает технику.', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:passage_width', 1, 'essential', 'is_a', 'obj:physical_quantity', 'ширина прохода — расстояние между рядами кухонной мебели, по которому ходит человек', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:passage_width', 2, 'fact', 'fact', '', 'Узкий проход мешает двум людям работать на кухне одновременно и открывать дверцы шкафов.', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:task_lighting', 1, 'essential', 'is_a', 'obj:thing', 'освещение рабочей зоны — свет над столешницей и плитой, который помогает видеть продукты и посуду при готовке', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:task_lighting', 2, 'fact', 'fact', '', 'Свет над рабочей зоной ставят так, чтобы тень от рук не падала на разделочную доску.', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:kitchen_design', 1, 'essential', 'is_a', 'obj:activity', 'проектирование кухни — составление плана кухни, в котором расставляют мебель, технику и рабочие зоны', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:kitchen_design', 2, 'fact', 'fact', '', 'При проектировании кухни учитывают размеры помещения, расположение труб и рост людей, которые будут готовить.', 'world:furniture/90 — справочник конструктора мебели');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.furniture', 'obj:kitchen_ergonomics', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:work_triangle', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:work_zone', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:work_height', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:stove_distance', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:sink_zone', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:cooking_zone', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:storage_zone', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:worktop_depth', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:passage_width', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:task_lighting', 'world:furniture/90'),
  ('dom:technology.furniture', 'obj:kitchen_design', 'world:furniture/90');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:furn90_cook_walks', 'obj:cook', 'sg', 'ходить/пройти', 'по кухня:dat_sg', 0, NULL, 'world:furniture/90'),
  ('ev:furn90_cook_tires', 'obj:cook', 'sg', 'уставать/устать', '', 0, 'усталый', 'world:furniture/90'),
  ('ev:furn90_triangle_connects', 'obj:work_triangle', 'sg', 'соединять/соединить', 'мойка:acc_sg и плита:acc_sg и холодильник:acc_sg', 0, NULL, 'world:furniture/90'),
  ('ev:furn90_design_uses_triangle', 'obj:kitchen_design', 'sg', 'учитывать/учесть', 'рабочий:acc_sg_m треугольник:acc_sg', 0, NULL, 'world:furniture/90'),
  ('ev:furn90_ergonomics_fits_height', 'obj:kitchen_ergonomics', 'sg', 'учитывать/учесть', 'рост:acc_sg человек:gen_sg', 0, NULL, 'world:furniture/90'),
  ('ev:furn90_work_height_fits', 'obj:work_height', 'sg', 'соответствовать/соответствовать', 'рост:dat_sg человек:gen_sg', 0, NULL, 'world:furniture/90'),
  ('ev:furn90_hood_absent', 'obj:range_hood', 'sg', 'отсутствовать', 'над плита:ins_sg', 0, NULL, 'world:furniture/90'),
  ('ev:furn90_smell_spreads', 'word:запах', 'sg', 'распространяться/распространиться', 'по кухня:dat_sg', 0, NULL, 'world:furniture/90'),
  ('ev:furn90_hood_removes', 'obj:range_hood', 'sg', 'удалять/удалить', 'запах:acc_sg', 0, NULL, 'world:furniture/90'),
  ('ev:furn90_air_clean', 'word:воздух', 'sg', 'оставаться/остаться', 'чистый:ins_sg_m', 0, 'чистый', 'world:furniture/90'),
  ('ev:furn90_light_lights', 'obj:task_lighting', 'sg', 'освещать/осветить', 'столешница:acc_sg', 0, NULL, 'world:furniture/90'),
  ('ev:furn90_shadow_disappears', 'word:тень', 'sg', 'исчезать/исчезнуть', 'со столешница:gen_sg', 0, NULL, 'world:furniture/90');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:furn90_triangle_connects', 'ev:furn90_cook_walks', 1, 'world:furniture/90'),
  ('ev:furn90_cook_walks', 'ev:furn90_cook_tires', 1, 'world:furniture/90'),
  ('ev:furn90_design_uses_triangle', 'ev:furn90_triangle_connects', 1, 'world:furniture/90'),
  ('ev:furn90_ergonomics_fits_height', 'ev:furn90_work_height_fits', 1, 'world:furniture/90'),
  ('ev:furn90_hood_absent', 'ev:furn90_smell_spreads', 1, 'world:furniture/90'),
  ('ev:furn90_hood_removes', 'ev:furn90_air_clean', 1, 'world:furniture/90'),
  ('ev:furn90_light_lights', 'ev:furn90_shadow_disappears', 1, 'world:furniture/90');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:work_height', 'standard', 'рабочая высота при росте около 170 см', 900, 1, 'мм', 'высоту подбирают по росту человека: примерно половина роста плюс 5 см; при другом росте её меняют', 'kb', 'world:furniture/90 — справочник конструктора мебели, эргономика кухни'),
  ('obj:worktop_depth', 'standard', 'глубина столешницы', 600, 1, 'мм', 'типичная глубина кухонной столешницы под нижние шкафы', 'kb', 'world:furniture/90 — ГОСТ 13025 «Мебель бытовая. Функциональные размеры»'),
  ('obj:passage_width', 'standard', 'ширина прохода между рядами мебели', 1200, 1, 'мм', 'удобный проход для работы и открывания дверц; минимальный — около 900 мм', 'kb', 'world:furniture/90 — справочник конструктора мебели'),
  ('obj:stove_distance', 'standard', 'расстояние от плиты до вытяжки', 700, 1, 'мм', 'типичное расстояние для электрической плиты; для газовой плиты его обычно увеличивают до 750 мм по указаниям изготовителя', 'kb', 'world:furniture/90 — руководство по установке кухонной техники');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.furniture', 15, 1975, '1970-е годы', 'В 1970-е годы в кухонных гарнитурах распространились встроенные духовые шкафы, посудомоечные машины и холодильники, которые скрывали за фасадами.', 'obj:built_in_appliance', 'world:furniture/90 — Encyclopaedia Britannica, статья «Kitchen»'),
  ('dom:technology.furniture', 16, 1980, '1980-е годы', 'В 1980-е годы в жилье с открытой планировкой распространились объединённые кухни-гостиные, где кухню отделяли островом или барной стойкой.', 'obj:kitchen_island', 'world:furniture/90 — Encyclopaedia Britannica, статья «Kitchen»'),
  ('dom:technology.furniture', 17, 1985, '1980-е годы', 'В 1980-е годы для кухонных фасадов начали широко применять МДФ с плёночным покрытием, стойкий к влаге и нагреву.', 'obj:mdf', 'world:furniture/90 — справочник конструктора мебели'),
  ('dom:technology.furniture', 18, 1990, '1990-е годы', 'В 1990-е годы кухонный остров стал обычным элементом планировки: на нём размещают рабочую поверхность, мойку или плиту.', 'obj:kitchen_island', 'world:furniture/90 — каталоги кухонной мебели'),
  ('dom:technology.furniture', 19, 1995, '1990-е годы', 'В 1990-е годы выдвижные ящики кухонных шкафов стали ставить на роликовые и шариковые направляющие с доводчиками.', 'obj:drawer_slide', 'world:furniture/90 — каталоги мебельной фурнитуры'),
  ('dom:technology.furniture', 20, 2000, '2000-е годы', 'В 2000-е годы столешницы из искусственного камня и кварцевого агломерата стали частой заменой ламинированным плитам.', 'obj:tabletop', 'world:furniture/90 — справочник конструктора мебели, кухонные столешницы'),
  ('dom:technology.furniture', 21, 2005, '2000-е годы', 'В 2000-е годы в кухонной мебели появилась светодиодная подсветка рабочей зоны и полок.', 'obj:task_lighting', 'world:furniture/90 — каталоги мебельной фурнитуры'),
  ('dom:technology.furniture', 22, 2010, '2010-е годы', 'В 2010-е годы распространились индукционные варочные панели со стеклокерамикой и встроенная техника с электронным управлением.', 'obj:built_in_appliance', 'world:furniture/90 — справочник по бытовой технике, варочные панели'),
  ('dom:technology.furniture', 23, 2015, '2010-е годы', 'В 2010-е годы кухню всё чаще проектировали в программах трёхмерной визуализации, подбирая расстановку мебели и техники на экране.', 'obj:kitchen_design', 'world:furniture/90 — справочник конструктора мебели'),
  ('dom:technology.furniture', 24, 2020, '2020-е годы', 'В 2020-е годы получили распространение кухни без ручек с открыванием фасадов нажатием и скрытыми доводчиками.', 'obj:furniture_facade', 'world:furniture/90 — каталоги кухонной мебели');
