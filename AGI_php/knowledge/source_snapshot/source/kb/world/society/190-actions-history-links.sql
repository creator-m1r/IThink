-- Действия человека, задача 4: история действий и назначение вещей. Шаги истории продолжают историю области
-- dom:society (n = 36…51): первые каменные орудия, огонь и приготовление пищи, шитьё, наскальные рисунки,
-- земледелие, ткачество, письменность, гончарный круг, измерение, книгопечатание, телескоп, механический
-- ткацкий станок, швейная машина, электрический свет, самолёт и первый электронный компьютер.
-- В колонке year оставлено пусто, потому что история области уже доходит до 2025 года и более ранние даты
-- нарушили бы порядок; дата названа в when_ru и в самом предложении. Связи used_for показывают назначение
-- вещей: швейная машина — шить, ножницы — резать, микроскоп — исследовать, холодильник — хранить, сеялка —
-- сеять. Уже записанные в других файлах связи (игла — шить, линейка — измерять, молоток — ковать, ткацкий
-- станок — плести) заново не создаются, чтобы не менять ответы и не переписывать владельца строки.
-- Метка строк — source = 'world:society/190'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Новых понятий нет: все действия и вещи уже заведены в Rita/kb/82, 86, 89 и world:society/160–170,
-- world:technology, world:everyday, world:culture. Сведения: учебник истории древнего мира, 5 класс;
-- Большая российская энциклопедия (статьи «Первобытное искусство», «Земледелие», «Письменность»,
-- «Гутенберг», «Галилей»); Encyclopaedia Britannica (статьи «Stone tool», «Control of fire»,
-- «Needle», «Weaving», «Pottery», «Measurement», «Jacquard loom», «Isaac Singer», «Incandescent lamp»,
-- «Wright brothers», «ENIAC»). Нейтрально, без оценок и политики (Rita/docs/23-SAFETY.md).

