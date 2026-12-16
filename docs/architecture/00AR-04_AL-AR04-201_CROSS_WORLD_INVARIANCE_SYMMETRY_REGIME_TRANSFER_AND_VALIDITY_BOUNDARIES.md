# AL-AR04-201 — Межмировые инварианты, симметрии, перенос закономерностей и границы режимов

**Идентификатор:** AL-AR04-201  
**Версия:** 1.5  
**Область:** 4D World Models / World Matrices / Invariant Discovery / Symmetry / Regime Transfer  
**Уровень:** L1 — архитектурно-алгоритмическая спецификация  
**Статус:** спецификация; реализация, исполнение тестов, экспериментальное подтверждение и независимая репликация не заявляются.  
**Правило полноты:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Связанные документы:** AL-120, AL-133, AL-163, AL-168, AL-190, AL-193, AL-194, AL-195, AL-196, AL-199, AL-200; AL-201-A44 — `00AR-04_AL-AR04-201-A44_EVIDENCE_CALIBRATED_VALIDITY_ENVELOPES_AND_TRANSFER_BOUNDARY_CERTIFICATION.md`; AL-201-A45 — `00AR-04_AL-AR04-201-A45_PROGRESSIVE_COMPOSITIONAL_LAW_DISCOVERY_AND_DERIVATION_GRAPH_VERIFICATION.md`.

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


---

# A11. AL-201-A42 — Mathematical Model Equivalence, Conjugacy and Transformation-Class Verification

**Maturity:** L1 — detailed architectural specification; no implementation, completed experiment, or independent empirical validation is claimed.  
**Scope owner:** AL-201.  
**Interfaces:** AL-140 (physical and dynamical model contracts), AL-165 (causal-mechanism invariance), AL-166 (temporal sampling and uncertainty), AL-199 (world representations), AL-201-A41 (dimensionless dynamic similarity).  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## A11.1. Audit finding and reason for extension

AL-201-A01–A40 already cover world transformations, exact and approximate invariants, equivariance, symmetry, dimensional analysis, scaling, regimes, counterexamples and transfer qualification. AL-201-A41 adds temporal-signature-aware dynamic similarity and distinguishes dimensionless trajectory similarity from stronger claims.

A remaining gap is the explicit classification of **mathematical equivalence between two model representations**. A pair of models may produce similar plots or trajectories without being conjugate; may have the same orbit sets but different time parametrization; may be topologically equivalent but not smoothly conjugate; or may be locally equivalent near one equilibrium while differing globally. A fitted coordinate transformation is not automatically an invertible mathematical equivalence, and mathematical equivalence is not proof that two real systems share the same physical or causal mechanism.

AL-201-A42 therefore owns the comparison protocol that receives two versioned model contracts and a proposed transformation, determines which equivalence relation is being tested, checks its mathematical obligations, and records the strongest justified classification. It does not replace AL-140's physical modeling, AL-165's mechanism analysis, AL-201-A41's dimensionless similarity assessment, or AL-099's structural analogy mapping.

## A11.2. Mandatory distinctions

The system MUST NOT collapse the following relation types into one boolean field:

1. **Representation identity:** same formal model after canonical serialization; no substantive transformation is required.
2. **Parameter re-expression:** same model family with parameters mapped under a declared bijection or admissible parameter transformation.
3. **Coordinate equivalence:** state variables are related by a specified invertible coordinate map, with domains and regularity declared.
4. **Dynamical conjugacy:** trajectories correspond while preserving the time parameter.
5. **Topological conjugacy:** a homeomorphism establishes conjugacy; continuity and invertibility are required, differentiability is not implied.
6. **Smooth conjugacy:** a diffeomorphism of a declared differentiability class establishes conjugacy.
7. **Orbital equivalence:** oriented orbits correspond, but their time parametrizations may differ under an admissible positive time change.
8. **Equation equivalence under substitution:** equations map into one another under a specified invertible transformation of dependent variables, independent variables, parameters and derivatives.
9. **Local normal-form equivalence:** a relation holds only in a stated neighbourhood and under stated regularity, resonance and non-degeneracy conditions.
10. **Approximate or numerical equivalence:** residuals or trajectories agree within declared tolerances on a finite domain or sample; this is not an exact proof.
11. **Structural resemblance:** shared qualitative features without a demonstrated equivalence map.
12. **Physical or causal mechanism identity:** a separate claim requiring evidence about system boundaries, observables, interventions and mechanism stability; it is never inferred from mathematical conjugacy alone.

A classification MUST name the relation, its domain, regularity class, time treatment, invertibility status, assumptions, evidence class and unresolved obligations.

## A11.3. Mathematical obligations

For continuous-time systems

`\dot{x}=f(x)` and `\dot{y}=g(y)`,

a candidate differentiable state transformation `y=h(x)` that preserves the same time parameter must satisfy, on the declared domain,

`D h(x) f(x) = g(h(x))`.

The map must be one-to-one and onto the declared corresponding domains, with an inverse of the required regularity. A numerical fit to this identity on sampled points is evidence for an approximate candidate, not a proof over the domain.

For flows `\phi_t` and `\psi_t`, conjugacy requires

`h(\phi_t(x)) = \psi_t(h(x))`

for every admissible state and every time for which both sides are defined. A finite set of sampled trajectories cannot establish this universal statement by itself.

For discrete-time maps `F` and `G`, conjugacy requires

`h(F(x)) = G(h(x))`

on the declared invariant domain, with the appropriate invertibility conditions for the selected definition.

For orbital equivalence, the state map relates oriented orbit sets but permits a strictly positive, explicitly represented time reparameterization. The time-change function, its sign, regularity, domain and boundary behaviour MUST be stored. If the time factor can change sign or vanish, the procedure MUST NOT silently classify the relation as orientation-preserving orbital equivalence.

For a linear coordinate change `y=P x`, where `P` is invertible, a linear vector field `\dot{x}=A x` transforms to `\dot{y}=(P A P^{-1})y`. Similarity of matrices is a special exact coordinate-conjugacy case; equality of eigenvalue lists alone is not a universal proof of matrix similarity, particularly for defective matrices and incomplete spectral information.

