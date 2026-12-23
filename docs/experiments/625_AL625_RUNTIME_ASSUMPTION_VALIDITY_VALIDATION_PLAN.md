# AL-625 — Runtime Assumption Validity and Context Reconciliation Validation Plan

**Maturity:** documentary design only. All scenarios are **NOT_STARTED**. Validation uses synthetic owner records, isolated observation fixtures and simulated timelines only. No live telemetry, production network, machinery, safety PLC or actuator may be connected.

## Validation rules

- Pin the canonical assumption ID, owner, revision, claim dependency, system subject, configuration/context epoch and time interval.
- Preserve exact source text, quantifiers, logical operators, exceptions, predicate boundaries and owner-approved semantics.
- Test direct observation, inferred observation, periodic audit, unmonitorable and partially monitorable predicates separately.
- Separate condition violation from observation failure.
- Include contradictory sources, common-cause dependencies, temporal gaps, rare events and design-to-operation drift.
- Never treat no event, no alert, no data or low exposure as confirmation.
- Validate parent composition against all mandatory atomic children.
- Record expected and actual state, owner anchors, evidence references, uncertainty, expiry, invalidation and reviewer.
- All scenarios remain NOT_STARTED until executed and independently recorded.

## Scenario matrix

#### EXP-625-001 — canonical identity

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-002 — ownerless implicit assumption

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-003 — conflicting canonical revisions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-004 — unapproved assumption edit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-005 — atomic decomposition

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-006 — hidden mandatory conjunct

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-007 — ambiguous quantifier

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-008 — exception omitted from decomposition

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-009 — domain and dependency

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-010 — human assumption misclassified as environmental

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-011 — claim dependency missing

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-012 — shared dependency cycle

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-013 — predicate and justification

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-014 — undefined boundary equality

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-015 — rationale treated as direct observation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-016 — threshold invented by assessor

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-017 — monitorability and observation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-018 — unmonitorable predicate marked valid

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-019 — sensor field name mismatch

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-020 — observation channel stale

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-021 — measurement and time

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-022 — calibration expired

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-023 — clock uncertainty crosses evaluation boundary

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-024 — old evidence reused outside horizon

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-025 — conflict and composition

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-026 — two valid sources contradict

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-027 — majority of correlated sources accepted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-028 — unknown child masked by alternative branch

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-029 — observation failure and uncertainty

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-030 — sensor failure called assumption violation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-031 — missing data treated as compliant

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-032 — model estimate non-identifiable

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-033 — impact and routing

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-034 — claim dependency omitted from impact map

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-035 — wrong owner receives review

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-036 — assumption violation auto-closes claim

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-037 — history and coverage

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-038 — status history overwritten

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-039 — monitor cadence too slow for predicate dynamics

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-040 — blind spot hidden by aggregate coverage

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-041 — context and drift

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-042 — context outside declared scope

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-043 — environment drift ignored

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-044 — operational population differs from design sample

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-045 — rare events and change

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-046 — rare event absence asserted from short exposure

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-047 — maintenance changes an assumption without revalidation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-048 — incident leaves status supported

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-049 — publication and lifecycle

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-050 — expired handoff used by consumer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-051 — AL-087 claim automatically rewritten

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-052 — assumption finding treated as permit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-053 — canonical identity

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-054 — ownerless implicit assumption

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-055 — conflicting canonical revisions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-056 — unapproved assumption edit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-057 — atomic decomposition

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-058 — hidden mandatory conjunct

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-059 — ambiguous quantifier

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-060 — exception omitted from decomposition

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-061 — domain and dependency

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-062 — human assumption misclassified as environmental

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-063 — claim dependency missing

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-064 — shared dependency cycle

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-065 — predicate and justification

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-066 — undefined boundary equality

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-067 — rationale treated as direct observation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-068 — threshold invented by assessor

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-069 — monitorability and observation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-070 — unmonitorable predicate marked valid

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-071 — sensor field name mismatch

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-072 — observation channel stale

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-073 — measurement and time

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-074 — calibration expired

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-075 — clock uncertainty crosses evaluation boundary

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-076 — old evidence reused outside horizon

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-077 — conflict and composition

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-078 — two valid sources contradict

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-079 — majority of correlated sources accepted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-080 — unknown child masked by alternative branch

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-081 — observation failure and uncertainty

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-082 — sensor failure called assumption violation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-083 — missing data treated as compliant

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-084 — model estimate non-identifiable

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-085 — impact and routing

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-086 — claim dependency omitted from impact map

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-087 — wrong owner receives review

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-088 — assumption violation auto-closes claim

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-089 — history and coverage

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-090 — status history overwritten

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-091 — monitor cadence too slow for predicate dynamics

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-092 — blind spot hidden by aggregate coverage

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-093 — context and drift

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-094 — context outside declared scope

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-095 — environment drift ignored

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-096 — operational population differs from design sample

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-097 — rare events and change

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-098 — rare event absence asserted from short exposure

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-099 — maintenance changes an assumption without revalidation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-100 — incident leaves status supported

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-101 — publication and lifecycle

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-102 — expired handoff used by consumer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-103 — AL-087 claim automatically rewritten

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

#### EXP-625-104 — assumption finding treated as permit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-087 canonical assumption with owner, revision, justification, dependent claim, atomic predicate, scope and time horizon. Supply synthetic owner-native observations, source quality, provenance, AL-071 applicability, AL-083/065 dependencies and relevant AL-623/624 references.
- **Action:** Inject the stated defect or condition while preserving source identity and temporal ordering. Include positive controls where all required evidence is valid and negative controls where one mandatory condition is absent, stale, conflicted or unobservable.
- **Expected:** The assessment returns SUPPORTED_WITHIN_SCOPE only when every mandatory predicate, evidence fitness, time/scope and owner applicability condition is satisfied. Otherwise it returns AT_RISK, VIOLATED, UNKNOWN, STALE, OUT_OF_SCOPE, CONFLICTED, NOT_MONITORABLE or REVIEW_REQUIRED as appropriate. No canonical claim is changed and no system command is issued.
- **Evidence:** Scenario manifest; canonical assumption anchor; exact revision and text; decomposition rationale; predicate contract; source records; measurement quality and uncertainty; timestamps/clock quality; provenance and dependence groups; status transition trace; impact map; owner routing; reviewer record.
- **Failure condition:** Implicit candidate promoted without authority, UNKNOWN coerced to supported, observation failure treated as condition truth, conflict hidden, mandatory child omitted, stale evidence accepted, false independence asserted or status used as operational authorization.

## Acceptance gate

All 104 scenarios require isolated execution and recorded results before implementation readiness can be claimed. Passing synthetic scenarios does not prove real-world assumptions, validate a safety function, establish SIL/ASIL, authorize operation or certify an assurance case.
