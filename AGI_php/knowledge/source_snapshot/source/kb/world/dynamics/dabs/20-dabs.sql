-- Противоположности и законы абстрактных схем динамики.
-- Источники: учебник физики (законы сохранения и механика),
-- учебник термодинамики (второе начало и фазовые переходы),
-- И. Ньютон, «Математические начала натуральной философии» (охлаждение).

DELETE FROM rita_concept WHERE source = 'world:dynamics/dabs/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dabs/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dabs/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dabs/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dabs/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dabs/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dabs/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dabs/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dabs/20';
DELETE FROM rita_process_role WHERE process IN ('proc:decay', 'proc:accumulation', 'proc:depletion', 'proc:combination', 'proc:separation', 'proc:equilibrium', 'proc:feedback', 'proc:oscillation', 'proc:cycle');
DELETE FROM rita_process_rule WHERE process IN ('proc:decay', 'proc:accumulation', 'proc:depletion', 'proc:combination', 'proc:separation', 'proc:equilibrium', 'proc:feedback', 'proc:oscillation', 'proc:cycle');
DELETE FROM rita_process_trigger WHERE process IN ('proc:decay', 'proc:accumulation', 'proc:depletion', 'proc:combination', 'proc:separation', 'proc:equilibrium', 'proc:feedback', 'proc:oscillation', 'proc:cycle');

REPLACE INTO rita_concept (id,class,head,mods,tail,gender,status,source,rev,note_ru) VALUES
  ('obj:growth','object','рост','','','m','kb','world:dynamics/dabs/20','kb',NULL),
  ('obj:decay','object','затухание','','','n','kb','world:dynamics/dabs/20','kb',NULL),
  ('obj:accumulation','object','накопление','','','n','kb','world:dynamics/dabs/20','kb',NULL),
  ('obj:depletion','object','убыль','','','f','kb','world:dynamics/dabs/20','kb',NULL),
  ('obj:cycle','object','круговорот','','','m','kb','world:dynamics/dabs/20','kb',NULL);

REPLACE INTO rita_relation (subj,rel,obj,qty,n,status,source,rev) VALUES
  ('obj:growth','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/20','kb'),
  ('obj:decay','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/20','kb'),
  ('obj:accumulation','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/20','kb'),
  ('obj:depletion','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/20','kb'),
  ('obj:cycle','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/20','kb');

REPLACE INTO rita_essence (concept,n,kind,rel,obj,note_ru,source) VALUES
  ('obj:growth',1,'essential','is_a','obj:process','рост — увеличение величины или системы во времени','world:dynamics/dabs/20'),
  ('obj:decay',1,'essential','is_a','obj:process','затухание — уменьшение величины, пропорциональное оставшемуся значению','world:dynamics/dabs/20'),
  ('obj:accumulation',1,'essential','is_a','obj:process','накопление — увеличение запаса из-за превышения притока над оттоком','world:dynamics/dabs/20'),
  ('obj:depletion',1,'essential','is_a','obj:process','убыль — уменьшение запаса из-за превышения оттока над притоком','world:dynamics/dabs/20'),
  ('obj:cycle',1,'essential','is_a','obj:process','круговорот — последовательность превращений, возвращающая систему к исходному состоянию','world:dynamics/dabs/20');

REPLACE INTO rita_law (id,name_ru,expr,note_ru,source) VALUES
  ('law:mass_conservation','закон сохранения массы','m_in = m_out','масса не возникает и не исчезает при переносе и превращении; учебник физики, закон сохранения массы','world:dynamics/dabs/20'),
  ('law:energy_conservation','закон сохранения энергии','E_in = E_out','энергия не возникает и не исчезает, а переходит между телами и формами; учебник физики, закон сохранения энергии','world:dynamics/dabs/20'),
  ('law:momentum_conservation','закон сохранения импульса','p_total = const','полный импульс замкнутой системы сохраняется; учебник физики, закон сохранения импульса','world:dynamics/dabs/20'),
  ('law:second_thermodynamics','второе начало термодинамики','S_total >= S_initial','в изолированной системе энтропия не убывает, поэтому самопроизвольные процессы направлены к равновесию; учебник термодинамики','world:dynamics/dabs/20'),
  ('law:newton_cooling','закон охлаждения Ньютона','dT_dt = -k*(T - T_env)','скорость охлаждения пропорциональна разности температуры тела и среды; закон охлаждения Ньютона','world:dynamics/dabs/20');
