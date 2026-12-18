# AL-AR04-315 — Constraint-Based Reasoning, Mathematical Inference and Proof Construction

**Статус:** L1 — архитектурная спецификация и проектные тестовые сценарии.  
**Версия:** 1.0  
**Область:** формальные ограничения, математический вывод, символьные преобразования, доказательства, проверка сертификатов и численная достоверность.

## 1. Назначение

AL315 определяет проверяемый вычислительный контур, который переводит задачу в формальную модель, применяет явно определённые правила вывода, строит доказательства или вычислительные результаты, проверяет их независимым механизмом и сохраняет полный след обоснования. Основная единица результата — не текстовый ответ, а типизированный объект с утверждением, условиями, выводом, доказательством/сертификатом либо численной оценкой, статусом проверки и ограничениями.

Система должна уметь сообщить, что доказательство не найдено, задача неразрешима выбранным методом, модель противоречива, вычислительный бюджет исчерпан или исходных данных недостаточно. Эти состояния не взаимозаменяемы. Отсутствие найденного решения не означает отсутствие решения; timeout не означает UNSAT; численное приближение не означает точного равенства.

## 2. Эпистемические классы результата

AL315 строго разделяет:

- **PROVED:** утверждение выведено из явно заданных аксиом/предпосылок по допустимым правилам и proof artifact проверен доверенным checker.
- **DISPROVED:** предъявлен корректный контрпример или доказательство отрицания в указанной формальной системе.
- **SATISFIABLE:** предъявлена модель, удовлетворяющая ограничениям; это не доказывает единственность или оптимальность.
- **UNSATISFIABLE:** несовместимость ограничений установлена в выбранной теории; proof-grade статус требует сертификата или иного доверенного протокола.
- **COMPUTED:** значение получено вычислительной процедурой; указываются точность, алгоритм, входы и условия.
- **APPROXIMATE:** оценка снабжена моделью ошибки/границами либо явно обозначена как эвристическая.
- **CONJECTURED:** утверждение сформировано, но доказательство отсутствует.
- **UNKNOWN / NOT_EVALUABLE / PARTIAL:** результат не установлен, протокол неприменим, либо часть обязательств не завершена.

Статус PROVED относится к формальному утверждению относительно конкретных аксиом, определений, логики и теории. Он не означает, что исходные эмпирические предпосылки верны в физическом мире. Статус COMPUTED не превращается в PROVED без отдельного доказательства соответствующего утверждения о вычислении.

## 3. Формальный контракт задачи

Каждая задача регистрируется как `FormalProblem = (Question, Domain, LogicProfile, TheorySignature, Variables, Assumptions, Constraints, Goal, Scope, Provenance, ResourceBudget, Version)`. Контракт содержит точную формулировку цели, область объектов, типы переменных, кванторы, единицы, принятые аксиомы, разрешённые правила, критерии завершения и класс требуемого результата.

Оригинальная пользовательская формулировка сохраняется отдельно от нормализованного представления. Парсер не имеет права молча исправлять неоднозначность. Если формулировка допускает несколько трактовок, система строит альтернативные FormalProblem либо запрашивает уточнение. Любое добавление предпосылки фиксируется как отдельное действие с источником и обоснованием.

## 4. Типизированное представление

Каждая переменная имеет Sort/Type, Domain, Scope, BindingContext, Unit/Dimension (если применимо), RepresentationKind и provenance. Неизвестная область значений отмечается явно, а не заменяется произвольным диапазоном. Выражения представлены AST с типами узлов, сигнатурами операторов и условиями определённости.

Операции над величинами проверяют типы и размерности. Сложение требует совместимых размерностей; сравнение — сопоставимых типов и шкал; деление требует обработки нулевого знаменателя; логарифм, корень и дробная степень требуют доменных условий. Размерностная согласованность — необходимая проверка физического уравнения, но сама по себе не доказывает физическую истинность модели.

## 5. Constraint model и распространение ограничений

Ограничение — типизированный предикат с origin, scope, activation condition, severity, variable dependencies и explanation. Набор ограничений образует граф зависимостей. Propagation применяет sound rules для сужения областей, получения границ и вывода следствий. Каждый шаг содержит правило, исходное состояние, изменённые домены и доказательство сохранения допустимых решений.

Различаются local consistency, arc consistency, path consistency, global consistency и satisfiability. Достижение локальной согласованности не означает, что система ограничений удовлетворима целиком. Сужение доменов не должно удалять допустимое решение; если используется эвристическое сокращение, оно маркируется как неполное и не выдаётся за sound propagation.

## 6. Противоречия и unsatisfiable cores

Если модель несовместима, AL315 определяет конфликтующие условия и возвращает достаточное подмножество ограничений, из которого следует UNSAT. Термины `unsatisfiable core`, `subset-minimal core` и `minimum-cardinality core` различаются: минимальность по включению не равна минимальной мощности. Если процедура минимизации не завершена, core остаётся достаточным, но не объявляется минимальным.

Противоречия сохраняются с provenance и не удаляются ради получения ответа. При нескольких логических профилях система указывает, в какой логике возник конфликт. Для паранепротиворечивого режима требуется явное включение соответствующих правил; нельзя незаметно менять классическую логику на paraconsistent logic.

## 7. Логические правила и derivation graph

Каждый inference step содержит rule ID/version, premises, substitution, side conditions, conclusion, scope, logic profile и checker outcome. Derivation graph является ациклическим доказательным графом для конечного вывода; рекурсивные математические определения и индуктивные доказательства представлены отдельными конструкциями, а не циклом взаимного обоснования.

