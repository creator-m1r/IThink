# AL-631 — Integrity Invariants and Read-Only Assessment Projections

**Status:** L1 specification; all invariants are normative assessment obligations, not evidence that they have been executed.
**Ownership:** AL-631 assesses procedure artifacts only. Canonical source data, revision, proof, evidence and dependency semantics remain with their existing owners.

## 1. Invariant catalogue

### Artifact identity
**Domain rule:** The assessment must pin one canonical owner, stable identity, exact revision and digest before any semantic finding.
- **INV-631-001:** The assessed artifact identity item has an exact source reference and is bound to the pinned target revision.
- **INV-631-002:** The artifact identity finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-003:** The artifact identity assessment states the method and assumptions under which its result holds.
- **INV-631-004:** An unresolved artifact identity premise is never silently converted into an accepted fact.
- **INV-631-005:** The artifact identity result preserves the original claim scope, context and modality.
- **INV-631-006:** The artifact identity assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-007:** Any artifact identity counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-008:** The artifact identity result does not modify the canonical source artifact or another owner's record.
- **INV-631-009:** A change to a dependency relevant to artifact identity invalidates the finding until its validity is reassessed.
- **INV-631-010:** The artifact identity output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Provenance
**Domain rule:** Every derived or supporting statement must retain a resolvable origin and transformation path.
- **INV-631-011:** The assessed provenance item has an exact source reference and is bound to the pinned target revision.
- **INV-631-012:** The provenance finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-013:** The provenance assessment states the method and assumptions under which its result holds.
- **INV-631-014:** An unresolved provenance premise is never silently converted into an accepted fact.
- **INV-631-015:** The provenance result preserves the original claim scope, context and modality.
- **INV-631-016:** The provenance assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-017:** Any provenance counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-018:** The provenance result does not modify the canonical source artifact or another owner's record.
- **INV-631-019:** A change to a dependency relevant to provenance invalidates the finding until its validity is reassessed.
- **INV-631-020:** The provenance output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Semantic segmentation
**Domain rule:** Assessment units must preserve source spans and structural context; ambiguous segmentation remains unresolved.
- **INV-631-021:** The assessed semantic segmentation item has an exact source reference and is bound to the pinned target revision.
- **INV-631-022:** The semantic segmentation finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-023:** The semantic segmentation assessment states the method and assumptions under which its result holds.
- **INV-631-024:** An unresolved semantic segmentation premise is never silently converted into an accepted fact.
- **INV-631-025:** The semantic segmentation result preserves the original claim scope, context and modality.
- **INV-631-026:** The semantic segmentation assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-027:** Any semantic segmentation counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-028:** The semantic segmentation result does not modify the canonical source artifact or another owner's record.
- **INV-631-029:** A change to a dependency relevant to semantic segmentation invalidates the finding until its validity is reassessed.
- **INV-631-030:** The semantic segmentation output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Terminology
**Domain rule:** Every material term occurrence must resolve to a context-valid definition or remain explicitly unresolved.
- **INV-631-031:** The assessed terminology item has an exact source reference and is bound to the pinned target revision.
- **INV-631-032:** The terminology finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-033:** The terminology assessment states the method and assumptions under which its result holds.
- **INV-631-034:** An unresolved terminology premise is never silently converted into an accepted fact.
- **INV-631-035:** The terminology result preserves the original claim scope, context and modality.
- **INV-631-036:** The terminology assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-037:** Any terminology counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-038:** The terminology result does not modify the canonical source artifact or another owner's record.
- **INV-631-039:** A change to a dependency relevant to terminology invalidates the finding until its validity is reassessed.
- **INV-631-040:** The terminology output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Types and units
**Domain rule:** Values must preserve compatible type, dimension, frame, cardinality and nullability across use.
- **INV-631-041:** The assessed types and units item has an exact source reference and is bound to the pinned target revision.
- **INV-631-042:** The types and units finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-043:** The types and units assessment states the method and assumptions under which its result holds.
- **INV-631-044:** An unresolved types and units premise is never silently converted into an accepted fact.
- **INV-631-045:** The types and units result preserves the original claim scope, context and modality.
- **INV-631-046:** The types and units assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-047:** Any types and units counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-048:** The types and units result does not modify the canonical source artifact or another owner's record.
- **INV-631-049:** A change to a dependency relevant to types and units invalidates the finding until its validity is reassessed.
- **INV-631-050:** The types and units output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Atomicity
**Domain rule:** Each independently assessable obligation must be identifiable without rewriting or losing source identity.
- **INV-631-051:** The assessed atomicity item has an exact source reference and is bound to the pinned target revision.
- **INV-631-052:** The atomicity finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-053:** The atomicity assessment states the method and assumptions under which its result holds.
- **INV-631-054:** An unresolved atomicity premise is never silently converted into an accepted fact.
- **INV-631-055:** The atomicity result preserves the original claim scope, context and modality.
- **INV-631-056:** The atomicity assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-057:** Any atomicity counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-058:** The atomicity result does not modify the canonical source artifact or another owner's record.
- **INV-631-059:** A change to a dependency relevant to atomicity invalidates the finding until its validity is reassessed.
- **INV-631-060:** The atomicity output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Preconditions
**Domain rule:** Every operation must state or explicitly inherit all required entry conditions and their authority.
- **INV-631-061:** The assessed preconditions item has an exact source reference and is bound to the pinned target revision.
- **INV-631-062:** The preconditions finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-063:** The preconditions assessment states the method and assumptions under which its result holds.
- **INV-631-064:** An unresolved preconditions premise is never silently converted into an accepted fact.
- **INV-631-065:** The preconditions result preserves the original claim scope, context and modality.
- **INV-631-066:** The preconditions assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-067:** Any preconditions counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-068:** The preconditions result does not modify the canonical source artifact or another owner's record.
- **INV-631-069:** A change to a dependency relevant to preconditions invalidates the finding until its validity is reassessed.
- **INV-631-070:** The preconditions output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Postconditions
**Domain rule:** Every operation must define an observable post-state and the conditions under which it is promised.
- **INV-631-071:** The assessed postconditions item has an exact source reference and is bound to the pinned target revision.
- **INV-631-072:** The postconditions finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-073:** The postconditions assessment states the method and assumptions under which its result holds.
- **INV-631-074:** An unresolved postconditions premise is never silently converted into an accepted fact.
- **INV-631-075:** The postconditions result preserves the original claim scope, context and modality.
- **INV-631-076:** The postconditions assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-077:** Any postconditions counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-078:** The postconditions result does not modify the canonical source artifact or another owner's record.
- **INV-631-079:** A change to a dependency relevant to postconditions invalidates the finding until its validity is reassessed.
- **INV-631-080:** The postconditions output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Control flow
**Domain rule:** Every decision predicate must define true, false, overlap and unknown behavior as applicable.
- **INV-631-081:** The assessed control flow item has an exact source reference and is bound to the pinned target revision.
- **INV-631-082:** The control flow finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-083:** The control flow assessment states the method and assumptions under which its result holds.
- **INV-631-084:** An unresolved control flow premise is never silently converted into an accepted fact.
- **INV-631-085:** The control flow result preserves the original claim scope, context and modality.
- **INV-631-086:** The control flow assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-087:** Any control flow counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-088:** The control flow result does not modify the canonical source artifact or another owner's record.
- **INV-631-089:** A change to a dependency relevant to control flow invalidates the finding until its validity is reassessed.
- **INV-631-090:** The control flow output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Reachability
**Domain rule:** Reachability findings must be relative to declared initial states, transitions and environment assumptions.
- **INV-631-091:** The assessed reachability item has an exact source reference and is bound to the pinned target revision.
- **INV-631-092:** The reachability finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-093:** The reachability assessment states the method and assumptions under which its result holds.
- **INV-631-094:** An unresolved reachability premise is never silently converted into an accepted fact.
- **INV-631-095:** The reachability result preserves the original claim scope, context and modality.
- **INV-631-096:** The reachability assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-097:** Any reachability counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-098:** The reachability result does not modify the canonical source artifact or another owner's record.
- **INV-631-099:** A change to a dependency relevant to reachability invalidates the finding until its validity is reassessed.
- **INV-631-100:** The reachability output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Termination
**Domain rule:** Termination and progress claims require explicit stopping or progress premises.
- **INV-631-101:** The assessed termination item has an exact source reference and is bound to the pinned target revision.
- **INV-631-102:** The termination finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-103:** The termination assessment states the method and assumptions under which its result holds.
- **INV-631-104:** An unresolved termination premise is never silently converted into an accepted fact.
- **INV-631-105:** The termination result preserves the original claim scope, context and modality.
- **INV-631-106:** The termination assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-107:** Any termination counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-108:** The termination result does not modify the canonical source artifact or another owner's record.
- **INV-631-109:** A change to a dependency relevant to termination invalidates the finding until its validity is reassessed.
- **INV-631-110:** The termination output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Invariant preservation
**Domain rule:** Each invariant must be established initially and preserved by every applicable transition in its declared scope.
- **INV-631-111:** The assessed invariant preservation item has an exact source reference and is bound to the pinned target revision.
- **INV-631-112:** The invariant preservation finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-113:** The invariant preservation assessment states the method and assumptions under which its result holds.
- **INV-631-114:** An unresolved invariant preservation premise is never silently converted into an accepted fact.
- **INV-631-115:** The invariant preservation result preserves the original claim scope, context and modality.
- **INV-631-116:** The invariant preservation assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-117:** Any invariant preservation counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-118:** The invariant preservation result does not modify the canonical source artifact or another owner's record.
- **INV-631-119:** A change to a dependency relevant to invariant preservation invalidates the finding until its validity is reassessed.
- **INV-631-120:** The invariant preservation output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Contradictions
**Domain rule:** Contradiction classification must align entity, time, context, modality, quantifier and scope.
- **INV-631-121:** The assessed contradictions item has an exact source reference and is bound to the pinned target revision.
- **INV-631-122:** The contradictions finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-123:** The contradictions assessment states the method and assumptions under which its result holds.
- **INV-631-124:** An unresolved contradictions premise is never silently converted into an accepted fact.
- **INV-631-125:** The contradictions result preserves the original claim scope, context and modality.
- **INV-631-126:** The contradictions assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-127:** Any contradictions counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-128:** The contradictions result does not modify the canonical source artifact or another owner's record.
- **INV-631-129:** A change to a dependency relevant to contradictions invalidates the finding until its validity is reassessed.
- **INV-631-130:** The contradictions output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Assumption dependencies
**Domain rule:** Every material assumption must have an authoritative source, validity envelope and explicit dependent claims.
- **INV-631-131:** The assessed assumption dependencies item has an exact source reference and is bound to the pinned target revision.
- **INV-631-132:** The assumption dependencies finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-133:** The assumption dependencies assessment states the method and assumptions under which its result holds.
- **INV-631-134:** An unresolved assumption dependencies premise is never silently converted into an accepted fact.
- **INV-631-135:** The assumption dependencies result preserves the original claim scope, context and modality.
- **INV-631-136:** The assumption dependencies assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-137:** Any assumption dependencies counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-138:** The assumption dependencies result does not modify the canonical source artifact or another owner's record.
- **INV-631-139:** A change to a dependency relevant to assumption dependencies invalidates the finding until its validity is reassessed.
- **INV-631-140:** The assumption dependencies output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Causality and ordering
**Domain rule:** Temporal precedence, correlation, causation and intervention must remain distinct claim types.
- **INV-631-141:** The assessed causality and ordering item has an exact source reference and is bound to the pinned target revision.
- **INV-631-142:** The causality and ordering finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-143:** The causality and ordering assessment states the method and assumptions under which its result holds.
- **INV-631-144:** An unresolved causality and ordering premise is never silently converted into an accepted fact.
- **INV-631-145:** The causality and ordering result preserves the original claim scope, context and modality.
- **INV-631-146:** The causality and ordering assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-147:** Any causality and ordering counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-148:** The causality and ordering result does not modify the canonical source artifact or another owner's record.
- **INV-631-149:** A change to a dependency relevant to causality and ordering invalidates the finding until its validity is reassessed.
- **INV-631-150:** The causality and ordering output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Time and resources
**Domain rule:** Temporal and resource feasibility must use compatible units, clocks, concurrency and contention premises.
- **INV-631-151:** The assessed time and resources item has an exact source reference and is bound to the pinned target revision.
- **INV-631-152:** The time and resources finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-153:** The time and resources assessment states the method and assumptions under which its result holds.
- **INV-631-154:** An unresolved time and resources premise is never silently converted into an accepted fact.
- **INV-631-155:** The time and resources result preserves the original claim scope, context and modality.
- **INV-631-156:** The time and resources assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-157:** Any time and resources counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-158:** The time and resources result does not modify the canonical source artifact or another owner's record.
- **INV-631-159:** A change to a dependency relevant to time and resources invalidates the finding until its validity is reassessed.
- **INV-631-160:** The time and resources output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Environment and nondeterminism
**Domain rule:** All material environmental inputs and nondeterministic outcomes must be inside the model or explicit residual obligations.
- **INV-631-161:** The assessed environment and nondeterminism item has an exact source reference and is bound to the pinned target revision.
- **INV-631-162:** The environment and nondeterminism finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-163:** The environment and nondeterminism assessment states the method and assumptions under which its result holds.
- **INV-631-164:** An unresolved environment and nondeterminism premise is never silently converted into an accepted fact.
- **INV-631-165:** The environment and nondeterminism result preserves the original claim scope, context and modality.
- **INV-631-166:** The environment and nondeterminism assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-167:** Any environment and nondeterminism counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-168:** The environment and nondeterminism result does not modify the canonical source artifact or another owner's record.
- **INV-631-169:** A change to a dependency relevant to environment and nondeterminism invalidates the finding until its validity is reassessed.
- **INV-631-170:** The environment and nondeterminism output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Failure and recovery
**Domain rule:** Each declared failure must have detection, containment, disposition and a recovery path whose own obligations are checked.
- **INV-631-171:** The assessed failure and recovery item has an exact source reference and is bound to the pinned target revision.
- **INV-631-172:** The failure and recovery finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-173:** The failure and recovery assessment states the method and assumptions under which its result holds.
- **INV-631-174:** An unresolved failure and recovery premise is never silently converted into an accepted fact.
- **INV-631-175:** The failure and recovery result preserves the original claim scope, context and modality.
- **INV-631-176:** The failure and recovery assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-177:** Any failure and recovery counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-178:** The failure and recovery result does not modify the canonical source artifact or another owner's record.
- **INV-631-179:** A change to a dependency relevant to failure and recovery invalidates the finding until its validity is reassessed.
- **INV-631-180:** The failure and recovery output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Information transformations
**Domain rule:** Every lossy or semantic transformation must disclose loss and its downstream consequences.
- **INV-631-181:** The assessed information transformations item has an exact source reference and is bound to the pinned target revision.
- **INV-631-182:** The information transformations finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-183:** The information transformations assessment states the method and assumptions under which its result holds.
- **INV-631-184:** An unresolved information transformations premise is never silently converted into an accepted fact.
- **INV-631-185:** The information transformations result preserves the original claim scope, context and modality.
- **INV-631-186:** The information transformations assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-187:** Any information transformations counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-188:** The information transformations result does not modify the canonical source artifact or another owner's record.
- **INV-631-189:** A change to a dependency relevant to information transformations invalidates the finding until its validity is reassessed.
- **INV-631-190:** The information transformations output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Side effects and authority
**Domain rule:** External effects must be explicit, separately authorized by their canonical owner and bounded by declared reversibility.
- **INV-631-191:** The assessed side effects and authority item has an exact source reference and is bound to the pinned target revision.
- **INV-631-192:** The side effects and authority finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-193:** The side effects and authority assessment states the method and assumptions under which its result holds.
- **INV-631-194:** An unresolved side effects and authority premise is never silently converted into an accepted fact.
- **INV-631-195:** The side effects and authority result preserves the original claim scope, context and modality.
- **INV-631-196:** The side effects and authority assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-197:** Any side effects and authority counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-198:** The side effects and authority result does not modify the canonical source artifact or another owner's record.
- **INV-631-199:** A change to a dependency relevant to side effects and authority invalidates the finding until its validity is reassessed.
- **INV-631-200:** The side effects and authority output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Evidence and uncertainty
**Domain rule:** Evidence source, method, scope, dependence and uncertainty must constrain the conclusion.
- **INV-631-201:** The assessed evidence and uncertainty item has an exact source reference and is bound to the pinned target revision.
- **INV-631-202:** The evidence and uncertainty finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-203:** The evidence and uncertainty assessment states the method and assumptions under which its result holds.
- **INV-631-204:** An unresolved evidence and uncertainty premise is never silently converted into an accepted fact.
- **INV-631-205:** The evidence and uncertainty result preserves the original claim scope, context and modality.
- **INV-631-206:** The evidence and uncertainty assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-207:** Any evidence and uncertainty counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-208:** The evidence and uncertainty result does not modify the canonical source artifact or another owner's record.
- **INV-631-209:** A change to a dependency relevant to evidence and uncertainty invalidates the finding until its validity is reassessed.
- **INV-631-210:** The evidence and uncertainty output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Applicability
**Domain rule:** A procedure may be assessed as applicable only within its explicit context and validity envelope.
- **INV-631-211:** The assessed applicability item has an exact source reference and is bound to the pinned target revision.
- **INV-631-212:** The applicability finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-213:** The applicability assessment states the method and assumptions under which its result holds.
- **INV-631-214:** An unresolved applicability premise is never silently converted into an accepted fact.
- **INV-631-215:** The applicability result preserves the original claim scope, context and modality.
- **INV-631-216:** The applicability assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-217:** Any applicability counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-218:** The applicability result does not modify the canonical source artifact or another owner's record.
- **INV-631-219:** A change to a dependency relevant to applicability invalidates the finding until its validity is reassessed.
- **INV-631-220:** The applicability output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Manual executability
**Domain rule:** A human walkthrough must be executable from the documented materials alone or record the exact blocker.
- **INV-631-221:** The assessed manual executability item has an exact source reference and is bound to the pinned target revision.
- **INV-631-222:** The manual executability finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-223:** The manual executability assessment states the method and assumptions under which its result holds.
- **INV-631-224:** An unresolved manual executability premise is never silently converted into an accepted fact.
- **INV-631-225:** The manual executability result preserves the original claim scope, context and modality.
- **INV-631-226:** The manual executability assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-227:** Any manual executability counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-228:** The manual executability result does not modify the canonical source artifact or another owner's record.
- **INV-631-229:** A change to a dependency relevant to manual executability invalidates the finding until its validity is reassessed.
- **INV-631-230:** The manual executability output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Implementation correspondence
**Domain rule:** Implementation claims require exact versioned mapping of operations, branches, state and failure semantics.
- **INV-631-231:** The assessed implementation correspondence item has an exact source reference and is bound to the pinned target revision.
- **INV-631-232:** The implementation correspondence finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-233:** The implementation correspondence assessment states the method and assumptions under which its result holds.
- **INV-631-234:** An unresolved implementation correspondence premise is never silently converted into an accepted fact.
- **INV-631-235:** The implementation correspondence result preserves the original claim scope, context and modality.
- **INV-631-236:** The implementation correspondence assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-237:** Any implementation correspondence counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-238:** The implementation correspondence result does not modify the canonical source artifact or another owner's record.
- **INV-631-239:** A change to a dependency relevant to implementation correspondence invalidates the finding until its validity is reassessed.
- **INV-631-240:** The implementation correspondence output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Change and drift
**Domain rule:** Only findings with affected pinned dependencies are invalidated; all others retain their original validity limits.
- **INV-631-241:** The assessed change and drift item has an exact source reference and is bound to the pinned target revision.
- **INV-631-242:** The change and drift finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-243:** The change and drift assessment states the method and assumptions under which its result holds.
- **INV-631-244:** An unresolved change and drift premise is never silently converted into an accepted fact.
- **INV-631-245:** The change and drift result preserves the original claim scope, context and modality.
- **INV-631-246:** The change and drift assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-247:** Any change and drift counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-248:** The change and drift result does not modify the canonical source artifact or another owner's record.
- **INV-631-249:** A change to a dependency relevant to change and drift invalidates the finding until its validity is reassessed.
- **INV-631-250:** The change and drift output remains bounded by the declared assessment coverage and cannot imply universal correctness.

