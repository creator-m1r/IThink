# AL-AR04-201 — Межмировые инварианты, симметрии, перенос закономерностей и границы режимов

**Идентификатор:** AL-AR04-201  
**Версия:** 1.1  
**Область:** 4D World Models / World Matrices / Invariant Discovery / Symmetry / Regime Transfer  
**Уровень:** L1 — архитектурно-алгоритмическая спецификация  
**Статус:** спецификация; реализация, исполнение тестов, экспериментальное подтверждение и независимая репликация не заявляются.  
**Правило полноты:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Связанные документы:** AL-120, AL-133, AL-163, AL-168, AL-190, AL-193, AL-194, AL-195, AL-196, AL-199, AL-200.

---

## 1. Назначение

AL-201 задаёт процедуру обнаружения и проверки закономерностей, которые сохраняются при контролируемом преобразовании одной матрицы мира в другую.

Матрицы AL-199 могут отличаться:
- численными значениями параметров;
- начальными и граничными условиями;
- температурой, давлением, составом и состоянием среды;
- геометрией, масштабом и временным диапазоном;
- модельными коэффициентами;
- структурой уравнений или набором действующих механизмов;
- способом наблюдения и измерения;
- формой представления и координатной системой.

AL-201 проверяет, какие отношения остаются неизменными, какие преобразуются по известному правилу, какие существуют только в ограниченном режиме, а какие исчезают при смене условий.

**Главная задача:** научить IThink отличать:
1. фундаментальную или структурную закономерность, поддержанную независимыми проверками;
2. математическую симметрию конкретной модели;
3. инвариант внутри ограниченного семейства миров;
4. приблизительную закономерность в заданном диапазоне;
5. безразмерное отношение, сохраняющееся при масштабировании;
6. случайное совпадение на исследованной выборке;
7. артефакт модели, данных, метода измерения или выбранного представления.

AL-201 не объявляет найденную закономерность универсальным законом природы только потому, что она сохранилась во множестве сгенерированных миров. Если матрицы используют одну и ту же ошибочную модель, согласие между ними может быть полностью зависимым.

## 2. Отличие от существующих алгоритмов

- AL-133 строит абстракции и ищет инварианты между конкретными объектами и структурами.
- AL-163 и AL-168 управляют аналогическим и причинно-композиционным переносом между доменами.
- AL-195 ищет общие принципы в разных предметных областях и проверяет независимые свидетельства.
- AL-199 задаёт матрицы миров и виртуально-лабораторный перенос.
- AL-200 выбирает наиболее информативные вычислительные и физические эксперименты.

AL-201 решает более узкую задачу: **проверяет устойчивость кандидата закономерности по отношению к явно заданным преобразованиям пространства миров**, включая поиск симметрий, инвариантов, эквивариантных отношений, режимов применимости и границ, после которых перенос перестаёт работать.

Он не заменяет перечисленные алгоритмы и не должен повторно выполнять их общие функции.

## 3. Термины

### 3.1. Матрица мира

WorldMatrix — версионируемая модель конкретного сценария с определёнными уравнениями, параметрами, состояниями, ограничениями, единицами, источниками и областью валидности.

### 3.2. Преобразование мира

WorldTransformation — типизированное преобразование, переводящее допустимую конфигурацию мира в другую конфигурацию. Преобразование может менять значения параметров, координаты, масштаб, граничные условия или структуру модели.

Преобразование должно быть определено явно. Нельзя считать два мира связанными симметрией только потому, что они визуально похожи.

### 3.3. Инвариант

Инвариант — определённая величина, отношение, структура или свойство, сохраняющееся при заданном классе преобразований и в указанной области.

Формально для отображения состояния T и величины I:
`I(T(x)) = I(x)`
в пределах заданной точности и условий.

### 3.4. Эквивариантность

Свойство не обязано оставаться численно неизменным. Оно может преобразовываться согласованным образом:
`F(T_X(x)) = T_Y(F(x))`.

Например, координаты вектора меняются при повороте, но сам закон преобразования вектора сохраняется. Эквивариантность нельзя ошибочно классифицировать как нарушение инвариантности.

### 3.5. Ковариантность и форма закона

В зависимости от предметной области термины «ковариантность», «эквивариантность» и «инвариантность» имеют точные математические определения. IThink обязан хранить выбранное определение и не смешивать их как синонимы.

### 3.6. Область применимости

ValidityDomain — множество состояний, параметров, режимов, масштабов и условий, в котором утверждение прошло проверки. Граница domain не считается известной, если проверены только несколько разрозненных точек.

### 3.7. Режим системы

Regime — область поведения, в которой сохраняется определённый набор динамических свойств. Между режимами могут находиться переходы, бифуркации, фазовые переходы, пороги устойчивости или области, где классификация пока неизвестна.

## 4. Архитектурная позиция

Компоненты:
1. WorldTransformation Registry.
2. WorldFamily Registry.
3. Invariant Candidate Registry.
4. Symmetry and Equivariance Analyzer.
5. Dimensional Structure Analyzer.
6. Regime Map Builder.
7. Validity Boundary Estimator.
8. Counterexample Generator.
9. Independent World Split Manager.
10. Cross-World Evidence Ledger.
11. Transformation Applicability Validator.
12. Invariant Stability Evaluator.
13. Transfer Qualification Gate.
14. World Family Audit Log.

Все компоненты принадлежат одной Cognitive Identity. Они не образуют независимые личности или автономные цели.

## 5. Формальный контракт

### 5.1. WorldFamilyContract

Обязательные поля:
- family_id;
- baseline_world_id;
- member_world_ids;
- transformation_set_ids;
- shared_model_components;
- varying_model_components;
- varying_parameter_ids;
- fixed_assumptions;
- observation_schema;
- units_and_dimensions;
- target_invariant_candidates;
- target_regimes;
- expected_validity_scope;
- independent_split_policy;
- uncertainty_policy;
- resource_budget;
- provenance;
- version.

### 5.2. WorldTransformation

- transformation_id;
- source_world_id;
- target_world_id;
- transformation_type;
- mathematical_definition;
- parameter_mapping;
- state_mapping;
- coordinate_mapping;
- unit_mapping;
- preserved_quantities;
- expected_equivariance;
- constraints;
- invertibility_status;
- composition_rules;
- provenance;
- validity_scope.

