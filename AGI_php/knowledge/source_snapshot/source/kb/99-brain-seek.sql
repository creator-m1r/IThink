-- Поиск решения вместо «не знаю» (Rita/docs/70-SEEK-INSTEAD-OF-UNKNOWN.md, D-351r): обороты текста → вид связи.
-- key_name — связь (с суффиксом ~ — обратная: подлежащее справа), dir — оборот в тексте (строчными, с пробелами по краям,
-- если нужно отделить слово). Порядок n — длинные обороты раньше коротких (берётся первый найденный).
DELETE FROM rita_order WHERE tbl = 'seek.pattern' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('seek.pattern', 1, 1, 'part_of', 'входит в состав', 'X входит в состав Y — X часть Y'),
  ('seek.pattern', 1, 2, 'part_of', 'является частью', 'X является частью Y'),
  ('seek.pattern', 1, 3, 'has_part~', 'в состав', 'в состав Y входят X'),
  ('seek.pattern', 1, 4, 'made_of', 'изготавливают из', 'X изготавливают из M'),
  ('seek.pattern', 1, 5, 'made_of', 'изготавливается из', 'X изготавливается из M'),
  ('seek.pattern', 1, 6, 'made_of', 'делают из', 'X делают из M'),
  ('seek.pattern', 1, 7, 'made_of', 'сделан из', 'X сделан из M'),
  ('seek.pattern', 1, 8, 'made_of', 'сделана из', 'X сделана из M'),
  ('seek.pattern', 1, 9, 'made_of', 'сделано из', 'X сделано из M'),
  ('seek.pattern', 1, 10, 'has_part', 'состоит из', 'X состоит из частей'),
  ('seek.pattern', 1, 11, 'used_for', 'предназначен для', 'X предназначен для действия'),
  ('seek.pattern', 1, 28, 'used_for', 'предназначенн', 'X — изделие, предназначенное для … (причастие)'),
  ('seek.pattern', 1, 29, 'used_for', 'используемый для', 'X, используемый для …'),
  ('seek.pattern', 1, 30, 'used_for', 'используемая для', 'X, используемая для …'),
  ('seek.pattern', 1, 31, 'used_for', 'применяемый для', 'X, применяемый для …'),
  ('seek.pattern', 1, 12, 'used_for', 'предназначена для', 'X предназначена для действия'),
  ('seek.pattern', 1, 13, 'used_for', 'используется для', 'X используется для действия'),
  ('seek.pattern', 1, 14, 'used_for', 'используют для', 'X используют для действия'),
  ('seek.pattern', 1, 15, 'used_for', 'применяют для', 'X применяют для действия'),
  ('seek.pattern', 1, 16, 'used_for', 'служит для', 'X служит для действия'),
  ('seek.pattern', 1, 17, 'used_for', 'нужен для', 'X нужен для действия'),
  ('seek.pattern', 1, 18, 'used_for', 'нужна для', 'X нужна для действия'),
  ('seek.pattern', 1, 19, 'causes', 'приводит к', 'X приводит к Y — причина и следствие'),
  ('seek.pattern', 1, 20, 'causes', 'вызывает', 'X вызывает Y'),
  ('seek.pattern', 1, 21, 'has_part', 'включает', 'X включает части'),
  ('seek.pattern', 1, 22, 'has_part', 'содержит', 'X содержит части'),
  ('seek.pattern', 1, 23, 'has_part', ' имеет ', 'X имеет часть'),
  ('seek.pattern', 1, 24, 'has_part', ' есть ', 'у X есть часть'),
  ('seek.pattern', 1, 25, 'is_a', 'является', 'X является Y'),
  ('seek.pattern', 1, 26, 'is_a', 'представляет собой', 'X представляет собой Y'),
  ('seek.pattern', 1, 27, 'is_a', ' — ', 'X — Y (определение)');

-- Конец правой стороны оборота: придаточное и союзы (значения дальше — уже про другое).
DELETE FROM rita_order WHERE tbl = 'seek.stop' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('seek.stop', 1, 1, 'clause', ', котор', 'придаточное: «машина, которая …»'),
  ('seek.stop', 1, 2, 'clause', ', что', 'придаточное'),
  ('seek.stop', 1, 3, 'clause', ', где', 'придаточное места'),
  ('seek.stop', 1, 4, 'clause', ', чтобы', 'придаточное цели'),
  ('seek.stop', 1, 5, 'clause', ' потому что', 'причина — отдельный факт'),
  ('seek.stop', 1, 6, 'clause', ' так как', 'причина — отдельный факт');

-- Отглагольное имя → глагол (П-80): «перекачка жидкости» → перекачивать, «хранение» → хранить; key_name — конец имени,
-- dir — концы глагола (варианты через |). Глагол принимается, только если картина мира знает его действие.
DELETE FROM rita_order WHERE tbl = 'seek.deverbal' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('seek.deverbal', 1, 1, 'ование', 'овать', 'сортирование → сортировать'),
  ('seek.deverbal', 1, 2, 'ывание', 'ывать', 'перемешивание → перемешивать'),
  ('seek.deverbal', 1, 3, 'ивание', 'ивать', 'перекачивание → перекачивать'),
  ('seek.deverbal', 1, 4, 'ание', 'ать', 'резание → резать'),
  ('seek.deverbal', 1, 5, 'яние', 'ять', 'влияние → влиять'),
  ('seek.deverbal', 1, 6, 'ение', 'ить|ять|еть', 'хранение → хранить, измерение → измерять'),
  ('seek.deverbal', 1, 7, 'тие', 'ть', 'развитие → развить'),
  ('seek.deverbal', 1, 8, 'ка', 'ивать', 'перекачка → перекачивать (только этот конец: «начинка» → «начинить» давало ложное «чинить»)');

-- Одна связь под разными именами: вопрос точного контура (made_from) и оборот поиска (made_of) — одно и то же.
DELETE FROM rita_order WHERE tbl = 'seek.rel_alias' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('seek.rel_alias', 1, 1, 'made_from', 'made_of', 'из чего делают — материал');

-- Параметры модуля гипотез (RitaHypothesis, hypothesis.method): род должен иметь в картине мира хотя бы один другой вид
-- (E-50: точность выдачи поиска 47,9 → 62,9 %, верных потеряно 9 из 155). Связи модуля Б+ (часть, назначение, материал,
-- умение) не затрагивает.
DELETE FROM rita_order WHERE tbl = 'hypothesis.method' AND version = 1 AND key_name = 'genus_kinds';
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('hypothesis.method', 1, 1, 'genus_kinds', '1', 'род — понятие хотя бы с одним другим видом');