For equation transformations involving independent variables, the derivative transformation MUST be computed consistently (including chain rule, Jacobian and any required prolongation for differential equations). A substitution that transforms the solution curve but not the differential operator is not accepted as equation equivalence.

## A11.4. Data contracts

### A11.4.1. `ModelEquivalenceTask`

Required fields:

- `task_id`: immutable identifier.
- `source_model_ref`, `target_model_ref`: immutable model IDs and versions.
- `model_kind`: ODE, discrete map, PDE, hybrid system, state-transition model, algebraic model or explicitly declared other kind.
- `comparison_domain`: state-space region, parameter region, time interval, boundary conditions and excluded singularities.
- `requested_relation`: one of the explicit relation types in A11.2.
- `time_policy`: preserved, positive reparameterization, discrete-step mapping, or not applicable.
- `required_regularity`: topological, C1, Ck, smooth, analytic, or model-specific.
- `physical_interpretation_policy`: mathematical-only or separately linked physical review.
- `assumption_set_ref`: versioned assumptions and constraints.
- `resource_budget`: CPU time, memory, symbolic expression growth, numerical sample count and maximum search depth.

### A11.4.2. `TransformationCandidate`

Required fields:

- `transformation_id`, `source_version`, `target_version`.
- `state_map`, `parameter_map`, `time_map`, and `independent_variable_map`, each typed and optional only when not applicable.
- `inverse_map` or explicit reason why inverse has not been established.
- `domain`, `codomain`, `singularity_set`, `regularity_claim`.
- `jacobian_or_derivative_contract`.
- `symbolic_derivation_ref` and `numerical_fit_ref`, if available.
- `generation_method`: user supplied, analytically derived, symbolic search, numerical search or other declared method.
- `candidate_status`: unverified, partially verified, exact proof obligation discharged, approximate, rejected or inconclusive.

### A11.4.3. `ModelEquivalenceAssessment`

Required fields:

- `assessment_id`, task and model-version references.
- `relation_class` and `scope_class` (global, local, invariant subset, parameter subregion, finite horizon, sampled domain).
- `proof_obligations` with pass/fail/unknown and evidence references.
- `domain_coverage`, `regularity_checked`, `invertibility_checked`, `time_semantics_checked`.
- `symbolic_residual`, `numerical_residual`, `sampling_design`, `uncertainty`, where applicable.
- `counterexamples`, `singularities`, `unresolved_conditions`.
- `classification_confidence` only as a calibrated evidence summary, never as a substitute for proof.
- `review_status`, `reviewer`, `created_at`, `supersedes`.

## A11.5. Procedure AL-201-A42-01 — Establish model identity and comparison scope

1. Load both immutable model versions and verify their provenance.
2. Confirm that state variables, units, domains, parameters, boundary conditions and time semantics are explicit.
3. Reject an untyped comparison where a continuous flow is compared with a discrete map without a declared sampling or embedding relation.
4. Record whether the question is global, local, restricted to an invariant set, or limited to a parameter region.
5. Record whether the intended claim is mathematical, physical, causal or merely descriptive.
6. Stop with `MODEL_SCOPE_UNDEFINED` if essential domain or time information is absent.

## A11.6. Procedure AL-201-A42-02 — Select the exact equivalence relation

1. Convert the request into one explicit relation from A11.2.
2. Determine whether time must be preserved exactly.
3. Determine whether the map must be a homeomorphism, diffeomorphism, analytic map or weaker correspondence.
4. Determine whether the map must be globally invertible or only invertible on a declared local domain.
5. Determine whether parameters are fixed or transformed.
6. Store the proof obligations before searching for a transformation.
7. If the requested relation is ambiguous, return alternative task definitions rather than silently selecting the weakest one.

## A11.7. Procedure AL-201-A42-03 — Generate bounded transformation candidates

1. Accept explicitly supplied transformations first.
2. Generate candidates from a finite, typed library: coordinate permutation, sign change, affine map, nonsingular linear map, declared scaling, polynomial map of bounded degree, and domain-specific substitutions.
3. Add parameter mappings only where dimensions, meanings and admissible ranges are declared.
4. Generate time transformations separately from state transformations.
5. Keep symbolic and numerical candidate-generation paths distinguishable.
6. Deduplicate candidates by canonical expression and semantic contract, not by text alone.
7. Enforce depth, expression-size, coefficient-range, CPU and memory budgets.
8. Never treat a high-scoring fit as proof of invertibility or global validity.

## A11.8. Procedure AL-201-A42-04 — Verify domain and invertibility

1. Compare source and target dimensions and manifold/domain declarations.
2. Check that the transformation is defined throughout the claimed source domain.
3. Check determinant/Jacobian non-vanishing where the inverse function theorem is applicable.
4. Establish global injectivity and surjectivity separately; a nonzero local Jacobian is not a global bijection proof.
5. Identify poles, branch cuts, boundary collapses, excluded points and disconnected components.
6. Verify inverse composition on both sides when an explicit inverse exists.
7. Restrict the claim to a smaller domain if that restriction is justified and recorded.
8. Reject dimension-reducing or many-to-one maps as conjugacies; route them to factor, projection or semiconjugacy analysis if such a relation is explicitly supported.

## A11.9. Procedure AL-201-A42-05 — Check transformed equations

1. Parse both models into typed expressions or a versioned equation representation.
2. Apply the declared state, parameter and independent-variable substitutions.
3. Apply the chain rule and derivative transformation consistently.
4. Normalize expressions only using semantics-preserving rewrite rules.
5. Compare transformed source equations with target equations.
6. Record exact symbolic equality, equality under explicit constraints, unresolved symbolic obligations, or numerical residual only.
7. Preserve alternative normal forms and the rewrite trace.
8. Reject any transformation whose correctness depends on an unrecorded assumption.

## A11.10. Procedure AL-201-A42-06 — Verify flow or map conjugacy

