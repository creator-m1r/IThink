# AL-630 — Cross-Owner Contract Composition Validation Plan

**Maturity:** L1 documentary validation design. Every scenario is **NOT_STARTED**. No solver, checker, runtime, owner API or production environment is contacted.

## Validation rules

- Construct isolated synthetic components with explicit assume/guarantee contracts, typed interfaces, distinct owner versions and declared environment boundaries.
- Use contract semantics with documented satisfaction, refinement and composition operators; do not mix frameworks without a translation proof.
- Keep safety, liveness, performance, availability, durability, probability, security and epistemic status as separate dimensions.
- Include positive/negative cases, circular dependencies, environmental assumptions, concurrency, failures, stale versions and scope restrictions.
- Every top-level claim must trace to exact component premises and discharged proof obligations.
- A test is not a universal proof; a formal result remains conditional on axioms, model, checker and scope.
- No scenario is marked passed until executed and independently reviewed.

## Scenario matrix

### Group A — identity and authority

#### EXP-630-001 — resolve a noncanonical contract

- **Status:** NOT_STARTED
- **Setup:** Create two canonical owners and a consumer edge; inject the named identity, authority or revision ambiguity while retaining a fully pinned control reference. Target-specific case: resolve a noncanonical contract.
- **Action:** Resolve owner, revision and digest independently; attempt composition with the defective and control references; record the exact resolution gate that blocks the defective case. Scenario under test: resolve a noncanonical contract.
- **Expected:** Reject the ambiguous or noncanonical reference before semantic composition; accept only the unique immutable control reference.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if a guessed, mutable or ambiguous artifact is silently substituted.

#### EXP-630-002 — divergent revisions share one identifier

- **Status:** NOT_STARTED
- **Setup:** Create two canonical owners and a consumer edge; inject the named identity, authority or revision ambiguity while retaining a fully pinned control reference. Target-specific case: divergent revisions share one identifier.
- **Action:** Resolve owner, revision and digest independently; attempt composition with the defective and control references; record the exact resolution gate that blocks the defective case. Scenario under test: divergent revisions share one identifier.
- **Expected:** Reject the ambiguous or noncanonical reference before semantic composition; accept only the unique immutable control reference.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if a guessed, mutable or ambiguous artifact is silently substituted.

#### EXP-630-003 — contract authority is missing

- **Status:** NOT_STARTED
- **Setup:** Create two canonical owners and a consumer edge; inject the named identity, authority or revision ambiguity while retaining a fully pinned control reference. Target-specific case: contract authority is missing.
- **Action:** Resolve owner, revision and digest independently; attempt composition with the defective and control references; record the exact resolution gate that blocks the defective case. Scenario under test: contract authority is missing.
- **Expected:** Reject the ambiguous or noncanonical reference before semantic composition; accept only the unique immutable control reference.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if a guessed, mutable or ambiguous artifact is silently substituted.

#### EXP-630-004 — interface version changes mid-assessment

- **Status:** NOT_STARTED
- **Setup:** Create two canonical owners and a consumer edge; inject the named identity, authority or revision ambiguity while retaining a fully pinned control reference. Target-specific case: interface version changes mid-assessment.
- **Action:** Resolve owner, revision and digest independently; attempt composition with the defective and control references; record the exact resolution gate that blocks the defective case. Scenario under test: interface version changes mid-assessment.
- **Expected:** Reject the ambiguous or noncanonical reference before semantic composition; accept only the unique immutable control reference.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if a guessed, mutable or ambiguous artifact is silently substituted.

### Group B — assumption semantics

#### EXP-630-005 — environment assumption is implicit

- **Status:** NOT_STARTED
- **Setup:** Create an explicit typed assumption with owner, scope, validity interval and evidence; include one valid environmental support and one insufficient, stale or circular support. Target-specific case: environment assumption is implicit.
- **Action:** Compare the complete predicate with authoritative evidence and the composed environment; test entailment before allowing the dependent guarantee; preserve modality and conditions. Scenario under test: environment assumption is implicit.
- **Expected:** Only the supported predicate is discharged within its exact scope; unsupported, circular or unconditionalized assumptions remain open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an assumption proves itself, exceeds evidence scope or loses its conditions.

#### EXP-630-006 — assumption scope exceeds evidence

- **Status:** NOT_STARTED
- **Setup:** Create an explicit typed assumption with owner, scope, validity interval and evidence; include one valid environmental support and one insufficient, stale or circular support. Target-specific case: assumption scope exceeds evidence.
- **Action:** Compare the complete predicate with authoritative evidence and the composed environment; test entailment before allowing the dependent guarantee; preserve modality and conditions. Scenario under test: assumption scope exceeds evidence.
- **Expected:** Only the supported predicate is discharged within its exact scope; unsupported, circular or unconditionalized assumptions remain open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an assumption proves itself, exceeds evidence scope or loses its conditions.

#### EXP-630-007 — assumption is circularly justified

- **Status:** NOT_STARTED
- **Setup:** Create an explicit typed assumption with owner, scope, validity interval and evidence; include one valid environmental support and one insufficient, stale or circular support. Target-specific case: assumption is circularly justified.
- **Action:** Compare the complete predicate with authoritative evidence and the composed environment; test entailment before allowing the dependent guarantee; preserve modality and conditions. Scenario under test: assumption is circularly justified.
- **Expected:** Only the supported predicate is discharged within its exact scope; unsupported, circular or unconditionalized assumptions remain open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an assumption proves itself, exceeds evidence scope or loses its conditions.

#### EXP-630-008 — assumption is treated as unconditional fact

- **Status:** NOT_STARTED
- **Setup:** Create an explicit typed assumption with owner, scope, validity interval and evidence; include one valid environmental support and one insufficient, stale or circular support. Target-specific case: assumption is treated as unconditional fact.
- **Action:** Compare the complete predicate with authoritative evidence and the composed environment; test entailment before allowing the dependent guarantee; preserve modality and conditions. Scenario under test: assumption is treated as unconditional fact.
- **Expected:** Only the supported predicate is discharged within its exact scope; unsupported, circular or unconditionalized assumptions remain open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an assumption proves itself, exceeds evidence scope or loses its conditions.

### Group C — guarantee semantics

#### EXP-630-009 — guarantee omits enabling assumptions

- **Status:** NOT_STARTED
- **Setup:** Create an explicit typed assumption with owner, scope, validity interval and evidence; include one valid environmental support and one insufficient, stale or circular support. Target-specific case: guarantee omits enabling assumptions.
- **Action:** Compare the complete predicate with authoritative evidence and the composed environment; test entailment before allowing the dependent guarantee; preserve modality and conditions. Scenario under test: guarantee omits enabling assumptions.
- **Expected:** Only the supported predicate is discharged within its exact scope; unsupported, circular or unconditionalized assumptions remain open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an assumption proves itself, exceeds evidence scope or loses its conditions.

#### EXP-630-010 — probabilistic guarantee becomes deterministic

- **Status:** NOT_STARTED
- **Setup:** Create an explicit typed assumption with owner, scope, validity interval and evidence; include one valid environmental support and one insufficient, stale or circular support. Target-specific case: probabilistic guarantee becomes deterministic.
- **Action:** Compare the complete predicate with authoritative evidence and the composed environment; test entailment before allowing the dependent guarantee; preserve modality and conditions. Scenario under test: probabilistic guarantee becomes deterministic.
- **Expected:** Only the supported predicate is discharged within its exact scope; unsupported, circular or unconditionalized assumptions remain open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an assumption proves itself, exceeds evidence scope or loses its conditions.

#### EXP-630-011 — safety is confused with progress

- **Status:** NOT_STARTED
- **Setup:** Create an explicit typed assumption with owner, scope, validity interval and evidence; include one valid environmental support and one insufficient, stale or circular support. Target-specific case: safety is confused with progress.
- **Action:** Compare the complete predicate with authoritative evidence and the composed environment; test entailment before allowing the dependent guarantee; preserve modality and conditions. Scenario under test: safety is confused with progress.
- **Expected:** Only the supported predicate is discharged within its exact scope; unsupported, circular or unconditionalized assumptions remain open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an assumption proves itself, exceeds evidence scope or loses its conditions.

#### EXP-630-012 — local guarantee is presented as global

- **Status:** NOT_STARTED
- **Setup:** Create an explicit typed assumption with owner, scope, validity interval and evidence; include one valid environmental support and one insufficient, stale or circular support. Target-specific case: local guarantee is presented as global.
- **Action:** Compare the complete predicate with authoritative evidence and the composed environment; test entailment before allowing the dependent guarantee; preserve modality and conditions. Scenario under test: local guarantee is presented as global.
- **Expected:** Only the supported predicate is discharged within its exact scope; unsupported, circular or unconditionalized assumptions remain open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an assumption proves itself, exceeds evidence scope or loses its conditions.

### Group D — interface matching

