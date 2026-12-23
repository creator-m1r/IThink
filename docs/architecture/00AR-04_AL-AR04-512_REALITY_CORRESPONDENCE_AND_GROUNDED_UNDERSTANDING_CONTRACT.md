# AL-AR04-512 — Контракт соответствия понимания реальности и квалификация связей утверждений с объектами

**Идентификатор:** AL-AR04-512  
**Название:** Reality Correspondence and Grounded Understanding Contract  
**Версия:** 1.0  
**Дата:** 2026-12-23  
**Статус:** L1 — исследовательско-инженерная архитектурная спецификация. Реализация, выполнение сценариев и независимая валидация не заявляются.  
**Нормативный принцип:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Зависимости:** AL-AR04-055, 103, 113, 114, 115, 116, 131, 171, 173, 199, 436, 500, 510, 511; AL-041 и AL-087 в части оценки адекватности и assurance governance.

## 1. Назначение

AL-512 определяет межмодальный и междоменный контракт, по которому IThink устанавливает **какой именно тип соответствия заявлен между интерпретацией, утверждением, понятием, наблюдением, формальной конструкцией, моделью, действием и целевым объектом**, а также какие виды свидетельств допустимы для проверки именно такого соответствия.

Главный вопрос AL-512: **«Что именно утверждается о чём, в каком смысле это относится к объекту или области, и какой вид проверки способен обосновать данную связь?»**

Проблема не сводится к обнаружению объекта или сопоставлению слова с изображением. Система может:
- правильно распознать слово, но ошибочно выбрать референт;
- правильно определить референт, но приписать ему неподтверждённое свойство;
- иметь формально непротиворечивое описание, которое не соответствует физическому объекту;
- получить числовое значение, не доказав валидность измерения;
- корректно доказать теорему внутри формальной системы, но не получить тем самым эмпирическое доказательство физического закона;
- симулировать поведение механизма, не доказав, что реальный механизм устроен так же;
- понять команду, не имея способности или разрешения выполнить её;
- сослаться на документ, не проверив достоверность документа и компетенцию его автора;
- описать социальный институт, не смешивая юридический статус с физическим свойством;
- построить контрфактический сценарий и ошибочно записать его как произошедшее событие;
- описать вымышленный объект корректно внутри художественного мира, не утверждая его физическое существование.

AL-512 вводит **Reality Correspondence Contract (RCC)** и **Claim-to-World Correspondence Record (CWCR)** как версионируемые контрактные представления. Они содержат ссылки на канонические записи владельцев, классификацию утверждения, тип целевого объекта, отношение соответствия, требуемый маршрут свидетельств, допустимые выводы, ограничения и статус проверки. AL-512 не создаёт второе хранилище утверждений, наблюдений, объектов, свидетельств или моделей.

## 2. Основной архитектурный тезис

**Понимание не подтверждается одним лишь совпадением символов, согласованностью описаний или правдоподобием ответа.** Оно требует корректной связи между:
1. выражением или иной формой представления;
2. конкретным употреблением и интерпретацией;
3. понятием, сущностью, событием или формальным объектом;
4. заявленным свойством, отношением, процессом или закономерностью;
5. областью, в которой утверждение имеет смысл;
6. свидетельством, подходящим для типа утверждения;
7. проверкой, способной обнаружить релевантную ошибку;
8. допустимым выводом с сохранением ограничений.

Связь должна быть типизирована. Нельзя использовать общий флаг `grounded=true` как замену содержательной квалификации.

## 3. Архитектурная граница и владельцы

AL-512 — **контрактный координатор квалификации соответствия**. Он определяет, какие интерфейсные записи необходимы для обоснованного перехода от понимания к утверждению о мире. Он не реализует специализированные механизмы владельцев.

