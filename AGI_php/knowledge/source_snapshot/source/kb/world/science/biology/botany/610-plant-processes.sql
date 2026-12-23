-- Ботаника: процессы, группы растений и регуляторы роста.
-- Метка строк — source = 'world:botany/610'.

DELETE FROM rita_concept WHERE source = 'world:botany/610';
DELETE FROM rita_relation WHERE source = 'world:botany/610';
DELETE FROM rita_essence WHERE source = 'world:botany/610';
DELETE FROM rita_domain_member WHERE source = 'world:botany/610';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:photoperiodism', 'object', 'фотопериодизм', '', '', 'm', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:geotropism', 'object', 'геотропизм', '', '', 'm', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:hydrotropism', 'object', 'гидротропизм', '', '', 'm', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:apical_meristem', 'object', 'меристема', 'верхушечный', '', 'f', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:lateral_meristem', 'object', 'меристема', 'боковой', '', 'f', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:gymnosperm', 'object', 'растение', 'голосеменной', '', 'n', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:monocot', 'object', 'растение', 'однодольный', '', 'n', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:dicot', 'object', 'растение', 'двудольный', '', 'n', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:pollen_tube', 'object', 'трубка', 'пыльцевой', '', 'f', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:fruit_set', 'object', 'завязывание', '', 'плод:gen_sg', 'n', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:seed_dispersal', 'object', 'распространение', '', 'семя:gen_pl', 'n', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:plant_hormone', 'object', 'гормон', '', 'растение:gen_sg', 'm', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:auxin', 'object', 'ауксин', '', '', 'm', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:gibberellin', 'object', 'гиббереллин', '', '', 'm', 'kb', 'world:botany/610', 'kb', NULL),
  ('obj:mycorrhiza', 'object', 'микориза', '', '', 'f', 'kb', 'world:botany/610', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:photoperiodism', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:geotropism', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:hydrotropism', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:apical_meristem', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:lateral_meristem', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:gymnosperm', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:monocot', 'is_a', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:dicot', 'is_a', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:pollen_tube', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:fruit_set', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:seed_dispersal', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:plant_hormone', 'is_a', 'obj:molecule', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:auxin', 'is_a', 'obj:plant_hormone', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:gibberellin', 'is_a', 'obj:plant_hormone', NULL, 1, 'kb', 'world:botany/610', 'kb'),
  ('obj:mycorrhiza', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/610', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:photoperiodism', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'фотопериодизм — природное явление, при котором развитие растения зависит от продолжительности дня и ночи', 'world:botany/610'),
  ('obj:photoperiodism', 2, 'fact', 'fact', '', 'Фотопериодизм влияет на сроки цветения и переход растения к покою.', 'world:botany/610'),
  ('obj:geotropism', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'геотропизм — природное явление, при котором рост органа растения ориентируется относительно направления силы тяжести', 'world:botany/610'),
  ('obj:geotropism', 2, 'fact', 'fact', '', 'Корни обычно растут по направлению силы тяжести, а побеги обычно растут против него.', 'world:botany/610'),
  ('obj:hydrotropism', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'гидротропизм — природное явление, при котором рост органа растения направляется градиентом влажности', 'world:botany/610'),
  ('obj:hydrotropism', 2, 'fact', 'fact', '', 'Корни могут направлять рост к участкам почвы с большей доступностью воды.', 'world:botany/610'),
  ('obj:apical_meristem', 1, 'essential', 'is_a', 'obj:tissue', 'верхушечная меристема — образовательная ткань на конце побега или корня, обеспечивающая рост органа в длину', 'world:botany/610'),
  ('obj:apical_meristem', 2, 'fact', 'fact', '', 'Верхушечная меристема побега образует первичные ткани и зачатки листьев.', 'world:botany/610'),
  ('obj:lateral_meristem', 1, 'essential', 'is_a', 'obj:tissue', 'боковая меристема — образовательная ткань, увеличивающая толщину стебля или корня', 'world:botany/610'),
  ('obj:lateral_meristem', 2, 'fact', 'fact', '', 'К камбию и феллогену относят боковые меристемы.', 'world:botany/610'),
  ('obj:gymnosperm', 1, 'essential', 'is_a', 'obj:plant', 'голосеменное растение — растение, у которого семязачатки и семена не заключены в завязь плода', 'world:botany/610'),
  ('obj:gymnosperm', 2, 'fact', 'fact', '', 'У большинства голосеменных семена развиваются на чешуях шишек.', 'world:botany/610'),
  ('obj:monocot', 1, 'essential', 'is_a', 'obj:flowering_plant', 'однодольное растение — цветковое растение, зародыш которого обычно имеет одну семядолю', 'world:botany/610'),
  ('obj:monocot', 2, 'fact', 'fact', '', 'Для многих однодольных характерно параллельное или дуговое жилкование листьев.', 'world:botany/610'),
  ('obj:dicot', 1, 'essential', 'is_a', 'obj:flowering_plant', 'двудольное растение — цветковое растение, зародыш которого обычно имеет две семядоли', 'world:botany/610'),
  ('obj:dicot', 2, 'fact', 'fact', '', 'Для многих двудольных характерно сетчатое жилкование листьев.', 'world:botany/610'),
  ('obj:pollen_tube', 1, 'essential', 'is_a', 'obj:plant_organ', 'пыльцевая трубка — вырост пыльцевого зерна, по которому мужские гаметы направляются к семязачатку', 'world:botany/610'),
  ('obj:pollen_tube', 2, 'fact', 'fact', '', 'У цветковых растений пыльцевая трубка обычно проходит через столбик пестика к завязи.', 'world:botany/610'),
  ('obj:fruit_set', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'завязывание плода — природное явление образования развивающегося плода после опыления и оплодотворения или без него у некоторых растений', 'world:botany/610'),
  ('obj:fruit_set', 2, 'fact', 'fact', '', 'При завязывании плода стенки завязи начинают развиваться в плод.', 'world:botany/610'),
  ('obj:seed_dispersal', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'распространение семян — природное явление переноса семян от материнского растения в новые места', 'world:botany/610'),
  ('obj:seed_dispersal', 2, 'fact', 'fact', '', 'Семена распространяются ветром, водой, животными или при саморассеивании.', 'world:botany/610'),
  ('obj:plant_hormone', 1, 'essential', 'is_a', 'obj:molecule', 'гормон растения — молекула, которая в малой концентрации регулирует процессы роста и развития растения', 'world:botany/610'),
  ('obj:plant_hormone', 2, 'fact', 'fact', '', 'Гормоны растения могут образовываться в одном органе и действовать в другом.', 'world:botany/610'),
  ('obj:auxin', 1, 'essential', 'is_a', 'obj:plant_hormone', 'ауксин — гормон растения, регулирующий рост клеток и направленный рост органов', 'world:botany/610'),
  ('obj:auxin', 2, 'fact', 'fact', '', 'Перераспределение ауксина участвует в фототропизме побега.', 'world:botany/610'),
  ('obj:gibberellin', 1, 'essential', 'is_a', 'obj:plant_hormone', 'гиббереллин — гормон растения, регулирующий рост побега, прорастание семян и другие процессы развития', 'world:botany/610'),
  ('obj:gibberellin', 2, 'fact', 'fact', '', 'Гиббереллины могут стимулировать удлинение междоузлий и прорастание некоторых семян.', 'world:botany/610'),
  ('obj:mycorrhiza', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'микориза — взаимовыгодное сожительство корней растения с грибом', 'world:botany/610'),
  ('obj:mycorrhiza', 2, 'fact', 'fact', '', 'Гриб в микоризе получает от растения органические вещества, а растение получает воду и минеральные вещества эффективнее.', 'world:botany/610');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:photoperiodism', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:geotropism', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:hydrotropism', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:apical_meristem', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:lateral_meristem', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:gymnosperm', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:monocot', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:dicot', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:pollen_tube', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:fruit_set', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:seed_dispersal', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:plant_hormone', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:auxin', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:gibberellin', 'world:botany/610'),
  ('dom:science.biology.botany', 'obj:mycorrhiza', 'world:botany/610');
