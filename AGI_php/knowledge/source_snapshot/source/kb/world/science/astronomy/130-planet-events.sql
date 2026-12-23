-- Астрономия: события планет и малых тел Солнечной системы и их причины, задача 3 — проверка и события. Новых
-- понятий нет: все понятия дорожки уже созданы в файлах 10, 20, 110 и 120, здесь — только события и причинные
-- связи. Цепочки причин: Солнце нагревает Венеру, а плотная атмосфера удерживает тепло → Венера раскаляется;
-- гравитация Юпитера возмущает движение астероидов → астероиды сталкиваются; Юпитер притягивает Ио → Ио
-- разогревается → Ио выбрасывает серу; вращение Юпитера поддерживает вихрь → Большое красное пятно сохраняется;
-- Сатурн притягивает частицы → частицы обращаются вокруг Сатурна; Сатурн притягивает Энцелад → Энцелад
-- разогревается → гейзеры бьют; Солнце нагревает Меркурий → Меркурий раскаляется; Солнце нагревает Марс → на Марсе
-- бушуют пылевые бури; внутреннее тепло Нептуна → на Нептуне дуют сильные ветры; Солнце притягивает комету Галлея
-- → она возвращается к Солнцу; Плутон притягивает Харона → Харон обращается вокруг Плутона; Юпитер притягивает
-- Ганимеда → Ганимед обращается вокруг Юпитера. Метка строк — source = 'world:astronomy/130'.
-- Уже записанные связи не повторяются: «Земля обращается вокруг Солнца → времена года» —
-- Rita/kb/89-brain-world-picture.sql (наклон оси разобран в Rita/kb/88-brain-causes.sql), «комета приближается к
-- Солнцу → хвост» и «Солнце притягивает планеты, астероиды и кометы» — Rita/kb/world/science/astronomy/30-events.sql.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Венера», «Меркурий», «Марс», «Юпитер», «Большое красное
-- пятно», «Ио», «Сатурн», «Кольца Сатурна», «Энцелад (спутник Сатурна)», «Пояс астероидов», «Нептун», «Комета
-- Галлея», «Харон (спутник Плутона)», «Ганимед (спутник Юпитера)»; учебник астрономии для средней школы.

