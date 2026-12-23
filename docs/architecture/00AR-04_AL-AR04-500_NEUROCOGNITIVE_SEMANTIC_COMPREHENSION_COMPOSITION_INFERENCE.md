# AL-AR04-500 — Нейрокогнитивные механизмы понимания языка, композиции смысла и вывода

**Версия:** 1.0. **Статус:** L1 research-to-engineering supplement. **Нормативное правило:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Назначение и критическое уточнение архитектуры

AL-500 исследует, как языковая форма преобразуется в контекстно-зависимую интерпретацию: как слова и грамматические конструкции комбинируются, как восстанавливаются отношения и роли, как контекст ограничивает значение, как выводятся отменяемые прагматические следствия и как интерпретация связывается с ситуацией и проверяемыми знаниями.

**AL-500 не является новым владельцем понимания.** В IThink уже существует полноценная архитектура:
- **AL-436** — cognitive integration, meaning construction and unified understanding; основной владелец цифрового построения целостного смысла.
- **AL-463** — научная спецификация нейробиологии языка и семантического познания.
- **AL-103** — grounding языковых форм, совместная референция, коммуникация и согласование смысла.
- **AL-445** — понимание текстов, приобретение знаний и извлечение алгоритмов.
- **AL-055** — семантическое представление, выравнивание понятий/сущностей и версионируемое значение.
- **AL-423** — единственная World Model.
- **AL-499 / AL-113** — событийная и ситуационная модель.
- **AL-493 / AL-437** — формирование понятий, абстракция и обобщение.
- **AL-118** — извлечение знаний; AL-245 — provenance; AL-494 — причинное мышление.

AL-500 является новым исследовательским supplement, crosswalk и набором уточнений/проверок для этих владельцев. Он не переопределяет их API, не дублирует их алгоритмы и не создаёт semantic database, lexicon, concept graph, parser, comprehension engine или отдельную pipeline.

## 2. Главный вопрос

**Как система устанавливает смысл высказывания, а не только узнаёт его слова?**

Рабочий ответ должен различать несколько уровней:
1. физический/символьный сигнал и языковая форма;
2. морфологическая и синтаксическая структура;
3. лексические кандидаты значений;
4. композиционное значение конструкции;
5. тематические роли, полярность, время, модальность и область действия;
6. контекстная интеграция с предшествующим дискурсом;
7. прагматические выводы и предполагаемое намерение;
8. обновление situation model;
9. проверка следствий, предпосылок, контрпримеров и альтернатив;
10. калиброванное объяснение того, что понято и что остаётся неизвестным.

Эти уровни взаимодействуют и могут работать параллельно; это не обязательная линейная стадийная модель мозга.

## 3. Терминология

- **Linguistic form:** наблюдаемая звуковая, письменная, жестовая или машинно-кодируемая форма.
- **Lexical candidate:** возможная лексическая интерпретация с языком, доменом и контекстом.
- **Compositional meaning:** значение сложного выражения, зависящее от частей и способа их сочетания.
- **Construction:** конвенциональная форма-смысловая структура, которая может не сводиться к свободной композиции слов.
- **Thematic role:** семантическая роль участника относительно предиката.
- **Scope:** область действия отрицания, квантора, модальности, условия или оператора.
- **Literal content:** содержание, которое выражено лексикой и грамматикой в выбранном прочтении.
- **Pragmatic inference:** контекстно-зависимый, отменяемый вывод сверх буквального содержания.
- **Common ground:** информация, которая обоснованно считается совместно доступной участникам коммуникации.
- **Presupposition:** фоновое условие, которое выражение представляет как уже принятое или доступное.
- **Entailment:** следствие, которое необходимо при заданных значениях и предпосылках.
- **Coherence:** осмысленная связь между частями дискурса.
- **Interpretation trace:** трассируемая последовательность от исходной формы и контекста к структуре, отношениям, выводам и альтернативам.

## 4. Научные основания

### 4.1 Языковая сеть и взаимодействующие системы