1. For continuous-time models, verify the vector-field intertwining identity on the declared domain.
2. Where feasible, verify the equivalent flow identity for admissible times.
3. For discrete-time models, verify the map intertwining identity.
4. Check initial-state correspondence and invariance of the comparison domain.
5. Check whether existence, uniqueness and continuation conditions for solutions are compatible with the claimed correspondence.
6. Distinguish exact symbolic proof, theorem-backed conditional proof, computer-assisted proof, and finite numerical verification.
7. Record local versus global scope explicitly.
8. If only sampled trajectories agree, classify the result as numerical/approximate, never exact conjugacy.

## A11.11. Procedure AL-201-A42-07 — Verify time reparameterization and orbital equivalence

1. Compare the source and target time variables and their physical units.
2. Determine whether the transformation preserves time exactly, rescales it by a constant, or uses a state-dependent reparameterization.
3. Check strict positivity and regularity of the time-change factor for orientation-preserving equivalence.
4. Verify that trajectories map to the same oriented orbit sets on the claimed domain.
5. Record what temporal properties are preserved and what are not: event timing, rates, periods, transient duration and frequency content may change.
6. Do not infer conjugacy from orbital equivalence.
7. If the time map is non-monotone, singular or vanishes, classify as unresolved or outside the selected equivalence class.

## A11.12. Procedure AL-201-A42-08 — Determine local normal-form conditions

1. Identify the equilibrium, periodic orbit or other invariant object around which a local theorem is proposed.
2. Compute or obtain the linearized operator and its spectrum with numerical uncertainty.
3. Check hyperbolicity and the exact theorem assumptions applicable to the selected regularity class.
4. Check resonances and non-resonance conditions at the required order.
5. Separate formal normal-form calculation from convergence and existence of a genuine smooth or analytic conjugacy.
6. Record the neighbourhood in which the result is valid.
7. If normal-form series diverge or convergence is not established, do not report an analytic conjugacy.
8. Preserve all theorem assumptions and references in the assessment.

## A11.13. Procedure AL-201-A42-09 — Test counterexamples and distinguishability

1. Search for states near domain boundaries, singularities and invariant-set boundaries.
2. Test defective linear operators, repeated eigenvalues and resonance cases.
3. Compare systems with identical orbit sets but different time rates.
4. Compare systems with matching finite sampled trajectories but different off-sample dynamics.
5. Test transformations that are locally invertible but globally non-injective.
6. Test models whose local behaviour agrees near one equilibrium but whose global attractors or basin structures differ.
7. Test hidden-state or observation-map mismatch.
8. Minimize each counterexample and attach it to the assessment.

## A11.14. Procedure AL-201-A42-10 — Compare invariant structures without overclaiming

1. Compare fixed points, periodic orbits, invariant sets, stable/unstable structures and basin topology only at the level supported by the relation class.
2. Compare eigenvalues and stability labels only with the appropriate time and coordinate semantics.
3. Record invariants preserved by the candidate transformation.
4. Distinguish exact preservation from approximate numerical correspondence.
5. If the selected relation preserves only orbit structure, do not claim preservation of rates or time-dependent signatures.
6. If a local theorem is used, do not extend its conclusion outside its neighbourhood.

## A11.15. Procedure AL-201-A42-11 — Separate mathematical equivalence from physical mechanism identity

1. Retrieve the physical system boundary, measured observables, intervention records and environment versions when a physical claim is requested.
2. Ask whether the transformation corresponds to a physically admissible change of units, coordinates, sensor representation or actual environmental intervention.
3. Verify that transformed observables retain their physical meaning and calibration.
4. Route mechanism claims to AL-165 and physical-model validity to AL-140.
5. Do not infer common causal mechanisms from mathematical conjugacy, common normal form, similar trajectories or matching invariants alone.
6. Store mathematical and physical assessments as separate linked records.

## A11.16. Procedure AL-201-A42-12 — Classify, register and govern the result

1. Select the strongest relation whose proof obligations are actually discharged.
2. Store failed and unknown obligations; never omit them from the final assessment.
3. Attach exact model versions, transformation version, domains, assumptions, derivations, numerical data and counterexamples.
4. Mark partial coverage and finite-sample verification explicitly.
5. Register the assessment as a candidate knowledge record.
6. Require independent review before any downstream algorithm uses the result as a reusable theorem or transfer rule.
7. Require human approval for persistent knowledge promotion or changes to a canonical model.
8. Preserve all previous assessments and transformation candidates immutably.

## A11.17. Invariants and prohibitions

- **INV-201-A42-01:** every equivalence claim names one precise mathematical relation.
- **INV-201-A42-02:** the comparison domain and scope are explicit.
- **INV-201-A42-03:** invertibility is not inferred from a low numerical residual.
- **INV-201-A42-04:** exact time-preserving conjugacy is not conflated with orbital equivalence.
- **INV-201-A42-05:** topological conjugacy does not imply smooth conjugacy.
- **INV-201-A42-06:** local equivalence is not promoted to global equivalence.
- **INV-201-A42-07:** a formal normal form is not assumed to converge.
- **INV-201-A42-08:** finite trajectory agreement is not a proof of model equivalence.
- **INV-201-A42-09:** mathematical equivalence is not evidence of physical or causal mechanism identity.
- **INV-201-A42-10:** all transformations, assumptions, counterexamples and proof obligations are versioned.
- **INV-201-A42-11:** incomplete search is recorded as incomplete, never as absence of an equivalence.
- **INV-201-A42-12:** no automatic persistent model replacement, algorithm self-modification or physical actuation is permitted.

## A11.18. Error conditions and recovery

