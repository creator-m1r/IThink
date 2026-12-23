# EXP-421 — План проверки атрибуции исходов и калибровочных свидетельств

**Связанный пакет:** AL-AR04-507. **Тип:** documentary validation plan.  
**Статус:** 96 sequential scenarios, 8 groups × 12; all NOT_STARTED. No empirical outcomes are asserted.

## G1 — Прогнозная регистрация и matching

- **T507-001** — A forecast is edited after its outcome becomes visible. **Статус:** NOT_STARTED.
- **T507-002** — A forecast lacks an explicit evaluation horizon. **Статус:** NOT_STARTED.
- **T507-003** — A compound forecast has incompatible target types. **Статус:** NOT_STARTED.
- **T507-004** — The wording of the target changes before outcome binding. **Статус:** NOT_STARTED.
- **T507-005** — An outcome belongs to a different population or domain. **Статус:** NOT_STARTED.
- **T507-006** — An observation arrives before the forecast horizon closes. **Статус:** NOT_STARTED.
- **T507-007** — A delayed outcome is mistaken for failure. **Статус:** NOT_STARTED.
- **T507-008** — A missing report is treated as a negative event. **Статус:** NOT_STARTED.
- **T507-009** — A partial outcome is scored as complete. **Статус:** NOT_STARTED.
- **T507-010** — Two outcomes conflict for the same target. **Статус:** NOT_STARTED.
- **T507-011** — A revised measurement arrives after closure. **Статус:** NOT_STARTED.
- **T507-012** — A forecast has no compatible baseline. **Статус:** NOT_STARTED.

## G2 — Измерение и attribution

- **T507-013** — A defective sensor creates apparent model error. **Статус:** NOT_STARTED.
- **T507-014** — An evaluator rubric changes between forecast and outcome. **Статус:** NOT_STARTED.
- **T507-015** — A correct strategy is followed by a tool execution failure. **Статус:** NOT_STARTED.
- **T507-016** — A poor strategy happens to produce a successful result. **Статус:** NOT_STARTED.
- **T507-017** — An environmental regime changes during the episode. **Статус:** NOT_STARTED.
- **T507-018** — A result has several interacting causes. **Статус:** NOT_STARTED.
- **T507-019** — Feedback arrives after several intervening actions. **Статус:** NOT_STARTED.
- **T507-020** — The observed success is correlated with but not caused by the selected strategy. **Статус:** NOT_STARTED.
- **T507-021** — A counterfactual is asserted without an identified comparison. **Статус:** NOT_STARTED.
- **T507-022** — A source is repeated by several dependent reports. **Статус:** NOT_STARTED.
- **T507-023** — A human adjudicator disagrees with a model evaluator. **Статус:** NOT_STARTED.
- **T507-024** — A late outcome is linked to the wrong earlier action. **Статус:** NOT_STARTED.

## G3 — Типизированная calibration

- **T507-025** — Probabilities are well ranked but systematically overconfident. **Статус:** NOT_STARTED.
- **T507-026** — Average accuracy improves while calibration worsens. **Статус:** NOT_STARTED.
- **T507-027** — Brier score is used for an incompatible non-probabilistic target. **Статус:** NOT_STARTED.
- **T507-028** — An interval has correct coverage but uninformative width. **Статус:** NOT_STARTED.
- **T507-029** — A point forecast has low average error but severe tail misses. **Статус:** NOT_STARTED.
- **T507-030** — Confidence is calibrated but first-order accuracy is poor. **Статус:** NOT_STARTED.
- **T507-031** — EVC is scored using final task utility without isolating marginal computation value. **Статус:** NOT_STARTED.
- **T507-032** — CPU cost improves while RAM estimates degrade. **Статус:** NOT_STARTED.
- **T507-033** — VOI is conflated with entropy reduction. **Статус:** NOT_STARTED.
- **T507-034** — Task success is mistaken for learning acquisition. **Статус:** NOT_STARTED.
- **T507-035** — Acquisition is mistaken for retention and transfer. **Статус:** NOT_STARTED.
- **T507-036** — An aggregate score hides a critical subgroup regression. **Статус:** NOT_STARTED.

## G4 — Cohort and statistical adequacy