Отдельно фиксируются implication и equivalence. Если из A следует B, обратное преобразование B→A требует собственного доказательства. Переписывание уравнений, возведение в квадрат, сокращение множителей, деление на выражение, извлечение корня, логарифмирование и применение обратной функции требуют проверки условий, при которых преобразование сохраняет эквивалентность.

## 8. Семейства решателей

AL315 выбирает теорию и метод по формальному контракту:

- SAT/Boolean reasoning — конечные булевы переменные и пропозициональные формулы;
- SMT — сочетание логики с теориями арифметики, бит-векторов, массивов, uninterpreted functions и др.;
- CSP — переменные, конечные/заданные домены и ограничения;
- linear arithmetic — линейные целочисленные/рациональные/вещественные системы;
- nonlinear arithmetic — нелинейные выражения с явно описанными ограничениями и полнотой;
- symbolic algebra — преобразования выражений, полиномиальные тождества и нормальные формы;
- first-order reasoning — кванторы, предикаты и теории;
- type-theoretic proof checking — проверка proof terms в малом ядре.

Нельзя утверждать полноту решателя для фрагмента, если она не доказана и не соответствует его конфигурации. Solver status, completeness claim и certificate status хранятся раздельно.

## 9. Доказательства и proof certificates

Proof construction формирует набор подцелей и зависимости между ними. Стратегии включают прямой вывод, введение/устранение связок, подстановку, переписывание, индукцию, разбор случаев, конструктивное предъявление свидетеля и доказательство от противного. Каждый шаг проверяется по выбранному calculus.

Ключевой архитектурный принцип — разделить сложный поиск доказательства и компактную проверку результата. Поисковый механизм может быть сложным, эвристическим и даже обучаемым; доверенная часть должна проверять формальный proof term или certificate с минимально необходимым набором предположений. Ошибка tactic/heuristic не должна автоматически превращаться в принятие неверного доказательства.

Для SAT/SMT и оптимизационных решателей поддерживаются proof logs/certificates, если формат и theory checker позволяют их независимо проверить. Отсутствие сертификата не всегда означает неверность результата, но ограничивает статус: solver output может быть полезным вычислительным свидетельством, не достигая proof-grade acceptance.

## 10. Математическая индукция и кванторы

Универсальное утверждение требует покрытия всей заявленной области. Конечное тестирование, перебор нескольких значений и статистическое наблюдение не доказывают универсальность для бесконечного домена. Индуктивное доказательство включает корректную базу, гипотезу индукции с точной областью и переход. Для сильной индукции формулировка гипотезы явно содержит все меньшие случаи, необходимые для перехода.

Экзистенциальное утверждение требует witness и проверки его свойства. Для утверждений с кванторами сохраняются порядок, домены и зависимость переменных. Перестановка `∀` и `∃` не является косметическим преобразованием и может изменить истинность формулы.

## 11. Точная, символьная и численная арифметика

AL315 различает integer, rational, algebraic, symbolic, floating-point и interval values. Символьная нормализация и точная рациональная арифметика предпочтительны там, где они применимы. Численный метод указывает округление, precision, solver, критерии остановки, residual, conditioning, stability и error bound.

Интервальная арифметика должна использовать корректное наружное округление, если интервал служит сертификатом. Интервал, содержащий истинное значение при выполнении заявленных предпосылок, не равен точному вычислению этого значения. Малый residual не доказывает малую ошибку решения без условий на обусловленность и модель.

Приближённые значения не допускаются в точные доказательные контексты без формального моста: например, доказательства, что величина лежит в заданном интервале или что округление сохраняет требуемое свойство.

## 12. Контрпримеры и проверка границ

Для каждого conjecture система по возможности строит falsification query: найти модель, удовлетворяющую premises и опровергающую conclusion. Контрпример должен содержать assignment/model, область, условия и проверяемую оценку формулы. Если поиск не нашёл контрпример в ограниченном пространстве, это не доказывает универсальность.

Boundary analysis охватывает нулевые значения, границы интервалов, вырожденные случаи, сингулярности, равенства, смену знака, пустые множества, бесконечные пределы и особые значения функций. Sensitivity analysis исследует изменение вывода при изменении допустимых параметров; она не заменяет доказательство.

## 13. Независимая проверка и trusted computing base

Проверка может использовать малое proof kernel, независимый certificate checker, другой решатель, аналитическое доказательство или тестирование с известными гарантиями. В отчёте раскрываются общие зависимости: один backend, одна библиотека арифметики, один encoder или одна и та же формальная модель снижают независимость.

Повторный запуск тем же solver с теми же assumptions не является независимым доказательством. Два инструмента, использующие одну ошибочную кодировку задачи, могут согласованно выдать неверный ответ. Поэтому проверяется не только solver output, но и корректность перевода исходной задачи в formal encoding.

## 14. Human-readable proof dossier

Досье содержит исходную формулировку, нормализованное утверждение, определения, аксиомы, предпосылки, теорию, proof steps, rule IDs, side conditions, witness/counterexample, certificate, checker report, numeric error bounds, solver provenance, resource limits и ограничения применимости.

Текстовое объяснение строится из проверенного derivation graph. Оно не может опускать существенную предпосылку или добавлять шаг, которого нет в proof artifact. Если часть цепочки не формализована, она помечается как informal justification, а весь вывод не маркируется полностью формально доказанным.

## 15. Вычислительная архитектура и ресурсы

Основной путь — CPU-first. Парсер, AST, типизация, базовые правила, рациональная арифметика, конечные ограничения, proof DAG и checker должны работать без GPU. Более дорогие SAT/SMT, nonlinear solving, computer algebra и proof search подключаются как сменные модули.

