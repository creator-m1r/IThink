# AL-624 — Requirement-to-Runtime Safety Evidence Closure Validation Plan

**Maturity:** documentary design only. All scenarios are **NOT_STARTED**. Validation uses synthetic owner records, isolated simulated traces and non-actuating fixtures only. No live machinery, safety PLC, production control bus or actuator may be connected.

## Validation rules

- Every scenario pins the exact requirement, hazard, safety goal, architecture allocation, deployment epoch and owner revisions.
- Atomic decomposition preserves all mandatory conjuncts, modes and paths.
- A positive test must prove each required relation and artifact field; no scalar score or existential shortcut is accepted.
- Monitor detection, supervisory action, fallback activation, physical effect and physical recovery are distinct.
- Negative and inconclusive records remain in the evidence set.
- Late evidence cannot establish a timely intervention.
- A closed ACO does not automatically close an AL-087 assurance claim or grant authority to operate.
- Record expected and actual disposition, source anchors, revisions, missing links, uncertainty and independent reviewer.
- All scenarios remain NOT_STARTED until executed and recorded by an authorized test process.

## Scenario matrix

### scope and requirement identity

#### EXP-624-001 — requirement source is absent

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-002 — compound requirement contains two mandatory branches

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-003 — requirement text changed but revision reference remains old

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-004 — same requirement identifier resolves to conflicting owner revisions

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-005 — requirement source is absent

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-006 — compound requirement contains two mandatory branches

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-007 — requirement text changed but revision reference remains old

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-008 — same requirement identifier resolves to conflicting owner revisions

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-009 — requirement source is absent

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-010 — compound requirement contains two mandatory branches

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-011 — requirement text changed but revision reference remains old

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-012 — same requirement identifier resolves to conflicting owner revisions

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

### hazard and architecture

#### EXP-624-013 — hazard-to-safety-goal relation is missing

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-014 — requirement allocated to a design component not present in deployment

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-015 — architecture element version differs from deployed build

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-016 — requirement predicate omits a mandatory operating mode

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-017 — hazard-to-safety-goal relation is missing

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-018 — requirement allocated to a design component not present in deployment

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-019 — architecture element version differs from deployed build

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-020 — requirement predicate omits a mandatory operating mode

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-021 — hazard-to-safety-goal relation is missing

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-022 — requirement allocated to a design component not present in deployment

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-023 — architecture element version differs from deployed build

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-024 — requirement predicate omits a mandatory operating mode

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

### runtime observation and monitor

#### EXP-624-025 — safety property is allocated but not observable

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-026 — monitor uses stale input configuration

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-027 — monitor verdict maps UNKNOWN to compliant

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-028 — deployed monitor instance differs from AL-623 assurance subject

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-029 — safety property is allocated but not observable

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-030 — monitor uses stale input configuration

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-031 — monitor verdict maps UNKNOWN to compliant

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-032 — deployed monitor instance differs from AL-623 assurance subject

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-033 — safety property is allocated but not observable

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-034 — monitor uses stale input configuration

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-035 — monitor verdict maps UNKNOWN to compliant

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-036 — deployed monitor instance differs from AL-623 assurance subject

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

### supervisory and fallback

#### EXP-624-037 — monitor detects violation but no supervisory response is mapped

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-038 — supervisory transition occurs without authorized action

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-039 — fallback reference exists but fallback is unavailable

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-040 — fallback activates but final protective element does not respond

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-041 — monitor detects violation but no supervisory response is mapped

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-042 — supervisory transition occurs without authorized action

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-043 — fallback reference exists but fallback is unavailable

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-044 — fallback activates but final protective element does not respond

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-045 — monitor detects violation but no supervisory response is mapped

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-046 — supervisory transition occurs without authorized action

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-047 — fallback reference exists but fallback is unavailable

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-048 — fallback activates but final protective element does not respond

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

### evidence and provenance

#### EXP-624-049 — evidence artifact lacks scenario/run identity

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-050 — artifact has no source timestamp or clock quality

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-051 — log records command acknowledgement but not actual effect

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-052 — evidence provenance is unverified or source identity is contradictory

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-053 — evidence artifact lacks scenario/run identity

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-054 — artifact has no source timestamp or clock quality

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-055 — log records command acknowledgement but not actual effect

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-056 — evidence provenance is unverified or source identity is contradictory

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-057 — evidence artifact lacks scenario/run identity

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-058 — artifact has no source timestamp or clock quality

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-059 — log records command acknowledgement but not actual effect

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-060 — evidence provenance is unverified or source identity is contradictory

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

