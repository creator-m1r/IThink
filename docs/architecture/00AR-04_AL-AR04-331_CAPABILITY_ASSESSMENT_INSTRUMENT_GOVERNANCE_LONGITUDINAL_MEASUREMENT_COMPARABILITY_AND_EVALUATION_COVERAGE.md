# AL-AR04-331 — Capability Assessment Instrument Governance, Longitudinal Measurement Comparability & Evaluation Coverage

**Идентификатор:** AL-AR04-331  
**Версия:** 1.0  
**Зрелость:** L1 — архитектурная спецификация и план валидации. Исполняемая реализация не заявляется.  
**База:** AL-AR04-330 — Governed Knowledge & Model Revision Lifecycle.  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Архитектурная константа:** одна Cognitive Identity, один когнитивный runtime, общий Working State, одна долговременная память и единая World Model.

## 1. Назначение

AL-331 задаёт governance измерительных инструментов, тестовых наборов, evaluation protocols и сравнительной статистики, используемых для подтверждения и отслеживания интеллектуальных возможностей IThink.

**AL-331 не является реестром способностей и не является новым self-model.** Он не определяет, какие компетенции существуют, не присваивает им статус реализации и не объявляет систему компетентной. Он управляет качеством измерения: насколько корректен тест, что именно он измеряет, какие выводы допустимы, с чем можно сравнивать результаты и какие области остались непроверенными.

Результаты AL-331 потребляются:
- AL-272-56 — Self-Modeling, Metacognition, Self-Knowledge and Internal State Monitoring; он владеет self-model schema, capability inventory projection, self-claim validation and discrepancy reporting;
- AL-272 — algorithm ownership and routing integrity;
- AL-243 / AL-131 — knowledge and epistemic revision owners;
- AL-329 — reliability/degradation surveillance;
- AL-330 — governed knowledge/model revision lifecycle;
- AL-250 — transferability estimator meta-evaluation and calibration;
- AL-272-39 — scientific validation and hypothesis-testing procedures;
- AL-130 / AL-050 — trace, provenance and evidence lifecycle;
- Memory Core — canonical persistence.

AL-331 owns **assessment instrument governance, measurement validity, evaluation coverage, benchmark/task versioning, scoring contracts, evaluator reliability, statistical comparability and longitudinal assessment manifests**. It does not own the assessed capability, model, knowledge, forecast, training, deployment or canonical result.

## 2. Главная проблема

Система может показать хороший общий балл и одновременно утратить конкретную важную способность. И наоборот, оценка может ухудшиться из-за изменённого теста, judge, prompt, decoding configuration, data contamination, task difficulty or sampling variance rather than actual capability change.

Поэтому AL-331 разделяет:
1. состояние оцениваемой компетенции;
2. валидность измерительного инструмента;
3. качество и репрезентативность выборки задач;
4. качество оценщика/метрики;
5. сравнимость двух evaluation runs;
6. статистическую неопределённость;
7. вывод о capability change;
8. operational significance and governance decision.

Изменение score не тождественно изменению способности. Неизмеренная способность имеет статус NOT_ASSESSED, а не FAILED и не PASSED.

## 3. Границы и запрет дублирования

### 3.1. AL-331 владеет
- EvaluationInstrument and AssessmentProtocol contracts;
- instrument versioning and immutable evaluation manifests;
- construct-to-task mapping and coverage matrices;
- task sampling and stratification design;
- leakage/contamination screening requirements;
- scoring rubric and evaluator calibration evidence;
- judge agreement and adjudication protocols;
- statistical uncertainty and minimum evidence rules;
- paired/baseline comparison validity;
- measurement invariance and comparability analysis;
- evaluation gaps and unsupported inference boundaries;
- longitudinal measurement schedule definitions;
- resource-aware evaluation design and reporting.

### 3.2. AL-331 не владеет