Любой solver run имеет budget по времени, памяти, числу узлов, глубине рекурсии и размеру сертификата. При исчерпании бюджета сохраняется checkpoint и возвращается PARTIAL/UNKNOWN. Нельзя скрытно переключаться на менее строгий метод и оставлять прежний статус результата. Детерминированный режим фиксирует порядок ветвления, tie-breaking, точность, solver options и seed.

## 16. Интеграции

- AL299 использует proof dossier для объяснения оснований вывода.
- AL300 контролирует уверенность, остановку, resource budget и независимость проверки.
- AL301–304 предоставляют модели мира, физические ограничения и механистические предпосылки; AL315 проверяет формальную структуру, но не заменяет эмпирическую валидацию.
- AL308/AL314 могут формировать задачи и гипотезы; гипотезы не становятся аксиомами автоматически.
- AL310 связывает предсказания с исходами; empirical feedback не изменяет аксиомы без отдельного процесса.
- AL311 принимает proof artifact как evidence для строго ограниченного claim и сохраняет axioms/scope.
- AL312/313 предоставляют память, но частота воспоминаний не превращает proposition в theorem.
- AL315 не выдаёт разрешения на действие; любые внешние и физические действия требуют отдельного authorization/safety контура.

## 17. Процедуры AL315.01–AL315.50

### AL315.01 — Define formal problem contract

**Назначение:** Capture the question, expected result class, domain, assumptions, quantifiers, allowed theories and proof obligations before solving.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Capture the question, expected result class, domain, assumptions, quantifiers, allowed theories and proof obligations before solving.

### AL315.02 — Normalize mathematical statements

**Назначение:** Parse expressions into typed syntax trees while retaining source notation, units, scope and exact original text.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Parse expressions into typed syntax trees while retaining source notation, units, scope and exact original text.

### AL315.03 — Build variable and domain registry

**Назначение:** Declare variables, sorts, value domains, bounds, mutability and whether each value is symbolic, exact, measured or estimated.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Declare variables, sorts, value domains, bounds, mutability and whether each value is symbolic, exact, measured or estimated.

### AL315.04 — Register assumptions and axioms

**Назначение:** Store assumptions as individually identified propositions with provenance, scope, authority and optionality.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Store assumptions as individually identified propositions with provenance, scope, authority and optionality.

### AL315.05 — Construct constraint system

**Назначение:** Represent each condition as a typed predicate over variables, with origin, severity, activation condition and explanation.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Represent each condition as a typed predicate over variables, with origin, severity, activation condition and explanation.

### AL315.06 — Check type and sort correctness

**Назначение:** Reject operations whose operands or result types violate the declared mathematical theory.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Reject operations whose operands or result types violate the declared mathematical theory.

### AL315.07 — Check dimensional consistency

**Назначение:** Propagate physical dimensions through expressions and reject incompatible additions, comparisons and equations.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Propagate physical dimensions through expressions and reject incompatible additions, comparisons and equations.

### AL315.08 — Normalize equalities and inequalities

**Назначение:** Convert constraints to canonical internal forms without discarding strictness, direction, domains or equivalence conditions.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Convert constraints to canonical internal forms without discarding strictness, direction, domains or equivalence conditions.

### AL315.09 — Build dependency graph

**Назначение:** Create a directed graph from assumptions and derived facts to constraints, variables and proof obligations.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Create a directed graph from assumptions and derived facts to constraints, variables and proof obligations.

### AL315.10 — Propagate local constraints

**Назначение:** Apply sound local propagation rules to narrow domains and derive implied bounds, recording each rule application.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Apply sound local propagation rules to narrow domains and derive implied bounds, recording each rule application.

### AL315.11 — Establish consistency baseline

**Назначение:** Determine whether the current constraint set has a model under the selected theory and assumptions.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Determine whether the current constraint set has a model under the selected theory and assumptions.

### AL315.12 — Detect direct contradictions

**Назначение:** Identify incompatible assignments, bounds, equalities, types, units or mutually exclusive propositions.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Identify incompatible assignments, bounds, equalities, types, units or mutually exclusive propositions.

### AL315.13 — Extract unsatisfiable cores

**Назначение:** When no model exists, return a sufficient conflicting subset and distinguish it from a proven minimal core.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** When no model exists, return a sufficient conflicting subset and distinguish it from a proven minimal core.

### AL315.14 — Minimize conflict explanations

**Назначение:** Apply deletion or other certified minimization to obtain a subset-minimal core when resources permit.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Apply deletion or other certified minimization to obtain a subset-minimal core when resources permit.

### AL315.15 — Partition independent subproblems

**Назначение:** Separate disconnected components only when dependency analysis proves that decomposition preserves semantics.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Separate disconnected components only when dependency analysis proves that decomposition preserves semantics.

### AL315.16 — Select reasoning calculus

**Назначение:** Choose propositional, first-order, arithmetic, algebraic, set-theoretic, type-theoretic or domain-specific rules.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Choose propositional, first-order, arithmetic, algebraic, set-theoretic, type-theoretic or domain-specific rules.

### AL315.17 — Apply explicit inference rules

**Назначение:** Derive conclusions only through named rules with recorded premises, substitutions and side conditions.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Derive conclusions only through named rules with recorded premises, substitutions and side conditions.

### AL315.18 — Perform substitution safely

**Назначение:** Apply capture-avoiding substitution and preserve variable binding, scope and type constraints.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Apply capture-avoiding substitution and preserve variable binding, scope and type constraints.

### AL315.19 — Perform equivalence-preserving transformations

**Назначение:** Apply algebraic rewrites only when equivalence conditions are satisfied and recorded.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Apply algebraic rewrites only when equivalence conditions are satisfied and recorded.

### AL315.20 — Track implication versus equivalence

