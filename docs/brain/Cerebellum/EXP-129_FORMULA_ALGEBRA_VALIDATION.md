# EXP-129 — Алгебраические формулы: дерево, запись, вывод неизвестного, MathML и многочлены

**Дата:** 2026-12-21  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённая возможность

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Алгебраические формулы: разбор в дерево, человеческая и ASCII-запись, подсчёт вхождений, числовое вычисление через `ExpressionEvaluator`, пошаговое выражаение неизвестного, MathML (дерево, равенство, токены с единицами и индексами), распознавание многочлена степени ≤ 2 | [`FormulaAlgebra.php`](../../../AGI_php/src/Brain/Cerebellum/FormulaAlgebra.php) | Cerebellum | `cerebellum.formula_algebra` | [FORMULA_ALGEBRA.md](FORMULA_ALGEBRA.md) |

Каталог содержит **91** встроенную процедуру (было 90; добавлена одна процедура).

## 2. Происхождение

Исходный файл остаётся неизменяемым в `AGI_php/knowledge/source_snapshot/source/`:

- `brain/competences/math/RitaAlgebra.php` — `RitaAlgebra`: `parse`, `show`, `ascii`, `has`, `value`, `isolate`, `mathml`, `equation`, `token`, `polynomial` (включая приватные `tokens`, `peek`, `sum`, `prod`, `unary`, `power`, `atom`, `flat`, `m_start`, `term`, `isNum`, `esc`, `showNum`, `tok`).

Спецификация и исходные проверки: `source/docs/37-SOLUTION.md`, `source/tests/rita-solution.test.mjs`, `source/tests/rita-knowledge.test.mjs`.

### Явные адаптации и сохранённые границы

