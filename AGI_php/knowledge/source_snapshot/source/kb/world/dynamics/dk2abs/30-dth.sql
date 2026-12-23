-- Межобластные аналогии: тридцать пар процессов, сверенных по общей схеме
-- и отображению величин. Процессы и их владельцы объявлены в дорожках областей;
-- этот файл добавляет только результаты сверки отображений.
-- Метка строк: world:dynamics/dk2abs/30.
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2abs/30';

-- Пары (процессы одной схемы, но из разных областей):
-- threshold: разрыв троса — пробой изоляции
-- threshold: разрыв троса — землетрясение
-- cycle: круговорот воды — сердечный цикл
-- cycle: круговорот воды — круговорот веществ
-- growth: рост популяции — сложные проценты
-- decay: остывание чая — забывание
-- decay: остывание чая — разряд конденсатора
-- spread: эрозия — коррозия
-- spread: инфекция — лесной пожар
-- threshold: лавина — дорожная пробка
-- growth: обучение — рост популяции
-- cycle: цикл сна — сердечный цикл
-- interaction: хищник и жертва — рынок
-- equilibrium: рынок — гомеостаз
-- phase: испарение — конденсация
-- transfer: дождь — течение реки
-- transformation: горение — брожение
-- transformation: пищеварение — разложение
-- lifecycle: миграция — старение
-- lifecycle: размножение — рост популяции
-- accumulation: накопление воды — накопление капитала
-- depletion: истощение запаса — разряд конденсатора
-- feedback: гомеостаз — регулирование рынка
-- spread: слух — лесной пожар
-- cycle: круговорот воды — круговорот питательных веществ
-- decay: забывание — остывание чая
-- threshold: пробой изоляции — лавина
-- interaction: хищник и жертва — инфекция
-- transfer: дождь — перенос вещества эрозией
-- failure: коррозия — разрушение от удара

-- В пороговой схеме q — текущая нагрузка, q_limit — предел.
-- В потоковых схемах q — запас или состояние, flow/inflow/outflow — его поток.
REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:rope_rupture', 'proc:a_failure', 'object.q', 'tool.T', 'world:dynamics/dk2abs/30'),
  ('proc:rope_rupture', 'proc:a_failure', 'object.q_limit', 'tool.F_break', 'world:dynamics/dk2abs/30'),
  ('proc:insulation_breakdown', 'proc:a_failure', 'object.q', 'agent.U', 'world:dynamics/dk2abs/30'),
  ('proc:insulation_breakdown', 'proc:a_failure', 'object.q_limit', 'object.U_break', 'world:dynamics/dk2abs/30'),
  ('proc:quake_rupture', 'proc:a_failure', 'object.q', 'agent.q', 'world:dynamics/dk2abs/30'),
  ('proc:heart_cycle', 'proc:a_cycle', 'object.q', 'object.rate', 'world:dynamics/dk2abs/30'),
  ('proc:nutrient_cycle', 'proc:a_cycle', 'object.q', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:population_growth', 'proc:a_growth', 'object.q', 'object.rate', 'world:dynamics/dk2abs/30'),
  ('proc:compound_interest', 'proc:a_growth', 'object.q', 'object.rate', 'world:dynamics/dk2abs/30'),
  ('proc:tea_cooling', 'proc:a_decay', 'object.q', 'object.rate', 'world:dynamics/dk2abs/30'),
  ('proc:forgetting', 'proc:a_decay', 'object.q', 'object.rate', 'world:dynamics/dk2abs/30'),
  ('proc:capacitor_discharge', 'proc:a_depletion', 'object.q', 'object.outflow', 'world:dynamics/dk2abs/30'),
  ('proc:erosion', 'proc:a_transfer', 'object.q', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:corrosion', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dk2abs/30'),
  ('proc:infection_spread', 'proc:a_spread', 'object.q', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:wildfire_spread', 'proc:a_spread', 'object.q', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:avalanche', 'proc:a_threshold', 'object.q', 'object.q_limit', 'world:dynamics/dk2abs/30'),
  ('proc:traffic_jam', 'proc:a_spread', 'object.q', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:learning', 'proc:a_accumulation', 'object.q', 'object.inflow', 'world:dynamics/dk2abs/30'),
  ('proc:sleep_cycle', 'proc:a_cycle', 'object.q', 'object.rate', 'world:dynamics/dk2abs/30'),
  ('proc:predator_prey', 'proc:a_interaction', 'agent.q', 'object.q', 'world:dynamics/dk2abs/30'),
  ('proc:market_equilibrium', 'proc:a_equilibrium', 'object.q', 'object.q_eq', 'world:dynamics/dk2abs/30'),
  ('proc:homeostasis', 'proc:a_feedback', 'object.q', 'object.q_eq', 'world:dynamics/dk2abs/30'),
  ('proc:evaporation', 'proc:a_phase', 'object.q', 'object.q_limit', 'world:dynamics/dk2abs/30'),
  ('proc:condensation', 'proc:a_phase', 'object.q', 'object.q_limit', 'world:dynamics/dk2abs/30'),
  ('proc:rainfall', 'proc:a_transfer', 'object.q', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:river_flow', 'proc:a_motion', 'object.x', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:combustion', 'proc:a_transformation', 'object.q', 'fuel.T', 'world:dynamics/dk2abs/30'),
  ('proc:fermentation', 'proc:a_transformation', 'object.q', 'object.rate', 'world:dynamics/dk2abs/30'),
  ('proc:digestion', 'proc:a_separation', 'object.q', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:decomposition', 'proc:a_separation', 'object.q', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:migration', 'proc:a_motion', 'object.x', 'object.flow', 'world:dynamics/dk2abs/30'),
  ('proc:aging', 'proc:a_lifecycle', 'object.q', 'object.rate', 'world:dynamics/dk2abs/30'),
  ('proc:reproduction', 'proc:a_lifecycle', 'object.q', 'object.rate', 'world:dynamics/dk2abs/30');
