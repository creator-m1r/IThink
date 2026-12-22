# EXP-118 — план валидации AL-186: вычислительная среда и независимое воспроизведение

**Версия:** 2.0.0  
**Статус:** NOT_STARTED. Сценарии описаны; запуск не заявляется.  
**Связанный алгоритм:** AL-186.  
**Источник:** Research 14.  
**Политика:** ручная локальная проверка; GitHub Actions/CI не запускать без отдельного явного разрешения владельца.

## 1. Цель

Проверить, что AL-186 различает environment declaration, observed capture, execution record, replay attempt, comparison result и независимость. Ни один тест на наличие файлов или совпадение digest не должен самостоятельно приводить к REPRODUCED.

## 2. Объекты проверки

- EnvironmentManifest schema validator;
- EnvironmentManifest field provenance;
- WorkflowDefinition validator;
- ExecutionRecord validator;
- ReplayPlan immutability and pre-registration;
- EnvironmentIndependenceAssessor;
- deterministic byte comparator;
- structured comparator profiles;
- numeric comparator profiles with units/uncertainty;
- ReproducibilityReportBuilder;
- cross-links to AL-182/183/184/185;
- privacy and sandbox boundaries.

## 3. Сценарии

### A. Environment manifest — структура и provenance

1. Валидный manifest с полными обязательными полями принимается.
2. Неизвестная версия schema отклоняется как unsupported, не интерпретируется по догадке.
3. Отсутствующий обязательный host/runtime field не превращается в пустую строку или ноль.
4. UNKNOWN сохраняется как UNKNOWN и блокирует профиль, который требует это поле.
5. NOT_APPLICABLE отличается от UNKNOWN.
6. DECLARED не переименовывается в OBSERVED.
7. INFERRED не удовлетворяет обязательное наблюдаемое поле.
8. Для каждого OBSERVED поля есть source/capture tool и evidence ref.
9. Digest capture tool проверяется при наличии локального артефакта.
10. Несогласованный timestamp/offset отклоняется.
11. Некорректный architecture/ABI enum отклоняется.
12. Дублированные package identifiers с конфликтующими digest помечаются как conflict.
13. Lock file без digest исходного файла не считается зафиксированным артефактом.
14. Floating container tag без immutable digest не удовлетворяет container identity.
15. Container digest без platform/architecture не объявляет полную platform identity.
16. Драйвер без версии сохраняется как partial/unknown, не заполняется текущей версией системы.
17. Ресурсные ограничения фиксируются отдельно от физической ёмкости hardware.
18. Allowlist environment variables исключает секретные значения.
19. Redacted variable сохраняет факт пропуска, не раскрывая секрет.
20. Невозможность получить hardware telemetry записывается как unknown с причиной.

### B. Workflow definition

21. Workflow с неизменяемой revision и digest принимается.
22. Workflow без digest definition отклоняется.
23. Порядок шагов сохраняется точно.
24. Каждый step имеет уникальный ID.
25. argv array сохраняет границы аргументов и пробелы.
26. Shell execution требует явного shell identity/version.
27. Недекларированный сетевой ресурс обнаруживается policy validator при доступной информации.
28. Retry/timeout/parallelism/random seed фиксируются явно.
29. Отсутствующий output declaration не превращается в «нет выходов».
30. Side effect на внешний прибор требует отдельной safety policy.
31. Изменение workflow после freeze создаёт новую revision.
32. Неполная dependency resolution обозначается как incomplete.

### C. Execution record и связь с AL-182…185

33. Original и Replay имеют разные run IDs.
34. Replay обязан ссылаться на существующий original run.
35. Original run не может иметь parent replay run.
36. Input artifact digest и byte length сверяются с AL-184.
37. Output artifact digest и byte length сверяются с AL-184.
38. Неполный stdout/stderr не выдаётся за полный лог.
39. Exit code 0 не считается доказательством корректного научного результата.
40. Timeout/OOM/signal/interrupt сохраняется как конкретный termination reason.
41. Отсутствие start/end observation помечается unknown.
42. Monotonic duration не подменяется wall-clock разностью без пояснения.
43. Несовпадающий AL-182 head hash блокирует сквозной report.
44. Несовпадающая experiment identity блокирует объединение записей.
45. AL-183 lifecycle violations блокируют положительное заключение.
46. AL-185 package missing отражается как not packaged, а не as verified.
47. AL-186 report добавляется как новый artifact; существующие события не редактируются.

