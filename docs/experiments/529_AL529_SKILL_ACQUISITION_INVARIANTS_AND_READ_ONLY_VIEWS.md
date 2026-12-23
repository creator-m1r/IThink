# AL-AR04-529 — Skill Acquisition Invariants and Read-only Views

## 1. Invariant register

- **INV-529-001:** [identity and unified architecture] A skill is an internal function of one unified cognitive system, not an independent agent.
- **INV-529-002:** [identity and unified architecture] All skills share one Cognitive Identity and common governance.
- **INV-529-003:** [identity and unified architecture] Skill invocation is linked to a Task ID and versioned Working State.
- **INV-529-004:** [identity and unified architecture] Skill results return to shared runtime state with provenance and limitations.
- **INV-529-005:** [identity and unified architecture] A skill cannot establish its own global goals or authority.
- **INV-529-006:** [identity and unified architecture] A skill cannot create a competing canonical world model.
- **INV-529-007:** [identity and unified architecture] A skill cannot own an isolated, disconnected long-term memory.
- **INV-529-008:** [identity and unified architecture] Domain-scoped data partitions remain governed projections of shared logical memory.
- **INV-529-009:** [identity and unified architecture] Cross-skill knowledge links resolve through canonical entity and world-model interfaces.
- **INV-529-010:** [identity and unified architecture] Parallel skill execution does not imply multiple minds.
- **INV-529-011:** [ontology and identity] Every canonical skill has a stable Skill ID.
- **INV-529-012:** [ontology and identity] Skill versions are immutable once published.
- **INV-529-013:** [ontology and identity] Aliases resolve to one canonical identity or remain explicitly ambiguous.
- **INV-529-014:** [ontology and identity] Different skills are not merged solely because they share a name.
- **INV-529-015:** [ontology and identity] One skill is not duplicated to serve separate execution workers.
- **INV-529-016:** [ontology and identity] Skill identity is distinct from skill instance and execution ID.
- **INV-529-017:** [ontology and identity] Subskills have explicit parent-child relations.
- **INV-529-018:** [ontology and identity] Prerequisite relations are typed and versioned.
- **INV-529-019:** [ontology and identity] Deprecated skill IDs retain supersession links.
- **INV-529-020:** [ontology and identity] Skill identity resolution records the ontology revision used.
- **INV-529-021:** [conceptual distinctions] Knowledge is distinct from procedural competence.
- **INV-529-022:** [conceptual distinctions] A procedure is distinct from a skill package that invokes it.
- **INV-529-023:** [conceptual distinctions] A tool is distinct from the skill that selects and uses it.
- **INV-529-024:** [conceptual distinctions] Authorization is distinct from technical capability.
- **INV-529-025:** [conceptual distinctions] Fluency is distinct from correctness.
- **INV-529-026:** [conceptual distinctions] Task success is distinct from demonstrated competence.
- **INV-529-027:** [conceptual distinctions] Repeated execution is distinct from verified learning.
- **INV-529-028:** [conceptual distinctions] Expert demonstration is distinct from normative specification.
- **INV-529-029:** [conceptual distinctions] A candidate procedure is distinct from a validated procedure.
- **INV-529-030:** [conceptual distinctions] Skill confidence is distinct from a global intelligence score.
- **INV-529-031:** [competency contract] Every skill contract defines inputs and their types.
- **INV-529-032:** [competency contract] Every skill contract defines outputs and their types.
- **INV-529-033:** [competency contract] Every skill contract defines preconditions.
- **INV-529-034:** [competency contract] Every skill contract defines postconditions.
- **INV-529-035:** [competency contract] Every skill contract defines invariants.
- **INV-529-036:** [competency contract] Every skill contract defines expected side effects.
- **INV-529-037:** [competency contract] Every skill contract defines failure and refusal behavior.
- **INV-529-038:** [competency contract] Every skill contract defines termination conditions.
- **INV-529-039:** [competency contract] Every skill contract defines resource requirements or bounds.
- **INV-529-040:** [competency contract] Every skill contract defines applicable and excluded contexts.
- **INV-529-041:** [applicability and context] Applicability is represented as explicit conditions, not inferred from skill name.
- **INV-529-042:** [applicability and context] Skill applicability includes environment and task context.
- **INV-529-043:** [applicability and context] Applicability limits are visible to the invoker.
- **INV-529-044:** [applicability and context] Out-of-domain invocation is rejected, deferred or explicitly exploratory.
- **INV-529-045:** [applicability and context] Context changes trigger re-evaluation of applicability.
- **INV-529-046:** [applicability and context] Tool or standard version changes may invalidate prior validation.
- **INV-529-047:** [applicability and context] Unknown preconditions remain unknown rather than assumed satisfied.
- **INV-529-048:** [applicability and context] Similar surface wording does not prove equivalent task semantics.
- **INV-529-049:** [applicability and context] Skill scope can be narrower than its parent domain.
- **INV-529-050:** [applicability and context] Applicability claims cite their supporting evidence.
- **INV-529-051:** [dependencies and composition] Prerequisites are explicit and version-pinned.
- **INV-529-052:** [dependencies and composition] Dependency cycles are detected and handled explicitly.
- **INV-529-053:** [dependencies and composition] Missing prerequisites prevent authoritative competence claims.
- **INV-529-054:** [dependencies and composition] Shared primitives are reused rather than copied into each skill.
- **INV-529-055:** [dependencies and composition] Composition interfaces declare input and output contracts.
- **INV-529-056:** [dependencies and composition] Composition preserves intermediate state and provenance.
- **INV-529-057:** [dependencies and composition] Subskill success does not prove end-to-end task success.
- **INV-529-058:** [dependencies and composition] Cross-skill composition checks resource and authority constraints.
- **INV-529-059:** [dependencies and composition] Conflicting skill versions are not silently mixed.
- **INV-529-060:** [dependencies and composition] Composition failures identify the failed dependency boundary.
- **INV-529-061:** [source acquisition and demonstrations] Every instruction and demonstration has source provenance.
- **INV-529-062:** [source acquisition and demonstrations] Source license and usage permissions are checked before reuse.
- **INV-529-063:** [source acquisition and demonstrations] Demonstrations are not automatically treated as correct.
- **INV-529-064:** [source acquisition and demonstrations] Expert status alone does not establish demonstration validity.
- **INV-529-065:** [source acquisition and demonstrations] Demonstration conditions and context are recorded.
- **INV-529-066:** [source acquisition and demonstrations] Missing demonstration steps remain marked as missing.
- **INV-529-067:** [source acquisition and demonstrations] Observed behavior is distinguished from inferred intention.
- **INV-529-068:** [source acquisition and demonstrations] Multiple demonstrations may represent legitimate alternative methods.
- **INV-529-069:** [source acquisition and demonstrations] Contradictory demonstrations are preserved for review.
- **INV-529-070:** [source acquisition and demonstrations] Generated demonstrations are labeled as generated.
- **INV-529-071:** [procedure representation] Procedures are represented as explicit ordered or partially ordered operations.
- **INV-529-072:** [procedure representation] Each operation has typed inputs and outputs.
- **INV-529-073:** [procedure representation] Conditional branches have explicit guards.
- **INV-529-074:** [procedure representation] Loops have explicit continuation and termination conditions.
- **INV-529-075:** [procedure representation] Procedures define checkpoints and postcondition checks.
- **INV-529-076:** [procedure representation] Recovery and rollback paths are explicit where relevant.
- **INV-529-077:** [procedure representation] Side effects are declared before execution.
- **INV-529-078:** [procedure representation] Non-deterministic operations declare their uncertainty.
- **INV-529-079:** [procedure representation] Human judgment steps specify required evidence and escalation.
- **INV-529-080:** [procedure representation] An unexecutable natural-language instruction is not represented as an executable procedure.
- **INV-529-081:** [declarative and procedural learning] Declarative explanation remains available after proceduralization.
- **INV-529-082:** [declarative and procedural learning] Proceduralization does not erase the rationale or source facts.
- **INV-529-083:** [declarative and procedural learning] Compiled procedures preserve links to source knowledge.
- **INV-529-084:** [declarative and procedural learning] Composition of steps is allowed only with semantic equivalence evidence.
- **INV-529-085:** [declarative and procedural learning] Generalization of a procedure is bounded by validated applicability.
- **INV-529-086:** [declarative and procedural learning] Discrimination rules preserve known exceptions.
- **INV-529-087:** [declarative and procedural learning] Procedural knowledge remains inspectable and explainable.
- **INV-529-088:** [declarative and procedural learning] An opaque weight update alone does not satisfy the explicit-procedure requirement.
- **INV-529-089:** [declarative and procedural learning] Candidate procedures do not become authoritative through practice count.
- **INV-529-090:** [declarative and procedural learning] Procedural refinement follows AL-528 change governance.
- **INV-529-091:** [skill progression] Skill stages are task-specific evidence labels, not universal human developmental laws.
- **INV-529-092:** [skill progression] Progression is not assumed to be strictly linear.
- **INV-529-093:** [skill progression] A skill may be competent for one task family and unvalidated for another.
- **INV-529-094:** [skill progression] Guided performance is distinguished from independent performance.
- **INV-529-095:** [skill progression] Assisted performance records the assistance used.
- **INV-529-096:** [skill progression] Fluency is claimed only with accuracy and robustness evidence.
- **INV-529-097:** [skill progression] Automaticity is not required for every cognitive skill.
- **INV-529-098:** [skill progression] Regression can lower or qualify a prior competence state.
- **INV-529-099:** [skill progression] Stage transitions have explicit acceptance criteria.
- **INV-529-100:** [skill progression] Insufficient evidence leaves the stage unresolved.
- **INV-529-101:** [curriculum and practice] Practice tasks map to explicit learning objectives.
- **INV-529-102:** [curriculum and practice] Prerequisite order is justified and recorded.
- **INV-529-103:** [curriculum and practice] Practice difficulty is adjusted using performance evidence.
- **INV-529-104:** [curriculum and practice] Curriculum coverage includes representative task variation.
- **INV-529-105:** [curriculum and practice] Practice includes positive and negative examples.
- **INV-529-106:** [curriculum and practice] Practice includes boundary and exception cases.
- **INV-529-107:** [curriculum and practice] Hints and scaffolding are recorded as assistance.
- **INV-529-108:** [curriculum and practice] Scaffolding reduction requires evidence of independent performance.
- **INV-529-109:** [curriculum and practice] Practice repetition is not counted as independent evidence when cases are duplicates.
- **INV-529-110:** [curriculum and practice] Practice never bypasses safety or consent constraints.
- **INV-529-111:** [execution and traceability] Every skill execution has an execution identifier.
- **INV-529-112:** [execution and traceability] Execution records the exact skill version.
- **INV-529-113:** [execution and traceability] Execution records the context revision.
- **INV-529-114:** [execution and traceability] Execution records relevant inputs and outputs.
- **INV-529-115:** [execution and traceability] Execution records tools and external services invoked.
- **INV-529-116:** [execution and traceability] Execution records permissions and authorization references.
- **INV-529-117:** [execution and traceability] Execution records deviations from the prescribed procedure.
- **INV-529-118:** [execution and traceability] Execution trace distinguishes proposed from executed operations.
- **INV-529-119:** [execution and traceability] Trace data preserve temporal ordering and clock uncertainty.
- **INV-529-120:** [execution and traceability] Execution logs do not imply that every outcome was observed.
- **INV-529-121:** [evaluation and quality] Evaluation criteria are defined before scoring where feasible.
- **INV-529-122:** [evaluation and quality] Outcome evaluation checks all required postconditions.
- **INV-529-123:** [evaluation and quality] Correctness is not inferred from speed.
- **INV-529-124:** [evaluation and quality] Completeness is not inferred from a plausible summary.
- **INV-529-125:** [evaluation and quality] Quality dimensions remain separately visible.
- **INV-529-126:** [evaluation and quality] Evaluation cases have provenance and selection criteria.
- **INV-529-127:** [evaluation and quality] Test coverage includes known edge cases.
- **INV-529-128:** [evaluation and quality] Independent evaluation is distinguished from self-generated test data.
- **INV-529-129:** [evaluation and quality] Evaluation leakage is checked.
- **INV-529-130:** [evaluation and quality] Failed and null results are retained.
- **INV-529-131:** [error handling and learning] Skill errors are classified before procedural revision.
- **INV-529-132:** [error handling and learning] Error localization considers upstream context and prerequisite failures.
- **INV-529-133:** [error handling and learning] Candidate correction is separate from validated correction.
- **INV-529-134:** [error handling and learning] Learning from skill errors is governed by AL-528.
- **INV-529-135:** [error handling and learning] AL-529 does not overwrite memory or procedures directly.
- **INV-529-136:** [error handling and learning] Regression checks include previously successful tasks.
- **INV-529-137:** [error handling and learning] Repeated failure escalates investigation rather than relaxing criteria.
- **INV-529-138:** [error handling and learning] Unresolved error causes remain explicitly unresolved.
- **INV-529-139:** [error handling and learning] Safe stop behavior is defined for uncertain execution.
- **INV-529-140:** [error handling and learning] Error feedback does not stigmatize the learner or operator.
- **INV-529-141:** [subskill decomposition] Subskill boundaries are defined by observable functional contracts.
- **INV-529-142:** [subskill decomposition] Subskill isolation preserves its relation to the complete task.
- **INV-529-143:** [subskill decomposition] Component practice does not substitute for integrated practice.
- **INV-529-144:** [subskill decomposition] Subskill interfaces are checked before composition.
- **INV-529-145:** [subskill decomposition] Shared subskills are referenced canonically.
- **INV-529-146:** [subskill decomposition] Subskill updates trigger dependent-skill impact analysis.
- **INV-529-147:** [subskill decomposition] Parallel subskills declare shared-resource constraints.
- **INV-529-148:** [subskill decomposition] Coordination failures are evaluated at the integration level.
- **INV-529-149:** [subskill decomposition] Subskill success is not extrapolated to unseen combinations.
- **INV-529-150:** [subskill decomposition] Decomposition preserves critical context and sequence constraints.
- **INV-529-151:** [fluency and efficiency] Fluency metrics include correctness and consistency.
- **INV-529-152:** [fluency and efficiency] Speed gains are not accepted if error rates worsen materially.
- **INV-529-153:** [fluency and efficiency] Efficiency comparisons use comparable task difficulty and context.
- **INV-529-154:** [fluency and efficiency] Resource budgets are recorded.
- **INV-529-155:** [fluency and efficiency] Human and machine latency are not conflated.
- **INV-529-156:** [fluency and efficiency] Automation does not conceal increased operator burden.
- **INV-529-157:** [fluency and efficiency] Efficiency claims include a baseline.
- **INV-529-158:** [fluency and efficiency] Time pressure does not override safety requirements.
- **INV-529-159:** [fluency and efficiency] Fast execution may be suspended when uncertainty rises.
- **INV-529-160:** [fluency and efficiency] Efficiency optimization is checked for Goodhart effects.
- **INV-529-161:** [retention and maintenance] Competence retention is tested after a defined delay.
- **INV-529-162:** [retention and maintenance] Immediate rehearsal performance is not treated as durable retention.
- **INV-529-163:** [retention and maintenance] Maintenance tests vary context where relevant.
- **INV-529-164:** [retention and maintenance] Interruption and resumption are tested for long procedures.
- **INV-529-165:** [retention and maintenance] Skill decay is distinct from world or tool change.
- **INV-529-166:** [retention and maintenance] Retraining uses authorized source material.
- **INV-529-167:** [retention and maintenance] Replay examples retain original provenance.
- **INV-529-168:** [retention and maintenance] Maintenance schedules consider risk and task frequency.
- **INV-529-169:** [retention and maintenance] Low-frequency high-risk skills require deliberate reassessment.
- **INV-529-170:** [retention and maintenance] Retraining does not erase prior version history.
- **INV-529-171:** [transfer] Near transfer and far transfer are reported separately.
- **INV-529-172:** [transfer] Transfer distance is assessed across multiple task dimensions.
- **INV-529-173:** [transfer] Shared structure is identified explicitly before transfer.
- **INV-529-174:** [transfer] Surface similarity alone does not establish structural equivalence.
- **INV-529-175:** [transfer] Far transfer requires direct target-domain validation.
- **INV-529-176:** [transfer] Positive transfer is distinguished from negative transfer.
- **INV-529-177:** [transfer] Transfer evidence identifies source and target domains.
- **INV-529-178:** [transfer] Transfer claims are bounded by tested contexts.
- **INV-529-179:** [transfer] Analogy generates candidate mappings, not automatic procedures.
- **INV-529-180:** [transfer] Unvalidated transfer remains experimental.
- **INV-529-181:** [negative transfer and conflict] Invocation checks whether old procedures conflict with new context.
- **INV-529-182:** [negative transfer and conflict] Negative transfer triggers stop or escalation where material.
- **INV-529-183:** [negative transfer and conflict] Conflicting instructions retain provenance and authority levels.
- **INV-529-184:** [negative transfer and conflict] Skill version conflicts are not resolved by recency alone.
- **INV-529-185:** [negative transfer and conflict] Local skill preference cannot override global safety constraints.
- **INV-529-186:** [negative transfer and conflict] Competing procedures remain visible until governed.
- **INV-529-187:** [negative transfer and conflict] An outdated skill is not silently selected.
- **INV-529-188:** [negative transfer and conflict] Domain-specific exceptions override only within declared scope.
- **INV-529-189:** [negative transfer and conflict] Conflict resolution records rationale.
- **INV-529-190:** [negative transfer and conflict] Failed transfer is retained as evidence.
- **INV-529-191:** [competence assessment] Competence is assessed per task family and context.
- **INV-529-192:** [competence assessment] Assessment records independent versus assisted performance.
- **INV-529-193:** [competence assessment] Assessment includes correctness, coverage, reliability and recency.
- **INV-529-194:** [competence assessment] Confidence is multidimensional.
- **INV-529-195:** [competence assessment] Three successful runs are not a universal mastery rule.
- **INV-529-196:** [competence assessment] Small samples are labeled with sample limitations.
- **INV-529-197:** [competence assessment] Competence reports distinguish demonstrated from inferred ability.
- **INV-529-198:** [competence assessment] Self-assessment is compared with external or objective evidence where available.
- **INV-529-199:** [competence assessment] Uncertainty and untested domains are visible.
- **INV-529-200:** [competence assessment] Competence status can be revoked or qualified by new evidence.
- **INV-529-201:** [versioning and publication] Every published skill has a version and owner.
- **INV-529-202:** [versioning and publication] Every version has a change rationale.
- **INV-529-203:** [versioning and publication] Every version has a validation record.
- **INV-529-204:** [versioning and publication] Every version declares applicability and known limitations.
- **INV-529-205:** [versioning and publication] Publication requires the relevant review authority.
- **INV-529-206:** [versioning and publication] Candidate versions are not served as authoritative by default.
- **INV-529-207:** [versioning and publication] Deprecation preserves old version identity and references.
- **INV-529-208:** [versioning and publication] Migration identifies dependent skills and consumers.
- **INV-529-209:** [versioning and publication] Rollback is available for consequential skill revisions.
- **INV-529-210:** [versioning and publication] Publication does not authorize external action.
- **INV-529-211:** [drift and recovery] Skill monitoring detects changes in tools, standards and task distributions.
- **INV-529-212:** [drift and recovery] Performance drift is distinguished from competence decay.
- **INV-529-213:** [drift and recovery] Environmental drift is distinguished from procedure defects.
- **INV-529-214:** [drift and recovery] Drift alerts include evidence and scope.
- **INV-529-215:** [drift and recovery] Retraining is not triggered solely by one noisy observation.
- **INV-529-216:** [drift and recovery] High-risk drift triggers appropriate containment.
- **INV-529-217:** [drift and recovery] Recovery plans include revalidation criteria.
- **INV-529-218:** [drift and recovery] Old versions remain available subject to lawful retention.
- **INV-529-219:** [drift and recovery] Post-recovery competence is re-established with evidence.
- **INV-529-220:** [drift and recovery] Unresolved drift limits authoritative invocation.
- **INV-529-221:** [safety and authority] Skill capability never implies action authorization.
- **INV-529-222:** [safety and authority] Physical actions require separate execution authority.
- **INV-529-223:** [safety and authority] Medical, legal, financial and safety-critical skills require domain-specific controls.
- **INV-529-224:** [safety and authority] Human oversight requirements are explicit per task risk.
- **INV-529-225:** [safety and authority] Uncertainty can require abstention or escalation.
- **INV-529-226:** [safety and authority] Skill execution respects consent and privacy.
- **INV-529-227:** [safety and authority] External tools are invoked only through approved interfaces.
- **INV-529-228:** [safety and authority] Sandboxing and least privilege are used for executable artifacts.
- **INV-529-229:** [safety and authority] Unsafe procedures are quarantined.
- **INV-529-230:** [safety and authority] Learning objectives cannot override hard constraints.
- **INV-529-231:** [memory and privacy] Skill traces use shared memory governance.
- **INV-529-232:** [memory and privacy] Domain partitions do not create private cognitive identities.
- **INV-529-233:** [memory and privacy] Source and demonstration retention obey policy.
- **INV-529-234:** [memory and privacy] Personal data is minimized in skill examples.
- **INV-529-235:** [memory and privacy] Derived procedures preserve lawful deletion obligations.
- **INV-529-236:** [memory and privacy] Access controls apply to sensitive skill materials.
- **INV-529-237:** [memory and privacy] External demonstrations are not republished without rights.
- **INV-529-238:** [memory and privacy] User-specific preferences are not generalized to other users without authority.
- **INV-529-239:** [memory and privacy] Deletion of source material propagates to derived copies where required.
- **INV-529-240:** [memory and privacy] Auditability does not justify unlawful retention.
- **INV-529-241:** [resource and operational governance] Skill execution has explicit time and compute budgets.
- **INV-529-242:** [resource and operational governance] Practice scheduling respects global executive priorities.
- **INV-529-243:** [resource and operational governance] Unbounded repetition is prohibited.
- **INV-529-244:** [resource and operational governance] Resource exhaustion yields incomplete or unresolved status.
- **INV-529-245:** [resource and operational governance] Parallel practice respects shared resource limits.
- **INV-529-246:** [resource and operational governance] High-risk tasks receive appropriate validation budgets.
- **INV-529-247:** [resource and operational governance] Skill invocation is interruptible by executive control.
- **INV-529-248:** [resource and operational governance] Execution can be paused and resumed with state integrity.
- **INV-529-249:** [resource and operational governance] Failure handling defines retry limits.
- **INV-529-250:** [resource and operational governance] Operational monitoring is read-only unless separately authorized.

