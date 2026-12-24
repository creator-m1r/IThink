# AL-148 — Единое семантическое промежуточное представление и проверяемые преобразования

**Идентификатор:** AL-148  
**Статус:** L1 — подробная процедурная спецификация  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Связи:** AL-131–AL-147, особенно AL-132 (абстракция), AL-133 (индукция), AL-136 (модель мира), AL-137 (пространство и время), AL-138 (наблюдатель), AL-140 (память), AL-144 (доказательства), AL-146 (закономерности), AL-147 (композиция).  
**Зрелость:** L1. 320 процедурных шагов, 104 инварианта, 50 запланированных экспериментов, 78 предлагаемых runtime-компонентов. Эксперименты не выполнены; реализация компонентов не заявляется.

## 1. Назначение

AL-148 задаёт единое семейство промежуточных представлений (Intermediate Representations, IR) для знаний, понятий, фактов, отношений, математических моделей, логических формул, ограничений, причинных и пространственно-временных моделей, алгоритмов и исполняемого кода.

Единое представление не означает, что все виды информации нужно насильно свести к одному плоскому формату. Архитектура использует общий семантический каркас, внутри которого существуют специализированные типизированные представления с собственными схемами и формальными значениями.

Основная задача — сохранить идентичность сущности, контекст, происхождение, ограничения и смысл при переходе между формами. Производная запись не заменяет исходный источник. Преобразование не считается корректным лишь потому, что его результат синтаксически похож на ожидаемый.

## 2. Архитектурный принцип

**Одна семантическая сущность — множество связанных представлений — проверяемые преобразования — неизменяемая история происхождения.**

Например, утверждение о геометрическом объекте может одновременно иметь:
- языковую формулировку;
- запись сущности и её атрибутов;
- узлы и отношения графа знаний;
- математические символы и ограничения;
- логическую формулу;
- алгоритмический граф;
- typed intermediate code;
- исполняемую реализацию;
- наблюдаемую трассу выполнения.

Эти формы не тождественны. Каждая сохраняет определённую часть смысла. AL-148 указывает, что именно сохраняется, что аппроксимируется, что теряется и как это проверяется.

## 3. Основные различия

- **Entity** — объект предметной области, имеющий устойчивую идентичность.
- **Representation** — формальная или структурированная форма описания entity, утверждения, процесса или модели.
- **Schema** — структура допустимых данных и ограничений.
- **Semantics** — правила интерпретации представления.
- **Context** — условия, в которых интерпретация действительна.
- **Provenance** — происхождение элемента и цепочка преобразований.
- **Mapping** — связь элементов двух представлений.
- **Translation** — преобразование из одной семантической области в другую.
- **Semantic preservation** — сохранение объявленного смысла в определённой модели наблюдений.
- **Forward simulation** — доказательство того, что шаги исходной модели могут быть воспроизведены целевой моделью.
- **Backward simulation** — обратное условие соответствия, требуемое для более сильных утверждений об эквивалентности.
- **Lossy transformation** — преобразование, теряющее информацию.
- **Derived view** — производная форма, которую можно перестроить из источников.
- **Canonical semantic record** — запись идентичности и смысловых отношений, не уничтожающая специализированные формы.

## 4. Канонический семантический каркас

Каждая запись должна иметь:
- entity_id или assertion_id;
- representation_id;
- representation_kind;
- schema_id и schema_version;
- semantic_profile_id;
- context_id;
- typed payload;
- source references;
- provenance chain;
- author or producing process;
- creation time and validity interval;
- epistemic status;
- uncertainty model, если применимо;
- transformations and mappings;
- unresolved obligations;
- integrity hash или иной механизм обнаружения изменений.

Семантическая сущность не обязана иметь одно «правильное» текстовое имя. Синонимы, разные языки, разные контексты и альтернативные определения сохраняются явно.

## 5. Семейство представлений

### 5.1. Языковое
Текст, термины, определения, контекст, авторство и связь с источником. Извлечение не превращает текст в факт автоматически.

### 5.2. Символьное и понятийное
Сущности, типы, атрибуты, отношения, определения, синонимы, области действия и смысловые ветви.

### 5.3. Графовое
Типизированные узлы и отношения, включая n-арные, причинные, временные, пространственные, логические и доказательные связи.

### 5.4. Математическое
Переменные, функции, множества, ограничения, размерности, области определения, предположения, точность и граничные условия.

### 5.5. Логическое
Предикаты, термы, кванторы, правила вывода, модальность, доказательные зависимости и семантика unknown.

### 5.6. Constraint representation
Переменные решения, домены, hard/soft constraints, целевые функции, допустимые состояния и ограничения ресурсов.

### 5.7. Причинное и динамическое
Состояния, события, причинные зависимости, вмешательства, временные отношения, переходы и неопределённость.

### 5.8. Пространственное
Геометрия, топология, координатные системы, единицы, преобразования, допуски и наблюдательная неопределённость.

### 5.9. Алгоритмическое
Операции, типизированные данные, control flow, data flow, state transitions, циклы, эффекты, предусловия и постусловия.

### 5.10. Исполняемое
Инструкции, типы операндов, память, порядок вычислений, исключения, ABI, платформенные условия, source maps и runtime traces.

## 6. Преобразования и доказательства

Каждый перевод задаётся как отдельный объект:

**TransformContract**
- source schema and semantic profile;
- target schema and semantic profile;
- preconditions;
- postconditions;
- preserved properties;
- approximation model;
- information loss declaration;
- side conditions;
- implementation version;
- proof method or validation method;
- test artifacts;
- counterexamples;
- supported scope.