### D. Replay plan и независимость

48. ReplayPlan фиксирует критерии до запуска.
49. Изменение comparator/tolerance после replay не меняет старый plan.
50. Replay без заранее объявленного comparator не получает REPRODUCED status.
51. Replay на том же host классифицируется как shared host.
52. Разные host с одинаковым container digest не объявляются полностью независимыми.
53. Разные runner с общим cache/registry отмечают shared dependency infrastructure.
54. Неизвестная identity исполнителя остаётся UNKNOWN.
55. Независимый исполнитель не выводится только из различия user-agent string.
56. Общий исходный набор данных явно отражается в independence assessment.
57. Повторный запуск в той же среде может подтвердить repeatability, но не independent reproduction.
58. Любое обязательное UNKNOWN измерение блокирует INDEPENDENTLY_CONFIRMED.
99. EnvironmentIndependenceAssessor сравнивает только пары полей со статусом OBSERVED.
100. DECLARED/INFERRED/REDACTED/MISSING значения остаются unknown для целей сравнения независимости.
101. Одно совпадающее наблюдаемое host identity поле формирует common-cause edge даже при отсутствии дополнительных identity fields.
102. Совпадающая CPU model не трактуется как доказательство одного физического host.
103. Совпадающие OS/runtime значения классифицируются как shared configuration, а не как shared physical host.
104. Совпадающие Composer lockfile SHA-256 формируют shared dependency-definition edge, но не доказывают идентичность установленных package bytes.
105. Пересечение external service IDs формирует common external-service edge; причинное влияние не объявляется доказанным.
106. Совпадающий capture tool ID/version/source digest отмечается как возможная общая причина ошибки измерения.
107. UNKNOWN environment requirement допускается только при явном allow_unknown=true и сохраняется как EXPLICITLY_ALLOWED_UNKNOWN, не как independent.
108. Assessment не вычисляет scalar independence score и не утверждает authenticated physical host independence.
109. EXACT_BYTES сравнивает binary-safe содержимое, включая нулевые байты и различие длины.
110. SHA256 comparator вычисляет digest обеих переданных последовательностей и сохраняет оба результата.
111. CANONICAL_JSON сортирует object keys, сохраняет array order и отклоняет malformed JSON.
112. Изменение comparator profile после sealing обнаруживается по SHA-256 profile.
113. Numeric comparator отклоняет несовпадающие единицы и не выполняет неявное преобразование.
114. Independent standard uncertainty применяется только при наличии обеих standard uncertainty и заранее заданного coverage factor.
115. Correlated uncertainty требует rho в диапазоне [-1,1] и использует объявленную covariance formula.
116. Numeric result возвращает INDETERMINATE, если uncertainty interval пересекает границу tolerance.
117. Два пустых external service arrays без observation marker дают UNKNOWN, а не DISTINCT.
118. Library inventory с null version не считается полностью наблюдаемым и не подтверждает shared library.
119. Capture tool ID/version без source digest остаётся PARTIALLY_KNOWN, а не SHARED.
120. Portable default EnvironmentManifestBuilder не собирает machine ID, hostname, hardware UUID или serial number; поля остаются UNKNOWN.
121. Добавление host identity observations требует отдельного доверенного platform adapter и privacy review; объявленные значения не переименовываются в OBSERVED.
122. CANONICAL_JSON comparator явно раскрывает ограничение PHP parser: duplicate object keys не детектируются отдельно; при требованиях к точному numeric token preservation используется byte comparator.
123. Requirement с неизвестным dimension ID отклоняется даже при allow_unknown=true.
124. Requirement с неизвестным assessment label отклоняется, а не трактуется как несоответствие или UNKNOWN.
125. Полный bundle с двумя корректными ExecutionRecord, manifests, workflow, plan, artifacts и AL-182 export проходит все структурные и cross-reference проверки.
126. Любой artifact bytes mismatch по SHA-256 или byte length исключает integrity success.
127. Каждый required input должен присутствовать в обоих ExecutionRecord с теми же ID, digest и byte length.
128. Required match SHA256 проверяет обе фактические последовательности bytes против preregistered expected digest.
129. Required match EXACT_VALUE сравнивает обе стороны с preregistered expected value.
130. Required match BYTE_LENGTH проверяет обе длины против preregistered expected length.
131. Missing JSON Pointer в любом run record приводит к явному failure, а не к пропуску критерия.
132. ExecutionRecord terminal event должен быть последним referenced event, совпадать с al182_head_hash и содержать соответствующий run_id.
133. Каждый run должен ссылаться на RUN_STARTED и RUN_COMPLETED/RUN_ABORTED для своего run_id.
134. Plan created_at не может быть позже registration event; registration event должен следовать после original completion.
135. Registration event должен предшествовать replay start; поздняя регистрация исключает preregistration claim.
136. Изменённый AL-182 head hash делает detached history invalid.
137. Несовпадающий per-run AL-182 head hash отклоняется даже при корректном общем event chain.
138. AL-182 export с корректным chain не получает claim exporter_authenticated.
139. Acceptance criteria без source-bound evaluator получают NOT_EVALUATED; reproduction_established остаётся false.
140. Неполный bundle возвращает INCOMPLETE и никогда не повышается до REPRODUCED.
141. Workflow mutation при сохранении структурно допустимой схемы обнаруживается пересчётом canonical definition digest.
142. Required input, отсутствующий в replay ExecutionRecord, отклоняется даже если bytes доступны и digest совпадает.
143. Дополнительный input artifact, отсутствующий в preregistered required_inputs, отклоняется как незапланированная переменная эксперимента.
144. Report builder принимает только точную schema_id и поддерживаемую schema_version verifier report.
145. Source report canonical digest включается в report provenance.
146. Report self-digest проверяется после удаления report_sha256.
147. Каждое известное boolean check отображается как PASS или FAIL; null и отсутствующие проверки остаются UNKNOWN.
148. Source issues и warnings сохраняют code, path и details.
149. Artifact verification, event history, environment independence, required matches и acceptance criteria представлены раздельными evidence sections.
150. Incomplete или invalid source status никогда не повышается до REPRODUCED.
151. Complete status без reproduction_established=true трактуется как NOT_ESTABLISHED.
152. Положительный итоговый verdict ограничивается declared scope и не означает scientific validity, execution authenticity или universal reproducibility.
153. Неподдерживаемая schema/version возвращает REPORT_BUILD_FAILED и reproduction_established=false.
154. Неканонизируемый source report возвращает REPORT_BUILD_FAILED.
155. Malformed issues/warnings collections не должны приводить к partial success или выбрасыванию неперехваченного исключения.
156. Positive source status при false/missing critical check не может быть отображён как положительный report verdict.
157. Positive source status без required_match_comparisons=ALL_MATCHED, artifact_verification=VERIFIED или acceptance_criteria.status=ALL_PASSED при непустом наборе критериев не принимается как REPRODUCED.
158. Malformed nested verifier sections (checks, comparisons, acceptance criteria, artifact verification or claims) блокируют positive report verdict без uncaught exception.
159. ReplayPlan schema 1.1.0 требует measurement_binding для каждого acceptance criterion.
160. Measurement binding содержит отдельные original и replay references.
161. Каждый measurement reference закрепляет artifact_id и абсолютный RFC 6901 JSON Pointer.
162. Отсутствующий measurement_binding отклоняется ReplayPlanValidator.
163. Невалидный или относительный JSON Pointer отклоняется до sealing/verification.
164. Measurement artifact должен быть объявлен в outputs соответствующего ExecutionRecord.
165. Извлечённые measurement bytes повторно сверяются с SHA-256 и byte_length записи.
166. Повреждённые или отсутствующие bytes приводят к NOT_EVALUATED, а не к PASS.
167. Некорректный JSON или неразрешимый JSON Pointer приводит к NOT_EVALUATED.
168. Measurement object обязан содержать конечное числовое value и непустую unit.
169. Несовпадающие единицы original/replay/criterion приводят к NOT_EVALUATED; автоматическая конверсия запрещена.
170. Comparator ID, version, SHA-256 и uncertainty_model должны совпадать с preregistered criterion.
171. Comparator profile digest пересчитывается независимо от ссылки в criterion.
172. Для LTE/GTE/EQ/NEQ/IN_SET profile tolerance должен быть нулевым; для ABS_DIFF_LTE/REL_DIFF_LTE он совпадает с threshold.
173. NONE uncertainty model запрещает передавать standard_uncertainty.
174. Независимая модель требует конечные неотрицательные standard_uncertainty для обеих сторон и coverage_factor.
175. Коррелированная модель требует correlation_coefficient в диапазоне [-1, 1].
176. LTE оценивает верхнюю/нижнюю границу replay measurement interval относительно threshold.
177. GTE оценивает нижнюю/верхнюю границу replay measurement interval относительно threshold.
178. ABS_DIFF_LTE вычисляет разностную неопределённость с учётом заявленной корреляции.
179. REL_DIFF_LTE возвращает INDETERMINATE, если интервал исходного знаменателя пересекает ноль.
180. EQ и NEQ доступны только при uncertainty_model=NONE и конечном числовом threshold.
181. IN_SET требует непустой список конечных числовых значений и uncertainty_model=NONE.
182. Любой критерий с пересечением интервала неопределённости и границы остаётся INDETERMINATE.
183. Агрегирование не маскирует INDETERMINATE отдельными FAIL: итог остаётся INDETERMINATE.
184. HAS_FAILURES означает, что все критерии определённо вычислены, но минимум один критерий не прошёл.
185. Positive reproduction verdict требует ALL_PASSED, корректные per-criterion PASS results и обе acceptance checks=true в verifier report.
186. ReproducibilityEvidenceVerifier передаёт sealed environment_requirements в EnvironmentIndependenceAssessor.
187. Любое NOT_MATCHED environment requirement блокирует positive reproduction verdict, но сохраняет различие между complete evidence и failed requirement.
188. UNKNOWN допускается только при explicit allow_unknown=true и никогда не переводится в claim physical_host_independence_proven.
189. Report builder принудительно оставляет false для physical-host authentication, exporter authentication, execution authenticity, scientific validity и universal reproducibility.
190. Environment requirement failure отображается отдельным ENVIRONMENT_REQUIREMENTS_NOT_MET verdict.
191. ReplayPlanValidator отклоняет acceptance comparator profile, если его algorithm, unit, uncertainty_model или operator-specific tolerance не согласованы с sealed criterion.
192. Original и replay measurement bindings не могут ссылаться на один artifact instance; каждая сторона должна иметь собственный output artifact ID в своём ExecutionRecord.
193. ReportBuilder отклоняет положительный verifier result, если per-criterion provenance отсутствует, malformed или original/replay artifact IDs совпадают.
194. AcceptanceCriteriaEvaluator пересчитывает ReplayPlan SHA-256 перед вычислением; изменение threshold после sealing без новой revision даёт NOT_EVALUATED.



















