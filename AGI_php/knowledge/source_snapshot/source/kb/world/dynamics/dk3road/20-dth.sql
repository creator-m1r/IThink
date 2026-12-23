-- Динамика перевозок: груз перемещается между пунктами, посылка проходит
-- стадии доставки, а погрузка и разгрузка образуют логистическую цепочку.
-- Численные параметры маршрута и скорости задаются сценой, без выдуманных
-- постоянных значений.
-- Метка строк: source = 'world:dynamics/dk3road/20'.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3road/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3road/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3road/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3road/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:cargo_transport', 'proc:parcel_delivery', 'proc:loading',
  'proc:unloading', 'proc:logistics_chain'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:cargo_transport', 'proc:parcel_delivery', 'proc:loading',
  'proc:unloading'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:cargo_transport', 'proc:parcel_delivery', 'proc:loading',
  'proc:unloading'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:cargo_transport', 'перевозка груза', 'motion', 'груз перемещается транспортным средством от пункта отправления к пункту назначения', 'world:dynamics/dk3road/20'),
  ('proc:parcel_delivery', 'доставка посылки', 'motion', 'посылка проходит путь от отправителя к получателю через службу доставки', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'погрузка', 'load', 'груз перемещается в транспортное средство или другую ёмкость перед перевозкой', 'world:dynamics/dk3road/20'),
  ('proc:unloading', 'разгрузка', 'load', 'груз извлекается из транспортного средства или другой ёмкости в пункте назначения', 'world:dynamics/dk3road/20'),
  ('proc:logistics_chain', 'логистическая цепочка', 'social', 'последовательность связанных стадий от погрузки груза до его разгрузки и получения', 'world:dynamics/dk3road/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:cargo_transport', 'agent', 'obj:vehicle', 'транспортное средство'),
  ('proc:cargo_transport', 'object', 'obj:goods', 'груз'),
  ('proc:cargo_transport', 'medium', 'obj:road', 'маршрут'),
  ('proc:parcel_delivery', 'agent', 'obj:post', 'служба доставки'),
  ('proc:parcel_delivery', 'object', 'obj:goods', 'посылка'),
  ('proc:parcel_delivery', 'medium', 'obj:road', 'маршрут'),
  ('proc:loading', 'agent', 'obj:human', 'грузчик'),
  ('proc:loading', 'object', 'obj:goods', 'груз'),
  ('proc:loading', 'tool', 'obj:container', 'транспортная ёмкость'),
  ('proc:unloading', 'agent', 'obj:human', 'грузчик'),
  ('proc:unloading', 'object', 'obj:goods', 'груз'),
  ('proc:unloading', 'tool', 'obj:container', 'транспортная ёмкость'),
  ('proc:logistics_chain', 'agent', 'obj:post', 'организатор доставки'),
  ('proc:logistics_chain', 'object', 'obj:goods', 'груз'),
  ('proc:logistics_chain', 'medium', 'obj:road', 'сеть маршрутов');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:cargo_transport', 1, 'object.x', 'object.x + object.v * dt', 'м', 'положение меняется на скорость за время; определение скорости, источник — Rita/kb/world/94-quantities-time.sql'),
  ('proc:parcel_delivery', 1, 'object.x', 'object.x + object.v * dt', 'м', 'положение посылки меняется на скорость за время; определение скорости, источник — Rita/kb/world/94-quantities-time.sql'),
  ('proc:loading', 1, 'object.q', 'object.q + agent.rate * dt', 'ед.', 'количество погружённого груза увеличивается потоком погрузки; уравнение баланса величины'),
  ('proc:unloading', 1, 'object.q', 'max(0, object.q - agent.rate * dt)', 'ед.', 'количество груза в транспортной ёмкости уменьшается потоком разгрузки; уравнение баланса величины');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:cargo_transport', 1, 'object.x >= medium.destination_x', 'object', 'доставлен', '', 1, 'груз доставлен: положение {object.x} м достигло пункта назначения {medium.destination_x} м'),
  ('proc:parcel_delivery', 1, 'object.x >= medium.destination_x', 'object', 'доставлена', '', 1, 'посылка доставлена: положение {object.x} м достигло пункта назначения {medium.destination_x} м'),
  ('proc:loading', 1, 'object.q >= object.q_limit', 'object', 'погружён', '', 1, 'груз погружён: количество {object.q} достигло вместимости {object.q_limit}'),
  ('proc:unloading', 1, 'object.q <= 0', 'object', 'разгружен', '', 1, 'груз разгружен: количество в транспортной ёмкости стало равно нулю');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:cargo_transport', 'is_a', 'proc:a_motion', 'груз меняет положение на маршруте', 'world:dynamics/dk3road/20'),
  ('proc:cargo_transport', 'is_a', 'proc:a_transfer', 'груз перемещается от отправления к назначению', 'world:dynamics/dk3road/20'),
  ('proc:cargo_transport', 'is_a', 'proc:a_threshold', 'доставка завершается при достижении пункта назначения', 'world:dynamics/dk3road/20'),
  ('proc:cargo_transport', 'concept', 'obj:goods', 'перевозимый груз', 'world:dynamics/dk3road/20'),
  ('proc:cargo_transport', 'law', 'law:newton2', 'движение груза является механическим движением; источник — Rita/kb/world/94-quantities-time.sql', 'world:dynamics/dk3road/20'),
  ('proc:cargo_transport', 'causes', 'proc:unloading', 'прибытие груза создаёт условие для разгрузки', 'world:dynamics/dk3road/20'),
  ('proc:parcel_delivery', 'is_a', 'proc:cargo_transport', 'посылка является частным случаем перевозимого груза', 'world:dynamics/dk3road/20'),
  ('proc:parcel_delivery', 'concept', 'obj:post', 'доставка относится к почтовой службе', 'world:dynamics/dk3road/20'),
  ('proc:parcel_delivery', 'causes', 'proc:unloading', 'прибытие посылки приводит к выдаче или разгрузке', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'is_a', 'proc:a_transfer', 'груз переходит из места хранения в транспортную ёмкость', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'is_a', 'proc:a_accumulation', 'количество груза в ёмкости накапливается', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'is_a', 'proc:a_threshold', 'погрузка завершается при достижении вместимости', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'concept', 'obj:goods', 'погружаемый груз', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'enables', 'proc:cargo_transport', 'погрузка делает перевозку возможной', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'opposite', 'proc:unloading', 'разгрузка имеет обратное направление переноса', 'world:dynamics/dk3road/20'),
  ('proc:unloading', 'is_a', 'proc:a_transfer', 'груз переходит из транспортной ёмкости в пункт назначения', 'world:dynamics/dk3road/20'),
  ('proc:unloading', 'is_a', 'proc:a_depletion', 'количество груза в ёмкости убывает', 'world:dynamics/dk3road/20'),
  ('proc:unloading', 'concept', 'obj:goods', 'разгружаемый груз', 'world:dynamics/dk3road/20'),
  ('proc:unloading', 'opposite', 'proc:loading', 'погрузка имеет обратное направление переноса', 'world:dynamics/dk3road/20'),
  ('proc:logistics_chain', 'is_a', 'proc:a_transfer', 'груз проходит последовательные пункты цепочки', 'world:dynamics/dk3road/20'),
  ('proc:cargo_transport', 'part_of', 'proc:logistics_chain', 'перевозка — стадия логистической цепочки', 'world:dynamics/dk3road/20'),
  ('proc:parcel_delivery', 'part_of', 'proc:logistics_chain', 'доставка посылки — стадия логистической цепочки', 'world:dynamics/dk3road/20'),
  ('proc:unloading', 'part_of', 'proc:logistics_chain', 'разгрузка — стадия логистической цепочки', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'causes', 'proc:cargo_transport', 'завершённая погрузка запускает перевозку', 'world:dynamics/dk3road/20'),
  ('proc:cargo_transport', 'enables', 'proc:parcel_delivery', 'перемещение груза по маршруту создаёт стадию доставки', 'world:dynamics/dk3road/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:cargo_transport', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3road/20'),
  ('proc:parcel_delivery', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dk3road/20'),
  ('proc:loading', 'proc:a_accumulation', 'object.inflow', 'agent.rate', 'world:dynamics/dk3road/20'),
  ('proc:unloading', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dk3road/20'),
  ('proc:unloading', 'proc:a_depletion', 'object.outflow', 'agent.rate', 'world:dynamics/dk3road/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:goods', 'не погружён', 'погружён', 'proc:loading', 'количество груза в транспортной ёмкости достигло вместимости', 'self.q >= self.q_limit', 1, 'world:dynamics/dk3road/20'),
  ('obj:goods', 'погружён', 'в пути', 'proc:cargo_transport', 'груз движется между пунктами маршрута', 'self.x < self.destination_x', 1, 'world:dynamics/dk3road/20'),
  ('obj:goods', 'в пути', 'доставлен', 'proc:cargo_transport', 'положение груза достигло пункта назначения', 'self.x >= self.destination_x', 0, 'world:dynamics/dk3road/20'),
  ('obj:goods', 'в транспортной ёмкости', 'разгружен', 'proc:unloading', 'количество груза в транспортной ёмкости стало равно нулю', 'self.q <= 0', 1, 'world:dynamics/dk3road/20'),
  ('obj:goods', 'отправлена', 'доставлена', 'proc:parcel_delivery', 'положение посылки достигло пункта назначения', 'self.x >= self.destination_x', 0, 'world:dynamics/dk3road/20');

-- Испытания всех количественных процессов на двух средах; значения задаёт сцена.
-- php Rita/tools/dynamics.php --process=proc:cargo_transport --env=exec:earth_surface --roles=agent:obj:vehicle,object:obj:goods,medium:obj:road --set=object.x:0,object.v:10,medium.destination_x:30
-- php Rita/tools/dynamics.php --process=proc:cargo_transport --env=exec:moon_surface --roles=agent:obj:vehicle,object:obj:goods,medium:obj:road --set=object.x:0,object.v:10,medium.destination_x:30
-- php Rita/tools/dynamics.php --process=proc:parcel_delivery --env=exec:earth_surface --roles=agent:obj:post,object:obj:goods,medium:obj:road --set=object.x:0,object.v:5,medium.destination_x:15
-- php Rita/tools/dynamics.php --process=proc:parcel_delivery --env=exec:moon_surface --roles=agent:obj:post,object:obj:goods,medium:obj:road --set=object.x:0,object.v:5,medium.destination_x:15
-- php Rita/tools/dynamics.php --process=proc:loading --env=exec:earth_surface --roles=agent:obj:human,object:obj:goods,tool:obj:container --set=object.q:0,agent.rate:4,object.q_limit:10
-- php Rita/tools/dynamics.php --process=proc:loading --env=exec:moon_surface --roles=agent:obj:human,object:obj:goods,tool:obj:container --set=object.q:0,agent.rate:4,object.q_limit:10
-- php Rita/tools/dynamics.php --process=proc:unloading --env=exec:earth_surface --roles=agent:obj:human,object:obj:goods,tool:obj:container --set=object.q:10,agent.rate:4
-- php Rita/tools/dynamics.php --process=proc:unloading --env=exec:moon_surface --roles=agent:obj:human,object:obj:goods,tool:obj:container --set=object.q:10,agent.rate:4

-- Не хватило: отдельного понятия «посылка», «груз», «логистическая цепочка»,
-- а также источника для универсальных нормативных сроков, скоростей и вместимости.
-- Использованы существующие obj:goods и obj:post; численные данные не записаны.