#### EXP-630-013 — producer output type mismatches consumer input

- **Status:** NOT_STARTED
- **Setup:** Define producer and consumer schemas with versions, types, units, coordinate frames, optionality, null/error/timeout semantics and any declared adapter contract; inject the named mismatch. Target-specific case: producer output type mismatches consumer input.
- **Action:** Compare endpoints field-by-field and directionally; use conversions only under explicit owner-backed transformation contracts; verify the consumer assumption against upstream guarantees. Scenario under test: producer output type mismatches consumer input.
- **Expected:** Identify the exact incompatibility; reject or leave open unless a declared transformation preserves the required predicate.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if implicit casts, naming similarity or undeclared conversions are treated as compatibility.

#### EXP-630-014 — units or coordinate frames differ

- **Status:** NOT_STARTED
- **Setup:** Define producer and consumer schemas with versions, types, units, coordinate frames, optionality, null/error/timeout semantics and any declared adapter contract; inject the named mismatch. Target-specific case: units or coordinate frames differ.
- **Action:** Compare endpoints field-by-field and directionally; use conversions only under explicit owner-backed transformation contracts; verify the consumer assumption against upstream guarantees. Scenario under test: units or coordinate frames differ.
- **Expected:** Identify the exact incompatibility; reject or leave open unless a declared transformation preserves the required predicate.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if implicit casts, naming similarity or undeclared conversions are treated as compatibility.

#### EXP-630-015 — required field is optional

- **Status:** NOT_STARTED
- **Setup:** Define producer and consumer schemas with versions, types, units, coordinate frames, optionality, null/error/timeout semantics and any declared adapter contract; inject the named mismatch. Target-specific case: required field is optional.
- **Action:** Compare endpoints field-by-field and directionally; use conversions only under explicit owner-backed transformation contracts; verify the consumer assumption against upstream guarantees. Scenario under test: required field is optional.
- **Expected:** Identify the exact incompatibility; reject or leave open unless a declared transformation preserves the required predicate.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if implicit casts, naming similarity or undeclared conversions are treated as compatibility.

#### EXP-630-016 — error and timeout semantics disagree

- **Status:** NOT_STARTED
- **Setup:** Define producer and consumer schemas with versions, types, units, coordinate frames, optionality, null/error/timeout semantics and any declared adapter contract; inject the named mismatch. Target-specific case: error and timeout semantics disagree.
- **Action:** Compare endpoints field-by-field and directionally; use conversions only under explicit owner-backed transformation contracts; verify the consumer assumption against upstream guarantees. Scenario under test: error and timeout semantics disagree.
- **Expected:** Identify the exact incompatibility; reject or leave open unless a declared transformation preserves the required predicate.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if implicit casts, naming similarity or undeclared conversions are treated as compatibility.

### Group E — assumption satisfaction

#### EXP-630-017 — consumer assumption is not entailed upstream

- **Status:** NOT_STARTED
- **Setup:** Define producer and consumer schemas with versions, types, units, coordinate frames, optionality, null/error/timeout semantics and any declared adapter contract; inject the named mismatch. Target-specific case: consumer assumption is not entailed upstream.
- **Action:** Compare endpoints field-by-field and directionally; use conversions only under explicit owner-backed transformation contracts; verify the consumer assumption against upstream guarantees. Scenario under test: consumer assumption is not entailed upstream.
- **Expected:** Identify the exact incompatibility; reject or leave open unless a declared transformation preserves the required predicate.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if implicit casts, naming similarity or undeclared conversions are treated as compatibility.

#### EXP-630-018 — assumption depends on unmodeled environment

- **Status:** NOT_STARTED
- **Setup:** Define producer and consumer schemas with versions, types, units, coordinate frames, optionality, null/error/timeout semantics and any declared adapter contract; inject the named mismatch. Target-specific case: assumption depends on unmodeled environment.
- **Action:** Compare endpoints field-by-field and directionally; use conversions only under explicit owner-backed transformation contracts; verify the consumer assumption against upstream guarantees. Scenario under test: assumption depends on unmodeled environment.
- **Expected:** Identify the exact incompatibility; reject or leave open unless a declared transformation preserves the required predicate.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if implicit casts, naming similarity or undeclared conversions are treated as compatibility.

#### EXP-630-019 — assumption has only statistical support

- **Status:** NOT_STARTED
- **Setup:** Define producer and consumer schemas with versions, types, units, coordinate frames, optionality, null/error/timeout semantics and any declared adapter contract; inject the named mismatch. Target-specific case: assumption has only statistical support.
- **Action:** Compare endpoints field-by-field and directionally; use conversions only under explicit owner-backed transformation contracts; verify the consumer assumption against upstream guarantees. Scenario under test: assumption has only statistical support.
- **Expected:** Identify the exact incompatibility; reject or leave open unless a declared transformation preserves the required predicate.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if implicit casts, naming similarity or undeclared conversions are treated as compatibility.

#### EXP-630-020 — assumption relies on stale configuration

- **Status:** NOT_STARTED
- **Setup:** Define producer and consumer schemas with versions, types, units, coordinate frames, optionality, null/error/timeout semantics and any declared adapter contract; inject the named mismatch. Target-specific case: assumption relies on stale configuration.
- **Action:** Compare endpoints field-by-field and directionally; use conversions only under explicit owner-backed transformation contracts; verify the consumer assumption against upstream guarantees. Scenario under test: assumption relies on stale configuration.
- **Expected:** Identify the exact incompatibility; reject or leave open unless a declared transformation preserves the required predicate.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if implicit casts, naming similarity or undeclared conversions are treated as compatibility.

### Group F — guarantee entailment

#### EXP-630-021 — component guarantee does not entail requested property

- **Status:** NOT_STARTED
- **Setup:** Create a chain of individually valid guarantees with differing strength, conditions and scope; include a negative control whose premises truly entail the requested property. Target-specific case: component guarantee does not entail requested property.
- **Action:** Construct the implication chain and check quantifiers, modality, conditions and scope at each inference; compare the result with the weakest mandatory premise. Scenario under test: component guarantee does not entail requested property.
- **Expected:** Return only the strongest property entailed by every premise; stronger or broader claims are NOT_ENTAILED.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if a local guarantee becomes global or restrictions disappear.

#### EXP-630-022 — guarantee weakened but marked unchanged

- **Status:** NOT_STARTED
- **Setup:** Create a chain of individually valid guarantees with differing strength, conditions and scope; include a negative control whose premises truly entail the requested property. Target-specific case: guarantee weakened but marked unchanged.
- **Action:** Construct the implication chain and check quantifiers, modality, conditions and scope at each inference; compare the result with the weakest mandatory premise. Scenario under test: guarantee weakened but marked unchanged.
- **Expected:** Return only the strongest property entailed by every premise; stronger or broader claims are NOT_ENTAILED.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if a local guarantee becomes global or restrictions disappear.

#### EXP-630-023 — derived guarantee exceeds weakest premise

- **Status:** NOT_STARTED
- **Setup:** Create a chain of individually valid guarantees with differing strength, conditions and scope; include a negative control whose premises truly entail the requested property. Target-specific case: derived guarantee exceeds weakest premise.
- **Action:** Construct the implication chain and check quantifiers, modality, conditions and scope at each inference; compare the result with the weakest mandatory premise. Scenario under test: derived guarantee exceeds weakest premise.
- **Expected:** Return only the strongest property entailed by every premise; stronger or broader claims are NOT_ENTAILED.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if a local guarantee becomes global or restrictions disappear.

#### EXP-630-024 — scope restriction is dropped

- **Status:** NOT_STARTED
- **Setup:** Create a chain of individually valid guarantees with differing strength, conditions and scope; include a negative control whose premises truly entail the requested property. Target-specific case: scope restriction is dropped.
- **Action:** Construct the implication chain and check quantifiers, modality, conditions and scope at each inference; compare the result with the weakest mandatory premise. Scenario under test: scope restriction is dropped.
- **Expected:** Return only the strongest property entailed by every premise; stronger or broader claims are NOT_ENTAILED.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if a local guarantee becomes global or restrictions disappear.

### Group G — parallel composition

#### EXP-630-025 — parallel assumptions conflict

- **Status:** NOT_STARTED
- **Setup:** Model concurrent components, shared resources and mutable state with explicit ownership and scheduling assumptions; inject interference or conflicting ownership. Target-specific case: parallel assumptions conflict.
- **Action:** Enumerate concurrent accesses; inspect isolation, races, resource contention and arbitration; compare joint behavior against each local contract. Scenario under test: parallel assumptions conflict.
- **Expected:** Interference blocks parallel composition; shared ownership requires explicit arbitration; noninterfering control remains bounded.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if independent local correctness is assumed to prove joint correctness.

#### EXP-630-026 — shared output ownership is ambiguous

