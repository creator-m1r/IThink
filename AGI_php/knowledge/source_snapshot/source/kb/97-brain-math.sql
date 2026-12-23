-- Математика Риты (Rita/docs/25-MIND.md, раздел 4.15; D-222a): числа словами, действия словами, уравнения первой
-- степени и текстовые задачи с опорой на картину мира (Rita/brain/competences/math/RitaMathMind.php). Строки ветвлений — с
-- последней цифрой исполнителя 2 (Алиса, tools/integrate/executors.json).
DELETE FROM rita_branch WHERE version = 1 AND ((tbl = 'think.query' AND n = 32) OR (tbl = 'speak.construction' AND n IN (482, 492, 502)));
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('math_result', 'math_how', 'math_missing');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 32, 'has(math)', 'out:math', NULL, 'сколько будет семь умножить на восемь? у Маши было 5 яблок, она отдала 2 — сколько осталось? — математика', 'human', NULL),
  ('speak.construction', 1, 482, 'kind = math_result', 'out:math_result', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 492, 'kind = math_how', 'out:math_how', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 502, 'kind = math_missing', 'out:math_missing', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'math_result', 1, 's:answer', 'cap', 'req', 'Осталось 3 яблока'),
  ('ru', 'math_how', 1, 'w:Решение', '', 'req', 'Решение: 5 − 2 = 3'),
  ('ru', 'math_how', 2, 'p::', '', 'req', NULL),
  ('ru', 'math_how', 3, 's:steps', '', 'req', NULL),
  ('ru', 'math_missing', 1, 's:text', 'cap', 'req', 'Мне не хватает знания: сколько лап у курицы');

-- Синонимы частей для счёта по строению: «нога» у животного — лапа, у мебели — ножка.
DELETE FROM rita_order WHERE tbl = 'math.part_alias' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('math.part_alias', 1, 12, 'нога', 'obj:paw', 'сколько ног у кошки — по лапам'),
  ('math.part_alias', 1, 22, 'нога', 'obj:leg', 'сколько ног у стола — по ножкам'),
  ('math.part_alias', 1, 32, 'ножка', 'obj:leg', NULL),
  ('math.part_alias', 1, 42, 'лапа', 'obj:paw', NULL);

-- Краткие формы «равный» в вопросах («Чему равна сумма…?») — слова словаря: иначе разбор исправлял «равна» в «рана».
REPLACE INTO rita_lemma (lemma, pos, paradigm, stem, gender, anim, aspect, trans, note_ru) VALUES
  ('равен', 'ADV', 'indecl', '', NULL, NULL, NULL, NULL, 'краткая форма «равный»'),
  ('равна', 'ADV', 'indecl', '', NULL, NULL, NULL, NULL, 'краткая форма «равный»'),
  ('равно', 'ADV', 'indecl', '', NULL, NULL, NULL, NULL, 'краткая форма «равный»'),
  ('равны', 'ADV', 'indecl', '', NULL, NULL, NULL, NULL, 'краткая форма «равный»');
