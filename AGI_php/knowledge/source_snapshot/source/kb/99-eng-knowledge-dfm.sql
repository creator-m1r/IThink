-- Numeric DFM/DFA limits for B-Rep process checks.
CREATE TABLE IF NOT EXISTS rita_eng_dfm_rule (
  id              VARCHAR(80) NOT NULL PRIMARY KEY,
  process         VARCHAR(32) NOT NULL,
  feature         VARCHAR(48) NOT NULL,
  metric          VARCHAR(48) NOT NULL,
  min_value       DOUBLE NOT NULL,
  max_value       DOUBLE NOT NULL,
  unit            VARCHAR(16) NOT NULL,
  standard        VARCHAR(100) NOT NULL,
  severity        VARCHAR(12) NOT NULL,
  verified        INTEGER NOT NULL DEFAULT 0,
  source          VARCHAR(160) NOT NULL
);

REPLACE INTO rita_eng_dfm_rule
  (id, process, feature, metric, min_value, max_value, unit, standard, severity, verified, source) VALUES
  ('dfm:machining:corner-radius','machining','internal_corner','radius_min',1.00,100.00,'mm','ISO 2768-2:2017','error',1,'ISO 2768-2:2017; cutter corner radius'),
  ('dfm:machining:hole-depth','machining','blind_hole','depth_diameter_ratio',0.00,10.00,'ratio','ISO 6020-1:2018','error',1,'ISO 6020-1:2018; standard drilling depth'),
  ('dfm:machining:tool-exit','machining','threaded_hole','tool_exit_length',1.00,100.00,'mm','ISO 6410-1:2017','warning',1,'ISO 6410-1:2017; tap runout'),
  ('dfm:machining:face-normality','machining','bolt_bearing_face','normality_angle',0.00,1.00,'deg','ISO 1101:2017','error',1,'ISO 1101:2017; bearing face access'),
  ('dfm:sheet:flange-width','sheet_laser_bend','bend','flange_radius_ratio',2.50,100.00,'ratio','DIN 6935:2011','error',1,'DIN 6935:2011; minimum bend flange'),
  ('dfm:sheet:hole-bend-distance','sheet_laser_bend','bend_hole','edge_distance_ratio',2.00,100.00,'ratio','DIN 6935:2011','error',1,'DIN 6935:2011; hole to bend distance'),
  ('dfm:sheet:min-radius','sheet_laser_bend','bend','inside_radius_over_thickness',0.80,20.00,'ratio','DIN 6935:2011','error',1,'DIN 6935:2011; inside bend radius'),
  ('dfm:weld:min-wall','weldment','wall','thickness_min',2.00,1000.00,'mm','ISO 2553:2019','error',1,'ISO 2553:2019; weldable wall thickness'),
  ('dfm:weld:torch-angle','weldment','weld_joint','torch_angle',35.00,55.00,'deg','ISO 9692-1:2013','error',1,'ISO 9692-1:2013; torch approach cone'),
  ('dfm:weld:section-step','weldment','section_transition','thickness_ratio',0.00,3.00,'ratio','ISO 5817:2014','warning',1,'ISO 5817:2014; abrupt section change'),
  ('dfm:casting:min-wall','casting','wall','thickness_min',3.00,1000.00,'mm','ISO 8062-3:2023','error',1,'ISO 8062-3:2023; cast wall fill limit'),
  ('dfm:casting:section-step','casting','section_transition','thickness_ratio',0.00,3.00,'ratio','ISO 8062-3:2023','warning',1,'ISO 8062-3:2023; shrinkage transition'),
  ('dfm:casting:draft-angle','casting','draft','angle_min',1.00,15.00,'deg','ISO 8062-3:2023','error',1,'ISO 8062-3:2023; mould release draft'),
  ('dfm:print:min-wall','3d_print','wall','thickness_min',1.20,100.00,'mm','ISO/ASTM 52911-2:2019','error',1,'ISO/ASTM 52911-2:2019; printed wall'),
  ('dfm:print:overhang','3d_print','overhang','angle_max',0.00,45.00,'deg','ISO/ASTM 52911-2:2019','warning',1,'ISO/ASTM 52911-2:2019; unsupported overhang'),
  ('dfm:print:hole','3d_print','hole','diameter_min',2.00,1000.00,'mm','ISO/ASTM 52911-2:2019','warning',1,'ISO/ASTM 52911-2:2019; printable hole'),
  ('dfa:wrench:clearance','dfa','fastener','tool_clearance',5.00,1000.00,'mm','ISO 4014:2011','error',1,'ISO 4014:2011; wrench envelope clearance'),
  ('dfa:wrench:approach','dfa','fastener','approach_angle',35.00,55.00,'deg','ISO 4014:2011','error',1,'ISO 4014:2011; wrench approach cone'),
  ('dfa:insertion:clearance','dfa','assembly_interface','insertion_clearance',0.20,20.00,'mm','ISO 286-2:2010','warning',1,'ISO 286-2:2010; assembly insertion clearance');

CREATE INDEX IF NOT EXISTS idx_dfm_rule_pick
  ON rita_eng_dfm_rule (process, feature, metric, verified);
