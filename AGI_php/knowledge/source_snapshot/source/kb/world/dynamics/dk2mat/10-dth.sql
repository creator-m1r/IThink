-- Динамические свойства металлов и сплавов для тепловых и механических процессов.
-- Метка строк: world:dynamics/dk2mat/10. Значения приведены для чистых металлов
-- или указанного состояния сплава при комнатной температуре и нормальном давлении.
-- Источники: CRC Handbook of Chemistry and Physics; ASM Handbook, тома 1 и 2;
-- ГОСТ 380-2005, ГОСТ 19281-2014, ГОСТ 4543-2016, ГОСТ 4784-2019.

DELETE FROM rita_measure WHERE source LIKE 'world:dynamics/dk2mat/10%';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2mat/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2mat/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2mat/10';
DELETE FROM rita_param_sym WHERE (sym, param) IN
  (('rho', 'density'), ('c', 'specific_heat_capacity'), ('lambda', 'thermal_conductivity'),
   ('E', 'elastic_modulus'), ('sigma_b', 'tensile_strength'));

-- Символы процесса связаны с параметрами картины мира. T_melt и T_boil уже
-- объявлены владельцами процессов фазового перехода и здесь не переопределяются.
REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('rho', 'density', 'плотность', 'кг/м³', 1),
  ('c', 'specific_heat_capacity', 'удельная теплоёмкость', 'Дж/(кг·К)', 1),
  ('lambda', 'thermal_conductivity', 'теплопроводность', 'Вт/(м·К)', 1),
  ('E', 'elastic_modulus', 'модуль упругости', 'Па', 1),
  ('sigma_b', 'tensile_strength', 'предел прочности при растяжении', 'Па', 1000000);

