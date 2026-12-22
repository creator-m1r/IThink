# AL-AR04-267 — Experiment Candidate Space Compiler

**Identifier:** AL-AR04-267  
**Owner procedure:** AL-AR04-123-03 — Build the experiment-candidate space.  
**Level:** L1 deterministic typed candidate compiler.  
**Status:** implementation authored; preflight harness NOT RUN; EXP-143 NOT_STARTED.  
**Parent:** AL-265 verified research intake and AL-266 typed pairwise prediction map.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-267 compiles explicitly supplied research-action proposals into a versioned, traceable candidate set. It operationalizes the AL-123-03 requirement to consider different ways of obtaining discriminating evidence while retaining unavailable, prohibited, unsafe, unknown and resource-constrained proposals instead of silently deleting them.

AL-267 is a candidate-space compiler, not a fully autonomous physical experiment inventor. It validates and preserves candidate proposals supplied by a researcher, an upstream planning process, or a separately validated candidate-generation method. It records which candidate families were considered and which were excluded. Its completeness claim is strictly bounded by the declared search coverage.

## 2. Position in AL-123

1. AL-265 creates the immutable, provenance-preserving AL-123 research-intake packet.
2. AL-266 maps explicit typed predictions for competing hypotheses.
3. AL-267 compiles explicit experiment and observation candidates (AL-123-03).
4. AL-123-04 must subsequently assess actual discriminability, including measurement resolution, selection effects, causal-path blocking and non-discriminating pairs.
5. AL-123-05 must separately assess diagnostic utility.
6. AL-123-06 must assess model adequacy and misspecification.
7. AL-123-07 may robustly rank candidates only after those prerequisite profiles exist.
8. AL-123-08 owns safety, reversibility and authority decisions.
9. AL-123-09 owns protocol preregistration.

AL-267 does not skip, emulate or claim completion of any later stage.

## 3. Candidate families

The explicit candidate-kind vocabulary includes:
- `REPEATED_OBSERVATION`: repeat observation without an intervention;
- `INDEPENDENT_MEASUREMENT_CHANNEL`: use a distinct measurement channel;
- `HIDDEN_VARIABLE_MEASUREMENT`: measure a previously hidden variable;
- `TEMPORAL_WINDOW_OR_FREQUENCY_CHANGE`: change observation window or sampling frequency;
- `NATURAL_EXPERIMENT`: exploit a naturally occurring contrast;
- `QUASI_EXPERIMENT`: use a non-randomized comparison design;
- `CONTROLLED_INTERVENTION`: a controlled intervention requiring explicit authority review;
- `SIMULATION`: computational consistency or scenario analysis, not a physical experiment;
- `INDEPENDENT_REPLICATION`: replication on an independent sample or in another environment;
- `OTHER_EXPLICITLY_DESCRIBED`: a fully described proposal not represented by the preceding families.

These are candidate families, not a ranking and not an assertion that every family is appropriate for every domain.

## 4. Input contracts

### 4.1 AL-265 intake

Required format `ithink.al231-disagreement-research-intake/1`, valid canonical SHA-256 packet digest, exact source matrix identity/version, and at least two versioned hypotheses. AL-267 recomputes the packet digest before using hypothesis data. The digest is an integrity consistency check, not a digital signature or producer authentication.

### 4.2 AL-266 prediction map

Required format `ithink.al123-pairwise-prediction-map/1`, algorithm identity AL-AR04-266, valid canonical SHA-256 map digest, typed-prediction and pair collections, and source intake packet digest exactly equal to the AL-265 packet supplied to AL-267. AL-267 independently recomputes the map digest. The map is referenced, not interpreted as a scientific verdict.

### 4.3 Candidate proposal

Each proposal requires:
- unique `candidate_id`;
- `candidate_kind`;
- explicit `goal`;
- explicit `operation`;
- non-empty structured `conditions`;
- list of `measured_outputs`;
- list of `possible_outcomes`;
- structured `resource_requirements`;
- list of `required_permissions`;
- explicit `availability`: AVAILABLE, UNAVAILABLE or UNKNOWN;
- `unavailability_reasons`;
- explicit `safety_state`.

