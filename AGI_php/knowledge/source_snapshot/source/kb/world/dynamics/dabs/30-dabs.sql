-- Межобластные аналогии процессов: 30 пар из разных областей.
-- Качественные процессы намеренно не получают чисел: для них зафиксированы форма,
-- роли, состояние и отображение величин, а не неподтверждённые параметры.

DELETE FROM rita_process WHERE source = 'world:dynamics/dabs/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dabs/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dabs/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dabs/30';
DELETE FROM rita_process_rule WHERE process IN ('proc:tea_cooling', 'proc:capacitor_discharge');
DELETE FROM rita_process_trigger WHERE process IN ('proc:tea_cooling', 'proc:capacitor_discharge');
DELETE FROM rita_process_role WHERE process IN ('proc:quake_rupture', 'proc:heart_cycle', 'proc:nutrient_cycle', 'proc:compound_interest', 'proc:tea_cooling', 'proc:capacitor_discharge', 'proc:erosion', 'proc:infection_spread', 'proc:wildfire_spread', 'proc:traffic_jam', 'proc:sleep_cycle', 'proc:river_flow', 'proc:decomposition', 'proc:migration', 'proc:reproduction');

-- Пары: схема и две предметные реализации (одна строка может быть частью нескольких пар).
-- threshold: разрыв троса — пробой изоляции
-- threshold: разрыв троса — землетрясение
-- cycle: круговорот воды — сердечный цикл
-- cycle: круговорот воды — круговорот веществ
-- growth: рост популяции — сложные проценты
-- growth: рост популяции — распространение слуха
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
-- spread: слух — пожар
-- cycle: круговорот воды — цикл питательных веществ
-- decay: забывание — охлаждение
-- threshold: пробой — лавина
-- interaction: хищник и жертва — инфекция
-- transfer: дождь — перенос вещества рекой

REPLACE INTO rita_process (id,name_ru,kind,note_ru,source) VALUES ('proc:quake_rupture','землетрясение','failure','накопленное напряжение земной коры превышает предел сцепления и разрывает массив; качественная форма перехода через порог','world:dynamics/dabs/30'),
  ('proc:heart_cycle','сердечный цикл','life','последовательность сокращения и расслабления сердца возвращает орган к исходной фазе; круговорот','world:dynamics/dabs/30'),
  ('proc:nutrient_cycle','круговорот веществ','chemical','вещество проходит через живые организмы и среду, возвращаясь в доступную форму; круговорот','world:dynamics/dabs/30'),
  ('proc:compound_interest','сложные проценты','social','капитал увеличивается на долю уже накопленного капитала; рост','world:dynamics/dabs/30'),
  ('proc:tea_cooling','остывание чая','thermal','температура напитка приближается к температуре среды; затухание к равновесию','world:dynamics/dabs/30'),
  ('proc:capacitor_discharge','разряд конденсатора','electric','накопленный электрический заряд убывает через проводящий путь; убыль','world:dynamics/dabs/30'),
  ('proc:erosion','эрозия','chemical','среда постепенно уносит материал поверхности; убыль и перенос','world:dynamics/dabs/30'),
  ('proc:infection_spread','распространение инфекции','life','возбудитель переходит к восприимчивым организмам; распространение','world:dynamics/dabs/30'),
  ('proc:wildfire_spread','распространение лесного пожара','chemical','горение передаёт нагрев соседнему горючему материалу; распространение','world:dynamics/dabs/30'),
  ('proc:traffic_jam','дорожная пробка','social','локальное замедление транспорта передаётся потоку и создаёт область плотности; распространение','world:dynamics/dabs/30'),
  ('proc:sleep_cycle','цикл сна','life','организм проходит повторяющиеся фазы сна и возвращается к бодрствованию; жизненный цикл','world:dynamics/dabs/30'),
  ('proc:river_flow','течение реки','motion','вода перемещается от более высокого уровня к более низкому; перемещение','world:dynamics/dabs/30'),
  ('proc:decomposition','разложение','chemical','целое вещество разделяется на более простые составляющие; разделение','world:dynamics/dabs/30'),
  ('proc:migration','миграция','life','организмы перемещаются между местами обитания в ответ на условия среды; перемещение','world:dynamics/dabs/30'),
  ('proc:reproduction','размножение','life','организм создаёт новые организмы и передаёт им свойства; рост и жизненный цикл','world:dynamics/dabs/30');

REPLACE INTO rita_process_role (process,role,class,title_ru) VALUES ('proc:quake_rupture','agent','obj:force','напряжение коры'),
  ('proc:quake_rupture','object','obj:construction','массив коры'),
  ('proc:heart_cycle','object','obj:heart','сердце'),
  ('proc:nutrient_cycle','object','obj:substance','вещество'),
  ('proc:compound_interest','object','obj:money','капитал'),
  ('proc:tea_cooling','object','obj:tea','чай'),
  ('proc:capacitor_discharge','object','obj:device','конденсатор'),
  ('proc:erosion','object','obj:material','поверхность'),
  ('proc:infection_spread','object','obj:organism','популяция'),
  ('proc:wildfire_spread','object','obj:substance','горючий материал'),
  ('proc:traffic_jam','object','obj:machine','поток транспорта'),
  ('proc:sleep_cycle','object','obj:organism','организм'),
  ('proc:river_flow','object','obj:water','вода'),
  ('proc:decomposition','object','obj:substance','вещество'),
  ('proc:migration','object','obj:organism','организмы'),
  ('proc:reproduction','object','obj:organism','организм');