DELETE FROM rita_relation WHERE source = 'world:society/190';
DELETE FROM rita_history WHERE source = 'world:society/190';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:scissors', 'used_for', 'act:cut', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:sewing_machine', 'used_for', 'act:sew', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:hammer', 'used_for', 'act:repair', NULL, 3, 'kb', 'world:society/190', 'kb'),
  ('obj:screwdriver', 'used_for', 'act:repair', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:knife', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:pot', 'used_for', 'act:boil', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:pan', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:stove', 'used_for', 'act:cook_food', NULL, 3, 'kb', 'world:society/190', 'kb'),
  ('obj:microwave_oven', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:electric_kettle', 'used_for', 'act:boil', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:fridge', 'used_for', 'act:store', NULL, 1, 'kb', 'world:society/190', 'kb'),
  ('obj:washer', 'used_for', 'act:wash', NULL, 1, 'kb', 'world:society/190', 'kb'),
  ('obj:vacuum_cleaner', 'used_for', 'act:clean', NULL, 1, 'kb', 'world:society/190', 'kb'),
  ('obj:telescope', 'used_for', 'act:research', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:microscope', 'used_for', 'act:research', NULL, 3, 'kb', 'world:society/190', 'kb'),
  ('obj:microphone', 'used_for', 'act:sing', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:pigment', 'used_for', 'act:draw', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:watercolor', 'used_for', 'act:draw', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:gouache', 'used_for', 'act:draw', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:easel', 'used_for', 'act:draw', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:canvas', 'used_for', 'act:draw', NULL, 1, 'kb', 'world:society/190', 'kb'),
  ('obj:palette', 'used_for', 'act:draw', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:yarn', 'used_for', 'act:weave', NULL, 1, 'kb', 'world:society/190', 'kb'),
  ('obj:fabric', 'used_for', 'act:sew', NULL, 1, 'kb', 'world:society/190', 'kb'),
  ('obj:seeder', 'used_for', 'act:sow', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:combine', 'used_for', 'act:collect', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:greenhouse', 'used_for', 'act:raise', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:irrigation', 'used_for', 'act:raise', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:watering', 'used_for', 'act:raise', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:elevator', 'used_for', 'act:store', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:cowshed', 'used_for', 'act:raise', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:field', 'used_for', 'act:sow', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:arable_land', 'used_for', 'act:sow', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:food_storage', 'used_for', 'act:store', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:freezing', 'used_for', 'act:store', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:canning', 'used_for', 'act:store', NULL, 2, 'kb', 'world:society/190', 'kb'),
  ('obj:recipe', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:society/190', 'kb');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society', 36, NULL, 'около 2,6 миллиона лет назад', 'Около 2,6 миллиона лет назад в Африке начали изготовлять каменные орудия — рубила и отщепы, которыми резали и скоблили.', 'act:make_things', 'world:society/190 — учебник истории древнего мира, 5 класс; Encyclopaedia Britannica, статья «Stone tool»'),
  ('dom:society', 37, NULL, 'около 1 миллиона лет назад', 'Около 1 миллиона лет назад люди стали готовить пищу на огне, и приготовленная еда усваивалась легче.', 'act:cook_food', 'world:society/190 — Encyclopaedia Britannica, статья «Control of fire»'),
  ('dom:society', 38, NULL, 'около 40 тысяч лет назад', 'Около 40 тысяч лет назад появились костяные иглы, которыми сшивали шкуры в одежду.', 'act:sew', 'world:society/190 — Encyclopaedia Britannica, статья «Needle»'),
  ('dom:society', 39, NULL, 'около 40 тысяч лет назад', 'Около 40 тысяч лет назад люди начали рисовать на стенах пещер изображения животных и сцен охоты.', 'act:draw', 'world:society/190 — Большая российская энциклопедия, статья «Первобытное искусство»'),
  ('dom:society', 40, NULL, 'около 10 тысяч лет до н. э.', 'Около 10 тысяч лет до н. э. люди начали сеять злаки и собирать урожай, и земледелие стало основой оседлой жизни.', 'act:sow', 'world:society/190 — Большая российская энциклопедия, статья «Земледелие»'),
  ('dom:society', 41, NULL, 'около 4000 года до н. э.', 'Около 4000 года до н. э. в Древнем Египте появились простейшие ткацкие станки, на которых плели ткани из нитей.', 'act:weave', 'world:society/190 — Encyclopaedia Britannica, статья «Weaving»'),
  ('dom:society', 42, NULL, 'около 3500 года до н. э.', 'Около 3500 года до н. э. в Месопотамии появилась письменность, и люди стали записывать сведения знаками на глине.', 'act:write', 'world:society/190 — Большая российская энциклопедия, статья «Письменность»'),
  ('dom:society', 43, NULL, 'около 3000 года до н. э.', 'Около 3000 года до н. э. на Ближнем Востоке появился гончарный круг, который ускорил изготовление глиняной посуды.', 'act:make_things', 'world:society/190 — Encyclopaedia Britannica, статья «Pottery»'),
  ('dom:society', 44, NULL, 'около 3000 года до н. э.', 'Около 3000 года до н. э. в Древнем Египте появились единицы длины, которыми стали измерять землю и постройки.', 'act:measure', 'world:society/190 — Encyclopaedia Britannica, статья «Measurement»'),
  ('dom:society', 45, NULL, '1440', 'В 1440 году Иоганн Гутенберг начал применять наборный шрифт и печатный станок для изготовления книг.', 'act:write', 'world:society/190 — Большая российская энциклопедия, статья «Гутенберг»'),
  ('dom:society', 46, NULL, '1609', 'В 1609 году Галилео Галилей начал наблюдать небо в телескоп и исследовать движение небесных тел.', 'act:research', 'world:society/190 — Большая российская энциклопедия, статья «Галилей»'),
  ('dom:society', 47, NULL, '1804', 'В 1804 году Жозеф Мари Жаккар построил ткацкий станок, в котором узор ткани задавался перфорированными картами.', 'act:weave', 'world:society/190 — Encyclopaedia Britannica, статья «Jacquard loom»'),
  ('dom:society', 48, NULL, '1851', 'В 1851 году Исаак Зингер усовершенствовал швейную машину и наладил её массовый выпуск.', 'act:sew', 'world:society/190 — Encyclopaedia Britannica, статья «Isaac Singer»'),
  ('dom:society', 49, NULL, '1879', 'В 1879 году Томас Эдисон показал лампу накаливания, которая светила от электрического тока.', 'act:light', 'world:society/190 — Encyclopaedia Britannica, статья «Incandescent lamp»'),
  ('dom:society', 50, NULL, '1903', 'В 1903 году братья Райт совершили первый управляемый полёт на самолёте с двигателем.', 'act:fly', 'world:society/190 — Encyclopaedia Britannica, статья «Wright brothers»'),
  ('dom:society', 51, NULL, '1946', 'В 1946 году заработал электронный компьютер ENIAC, который выполнял вычисления с большой скоростью.', 'act:count', 'world:society/190 — Encyclopaedia Britannica, статья «ENIAC»');
