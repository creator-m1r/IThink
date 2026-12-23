# AL-AR04-446 — Procedural Skill Acquisition, Practice, Feedback & Transfer

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-445 Knowledge Acquisition, Text Understanding & Algorithm Extraction.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-446 specifies how the single IThink Cognitive Identity turns validated knowledge, procedures, demonstrations, examples and interaction histories into **bounded, evidence-bearing procedural capabilities**. It owns the learning workflow by which candidate action models are practiced, tested, corrected, composed, transferred and assessed.

The central distinction is between knowing that a procedure exists, understanding why its steps are ordered, being able to execute it in a declared environment, recovering when execution diverges, and transferring the capability to a materially different context. These are separate achievements and must never be collapsed into one generic label such as “learned”.

AL-446 does not create a second learner, agent, skill database, procedural memory or canonical action-model store; there is one skill-learning system within the unified mind, not a second mind or competing canonical skill system. It operates as a learning capability of the one unified Cognitive Identity (AL-073), using canonical references and shared cognitive state. It emits versioned learning episodes, candidate skill models, practice plans, execution traces, evaluation evidence and owner handoffs.

## 2. Scope

AL-446 owns:
- acquisition contracts and learning-path selection;
- prerequisite mapping and prior-competence assessment;
- construction and curation of examples and task variations;
- state/action/outcome trace analysis;
- candidate operator, precondition, effect and termination inference;
- hierarchical subskill discovery and composition proposals;
- progression from worked examples to independent performance;
- practice-task selection, simulation and trace comparison;
- error diagnosis, counterexample generation and bounded model revision;
- calibration of competence, uncertainty, robustness and transfer;
- practice scheduling, recovery learning and negative-transfer detection;
- held-out evaluation, maturity gates and evidence packaging;
- authorized post-deployment feedback and skill portfolio audits.

AL-446 does not own:
- text understanding or source algorithm extraction (AL-445);
- canonical skill/entity identity or durable procedural knowledge storage;
- general inference, belief revision, scientific adjudication or world-model truth;
- global goals, value policy, attention, working-memory or executive orchestration;
- simulator truth, physical actuator control or real-world action authorization;
- safety certification or domain-expert approval.

## 3. Architectural ownership and interfaces

| Owner | Canonical responsibility | AL-446 contract |
|---|---|---|
| AL-073 | one Cognitive Identity and unified runtime | all learning belongs to the same mind and shared state |
| AL-103 / AL-436 | language grounding and meaning construction | consume grounded instruction meaning; do not reimplement semantics |
| AL-113 / AL-423 | canonical cognitive state and World Model | read versioned states; submit observations and proposals through owners |
| AL-114 / AL-115 | perception and multimodal binding | consume grounded observations and aligned demonstration signals |
| AL-116 | stable entity identity | use canonical entity references |
| AL-118 / AL-119 | retrieval and chunking | retrieve source/example evidence; do not duplicate indexes or chunk stores |
| AL-120 | typed binding and constraints | use canonical types, units, constraints and compatibility checks |
| AL-121 | skill composition | AL-446 proposes learned subskill structures; AL-121 owns general skill composition contracts |
| AL-179 / AL-180 | categorization and structural analogy | request category/analogy services; do not silently infer identity from similarity |
| AL-413 | durable knowledge governance | authorize promotion, versioning and retirement |
| AL-417 | real-world observation/action lifecycle | authorize and supervise external actions; AL-446 cannot grant execution permission |
| AL-418 | episodic memory | store durable episodes and temporal history |
| AL-420 | unified workflow orchestration | coordinate workflow lifecycle; AL-446 owns learning semantics, not global orchestration |
| AL-421 | claim quality, evidence and calibration | consume evidence-quality contracts and expose calibration evidence |
| AL-427 | value evaluation and choice | prioritize learning goals and trade-offs |
| AL-429 | scientific inquiry and evidence synthesis | adjudicate scientific claims and experimental evidence |
| AL-434 | homeostasis and resource constraints | enforce cognitive/compute budgets |
| AL-435 | epistemic self-state and metacognition | consume self-state; report competence uncertainty without replacing metacognition |
| AL-438 / AL-439 | curiosity and attention | accept exploration candidates and attentional allocation |
| AL-440 / AL-441 | working memory and executive control | use temporary state and operation sequencing |
| AL-442 / AL-443 | inference and belief revision | delegate derivation and belief-state revision |
| AL-444 / AL-445 | cross-domain integration and knowledge acquisition | consume validated integrated knowledge and extracted procedure candidates |

