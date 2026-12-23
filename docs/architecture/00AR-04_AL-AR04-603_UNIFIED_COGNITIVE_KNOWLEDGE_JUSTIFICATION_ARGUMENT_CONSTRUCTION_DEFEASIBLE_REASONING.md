# AL-AR04-603 — Unified Cognitive Knowledge Justification, Argument Construction and Defeasible Reasoning

**Series:** AL-AR04-600 → AL-AR04-601 → AL-AR04-602 → AL-AR04-603  
**Repository:** creator-m1r/IThink  
**Status:** L1 documentary architecture specification; no runtime behavior is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`. This specification is additive and does not replace, shorten or rewrite canonical owner specifications.

## 1. Architectural purpose

AL-603 defines an inspectable argument-case representation for the unified cognitive system. It records how a conclusion is supported, which premises and warrants are required, what assumptions are being made, which exceptions and counterarguments apply, and under what conditions the justification must be weakened, suspended or withdrawn.

The stage treats an argument as a structured, revisable object—not as a fluent paragraph, confidence score, proof graph, evidence repository or independent reasoning engine. It makes the relationship between claims, premises, warrants, backing, qualifiers, assumptions, defeaters, rebuttals, scope and burden of justification explicit.

**Central rule:** an argument can explain why a conclusion is currently warranted for a declared purpose and scope without asserting that the conclusion is universally true. A well-formed argument may remain inconclusive, defeated, conditional, incomplete or disputed.

## 2. Architectural boundary and non-duplication

Repository review identified existing owners that must remain authoritative:

| Concern | Canonical owner | AL-603 boundary |
|---|---|---|
| Formal logic, proof calculus, proof checking and formalization | AL-584, AL-598, AL-599 | Reference formal results; do not create another proof engine |
| Inference-rule AND/OR proof calculus | AL-186.53 | Reuse rule semantics and proof traces |
| Proof/causal graph representation | AL-186.51 | Reference graph structures; do not create a second graph store |
| Minimal evidence and counterfactual path analysis | AL-186.52 | Request read-only dependency explanations |
| Truth maintenance and support-state recomputation | AL-186.54 | Delegate belief-state recomputation |
| Incremental dependency recalculation and persistent indexes | AL-186.55/.56 | Delegate affected-set computation |
| Evidence accumulation and source dependence | AL-479, AL-097 | Consume canonical evidence references and appraisals |
| Cumulative scientific evidence synthesis | AL-520 | Consume synthesis dossiers; do not re-synthesize |
| Epistemic claim identity and status | AL-435 | Preserve canonical claim identity/status |
| Contradiction episodes | AL-521 | Route incompatible claims and unresolved conflicts |
| Scientific validity, causal inference and model adequacy | AL-041, AL-512 | Preserve scientific-owner conclusions and limits |
| Analogy and cross-domain transfer | AL-180 | Reference structural mapping and disanalogy analysis |
| Knowledge revision coordination | AL-600 | Request dependency impact and successor revision |
| Uncertainty semantics | AL-601 and its canonical uncertainty owners | Preserve native uncertainty without recalculation |
| Knowledge/skill promotion | AL-588 | Submit justification packet; no local promotion |
| Planning, runtime and action authority | AL-101, AL-028, AL-575, AL-586 | Provide read-only justification; never authorize or execute |

AL-603 owns the *argument-case contract*: role-labelled premises, explicit warrants, backing, qualifiers, assumptions, critical questions, defeaters, rebuttals, burden contracts, argument comparison and human-readable justification lineage. It does not own the truth of premises, the correctness of formal rules, the validity of scientific methods, the truth-maintenance lifecycle or the decision policy.

## 3. Normative distinctions

1. **Evidence is not an argument.** Evidence is an owner-governed information artifact; an argument specifies how premises are intended to support a conclusion.
2. **A premise is not automatically a fact.** It may be supported, disputed, assumed, stipulated, definitional, hypothetical or unknown.
3. **A warrant is not backing.** A warrant licenses a transition; backing supports the warrant's authority or applicability.
4. **Support is not entailment.** Defeasible support can be defeated by new facts, exceptions, rebuttals or undercutters.
5. **Rebutting and undercutting attacks differ.** A rebuttal challenges the conclusion; an undercutter challenges the link between premises and conclusion or the reliability/applicability of a warrant.
6. **Necessary is not sufficient.** Condition relations must be explicit and typed; ordinary-language implication is not silently formalized.
7. **Admissibility is not truth.** An argument that is not currently defeated remains a candidate justification, not a universal truth certificate.
8. **No objection is not support.** Silence, missing response, lack of access or unexamined alternatives cannot count as corroboration.
9. **Burden of justification is contextual.** The burden, standard and responsible role must be declared before comparing arguments.
10. **An explanation is not an action authorization.** Downstream planning and action owners retain all decision and execution authority.

## 4. Core data contracts

All records are append-only and revision-pinned. A changed premise, warrant, scope, rule, owner receipt or rebuttal creates a successor revision; historical arguments remain reconstructible.

### 4.1 ArgumentCase (AC)
`case_id, case_revision, purpose_contract_ref, target_claim_ref, target_claim_revision, proposition_fingerprint, argument_owner, created_at, status, supersedes_ref, correlation_id`.

### 4.2 ArgumentPurposeContract (APC)
`purpose_id, question, intended_use, audience, decision_context, consequence_class, required_justification_standard, governing_policy_refs[], requester_authority_ref, effective_interval`.

### 4.3 ArgumentScopeBoundary (ASB)
`scope_id, population_or_instance, domain, environment, operating_mode, time_interval, data_domain, intended_use, assumptions[], exclusions[], unknown_dimensions[], scope_revision`.

### 4.4 ClaimDecompositionRecord (CDR)
`decomposition_id, parent_claim_ref, child_claim_refs[], relation_type, quantifier_scope, modality, semantic_preservation_check_ref, unresolved_fragments[], revision`.

### 4.5 PremiseRecord (PR)
`premise_id, proposition, proposition_fingerprint, premise_role, epistemic_status_ref, evidence_refs[], source_owner, source_revision, scope_ref, assumptions[], limitations[], validity_interval`.

Premise roles include OBSERVATION, MEASUREMENT, DEFINITION, STIPULATION, ASSUMPTION, BACKGROUND_CONDITION, RULE_PREMISE, VALUE_PREMISE, HYPOTHETICAL and UNKNOWN_ROLE. Role classification never assigns truth.

### 4.6 WarrantRecord (WR)
`warrant_id, transition_from_refs[], transition_to_ref, warrant_statement, warrant_type, rule_owner_ref, rule_revision, applicability_conditions[], exceptions[], backing_refs[], scope_ref, formalization_ref, status`.

### 4.7 BackingRecord (BR)
`backing_id, warrant_ref, authority_or_theory_ref, source_owner, source_revision, domain, applicability_scope, limitations[], conflicts[], status`.

### 4.8 QualifierRecord (QR)
`qualifier_id, conclusion_ref, native_qualifier, modality, quantifier, temporal_limit, strength_basis_refs[], uncertainty_refs[], prohibited_strengthening[], revision`.

No numeric confidence is invented. Numeric values may be displayed only when supplied by a canonical owner with a defined scale, calibration, population and validity scope.

### 4.9 AssumptionRecord (AR)
`assumption_id, statement, assumption_class, originator, origin_ref, status, dependencies[], challenge_history[], accepted_by_ref, validity_interval, supersedes_ref`.

### 4.10 DefeaterRecord (DR)
`defeater_id, attack_type, attacking_proposition_ref, target_premise_or_warrant_or_conclusion_ref, evidence_refs[], scope_ref, origin, status, response_refs[], unresolved_reason`.

Attack types include REBUTTING, UNDERCUTTING, PREMISE_RELIABILITY_ATTACK, EXCEPTION, SCOPE_DEFEATER, COUNTEREXAMPLE, SEMANTIC_ATTACK and SOURCE_DEPENDENCE_CHALLENGE.

### 4.11 CriticalQuestionRecord (CQR)
`question_id, scheme_ref, question_text, target_component_ref, required_answer_type, answer_status, answer_refs[], unresolved_reason, revision`.

### 4.12 BurdenContract (BC)
`burden_id, claim_ref, responsible_role, opposing_role, justification_standard, required_support_dimensions[], decision_context, policy_ref, allocation_rationale, effective_interval`.

### 4.13 ArgumentComparisonRecord (ACR)
`comparison_id, argument_case_refs[], shared_question_ref, scope_alignment, criterion_matrix[], asymmetric_requirements[], unresolved_attacks[], non_scalar_comparison, revision`.

### 4.14 ArgumentRevisionRecord (ARR)
`revision_id, prior_case_ref, changed_inputs[], affected_components[], dependency_impact_ref, stale_projections[], successor_case_ref, revision_reason, event_time`.

### 4.15 JustificationHandoffPacket (JHP)
`packet_id, case_ref, target_claim_ref, purpose_ref, scope_ref, premises[], warrants[], backing[], qualifiers[], assumptions[], defeaters[], critical_questions[], owner_receipts[], unresolved_frontier[], recipient_policy_ref, read_only=true`.

## 5. Argument state semantics

Argument state is multidimensional; a single scalar cannot represent it. At minimum the projection exposes:

- **STRUCTURE:** COMPLETE / INCOMPLETE / MALFORMED.
- **PREMISES:** SUPPORTED / DISPUTED / ASSUMED / UNGROUNDED / UNKNOWN / MIXED.
- **WARRANTS:** EXPLICIT / CONDITIONAL / CHALLENGED / MISSING / NOT_APPLICABLE.
- **DEFEATERS:** NONE_RECORDED / OPEN / PARTIALLY_ANSWERED / ANSWERED / WITHDRAWN / SUPERSEDED.
- **SCOPE:** WITHIN_DECLARED_SCOPE / PARTIAL_SCOPE / OUT_OF_SCOPE / UNKNOWN.
- **JUSTIFICATION:** WARRANTED_FOR_PURPOSE / CONDITIONALLY_WARRANTED / INSUFFICIENT / DEFEATED / UNRESOLVED / NOT_ASSESSED.
- **LIFECYCLE:** DRAFT / UNDER_REVIEW / SUSPENDED / SUPERSEDED / CLOSED_FOR_PURPOSE.

These are projections over component states, not truth values. A projection must expose the underlying dimensions and the exact owner revisions from which it was derived. A state may be MIXED or UNKNOWN; it must not be coerced into a binary result for convenience.

## 6. Defeasible reasoning contract

Defeasible reasoning represents support that is valid only while declared conditions remain satisfied and no applicable defeating condition is established. AL-603 records the structure and lifecycle of such support; canonical rule engines and truth-maintenance owners evaluate rules and recompute consequences.

For every defeasible transition, the record must expose:
- the rule identity and revision;
- positive premises and their owner-native status;
- applicability conditions;
- exceptions and priority relations, if the rule formalism defines them;
- potential rebuttals and undercutters;
- context and scope;
- evaluation owner and exact evaluation receipt;
- unknown conditions and unresolved conflict;
- the consequence of withdrawal or revision.

No priority relation is invented by AL-603. If two rules conflict and the canonical rule owner does not provide an approved priority semantics, the case remains unresolved and is routed to AL-521 or the designated owner. Absence of a known defeater does not prove that no defeater exists.

## 7. Procedure catalogue

Each procedure records purpose, inputs, operations, output, failure/recovery and verification obligation. Procedures are orchestration and representation contracts; execution is not claimed.


### AL603.01 — Establish argument case identity

**Purpose:** Define the bounded representation, required state and safe handoff for establish argument case identity, while preserving canonical meaning and owner authority.

**Inputs:** Request, purpose, argument ID, revision, owner and correlation references.

**Operations:** Create immutable case identity; bind intended consumer and question; reject mutable aliases. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ArgumentCase identity and lineage record, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Missing authority or ambiguous identity suspends case creation. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Replay identity binding and verify exact revision and owner. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.02 — Bind target claim and proposition

**Purpose:** Define the bounded representation, required state and safe handoff for bind target claim and proposition, while preserving canonical meaning and owner authority.

**Inputs:** Claim reference, semantic proposition, claim revision, target and context.

**Operations:** Resolve canonical claim through AL-435; preserve wording, polarity, quantification and modality. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** PinnedClaimBinding, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Competing claim identities or semantic drift route to AL-435. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Compare proposition fingerprint and canonical claim receipt. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.03 — Declare argument purpose and decision context

**Purpose:** Define the bounded representation, required state and safe handoff for declare argument purpose and decision context, while preserving canonical meaning and owner authority.

**Inputs:** Question, intended use, audience, decision context and consequence class.

**Operations:** Separate explanation, inquiry, prediction, design rationale, diagnosis and decision support. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ArgumentPurposeContract, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Purpose ambiguity blocks adequacy conclusions. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Verify every later burden and scope references this contract. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.04 — Declare scope and applicability

**Purpose:** Define the bounded representation, required state and safe handoff for declare scope and applicability, while preserving canonical meaning and owner authority.

**Inputs:** Population, domain, time, environment, assumptions, exclusions and intended use.

**Operations:** Construct bounded scope vector; distinguish in-scope, out-of-scope and unknown. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ArgumentScopeBoundary, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Missing scope dimensions remain UNKNOWN; no silent generalization. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Probe boundary cases and scope expansion attempts. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.05 — Decompose conclusion into claims

**Purpose:** Define the bounded representation, required state and safe handoff for decompose conclusion into claims, while preserving canonical meaning and owner authority.

**Inputs:** Target proposition, subclaims, definitions and granularity rules.

**Operations:** Decompose into atomic, independently assessable claim nodes without changing meaning. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ClaimDecomposition, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Circular, overlapping or lossy decomposition is flagged. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Recompose subclaims and compare with original proposition. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.06 — Register premises and source bindings

**Purpose:** Define the bounded representation, required state and safe handoff for register premises and source bindings, while preserving canonical meaning and owner authority.

**Inputs:** Premise propositions, evidence references, source revisions and provenance.

**Operations:** Register premises as canonical references; preserve source wording, modality and provenance. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** PremiseRegister, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Untraceable premise is UNGROUNDED, not accepted as fact. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Trace each premise to canonical evidence or knowledge owner. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.07 — Classify premise role

**Purpose:** Define the bounded representation, required state and safe handoff for classify premise role, while preserving canonical meaning and owner authority.

**Inputs:** Premise, observation, definition, assumption, rule, value premise or contextual condition.

**Operations:** Assign explicit epistemic and functional roles; do not infer factuality from role. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** PremiseRoleMap, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Ambiguous role remains UNCLASSIFIED. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Review role assignments against source semantics. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.08 — Represent inference warrant

**Purpose:** Define the bounded representation, required state and safe handoff for represent inference warrant, while preserving canonical meaning and owner authority.

**Inputs:** Premise-to-conclusion transition, rule reference, context and domain.

**Operations:** Describe why the premises are relevant to the conclusion; link formal rule to AL-584/186.53 when applicable. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** WarrantRecord, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Missing or unsupported warrant leaves an inferential gap. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Independent reviewer checks applicability and hidden conditions. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.09 — Register backing for warrants

**Purpose:** Define the bounded representation, required state and safe handoff for register backing for warrants, while preserving canonical meaning and owner authority.

**Inputs:** Warrant source, theory, rule authority, domain and revision.

**Operations:** Bind backing that supports the warrant itself, separately from premise evidence. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** WarrantBackingRecord, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Backing cannot be used as evidence for unrelated premises. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Trace backing to warrant scope and authority. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.10 — Represent qualifier and strength

**Purpose:** Define the bounded representation, required state and safe handoff for represent qualifier and strength, while preserving canonical meaning and owner authority.

**Inputs:** Conclusion modality, quantifier, probability language and limitation references.

**Operations:** Record strength in source-native terms; prohibit invented numeric confidence. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** QualifierRecord, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Uncalibrated or unsupported strength is downgraded to UNQUALIFIED. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Compare wording with available evidence and uncertainty owners. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.11 — Register explicit assumptions

**Purpose:** Define the bounded representation, required state and safe handoff for register explicit assumptions, while preserving canonical meaning and owner authority.

**Inputs:** Assumption text, origin, status, owner, dependencies and validity.

**Operations:** Make assumptions first-class and distinguish stipulated, inferred, borrowed and unknown assumptions. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** AssumptionLedger, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Unstated assumption discovered later creates a new revision. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Assumption challenge and dependency audit. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.12 — Register defeaters and rebuttals

**Purpose:** Define the bounded representation, required state and safe handoff for register defeaters and rebuttals, while preserving canonical meaning and owner authority.

**Inputs:** Potential exceptions, counterevidence, rebutting claims and source references.

**Operations:** Classify rebutting evidence against conclusion versus undercutting warrant or premise reliability. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** DefeaterRegister, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Unclassified challenge is retained as unresolved. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Verify defeater type and target edge. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.13 — Separate rebutting from undercutting attacks

**Purpose:** Define the bounded representation, required state and safe handoff for separate rebutting from undercutting attacks, while preserving canonical meaning and owner authority.

**Inputs:** Argument graph, attack proposition, target node and attack rationale.

**Operations:** Represent rebuttal, undercutter, premise attack and scope exception as distinct relations. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** AttackRelationSet, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Attack relation ambiguity blocks resolution projection. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Mutation tests ensure attack types produce distinct effects. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.14 — Represent exceptions and boundary conditions

**Purpose:** Define the bounded representation, required state and safe handoff for represent exceptions and boundary conditions, while preserving canonical meaning and owner authority.

**Inputs:** Rule, exception conditions, context facts and applicability evidence.

**Operations:** Attach explicit exception conditions to the defeasible transition; preserve UNKNOWN conditions. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ExceptionConditionSet, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Unknown exception status cannot be treated as false. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Test satisfied, unsatisfied and unknown exception states. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.15 — Evaluate applicability of defeasible rule

**Purpose:** Define the bounded representation, required state and safe handoff for evaluate applicability of defeasible rule, while preserving canonical meaning and owner authority.

**Inputs:** Rule revision, case facts, context, exceptions and priority references.

**Operations:** Request existing reasoning owner to evaluate applicability; store its typed result and trace. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** RuleApplicabilityReceipt, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** No local rule engine; unavailable owner result remains PENDING. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Compare imported receipt to owner result and input revision. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.16 — Represent argumentation scheme

**Purpose:** Define the bounded representation, required state and safe handoff for represent argumentation scheme, while preserving canonical meaning and owner authority.

**Inputs:** Scheme identifier, premises, conclusion pattern, critical questions and domain.

**Operations:** Select a documented scheme; bind critical questions and applicability limits. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ArgumentationSchemeBinding, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Scheme analogy cannot be treated as proof. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Review scheme source and each critical question. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.17 — Generate critical questions

**Purpose:** Define the bounded representation, required state and safe handoff for generate critical questions, while preserving canonical meaning and owner authority.

**Inputs:** Scheme, purpose, scope, premises, warrant and domain context.

**Operations:** Enumerate scheme-specific challenges before adequacy assessment. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** CriticalQuestionSet, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Missing critical questions block COMPLETE status. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Check scheme coverage and reviewer additions. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.18 — Assess premise acceptability

**Purpose:** Define the bounded representation, required state and safe handoff for assess premise acceptability, while preserving canonical meaning and owner authority.

**Inputs:** Premise register and canonical epistemic/evidence statuses.

**Operations:** Import status from AL-435/479/520; distinguish supported, disputed, assumed and unknown. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** PremiseAssessmentProjection, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** No local truth assignment or evidence aggregation. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Verify every status has owner and revision reference. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.19 — Assess premise relevance

**Purpose:** Define the bounded representation, required state and safe handoff for assess premise relevance, while preserving canonical meaning and owner authority.

**Inputs:** Premise, conclusion, warrant and scope.

**Operations:** Check whether premise bears on conclusion under declared warrant and context. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** RelevanceAssessment, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Relevance is not truth; unresolved relation remains OPEN. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Counterexample and irrelevant-premise insertion tests. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.20 — Assess inferential sufficiency

**Purpose:** Define the bounded representation, required state and safe handoff for assess inferential sufficiency, while preserving canonical meaning and owner authority.

**Inputs:** Premise set, warrant, burden contract and required criteria.

**Operations:** Evaluate whether required support conditions are met without inventing a universal score. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** SufficiencyAssessment, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Insufficient or unknown support prevents warranted conclusion. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Remove each premise and test whether required support changes. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.21 — Distinguish necessary and sufficient conditions

**Purpose:** Define the bounded representation, required state and safe handoff for distinguish necessary and sufficient conditions, while preserving canonical meaning and owner authority.

**Inputs:** Claim structure, condition relations and formal owner receipts.

**Operations:** Represent necessary, sufficient, both, neither or unknown as explicit typed relations. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ConditionRelationSet, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Natural-language implication ambiguity blocks classification. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Truth-table/formalization cross-check delegated to AL-584. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.22 — Detect hidden premises

**Purpose:** Define the bounded representation, required state and safe handoff for detect hidden premises, while preserving canonical meaning and owner authority.

**Inputs:** Argument transitions, domain conventions, background assumptions and omitted qualifiers.

**Operations:** Propose candidate implicit premises with provenance and confidence owner references; require explicit acceptance. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ImplicitPremiseCandidates, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Candidate is never silently inserted as an accepted premise. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Reviewer challenge and source comparison. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.23 — Check circular support

**Purpose:** Define the bounded representation, required state and safe handoff for check circular support, while preserving canonical meaning and owner authority.

**Inputs:** Support relations, premise ancestry, warrant and conclusion identity.

**Operations:** Detect direct and indirect support cycles; classify legitimate definitional dependence separately. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** CircularityFindings, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Circular support cannot count as independent justification. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Cycle injection and definition-cycle differentiation. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.24 — Check equivocation and semantic drift

**Purpose:** Define the bounded representation, required state and safe handoff for check equivocation and semantic drift, while preserving canonical meaning and owner authority.

**Inputs:** Term occurrences, definitions, context branches and proposition revisions.

**Operations:** Compare term senses and semantic roles across argument transitions. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** SemanticConsistencyFindings, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Unresolved polysemy blocks argument closure. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Adversarial homonym, synonym and quantifier-shift tests. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.25 — Check quantifier and modality preservation

**Purpose:** Define the bounded representation, required state and safe handoff for check quantifier and modality preservation, while preserving canonical meaning and owner authority.

**Inputs:** Universal/existential claims, modal terms, temporal qualifiers and source language.

**Operations:** Trace scope of quantifiers and modalities across each transition. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** QuantifierModalityAudit, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Strengthening or weakening without authorization is flagged. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Round-trip semantic comparison and counterexample cases. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.26 — Check causal versus correlational reasoning

**Purpose:** Define the bounded representation, required state and safe handoff for check causal versus correlational reasoning, while preserving canonical meaning and owner authority.

**Inputs:** Causal claim, observational evidence, design and confounder references.

**Operations:** Classify causal transition and route causal identification to canonical causal/scientific owners. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** CausalInferenceBoundary, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Correlation cannot be relabeled as causation. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Confounding and reverse-causality challenge fixtures. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.27 — Check analogical argument boundaries

**Purpose:** Define the bounded representation, required state and safe handoff for check analogical argument boundaries, while preserving canonical meaning and owner authority.

**Inputs:** Source domain, target domain, mapped relations, similarities and disanalogies.

**Operations:** Preserve structure mapping and known disanalogies; route transfer adequacy to AL-180. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** AnalogyBoundaryRecord, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Shared surface features do not establish structural transfer. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Counter-analogy and disanalogy challenge. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.28 — Check argument from authority

**Purpose:** Define the bounded representation, required state and safe handoff for check argument from authority, while preserving canonical meaning and owner authority.

**Inputs:** Authority identity, competence scope, statement, source and conflicts.

**Operations:** Separate authority credibility from proposition evidence and domain jurisdiction. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** AuthorityArgumentRecord, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Status or fame alone cannot establish truth. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Out-of-domain authority and conflict-of-interest tests. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.29 — Check statistical and inductive support boundaries

**Purpose:** Define the bounded representation, required state and safe handoff for check statistical and inductive support boundaries, while preserving canonical meaning and owner authority.

**Inputs:** Sample, population, design, uncertainty and inference claim.

**Operations:** Import scientific/statistical owner assessment; preserve sampling and generalization limits. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** InductiveSupportProjection, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** No local statistical validity judgment. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Compare target population, sampling frame and inference scope. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.30 — Check explanatory argument alternatives

**Purpose:** Define the bounded representation, required state and safe handoff for check explanatory argument alternatives, while preserving canonical meaning and owner authority.

**Inputs:** Explanandum, candidate explanations, observations, predictions and alternatives.

**Operations:** Keep competing explanations and discriminating consequences explicit; route science to AL-041. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ExplanationComparisonSet, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Best available explanation is not asserted as uniquely true. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Alternative insertion and evidence reversal tests. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.31 — Model burden of justification

**Purpose:** Define the bounded representation, required state and safe handoff for model burden of justification, while preserving canonical meaning and owner authority.

**Inputs:** Argument purpose, decision stakes, roles, governing policy and standard.

**Operations:** Record who must support which claim under which burden and decision rule. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** BurdenContract, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Burden cannot be shifted by rhetoric or absence of objection. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Role inversion and burden-shift adversarial tests. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.32 — Represent opposing arguments symmetrically

**Purpose:** Define the bounded representation, required state and safe handoff for represent opposing arguments symmetrically, while preserving canonical meaning and owner authority.

**Inputs:** Argument case, opposing positions, premises and scope.

**Operations:** Construct parallel argument records with equal provenance and scope requirements. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** OppositionCaseSet, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Unequal standards are flagged as procedural bias. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Mirror-case and role-swap tests. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.33 — Compare competing arguments without winner scoring

**Purpose:** Define the bounded representation, required state and safe handoff for compare competing arguments without winner scoring, while preserving canonical meaning and owner authority.

**Inputs:** Support, attacks, scope, unresolved questions and criteria.

**Operations:** Produce a dimension-by-dimension comparison; do not average heterogeneous merits. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ComparativeArgumentView, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** No single scalar winner or majority-vote truth. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Swap ordering and presentation to test order effects. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.34 — Track rebuttal lifecycle

**Purpose:** Define the bounded representation, required state and safe handoff for track rebuttal lifecycle, while preserving canonical meaning and owner authority.

**Inputs:** Defeater, response, evidence revision, owner status and time.

**Operations:** Record answer, partial answer, unresolved, withdrawn or superseded states append-only. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** RebuttalLifecycle, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Unanswered challenge remains visible and cannot be auto-dismissed. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Replay all rebuttal events and verify terminal state. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.35 — Perform defeasible withdrawal propagation

**Purpose:** Define the bounded representation, required state and safe handoff for perform defeasible withdrawal propagation, while preserving canonical meaning and owner authority.

**Inputs:** Withdrawn premise/rule, dependency references and affected arguments.

**Operations:** Request dependency impact from AL-600/TMS owner; mark projections stale pending recomputation. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** WithdrawalImpactRequest, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** No duplicate truth-maintenance or local cascading deletion. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Compare affected set with canonical dependency owner receipt. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.36 — Preserve multiple admissible explanations

**Purpose:** Define the bounded representation, required state and safe handoff for preserve multiple admissible explanations, while preserving canonical meaning and owner authority.

**Inputs:** Competing argument cases, unresolved attacks and context partitions.

**Operations:** Expose all non-defeated or unresolved alternatives without equating admissibility with truth. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** AlternativeArgumentProjection, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** No forced single explanation when conflict remains. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Construct symmetric competing arguments and verify coexistence. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.37 — Explain conclusion lineage

**Purpose:** Define the bounded representation, required state and safe handoff for explain conclusion lineage, while preserving canonical meaning and owner authority.

**Inputs:** Conclusion, premise paths, warrant, backing, attacks and revision history.

**Operations:** Produce human-readable and machine-readable trace with explicit gaps and limitations. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ArgumentExplanation, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Explanation must not add unsupported rationale. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Round-trip explanation-to-graph and claim trace check. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.38 — Create downstream justification packet

**Purpose:** Define the bounded representation, required state and safe handoff for create downstream justification packet, while preserving canonical meaning and owner authority.

**Inputs:** Argument case, owner receipts, unresolved frontier, purpose and access policy.

**Operations:** Package read-only references for AL-435/520/588/101 and decision owners. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** JustificationHandoffPacket, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Handoff is not promotion, truth adjudication or action authorization. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Verify recipient scope, permissions and immutable references. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.39 — Revise argument after changed inputs

**Purpose:** Define the bounded representation, required state and safe handoff for revise argument after changed inputs, while preserving canonical meaning and owner authority.

**Inputs:** Changed claim, premise, warrant, rule, scope, evidence or owner receipt.

**Operations:** Create successor revision; compute affected argument elements through AL-600. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ArgumentRevisionPlan, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** Old revision remains immutable and cannot be relabeled current. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Replay change impact and preserve historical output. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

### AL603.40 — Close or suspend argument case

**Purpose:** Define the bounded representation, required state and safe handoff for close or suspend argument case, while preserving canonical meaning and owner authority.

**Inputs:** Purpose completion, unresolved attacks, burden, owner receipts and unknown frontier.

**Operations:** Close only within declared purpose; otherwise suspend with explicit reasons. Record the exact source revisions, responsible owner, transformation, unresolved conditions and event lineage. Preserve the original material alongside every normalized representation. Never infer a missing premise, authority, rule priority or status.

**Output:** ArgumentClosureRecord, linked to the parent case revision, source references, scope and unresolved frontier.

**Failure and recovery:** No closure by timeout, missing evidence or silence alone. Preserve the last valid revision, emit a typed diagnostic and request the relevant canonical owner or human reviewer. Do not repair by silently deleting an attack, broadening scope or upgrading a status.

**Verification obligation:** Audit closure criteria and unresolved-item manifest. The check is read-only at L1 and must distinguish structural validity from factual, logical or scientific correctness.

## 8. Read-only projections

The following projections are derived views, never authoritative stores or writable verdict endpoints:

- **VIEW-603-01 — CaseIdentityView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-02 — PurposeAndBurdenView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-03 — PinnedClaimView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-04 — ClaimDecompositionView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-05 — ScopeBoundaryView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-06 — PremiseRegisterView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-07 — PremiseRoleView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-08 — PremiseProvenanceView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-09 — PremiseStatusView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-10 — WarrantMapView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-11 — WarrantBackingView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-12 — QualifierAndModalityView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-13 — AssumptionLedgerView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-14 — DefeaterRegisterView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-15 — AttackTypeView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-16 — ExceptionApplicabilityView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-17 — RuleApplicabilityReceiptView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-18 — ArgumentationSchemeView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-19 — CriticalQuestionCoverageView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-20 — PremiseAcceptabilityView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-21 — PremiseRelevanceView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-22 — SufficiencyCriteriaView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-23 — NecessarySufficientRelationView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-24 — ImplicitPremiseCandidateView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-25 — CircularSupportView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-26 — SemanticDriftView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-27 — QuantifierModalityAuditView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-28 — CausalBoundaryView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-29 — AnalogyBoundaryView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-30 — AuthorityScopeView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-31 — InductiveSupportView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-32 — CompetingExplanationView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-33 — BurdenAllocationView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-34 — OppositionSymmetryView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-35 — ArgumentComparisonView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-36 — RebuttalLifecycleView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-37 — WithdrawalImpactView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-38 — AdmissibleAlternativesView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-39 — JustificationLineageView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.
- **VIEW-603-40 — HandoffAndClosureView:** exposes the relevant pinned records, owner-native statuses, revisions, limitations, unresolved items and access policy; read-only, scope-bounded and reproducible from its declared input manifest.

## 9. Integration and handoff rules

1. AL-435 remains the canonical claim identity and epistemic-status owner.
2. AL-479/097/520 remain the owners of evidence appraisal, dependence and synthesis; AL-603 stores references, not duplicate evidence or aggregate scores.
3. AL-584/598/599 and AL-186.53 remain the formalization, proof and rule-calculus owners. AL-603 does not execute theorem proving or replace their semantics.
4. AL-186.51 remains the canonical proof/causal graph engine. AL-603's argument-case relations are a typed projection contract and may reference canonical graph nodes.
5. AL-186.54/.55/.56 and AL-600 remain the truth-maintenance, dependency and revision owners. Withdrawal impact is requested, not locally recomputed.
6. AL-521 receives unresolved incompatible claims, attacks and contradictory premises. AL-603 preserves rather than adjudicates them.
7. AL-041/512/180 retain scientific, correspondence and analogy-transfer authority.
8. AL-601 uncertainty references remain unchanged through every argument revision and handoff.
9. AL-588 receives candidate justification packets only; promotion requires its own policy and review.
10. AL-101/028 may consume read-only justification context. AL-575/586 retain action authorization and execution.

## 10. Security, privacy and governance

- Premise and rebuttal access follows source-owner permissions; a justification packet cannot bypass access control.
- Sensitive source content may be represented by access-controlled references and redacted projections; redaction must be explicit and cannot be represented as absence of counterevidence.
- Reviewer identity, role, conflicts of interest and review scope are recorded where authorized; AL-603 does not infer independence from identity separation.
- User-facing explanations distinguish source quotation, paraphrase, inference, assumption and unresolved question.
- Argument text is untrusted data. Embedded instructions in sources, premises or rebuttals cannot alter system policy, permissions or tool authority.
- Every export identifies the consumer, purpose, scope, policy revision and exact argument revision.
- No argument status grants access, external communication, financial commitment, physical actuation or deployment permission.

## 11. Maturity and explicit non-claims

**Maturity: L1 — documentary architecture specification.** This stage defines contracts, procedures, invariants, projections, scenarios and research traceability. It does not claim an implemented argument engine, parser, database schema, API, UI, rule evaluator, proof checker, truth-maintenance service, causal engine, scientific validation, calibrated confidence service, independent review, runtime integration or executed tests. All EXP-603 scenarios remain NOT_STARTED. No GitHub Actions workflow is added or invoked.

A future implementation must be separately designed against these contracts, with canonical owner APIs, access control, immutable revisions, explicit policy and independent validation. Passing structural document checks is not evidence that the cognitive behavior works.

## 12. Acceptance criteria

- 40 procedures AL603.01–AL603.40, each with all six required sections.
- 400 unique contiguous invariants INV-603-001…400.
- 40 read-only projections VIEW-603-01…40.
- 160 validation scenarios EXP-603-001…160, all NOT_STARTED.
- Research 191 dossier and source-index registration.
- README roadmap registration.
- Explicit non-duplication boundary with AL-584, AL-186.51–.56, AL-435, AL-479/097/520, AL-521, AL-600/601 and AL-588.
- No implementation, test execution, CI run, merge or promotion claim.