| Владелец | Каноническая ответственность | Контракт AL-512 |
|---|---|---|
| AL-055 | канонические понятия, сущности, типизированные отношения, версии значений и согласованность онтологии | использует canonical IDs, semantic types, ontology version; не создаёт реестр |
| AL-103 | язык, общая референция, коммуникационное заземление и переговоры о значении | принимает interpretation/reference records; не парсит язык повторно |
| AL-113 | единое когнитивное состояние, оценка ситуации и синхронизация World Model | читает version-pinned state snapshots; не оценивает состояние повторно |
| AL-114 | сенсорная трансдукция, признаки и распознавание объектов | использует квалифицированные perceptual outputs; не обрабатывает сигналы |
| AL-115 | мультимодальное связывание, надёжность каналов и разделение источников | использует fusion/source-separation receipts; не сливает каналы повторно |
| AL-116 | устойчивое соответствие идентичности сущностей через пропуски и окклюзии | использует entity correspondence status; не ведёт tracking |
| AL-131 | эпистемический аудит, локализация ошибок и governed belief revision | передаёт конфликты/ошибки; AL-512 не меняет убеждения |
| AL-171 | symbol grounding, referent binding, grounding anchors и статусы привязки | получает точную классификацию требуемого соответствия; не повторяет grounding cycle |
| AL-173 | идентификация и калибровка сенсомоторных отображений и инструментальных цепочек | использует калибровочные и action-channel receipts; не калибрует устройство |
| AL-199 | многослойная модель реальности, перспектива наблюдателя, RealityStatus и расхождения | использует RealityStatus и discrepancy refs; не создаёт вторую модель реальности |
| AL-436 | композиция смысла, интегрированная ситуационная модель и тесты понимания | получает RCC и возвращает task-scoped interpretation/test records; не заменяет интеграцию |
| AL-500 | исследовательская детализация нейрокогнитивной композиции языкового понимания | использует как научно-инженерное основание, не как отдельный runtime |
| AL-510 | координация семантических изменений между представлениями | принимает typed semantic delta при изменении correspondence contract |
| AL-511 | эпистемические границы, покрытие и остаточные неизвестные | использует coverage dossier; AL-512 не считает полноту знания |
| AL-041 | адекватность моделей и интерпретация результатов исследований | передаёт model criticism и adequacy receipts |
| AL-087 | assurance cases, независимая проверка и принятие остаточного риска | принимает аргументы/свидетельства; AL-512 не сертифицирует и не принимает риск |

Если владелец недоступен, его поле не восполняется выдуманным значением. Контракт получает `OWNER_UNAVAILABLE`, `UNKNOWN`, `NOT_ASSESSED` или `BLOCKED` с указанием зависимого вывода.

## 4. Терминология: не смешивать уровни

- **Expression:** строка, речевой фрагмент, жест, метка, формула, изображение или иной носитель.
- **Interpretation:** контекстно обусловленная интерпретация выражения.
- **Concept:** обобщённая единица знания; не тождественна отдельному экземпляру.
- **Referent:** объект, процесс, событие, абстрактная сущность или область, на которую указывает выражение/понятие в заданной семантике.
- **Target domain:** область, относительно которой сформулировано утверждение.
- **Claim:** проверяемое утверждение с субъектом, предикатом, аргументами, модальностью, областью действия и происхождением.
- **Correspondence relation:** тип отношения между claim/representation/evidence и target.
- **Evidence item:** свидетельство, зарегистрированное владельцем; ссылка не равна его истинности.
- **Validation procedure:** процедура, способная проверить заданное свойство в объявленных условиях.
- **RealityStatus:** классификация происхождения/режима записи по AL-199; не оценка истинности.
- **Grounding status:** квалификация привязки по AL-171; не универсальная шкала истинности.
- **Adequacy:** пригодность модели для конкретного назначения, оцениваемая AL-041.
- **Coverage:** охват требований и границ знания, оцениваемый AL-511.

## 5. Типы утверждений и допустимые маршруты обоснования

AL-512 различает классы утверждений. Классификация может быть составной; если одно предложение содержит эмпирическую, математическую и нормативную части, они декомпозируются на атомарные claims с сохранением связи с исходным высказыванием.

| Класс claim | Пример предмета утверждения | Подходящий маршрут | Недопустимая подмена |
|---|---|---|---|
| PHYSICAL_EMPIRICAL | объект существует, имеет свойство, процесс происходит | наблюдение, измерение, репликация, контроль условий | словарное определение или симуляция как физическое наблюдение |
| MEASUREMENT | величина равна значению в единицах и условиях | калиброванный прибор/метод, неопределённость, traceability | сырое число без единиц и калибровки |
| FORMAL_MATHEMATICAL | теорема следует из аксиом/правил | доказательство в явно указанной формальной системе | физический эксперимент как замена доказательства |
| COMPUTATIONAL | программа/алгоритм выдаёт результат при входах и версии | воспроизводимый запуск, тестовые векторы, среда, код и trace | текстовое описание кода как факт исполнения |
| MODEL_STRUCTURAL | модель представляет структуру/динамику target | проверка предпосылок, структуры, параметров и области применимости | визуальная похожесть модели на объект |
| CAUSAL_MECHANISTIC | вмешательство/механизм изменяет результат | причинный дизайн, контрфактические ограничения, механизм и независимые проверки | корреляция или временная последовательность |
| HISTORICAL | событие произошло в прошлом | источники, датировка, происхождение, сопоставление независимых свидетельств | текущая реконструкция как прямое наблюдение прошлого |
| SOCIAL_INSTITUTIONAL | статус, правило или институт действует в сообществе | документы, полномочия, юрисдикция, практика и дата действия | физические признаки как доказательство юридического статуса |
| NORMATIVE | действие разрешено/обязательно/предпочтительно | явная система норм, компетентный authority, scope | описание факта как автоматическое обоснование нормы |
| FUNCTIONAL_CAPABILITY | агент/устройство может выполнить функцию | спецификация, калибровка, безопасный тест, фактический outcome | понимание команды как доказательство способности |
| FICTIONAL_VIRTUAL | объект/событие существует внутри заданного вымышленного/виртуального мира | канонический источник мира, версия, внутренняя непротиворечивость | утверждение о физическом существовании |
| COUNTERFACTUAL | что произошло бы при изменении условия | явно заданная альтернатива, причинная модель, допущения | запись как исторического события |
| PREDICTIVE | ожидаемый будущий исход | заранее зафиксированный прогноз, горизонт, условия и outcome | ретроспективное редактирование прогноза |
| MIXED | составное утверждение нескольких типов | декомпозиция, отдельный маршрут для каждого компонента | единая недифференцированная оценка |