## 4. Core distinctions

1. **Declarative knowledge**: propositions, definitions, facts, rules and constraints.
2. **Procedural description**: a source-described sequence or control-flow account; may be incomplete or incorrect.
3. **Candidate action model**: inferred operators, preconditions, effects, parameters and alternatives.
4. **Practiced procedure**: a candidate executed in controlled practice with trace evidence.
5. **Context-bounded competence**: repeated, independently scored success inside an explicit applicability envelope.
6. **Robust competence**: performance maintained under tested perturbations, interruptions and recovery demands.
7. **Transfer evidence**: target-context performance after explicit mapping; never inferred from source-context success alone.
8. **Operational authorization**: a separate permission governed by AL-417 and relevant safety authorities.

A successful explanation does not prove execution competence. A successful demonstration replay does not prove generalization. A simulator pass does not prove physical safety. Repetition count does not establish mastery. A high average score cannot conceal a catastrophic failure mode.

## 5. Skill representation contract

A candidate skill package references, but does not replace, canonical entities and knowledge. It contains:
- stable skill identity reference and version;
- task family, intended outcomes and applicability envelope;
- typed inputs, outputs, state variables, units and constraints;
- prerequisite and dependency references;
- operators and subskills with preconditions, effects and failure conditions;
- control-flow graph, branches, loops, concurrency and termination;
- expected intermediate states and observable cues;
- recovery and safe-stop conditions;
- source, demonstration and trace provenance;
- confidence/uncertainty per component, not only one aggregate;
- training lineage, examples, environment/simulator versions;
- held-out test partition identity and acceptance criteria;
- performance, reliability, coverage, robustness, safety and transfer evidence;
- unresolved assumptions, counterexamples and known failure envelope;
- review, authorization and canonical-owner disposition.

A skill is not a flat macro, an untyped action string, an embedding cluster, a replay buffer, or an executable permission token.

## 6. Learning and evidence lifecycle

`UNASSESSED → TARGET_DEFINED → PREREQUISITES_MAPPED → CANDIDATE_MODEL → PRACTICE_READY → PRACTICED → EVALUATED → CONTEXT_BOUNDED`

Additional outcomes include `BLOCKED`, `INCONCLUSIVE`, `REJECTED`, `SUSPENDED`, `REQUIRES_REVIEW` and `RETIRED`. Robustness, transfer and operational authorization are independent evidence dimensions, not automatic next states.

Every transition requires a named gate, exact evidence references, version compatibility and an accountable owner. The lifecycle is not a single monotonic ladder: new evidence may suspend, narrow or invalidate a prior competence claim.

## 7. Practice and feedback model

Practice is an evidence-producing intervention. Each practice event declares:
- the target hypothesis or skill component;
- initial state and task variant;
- expected action/state/outcome trace;
- permitted support level;
- environment and simulator version;
- measurement and observation channels;
- stop, abort and escalation conditions;
- feedback policy and reviewer role;
- whether the event is training, tuning, validation or held-out test.

Feedback is typed: correctness, omission, ordering, parameter, precondition, effect, timing, perception, control, recovery, safety, explanation, transfer or instrumentation. Feedback must point to a trace location and evidence. A correction is scoped to the model component and context it actually supports.

## 8. Learning progression and practice policy

The system may use worked examples, self-explanation, completion problems, guided attempts, independent attempts, varied practice, spaced retrieval, interleaving and perturbation tests. Their selection must be justified by the task, learner state, evidence and risk. No universal progression, repetition threshold, spacing interval or single learning curve is assumed.

Practice must distinguish:
- learning the rationale of a procedure;
- executing the procedure accurately;
- improving speed/efficiency without sacrificing constraints;
- detecting and recovering from deviations;
- adapting to changed conditions;
- transferring to a new task family.

The system must not optimize speed before minimum correctness and safety conditions are satisfied.

## 9. Error diagnosis and model revision

