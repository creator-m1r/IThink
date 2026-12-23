-- Сомнение дорожки динамики dabs.
DELETE FROM rita_doubt WHERE source = 'world:doubts/dabs';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dabs:melting-address', 'contradiction', 'proc:melting', 'Задание сообщает, что адрес уже есть и его нужно только дополнить, но поиск по Rita/kb не нашёл объявления процесса; адрес создан в файле темы вместе со связями и состояниями.', 'kept', 'Rita/kb/world/dynamics/dabs/20-dabs.sql, rita_process', 'связь количественного процесса с абстрактной схемой', 'open', NULL, 'dabs', '2026-11-03', 'world:doubts/dabs');