REPLACE INTO rita_process_link (process,rel,target,note_ru,source) VALUES
 ('proc:quake_rupture','is_a','proc:a_failure','напряжение переходит предел прочности','world:dynamics/dabs/30'),
 ('proc:heart_cycle','is_a','proc:a_cycle','повторяющиеся фазы органа','world:dynamics/dabs/30'),
 ('proc:nutrient_cycle','is_a','proc:a_cycle','вещество возвращается в цикл','world:dynamics/dabs/30'),
 ('proc:population_growth','is_a','proc:a_growth','прирост зависит от численности','world:dynamics/dabs/30'),
 ('proc:compound_interest','is_a','proc:a_growth','прирост зависит от капитала','world:dynamics/dabs/30'),
 ('proc:rumor_spread','is_a','proc:a_spread','сведения расходятся по среде','world:dynamics/dabs/30'),
 ('proc:tea_cooling','is_a','proc:a_decay','температурная разность затухает','world:dynamics/dabs/30'),
 ('proc:forgetting','is_a','proc:a_decay','доступность памяти убывает','world:dynamics/dabs/30'),
 ('proc:capacitor_discharge','is_a','proc:a_depletion','заряд убывает через цепь','world:dynamics/dabs/30'),
 ('proc:erosion','is_a','proc:a_transfer','материал переносится средой','world:dynamics/dabs/30'),
 ('proc:corrosion','is_a','proc:a_failure','материал теряет целостность','world:dynamics/dabs/30'),
 ('proc:infection_spread','is_a','proc:a_spread','возбудитель распространяется','world:dynamics/dabs/30'),
 ('proc:wildfire_spread','is_a','proc:a_spread','нагрев передаётся соседям','world:dynamics/dabs/30'),
 ('proc:avalanche','is_a','proc:a_failure','устойчивость превышает порог','world:dynamics/dabs/30'),
 ('proc:traffic_jam','is_a','proc:a_spread','замедление распространяется по потоку','world:dynamics/dabs/30'),
 ('proc:learning','is_a','proc:a_accumulation','знание накапливается в памяти','world:dynamics/dabs/30'),
 ('proc:sleep_cycle','is_a','proc:a_lifecycle','фазы повторяются в порядке','world:dynamics/dabs/30'),
 ('proc:predator_prey','is_a','proc:a_interaction','популяции взаимно меняются','world:dynamics/dabs/30'),
 ('proc:market_equilibrium','is_a','proc:a_equilibrium','разница спроса и предложения уменьшается','world:dynamics/dabs/30'),
 ('proc:homeostasis','is_a','proc:a_feedback','результат регулирует отклонение','world:dynamics/dabs/30'),
 ('proc:evaporation','is_a','proc:a_phase','жидкость переходит в газ','world:dynamics/dabs/30'),
 ('proc:condensation','is_a','proc:a_phase','газ переходит в жидкость','world:dynamics/dabs/30'),
 ('proc:rainfall','is_a','proc:a_transfer','вода переносится к поверхности','world:dynamics/dabs/30'),
 ('proc:river_flow','is_a','proc:a_motion','вода перемещается по руслу','world:dynamics/dabs/30'),
 ('proc:combustion','is_a','proc:a_transformation','вещество превращается с выделением энергии','world:dynamics/dabs/30'),
 ('proc:fermentation','is_a','proc:a_transformation','вещество превращается обменом','world:dynamics/dabs/30'),
 ('proc:digestion','is_a','proc:a_separation','пища разделяется на составляющие','world:dynamics/dabs/30'),
 ('proc:decomposition','is_a','proc:a_separation','вещество разделяется','world:dynamics/dabs/30'),
 ('proc:migration','is_a','proc:a_motion','организмы меняют место','world:dynamics/dabs/30'),
 ('proc:aging','is_a','proc:a_lifecycle','стадия жизненного цикла','world:dynamics/dabs/30'),
 ('proc:reproduction','is_a','proc:a_lifecycle','создание нового поколения','world:dynamics/dabs/30'),
  ('proc:heart_cycle','part_of','proc:nutrient_cycle','циркуляция вещества в организме','world:dynamics/dabs/30'),
  ('proc:tea_cooling','opposite','proc:homeostasis','неуправляемое приближение к среде противоположно регулированию','world:dynamics/dabs/30'),
  ('proc:evaporation','opposite','proc:condensation','обратные фазовые переходы','world:dynamics/dabs/30');

