# AL-AR04-346 — Diagnostic-to-Inquiry Handoff Fidelity & Evidence-Requirement Continuity Audit

**ID:** AL-AR04-346  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-345  
**Research:** 45  
**Validation:** EXP-258  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

AL-346 проверяет, сохраняется ли смысл, доказательная структура и область применимости диагностической проблемы при её передаче из AL-345 в научный inquiry/experiment-design контур IThink.

Ключевой вопрос:

**Может ли следующий когнитивный механизм исследовать ровно ту проблему, которую обнаружил предыдущий, не потеряв конкурирующие объяснения, различающие предсказания, неопределённость, ограничения измерений и границы допустимых выводов?**

AL-346 — специализированный read-only audit. Он не планирует и не проводит эксперимент, не выбирает гипотезу, не обновляет убеждения и не подтверждает истинность причины.

## 2. Почему необходим отдельный audit

Успешная диагностика ещё не гарантирует корректное исследование. При передаче между подсистемами возможны:
- objective drift: «найти общую причину» превращается в «оценить точность модели»;
- candidate-set collapse: несколько альтернатив сводятся к одной предпочтительной гипотезе;
- closed-world assumption: отсутствие кандидата трактуется как его невозможность;
- prediction loss: исчезают условия, диапазоны и неопределённость различающих предсказаний;
- identifiability overclaim: структурная идентифицируемость выдаётся за практическую;
- nuisance-variable loss: пропадают confounders, latent variables, priors и общие предпосылки;
- measurement-model loss: теряются точность, шум, калибровка и ограничения прибора;
- intervention inflation: пассивное наблюдение переименовывается в причинное вмешательство;
- objective substitution: information gain принимается за причинную идентификацию;
- scope widening: локальный результат превращается в универсальное утверждение;
- authority loss: планируемое действие принимается за разрешённое или выполненное;
- model-set certainty: предполагается, что одна из перечисленных моделей обязательно верна.

AL-346 обнаруживает эти разрывы до того, как downstream механизм начнёт исследование.

## 3. Архитектурная граница и владельцы

AL-346 владеет только **diagnostic-to-inquiry handoff fidelity audit**: проверкой того, что downstream consumer получил правильный вопрос, версии моделей, весь набор гипотез, предсказания, неопределённость, предпосылки, измерительные ограничения, область различимости и полномочия.

| Владелец | Каноническая ответственность | Контракт AL-346 |
|---|---|---|
| AL-345 | cross-model degradation attribution | источник диагностического пакета и cause hypotheses |
| AL-096 | active experiment selection, information gain, safety gate, preregistration and experiment lifecycle | consumer; AL-346 не выбирает и не запускает эксперимент |
| AL-123 | robust selection of discriminating observations under model uncertainty/misspecification | consumer; AL-346 проверяет сохранение robustness domain |
| AL-228 | active causal experimental design and measurement selection | consumer; AL-346 не генерирует дизайн |
| AL-272-39 | scientific inquiry lifecycle and governed hypothesis testing | canonical inquiry owner |
| AL-041 | research-result interpretation, model adequacy, identifiability, robustness and calibrated conclusions | downstream interpretation owner |
| AL-332 | generic typed handoff interoperability | AL-346 использует его transport/contract refs |
| AL-333 | semantic assertion/evidence typing and cross-subsystem claim conformance | AL-346 передаёт semantic mapping checks |
| AL-334 | generic state-transition contract and invariant dependency audit | AL-346 использует generic transition declarations |
| AL-335 | cross-domain version/context compatibility and consumer eligibility | AL-346 использует compatibility verdict |
| AL-330 | governed model/knowledge revision lifecycle | принимает revision evidence, если оно необходимо |

AL-346 не:
- создаёт новый inquiry lifecycle;
- повторяет AL-096, AL-123 или AL-228;
- вычисляет expected information gain или EVSI;
- проводит causal discovery, model discrimination или parameter estimation;
- переоценивает structural/practical identifiability;
- adjudicates scientific truth;
- меняет priors, beliefs, confidence или canonical hypotheses;
- создаёт транспортный протокол вместо AL-332;
- дублирует общую семантическую проверку AL-333;
- дублирует общие state-transition/context audits AL-334/335;
- выдаёт safety approval или execution authority;
- запускает experiment, simulation или external-world action;
- открывает или коммитит model revision.

