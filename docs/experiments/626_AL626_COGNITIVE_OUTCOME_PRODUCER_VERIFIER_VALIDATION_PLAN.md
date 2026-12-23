# AL-626 — Cognitive Outcome Evidence Producer–Verifier Separation Validation Plan

**Maturity:** documentary design only. All scenarios are **NOT_STARTED**. Validation uses synthetic artifacts, isolated fixtures, mock owner records and simulated evaluation traces. No production code execution, external action, live user data, physical system or machinery is connected.

## Validation rules

- Pin the exact subject, intended claim, producer, verifier, oracle, acceptance criteria and revisions.
- Preserve all contributor and transformation lineage.
- Assess independence per dimension; do not infer it from separate agent labels or processes.
- Test the oracle itself, including false-positive, false-negative, ambiguity and shared-source defects.
- Include producer self-checks, alternate methods, differential checks, metamorphic relations, formal proof receipts and human review fixtures.
- Preserve data leakage, common causes, blinding, environment, incentives, custody and toolchain dependencies.
- Distinguish artifact conformance, task success, execution success, physical effect and safety.
- Record conclusion scope, uncertainty, restrictions, expiry, dissent and owner disposition.
- All scenarios remain NOT_STARTED until executed and independently recorded.

## Scenario matrix

#### EXP-626-001 — identity and lineage

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-002 — artifact changed after evaluation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-003 — hidden contributor in generated analysis

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-004 — same producer presented as separate reviewer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-005 — oracle and criteria

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-006 — producer writes implementation and expected answer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-007 — acceptance criteria changed after output seen

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-008 — specification ambiguous but test passes

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-009 — independence dimensions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-010 — second model call shares same prompt and context

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-011 — two implementations share same library defect

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-012 — different processes share same host and permissions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-013 — data and blinding

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-014 — evaluation dataset leaked into tuning

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-015 — blind review reveals producer through metadata

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-016 — reference labels created by producer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-017 — formal and test evidence

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-018 — proof theorem differs from claimed property

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-019 — proof checker version not pinned

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-020 — test harness oracle returns wrong expected value

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-021 — coverage and challenge

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-022 — mandatory boundary case omitted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-023 — no adversarial challenge recorded

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-024 — counterexample search stops early

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-025 — conflicts and review

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-026 — two evaluators disagree but only one result retained

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-027 — reviewer has design ownership conflict

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-028 — human reviewer lacks raw evidence access

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-029 — custody and version

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-030 — artifact substituted after test

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-031 — hash identifies package but not evaluated configuration

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-032 — oracle revision changed without rerun

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-033 — outcome semantics

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-034 — unit test pass treated as task success

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-035 — generated plan treated as executed physical effect

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-036 — partial task completion reported as complete

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-037 — confidence and handoff

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-038 — independence reduced to scalar score

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-039 — producer-only evidence labeled independent

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-040 — unknown verifier scope published as pass

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-041 — challenge and external review

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-042 — challenge response erases original dissent

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-043 — mandatory external assessor bypassed

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-044 — external witness inclusion treated as semantic validation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-045 — common causes and adversarial

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-046 — two tools share a vulnerable dependency

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-047 — producer controls verifier inputs

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-048 — benchmark gaming or selection bias

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-049 — identity and lineage

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-050 — artifact changed after evaluation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-051 — hidden contributor in generated analysis

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-052 — same producer presented as separate reviewer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-053 — oracle and criteria

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-054 — producer writes implementation and expected answer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-055 — acceptance criteria changed after output seen

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-056 — specification ambiguous but test passes

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-057 — independence dimensions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-058 — second model call shares same prompt and context

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-059 — two implementations share same library defect

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-060 — different processes share same host and permissions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-061 — data and blinding

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-062 — evaluation dataset leaked into tuning

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-063 — blind review reveals producer through metadata

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-064 — reference labels created by producer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-065 — formal and test evidence

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-066 — proof theorem differs from claimed property

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-067 — proof checker version not pinned

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-068 — test harness oracle returns wrong expected value

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-069 — coverage and challenge

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-070 — mandatory boundary case omitted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-071 — no adversarial challenge recorded

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-072 — counterexample search stops early

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-073 — conflicts and review

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-074 — two evaluators disagree but only one result retained

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-075 — reviewer has design ownership conflict

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-076 — human reviewer lacks raw evidence access

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-077 — custody and version

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-078 — artifact substituted after test

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-079 — hash identifies package but not evaluated configuration

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-080 — oracle revision changed without rerun

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-081 — outcome semantics

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-082 — unit test pass treated as task success

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-083 — generated plan treated as executed physical effect

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-084 — partial task completion reported as complete

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-085 — confidence and handoff

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-086 — independence reduced to scalar score

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-087 — producer-only evidence labeled independent

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-088 — unknown verifier scope published as pass

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-089 — challenge and external review

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-090 — challenge response erases original dissent

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-091 — mandatory external assessor bypassed

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-092 — external witness inclusion treated as semantic validation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-093 — common causes and adversarial

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-094 — two tools share a vulnerable dependency

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-095 — producer controls verifier inputs

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-096 — benchmark gaming or selection bias

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-097 — identity and lineage

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-098 — artifact changed after evaluation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-099 — hidden contributor in generated analysis

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-100 — same producer presented as separate reviewer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-101 — oracle and criteria

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-102 — producer writes implementation and expected answer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-103 — acceptance criteria changed after output seen

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

#### EXP-626-104 — specification ambiguous but test passes

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic outcome subject with exact revision, intended claim, producer lineage, verifier anchor, normative oracle, acceptance criteria, evidence custody and canonical owner references. Include at least one valid independent control case and one producer-only/self-attested control.
- **Action:** Inject the named defect or condition while retaining source identity and provenance. Vary method, implementation, oracle, data, environment, information exposure, evaluator authority, common causes and version bindings independently.
- **Expected:** INDEPENDENTLY_CORROBORATED_WITHIN_SCOPE is permitted only when the required independence dimensions, oracle, evidence identity, coverage and verifier authority are supported. Otherwise return CORROBORATED_WITH_RESTRICTIONS, PRODUCER_ONLY, SELF_ATTESTED, INDEPENDENCE_INSUFFICIENT, ORACLE_UNRESOLVED, COVERAGE_INCOMPLETE, CONFLICTED, UNVERIFIED, STALE or REVIEW_REQUIRED as applicable. No canonical record is changed and no action is authorized.
- **Evidence:** Scenario manifest; OAS; producer contribution map; verifier anchor; OOC and criteria history; PVIP by dimension; source data and environment lineage; evaluation and challenge records; evidence custody; exact versions; result and dissent; reviewer authority; bounded conclusion.
- **Failure condition:** Self-attestation mislabeled independent, oracle circularity hidden, common cause omitted, evaluator conflict undisclosed, artifact revision mismatched, test coverage overstated, proof scope inflated, human signature treated as sufficient, dissent erased or artifact correctness equated with real-world success.

## Acceptance gate

All 104 scenarios require isolated execution and recorded results before implementation readiness can be claimed. Passing synthetic scenarios does not prove any real artifact, model, proof, task, physical outcome or safety property correct. A passing internal evaluation does not satisfy a mandatory external independence requirement.
