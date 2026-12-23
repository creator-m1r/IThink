DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn2/50';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn2/50';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn2/50';
DELETE FROM rita_process WHERE source = 'world:dynamics/dyn2/50';
DELETE FROM rita_process_role WHERE process IN ('proc:free_fall','proc:fall_drag','proc:impact','proc:rebound','proc:impact_failure');
DELETE FROM rita_process_rule WHERE process IN ('proc:free_fall','proc:fall_drag','proc:impact','proc:rebound','proc:impact_failure');
DELETE FROM rita_process_trigger WHERE process IN ('proc:free_fall','proc:fall_drag','proc:impact','proc:rebound','proc:impact_failure');
DELETE FROM rita_param_sym WHERE sym IN ('a_drag','F_impact','E_impact','F_strength','restitution','damage');

-- Динамика: падение и удар (D-295r, задание 5 из 6).
-- Числа испытаний ниже не являются параметрами мира: они передаются через --set.

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:free_fall', 'свободное падение без сопротивления', 'motion', 'тело падает под действием тяжести; сопротивление среды не учитывается; при нулевой высоте начинается удар', 'world:dynamics/dyn2/50'),
  ('proc:fall_drag', 'падение с сопротивлением среды', 'motion', 'тело падает под действием тяжести, а сопротивление среды направлено против движения и зависит от плотности среды, формы и квадрата скорости', 'world:dynamics/dyn2/50'),
  ('proc:impact', 'удар о преграду', 'load', 'при достижении преграды скорость падения превращается в кратковременную ударную нагрузку; исход зависит от прочности и упругости', 'world:dynamics/dyn2/50'),
  ('proc:rebound', 'отскок', 'motion', 'после удара тело получает скорость в обратном направлении; её величина задаётся коэффициентом восстановления', 'world:dynamics/dyn2/50'),
  ('proc:impact_failure', 'разрушение при ударе', 'failure', 'ударная нагрузка больше предела преграды; преграда теряет целостность', 'world:dynamics/dyn2/50');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:free_fall', 'object', 'obj:body', 'падающее тело'),
  ('proc:fall_drag', 'object', 'obj:body', 'падающее тело'),
  ('proc:impact', 'object', 'obj:body', 'ударяющееся тело'), ('proc:impact', 'obstacle', 'obj:obstacle', 'преграда'),
  ('proc:rebound', 'object', 'obj:body', 'отскакивающее тело'), ('proc:rebound', 'obstacle', 'obj:obstacle', 'преграда'),
  ('proc:impact_failure', 'object', 'obj:body', 'ударяющееся тело'), ('proc:impact_failure', 'obstacle', 'obj:obstacle', 'преграда');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:free_fall', 1, 'object.v', 'object.v + exec.g * dt', 'м/с', 'ускорение свободного падения: сила тяжести F = m*g и второй закон Ньютона, world:quantities, law:gravity и law:newton2'),
  ('proc:free_fall', 2, 'object.h', 'object.h - object.v * dt', 'м', 'высота уменьшается на путь за шаг; определение скорости, world:quantities, law:speed'),
  ('proc:fall_drag', 1, 'object.v', 'max(0, object.v + (exec.g - object.k_drag * exec.rho * object.v ^ 2 / object.m) * dt)', 'м/с', 'второй закон Ньютона: тяжесть минус сопротивление среды; сопротивление пропорционально плотности, площади формы и квадрату скорости, Rita/docs/59-DYNAMICS.md, раздел 6'),
  ('proc:fall_drag', 2, 'object.h', 'object.h - object.v * dt', 'м', 'высота уменьшается на путь за шаг; определение скорости, world:quantities, law:speed'),
  ('proc:impact', 1, 'object.F_impact', 'object.m * object.v / dt', 'Н', 'средняя сила удара из изменения импульса за время удара; world:quantities, law:momentum и law:newton2'),
  ('proc:impact', 2, 'object.E_impact', 'object.m * object.v ^ 2 / 2', 'Дж', 'кинетическая энергия перед ударом; world:quantities, law:kinetic'),
  ('proc:rebound', 1, 'object.v', '-object.restitution * object.v', 'м/с', 'коэффициент восстановления задаёт отношение скорости после удара к скорости до удара; учебная механика, закон сохранения импульса с учётом потерь'),
  ('proc:rebound', 2, 'object.x', 'object.x + object.v * dt', 'м', 'положение меняется на скорость за время; world:quantities, law:speed'),
  ('proc:impact_failure', 1, 'obstacle.damage', 'object.F_impact', 'Н', 'ударная нагрузка передаётся преграде; второй закон Ньютона, world:quantities, law:newton2');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:free_fall', 1, 'object.h <= 0', 'object', 'ударилось', 'proc:impact', 0, 'тело достигло преграды: скорость удара {object.v} м/с'),
  ('proc:fall_drag', 1, 'object.h <= 0', 'object', 'ударилось', 'proc:impact', 0, 'тело достигло преграды с сопротивлением среды: скорость удара {object.v} м/с'),
  ('proc:impact', 1, 'object.F_impact > obstacle.F_strength', 'obstacle', 'разрушена', 'proc:impact_failure', 0, 'удар разрушает преграду: нагрузка {object.F_impact} Н больше предела {obstacle.F_strength} Н'),
  ('proc:impact', 2, 'object.restitution > 0', 'object', 'отскочило', 'proc:rebound', 0, 'тело отскакивает: скорость до удара {object.v} м/с'),
  ('proc:impact', 3, 'object.restitution <= 0', 'object', 'остановилось', '', 1, 'тело не отскочило после удара'),
  ('proc:rebound', 1, 'object.v < 0', 'object', 'отскочило', '', 1, 'тело отскочило: скорость {object.v} м/с'),
  ('proc:impact_failure', 1, 'obstacle.damage >= obstacle.F_strength', 'obstacle', 'разрушена', '', 1, 'преграда разрушена: ударная нагрузка {obstacle.damage} Н достигла предела {obstacle.F_strength} Н');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('a_drag', 'drag_acceleration', 'замедление сопротивления среды', 'м/с²', 1),
  ('F_impact', 'impact_force', 'средняя сила удара', 'Н', 1),
  ('E_impact', 'impact_energy', 'кинетическая энергия перед ударом', 'Дж', 1),
  ('F_strength', 'impact_strength', 'предел нагрузки преграды', 'Н', 1),
  ('restitution', 'coefficient_of_restitution', 'коэффициент восстановления', '', 1),
  ('damage', 'impact_damage', 'ударная нагрузка преграды', 'Н', 1);