Тип claim определяет требуемую форму проверки, но не заранее гарантирует её доступность или достаточность.

## 6. Типы соответствия claim–target–evidence

Допустимые отношения включают:
- `DENOTES`: выражение обозначает сущность/понятие в контексте;
- `REFERS_TO_INSTANCE`: конкретное употребление указывает на экземпляр;
- `INSTANTIATES`: экземпляр удовлетворяет формальному типу/категории в заданной онтологии;
- `OBSERVED_AS`: наблюдение зарегистрировало признаки target с определённой перспективы;
- `MEASURED_AS`: результат получен измерительной процедурой;
- `RECONSTRUCTED_AS`: состояние выведено из наблюдений;
- `REPORTED_BY`: источник сообщает claim, не делая его автоматически истинным;
- `PROVED_WITHIN`: claim доказан внутри указанной формальной системы;
- `COMPUTED_BY`: результат вычислен конкретной версией программы/модели;
- `MODELS`: representation/model описывает target в указанной области;
- `PREDICTS`: модель заранее предсказывает outcome;
- `SIMULATES`: результат существует внутри симуляционной среды;
- `CAUSALLY_SUPPORTS`: свидетельство поддерживает причинный claim в пределах дизайна;
- `AUTHORIZES`: компетентный нормативный источник устанавливает допустимость/обязательность;
- `HOLDS_IN_FICTIONAL_SCOPE`: claim относится к указанному вымышленному/виртуальному миру;
- `DEPENDS_ON_COUNTERFACTUAL_ASSUMPTION`: вывод условен относительно изменённого предположения.

