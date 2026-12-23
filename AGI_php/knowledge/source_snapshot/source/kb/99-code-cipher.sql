-- Шифр кода (D-493m): короткая запись программы, как G-код, — человек или Claude пишет шифр, Рита разворачивает его
-- в файл: имена по смыслу, комментарии по-русски, тесты, проверка; удачные функции откладывает в память навыка.
-- Легенда шифра — rita_code_cipher (что, зачем, куда); значения символов — rita_code_symbol (с уточнением по смыслу).
CREATE TABLE IF NOT EXISTS rita_code_cipher (
  code    VARCHAR(8)  NOT NULL PRIMARY KEY,  -- буква или знак шифра
  what_ru TEXT NOT NULL,                     -- что это
  form    TEXT NOT NULL,                     -- как пишется
  why_ru  TEXT NOT NULL                      -- зачем и куда ведёт
);
REPLACE INTO rita_code_cipher (code, what_ru, form, why_ru) VALUES
  ('@', 'файл', '@ имя.js', 'куда записать; язык — по расширению: .js .py .php .cpp .c .swift'),
  ('F', 'функция по формуле', 'F1 смысл_имя x y = формула ; комментарий', 'номер — порядок в файле; входы — символы величин, их имена Рита выводит по смыслу; ссылка на другую функцию — F2(…)'),
  ('T', 'тест', 'T F1 2 3 = 5', 'проверка функции примером; без прошедших тестов функция не запоминается'),
  ('M', 'метод библиотеки', 'M pump_power', 'расчётный метод Риты (rita_method) — готовая функция с допущениями'),
  ('A', 'алгоритм из памяти', 'A factorial', 'алгоритм навыка программирования (rc_code_algo)'),
  (';', 'комментарий человека', '; текст', 'становится описанием функции; без него Рита описывает сама');

CREATE TABLE IF NOT EXISTS rita_code_symbol (
  sym     VARCHAR(12) NOT NULL,              -- символ величины в шифре
  ctx     VARCHAR(30) NOT NULL DEFAULT '',   -- основа слова в имени функции, при которой значение такое ('' — по умолчанию)
  en      VARCHAR(40) NOT NULL,              -- имя в коде (snake_case)
  ru      VARCHAR(60) NOT NULL,              -- как сказать человеку
  PRIMARY KEY (sym, ctx)
);
REPLACE INTO rita_code_symbol (sym, ctx, en, ru) VALUES
  ('r', '', 'radius', 'радиус'), ('R', '', 'outer_radius', 'внешний радиус'), ('d', '', 'diameter', 'диаметр'), ('D', '', 'outer_diameter', 'наружный диаметр'),
  ('h', '', 'height', 'высота'), ('H', '', 'head', 'напор'), ('H', 'height', 'height', 'высота'), ('l', '', 'length', 'длина'), ('L', '', 'length', 'длина'),
  ('a', '', 'side_a', 'сторона a'), ('a', 'accel', 'acceleration', 'ускорение'), ('a', 'motion', 'acceleration', 'ускорение'), ('b', '', 'side_b', 'сторона b'), ('c', '', 'side_c', 'сторона c'),
  ('w', '', 'width', 'ширина'), ('m', '', 'mass', 'масса'), ('v', '', 'speed', 'скорость'), ('t', '', 'time', 'время'), ('s', '', 'distance', 'путь'),
  ('F', '', 'force', 'сила'), ('P', '', 'power', 'мощность'), ('p', '', 'pressure', 'давление'), ('Q', '', 'flow_rate', 'расход'), ('T', '', 'torque', 'крутящий момент'),
  ('T', 'temp', 'temperature', 'температура'), ('U', '', 'voltage', 'напряжение'), ('I', '', 'current', 'сила тока'), ('R', 'ohm', 'resistance', 'сопротивление'),
  ('R', 'resist', 'resistance', 'сопротивление'), ('V', '', 'volume', 'объём'), ('S', '', 'area', 'площадь'), ('E', '', 'energy', 'энергия'), ('A', '', 'work', 'работа'),
  ('n', '', 'count', 'количество'), ('n', 'rpm', 'rpm', 'частота вращения'), ('x', '', 'x', 'аргумент x'), ('y', '', 'y', 'аргумент y'), ('k', '', 'coefficient', 'коэффициент'),
  ('g', '', 'gravity', 'ускорение свободного падения'), ('rho', '', 'density', 'плотность'), ('eta', '', 'efficiency', 'КПД'), ('price', '', 'price', 'цена'), ('qty', '', 'quantity', 'количество');

REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.code', 1, 30, 'cipher.wrote', 'Развернула шифр в файл', 'ответ на шифр'),
  ('plan.code', 1, 31, 'cipher.learned', 'запомнила функции', 'функции легли в память навыка'),
  ('plan.code', 1, 32, 'cipher.failed', 'не запомнила: тесты не прошли', 'тесты шифра упали'),
  ('plan.code', 1, 33, 'cipher.where', 'Файл', 'куда записан файл'),
  ('plan.code', 1, 34, 'cipher.bad', 'Не разобрала строку шифра', 'ошибка разбора'),
  ('plan.code', 1, 35, 'cipher.unknown_ref', 'нет такой функции в шифре', 'ссылка на неизвестный номер'),
  ('plan.code', 1, 36, 'cipher.formula', 'Формула', 'строка формулы в описании'),
  ('plan.code', 1, 37, 'cipher.from', 'Шифр', 'откуда функция (описание)');