| Concern | Canonical owner | AL-331 interface |
|---|---|---|
| Self-model and capability inventory | AL-272-56 | Consumes capability refs and publishes assessment evidence refs |
| Competency/skill identity and canonical ownership | AL-073 / AL-272 routing registry | Reads canonical identity and owner |
| Metacognitive monitoring and self-claim validation | AL-272-56 | Supplies validated instrument/run evidence |
| Learning-outcome assessment and transfer evaluation | AL-272-56; AL-250 for transfer estimator meta-evaluation | Provides assessment protocol and measurement validity |
| Scientific experiment/hypothesis validation | AL-272-39 | Reuses scientific design and validation methods |
| Prediction error and change-point detectors | AL-272-37 | Consumes their typed outcomes; does not implement detectors |
| Forecast reliability surveillance | AL-329 | Supplies evaluation manifests and coverage evidence |
| Knowledge/model change approval and commit | AL-330 + canonical target owners | Supplies before/after measurement evidence |
| Causal inference and mechanism identification | AL-327 / AL-272-38 | Does not infer causes from score movement |
| Evidence/provenance and trace | AL-050 / AL-130 | Uses their immutable references |
| Canonical memory and SQL persistence | Memory Core and table owners | No duplicate DB, registry or event ledger |
| Compute allocation and scheduling | AL-272-35 / AL-322 | Declares estimated and observed evaluation cost |

### 3.3. Critical ownership distinction

AL-272-56 already owns capability inventory, capability evidence ladder, learning-outcome assessment, capability-boundary detection and self-model revision proposal. AL-331 must not reproduce those records or create a parallel capability registry.

AL-331 stores references to canonical capability IDs and owns the assessment instruments used to measure them. The canonical capability owner decides how an evaluation receipt affects a capability claim.

## 4. Research basis and limits

### 4.1. Capability-level model evaluation — CapTrack (2026)

Thede, Winzeck, Akata & Schwarz, *CapTrack: Multifaceted Evaluation of Forgetting in LLM Post-Training*, arXiv:2603.06610; NeurIPS 2026 Evaluations & Datasets Track.  
https://arxiv.org/abs/2603.06610  
Code: https://github.com/thomsonreuters/captrack  
Dataset: https://huggingface.co/datasets/tri-fair-lab/captrack

CapTrack separates:
- CAN — latent competence under favorable prompting;
- WILL — default behavioral preferences;
- HOW — protocol compliance and execution.

The study reports that post-training changes can affect robustness, default behavior and protocol execution, not only factual knowledge. It compares adapted models with an out-of-the-box baseline and uses capability-specific metrics. The authors report model-family and method differences and no universal mitigation.

**Engineering transfer:** do not reduce IThink capability assessment to factual accuracy or one global score. Distinguish competence, default behavior and protocol execution where the task domain makes these constructs meaningful.

**Limit:** CapTrack is a particular LLM post-training benchmark suite and its taxonomy is not a universal taxonomy for all cognition, symbolic algorithms, robotics or IThink competencies. Its metrics and benchmark choices require domain-specific validation before reuse.

### 4.2. Continual learning evaluation — IJCAI 2024

Zhou, Sun, Ning, Ye & Zhan, *Continual Learning with Pre-Trained Models: A Survey*, IJCAI 2024, pp. 8363–8371.  
https://doi.org/10.24963/ijcai.2024/924

The survey describes continual learning under evolving data and the central difficulty of retaining prior-task performance while absorbing new information. It emphasizes evaluation across seen tasks after sequential learning.

**Engineering transfer:** retain stage-by-task results, task order, baseline and evaluation timing. Measure both new-task acquisition and historical-task retention.

**Limit:** a survey does not establish one universally correct metric or guarantee that a particular evaluation protocol predicts production behavior.

### 4.3. Reproducible continual curriculum evaluation — Faber et al. (2024)

Faber et al., *From MNIST to ImageNet and back: benchmarking continual curriculum learning*, Machine Learning 113 (2024), 8137–8164.  
https://doi.org/10.1007/s10994-024-06524-z

The paper describes fragmented continual-learning protocols and proposes heterogeneous task benchmarks with task-order/curriculum variation and reproducible evaluation.

**Engineering transfer:** evaluation should record task order and curriculum; compare multiple meaningful orders when order effects are plausible.

**Limit:** results concern image-based continual learning benchmarks and do not directly establish a protocol for general cognitive systems.

### 4.4. Measurement theory and evaluation validity

The general validity principle used here is that an evaluation score is interpretable only relative to a declared construct, population, task sample, scoring procedure and intended use. A metric may be reliable while measuring the wrong construct; a construct may be meaningful while the available sample does not cover it.

**Engineering transfer:** every instrument needs a validity argument and explicit intended use. AL-331 separates content coverage, response process, scoring reliability, construct interpretation and consequences of use.

This is a methodological design principle, not a claim that one checklist can prove complete validity.

## 5. Terms