### Coverage and traceability
**Domain rule:** Every normative claim, operation, verification item and evidence reference must be traceable in both directions.
- **INV-631-251:** The assessed coverage and traceability item has an exact source reference and is bound to the pinned target revision.
- **INV-631-252:** The coverage and traceability finding identifies the affected source span and the assessment unit it concerns.
- **INV-631-253:** The coverage and traceability assessment states the method and assumptions under which its result holds.
- **INV-631-254:** An unresolved coverage and traceability premise is never silently converted into an accepted fact.
- **INV-631-255:** The coverage and traceability result preserves the original claim scope, context and modality.
- **INV-631-256:** The coverage and traceability assessment distinguishes confirmed defect, potential defect, incompleteness and unknown.
- **INV-631-257:** Any coverage and traceability counterexample includes enough initial conditions and transition evidence to be reproducible.
- **INV-631-258:** The coverage and traceability result does not modify the canonical source artifact or another owner's record.
- **INV-631-259:** A change to a dependency relevant to coverage and traceability invalidates the finding until its validity is reassessed.
- **INV-631-260:** The coverage and traceability output remains bounded by the declared assessment coverage and cannot imply universal correctness.

## 2. Read-only projections

Each projection is derived for one assessment revision and retains canonical references, exact digests, source spans, status and validity. Projections are not writable registries and do not replace the source owner's data.
- **PROJ-631-001: Target identity and baseline.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-002: Provenance and derivation chain.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-003: Source-span and semantic-unit inventory.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-004: Term occurrence and definition resolution.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-005: Typed value, unit and frame flow.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-006: Atomic claim and obligation map.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-007: Precondition completeness matrix.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-008: Postcondition observability map.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-009: Branch and guard coverage.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-010: State-transition reachability.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-011: Termination and progress obligations.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-012: Invariant initiation and preservation.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-013: Contradiction candidates and contextual distinctions.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-014: Assumption ownership and dependency closure.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-015: Causal and temporal-order claims.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-016: Deadline, clock and resource feasibility.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-017: Environment and nondeterminism boundary.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-018: Failure detection and recovery coverage.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-019: Information loss and transformation lineage.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-020: Side-effect and authority boundary.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-021: Evidence, uncertainty and independence.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-022: Applicability and validity envelope.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-023: Manual walkthrough execution record.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-024: Procedure-to-implementation correspondence.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-025: Revision drift and finding invalidation.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.
- **PROJ-631-026: Bidirectional coverage and bounded disposition.** Read-only view over the exact assessment revision; no independent authority, mutation or inferred completeness.

## 3. Global interpretation constraints

1. A passing projection does not prove that unexamined dimensions are correct.
2. A missing input produces an unresolved obligation, not an inferred default.
3. Structural uniqueness, counts and document shape are not semantic verification.
4. A confirmed contradiction does not authorize automatic belief revision; route to AL-443/600.
5. A formal proof is admissible only under AL-599; AL-631 does not execute or certify a proof.
6. A procedure's local integrity does not establish cross-owner composition; use AL-630 for that question.
7. Assessment findings do not authorize deployment, external effects or changes to canonical records.

## 4. End-to-end derivation-chain integrity invariants

These additional invariants extend AL-631 from procedure executability to the traceability of final cognitive answer claims. They are assessment rules over canonical references, not a new evidence/causal/provenance graph. Every item remains tied to exact source and owner revisions.

