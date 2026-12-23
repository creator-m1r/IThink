-- Астрономия: связи и события космоса — рождение звёздных скоплений, сжатие ядра массивной звезды тяготением и
-- чёрная дыра, сверхновая, пульсар и его пучки, тяготение чёрной дыры, солнечный ветер, северное сияние и космическая
-- погода, потеря кометой пыли и метеорный поток. Метка строк — world:astronomy/180.
-- Новых понятий в этой задаче нет: космос, космическое пространство, вакуум, звёздное скопление, пульсар, северное
-- сияние, невидимое излучение заведены в world:astronomy/160; галактика и метеорный поток — в картине мира и
-- world:astronomy/20; туманность и чёрная дыра — в world:physics/50. Квазар намеренно не создаётся: в эталонном
-- диалоге Rita/tests/rita-brain.test.mjs это слово служит примером незнакомого слова.
-- Части космоса записаны в world:astronomy/160 и /170; здесь только причины и следствия. Связи has_part к явлениям
-- (метеорный поток, космическая погода) не пишутся: это события и состояния, а не части космоса.
-- Уже записанные связи не повторяются: «Земля проходит через след кометы → метеорный поток» и «комета приближается
-- к Солнцу → хвост» — world:astronomy/30; «туманность сжимается → образуются звёзды», «сверхновая взрывается» и
-- «ядро массивной звезды сжимается → чёрная дыра» (факт) — world:physics/50; «Земля обращается вокруг Солнца →
-- времена года» — Rita/kb/89-brain-world-picture.sql.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Звезда», «Звёздные скопления», «Чёрная дыра», «Сверхновая»,
-- «Пульсар», «Тяготение», «Солнечный ветер», «Полярное сияние», «Космическая погода», «Комета», «Метеорный поток»,
-- «Спутник Земли»; учебник астрономии для средней школы.

DELETE FROM rita_relation WHERE source = 'world:astronomy/180';
DELETE FROM rita_event WHERE source = 'world:astronomy/180';
DELETE FROM rita_causal WHERE source = 'world:astronomy/180';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:star_cluster_forms', 'obj:star_cluster', 'sg', 'образовываться/образоваться', 'из облако:gen_sg', 0, NULL, 'world:astronomy/180'),
  ('ev:gravity_compresses_star', 'obj:gravity', 'sg', 'сжимать/сжать', 'ядро:acc_sg массивный:gen_sg_f звезда:gen_sg', 0, NULL, 'world:astronomy/180'),
  ('ev:black_hole_forms', 'obj:black_hole', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:astronomy/180'),
  ('ev:black_hole_attracts_matter', 'obj:black_hole', 'sg', 'притягивать', 'вещество:acc_sg', 0, NULL, 'world:astronomy/180'),
  ('ev:pulsar_forms', 'obj:pulsar', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:astronomy/180'),
  ('ev:pulsar_rotates', 'obj:pulsar', 'sg', 'вращаться', '', 0, NULL, 'world:astronomy/180'),
  ('ev:pulsar_emits_beams', 'obj:pulsar', 'sg', 'испускать/испустить', 'пучок:acc_pl излучение:gen_sg', 0, NULL, 'world:astronomy/180'),
  ('ev:pulsar_slows_down', 'obj:pulsar', 'sg', 'замедляться/замедлиться', '', 0, NULL, 'world:astronomy/180'),
  ('ev:sun_emits_solar_wind', 'obj:sun', 'sg', 'испускать/испустить', 'солнечный:acc_sg_m ветер:acc_sg', 0, NULL, 'world:astronomy/180'),
  ('ev:solar_wind_reaches_earth', 'obj:solar_wind', 'sg', 'доходить/дойти', 'до атмосфера:gen_sg', 0, NULL, 'world:astronomy/180'),
  ('ev:aurora_appears', 'obj:aurora', 'sg', 'появляться/появиться', '', 0, NULL, 'world:astronomy/180'),
  ('ev:space_weather_changes', 'obj:space_weather', 'sg', 'меняться', '', 0, NULL, 'world:astronomy/180'),
  ('ev:space_weather_harms_satellites', 'obj:space_weather', 'sg', 'нарушать/нарушить', 'работа:acc_sg спутник:gen_pl', 0, NULL, 'world:astronomy/180'),
  ('ev:comet_loses_dust', 'obj:comet', 'sg', 'терять', 'пыль:acc_sg', 0, NULL, 'world:astronomy/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:nebula_contracts', 'ev:star_cluster_forms', 2, 'world:astronomy/180'),
  ('ev:gravity_compresses_star', 'ev:black_hole_forms', 1, 'world:astronomy/180'),
  ('ev:black_hole_forms', 'ev:black_hole_attracts_matter', 1, 'world:astronomy/180'),
  ('ev:supernova_explodes', 'ev:pulsar_forms', 3, 'world:astronomy/180'),
  ('ev:pulsar_forms', 'ev:pulsar_rotates', 1, 'world:astronomy/180'),
  ('ev:pulsar_rotates', 'ev:pulsar_emits_beams', 1, 'world:astronomy/180'),
  ('ev:pulsar_emits_beams', 'ev:pulsar_slows_down', 1, 'world:astronomy/180'),
  ('ev:sun_emits_solar_wind', 'ev:solar_wind_reaches_earth', 1, 'world:astronomy/180'),
  ('ev:solar_wind_reaches_earth', 'ev:aurora_appears', 1, 'world:astronomy/180'),
  ('ev:solar_wind_reaches_earth', 'ev:space_weather_changes', 2, 'world:astronomy/180'),
  ('ev:space_weather_changes', 'ev:space_weather_harms_satellites', 1, 'world:astronomy/180'),
  ('ev:comet_approaches', 'ev:comet_loses_dust', 2, 'world:astronomy/180');
