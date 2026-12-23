-- Рита: мышление над увиденным (Rita/docs/26-VISION.md) — таблицы ветвлений формы, цвета и величины над признаками
-- объектов сцены rita-vision-scene/1 (Rita/js/rita-see.mjs), маршрут и конструкции речи. Признаки — целые: доли ×100
-- (circularity 92 — круглость 0,92), corners и holes — числа, h — тон 0…359, s и v — 0…100.
-- Данные зрения отдельно от картины мира: формы ссылаются на понятия геометрии (obj:disk, obj:square…), которыми
-- владеет ветвь математики.

DELETE FROM rita_branch WHERE version = 1 AND tbl IN ('see.shape', 'see.color', 'see.size');
DELETE FROM rita_branch_active WHERE tbl IN ('see.shape', 'see.color', 'see.size');

REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  -- Форма: от особых случаев к общим; «иначе» — фигура.
  ('see.shape', 1, 10, 'holes > 0 and circularity >= 85', 'out:lex:кольцо', NULL, 'круглое с отверстием', 'human', NULL),
  ('see.shape', 1, 20, 'elongation >= 600 or aspect >= 600', 'out:lex:полоса', NULL, 'очень вытянутое — полоса, линия', 'human', NULL),
  ('see.shape', 1, 30, 'circularity >= 88 and aspect <= 115', 'out:obj:disk', NULL, 'круглость высокая, стороны равны — круг', 'human', NULL),
  ('see.shape', 1, 40, 'circularity >= 78 and aspect > 115 and corners >= 6', 'out:lex:овал', NULL, 'гладкое вытянутое — овал', 'human', NULL),
  ('see.shape', 1, 50, 'corners = 3 and convexity >= 90', 'out:obj:triangle', NULL, 'три угла', 'human', NULL),
  ('see.shape', 1, 60, 'corners = 4 and extent >= 85 and aspect <= 115', 'out:obj:square', NULL, 'четыре угла, рамка заполнена, стороны равны', 'human', NULL),
  ('see.shape', 1, 70, 'corners = 4 and extent >= 85', 'out:obj:rectangle', NULL, 'четыре угла, рамка заполнена', 'human', NULL),
  ('see.shape', 1, 80, 'corners >= 4 and corners <= 10 and convexity >= 90', 'out:obj:polygon', NULL, 'выпуклая с углами — многоугольник', 'human', NULL),
  ('see.shape', 1, 999, '*', 'out:obj:geometric_figure', NULL, 'иначе — фигура сложной формы', 'human', NULL),
  -- Цвет по тону, насыщенности и яркости.
  ('see.color', 1, 10, 'v < 22', 'out:чёрный', NULL, 'тёмное', 'human', NULL),
  ('see.color', 1, 20, 's < 15 and v >= 85', 'out:белый', NULL, NULL, 'human', NULL),
  ('see.color', 1, 30, 's < 15', 'out:серый', NULL, NULL, 'human', NULL),
  ('see.color', 1, 40, 'h >= 15 and h < 45 and v < 60', 'out:коричневый', NULL, 'тёмно-оранжевое', 'human', NULL),
  ('see.color', 1, 50, 'h < 15 or h >= 345', 'out:красный', NULL, NULL, 'human', NULL),
  ('see.color', 1, 60, 'h < 45', 'out:оранжевый', NULL, NULL, 'human', NULL),
  ('see.color', 1, 70, 'h < 70', 'out:жёлтый', NULL, NULL, 'human', NULL),
  ('see.color', 1, 80, 'h < 165', 'out:зелёный', NULL, NULL, 'human', NULL),
  ('see.color', 1, 90, 'h < 200', 'out:голубой', NULL, NULL, 'human', NULL),
  ('see.color', 1, 100, 'h < 260', 'out:синий', NULL, NULL, 'human', NULL),
  ('see.color', 1, 110, 'h < 300', 'out:фиолетовый', NULL, NULL, 'human', NULL),
  ('see.color', 1, 999, '*', 'out:розовый', NULL, NULL, 'human', NULL),
  -- Величина по доле кадра, %.
  ('see.size', 1, 10, 'share >= 20', 'out:большой', NULL, 'занимает пятую часть кадра и больше', 'human', NULL),
  ('see.size', 1, 20, 'share < 2', 'out:маленький', NULL, NULL, 'human', NULL),
  ('see.size', 1, 999, '*', 'out:none', NULL, 'иначе — без слова величины', 'human', NULL);

REPLACE INTO rita_branch_active (tbl, version) VALUES ('see.shape', 1), ('see.color', 1), ('see.size', 1);