## 4. Исследовательские основания и пределы переноса

Research 45 объединяет работы о practical identifiability, model-robust experimental design и Bayesian model discrimination.

Из них следуют инженерные ограничения:
1. Structural identifiability и practical identifiability — разные свойства.
2. Практическая различимость зависит от доступных данных, измерительного шума, sampling и точности.
3. Эксперимент, оптимальный для одной модели, может быть неэффективен, если структура модели неверна.
4. Робастность имеет смысл только относительно явно заданного набора моделей, параметров и предпосылок.
5. Model discrimination, parameter estimation, prediction and causal identification требуют разных целей и критериев.
6. Candidate model pool не доказывает, что истинная модель находится внутри него.
7. Информационный выигрыш не является доказательством истинности или причинной идентификации.

Научные публикации обосновывают методологические ограничения, но не доказывают, что AL-346 автоматически устраняет semantic loss или гарантирует корректное исследование.

## 5. Терминология

- **Diagnostic handoff:** immutable typed evidence package, сформированный AL-345.
- **Inquiry objective:** явно объявленная цель downstream исследования.
- **Objective continuity:** сохранение смысла диагностического вопроса в inquiry request.
- **Hypothesis portfolio:** полный объявленный набор альтернатив с canonical IDs, versions and relations.
- **Open-world status:** указание, допускаются ли не представленные в наборе причины/модели.
- **Discriminating prediction:** условное предсказание, различающее две или более гипотезы.
- **Distinguishability domain:** область параметров, контекстов и наблюдений, в которой предсказания различимы.
- **Structural identifiability:** уникальность параметров/структуры в идеализированных условиях, заданных моделью.
- **Practical identifiability:** возможность оценить параметры при фактических ограничениях данных и измерений.
- **Nuisance variable:** переменная, влияющая на наблюдения, но не являющаяся основной целью оценки.
- **Model discrepancy:** систематическое отличие модели от процесса, не объяснённое только случайным шумом.
- **Objective drift:** неявная замена исходной цели исследования другой целью.
- **Semantic loss:** утрата значимого различия при преобразовании source field в consumer field.
- **Handoff fidelity:** полнота сохранения смысла, evidence, scope, uncertainty, constraints and authority.

## 6. Формальная модель

Пусть (D) — immutable diagnostic package AL-345, (I) — consumer inquiry contract, (M) — declared hypothesis/model portfolio, (C) — context and constraints, а (T) — versioned mapping rules.

Audit строит relation:

[
F(D,I,T)=langle O,H,P,U,N,Q,A,Rangle
]

где:
- (O) — objective continuity;
- (H) — hypothesis identity/portfolio continuity;
- (P) — prediction and distinguishability continuity;
- (U) — uncertainty/identifiability continuity;
- (N) — nuisance/assumption continuity;
- (Q) — measurement and scope continuity;
- (A) — authority/safety/feasibility continuity;
- (R) — provenance and owner routing.

Каждое поле имеет одно из состояний:
`EXACT`, `REFINED_WITH_EVIDENCE`, `LOSSY`, `INCOMPATIBLE`, `UNKNOWN`, `NOT_APPLICABLE`.

Итог не является одним числом. Любая критическая потеря остаётся отдельным блокирующим finding. Положительный итог означает только, что handoff достаточно полон для указанного consumer contract и scope.

## 7. Objectives: обязательное разделение

| Objective | Вопрос | Нельзя подменять |
|---|---|---|
| CAUSE_DISCRIMINATION | Какие альтернативные причины различаются наблюдениями? | parameter estimation |
| PARAMETER_IDENTIFICATION | Какие параметры можно определить и с какой точностью? | model truth |
| MECHANISM_TEST | Поддерживается ли заявленный механизм при данных условиях? | correlation |
| PREDICTION_EVALUATION | Насколько точно прогнозируется outcome в declared domain? | causal identification |
| MODEL_ADEQUACY | Достаточна ли модель для declared purpose? | minimum training error |
| DECISION_SUPPORT | Как данные меняют допустимое решение/utility? | information gain alone |

