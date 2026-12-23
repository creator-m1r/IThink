-- Тепловые процессы: кипение, испарение и конденсация.
-- Метка строк: world:dynamics/dth/30. Порог кипения зависит от давления среды;
-- числовые пороги конкретной сцены задаются входом, а табличные параметры имеют источник.
DELETE FROM rita_concept WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_measure WHERE source LIKE 'world:dynamics/dth/30%';
DELETE FROM rita_law WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dth/30';
DELETE FROM rita_param_sym WHERE sym IN ('T_boil', 'T_cond', 'L_vap', 'm_vapor', 'rate_vapor');
DELETE FROM rita_process_role WHERE process IN ('proc:boiling', 'proc:evaporation', 'proc:condensation');
DELETE FROM rita_process_rule WHERE process IN ('proc:boiling', 'proc:evaporation', 'proc:condensation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:boiling', 'proc:evaporation', 'proc:condensation');
DELETE FROM rita_process_rule WHERE process IN ('proc:thermal_conduction', 'proc:convection', 'proc:thermal_radiation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:thermal_conduction', 'proc:convection', 'proc:thermal_radiation');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:evaporation', 'object', 'испарение', '', '', 'n', 'kb', 'world:dynamics/dth/30', 'kb', 'испарение — переход вещества с поверхности жидкости в газообразное состояние при любой температуре'),
  ('obj:condensation', 'object', 'конденсация', '', '', 'f', 'kb', 'world:dynamics/dth/30', 'kb', 'конденсация — переход вещества из газообразного состояния в жидкое при охлаждении или повышении давления');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:evaporation', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dth/30', 'kb'),
  ('obj:condensation', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dth/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:evaporation', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'испарение — переход вещества с поверхности жидкости в газообразное состояние при любой температуре', 'world:dynamics/dth/30'),
  ('obj:condensation', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'конденсация — переход вещества из газообразного состояния в жидкое при охлаждении или повышении давления', 'world:dynamics/dth/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:evaporation', 'world:dynamics/dth/30'),
  ('dom:science.physics', 'obj:condensation', 'world:dynamics/dth/30');

-- Табличные значения при нормальном атмосферном давлении. Источники: А. В. Перышкин,
-- «Физика. 8 класс»; CRC Handbook of Chemistry and Physics.
REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water', 'boiling_temperature', 'температура кипения воды', 100, 1, '°C', 'при нормальном атмосферном давлении; чистая вода', 'kb', 'world:dynamics/dth/30 — А. В. Перышкин, «Физика. 8 класс», таблица тепловых характеристик'),
  ('obj:ethanol', 'boiling_temperature', 'температура кипения этанола', 784, 10, '°C', 'при нормальном атмосферном давлении', 'kb', 'world:dynamics/dth/30 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:mercury', 'boiling_temperature', 'температура кипения ртути', 357, 1, '°C', 'при нормальном атмосферном давлении', 'kb', 'world:dynamics/dth/30 — справочник физических величин, температуры кипения металлов'),
  ('obj:water', 'specific_latent_heat_vaporization', 'удельная теплота парообразования воды', 2260000, 1, 'Дж/кг', 'для кипения при ста градусах Цельсия и нормальном давлении', 'kb', 'world:dynamics/dth/30 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплот');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('T_boil', 'boiling_temperature', 'температура кипения', '°C', 1),
  ('T_cond', 'condensation_temperature', 'температура конденсации', '°C', 1),
  ('L_vap', 'specific_latent_heat_vaporization', 'удельная теплота парообразования', 'Дж/кг', 1),
  ('m_vapor', 'vapor_mass', 'масса пара', 'кг', 1),
  ('rate_vapor', 'vaporization_rate', 'скорость изменения массы пара', 'кг/с', 1);

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:latent_vaporization', 'удельная теплота парообразования', 'Q = L_v*m', 'количество теплоты для парообразования массы вещества равно произведению удельной теплоты парообразования на массу; А. В. Перышкин, «Физика. 8 класс»', 'world:dynamics/dth/30'),
  ('law:boiling_pressure', 'зависимость температуры кипения от давления', 'T_boil = f(p)', 'температура кипения определяется равенством давления насыщенного пара и давления среды; при уменьшении давления температура кипения понижается, при увеличении повышается; А. В. Перышкин, «Физика. 8 класс»', 'world:dynamics/dth/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:latent_vaporization', 1, 'obj:heat', 'Q', 'Дж', 'world:dynamics/dth/30'),
  ('law:latent_vaporization', 2, 'obj:physical_quantity', 'L_v', 'Дж/кг', 'world:dynamics/dth/30'),
  ('law:latent_vaporization', 3, 'obj:mass', 'm', 'кг', 'world:dynamics/dth/30'),
  ('law:boiling_pressure', 1, 'obj:temperature', 'T_boil', '°C', 'world:dynamics/dth/30'),
  ('law:boiling_pressure', 2, 'obj:pressure', 'p', 'Па', 'world:dynamics/dth/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:boiling', 'кипение', 'phase', 'кипение — парообразование во всём объёме жидкости при температуре кипения; температура кипения зависит от давления среды', 'world:dynamics/dth/30'),
  ('proc:evaporation', 'испарение', 'phase', 'испарение — убыль жидкости с поверхности и переход её частиц в газ при любой температуре', 'world:dynamics/dth/30'),
  ('proc:condensation', 'конденсация', 'phase', 'конденсация — переход пара в жидкость; обратна испарению и сопровождается отдачей теплоты', 'world:dynamics/dth/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:boiling', 'agent', 'obj:heat', 'подводимая теплота'),
  ('proc:boiling', 'object', 'obj:liquid', 'жидкость'),
  ('proc:boiling', 'medium', 'obj:substance', 'среда с давлением'),
  ('proc:evaporation', 'object', 'obj:liquid', 'испаряющаяся жидкость'),
  ('proc:evaporation', 'medium', 'obj:gas', 'газовая среда'),
  ('proc:condensation', 'object', 'obj:gas', 'пар'),
  ('proc:condensation', 'medium', 'obj:substance', 'охлаждающая среда');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:boiling', 1, 'object.T', 'object.T + object.rate * dt', '°C', 'температура жидкости растёт при подводе теплоты до порога кипения'),
  ('proc:boiling', 2, 'agent.Q', 'object.m * object.L_vap', 'Дж', 'Q = L_v·m; удельная теплота парообразования, А. В. Перышкин, «Физика. 8 класс»'),
  ('proc:evaporation', 1, 'object.q', 'max(0, object.q - object.rate * dt)', 'кг', 'масса жидкости убывает на поток испарения; схема proc:a_depletion'),
  ('proc:condensation', 1, 'object.q', 'object.q + object.rate * dt', 'кг', 'масса конденсата возрастает на поток из пара; обратный баланс испарения');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:boiling', 1, 'object.T >= object.T_boil and exec.p >= 0', 'object', 'пар', '', 1, 'жидкость кипит: температура {object.T} °C достигла порога {object.T_boil} °C при давлении среды {exec.p} Па'),
  ('proc:evaporation', 1, 'object.q <= 0', 'object', 'испарилась', '', 1, 'жидкость испарилась: запас массы исчерпан'),
  ('proc:condensation', 1, 'object.T <= object.T_cond and exec.p >= 0', 'object', 'жидкость', '', 1, 'пар конденсируется: температура {object.T} °C не выше порога {object.T_cond} °C при давлении среды {exec.p} Па');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:boiling', 'is_a', 'proc:a_phase', 'переход жидкости в пар через температурный порог', 'world:dynamics/dth/30'),
  ('proc:boiling', 'is_a', 'proc:a_threshold', 'кипение начинается при достижении температуры кипения', 'world:dynamics/dth/30'),
  ('proc:boiling', 'concept', 'obj:boiling', 'существующее понятие кипения', 'world:dynamics/dth/30'),
  ('proc:boiling', 'law', 'law:latent_vaporization', 'Q = L_v·m', 'world:dynamics/dth/30'),
  ('proc:boiling', 'law', 'law:boiling_pressure', 'Tкип зависит от p среды', 'world:dynamics/dth/30'),
  ('proc:boiling', 'causes', 'proc:evaporation', 'парообразование в объёме жидкости усиливает переход в пар', 'world:dynamics/dth/30'),
  ('proc:evaporation', 'is_a', 'proc:a_depletion', 'масса жидкости убывает на поверхности', 'world:dynamics/dth/30'),
  ('proc:evaporation', 'is_a', 'proc:a_phase', 'жидкость переходит в газ', 'world:dynamics/dth/30'),
  ('proc:evaporation', 'concept', 'obj:evaporation', NULL, 'world:dynamics/dth/30'),
  ('proc:evaporation', 'opposite', 'proc:condensation', NULL, 'world:dynamics/dth/30'),
  ('proc:condensation', 'is_a', 'proc:a_accumulation', 'масса конденсата накапливается из притока пара', 'world:dynamics/dth/30'),
  ('proc:condensation', 'is_a', 'proc:a_phase', 'пар переходит в жидкость', 'world:dynamics/dth/30'),
  ('proc:condensation', 'concept', 'obj:condensation', NULL, 'world:dynamics/dth/30'),
  ('proc:condensation', 'opposite', 'proc:evaporation', NULL, 'world:dynamics/dth/30'),
  ('proc:condensation', 'enables', 'proc:evaporation', 'нагревание конденсата может снова вызвать испарение', 'world:dynamics/dth/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:boiling', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dth/30'),
  ('proc:boiling', 'proc:a_phase', 'object.q_limit', 'object.T_boil', 'world:dynamics/dth/30'),
  ('proc:evaporation', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dth/30'),
  ('proc:evaporation', 'proc:a_depletion', 'object.outflow', 'object.rate', 'world:dynamics/dth/30'),
  ('proc:condensation', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dth/30'),
  ('proc:condensation', 'proc:a_accumulation', 'object.inflow', 'object.rate', 'world:dynamics/dth/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:water', 'жидкий', 'пар', 'proc:boiling', 'температура достигла зависящей от давления температуры кипения', 'self.T >= self.T_boil and exec.p >= 0', 1, 'world:dynamics/dth/30'),
  ('obj:water', 'жидкий', 'пар', 'proc:evaporation', 'жидкость испаряется с поверхности при любой температуре', 'self.T >= 0', 1, 'world:dynamics/dth/30'),
  ('obj:water', 'пар', 'жидкий', 'proc:condensation', 'пар охлаждён до температуры конденсации', 'self.T <= self.T_cond and exec.p >= 0', 1, 'world:dynamics/dth/30'),
  ('obj:ethanol', 'жидкий', 'пар', 'proc:boiling', 'температура достигла температуры кипения спирта при давлении среды', 'self.T >= self.T_boil and exec.p >= 0', 1, 'world:dynamics/dth/30'),
  ('obj:ethanol', 'жидкий', 'пар', 'proc:evaporation', 'спирт испаряется с поверхности при любой температуре', 'self.T >= 0', 1, 'world:dynamics/dth/30'),
  ('obj:ethanol', 'пар', 'жидкий', 'proc:condensation', 'спирт конденсируется при охлаждении пара', 'self.T <= self.T_cond and exec.p >= 0', 1, 'world:dynamics/dth/30'),
  ('obj:mercury', 'жидкий', 'пар', 'proc:boiling', 'температура достигла температуры кипения ртути при давлении среды', 'self.T >= self.T_boil and exec.p >= 0', 1, 'world:dynamics/dth/30'),
  ('obj:mercury', 'пар', 'жидкий', 'proc:condensation', 'ртуть конденсируется при охлаждении пара', 'self.T <= self.T_cond and exec.p >= 0', 1, 'world:dynamics/dth/30');

-- Количественный ход передачи теплоты: величины потока и порога задаются сценой.
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:thermal_conduction', 1, 'object.T', 'object.T + object.rate * dt', 'К', 'температура тела меняется на скорость теплопроводного распространения за время'),
  ('proc:convection', 1, 'object.q', 'object.q + medium.flow * dt', 'Дж', 'переносимая теплота изменяется на поток вещества за время'),
  ('proc:thermal_radiation', 1, 'object.T', 'object.T + agent.rate * dt', 'К', 'температура поглощающего тела меняется на скорость передачи излучением за время');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:thermal_conduction', 1, 'object.T >= object.T_target', 'object', 'нагрето', '', 1, 'тело нагрелось теплопроводностью до {object.T} К'),
  ('proc:convection', 1, 'object.q >= object.q_target', 'object', 'перенесено', '', 1, 'теплота перенесена конвекцией: {object.q} Дж'),
  ('proc:thermal_radiation', 1, 'object.T >= object.T_target', 'object', 'нагрето', '', 1, 'тело нагрелось излучением до {object.T} К');