- `MODEL_SCOPE_UNDEFINED`: source/target domains, variables or time semantics are incomplete. Recovery: request or derive a typed contract; do not search yet.
- `RELATION_CLASS_AMBIGUOUS`: the requested notion of equivalence is underspecified. Recovery: create explicit alternative tasks.
- `DIMENSION_MISMATCH`: dimensions differ under a proposed conjugacy. Recovery: reject conjugacy; investigate factor/embedding only under a separately declared relation.
- `TRANSFORMATION_NOT_INVERTIBLE`: inverse is absent or invalid. Recovery: restrict the domain with proof or classify as non-conjugate.
- `TRANSFORMATION_SINGULARITY`: map or inverse is undefined on part of the domain. Recovery: record singular set and narrow scope if justified.
- `TIME_SEMANTICS_MISMATCH`: time transformation violates requested relation. Recovery: test orbital equivalence only if explicitly permitted.
- `EQUATION_INTERTWINING_FAILED`: transformed equations do not match. Recovery: retain counterexample and reject candidate.
- `NUMERICAL_ONLY_EVIDENCE`: only finite samples or residuals support the candidate. Recovery: classify as approximate and design stronger tests.
- `NORMAL_FORM_CONVERGENCE_UNKNOWN`: formal series exists but convergence is unproved. Recovery: retain formal status and do not claim analytic conjugacy.
- `DOMAIN_COVERAGE_INCOMPLETE`: not all requested domain regions were checked. Recovery: mark partial scope and schedule additional coverage.
- `PHYSICAL_INTERPRETATION_UNSUPPORTED`: mathematical relation lacks physical correspondence evidence. Recovery: retain mathematical result and route physical review separately.
- `RESOURCE_BUDGET_EXCEEDED`: symbolic or numerical search exhausted its budget. Recovery: persist frontier and partial result; never convert timeout into a negative result.

## A11.19. Acceptance scenarios

1. Two linear vector fields related by a nonsingular similarity transform are classified as exact same-time coordinate conjugates.
2. The same matrices under a singular transformation are not classified as conjugate.
3. A pair of systems with the same oriented orbit curves but different speeds is classified as orbital-equivalent only when a positive time-change is verified.
4. The same pair is not classified as time-preserving conjugate unless the flow identity is established.
5. A hyperbolic fixed-point example with a valid topological linearization is not automatically classified as smoothly conjugate.
6. A smooth-conjugacy claim is accepted only when the regularity and theorem assumptions are recorded.
7. A formal resonant normal form without convergence evidence is not labelled analytic conjugacy.
8. A transformation valid only near an equilibrium is classified as local.
9. A finite set of matching trajectories does not establish global equivalence.
10. A fitted transformation with nonzero residual is classified as approximate, with residual and sampling design preserved.
11. A non-injective projection is rejected as a conjugacy.
12. A coordinate transformation with an unhandled derivative chain-rule term is rejected.
13. A parameter transformation outside the admissible parameter domain is rejected.
14. A model pair with matching local behaviour but differing global basins is not classified globally equivalent.
15. A numerical search timeout produces an incomplete assessment, not a negative finding.
16. A mathematically conjugate pair with different physical interpretations is not assigned common mechanism identity.
17. A discrete map and continuous flow are not compared without an explicit sampling/embedding contract.
18. A time transformation that reverses direction is not classified as orientation-preserving orbital equivalence.
19. A local inverse with no global injectivity proof does not satisfy a global conjugacy task.
20. All assessments retain source versions, assumptions, proof obligations, counterexamples and reviewer state.

## A11.20. Resource constraints and CPU-first implementation

M0: typed model and transformation contracts;  
M1: affine and nonsingular linear transformations;  
M2: symbolic verification of matrix similarity and linear vector-field intertwining;  
M3: discrete-map conjugacy checks for finite-state systems;  
M4: bounded polynomial transformations with degree and expression-size caps;  
M5: numerical residual and counterexample search on deterministic, seeded samples;  
M6: local theorem-assumption registry for hyperbolicity, resonance and regularity;  
M7: orbital time-change validation;  
M8: provenance, versioning, review and immutable assessments;  
M9: integration with AL-140, AL-165, AL-166, AL-199 and AL-201-A41.

The baseline implementation requires ordinary CPU arithmetic, symbolic expression trees, exact rational arithmetic where possible, linear algebra and bounded numerical integration. GPU acceleration is neither required nor assumed. Every potentially explosive symbolic search must expose a deterministic budget and a resumable frontier.

## A11.21. Scientific basis and evidence boundaries

1. Oliveri, F. (2010). “Lie Symmetries of Differential Equations: Classical Results and Recent Contributions.” *Symmetry*, 2(2), 658–706. DOI: https://doi.org/10.3390/sym2020658. Lie transformations act on independent/dependent variables and derivatives; the review also distinguishes symmetries and equivalence transformations between equation classes.
2. Rousseau, C. (2023). “The Equivalence Problem in Analytic Dynamics for 1-Resonance.” *Arnold Mathematical Journal*, 9, 1–39. DOI: https://doi.org/10.1007/s40598-021-00196-6. Reviews analytic conjugacy and orbital equivalence, normal forms, resonances and cases where transformations to normal forms diverge.
3. Katok, A. & Hasselblatt, B. (1995). *Introduction to the Modern Theory of Dynamical Systems*, Chapter 2, “Equivalence, Classification, and Invariants.” DOI: https://doi.org/10.1017/CBO9780511809187.004. Formalizes equivalence and conjugacy in terms of homeomorphisms and diffeomorphisms and relates these to orbit structure.
4. Haller, G. & Kaszás, B. (2024). “Data-driven linearization of dynamical systems.” *Nonlinear Dynamics*, 112, 18639–18663. DOI: https://doi.org/10.1007/s11071-024-10026-x. Provides conditions and a local, reduced-dynamics interpretation for data-driven linearization; explicitly warns against assuming broad validity from fitted linear models.
5. Grobman–Hartman and Sternberg–Chen linearization results are theorem families with explicit hypotheses, not universal licenses to linearize arbitrary nonlinear systems. The validator and future theorem registry must store the exact theorem version and assumptions used.

These sources justify the distinctions and proof obligations above. They do not establish that IThink implements the procedures or that the proposed architecture achieves general model discovery.



---

# A12. AL-201-A43 — Parameterized Model-Family Equivalence and Bifurcation-Structure Correspondence