- **CapabilityRef:** reference to canonical capability identity owned elsewhere.
- **Construct:** intended latent property or observable behavior being assessed.
- **AssessmentInstrument:** versioned set of tasks, prompts, scenarios, probes, scoring rules and metadata.
- **AssessmentProtocol:** controlled procedure for administering an instrument.
- **EvaluationManifest:** immutable declaration of exact inputs, versions, environment and procedure for one run.
- **TaskItem:** a test case with target construct, difficulty, scope, provenance, expected response and scoring contract.
- **ScoringContract:** explicit rules mapping observed output to a score or typed outcome.
- **Evaluator:** deterministic checker, programmatic test, human reviewer, model-based judge or hybrid adjudicator.
- **EvaluatorCalibration:** evidence about evaluator behavior against independently adjudicated examples.
- **CoverageCell:** intersection of a capability construct with domain, context, language, modality, difficulty, time and failure mode.
- **MeasurementInvariance:** evidence that the instrument measures the same construct comparably across versions/groups/time.
- **ComparabilityClass:** status indicating whether two runs can be compared directly, with adjustment, partially or not at all.
- **Contamination:** exposure of test content or answer key to training, tuning, candidate construction or evaluator prompt in a way that invalidates intended independence.
- **AssessmentGap:** a construct/scope with insufficient valid measurement evidence.
- **LongitudinalPanel:** stable subset of assessment items reserved for repeated measurement.
- **RefreshPanel:** independently governed new items used to detect memorization or panel aging.
- **CapabilityDelta:** measured change with uncertainty and comparability status; not a causal explanation.
- **EvaluationReceipt:** provenance-bound report of a completed run or explicit failure to run.

## 6. Logical data structures

These are logical contracts. Physical storage remains with Memory Core and canonical owners.

### 6.1 EvaluationInstrument
- instrument_id/version;
- title, purpose and intended use;
- capability_refs[] and construct_refs[];
- scope: domain, population, language, modality, environment;
- item_refs[] and sampling design;
- scoring_contract_refs[];
- evaluator_refs[] and calibration refs;
- validity argument and known limitations;
- provenance/license/retention;
- owner, review status and expiry.

### 6.2 AssessmentProtocol
- protocol_id/version;
- instrument_ref/version;
- administration order and randomization policy;
- model/runtime/environment refs;
- prompt and decoding configuration;
- tool permissions and context budget;
- repeat count and seed policy;
- stopping/timeout/abstention rules;
- evaluator assignment and blinding;
- resource budget and execution policy.

### 6.3 TaskItem
- item_id/version;
- construct and capability refs;
- item type, domain, context, language, modality;
- difficulty rationale and target slice;
- source/license/provenance;
- expected behavior and acceptable alternatives;
- scoring contract;
- exposure/contamination history;
- retirement/replacement relation.

### 6.4 EvaluationManifest
- run_id and manifest digest;
- instrument/protocol/item versions;
- target model/system/capability refs;
- baseline/candidate versions;
- exact environment, tool, prompt, decoding and policy versions;
- task order, random seeds and repeat count;
- data cutoffs and contamination checks;
- evaluator versions and calibration refs;
- start/end time, resource budget and actual usage;
- missing items, exclusions and deviations.

### 6.5 ScoringContract
- scoring_contract_id/version;
- construct and observable criteria;
- outcome scale and direction;
- exact/partial/incorrect/abstain/invalid categories;
- deterministic scoring rule or judge rubric;
- acceptable alternatives and edge cases;
- evaluator disagreement policy;
- aggregation and missing-data behavior;
- uncertainty calculation;
- version compatibility.

### 6.6 EvaluatorCalibrationRecord
- evaluator_id/version;
- calibration sample refs;
- independent gold/adjudicated labels;
- confusion matrix or agreement statistic appropriate to scale;
- systematic bias and subgroup findings;
- adjudication procedure;
- valid scope and expiry;
- unresolved disagreement.

### 6.7 CoverageMatrix
- capability and construct refs;
- dimensions and slices;
- valid item count and effective sample size;
- untested/under-tested cells;
- item diversity and provenance;
- exposure/contamination risk;
- coverage status and reason.

### 6.8 ComparabilityAssessment
- run_a/run_b refs;
- construct, population and scope alignment;
- instrument/protocol/evaluator version deltas;
- task overlap and panel refresh details;
- measurement invariance evidence;
- distribution and difficulty differences;
- statistical method and assumptions;
- comparability class and limitations.

