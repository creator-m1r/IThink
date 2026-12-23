-- Высокоабстрактные схемы процессов: порог, обратная связь, перенос и колебание.
-- Источники форм: Л. фон Берталанфи, «Общая теория систем»; Дж. Форрестер,
-- «Мировая динамика»; Д. Медоуз, «Азбука системного мышления»; учебник физики.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dabs/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dabs/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dabs/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dabs/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dabs/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dabs/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dabs/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dabs/10';
DELETE FROM rita_process_role WHERE process IN (
  'proc:threshold_starting','proc:threshold_breakthrough','proc:threshold_ignition','proc:threshold_boiling',
  'proc:feedback_balancing','proc:feedback_reinforcing',
  'proc:transfer_matter','proc:transfer_energy','proc:transfer_force','proc:transfer_information',
  'proc:oscillation_damped','proc:oscillation_forced','proc:oscillation_resonance'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:threshold_starting','proc:threshold_breakthrough','proc:threshold_ignition','proc:threshold_boiling',
  'proc:feedback_balancing','proc:feedback_reinforcing',
  'proc:transfer_matter','proc:transfer_energy','proc:transfer_force','proc:transfer_information',
  'proc:oscillation_damped','proc:oscillation_forced','proc:oscillation_resonance'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:threshold_starting','proc:threshold_breakthrough','proc:threshold_ignition','proc:threshold_boiling',
  'proc:feedback_balancing','proc:feedback_reinforcing',
  'proc:transfer_matter','proc:transfer_energy','proc:transfer_force','proc:transfer_information',
  'proc:oscillation_damped','proc:oscillation_forced','proc:oscillation_resonance'
);

REPLACE INTO rita_concept (id,class,head,mods,tail,gender,status,source,rev,note_ru) VALUES
 ('obj:starting','object','трогание','','с:ins_sg,место:gen_sg','n','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:breakthrough','object','пробой','','','m','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:ignition','object','воспламенение','','','n','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:balancing_feedback','object','связь','уравновешивающая обратная','','f','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:reinforcing_feedback','object','связь','усиливающая обратная','','f','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:matter_transfer','object','перенос','','вещество:gen_sg','m','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:energy_transfer','object','перенос','','энергия:gen_sg','m','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:force_transfer','object','передача','','сила:gen_sg','f','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:information_transfer','object','передача','','сведение:gen_pl','f','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:damped_oscillation','object','колебание','затухающее','','n','kb','world:dynamics/dabs/10','kb',NULL),
 ('obj:forced_oscillation','object','колебание','вынужденное','','n','kb','world:dynamics/dabs/10','kb',NULL);