Типы преобразований:
- COORDINATE_CHANGE;
- TRANSLATION;
- ROTATION;
- REFLECTION;
- SCALE_TRANSFORMATION;
- TIME_RESCALE;
- PARAMETER_PERTURBATION;
- INITIAL_CONDITION_CHANGE;
- BOUNDARY_CONDITION_CHANGE;
- ENVIRONMENT_CHANGE;
- MATERIAL_SUBSTITUTION;
- MODEL_TERM_ADDITION;
- MODEL_TERM_REMOVAL;
- MODEL_FORM_CHANGE;
- OBSERVATION_TRANSFORMATION;
- DIMENSIONAL_RESCALING;
- COMPOSITE_TRANSFORMATION;
- UNKNOWN_TRANSFORMATION.

### 5.3. InvariantCandidate

- invariant_id;
- formal_expression;
- semantic_description;
- mathematical_type;
- units;
- dimensional_signature;
- source_worlds;
- tested_transformations;
- expected_relation;
- observed_relation;
- tolerance_model;
- uncertainty;
- counterexamples;
- validity_domain;
- regime_ids;
- evidence_independence;
- alternative_explanations;
- status;
- provenance.

Статусы:
CANDIDATE, FORMALLY_DERIVED_WITHIN_MODEL, COMPUTATIONALLY_SUPPORTED, EMPIRICALLY_SUPPORTED_IN_SCOPE, APPROXIMATE_INVARIANT, EQUIVARIANT_RELATION, REGIME_CONDITIONAL, COUNTEREXAMPLE_FOUND, MODEL_DEPENDENT, UNIDENTIFIED, REFUTED_IN_SCOPE, INDEPENDENTLY_REPLICATED.

Ни один статус не означает «универсальный закон природы» автоматически.

## 6. Классы закономерностей

IThink должен классифицировать найденное свойство по нескольким независимым осям.

### 6.1. По математическому поведению
- exact invariant;
- approximate invariant;
- equivariant relation;
- covariant relation;
- conserved quantity;
- monotonic relation;
- scaling law;
- dimensionless relation;
- topological invariant;
- statistical regularity;
- regime-conditional relation;
- emergent aggregate property.

### 6.2. По происхождению
- analytically derived;
- derived from model equations;
- numerically observed;
- inferred from synthetic data;
- inferred from historical observations;
- independently measured;
- externally replicated.

### 6.3. По зависимости
- independent evidence across model families;
- shared-equation evidence;
- shared-code evidence;
- shared-data evidence;
- shared-calibration evidence;
- shared-assumption evidence;
- unknown dependency.

Согласие миров с общим решателем, одинаковой калибровкой или одинаковым исходным набором данных не считается полностью независимым подтверждением.

## 7. Размерностная структура и безразмерные отношения

При изменении масштаба IThink должен проверять физические размерности, единицы и допустимые преобразования.

Безразмерные комбинации могут помогать сопоставлять разные масштабы и установки. Примеры: Reynolds, Mach, Prandtl, Grashof, Rayleigh, Nusselt, Péclet, Knudsen, Damköhler, Froude, Weber. Выбор числа зависит от уравнений, геометрии, граничных условий и доминирующих механизмов.

Совпадение одного безразмерного критерия не доказывает динамическое подобие. Нужно установить, какие члены уравнений доминируют, какие параметры сохранены и какие эффекты потеряны.

IThink не должен механически переносить известный список критериев в неподходящую область. Сначала анализируется размерностная структура конкретной модели.

## 8. Поиск симметрий и преобразований

Проверка должна включать:
- наличие тождественного преобразования;
- композицию преобразований;
- обратимость там, где она предполагается;
- замкнутость семейства преобразований;
- сохранение выбранной структуры;
- численную точность;
- область действия;
- нарушение симметрии внешними условиями.

Если набор преобразований образует группу, это проверяется по аксиомам. Если структура является полугруппой, моноидом, частичным действием или вообще не имеет алгебраической структуры группы, это должно быть указано явно.

Система не должна насильно объявлять группу там, где отсутствуют обратимость или замкнутость.

## 9. Режимы и границы применимости

Инвариант может действовать только в одном режиме. При изменении параметра возможны:
- плавное ухудшение точности;
- потеря устойчивости;
- переход к другому аттрактору;
- бифуркация;
- фазовый переход;
- появление нового доминирующего механизма;
- нарушение допущения непрерывности;
- смена размерностно доминирующих членов;
- выход за область применимости измерительного прибора;
- численная неустойчивость модели.

AL-201 хранит режимы отдельно. Если обнаружен переход, прежний инвариант не уничтожается: он получает ограниченную область действия и связь с новым режимом.

## 10. Алгоритмы AL-201-A01 — AL-201-A40

### AL-201-A01. Построение семейства миров
Сформировать WorldFamilyContract из матриц AL-199. Проверить, какие свойства общие, какие параметры изменены, какие уравнения и источники общие. Не считать семейство независимым только из-за разных идентификаторов.

### AL-201-A02. Нормализация конфигураций
Привести единицы, координаты, соглашения о знаках, временные шкалы и определения величин к совместимому формату. Исходные данные сохранить без изменений.

### AL-201-A03. Регистрация преобразования
Для каждой пары миров задать явное преобразование и область допустимости. Если отображение не определено, связь помечается UNKNOWN_MAPPING.

### AL-201-A04. Проверка корректности преобразования
Проверить размерности, типы, ограничения, обратимость, композицию и сохранение допустимых состояний. Невалидное преобразование не используется для вывода об инварианте.

### AL-201-A05. Выделение кандидатов закономерностей
Извлечь из уравнений, траекторий, графов причинности, таблиц и измерений кандидаты величин, отношений, структур и операторов. Каждый кандидат связывается с исходными фрагментами и вычислениями.

### AL-201-A06. Проверка тождественного преобразования
Установить baseline: преобразование без изменения мира должно сохранять ожидаемые значения в пределах численной точности и uncertainty.

### AL-201-A07. Поиск точных инвариантов
Проверить аналитически, сохраняется ли выражение при заданном классе преобразований. Различать доказательство в рамках модели и утверждение о реальной физической системе.

### AL-201-A08. Поиск приближённых инвариантов
Оценить отклонение от сохранения с заданной метрикой, uncertainty и допуском. Указать, является ли погрешность численной, измерительной или структурной.

### AL-201-A09. Поиск эквивариантных отношений
Найти согласованное преобразование входа и выхода, при котором функция/структура меняется предсказуемым образом. Не требовать численного равенства, если математически ожидается эквивариантность.

