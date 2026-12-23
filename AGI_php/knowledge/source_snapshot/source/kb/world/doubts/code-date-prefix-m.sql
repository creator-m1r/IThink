-- Сомнение о широкой основе словаря компетенции программирования; метка по имени файла.
DELETE FROM rita_doubt WHERE source = 'world:doubts/code-date-prefix-m';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:code:date-prefix', 'rule', 'rc_code_word:дат/field/date', 'Широкая основа совпадает с началом других слов, включая название прибора; её точные формы заменяют общее правило.', 'quarantined', 'Rita/kb/doubts/quarantine/code-date-prefix.sql.off', 'словарь компетенции программирования: дата как поле', 'open', NULL, 'm', '2026-11-14', 'world:doubts/code-date-prefix-m');