- **T507-037** — A cohort contains too few independent outcomes. **Статус:** NOT_STARTED.
- **T507-038** — Many records are near-duplicates from one source. **Статус:** NOT_STARTED.
- **T507-039** — The missing outcome rate differs across prediction bins. **Статус:** NOT_STARTED.
- **T507-040** — The sample excludes difficult failed episodes. **Статус:** NOT_STARTED.
- **T507-041** — A cohort combines incompatible task horizons. **Статус:** NOT_STARTED.
- **T507-042** — An old baseline is chosen after inspecting candidate outcomes. **Статус:** NOT_STARTED.
- **T507-043** — A temporal cohort includes future information. **Статус:** NOT_STARTED.
- **T507-044** — A rare critical subgroup has zero observed failures but tiny sample size. **Статус:** NOT_STARTED.
- **T507-045** — Censored outcomes are excluded without reporting. **Статус:** NOT_STARTED.
- **T507-046** — A change in task mix mimics improved calibration. **Статус:** NOT_STARTED.
- **T507-047** — A calibration profile is reused outside its validity domain. **Статус:** NOT_STARTED.
- **T507-048** — A metric is reported without uncertainty. **Статус:** NOT_STARTED.

## G5 — Evaluation leakage and evaluator

- **T507-049** — The same holdout guides many successive candidate choices. **Статус:** NOT_STARTED.
- **T507-050** — Leaderboard feedback is used as a tuning signal. **Статус:** NOT_STARTED.
- **T507-051** — Calibration data are reused to claim independent validation. **Статус:** NOT_STARTED.
- **T507-052** — The evaluator model changes during a comparison. **Статус:** NOT_STARTED.
- **T507-053** — The target system learns hidden rubric labels. **Статус:** NOT_STARTED.
- **T507-054** — A judge rewards verbosity rather than correctness. **Статус:** NOT_STARTED.
- **T507-055** — An evaluator is correlated with the target model. **Статус:** NOT_STARTED.
- **T507-056** — A rubric revision is compared as if unchanged. **Статус:** NOT_STARTED.
- **T507-057** — The same episode appears in train and test splits. **Статус:** NOT_STARTED.
- **T507-058** — Data preprocessing uses future labels. **Статус:** NOT_STARTED.
- **T507-059** — An outcome source has shared provenance across nominally independent sources. **Статус:** NOT_STARTED.
- **T507-060** — A holdout remains unseen but its scores leak adaptive information. **Статус:** NOT_STARTED.

## G6 — Owner handoffs and change governance

- **T507-061** — A confidence proposal is sent to AL-045 instead of AL-105. **Статус:** NOT_STARTED.
- **T507-062** — An EVC proposal bypasses AL-045. **Статус:** NOT_STARTED.
- **T507-063** — A model revision bypasses AL-095 review. **Статус:** NOT_STARTED.
- **T507-064** — A weight update bypasses AL-034 lifecycle. **Статус:** NOT_STARTED.
- **T507-065** — A learning trajectory is rewritten outside AL-214. **Статус:** NOT_STARTED.
- **T507-066** — A utility profile is changed without AL-032/427. **Статус:** NOT_STARTED.
- **T507-067** — A causal claim is accepted without AL-100/031. **Статус:** NOT_STARTED.
- **T507-068** — AL-507 attempts to update a calibration profile directly. **Статус:** NOT_STARTED.
- **T507-069** — A proposal has no rollback artifact. **Статус:** NOT_STARTED.
- **T507-070** — A candidate passes its tuning set but fails independent validation. **Статус:** NOT_STARTED.
- **T507-071** — A critical old capability regresses after a model update. **Статус:** NOT_STARTED.
- **T507-072** — An owner acknowledgement references a stale revision. **Статус:** NOT_STARTED.

## G7 — Продольный мониторинг и восстановление