### AL-201-A10. Обнаружение симметрий
Проверить трансляции, вращения, отражения, перестановки, масштабирование и нетривиальные преобразования, если они допустимы в модели. Не предполагать, что все симметрии существуют в реальном объекте.

### AL-201-A11. Проверка групповых свойств
Для предполагаемого семейства симметрий проверить identity, closure, inverse и associativity. Если свойства не выполняются, сохранить фактическую алгебраическую структуру без принудительного исправления.

### AL-201-A12. Поиск сохраняемых величин
Проверить кандидаты на сохранение энергии, импульса, массы, заряда, вероятности, топологических характеристик или других предметно-специфичных величин. Не применять закон сохранения вне условий его вывода.

### AL-201-A13. Размерностный анализ
Построить матрицу размерностей, проверить согласованность уравнений и выявить безразмерные группы. Любое несовпадение размерностей фиксировать как ошибку модели или преобразования.

### AL-201-A14. Поиск масштабных закономерностей
Проверить степенные, логарифмические и иные зависимости от масштаба. Оценивать доверительный диапазон показателя и альтернативные функциональные формы.

### AL-201-A15. Проверка безразмерного подобия
Сравнить релевантные безразмерные группы и структуру доминирующих уравнений. Совпадение части групп не объявлять полным подобием, если другие существенные эффекты различаются.

### AL-201-A16. Разделение параметров и механизмов
Выделить параметры, меняющие только интенсивность механизма, и параметры, меняющие сам механизм или структуру модели. Проверить, не маскирует ли одинаковый выход разные причины.

### AL-201-A17. Построение карты режимов
Классифицировать области пространства параметров по устойчивым типам поведения. Сохранять неопределённые области отдельно, не заполнять их интерполяцией без проверки.

### AL-201-A18. Поиск границ режимов
Выявить области резкого изменения поведения, устойчивости, периодичности, фазового состояния или структуры решения. Использовать AL-200 для выбора информативных точек около предполагаемых границ.

### AL-201-A19. Проверка бифуркаций и критических переходов
Для динамических систем исследовать кандидаты на saddle-node, Hopf и другие переходы, применимые к модели. Фиксировать метод обнаружения, предположения и неопределённость положения перехода.

### AL-201-A20. Проверка инварианта по обе стороны границы
Сравнить кандидата до, около и после предполагаемого перехода. Классифицировать его как сохраняющийся, нарушающийся, изменяющий форму или пока неидентифицируемый.

### AL-201-A21. Генерация контрпримеров
Искать допустимые конфигурации, где предполагаемый инвариант нарушается. Сохранять минимальный контрпример и проверять, не вызван ли он ошибкой solver или некорректным преобразованием.

### AL-201-A22. Минимизация контрпримера
Сократить число изменённых параметров и сложность конфигурации, сохранив нарушение. Это помогает определить условие, ответственное за предел применимости.

### AL-201-A23. Поиск скрытых условий
Сформировать гипотезы о недостающих условиях: симметрия среды, изоляция системы, стационарность, линейность, однородность, отсутствие диссипации или иные предпосылки. Каждая гипотеза проверяется отдельно.

### AL-201-A24. Проверка зависимости от наблюдателя
Проверить, не является ли закономерность артефактом системы координат, выбора сенсора, способа агрегации, частоты дискретизации или метода реконструкции.

### AL-201-A25. Проверка независимости семейств моделей
Повторить анализ на моделях с различными уравнениями, численными методами, реализациями и происхождением данных. Сохранять общие зависимости, не выдавая согласие за независимую репликацию.

### AL-201-A26. Разделение общих и специфичных членов
Для параметризованных динамических моделей разделить кандидаты на инвариантную часть и компоненты, зависящие от среды. Не считать разложение единственным, если существует несколько эквивалентных представлений.

### AL-201-A27. Проверка структурного переноса
Перенести формальную структуру отношения в новый мир, подставить типизированные величины и проверить контракты. Не переносить физический смысл только по совпадению синтаксиса.

### AL-201-A28. Проверка переноса на невиданные условия
Отложить целые режимы, диапазоны параметров, масштабы или семейства конфигураций. Проверять обобщение на holdout мирах, которые не использовались для выбора инварианта.

### AL-201-A29. Проверка внешнего домена
Проверить принцип на другой предметной области только при наличии обоснованного отображения понятий и единиц. Разделять общий математический шаблон и одинаковый физический механизм.

### AL-201-A30. Оценка устойчивости к шуму
Изменять допустимый уровень шума, погрешности и пропусков. Оценивать, насколько классификация инварианта зависит от измерительной системы и предобработки.

### AL-201-A31. Оценка чувствительности
Измерить чувствительность кандидата к параметрам, сетке, шагу времени, solver, начальному состоянию и граничным условиям. Отделить физическую чувствительность от численной.

### AL-201-A32. Обнаружение ложного инварианта
Проверить, не возникает ли сохранение из-за слишком узкого диапазона, коррелированных параметров, малого числа точек, общего источника данных, общей ошибки модели или подгонки к benchmark.

### AL-201-A33. Классификация статуса доказательства
Назначить статус по уровню: формальный вывод в модели, вычислительная поддержка, независимые симуляции, эмпирическое подтверждение в диапазоне, внешняя репликация. Не повышать статус автоматически.

### AL-201-A34. Построение паспорта применимости
Сформировать ValidityDomain: параметры, диапазоны, режимы, геометрия, масштаб, тип материала, среда, точность, ограничения и контрпримеры.

### AL-201-A35. Сравнение матриц применимости
Сопоставить паспорта нескольких миров и показать, где области перекрываются, расходятся или остаются неизвестными. Не заполнять пробелы как доказанные.

### AL-201-A36. Выбор следующего различающего мира
Передать кандидаты в AL-200, чтобы выбрать виртуальный или лабораторный эксперимент, максимально различающий альтернативы о сохранении закономерности.

### AL-201-A37. Обновление графа знаний
Связать инвариант, преобразования, миры, режимы, доказательства, контрпримеры и условия. История утверждений неизменяема; новые данные создают новые версии и связи.

### AL-201-A38. Объяснение нарушения закономерности
Построить конкурирующие объяснения: переход режима, новый механизм, нарушение предпосылки, измерительный артефакт, численная ошибка, недостаточность модели. Не выбирать объяснение без различающего теста.

### AL-201-A39. Межмировое повторное применение
Найти новые задачи, где проверенный принцип может быть полезен, но сначала создать TransferCandidate и прогнать его через независимую валидацию и область применимости.

