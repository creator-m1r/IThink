# AL-AR04-263 — AL-231 Competing Hypothesis Assessment Adapter

**Identifier:** AL-AR04-263  
**Adapter:** `IThink\AgiPhp\Analysis\AL231CompetingHypothesisAssessmentAdapter`  
**Delegated algorithm:** `IThink\AgiPhp\Analysis\CompetingHypothesisMatrixAnalyzer`  
**Delegated algorithm version:** `1.0.0`  
**Adapter version:** `1.0.0`  
**Base architecture:** AL-261 claim assessment + AL-262 versioned adapter registry  
**Maturity:** L1 — concrete adapter and preflight harness authored; harness NOT RUN; end-to-end AL-261 scientific assessment NOT VERIFIED.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-263 connects the existing AL-231 deterministic Analysis of Competing Hypotheses matrix to the AL-261 dimension `competing_explanations_and_falsifiers` through the AL-262 adapter registry.

It does not implement a second competing-hypothesis analyzer. It does not interpret articles, papers, measurements or other source content. It does not select a winning hypothesis, assign probabilities, establish causality or determine truth. AL-231 explicitly structures reviewer-coded relations and preserves missing cells, unknown values, disagreements and contradictions. AL-263 preserves those boundaries.

## 2. Existing algorithm contract

The delegated class is `CompetingHypothesisMatrixAnalyzer::analyze()`. Its input consists of:
- at least two versioned hypotheses with statement, scope, predictions and falsifiers;
- at least one evidence record with description, review status, observation state and optional provenance/source-independence metadata;
- reviewer-coded relations linking a hypothesis to an evidence record, including relation, diagnosticity, rationale and coder identity.

Supported relation values are `CONSISTENT`, `INCONSISTENT`, `NEUTRAL`, `NOT_APPLICABLE`, `UNKNOWN`. Diagnosticity is `HIGH`, `MEDIUM`, `LOW`, or `UNKNOWN`. Evidence review states include `VERIFIED`, `UNVERIFIED`, `REJECTED`, `DISPUTED`, and `UNKNOWN`. Observation states distinguish `OBSERVED`, `NOT_OBSERVED_WITH_CAPABILITY`, `NOT_OBSERVED_WITHOUT_CAPABILITY`, `NOT_COLLECTED`, and `UNKNOWN`.

AL-231 reports the matrix, hypothesis profiles, contradictions, missing/unknown cells, coder disagreements, declared source-independence groups and explicit limitations. It always leaves ranking and probabilities null and returns `NO_HYPOTHESIS_SELECTED`.

## 3. Version-pinned evidence bridge

AL-261's canonical evidence reference is `evidence_id@version`. AL-231 accepts an evidence identifier but does not itself model the version field. AL-263 closes this integration gap by using the exact canonical reference string as the AL-231 evidence `id`.

Input evidence items must supply:
- `evidence_ref`: exact `evidence_id@version`;
- `description`;
- `observation_state`;
- optional `observed_at`.

The adapter resolves every reference against AL-261's `evidence_bundle.evidence_items`. It obtains `evidence_status`, `provenance_ref`, and `source_independence_group` only from that canonical bundle. Caller-provided copies of those authoritative fields are not accepted. Duplicate, unknown, stale or absent version references are rejected before AL-231 runs.

Every relation supplies `evidence_ref` using the same exact version-pinned key. The adapter maps that key to AL-231's `evidence_id`. It never silently upgrades a reference to the latest version.

## 4. Focal claim identity

The `al231_input.focal_claim_hypothesis_id` must identify a hypothesis whose:
- ID exactly equals AL-261 `claim_id`;
- version exactly equals AL-261 `version`;
- statement exactly equals the claim statement;
- scope exactly equals the claim scope;
- predictions exactly equal the claim predictions;
- falsifiers exactly equal the claim falsifiers.

The adapter rejects a mismatched focal hypothesis. It does not rewrite, repair, infer or silently synchronize claim content. Alternative hypotheses remain separately versioned and retain their own assumptions, predictions and falsifiers.

