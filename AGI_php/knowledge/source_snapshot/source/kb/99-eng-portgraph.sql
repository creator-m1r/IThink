-- Стыковка портов и 3D-скелет синтеза (Rita/ai-engineer/14 §4, 23 Ф5-L3; D-465m).
-- Алгоритм — Rita/brain/competences/engineering/synthesis/RitaPortGraph.php, RitaLayoutSeed.php, RitaRcl2Emitter.php;
-- здесь — правила переходников, масштабные законы габаритов, оси потока, нормы раскладки и отображение узлов в RCL-2.

-- Этот файл загружается раньше 99-eng-standards.sql; схема нужна для каталога
-- приводов и редукторов и остаётся совместимой с канонической схемой стандартов.
CREATE TABLE IF NOT EXISTS rita_eng_std_part (
  id          VARCHAR(60) NOT NULL PRIMARY KEY,
  kind        VARCHAR(24) NOT NULL,
  standard    VARCHAR(60) NOT NULL,
  designation VARCHAR(120) NOT NULL,
  key_size_mm DOUBLE NOT NULL,
  dims_json   TEXT NOT NULL,
  mass_kg     DOUBLE NOT NULL,
  verified    INTEGER NOT NULL DEFAULT 0,
  source      VARCHAR(120) NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_std_part_pick ON rita_eng_std_part (kind, verified, key_size_mm, mass_kg);

-- Правила переходников: когда между выходом одного узла и входом другого нужен промежуточный узел.
-- test: speed_ratio — отношение частот вращения выхода к входу в [lo, hi]; shaft_to_shaft — два вала встык;
-- motion_change — смена вида движения (port_kind выхода → port_kind_to входа); guard — открытая вращающаяся связь.
-- Одинаковые test и port_kind с перекрытием диапазонов — альтернативы: первый по n — основной, остальные — ветви ансамбля.
CREATE TABLE IF NOT EXISTS rita_eng_adapter_rule (
  n               INTEGER     NOT NULL PRIMARY KEY,
  test            VARCHAR(24) NOT NULL,
  port_kind       VARCHAR(24) NOT NULL,
  port_kind_to    VARCHAR(24) NOT NULL DEFAULT '',
  lo              DOUBLE      NOT NULL DEFAULT 0,
  hi              DOUBLE      NOT NULL DEFAULT 0,
  adapter_concept VARCHAR(60) NOT NULL,
  efficiency      DOUBLE      NOT NULL DEFAULT 1,
  note_ru         VARCHAR(200) NOT NULL,
  source          VARCHAR(80) NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_adapter_rule_pick ON rita_eng_adapter_rule (test, port_kind);

DELETE FROM rita_eng_adapter_rule;
REPLACE INTO rita_eng_adapter_rule (n, test, port_kind, port_kind_to, lo, hi, adapter_concept, efficiency, note_ru, source) VALUES
  (10, 'speed_ratio',   'mech_rot',  '',         1.2,   4,    'obj:belt_drive',           0.95, 'ремённая передача: малое передаточное число, гасит удары',            'Иванов, Детали машин, табл. 1.1'),
  (20, 'speed_ratio',   'mech_rot',  '',         1.2,   6.3,  'obj:helical_gear_pair',    0.97, 'одна косозубая пара',                                                  'ГОСТ 2185-66, ряд u'),
  (30, 'speed_ratio',   'mech_rot',  '',         6.3,   40,   'obj:gearbox',              0.94, 'двухступенчатый цилиндрический редуктор',                              'ГОСТ 2185-66, ряд u'),
  (40, 'speed_ratio',   'mech_rot',  '',         3,     100,  'obj:planetary_gearbox',    0.95, 'планетарный редуктор: компактно, соосно',                              'Кудрявцев, Планетарные передачи'),
  (50, 'speed_ratio',   'mech_rot',  '',         10,    80,   'obj:worm_gearbox',         0.75, 'червячный редуктор: большое u, самоторможение, низкий КПД',            'ГОСТ 2144-76'),
  (60, 'speed_ratio',   'mech_rot',  '',         40,    250,  'obj:gearbox',              0.90, 'трёхступенчатый цилиндрический редуктор',                              'ГОСТ 2185-66, ряд u'),
  (110, 'shaft_to_shaft', 'mech_rot', '',        0,     0,    'obj:flexible_coupling',    0.99, 'упругая муфта между валами: компенсирует несоосность',                 'ГОСТ 21424-93'),
  (120, 'shaft_to_shaft', 'mech_rot', '',        0,     0,    'obj:jaw_coupling',         0.99, 'кулачковая муфта: меньше габарит',                                     'ГОСТ 14084-93'),
  (130, 'shaft_to_shaft', 'mech_rot', '',        0,     0,    'obj:disc_coupling',        0.98, 'зубчатая муфта: высокий момент и компактная передача',                 'ГОСТ 5006-55'),
  (140, 'shaft_to_shaft', 'mech_rot', '',        0,     0,    'obj:rigid_coupling',       1.00, 'жёсткая муфта: только при обеспеченной соосности',                    'ГОСТ 21424-93'),
  (210, 'motion_change',  'mech_rot', 'mech_lin', 0,    0,    'obj:ball_screw',           0.90, 'шарико-винтовая передача: точно и с высоким КПД',                      'ГОСТ Р 50873-96'),
  (220, 'motion_change',  'mech_rot', 'mech_lin', 0,    0,    'obj:lead_screw',           0.40, 'винт скольжения: дёшево, самоторможение',                              'ГОСТ 9484-81'),
  (230, 'motion_change',  'mech_rot', 'mech_lin', 0,    0,    'obj:belt_conveyor',        0.92, 'ременная тяга: большой ход, малая жёсткость',                          'Иванов, Детали машин'),
  (310, 'guard',          'mech_rot', '',        0,     0,    'obj:protective_guard',     1,    'кожух на открытую вращающуюся связь',                                  'ГОСТ 12.2.062-81');

-- Каталожные электродвигатели АИР, ГОСТ 31606. T_Nm = 9550 P_kW / rpm.
REPLACE INTO rita_eng_std_part (id, kind, standard, designation, key_size_mm, dims_json, mass_kg, verified, source) VALUES
  ('std:motor_air56a2','motor','ГОСТ 31606-2012','АИР56А2',56,'{"P_kW":0.25,"rpm":3000,"T_Nm":0.80,"L":245,"W":160,"H":190,"h":56,"d1":16,"A":90,"B":71,"C":36}',6.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air56b2','motor','ГОСТ 31606-2012','АИР56Б2',56,'{"P_kW":0.37,"rpm":3000,"T_Nm":1.18,"L":260,"W":160,"H":190,"h":56,"d1":16,"A":90,"B":71,"C":36}',7.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air63a2','motor','ГОСТ 31606-2012','АИР63А2',63,'{"P_kW":0.55,"rpm":3000,"T_Nm":1.75,"L":275,"W":180,"H":215,"h":63,"d1":19,"A":100,"B":80,"C":40}',8.5,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air63b2','motor','ГОСТ 31606-2012','АИР63Б2',63,'{"P_kW":0.75,"rpm":3000,"T_Nm":2.39,"L":290,"W":180,"H":215,"h":63,"d1":19,"A":100,"B":80,"C":40}',10.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air71a2','motor','ГОСТ 31606-2012','АИР71А2',71,'{"P_kW":1.1,"rpm":3000,"T_Nm":3.50,"L":310,"W":200,"H":240,"h":71,"d1":22,"A":112,"B":90,"C":45}',13.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air71b2','motor','ГОСТ 31606-2012','АИР71Б2',71,'{"P_kW":1.5,"rpm":3000,"T_Nm":4.78,"L":325,"W":200,"H":240,"h":71,"d1":22,"A":112,"B":90,"C":45}',15.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air80b2','motor','ГОСТ 31606-2012','АИР80Б2',80,'{"P_kW":2.2,"rpm":3000,"T_Nm":7.00,"L":345,"W":220,"H":245,"h":80,"d1":22,"A":125,"B":100,"C":50}',21.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air90l2','motor','ГОСТ 31606-2012','АИР90Л2',90,'{"P_kW":4.0,"rpm":3000,"T_Nm":12.73,"L":385,"W":245,"H":275,"h":90,"d1":24,"A":140,"B":125,"C":56}',32.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air100l4','motor','ГОСТ 31606-2012','АИР100Л4',100,'{"P_kW":4.0,"rpm":1500,"T_Nm":25.47,"L":425,"W":280,"H":315,"h":100,"d1":28,"A":160,"B":140,"C":63}',43.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air100l8','motor','ГОСТ 31606-2012','АИР100Л8',100,'{"P_kW":2.2,"rpm":750,"T_Nm":28.01,"L":425,"W":280,"H":315,"h":100,"d1":28,"A":160,"B":140,"C":63}',42.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air112m8','motor','ГОСТ 31606-2012','АИР112М8',112,'{"P_kW":4.0,"rpm":750,"T_Nm":50.93,"L":470,"W":310,"H":355,"h":112,"d1":32,"A":190,"B":140,"C":70}',61.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air132m4','motor','ГОСТ 31606-2012','АИР132М4',132,'{"P_kW":11.0,"rpm":1500,"T_Nm":70.03,"L":545,"W":360,"H":410,"h":132,"d1":38,"A":216,"B":178,"C":89}',105.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air132m8','motor','ГОСТ 31606-2012','АИР132М8',132,'{"P_kW":7.5,"rpm":750,"T_Nm":95.50,"L":545,"W":360,"H":410,"h":132,"d1":38,"A":216,"B":178,"C":89}',105.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air160m4','motor','ГОСТ 31606-2012','АИР160М4',160,'{"P_kW":18.5,"rpm":1500,"T_Nm":117.78,"L":680,"W":430,"H":500,"h":160,"d1":42,"A":254,"B":210,"C":108}',185.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air160m8','motor','ГОСТ 31606-2012','АИР160М8',160,'{"P_kW":11.0,"rpm":750,"T_Nm":140.07,"L":680,"W":430,"H":500,"h":160,"d1":42,"A":254,"B":210,"C":108}',180.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air180m4','motor','ГОСТ 31606-2012','АИР180М4',180,'{"P_kW":30.0,"rpm":1500,"T_Nm":191.00,"L":760,"W":480,"H":560,"h":180,"d1":48,"A":279,"B":241,"C":121}',260.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air180m8','motor','ГОСТ 31606-2012','АИР180М8',180,'{"P_kW":18.5,"rpm":750,"T_Nm":235.57,"L":760,"W":480,"H":560,"h":180,"d1":48,"A":279,"B":241,"C":121}',250.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air200m4','motor','ГОСТ 31606-2012','АИР200М4',200,'{"P_kW":45.0,"rpm":1500,"T_Nm":286.50,"L":850,"W":540,"H":625,"h":200,"d1":55,"A":318,"B":267,"C":133}',370.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air200m8','motor','ГОСТ 31606-2012','АИР200М8',200,'{"P_kW":30.0,"rpm":750,"T_Nm":382.00,"L":850,"W":540,"H":625,"h":200,"d1":55,"A":318,"B":267,"C":133}',360.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air225m4','motor','ГОСТ 31606-2012','АИР225М4',225,'{"P_kW":55.0,"rpm":1500,"T_Nm":350.17,"L":930,"W":590,"H":690,"h":225,"d1":60,"A":356,"B":311,"C":149}',490.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air225m8','motor','ГОСТ 31606-2012','АИР225М8',225,'{"P_kW":37.0,"rpm":750,"T_Nm":471.13,"L":930,"W":590,"H":690,"h":225,"d1":60,"A":356,"B":311,"C":149}',480.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air250m4','motor','ГОСТ 31606-2012','АИР250М4',250,'{"P_kW":90.0,"rpm":1500,"T_Nm":573.00,"L":1030,"W":650,"H":760,"h":250,"d1":65,"A":406,"B":349,"C":168}',670.0,1,'ГОСТ 31606-2012; каталог АИР'),
  ('std:motor_air250m8','motor','ГОСТ 31606-2012','АИР250М8',250,'{"P_kW":55.0,"rpm":750,"T_Nm":700.33,"L":1030,"W":650,"H":760,"h":250,"d1":65,"A":406,"B":349,"C":168}',650.0,1,'ГОСТ 31606-2012; каталог АИР');

-- Каталожные редукторы: u, T_out, a_w и габарит корпуса в миллиметрах.
REPLACE INTO rita_eng_std_part (id, kind, standard, designation, key_size_mm, dims_json, mass_kg, verified, source) VALUES
  ('std:gearbox_c2u_100','gearbox','ГОСТ 21426-75','Ц2У-100',100,'{"u":16,"T_out":630,"a_w":100,"L":430,"W":300,"H":350,"shaft_h":0.5}',92,1,'ГОСТ 21426-75; каталог Ц2У'),
  ('std:gearbox_c2u_125','gearbox','ГОСТ 21426-75','Ц2У-125',125,'{"u":16,"T_out":1250,"a_w":125,"L":530,"W":360,"H":420,"shaft_h":0.5}',160,1,'ГОСТ 21426-75; каталог Ц2У'),
  ('std:gearbox_c2u_160','gearbox','ГОСТ 21426-75','Ц2У-160',160,'{"u":20,"T_out":2500,"a_w":160,"L":650,"W":450,"H":520,"shaft_h":0.5}',310,1,'ГОСТ 21426-75; каталог Ц2У'),
  ('std:gearbox_1c2u_100','gearbox','ГОСТ 21426-75','1Ц2У-100',100,'{"u":25,"T_out":800,"a_w":100,"L":470,"W":315,"H":370,"shaft_h":0.5}',105,1,'ГОСТ 21426-75; каталог 1Ц2У'),
  ('std:gearbox_1c2u_160','gearbox','ГОСТ 21426-75','1Ц2У-160',160,'{"u":31.5,"T_out":2800,"a_w":160,"L":700,"W":470,"H":540,"shaft_h":0.5}',340,1,'ГОСТ 21426-75; каталог 1Ц2У'),
  ('std:gearbox_ch_80','worm_gearbox','ГОСТ 2144-76','Ч-80',80,'{"u":20,"T_out":250,"a_w":80,"L":330,"W":260,"H":300,"shaft_h":0.5}',48,1,'ГОСТ 2144-76; каталог Ч'),
  ('std:gearbox_ch_125','worm_gearbox','ГОСТ 2144-76','Ч-125',125,'{"u":25,"T_out":800,"a_w":125,"L":480,"W":360,"H":430,"shaft_h":0.5}',135,1,'ГОСТ 2144-76; каталог Ч'),
  ('std:gearbox_planetary_125','planetary_gearbox','ГОСТ 16162-85','ПР-125',125,'{"u":25,"T_out":1250,"a_w":125,"L":360,"W":300,"H":300,"shaft_h":0.5}',90,1,'ГОСТ 16162-85; каталог планетарных редукторов'),
  ('std:gearbox_planetary_200','planetary_gearbox','ГОСТ 16162-85','ПР-200',200,'{"u":40,"T_out":5000,"a_w":200,"L":540,"W":440,"H":440,"shaft_h":0.5}',260,1,'ГОСТ 16162-85; каталог планетарных редукторов');

-- Муфты: T_nom и n_pred — каталожные пределы, d_min/d_max — диапазон обоих валов.
-- L, D, mass и допуски несоосности хранятся в одной строке типоразмера.
REPLACE INTO rita_eng_std_part (id, kind, standard, designation, key_size_mm, dims_json, mass_kg, verified, source) VALUES
  ('std:coupling_muvp_63','coupling_muvp','ГОСТ 21424-93','МУВП-63',20,'{"T_nom":63,"d_min":20,"d_max":32,"n_pred":3000,"L":120,"D":100,"misalign_angular_deg":1.0,"misalign_parallel_mm":0.3,"misalign_axial_mm":3}',2.1,1,'ГОСТ 21424-93; каталог МУВП'),
  ('std:coupling_muvp_125','coupling_muvp','ГОСТ 21424-93','МУВП-125',32,'{"T_nom":125,"d_min":32,"d_max":45,"n_pred":2500,"L":150,"D":140,"misalign_angular_deg":1.0,"misalign_parallel_mm":0.4,"misalign_axial_mm":4}',4.2,1,'ГОСТ 21424-93; каталог МУВП'),
  ('std:coupling_muvp_250','coupling_muvp','ГОСТ 21424-93','МУВП-250',45,'{"T_nom":250,"d_min":45,"d_max":60,"n_pred":2000,"L":200,"D":180,"misalign_angular_deg":1.0,"misalign_parallel_mm":0.5,"misalign_axial_mm":5}',8.5,1,'ГОСТ 21424-93; каталог МУВП'),
  ('std:coupling_jaw_80','coupling_jaw','ГОСТ 14084-93','МУК-80',16,'{"T_nom":80,"d_min":16,"d_max":28,"n_pred":6000,"L":80,"D":80,"misalign_angular_deg":1.0,"misalign_parallel_mm":0.2,"misalign_axial_mm":1}',0.9,1,'ГОСТ 14084-93; каталог кулачковых муфт'),
  ('std:coupling_jaw_160','coupling_jaw','ГОСТ 14084-93','МУК-160',28,'{"T_nom":160,"d_min":28,"d_max":42,"n_pred":4500,"L":120,"D":120,"misalign_angular_deg":1.0,"misalign_parallel_mm":0.3,"misalign_axial_mm":2}',1.8,1,'ГОСТ 14084-93; каталог кулачковых муфт'),
  ('std:coupling_jaw_315','coupling_jaw','ГОСТ 14084-93','МУК-315',42,'{"T_nom":315,"d_min":42,"d_max":60,"n_pred":3000,"L":165,"D":160,"misalign_angular_deg":1.0,"misalign_parallel_mm":0.4,"misalign_axial_mm":3}',4.5,1,'ГОСТ 14084-93; каталог кулачковых муфт'),
  ('std:coupling_gear_160','coupling_gear','ГОСТ 5006-55','МЗ-160',28,'{"T_nom":160,"d_min":28,"d_max":42,"n_pred":5000,"L":180,"D":160,"misalign_angular_deg":0.5,"misalign_parallel_mm":0.2,"misalign_axial_mm":1}',7.0,1,'ГОСТ 5006-55; каталог зубчатых муфт'),
  ('std:coupling_gear_315','coupling_gear','ГОСТ 5006-55','МЗ-315',42,'{"T_nom":315,"d_min":42,"d_max":60,"n_pred":4000,"L":240,"D":220,"misalign_angular_deg":0.5,"misalign_parallel_mm":0.3,"misalign_axial_mm":2}',15.0,1,'ГОСТ 5006-55; каталог зубчатых муфт'),
  ('std:coupling_rigid_100','coupling_rigid','ГОСТ 21424-93','МЖ-100',20,'{"T_nom":100,"d_min":20,"d_max":32,"n_pred":3000,"L":90,"D":100,"misalign_angular_deg":0.0,"misalign_parallel_mm":0.0,"misalign_axial_mm":0}',3.0,1,'ГОСТ 21424-93; каталог жёстких муфт'),
  ('std:coupling_rigid_250','coupling_rigid','ГОСТ 21424-93','МЖ-250',32,'{"T_nom":250,"d_min":32,"d_max":50,"n_pred":2000,"L":130,"D":140,"misalign_angular_deg":0.0,"misalign_parallel_mm":0.0,"misalign_axial_mm":0}',6.5,1,'ГОСТ 21424-93; каталог жёстких муфт');

-- Масштабные законы габаритов первого приближения: размер = размер0 · (величина / величина0)^exponent.
-- scale_by: P — мощность на входе узла, Вт; T — момент на выходе, Н·м; F — сила, Н; '' — без масштаба.
-- Это оценки для раскладки (verified = 0), а не каталожные размеры: точные берутся из rita_eng_std_part, когда узел подобран.
CREATE TABLE IF NOT EXISTS rita_eng_unit_envelope (
  concept   VARCHAR(60) NOT NULL PRIMARY KEY,
  scale_by  VARCHAR(4)  NOT NULL DEFAULT '',
  ref_value DOUBLE      NOT NULL DEFAULT 1,
  exponent  DOUBLE      NOT NULL DEFAULT 0.3333,
  l_mm      DOUBLE      NOT NULL,
  b_mm      DOUBLE      NOT NULL,
  h_mm      DOUBLE      NOT NULL,
  mass_kg   DOUBLE      NOT NULL,
  shaft_h   DOUBLE      NOT NULL DEFAULT 0.5,
  cost_k    DOUBLE      NOT NULL DEFAULT 1,
  verified  INTEGER     NOT NULL DEFAULT 0,
  source    VARCHAR(80) NOT NULL
);

-- cost_k — относительная стоимость килограмма узла (сталь рамы = 0,6): для сравнения вариантов на фронте Парето,
-- не цена в рублях.
REPLACE INTO rita_eng_unit_envelope (concept, scale_by, ref_value, exponent, l_mm, b_mm, h_mm, mass_kg, shaft_h, cost_k, verified, source) VALUES
  ('obj:electric_motor',        'P', 11,    0.3333, 545, 360, 410, 105,  0.32195, 2, 1, 'АИР 56A2–250M8: каталожный ряд ГОСТ 31606, сверено по 23 типоразмерам'),
  ('obj:servo_motor',           'P', 750,   0.3333, 200, 90,  90,  4,   0.5, 8,  0, 'оценка по каталогам сервоприводов'),
  ('obj:stepper_motor',         'P', 100,   0.3333, 100, 60,  60,  1,   0.5, 5,  0, 'NEMA 23: оценка'),
  ('obj:hydraulic_motor',       'P', 5000,  0.3333, 200, 150, 150, 10,  0.5, 4,  0, 'оценка'),
  ('obj:gearbox',               'T', 2500,  0.3333, 650, 450, 520, 310,  0.5, 3,  1, 'Ц2У-100/125/160 и 1Ц2У: каталожный ряд, сверено по 5 типоразмерам'),
  ('obj:planetary_gearbox',     'T', 1250,  0.3333, 360, 300, 300, 90,  0.5, 5,  1, 'ПР-125/200: каталожный ряд, сверено по 2 типоразмерам'),
  ('obj:worm_gearbox',          'T', 800,   0.3333, 480, 360, 430, 135,  0.5, 2.5,  1, 'Ч-80/125: каталожный ряд, сверено по 2 типоразмерам'),
  ('obj:helical_gear_pair',     'T', 200,   0.3333, 300, 150, 260, 20,  0.4, 2.5,  0, 'оценка'),
  ('obj:spur_gear_pair',        'T', 200,   0.3333, 300, 150, 260, 20,  0.4, 2,  0, 'оценка'),
  ('obj:belt_drive',            'P', 1500,  0.3333, 500, 120, 260, 8,   0.5, 1.5,  0, 'оценка по ГОСТ 1284'),
  ('obj:chain_drive',           'P', 1500,  0.3333, 450, 100, 240, 7,   0.5, 1.5,  0, 'оценка'),
  ('obj:flexible_coupling',     'T', 100,   0.3333, 100, 110, 110, 2,   0.5, 2,  0, 'МУВП: оценка по ГОСТ 21424'),
  ('obj:jaw_coupling',          'T', 100,   0.3333, 80,  90,  90,  1.5, 0.5, 2,  0, 'оценка по ГОСТ 14084'),
  ('obj:ball_screw',            'F', 10000, 0.5,    800, 90,  90,  6,   0.5, 6,  0, 'оценка по каталогам ШВП'),
  ('obj:lead_screw',            'F', 10000, 0.5,    600, 70,  70,  4,   0.5, 2,  0, 'оценка'),
  ('obj:belt_conveyor',         'F', 1000,  0.3333, 1500, 400, 300, 60, 0.8, 1.5,  0, 'оценка'),
  ('obj:protective_guard',      '',  1,     0,      200, 180, 180, 3,   0.5, 0.8,  0, 'оценка'),
  ('obj:frequency_drive',       'P', 1500,  0.3333, 250, 150, 120, 3,   0.5, 10,  0, 'оценка'),
  ('obj:screw_conveyor',        'P', 1500,  0.3333, 1200, 250, 250, 45, 0.5, 1.2,  0, 'оценка'),
  ('obj:mixing_vessel',         'P', 3000,  0.3333, 600, 600, 900, 90,  0.8, 1.5,  0, 'оценка'),
  ('obj:centrifugal_pump',      'P', 3000,  0.3333, 400, 220, 280, 30,  0.4, 3,  0, 'оценка'),
  ('obj:rotary_table',          'T', 100,   0.3333, 300, 300, 120, 12,  0.9, 4,  0, 'оценка'),
  ('obj:linear_guide',          'F', 2000,  0.3333, 600, 60,  50,  5,   0.5, 5,  0, 'оценка по каталогам рельсовых направляющих'),
  ('*',                         '',  1,     0,      300, 200, 200, 20,  0.5,  1, 0, 'узел без закона габарита: условная оболочка, честно помечается');

-- Оси потока: куда раскладываются узлы по виду связи. gravity = 1 — вещество течёт сверху вниз (самотёк).
CREATE TABLE IF NOT EXISTS rita_eng_flow_axis (
  port_kind VARCHAR(24) NOT NULL PRIMARY KEY,
  axis      VARCHAR(3)  NOT NULL,
  gravity   INTEGER     NOT NULL DEFAULT 0,
  note_ru   VARCHAR(160) NOT NULL
);
REPLACE INTO rita_eng_flow_axis (port_kind, axis, gravity, note_ru) VALUES
  ('mech_rot', '+x', 0, 'валопровод — горизонтально, соосно'),
  ('mech_lin', '+x', 0, 'поступательная связь — вдоль хода'),
  ('fluid',    '-z', 1, 'течки и самотёк — сверху вниз под действием тяжести'),
  ('elec',     '+y', 0, 'питание и сигналы — сбоку, вне потока'),
  ('optical',  '+y', 0, 'оптическая связь — сбоку');

-- Отображение узла в деталь RCL-2: полый корпус-оболочка с заданной стенкой или вал.
CREATE TABLE IF NOT EXISTS rita_eng_rcl_map (
  concept  VARCHAR(60) NOT NULL PRIMARY KEY,
  rcl_kind VARCHAR(24) NOT NULL,
  wall_mm  DOUBLE      NOT NULL DEFAULT 8,
  note_ru  VARCHAR(160) NOT NULL
);
REPLACE INTO rita_eng_rcl_map (concept, rcl_kind, wall_mm, note_ru) VALUES
  ('*',                     'shell_housing', 8,  'по умолчанию — габаритная оболочка узла с расточками валов'),
  ('obj:gearbox',           'shell_housing', 10, 'корпус редуктора с разъёмом'),
  ('obj:worm_gearbox',      'shell_housing', 10, 'корпус червячного редуктора'),
  ('obj:protective_guard',  'shell_housing', 2,  'кожух из листа');

-- Нормы раскладки: зазор между узлами, запас рамы, сечение рамы по умолчанию, ускорение свободного падения.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'layout.norm';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('layout.norm', 1, 10, 'gap_mm',        '60',                 'зазор между габаритами соседних узлов для монтажа и обслуживания'),
  ('layout.norm', 1, 20, 'margin_mm',     '40',                 'вылет рамы за габарит узла'),
  ('layout.norm', 1, 30, 'frame_profile', 'prof:30245_60x60x4', 'сечение рамы первого приближения (rita_eng_profile)'),
  ('layout.norm', 1, 40, 'g',             '9.81',               'ускорение свободного падения, м/с²'),
  ('layout.norm', 1, 50, 'variants',      '4',                  'сколько вариантов ансамбля собирать, если ветвей больше'),
  ('layout.norm', 1, 60, 'ratio_tol',     '1.2',                'отношение частот, до которого переходник по скорости не нужен'),
  ('layout.norm', 1, 70, 'E_MPa',         '206000',             'модуль упругости стали рамы, МПа (ГОСТ 27772, С245)'),
  ('layout.norm', 1, 80, 'yield_MPa',     '245',                'расчётное сопротивление стали рамы С245, МПа (СП 16.13330, табл. В.5)'),
  ('layout.norm', 1, 85, 'frame_cost_k',  '0.6',                'относительная стоимость килограмма сварной рамы'),
  ('layout.norm', 1, 90, 'defl_ratio',    '400',                'предельный прогиб балки рамы L/400 (СП 20.13330, табл. Д.1, оборудование)');

-- Какие интерфейсы — выступающий вал (два вала встык соединяются муфтой) и какие узлы садятся прямо на вал
-- соседа (шкив, звёздочка, шестерня — муфта не нужна).
DELETE FROM rita_order WHERE version = 1 AND tbl = 'portgraph.iface';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('portgraph.iface', 1, 10, 'shaft',        'key_shaft,splined_shaft',                                               'выступающие валы: встык — через муфту'),
  ('portgraph.iface', 1, 20, 'direct_mount', 'obj:belt_drive,obj:chain_drive,obj:helical_gear_pair,obj:spur_gear_pair', 'садятся на вал соседа без муфты'),
  ('portgraph.iface', 1, 30, 'guarded',      'obj:belt_drive,obj:chain_drive,obj:flexible_coupling,obj:jaw_coupling', 'открытые вращающиеся связи — под кожух');

-- Перевод в RCL-2: короткие имена сечений рамы по виду профиля rita_eng_profile и прочность вала для расточки
-- корпуса в первом приближении: d = ∛(16·T / (π·[τ])), [τ] — пониженное допускаемое касательное напряжение.
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('rcl.profile_prefix', 'rcl.norm');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('rcl.profile_prefix', 1, 10, 'tube_rect',     'tube',  'квадратная труба: tube{h}x{b}x{s}'),
  ('rcl.profile_prefix', 1, 20, 'tube_round',    'pipe',  'круглая труба: pipe{D}x{s}'),
  ('rcl.profile_prefix', 1, 30, 'angle_equal',   'angle', 'уголок: angle{h}x{b}x{s}'),
  ('rcl.profile_prefix', 1, 40, 'angle_unequal', 'angle', 'неравнополочный уголок'),
  ('rcl.norm',           1, 10, 'shaft_tau_MPa', '20',    'пониженное [τ] для предварительного диаметра вала (Иванов, Детали машин, гл. 15)'),
  ('rcl.norm',           1, 20, 'shaft_min_mm',  '12',    'наименьший диаметр расточки под вал');