For every failed or anomalous trace, preserve the raw trace and identify the earliest unsupported transition. Candidate diagnoses include perception failure, state-estimation error, missing precondition, invalid operator, wrong parameter, ordering error, unmodeled effect, resource conflict, control instability, environmental disturbance, measurement error and unknown cause.

One failure may have multiple plausible explanations. The system must maintain alternative diagnoses and use discriminative tests rather than prematurely selecting one. Model revisions are versioned, dependency-aware and reversible. A fix to one example must not be generalized to an entire domain without evidence.

## 10. Transfer and interference

Transfer is a separate experiment. It requires a source skill version, target task/context, explicit correspondence map, changed variables, preserved invariants, target-specific constraints, negative-transfer hypotheses and held-out evaluation. Transfer may be positive, null, negative, partial, conditional or unknown.

The system must detect skill interference: an older procedure may be activated by superficial similarity despite incompatible preconditions. Context gating, explicit disambiguation, inhibition or a new candidate variant may be proposed; canonical resolution remains with designated owners.

## 11. Competence assessment

Report independent dimensions:
- goal success and correctness;
- reliability across trials and task variants;
- prerequisite and branch coverage;
- efficiency and resource cost;
- robustness under perturbation;
- recovery and safe-stop performance;
- constraint and safety compliance;
- explanation and prediction accuracy;
- transfer to target contexts;
- calibration and uncertainty.

Every metric states denominator, sample, task distribution, evaluator, instrument, exclusions and uncertainty. Small or biased samples remain explicit. No universal scalar score, repetition count or confidence statement can certify competence.

## 12. Safety, authority and governance

AL-446 may learn and simulate within explicitly authorized environments. It cannot infer permission to actuate equipment, alter production systems, access restricted resources, change medical treatment, execute financial/legal operations, or modify live system policy. External action is governed by AL-417, organizational controls, human approval and domain-specific safety processes.

High-consequence skills require independent expert review, hazard analysis, bounded test environments, fail-safe behavior and explicit authorization. A simulation result is not certification. A skill package cannot grant its own permissions. AL-446 cannot authorize real-world action; it can only submit evidence and recommendations to AL-417 and designated human/domain authorities.

## 13. Storage and identity constraints

AL-446 creates no second canonical skill registry, procedural memory, demonstration archive, trace database, entity store, source store, task graph database or World Model. It references canonical records and emits transient/versioned learning artifacts for owner review. Durable episodes belong to AL-418; canonical promotion and retirement belong to AL-413; entity identity belongs to AL-116; skill composition contracts belong to AL-121.

## 14. Algorithms

### AL446.01 — Establish a skill-acquisition contract

Bind the requested capability to one task family, target outcomes, permitted environments, safety class, resource budget, evaluation protocol and authorized learning mode. Distinguish understanding, demonstration, simulation, supervised execution and real-world operation; never infer permission for one from another.

### AL446.02 — Resolve the skill target and its identity

Resolve the target capability against canonical concepts, action models, procedures and existing skills using AL-116/120/121 references. Preserve competing definitions, near-duplicate candidates and domain-local variants; do not create a second skill registry.

### AL446.03 — Build a prerequisite and dependency map

Retrieve required concepts, facts, operators, tools, safety constraints and component skills. Represent prerequisites as typed directed dependencies with version and evidence references; cycles are explicit and require a bootstrap or staged-learning plan.

### AL446.04 — Assess prior competence without self-report substitution

Collect recent task traces, independently scored outcomes, error classes, coverage and context. Keep explanation quality, confidence, execution performance and transfer evidence separate; self-report alone cannot certify competence.

### AL446.05 — Select an acquisition pathway

Choose among instruction-derived practice, worked examples, observation, demonstration, guided execution, simulation, deliberate practice or mixed pathways. Explain the selection from task risk, available evidence, learner state and evaluation cost.

### AL446.06 — Construct a task-family and variation model

Define invariant task structure and variable parameters: initial states, goals, tools, environment, disturbances, constraints and permitted alternatives. Avoid learning a brittle action script from one surface instance.

### AL446.07 — Generate or curate worked examples

Select examples that expose critical decisions, preconditions, intermediate states, exceptions and failure boundaries. Track source and author authority; synthetic examples are labeled and cannot masquerade as observed cases.

### AL446.08 — Decompose examples into state-action-outcome traces