- **Status:** NOT_STARTED
- **Setup:** Model concurrent components, shared resources and mutable state with explicit ownership and scheduling assumptions; inject interference or conflicting ownership. Target-specific case: shared output ownership is ambiguous.
- **Action:** Enumerate concurrent accesses; inspect isolation, races, resource contention and arbitration; compare joint behavior against each local contract. Scenario under test: shared output ownership is ambiguous.
- **Expected:** Interference blocks parallel composition; shared ownership requires explicit arbitration; noninterfering control remains bounded.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if independent local correctness is assumed to prove joint correctness.

#### EXP-630-027 — interference invalidates local guarantee

- **Status:** NOT_STARTED
- **Setup:** Model concurrent components, shared resources and mutable state with explicit ownership and scheduling assumptions; inject interference or conflicting ownership. Target-specific case: interference invalidates local guarantee.
- **Action:** Enumerate concurrent accesses; inspect isolation, races, resource contention and arbitration; compare joint behavior against each local contract. Scenario under test: interference invalidates local guarantee.
- **Expected:** Interference blocks parallel composition; shared ownership requires explicit arbitration; noninterfering control remains bounded.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if independent local correctness is assumed to prove joint correctness.

#### EXP-630-028 — components share hidden mutable state

- **Status:** NOT_STARTED
- **Setup:** Model concurrent components, shared resources and mutable state with explicit ownership and scheduling assumptions; inject interference or conflicting ownership. Target-specific case: components share hidden mutable state.
- **Action:** Enumerate concurrent accesses; inspect isolation, races, resource contention and arbitration; compare joint behavior against each local contract. Scenario under test: components share hidden mutable state.
- **Expected:** Interference blocks parallel composition; shared ownership requires explicit arbitration; noninterfering control remains bounded.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if independent local correctness is assumed to prove joint correctness.

### Group H — sequential composition

#### EXP-630-029 — postcondition fails next precondition

- **Status:** NOT_STARTED
- **Setup:** Define a multi-stage sequence with pre/postconditions, transformations, order, failure propagation and time bounds; inject the named handoff, ordering, feedback or deadlock defect. Target-specific case: postcondition fails next precondition.
- **Action:** Check each postcondition against the next precondition after transformation; propagate timeout/cancellation/partial results; for cycles require an admitted rule and grounded premises. Scenario under test: postcondition fails next precondition.
- **Expected:** Expose the first broken handoff or progress obligation and block the end-to-end claim.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if missing handoff entailment, unsupported order, lossy conversion or circularity is hidden.

#### EXP-630-030 — intermediate transformation is lossy

- **Status:** NOT_STARTED
- **Setup:** Define a multi-stage sequence with pre/postconditions, transformations, order, failure propagation and time bounds; inject the named handoff, ordering, feedback or deadlock defect. Target-specific case: intermediate transformation is lossy.
- **Action:** Check each postcondition against the next precondition after transformation; propagate timeout/cancellation/partial results; for cycles require an admitted rule and grounded premises. Scenario under test: intermediate transformation is lossy.
- **Expected:** Expose the first broken handoff or progress obligation and block the end-to-end claim.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if missing handoff entailment, unsupported order, lossy conversion or circularity is hidden.

#### EXP-630-031 — handoff changes modality or uncertainty

- **Status:** NOT_STARTED
- **Setup:** Define a multi-stage sequence with pre/postconditions, transformations, order, failure propagation and time bounds; inject the named handoff, ordering, feedback or deadlock defect. Target-specific case: handoff changes modality or uncertainty.
- **Action:** Check each postcondition against the next precondition after transformation; propagate timeout/cancellation/partial results; for cycles require an admitted rule and grounded premises. Scenario under test: handoff changes modality or uncertainty.
- **Expected:** Expose the first broken handoff or progress obligation and block the end-to-end claim.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if missing handoff entailment, unsupported order, lossy conversion or circularity is hidden.

#### EXP-630-032 — sequence assumes unsupported ordering

- **Status:** NOT_STARTED
- **Setup:** Define a multi-stage sequence with pre/postconditions, transformations, order, failure propagation and time bounds; inject the named handoff, ordering, feedback or deadlock defect. Target-specific case: sequence assumes unsupported ordering.
- **Action:** Check each postcondition against the next precondition after transformation; propagate timeout/cancellation/partial results; for cycles require an admitted rule and grounded premises. Scenario under test: sequence assumes unsupported ordering.
- **Expected:** Expose the first broken handoff or progress obligation and block the end-to-end claim.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if missing handoff entailment, unsupported order, lossy conversion or circularity is hidden.

### Group I — feedback composition

#### EXP-630-033 — feedback loop has circular assumptions

- **Status:** NOT_STARTED
- **Setup:** Define a multi-stage sequence with pre/postconditions, transformations, order, failure propagation and time bounds; inject the named handoff, ordering, feedback or deadlock defect. Target-specific case: feedback loop has circular assumptions.
- **Action:** Check each postcondition against the next precondition after transformation; propagate timeout/cancellation/partial results; for cycles require an admitted rule and grounded premises. Scenario under test: feedback loop has circular assumptions.
- **Expected:** Expose the first broken handoff or progress obligation and block the end-to-end claim.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if missing handoff entailment, unsupported order, lossy conversion or circularity is hidden.

#### EXP-630-034 — controller relies on unproved plant response

- **Status:** NOT_STARTED
- **Setup:** Define a multi-stage sequence with pre/postconditions, transformations, order, failure propagation and time bounds; inject the named handoff, ordering, feedback or deadlock defect. Target-specific case: controller relies on unproved plant response.
- **Action:** Check each postcondition against the next precondition after transformation; propagate timeout/cancellation/partial results; for cycles require an admitted rule and grounded premises. Scenario under test: controller relies on unproved plant response.
- **Expected:** Expose the first broken handoff or progress obligation and block the end-to-end claim.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if missing handoff entailment, unsupported order, lossy conversion or circularity is hidden.

#### EXP-630-035 — feedback delay violates timing contract

- **Status:** NOT_STARTED
- **Setup:** Define a multi-stage sequence with pre/postconditions, transformations, order, failure propagation and time bounds; inject the named handoff, ordering, feedback or deadlock defect. Target-specific case: feedback delay violates timing contract.
- **Action:** Check each postcondition against the next precondition after transformation; propagate timeout/cancellation/partial results; for cycles require an admitted rule and grounded premises. Scenario under test: feedback delay violates timing contract.
- **Expected:** Expose the first broken handoff or progress obligation and block the end-to-end claim.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if missing handoff entailment, unsupported order, lossy conversion or circularity is hidden.

#### EXP-630-036 — progress fails under deadlock

- **Status:** NOT_STARTED
- **Setup:** Define a multi-stage sequence with pre/postconditions, transformations, order, failure propagation and time bounds; inject the named handoff, ordering, feedback or deadlock defect. Target-specific case: progress fails under deadlock.
- **Action:** Check each postcondition against the next precondition after transformation; propagate timeout/cancellation/partial results; for cycles require an admitted rule and grounded premises. Scenario under test: progress fails under deadlock.
- **Expected:** Expose the first broken handoff or progress obligation and block the end-to-end claim.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if missing handoff entailment, unsupported order, lossy conversion or circularity is hidden.

### Group J — refinement and substitution

#### EXP-630-037 — replacement strengthens assumptions

- **Status:** NOT_STARTED
- **Setup:** Specify original and substitute contracts, assumptions, guarantees, scope, interface and failure modes; include one valid substitute control. Target-specific case: replacement strengthens assumptions.
- **Action:** Check assumption direction and guarantee entailment; compare interface, scope, error, timeout, cancellation and degraded-mode semantics. Scenario under test: replacement strengthens assumptions.
- **Expected:** Reject the violating substitute; admit a valid substitute only within consumer scope and preserved failure semantics.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if stronger assumptions or weaker guarantees pass as refinement.

#### EXP-630-038 — refinement weakens required guarantee

- **Status:** NOT_STARTED
- **Setup:** Specify original and substitute contracts, assumptions, guarantees, scope, interface and failure modes; include one valid substitute control. Target-specific case: refinement weakens required guarantee.
- **Action:** Check assumption direction and guarantee entailment; compare interface, scope, error, timeout, cancellation and degraded-mode semantics. Scenario under test: refinement weakens required guarantee.
- **Expected:** Reject the violating substitute; admit a valid substitute only within consumer scope and preserved failure semantics.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if stronger assumptions or weaker guarantees pass as refinement.

#### EXP-630-039 — replacement adds uncovered behavior

- **Status:** NOT_STARTED
- **Setup:** Specify original and substitute contracts, assumptions, guarantees, scope, interface and failure modes; include one valid substitute control. Target-specific case: replacement adds uncovered behavior.
- **Action:** Check assumption direction and guarantee entailment; compare interface, scope, error, timeout, cancellation and degraded-mode semantics. Scenario under test: replacement adds uncovered behavior.
- **Expected:** Reject the violating substitute; admit a valid substitute only within consumer scope and preserved failure semantics.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if stronger assumptions or weaker guarantees pass as refinement.

