-- Спорт и физическая культура: продолжение истории области после Олимпийских игр 2016 года.
-- Восемь хронологических шагов, метка строк — source = 'world:sport/390'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_history WHERE source LIKE 'world:sport/390%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:culture.sport', 21, 2018, '2018', 'В 2018 году в Буэнос-Айресе состоялись летние Юношеские Олимпийские игры.', 'obj:olympic_games', 'world:sport/390 — Encyclopaedia Britannica, статья «Youth Olympic Games»'),
  ('dom:culture.sport', 22, 2021, '2021', 'В 2021 году в Токио состоялись летние Олимпийские игры, перенесённые с 2020 года.', 'obj:olympic_games', 'world:sport/390 — Encyclopaedia Britannica, статья «Olympic Games»'),
  ('dom:culture.sport', 23, 2021, '2021', 'В 2021 году в Токио состоялись летние Паралимпийские игры, перенесённые с 2020 года.', 'obj:competition', 'world:sport/390 — Encyclopaedia Britannica, статья «Paralympic Games»'),
  ('dom:culture.sport', 24, 2022, '2022', 'В 2022 году в Пекине состоялись зимние Олимпийские игры.', 'obj:olympic_games', 'world:sport/390 — Encyclopaedia Britannica, статья «Olympic Games»'),
  ('dom:culture.sport', 25, 2022, '2022', 'В 2022 году в Пекине состоялись зимние Паралимпийские игры.', 'obj:competition', 'world:sport/390 — Encyclopaedia Britannica, статья «Paralympic Games»'),
  ('dom:culture.sport', 26, 2023, '2023', 'В 2023 году в Австралии и Новой Зеландии состоялся чемпионат мира по футболу среди женщин.', 'obj:football', 'world:sport/390 — Encyclopaedia Britannica, статья «Women’s World Cup»'),
  ('dom:culture.sport', 27, 2024, '2024', 'В 2024 году в Париже состоялись летние Олимпийские игры, в программу которых впервые вошёл брейк-данс.', 'obj:olympic_games', 'world:sport/390 — Encyclopaedia Britannica, статья «Olympic Games»'),
  ('dom:culture.sport', 28, 2024, '2024', 'В 2024 году в Париже состоялись летние Паралимпийские игры.', 'obj:competition', 'world:sport/390 — Encyclopaedia Britannica, статья «Paralympic Games»');
