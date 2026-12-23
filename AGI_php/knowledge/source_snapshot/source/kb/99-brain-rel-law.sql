-- Законы о связях — константы мира для проверки догадок (не путать с rita_law — законы и формулы дисциплин) (RitaGuess, Т4, D-290r; слово владельца: подтверждение — только из правил
-- людей: законы, определения, теоремы, принятое как константа; не мнение человека или Luna).
--   entail     — закон выводит значение: rel(s, v) ⇐ связь(·) в картине мира (k = «связь.fwd|inv»);
--   range      — значение связи обязано быть видом одного из (k — список через запятую; act:* — любое действие);
--   range_not  — значение не может быть видом ни одного из списка.
CREATE TABLE IF NOT EXISTS rita_rel_law (
  id      VARCHAR(40) PRIMARY KEY,
  kind    VARCHAR(12) NOT NULL,
  rel     VARCHAR(30) NOT NULL,
  k       TEXT NOT NULL,
  text_ru TEXT NOT NULL,
  source  TEXT NOT NULL
);
DELETE FROM rita_rel_law;
INSERT INTO rita_rel_law (id, kind, rel, k, text_ru, source) VALUES
  ('law:part_inverse', 'entail', 'has_part', 'part_of.inv', 'если y — часть x, то у x есть часть y', 'определение отношения часть — целое: Winston, Chaffin, Herrmann, «A taxonomy of part-whole relations», 1987'),
  ('law:whole_inverse', 'entail', 'part_of', 'has_part.inv', 'если у x есть часть y, то y — часть x', 'то же'),
  ('law:use_range', 'range', 'used_for', 'act:*,obj:activity,obj:process', 'назначение предмета — действие или деятельность', 'аксиома области значений связи (как rdfs:range в OWL); функция артефакта — действие: Vermaas, Houkes, «Technical functions», 2010'),
  ('law:can_range', 'range', 'can', 'act:*,obj:activity,obj:process', 'умение — действие', 'аксиома области значений связи'),
  ('law:matter_range', 'range', 'made_of', 'obj:material,obj:substance,obj:matter', 'сделано из материала или вещества', 'аксиома области значений связи; материал — вещество, из которого изготовлен предмет'),
  ('law:part_not_abstract', 'range_not', 'has_part', 'obj:activity,obj:quantity,obj:process,act:*', 'часть предмета — не действие, не величина и не процесс', 'аксиома области значений: части — предметы (Winston и др., 1987)');

-- Вердикты Luna по гипотезам Риты (RitaGuess::applyVerdicts): подтверждение — только с найденным законом, стандартом или
-- правилом и ссылкой на источник; отклонение — гипотеза остаётся в журнале как история опыта. Строки — в
-- Rita/kb/world/guesses/<дорожка>.sql.
CREATE TABLE IF NOT EXISTS rita_guess_verdict (
  subj       VARCHAR(60) NOT NULL,
  rel        VARCHAR(30) NOT NULL,
  obj        VARCHAR(60) NOT NULL,
  verdict    VARCHAR(10) NOT NULL,     -- confirm | reject
  law_text   TEXT,                     -- закон, стандарт, определение, правило: что именно подтверждает (или почему отклонено)
  source_ref TEXT,                     -- откуда: стандарт, энциклопедия, учебник — со страницей или статьёй
  lane       VARCHAR(20) NOT NULL,
  source     VARCHAR(80) NOT NULL,
  PRIMARY KEY (subj, rel, obj, lane)
);