REPLACE INTO rita_process_rule (process,n,sym,expr,unit,note_ru) VALUES ('proc:tea_cooling',1,'object.q','object.q - object.rate * (object.q - exec.T) * dt','К','закон охлаждения Ньютона: скорость изменения температуры пропорциональна разности температур тела и среды'),
  ('proc:capacitor_discharge',1,'object.q','max(0, object.q - object.outflow * dt)','Кл','заряд убывает на отток за время; баланс электрического заряда');

REPLACE INTO rita_process_trigger (process,n,cond,role,state,next,stop,say_ru) VALUES ('proc:tea_cooling',1,'object.q <= exec.T','object','остыл','',1,'температура чая достигла температуры среды: {object.q} К'),
  ('proc:capacitor_discharge',1,'object.q <= 0','object','разряжен','',1,'заряд конденсатора исчерпан');

REPLACE INTO rita_process_map (process,schema_id,asym,csym,source) VALUES
 ('proc:quake_rupture','proc:a_failure','object.q','agent.q','world:dynamics/dabs/30'),
 ('proc:heart_cycle','proc:a_cycle','object.q','object.rate','world:dynamics/dabs/30'),
 ('proc:nutrient_cycle','proc:a_cycle','object.q','object.flow','world:dynamics/dabs/30'),
 ('proc:population_growth','proc:a_growth','object.q','object.rate','world:dynamics/dabs/30'),
 ('proc:compound_interest','proc:a_growth','object.q','object.rate','world:dynamics/dabs/30'),
 ('proc:rumor_spread','proc:a_spread','object.q','object.flow','world:dynamics/dabs/30'),
 ('proc:tea_cooling','proc:a_decay','object.q','object.rate','world:dynamics/dabs/30'),
 ('proc:forgetting','proc:a_decay','object.q','object.rate','world:dynamics/dabs/30'),
 ('proc:capacitor_discharge','proc:a_depletion','object.q','object.outflow','world:dynamics/dabs/30'),
 ('proc:erosion','proc:a_transfer','object.q','object.flow','world:dynamics/dabs/30'),
 ('proc:corrosion','proc:a_failure','object.q','object.q_limit','world:dynamics/dabs/30'),
 ('proc:infection_spread','proc:a_spread','object.q','object.flow','world:dynamics/dabs/30'),
 ('proc:wildfire_spread','proc:a_spread','object.q','object.flow','world:dynamics/dabs/30'),
 ('proc:avalanche','proc:a_threshold','object.q','object.q_limit','world:dynamics/dabs/30'),
 ('proc:traffic_jam','proc:a_spread','object.q','object.flow','world:dynamics/dabs/30'),
 ('proc:learning','proc:a_accumulation','object.q','object.inflow','world:dynamics/dabs/30'),
 ('proc:sleep_cycle','proc:a_cycle','object.q','object.rate','world:dynamics/dabs/30'),
 ('proc:predator_prey','proc:a_interaction','agent.q','object.q','world:dynamics/dabs/30'),
 ('proc:market_equilibrium','proc:a_equilibrium','object.q','object.q_eq','world:dynamics/dabs/30'),
 ('proc:homeostasis','proc:a_feedback','object.q','object.q_eq','world:dynamics/dabs/30'),
 ('proc:evaporation','proc:a_phase','object.q','object.q_limit','world:dynamics/dabs/30'),
 ('proc:condensation','proc:a_phase','object.q','object.q_limit','world:dynamics/dabs/30'),
  ('proc:rainfall','proc:a_transfer','object.q','object.flow','world:dynamics/dabs/30'),
 ('proc:river_flow','proc:a_motion','object.x','object.flow','world:dynamics/dabs/30'),
 ('proc:fermentation','proc:a_transformation','object.q','object.rate','world:dynamics/dabs/30'),
 ('proc:digestion','proc:a_separation','object.q','object.flow','world:dynamics/dabs/30'),
 ('proc:decomposition','proc:a_separation','object.q','object.flow','world:dynamics/dabs/30'),
 ('proc:migration','proc:a_motion','object.x','object.flow','world:dynamics/dabs/30'),
 ('proc:aging','proc:a_lifecycle','object.q','object.rate','world:dynamics/dabs/30'),
 ('proc:reproduction','proc:a_lifecycle','object.q','object.rate','world:dynamics/dabs/30');

REPLACE INTO rita_state_trans (class,from_state,to_state,process,cond_ru,cond,reversible,source) VALUES
 ('obj:water','жидкий','газообразный','proc:evaporation','вода получает достаточно энергии на испарение','self.T > self.T_evap',1,'world:dynamics/dabs/30'),
 ('obj:water','газообразный','жидкий','proc:condensation','пар отдаёт энергию и достигает условия конденсации','self.T < self.T_cond',1,'world:dynamics/dabs/30'),
 ('obj:organism','восприимчивый','заражённый','proc:infection_spread','организм получил возбудитель','self.exposure > 0',0,'world:dynamics/dabs/30'),
 ('obj:organism','молодой','стареющий','proc:aging','организм прошёл стадии развития','self.age > self.age_mature',0,'world:dynamics/dabs/30'),
 ('obj:memory','доступное','забытое','proc:forgetting','доступность воспоминания стала ниже порога','self.q < self.q_limit',1,'world:dynamics/dabs/30');
