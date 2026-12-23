-- Сомнение дорожки city-270: будущие даты в истории города.
DELETE FROM rita_doubt WHERE source = 'world:doubts/lw-city';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:city:future-history-270', 'data', 'rita_history 2027–2032', 'Записи описывают запланированные городские события, а не завершённые исторические факты.', 'kept', 'Rita/kb/world/society/city/270-city-measures-history.sql', 'история области', 'open', 'Требуется решение владельца о допустимости будущих дат в rita_history.', 'lw-city', '2026-11-10', 'world:doubts/lw-city');