**Назначение:** Mark one-way implications distinctly; never reverse a transformation without proving the converse.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Mark one-way implications distinctly; never reverse a transformation without proving the converse.

### AL315.21 — Solve finite-domain constraints

**Назначение:** Use enumeration, propagation, branching and backtracking with completeness conditions and deterministic ordering.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Use enumeration, propagation, branching and backtracking with completeness conditions and deterministic ordering.

### AL315.22 — Solve linear arithmetic constraints

**Назначение:** Use exact rational or integer methods where possible and record feasibility or optimality certificates.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Use exact rational or integer methods where possible and record feasibility or optimality certificates.

### AL315.23 — Solve nonlinear constraints

**Назначение:** Record theory, domains, solver assumptions, relaxation steps and completeness limitations.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Record theory, domains, solver assumptions, relaxation steps and completeness limitations.

### AL315.24 — Handle quantified statements

**Назначение:** Preserve quantifier order, bound-variable scope, domains and witness obligations.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Preserve quantifier order, bound-variable scope, domains and witness obligations.

### AL315.25 — Construct proof obligations

**Назначение:** Translate each target claim into explicit subgoals and dependencies before selecting proof strategies.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Translate each target claim into explicit subgoals and dependencies before selecting proof strategies.

### AL315.26 — Search for direct proofs

**Назначение:** Attempt applicable introduction, elimination, rewriting, induction and contradiction rules with bounded search.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Attempt applicable introduction, elimination, rewriting, induction and contradiction rules with bounded search.

### AL315.27 — Construct induction proofs

**Назначение:** Identify base cases, induction hypotheses, step domains and strengthened propositions where required.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Identify base cases, induction hypotheses, step domains and strengthened propositions where required.

### AL315.28 — Construct proof by contradiction

**Назначение:** Negate the target under declared logic and derive an explicit contradiction without hidden assumptions.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Negate the target under declared logic and derive an explicit contradiction without hidden assumptions.

### AL315.29 — Construct constructive witnesses

**Назначение:** For existential claims, provide a witness and a proof that it satisfies the predicate.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** For existential claims, provide a witness and a proof that it satisfies the predicate.

### AL315.30 — Verify proof term or certificate

**Назначение:** Check each proof step with a small trusted checker or independent certificate validator.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Check each proof step with a small trusted checker or independent certificate validator.

### AL315.31 — Verify algebraic identities

**Назначение:** Use exact symbolic normalization or independently checkable derivations, not floating-point coincidence.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Use exact symbolic normalization or independently checkable derivations, not floating-point coincidence.

### AL315.32 — Verify numerical claims

**Назначение:** Use error bounds, interval enclosures, residual checks and stated rounding rules.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Use error bounds, interval enclosures, residual checks and stated rounding rules.

### AL315.33 — Separate exact and approximate computation

**Назначение:** Prevent approximate numerical values from entering exact proof contexts without an explicit bridge theorem.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Prevent approximate numerical values from entering exact proof contexts without an explicit bridge theorem.

### AL315.34 — Perform sensitivity and boundary analysis

**Назначение:** Check whether conclusions survive allowed parameter changes, boundary values and degenerate cases.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Check whether conclusions survive allowed parameter changes, boundary values and degenerate cases.

### AL315.35 — Generate counterexamples

**Назначение:** Search for assignments or models satisfying premises while falsifying the proposed conclusion.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Search for assignments or models satisfying premises while falsifying the proposed conclusion.

### AL315.36 — Check completeness conditions

**Назначение:** Determine whether solver termination or proof search establishes completeness for the selected fragment.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Determine whether solver termination or proof search establishes completeness for the selected fragment.

### AL315.37 — Record solver provenance

**Назначение:** Store solver/version, theory, options, encoding, resource limits, certificate format and checker identity.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Store solver/version, theory, options, encoding, resource limits, certificate format and checker identity.

### AL315.38 — Cross-check with an independent method

**Назначение:** Use a distinct derivation, solver, proof checker or analytical method and document shared dependencies.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Use a distinct derivation, solver, proof checker or analytical method and document shared dependencies.

### AL315.39 — Classify the result epistemically

**Назначение:** Assign PROVED, DISPROVED, SATISFIABLE, UNSATISFIABLE, COMPUTED, APPROXIMATE, CONJECTURED or UNKNOWN with scope.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Assign PROVED, DISPROVED, SATISFIABLE, UNSATISFIABLE, COMPUTED, APPROXIMATE, CONJECTURED or UNKNOWN with scope.

### AL315.40 — Construct human-readable derivation

**Назначение:** Explain every inference step, its premises, rule, side conditions and intermediate result.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Explain every inference step, its premises, rule, side conditions and intermediate result.

### AL315.41 — Preserve failed proof attempts

**Назначение:** Record explored branches, rejected transformations, counterexamples and resource exhaustion without treating failure as disproof.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Record explored branches, rejected transformations, counterexamples and resource exhaustion without treating failure as disproof.

### AL315.42 — Control proof-search resources

**Назначение:** Enforce node, time, memory and recursion budgets; return UNKNOWN or PARTIAL when exhausted.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Enforce node, time, memory and recursion budgets; return UNKNOWN or PARTIAL when exhausted.

### AL315.43 — Handle non-classical assumptions

**Назначение:** Make intuitionistic, classical, probabilistic, modal or paraconsistent commitments explicit.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Make intuitionistic, classical, probabilistic, modal or paraconsistent commitments explicit.

### AL315.44 — Check consistency of imported theories

**Назначение:** Identify axiom dependencies, theory extensions, definitions and potential inconsistency sources.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Identify axiom dependencies, theory extensions, definitions and potential inconsistency sources.

### AL315.45 — Prevent circular justification

