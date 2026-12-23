-- Значения многозначных слов по умолчанию (E-85): RitaSense без контекста берёт первое значение rita_sense (n = 1).
-- Голое имя у двух понятий разных дорожек — какое из них главное; контекст реплики (событие, кольца, целое) по-прежнему
-- выбирает другое. Новое слово — сюда же, с номером значения.
DELETE FROM rita_sense WHERE source = 'kb:sense-defaults';
REPLACE INTO rita_sense (lemma, n, concept, class, register, lang, status, source, note_ru) VALUES
  ('титан', 1, 'obj:titanium', 'object', 'common', 'ru', 'kb', 'kb:sense-defaults', 'металл; спутник Сатурна — второе значение'),
  ('титан', 2, 'obj:titan_moon', 'object', 'common', 'ru', 'kb', 'kb:sense-defaults', 'спутник Сатурна'),
  ('производительность', 1, 'obj:productivity', 'object', 'common', 'ru', 'kb', 'kb:sense-defaults', 'экономическая величина; станочная — второе'),
  ('производительность', 2, 'obj:production_rate', 'object', 'common', 'ru', 'kb', 'kb:sense-defaults', 'изделий за единицу времени'),
  ('испытание', 1, 'obj:test', 'object', 'common', 'ru', 'kb', 'kb:sense-defaults', 'деятельность; испытание героя в сказке — по контексту'),
  ('смеситель', 1, 'obj:mixer', 'object', 'common', 'ru', 'kb', 'kb:sense-defaults', 'технологическое оборудование; водопроводный смеситель — с уточнением');
