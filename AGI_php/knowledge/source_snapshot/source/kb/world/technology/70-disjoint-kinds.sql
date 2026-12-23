-- Техника: связи несовместимости (disjoint) между бесспорными родами неживого и изделиями.
-- Состояния вещества, металл и неметалл, природный и искусственный материал, возобновляемый и
-- невозобновляемый ресурс уже разведены в 60-materials-resources.sql; здесь — другие роды одного уровня:
-- инструмент, продукт питания, транспортное средство, здание, мебель, одежда, небесные тела, явления
-- погоды и природы, водоёмы и формы рельефа, виды материалов. Связь нужна, чтобы Рита отличала новое
-- знание от противоречия: «пила — это еда» спорит с картиной мира, а «пила — это инструмент» — нет.
-- Намеренно не разведены: пища и напиток (напиток — тоже продукт питания; отдельно разведены
-- инструмент и напиток), ураган и смерч (ураган различают по силе ветра, смерч — по строению
-- вихря: классификации по разным признакам не делают роды несовместимыми).
-- Метка строк — source = 'world:technology/70'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Инструмент», «Пища», «Транспортное
-- средство», «Здание», «Мебель», «Одежда», «Небесное тело», «Комета», «Астероид», «Метеорит», «Река»,
-- «Озеро», «Море», «Океан», «Гора», «Равнина», «Ледник», «Дождь», «Снег», «Ветер», «Землетрясение»,
-- «Туман», «Засуха», «Наводнение», «Ураган», «Смерч», «Прилив», «Цунами», «Молния», «Гром», «Пожар»,
-- «Облако», «Гроза», «Древесина», «Металлы», «Пластмассы», «Стекло», «Керамика», «Бетон», «Резина», «Бумага»;
-- учебники природоведения и физики, разделы о телах, веществах и явлениях природы.

DELETE FROM rita_relation WHERE source = 'world:technology/70';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:tool', 'disjoint', 'obj:food', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:tool', 'disjoint', 'obj:drink', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:tool', 'disjoint', 'obj:vehicle', NULL, 3, 'kb', 'world:technology/70', 'kb'),
  ('obj:tool', 'disjoint', 'obj:building', NULL, 4, 'kb', 'world:technology/70', 'kb'),
  ('obj:tool', 'disjoint', 'obj:clothing', NULL, 5, 'kb', 'world:technology/70', 'kb'),
  ('obj:vehicle', 'disjoint', 'obj:building', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:vehicle', 'disjoint', 'obj:food', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:building', 'disjoint', 'obj:food', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:building', 'disjoint', 'obj:furniture', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:furniture', 'disjoint', 'obj:food', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:clothing', 'disjoint', 'obj:food', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:living', 'disjoint', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:rain', 'disjoint', 'obj:snow', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:rain', 'disjoint', 'obj:wind', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:rain', 'disjoint', 'obj:earthquake', NULL, 3, 'kb', 'world:technology/70', 'kb'),
  ('obj:snow', 'disjoint', 'obj:wind', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:snow', 'disjoint', 'obj:earthquake', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:wind', 'disjoint', 'obj:earthquake', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:rainbow', 'disjoint', 'obj:earthquake', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:fog', 'disjoint', 'obj:snow', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:fog', 'disjoint', 'obj:earthquake', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:drought', 'disjoint', 'obj:flood', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:hurricane', 'disjoint', 'obj:earthquake', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:tide', 'disjoint', 'obj:tsunami', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:lightning', 'disjoint', 'obj:rainbow', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:thunder', 'disjoint', 'obj:rainbow', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:fire', 'disjoint', 'obj:flood', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:cloud', 'disjoint', 'obj:earthquake', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:storm', 'disjoint', 'obj:earthquake', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:tornado', 'disjoint', 'obj:earthquake', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:star', 'disjoint', 'obj:planet', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:star', 'disjoint', 'obj:satellite', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:star', 'disjoint', 'obj:comet', NULL, 3, 'kb', 'world:technology/70', 'kb'),
  ('obj:planet', 'disjoint', 'obj:satellite', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:planet', 'disjoint', 'obj:comet', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:planet', 'disjoint', 'obj:asteroid', NULL, 3, 'kb', 'world:technology/70', 'kb'),
  ('obj:planet', 'disjoint', 'obj:meteorite', NULL, 4, 'kb', 'world:technology/70', 'kb'),
  ('obj:comet', 'disjoint', 'obj:asteroid', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:comet', 'disjoint', 'obj:meteorite', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:asteroid', 'disjoint', 'obj:meteorite', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:dwarf_planet', 'disjoint', 'obj:planet', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:dwarf_planet', 'disjoint', 'obj:star', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:dwarf_planet', 'disjoint', 'obj:satellite', NULL, 3, 'kb', 'world:technology/70', 'kb'),
  ('obj:river', 'disjoint', 'obj:lake', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:river', 'disjoint', 'obj:sea', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:river', 'disjoint', 'obj:ocean', NULL, 3, 'kb', 'world:technology/70', 'kb'),
  ('obj:river', 'disjoint', 'obj:glacier', NULL, 4, 'kb', 'world:technology/70', 'kb'),
  ('obj:river', 'disjoint', 'obj:mountain', NULL, 5, 'kb', 'world:technology/70', 'kb'),
  ('obj:lake', 'disjoint', 'obj:ocean', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:mountain', 'disjoint', 'obj:plain', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:mountain', 'disjoint', 'obj:glacier', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:plain', 'disjoint', 'obj:glacier', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:wood', 'disjoint', 'obj:metal', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:wood', 'disjoint', 'obj:plastic', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:wood', 'disjoint', 'obj:glass', NULL, 3, 'kb', 'world:technology/70', 'kb'),
  ('obj:wood', 'disjoint', 'obj:ceramic', NULL, 4, 'kb', 'world:technology/70', 'kb'),
  ('obj:wood', 'disjoint', 'obj:concrete', NULL, 5, 'kb', 'world:technology/70', 'kb'),
  ('obj:metal', 'disjoint', 'obj:plastic', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:metal', 'disjoint', 'obj:rubber', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:plastic', 'disjoint', 'obj:glass', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:plastic', 'disjoint', 'obj:ceramic', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:glass', 'disjoint', 'obj:concrete', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:ceramic', 'disjoint', 'obj:concrete', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:paper', 'disjoint', 'obj:metal', NULL, 1, 'kb', 'world:technology/70', 'kb'),
  ('obj:paper', 'disjoint', 'obj:plastic', NULL, 2, 'kb', 'world:technology/70', 'kb'),
  ('obj:paper', 'disjoint', 'obj:glass', NULL, 3, 'kb', 'world:technology/70', 'kb');
