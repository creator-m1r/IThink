-- Дизайн: продолжение истории области после 2007 года — стандарты доступности,
-- адаптивный веб-дизайн и современные системы проектирования. Метка строк — source = 'world:design/90'.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: W3C (Web Content Accessibility Guidelines), A List Apart (Responsive Web Design),
-- Google Design (Material Design), Microsoft Design (Fluent Design System), IBM Design (Carbon Design System).

DELETE FROM rita_history WHERE source LIKE 'world:design/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:culture.design', 15, 2008, '2008', 'В 2008 году консорциум W3C опубликовал рекомендации WCAG 2.0 для доступности веб-содержимого.', 'obj:graphic_design', 'world:design/90 — W3C, статья «Web Content Accessibility Guidelines (WCAG) 2.0»'),
  ('dom:culture.design', 16, 2010, '2010', 'В 2010 году Итан Маркотт описал подход responsive web design, при котором веб-страница приспосабливается к ширине экрана.', 'obj:graphic_design', 'world:design/90 — A List Apart, статья «Responsive Web Design»'),
  ('dom:culture.design', 17, 2013, '2013', 'В 2013 году Apple представила iOS 7 с существенно изменённым плоским визуальным оформлением пользовательского интерфейса.', 'obj:interface_design', 'world:design/90 — Apple Newsroom, материал «Apple Releases iOS 7»'),
  ('dom:culture.design', 18, 2014, '2014', 'В 2014 году Google представила Material Design как систему принципов и компонентов для цифровых интерфейсов.', 'obj:interface_design', 'world:design/90 — Google Design, статья «Material Design»'),
  ('dom:culture.design', 19, 2015, '2015', 'В 2015 году IBM открыла проект Carbon Design System как набор руководств и компонентов для цифровых продуктов.', 'obj:interface_design', 'world:design/90 — IBM Design, статья «Carbon Design System»'),
  ('dom:culture.design', 20, 2017, '2017', 'В 2017 году Microsoft представила Fluent Design System как систему принципов для оформления приложений и цифровых продуктов.', 'obj:interface_design', 'world:design/90 — Microsoft Design, статья «Fluent Design System»'),
  ('dom:culture.design', 21, 2018, '2018', 'В 2018 году W3C опубликовал рекомендации WCAG 2.1, расширившие требования доступности веб-содержимого.', 'obj:graphic_design', 'world:design/90 — W3C, статья «Web Content Accessibility Guidelines (WCAG) 2.1»'),
  ('dom:culture.design', 22, 2023, '2023', 'В 2023 году W3C опубликовал рекомендации WCAG 2.2 с дополнительными критериями доступности веб-содержимого.', 'obj:graphic_design', 'world:design/90 — W3C, статья «Web Content Accessibility Guidelines (WCAG) 2.2»');
