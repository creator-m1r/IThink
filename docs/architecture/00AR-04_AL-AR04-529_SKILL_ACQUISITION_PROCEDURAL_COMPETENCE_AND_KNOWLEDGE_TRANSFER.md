# AL-AR04-529 — Skill Acquisition, Procedural Competence and Knowledge Transfer

**Status:** L1 documentary architecture specification.  
**Dependency:** AL-AR04-528 (Draft PR #294, open and unmerged).  
**Architecture:** one unified mind; one Cognitive Identity; one canonical world model; one shared logical memory; governed skill invocation and revision.

## 1. Purpose and scope

AL-529 defines how the unified mind identifies, acquires, represents, practices, validates, invokes, composes, transfers, maintains and retires skills. It specifies the bridge from knowing facts and explanations to possessing a reliable, inspectable and context-appropriate ability to perform a class of tasks.

The specification applies to cognitive, analytical, linguistic, mathematical, scientific, programming, engineering, perceptual, tool-use, social, operational and (where an authorized embodiment exists) motor/control skills. It does not claim that all skill types share one learning mechanism. Each domain must supply its own operational semantics, evidence and safety controls.

AL-529 is a functional architecture inside one mind, not a second agent, separate identity, autonomous department, independent memory or competing decision authority.

## 2. Three complementary aspects

- **Knowledge:** what the system can represent and explain — facts, concepts, rules, causal rationale, constraints and exceptions.
- **Skill:** a versioned procedure or coordinated set of procedures that can be invoked under stated conditions.
- **Competence:** evidence that the system can select and perform the skill correctly, robustly and appropriately across a declared task family and context.

These are not separate databases or sequentially guaranteed stages. A system may possess declarative knowledge without procedural competence; execute a memorized procedure without understanding its rationale; or demonstrate competence in one task family while remaining unvalidated in another. Competence requires both task performance evidence and applicability judgment.

## 3. Existing IThink/Rita competence architecture — compatibility and boundary

The repository already contains a domain-skill architecture in the Rita PHP source snapshot:
- `AGI_php/knowledge/source_snapshot/source/docs/48-COMPETENCES.md` describes a competence registry, domain-scoped data, skill algorithms, ports and validation.
- `AGI_php/knowledge/source_snapshot/source/brain/competences/README.md` catalogs code, engineering, mathematics, physics, chemistry, modeling and other skill areas.
- `AGI_php/knowledge/source_snapshot/source/brain/competences/code/README.md` describes `code.program`, its language/algorithm/architecture knowledge, entity language, syntax emission, project sandbox, checks and experience.
- `RitaCodeCheck.php` records syntax and test outcomes and an existing local rule for skill status.

These files are valuable prior project artifacts and must not be discarded or duplicated. AL-529 does not rewrite or claim to implement that legacy snapshot. It defines a system-wide competency contract and governance layer that can map existing domain skills into the unified mind.

**Compatibility resolution:** domain-specific schemas and competence packages may remain physically partitioned for bounded ownership, deployment and access control. They are not independent cognitive memories or identities. They are scoped projections and modules within one shared logical Long-Term Memory and one runtime, linked through canonical IDs, provenance and interfaces. This reconciles the older domain-partition model with the Unified Mind Constitution.

Existing status heuristics such as a fixed number of consecutive successful checks may remain local project conventions, but they are not universal mastery criteria. AL-529 requires task-specific validation and multi-dimensional evidence.

## 4. Core ontology

AL-529 distinguishes: capability, competency, skill, subskill, procedure, operation, rule, declarative knowledge, demonstration, exercise, curriculum, tool, external service, execution, performance, outcome, competence evidence, mastery claim, applicability domain, prerequisite, transfer, fluency, retention, drift, authorization, skill version and deprecation.

A tool is not a skill. A skill may use a tool, but tool access, correctness, authorization and task competence are distinct. A procedure may be invoked by multiple skills. A skill may coordinate many procedures and subskills. A capability label alone is not executable.

## 5. Skill contract

Each skill definition SHOULD include:
- stable Skill ID, version, owner, aliases and lifecycle status;
- purpose, intended task families and non-goals;
- typed inputs and outputs;
- preconditions, postconditions and invariants;
- applicability domain and exclusions;
- ordered/partially ordered operations, branch guards and loop termination;
- required knowledge, prerequisite skills and tool dependencies;
- expected side effects, resource budgets and interruptibility;
- error handling, safe stop, recovery and escalation;
- validation fixtures, evidence provenance and acceptance criteria;
- known limitations, uncertainty and transfer status;
- authorization class and human oversight requirements.

Natural-language descriptions may accompany the contract but do not replace operational details required for execution.

## 6. Declarative knowledge and procedural competence

The system first represents relevant knowledge in inspectable form: concepts, definitions, constraints, reasons, examples, exceptions and source provenance. Candidate procedures are then constructed from explicit rules, demonstrations, validated traces or approved expert instructions.

Proceduralization may combine or specialize operations, but must preserve semantic equivalence, preconditions, rationale, provenance, exceptions, failure handling and reversibility. Compiled procedures remain inspectable and traceable to their source knowledge. An opaque weight update or behavioral imitation without an explicit contract is not, by itself, a validated IThink skill.

A skill can have multiple legitimate methods. AL-529 preserves alternatives when their outcomes and constraints are equivalent or context-dependent rather than forcing one universal sequence.

## 7. Skill acquisition lifecycle

The lifecycle is not a mandatory linear psychological stage theory. It is an evidence-governed operational model:
1. identify task family and required competency;
2. resolve existing skill and prerequisites;
3. acquire approved instructions and demonstrations;
4. build declarative domain representation;
5. construct candidate procedure and contract;
6. create examples, guided exercises and practice curriculum;
7. execute in controlled context and record trace;
8. evaluate outputs, postconditions and constraints;
9. refine via AL-528 when evidence indicates defects;
10. test independent performance, retention and transfer;
11. assess competence state and limitations;
12. publish, invoke, monitor, revise, suspend or retire through governance.

A skill can remain at any stage, be partially validated, or be suspended. Progression is not presumed from practice count.

## 8. Practice and curriculum

Practice tasks must be selected by prerequisite structure, objective, difficulty, representativeness, uncertainty and risk. The curriculum may use worked examples, guided practice, fading of hints, deliberate component practice, interleaving, varied contexts and integrated whole-task exercises where appropriate. These are candidate instructional strategies, not universal laws.

Every exercise records target skill/version, objective, initial state, task conditions, permitted assistance, expected outputs, evaluation criteria and result. Generated exercises are labeled as generated and must be checked for correctness before they are used as authoritative assessments.

Practice should test both component operations and end-to-end performance. Component isolation cannot substitute for integration. Excessive repetition without diagnostic variation does not establish broad competence.

## 9. Competence states and evidence

Suggested status vocabulary: UNASSESSED, CANDIDATE, INSTRUCTIONAL, GUIDED, PRACTICED, VALIDATED_WITHIN_SCOPE, FLUENT_WITHIN_SCOPE, DEGRADED, SUSPENDED, QUARANTINED, DEPRECATED and UNRESOLVED.

These are labels, not an assumed universal ladder. A system may be validated for a narrow task while remaining unassessed elsewhere. FLUENT requires evidence of reliable correctness, consistency and resource behavior under declared conditions; speed alone is insufficient.

Competence evidence is multidimensional: task family, context, sample size, independence, assistance, correctness, completeness, robustness, recency, retention interval, transfer distance, tool/version conditions, uncertainty and external validation. No universal number of successful repetitions or one scalar score establishes mastery.

## 10. Transfer of learning

Transfer is a testable claim, not an automatic consequence of storing a skill. Assess source and target tasks across relevant dimensions: domain, physical/environmental context, time, purpose, social arrangement, modality, toolset, constraints and required subskills.

- **Near transfer:** target tasks share substantial structure and conditions with training tasks.
- **Far transfer:** target tasks differ substantially across one or more dimensions and require an explicit structural mapping.
- **Positive transfer:** prior skill improves target performance.
- **Negative transfer:** prior skill harms performance or biases selection under changed conditions.
- **No transfer / untested transfer:** prior competence provides no demonstrated benefit or has not been adequately assessed.

An analogy can propose correspondences; it cannot authorize execution. For far transfer, AL-529 requires a mapping of shared structure, differences, preserved invariants, changed assumptions and direct target-domain validation. Transfer claims are reported by tested dimension and distance, not as a global ability.

## 11. Skill composition and hierarchical procedures

Complex tasks may compose subskills. Each edge declares the interface, prerequisites, expected state, data types, units, timing assumptions, resource needs, error propagation and postconditions. A hierarchy may contain methods, subprocedures, reusable options or task schemas, but must preserve the conditions under which each component starts and terminates.

Composition can fail even when each subskill works independently: coordination, sequencing, shared resource contention, incompatible assumptions and state mismatch require end-to-end testing. No composition is presumed correct merely because its components are individually validated.

## 12. Invocation, authority and safety

Skill invocation passes through unified executive control and decision governance. A skill may propose operations and call permitted internal functions. It cannot grant itself access, consent, physical actuation rights, deployment authority or permission to bypass policy.

Execution of external tools, code, medical procedures, engineering changes, financial transactions or physical robots requires separate authorization, sandboxing and domain-specific safety controls. Uncertainty, out-of-domain context, missing prerequisite, contradictory instructions or unexpected state may require abstention, safe stop or human escalation.

## 13. Retention, maintenance and drift

Competence can decay, become stale or be invalidated by changed tools, standards, environment, task distribution or prerequisite versions. AL-529 distinguishes skill forgetting from world change, tool change, measurement change and changed acceptance criteria. Reassessment is scheduled by risk, usage frequency and change evidence.

Maintenance tests occur after delays and interruptions. Immediate rehearsal is not durable retention. Re-training and replay retain source provenance and respect AL-525 memory retention/deletion policy. Previously validated versions remain traceable; recovery requires revalidation, not merely reinstalling an old label.

## 14. Versioning and lifecycle governance

Skill changes follow AL-528 proposal and validation governance. Every version records owner, source, rationale, applicability, dependencies, tests, reviewers, publication status and rollback path. A candidate skill is not authoritative. Deprecation does not erase history. Dependent skills are identified and revalidated when a contract or prerequisite changes.

AL-529 does not directly edit the shared world model, memory, policies or skill code. It supplies competency contracts, evidence and revision proposals to the owning governance paths.

## 15. Interfaces to the unified mind

- AL-041: interpretation, model adequacy and calibrated conclusions.
- AL-113: canonical world state and context.
- AL-144: computation, tool and execution provenance.
- AL-435: metacognitive competence reporting and uncertainty.
- AL-477: scientific/mechanistic validity and explanatory constraints.
- AL-512: groundedness and reality correspondence.
- AL-519: scientific hypothesis and discriminating test lifecycle.
- AL-520: cumulative evidence synthesis and source dependence.
- AL-521: contradiction governance.
- AL-522: causal mechanisms and intervention semantics.
- AL-523: temporal state, forecasting and simulation.
- AL-524: attention and information acquisition.
- AL-525: shared memory lifecycle and forgetting governance.
- AL-526: goals, plans and executive control.
- AL-527: deliberation, choice and decision status.
- AL-528: experience learning, error analysis, candidate refinement and rollback governance.
- AL-529: skill ontology, acquisition, procedure representation, practice, competence assessment, composition, transfer and maintenance.

## 16. Procedures

**AL529.01 — Define the target competency.** Translate the requested capability into observable task families, intended outcomes, constraints, evidence and explicit non-goals.

**AL529.02 — Resolve the skill identity.** Resolve the canonical Skill ID, version, domain, aliases, parent/child relations and owner without creating a duplicate skill.

**AL529.03 — Separate skill from knowledge and tool.** Identify declarative facts, procedures, policies, tools, resources and external services as distinct dependencies.

**AL529.04 — Specify the competency contract.** Define accepted inputs, outputs, preconditions, postconditions, invariants, side effects, failure modes and termination behavior.

**AL529.05 — Map the applicability domain.** Describe supported environments, task families, object types, user contexts, operating ranges and known exclusions.

**AL529.06 — Construct the skill dependency graph.** Identify prerequisite skills, subskills, shared primitives, required knowledge and external tool capabilities.

**AL529.07 — Resolve prerequisite readiness.** Check whether prerequisites are available, validated, current and authorized for the target task.

**AL529.08 — Acquire source instruction and demonstrations.** Collect approved textual instructions, examples, demonstrations, traces, standards and expert explanations with provenance.

**AL529.09 — Normalize demonstrations into episodes.** Represent demonstrations as ordered states, decisions, operations, observations, outcomes and annotations without erasing uncertainty.

**AL529.10 — Extract candidate procedural structure.** Infer candidate steps, conditions, loops, branches, checkpoints, invariants and recovery paths from evidence.

**AL529.11 — Separate normative steps from incidental behavior.** Distinguish required operations from stylistic choices, environmental artifacts and accidental behavior in demonstrations.

**AL529.12 — Build a declarative skill model.** Represent concepts, rules, causal rationale, constraints, terminology and known exceptions before authorizing procedural use.

**AL529.13 — Build an explicit executable procedure.** Express the candidate skill as typed operations with inputs, outputs, guards, state transitions and error handling.

**AL529.14 — Define skill-level progression.** Define task-specific stages such as interpreted, guided, practiced, validated and fluent where evidence supports them; do not assume a universal linear ladder.

**AL529.15 — Select a practice curriculum.** Order exercises by prerequisite structure, complexity, uncertainty, risk, representativeness and learning objective.

**AL529.16 — Generate worked examples and demonstrations.** Provide traceable examples with rationale, intermediate states, expected outputs and known failure cases.

**AL529.17 — Generate guided practice tasks.** Create tasks with bounded hints, checkpoints and support that can be gradually reduced only when evidence warrants.

**AL529.18 — Execute a skill in a controlled context.** Invoke the skill through the unified runtime with task ID, context revision, skill version, permissions and resource budget.

**AL529.19 — Capture the execution trace.** Record selected procedure, inputs, state transitions, tool calls, observations, outputs, timing, deviations and provenance.

**AL529.20 — Evaluate task outcome against contract.** Check postconditions, quality, completeness, constraints and acceptance criteria independently of fluency or speed.

**AL529.21 — Diagnose skill execution errors.** Classify omissions, ordering defects, wrong branch, invalid precondition, tool misuse, state loss, output defects and unsafe continuation.

**AL529.22 — Refine procedure from validated experience.** Send error evidence and candidate correction to AL-528; retain original and candidate procedure versions.

**AL529.23 — Practice component subskills.** Isolate a difficult component while preserving links to the whole task and its authentic operating context.

**AL529.24 — Integrate subskills into complete performance.** Recombine validated components and test coordination, ordering, interference, resource contention and end-to-end outcomes.

**AL529.25 — Measure fluency and resource efficiency.** Measure time, steps, cognitive/compute resources, error rate and consistency without allowing speed to replace correctness.

**AL529.26 — Assess retention and maintenance.** Re-test after delay, context changes and interruption to detect decay, brittleness and dependence on immediate rehearsal.

**AL529.27 — Assess near transfer.** Test the skill on structurally similar tasks with changed surface features, time, tools or context.

**AL529.28 — Assess far transfer cautiously.** Identify structural correspondences in more distant domains and test each proposed mapping independently.

**AL529.29 — Detect negative transfer.** Detect when a previously useful procedure harms performance under changed preconditions, tools, constraints or domain semantics.

**AL529.30 — Adapt skill invocation to context.** Select the applicable skill version and execution mode based on context, evidence, constraints and current competence state.

**AL529.31 — Compose multiple skills into a task plan.** Compose skills through explicit typed interfaces, dependency checks, shared state and cross-skill postconditions.

**AL529.32 — Resolve skill conflicts and overlaps.** Detect duplicate, contradictory or competing procedures and route reconciliation to the canonical owners.

**AL529.33 — Assess competence and confidence.** Report evidence by task family, context, recency, reliability, transfer distance and uncertainty; do not collapse into one unsupported score.

**AL529.34 — Govern skill publication and deprecation.** Require validation, owner review, versioning, applicability declaration, migration and rollback before authoritative publication.

**AL529.35 — Monitor competence drift and recovery.** Detect changes in environment, tool versions, standards, performance and retained competence; schedule reassessment or retraining.

**AL529.36 — Maintain the skill lifecycle record.** Preserve provenance, versions, dependencies, validation, execution evidence, transfer results, access controls and unresolved limitations.

## 17. Verification boundary

This document is an L1 architecture specification. It does not claim a new generic skill engine, competency database, curriculum generator, automatic skill learner, procedural compiler, transfer engine, runtime integration or deployed autonomous competence. The existing Rita competence snapshot is referenced as prior project material; no implementation claims are inferred from documentation alone. All validation scenarios remain NOT_STARTED until a specific implementation and reproducible execution evidence exist.

## 18. Change governance

AL-529 depends on AL-528 and must not be merged before it. No SQL migration, CI/GitHub Actions workflow, automatic self-modification or unapproved physical/external action mechanism is introduced in this phase.


## AL-530 interface — compositional language and symbolic skills

AL-529 owns acquisition, validation and transfer of language, formalization, mathematics and programming skills. AL-530 provides representation contracts and composition test families that those skills must satisfy. Competence in one notation or domain does not establish general compositional competence. Skill assessments must distinguish familiar pattern recall, novel recombination, formal correctness, grounding, pragmatic adequacy and task-level performance.
