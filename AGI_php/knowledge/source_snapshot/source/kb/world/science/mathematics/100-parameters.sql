-- Математика, задача 100: параметры единиц измерения — соотношения между единицами длины, массы, времени и объёма,
-- цена деления измерительных инструментов. Понятия задачи созданы в 60-units.sql, здесь добавлены только дюйм и миля.
-- Точное значение хранится дробью num/den; единица «—» означает безразмерную величину.
-- Метка строк — source = 'world:mathematics/100'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Брошюра Международной системы единиц (9-е издание); Большая российская энциклопедия, статьи «Дюйм»
-- и «Миля»; ГОСТ 166-89 «Штангенциркули. Технические условия»; ГОСТ 6507-90 «Микрометры. Технические условия».

DELETE FROM rita_concept WHERE source = 'world:mathematics/100';
DELETE FROM rita_relation WHERE source = 'world:mathematics/100';
DELETE FROM rita_essence WHERE source = 'world:mathematics/100';
DELETE FROM rita_domain_member WHERE source = 'world:mathematics/100';
DELETE FROM rita_measure WHERE source LIKE 'world:mathematics/100%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:inch', 'object', 'дюйм', '', '', 'm', 'kb', 'world:mathematics/100', 'kb', NULL),
  ('obj:mile', 'object', 'миля', '', '', 'f', 'kb', 'world:mathematics/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:inch', 'is_a', 'obj:measurement_unit', NULL, 1, 'kb', 'world:mathematics/100', 'kb'),
  ('obj:mile', 'is_a', 'obj:measurement_unit', NULL, 1, 'kb', 'world:mathematics/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:inch', 1, 'essential', 'is_a', 'obj:measurement_unit', 'дюйм — единица длины, равная двадцати пяти целым четырём десятым миллиметра', 'world:mathematics/100'),
  ('obj:inch', 2, 'fact', 'fact', '', 'Международный дюйм закреплён соглашением 1959 года и равен ровно 25,4 миллиметра.', 'world:mathematics/100'),
  ('obj:mile', 1, 'essential', 'is_a', 'obj:measurement_unit', 'миля — единица длины, равная тысяче шестистам девяти целым трёмстам сорока четырём тысячным метра', 'world:mathematics/100'),
  ('obj:mile', 2, 'fact', 'fact', '', 'Международная сухопутная миля равна 1609,344 метра; в авиации и мореплавании обычно используют морскую милю.', 'world:mathematics/100');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics', 'obj:inch', 'world:mathematics/100'),
  ('dom:science.mathematics', 'obj:mile', 'world:mathematics/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:meter', 'millimeters_per_meter', 'миллиметров в метре', 1000, 1, 'мм', 'по определению приставки «милли», означающей тысячную долю', 'kb', 'world:mathematics/100 — Брошюра Международной системы единиц, 9-е издание, раздел о приставках'),
  ('obj:meter', 'centimeters_per_meter', 'сантиметров в метре', 100, 1, 'см', 'по определению приставки «санти», означающей сотую долю', 'kb', 'world:mathematics/100 — Брошюра Международной системы единиц, 9-е издание, раздел о приставках'),
  ('obj:kilometer', 'meters_per_kilometer', 'метров в километре', 1000, 1, 'м', 'по определению приставки «кило», означающей тысячу', 'kb', 'world:mathematics/100 — Брошюра Международной системы единиц, 9-е издание, раздел о приставках'),
  ('obj:millimeter', 'micrometers_per_millimeter', 'микрометров в миллиметре', 1000, 1, 'мкм', 'по определению приставки «микро», означающей миллионную долю', 'kb', 'world:mathematics/100 — Брошюра Международной системы единиц, 9-е издание, раздел о приставках'),
  ('obj:kilogram', 'grams_per_kilogram', 'граммов в килограмме', 1000, 1, 'г', 'по определению приставки «кило», означающей тысячу', 'kb', 'world:mathematics/100 — Брошюра Международной системы единиц, 9-е издание, раздел о приставках'),
  ('obj:kilogram', 'milligrams_per_kilogram', 'миллиграммов в килограмме', 1000000, 1, 'мг', 'тысяча граммов по тысяче миллиграммов в каждом', 'kb', 'world:mathematics/100 — Брошюра Международной системы единиц, 9-е издание, раздел о приставках'),
  ('obj:tonne', 'kilograms_per_tonne', 'килограммов в тонне', 1000, 1, 'кг', 'тонна равна тысяче килограммов', 'kb', 'world:mathematics/100 — Большая российская энциклопедия, статья «Тонна»'),
  ('obj:second_unit', 'milliseconds_per_second', 'миллисекунд в секунде', 1000, 1, 'мс', 'по определению приставки «милли», означающей тысячную долю', 'kb', 'world:mathematics/100 — Брошюра Международной системы единиц, 9-е издание, раздел о приставках'),
  ('obj:hour', 'seconds_per_hour', 'секунд в часе', 3600, 1, 'с', 'час равен шестидесяти минутам по шестьдесят секунд', 'kb', 'world:mathematics/100 — учебник математики, 4 класс, раздел «Время»'),
  ('obj:liter', 'milliliters_per_liter', 'миллилитров в литре', 1000, 1, 'мл', 'литр равен одному кубическому дециметру, а миллилитр — одному кубическому сантиметру', 'kb', 'world:mathematics/100 — Большая российская энциклопедия, статья «Литр»'),
  ('obj:liter', 'liters_per_cubic_meter', 'литров в кубическом метре', 1000, 1, 'л', 'кубический метр содержит тысячу кубических дециметров, то есть тысячу литров', 'kb', 'world:mathematics/100 — Большая российская энциклопедия, статья «Литр»'),
  ('obj:inch', 'millimeters_per_inch', 'миллиметров в дюйме', 127, 5, 'мм', 'международный дюйм по соглашению 1959 года; ровно 25,4 миллиметра', 'kb', 'world:mathematics/100 — Большая российская энциклопедия, статья «Дюйм»'),
  ('obj:inch', 'centimeters_per_inch', 'сантиметров в дюйме', 127, 50, 'см', 'международный дюйм; ровно 2,54 сантиметра', 'kb', 'world:mathematics/100 — Большая российская энциклопедия, статья «Дюйм»'),
  ('obj:mile', 'meters_per_mile', 'метров в миле', 201168, 125, 'м', 'международная миля; ровно 1609,344 метра', 'kb', 'world:mathematics/100 — Большая российская энциклопедия, статья «Миля»'),
  ('obj:mile', 'kilometers_per_mile', 'километров в миле', 201168, 125000, 'км', 'международная миля; ровно 1,609344 километра', 'kb', 'world:mathematics/100 — Большая российская энциклопедия, статья «Миля»'),
  ('obj:caliper', 'resolution', 'точность штангенциркуля', 1, 10, 'мм', 'для штангенциркуля с ценой деления нониуса 0,1 миллиметра; у других исполнений цена деления может быть 0,05 или 0,02 миллиметра', 'kb', 'world:mathematics/100 — ГОСТ 166-89 «Штангенциркули. Технические условия»'),
  ('obj:micrometer_tool', 'resolution', 'точность микрометра', 1, 100, 'мм', 'для микрометра с ценой деления шкалы 0,01 миллиметра; у некоторых исполнений цена деления может быть 0,001 миллиметра', 'kb', 'world:mathematics/100 — ГОСТ 6507-90 «Микрометры. Технические условия»'),
  ('obj:si_system', 'base_units', 'число основных единиц', 7, 1, '—', 'метр, килограмм, секунда, ампер, кельвин, моль и кандела', 'kb', 'world:mathematics/100 — Брошюра Международной системы единиц, 9-е издание, таблица основных единиц'),
  ('obj:celsius_degree', 'zero_in_kelvin', 'ноль градусов Цельсия в кельвинах', 5463, 20, 'К', 'температура замерзания воды по шкале Кельвина; ровно 273,15 кельвина', 'kb', 'world:mathematics/100 — Брошюра Международной системы единиц, 9-е издание, определение кельвина');
