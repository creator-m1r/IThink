# EXP-128 — Формальная математика: точные дроби, символическая алгебра, логика, линейная алгебра и проверка утверждений

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Точные рациональные дроби, многочлены от многих переменных, разбор и дробно-рациональная нормальная форма символических выражений | [`GmpRational.php`](../../../AGI_php/src/Brain/Cerebellum/GmpRational.php), [`SymbolicPolynomial.php`](../../../AGI_php/src/Brain/Cerebellum/SymbolicPolynomial.php), [`ExactExpressionAlgebra.php`](../../../AGI_php/src/Brain/Cerebellum/ExactExpressionAlgebra.php) | Cerebellum | `cerebellum.symbolic_algebra` | [EXACT_SYMBOLIC_ALGEBRA.md](EXACT_SYMBOLIC_ALGEBRA.md) |
| Логика высказываний: разбор, таблица истинности, тавтология/противоречие/выполнимость, следование с контрмоделью | [`PropositionalLogicSolver.php`](../../../AGI_php/src/Brain/Cerebellum/PropositionalLogicSolver.php) | Cerebellum | `cerebellum.propositional_logic` | [PROPOSITIONAL_LOGIC.md](PROPOSITIONAL_LOGIC.md) |
| Точная линейная алгебра: определитель, произведения, сумма/разность, транспонирование, ранг, обратная, скалярное и векторное произведения | [`ExactLinearAlgebraSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ExactLinearAlgebraSolver.php) | Cerebellum | `cerebellum.exact_linear_algebra` | [EXACT_LINEAR_ALGEBRA.md](EXACT_LINEAR_ALGEBRA.md) |
| Проверка математических утверждений с исходами `proved`/`refuted`/`open`, индукция, остатки, дискриминант, полный квадрат, разложение на простые множители | [`FormalConjectureSolver.php`](../../../AGI_php/src/Brain/Cerebellum/FormalConjectureSolver.php) | Cerebellum | `cerebellum.formal_conjecture` | [FORMAL_CONJECTURE.md](FORMAL_CONJECTURE.md) |

Каталог содержит **90** встроенных процедур (было 86; добавлены четыре процедуры формальной математики).

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- `brain/competences/math/formal/RitaProp.php` — `RitaProp`: `parse`, `peek`, `iff`, `imp`, `dis`, `con`, `neg`, `value`, `vars`, `rows`, `table`, `entails`.
- `brain/competences/math/formal/RitaPoly.php` — `RitaQ` (`of`, `dec`, `add`, `sub`, `mul`, `div`, `neg`, `zero`, `int`, `cmp`, `pow`, `float`, `text`), `RitaPoly` (`num`, `atom`, `key`, `put`, `add`, `sub`, `mul`, `pow`, `isZero`, `constant`, `vars`, `degree`, `subst`, `at`, `trigReduced`, `text`), `RitaExpr` (`normal`, `parse`, `tokens`, `peek`, `sum`, `prod`, `unary`, `power`, `atom`, `rat`, `angle`, `fastPow`, `slim`, `show`, `same`, `exact`, `float`, `vars`).
- `brain/competences/math/formal/RitaLinear.php` — `RitaLinear`: `square`, `det`, `mul`, `add`, `transpose`, `rank`, `inverse`, `dot`, `cross`, `text`.
- `brain/competences/math/formal/RitaConjecture.php` — `RitaConjecture`: `check`, `out`, `identity`, `numeric`, `value`, `points`, `sum`, `forall`, `primeForall`, `residues`, `sign`, `search`, `holds`, `factors`, `primes`, `ineq`, `squares`.

Исходные проверки и спецификация: `source/tests/rita-math-formal.test.mjs` (в том числе прямые JSON-сценарии `not-понятое → open`, `tan(a)*cot(a)=1`, `sec(a)^2=1+tan(a)^2`, `k*(k+1)>k^2` на `nat`, `a^2+b^2>=a*b`, десятичные дроби с ведущим нулём `0.25+0.75=1`, `0.017*1000=17`, `0.08*100=8`), `source/tools/conjecture.php`, `source/docs/73-MATH-FORMAL.md`.

### Явные адаптации и сохранённые границы

1. Классы перенесены в `Cerebellum` с нейтральными именами: `GmpRational`, `SymbolicPolynomial`, `ExactExpressionAlgebra`, `PropositionalLogicSolver`, `ExactLinearAlgebraSolver`, `FormalConjectureSolver`. Зависимости от SQL/PDO/файлов/памяти у исходных классов отсутствовали; входы и утверждения передаются явными данными. SQL, PDO и файлы не открываются.
2. Для каждого класса добавлен чистый версионированный фасад `analyze(array $input)` (кроме низкоуровневых `GmpRational`/`SymbolicPolynomial`, используемых через `ExactExpressionAlgebra::analyze`) с операциями, перечисленными в спецификациях, и ответом `{format, operation, result, sql_used:false, input_mutated:false}`. Форматы: `ithink-gmp-rational/1`, `ithink-symbolic-algebra/1`, `ithink-propositional-logic/1`, `ithink-exact-linear-algebra/1`, `ithink-formal-conjecture/1`.
3. Сохранены все исходные формулы, ветви, ошибки и пороги: явное основание 10 в `gmp_init` (ведущий ноль не восьмеричный), `DivisionByZeroError` при нулевом знаменателе/основании в отрицательной степени, `slim` с переносом числового знаменателя, `pow`-атом при нецелом или слишком большом показателе (`|k| > 4096`), тригонометрические правила `sin(-u)`, `cos(-u)`, `sin(2u)`, `cos(2u)`, `sin(a+b)`, `cos(a+b)`, `sin(u)^2 -> 1-cos(u)^2` до 64 проходов, точная подстановка с ограничением `|k| ≤ 100000`, `float` только как поиск контрпримеров; пропозициональные приоритеты (`<->`, правоассоциативная `->`, `|`, `&`, `!`), лимит 12 переменных, порядок строк от всех `true` к `false`, остановка `entails` на первой контрмодели; определитель/ранг/обратная методом Гаусса над точными дробями, `null` для вырожденной обратной, `square`/`sizes`; три исхода `proved`/`refuted`/`open`, `SEARCH=2000`, сетка 400 точек, индукционная база/шаг/частичная сумма до 200 значений, перебор остатков по `mod * НОК(знаменателей)` с порогами `m > 5000` и `m^vars > 400000`, проверка простоты `gmp_prob_prime` и пробное разложение до 3 000 000 итераций.
4. Сохранено главное правило исходника: непонятое утверждение (`sum(...)`, `prime` в `identity`, `not div:n`, неизвестная переменная `k*(k+1)` при `vars=['n']`) остаётся `open` с методом `unparsed`; неизвестный вид — `open`/`unknown_kind`; деление на ноль — `open`/`division_by_zero`. Число совпавших примеров никогда не превращает `open` в `proved`.
5. Добавлены только проверки границ ввода в `analyze` (неизвестные поля, неверные типы, пустые матрицы/векторы, несовпадение длин, нецелый показатель `rational_op`, недопустимый `sign`), не меняющие семантику исходных методов; исходные методы доступны напрямую.
6. Четыре процедуры (`cerebellum.propositional_logic`, `cerebellum.symbolic_algebra`, `cerebellum.exact_linear_algebra`, `cerebellum.formal_conjecture`) зарегистрированы в `InternalProcedureCatalog` и вызываются через `UnifiedMindRuntime`; автоматического повышения знаний, выбора победителя и внешних действий нет.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/Cerebellum/GmpRational.php
php -l AGI_php/src/Brain/Cerebellum/SymbolicPolynomial.php
php -l AGI_php/src/Brain/Cerebellum/ExactExpressionAlgebra.php
php -l AGI_php/src/Brain/Cerebellum/PropositionalLogicSolver.php
php -l AGI_php/src/Brain/Cerebellum/ExactLinearAlgebraSolver.php
php -l AGI_php/src/Brain/Cerebellum/FormalConjectureSolver.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php -l AGI_php/tests/formal_mathematics_capabilities.php
php AGI_php/tests/formal_mathematics_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint всех шести новых классов, каталога процедур и теста: `No syntax errors detected`.
- `php AGI_php/tests/formal_mathematics_capabilities.php`: `PASS: formal mathematics capability fixtures.` Покрыты: `GmpRational` — ведущие нули `017`/`0017` как десятичные, отрицательный знаменатель, запятая/точка/ведущая точка/отрицательная дробь, `parseValue` для дроби/целого/некорректных типов, арифметика/сравнение/степени/float/`export`, деление на ноль; `SymbolicPolynomial` — текст, степень, переменные, ноль/константа; `ExactExpressionAlgebra` — кириллические `х`/`у`, юникодные операторы, неявное умножение, функции и аргументы, рациональная форма, тождества `sin²+cos²=1`, `sin(2x)=2sin(x)cos(x)`, `sin(-x)`, `cos(-x)`, `sec²=1+tan²`, `tan*cot=1`, `tan/cot/sec/csc` нормальные формы, точная и float-подстановка, ошибки parse (`word`, `empty`, `tail`, `end`, `paren`, `alphabet`, деление на ноль, отрицательная степень нуля), все операции `analyze` и отклонение неверных входов; `PropositionalLogicSolver` — тавтология/противоречие/выполнимость, порядок строк, юникодные связки, `->`/`<->`/`&`/`|`, `vars`, следование modus ponens и отсутствие следования с контрмоделью, лимит 12 переменных, ошибки парсинга, `analyze`; `ExactLinearAlgebraSolver` — определители (2×2, дробный, вырожденный, не квадрат), произведение, сумма/разность, транспонирование, несовпадение размеров, ранг (зависимой и 3×2), вырожденная и невырожденная обратная, dot/cross, ошибки размеров, `text`, `analyze`; `FormalConjectureSolver` — все виды утверждений: тождества (верные/неверные, тригонометрические, числовые, десятичные), суммы (арифметическая, квадратов, неверная база), `forall` (чётность, делимость на 6, произведение нечётных, `6n+1`, простота `n²+n+41` и `2^n+1` с контрпримерами, факторизация), `prime_forall` (простое/нечётное/чётное и границы), неравенства (полный квадрат, дискриминант, неотрицательные коэффициенты, числовые), `open` для непонятых и деления на ноль, неизвестный вид/предикат, `primes` и `analyze`; регистрация всех четырёх процедур (каталог 90) и единый цикл `UnifiedMindRuntime` с четырьмя вызовами, `sql_used=false`, `input_mutated=false`, без предложений памяти и внешних действий.
- `php AGI_php/tests/dimensions_capabilities.php`: `PASS: dimensions capability fixtures.` (ожидаемый размер каталога обновлён с 86 до 90).
- `php AGI_php/tests/unified_mind_runtime.php`: `PASS: unified mind runtime integration fixtures.`
- Все 40 неотслеживаемых capability/unified и вспомогательных тестов `AGI_php/tests/` локально PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде (`AGI_php/src`, `AGI_php/bin`, `AGI_php/tests`): 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: все относительные; абсолютных локальных путей и битых ссылок нет (внешние URL не считаются локальными ссылками).

## 5. Границы

- Не перенесён языковой диспетчер `RitaFormal`: он зависит от памяти/SQL-словарей, химии, физики, словарных данных и маршрутизации `RitaComprehend`; перенесён только формальный математический аппарат.
- Не начаты `RitaSystem`, `RitaProblem`, `RitaSeek`, `RitaPersonMap`, `RitaHypothesisDesk`, `RitaHypothesisLab`, `RitaSelfLearn`, `RitaVerifyClaim` — из-за связности с БД, файлами, языковыми и мировыми модулями.
- Не перенесены тяжёлые МКЭ-решатели и внешние исполнения; изображения/3D-реконструкция в `OccipitalLobe` не переносились.
- Формальная проверка ограничена правилами нормальной формы и перечисленными доказательными схемами; `open` никогда не становится `proved` по примерам. Численная сетка и ограниченный поиск — не доказательство. Тождества с функциями вне правил и неравенства выше второй степени могут остаться `open`; простота формул только опровергается.
- Точность результатов не подтверждает научную истинность внешнего утверждения, безопасность или готовность к применению; автоматическое повышение знаний и запись в долговременную память не выполняются.
- Внешние действия, исполнение SQL-снимка и GitHub Actions не выполнялись.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