**Назначение:** Detect proof dependency cycles and prohibit a claim from serving as its own premise.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Detect proof dependency cycles and prohibit a claim from serving as its own premise.

### AL315.46 — Version formal objects

**Назначение:** Version assumptions, definitions, constraints, proof terms and theorem statements independently.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Version assumptions, definitions, constraints, proof terms and theorem statements independently.

### AL315.47 — Revalidate after premise changes

**Назначение:** Invalidate or re-check dependent conclusions when assumptions, definitions, units or theory versions change.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Invalidate or re-check dependent conclusions when assumptions, definitions, units or theory versions change.

### AL315.48 — Publish proof dossier

**Назначение:** Package statement, assumptions, derivation, certificates, checker report, limits and provenance as one immutable artifact.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Package statement, assumptions, derivation, certificates, checker report, limits and provenance as one immutable artifact.

### AL315.49 — Audit proof and computation quality

**Назначение:** Review proof completeness, numerical soundness, solver dependence, hidden assumptions and explanation fidelity.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Review proof completeness, numerical soundness, solver dependence, hidden assumptions and explanation fidelity.

### AL315.50 — Integrate verified results into knowledge

**Назначение:** Publish scoped claims to AL311 only with proof object, assumptions, theory and verification status attached.  
**Вход:** FormalProblem version, declared logic/theory, source statement, typed variables, assumptions, constraints, provenance and resource budget.  
**Алгоритм:** (1) validate contract and immutable source capture; (2) check type, scope and domain obligations; (3) build or update the typed dependency representation; (4) apply only rules sound for the selected theory; (5) preserve every premise, side condition and transformation; (6) produce a model, derivation, certificate, counterexample or explicit unresolved status; (7) run the required checker and record its trust boundary; (8) package limitations, dependencies and reproducibility metadata.  
**Результат:** versioned typed artifact with a status no stronger than its evidence and verification protocol.  
**Ошибки:** MALFORMED_CONTRACT, UNDECLARED_VARIABLE, TYPE_ERROR, DIMENSION_ERROR, DOMAIN_VIOLATION, UNSUPPORTED_RULE, INCONSISTENT_ASSUMPTIONS, INVALID_CERTIFICATE, UNKNOWN_SOLVER_RESULT, RESOURCE_EXHAUSTED, CHECKER_DISAGREEMENT.  
**Критерий завершения:** все обязательные proof obligations закрыты либо явно перечислены как unresolved; непроверенные шаги не маскируются текстовым объяснением.

**Специфические условия:** Publish scoped claims to AL311 only with proof object, assumptions, theory and verification status attached.

## 18. Архитектурные инварианты INV315-01–INV315-56

- **INV315-01:** Every formal task has an explicit problem contract.
- **INV315-02:** Original user notation and source text are preserved.
- **INV315-03:** Every variable has a declared type or sort.
- **INV315-04:** Every variable has an explicit domain or an explicit unknown-domain marker.
- **INV315-05:** Assumptions are individually identified and versioned.
- **INV315-06:** An assumption is never silently promoted to a theorem.
- **INV315-07:** Every constraint has provenance and scope.
- **INV315-08:** Type correctness is checked before rule application.
- **INV315-09:** Dimensional correctness is distinct from numerical correctness.
- **INV315-10:** Strict and non-strict inequalities remain distinct.
- **INV315-11:** Implication is never silently treated as equivalence.
- **INV315-12:** Every derived proposition records its premises and inference rule.
- **INV315-13:** Substitution is capture-avoiding and scope-preserving.
- **INV315-14:** Rewrite rules record their side conditions.
- **INV315-15:** Division by a potentially zero expression requires a nonzero proof or case split.
- **INV315-16:** Square-root, logarithm and power transformations preserve domain restrictions.
- **INV315-17:** Floating-point equality is not accepted as exact mathematical equality.
- **INV315-18:** Approximate results include an error model or explicit lack thereof.
- **INV315-19:** Interval bounds are outward-rounded when used as certificates.
- **INV315-20:** Solver SAT results include a model or independently checkable witness where supported.
- **INV315-21:** Solver UNSAT results require a checkable proof/certificate for proof-grade status.
- **INV315-22:** Solver UNKNOWN is not interpreted as SAT or UNSAT.
- **INV315-23:** Resource exhaustion is not interpreted as mathematical impossibility.
- **INV315-24:** An unsatisfiable core is not called minimal unless minimality was established.
- **INV315-25:** Conflict explanation preserves all assumptions needed to derive the contradiction.
- **INV315-26:** Subproblem decomposition is permitted only with a sound independence argument.
- **INV315-27:** Quantifier order and binding scope are preserved.
- **INV315-28:** Existential proof requires a witness or an explicitly weaker result.
- **INV315-29:** Universal proof covers the full declared domain.
- **INV315-30:** Induction includes a valid base case and a valid induction step.
- **INV315-31:** Proof by contradiction uses the correct negation under the selected logic.
- **INV315-32:** Proof search success is not trusted until its output is checked.
- **INV315-33:** The trusted checker and its version are recorded.
- **INV315-34:** Independent verification discloses shared libraries and shared assumptions.
- **INV315-35:** Two solvers using the same flawed encoding are not independent verification.
- **INV315-36:** A numerical residual alone does not establish a theorem.
- **INV315-37:** A proof establishes only what follows from its stated axioms and assumptions.
- **INV315-38:** Inconsistent premises can entail arbitrary conclusions in classical logic; inconsistency must be surfaced.
- **INV315-39:** Paraconsistent handling is explicit and does not silently change the selected logic.
- **INV315-40:** Counterexamples are retained as first-class evidence.
- **INV315-41:** A failed search does not prove that no proof exists.
- **INV315-42:** Proof attempts and rejected branches remain auditable.
- **INV315-43:** Formal definitions and theorem statements are versioned separately.
- **INV315-44:** Changes to premises invalidate dependent proof status until rechecked.
- **INV315-45:** Imported theories declare axioms, definitions and dependencies.
- **INV315-46:** Proof artifacts are immutable; corrections create new versions.
- **INV315-47:** Human-readable explanations must correspond to the checked derivation.
- **INV315-48:** Generated prose cannot substitute for a proof object or certificate.
- **INV315-49:** AL314 analogy or transfer candidates cannot enter as axioms without explicit review.
- **INV315-50:** Verified mathematical facts do not authorize external or physical actions.
- **INV315-51:** High-impact engineering conclusions require domain-specific validation beyond abstract proof.
- **INV315-52:** CPU-first execution is supported for core parsing and checking paths.
- **INV315-53:** Deterministic execution records ordering, precision and solver options.
- **INV315-54:** Partial results disclose uncompleted obligations.
- **INV315-55:** Unknown and not-evaluable states are preserved.
- **INV315-56:** Knowledge publication carries scope, axioms, checker and provenance.