Для простого перевода может быть достаточно schema validation и round-trip checks. Для преобразования алгоритма в исполняемый код нужны более сильные обязательства: соответствие переходов, эффектов, исключений, памяти и наблюдаемых результатов.

Необходимо различать:
1. syntactic validity;
2. type correctness;
3. structural consistency;
4. semantic preservation;
5. observational equivalence;
6. correctness of the original model;
7. empirical adequacy of the source facts.

Проверка перевода не доказывает истинность исходного утверждения. Доказательство сохранения семантики не доказывает, что выбранная модель правильно описывает реальный мир.

## 7. Семантика неполноты и конфликта

AL-148 запрещает схлопывать состояния:
- unknown;
- missing;
- not observed;
- not applicable;
- empty;
- false;
- zero;
- contradictory;
- unresolved.

Для каждого представления фиксируется выбранная семантика логических значений. Closed-world assumption не включается неявно. Несколько определений одного понятия могут сосуществовать в разных контекстах и ветвях.

## 8. Синхронизация представлений

Изменение исходного утверждения не переписывает автоматически все производные формы. Создаётся versioned change event, после чего зависимые представления отмечаются как stale, проверяются и перестраиваются. Все конфликты отображения и непереведённые фрагменты сохраняются.

## 9. Процедурный алгоритм — 260 шагов

### 1. Определение задачи и границ представления
1. Получить задачу и её исходную формулировку.
2. Зафиксировать цель преобразований представления.
3. Определить наблюдаемые свойства, которые обязаны сохраняться.
4. Определить допустимые потери детализации и запретить неоговорённые потери.
5. Указать исходную область знаний и домен.
6. Определить типы исходных свидетельств.
7. Определить доверенные и недоверенные источники.
8. Определить допустимые вычислительные бюджеты.
9. Определить требуемый уровень формальной строгости.
10. Создать неизменяемый паспорт задачи.

### 2. Реестр представлений
11. Получить список поддерживаемых видов представлений.
12. Определить идентификатор каждого вида представления.
13. Зафиксировать версию схемы и семантики.
14. Описать типы узлов и рёбер.
15. Описать допустимые значения и ограничения.
16. Описать единицы измерения и системы координат.
17. Описать временную модель.
18. Описать семантику неизвестного и отсутствующего значения.
19. Описать происхождение и доверие к данным.
20. Описать правила расширения схемы без нарушения совместимости.

### 3. Каноническая семантическая сущность
21. Создать идентификатор исходной сущности.
22. Разделить сущность, её имя и её представления.
23. Сохранить синонимы и локализованные имена.
24. Сохранить тип сущности и контекст.
25. Сохранить свойства с типами и единицами.
26. Сохранить отношения с направлением и кардинальностью.
27. Сохранить временную применимость утверждений.
28. Сохранить модальность и статус истинности.
29. Сохранить конфликтующие определения как отдельные ветви.
30. Сформировать канонический semantic record без стирания исходных форм.

### 4. Типизированная модель фактов и утверждений
31. Разделить observation, assertion, inference, hypothesis и conclusion.
32. Каждое утверждение снабдить источником.
33. Зафиксировать автора или механизм извлечения.
34. Зафиксировать время и условия получения.
35. Указать область применимости.
36. Указать confidence только с определённой семантикой.
37. Отделить вероятность от достоверности и доказанности.
38. Поддержать отрицательные и опровергающие свидетельства.
39. Поддержать unknown, not-applicable и not-observed раздельно.
40. Не объединять противоречивые утверждения без правила разрешения.

### 5. Представление отношений и графов
41. Построить типизированные узлы.
42. Построить типизированные направленные рёбра.
43. Определить семантику каждого отношения.
44. Проверить домен и диапазон отношения.
45. Проверить ограничения кардинальности.
46. Разделить причинные, временные, пространственные и логические рёбра.
47. Поддержать n-арные отношения через явные reification nodes.
48. Поддержать контекстные и квалифицированные отношения.
49. Сохранить происхождение каждого ребра.
50. Проверить графовые инварианты.

### 6. Математическое представление
51. Определить символы и их типы.
52. Определить размерности физических величин.
53. Определить область определения функций.
54. Определить ограничения переменных.
55. Определить точную или приближённую арифметику.
56. Сохранить условия применимости формул.
57. Сохранить предположения и граничные условия.
58. Отличить тождество от эмпирической зависимости.
59. Проверить размерностную согласованность.
60. Связать каждый математический объект с исходными сущностями.

### 7. Логическое представление
61. Выбрать логику и её семантику.
62. Определить сигнатуру предикатов и функций.
63. Разделить свободные и связанные переменные.
64. Определить область квантификации.
65. Сохранить модальность утверждений.
66. Представить unknown без автоматического выбора true/false.
67. Определить правила вывода и их side conditions.
68. Сохранить доказательные зависимости.
69. Отделить непротиворечивость от полноты.
70. Проверить корректность перевода утверждений в формулы.

### 8. Представление ограничений и задач
71. Определить переменные решения.
72. Определить домены переменных.
73. Определить hard constraints.
74. Определить soft constraints отдельно.
75. Определить целевую функцию и её единицы.
76. Сохранить приоритеты и lexicographic objectives.
77. Определить допустимые состояния.
78. Определить ограничения ресурсов.
79. Определить satisfiability semantics.
80. Сохранить unsat core или статус unknown при невозможности решения.

