-- Физика: параметры понятий (теплоёмкость, теплопроводность, показатели преломления, теплоты перехода, плотность,
-- температуры плавления и кипения, период полураспада) и поздняя история области после 2012 года.
-- Метка строк — source = 'world:physics/100'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: А. В. Перышкин, «Физика. 8 класс», таблицы плотностей, теплоёмкостей, теплот плавления и парообразования,
-- показателей преломления; справочник физических величин; ESA, Nobel Prize, LIGO, BIPM, EHT, ITER, NIF.

DELETE FROM rita_concept WHERE source = 'world:physics/100';
DELETE FROM rita_relation WHERE source = 'world:physics/100';
DELETE FROM rita_essence WHERE source = 'world:physics/100';
DELETE FROM rita_domain_member WHERE source = 'world:physics/100';
DELETE FROM rita_history WHERE source LIKE 'world:physics/100%';
DELETE FROM rita_measure WHERE source LIKE 'world:physics/100%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:uranium', 'object', 'уран', '', '', 'm', 'kb', 'world:physics/100', 'kb', NULL),
  ('obj:tungsten', 'object', 'вольфрам', '', '', 'm', 'kb', 'world:physics/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:uranium', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:physics/100', 'kb'),
  ('obj:tungsten', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:physics/100', 'kb'),
  ('obj:uranium', 'has_quality', 'obj:radioactivity', NULL, 1, 'kb', 'world:physics/100', 'kb'),
  ('obj:tungsten', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:physics/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:uranium', 1, 'essential', 'is_a', 'obj:substance', 'уран — тяжёлый радиоактивный металл, ядра которого при делении выделяют энергию', 'world:physics/100'),
  ('obj:uranium', 2, 'fact', 'fact', '', 'Природный уран состоит в основном из изотопов урана-238 и урана-235.', 'world:physics/100'),
  ('obj:tungsten', 1, 'essential', 'is_a', 'obj:substance', 'вольфрам — тугоплавкий тяжёлый металл, температура плавления которого выше, чем у большинства металлов', 'world:physics/100'),
  ('obj:tungsten', 2, 'fact', 'fact', '', 'Из вольфрама делают нити накала электрических ламп.', 'world:physics/100');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:uranium', 'world:physics/100'),
  ('dom:science.chemistry', 'obj:uranium', 'world:physics/100'),
  ('dom:science.physics', 'obj:tungsten', 'world:physics/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water', 'refractive_index', 'показатель преломления воды', 1333, 1000, 'раз', 'для жёлтой линии натрия при температуре двадцать градусов Цельсия; приближённо четыре третьих', 'kb', 'world:physics/100 — А. В. Перышкин, «Физика. 8 класс», таблица показателей преломления'),
  ('obj:glass', 'refractive_index', 'показатель преломления стекла', 3, 2, 'раз', 'типичное значение для обыкновенного оконного стекла', 'kb', 'world:physics/100 — А. В. Перышкин, «Физика. 8 класс», таблица показателей преломления'),
  ('obj:water', 'specific_heat', 'удельная теплоёмкость воды', 4200, 1, 'Дж/(кг·°C)', 'при обычных условиях; для нагревания килограмма воды на один градус Цельсия', 'kb', 'world:physics/100 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплоёмкостей'),
  ('obj:water', 'latent_heat_fusion', 'удельная теплота плавления льда', 334000, 1, 'Дж/кг', 'для перехода льда в воду при нуле градусов Цельсия и нормальном давлении', 'kb', 'world:physics/100 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплот плавления'),
  ('obj:water', 'latent_heat_vaporization', 'удельная теплота парообразования воды', 2260000, 1, 'Дж/кг', 'для кипения при ста градусах Цельсия и нормальном давлении', 'kb', 'world:physics/100 — А. В. Перышкин, «Физика. 8 класс», таблица удельных теплот парообразования'),
  ('obj:water', 'surface_tension', 'поверхностное натяжение воды', 728, 10000, 'Н/м', 'при температуре двадцать градусов Цельсия на границе с воздухом', 'kb', 'world:physics/100 — справочник физических величин, поверхностное натяжение жидкостей'),
  ('obj:copper', 'thermal_conductivity', 'теплопроводность меди', 401, 1, 'Вт/(м·К)', 'при температуре двадцать градусов Цельсия', 'kb', 'world:physics/100 — справочник физических величин, теплопроводность металлов'),
  ('obj:aluminium', 'thermal_conductivity', 'теплопроводность алюминия', 237, 1, 'Вт/(м·К)', 'при температуре двадцать градусов Цельсия', 'kb', 'world:physics/100 — справочник физических величин, теплопроводность металлов'),
  ('obj:steel', 'thermal_conductivity', 'теплопроводность стали', 50, 1, 'Вт/(м·К)', 'ориентировочно для углеродистой стали при комнатной температуре', 'kb', 'world:physics/100 — справочник физических величин, теплопроводность металлов'),
  ('obj:glass', 'thermal_conductivity', 'теплопроводность стекла', 1, 1, 'Вт/(м·К)', 'приближённо для оконного стекла при комнатной температуре', 'kb', 'world:physics/100 — справочник физических величин, теплопроводность материалов'),
  ('obj:ice', 'thermal_conductivity', 'теплопроводность льда', 22, 10, 'Вт/(м·К)', 'при нуле градусов Цельсия', 'kb', 'world:physics/100 — справочник физических величин, теплопроводность материалов'),
  ('obj:air', 'thermal_conductivity', 'теплопроводность воздуха', 26, 1000, 'Вт/(м·К)', 'при температуре двадцать градусов Цельсия и нормальном давлении', 'kb', 'world:physics/100 — справочник физических величин, теплопроводность газов'),
  ('obj:uranium', 'half_life_u235', 'период полураспада урана-235', 704000000, 1, 'лет', 'около семи целых четырёх десятых сотен миллионов лет; для изотопа урана-235', 'kb', 'world:physics/100 — справочник физических величин, период полураспада изотопов'),
  ('obj:uranium', 'density', 'плотность урана', 19100, 1, 'кг/м³', 'при комнатной температуре; приближённое значение', 'kb', 'world:physics/100 — справочник физических величин, плотность металлов'),
  ('obj:tungsten', 'melting_point', 'температура плавления вольфрама', 3422, 1, '°C', 'при нормальном давлении; около трёх тысяч шестисот девяноста пяти кельвинов', 'kb', 'world:physics/100 — справочник физических величин, температуры плавления металлов'),
  ('obj:tungsten', 'density', 'плотность вольфрама', 19250, 1, 'кг/м³', 'при комнатной температуре; приближённое значение', 'kb', 'world:physics/100 — справочник физических величин, плотность металлов'),
  ('obj:lead', 'melting_point', 'температура плавления свинца', 3275, 10, '°C', 'при нормальном давлении', 'kb', 'world:physics/100 — справочник физических величин, температуры плавления металлов'),
  ('obj:mercury', 'melting_point', 'температура плавления ртути', -39, 1, '°C', 'округлённо; при нормальном давлении', 'kb', 'world:physics/100 — справочник физических величин, температуры плавления металлов'),
  ('obj:mercury', 'boiling_point', 'температура кипения ртути', 357, 1, '°C', 'округлённо; при нормальном давлении', 'kb', 'world:physics/100 — справочник физических величин, температуры кипения металлов');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.physics', 26, 2024, '2024', 'В 2024 году Нобелевскую премию по физике присудили Джону Хопфилду и Джеффри Хинтону за открытия и изобретения, сделавшие возможным машинное обучение с помощью искусственных нейронных сетей.', 'obj:particle', 'world:physics/100 — Nobel Prize in Physics 2024, официальное объявление Нобелевского комитета'),
  ('dom:science.physics', 27, 2024, '2024', 'В 2024 году коллаборация DESI представила результаты первого года наблюдений, использовав спектр галактик для исследования расширения Вселенной.', 'obj:universe', 'world:physics/100 — DESI Collaboration, результаты первого года, 2024'),
  ('dom:science.physics', 28, 2024, '2024', 'В 2024 году Большой адронный коллайдер продолжил набор данных третьего рабочего периода с повышенной светимостью пучков.', 'obj:particle', 'world:physics/100 — CERN, LHC Run 3, отчёт о работе за 2024 год'),
  ('dom:science.physics', 29, 2024, '2024', 'В 2024 году обсерватория LIGO завершила первый этап четвёртого наблюдательного сеанса, расширив каталог событий гравитационных волн.', 'obj:gravity', 'world:physics/100 — LIGO Scientific Collaboration, O4a observing run summary'),
  ('dom:science.physics', 30, 2024, '2024', 'В 2024 году эксперименты на установке JET завершили серию исследований удержания плазмы перед переходом к следующему этапу европейской программы термоядерного синтеза.', 'obj:thermonuclear_reaction', 'world:physics/100 — EUROfusion, JET final deuterium-tritium campaign report'),
  ('dom:science.physics', 31, 2025, '2025', 'В 2025 году на установке EAST в Китае плазму удерживали в высокотемпературном режиме более тысячи секунд.', 'obj:thermonuclear_reaction', 'world:physics/100 — Institute of Plasma Physics, Chinese Academy of Sciences, EAST 2025 result'),
  ('dom:science.physics', 32, 2025, '2025', 'В 2025 году установка National Ignition Facility сообщила о рекордном для неё выходе энергии термоядерной реакции.', 'obj:nuclear_fusion', 'world:physics/100 — Lawrence Livermore National Laboratory, NIF 2025 result'),
  ('dom:science.physics', 33, 2025, '2025', 'В 2025 году коллаборация DESI опубликовала результаты второго года наблюдений для изучения крупномасштабной структуры Вселенной и её расширения.', 'obj:universe', 'world:physics/100 — DESI Collaboration, результаты второго года, 2025'),
  ('dom:science.physics', 34, 2025, '2025', 'В 2025 году коллаборация LHCb сообщила о наблюдении нового тяжёлого бариона, состоящего из двух очарованных кварков и одного лёгкого кварка.', 'obj:particle', 'world:physics/100 — CERN, LHCb observation of a doubly charmed baryon, 2025'),
  ('dom:science.physics', 35, 2025, '2025', 'В 2025 году Нобелевскую премию по физике присудили Джону Кларку, Мишелю Деворе и Джону Мартинису за открытие макроскопического квантового туннелирования и квантования энергии в электрической цепи.', 'obj:electricity', 'world:physics/100 — Nobel Prize in Physics 2025, официальное объявление Нобелевского комитета');
