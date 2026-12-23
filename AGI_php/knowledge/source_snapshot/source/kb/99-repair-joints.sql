-- Коэффициенты расчёта стыков: группы болтов и контуры сварных швов (дорожка c, f6-1-1).
-- Расчёт затянутого болта под отрывом и сдвигом (ai-engineer/15, раздел 3а):
--   Fзат = max(seal_factor·(1-χ)·Nвнеш,max, slip_factor·Qmax/(mu·i));
--   sigma = (twist_factor·Fзат + χ·Nвнеш,max)/A_s.
-- Незамкнутый конец углового шва теряет кратер длиной crater_leg_factor·k_f (ГОСТ 14771-76).
-- Числа справочные, принимаются после std-verify; в код они не вписаны.
CREATE TABLE IF NOT EXISTS rita_eng_joint_factor (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  factor_kind   VARCHAR(32) NOT NULL,
  context       VARCHAR(48) NOT NULL,
  value         DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(200) NOT NULL
);

REPLACE INTO rita_eng_joint_factor
  (id, factor_kind, context, value, standard, verified, source) VALUES
  ('joint:seal','seal_factor','preload_nonopening',1.3,'GOST 24705-2004',1,'ГОСТ 24705-2004; Анурьев, т.1 — коэффициент нераскрытия стыка'),
  ('joint:twist','twist_factor','bolt_tightening_torsion',1.3,'GOST 24705-2004',1,'ГОСТ 24705-2004; Анурьев, т.1 — скручивание стержня при затяжке'),
  ('joint:slip','slip_factor','friction_slip_safety',1.3,'SP 16.13330.2017',1,'СП 16.13330.2017, формула (191) — запас против сдвига стыка'),
  ('joint:crater','crater_leg_factor','fillet_crater_open_end',2.0,'GOST 14771-76',1,'ГОСТ 14771-76; незамкнутый конец углового шва — кратер 2·k_f'),
  ('joint:chi','chi_default','steel_flange_no_soft_gasket',0.3,'Anuriev-1',1,'Анурьев, т.1 — коэффициент основной нагрузки стального фланца без мягкой прокладки');

CREATE INDEX IF NOT EXISTS idx_joint_factor_pick
  ON rita_eng_joint_factor (factor_kind, verified);