### Final-answer claim spans
- **INV-631-261:** The answer artifact revision and digest are pinned before any output span is classified.
- **INV-631-262:** Every material proposition in the answer is represented by at least one exact source span in the answer-span inventory.
- **INV-631-263:** A span containing multiple independent propositions is not silently assigned one source or one support relation.
- **INV-631-264:** Generated connective wording is distinguished from source-derived, quoted, paraphrased, inferred and synthesized content.
- **INV-631-265:** Negation, modality, quantifier, temporal qualifier and population qualifier remain attached to the exact proposition span they modify.
- **INV-631-266:** Every citation marker is bound to the exact output span it purports to support, not merely to the containing paragraph.
- **INV-631-267:** An omitted answer span cannot be treated as having no evidentiary significance merely because it lacks a citation.
- **INV-631-268:** Answer-span segmentation preserves original order and structural parentage across paragraphs, lists, tables and code.
- **INV-631-269:** Every unresolved span-to-claim mapping remains visible in the final traceability handoff.
- **INV-631-270:** The answer-span inventory can be reconstructed from the pinned answer bytes without assessor memory.

### Actual source use
- **INV-631-271:** A cited source is not classified as directly inspected unless a canonical acquisition or read event establishes actual use.
- **INV-631-272:** The exact source revision and fragment consumed by the reasoning operation are distinguished from the current landing page or latest revision.
- **INV-631-273:** An inherited citation is not represented as a source independently consulted by the current reasoning operation.
- **INV-631-274:** Cached, extracted, OCR, translated and summarized source payloads retain their own transformation and revision references.
- **INV-631-275:** A source-use binding identifies the operation that consumed the material, not merely the answer that later cites it.
- **INV-631-276:** Unavailable source payloads and access restrictions remain explicit gaps and are not reconstructed from a citation title.
- **INV-631-277:** Source identity matching by title, URL, filename or semantic similarity cannot substitute for canonical artifact identity.
- **INV-631-278:** Every direct-source assertion is bounded by the retrieved fragment and its actual inspected context.
- **INV-631-279:** Source-use evidence retains acquisition time and owner-issued event identity without treating wall-clock order as causality.
- **INV-631-280:** Duplicate access events to the same canonical source do not create independent evidentiary support.

### Transformation path
- **INV-631-281:** Every material transformation edge identifies exact canonical input and output artifact revisions.
- **INV-631-282:** Each transformation edge identifies its actor or tool, version, operation reference and declared parameter reference.
- **INV-631-283:** An output artifact cannot be attached to a transformation unless the canonical operation record identifies that output.
- **INV-631-284:** Missing intermediate artifacts break the path; semantic similarity cannot be used to invent a replacement edge.
- **INV-631-285:** Descriptive provenance edges are not promoted to causal consumption edges without an owner-issued operation relation.
- **INV-631-286:** Parallel input branches remain distinct until a declared operation joins them.
- **INV-631-287:** Every transformation's input set is compared with the actual context consumed by the operation.
- **INV-631-288:** Every transformation's output is pinned independently from a later paraphrase or display rendering.
- **INV-631-289:** Transformation order is taken from canonical operation/event semantics rather than timestamps alone.
- **INV-631-290:** The path projection is assessment-local and never persisted as a competing canonical provenance or causal graph.

### Intermediate step preservation
- **INV-631-291:** A transformation's declared input is not assumed to equal its actual consumed input without an AL-615 or equivalent owner receipt.
- **INV-631-292:** An operation name match does not establish that its implementation or model revision matches the claimed operation.
- **INV-631-293:** Every intermediate output is compared with the exact downstream input reference before semantic continuity is asserted.
- **INV-631-294:** Polarity changes across a transformation require an explicit operation rationale and downstream disclosure.
- **INV-631-295:** Modality strengthening from possibility to certainty is treated as a semantic scope violation unless independently supported.
- **INV-631-296:** Quantifier, population and temporal changes are recorded as explicit scope deltas rather than stylistic normalization.
- **INV-631-297:** Unit, coordinate-frame and precision changes preserve the declared conversion and loss semantics.
- **INV-631-298:** Uncertainty removed by a transformation remains a downstream limitation unless a canonical operation justifies its resolution.
- **INV-631-299:** An operation receipt establishes only the owner-native fact it declares and cannot prove an unreported semantic property.
- **INV-631-300:** An unexplained intermediate output prevents the final claim from inheriting support from the original source.

### Branch and synthesis coverage
- **INV-631-301:** Every source branch that materially contributes to a synthesized answer claim is represented in the branch coverage projection.
- **INV-631-302:** Rejected or excluded branches remain visible with the exact exclusion rationale and responsible operation.
- **INV-631-303:** Evidence dependence and source overlap are taken from canonical AL-520/566/610 findings rather than inferred from URL diversity.
- **INV-631-304:** Duplicate or derivative sources are not counted as independent support merely because they appear as separate answer citations.
- **INV-631-305:** Conflicting source branches remain distinguishable until the canonical conflict owner resolves or preserves the disagreement.
- **INV-631-306:** An aggregation result is bound to the exact method, method revision, input set and scope it used.
- **INV-631-307:** Missing aggregation semantics cannot be replaced with an assumed average, majority vote or consensus.
- **INV-631-308:** Negative evidence and failed branches are not dropped solely because they do not support the selected answer.
- **INV-631-309:** Branch omission invalidates only the affected synthesis coverage and dependent answer claims, not unrelated source paths.
- **INV-631-310:** An answer synthesis claim cannot have a broader population, time or domain scope than its contributing branches jointly support.

### Correction and revision history
- **INV-631-311:** Correction, retraction, supersession and revocation events are resolved from the canonical owner that issued them.
- **INV-631-312:** A correction event is pinned to the exact prior and successor source revisions it changes.
- **INV-631-313:** Historical answer and derivation artifacts remain immutable after a source correction.
- **INV-631-314:** Every affected descendant is identified through canonical dependency-impact and lineage owners, not by text search alone.
- **INV-631-315:** An unresolved descendant set is represented as IMPACT_UNKNOWN rather than assumed complete.
- **INV-631-316:** A correction that was only cited but not consumed is distinguished from a correction incorporated into a derived artifact.
- **INV-631-317:** Retraction and supersession semantics remain distinct from ordinary new-version publication.
- **INV-631-318:** Stale verification receipts are not reused after a relevant source, criterion, method or target revision changes.
- **INV-631-319:** Reassessment produces a new finding or answer revision and does not overwrite the historical disposition.
- **INV-631-320:** Unrelated branches retain their original pinned validity only when canonical dependency closure establishes non-impact.

### End-to-end chain closure
- **INV-631-321:** Every material final-answer claim has an explicit chain start, chain end and declared chain scope.
- **INV-631-322:** Chain closure requires identity, source-use, transformation, intermediate-preservation, branch and correction checks where applicable.
- **INV-631-323:** A complete provenance path is not by itself proof that the final claim is true or adequately evidenced.
- **INV-631-324:** A causal operation path is not substituted for an evidentiary support relation or formal proof relation.
- **INV-631-325:** Every path segment is revision-compatible with the exact target and intended-use context.
- **INV-631-326:** Any mandatory missing edge yields PARTIAL, BROKEN or UNRESOLVED rather than COMPLETE_WITHIN_SCOPE.
- **INV-631-327:** Closure classification preserves the first broken boundary and the complete downstream affected set when known.
- **INV-631-328:** Owner-native receipt limitations and access restrictions propagate to the chain's conclusion ceiling.
- **INV-631-329:** Chain completeness is not inferred from a count of nodes, edges, citations or nonempty references.
- **INV-631-330:** An independent reviewer can reconstruct the closure decision solely from pinned owner-native references and the assessment record.

### Final answer traceability handoff
- **INV-631-331:** Every material answer span is classified as source-derived, quoted, paraphrased, synthesized, inferred, calculated, connective, uncertain or unsupported.
- **INV-631-332:** The final answer's certainty and modality do not exceed the strongest justified conclusion under all mandatory premises.
- **INV-631-333:** Every citation-bearing span has a traceable source fragment and an admissible attribution relation.
- **INV-631-334:** Every calculation or transformation claim identifies the exact operation, input and output references needed to reproduce its derivation.
- **INV-631-335:** Unsupported or unresolved material is explicitly qualified in the assessment handoff rather than hidden by neighboring citations.
- **INV-631-336:** Producer-only or self-attested evidence is not described as independently verified without AL-626 evidence.
- **INV-631-337:** Formal proof claims require the exact AL-599 admission and claim-binding scope; proof reports alone remain distinct.
- **INV-631-338:** Verification receipts retain AL-602 native meaning, scope, limitations and issuer identity.
- **INV-631-339:** The handoff is read-only and cannot edit the answer, promote a belief, authorize publication or change a canonical owner record.
- **INV-631-340:** A reviewer can traverse from each final answer span backward to sources and operations and forward from each included source to the spans it actually supports.

## 5. Additional read-only projections

- **PROJ-631-027: Final-answer claim-span inventory.** Exact answer revision, output spans, claim roles, proposition snapshots, modality and unresolved span bindings. This is an assessment-local projection; canonical records remain with their source owners.
- **PROJ-631-028: Actual source-use bindings.** Answer spans mapped to source fragments, exact revisions, acquisition/read events, consuming operations and source-role classifications. This is an assessment-local projection; canonical records remain with their source owners.
- **PROJ-631-029: Transformation-path projection.** Assessment-local ordered references to canonical transformation operations, actor/tool versions, exact input/output artifacts and missing-edge frontier. This is an assessment-local projection; canonical records remain with their source owners.
- **PROJ-631-030: Intermediate step-preservation findings.** Per-edge input-use match, output identity, polarity/modality/scope/uncertainty deltas, owner receipts and unresolved semantic obligations. This is an assessment-local projection; canonical records remain with their source owners.
- **PROJ-631-031: Branch and synthesis coverage.** Contributing, rejected, conflicting and unresolved branches; canonical dependence findings; exact aggregation method and version. This is an assessment-local projection; canonical records remain with their source owners.
- **PROJ-631-032: Correction-impact projection.** Canonical correction/retraction/supersession events linked to affected source, intermediate and answer revisions, plus unknown descendant frontier. This is an assessment-local projection; canonical records remain with their source owners.
- **PROJ-631-033: Claim-level derivation closure.** Per-answer-claim path state, covered segments, first broken boundary, stale descendants, receipt restrictions and conclusion ceiling. This is an assessment-local projection; canonical records remain with their source owners.
- **PROJ-631-034: Final-answer traceability handoff.** Read-only per-span support class, source/operation/receipt references, correction state, scope limits, unresolved items and explicit non-claims. This is an assessment-local projection; canonical records remain with their source owners.

## 6. Chain-closure interpretation constraints

1. Provenance answers where material came from; causal lineage answers what an operation actually depended on; evidence relations answer what supports a claim; proof receipts answer what a checker established. These relation types are never interchangeable.
2. A citation is not proof of actual source use. Actual source use requires an owner-native acquisition/read or reasoning-context reference.
3. A complete chain proves traceability within scope, not truth, adequacy, correctness or safety.
4. A broken chain does not imply that the conclusion is false; it means the asserted derivation cannot be reconstructed to the required level.
5. Corrections preserve historical artifacts and require impact assessment; they do not silently rewrite past answers.
6. No path, branch or evidence dependency is fabricated to close a gap. Missing information remains missing.
7. AL-631 never creates or persists a second canonical graph. It composes read-only references from AL-050/130/182/183, AL-604/607, AL-610, AL-615, AL-629, AL-602, AL-626, AL-599 and AL-600/627.
8. The final handoff does not authorize publication, action, belief promotion or owner-state mutation.


## 7. Cross-owner cognitive decision-process reconstruction invariants

These invariants assess whether a decision process can be faithfully reconstructed from canonical AL-144, AL-613, AL-615, AL-619 and related owner records. They do not define a second episode/event/decision store or a new planner, memory, learning or replay mechanism.

