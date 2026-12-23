-- Числовые параметры мебели и связи для проверки ученика.
-- Метка строк — source = 'world:furniture/350'. Новых понятий и событий нет.
-- Источники: ГОСТ 13025 «Мебель бытовая. Функциональные размеры»;
-- справочник конструктора мебели; учебник «Технология деревообработки».

DELETE FROM rita_relation WHERE source = 'world:furniture/350';
DELETE FROM rita_measure WHERE source LIKE 'world:furniture/350%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:desk', 'has_part', 'obj:tabletop', 1, 1, 'kb', 'world:furniture/350', 'kb'),
  ('obj:desk', 'used_for', 'act:work', NULL, 2, 'kb', 'world:furniture/350', 'kb'),
  ('obj:chair', 'has_part', 'obj:back', 1, 1, 'kb', 'world:furniture/350', 'kb'),
  ('obj:chair', 'used_for', 'act:rest', NULL, 2, 'kb', 'world:furniture/350', 'kb'),
  ('obj:bed', 'has_part', 'obj:headboard', 1, 3, 'kb', 'world:furniture/350', 'kb'),
  ('obj:bed', 'used_for', 'act:sleep', NULL, 4, 'kb', 'world:furniture/350', 'kb'),
  ('obj:wardrobe', 'has_part', 'obj:shelf', NULL, 5, 'kb', 'world:furniture/350', 'kb'),
  ('obj:shelf', 'used_for', 'act:store', NULL, 1, 'kb', 'world:furniture/350', 'kb'),
  ('obj:dining_table', 'used_for', 'act:eat', NULL, 3, 'kb', 'world:furniture/350', 'kb'),
  ('obj:furniture_edge', 'used_for', 'act:process', NULL, 1, 'kb', 'world:furniture/350', 'kb'),
  ('obj:confirmat', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:furniture/350', 'kb'),
  ('obj:assembly_drawing', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:furniture/350', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:desk', 'width', 'ширина письменного стола', 1200, 1, 'мм', 'типовое значение для рабочего места; точный размер выбирают по помещению и назначению', 'kb', 'world:furniture/350 — ГОСТ 13025 «Мебель бытовая. Функциональные размеры»'),
  ('obj:desk', 'depth', 'глубина письменного стола', 600, 1, 'мм', 'типовое значение рабочей поверхности для письма и размещения оборудования', 'kb', 'world:furniture/350 — справочник конструктора мебели'),
  ('obj:desk', 'height', 'высота письменного стола', 750, 1, 'мм', 'типовое значение от пола до верхней плоскости столешницы', 'kb', 'world:furniture/350 — ГОСТ 13025 «Мебель бытовая. Функциональные размеры»'),
  ('obj:chair', 'seat_height', 'высота сиденья стула', 450, 1, 'мм', 'типовое расстояние от пола до верхней плоскости сиденья', 'kb', 'world:furniture/350 — ГОСТ 13025 «Мебель бытовая. Функциональные размеры»'),
  ('obj:chair', 'seat_width', 'ширина сиденья стула', 450, 1, 'мм', 'типовое значение для одного человека', 'kb', 'world:furniture/350 — ГОСТ 13025 «Мебель бытовая. Функциональные размеры»'),
  ('obj:dining_table', 'height', 'высота обеденного стола', 750, 1, 'мм', 'типовое расстояние от пола до верхней плоскости стола', 'kb', 'world:furniture/350 — ГОСТ 13025 «Мебель бытовая. Функциональные размеры»'),
  ('obj:bed', 'length', 'длина кровати', 2000, 1, 'мм', 'типовой размер спального места взрослого человека', 'kb', 'world:furniture/350 — ГОСТ 13025 «Мебель бытовая. Функциональные размеры»'),
  ('obj:bed', 'width', 'ширина двуспальной кровати', 1600, 1, 'мм', 'типовой размер спального места; конкретные размеры зависят от модели', 'kb', 'world:furniture/350 — справочник конструктора мебели'),
  ('obj:shelf', 'thickness', 'толщина мебельной полки', 18, 1, 'мм', 'типовая толщина полки из древесной плиты; нагрузку проверяют отдельно', 'kb', 'world:furniture/350 — справочник конструктора мебели'),
  ('obj:shelf', 'depth', 'глубина мебельной полки', 300, 1, 'мм', 'типовое значение для хранения предметов в корпусной мебели', 'kb', 'world:furniture/350 — справочник конструктора мебели'),
  ('obj:laminated_particleboard', 'thickness', 'толщина ламинированной древесно-стружечной плиты', 16, 1, 'мм', 'распространённое значение для деталей корпусной мебели', 'kb', 'world:furniture/350 — ГОСТ 10632-2014 «Плиты древесно-стружечные»'),
  ('obj:mdf', 'thickness', 'толщина МДФ для мебельного фасада', 16, 1, 'мм', 'типовое значение; толщину выбирают по конструкции фасада', 'kb', 'world:furniture/350 — ГОСТ 32274-2013 «Плиты древесноволокнистые»'),
  ('obj:drawer', 'width', 'ширина выдвижного ящика', 500, 1, 'мм', 'пример типового внутреннего размера; точный размер зависит от корпуса и направляющих', 'kb', 'world:furniture/350 — справочник конструктора мебели'),
  ('obj:furniture_hinge', 'opening_angle', 'угол открывания мебельной петли', 110, 1, '°', 'типовое значение чашечной петли; фактический угол зависит от модели', 'kb', 'world:furniture/350 — каталог мебельной фурнитуры'),
  ('obj:table_support', 'load', 'расчётная нагрузка на опору стола', 500, 1, 'Н', 'примерная учебная нагрузка; для изделия применяют расчёт и испытание', 'kb', 'world:furniture/350 — учебник «Технология деревообработки»');
