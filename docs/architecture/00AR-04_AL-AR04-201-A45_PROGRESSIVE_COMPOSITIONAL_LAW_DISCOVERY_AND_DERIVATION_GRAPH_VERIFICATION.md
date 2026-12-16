# AL-AR04-201-A45 — Progressive Compositional Law Discovery and Derivation-Graph Verification

**Identifier:** AL-201-A45  
**Версия:** 1.0  
**Статус:** L1 — подробная архитектурная спецификация; реализация, исполнение экспериментов и независимая валидация не заявляются.  
**Owner:** AL-201.  
**Interfaces:** AL-140-18 (physical law/equation candidate discovery), AL-140-21 (invariant and balance audit), AL-140-25 (model validation), AL-133-05/06/10/17/19/20 (abstraction and competing abstractions), AL-163 (cross-domain mapping), AL-201-A01–A40 (world/invariant lifecycle), AL-201-A44 (evidence-calibrated validity envelopes), AL-200 (experiment selection), AL-118 (retrieval of prior law candidates), AL-218 (memory/replay provenance).  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Audit finding and scope

Existing responsibilities were checked before adding this algorithm:

- AL-140-18 generates physical equation candidates from time series, candidate terms and physical priors. A45 does not replace equation discovery or numerical identification.
- AL-133 builds abstractions, invariant candidates, abstraction hierarchies, competing abstractions and governed versions. A45 does not own general abstraction or algorithm synthesis.
- AL-201-A40 recursively expands the library of regularity candidates from verified transformations. A45 gives this recursive expansion a specific, auditable operation: progressive composition of already typed knowledge units into larger candidate laws.
- AL-163 maps structure and causal relations across domains. A45 consumes approved mappings; it does not invent causal correspondences.
- AL-201-A44 certifies claim- and use-specific validity envelopes. A45 cannot issue or widen such certificates.
- AL-200 selects discriminating experiments. A45 submits competing composite-law predictions and uncertainty targets to AL-200.

**Gap:** the repository has equation discovery, abstraction, invariant discovery and recursive library expansion, but lacks a dedicated contract for composing a sequence of independently represented knowledge units into a progressively richer law while preserving derivation dependencies, assumption scopes, provenance, counterexamples and evidence strength at every intermediate stage.

A45 is a law-composition and derivation-verification coordinator. It does not assert that physical laws are always compositional, hierarchical or discoverable from finite data. The existence of a compositional candidate is a research hypothesis to test, not a universal premise.

## 2. Scientific motivation and limitations

Xia and Zhang (2026) describe Chain of Symbolic Regression (CoSR), which represents physical-law discovery as a progressive chain of interpretable knowledge units. Their article reports applications to selected fluid, convection, laser-material and aerodynamic scaling problems. This motivates testing progressive composition as one discovery strategy; the reported case studies do not establish that all domains admit such chains or that progressive search always outperforms direct discovery.

Cornelio et al. (2023) describe AI-Descartes, which combines data and background theory with symbolic regression and logical reasoning to distinguish candidate formulas that fit observed data similarly. This supports a separation between generating a candidate and checking whether it follows from accepted premises and constraints. It does not make every background premise true or every generated formula physically valid.

Cornelio et al. (2025/2026) argue that AI-generated scientific hypotheses require scalable, transparent verification. A45 therefore treats verification capacity, counterexample search, provenance and independent evidence as first-class outputs rather than optional post-processing.

Symbolic-regression surveys emphasize interpretability and the challenges of selecting concise formulas from broad expression spaces. A45 uses expression complexity as a search-control and tie-break metric only after dimensional, semantic, predictive and evidential requirements have been met; simplicity alone is never evidence of truth.

## 3. Formal object: a compositional law chain

A chain is a directed acyclic derivation graph, not merely a list of formulas.

`LawCompositionGraph = (graph_id, graph_version, nodes, typed_edges, assumptions, domains, evidence_refs, counterexamples, unresolved_obligations, provenance, status)`.

Each node is one of:

- `OBSERVATION_SUMMARY`: immutable measured/derived data summary;
- `DEFINED_QUANTITY`: typed quantity, state variable, operator or coordinate;
- `BACKGROUND_PREMISE`: externally sourced law, axiom, constitutive relation or declared assumption;
- `VALIDATED_RELATION`: a relation with a versioned validation record and explicit scope;
- `INTERMEDIATE_DERIVATION`: result of an explicit inference/composition rule;
- `COMPOSITE_LAW_CANDIDATE`: a new candidate relation assembled from prior nodes;
- `COUNTEREXAMPLE`: a reproducible witness against a claim or one of its assumptions;
- `VALIDITY_ASSESSMENT`: claim-specific scope and evidence assessment from AL-201-A44.

Every derivation edge identifies a rule, exact input nodes, required assumptions, variable bindings, type/unit substitutions, transformation context and produced obligations. Edges are immutable after graph registration; a changed rule or premise creates a new graph version.

## 4. Composition rule catalogue

A45 may propose a composite candidate only through an explicitly registered rule. Initial rule families:

1. **Substitution:** substitute a relation into another expression only when variable identity, dimensions, domain and side conditions are compatible.
2. **Algebraic combination:** add, multiply, divide or compose expressions only when operation preconditions and dimensional types are valid.
3. **Elimination:** eliminate an intermediate variable using compatible equations and retain all nonzero-denominator, branch and existence conditions.
4. **Balance composition:** combine mass, momentum, energy, charge or other balance statements only when system boundaries and flux conventions align.
5. **Conservation-to-dynamics:** derive a dynamic constraint from a conservation statement only under explicit regularity, boundary and source-term assumptions.
6. **Symmetry composition:** combine transformations or invariants only when the relevant group/action/composition conditions are verified.
7. **Regime-conditioned composition:** create a piecewise or hybrid relation only when regime predicates and transition semantics are explicit.
8. **Dimensionless composition:** combine dimensionless groups only after dimensional basis, independent variables and similarity assumptions are validated.
9. **Causal-chain composition:** compose causal mechanisms only when AL-163 supplies compatible direction, confounding and intervention assumptions; correlation alone cannot be promoted to a causal edge.
10. **Approximation composition:** combine approximations only with a valid error-propagation rule and explicit remainder/validity conditions.

An operator absent from the rule registry cannot be silently invented during execution. An unverified composition is stored as a proposal with unresolved obligations, not as a valid derivation.

## 5. Data contracts

### 5.1 LawKnowledgeUnit
- immutable `unit_id`, `unit_version`, unit kind and epistemic status;
- symbolic expression or typed relational statement;
- semantic definitions of every symbol and operator;
- units, dimensions, coordinate frame and sign conventions;
- domain, regime, horizon and intended use;
- assumptions, side conditions, exclusions and singularities;
- source observations, source laws and provenance references;
- evidence class, uncertainty and dependence group;
- counterexamples, unresolved obligations and reviewer status.

### 5.2 LawCompositionRule
- immutable `rule_id`, `rule_version`, rule family and formal definition;
- input arity and typed input signatures;
- variable-binding and substitution semantics;
- dimensional and semantic preconditions;
- domain-intersection and assumption-combination semantics;
- output type and expected proof obligations;
- exact/approximate status and error propagation method;
- soundness evidence or explicitly unproved status;
- test fixtures, implementation version and reviewer status.

### 5.3 LawCompositionRequest
- target phenomenon/question and intended use;
- candidate source units and permitted rule families;
- target variables, observed quantities, dimensions and domain;
- required explanatory/predictive properties;
- resource budget and maximum composition depth/branch count;
- forbidden assumptions and prohibited transfer routes;
- holdout partition and independent evidence requirements;
- provenance and request version.

### 5.4 CompositeLawCandidate
- candidate ID/version and canonical symbolic representation;
- complete derivation graph and ordered dependency closure;
- assumptions, side conditions, domain intersection and regime predicates;
- predicted observables and discriminating consequences;
- dimensional, algebraic and semantic verification results;
- error/uncertainty propagation and evidence dependencies;
- complexity description and alternative candidates;
- counterexamples, unresolved obligations and status;
- reproducibility manifest and reviewer state.

