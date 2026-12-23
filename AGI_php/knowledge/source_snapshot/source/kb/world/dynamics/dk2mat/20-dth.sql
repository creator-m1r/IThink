-- Динамические свойства неметаллов, жидкостей, газов и неметаллических материалов.
-- Метка строк: world:dynamics/dk2mat/20.
-- Владельцы количественных процессов находятся в dth и dch; здесь только
-- недостающие параметры, связи и состояния перечисленных веществ.

DELETE FROM rita_measure WHERE source LIKE 'world:dynamics/dk2mat/20%';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2mat/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2mat/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2mat/20';

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('rho', 'density', 'плотность', 'кг/м³', 1),
  ('lambda', 'thermal_conductivity', 'теплопроводность', 'Вт/(м·К)', 1),
  ('T_melt', 'melting_temperature', 'температура плавления', '°C', 1),
  ('T_boil', 'boiling_temperature', 'температура кипения', '°C', 1),
  ('T_sub', 'sublimation_temperature', 'температура сублимации', '°C', 1);

-- Плотность и теплопроводность при комнатной температуре; для газов —
-- при 0 °C и нормальном давлении. Источник: CRC Handbook of Chemistry
-- and Physics, таблицы физических свойств; значения для составных материалов
-- являются типичными и не заменяют марку или состав.
REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water', 'density', 'плотность воды', 998, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/20 — CRC Handbook of Chemistry and Physics, свойства воды'),
  ('obj:water', 'thermal_conductivity', 'теплопроводность воды', 6, 10, 'Вт/(м·К)', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/20 — CRC Handbook of Chemistry and Physics, свойства воды'),
  ('obj:air', 'density', 'плотность воздуха', 1225, 1000, 'кг/м³', 'при 15 °C и нормальном давлении', 'kb', 'world:dynamics/dk2mat/20 — CRC Handbook of Chemistry and Physics, свойства влажного воздуха'),
  ('obj:air', 'thermal_conductivity', 'теплопроводность воздуха', 26, 1000, 'Вт/(м·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/20 — CRC Handbook of Chemistry and Physics, свойства воздуха'),
  ('obj:nitrogen', 'density', 'плотность азота', 1251, 1000, 'кг/м³', 'газ при 0 °C и нормальном давлении', 'kb', 'world:dynamics/dk2mat/20 — NIST Chemistry WebBook, nitrogen'),
  ('obj:nitrogen', 'melting_temperature', 'температура плавления азота', -210, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/20 — NIST Chemistry WebBook, nitrogen'),
  ('obj:nitrogen', 'boiling_temperature', 'температура кипения азота', -196, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/20 — NIST Chemistry WebBook, nitrogen'),
  ('obj:oxygen', 'density', 'плотность кислорода', 1429, 1000, 'кг/м³', 'газ при 0 °C и нормальном давлении', 'kb', 'world:dynamics/dk2mat/20 — NIST Chemistry WebBook, oxygen'),
  ('obj:oxygen', 'melting_temperature', 'температура плавления кислорода', -219, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/20 — NIST Chemistry WebBook, oxygen'),
  ('obj:oxygen', 'boiling_temperature', 'температура кипения кислорода', -183, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/20 — NIST Chemistry WebBook, oxygen'),
  ('obj:carbon_dioxide', 'density', 'плотность углекислого газа', 1977, 1000, 'кг/м³', 'газ при 0 °C и нормальном давлении', 'kb', 'world:dynamics/dk2mat/20 — NIST Chemistry WebBook, carbon dioxide'),
  ('obj:carbon_dioxide', 'sublimation_temperature', 'температура сублимации углекислого газа', -785, 10, '°C', 'при нормальном давлении; жидкая фаза при этом давлении не образуется', 'kb', 'world:dynamics/dk2mat/20 — NIST Chemistry WebBook, carbon dioxide'),
  ('obj:ethanol', 'density', 'плотность этанола', 789, 1, 'кг/м³', 'безводный этанол при 20 °C', 'kb', 'world:dynamics/dk2mat/20 — CRC Handbook of Chemistry and Physics, ethanol'),
  ('obj:oil', 'density', 'плотность нефти', 850, 1, 'кг/м³', 'типичная сырая нефть; зависит от месторождения и состава', 'kb', 'world:dynamics/dk2mat/20 — Encyclopaedia Britannica, petroleum; CRC Handbook of Chemistry and Physics'),
  ('obj:glass', 'density', 'плотность натрий-кальциевого стекла', 2500, 1, 'кг/м³', 'типичное оконное стекло при комнатной температуре', 'kb', 'world:dynamics/dk2mat/20 — Encyclopaedia Britannica, glass'),
  ('obj:plastic', 'density', 'плотность пластмассы', 950, 1, 'кг/м³', 'типичное значение для полиэтилена; полимер и наполнители меняют значение', 'kb', 'world:dynamics/dk2mat/20 — Encyclopaedia Britannica, polyethylene'),
  ('obj:wood', 'density', 'плотность древесины', 520, 1, 'кг/м³', 'сосна при влажности около 12 процентов', 'kb', 'world:dynamics/dk2mat/20 — USDA Forest Products Laboratory, Wood Handbook'),
  ('obj:concrete', 'density', 'плотность бетона', 2400, 1, 'кг/м³', 'тяжёлый бетон на плотных заполнителях', 'kb', 'world:dynamics/dk2mat/20 — СП 63.13330.2018'),
  ('obj:rubber', 'density', 'плотность резины', 1200, 1, 'кг/м³', 'типичная резина; состав и наполнители меняют значение', 'kb', 'world:dynamics/dk2mat/20 — Большая российская энциклопедия, статья «Резина»');

-- Существующие процессы получают материал в системе только через состояния;
-- их роли, правила и переходы принадлежат файлам-владельцам dth/dch.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:combustion', 'enables', 'proc:carbon_dioxide_release', 'горение углеродсодержащего вещества может образовывать углекислый газ', 'world:dynamics/dk2mat/20'),
  ('proc:convection', 'part_of', 'proc:heating', 'перенос теплоты потоком жидкости или газа является способом нагрева', 'world:dynamics/dk2mat/20'),
  ('proc:dissolution', 'enables', 'proc:evaporation', 'испарение растворителя может концентрировать раствор', 'world:dynamics/dk2mat/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:nitrogen', 'твёрдый', 'жидкий', 'proc:melting', 'температура азота выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/20'),
  ('obj:nitrogen', 'жидкий', 'газообразный', 'proc:boiling', 'температура азота достигла температуры кипения', 'self.T >= self.T_boil', 1, 'world:dynamics/dk2mat/20'),
  ('obj:oxygen', 'твёрдый', 'жидкий', 'proc:melting', 'температура кислорода выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/20'),
  ('obj:oxygen', 'жидкий', 'газообразный', 'proc:boiling', 'температура кислорода достигла температуры кипения', 'self.T >= self.T_boil', 1, 'world:dynamics/dk2mat/20'),
  ('obj:carbon_dioxide', 'твёрдый', 'газообразный', 'proc:sublimation', 'температура углекислого газа выше точки сублимации', 'self.T > self.T_sub', 1, 'world:dynamics/dk2mat/20'),
  ('obj:carbon_dioxide', 'газообразный', 'твёрдый', 'proc:desublimation', 'температура углекислого газа не выше точки сублимации', 'self.T <= self.T_sub', 1, 'world:dynamics/dk2mat/20');

-- Сцены с одинаковым входом для проверки зависимости от среды:
-- php Rita/tools/dynamics.php --process=proc:melting --env=exec:earth_surface --roles=object:obj:nitrogen --set=object.T:-220,object.rate:2,object.T_melt:-210
-- php Rita/tools/dynamics.php --process=proc:melting --env=exec:moon_surface --roles=object:obj:nitrogen --set=object.T:-220,object.rate:2,object.T_melt:-210
