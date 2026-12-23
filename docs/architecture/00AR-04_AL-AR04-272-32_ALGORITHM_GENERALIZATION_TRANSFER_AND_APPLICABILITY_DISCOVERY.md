# AL-AR04-272-32 — Algorithm Generalization, Transfer and Applicability Discovery

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-272-26 operation identity; AL-272-27 capability coverage; AL-272-28 governed acquisition; AL-272-29 semantic-preserving compilation; AL-272-30 verification; AL-272-31 counterexample-driven revision  
**Canonical owners:** AL-050 evidence/provenance; AL-071 applicability/guardrails/authority; AL-073 skill registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-122 causal/latent explanation comparison; AL-164 dynamic state reconstruction; AL-210 construct validity; AL-272-29 semantic compilation; AL-272-30 verification; AL-272-31 repair/regression  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

AL-272-32 defines how IThink discovers reusable algorithmic structure across different tasks and subject domains, proposes a mapping from a known source domain to a target domain, separates transferable relations from domain-specific facts, derives bounded target-domain hypotheses, and determines whether the transfer is supported, restricted, rejected or still unknown.

The target is not superficial similarity. The target is justified reuse of relational, procedural, causal or mathematical structure under explicit mapping conditions.

**Core rule:** a source-domain algorithm is not a target-domain algorithm until the mapping, target assumptions, invariants, units, causal semantics, boundary conditions and target validation obligations have been made explicit and independently checked.

## 2. Research basis and design implications

1. **Transfer learning and analogical inference are related but distinct.** Combs, Lu and Bihl (2023) compare feature/data-oriented transfer learning with relational structure mapping in analogical inference. IThink must not collapse feature similarity and relational correspondence into one similarity score. DOI: https://doi.org/10.3390/algorithms16030146.
2. **Structured relational representations can support cross-domain generalization.** Doumas et al. (2022) present a computational theory in which relational representations support analogical inference across domains. The design implication is to represent objects, roles, relations and higher-order structure explicitly, not merely match names or surface attributes. DOI: https://doi.org/10.1037/rev0000346.
3. **Cross-domain analogy can generate candidate domain theories.** Klenk and Forbus (2009) describe Domain Transfer via Analogy: align worked solutions, construct a domain mapping, use it to initialize a target theory, then derive further conjectures and add them only after verification. DOI: https://doi.org/10.1016/j.cogsys.2008.09.005.
4. **Causal structure matters to analogical inference.** Lee and Holyoak (2010) argue that causal models interact with structural mapping and guide target inference. IThink must check causal direction, enabling/preventing relations, mechanism and intervention assumptions rather than transfer graph shape alone. https://escholarship.org/uc/item/0v57421j.
5. **Negative transfer is a real failure mode.** Zhang et al. (2023) survey cases where using source-domain knowledge harms target-domain performance, and discuss source selection, safe transfer and mitigation. IThink therefore requires explicit negative-transfer detection and a reject/abstain path. DOI: https://doi.org/10.1109/JAS.2022.106004.
6. **Structural analogy is not deductive proof.** A mapping can be structurally coherent while projected facts are false in the target. Each projected inference remains a hypothesis until target evidence or proof supports it.

These sources motivate the design; they do not prove that the proposed IThink mechanisms have been implemented or validated.

## 3. Scope and non-goals

### 3.1 In scope
- discover source-domain knowledge candidates relevant to a target task;
- distinguish feature similarity, relational analogy, causal correspondence, mathematical isomorphism and procedural similarity;
- build typed, partial and versioned source-to-target mappings;
- identify invariant, adaptable, target-specific, forbidden and unknown elements;
- detect incompatible assumptions, units, scales, topology, dynamics and authority;
- generate target-domain conjectures and algorithm candidates;
- evaluate positive and negative transfer;
- design target-specific validation and counterexample search;
- learn applicability boundaries and transfer failure patterns;
- retain source/target provenance and mapping history;
- propose reusable algorithm schemas only after evidence and review.

