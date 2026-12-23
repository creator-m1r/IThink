-- Задачи уроков математики (Rita/docs/49-TEACHING.md, разделы 4 и 5): геометрия — площади прямоугольника, треугольника
-- и круга, объёмы куба, шара и цилиндра, длина окружности, теорема Пифагора.
-- key_name — понятие темы в картине мира; dir — пример урока (example) или задача ученику (practice).
-- Номера n — 1400–1599. Проверка: node Rita/tools/teach-tasks.mjs --from=1400

DELETE FROM rita_order WHERE tbl = 'teach.task' AND version = 1 AND n BETWEEN 1400 AND 1599;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('teach.task', 1, 1400, 'obj:area', 'example', 'Найди площадь прямоугольника со сторонами 5 и 8'),
  ('teach.task', 1, 1401, 'obj:area', 'example', 'Чему равна площадь прямоугольника со сторонами 12 и 4?'),
  ('teach.task', 1, 1402, 'obj:area', 'practice', 'Найди площадь прямоугольника со сторонами 6 и 9'),
  ('teach.task', 1, 1403, 'obj:area', 'practice', 'Вычисли площадь прямоугольника со сторонами 11 и 3'),
  ('teach.task', 1, 1404, 'obj:area', 'practice', 'Найди площадь прямоугольника со сторонами 7 и 15'),

  ('teach.task', 1, 1405, 'obj:area', 'example', 'Найди площадь треугольника со сторонами 3, 4 и 5'),
  ('teach.task', 1, 1406, 'obj:area', 'example', 'Чему равна площадь треугольника со сторонами 6, 8 и 10?'),
  ('teach.task', 1, 1407, 'obj:area', 'practice', 'Найди площадь треугольника со сторонами 5, 12 и 13'),
  ('teach.task', 1, 1408, 'obj:area', 'practice', 'Найди площадь треугольника со сторонами 4, 5 и 6'),
  ('teach.task', 1, 1409, 'obj:area', 'practice', 'Найди площадь треугольника со сторонами 7, 8 и 9'),

  ('teach.task', 1, 1410, 'obj:circle_area', 'example', 'Найди площадь круга радиусом 4 см'),
  ('teach.task', 1, 1411, 'obj:circle_area', 'example', 'Чему равна площадь круга радиусом 5 см?'),
  ('teach.task', 1, 1412, 'obj:circle_area', 'practice', 'Найди площадь круга радиусом 6 см'),
  ('teach.task', 1, 1413, 'obj:circle_area', 'practice', 'Вычисли площадь круга радиусом 2 см'),
  ('teach.task', 1, 1414, 'obj:circle_area', 'practice', 'Найди площадь круга радиусом 10 см'),

  ('teach.task', 1, 1415, 'obj:volume', 'example', 'Найди объём куба с длиной 3 см, шириной 3 см и высотой 3 см'),
  ('teach.task', 1, 1416, 'obj:volume', 'example', 'Куб имеет длину 4 см, ширину 4 см и высоту 4 см. Найди объём куба'),
  ('teach.task', 1, 1417, 'obj:volume', 'practice', 'Найди объём куба с длиной 5 см, шириной 5 см и высотой 5 см'),
  ('teach.task', 1, 1418, 'obj:volume', 'practice', 'Куб имеет длину 2 см, ширину 2 см и высоту 2 см. Найди объём куба'),
  ('teach.task', 1, 1419, 'obj:volume', 'practice', 'Найди объём куба с длиной 6 см, шириной 6 см и высотой 6 см'),

  ('teach.task', 1, 1420, 'obj:volume', 'example', 'Объём шара равен 4/3 * 3.14 * r в кубе. Вычисли 4/3 * 3.14 * 3 в кубе'),
  ('teach.task', 1, 1421, 'obj:volume', 'example', 'Объём шара равен 4/3 * 3.14 * r в кубе. Вычисли 4/3 * 3.14 * 2 в кубе'),
  ('teach.task', 1, 1422, 'obj:volume', 'practice', 'Объём шара равен 4/3 * 3.14 * r в кубе. Вычисли 4/3 * 3.14 * 4 в кубе'),
  ('teach.task', 1, 1423, 'obj:volume', 'practice', 'Объём шара равен 4/3 * 3.14 * r в кубе. Вычисли 4/3 * 3.14 * 5 в кубе'),

  ('teach.task', 1, 1424, 'obj:volume', 'example', 'Объём цилиндра равен 3.14 * r в квадрате * h. Вычисли 3.14 * 2 в квадрате * 5'),
  ('teach.task', 1, 1425, 'obj:volume', 'example', 'Объём цилиндра равен 3.14 * r в квадрате * h. Вычисли 3.14 * 3 в квадрате * 4'),
  ('teach.task', 1, 1426, 'obj:volume', 'practice', 'Объём цилиндра равен 3.14 * r в квадрате * h. Вычисли 3.14 * 1 в квадрате * 6'),
  ('teach.task', 1, 1427, 'obj:volume', 'practice', 'Объём цилиндра равен 3.14 * r в квадрате * h. Вычисли 3.14 * 4 в квадрате * 2'),

  ('teach.task', 1, 1428, 'obj:circle_length', 'example', 'Длина окружности равна 2 * 3.14 * r. Вычисли 2 * 3.14 * 3'),
  ('teach.task', 1, 1429, 'obj:circle_length', 'example', 'Длина окружности равна 2 * 3.14 * r. Вычисли 2 * 3.14 * 5'),
  ('teach.task', 1, 1430, 'obj:circle_length', 'practice', 'Длина окружности равна 2 * 3.14 * r. Вычисли 2 * 3.14 * 4'),
  ('teach.task', 1, 1431, 'obj:circle_length', 'practice', 'Длина окружности равна 2 * 3.14 * r. Вычисли 2 * 3.14 * 6'),

  ('teach.task', 1, 1432, 'obj:pythagorean_theorem', 'example', 'Найди гипотенузу прямоугольного треугольника с катетами 3 и 4'),
  ('teach.task', 1, 1433, 'obj:pythagorean_theorem', 'example', 'Найди гипотенузу прямоугольного треугольника с катетами 6 и 8'),
  ('teach.task', 1, 1434, 'obj:pythagorean_theorem', 'practice', 'Найди гипотенузу прямоугольного треугольника с катетами 5 и 12'),
  ('teach.task', 1, 1435, 'obj:pythagorean_theorem', 'practice', 'Найди гипотенузу прямоугольного треугольника с катетами 8 и 15'),
  ('teach.task', 1, 1436, 'obj:pythagorean_theorem', 'practice', 'Найди гипотенузу прямоугольного треугольника с катетами 9 и 12'),
  ('teach.task', 1, 1437, 'obj:pythagorean_theorem', 'practice', 'Гипотенуза 13, катет 5. Найди другой катет'),
  ('teach.task', 1, 1438, 'obj:pythagorean_theorem', 'practice', 'Гипотенуза 10, катет 6. Найди другой катет'),
  ('teach.task', 1, 1439, 'obj:pythagorean_theorem', 'example', 'Гипотенуза 5, катет 3. Найди другой катет');
