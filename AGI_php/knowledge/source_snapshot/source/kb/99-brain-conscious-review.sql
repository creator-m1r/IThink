-- Сравнение представленных отчётов: служебная память сеанса, без автоматической активации изменений.
CREATE TABLE IF NOT EXISTS rita_conscious_review (
  session_id VARCHAR(40) NOT NULL,
  review_id VARCHAR(32) NOT NULL,
  state VARCHAR(16) NOT NULL,
  baseline TEXT NOT NULL,
  candidate TEXT NOT NULL,
  result TEXT,
  created_at INTEGER NOT NULL,
  finished_cycle INTEGER,
  PRIMARY KEY (session_id, review_id)
);