### 9. Представление алгоритма и управления
81. Создать typed operation nodes.
82. Описать входы и выходы операций.
83. Описать предусловия и постусловия.
84. Описать control-flow edges.
85. Описать data-flow edges.
86. Описать state transitions.
87. Описать ветвления и полноту условий.
88. Описать циклы и termination obligations.
89. Описать эффекты и исключения.
90. Связать операции с контрактами AL-147.

### 10. Представление исполняемого кода
91. Определить язык и версию исполнения.
92. Определить промежуточный набор инструкций.
93. Определить типы операндов.
94. Определить модель памяти.
95. Определить порядок вычислений.
96. Определить семантику переполнения и исключений.
97. Определить ABI и платформенные предположения.
98. Сохранить source map к алгоритмическим узлам.
99. Сохранить build flags и dependency versions.
100. Не считать текст кода достаточным описанием семантики.

### 11. Пространственная и временная модель
101. Определить систему координат.
102. Определить начало отсчёта и единицы.
103. Определить преобразования координат.
104. Определить временную шкалу и clocks.
105. Отличить event time от processing time.
106. Описать интервалы и неопределённость измерений.
107. Сохранить траектории и геометрические ограничения.
108. Определить семантику синхронизации событий.
109. Проверить согласованность преобразований.
110. Связать геометрические объекты с исходными сущностями.

### 12. Модель неопределённости и доказательств
111. Определить тип неопределённости.
112. Разделить aleatoric и epistemic uncertainty, если применимо.
113. Сохранить интервалы, распределения или множества возможных значений.
114. Сохранить происхождение вероятностных оценок.
115. Не преобразовывать confidence в вероятность без основания.
116. Сохранить доказательства и контрпримеры.
117. Разделить formal proof и empirical validation.
118. Указать пределы независимости источников.
119. Сохранить unresolved obligations.
120. Не повышать статус знания при потере информации.

### 13. Правила преобразования между формами
121. Создать реестр преобразований.
122. Указать source schema и target schema.
123. Указать предусловия преобразования.
124. Указать постусловия и preservation claims.
125. Указать side conditions.
126. Указать обратимость или необратимость.
127. Указать, какие детали могут быть потеряны.
128. Указать версию преобразователя.
129. Указать proof method или validation method.
130. Отклонить преобразование без определённой семантики.

### 14. Проверка сохранения семантики
131. Определить исходную и целевую семантические области.
132. Определить relation между состояниями двух представлений.
133. Построить forward simulation obligation.
134. При необходимости построить backward simulation obligation.
135. Проверить сохранение наблюдаемых результатов.
136. Проверить сохранение ошибок и исключений.
137. Проверить сохранение эффектов.
138. Проверить сохранение временного и пространственного смысла.
139. Проверить preservation of invariants.
140. Зафиксировать точный scope equivalence claim.

### 15. Многошаговая цепочка преобразований
141. Построить цепочку из типизированных преобразований.
142. Проверить совместимость промежуточных схем.
143. Сохранить intermediate artifacts.
144. Сохранить промежуточные proof obligations.
145. Проверить композицию preservation claims.
146. Отслеживать накопление аппроксимации.
147. Отслеживать потери информации на каждом шаге.
148. Проверить возможность обратного восстановления исходных данных.
149. Определить точку, где цепочка становится lossy.
150. Не приписывать всей цепочке более сильное свойство, чем доказано для каждого перехода.

### 16. Двунаправленное отображение и синхронизация
151. Определить стабильные entity identifiers.
152. Связать source spans с IR nodes.
153. Связать математические символы с графовыми объектами.
154. Связать logical predicates с фактическими записями.
155. Связать algorithm nodes с code instructions.
156. Сохранить one-to-many и many-to-one mappings.
157. Обнаруживать неоднозначные отображения.
158. Сохранять unmapped fragments.
159. Поддержать синхронизацию изменений с конфликтами.
160. Не перезаписывать источник при изменении производного представления.

### 17. Контекст, версии и ветви смысла
161. Определить контекст каждого представления.
162. Сохранять альтернативные определения понятия.
163. Создавать ветви при несовместимых предположениях.
164. Сохранять temporal validity каждого значения.
165. Разделять schema version и knowledge version.
166. Поддержать миграции схемы.
167. Проверять backward compatibility.
168. Сохранять историю изменений.
169. Обнаруживать конфликтующие версии.
170. Не сливать ветви без явного правила и evidence.

### 18. Неизвестное, неполное и противоречивое
171. Определить отсутствующие поля отдельно от unknown.
172. Отличить unknown от false и нуля.
173. Отличить empty collection от missing collection.
174. Сохранять неполные графы.
175. Сохранять локальные противоречия.
176. Сохранять несколько допустимых интерпретаций.
177. Определить трёхзначную или иную выбранную семантику логических значений.
178. Не применять closed-world assumption без явного объявления.
179. Указать, какие выводы блокируются неполнотой.
180. Формировать запрос на дополнительное свидетельство.

### 19. Синтез новых представлений
181. Получить задачу преобразования из AL-147.
182. Определить целевую форму и её требования.
183. Выбрать доступные типизированные правила.
184. Построить кандидаты представления.
185. Сохранить derivation trace каждого кандидата.
186. Проверить типы и схемы.
187. Проверить semantic preservation.
188. Сгенерировать контрпримеры к preservation claim.
189. Сравнить альтернативные представления по полноте и стоимости.
190. Передать кандидат в независимую проверку.