REPLACE INTO rita_relation (subj,rel,obj,qty,n,status,source,rev) VALUES
 ('obj:starting','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:breakthrough','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:ignition','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:balancing_feedback','is_a','obj:feedback',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:reinforcing_feedback','is_a','obj:feedback',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:matter_transfer','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:energy_transfer','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:force_transfer','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:information_transfer','is_a','obj:process',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:damped_oscillation','is_a','obj:oscillation',NULL,1,'kb','world:dynamics/dabs/10','kb'),
 ('obj:forced_oscillation','is_a','obj:oscillation',NULL,1,'kb','world:dynamics/dabs/10','kb');

REPLACE INTO rita_essence (concept,n,kind,rel,obj,note_ru,source) VALUES
 ('obj:starting',1,'essential','is_a','obj:process','трогание с места — переход тела из покоя к движению, когда действующее воздействие превысило сопротивление','world:dynamics/dabs/10'),
 ('obj:breakthrough',1,'essential','is_a','obj:process','пробой — резкий переход проводящей или изолирующей системы в новое состояние после превышения критического напряжения','world:dynamics/dabs/10'),
 ('obj:ignition',1,'essential','is_a','obj:process','воспламенение — начало устойчивого горения после превышения порога зажигания','world:dynamics/dabs/10'),
 ('obj:balancing_feedback',1,'essential','is_a','obj:feedback','уравновешивающая обратная связь — уменьшение отклонения величины от заданного уровня','world:dynamics/dabs/10'),
 ('obj:reinforcing_feedback',1,'essential','is_a','obj:feedback','усиливающая обратная связь — увеличение отклонения, вызванное результатом самого процесса','world:dynamics/dabs/10'),
 ('obj:matter_transfer',1,'essential','is_a','obj:process','перенос вещества — переход вещества от источника к приёмнику с сохранением количества','world:dynamics/dabs/10'),
 ('obj:energy_transfer',1,'essential','is_a','obj:process','перенос энергии — передача энергии от источника к приёмнику без исчезновения энергии','world:dynamics/dabs/10'),
 ('obj:force_transfer',1,'essential','is_a','obj:process','передача силы — действие источника на приёмник через контакт или связь','world:dynamics/dabs/10'),
 ('obj:information_transfer',1,'essential','is_a','obj:process','передача сведений — изменение состояния приёмника под действием сообщения от источника','world:dynamics/dabs/10'),
 ('obj:damped_oscillation',1,'essential','is_a','obj:oscillation','затухающее колебание — колебание, амплитуда которого уменьшается из-за потерь','world:dynamics/dabs/10'),
 ('obj:forced_oscillation',1,'essential','is_a','obj:oscillation','вынужденное колебание — колебание под действием периодического внешнего воздействия','world:dynamics/dabs/10');

REPLACE INTO rita_process (id,name_ru,kind,note_ru,source) VALUES
 ('proc:threshold_starting','трогание с места','schema','суть: накопленное воздействие превышает сопротивление, и покоящаяся сущность начинает двигаться; форма: q растёт до q_limit — учебник физики, второй закон Ньютона','world:dynamics/dabs/10'),
 ('proc:threshold_breakthrough','пробой','schema','суть: напряжение превышает критический предел, и проводимость системы резко меняется; форма порога — учебник физики, электрический пробой','world:dynamics/dabs/10'),
 ('proc:threshold_ignition','воспламенение','schema','суть: запас энергии или температура превышает порог зажигания, после чего начинается устойчивое горение; учебник химии, теория горения','world:dynamics/dabs/10'),
 ('proc:threshold_boiling','закипание','schema','суть: температура жидкости достигает условия кипения, и в объёме образуется пар; учебник физики, фазовые переходы','world:dynamics/dabs/10'),
 ('proc:feedback_balancing','уравновешивающая обратная связь','schema','суть: отклонение уменьшает собственное дальнейшее изменение; общая форма q = q - rate*(q-q_eq)*dt — Берталанфи, Форрестер, Медоуз','world:dynamics/dabs/10'),
 ('proc:feedback_reinforcing','усиливающая обратная связь','schema','суть: изменение увеличивает дальнейшее изменение; общая форма q = q + rate*q*dt — Форрестер, Медоуз, «Азбука системного мышления»','world:dynamics/dabs/10'),
 ('proc:transfer_matter','перенос вещества','schema','суть: поток вещества уменьшает запас источника и увеличивает запас приёмника; учебник физики, закон сохранения вещества','world:dynamics/dabs/10'),
 ('proc:transfer_energy','перенос энергии','schema','суть: поток энергии уходит от источника к приёмнику; учебник физики, закон сохранения энергии','world:dynamics/dabs/10'),
 ('proc:transfer_force','перенос силы','schema','суть: взаимодействие передаёт действие источника приёмнику через связь; учебник физики, третий закон Ньютона','world:dynamics/dabs/10'),
 ('proc:transfer_information','перенос сведений','schema','суть: сообщение переносит различие состояния от источника к приёмнику; Берталанфи, общая теория систем','world:dynamics/dabs/10'),
 ('proc:oscillation_damped','затухающие колебания','schema','суть: отклонение и поток повторяются, а потеря пропорциональна текущему потоку; учебник физики, затухающие колебания','world:dynamics/dabs/10'),
 ('proc:oscillation_forced','вынужденные колебания','schema','суть: внешняя периодическая передача поддерживает колебание; учебник физики, вынужденные колебания','world:dynamics/dabs/10'),
 ('proc:oscillation_resonance','резонанс','schema','суть: при совпадении частоты воздействия и собственной частоты амплитуда возрастает; учебник физики, резонанс','world:dynamics/dabs/10');

REPLACE INTO rita_process_role (process,role,class,title_ru) VALUES
 ('proc:threshold_starting','agent','obj:force','действующая сила'),('proc:threshold_starting','object','obj:thing','тело'),
 ('proc:threshold_breakthrough','agent','obj:force','напряжение'),('proc:threshold_breakthrough','object','obj:device','система'),
 ('proc:threshold_ignition','agent','obj:energy','подводимая энергия'),('proc:threshold_ignition','object','obj:substance','горючее вещество'),
 ('proc:threshold_boiling','agent','obj:energy','тепловой поток'),('proc:threshold_boiling','object','obj:water','жидкость'),
 ('proc:feedback_balancing','object','obj:thing','регулируемая система'),('proc:feedback_reinforcing','object','obj:thing','система'),
 ('proc:transfer_matter','agent','obj:thing','источник'),('proc:transfer_matter','object','obj:thing','приёмник'),('proc:transfer_matter','medium','obj:substance','вещество'),
 ('proc:transfer_energy','agent','obj:thing','источник'),('proc:transfer_energy','object','obj:thing','приёмник'),('proc:transfer_energy','medium','obj:energy','энергия'),
 ('proc:transfer_force','agent','obj:thing','источник действия'),('proc:transfer_force','object','obj:thing','приёмник действия'),('proc:transfer_force','medium','obj:force','сила'),
 ('proc:transfer_information','agent','obj:thing','источник сообщения'),('proc:transfer_information','object','obj:thing','приёмник сообщения'),('proc:transfer_information','medium','obj:information','сведения'),
 ('proc:oscillation_damped','object','obj:thing','колеблющаяся система'),('proc:oscillation_forced','agent','obj:thing','внешний возбудитель'),('proc:oscillation_forced','object','obj:thing','колеблющаяся система'),('proc:oscillation_resonance','agent','obj:thing','внешний возбудитель'),('proc:oscillation_resonance','object','obj:thing','колеблющаяся система');

REPLACE INTO rita_process_rule (process,n,sym,expr,unit,note_ru) VALUES
 ('proc:threshold_starting',1,'object.q','object.q + agent.rate * exec.g * dt','условная','общая пороговая форма q(t+dt)=q(t)+rate*dt; зависимость силы от g — учебник физики'),
 ('proc:threshold_breakthrough',1,'object.q','object.q + agent.rate * dt','условная','напряжение нарастает со скоростью rate до критического предела; учебник физики'),
 ('proc:threshold_ignition',1,'object.q','object.q + agent.rate * exec.g * dt','условная','подвод энергии накапливает условную величину q; теория порогового зажигания'),
 ('proc:threshold_boiling',1,'object.q','object.q + agent.rate * exec.g * dt','условная','тепловой поток изменяет q до предела кипения; учебник физики'),
 ('proc:feedback_balancing',1,'object.q','object.q - object.rate * (object.q - object.q_eq) * dt','условная','уравновешивающая обратная связь уменьшает отклонение; Берталанфи, Форрестер, Медоуз'),
 ('proc:feedback_reinforcing',1,'object.q','object.q + object.rate * object.q * dt','условная','усиливающая обратная связь пропорциональна достигнутому q; Форрестер, Медоуз'),
 ('proc:transfer_matter',1,'agent.q','agent.q - object.flow * dt','условная','баланс источника: убыль равна потоку; закон сохранения вещества'),('proc:transfer_matter',2,'object.q','object.q + object.flow * dt','условная','баланс приёмника: приток равен потоку; закон сохранения вещества'),
 ('proc:transfer_energy',1,'agent.q','agent.q - object.flow * dt','условная','источник теряет переданный поток энергии; закон сохранения энергии'),('proc:transfer_energy',2,'object.q','object.q + object.flow * dt','условная','приёмник получает тот же поток энергии; закон сохранения энергии'),
 ('proc:transfer_force',1,'object.q','object.q + medium.flow * dt','условная','действие силы на приёмник накапливается по потоку; второй закон Ньютона'),
 ('proc:transfer_information',1,'object.q','object.q + medium.flow * dt','условная','состояние приёмника изменяется на поток сведений; Берталанфи'),
 ('proc:oscillation_damped',1,'object.q','object.q + object.flow * dt','условная','положение меняется на поток; определение скорости'),('proc:oscillation_damped',2,'object.flow','object.flow - object.rate * object.flow * dt','условная','поток затухает пропорционально себе; модель затухания'),
 ('proc:oscillation_forced',1,'object.q','object.q + object.flow * dt','условная','отклонение меняется на скорость; учебник физики'),('proc:oscillation_forced',2,'object.flow','object.flow + agent.flow * dt - object.rate * object.flow * dt','условная','внешний поток поддерживает колебание, потери его уменьшают'),
 ('proc:oscillation_resonance',1,'object.q','object.q + object.flow * dt','условная','амплитуда меняется на поток; учебник физики'),('proc:oscillation_resonance',2,'object.flow','object.flow + agent.flow * dt','условная','совпадение частот усиливает поток и амплитуду; учебник физики');

REPLACE INTO rita_process_trigger (process,n,cond,role,state,next,stop,say_ru) VALUES
 ('proc:threshold_starting',1,'object.q > object.q_limit','object','движется','',1,'тело тронулось: q {object.q} превысила предел {object.q_limit}'),
 ('proc:threshold_breakthrough',1,'object.q > object.q_limit','object','пробит','',1,'произошёл пробой: q {object.q} превысила предел {object.q_limit}'),
 ('proc:threshold_ignition',1,'object.q > object.q_limit','object','горит','',1,'воспламенение: q {object.q} превысила порог {object.q_limit}'),
 ('proc:threshold_boiling',1,'object.q > object.q_limit','object','кипит','',1,'закипание: q {object.q} превысила порог {object.q_limit}'),
 ('proc:feedback_balancing',1,'abs(object.q - object.q_eq) < object.limit','object','уравновешено','',1,'система приблизилась к равновесию: q {object.q}'),
 ('proc:feedback_reinforcing',1,'object.q > object.q_limit','object','усилено','',1,'усиливающая связь достигла предела: q {object.q}'),
 ('proc:transfer_matter',1,'agent.q <= 0','agent','источник исчерпан','',1,'источник вещества исчерпан'),('proc:transfer_energy',1,'agent.q <= 0','agent','источник исчерпан','',1,'источник энергии исчерпан'),
 ('proc:transfer_force',1,'object.q > object.q_limit','object','предел действия достигнут','',1,'приёмник получил предел действия'),('proc:transfer_information',1,'object.q > object.q_limit','object','сведения приняты','',1,'приёмник получил сведения'),
 ('proc:oscillation_damped',1,'abs(object.flow) < object.limit','object','затихло','',1,'затухающие колебания прекратились'),
 ('proc:oscillation_forced',1,'abs(object.q) > object.q_limit','object','амплитуда достигнута','',1,'вынужденное колебание достигло предела'),
 ('proc:oscillation_resonance',1,'abs(object.q) > object.q_limit','object','резонанс достигнут','',1,'амплитуда резонанса превысила предел');

REPLACE INTO rita_process_link (process,rel,target,note_ru,source) VALUES
 ('proc:threshold_starting','is_a','proc:a_threshold','пример перехода через порог сопротивления','world:dynamics/dabs/10'),('proc:threshold_breakthrough','is_a','proc:a_threshold','пример электрического порога','world:dynamics/dabs/10'),('proc:threshold_ignition','is_a','proc:a_threshold','пример химического порога','world:dynamics/dabs/10'),('proc:threshold_boiling','is_a','proc:a_threshold','пример фазового порога','world:dynamics/dabs/10'),
 ('proc:feedback_balancing','is_a','proc:a_feedback','уравновешивающий контур','world:dynamics/dabs/10'),('proc:feedback_reinforcing','is_a','proc:a_feedback','усиливающий контур','world:dynamics/dabs/10'),
 ('proc:transfer_matter','is_a','proc:a_transfer','поток вещества','world:dynamics/dabs/10'),('proc:transfer_energy','is_a','proc:a_transfer','поток энергии','world:dynamics/dabs/10'),('proc:transfer_force','is_a','proc:a_transfer','поток силы','world:dynamics/dabs/10'),('proc:transfer_information','is_a','proc:a_transfer','поток сведений','world:dynamics/dabs/10'),
 ('proc:oscillation_damped','is_a','proc:a_oscillation','колебание с потерями','world:dynamics/dabs/10'),('proc:oscillation_forced','is_a','proc:a_oscillation','колебание от внешнего воздействия','world:dynamics/dabs/10'),('proc:oscillation_resonance','is_a','proc:a_oscillation','колебание с усилением на собственной частоте','world:dynamics/dabs/10'),
 ('proc:threshold_starting','concept','obj:starting','суть порогового начала движения','world:dynamics/dabs/10'),('proc:threshold_breakthrough','concept','obj:breakthrough','суть пробоя','world:dynamics/dabs/10'),('proc:threshold_ignition','concept','obj:ignition','суть воспламенения','world:dynamics/dabs/10'),('proc:threshold_boiling','concept','obj:boiling','суть закипания','world:dynamics/dabs/10'),('proc:feedback_balancing','concept','obj:balancing_feedback','суть уравновешивания','world:dynamics/dabs/10'),('proc:feedback_reinforcing','concept','obj:reinforcing_feedback','суть усиления','world:dynamics/dabs/10'),('proc:transfer_matter','concept','obj:matter_transfer','суть переноса вещества','world:dynamics/dabs/10'),('proc:transfer_energy','concept','obj:energy_transfer','суть переноса энергии','world:dynamics/dabs/10'),('proc:transfer_force','concept','obj:force_transfer','суть передачи силы','world:dynamics/dabs/10'),('proc:transfer_information','concept','obj:information_transfer','суть передачи сведений','world:dynamics/dabs/10'),('proc:oscillation_damped','concept','obj:damped_oscillation','суть затухания','world:dynamics/dabs/10'),('proc:oscillation_forced','concept','obj:forced_oscillation','суть вынужденного колебания','world:dynamics/dabs/10'),('proc:oscillation_resonance','concept','obj:resonance','суть резонанса','world:dynamics/dabs/10'),
 ('proc:feedback_balancing','opposite','proc:feedback_reinforcing','уменьшение отклонения противоположно его усилению','world:dynamics/dabs/10');

REPLACE INTO rita_process_map (process,schema_id,asym,csym,source) VALUES
 ('proc:threshold_starting','proc:a_threshold','object.q','object.q','world:dynamics/dabs/10'),('proc:threshold_starting','proc:a_threshold','object.q_limit','object.q_limit','world:dynamics/dabs/10'),
 ('proc:threshold_breakthrough','proc:a_threshold','object.q','object.q','world:dynamics/dabs/10'),('proc:threshold_breakthrough','proc:a_threshold','object.q_limit','object.q_limit','world:dynamics/dabs/10'),('proc:threshold_ignition','proc:a_threshold','object.q','object.q','world:dynamics/dabs/10'),('proc:threshold_ignition','proc:a_threshold','object.q_limit','object.q_limit','world:dynamics/dabs/10'),('proc:threshold_boiling','proc:a_threshold','object.q','object.q','world:dynamics/dabs/10'),('proc:threshold_boiling','proc:a_threshold','object.q_limit','object.q_limit','world:dynamics/dabs/10'),
 ('proc:feedback_balancing','proc:a_feedback','object.q','object.q','world:dynamics/dabs/10'),('proc:feedback_balancing','proc:a_feedback','object.rate','object.rate','world:dynamics/dabs/10'),('proc:feedback_reinforcing','proc:a_feedback','object.q','object.q','world:dynamics/dabs/10'),('proc:feedback_reinforcing','proc:a_feedback','object.rate','object.rate','world:dynamics/dabs/10'),
 ('proc:transfer_matter','proc:a_transfer','agent.q','agent.q','world:dynamics/dabs/10'),('proc:transfer_matter','proc:a_transfer','object.q','object.q','world:dynamics/dabs/10'),('proc:transfer_matter','proc:a_transfer','object.flow','object.flow','world:dynamics/dabs/10'),('proc:transfer_energy','proc:a_transfer','agent.q','agent.q','world:dynamics/dabs/10'),('proc:transfer_energy','proc:a_transfer','object.q','object.q','world:dynamics/dabs/10'),('proc:transfer_energy','proc:a_transfer','object.flow','object.flow','world:dynamics/dabs/10'),('proc:transfer_force','proc:a_transfer','agent.q','agent.q','world:dynamics/dabs/10'),('proc:transfer_force','proc:a_transfer','object.q','object.q','world:dynamics/dabs/10'),('proc:transfer_force','proc:a_transfer','object.flow','medium.flow','world:dynamics/dabs/10'),('proc:transfer_information','proc:a_transfer','agent.q','agent.q','world:dynamics/dabs/10'),('proc:transfer_information','proc:a_transfer','object.q','object.q','world:dynamics/dabs/10'),('proc:transfer_information','proc:a_transfer','object.flow','medium.flow','world:dynamics/dabs/10'),
 ('proc:oscillation_damped','proc:a_oscillation','object.q','object.q','world:dynamics/dabs/10'),('proc:oscillation_damped','proc:a_oscillation','object.rate','object.rate','world:dynamics/dabs/10'),('proc:oscillation_damped','proc:a_oscillation','object.flow','object.flow','world:dynamics/dabs/10'),('proc:oscillation_forced','proc:a_oscillation','object.q','object.q','world:dynamics/dabs/10'),('proc:oscillation_forced','proc:a_oscillation','object.rate','object.rate','world:dynamics/dabs/10'),('proc:oscillation_forced','proc:a_oscillation','object.flow','object.flow','world:dynamics/dabs/10'),('proc:oscillation_resonance','proc:a_oscillation','object.q','object.q','world:dynamics/dabs/10'),('proc:oscillation_resonance','proc:a_oscillation','object.flow','object.flow','world:dynamics/dabs/10');

REPLACE INTO rita_state_trans (class,from_state,to_state,process,cond_ru,cond,reversible,source) VALUES
 ('obj:water','жидкость','пар','proc:threshold_boiling','температура достигла порога кипения','self.T > self.T_boil',1,'world:dynamics/dabs/10'),
 ('obj:substance','негорючее','горящее','proc:threshold_ignition','накопленная энергия превысила порог зажигания','self.q > self.q_limit',0,'world:dynamics/dabs/10');
