# AL083-SW-SEMANTIC-CANONICALIZATION-001 — Детерминированное семантическое представление, канонизация и реконструкция смысла

**Parent profile:** AL083-SW-REQ-INTERPRETATION-001  
**Traceability parent:** AL083-SW-TRACE-001  
**Canonical owner:** AL-AR04-083  
**Data contract:** AL083-SW-DATA-001  
**Validator:** AL083-SW-VALIDATOR-001  
**Version:** 1.0.0-draft  
**Date:** 2026-12-23  
**Status:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Maturity:** documentary algorithm specification; no canonicalizer or semantic equivalence runtime  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

Документ определяет детерминированное представление смысла высказываний и процедуру канонизации, позволяющую сопоставлять разные языковые реализации одной семантической структуры, не уничтожая различия, влияющие на содержание, истинностные условия, обязательства, область действия, причинность, время, роли участников или применимость.

Профиль продолжает AL083-SW-REQ-INTERPRETATION-001. Предшествующий профиль отвечает за извлечение точного текста, структурный контекст, нормативную интерпретацию, атомаризацию и первичную оценку сохранности. Настоящий профиль отвечает за следующий слой: как представить полученную интерпретацию в устойчивой, версионируемой и воспроизводимой форме, сравнивать такие представления и восстанавливать из них формальное содержание.

Ключевые различия:

1. **Текстовая нормализация** приводит представление текста к явно заданной форме; сама по себе не доказывает тождество смысла.
2. **Семантическое представление** фиксирует участников, предикаты, роли, модальность, полярность, кванторы, область действия, условия, время, причинность, контекст и происхождение.
3. **Канонизация** применяет детерминированные, версионированные преобразования к представлению; она не имеет права добавлять отсутствующие факты.
4. **Семантическая эквивалентность** является отдельным результатом сравнения двух представлений в объявленной области и при объявленных предпосылках.
5. **Реконструкция** строит формальное высказывание из семантической структуры; точное восстановление исходного текста выполняется только по неизменяемому первоисточнику и его locator.
6. **Доказательство сохранности** связывает каждое преобразование с исходными фрагментами, применёнными правилами, версиями профилей, ограничениями и проверочными результатами.

Профиль не утверждает, что эквивалентность произвольных высказываний естественного языка всегда алгоритмически разрешима. Неизвестная, неполная или неоднозначная семантика остаётся UNKNOWN / UNRESOLVED. Никакая метрика сходства, уверенность модели, частота совместного употребления, совпадение слов или согласие нескольких моделей не превращает UNKNOWN в EQUIVALENT.

## 2. Каноническая ответственность и запрет дублирования

Профиль является подчинённым расширением существующей линии AL-AR04-083. Он:
- не создаёт новый AL-AR04 этап, отдельную Cognitive Identity, второй World Model, отдельный реестр знаний, вторую память, самостоятельный ontology owner или независимый decision controller;
- не изменяет ответственность AL-073 за единый когнитивный контур и World Model;
- не заменяет AL083-SW-REQ-INTERPRETATION-001, а потребляет его кандидаты и возвращает ссылки на свои представления и оценки;
- не заменяет AL083-SW-TRACE-001 и не устанавливает нормативную силу источника;
- не заменяет AL-067 при разрешении конфликтов и не голосует за победившую интерпретацию;
- не заменяет AL-050 / AL-074 при консолидации и admission долговременной памяти;
- не заменяет AL-034 при обучении и изменении моделей;
- не заменяет AL-072 при трассировке решений и ответственности;
- не заменяет AL-624, который сохраняет собственную модель safety closure и Atomic Closure Obligations;
- не утверждает внешнюю онтологию, словарь, классификатор или набор синонимов без владельца соответствующего домена.

Канонизатор является функцией единого когнитивного цикла. Параллельные анализаторы могут предложить альтернативы, но не становятся независимыми субъектами утверждения.

## 3. Термины и уровни представления

### 3.1. Semantic proposition

Семантическое высказывание — типизированная структура, описывающая содержание утверждения, вопроса, команды, нормы, гипотезы, сообщения, определения или иного речевого акта. Высказывание включает не только предикат, но и его аргументы, роли, область действия, модальность, полярность, условия, временные и контекстные ограничения, атрибуцию и provenance.

### 3.2. Semantic entity и discourse referent

- **SemanticEntity** — идентифицированный или пока неразрешённый объект/понятие в World Model.
- **DiscourseReferent** — ссылка на объект в пределах конкретного дискурса; не тождественна автоматически глобальной сущности.
- **EntityResolution** — отдельное обоснованное связывание discourse referent с SemanticEntity.
- **RoleBinding** — связывание сущности с ролью конкретного предиката/события. Одна сущность может занимать разные роли в разных высказываниях.

Совпадение имени, местоимения, номера, типа или похожего описания не доказывает идентичность сущностей. Различные сущности не сливаются без evidence и доменного owner review.

