-- Классы и поля (Rita/docs/27-BRAIN-ENTITIES.md, D-159): род — класс, у класса — поля с типом; виды наследуют поля
-- рода и могут переопределить поле того же имени. Поле — связь (rel) или параметр (param, rita_measure). Шаг 1 — пять
-- родов: животное, растение, инструмент, вещество, специалист (профессия). Метка строк — source = 'kb:94-brain-classes' (файл был 91-brain-classes.sql до слияния с 91-brain-mind.sql).

DELETE FROM rita_class_slot WHERE source = 'kb:94-brain-classes';
DELETE FROM rita_relation WHERE source = 'kb:94-brain-classes';
DELETE FROM rita_wordform_exception WHERE note_ru LIKE 'kb:94-brain-classes%';
DELETE FROM rita_construction WHERE id LIKE 'field\_%' ESCAPE '\';
DELETE FROM rita_branch WHERE tbl = 'speak.construction' AND version = 1 AND n BETWEEN 5150 AND 5290 AND n % 10 = 8;

-- Новые виды связей — поля, которых не было: питание, орудия и место работы.
REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES
  ('eats', 19, 1, 0, 'питается', 'Пища существа: волк питается зайцами и оленями. Наследуется от рода (хищник — животными).'),
  ('uses_tool', 20, 1, 0, 'работает орудием', 'Орудия труда специалиста: пекарь — печь, портной — иглой и швейной машиной.'),
  ('works_in', 21, 1, 0, 'работает в', 'Место работы специалиста: врач — в больнице, пекарь — в пекарне.');