Обзор Fedorenko, Ivanova & Regev (2024) описывает функционально различимую языковую сеть, связанную с доступом к словам и конструкциям и операциями их объединения. Она взаимодействует с более широкими системами восприятия, памяти и знания, но не является универсальным центром всего мышления. Обзор Hickok и соавторов (2025) рассматривает речь как многоуровневый вычислительный процесс с параллельными и избыточными представлениями/операциями. <Cite refs={["turn648685search2","turn648685search11"]}/>

### 4.2 Семантическое представление и контроль

Controlled Semantic Cognition различает представление знаний и контролируемый доступ к ним в зависимости от текущей задачи. Это важное архитектурное различие для IThink: доступ к правильному знанию и наличие самого знания — разные вопросы. Модель не должна превращать контекстный выбор в переписывание канонического смысла. <Cite refs={["turn648685search3","turn648685search16"]}/>

### 4.3 Гибкость понятий и grounding

Современные обзоры подчёркивают гибкость и контекстную адаптацию концептуальных представлений, но одновременно ставят вопрос о стабильных определениях, необходимых для взаимопонимания. Grounding может опираться на сенсомоторные, языковые, социальные, аффективные и абстрактные отношения; ни один единственный субстрат не объясняет все типы понятий. <Cite refs={["turn648685search0","turn648685search4","turn648685search13"]}/>

### 4.4 Композиция и её пределы

Композиционность объясняет, как значения частей и структура их сочетания дают значение целого. Нейронные исследования показывают инкрементальную композицию и распределённую динамику, однако точные нейронные операции и их универсальность остаются предметом дискуссии. Construction-based подходы и идиомы показывают, что не всякая интерпретация обязана быть простой суммой слов. <Cite refs={["turn811535search3","turn811535search12","turn811535search0","turn811535search5"]}/>

### 4.5 Предсказание и пересмотр

Во время понимания контекст может порождать ожидания на нескольких уровнях. Предсказание не всегда обязательно, не всегда одинаково точно и не должно блокировать пересмотр по входным данным. N400 изучается в связи с лексико-семантическим доступом, ожиданиями и интеграцией, но не является специфическим маркером одного-единственного процесса. Предложенная predictive-coding модель 2024 года — вычислительная гипотеза, а не окончательный консенсус. <Cite refs={["turn648685search1","turn811535search4","turn811535search10"]}/>

### 4.6 Дискурс и прагматика

Понимание дискурса требует связывать предложения, причинные/временные отношения и описанную ситуацию. Прагматические выводы могут зависеть от предполагаемого намерения говорящего и доступной участникам информации, но вклад Theory of Mind меняется в зависимости от вида вывода и задачи. <Cite refs={["turn648685search8","turn811535search14","turn811535search6","turn811535search17"]}/>

## 5. Процедуры AL500.01–AL500.40

