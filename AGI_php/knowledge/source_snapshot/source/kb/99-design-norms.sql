-- Нормы деталей машин для генераторов тел RCL-2 (задача au-z4, AUDIT-z №4).
-- Закон Риты: код — порядок мышления, а справочные числа и нормы — строки этой таблицы, не константы в JS/PHP.
-- Генераторы (`assets/js/cad/features/machinery-solids.mjs`, `weldment-and-sheet.mjs`) читают значения из снимка
-- базы (`Rita/snapshot/kb.json`) через `design-norms.mjs`; если снимка нет — работают на запасных числах, равных
-- этим строкам (браузер и node ведут себя одинаково).
--
-- Отдельная таблица от `rita_design_norm` (та — нормы области проектирования: применяемость стандарта к изделию,
-- 99-design-00-schema.sql). Здесь — числовые нормативы (коэффициенты) машиностроительных деталей.
CREATE TABLE IF NOT EXISTS rita_design_norm_value (
  id          VARCHAR(60) NOT NULL PRIMARY KEY,   -- латиницей: gear.pressure_angle_deg
  norm_group  VARCHAR(40) NOT NULL,               -- род нормы: gear зубчатые передачи, key шпоночные, sheet листовая гибка
  value       DOUBLE NOT NULL,                    -- числовое значение нормы
  unit        VARCHAR(12) NOT NULL DEFAULT '',    -- единица измерения (deg, - безразмерный коэффициент)
  standard    VARCHAR(60) NOT NULL,               -- откуда норма: ГОСТ, справочник
  note_ru     VARCHAR(200) NOT NULL DEFAULT ''    -- русская подпись: что это за норма
);

REPLACE INTO rita_design_norm_value
  (id, norm_group, value, unit, standard, note_ru) VALUES
  ('gear.pressure_angle_deg','gear',20,'deg','ГОСТ 13755-81','Угол зацепления эвольвентного профиля α'),
  ('gear.addendum_factor','gear',1,'-','ГОСТ 13755-81','Коэффициент высоты головки зуба ha*'),
  ('gear.dedendum_factor','gear',1.25,'-','ГОСТ 13755-81','Коэффициент высоты ножки зуба hf*'),
  ('key.shaft_depth_factor','key',0.6,'-','ГОСТ 23360-78','Доля высоты шпонки в паз вала t1 ≈ 0,6·h'),
  ('key.hub_depth_factor','key',0.4,'-','ГОСТ 23360-78','Доля высоты шпонки в паз втулки t2 ≈ 0,4·h'),
  ('sheet.k_factor','sheet',0.44,'-','справочник','Нейтральный слой гибки (K-фактор) по умолчанию');

CREATE INDEX IF NOT EXISTS idx_design_norm_value_pick
  ON rita_design_norm_value (norm_group, standard);
