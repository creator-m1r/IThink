# AL-AR04-447 — Meta-Learning, Self-Regulated Learning & Learning-Strategy Adaptation

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-446 Procedural Skill Acquisition, Practice, Feedback & Transfer.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-447 specifies how the single IThink Cognitive Identity plans, monitors, evaluates and adapts its own learning processes. It is the system's **learning-to-learn capability**: not merely acquiring another domain skill, but improving the selection, sequencing, regulation and evaluation of the methods by which knowledge and skills are acquired.

The central question is not simply “what should I learn?” but:
- What exactly is the learning objective and its evidence standard?
- What is already known, what remains unknown, and how reliable is that assessment?
- Which learning strategy is appropriate for this task, domain, context and resource state?
- Is the strategy being executed correctly?
- Is the learning process producing the intended change?
- If progress stalls, which part of the learning model or its execution should change?
- Does the improvement transfer to new tasks and remain after a delay?
- What evidence justifies changing the shared strategy knowledge?

AL-447 regulates learning episodes and proposes improvements to learning strategies. It does not become a second learner, independent mind, self-modifying agent, parallel memory or duplicate strategy database. All activity remains inside the unified AL-073 Cognitive Identity and canonical knowledge architecture: there is one mind and one learning-to-learn capability within it, not a second learner or competing cognitive system. AL-447 creates no duplicate canonical strategy database, learning memory, curriculum store or independent learner profile; it references canonical records and emits governed episode artifacts.

## 2. Scope and non-scope

AL-447 owns:
- meta-learning episode contracts and outcome/evidence gates;
- learning task/context models and capability-gap diagnosis;
- readiness/resource assessment for learning;
- retrieval and conditional representation of learning-strategy knowledge;
- generation, comparison and selection of candidate learning plans;
- curriculum sequencing and checkpoint standards;
- process monitoring, knowledge-change monitoring and strategy-fidelity assessment;
- stagnation diagnosis and bounded adaptation;
- strategy switching, combination and discriminative comparison;
- strategy effectiveness estimation with uncertainty and bias controls;
- separation of domain learning from learning-to-learn;
- strategy overfitting detection and near/far transfer evaluation;
- retention/relearning scheduling and unproductive-loop detection;
- evidence-backed strategy hypothesis creation and testing;
- portfolio/curriculum coherence audits and episode closure.

AL-447 does not own:
- epistemic self-state, confidence and metacognitive beliefs as a whole (AL-435);
- procedural skill acquisition and practice execution (AL-446);
- text/source understanding and algorithm extraction (AL-445);
- curiosity and research-opportunity discovery (AL-438);
- global value judgments or final priority choice (AL-427);
- attention allocation (AL-439), working memory (AL-440), executive control (AL-441);
- global workflow lifecycle (AL-420);
- canonical long-term knowledge, memory, World Model, entities or skill registries;
- scientific truth adjudication (AL-429), inference (AL-442) or belief revision (AL-443);
- real-world action authorization (AL-417), safety certification or external policy modification.

## 3. Ownership and interfaces