### AL-201-A40. Рекурсивное расширение библиотеки закономерностей
На основе проверенных преобразований генерировать новые семейства миров и кандидаты инвариантов. Расширение словаря не должно менять safety policy, полномочия, доверенные знания или production runtime.

## 11. Жизненный цикл кандидата инварианта

1. OBSERVED — замечено повторяющееся отношение.
2. FORMALIZED — определены выражение, типы, единицы и преобразования.
3. MODEL_CHECKED — проверено внутри исходной модели.
4. COUNTEREXAMPLE_SEARCHED — выполнен целенаправленный поиск нарушения.
5. REGIME_SCOPED — установлена область режима и границы.
6. HOLDOUT_TESTED — проверено на отложенных мирах.
7. INDEPENDENT_MODEL_TESTED — проверено на независимой реализации/семействе модели.
8. EMPIRICALLY_SUPPORTED — есть измерительная поддержка в конкретной области.
9. INDEPENDENTLY_REPLICATED — получена независимая репликация.
10. LIMITED_TRANSFER_APPROVED — разрешён перенос только в указанный диапазон.
11. SUSPENDED — новые данные ставят статус под сомнение.
12. REFUTED_IN_SCOPE — найден надёжный контрпример в заявленной области.
13. RETIRED — кандидат больше не используется, история сохранена.

Нельзя пропускать уровни только на основании большого числа симуляций.

## 12. Инварианты архитектуры и запреты

1. Инвариант всегда задаётся относительно конкретного класса преобразований.
2. Сохранение на конечной выборке не доказывает универсальность.
3. Exact и approximate invariants хранятся раздельно.
4. Invariance и equivariance не смешиваются.
5. Модельная симметрия не доказывает симметрию физического объекта.
6. Неизвестная область не считается подтверждённой.
7. Размерностная согласованность необходима для физического уравнения, но сама по себе не доказывает его истинность.
8. Совпадение одного безразмерного критерия не доказывает полного подобия.
9. Общие ошибки моделей не дают независимого подтверждения.
10. Общий датасет не считается независимыми свидетельствами.
11. Контрпримеры сохраняются.
12. Нельзя отбрасывать контрпример как выброс без отдельного обоснования.
13. Параметрические изменения не смешиваются со сменой механизма.
14. Граница режима не интерполируется как доказанный факт.
15. Бифуркация в модели не объявляется физически наблюдаемой без измерения.
16. Статус доказательства нельзя повысить по числу синтетических миров.
17. Доказательство внутри модели не является доказательством истинности модели.
18. Неизвестные единицы и размерности блокируют физическую интерпретацию.
19. Изменение координат не должно менять физическое утверждение, если оно корректно сформулировано как координатно-независимое.
20. Ошибки численного метода отделяются от физических эффектов.
21. Данные holdout не используются при подборе выражения.
22. Множественные проверки и адаптивный отбор учитываются.
23. Область применимости сопровождает каждое принятое отношение.
24. Перенос в другой домен требует отображения понятий и механизмов.
25. Аналогия не превращается в тождество.
26. Кандидат не получает полномочий управлять реальной установкой.
27. Лабораторная проверка требует отдельного допуска и безопасного протокола.
28. История изменения гипотез и статусов не стирается.
29. Новая закономерность не переписывает задним числом исходные прогнозы.
30. Все вычисления должны иметь воспроизводимые версии, конфигурации и provenance.
31. Алгоритм не утверждает, что перебрал все возможные миры, если поиск был ограничен бюджетом.
32. Одна Cognitive Identity сохраняет общую память и ответственность за контекст.
33. Неизвестная физическая константа не объявляется изменяемой на основании виртуальной матрицы.
34. Модельная эквивалентность не означает одинаковый физический механизм.
35. При недостатке данных система обязана допускать UNKNOWN и ABSTAIN.

## 13. Экспериментальная программа

### 13.1. Формальные тесты
- инвариант сохраняется при заданной группе преобразований;
- эквивариантное отображение ошибочно не классифицируется как нарушение;
- не-групповое семейство преобразований не объявляется группой;
- некорректные единицы блокируют физическую интерпретацию;
- контрпример минимизируется с сохранением нарушения.

### 13.2. Динамические системы
- гармонический осциллятор с преобразованием масштаба;
- затухающий и вынуждаемый осциллятор;
- система с известным сохраняемым интегралом;
- система, где добавление диссипации разрушает прежний инвариант;
- система с бифуркацией и сменой режима;
- система с шумом и частичными наблюдениями.

### 13.3. Перенос на невиданные условия
- holdout параметрические диапазоны;
- holdout граничные условия;
- holdout геометрия;
- holdout масштаб;
- holdout модельная структура;
- независимый solver;
- независимая реализация;
- отдельный физический эксперимент, если применимо.

### 13.4. Ложные инварианты
- узкий диапазон параметров создаёт ложное впечатление сохранения;
- две переменные меняются совместно и маскируют причинную зависимость;
- коррелированные ошибки нескольких моделей;
- общий источник измерений;
- подгонка к тестовой выборке;
- визуальное сходство при разных механизмах;
- совпадение безразмерного критерия при различии других важных групп.

### 13.5. Критерии прохождения
- 100% кандидатов имеют формальное определение преобразования и размерностный контракт, если он применим;
- все инварианты имеют область действия и допуски;
- exact/approximate/equivariant статусы различаются;
- все контрпримеры сохранены и доступны;
- holdout миры не использовались при подборе;
- независимость доказательств явно оценена;
- режимы и неизвестные границы не схлопываются;
- перенос на новый домен требует отдельного допуска.

## 14. Метрики

- Invariant Discovery Precision;
- Invariant Recall on Known Synthetic Systems;
- False Invariant Rate;
- Equivariance Classification Accuracy;
- Transformation Validity Rate;
- Dimensional Consistency Rate;
- Scaling Relation Error;
- Regime Boundary Localization Error;
- Counterexample Discovery Rate;
- Counterexample Minimization Quality;
- Holdout World Transfer Accuracy;
- Independent Model Agreement;
- Evidence Independence Score;
- Validity Domain Coverage;
- OOD Abstention Accuracy;
- Model-Form Sensitivity;
- Numerical Robustness;
- Measurement Robustness;
- Transfer Scope Violation Rate;
- Reproducibility Rate;
- Cost per Independently Supported Invariant.

Метрики публикуются с точными определениями, выборками, диапазонами, знаменателями и ограничениями. Нельзя оптимизировать только recall ценой резкого роста ложных инвариантов.

