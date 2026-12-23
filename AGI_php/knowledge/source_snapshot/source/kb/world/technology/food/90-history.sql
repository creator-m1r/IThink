-- Пищевое производство: история области после международного закрепления принципов HACCP.
-- Метка строк — source = 'world:food/90'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: FAO и WHO, Codex Alimentarius; ISO, стандарты ISO 22000; Food and Drug Administration США.

DELETE FROM rita_history WHERE source LIKE 'world:food/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.food', 13, 1997, '1997', 'В 1997 году Комиссия «Кодекс Алиментариус» пересмотрела приложение о системе анализа опасностей и критических контрольных точек для пищевых производств.', 'obj:food_control_point', 'world:food/90 — FAO и WHO, Codex Alimentarius, CXC 1-1969, редакция 1997 года'),
  ('dom:technology.food', 14, 2005, '2005', 'В 2005 году опубликован международный стандарт ISO 22000 для систем менеджмента безопасности пищевых продуктов.', 'obj:food_industry', 'world:food/90 — ISO, ISO 22000:2005, Food safety management systems'),
  ('dom:technology.food', 15, 2006, '2006', 'В 2006 году Комиссия «Кодекс Алиментариус» приняла принципы прослеживаемости продукции как инструмент проверки движения пищевого продукта по цепи поставок.', 'obj:food_traceability', 'world:food/90 — FAO и WHO, Codex Alimentarius, CAC/GL 60-2006, Principles for Traceability/Product Tracing'),
  ('dom:technology.food', 16, 2011, '2011', 'В 2011 году в США принят закон о модернизации безопасности пищевых продуктов, усиливший профилактический контроль и требования к предприятиям.', 'obj:food_industry', 'world:food/90 — Food and Drug Administration США, Food Safety Modernization Act, 2011'),
  ('dom:technology.food', 17, 2013, '2013', 'В 2013 году FAO и WHO опубликовали руководство по применению принципов анализа риска при обеспечении безопасности пищевых продуктов.', 'obj:food_hazard', 'world:food/90 — FAO и WHO, Food safety risk analysis: a guide for national food safety authorities'),
  ('dom:technology.food', 18, 2018, '2018', 'В 2018 году опубликовано второе издание стандарта ISO 22000, уточнившее требования к системе менеджмента безопасности пищевых продуктов.', 'obj:food_process', 'world:food/90 — ISO, ISO 22000:2018, Food safety management systems'),
  ('dom:technology.food', 19, 2020, '2020', 'В 2020 году Комиссия «Кодекс Алиментариус» пересмотрела общие принципы гигиены пищевых продуктов и приложение о системе HACCP.', 'obj:food_control_point', 'world:food/90 — FAO и WHO, Codex Alimentarius, CXC 1-1969, редакция 2020 года'),
  ('dom:technology.food', 20, 2022, '2022', 'В 2022 году FAO, WHO, Всемирная организация здравоохранения животных и Программа ООН по окружающей среде представили совместную стратегию преобразования пищевых систем для повышения их безопасности и устойчивости.', 'obj:food_industry', 'world:food/90 — FAO, WHO, WOAH и UNEP, One Health Joint Plan of Action, 2022');
