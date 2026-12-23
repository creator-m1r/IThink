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