Один inquiry может иметь несколько objectives, но каждый objective и критерий должны быть отдельными и versioned. AL-346 проверяет mapping, а не выбирает приоритет.

## 8. Полнота hypothesis portfolio

Для каждого candidate hypothesis сохраняются:
- canonical hypothesis ID and version;
- source owner and provenance;
- causal/diagnostic type;
- conditions and context;
- relation to other hypotheses: exclusive, overlapping, nested, conditional, dependent, jointly possible;
- expected observations and predicted ranges;
- uncertainty and known limitations;
- counterevidence and unresolved gaps;
- status of open-world coverage.

Набор не становится exhaustive только потому, что все текущие записи переданы downstream. Если universe кандидатов не ограничен, система обязана сохранить `OPEN_WORLD` или `COVERAGE_UNKNOWN`.

## 9. Различимость и идентифицируемость

Для каждой пары гипотез (h_i,h_j) проверяется, существует ли область (X), в которой их прогнозы расходятся:

[
Delta_{ij}(x,	heta_i,	heta_j)=
dig(P_i(Ymid x,	heta_i),P_j(Ymid x,	heta_j)ig)
]

Метрика (d), outcome space, noise model and parameter domain должны быть заданы владельцем/consumer. AL-346 не вводит универсальный threshold.

Различимость должна быть scoped:
- по допустимым значениям параметров;
- по nuisance variables;
- по measurement noise and resolution;
- по времени и operating regime;
- по population and applicability domain;
- по declared observation protocol.

Если модели различимы только при нереализуемых условиях, практическая различимость не подтверждена. Если две причины дают одинаковые наблюдения в доступном пространстве, фиксируется observational equivalence.

Structural identifiability не заменяет practical identifiability. Ни один статус не переносится без owner report, версии и области действия.

## 10. Алгоритмы AL346.01–AL346.36

### AL346.01 — Приём diagnostic handoff

Получить immutable AL-345 report ref, source owner, model portfolio, cause hypotheses, context, time window and cutoff; не принимать пересказ без canonical refs.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.02 — Разрешение canonical owners

Проверить владельцев diagnostic records, hypotheses, models, observations and dependency snapshots; неизвестный owner означает OWNER_UNRESOLVED.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.03 — Фиксация source snapshot

Зафиксировать exact versions, hashes, validity intervals, provenance refs and source status до проверки.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.04 — Проверка inquiry objective

Установить, что downstream question хочет различить causes, identify parameters, test a mechanism, estimate prediction quality или assess model adequacy.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.05 — Проверка objective continuity

Сопоставить objective AL-345 diagnostic question с consumer objective; несовпадение требует explicit inquiry revision, не silent remapping.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.06 — Проверка полноты hypothesis portfolio

Проверить все candidate causes, composite hypotheses, UNKNOWN/OTHER and open-world status; отсутствие гипотезы не означает её опровержение.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.07 — Проверка identity/version continuity

Сопоставить immutable hypothesis/model IDs and versions; похожее имя не считается той же гипотезой.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.08 — Проверка hypothesis relation semantics

Сохранить exclusive, overlapping, nested, conditional, dependent and jointly possible relations; не превращать их в mutually exclusive alternatives без основания.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.09 — Проверка pairwise predictions

Для каждой релевантной пары проверить predicted outcomes, expected ranges, conditions, uncertainty and evidence source.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.10 — Проверка outcome-space compatibility

Проверить единицы, координаты, time basis, population, target definition, event granularity and measurement semantics.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.11 — Проверка различимости на declared domain

Проверить, для какой области параметров, контекстов, условий и наблюдений pairwise predictions расходятся.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.12 — Проверка observational equivalence

Отметить случаи, когда различные hypotheses дают одинаковые наблюдения в доступной области; не обещать различение.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.13 — Проверка structural identifiability status

Сохранить owner-issued structural identifiability report and its scope; не вычислять повторно специализированный анализ.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.14 — Проверка practical identifiability status

Сохранить practical identifiability, data quality, precision and sampling constraints separately from structural status.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.15 — Проверка parameter-domain continuity

