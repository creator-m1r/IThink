# AL-AR04-272 — Evidence-Linked Latent Common-Cause Candidate Registry Compiler

**Identifier:** AL-AR04-272  
**Pipeline position:** AL-122-07 implementation boundary, downstream of AL-271 and upstream of AL-122-08.  
**Implementation:** `AGI_php/src/Analysis/AL122LatentCommonCauseCandidateRegistryCompiler.php`.  
**Harness:** `AGI_php/tests/al272_latent_common_cause_candidate_registry_compiler.php`.  
**Maturity:** code and specification authored; harness NOT RUN; EXP-148 NOT_STARTED.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 0. Architectural purpose

AL-122 already specifies latent common-cause candidate generation (AL-122-07) and model comparison (AL-122-08), but its architecture document explicitly remains L1: production runtime implementation, real-data empirical confirmation and general formal identifiability are not claimed. The codebase inspection found no existing AL-122-07 candidate-registry implementation under the expected analysis class names.

AL-272 implements a deliberately narrow first executable boundary of AL-122-07: compile **externally supplied, domain-grounded mechanism proposals** into a provenance-linked, typed, falsifiable and unranked candidate registry, anchored to an AL-271 intake case.

AL-272 does not discover a hidden common cause from the AL-270 interval gaps or from AL-271 co-occurrence groups. It does not infer a candidate from covariance, correlation, residual autocorrelation, conditional independence, embeddings, language-model plausibility or unexplained residuals. Every candidate must arrive as an explicit proposal with a domain origin, evidence references, a hypothesized path to every target dimension, a temporal-position declaration and at least one falsifiable implication.

This design is intentionally conservative: the compiler makes a candidate record reproducible and reviewable; it does not make the candidate scientifically true.

## 1. Relationship to existing competencies

| Competency | Canonical responsibility | AL-272 relationship |
|---|---|---|
| AL-270 | Typed prediction-envelope coverage audit | Supplies finite coverage-gap context only |
| AL-271 | Provenance-verified, exact-context intake and alternative-explanation gate | Required parent; only READY cases accepted |
| AL-122-02/03/04 | Measurement provenance, measurement artifact and selection-mechanism analysis | Their results remain mandatory specialist context |
| AL-122-05/06 | Competing graph generation, conditional-independence checks and equivalence | Not implemented here |
| AL-122-07 | Latent common-cause candidate generation | Narrow registry compiler implemented here |
| AL-122-08 | Comparison of latent and non-latent model families | Explicitly NOT PERFORMED |
| AL-130 | Structured discrepancy diagnosis | Parallel specialist review |
| AL-131 | Hypothesis provenance, lifecycle and governance | Required governed review; legacy placeholder/key-intersection heuristics are not called |
| AL-164 | Observability-aware dynamic latent-state reconstruction | Only after a candidate and explicit observation/transition model contract exist |
| AL-210 | Multi-method construct validity and measurement invariance | Used only when a construct/indicator interpretation is claimed |
| AL-041 | Full scientific interpretation and adequacy | Independent scientific review remains necessary |

AL-272 does not replace the full AL-122-07 procedure. It implements the typed registry and evidence-lineage portion only. Other AL-122-07 responsibilities—observed-dependency reproduction, measurement and selection analysis, candidate-domain research, competing graph structures and full differential diagnosis—remain prerequisites or separate work.

## 2. Scientific and epistemic foundations

AL-122's source review is reused rather than duplicated. Its relevant sources include:

- Kaltenpoth & Vreeken (2023), *Causal Discovery with Hidden Confounders using the Algorithmic Markov Condition*, PMLR 216, 1016–1026. The reported identifiability result is tied to a specified sparse linear-Gaussian setting; an MDL score is not a universal probability of truth.
  https://proceedings.mlr.press/v216/kaltenpoth23a.html
- Agrawal, Squires, Prasad & Uhler (2023), *The DeCAMFounder: nonlinear causal discovery in the presence of hidden variables*, JRSS B 85(5), 1639–1658. The method is nonlinear, but its assumptions and model class remain relevant to interpretation.
  https://doi.org/10.1093/jrsssb/qkad071
