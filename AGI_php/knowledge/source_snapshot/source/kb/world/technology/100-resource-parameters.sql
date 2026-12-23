-- Техника, задача 100: параметры родов вещей, веществ и ресурсов — доля переработки стали, алюминия, меди и
-- бумаги, доля стали из лома, экономия энергии при переработке алюминия, содержание металлов в земной коре и
-- железа в руде, время восстановления леса, запасы нефти, природного газа и угля при нынешней добыче, доля
-- ископаемого топлива в мировом потреблении первичной энергии. Новых понятий нет: они созданы в файлах
-- 60-materials-resources.sql и 90-transformations-history.sql и в ветвях науки (химия, история, экология,
-- география); здесь — только параметры и ссылки на них.
-- Значения записаны точной дробью, условия — в note_ru, источник — в source. Метка строк — 'world:technology/100'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: World Steel Association (переработка стали и выплавка из лома); International Aluminium Institute
-- (переработка алюминия и экономия энергии); International Copper Study Group (вторичная медь); Confederation of
-- European Paper Industries (переработка бумаги и картона); BP Statistical Review of World Energy 2021 (запасы
-- нефти, газа и угля, доля ископаемого топлива); Royal Society of Chemistry (распространённость алюминия);
-- Encyclopaedia Britannica, статья «Iron»; Большая российская энциклопедия, статья «Железная руда»; учебное
-- пособие по лесоводству, раздел о восстановлении леса.

DELETE FROM rita_concept WHERE source = 'world:technology/100';
DELETE FROM rita_relation WHERE source = 'world:technology/100';
DELETE FROM rita_essence WHERE source = 'world:technology/100';
DELETE FROM rita_domain_member WHERE source = 'world:technology/100';
DELETE FROM rita_measure WHERE source LIKE 'world:technology/100%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:steel', 'recycling_rate', 'доля переработки стали', 70, 1, '%', 'ориентировочно; доля стали, возвращаемой в переработку после использования, в мире; оценка World Steel Association', 'kb', 'world:technology/100 — World Steel Association, сведения о переработке стали'),
  ('obj:steel', 'scrap_share_in_production', 'доля стали, выплавляемой из лома', 30, 1, '%', 'ориентировочно; доля мировой выплавки стали из лома, остальную сталь получают из руды; оценка World Steel Association', 'kb', 'world:technology/100 — World Steel Association, сведения о выплавке стали из лома'),
  ('obj:aluminium', 'recycling_rate', 'доля переработки алюминия', 75, 1, '%', 'ориентировочно; доля алюминия, возвращаемого в переработку после использования, в мире; оценка International Aluminium Institute', 'kb', 'world:technology/100 — International Aluminium Institute, сведения о переработке алюминия'),
  ('obj:aluminium', 'recycling_energy_saving', 'экономия энергии при переработке алюминия', 95, 1, '%', 'переработка алюминия требует около пяти процентов энергии, нужной для получения первичного металла', 'kb', 'world:technology/100 — International Aluminium Institute, сведения о переработке алюминия'),
  ('obj:aluminium', 'share_in_crust', 'доля алюминия в земной коре', 81, 10, '%', 'по массе; алюминий — самый распространённый металл в земной коре', 'kb', 'world:technology/100 — Royal Society of Chemistry, Periodic Table, Aluminium'),
  ('obj:copper', 'recycling_rate', 'доля переработки меди', 30, 1, '%', 'ориентировочно; доля меди, получаемой из лома, в мировом потреблении меди; оценка International Copper Study Group', 'kb', 'world:technology/100 — International Copper Study Group, сведения о вторичной меди'),
  ('obj:paper', 'recycling_rate_europe', 'доля переработки бумаги и картона в Европе', 74, 1, '%', 'около 2020 года; в мире доля переработки бумаги ниже, чем в Европе', 'kb', 'world:technology/100 — Confederation of European Paper Industries, статистика переработки бумаги и картона'),
  ('obj:forest', 'recovery_time', 'время восстановления леса', 80, 1, 'лет', 'типично для восстановления умеренного леса после вырубки; зависит от породы, климата и почв', 'kb', 'world:technology/100 — учебное пособие по лесоводству, раздел о восстановлении леса'),
  ('obj:oil', 'reserves_to_production', 'запасы нефти при нынешней добыче', 107, 2, 'лет', 'отношение доказанных запасов к годовой добыче в 2020 году; величина меняется при открытии месторождений и изменении добычи', 'kb', 'world:technology/100 — BP Statistical Review of World Energy 2021, раздел Oil'),
  ('obj:natural_gas', 'reserves_to_production', 'запасы природного газа при нынешней добыче', 244, 5, 'лет', 'отношение доказанных запасов к годовой добыче в 2020 году; величина меняется при открытии месторождений и изменении добычи', 'kb', 'world:technology/100 — BP Statistical Review of World Energy 2021, раздел Natural gas'),
  ('obj:coal', 'reserves_to_production', 'запасы угля при нынешней добыче', 139, 1, 'лет', 'отношение доказанных запасов к годовой добыче в 2020 году; величина меняется при открытии месторождений и изменении добычи', 'kb', 'world:technology/100 — BP Statistical Review of World Energy 2021, раздел Coal'),
  ('obj:iron', 'share_in_crust', 'доля железа в земной коре', 5, 1, '%', 'по массе; железо — один из самых распространённых элементов земной коры', 'kb', 'world:technology/100 — Encyclopaedia Britannica, статья «Iron»'),
  ('obj:ore', 'iron_content', 'содержание железа в руде', 60, 1, '%', 'типичное содержание железа в богатой железной руде; зависит от месторождения и минерала', 'kb', 'world:technology/100 — Большая российская энциклопедия, статья «Железная руда»'),
  ('obj:fossil_fuel', 'share_in_primary_energy', 'доля ископаемого топлива в мировом потреблении первичной энергии', 83, 1, '%', 'около 2020 года; доля в мировом потреблении первичной энергии, по оценке BP', 'kb', 'world:technology/100 — BP Statistical Review of World Energy 2021, раздел о первичной энергии');