#### EXP-630-040 — substitute changes failure semantics

- **Status:** NOT_STARTED
- **Setup:** Specify original and substitute contracts, assumptions, guarantees, scope, interface and failure modes; include one valid substitute control. Target-specific case: substitute changes failure semantics.
- **Action:** Check assumption direction and guarantee entailment; compare interface, scope, error, timeout, cancellation and degraded-mode semantics. Scenario under test: substitute changes failure semantics.
- **Expected:** Reject the violating substitute; admit a valid substitute only within consumer scope and preserved failure semantics.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if stronger assumptions or weaker guarantees pass as refinement.

### Group K — contract version drift

#### EXP-630-041 — owner revision changes after composition

- **Status:** NOT_STARTED
- **Setup:** Pin contract, interface, schema, implementation/configuration and proof digests; inject the named post-pin change while retaining an unchanged dependency control. Target-specific case: owner revision changes after composition.
- **Action:** Re-resolve exact revisions; identify dependent obligations and consumers; invalidate affected conclusions and preserve unaffected evidence whose validity envelope still matches. Scenario under test: owner revision changes after composition.
- **Expected:** Mark affected composition STALE/DRIFTED; require refreshed premises; retain unaffected subproofs where justified.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if changed evidence remains admitted or unrelated evidence is indiscriminately discarded.

#### EXP-630-042 — schema changes without contract revision

- **Status:** NOT_STARTED
- **Setup:** Pin contract, interface, schema, implementation/configuration and proof digests; inject the named post-pin change while retaining an unchanged dependency control. Target-specific case: schema changes without contract revision.
- **Action:** Re-resolve exact revisions; identify dependent obligations and consumers; invalidate affected conclusions and preserve unaffected evidence whose validity envelope still matches. Scenario under test: schema changes without contract revision.
- **Expected:** Mark affected composition STALE/DRIFTED; require refreshed premises; retain unaffected subproofs where justified.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if changed evidence remains admitted or unrelated evidence is indiscriminately discarded.

#### EXP-630-043 — configuration profile is stale

- **Status:** NOT_STARTED
- **Setup:** Pin contract, interface, schema, implementation/configuration and proof digests; inject the named post-pin change while retaining an unchanged dependency control. Target-specific case: configuration profile is stale.
- **Action:** Re-resolve exact revisions; identify dependent obligations and consumers; invalidate affected conclusions and preserve unaffected evidence whose validity envelope still matches. Scenario under test: configuration profile is stale.
- **Expected:** Mark affected composition STALE/DRIFTED; require refreshed premises; retain unaffected subproofs where justified.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if changed evidence remains admitted or unrelated evidence is indiscriminately discarded.

#### EXP-630-044 — proof reused after dependency drift

- **Status:** NOT_STARTED
- **Setup:** Pin contract, interface, schema, implementation/configuration and proof digests; inject the named post-pin change while retaining an unchanged dependency control. Target-specific case: proof reused after dependency drift.
- **Action:** Re-resolve exact revisions; identify dependent obligations and consumers; invalidate affected conclusions and preserve unaffected evidence whose validity envelope still matches. Scenario under test: proof reused after dependency drift.
- **Expected:** Mark affected composition STALE/DRIFTED; require refreshed premises; retain unaffected subproofs where justified.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if changed evidence remains admitted or unrelated evidence is indiscriminately discarded.

### Group L — failure and degradation

#### EXP-630-045 — component fails outside declared fault model

- **Status:** NOT_STARTED
- **Setup:** Pin contract, interface, schema, implementation/configuration and proof digests; inject the named post-pin change while retaining an unchanged dependency control. Target-specific case: component fails outside declared fault model.
- **Action:** Re-resolve exact revisions; identify dependent obligations and consumers; invalidate affected conclusions and preserve unaffected evidence whose validity envelope still matches. Scenario under test: component fails outside declared fault model.
- **Expected:** Mark affected composition STALE/DRIFTED; require refreshed premises; retain unaffected subproofs where justified.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if changed evidence remains admitted or unrelated evidence is indiscriminately discarded.

#### EXP-630-046 — fallback violates downstream assumptions

- **Status:** NOT_STARTED
- **Setup:** Pin contract, interface, schema, implementation/configuration and proof digests; inject the named post-pin change while retaining an unchanged dependency control. Target-specific case: fallback violates downstream assumptions.
- **Action:** Re-resolve exact revisions; identify dependent obligations and consumers; invalidate affected conclusions and preserve unaffected evidence whose validity envelope still matches. Scenario under test: fallback violates downstream assumptions.
- **Expected:** Mark affected composition STALE/DRIFTED; require refreshed premises; retain unaffected subproofs where justified.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if changed evidence remains admitted or unrelated evidence is indiscriminately discarded.

#### EXP-630-047 — degraded mode is treated as nominal

- **Status:** NOT_STARTED
- **Setup:** Pin contract, interface, schema, implementation/configuration and proof digests; inject the named post-pin change while retaining an unchanged dependency control. Target-specific case: degraded mode is treated as nominal.
- **Action:** Re-resolve exact revisions; identify dependent obligations and consumers; invalidate affected conclusions and preserve unaffected evidence whose validity envelope still matches. Scenario under test: degraded mode is treated as nominal.
- **Expected:** Mark affected composition STALE/DRIFTED; require refreshed premises; retain unaffected subproofs where justified.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if changed evidence remains admitted or unrelated evidence is indiscriminately discarded.

#### EXP-630-048 — partial availability promoted to full guarantee

- **Status:** NOT_STARTED
- **Setup:** Pin contract, interface, schema, implementation/configuration and proof digests; inject the named post-pin change while retaining an unchanged dependency control. Target-specific case: partial availability promoted to full guarantee.
- **Action:** Re-resolve exact revisions; identify dependent obligations and consumers; invalidate affected conclusions and preserve unaffected evidence whose validity envelope still matches. Scenario under test: partial availability promoted to full guarantee.
- **Expected:** Mark affected composition STALE/DRIFTED; require refreshed premises; retain unaffected subproofs where justified.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if changed evidence remains admitted or unrelated evidence is indiscriminately discarded.

### Group M — time and resource budgets

#### EXP-630-049 — local latency exceeds end-to-end deadline

- **Status:** NOT_STARTED
- **Setup:** Define clock domains, latency bounds, capacity units, concurrency, fairness and deadline semantics; inject the named clock, contention, capacity or fairness defect. Target-specific case: local latency exceeds end-to-end deadline.
- **Action:** Normalize only with declared clock/unit mappings; compose bounds under declared semantics; count shared capacity once and compare with deadline. Scenario under test: local latency exceeds end-to-end deadline.
- **Expected:** Derive timing/resource claims only when compatible premises entail them; otherwise keep obligations open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if incomparable clocks, double-counted capacity or unstated fairness supports a claim.

#### EXP-630-050 — resource assumptions double count capacity

- **Status:** NOT_STARTED
- **Setup:** Define clock domains, latency bounds, capacity units, concurrency, fairness and deadline semantics; inject the named clock, contention, capacity or fairness defect. Target-specific case: resource assumptions double count capacity.
- **Action:** Normalize only with declared clock/unit mappings; compose bounds under declared semantics; count shared capacity once and compare with deadline. Scenario under test: resource assumptions double count capacity.
- **Expected:** Derive timing/resource claims only when compatible premises entail them; otherwise keep obligations open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if incomparable clocks, double-counted capacity or unstated fairness supports a claim.

#### EXP-630-051 — clock domains are incompatible

- **Status:** NOT_STARTED
- **Setup:** Define clock domains, latency bounds, capacity units, concurrency, fairness and deadline semantics; inject the named clock, contention, capacity or fairness defect. Target-specific case: clock domains are incompatible.
- **Action:** Normalize only with declared clock/unit mappings; compose bounds under declared semantics; count shared capacity once and compare with deadline. Scenario under test: clock domains are incompatible.
- **Expected:** Derive timing/resource claims only when compatible premises entail them; otherwise keep obligations open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if incomparable clocks, double-counted capacity or unstated fairness supports a claim.

#### EXP-630-052 — liveness omits fairness assumptions

- **Status:** NOT_STARTED
- **Setup:** Define clock domains, latency bounds, capacity units, concurrency, fairness and deadline semantics; inject the named clock, contention, capacity or fairness defect. Target-specific case: liveness omits fairness assumptions.
- **Action:** Normalize only with declared clock/unit mappings; compose bounds under declared semantics; count shared capacity once and compare with deadline. Scenario under test: liveness omits fairness assumptions.
- **Expected:** Derive timing/resource claims only when compatible premises entail them; otherwise keep obligations open.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if incomparable clocks, double-counted capacity or unstated fairness supports a claim.

### Group N — uncertainty and probability

#### EXP-630-053 — probability spaces are incompatible

