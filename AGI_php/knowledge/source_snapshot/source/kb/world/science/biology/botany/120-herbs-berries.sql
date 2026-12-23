-- Ботаника: травы, цветы и ягоды умеренного пояса — части растений и факты о них. Понятия ромашки, василька,
-- колокольчика, подорожника, крапивы, тюльпана, розы, кактуса, земляники, малины, черники, клюквы, шиповника,
-- смородины, ивы, осины, липы, дуба и папоротника уже созданы в других файлах ветви; здесь они не повторяются.
-- Файл дополняет их недостающими частями (лист, стебель, корень, цветок, плод, семя) и связями со средой и
-- человеком, а для ромашки добавляет и суть растения-цветка. Метка строк — source = 'world:botany/120'.
-- Источники: Большая российская энциклопедия, статьи «Ромашка», «Малина», «Шиповник», «Клён», «Липа», «Осина»,
-- «Ива», «Дуб», «Папоротники», «Земляника», «Черника», «Клюква», «Смородина»; учебник биологии для 5–6 класса,
-- разделы о строении цветковых растений и о ягодных растениях.

DELETE FROM rita_relation WHERE source = 'world:botany/120';
DELETE FROM rita_essence WHERE source = 'world:botany/120';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:daisy', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:botany/120', 'kb'),
  ('obj:daisy', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:botany/120', 'kb'),
  ('obj:daisy', 'has_part', 'obj:root', NULL, 3, 'kb', 'world:botany/120', 'kb'),
  ('obj:daisy', 'has_part', 'obj:flower', NULL, 4, 'kb', 'world:botany/120', 'kb'),
  ('obj:daisy', 'has_part', 'obj:seed', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:cornflower', 'has_part', 'obj:seed', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:bellflower', 'has_part', 'obj:seed', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:dandelion', 'has_part', 'obj:fruit', NULL, 6, 'kb', 'world:botany/120', 'kb'),
  ('obj:plantain', 'has_part', 'obj:seed', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:nettle', 'has_part', 'obj:seed', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:tulip', 'has_part', 'obj:fruit', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:tulip', 'has_part', 'obj:seed', NULL, 6, 'kb', 'world:botany/120', 'kb'),
  ('obj:rose', 'has_part', 'obj:fruit', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:cactus', 'has_part', 'obj:seed', NULL, 4, 'kb', 'world:botany/120', 'kb'),
  ('obj:bamboo', 'has_part', 'obj:flower', NULL, 4, 'kb', 'world:botany/120', 'kb'),
  ('obj:bamboo', 'has_part', 'obj:seed', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:strawberry', 'has_part', 'obj:stem', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:raspberry', 'has_part', 'obj:flower', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:bilberry', 'has_part', 'obj:flower', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:cranberry', 'has_part', 'obj:stem', NULL, 4, 'kb', 'world:botany/120', 'kb'),
  ('obj:cranberry', 'has_part', 'obj:flower', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:currant', 'has_part', 'obj:flower', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:rosehip', 'has_part', 'obj:flower', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:willow', 'has_part', 'obj:flower', NULL, 4, 'kb', 'world:botany/120', 'kb'),
  ('obj:willow', 'has_part', 'obj:fruit', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:willow', 'has_part', 'obj:seed', NULL, 6, 'kb', 'world:botany/120', 'kb'),
  ('obj:aspen', 'has_part', 'obj:flower', NULL, 4, 'kb', 'world:botany/120', 'kb'),
  ('obj:aspen', 'has_part', 'obj:fruit', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:aspen', 'has_part', 'obj:seed', NULL, 6, 'kb', 'world:botany/120', 'kb'),
  ('obj:linden', 'has_part', 'obj:fruit', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:linden', 'has_part', 'obj:seed', NULL, 6, 'kb', 'world:botany/120', 'kb'),
  ('obj:oak', 'has_part', 'obj:flower', NULL, 5, 'kb', 'world:botany/120', 'kb'),
  ('obj:oak', 'has_part', 'obj:seed', NULL, 6, 'kb', 'world:botany/120', 'kb'),
  ('obj:fern', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:botany/120', 'kb'),
  ('obj:fern', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:botany/120', 'kb'),
  ('obj:fern', 'has_part', 'obj:root', NULL, 3, 'kb', 'world:botany/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:daisy', 2, 'fact', 'fact', '', 'Ромашка цветёт летом и в начале осени и растёт на лугах, полях и вдоль дорог.', 'world:botany/120 — Большая российская энциклопедия, статья «Ромашка»'),
  ('obj:daisy', 3, 'fact', 'fact', '', 'Цветки ромашки заваривают как чай, а её пыльца привлекает пчёл и других насекомых.', 'world:botany/120 — учебник биологии, раздел о цветковых растениях'),
  ('obj:maple', 3, 'fact', 'fact', '', 'Из сока сахарного клёна получают кленовый сироп.', 'world:botany/120 — Большая российская энциклопедия, статья «Клён»'),
  ('obj:linden', 3, 'fact', 'fact', '', 'Цветки липы заваривают как чай, а липовый мёд ценится за аромат.', 'world:botany/120 — Большая российская энциклопедия, статья «Липа»'),
  ('obj:aspen', 3, 'fact', 'fact', '', 'Древесина осины легко обрабатывается и используется для отделки и мелких изделий.', 'world:botany/120 — Большая российская энциклопедия, статья «Осина»'),
  ('obj:raspberry', 3, 'fact', 'fact', '', 'Малина цветёт в начале лета, а ягоды созревают в июле и августе.', 'world:botany/120 — Большая российская энциклопедия, статья «Малина»'),
  ('obj:strawberry', 3, 'fact', 'fact', '', 'Земляника цветёт весной, а ягоды созревают в начале лета.', 'world:botany/120 — учебник биологии, раздел о ягодных растениях'),
  ('obj:fern', 3, 'fact', 'fact', '', 'У папоротников есть листья, стебель и корни, но нет цветков и семян.', 'world:botany/120 — Большая российская энциклопедия, статья «Папоротники»'),
  ('obj:moss', 3, 'fact', 'fact', '', 'Мхи растут во влажных местах и впитывают воду всей поверхностью.', 'world:botany/120 — Большая российская энциклопедия, статья «Мхи»'),
  ('obj:willow', 3, 'fact', 'fact', '', 'Ива часто растёт у воды, а её мелкие цветки собраны в серёжки.', 'world:botany/120 — Большая российская энциклопедия, статья «Ива»'),
  ('obj:rosehip', 3, 'fact', 'fact', '', 'Шиповник растёт на опушках, в лесах и в садах.', 'world:botany/120 — Большая российская энциклопедия, статья «Шиповник»'),
  ('obj:currant', 3, 'fact', 'fact', '', 'Смородина цветёт весной, а ягоды созревают в середине лета.', 'world:botany/120 — Большая российская энциклопедия, статья «Смородина»'),
  ('obj:bilberry', 3, 'fact', 'fact', '', 'Черника цветёт в конце весны, а ягоды созревают в июле.', 'world:botany/120 — Большая российская энциклопедия, статья «Черника»'),
  ('obj:cranberry', 4, 'fact', 'fact', '', 'Клюква цветёт в начале лета, а ягоды созревают осенью.', 'world:botany/120 — Большая российская энциклопедия, статья «Клюква»');