### 3.2 Out of scope
- automatic copying of source-domain code or parameters into target domain;
- assuming shared labels imply shared meanings;
- treating analogical similarity as causal proof;
- treating source-domain validation as target-domain validation;
- silently changing source or target canonical algorithms;
- automatic skill registration, competency promotion, permission change or runtime activation;
- replacing AL-071 applicability authority, AL-050 evidence, AL-073 registry or AL-272-30 verification;
- unrestricted physical experimentation or live industrial control.

## 4. Canonical integration and ownership

AL-272-32 is a governed reasoning procedure, not a second world model, knowledge registry, applicability authority or evidence database.

- AL-113 owns canonical world-model entities and relations.
- AL-050 owns evidence identity, provenance and lifecycle.
- AL-071 owns applicability, risk, authority and guardrails.
- AL-107 owns uncertainty and abstention.
- AL-121 owns composition contracts.
- AL-122 owns causal/latent explanation comparison where relevant.
- AL-164 owns dynamic latent-state reconstruction.
- AL-210 owns multi-method construct validity.
- AL-272-26 owns semantic operation identity/decomposition.
- AL-272-29 owns source-to-algorithm semantic compilation.
- AL-272-30 owns verification claims, counterexamples and replay.
- AL-272-31 owns repair and regression-memory workflow.
- AL-073 owns skill/competency registration and promotion.

The logical records described below are projections/relations over canonical stores. Inspect existing SQL schema and APIs before proposing migrations. Do not create a duplicate ontology or provenance ledger.

## 5. Fundamental concepts and distinctions

### 5.1 Domain
A domain is a versioned, bounded description of a class of problems, entities, relations, laws, operating conditions, assumptions, units, constraints, instruments and evidence.

Domain descriptors include:
- domain identity and version;
- task/problem family;
- ontology/vocabulary reference;
- entities, types and roles;
- relevant state variables;
- causal/mechanistic relations;
- mathematical laws/equations and their conditions;
- units, coordinate frames and scales;
- operating envelope and boundary conditions;
- temporal/spatial scale;
- uncertainty and evidence quality;
- safety, legal and authority constraints;
- known exceptions and open questions.

A domain label alone is insufficient to establish a transfer mapping.

### 5.2 Source and target
- **Source domain:** the domain in which a candidate principle, operation or algorithm has evidence.
- **Target domain:** the domain to which the candidate knowledge may be transferred.
- **Source artifact:** exact versioned algorithm, proof, model, procedure or worked example.
- **Target task:** the specific problem and objective requiring a solution.

One source may map to multiple targets; one target may require multiple sources. Every mapping is separately versioned and justified.

### 5.3 Transferable knowledge units
- RELATIONAL_SCHEMA — abstract roles and relations.
- PROCEDURAL_PATTERN — ordered or partially ordered operations.
- CAUSAL_MECHANISM — evidenced cause-effect structure and conditions.
- MATHEMATICAL_STRUCTURE — equation, invariant, symmetry or transformation with domain.
- CONTROL_PATTERN — feedback/feedforward/estimation structure and assumptions.
- CONSTRAINT_PATTERN — preconditions, invariants, safety bounds.
- REPRESENTATION_PATTERN — data structure, state decomposition or encoding.
- HEURISTIC — defeasible strategy with known limits.
- PARAMETERIZATION — domain-specific values; never assumed transferable.
- EMPIRICAL_FACT — observation tied to its source domain and evidence.

### 5.4 Transfer classification
Each knowledge unit is classified:
- INVARIANT_CANDIDATE;
- STRUCTURE_PRESERVING_MAPPING;
- ADAPTABLE_TEMPLATE;
- TARGET_SPECIFIC;
- SOURCE_SPECIFIC;
- FORBIDDEN_TO_TRANSFER;
- UNKNOWN_CLASSIFICATION.

These are not confidence grades. A unit may change classification after new evidence, with history retained.

## 6. Input contract