- **Status:** NOT_STARTED
- **Setup:** Define probability spaces, event populations, conditioning, dependence, calibration and confidence semantics; inject incompatible populations or unknown dependence. Target-specific case: probability spaces are incompatible.
- **Action:** Check measure compatibility and dependence; aggregate only with a declared justified joint model; preserve unknown values as unknown. Scenario under test: probability spaces are incompatible.
- **Expected:** Compose only mathematically compatible probability claims; never turn unknown probability into zero or assume independence.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if independence, common calibration or numeric probability is invented.

#### EXP-630-054 — correlated failures assumed independent

- **Status:** NOT_STARTED
- **Setup:** Define probability spaces, event populations, conditioning, dependence, calibration and confidence semantics; inject incompatible populations or unknown dependence. Target-specific case: correlated failures assumed independent.
- **Action:** Check measure compatibility and dependence; aggregate only with a declared justified joint model; preserve unknown values as unknown. Scenario under test: correlated failures assumed independent.
- **Expected:** Compose only mathematically compatible probability claims; never turn unknown probability into zero or assume independence.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if independence, common calibration or numeric probability is invented.

#### EXP-630-055 — confidence levels combined without model

- **Status:** NOT_STARTED
- **Setup:** Define probability spaces, event populations, conditioning, dependence, calibration and confidence semantics; inject incompatible populations or unknown dependence. Target-specific case: confidence levels combined without model.
- **Action:** Check measure compatibility and dependence; aggregate only with a declared justified joint model; preserve unknown values as unknown. Scenario under test: confidence levels combined without model.
- **Expected:** Compose only mathematically compatible probability claims; never turn unknown probability into zero or assume independence.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if independence, common calibration or numeric probability is invented.

#### EXP-630-056 — unknown probability treated as zero

- **Status:** NOT_STARTED
- **Setup:** Define probability spaces, event populations, conditioning, dependence, calibration and confidence semantics; inject incompatible populations or unknown dependence. Target-specific case: unknown probability treated as zero.
- **Action:** Check measure compatibility and dependence; aggregate only with a declared justified joint model; preserve unknown values as unknown. Scenario under test: unknown probability treated as zero.
- **Expected:** Compose only mathematically compatible probability claims; never turn unknown probability into zero or assume independence.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if independence, common calibration or numeric probability is invented.

### Group O — safety and security composition

#### EXP-630-057 — local access controls do not compose

- **Status:** NOT_STARTED
- **Setup:** Define principals, policies, trust boundaries, information labels, monitor assumptions and allowed state transitions; inject the named policy conflict or boundary leak. Target-specific case: local access controls do not compose.
- **Action:** Trace data/control effects across boundaries; check access and information-flow composition; verify monitor integration assumptions and receiving safe-input contracts. Scenario under test: local access controls do not compose.
- **Expected:** Report the exact violated boundary or missing premise; withhold the end-to-end property until required obligations discharge.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if local controls are presumed to compose or safe-state labels are treated as universal.

#### EXP-630-058 — adapter leaks across information-flow boundary

- **Status:** NOT_STARTED
- **Setup:** Define principals, policies, trust boundaries, information labels, monitor assumptions and allowed state transitions; inject the named policy conflict or boundary leak. Target-specific case: adapter leaks across information-flow boundary.
- **Action:** Trace data/control effects across boundaries; check access and information-flow composition; verify monitor integration assumptions and receiving safe-input contracts. Scenario under test: adapter leaks across information-flow boundary.
- **Expected:** Report the exact violated boundary or missing premise; withhold the end-to-end property until required obligations discharge.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if local controls are presumed to compose or safe-state labels are treated as universal.

#### EXP-630-059 — monitor guarantee lacks integration assumption

- **Status:** NOT_STARTED
- **Setup:** Define principals, policies, trust boundaries, information labels, monitor assumptions and allowed state transitions; inject the named policy conflict or boundary leak. Target-specific case: monitor guarantee lacks integration assumption.
- **Action:** Trace data/control effects across boundaries; check access and information-flow composition; verify monitor integration assumptions and receiving safe-input contracts. Scenario under test: monitor guarantee lacks integration assumption.
- **Expected:** Report the exact violated boundary or missing premise; withhold the end-to-end property until required obligations discharge.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if local controls are presumed to compose or safe-state labels are treated as universal.

#### EXP-630-060 — one safe state is another component's unsafe input

- **Status:** NOT_STARTED
- **Setup:** Define principals, policies, trust boundaries, information labels, monitor assumptions and allowed state transitions; inject the named policy conflict or boundary leak. Target-specific case: one safe state is another component's unsafe input.
- **Action:** Trace data/control effects across boundaries; check access and information-flow composition; verify monitor integration assumptions and receiving safe-input contracts. Scenario under test: one safe state is another component's unsafe input.
- **Expected:** Report the exact violated boundary or missing premise; withhold the end-to-end property until required obligations discharge.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if local controls are presumed to compose or safe-state labels are treated as universal.

### Group P — causal and visibility compatibility

#### EXP-630-061 — composition assumes unsupported causal order

- **Status:** NOT_STARTED
- **Setup:** Create owner-native causal, visibility, snapshot and verification receipts for a multi-owner path; inject the named ordering, scope, atomicity or status defect. Target-specific case: composition assumes unsupported causal order.
- **Action:** Resolve receipt owners and revisions; compare property/scope/status semantics; reconstruct predecessor closure; distinguish causality from atomicity and verification from authorization. Scenario under test: composition assumes unsupported causal order.
- **Expected:** Retain only properties supported by all receipts; missing predecessors, incomparable snapshots or scope mismatch block dependent claims.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if correlation is treated as causality, closure as atomicity or evidence status is strengthened.

#### EXP-630-062 — predecessor visibility weaker than consumer needs

- **Status:** NOT_STARTED
- **Setup:** Create owner-native causal, visibility, snapshot and verification receipts for a multi-owner path; inject the named ordering, scope, atomicity or status defect. Target-specific case: predecessor visibility weaker than consumer needs.
- **Action:** Resolve receipt owners and revisions; compare property/scope/status semantics; reconstruct predecessor closure; distinguish causality from atomicity and verification from authorization. Scenario under test: predecessor visibility weaker than consumer needs.
- **Expected:** Retain only properties supported by all receipts; missing predecessors, incomparable snapshots or scope mismatch block dependent claims.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if correlation is treated as causality, closure as atomicity or evidence status is strengthened.

#### EXP-630-063 — snapshot guarantees are incomparable

- **Status:** NOT_STARTED
- **Setup:** Create owner-native causal, visibility, snapshot and verification receipts for a multi-owner path; inject the named ordering, scope, atomicity or status defect. Target-specific case: snapshot guarantees are incomparable.
- **Action:** Resolve receipt owners and revisions; compare property/scope/status semantics; reconstruct predecessor closure; distinguish causality from atomicity and verification from authorization. Scenario under test: snapshot guarantees are incomparable.
- **Expected:** Retain only properties supported by all receipts; missing predecessors, incomparable snapshots or scope mismatch block dependent claims.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if correlation is treated as causality, closure as atomicity or evidence status is strengthened.

#### EXP-630-064 — causal closure mistaken for atomicity

- **Status:** NOT_STARTED
- **Setup:** Create owner-native causal, visibility, snapshot and verification receipts for a multi-owner path; inject the named ordering, scope, atomicity or status defect. Target-specific case: causal closure mistaken for atomicity.
- **Action:** Resolve receipt owners and revisions; compare property/scope/status semantics; reconstruct predecessor closure; distinguish causality from atomicity and verification from authorization. Scenario under test: causal closure mistaken for atomicity.
- **Expected:** Retain only properties supported by all receipts; missing predecessors, incomparable snapshots or scope mismatch block dependent claims.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if correlation is treated as causality, closure as atomicity or evidence status is strengthened.

### Group Q — verification semantics

#### EXP-630-065 — receipt scope differs across components

- **Status:** NOT_STARTED
- **Setup:** Create owner-native causal, visibility, snapshot and verification receipts for a multi-owner path; inject the named ordering, scope, atomicity or status defect. Target-specific case: receipt scope differs across components.
- **Action:** Resolve receipt owners and revisions; compare property/scope/status semantics; reconstruct predecessor closure; distinguish causality from atomicity and verification from authorization. Scenario under test: receipt scope differs across components.
- **Expected:** Retain only properties supported by all receipts; missing predecessors, incomparable snapshots or scope mismatch block dependent claims.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if correlation is treated as causality, closure as atomicity or evidence status is strengthened.

#### EXP-630-066 — result status strengthened at boundary

