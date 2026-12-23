-- Текстиль и одежда: численные параметры материалов и связи для проверки ученика.
-- Новых понятий файл не создаёт; используются сущности предыдущих задач ветви.
-- Метка строк — source = 'world:textile/180'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник «Материаловедение швейного производства», раздел «Гигроскопические
-- свойства текстильных волокон»; ГОСТ ISO 3758-2014; учебник «Технология обработки
-- текстильных материалов».

DELETE FROM rita_relation WHERE source = 'world:textile/180';
DELETE FROM rita_measure WHERE source = 'world:textile/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:textile_industry', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/180', 'kb'),
  ('obj:textile_fiber', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/180', 'kb'),
  ('obj:yarn', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/180', 'kb'),
  ('obj:spinning', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/180', 'kb'),
  ('obj:weaving', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/180', 'kb'),
  ('obj:knitting', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/180', 'kb'),
  ('obj:sewing', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/180', 'kb'),
  ('obj:loom', 'has_part', 'obj:textile_shuttle', NULL, 10, 'kb', 'world:textile/180', 'kb'),
  ('obj:loom', 'has_part', 'obj:heald', NULL, 11, 'kb', 'world:textile/180', 'kb'),
  ('obj:loom', 'has_part', 'obj:reed', NULL, 12, 'kb', 'world:textile/180', 'kb'),
  ('obj:sewing_machine', 'has_part', 'obj:needle', NULL, 5, 'kb', 'world:textile/180', 'kb'),
  ('obj:sewing_machine', 'has_part', 'obj:thread', NULL, 6, 'kb', 'world:textile/180', 'kb'),
  ('obj:spinning_machine', 'has_part', 'obj:textile_spindle', NULL, 11, 'kb', 'world:textile/180', 'kb'),
  ('obj:jersey_knit', 'has_part', 'obj:knit_loop', NULL, 1, 'kb', 'world:textile/180', 'kb'),
  ('obj:sewn_garment', 'has_part', 'obj:lining', NULL, 6, 'kb', 'world:textile/180', 'kb'),
  ('obj:sewn_garment', 'has_part', 'obj:care_label', NULL, 7, 'kb', 'world:textile/180', 'kb'),
  ('obj:interlining', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:textile/180', 'kb'),
  ('obj:textile_insulation', 'used_for', 'act:keep_warm', NULL, 2, 'kb', 'world:textile/180', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:cotton', 'moisture_regain', 'влаговоздухоёмкость хлопка', 17, 2, '%', 'равновесная влажность волокна при стандартных атмосферных условиях; зависит от влажности воздуха', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Гигроскопические свойства текстильных волокон»'),
  ('obj:linen', 'moisture_regain', 'влаговоздухоёмкость льна', 12, 1, '%', 'ориентировочная равновесная влажность волокна при стандартных атмосферных условиях', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Гигроскопические свойства текстильных волокон»'),
  ('obj:wool', 'moisture_regain', 'влаговоздухоёмкость шерсти', 15, 1, '%', 'ориентировочная равновесная влажность волокна при стандартных атмосферных условиях', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Гигроскопические свойства текстильных волокон»'),
  ('obj:silk', 'moisture_regain', 'влаговоздухоёмкость шёлка', 11, 1, '%', 'ориентировочная равновесная влажность волокна при стандартных атмосферных условиях', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Гигроскопические свойства текстильных волокон»'),
  ('obj:polyester_fiber', 'moisture_regain', 'влаговоздухоёмкость полиэфирного волокна', 2, 5, '%', 'ориентировочная равновесная влажность волокна при стандартных атмосферных условиях', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Гигроскопические свойства текстильных волокон»'),
  ('obj:polyamide_fiber', 'moisture_regain', 'влаговоздухоёмкость полиамидного волокна', 4, 1, '%', 'ориентировочная равновесная влажность волокна при стандартных атмосферных условиях', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Гигроскопические свойства текстильных волокон»'),
  ('obj:textile_acrylic_fiber', 'moisture_regain', 'влаговоздухоёмкость акрилового волокна', 3, 2, '%', 'ориентировочная равновесная влажность волокна при стандартных атмосферных условиях', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Гигроскопические свойства текстильных волокон»'),
  ('obj:textile_elastane_fiber', 'moisture_regain', 'влаговоздухоёмкость эластанового волокна', 13, 10, '%', 'ориентировочная равновесная влажность волокна при стандартных атмосферных условиях', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Гигроскопические свойства текстильных волокон»'),
  ('obj:denim', 'fabric_width', 'ширина джинсовой ткани для раскроя', 150, 1, 'см', 'типичное значение ширины рулона; фактическая ширина зависит от артикула ткани', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Ткани»'),
  ('obj:knitwear', 'surface_density_light', 'поверхностная плотность лёгкого трикотажа', 150, 1, 'г/м²', 'типичное значение для лёгкого бельевого трикотажа; зависит от переплетения и назначения', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Трикотаж»'),
  ('obj:textile_thread', 'linear_density_fine', 'линейная плотность тонкой швейной нити', 20, 1, 'текс', 'типичное значение для тонкой нити; фактический номер выбирают по ткани и операции', 'kb', 'world:textile/180 — учебник «Материаловедение швейного производства», раздел «Швейные нитки»'),
  ('obj:seam', 'seam_allowance_light', 'припуск на шов лёгкой ткани', 7, 1, 'мм', 'типичное значение для соединительного шва лёгкой ткани; конструкция изделия может требовать другого припуска', 'kb', 'world:textile/180 — учебник «Технология обработки текстильных материалов», раздел «Раскрой и шитьё»');