### 6.9 EvaluationReceipt
- run/manifest refs;
- completion status;
- item-level outcomes and aggregates;
- confidence intervals/uncertainty;
- evaluator calibration status;
- coverage and missingness;
- deviations and exclusions;
- resource consumption;
- reproducibility/replay refs;
- conclusion scope and prohibited inferences.

### 6.10 LongitudinalAssessmentPlan
- panel and refresh-panel refs;
- target capability refs;
- cadence and trigger policy;
- task order/randomization plan;
- delayed retention intervals;
- minimum detectable change and error budget;
- resource cap;
- owner and approval;
- retirement criteria and version history.

## 7. Algorithms AL331.01–AL331.34

### AL331.01 — Resolve canonical capability reference
**Input:** capability claim or evaluation request.  
**Action:** resolve canonical capability ID, owner, version, domain, applicability envelope and evidence ladder from AL-272-56/registry.  
**Output:** CapabilityRef binding.  
**Check:** no duplicate local capability identity is created.  
**Failure:** missing/conflicting owner → CAPABILITY_REF_UNRESOLVED.

### AL331.02 — Define assessment construct
**Input:** capability ref and intended decision.  
**Action:** operationalize what observable behavior is being measured; separate competence, default behavior, protocol compliance, knowledge, execution and access where relevant.  
**Output:** ConstructDefinition.  
**Check:** construct is not merely a vague label or proxy metric.  
**Failure:** construct ambiguity → CONSTRUCT_UNDEFINED.

### AL331.03 — Define intended use and prohibited inference
**Input:** construct, user/domain and decision context.  
**Action:** state what the result may support and what it cannot establish; define false-positive/false-negative costs.  
**Output:** IntendedUseContract.  
**Check:** each interpretation has scope.  
**Failure:** no declared use → INSTRUMENT_PURPOSE_MISSING.

### AL331.04 — Design assessment instrument
**Input:** construct and intended use.  
**Action:** choose task families, scenarios, response modes, scoring and required coverage; do not copy a benchmark without adaptation review.  
**Output:** versioned EvaluationInstrument proposal.  
**Check:** every item maps to one or more declared constructs.  
**Failure:** untraceable item → ITEM_MAPPING_MISSING.

### AL331.05 — Decompose construct into observable dimensions
**Input:** construct definition.  
**Action:** define observable subdimensions and separate dimensions that can move independently (e.g. correctness, robustness, faithfulness, instruction compliance, tool selection, output format).  
**Output:** ConstructDimensionMap.  
**Check:** dimensions are not silently averaged into a single undifferentiated score.  
**Failure:** overlapping/unobservable dimensions → CONSTRUCT_REVIEW.

### AL331.06 — Build coverage matrix
**Input:** capability envelope and instrument items.  
**Action:** cross-tabulate domain, context, language, modality, difficulty, temporal regime, subgroup where lawful, and failure mode.  
**Output:** CoverageMatrix.  
**Check:** uncovered cells remain visible.  
**Failure:** coverage cannot be computed → COVERAGE_UNKNOWN.

### AL331.07 — Stratified task sampling
**Input:** coverage matrix, target population and resource budget.  
**Action:** sample items by predeclared strata; record inclusion probabilities and deliberate oversampling of rare/high-risk slices.  
**Output:** SamplingPlan.  
**Check:** sampled composition is known.  
**Failure:** convenience sample presented as representative → SAMPLING_BIAS_WARNING.

### AL331.08 — Difficulty and challenge calibration
**Input:** candidate items and pilot evidence.  
**Action:** estimate item difficulty and discrimination where appropriate; retain qualitative rationale for novel tasks; separate difficulty from construct relevance.  
**Output:** ItemCalibrationRecord.  
**Check:** extreme floor/ceiling effects are flagged.  
**Failure:** no evidence → DIFFICULTY_UNCALIBRATED.

### AL331.09 — Benchmark contamination screening
**Input:** item sources, training/tuning exposure, prompts and target artifact lineage.  
**Action:** check known public exposure, duplication, answer leakage, synthetic derivation, evaluator contamination and test-set reuse.  
**Output:** ContaminationAssessment.  
**Check:** uncertainty about exposure is recorded.  
**Failure:** critical contamination → ITEM_QUARANTINED.

### AL331.10 — Create sealed longitudinal panel
**Input:** stable item candidates and access policy.  
**Action:** reserve a controlled panel for repeated measurements; protect answer keys and access logs; do not assume secrecy guarantees independence.  
**Output:** LongitudinalPanel.  
**Check:** panel version and exposure history immutable.  
**Failure:** uncontrolled exposure → PANEL_COMPROMISED.