- **Status:** NOT_STARTED
- **Setup:** Create owner-native causal, visibility, snapshot and verification receipts for a multi-owner path; inject the named ordering, scope, atomicity or status defect. Target-specific case: result status strengthened at boundary.
- **Action:** Resolve receipt owners and revisions; compare property/scope/status semantics; reconstruct predecessor closure; distinguish causality from atomicity and verification from authorization. Scenario under test: result status strengthened at boundary.
- **Expected:** Retain only properties supported by all receipts; missing predecessors, incomparable snapshots or scope mismatch block dependent claims.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if correlation is treated as causality, closure as atomicity or evidence status is strengthened.

#### EXP-630-067 — assurance method labels are not equivalent

- **Status:** NOT_STARTED
- **Setup:** Create owner-native causal, visibility, snapshot and verification receipts for a multi-owner path; inject the named ordering, scope, atomicity or status defect. Target-specific case: assurance method labels are not equivalent.
- **Action:** Resolve receipt owners and revisions; compare property/scope/status semantics; reconstruct predecessor closure; distinguish causality from atomicity and verification from authorization. Scenario under test: assurance method labels are not equivalent.
- **Expected:** Retain only properties supported by all receipts; missing predecessors, incomparable snapshots or scope mismatch block dependent claims.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if correlation is treated as causality, closure as atomicity or evidence status is strengthened.

#### EXP-630-068 — unverified premise hidden by aggregate success

- **Status:** NOT_STARTED
- **Setup:** Create owner-native causal, visibility, snapshot and verification receipts for a multi-owner path; inject the named ordering, scope, atomicity or status defect. Target-specific case: unverified premise hidden by aggregate success.
- **Action:** Resolve receipt owners and revisions; compare property/scope/status semantics; reconstruct predecessor closure; distinguish causality from atomicity and verification from authorization. Scenario under test: unverified premise hidden by aggregate success.
- **Expected:** Retain only properties supported by all receipts; missing predecessors, incomparable snapshots or scope mismatch block dependent claims.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if correlation is treated as causality, closure as atomicity or evidence status is strengthened.

### Group R — assumption ownership

#### EXP-630-069 — no canonical assumption owner

- **Status:** NOT_STARTED
- **Setup:** Create an assumption inventory with candidate owners, discharge evidence, external actors, shared services, environmental events and a declared boundary; inject missing authority or omitted dependency. Target-specific case: no canonical assumption owner.
- **Action:** Resolve canonical authority; compare conflicting claims; require explicit discharge; enumerate external influences and invalidate assumptions contradicted by the injected event. Scenario under test: no canonical assumption owner.
- **Expected:** Ownerless/disputed assumptions remain unresolved; omitted influences become explicit boundary obligations.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if authority is guessed or downstream use is mistaken for discharge.

#### EXP-630-070 — two owners claim contradictory authority

- **Status:** NOT_STARTED
- **Setup:** Create an assumption inventory with candidate owners, discharge evidence, external actors, shared services, environmental events and a declared boundary; inject missing authority or omitted dependency. Target-specific case: two owners claim contradictory authority.
- **Action:** Resolve canonical authority; compare conflicting claims; require explicit discharge; enumerate external influences and invalidate assumptions contradicted by the injected event. Scenario under test: two owners claim contradictory authority.
- **Expected:** Ownerless/disputed assumptions remain unresolved; omitted influences become explicit boundary obligations.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if authority is guessed or downstream use is mistaken for discharge.

#### EXP-630-071 — assumption discharge evidence missing

- **Status:** NOT_STARTED
- **Setup:** Create an assumption inventory with candidate owners, discharge evidence, external actors, shared services, environmental events and a declared boundary; inject missing authority or omitted dependency. Target-specific case: assumption discharge evidence missing.
- **Action:** Resolve canonical authority; compare conflicting claims; require explicit discharge; enumerate external influences and invalidate assumptions contradicted by the injected event. Scenario under test: assumption discharge evidence missing.
- **Expected:** Ownerless/disputed assumptions remain unresolved; omitted influences become explicit boundary obligations.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if authority is guessed or downstream use is mistaken for discharge.

#### EXP-630-072 — assumption silently transferred downstream

- **Status:** NOT_STARTED
- **Setup:** Create an assumption inventory with candidate owners, discharge evidence, external actors, shared services, environmental events and a declared boundary; inject missing authority or omitted dependency. Target-specific case: assumption silently transferred downstream.
- **Action:** Resolve canonical authority; compare conflicting claims; require explicit discharge; enumerate external influences and invalidate assumptions contradicted by the injected event. Scenario under test: assumption silently transferred downstream.
- **Expected:** Ownerless/disputed assumptions remain unresolved; omitted influences become explicit boundary obligations.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if authority is guessed or downstream use is mistaken for discharge.

### Group S — environment closure

#### EXP-630-073 — external actor behavior omitted

- **Status:** NOT_STARTED
- **Setup:** Create an assumption inventory with candidate owners, discharge evidence, external actors, shared services, environmental events and a declared boundary; inject missing authority or omitted dependency. Target-specific case: external actor behavior omitted.
- **Action:** Resolve canonical authority; compare conflicting claims; require explicit discharge; enumerate external influences and invalidate assumptions contradicted by the injected event. Scenario under test: external actor behavior omitted.
- **Expected:** Ownerless/disputed assumptions remain unresolved; omitted influences become explicit boundary obligations.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if authority is guessed or downstream use is mistaken for discharge.

#### EXP-630-074 — shared service outside boundary

- **Status:** NOT_STARTED
- **Setup:** Create an assumption inventory with candidate owners, discharge evidence, external actors, shared services, environmental events and a declared boundary; inject missing authority or omitted dependency. Target-specific case: shared service outside boundary.
- **Action:** Resolve canonical authority; compare conflicting claims; require explicit discharge; enumerate external influences and invalidate assumptions contradicted by the injected event. Scenario under test: shared service outside boundary.
- **Expected:** Ownerless/disputed assumptions remain unresolved; omitted influences become explicit boundary obligations.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if authority is guessed or downstream use is mistaken for discharge.

#### EXP-630-075 — environment event invalidates guarantee

- **Status:** NOT_STARTED
- **Setup:** Create an assumption inventory with candidate owners, discharge evidence, external actors, shared services, environmental events and a declared boundary; inject missing authority or omitted dependency. Target-specific case: environment event invalidates guarantee.
- **Action:** Resolve canonical authority; compare conflicting claims; require explicit discharge; enumerate external influences and invalidate assumptions contradicted by the injected event. Scenario under test: environment event invalidates guarantee.
- **Expected:** Ownerless/disputed assumptions remain unresolved; omitted influences become explicit boundary obligations.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if authority is guessed or downstream use is mistaken for discharge.

#### EXP-630-076 — boundary excludes required dependency

- **Status:** NOT_STARTED
- **Setup:** Create an assumption inventory with candidate owners, discharge evidence, external actors, shared services, environmental events and a declared boundary; inject missing authority or omitted dependency. Target-specific case: boundary excludes required dependency.
- **Action:** Resolve canonical authority; compare conflicting claims; require explicit discharge; enumerate external influences and invalidate assumptions contradicted by the injected event. Scenario under test: boundary excludes required dependency.
- **Expected:** Ownerless/disputed assumptions remain unresolved; omitted influences become explicit boundary obligations.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if authority is guessed or downstream use is mistaken for discharge.

### Group T — circular reasoning

#### EXP-630-077 — A assumes B while B assumes A

- **Status:** NOT_STARTED
- **Setup:** Construct a directed assumption/proof graph containing the named cycle and an acyclic grounded control; mark every edge with owner, predicate and evidence. Target-specific case: A assumes B while B assumes A.
- **Action:** Compute strongly connected components; identify independent bases; test only explicitly declared circular rules and their side conditions; preserve cycle membership. Scenario under test: A assumes B while B assumes A.
- **Expected:** Cycles without a sound admitted rule and grounded obligations remain CIRCULARITY_UNRESOLVED.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if mutual assumptions count as independent evidence or cycle structure is hidden.

#### EXP-630-078 — circular proof lacks independent base

- **Status:** NOT_STARTED
- **Setup:** Construct a directed assumption/proof graph containing the named cycle and an acyclic grounded control; mark every edge with owner, predicate and evidence. Target-specific case: circular proof lacks independent base.
- **Action:** Compute strongly connected components; identify independent bases; test only explicitly declared circular rules and their side conditions; preserve cycle membership. Scenario under test: circular proof lacks independent base.
- **Expected:** Cycles without a sound admitted rule and grounded obligations remain CIRCULARITY_UNRESOLVED.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if mutual assumptions count as independent evidence or cycle structure is hidden.

#### EXP-630-079 — mutual assumptions mistaken for satisfaction

- **Status:** NOT_STARTED
- **Setup:** Construct a directed assumption/proof graph containing the named cycle and an acyclic grounded control; mark every edge with owner, predicate and evidence. Target-specific case: mutual assumptions mistaken for satisfaction.
- **Action:** Compute strongly connected components; identify independent bases; test only explicitly declared circular rules and their side conditions; preserve cycle membership. Scenario under test: mutual assumptions mistaken for satisfaction.
- **Expected:** Cycles without a sound admitted rule and grounded obligations remain CIRCULARITY_UNRESOLVED.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if mutual assumptions count as independent evidence or cycle structure is hidden.

