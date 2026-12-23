-- Астрономия: события и причины космонавтики — работа двигателя и разгон ракеты, выход на орбиту, обращение
-- спутника и корабля, невесомость и плавающие предметы, отсутствие атмосферы и скафандр, поворот станции к Солнцу
-- и ток солнечных панелей, вход в атмосферу и раскалённый корпус, парашют и посадка, сближение и стыковка, выход
-- в открытый космос, посадка и работа марсохода и лунохода, космический мусор, излучение и защита, кислород для
-- дыхания. Метка строк — source = 'world:astronomy/80'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Понятия задачи уже созданы в файлах 20, 60 и 70;
-- здесь только события и причинные связи, без новых понятий.
-- Сведения: Большая российская энциклопедия, статьи «Космонавтика», «Ракета-носитель», «Космические скорости»,
-- «Невесомость», «Скафандр», «Орбитальная станция», «Солнечная батарея», «Стыковка», «Открытый космос»,
-- «Марсоход», «Луноход», «Космический мусор», «Система жизнеобеспечения»; учебник физики и учебник астрономии
-- для средней школы.

DELETE FROM rita_event WHERE source = 'world:astronomy/80';
DELETE FROM rita_causal WHERE source = 'world:astronomy/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:engine_burns', 'obj:rocket_engine', 'sg', 'работать', '', 0, NULL, 'world:astronomy/80'),
  ('ev:rocket_accelerates', 'obj:rocket', 'sg', 'разгоняться/разогнаться', '', 0, NULL, 'world:astronomy/80'),
  ('ev:rocket_gains_cosmic_velocity', 'obj:rocket', 'sg', 'набирать/набрать', 'первый:acc_sg_f космический:acc_sg_f скорость:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:rocket_enters_orbit', 'obj:rocket', 'sg', 'выходить/выйти', 'на орбита:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:satellite_orbits', 'obj:artificial_satellite', 'sg', 'обращаться/обратиться', 'вокруг земля:gen_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:satellite_transmits', 'obj:communication_satellite', 'sg', 'передавать/передать', 'сигнал:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:spaceship_orbits', 'obj:spaceship', 'sg', 'обращаться/обратиться', 'вокруг земля:gen_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:weightlessness_comes', 'obj:weightlessness', 'sg', 'наступать/наступить', '', 1, NULL, 'world:astronomy/80'),
  ('ev:objects_float', 'word:предмет', 'pl', 'плавать', 'в кабина:prep_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:atmosphere_absent', 'word:атмосфера', 'sg', 'отсутствовать', 'в космос:prep_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:spacesuit_needed', 'obj:spacesuit', 'sg', 'требоваться/потребоваться', '', 0, NULL, 'world:astronomy/80'),
  ('ev:station_turns_to_sun', 'obj:orbital_station', 'sg', 'поворачиваться/повернуться', 'к солнце:dat_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:solar_panels_give_current', 'obj:solar_panel', 'pl', 'давать/дать', 'ток:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:station_gets_energy', 'obj:orbital_station', 'sg', 'получать/получить', 'энергия:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:spaceship_enters_atmosphere', 'obj:spaceship', 'sg', 'входить/войти', 'в атмосфера:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:hull_heats', 'word:корпус', 'sg', 'раскаляться/раскалиться', '', 0, NULL, 'world:astronomy/80'),
  ('ev:parachute_opens', 'obj:parachute', 'sg', 'раскрываться/раскрыться', '', 1, NULL, 'world:astronomy/80'),
  ('ev:landing_happens', 'obj:landing', 'sg', 'происходить/произойти', '', 1, NULL, 'world:astronomy/80'),
  ('ev:spaceship_approaches_station', 'obj:spaceship', 'sg', 'приближаться/приблизиться', 'к станция:dat_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:docking_happens', 'obj:docking', 'sg', 'происходить/произойти', '', 1, NULL, 'world:astronomy/80'),
  ('ev:crew_goes_to_station', 'obj:astronaut', 'pl', 'переходить/перейти', 'на станция:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:airlock_opens', 'obj:airlock', 'sg', 'открываться/открыться', '', 1, NULL, 'world:astronomy/80'),
  ('ev:spacewalk_begins', 'obj:spacewalk', 'sg', 'начинаться/начаться', '', 1, NULL, 'world:astronomy/80'),
  ('ev:cosmonaut_works_outside', 'obj:astronaut', 'sg', 'работать', 'в космос:prep_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:rover_lands', 'obj:mars_rover', 'sg', 'садиться/сесть', 'на марс:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:rover_moves', 'obj:mars_rover', 'sg', 'передвигаться', 'по поверхность:dat_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:rover_studies', 'obj:mars_rover', 'sg', 'изучать/изучить', 'марс:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:lunar_rover_lands', 'obj:lunar_rover', 'sg', 'садиться/сесть', 'на луна:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:lunar_rover_moves', 'obj:lunar_rover', 'sg', 'передвигаться', 'по луна:dat_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:debris_flies', 'obj:space_debris', 'sg', 'лететь', 'вокруг земля:gen_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:debris_damages', 'obj:space_debris', 'sg', 'повреждать/повредить', 'аппарат:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:radiation_hits', 'obj:radiation', 'sg', 'достигать', 'космонавт:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:radiation_shielding_needed', 'obj:radiation_shielding', 'sg', 'требоваться/потребоваться', '', 0, NULL, 'world:astronomy/80'),
  ('ev:shielding_protects', 'obj:radiation_shielding', 'sg', 'защищать/защитить', 'космонавт:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:oxygen_generated', 'obj:oxygen_generator', 'sg', 'вырабатывать/выработать', 'кислород:acc_sg', 0, NULL, 'world:astronomy/80'),
  ('ev:crew_breathes', 'obj:astronaut', 'pl', 'дышать', '', 0, NULL, 'world:astronomy/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:engine_burns', 'ev:rocket_accelerates', 1, 'world:astronomy/80'),
  ('ev:rocket_accelerates', 'ev:rocket_gains_cosmic_velocity', 1, 'world:astronomy/80'),
  ('ev:rocket_gains_cosmic_velocity', 'ev:rocket_enters_orbit', 1, 'world:astronomy/80'),
  ('ev:rocket_enters_orbit', 'ev:satellite_orbits', 1, 'world:astronomy/80'),
  ('ev:satellite_orbits', 'ev:satellite_transmits', 1, 'world:astronomy/80'),
  ('ev:rocket_enters_orbit', 'ev:spaceship_orbits', 2, 'world:astronomy/80'),
  ('ev:spaceship_orbits', 'ev:weightlessness_comes', 1, 'world:astronomy/80'),
  ('ev:weightlessness_comes', 'ev:objects_float', 1, 'world:astronomy/80'),
  ('ev:atmosphere_absent', 'ev:spacesuit_needed', 1, 'world:astronomy/80'),
  ('ev:station_turns_to_sun', 'ev:solar_panels_give_current', 1, 'world:astronomy/80'),
  ('ev:solar_panels_give_current', 'ev:station_gets_energy', 1, 'world:astronomy/80'),
  ('ev:spaceship_enters_atmosphere', 'ev:hull_heats', 1, 'world:astronomy/80'),
  ('ev:spaceship_enters_atmosphere', 'ev:parachute_opens', 2, 'world:astronomy/80'),
  ('ev:parachute_opens', 'ev:landing_happens', 1, 'world:astronomy/80'),
  ('ev:spaceship_orbits', 'ev:spaceship_approaches_station', 3, 'world:astronomy/80'),
  ('ev:spaceship_approaches_station', 'ev:docking_happens', 1, 'world:astronomy/80'),
  ('ev:docking_happens', 'ev:crew_goes_to_station', 1, 'world:astronomy/80'),
  ('ev:airlock_opens', 'ev:spacewalk_begins', 1, 'world:astronomy/80'),
  ('ev:spacewalk_begins', 'ev:cosmonaut_works_outside', 1, 'world:astronomy/80'),
  ('ev:rover_lands', 'ev:rover_moves', 1, 'world:astronomy/80'),
  ('ev:rover_lands', 'ev:rover_studies', 2, 'world:astronomy/80'),
  ('ev:lunar_rover_lands', 'ev:lunar_rover_moves', 1, 'world:astronomy/80'),
  ('ev:debris_flies', 'ev:debris_damages', 1, 'world:astronomy/80'),
  ('ev:radiation_hits', 'ev:radiation_shielding_needed', 1, 'world:astronomy/80'),
  ('ev:radiation_shielding_needed', 'ev:shielding_protects', 1, 'world:astronomy/80'),
  ('ev:oxygen_generated', 'ev:crew_breathes', 1, 'world:astronomy/80');