A transfer case includes or explicitly marks unavailable:
1. target task, goal and success criteria;
2. target domain descriptor and version;
3. candidate source artifact and exact revision;
4. source domain descriptor and version;
5. evidence for source-domain validity and applicability;
6. operation identity and semantic roles;
7. source assumptions, preconditions, invariants and exceptions;
8. causal/mechanistic model, if claimed;
9. mathematical equations, units, coordinate frames and parameter meanings;
10. known target facts, constraints and evidence;
11. risk/authority class;
12. provenance references and uncertainty.

Missing information does not get filled by analogy. It remains UNKNOWN and can trigger acquisition, review or abstention.

## 7. Transfer case lifecycle

States:
- INTAKE;
- SOURCE_CANDIDATES_RETRIEVED;
- SOURCE_EVIDENCE_PENDING;
- DOMAIN_DESCRIPTORS_PENDING;
- MAPPING_CANDIDATE;
- MAPPING_REVIEW_REQUIRED;
- MAPPING_REJECTED;
- MAPPING_ACCEPTED_FOR_HYPOTHESIS_ONLY;
- TRANSFER_HYPOTHESES_GENERATED;
- TARGET_VALIDATION_PENDING;
- TARGET_VALIDATION_RUNNING;
- POSITIVE_TRANSFER_SUPPORTED;
- TRANSFER_RESTRICTED;
- NEGATIVE_TRANSFER_DETECTED;
- TRANSFER_INCONCLUSIVE;
- ABSTAINED;
- BLOCKED;
- REVIEW_REQUIRED;
- APPLICABILITY_PROPOSAL;
- SUPERSEDED.

No state named ACCEPTED means universal applicability. All acceptance is bounded by exact source/target versions, mapped elements, assumptions and validated target envelope.

## 8. Source retrieval and candidate selection

### 8.1 Retrieval signals
Retrieve possible source knowledge by:
- target task decomposition and operation identity;
- relational role structure;
- causal graph motifs and intervention semantics;
- mathematical structure and invariants;
- procedural dependencies and contracts;
- state-transition patterns;
- constraints and boundary relations;
- known analogical mappings and transfer outcomes;
- relevant negative-transfer records.

Lexical or feature similarity may aid retrieval but cannot establish a mapping.

### 8.2 Candidate diversity
Retain competing source candidates when more than one plausible structure exists. Include dissimilar-looking candidates when relational or mathematical structure may match. Do not return only nearest-neighbor results if retrieval method systematically excludes cross-representation analogies.

### 8.3 Source quality
A candidate source is qualified by evidence scope, provenance, independent reproduction, known failures, applicability boundaries, version, assumptions and known dependency overlap. A source algorithm that merely passed tests in its own domain is not thereby universally valid.

## 9. Domain representation and semantic alignment

### 9.1 Typed domain graph
Represent source and target with typed nodes and relations:
- entities and types;
- roles and role fillers;
- operations and state transitions;
- input/output relations;
- causal relations (cause, enable, inhibit, mediate, feedback);
- temporal/spatial relations;
- quantitative variables, units and transformations;
- preconditions, invariants and postconditions;
- exceptions, prohibitions and safety constraints;
- evidence and uncertainty links.

Reuse AL-113 entity/relation identities where available. Domain graph is a scoped projection, not a new world-model authority.

### 9.2 Mapping record
A mapping contains:
- source and target domain versions;
- source and target element IDs;
- relation type and direction;
- mapping rationale;
- structural consistency constraints;
- causal correspondence status;
- unit/dimension mapping;
- assumptions and scope;
- unmatched source/target elements;
- contradictions;
- evidence for and against;
- uncertainty;
- mapping algorithm/version;
- reviewer and decision.

Mapping types:
- EXACT_SEMANTIC_CORRESPONDENCE;
- ROLE_CORRESPONDENCE;
- STRUCTURAL_ANALOGY;
- CAUSAL_CORRESPONDENCE;
- MATHEMATICAL_ISOMORPHISM;
- PROCEDURAL_ANALOGY;
- PARTIAL_CORRESPONDENCE;
- NO_VALID_CORRESPONDENCE;
- UNRESOLVED.