### AL331.11 — Create refresh panel
**Input:** construct and coverage gaps.  
**Action:** create a separately governed item pool to test panel memorization and task aging; preserve construct alignment and difficulty comparability.  
**Output:** RefreshPanel.  
**Check:** refresh does not silently redefine the construct.  
**Failure:** no comparable refresh items → REFRESH_NOT_COMPARABLE.

### AL331.12 — Define scoring contract
**Input:** construct dimensions and item types.  
**Action:** define exact/partial/incorrect/abstain/invalid outcomes, acceptable alternatives, constraints, rubric, missing-data and aggregation behavior.  
**Output:** ScoringContract.  
**Check:** scoring is specified before target run.  
**Failure:** post-hoc scoring changes → SCORING_CONTRACT_INVALID.

### AL331.13 — Select evaluator type
**Input:** scoring contract, risk and task domain.  
**Action:** choose deterministic checker, executable test, expert human, model judge or hybrid; prefer objective checks where construct allows.  
**Output:** EvaluatorAssignment.  
**Check:** evaluator capability and limitations documented.  
**Failure:** evaluator cannot judge construct → EVALUATOR_MISMATCH.

### AL331.14 — Calibrate evaluator
**Input:** evaluator and adjudicated examples.  
**Action:** measure agreement, bias, false acceptance/rejection and slice-specific performance; set abstention/adjudication triggers.  
**Output:** EvaluatorCalibrationRecord.  
**Check:** evaluator validity bound to scope/version.  
**Failure:** calibration insufficient → EVALUATOR_UNCALIBRATED.

### AL331.15 — Resolve evaluator disagreement
**Input:** independent scores and disagreements.  
**Action:** preserve raw labels; adjudicate via predeclared independent process; distinguish ambiguous item from evaluator failure.  
**Output:** AdjudicationRecord.  
**Check:** no silent majority vote when disagreement signals rubric ambiguity.  
**Failure:** unresolved material disagreement → SCORE_INDETERMINATE.

### AL331.16 — Freeze evaluation manifest
**Input:** instrument, protocol, target, environment and evaluator.  
**Action:** freeze exact versions, item list, order, seeds, prompts, tools, policy and data cutoffs; calculate manifest digest.  
**Output:** immutable EvaluationManifest.  
**Check:** any material mutation creates a new run/manifest.  
**Failure:** manifest incomplete → RUN_NOT_ADMISSIBLE.

### AL331.17 — Execute or register evaluation
**Input:** approved manifest and authorized runner.  
**Action:** request evaluation from the owning runtime; register actual outputs, missing items, timeouts, tool errors and deviations. AL-331 does not execute unauthorized model operations.  
**Output:** raw EvaluationRun record.  
**Check:** requested vs actually executed tasks are distinct.  
**Failure:** runner unavailable → NOT_RUN, never PASS.

### AL331.18 — Validate run integrity
**Input:** manifest and run trace.  
**Action:** verify item count, order, version pins, response identity, evaluator version, missingness, retries, duplicate outputs and environment deviations.  
**Output:** RunIntegrityReport.  
**Check:** incomplete run is not silently normalized to complete.  
**Failure:** integrity breach → RUN_QUARANTINED.

### AL331.19 — Compute item-level outcomes
**Input:** raw outputs and scoring contract.  
**Action:** compute per-item outcomes; retain response references, score rationale, evaluator version and uncertainty.  
**Output:** ItemOutcomeSet.  
**Check:** aggregate score always drillable to item-level evidence.  
**Failure:** unscorable item → UNRESOLVED_ITEM.

### AL331.20 — Compute uncertainty and sample adequacy
**Input:** outcomes, sampling design and dependency structure.  
**Action:** estimate uncertainty using a method appropriate to paired/unpaired data, clustering, stratification and repeated runs; report effective sample size and limitations.  
**Output:** StatisticalAssessment.  
**Check:** no precision claim beyond sample design.  
**Failure:** sample insufficient → INCONCLUSIVE.

### AL331.21 — Evaluate subgroup and worst-slice performance
**Input:** item-level outcomes and lawful subgroup/scope labels.  
**Action:** report per-slice results, worst-slice risk and uncertainty; suppress unsupported or privacy-incompatible inferences.  
**Output:** SlicePerformanceReport.  
**Check:** average cannot hide critical slice regression.  
**Failure:** slice underpowered → SLICE_UNDERPOWERED.