### 5.5 LawChainAssessment
- assessment ID/version and exact graph/candidate versions;
- derivation soundness status for each edge;
- source independence and data-leakage analysis;
- prediction/holdout results and comparator baselines;
- scope and validity-envelope reference;
- counterexample coverage and unexplored frontier;
- evidence class by claim, not one global score;
- unresolved assumptions, failures and limitations;
- recommendation: reject, revise, test, or submit for review.

## 6. Progressive composition protocol

### AL-201-A45-01 — Select eligible knowledge units
1. Retrieve candidate units through AL-118 using target phenomenon, symbols, relations, context and mechanism cues.
2. Resolve every candidate to an immutable version.
3. Exclude units with missing semantic definitions, dimensions or provenance from formal composition; they may remain exploratory inputs.
4. Separate formal premises, empirical relations, model assumptions, heuristics and unresolved hypotheses.
5. Check whether source units depend on the same observations, fitted model, solver or synthetic generator.
6. Preserve alternative units rather than selecting only the highest retrieval score.
7. Reject a unit whose scope does not overlap the request unless an explicit transfer assessment exists.
8. Return `NO_ELIGIBLE_KNOWLEDGE_UNITS` when no admissible inputs remain.

### AL-201-A45-02 — Normalize typed semantic interfaces
1. Build a symbol table for quantities, states, parameters, operators and coordinate frames.
2. Resolve aliases without merging semantically distinct quantities.
3. Verify units and dimensions for every expression term.
4. Verify sign conventions, reference frames, time variables and boundary orientation.
5. Record whether each symbol is observed, latent, controlled, derived or assumed.
6. Preserve alternative definitions when context changes meaning.
7. Identify hidden variables and unobserved inputs that block identifiability.
8. Return `COMPOSITION_TYPE_MISMATCH` or `SEMANTIC_BINDING_AMBIGUOUS` instead of guessing.

### AL-201-A45-03 — Construct the dependency-respecting composition frontier
1. Build a directed acyclic graph from eligible knowledge units and registered rules.
2. Enumerate only rule applications whose input signatures and preconditions match.
3. Compute the dependency closure of each candidate composition.
4. Prevent cycles in derivation edges; a candidate cannot justify one of its own premises.
5. Preserve distinct derivations that reach algebraically equivalent expressions.
6. Track shared source data and common assumptions across branches.
7. Bound depth, branching factor, expression size and CPU/memory consumption.
8. Persist the frontier so a budget-limited search can resume deterministically.
9. Return `COMPOSITION_FRONTIER_EMPTY` or `COMPOSITION_BUDGET_EXCEEDED` with explicit reason and remaining work.

### AL-201-A45-04 — Apply one explicit composition rule
1. Load the exact registered rule version and its preconditions.
2. Bind variables and verify semantic identity, dimensions and coordinate conventions.
3. Apply substitution, elimination, balance, symmetry, regime, dimensionless, causal or approximation composition as declared.
4. Preserve all branch conditions, singularities, nonzero constraints, existence conditions and regime predicates.
5. Intersect source domains only where the semantics justify intersection; do not silently assume a broader domain.
6. Propagate uncertainty and approximation errors using a justified method; otherwise mark the result unquantified.
7. Record a complete derivation edge with all premises and rule metadata.
8. If rule soundness is unproved, classify the result as a heuristic derivation candidate.
9. Return `COMPOSITION_PRECONDITION_FAILED` on any violated obligation.

### AL-201-A45-05 — Verify intermediate knowledge units
1. Canonicalize the expression without discarding semantic annotations.
2. Verify algebraic transformations using an exact symbolic method where supported.
3. Verify dimensional homogeneity and semantic type consistency.
4. Verify conservation/balance closure where applicable.
5. Verify invariance/equivariance obligations through AL-201 where applicable.
6. Check compatibility with source assumptions and regime predicates.
7. Compare with known equivalent relations using domain-aware equivalence, not string equality.
8. Store proof artifacts or explicit unproved obligations.
9. Do not assign a stronger evidence status than the derivation and premises justify.

