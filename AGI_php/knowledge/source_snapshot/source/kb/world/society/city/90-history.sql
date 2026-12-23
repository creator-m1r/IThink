-- Город, задача 90: продолжение истории области от зонирования Нью-Йорка до современных целей городского развития.
-- Шаги продолжают world:city/40: n = 13, 14, …; метка строк — source = 'world:city/90'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica (статьи «Moscow Metro», «Brasilia», «Chandigarh»),
-- UN-Habitat (история Habitat I и Habitat II), Institute for Transportation and Development Policy,
-- Организация Объединённых Наций (World Urbanization Prospects, Sustainable Development Goal 11).

DELETE FROM rita_history WHERE source = 'world:city/90';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society.city', 13, 1935, '1935', 'В 1935 году в Москве открылась первая линия метрополитена, связавшая Сокольники и Парк культуры.', 'obj:metro_station', 'world:city/90 — Encyclopaedia Britannica, статья «Moscow Metro»'),
  ('dom:society.city', 14, 1952, '1952', 'В 1952 году в Чандигархе заложили новый город по плану, разработанному при участии Ле Корбюзье.', 'obj:urban_planning', 'world:city/90 — Encyclopaedia Britannica, статья «Chandigarh»'),
  ('dom:society.city', 15, 1960, '1960', 'В 1960 году Бразилиа стала столицей Бразилии и примером города, построенного по заранее разработанному плану.', 'obj:capital_city', 'world:city/90 — Encyclopaedia Britannica, статья «Brasília»'),
  ('dom:society.city', 16, 1974, '1974', 'В 1974 году в Куритибе начал работать первый автобусный коридор системы скоростного автобусного транспорта.', 'obj:public_transport', 'world:city/90 — Institute for Transportation and Development Policy, статья «Curitiba»'),
  ('dom:society.city', 17, 1976, '1976', 'В 1976 году в Ванкувере прошла первая конференция Организации Объединённых Наций по населенным пунктам Habitat I.', 'obj:city', 'world:city/90 — UN-Habitat, «The Habitat Conferences»'),
  ('dom:society.city', 18, 1978, '1978', 'В 1978 году Генеральная Ассамблея Организации Объединённых Наций учредила Центр Организации Объединённых Наций по населенным пунктам.', 'obj:city', 'world:city/90 — UN-Habitat, «History of UN-Habitat»'),
  ('dom:society.city', 19, 1996, '1996', 'В 1996 году в Стамбуле прошла вторая конференция Организации Объединённых Наций по населенным пунктам Habitat II.', 'obj:urban_agglomeration', 'world:city/90 — UN-Habitat, «The Habitat Conferences»'),
  ('dom:society.city', 20, 2015, '2015', 'В 2015 году Организация Объединённых Наций приняла Цель устойчивого развития 11 о безопасных, устойчивых и жизнеспособных городах и населённых пунктах.', 'obj:urban_planning', 'world:city/90 — Организация Объединённых Наций, «Цели в области устойчивого развития», цель 11');