REPLACE INTO rita_law_term (law,n,concept,symbol,unit,source) VALUES
  ('law:mass_conservation',1,'obj:mass','m','кг','world:dynamics/dabs/20'),
  ('law:energy_conservation',1,'obj:energy','E','Дж','world:dynamics/dabs/20'),
  ('law:momentum_conservation',1,'obj:momentum','p','кг·м/с','world:dynamics/dabs/20'),
  ('law:second_thermodynamics',1,'obj:entropy','S','Дж/К','world:dynamics/dabs/20'),
  ('law:newton_cooling',1,'obj:temperature','T','К','world:dynamics/dabs/20');

REPLACE INTO rita_process (id,name_ru,kind,note_ru,source) VALUES ('proc:decay','затухание','thermal','величина уменьшается пропорционально оставшемуся значению; охлаждение стремится к температуре среды','world:dynamics/dabs/20'),
  ('proc:accumulation','накопление','load','запас изменяется разностью притока и оттока','world:dynamics/dabs/20'),
  ('proc:depletion','убыль','load','запас уменьшается из-за оттока и не становится отрицательным','world:dynamics/dabs/20'),
  ('proc:combination','соединение','chemical','части или вещества образуют одно целое','world:dynamics/dabs/20'),
  ('proc:separation','разделение','chemical','целое или смесь распадается на части или составляющие','world:dynamics/dabs/20'),
  ('proc:equilibrium','установление равновесия','thermal','разность величины с равновесным значением уменьшается; образец — охлаждение Ньютона','world:dynamics/dabs/20'),
  ('proc:feedback','обратная связь','social','результат процесса воздействует на его дальнейший ход','world:dynamics/dabs/20'),
  ('proc:oscillation','колебание','motion','величина повторно отклоняется от равновесия и возвращается к нему','world:dynamics/dabs/20'),
  ('proc:cycle','круговорот','chemical','последовательность стадий переносит систему через превращения и возвращает её к исходному состоянию','world:dynamics/dabs/20');

REPLACE INTO rita_process_role (process,role,class,title_ru) VALUES ('proc:decay','object','obj:thing','затухающая величина'),
  ('proc:accumulation','object','obj:thing','накопитель'),
  ('proc:depletion','object','obj:thing','запас'),
  ('proc:combination','object','obj:thing','соединяемые части'),
  ('proc:separation','object','obj:thing','разделяемое целое'),
  ('proc:equilibrium','object','obj:thing','система'),
  ('proc:feedback','object','obj:thing','регулируемая система'),
  ('proc:oscillation','object','obj:thing','колеблющаяся система'),
  ('proc:cycle','object','obj:thing','система круговорота');

REPLACE INTO rita_process_rule (process,n,sym,expr,unit,note_ru) VALUES ('proc:decay',1,'object.q','object.q - object.rate * object.q * dt','','убыль пропорциональна оставшемуся значению; модель затухания'),
  ('proc:accumulation',1,'object.q','object.q + (object.inflow - object.outflow) * dt','','баланс запаса: изменение равно притоку минус оттоку; закон сохранения'),
  ('proc:depletion',1,'object.q','max(0, object.q - object.outflow * dt)','','запас уменьшается на отток и не ниже нуля; закон сохранения'),
  ('proc:equilibrium',1,'object.q','object.q - object.rate * (object.q - object.q_eq) * dt','','разность с равновесием уменьшается; закон охлаждения Ньютона'),
  ('proc:feedback',1,'object.q','object.q + object.rate * object.q * dt','','результат усиливает изменение; модель усиливающей обратной связи'),
  ('proc:oscillation',1,'object.q','object.q + object.flow * dt','','величина меняется на поток; определение скорости'),
  ('proc:oscillation',2,'object.flow','object.flow - object.rate * object.q * dt','','возвращающая сила направлена к равновесию; механика колебаний');

REPLACE INTO rita_process_trigger (process,n,cond,role,state,next,stop,say_ru) VALUES ('proc:decay',1,'object.q <= object.q_limit','object','затихло','',1,'величина затухла до предела: {object.q}'),
  ('proc:accumulation',1,'object.q >= object.q_limit','object','накоплено','',1,'запас достиг предела: {object.q}'),
  ('proc:depletion',1,'object.q <= 0','object','исчерпано','',1,'запас исчерпан'),
  ('proc:equilibrium',1,'abs(object.q - object.q_eq) < object.limit','object','уравновешено','',1,'система приблизилась к равновесию: {object.q}'),
  ('proc:feedback',1,'object.q > object.q_limit','object','усилено','',1,'обратная связь достигла предела: {object.q}'),
  ('proc:oscillation',1,'abs(object.flow) < object.limit','object','затихло','',1,'колебание затихло');