Проверить declared parameter ranges, constraints, correlations, priors and admissible values; отсутствующие границы остаются unknown.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.16 — Проверка uncertainty continuity

Сопоставить uncertainty, intervals, distributions, confidence/credibility semantics and dependencies; нельзя схлопывать разные типы uncertainty.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.17 — Инвентаризация nuisance variables

Сохранить nuisance parameters, latent variables, environmental factors, confounders and known common causes.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.18 — Проверка confounding and selection assumptions

Проверить confounder sets, selection mechanisms, missingness and conditioning assumptions, включая отсутствие сведений.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.19 — Проверка measurement model continuity

Сохранить sensors, calibration, resolution, units, noise, bias, temporal response and measurement-error model refs.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.20 — Проверка temporal and spatial scope

Сопоставить event windows, observation windows, latency, spatial frame, operating regime and scope of applicability.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.21 — Проверка intervention semantics

Различать passive observation, additional measurement, controlled intervention, natural experiment and simulation; не повышать тип действия при handoff.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.22 — Проверка feasibility constraints continuity

Сохранить access, resource, sample, instrument, time, safety, reversibility and authority constraints как отдельные поля.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.23 — Проверка safety and authority references

Проверить exact policy and approval refs; AL-346 не выдаёт разрешение и не подменяет safety owner.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.24 — Проверка preregistration requirements

Сохранить required protocol freeze, analysis plan, endpoints, exclusion rules and deviations policy refs; не регистрировать эксперимент.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.25 — Проверка model-set openness

Проверить наличие explicit open-world/closed-set declaration, discovery path for missing hypotheses and model inadequacy route.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.26 — Проверка misspecification alternatives

Сохранить possibility all current models are inadequate, plus model discrepancy and out-of-set alternatives.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.27 — Проверка objective-specific evidence criterion

Убедиться, что expected information, causal identification, parameter estimation, predictive accuracy and decision utility не подменяют друг друга.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.28 — Проверка robustness domain

Сохранить диапазон моделей, параметров, priors, noise assumptions and scenarios, к которому относится robustness claim.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.29 — Проверка sensitivity of discrimination

Проверить, меняется ли различимость при reasonable perturbations of priors, parameters, measurement precision, nuisance variables and context.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.30 — Классификация handoff gaps

Выдать GAP, LOSSY_MAPPING, INCOMPATIBLE, UNKNOWN, OUT_OF_SCOPE, OBJECTIVE_DRIFT, OPEN_WORLD_UNSPECIFIED or COMPLETE_WITH_LIMITS.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.31 — Построение traceability matrix

Связать каждое source claim, hypothesis, prediction, evidence item, assumption and constraint с downstream inquiry field.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.32 — Проверка generic handoff contracts

Передать semantic mapping to AL-332/333 and transition/compatibility declarations to AL-334/335; не дублировать их проверки.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.33 — Маршрутизация inquiry contract

Передать diagnostic problem to AL-272-39; experiment selection to AL-096/123; causal measurement design to AL-228; scientific interpretation to AL-041.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.34 — Проверка revision boundary

Если изменяется canonical hypothesis/model, передать change evidence AL-330; не менять hypothesis lifecycle самостоятельно.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.35 — Формирование fidelity audit report

Сформировать objective continuity, hypothesis/prediction completeness, identifiability limits, uncertainty, missing fields, semantic losses and owner handoffs.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.

### AL346.36 — Детерминированное завершение

Зафиксировать source snapshots, mapping rules, consumer contract versions, gaps and hashes; identical inputs/rules produce identical audit.

**Выход:** read-only audit finding с source ref, consumer ref, mapping rule, provenance, uncertainty, scope and reason code.


## 11. Инварианты INV346-01–INV346-44