DELETE FROM rita_event WHERE source = 'world:astronomy/130';
DELETE FROM rita_causal WHERE source = 'world:astronomy/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:sun_heats_venus', 'obj:sun', 'sg', 'нагревать/нагреть', 'венера:acc_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:venus_has_dense_atmosphere', 'obj:venus', 'sg', 'иметь', 'плотный:acc_sg_f атмосфера:acc_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:venus_traps_heat', 'word:атмосфера', 'sg', 'удерживать', 'тепло', 0, NULL, 'world:astronomy/130'),
  ('ev:venus_heats', 'obj:venus', 'sg', 'раскаляться/раскалиться', '', 0, 'горячий', 'world:astronomy/130'),
  ('ev:jupiter_disturbs_asteroids', 'obj:jupiter', 'sg', 'возмущать', 'движение:acc_sg астероид:gen_pl', 0, NULL, 'world:astronomy/130'),
  ('ev:asteroids_collide', 'obj:asteroid', 'pl', 'сталкиваться/столкнуться', 'друг с другом', 0, NULL, 'world:astronomy/130'),
  ('ev:jupiter_attracts_io', 'obj:jupiter', 'sg', 'притягивать', 'ио:acc_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:io_heats', 'obj:io', 'sg', 'разогреваться/разогреться', '', 0, 'горячий', 'world:astronomy/130'),
  ('ev:io_ejects_sulfur', 'obj:io', 'sg', 'выбрасывать/выбросить', 'сера:acc_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:jupiter_rotates', 'obj:jupiter', 'sg', 'вращаться', '', 0, NULL, 'world:astronomy/130'),
  ('ev:great_red_spot_persists', 'obj:great_red_spot', 'sg', 'сохраняться/сохраниться', '', 0, NULL, 'world:astronomy/130'),
  ('ev:saturn_attracts_particles', 'obj:saturn', 'sg', 'притягивать', 'частица:acc_pl', 0, NULL, 'world:astronomy/130'),
  ('ev:ring_particles_orbit', 'word:частица', 'pl', 'обращаться/обратиться', 'вокруг сатурн:gen_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:saturn_attracts_enceladus', 'obj:saturn', 'sg', 'притягивать', 'энцелад:acc_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:enceladus_heats', 'obj:enceladus', 'sg', 'разогреваться/разогреться', '', 0, 'горячий', 'world:astronomy/130'),
  ('ev:enceladus_geysers_erupt', 'obj:geyser', 'sg', 'бить', 'на энцелад:prep_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:sun_heats_mercury', 'obj:sun', 'sg', 'нагревать/нагреть', 'меркурий:acc_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:mercury_heats', 'obj:planet_mercury', 'sg', 'раскаляться/раскалиться', '', 0, 'горячий', 'world:astronomy/130'),
  ('ev:sun_heats_mars', 'obj:sun', 'sg', 'нагревать/нагреть', 'марс:acc_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:mars_dust_storms', 'word:буря', 'pl', 'бушевать', 'на марс:prep_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:neptune_emits_heat', 'obj:neptune', 'sg', 'излучать', 'тепло', 0, NULL, 'world:astronomy/130'),
  ('ev:neptune_winds_blow', 'word:ветер', 'pl', 'дуть', 'на нептун:prep_sg', 0, 'сильный', 'world:astronomy/130'),
  ('ev:sun_attracts_halley', 'obj:sun', 'sg', 'притягивать', 'комета:acc_sg галлей:gen_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:halley_returns', 'obj:halley_comet', 'sg', 'возвращаться/вернуться', 'к солнце:dat_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:pluto_attracts_charon', 'obj:pluto', 'sg', 'притягивать', 'харон:acc_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:charon_orbits', 'obj:charon', 'sg', 'обращаться/обратиться', 'вокруг плутон:gen_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:jupiter_attracts_ganymede', 'obj:jupiter', 'sg', 'притягивать', 'ганимед:acc_sg', 0, NULL, 'world:astronomy/130'),
  ('ev:ganymede_orbits', 'obj:ganymede', 'sg', 'обращаться/обратиться', 'вокруг юпитер:gen_sg', 0, NULL, 'world:astronomy/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:sun_heats_venus', 'ev:venus_traps_heat', 1, 'world:astronomy/130'),
  ('ev:venus_has_dense_atmosphere', 'ev:venus_traps_heat', 2, 'world:astronomy/130'),
  ('ev:venus_traps_heat', 'ev:venus_heats', 1, 'world:astronomy/130'),
  ('ev:jupiter_disturbs_asteroids', 'ev:asteroids_collide', 1, 'world:astronomy/130'),
  ('ev:jupiter_attracts_io', 'ev:io_heats', 1, 'world:astronomy/130'),
  ('ev:io_heats', 'ev:io_ejects_sulfur', 1, 'world:astronomy/130'),
  ('ev:jupiter_rotates', 'ev:great_red_spot_persists', 1, 'world:astronomy/130'),
  ('ev:saturn_attracts_particles', 'ev:ring_particles_orbit', 1, 'world:astronomy/130'),
  ('ev:saturn_attracts_enceladus', 'ev:enceladus_heats', 1, 'world:astronomy/130'),
  ('ev:enceladus_heats', 'ev:enceladus_geysers_erupt', 1, 'world:astronomy/130'),
  ('ev:sun_heats_mercury', 'ev:mercury_heats', 1, 'world:astronomy/130'),
  ('ev:sun_heats_mars', 'ev:mars_dust_storms', 1, 'world:astronomy/130'),
  ('ev:neptune_emits_heat', 'ev:neptune_winds_blow', 1, 'world:astronomy/130'),
  ('ev:sun_attracts_halley', 'ev:halley_returns', 1, 'world:astronomy/130'),
  ('ev:pluto_attracts_charon', 'ev:charon_orbits', 1, 'world:astronomy/130'),
  ('ev:jupiter_attracts_ganymede', 'ev:ganymede_orbits', 1, 'world:astronomy/130');