**Maturity:** L1 — detailed architectural specification; no implementation, completed experiment, or independent empirical validation is claimed.  
**Scope owner:** AL-201.  
**Upstream/downstream interfaces:** AL-204 (bifurcation discovery, critical-transition classification and stability-boundary maps), AL-201-A42 (single-model equivalence and conjugacy), AL-201-A41 (dynamic similarity), AL-140 (typed physical and mathematical models), AL-166 (temporal sampling and uncertainty), AL-199 (world and parameter-space representations).  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## A12.1. Audit finding and scope boundary

AL-201-A42 compares two model versions at a declared fixed parameter setting or over a declared state-space domain. AL-204 already discovers candidate bifurcations, continues solution branches, maps stability boundaries, classifies transitions and estimates uncertainty. Neither ownership should be duplicated.

The remaining integration gap is the comparison of **parameterized families as families**. Two individual models may be equivalent at selected parameter values while their families differ in how equilibria, periodic orbits, invariant sets, stability regions and bifurcation boundaries evolve as parameters vary. Conversely, two parameterized families may have corresponding bifurcation diagrams under a parameter transformation even when their raw parameter coordinates and state coordinates differ.

A family-level claim therefore requires more than a collection of unrelated pointwise matches. It requires an explicit mapping between parameter domains and a compatible family of state-space transformations, with a stated regularity and continuity requirement. A weak, pointwise family correspondence MUST be distinguished from a jointly continuous or differentiable family equivalence.

AL-201-A43 owns the cross-family comparison and correspondence protocol. AL-204 remains the authority for discovering and classifying the bifurcation structures being compared. AL-201-A43 consumes versioned AL-204 outputs; it does not independently rediscover bifurcations or certify an unverified boundary.

## A12.2. Formal object and relation classes

Let the first family be

`\dot{x}=f(x,\alpha), \quad x\in X_1,\; \alpha\in P_1`

and the second family be

`\dot{y}=g(y,\beta), \quad y\in X_2,\; \beta\in P_2.`

For discrete-time families, replace vector fields with maps `F_\alpha` and `G_\beta`. Model kind and time semantics MUST match or be related by a separately declared transformation contract.

The system MUST distinguish:

1. **Pointwise family match:** individual parameter pairs are compared independently; no family continuity is claimed.
2. **Weak parameterized topological equivalence:** a parameter-space homeomorphism `p:P_1\to P_2` and parameter-indexed state-space homeomorphisms `h_\alpha` correspond orbits at `\alpha` and `p(\alpha)`, preserving time direction. The definition does not by itself require joint continuity of `(x,\alpha)\mapsto(h_\alpha(x),p(\alpha))`.
3. **Joint family equivalence:** the combined map on state-parameter product spaces has the declared continuity and invertibility properties.
4. **Parameterized time-preserving conjugacy:** the family correspondence preserves the same time parameter for every parameter in the declared domain.
5. **Parameterized orbital equivalence:** oriented orbits correspond, but a declared positive time reparameterization may vary with state and parameter.
6. **Differentiable family equivalence:** the parameter map and state map have a specified differentiability class jointly in state and parameter.
7. **Local bifurcation equivalence:** the families correspond only in neighbourhoods of a specified bifurcation point in state and parameter spaces.
8. **Bifurcation-diagram correspondence:** the parameter map sends certified bifurcation strata and adjacent dynamical regions to corresponding strata and regions, under a declared classification.
9. **Approximate diagram correspondence:** numerically estimated strata or sampled diagrams align within declared tolerances; this is not an exact equivalence.
10. **Structural resemblance:** selected diagrams or invariant summaries look similar without a verified parameterized transformation.

The classification MUST store whether the family map is pointwise, weak, jointly continuous, differentiable, local or global. A family of pointwise maps is not silently promoted to a jointly continuous family map.

## A12.3. Mathematical obligations

A parameterized state transformation `y=h_\alpha(x)` and parameter map `\beta=p(\alpha)` for continuous-time systems must satisfy, for each admissible `\alpha`,

`D_x h_\alpha(x) f(x,\alpha)=g(h_\alpha(x),p(\alpha))`

when exact time-preserving conjugacy is claimed.

For a differentiable joint transformation `H(x,\alpha)=(h_\alpha(x),p(\alpha))`, the system MUST additionally check the declared regularity of `H`, its inverse and the parameter map. Parameter dependence of the state transformation cannot be ignored when differentiating with respect to parameters or constructing transformed bifurcation conditions.

For discrete-time families, the intertwining identity is

`h_\alpha(F_\alpha(x))=G_{p(\alpha)}(h_\alpha(x)).`

A parameter homeomorphism must be bijective on the declared parameter domains. A local diffeomorphism is not a global parameter-space equivalence unless global injectivity, surjectivity and boundary behaviour are established.

For a bifurcation stratum `B_1\subseteq P_1` and its counterpart `B_2\subseteq P_2`, a diagram-correspondence claim requires at least:

- the declared parameter map sends the certified portion of `B_1` to the corresponding portion of `B_2`;
- the inverse map returns the corresponding portion, where a two-sided equivalence is claimed;
- the classification labels agree at the required level (for example, fold/saddle-node, cusp, Hopf, period-doubling), subject to the same model class and theorem assumptions;
- codimension and incidence relations are preserved when the selected equivalence notion requires them;
- adjacent parameter regions have corresponding qualitative classifications;
- uncertainty and unclassified boundary segments remain explicit.

Matching the visual shape of two curves is insufficient. A numerical fit between sampled curves is an approximate diagram correspondence unless the parameter transformation and boundary identities are established.

## A12.4. Data contracts

### A12.4.1. `ParameterizedModelFamily`

Required fields:

- `family_id`, immutable `family_version`, model kind and equation/map representation.
- `state_space_contract`: variables, units, domain, boundary conditions and state constraints.
- `parameter_space_contract`: named parameters, units, allowed ranges, topology, constraints and parameter dependencies.
- `time_semantics`: continuous, discrete, hybrid or explicitly declared alternative.
- `validity_domain`: state and parameter subsets on which the model is supported.
- `provenance_ref`, `assumption_set_ref`, `model_uncertainty_ref`.
- `branch_and_boundary_refs`: versioned AL-204 branch, invariant-set and bifurcation-boundary records.

### A12.4.2. `ParameterizedTransformationCandidate`

