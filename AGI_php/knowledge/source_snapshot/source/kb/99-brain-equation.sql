-- Алгоритмы решения уравнений (Rita/docs/38-EQUATIONS.md; D-233l). Одна строка — один вид уравнения: как узнать
-- (recognize) и как решать (steps — язык действий движка Rita/brain/competences/math/RitaEquation.php). Таблицу заполняют
-- исполнители; строка принимается, только если все её тесты (tests) решаются верно: php Rita/tools/equation-check.php.
-- Признаки для recognize: form (poly | abs | sqrt | rational | exp | log | trig | param | other); у param deg — степень по x, deg (степень многочлена L − R), c0…c4 (его
-- коэффициенты, индекс — степень). Шаги: let, if … -> …, root, none, any, say, transform (factor_x, substitute_square,
-- rational_root, numeric, exp_substitute, log_unfold, trig, abs_split, square, clear_denominators), stop. Порядок — n: частный вид раньше общего.
-- Последняя строка (poly_numeric, n = 990) — страховка: любой многочлен решается численно, все действительные корни;
-- строки исполнителей с меньшим n дают точные ответы для своих видов.
-- tests: «уравнение => корни через запятую» через «;»; «нет» — действительных корней нет; «любое» — подходит любое число.
CREATE TABLE IF NOT EXISTS rita_eq_algo (
  id        VARCHAR(60) PRIMARY KEY,
  n         INTEGER NOT NULL,
  title     VARCHAR(200) NOT NULL,
  recognize TEXT NOT NULL,
  steps     TEXT NOT NULL,
  example   TEXT,
  tests     TEXT NOT NULL,
  status    VARCHAR(12) NOT NULL DEFAULT 'kb',   -- kb | candidate | off
  source    VARCHAR(60) NOT NULL DEFAULT 'kb',
  note_ru   TEXT
);