Нельзя заменять одно отношение другим. `REPORTED_BY` не равно `OBSERVED_AS`; `SIMULATES` не равно `OBSERVED_AS`; `PROVED_WITHIN` не равно `PHYSICAL_EMPIRICAL); `UNDERSTOOD` не равно `CAN_EXECUTE`.

## 7. Канонические контрактные структуры

### 7.1 RealityCorrespondenceContract (RCC)
- contract_id;
- cognitive_identity_ref;
- task_contract_ref;
- intended_use;
- claim_set_ref;
- target_domain;
- target_scope;
- time_scope;
- observer_perspective_ref;
- claim_taxonomy_version;
- correspondence_vocabulary_version;
- required_evidence_routes;
- prohibited_substitutions;
- acceptance_criteria;
- risk_class_ref;
- owner_refs;
- source_snapshot_refs;
- created_at;
- status;
- supersedes_contract_ref.

### 7.2 ClaimToWorldCorrespondenceRecord (CWCR)
- correspondence_id;
- contract_id;
- claim_ref;
- claim_revision_ref;
- claim_class;
- atomic_claim_refs;
- target_ref;
- target_type;
- target_scope;
- correspondence_relation;
- grounding_status_ref;
- reality_status_ref;
- evidence_refs;
- validation_protocol_refs;
- source_lineage_refs;
- alternative_targets;
- assumptions;
- conditions;
- uncertainty_refs;
- owner_receipts;
- admissible_conclusion;
- prohibited_conclusions;
- status;
- revision;
- created_at.

### 7.3 EvidenceRouteRequirement
- route_id;
- claim_class;
- target_type;
- required_evidence_kind;
- required_provenance_fields;
- source_independence_requirement;
- calibration_requirement;
- formal_system_ref;
- validation_method_ref;
- temporal_validity;
- minimum_context;
- disqualifying_conditions;
- abstention_conditions;
- owner_ref.

### 7.4 CorrespondenceChallenge
- challenge_id;
- correspondence_id;
- challenged_relation;
- challenge_type;
- counterexample_ref;
- alternative_explanation_refs;
- discriminating_test_ref;
- outcome_ref;
- unresolved_reason;
- status.

### 7.5 CorrespondenceDecisionReceipt
- receipt_id;
- correspondence_id;
- decision_type;
- owner_decisions;
- evidence_manifest_ref;
- limitations;
- reviewer_refs;
- authorization_ref;
- timestamp;
- immutable_history_ref.

Это интерфейсные структуры и ссылки, а не требование создавать отдельные физические таблицы или дублировать canonical payloads. SQL mapping остаётся за владельцами хранения и транзакций.

## 8. Сквозной цикл AL-512

1. Получить task contract и конкретные claims от AL-436/AL-500/другого владельца.
2. Зафиксировать точные версии claims, source spans, owner refs и shared-state cutoff.
3. Разложить смешанное высказывание на атомарные claims, сохранив parent-child lineage.
4. Определить claim class, target type, domain, time scope и intended use; неизвестные поля не заполнять догадками.
5. Получить grounding/reference receipts AL-171/AL-103 и identity receipts AL-116, если они применимы.
6. Получить RealityStatus, observer perspective и representation lineage из AL-199.
7. Получить наблюдения, measurement metadata и sensor/source receipts у AL-113/114/115/173.
8. Определить correspondence relation; не выводить его только из лексической близости или co-occurrence.
9. Выбрать evidence route, который подходит классу утверждения и типу target.
10. Проверить происхождение, версию, независимость, калибровку, условия и временную актуальность evidence.
11. Проверить, что процедура способна обнаружить именно тот класс ошибки, который важен для claim.
12. Сохранить альтернативные target mappings, competing explanations и отрицательные результаты.
13. Проверить недопустимые подмены: simulation/observation, proof/measurement, report/fact, command/action, model/target.
14. Сформировать допустимое заключение и список запрещённых экстраполяций.
15. Передать coverage gaps AL-511; model adequacy questions AL-041; epistemic conflicts AL-131; safety/assurance questions AL-087.
16. Передать semantic deltas AL-510 и интегрированную интерпретацию AL-436.
17. Закрыть только контрактные обязательства, для которых получены требуемые receipts; остальное оставить OPEN/BLOCKED/UNKNOWN.
18. При изменении source revision, target identity, context, model, calibration или intended use проверить stale dependencies и открыть ревизию.

## 9. Тридцать процедур AL512.01–AL512.30

Каждая процедура обязана сохранять входы, последовательность операций, выходы, ветви отказа и критерии проверки.

### AL512.01 — Зафиксировать intended use и контекст соответствия
Вход: task contract, goal, domain, affected population/object, time horizon, decision consequence. Операции: нормализовать цель; определить, какое утверждение должно быть проверено; задать границы контекста и наблюдателя; определить последствия ложноположительного и ложноотрицательного вывода; сохранить отсутствующие параметры. Выход: RCC draft. Отказ: неопределённый критический контекст блокирует acceptance. Проверка: каждое заключение связано с intended use.

### AL512.02 — Зафиксировать версии claims и источников
Получить immutable claim IDs, revisions, source spans, author/source identity и owner. Не переписывать исходный текст при нормализации. Выход: claim manifest. Проверка: каждое производное утверждение восстанавливается до исходного источника.

### AL512.03 — Декомпозировать смешанное утверждение
Выделить атомарные утверждения и связи логической композиции: conjunction, disjunction, condition, quantifier, modality, temporal scope. Не терять отрицание и область действия. Выход: claim decomposition tree. Отказ: неоднозначная декомпозиция сохраняется как alternatives.

### AL512.04 — Классифицировать тип утверждения
Назначить один или несколько классов из раздела 5, с обоснованием и версией таксономии. Не выбирать класс только по словам-маркерам. Выход: claim classification record. Проверка: классификация соответствует предмету проверки, а не стилю текста.

### AL512.05 — Квалифицировать тип target
Различить физический экземпляр, класс объектов, процесс, событие, формальную сущность, вычислительную модель, социальный институт, нормативную систему, fictional/virtual entity и counterfactual target. Выход: typed target reference. Отказ: неизвестный target остаётся unresolved.

### AL512.06 — Выбрать correspondence relation
Выбрать relation из зарегистрированного словаря. Проверить, что relation семантически совместим с claim class и target type. Выход: typed correspondence candidate. Неподдерживаемая связь остаётся candidate/unresolved.

### AL512.07 — Проверить референциальную привязку
Получить grounding receipts AL-171/AL-103; сверить точный symbol occurrence, sense, referent, context и scope. Не повторять resolution. Выход: reference dependency receipt.

### AL512.08 — Проверить идентичность экземпляра
Получить AL-116 identity correspondence и альтернативы. Различать типовую принадлежность, похожесть и идентичность экземпляра. Выход: instance identity qualification.

### AL512.09 — Проверить RealityStatus и perspective
Получить RealityStatus и ObserverPerspective из AL-199. Уточнить, является ли запись observation, reconstruction, prediction, simulation, counterfactual, fiction или historical record. Выход: reality-mode qualification.

### AL512.10 — Построить evidence route
Для каждого claim class определить обязательный вид evidence, необходимые owner receipts, source provenance, условия, ограничения и disqualifying states. Выход: EvidenceRouteRequirement. Не существует универсального evidence route для всех классов.

### AL512.11 — Проверить происхождение свидетельств
Сверить источник, дату, метод, цепочку преобразований, доступность исходного материала и точные версии. Повторно опубликованные копии одного источника не считать независимыми.

### AL512.12 — Проверить независимость источников
Выявить общие данные, калибровки, библиотеки, авторов, методологические допущения, производные документы и цепочки цитирования. Отметить correlated evidence. Не вычислять универсальную независимость одним числом.

### AL512.13 — Квалифицировать измерительный маршрут
Проверить measurand, прибор, калибровку, traceability, единицы, диапазон, условия, неопределённость, метод обработки и дату. Отсутствие одного критического элемента ограничивает заключение.

### AL512.14 — Квалифицировать физическое наблюдение
Проверить, что источник действительно зарегистрировал внешний объект/событие, а не синтетическую запись, replay или симуляцию. Учитывать observer perspective, detection limits и возможность скрытых состояний.

### AL512.15 — Квалифицировать формальное доказательство
Зафиксировать язык, аксиомы, правила вывода, определения, версию формальной системы, proof object/checker и границы интерпретации. Заключение: PROVED_WITHIN(system, assumptions), а не автоматически PHYSICALLY_TRUE.

### AL512.16 — Квалифицировать вычислительный результат
Зафиксировать code/model version, input hash, runtime environment, dependencies, configuration, determinism assumptions, execution receipt и output provenance. Текст кода не доказывает запуск.

### AL512.17 — Квалифицировать модельное соответствие
Сверить модельную структуру и scope с target, предпосылки, параметры, calibration, out-of-domain условия и residuals через AL-041/AL-199. Fit на выборке не является полной онтологической идентичностью модели и мира.

### AL512.18 — Квалифицировать причинное/механистическое утверждение
Передать оценку причинной идентификации соответствующему causal owner. Сверить intervention/identification assumptions, confounding, temporal order, mechanism evidence и external validity. AL-512 не создаёт causal engine.

### AL512.19 — Квалифицировать историческое утверждение
Проверить происхождение и датировку источников, независимость свидетельств, близость к событию, архивную сохранность, альтернативные реконструкции и scope. Отделить contemporary observation от retrospective reconstruction.

### AL512.20 — Квалифицировать социально-институциональное утверждение
Проверить юрисдикцию, действующую редакцию документа, authority, дату вступления в силу, адресатов, исключения и практику применения. Физическое наличие документа само по себе не доказывает его юридическую силу.

### AL512.21 — Квалифицировать нормативное утверждение
Разделить descriptive и normative claims. Установить norm source, authority, scope, conflict hierarchy, effective date и допустимую интерпретацию. Не выводить обязанность только из факта существования.

### AL512.22 — Квалифицировать fictional/virtual referent
Указать universe/simulation/game/document scope, canonical version и внутримировые источники. Подтверждение внутри вымышленной области не переносится на физический мир.

### AL512.23 — Квалифицировать counterfactual и predictive claims
Сохранить изменённые предпосылки, causal model version, temporal horizon и prediction timestamp. Разделить simulated consequence, forecast и observed outcome.

### AL512.24 — Проверить понимание функциональными последствиями
Получить тесты AL-436/AL-171/AL-173. Проверить, что успешная интерпретация даёт правильные различающие ожидания или безопасно ограниченное действие в пределах разрешённой среды. Не исполнять физические действия самостоятельно.

### AL512.25 — Проверить категориальные подмены
Применить типизированные запреты: word≠referent; image≠object; model≠target; simulation≠observation; proof≠measurement; report≠fact; command≠execution; capability claim≠authorization; correlation≠cause. Выход: substitution audit.

### AL512.26 — Сформировать challenge set
Для каждого correspondence relation задать отрицательные и контрастивные случаи: похожий объект, другой экземпляр, неверный контекст, неверная единица, устаревшая модель, общий источник ошибки, альтернативный мир. Выбор испытаний принадлежит соответствующим владельцам.

### AL512.27 — Сформировать допустимое заключение
Сгенерировать scope-bounded conclusion, перечислить какие именно отношения подтверждены, какие только кандидатны, какие не проверялись и какие выводы запрещены. Не сводить разные классы evidence к одному score.

### AL512.28 — Передать неразрешённые пробелы
Направить gaps владельцам AL-511, AL-131, AL-041, AL-087, AL-052/123 и AL-510. Указать exact dependency, expected receipt, stop condition и impact. Не создавать собственную очередь вопросов или evidence registry.

### AL512.29 — Пересмотреть устаревшую связь
При изменении referent identity, concept version, source, calibration, model, context, law/policy, fictional canon или task scope определить зависимые claims, пометить stale и запросить owner review. Историю не переписывать.

### AL512.30 — Выпустить и архивировать decision receipt
Собрать ссылки на contract, claims, target, route, evidence, validation, owner receipts, limitations, reviewer and approval. Сохранить immutable revision. Без required receipts результат остаётся incomplete/blocked.

## 10. Статусы соответствия

Статусы не образуют единой линейной шкалы:
- `UNCLASSIFIED` — тип claim/target ещё не определён;
- `UNRESOLVED_REFERENCE` — target mapping не разрешён;
- `CANDIDATE_CORRESPONDENCE` — связь предложена, но не прошла требуемые проверки;
- `PROVENANCE_LINKED` — происхождение прослеживается, истинность не установлена;
- `ROUTE_APPROPRIATE` — выбран подходящий метод проверки, но его результат ещё не получен;
- `SUPPORTED_WITHIN_SCOPE` — свидетельства поддерживают claim в обозначенной области;
- `FORMALLY_ESTABLISHED_WITHIN_SYSTEM` — доказано внутри заданной формальной системы;
- `MEASURED_WITHIN_CALIBRATED_RANGE` — измерение прошло указанные проверки;
- `OPERATIONALLY_SUPPORTED` — проверены операционные следствия в разрешённой среде;
- `DISPUTED` — конкурирующие интерпретации/свидетельства не разрешены;
- `OUT_OF_SCOPE` — вывод выходит за пределы контракта;
- `STALE` — зависимость изменилась и требует пересмотра;
- `NOT_ASSESSED` — проверка не проводилась;
- `BLOCKED` — обязательный владелец, источник или разрешение недоступен;
- `REJECTED_FOR_THIS_RELATION` — именно заявленный тип связи не прошёл проверку;
- `UNKNOWN` — данных недостаточно для классификации.

`SUPPORTED_WITHIN_SCOPE` не является абсолютной истиной. `FORMALLY_ESTABLISHED_WITHIN_SYSTEM` и `MEASURED_WITHIN_CALIBRATED_RANGE` не являются взаимозаменяемыми. `REJECTED_FOR_THIS_RELATION` не означает, что target не существует или что альтернативная связь невозможна.

## 11. Ошибки, угрозы и восстановление

Регистрируются отдельно: semantic type error; referent substitution; identity collision; modality mismatch; observer-perspective omission; unit/dimension mismatch; calibration expiry; source dependence; provenance break; simulation-to-reality leakage; proof-to-empirical leakage; report-to-fact leakage; capability-to-authorization leakage; fictional-to-physical leakage; counterfactual-to-history leakage; stale target; context shift; hidden assumption; scope inflation; post-hoc prediction rewrite; unsupported causal leap; false absence; unqualified extrapolation.

При обнаружении ошибки:
1. сохранить исходное claim и его предыдущий статус;
2. создать challenge record и указать точный нарушенный контракт;
3. определить затронутые downstream conclusions через dependency owner;
4. приостановить только зависимые выводы, не уничтожая независимые корректные claims;
5. запросить проверку у канонического владельца;
6. выполнить регламентированную ревизию;
7. повторно оценить AL-511 coverage dossier и AL-436 integration episode;
8. сохранить regression obligation.

## 12. Псевдокод контрактного цикла

```text
function qualify_correspondence(task, claims):
    contract = freeze_task_scope(task)
    manifest = resolve_immutable_claim_revisions(claims)

    atomic_claims = decompose_mixed_claims(manifest)
    results = []

    for claim in atomic_claims:
        claim_type = classify_claim_type(claim)
        target_type = resolve_target_type_without_forcing_identity(claim)
        if claim_type is UNKNOWN or target_type is UNKNOWN:
            results.append(UNCLASSIFIED_OR_UNRESOLVED(claim))
            continue

        grounding = read_owner_receipt(AL171, claim)
        reality = read_owner_receipt(AL199, claim)
        evidence_route = select_route_by_claim_and_target_type(
            claim_type, target_type, contract.intended_use
        )

        if evidence_route.owner_unavailable:
            results.append(BLOCKED(claim, evidence_route))
            continue

        evidence = resolve_owner_evidence_refs(evidence_route)
        audit = check_provenance_independence_scope_and_substitutions(
            claim, grounding, reality, evidence
        )

        if audit.has_category_error:
            results.append(REJECTED_FOR_THIS_RELATION(claim, audit))
            continue

        validation = request_owner_validation(evidence_route, audit)
        results.append(scope_bound_decision(claim, validation, audit))

    return immutable_receipt(contract, results, unresolved_obligations)
