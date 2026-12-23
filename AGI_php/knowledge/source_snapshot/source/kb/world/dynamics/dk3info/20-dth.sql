-- Динамика вычисления и памяти: запись и чтение данных, сжатие,
-- выполнение алгоритма и обучение модели на примерах.
-- Числовые параметры конкретной системы не записываются без источника;
-- входы количественной сцены задаются явно через --set.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3info/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3info/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3info/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3info/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:data_writing', 'proc:data_reading', 'proc:data_compression',
  'proc:algorithmic_computation', 'proc:model_training'
);
DELETE FROM rita_process_rule WHERE process IN ('proc:model_training');
DELETE FROM rita_process_trigger WHERE process IN ('proc:model_training');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:data_writing', 'запись данных', 'social',
   'данные передаются из вычислительной системы в память или на носитель для сохранения',
   'world:dynamics/dk3info/20'),
  ('proc:data_reading', 'чтение данных', 'social',
   'сохранённые данные извлекаются из памяти или с носителя для дальнейшего использования',
   'world:dynamics/dk3info/20'),
  ('proc:data_compression', 'сжатие данных', 'social',
   'представление данных преобразуется в более компактное представление по правилу сжатия',
   'world:dynamics/dk3info/20'),
  ('proc:algorithmic_computation', 'алгоритмическое вычисление', 'social',
   'процессор последовательно выполняет шаги алгоритма над входными данными и получает результат',
   'world:dynamics/dk3info/20'),
  ('proc:model_training', 'обучение модели', 'social',
   'модель изменяется по примерам: обработка примеров накапливает знание до состояния обученности',
   'world:dynamics/dk3info/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:data_writing', 'agent', 'obj:computer', 'вычислительная система'),
  ('proc:data_writing', 'object', 'obj:data', 'записываемые данные'),
  ('proc:data_writing', 'medium', 'obj:computer_memory', 'память'),
  ('proc:data_reading', 'agent', 'obj:computer', 'вычислительная система'),
  ('proc:data_reading', 'object', 'obj:data', 'читаемые данные'),
  ('proc:data_reading', 'medium', 'obj:computer_memory', 'память'),
  ('proc:data_compression', 'agent', 'obj:processor', 'процессор'),
  ('proc:data_compression', 'object', 'obj:data', 'сжимаемые данные'),
  ('proc:data_compression', 'medium', 'obj:computer_memory', 'память'),
  ('proc:algorithmic_computation', 'agent', 'obj:processor', 'процессор'),
  ('proc:algorithmic_computation', 'object', 'obj:algorithm', 'алгоритм'),
  ('proc:algorithmic_computation', 'medium', 'obj:data', 'входные данные'),
  ('proc:model_training', 'agent', 'obj:processor', 'процессор'),
  ('proc:model_training', 'object', 'obj:artificial_intelligence', 'обучаемая модель'),
  ('proc:model_training', 'medium', 'obj:data', 'примеры');