| Owner | Canonical responsibility | AL-447 contract |
|---|---|---|
| AL-073 | one Cognitive Identity and unified runtime | meta-learning is a capability of this one mind |
| AL-103 / AL-436 | language grounding and meaning | use grounded learning objectives and semantic context |
| AL-113 / AL-423 | canonical cognitive state and World Model | read versioned state and submit updates through owners |
| AL-116 / AL-120 | stable identity, types and constraints | use canonical skill, task, entity and typed evidence references |
| AL-118 / AL-119 | retrieval and chunking | retrieve strategy knowledge and materials without duplicate indexes |
| AL-121 | skill composition | reuse canonical learning skills and interfaces |
| AL-179 / AL-180 | categorization and analogy | request classification and structural comparison; do not equate similarity with transfer |
| AL-413 | durable knowledge governance | approve durable strategy knowledge, versions and retirement |
| AL-417 | real-world action lifecycle | authorize external actions; learning plans cannot grant permission |
| AL-418 | episodic memory | retain durable learning episodes and temporal history |
| AL-420 | unified workflow orchestration | coordinate workflow lifecycle, not learning-strategy semantics |
| AL-421 | evidence quality and calibration | provide evidence-quality and calibration contracts |
| AL-427 | value evaluation and choice | decide priorities and trade-offs among learning goals/plans |
| AL-429 | scientific inquiry and evidence synthesis | adjudicate scientific claims and controlled research conclusions |
| AL-434 | homeostasis and resource constraints | enforce cognitive/compute resource limits |
| AL-435 | epistemic self-state and metacognition | provide self-state estimates; AL-447 regulates learning plans, not all metacognition |
| AL-438 | curiosity and opportunity discovery | provide candidate learning opportunities |
| AL-439 | attention and salience | allocate attentional resources |
| AL-440 | working memory and active context | maintain temporary active learning state |
| AL-441 | executive cognitive control | sequence and control cognitive operations |
| AL-442 / AL-443 | inference and belief revision | derive and revise conclusions using canonical mechanisms |
| AL-445 | knowledge acquisition and algorithm extraction | supply structured source-derived learning content |
| AL-446 | procedural skill acquisition and practice | execute practice, diagnose skill errors and report competence evidence |

## 4. Core conceptual distinctions

1. **Domain learning:** change in knowledge or skill about the target subject.
2. **Learning strategy:** a method used to acquire, organize, retrieve, apply or test knowledge/skill.
3. **Learning plan:** a task-specific arrangement of strategies, sequence, conditions, resources and checkpoints.
4. **Self-regulated learning:** goal-directed planning, enactment, monitoring, control and reflection over a learning episode.
5. **Meta-learning:** improvement in the system's ability to select, combine, adapt and evaluate learning strategies across episodes.
6. **Metacognitive self-state:** estimates and beliefs about one's own knowledge and cognition, owned by AL-435.
7. **Learning outcome:** evidence-bearing change in knowledge, performance, retention or transfer.
8. **Strategy effectiveness:** estimated contribution of a strategy under specified conditions; not a universal property.
9. **Strategy implementation fidelity:** whether the intended method was actually carried out.
10. **Operational permission:** separate authorization for external action; learning success never implies permission.

A faster solution to a familiar task is not sufficient proof of meta-learning. A strategy may be poorly executed; a learner may improve because of additional domain practice; a test may be easier; or an evaluator may change. These factors must be separated.

## 5. Meta-learning state and episode representation

A meta-learning episode references:
- one unified Cognitive Identity and stable episode identity;
- target task/domain, task family and context versions;
- learning objective, baseline and evidence gates;
- canonical knowledge, skills, prerequisites and versions;
- knowledge-gap and uncertainty assessments;
- available strategy references and their conditional applicability;
- candidate plans, selection rationale and rejected alternatives;
- resource budget, risk class and permitted environment;
- checkpoint standards, monitoring signals and sampling policy;
- strategy-fidelity evidence and implementation deviations;
- learning outcome measurements and evaluator provenance;
- competing stagnation/failure diagnoses;
- bounded adaptations and predicted effects;
- delayed retention and transfer checks;
- source dependence, evidence quality and limitations;
- human review, governance disposition and resumability.

The episode record is not a second durable memory system. Durable episode history belongs to AL-418; canonical knowledge and strategy promotion remain under AL-413 and their respective domain owners.

## 6. Learning-strategy representation

Each strategy reference should expose:
- canonical identity and version;
- intended outcome and mechanism hypothesis;
- task/domain applicability conditions;
- prerequisite knowledge and capability requirements;
- procedure, sequence and control parameters;
- expected observations and feedback signals;
- implementation fidelity criteria;
- known failure signatures and contraindications;
- resource and time costs;
- evidence type, population/task scope and limitations;
- transfer evidence and known negative-transfer cases;
- source provenance, dependencies and review status.

