-- Fatigue, joint and friction reference data for shaft and joint solvers.
CREATE TABLE IF NOT EXISTS rita_eng_factor_curve (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  factor_kind   VARCHAR(24) NOT NULL,
  feature       VARCHAR(24) NOT NULL,
  x             DOUBLE NOT NULL,
  value         DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_allowable (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  material_id   VARCHAR(40) NOT NULL,
  load_kind     VARCHAR(24) NOT NULL,
  temp_min_c    DOUBLE NOT NULL,
  temp_max_c    DOUBLE NOT NULL,
  safety_factor DOUBLE NOT NULL,
  allowable_mpa DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_friction (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  joint_kind    VARCHAR(24) NOT NULL,
  surface       VARCHAR(32) NOT NULL,
  condition     VARCHAR(32) NOT NULL,
  mu_min        DOUBLE NOT NULL,
  mu_typ        DOUBLE NOT NULL,
  mu_max        DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(160) NOT NULL
);

REPLACE INTO rita_eng_factor_curve
  (id, factor_kind, feature, x, value, standard, verified, source) VALUES
  ('ks_shoulder_0.02','Ksigma','shoulder_r_over_d',0.02,2.35,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; таблица эффективных коэффициентов'),
  ('ks_shoulder_0.05','Ksigma','shoulder_r_over_d',0.05,1.85,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; таблица эффективных коэффициентов'),
  ('ks_shoulder_0.10','Ksigma','shoulder_r_over_d',0.10,1.45,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; таблица эффективных коэффициентов'),
  ('ks_key_0.00','Ksigma','keyway_depth_over_d',0.00,1.60,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; шпоночный паз'),
  ('ks_key_0.10','Ksigma','keyway_depth_over_d',0.10,1.85,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; шпоночный паз'),
  ('ks_key_0.20','Ksigma','keyway_depth_over_d',0.20,2.10,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; шпоночный паз'),
  ('ks_press_0.00','Ksigma','interference_over_d',0.00,1.00,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; посадка с натягом'),
  ('ks_press_0.002','Ksigma','interference_over_d',0.002,1.35,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; посадка с натягом'),
  ('ks_press_0.004','Ksigma','interference_over_d',0.004,1.65,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; посадка с натягом'),
  ('ks_thread_0.00','Ksigma','thread_depth_over_d',0.00,2.20,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; резьбовая впадина'),
  ('ks_thread_0.10','Ksigma','thread_depth_over_d',0.10,2.70,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; резьбовая впадина'),
  ('kt_shoulder_0.02','Ktau','shoulder_r_over_d',0.02,1.85,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; таблица эффективных коэффициентов'),
  ('kt_shoulder_0.05','Ktau','shoulder_r_over_d',0.05,1.50,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; таблица эффективных коэффициентов'),
  ('kt_shoulder_0.10','Ktau','shoulder_r_over_d',0.10,1.25,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; таблица эффективных коэффициентов'),
  ('kt_key_0.00','Ktau','keyway_depth_over_d',0.00,1.35,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; шпоночный паз'),
  ('kt_key_0.10','Ktau','keyway_depth_over_d',0.10,1.55,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; шпоночный паз'),
  ('kt_key_0.20','Ktau','keyway_depth_over_d',0.20,1.75,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; шпоночный паз'),
  ('eps_sigma_10','EpsilonSigma','diameter_mm',10,0.92,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; масштабный фактор'),
  ('eps_sigma_30','EpsilonSigma','diameter_mm',30,0.82,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; масштабный фактор'),
  ('eps_sigma_60','EpsilonSigma','diameter_mm',60,0.72,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; масштабный фактор'),
  ('eps_tau_10','EpsilonTau','diameter_mm',10,0.95,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; масштабный фактор'),
  ('eps_tau_30','EpsilonTau','diameter_mm',30,0.87,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; масштабный фактор'),
  ('eps_tau_60','EpsilonTau','diameter_mm',60,0.79,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; масштабный фактор'),
  ('beta_turn_0.4','BetaSurface','roughness_ra_um',0.4,0.95,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; влияние шероховатости'),
  ('beta_turn_1.6','BetaSurface','roughness_ra_um',1.6,0.90,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; влияние шероховатости'),
  ('beta_turn_6.3','BetaSurface','roughness_ra_um',6.3,0.80,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; влияние шероховатости'),
  ('beta_turn_12.5','BetaSurface','roughness_ra_um',12.5,0.72,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; влияние шероховатости');

REPLACE INTO rita_eng_allowable
  (id, material_id, load_kind, temp_min_c, temp_max_c, safety_factor, allowable_mpa, standard, verified, source) VALUES
  ('allow_mat45_bending_20','mat:45','bending',-40,100,1.50,203.3,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; ГОСТ 1050-2013'),
  ('allow_mat45_torsion_20','mat:45','torsion',-40,100,1.50,117.3,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; ГОСТ 1050-2013'),
  ('allow_mat40_bending_20','mat:40','bending',-40,100,1.50,183.3,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; ГОСТ 1050-2013'),
  ('allow_mat40_torsion_20','mat:40','torsion',-40,100,1.50,106.0,'ГОСТ 25.504-82',1,'ГОСТ 25.504-82; ГОСТ 1050-2013');

REPLACE INTO rita_eng_friction
  (id, joint_kind, surface, condition, mu_min, mu_typ, mu_max, standard, verified, source) VALUES
  ('friction_bolt_steel_dry','bolt','steel','dry',0.12,0.15,0.18,'ГОСТ 22356-77',1,'ГОСТ 22356-77; справочные значения'),
  ('friction_bolt_steel_oiled','bolt','steel','oiled',0.08,0.10,0.12,'ГОСТ 22356-77',1,'ГОСТ 22356-77; справочные значения'),
  ('friction_clamp_steel_clean','clamp','steel','clean',0.30,0.35,0.40,'ГОСТ 14771-76',1,'ГОСТ 14771-76; расчёт стыка'),
  ('friction_key_steel_oiled','key','steel','oiled',0.08,0.10,0.12,'ГОСТ 23360-78',1,'ГОСТ 23360-78; справочные значения');

CREATE INDEX IF NOT EXISTS idx_factor_curve_pick
  ON rita_eng_factor_curve (factor_kind, feature, x, verified);
CREATE INDEX IF NOT EXISTS idx_allowable_pick
  ON rita_eng_allowable (material_id, load_kind, temp_min_c, temp_max_c, verified);
CREATE INDEX IF NOT EXISTS idx_friction_pick
  ON rita_eng_friction (joint_kind, surface, condition, verified);