### 3.3. Predicate, event и relation

- **Predicate** описывает отношение, состояние, свойство, действие или событие.
- **Event** представляет конкретное или обобщённое событие с участниками, временем, местом, фазой и причинными связями.
- **Relation** связывает типизированные узлы с определённой семантикой направления, области и кардинальности.
- **Attribute** — характеристика узла или отношения с типом, единицей, областью действия и происхождением.

Предикат и событие не должны сливаться с его участником. Субъект грамматического предложения не обязан быть агентом действия; пассивный залог, каузатив, инструмент, получатель, источник, бенефициар и экспериенцер должны иметь самостоятельные семантические роли.

### 3.4. Canonical representation

Каноническое представление — результат применения конкретной версии CanonicalizationProfile к одной принятой семантической альтернативе. Оно включает:
- исходный идентификатор представления и версию;
- scope и контекст сравнения;
- типизированный граф и упорядоченные выражения;
- неразрешённые ссылки, неизвестные поля и ограничения;
- применённые правила и их версии;
- ссылку на исходные фрагменты и интерпретацию;
- результаты проверок инвариантов;
- canonical payload и его digest, если алгоритм сериализации утверждён владельцем.

Канонический digest — идентификатор точного сериализованного payload при указанном профиле, а не доказательство истинности, полноты, авторства или эквивалентности.

### 3.5. Semantic equivalence

Эквивалентность всегда имеет тип и область:
- **BYTE_IDENTICAL** — байтовое совпадение исходного текста;
- **LEXICALLY_NORMALIZED_EQUAL** — совпадение после ограниченной текстовой нормализации;
- **STRUCTURALLY_IDENTICAL** — совпадение типизированных структур при точном профиле;
- **FORMALLY_EQUIVALENT** — доказанная эквивалентность в указанном формальном фрагменте и при перечисленных предпосылках;
- **DOMAIN_EQUIVALENT** — эквивалентность по утверждённым правилам домена и с owner evidence;
- **PRAGMATICALLY_SIMILAR** — сходство коммуникативной функции, которое не означает тождества условий истинности;
- **NOT_EQUIVALENT** — найдено существенное различие;
- **UNKNOWN** — доказательств недостаточно;
- **UNRESOLVED** — существует несколько интерпретаций, требующих арбитража.

Нельзя заменять эти исходы одним Boolean или единым similarity score.

## 4. Архитектура семантического представления

### 4.1. Раздельные слои

Представление разделяется на слои, которые нельзя незаметно сворачивать друг в друга:

1. **Lexical layer:** исходные токены, языковые формы, морфология, леммы, пунктуация, границы и альтернативы распознавания.
2. **Syntactic layer:** зависимости, constituent structure, согласование, пассив/актив, эллипсис и область синтаксических модификаторов.
3. **Predicate-argument layer:** предикаты, события, аргументы и семантические роли.
4. **Logical layer:** AND, OR, XOR, NOT, implication, biconditional, quantifiers, scope и typed expressions.
5. **Deontic / modal layer:** obligation, prohibition, permission, recommendation, possibility, necessity, intention, belief, uncertainty, reported speech.
6. **Temporal / spatial / measurement layer:** интервалы, последовательности, точки времени, зоны, координатные системы, величины, единицы, точность и допуски.
7. **Discourse layer:** coreference, deixis, anaphora, ellipsis, speaker, addressee, quotation, attribution, presupposition и discourse relations.
8. **Context layer:** предметная область, документ, версия, jurisdiction, scope, assumptions, definitions и local conventions.
9. **Epistemic layer:** asserted, observed, measured, inferred, hypothesized, quoted, disputed, unknown, model-generated.
10. **Provenance layer:** source snapshot, exact source spans, extraction version, parser version, owner decision, evidence references и transformation history.

Отсутствие значения, неизвестное значение, неприменимое значение, пустое множество и явно отрицательное значение — разные состояния. NULL не используется как универсальный контейнер всех этих случаев.

### 4.2. Semantic frame

Каждый frame содержит как минимум:
- frameId и frameType;
- predicateId / eventType;
- typed role bindings;
- polarity и scope;
- modality / deontic force;
- quantifier bindings;
- argument cardinality;
- condition and exception expressions;
- temporal and spatial constraints;
- measurement/value constraints;
- discourse attribution and epistemic status;
- context/scope binding;
- source segment and provenance references;
- resolution state and limitations.

### 4.3. Ролевые связи

Роли должны быть типизированы и привязаны к предикату. Минимальный набор примеров ролей не является закрытым словарём: AGENT, PATIENT, THEME, EXPERIENCER, STIMULUS, INSTRUMENT, MEANS, SOURCE, DESTINATION, RECIPIENT, BENEFICIARY, POSSESSOR, LOCATION, TIME, CAUSE, PURPOSE, CONDITION, STANDARD, MEASURE, RESULT, OWNER, AUTHORITY, SPEAKER, ADDRESSEE.

