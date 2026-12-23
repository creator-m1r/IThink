# Research 47 — Cross-Skill Dependency Concentration, Change Propagation & Impact Coverage

**Research ID:** 47  
**Target:** AL-AR04-348 — Cross-Skill Capability Impact Coverage & Shared-Knowledge Exposure Audit  
**Status:** RESEARCH_GROUNDED / ARCHITECTURE_MAPPING_REQUIRED

## 1. Research question

When a canonical knowledge item, evidence basis, model, contract or foundational skill changes, how can IThink determine whether the existing impact graph covers all affected skills and capabilities, distinguish real dependency paths from mere topical similarity, and expose shared-knowledge concentration without duplicating dependency traversal or revision governance?

## 2. Research sources

### 2.1. Feature dependencies as change propagators

*Feature dependencies as change propagators: An exploratory study of software product lines* (Information and Software Technology, 2016).  
DOI: https://doi.org/10.1016/j.infsof.2015.08.009  
https://www.sciencedirect.com/science/article/abs/pii/S0950584915001512

The study analyzes additive changes in five evolving software product lines and 21 representations. It reports a strong relationship between feature dependencies and change propagation, but the effect differs among dependency types and is concentrated in some dependencies.

**Architecture transfer:** a shared knowledge dependency may expose many skills, but raw edge count or graph reachability is not a sufficient impact severity measure. The semantics and properties of each dependency path matter.

**Limit:** software product-line features are not scientific knowledge or cognitive skills; the empirical relationship cannot be directly converted into a universal IThink risk score.

### 2.2. Change impact analysis in microservice systems

*Change impact analysis in microservice systems: A systematic literature review* (Journal of Systems and Software, 2024).  
https://www.sciencedirect.com/science/article/pii/S0164121224002851

The review discusses propagation across interconnected services and the difficulty of understanding impact as systems grow. It describes reconstruction of dependency perspectives such as service dependency graphs from system artifacts.

**Architecture transfer:** IThink should reconcile independently maintained views of skills, compositions, knowledge consumers and impact assessments, and report when their coverage disagrees. A single local view may miss consumers represented in another subsystem.

**Limit:** service/API dependencies are not equivalent to epistemic support, skill applicability or capability composition.

### 2.3. Temporal graph models of change propagation

*To change or not to change? Modeling software system interactions using Temporal Graphs and Graph Neural Networks: A focus on change propagation* (Information and Software Technology, 2024), 166, 107368.  
DOI: https://doi.org/10.1016/j.infsof.2023.107368  
https://www.sciencedirect.com/science/article/pii/S0950584923002239

The work examines software interactions and change propagation using temporal graph representations.

**Architecture transfer:** dependency impact must be evaluated against a pinned temporal snapshot. A current relationship must not be retroactively applied to a historical skill execution, and historical relationships must not automatically be treated as active.

**Limit:** learned graph prediction is not a source of canonical truth or an authorization to change skills. AL-348 does not adopt a GNN or opaque predictor.

### 2.4. Traceability as a prerequisite for impact coverage

Mucha, J., Kaufmann, A. & Riehle, D. (2024). *A systematic literature review of pre-requirements specification traceability*. Requirements Engineering, 29, 119–141.  
DOI: https://doi.org/10.1007/s00766-023-00412-z  
https://link.springer.com/article/10.1007/s00766-023-00412-z

The review analyzes 77 articles and identifies traceability to the origins of requirements as a distinct problem from links to later development artifacts.

**Architecture transfer:** cross-skill impact completeness cannot be inferred from downstream code links alone. Skill-to-capability and skill-to-knowledge origin links must be visible and versioned, and missing links must be reported as coverage uncertainty.

**Limit:** traceability research does not itself specify the semantics of IThink's scientific knowledge graph.

### 2.5. Dependency analysis practice and change impact

*A practice-driven systematic review of dependency analysis solutions* (Empirical Software Engineering, 2011).  
DOI: https://doi.org/10.1007/s10664-011-9158-8  
https://link.springer.com/article/10.1007/s10664-011-9158-8

This review surveys dependency-analysis solutions and their use in change impact analysis, including program, component, requirement and architecture dependencies.

**Architecture transfer:** dependency representation and analysis must be matched to the artifact type and intended question. A single undifferentiated relation called DEPENDS_ON is not enough to distinguish evidence support, derivation, execution composition, interface use, constraint, and reference.

**Limit:** the survey is software engineering-focused and does not prescribe scientific semantics.

### 2.6. Dependency tests do not guarantee transitive safety

*Can we trust tests to automate dependency updates? A case study of Java Projects* (Journal of Systems and Software, 2021).  
https://www.sciencedirect.com/science/article/pii/S0164121221001941