### Decision-episode identity and boundary
- **INV-631-341:** Every reconstruction target resolves to an owner-native episode, decision, claim trajectory or account identity; a topic label is not an identity.
- **INV-631-342:** Execution episodes, decision points, claim trajectories, revision cases and accountability accounts remain distinct subject types.
- **INV-631-343:** Nested and linked episodes retain canonical parent/child references and are not flattened into one episode without an owner-issued relation.
- **INV-631-344:** The reconstruction cutoff and intended-use purpose are pinned before owner records are compared.
- **INV-631-345:** Every included event and decision record is revision-pinned to its canonical owner and exact source revision.
- **INV-631-346:** Ambiguous mappings between a task, decision point and execution episode remain unresolved rather than being selected by semantic similarity.
- **INV-631-347:** An absent canonical episode identity yields NOT_IDENTIFIABLE and cannot be replaced with a newly invented AL-631 identity.
- **INV-631-348:** Episode boundary gaps, missing start/end events and instrumentation limitations remain explicit in coverage.
- **INV-631-349:** Owner-native temporal ordering and partial-order constraints are preserved; wall-clock order alone does not establish causal influence.
- **INV-631-350:** The same pinned target and owner revisions produce the same inclusion/exclusion boundary under the same assessment method version.

### Task, question, goal and constraint framing
- **INV-631-351:** The externally received request is distinguished from the system's interpreted question and derived subgoals.
- **INV-631-352:** Every material goal is linked to a request, authorized policy, canonical task record or explicitly labeled inference.
- **INV-631-353:** Clarifications and scope changes are represented as separate revisions or events rather than silently replacing the initial request.
- **INV-631-354:** User-stated objectives, system-inferred objectives, hard constraints and execution prerequisites remain different semantic classes.
- **INV-631-355:** Success criteria are pinned to the version that applied at the relevant decision point.
- **INV-631-356:** A goal inferred after observing the outcome is not represented as an original pre-decision goal.
- **INV-631-357:** Every material constraint identifies its source, applicability scope and temporal validity.
- **INV-631-358:** Missing request payload or unavailable clarification history is reported as intent uncertainty, not reconstructed from the chosen action.
- **INV-631-359:** Question decomposition retains the relation from each sub-question to the initiating request and account scope.
- **INV-631-360:** The final decision explanation cannot claim that an unstated objective motivated the decision without owner-recorded evidence.

### Actual reasoning context at decision points
- **INV-631-361:** Each decision point is bound to the exact AL-615 input manifest or an explicit absence of one.
- **INV-631-362:** Information published before a decision is not assumed to have been acquired or consumed by that decision.
- **INV-631-363:** Information available to the system is distinguished from information actually read, loaded, considered and used.
- **INV-631-364:** An input consumed by an operation is not automatically classified as outcome-sensitive or evidentially supportive.
- **INV-631-365:** Late-arriving information is assigned to the correct decision point and cannot be retroactively inserted into an earlier context.
- **INV-631-366:** Branch-specific contexts remain separate and cannot leak into sibling branch explanations without an explicit handoff.
- **INV-631-367:** Owner snapshot revision mismatches and read-skew limitations propagate to the affected decision-point context.
- **INV-631-368:** Access-blocked and unavailable context remains visible as a coverage limitation without bypassing owner access policy.
- **INV-631-369:** Context presence, causal influence, evidentiary support and normative justification are assessed as distinct relations.
- **INV-631-370:** An independent reviewer can reconstruct the available-versus-consumed context distinction for every material decision point.

### Hypothesis and alternative branch history
- **INV-631-371:** Generated hypotheses, evaluated hypotheses, tested hypotheses and executable candidate actions remain distinct record types.
- **INV-631-372:** Every recorded alternative preserves its branch-specific premises, context and origin references.
- **INV-631-373:** The recorded candidate set is not described as exhaustive unless its owner contract defines and verifies exhaustive enumeration.
- **INV-631-374:** An alternative rejected before evaluation is distinguished from one evaluated and rejected by a recorded criterion.
- **INV-631-375:** An untested hypothesis is not described as disproven or confirmed.
- **INV-631-376:** Negative and inconclusive test outcomes remain linked to the exact hypothesis and test context.
- **INV-631-377:** Defeaters and contradictory evidence are retained even when a branch is not selected.
- **INV-631-378:** Candidate exclusions identify the exact rule, constraint, authority or owner decision that caused exclusion.
- **INV-631-379:** Missing branch lineage yields unknown branch history rather than a guessed rationale.
- **INV-631-380:** AL-631 never creates new hypotheses, generates candidate actions or resolves scientific disagreement during reconstruction.

### Decision evaluation and selection fidelity
- **INV-631-381:** Every selected action is bound to the exact DecisionRecord and candidate set that existed at the decision point.
- **INV-631-382:** Candidate evaluations are pinned to their input context, evaluation method, policy and version.
- **INV-631-383:** Hard eligibility constraints are distinguished from preference objectives and tie-break rules.
- **INV-631-384:** Factual decision inputs and normative reasons remain separately represented.
- **INV-631-385:** A selection rule is not inferred solely from the action that was ultimately selected.
- **INV-631-386:** An incomplete candidate set prevents claims that the selected action was optimal among all possible actions.
- **INV-631-387:** Authorization and delegated authority are resolved from their canonical owner records and exact revisions.
- **INV-631-388:** Recomputed or independently critiqued evaluations are distinguished from the evaluations actually used by the original decision.
- **INV-631-389:** A plausible post-hoc rationale cannot replace a missing decision trace or be represented as the actual cause.
- **INV-631-390:** Selection-fidelity findings are bounded by the recorded alternatives, context, method and decision scope; they do not prove optimality.

### Interruption, branch resumption and state continuity
- **INV-631-391:** Every interruption boundary is linked to an owner-native episode, checkpoint, handoff or recovery event.
- **INV-631-392:** Resumed work is matched to its exact prior branch identity and working-state revision.
- **INV-631-393:** Task labels and matching output text alone do not prove that a resumed process continued the same cognitive state.
- **INV-631-394:** Active goals, completed operations, pending obligations and context manifests are reconciled independently across resume.
- **INV-631-395:** Late changes to memory or evidence are not silently inserted into a frozen pre-interruption context.
- **INV-631-396:** Duplicate, skipped, reordered and retried operations remain separately visible in the continuity assessment.
- **INV-631-397:** A new execution episode is not represented as a continuation unless canonical parent/resume relations support that claim.
- **INV-631-398:** Unknown partial effects or missing checkpoint fields yield RESUME_CONTINUITY_UNPROVEN.
- **INV-631-399:** AL-631 assesses continuity from records but never restores, mutates, schedules or resumes runtime state.
- **INV-631-400:** An independent reviewer can reconstruct which state dimensions were preserved, changed or unresolved at each interruption.

### Outcome feedback and owner-routed reconsideration
- **INV-631-401:** Every assessed prediction is bound to its exact context, target, time horizon and outcome criterion.
- **INV-631-402:** Observed outcomes are distinguished from later interpretations, simulations and counterfactual predictions.
- **INV-631-403:** A prediction error is not automatically a contradiction or proof of a false belief without the applicable owner assessment.
- **INV-631-404:** New evidence and correction events retain their canonical source and acquisition provenance.
- **INV-631-405:** Feedback receipt is distinct from an accepted belief revision, published knowledge update or learned reusable rule.
- **INV-631-406:** Reconsideration requests are linked to the exact affected claim, assumption, skill or procedure and the responsible canonical owner.
- **INV-631-407:** An owner request, transport acknowledgement or timeout is not treated as an owner decision.
- **INV-631-408:** Unacknowledged or incomplete reassessment remains open and visible in the feedback continuity result.
- **INV-631-409:** Learning candidate promotion remains exclusively with AL-588 and its governance/authority contracts.
- **INV-631-410:** Every feedback path preserves historical decision and outcome records rather than overwriting the earlier state.

### Observed history and process explanation fidelity
- **INV-631-411:** Every material process-explanation clause is classified as observed event, owner-recorded rationale, derived reconstruction, interpretation, counterfactual, disputed or unknown.
- **INV-631-412:** A generated explanation is never presented as a captured execution trace.
- **INV-631-413:** An owner-recorded reason is not automatically a causal explanation of the decision outcome.
- **INV-631-414:** Temporal precedence is not represented as causal influence without the applicable AL-144 causal evidence.
- **INV-631-415:** Counterfactual statements retain their hypothetical status and are not described as observed events.
- **INV-631-416:** Missing instrumentation and incomplete episode coverage constrain the explanation's conclusion ceiling.
- **INV-631-417:** Retrospective rationalization is detected when an explanation claims a reason absent from the contemporaneous decision record.
- **INV-631-418:** Audience-specific disclosure does not remove a material uncertainty or limitation from the underlying assessment.
- **INV-631-419:** Privacy and access restrictions are preserved when process evidence is handed to an account requester.
- **INV-631-420:** An independent reviewer can distinguish what the system demonstrably did, what it recorded as its reason, what the assessor inferred and what remains unknowable.

## 8. Additional read-only decision-process projections

- **PROJ-631-035: Pinned decision-process target manifest.** Canonical episode/decision/claim/account refs, exact owner revisions, cutoff, purpose, scope and unresolved subject mappings. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-036: Task/goal framing assessment.** Request spans, interpreted questions, goal/constraint revisions, authority sources and pre-decision availability. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-037: Decision-point context reconciliation.** Exact AL-615 input manifests, AL-144 consumed inputs, availability/use states, snapshot consistency and context drift. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-038: Candidate/alternative branch history.** Generated, considered, tested, eligible, rejected, deferred and unresolved alternatives with branch-specific premises and context. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-039: Decision-selection fidelity.** Exact candidate evaluations, objective/constraint semantics, policy/selection rule versions, factual/normative partition and authority receipts. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-040: Interruption/resume continuity.** Checkpoint and handoff references, preserved/changed working-state dimensions, branch continuity and unresolved recovery obligations. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-041: Outcome-feedback continuity.** Predictions, observed outcomes, discrepancy findings, affected owner objects, routed reassessment requests and canonical owner decisions. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-042: Cognitive-process reconstruction assurance handoff.** Clause-level distinction between observed events, recorded reasons, derived reconstruction, interpretation, counterfactual, disputed and unknown history. Read-only assessment projection; canonical records remain with their existing owners.

## 9. Decision-process reconstruction conclusion constraints

1. Reconstruction coverage is not a measure of consciousness, subjective experience, intelligence or introspective access. It reports only what the canonical records make inspectable.
2. A recorded candidate set is not the universe of all conceivable alternatives. Claims of exhaustive search require an explicit owner contract and evidence.
3. Actual input consumption does not by itself establish that an input influenced the outcome; AL-144 owns causal influence analysis.
4. A recorded reason does not automatically establish causal influence, normative validity or optimality.
5. A complete reconstruction within scope does not prove that the selected decision was correct, optimal, necessary or inevitable.
6. Missing history remains missing. No event, goal, candidate, internal state or reason is fabricated to make a narrative coherent.
7. AL-631 is read-only and cannot mutate beliefs, working state, memory, plans, runtime execution, candidate skills, owner records or publication state.
8. The reconstruction is a temporary assessment over canonical owner references, not a new event stream, decision graph, timeline database, replay engine or explanation store.


## 10. Knowledge-gap-to-research-cycle assurance invariants

These invariants assess the quality and evidential integrity of a bounded research/acquisition cycle using canonical AL-435, AL-588 and related owner records. They do not define a new discovery controller, experiment selector, uncertainty estimator, source retriever or knowledge-promotion mechanism.

### Knowledge-gap identity and epistemic status
- **INV-631-421:** A reported gap resolves to an exact task requirement, claim, prerequisite or competence boundary; topical relevance alone is insufficient.
- **INV-631-422:** Known, unknown, unassessed, stale, unavailable, disputed and out-of-scope states remain semantically distinct.
- **INV-631-423:** An empty retrieval result is not evidence of absence unless the search scope, method, cutoff and coverage are recorded.
- **INV-631-424:** Low confidence alone does not establish a knowledge gap; the missing proposition, evidence or capability must be identified.
- **INV-631-425:** Every gap assessment preserves the canonical AL-435 gap identity and owner revision.
- **INV-631-426:** An unsearched region is UNASSESSED and cannot be reported as a verified absence.
- **INV-631-427:** Search coverage is bounded by the indexed sources, access rights, query, method and temporal cutoff.
- **INV-631-428:** Unknown-unknown limitations remain visible when the search space is not demonstrably exhaustive.
- **INV-631-429:** Gap closure requires a canonical owner disposition or evidence that the task requirement no longer applies.
- **INV-631-430:** Gap priority is not inferred from uncertainty magnitude without task consequence and policy context.