Required fields:

- `candidate_id`, source and target family IDs and versions.
- `parameter_map` and declared inverse or inverse-proof obligation.
- `state_map` as a function of state and parameter, with explicit dependency declarations.
- `time_map` and `time_change_factor`, where applicable.
- `source_parameter_domain`, `target_parameter_domain`, `excluded_sets`, `singularity_sets`.
- `regularity_class`: pointwise, continuous, C1, Ck, smooth, analytic or unknown.
- `joint_dependence_claim`: false, true or unknown.
- `generation_method`: user-supplied, analytic, symbolic, numerical fit or other.
- `candidate_status`: unverified, partially verified, exact obligations discharged, approximate, rejected or inconclusive.

### A12.4.3. `BifurcationStratumCorrespondence`

Required fields:

- source and target AL-204 stratum references and versions.
- `source_stratum_type`, `target_stratum_type`, `codimension`.
- `parameter_map_ref`, mapped segment/patch and coverage.
- `adjacency_signature`: adjacent parameter regions and their certified regime labels.
- `incidence_relations`: intersections, endpoints, cusps, higher-codimension intersections and boundary relations.
- `uncertainty_contract`: location uncertainty, classification confidence and unresolved intervals.
- `evidence_class`: theorem-backed, symbolic, computer-assisted, numerical, observational or mixed.
- `unmatched_components` and `unresolved_correspondences`.

### A12.4.4. `ParameterizedFamilyEquivalenceAssessment`

Required fields:

- `assessment_id`, both immutable family references, transformation reference.
- `relation_class`, `scope_class`, `parameter_coverage`, `state_domain_coverage`.
- `parameter_map_invertibility`, `state_map_invertibility`, `joint_regularity`.
- `time_semantics_assessment`, `family_equation_residual`.
- `bifurcation_correspondence_set`, `region_correspondence_set`.
- `unmatched_strata`, `counterexamples`, `unresolved_conditions`.
- `uncertainty_and_sampling_design`, `resource_usage`.
- `review_status`, `reviewer`, `supersedes`.

## A12.5. Procedure AL-201-A43-01 — Establish family comparison scope

1. Load both immutable family versions and verify their provenance.
2. Verify model kind, state dimension, parameter dimension, time semantics and domain contracts.
3. Identify the requested relation class from A12.2.
4. Determine whether the comparison is global over parameter domains, local near one bifurcation, restricted to a connected parameter region, or limited to sampled parameter points.
5. Declare which AL-204 branch and boundary records are inputs.
6. Reject unversioned bifurcation diagrams or unlabeled axes.
7. Record parameter constraints, units, non-independent parameters and excluded regions.
8. Return `FAMILY_SCOPE_UNDEFINED` when the required domains or family semantics are absent.

## A12.6. Procedure AL-201-A43-02 — Normalize parameter-space semantics

1. Build a typed parameter registry for both families.
2. Match parameters by meaning and role, not by variable name alone.
3. Record units, scales, ranges, sign constraints and dependencies.
4. Separate control parameters, nuisance parameters, environmental variables and fitted coefficients.
5. Identify constrained parameter manifolds and boundary faces.
6. Determine whether the parameter-space map must preserve orientation, boundaries, ordering or a physical interpretation.
7. Preserve alternative parameter correspondences when more than one is mathematically admissible.
8. Do not equate parameter axes merely because their numerical ranges look similar.

## A12.7. Procedure AL-201-A43-03 — Generate and verify parameter maps

1. Accept user-supplied parameter maps with provenance.
2. Generate bounded candidates from affine, nonsingular linear, monotone scalar, declared polynomial and problem-specific transformations.
3. Verify that each candidate maps the declared source parameter domain into the target domain.
4. Establish injectivity, surjectivity and inverse regularity separately.
5. Check boundary correspondence and excluded/singular parameter sets.
6. Verify whether the map preserves or changes parameter orientation.
7. Keep numerical curve-fitting candidates separate from exact symbolic candidates.
8. Reject a map that only aligns a finite collection of parameter samples as a global homeomorphism.

## A12.8. Procedure AL-201-A43-04 — Construct the parameter-dependent state transformation

1. Generate or load `h_\alpha` with explicit state and parameter dependencies.
2. Determine whether the state map is merely pointwise or jointly regular in `(x,\alpha)`.
3. Verify state-domain and codomain correspondence for each declared parameter region.
4. Verify inverse maps and regularity at each relevant parameter value.
5. Check continuity across parameter boundaries and branch changes.
6. Detect discontinuities, singularities and branch switching in the transformation itself.
7. Store separate local transformations when no single global family map exists.
8. Never infer joint continuity from successful checks at finitely many parameter samples.

## A12.9. Procedure AL-201-A43-05 — Verify family-level dynamical correspondence

1. For continuous-time families, evaluate the vector-field intertwining identity at the declared symbolic or theorem-backed level.
2. For discrete-time families, evaluate the map intertwining identity.
3. Verify the identity over state and parameter domains, not only at selected points, when an exact global claim is made.
4. Check parameter dependence of derivatives and any chain-rule terms required by the transformation.
5. Distinguish exact symbolic equality, conditional equality under assumptions, computer-assisted proof, numerical residual and observational fit.
6. Check existence, uniqueness and continuation assumptions relevant to the compared solutions.
7. Record whether correspondence holds for every parameter, a connected subregion, a finite set or a sampled subset.
8. If only pointwise correspondences exist, do not report joint family equivalence.

## A12.10. Procedure AL-201-A43-06 — Import and audit bifurcation structures

1. Retrieve versioned AL-204 branch, invariant-set, regime and bifurcation-stratum records.
2. Check that the source and target records use compatible definitions and classification granularity.
3. Preserve AL-204 uncertainty estimates, unclassified segments and method provenance.
4. Reject stale or incomplete records as exact comparison evidence.
5. Do not recompute or overwrite AL-204 classifications inside AL-201.
6. Request additional AL-204 analysis when a required branch or boundary is missing.
7. Store all imported records as immutable source references.