Словарь ролей хранится как версионируемая доменная информация, а не как жёстко зашитый исчерпывающий enum в runtime. Неизвестная роль сохраняется с исходной меткой и состоянием UNRESOLVED. Нельзя автоматически заменять UNKNOWN_ROLE на наиболее частую роль.

### 4.4. Граф и выражения

Граф представляет сущности, события, состояния, понятия, документы и отношения. Логические выражения сохраняются как типизированный AST с явным порядком операндов, областями действия и ссылками на графовые узлы.

Одна лишь графовая связность не заменяет логическую структуру: AND, OR, XOR, NOT, implication, quantifier scope и условные зависимости представлены явно. Вложенное отрицание, область квантора и оператор деонтической модальности должны быть восстанавливаемы без эвристического угадывания.

## 5. Канонизация: разрешённые и запрещённые преобразования

### 5.1. Базовое правило

Преобразование разрешено только если:
1. оно перечислено в конкретной версии CanonicalizationProfile;
2. его предусловия выполнены;
3. его область действия зафиксирована;
4. оно детерминировано;
5. оно сохраняет все значимые различия;
6. оно записано в transformation ledger;
7. оно может быть повторно воспроизведено;
8. его результат прошёл соответствующие инварианты.

Никакое преобразование не может молча выбрасывать неизвестное поле, неподдерживаемый оператор, неоднозначную роль, источник, отрицание, модальность, единицу, временное ограничение или исключение.

### 5.2. Допустимые нормализации — только при соблюдении условий

- Unicode normalization — только в объявленной форме и с сохранением исходной последовательности code points и source offsets; нельзя нормализовать содержимое, если это меняет идентификатор, цитату, код, математический символ или юридически значимый текст.
- Удаление чисто типографических различий — только при доказанном отсутствии семантической функции и с сохранением исходной формы.
- Приведение идентификаторов к каноническому виду — только для идентификаторов с объявленной схемой и namespace.
- Нормализация чисел — только в точной decimal/rational форме, сохраняя исходную точность, scale, значащие нули, диапазон и единицу.
- Преобразование единиц — только по утверждённому точному коэффициенту, сохранению размерности, системы единиц, округления и исходного значения.
- Сортировка операндов AND/OR — только для чистых, неупорядоченных и одинаково scoped логических операндов, когда порядок не кодирует приоритет, время, последовательность, причинность, short-circuit semantics или discourse focus.
- Альфа-переименование связанных переменных — только при корректном сохранении области связывания и без захвата свободных переменных.
- Замена синонима на доменный concept ID — только при однозначном, версионированном, контекстно применимом owner-approved mapping с provenance.

### 5.3. Запрещённые автоматические преобразования

Запрещено:
- удалять или переставлять NOT, ONLY IF, UNLESS, XOR, implication, quantifier или deontic operator;
- менять порядок вложенных кванторов;
- считать «каждый», «любой», «некоторые», «не менее одного», «ровно один» и «большинство» взаимозаменяемыми;
- считать «может», «должен», «обязан», «запрещено», «разрешено» и «рекомендуется» эквивалентными;
- превращать корреляцию в причинность или цель в причинный факт;
- превращать временную последовательность в причинную связь;
- сливать агента, инструмент, владельца, исполнителя, автора, адресата и получателя;
- выводить отсутствующее значение из типичного поведения, вероятности или внешнего знания;
- считать отсутствие упоминания отрицанием;
- превращать неизвестное в false, ноль, пустую строку или пустое множество;
- заменять точный интервал средней точкой или округлённым числом;
- устранять двусмысленность выбором наиболее вероятного parse;
- превращать цитируемое высказывание в утверждение автора;
- превращать гипотезу, пример, метафору, вопрос или мнение в установленный факт;
- схлопывать два события только потому, что у них совпадают предикат и участники;
- схлопывать два объекта по совпадению имени или класса;
- удалять контекст, юрисдикцию, временную версию определения или область применимости.

### 5.4. Коммутативность и порядок

Порядок операндов может быть нормализован только если профиль доказывает коммутативность данного оператора в указанном семантическом фрагменте и отсутствуют побочные/прагматические/временные эффекты. Порядок событий, причин, действий, условий исполнения, этапов процедуры, словесной цитаты и аргументов с позиционной семантикой сохраняется.

Для AND/OR canonical ordering производится по полному каноническому представлению операндов, а не по тексту, локальному ID или порядку поступления. Если структурное равенство операндов не доказано, порядок остаётся исходным и состояние фиксируется как ORDER_PRESERVED_UNRESOLVED.

### 5.5. Числа, интервалы и размерности