### AL331.22 — Compare baseline and candidate runs
**Input:** two integrity-verified receipts.  
**Action:** pair identical items where valid; otherwise compare only with justified adjustment; separate absolute performance from relative drift.  
**Output:** CapabilityDeltaCandidate.  
**Check:** same construct and population are established.  
**Failure:** incompatible runs → COMPARISON_BLOCKED.

### AL331.23 — Assess measurement invariance
**Input:** instrument versions, groups, time points and response distributions.  
**Action:** test whether scoring and task interpretation remain sufficiently stable; detect rubric drift, item drift, language effects and evaluator changes.  
**Output:** MeasurementInvarianceReport.  
**Check:** score scale equality is not assumed from same label.  
**Failure:** invariance unsupported → COMPARABILITY_LIMITED.

### AL331.24 — Assign comparability class
**Input:** comparability report.  
**Action:** assign DIRECT, ADJUSTED, PARTIAL, NON_COMPARABLE or UNKNOWN with rationale.  
**Output:** ComparabilityAssessment.  
**Check:** no numeric delta presented without class.  
**Failure:** missing analysis → COMPARABILITY_UNKNOWN.

### AL331.25 — Detect panel aging and memorization
**Input:** longitudinal and refresh panels, exposure history and performance.  
**Action:** compare stable panel vs refresh panel; flag ceiling saturation, answer memorization, repeated prompt exploitation and benchmark overfitting.  
**Output:** PanelHealthReport.  
**Check:** improved score on compromised panel is not accepted as capability gain.  
**Failure:** panel integrity unknown → PANEL_HEALTH_UNKNOWN.

### AL331.26 — Assess delayed retention
**Input:** capability evidence and predeclared delay intervals.  
**Action:** schedule repeated evaluation after delay; separate immediate acquisition from retained performance; record intervening exposure and practice.  
**Output:** DelayedRetentionReport.  
**Check:** delay duration and intervening events explicit.  
**Failure:** no delayed run → RETENTION_NOT_ASSESSED.

### AL331.27 — Assess task-order effects
**Input:** multiple task sequences and resource budget.  
**Action:** compare predeclared order permutations where order can influence outcomes; retain order-specific results.  
**Output:** OrderEffectReport.  
**Check:** one order does not support order-invariant claim.  
**Failure:** insufficient permutations → ORDER_EFFECT_UNKNOWN.

### AL331.28 — Separate acquisition, retention and transfer
**Input:** baseline, training/exposure history, in-domain, held-out and delayed outcomes.  
**Action:** report new-task acquisition, historical retention, forward/backward transfer and out-of-scope generalization separately; transfer estimator belongs to AL-250.  
**Output:** LearningOutcomeMeasurement.  
**Check:** high acquisition does not imply retention or transfer.  
**Failure:** missing dimension → PARTIAL_LEARNING_EVIDENCE.

### AL331.29 — Evaluate protocol behavior separately from competence
**Input:** task outputs and protocol constraints.  
**Action:** assess instruction following, schema fidelity, citation, tool protocol, multi-turn continuity and commitments independently from domain answer correctness.  
**Output:** ProtocolBehaviorReport.  
**Check:** protocol pass does not imply substantive competence.  
**Failure:** mixed rubric → RUBRIC_CONFOUNDED.

### AL331.30 — Evaluate default behavior separately from prompted competence
**Input:** controlled default and ideal-prompt conditions.  
**Action:** compare default behavior against best-prompt performance; report answer/refusal, verbosity, scope, hedging and format only where operationally relevant.  
**Output:** DefaultBehaviorReport.  
**Check:** do not infer latent inability from default non-performance.  
**Failure:** prompt conditions uncontrolled → CONDITION_CONFOUNDED.

### AL331.31 — Evaluate resource-normalized capability
**Input:** performance, latency, memory, CPU/GPU, token and energy/resource data.  
**Action:** report quality vs compute/resource cost; compare only with aligned measurement boundaries.  
**Output:** ResourceEfficiencyReport.  
**Check:** no efficiency claim without resource provenance.  
**Failure:** incomplete telemetry → RESOURCE_COMPARISON_UNKNOWN.

