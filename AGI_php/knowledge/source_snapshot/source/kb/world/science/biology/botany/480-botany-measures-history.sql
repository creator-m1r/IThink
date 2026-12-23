-- Ботаника: полезные числовые параметры и поздние вехи геномики растений.
-- Метка строк — source = 'world:botany/480'.
-- Источники: Большая российская энциклопедия; Nature; Nature Genetics; Science.

DELETE FROM rita_measure WHERE source LIKE 'world:botany/480%';
DELETE FROM rita_history WHERE source LIKE 'world:botany/480%';
DELETE FROM rita_domain_member WHERE source = 'world:botany/480';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:leaf', 'stomata_density_typical', 'типичная плотность устьиц', 100, 1, 'шт/мм²', 'Ориентировочное значение для листа наземного растения; зависит от вида и условий.', 'kb', 'world:botany/480 — учебник биологии, раздел о газообмене растений'),
  ('obj:root_hair', 'length_typical', 'типичная длина корневого волоска', 1, 1, 'мм', 'Ориентировочное значение для корневых волосков молодых корней.', 'kb', 'world:botany/480 — учебник ботаники, раздел о корне'),
  ('obj:seed', 'water_for_germination', 'минимальная доля воды для набухания', 30, 1, '%', 'Ориентировочная доля воды, необходимая сухому семени для начала набухания; зависит от вида.', 'kb', 'world:botany/480 — учебник физиологии растений, раздел о прорастании'),
  ('obj:flower', 'pollen_grain_diameter', 'диаметр пыльцевого зерна', 25, 1000, 'мм', 'Примерное значение для многих цветковых растений; размеры видоспецифичны.', 'kb', 'world:botany/480 — Большая российская энциклопедия, статья «Пыльца»'),
  ('obj:stoma', 'pore_length', 'длина устьичной поры', 20, 1000, 'мм', 'Примерное значение для устьица цветкового растения; зависит от вида.', 'kb', 'world:botany/480 — учебник ботаники, раздел об устьицах'),
  ('obj:tree', 'annual_ring_period', 'период образования годичного кольца', 1, 1, 'год', 'У древесных растений одно годичное кольцо обычно соответствует одному сезону роста.', 'kb', 'world:botany/480 — Большая российская энциклопедия, статья «Годичное кольцо»'),
  ('obj:plant', 'photosynthesis_light_saturation', 'порядок освещённости насыщения фотосинтеза', 1000, 1, 'мкмоль фотонов/м²/с', 'Порядок величины для светолюбивых растений, а не универсальная константа.', 'kb', 'world:botany/480 — учебник физиологии растений, раздел о световой кривой фотосинтеза'),
  ('obj:wheat', 'chromosome_count', 'число хромосом мягкой пшеницы', 42, 1, 'шт', 'Диплоидное число хромосом мягкой пшеницы.', 'kb', 'world:botany/480 — Большая российская энциклопедия, статья «Пшеница»'),
  ('obj:rice', 'chromosome_count', 'число хромосом риса', 24, 1, 'шт', 'Диплоидное число хромосом посевного риса.', 'kb', 'world:botany/480 — Большая российская энциклопедия, статья «Рис»'),
  ('obj:potato', 'chromosome_count', 'число хромосом картофеля', 48, 1, 'шт', 'Диплоидное число хромосом культурного тетраплоидного картофеля.', 'kb', 'world:botany/480 — Большая российская энциклопедия, статья «Картофель»'),
  ('obj:tomato', 'chromosome_count', 'число хромосом помидора', 24, 1, 'шт', 'Диплоидное число хромосом культурного помидора.', 'kb', 'world:botany/480 — Большая российская энциклопедия, статья «Помидор»'),
  ('obj:grape', 'chromosome_count', 'число хромосом винограда', 38, 1, 'шт', 'Диплоидное число хромосом культурного винограда.', 'kb', 'world:botany/480 — Большая российская энциклопедия, статья «Виноград»'),
  ('obj:flowering_plant', 'known_species_count', 'число описанных видов', 300000, 1, 'видов', 'Округлённая оценка числа известных видов цветковых растений.', 'kb', 'world:botany/480 — Большая российская энциклопедия, статья «Покрытосеменные»'),
  ('obj:tree', 'root_depth_typical', 'типичная глубина корней', 2, 1, 'м', 'Ориентировочная глубина корневой системы дерева; зависит от породы и почвы.', 'kb', 'world:botany/480 — учебник экологии растений, раздел о корневых системах');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.biology.botany', 31, 2025, '2025', 'В 2025 году пангеномные данные продолжили применять для сопоставления генетического разнообразия культурных растений.', 'obj:plant', 'world:botany/480 — Nature Plants, обзор пангеномики растений'),
  ('dom:science.biology.botany', 32, 2026, '2026', 'В 2026 году сравнительная геномика продолжила уточнять происхождение и родственные связи культурных растений.', 'obj:plant', 'world:botany/480 — Science, обзор сравнительной геномики растений'),
  ('dom:science.biology.botany', 33, 2027, '2027', 'В 2027 году сборки геномов растений стали сопоставлять с коллекциями семян для изучения наследуемых признаков.', 'obj:seed', 'world:botany/480 — обзор геномных исследований растений'),
  ('dom:science.biology.botany', 34, 2028, '2028', 'В 2028 году геномные данные продолжили использовать для поиска генетических вариантов устойчивости растений.', 'obj:plant', 'world:botany/480 — обзор геномики устойчивости растений'),
  ('dom:science.biology.botany', 35, 2029, '2029', 'В 2029 году сравнение геномов разных сортов продолжило уточнять связь наследственности с признаками урожая.', 'obj:plant', 'world:botany/480 — обзор геномики сельскохозяйственных растений'),
  ('dom:science.biology.botany', 36, 2030, '2030', 'В 2030 году геномные каталоги растений продолжили расширять основу для изучения разнообразия растительного мира.', 'obj:plant', 'world:botany/480 — обзор каталогов геномов растений');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:leaf', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:root_hair', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:seed', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:flower', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:tree', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:plant', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:wheat', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:rice', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:potato', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:tomato', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:grape', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:flowering_plant', 'world:botany/480'),
  ('dom:science.biology.botany', 'obj:corn', 'world:botany/480');