```

Псевдокод описывает контрактную оркестрацию, а не реализованный runtime.

## 13. Требования к валидации и зрелости

Уровни зрелости: L0 — идея; L1 — спецификация; L2 — структурный аудит; L3 — локальная реализация; L4 — независимое воспроизведение; L5 — эксплуатационная валидация в объявленном домене. AL-512 заявляется только как L1 до фактического выполнения соответствующих работ.

Критерии структурной приёмки:
- 30 уникальных процедур;
- 109 уникальных инвариантов;
- 8 read-only views;
- 81 сценарий EXP-426 с явным NOT_STARTED;
- Research 100 с 10 источниками;
- все evidence routes имеют claim class, owner, required fields и abstention conditions;
- каждый статус имеет определение и запрещённые интерпретации;
- ни один интерфейс не создаёт вторую canonical record store;
- все owner handoffs адресованы точным владельцам;
- все выводы scope-bounded;
- runtime/implementation/validation не заявляются без receipts.

## 14. Научные и инженерные ограничения

Symbol grounding остаётся активной научной проблемой, а не решённой технической галочкой. Мультимодальность и embodied interaction могут давать дополнительные каналы обоснования, но сами по себе не гарантируют корректной референции или понимания. Символические и непрерывные представления имеют разные компромиссы; контракт должен сохранять точные типы и происхождение, а не сводить всё к одной форме. Междисциплинарные определения semantic constructs могут расходиться, поэтому термины и уровни анализа должны быть версионированы. Эти положения опираются на исследования symbol grounding, grounded cognition, robotic language grounding и междисциплинарного семантического словаря.

## 15. Governance

AL-512 не имеет права:
- создавать/изменять canonical entity, concept, claim, observation, evidence, world state или policy records;
- самостоятельно выполнять физические действия ради подтверждения;
- считать simulation/LLM response независимым свидетельством;
- объявлять неизвестное отсутствующим;
- выдавать формальное доказательство за эмпирическое;
- продвигать hypothesis/candidate в canonical knowledge;
- принимать safety residual risk;
- заменять owner approval.

Любая каноническая ревизия проходит через владельца соответствующего объекта и установленную процедуру governance. Один Cognitive Identity IThink сохраняет единое состояние; внутренние процедуры не являются отдельными разумами.

## 16. Зависимости и следующие шаги

AL-512 связывает:
- AL-171: reference and grounding qualification;
- AL-199: reality mode, observer perspective and representation lineage;
- AL-113/114/115/116/173: state/perception/source/identity/sensorimotor receipts;
- AL-436/500: integrated meaning and understanding tests;
- AL-041: model adequacy;
- AL-511: epistemic boundary dossier;
- AL-087: independent assurance and residual risk governance;
- AL-510: semantic change reconciliation.

Следующая исследовательская задача после AL-512 — проверить, как система поддерживает одинаковый смысловой объект при изменении представления, перспективы, масштаба, времени и домена, не уничтожая важные различия и не подменяя тождество сходством. Это следует делать как анализ существующих владельцев, а не как автоматическое создание ещё одного world model.


## AL-513 interface contract — cross-representation identity and invariance

AL-512 remains owner of claim–target–evidence correspondence qualification and reality-grounded claim routes. AL-513 supplies a scoped correspondence decision distinguishing referent identity, representation identity, derivation and property-level equivalence. AL-512 decides how that receipt affects a claim's admissible evidence route; AL-513 does not replace claim classification or reality-status qualification.


## AL-514 interface contract — context-dependent property significance

AL-512 remains owner of claim–target–evidence correspondence qualification and reality-grounded claim routes. AL-514 consumes AL-512's exact evidence-route and correspondence receipts when a property-significance assessment relies on a claim about a real target, measured condition or model correspondence. AL-514 adds the task/context-scoped property role and consequence trace; it does not reclassify claims, qualify reality status or substitute relevance for evidence support.


## AL-519 interface — reality correspondence and evidence qualification

AL-512 retains authority over reality correspondence and claim/evidence qualification. AL-519 submits versioned hypothesis, prediction, test-design, execution and evaluation records. Observations, interpretations, simulations, reports and hypotheses remain distinct evidence classes. A generated hypothesis cannot become a factual claim without the required evidence qualification and owner receipt.


## AL-520 interface — evidence qualification and provenance

AL-512 retains reality correspondence and claim/evidence qualification. AL-520 submits traceable source artifacts, report-to-study links, result extractions, dependence edges, appraisals and synthesis proposals. A document, review, citation count or model-generated summary is not independent primary evidence by default. AL-512 decides claim qualification; AL-520 cannot promote its own synthesis into canonical factual state.


## AL-521 interface — reality correspondence and claim qualification

AL-512 retains claim/evidence qualification and reality correspondence. AL-521 preserves original assertions, source lineage, context and candidate incompatibilities; it cannot requalify sources or claims. Both-supporting-and-refuting evidence in one scope is an epistemic conflict state, not permission to promote either side as fact.


## AL-522 interface — causal claim correspondence

AL-512 retains reality correspondence and claim/evidence qualification. AL-522 records the causal target, intervention semantics, evidence, assumptions, identification and sensitivity. It cannot qualify its own causal claims or convert model assumptions into observed reality.


## AL-523 interface — temporal reality correspondence

AL-512 retains qualification of observations, measurements, forecasts and outcome evidence against reality. AL-523 records temporal alignment, state estimate, forecast verification and uncertainty but cannot qualify its own predictions or promote a simulated trajectory to observed fact.


## AL-524 interface — acquisition is not qualification

AL-524 decides what information may be useful and how to acquire it within permission constraints. AL-512 retains qualification of claims, measurements and observations against reality. Successful retrieval, source popularity, expected information gain or attention priority cannot promote content to canonical fact.


## AL-525 interface — remembered content and reality correspondence

AL-525 preserves what was observed, reported, inferred, imagined or reconstructed and links every representation to its origin. AL-512 retains qualification of claims and evidence against reality. Faithful memory of a statement does not establish the statement's truth; memory capture fidelity and proposition truth remain separate.


## AL-526 interface — grounded goal and outcome claims

AL-526 distinguishes desired outcomes, assumptions, predictions, reported progress and verified results. AL-512 retains reality correspondence and claim qualification. A goal is not marked achieved based solely on the planner's own step-completion status; acceptance claims require qualified outcome evidence.


## AL-526 interface — grounded goal and outcome claims

AL-526 distinguishes desired outcomes, assumptions, predictions, reported progress and verified results. AL-512 retains reality correspondence and claim qualification. A goal is not marked achieved based solely on the planner's own step-completion status; acceptance claims require qualified outcome evidence.


## AL-527 interface — grounded decision premises and outcomes

AL-527 links material factual premises and observed consequences to AL-512 reality-correspondence qualification. Preferences and values are not empirical truth claims. A decision rationale must distinguish evidence-backed facts, model-based predictions, assumptions and normative judgments.


## AL-527 interface — grounded decision premises and outcomes

AL-527 links material factual premises and observed consequences to AL-512 reality-correspondence qualification. Preferences and values are not empirical truth claims. A decision rationale must distinguish evidence-backed facts, model-based predictions, assumptions and normative judgments.


## AL-528 interface — reality-grounded experience and lesson qualification

AL-528 links experience claims to AL-512 qualified observations and source provenance. A generated explanation, reconstructed episode, simulated result or candidate lesson cannot be represented as a directly observed fact. Approved lessons preserve the boundary between evidence, inference and hypothesis.


## AL-529 interface — grounded skill claims

AL-529 qualifies skill instructions, demonstrations and competence claims by AL-512 source and reality correspondence. Generated examples, simulations, inferred procedures and reconstructed traces remain distinctly labeled. A successful simulation is not evidence of real-world competence without suitable external validation.


## AL-530 interface — reality correspondence qualification

AL-530 formal equivalence, syntax, type safety and compositionality results do not prove reality correspondence. AL-512 remains owner of grounding and reality correspondence; it must qualify whether a representation's propositions match evidence about the world, and keep simulations, hypotheticals, generated examples and direct observations distinct.