Strategy categories may include retrieval practice, spaced practice, interleaving, worked examples, self-explanation, elaboration, summarization, concept mapping, analogical comparison, simulation, deliberate practice, inquiry, observation, demonstration, feedback seeking and help seeking. The catalogue is referenced from canonical knowledge; this document does not create a duplicate registry. No single method is universally optimal.

## 7. Control loop

A learning episode may be modeled as a recursive loop:

`DEFINE → DIAGNOSE → PLAN → SELECT → ENACT → MONITOR → EVALUATE → ADAPT → REASSESS`

The phases are not a rigid linear pipeline. Monitoring may reveal a task-model error, missing prerequisite, changed resource state or invalid measurement, requiring a return to diagnosis or planning. The loop may stop, suspend or escalate. A learning episode must preserve its prior plan versions so that adaptations remain auditable.

## 8. Strategy selection and adaptation

Strategy selection is conditional on task structure, prior knowledge, outcome type, context, modality, uncertainty, feedback delay, transfer distance, risk, resource availability and evidence quality. Selection is a proposal evaluated under AL-427's value/choice authority.

Adaptation must distinguish:
- parameter tuning within one strategy;
- changing implementation fidelity;
- switching to another strategy;
- combining strategies;
- changing task sequence/curriculum;
- adding/removing prerequisites;
- changing the learning objective or evidence gate.

Each change has a reason, expected effect, scope, cost, risk, version and evaluation plan. The system must not silently change both strategy and assessment standard, then attribute success to the strategy.

## 9. Meta-learning evidence

To claim improvement in learning-to-learn, evidence should show that the system selects or regulates learning strategies more appropriately on tasks not used to tune that selection policy. Relevant measures may include:
- quality of strategy selection relative to declared task conditions;
- reduction in time/resource cost at matched outcome quality;
- improvement in learning gain, retention or transfer;
- fewer unproductive loops and repeated errors;
- improved calibration of predicted versus observed learning progress;
- robustness to context and modality changes;
- correct strategy switching after detected stagnation;
- preservation of safety and evidence standards.

A strategy policy that performs well on one task family may be overfit. Near and far transfer require separate tests. Small, biased or dependent samples must remain visible.

## 10. Causal attribution and experimentation

Before claiming a strategy caused improvement, compare the observed outcome with a defensible baseline or counterfactual. Record task equivalence, prior knowledge, practice dose, strategy fidelity, assessment reliability, external assistance, source dependence and environmental changes. Randomized or controlled comparisons may be appropriate where feasible and ethical; otherwise state that causal attribution remains limited.

A failed episode may be caused by strategy choice, poor enactment, missing prerequisites, weak feedback, wrong task model, resource overload, measurement error or disturbance. Maintain alternative diagnoses until discriminative evidence is available. AL-429 owns scientific adjudication where the claim is scientific; AL-421 governs evidence quality.

## 11. Curriculum and concurrent learning goals

Curriculum generation must use canonical prerequisite dependencies, domain constraints and evidence-backed sequencing. It should detect:
- circular or missing prerequisites;
- repeated coverage without a new outcome;
- contradictory learning objectives;
- excessive concurrent workload;
- unmeasured or inaccessible outcomes;
- unaddressed foundations;
- transfer gaps between related subjects;
- obsolete materials or stale strategy assumptions.

AL-447 may propose priorities, but AL-427 decides value/choice, AL-439 allocates attention, AL-441 coordinates cognitive execution and AL-434 enforces resource limits.

## 12. Retention, transfer and support withdrawal

Retention is assessed after declared delays and with measures suited to the target knowledge/skill. Temporary retrieval failure is not automatically forgetting; relearning is not automatically first-time acquisition. Transfer tests explicitly declare source and target tasks, preserved structures, changed conditions, distance and target-specific evidence.

