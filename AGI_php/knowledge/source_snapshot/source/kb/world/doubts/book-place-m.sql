-- Сомнения, найденные раскладкой знаний из книг по картине мира (D-664m, E-314m).
DELETE FROM rita_doubt WHERE source = 'world:doubts/book-place-m';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:book-place:notion-genetics', 'data', 'rita_domain_member dom:science.biology.genetics obj:notion', 'Понятие (obj:notion) состоит только в области генетики (world:genetics/330), поэтому знания учебников логики о понятиях раскладывались в генетику; по смыслу понятие — область логики и философии (dom:science.philosophy или своя область логики).', 'kept', 'Rita/kb/world/science/biology/genetics', 'принадлежность понятия к области', 'open', NULL, 'm', '2026-11-28', 'world:doubts/book-place-m');