### E. Сравнение выходов

59. Идентичные deterministic outputs проходят exact comparator.
60. Изменённый байт приводит к exact mismatch.
61. Изменение JSON key order обрабатывается только объявленным canonicalization profile.
62. Canonicalization не удаляет неизвестные/лишние поля молча.
63. Missing output приводит к divergence/incomplete, а не к пропуску сравнения.
64. Extra output сохраняется и обрабатывается профилем.
65. Численное сравнение отклоняет несовместимые units.
66. Допуск после просмотра результатов не может быть принят для этого replay.
67. Допуск без source/rationale не даёт положительного статуса.
68. Неопределённость неизвестна — статус within-tolerance не присваивается.
69. Корреляция неопределённостей учитывается, если применяемая формула этого требует.
70. NaN/Inf/missing values имеют явную политику.
71. Stochastic workflow не признаётся по одному удачному повтору.
72. Seed и RNG version сохраняются, но не гарантируют cross-platform identity.
73. Один провал обязательной метрики исключает REPRODUCED status.
74. Агрегированный score не скрывает критический провал отдельного критерия.

### F. Безопасность, приватность и отрицательные результаты

75. Проверка пакета не исполняет workflow.
76. Недоверенный workflow не исполняется автоматически при импорте.
77. Replay без sandbox policy блокируется.
78. Недекларированный network access запрещается policy.
79. Привилегированный контейнер требует explicit exception и review.
80. Secret-like environment variables не сохраняются открыто.
81. Redaction map не попадает в публичный пакет без отдельного допуска.
82. Replay failure сохраняется как evidence.
83. Partial replay не превращается в successful replay.
84. Перезапись original output запрещена.
85. Изменение исходного event history обнаруживается integrity check.
86. Ограничение CPU/RAM/disk/time применяется до запуска.