### 20. Нормализация и канонизация
191. Определить цель нормализации.
192. Разделить синтаксическую нормализацию и семантическое преобразование.
193. Зафиксировать допустимые rewrite rules.
194. Проверить side conditions каждого правила.
195. Сохранить исходное представление.
196. Проверить сохранение наблюдаемой семантики.
197. Проверить сохранение provenance.
198. Проверить сохранение порядка эффектов.
199. Ограничить rewrite budget.
200. Сохранить сертификат нормализации или статус incomplete.

### 21. Сопоставление и эквивалентность
201. Определить критерий сравнения представлений.
202. Разделить structural и semantic equivalence.
203. Определить observation model.
204. Проверить типизированные соответствия элементов.
205. Проверить отношение состояний.
206. Проверить сохранение трасс исполнения.
207. Проверить допустимые абстракции.
208. Найти контрпример при различии.
209. Указать неопределённые части сравнения.
210. Не объявлять эквивалентность по совпадению имён или формы.

### 22. Оптимизация и выбор представления
211. Сформировать несколько корректных представлений.
212. Определить целевую платформу.
213. Оценить CPU, RAM, storage и I/O.
214. Оценить стоимость преобразований.
215. Оценить стоимость последующего reasoning.
216. Оценить стоимость сериализации и обмена.
217. Проверить сохранение точности.
218. Проверить hard constraints.
219. Выбрать представление с обоснованным cost profile.
220. Сохранить альтернативы и основания выбора.

### 23. Компактное хранение и слабые устройства
221. Разделить canonical knowledge и derived caches.
222. Определить компактные кодировки без потери семантики.
223. Поддержать ленивую материализацию.
224. Поддержать индексацию по частям.
225. Ограничить глубину рекурсивных структур.
226. Определить верхние границы памяти.
227. Поддержать потоковую обработку.
228. Поддержать checkpoint и resume.
229. Проверить стабильность результата при ограниченном бюджете.
230. Не удалять первоисточник ради компактного представления.

### 24. Верификация и независимые оракулы
231. Сформировать schema validators.
232. Сформировать type validators.
233. Сформировать property tests.
234. Сформировать metamorphic tests.
235. Сформировать differential tests для разных представлений.
236. Подключить независимый theorem prover при доступности.
237. Подключить model checker при подходящей модели.
238. Проверить generated proof certificate независимо.
239. Сохранить все failures и counterexamples.
240. Разделить проверку преобразователя и проверку исходной модели.

### 25. Интеграция с памятью и знаниями
241. Связать IR entities с semantic memory.
242. Связать эпизоды с source evidence.
243. Связать процедуры с algorithm registry.
244. Связать causal model с причинными отношениями.
245. Связать meta-memory с версиями схем.
246. Сохранить retrieval context.
247. Сохранять competing definitions.
248. Обновлять только производные индексы через versioned events.
249. Проверять ссылки и orphan nodes.
250. Не превращать представление в единственный источник истины без governance.

### 26. Исполнение, аудит и управление изменениями
251. Выдать execution-ready form только после проверки.
252. Сохранить manifest всех преобразований.
253. Проверить разрешения на исполнение.
254. Проверить target runtime assumptions.
255. Наблюдать runtime invariants.
256. Сверять фактическую трассу с моделью.
257. Передавать ошибки в AL-145.
258. Сохранять immutable audit trail.
259. Версионировать обновлённые представления.
260. Не выполнять автоматическую модификацию доверенной базы знаний.


### 27. Детерминированная семантическая нормальная форма и канонизация

**Владелец:** существующий AL-148. Подробный контракт: [AL148-SEM-NF-001](../architecture/00AR-04_AL-AR04-148_SEMANTIC_NORMAL_FORM_AND_CANONICALIZATION_PROFILE.md). Процедуры не создают новую семантическую онтологию, entity registry или независимый AL-stage.

#### 27.1. Контракт нормальной формы
261. Определить semantic object kind и точную задачу нормализации.
262. Зафиксировать semantic profile, schema, context snapshot, ontology/vocabulary revisions и rewrite rule set.
263. Разделить source expression, interpretation candidate, semantic structure, canonical record и normal-form artifact.
264. Определить, какие поля принадлежат общему envelope, а какие остаются специализированным typed payload.
265. Сохранить entity/concept/relation identity только через canonical owner references.
266. Сохранить representation identity отдельно от referent identity.
267. Зафиксировать provenance, source spans, owner receipts и transform lineage.
268. Сохранить alternatives, ambiguity, assumptions, unknowns и unsupported constructs.
269. Определить required reconstruction level R1/R2/R3.
270. Отклонить нормализацию без определённого profile/context/equivalence scope.

#### 27.2. Типизированная семантическая структура
271. Построить typed nodes и relations без flattening специализированной семантики.
272. Сохранить predicate, arguments, roles, polarity, operator AST и variable bindings.
273. Сохранить quantifier order, binding and scope.
274. Сохранить modality, deontic force, attribution and epistemic status.
275. Сохранить tense, aspect, event time, reference time and temporal validity.
276. Сохранить condition, exception, presupposition, pragmatic force and discourse relation.
277. Сохранить units, dimensions, numeric exactness, intervals and uncertainty.
278. Сохранить direction, arity, argument positions and relation vocabulary version.
279. Разделить causal, temporal, spatial, functional and part-whole relations.
280. Проверить domain/range, type, cardinality, arity and semantic-profile constraints.

