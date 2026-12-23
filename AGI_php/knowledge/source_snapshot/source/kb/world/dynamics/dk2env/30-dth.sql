-- Применимость законов в средах исполнения: поверхность Земли, орбита,
-- вакуум и поверхность Луны. Источники законов указаны владельцами законов;
-- здесь записано только, какие условия среды позволяют им проявиться.
-- Численные пороги процессов не выдумываются: сцена задаёт только массу тела.

DELETE FROM rita_law_exec WHERE source = 'world:dynamics/dk2env/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2env/30';
DELETE FROM rita_process_role WHERE process IN ('proc:environmental_constraint');
DELETE FROM rita_process_rule WHERE process IN ('proc:environmental_constraint');
DELETE FROM rita_process_trigger WHERE process IN ('proc:environmental_constraint');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2env/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2env/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2env/30';

-- Механика: отсутствие атмосферы убирает аэродинамическое сопротивление,
-- но не отменяет гравитацию на орбите, где тело находится в свободном падении.
REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:newton2', 'exec:earth_surface', 1, 'механика тела действует при заданных силе, массе и ускорении', 'world:dynamics/dk2env/30'),
  ('law:newton2', 'exec:moon_surface', 1, 'механика тела действует при лунной гравитации', 'world:dynamics/dk2env/30'),
  ('law:newton2', 'exec:orbit', 1, 'закон действует в свободном падении орбитального тела', 'world:dynamics/dk2env/30'),
  ('law:gravity', 'exec:orbit', 1, 'гравитация действует, но опора не создаёт веса: корабль и тело падают вместе', 'world:dynamics/dk2env/30'),
  ('law:gravity', 'exec:open_space_vacuum', 0, 'без указанного притягивающего тела сила тяжести в модели не определена', 'world:dynamics/dk2env/30'),
  ('law:pressure', 'exec:earth_surface', 1, 'давление определяется силой и площадью контакта', 'world:dynamics/dk2env/30'),
  ('law:pressure', 'exec:moon_surface', 1, 'контактное давление действует без атмосферы', 'world:dynamics/dk2env/30'),
  ('law:density', 'exec:earth_surface', 1, 'плотность тела определяется массой и объёмом', 'world:dynamics/dk2env/30'),
  ('law:density', 'exec:moon_surface', 1, 'плотность тела не зависит от наличия атмосферы', 'world:dynamics/dk2env/30'),
  ('law:speed', 'exec:earth_surface', 1, 'скорость определяется путём и временем', 'world:dynamics/dk2env/30'),
  ('law:speed', 'exec:moon_surface', 1, 'скорость определяется путём и временем', 'world:dynamics/dk2env/30'),
  ('law:momentum', 'exec:earth_surface', 1, 'импульс тела определяется массой и скоростью', 'world:dynamics/dk2env/30'),
  ('law:momentum', 'exec:moon_surface', 1, 'импульс тела определяется массой и скоростью', 'world:dynamics/dk2env/30'),
  ('law:kinetic', 'exec:earth_surface', 1, 'кинетическая энергия движения сохраняет форму закона', 'world:dynamics/dk2env/30'),
  ('law:kinetic', 'exec:moon_surface', 1, 'кинетическая энергия движения сохраняет форму закона', 'world:dynamics/dk2env/30'),
  ('law:work', 'exec:earth_surface', 1, 'работа силы определяется перемещением', 'world:dynamics/dk2env/30'),
  ('law:work', 'exec:moon_surface', 1, 'работа силы определяется перемещением', 'world:dynamics/dk2env/30'),
  ('law:power', 'exec:earth_surface', 1, 'мощность определяется работой и временем', 'world:dynamics/dk2env/30'),
  ('law:power', 'exec:moon_surface', 1, 'мощность определяется работой и временем', 'world:dynamics/dk2env/30'),
  ('law:hydrostatic', 'exec:earth_surface', 1, 'гидростатика применима к покоящейся материальной среде', 'world:dynamics/dk2env/30'),
  ('law:hydrostatic', 'exec:moon_surface', 0, 'на поверхности Луны нет столба атмосферы или жидкости без отдельной среды', 'world:dynamics/dk2env/30'),
  ('law:air_drag', 'exec:orbit', 0, 'в модели орбиты атмосфера не задана: сопротивление воздуха отсутствует', 'world:dynamics/dk2env/30');

