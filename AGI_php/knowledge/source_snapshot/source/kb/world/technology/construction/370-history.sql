-- Строительство, задача 4 раунда 21: история современной высотной, деревянной и аддитивной стройки.
-- Шаги продолжают историю world:construction/40: n = 13, 14, … Метка строк — source = 'world:construction/370'.
-- Сведения: UK Cabinet Office, Government Construction Strategy; Council on Tall Buildings and Urban Habitat;
-- Dubai Municipality; University of British Columbia; Moelven, Mjøstårnet; World Health Organization;
-- Council on Tall Buildings and Urban Habitat, Ascent MKE; ETH Zurich, Tor Alva.

DELETE FROM rita_history WHERE source LIKE 'world:construction/370%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.construction', 13, 2011, '2011', 'В 2011 году правительство Великобритании опубликовало стратегию строительства, которая связала повышение производительности отрасли с применением информационного моделирования зданий.', NULL, 'world:construction/370 — UK Cabinet Office, Government Construction Strategy, 2011'),
  ('dom:technology.construction', 14, 2015, '2015', 'В 2015 году в Шанхае завершили строительство башни Shanghai Tower высотой 632 метра с двойной фасадной оболочкой.', 'obj:skyscraper', 'world:construction/370 — Council on Tall Buildings and Urban Habitat, статья «Shanghai Tower»'),
  ('dom:technology.construction', 15, 2016, '2016', 'В 2016 году в Дубае завершили офисное здание, значительная часть которого была изготовлена методом послойной печати бетонной смесью.', NULL, 'world:construction/370 — Dubai Municipality, статья о первом напечатанном офисном здании'),
  ('dom:technology.construction', 16, 2017, '2017', 'В 2017 году в Ванкувере завершили жилое здание Brock Commons Tallwood House высотой восемнадцать этажей с несущими элементами из инженерной древесины.', 'obj:building', 'world:construction/370 — University of British Columbia, статья «Brock Commons Tallwood House»'),
  ('dom:technology.construction', 17, 2019, '2019', 'В 2019 году в Норвегии завершили башню Mjøstårnet высотой около восьмидесяти пяти метров, построенную преимущественно из древесины.', 'obj:building', 'world:construction/370 — Moelven, статья «Mjøstårnet»'),
  ('dom:technology.construction', 18, 2020, '2020', 'В 2020 году в Ухане за короткий срок возвели больницу Хошэньшань с применением модульных строительных элементов и поточного монтажа.', 'obj:building', 'world:construction/370 — World Health Organization, статья о больнице Хошэньшань'),
  ('dom:technology.construction', 19, 2022, '2022', 'В 2022 году в Милуоки завершили здание Ascent MKE высотой около восьмидесяти шести метров с деревянной несущей системой и бетонным основанием.', 'obj:building', 'world:construction/370 — Council on Tall Buildings and Urban Habitat, статья «Ascent»'),
  ('dom:technology.construction', 20, 2024, '2024', 'В 2024 году в Муленьсе открыли башню Tor Alva, построенную из напечатанных на трёхмерном принтере бетонных элементов.', 'obj:building', 'world:construction/370 — ETH Zurich, проект «Tor Alva»');