Optional preserved fields include permission state, reversibility, search basis, source references and notes. Unknown or absent safety/permission knowledge is not converted into permission or safety.

An UNAVAILABLE candidate must include at least one reason. An AVAILABLE candidate cannot simultaneously carry unavailability reasons. A controlled intervention cannot declare by itself that no permission is required. A reviewed-permitted safety state requires an explicit permission basis.

### 4.4 Search coverage declaration

The caller must supply:
- stable search ID;
- scope description;
- candidate families searched;
- candidate families excluded;
- search limitations.

The output never claims global exhaustiveness. It may claim only that the supplied candidate set was compiled relative to the exact declared search coverage.

## 5. Output contract

Format: `ithink.al123-experiment-candidate-space/1`.

The result preserves:
- AL-265 packet digest and matrix identity/version;
- AL-266 map format, digest and status;
- declared search coverage and its limitation;
- exact versioned hypothesis scope;
- all validated candidates, including unavailable candidates;
- candidate kind, goal, operation, conditions, measured outputs and possible outcomes;
- resource requirements, required permissions, permission state, availability and reasons;
- safety state and reversibility declaration;
- source references, search basis and notes;
- per-candidate completeness status and missing fields;
- aggregate counts for available, unavailable, unknown and incomplete candidates;
- deterministic canonical SHA-256 digest;
- explicit epistemic and execution boundaries.

Statuses:
- `NO_CANDIDATE_PROPOSALS`;
- `CANDIDATE_SPACE_INCOMPLETE`;
- `CANDIDATE_SPACE_COMPILED_NOT_DISCRIMINABILITY_ASSESSED`.

A complete declaration means required fields have been declared. It does not mean the candidate is scientifically sound, safe, authorized, feasible, informative or executable.

## 6. Failure behavior

Malformed packet/map, digest mismatch, provenance mismatch, duplicate IDs, unknown candidate kind, invalid structured fields, contradictory availability/reason combinations, or unsafe permission self-declaration fail closed with explicit error codes.

Incomplete but structurally valid information remains represented as an incomplete candidate declaration. Unavailable candidates remain in the output with reasons. Unknown availability remains UNKNOWN and blocks complete-set status.

## 7. Forty implementation procedures

1. Validate the AL-265 intake format.
2. Validate the AL-265 packet digest syntax.
3. Recompute the AL-265 canonical packet digest.
4. Reject a changed AL-265 packet.
5. Validate the AL-266 map format.
6. Validate the AL-266 algorithm identity.
7. Validate the AL-266 map digest syntax.
8. Recompute the AL-266 canonical map digest.
9. Verify the AL-266 map references the exact AL-265 packet digest.
10. Require the AL-266 typed-prediction and pairwise collections.
11. Require candidate proposals to be a list.
12. Validate the versioned hypothesis set.
13. Reject duplicate hypothesis IDs.
14. Preserve exact hypothesis IDs and versions.
15. Validate search-coverage identity.
16. Validate search-coverage scope description.
17. Preserve searched candidate families.
18. Preserve excluded candidate families.
19. Preserve explicit search limitations.
20. Validate each candidate record structure.
21. Require a unique candidate ID.
22. Reject duplicate candidate IDs.
23. Validate candidate-kind vocabulary.
24. Require an explicit research goal.
25. Require an explicit operation.
26. Require non-empty structured conditions.
27. Validate measured-output entries.
28. Validate possible-outcome entries.
29. Validate structured resource requirements.
30. Validate required-permission entries.
31. Validate availability state.
32. Require reasons for unavailable candidates.
33. Reject contradictory available/unavailable declarations.
34. Validate permission state, require exact permission references and prevent intervention self-exemption.
35. Validate safety state without inferring safety.
36. Preserve reversibility, search basis, source references and notes.
37. Compute per-candidate declaration completeness.
38. Retain unavailable and unknown candidates in the output.
39. Compute aggregate candidate counts and bounded status.
40. Canonicalize the complete output and calculate its SHA-256 digest.