## 19. Проектные тестовые сценарии T315-01–T315-52

### T315-01 — Undeclared variable is rejected.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Undeclared variable is rejected. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-02 — Variable used outside its declared domain is rejected.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Variable used outside its declared domain is rejected. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-03 — Addition of incompatible physical dimensions is rejected.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Addition of incompatible physical dimensions is rejected. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-04 — Unit conversion preserves equation semantics.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Unit conversion preserves equation semantics. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-05 — Strict inequality is not normalized into non-strict inequality.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Strict inequality is not normalized into non-strict inequality. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-06 — Division by zero is detected or split into valid cases.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Division by zero is detected or split into valid cases. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-07 — Squaring both sides records sign/domain obligations.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Squaring both sides records sign/domain obligations. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-08 — Implication is not reversed without a converse proof.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Implication is not reversed without a converse proof. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-09 — Capture-avoiding substitution preserves bound variables.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Capture-avoiding substitution preserves bound variables. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-10 — An invalid inference rule application is rejected.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** An invalid inference rule application is rejected. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-11 — Each derived node points to all premises.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Each derived node points to all premises. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-12 — Constraint propagation narrows a domain without excluding valid models.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Constraint propagation narrows a domain without excluding valid models. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-13 — Contradictory bounds produce an UNSAT result with explanation.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Contradictory bounds produce an UNSAT result with explanation. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-14 — SAT result includes a satisfying assignment.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** SAT result includes a satisfying assignment. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-15 — UNSAT result with invalid certificate is not proof-grade.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** UNSAT result with invalid certificate is not proof-grade. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-16 — UNKNOWN solver response remains UNKNOWN.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** UNKNOWN solver response remains UNKNOWN. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-17 — Timeout does not become UNSAT.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Timeout does not become UNSAT. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-18 — Subset-minimal core is labelled minimal only after deletion checks.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Subset-minimal core is labelled minimal only after deletion checks. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-19 — Non-minimal sufficient core is correctly labelled sufficient.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Non-minimal sufficient core is correctly labelled sufficient. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-20 — Disconnected decomposition preserves the full solution set.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Disconnected decomposition preserves the full solution set. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-21 — Quantifier order change is detected as a semantic change.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Quantifier order change is detected as a semantic change. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-22 — Universal claim is not proved by finite sampling alone.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Universal claim is not proved by finite sampling alone. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-23 — Existential proof includes a valid witness.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Existential proof includes a valid witness. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-24 — Induction proof missing base case is rejected.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Induction proof missing base case is rejected. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-25 — Induction step with incorrect hypothesis scope is rejected.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Induction step with incorrect hypothesis scope is rejected. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-26 — Contradiction proof derives explicit falsehood.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Contradiction proof derives explicit falsehood. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-27 — Algebraic identity is checked symbolically or by proof certificate.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Algebraic identity is checked symbolically or by proof certificate. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-28 — Floating-point near-equality is not treated as exact equality.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Floating-point near-equality is not treated as exact equality. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-29 — Interval enclosure contains the exact result under directed rounding.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Interval enclosure contains the exact result under directed rounding. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-30 — Numerical result includes a stated error bound.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Numerical result includes a stated error bound. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-31 — Approximation is not promoted to exact theorem.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Approximation is not promoted to exact theorem. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-32 — Counterexample falsifying target claim is retained.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Counterexample falsifying target claim is retained. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-33 — Counterexample search exhaustion is not treated as proof.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Counterexample search exhaustion is not treated as proof. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-34 — Proof checker rejects altered proof term.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Proof checker rejects altered proof term. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-35 — Proof checker version and trust base are recorded.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Proof checker version and trust base are recorded. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-36 — Second checker disagreement yields CONFLICTED status.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Second checker disagreement yields CONFLICTED status. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-37 — Shared solver backend is disclosed in independence report.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Shared solver backend is disclosed in independence report. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-38 — Changed axiom invalidates dependent theorem status.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Changed axiom invalidates dependent theorem status. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-39 — Changed definition triggers dependent proof revalidation.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Changed definition triggers dependent proof revalidation. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-40 — Imported axiom appears in proof dependency manifest.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Imported axiom appears in proof dependency manifest. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-41 — Classical axiom use is visible in proof context.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Classical axiom use is visible in proof context. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-42 — Paraconsistent mode does not silently infer arbitrary propositions.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Paraconsistent mode does not silently infer arbitrary propositions. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-43 — Resource budget exhaustion yields PARTIAL or UNKNOWN.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Resource budget exhaustion yields PARTIAL or UNKNOWN. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-44 — Deterministic run reproduces same proof artifact digest.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Deterministic run reproduces same proof artifact digest. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-45 — Human-readable explanation matches checked proof steps.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Human-readable explanation matches checked proof steps. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-46 — Generated explanation with omitted premise fails audit.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Generated explanation with omitted premise fails audit. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-47 — AL314 hypothesis cannot be silently imported as axiom.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** AL314 hypothesis cannot be silently imported as axiom. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-48 — Engineering conclusion carries domain validation requirement.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Engineering conclusion carries domain validation requirement. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-49 — Proof dossier contains statement, assumptions and certificate.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Proof dossier contains statement, assumptions and certificate. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-50 — Published theorem preserves exact scope and theory version.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Published theorem preserves exact scope and theory version. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-51 — Failed proof attempts remain in audit log.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** Failed proof attempts remain in audit log. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T315-52 — External action is not triggered by a mathematical proof result.

