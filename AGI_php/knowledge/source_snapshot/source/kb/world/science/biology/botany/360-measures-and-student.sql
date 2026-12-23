-- Ботаника: дополнительные числовые параметры и связи частей растений для учебных вопросов.
-- Метка строк — source = 'world:botany/360'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Пшеница», «Рис», «Кукуруза», «Картофель», «Подсолнечник»,
-- «Дуб», «Берёза», «Сосна», «Мхи»; учебник биологии для 6 класса, разделы о клетке и семенных растениях.

DELETE FROM rita_relation WHERE source = 'world:botany/360';
DELETE FROM rita_measure WHERE source = 'world:botany/360';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:flowering_plant', 'has_part', 'obj:fruit', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:flowering_plant', 'has_part', 'obj:seed', NULL, 3, 'kb', 'world:botany/360', 'kb'),
  ('obj:apple_tree', 'has_part', 'obj:fruit', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:apple_tree', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:pear', 'has_part', 'obj:fruit', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:pear', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:plum', 'has_part', 'obj:fruit', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:plum', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:raspberry', 'has_part', 'obj:fruit', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:raspberry', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:strawberry', 'has_part', 'obj:fruit', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:strawberry', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:grape', 'has_part', 'obj:fruit', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:grape', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:flax', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:flax', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:clover', 'has_part', 'obj:flower', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:clover', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:linden', 'has_part', 'obj:flower', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:linden', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:maple', 'has_part', 'obj:flower', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:maple', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb'),
  ('obj:aspen', 'has_part', 'obj:flower', NULL, 1, 'kb', 'world:botany/360', 'kb'),
  ('obj:aspen', 'has_part', 'obj:seed', NULL, 2, 'kb', 'world:botany/360', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:wheat', 'chromosome_number', 'число хромосом', 42, 1, 'шт', 'у мягкой пшеницы; число относится к диплоидному набору клеток', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Пшеница»'),
  ('obj:rice', 'chromosome_number', 'число хромосом', 24, 1, 'шт', 'у культурного риса в диплоидном наборе клеток', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Рис»'),
  ('obj:corn', 'chromosome_number', 'число хромосом', 20, 1, 'шт', 'у кукурузы в диплоидном наборе клеток', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Кукуруза»'),
  ('obj:potato', 'chromosome_number', 'число хромосом', 48, 1, 'шт', 'у культурного картофеля в диплоидном наборе клеток', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Картофель»'),
  ('obj:potato', 'water_content', 'доля воды в клубне', 75, 1, '%', 'примерное значение для свежего клубня; зависит от сорта и условий выращивания', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Картофель»'),
  ('obj:sunflower', 'height', 'высота взрослого растения', 3, 1, 'м', 'примерное значение для культурного подсолнечника; зависит от сорта', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Подсолнечник»'),
  ('obj:sunflower', 'inflorescence_diameter', 'диаметр соцветия', 30, 1, 'см', 'примерное значение для крупного соцветия культурного подсолнечника', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Подсолнечник»'),
  ('obj:oak', 'height', 'высота взрослого дерева', 40, 1, 'м', 'примерно для дуба черешчатого; зависит от возраста и условий', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Дуб»'),
  ('obj:birch', 'height', 'высота взрослого дерева', 25, 1, 'м', 'примерно для берёзы повислой; зависит от вида и условий', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Берёза»'),
  ('obj:pine', 'cone_length', 'длина шишки', 6, 1, 'см', 'примерно для шишки сосны обыкновенной; зависит от вида', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Сосна»'),
  ('obj:moss', 'spore_capsule_height', 'высота коробочки со спорами', 5, 1, 'мм', 'примерное значение для обычных листостебельных мхов', 'kb', 'world:botany/360 — Большая российская энциклопедия, статья «Мхи»'),
  ('obj:leaf', 'stomata_density', 'плотность устьиц', 100, 1, 'шт/мм²', 'приблизительное значение для листа наземного растения; зависит от вида и стороны листа', 'kb', 'world:botany/360 — учебник биологии для 6 класса, раздел об устьицах');