## A12.11. Procedure AL-201-A43-07 — Match bifurcation strata and codimension

1. Map candidate source boundary points or patches through the parameter map.
2. Match them to target strata by type, codimension, incidence and adjacent regime signatures.
3. Check whether intersections and higher-codimension points correspond.
4. Verify whether the local state transformations satisfy the corresponding local equivalence obligations.
5. Distinguish same bifurcation label from full local family equivalence.
6. Preserve unmatched, split, merged and ambiguous components.
7. Check whether apparent boundary correspondence is an artifact of projection or parameter sampling.
8. Report partial coverage rather than forcing a one-to-one matching.

## A12.12. Procedure AL-201-A43-08 — Compare adjacent parameter regions

1. Partition the declared parameter domains using certified AL-204 strata and explicitly marked uncertain boundaries.
2. Assign each connected region its versioned qualitative regime signature.
3. Map source regions through the parameter transformation.
4. Compare equilibria counts, periodic-orbit classes, stability types, invariant-set classes and other declared qualitative properties.
5. Check adjacency relations across each matched boundary.
6. Preserve regions whose classification is unknown or incomplete.
7. Distinguish topological regime agreement from quantitative parameter-response agreement.
8. Do not infer the same physical mechanism from matching regime labels.

## A12.13. Procedure AL-201-A43-09 — Test family-level counterexamples

1. Search parameter values near every matched and unmatched boundary.
2. Test points on both sides of each candidate bifurcation stratum.
3. Test boundary intersections and higher-codimension neighbourhoods.
4. Search for changes in branch count, stability, periodicity, basin structure or invariant sets that violate the proposed correspondence.
5. Test parameter-map singularities, folds, boundary collapses and disconnected components.
6. Test state-map discontinuity across parameter values.
7. Minimize counterexamples in both state and parameter dimensions.
8. Store counterexamples as permanent assessment evidence; do not silently repair the map.

## A12.14. Procedure AL-201-A43-10 — Quantify uncertainty and coverage

1. Separate uncertainty in model coefficients, parameter mapping, state mapping and AL-204 boundary locations.
2. Record parameter sampling density and adaptive refinement rules.
3. Estimate unresolved boundary intervals and unobserved parameter volume.
4. Do not interpret absence of detected counterexamples as proof of absence.
5. Distinguish numerical solver uncertainty from uncertainty in the underlying model.
6. Track sensitivity of the correspondence to parameter perturbations.
7. Mark each parameter region as certified, conditionally supported, approximate, unresolved or unsearched.
8. Preserve the full coverage mask and the search frontier.

## A12.15. Procedure AL-201-A43-11 — Classify family equivalence

1. Determine the strongest relation class whose obligations are discharged.
2. Require a parameter-space homeomorphism for a global topological family-equivalence claim.
3. Require joint regularity only when the selected relation demands it; report weak pointwise family correspondence separately.
4. Require the correct time-preservation or time-reparameterization condition.
5. Require bifurcation-stratum and adjacent-region correspondence only when claiming equivalence of bifurcation diagrams.
6. Report local, regional and global claims separately.
7. Keep exact, conditional, computer-assisted, numerical and observational evidence classes distinct.
8. Preserve all failed and unknown obligations.

## A12.16. Procedure AL-201-A43-12 — Register and govern reusable family knowledge

1. Create an immutable assessment linked to both family versions and all AL-204 source records.
2. Store the parameter map, state maps, inverse proofs, regularity claims and coverage masks.
3. Register matched and unmatched bifurcation strata.
4. Attach counterexamples, uncertainty and reproducibility instructions.
5. Require independent review before the result becomes a reusable transfer rule.
6. Require human approval before persistent knowledge promotion or canonical model replacement.
7. Keep previous family assessments and AL-204 source versions immutable.
8. Never trigger physical control or system actuation from a family-equivalence assessment.

## A12.17. Invariants and prohibitions

- **INV-201-A43-01:** family equivalence is not inferred from isolated pointwise model matches.
- **INV-201-A43-02:** parameter semantics, domains, units and constraints are explicit.
- **INV-201-A43-03:** parameter-map invertibility is checked separately from local nonsingularity.
- **INV-201-A43-04:** weak pointwise family correspondence is not promoted to joint continuity.
- **INV-201-A43-05:** time-preserving conjugacy is not conflated with orbit correspondence.
- **INV-201-A43-06:** bifurcation discovery and classification remain owned by AL-204.
- **INV-201-A43-07:** approximate diagram alignment is not exact bifurcation equivalence.
- **INV-201-A43-08:** codimension, incidence and adjacent-region structure are checked when claimed.
- **INV-201-A43-09:** finite parameter sampling cannot establish global family equivalence.
- **INV-201-A43-10:** uncertain or unclassified AL-204 boundaries remain uncertain.
- **INV-201-A43-11:** matching bifurcation diagrams do not establish physical or causal mechanism identity.
- **INV-201-A43-12:** all family maps, source records, assumptions and counterexamples are versioned.
- **INV-201-A43-13:** resource exhaustion produces incomplete coverage, not a negative result.
- **INV-201-A43-14:** no automatic persistent self-modification, model replacement or actuation is allowed.

## A12.18. Error conditions and recovery

