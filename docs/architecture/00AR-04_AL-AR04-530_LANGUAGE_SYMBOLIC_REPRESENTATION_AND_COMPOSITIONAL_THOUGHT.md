# AL-AR04-530 — Language, Symbolic Representation and Compositional Thought

**Статус:** L1 — интеграционная архитектурная спецификация и контракт композиционной совместимости; программная реализация и прохождение тестов не заявляются.  
**Зависимость:** AL-AR04-529, ветка `al-ar04-529-skill-acquisition-procedural-competence-knowledge-transfer` (Draft PR #295, открыт и не слит).  
**Архитектурная константа:** одна Cognitive Identity, один Working State, одна общая логическая Long-Term Memory, одна каноническая World Model.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-530 определяет интеграционный контракт для композиционного построения, сопоставления и проверки смысловых структур, когда единый цифровой мозг выражает одну задачу или содержание через естественный язык, символы, математические формулы, логику, графы, таблицы, чертежи, пространственные модели, процедуры, программный код и мультимодальные структуры.

Главная задача не в создании ещё одного языка, парсера, переводчика, онтологии, семантической базы или механизма понимания. В IThink уже есть владельцы этих функций. AL-530 формализует **контракт композиционной совместимости** между ними: как составные структуры должны сохранять роли, отношения, области действия, ограничения, контекст, неопределённость и происхождение при соединении и преобразовании; как проверять новые комбинации знакомых элементов; как отличать корректное формальное преобразование от семантического и фактического соответствия.

AL-530 отвечает на вопрос: **при каких явно заданных условиях можно считать, что сложное представление, собранное из частей или преобразованное в другую форму, сохраняет требуемый смысл для данной задачи?**

## 2. Принципиальная архитектурная граница: интеграция, а не дублирование

Репозиторий уже содержит развитые документы, которые остаются каноническими владельцами:

| Документ | Существующая ответственность |
|---|---|
| AL-055 | Семантическое представление понятий и сущностей, онтологии, версии значения |
| AL-103 | Язык, коммуникация, общая референция, согласование смысла и перевод в коммуникации |
| AL-171 | Привязка символов к смыслам, референтам и модели мира |
| AL-209 | Выбор, переключение и пригодность форматов представления |
| AL-436 | Интеграция частей в целостный смысл и модель понимания |
| AL-463 | Научное описание нейробиологии языка и семантического познания |
| AL-500 | Нейрокогнитивный исследовательский supplement по композиции и пониманию |
| AL-513 | Идентичность, соответствие и инварианты между представлениями |

Дополнительные связанные основания: AL-148 (semantic intermediate representation and verified translation), AL-157 (концепты и композиционная абстракция), AL-202 (символический синтез уравнений), AL-445 (понимание текстов и извлечение алгоритмов), AL-512 (соответствие реальности), AL-529 (процедурная компетентность).

**AL-530 не становится владельцем** лексикона, грамматики естественного языка, concept/entity registry, symbol grounding, semantic parser, adaptive representation portfolio, integrated understanding engine, neural language model, mathematical solver, code compiler, cross-representation identity registry или canonical World Model.

AL-530 владеет только новым системным контрактом: формальными условиями композиции, совместимости, композиционного обобщения и проверяемого преобразования между уже существующими представлениями. Если конкретная операция уже принадлежит AL-055/103/171/209/436/513, AL-530 вызывает её владельца и принимает version-pinned результат, а не воспроизводит алгоритм.

## 3. Что такое смысл и что не является смыслом

Для проектирования необходимо различать:

1. **Физический сигнал:** звук, изображение, жест, электрический сигнал, последовательность байтов.
2. **Символьный носитель:** буквы, пиктограммы, знаки, токены, математические символы, пиксели, графические примитивы.
3. **Символьное употребление:** конкретное появление символа в конкретном сообщении, формуле, чертеже или программе.
4. **Синтаксическая структура:** правила соединения элементов и область их структурного действия.
5. **Смысловая интерпретация:** кандидаты понятий, ролей, отношений, событий, утверждений и операторов, к которым отсылает структура.
6. **Контекст:** область, участники, время, место, цель, предшествующий дискурс, соглашения, условия и ограничения.
7. **Референт или предмет описания:** конкретный объект, класс объектов, процесс, событие, абстрактная структура, гипотеза, вымышленный или гипотетический объект.
8. **Утверждение о мире:** пропозиция с модальностью, временной областью, происхождением и эпистемическим статусом.
9. **Операционное значение:** что представление предписывает, разрешает, запрещает или позволяет вычислить/выполнить.
10. **Прагматический эффект:** что участник может подразумевать, просить, обещать, предполагать или согласовывать.

Ни один уровень не подменяет остальные. Грамматически корректное предложение может быть ложным; математически корректная формула может использовать неподходящие физические предпосылки; программа может компилироваться, но не соответствовать задаче; изображение может быть похоже на объект, не являясь доказательством его идентичности.

## 4. Композиционность как проверяемое свойство

Рабочий принцип композиционности: интерпретация составного выражения зависит от интерпретаций его составляющих и способа их соединения. Для IThink это не догма, что любой смысл сводим к простому дереву. Идиомы, метафоры, контекст, прагматика, конструкционные значения, целостные паттерны и культурные соглашения могут вносить содержание, не выводимое простым суммированием частей.

Поэтому AL-530 требует различать:
- композицию, где значение выводится из значений частей и правила;
- конструкционное значение, принадлежащее целой структуре;
- идиоматическое или конвенциональное значение;
- контекстное уточнение;
- прагматический вывод;
- целостное распознавание;
- гипотетическую интерпретацию, ожидающую проверки.

Композиционность — не требование насильно разложить каждую фразу на атомарные символы. Это проверяемая способность систематически комбинировать известные элементы и объяснять, какие правила и контекст дают новое целое.

## 5. Типизированная композиционная структура

Каждая составная структура должна, где применимо, хранить:
- идентификатор и версию исходного артефакта;
- узлы-выражения и их типы;
- связи и операции композиции;
- роли аргументов и их порядок;
- переменные и области связывания;
- область действия операторов;
- контекстные параметры;
- единицы, размерности, координатные системы и временные индексы;
- семантическую интерпретацию каждого узла;
- provenance и версию источника каждого компонента;
- uncertainty и unresolved links;
- постусловия/ограничения, которые должны сохраниться.

Допускаются дерево, граф, гиперграф, реляционная структура, AST, формальная логическая форма или мультимодальная композиция. Выбор структуры принадлежит существующим представлениям и задаче; AL-530 задаёт требования к совместимости и проверке, а не навязывает одну универсальную структуру.

## 6. Семантический контракт преобразования

Любое преобразование Source → Target должно иметь версионируемый контракт:
- задача и потребитель целевого представления;
- конкретные версии Source и Target;
- mapping rule и её версия;
- тип и смысл каждого преобразуемого элемента;
- соответствия узлов, рёбер, ролей и операторов;
- заявленная область эквивалентности;
- список сохраняемых инвариантов;
- список допустимых потерь;
- список добавленного или выведенного содержания;
- преобразования единиц, времени, координат и масштаба;
- сохранение отрицания, модальности, кванторов и scope;
- происхождение, уверенность и неразрешённые неоднозначности;
- тесты, доказательства, контрпримеры и результат.

Статусы результата: EXACT_WITHIN_DECLARED_SCOPE, EQUIVALENT_WITH_QUALIFIED_ASSUMPTIONS, PARTIALLY_PRESERVED, APPROXIMATE, LOSSY, AMBIGUOUS, UNPROVEN, INVALID, BLOCKED_BY_MISSING_CONTEXT. Эти статусы не должны сводиться к одному similarity score.

## 7. Семейства семантических гарантий

**Синтаксическая корректность** — структура допустима в формальной грамматике.

**Типовая корректность** — операции соединяют совместимые типы и размерности.

**Логическая эквивалентность** — при указанных формальных предпосылках сохраняются истинностные условия или выводимость.

**Прагматическая эквивалентность** — сохраняется коммуникативная функция в указанном контексте; требуется отдельная оценка участников и дискурса.

**Фактическое соответствие** — содержание согласуется с доказательствами о мире; оно не следует автоматически из формальной эквивалентности.

**Операционная эквивалентность** — преобразованная процедура ведёт к эквивалентным допустимым результатам при заданных начальных состояниях и ограничениях; требуется тестирование, а не сходство текста.

**Педагогическая эквивалентность** — два объяснения обеспечивают требуемое понимание у заданного обучаемого/задачи; она не равна буквальному совпадению.

Нельзя заявлять «смысл сохранён» без уточнения, какой вид гарантии проверялся.

## 8. Систематическая композиционная генерализация

IThink должен проверять, способен ли он соединять знакомые элементы в новые структуры, а не только воспроизводить целые обучающие шаблоны. Набор испытаний должен включать:
- знакомые слова в новых синтаксических позициях;
- знакомые отношения с новыми сущностями;
- изменение порядка аргументов;
- вложенные операторы и длинные зависимости;
- новые сочетания единиц, модальностей и условий;
- композицию нескольких ранее проверенных процедур;
- новые комбинации визуальных/пространственных признаков;
- перенос структурных правил между доменами с отдельной проверкой соответствия.

Нужно раздельно учитывать: новые комбинации знакомых примитивов; новые примитивы в знакомой композиции; новые правила композиции; изменившийся контекст; OOD-условия. Высокая точность на привычном распределении не доказывает композиционную генерализацию.

## 9. Формальные и неформальные выражения

Естественный язык допускает неоднозначность, контекстность, эллипсис, метафору, идиомы, приблизительность и прагматику. Формальные языки стремятся к более строгой семантике, но их точность зависит от корректно выбранной системы, аксиом, домена, единиц, типов и допущений.

Перевод естественного языка в формальную запись требует:
1. выделить утверждения и вопросы;
2. определить типы объектов и отношений;
3. установить область действия операторов;
4. разрешить или сохранить неоднозначность;
5. явно задать домен и контекст;
6. обозначить неизвестные предпосылки;
7. проверить обратное чтение формулы на исходном языке;
8. сохранить различие между формализацией, доказательством и эмпирическим подтверждением.

Формализация не делает ошибочное исходное утверждение истинным. Программа, формально соответствующая спецификации, всё ещё может воплощать неверную спецификацию.

## 10. Математические, инженерные и программные представления

**Математика:** сохранять типы объектов, области определения, кванторы, точность, условия применимости, единицы и различие между равенством/приближением.

**Инженерная документация:** сохранять datum/базы, систему координат, допуски, размерные цепи, материал, технологические ограничения, ревизии и связь с физическим изделием. Перевод чертежа в текст не должен терять геометрические ограничения.

**Программирование:** сохранять AST, типы, область видимости, порядок вычислений, побочные эффекты, исключения, конкурентность, ресурсы, предусловия, постусловия и безопасность. Сходство исходного кода не доказывает эквивалентность поведения.

**Алгоритмы:** отделять цель алгоритма, входы, состояние, переходы, ветвления, циклы, инварианты, завершение и доказательства корректности от естественно-языкового описания.

## 11. Неоднозначность, неопределённость и восстановление

Если возможны несколько интерпретаций, мозг сохраняет кандидатов и оценивает, какие различия влияют на вывод или действие. Неоднозначность не устраняется простым выбором наиболее частого значения. При высоком риске и существенном различии вариантов требуется уточнение, отказ от вывода или эскалация.

Парсер может восстанавливать структуру после ошибки ввода, но восстановление обязано сообщить, какие символы, операторы или связи были предположены. Автокоррекция не должна незаметно менять отрицание, числа, единицы, имена, команды или область действия.

## 12. Проверка преобразований

Проверка включает:
- статическую грамматическую и типовую проверку;
- проверку семантических инвариантов;
- сравнение truth conditions / denotation в заявленном формальном домене;
- минимальные пары и контрпримеры;
- property-based и metamorphic тесты;
- round-trip тесты с проверкой смыслового контракта, а не байтового равенства;
- тесты на неизвестные комбинации;
- тесты на неоднозначность и контекстный сдвиг;
- тесты на потери при сжатии и визуализации;
- sandboxed исполнение для операционных контрактов;
- независимую проверку реального соответствия там, где оно требуется.

Круговой тест «перевести туда и обратно» не является достаточным, если оба направления используют одну и ту же ошибочную таблицу соответствий.

## 13. Границы научных утверждений

Научные публикации показывают, что композиционная структура важна для систематической генерализации; однако это не доказывает, что один конкретный символьный формат достаточен для общего интеллекта. Распределительные векторные представления, символические структуры, embodied grounding и формальная семантика рассматриваются как возможные взаимодополняющие уровни, а не как уже решённая единая теория смысла.

Биологические результаты AL-463 и AL-500 служат исследовательскими ограничениями и гипотезами. Они не означают, что архитектура IThink воспроизводит мозг человека или имеет субъективный опыт.

## 14. Интерфейсы и ответственность

- AL-055 — концепты, сущности, семантическая идентичность и версии.
- AL-103 — язык, коммуникация, shared reference, перевод и согласование.
- AL-171 — symbol grounding и referent binding.
- AL-209 — выбор и переключение представлений.
- AL-436 — интеграция частей в целостное понимание.
- AL-463 — нейробиологические источники и научная интерпретация.
- AL-500 — исследовательский supplement композиции и семантического понимания.
- AL-513 — cross-representation identity, correspondence and invariance.
- AL-113 — единственная каноническая модель мира.
- AL-144 — provenance вычислений и исполнения.
- AL-512 — reality correspondence и grounded understanding.
- AL-520/521 — синтез доказательств и противоречия.
- AL-528 — обучение на ошибках преобразования.
- AL-529 — формирование навыков работы с представлениями и языками.

AL-530 не изменяет эти подсистемы напрямую. Он формирует version-pinned запросы, semantic contracts, тестовые обязательства и receipts, которые передаются владельцам.

## 15. Процедуры AL-530

**AL530.01 — Register the representation task.** Capture task ID, purpose, source and target forms, expected consumer, risk, resource budget and required semantic guarantees.

**AL530.02 — Resolve the canonical meaning context.** Resolve relevant concept, entity, event, relation, proposition and context versions through existing owners without creating a duplicate semantic registry.

**AL530.03 — Identify representation instances.** Identify each concrete token, expression, diagram, equation, code fragment, signal or multimodal structure with immutable provenance.

**AL530.04 — Classify the representation family.** Classify language, logical, mathematical, graphical, spatial, temporal, procedural, executable, perceptual or hybrid form and its formal status.

**AL530.05 — Resolve the symbol inventory.** Extract symbol occurrences, operators, delimiters, variables, names, units, types and binding scopes without assuming that spelling establishes meaning.

**AL530.06 — Resolve local symbol senses.** Generate context-sensitive sense candidates and preserve polysemy, homonymy, domain variation and unresolved ambiguity.

**AL530.07 — Build a typed compositional structure.** Construct a typed syntax/semantic tree, graph, relation network or equivalent structure with explicit scope, argument roles and composition order.

**AL530.08 — Bind symbols to canonical concepts and referents.** Request symbol grounding and referent resolution from AL-171 and concept alignment from AL-055; retain candidate and unresolved links.

**AL530.09 — Represent context and indexicals.** Bind speaker, audience, discourse, time, place, modality, domain, assumptions and deictic references as context parameters.

**AL530.10 — Construct a task-sufficient semantic contract.** Declare preserved propositions, relations, types, units, quantifier scope, modality, temporal scope, constraints, uncertainty and required operational effects.

**AL530.11 — Separate literal content and pragmatic enrichment.** Keep asserted content, presupposition, implicature, metaphor, idiom, intention and inferred context as distinct layers.

**AL530.12 — Compose meanings under typed rules.** Apply explicit composition functions to compatible constituents; preserve argument order, variable binding, scope and non-commutative relations.

**AL530.13 — Represent negation, modality and quantification.** Preserve polarity, possibility/necessity, obligation/permission, quantifier type, scope and interaction with conditionals.

**AL530.14 — Represent events, time and causality.** Preserve event participants, roles, temporal relations, aspect, causality and counterfactual status through existing world and causal model owners.

**AL530.15 — Resolve units, dimensions and coordinate frames.** Normalize only with explicit conversion, reference frame, precision, uncertainty and dimensional compatibility.

**AL530.16 — Construct formal and mathematical expressions.** Translate mathematical statements into typed abstract syntax and formal semantics while preserving assumptions, domains and proof obligations.

**AL530.17 — Construct procedural and executable representations.** Translate an intent or specification into an explicit procedure/AST with preconditions, postconditions, effects, invariants, permissions and termination.

**AL530.18 — Construct graphical and spatial representations.** Map propositions and structures into diagrams, graphs, tables, geometric or spatial forms with explicit legend, coordinate system and omitted detail.

**AL530.19 — Construct multimodal composite representations.** Link text, image, audio, video, geometry, sensor data and symbols without conflating source modality with inferred semantic content.

**AL530.20 — Generate a candidate cross-form mapping.** Create a version-pinned mapping between source and target structures, recording node/edge correspondences, transformations and unmapped elements.

**AL530.21 — Prove or qualify local compositional equivalence.** Check each transformation rule against typed inputs, outputs, semantic interpretation and declared conditions; return unknown when proof is unavailable.

**AL530.22 — Detect semantic loss, gain and distortion.** Identify omitted, added, weakened, strengthened, reordered, re-scoped, approximated or invented content and quantify only where meaningful.

**AL530.23 — Test systematic recombination.** Evaluate known primitives in unseen combinations, altered role order, nested scope, new entities and compositional depth.

**AL530.24 — Test paraphrase and language variation.** Compare paraphrases, morphology, syntax, register, dialect and multilingual expressions against proposition-level contracts.

**AL530.25 — Test adversarial semantic contrasts.** Use minimal pairs that differ in negation, quantifier, modality, tense, aspect, preposition, argument order, units or operator precedence.

**AL530.26 — Test formal consistency and type safety.** Validate grammar, types, units, variable binding, scope, operator arity, domain restrictions and well-formedness independently from truth.

**AL530.27 — Test grounding and world correspondence.** Check candidate interpretation against observations, documents, measurements, action affordances and canonical world state under AL-512/113.

**AL530.28 — Test executable behavior against intent.** Use sandboxed fixtures to compare execution trace and postconditions with the source specification; execution success alone does not prove intended meaning.

**AL530.29 — Reconcile ambiguity and competing analyses.** Preserve alternatives, identify discriminating context/evidence and ask for clarification when ambiguity materially changes the result.

**AL530.30 — Select an admissible representation transformation.** Choose a mapping only after checking task contract, semantic guarantees, loss profile, evidence, applicability and owner approval.

**AL530.31 — Return a semantic transformation receipt.** Produce a machine-readable and human-readable receipt containing source/target versions, rule versions, invariant checks, loss, uncertainty and result status.

**AL530.32 — Revise a failed composition or mapping.** Localize failure to symbol, sense, syntax, type, scope, grounding, transformation rule or downstream interpretation; send validated learning to AL-528.

**AL530.33 — Explain meaning across representation levels.** Generate explanations from symbol-level detail through concept, proposition, structure and task-level interpretation without inventing omitted facts.

**AL530.34 — Register a newly proposed symbol or formalism.** Define syntax, semantics, typing, scope, operations, examples, counterexamples, interoperability and versioning before reuse.

**AL530.35 — Govern representation evolution and compatibility.** Version grammars, symbol meanings, schemas and mappings; identify dependent artifacts and require migration or compatibility evidence.

**AL530.36 — Audit compositional competence and unresolved limits.** Report tested primitive inventory, composition families, depth, novelty, context, failure cases, proof status and limits without a single unsupported score.

## 16. Зрелость и ограничения

Данный документ — L1 спецификация и интеграционный контракт. Он не реализует parser, translator, compiler, universal semantic representation, theorem prover, language model, semantic database, runtime, automatic grounding or general compositional learner. Не заявляется достижение AGI, человеческого понимания или сознания. Существующие алгоритмы и данные остаются у канонических владельцев.

## 17. Запрет на упрощение и контроль изменений

Все определения, scope, assumptions, контрпримеры, исключения, provenance, uncertainty, invariants и negative cases должны сохраняться. Нельзя сокращать существующие спецификации ради объединения. Добавление AL-530 — это интеграция и уточнение контрактов, а не удаление или замена прежней работы. Никакой SQL migration, CI/GitHub Actions workflow, automatic self-modification or unapproved external execution is introduced.


## AL-151 interface — operator semantics and refinement receipts

AL-530 remains the canonical owner of typed symbolic and compositional semantics. AL-151 requires each abstraction-derived operator to bind an exact AL-530 semantic contract, including types, scope, argument roles, units, modality, unknown/error behavior and effects. It assesses whether abstract and concrete interpretations preserve the declared observable semantics. AL-151 does not create a second semantic representation, parser, interpreter or transformation engine.