**Count:** 250 unique invariant statements. These are normative architecture requirements, not proof of runtime enforcement.

## 2. Read-only views

### V529.01 — Canonical skill registry

Stable IDs, versions, aliases, owners, lifecycle status and domain scope.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, invocation, approval, deployment or execution side effect.
### V529.02 — Skill contract and applicability view

Inputs, outputs, preconditions, postconditions, invariants, side effects and exclusions.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, invocation, approval, deployment or execution side effect.
### V529.03 — Skill dependency and composition graph

Prerequisite skills, subskills, shared primitives, interface contracts and dependency validity.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, invocation, approval, deployment or execution side effect.
### V529.04 — Acquisition and practice ledger

Instructions, demonstrations, curriculum, exercises, assistance and practice outcomes with provenance.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, invocation, approval, deployment or execution side effect.
### V529.05 — Competence evidence profile

Task-family coverage, independent/assisted performance, correctness, robustness, recency and uncertainty.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, invocation, approval, deployment or execution side effect.
### V529.06 — Transfer assessment matrix

Source/target domains, transfer dimensions, structural mapping, positive/negative transfer and validation.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, invocation, approval, deployment or execution side effect.
### V529.07 — Skill execution and safety trace

Skill versions, context, tool calls, authorization, state transitions, errors and safe-stop records.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, invocation, approval, deployment or execution side effect.
### V529.08 — Maintenance and lifecycle monitor

Retention, decay, drift, reassessment, deprecation, dependencies, rollback and unresolved limitations.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, invocation, approval, deployment or execution side effect.