DELETE FROM rita_eq_algo WHERE source = 'kb:99-brain-equation';
REPLACE INTO rita_eq_algo (id, n, title, recognize, steps, example, tests, status, source, note_ru) VALUES
  ('constant', 100, 'равенство без переменной', 'form = poly and deg = 0',
   'if c0 = 0 -> any равенство верно при любом значении
none равенство неверно ни при каком значении',
   '2x + 1 = 2x + 1', '2x + 1 = 2x + 1 => любое; x + 1 = x + 2 => нет', 'kb', 'kb:99-brain-equation', 'переменная сократилась'),
  ('linear', 110, 'уравнение первой степени', 'form = poly and deg = 1',
   'say переношу всё в одну часть: {eq}
let X = -c0 / c1
say x = −c0 / c1 = {X}
root X',
   '3x − 7 = 11', '3x - 7 = 11 => 6; 5x + 2 = 3x + 10 => 4; 2(x + 3) = 4 => -1', 'kb', 'kb:99-brain-equation', NULL),
  ('quadratic_no_free', 200, 'квадратное без свободного члена', 'form = poly and deg = 2 and c0 = 0',
   'transform factor_x',
   'x^2 − 5x = 0', 'x^2 - 5x = 0 => 0, 5; 2x^2 + 6x = 0 => -3, 0', 'kb', 'kb:99-brain-equation', NULL),
  ('quadratic', 210, 'квадратное уравнение', 'form = poly and deg = 2',
   'let D = c1^2 - 4*c2*c0
say дискриминант D = b² − 4ac = {D}
if D < 0 -> none дискриминант отрицательный — действительных корней нет
if D = 0 -> root -c1 / (2*c2)
if D > 0 -> root (-c1 + sqrt(D)) / (2*c2)
if D > 0 -> root (-c1 - sqrt(D)) / (2*c2)',
   'x^2 − 5x + 6 = 0', 'x^2 - 5x + 6 = 0 => 2, 3; x^2 - 4x + 4 = 0 => 2; x^2 + 1 = 0 => нет; x^2 = 2 => -1.41421356, 1.41421356', 'kb', 'kb:99-brain-equation', NULL),
  ('biquadratic', 400, 'биквадратное уравнение', 'form = poly and deg = 4 and c1 = 0 and c3 = 0',
   'transform substitute_square',
   'x^4 − 5x^2 + 4 = 0', 'x^4 - 5x^2 + 4 = 0 => -2, -1, 1, 2; x^4 + x^2 = 0 => 0', 'kb', 'kb:99-brain-equation', NULL),
  ('abs', 600, 'уравнение с модулем', 'form = abs',
   'transform abs_split',
   '|x − 3| = 5', '|x - 3| = 5 => -2, 8; |2x + 1| = -3 => нет', 'kb', 'kb:99-brain-equation', 'отрицательная правая часть — посторонние корни уберёт проверка'),
  ('sqrt', 610, 'уравнение с корнем', 'form = sqrt',
   'transform square',
   '√(x + 3) = x − 3', 'sqrt(x + 3) = x - 3 => 6; sqrt(2x - 1) = 3 => 5', 'kb', 'kb:99-brain-equation', 'возведение в квадрат даёт посторонние корни — их убирает проверка'),
  ('rational', 620, 'дробное уравнение', 'form = rational',
   'transform clear_denominators',
   '6/x = 2', '6/x = 2 => 3; 1/(x - 1) = 2/(x + 1) => 3', 'kb', 'kb:99-brain-equation', 'нули знаменателей уберёт проверка'),
  ('exponential', 700, 'показательное уравнение', 'form = exp',
   'say степени одного основания: замена t = r^x сводит уравнение к многочлену от t
transform exp_substitute',
   '4^x − 3·2^x + 2 = 0', '2^x = 8 => 3; 4^x - 3*2^x + 2 = 0 => 0, 1; 3^(x+1) = 27 => 2; 2^x = 3 => 1.5849625; (1/2)^x = 4 => -2; 9^x - 4*3^x + 3 = 0 => 0, 1; 2^x = -1 => нет', 'kb', 'kb:99-brain-equation', 't = r^x > 0: отрицательные t отбрасываются'),
  ('logarithmic', 710, 'логарифмическое уравнение', 'form = log',
   'say логарифмы одного основания: по определению логарифма уравнение без логарифмов, область определения — проверка
transform log_unfold',
   'log2(x) = 3', 'log2(x) = 3 => 8; lg(x) = 2 => 100; log3(x + 1) = 2 => 8; log2(x) + log2(x - 2) = 3 => 4; log2(x^2 - 1) = log2(3) => -2, 2; log2(x) - log2(x - 1) = 1 => 2', 'kb', 'kb:99-brain-equation', 'посторонние корни вне области определения убирает подстановка'),
  ('trigonometric', 720, 'тригонометрическое уравнение', 'form = trig',
   'say тригонометрическое от одного аргумента: многочлен от одной функции, основное тождество, однородное или вспомогательный угол; корни — серии
transform trig',
   '2sin²x − sin x − 1 = 0', 'sin(x) = 1/2 => π/6 + 2πn, 5π/6 + 2πn; cos(x) = 1/2 => −π/3 + 2πn, π/3 + 2πn; sin(x) = 0 => πn; tg(x) = 1 => π/4 + πn; sin(2x) = sqrt(3)/2 => π/6 + πn, π/3 + πn; 2sin^2(x) - sin(x) - 1 = 0 => −π/6 + 2πn, π/2 + 2πn, 7π/6 + 2πn; 2cos^2(x) + sin(x) - 1 = 0 => −π/6 + 2πn, π/2 + 2πn, 7π/6 + 2πn; sin(x) = cos(x) => π/4 + πn; sin(x) + cos(x) = 1 => 2πn, π/2 + 2πn; sin(x - pi/4) = 1 => 3π/4 + 2πn; tg(3x + pi/3) = 0 => −π/9 + πn/3; sin(x) = 2 => нет', 'kb', 'kb:99-brain-equation', 'углы — в радианах; серии проверяются подстановкой в двух точках'),
  ('param_constant', 800, 'равенство с параметром без неизвестного', 'form = param and deg = 0',
   'transform param_constant',
   '0·x = a', 'a*x - a*x = a - 1 => при a ≠ 1: корней нет; при a = 1: x — любое число', 'kb', 'kb:99-brain-equation', NULL),
  ('param_linear', 810, 'линейное уравнение с параметром', 'form = param and deg = 1',
   'transform param_linear',
   'a·x = 2', 'a*x = 2 => при a ≠ 0: x = 2/a; при a = 0: 0·x = 2 — корней нет; (a - 1)x = a^2 - 1 => при a ≠ 1: x = a + 1; при a = 1: 0·x = 0 — x любое число; (a^2 - 4)x = a + 2 => при a ≠ −2, a ≠ 2: x = 1/(a − 2); при a = −2: 0·x = 0 — x любое число; при a = 2: 0·x = 4 — корней нет', 'kb', 'kb:99-brain-equation', 'нули коэффициента при x — особые значения; общий множитель сокращается'),
  ('param_quadratic', 820, 'квадратное уравнение с параметром', 'form = param and deg = 2',
   'transform param_quadratic',
   'x² + 2x + a = 0', 'При каких a уравнение x^2 + 2x + a = 0 имеет два корня => a ∈ (−∞; 1); При каких a уравнение x^2 + 2x + a = 0 имеет один корень => a ∈ {1}; При каких a уравнение x^2 + 2x + a = 0 не имеет корней => a ∈ (1; +∞); При каких a уравнение a*x^2 + 2x + 1 = 0 имеет один корень => a ∈ {0} ∪ {1}; При каких a уравнение x^2 - a*x + 4 = 0 имеет корни => a ∈ (−∞; −4] ∪ [4; +∞); При каких a уравнение x^2 + a^2 + 1 = 0 имеет корни => таких значений a нет', 'kb', 'kb:99-brain-equation', 'старший коэффициент 0 — линейное; знак D по a — метод интервалов'),
  ('inequality_any', 830, 'неравенство любого вида', 'form = inequality',
   'say нули левой части и границы области определения делят прямую; знак — в точке каждого промежутка',
   '(x − 1)/(x + 2) ≥ 0', '(x - 1)/(x + 2) >= 0 => x ∈ (−∞; −2) ∪ [1; +∞); 1/x < 1 => x ∈ (−∞; 0) ∪ (1; +∞); |x - 3| < 2 => x ∈ (1; 5); |2x + 1| >= 5 => x ∈ (−∞; −3] ∪ [2; +∞); sqrt(x + 2) > x => x ∈ [−2; 2); 2^x > 8 => x ∈ (3; +∞); log2(x) < 3 => x ∈ (0; 8); log2(x - 1) >= 1 => x ∈ [3; +∞); (x^2 - 4)/(x - 1) <= 0 => x ∈ (−∞; −2] ∪ (1; 2]; x^2 + 1 > 0 => x — любое число; x^2 + 1 < 0 => решений нет', 'kb', 'kb:99-brain-equation', 'решает RitaEquation::inequality; нули — решателем уравнений, область определения — нули знаменателей, подкоренных и аргументов логарифмов'),
  ('system_nonlinear', 840, 'нелинейная система двух уравнений', 'form = system',
   'say подстановка линейного неизвестного или y = c/x, иначе исключение двух одночленов; каждая пара — проверкой в оба уравнения',
   'x + y = 5, xy = 6', 'x + y = 5, xy = 6 => (x; y) = (2; 3), (3; 2); x^2 + y^2 = 25, x - y = 1 => (x; y) = (−3; −4), (4; 3); x^2 + y^2 = 25, x^2 - y^2 = 7 => (x; y) = (−4; −3), (−4; 3), (4; −3), (4; 3); y = x^2, y = 2x + 3 => (x; y) = (−1; 1), (3; 9); x^2 + y^2 = 1, x + y = 5 => решений нет; xy = 6, x^2 + y^2 = 13 => (x; y) = (−3; −2), (−2; −3), (2; 3), (3; 2)', 'kb', 'kb:99-brain-equation', 'решает RitaEquation::system'),
  ('poly_numeric', 990, 'уравнение высокой степени', 'form = poly',
   'transform numeric',
   'x^5 − x − 1 = 0', 'x^5 - x - 1 = 0 => 1.16730398; x^3 - 2 = 0 => 1.25992105; x^6 + 1 = 0 => нет; 2x^5 - x^4 = 0 => 0, 0.5', 'kb', 'kb:99-brain-equation', 'страховка: численно, все действительные корни (корни производной делят прямую на участки монотонности)');