- Spirtes & Zhang (2016), *Causal discovery and inference: concepts and recent methodological advances*. Observationally equivalent structures and partial orientations must be preserved where the data do not identify a unique graph.
  https://pmc.ncbi.nlm.nih.gov/articles/PMC4841209/

These works motivate explicit assumptions, competing explanations and identifiability boundaries. They do not validate AL-272 or any candidate proposal. AL-272 performs no causal discovery score, MDL, likelihood, Bayesian posterior, independence test or statistical fit.

## 3. Input contracts

### 3.1 AL-271 intake

Required exact format: `ithink.al123-latent-factor-research-intake/1`, algorithm identity `AL-AR04-271`, valid 64-character lowercase hexadecimal `intake_sha256`, and list-valued `intake_cases`.

The compiler recomputes the canonical digest after removing `intake_sha256`. Only a case with status `READY_FOR_AL122_REVIEW_ONLY` is accepted. A blocked or unknown case cannot be promoted by AL-272.

### 3.2 Candidate proposal

Each proposal requires:
- unique `proposal_id`;
- exact `intake_case_id`;
- `candidate_type`: PHYSICAL, BIOLOGICAL, SOCIAL, ORGANIZATIONAL, TEMPORAL, MEASUREMENT, COMPUTATIONAL or UNKNOWN;
- non-empty `mechanism_statement`;
- `origin_kind`: DOMAIN_MECHANISM_RECORD, INDEPENDENT_SOURCE or EXPERT_REVIEW;
- non-empty `origin_ref`;
- at least two exact `target_dimensions`, each identified by variable ID, outcome ID and unit from the AL-271 intake case;
- exactly one hypothesized influence-path record per target dimension;
- `temporal_position`: BEFORE_ALL_TARGETS, CONCURRENT_WITH_TARGETS, AFTER_TARGETS or UNKNOWN;
- at least one falsifiable implication, including an explicit observation that would count against the candidate;
- one or more resolvable `domain_evidence_refs`.

Proposals are supplied by a domain mechanism record, independent source or explicit expert review. AL-272 does not invent the proposal's mechanism statement from the intake text.

### 3.3 Domain evidence registry

Each evidence record requires:
- unique `evidence_ref`;
- `source_id`;
- `independence_group`;
- `provenance_status`: VERIFIED_PROVENANCE or UNVERIFIED_PROVENANCE.

Every proposal evidence reference must resolve. Every hypothesized influence path's `domain_mechanism_ref` must resolve to one of the proposal's declared evidence references. Provenance status concerns source lineage only; it does not certify the truth of the source content.

Independent-source count is based on distinct source IDs and declared independence groups. These are provenance declarations, not a statistical independence test. Two records from one common upstream dataset do not become independent merely because they have different filenames.

## 4. Deterministic compilation

1. Verify the AL-271 report digest and input format.
2. Index AL-271 cases by unique intake-case ID.
3. Validate evidence records and reject duplicate evidence references.
4. Validate unique proposal IDs and exact ready-case membership.
5. Validate candidate type, origin and mechanism statement.
6. Match every target dimension exactly to the AL-271 observed dimensions.
7. Require a hypothesized influence path for every target dimension.
8. Require each path to cite declared domain evidence.
9. Validate temporal position.
10. Require one or more falsifiable implications.
11. Resolve all evidence references.
12. Count verified source IDs and independence groups without inferring truth.
13. Assign a descriptive candidate status.
14. Derive a deterministic candidate ID from stable canonical proposal fields.
15. Sort candidates and evidence references deterministically.
16. Emit a versioned registry and canonical SHA-256 digest.

No fuzzy matching, unit conversion, alias resolution, automatic ontology lookup, graph orientation, residual fitting, candidate ranking or model comparison occurs.

## 5. Candidate statuses

