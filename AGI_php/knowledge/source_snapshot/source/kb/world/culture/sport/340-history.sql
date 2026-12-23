-- Спорт и физическая культура: продолжение истории области после первых Паралимпийских игр.
-- Шаги идут по времени, n = 13, 14, … Метка строк — source = 'world:sport/340'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_history WHERE source LIKE 'world:sport/340%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:culture.sport', 13, 1976, '1976', 'В 1976 году в шведском городе Эрншёльдсвик состоялись первые зимние Паралимпийские игры.', 'obj:olympic_games', 'world:sport/340 — Encyclopaedia Britannica, статья «Paralympic Games»'),
  ('dom:culture.sport', 14, 1984, '1984', 'В 1984 году женский марафон впервые вошёл в олимпийскую программу на Играх в Лос-Анджелесе.', 'obj:marathon', 'world:sport/340 — Encyclopaedia Britannica, статья «Marathon»'),
  ('dom:culture.sport', 15, 1988, '1988', 'В 1988 году теннис вернулся в олимпийскую программу как полноценный медальный вид спорта на Играх в Сеуле.', 'obj:tennis', 'world:sport/340 — Encyclopaedia Britannica, статья «Olympic Games»'),
  ('dom:culture.sport', 16, 1992, '1992', 'В 1992 году бадминтон и бейсбол были впервые включены в программу летних Олимпийских игр в Барселоне.', 'obj:olympic_games', 'world:sport/340 — Encyclopaedia Britannica, статья «Olympic Games»'),
  ('dom:culture.sport', 17, 2000, '2000', 'В 2000 году женская тяжёлая атлетика впервые была представлена на летних Олимпийских играх в Сиднее.', 'obj:weightlifting', 'world:sport/340 — Encyclopaedia Britannica, статья «Weightlifting»'),
  ('dom:culture.sport', 18, 2004, '2004', 'В 2004 году женская борьба впервые вошла в программу летних Олимпийских игр в Афинах.', 'obj:wrestling', 'world:sport/340 — Encyclopaedia Britannica, статья «Wrestling»'),
  ('dom:culture.sport', 19, 2012, '2012', 'В 2012 году женский бокс впервые вошёл в олимпийскую программу на Играх в Лондоне.', 'obj:boxing', 'world:sport/340 — Encyclopaedia Britannica, статья «Boxing»'),
  ('dom:culture.sport', 20, 2016, '2016', 'В 2016 году регби-7 и гольф вернулись в программу летних Олимпийских игр в Рио-де-Жанейро.', 'obj:olympic_games', 'world:sport/340 — Encyclopaedia Britannica, статья «Olympic Games»');
