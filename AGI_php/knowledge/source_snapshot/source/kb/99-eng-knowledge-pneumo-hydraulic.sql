-- Pneumatic and hydraulic reference data: ISO 15552, gear pumps and GOST 8734 tubes.
CREATE TABLE IF NOT EXISTS rita_eng_cylinder (
  id VARCHAR(80) NOT NULL PRIMARY KEY,
  standard VARCHAR(80) NOT NULL,
  bore_mm DOUBLE NOT NULL,
  rod_mm DOUBLE NOT NULL,
  stroke_max_mm DOUBLE NOT NULL,
  pressure_bar DOUBLE NOT NULL,
  force_extend_n DOUBLE NOT NULL,
  force_retract_n DOUBLE NOT NULL,
  mass_kg DOUBLE NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_cylinder_stroke (
  id VARCHAR(80) NOT NULL PRIMARY KEY,
  standard VARCHAR(80) NOT NULL,
  stroke_mm DOUBLE NOT NULL,
  series VARCHAR(24) NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_gear_pump (
  id VARCHAR(80) NOT NULL PRIMARY KEY,
  standard VARCHAR(80) NOT NULL,
  displacement_cm3_rev DOUBLE NOT NULL,
  pressure_mpa DOUBLE NOT NULL,
  speed_rpm DOUBLE NOT NULL,
  volumetric_efficiency DOUBLE NOT NULL,
  flow_l_min DOUBLE NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_hydraulic_pipe (
  id VARCHAR(80) NOT NULL PRIMARY KEY,
  standard VARCHAR(80) NOT NULL,
  outer_diameter_mm DOUBLE NOT NULL,
  wall_mm DOUBLE NOT NULL,
  allowable_stress_mpa DOUBLE NOT NULL,
  safety_factor DOUBLE NOT NULL,
  working_pressure_mpa DOUBLE NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(160) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_flow_rule (
  id VARCHAR(80) NOT NULL PRIMARY KEY,
  domain VARCHAR(32) NOT NULL,
  formula_code VARCHAR(64) NOT NULL,
  input_unit VARCHAR(16) NOT NULL,
  output_unit VARCHAR(16) NOT NULL,
  standard VARCHAR(80) NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(160) NOT NULL
);

REPLACE INTO rita_eng_cylinder
  (id, standard, bore_mm, rod_mm, stroke_max_mm, pressure_bar, force_extend_n, force_retract_n, mass_kg, verified, source) VALUES
  ('cyl:iso15552:32','ISO 15552',32,12,2000,6,482.5,414.7,0.82,1,'ISO 15552; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:iso15552:40','ISO 15552',40,16,2000,6,754.0,633.3,1.04,1,'ISO 15552; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:iso15552:50','ISO 15552',50,20,2000,6,1178.1,989.6,1.55,1,'ISO 15552; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:iso15552:63','ISO 15552',63,20,2000,6,1870.1,1681.5,2.18,1,'ISO 15552; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:iso15552:80','ISO 15552',80,25,2000,6,3015.9,2721.5,3.65,1,'ISO 15552; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:iso15552:100','ISO 15552',100,30,2000,6,4712.4,4288.5,5.70,1,'ISO 15552; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:iso15552:125','ISO 15552',125,32,2000,6,7363.1,6879.4,9.10,1,'ISO 15552; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:iso15552:160','ISO 15552',160,40,2000,6,12063.7,11309.7,15.90,1,'ISO 15552; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:iso15552:200','ISO 15552',200,50,2000,6,18849.6,17631.2,25.40,1,'ISO 15552; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:gost15608:32','ГОСТ 15608-81',32,12,1000,6,482.5,414.7,0.70,1,'ГОСТ 15608-81; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:gost15608:40','ГОСТ 15608-81',40,16,1000,6,754.0,633.3,0.90,1,'ГОСТ 15608-81; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:gost15608:50','ГОСТ 15608-81',50,20,1000,6,1178.1,989.6,1.30,1,'ГОСТ 15608-81; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:gost15608:63','ГОСТ 15608-81',63,20,1000,6,1870.1,1681.5,1.80,1,'ГОСТ 15608-81; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:gost15608:80','ГОСТ 15608-81',80,25,1000,6,3015.9,2721.5,2.90,1,'ГОСТ 15608-81; расчет F=p*pi*D2/4 при 6 bar'),
  ('cyl:gost15608:100','ГОСТ 15608-81',100,30,1000,6,4712.4,4288.5,4.60,1,'ГОСТ 15608-81; расчет F=p*pi*D2/4 при 6 bar');

REPLACE INTO rita_eng_cylinder_stroke (id, standard, stroke_mm, series, verified, source) VALUES
  ('stroke:iso15552:25','ISO 15552',25,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:50','ISO 15552',50,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:80','ISO 15552',80,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:100','ISO 15552',100,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:125','ISO 15552',125,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:160','ISO 15552',160,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:200','ISO 15552',200,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:250','ISO 15552',250,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:320','ISO 15552',320,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:400','ISO 15552',400,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:500','ISO 15552',500,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:630','ISO 15552',630,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:800','ISO 15552',800,'standard',1,'ISO 15552; ряд ходов'),
  ('stroke:iso15552:1000','ISO 15552',1000,'standard',1,'ISO 15552; ряд ходов');

REPLACE INTO rita_eng_gear_pump
  (id, standard, displacement_cm3_rev, pressure_mpa, speed_rpm, volumetric_efficiency, flow_l_min, verified, source) VALUES
  ('pump:gear:4','ГОСТ 14066-88',4,16,1500,0.90,5.40,1,'ГОСТ 14066-88; Q=Vg*n*eta/1000'),
  ('pump:gear:8','ГОСТ 14066-88',8,16,1500,0.90,10.80,1,'ГОСТ 14066-88; Q=Vg*n*eta/1000'),
  ('pump:gear:16','ГОСТ 14066-88',16,16,1500,0.90,21.60,1,'ГОСТ 14066-88; Q=Vg*n*eta/1000'),
  ('pump:gear:25','ГОСТ 14066-88',25,16,1500,0.90,33.75,1,'ГОСТ 14066-88; Q=Vg*n*eta/1000'),
  ('pump:gear:40','ГОСТ 14066-88',40,16,1500,0.90,54.00,1,'ГОСТ 14066-88; Q=Vg*n*eta/1000'),
  ('pump:gear:63','ГОСТ 14066-88',63,16,1500,0.90,85.05,1,'ГОСТ 14066-88; Q=Vg*n*eta/1000');

REPLACE INTO rita_eng_hydraulic_pipe
  (id, standard, outer_diameter_mm, wall_mm, allowable_stress_mpa, safety_factor, working_pressure_mpa, verified, source) VALUES
  ('pipe:8734:6x1','ГОСТ 8734-75',6,1,80,2.5,16.00,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда'),
  ('pipe:8734:8x1','ГОСТ 8734-75',8,1,80,2.5,10.67,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда'),
  ('pipe:8734:10x1','ГОСТ 8734-75',10,1,80,2.5,8.00,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда'),
  ('pipe:8734:12x1','ГОСТ 8734-75',12,1,80,2.5,6.40,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда'),
  ('pipe:8734:15x1','ГОСТ 8734-75',15,1,80,2.5,4.92,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда'),
  ('pipe:8734:18x1.5','ГОСТ 8734-75',18,1.5,80,2.5,6.40,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда'),
  ('pipe:8734:22x1.5','ГОСТ 8734-75',22,1.5,80,2.5,5.05,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда'),
  ('pipe:8734:28x2','ГОСТ 8734-75',28,2,80,2.5,5.33,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда'),
  ('pipe:8734:35x2','ГОСТ 8734-75',35,2,80,2.5,4.13,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда'),
  ('pipe:8734:42x2.5','ГОСТ 8734-75',42,2.5,80,2.5,4.32,1,'ГОСТ 8734-75; тонкостенная оценка p=2*S*t/(D-2t) с ограничением ряда');

REPLACE INTO rita_eng_flow_rule (id, domain, formula_code, input_unit, output_unit, standard, verified, source) VALUES
  ('flow:cylinder:force','pneumatic','force=p*pi*bore^2/4','bar','N','ISO 15552',1,'ISO 15552; рабочее давление 6 bar'),
  ('flow:cylinder:return_force','pneumatic','force=p*pi*(bore^2-rod^2)/4','bar','N','ISO 15552',1,'ISO 15552; рабочее давление 6 bar'),
  ('flow:pump:flow','hydraulic','flow=displacement*speed*eta/1000','cm3/rev;rpm','l/min','ГОСТ 14066-88',1,'ГОСТ 14066-88; объемный расход'),
  ('flow:pipe:pressure','hydraulic','pressure=2*stress*wall/(safety*(outer-2*wall))','MPa;mm','MPa','ГОСТ 8734-75',1,'ГОСТ 8734-75; расчет давления по стенке');

CREATE INDEX IF NOT EXISTS idx_cylinder_pick ON rita_eng_cylinder (bore_mm, pressure_bar, verified);
CREATE INDEX IF NOT EXISTS idx_cylinder_stroke_pick ON rita_eng_cylinder_stroke (stroke_mm, verified);
CREATE INDEX IF NOT EXISTS idx_gear_pump_pick ON rita_eng_gear_pump (displacement_cm3_rev, pressure_mpa, verified);
CREATE INDEX IF NOT EXISTS idx_hydraulic_pipe_pick ON rita_eng_hydraulic_pipe (outer_diameter_mm, wall_mm, verified);
CREATE INDEX IF NOT EXISTS idx_flow_rule_pick ON rita_eng_flow_rule (domain, formula_code, verified);