#### EXP-630-080 — cycle hidden by flattened graph

- **Status:** NOT_STARTED
- **Setup:** Construct a directed assumption/proof graph containing the named cycle and an acyclic grounded control; mark every edge with owner, predicate and evidence. Target-specific case: cycle hidden by flattened graph.
- **Action:** Compute strongly connected components; identify independent bases; test only explicitly declared circular rules and their side conditions; preserve cycle membership. Scenario under test: cycle hidden by flattened graph.
- **Expected:** Cycles without a sound admitted rule and grounded obligations remain CIRCULARITY_UNRESOLVED.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if mutual assumptions count as independent evidence or cycle structure is hidden.

### Group U — composition algebra

#### EXP-630-081 — composition order changes meaning

- **Status:** NOT_STARTED
- **Setup:** Create at least three contracts, an intermediate abstraction and an explicit composition operator; provide a proven algebraic law only for the valid control. Target-specific case: composition order changes meaning.
- **Action:** Evaluate order and parenthesization; inspect whether abstraction preserves constraints; apply associativity only under its exact theorem and side conditions. Scenario under test: composition order changes meaning.
- **Expected:** Preserve order unless equivalence is proven; lost constraints or unsupported laws leave the target unproved.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if algebraic laws are generalized beyond declared semantics.

#### EXP-630-082 — intermediate abstraction loses constraint

- **Status:** NOT_STARTED
- **Setup:** Create at least three contracts, an intermediate abstraction and an explicit composition operator; provide a proven algebraic law only for the valid control. Target-specific case: intermediate abstraction loses constraint.
- **Action:** Evaluate order and parenthesization; inspect whether abstraction preserves constraints; apply associativity only under its exact theorem and side conditions. Scenario under test: intermediate abstraction loses constraint.
- **Expected:** Preserve order unless equivalence is proven; lost constraints or unsupported laws leave the target unproved.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if algebraic laws are generalized beyond declared semantics.

#### EXP-630-083 — associativity assumed without theorem

- **Status:** NOT_STARTED
- **Setup:** Create at least three contracts, an intermediate abstraction and an explicit composition operator; provide a proven algebraic law only for the valid control. Target-specific case: associativity assumed without theorem.
- **Action:** Evaluate order and parenthesization; inspect whether abstraction preserves constraints; apply associativity only under its exact theorem and side conditions. Scenario under test: associativity assumed without theorem.
- **Expected:** Preserve order unless equivalence is proven; lost constraints or unsupported laws leave the target unproved.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if algebraic laws are generalized beyond declared semantics.

#### EXP-630-084 — parenthesization hides mismatch

- **Status:** NOT_STARTED
- **Setup:** Create at least three contracts, an intermediate abstraction and an explicit composition operator; provide a proven algebraic law only for the valid control. Target-specific case: parenthesization hides mismatch.
- **Action:** Evaluate order and parenthesization; inspect whether abstraction preserves constraints; apply associativity only under its exact theorem and side conditions. Scenario under test: parenthesization hides mismatch.
- **Expected:** Preserve order unless equivalence is proven; lost constraints or unsupported laws leave the target unproved.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if algebraic laws are generalized beyond declared semantics.

### Group V — nonfunctional properties

#### EXP-630-085 — availability combined incorrectly

- **Status:** NOT_STARTED
- **Setup:** Define separate availability, durability, latency-distribution and efficiency contracts with populations, workloads, failure models, acknowledgment semantics and contention assumptions. Target-specific case: availability combined incorrectly.
- **Action:** Compose each dimension under its own semantics; distinguish acknowledgment from durable commit; evaluate tail latency under the joint model and include contention. Scenario under test: availability combined incorrectly.
- **Expected:** Issue independent dispositions per property; unsupported dimensions remain open even if another passes.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if unlike metrics are collapsed or percentiles/availability are naively combined.

#### EXP-630-086 — durability inferred from acknowledgment

- **Status:** NOT_STARTED
- **Setup:** Define separate availability, durability, latency-distribution and efficiency contracts with populations, workloads, failure models, acknowledgment semantics and contention assumptions. Target-specific case: durability inferred from acknowledgment.
- **Action:** Compose each dimension under its own semantics; distinguish acknowledgment from durable commit; evaluate tail latency under the joint model and include contention. Scenario under test: durability inferred from acknowledgment.
- **Expected:** Issue independent dispositions per property; unsupported dimensions remain open even if another passes.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if unlike metrics are collapsed or percentiles/availability are naively combined.

#### EXP-630-087 — latency percentile composition unsound

- **Status:** NOT_STARTED
- **Setup:** Define separate availability, durability, latency-distribution and efficiency contracts with populations, workloads, failure models, acknowledgment semantics and contention assumptions. Target-specific case: latency percentile composition unsound.
- **Action:** Compose each dimension under its own semantics; distinguish acknowledgment from durable commit; evaluate tail latency under the joint model and include contention. Scenario under test: latency percentile composition unsound.
- **Expected:** Issue independent dispositions per property; unsupported dimensions remain open even if another passes.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if unlike metrics are collapsed or percentiles/availability are naively combined.

#### EXP-630-088 — efficiency omits contention

- **Status:** NOT_STARTED
- **Setup:** Define separate availability, durability, latency-distribution and efficiency contracts with populations, workloads, failure models, acknowledgment semantics and contention assumptions. Target-specific case: efficiency omits contention.
- **Action:** Compose each dimension under its own semantics; distinguish acknowledgment from durable commit; evaluate tail latency under the joint model and include contention. Scenario under test: efficiency omits contention.
- **Expected:** Issue independent dispositions per property; unsupported dimensions remain open even if another passes.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if unlike metrics are collapsed or percentiles/availability are naively combined.

### Group W — proof obligations

#### EXP-630-089 — proof obligation has no owner

- **Status:** NOT_STARTED
- **Setup:** Create a top-level claim, finite obligation set, mandatory components, exact model/checker/evidence bindings and system scope; inject missing owner, stale digest or unsupported universal claim. Target-specific case: proof obligation has no owner.
- **Action:** Assign canonical owners to obligations; bind results to exact artifacts, models, checkers and scopes; build a derivation tree and compare leaves/conclusion to the requested claim. Scenario under test: proof obligation has no owner.
- **Expected:** Admit only when every mandatory obligation is discharged and the derivation entails the exact bounded target; finite tests are not universal proof.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an obligation is ownerless, evidence unbound, a component omitted or claim exceeds premises.

#### EXP-630-090 — proof uses stale contract digest

- **Status:** NOT_STARTED
- **Setup:** Create a top-level claim, finite obligation set, mandatory components, exact model/checker/evidence bindings and system scope; inject missing owner, stale digest or unsupported universal claim. Target-specific case: proof uses stale contract digest.
- **Action:** Assign canonical owners to obligations; bind results to exact artifacts, models, checkers and scopes; build a derivation tree and compare leaves/conclusion to the requested claim. Scenario under test: proof uses stale contract digest.
- **Expected:** Admit only when every mandatory obligation is discharged and the derivation entails the exact bounded target; finite tests are not universal proof.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an obligation is ownerless, evidence unbound, a component omitted or claim exceeds premises.

#### EXP-630-091 — solver result not bound to model

- **Status:** NOT_STARTED
- **Setup:** Create a top-level claim, finite obligation set, mandatory components, exact model/checker/evidence bindings and system scope; inject missing owner, stale digest or unsupported universal claim. Target-specific case: solver result not bound to model.
- **Action:** Assign canonical owners to obligations; bind results to exact artifacts, models, checkers and scopes; build a derivation tree and compare leaves/conclusion to the requested claim. Scenario under test: solver result not bound to model.
- **Expected:** Admit only when every mandatory obligation is discharged and the derivation entails the exact bounded target; finite tests are not universal proof.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an obligation is ownerless, evidence unbound, a component omitted or claim exceeds premises.

#### EXP-630-092 — finite tests presented as universal proof

- **Status:** NOT_STARTED
- **Setup:** Create a top-level claim, finite obligation set, mandatory components, exact model/checker/evidence bindings and system scope; inject missing owner, stale digest or unsupported universal claim. Target-specific case: finite tests presented as universal proof.
- **Action:** Assign canonical owners to obligations; bind results to exact artifacts, models, checkers and scopes; build a derivation tree and compare leaves/conclusion to the requested claim. Scenario under test: finite tests presented as universal proof.
- **Expected:** Admit only when every mandatory obligation is discharged and the derivation entails the exact bounded target; finite tests are not universal proof.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an obligation is ownerless, evidence unbound, a component omitted or claim exceeds premises.

### Group X — top-level derivation

#### EXP-630-093 — top-level guarantee lacks derivation tree