1. Класс перенесён в `Cerebellum` с нейтральным именем `FormulaAlgebra`. Зависимости от SQL, PDO, файлов и внешних словарей у исходного класса не было; все входы передаются явно.
2. Зависимость от `RitaExpression` заменена вызовом уже перенесённого [`ExpressionEvaluator::evaluate`](EXPRESSION_EVALUATION.md) (`cerebellum.expression_eval`) в `value` и через него в `polynomial`; второй вычислитель не создавался.
3. Все десять исходных публичных методов сохранены с исходной логикой: нормализация юникода (`·`, `×`, `−`, `²`, `³`), поток токенов и отбрасывание посторонних символов, грамматика с правоассоциативной степенью, унарный минус, функции `sqrt`, `sin`, `cos`, `abs`; `show` с шестью знаками и запятой; `ascii` с двенадцатью знаками; `has` без алгебраического упрощения; `isolate` с перестановкой частей, всеми ветвями операторов, положительным корнем чётной степени, лимитом 20 преобразований и русскими текстами шагов; MathML с невидимым умножением, дробями, корнями, степенями, экранированием XML и токенами единиц/индексов (`ср`, `общ`); `polynomial` с точками `0,1,-1` + проверкой `2,-3,0.5`, допусками `1e-7`/`1e-12` и округлением до 9 знаков.
4. Тексты исключений переведены на английский с сохранением всех условий срабатывания; содержательные сообщения шагов `isolate` оставлены на русском, как в исходнике.
5. Добавлен чистый версионированный фасад `analyze(array $input)` с форматом `ithink-formula-algebra/1`, ответом `{format, operation, result, sql_used:false, input_mutated:false}` и проверками границ входа (неизвестное поле/операция, типы, формы карт, конечность чисел, виды узлов, операторы/функции/арность, флаги `show`, части `equation`). Эти проверки не меняют семантику исходных методов; исходные методы доступны напрямую.
6. Процедура `cerebellum.formula_algebra` версии `1.0.0` зарегистрирована в `InternalProcedureCatalog` и вызывается через `UnifiedMindRuntime`; результат имеет статус `SELF_CHECKED_ONLY`, автоматическое повышение знаний, запись в память, выбор победителя и внешние действия не выполняются.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/Cerebellum/FormulaAlgebra.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php -l AGI_php/tests/formula_algebra_capabilities.php
php AGI_php/tests/formula_algebra_capabilities.php
php AGI_php/tests/formal_mathematics_capabilities.php
php AGI_php/tests/dimensions_capabilities.php
php AGI_php/tests/unified_mind_runtime.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint нового класса, каталога процедур и теста: `No syntax errors detected`.
- `php AGI_php/tests/formula_algebra_capabilities.php`: `PASS: formula algebra capability fixtures.` Покрыты: `parse` (пробелы/без пробелов, запятая и точка, унарный и вложенный минус, юникодные операторы и надстрочные степени, правоассоциативная степень, функции, ошибки `Formula is truncated.`, `Missing closing parenthesis.`, `Unparsed formula:`); `show` (скобки по приоритету, `outer`/`right_assoc`, подстановка имён, `2x`/`2π`/`2ρ`, `r²`/`r³`/`r^4`, `√r`, `√(S / π)`, запятая и округление до шести знаков, `(5 см)²`); `ascii` (все формы, `sqrt` для `^0.5`, 12 знаков); `value` (деление, квадратный корень, минус, `pi`, ошибки отсутствующей переменной, деления на ноль и неконечного результата); `has` (повторы, `0*x`, функции, минус); `isolate` (сценарии `v=s/t → s/v` с шагами и MathML, `P=2*(a+b) → P / 2 − b`, `S=pi*r^2 → √(S / π)`, `E=m*v^2/2 → √(E · 2 / m)`; все ветви операторов `+`, `-` слева/справа, `*`, `/` в числителе/знаменателе, `^` квадрат/куб/составное основание, `-` унарный, `sqrt`; ошибки повторного/отсутствующего неизвестного, `Cannot invert sin.`, логарифмического случая; граница 20 шагов на 20 и 21 слагаемых); `mathml` (дробь, корень, степени, половинная степень, единица в основании, невидимое умножение, `π`, знаки, функции); `token` и `equation` (подстрочные цифры и суффиксы, число с единицей, отрицательное число, экранирование `<`, `&`, `"`, пре-рендеренный MathML, подстановка имён, пустой список); `polynomial` (квадратичный, линейный, константа, дробный коэффициент, произведение `(x+1)(x-1)`, `null` для кубического, корня, отсутствующей переменной, особой точки `1/x`; `fixed` и приоритет `variable` над `fixed`); все операции и проверки границ `analyze` с неизменностью входа; регистрация `cerebellum.formula_algebra` и сохранность `cerebellum.expression_eval` (каталог 91); единый цикл `UnifiedMindRuntime` с двумя вызовами, `sql_used=false`, `input_mutated=false`, без предложений памяти и внешних действий.
- `php AGI_php/tests/formal_mathematics_capabilities.php`: `PASS: formal mathematics capability fixtures.` (ожидаемый размер каталога обновлён с 90 до 91).
- `php AGI_php/tests/dimensions_capabilities.php`: `PASS: dimensions capability fixtures.` (ожидаемый размер каталога обновлён с 90 до 91).
- `php AGI_php/tests/unified_mind_runtime.php`: `PASS: unified mind runtime integration fixtures.`
- Все 41 неотслеживаемый capability/unified и вспомогательный тест `AGI_php/tests/` локально PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде (`AGI_php/src`, `AGI_php/bin`, `AGI_php/tests`): 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: все относительные; абсолютных локальных путей и битых ссылок нет (внешние URL не считаются локальными ссылками; исключены архив снимка и `PROPOSALS/README.md` по установленному правилу).

## 5. Границы

- `FormulaAlgebra` — промежуточный алгебраический слой для решения формул, а не универсальная система компьютерной алгебры: `parse` не принимает `=`, `show`/`ascii` округляют числа, `isolate` рассчитан на однократное вхождение неизвестного, берёт положительный корень и не проверяет область допустимых значений и размерности.
- Ограничение в 20 шагов может оставить выражение не полностью изолированным без ошибки — сохранено исходное поведение.
- `polynomial` — эвристика по пяти проверочным точкам в плавающей точке; она не доказывает тождество и не заменяет точную символическую алгебру `cerebellum.symbolic_algebra`.
- Не перенесён языковой диспетчер `RitaFormal` и зависящие от БД/файлов/языка/мира модули (`RitaSystem`, `RitaProblem`, `RitaSeek`, `RitaPersonMap`, `RitaHypothesisDesk`, `RitaHypothesisLab`, `RitaSelfLearn`, `RitaVerifyClaim`), тяжёлые МКЭ-решатели, внешние исполнения и изображения/3D-реконструкция.
- Результат не подтверждает физическую корректность формулы, научную истинность, безопасность или готовность к применению; автоматическое повышение знаний и запись в долговременную память не выполняются.
- Внешние действия, исполнение SQL-снимка и GitHub Actions не выполнялись.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
