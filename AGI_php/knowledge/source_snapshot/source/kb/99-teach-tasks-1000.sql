-- Задачи уроков математики (Rita/docs/49-TEACHING.md, разделы 4 и 5): арифметика, дроби, проценты, степени, корни.
-- key_name — понятие темы в картине мира; dir — пример урока (example) или задача ученику (practice).
-- Номера n — 1000–1199. Проверка: node Rita/tools/teach-tasks.mjs --from=1000

DELETE FROM rita_order WHERE tbl = 'teach.task' AND version = 1 AND n BETWEEN 1000 AND 1199;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('teach.task', 1, 1000, 'obj:addition', 'example', 'Вычисли 48 + 37'),
  ('teach.task', 1, 1001, 'obj:addition', 'example', 'Вычисли 126 + 74'),
  ('teach.task', 1, 1002, 'obj:addition', 'practice', 'Вычисли 56 + 29'),
  ('teach.task', 1, 1003, 'obj:addition', 'practice', 'Вычисли 87 + 68'),
  ('teach.task', 1, 1004, 'obj:addition', 'practice', 'К 35 прибавить 47'),

  ('teach.task', 1, 1005, 'obj:subtraction', 'example', 'Вычисли 94 - 37'),
  ('teach.task', 1, 1006, 'obj:subtraction', 'example', 'Из 100 вычесть 43'),
  ('teach.task', 1, 1007, 'obj:subtraction', 'practice', 'Вычисли 83 - 46'),
  ('teach.task', 1, 1008, 'obj:subtraction', 'practice', 'Из 70 вычесть 28'),
  ('teach.task', 1, 1009, 'obj:subtraction', 'practice', 'Вычисли 152 - 67'),

  ('teach.task', 1, 1010, 'obj:multiplication', 'example', 'Вычисли 7 * 8'),
  ('teach.task', 1, 1011, 'obj:multiplication', 'example', 'Найди произведение 6 и 9'),
  ('teach.task', 1, 1012, 'obj:multiplication', 'practice', 'Вычисли 12 * 11'),
  ('teach.task', 1, 1013, 'obj:multiplication', 'practice', 'Вычисли 15 * 6'),
  ('teach.task', 1, 1014, 'obj:multiplication', 'practice', 'Найди произведение 7 и 14'),

  ('teach.task', 1, 1015, 'obj:division', 'example', 'Вычисли 144 : 12'),
  ('teach.task', 1, 1016, 'obj:division', 'example', 'Найди частное 72 и 8'),
  ('teach.task', 1, 1017, 'obj:division', 'practice', 'Вычисли 156 : 13'),
  ('teach.task', 1, 1018, 'obj:division', 'practice', 'Вычисли 96 : 8'),
  ('teach.task', 1, 1019, 'obj:division', 'practice', 'Найди частное 84 и 7'),

  ('teach.task', 1, 1020, 'obj:fraction', 'example', 'Вычисли 1/2 + 1/3'),
  ('teach.task', 1, 1021, 'obj:fraction', 'example', 'Вычисли 3/4 - 1/4'),
  ('teach.task', 1, 1022, 'obj:fraction', 'practice', 'Вычисли 1/3 + 1/6'),
  ('teach.task', 1, 1023, 'obj:fraction', 'practice', 'Вычисли 2/3 * 3/5'),
  ('teach.task', 1, 1024, 'obj:fraction', 'practice', 'Вычисли (3/4) : (1/4)'),
  ('teach.task', 1, 1025, 'obj:fraction', 'practice', 'Вычисли 5/6 - 1/3'),

  ('teach.task', 1, 1026, 'obj:percent', 'example', 'Найди 15% от 200'),
  ('teach.task', 1, 1027, 'obj:percent', 'example', 'Найди 20% от 150'),
  ('teach.task', 1, 1028, 'obj:percent', 'practice', 'Найди 25% от 80'),
  ('teach.task', 1, 1029, 'obj:percent', 'practice', 'Найди 12% от 250'),
  ('teach.task', 1, 1030, 'obj:percent', 'practice', 'Найди 40% от 75'),
  ('teach.task', 1, 1031, 'obj:percent', 'practice', 'Найди 8% от 125'),

  ('teach.task', 1, 1032, 'obj:degree', 'example', 'Вычисли 2 в квадрате'),
  ('teach.task', 1, 1033, 'obj:degree', 'example', 'Вычисли 3 в кубе'),
  ('teach.task', 1, 1034, 'obj:degree', 'practice', 'Вычисли 5 в квадрате'),
  ('teach.task', 1, 1035, 'obj:degree', 'practice', 'Вычисли 2^10'),
  ('teach.task', 1, 1036, 'obj:degree', 'practice', 'Найди квадрат числа 7'),
  ('teach.task', 1, 1037, 'obj:degree', 'practice', 'Вычисли 4 в кубе'),

  ('teach.task', 1, 1038, 'obj:square_root', 'example', 'Вычисли корень из 81'),
  ('teach.task', 1, 1039, 'obj:square_root', 'example', 'Вычисли корень из 144'),
  ('teach.task', 1, 1040, 'obj:square_root', 'practice', 'Вычисли корень из 49'),
  ('teach.task', 1, 1041, 'obj:square_root', 'practice', 'Вычисли корень из 121'),
  ('teach.task', 1, 1042, 'obj:square_root', 'practice', 'Найди квадратный корень из 169');