#### 27.3. Детерминированные rewrite rules
281. Определить immutable rule ID/version, source/target types and semantic profiles.
282. Зафиксировать pattern, replacement, preconditions, side conditions and preserved properties.
283. Определить forbidden changes, inverse rule and explicit information loss.
284. Определить deterministic priority/partial order without invented precedence.
285. Проверить capture-avoiding alpha-renaming and free-variable preservation.
286. Применять commutative/associative rewrites только при declared formal semantics.
287. Не сортировать ordered arguments, event sequences, causal chains or effectful operations.
288. Сохранять critical pairs and competing branches when confluence is unproved.
289. Обнаруживать cycles, repeated states, budget exhaustion and nondeterministic dependencies.
290. Сохранять before/after node mapping and rule execution trace for every rewrite.

#### 27.4. Canonical serialization and equality
291. Определить encoding, Unicode, field order, map order, number/string/time/binary encoding.
292. Разделить raw source, source span, interpretation, semantic payload, canonical bytes and receipt digests.
293. Включать profile/schema/context/rewrite/serializer versions in canonical digest dependencies.
294. Не трактовать digest as entity ID, referent identity, semantic equivalence, authority or truth.
295. Разделить byte, syntax, typed structural, alpha, profile-scoped semantic and observation-scoped equivalence.
296. Определить observation model and exact property/condition set for every E5 claim.
297. Не смешивать task adequacy with semantic equivalence.
298. Сформировать per-dimension difference vector and explicit counterexample route.
299. Сохранить incomparable/unknown equivalence dimensions rather than scalar collapse.
300. Проверить deterministic replay against frozen inputs and pinned environment.

#### 27.5. Reconstruction, preservation and owner assurance
301. Разделить exact source reconstruction R1, source-aligned structural reconstruction R2 and proposition reconstruction R3.
302. Не заявлять exact wording recovery from a normal form without retained source bytes/reference.
303. Проверить reconstruction of roles, polarity, operators, scope, context, attribution, time, units and uncertainty.
304. Получить canonical concept/entity/relation receipts from AL-055.
305. Получить interpretation/context candidate and alternatives from AL-414.
306. Получить integration composition and understanding contract from AL-436.
307. Получить representation suitability/switching receipt from AL-209.
308. Получить cross-representation correspondence/equivalence receipt from AL-513.
309. Preserve owner disagreement as CONFLICT/REVIEW_REQUIRED; no local canonicalizer override.
310. Keep normal-form candidate non-canonical until all required owner decisions are present.

#### 27.6. Invalidation, governance and publication
311. Invalidate dependent forms when source, interpretation, ontology, context, schema or rewrite version changes.
312. Preserve prior immutable normal-form revisions and all source/intermediate artifacts.
313. Mark dependent derived views STALE and route revalidation to their canonical owners.
314. Publish read-only references; persist only through authorized owner-controlled interfaces.
315. Keep source, semantic payload, serialization and owner receipt digests distinct.
316. Report COMPLETE/PARTIAL/AMBIGUOUS/NON_CONFLUENT/NON_DETERMINISTIC/CONFLICT/BLOCKED/UNKNOWN.
317. Prevent candidate extraction or deterministic output from auto-promoting ontology/memory/World Model state.
318. Prevent canonicalization from granting execution or external-action authority.
319. Preserve one Cognitive Identity, shared Working State and unified cognitive cycle.
320. Record maturity, validation status and all NOT_STARTED obligations without claiming implementation.

## 10. Инварианты

1. Сущность и её представление имеют разные идентификаторы.
2. Каждое представление имеет тип, версию схемы и семантику.
3. Исходное представление сохраняется неизменяемым.
4. Производное представление хранит lineage до источника.
5. Преобразование имеет явно объявленные source и target schemas.
6. Преобразование имеет предусловия и постусловия.
7. Каждое preservation claim имеет точный scope.
8. Синтаксическое сходство не доказывает семантическую эквивалентность.
9. Синонимы не сливают разные сущности без подтверждения.
10. Контекст является частью интерпретации утверждения.
11. Временная применимость утверждения сохраняется.
12. Единицы измерения обязательны для размерных величин.
13. Система координат обязательна для пространственных значений.
14. Семантика времени и clocks объявляется явно.
15. Observation отделено от inference.
16. Hypothesis отделена от conclusion.
17. Formal proof отделён от empirical validation.
18. Confidence не равен вероятности без определения.
19. Unknown не равен false.
20. Missing не равен empty.
21. Not observed не равен nonexistent.
22. Противоречивые утверждения сохраняются отдельными записями.
23. Closed-world assumption применяется только явно.
24. Логическая семантика фиксируется на схеме.
25. Кванторы и области квантификации не теряются.
26. Математические предположения сохраняются.
27. Области определения функций сохраняются.
28. Размерностная согласованность проверяется.
29. Hard constraints не смешиваются с soft constraints.
30. Целевая функция хранит единицы и приоритеты.
31. Алгоритмические эффекты входят в представление.
32. Control flow и data flow различаются.
33. Циклы сохраняют termination obligations.
34. Исключения и ошибки сохраняют семантику.
35. Модель памяти кода объявляется явно.
36. Порядок вычисления сохраняется, когда он наблюдаем.
37. Source map связывает код с более абстрактными узлами.
38. Преобразования имеют неизменяемую версию.
39. Необратимость преобразования маркируется.
40. Потеря информации измеряется и описывается.
41. Необратимые цепочки не маскируются как round-trip.
42. Многошаговые preservation claims компонуются явно.
43. Forward simulation не подменяет backward simulation.
44. Эквивалентность определяется относительно observation model.
45. Наблюдаемые эффекты входят в equivalence check.
46. Накопление численной погрешности отслеживается.
47. Ambiguous mappings сохраняются неоднозначными.
48. Unmapped fragments не удаляются молча.
49. One-to-many mappings поддерживаются.
50. Many-to-one mappings требуют объяснения агрегации.
51. Schema version отделена от knowledge version.
52. Миграция схемы сохраняет audit trail.
53. Конфликтующие смысловые ветви не сливаются автоматически.
54. Нормализация разделена на синтаксическую и семантическую.
55. Каждое rewrite rule имеет side conditions.
56. Сертификаты преобразований проверяются независимым механизмом.
57. Тестирование не подменяет доказательство универсального свойства.
58. Проверка преобразователя не доказывает истинность исходных данных.
59. Неизвестные obligations не скрываются итоговой оценкой.
60. Исчерпание бюджета означает incomplete.
61. Кэш не становится каноническим источником истины.
62. Компактная кодировка не изменяет смысл.
63. Lazy materialization сохраняет воспроизводимость.
64. Ресурсные лимиты применяются до преобразования.
65. Слабое устройство не является основанием удалить provenance.
66. Изменение источника не переписывает старые производные артефакты.
67. Все изменения проходят versioned governance.
68. Execution-ready representation требует отдельной авторизации.
69. Runtime trace сравнивается с моделью.
70. Ошибки преобразования передаются в систему диагностики.
71. Автоматическая модификация доверенной базы запрещена.
72. Спецификация не означает готовую реализацию.
73. Предлагаемые эксперименты не считаются выполненными.
74. Универсальное IR само по себе не доказывает AGI или сознание.

