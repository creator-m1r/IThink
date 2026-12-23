-- Противоречивые доказательства родства: Рита сообщает о сомнении, а не выбирает сторону.
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4900, 'kind = isa_conflict', 'out:isa_conflict', NULL, 'противоречивые сведения о родстве', 'human', NULL);

REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'isa_conflict', 1, 'w:В', '', 'req', NULL),
  ('ru', 'isa_conflict', 2, 'w:моей', '', 'req', NULL),
  ('ru', 'isa_conflict', 3, 'w:памяти', '', 'req', NULL),
  ('ru', 'isa_conflict', 4, 'w:противоречивые', '', 'req', NULL),
  ('ru', 'isa_conflict', 5, 'w:сведения', '', 'req', NULL),
  ('ru', 'isa_conflict', 6, 'p:.', '', 'req', NULL);

REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4901, 'kind = define_uncertain', 'out:define_uncertain', NULL, 'непроверенное определение — предположение', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'define_uncertain', 1, 'w:Возможно', '', 'req', NULL),
  ('ru', 'define_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'define_uncertain', 3, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'define_uncertain', 4, 'p:—', '', 'req', NULL),
  ('ru', 'define_uncertain', 5, 'w:это', '', 'req', NULL),
  ('ru', 'define_uncertain', 6, 'c:genus', 'case=nom mods=props', 'req', NULL);

-- Степень уверенности ответа об умении и его отрицании.
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4902, 'kind = cannot_yes', 'out:cannot_yes', NULL, 'подтверждённое исключение', 'human', NULL),
  ('speak.construction', 1, 4903, 'kind = cannot_given', 'out:cannot_given', NULL, 'исключение со слов собеседника', 'human', NULL),
  ('speak.construction', 1, 4904, 'kind = cannot_uncertain', 'out:cannot_uncertain', NULL, 'предположение об исключении', 'human', NULL),
  ('speak.construction', 1, 4905, 'kind = can_given', 'out:can_given', NULL, 'умение со слов собеседника', 'human', NULL),
  ('speak.construction', 1, 4906, 'kind = can_uncertain', 'out:can_uncertain', NULL, 'предположение об умении', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'cannot_yes', 1, 'w:Нет', '', 'req', NULL),
  ('ru', 'cannot_yes', 2, 'p:,', '', 'req', NULL),
  ('ru', 'cannot_yes', 3, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'cannot_yes', 4, 'w:не', '', 'req', NULL),
  ('ru', 'cannot_yes', 5, 'v:уметь', 'subj=theme', 'req', NULL),
  ('ru', 'cannot_yes', 6, 'x:action', 'gram=inf', 'req', NULL),
  ('ru', 'cannot_given', 1, 'w:С', '', 'req', NULL),
  ('ru', 'cannot_given', 2, 'w:твоих', '', 'req', NULL),
  ('ru', 'cannot_given', 3, 'w:слов', '', 'req', NULL),
  ('ru', 'cannot_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'cannot_given', 5, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'cannot_given', 6, 'w:не', '', 'req', NULL),
  ('ru', 'cannot_given', 7, 'v:уметь', 'subj=theme', 'req', NULL),
  ('ru', 'cannot_given', 8, 'x:action', 'gram=inf', 'req', NULL),
  ('ru', 'cannot_uncertain', 1, 'w:Возможно', '', 'req', NULL),
  ('ru', 'cannot_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'cannot_uncertain', 3, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'cannot_uncertain', 4, 'w:не', '', 'req', NULL),
  ('ru', 'cannot_uncertain', 5, 'v:уметь', 'subj=theme', 'req', NULL),
  ('ru', 'cannot_uncertain', 6, 'x:action', 'gram=inf', 'req', NULL),
  ('ru', 'can_given', 1, 'w:С', '', 'req', NULL),
  ('ru', 'can_given', 2, 'w:твоих', '', 'req', NULL),
  ('ru', 'can_given', 3, 'w:слов', '', 'req', NULL),
  ('ru', 'can_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'can_given', 5, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'can_given', 6, 'v:уметь', 'subj=theme', 'req', NULL),
  ('ru', 'can_given', 7, 'l:items', '', 'req', NULL),
  ('ru', 'can_uncertain', 1, 'w:Возможно', '', 'req', NULL),
  ('ru', 'can_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'can_uncertain', 3, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'can_uncertain', 4, 'v:уметь', 'subj=theme', 'req', NULL),
  ('ru', 'can_uncertain', 5, 'l:items', '', 'req', NULL);

REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4907, 'kind = has_part_uncertain', 'out:has_part_uncertain', NULL, 'непроверенный состав', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'has_part_uncertain', 1, 'w:Возможно', '', 'req', NULL),
  ('ru', 'has_part_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'has_part_uncertain', 3, 'w:у', '', 'req', NULL),
  ('ru', 'has_part_uncertain', 4, 'c:theme', 'case=gen', 'req', NULL),
  ('ru', 'has_part_uncertain', 5, 'w:есть', '', 'req', NULL),
  ('ru', 'has_part_uncertain', 6, 'l:items', 'case=nom num=auto', 'req', NULL);

REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4908, 'kind = count_uncertain', 'out:count_uncertain', NULL, 'число сомнительных частей', 'human', NULL);
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'count_uncertain';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'count_uncertain', 1, 'w:Возможно', '', 'req', NULL),
  ('ru', 'count_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'count_uncertain', 3, 'w:у', '', 'req', NULL),
  ('ru', 'count_uncertain', 4, 'c:theme', 'case=gen', 'req', NULL),
  ('ru', 'count_uncertain', 5, 'n:count', 'noun=part', 'req', NULL);

-- Сомнительные и сообщённые материалы, состав и назначение: та же грамматика с оговоркой об источнике.
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4909, 'kind = made_of_uncertain', 'out:made_of_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4910, 'kind = made_from_uncertain', 'out:made_from_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4911, 'kind = used_for_uncertain', 'out:used_for_uncertain', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4912, 'kind = made_of_given', 'out:made_of_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4913, 'kind = made_from_given', 'out:made_from_given', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 4914, 'kind = used_for_given', 'out:used_for_given', NULL, NULL, 'human', NULL);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('made_of_uncertain', 'made_from_uncertain', 'used_for_uncertain', 'made_of_given', 'made_from_given', 'used_for_given');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'made_of_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'made_of_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'made_from_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'made_from_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'used_for_uncertain', 1, 'w:Возможно', '', 'req', NULL), ('ru', 'used_for_uncertain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'made_of_given', 1, 'w:С', '', 'req', NULL), ('ru', 'made_of_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'made_of_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'made_of_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'made_from_given', 1, 'w:С', '', 'req', NULL), ('ru', 'made_from_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'made_from_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'made_from_given', 4, 'p:,', '', 'req', NULL),
  ('ru', 'used_for_given', 1, 'w:С', '', 'req', NULL), ('ru', 'used_for_given', 2, 'w:твоих', '', 'req', NULL), ('ru', 'used_for_given', 3, 'w:слов', '', 'req', NULL), ('ru', 'used_for_given', 4, 'p:,', '', 'req', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) SELECT lang, 'made_of_uncertain', n + 2, slot, req, need, note_ru FROM rita_construction WHERE lang = 'ru' AND id = 'made_of';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) SELECT lang, 'made_from_uncertain', n + 2, slot, req, need, note_ru FROM rita_construction WHERE lang = 'ru' AND id = 'made_from';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) SELECT lang, 'used_for_uncertain', n + 2, slot, req, need, note_ru FROM rita_construction WHERE lang = 'ru' AND id = 'used_for';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) SELECT lang, 'made_of_given', n + 4, slot, req, need, note_ru FROM rita_construction WHERE lang = 'ru' AND id = 'made_of';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) SELECT lang, 'made_from_given', n + 4, slot, req, need, note_ru FROM rita_construction WHERE lang = 'ru' AND id = 'made_from';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) SELECT lang, 'used_for_given', n + 4, slot, req, need, note_ru FROM rita_construction WHERE lang = 'ru' AND id = 'used_for';
