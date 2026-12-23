-- Химия: материалы — пластмасса, стекло, руда, сплав, бронза (source = 'world:chemistry/50'); параметры веществ —
-- плотность, температуры плавления и кипения точной дробью. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:chemistry/50';
DELETE FROM rita_relation WHERE source = 'world:chemistry/50';
DELETE FROM rita_essence WHERE source = 'world:chemistry/50';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/50';
DELETE FROM rita_measure WHERE source LIKE 'world:chemistry/50%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:plastic', 'object', 'пластмасса', '', '', 'f', 'kb', 'world:chemistry/50', 'kb', NULL),
  ('obj:glass', 'object', 'стекло', '', '', 'n', 'kb', 'world:chemistry/50', 'kb', NULL),
  ('obj:ore', 'object', 'руда', '', '', 'f', 'kb', 'world:chemistry/50', 'kb', NULL),
  ('obj:alloy', 'object', 'сплав', '', '', 'm', 'kb', 'world:chemistry/50', 'kb', NULL),
  ('obj:bronze', 'object', 'бронза', '', '', 'f', 'kb', 'world:chemistry/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:plastic', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:chemistry/50', 'kb'),
  ('obj:glass', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:chemistry/50', 'kb'),
  ('obj:ore', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/50', 'kb'),
  ('obj:alloy', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:chemistry/50', 'kb'),
  ('obj:bronze', 'is_a', 'obj:alloy', NULL, 1, 'kb', 'world:chemistry/50', 'kb'),
  ('obj:alloy', 'has_part', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/50', 'kb'),
  ('obj:bronze', 'made_from', 'obj:copper', NULL, 1, 'kb', 'world:chemistry/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:plastic', 1, 'essential', 'is_a', 'obj:material', 'пластмасса — материал на основе полимера, способный при формовании принимать заданную форму и сохранять её при эксплуатации', 'world:chemistry/50'),
  ('obj:plastic', 2, 'fact', 'fact', '', 'Пластмассы делят на термопластичные, размягчающиеся при нагревании, и термореактивные, которые после затвердевания уже не размягчаются.', 'world:chemistry/50'),
  ('obj:glass', 1, 'essential', 'is_a', 'obj:material', 'стекло — аморфный материал, который получают при охлаждении расплава без кристаллизации', 'world:chemistry/50'),
  ('obj:glass', 2, 'fact', 'fact', '', 'Оконное стекло пропускает видимый свет, но задерживает большую часть ультрафиолетового излучения.', 'world:chemistry/50'),
  ('obj:ore', 1, 'essential', 'is_a', 'obj:substance', 'руда — природное минеральное образование, в котором металл или другое полезное вещество содержится в количестве, выгодном для добычи', 'world:chemistry/50'),
  ('obj:ore', 2, 'fact', 'fact', '', 'Из железной руды получают железо, а из медной руды — медь.', 'world:chemistry/50'),
  ('obj:alloy', 1, 'essential', 'is_a', 'obj:material', 'сплав — металлический материал из двух или более элементов, хотя бы один из которых металл', 'world:chemistry/50'),
  ('obj:alloy', 2, 'fact', 'fact', '', 'Сталь — сплав железа с углеродом, а латунь — сплав меди с цинком.', 'world:chemistry/50'),
  ('obj:bronze', 1, 'essential', 'is_a', 'obj:alloy', 'бронза — сплав на основе меди, в котором основным легирующим элементом не являются цинк или никель', 'world:chemistry/50'),
  ('obj:bronze', 2, 'fact', 'fact', '', 'Оловянная бронза содержит медь и олово; существуют также безоловянные бронзы.', 'world:chemistry/50');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:plastic', 'world:chemistry/50'),
  ('dom:science.chemistry', 'obj:glass', 'world:chemistry/50'),
  ('dom:science.chemistry', 'obj:ore', 'world:chemistry/50'),
  ('dom:science.chemistry', 'obj:alloy', 'world:chemistry/50'),
  ('dom:science.chemistry', 'obj:bronze', 'world:chemistry/50');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water', 'density', 'плотность', 1000, 1, 'кг/м³', 'округлено; чистая вода при 4 °C и нормальном давлении', 'kb', 'world:chemistry/50 — А. В. Перышкин, «Физика. 8 класс», таблица плотностей'),
  ('obj:ice', 'density', 'плотность', 917, 1, 'кг/м³', 'округлено; лёд при 0 °C и нормальном давлении', 'kb', 'world:chemistry/50 — CRC Handbook of Chemistry and Physics, Physical Constants of Ice'),
  ('obj:ice', 'melting_point', 'температура плавления', 0, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/50 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:iron', 'density', 'плотность', 7870, 1, 'кг/м³', 'округлено; при 20 °C', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Iron'),
  ('obj:iron', 'melting_point', 'температура плавления', 1538, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Iron'),
  ('obj:iron', 'boiling_point', 'температура кипения', 2861, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Iron'),
  ('obj:copper', 'density', 'плотность', 8960, 1, 'кг/м³', 'округлено; при 20 °C', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Copper'),
  ('obj:copper', 'melting_point', 'температура плавления', 1085, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Copper'),
  ('obj:copper', 'boiling_point', 'температура кипения', 2562, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Copper'),
  ('obj:aluminium', 'density', 'плотность', 2700, 1, 'кг/м³', 'округлено; при 20 °C', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Aluminium'),
  ('obj:aluminium', 'melting_point', 'температура плавления', 660, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Aluminium'),
  ('obj:aluminium', 'boiling_point', 'температура кипения', 2519, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Aluminium'),
  ('obj:gold', 'density', 'плотность', 19300, 1, 'кг/м³', 'округлено; при 20 °C', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Gold'),
  ('obj:gold', 'melting_point', 'температура плавления', 1064, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Gold'),
  ('obj:gold', 'boiling_point', 'температура кипения', 2856, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/50 — Royal Society of Chemistry, Periodic Table, Gold'),
  ('obj:glass', 'density', 'плотность', 2500, 1, 'кг/м³', 'типичное округлённое значение для оконного стекла при 20 °C', 'kb', 'world:chemistry/50 — Большая российская энциклопедия, статья «Стекло»');