## 5. Adapter output semantics

The adapter returns the AL-262 provider result contract:
- `status`;
- `findings`;
- `evidence_refs`;
- `assumptions`;
- `limitations`.

The output status is deliberately bounded:
- `INDETERMINATE` when the matrix has missing cells, unknown cells, coder disagreements or a hypothesis with incomplete predictions/falsifiers;
- `CONCERN` when the coded matrix is complete enough for structured review, but still requires human interpretation.

The adapter never returns `PASS`. A complete matrix is not evidence that the focal hypothesis is true. A contradiction is not an automatic falsification. `CONCERN` means the structured competing-explanation analysis was carried out; it does not mean the focal claim is supported. Because the other AL-261 dimensions may remain unbound or indeterminate, the aggregate AL-261 verdict remains bounded by its existing reducer.

The result includes exact evidence references used by the matrix, including records that are not verified. AL-261 remains responsible for checking that every reference exists and for applying its independent VERIFIED-evidence gate to PASS results from any provider.

## 6. Registration

The adapter is explicitly registered for one AL-261 dimension:

```php
$registry = new ScientificAssessmentAdapterRegistry([
    'competing_explanations_and_falsifiers'
        => new AL231CompetingHypothesisAssessmentAdapter(),
]);

$provider = new AlgorithmBackedScientificClaimAssessmentProvider($registry);
```

This does not register AL-231 for causal identification, statistical inference, measurement validity, cross-study synthesis or any other dimension. The adapter is not auto-registered and does not mutate the registry.

## 7. Data and trust boundaries

- Reviewer identity and rationale are mandatory for every relation.
- Multiple coders remain distinct; disagreement is not averaged.
- Evidence review status is read from the canonical AL-261 evidence bundle.
- Provenance references are transported, not cryptographically authenticated by this adapter.
- Source-independence groups are declared lineage metadata; missing groups must not be interpreted as proof of independence.
- Observation states are preserved; absence of observation is not automatically absence of the event.
- Diagnosticity labels are reviewer inputs, not probabilities.
- No relation is inferred from source prose by this adapter.
- No hidden scoring, ranking, posterior probability or winner selection is introduced.
- AL-231 result digest is preserved as a finding; persistence remains the responsibility of existing repositories and event history.

## 8. Forty procedures

1. **AL263.01 Adapter identity:** expose the exact delegated algorithm ID.
2. **AL263.02 Version pinning:** expose the adapter's explicit version.
3. **AL263.03 Dimension scope:** register only under competing explanations/falsifiers.
4. **AL263.04 Context declaration:** require AL-231 input and AL-261 evidence bundle.
5. **AL263.05 Claim envelope:** receive the exact AL-261 claim snapshot.
6. **AL263.06 Focal hypothesis declaration:** require a focal claim hypothesis ID.
7. **AL263.07 Focal ID match:** require exact claim ID equality.
8. **AL263.08 Focal version match:** require exact claim version equality.
9. **AL263.09 Focal statement match:** require exact statement equality.
10. **AL263.10 Focal scope match:** require exact scope equality.
11. **AL263.11 Prediction match:** require exact focal prediction equality.
12. **AL263.12 Falsifier match:** require exact focal falsifier equality.
13. **AL263.13 Alternative inventory:** retain each alternative hypothesis as a separate versioned record.
14. **AL263.14 Hypothesis completeness:** require scope, predictions and falsifiers in AL-231.
15. **AL263.15 Evidence version resolution:** resolve every `evidence_ref` against AL-261's bundle.
16. **AL263.16 Duplicate rejection:** reject duplicate canonical evidence references.
17. **AL263.17 Unknown version rejection:** reject stale, absent or unknown evidence versions.
18. **AL263.18 Authoritative status:** take review status only from AL-261.
19. **AL263.19 Provenance handoff:** take provenance reference only from AL-261.
20. **AL263.20 Independence handoff:** take source-independence group only from AL-261.
21. **AL263.21 Observation state:** require explicit observation state.
22. **AL263.22 Evidence description:** require non-empty evidence description for matrix presentation.
23. **AL263.23 Relation identity:** require unique relation IDs through AL-231 validation.
24. **AL263.24 Relation evidence pin:** map relation evidence_ref to the exact version-pinned AL-231 evidence ID.
25. **AL263.25 Coder identity:** require a non-empty reviewer/coder identity.
26. **AL263.26 Rationale retention:** require and preserve each coded rationale.
27. **AL263.27 Relation validation:** delegate relation enum validation to AL-231.
28. **AL263.28 Diagnosticity validation:** delegate diagnosticity validation to AL-231.
29. **AL263.29 Matrix invocation:** invoke the existing AL-231 analyzer without reimplementing its matrix logic.
30. **AL263.30 Missing-cell preservation:** preserve absent hypothesis/evidence coding as unresolved.
31. **AL263.31 Unknown-cell preservation:** preserve UNKNOWN and NOT_APPLICABLE distinctions.
32. **AL263.32 Disagreement preservation:** preserve all coder assignments and disagreements.
33. **AL263.33 Contradiction preservation:** preserve contradiction records with their review status.
34. **AL263.34 Source grouping:** preserve declared source-independence groups.
35. **AL263.35 Exact reference output:** return the original canonical evidence references.
36. **AL263.36 Bounded status:** return only INDETERMINATE or CONCERN; never PASS.
37. **AL263.37 Limitation propagation:** retain AL-231 limitations and adapter-specific limitations.
38. **AL263.38 No winner:** preserve NO_HYPOTHESIS_SELECTED.
39. **AL263.39 No experiment execution:** do not launch experiments or observations.
40. **AL263.40 No knowledge promotion:** do not alter AL-050 or any persistent knowledge state.

