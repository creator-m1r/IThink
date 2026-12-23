-- Vessel, piping loss, roughness and temperature-dependent fluid reference data.
CREATE TABLE IF NOT EXISTS rita_eng_vessel_factor (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  factor_kind   VARCHAR(32) NOT NULL,
  feature       VARCHAR(40) NOT NULL,
  value         DOUBLE NOT NULL,
  unit          VARCHAR(16) NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_local_loss (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  component    VARCHAR(40) NOT NULL,
  state        VARCHAR(32) NOT NULL,
  zeta         DOUBLE NOT NULL,
  diameter_min_mm DOUBLE NOT NULL,
  diameter_max_mm DOUBLE NOT NULL,
  standard     VARCHAR(80) NOT NULL,
  verified     INTEGER NOT NULL DEFAULT 0,
  source       VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_roughness (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  material      VARCHAR(40) NOT NULL,
  roughness_mm  DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_fluid_property (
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

REPLACE INTO rita_eng_vessel_factor
  (id, factor_kind, feature, value, unit, standard, verified, source) VALUES
  ('vessel_phi_full','weld_strength','full_control',1.00,'1','ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; сварные соединения'),
  ('vessel_phi_sample','weld_strength','sample_control',0.90,'1','ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; сварные соединения'),
  ('vessel_corrosion_steel','corrosion_rate','carbon_steel',0.10,'mm/year','ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; прибавка на коррозию'),
  ('vessel_corrosion_stainless','corrosion_rate','stainless_steel',0.02,'mm/year','ГОСТ 34233.1-2017',1,'ГОСТ 34233.1-2017; прибавка на коррозию'),
  ('vessel_head_elliptic','head_coefficient','elliptic_2_1',0.90,'1','ГОСТ 34233.2-2017',1,'ГОСТ 34233.2-2017; эллиптическое днище'),
  ('vessel_head_torispherical','head_coefficient','torispherical',1.00,'1','ГОСТ 34233.2-2017',1,'ГОСТ 34233.2-2017; отбортованное днище');

REPLACE INTO rita_eng_local_loss
  (id, component, state, zeta, diameter_min_mm, diameter_max_mm, standard, verified, source) VALUES
  ('loss_elbow_90_long','elbow_90','long_radius',0.30,10,2000,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; длинный отвод'),
  ('loss_elbow_90_short','elbow_90','short_radius',0.90,10,2000,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; короткий отвод'),
  ('loss_tee_run','tee','run',0.20,10,2000,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; тройник'),
  ('loss_tee_branch','tee','branch',1.80,10,2000,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; тройник'),
  ('loss_entry_sharp','entry','sharp',0.50,10,2000,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; вход'),
  ('loss_exit_free','exit','free',1.00,10,2000,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; выход'),
  ('loss_gate_open','gate_valve','open',0.15,10,2000,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; задвижка'),
  ('loss_globe_open','globe_valve','open',10.00,10,2000,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; вентиль'),
  ('loss_check_swing','check_valve','swing',2.50,10,2000,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; обратный клапан');

REPLACE INTO rita_eng_roughness
  (id, material, roughness_mm, standard, verified, source) VALUES
  ('roughness_steel_new','carbon_steel',0.05,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; новая стальная труба'),
  ('roughness_steel_used','carbon_steel_used',0.20,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; стальная труба после эксплуатации'),
  ('roughness_galvanized','galvanized_steel',0.15,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; оцинкованная труба'),
  ('roughness_cast_iron','cast_iron',0.26,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; чугунная труба'),
  ('roughness_stainless','stainless_steel',0.015,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; нержавеющая труба'),
  ('roughness_pe','polyethylene',0.0015,'СП 30.13330.2020',1,'Справочник гидравлических сопротивлений; полиэтиленовая труба');

REPLACE INTO rita_eng_fluid_property
  (id, fluid, property, temperature_c, value, unit, standard, verified, source) VALUES
  ('water_density_0','water','density',0,999.84,'kg/m3','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_density_20','water','density',20,998.21,'kg/m3','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_density_40','water','density',40,992.22,'kg/m3','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_density_60','water','density',60,983.20,'kg/m3','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_viscosity_0','water','dynamic_viscosity',0,1.792,'mPa.s','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_viscosity_20','water','dynamic_viscosity',20,1.002,'mPa.s','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_viscosity_40','water','dynamic_viscosity',40,0.653,'mPa.s','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('water_viscosity_60','water','dynamic_viscosity',60,0.467,'mPa.s','IAPWS IF97',1,'IAPWS IF97; вода при атмосферном давлении'),
  ('air_density_20','air','density',20,1.204,'kg/m3','ГОСТ 4401-81',1,'ГОСТ 4401-81; сухой воздух при атмосферном давлении'),
  ('air_viscosity_20','air','dynamic_viscosity',20,0.0181,'mPa.s','ГОСТ 4401-81',1,'ГОСТ 4401-81; сухой воздух при атмосферном давлении'),
  ('oil_iso_vg46_density_40','oil_iso_vg46','density',40,876.0,'kg/m3','ISO 3448',1,'ISO 3448; индустриальное масло'),
  ('oil_iso_vg46_viscosity_40','oil_iso_vg46','dynamic_viscosity',40,46.0,'mPa.s','ISO 3448',1,'ISO 3448; индустриальное масло');

CREATE INDEX IF NOT EXISTS idx_vessel_factor_pick ON rita_eng_vessel_factor (factor_kind, feature, verified);
CREATE INDEX IF NOT EXISTS idx_local_loss_pick ON rita_eng_local_loss (component, state, verified);
CREATE INDEX IF NOT EXISTS idx_roughness_pick ON rita_eng_roughness (material, verified);
CREATE INDEX IF NOT EXISTS idx_fluid_property_pick ON rita_eng_fluid_property (fluid, property, temperature_c, verified);
