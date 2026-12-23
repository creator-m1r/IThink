-- Астрономия: космонавтика — связи понятий и продолжение истории области. Шаги истории идут после последнего
-- записанного шага (n = 15, 2021 год) и не убывают по времени: работы на Международной космической станции,
-- лунные и межпланетные миссии, многоразовые носители, частные полёты. Связи уточняют место космонавтики и её
-- устройств в картине мира. Метка строк — world:astronomy/90.
-- История области в файле 40 уже доходит до 2021 года, поэтому ранние вехи космонавтики (Циолковский, Белка и
-- Стрелка, Терешкова, «Луна-9», «Салют-1», «Мир») записаны фактами к своим понятиям, а не шагами истории: порядок
-- лет в rita_history не должен убывать. Сведения о ранних вехах откроются, когда история будет перенумерована.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Понятия ветви созданы в файлах 20, 60 и 70;
-- здесь новых понятий нет, только связи, факты и шаги истории.
-- Сведения: Большая российская энциклопедия, статья «Космонавтика»; NASA, Artemis I, DART, OSIRIS-REx и Europa
-- Clipper mission overview; ISRO, Chandrayaan-3; CNSA, Chang'e-6; Роскосмос, «Луна-25»; SpaceX, Polaris Dawn и
-- Starship flight tests; Firefly Aerospace, Blue Ghost Mission 1; Intuitive Machines, IM-2; Blue Origin, New Glenn.