## 15. CPU-first реализация M0–M9

### M0 — типизированные преобразования
WorldTransformation schema, размерности, единицы и базовые validators.

### M1 — семейства миров
WorldFamily Registry, immutable baseline, общий/изменённый компонент, hash конфигураций.

### M2 — тестовый набор известных симметрий
Трансляция, поворот, отражение, масштабирование и контрпримеры, где симметрия нарушена.

### M3 — кандидат инварианта
Symbolic expression, evaluator, tolerance model и формальная запись области.

### M4 — проверка инвариантности и эквивариантности
CPU-only pipeline для типизированных преобразований и формальных/численных тестов.

### M5 — размерностный анализ
Матрица размерностей, проверка единиц, автоматический поиск допустимых безразмерных комбинаций для ограниченного набора переменных.

### M6 — карта режимов
Синтетические динамические системы, классификатор режима и локализация переходов.

### M7 — контрпримеры и holdout
Генерация нарушающих конфигураций, независимое разбиение миров и запрет утечки.

### M8 — независимые модели
Сравнение различных solver/model forms и оценка зависимости доказательств.

### M9 — интеграция с AL-199/200 и Evidence Ledger
Планирование новых виртуальных/лабораторных проверок через AL-200; физическое исполнение только после отдельного review.

## 16. Интеграция

- AL-199 предоставляет матрицы миров и параметры преобразований.
- AL-200 выбирает различающие проверки и распределяет вычислительный/лабораторный бюджет.
- AL-190 предоставляет переходные модели и прогнозы.
- AL-193 хранит конкурирующие причинные объяснения.
- AL-133 предоставляет механизмы абстрагирования.
- AL-163/168 управляют структурным и причинным переносом.
- AL-195 ищет междоменную конвергенцию; AL-201 проверяет устойчивость закономерности при явных преобразованиях миров и режимов.
- AL-196 помогает формализовать новый математический оператор.
- AL-194 проверяет композиционное обобщение.
- AL-186 ограничивает изменение алгоритмов sandbox и независимым approval.

## 17. Ограничения интерпретации

1. Обнаруженная симметрия зависит от класса допустимых преобразований и области определения.
2. Численная устойчивость не равна физической истинности.
3. Инвариант может быть следствием выбранной модели, а не природы.
4. Модельные семейства могут иметь общие ошибки и предположения.
5. Конечный набор миров не покрывает всё пространство условий.
6. Методы обнаружения симметрий могут пропустить неизвестные или нелинейные преобразования.
7. Приближённый инвариант требует явно указанного допуска и области.
8. Бифуркации и фазовые переходы требуют соответствующей предметной модели и достаточных наблюдений.
9. Размерностный анализ ограничивает форму возможных уравнений, но не определяет единственный верный закон.
10. Междоменное совпадение математической формы не доказывает одинаковый физический механизм.
11. Успешный перенос не доказывает универсальность.
12. AL-201 не заявляет открытие новых законов природы, AGI или сознания.

## 18. Научные основания

1. Gui, S., Li, X., Ji, S. (2025). “Discovering Physics Laws of Dynamical Systems via Invariant Function Learning.” *Proceedings of ICML 2025*, PMLR 267, 20662–20693. Метод исследует разделение инвариантной динамики и средоспецифичных членов на нескольких окружениях; экспериментальные результаты относятся к исследованным системам, а не ко всем физическим законам. https://proceedings.mlr.press/v267/gui25a.html

2. Yang, J., Rao, W., Dehmamy, N., Walters, R., Yu, R. (2024). “Symmetry-Informed Governing Equation Discovery.” *NeurIPS 2024*. Использует симметрии и эквивариантные ограничения для сужения пространства поиска уравнений и повышения устойчивости к шуму на рассмотренных динамических системах. https://papers.nips.cc/paper_files/paper/2024/hash/77fa0e7d45c6687f1958de0b31e9fc05-Abstract-Conference.html

3. Calvo-Barlés, P., Rodrigo, S. G., Sánchez-Burillo, E., Martín-Moreno, L. (2024). “Finding discrete symmetry groups via machine learning.” *Physical Review E* 110, 045304. Исследует обнаружение дискретных групп симметрий по данным. DOI: 10.1103/PhysRevE.110.045304. https://doi.org/10.1103/PhysRevE.110.045304

4. Gabel, A., Quax, R., Gavves, E. (2024). “Data-driven Lie point symmetry detection for continuous dynamical systems.” *Machine Learning: Science and Technology* 5, 015037. Рассматривает обнаружение симметрий непрерывных динамических систем по данным. DOI: 10.1088/2632-2153/ad2629. https://iopscience.iop.org/article/10.1088/2632-2153/ad2629

5. Psarellis, Y. M., Sapsis, T. P., Kevrekidis, I. G. (2025). “Active search for bifurcations.” *Chaos* 35, 053159. Применяет активный поиск для локализации бифуркаций в ресурсно-ограниченных динамических системах и учитывает неопределённость. DOI: 10.1063/5.0226625. https://doi.org/10.1063/5.0226625

6. Khoee, A. G., Yu, Y., Feldt, R. (2024). “Domain generalization through meta-learning: a survey.” *Artificial Intelligence Review* 57, 285. Обзор обобщения на неизвестные домены и проблем distribution shift. DOI: 10.1007/s10462-024-10922-z. https://doi.org/10.1007/s10462-024-10922-z

7. “Exploring Invariance Matters for Domain Generalization.” (2025). *IEEE Transactions on Image Processing* 34, 3336–3351. Обсуждает ложные инвариантные признаки и сложность выделения устойчивых представлений. DOI: 10.1109/TIP.2025.3568747. https://doi.org/10.1109/TIP.2025.3568747

8. “When physics meets machine learning: a survey of physics-informed machine learning.” (2025). Обзор физических ограничений, симметрий, инвариантных и эквивариантных функций в physics-informed ML. https://link.springer.com/article/10.1007/s44379-025-00016-0

## 19. Следующий инженерный шаг

Начать с M0–M4 на синтетических системах с заранее известными симметриями и нарушениями: типизированные преобразования, единицы, точные инварианты, приближённые инварианты и эквивариантные отображения. Затем добавить M5–M7: размерностный анализ, режимы, контрпримеры и holdout-миры.

