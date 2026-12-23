-- Литература: продолжение истории области после шага n = 29 (2015 год).
-- Восемь шагов отражают лауреатов Нобелевской премии по литературе в 2016–2023 годах.
-- Метка строк — source = 'world:literature/240'.
-- Сведения: Nobel Prize, официальные страницы лауреатов Нобелевской премии по литературе.

DELETE FROM rita_history WHERE source = 'world:literature/240';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:culture.literature', 30, 2016, '2016', 'В 2016 году Боб Дилан получил Нобелевскую премию по литературе.', 'obj:writer', 'world:literature/240 — Nobel Prize, «The Nobel Prize in Literature 2016»'),
  ('dom:culture.literature', 31, 2017, '2017', 'В 2017 году Кадзуо Исигуро получил Нобелевскую премию по литературе.', 'obj:writer', 'world:literature/240 — Nobel Prize, «The Nobel Prize in Literature 2017»'),
  ('dom:culture.literature', 32, 2018, '2018', 'В 2018 году Ольга Токарчук получила Нобелевскую премию по литературе.', 'obj:writer', 'world:literature/240 — Nobel Prize, «The Nobel Prize in Literature 2018»'),
  ('dom:culture.literature', 33, 2019, '2019', 'В 2019 году Петер Хандке получил Нобелевскую премию по литературе.', 'obj:writer', 'world:literature/240 — Nobel Prize, «The Nobel Prize in Literature 2019»'),
  ('dom:culture.literature', 34, 2020, '2020', 'В 2020 году Луиза Глюк получила Нобелевскую премию по литературе.', 'obj:writer', 'world:literature/240 — Nobel Prize, «The Nobel Prize in Literature 2020»'),
  ('dom:culture.literature', 35, 2021, '2021', 'В 2021 году Абдулразак Гурна получил Нобелевскую премию по литературе.', 'obj:writer', 'world:literature/240 — Nobel Prize, «The Nobel Prize in Literature 2021»'),
  ('dom:culture.literature', 36, 2022, '2022', 'В 2022 году Анни Эрно получила Нобелевскую премию по литературе.', 'obj:writer', 'world:literature/240 — Nobel Prize, «The Nobel Prize in Literature 2022»'),
  ('dom:culture.literature', 37, 2023, '2023', 'В 2023 году Юн Фоссе получил Нобелевскую премию по литературе.', 'obj:writer', 'world:literature/240 — Nobel Prize, «The Nobel Prize in Literature 2023»');