75. Canonical normal form is pinned to semantic profile, schema, context, rewrite set and serializer versions.
76. Specialized semantic payloads are not flattened into a universal untyped representation.
77. Canonical entity/concept/relation references are issued only by their existing owners.
78. Representation identity, referent identity and semantic equivalence remain distinct.
79. Semantic normalization preserves the complete typed operator and variable-binding structure.
80. Rewrite rules are immutable, typed, preconditioned and side-condition checked.
81. Commutativity and associativity are applied only under declared formal semantics.
82. Non-confluent rewrite paths preserve alternatives; deterministic tie-breaks do not prove confluence.
83. Rewrite cycles and bounded-resource exhaustion are explicit failure states.
84. Deterministic serialization is repeatable only for frozen inputs and pinned dependencies.
85. Source, interpretation, semantic payload, serialization and receipt digests are distinct.
86. Digest equality is not entity identity, semantic equivalence, authority or truth.
87. Equality claims name exact equivalence level and scope.
88. Observational equivalence names an observation model and covered observations.
89. Task adequacy is not semantic equivalence.
90. Exact source reconstruction requires retained original source bytes or immutable source reference.
91. Proposition reconstruction does not claim recovery of original wording.
92. Quantifier, negation, modality, attribution, time, units and epistemic distinctions survive canonicalization.
93. Canonicalization does not convert UNKNOWN, MISSING, NOT_OBSERVED or PARTIAL into stronger states.
94. Context/profile/ontology/rewrite drift invalidates dependent normal forms.
95. Owner disagreement remains explicit and cannot be resolved by local confidence.
96. AL-055 retains canonical concept/entity/ontology authority.
97. AL-414 retains natural-language contextual interpretation authority.
98. AL-436 retains integrated meaning and understanding-test authority.
99. AL-209 retains representation selection and switching authority.
100. AL-513 retains cross-representation correspondence and invariance assurance.
101. AL-148 retains semantic IR, transformation and canonicalization authority.
102. Normal-form publication is read-only until canonical-owner admission.
103. Canonicalization does not authorize execution or external actions.
104. This extension creates no new AL owner, semantic registry, ontology, memory or World Model.

## 11. Предлагаемые runtime-компоненты

1. `RepresentationSchemaRegistry`
2. `RepresentationVersionManager`
3. `CanonicalEntityRegistry`
4. `SemanticIdentityResolver`
5. `ContextualMeaningStore`
6. `TypedAssertionStore`
7. `EpistemicStatusClassifier`
8. `ProvenanceLineageGraph`
9. `TemporalValidityResolver`
10. `ConflictBranchManager`
11. `TypedKnowledgeGraph`
12. `RelationSemanticsRegistry`
13. `NaryRelationEncoder`
14. `GraphInvariantValidator`
15. `OntologyAlignmentChecker`
16. `MathematicalSymbolRegistry`
17. `DimensionalAnalysisEngine`
18. `FormulaDomainChecker`
19. `ConstraintModelBuilder`
20. `LogicalSignatureRegistry`
21. `LogicSemanticsProfile`
22. `QuantifierScopeChecker`
23. `UnknownValueSemantics`
24. `ConstraintTypeChecker`
25. `AlgorithmGraphBuilder`
26. `ControlFlowRepresentation`
27. `DataFlowRepresentation`
28. `StateTransitionRepresentation`
29. `EffectSemanticsRegistry`
30. `ExecutableIRRegistry`
31. `MemoryModelDescriptor`
32. `SourceMapRegistry`
33. `SpatialReferenceFrameRegistry`
34. `TemporalModelRegistry`
35. `UncertaintyRepresentationStore`
36. `EvidenceStatusResolver`
37. `RepresentationTransformRegistry`
38. `TransformContractChecker`
39. `TransformPreconditionChecker`
40. `TransformPostconditionChecker`
41. `SemanticPreservationChecker`
42. `ForwardSimulationVerifier`
43. `BackwardSimulationVerifier`
44. `TranslationValidationEngine`
45. `ProofCertificateStore`
46. `RoundTripLossAnalyzer`
47. `ApproximationErrorTracker`
48. `MappingAmbiguityResolver`
49. `UnmappedFragmentRegistry`
50. `BidirectionalSyncEngine`
51. `SchemaMigrationPlanner`
52. `SemanticVersionBrancher`
53. `ConflictPreservingMerger`
54. `TypedRewriteRuleRegistry`
55. `RewriteSideConditionChecker`
56. `RepresentationEquivalenceChecker`
57. `ObservationModelRegistry`
58. `SemanticDiffEngine`
59. `IndependentOracleAdapter`
60. `DifferentialRepresentationTester`
61. `PropertyRepresentationTester`
62. `MetamorphicRepresentationTester`
63. `RepresentationCostModel`
64. `CPURepresentationProfiler`
65. `MemoryRepresentationProfiler`
66. `LazyMaterializationEngine`
67. `StreamingRepresentationProcessor`
68. `RepresentationCheckpointManager`
69. `DerivedViewCache`
70. `CacheLineageValidator`
71. `ExecutionReadinessGate`
72. `RepresentationAuthorizationGate`
73. `RuntimeSemanticMonitor`
74. `ExecutionTraceCorrelator`
75. `RepresentationAuditLogger`
76. `KnowledgeAdmissionGate`
77. `RepresentationDeprecationManager`
78. `RepresentationGovernanceReporter`