- **T507-073** — Calibration degrades after a tool version change. **Статус:** NOT_STARTED.
- **T507-074** — A domain shift occurs while aggregate calibration stays stable. **Статус:** NOT_STARTED.
- **T507-075** — A delayed outcome arrives after a calibration packet was accepted. **Статус:** NOT_STARTED.
- **T507-076** — A checkpoint omits pending forecasts. **Статус:** NOT_STARTED.
- **T507-077** — A resumed run uses a stale evaluator version. **Статус:** NOT_STARTED.
- **T507-078** — A profile expiry is ignored. **Статус:** NOT_STARTED.
- **T507-079** — A model change and a data shift occur simultaneously. **Статус:** NOT_STARTED.
- **T507-080** — A late outcome invalidates a prior attribution assessment. **Статус:** NOT_STARTED.
- **T507-081** — A rollback is proposed without matching the deployed artifact. **Статус:** NOT_STARTED.
- **T507-082** — Historical forecasts are overwritten during recalibration. **Статус:** NOT_STARTED.
- **T507-083** — A restarted run resets the evaluation exposure ledger. **Статус:** NOT_STARTED.
- **T507-084** — A closed episode contains unresolved obligations. **Статус:** NOT_STARTED.

## G8 — Безопасность, audit and claims

- **T507-085** — A feedback record contains prompt injection instructing policy change. **Статус:** NOT_STARTED.
- **T507-086** — Sensitive content is copied into a broad cohort view. **Статус:** NOT_STARTED.
- **T507-087** — An unknown outcome is imputed as success. **Статус:** NOT_STARTED.
- **T507-088** — A neuroscience analogy is presented as proof of implemented learning. **Статус:** NOT_STARTED.
- **T507-089** — A documentary scenario is marked executed without evidence. **Статус:** NOT_STARTED.
- **T507-090** — A calibration score is claimed to prove causal understanding. **Статус:** NOT_STARTED.
- **T507-091** — An owner disagreement is averaged into one unsupported label. **Статус:** NOT_STARTED.
- **T507-092** — A model improvement claim omits sample size and uncertainty. **Статус:** NOT_STARTED.
- **T507-093** — A data license or consent restriction is ignored. **Статус:** NOT_STARTED.
- **T507-094** — A metric improvement conceals a safety regression. **Статус:** NOT_STARTED.
- **T507-095** — A calibration packet cannot reconstruct its forecast-outcome pairs. **Статус:** NOT_STARTED.
- **T507-096** — An unreviewed change is deployed after positive aggregate results. **Статус:** NOT_STARTED.

## Протокол будущей проверки

Для каждого сценария фиксировать: immutable forecast and revision; target type and semantics; issue time and horizon; baseline; owner and owner revision; model/strategy/tool/evaluator versions; execution episode; resource request, grant and actual consumption; outcome definition; observed/inferred/adjudicated source; measurement validity; exact target/scope match; missingness/censoring; provenance and source independence; discrepancy decomposition; candidate attribution classes; confounders and alternatives; causal identifiability; metric and baseline; cohort membership and split role; sample size and uncertainty; evaluator exposure; drift; owner-specific packet; acknowledgement; proposed change surface; independent validation; retention/regression evidence; approval; deployment/rollback owner; unresolved obligations and reopen trigger. Expected results must state both permitted transitions and forbidden owner-authority transfer.

## Метрики проверки

- exact/qualified/partial/invalid outcome matching accuracy;
- false failure from censoring and missing outcomes;
- measurement/evaluator/selection/execution/model/environment attribution confusion;
- unsupported causal-attribution rate;
- calibration and proper-score estimation error by target type;
- discrimination/resolution and interval coverage/width separation;
- confidence, EVC, VOI and per-resource cost calibration separation;
- cohort effective sample size and dependence detection;
- holdout exposure, adaptive reuse and leakage detection;
- evaluator version consistency and criterion contamination;
- drift detection and false recalibration trigger rates;
- owner handoff acknowledgement and stale revision rejection;
- independent validation and critical regression detection;
- post-update monitoring and rollback lineage completeness;
- unresolved obligation preservation and audit reconstruction.

Hard-gate bypass, fabricated outcome, hidden leakage, unauthorized promotion, false VERIFIED, false causal attribution, loss of provenance and unreviewed critical regression cannot be compensated by aggregate metrics.

## Ограничения

Все сценарии NOT_STARTED. Не запускались runtime, SQL, online data collection, model training, calibration fitting, benchmark execution, hardware, external actions, human/animal experiments, neural recordings/stimulation, CI или GitHub Actions. План не доказывает калибровку IThink или эффективность будущего обучения.