### AL500.01 — Разделение языковой формы и содержания

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Определи языковую форму (лексемы, морфемы, порядок, просодию/пунктуацию) отдельно от кандидата содержания; форма ограничивает интерпретацию, но не является самим смыслом.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.02 — Извлечение лексико-семантических кандидатов

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Извлеки кандидаты значений из существующих языковых/семантических владельцев с языком, регистром, доменом, версией словаря и источником; не создавай новый lexicon.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.03 — Разрешение полисемии контекстом

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Сформируй конкурирующие смыслы многозначной единицы; контекст ранжирует кандидаты, но при недостатке различающих данных сохраняй неоднозначность.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.04 — Учет морфологии и грамматических маркеров

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Определи грамматические признаки, согласование, падеж, число, время, вид, залог и словообразование; сохраняй морфологические неоднозначности и языковые различия.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.05 — Построение синтаксической структуры

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Построй кандидаты синтаксических зависимостей/конституентной структуры с вероятностями и альтернативами; не объявляй один парсер универсальным.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.06 — Композиция значений по типизированным операциям

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Комбинируй значения только операторами с объявленными входными/выходными типами, арностью, областью действия и trace; композиционность — сильный принцип, но не единственный источник интерпретации.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.07 — Назначение тематических ролей

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Свяжи предикат с агентом, пациентом, инструментом, получателем, источником, целью и другими ролями; не выводи роль из позиции слова без грамматики и контекста.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.08 — Обработка отрицания и полярности

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Сохрани отрицание, область действия, отрицательные кванторы, двойное отрицание и отрицание факта/модальности; не теряй полярность при перефразировании.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.09 — Обработка модальности и степени уверенности

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Различай возможность, необходимость, разрешение, намерение, способность, вероятность и контрфактичность; модальность не равна фактическому утверждению.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.10 — Обработка кванторов и области действия

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Разреши кванторную область действия и неоднозначность (например, каждый/некоторый); сохраняй несколько прочтений, если структура допускает их.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.11 — Интерпретация времени и аспектуальности

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Различай время события, время речи, референциальное время, длительность, повторяемость и завершенность; передавай временные индексы AL-499.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.12 — Обработка условных конструкций

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Представь antecedent, consequent, тип условия, область действия и контрфактический статус; условие не является утверждением истинности consequent.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.13 — Разрешение анафоры и кореференции

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Разреши местоимения, указательные выражения и повторные упоминания к существующим сущностям; при нескольких кандидатах не делай произвольного выбора.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.14 — Разрешение эллипсиса и пропусков

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Восстанови эллиптические/опущенные элементы только если контекст и грамматика поддерживают восстановление; маркируй восстановленное как inference.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.15 — Инкрементальное обновление интерпретации

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Обновляй текущую интерпретацию по мере поступления единиц, сохраняя промежуточные версии и возможность пересмотра после позднего слова.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.16 — Сопоставление bottom-up и top-down свидетельств

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Сопоставь локальные языковые данные с дискурсом, задачей, опытом и World Model; ни top-down ожидание, ни bottom-up сигнал не имеет абсолютного приоритета.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.17 — Формирование контекстных ожиданий

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Формируй вероятностные ожидания на разных уровнях (лексема, роль, событие, дискурс) и оцени полезность прогноза; ожидание не фиксирует смысл заранее.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.18 — Обнаружение семантической несовместимости

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Обнаружь семантическую несовместимость, необычность, ложную согласованность и конфликт ролей; аномалия инициирует пересмотр, но не доказывает ложность.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.19 — Контролируемый поиск релевантного знания

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Запроси релевантные знания через AL-118/AL-440/AL-439 с ограничением задачи; отделяй retrieval failure от отсутствия знания.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.20 — Различение ассоциации и смыслового следствия

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Проверь, является ли связь лишь ассоциацией, типизированным отношением, логическим следствием, причинной зависимостью или прагматическим выводом.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.21 — Различение буквального и прагматического смысла

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Сформируй буквальную интерпретацию до дополнительных прагматических выводов; храни оба уровня и основание перехода.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.22 — Реконструкция коммуникативного намерения

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Оцени возможное намерение говорящего по сигналу, контексту, общей информации и альтернативам; не считай скрытое намерение непосредственно наблюдаемым.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.23 — Учет общей и частной информации участников

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Разделяй common ground, личные знания, доступные свидетельства и ошибочные убеждения собеседников; не предполагай симметричное знание.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.24 — Обработка импликатур и косвенных речевых актов

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Выводи импликатуру/косвенный речевой акт как отменяемую гипотезу с контекстными предпосылками и возможностью буквального прочтения.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.25 — Интерпретация метафоры и идиомы

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Распознавай идиомы, метафоры и конвенциональные конструкции, где значение не сводится к буквальной сумме частей; фиксируй механизм и степень конвенциональности.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.26 — Обработка иронии без преждевременного вывода

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Рассматривай иронию как несколько конкурирующих интерпретаций; не выводи её из одного противоречия буквального смысла и ситуации.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.27 — Интеграция дискурсивных связок

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Интерпретируй связки (потому что, однако, следовательно, хотя) как сигналы отношений между сегментами; различай причину, контраст, уступку, вывод и последовательность.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.28 — Построение когерентности между предложениями

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Проверь, связаны ли соседние предложения общими сущностями, временем, местом, причиной, целью или темой; локальная связность не гарантирует истинность.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.29 — Связывание высказывания с ситуационной моделью

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Передай полученную интерпретацию в AL-499/AL-113 как предложение обогащения situation model; не создавай собственную модель событий.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.30 — Сопоставление текста с World Model

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Сопоставь интерпретацию с AL-423; несовпадение может означать ошибку текста, модели, контекста или разрешения терминов — не переписывай World Model.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.31 — Разрешение противоречия текста и знания

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Сохрани конфликт текста и текущего знания с provenance, датой, доменом и версиями; не выбирай победителя по уверенности или большинству.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.32 — Выявление скрытых предпосылок

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Выдели неявные условия, необходимые для вывода; отдели предпосылки автора, общепринятые допущения и собственные догадки системы.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.33 — Разделение утверждения и пресуппозиции

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Различи явно заявленное содержание и пресуппозиции, имплицитные фоновые допущения и энциклопедические ожидания.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.34 — Проверка логических следствий

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Проверь, следует ли заключение из посылок при объявленной логике и условиях; вероятностная правдоподобность не равна дедуктивной необходимости.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.35 — Построение контрпримеров и опровергающих случаев

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Построй контрпример, меняющий одну предпосылку или роль; если вывод рушится, зафиксируй область применимости.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.36 — Перенос смысла на новые формулировки

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Проверь понимание на новых поверхностных формулировках, новых сущностях и новых доменах; исключи запоминание шаблона.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.37 — Сохранение смысловых инвариантов при перефразировании

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Сравни исходную и перефразированную форму по отношениям, полярности, модальности, ролям и области действия; фиксируй детали, меняющие смысл.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.38 — Оценка полноты и границ понимания

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Оцени покрытие требуемых аспектов, неразрешенные неоднозначности, недостающие данные и ошибочные предпосылки; не своди понимание к одному баллу.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.39 — Формирование объяснения с трассировкой вывода

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Объясни интерпретацию через trace от формы и контекста к понятиям, отношениям и выводам; укажи альтернативы и степень уверенности.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