- **INV346-01:** AL-346 принимает только canonical diagnostic handoff refs; narrative-only handoffs не считаются достаточными.
- **INV346-02:** Все owner refs и version IDs разрешаются до semantic comparison.
- **INV346-03:** Исходный AL-345 report остаётся immutable.
- **INV346-04:** AL-346 read-only и не изменяет canonical hypothesis/model/evidence records.
- **INV346-05:** Inquiry objective должен быть явным и versioned.
- **INV346-06:** Смена objective требует explicit revision у inquiry owner.
- **INV346-07:** Model discrimination, parameter identification, prediction evaluation and causal identification — разные objectives.
- **INV346-08:** Полный candidate set не считается истинным или исчерпывающим без declared coverage boundary.
- **INV346-09:** Unknown/other cause candidates сохраняются при open-world uncertainty.
- **INV346-10:** Отсутствие гипотезы в переданном наборе не является evidence против неё.
- **INV346-11:** Идентичность гипотезы определяется canonical ID/version, не строковым именем.
- **INV346-12:** Overlapping hypotheses не превращаются в exclusive classes без доказательства.
- **INV346-13:** Composite causes сохраняются как jointly possible.
- **INV346-14:** Pairwise predictions сохраняют source, scope, units and uncertainty.
- **INV346-15:** Различимость всегда ограничена declared parameter/context/observation domain.
- **INV346-16:** Observational equivalence не маскируется scalar score.
- **INV346-17:** Structural identifiability не заменяет practical identifiability.
- **INV346-18:** Practical identifiability зависит от data, noise, sampling and measurement conditions.
- **INV346-19:** Parameter domains and nuisance parameters не заполняются догадками.
- **INV346-20:** Uncertainty types and semantics не сводятся к одному confidence scalar.
- **INV346-21:** Confounders and selection mechanisms сохраняются явно.
- **INV346-22:** Measurement model and calibration provenance не теряются.
- **INV346-23:** Temporal and spatial scopes не расширяются молча.
- **INV346-24:** Passive observation не преобразуется в intervention.
- **INV346-25:** Simulation result не обозначается как real-world experiment.
- **INV346-26:** Feasibility constraints передаются отдельно от scientific desirability.
- **INV346-27:** AL-346 не предоставляет safety approval or execution authority.
- **INV346-28:** Preregistration requirements передаются, но AL-346 не freeze protocol.
- **INV346-29:** Model-set openness must be explicit or reported UNKNOWN.
- **INV346-30:** All-current-models-wrong remains a valid possibility.
- **INV346-31:** Expected information gain не доказывает causal identification.
- **INV346-32:** Robustness claim всегда привязан к конкретному model/parameter/assumption domain.
- **INV346-33:** Неизвестные downstream fields не создаются в обход canonical owner.
- **INV346-34:** AL-332 owns generic typed handoff transport/interoperability.
- **INV346-35:** AL-333 owns semantic assertion/evidence type conformance.
- **INV346-36:** AL-334 owns generic state-transition contract and invariant-dependency audit.
- **INV346-37:** AL-335 owns cross-domain version/context compatibility and consumer eligibility.
- **INV346-38:** AL-096 owns active experiment selection and execution lifecycle.
- **INV346-39:** AL-123 owns robust discriminating-observation/experiment selection under model uncertainty.
- **INV346-40:** AL-228 owns causal experiment design and measurement selection.
- **INV346-41:** AL-272-39 owns scientific inquiry lifecycle and governed hypothesis testing.
- **INV346-42:** AL-041 owns scientific-result interpretation, adequacy and calibrated conclusions.
- **INV346-43:** AL-330 owns canonical hypothesis/model revision where applicable.
- **INV346-44:** Every handoff gap is explicit, typed, scoped and traceable.
- **INV346-45:** Identical source snapshots, consumer contracts and audit rules produce deterministic output.

## 12. Временные read-only проекции

### 1. `DiagnosticHandoffSnapshot`

immutable AL-345 report ref, source model/hypothesis versions, provenance and audit cutoff. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

### 2. `InquiryObjectiveContinuityProjection`

source diagnostic objective, downstream inquiry objective, mapping rule and drift status. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

### 3. `HypothesisPortfolioContinuityProjection`

canonical candidate IDs/versions, open-world declaration, composite/overlap relations and unknown causes. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

### 4. `PredictionDiscriminationProjection`

pairwise predicted outcomes, units, conditions, ranges, uncertainty and distinguishability domain. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

### 5. `IdentifiabilityContinuityProjection`