Компоненты — проектная декомпозиция, а не утверждение о существующем коде.

## 12. Запланированные эксперименты

- **EXP-148-01:** Круговой round-trip для lossless typed record.
- **EXP-148-02:** Обнаружение потери метаданных при lossy conversion.
- **EXP-148-03:** Unknown field не должен превращаться в false.
- **EXP-148-04:** Проверка различия missing и empty.
- **EXP-148-05:** Сохранение единиц при переводе физических величин в формулы.
- **EXP-148-06:** Обнаружение размерностной ошибки.
- **EXP-148-07:** Перевод утверждения в логическую формулу с сохранением кванторов.
- **EXP-148-08:** Сохранение временного контекста утверждения.
- **EXP-148-09:** Сохранение нескольких противоречащих определений.
- **EXP-148-10:** Проверка provenance при объединении двух графов.
- **EXP-148-11:** Преобразование knowledge graph в relational schema и обратно.
- **EXP-148-12:** Сопоставление predicate и graph relation.
- **EXP-148-13:** Преобразование constraint model в algorithm graph.
- **EXP-148-14:** Преобразование algorithm graph в typed IR.
- **EXP-148-15:** Преобразование typed IR в executable code subset.
- **EXP-148-16:** Проверка source map от кода до исходной сущности.
- **EXP-148-17:** Проверка forward simulation для простого преобразователя.
- **EXP-148-18:** Проверка необходимости backward simulation для выбранного claim.
- **EXP-148-19:** Обнаружение некорректного translation rule.
- **EXP-148-20:** Независимая проверка translation certificate.
- **EXP-148-21:** Сравнение IRs при различном синтаксисе, но одинаковой семантике.
- **EXP-148-22:** Контрпример для ложной semantic equivalence.
- **EXP-148-23:** Сохранение порядка побочных эффектов.
- **EXP-148-24:** Сохранение семантики исключений.
- **EXP-148-25:** Сохранение integer overflow semantics.
- **EXP-148-26:** Сохранение floating-point rounding constraints.
- **EXP-148-27:** Накопление ошибки в многошаговой аппроксимации.
- **EXP-148-28:** Обнаружение неоднозначного one-to-many mapping.
- **EXP-148-29:** Обнаружение unmapped source fragments.
- **EXP-148-30:** Миграция schema version с обратной совместимостью.
- **EXP-148-31:** Конфликтующая миграция должна создать отдельную ветвь.
- **EXP-148-32:** Проверка lazy materialization против eager conversion.
- **EXP-148-33:** Потоковая обработка при ограниченной RAM.
- **EXP-148-34:** Checkpoint/resume преобразования.
- **EXP-148-35:** Детерминированность преобразования при фиксированной версии.
- **EXP-148-36:** Property-based тестирование schema invariants.
- **EXP-148-37:** Metamorphic tests для эквивалентных форм.
- **EXP-148-38:** Differential tests между двумя независимыми преобразователями.
- **EXP-148-39:** Проверка relation между logical IR и executable IR.
- **EXP-148-40:** Проверка constraint model против результата solver.
- **EXP-148-41:** Проверка причинной связи при преобразовании causal graph.
- **EXP-148-42:** Сохранение неопределённости при переводе в числовую форму.
- **EXP-148-43:** Сравнение затрат reasoning в разных IR.
- **EXP-148-44:** Сравнение CPU/RAM на слабом профиле.
- **EXP-148-45:** Проверка кэширования без потери lineage.
- **EXP-148-46:** Проверка инвалидации derived views после source update.
- **EXP-148-47:** Сквозной trace от natural-language source до executable instruction.
- **EXP-148-48:** Сквозной semantic diff при изменении исходного определения.
- **EXP-148-49:** Проверка обратимого преобразования на формально ограниченном подмножестве.
- **EXP-148-50:** Полный pipeline convert → validate → execute sandbox → audit.

Все эксперименты имеют статус planned. Ни один результат не приписывается системе до фактического запуска и регистрации артефактов.

## 13. Метрики и критерии приёмки

**Семантическая сохранность:** число закрытых preservation obligations; число валидных контрпримеров; точность source mapping; число unmapped fragments; потери информации на переход.