## 8. Forty invariants

1. Only the versioned AL-265 intake format is accepted.
2. The AL-265 packet digest is mandatory.
3. The AL-265 packet digest must match packet content.
4. The AL-266 map format is mandatory.
5. The AL-266 map digest is mandatory.
6. The AL-266 map digest must match map content.
7. The AL-266 map must reference the exact AL-265 packet digest.
8. Hypothesis IDs are preserved.
9. Hypothesis versions are preserved.
10. Candidate IDs are unique.
11. Candidate proposals are not silently deduplicated.
12. Candidate kinds use the declared vocabulary.
13. Candidate goals are explicit.
14. Candidate operations are explicit.
15. Candidate conditions are structured and non-empty.
16. Measured outputs are declared, not inferred.
17. Possible outcomes are declared, not invented.
18. Resource requirements are preserved.
19. Required permissions are preserved.
20. Permission state is distinct from safety state and explicit permission decisions require permission references.
21. Availability is never inferred from missing information.
22. UNAVAILABLE requires an explicit reason.
23. AVAILABLE cannot carry unavailability reasons.
24. UNKNOWN remains UNKNOWN.
25. A controlled intervention cannot self-authorize or self-exempt.
26. A reviewed-permitted state requires a permission basis.
27. Unknown safety is not treated as safe.
28. Unavailable candidates remain in the candidate set.
29. Search coverage is explicit and versioned in the output.
30. Excluded candidate families remain visible.
31. Search limitations remain visible.
32. Candidate completeness is not scientific validity.
33. Candidate completeness is not feasibility.
34. Candidate completeness is not discriminability.
35. Simulation is not represented as a physical experiment.
36. Candidate generation is not experiment selection.
37. No diagnostic utility score is invented.
38. No candidate is ranked or selected.
39. No protocol is locked and no external action is executed.
40. No evidence or knowledge is promoted.

## 9. Forty validation scenarios

1. Accept a valid AL-265 intake.
2. Reject invalid AL-265 format.
3. Reject malformed AL-265 digest.
4. Reject tampered AL-265 packet content.
5. Accept a valid AL-266 map.
6. Reject invalid AL-266 format.
7. Reject malformed AL-266 digest.
8. Reject tampered AL-266 map content.
9. Reject map provenance from another intake packet.
10. Reject missing typed-prediction collection.
11. Reject non-list candidate proposals and non-structured proposal entries.
12. Reject fewer than two hypotheses.
13. Reject duplicate hypothesis IDs.
14. Preserve exact hypothesis versions.
15. Reject missing search ID.
16. Reject missing search scope.
17. Preserve searched candidate families.
18. Preserve excluded candidate families.
19. Preserve search limitations.
20. Accept a fully declared simulation candidate.
21. Reject missing candidate ID.
22. Reject duplicate candidate ID.
23. Reject unknown candidate kind.
24. Reject missing goal.
25. Reject missing operation.
26. Reject empty conditions.
27. Reject malformed measured-output entries.
28. Reject malformed possible-outcome entries.
29. Reject malformed resource requirements.
30. Reject malformed required-permission entries.
31. Reject invalid availability state.
32. Reject unavailable candidate without a reason.
33. Reject available candidate with an unavailability reason.
34. Reject controlled intervention self-declaring no permission required.
35. Reject reviewed-permitted state without a permission basis or explicit permission states without permission references.
36. Preserve unavailable candidate and its reason.
37. Preserve unknown availability and mark the set incomplete.
38. Mark missing safety/permission review as incomplete.
39. Produce deterministic output digest for identical inputs.
40. Verify no discriminability assessment, ranking, selection, authorization or execution is claimed.

## 10. Validation status

- Harness: `AGI_php/tests/al267_experiment_candidate_space.php`.
- 29 assertions authored (20 direct checks + 9 rejection scenarios); NOT RUN.
- PHP lint: NOT RUN.
- EXP-143: NOT_STARTED.
- GitHub Actions/CI: NOT INVOKED.
- No physical, simulated or external experiment was executed.