### AL500.40 — Калибровка и пересмотр интерпретации

**Вход:** source span and immutable source reference; language/register/domain; task and discourse context; canonical concept/entity/relation references; current situation/world-model revisions; provenance and uncertainty.

**Процедура:** Калибруй интерпретацию по точности прошлых решений и типу задачи; при новом свидетельстве пересмотри вывод и сохрани историю.

**Выход:** versioned interpretation candidate with compositional trace, typed roles/relations, literal and inferred layers, alternatives, assumptions, unknowns, evidence and owner handoffs.

**Владелец:** AL-436 (meaning construction) with the specific interfaces listed in the architecture document. AL-500 is a research-to-engineering mapping, not a new semantic runtime.

## 6. Интерфейсы с существующими владельцами

| Владелец | Что получает/предоставляет | Что AL-500 не делает |
|---|---|---|
| AL-103 | form-to-meaning grounding, reference, common ground, repair | Не создаёт коммуникационный движок |
| AL-055 | versioned concepts, entities, typed relations, ontology mapping | Не создаёт семантический реестр |
| AL-436 | композиционные traces, смысловые кандидаты, ограничения, альтернативы, проверку целого | Не заменяет интеграцию и unified understanding |
| AL-463 | нейронаучные данные и конкурирующие модели | Не создаёт новую биологическую теорию |
| AL-445 | текстовые spans, дискурс, claims, algorithm candidates | Не создаёт второй text-understanding pipeline |
| AL-493/437 | concept structure and abstraction | Не создаёт новую концептуальную систему |
| AL-423 | проверка совместимости с единственной World Model | Не создаёт второй мир |
| AL-499/113 | обновление situation model и cognitive state | Не создаёт event/situation model |
| AL-118/439/440/441 | retrieval, attention, working context and control | Не дублирует поиск, внимание или рабочую память |
| AL-245 | provenance для каждого источника/вывода | Не создаёт provenance store |
| AL-494 | причинные объяснения и механизмы | Не создаёт causal reasoner |
| AL-427 / AL-466 / AL-417 | решения, планирование и авторизация внешних действий | Не принимает решения, не планирует и не разрешает внешние действия |

## 7. Минимальный контракт interpretation trace