-- Речь: что видно, где что, самое большое и на что похоже.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 400 AND 409;
DELETE FROM rita_construction WHERE lang = 'ru' AND id LIKE 'see\_%' ESCAPE '\';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 400, 'kind = see_list', 'out:see_list', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 401, 'kind = see_in', 'out:see_in', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 402, 'kind = see_on', 'out:see_on', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 403, 'kind = see_left', 'out:see_left', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 404, 'kind = see_above', 'out:see_above', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 405, 'kind = see_biggest', 'out:see_biggest', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 406, 'kind = see_like', 'out:see_like', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 407, 'kind = see_nothing', 'out:see_nothing', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'see_list', 1, 'w:На', '', 'req', 'На изображении — красный круг, синий прямоугольник и зелёный треугольник'),
  ('ru', 'see_list', 2, 'x:изображение', 'gram=prep_sg', 'req', NULL),
  ('ru', 'see_list', 3, 'p:—', '', 'req', NULL),
  ('ru', 'see_list', 4, 's:list', '', 'req', NULL),
  ('ru', 'see_in', 1, 's:a', 'cap', 'req', 'Жёлтый круг — внутри синего прямоугольника'),
  ('ru', 'see_in', 2, 'p:—', '', 'req', NULL),
  ('ru', 'see_in', 3, 'w:внутри', '', 'req', NULL),
  ('ru', 'see_in', 4, 's:b', '', 'req', NULL),
  ('ru', 'see_on', 1, 's:a', 'cap', 'req', 'Красный круг лежит на синем прямоугольнике'),
  ('ru', 'see_on', 2, 'w:лежит', '', 'req', NULL),
  ('ru', 'see_on', 3, 'w:на', '', 'req', NULL),
  ('ru', 'see_on', 4, 's:b', '', 'req', NULL),
  ('ru', 'see_left', 1, 's:a', 'cap', 'req', 'Красный круг — слева от синего прямоугольника'),
  ('ru', 'see_left', 2, 'p:—', '', 'req', NULL),
  ('ru', 'see_left', 3, 'w:слева', '', 'req', NULL),
  ('ru', 'see_left', 4, 'w:от', '', 'req', NULL),
  ('ru', 'see_left', 5, 's:b', '', 'req', NULL),
  ('ru', 'see_above', 1, 's:a', 'cap', 'req', 'Синий прямоугольник — над чёрным кольцом'),
  ('ru', 'see_above', 2, 'p:—', '', 'req', NULL),
  ('ru', 'see_above', 3, 'w:над', '', 'req', NULL),
  ('ru', 'see_above', 4, 's:b', '', 'req', NULL),
  ('ru', 'see_biggest', 1, 'w:Самое', '', 'req', 'Самое большое — синий прямоугольник: 300 × 200 мм'),
  ('ru', 'see_biggest', 2, 'w:большое', '', 'req', NULL),
  ('ru', 'see_biggest', 3, 'p:—', '', 'req', NULL),
  ('ru', 'see_biggest', 4, 's:a', '', 'req', NULL),
  ('ru', 'see_biggest', 5, 'p::', '', 'opt', NULL),
  ('ru', 'see_biggest', 6, 's:dims', '', 'opt', NULL),
  ('ru', 'see_like', 1, 'w:По', '', 'req', 'По размеру синий прямоугольник похож на книгу'),
  ('ru', 'see_like', 2, 'w:размеру', '', 'req', NULL),
  ('ru', 'see_like', 3, 's:a', '', 'req', NULL),
  ('ru', 'see_like', 4, 'w:похож', '', 'req', NULL),
  ('ru', 'see_like', 5, 'w:на', '', 'req', NULL),
  ('ru', 'see_like', 6, 'c:like', 'case=acc', 'req', NULL),
  ('ru', 'see_nothing', 1, 'w:На', '', 'req', 'На изображении я не вижу отдельных предметов: фон ровный'),
  ('ru', 'see_nothing', 2, 'x:изображение', 'gram=prep_sg', 'req', NULL),
  ('ru', 'see_nothing', 3, 'w:я', '', 'req', NULL),
  ('ru', 'see_nothing', 4, 'w:не', '', 'req', NULL),
  ('ru', 'see_nothing', 5, 'w:вижу', '', 'req', NULL),
  ('ru', 'see_nothing', 6, 'w:отдельных', '', 'req', NULL),
  ('ru', 'see_nothing', 7, 'x:предмет', 'gram=gen_pl', 'req', NULL);

-- «Голубой» — ударное окончание: словарь строит «голубой».
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('голубой', 'nom_sg_m', 'голубой', 'see'),
  ('голубой', 'acc_sg_m', 'голубой', 'see');

-- Маршрут: к реплике приложена сцена (vision = new) или увиденное помнится с прошлых реплик (vision = old).
-- Вопросы «где …?» и «что в …?» об увиденном отвечает сцена смысла — объекты кадра записаны в неё.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n IN (35, 36, 37);
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 35, 'vision = new and see_ask = yes', 'out:see', NULL, 'что на изображении? что ты видишь?', 'human', NULL),
  ('think.query', 1, 36, 'vision = new and qword = none and words <= 2', 'out:see', NULL, 'смотри, вот — к снимку без вопроса', 'human', NULL),
  ('think.query', 1, 37, 'vision = old and see_ask = yes', 'out:see', NULL, 'что было на изображении? — по запомненному', 'human', NULL);

DELETE FROM rita_order WHERE tbl = 'see.words' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('see.words', 1, 1, 'изображение', 'asc', 'что на изображении'),
  ('see.words', 1, 2, 'картинка', 'asc', NULL),
  ('see.words', 1, 3, 'фото', 'asc', NULL),
  ('see.words', 1, 4, 'фотография', 'asc', NULL),
  ('see.words', 1, 5, 'снимок', 'asc', NULL),
  ('see.words', 1, 6, 'кадр', 'asc', NULL),
  ('see.words', 1, 7, 'рисунок', 'asc', NULL),
  ('see.words', 1, 8, 'видеть', 'asc', 'что ты видишь'),
  ('see.words', 1, 9, 'увидеть', 'asc', NULL);


-- «Внутри синего прямоугольника — маленький жёлтый круг»: что находится у объекта кадра.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 408;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'see_at';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 408, 'kind = see_at', 'out:see_at', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'see_at', 1, 's:place', 'cap', 'req', 'В синем прямоугольнике — маленький жёлтый круг'),
  ('ru', 'see_at', 2, 'p:—', '', 'req', NULL),
  ('ru', 'see_at', 3, 's:items', '', 'req', NULL);