Первый benchmark обязан включать:
- положительные примеры с известной симметрией;
- преобразования, которые нарушают симметрию;
- эквивариантные отношения, не являющиеся инвариантами;
- приближённые закономерности с контролируемым шумом;
- ложные совпадения на узком диапазоне;
- независимые модельные реализации;
- невиданные режимы и масштабы.

**Критерий готовности:** система должна не только обнаруживать известные инварианты, но и корректно отказываться от ложных, сохранять контрпримеры и указывать границы, за которыми перенос не подтверждён. До выполнения benchmark документ остаётся L1.


---

# Addendum 1 — Temporal-signature-aware dynamic similarity and transformation-conditioned invariance

**Version:** 1.1  
**Date:** 2026-12-16  
**Status:** L1 — architecture extension; implementation, execution and independent validation are not claimed.  
**New procedure:** AL-201-A41 — Temporal-Signature-Aware Dynamic Similarity and Transformation-Conditioned Invariance.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## A1. Audit finding and scope

AL-201-A01–A40 already cover explicit world transformations, exact and approximate invariants, equivariance, symmetry, dimensional analysis, scaling, dimensionless similarity, parameter/mechanism separation, regimes, counterexamples, holdout worlds and transfer qualification. Repeating those operations would duplicate existing ownership.

AL135-25 supplies a versioned `TemporalBehaviorSignature` composed from event, state, transition, delay, regime and trajectory evidence. The narrow integration gap is a dedicated contract for testing whether **time-dependent signatures** are invariant or equivariant under explicit transformations of world parameters, state variables, units, coordinates and time.

AL-201-A41 consumes AL135-25 signatures and AL-201 WorldTransformation records. It does not replace:
- AL135-25 signature construction and descriptive trajectory comparison;
- AL-140 physical laws, dimensions and dynamical model validation;
- AL-165 causal mechanism invariance and transport across environments;
- AL-201-A13–A16 dimensional analysis, scaling and dimensionless similarity;
- AL-201-A17–A24 regime, boundary and counterexample analysis;
- AL-201-A25–A40 evidence independence, transfer qualification and governance.

## A2. Scientific basis and design constraints

1. Buckingham-Π dimensional analysis can reduce a physical problem to dimensionless groups. The groups are not unique; their selection depends on variables and assumptions. Dimensional consistency constrains candidate laws but does not prove a proposed law.
2. Bakarji et al. (2022) demonstrate methods for discovering dimensionless groups using dimensional constraints and self-similar data, including sparse identification of dimensionless dynamical equations. This supports a research direction, not universal trajectory collapse.
3. Girard (2024) studies transfer of dimensionless control policies under dimensional similarity and explicit assumptions. Guarantees do not automatically extend when similarity conditions fail; regime dependence matters.
4. Scaling theory includes complete and incomplete similarity. A simple power law or dimensional collapse may be insufficient when additional mechanisms, asymptotic regimes or fixed parameters matter.
5. Similarity of trajectories is not evidence by itself that two systems share a causal mechanism.

## A3. Mandatory epistemic distinctions

AL-201-A41 must keep these propositions separate:
- same physical dimensions;
- same selected dimensionless groups;
- similar normalized trajectory;
- same normalized differential equation;
- same mathematical mechanism within a model class;
- same physical mechanism in the real system;
- causal mechanism invariant across environments.

Evidence for an earlier proposition is not sufficient evidence for a later proposition.

## A4. Data contracts

### A4.1 DynamicSimilarityTask

Required fields:
- task ID/version;
- source and target world IDs and exact versions;
- source and target TemporalBehaviorSignature IDs and versions;
- explicit WorldTransformation IDs and versions;
- comparison objective;
- system boundaries and context references;
- candidate state, input, output and parameter mappings;
- dimensional basis and unit registry version;
- time transformation definition;
- temporal-scale correspondence;
- expected invariant/equivariant relation;
- candidate regime and validity domain;
- uncertainty/tolerance policy;
- independent holdout policy;
- resource budget and provenance.

### A4.2 DimensionlessTrajectoryContract

Required fields:
- contract ID/version and source signature reference;
- typed physical variables and dimensions;
- chosen characteristic scales and physical justification;
- dimensional matrix and rank;
- selected independent repeating variables;
- dimensionless group definitions;
- alternative valid group bases;
- dimensionless state/input/output/time mappings;
- fixed and varying dimensionless context parameters;
- omitted/unavailable variables;
- assumptions, approximation status and validity regime;
- uncertainty and provenance.

A selected Π-group basis must not be presented as unique where equivalent bases exist. The dimensional matrix and enough information to reconstruct the group calculation must be retained.

### A4.3 DynamicInvariantAssessment

Required fields:
- assessment ID/version;
- source/target worlds and signature references;
- transformation family and exact mapping;
- invariant/equivariant candidate reference;
- compared temporal scales;
- dimensionless group correspondence;
- normalized state/input/output/time relation;
- equation/transition-law comparison status;
- trajectory residuals and uncertainty;
- unmatched features and disanalogies;
- regime and validity scope;
- counterexamples and alternative explanations;
- evidence dependency map;
- assessment status, next test and reproducibility record.

## A5. AL-201-A41 — Temporal-Signature-Aware Dynamic Similarity and Transformation-Conditioned Invariance

### Purpose

Determine whether dynamic systems exhibit a mathematically justified invariant or equivariant temporal relation under an explicitly defined transformation, using dimensionally typed temporal signatures and the existing AL-201 evidence lifecycle.

### Inputs

1. Source and target WorldMatrix records from AL-199.
2. Explicit WorldTransformation records from AL-201.
3. TemporalBehaviorSignature records from AL135-25.
4. Physical quantity, dimensional and governing-equation records from AL-140.
5. Mechanism autonomy/environment records from AL-165 when causal transport is in scope.
6. Regime maps, counterexamples and validity domains from AL-201.
7. Sampling, time-basis and uncertainty records from AL-166.
8. Task tolerances, holdout policy and resource budget.

### Outputs

1. DimensionlessTrajectoryContract records.
2. DynamicInvariantAssessment records.
3. Candidate invariant/equivariant relations with transformation conditions.
4. Counterexamples, unmatched features and validity limits.
5. Requests for independent physical, causal or experimental validation.
6. Reproducible calculations and transformation traces.
7. No automatic universal-law promotion, causal mechanism promotion or production control authorization.

### Procedure AL-201-A41-01 — Establish the transformation-conditioned question

