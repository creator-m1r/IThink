-- Смена агрегатного состояния: плавление, кристаллизация, сублимация и десублимация.
-- Метка строк: world:dynamics/dth/20.
DELETE FROM rita_concept WHERE source = 'world:dynamics/dth/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dth/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dth/20';
DELETE FROM rita_measure WHERE source LIKE 'world:dynamics/dth/20%';
DELETE FROM rita_process WHERE source = 'world:dynamics/dth/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dth/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dth/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dth/20';
DELETE FROM rita_param_sym WHERE sym IN ('T_phase', 'T_melt', 'T_sublime', 'rate_T', 'L_fusion');
DELETE FROM rita_process_role WHERE process IN ('proc:melting', 'proc:crystallization', 'proc:sublimation', 'proc:desublimation');
DELETE FROM rita_process_rule WHERE process IN ('proc:melting', 'proc:crystallization', 'proc:sublimation', 'proc:desublimation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:melting', 'proc:crystallization', 'proc:sublimation', 'proc:desublimation');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:wax', 'object', 'воск', '', '', 'm', 'kb', 'world:dynamics/dth/20', 'kb', 'воск — вещество, которое при нагревании переходит из твёрдого состояния в жидкое');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:wax', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:dynamics/dth/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:wax', 1, 'essential', 'is_a', 'obj:substance', 'воск — вещество, которое при нагревании переходит из твёрдого состояния в жидкое', 'world:dynamics/dth/20');

