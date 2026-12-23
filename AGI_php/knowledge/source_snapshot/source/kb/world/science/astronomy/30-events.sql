-- Астрономия: события и причины — суточное вращение Земли и смена дня и ночи, обращение Луны и фазы, солнечное и
-- лунное затмения, приближение кометы и её хвост, падающие звёзды и метеорные потоки, тяготение Солнца и орбиты,
-- рассеяние вещества сверхновой, запуск космических аппаратов, прохождение экзопланеты. Метка строк —
-- source = 'world:astronomy/30'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Солнечная система», «Комета», «Метеор», «Метеорит»,
-- «Солнечное затмение», «Лунное затмение», «Фаза Луны», «Орбита», «Сверхновая», «Экзопланета»; учебник астрономии
-- для средней школы. Связь «Земля обращается вокруг Солнца → времена года» уже записана в
-- Rita/kb/89-brain-world-picture.sql и здесь не дублируется.

DELETE FROM rita_event WHERE source = 'world:astronomy/30';
DELETE FROM rita_causal WHERE source = 'world:astronomy/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:earth_rotates', 'obj:earth', 'sg', 'вращаться', '', 0, NULL, 'world:astronomy/30'),
  ('ev:day_comes', 'obj:day', 'sg', 'наступать/наступить', '', 1, NULL, 'world:astronomy/30'),
  ('ev:moon_orbits', 'obj:moon', 'sg', 'обращаться', 'вокруг земля:gen_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:moon_phases_change', 'obj:moon_phase', 'pl', 'меняться', '', 0, NULL, 'world:astronomy/30'),
  ('ev:moon_covers_sun', 'obj:moon', 'sg', 'заслонять', 'солнце:acc_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:solar_eclipse_comes', 'obj:solar_eclipse', 'sg', 'наступать/наступить', '', 0, NULL, 'world:astronomy/30'),
  ('ev:earth_shadows_moon', 'obj:earth', 'sg', 'заслонять', 'луна:acc_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:lunar_eclipse_comes', 'obj:lunar_eclipse', 'sg', 'наступать/наступить', '', 0, NULL, 'world:astronomy/30'),
  ('ev:comet_approaches', 'obj:comet', 'sg', 'приближаться/приблизиться', 'к солнце:dat_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:comet_gets_tail', 'obj:comet', 'sg', 'приобретать', 'хвост:acc_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:meteoroid_enters', 'word:метеороид', 'sg', 'входить/войти', 'в атмосфера:acc_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:meteor_burns', 'obj:meteor', 'sg', 'сгорать', '', 0, NULL, 'world:astronomy/30'),
  ('ev:meteorite_falls', 'obj:meteorite', 'sg', 'падать', 'на земля:acc_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:crater_appears', 'word:кратер', 'sg', 'появляться/появиться', '', 1, NULL, 'world:astronomy/30'),
  ('ev:earth_passes_comet_dust', 'obj:earth', 'sg', 'проходить/пройти', 'через след комета:gen_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:meteor_shower_comes', 'obj:meteor_shower', 'sg', 'возникать/возникнуть', '', 1, NULL, 'world:astronomy/30'),
  ('ev:sun_attracts', 'obj:sun', 'sg', 'притягивать', 'планета:acc_pl и комета:acc_pl', 0, NULL, 'world:astronomy/30'),
  ('ev:planets_revolve', 'obj:planet', 'pl', 'обращаться', 'вокруг солнце:gen_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:asteroid_orbits', 'obj:asteroid', 'pl', 'обращаться', 'вокруг солнце:gen_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:elements_scatter', 'obj:atom', 'pl', 'рассеиваться', 'в пространство:prep_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:spacecraft_launches', 'obj:spacecraft', 'sg', 'запускаться', 'на орбита:acc_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:spacecraft_orbits', 'obj:spacecraft', 'sg', 'обращаться', 'вокруг земля:gen_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:exoplanet_transits', 'obj:exoplanet', 'sg', 'проходить/пройти', 'перед звезда:ins_sg', 0, NULL, 'world:astronomy/30'),
  ('ev:transit_dims_star', 'obj:star', 'sg', 'тускнеть', '', 0, NULL, 'world:astronomy/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:earth_rotates', 'ev:sun_rises', 1, 'world:astronomy/30'),
  ('ev:earth_rotates', 'ev:sun_sets', 2, 'world:astronomy/30'),
  ('ev:earth_rotates', 'ev:day_comes', 3, 'world:astronomy/30'),
  ('ev:moon_orbits', 'ev:moon_phases_change', 1, 'world:astronomy/30'),
  ('ev:moon_covers_sun', 'ev:solar_eclipse_comes', 1, 'world:astronomy/30'),
  ('ev:earth_shadows_moon', 'ev:lunar_eclipse_comes', 1, 'world:astronomy/30'),
  ('ev:comet_approaches', 'ev:comet_gets_tail', 1, 'world:astronomy/30'),
  ('ev:meteoroid_enters', 'ev:meteor_burns', 1, 'world:astronomy/30'),
  ('ev:meteorite_falls', 'ev:crater_appears', 1, 'world:astronomy/30'),
  ('ev:earth_passes_comet_dust', 'ev:meteor_shower_comes', 1, 'world:astronomy/30'),
  ('ev:sun_attracts', 'ev:planets_revolve', 1, 'world:astronomy/30'),
  ('ev:sun_attracts', 'ev:asteroid_orbits', 2, 'world:astronomy/30'),
  ('ev:sun_attracts', 'ev:comet_approaches', 3, 'world:astronomy/30'),
  ('ev:supernova_explodes', 'ev:elements_scatter', 1, 'world:astronomy/30'),
  ('ev:spacecraft_launches', 'ev:spacecraft_orbits', 1, 'world:astronomy/30'),
  ('ev:exoplanet_transits', 'ev:transit_dims_star', 1, 'world:astronomy/30');