Types may coexist for different elements but must not be conflated.

### 9.3 Structural consistency
A mapping must preserve declared relation signatures and constraints. If source relation R(a,b) maps to target R'(x,y), the mapping states which semantics are preserved and which differ. Higher-order relations (e.g. feedback around a system) may be relevant even when individual entities have no surface similarity.

### 9.4 Unmatched elements
Unmatched target elements are not ignored. They may be critical modifiers, missing mechanisms or harmless domain-specific details. Classify each as:
- REQUIRED_TARGET_EXTENSION;
- IRRELEVANT_TO_TRANSFER_SCOPE;
- CONTRADICTORY_TO_MAPPING;
- UNKNOWN_RELEVANCE.

## 10. Invariant discovery and transfer classification

### 10.1 Candidate invariant discovery
Candidate invariants arise from:
- multiple independently evidenced source-target pairs;
- formal structural relations;
- conservation laws or mathematical symmetries with stated conditions;
- common causal mechanisms;
- stable procedural dependencies;
- repeated verified transformations;
- counterexample-tested hypotheses.

Repeated similarity is not enough. Establish the exact conditions under which the invariant is expected to hold.

### 10.2 Invariant record
Every candidate invariant includes:
- formal or operational statement;
- source/target observations supporting it;
- scope and assumptions;
- conditions and exceptions;
- counterexamples and failed domains;
- derivation method;
- independent evidence status;
- falsification conditions;
- confidence/uncertainty dimensions separately;
- review and owner.

### 10.3 Classification rules
- INVARIANT_CANDIDATE: structural or law-like relation hypothesized to persist.
- STRUCTURE_PRESERVING_MAPPING: correspondence preserves declared formal relations.
- ADAPTABLE_TEMPLATE: reusable procedure requiring target parameterization or operations.
- TARGET_SPECIFIC: meaning/behavior depends on target facts.
- SOURCE_SPECIFIC: cannot be inferred in target.
- FORBIDDEN_TO_TRANSFER: violates target constraints or has explicit authority/safety prohibition.
- UNKNOWN_CLASSIFICATION: evidence insufficient.

Do not force all source elements into a transfer category.

## 11. Causal and mathematical transfer checks

### 11.1 Causal correspondence
Where a transfer claims a causal mechanism, compare:
- causal direction;
- enabling and inhibiting causes;
- mediators;
- feedback loops and delays;
- confounders and selection effects;
- interventions and their meaning;
- mechanism stability under target conditions;
- alternative target mechanisms.

A graph-shape match without mechanism evidence is STRUCTURAL_ANALOGY, not CONFIRMED_CAUSAL_CORRESPONDENCE.

### 11.2 Mathematical structure
For equations and invariants:
- identify variable meanings and dimensions;
- verify dimensional consistency;
- map coordinate frames and orientation;
- distinguish scalar, vector, tensor and operator roles;
- compare sign conventions and boundary conditions;
- check parameter meaning, not only parameter names;
- identify approximation assumptions and valid ranges;
- verify singularities, stability and numerical conditioning;
- state whether mapping is exact, approximate or heuristic.

A formal isomorphism between abstract expressions does not guarantee that the mapped variables represent the same physical quantities.

### 11.3 Unit and parameter safety
No numeric parameter, threshold, gain, coefficient, unit conversion or material constant transfers by default. Parameter transfer requires an explicit mapping and target evidence. Unknown units block quantitative execution.

## 12. Transfer hypothesis generation

Each projected inference is a separate hypothesis:
- target claim;
- source evidence and mapped source elements;
- mapping path;
- target assumptions;
- expected target observations;
- predicted consequences;
- disconfirming observations;
- alternative explanations;
- required target measurements/tests;
- risk and authority;
- status and uncertainty.

Hypothesis statuses: DRAFT, TESTABLE, SUPPORTED, WEAKENED, REFUTED, INCONCLUSIVE, SUPERSEDED.

