-- Динамика передачи сигнала: перенос сообщения, кодирование и декодирование,
-- шум, искажение, затухание и усиление. Числовые параметры сцены задаются
-- через --set: для конкретного канала и среды проверенных постоянных здесь нет.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3info/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3info/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3info/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3info/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3info/10';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3info/10';

DELETE FROM rita_process_role WHERE process IN (
  'proc:signal_attenuation', 'proc:signal_amplification',
  'proc:signal_distortion', 'proc:signal_decoding'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:signal_attenuation', 'proc:signal_amplification'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:signal_attenuation', 'proc:signal_amplification'
);

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:shannon_channel_capacity', 'теорема Шеннона о пропускной способности канала',
   'C = B * log2(1 + S / N)',
   'предельная скорость надёжной передачи зависит от полосы канала и отношения мощности сигнала к шуму; К. Шеннон, A Mathematical Theory of Communication, 1948',
   'world:dynamics/dk3info/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:signal_attenuation', 'затухание сигнала', 'electric',
   'уровень сигнала уменьшается при передаче по каналу; в сцене используется упрощённая модель убыли с расстоянием, а коэффициент задаётся конкретным каналом',
   'world:dynamics/dk3info/10'),
  ('proc:signal_amplification', 'усиление сигнала', 'electric',
   'усилитель увеличивает уровень передаваемого сигнала перед дальнейшей передачей или приёмом',
   'world:dynamics/dk3info/10'),
  ('proc:signal_distortion', 'искажение сигнала', 'electric',
   'принятый сигнал отличается от переданного из-за шума и изменений канала',
   'world:dynamics/dk3info/10'),
  ('proc:signal_decoding', 'декодирование сигнала', 'social',
   'приёмник преобразует закодированный сигнал обратно в сообщение по правилу кода',
   'world:dynamics/dk3info/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:signal_attenuation', 'object', 'obj:carrier_signal', 'передаваемый сигнал'),
  ('proc:signal_amplification', 'agent', 'obj:signal_amplifier', 'усилитель сигнала'),
  ('proc:signal_amplification', 'object', 'obj:carrier_signal', 'усиливаемый сигнал'),
  ('proc:signal_distortion', 'object', 'obj:carrier_signal', 'искажаемый сигнал'),
  ('proc:signal_distortion', 'medium', 'obj:electronic_noise', 'шум канала'),
  ('proc:signal_decoding', 'agent', 'obj:device', 'приёмник'),
  ('proc:signal_decoding', 'object', 'obj:information', 'восстанавливаемое сообщение'),
  ('proc:signal_decoding', 'medium', 'obj:carrier_signal', 'закодированный сигнал');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:signal_attenuation', 1, 'object.q',
   'max(0, object.q - object.rate * object.distance * dt)',
   'условная',
   'упрощённая модель убыли уровня с расстоянием; коэффициент канала задаётся сценой, без универсального числа'),
  ('proc:signal_amplification', 1, 'object.q',
   'object.q * agent.gain',
   'условная',
   'выходной уровень равен входному уровню, умноженному на коэффициент усиления; принцип работы усилителя описан в учебнике электроники');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:signal_attenuation', 1, 'object.q <= object.q_limit', 'object', 'затух', '', 1,
   'сигнал затух: уровень {object.q} достиг предела при передаче на расстояние {object.distance}'),
  ('proc:signal_amplification', 1, 'object.q >= object.q_limit', 'object', 'усилен', '', 1,
   'сигнал усилен до уровня {object.q}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:signal_attenuation', 'is_a', 'proc:a_decay', 'сигнал убывает по мере передачи', 'world:dynamics/dk3info/10'),
  ('proc:signal_amplification', 'is_a', 'proc:a_growth', 'усиление увеличивает уровень сигнала', 'world:dynamics/dk3info/10'),
  ('proc:signal_distortion', 'is_a', 'proc:a_transformation', 'шум изменяет форму или значение сигнала', 'world:dynamics/dk3info/10'),
  ('proc:signal_decoding', 'is_a', 'proc:a_transformation', 'закодированное представление преобразуется в сообщение', 'world:dynamics/dk3info/10'),
  ('proc:signal_transmission', 'is_a', 'proc:transfer_information', 'передача сигнала является переносом сведений', 'world:dynamics/dk3info/10'),
  ('proc:data_encoding', 'enables', 'proc:signal_transmission', 'кодирование подготавливает сведения к передаче', 'world:dynamics/dk3info/10'),
  ('proc:signal_decoding', 'part_of', 'proc:transfer_information', 'декодирование завершает перенос сведений у приёмника', 'world:dynamics/dk3info/10'),
  ('proc:signal_attenuation', 'part_of', 'proc:signal_transmission', 'затухание происходит внутри передачи по каналу', 'world:dynamics/dk3info/10'),
  ('proc:signal_distortion', 'causes', 'proc:signal_decoding', 'искажённый сигнал затрудняет восстановление сообщения', 'world:dynamics/dk3info/10'),
  ('proc:signal_amplification', 'prevents', 'proc:signal_attenuation', 'усиление может компенсировать потери уровня', 'world:dynamics/dk3info/10'),
  ('proc:transfer_information', 'law', 'law:shannon_channel_capacity', 'надёжность и скорость передачи ограничены шумом и полосой канала', 'world:dynamics/dk3info/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:signal_attenuation', 'proc:a_decay', 'object.q', 'object.q', 'world:dynamics/dk3info/10'),
  ('proc:signal_amplification', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dk3info/10'),
  ('proc:signal_distortion', 'proc:a_transformation', 'object', 'object', 'world:dynamics/dk3info/10'),
  ('proc:signal_decoding', 'proc:a_transformation', 'object', 'object', 'world:dynamics/dk3info/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:carrier_signal', 'сильный', 'ослабленный', 'proc:signal_attenuation',
   'уровень сигнала достиг предела затухания', 'self.q <= self.q_limit', 1, 'world:dynamics/dk3info/10'),
  ('obj:carrier_signal', 'ослабленный', 'усиленный', 'proc:signal_amplification',
   'усилитель повысил уровень сигнала', 'self.q >= self.q_limit', 1, 'world:dynamics/dk3info/10');