### AL-201-A45-06 — Generate discriminating predictions
1. Derive observable predictions from the composite candidate and each important alternative.
2. Identify conditions under which candidates predict different signs, scalings, trajectories, thresholds or conservation residuals.
3. Separate predictions used to construct the candidate from predictions reserved for holdout testing.
4. Include limiting cases, dimensional extremes and regime transitions where mathematically meaningful.
5. Identify observations that could falsify the composite law rather than merely fit it.
6. Pass the ranked discrimination task to AL-200.
7. Record why a selected test separates candidates and which assumptions it probes.
8. Do not count simulations generated from the same fitted candidate as independent empirical evidence.

### AL-201-A45-07 — Test progressive generalization and alternative chains
1. Compare the candidate chain against direct equation discovery from AL-140-18.
2. Compare against individual source units, a no-composition baseline and alternative derivation chains.
3. Test on held-out conditions, independent model implementations and external domains as appropriate.
4. Evaluate predictive accuracy, structural recovery, dimensional correctness, stability, complexity and evidence provenance separately.
5. Check whether adding a knowledge unit improves explanation or prediction beyond its extra degrees of freedom.
6. Test whether a shorter chain hides exceptions or rare regimes.
7. Preserve failures and negative transfer results.
8. Do not treat successful fit as proof that the proposed derivation is the true physical mechanism.

### AL-201-A45-08 — Search for counterexamples and circular support
1. Search for counterexamples to every composite claim and each critical derivation edge.
2. Test source-domain boundaries, singularities, limiting cases and alternative regimes.
3. Check whether source evidence was reused as both premise and independent confirmation.
4. Detect shared datasets, shared preprocessing, shared code and shared model assumptions.
5. Search for an alternative model with equal or better predictions but different mechanism.
6. Minimize counterexamples while preserving the violated claim and preconditions.
7. Attach the counterexample to the narrowest justified claim; do not globally refute unrelated nodes.
8. Route boundary evidence to AL-201-A44 and mechanism mapping issues to AL-163.
9. Preserve unsearched regions as unknown.

### AL-201-A45-09 — Classify chain maturity and validity
1. Classify each derivation edge as formally verified, computationally checked, empirically supported, heuristic or unresolved.
2. Classify the composite candidate separately from each premise.
3. Check the exact intended use, target quantity, metric, tolerance and horizon.
4. Request an AL-201-A44 validity-envelope assessment; do not create a certificate locally.
5. Preserve independent evidence and dependence graph.
6. Distinguish predictive usefulness, derivability from premises and physical-law interpretation.
7. Record alternative explanations and falsifiers.
8. Return `CHAIN_VALIDITY_UNRESOLVED` when evidence does not justify a stronger classification.

### AL-201-A45-10 — Register, explain and govern the composition chain
1. Store the immutable derivation graph, rule versions, candidate and all evidence references.
2. Explain each composition step in terms of premises, operation, side conditions and consequences.
3. Show alternative chains, rejected branches and reasons for rejection.
4. Register the candidate in the law library without overwriting existing knowledge.
5. Require independent review before promotion to reusable knowledge.
6. Require human approval for persistent activation or use in production.
7. On later counterexample, suspend only affected claims and recompute dependent assessments.
8. Preserve all prior graph versions and replay inputs.

## 7. Evidence inheritance and non-circularity rules

1. A derived statement may be logically entailed by premises only if the composition rule is sound and all assumptions hold. This does not independently confirm the empirical truth of those premises.
2. A composite candidate cannot inherit a stronger empirical evidence status merely because it has many premises or derivation steps.
3. If all premises originate from one dataset or fitted model, the composite chain has that same evidence dependency; it is not an independent replication.
4. If one premise is approximate, the composite result must preserve its approximation conditions and propagate error when a justified bound exists.
5. If a necessary premise is unknown or disputed, the composite conclusion is conditional on that premise.
6. If a rule is heuristic, the resulting edge is heuristic even if its output expression fits the data.
7. Algebraic equivalence is scoped to the declared domains and side conditions; cancellation can change domains.
8. Derivation depth and expression complexity are not evidence strength.
9. A chain may be useful for explanation without being uniquely true or causally identified.
10. No chain becomes a physical law, active belief or production rule without the required review and promotion path.

## 8. Invariants and prohibitions

