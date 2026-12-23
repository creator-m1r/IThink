-- Астрономия: космос как область — космос и космическое пространство, вакуум, звёздные скопления и пульсары,
-- метеороиды, космическая пыль и межзвёздная среда, солнечный ветер, невидимое излучение, полярное сияние и
-- космическая погода. Суть, связи и факты. Метка строк — world:astronomy/160.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Понятия, уже созданные в других ветвях (туманность,
-- чёрная дыра — физика; галактика, метеорный поток, космический мусор — астрономия), здесь только становятся
-- членами области и не повторяются.
-- Сведения: Большая российская энциклопедия, статьи «Космос», «Космическое пространство», «Вакуум»,
-- «Звёздные скопления», «Пульсар», «Метеороид», «Космическая пыль», «Межзвёздная среда», «Солнечный ветер»,
-- «Полярное сияние», «Космическая погода»; учебник астрономии и учебник физики для средней школы.

DELETE FROM rita_concept WHERE source = 'world:astronomy/160';
DELETE FROM rita_relation WHERE source = 'world:astronomy/160';
DELETE FROM rita_essence WHERE source = 'world:astronomy/160';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:cosmos', 'object', 'космос', '', '', 'm', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:cosmic_space', 'object', 'пространство', 'космический', '', 'n', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:vacuum', 'object', 'вакуум', '', '', 'm', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:star_cluster', 'object', 'скопление', 'звёздный', '', 'n', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:pulsar', 'object', 'пульсар', '', '', 'm', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:meteoroid', 'object', 'метеороид', '', '', 'm', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:space_weather', 'object', 'погода', 'космический', '', 'f', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:aurora', 'object', 'сияние', 'северный', '', 'n', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:cosmic_dust', 'object', 'пыль', 'космический', '', 'f', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:interstellar_medium', 'object', 'среда', 'межзвёздный', '', 'f', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:solar_wind', 'object', 'ветер', 'солнечный', '', 'm', 'kb', 'world:astronomy/160', 'kb', NULL),
  ('obj:invisible_radiation', 'object', 'излучение', 'невидимый', '', 'n', 'kb', 'world:astronomy/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cosmos', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:cosmic_space', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:celestial_body', NULL, 3, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:radiation', NULL, 4, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:galaxy', NULL, 5, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:cosmic_space', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:cosmic_space', 'part_of', 'obj:cosmos', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:vacuum', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:vacuum', 'part_of', 'obj:cosmos', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:star_cluster', 'is_a', 'obj:celestial_body', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:star_cluster', 'part_of', 'obj:galaxy', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:star_cluster', 'has_part', 'obj:star', NULL, 3, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:pulsar', 'is_a', 'obj:star', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:pulsar', 'part_of', 'obj:galaxy', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:meteoroid', 'is_a', 'obj:celestial_body', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:meteoroid', 'part_of', 'obj:cosmos', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:space_weather', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:space_weather', 'part_of', 'obj:cosmos', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:aurora', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:aurora', 'part_of', 'obj:earth', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:cosmic_dust', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:cosmic_dust', 'part_of', 'obj:interstellar_medium', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:interstellar_medium', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:interstellar_medium', 'part_of', 'obj:galaxy', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:interstellar_medium', 'has_part', 'obj:cosmic_dust', NULL, 3, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:solar_wind', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:solar_wind', 'part_of', 'obj:cosmos', NULL, 2, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:solar_wind', 'has_part', 'obj:particle', NULL, 3, 'kb', 'world:astronomy/160', 'kb'),
  ('obj:invisible_radiation', 'is_a', 'obj:radiation', NULL, 1, 'kb', 'world:astronomy/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cosmos', 1, 'essential', 'is_a', 'obj:space', 'космос — всё, что находится за пределами атмосферы Земли: космическое пространство, небесные тела и излучение', 'world:astronomy/160 — Большая российская энциклопедия, статья «Космос»'),
  ('obj:cosmos', 2, 'fact', 'fact', '', 'Условная граница между атмосферой Земли и космосом проходит на высоте около ста километров.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Космос»'),
  ('obj:cosmic_space', 1, 'essential', 'is_a', 'obj:space', 'космическое пространство — пространство за пределами атмосферы небесных тел, в котором движутся планеты, звёзды и другие тела', 'world:astronomy/160 — Большая российская энциклопедия, статья «Космическое пространство»'),
  ('obj:cosmic_space', 2, 'fact', 'fact', '', 'Космическое пространство не пусто: в нём есть разреженный газ, пыль, излучение и магнитные поля.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Космическое пространство»'),
  ('obj:vacuum', 1, 'essential', 'is_a', 'obj:space', 'вакуум — пространство, в котором давление газа значительно ниже атмосферного; в космосе вещество сильно разрежено', 'world:astronomy/160 — Большая российская энциклопедия, статья «Вакуум»'),
  ('obj:vacuum', 2, 'fact', 'fact', '', 'Идеального вакуума, в котором нет ни одной частицы, в природе не существует.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Вакуум»'),
  ('obj:star_cluster', 1, 'essential', 'is_a', 'obj:celestial_body', 'звёздное скопление — группа звёзд, связанных силой тяготения и имеющих общее происхождение', 'world:astronomy/160 — Большая российская энциклопедия, статья «Звёздные скопления»'),
  ('obj:star_cluster', 2, 'fact', 'fact', '', 'Звёздные скопления бывают рассеянными и шаровыми.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Звёздные скопления»'),
  ('obj:pulsar', 1, 'essential', 'is_a', 'obj:star', 'пульсар — быстро вращающаяся нейтронная звезда, которая испускает узкие пучки радиоизлучения и кажется пульсирующим источником', 'world:astronomy/160 — Большая российская энциклопедия, статья «Пульсар»'),
  ('obj:pulsar', 2, 'fact', 'fact', '', 'Первый пульсар обнаружили в 1967 году по регулярным радиоимпульсам.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Пульсар»'),
  ('obj:meteoroid', 1, 'essential', 'is_a', 'obj:celestial_body', 'метеороид — небольшое каменное или ледяное тело, движущееся в космическом пространстве', 'world:astronomy/160 — Большая российская энциклопедия, статья «Метеороид»'),
  ('obj:meteoroid', 2, 'fact', 'fact', '', 'Свечение, которое возникает при сгорании метеороида в атмосфере Земли, называют метеором.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Метеороид»'),
  ('obj:space_weather', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'космическая погода — изменения в околоземном пространстве, вызванные солнечной активностью: магнитные бури, потоки частиц и нарушения радиосвязи', 'world:astronomy/160 — Большая российская энциклопедия, статья «Космическая погода»'),
  ('obj:space_weather', 2, 'fact', 'fact', '', 'Космическая погода влияет на работу спутников и на радиосвязь.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Космическая погода»'),
  ('obj:aurora', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'северное сияние — свечение верхних слоёв атмосферы, которое возникает, когда заряженные частицы солнечного ветра сталкиваются с атомами и молекулами газов', 'world:astronomy/160 — Большая российская энциклопедия, статья «Полярное сияние»'),
  ('obj:aurora', 2, 'fact', 'fact', '', 'Северное сияние наблюдают в высоких широтах, а в южном полушарии такое же явление называют южным сиянием.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Полярное сияние»'),
  ('obj:cosmic_dust', 1, 'essential', 'is_a', 'obj:substance', 'космическая пыль — мельчайшие твёрдые частицы, рассеянные в космическом пространстве', 'world:astronomy/160 — Большая российская энциклопедия, статья «Космическая пыль»'),
  ('obj:cosmic_dust', 2, 'fact', 'fact', '', 'Космическая пыль поглощает и рассеивает свет звёзд, поэтому далёкие области Галактики видны хуже.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Космическая пыль»'),
  ('obj:interstellar_medium', 1, 'essential', 'is_a', 'obj:substance', 'межзвёздная среда — разреженный газ и пыль, которые заполняют пространство между звёздами', 'world:astronomy/160 — Большая российская энциклопедия, статья «Межзвёздная среда»'),
  ('obj:interstellar_medium', 2, 'fact', 'fact', '', 'В межзвёздной среде рождаются новые звёзды.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Межзвёздная среда»'),
  ('obj:solar_wind', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'солнечный ветер — поток заряженных частиц, который постоянно испускает Солнце', 'world:astronomy/160 — Большая российская энциклопедия, статья «Солнечный ветер»'),
  ('obj:solar_wind', 2, 'fact', 'fact', '', 'Солнечный ветер вызывает полярные сияния и влияет на магнитное поле Земли.', 'world:astronomy/160 — Большая российская энциклопедия, статья «Солнечный ветер»'),
  ('obj:invisible_radiation', 1, 'essential', 'is_a', 'obj:radiation', 'невидимое излучение — электромагнитное излучение, которое не воспринимает глаз человека, например ультрафиолетовое, инфракрасное и рентгеновское', 'world:astronomy/160 — учебник физики для средней школы, раздел об электромагнитных волнах'),
  ('obj:invisible_radiation', 2, 'fact', 'fact', '', 'Инфракрасное излучение ощущается как тепло, а ультрафиолетовое может вызывать загар.', 'world:astronomy/160 — учебник физики для средней школы, раздел об электромагнитных волнах');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:cosmos', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:cosmic_space', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:vacuum', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:star_cluster', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:pulsar', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:meteoroid', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:space_weather', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:aurora', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:cosmic_dust', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:interstellar_medium', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:solar_wind', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:invisible_radiation', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:nebula', 'world:astronomy/160'),
  ('dom:science.astronomy', 'obj:black_hole', 'world:astronomy/160');
