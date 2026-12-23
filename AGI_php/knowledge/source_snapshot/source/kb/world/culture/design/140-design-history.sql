-- Дизайн: продолжение истории области после 2023 года.
-- Метка строк — source = 'world:design/140'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_history WHERE source LIKE 'world:design/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:culture.design', 23, 2024, '2024', 'В 2024 году Европейская комиссия и государства Европейского союза готовили применение Европейского закона о доступности, закрепившего требования к доступности ряда товаров и услуг.', 'obj:design_accessibility', 'world:design/140 — Европейская комиссия, статья «European Accessibility Act»'),
  ('dom:culture.design', 24, 2024, '2024', 'В 2024 году консорциум W3C продолжил разработку рекомендаций WCAG 2.2 и связанных с ними материалов для доступности веб-содержимого.', 'obj:graphic_design', 'world:design/140 — W3C, статья «Web Content Accessibility Guidelines (WCAG) 2.2»'),
  ('dom:culture.design', 25, 2024, '2024', 'В 2024 году на конференции Config были представлены новые возможности Figma для совместной работы над интерфейсами и дизайн-системами.', 'obj:design_system', 'world:design/140 — Figma, материал «Config 2024»'),
  ('dom:culture.design', 26, 2024, '2024', 'В 2024 году развитие генеративных моделей сделало обсуждение авторства, проверки и ответственности частью профессиональной практики цифрового дизайна.', 'obj:design_ethics', 'world:design/140 — UNESCO, «Guidance for generative AI in education and research»'),
  ('dom:culture.design', 27, 2025, '2025', 'В 2025 году Европейский закон о доступности начал применяться к перечисленным в нём товарам и услугам, усилив значение доступного проектирования.', 'obj:design_accessibility', 'world:design/140 — Европейская комиссия, статья «European Accessibility Act»'),
  ('dom:culture.design', 28, 2025, '2025', 'В 2025 году требования к доступности цифровых продуктов продолжили сближать графический, интерфейсный и сервисный дизайн.', 'obj:service_design', 'world:design/140 — Европейская комиссия, статья «European Accessibility Act»'),
  ('dom:culture.design', 29, 2025, '2025', 'В 2025 году дизайн-системы продолжили объединять правила, компоненты и средства совместной работы в цифровых продуктах.', 'obj:design_system', 'world:design/140 — Nielsen Norman Group, статья «Design Systems 101»'),
  ('dom:culture.design', 30, 2025, '2025', 'В 2025 году проверка решения с участием пользователей оставалась важной частью итеративного проектирования цифровых интерфейсов.', 'obj:design_testing', 'world:design/140 — ISO 9241-210, «Human-centred design for interactive systems»');