Do not copy source-domain conclusions wholesale. Transfer only the explicitly mapped relations; derive target-specific implications from target premises.

## 13. Target adaptation and algorithm synthesis

### 13.1 Adaptation plan
For each candidate, identify:
- unchanged abstract operations;
- operations requiring target-specific implementation;
- parameters requiring target derivation;
- new target operations;
- removed source-only operations;
- changed preconditions/postconditions;
- new exceptions and failure modes;
- safety/authority constraints;
- required evidence and tests.

### 13.2 Candidate algorithm
A target candidate references:
- source algorithm revision;
- mapping revision;
- target domain/task revision;
- transformation ledger;
- AL-272-29 semantic compilation artifacts where applicable;
- AL-121 composition contracts;
- target-specific operation graph;
- explicit unknowns and assumptions;
- validation obligations;
- exact candidate hash.

It is a new candidate, not a mutation of the source algorithm.

### 13.3 No silent parameterization
Any parameter derived from source is tagged TRANSFERRED_WITH_EVIDENCE, RECOMPUTED_FOR_TARGET, CALIBRATION_REQUIRED, or UNKNOWN. CALIBRATION_REQUIRED and UNKNOWN prevent claims of target readiness.

## 14. Negative transfer and incompatibility detection

### 14.1 Negative-transfer definition
Negative transfer occurs when using source knowledge worsens target performance or validity relative to an appropriate target baseline, or introduces violations absent from a target-specific approach.

The baseline must be explicit and fair. No improvement over a weak or incomparable baseline is not itself proof of negative transfer; it may be inconclusive.

### 14.2 Failure classes
- SEMANTIC_ROLE_MISMATCH;
- CAUSAL_DIRECTION_MISMATCH;
- MECHANISM_MISMATCH;
- UNIT_OR_DIMENSION_MISMATCH;
- SCALE_OR_TIMESCALE_MISMATCH;
- BOUNDARY_CONDITION_MISMATCH;
- TOPOLOGY_OR_CONNECTIVITY_MISMATCH;
- PARAMETER_MEANING_MISMATCH;
- STATE_OBSERVABILITY_MISMATCH;
- CONTROL_AUTHORITY_MISMATCH;
- OBJECTIVE_OR_REWARD_MISMATCH;
- DISTRIBUTION_SHIFT;
- HIDDEN_CONFOUNDING;
- SAFETY_OR_LEGAL_CONFLICT;
- INSUFFICIENT_TARGET_EVIDENCE;
- BASELINE_INCOMPARABILITY.

### 14.3 Detection
Compare candidate against:
- target-specific baseline;
- no-transfer baseline;
- alternative source mappings;
- constraint and invariant checks;
- target counterexamples;
- sensitivity to mapping assumptions;
- held-out target cases;
- boundary/rare states;
- failure consequences and risk.

### 14.4 Response
On negative transfer:
- stop further propagation of the affected mapping;
- preserve the failed candidate and evidence;
- identify which transferred units caused harm;
- distinguish mapping error from adaptation error and validation error;
- narrow applicability or reject mapping;
- create regression obligations through AL-272-31;
- retain negative knowledge with exact scope.

Do not globally blacklist a source algorithm because one target mapping failed.

## 15. Validation protocol

1. Pin source artifact and source domain version.
2. Verify source evidence and applicability.
3. Pin target task, domain and baseline.
4. Construct and review mapping.
5. Enumerate preserved, adapted, target-specific, forbidden and unknown units.
6. Verify units, causal direction, mathematical assumptions and constraints.
7. Generate target hypotheses.
8. Build target candidate with transformation lineage.
9. Define target-specific properties and contracts.
10. Validate against target examples and counterexamples through AL-272-30.
11. Compare with target-specific and no-transfer baselines.
12. Run holdout and boundary challenges.
13. Check negative transfer and unintended side effects.
14. Obtain independent reconstruction/review where warranted.
15. Update applicability proposal through AL-071 and evidence through AL-050.
16. Request canonical skill/algorithm promotion only through AL-073 and its authorized owner.

