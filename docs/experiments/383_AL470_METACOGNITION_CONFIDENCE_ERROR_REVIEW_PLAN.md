# EXP-383 — План исследовательской проверки AL-470

**Статус:** NOT_STARTED. **Тип:** документальный обзор и архитектурная проверка; эмпирическое исследование не выполнялось.  
**Пакет:** AL-AR04-470; 36 алгоритмов, 78 инвариантов, 10 read-only проекций.

## Цель

Проверить, насколько источники и методы позволяют различать first-order performance, second-order confidence, calibration, sensitivity, bias, error awareness, metric error monitoring, confidence updating и evaluator quality; проверить, что нейронаучные интерпретации не преувеличены и существующие архитектурные владельцы не дублируются.

## Правила

1. Все 96 сценариев изначально NOT_STARTED; план не означает выполнения.
2. Для каждого случая записывать источник, выборку, популяцию/вид, задачу, ground-truth criterion, first-order measure, second-order measure, scale, temporal position, feedback, метод, причинный статус, статистическую неопределённость и ограничения.
3. Не смешивать mean confidence, calibration, sensitivity, bias, accuracy и metacognitive efficiency.
4. Не выводить субъективное осознание из neural activation или отсутствия отчёта.
5. Не проводить человеческие/животные эксперименты, нейрозаписи, стимуляции или клинические процедуры.
6. Не запускать CI/GitHub Actions.

## Сценарии — 96 (8 групп × 12)

### G1 — Constructs, measurement levels and confidence binding

- **T383-001** — A system reports confidence without identifying the proposition being rated. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-002** — The same confidence score refers to two different task revisions. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-003** — Ordinal confidence scale is compared with a probability scale. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-004** — High mean confidence occurs with poor calibration. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-005** — Confidence discriminates correct from incorrect answers but is globally overconfident. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-006** — Confidence is calibrated but does not discriminate within a task. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-007** — A metric changes after binning or class imbalance. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-008** — Metacognitive efficiency is compared across incompatible first-order performances. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-009** — A confidence report is missing selectively after difficult trials. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-010** — A verbal certainty label is incorrectly treated as a calibrated probability. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-011** — A study reports accuracy but no second-order measure. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-012** — A composite confidence score hides separate evidence dimensions. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.

### G2 — Calibration, sensitivity, bias and metric validity

- **T383-013** — Confidence bins have unequal sample sizes and wide uncertainty. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-014** — Calibration is good in one domain and poor in another. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-015** — A model is well-ranked but systematically overconfident. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-016** — An estimator assumes equal variance without checking it. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-017** — A response criterion shifts while sensitivity remains stable. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-018** — A measure confounds metacognitive bias with sensitivity. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-019** — A task has ceiling performance and distorted meta-d prime. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-020** — A metric error is reduced to correct/incorrect. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-021** — A confidence interval is omitted from a small sample. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-022** — An evaluation set is used to tune and report calibration without separation. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-023** — The reference class changes over time. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-024** — A calibration curve is extrapolated outside observed confidence range. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.

### G3 — Error awareness, timing and feedback

- **T383-025** — A participant makes an error but does not report it. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-026** — An error report occurs without an objective error. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-027** — Error awareness occurs only after external feedback. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-028** — Detection latency is slower than opportunity for correction. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-029** — A continuous response has signed error but only absolute error is analyzed. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-030** — A participant detects magnitude but not direction. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-031** — A post-error confidence drop is mistaken for improved accuracy. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-032** — Feedback is unreliable but confidence updates strongly. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-033** — Confidence updates in the direction of an arbitrary cue. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-034** — A non-informative prediction biases choice and confidence. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-035** — A retrospective report is treated as online monitoring. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-036** — An EEG component is called conscious error awareness without convergent evidence. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.

### G4 — Memory, reasoning, source and evidence confidence

- **T383-037** — Feeling of knowing predicts confidence but not later recall. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-038** — Judgment of learning is confused with recall confidence. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-039** — A fluent explanation is confident but contains unsupported inference. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-040** — Confidence in a source is transferred to every extracted claim. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-041** — Two papers share the same dataset and are counted as independent. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-042** — A chain of premises has one weak unverified step. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-043** — Confidence in conclusion hides uncertainty in a premise. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-044** — A familiar term is mistaken for understood concept. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-045** — A tool-assisted answer is treated as unaided competence. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-046** — Source revision changed but confidence record points to latest implicitly. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-047** — Two conflicting claims are averaged into one score. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-048** — A confidence estimate is detached from the evidence snapshot. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.