**Структурная корректность:** schema validation, type validation, dimensional consistency, graph invariants, quantifier preservation, context preservation.

**Прослеживаемость:** доля узлов с provenance; полнота lineage; воспроизводимость версии преобразователя; корректность derived view invalidation.

**Ресурсы:** CPU time, peak RAM, storage, I/O, преобразовательный overhead, размер индексов, стоимость независимой проверки.

**Надёжность:** round-trip behavior, deterministic replay, migration compatibility, checkpoint/resume, сохранность конфликтующих ветвей.

Минимальная приёмка:
1. Для каждого вида IR существует версионированная схема и объявленная семантика.
2. Entity identity отделена от representation identity.
3. Все преобразования имеют TransformContract.
4. Unknown/missing/false/empty различаются.
5. Все потери информации объявлены и локализованы.
6. Semantic preservation проверяется отдельно от syntax/type validity.
7. Производные представления сохраняют lineage.
8. Неоднозначные mappings не разрешаются произвольно.
9. Миграции и конфликты версионируются.
10. CPU-only reference path измерен на конкретном окружении.
11. Независимая проверка доступна для критичных преобразований.
12. Execution-ready формы проходят отдельный authorization gate.

## 14. Научные основания

Источники используются как основание отдельных проектных решений, а не как доказательство готовности IThink.

1. Jiang et al. (2025), **Can Large Language Models Understand Intermediate Representations in Compilers?**, ICML/PMLR 267. Исследование показывает, что понимание синтаксиса IR не гарантирует корректного рассуждения о control flow, циклах и динамическом исполнении; это обосновывает необходимость явной семантики и тестов преобразований. https://proceedings.mlr.press/v267/jiang25p.html
2. Parthasarathy et al. (2024), **Towards Trustworthy Automated Program Verifiers: Formally Validating Translations into an Intermediate Verification Language**, PLDI. Формальная проверка перевода между языками и независимая проверка сертификатов. https://doi.org/10.1145/3656438
3. Berger et al. (2025), **Translation Validation for LLVM's AArch64 Backend**, OOPSLA. Практика translation validation для низкоуровневых преобразований; авторы сообщают об обнаружении ранее неизвестных ошибок backend. https://doi.org/10.1145/3763147
4. DeLong, Fernandez Mir & Fleuriot (2025), **Neurosymbolic AI for Reasoning Over Knowledge Graphs: A Survey**, IEEE TNNLS. Таксономия соединения логического вывода, embeddings и обучения правил в knowledge graph reasoning. https://doi.org/10.1109/TNNLS.2024.3420218
5. Odense & d'Avila Garcez (2025), **A semantic framework for neurosymbolic computation**, Artificial Intelligence. Работа подчёркивает необходимость точного семантического определения того, как символическое знание кодируется в нейросимвольных системах. https://doi.org/10.1016/j.artint.2024.104273
6. Cheng & Sun (2025), **Knowledge Graph Reasoning: A Neuro-Symbolic Perspective**, Springer. Обзор объединения логики, графов знаний и представлений для рассуждения. https://doi.org/10.1007/978-3-031-72008-6
7. Yang et al. (2026), **CIRBench: Evaluating Large Language Models as LLVM IR Optimizers**, ICML/PMLR 306. Benchmark разделяет анализ IR, исправление, семантически сохраняющие преобразования и оптимизацию; полезен как ориентир для независимой оценки IR-операций. https://proceedings.mlr.press/v306/yang26m.html
8. **Neuro-Symbolic Artificial Intelligence: A Task-Directed Survey in the Black-Box Models Era**, IJCAI 2025. Систематизирует rule mining, rule enforcement и program synthesis как разные направления нейросимвольной интеграции. https://ijcai.org/proceedings/2025/1157

## 15. Ограничения и зрелость

AL-148 не утверждает, что:
- существует один формат, который без потерь выражает любую информацию;
- любое представление автоматически переводимо в любое другое;
- перевод сохраняет смысл без явно заданной семантики;
- формальная корректность преобразователя доказывает истинность исходных данных;
- обратное преобразование всегда возможно;
- синтаксическое совпадение является эквивалентностью;
- neural-symbolic integration автоматически решает проблему grounding;
- компоненты реализованы;
- эксперименты выполнены;
- универсальное IR является доказательством сознания или AGI.

**Уровень L1:** спецификация. 260 процедурных шагов, 74 инварианта, 50 запланированных экспериментов, 78 проектных компонентов.

AL-148 canonicalization extension: [AL148-SEM-NF-001](../architecture/00AR-04_AL-AR04-148_SEMANTIC_NORMAL_FORM_AND_CANONICALIZATION_PROFILE.md), 15 ordered phases, 150 procedure steps, 70 invariants and 18 read-only projections. [EXP-148-SNF](EXP-148-SEMANTIC-NORMAL-FORM-VALIDATION.md) defines 80 scenarios SNF-001…SNF-080, all NOT_STARTED. Это subordinate profile; owner review and runtime validation remain NOT_STARTED.

Переход к L2 требует вертикального среза: canonical entity → typed graph → mathematical/logical representation → transform contract → independent validation → provenance-preserving round trip → CPU/RAM profile.

Переход к L3 требует доказуемых преобразований между несколькими классами представлений, независимых translation validators, проверки многошаговых цепочек, конфликтных контекстов, неполных данных, численной аппроксимации и реального исполнения.

**Главный принцип AL-148:** IThink должна уметь менять форму мысли, не теряя того, что эта мысль означает, откуда она получена и насколько обоснована.
