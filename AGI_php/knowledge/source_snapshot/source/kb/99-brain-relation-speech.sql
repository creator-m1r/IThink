-- Вопросы и ответы по связям базы связей (D-304r, гипотеза В-9, Rita/docs/65): «Частью чего является X?», «Что нужно X?»,
-- «Что даёт X?», «В чём измеряют X?». До этой записи такие вопросы уходили в «что такое X» — связи part_of, needs, gives,
-- measured_in из дорожек lk1–lk6 до ответа не доходили (замер: 8 % проб базы связей верны). Код — общий обработчик связей
-- (RitaThinkQuery, case can/has_part/…); здесь — маршруты и фразы. Метка строк — имя файла.

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n IN (134, 135, 136, 137, 138);
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (160, 161, 162, 163);
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 134, 'verb = являться and lemmas = часть', 'out:part_of', NULL, 'частью чего является жёлудь? — целое, в которое входит', 'human', NULL),
  ('think.query', 1, 135, 'qword = q:what and lemmas = нужно and has(dat) and not has(goal)', 'out:needs', NULL, 'что нужно гнезду? — что нужно понятию', 'human', NULL),
  ('think.query', 1, 136, 'qword = q:what and verb = давать and has(subj) and not has(dat)', 'out:gives', NULL, 'что даёт образование? — что даёт понятие', 'human', NULL),
  ('think.query', 1, 137, 'verb = измерять and qprep = в', 'out:measured_in', NULL, 'в чём измеряют солёность? — единица величины', 'human', NULL),
  ('think.query', 1, 138, 'verb = являться and qword = q:what and not lemmas = часть', 'out:is_what', NULL, 'чем является фехтование? — род (вид чего), иначе — целое', 'human', NULL),
  ('speak.construction', 1, 160, 'kind = part_of', 'out:part_of', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 161, 'kind = needs', 'out:needs', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 162, 'kind = gives', 'out:gives', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 163, 'kind = is_kind', 'out:is_kind', NULL, NULL, 'human', NULL);

DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('part_of', 'needs', 'gives', 'is_kind');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'part_of', 1, 'c:theme', 'case=nom cap', 'req', 'Жёлудь является частью дуба'),
  ('ru', 'part_of', 2, 'w:является', '', 'req', NULL),
  ('ru', 'part_of', 3, 'w:частью', '', 'req', NULL),
  ('ru', 'part_of', 4, 'l:items', 'case=gen', 'req', NULL),
  ('ru', 'needs', 1, 'c:theme', 'case=dat cap', 'req', 'Слушателю нужна музыка'),
  ('ru', 'needs', 2, 's:need', '', 'req', NULL),
  ('ru', 'needs', 3, 'l:items', 'case=nom num=auto', 'req', NULL),
  ('ru', 'gives', 1, 'c:theme', 'case=nom cap', 'req', 'Образование даёт знание'),
  ('ru', 'gives', 2, 'w:даёт', '', 'req', NULL),
  ('ru', 'gives', 3, 'l:items', 'case=acc', 'req', NULL),
  ('ru', 'is_kind', 1, 'c:theme', 'case=nom cap', 'req', 'Фехтование является видом спорта'),
  ('ru', 'is_kind', 2, 'w:является', '', 'req', NULL),
  ('ru', 'is_kind', 3, 'w:видом', '', 'req', NULL),
  ('ru', 'is_kind', 4, 'l:items', 'case=gen', 'req', NULL);