### Research-question formulation and discrimination
- **INV-631-431:** Every research question identifies the exact gap, target claim or decision it is intended to inform.
- **INV-631-432:** The question declares relevant entities, variables, population, domain, conditions, temporal scope and expected answer form.
- **INV-631-433:** Exploratory questions are distinguished from confirmatory hypotheses and operational requests.
- **INV-631-434:** Competing live explanations are preserved before choosing a discriminating question.
- **INV-631-435:** Expected possible outcomes are mapped to how they would update or constrain the relevant alternatives.
- **INV-631-436:** A question that cannot distinguish among live alternatives is not described as discriminating.
- **INV-631-437:** Question wording is checked for circularity, leading assumptions and leakage of a preferred answer.
- **INV-631-438:** Changes to question scope or operationalization retain their prior versions and rationale.
- **INV-631-439:** Ambiguous or multiply interpretable questions remain unresolved rather than being silently normalized.
- **INV-631-440:** Question quality is assessed against declared task relevance and does not create an independent question-generation authority.

### Acquisition method suitability and source quality
- **INV-631-441:** Every acquisition method is linked to the question variables or observations it can actually measure.
- **INV-631-442:** Method identity, version, operating envelope and capability claims resolve to canonical owner records.
- **INV-631-443:** Literature retrieval, simulation, tool output, physical measurement and human observation remain distinct acquisition modes.
- **INV-631-444:** Measurement calibration, sampling, instrument limits and method error are recorded where relevant to the conclusion.
- **INV-631-445:** Source quality and applicability are assessed independently from source popularity, novelty or retrieval rank.
- **INV-631-446:** Selection bias, confounding, nuisance variables and measurement artifacts are assessed within the declared design.
- **INV-631-447:** Source independence is not inferred from the number of documents when provenance reveals common origin.
- **INV-631-448:** Licensing, privacy, access and purpose constraints are checked before reuse or external acquisition.
- **INV-631-449:** External experiment or tool execution requires the relevant AL-586 governance and AL-075 authority evidence.
- **INV-631-450:** An unsuitable or unauthorized method cannot be silently replaced by an apparently similar method without a new assessment.

### Information value and exploration-policy justification
- **INV-631-451:** Every exploration choice declares the epistemic or decision objective it is intended to optimize.
- **INV-631-452:** Expected information gain, uncertainty reduction, diversity, representativeness, model change, novelty and decision value remain distinct criteria.
- **INV-631-453:** An uncertainty estimator identifies its method, calibration, reference distribution and applicability boundary.
- **INV-631-454:** High predictive uncertainty is not assumed to imply high expected information gain or high practical value.
- **INV-631-455:** Information-value estimates retain model assumptions and the exact candidate/experiment context.
- **INV-631-456:** Cost, delay, resource consumption, risk and opportunity cost are represented alongside expected value.
- **INV-631-457:** Multiple objectives and trade-offs remain explicit when no authorized scalarization policy exists.
- **INV-631-458:** Claims of superiority require a comparable baseline, such as random, uniform, existing policy or expert selection, under a declared budget.
- **INV-631-459:** An uncalibrated heuristic is labeled as a heuristic and cannot be reported as a calibrated probability or guaranteed gain.
- **INV-631-460:** AL-631 assesses value-policy evidence but does not calculate the acquisition score or choose the next experiment.

### Acquisition execution and observation integrity
- **INV-631-461:** Planned acquisition is distinguished from dispatched, accepted, executed, observed and successfully processed acquisition.
- **INV-631-462:** Every observation is bound to the exact sample/object, method, instrument/tool, environment and time where applicable.
- **INV-631-463:** Calibration, units, coordinate frames, time bases and measurement uncertainty are preserved through transformations.
- **INV-631-464:** Raw observations remain distinguishable from filtered, normalized, aggregated or inferred derived values.
- **INV-631-465:** Every exclusion, failed run, retry, censoring event and partial result has an explicit provenance record.
- **INV-631-466:** Deviations from the intended protocol are preserved and evaluated for their effect on interpretation.
- **INV-631-467:** An observation cannot be attributed to an experiment solely because it appears in the same report or dataset.
- **INV-631-468:** Data transformation lineage preserves enough information to identify lossy steps and affected downstream claims.
- **INV-631-469:** Missing or corrupted raw measurements remain missing or corrupted; synthetic replacement is not presented as observed data.
- **INV-631-470:** Acquisition integrity is scoped to the recorded method, calibration, sample and environment; it does not certify universal measurement validity.

### Prediction-observation comparison and hypothesis discrimination
- **INV-631-471:** Predictions are pinned to the model, hypothesis, inputs, outcome criterion and context that existed before observation.
- **INV-631-472:** Observed outcomes are distinguished from simulations, counterfactuals, estimates and later interpretations.
- **INV-631-473:** Outcome criteria and thresholds cannot be silently moved after results are seen.
- **INV-631-474:** Uncertainty intervals, measurement error, nuisance variables and missing outcomes are considered before classifying a result.
- **INV-631-475:** Support, contradiction, inconclusive result, failed test, non-replication and scope mismatch remain distinct dispositions.
- **INV-631-476:** Null and negative results are retained and cannot be omitted solely because they do not support the preferred hypothesis.
- **INV-631-477:** Multiple comparisons, selection effects and post-hoc analysis choices remain visible when they affect evidential strength.
- **INV-631-478:** A result confirms only the proposition and scope actually tested; it does not automatically validate a broader mechanism.
- **INV-631-479:** Correlation or predictive fit is not upgraded to causal explanation without the canonical causal evidence and design.
- **INV-631-480:** A hypothesis is not promoted because an experiment completed or because one result was consistent with its prediction.

### Model revision and independent confirmation
- **INV-631-481:** Every model-change candidate is linked to exact prior and proposed model revisions and the observations motivating the change.
- **INV-631-482:** Competing models and historical versions remain recoverable after a candidate is proposed or accepted.
- **INV-631-483:** Counterexamples and falsification attempts are preserved, including unsuccessful and inconclusive searches.
- **INV-631-484:** Predictive performance, mechanistic explanation, causal validity and transfer/generalization are assessed separately.
- **INV-631-485:** Independent confirmation identifies producer/verifier, data, method, environment and oracle independence dimensions.
- **INV-631-486:** Repeated use of the same source, dataset, instrument or model lineage is not counted as independent replication.
- **INV-631-487:** Holdout and target-domain tests retain their sampling and leakage boundaries.
- **INV-631-488:** Formal proof admission remains with AL-599 and cannot be substituted by empirical fit or narrative plausibility.
- **INV-631-489:** Knowledge or skill promotion requires the canonical AL-588 owner decision and applicable authorization receipt.
- **INV-631-490:** AL-631 cannot revise beliefs, publish a world-model change, activate a skill or authorize deployment.

### Research-cycle closure and residual unknowns
- **INV-631-491:** Every investigation has a declared stopping rule or an explicit reason why none could be applied.
- **INV-631-492:** Actual termination is compared with the declared criterion, budget, safety stop and remaining expected value.
- **INV-631-493:** Answered, partially answered, contradicted, unassessed and unresolved questions remain separately accounted.
- **INV-631-494:** Failed acquisition methods and abandoned branches remain visible in the historical research trajectory.
- **INV-631-495:** Resource exhaustion, blocked access, inconclusive evidence and diminishing value are not described as scientific confirmation.
- **INV-631-496:** Every material residual obligation has a canonical owner or is explicitly marked unowned/unresolved.
- **INV-631-497:** Learning proposals and candidate models are distinguished from accepted and published knowledge changes.
- **INV-631-498:** Closure records preserve review triggers, restart conditions and relevant validity/expiry boundaries.
- **INV-631-499:** An investigation report cannot imply complete coverage when search, experiment or domain boundaries were partial.
- **INV-631-500:** Closing an assessment does not close or mutate the canonical AL-435/AL-588 learning episode unless the owner issues its own receipt.

## 11. Additional read-only research-cycle projections

- **PROJ-631-043: Task-relevant knowledge-gap assessment.** Canonical AL-435 gap, task requirement, epistemic state, search/assessment coverage, cutoff and unresolved boundary. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-044: Research-question discrimination assessment.** Gap/question lineage, target variables, live alternatives, expected discriminating outcomes and ambiguity. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-045: Acquisition-method suitability and authority.** Question-to-observable mapping, source/method version, calibration, independence, access, licensing and authorization. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-046: Information-value and exploration-policy justification.** Declared objective, estimator provenance, candidate comparison, cost/risk trade-offs, baseline and sensitivity limits. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-047: Observation/acquisition integrity.** Planned versus actual execution, sample, method, environment, calibration, raw-to-derived lineage and deviations. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-048: Prediction-observation and hypothesis-discrimination assessment.** Pre-observation predictions and criteria, measured outcomes, uncertainty, negative/null results and alternative discrimination. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-049: Model-change and independent-confirmation assurance.** Candidate/prior versions, counterexamples, holdout/replication evidence, producer-verifier independence and owner decision. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-050: Research-cycle closure and residual-unknowns handoff.** Stopping rationale, question disposition vector, failed paths, residual unknowns, owner handoffs and restart triggers. Read-only assessment projection; canonical records remain with their existing owners.

## 12. Research-cycle conclusion constraints

1. A knowledge gap is task-relative; absence of a retrieved document is not a universal absence claim.
2. A research question is useful only relative to the uncertainty or decision it is meant to discriminate.
3. Uncertainty, novelty, information gain, diversity, model change and decision value are different objectives and cannot be silently collapsed.
4. A planned experiment is not an executed experiment; an executed experiment is not automatically a valid observation.
5. A result consistent with a hypothesis is not sufficient by itself to establish the hypothesis, its mechanism or its generality.
6. Negative, null, failed and inconclusive results are first-class historical outcomes and cannot be discarded to improve a narrative.
7. Candidate model revision, belief change, learning promotion and world-model publication remain with their canonical owners and authorities.
8. The assessment does not operate instruments, acquire data, execute simulations, select experiments, schedule learning or mutate canonical knowledge.
9. Research-cycle closure reports only bounded outcomes and explicit residual unknowns; it does not certify discovery, scientific truth or autonomy.
10. No new canonical research episode, evidence store, experiment graph, uncertainty engine, active-learning controller or global scheduler is introduced.


## 13. World-model adequacy assurance invariants

These invariants assess existing canonical world-model, ontology, entity, relation, state-estimation, causal and learning artifacts. They do not create or mutate any of those artifacts.

### World-model purpose, scope and closure assumptions
- **INV-631-501:** Every adequacy conclusion is bound to an immutable world-model/ontology revision and its canonical owner.
- **INV-631-502:** The assessed model purpose is expressed through task-relevant competency questions or explicit consumer requirements.
- **INV-631-503:** Domain, temporal interval, operating regime, abstraction level and intended consumer are explicit assessment dimensions.
- **INV-631-504:** Open-world, closed-world and locally closed-world assumptions are declared per assessed slice, never silently globalized.
- **INV-631-505:** An absent entity, relation or triple is UNKNOWN under an open-world assumption unless an applicable local closure contract says otherwise.
- **INV-631-506:** Unavailable, inaccessible, unindexed, unassessed and absent-from-model regions remain distinct coverage states.
- **INV-631-507:** A completeness percentage is meaningless without its denominator, sampling frame, domain boundary and method.
- **INV-631-508:** Model verification (internal construction/consistency) is distinguished from validation against the represented world and fitness for task use.
- **INV-631-509:** Competency-question success is evidence for the tested query/task slice, not proof of total world-model adequacy.
- **INV-631-510:** An assessment may not claim universal model completeness or truth from a bounded task-specific evaluation.