- **INV-201-A45-01:** every composite candidate has an immutable derivation DAG.
- **INV-201-A45-02:** every edge names an explicit versioned composition rule.
- **INV-201-A45-03:** no circular derivation is permitted.
- **INV-201-A45-04:** semantic types, units, frames and side conditions are preserved.
- **INV-201-A45-05:** assumptions and domains are propagated explicitly.
- **INV-201-A45-06:** source evidence dependencies are not counted as independent confirmation.
- **INV-201-A45-07:** a heuristic rule never produces a formally verified derivation status.
- **INV-201-A45-08:** composition cannot silently enlarge source validity domains.
- **INV-201-A45-09:** complexity is not truth and compactness is not proof.
- **INV-201-A45-10:** a candidate fit does not prove a causal mechanism.
- **INV-201-A45-11:** unknown premises remain unknown in derived conclusions.
- **INV-201-A45-12:** counterexamples remain attached to exact claim scope and graph version.
- **INV-201-A45-13:** resource exhaustion produces a partial frontier, not a negative scientific conclusion.
- **INV-201-A45-14:** no automatic persistent promotion, policy change, model mutation or physical actuation.

## 9. Error conditions and recovery

- `NO_ELIGIBLE_KNOWLEDGE_UNITS`: broaden retrieval or collect/define source units; do not invent premises.
- `COMPOSITION_TYPE_MISMATCH`: correct symbol/quantity bindings or reject the composition.
- `SEMANTIC_BINDING_AMBIGUOUS`: preserve alternatives and request disambiguating evidence.
- `COMPOSITION_FRONTIER_EMPTY`: no registered rule applies; propose a new rule for review, not runtime invention.
- `COMPOSITION_BUDGET_EXCEEDED`: persist frontier and resume later; mark unexplored candidates unknown.
- `COMPOSITION_PRECONDITION_FAILED`: preserve failed application and its exact violated condition.
- `DERIVATION_CYCLE_DETECTED`: reject the cycle and inspect dependency graph.
- `DOMAIN_INTERSECTION_EMPTY`: reject the chain for the requested domain or split contexts.
- `ERROR_PROPAGATION_UNAVAILABLE`: retain symbolic error terms or mark uncertainty unquantified.
- `SOURCE_EVIDENCE_DEPENDENCE_UNRESOLVED`: downgrade independence claims and retain dependency links.
- `CANDIDATE_EQUIVALENCE_UNRESOLVED`: preserve both expressions as alternatives.
- `COMPOSITE_COUNTEREXAMPLE_FOUND`: attach witness, minimize it and suspend only affected scope.
- `CHAIN_VALIDITY_UNRESOLVED`: request AL-201-A44 or additional AL-200 tests.
- `PROVENANCE_INCOMPLETE`: exclude from governed promotion until provenance is restored.

## 10. Acceptance scenarios

1. Substitution of two compatible relations produces a typed derivation with preserved assumptions.
2. Substitution fails when symbols have identical names but different semantic identities.
3. Algebraic cancellation preserves the excluded zero-denominator condition.
4. Elimination of an intermediate variable preserves all solution branches.
5. Two balance laws with inconsistent system boundaries cannot be composed.
6. A symmetry composition is accepted only when the transformation group conditions hold.
7. A piecewise relation preserves regime predicates and transition semantics.
8. Dimensionally incompatible terms are rejected before model fitting.
9. A causal-chain rule cannot consume a mere correlation as a causal mechanism.
10. An approximation chain preserves a valid error bound or explicitly reports that no bound is available.
11. A heuristic composition rule never yields a formal proof status.
12. A graph with a dependency cycle is rejected.
13. A composite candidate based on one dataset is not counted as independent confirmation.
14. The same source dataset reused through multiple abstraction levels is detected as shared evidence.
15. A composite law fits training data but fails holdout conditions; it remains unsupported for the failed scope.
16. Progressive composition is compared with direct AL-140-18 equation discovery.
17. A longer chain improves predictive performance but introduces unsupported assumptions; the trade-off is reported rather than silently accepted.
18. A concise expression hides a rare regime exception; the exception remains attached.
19. Two derivation chains produce algebraically equivalent candidates but different provenance; both histories are retained.
20. Two candidates are observationally indistinguishable on available data; the system reports non-identifiability.
21. A counterexample invalidates one edge and dependent composite candidates but not unrelated source units.
22. A target domain lies outside the AL-201-A44 envelope; no transfer certificate is issued.
23. A new domain requires AL-163 mapping; the composition is conditional until mapping validation.
24. Search budget exhaustion preserves the frontier and does not imply no composite law exists.
25. Human review rejects a candidate; no persistent promotion occurs.
26. A rule version changes; old derivation graphs remain reproducible and new chains use the new version.
27. A source premise is suspended after new evidence; dependent composite candidates are marked for reassessment.
28. Identical replay inputs, rule versions and deterministic configuration reproduce the same graph.

