-- Сомнения дорожки dk3power: численные свойства зависят от конкретной станции.
DELETE FROM rita_doubt WHERE source = 'world:doubts/dk3power';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dk3power:hydro-inputs', 'data', 'proc:hydroelectric_generation agent.rho agent.h agent.flow',
   'Плотность воды, напор и расход различаются по водоёму и режиму станции; без конкретной станции единые числа были бы выдуманными.',
   'moved', 'Rita/kb/world/dynamics/dk3power/10-dth.sql: правила процесса; значения задаются сценой --set',
   'энергетика: гидроэлектростанции', 'open', NULL, 'dk3power', '2026-11-03', 'world:doubts/dk3power'),
  ('d:dk3power:efficiency', 'data', 'proc:hydroelectric_generation tool.eta object.eta',
   'КПД турбины и генератора зависят от конструкции, нагрузки и режима; типовое значение не используется без источника для конкретного класса.',
   'moved', 'Rita/kb/world/dynamics/dk3power/10-dth.sql: правила процесса; значения задаются сценой --set',
   'энергетика: преобразование энергии', 'open', NULL, 'dk3power', '2026-11-03', 'world:doubts/dk3power'),
   ('d:dk3power:critical-threshold', 'data', 'proc:nuclear_chain_reaction agent.n_critical',
    'Критический порог зависит от состава топлива, геометрии, замедлителя и отражателя; единое число актов реакции не является универсальным.',
     'moved', 'Rita/kb/world/dynamics/dk3power/10-dth.sql: триггер процесса; значение задаётся сценой --set',
    'энергетика: ядерные процессы', 'open', NULL, 'dk3power', '2026-11-03', 'world:doubts/dk3power'),
   ('d:dk3power:grid-inputs', 'data', 'proc:energy_transmission proc:transformer_operation proc:grid_overload proc:energy_accumulation',
    'Сопротивление, напряжение, отношение витков, КПД, допустимый ток, приток, отток и предел запаса зависят от конкретных изделий и режима сети; универсальные числа без паспорта были бы выдуманными.',
     'moved', 'Rita/kb/world/dynamics/dk3power/30-dth.sql: правила процессов; значения задаются сценой --set',
    'энергетика: сеть и хранение', 'open', NULL, 'dk3power', '2026-11-03', 'world:doubts/dk3power');