### G5 — Uncertainty, ignorance, monitoring and control

- **T383-049** — A known unknown is mislabeled unavailable. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-050** — An unassessed region is treated as evidence of ignorance detection. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-051** — A monitoring signal exists but no control action is authorized. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-052** — A low-confidence low-risk task is needlessly abstained from. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-053** — A high-confidence high-impact claim bypasses policy review. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-054** — A recheck trigger duplicates AL-468 search ownership. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-055** — A monitoring event changes executive operation order directly. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-056** — An evaluator cannot access ground truth. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-057** — Self-assessment is used as independent evaluator validation. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-058** — Unknown unknowns are claimed to be exhaustively mapped. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-059** — A confidence change is treated as a goal-priority change. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-060** — An abstention threshold is generalized across domains. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.

### G6 — Neural signals, methods and causal interpretation

- **T383-061** — ERN/Ne is interpreted as a direct measure of awareness. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-062** — Pe is interpreted without task timing and report requirements. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-063** — Prefrontal activation is treated as one unitary metacognition module. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-064** — Anterior insula activation is labeled unique confidence signal. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-065** — Cingulate activation is labeled error-specific despite conflict demands. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-066** — Striatal confidence-related activity is confused with value coding. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-067** — fMRI correlation is described as causal localization. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-068** — Lesion evidence is generalized beyond the tested task. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-069** — Stimulation effects are interpreted without off-target limitations. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-070** — An EEG effect is compared across incompatible preprocessing pipelines. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-071** — A neural marker is treated as a universal confidence meter. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-072** — Alternative neural functions are omitted from the interpretation. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.

### G7 — Cross-domain, cross-species and longitudinal limits

- **T383-073** — Animal uncertainty behavior is described as human-like introspection. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-074** — Human verbal confidence is treated as transparent access to cognition. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-075** — A cross-modal error signal is generalized to all domains. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-076** — A calibration result is transferred to a new population without validation. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-077** — A small sample is generalized to individual-level prediction. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-078** — A longitudinal change is inferred from cross-sectional data. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-079** — A domain shift changes outcome base rates and calibration. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-080** — A monitoring process is assumed to operate at one timescale. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-081** — A retrospective confidence judgment is compared with online confidence. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-082** — A neural finding is generalized from one species without task equivalence. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-083** — A confidence model drifts as task difficulty changes. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-084** — A study's negative result is omitted from synthesis. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.

### G8 — Architecture ownership, safety and evidence synthesis

- **T383-085** — AL-470 creates a second epistemic registry beside AL-435. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-086** — AL-470 implements a second confidence estimator beside AL-105. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-087** — AL-470 duplicates uncertainty ownership from AL-107. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-088** — AL-470 starts a new provenance graph. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-089** — AL-470 takes over inquiry from AL-106/429. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-090** — AL-470 changes goals instead of handing off to AL-427. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-091** — AL-470 schedules cognitive operations instead of AL-441. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-092** — A read-only projection mutates canonical claim state. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-093** — Confidence is used to bypass AL-417 authorization. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-094** — A monitoring signal triggers an external action without permission. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-095** — A documentary review is described as an empirical experiment. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.
- **T383-096** — A structural check is described as validation of consciousness. **Проверка:** сохранить операционализацию, объективный критерий, first/second-order measures, метод, альтернативы, архитектурного владельца и доказательство; статус `NOT_STARTED`.

## Критерии приёмки

- 96 уникальных ID T383-001–T383-096, ровно 8 групп по 12.
- Каждый сценарий остаётся NOT_STARTED до фактического выполнения.
- Источники и алгоритмы имеют взаимные ссылки.
- Не создаются новые владельцы confidence, epistemic self-model, uncertainty, inquiry, executive control, memory, provenance или World Model.
- Никакой вывод о субъективном опыте искусственной системы не делается на основании функциональной аналогии.