## 11. CPU-first implementation sequence

M0: typed `LawKnowledgeUnit` and immutable version references.  
M1: registered `LawCompositionRule` catalogue with precondition evaluators.  
M2: deterministic derivation DAG and cycle detection.  
M3: symbol identity, dimensional and semantic checking.  
M4: exact algebraic simplification for a bounded expression subset.  
M5: assumption/domain propagation and branch-condition preservation.  
M6: dependency graph for data, models, solvers and background premises.  
M7: candidate frontier, deterministic budgets and resumable search.  
M8: counterexample and holdout adapters.  
M9: AL-201-A44 envelope and AL-200 experiment-selection integration.  
M10: reviewer workflow, immutable registration and regression replay.

The first implementation should use a deliberately bounded operator grammar and explicit deterministic procedures. It must not depend on a GPU or a neural model to establish correctness. Symbolic algebra, numeric solvers and external discovery systems may propose candidates, but each output must pass the typed rule and evidence contracts. When a supported proof method is unavailable, the system must report the missing obligation rather than imitate a proof.

## 12. Validation metrics and experiment requirements

Measure separately:

- valid composition rate and invalid-composition rejection rate;
- dimensional/semantic error detection;
- derivation-edge soundness on fixtures with known results;
- circular-support detection rate;
- source-data dependence detection;
- candidate novelty after domain-aware equivalence checking;
- holdout predictive error and structural recovery;
- false discovery rate and false law promotion rate;
- counterexample discovery/minimization rate;
- chain depth, branch count, expression complexity and search cost;
- reproducibility under deterministic replay;
- CPU time, memory, frontier size and partial-work recovery.

Do not collapse these into one score. In particular, a high equation-fit score cannot compensate for a derivation cycle, invalid dimensions, leakage or failed scope validation.

## 13. Research references

1. Xia, M. & Zhang, W. (2026). “Data-driven progressive discovery of physical laws.” *Physical Review Research*, 8, 043120. DOI: https://doi.org/10.1103/f2kp-pp4q. CoSR develops a progressive chain of interpretable knowledge units and reports selected physical/engineering case studies; generality beyond those cases remains an open question.
2. Cornelio, C. et al. (2023). “Combining data and theory for derivable scientific discovery with AI-Descartes.” *Nature Communications*, 14, 1777. DOI: https://doi.org/10.1038/s41467-023-37236-y. Combines data, background theory, symbolic regression and logical reasoning to distinguish candidate formulas; premise validity remains an explicit dependency.
3. Cornelio, C., Ito, T., Cory-Wright, R., Dash, S. & Horesh, L. (2025/2026). “The Need for Verification in AI-Driven Scientific Discovery.” *Philosophical Transactions of the Royal Society A*. DOI: https://doi.org/10.1098/rsta.2024.0591. Discusses the need for transparent and rigorous verification as AI increases hypothesis generation.
4. Makke, N. & Chawla, S. (2024). “Interpretable scientific discovery with symbolic regression: a review.” *Artificial Intelligence Review*, 57, 2. DOI: https://doi.org/10.1007/s10462-023-10622-0. Reviews symbolic regression for interpretable equation discovery and its methodological challenges.

These sources motivate selected design choices; they do not prove A45 is implemented, that compositional discovery is universally appropriate, or that a candidate chain is a true physical law.

**Current maturity:** L1 specification only. No implementation, benchmark execution, empirical validation, independent replication or physical-law certification is claimed.