-- Сомнения дорожки литературы, найденные при проверке прежних данных.
DELETE FROM rita_doubt WHERE source = 'world:doubts/literature';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:literature:inherited-genus-220', 'genus', 'кульминация и эпиграф (world:literature/220)', 'Вопросы о новых понятиях получают «деталь» для кульминации и «текст» для эпиграфа вместо записанных родов «часть» и «литературный приём».', 'kept', 'Rita/kb/world/culture/literature/220-composition-forms.sql; probes-220.json с todo', 'наследование сути и показ рода', 'open', NULL, 'literature', '2026-11-02', 'world:doubts/literature');
