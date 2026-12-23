-- Joint design reference data for SP 16.13330 and ISO 898-1 calculations.
CREATE TABLE IF NOT EXISTS rita_eng_weld_resistance (
  id            VARCHAR(60) NOT NULL PRIMARY KEY,
  steel_group   VARCHAR(24) NOT NULL,
  thickness_min DOUBLE NOT NULL,
  thickness_max DOUBLE NOT NULL,
  Rwf_mpa       DOUBLE NOT NULL,
  Rwz_mpa       DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_weld_factor (
  id            VARCHAR(60) NOT NULL PRIMARY KEY,
  process       VARCHAR(32) NOT NULL,
  weld_kind     VARCHAR(16) NOT NULL,
  beta_f        DOUBLE NOT NULL,
  beta_z        DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_bolt_class (
  class_name    VARCHAR(8) NOT NULL PRIMARY KEY,
  tensile_mpa   DOUBLE NOT NULL,
  yield_mpa     DOUBLE NOT NULL,
  proof_mpa     DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_thread_area (
  designation   VARCHAR(16) NOT NULL PRIMARY KEY,
  nominal_mm    DOUBLE NOT NULL,
  pitch_mm      DOUBLE NOT NULL,
  pitch_dia_mm  DOUBLE NOT NULL,
  minor_dia_mm  DOUBLE NOT NULL,
  area_s_mm2    DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(120) NOT NULL
);

REPLACE INTO rita_eng_weld_resistance
  (id, steel_group, thickness_min, thickness_max, Rwf_mpa, Rwz_mpa, standard, verified, source) VALUES
  ('weld:1:4-20','group_1',4,20,180,245,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:1:20-40','group_1',20,40,175,230,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:1:40-80','group_1',40,80,165,220,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:2:4-20','group_2',4,20,205,275,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:2:20-40','group_2',20,40,195,260,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:2:40-80','group_2',40,80,185,245,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:3:4-20','group_3',4,20,230,305,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:3:20-40','group_3',20,40,220,290,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:3:40-80','group_3',40,80,210,275,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:4:4-20','group_4',4,20,255,335,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:4:20-40','group_4',20,40,245,320,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1'),
  ('weld:4:40-80','group_4',40,80,230,300,'СП 16.13330.2017, таблица Г.1',1,'СП 16.13330.2017, таблица Г.1');

REPLACE INTO rita_eng_weld_factor
  (id, process, weld_kind, beta_f, beta_z, standard, verified, source) VALUES
  ('weld-factor:manual:fillet','manual_arc','fillet',0.70,1.00,'СП 16.13330.2017, таблица 38',1,'СП 16.13330.2017, таблица 38'),
  ('weld-factor:co2:fillet','co2_semi_auto','fillet',0.70,1.00,'СП 16.13330.2017, таблица 38',1,'СП 16.13330.2017, таблица 38'),
  ('weld-factor:submerged:fillet','submerged_arc','fillet',0.80,1.00,'СП 16.13330.2017, таблица 38',1,'СП 16.13330.2017, таблица 38'),
  ('weld-factor:butt:full','butt_full_penetration','butt',1.00,1.00,'СП 16.13330.2017, таблица 38',1,'СП 16.13330.2017, таблица 38');

REPLACE INTO rita_eng_bolt_class
  (class_name, tensile_mpa, yield_mpa, proof_mpa, standard, verified, source) VALUES
  ('4.6',400,240,225,'ISO 898-1:2013, таблица 3',1,'ISO 898-1:2013, таблица 3'),
  ('5.6',500,300,280,'ISO 898-1:2013, таблица 3',1,'ISO 898-1:2013, таблица 3'),
  ('5.8',500,400,380,'ISO 898-1:2013, таблица 3',1,'ISO 898-1:2013, таблица 3'),
  ('6.8',600,480,440,'ISO 898-1:2013, таблица 3',1,'ISO 898-1:2013, таблица 3'),
  ('8.8',800,640,580,'ISO 898-1:2013, таблица 3',1,'ISO 898-1:2013, таблица 3'),
  ('9.8',900,720,650,'ISO 898-1:2013, таблица 3',1,'ISO 898-1:2013, таблица 3'),
  ('10.9',1000,900,830,'ISO 898-1:2013, таблица 3',1,'ISO 898-1:2013, таблица 3'),
  ('12.9',1200,1080,970,'ISO 898-1:2013, таблица 3',1,'ISO 898-1:2013, таблица 3');

REPLACE INTO rita_eng_thread_area
  (designation, nominal_mm, pitch_mm, pitch_dia_mm, minor_dia_mm, area_s_mm2, standard, verified, source) VALUES
  ('M6x1',6,1,5.350,4.773,20.1,'ISO 898-1:2013, таблица 4',1,'ISO 898-1:2013, таблица 4'),
  ('M8x1.25',8,1.25,7.188,6.466,36.6,'ISO 898-1:2013, таблица 4',1,'ISO 898-1:2013, таблица 4'),
  ('M10x1.5',10,1.5,9.026,8.160,58.0,'ISO 898-1:2013, таблица 4',1,'ISO 898-1:2013, таблица 4'),
  ('M12x1.75',12,1.75,10.863,9.853,84.3,'ISO 898-1:2013, таблица 4',1,'ISO 898-1:2013, таблица 4'),
  ('M16x2',16,2,14.701,13.546,157.0,'ISO 898-1:2013, таблица 4',1,'ISO 898-1:2013, таблица 4'),
  ('M20x2.5',20,2.5,18.376,16.933,245.0,'ISO 898-1:2013, таблица 4',1,'ISO 898-1:2013, таблица 4'),
  ('M24x3',24,3,22.051,20.319,353.0,'ISO 898-1:2013, таблица 4',1,'ISO 898-1:2013, таблица 4'),
  ('M30x3.5',30,3.5,27.727,25.706,561.0,'ISO 898-1:2013, таблица 4',1,'ISO 898-1:2013, таблица 4');

CREATE INDEX IF NOT EXISTS idx_weld_resistance_pick
  ON rita_eng_weld_resistance (steel_group, thickness_min, thickness_max, verified);
CREATE INDEX IF NOT EXISTS idx_weld_factor_pick
  ON rita_eng_weld_factor (process, weld_kind, verified);
CREATE INDEX IF NOT EXISTS idx_bolt_class_pick
  ON rita_eng_bolt_class (class_name, verified);
CREATE INDEX IF NOT EXISTS idx_thread_area_pick
  ON rita_eng_thread_area (nominal_mm, pitch_mm, verified);