## 9. Forty invariants

- **INV263-01** AL-231 remains the sole owner of its matrix algorithm.
- **INV263-02** AL-263 does not duplicate matrix construction.
- **INV263-03** Adapter identity is stable and explicit.
- **INV263-04** Adapter version is explicit.
- **INV263-05** The adapter is bound to one declared AL-261 dimension.
- **INV263-06** Required context is declared.
- **INV263-07** The focal claim is present as a hypothesis.
- **INV263-08** Focal hypothesis ID equals claim ID.
- **INV263-09** Focal hypothesis version equals claim version.
- **INV263-10** Focal statement is not rewritten.
- **INV263-11** Focal scope is not rewritten.
- **INV263-12** Focal predictions are not rewritten.
- **INV263-13** Focal falsifiers are not rewritten.
- **INV263-14** Alternative hypotheses remain distinct.
- **INV263-15** Every evidence reference includes a version.
- **INV263-16** Evidence references resolve against the AL-261 bundle.
- **INV263-17** Unknown versions are never replaced with latest versions.
- **INV263-18** Evidence review status comes from the canonical bundle.
- **INV263-19** Provenance reference comes from the canonical bundle.
- **INV263-20** Source-independence group comes from the canonical bundle.
- **INV263-21** Caller-supplied duplicate authority fields are not trusted.
- **INV263-22** Every relation points to a supplied versioned evidence item.
- **INV263-23** Every relation retains coder identity.
- **INV263-24** Every relation retains rationale.
- **INV263-25** Coder disagreements are never averaged away.
- **INV263-26** Missing coding is not converted to NEUTRAL.
- **INV263-27** UNKNOWN is not converted to NEUTRAL.
- **INV263-28** NOT_APPLICABLE is not converted to NEUTRAL.
- **INV263-29** Unobserved-without-capability is not evidence of absence.
- **INV263-30** Source count is not a substitute for source independence.
- **INV263-31** Diagnosticity is not a probability.
- **INV263-32** Contradiction is not automatic falsification.
- **INV263-33** Complete matrix is not confirmation.
- **INV263-34** Adapter never returns PASS.
- **INV263-35** Adapter never ranks hypotheses.
- **INV263-36** Adapter never generates probabilities.
- **INV263-37** Adapter never selects a winner.
- **INV263-38** Adapter never infers source semantics.
- **INV263-39** Adapter never executes experiments or grants authorization.
- **INV263-40** Adapter never promotes knowledge.

