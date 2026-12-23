-- Рита: правила вывода (Rita/docs/07-THINKING.md, раздел 6а; D-227l). Справочник отвечает только записанным; думающая
-- машина выводит новое из своих знаний и сама находит закономерности. Правило — строка на языке
--   тело -> голова:  has_part(X,Y), has_part(Y,Z) -> has_part(X,Z)
-- переменные — заглавные буквы, постоянные — адреса понятий (obj:animal). is_a в теле — с родами (кит is_a животное через
-- млекопитающее). Статус правила: kb — написано человеком (выведенное — derived), learned — Рита нашла сама и оно
-- подтверждается её же данными (выведенное — hypothesis: «предполагаю»), candidate — найдено, но поддержки мало, off —
-- выключено. Выведенное — в rita_derived с правилом и доказательством (адреса посылок); RitaWorld::relations берёт его,
-- когда записанного нет.
CREATE TABLE IF NOT EXISTS rita_infer_rule (
  id       VARCHAR(80) PRIMARY KEY,
  body     TEXT NOT NULL,
  head     VARCHAR(200) NOT NULL,
  status   VARCHAR(12) NOT NULL DEFAULT 'kb',   -- kb | learned | candidate | off
  support  INTEGER NOT NULL DEFAULT 0,           -- сколько раз тело и голова верны вместе (по известному)
  total    INTEGER NOT NULL DEFAULT 0,           -- сколько раз верно тело
  note_ru  TEXT,
  source   VARCHAR(40) NOT NULL DEFAULT 'kb'
);
CREATE TABLE IF NOT EXISTS rita_derived (
  subj     VARCHAR(60) NOT NULL,
  rel      VARCHAR(30) NOT NULL,
  obj      VARCHAR(60) NOT NULL,
  status   VARCHAR(12) NOT NULL,                 -- derived | hypothesis
  rule     VARCHAR(80) NOT NULL,
  proof    TEXT NOT NULL,                        -- адреса посылок и rule_revision:<sha256> через «;»
  PRIMARY KEY (subj, rel, obj)
);

DELETE FROM rita_infer_rule WHERE source = 'kb';
REPLACE INTO rita_infer_rule (id, body, head, status, note_ru, source) VALUES
  ('part_inverse', 'has_part(X,Y)', 'part_of(Y,X)', 'kb', 'у велосипеда есть колесо — колесо входит в велосипед', 'kb'),
  ('whole_inverse', 'part_of(X,Y)', 'has_part(Y,X)', 'kb', 'поршень входит в двигатель — у двигателя есть поршень', 'kb'),
  ('part_chain', 'part_of(X,Y), part_of(Y,Z)', 'part_of(X,Z)', 'candidate', 'спица входит в колесо, колесо — в велосипед; кандидат: в базе «входит в» бывает и местом («змея — в Африке»), включать после проверки', 'kb'),
  ('material_genus', 'made_of(X,Y), is_a(Y,Z), is_a(Z,obj:material)', 'made_of(X,Z)', 'kb', 'молоток из стали, сталь — металл: молоток из металла', 'kb'),
  ('place_chain', 'lives_in(X,Y), part_of(Y,Z)', 'lives_in(X,Z)', 'candidate', 'рыба в пруду, пруд в парке; кандидат — по той же причине', 'kb'),
  ('predator', 'eats(X,Y), is_a(X,obj:animal), is_a(Y,obj:animal)', 'is_a(X,obj:predator)', 'kb', 'животное ест животных — хищник', 'kb'),
  ('food_of', 'eats(X,Y)', 'serves(Y,X)', 'kb', 'сова ест мышей — мышь служит пищей сове', 'kb');