### Entity, concept, category and referent coverage
- **INV-631-511:** Entity kinds and concept categories required by each competency question are explicitly enumerated or marked unresolved.
- **INV-631-512:** Schema/category coverage is distinguished from instance/population coverage and property coverage.
- **INV-631-513:** An uninstantiated class does not prove that the class is unnecessary or that no real instance exists.
- **INV-631-514:** An entity hypothesis is not treated as a canonical entity identity before the owning identity criteria are satisfied.
- **INV-631-515:** Same label, alias, identifier collision or lexical similarity alone cannot establish entity identity.
- **INV-631-516:** Conceptual similarity, analogy and category membership remain distinct from identity and equivalence.
- **INV-631-517:** Unresolved symbol-to-referent grounding is visible and cannot be silently counted as concept coverage.
- **INV-631-518:** Overmerged categories and duplicate concepts are assessed against definitions, scope and counterexamples.
- **INV-631-519:** Missing concept, missing instance, unresolved identity, ambiguous category and ungrounded symbol have distinct finding types.
- **INV-631-520:** Every claimed coverage gap is linked to a task requirement and the canonical concept/entity owner.

### Relation semantics, direction and constraints
- **INV-631-521:** Every task-critical relation resolves to a canonical relation kind and versioned definition.
- **INV-631-522:** Relation direction, argument roles, domain/range, context, temporal validity and modality are preserved where applicable.
- **INV-631-523:** A generic RELATED_TO edge cannot substitute for a required causal, part-whole, measurement, identity or temporal relation.
- **INV-631-524:** IS_A, INSTANCE_OF, PART_OF, MEASURES, INDICATES, CAUSES, ENABLES, PRECEDES and ANALOGOUS_TO are not interchangeable.
- **INV-631-525:** Inverse, symmetric, transitive and functional properties are used only when their semantics are explicitly declared.
- **INV-631-526:** Cardinality, unit, value range and other constraints are checked against the exact ontology revision.
- **INV-631-527:** Graph connectivity or path existence does not establish semantic validity of the composed relation path.
- **INV-631-528:** Relation absence is not a negative fact unless the relevant relation slice has an explicit closure assumption.
- **INV-631-529:** Conflicting relation assertions retain source, time, context, modality and provenance rather than being collapsed.
- **INV-631-530:** Causal relation correctness remains with AL-144; AL-631 assesses evidence and owner findings without creating or changing causal edges.

### Hierarchical, compositional and cross-scale adequacy
- **INV-631-531:** All abstraction levels required by the task are identified before cross-level completeness is assessed.
- **INV-631-532:** Entity correspondence across levels preserves identity, composition, viewpoint and temporal scope.
- **INV-631-533:** Part-whole, component-system, membership and dependency relations remain semantically distinct.
- **INV-631-534:** Every claimed composition identifies the intermediate components and interfaces required to connect levels.
- **INV-631-535:** Aggregation and abstraction steps declare information loss and properties that are not preserved.
- **INV-631-536:** Emergent system properties are not assumed to be derivable from component properties without a validated composition model.
- **INV-631-537:** Micro-to-macro and macro-to-micro inference steps declare their assumptions and evidence independently.
- **INV-631-538:** Exact invariants, approximate regularities, statistical correlations and analogies remain distinct transfer classes.
- **INV-631-539:** A connected hierarchy or dense graph is not sufficient evidence of a valid hierarchical world model.
- **INV-631-540:** Cross-scale adequacy conclusions are bounded by tested levels, mappings, operating conditions and known counterexamples.

### Observability, latent states and missing evidence
- **INV-631-541:** Every task-relevant state variable is mapped to its observation source, sensor, measurement model or explicit unknown status.
- **INV-631-542:** Direct observations, estimated states, predictions, hypotheses and unobserved latent states remain distinct.
- **INV-631-543:** Sensor calibration, health, sampling rate, time alignment, occlusion and measurement limits constrain state claims.
- **INV-631-544:** Unobservable or non-identifiable states are not presented as uniquely reconstructed facts.
- **INV-631-545:** Multiple latent states compatible with the same observations remain alternative explanations unless further evidence discriminates them.
- **INV-631-546:** Missing observations are not replaced with plausible values without a separately identified inference and provenance.
- **INV-631-547:** Data absence, sensor failure, access denial and actual nonexistence are separate states.
- **INV-631-548:** Uncertainty attached to a state estimate retains method, calibration, context and temporal scope.
- **INV-631-549:** Observability claims are relative to the selected sensors, environment, model and task; they are not universal.
- **INV-631-550:** AL-631 does not create a new state estimator, sensor fusion mechanism or persistent belief-state store.

### Dynamic, predictive and causal model adequacy
- **INV-631-551:** Every prediction is bound to model revision, input state, horizon, regime, target and predeclared evaluation criterion.
- **INV-631-552:** Predicted outcomes, actual observations, simulations and counterfactuals remain separate evidence types.
- **INV-631-553:** Predictive fit, calibration, causal identification, mechanistic adequacy and counterfactual validity are assessed separately.
- **INV-631-554:** Residual patterns and systematic errors are not hidden by aggregate accuracy metrics.
- **INV-631-555:** Temporal dependence, feedback, delayed effects and omitted variables are considered when they affect the claim.
- **INV-631-556:** Model validity is checked across the task's relevant operating regimes and not inferred from one convenient sample.
- **INV-631-557:** Distribution shift and concept drift are distinguished; input shift alone does not establish concept drift.
- **INV-631-558:** Intervention response is not inferred from passive predictive performance without an adequate causal design.
- **INV-631-559:** Negative, non-identifying and failed predictions remain in the model-adequacy evidence account.
- **INV-631-560:** AL-631 does not execute experiments, change the causal model or promote a model revision.

### Abstraction transfer, generalization and boundary robustness
- **INV-631-561:** Every transfer claim pins source domain, target domain, task, variables, operating envelope and model revisions.
- **INV-631-562:** Structural correspondence is assessed separately from surface resemblance or shared terminology.
- **INV-631-563:** Source-domain performance is not treated as target-domain validation.
- **INV-631-564:** Transfer claims identify target calibration, holdout, replication or other applicable target evidence.
- **INV-631-565:** Negative transfer, subgroup failures and regime-specific exceptions remain visible.
- **INV-631-566:** Extrapolation beyond observed support is labeled and cannot be represented as validated interpolation.
- **INV-631-567:** Units, coordinate frames, causal mechanisms and parameter semantics are checked before cross-domain mapping.
- **INV-631-568:** Approximate invariance is bounded by the contexts and counterexamples tested.
- **INV-631-569:** An analogy without validated structural mapping remains ANALOGY_ONLY and cannot establish identity or causal equivalence.
- **INV-631-570:** Transfer adequacy is a claim-specific conclusion, not a universal property of the source model.

### Discrepancy classification and canonical owner routing
- **INV-631-571:** Every world-model adequacy finding has a stable assessment ID, exact artifact span, evidence references and bounded scope.
- **INV-631-572:** Findings distinguish scope omission, concept/category gap, entity identity, relation semantics, composition, observability, dynamics, drift and transfer failure.
- **INV-631-573:** Each finding is routed to the canonical owner of the artifact or decision it concerns.
- **INV-631-574:** AL-631 does not create a parallel ontology, entity registry, relation graph, world-model store or causal model.
- **INV-631-575:** Owner acknowledgment is distinct from owner acceptance, correction, promotion and publication.
- **INV-631-576:** A reported discrepancy remains open until the canonical owner issues its own decision or disposition receipt.
- **INV-631-577:** Historical model revisions and competing interpretations remain recoverable after a correction is proposed.
- **INV-631-578:** Impact propagation consumes AL-065/600 owner outputs and does not create a new dependency graph.
- **INV-631-579:** Conflicting or multiply attributable causes remain unresolved and are not arbitrarily assigned to one owner.
- **INV-631-580:** Assessment closure cannot imply that the canonical world model was changed, validated globally or certified safe.

## 14. Additional read-only world-model adequacy projections

- **PROJ-631-051: Pinned world-model purpose, scope and closure assumptions.** World-model/ontology revisions, competency questions, domain/time/abstraction envelope, consumer requirements and open/closed-world assumptions. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-052: Entity, concept, category and referent coverage.** Task requirements mapped to canonical concept/entity versions, identity status, instance coverage, unresolved categories and symbol grounding. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-053: Relation semantics and constraints.** Typed relation definitions, direction, roles, domain/range, time/context, cardinality, units and unsupported relation paths. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-054: Hierarchical, compositional and cross-scale adequacy.** Required levels, entity correspondence, part-whole/component contracts, aggregation loss, emergent properties and cross-level evidence. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-055: Observability and latent-state coverage.** State-to-observation mappings, sensor health/calibration, identifiability, hidden state ambiguity and missing evidence. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-056: Dynamic, predictive and causal model adequacy.** Pinned forecasts/outcomes, horizon/regime coverage, residuals, calibration, drift, causal design and unresolved interventions. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-057: Abstraction transfer and domain generalization.** Source-target mapping, structural mismatches, target evidence, negative transfer, exceptions and extrapolation boundary. Read-only assessment projection; canonical records remain with their existing owners.
- **PROJ-631-058: World-model discrepancy reconciliation and owner routing.** Finding taxonomy, evidence lineage, canonical owner, acknowledgment/decision/revision receipts and unresolved conflicts. Read-only assessment projection; canonical records remain with their existing owners.

## 15. World-model adequacy conclusion constraints

1. World-model completeness is always relative to a declared purpose, domain, time, abstraction level and task; global completeness is not inferred.
2. Open-world absence, local closure and explicit negative evidence are different semantics.
3. Ontology consistency, domain validity, task fitness, instance coverage and deployability are distinct quality dimensions.
4. Entity identity, concept equivalence, category membership, analogy and symbol grounding are not interchangeable.
5. A relation's label or graph position does not establish its truth conditions, direction, causal meaning or compositional validity.
6. A latent state compatible with observations is not necessarily uniquely identifiable.
7. Predictive fit does not establish causal mechanism, intervention validity or out-of-domain generalization.
8. Transfer requires explicit source-target correspondence and target-domain evidence; surface similarity is insufficient.
9. All corrections, promotions and publications remain with canonical owners; AL-631 only assesses and routes findings.
10. No new canonical world-model store, ontology, entity/relation graph, estimator, causal model, dependency graph or autonomous discovery engine is introduced.

## 16. World-model-to-decision consumption assurance invariants

These invariants inspect actual consumption and handoffs across canonical planning, decision, authorization and execution owners. They do not create or mutate those mechanisms.

### Decision episode identity and actual model consumption
- **INV-631-581:** Every assessment pins one canonical decision episode and its exact temporal and operational boundary.
- **INV-631-582:** A world-model revision is considered consumed only when actual input-use evidence exists; availability alone is insufficient.
- **INV-631-583:** Goal, plan, decision, authorization and execution revisions are independently identified and linked only by recorded provenance.
- **INV-631-584:** Retrospective explanation does not substitute for contemporaneous evidence of which model inputs were used.
- **INV-631-585:** Model-derived claims are distinguished from independent observations, external instructions and planner-authored assumptions.
- **INV-631-586:** Unbound or ambiguous input references remain unresolved and are not inferred from temporal proximity.
- **INV-631-587:** Multiple world-model revisions consumed in one episode retain their separate identities and time intervals.
- **INV-631-588:** A decision episode's scope excludes unrelated model reads and concurrent decisions unless canonical event lineage links them.
- **INV-631-589:** Assessment manifests reference AL-130/144/072 records rather than creating a parallel episode or decision ledger.
- **INV-631-590:** A missing decision trace prevents a positive claim about model influence, even if the resulting action appears consistent with the model.

