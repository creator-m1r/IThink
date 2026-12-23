-- Задачи уроков математики (Rita/docs/49-TEACHING.md, разделы 4 и 5): уравнения, системы, неравенства, пропорции.
-- key_name — понятие темы в картине мира; dir — пример урока (example) или задача ученику (practice).
-- Номера n — 1200–1399. Проверка: node Rita/tools/teach-tasks.mjs --from=1200

DELETE FROM rita_order WHERE tbl = 'teach.task' AND version = 1 AND n BETWEEN 1200 AND 1399;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('teach.task', 1, 1200, 'obj:equation', 'example', 'Реши уравнение 5x+7=32'),
  ('teach.task', 1, 1201, 'obj:equation', 'example', 'Реши уравнение 4x-9=15'),
  ('teach.task', 1, 1202, 'obj:equation', 'example', 'Реши уравнение 7x+2=30'),
  ('teach.task', 1, 1203, 'obj:equation', 'practice', 'Реши уравнение 3x+8=26'),
  ('teach.task', 1, 1204, 'obj:equation', 'practice', 'Реши уравнение 6x-5=31'),
  ('teach.task', 1, 1205, 'obj:equation', 'practice', 'Реши уравнение 2x+9=25'),
  ('teach.task', 1, 1206, 'obj:equation', 'practice', 'Реши уравнение 9x-4=50'),
  ('teach.task', 1, 1207, 'obj:equation', 'practice', 'Реши уравнение 8x+3=43'),

  ('teach.task', 1, 1208, 'obj:equation', 'example', 'Реши уравнение x^2-6x+8=0'),
  ('teach.task', 1, 1209, 'obj:equation', 'example', 'Реши уравнение x^2-9=0'),
  ('teach.task', 1, 1210, 'obj:equation', 'example', 'Реши уравнение x^2+3x-10=0'),
  ('teach.task', 1, 1211, 'obj:equation', 'practice', 'Реши уравнение x^2-4x-5=0'),
  ('teach.task', 1, 1212, 'obj:equation', 'practice', 'Реши уравнение x^2-10x+21=0'),
  ('teach.task', 1, 1213, 'obj:equation', 'practice', 'Реши уравнение 2x^2-8=0'),
  ('teach.task', 1, 1214, 'obj:equation', 'practice', 'Реши уравнение x^2-5x=0'),
  ('teach.task', 1, 1215, 'obj:equation', 'practice', 'Реши уравнение x^2+2x-15=0'),

  ('teach.task', 1, 1216, 'obj:algebra', 'example', 'Реши систему x+y=7, x-y=3'),
  ('teach.task', 1, 1217, 'obj:algebra', 'example', 'Реши систему x+y=10, x-y=4'),
  ('teach.task', 1, 1218, 'obj:algebra', 'example', 'Реши систему 2x+y=11, x-y=1'),
  ('teach.task', 1, 1219, 'obj:algebra', 'practice', 'Реши систему x+2y=8, x-y=2'),
  ('teach.task', 1, 1220, 'obj:algebra', 'practice', 'Реши систему 3x+y=14, x+y=6'),
  ('teach.task', 1, 1221, 'obj:algebra', 'practice', 'Реши систему x+y=9, 2x-y=3'),
  ('teach.task', 1, 1222, 'obj:algebra', 'practice', 'Реши систему x+3y=10, x-y=2'),

  ('teach.task', 1, 1223, 'obj:equation', 'example', 'Реши неравенство 3x+2>8'),
  ('teach.task', 1, 1224, 'obj:equation', 'example', 'Реши неравенство 5x-4<11'),
  ('teach.task', 1, 1225, 'obj:equation', 'example', 'Реши неравенство 2x+7>13'),
  ('teach.task', 1, 1226, 'obj:equation', 'practice', 'Реши неравенство 4x-3<9'),
  ('teach.task', 1, 1227, 'obj:equation', 'practice', 'Реши неравенство -2x+5>1'),
  ('teach.task', 1, 1228, 'obj:equation', 'practice', 'Реши неравенство 6x+1>19'),
  ('teach.task', 1, 1229, 'obj:equation', 'practice', 'Реши неравенство x^2-4<0'),
  ('teach.task', 1, 1230, 'obj:equation', 'practice', 'Реши неравенство x^2-9>0'),

  ('teach.task', 1, 1231, 'obj:proportion', 'example', 'Реши пропорцию 3/5 = x/10'),
  ('teach.task', 1, 1232, 'obj:proportion', 'example', 'Реши пропорцию 2/7 = x/14'),
  ('teach.task', 1, 1233, 'obj:proportion', 'example', 'Реши пропорцию 5/8 = x/16'),
  ('teach.task', 1, 1234, 'obj:proportion', 'practice', 'Реши пропорцию 4/3 = 12/x'),
  ('teach.task', 1, 1235, 'obj:proportion', 'practice', 'Реши пропорцию x/6 = 5/15'),
  ('teach.task', 1, 1236, 'obj:proportion', 'practice', 'Реши пропорцию 7/9 = x/18'),
  ('teach.task', 1, 1237, 'obj:proportion', 'practice', 'Реши пропорцию 3/4 = x/12'),
  ('teach.task', 1, 1238, 'obj:proportion', 'practice', 'Реши пропорцию 8/5 = 16/x');