A source-domain pass is never counted as a target-domain pass.

## 16. Transfer result vector

Report dimensions separately:
- mapping structural consistency;
- semantic correspondence;
- causal correspondence;
- mathematical/unit validity;
- source evidence quality;
- target evidence quality;
- assumption compatibility;
- target contract conformance;
- target validation results;
- baseline comparability;
- negative-transfer risk;
- applicability envelope;
- independent review;
- authority/safety state.

Overall states:
- RETRIEVAL_CANDIDATE;
- MAPPING_HYPOTHESIS;
- STRUCTURALLY_MAPPED;
- HYPOTHESIS_ONLY;
- TARGET_VALIDATION_PENDING;
- POSITIVE_TRANSFER_SUPPORTED_WITHIN_SCOPE;
- TRANSFER_RESTRICTED;
- NEGATIVE_TRANSFER_DETECTED;
- TRANSFER_REJECTED;
- TRANSFER_INCONCLUSIVE;
- ABSTAINED;
- BLOCKED;
- REVIEW_REQUIRED;
- APPLICABILITY_PROPOSAL;
- CANONICAL_PROMOTION_REQUESTED;
- SUPERSEDED.

No scalar transfer score can override a failed critical constraint.

## 17. Applicability envelope

Every supported transfer is accompanied by an explicit envelope:
- target domain/version;
- task family and operation identity;
- allowed state/input ranges;
- units and coordinate conventions;
- assumptions;
- environmental/operating conditions;
- excluded conditions;
- known counterexamples;
- safety/risk class;
- evidence set and independence;
- validation method and coverage;
- validity period or review trigger;
- unresolved uncertainty.

Changes in domain, model, instrument, material, operating envelope, software version or governing constraints may invalidate applicability and trigger reassessment.

## 18. Transfer memory and reuse

Transfer memory is a governed retrieval projection over canonical AL-050/AL-113 records and AL-073/AL-121 algorithm/skill identities.

Logical memory roles:
- DOMAIN_DESCRIPTOR;
- SOURCE_TARGET_MAPPING;
- TRANSFER_INVARIANT_CANDIDATE;
- TRANSFER_HYPOTHESIS;
- ADAPTATION_PATTERN;
- NEGATIVE_TRANSFER_CASE;
- APPLICABILITY_ENVELOPE;
- TRANSFER_REVIEW_DECISION.

Every item preserves provenance, version, evidence, uncertainty, source/target scope and supersession lineage. Similarity retrieval can suggest a mapping but cannot automatically apply it.

## 19. Human, safety and authority boundaries

- All target-domain transfer is hypothesis generation until target evidence is acquired.
- Transfer to medical, legal, financial, safety-critical, physical or industrial-control domains requires domain-specific review and authority.
- No machine parameter or physical operation is activated by analogy.
- Human approval binds to exact source, target, mapping and candidate hashes, scope and environment.
- Any change to those artifacts invalidates the approval binding.
- A mapping cannot grant itself access to restricted data or execution capabilities.
- Source text and imported artifacts remain untrusted data.
- No autonomous modification of canonical source algorithms, registry, permissions or production runtime.
- If evidence is insufficient, incompatible or unsafe, abstain.

## 20. Procedures

### AL272-32-01 — Target task decomposition
Resolve target objective into operation identities, constraints and success criteria using AL-272-26.

### AL272-32-02 — Source knowledge retrieval
Retrieve candidate source algorithms, examples, invariants and prior transfer outcomes using structural, causal and mathematical signals.

### AL272-32-03 — Source qualification
Check provenance, evidence scope, known failures and applicability. Reject unsupported universal claims.

### AL272-32-04 — Domain descriptor construction
Build source and target domain descriptors with explicit unknowns and versions.

### AL272-32-05 — Typed domain graph projection
Project entities, roles, relations, operations, constraints and evidence from canonical AL-113/AL-050 data.