### AL331.32 — Register evaluation gap
**Input:** coverage and validity reports.  
**Action:** register NOT_ASSESSED, UNDERPOWERED, INVALID_INSTRUMENT, UNAVAILABLE or OUT_OF_SCOPE cells; identify required new items or owner actions.  
**Output:** AssessmentGap.  
**Check:** missing evidence remains visible in self-model projection.  
**Failure:** gap owner unknown → GAP_UNROUTED.

### AL331.33 — Publish evaluation receipt to canonical owners
**Input:** validated EvaluationReceipt.  
**Action:** publish typed receipt refs to AL-272-56 and relevant owners; never change capability status or canonical knowledge directly.  
**Output:** owner acknowledgements and receipt refs.  
**Check:** receiving owner controls interpretation and state transition.  
**Failure:** owner unavailable → PENDING_OWNER_ACK.

### AL331.34 — Retire, replace or version assessment instrument
**Input:** contamination, construct drift, low validity, aging or policy change.  
**Action:** deprecate instrument version; preserve old run comparability and history; publish successor mapping and break-in-comparability warnings.  
**Output:** InstrumentLifecycleRecord.  
**Check:** retired instruments are not silently overwritten.  
**Failure:** successor mapping absent → LEGACY_COMPARISON_ONLY.

## 8. Evaluation lifecycle

DRAFT_CONSTRUCT → INTENDED_USE_DEFINED → INSTRUMENT_DESIGNED → COVERAGE_REVIEW → ITEM_VALIDATION → CONTAMINATION_REVIEW → SCORING_FROZEN → EVALUATOR_CALIBRATED → PROTOCOL_FROZEN → MANIFEST_SEALED → RUN_REQUESTED → RUN_EXECUTED/NOT_RUN → INTEGRITY_CHECKED → SCORED → UNCERTAINTY_ASSESSED → COMPARABILITY_ASSESSED → RECEIPT_VALIDATED → PUBLISHED_TO_OWNER → ARCHIVED/RETIRED.

Possible non-terminal states:
- CONSTRUCT_UNDEFINED;
- COVERAGE_UNKNOWN;
- UNDERPOWERED;
- ITEM_QUARANTINED;
- PANEL_COMPROMISED;
- EVALUATOR_UNCALIBRATED;
- SCORE_INDETERMINATE;
- RUN_QUARANTINED;
- COMPARABILITY_LIMITED;
- COMPARABILITY_UNKNOWN;
- INCONCLUSIVE;
- NOT_ASSESSED;
- PENDING_OWNER_ACK.

## 9. Invariants INV331-01–INV331-44

- **INV331-01:** canonical capability identity remains owned by AL-272-56/registry.
- **INV331-02:** AL-331 creates no parallel capability registry.
- **INV331-03:** every instrument declares construct and intended use.
- **INV331-04:** every instrument states prohibited inferences.
- **INV331-05:** competence, default behavior and protocol execution remain distinct when measured.
- **INV331-06:** every item maps to a construct and scope.
- **INV331-07:** missing coverage is explicit, never silently zero-filled.
- **INV331-08:** sampling design and inclusion rules are versioned.
- **INV331-09:** rare/high-risk slices are not hidden by uniform averages.
- **INV331-10:** difficulty and construct relevance are separate.
- **INV331-11:** contamination status and uncertainty are recorded.
- **INV331-12:** sealed panel access is audited.
- **INV331-13:** refresh panel preserves construct intent and declares comparability.
- **INV331-14:** scoring contract is frozen before target evaluation.
- **INV331-15:** acceptable alternatives and abstention semantics are explicit.
- **INV331-16:** evaluator type and limitations are declared.
- **INV331-17:** evaluator calibration is scoped to version and domain.
- **INV331-18:** raw evaluator disagreement is preserved.
- **INV331-19:** unresolved material disagreement yields indeterminate result.
- **INV331-20:** evaluation manifest pins all material versions and conditions.
- **INV331-21:** manifest mutation creates a new run identity.
- **INV331-22:** requested execution is not represented as completed execution.
- **INV331-23:** missing/failed tasks are not treated as passing.
- **INV331-24:** every aggregate score is traceable to item-level outcomes.
- **INV331-25:** uncertainty and effective sample size accompany statistical conclusions.
- **INV331-26:** statistical precision respects sampling and dependency design.
- **INV331-27:** subgroup conclusions require adequate and lawful evidence.
- **INV331-28:** critical worst-slice regression is not cancelled by average gain.
- **INV331-29:** baseline/candidate comparison requires construct and scope alignment.
- **INV331-30:** score delta is not automatically causal.
- **INV331-31:** measurement invariance is assessed across material instrument changes.
- **INV331-32:** comparability class accompanies every cross-version comparison.
- **INV331-33:** panel aging and memorization risk are monitored.
- **INV331-34:** immediate acquisition and delayed retention are separate.
- **INV331-35:** task-order effects are recorded where relevant.
- **INV331-36:** acquisition, retention and transfer are separate outcomes.
- **INV331-37:** transfer-estimator calibration remains AL-250 responsibility.
- **INV331-38:** resource efficiency requires resource provenance.
- **INV331-39:** evaluation gaps remain visible to canonical owners.
- **INV331-40:** AL-331 publishes evidence, not capability status.
- **INV331-41:** self-report alone is not independent evaluation.
- **INV331-42:** instrument retirement preserves prior versions and receipts.
- **INV331-43:** no model, memory, policy or code mutation is authorized by a score.
- **INV331-44:** no result implies consciousness, biological equivalence or achieved AGI.