### G. Сквозная и независимая валидация

87. AL-186 report содержит ссылки на original/replay run и environment manifests.
88. Повторная проверка отчёта возможна без исходной SQLite DB, если все нужные артефакты включены.
89. Внешний reviewer может проверить digest входов/выходов.
90. Независимый comparator implementation даёт тот же verdict на опубликованном fixture corpus.
91. Минимум один deterministic fixture повторяется на отдельной машине.
92. Минимум один numeric fixture сравнивается по заранее заданному uncertainty profile.
93. Минимум один stochastic fixture проверяется серией запусков и заранее зарегистрированным статистическим критерием.
94. Для каждого неизвестного поля report показывает, как оно ограничивает заключение.
95. Package validator проверяет все AL-186 artifacts, включённые в AL-185.
96. Privacy review документирует исключённые данные и остаточный риск.
97. В отчёте явно указано, что reproducibility не доказывает scientific validity.
98. Все статусы и отрицательные результаты сохраняются append-only.

## 4. Критерии приёмки

EXP-118 не закрывается только unit harness. Требуется:

- все применимые сценарии выполнены локально и результат каждого зафиксирован;
- deterministic replay проведён на отдельном host;
- comparator profile зафиксирован до replay;
- numeric profile имеет документированные единицы и модель неопределённости;
- stochastic profile имеет несколько независимых попыток и заранее заданный критерий;
- provenance и artifact integrity проверены независимо;
- privacy/sandbox review завершён;
- все отклонения, неизвестные поля и ограничения опубликованы;
- CI/GitHub Actions не используются без явного разрешения владельца.