1. Register exact source and target world versions.
2. Register exact source and target temporal signature versions.
3. Identify the comparison object: trajectory shape, state-transition law, dimensionless equation, conserved quantity, feedback policy or another typed object.
4. State the expected invariant/equivariant mapping before holdout comparison.
5. Specify transformed variables, states, inputs, outputs, parameters and time coordinates.
6. Specify quantities expected to remain fixed.
7. Reject vague similarity requests until the comparison object and transformation are explicit.

### Procedure AL-201-A41-02 — Validate semantic and dimensional correspondence

1. Match variables by typed physical meaning, not name or array position.
2. Verify units, dimensions, sign conventions, coordinate frames and operational definitions.
3. Reject mappings that conflate quantities with different dimensions or semantic roles.
4. Preserve vector/tensor character and coordinate transformation rules.
5. Check system boundaries, exchanges, constraints and external inputs.
6. Record missing/non-corresponding variables.
7. Request AL-140 review when physical meaning or governing constraints are ambiguous.

### Procedure AL-201-A41-03 — Construct dimensionless trajectory contracts

1. Import the dimensional matrix and variable definitions from AL-140.
2. Select characteristic scales only when justified by the model or experimental design.
3. Compute matrix rank and candidate independent repeating-variable sets.
4. Generate dimensionless groups from the null space of the dimensional matrix.
5. Preserve alternative valid bases; do not imply uniqueness.
6. Verify each group is dimensionless under the registered unit system.
7. Record fixed and varying dimensionless parameters.
8. Include time, state, input and output scales; do not normalize time independently of the physical transformation contract.
9. Preserve omitted variables and justify every omission.
10. If the variable set is incomplete or dimensional rank ambiguous, mark UNRESOLVED rather than fabricating a reduction.

### Procedure AL-201-A41-04 — Define the temporal transformation

1. Define the mapping from source time to target time.
2. Distinguish unit conversion from physical time rescaling.
3. Distinguish constant time scaling from nonlinear time reparameterization.
4. Define state, input and output mappings at the same transformed time.
5. State whether event order, interval ratios, phase, frequency or delay ratios are expected to be preserved.
6. State invertibility and its domain.
7. Preserve original time axes and exact mapping.
8. Reject transformations that alter event order or causal precedence while claiming the same temporal mechanism, unless the claim explicitly concerns a weaker property.

### Procedure AL-201-A41-05 — Compare dimensionless trajectories

1. Compare dimensionless states only for semantically and dimensionally compatible variables.
2. Compare event order, transition structure, dwell times and delays as separate feature families.
3. Compare normalized time constants only when time mapping and characteristic scale are justified.
4. Compare frequency and phase only with sufficient duration and sampling resolution.
5. Compare transient and steady-state behavior separately.
6. Compare conserved or monotonic quantities only under the relevant model assumptions.
7. Preserve feature-level residuals and uncertainty.
8. Do not replace feature-level results with one scalar similarity score.
9. Report unmatched events, transitions, state variables and temporal scales.

### Procedure AL-201-A41-06 — Compare transformed dynamical laws

1. When governing equations exist, transform them symbolically using registered variable and time mappings.
2. Verify dimensional consistency of every transformed term.
3. Compare transformed source equations with target equations term by term.
4. Identify terms invariant, equivariant, coefficient-changed, removed or newly introduced.
5. Distinguish exact equality from approximate equality under explicit asymptotic/regime assumptions.
6. If equations are unavailable, label the result DATA_SUPPORTED_TRAJECTORY_RELATION.
7. If only trajectories match, do not infer equation identity.
8. Request independent equation-discovery or physical-model validation where required.

### Procedure AL-201-A41-07 — Detect incomplete similarity and hidden mechanisms

1. Compare all relevant dimensionless groups, not only the group that appears to collapse data.
2. Identify groups that differ between source and target.
3. Determine whether differences correspond to omitted effects, boundary conditions, material properties or measurement processes.
4. Test whether a collapse is valid only in an asymptotic range.
5. Check additional scales and fixed parameters that may invalidate a simple Buckingham-Π reduction.
6. Preserve alternative functional forms when a power law is unjustified.
7. Do not interpret residual structure as random noise before testing systematic alternatives.
8. Route mechanism changes to AL-165 and regime boundaries to AL-201-A17–A24.

### Procedure AL-201-A41-08 — Test counterexamples and out-of-domain behavior

1. Generate/retrieve worlds that vary transformation-relevant parameters one at a time where feasible.
2. Include combinations not used to select dimensionless groups.
3. Search for counterexamples near and beyond proposed validity boundaries.
4. Test sensitivity to characteristic-scale choices and alternative Π bases.
5. Test sensitivity to sampling, missingness, measurement noise and solver choice.
6. Minimize counterexamples without erasing the condition causing failure.
7. Classify failure as physical, structural, numerical, measurement-related or unresolved.
8. Preserve failed transfer evidence; do not silently narrow scope after seeing holdout results.

### Procedure AL-201-A41-09 — Classify without overclaiming

Permitted statuses:
- DIMENSIONALLY_COMPATIBLE_ONLY;
- DIMENSIONLESS_GROUPS_MATCHED;
- DESCRIPTIVE_TRAJECTORY_SIMILARITY;
- APPROXIMATE_DYNAMIC_SIMILARITY_IN_SCOPE;
- EXACT_MODEL_EQUIVALENCE_UNDER_TRANSFORMATION;
- EQUIVARIANT_DYNAMIC_RELATION;
- REGIME_CONDITIONAL_SIMILARITY;
- INCOMPLETE_SIMILARITY;
- COUNTEREXAMPLE_FOUND;
- UNIDENTIFIED;
- NON_COMPARABLE.

1. Select the weakest status fully supported by evidence.
2. State assumptions, transformations, parameter ranges and regimes.
3. Distinguish mathematical model equivalence from empirical physical equivalence.
4. Distinguish dynamic similarity from causal mechanism invariance.
5. Require AL-165 review before causal cross-environment invariance claims.
6. Require AL-140 physical validation before physical-law claims.
7. Keep unresolved claims UNKNOWN.

### Procedure AL-201-A41-10 — Register, reproduce and govern transfer

1. Store all source/target versions, transformation definitions, dimensional matrices, selected groups, alternative bases and calculations.
2. Store feature-level residuals, uncertainty, counterexamples and holdout results.
3. Link assessments to AL135-25 signatures and the AL-201 invariant lifecycle.
4. Record shared model, data, solver and calibration dependencies.
5. Provide deterministic replay configuration.
6. Issue TransferCandidate only when the existing AL-201 qualification gate permits it.
7. Do not rewrite original observations, predictions or historical claims.
8. Require explicit human approval for persistent knowledge promotion or real-world use.

