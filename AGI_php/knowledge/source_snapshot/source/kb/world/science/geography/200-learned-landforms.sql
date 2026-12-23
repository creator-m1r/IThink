-- География: формы рельефа пустыни, коралловые острова, морские льды и сели — выучено Ритой петлёй картины мира
-- (Rita/learn/geo, D-510m, E-212m) с учителем-заглушкой и перенесено супервизором (Claude, П-246): каждое понятие
-- закреплено вопросами разговора (подтверждения без опровержений). Бархан, оазис, атолл, торос, сель.
-- Метка строк — source = 'world:geography/200'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES ('obj:barkhan', 'object', 'бархан', '', '', 'm', 'kb', 'world:geography/200', 'kb', NULL);
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES ('obj:barkhan', 1, 'essential', 'is_a', 'obj:hill', 'бархан — подвижный песчаный холм в пустыне в форме полумесяца, который передвигает ветер', 'world:geography/200');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:barkhan', 'is_a', 'obj:hill', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:barkhan', 'lives_in', 'obj:desert', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:barkhan', 'made_of', 'obj:sand', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES ('obj:oasis', 'object', 'оазис', '', '', 'm', 'kb', 'world:geography/200', 'kb', NULL);
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES ('obj:oasis', 1, 'essential', 'is_a', 'obj:place', 'оазис — место в пустыне, где есть вода из подземного источника и растут растения', 'world:geography/200');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:oasis', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:oasis', 'lives_in', 'obj:desert', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES ('obj:atoll', 'object', 'атолл', '', '', 'm', 'kb', 'world:geography/200', 'kb', NULL);
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES ('obj:atoll', 1, 'essential', 'is_a', 'obj:island', 'атолл — коралловый остров в форме кольца с мелкой лагуной внутри', 'world:geography/200');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:atoll', 'is_a', 'obj:island', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:atoll', 'lives_in', 'obj:ocean', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:atoll', 'made_of', 'obj:limestone', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES ('obj:hummock', 'object', 'торос', '', '', 'm', 'kb', 'world:geography/200', 'kb', NULL);
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES ('obj:hummock', 1, 'essential', 'is_a', 'obj:sea_ice', 'торос — нагромождение обломков льда на морском льду, которое возникает при сжатии льдин', 'world:geography/200');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:hummock', 'is_a', 'obj:sea_ice', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:hummock', 'lives_in', 'obj:arctic', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:hummock', 'made_of', 'obj:sea_ice', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES ('obj:mudflow', 'object', 'сель', '', '', 'm', 'kb', 'world:geography/200', 'kb', NULL);
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES ('obj:mudflow', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'сель — бурный поток воды, грязи и камней в горах, который возникает после ливней или таяния снега', 'world:geography/200');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:mudflow', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:mudflow', 'lives_in', 'obj:mountain', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:mudflow', 'made_of', 'obj:stone', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev, polarity, quant, cond, basis) VALUES ('obj:mudflow', 'made_of', 'obj:water', NULL, 1, 'kb', 'world:geography/200', 'kb', '+', '', '', '');
REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:atoll', 'world:geography/200'),
  ('dom:science.geography', 'obj:barkhan', 'world:geography/200'),
  ('dom:science.geography', 'obj:hummock', 'world:geography/200'),
  ('dom:science.geography', 'obj:mudflow', 'world:geography/200'),
  ('dom:science.geography', 'obj:oasis', 'world:geography/200');
