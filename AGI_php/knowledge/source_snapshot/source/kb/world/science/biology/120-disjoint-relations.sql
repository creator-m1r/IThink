-- Биология: несовместимые роды живого — связи disjoint между группами одного уровня. Понятия-группы уже созданы
-- в файлах 10, 110 и в ветвях ботаники и зоологии; здесь добавлены только недостающие группы «ракообразное животное»
-- и «моллюск», связи краба и головоногих с их группами, пары животных, не пересекающиеся между собой, и пары групп
-- растений (хвойные, цветковые, папоротники, мхи, водоросли). По связи disjoint Рита отличает новое знание от
-- противоречия («кошка — рыба» — нет).
-- Метка строк — source = 'world:biology/120'.
-- Источники: Большая российская энциклопедия, статьи «Ракообразные», «Моллюски», «Паукообразные», «Теплокровные
-- животные», «Холоднокровные животные», «Хвойные растения», «Цветковые растения», «Папоротники», «Мхи»,
-- «Водоросли», «Лиственные леса»; учебник биологии, 6–7 класс, разделы о царствах живой природы и группах
-- животных и растений.

DELETE FROM rita_concept WHERE source = 'world:biology/120';
DELETE FROM rita_relation WHERE source = 'world:biology/120';
DELETE FROM rita_essence WHERE source = 'world:biology/120';
DELETE FROM rita_domain_member WHERE source = 'world:biology/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:crustacean', 'object', 'животное', 'ракообразный', '', 'n', 'kb', 'world:biology/120', 'kb', NULL),
  ('obj:mollusk', 'object', 'моллюск', '', '', 'm', 'kb', 'world:biology/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:crustacean', 'is_a', 'obj:invertebrate', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:mollusk', 'is_a', 'obj:invertebrate', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:crab', 'is_a', 'obj:crustacean', NULL, 3, 'kb', 'world:biology/120', 'kb'),
  ('obj:octopus', 'is_a', 'obj:mollusk', NULL, 4, 'kb', 'world:biology/120', 'kb'),
  ('obj:squid', 'is_a', 'obj:mollusk', NULL, 4, 'kb', 'world:biology/120', 'kb'),
  ('obj:mammal', 'disjoint', 'obj:spider', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:mammal', 'disjoint', 'obj:crustacean', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:mammal', 'disjoint', 'obj:mollusk', NULL, 3, 'kb', 'world:biology/120', 'kb'),
  ('obj:bird', 'disjoint', 'obj:amphibian', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:bird', 'disjoint', 'obj:spider', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:bird', 'disjoint', 'obj:crustacean', NULL, 3, 'kb', 'world:biology/120', 'kb'),
  ('obj:bird', 'disjoint', 'obj:mollusk', NULL, 4, 'kb', 'world:biology/120', 'kb'),
  ('obj:fish', 'disjoint', 'obj:amphibian', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:fish', 'disjoint', 'obj:spider', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:fish', 'disjoint', 'obj:crustacean', NULL, 3, 'kb', 'world:biology/120', 'kb'),
  ('obj:fish', 'disjoint', 'obj:mollusk', NULL, 4, 'kb', 'world:biology/120', 'kb'),
  ('obj:reptile', 'disjoint', 'obj:amphibian', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:reptile', 'disjoint', 'obj:spider', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:reptile', 'disjoint', 'obj:crustacean', NULL, 3, 'kb', 'world:biology/120', 'kb'),
  ('obj:reptile', 'disjoint', 'obj:mollusk', NULL, 4, 'kb', 'world:biology/120', 'kb'),
  ('obj:amphibian', 'disjoint', 'obj:insect', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:amphibian', 'disjoint', 'obj:spider', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:amphibian', 'disjoint', 'obj:crustacean', NULL, 3, 'kb', 'world:biology/120', 'kb'),
  ('obj:amphibian', 'disjoint', 'obj:mollusk', NULL, 4, 'kb', 'world:biology/120', 'kb'),
  ('obj:insect', 'disjoint', 'obj:spider', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:insect', 'disjoint', 'obj:crustacean', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:insect', 'disjoint', 'obj:mollusk', NULL, 3, 'kb', 'world:biology/120', 'kb'),
  ('obj:spider', 'disjoint', 'obj:crustacean', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:spider', 'disjoint', 'obj:mollusk', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:crustacean', 'disjoint', 'obj:mollusk', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:plant', 'disjoint', 'obj:fungus', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:plant', 'disjoint', 'obj:bacteria', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:animal', 'disjoint', 'obj:fungus', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:animal', 'disjoint', 'obj:bacteria', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:fungus', 'disjoint', 'obj:bacteria', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:vertebrate', 'disjoint', 'obj:invertebrate', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:conifer', 'disjoint', 'obj:deciduous_tree', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:conifer', 'disjoint', 'obj:flowering_plant', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:conifer', 'disjoint', 'obj:fern', NULL, 3, 'kb', 'world:biology/120', 'kb'),
  ('obj:conifer', 'disjoint', 'obj:moss', NULL, 4, 'kb', 'world:biology/120', 'kb'),
  ('obj:flowering_plant', 'disjoint', 'obj:fern', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:flowering_plant', 'disjoint', 'obj:moss', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:fern', 'disjoint', 'obj:moss', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:algae', 'disjoint', 'obj:moss', NULL, 1, 'kb', 'world:biology/120', 'kb'),
  ('obj:algae', 'disjoint', 'obj:fern', NULL, 2, 'kb', 'world:biology/120', 'kb'),
  ('obj:algae', 'disjoint', 'obj:conifer', NULL, 3, 'kb', 'world:biology/120', 'kb'),
  ('obj:algae', 'disjoint', 'obj:flowering_plant', NULL, 4, 'kb', 'world:biology/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:crustacean', 1, 'essential', 'is_a', 'obj:crustacean', 'ракообразное животное — беспозвоночное животное с твёрдым хитиновым покровом и членистыми конечностями', 'world:biology/120 — Большая российская энциклопедия, статья «Ракообразные»'),
  ('obj:crustacean', 2, 'fact', 'fact', '', 'К ракообразным относятся крабы, раки и креветки.', 'world:biology/120 — учебник биологии, раздел о беспозвоночных'),
  ('obj:mollusk', 1, 'essential', 'is_a', 'obj:mollusk', 'моллюск — беспозвоночное животное с мягким телом, которое у многих видов защищено раковиной', 'world:biology/120 — Большая российская энциклопедия, статья «Моллюски»'),
  ('obj:mollusk', 2, 'fact', 'fact', '', 'К моллюскам относятся улитки, осьминоги и кальмары.', 'world:biology/120 — учебник биологии, раздел о беспозвоночных');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:crustacean', 'world:biology/120'),
  ('dom:science.biology', 'obj:mollusk', 'world:biology/120');