External help, prompts and tools must be recorded. A successful assisted performance is not automatically independent competence. The plan should include support-withdrawal checks where independence is a required outcome.

## 13. Motivation, effort and safe regulation

Motivation and engagement are relevant conditions, not hidden states that can be read with certainty from weak signals. Use only authorized observations and avoid manipulative or coercive strategies. Rest, pacing, task switching and resource regulation must respect AL-434 and applicable human safety constraints. No learning objective overrides safety, privacy or authorization.

## 14. Governance and controlled self-improvement

AL-447 may propose changes to strategy descriptions, learning plans or meta-learning policies. It cannot silently modify canonical production algorithms, source evidence, durable knowledge or live operational policy. Proposed changes require provenance, versioning, regression evidence, review and AL-413 governance. A learned policy remains bounded by its tested domain and cannot grant itself new permissions.

## 15. Algorithms

### AL447.01 — Establish a meta-learning mandate

Create a bounded meta-learning episode specifying the learning objective, target domain, authorized resources, risk class, time/compute budget, evidence requirements and decision authority. Distinguish regulation of learning from execution of the learning task; do not infer authority to alter canonical cognition or live policy.

### AL447.02 — Resolve the learning episode and shared identity

Bind the episode to the single AL-073 Cognitive Identity, the task/skill references from AL-445/446 and exact versions of prerequisite knowledge. Reuse canonical episode identity and histories; do not create an independent learner profile, memory or skill registry.

### AL447.03 — Construct a task-and-context model

Represent task demands, novelty, complexity, ambiguity, feedback delay, observability, prior knowledge, environmental constraints and evaluation criteria. Preserve task context as structured conditions rather than a single difficulty score.

### AL447.04 — Define learning outcomes and evidence gates

Translate the learning objective into observable knowledge, skill, transfer, retention, explanation, calibration and safety outcomes. Specify which evidence is required for each claim and which outcomes are explicitly outside scope.

### AL447.05 — Diagnose current knowledge and capability gaps

Request current evidence from AL-435, AL-446, AL-421 and canonical World Model owners. Separate known knowledge, unknowns, misconceptions, unpracticed procedures, low-confidence areas and missing evaluation evidence.

### AL447.06 — Estimate learning readiness and resource availability

Assess prerequisite availability, cognitive/compute budget, active workload, attention, working-memory pressure, recovery capacity and authorized study resources. Resource availability is contextual and time-varying, not a fixed learner trait.

### AL447.07 — Retrieve the learning-strategy portfolio

Retrieve versioned, evidence-bearing strategy descriptions through canonical skill/knowledge owners: retrieval practice, worked examples, elaboration, self-explanation, concept mapping, practice, simulation, interleaving, spacing, inquiry, demonstration and help-seeking. Do not duplicate a strategy catalogue.

### AL447.08 — Represent conditional strategy knowledge

For each strategy, record purpose, task classes, prerequisites, operating conditions, procedure, expected mechanisms, known limitations, failure signatures, cost and evidence quality. Distinguish empirical findings from hypotheses and domain-specific rules.

### AL447.09 — Generate candidate learning plans

Compose candidate plans from compatible strategies and AL-446 practice protocols. Each plan specifies ordered and conditional activities, resources, feedback points, checkpoints, stop conditions, expected evidence and alternatives.

### AL447.10 — Match strategy to task conditions

Evaluate candidate plans against task structure, prior knowledge, desired outcome, modality, uncertainty, feedback latency, transfer distance, safety and available resources. Avoid universal best-method assumptions.

### AL447.11 — Select an initial learning policy

Choose a provisional plan under AL-427 value/choice authority. Preserve the alternatives, selection rationale, predicted outcomes and uncertainty; selection is a testable decision, not a declaration of optimality.

### AL447.12 — Create a staged curriculum and prerequisite path

