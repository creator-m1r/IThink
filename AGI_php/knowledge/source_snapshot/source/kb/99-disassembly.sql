-- Tool envelopes used by the CAD disassembly audit. Dimensions are catalogue data.
CREATE TABLE IF NOT EXISTS rita_disassembly_tool (
  id            VARCHAR(60) NOT NULL PRIMARY KEY,
  kind          VARCHAR(24) NOT NULL,
  standard      VARCHAR(60) NOT NULL,
  designation   VARCHAR(120) NOT NULL,
  key_size_mm   DOUBLE NOT NULL,
  dims_json     TEXT NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(120) NOT NULL
);

REPLACE INTO rita_disassembly_tool
  (id, kind, standard, designation, key_size_mm, dims_json, verified, source) VALUES
  ('tool:socket_m8','socket','GOST 24052','Socket for M8',8,'{"d":8,"D_cylinder_mm":21,"L_tool_mm":20}',1,'GOST 24052'),
  ('tool:socket_m10','socket','GOST 24052','Socket for M10',10,'{"d":10,"D_cylinder_mm":24,"L_tool_mm":20}',1,'GOST 24052'),
  ('tool:socket_m12','socket','GOST 24052','Socket for M12',12,'{"d":12,"D_cylinder_mm":28,"L_tool_mm":24}',1,'GOST 24052'),
  ('tool:socket_m16','socket','GOST 24052','Socket for M16',16,'{"d":16,"D_cylinder_mm":36,"L_tool_mm":28}',1,'GOST 24052');

CREATE INDEX IF NOT EXISTS idx_disassembly_tool_pick
  ON rita_disassembly_tool (kind, verified, key_size_mm);