REPLACE INTO rita_process_link (process,rel,target,note_ru,source) VALUES
  ('proc:growth','is_a','proc:a_growth','конкретный рост по схеме роста','world:dynamics/dabs/20'),
  ('proc:decay','is_a','proc:a_decay','конкретное затухание по схеме убыли','world:dynamics/dabs/20'),
  ('proc:accumulation','is_a','proc:a_accumulation','запас растёт по балансу потоков','world:dynamics/dabs/20'),
  ('proc:depletion','is_a','proc:a_depletion','запас убывает по балансу потоков','world:dynamics/dabs/20'),
  ('proc:combination','is_a','proc:a_combination','соединение частей в целое','world:dynamics/dabs/20'),
  ('proc:separation','is_a','proc:a_separation','разделение целого на части','world:dynamics/dabs/20'),
  ('proc:equilibrium','is_a','proc:a_equilibrium','система приближается к равновесию','world:dynamics/dabs/20'),
  ('proc:feedback','is_a','proc:a_feedback','результат влияет на ход процесса','world:dynamics/dabs/20'),
  ('proc:oscillation','is_a','proc:a_oscillation','отклонение возвращается к равновесию','world:dynamics/dabs/20'),
  ('proc:cycle','is_a','proc:a_cycle','стадии возвращают систему к началу','world:dynamics/dabs/20'),
  ('proc:melting','is_a','proc:a_phase','фазовый переход через порог','world:dynamics/dabs/20'),
  ('proc:crystallization','is_a','proc:a_phase','обратный фазовый переход','world:dynamics/dabs/20'),
  ('proc:growth','concept','obj:growth','название схемы в картине мира','world:dynamics/dabs/20'),
  ('proc:decay','concept','obj:decay','название схемы в картине мира','world:dynamics/dabs/20'),
  ('proc:accumulation','concept','obj:accumulation','название схемы в картине мира','world:dynamics/dabs/20'),
  ('proc:depletion','concept','obj:depletion','название схемы в картине мира','world:dynamics/dabs/20'),
  ('proc:equilibrium','concept','obj:equilibrium','название схемы в картине мира','world:dynamics/dabs/20'),
  ('proc:cycle','concept','obj:cycle','название схемы в картине мира','world:dynamics/dabs/20'),
  ('proc:melting','concept','obj:melting','название фазового процесса','world:dynamics/dabs/20'),
  ('proc:crystallization','concept','obj:crystallization','название фазового процесса','world:dynamics/dabs/20'),
  ('proc:accumulation','opposite','proc:depletion','накопление противоположно убыли','world:dynamics/dabs/20'),
  ('proc:depletion','opposite','proc:accumulation','убыль противоположна накоплению','world:dynamics/dabs/20'),
  ('proc:growth','opposite','proc:decay','рост противоположен затуханию','world:dynamics/dabs/20'),
  ('proc:decay','opposite','proc:growth','затухание противоположно росту','world:dynamics/dabs/20'),
  ('proc:combination','opposite','proc:separation','соединение противоположно разделению','world:dynamics/dabs/20'),
  ('proc:separation','opposite','proc:combination','разделение противоположно соединению','world:dynamics/dabs/20'),
  ('proc:melting','opposite','proc:crystallization','плавление противоположно кристаллизации','world:dynamics/dabs/20'),
  ('proc:crystallization','opposite','proc:melting','кристаллизация противоположна плавлению','world:dynamics/dabs/20'),
  ('proc:equilibrium','law','law:second_thermodynamics','равновесие связано с направлением самопроизвольных процессов','world:dynamics/dabs/20'),
  ('proc:equilibrium','law','law:newton_cooling','охлаждение к температуре среды — частный образец равновесия','world:dynamics/dabs/20'),
  ('proc:accumulation','law','law:mass_conservation','баланс притока и оттока','world:dynamics/dabs/20'),
  ('proc:depletion','law','law:mass_conservation','баланс оттока и запаса','world:dynamics/dabs/20'),
  ('proc:combination','law','law:mass_conservation','масса сохраняется при соединении','world:dynamics/dabs/20'),
  ('proc:separation','law','law:mass_conservation','масса сохраняется при разделении','world:dynamics/dabs/20'),
  ('proc:melting','law','law:energy_conservation','энергия переходит при фазовом превращении','world:dynamics/dabs/20'),
  ('proc:crystallization','law','law:energy_conservation','энергия переходит при обратном фазовом превращении','world:dynamics/dabs/20'),
  ('proc:oscillation','law','law:momentum_conservation','движение частей системы связано обменом импульсом','world:dynamics/dabs/20'),
  ('proc:cycle','part_of','proc:combination','стадия круговорота объединяет элементы','world:dynamics/dabs/20'),
  ('proc:melting','part_of','proc:cycle','фазовая стадия круговорота вещества','world:dynamics/dabs/20'),
  ('proc:crystallization','part_of','proc:cycle','обратная фазовая стадия круговорота вещества','world:dynamics/dabs/20'),
  ('proc:growth','causes','proc:accumulation','рост увеличивает запас','world:dynamics/dabs/20'),
  ('proc:accumulation','enables','proc:equilibrium','накопленный запас позволяет установить равновесие','world:dynamics/dabs/20'),
  ('proc:feedback','prevents','proc:decay','уравновешивающая обратная связь может предотвращать затухание','world:dynamics/dabs/20');