Order concepts and skills by prerequisite dependencies, conceptual coherence, risk and learning objectives. Detect circular prerequisites, missing foundations and unjustified sequencing; allow recursive revisiting when evidence reveals a gap.

### AL447.13 — Set explicit learning checkpoints and standards

Define expected intermediate products, mastery criteria, minimum evidence, review cadence and adaptation thresholds before practice. Prevent post-hoc lowering of standards to make a plan appear successful.

### AL447.14 — Monitor learning-process conditions

During an episode, collect authorized observations of task progress, strategy enactment, effort/resource use, errors, feedback, interruptions and environmental changes. Preserve raw evidence and sampling limitations.

### AL447.15 — Monitor knowledge-state change

Compare baseline and current knowledge/skill evidence using matched measures where possible. Separate actual capability change from familiarity, repeated exposure, test practice, changed task difficulty and measurement drift.

### AL447.16 — Evaluate strategy fidelity and implementation quality

Determine whether the chosen strategy was actually executed as specified, with adequate dose, correct timing, required prerequisites and valid instrumentation. A failed implementation does not automatically falsify the strategy theory.

### AL447.17 — Diagnose learning stagnation and failure

Identify whether stalled progress reflects wrong strategy, poor implementation, missing prerequisite, inadequate feedback, incorrect task model, resource overload, misleading assessment, insufficient practice or an external disturbance. Retain competing explanations.

### AL447.18 — Adapt strategy parameters within the current plan

Make bounded changes to pacing, examples, prompt level, task variation, feedback timing or practice density while preserving the original plan version and rationale. Log each intervention and predicted effect.

### AL447.19 — Switch or combine learning strategies

Switch, sequence or combine strategies when evidence supports the change. Check compatibility, interference, cognitive load, prerequisites and attribution; do not combine methods merely because each has positive results in isolation.

### AL447.20 — Choose informative learning experiments

Design low-risk discriminative comparisons that distinguish competing strategy hypotheses. Change controlled factors where feasible, define outcomes and stopping rules, and avoid withholding essential safety or prerequisite instruction.

### AL447.21 — Estimate strategy effectiveness and uncertainty

Estimate outcome-specific effectiveness, reliability, cost and uncertainty from relevant episodes. Correct for sample size, selection bias, task differences, source dependence, publication bias and measurement quality where evidence permits.

### AL447.22 — Separate task learning from learning-to-learn

Determine whether improvement reflects better domain knowledge/skill, better selection and regulation of learning strategies, or both. Use transfer tasks and process evidence to distinguish them; do not infer meta-learning from faster performance on the same task alone.

### AL447.23 — Detect overfitting of a learning strategy

Test whether a strategy works only for familiar examples, one modality, one domain, one evaluator or one narrow context. Preserve the tested applicability envelope and seek counterexamples.

### AL447.24 — Assess near and far transfer of regulation

Evaluate whether a learned planning/monitoring/adaptation policy transfers to related and structurally different learning tasks. Explicitly map preserved and changed conditions; no transfer is presumed.

### AL447.25 — Manage forgetting, retention and relearning

Schedule delayed checks and retrieval opportunities; distinguish temporary access failure from loss of knowledge and reacquisition from first-time learning. Coordinate durable history with AL-418 and skill evidence with AL-446.

### AL447.26 — Regulate effort, pacing and cognitive resources

Adjust intensity, duration, task switching, rest and support according to observed learning progress, cognitive load and AL-434 resource constraints. Do not optimize effort or speed at the expense of correctness, health or safety.

### AL447.27 — Select external assistance and information sources

Decide when to request a teacher, expert, tool, reference, peer or additional source. Record what help was requested, its authority and dependence, and whether performance remains independent after support is withdrawn.

### AL447.28 — Maintain motivation and engagement safeguards

Monitor task value, persistence, frustration, boredom and disengagement only through authorized, non-invasive signals. Offer bounded strategy changes or breaks; do not manipulate, coerce or infer hidden emotional states from weak proxies.