REPLACE INTO rita_class_slot (class, slot, n, title_ru, rel, param, range_ids, unit, verb, say, source) VALUES
  -- Животное: среда обитания, питание, части тела, масса, умения; млекопитающее — срок беременности.
  ('obj:animal', 'habitat', 1, 'среда обитания', 'lives_in', NULL, 'obj:nat_community,obj:water_body,obj:place,obj:natural_zone', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:animal', 'food', 2, 'питание', 'eats', NULL, 'obj:living,obj:food', NULL, 'питаться,есть,кормиться', 'field_eats', 'kb:94-brain-classes'),
  ('obj:animal', 'body', 3, 'части тела', 'has_part', NULL, 'obj:organ,obj:body_part,obj:tissue', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:animal', 'mass', 4, 'масса', NULL, 'mass', NULL, 'кг', NULL, NULL, 'kb:94-brain-classes'),
  ('obj:animal', 'skills', 5, 'умения', 'can', NULL, 'act:action', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:predator', 'food', 2, 'питание', 'eats', NULL, 'obj:animal,obj:living,obj:food', NULL, 'питаться,есть,охотиться', 'field_eats', 'kb:94-brain-classes'),
  ('obj:herbivore', 'food', 2, 'питание', 'eats', NULL, 'obj:plant,obj:food', NULL, 'питаться,есть', 'field_eats', 'kb:94-brain-classes'),
  -- Живое существо: состав — вещества, из которых оно состоит (вода, белки, жиры), с долей (qty, %); это не
  -- детали тела (has_part — органы), а неотъемлемые составляющие без своей формы и места.
  ('obj:living', 'composition', 7, 'состав (вещества)', 'made_from', NULL, 'obj:substance', NULL, 'состоять', 'field_made_from', 'kb:94-brain-classes'),
  ('obj:mammal', 'gestation', 6, 'срок беременности', NULL, 'gestation', NULL, 'дней', NULL, NULL, 'kb:94-brain-classes'),
  -- Растение: где растёт, части, высота, применение.
  ('obj:plant', 'habitat', 1, 'где растёт', 'lives_in', NULL, 'obj:nat_community,obj:place,obj:natural_zone', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:plant', 'parts', 2, 'части', 'has_part', NULL, 'obj:plant_organ,obj:organ,obj:part', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:plant', 'height', 3, 'высота', NULL, 'height', NULL, 'м', NULL, NULL, 'kb:94-brain-classes'),
  ('obj:plant', 'use', 4, 'применение', 'used_for', NULL, 'act:action,obj:activity', NULL, NULL, NULL, 'kb:94-brain-classes'),
  -- Инструмент: материал, назначение, части, масса.
  ('obj:tool', 'material', 1, 'материал', 'made_of', NULL, 'obj:material,obj:substance', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:tool', 'purpose', 2, 'назначение', 'used_for', NULL, 'act:action,obj:activity', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:tool', 'parts', 3, 'части', 'has_part', NULL, 'obj:part,obj:thing,obj:part_of_whole', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:tool', 'mass', 4, 'масса', NULL, 'mass', NULL, 'кг', NULL, NULL, 'kb:94-brain-classes'),
  -- Вещество: плотность, температуры плавления и кипения, состав, применение.
  ('obj:substance', 'density', 1, 'плотность', NULL, 'density', NULL, 'кг/м³', NULL, NULL, 'kb:94-brain-classes'),
  ('obj:substance', 'melting', 2, 'температура плавления', NULL, 'melting_point', NULL, '°C', NULL, NULL, 'kb:94-brain-classes'),
  ('obj:substance', 'boiling', 3, 'температура кипения', NULL, 'boiling_point', NULL, '°C', NULL, NULL, 'kb:94-brain-classes'),
  ('obj:substance', 'composition', 4, 'состав', 'made_from', NULL, 'obj:substance', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:substance', 'use', 5, 'применение', 'used_for', NULL, 'act:action,obj:activity', NULL, NULL, NULL, 'kb:94-brain-classes'),
  -- Машина и деталь (машиностроение): «часть» здесь — изготовленная деталь узла из материала; у живого та же связь
  -- has_part — орган, а вещество состава (вода в человеке) — made_from. Поле называет связь словами своей области.
  ('obj:machine', 'parts', 1, 'детали и узлы', 'has_part', NULL, 'obj:part,obj:assembly,obj:engine,obj:thing', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:machine', 'material', 2, 'материал', 'made_of', NULL, 'obj:material', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:machine', 'purpose', 3, 'назначение', 'used_for', NULL, 'act:action,obj:activity', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:machine', 'power', 4, 'мощность', NULL, 'power', NULL, 'кВт', NULL, NULL, 'kb:94-brain-classes'),
  ('obj:machine', 'mass', 5, 'масса', NULL, 'mass', NULL, 'кг', NULL, NULL, 'kb:94-brain-classes'),
  ('obj:part', 'material', 1, 'материал детали', 'made_of', NULL, 'obj:material', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:part', 'whole', 2, 'входит в узел', 'part_of', NULL, 'obj:machine,obj:assembly,obj:mechanism,obj:thing', NULL, NULL, NULL, 'kb:94-brain-classes'),
  -- Пища (кулинария): состав — ингредиенты (мука и вода в хлебе).
  ('obj:food', 'ingredients', 1, 'ингредиенты', 'made_from', NULL, 'obj:food,obj:substance,obj:ingredient', NULL, NULL, NULL, 'kb:94-brain-classes'),
  -- Специалист (профессия): умения, орудия труда, место работы.
  ('obj:specialist', 'skills', 1, 'умения', 'can', NULL, 'act:action', NULL, NULL, NULL, 'kb:94-brain-classes'),
  ('obj:specialist', 'tools', 2, 'орудия труда', 'uses_tool', NULL, 'obj:tool,obj:thing,obj:device', NULL, 'использовать,работать', 'field_uses_tool', 'kb:94-brain-classes'),
  ('obj:specialist', 'workplace', 3, 'место работы', 'works_in', NULL, 'obj:place,obj:building,obj:organization', NULL, 'работать,трудиться', 'field_works_in', 'kb:94-brain-classes');

-- Начальные значения новых полей — образцы для учителя и проверки (остальное заполняет обучение).
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:wolf', 'eats', 'obj:rabbit', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:wolf', 'eats', 'obj:deer', NULL, 2, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:lynx', 'eats', 'obj:rabbit', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:lynx', 'eats', 'obj:bird', NULL, 2, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:fox', 'eats', 'obj:mouse', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:fox', 'eats', 'obj:rabbit', NULL, 2, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:bear', 'eats', 'obj:fish', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:bear', 'eats', 'obj:berry', NULL, 2, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:bear', 'eats', 'obj:honey', NULL, 3, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:moose', 'eats', 'obj:grass', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:moose', 'eats', 'obj:branch', NULL, 2, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:squirrel', 'eats', 'obj:nut', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:squirrel', 'eats', 'obj:seed', NULL, 2, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:cow', 'eats', 'obj:grass', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:cow', 'eats', 'obj:hay', NULL, 2, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:owl', 'eats', 'obj:mouse', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:frog', 'eats', 'obj:insect', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:baker', 'uses_tool', 'obj:baking_oven', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:tailor', 'uses_tool', 'obj:needle', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:tailor', 'uses_tool', 'obj:scissors', NULL, 2, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:tailor', 'uses_tool', 'obj:sewing_machine', NULL, 3, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:turner', 'uses_tool', 'obj:lathe', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:cook', 'uses_tool', 'obj:knife', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:farmer', 'uses_tool', 'obj:tractor', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:firefighter', 'uses_tool', 'obj:fire_extinguisher', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:doctor', 'works_in', 'obj:hospital', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:teacher', 'works_in', 'obj:school', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:welder', 'works_in', 'obj:factory', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb'),
  ('obj:cook', 'works_in', 'obj:kitchen', NULL, 1, 'kb', 'kb:94-brain-classes', 'kb');

-- Ответы о полях: «Волк питается зайцами и оленями.», «Портной работает иглой, ножницами и швейной машиной.»,
-- «Врач работает в больнице.»; значения нет — «Пока не знаю, чем питается рысь.»
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'field_eats', 1, 'c:theme', 'case=nom cap', 'req', 'Волк питается зайцами и оленями'),
  ('ru', 'field_eats', 2, 'x:питаться', 'gram=3s', 'req', NULL),
  ('ru', 'field_eats', 3, 'l:items', 'case=ins num=pl', 'req', NULL),
  ('ru', 'field_eats_unknown', 1, 'w:Пока', '', 'req', 'Пока не знаю, чем питается рысь'),
  ('ru', 'field_eats_unknown', 2, 'w:не', '', 'req', NULL),
  ('ru', 'field_eats_unknown', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'field_eats_unknown', 4, 'p:,', '', 'req', NULL),
  ('ru', 'field_eats_unknown', 5, 'w:чем', '', 'req', NULL),
  ('ru', 'field_eats_unknown', 6, 'x:питаться', 'gram=3s', 'req', NULL),
  ('ru', 'field_eats_unknown', 7, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'field_uses_tool', 1, 'c:theme', 'case=nom cap', 'req', 'Портной работает иглой и ножницами'),
  ('ru', 'field_uses_tool', 2, 'x:работать', 'gram=3s', 'req', NULL),
  ('ru', 'field_uses_tool', 3, 'l:items', 'case=ins', 'req', NULL),
  ('ru', 'field_uses_tool_unknown', 1, 'w:Пока', '', 'req', 'Пока не знаю, чем работает сварщик'),
  ('ru', 'field_uses_tool_unknown', 2, 'w:не', '', 'req', NULL),
  ('ru', 'field_uses_tool_unknown', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'field_uses_tool_unknown', 4, 'p:,', '', 'req', NULL),
  ('ru', 'field_uses_tool_unknown', 5, 'w:чем', '', 'req', NULL),
  ('ru', 'field_uses_tool_unknown', 6, 'x:работать', 'gram=3s', 'req', NULL),
  ('ru', 'field_uses_tool_unknown', 7, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'field_works_in', 1, 'c:theme', 'case=nom cap', 'req', 'Врач работает в больнице'),
  ('ru', 'field_works_in', 2, 'x:работать', 'gram=3s', 'req', NULL),
  ('ru', 'field_works_in', 3, 'w:в', '', 'req', NULL),
  ('ru', 'field_works_in', 4, 'l:items', 'case=loc', 'req', NULL),
  ('ru', 'field_made_from', 1, 'c:theme', 'case=nom cap', 'req', 'Человек состоит из воды, белков, жиров и минеральных веществ'),
  ('ru', 'field_made_from', 2, 'x:состоять', 'gram=3s', 'req', NULL),
  ('ru', 'field_made_from', 3, 'w:из', '', 'req', NULL),
  ('ru', 'field_made_from', 4, 'l:items', 'case=gen num=pl', 'req', NULL),
  ('ru', 'field_made_from_unknown', 1, 'w:Пока', '', 'req', 'Пока не знаю, из чего состоит заяц'),
  ('ru', 'field_made_from_unknown', 2, 'w:не', '', 'req', NULL),
  ('ru', 'field_made_from_unknown', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'field_made_from_unknown', 4, 'p:,', '', 'req', NULL),
  ('ru', 'field_made_from_unknown', 5, 'w:из', '', 'req', NULL),
  ('ru', 'field_made_from_unknown', 6, 'w:чего', '', 'req', NULL),
  ('ru', 'field_made_from_unknown', 7, 'x:состоять', 'gram=3s', 'req', NULL),
  ('ru', 'field_made_from_unknown', 8, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'field_works_in_na', 1, 'c:theme', 'case=nom cap', 'req', 'Сварщик работает на заводе'),
  ('ru', 'field_works_in_na', 2, 'x:работать', 'gram=3s', 'req', NULL),
  ('ru', 'field_works_in_na', 3, 'w:на', '', 'req', NULL),
  ('ru', 'field_works_in_na', 4, 'l:items', 'case=loc', 'req', NULL),
  ('ru', 'field_works_in_unknown', 1, 'w:Пока', '', 'req', 'Пока не знаю, где работает сварщик'),
  ('ru', 'field_works_in_unknown', 2, 'w:не', '', 'req', NULL),
  ('ru', 'field_works_in_unknown', 3, 'w:знаю', '', 'req', NULL),
  ('ru', 'field_works_in_unknown', 4, 'p:,', '', 'req', NULL),
  ('ru', 'field_works_in_unknown', 5, 'w:где', '', 'req', NULL),
  ('ru', 'field_works_in_unknown', 6, 'x:работать', 'gram=3s', 'req', NULL),
  ('ru', 'field_works_in_unknown', 7, 'c:theme', 'case=nom', 'req', NULL);

REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 5158, 'kind = field_eats', 'out:field_eats', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5168, 'kind = field_eats_unknown', 'out:field_eats_unknown', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5178, 'kind = field_uses_tool', 'out:field_uses_tool', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5188, 'kind = field_uses_tool_unknown', 'out:field_uses_tool_unknown', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5198, 'kind = field_works_in', 'out:field_works_in', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5208, 'kind = field_works_in_unknown', 'out:field_works_in_unknown', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5218, 'kind = field_works_in_na', 'out:field_works_in_na', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5228, 'kind = field_made_from', 'out:field_made_from', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5238, 'kind = field_made_from_unknown', 'out:field_made_from_unknown', NULL, NULL, 'human', NULL);

-- Речь (найдено экзаменом грамотности): беглая гласная, только множественное, местный падеж, предлог «на»,
-- вещественные слова. gram loc_* — местный падеж («в лесу»); prep_on — место с предлогом «на»; mass — не ставить во
-- множественное в перечне.
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('заяц', 'gen_sg', 'зайца', 'kb:94-brain-classes беглая гласная'), ('заяц', 'dat_sg', 'зайцу', 'kb:94-brain-classes'), ('заяц', 'acc_sg', 'зайца', 'kb:94-brain-classes'),
  ('заяц', 'ins_sg', 'зайцем', 'kb:94-brain-classes'), ('заяц', 'prep_sg', 'зайце', 'kb:94-brain-classes'), ('заяц', 'nom_pl', 'зайцы', 'kb:94-brain-classes'),
  ('заяц', 'gen_pl', 'зайцев', 'kb:94-brain-classes'), ('заяц', 'dat_pl', 'зайцам', 'kb:94-brain-classes'), ('заяц', 'acc_pl', 'зайцев', 'kb:94-brain-classes'),
  ('заяц', 'ins_pl', 'зайцами', 'kb:94-brain-classes'), ('заяц', 'prep_pl', 'зайцах', 'kb:94-brain-classes'),
  ('ножницы', 'gen_sg', 'ножниц', 'kb:94-brain-classes только множественное'), ('ножницы', 'dat_sg', 'ножницам', 'kb:94-brain-classes'),
  ('ножницы', 'acc_sg', 'ножницы', 'kb:94-brain-classes'), ('ножницы', 'ins_sg', 'ножницами', 'kb:94-brain-classes'), ('ножницы', 'prep_sg', 'ножницах', 'kb:94-brain-classes'),
  ('ножницы', 'ins_pl', 'ножницами', 'kb:94-brain-classes'),
  ('мёд', 'ins_sg', 'мёдом', 'kb:94-brain-classes'), ('мёд', 'gen_sg', 'мёда', 'kb:94-brain-classes'),
  ('мёд', 'mass', '1', 'kb:94-brain-classes вещественное'), ('трава', 'mass', '1', 'kb:94-brain-classes'), ('сено', 'mass', '1', 'kb:94-brain-classes'),
  ('мясо', 'mass', '1', 'kb:94-brain-classes'), ('вода', 'mass', '1', 'kb:94-brain-classes'), ('мука', 'mass', '1', 'kb:94-brain-classes'), ('соль', 'mass', '1', 'kb:94-brain-classes'), ('сахар', 'mass', '1', 'kb:94-brain-classes'), ('масло', 'mass', '1', 'kb:94-brain-classes'), ('крупа', 'mass', '1', 'kb:94-brain-classes'), ('тесто', 'mass', '1', 'kb:94-brain-classes'), ('молоко', 'mass', '1', 'kb:94-brain-classes'), ('зерно', 'mass', '1', 'kb:94-brain-classes'), ('планктон', 'mass', '1', 'kb:94-brain-classes'),
  ('лес', 'loc_sg', 'лесу', 'kb:94-brain-classes местный падеж'), ('сад', 'loc_sg', 'саду', 'kb:94-brain-classes'), ('берег', 'loc_sg', 'берегу', 'kb:94-brain-classes'),
  ('луг', 'loc_sg', 'лугу', 'kb:94-brain-classes'), ('пруд', 'loc_sg', 'пруду', 'kb:94-brain-classes'), ('снег', 'loc_sg', 'снегу', 'kb:94-brain-classes'),
  ('лёд', 'loc_sg', 'льду', 'kb:94-brain-classes'), ('мост', 'loc_sg', 'мосту', 'kb:94-brain-classes'), ('порт', 'loc_sg', 'порту', 'kb:94-brain-classes'),
  ('угол', 'loc_sg', 'углу', 'kb:94-brain-classes'), ('шкаф', 'loc_sg', 'шкафу', 'kb:94-brain-classes'), ('пол', 'loc_sg', 'полу', 'kb:94-brain-classes'),
  ('бор', 'loc_sg', 'бору', 'kb:94-brain-classes'), ('край', 'loc_sg', 'краю', 'kb:94-brain-classes'), ('год', 'loc_sg', 'году', 'kb:94-brain-classes'),
  ('завод', 'prep_on', 'на', 'kb:94-brain-classes место с «на»'), ('фабрика', 'prep_on', 'на', 'kb:94-brain-classes'), ('кухня', 'prep_on', 'на', 'kb:94-brain-classes'),
  ('ферма', 'prep_on', 'на', 'kb:94-brain-classes'), ('почта', 'prep_on', 'на', 'kb:94-brain-classes'), ('станция', 'prep_on', 'на', 'kb:94-brain-classes'),
  ('вокзал', 'prep_on', 'на', 'kb:94-brain-classes'), ('стройка', 'prep_on', 'на', 'kb:94-brain-classes'), ('улица', 'prep_on', 'на', 'kb:94-brain-classes'),
  ('площадь', 'prep_on', 'на', 'kb:94-brain-classes'), ('корабль', 'prep_on', 'на', 'kb:94-brain-classes'), ('поле', 'prep_on', 'на', 'kb:94-brain-classes'),
  ('рынок', 'prep_on', 'на', 'kb:94-brain-classes'), ('склад', 'prep_on', 'на', 'kb:94-brain-classes'), ('шахта', 'prep_on', 'на', 'kb:94-brain-classes');
