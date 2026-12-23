-- Contract tables for functional synthesis. Seed rows are maintained by the engineering catalogue files.
CREATE TABLE IF NOT EXISTS rita_eng_principle (
  func_id VARCHAR(50) NOT NULL, n INTEGER NOT NULL, law_or_proc VARCHAR(60) NOT NULL,
  carrier_concept VARCHAR(60) NOT NULL, applicability VARCHAR(200) NOT NULL DEFAULT '',
  efficiency_typ DOUBLE NOT NULL DEFAULT 0.85, pros_ru TEXT NOT NULL, cons_ru TEXT NOT NULL,
  source VARCHAR(80) NOT NULL, PRIMARY KEY (func_id, n)
);

CREATE TABLE IF NOT EXISTS rita_eng_repair_topology (
  id VARCHAR(50) NOT NULL PRIMARY KEY, failure_kind VARCHAR(40) NOT NULL,
  guard_cond VARCHAR(160) NOT NULL DEFAULT '', op_code VARCHAR(40) NOT NULL,
  params_json TEXT NOT NULL, why_ru TEXT NOT NULL, source VARCHAR(80) NOT NULL
);

-- The effect catalogue is the physical-principle source and is loaded earlier in the KB.
INSERT INTO rita_eng_principle (func_id, n, law_or_proc, carrier_concept, applicability, efficiency_typ, pros_ru, cons_ru, source)
SELECT func_id, n, law_or_proc, carrier_concept, applicability, 0.85, limits_ru, limits_ru, source
FROM rita_eng_effect e
WHERE NOT EXISTS (
  SELECT 1 FROM rita_eng_principle p WHERE p.func_id = e.func_id AND p.n = e.n
);

CREATE INDEX IF NOT EXISTS idx_eng_principle_func ON rita_eng_principle (func_id, n);
CREATE INDEX IF NOT EXISTS idx_eng_principle_law ON rita_eng_principle (law_or_proc, carrier_concept);