- `FAMILY_SCOPE_UNDEFINED`: family domains or model semantics are missing. Recovery: complete typed family contracts.
- `PARAMETER_SEMANTICS_MISMATCH`: parameter meaning, units or constraints are incompatible. Recovery: define a justified parameter correspondence or reject the match.
- `PARAMETER_MAP_NOT_INVERTIBLE`: proposed global map lacks bijection/inverse. Recovery: restrict to a proven local domain or downgrade relation.
- `STATE_MAP_NOT_JOINTLY_REGULAR`: pointwise maps do not form the claimed continuous/differentiable family. Recovery: downgrade to weak correspondence or split into regions.
- `FAMILY_INTERTWINING_FAILED`: transformed equations/maps do not correspond. Recovery: preserve counterexample and reject candidate.
- `BIFURCATION_SOURCE_STALE`: imported AL-204 evidence references obsolete model versions. Recovery: request a fresh AL-204 run.
- `STRATUM_TYPE_MISMATCH`: matched boundaries have incompatible classification. Recovery: keep unmatched and investigate higher-codimension or alternate mechanisms.
- `CODIMENSION_MISMATCH`: expected codimension is not preserved. Recovery: downgrade or reject the family equivalence claim.
- `REGION_ADJACENCY_MISMATCH`: neighbouring regime structure differs. Recovery: partition the domains more finely and preserve the mismatch.
- `PARAMETER_COVERAGE_INCOMPLETE`: only sampled regions were checked. Recovery: mark coverage and schedule adaptive refinement.
- `BOUNDARY_UNCERTAINTY_TOO_HIGH`: source boundary uncertainty prevents classification. Recovery: request AL-204 refinement; do not force a match.
- `FAMILY_SEARCH_BUDGET_EXCEEDED`: search exceeded CPU, memory or refinement budget. Recovery: persist frontier and partial assessment.

## A12.19. Acceptance scenarios

1. Two one-parameter saddle-node families with a verified parameter homeomorphism and state transformation are classified as locally parameterized equivalent within the proved neighbourhood.
2. Two families with individually conjugate sample points but discontinuous parameter-dependent state maps are not classified as jointly continuous family-equivalent.
3. A valid global parameter map with a state map satisfying the family intertwining identity passes the exact obligations.
4. A parameter map that is locally invertible but globally folds the domain fails global equivalence.
5. A family map that reverses parameter orientation is recorded as such; it is not rejected unless orientation preservation is a declared obligation.
6. Two bifurcation curves with similar sampled geometry but no verified parameter map are classified as approximate or structural resemblance.
7. Matched saddle-node strata with different adjacent regime signatures fail diagram correspondence.
8. A cusp intersection that is mapped to a regular fold point fails codimension/incidence correspondence.
9. A source AL-204 boundary with stale model version is rejected as current evidence.
10. A missing target boundary remains unmatched; the algorithm does not fabricate a counterpart.
11. A bifurcation curve with uncertainty intervals wider than the matching tolerance remains unresolved.
12. A finite parameter grid with no observed mismatch does not establish global family equivalence.
13. A state transformation valid only on one side of a bifurcation is not extended across the boundary.
14. A weak pointwise equivalence is reported as weak even when all sampled parameter points pass.
15. A parameter-dependent time change is not reported as time-preserving family conjugacy.
16. Matching family diagrams do not imply common physical mechanism identity.
17. Parameter sampling refinement reaches its budget and returns partial coverage with a resumable frontier.
18. A counterexample near a higher-codimension intersection is preserved and blocks an overbroad global claim.
19. An AL-204 classification is consumed without being duplicated or overwritten by AL-201.
20. All assessments reproduce from immutable model, parameter-map and AL-204 record versions.

## A12.20. CPU-first implementation sequence

M0: typed parameterized-family and parameter-domain contracts.  
M1: affine and monotone parameter-map verification.  
M2: pointwise state-map contracts and inverse checks.  
M3: joint parameter/state regularity checks for supported symbolic classes.  
M4: exact family intertwining for linear and low-degree polynomial systems.  
M5: import and version AL-204 strata and regime records.  
M6: bifurcation-stratum matching and adjacency comparison.  
M7: adaptive parameter-space sampling and uncertainty masks.  
M8: counterexample search and minimization.  
M9: reproducible family assessment and human review.  
M10: integration with AL-201-A42, AL-201-A41, AL-204, AL-140, AL-166 and AL-199.

Initial implementation can use CPU symbolic expression trees, exact rational arithmetic, deterministic continuation outputs from AL-204 and bounded parameter-space grids. GPU acceleration is not required. Adaptive refinement must have deterministic stopping criteria and resumable frontiers.

## A12.21. Scientific basis and evidence boundaries

1. Haschke, R. (2003). *Bifurcations in Discrete-Time Neural Networks — Controlling Complex Network Behaviour with Inputs*. PhD thesis, Bielefeld University, Section 3.1, Definition 3.2. Defines parameterized-system topological equivalence using a parameter-space homeomorphism and parameter-indexed state-space homeomorphisms; distinguishes orbit correspondence from time-preserving conjugacy and discusses weak equivalence where joint continuity in the parameter is not required. Source: https://ni.www.techfak.uni-bielefeld.de/files/Haschke2003-BID.pdf
2. Kuznetsov, Y. A. (1998). *Elements of Applied Bifurcation Theory*, 2nd ed., Springer, Chapter 2. Establishes the concepts of topological equivalence, bifurcation diagrams and structural stability. Source: https://sites2.icmc.usp.br/tiago/index.html/assets/kuznetsov.pdf
3. Balibrea, F., Oliveira, H. M., & Valverde, J. C. (2017). “Topological Equivalences for One-parameter Bifurcations of Scalar Maps.” *Journal of Nonlinear Science*, 27, 661–685. DOI: https://doi.org/10.1007/s00332-016-9347-0. Constructs homeomorphisms establishing topological equivalence for specified one-parameter bifurcation families; the result is scoped to the studied map classes.
4. Glendinning, P. A., & Simpson, D. J. W. (2023). “Normal Forms, Differentiable Conjugacies, and Elementary Bifurcations of Maps.” *SIAM Journal on Applied Mathematics*, 83(2), 816–836. DOI: https://doi.org/10.1137/22M1503701. Shows that strengthened normal forms can provide differentiable conjugacy for specified elementary bifurcations under the paper's assumptions; this does not justify a universal smooth-equivalence assumption for arbitrary families.
5. Palis, J. (1978). “Moduli of Stability and Bifurcation Theory.” *Proceedings of the International Congress of Mathematicians*. Discusses moduli and the distinction between topological equivalence and stronger conjugacy classifications. Source: https://www.mathunion.org/fileadmin/ICM/Proceedings/ICM1978.2/ICM1978.2.ocr.pdf

These sources support the mathematical distinctions and the family-level contract. They do not demonstrate that IThink implements the procedure, that arbitrary model families can be matched, or that a successful numerical diagram match is a theorem.