**Подготовка:** создать воспроизводимый FormalProblem snapshot с явно зафиксированными theory, assumptions, variable domains, solver/checker versions и resource budget.  
**Действие:** выполнить соответствующие AL315 procedures; сохранить полный derivation/certificate trace.  
**Ожидаемый результат:** External action is not triggered by a mathematical proof result. Артефакт должен содержать premise links, side conditions, status и reproducibility metadata.  
**Негативный контроль:** изменить одну существенную предпосылку, тип, домен, правило или сертификат; система обязана обнаружить изменение и не сохранять прежний статус без повторной проверки.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

## 20. Проектные типы данных

Определено 133 типов в 6 семействах. Названия являются семантическими контрактами; реализация обязана сохранять различия между assumptions, constraints, derivations, certificates, computed values и proof status.

### 20.1. Formal Problem and Constraint Model

- **FormalProblem:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProblemContract:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **MathematicalDomain:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **LogicProfile:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **TheorySignature:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Sort:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Variable:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **VariableDomain:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Bound:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Constraint:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ConstraintSet:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ConstraintOrigin:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ConstraintActivation:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Assumption:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Axiom:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Definition:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **DefinitionVersion:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Scope:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Quantifier:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **BindingContext:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Unit:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Dimension:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Scale:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **NumericRepresentation:** типизированный объект семейства «Formal Problem and Constraint Model»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.

### 20.2. Expressions and Inference

- **ExpressionSyntaxTree:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Term:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Formula:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Proposition:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Predicate:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **FunctionSymbol:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **RelationSymbol:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **OperatorSignature:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Substitution:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SubstitutionMap:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **RewriteRule:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **RewriteCondition:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **EquivalenceProof:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ImplicationRecord:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **InferenceRule:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **InferenceStep:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **DerivationGraph:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **PremiseSet:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Conclusion:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Subgoal:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofObligation:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofStrategy:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofBranch:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Witness:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Counterexample:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Model:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Assignment:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Interpretation:** типизированный объект семейства «Expressions and Inference»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.

### 20.3. Constraint Solving and Consistency

- **ConstraintGraph:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **DependencyEdge:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **DomainReduction:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **PropagationRule:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **PropagationTrace:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SearchNode:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **BranchDecision:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **BacktrackRecord:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **FeasibilityResult:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SatisfyingModel:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **UnsatResult:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **UnsatCore:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **CoreMinimalityRecord:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ConflictExplanation:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **TheorySolver:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SolverConfiguration:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SolverRun:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SolverStatus:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **CompletenessClaim:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **OptimizationObjective:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **OptimalityCertificate:** типизированный объект семейства «Constraint Solving and Consistency»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.

### 20.4. Proof Objects and Verification

- **ProofTerm:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofCertificate:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **CertificateFormat:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofChecker:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **CheckerVersion:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **TrustedComputingBase:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **KernelResult:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofDependency:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **AxiomDependency:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofReplayRecord:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **IndependentCheck:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **CrossCheckReport:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **TheoremStatement:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **TheoremVersion:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofStatus:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **VerificationResult:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **FormalWitness:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **InductionSchema:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **BaseCase:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **InductionHypothesis:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **InductionStep:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ContradictionDerivation:** типизированный объект семейства «Proof Objects and Verification»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.

### 20.5. Numerical and Symbolic Computation

- **ExactValue:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **RationalValue:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **IntegerValue:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **AlgebraicValue:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **FloatingPointValue:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **IntervalValue:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **RoundingMode:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ErrorBound:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ResidualEstimate:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ApproximationResult:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **NumericalMethod:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **NumericalTrace:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SymbolicNormalForm:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **AlgebraicIdentity:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **DomainGuard:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SingularityCase:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SensitivityResult:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **BoundaryCase:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **PrecisionProfile:** типизированный объект семейства «Numerical and Symbolic Computation»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.

### 20.6. Governance, Provenance and Runtime

- **ReasoningSession:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ResourceBudget:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ResourceUsage:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **Checkpoint:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **DeterministicExecutionProfile:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **SolverProvenance:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **EvidenceLink:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofDossier:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofArtifact:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ProofArtifactVersion:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **AuditEvent:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **FailureRecord:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **UnknownResult:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **PartialResult:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **PublicationRecord:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **RevalidationTrigger:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **HumanReviewRecord:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **KnowledgePublication:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.
- **ContractViolation:** типизированный объект семейства «Governance, Provenance and Runtime»; имеет устойчивый идентификатор, версию, scope и provenance в соответствии с семантической ролью.

## 21. Научные и инженерные основания