## 5. Текущее состояние

Все 374 сценария — NOT_STARTED. Начальные PHP-компоненты и девять focused harness (302 assertions) опубликованы, но не запускались. Результаты локального запуска, независимые исполнения и внешние attestations не заявляются. AL-186 остаётся L1 до фактической реализации и проверки.


## H. AL-186.11 — происхождение измерений и метрологическая прослеживаемость

Новые сценарии T18611-01–T18611-40 дополняют исходный набор и не заменяют его. Их подробные определения приведены в [AL-186.11](../human-thought-algorithms/186_11_MEASUREMENT_PROVENANCE_VALIDATION.md).

195. Полная запись MeasurementProvenanceRecord с восемью стадиями и доступными артефактами.
196. Отсутствующий measurement_id.
197. Неизвестная версия схемы provenance.
198. NaN, INF и нечисловое измерение отклоняются.
199. Отсутствующая единица измерения.
200. Отсутствует experiment_id.
201. Отсутствует run_id.
202. sample_id не совпадает с запечатанным контекстом.
203. Отсутствует instrument_id.
204. Не указан instrument_type.
205. CalibrationRecord ссылается на другой instrument_id.
206. Интервал калибровки инвертирован.
207. Измерение выполнено до valid_from.
208. Измерение выполнено после valid_until.
209. Калибровка имеет статус SUSPENDED.
210. Калибровка имеет статус REVOKED.
211. Статус калибровки UNKNOWN не повышается до VALID.
212. Область калибровки не включает measurand.
213. Область калибровки не включает измеренный диапазон.
214. Единица калибровки несовместима с единицей результата.
215. Байты сертификата калибровки недоступны.
216. SHA-256 сертификата не совпадает.
217. Byte length сертификата не совпадает.
218. В методике отсутствует revision.
219. Методика не действует на момент измерения.
220. Digest документа методики не совпадает.
221. Интервал AcquisitionRecord некорректен.
222. measured_at находится вне acquisition interval.
223. Список исходных данных отсутствует или пуст.
224. Digest raw-data artifact не совпадает.
225. Бюджет неопределённости не содержит составляющих.
226. Standard uncertainty отрицательна или нечислова.
227. Единица компоненты не совпадает с единицей бюджета.
228. Correlation ссылается на неизвестную компоненту.
229. Correlation coefficient выходит за [-1, 1].
230. Environmental timestamp отсутствует или некорректен.
231. Digest алгоритма обработки не совпадает с заявленным.
232. Processing input artifact отсутствует.
233. Provenance chain содержит пропуск, цикл или нарушенный predecessor.
234. Корректные digest при неизвестной аутентичности issuer/instrument не дают authenticated/traceable статуса.

### Дополнительные критерии AL-186.11