### Model-claim lineage into planning inputs
- **INV-631-591:** Every material model-derived plan premise maps to an exact typed source claim or an explicitly declared assumption.
- **INV-631-592:** Identity, relation direction, units, temporal scope, modality and abstraction level survive the model-to-plan transformation.
- **INV-631-593:** Planner-derived inference is distinguished from direct model input and from a planner-authored assumption.
- **INV-631-594:** A fact's presence in the world model does not prove that the planner actually consumed it.
- **INV-631-595:** Missing critical constraints and unconsumed relevant facts remain visible even when a plan was successfully generated.
- **INV-631-596:** A matching label, numeric value or graph path does not prove semantic equivalence between source and plan fields.
- **INV-631-597:** Transformation steps preserve source version and transformation provenance at the granularity required to reproduce the mapping.
- **INV-631-598:** Any lossy abstraction or aggregation used by planning declares which properties are not preserved.
- **INV-631-599:** Plan preconditions and effects are interpreted under their canonical owner definitions, not redefined by AL-631.
- **INV-631-600:** AL-631 reports claim-to-plan lineage findings without creating, repairing or ranking plans.

### Decision-time applicability and validity envelope
- **INV-631-601:** Applicability is evaluated against the decision-time context, not merely the context in which knowledge was acquired.
- **INV-631-602:** Every material knowledge dependency is checked against its canonical applicability contract or remains explicitly unresolved.
- **INV-631-603:** Entity, material, process, environment, regime, sensor and temporal scope mismatches remain independently visible.
- **INV-631-604:** Expired, superseded, revoked and conditionally valid knowledge are distinct states.
- **INV-631-605:** Structural model validity does not establish that a specific fact is applicable to the current decision.
- **INV-631-606:** Owner-issued revocation and impact receipts take precedence over stale cached or previously accepted applicability conclusions.
- **INV-631-607:** An unknown applicability condition cannot be silently interpreted as satisfied.
- **INV-631-608:** Applicability assessment preserves the exact contract revision and owner decision used.
- **INV-631-609:** AL-631 consumes AL-071/064/065/600 applicability and impact outputs and creates no parallel validity dependency graph.
- **INV-631-610:** A prior successful decision does not establish current applicability after context, model or environment changes.

### Uncertainty and disagreement preservation through decision evaluation
- **INV-631-611:** Epistemic uncertainty, aleatoric uncertainty, ignorance and missing knowledge remain distinct when consumed by decision evaluation.
- **INV-631-612:** Non-identifiable latent states remain alternatives unless discriminating evidence resolves them.
- **INV-631-613:** Conflicting source observations or models are not collapsed without a canonical fusion or reconciliation record.
- **INV-631-614:** A point estimate does not replace a distribution, interval or explicit unknown where the source owner supplied richer uncertainty.
- **INV-631-615:** Decision utility and risk claims retain the assumptions, horizon and uncertainty scope of their input frame.
- **INV-631-616:** Open-world absence is not transformed into a negative fact merely because a planner requires a Boolean condition.
- **INV-631-617:** Confidence and calibration values retain source, method, population and validity scope through the handoff.
- **INV-631-618:** Information-value claims identify the decision they may change and do not equate entropy reduction with decision value.
- **INV-631-619:** An uncertainty omitted from the decision record is reported as a handoff defect, not silently reconstructed as if it had been considered.
- **INV-631-620:** AL-631 does not create a new belief state, utility model, risk model or uncertainty-fusion mechanism.

### Causal consequence and counterfactual support for plan ranking
- **INV-631-621:** Every material causal consequence used to distinguish candidate plans links to a canonical causal-model revision and evidence basis.
- **INV-631-622:** Observational association, predictive correlation, causal mechanism, simulation and counterfactual estimate remain distinct.
- **INV-631-623:** Predicted action effects retain the action's exact preconditions, conditional effects, duration and operating regime.
- **INV-631-624:** Material side effects and affected entities are not omitted merely because they are outside the primary goal variable.
- **INV-631-625:** Counterfactual comparisons state the intervention, background assumptions, model revision and domain boundary.
- **INV-631-626:** Predictive accuracy alone does not establish causal identification or intervention validity.
- **INV-631-627:** Analogical or transferred causal mechanisms remain unvalidated outside their evidenced correspondence envelope.
- **INV-631-628:** A graph path or causal edge label is not sufficient evidence that the path's composed effect is valid.
- **INV-631-629:** Unsupported or unidentifiable consequences remain unknown and cannot be assigned invented values for ranking.
- **INV-631-630:** AL-631 assesses causal support but does not author causal edges, execute simulations or rank alternatives.

### Temporal freshness, state divergence and replanning trigger fidelity
- **INV-631-631:** Every model-dependent decision boundary records or references the model revision and observation times used.
- **INV-631-632:** Freshness is assessed against owner-defined validity intervals and context, not a universal age threshold invented by AL-631.
- **INV-631-633:** Delayed, missing or asynchronous observations remain distinguishable from evidence of unchanged state.
- **INV-631-634:** Predicted and observed states are compared at compatible time points, coordinate frames and measurement definitions.
- **INV-631-635:** Exogenous events, regime changes and material state divergence remain visible even when local control compensates for them.
- **INV-631-636:** A divergence that invalidates plan assumptions is distinguished from a disturbance within the existing plan envelope.
- **INV-631-637:** Replanning and revalidation trigger conditions are taken from AL-058/064/079/080 owner contracts and recorded receipts.
- **INV-631-638:** Absence of a replanning event is not evidence that no trigger condition occurred.
- **INV-631-639:** Stale dependencies and changed assumptions are linked to AL-065/600 impact records without a second dependency graph.
- **INV-631-640:** AL-631 does not schedule, initiate or execute replanning or control actions.

### Decision-to-action handoff and authority barriers
- **INV-631-641:** A selected plan is not itself an authorization to perform any action.
- **INV-631-642:** Recommendation, selection, assignment, authorization, dispatch, start and completed side effect remain distinct states.
- **INV-631-643:** Current state and applicable constraints are rechecked at the action's defined commitment boundary.
- **INV-631-644:** Changed world-model assumptions can invalidate a pending action handoff and require owner-defined reassessment.
- **INV-631-645:** Capability, authority, consent, resource lease, idempotency and execution preconditions retain their canonical owner receipts.
- **INV-631-646:** Missing, expired, contradictory or stale barrier evidence prevents a positive handoff-integrity conclusion.
- **INV-631-647:** A previous authorization does not automatically authorize a materially changed action or context.
- **INV-631-648:** Execution success is not treated as evidence that the action was authorized or that its model premises were valid.
- **INV-631-649:** AL-631 assesses the barrier trace but does not grant, revoke, extend or exercise authority.
- **INV-631-650:** No AL-631 assessment operation may dispatch, execute, cancel or compensate an action.

### Expected/observed outcome reconciliation and owner routing
- **INV-631-651:** Expected consequences and observed outcomes are bound to the same decision episode, action and relevant model revision.
- **INV-631-652:** Prediction error is distinguished from observation error, model applicability failure, planning transformation, decision evaluation, execution and environmental disturbance.
- **INV-631-653:** Multiple plausible causes remain unresolved when evidence cannot discriminate them.
- **INV-631-654:** Declared uncertainty and predicted ranges are preserved when comparing expected and observed outcomes.
- **INV-631-655:** A successful outcome does not prove that the decision process or world model was valid.
- **INV-631-656:** An unsuccessful outcome does not by itself prove that the world model was defective.
- **INV-631-657:** Corrective assignment, owner acknowledgment, accepted correction, revised artifact and publication remain separate lifecycle states.
- **INV-631-658:** Outcome findings route to AL-081/072 and the canonical model, planning, decision or execution owner as appropriate.
- **INV-631-659:** Historical model, plan, decision and execution records remain recoverable after a correction or reassessment.
- **INV-631-660:** AL-631 does not promote knowledge, rewrite a model, close an incident or certify a decision; it issues only a bounded assessment and owner-routed finding.

## 17. World-model-to-decision consumption projections

- **PROJ-631-059: Pinned decision episode and actual model consumption.** Exact episode, goal/plan/decision/action revisions, model revision, actual-use evidence, consumer and temporal boundary.
- **PROJ-631-060: Model-claim-to-plan-input lineage.** Typed source claims, transformation steps, plan premises, assumptions, semantic preservation and missing critical inputs.
- **PROJ-631-061: Decision-time applicability envelope.** Owner contracts, task/environment context, validity intervals, revocation and unresolved applicability.
- **PROJ-631-062: Uncertainty preservation into decision evaluation.** Source uncertainty, ignorance, latent alternatives, disagreement and their representation in plan/risk/utility evaluations.
- **PROJ-631-063: Causal-consequence support for plan ranking.** Causal-model references, action effects, side effects, counterfactual scope and unsupported consequence claims.
- **PROJ-631-064: Temporal freshness, divergence and replanning-trigger fidelity.** Model/observation times, validity limits, predicted/observed state divergence and owner trigger receipts.
- **PROJ-631-065: Decision-to-action authority-barrier audit.** Current preconditions, applicability, capability, consent, resource, authorization, dispatch and execution-state receipts.
- **PROJ-631-066: Expected-versus-observed outcome reconciliation and owner routing.** Decision assumptions, predicted outcomes, observed results, competing causes, canonical owners and revision status.

## 18. Additional decision-consumption conclusion constraints

1. A world model can be adequate for a task while a particular decision still consumes it incorrectly; model quality and consumption fidelity are separate conclusions.
2. Model availability, retrieval, citation, mention and actual use are different states.
3. Planning output, decision selection, authorization and execution are separate contracts and state transitions.
4. Uncertainty preservation is assessed at each handoff; uncertainty present in a source but absent from the decision record is a detectable information-loss defect.
5. Causal consequences and counterfactuals require owner-controlled support and bounded assumptions.
6. Replanning absence does not prove state stability or absence of trigger conditions.
7. A valid plan does not confer action authority, and a past authorization does not automatically survive material context change.
8. Expected/observed mismatch must not be attributed to the world model without discriminating evidence.
9. AL-631 does not duplicate AL-027/028/032/071/072/075/076/079/080/081/100/101 or their runtime state, planner, utility, authorization and causal mechanisms.
10. No new decision ledger, planner, action controller, authorization service, validity graph, causal graph or outcome-learning system is introduced.

## 19. End-to-end cognitive-cycle integrity invariants

### Perception, grounding and canonical world-state update

- **INV-631-661:** Every assessed perception-to-state transition is pinned to one canonical sensory episode and its source observation identities.
- **INV-631-662:** Measurement time and ingestion time remain distinct; ingestion time cannot silently replace acquisition time.
- **INV-631-663:** Calibration revision, sensor health, coordinate frame, units and transformation version remain bound to each material observation.
- **INV-631-664:** Direct observation, perceptual hypothesis, inferred relation, prior expectation and missing signal remain different evidence classes.
- **INV-631-665:** A grounded entity/referent identity is accepted only with canonical identity evidence and applicable context.
- **INV-631-666:** Correlated sensors are not counted as independent confirmation without an explicit dependence assessment.
- **INV-631-667:** Fusion preserves source disagreement, covariance/dependence assumptions and unresolved alternatives at the fidelity required by the owner contract.
- **INV-631-668:** Occlusion, non-identifiability and missing observations are not silently converted into negative facts or stable-state claims.
- **INV-631-669:** A canonical world-state update is attributable to the exact observation and transformation chain actually used.
- **INV-631-670:** AL-631 assesses perception/state lineage without creating a second sensory store, identity registry, fusion engine or world-state writer.

### World-state, task and goal/intention grounding

- **INV-631-671:** Every active goal or intention is linked to its originating instruction, canonical owner or explicitly marked inference.
- **INV-631-672:** Externally supplied objectives, delegated subgoals, inferred needs, constraints and preferences remain distinguishable.
- **INV-631-673:** An inferred need is never represented as a user instruction or consent without an explicit authorization record.
- **INV-631-674:** Each goal condition retains its canonical state dependencies, scope, horizon and validity boundary.
- **INV-631-675:** Goal priority and conflict resolution retain the decision frame and owner-issued preference/authority basis.
- **INV-631-676:** A satisfied, expired, invalidated, suspended or revoked goal is not silently treated as an unchanged active intention.
- **INV-631-677:** A material world-state change is assessed against the active intention's supporting assumptions and dependency receipts.
- **INV-631-678:** A delegated subgoal preserves its parent-goal identity, scope and constraints.
- **INV-631-679:** Persistence or revision of an intention has a contemporaneous reason and canonical event lineage.
- **INV-631-680:** AL-631 does not create motives, infer consent, reorder goals or maintain a parallel intention stack.