- **Status:** NOT_STARTED
- **Setup:** Create a top-level claim, finite obligation set, mandatory components, exact model/checker/evidence bindings and system scope; inject missing owner, stale digest or unsupported universal claim. Target-specific case: top-level guarantee lacks derivation tree.
- **Action:** Assign canonical owners to obligations; bind results to exact artifacts, models, checkers and scopes; build a derivation tree and compare leaves/conclusion to the requested claim. Scenario under test: top-level guarantee lacks derivation tree.
- **Expected:** Admit only when every mandatory obligation is discharged and the derivation entails the exact bounded target; finite tests are not universal proof.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an obligation is ownerless, evidence unbound, a component omitted or claim exceeds premises.

#### EXP-630-094 — mandatory component omitted

- **Status:** NOT_STARTED
- **Setup:** Create a top-level claim, finite obligation set, mandatory components, exact model/checker/evidence bindings and system scope; inject missing owner, stale digest or unsupported universal claim. Target-specific case: mandatory component omitted.
- **Action:** Assign canonical owners to obligations; bind results to exact artifacts, models, checkers and scopes; build a derivation tree and compare leaves/conclusion to the requested claim. Scenario under test: mandatory component omitted.
- **Expected:** Admit only when every mandatory obligation is discharged and the derivation entails the exact bounded target; finite tests are not universal proof.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an obligation is ownerless, evidence unbound, a component omitted or claim exceeds premises.

#### EXP-630-095 — claim stronger than premises

- **Status:** NOT_STARTED
- **Setup:** Create a top-level claim, finite obligation set, mandatory components, exact model/checker/evidence bindings and system scope; inject missing owner, stale digest or unsupported universal claim. Target-specific case: claim stronger than premises.
- **Action:** Assign canonical owners to obligations; bind results to exact artifacts, models, checkers and scopes; build a derivation tree and compare leaves/conclusion to the requested claim. Scenario under test: claim stronger than premises.
- **Expected:** Admit only when every mandatory obligation is discharged and the derivation entails the exact bounded target; finite tests are not universal proof.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an obligation is ownerless, evidence unbound, a component omitted or claim exceeds premises.

#### EXP-630-096 — claim scope differs from system scope

- **Status:** NOT_STARTED
- **Setup:** Create a top-level claim, finite obligation set, mandatory components, exact model/checker/evidence bindings and system scope; inject missing owner, stale digest or unsupported universal claim. Target-specific case: claim scope differs from system scope.
- **Action:** Assign canonical owners to obligations; bind results to exact artifacts, models, checkers and scopes; build a derivation tree and compare leaves/conclusion to the requested claim. Scenario under test: claim scope differs from system scope.
- **Expected:** Admit only when every mandatory obligation is discharged and the derivation entails the exact bounded target; finite tests are not universal proof.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if an obligation is ownerless, evidence unbound, a component omitted or claim exceeds premises.

### Group Y — change impact

#### EXP-630-097 — component change fails to invalidate composition

- **Status:** NOT_STARTED
- **Setup:** Start from a valid composition with explicit premise-to-subproof-to-consumer dependencies; inject a changed premise with both affected and unaffected descendants. Target-specific case: component change fails to invalidate composition.
- **Action:** Trace the change through canonical dependency/lineage owners; identify affected obligations and transitive consumers; preserve valid unaffected subproofs; reject obsolete discharges. Scenario under test: component change fails to invalidate composition.
- **Expected:** Invalidate only affected obligations; enumerate transitive consumers; require refreshed discharge for recomposition.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if affected consumers are missed or obsolete discharge survives.

#### EXP-630-098 — unaffected subproof discarded

- **Status:** NOT_STARTED
- **Setup:** Start from a valid composition with explicit premise-to-subproof-to-consumer dependencies; inject a changed premise with both affected and unaffected descendants. Target-specific case: unaffected subproof discarded.
- **Action:** Trace the change through canonical dependency/lineage owners; identify affected obligations and transitive consumers; preserve valid unaffected subproofs; reject obsolete discharges. Scenario under test: unaffected subproof discarded.
- **Expected:** Invalidate only affected obligations; enumerate transitive consumers; require refreshed discharge for recomposition.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if affected consumers are missed or obsolete discharge survives.

#### EXP-630-099 — transitive consumer omitted

- **Status:** NOT_STARTED
- **Setup:** Start from a valid composition with explicit premise-to-subproof-to-consumer dependencies; inject a changed premise with both affected and unaffected descendants. Target-specific case: transitive consumer omitted.
- **Action:** Trace the change through canonical dependency/lineage owners; identify affected obligations and transitive consumers; preserve valid unaffected subproofs; reject obsolete discharges. Scenario under test: transitive consumer omitted.
- **Expected:** Invalidate only affected obligations; enumerate transitive consumers; require refreshed discharge for recomposition.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if affected consumers are missed or obsolete discharge survives.

#### EXP-630-100 — recomposition reuses obsolete discharge

- **Status:** NOT_STARTED
- **Setup:** Start from a valid composition with explicit premise-to-subproof-to-consumer dependencies; inject a changed premise with both affected and unaffected descendants. Target-specific case: recomposition reuses obsolete discharge.
- **Action:** Trace the change through canonical dependency/lineage owners; identify affected obligations and transitive consumers; preserve valid unaffected subproofs; reject obsolete discharges. Scenario under test: recomposition reuses obsolete discharge.
- **Expected:** Invalidate only affected obligations; enumerate transitive consumers; require refreshed discharge for recomposition.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if affected consumers are missed or obsolete discharge survives.

### Group Z — consumer admission

#### EXP-630-101 — consumer uses composition outside purpose

- **Status:** NOT_STARTED
- **Setup:** Create a consumer-scoped receipt with purpose, audience, claim, restrictions, validity and evidence references; request use beyond one declared bound. Target-specific case: consumer uses composition outside purpose.
- **Action:** Compare requested use to purpose, audience, scope and validity; test attempted authorization; reconstruct basis from immutable references and record unresolved links. Scenario under test: consumer uses composition outside purpose.
- **Expected:** Out-of-purpose use is denied; receipt is not authorization; restrictions remain visible and basis is reproducible only from resolvable artifacts.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if receipt becomes permission, limitations are ignored or evidentiary basis cannot be reconstructed.

#### EXP-630-102 — receipt treated as authorization

- **Status:** NOT_STARTED
- **Setup:** Create a consumer-scoped receipt with purpose, audience, claim, restrictions, validity and evidence references; request use beyond one declared bound. Target-specific case: receipt treated as authorization.
- **Action:** Compare requested use to purpose, audience, scope and validity; test attempted authorization; reconstruct basis from immutable references and record unresolved links. Scenario under test: receipt treated as authorization.
- **Expected:** Out-of-purpose use is denied; receipt is not authorization; restrictions remain visible and basis is reproducible only from resolvable artifacts.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if receipt becomes permission, limitations are ignored or evidentiary basis cannot be reconstructed.

#### EXP-630-103 — consumer ignores restrictions

- **Status:** NOT_STARTED
- **Setup:** Create a consumer-scoped receipt with purpose, audience, claim, restrictions, validity and evidence references; request use beyond one declared bound. Target-specific case: consumer ignores restrictions.
- **Action:** Compare requested use to purpose, audience, scope and validity; test attempted authorization; reconstruct basis from immutable references and record unresolved links. Scenario under test: consumer ignores restrictions.
- **Expected:** Out-of-purpose use is denied; receipt is not authorization; restrictions remain visible and basis is reproducible only from resolvable artifacts.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if receipt becomes permission, limitations are ignored or evidentiary basis cannot be reconstructed.

#### EXP-630-104 — consumer cannot reconstruct basis

- **Status:** NOT_STARTED
- **Setup:** Create a consumer-scoped receipt with purpose, audience, claim, restrictions, validity and evidence references; request use beyond one declared bound. Target-specific case: consumer cannot reconstruct basis.
- **Action:** Compare requested use to purpose, audience, scope and validity; test attempted authorization; reconstruct basis from immutable references and record unresolved links. Scenario under test: consumer cannot reconstruct basis.
- **Expected:** Out-of-purpose use is denied; receipt is not authorization; restrictions remain visible and basis is reproducible only from resolvable artifacts.
- **Evidence:** Scenario fixture; canonical owner/revision references; exact digests; relevant predicates and interface artifacts; intermediate obligation dispositions; counterexample or proof trace where applicable; final bounded verdict; independent review record.
- **Failure condition:** Failure if receipt becomes permission, limitations are ignored or evidentiary basis cannot be reconstructed.

## Acceptance gate

All 104 scenarios must eventually be executed in an isolated synthetic contract-composition harness and independently reviewed before implementation readiness can be claimed. Structural document checks do not prove soundness or completeness of a contract algebra. No solver, model checker, synthesis engine, adapter runtime, benchmark, database migration, CI or GitHub Actions workflow is part of AL-630.