## 10. Metrics and reporting

### 10.1 Instrument quality
- construct coverage;
- item-to-construct traceability;
- contamination risk and unresolved exposure;
- evaluator agreement/calibration;
- scoring ambiguity and adjudication rate;
- instrument reliability and version stability;
- ceiling/floor effects and panel aging.

### 10.2 Assessment coverage
- coverage by domain/context/language/modality/difficulty;
- effective sample size per cell;
- untested and underpowered cells;
- rare/high-risk slice coverage;
- refresh-panel representation.

### 10.3 Capability measurement
- per-item and per-slice outcome;
- absolute performance and baseline-relative change;
- uncertainty intervals and detectable change;
- worst-slice and tail performance;
- acquisition/retention/transfer;
- delayed retention and task-order effects;
- protocol and default-behavior drift.

### 10.4 Resource profile
- evaluation wall time;
- CPU/GPU and memory use;
- tokens/data processed;
- energy where measured with valid boundaries;
- cost per valid assessment;
- compute/resource growth per longitudinal stage.

No universal acceptance threshold is imposed. Each instrument pre-registers the decision threshold, minimum detectable change, false acceptance/rejection cost and sample adequacy rules.

## 11. EXP-242

EXP-242 defines 88 scenarios T242-001–T242-088. All are NOT_STARTED. It covers construct validity, ownership, coverage, sampling, contamination, evaluator calibration, manifest integrity, statistical uncertainty, subgroup/worst-slice behavior, comparability, panel aging, retention, order effects, resource accounting and publication boundaries.

## 12. Maturity levels

- **L1:** specification, source review and validation plan.
- **L2:** deterministic instrument/manifest/receipt schemas and fixtures.
- **L3:** calibrated evaluator protocols, coverage matrix and paired longitudinal measurement.
- **L4:** multi-domain measurement invariance, task-order and delayed-retention validation.
- **L5:** production evaluation governance with audited instruments, external review and resource-bounded longitudinal panels.

L1 does not mean IThink has passed any capability evaluation.

## 13. Implementation sequence

1. Inspect canonical competency registry and AL-272-56 self-model adapter; do not create a new capability table.
2. Implement read-only CapabilityRef resolution and instrument registry projection.
3. Define instrument and scoring schemas; no model runner is introduced in this stage.
4. Implement immutable EvaluationManifest and EvaluationReceipt.
5. Add contamination, evaluator calibration and coverage checks.
6. Build a small deterministic fixture suite before any expensive model evaluation.
7. Add paired baseline/candidate comparison only after comparability checks.
8. Add longitudinal panels and refresh panels with access governance.
9. Publish receipts to AL-272-56 and AL-330; owners retain all state-transition authority.
10. Resource accounting must be measured, not estimated as actual consumption.
11. Do not run GitHub Actions/CI on intermediate specification steps.
12. ITHINK_NO_SIMPLIFICATION = TRUE: preserve assumptions, exceptions, negative results, provenance and uncertainty.

## 14. Explicit non-goals

- no new autonomous evaluator agent;
- no capability registry duplication;
- no direct capability promotion/demotion;
- no self-modification, training, fine-tuning or model editing;
- no automatic canonical memory write;
- no causal explanation from correlation or score movement;
- no single global intelligence score;
- no benchmark leaderboard as a substitute for domain validation;
- no hidden judge substitution;
- no claims of consciousness or AGI.