-- Табличные значения: для величин, зависящих от марки и состояния, условие
-- оставлено в note_ru; предел прочности дан в МПа, остальные единицы указаны явно.
REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:iron', 'density', 'плотность', 7870, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, таблица свойств железа'),
  ('obj:iron', 'specific_heat_capacity', 'удельная теплоёмкость', 460, 1, 'Дж/(кг·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплоёмкостей'),
  ('obj:iron', 'thermal_conductivity', 'теплопроводность', 80, 1, 'Вт/(м·К)', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, таблица свойств железа'),
  ('obj:iron', 'melting_temperature', 'температура плавления', 1538, 1, '°C', 'чистое железо при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, таблица температур плавления'),
  ('obj:iron', 'boiling_temperature', 'температура кипения', 2862, 1, '°C', 'чистое железо при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, таблица температур кипения'),
  ('obj:iron', 'elastic_modulus', 'модуль упругости', 211, 1, 'ГПа', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 1, свойства железа'),
  ('obj:iron', 'tensile_strength', 'предел прочности при растяжении', 200, 1, 'МПа', 'технически чистое железо, ориентировочное значение при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 1, свойства железа'),
  ('obj:aluminium', 'density', 'плотность', 2700, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Aluminium'),
  ('obj:aluminium', 'specific_heat_capacity', 'удельная теплоёмкость', 900, 1, 'Дж/(кг·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства алюминия'),
  ('obj:aluminium', 'thermal_conductivity', 'теплопроводность', 237, 1, 'Вт/(м·К)', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства алюминия'),
  ('obj:aluminium', 'melting_temperature', 'температура плавления', 660, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Aluminium'),
  ('obj:aluminium', 'boiling_temperature', 'температура кипения', 2519, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Aluminium'),
  ('obj:aluminium', 'elastic_modulus', 'модуль упругости', 70, 1, 'ГПа', 'технически чистый алюминий при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства алюминия'),
  ('obj:aluminium', 'tensile_strength', 'предел прочности при растяжении', 90, 1, 'МПа', 'технически чистый алюминий в отожжённом состоянии', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства алюминия'),
  ('obj:copper', 'density', 'плотность', 8960, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Copper'),
  ('obj:copper', 'specific_heat_capacity', 'удельная теплоёмкость', 390, 1, 'Дж/(кг·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплоёмкостей'),
  ('obj:copper', 'thermal_conductivity', 'теплопроводность', 401, 1, 'Вт/(м·К)', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства меди'),
  ('obj:copper', 'melting_temperature', 'температура плавления', 1085, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Copper'),
  ('obj:copper', 'boiling_temperature', 'температура кипения', 2562, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Copper'),
  ('obj:copper', 'elastic_modulus', 'модуль упругости', 110, 1, 'ГПа', 'отожжённая медь при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства меди'),
  ('obj:copper', 'tensile_strength', 'предел прочности при растяжении', 220, 1, 'МПа', 'отожжённая медь при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства меди'),
  ('obj:gold', 'density', 'плотность', 19300, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Gold'),
  ('obj:gold', 'specific_heat_capacity', 'удельная теплоёмкость', 129, 1, 'Дж/(кг·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства золота'),
  ('obj:gold', 'thermal_conductivity', 'теплопроводность', 318, 1, 'Вт/(м·К)', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства золота'),
  ('obj:gold', 'melting_temperature', 'температура плавления', 1064, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Gold'),
  ('obj:gold', 'boiling_temperature', 'температура кипения', 2856, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Gold'),
  ('obj:gold', 'elastic_modulus', 'модуль упругости', 79, 1, 'ГПа', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства золота'),
  ('obj:gold', 'tensile_strength', 'предел прочности при растяжении', 120, 1, 'МПа', 'отожжённое золото высокой чистоты, ориентировочно', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства золота'),
  ('obj:silver', 'density', 'плотность', 10500, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Silver'),
  ('obj:silver', 'specific_heat_capacity', 'удельная теплоёмкость', 235, 1, 'Дж/(кг·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства серебра'),
  ('obj:silver', 'thermal_conductivity', 'теплопроводность', 429, 1, 'Вт/(м·К)', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства серебра'),
  ('obj:silver', 'melting_temperature', 'температура плавления', 962, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Silver'),
  ('obj:silver', 'boiling_temperature', 'температура кипения', 2162, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — Royal Society of Chemistry, Periodic Table, Silver'),
  ('obj:silver', 'elastic_modulus', 'модуль упругости', 83, 1, 'ГПа', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства серебра'),
  ('obj:silver', 'tensile_strength', 'предел прочности при растяжении', 170, 1, 'МПа', 'отожжённое серебро, ориентировочно', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства серебра'),
  ('obj:mercury', 'density', 'плотность', 13546, 1, 'кг/м³', 'при 20 °C; ртуть жидкая', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства ртути'),
  ('obj:mercury', 'specific_heat_capacity', 'удельная теплоёмкость', 140, 1, 'Дж/(кг·К)', 'при комнатной температуре; ртуть жидкая', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства ртути'),
  ('obj:mercury', 'thermal_conductivity', 'теплопроводность', 8, 1, 'Вт/(м·К)', 'при комнатной температуре; ртуть жидкая', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства ртути'),
  ('obj:mercury', 'melting_temperature', 'температура плавления', -39, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — справочник физических величин, свойства ртути'),
  ('obj:mercury', 'boiling_temperature', 'температура кипения', 357, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — справочник физических величин, свойства ртути');

-- Свойства сплавов и остальных металлов в этой задаче. Для марок сталей
-- используются минимальные или справочные значения из стандартов.
REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:zinc', 'density', 'плотность', 7140, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства цинка'),
  ('obj:zinc', 'specific_heat_capacity', 'удельная теплоёмкость', 388, 1, 'Дж/(кг·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства цинка'),
  ('obj:zinc', 'thermal_conductivity', 'теплопроводность', 116, 1, 'Вт/(м·К)', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства цинка'),
  ('obj:zinc', 'melting_temperature', 'температура плавления', 420, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства цинка'),
  ('obj:zinc', 'boiling_temperature', 'температура кипения', 907, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства цинка'),
  ('obj:zinc', 'elastic_modulus', 'модуль упругости', 108, 1, 'ГПа', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства цинка'),
  ('obj:zinc', 'tensile_strength', 'предел прочности при растяжении', 120, 1, 'МПа', 'технически чистый цинк, ориентировочно', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства цинка'),
  ('obj:lead', 'density', 'плотность', 11340, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства свинца'),
  ('obj:lead', 'specific_heat_capacity', 'удельная теплоёмкость', 129, 1, 'Дж/(кг·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства свинца'),
  ('obj:lead', 'thermal_conductivity', 'теплопроводность', 35, 1, 'Вт/(м·К)', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства свинца'),
  ('obj:lead', 'melting_temperature', 'температура плавления', 327, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства свинца'),
  ('obj:lead', 'boiling_temperature', 'температура кипения', 1749, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства свинца'),
  ('obj:lead', 'elastic_modulus', 'модуль упругости', 16, 1, 'ГПа', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства свинца'),
  ('obj:lead', 'tensile_strength', 'предел прочности при растяжении', 18, 1, 'МПа', 'технически чистый свинец, ориентировочно', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства свинца'),
  ('obj:tin', 'density', 'плотность', 7310, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства олова'),
  ('obj:tin', 'specific_heat_capacity', 'удельная теплоёмкость', 228, 1, 'Дж/(кг·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства олова'),
  ('obj:tin', 'thermal_conductivity', 'теплопроводность', 67, 1, 'Вт/(м·К)', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства олова'),
  ('obj:tin', 'melting_temperature', 'температура плавления', 232, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства олова'),
  ('obj:tin', 'boiling_temperature', 'температура кипения', 2602, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства олова'),
  ('obj:tin', 'elastic_modulus', 'модуль упругости', 50, 1, 'ГПа', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства олова'),
  ('obj:tin', 'tensile_strength', 'предел прочности при растяжении', 15, 1, 'МПа', 'технически чистое олово, ориентировочно', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства олова'),
  ('obj:titanium', 'density', 'плотность', 4500, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:dynamics/dk2mat/10 — Большая российская энциклопедия, статья «Титан»'),
  ('obj:titanium', 'specific_heat_capacity', 'удельная теплоёмкость', 520, 1, 'Дж/(кг·К)', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — Большая российская энциклопедия, статья «Титан»'),
  ('obj:titanium', 'thermal_conductivity', 'теплопроводность', 22, 1, 'Вт/(м·К)', 'технически чистый титан при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — Большая российская энциклопедия, статья «Титан»'),
  ('obj:titanium', 'melting_temperature', 'температура плавления', 1668, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — Большая российская энциклопедия, статья «Титан»'),
  ('obj:titanium', 'boiling_temperature', 'температура кипения', 3287, 1, '°C', 'при нормальном давлении', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства титана'),
  ('obj:titanium', 'elastic_modulus', 'модуль упругости', 116, 1, 'ГПа', 'технически чистый титан при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства титана'),
  ('obj:titanium', 'tensile_strength', 'предел прочности при растяжении', 300, 1, 'МПа', 'технически чистый титан, ориентировочно', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства титана'),
  ('obj:brass', 'density', 'плотность', 8500, 1, 'кг/м³', 'латунь с содержанием меди около 60 процентов', 'kb', 'world:dynamics/dk2mat/10 — Большая российская энциклопедия, статья «Латунь»'),
  ('obj:brass', 'specific_heat_capacity', 'удельная теплоёмкость', 380, 1, 'Дж/(кг·К)', 'типичная латунь при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:brass', 'thermal_conductivity', 'теплопроводность', 120, 1, 'Вт/(м·К)', 'типичная латунь при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:brass', 'melting_temperature', 'температура плавления', 900, 1, '°C', 'типичная латунь; состав влияет на диапазон плавления', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:brass', 'boiling_temperature', 'температура кипения', 2300, 1, '°C', 'ориентировочное значение для типичной латуни; зависит от состава', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства медных сплавов'),
  ('obj:brass', 'elastic_modulus', 'модуль упругости', 100, 1, 'ГПа', 'типичная латунь при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:brass', 'tensile_strength', 'предел прочности при растяжении', 300, 1, 'МПа', 'типичная латунь, состояние и состав влияют на значение', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:bronze', 'density', 'плотность', 8800, 1, 'кг/м³', 'типичная оловянная бронза', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:bronze', 'specific_heat_capacity', 'удельная теплоёмкость', 380, 1, 'Дж/(кг·К)', 'типичная оловянная бронза при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:bronze', 'thermal_conductivity', 'теплопроводность', 60, 1, 'Вт/(м·К)', 'типичная оловянная бронза при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:bronze', 'melting_temperature', 'температура плавления', 950, 1, '°C', 'типичная оловянная бронза; состав влияет на диапазон плавления', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:bronze', 'boiling_temperature', 'температура кипения', 2300, 1, '°C', 'ориентировочное значение для типичной бронзы; зависит от состава', 'kb', 'world:dynamics/dk2mat/10 — CRC Handbook of Chemistry and Physics, свойства медных сплавов'),
  ('obj:bronze', 'elastic_modulus', 'модуль упругости', 110, 1, 'ГПа', 'типичная оловянная бронза при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:bronze', 'tensile_strength', 'предел прочности при растяжении', 250, 1, 'МПа', 'типичная оловянная бронза, состояние и состав влияют на значение', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2, свойства медных сплавов'),
  ('obj:steel_st3', 'density', 'плотность', 7850, 1, 'кг/м³', 'сталь Ст3 при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — справочник физических свойств конструкционных сталей'),
  ('obj:steel_st3', 'thermal_conductivity', 'теплопроводность', 50, 1, 'Вт/(м·К)', 'сталь Ст3 при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — справочник теплофизических свойств сталей'),
  ('obj:steel_st3', 'melting_temperature', 'температура плавления', 1530, 1, '°C', 'углеродистая сталь; состав влияет на диапазон', 'kb', 'world:dynamics/dk2mat/10 — справочник сталей'),
  ('obj:steel_st3', 'elastic_modulus', 'модуль упругости', 210, 1, 'ГПа', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ГОСТ 380-2005, сталь Ст3сп'),
  ('obj:steel_st3', 'tensile_strength', 'предел прочности при растяжении', 370, 1, 'МПа', 'минимальное значение для Ст3сп, прокат до 20 мм', 'kb', 'world:dynamics/dk2mat/10 — ГОСТ 380-2005'),
  ('obj:alloy_amg6', 'density', 'плотность', 2640, 1, 'кг/м³', 'отожжённый сплав АМг6 при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ГОСТ 4784-2019'),
  ('obj:alloy_amg6', 'specific_heat_capacity', 'удельная теплоёмкость', 900, 1, 'Дж/(кг·К)', 'отожжённый сплав АМг6 при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — справочные данные по сплаву АМг6'),
  ('obj:alloy_amg6', 'thermal_conductivity', 'теплопроводность', 120, 1, 'Вт/(м·К)', 'отожжённый сплав АМг6 при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ГОСТ 4784-2019'),
  ('obj:alloy_amg6', 'melting_temperature', 'температура плавления', 635, 1, '°C', 'сплав АМг6; диапазон зависит от состава', 'kb', 'world:dynamics/dk2mat/10 — справочник алюминиевых сплавов'),
  ('obj:alloy_amg6', 'elastic_modulus', 'модуль упругости', 70, 1, 'ГПа', 'при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2'),
  ('obj:alloy_amg6', 'tensile_strength', 'предел прочности при растяжении', 320, 1, 'МПа', 'минимальное значение для отожжённого АМг6', 'kb', 'world:dynamics/dk2mat/10 — ГОСТ 4784-2019'),
  ('obj:alloy_d16', 'density', 'плотность', 2800, 1, 'кг/м³', 'сплав Д16Т при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ГОСТ 4784-2019'),
  ('obj:alloy_d16', 'specific_heat_capacity', 'удельная теплоёмкость', 880, 1, 'Дж/(кг·К)', 'сплав Д16Т при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — справочные данные по сплаву Д16'),
  ('obj:alloy_d16', 'thermal_conductivity', 'теплопроводность', 160, 1, 'Вт/(м·К)', 'сплав Д16Т при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ГОСТ 4784-2019'),
  ('obj:alloy_d16', 'melting_temperature', 'температура плавления', 640, 1, '°C', 'сплав Д16; диапазон зависит от состава', 'kb', 'world:dynamics/dk2mat/10 — справочник алюминиевых сплавов'),
  ('obj:alloy_d16', 'elastic_modulus', 'модуль упругости', 72, 1, 'ГПа', 'сплав Д16Т при комнатной температуре', 'kb', 'world:dynamics/dk2mat/10 — ASM Handbook, том 2'),
  ('obj:alloy_d16', 'tensile_strength', 'предел прочности при растяжении', 440, 1, 'МПа', 'минимальное значение для Д16Т после естественного старения', 'kb', 'world:dynamics/dk2mat/10 — ГОСТ 4784-2019');

-- Связи с уже существующими процессами-владельцами: роли, правила и переходы
-- остаются в dth/dyn2, здесь добавляется только место в общей системе процессов.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:heating', 'enables', 'proc:melting', 'нагрев металла до температуры плавления делает возможным фазовый переход', 'world:dynamics/dk2mat/10'),
  ('proc:thermal_conduction', 'enables', 'proc:heating', 'теплопроводность переносит теплоту к металлу', 'world:dynamics/dk2mat/10'),
  ('proc:melting', 'part_of', 'proc:casting', 'плавление металла является стадией получения отливки', 'world:dynamics/dk2mat/10'),
  ('proc:melting', 'causes', 'proc:crystallization', 'последующее охлаждение расплава приводит к обратному затвердеванию', 'world:dynamics/dk2mat/10'),
  ('proc:stretching', 'law', 'law:hooke_tension', 'упругая стадия нагружения материала подчиняется закону Гука', 'world:dynamics/dk2mat/10'),
  ('proc:stretching', 'concept', 'obj:material_elasticity', 'упругость материала определяет обратимую деформацию', 'world:dynamics/dk2mat/10'),
  ('proc:tensile_rupture', 'concept', 'obj:tensile_limit', 'разрушение связано с пределом прочности при растяжении', 'world:dynamics/dk2mat/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:melting', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dk2mat/10'),
  ('proc:melting', 'proc:a_phase', 'object.q_limit', 'object.T_melt', 'world:dynamics/dk2mat/10'),
  ('proc:stretching', 'proc:a_threshold', 'object.q_limit', 'object.sigma_b', 'world:dynamics/dk2mat/10'),
  ('proc:tensile_rupture', 'proc:a_failure', 'object.q_limit', 'object.sigma_b', 'world:dynamics/dk2mat/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:iron', 'твёрдый', 'жидкий', 'proc:melting', 'температура железа выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:aluminium', 'твёрдый', 'жидкий', 'proc:melting', 'температура алюминия выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:copper', 'твёрдый', 'жидкий', 'proc:melting', 'температура меди выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:gold', 'твёрдый', 'жидкий', 'proc:melting', 'температура золота выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:silver', 'твёрдый', 'жидкий', 'proc:melting', 'температура серебра выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:zinc', 'твёрдый', 'жидкий', 'proc:melting', 'температура цинка выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:lead', 'твёрдый', 'жидкий', 'proc:melting', 'температура свинца выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:tin', 'твёрдый', 'жидкий', 'proc:melting', 'температура олова выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:titanium', 'твёрдый', 'жидкий', 'proc:melting', 'температура титана выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:brass', 'твёрдый', 'жидкий', 'proc:melting', 'температура латуни выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:bronze', 'твёрдый', 'жидкий', 'proc:melting', 'температура бронзы выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:steel_st3', 'твёрдый', 'жидкий', 'proc:melting', 'температура стали Ст3 выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:alloy_amg6', 'твёрдый', 'жидкий', 'proc:melting', 'температура сплава АМг6 выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10'),
  ('obj:alloy_d16', 'твёрдый', 'жидкий', 'proc:melting', 'температура сплава Д16 выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/10');

-- Сцены для приёмки: один и тот же образец железа плавится в обеих средах;
-- набор чисел сцены задан явно, а не является новым табличным фактом.
-- Earth: php Rita/tools/dynamics.php --process=proc:melting --env=exec:earth_surface --roles=agent:obj:heat,object:obj:iron --set=object.T:1500,object.rate:20,object.T_melt:1538,object.m:1,object.L_fusion:247000
-- Moon:  php Rita/tools/dynamics.php --process=proc:melting --env=exec:moon_surface --roles=agent:obj:heat,object:obj:iron --set=object.T:1500,object.rate:20,object.T_melt:1538,object.m:1,object.L_fusion:247000