The study examined dependency usage and test suites across Java projects. Its reported coverage and injected-fault results show that test suites may miss a substantial share of direct and transitive dependency faults, while impact analysis can uncover additional issues.

**Architecture transfer:** a cross-skill impact report must not equate "skill has tests" with "skill's dependency impact is covered". It must check whether tests exercise the affected dependency path, relevant contract clauses, versions and context.

**Limit:** results from the sampled Java projects and injected faults cannot be generalized as numerical performance estimates for IThink.

### 2.7. Pre-requirements traceability

Mucha et al. (2024), source above, is also relevant to cross-skill mapping: a capability label or natural-language similarity is not a traceable dependency. A declared link must have an origin, relation type, owner, scope and version.

## 3. Synthesis into engineering constraints

1. Reuse AL-065 and AL-272-76 for dependency graph construction and impact propagation; AL-348 must not implement a competing traversal engine.
2. Reuse AL-272-77 for owner/competency-bound review proposals; no dispatch is added.
3. Reuse AL-330 for change lifecycle and impact orchestration.
4. Reconcile graph impact findings with AL-073 skill registry snapshots and AL-121 composition declarations.
5. Reconcile evidence-to-contract trace paths with AL-347.
6. Classify dependencies by semantics: evidence support, derivation, contract assumption, precondition, guarantee basis, implementation use, composition, resource/interface, applicability constraint, contextual association and mere topical similarity.
7. Do not treat all edge types as transitive. Propagation rules must be owner-defined per relation type.
8. Preserve direct, indirect, joint, alternative and independent paths separately.
9. Use exact skill versions, contract hashes, claim/evidence revisions and graph snapshot tokens.
10. Distinguish active, historical, expired, superseded, retracted, unknown and conditional edges.
11. Measure impact coverage separately from impact severity, graph centrality, capability criticality and review urgency.
12. Shared dependency concentration is a review signal, not proof of fragility or invalidity.
13. Missing skill registrations, aliases, composition edges and consumer declarations remain explicit coverage gaps.
14. Test coverage is path-specific; existence of tests is not proof of dependency coverage.
15. Do not infer safety, scientific truth, runtime eligibility or skill revocation from impact exposure.
16. Every finding routes to canonical owners; AL-348 does not mutate canonical records.

## 4. Existing-owner boundaries

- AL-065 owns general knowledge dependency graph semantics, impact propagation, decision reassessment and safe retirement.
- AL-272-76 owns exact-version dependency impact analysis and governed revalidation routing in scientific dossiers.
- AL-272-77 owns deterministic owner/competency-bound impact review routing and human approval boundary.
- AL-330 owns governed knowledge/model revision lifecycle and change impact orchestration.
- AL-073 owns skill registry, capability metadata, skill identity/version and runtime invocation.
- AL-121 owns compositional skill contracts, composition graph and verification.
- AL-347 owns per-skill evidence-to-contract traceability audit.
- AL-335 owns cross-domain version/context compatibility and consumer eligibility.
- AL-348 is a read-only **cross-skill portfolio coverage audit**. It reconciles owner-produced impact subgraphs with skill registry, capability and composition snapshots, detects missing/ambiguous skill consumers, shared-knowledge concentration and path-specific validation gaps. It does not construct canonical dependency graphs, propagate impact, assign owners, decide revalidation or change eligibility.

## 5. Open questions

- How to define a canonical capability identity when several skills expose overlapping but non-equivalent abilities?
- How to detect undeclared skill dependencies without promoting semantic similarity into a canonical edge?
- How to represent joint support where several knowledge items are all required, versus alternative support where any one is sufficient?
- How to measure dependency concentration without conflating centrality with criticality?
- How to reconcile skill aliases and historical versions without silently merging identity?
- How to determine whether a regression suite covers the changed dependency path rather than merely the skill generally?
- How to model a foundational skill used by a composite skill through several intermediate compositions without double-counting exposure?
- Which owner defines relation-specific propagation rules for each dependency family?

## 6. References

1. Feature dependencies as change propagators (2016): https://doi.org/10.1016/j.infsof.2015.08.009
2. Change impact analysis in microservice systems (2024): https://www.sciencedirect.com/science/article/pii/S0164121224002851
3. Temporal graph change propagation (2024): https://doi.org/10.1016/j.infsof.2023.107368
4. Mucha, Kaufmann & Riehle (2024): https://doi.org/10.1007/s00766-023-00412-z
5. Practice-driven systematic review of dependency analysis (2011): https://doi.org/10.1007/s10664-011-9158-8
6. Dependency update test effectiveness (2021): https://www.sciencedirect.com/science/article/pii/S0164121221001941