-- Понятия, которых не хватило шифру (найдено по ходу, D-493m): общее «кольцо» как фигура.
REPLACE INTO rita_concept (id, class, head, gender, status, source) VALUES ('obj:ring', 'object', 'кольцо', 'n', 'confirmed', 'code-cipher');
INSERT OR IGNORE INTO rita_connector (concept, layer, form, n, note_ru) VALUES ('obj:ring', 'en', 'ring', 1, 'кольцо'), ('obj:ring', 'en', 'annulus', 2, 'кольцо (фигура)');
INSERT OR IGNORE INTO rita_relation (subj, rel, obj) VALUES ('obj:ring', 'is_a', 'obj:geometric_figure');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.code', 1, 38, 'cipher.exists', '«{name}» я уже знаю — подключи его строкой «A {name}» или назови функцию иначе', 'имя занято готовым алгоритмом');

-- Найдено на замере программирования (D-498m): «flow» вёл к глаголу «течь» («скорость течи»), «fill» — к «начинке».
REPLACE INTO rita_concept (id, class, head, gender, status, source) VALUES
  ('obj:fluid_flow', 'object', 'поток', 'm', 'confirmed', 'code-cipher'), ('obj:fill_process', 'object', 'заполнение', 'n', 'confirmed', 'code-cipher');
INSERT OR IGNORE INTO rita_relation (subj, rel, obj) VALUES ('obj:fluid_flow', 'is_a', 'obj:process'), ('obj:fill_process', 'is_a', 'obj:process');
INSERT OR IGNORE INTO rita_connector (concept, layer, form, n, note_ru) VALUES
  ('obj:fluid_flow', 'en', 'flow', 1, 'поток'), ('obj:fluid_flow', 'en', 'stream', 2, 'поток'), ('obj:fill_process', 'en', 'fill', 1, 'заполнение'), ('obj:fill_process', 'en', 'filling', 2, 'заполнение');
REPLACE INTO rita_code_symbol (sym, ctx, en, ru) VALUES
  ('D', 'tank', 'diameter', 'диаметр'), ('D', 'pipe', 'diameter', 'диаметр'), ('nu', '', 'kinematic_viscosity', 'кинематическая вязкость'), ('mu', '', 'dynamic_viscosity', 'динамическая вязкость');

-- Найдено на шифре закрепления знаний (петля «Рита-ученица», Rita/docs/90, У3): имена NARS не находились в картине мира
-- («Expectation», «Rate pass»), символы свидетельств не имели смысла («wp — wp»).
REPLACE INTO rita_concept (id, class, head, gender, status, source) VALUES ('obj:solve_rate', 'object', 'доля решённых задач', 'f', 'confirmed', 'code-cipher');
INSERT OR IGNORE INTO rita_relation (subj, rel, obj) VALUES ('obj:solve_rate', 'is_a', 'obj:share');
INSERT OR IGNORE INTO rita_connector (concept, layer, form, n, note_ru) VALUES
  ('obj:expected_value', 'en', 'expectation', 2, 'ожидание'), ('obj:solve_rate', 'en', 'pass rate', 1, 'доля решённых задач'),
  ('obj:solve_rate', 'en', 'solve rate', 2, 'доля решённых задач');
REPLACE INTO rita_code_symbol (sym, ctx, en, ru) VALUES
  ('wp', '', 'positive_evidence', 'число подтверждений'), ('wn', '', 'negative_evidence', 'число опровержений'),
  ('k', 'confidence', 'evidence_horizon', 'горизонт свидетельств'), ('k', 'expectation', 'evidence_horizon', 'горизонт свидетельств'),
  ('solved', '', 'solved', 'решено задач'), ('total', '', 'total', 'всего задач');

-- Шифр сверх формулы (L-312m): условие, свёртки списка, типы входов, процедура строками с отступом.
REPLACE INTO rita_code_cipher (code, what_ru, form, why_ru) VALUES
  ('if', 'условие в формуле', 'F1 keep e thr = if(e >= thr, 1, 0)', 'сравнения < <= > >= == !=, связки and or not; условие на вершине — ветвление, внутри выражения — временная величина'),
  ('[]', 'вход-список и свёртки', 'F2 mid xs[] = sum(xs) / count(xs)', 'sum, count, mean, max, min над списком — цикл перед return; тест — T F2 [1, 2, 3] = 2'),
  (':', 'вход с типом и итог', 'F5 wins a:list b:list -> int', 'типы int, float, str, bool, list, map; без типа — число; итог после ->'),
  ('  ', 'процедура', 'F5 имя входы -> тип, ниже строки с отступом на языке сущностей', 'if/while/for, списки и таблицы; символы входов и F2( заменяются именами по смыслу; тест с неточным итогом — assert_eq');
REPLACE INTO rita_code_symbol (sym, ctx, en, ru) VALUES
  ('thr', '', 'threshold', 'порог'), ('lo', '', 'lower_threshold', 'нижний порог'), ('xs', '', 'values', 'значения'), ('e', 'keep', 'expectation', 'ожидание'), ('e', 'tier', 'expectation', 'ожидание');
