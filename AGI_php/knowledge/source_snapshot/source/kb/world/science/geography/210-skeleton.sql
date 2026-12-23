-- Каркас: атмосфера как воздушная оболочка Земли и планет. Голое «атмосфера» было только единицей давления
-- (obj:atm_unit, физика) — пробел найден при обучении Риты Алисой. Пишет руководитель. Метка — 'world:geography/210'.
-- Сведения: Большая российская энциклопедия, статья «Атмосфера».

DELETE FROM rita_concept WHERE source = 'world:geography/210';
DELETE FROM rita_relation WHERE source = 'world:geography/210';
DELETE FROM rita_essence WHERE source = 'world:geography/210';
DELETE FROM rita_domain_member WHERE source = 'world:geography/210';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:envelope', 'object', 'оболочка', '', '', 'f', 'kb', 'world:geography/210', 'kb', NULL),
  ('obj:atmosphere', 'object', 'атмосфера', '', '', 'f', 'kb', 'world:geography/210', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:envelope', 'is_a', 'obj:part_of_whole', NULL, 1, 'kb', 'world:geography/210', 'kb'),
  ('obj:atmosphere', 'is_a', 'obj:envelope', NULL, 1, 'kb', 'world:geography/210', 'kb'),
  ('obj:atmosphere', 'made_of', 'obj:air', NULL, 1, 'kb', 'world:geography/210', 'kb'),
  ('obj:atmosphere', 'part_of', 'obj:planet', NULL, 1, 'kb', 'world:geography/210', 'kb'),
  ('obj:ozone_layer', 'part_of', 'obj:atmosphere', NULL, 2, 'kb', 'world:geography/210', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:envelope', 1, 'essential', 'is_a', 'obj:part_of_whole', 'оболочка — наружный слой, который окружает что-либо со всех сторон: воздушная оболочка Земли, оболочка клетки', 'world:geography/210 — БРЭ'),
  ('obj:atmosphere', 1, 'essential', 'is_a', 'obj:envelope', 'атмосфера — воздушная оболочка Земли и других планет; она удерживает тепло и защищает от излучения Солнца', 'world:geography/210 — БРЭ, статья «Атмосфера»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:envelope', 'world:geography/210'),
  ('dom:science.geography', 'obj:atmosphere', 'world:geography/210');
