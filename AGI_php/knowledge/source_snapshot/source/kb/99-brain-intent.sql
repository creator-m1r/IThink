-- Намерение в контексте (RitaIntent, Rita/docs/53-ASPECTS.md, раздел 6, D-275r): что с предметом делают в контексте
-- (области, ситуации) ради намерения. Это не назначение предмета (used_for): лес существует не для того, чтобы его
-- считали, но в экологии лес считают — это учёт. Связь «для чего» смешивала два слоя; слой намерений их разделяет.
-- Строки — в Rita/kb/world/cross/intent/*.sql (источник — дорожка, проверка — другая дорожка или руководитель).
CREATE TABLE IF NOT EXISTS rita_intent_term (
  id       VARCHAR(30) PRIMARY KEY,
  n        INTEGER NOT NULL,
  name_ru  VARCHAR(60) NOT NULL,
  about_ru TEXT NOT NULL
);
DELETE FROM rita_intent_term;
INSERT INTO rita_intent_term (id, n, name_ru, about_ru) VALUES
  ('int:study', 1, 'учёба', 'изучить, проверить знание, исправить ошибку ученика'),
  ('int:measure', 2, 'учёт и измерение', 'сосчитать, измерить, оценить количество'),
  ('int:research', 3, 'исследование', 'узнать новое о предмете, сделать вывод'),
  ('int:use', 4, 'применение', 'использовать предмет в деле'),
  ('int:make', 5, 'изготовление', 'сделать, собрать, обработать'),
  ('int:care', 6, 'уход и сохранение', 'беречь, лечить, восстанавливать');
CREATE TABLE IF NOT EXISTS rita_intent (
  subj     VARCHAR(60) NOT NULL,
  act      VARCHAR(60) NOT NULL,
  context  VARCHAR(80) NOT NULL,          -- область (dom:…) или понятие-ситуация (obj:lesson)
  where_ru VARCHAR(80) NOT NULL,          -- как сказать контекст: «в экологии», «в учёбе»
  intent   VARCHAR(30) NOT NULL,
  example  TEXT NOT NULL,
  status   VARCHAR(12) NOT NULL DEFAULT 'kb',   -- kb | question (неясно, что имел в виду источник, — на проверку)
  source   VARCHAR(80) NOT NULL,
  PRIMARY KEY (subj, act, context, source)
);
-- Речь: «В экологии лес считают» (контекст — с заглавной уже в значении where).
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'und_with_ctx';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 514, 'kind = und_with_ctx', 'out:und_with_ctx', NULL, 'намерение в контексте', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'und_with_ctx', 1, 's:where', '', 'req', 'В экологии лес считают'),
  ('ru', 'und_with_ctx', 2, 'c:theme', 'case=acc', 'req', NULL),
  ('ru', 'und_with_ctx', 3, 's:verbs', '', 'req', NULL);