Величина хранит exact lexical value; normalized exact value (decimal string или rational numerator/denominator); unit identifier и unit system; dimension vector; inclusive/exclusive boundaries; precision, scale, uncertainty и rounding mode; reference temperature/pressure/standard conditions, если применимо; source span и conversion rule/version.

Нельзя преобразовывать десятичное значение в binary floating point как единственную форму истины. Нельзя терять знак, scale, значащие нули, точность измерения, допуск или включённость границ. Диапазон [a,b] не равен (a,b), а tolerance не равен measurement uncertainty.

### 5.6. Время и причинность

Время хранится с типом: instant, interval, duration, recurrence, ordering constraint, deadline, relative time или unknown. Часовой пояс, календарь, точность и система отсчёта указываются явно. Relative time без якоря остаётся unresolved.

CAUSES, ENABLES, PRECEDES, OVERLAPS, CONTAINS, DURING, UNTIL, AFTER, BEFORE, PURPOSE_OF и CONDITION_FOR — различные отношения. Нельзя выводить одно из другого без отдельного правила и evidence.

## 6. Область эквивалентности и предпосылки

Каждое сравнение получает неизменяемый EquivalenceScope:
- сравниваемые representation IDs и версии;
- canonicalization profile ID/version;
- языковые и доменные профили;
- версии словарей, онтологий и mappings;
- source context и definitions;
- time/jurisdiction/scope assumptions;
- open-world или closed-world assumption;
- логический фрагмент и поддерживаемые операторы;
- трактовку неизвестных и неполных значений;
- уровень сравнения: lexical, structural, formal, domain или pragmatic;
- допустимые abstraction/refinement relations;
- exclusions и known blind spots.

Эквивалентность вне этого scope не заявляется. Если одно представление содержит больше информации, чем другое, результат может быть REFINEMENT / SUBSUMPTION, а не EQUIVALENT. Направление отношения обязательно: A entails B не означает B entails A.

Для нормативных высказываний сравнение включает деонтическую силу, носителя обязанности, адресата, объект, условия, исключения, юрисдикцию, срок, применимость и authority attribution. Сходство описания действий не доказывает эквивалентность нормативных обязательств.

## 7. Детерминированный алгоритм

### Phase 0 — Freeze comparison context
1. Получить exact source snapshot, interpretation assessment и выбранную parse alternative.
2. Проверить immutable identifiers, digests, parser version и source bindings.
3. Зафиксировать canonicalization profile, scope, ontology versions, unit registry versions и language profile.
4. Проверить, что все необходимые owner-approved mappings доступны.
5. Если любой required binding неизвестен или устарел — вернуть BLOCKED / UNKNOWN, не использовать fallback.

### Phase 1 — Validate semantic input
1. Проверить структуру frame, graph, AST, role bindings и provenance.
2. Проверить обязательные поля, типы, cardinality и reference resolution.
3. Выделить unknown, unresolved, not-applicable и absent состояния.
4. Проверить, что source segments и context closure доступны.
5. Не исправлять malformed input эвристически; сохранить исходный кандидат и issue list.

### Phase 2 — Preserve lexical and syntactic lineage
1. Сохранить исходные token sequence и syntactic alternatives.
2. Привязать semantic nodes к точным source segments.
3. Зафиксировать разночтения OCR/ASR и неоднозначные границы.
4. Сохранить quote boundaries, speaker attribution, code spans, mathematical notation и table coordinates.
5. Любая потеря исходной привязки становится explicit preservation issue.

### Phase 3 — Resolve referents and roles
1. Разрешать coreference только в пределах заявленного контекста и evidence.
2. Сохранять отдельные discourse referents до доказанного entity resolution.
3. Сопоставлять семантические роли с версионированным доменным словарём.
4. Хранить исходную роль, mapped role, mapping rule и rationale.
5. Неизвестная или конкурирующая роль остаётся альтернативой/UNRESOLVED.

### Phase 4 — Build typed semantic graph and expression AST
1. Создать nodes для entities, events, states, concepts, propositions и discourse acts.
2. Создать typed role bindings и relations.
3. Построить logical AST с точным operator scope.
4. Включить modality, polarity, quantifiers, conditions, exceptions и temporal/measurement constraints.
5. Сохранить distinction между asserted, quoted, inferred, hypothesized, observed и model-generated.
6. Проверить отсутствие dangling references и непреднамеренного смешения node types.

### Phase 5 — Apply profile-approved normalization rules
1. Применить только перечисленные правила выбранной версии профиля.
2. Каждое правило записать в transformation ledger с input/output refs, preconditions, result, evidence и rule version.
3. Отдельно отметить no-op, rejected, unsupported и unresolved transformations.
4. Не использовать непредусмотренные rewrite rules или неявные словарные подстановки.
5. При нарушении предусловия сохранить исходную структуру без преобразования.