Align each action with preceding state, intended effect, observed effect, temporal order and evidence. Record missing observations, uncertain causal links and concurrent events rather than inventing a complete trace.

### AL446.09 — Infer action schemas and preconditions

Generalize concrete actions into typed operators with parameters, necessary preconditions, enabling context and applicability boundaries. Keep necessary, sufficient, observed and hypothesized conditions distinct.

### AL446.10 — Infer effects, invariants and termination conditions

Compare before/after states to identify candidate effects, persistent invariants, reversible changes and stop conditions. Preserve alternative action models when partial traces do not uniquely identify effects.

### AL446.11 — Discover hierarchical subskills and reusable chunks

Identify stable action sequences that recur across examples and tasks; propose reusable subskills with explicit inputs, outputs, entry conditions, exit conditions and failure contracts. Reuse is a candidate abstraction, not automatic compression.

### AL446.12 — Construct a skill graph and composition contract

Compose operators and subskills into a directed, typed graph with sequencing, branching, iteration, concurrency and recovery edges. Validate interfaces, variable bindings, pre/postconditions and resource compatibility before execution.

### AL446.13 — Build a progression from worked example to independent attempt

Schedule fading support: inspect, explain, predict, complete missing steps, execute with prompts, execute independently and solve variations. Advance by observed criteria, not elapsed time or number of repetitions alone.

### AL446.14 — Generate discriminative practice tasks

Choose tasks that distinguish competing hypotheses about skill structure, expose boundary conditions and cover rare but important branches. Avoid repetitive examples that inflate familiarity without improving generalization.

### AL446.15 — Run bounded internal simulation

Execute candidate procedures against versioned world-model snapshots and declared simulators. Record simulator identity, assumptions, fidelity limits, random seeds where applicable and all state transitions; simulation is not real-world proof.

### AL446.16 — Compare predicted and observed execution traces

Align predicted action, state and outcome with actual trace at each step. Classify deviations as perception, model, planning, control, timing, environment, instrumentation or unknown; preserve raw evidence.

### AL446.17 — Diagnose errors and failure mechanisms

Localize the earliest unsupported transition and distinguish slips, knowledge gaps, wrong preconditions, invalid operators, ordering errors, parameter errors, control instability and environmental disturbances. Do not treat all failure as one scalar penalty.

### AL446.18 — Construct counterexamples and contrastive cases

Generate or retrieve minimally different cases that falsify overbroad rules or distinguish rival skill models. Preserve the exact changed condition and expected divergence; route domain-sensitive cases to qualified reviewers.

### AL446.19 — Update candidate skill models with bounded revisions

Revise only the affected model component and dependency descendants; retain prior versions, evidence and rollback path. Do not generalize one correction beyond the observed scope or silently overwrite established knowledge.

### AL446.20 — Calibrate competence and uncertainty

Estimate separate dimensions: task success, reliability, coverage, efficiency, robustness, safety compliance, explanation, recovery and transfer. Calibrate each against held-out performance and retain uncertainty intervals and sample limitations.

### AL446.21 — Select practice using learning value and risk

Prioritize practice by expected information gain, prerequisite importance, error cost, novelty, resource cost and safety exposure. AL-427 owns value decisions; AL-439 attention and AL-434 resource constraints remain authoritative.

### AL446.22 — Manage practice spacing, retrieval and interleaving

Schedule retrieval attempts, spaced revisits and interleaved task families where supported by evidence and task demands. Track schedule and context; do not claim a universal optimal interval or assume repetition guarantees durable skill.

### AL446.23 — Train recovery, interruption and resumption

Practice detecting unsafe or invalid states, entering a safe hold, preserving context, resuming after interruption and escalating unresolved faults. Recovery competence is separately measured from nominal task completion.

### AL446.24 — Learn from partial, noisy and contradictory demonstrations

Model observer uncertainty, omitted actions, actuator noise, alternative valid strategies and contradictory demonstrations. Infer sets of compatible models or unresolved alternatives rather than forcing one exact script.

### AL446.25 — Support imitation without copying accidental details

Extract task-relevant structure from demonstrations while separating essential actions from demonstrator-specific habits, timing, tool preference and irrelevant environmental features. Require independent tests before removing a step as unnecessary.

### AL446.26 — Transfer skills to changed contexts