- `PROVENANCE_COMPLETE_CANDIDATE_UNRANKED`: at least two declared distinct verified sources and independence groups, and declared temporal position BEFORE_ALL_TARGETS. This means provenance and temporal declarations meet the compiler's threshold; it is not scientific confirmation.
- `PROVISIONAL_CANDIDATE_REQUIRES_REVIEW`: one verified source, no verified source provenance, a single declared independence group, concurrent temporal position or unknown temporal position.
- `RETAINED_AS_ALTERNATIVE_NOT_COMMON_CAUSE`: declared candidate occurs AFTER_TARGETS, so it cannot serve as a temporally prior common cause for those target observations. It remains in the registry as a possible alternative mechanism, not silently deleted.

The compiler never ranks candidates. No numerical score, probability, confidence, posterior or likelihood is generated.

## 6. Output contract

The output preserves:
- parent AL-271 intake digest;
- candidate IDs and proposal IDs;
- exact intake-case identity;
- candidate type and original mechanism statement;
- origin kind and origin reference;
- exact target dimensions;
- hypothesized influence paths and their evidence refs;
- temporal position and temporal status;
- falsifiable implications;
- resolved evidence records and provenance status;
- verified source and independence-group counts;
- descriptive candidate status;
- explicit `ranking = NOT_PERFORMED`;
- explicit `model_comparison = NOT_PERFORMED`;
- AL-122-07/08 and specialist routing;
- deterministic registry digest.

No original input is mutated.

## 7. Mandatory downstream work

AL-272 output is an input to governed AL-122-07 review, not a completed causal diagnosis. Reviewers must still:
- verify the claimed domain mechanism and source independence;
- check that the proposal is not merely a post-hoc story fitted to the observed gap;
- reconstruct measurement and selection mechanisms;
- preserve a no-latent baseline and competing direct, mediated, measurement, selection, reverse-causal and mixed alternatives;
- check temporal and logical constraints;
- define model assumptions and observable implications;
- preserve observationally equivalent structures;
- hand candidates to AL-122-08 only after model classes, comparison criteria and holdout discipline are predeclared;
- route hypothesis lifecycle and contradiction handling through AL-131 governance;
- avoid promoting a mathematical latent coordinate to a physical entity without independent construct/measurement validation.

## 8. Forty implementation procedures

1. Validate AL-271 parent format.
2. Validate AL-271 algorithm identity.
3. Validate parent digest syntax.
4. Recompute parent intake digest.
5. Validate intake-case collection shape.
6. Index intake cases by stable ID.
7. Validate proposal and evidence collections are lists.
8. Validate each domain evidence record.
9. Reject duplicate evidence references.
10. Validate unique proposal IDs.
11. Resolve exact intake-case membership.
12. Require READY_FOR_AL122_REVIEW_ONLY.
13. Validate candidate type.
14. Validate candidate origin kind.
15. Require a non-empty mechanism statement and origin reference.
16. Validate at least two target dimensions.
17. Match target dimensions to the intake case exactly.
18. Reject duplicate target dimensions.
19. Validate influence-path collection shape and count.
20. Validate each influence path's target variable.
21. Reject duplicate or missing influence paths.
22. Require each influence path to cite declared domain evidence.
23. Validate temporal-position vocabulary.
24. Validate falsifiable implication collection.
25. Require an observation that would count against each candidate.
26. Reject duplicate implication IDs.
27. Resolve every proposal evidence reference.
28. Count verified source IDs without treating them as proof.
29. Count declared independence groups without statistical inference.
30. Assign temporal compatibility status.
31. Assign provisional/unranked candidate status.
32. Retain temporally late proposals as non-common-cause alternatives.
33. Derive deterministic candidate IDs.
34. Sort candidate evidence references.
35. Sort influence paths and implications.
36. Sort candidate registry by candidate ID.
37. Emit explicit non-ranking and non-comparison boundaries.
38. Emit AL-122-07/08 and specialist routes.
39. Canonicalize output and compute registry digest.
40. Preserve empty registry when no valid proposals are supplied.