REPLACE INTO rita_process_map (process,schema_id,asym,csym,source) VALUES
  ('proc:growth','proc:a_growth','object.q','object.q','world:dynamics/dabs/20'),
  ('proc:growth','proc:a_growth','object.rate','object.rate','world:dynamics/dabs/20'),
  ('proc:decay','proc:a_decay','object.q','object.q','world:dynamics/dabs/20'),
  ('proc:decay','proc:a_decay','object.rate','object.rate','world:dynamics/dabs/20'),
  ('proc:accumulation','proc:a_accumulation','object.q','object.q','world:dynamics/dabs/20'),
  ('proc:accumulation','proc:a_accumulation','object.inflow','object.inflow','world:dynamics/dabs/20'),
  ('proc:accumulation','proc:a_accumulation','object.outflow','object.outflow','world:dynamics/dabs/20'),
  ('proc:depletion','proc:a_depletion','object.q','object.q','world:dynamics/dabs/20'),
  ('proc:depletion','proc:a_depletion','object.outflow','object.outflow','world:dynamics/dabs/20'),
  ('proc:equilibrium','proc:a_equilibrium','object.q','object.q','world:dynamics/dabs/20'),
  ('proc:equilibrium','proc:a_equilibrium','object.q_eq','object.q_eq','world:dynamics/dabs/20'),
  ('proc:feedback','proc:a_feedback','object.q','object.q','world:dynamics/dabs/20'),
  ('proc:oscillation','proc:a_oscillation','object.q','object.q','world:dynamics/dabs/20'),
  ('proc:oscillation','proc:a_oscillation','object.flow','object.flow','world:dynamics/dabs/20'),
  ('proc:melting','proc:a_phase','object.q','object.q','world:dynamics/dabs/20'),
  ('proc:melting','proc:a_phase','object.q_limit','object.q_limit','world:dynamics/dabs/20'),
  ('proc:crystallization','proc:a_phase','object.q','object.q','world:dynamics/dabs/20'),
  ('proc:crystallization','proc:a_phase','object.q_limit','object.q_limit','world:dynamics/dabs/20');

REPLACE INTO rita_state_trans (class,from_state,to_state,process,cond_ru,cond,reversible,source) VALUES
  ('obj:water','твёрдый','жидкий','proc:melting','температура выше температуры плавления','self.T > self.T_melt',1,'world:dynamics/dabs/20'),
  ('obj:water','жидкий','твёрдый','proc:crystallization','температура ниже температуры кристаллизации','self.T < self.T_crystal',1,'world:dynamics/dabs/20'),
  ('obj:substance','твёрдый','жидкий','proc:melting','температура выше температуры плавления','self.T > self.T_melt',1,'world:dynamics/dabs/20'),
  ('obj:substance','жидкий','твёрдый','proc:crystallization','температура ниже температуры кристаллизации','self.T < self.T_crystal',1,'world:dynamics/dabs/20');
