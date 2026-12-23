-- Поля понятий: форма ответа с сохранением степени уверенности источника.
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4915, 'kind = field_eats_uncertain', 'out:field_eats_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4916, 'kind = field_uses_tool_uncertain', 'out:field_uses_tool_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4917, 'kind = field_works_in_uncertain', 'out:field_works_in_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4918, 'kind = field_works_in_na_uncertain', 'out:field_works_in_na_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4919, 'kind = field_made_from_uncertain', 'out:field_made_from_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4920, 'kind = field_eats_given', 'out:field_eats_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4921, 'kind = field_uses_tool_given', 'out:field_uses_tool_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4922, 'kind = field_works_in_given', 'out:field_works_in_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4923, 'kind = field_works_in_na_given', 'out:field_works_in_na_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4924, 'kind = field_made_from_given', 'out:field_made_from_given', NULL, NULL, 'human', NULL);

DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('field_eats_uncertain', 'field_uses_tool_uncertain', 'field_works_in_uncertain', 'field_works_in_na_uncertain', 'field_made_from_uncertain', 'field_eats_given', 'field_uses_tool_given', 'field_works_in_given', 'field_works_in_na_given', 'field_made_from_given');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'field_eats_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'field_eats_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'field_uses_tool_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'field_uses_tool_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'field_works_in_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'field_works_in_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'field_works_in_na_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'field_works_in_na_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'field_made_from_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'field_made_from_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'field_eats_given', 1, 'w:С', '', 'req', NULL), ('ru', 'field_eats_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'field_eats_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'field_eats_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'field_uses_tool_given', 1, 'w:С', '', 'req', NULL), ('ru', 'field_uses_tool_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'field_uses_tool_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'field_uses_tool_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'field_works_in_given', 1, 'w:С', '', 'req', NULL), ('ru', 'field_works_in_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'field_works_in_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'field_works_in_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'field_works_in_na_given', 1, 'w:С', '', 'req', NULL), ('ru', 'field_works_in_na_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'field_works_in_na_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'field_works_in_na_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'field_made_from_given', 1, 'w:С', '', 'req', NULL), ('ru', 'field_made_from_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'field_made_from_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'field_made_from_given', 4, 'p:,', '', 'req', NULL);

REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru)
SELECT lang, CASE id WHEN 'field_eats' THEN 'field_eats_uncertain' WHEN 'field_uses_tool' THEN 'field_uses_tool_uncertain' WHEN 'field_works_in' THEN 'field_works_in_uncertain' WHEN 'field_works_in_na' THEN 'field_works_in_na_uncertain' ELSE 'field_made_from_uncertain' END,
       n + 2, slot, REPLACE(req, ' cap', ''), need, note_ru
FROM rita_construction WHERE lang = 'ru' AND id IN ('field_eats', 'field_uses_tool', 'field_works_in', 'field_works_in_na', 'field_made_from');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru)
SELECT lang, CASE id WHEN 'field_eats' THEN 'field_eats_given' WHEN 'field_uses_tool' THEN 'field_uses_tool_given' WHEN 'field_works_in' THEN 'field_works_in_given' WHEN 'field_works_in_na' THEN 'field_works_in_na_given' ELSE 'field_made_from_given' END,
       n + 4, slot, REPLACE(req, ' cap', ''), need, note_ru
FROM rita_construction WHERE lang = 'ru' AND id IN ('field_eats', 'field_uses_tool', 'field_works_in', 'field_works_in_na', 'field_made_from');