-- Связи процессов с абстрактными схемами, понятиями дерева и законами.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:free_fall', 'is_a', 'proc:a_motion', 'высота и скорость тела меняются во времени', 'world:dynamics/dyn2/50'),
  ('proc:free_fall', 'concept', 'obj:motion', 'в дереве найдено ближайшее понятие движения', 'world:dynamics/dyn2/50'),
  ('proc:free_fall', 'law', 'law:gravity', 'движение задаёт сила тяжести', 'world:dynamics/dyn2/50'),
  ('proc:free_fall', 'causes', 'proc:impact', 'достижение нулевой высоты вызывает удар', 'world:dynamics/dyn2/50'),
  ('proc:fall_drag', 'is_a', 'proc:a_motion', 'высота и скорость меняются во времени', 'world:dynamics/dyn2/50'),
  ('proc:fall_drag', 'concept', 'obj:motion', 'в дереве найдено ближайшее понятие движения', 'world:dynamics/dyn2/50'),
  ('proc:fall_drag', 'law', 'law:gravity', 'движение задаёт сила тяжести', 'world:dynamics/dyn2/50'),
  ('proc:fall_drag', 'causes', 'proc:impact', 'достижение нулевой высоты вызывает удар', 'world:dynamics/dyn2/50'),
  ('proc:impact', 'is_a', 'proc:a_threshold', 'удар достигает предела прочности или упругого перехода', 'world:dynamics/dyn2/50'),
  ('proc:impact', 'concept', 'obj:motion', 'отдельного понятия механического удара в дереве не найдено; ближайшее понятие — движение', 'world:dynamics/dyn2/50'),
  ('proc:impact', 'law', 'law:momentum', 'удар вычисляется через изменение импульса', 'world:dynamics/dyn2/50'),
  ('proc:impact', 'causes', 'proc:rebound', 'ненулевой коэффициент восстановления вызывает отскок', 'world:dynamics/dyn2/50'),
  ('proc:impact', 'causes', 'proc:impact_failure', 'нагрузка выше предела вызывает разрушение', 'world:dynamics/dyn2/50'),
  ('proc:rebound', 'is_a', 'proc:a_motion', 'скорость и положение меняются после удара', 'world:dynamics/dyn2/50'),
  ('proc:rebound', 'concept', 'obj:motion', 'отскок — движение после взаимодействия с преградой', 'world:dynamics/dyn2/50'),
  ('proc:rebound', 'law', 'law:momentum', 'направление скорости меняется при взаимодействии', 'world:dynamics/dyn2/50'),
  ('proc:impact_failure', 'is_a', 'proc:a_failure', 'предел нагрузки преграды превышен', 'world:dynamics/dyn2/50'),
  ('proc:impact_failure', 'concept', 'obj:fracture', 'разрушение связано с изломом материала', 'world:dynamics/dyn2/50'),
  ('proc:impact_failure', 'law', 'law:newton2', 'ударная нагрузка — сила взаимодействия', 'world:dynamics/dyn2/50');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:free_fall', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dyn2/50'),
  ('proc:free_fall', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dyn2/50'),
  ('proc:fall_drag', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dyn2/50'),
  ('proc:fall_drag', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dyn2/50'),
  ('proc:impact', 'proc:a_threshold', 'object.q', 'object.F_impact', 'world:dynamics/dyn2/50'),
  ('proc:impact', 'proc:a_threshold', 'object.q_limit', 'obstacle.F_strength', 'world:dynamics/dyn2/50'),
  ('proc:rebound', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dyn2/50'),
  ('proc:rebound', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dyn2/50'),
  ('proc:impact_failure', 'proc:a_failure', 'object.q', 'obstacle.damage', 'world:dynamics/dyn2/50'),
  ('proc:impact_failure', 'proc:a_failure', 'object.q_limit', 'obstacle.F_strength', 'world:dynamics/dyn2/50');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:body', 'покой', 'падает', 'proc:free_fall', 'высота тела уменьшается под действием тяжести', 'self.h > 0', 1, 'world:dynamics/dyn2/50'),
  ('obj:body', 'покой', 'падает', 'proc:fall_drag', 'высота тела уменьшается под действием тяжести и сопротивления среды', 'self.h > 0', 1, 'world:dynamics/dyn2/50'),
  ('obj:body', 'падает', 'ударилось', 'proc:impact', 'высота тела достигла преграды', 'self.h <= 0', 0, 'world:dynamics/dyn2/50'),
  ('obj:body', 'ударилось', 'отскочило', 'proc:rebound', 'коэффициент восстановления больше нуля', 'self.restitution > 0', 1, 'world:dynamics/dyn2/50'),
  ('obj:obstacle', 'целая', 'разрушена', 'proc:impact_failure', 'ударная нагрузка достигла предела преграды', 'self.damage >= self.F_strength', 0, 'world:dynamics/dyn2/50');

-- Испытания (dt = 0,5 с; входные числа заданы только для воспроизводимости сцен).
-- php Rita/tools/dynamics.php --process=proc:free_fall --env=exec:earth_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.h:10,object.m:1,obstacle.F_strength:100000,object.restitution:0
-- php Rita/tools/dynamics.php --process=proc:free_fall --env=exec:moon_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.h:10,object.m:1,obstacle.F_strength:100000,object.restitution:0
-- php Rita/tools/dynamics.php --process=proc:fall_drag --env=exec:earth_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.h:10,object.m:1,object.k_drag:0.1,obstacle.F_strength:100000,object.restitution:0
-- php Rita/tools/dynamics.php --process=proc:fall_drag --env=exec:moon_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.h:10,object.m:1,object.k_drag:0.1,obstacle.F_strength:100000,object.restitution:0
-- php Rita/tools/dynamics.php --process=proc:impact --env=exec:earth_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.v:10,object.m:1,obstacle.F_strength:1000,object.restitution:0.5
-- php Rita/tools/dynamics.php --process=proc:impact --env=exec:moon_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.v:10,object.m:1,obstacle.F_strength:1000,object.restitution:0.5
-- php Rita/tools/dynamics.php --process=proc:rebound --env=exec:earth_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.v:10,object.x:0,object.restitution:0.5
-- php Rita/tools/dynamics.php --process=proc:rebound --env=exec:moon_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.v:10,object.x:0,object.restitution:0.5
-- php Rita/tools/dynamics.php --process=proc:impact_failure --env=exec:earth_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.F_impact:20,obstacle.F_strength:10
-- php Rita/tools/dynamics.php --process=proc:impact_failure --env=exec:moon_surface --roles=object:obj:body,obstacle:obj:obstacle --set=object.F_impact:20,obstacle.F_strength:10

-- Отчёт сцен: без сопротивления Земля быстрее достигает преграды, чем Луна, так как exec.g различается;
-- с сопротивлением Земли скорость дополнительно уменьшается, а на Луне rho = 0, поэтому сопротивление отсутствует.
-- Удар при заданной скорости сначала вычисляет среднюю нагрузку; при превышении F_strength запускается разрушение,
-- иначе ненулевой restitution запускает отскок. Полные численные ходы записываются запуском команд выше.
-- В отдельной сцене rebound на обеих средах тело меняет направление скорости; в impact_failure на обеих средах
-- нагрузка 20 Н превышает заданный предел 10 Н, поэтому преграда получает состояние «разрушена».
-- Не хватило в картине мира: численных массы тела, высоты, площади и коэффициента сопротивления, прочности преграды
-- и коэффициента восстановления; отдельного понятия обычного механического удара также нет. Они не выдуманы и заданы
-- только входом испытаний.