-- Таблица температур плавления и удельной теплоты плавления: А. В. Перышкин,
-- «Физика. 8 класс», приложения с тепловыми характеристиками веществ.
REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water', 'melting_temperature', 'температура плавления воды', 0, 1, '°C', 'при нормальном атмосферном давлении; для чистого льда', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:ice', 'melting_temperature', 'температура плавления льда', 0, 1, '°C', 'при нормальном атмосферном давлении', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:wax', 'melting_temperature', 'температура плавления воска', 60, 1, '°C', 'типичное табличное значение; состав воска влияет на температуру перехода', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:lead', 'melting_temperature', 'температура плавления свинца', 327, 1, '°C', 'при нормальном атмосферном давлении', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:tin', 'melting_temperature', 'температура плавления олова', 232, 1, '°C', 'при нормальном атмосферном давлении', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:iron', 'melting_temperature', 'температура плавления железа', 1539, 1, '°C', 'чистое железо при нормальном атмосферном давлении', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:aluminium', 'melting_temperature', 'температура плавления алюминия', 660, 1, '°C', 'при нормальном атмосферном давлении', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:copper', 'melting_temperature', 'температура плавления меди', 1083, 1, '°C', 'при нормальном атмосферном давлении', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:glass', 'melting_temperature', 'температура размягчения и плавления стекла', 1400, 1, '°C', 'типичное значение для стекла; состав стекла влияет на диапазон перехода', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица температур плавления'),
  ('obj:water', 'specific_latent_heat_fusion', 'удельная теплота плавления льда', 334000, 1, 'Дж/кг', 'при температуре плавления и нормальном атмосферном давлении', 'kb', 'world:dynamics/dth/20 — А. В. Перышкин, «Физика. 8 класс», таблица удельной теплоты плавления');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('T_phase', 'temperature', 'температура вещества', '°C', 1),
  ('T_melt', 'melting_temperature', 'температура плавления', '°C', 1),
  ('T_sublime', 'sublimation_temperature', 'температура сублимации', '°C', 1),
  ('rate_T', 'temperature_rate', 'скорость изменения температуры', '°C/с', 1),
  ('L_fusion', 'specific_latent_heat_fusion', 'удельная теплота плавления', 'Дж/кг', 1);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:melting', 'плавление', 'phase', 'твёрдое вещество получает теплоту и переходит в жидкое состояние при температуре выше температуры плавления; количество теплоты плавления Q = L·m', 'world:dynamics/dth/20'),
  ('proc:crystallization', 'кристаллизация', 'phase', 'жидкое вещество отдаёт теплоту и переходит в твёрдое состояние при охлаждении до температуры кристаллизации; процесс обратен плавлению', 'world:dynamics/dth/20'),
  ('proc:sublimation', 'сублимация', 'phase', 'твёрдое вещество переходит непосредственно в газообразное, минуя жидкое состояние; пример — сухой лёд', 'world:dynamics/dth/20'),
  ('proc:desublimation', 'десублимация', 'phase', 'газообразное вещество переходит непосредственно в твёрдое состояние; пример — образование инея', 'world:dynamics/dth/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:melting', 'agent', 'obj:heat', 'теплота'), ('proc:melting', 'object', 'obj:substance', 'твёрдое вещество'),
  ('proc:crystallization', 'object', 'obj:substance', 'жидкое вещество'),
  ('proc:sublimation', 'object', 'obj:substance', 'твёрдое вещество'),
  ('proc:desublimation', 'object', 'obj:substance', 'газообразное вещество');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:melting', 1, 'object.T', 'object.T + object.rate * dt', '°C', 'температура растёт при подводе теплоты; закон нагревания'),
  ('proc:melting', 2, 'agent.Q', 'object.m * object.L_fusion', 'Дж', 'количество теплоты плавления: Q = L·m; А. В. Перышкин, «Физика. 8 класс»'),
  ('proc:crystallization', 1, 'object.T', 'object.T - object.rate * dt', '°C', 'температура уменьшается при отдаче теплоты; обратный ход плавления'),
  ('proc:sublimation', 1, 'object.T', 'object.T + object.rate * dt', '°C', 'температура твёрдого вещества повышается до порога сублимации'),
  ('proc:desublimation', 1, 'object.T', 'object.T - object.rate * dt', '°C', 'температура газа уменьшается до порога десублимации');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:melting', 1, 'object.T > object.T_melt', 'object', 'жидкое', '', 1, 'вещество плавится: температура {object.T} °C выше температуры плавления {object.T_melt} °C; теплота {agent.Q} Дж'),
  ('proc:crystallization', 1, 'object.T <= object.T_melt', 'object', 'твёрдое', '', 1, 'вещество кристаллизуется: температура {object.T} °C достигла температуры кристаллизации {object.T_melt} °C'),
  ('proc:sublimation', 1, 'object.T > object.T_sublime', 'object', 'газообразное', '', 1, 'вещество сублимирует: температура {object.T} °C выше порога {object.T_sublime} °C'),
  ('proc:desublimation', 1, 'object.T <= object.T_sublime', 'object', 'твёрдое', '', 1, 'вещество десублимирует: газ превращается в твёрдое состояние при {object.T} °C');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:melting', 'is_a', 'proc:a_phase', 'переход через температуру плавления', 'world:dynamics/dth/20'),
  ('proc:melting', 'concept', 'obj:melting', NULL, 'world:dynamics/dth/20'),
  ('proc:melting', 'law', 'heat', 'Q = L·m', 'world:dynamics/dth/20'),
  ('proc:melting', 'causes', 'proc:crystallization', 'при последующем охлаждении возможен обратный переход', 'world:dynamics/dth/20'),
  ('proc:crystallization', 'is_a', 'proc:a_phase', 'обратный переход через температуру кристаллизации', 'world:dynamics/dth/20'),
  ('proc:crystallization', 'concept', 'obj:crystallization', NULL, 'world:dynamics/dth/20'),
  ('proc:crystallization', 'opposite', 'proc:melting', NULL, 'world:dynamics/dth/20'),
  ('proc:sublimation', 'is_a', 'proc:a_phase', 'переход через порог без жидкой стадии', 'world:dynamics/dth/20'),
  ('proc:sublimation', 'concept', 'obj:sublimation', NULL, 'world:dynamics/dth/20'),
  ('proc:sublimation', 'enables', 'proc:desublimation', 'охлаждение газа делает возможным обратный переход', 'world:dynamics/dth/20'),
  ('proc:desublimation', 'is_a', 'proc:a_phase', 'обратный переход газа в твёрдое состояние', 'world:dynamics/dth/20'),
  ('proc:desublimation', 'concept', 'obj:hoarfrost', 'иней — наглядный результат десублимации водяного пара', 'world:dynamics/dth/20'),
  ('proc:desublimation', 'opposite', 'proc:sublimation', NULL, 'world:dynamics/dth/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:melting', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dth/20'),
  ('proc:melting', 'proc:a_phase', 'object.q_limit', 'object.T_melt', 'world:dynamics/dth/20'),
  ('proc:crystallization', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dth/20'),
  ('proc:crystallization', 'proc:a_phase', 'object.q_limit', 'object.T_melt', 'world:dynamics/dth/20'),
  ('proc:sublimation', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dth/20'),
  ('proc:sublimation', 'proc:a_phase', 'object.q_limit', 'object.T_sublime', 'world:dynamics/dth/20'),
  ('proc:desublimation', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dth/20'),
  ('proc:desublimation', 'proc:a_phase', 'object.q_limit', 'object.T_sublime', 'world:dynamics/dth/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:water', 'твёрдый', 'жидкий', 'proc:melting', 'температура выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dth/20'),
  ('obj:water', 'жидкий', 'твёрдый', 'proc:crystallization', 'температура не выше температуры кристаллизации', 'self.T <= self.T_melt', 1, 'world:dynamics/dth/20'),
  ('obj:ice', 'твёрдый', 'жидкий', 'proc:melting', 'температура выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dth/20'),
  ('obj:ice', 'жидкий', 'твёрдый', 'proc:crystallization', 'температура не выше температуры кристаллизации', 'self.T <= self.T_melt', 1, 'world:dynamics/dth/20'),
  ('obj:metal', 'твёрдый', 'жидкий', 'proc:melting', 'температура выше температуры плавления металла', 'self.T > self.T_melt', 1, 'world:dynamics/dth/20'),
  ('obj:metal', 'жидкий', 'твёрдый', 'proc:crystallization', 'температура не выше температуры кристаллизации металла', 'self.T <= self.T_melt', 1, 'world:dynamics/dth/20'),
  ('obj:wax', 'твёрдый', 'жидкий', 'proc:melting', 'температура выше температуры плавления воска', 'self.T > self.T_melt', 1, 'world:dynamics/dth/20'),
  ('obj:wax', 'жидкий', 'твёрдый', 'proc:crystallization', 'температура не выше температуры кристаллизации воска', 'self.T <= self.T_melt', 1, 'world:dynamics/dth/20');