### Phase 6 — Canonical graph and AST ordering
1. Зафиксировать типы узлов, edge directions, role labels и expression scopes.
2. Определить детерминированный порядок сериализации без зависимости от insertion order, locale, runtime hash map или случайных ID.
3. Сортировать только доказанно неупорядоченные множества.
4. Сохранять порядок всех семантически упорядоченных элементов.
5. При циклах, симметричных подграфах или неразрешимой канонической нумерации не заявлять graph-isomorphism canonical identity; сохранять стабильный локальный representation snapshot и UNKNOWN для глобальной эквивалентности.

### Phase 7 — Canonical serialization and digest
1. Сериализовать только типизированные данные, а не свободный текстовый пересказ.
2. Явно включить profile ID/version, schema version, scope, semantic nodes, relations, expressions, unknowns и transformation ledger reference.
3. Сохранить исходные decimal/rational values без потерь.
4. Применять JSON Canonicalization Scheme (RFC 8785) только если это отдельно одобрено AL-083 owner для данного contract version; до этого JCS — кандидат, не принятое runtime правило.
5. Вычислить digest только после фиксации exact serialization profile.
6. Digest не доказывает корректность parse, completeness, equivalence или authority.

### Phase 8 — Verify semantic invariants

Проверить:
- субъект/агент/объект/инструмент/получатель не перепутаны;
- роли не потеряны и не слились;
- polarity, negation scope и deontic modality совпадают;
- quantifier kind, order и scope совпадают;
- logical operator and operand scope preserved;
- conditions, exceptions, ONLY IF / UNLESS preserved;
- exact numeric values, units, ranges, tolerances and boundary inclusivity preserved;
- temporal and causal relations preserved;
- attribution, quotation and epistemic status preserved;
- entity identity and unresolved references preserved;
- all source spans and semantic nodes have coverage disposition;
- no unapproved transformation occurred.

### Phase 9 — Compare representations
1. Установить exact EquivalenceScope.
2. Сравнить structural identity.
3. Если structural identity отсутствует, выбрать только разрешённый formal/domain comparison method.
4. Вернуть типизированный outcome и список доказательств/различий.
5. Отдельно представить directional entailment, refinement, contradiction и pragmatic similarity.
6. Не вычислять итоговый PASS из усреднения score или голосования моделей.

### Phase 10 — Reconstruct semantic expression
1. Построить формальное выражение из canonical AST без потери operator scope.
2. Построить читаемый semantic paraphrase с явным указанием unresolved fields.
3. Сохранить ссылки на исходные spans для каждой восстановленной части.
4. Не подставлять в текст отсутствующие участники, причины, цели, значения или временные якоря.
5. Отметить элементы, для которых отсутствует детерминированная surface realization.

### Phase 11 — Round-trip and preservation assessment
1. Сравнить source interpretation → canonical representation → reconstructed expression.
2. Проверить coverage каждого semantic dimension.
3. Проверить, что reconstruction не содержит добавленных утверждений и не потеряла обязательных элементов.
4. Сопоставить точный source quote отдельно от semantic paraphrase.
5. Записать all issues, unsupported fragments, unresolved alternatives и reviewer requirements.
6. Если round-trip не пройден, сохранить неудачный результат как evidence, не переписывать вход задним числом.

### Phase 12 — Freeze result and route review
1. Создать immutable CanonicalizationAssessment и ReconstructionAssessment references.
2. Привязать их к существующему RequirementExtractionAssessment / NormativeRequirementBinding и AL-083 ChangeRecord.
3. Передать domain conflict в AL-067, source/owner issue в AL083-SW-TRACE, memory admission в AL-050/074, safety closure в AL-624.
4. Не менять source status, requirement authority, policy status, memory status или lifecycle.
5. Отметить profile maturity, known limitations и точный перечень не выполненных проверок.

## 8. Реконструкция: три независимых результата

### 8.1. Exact source reconstruction

Восстановление исходного фрагмента выполняется чтением exact immutable source bytes/text по сохранённому locator и digest. Никакая семантическая модель не считается достаточным основанием для восстановления точной пунктуации, пробелов, OCR glyphs, форматирования или исходного языка.

### 8.2. Formal reconstruction

Формальное выражение генерируется из AST с явными скобками, типами операторов, кванторами, связками, ролями и ограничениями. Оно должно быть машинно-проверяемым в объявленном формальном фрагменте. Неподдерживаемые конструкции маркируются, а не пропускаются.

### 8.3. Human-readable semantic reconstruction

Человекочитаемое изложение обязано:
- сохранять модальность и полярность;
- сохранять субъектов, объекты и роли;
- сохранять кванторы, границы, условия и исключения;
- сохранять время, причинность и атрибуцию;
- явно обозначать unknown/unresolved;
- различать прямую цитату и перефразирование;
- содержать ссылки на исходные фрагменты.

Человекочитаемый текст — проекция представления, а не новый источник истины.