## 10. Forty validation scenarios

1. **T263-01** Adapter reports exact AL-231 algorithm ID.
2. **T263-02** Adapter reports pinned version.
3. **T263-03** Adapter declares the two required context keys.
4. **T263-04** Missing AL-231 input is rejected.
5. **T263-05** Missing AL-261 evidence bundle is rejected.
6. **T263-06** Missing focal claim hypothesis ID is rejected.
7. **T263-07** Focal claim ID mismatch is rejected.
8. **T263-08** Focal claim version mismatch is rejected.
9. **T263-09** Focal statement mismatch is rejected.
10. **T263-10** Focal scope mismatch is rejected.
11. **T263-11** Focal predictions mismatch is rejected.
12. **T263-12** Focal falsifiers mismatch is rejected.
13. **T263-13** Fewer than two hypotheses is rejected by AL-231.
14. **T263-14** Duplicate hypothesis IDs are rejected by AL-231.
15. **T263-15** Evidence item without versioned reference is rejected.
16. **T263-16** Unknown evidence ID/version is rejected.
17. **T263-17** Duplicate evidence reference is rejected.
18. **T263-18** Evidence record absent from canonical bundle is rejected.
19. **T263-19** Canonical VERIFIED status is passed to AL-231.
20. **T263-20** Canonical UNVERIFIED status is passed without upgrade.
21. **T263-21** Canonical DISPUTED status is preserved.
22. **T263-22** Canonical REJECTED status is preserved.
23. **T263-23** Source provenance reference comes from canonical bundle.
24. **T263-24** Source-independence group comes from canonical bundle.
25. **T263-25** Relation without coder identity is rejected.
26. **T263-26** Relation without rationale is rejected.
27. **T263-27** Relation with unknown evidence_ref is rejected.
28. **T263-28** Unsupported relation enum is rejected by AL-231.
29. **T263-29** Unsupported diagnosticity is rejected by AL-231.
30. **T263-30** Complete coded matrix returns CONCERN, never PASS.
31. **T263-31** Missing matrix cell returns INDETERMINATE.
32. **T263-32** Unknown matrix cell returns INDETERMINATE.
33. **T263-33** Multiple coder assignments with conflicting values return INDETERMINATE.
34. **T263-34** Contradiction remains a review item, not automatic falsification.
35. **T263-35** Incomplete predictions/falsifiers return INDETERMINATE.
36. **T263-36** Output evidence references retain exact versions.
37. **T263-37** AL-262 provider adds exact registered algorithm identity.
38. **T263-38** AL-262 provider preserves adapter limitations and assumptions.
39. **T263-39** Output contains no ranking, probability or winner.
40. **T263-40** No experiment execution or knowledge promotion occurs.

## 11. Implementation status

Implemented:
- concrete AL-231 adapter;
- exact focal claim/hypothesis equality checks;
- version-pinned evidence bridge using AL-261's canonical bundle;
- authoritative review status, provenance and independence metadata handoff;
- relation version-reference validation;
- bounded output status (CONCERN / INDETERMINATE only);
- AL-262 registry/provider integration fixture;
- 19 authored preflight assertions.

Not implemented:
- automatic extraction of hypotheses or relations from source documents;
- semantic NLP or AI reviewer for evidence coding;
- multi-reviewer adjudication workflow;
- adapter persistence or signed adapter manifest;
- integration with AL-037 cross-study synthesis, AL-053 measurement/statistics, AL-054 contradiction resolution or AL-239 replication synthesis;
- end-to-end AL-261 report generation with real independent attestation providers.

The next capability should be source-grounded reviewer support that proposes candidate relations but never writes them as verified without an explicit review process. It should remain separate from this deterministic adapter.

**Validation status:** 19 assertions authored, NOT RUN. PHP lint NOT RUN. EXP-139 NOT_STARTED. CI NOT RUN. No SQL migration, experiment execution, authorization or knowledge promotion.
