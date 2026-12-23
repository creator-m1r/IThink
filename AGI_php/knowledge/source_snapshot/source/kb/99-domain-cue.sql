-- Рита: маркеры областей для RitaLogic::domainCues.
-- Встроенный набор в PHP работает без таблицы; строки ниже расширяют.

CREATE TABLE IF NOT EXISTS rita_domain_cue (
  id         VARCHAR(40) PRIMARY KEY,
  domain     VARCHAR(24) NOT NULL,   -- cad math code science talk …
  cue        VARCHAR(64) NOT NULL,   -- подстрока в нормализованном тексте
  status     VARCHAR(12) NOT NULL DEFAULT 'verified',
  note_ru    TEXT
);

REPLACE INTO rita_domain_cue (id, domain, cue, status, note_ru) VALUES
  ('dc_cad_fillet',  'cad', 'скругление',  'verified', 'САПР'),
  ('dc_cad_chamfer', 'cad', 'фаска',       'verified', 'САПР'),
  ('dc_cad_extrude', 'cad', 'выдавливание','verified', 'САПР'),
  ('dc_cad_sketch',  'cad', 'эскиз',       'verified', 'САПР'),
  ('dc_cad_eskd',    'cad', 'ескд',        'verified', 'стандарт'),
  ('dc_math_eq',     'math', 'уравнение',  'verified', 'математика'),
  ('dc_math_int',    'math', 'интеграл',   'verified', 'математика'),
  ('dc_code_fn',     'code', 'function',   'verified', 'код'),
  ('dc_code_php',    'code', '<?php',      'verified', 'код'),
  ('dc_sci_mol',     'science', 'молекула','verified', 'наука'),
  ('dc_talk_hi',     'talk', 'привет',     'verified', 'разговор');