## A6. Mandatory distinctions and invariants

1. Equal dimensions do not imply equal values or dynamics.
2. Equal selected dimensionless groups do not prove complete similarity if relevant groups/mechanisms were omitted.
3. A dimensionless group basis is not generally unique.
4. Unit conversion is not physical time rescaling.
5. Time rescaling is not arbitrary time warping.
6. Similar normalized trajectories do not prove equal governing equations.
7. Equal transformed equations do not prove real systems satisfy those equations.
8. Mathematical model equivalence does not prove causal mechanism identity.
9. Causal invariance across environments requires AL-165 evidence.
10. Regime-local similarity cannot be promoted to all regimes.
11. Incomplete similarity and asymptotic validity must be explicit.
12. Alternative characteristic scales and Π bases must be preserved where they change results.
13. Missing variables and unknown scales block stronger claims.
14. Counterexamples are retained and linked to validity-domain revisions.
15. Source signature provenance and uncertainty are never discarded.
16. Identical versions and deterministic policies reproduce identical assessments.
17. No automatic production control or physical actuation is permitted.
18. Assessment status cannot exceed the strongest validated evidence layer.

## A7. Error conditions

- `AL201_A41_WORLD_VERSION_MISSING`
- `AL201_A41_SIGNATURE_VERSION_MISSING`
- `AL201_A41_TRANSFORMATION_UNDEFINED`
- `AL201_A41_SEMANTIC_VARIABLE_MISMATCH`
- `AL201_A41_DIMENSIONAL_CONTRACT_INVALID`
- `AL201_A41_DIMENSIONAL_MATRIX_RANK_UNRESOLVED`
- `AL201_A41_CHARACTERISTIC_SCALE_UNJUSTIFIED`
- `AL201_A41_PI_GROUP_BASIS_AMBIGUITY_DROPPED`
- `AL201_A41_TIME_MAPPING_UNDEFINED`
- `AL201_A41_TIME_UNIT_AND_TIME_SCALE_CONFLATED`
- `AL201_A41_SAMPLING_RESOLUTION_INSUFFICIENT`
- `AL201_A41_RELEVANT_PI_GROUP_OMITTED`
- `AL201_A41_EQUATION_COMPARISON_UNAVAILABLE`
- `AL201_A41_TRAJECTORY_TO_CAUSAL_OVERCLAIM`
- `AL201_A41_REGIME_SCOPE_MISSING`
- `AL201_A41_HOLDOUT_CONTAMINATION`
- `AL201_A41_PROVENANCE_INCOMPLETE`
- `AL201_A41_RESOURCE_BUDGET_EXHAUSTED`
- `AL201_A41_UNAUTHORIZED_TRANSFER_PROMOTION`

## A8. Acceptance scenarios

1. Pendulum models differ in length and mass but share required dimensionless context; normalized equations are compared under the declared transformation.
2. Oscillators have similar plotted trajectories but different damping ratios; the difference is retained.
3. Systems share one dimensionless group but differ in another relevant group; full similarity is not claimed.
4. The dimensional matrix admits multiple valid Π bases; alternative bases are preserved.
5. A characteristic scale lacks physical justification; the contract is rejected or unresolved.
6. A time-unit conversion is mistaken for physical time rescaling; the distinction is detected.
7. Time-rescaled trajectories preserve normalized shape but change physical time constants; both facts are reported.
8. Event order is preserved but dwell-time ratios differ; the difference is explicit.
9. Signatures match descriptively but governing equations are unavailable; status remains trajectory-level.
10. Equations match after a valid variable transformation; status is model-equivalence, not automatically physical truth.
11. A scaling collapse fails after an omitted dimensionless parameter becomes important; status becomes incomplete similarity.
12. A relation holds in one regime but fails after a bifurcation; validity is regime-limited.
13. An apparent invariant is caused by a narrow parameter range; holdout counterexample detects it.
14. Independent solvers agree but share model assumptions; evidence dependency remains recorded.
15. A measurement pipeline changes apparent time scale; observation transformation is tested separately.
16. Missing fast transitions prevent valid comparison; procedure abstains.
17. Target system contains an additional mechanism; AL-165 validation is requested.
18. A causal transfer claim is attempted using trajectory similarity alone; the claim is blocked.
19. A counterexample is found and minimized; original failed claim and validity history remain immutable.
20. Deterministic replay reproduces identical results under identical versions, transformations and policies.

## A9. Resource constraints

1. Reuse AL135-25 signatures; do not re-extract source trajectories unless source versions change.
2. Use exact rational arithmetic for dimensional exponents where feasible.
3. Bound dimensional matrix and null-space operations by registered variables and base dimensions.
4. Avoid exhaustive search over arbitrary transformations; enumerate declared families and budgeted parameter ranges only.
5. Use symbolic equation comparison only where equations and transformation operators exist.
6. Use bounded numerical trajectory comparison with explicit sampling and memory budgets.
7. Cache by world, signature, transformation, dimensional registry, characteristic-scale and comparison-policy versions.
8. Invalidate dependent assessments when any source version or mapping changes.
9. No GPU or neural model is required.
10. Resource exhaustion returns INCOMPLETE with the exact unfinished stage.

## A10. Scientific references

- Bakarji, J., Callaham, J., Brunton, S. L., & Kutz, J. N. (2022). *Dimensionally consistent learning with Buckingham Pi*. Nature Computational Science, 2, 834–844. DOI: https://doi.org/10.1038/s43588-022-00355-5. Demonstrates dimensional constraints for discovering dimensionless groups and dynamical equations on selected physical examples; it does not establish universal trajectory collapse.
- Girard, A. (2024). *Dimensionless Policies Based on the Buckingham Pi Theorem: Is This a Good Way to Generalize Numerical Results?* Mathematics, 12(5), 709. DOI: https://doi.org/10.3390/math12050709. Studies transfer of dimensionless feedback policies under dimensional similarity and motivates explicit regime/context conditions.
- Barenblatt, G. I. (2003). *Scaling*. Cambridge University Press. Chapter 3: Scaling laws and self-similar solutions that cannot be obtained by dimensional analysis. DOI: https://doi.org/10.1017/CBO9780511814921.006. Motivates retaining asymptotic assumptions and additional physical information beyond elementary dimensional analysis.

**Maturity:** L1. AL-201-A41 is a specification only. No implementation, benchmark result, empirical validation or independent replication is claimed.