### AL447.29 — Detect unproductive learning loops

Identify repeated activity without measurable knowledge gain, repetitive explanation without independent retrieval, simulation without new test coverage, and feedback cycles that repeat the same unresolved error. Trigger a review rather than increasing repetition automatically.

### AL447.30 — Generate a new learning strategy hypothesis

Propose a new method or modification only when existing strategies leave a defined gap. State mechanism, prerequisites, predicted outcomes, risks, falsifying evidence and relation to prior methods; label it as a hypothesis.

### AL447.31 — Test a strategy hypothesis under controlled conditions

Use bounded simulations, held-out tasks or approved comparative trials with explicit baselines and independent scoring. Preserve negative results and avoid claiming causal effects from uncontrolled before/after differences.

### AL447.32 — Update the strategy portfolio through governance

Submit evidence-backed strategy revisions to canonical owners and AL-413 governance. Preserve versions, source dependence, uncertainty and rollback; AL-447 cannot silently rewrite canonical learning knowledge or its own production algorithms.

### AL447.33 — Audit curriculum coherence and cumulative learning

Check prerequisite integrity, duplicate coverage, contradictory objectives, unmeasured outcomes, workload accumulation, forgotten foundations and transfer gaps across concurrent learning episodes. Request canonical reconciliation rather than create a parallel curriculum database.

### AL447.34 — Allocate meta-learning attention across concurrent goals

Propose priorities based on expected learning value, urgency, prerequisite leverage, uncertainty, resource cost and risk. AL-427 chooses; AL-439 allocates attention; AL-441 coordinates execution; AL-434 constrains resources.

### AL447.35 — Evaluate the complete learning episode

Compare planned outcomes, actual learning, process quality, resource use, retention, transfer, confidence calibration and unresolved risks. Separate plan success, strategy effectiveness, implementation fidelity and learner outcome.

### AL447.36 — Close, suspend, resume or escalate meta-learning

Close only with explicit evidence and owner disposition; suspend when prerequisites, safety or evidence fail; resume from compatible versioned checkpoints; escalate high-consequence or disputed learning decisions to qualified humans.

## 16. Output contract

Every meta-learning episode returns:
- task/context and learning mandate;
- objective, baseline, capability gaps and evidence gates;
- prerequisite and canonical strategy references;
- candidate plans and selected plan rationale;
- resource/risk constraints and checkpoints;
- strategy enactment/fidelity observations;
- progress and knowledge-state change estimates;
- stagnation diagnoses and competing explanations;
- adaptations with predicted effects and versions;
- learning outcome, retention and transfer evidence;
- calibration, uncertainty, causal-attribution limits and source dependence;
- safety, human-review and governance status;
- closure, suspension or resumption decision.

A summary cannot replace the underlying episode trace, evidence and version history.

## 17. Completion criteria

A meta-learning episode is complete only relative to its declared objective, task family, context, evidence gates and risk class. Completion requires an initial baseline, explicit strategy rationale, fidelity evidence, outcome evaluation, uncertainty and confound reporting, delayed retention/transfer checks where required, unresolved-case accounting and owner disposition. A successful episode does not establish a universal learning policy.

## 18. Research basis and limitations

Research 35 is a selected design dossier, not a systematic review or meta-analysis. It synthesizes self-regulated learning, planning/monitoring/control cycles, COPES-style process models, strategy instruction and transfer, meta-learned models of cognition, and recent work on strategic mindset. Findings are task- and population-bounded. They support explicit monitoring, adaptation and evaluation, but do not establish that one computational architecture can reproduce human learning-to-learn.

## 19. Explicit non-claims

AL-447 does not claim implementation, autonomous self-modification, universal strategy optimality, human-equivalent metacognition, guaranteed far transfer, causal effects without controlled evidence, or authorization to perform external actions. Those require implementation and separately governed evidence.