Generate target-context mappings for changed tools, scale, materials, language, geometry, environment and constraints. Require explicit mapping validity and target-domain tests; source success does not prove target competence.

### AL446.27 — Detect negative transfer and interference

Monitor when a previously learned skill causes errors in a new context or conflicts with another skill. Identify trigger conditions, scope boundaries and interference paths; support context gating, disambiguation or temporary inhibition.

### AL446.28 — Compose multiple skills into a new task

Select and bind existing skills to a task graph while preserving their contracts, versions, provenance and local safety conditions. Verify interface compatibility and end-to-end goals; composition is not proof that the combined plan works.

### AL446.29 — Measure robustness under perturbation

Evaluate controlled variations in inputs, timing, noise, missing data, tool availability and environment. Report robustness envelopes and failure boundaries; never extrapolate beyond tested perturbations.

### AL446.30 — Evaluate competence on held-out tasks

Use unseen instances, independent scoring and preregistered acceptance criteria. Separate training, tuning, validation and test evidence; prevent leakage through duplicated examples, shared sources or near-identical traces.

### AL446.31 — Assess explanation and introspective monitoring

Ask the system to identify critical cues, decision points, assumptions and expected outcomes, then compare these claims with execution traces. Explanation is a distinct capability and cannot replace performance evidence.

### AL446.32 — Authorize skill maturity transitions

Apply explicit gates for candidate, practiced, provisionally reliable, context-bounded competent and independently validated states. High-risk skills require human authorization and domain-specific review; no automatic promotion based on aggregate score.

### AL446.33 — Publish a versioned skill evidence package

Prepare canonical owner handoff with skill references, contracts, version, provenance, training lineage, test partitions, metrics, uncertainty, limitations, negative transfer, reviewer decisions and rollback dependencies. AL-413 governs durable promotion.

### AL446.34 — Learn from post-deployment observations under authorization

Accept only authorized, scoped, provenance-bearing feedback; separate observation from causal attribution and avoid self-modifying operational policies. Route proposed changes through review, simulation and regression tests.

### AL446.35 — Audit skill portfolio coherence and interference

Inspect dependency cycles, duplicate candidates, conflicting contracts, stale prerequisites, shared failure modes and overgeneralized transfer. Submit reconciliation requests to canonical owners rather than creating a parallel skill catalogue.

### AL446.36 — Close, suspend or resume an acquisition episode

Verify completion against the original contract, evidence coverage, safety obligations, unresolved cases and owner disposition. Preserve immutable checkpoints and reasons; resume only with compatible task, source, model and environment versions.

## 15. Output contract

Every learning episode returns:
- acquisition contract and task-family scope;
- canonical skill/prerequisite references and versions;
- baseline competence evidence and gaps;
- learning pathway and rationale;
- examples, demonstrations and provenance;
- candidate skill graph and action-model alternatives;
- practice schedule, task variants and support level;
- raw execution traces and aligned predictions;
- error taxonomy, diagnoses and counterexamples;
- revisions with dependency and rollback references;
- independent performance and calibration reports;
- robustness, recovery and transfer results;
- safety review, authorization and unresolved risks;
- maturity state, owner handoff and resumability.

A summary cannot replace the underlying trace, provenance or evidence package.

## 16. Completion criteria

An acquisition episode is complete only relative to its declared task family, context, evidence requirements and safety class. Completion requires baseline and target definitions, traceability, prerequisite checks, practice coverage, held-out evaluation, uncertainty reporting, unresolved-case accounting, safe-stop evidence where relevant and owner disposition. Completion does not imply universal mastery or authorization for real-world operation.

## 17. Research basis and limitations

Research 34 is a selected design dossier, not a systematic review or meta-analysis. It covers cognitive skill acquisition, declarative-to-procedural transformation, worked examples and self-assessment, hierarchical program induction, learning action models from partial traces, grounded procedural learning, learning from demonstrations and written procedures. The literature supports decomposing learning into mechanisms and evaluating actual performance, but does not establish a single universal learning architecture or prove that this specification yields human-level skill.

## 18. Explicit non-claims

AL-446 does not claim implementation, autonomous self-improvement, universal skill acquisition, human-equivalent expertise, reliable transfer to arbitrary domains, simulator fidelity, physical safety, independent validation, or permission to execute external actions. Those require implementation and separately governed evidence.