- Ни один digest не считается доказательством подлинности документа.
- Проверка срока калибровки производится относительно measured_at, а не текущего времени.
- Неизвестная корреляция не трактуется как нулевая.
- Отсутствие raw data не компенсируется итоговым числом.
- Проверка структуры бюджета неопределённости не считается независимым пересчётом.
- Неизвестная идентичность прибора, issuer или оператора сохраняется как ограничение.
- Валидатор не изменяет исходные записи и артефакты.
- Любая неопределённость provenance не может быть преобразована в PASS критерия AL-186.10, если критерий требует метрологической прослеживаемости.

**Состояние новых сценариев:** NOT_STARTED. Код опубликован как первоначальный срез; выполнение локальных тестов и независимая метрологическая валидация не заявляются. GitHub Actions/CI не запускать.


## I. AL-186.12 — граф метрологической прослеживаемости калибровок

Сценарии T18612-01–T18612-30 дополняют EXP-118. Полная спецификация: [AL-186.12](../human-thought-algorithms/186_12_CALIBRATION_TRACEABILITY_GRAPH_VERIFICATION.md). PHP-компонент: `AGI_php/src/CalibrationTraceabilityVerifier.php`.

235. Полная цепочка: рабочий прибор → эталон сравнения → узел реализации.
236. Отсутствует traceability_id.
237. Неподдерживаемая версия схемы.
238. Повторяется node_id.
239. Неподдерживаемый node_type.
240. Отсутствует entity_id.
241. Инвертирован интервал действительности узла.
242. Целевой прибор не совпадает с запечатанным контекстом.
243. Целевой прибор недействителен на момент измерения.
244. Не совпадает measurand в scope узла.
245. Не совпадает unit в scope узла.
246. Отрицательная или не конечная неопределённость узла.
247. Отсутствует источник неопределённости.
248. Повторяется edge_id.
249. Ребро ссылается на отсутствующий узел.
250. Самоссылочное ребро.
251. Неподдерживаемый тип отношения.
252. У ребра отсутствует calibration record.
253. calibrated_entity_id не совпадает с исходным узлом.
254. reference_entity_id не совпадает с целевым узлом.
255. Отсутствует calibrated_at.
256. Интервал калибровки не включает calibrated_at.
257. Статус калибровки SUSPENDED/REVOKED/UNKNOWN.
258. Не совпадает measurand или unit калибровочного звена.
259. Отрицательная или не конечная неопределённость калибровки.
260. Байты сертификата недоступны.
261. SHA-256 сертификата не совпадает.
262. Root basis отсутствует или имеет неверный node_type.
263. Граф содержит цикл либо root недостижим.
264. Структурно согласованный граф при неизвестной подлинности issuer не получает authenticated/independently traceable статус.

### Дополнительные критерии AL-186.12

- Калибровочная действительность проверяется на calibrated_at каждого звена, а не механически на момент downstream measurement.
- Действительность рабочего прибора проверяется на measured_at; эталоны — на соответствующее время калибровочного события.
- Root realization является явно объявленным якорем, а не самоподтверждающимся источником доверия.
- Неопределённости звеньев не суммируются без модели распространения и корреляций.
- Совпадение digest не подтверждает издателя сертификата.
- Графовая связность не доказывает, что калибровка физически выполнялась.
- Множественные опорные входы одного калибровочного уравнения, ковариации, поправочные кривые и внешняя аутентификация остаются за пределами первого среза.

**Состояние T18612-01–T18612-30:** NOT_STARTED. Тесты, GitHub Actions и CI не запускались. AL-186.12 остаётся L1.


## J. AL-186.13 — распространение неопределённости измерений

Сценарии T18613-01–T18613-30 дополняют EXP-118. Полная спецификация: [AL-186.13](../human-thought-algorithms/186_13_CALIBRATION_UNCERTAINTY_PROPAGATION_ENGINE.md). PHP-компонент: `AGI_php/src/CalibrationUncertaintyPropagationEngine.php`.

