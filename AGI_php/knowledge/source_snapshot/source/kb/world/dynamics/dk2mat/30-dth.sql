-- Связь веществ с тепловыми и химическими процессами.
-- Метка строк: world:dynamics/dk2mat/30.
-- Процессы принадлежат дорожкам dth и dch; здесь только связи,
-- отображения величин и состояния веществ.

DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2mat/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2mat/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2mat/30';

-- Связи с абстрактными схемами и цепочками процессов. Роли, правила и
-- переходы остаются у владельцев proc:melting, proc:boiling и proc:combustion.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:melting', 'is_a', 'proc:a_phase', 'вещество переходит через температурный порог в новое агрегатное состояние', 'world:dynamics/dk2mat/30'),
  ('proc:melting', 'is_a', 'proc:a_threshold', 'температура вещества превышает температуру плавления', 'world:dynamics/dk2mat/30'),
  ('proc:melting', 'enables', 'proc:boiling', 'жидкая фаза может перейти к кипению при дальнейшем нагреве', 'world:dynamics/dk2mat/30'),
  ('proc:boiling', 'is_a', 'proc:a_phase', 'жидкость переходит в газ через температурный порог', 'world:dynamics/dk2mat/30'),
  ('proc:boiling', 'is_a', 'proc:a_threshold', 'температура жидкости достигает температуры кипения', 'world:dynamics/dk2mat/30'),
  ('proc:boiling', 'causes', 'proc:evaporation', 'кипение усиливает переход вещества в газообразное состояние', 'world:dynamics/dk2mat/30'),
  ('proc:combustion', 'is_a', 'proc:a_threshold', 'температура горючего переходит порог воспламенения', 'world:dynamics/dk2mat/30'),
  ('proc:combustion', 'is_a', 'proc:a_transformation', 'горючее превращается в продукты горения', 'world:dynamics/dk2mat/30'),
  ('proc:combustion', 'enables', 'proc:carbon_dioxide_release', 'окисление углеродсодержащего вещества может выделять углекислый газ', 'world:dynamics/dk2mat/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:melting', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dk2mat/30'),
  ('proc:melting', 'proc:a_phase', 'object.q_limit', 'object.T_melt', 'world:dynamics/dk2mat/30'),
  ('proc:boiling', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dk2mat/30'),
  ('proc:boiling', 'proc:a_phase', 'object.q_limit', 'object.T_boil', 'world:dynamics/dk2mat/30'),
  ('proc:combustion', 'proc:a_threshold', 'object.q', 'fuel.T', 'world:dynamics/dk2mat/30'),
  ('proc:combustion', 'proc:a_threshold', 'object.q_limit', 'fuel.T_ignition', 'world:dynamics/dk2mat/30');

-- Двадцать веществ: температура объекта сопоставляется с параметром
-- вещества через rita_param_sym и rita_measure предыдущих слоёв.
REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:water', 'твёрдый', 'жидкий', 'proc:melting', 'температура воды выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:ice', 'твёрдый', 'жидкий', 'proc:melting', 'температура льда выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:iron', 'твёрдый', 'жидкий', 'proc:melting', 'температура железа выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:aluminium', 'твёрдый', 'жидкий', 'proc:melting', 'температура алюминия выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:copper', 'твёрдый', 'жидкий', 'proc:melting', 'температура меди выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:gold', 'твёрдый', 'жидкий', 'proc:melting', 'температура золота выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:silver', 'твёрдый', 'жидкий', 'proc:melting', 'температура серебра выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:zinc', 'твёрдый', 'жидкий', 'proc:melting', 'температура цинка выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:lead', 'твёрдый', 'жидкий', 'proc:melting', 'температура свинца выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:tin', 'твёрдый', 'жидкий', 'proc:melting', 'температура олова выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:titanium', 'твёрдый', 'жидкий', 'proc:melting', 'температура титана выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:brass', 'твёрдый', 'жидкий', 'proc:melting', 'температура латуни выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:bronze', 'твёрдый', 'жидкий', 'proc:melting', 'температура бронзы выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:steel_st3', 'твёрдый', 'жидкий', 'proc:melting', 'температура стали Ст3 выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:alloy_amg6', 'твёрдый', 'жидкий', 'proc:melting', 'температура сплава АМг6 выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:alloy_d16', 'твёрдый', 'жидкий', 'proc:melting', 'температура сплава Д16 выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:nitrogen', 'твёрдый', 'жидкий', 'proc:melting', 'температура азота выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:oxygen', 'твёрдый', 'жидкий', 'proc:melting', 'температура кислорода выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:ethanol', 'твёрдый', 'жидкий', 'proc:melting', 'температура этанола выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30'),
  ('obj:mercury', 'твёрдый', 'жидкий', 'proc:melting', 'температура ртути выше температуры плавления', 'self.T > self.T_melt', 1, 'world:dynamics/dk2mat/30');

-- Кипение берёт T_boil из мер картины мира; для остальных веществ числовой
-- порог нельзя выводить без отдельного источника и он остаётся входом сцены.
REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:water', 'жидкий', 'газообразный', 'proc:boiling', 'температура воды достигла температуры кипения', 'self.T >= self.T_boil and exec.p >= 0', 1, 'world:dynamics/dk2mat/30'),
  ('obj:ethanol', 'жидкий', 'газообразный', 'proc:boiling', 'температура этанола достигла температуры кипения', 'self.T >= self.T_boil and exec.p >= 0', 1, 'world:dynamics/dk2mat/30'),
  ('obj:mercury', 'жидкий', 'газообразный', 'proc:boiling', 'температура ртути достигла температуры кипения', 'self.T >= self.T_boil and exec.p >= 0', 1, 'world:dynamics/dk2mat/30'),
  ('obj:nitrogen', 'жидкий', 'газообразный', 'proc:boiling', 'температура азота достигла температуры кипения', 'self.T >= self.T_boil and exec.p >= 0', 1, 'world:dynamics/dk2mat/30'),
  ('obj:oxygen', 'жидкий', 'газообразный', 'proc:boiling', 'температура кислорода достигла температуры кипения', 'self.T >= self.T_boil and exec.p >= 0', 1, 'world:dynamics/dk2mat/30');

-- Для горения универсальная температура воспламенения не записывается:
-- она зависит от конкретного вещества и условий; сцена сообщает нехватку,
-- если fuel.T_ignition не передан явно.
