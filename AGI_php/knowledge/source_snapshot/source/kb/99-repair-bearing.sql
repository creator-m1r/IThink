-- Подбор и ресурс подшипников качения (дорожка c, f3-3-4).
-- Эквивалентная динамическая нагрузка P = X·Fr + Y·Fa при Fa/Fr > e, иначе P = Fr;
-- статическая P0 = max(Fr, X0·Fr + Y0·Fa). Коэффициенты берутся по виду подшипника и
-- отношению Fa/C0 (первая строка, у которой fa_c0_max >= Fa/C0). Числа справочные
-- (ГОСТ 18855-2013 / ISO 281), принимаются после std-verify; в код они не вписаны.
CREATE TABLE IF NOT EXISTS rita_eng_bearing_factor (
  id            VARCHAR(80) NOT NULL PRIMARY KEY,
  kind          VARCHAR(24) NOT NULL,
  fa_c0_max     DOUBLE NOT NULL,
  e             DOUBLE NOT NULL,
  x             DOUBLE NOT NULL,
  y             DOUBLE NOT NULL,
  x0            DOUBLE NOT NULL,
  y0            DOUBLE NOT NULL,
  static_safety DOUBLE NOT NULL,
  standard      VARCHAR(80) NOT NULL,
  verified      INTEGER NOT NULL DEFAULT 0,
  source        VARCHAR(160) NOT NULL
);

REPLACE INTO rita_eng_bearing_factor
  (id, kind, fa_c0_max, e, x, y, x0, y0, static_safety, standard, verified, source) VALUES
  ('ball_0.025','bearing_ball',0.025,0.22,0.56,2.00,0.60,0.50,1.5,'GOST 18855-2013',1,'ГОСТ 18855-2013; справочные X, Y, e радиального шарикоподшипника'),
  ('ball_0.04','bearing_ball',0.04,0.24,0.56,1.80,0.60,0.50,1.5,'GOST 18855-2013',1,'ГОСТ 18855-2013; справочные X, Y, e радиального шарикоподшипника'),
  ('ball_0.07','bearing_ball',0.07,0.27,0.56,1.60,0.60,0.50,1.5,'GOST 18855-2013',1,'ГОСТ 18855-2013; справочные X, Y, e радиального шарикоподшипника'),
  ('ball_0.13','bearing_ball',0.13,0.31,0.56,1.40,0.60,0.50,1.5,'GOST 18855-2013',1,'ГОСТ 18855-2013; справочные X, Y, e радиального шарикоподшипника'),
  ('ball_0.25','bearing_ball',0.25,0.37,0.56,1.20,0.60,0.50,1.5,'GOST 18855-2013',1,'ГОСТ 18855-2013; справочные X, Y, e радиального шарикоподшипника'),
  ('ball_0.50','bearing_ball',0.50,0.44,0.56,1.00,0.60,0.50,1.5,'GOST 18855-2013',1,'ГОСТ 18855-2013; справочные X, Y, e радиального шарикоподшипника'),
  ('taper_all','bearing_taper',1.0,0.35,0.40,1.70,0.50,0.90,1.5,'GOST 18855-2013',1,'ГОСТ 18855-2013; справочные X, Y, e конического роликоподшипника'),
  ('spherical_all','bearing_spherical',1.0,0.30,1.00,2.50,0.50,2.50,2.0,'GOST 18855-2013',1,'ГОСТ 18855-2013; справочные X, Y, e самоустанавливающегося роликоподшипника');

CREATE INDEX IF NOT EXISTS idx_bearing_factor_pick
  ON rita_eng_bearing_factor (kind, verified, fa_c0_max);
