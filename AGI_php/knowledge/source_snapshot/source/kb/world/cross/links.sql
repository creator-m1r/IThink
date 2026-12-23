-- Производные смыслы (проверка Luna, второй круг, D-271r): смысл назван по другому смыслу того же слова. Только для групп
-- RitaCross «производный смысл»; в rita_relation не пишутся — там они меняли выбор смысла в разговоре.
DELETE FROM rita_cross_link WHERE source = 'world:cross/links';
INSERT INTO rita_cross_link (concept, origin, source) VALUES
  ('obj:fish_food', 'obj:fish', 'world:cross/links'),
  ('obj:wood', 'obj:tree', 'world:cross/links'),
  ('obj:linen', 'obj:flax', 'world:cross/links'),
  ('obj:atm_unit', 'obj:atmosphere', 'world:cross/links');