-- Обучение модели — количественная форма накопления; величины сцены не
-- являются постоянными свойствами конкретной модели.
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:model_training', 1, 'object.q',
   'object.q + object.inflow * dt', '',
   'запас освоенного знания меняется на приток примеров за время; уравнение баланса, общая схема proc:a_accumulation');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:model_training', 1, 'object.q >= object.q_limit', 'object', 'обучена', '', 1,
   'модель обучена: накопленный уровень знания {object.q} достиг предела {object.q_limit}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:data_writing', 'is_a', 'proc:a_transfer', 'данные переносятся в память', 'world:dynamics/dk3info/20'),
  ('proc:data_writing', 'concept', 'obj:data', 'запись относится к данным', 'world:dynamics/dk3info/20'),
  ('proc:data_reading', 'is_a', 'proc:a_transfer', 'данные переносятся из памяти к вычислению', 'world:dynamics/dk3info/20'),
  ('proc:data_reading', 'concept', 'obj:data', 'чтение возвращает данные для использования', 'world:dynamics/dk3info/20'),
  ('proc:data_compression', 'is_a', 'proc:a_transformation', 'представление данных превращается в компактное представление', 'world:dynamics/dk3info/20'),
  ('proc:data_compression', 'concept', 'obj:compression', 'сжатие данных связано с существующим понятием сжатия', 'world:dynamics/dk3info/20'),
  ('proc:algorithmic_computation', 'is_a', 'proc:a_transformation', 'алгоритм преобразует входные данные в результат', 'world:dynamics/dk3info/20'),
  ('proc:algorithmic_computation', 'concept', 'obj:calculation', 'вычисление является расчётом по алгоритму', 'world:dynamics/dk3info/20'),
  ('proc:algorithmic_computation', 'event', 'ev:algorithm_runs', 'алгоритм выполняется по шагам', 'world:dynamics/dk3info/20'),
  ('proc:model_training', 'is_a', 'proc:learning', 'обучение модели является обучением на примерах', 'world:dynamics/dk3info/20'),
  ('proc:model_training', 'is_a', 'proc:a_threshold', 'обученность устанавливается после достижения порога знания', 'world:dynamics/dk3info/20'),
  ('proc:model_training', 'concept', 'obj:learning', 'обучение модели относится к обучению', 'world:dynamics/dk3info/20'),
  ('proc:model_training', 'part_of', 'proc:learning', 'обработка примеров является стадией обучения', 'world:dynamics/dk3info/20'),
  ('proc:data_reading', 'part_of', 'proc:algorithmic_computation', 'чтение — стадия подготовки входа', 'world:dynamics/dk3info/20'),
  ('proc:algorithmic_computation', 'part_of', 'proc:model_training', 'вычисление — стадия обучения модели', 'world:dynamics/dk3info/20'),
  ('proc:data_reading', 'part_of', 'proc:model_training', 'получение примеров — стадия обучения', 'world:dynamics/dk3info/20'),
  ('proc:data_writing', 'part_of', 'proc:model_training', 'сохранение обученной модели — стадия обучения', 'world:dynamics/dk3info/20'),
  ('proc:data_writing', 'enables', 'proc:data_reading', 'сохранённые данные можно прочитать', 'world:dynamics/dk3info/20'),
  ('proc:data_reading', 'enables', 'proc:algorithmic_computation', 'прочитанные данные становятся входом вычисления', 'world:dynamics/dk3info/20'),
  ('proc:algorithmic_computation', 'enables', 'proc:model_training', 'вычисление по примерам изменяет модель', 'world:dynamics/dk3info/20'),
  ('proc:data_compression', 'enables', 'proc:data_writing', 'компактное представление облегчает сохранение данных', 'world:dynamics/dk3info/20'),
  ('proc:model_training', 'causes', 'proc:data_writing', 'обученную модель сохраняют в памяти', 'world:dynamics/dk3info/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:data_writing', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dk3info/20'),
  ('proc:data_reading', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dk3info/20'),
  ('proc:data_compression', 'proc:a_transformation', 'object', 'object', 'world:dynamics/dk3info/20'),
  ('proc:algorithmic_computation', 'proc:a_transformation', 'object', 'medium', 'world:dynamics/dk3info/20'),
  ('proc:model_training', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dk3info/20'),
  ('proc:model_training', 'proc:a_accumulation', 'object.inflow', 'object.inflow', 'world:dynamics/dk3info/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:artificial_intelligence', 'необученная', 'обученная', 'proc:model_training',
   'накопленный запас знания по примерам достиг предела', 'self.q >= self.q_limit', 0,
   'world:dynamics/dk3info/20');

-- Представительная сцена: одна и та же схема обучения на двух средах.
-- Числа — входы испытания, а не свойства модели или среды.
-- php Rita/tools/dynamics.php --process=proc:model_training --env=exec:earth_surface --roles=agent:obj:processor,object:obj:artificial_intelligence,medium:obj:data --set=object.q:0,object.inflow:2,object.q_limit:6
-- Земля: модель обучается накоплением притока примеров и достигает уровня 6.
-- php Rita/tools/dynamics.php --process=proc:model_training --env=exec:moon_surface --roles=agent:obj:processor,object:obj:artificial_intelligence,medium:obj:data --set=object.q:0,object.inflow:2,object.q_limit:6
-- Луна: ход совпадает, так как правило обучения не зависит от параметров тяжести.