structural/practical identifiability reports, parameter domains, data and measurement limits. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

### 6. `NuisanceAndAssumptionProjection`

confounders, latent variables, nuisance parameters, priors, assumptions and selection mechanisms. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

### 7. `MeasurementAndScopeProjection`

measurement model, calibration, noise, time/spatial scope, population and applicability envelope. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

### 8. `FeasibilitySafetyAuthorityProjection`

resource/access constraints, safety policy refs, authority refs, reversibility and preregistration needs. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

### 9. `SemanticTraceabilityProjection`

source-to-consumer field mappings, provenance, transformations, loss classification and generic contract refs. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

### 10. `InquiryHandoffFidelityReport`

objective drift, missing fields, incompatibilities, uncertainty limits, owner routes and deterministic audit hash. Временная проекция одного audit snapshot, не отдельное canonical хранилище.

## 13. Интеграционные контракты

### 13.1. AL-345 → AL-346
Передаются immutable diagnostic report, hypotheses, per-model signals, shared dependency paths, candidate causes, counterevidence, uncertainty and time/context scope.

### 13.2. AL-346 → AL-272-39
Передаются objective continuity, hypothesis portfolio, research question constraints, missing evidence and open-world status. AL-272-39 owns inquiry lifecycle.

### 13.3. AL-346 → AL-096
Передаются declared information objective, candidate hypotheses, prediction refs, measurement limits, feasibility/safety refs and unresolved gaps. AL-096 owns selection, safety gate, preregistration and experiment lifecycle.

### 13.4. AL-346 → AL-123
Передаются model-set scope, misspecification possibilities, nuisance/parameter domains, robustness limits and pairwise prediction refs. AL-123 owns robust selection.

### 13.5. AL-346 → AL-228
Передаются causal question, pairwise predictions, intervention semantics, measurement model and scope restrictions. AL-228 owns causal design and measurement selection.

### 13.6. AL-346 → AL-041
Передаются identifiability/adequacy refs, expected result semantics, scope, uncertainty and model discrepancy caveats. AL-041 owns result interpretation and calibrated conclusions.

### 13.7. AL-332/333/334/335
AL-346 delegates generic transport, semantic type, transition and version compatibility checks to their canonical owners. It does not duplicate their registries or algorithms.

### 13.8. AL-330
Если исследование предлагает изменить canonical hypothesis/model, evidence package передаётся AL-330. AL-346 не изменяет знания.

## 14. Audit lifecycle

`REQUESTED → SOURCE_RESOLUTION → SNAPSHOT_CAPTURE → OBJECTIVE_BINDING → PORTFOLIO_CONTINUITY → PREDICTION_CONTINUITY → IDENTIFIABILITY_AND_UNCERTAINTY → NUISANCE_AND_MEASUREMENT_SCOPE → AUTHORITY_AND_FEASIBILITY → SEMANTIC_MAPPING → GAP_CLASSIFICATION → OWNER_ROUTING → REPORT_READY`.

Допустимые состояния:
- PARTIAL_SOURCE;
- OWNER_UNRESOLVED;
- VERSION_INCOMPATIBLE;
- OBJECTIVE_DRIFT;
- PORTFOLIO_INCOMPLETE;
- OPEN_WORLD_UNSPECIFIED;
- PREDICTION_SCOPE_MISSING;
- IDENTIFIABILITY_UNKNOWN;
- MEASUREMENT_CONTRACT_GAP;
- AUTHORITY_UNRESOLVED;
- LOSSY_MAPPING;
- INCOMPATIBLE;
- COMPLETE_WITH_LIMITS;
- BLOCKED;
- FAILED.

## 15. Ошибки и защитные реакции