### AL272-32-06 — Structural alignment
Propose correspondences between source and target roles/relations. Preserve unmatched elements and mapping alternatives.

### AL272-32-07 — Mapping consistency validation
Check type signatures, relation direction, higher-order consistency and contradictions.

### AL272-32-08 — Transfer unit classification
Classify each source unit as invariant candidate, mapped structure, adaptable template, source-specific, target-specific, forbidden or unknown.

### AL272-32-09 — Invariant candidate extraction
Propose relational/mathematical/procedural invariants with scope, assumptions and falsification conditions.

### AL272-32-10 — Causal correspondence assessment
Compare mechanisms, direction, mediators, inhibitors, feedback, delays and interventions.

### AL272-32-11 — Mathematical and dimensional audit
Check units, dimensions, coordinate frames, parameters, boundary conditions, approximations and numerical validity.

### AL272-32-12 — Target hypothesis projection
Generate individual, falsifiable target-domain hypotheses from mapped source relations and target premises.

### AL272-32-13 — Alternative mapping generation
Retain competing source mappings and compare their predicted target consequences.

### AL272-32-14 — Adaptation plan generation
Specify unchanged, adapted, new, removed and unknown operations and parameters.

### AL272-32-15 — Candidate algorithm synthesis
Build immutable target candidate with source/mapping/target lineage and explicit semantic changes.

### AL272-32-16 — Target baseline construction
Define target-specific and no-transfer baselines with comparable objectives, data and resource constraints.

### AL272-32-17 — Negative-transfer challenge
Search for target regressions, contract violations, boundary failures and harm relative to baseline.

### AL272-32-18 — Counterexample-guided mapping revision
Use target counterexamples to revise or reject mapping hypotheses through AL-272-30/31 without rewriting history.

### AL272-32-19 — Target-domain verification
Delegate candidate correctness and counterexample replay to AL-272-30; retain domain scope.

### AL272-32-20 — Independent reconstruction
Re-derive target mapping/candidate independently where risk warrants; record shared assumptions and tool dependencies.

### AL272-32-21 — Applicability envelope construction
Record validated domain, task, assumptions, ranges, exclusions, evidence and review triggers.

### AL272-32-22 — Transfer memory update
Persist evidence-linked mapping and negative-transfer outcomes through canonical storage.

### AL272-32-23 — Human/domain review
Present mapping, assumptions, target validation, negative results, uncertainty and exact hashes.

### AL272-32-24 — Canonical promotion request
Prepare proposal for AL-073/owning algorithm maintainer; no automatic registration or promotion.

### AL272-32-25 — Transfer invalidation monitoring
Detect changed assumptions, domain versions, instruments, parameters, operating envelopes or constraints that invalidate prior mappings.

### AL272-32-26 — Generalization rule proposal
Derive bounded reusable schemas from multiple independently validated transfers; retain exceptions and counterexamples.

## 21. Invariants