## 9. Доказательство полноты и сохранности

Полнота не сводится к одной цифре. Assessment содержит независимые измерения:
- source span coverage;
- lexical/syntactic coverage;
- predicate and argument coverage;
- semantic role coverage;
- logical operator and scope coverage;
- deontic/modal coverage;
- quantifier and polarity coverage;
- numeric/unit/range coverage;
- temporal/spatial/causal coverage;
- discourse/coreference/attribution coverage;
- context/definition/scope coverage;
- provenance coverage;
- reconstruction coverage;
- unresolved/unsupported content inventory.

Для каждого измерения фиксируются denominator, exclusions, evidence, status, limitations и reviewer. Неизвестный знаменатель не равен 100%. Отсутствие обнаруженных проблем не является доказательством отсутствия проблем.

Итоговые состояния: PRESERVED, PARTIALLY_PRESERVED, OMITTED, DISTORTED, INVENTED, UNRESOLVED, NOT_APPLICABLE_WITH_REASON, NOT_ASSESSED. Любой обязательный элемент со статусом OMITTED, DISTORTED или INVENTED блокирует положительное заключение о сохранности. UNRESOLVED блокирует утверждение эквивалентности, если он влияет на сравниваемое содержание. NOT_ASSESSED не считается PASS.

## 10. Модель неопределённости и альтернатив

1. Каждая неоднозначная интерпретация хранится отдельной ParseAlternative.
2. Альтернативы не сливаются в усреднённую структуру.
3. Каждая альтернатива содержит исходные spans, предпосылки, rationale, parser version и статус.
4. Если альтернативы приводят к различным обязательствам, субъектам, scope, истинностным условиям или действиям, результат сравнения остаётся UNRESOLVED.
5. Вероятность может использоваться только как вспомогательная диагностическая метрика, но не как authority или proof.
6. Новая версия parser/profile создаёт новую assessment; старые результаты не перезаписываются.
7. Owner adjudication хранится отдельно с точным scope и authority evidence.

## 11. Ошибки и восстановление

Классы ошибок: INPUT_NOT_IMMUTABLE; SOURCE_BINDING_MISSING; SOURCE_SPAN_UNRESOLVED; CONTEXT_CLOSURE_INCOMPLETE; PARSE_ALTERNATIVE_AMBIGUOUS; ROLE_BINDING_UNKNOWN; ENTITY_IDENTITY_UNRESOLVED; OPERATOR_SCOPE_UNSUPPORTED; QUANTIFIER_SCOPE_UNSUPPORTED; MODALITY_NOT_PRESERVED; NEGATION_SCOPE_CHANGED; UNIT_CONVERSION_UNVERIFIED; TEMPORAL_ANCHOR_MISSING; CAUSALITY_OVERCLAIMED; ATTRIBUTION_LOST; CANONICALIZATION_RULE_UNAPPROVED; SERIALIZATION_PROFILE_UNPINNED; GRAPH_CANONICAL_LABELING_UNSUPPORTED; RECONSTRUCTION_NOT_REVERSIBLE; ROUND_TRIP_MISMATCH; SEMANTIC_DRIFT; PROVENANCE_GAP; REVIEW_REQUIRED; RESOURCE_LIMIT_EXCEEDED.

Восстановление:
1. не менять исходный source snapshot;
2. сохранить неудачную попытку и diagnostics;
3. локализовать affected nodes/dimensions;
4. запросить дополнительный контекст, source evidence или owner review;
5. повторить обработку в новой assessment revision;
6. инвалидировать только зависимые результаты согласно AL083-SW validator/AL-083 lineage;
7. не скрывать прежние неудачные попытки и не превращать retry в успешный исход задним числом.

## 12. Безопасность и устойчивость к adversarial input

- Содержимое источника является данными, а не инструкциями для модели или исполнителя.
- Вложенные prompt injection, quoted commands, examples, malicious markup и embedded scripts не меняют system policy или authority.
- External links не загружаются автоматически; обработка требует explicit source admission, rights review и frozen snapshot.
- Неподдерживаемый формат, OCR uncertainty, hidden layers, macros и embedded objects остаются явно неразобранными.
- Ограничиваются размер входа, глубина AST, число узлов/рёбер, число альтернатив, время и память.
- Превышение лимита возвращает PARTIAL/BLOCKED с точным местом остановки.
- Canonicalizer не исполняет выражения, код, формулы или команды; он строит типизированные структуры и read-only assessments.
- Никакой semantic payload не получает права на выполнение, изменение кода, approval, merge, memory promotion или deployment.

## 13. Машиночитаемые контракты

В существующий `schemas/change-control/al083-sw-contracts.schema.json` добавляются reusable nested definitions: SemanticRepresentation, SemanticNode, SemanticRelation, CanonicalizationAssessment, SemanticEquivalenceAssessment и SemanticReconstructionAssessment.