-- Теплота: теплопроводность и излучение не требуют газа, а конвекция
-- требует движущейся жидкости или газа; давление меняет порог кипения.
REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:newton_cooling', 'exec:orbit', 1, 'радиационный теплообмен возможен, но конвекция вакуумом не поддерживается', 'world:dynamics/dk2env/30'),
  ('law:newton_cooling', 'exec:moon_surface', 1, 'теплообмен возможен излучением; атмосфера отсутствует', 'world:dynamics/dk2env/30'),
  ('law:latent_vaporization', 'exec:earth_surface', 1, 'парообразование возможно при наличии вещества и подведённой теплоты', 'world:dynamics/dk2env/30'),
  ('law:latent_vaporization', 'exec:moon_surface', 1, 'фазовый переход возможен, но температура порога зависит от давления', 'world:dynamics/dk2env/30'),
  ('law:boiling_pressure', 'exec:earth_surface', 1, 'порог кипения задаётся давлением среды', 'world:dynamics/dk2env/30'),
  ('law:boiling_pressure', 'exec:moon_surface', 1, 'низкое давление меняет порог кипения', 'world:dynamics/dk2env/30');

-- Химия: реакция горения требует горючего и окислителя. В вакууме и на
-- Луне без доставленного окислителя горение не поддерживается.
REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:combustion', 'exec:earth_surface', 1, 'в воздухе есть окислитель, поэтому условие горения может выполняться', 'world:dynamics/dk2env/30'),
  ('law:combustion', 'exec:moon_surface', 0, 'нет атмосферы и заданного окислителя: горение не поддерживается', 'world:dynamics/dk2env/30'),
  ('law:combustion', 'exec:orbit', 0, 'в вакууме нет окружающего окислителя; отдельная подача окислителя не рассматривается', 'world:dynamics/dk2env/30'),
  ('law:combustion', 'exec:open_space_vacuum', 0, 'в вакууме нет окружающего окислителя', 'world:dynamics/dk2env/30'),
  ('law:metal_corrosion', 'exec:earth_surface', 1, 'вода и кислород среды могут поддерживать коррозию', 'world:dynamics/dk2env/30'),
  ('law:metal_corrosion', 'exec:moon_surface', 0, 'нет обычного одновременного доступа воды и кислорода среды', 'world:dynamics/dk2env/30'),
  ('law:dissolution', 'exec:earth_surface', 1, 'растворение возможно при наличии растворителя', 'world:dynamics/dk2env/30'),
  ('law:dissolution', 'exec:moon_surface', 0, 'среда сама не предоставляет жидкого растворителя', 'world:dynamics/dk2env/30'),
  ('law:neutralization', 'exec:earth_surface', 1, 'реакция возможна в растворе при наличии кислоты и основания', 'world:dynamics/dk2env/30'),
  ('law:neutralization', 'exec:moon_surface', 0, 'без доставленного раствора реакция среды не поддерживается', 'world:dynamics/dk2env/30'),
  ('law:fermentation', 'exec:earth_surface', 1, 'брожение возможно при наличии живых дрожжей, сахара и подходящей среды', 'world:dynamics/dk2env/30'),
  ('law:fermentation', 'exec:moon_surface', 0, 'внешняя среда без защиты не поддерживает условия брожения', 'world:dynamics/dk2env/30'),
  ('law:rotting', 'exec:earth_surface', 1, 'разложение возможно при наличии органики и микроорганизмов', 'world:dynamics/dk2env/30'),
  ('law:rotting', 'exec:moon_surface', 0, 'внешняя безжизненная среда не обеспечивает условия гниения', 'world:dynamics/dk2env/30');

-- Жизнь: законы популяций требуют живых организмов и среды обитания;
-- сохранение энергии остаётся общим законом при наличии процесса обмена.
REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:energy_conservation', 'exec:earth_surface', 1, 'энергия сохраняется при физических, химических и жизненных превращениях', 'world:dynamics/dk2env/30'),
  ('law:energy_conservation', 'exec:moon_surface', 1, 'энергия сохраняется и на Луне при заданных участниках процесса', 'world:dynamics/dk2env/30'),
  ('law:malthus_growth', 'exec:earth_surface', 1, 'экспоненциальная модель применима к популяции при отсутствии ограничений', 'world:dynamics/dk2env/30'),
  ('law:malthus_growth', 'exec:moon_surface', 0, 'без живой популяции и среды обитания модель роста не запускается', 'world:dynamics/dk2env/30'),
  ('law:verhulst_logistic', 'exec:earth_surface', 1, 'логистическая модель применима при наличии популяции и ёмкости среды', 'world:dynamics/dk2env/30'),
  ('law:verhulst_logistic', 'exec:moon_surface', 0, 'без живой популяции и ёмкости среды модель не запускается', 'world:dynamics/dk2env/30'),
  ('law:lotka_volterra', 'exec:earth_surface', 1, 'модель применима при наличии взаимодействующих популяций', 'world:dynamics/dk2env/30'),
  ('law:lotka_volterra', 'exec:moon_surface', 0, 'без взаимодействующих популяций модель не запускается', 'world:dynamics/dk2env/30');