1. Every transfer case pins source and target versions.
2. Every source artifact has an immutable revision identity.
3. Source-domain validation is not target-domain validation.
4. Domain labels alone do not establish correspondence.
5. Feature similarity and relational mapping remain distinct.
6. Mapping is typed and versioned.
7. Unmatched elements remain explicit.
8. Contradictions cannot be silently discarded.
9. Structural analogy is not causal proof.
10. Causal transfer requires mechanism and scope evidence.
11. Relation direction is preserved or explicitly transformed.
12. Mathematical mapping checks dimensions and units.
13. Parameters do not transfer by default.
14. Unknown units block quantitative execution.
15. Preconditions and boundary conditions remain explicit.
16. Invariants include scope and falsification conditions.
17. Candidate hypotheses remain separate from confirmed target facts.
18. Every projected inference has target validation obligations.
19. Target candidate has new immutable identity.
20. Source algorithm is never mutated by transfer.
21. Adaptation ledger records all changed operations and parameters.
22. Target-specific baseline is explicit and comparable.
23. Negative transfer is actively tested.
24. Negative-transfer outcomes retain exact target context.
25. A failed mapping is not globally generalized to all targets.
26. Similarity retrieval never auto-applies an algorithm.
27. Transfer memory uses canonical stores and identities.
28. Applicability envelope is bounded and versioned.
29. Any material domain change triggers reassessment.
30. AL-071 retains applicability and authority ownership.
31. AL-050 retains evidence/provenance ownership.
32. AL-113 retains world-model ownership.
33. AL-073 retains skill registration/promotion ownership.
34. AL-272-30 retains verification ownership.
35. AL-272-31 retains repair/regression ownership.
36. Safety-critical/physical transfer requires separate review.
37. No scalar transfer score overrides a critical failure.
38. Conflicting mappings remain visible.
39. Insufficient evidence leads to uncertainty or abstention.
40. Human approval binds to exact source/target/mapping/candidate hashes.
41. No autonomous production execution or canonical mutation occurs.
42. Generalization rules require independent cases and explicit exceptions.
43. Correlated cases do not count as independent evidence.
44. Transfer conclusions state exact applicability envelope.
45. No universal transfer claim follows from a finite target test set.

## 22. Acceptance criteria

- Source and target domain descriptors are explicit and versioned.
- Structural, causal, mathematical and procedural mappings are distinguishable.
- Mapping records retain unmatched and contradictory elements.
- Transfer units are classified without forcing unknowns into a positive class.
- Parameters and units are independently checked.
- Every target inference is a falsifiable hypothesis.
- Candidate algorithm has immutable source/mapping/target lineage.
- Target baseline is comparable and explicit.
- Negative transfer is actively challenged.
- Applicability envelope names conditions and exclusions.
- Evidence and registry ownership remain canonical.
- Human review and authorization are separate from candidate generation.
- EXP-156 is executed before implementation is described as validated.

## 23. Open implementation questions

1. Which AL-113 graph projection supports domain-scoped typed relational alignment?
2. Which existing ontology/SQL schema represents units, dimensions, coordinate frames and physical quantities?
3. Which AL-050 evidence records distinguish source validity from target validation?
4. Which AL-121 contracts can express mapped operation pre/postconditions?
5. Which AL-272-26 operation identities are stable across different domain vocabularies?
6. How will causal mapping evidence link to AL-122/AL-164 records?
7. How will transfer baselines be selected and checked for comparability?
8. Which AL-272-30 fixtures can be reused as target counterexample witnesses?
9. How will mapping invalidation be triggered when domain descriptors change?
10. Which role approves transfer into AL-073 competency/skill registry?

Inspect existing schemas and implementations before creating migrations. This document does not claim that any of these interfaces currently exists.

## 24. References

- Combs, K., Lu, H., Bihl, T. J. (2023). *Transfer Learning and Analogical Inference: A Critical Comparison of Algorithms, Methods, and Applications*. Algorithms, 16(3), 146. https://doi.org/10.3390/algorithms16030146
- Doumas, L. A. A., Puebla, G., Martin, A. E., Hummel, J. E. (2022). *A Theory of Relation Learning and Cross-Domain Generalization*. Psychological Review, 129(5), 999–1041. https://doi.org/10.1037/rev0000346
- Klenk, M., Forbus, K. (2009). *Domain transfer via cross-domain analogy*. Cognitive Systems Research, 10(3), 240–250. https://doi.org/10.1016/j.cogsys.2008.09.005
- Lee, H. S., Holyoak, K. J. (2010). *Causal Models Interact with Structure Mapping to Guide Analogical Inference*. https://escholarship.org/uc/item/0v57421j
- Zhang, W., Deng, L., Zhang, L., Wu, D. (2023). *A Survey on Negative Transfer*. IEEE/CAA Journal of Automatica Sinica, 10(2), 305–329. https://doi.org/10.1109/JAS.2022.106004

References support the methodological motivation; they do not establish implementation, validation or universal applicability of this IThink specification.