265. Один вход: проверить вычисление c²u².
266. Два независимых входа с диагональной ковариационной матрицей.
267. Два коррелированных входа с положительной ковариацией.
268. Два коррелированных входа с отрицательной ковариацией.
269. Полностью вырожденная положительно полуопределённая матрица.
270. Положительно определённая ковариационная матрица.
271. Несимметричная ковариационная матрица.
272. Отрицательная дисперсия на диагонали.
273. Симметричная, но не положительно полуопределённая матрица.
274. Число строк матрицы не совпадает с количеством входов.
275. Число столбцов матрицы не совпадает с количеством входов.
276. NaN в ковариационной матрице.
277. INF в ковариационной матрице.
278. Отсутствующая ковариация не заполняется нулём.
279. Повторный quantity_id.
280. Нечисловое или не конечное входное значение.
281. Нечисловой или не конечный коэффициент чувствительности.
282. Отсутствует единица входной величины.
283. Отсутствует единица выходной величины.
284. Пустой список входных величин.
285. Отрицательный numeric_tolerance.
286. Не конечный numeric_tolerance.
287. Нулевой coverage_factor.
288. Отрицательный или не конечный coverage_factor.
289. Расширенная неопределённость равна k × u_c.
290. Малый отрицательный численный остаток приводит к явному предупреждению.
291. Существенно отрицательная итоговая дисперсия отклоняется.
292. Большой динамический диапазон проверяет компенсированное суммирование.
293. Одинаковые упорядоченные входы дают детерминированный отчёт.
294. Успешный расчёт не заявляет конверсию единиц, проверенность чувствительностей, аутентичность ковариации, вероятность покрытия или пригодность для цели.

### Дополнительные критерии AL-186.13

- Расчёт выполняется по u_c²(y) = J U Jᵀ с сохранением полной матрицы вкладов.
- Корреляции не игнорируются и не предполагаются нулевыми.
- Отсутствующие ковариации не подменяются нулями.
- Коэффициенты чувствительности поступают из отдельно документированной модели; компонент не дифференцирует произвольные выражения.
- Проверяется симметрия и положительная полуопределённость матрицы.
- Сингулярная PSD-матрица допускается при согласованных нулевых pivot/residual.
- Расширенная неопределённость рассчитывается только при явном coverage_factor.
- Коэффициент k не превращается автоматически в вероятность покрытия.
- Единицы сохраняются, но размерностная алгебра и конверсия не выполняются.
- Неопределённость не является свидетельством научной достоверности результата.

**Состояние T18613-01–T18613-30:** NOT_STARTED. Тесты, GitHub Actions и CI не запускались. AL-186.13 остаётся L1.


## K. AL-186.14 — анализ чувствительности математической модели измерения

Сценарии T18614-01–T18614-40 дополняют EXP-118. Полная спецификация: [AL-186.14](../human-thought-algorithms/186_14_MEASUREMENT_MODEL_SENSITIVITY_ANALYZER.md). PHP-компонент: `AGI_php/src/MeasurementModelSensitivityAnalyzer.php`.

295. Константное выражение имеет нулевую производную.
296. Производная x по x равна единице.
297. Производная x по y равна нулю.
298. Правило суммы для x+y.
299. Правило разности для x-y.
300. Правило произведения для x*y.
301. Правило частного для x/y при ненулевом знаменателе.
302. Цепное правило экспоненты.
303. Цепное правило натурального логарифма в области определения.
304. Цепное правило синуса.
305. Цепное правило косинуса.
306. Цепное правило квадратного корня при положительном аргументе.
307. Возведение в постоянную целую степень.
308. Возведение в постоянную дробную степень при положительном основании.
309. Непостоянный показатель степени отклоняется.
310. Неизвестный оператор отклоняется.
311. Неверная арность оператора отклоняется.
312. Неизвестная переменная AST отклоняется.
313. Повторное объявление переменной отклоняется.
314. Отсутствующая переменная точки вычисления отклоняется.
315. Дополнительная необъявленная переменная точки вычисления отклоняется.
316. NaN или INF в точке вычисления отклоняется.
317. NaN или INF в константе AST отклоняется.
318. Превышение глубины AST отклоняется.
319. Деление на ноль даёт INDETERMINATE.
320. Логарифм неположительного числа даёт INDETERMINATE.
321. Квадратный корень отрицательного числа даёт INDETERMINATE.
322. Не конечный промежуточный результат даёт INDETERMINATE.
323. Центральная разность совпадает с производной линейной функции в пределах допуска.
324. Центральная разность совпадает с производной квадратичной функции в пределах допуска.
325. Центральная разность совпадает с производной гладкой нелинейной функции в пределах допуска.
326. Намеренно повреждённый символический результат приводит к MISMATCH.
327. Пересечение границы области определения при возмущении даёт INDETERMINATE.
328. Нулевой шаг конечной разности недопустим.
329. Отрицательный шаг конечной разности недопустим.
330. Отрицательный абсолютный допуск недопустим.
331. Не конечный относительный допуск недопустим.
332. AST производной сохраняется в отчёте.
333. Порядок переменных сохраняется для отображения на ковариационную матрицу.
334. VERIFIED не заявляет формальное доказательство, независимую реализацию, размерностный анализ или глобальную валидность.