Каждая интерпретация, передаваемая AL-436, должна ссылаться на существующие идентификаторы/версии:
- source_ref, source_span, source_version, language, register, domain;
- task_id, discourse_context_ref, observer/speaker/listener perspective;
- lexical_candidates, morphology, syntax_candidates;
- composition_operator_refs, operator_types, argument_bindings;
- thematic_roles, polarity, modality, quantifier_scope, temporal_scope;
- literal_content, constructional_reading, pragmatic_inferences;
- presuppositions, assumptions, common_ground_refs;
- context_refs, concept_refs, entity_refs, relation_refs;
- entailments, defeasible_inferences, contradictions, alternatives;
- situation_model_ref, world_model_ref;
- provenance_refs, uncertainty, confidence_calibration;
- unresolved_slots, counterexamples, verification_status;
- interpretation_version, parent_version, audit_ref.

Это checklist интерфейса и трассировки, а не новая SQL-схема. Канонические структуры и транзакции остаются у действующих владельцев.

## 8. Принцип проверки понимания

Понимание считается операционно подтверждённым только в пределах конкретной задачи и тестового распределения, если система:
1. восстанавливает правильные отношения и роли, а не только слова;
2. сохраняет отрицание, модальность, кванторы и временную область;
3. различает буквальное содержание и прагматический вывод;
4. объясняет контекстный выбор и сохраняет альтернативы;
5. выявляет скрытые предпосылки;
6. проверяет логические следствия и строит контрпримеры;
7. переносит структуру на новые формулировки и сущности;
8. обновляет интерпретацию после опровергающего свидетельства;
9. сообщает о пробелах и неуверенности;
10. сохраняет provenance каждого существенного утверждения.

Ни один одиночный тест не доказывает общее понимание, человеческую эквивалентность или субъективный опыт.

## 9. Уровни научной и инженерной уверенности

Разделять:
- эмпирическое наблюдение поведения;
- нейрофизиологическую корреляцию;
- причинное свидетельство (с учетом дизайна и ограничений);
- теоретическую интерпретацию;
- вычислительную модель;
- инженерную гипотезу для IThink;
- фактически реализованный и воспроизводимый механизм.

N400/P600, активация отдельных областей и успешная предсказательная модель не являются универсальными диагностическими сигналами «понимания». Теории композиции, grounded cognition, predictive processing и прагматического вывода конкурируют и могут описывать разные уровни.

## 10. Архитектурные запреты

1. AL-436 остаётся владельцем цифрового построения целостного смысла.
2. AL-463 остаётся научным capability dossier по нейробиологии языка.
3. AL-103 и AL-445 сохраняют grounding/communication и text acquisition.
4. AL-055 сохраняет semantic representation and versioned meaning.
5. AL-423 остаётся единственной World Model.
6. AL-499/113 сохраняют situation model и state estimation.
7. AL-118/439/440/441/245/494 сохраняют retrieval, attention, working memory, control, provenance и causal reasoning.
8. AL-500 не создаёт второй semantic engine, parser, lexicon, concept graph, knowledge base, memory, World Model или cognitive identity.

## 11. Критерии документальной полноты

- 40 процедур AL500.01–AL500.40.
- 120 уникальных инвариантов.
- 10 read-only evidence views.
- EXP-414: 96 уникальных сценариев, 8 групп × 12; все NOT_STARTED.
- Research 88: 16 библиографических источников, 16 уникальных URL, 3 synthesis records.
- README и source catalog обновлены.
- Все сценарии остаются планом до фактического выполнения.
- Документальная проверка не объявляется runtime, нейрофизиологической или биологической валидацией.


## AL-512 interface contract — reality correspondence qualification

AL-500 remains a research-to-engineering specification for semantic comprehension and compositional interpretation, not a second runtime. Interpretation traces passed to AL-436 may be accompanied by AL-512 RCC references that distinguish formal, empirical, measurement, causal, historical, normative, fictional and computational claim classes. AL-512 must preserve AL-500's scope and must not implement a competing parser or semantic engine.


## AL-530 interface — research supplement and implementation ownership

AL-500 remains a research supplement for neurocognitive semantic comprehension and composition. AL-530 consumes its evidence and maps research findings to testable architecture contracts without duplicating AL-500 procedures or claiming that human neurocognitive mechanisms are implemented in IThink.
