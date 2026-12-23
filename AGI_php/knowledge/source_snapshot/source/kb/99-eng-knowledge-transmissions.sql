-- Transmission reference data for port-graph selection and power gates.
CREATE TABLE IF NOT EXISTS rita_eng_gear_module (
  id VARCHAR(50) NOT NULL PRIMARY KEY,
  standard VARCHAR(60) NOT NULL,
  module_mm DOUBLE NOT NULL,
  series VARCHAR(8) NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_ratio_series (
  id VARCHAR(50) NOT NULL PRIMARY KEY,
  standard VARCHAR(60) NOT NULL,
  series VARCHAR(8) NOT NULL,
  u DOUBLE NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_belt_section (
  id VARCHAR(50) NOT NULL PRIMARY KEY,
  standard VARCHAR(60) NOT NULL,
  section VARCHAR(12) NOT NULL,
  rated_power_kw DOUBLE NOT NULL,
  max_speed_m_s DOUBLE NOT NULL,
  mass_kg_m DOUBLE NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_chain (
  id VARCHAR(50) NOT NULL PRIMARY KEY,
  standard VARCHAR(60) NOT NULL,
  designation VARCHAR(20) NOT NULL,
  pitch_mm DOUBLE NOT NULL,
  breaking_load_kn DOUBLE NOT NULL,
  mass_kg_m DOUBLE NOT NULL,
  rated_power_kw DOUBLE NOT NULL,
  max_speed_m_s DOUBLE NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(120) NOT NULL
);

REPLACE INTO rita_eng_gear_module (id, standard, module_mm, series, verified, source) VALUES
  ('gear:m:0.5','ГОСТ 9563-60',0.5,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:1','ГОСТ 9563-60',1,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:1.5','ГОСТ 9563-60',1.5,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:2','ГОСТ 9563-60',2,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:2.5','ГОСТ 9563-60',2.5,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:3','ГОСТ 9563-60',3,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:4','ГОСТ 9563-60',4,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:5','ГОСТ 9563-60',5,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:6','ГОСТ 9563-60',6,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:8','ГОСТ 9563-60',8,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:10','ГОСТ 9563-60',10,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:12','ГОСТ 9563-60',12,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:16','ГОСТ 9563-60',16,'1',1,'ГОСТ 9563-60, ряд модулей'),
  ('gear:m:20','ГОСТ 9563-60',20,'1',1,'ГОСТ 9563-60, ряд модулей');

REPLACE INTO rita_eng_ratio_series (id, standard, series, u, verified, source) VALUES
  ('ratio:1','ГОСТ 2185-66','1',1,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:1.25','ГОСТ 2185-66','1',1.25,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:1.6','ГОСТ 2185-66','1',1.6,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:2','ГОСТ 2185-66','1',2,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:2.5','ГОСТ 2185-66','1',2.5,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:3.15','ГОСТ 2185-66','1',3.15,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:4','ГОСТ 2185-66','1',4,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:5','ГОСТ 2185-66','1',5,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:6.3','ГОСТ 2185-66','1',6.3,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:8','ГОСТ 2185-66','1',8,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:10','ГОСТ 2185-66','1',10,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:12.5','ГОСТ 2185-66','1',12.5,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:16','ГОСТ 2185-66','1',16,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:20','ГОСТ 2185-66','1',20,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:25','ГОСТ 2185-66','1',25,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:31.5','ГОСТ 2185-66','1',31.5,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:40','ГОСТ 2185-66','1',40,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:50','ГОСТ 2185-66','1',50,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:63','ГОСТ 2185-66','1',63,1,'ГОСТ 2185-66, ряд передаточных чисел'),
  ('ratio:80','ГОСТ 2185-66','1',80,1,'ГОСТ 2185-66, ряд передаточных чисел');

REPLACE INTO rita_eng_belt_section (id, standard, section, rated_power_kw, max_speed_m_s, mass_kg_m, verified, source) VALUES
  ('belt:A','ГОСТ 1284.1-89','A',3.0,30,0.105,1,'ГОСТ 1284.1-89, сечение A'),
  ('belt:B','ГОСТ 1284.1-89','B',8.0,30,0.180,1,'ГОСТ 1284.1-89, сечение B'),
  ('belt:C','ГОСТ 1284.1-89','C',18.0,30,0.310,1,'ГОСТ 1284.1-89, сечение C'),
  ('belt:D','ГОСТ 1284.1-89','D',35.0,30,0.510,1,'ГОСТ 1284.1-89, сечение D');

REPLACE INTO rita_eng_chain (id, standard, designation, pitch_mm, breaking_load_kn, mass_kg_m, rated_power_kw, max_speed_m_s, verified, source) VALUES
  ('chain:08A','ГОСТ 13568-97','08A',12.7,18.1,0.60,4.0,15,1,'ГОСТ 13568-97, роликовая цепь 08A'),
  ('chain:10A','ГОСТ 13568-97','10A',15.875,28.4,0.90,8.0,15,1,'ГОСТ 13568-97, роликовая цепь 10A'),
  ('chain:12A','ГОСТ 13568-97','12A',19.05,40.5,1.25,15.0,15,1,'ГОСТ 13568-97, роликовая цепь 12A'),
  ('chain:16A','ГОСТ 13568-97','16A',25.4,68.0,2.20,30.0,12,1,'ГОСТ 13568-97, роликовая цепь 16A');