- Narrative-only diagnostic summary → SOURCE_REF_REQUIRED.
- Hypothesis ID mismatch → IDENTITY_INCOMPATIBLE.
- Consumer objective differs → OBJECTIVE_DRIFT; explicit inquiry revision required.
- Missing alternative hypothesis → PORTFOLIO_COVERAGE_UNKNOWN.
- Pairwise prediction has no domain → DISTINGUISHABILITY_SCOPE_UNKNOWN.
- Structural status without practical status → PRACTICAL_IDENTIFIABILITY_UNKNOWN.
- Missing nuisance variables → NUISANCE_SCOPE_INCOMPLETE.
- Unknown measurement precision → MEASUREMENT_LIMIT_UNKNOWN.
- Passive observation mapped to intervention → SEMANTIC_INCOMPATIBLE.
- Expected information gain mapped to causal identification → OBJECTIVE_SUBSTITUTION.
- Candidate pool declared exhaustive without coverage evidence → CLOSED_WORLD_UNJUSTIFIED.
- No safe/authorized execution reference → AUTHORITY_UNRESOLVED; AL-346 does not approve.
- Generic semantic or context contract fails → route to AL-333/335 owner.
- Canonical hypothesis revision requested → handoff to AL-330; no direct write.

## 16. EXP-258 — 84 сценария проверки

Полный набор сценариев находится в `docs/experiments/258_AL346_DIAGNOSTIC_INQUIRY_HANDOFF_FIDELITY_VALIDATION_PLAN.md`.

## 17. Критерии приёмки

- Exact diagnostic source refs and versions are retained.
- Inquiry objective remains explicit and unchanged unless revised by owner.
- Hypothesis IDs, versions and non-exclusive relations are preserved.
- Open-world uncertainty remains explicit.
- Pairwise predictions retain units, conditions, ranges and uncertainty.
- Distinguishability is scoped to parameters, context and measurement conditions.
- Structural and practical identifiability remain distinct.
- Nuisance variables, confounders and selection assumptions are retained.
- Measurement model and temporal/spatial scope remain intact.
- Observation, measurement, intervention and simulation are not conflated.
- Safety/authority are references, not permissions created by AL-346.
- AL-096/123/228/272-39/041 receive typed, traceable handoffs.
- AL-332/333/334/335 generic responsibilities are reused.
- No canonical state is modified.

## 18. Уровни зрелости

**L1 — текущий:** Research 45, architecture specification, 36 algorithms, 44 invariants, 10 projections and 84 validation scenarios.

**L2 — до реализации:**
1. Owner review AL-041, AL-096, AL-123, AL-228, AL-272-39, AL-332, AL-333, AL-334, AL-335 and AL-345.
2. Inspect real diagnostic, hypothesis, prediction, inquiry and measurement schemas.
3. Define consumer-specific objective and mapping declarations.
4. Create fixtures for objective drift, open-world gaps, practical non-identifiability, nuisance variables, measurement loss and authority ambiguity.
5. Implement read-only adapters and audit engine.
6. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:**
- measure objective-drift detection;
- measure hypothesis/version/prediction field loss;
- test practical versus structural identifiability preservation;
- test open-world and all-models-inadequate cases;
- test nuisance/measurement/scope continuity;
- verify routing and no canonical mutation;
- test deterministic replay.

**L4:** expand only after domain-specific validation. No universal handoff-fidelity guarantee is assumed.

## 19. Открытые вопросы

1. Which canonical owner supplies a machine-readable objective taxonomy?
2. How to preserve multiple objectives without allowing silent priority changes?
3. Which consumers require pairwise predictions versus richer predictive distributions?
4. How to represent uncertainty when owners use incomparable probability semantics?
5. What minimum fields are mandatory for a practical identifiability declaration?
6. How to validate an open-world declaration without claiming exhaustive coverage?
7. How to represent a change of inquiry objective as a new version while retaining lineage?
8. How to prevent downstream consumers from treating audit completeness as scientific validity?

## 20. Итоговый архитектурный контракт

AL-346 отвечает на вопрос:

**«Получил ли следующий механизм именно ту научную проблему, которую обнаружил диагностический механизм, вместе со всеми конкурирующими объяснениями, различающими предсказаниями, неопределённостью, предпосылками, ограничениями измерений, областью применимости и границами полномочий?»**

AL-346 не выбирает эксперимент и не объявляет причину истинной. Он гарантирует лишь проверяемую целостность передачи в рамках конкретных source snapshots, consumer contracts and declared scope.

**Главный принцип:** исследование не должно становиться проще или увереннее только потому, что информация прошла через границу между двумя подсистемами мозга.
