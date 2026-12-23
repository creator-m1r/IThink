-- Data contract for prototype readiness and reviews (Rita/docs/79-GENERATIVE-PROTOTYPING.md, sections 10-11).
-- The PHP modules keep the order of checks; thresholds, labels and structural genera live here.

CREATE TABLE IF NOT EXISTS rita_proto_readiness_rule (
  key_name VARCHAR(60) NOT NULL PRIMARY KEY,
  num DOUBLE NOT NULL,
  text_value VARCHAR(120) NOT NULL DEFAULT '',
  title_ru VARCHAR(180) NOT NULL,
  source VARCHAR(80) NOT NULL
);

REPLACE INTO rita_proto_readiness_rule (key_name, num, text_value, title_ru, source) VALUES
  ('min_confirmed_share', 0.8, '', 'минимальная доля подтверждённых и почти подтверждённых значений', 'kb:99-proto-readiness'),
  ('max_saturation_new_share', 0.1, '', 'максимальная доля нового материала в очередном круге', 'kb:99-proto-readiness'),
  ('required_source_kinds', 4, '', 'число опрошенных видов источников', 'kb:99-proto-readiness'),
  ('review_period_days', 30, '', 'срок повторного пересмотра в днях', 'kb:99-proto-readiness'),
  ('structural_part_genus', 0, 'obj:part', 'структурный род частей в сигнатуре роли', 'kb:99-proto-readiness');

CREATE TABLE IF NOT EXISTS rita_proto_dossier (
  dossier_id VARCHAR(80) NOT NULL PRIMARY KEY,
  prototype_id VARCHAR(80) NOT NULL,
  payload TEXT NOT NULL,
  created_at INTEGER NOT NULL,
  source VARCHAR(80) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_proto_review (
  review_id VARCHAR(80) NOT NULL PRIMARY KEY,
  prototype_id VARCHAR(80) NOT NULL,
  assessor VARCHAR(120) NOT NULL,
  reviewed_at INTEGER NOT NULL,
  novelty DOUBLE,
  integrity DOUBLE,
  usefulness DOUBLE,
  surprise DOUBLE,
  verdict VARCHAR(40) NOT NULL,
  payload TEXT NOT NULL,
  source VARCHAR(80) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_proto_recheck (
  recheck_id VARCHAR(80) NOT NULL PRIMARY KEY,
  prototype_id VARCHAR(80) NOT NULL,
  reason VARCHAR(80) NOT NULL,
  due_at INTEGER NOT NULL,
  status VARCHAR(24) NOT NULL,
  payload TEXT NOT NULL,
  source VARCHAR(80) NOT NULL
);
