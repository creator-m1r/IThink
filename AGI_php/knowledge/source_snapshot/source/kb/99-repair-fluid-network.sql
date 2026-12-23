-- Fluid-network and heat-transfer reference data for RitaFlowThermalSolver.
-- Tables feeding the hydraulic/thermal solver: pump margins, physical constants and fluid property curves.
CREATE TABLE IF NOT EXISTS rita_eng_flow_factor (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  factor_kind   VARCHAR(32) NOT NULL,
  feature       VARCHAR(40) NOT NULL,
  value         DOUBLE NOT NULL,
  unit          VARCHAR(16) NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_fluid_curve (
  id            VARCHAR(100) NOT NULL PRIMARY KEY,
  fluid         VARCHAR(32) NOT NULL,
  property      VARCHAR(24) NOT NULL,
  temperature_c DOUBLE NOT NULL,
  value         DOUBLE NOT NULL,
  unit          VARCHAR(16) NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(160) NOT NULL
);

REPLACE INTO rita_eng_flow_factor
  (id, factor_kind, feature, value, unit, standard, verified, source) VALUES
  ('flow_npsh_margin_min','npsh_margin_min','pump_suction',0.50,'m','ГОСТ 6134-2019',1,'ГОСТ 6134-2019; запас на кавитацию не менее 0,5 м'),
  ('flow_atmosphere','atmosphere_pa','standard',101325,'Pa','ГОСТ 8.417-2002',1,'ГОСТ 8.417-2002; нормальное атмосферное давление'),
  ('flow_gravity','gravity','standard',9.80665,'m/s2','ГОСТ 8.417-2002',1,'ГОСТ 8.417-2002; ускорение свободного падения');

REPLACE INTO rita_eng_fluid_curve
  (id, fluid, property, temperature_c, value, unit, standard, verified, source) VALUES
  ('water_vapor_20','water','vapor_pressure',20,2339,'Pa','IAPWS IF97',1,'IAPWS IF97; давление насыщенного пара воды'),
  ('water_vapor_40','water','vapor_pressure',40,7384,'Pa','IAPWS IF97',1,'IAPWS IF97; давление насыщенного пара воды'),
  ('water_vapor_60','water','vapor_pressure',60,19946,'Pa','IAPWS IF97',1,'IAPWS IF97; давление насыщенного пара воды'),
  ('water_vapor_80','water','vapor_pressure',80,47373,'Pa','IAPWS IF97',1,'IAPWS IF97; давление насыщенного пара воды'),
  ('water_vapor_100','water','vapor_pressure',100,101325,'Pa','IAPWS IF97',1,'IAPWS IF97; давление насыщенного пара воды'),
  ('water_density_80','water','density',80,971.79,'kg/m3','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_density_100','water','density',100,958.35,'kg/m3','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_viscosity_80','water','dynamic_viscosity',80,0.355,'mPa.s','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_viscosity_100','water','dynamic_viscosity',100,0.282,'mPa.s','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_cp_20','water','specific_heat',20,4182,'J/(kg.K)','IAPWS IF97',1,'IAPWS IF97; удельная теплоёмкость воды'),
  ('water_cp_60','water','specific_heat',60,4185,'J/(kg.K)','IAPWS IF97',1,'IAPWS IF97; удельная теплоёмкость воды'),
  ('air_cp_20','air','specific_heat',20,1005,'J/(kg.K)','ГОСТ 4401-81',1,'ГОСТ 4401-81; удельная теплоёмкость сухого воздуха'),
  ('oil_iso_vg46_cp_40','oil_iso_vg46','specific_heat',40,1900,'J/(kg.K)','ISO 3448',1,'ISO 3448; удельная теплоёмкость индустриального масла'),
  ('oil_iso_vg46_density_60','oil_iso_vg46','density',60,860.0,'kg/m3','ISO 3448',1,'ISO 3448; индустриальное масло'),
  ('oil_iso_vg46_viscosity_60','oil_iso_vg46','dynamic_viscosity',60,24.0,'mPa.s','ISO 3448',1,'ISO 3448; индустриальное масло');