-- Собственный процесс этого файла: среда проверяет два условия, от которых
-- зависят вес и перенос в материальной среде. Состояние вакуума не означает,
-- что все законы исчезают: механика и излучение остаются применимыми.
REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:environmental_constraint', 'ограничение среды', 'motion', 'среда исполнения определяет силу тяжести и наличие материального переносчика; поэтому один и тот же закон даёт разные явления на Земле, Луне и в вакууме', 'world:dynamics/dk2env/30');
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:environmental_constraint', 'object', 'obj:thing', 'тело'),
  ('proc:environmental_constraint', 'medium', 'obj:substance', 'материальная среда');
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:environmental_constraint', 1, 'object.F_weight', 'object.m * exec.g', 'Н', 'сила тяжести F = m*g; источник: law:gravity, world/94-quantities-time.sql'),
  ('proc:environmental_constraint', 2, 'object.rho_medium', 'exec.rho', 'кг/м^3', 'плотность переносчика берётся из среды; источник: параметры rita_exec_param, world/dynamics/dyn1'),
  ('proc:environmental_constraint', 3, 'object.medium_support', 'object.rho_medium', 'кг/м^3', 'наличие плотности показывает, может ли среда поддерживать перенос веществ, конвекцию и звук; численный порог не выдумывается');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:environmental_constraint', 1, 'object.F_weight <= 0', 'object', 'невесомость', '', 1, 'опорный вес отсутствует: сила тяжести {object.F_weight} Н; орбитальное тело находится в свободном падении'),
  ('proc:environmental_constraint', 2, 'object.rho_medium <= 0', 'medium', 'вакуум', '', 1, 'материальной среды нет: плотность {object.rho_medium} кг/м^3; конвекция и звук не распространяются');
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:environmental_constraint', 'is_a', 'proc:a_change', 'условия среды меняют проявление закона', 'world:dynamics/dk2env/30'),
  ('proc:environmental_constraint', 'is_a', 'proc:a_threshold', 'нулевые g или плотность переключают состояние среды', 'world:dynamics/dk2env/30'),
  ('proc:environmental_constraint', 'concept', 'obj:gravity', 'сила тяжести — измеримый результат среды', 'world:dynamics/dk2env/30'),
  ('proc:environmental_constraint', 'law', 'law:gravity', 'F = m*g', 'world:dynamics/dk2env/30'),
  ('proc:environmental_constraint', 'prevents', 'proc:convection', 'в вакууме нет движущейся жидкости или газа для конвекции', 'world:dynamics/dk2env/30'),
  ('proc:environmental_constraint', 'prevents', 'proc:combustion', 'в вакууме или на Луне без окислителя горение не поддерживается', 'world:dynamics/dk2env/30'),
  ('proc:environmental_constraint', 'enables', 'proc:photosynthesis', 'жизненный процесс возможен только при поставленных веществах и источнике энергии', 'world:dynamics/dk2env/30');
REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:environmental_constraint', 'proc:a_threshold', 'object.q', 'object.F_weight', 'world:dynamics/dk2env/30'),
  ('proc:environmental_constraint', 'proc:a_threshold', 'object.q_limit', 'object.medium_support', 'world:dynamics/dk2env/30');
REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:thing', 'в обычной среде', 'невесомость', 'proc:environmental_constraint', 'сила тяжести модели равна нулю при свободном падении', 'self.m * exec.g <= 0', 1, 'world:dynamics/dk2env/30');

-- Сцены для обязательной сверки:
-- php Rita/tools/dynamics.php --process=proc:environmental_constraint --env=exec:earth_surface --roles=object:obj:thing,medium:obj:substance --set=object.m:1
-- php Rita/tools/dynamics.php --process=proc:environmental_constraint --env=exec:moon_surface --roles=object:obj:thing,medium:obj:substance --set=object.m:1
