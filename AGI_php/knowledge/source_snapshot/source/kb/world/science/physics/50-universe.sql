-- Физика: родословная Вселенной — Большой взрыв, водород и гелий, туманности, звёзды, тяжёлые элементы,
-- сверхновые, образование Солнца, планет и Земли; параметры и постоянные величины. Метка строк — world:physics/50.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Вселенная», «Большой взрыв», «Водород», «Гелий»,
-- «Туманность», «Чёрная дыра», «Земля», «Солнце»; справочник физических постоянных.

DELETE FROM rita_concept WHERE source = 'world:physics/50';
DELETE FROM rita_relation WHERE source = 'world:physics/50';
DELETE FROM rita_essence WHERE source = 'world:physics/50';
DELETE FROM rita_domain_member WHERE source = 'world:physics/50';
DELETE FROM rita_event WHERE source = 'world:physics/50';
DELETE FROM rita_causal WHERE source = 'world:physics/50';
DELETE FROM rita_measure WHERE source LIKE 'world:physics/50%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:big_bang', 'object', 'взрыв', 'большой', '', 'm', 'kb', 'world:physics/50', 'kb', NULL),
  ('obj:hydrogen', 'object', 'водород', '', '', 'm', 'kb', 'world:physics/50', 'kb', NULL),
  ('obj:helium', 'object', 'гелий', '', '', 'm', 'kb', 'world:physics/50', 'kb', NULL),
  ('obj:nebula', 'object', 'туманность', '', '', 'f', 'kb', 'world:physics/50', 'kb', NULL),
  ('obj:black_hole', 'object', 'дыра', 'чёрный', '', 'f', 'kb', 'world:physics/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:big_bang', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/50', 'kb'),
  ('obj:hydrogen', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:physics/50', 'kb'),
  ('obj:helium', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:physics/50', 'kb'),
  ('obj:nebula', 'is_a', 'obj:cloud', NULL, 1, 'kb', 'world:physics/50', 'kb'),
  ('obj:nebula', 'part_of', 'obj:space', NULL, 1, 'kb', 'world:physics/50', 'kb'),
  ('obj:black_hole', 'is_a', 'obj:celestial_body', NULL, 1, 'kb', 'world:physics/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:big_bang', 1, 'essential', 'has_quality', 'obj:universe', 'Большой взрыв — ранний горячий и плотный этап расширения Вселенной около тринадцати целых восьми десятых миллиарда лет назад', 'world:physics/50'),
  ('obj:big_bang', 2, 'fact', 'fact', '', 'В первые минуты после Большого взрыва образовались лёгкие атомные ядра, главным образом ядра водорода и гелия; нейтральные атомы возникли позднее.', 'world:physics/50'),
  ('obj:big_bang', 3, 'fact', 'fact', '', 'В недрах звёзд из водорода и гелия образуются углерод, кислород, железо и другие тяжёлые элементы.', 'world:physics/50'),
  ('obj:hydrogen', 1, 'essential', 'has_part', 'obj:atom', 'водород — самый лёгкий химический элемент, ядро атома которого содержит один протон', 'world:physics/50'),
  ('obj:hydrogen', 2, 'fact', 'fact', '', 'Водород — самый распространённый химический элемент во Вселенной и главное топливо звёзд.', 'world:physics/50'),
  ('obj:helium', 1, 'essential', 'has_part', 'obj:atom', 'гелий — химический элемент, ядро атома которого содержит два протона', 'world:physics/50'),
  ('obj:helium', 2, 'fact', 'fact', '', 'Гелий образуется в звёздах при слиянии ядер водорода, и при этом выделяется энергия.', 'world:physics/50'),
  ('obj:nebula', 1, 'essential', 'has_quality', 'obj:star', 'туманность — облако межзвёздного газа или пыли; в некоторых туманностях рождаются звёзды', 'world:physics/50'),
  ('obj:nebula', 2, 'fact', 'fact', '', 'Некоторые туманности излучают или отражают свет, а другие видны благодаря поглощению света расположенных за ними объектов.', 'world:physics/50'),
  ('obj:black_hole', 1, 'essential', 'has_quality', 'obj:gravity', 'чёрная дыра — область пространства-времени, из которой не может выйти даже свет', 'world:physics/50'),
  ('obj:black_hole', 2, 'fact', 'fact', '', 'Некоторые чёрные дыры образуются при коллапсе ядра массивной звезды; не каждый такой коллапс сопровождается наблюдаемым взрывом сверхновой.', 'world:physics/50');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:big_bang', 'world:physics/50'),
  ('dom:science.physics', 'obj:hydrogen', 'world:physics/50'),
  ('dom:science.chemistry', 'obj:hydrogen', 'world:physics/50'),
  ('dom:science.physics', 'obj:helium', 'world:physics/50'),
  ('dom:science.physics', 'obj:nebula', 'world:physics/50'),
  ('dom:science.physics', 'obj:black_hole', 'world:physics/50');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('большой', 'nom_sg_m', 'большой', 'именительный мужского рода: слово с основой на шипящий');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:big_bang', 'obj:big_bang', 'sg', 'происходить/произойти', '', 1, NULL, 'world:physics/50'),
  ('ev:hydrogen_forms', 'obj:hydrogen', 'sg', 'образоваться', '', 1, NULL, 'world:physics/50'),
  ('ev:helium_forms', 'obj:helium', 'sg', 'образоваться', '', 1, NULL, 'world:physics/50'),
  ('ev:nebula_contracts', 'obj:nebula', 'sg', 'сжиматься', '', 0, NULL, 'world:physics/50'),
  ('ev:stars_form', 'obj:star', 'pl', 'образоваться', '', 0, NULL, 'world:physics/50'),
  ('ev:heavy_elements_form', 'obj:iron', 'sg', 'образоваться', 'в звезда:prep_pl', 1, NULL, 'world:physics/50'),
  ('ev:supernova_explodes', 'obj:star', 'pl', 'взрываться/взорваться', 'как сверхновая', 0, NULL, 'world:physics/50'),
  ('ev:cloud_enriched', 'obj:nebula', 'sg', 'обогащаться', 'вещество:ins_sg', 0, NULL, 'world:physics/50'),
  ('ev:solar_nebula_forms', 'obj:nebula', 'sg', 'образоваться', '', 1, NULL, 'world:physics/50'),
  ('ev:sun_forms', 'obj:sun', 'sg', 'образоваться', '', 1, NULL, 'world:physics/50'),
  ('ev:planets_form', 'obj:planet', 'pl', 'образоваться', '', 1, NULL, 'world:physics/50'),
  ('ev:earth_forms', 'obj:earth', 'sg', 'образоваться', '', 1, NULL, 'world:physics/50');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:big_bang', 'ev:hydrogen_forms', 1, 'world:physics/50'),
  ('ev:big_bang', 'ev:helium_forms', 2, 'world:physics/50'),
  ('ev:hydrogen_forms', 'ev:nebula_contracts', 1, 'world:physics/50'),
  ('ev:helium_forms', 'ev:nebula_contracts', 2, 'world:physics/50'),
  ('ev:nebula_contracts', 'ev:stars_form', 1, 'world:physics/50'),
  ('ev:stars_form', 'ev:heavy_elements_form', 1, 'world:physics/50'),
  ('ev:stars_form', 'ev:supernova_explodes', 2, 'world:physics/50'),
  ('ev:heavy_elements_form', 'ev:cloud_enriched', 1, 'world:physics/50'),
  ('ev:supernova_explodes', 'ev:cloud_enriched', 2, 'world:physics/50'),
  ('ev:cloud_enriched', 'ev:solar_nebula_forms', 1, 'world:physics/50'),
  ('ev:solar_nebula_forms', 'ev:sun_forms', 1, 'world:physics/50'),
  ('ev:solar_nebula_forms', 'ev:planets_form', 2, 'world:physics/50'),
  ('ev:planets_form', 'ev:earth_forms', 1, 'world:physics/50');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:light', 'speed_of_light', 'скорость света в вакууме', 299792458, 1, 'м/с', 'точное значение по определению метра', 'kb', 'world:physics/50 — Международная система единиц, определение метра, 1983'),
  ('obj:sound', 'speed_in_air', 'скорость звука в воздухе', 343, 1, 'м/с', 'приблизительно для сухого воздуха при температуре двадцати градусов Цельсия', 'kb', 'world:physics/50 — OpenStax, University Physics, том 1, раздел Speed of Sound'),
  ('obj:universe', 'age', 'возраст Вселенной', 13800000000, 1, 'лет', 'приблизительная оценка в стандартной космологической модели', 'kb', 'world:physics/50 — ESA, Planck, возраст Вселенной'),
  ('obj:gravity', 'standard_acceleration', 'ускорение свободного падения у поверхности Земли', 196133, 20000, 'м/с²', 'стандартное значение, принятое для расчётов', 'kb', 'world:physics/50 — справочник физических постоянных, стандартное ускорение свободного падения'),
  ('obj:gravity', 'gravitational_constant', 'гравитационная постоянная', 66743, 1000000000000000, 'м³/(кг·с²)', 'оценка CODATA 2018, значение имеет экспериментальную неопределённость', 'kb', 'world:physics/50 — NIST, CODATA 2018, Newtonian constant of gravitation'),
  ('obj:electron', 'charge', 'заряд электрона', -1602176634, 1000000000, '10⁻¹⁹ Кл', 'точное значение, отрицательный элементарный заряд по определению СИ', 'kb', 'world:physics/50 — BIPM, SI Brochure, определение элементарного заряда'),
  ('obj:earth', 'mass', 'масса Земли', 5972200000, 1, 'трлн т', 'приблизительная оценка массы', 'kb', 'world:physics/50 — NASA, Earth Fact Sheet, масса Земли'),
  ('obj:earth', 'mean_radius', 'средний радиус Земли', 6371, 1, 'км', 'среднее значение для всей поверхности', 'kb', 'world:physics/50 — Большая российская энциклопедия, статья «Земля»'),
  ('obj:earth', 'age', 'возраст Земли', 4540000000, 1, 'лет', 'по данным изучения древнейших пород и метеоритов', 'kb', 'world:physics/50 — Большая российская энциклопедия, статья «Земля»'),
  ('obj:earth', 'orbital_speed', 'средняя скорость обращения Земли вокруг Солнца', 29780, 1000, 'км/с', 'среднее значение по орбите', 'kb', 'world:physics/50 — Большая российская энциклопедия, статья «Земля»'),
  ('obj:sun', 'surface_temperature', 'температура поверхности Солнца', 5772, 1, 'К', 'номинальная эффективная температура Солнца', 'kb', 'world:physics/50 — IAU, резолюция B3, 2015'),
  ('obj:sun', 'distance_from_earth', 'астрономическая единица', 149597870700, 1, 'м', 'точно определённая единица длины, близкая к средней дистанции Земли от Солнца', 'kb', 'world:physics/50 — IAU, резолюция B2, 2012'),
  ('obj:light', 'light_year', 'световой год', 9460730472580800, 1, 'м', 'расстояние, которое свет проходит в вакууме за один юлианский год продолжительностью 365,25 суток', 'kb', 'world:physics/50 — IAU, Measuring the Universe, light-year');