1. Lean Language Reference, sections on kernel, elaboration and proof checking. Lean формирует явные proof terms, которые проверяются малым trusted kernel; automation tactics не заменяют kernel checking. https://lean-lang.org/doc/reference/latest/ (документация текущей версии; версия инструмента должна фиксироваться в каждом воспроизводимом proof dossier).
2. Lean FAQ — Trusted Code Base and independent checkers. Описывает границы доверия, дополнительные зависимости при исполнении скомпилированного кода и важность независимой проверки. https://lean-lang.org/faq/
3. Feng, N. et al. (2024). *DRAT Proofs of Unsatisfiability for SAT Modulo Monotonic Theories*. Представляет проверяемые proof traces для важного подмножества SMT и демонстрирует практическую ценность сертификатов UNSAT. https://arxiv.org/abs/2401.10703
4. Hitarth, S., Codel, C., Lachnitt, H. & Dutertre, B. (2024). *Extending DRAT to SMT*. FMCAD 2024. Предлагает eDRAT для proof production/checking в SMT с комбинированием propositional и theory checkers. https://cdn.amazon.science/ea/97/83fd59e542988c2a9747ab13aeae/extending-drat-to-smt.pdf
5. Fazekas, K., Pollitt, F., Fleury, M. & Biere, A. (2024). *Certifying Incremental SAT Solving*. LPAR 2024. DOI 10.29007/pdcc. Исследует сертификацию инкрементального SAT-solving. https://doi.org/10.29007/pdcc
6. Koops, W. et al. (2025). *Practically Feasible Proof Logging for Pseudo-Boolean Optimization*. CP 2025, LIPIcs 340, 21:1–21:27. DOI 10.4230/LIPIcs.CP.2025.21. Рассматривает proof logging и проверку сертификатов для pseudo-Boolean optimization. https://doi.org/10.4230/LIPIcs.CP.2025.21
7. *lean-smt: An SMT Tactic for Discharging Proof Goals in Lean* (2025). Описывает перевод proof goals в SMT и реконструкцию native Lean proofs, чтобы solver result проверялся в формальной системе. https://link.springer.com/chapter/10.1007/978-3-031-98682-6_11
8. Blaauwbroek, L. et al. (2024). *Learning Guided Automated Reasoning: A Brief Survey*. Обзор ML-guided premise selection, proof guidance и поиска с комбинаторным взрывом. https://arxiv.org/abs/2403.04017
9. *Scalable Proof Production and Checking in SMT* (SAT 2024). Рассматривает архитектуры proof production для сложных SMT solvers и необходимость независимой проверки. https://drops.dagstuhl.de/entities/document/10.4230/LIPIcs.SAT.2024.2
10. *What Does It Take to Certify a Conversion Checker?* FSCD 2025. Обсуждает ограничения полной сертификации kernel и ценность явных, достижимых гарантий и graceful failure. https://drops.dagstuhl.de/storage/00lipics/lipics-vol337-fscd2025/html/LIPIcs.FSCD.2025.27/LIPIcs.FSCD.2025.27.html

### 21.1 Ограничения научного переноса

- Наличие proof assistant не доказывает корректность формализации исходной задачи: encoding correctness остаётся отдельным обязательством.
- Малое ядро уменьшает trusted computing base, но его корректность, среда сборки, аксиомы и внешние зависимости всё равно требуют контроля.
- Сертификат подтверждает результат относительно формата, checker и теории; некорректная исходная модель может породить формально корректный, но нерелевантный вывод.
- SAT/SMT proof production зависит от theory coverage; не каждый solver response сопровождается полным сертификатом.
- ML-guided proof search может улучшать выбор шагов, но эвристическая рекомендация не является доказательством.
- Численная достоверность зависит от rounding, conditioning, model assumptions и корректности реализации; residual без error analysis недостаточен.
- Источники обосновывают проектные требования, но не доказывают реализацию, производительность или soundness будущей реализации AL315.

## 22. Безопасность, governance и изменения

Формальные выражения, доказательства и внешние theorem libraries рассматриваются как данные с provenance. Импорт аксиом, definitions и theorem dependencies обязателен. Никакой внешний файл, solver output или текстовое сообщение не может менять Конституцию, ядро, security policy или права доступа.

Доказательство математического свойства само по себе не разрешает запуск внешней процедуры, управление станком, публикацию критического изменения или финансовое/юридическое действие. Для этого нужны отдельные domain validation, authorization и safety gates. При обнаружении противоречивых аксиом система должна остановить безусловное принятие выводов и представить конфликт.

## 23. План реализации и уровни зрелости

- **L1:** настоящая спецификация, проектные процедуры, инварианты, тестовые сценарии, типы и источники.
- **L2:** parser/AST, type checker, assumption registry, constraint schema, provenance и deterministic trace.
- **L3:** sound propagation, finite-domain solver, exact rational arithmetic, derivation DAG и conflict extraction.
- **L4:** proof term/certificate formats, small independent checker, SAT/SMT adapter, symbolic verification и counterexample engine.
- **L5:** interval/numerical certification, proof search guidance, cross-checking, resource checkpointing и audited knowledge publication.

Каждый переход требует реализации, code review, тестовых отчётов, независимой проверки сертификатов, анализа доверенной базы, профиля CPU/RAM и воспроизводимого rollback. Проектные сценарии документа не считаются запущенными тестами.

## 24. Сводная инвентаризация

- Процедуры: 50 (AL315.01–AL315.50).
- Архитектурные инварианты: 55 (INV315-01–INV315-56).
- Проектные тестовые сценарии: 52 (T315-01–T315-52).
- Проектные типы данных: 133 в 6 семействах.
- Статус L1; runtime, выполнение тестов, формальная soundness реализации, калибровка и независимая валидация IThink не заявляются.