### Intention-to-plan continuity and decision alternative discrimination

- **INV-631-681:** Each selected plan is bound to the exact goal/intention revision it claims to serve.
- **INV-631-682:** Candidate generation, feasibility filtering, evaluation, pruning, selection and explanation remain distinct recorded operations.
- **INV-631-683:** A proxy objective cannot silently replace the originating goal or relax a hard constraint.
- **INV-631-684:** Each material plan premise is traceable to a canonical world-model claim or an explicit planner assumption.
- **INV-631-685:** Candidate feasibility is assessed under the same applicable context, resource and temporal assumptions used by the decision frame.
- **INV-631-686:** Rejected material alternatives retain their reason, evidence and decision-frame revision.
- **INV-631-687:** Missing or unexamined alternatives are not represented as evaluated and rejected.
- **INV-631-688:** Utility, risk, preference and hard-constraint criteria retain their distinct owner definitions and cannot be collapsed into one unsupported score.
- **INV-631-689:** Post-hoc explanation does not substitute for contemporaneous evidence of the selection process.
- **INV-631-690:** AL-631 does not generate, repair, prune, score or rank plans and does not create a second decision ledger.

### Decision-to-action identity and authorization commitment continuity

- **INV-631-691:** The selected action, authorization request, granted action and committed action retain exact canonical identity and version links.
- **INV-631-692:** Target identity, parameter values, units, coordinate frames and action semantics are preserved across serialization and dispatch preparation.
- **INV-631-693:** A label match or similar action name does not prove payload equivalence.
- **INV-631-694:** Capability, authority, consent, resource lease, idempotency, expiry and interlock evidence remain separate required barrier receipts.
- **INV-631-695:** Proposal, selection, authorization request, authorization grant, commitment, dispatch and execution start remain distinct states.
- **INV-631-696:** Any material payload, target or context change after authorization is checked against canonical invalidation and reauthorization rules.
- **INV-631-697:** Duplicate or replayed action requests remain detectable and are not counted as independent authorized commitments.
- **INV-631-698:** Resource availability or technical feasibility does not imply consent or action authority.
- **INV-631-699:** A missing, stale or contradictory barrier receipt prevents a positive commitment-integrity conclusion.
- **INV-631-700:** AL-631 does not grant, revoke, extend, renew or exercise action authority and does not dispatch commands.

### Execution-to-observation feedback and side-effect reconciliation

- **INV-631-701:** Execution events and post-action observations are bound to the exact committed action and episode.
- **INV-631-702:** Command requested, command accepted, dispatch delivered, actuator started, physical effect occurred and outcome observed remain distinct evidence states.
- **INV-631-703:** Acknowledgment or delivery alone does not establish physical execution or completion.
- **INV-631-704:** Sensor acquisition time, actuator event time and ingestion time remain distinct and are reconciled under owner clock/synchronization contracts.
- **INV-631-705:** Post-action observation retains calibration, health, coordinate frame and uncertainty provenance.
- **INV-631-706:** Predicted and observed transitions are compared at compatible times, frames, units and state definitions.
- **INV-631-707:** Partial completion, interruption, rollback, compensation and unknown side effects are represented distinctly.
- **INV-631-708:** A missing telemetry sample is not interpreted as evidence that no side effect occurred.
- **INV-631-709:** Canonical world-state updates after execution cite the actual post-action evidence used.
- **INV-631-710:** AL-631 does not issue actuator commands, assert completion or write canonical world state.

### Discrepancy, causal analysis and model revision continuity

- **INV-631-711:** Every discrepancy is bound to its original prediction, model revision, decision, committed action and observation evidence.
- **INV-631-712:** Observation fault, perception error, stale context, model misspecification, planning transformation, decision evaluation, authorization, execution and exogenous disturbance remain distinct candidate causes.
- **INV-631-713:** Multiple plausible causes remain unresolved when available evidence cannot discriminate them.
- **INV-631-714:** Correlation, temporal precedence or outcome success alone does not establish a causal mechanism.
- **INV-631-715:** Each proposed cause retains supporting evidence, counterevidence, scope, uncertainty and provenance.
- **INV-631-716:** A discriminating test is not claimed to have occurred unless its execution and evidence are recorded by the canonical owner.
- **INV-631-717:** A proposed correction, owner assignment or experiment result is distinct from an accepted model revision.
- **INV-631-718:** An accepted revision is linked to owner approval, validation basis, new artifact identity and publication/recovery state.
- **INV-631-719:** Impacted dependent artifacts and prior versions remain traceable after a correction.
- **INV-631-720:** AL-631 does not author causal explanations, execute experiments, rewrite models or promote revisions.

### Experience-to-competence learning governance

- **INV-631-721:** Every learning candidate retains source episode, task, domain, environment and evidence provenance.
- **INV-631-722:** Raw experience, curated evidence, hypothesis, candidate, evaluation, validation, acceptance, promotion and deployment remain distinct lifecycle states.
- **INV-631-723:** A successful episode is not generalized into a universal competence rule without target-domain evidence.
- **INV-631-724:** Ambiguous, failed and negative episodes are not silently discarded from the evidence accounting.
- **INV-631-725:** Training, selection, validation and final evaluation partitions preserve the canonical separation required to prevent leakage.
- **INV-631-726:** Evaluation representativeness, counterexamples, subgroup/domain coverage and negative transfer remain explicit.
- **INV-631-727:** A competence change is evaluated for regression, interference and previously supported capabilities, not only its target task.
- **INV-631-728:** Independent evidence admission and canonical owner acceptance are required before promotion when specified by the owner contract.
- **INV-631-729:** Publication, staged deployment, rollback and revalidation obligations retain versioned receipts.
- **INV-631-730:** AL-631 does not train, modify, promote, deploy or discard a competence candidate.

### Repeated cognitive-cycle continuity and evidence-based improvement

- **INV-631-731:** Every compared cycle pins task definition, environment regime, initial conditions, model/skill versions and evaluation protocol.
- **INV-631-732:** Episode comparability is demonstrated rather than assumed from shared task labels.
- **INV-631-733:** One cognitive identity is preserved across perception, goals, plans, decisions, actions, feedback and learning through canonical lineage.
- **INV-631-734:** Missing links in cycle lineage remain explicit and are not filled by temporal proximity or narrative plausibility.
- **INV-631-735:** Baseline and post-change performance use predeclared task-relevant measures and compatible observation quality.
- **INV-631-736:** Outcome quality, explanation quality, record completeness and confidence calibration are separate evaluation dimensions.
- **INV-631-737:** Improvement claims include uncertainty, sample coverage, failure severity, resource/time cost and regression evidence.
- **INV-631-738:** Human intervention, environment drift, changed task difficulty, selection bias and evaluation leakage are accounted for as possible confounders.
- **INV-631-739:** Null, negative and inconclusive results remain part of the evidence record and are not replaced by retrospective metric changes.
- **INV-631-740:** AL-631 issues only a bounded improvement assessment; it does not certify general intelligence or autonomously alter competence.

## 20. End-to-end cognitive-cycle read-only projections

- **PROJ-631-067: Perception-to-world-state evidence lineage.** Observation identity, acquisition/ingestion times, calibration, transforms, grounding, fusion, uncertainty and canonical state revision.
- **PROJ-631-068: World-state-to-goal/intention grounding.** Originating instruction, inferred needs, state dependencies, preferences, authority, conflicts, validity and intention revisions.
- **PROJ-631-069: Intention-to-plan-to-choice continuity.** Goal revision, candidate set, feasibility, evaluation frame, rejected alternatives, selected plan and contemporaneous rationale.
- **PROJ-631-070: Decision-to-authorized-action identity.** Selected action, exact payload, target, parameters, authorization, resource/consent receipts, commitment and invalidation events.
- **PROJ-631-071: Execution-to-observation feedback.** Dispatch/start/completion distinctions, actuator telemetry, sensor observations, time/frame alignment, partial effects and state updates.
- **PROJ-631-072: Discrepancy-to-causal-revision lineage.** Original prediction, observations, competing causes, evidence, owner decisions, accepted revisions and impact receipts.
- **PROJ-631-073: Experience-to-competence governance.** Source episodes, candidate lifecycle, data partitions, evaluation, independent acceptance, promotion, deployment and rollback.
- **PROJ-631-074: Repeated-cycle integrity and bounded improvement.** Comparable episodes, cognitive identity continuity, baseline/post-change measures, uncertainty, regression, confounders and claim boundaries.

## 21. Additional end-to-end cognitive-cycle conclusion constraints

1. A cognitive cycle is not a single monolithic procedure; it is a traceable composition of canonical owner operations with explicit boundaries and independently verifiable handoffs.
2. Perception is not world-state truth; a world-state update is not automatically a goal; an inferred need is not an instruction or consent.
3. Goal continuity is not plan validity; plan selection is not authorization; authorization is not execution; execution acknowledgment is not observed outcome.
4. The system must preserve observation provenance, model revisions, task context, uncertainty, authority and timing across every handoff.
5. A discrepancy initiates evidence-based attribution and owner routing, not automatic model rewriting.
6. Experience becomes a competence change only through canonical evidence preparation, evaluation, owner acceptance, publication and revalidation.
7. Improvement must be demonstrated on comparable episodes under a predeclared protocol; changed explanations or confidence alone are not evidence of improved competence.
8. No cycle-level assurance projection may become a new canonical state store, event ledger, planner, goal manager, action controller, causal engine or learning system.
9. AL-631 remains read-only and does not perform perception, goal generation, planning, decision-making, authorization, execution, state updates, experiments or learning promotion.
10. All positive conclusions are bounded by available evidence, owner contracts, task/domain and the exact revisions inspected.


## 22. Reasoning causal attribution closure projections

The supplementary AL631-CRCA-001 profile defines 108 normative invariants across nine groups and 18 read-only projections. These projections are assessment-local compositions of AL-615, AL-144, AL-130, AL-636-TUB, AL-607, AL-613, AL-631 and AL-637 owner records; they do not create new canonical stores.

- **PROJ-631-CRCA-001: CausalAttributionTargetManifest.**
- **PROJ-631-CRCA-002: AtomicOutputClauseInventory.**
- **PROJ-631-CRCA-003: OperationInputUseMatrix.**
- **PROJ-631-CRCA-004: ClauseSpecificDynamicExecutionSlice.**
- **PROJ-631-CRCA-005: TypedInputToTargetRelationMatrix.**
- **PROJ-631-CRCA-006: CausalModelAndIdentificationBoundary.**
- **PROJ-631-CRCA-007: CandidateNecessityAssessment.**
- **PROJ-631-CRCA-008: ModelRelativeSufficientSetAssessment.**
- **PROJ-631-CRCA-009: AlternativeRouteAndOverdeterminationMap.**
- **PROJ-631-CRCA-010: CounterfactualVariantAdmissibility.**
- **PROJ-631-CRCA-011: ClauseToInputCausalContributionMatrix.**
- **PROJ-631-CRCA-012: DecisionBasisAndRetrospectiveRationaleCrosswalk.**
- **PROJ-631-CRCA-013: CausalRobustnessAndSensitivityReport.**
- **PROJ-631-CRCA-014: HistoricalCausalAttributionCutoffView.**
- **PROJ-631-CRCA-015: TraceAndModelEvidenceCoverageVector.**
- **PROJ-631-CRCA-016: ProducerVerifierIndependenceMap.**
- **PROJ-631-CRCA-017: OwnerGapAndUnresolvedFrontier.**
- **PROJ-631-CRCA-018: CausalReasoningAttributionClosure.**

The 108 invariants are specified in `docs/architecture/00AR-04_AL-AR04-631_COGNITIVE_REASONING_CAUSAL_ATTRIBUTION_CLOSURE.md`; the 72 prospective scenarios CRCA-001…CRCA-072 are in `docs/experiments/631_AL631_COGNITIVE_REASONING_CAUSAL_ATTRIBUTION_VALIDATION_PLAN.md`, all NOT_STARTED.