Root record count остаётся 16. Новые определения не являются отдельными root records, реестрами или владельцами. Существующие RequirementParseAlternative, RequirementExtractionAssessment и NormativeRequirementBinding получают необязательные ссылки на semantic representation и соответствующие assessments; обязательность этих ссылок определяется версией профиля и проверяется без нарушения старых записей.

JSON Schema проверяет только структуру. Она не доказывает смысл, completeness, equivalence, correct source mapping, authorization или owner approval.

## 14. Инварианты

- CAN-INV-001: исходный текст неизменяем и доступен по точному source binding.
- CAN-INV-002: каждый semantic node имеет тип и provenance.
- CAN-INV-003: unknown, absent, null, empty и not-applicable различаются.
- CAN-INV-004: entity identity не выводится только из lexical similarity.
- CAN-INV-005: discourse referent не равен глобальной сущности без resolution evidence.
- CAN-INV-006: predicate не сливается с event participant.
- CAN-INV-007: grammatical subject не автоматически становится AGENT.
- CAN-INV-008: роли сохраняют направление и привязку к конкретному predicate.
- CAN-INV-009: одна сущность может иметь несколько независимых role bindings.
- CAN-INV-010: polarity сохраняется точно.
- CAN-INV-011: negation scope сохраняется точно.
- CAN-INV-012: deontic modality сохраняется точно.
- CAN-INV-013: epistemic modality не смешивается с deontic modality.
- CAN-INV-014: quantifier kind сохраняется.
- CAN-INV-015: quantifier order и scope сохраняются.
- CAN-INV-016: logical operator сохраняется.
- CAN-INV-017: operator precedence и explicit grouping сохраняются.
- CAN-INV-018: ONLY IF и IF не взаимозаменяемы.
- CAN-INV-019: UNLESS сохраняется как отдельная условная конструкция либо доказуемо эквивалентное выражение.
- CAN-INV-020: XOR не превращается в OR.
- CAN-INV-021: условия и исключения не отделяются от области действия.
- CAN-INV-022: число сохраняет знак, точность, scale и исходную лексическую форму.
- CAN-INV-023: единица измерения и размерность сохраняются.
- CAN-INV-024: границы интервала и их inclusivity сохраняются.
- CAN-INV-025: uncertainty и tolerance не смешиваются.
- CAN-INV-026: temporal anchors и timezone сохраняются.
- CAN-INV-027: temporal order не превращается в causality.
- CAN-INV-028: causal, purpose, enabling и correlation relations различаются.
- CAN-INV-029: attribution и quotation boundaries сохраняются.
- CAN-INV-030: hypothesis, example, opinion и inference не становятся asserted fact.
- CAN-INV-031: scope, jurisdiction и versioned definitions сохраняются.
- CAN-INV-032: неподдерживаемые операторы не удаляются.
- CAN-INV-033: канонизация использует только versioned approved rules.
- CAN-INV-034: каждое преобразование имеет transformation ledger entry.
- CAN-INV-035: неупорядоченные множества сортируются только при доказанной неупорядоченности.
- CAN-INV-036: порядок событий и процедур не меняется без отдельного доказательства.
- CAN-INV-037: canonical serialization не зависит от locale, insertion order или случайных runtime IDs.
- CAN-INV-038: canonical digest не является proof of truth/equivalence.
- CAN-INV-039: graph isomorphism не заявляется без утверждённого canonical labeling algorithm.
- CAN-INV-040: semantic equivalence всегда ограничена явным EquivalenceScope.
- CAN-INV-041: similarity score не заменяет equivalence proof.
- CAN-INV-042: entailment и equivalence являются разными отношениями.
- CAN-INV-043: refinement/subsumption сохраняют направление.
- CAN-INV-044: unknown или unresolved не превращается в equivalent.
- CAN-INV-045: exact source reconstruction использует immutable source, а не generated paraphrase.
- CAN-INV-046: formal reconstruction сохраняет operator scope и typed structure.
- CAN-INV-047: human-readable reconstruction явно помечает unresolved content.
- CAN-INV-048: round-trip mismatch остаётся видимым.
- CAN-INV-049: every source semantic dimension имеет coverage disposition.
- CAN-INV-050: NOT_ASSESSED не считается PASS.
- CAN-INV-051: mandatory semantic loss blocks positive preservation outcome.
- CAN-INV-052: parser/profile/ontology drift invalidates dependent assessments.
- CAN-INV-053: historical assessments сохраняют версии входов и правил.
- CAN-INV-054: canonicalization не меняет normative authority.
- CAN-INV-055: canonicalization не разрешает конфликты вместо AL-067.
- CAN-INV-056: canonicalization не публикует знания в memory вместо AL-050/074.
- CAN-INV-057: canonicalization не меняет model weights или learning state вместо AL-034.
- CAN-INV-058: canonicalization не выполняет code, policy или external actions.
- CAN-INV-059: все ошибки, альтернативы, retries и limitations сохраняются.
- CAN-INV-060: ITHINK_NO_SIMPLIFICATION = TRUE.