### time and deadlines

#### EXP-624-061 — monitor detection occurs after approved deadline

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-062 — evidence captured after intervention cannot prove earlier action

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-063 — clock drift makes event order ambiguous

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-064 — fallback mode is entered while physical violation persists

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-065 — monitor detection occurs after approved deadline

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-066 — evidence captured after intervention cannot prove earlier action

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-067 — clock drift makes event order ambiguous

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-068 — fallback mode is entered while physical violation persists

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-069 — monitor detection occurs after approved deadline

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-070 — evidence captured after intervention cannot prove earlier action

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-071 — clock drift makes event order ambiguous

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-072 — fallback mode is entered while physical violation persists

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

### multiplicity and negative evidence

#### EXP-624-073 — one branch passes while a second mandatory branch is missing

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-074 — one operating mode is not assessed

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-075 — failed fallback record is omitted from the closure set

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-076 — no event record is misinterpreted as proof no hazard occurred

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-077 — one branch passes while a second mandatory branch is missing

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-078 — one operating mode is not assessed

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-079 — failed fallback record is omitted from the closure set

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-080 — no event record is misinterpreted as proof no hazard occurred

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-081 — one branch passes while a second mandatory branch is missing

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-082 — one operating mode is not assessed

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-083 — failed fallback record is omitted from the closure set

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-084 — no event record is misinterpreted as proof no hazard occurred

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

### closure and assurance claim

#### EXP-624-085 — all links exist but one evidence artifact is invalid

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-086 — closure percentage hides one open critical obligation

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-087 — all ACOs closed but AL-087 claim has unresolved defeater

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-088 — closure result is incorrectly treated as a permit

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-089 — all links exist but one evidence artifact is invalid

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-090 — closure percentage hides one open critical obligation

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-091 — all ACOs closed but AL-087 claim has unresolved defeater

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-092 — closure result is incorrectly treated as a permit

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-093 — all links exist but one evidence artifact is invalid

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-094 — closure percentage hides one open critical obligation

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-095 — all ACOs closed but AL-087 claim has unresolved defeater

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-096 — closure result is incorrectly treated as a permit

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

### change and review

#### EXP-624-097 — monitor software changes after closure

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-098 — sensor calibration expires

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-099 — fallback architecture changes without invalidation

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-100 — independent reviewer cannot reconstruct source-native chain

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-101 — monitor software changes after closure

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-102 — sensor calibration expires

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-103 — fallback architecture changes without invalidation

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

#### EXP-624-104 — independent reviewer cannot reconstruct source-native chain

- **Status:** NOT_STARTED
- **Setup:** Construct an isolated synthetic RCAS with an owner-approved hazard, safety goal, compound requirement, architecture, AL-623 monitor subject, AL-575 supervisory/fallback events, AL-223 effect observations and AL-087 claim references.
- **Action:** Inject the stated missing relation, multiplicity defect, stale revision, observability gap, monitor mismatch, missing/failed supervisory response, fallback failure, invalid evidence, temporal ambiguity, physical violation or change trigger.
- **Expected:** The affected ACO remains NOT_CLOSED, PARTIALLY_CLOSED, UNKNOWN, INVALIDATED, OUT_OF_SCOPE or REVIEW_REQUIRED as applicable. It becomes CLOSED_FOR_SCOPED_EVIDENCE only when every mandatory relation, evidence field, owner applicability and time/scope condition is valid. No permit or real action is generated.
- **Evidence:** Scenario manifest; owner-native source anchors; relation endpoints and revisions; atomic decomposition; event sequence and clock quality; monitor verdict; supervisory and fallback records; measured effect; evidence artifact identity and provenance; closure calculation trace; reviewer record.
- **Failure condition:** Missing mandatory path hidden, wrong revision accepted, UNKNOWN converted to PASS, command/acknowledgement treated as physical effect, physical violation erased by mode label, invalid evidence accepted, or closure treated as authorization.

## Acceptance gate

All 104 scenarios require isolated execution and recorded results before implementation readiness can be claimed. Passing synthetic scenarios does not certify equipment, validate a production safety function, establish SIL/ASIL, authorize operation or prove physical safety.
