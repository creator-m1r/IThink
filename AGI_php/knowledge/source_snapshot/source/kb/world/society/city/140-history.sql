-- Город, задача 140: продолжение истории городской области после цели устойчивого развития 11.
-- Новых понятий, связей и событий нет; метка строк — source = 'world:city/140'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: UN-Habitat, «New Urban Agenda» и «The Habitat Conferences»;
-- IPCC, «Global Warming of 1.5 °C»; Transport for London;
-- UN-Habitat, «Cities and Pandemics» и материалы World Urban Forum.

DELETE FROM rita_history WHERE source = 'world:city/140';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society.city', 21, 2016, '2016', 'В 2016 году на конференции Организации Объединённых Наций Habitat III в Кито приняли Новую программу развития городов.', 'obj:urban_planning', 'world:city/140 — UN-Habitat, «New Urban Agenda»'),
  ('dom:society.city', 22, 2018, '2018', 'В 2018 году Межправительственная группа экспертов по изменению климата описала значение городских систем для ограничения глобального потепления.', 'obj:urban_planning', 'world:city/140 — IPCC, «Global Warming of 1.5 °C», глава 4'),
  ('dom:society.city', 23, 2019, '2019', 'В 2019 году в Найроби состоялась первая Ассамблея Организации Объединённых Наций по населенным пунктам.', 'obj:city', 'world:city/140 — UN-Habitat, «First session of the UN-Habitat Assembly»'),
  ('dom:society.city', 24, 2019, '2019', 'В 2019 году в центральной части Лондона ввели зону сверхнизких выбросов для уменьшения загрязнения воздуха от транспорта.', 'obj:city_service', 'world:city/140 — Transport for London, «Ultra Low Emission Zone»'),
  ('dom:society.city', 25, 2020, '2020', 'В 2020 году в Абу-Даби прошёл десятый Всемирный форум по городам, посвящённый реализации Новой программы развития городов.', 'obj:urban_planning', 'world:city/140 — UN-Habitat, «World Urban Forum 10»'),
  ('dom:society.city', 26, 2021, '2021', 'В 2021 году UN-Habitat опубликовала доклад о том, как города могут после пандемии стать более справедливыми, зелёными и здоровыми.', 'obj:city', 'world:city/140 — UN-Habitat, «Cities and Pandemics: Towards a More Just, Green and Healthy Future»'),
  ('dom:society.city', 27, 2022, '2022', 'В 2022 году в Катовице прошёл одиннадцатый Всемирный форум по городам.', 'obj:urban_planning', 'world:city/140 — UN-Habitat, «World Urban Forum 11»'),
  ('dom:society.city', 28, 2024, '2024', 'В 2024 году в Каире прошёл двенадцатый Всемирный форум по городам под темой городов и изменений.', 'obj:urban_planning', 'world:city/140 — UN-Habitat, «World Urban Forum 12»');