### Дополнительные критерии AL-186.14

- Математическая модель представляется ограниченным AST, а не исполняемым исходным кодом.
- Вычисление производных использует явно перечисленные правила дифференцирования.
- Каждая производная проверяется центральной конечной разностью в той же точке.
- Абсолютный и относительный допуски задаются явно.
- Несовпадение остаётся MISMATCH, а невозможность численной проверки — INDETERMINATE.
- Локальная проверка не доказывает глобальную правильность модели.
- Переменные и их порядок должны совпадать с порядком входов AL-186.13.
- Размерностная согласованность не заявляется без отдельного dimensional-analysis компонента.
- Произвольный PHP-код из AST никогда не исполняется.

**Состояние T18614-01–T18614-40:** NOT_STARTED. Тесты, GitHub Actions и CI не запускались. AL-186.14 остаётся L1.


## L. AL-186.15 — проверка размерностной согласованности

Сценарии T18615-01–T18615-40 дополняют EXP-118. Полная спецификация: [AL-186.15](../human-thought-algorithms/186_15_DIMENSIONAL_ANALYSIS_ENGINE.md). PHP-компонент: `AGI_php/src/DimensionalAnalysisEngine.php`.

335. Переменная длины выводит размерность L.
336. Переменная скорости выводит L T^-1.
337. Переменная ускорения выводит L T^-2.
338. Безразмерная переменная выводит нулевой вектор.
339. Пропущенные базовые показатели принимаются равными нулю.
340. Неизвестный ключ базовой размерности отклоняется.
341. Не конечный показатель размерности отклоняется.
342. Отсутствующая метка единицы отклоняется.
343. Повторное имя переменной отклоняется.
344. Неизвестная переменная AST отклоняется.
345. Константа по умолчанию безразмерна.
346. Константа с явно заданной размерностью поддерживается.
347. Отрицание сохраняет размерность.
348. Сложение двух длин допускается.
349. Сложение длины и времени отклоняется.
350. Вычитание одинаковых размерностей допускается.
351. Вычитание несовместимых размерностей отклоняется.
352. Произведение скорости и времени даёт длину.
353. Деление длины на время даёт скорость.
354. Постоянная квадратная степень удваивает показатели.
355. Квадратный корень делит показатели пополам.
356. Экспонента безразмерного аргумента допускается.
357. Экспонента аргумента длины отклоняется.
358. Логарифм безразмерного аргумента допускается.
359. Синус размерного аргумента отклоняется.
360. Косинус размерного аргумента отклоняется.
361. Неподдерживаемый оператор AST отклоняется.
362. Неверная арность AST отклоняется.
363. Превышение глубины AST отклоняется.
364. Заявленная размерность результата проверяется.
365. Размерность чувствительности равна output/input.
366. Порядок переменных чувствительности сохраняется.
367. Размерности ковариационной матрицы проверяются.
368. Несовпадение числа строк ковариационной матрицы отклоняется.
369. Размерность внедиагональной ковариации равна input_i × input_j.
370. Размерность дисперсии равна квадрату входной размерности.
371. Размерность вклада неопределённости равна квадрату выходной размерности.
372. Некорректная переменная бюджета неопределённости отклоняется.
373. Метка единицы не преобразуется и не аутентифицируется.
374. DIMENSIONALLY_CONSISTENT не заявляет физическую корректность модели.

### Дополнительные критерии AL-186.15

- Используются семь базовых размерностей SI в фиксированном порядке.
- Размерность выводится структурно из AST, а не угадывается по имени переменной или метке единицы.
- Сложение и вычитание требуют совпадения размерностей операндов.
- Для exp/ln/sin/cos аргумент обязан быть безразмерным.
- Показатель степени обязан быть конечной безразмерной константой.
- Размерность чувствительности выводится как размерность результата, делённая на размерность входа.
- Размерности ковариации и бюджета неопределённости проверяются отдельно от численной PSD-проверки AL-186.13.
- Конверсия единиц не выполняется и не подразумевается.
- Проверка размерностей не является доказательством физической истинности модели.

**Состояние T18615-01–T18615-40:** NOT_STARTED. Тесты, GitHub Actions и CI не запускались. AL-186.15 остаётся L1.
