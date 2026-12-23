-- Коэффициенты расчёта сосудов и аппаратов (дорожка c, f6-1-2): обечайки, днища, вакуум, штуцеры (ГОСТ 34233).
-- Устойчивость обечайки при наружном давлении (ГОСТ 34233.1-2017, раздел 8):
--   p_упр = K_у·E·((s−c)/D)²·((s−c)/l_эф),  l_эф = min(l, K_l·D).
-- Допускаемое напряжение [σ] = min(σ_в/n_в, σ_т/n_т) — запасы n_т, n_в по роду материала (ГОСТ 34233.1-2017).
-- Диаметр отверстия без укрепления d_0 = K_n·sqrt(D·(s−c)) (ГОСТ 34233.3-2017).
-- Числа справочные, принимаются после std-verify; в код они не вписаны.
CREATE TABLE IF NOT EXISTS rita_eng_vessel_stability (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  factor_kind   VARCHAR(32) NOT NULL,
  feature       VARCHAR(40) NOT NULL,
  value         DOUBLE NOT NULL,
  unit          VARCHAR(16) NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(200) NOT NULL
);

REPLACE INTO rita_eng_vessel_stability
  (id, factor_kind, feature, value, unit, standard, verified, source) VALUES
  ('vessel_stab_k','buckling_coefficient','smooth_shell',18.0,'1','ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; устойчивость цилиндрической обечайки при наружном давлении'),
  ('vessel_stab_l','length_over_d_max','smooth_shell',4.0,'1','ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; переход к длинной оболочке при наружном давлении'),
  ('vessel_cone_angle','cone_half_angle','conical',30.0,'deg','ГОСТ 34233.2-2017',1,'ГОСТ 34233.2-2017; коническое днище с углом при вершине 60 градусов (полуугол 30)');

CREATE TABLE IF NOT EXISTS rita_eng_vessel_stress (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  material_category VARCHAR(32) NOT NULL,
  safety_kind   VARCHAR(16) NOT NULL,
  value         DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(200) NOT NULL
);

REPLACE INTO rita_eng_vessel_stress
  (id, material_category, safety_kind, value, standard, verified, source) VALUES
  ('vessel_ny_carbon','carbon_steel','yield',1.5,'ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; запас по пределу текучести, углеродистая сталь'),
  ('vessel_nu_carbon','carbon_steel','ultimate',2.4,'ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; запас по пределу прочности, углеродистая сталь'),
  ('vessel_ny_alloy','alloy_steel','yield',1.5,'ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; запас по пределу текучести, низколегированная сталь'),
  ('vessel_nu_alloy','alloy_steel','ultimate',2.4,'ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; запас по пределу прочности, низколегированная сталь'),
  ('vessel_ny_stainless','stainless','yield',1.3,'ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; запас по пределу текучести, аустенитная сталь'),
  ('vessel_nu_stainless','stainless','ultimate',2.1,'ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; запас по пределу прочности, аустенитная сталь');

CREATE TABLE IF NOT EXISTS rita_eng_nozzle_factor (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  factor_kind   VARCHAR(32) NOT NULL,
  feature       VARCHAR(40) NOT NULL,
  value         DOUBLE NOT NULL,
  unit          VARCHAR(16) NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(200) NOT NULL
);

REPLACE INTO rita_eng_nozzle_factor
  (id, factor_kind, feature, value, unit, standard, verified, source) VALUES
  ('nozzle_d0','d0_coefficient','single_hole',2.0,'1','ГОСТ 34233.3-2017',1,'ГОСТ 34233.3-2017; одиночное отверстие без укрепления d_0 = K_n·sqrt(D·s)');

CREATE INDEX IF NOT EXISTS idx_vessel_stability_pick ON rita_eng_vessel_stability (factor_kind, feature, verified);
CREATE INDEX IF NOT EXISTS idx_vessel_stress_pick ON rita_eng_vessel_stress (material_category, safety_kind, verified);
CREATE INDEX IF NOT EXISTS idx_nozzle_factor_pick ON rita_eng_nozzle_factor (factor_kind, feature, verified);
