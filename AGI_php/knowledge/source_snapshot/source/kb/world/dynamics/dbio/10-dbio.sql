-- Жизненные циклы организмов: процессы, стадии и переходы состояний.
-- Источники: world:dynamics/dbio/10 — школьный учебник биологии, разделы
-- «Развитие растений», «Развитие насекомых», «Развитие земноводных» и
-- «Возрастные периоды человека».

DELETE FROM rita_concept WHERE source = 'world:dynamics/dbio/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dbio/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dbio/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dbio/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dbio/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dbio/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dbio/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:lifecycle', 'object', 'цикл', 'жизненный', '', 'm', 'kb', 'world:dynamics/dbio/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lifecycle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lifecycle', 1, 'essential', 'is_a', 'obj:process', 'жизненный цикл — последовательность стадий существования и развития живого организма от возникновения до завершения жизни или образования следующего поколения', 'world:dynamics/dbio/10');

DELETE FROM rita_process_role WHERE process IN (
  'proc:plant_lifecycle', 'proc:plant_seed', 'proc:plant_germination', 'proc:plant_sprout',
  'proc:plant_flowering', 'proc:plant_fruit',
  'proc:butterfly_lifecycle', 'proc:butterfly_egg', 'proc:butterfly_caterpillar',
  'proc:butterfly_pupa', 'proc:butterfly_adult',
  'proc:frog_lifecycle', 'proc:frog_spawn', 'proc:frog_tadpole', 'proc:frog_adult',
  'proc:bird_lifecycle', 'proc:bird_egg', 'proc:bird_chick', 'proc:bird_adult',
  'proc:mammal_lifecycle', 'proc:mammal_young', 'proc:mammal_adult',
  'proc:human_lifecycle', 'proc:human_infancy', 'proc:human_childhood',
  'proc:human_youth', 'proc:human_maturity', 'proc:human_old_age'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:plant_lifecycle', 'жизненный цикл растения', 'life', 'растение проходит стадии от семени через развитие и плодоношение к новому семени', 'world:dynamics/dbio/10'),
  ('proc:plant_seed', 'стадия семени растения', 'life', 'начальная и завершающая стадия жизненного цикла растения', 'world:dynamics/dbio/10'),
  ('proc:plant_germination', 'прорастание растения', 'life', 'семя начинает рост и из него появляется молодое растение', 'world:dynamics/dbio/10'),
  ('proc:plant_sprout', 'росток растения', 'life', 'молодое растение развивается после прорастания семени', 'world:dynamics/dbio/10'),
  ('proc:plant_flowering', 'цветение растения', 'life', 'растение образует цветки и проходит стадию цветения', 'world:dynamics/dbio/10'),
  ('proc:plant_fruit', 'плодоношение растения', 'life', 'после цветения растение образует плод с семенами', 'world:dynamics/dbio/10'),
  ('proc:butterfly_lifecycle', 'жизненный цикл бабочки', 'life', 'бабочка проходит полное превращение: яйцо, гусеница, куколка и взрослое насекомое', 'world:dynamics/dbio/10'),
  ('proc:butterfly_egg', 'яйцо бабочки', 'life', 'начальная стадия развития бабочки', 'world:dynamics/dbio/10'),
  ('proc:butterfly_caterpillar', 'гусеница бабочки', 'life', 'личиночная стадия развития бабочки', 'world:dynamics/dbio/10'),
  ('proc:butterfly_pupa', 'куколка бабочки', 'life', 'стадия куколки перед выходом взрослой бабочки', 'world:dynamics/dbio/10'),
  ('proc:butterfly_adult', 'взрослая бабочка', 'life', 'взрослая стадия после метаморфоза', 'world:dynamics/dbio/10'),
  ('proc:frog_lifecycle', 'жизненный цикл лягушки', 'life', 'лягушка развивается от икры через головастика во взрослое земноводное', 'world:dynamics/dbio/10'),
  ('proc:frog_spawn', 'икра лягушки', 'life', 'начальная стадия развития лягушки в воде', 'world:dynamics/dbio/10'),
  ('proc:frog_tadpole', 'головастик лягушки', 'life', 'личиночная водная стадия развития лягушки', 'world:dynamics/dbio/10'),
  ('proc:frog_adult', 'взрослая лягушка', 'life', 'взрослая стадия после метаморфоза', 'world:dynamics/dbio/10'),
  ('proc:bird_lifecycle', 'жизненный цикл птицы', 'life', 'птица развивается от яйца через птенца во взрослую особь', 'world:dynamics/dbio/10'),
  ('proc:bird_egg', 'яйцо птицы', 'life', 'начальная стадия развития птицы', 'world:dynamics/dbio/10'),
  ('proc:bird_chick', 'птенец птицы', 'life', 'молодая стадия развития птицы после вылупления', 'world:dynamics/dbio/10'),
  ('proc:bird_adult', 'взрослая птица', 'life', 'взрослая стадия развития птицы', 'world:dynamics/dbio/10'),
  ('proc:mammal_lifecycle', 'жизненный цикл млекопитающего', 'life', 'млекопитающее развивается от детёныша до взрослой особи', 'world:dynamics/dbio/10'),
  ('proc:mammal_young', 'детёныш млекопитающего', 'life', 'молодая стадия развития млекопитающего', 'world:dynamics/dbio/10'),
  ('proc:mammal_adult', 'взрослое млекопитающее', 'life', 'взрослая стадия развития млекопитающего', 'world:dynamics/dbio/10'),
  ('proc:human_lifecycle', 'жизненный цикл человека', 'life', 'человек проходит стадии младенчества, детства, юности, зрелости и старости', 'world:dynamics/dbio/10'),
  ('proc:human_infancy', 'младенчество человека', 'life', 'ранняя стадия жизни человека после рождения', 'world:dynamics/dbio/10'),
  ('proc:human_childhood', 'детство человека', 'life', 'стадия роста и обучения человека', 'world:dynamics/dbio/10'),
  ('proc:human_youth', 'юность человека', 'life', 'стадия перехода от детства к зрелости', 'world:dynamics/dbio/10'),
  ('proc:human_maturity', 'зрелость человека', 'life', 'стадия взрослой жизни человека', 'world:dynamics/dbio/10'),
  ('proc:human_old_age', 'старость человека', 'life', 'поздняя стадия жизни человека', 'world:dynamics/dbio/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:plant_lifecycle', 'object', 'obj:plant', 'растение'),
  ('proc:plant_seed', 'object', 'obj:plant', 'растение на стадии семени'),
  ('proc:plant_germination', 'object', 'obj:plant', 'прорастающее растение'),
  ('proc:plant_sprout', 'object', 'obj:plant', 'росток'),
  ('proc:plant_flowering', 'object', 'obj:plant', 'цветущее растение'),
  ('proc:plant_fruit', 'object', 'obj:plant', 'плодоносящее растение'),
  ('proc:butterfly_lifecycle', 'object', 'obj:butterfly', 'бабочка'),
  ('proc:butterfly_egg', 'object', 'obj:butterfly', 'бабочка на стадии яйца'),
  ('proc:butterfly_caterpillar', 'object', 'obj:butterfly', 'гусеница'),
  ('proc:butterfly_pupa', 'object', 'obj:butterfly', 'куколка'),
  ('proc:butterfly_adult', 'object', 'obj:butterfly', 'взрослая бабочка'),
  ('proc:frog_lifecycle', 'object', 'obj:frog', 'лягушка'),
  ('proc:frog_spawn', 'object', 'obj:frog', 'икра'),
  ('proc:frog_tadpole', 'object', 'obj:frog', 'головастик'),
  ('proc:frog_adult', 'object', 'obj:frog', 'взрослая лягушка'),
  ('proc:bird_lifecycle', 'object', 'obj:bird', 'птица'),
  ('proc:bird_egg', 'object', 'obj:bird', 'яйцо птицы'),
  ('proc:bird_chick', 'object', 'obj:bird', 'птенец'),
  ('proc:bird_adult', 'object', 'obj:bird', 'взрослая птица'),
  ('proc:mammal_lifecycle', 'object', 'obj:mammal', 'млекопитающее'),
  ('proc:mammal_young', 'object', 'obj:mammal', 'детёныш'),
  ('proc:mammal_adult', 'object', 'obj:mammal', 'взрослое млекопитающее'),
  ('proc:human_lifecycle', 'object', 'obj:human', 'человек'),
  ('proc:human_infancy', 'object', 'obj:human', 'младенец'),
  ('proc:human_childhood', 'object', 'obj:human', 'ребёнок'),
  ('proc:human_youth', 'object', 'obj:human', 'человек в юности'),
  ('proc:human_maturity', 'object', 'obj:human', 'зрелый человек'),
  ('proc:human_old_age', 'object', 'obj:human', 'человек в старости');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:plant_lifecycle', 'is_a', 'proc:a_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_lifecycle', 'concept', 'obj:lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:butterfly_lifecycle', 'is_a', 'proc:a_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:butterfly_lifecycle', 'concept', 'obj:lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:frog_lifecycle', 'is_a', 'proc:a_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:frog_lifecycle', 'concept', 'obj:lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:bird_lifecycle', 'is_a', 'proc:a_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:bird_lifecycle', 'concept', 'obj:lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:mammal_lifecycle', 'is_a', 'proc:a_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:mammal_lifecycle', 'concept', 'obj:lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_lifecycle', 'is_a', 'proc:a_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_lifecycle', 'concept', 'obj:lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_seed', 'is_a', 'proc:plant_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_germination', 'is_a', 'proc:plant_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_sprout', 'is_a', 'proc:plant_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_flowering', 'is_a', 'proc:plant_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_fruit', 'is_a', 'proc:plant_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:butterfly_egg', 'is_a', 'proc:butterfly_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:butterfly_caterpillar', 'is_a', 'proc:butterfly_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:butterfly_pupa', 'is_a', 'proc:butterfly_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:butterfly_adult', 'is_a', 'proc:butterfly_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:frog_spawn', 'is_a', 'proc:frog_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:frog_tadpole', 'is_a', 'proc:frog_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:frog_adult', 'is_a', 'proc:frog_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:bird_egg', 'is_a', 'proc:bird_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:bird_chick', 'is_a', 'proc:bird_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:bird_adult', 'is_a', 'proc:bird_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:mammal_young', 'is_a', 'proc:mammal_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:mammal_adult', 'is_a', 'proc:mammal_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_infancy', 'is_a', 'proc:human_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_childhood', 'is_a', 'proc:human_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_youth', 'is_a', 'proc:human_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_maturity', 'is_a', 'proc:human_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_old_age', 'is_a', 'proc:human_lifecycle', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_seed', 'part_of', 'proc:plant_lifecycle', 'этап 1 и этап 6: семя', 'world:dynamics/dbio/10'),
  ('proc:plant_germination', 'part_of', 'proc:plant_lifecycle', 'этап 2: прорастание', 'world:dynamics/dbio/10'),
  ('proc:plant_sprout', 'part_of', 'proc:plant_lifecycle', 'этап 3: росток', 'world:dynamics/dbio/10'),
  ('proc:plant_flowering', 'part_of', 'proc:plant_lifecycle', 'этап 4: цветение', 'world:dynamics/dbio/10'),
  ('proc:plant_fruit', 'part_of', 'proc:plant_lifecycle', 'этап 5: плод', 'world:dynamics/dbio/10'),
  ('proc:butterfly_egg', 'part_of', 'proc:butterfly_lifecycle', 'этап 1: яйцо', 'world:dynamics/dbio/10'),
  ('proc:butterfly_caterpillar', 'part_of', 'proc:butterfly_lifecycle', 'этап 2: гусеница', 'world:dynamics/dbio/10'),
  ('proc:butterfly_pupa', 'part_of', 'proc:butterfly_lifecycle', 'этап 3: куколка', 'world:dynamics/dbio/10'),
  ('proc:butterfly_adult', 'part_of', 'proc:butterfly_lifecycle', 'этап 4: бабочка после метаморфоза', 'world:dynamics/dbio/10'),
  ('proc:frog_spawn', 'part_of', 'proc:frog_lifecycle', 'этап 1: икра', 'world:dynamics/dbio/10'),
  ('proc:frog_tadpole', 'part_of', 'proc:frog_lifecycle', 'этап 2: головастик', 'world:dynamics/dbio/10'),
  ('proc:frog_adult', 'part_of', 'proc:frog_lifecycle', 'этап 3: лягушка', 'world:dynamics/dbio/10'),
  ('proc:bird_egg', 'part_of', 'proc:bird_lifecycle', 'этап 1: яйцо', 'world:dynamics/dbio/10'),
  ('proc:bird_chick', 'part_of', 'proc:bird_lifecycle', 'этап 2: птенец', 'world:dynamics/dbio/10'),
  ('proc:bird_adult', 'part_of', 'proc:bird_lifecycle', 'этап 3: взрослая птица', 'world:dynamics/dbio/10'),
  ('proc:mammal_young', 'part_of', 'proc:mammal_lifecycle', 'этап 1: детёныш', 'world:dynamics/dbio/10'),
  ('proc:mammal_adult', 'part_of', 'proc:mammal_lifecycle', 'этап 2: взрослое млекопитающее', 'world:dynamics/dbio/10'),
  ('proc:human_infancy', 'part_of', 'proc:human_lifecycle', 'этап 1: младенчество', 'world:dynamics/dbio/10'),
  ('proc:human_childhood', 'part_of', 'proc:human_lifecycle', 'этап 2: детство', 'world:dynamics/dbio/10'),
  ('proc:human_youth', 'part_of', 'proc:human_lifecycle', 'этап 3: юность', 'world:dynamics/dbio/10'),
  ('proc:human_maturity', 'part_of', 'proc:human_lifecycle', 'этап 4: зрелость', 'world:dynamics/dbio/10'),
  ('proc:human_old_age', 'part_of', 'proc:human_lifecycle', 'этап 5: старость', 'world:dynamics/dbio/10'),
  ('proc:plant_seed', 'causes', 'proc:plant_germination', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_germination', 'causes', 'proc:plant_sprout', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_sprout', 'causes', 'proc:plant_flowering', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_flowering', 'causes', 'proc:plant_fruit', NULL, 'world:dynamics/dbio/10'),
  ('proc:plant_fruit', 'causes', 'proc:plant_seed', 'плод содержит семена следующего поколения', 'world:dynamics/dbio/10'),
  ('proc:butterfly_egg', 'causes', 'proc:butterfly_caterpillar', NULL, 'world:dynamics/dbio/10'),
  ('proc:butterfly_caterpillar', 'causes', 'proc:butterfly_pupa', NULL, 'world:dynamics/dbio/10'),
  ('proc:butterfly_pupa', 'causes', 'proc:butterfly_adult', 'метаморфоз', 'world:dynamics/dbio/10'),
  ('proc:frog_spawn', 'causes', 'proc:frog_tadpole', NULL, 'world:dynamics/dbio/10'),
  ('proc:frog_tadpole', 'causes', 'proc:frog_adult', 'метаморфоз', 'world:dynamics/dbio/10'),
  ('proc:bird_egg', 'causes', 'proc:bird_chick', NULL, 'world:dynamics/dbio/10'),
  ('proc:bird_chick', 'causes', 'proc:bird_adult', NULL, 'world:dynamics/dbio/10'),
  ('proc:mammal_young', 'causes', 'proc:mammal_adult', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_infancy', 'causes', 'proc:human_childhood', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_childhood', 'causes', 'proc:human_youth', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_youth', 'causes', 'proc:human_maturity', NULL, 'world:dynamics/dbio/10'),
  ('proc:human_maturity', 'causes', 'proc:human_old_age', NULL, 'world:dynamics/dbio/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:plant', 'семя', 'прорастание', 'proc:plant_lifecycle', 'семя получает условия для прорастания', '', 0, 'world:dynamics/dbio/10'),
  ('obj:plant', 'прорастание', 'росток', 'proc:plant_lifecycle', 'из семени появляется молодое растение', '', 0, 'world:dynamics/dbio/10'),
  ('obj:plant', 'росток', 'цветение', 'proc:plant_lifecycle', 'растение развивается до стадии цветения', '', 0, 'world:dynamics/dbio/10'),
  ('obj:plant', 'цветение', 'плод', 'proc:plant_lifecycle', 'после цветения образуется плод с семенами', '', 0, 'world:dynamics/dbio/10'),
  ('obj:plant', 'плод', 'семя', 'proc:plant_lifecycle', 'в плоде созревают семена следующего поколения', '', 0, 'world:dynamics/dbio/10'),
  ('obj:butterfly', 'яйцо', 'гусеница', 'proc:butterfly_lifecycle', 'из яйца выходит личинка-гусеница', '', 0, 'world:dynamics/dbio/10'),
  ('obj:butterfly', 'гусеница', 'куколка', 'proc:butterfly_lifecycle', 'гусеница окукливается', '', 0, 'world:dynamics/dbio/10'),
  ('obj:butterfly', 'куколка', 'бабочка', 'proc:butterfly_lifecycle', 'происходит метаморфоз и выходит взрослое насекомое', '', 0, 'world:dynamics/dbio/10'),
  ('obj:frog', 'икра', 'головастик', 'proc:frog_lifecycle', 'из икры выходит личинка', '', 0, 'world:dynamics/dbio/10'),
  ('obj:frog', 'головастик', 'лягушка', 'proc:frog_lifecycle', 'головастик проходит метаморфоз', '', 0, 'world:dynamics/dbio/10'),
  ('obj:bird', 'яйцо', 'птенец', 'proc:bird_lifecycle', 'из яйца вылупляется птенец', '', 0, 'world:dynamics/dbio/10'),
  ('obj:bird', 'птенец', 'взрослая птица', 'proc:bird_lifecycle', 'птенец вырастает во взрослую птицу', '', 0, 'world:dynamics/dbio/10'),
  ('obj:mammal', 'детёныш', 'взрослое млекопитающее', 'proc:mammal_lifecycle', 'детёныш растёт и достигает взрослого состояния', '', 0, 'world:dynamics/dbio/10'),
  ('obj:human', 'младенчество', 'детство', 'proc:human_lifecycle', 'человек растёт после младенчества', '', 0, 'world:dynamics/dbio/10'),
  ('obj:human', 'детство', 'юность', 'proc:human_lifecycle', 'человек переходит из детства в юность', '', 0, 'world:dynamics/dbio/10'),
  ('obj:human', 'юность', 'зрелость', 'proc:human_lifecycle', 'человек достигает зрелости', '', 0, 'world:dynamics/dbio/10'),
  ('obj:human', 'зрелость', 'старость', 'proc:human_lifecycle', 'человек переходит к позднему периоду жизни', '', 0, 'world:dynamics/dbio/10');