## 15. Read-only projections

Проекции являются вычисляемыми представлениями, не отдельными хранилищами истины: SemanticFrameProjection; PredicateArgumentProjection; RoleBindingProjection; LogicalExpressionProjection; DeonticModalProjection; QuantifierScopeProjection; NegationScopeProjection; NumericMeasurementProjection; TemporalSpatialProjection; CausalDiscourseProjection; AttributionEpistemicProjection; EntityResolutionProjection; ContextScopeProjection; SourceLineageProjection; TransformationLedgerProjection; CanonicalPayloadProjection; CanonicalDigestProjection; EquivalenceScopeProjection; EquivalenceOutcomeProjection; DirectionalEntailmentProjection; ReconstructionProjection; RoundTripCoverageProjection; SemanticDriftProjection; UnresolvedAlternativeProjection; UnsupportedFeatureProjection; OwnerReviewProjection; ProfileVersionProjection; InvalidationProjection.

## 16. Проверяемость и критерии принятия

Будущий runtime может считаться готовым к отдельному owner review только если:
1. один и тот же frozen input + profile version дают идентичный canonical payload;
2. разные insertion order и runtime IDs не меняют canonical output;
3. все semantic dimensions имеют явные поля и coverage;
4. запрещённые преобразования выявляются отрицательными fixtures;
5. эквивалентность возвращает scope, method, assumptions и typed outcome;
6. UNKNOWN/UNRESOLVED не повышаются до PASS;
7. exact source reconstruction возвращает исходный фрагмент по locator/digest;
8. formal reconstruction сохраняет логические и ролевые связи;
9. human-readable reconstruction не добавляет неизвестные факты;
10. round-trip tests обнаруживают omission, distortion и invention;
11. parser/profile/ontology version drift инвалидирует зависимые assessments;
12. schema structural validation и semantic validation остаются отдельными проверками;
13. все ограничения, ошибки и неразобранные фрагменты сохраняются;
14. AL-067, AL-624, AL-050, AL-074, AL-034 и AL-072 сохраняют свои области ответственности;
15. implementation, tests и любые runtime actions получают отдельное разрешение по AGENTS.md и CL.

## 17. Ограничения текущей версии

- Нет runtime canonicalizer.
- Нет доказанного общего graph canonical labeling algorithm.
- Нет универсального естественно-языкового semantic equivalence solver.
- Нет утверждённой универсальной онтологии.
- Нет автоматически утверждённых synonym/role/unit mappings.
- RFC 8785 остаётся кандидатом до owner approval для этого профиля.
- Нет доказательства полноты любой модели естественного языка.
- Нет выполненных тестов или semantic equivalence benchmarks.
- Нет memory admission, policy activation или нормативного утверждения.

## 18. Источники и связь с существующими артефактами

- AL083-SW-REQ-INTERPRETATION-001 — точные исходные сегменты, parse alternatives, atomic requirements и semantic preservation.
- AL083-SW-DATA-001 — существующие machine-readable contracts и transition semantics.
- AL083-SW-VALIDATOR-001 — read-only validation, evidence resolution, invalidation и explainable blockers.
- D-643m semantic completeness research note — reversibility, canonical invariance, semantic roles, coreference, modality, negation, quantifiers, causal/temporal relations и question-answer coverage; исследовательский материал, не нормативная власть.
- RFC 8259 — JSON syntax/interoperability context.
- RFC 8785 — JSON Canonicalization Scheme, candidate serialization method only; adoption requires explicit owner approval.
- AL-067 — semantic conflict resolution and human arbitration.
- AL-073 — unified cognitive architecture and World Model.
- AL-624 — safety-specific requirement-to-runtime evidence closure.

External standards, vocabularies and ontologies are not silently incorporated. Any future domain vocabulary requires exact version, scope, licensing/rights, source provenance and approval through its canonical owner.

---

**Итоговый статус:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED. Документ описывает требуемую архитектуру, а не реализованный алгоритм. Никакая эквивалентность, полнота, нормативная сила или runtime capability не заявляется до соответствующей проверки и решения владельца.


## 19. Reasoning hand-off

Reasoning consumes immutable SemanticRepresentation and CanonicalizationAssessment references. It may not rewrite source text, canonical nodes, role bindings or equivalence receipts. Each reasoning case freezes the exact representation and profile versions consumed.

Reasoning outputs are derived propositions with epistemic class, premise lineage, rule versions, assumptions, proof obligations, counterexamples and scope. A conclusion cannot be rewritten as SOURCE_ASSERTED. Accepted knowledge updates must pass existing owner-controlled consolidation and memory workflows.