DELETE FROM rita_relation WHERE source = 'world:astronomy/90';
DELETE FROM rita_essence WHERE source LIKE 'world:astronomy/90%';
DELETE FROM rita_history WHERE source = 'world:astronomy/90';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cosmonautics', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:launch_vehicle', 'part_of', 'obj:cosmonautics', NULL, 6, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:launch_vehicle', 'can', 'act:fly', NULL, 7, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:cosmodrome', 'part_of', 'obj:cosmonautics', NULL, 4, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:baikonur', 'used_for', 'act:fly', NULL, 3, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:spaceship', 'part_of', 'obj:cosmonautics', NULL, 7, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:spaceship', 'can', 'act:fly', NULL, 8, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:orbital_station', 'part_of', 'obj:cosmonautics', NULL, 5, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:orbital_station', 'has_part', 'obj:docking_port', NULL, 9, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:artificial_satellite', 'part_of', 'obj:cosmonautics', NULL, 4, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:artificial_satellite', 'used_for', 'act:see', NULL, 4, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:astronaut', 'used_for', 'act:work', NULL, 3, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:weightlessness', 'part_of', 'obj:spaceflight', NULL, 3, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:docking', 'has_part', 'obj:docking_port', 1, 4, 'kb', 'world:astronomy/90', 'kb'),
  ('obj:lunar_rover', 'can', 'act:move', NULL, 5, 'kb', 'world:astronomy/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cosmonautics', 2, 'fact', 'fact', '', 'В 1903 году Константин Циолковский обосновал возможность космического полёта с помощью ракеты.', 'world:astronomy/90 — Большая российская энциклопедия, статья «Циолковский, Константин Эдуардович»'),
  ('obj:artificial_satellite', 3, 'fact', 'fact', '', 'В 1960 году собаки Белка и Стрелка совершили полёт на корабле «Спутник-5» и вернулись на Землю живыми.', 'world:astronomy/90 — Большая российская энциклопедия, статья «Белка и Стрелка»'),
  ('obj:astronaut', 3, 'fact', 'fact', '', 'В 1963 году Валентина Терешкова стала первой женщиной, совершившей полёт в космос.', 'world:astronomy/90 — Большая российская энциклопедия, статья «Терешкова, Валентина Владимировна»'),
  ('obj:spacecraft', 3, 'fact', 'fact', '', 'В 1966 году советская станция «Луна-9» совершила первую мягкую посадку на Луну и передала снимки её поверхности.', 'world:astronomy/90 — Большая российская энциклопедия, статья «Луна-9»'),
  ('obj:orbital_station', 3, 'fact', 'fact', '', 'В 1971 году на околоземную орбиту вывели первую станцию «Салют-1».', 'world:astronomy/90 — Большая российская энциклопедия, статья «Салют»'),
  ('obj:orbital_station', 4, 'fact', 'fact', '', 'В 1986 году начала работу орбитальная станция «Мир», где экипажи работали до 2000 года.', 'world:astronomy/90 — Большая российская энциклопедия, статья «Мир (орбитальная станция)»');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.astronomy', 16, 2021, '29 июля 2021 года', '29 июля 2021 года модуль «Наука» пристыковался к Международной космической станции и стал её новым научным отсеком.', 'obj:iss', 'world:astronomy/90 — Роскосмос, сообщение о стыковке модуля «Наука»'),
  ('dom:science.astronomy', 17, 2022, '26 сентября 2022 года', '26 сентября 2022 года аппарат DART столкнулся с астероидом Диморф; это был первый опыт изменения орбиты астероида ударом.', 'obj:spacecraft', 'world:astronomy/90 — NASA, DART mission overview'),
  ('dom:science.astronomy', 18, 2022, '16 ноября 2022 года', '16 ноября 2022 года стартовала беспилотная миссия «Артемида-1»: корабль «Орион» облетел Луну и вернулся на Землю.', 'obj:spaceship', 'world:astronomy/90 — NASA, Artemis I mission overview'),
  ('dom:science.astronomy', 19, 2023, '19 августа 2023 года', '19 августа 2023 года российская станция «Луна-25» разбилась при попытке посадки на Луну.', 'obj:spacecraft', 'world:astronomy/90 — Роскосмос, сообщение о станции «Луна-25»'),
  ('dom:science.astronomy', 20, 2023, '23 августа 2023 года', '23 августа 2023 года индийская станция «Чандраян-3» совершила мягкую посадку в районе южного полюса Луны.', 'obj:lunar_rover', 'world:astronomy/90 — ISRO, Chandrayaan-3 mission overview'),
  ('dom:science.astronomy', 21, 2023, '24 сентября 2023 года', '24 сентября 2023 года аппарат OSIRIS-REx доставил на Землю образцы грунта астероида Бенну.', 'obj:spacecraft', 'world:astronomy/90 — NASA, OSIRIS-REx mission overview'),
  ('dom:science.astronomy', 22, 2024, '25 июня 2024 года', '25 июня 2024 года китайская станция «Чанъэ-6» доставила на Землю образцы грунта с обратной стороны Луны.', 'obj:spacecraft', 'world:astronomy/90 — CNSA, Chang''e-6 mission overview'),
  ('dom:science.astronomy', 23, 2024, '12 сентября 2024 года', '12 сентября 2024 года участники частной миссии Polaris Dawn совершили первый коммерческий выход в открытый космос.', 'obj:spacewalk', 'world:astronomy/90 — SpaceX, Polaris Dawn mission overview'),
  ('dom:science.astronomy', 24, 2024, '13 октября 2024 года', '13 октября 2024 года при испытании ракеты Starship впервые удалось поймать ускоритель Super Heavy манипулятором пусковой башни.', 'obj:launch_vehicle', 'world:astronomy/90 — SpaceX, Starship flight test overview'),
  ('dom:science.astronomy', 25, 2024, '14 октября 2024 года', '14 октября 2024 года к Юпитеру запустили аппарат Europa Clipper для изучения спутника Европы.', 'obj:spacecraft', 'world:astronomy/90 — NASA, Europa Clipper mission overview'),
  ('dom:science.astronomy', 26, 2025, '16 января 2025 года', '16 января 2025 года ракета New Glenn компании Blue Origin впервые вышла на орбиту.', 'obj:launch_vehicle', 'world:astronomy/90 — Blue Origin, New Glenn first flight'),
  ('dom:science.astronomy', 27, 2025, '2 марта 2025 года', '2 марта 2025 года аппарат Blue Ghost Mission 1 частной компании Firefly совершил мягкую посадку на Луну.', 'obj:spacecraft', 'world:astronomy/90 — Firefly Aerospace, Blue Ghost Mission 1'),
  ('dom:science.astronomy', 28, 2025, '6 марта 2025 года', '6 марта 2025 года аппарат Athena компании Intuitive Machines совершил посадку в районе южного полюса Луны.', 'obj:spacecraft', 'world:astronomy/90 — Intuitive Machines, IM-2 mission overview');
