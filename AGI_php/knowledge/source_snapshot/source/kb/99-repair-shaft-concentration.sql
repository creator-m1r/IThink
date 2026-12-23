-- Fatigue reference for shafts (lane c, f3-3-3): sensitivity to cycle asymmetry per ГОСТ 25.504-82.
-- Effective concentration factors, scale factor and surface factor live in rita_eng_factor_curve
-- (99-eng-knowledge-shaft-joint.sql); here is only psi_sigma, psi_tau. Values are accepted only after std-verify.
CREATE TABLE IF NOT EXISTS rita_eng_asymmetry (
  id                VARCHAR(80) NOT NULL PRIMARY KEY,
  material_category VARCHAR(24) NOT NULL,
  psi_sigma         DOUBLE NOT NULL,
  psi_tau           DOUBLE NOT NULL,
  standard          VARCHAR(80) NOT NULL,
  verified          INTEGER NOT NULL DEFAULT 0,
  source            VARCHAR(160) NOT NULL
);

REPLACE INTO rita_eng_asymmetry
  (id, material_category, psi_sigma, psi_tau, standard, verified, source) VALUES
  ('psi_carbon_steel','carbon_steel',0.10,0.05,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; справочная чувствительность к асимметрии'),
  ('psi_alloy_steel','alloy_steel',0.15,0.075,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; справочная чувствительность к асимметрии'),
  ('psi_stainless','stainless',0.15,0.075,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; справочная чувствительность к асимметрии'),
  ('psi_cast_iron','cast_iron',0.05,0.025,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; справочная чувствительность к асимметрии'),
  ('psi_copper','copper',0.10,0.05,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; справочная чувствительность к асимметрии'),
  ('psi_alu','alu',0.10,0.05,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; справочная чувствительность к асимметрии'),
  ('psi_polymer','polymer',0.05,0.025,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; справочная чувствительность к асимметрии');

CREATE INDEX IF NOT EXISTS idx_asymmetry_pick
  ON rita_eng_asymmetry (material_category, verified);
