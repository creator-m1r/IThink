# Математика — навык

Уравнения, анализ, комбинаторика, геометрия, развёрнутое решение и проверка решения человека ([37-SOLUTION](../../../docs/37-SOLUTION.md)).

| Файл | Что делает |
| --- | --- |
| [`RitaAlgebra.php`](RitaAlgebra.php) | Алгебра для развёрнутого решения (Rita/docs/37-SOLUTION.md): формула — дерево, неизвестное выражается по шагам словами, как в |
| [`RitaCalc.php`](RitaCalc.php) | Вычисление по закону (Rita/docs/25-MIND.md, раздел 4.13): «Какое давление, если сила 100 Н, а площадь 2 м²?». |
| [`RitaCalculus.php`](RitaCalculus.php) | Анализ (Rita/docs/38-EQUATIONS.md, раздел «Анализ»; D-239l): производная, первообразная и определённый интеграл, |
| [`RitaClock.php`](RitaClock.php) | Время суток как величина задачи (L-309m, аудит 85): «Поезд выехал в 9:40 и ехал 2 часа 35 минут. Когда он приехал?» — сложение часов и минут с переходом через полночь и проверкой обратным счётом; слова и шаблоны речи — данные `clock.*` (Rita/kb/99-mind-clock.sql) |
| [`RitaDiscrete.php`](RitaDiscrete.php) | Комбинаторика, прогрессии, статистика, вероятность (Rita/docs/38-EQUATIONS.md, раздел «Дискретная математика»; |
| [`RitaEquation.php`](RitaEquation.php) | Универсальный решатель уравнений (Rita/docs/38-EQUATIONS.md; D-233l): уравнение → распознавание вида → алгоритм из Класс держит вход (`solve`, `answer`, `why`), части — в папке `equation/` |
| [`equation/RitaEquationParse.php`](equation/RitaEquationParse.php) | часть решателя уравнений: разбор и запись: текст → дерево выражения, многочлен, признаки для узнавания |
| [`equation/RitaEquationNumbers.php`](equation/RitaEquationNumbers.php) | часть решателя уравнений: точные числа: дроби, p + q·√m, корни, степени, логарифмы, подстановка и невязка |
| [`equation/RitaEquationAlgo.php`](equation/RitaEquationAlgo.php) | часть решателя уравнений: ход решения по таблице алгоритмов: узнавание, шаги, преобразования, замены, корни многочлена |
| [`equation/RitaEquationParam.php`](equation/RitaEquationParam.php) | часть решателя уравнений: уравнения с параметром: куски прямой параметра и ответ «при каких a» |
| [`equation/RitaEquationInequality.php`](equation/RitaEquationInequality.php) | часть решателя уравнений: неравенства: знаки на прямой, область определения, промежутки |
| [`equation/RitaEquationSystem.php`](equation/RitaEquationSystem.php) | часть решателя уравнений: системы двух уравнений: подстановка, произведение, исключение степеней |
| [`equation/RitaEquationTrig.php`](equation/RitaEquationTrig.php) | часть решателя уравнений: тригонометрические уравнения: многочлен от функции, однородные, серии корней |
| [`formal/RitaFormal.php`](formal/RitaFormal.php) | Формальная математика (Rita/docs/73-MATH-FORMAL.md, D-369r): реплика → точная задача или утверждение; слова — в данных |
| [`formal/RitaConjecture.php`](formal/RitaConjecture.php) | Проверка утверждений: доказано, опровергнуто контрпримером или открыто |
| [`formal/RitaPoly.php`](formal/RitaPoly.php) | Точные дроби на GMP, многочлены, разбор формулы, нормальная форма |
| [`formal/RitaProp.php`](formal/RitaProp.php) | Логика высказываний: таблица, тавтология, следование с контрмоделью |
| [`formal/RitaLinear.php`](formal/RitaLinear.php) | Матрицы и векторы над точными дробями |
| [`RitaGeometry.php`](RitaGeometry.php) | Геометрия на координатах и векторы, треугольник по сторонам (Rita/docs/38-EQUATIONS.md, раздел «Геометрия»; |
| [`RitaKinds.php`](RitaKinds.php) | Виды задач с развёрнутым решением (Rita/docs/37-SOLUTION.md, раздел 11): система линейных уравнений, неравенство |
| [`RitaMath.php`](RitaMath.php) | Логика высказываний: таблица истинности выражения (до десяти переменных) |
| [`RitaMathSeq.php`](RitaMathSeq.php) | Пошаговый счёт условия-рассказа: число меняется по частям текста (E-53) |
| [`RitaMathAlgo.php`](RitaMathAlgo.php) | Математическое мышление через цепочку алгоритмов (Rita/docs/33-MATH-ALGO.md, D-237p). Каждая задача проходит одни и |
| [`RitaMathMind.php`](RitaMathMind.php) | Математика Риты (Rita/docs/25-MIND.md, раздел 4.15; D-222a): арифметика словами, уравнения и текстовые задачи с |
| [`RitaReview.php`](RitaReview.php) | Рита проверяет человека (Rita/docs/37-SOLUTION.md, разделы 12–13): «реши сам» — проверка шага, разбор чужого |
| [`RitaSolution.php`](RitaSolution.php) | Развёрнутое решение (Rita/docs/37-SOLUTION.md): любое решённое и проверенное решение Риты разворачивается в ход |
| [`RitaSolve.php`](RitaSolve.php) | Решатель выражений и уравнений сервера: степени справа налево, результаты — переменные разборщику |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
