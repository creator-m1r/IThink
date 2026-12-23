-- Мебельное дело: продолжение истории области после 2020 года.
-- Новых понятий нет: в истории используются понятия, созданные предыдущими файлами ветви.
-- Метка строк — source = 'world:furniture/340'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: ISO 20887:2020 «Sustainability in buildings and civil engineering works — Design for
-- disassembly and adaptability»; ISO 14006:2020 «Environmental management systems — Guidelines for
-- incorporating ecodesign»; учебник «Технология деревообработки»; справочник конструктора мебели.

DELETE FROM rita_history WHERE source LIKE 'world:furniture/340%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.furniture', 25, 2021, 'начало 2020-х годов', 'В начале 2020-х годов мебельные предприятия стали чаще соединять трёхмерное проектирование с автоматизированным раскроем деталей.', 'obj:furniture_design', 'world:furniture/340 — учебник «Технология деревообработки»'),
  ('dom:technology.furniture', 26, 2021, 'начало 2020-х годов', 'В начале 2020-х годов для корпусной мебели широко применяли карты раскроя, которые уменьшают отходы листовых материалов.', 'obj:cabinet_furniture', 'world:furniture/340 — справочник конструктора мебели'),
  ('dom:technology.furniture', 27, 2022, '2022', 'В 2022 году требования экологического проектирования стали чаще учитывать возможность разобрать мебель и заменить отдельные детали.', 'obj:furniture_design', 'world:furniture/340 — ISO 20887:2020 «Sustainability in buildings and civil engineering works»'),
  ('dom:technology.furniture', 28, 2022, '2022', 'В 2022 году в мебельных проектах уделяли больше внимания материалам с пониженным выделением летучих веществ и безопасной отделке поверхностей.', 'obj:furniture_finish', 'world:furniture/340 — ISO 14006:2020 «Environmental management systems — Guidelines for incorporating ecodesign»'),
  ('dom:technology.furniture', 29, 2023, '2023', 'В 2023 году модульные системы хранения позволяли менять состав изделия без полной замены корпуса.', 'obj:cabinet_furniture', 'world:furniture/340 — справочник конструктора мебели'),
  ('dom:technology.furniture', 30, 2024, '2024', 'В 2024 году цифровая визуализация стала обычной частью согласования размеров, фасадов и расстановки мебели с заказчиком.', 'obj:furniture_design', 'world:furniture/340 — учебник «Технология деревообработки»'),
  ('dom:technology.furniture', 31, 2025, 'середина 2020-х годов', 'В середине 2020-х годов на мебельных предприятиях развивали автоматизированные линии, объединяющие раскрой, присадку и обработку кромок.', 'obj:cnc_machine', 'world:furniture/340 — учебник «Технология деревообработки»'),
  ('dom:technology.furniture', 32, 2026, 'середина 2020-х годов', 'В середине 2020-х годов при проектировании мебели одновременно учитывали цифровую настройку изделия, ремонтопригодность и повторное использование материалов.', 'obj:furniture_design', 'world:furniture/340 — ISO 20887:2020 «Sustainability in buildings and civil engineering works»');
