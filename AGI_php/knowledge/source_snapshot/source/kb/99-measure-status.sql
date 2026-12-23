-- Оговорки для численных значений и их сравнений; основные конструкции остаются в базе речи.
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4925, 'kind = measure_value_uncertain', 'out:measure_value_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4926, 'kind = measure_compare_uncertain', 'out:measure_compare_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4927, 'kind = measure_equal_uncertain', 'out:measure_equal_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4928, 'kind = measure_value_given', 'out:measure_value_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4929, 'kind = measure_compare_given', 'out:measure_compare_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4930, 'kind = measure_equal_given', 'out:measure_equal_given', NULL, NULL, 'human', NULL);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('measure_value_uncertain', 'measure_compare_uncertain', 'measure_equal_uncertain', 'measure_value_given', 'measure_compare_given', 'measure_equal_given');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'measure_value_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'measure_value_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'measure_compare_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'measure_compare_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'measure_equal_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'measure_equal_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'measure_value_given', 1, 'w:С', '', 'req', NULL), ('ru', 'measure_value_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'measure_value_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'measure_value_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'measure_compare_given', 1, 'w:С', '', 'req', NULL), ('ru', 'measure_compare_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'measure_compare_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'measure_compare_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'measure_equal_given', 1, 'w:С', '', 'req', NULL), ('ru', 'measure_equal_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'measure_equal_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'measure_equal_given', 4, 'p:,', '', 'req', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru)
SELECT lang, CASE id WHEN 'measure_value' THEN 'measure_value_uncertain' WHEN 'measure_compare' THEN 'measure_compare_uncertain' ELSE 'measure_equal_uncertain' END,
       n + 2, slot, REPLACE(REPLACE(req, ' cap', ''), 'cap', ''), need, note_ru
FROM rita_construction WHERE lang = 'ru' AND id IN ('measure_value', 'measure_compare', 'measure_equal');

-- Единица названа, но не опознана или относится к другой величине.
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4937, 'kind = calc_unit_unknown', 'out:calc_unit_unknown', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4938, 'kind = calc_unit_incompatible', 'out:calc_unit_incompatible', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'calc_unit_unknown', 1, 'w:Не', '', 'req', NULL),
  ('ru', 'calc_unit_unknown', 2, 'w:знаю', '', 'req', NULL),
  ('ru', 'calc_unit_unknown', 3, 'w:единицу', '', 'req', NULL),
  ('ru', 'calc_unit_unknown', 4, 's:unit', '', 'req', NULL),
  ('ru', 'calc_unit_incompatible', 1, 'w:Единица', '', 'req', NULL),
  ('ru', 'calc_unit_incompatible', 2, 's:unit', '', 'req', NULL),
  ('ru', 'calc_unit_incompatible', 3, 'w:не', '', 'req', NULL),
  ('ru', 'calc_unit_incompatible', 4, 'w:подходит', '', 'req', NULL),
  ('ru', 'calc_unit_incompatible', 5, 'w:для', '', 'req', NULL),
  ('ru', 'calc_unit_incompatible', 6, 'w:этой', '', 'req', NULL),
  ('ru', 'calc_unit_incompatible', 7, 'w:величины', '', 'req', NULL);

-- Статус констант и допущений в вычислениях по законам.
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4931, 'kind = calc_result_uncertain', 'out:calc_result_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4932, 'kind = calc_how_uncertain', 'out:calc_how_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4933, 'kind = calc_const_uncertain', 'out:calc_const_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4934, 'kind = calc_result_given', 'out:calc_result_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4935, 'kind = calc_how_given', 'out:calc_how_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4936, 'kind = calc_const_given', 'out:calc_const_given', NULL, NULL, 'human', NULL);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('calc_result_uncertain', 'calc_how_uncertain', 'calc_const_uncertain', 'calc_result_given', 'calc_how_given', 'calc_const_given');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'calc_result_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'calc_result_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'calc_how_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'calc_how_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'calc_const_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'calc_const_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'calc_result_given', 1, 'w:С', '', 'req', NULL), ('ru', 'calc_result_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'calc_result_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'calc_result_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'calc_how_given', 1, 'w:С', '', 'req', NULL), ('ru', 'calc_how_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'calc_how_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'calc_how_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'calc_const_given', 1, 'w:С', '', 'req', NULL), ('ru', 'calc_const_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'calc_const_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'calc_const_given', 4, 'p:,', '', 'req', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru)
SELECT lang, CASE id WHEN 'calc_result' THEN 'calc_result_uncertain' WHEN 'calc_how' THEN 'calc_how_uncertain' ELSE 'calc_const_uncertain' END,
       n + 2, slot, REPLACE(REPLACE(req, ' cap', ''), 'cap', ''), need, note_ru
FROM rita_construction WHERE lang = 'ru' AND id IN ('calc_result', 'calc_how', 'calc_const') AND (id <> 'calc_const' OR n <= 4);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru)
SELECT lang, CASE id WHEN 'calc_result' THEN 'calc_result_given' WHEN 'calc_how' THEN 'calc_how_given' ELSE 'calc_const_given' END,
       n + 4, slot, REPLACE(REPLACE(req, ' cap', ''), 'cap', ''), need, note_ru
FROM rita_construction WHERE lang = 'ru' AND id IN ('calc_result', 'calc_how', 'calc_const') AND (id <> 'calc_const' OR n <= 4);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru)
SELECT lang, CASE id WHEN 'measure_value' THEN 'measure_value_given' WHEN 'measure_compare' THEN 'measure_compare_given' ELSE 'measure_equal_given' END,
       n + 4, slot, REPLACE(REPLACE(req, ' cap', ''), 'cap', ''), need, note_ru
FROM rita_construction WHERE lang = 'ru' AND id IN ('measure_value', 'measure_compare', 'measure_equal');