## 9. Forty invariants

1. AL-271 format is exact.
2. AL-271 algorithm identity is exact.
3. Parent intake digest is recomputed.
4. Intake cases are a list.
5. Proposals are a list.
6. Domain evidence records are a list.
7. Evidence references are unique.
8. Proposal IDs are unique.
9. Every proposal references an existing intake case.
10. Only ready intake cases are accepted.
11. Candidate type is from the declared vocabulary.
12. Candidate origin kind is from the declared vocabulary.
13. Mechanism statement is non-empty.
14. Origin reference is non-empty.
15. Every candidate targets at least two observed dimensions.
16. Target dimensions match the intake case exactly.
17. Target units are preserved, not converted.
18. Duplicate target dimensions are rejected.
19. Every target has exactly one influence path.
20. Every influence path has a non-empty statement.
21. Every influence path has a declared domain evidence reference.
22. Every path evidence reference resolves.
23. Temporal position is explicit and typed.
24. AFTER_TARGETS cannot be called a temporally prior common cause.
25. UNKNOWN temporal order remains unresolved.
26. At least one falsifiable implication is required.
27. Every implication states an observation against the candidate.
28. Unresolved evidence refs are rejected.
29. Provenance verification is not truth verification.
30. Independence groups are provenance declarations, not statistical independence tests.
31. One source does not become multi-source support.
32. Candidate ranking is never performed.
33. AL-122-08 model comparison is never performed.
34. No causal edge is created.
35. No latent entity is instantiated.
36. No experiment is selected or authorized.
37. World Model is not mutated.
38. Knowledge is not promoted.
39. Empty proposal input yields an empty candidate registry.
40. Identical canonical inputs yield an identical registry digest.

## 10. Forty validation scenarios

1. Accept a valid AL-271 parent.
2. Reject invalid parent format.
3. Reject invalid parent algorithm identity.
4. Reject tampered parent digest.
5. Reject malformed intake-case collection.
6. Accept a ready intake case.
7. Reject a blocked intake case.
8. Reject an unknown intake-case ID.
9. Accept empty proposal list.
10. Reject associative proposal collection.
11. Reject duplicate proposal IDs.
12. Reject unknown candidate type.
13. Reject unknown origin kind.
14. Reject empty mechanism statement.
15. Reject missing origin reference.
16. Accept two exact target dimensions.
17. Reject fewer than two target dimensions.
18. Reject a target not present in intake case.
19. Reject duplicate target dimensions.
20. Accept complete influence paths.
21. Reject missing influence path.
22. Reject path targeting unknown variable.
23. Reject duplicate influence path.
24. Reject unresolved path evidence reference.
25. Reject invalid temporal position.
26. Preserve UNKNOWN temporal order.
27. Mark AFTER_TARGETS as non-common-cause alternative.
28. Reject missing falsifiable implication.
29. Reject malformed falsifiable implication.
30. Reject duplicate implication IDs.
31. Reject missing domain evidence refs.
32. Reject unresolved domain evidence ref.
33. Reject duplicate domain evidence ref.
34. Reject malformed evidence record.
35. Mark one verified source as provisional.
36. Mark two verified independent groups as unranked domain-supported candidate.
37. Preserve unverified provenance without upgrading status.
38. Verify evidence reference order is canonical.
39. Verify deterministic candidate and registry digests.
40. Verify no ranking, model comparison, causal-edge creation, experiment authorization, World Model mutation or knowledge promotion.

## 11. Validation status

- Harness: `AGI_php/tests/al272_latent_common_cause_candidate_registry_compiler.php`.
- 50 assertions authored (30 direct checks + 20 rejection scenarios); NOT RUN.
- PHP lint: NOT RUN.
- EXP-148: NOT_STARTED.
- GitHub Actions/CI: NOT INVOKED.
- No physical, simulated or external experiment was executed.
- AL-122-08 model comparison was not implemented or executed.
- No latent factor has been established by this compiler.
