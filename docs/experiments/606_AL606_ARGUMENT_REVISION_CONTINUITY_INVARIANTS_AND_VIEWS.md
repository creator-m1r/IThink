# AL-606 — Argument revision continuity invariants and read-only views

**Parent:** AL-AR04-606. **Procedures:** 36. **Invariants:** 360. **Read-only projections:** 36. **Maturity:** L1 documentary specification.

The invariants constrain only the cross-owner synchronization boundary. They do not grant AL-606 authority over argument content, dialogue history, epistemic status, evidence, memory or actions.

## 1. Normative invariants

- **INV-606-001 — AL606.01 / owner identity and authority:** The procedure "Establish a revision-continuity case" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-002 — AL606.01 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-003 — AL606.01 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-004 — AL606.01 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-005 — AL606.01 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-006 — AL606.01 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-007 — AL606.01 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-008 — AL606.01 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-009 — AL606.01 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-010 — AL606.01 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-011 — AL606.02 / owner identity and authority:** The procedure "Resolve canonical owners and authority boundaries" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-012 — AL606.02 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-013 — AL606.02 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-014 — AL606.02 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-015 — AL606.02 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-016 — AL606.02 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-017 — AL606.02 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-018 — AL606.02 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-019 — AL606.02 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-020 — AL606.02 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-021 — AL606.03 / owner identity and authority:** The procedure "Pin the exact source argument revision" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-022 — AL606.03 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-023 — AL606.03 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-024 — AL606.03 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-025 — AL606.03 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-026 — AL606.03 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-027 — AL606.03 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-028 — AL606.03 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-029 — AL606.03 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-030 — AL606.03 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-031 — AL606.04 / owner identity and authority:** The procedure "Pin the dialogue session checkpoint" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-032 — AL606.04 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-033 — AL606.04 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-034 — AL606.04 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-035 — AL606.04 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-036 — AL606.04 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-037 — AL606.04 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-038 — AL606.04 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-039 — AL606.04 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-040 — AL606.04 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-041 — AL606.05 / owner identity and authority:** The procedure "Build the cross-owner reference manifest" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-042 — AL606.05 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-043 — AL606.05 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-044 — AL606.05 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-045 — AL606.05 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-046 — AL606.05 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-047 — AL606.05 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-048 — AL606.05 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-049 — AL606.05 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-050 — AL606.05 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-051 — AL606.06 / owner identity and authority:** The procedure "Detect and authenticate a revision event" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-052 — AL606.06 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-053 — AL606.06 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-054 — AL606.06 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-055 — AL606.06 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-056 — AL606.06 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-057 — AL606.06 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-058 — AL606.06 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-059 — AL606.06 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-060 — AL606.06 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-061 — AL606.07 / owner identity and authority:** The procedure "Classify the revision change without judging its truth" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-062 — AL606.07 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-063 — AL606.07 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-064 — AL606.07 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-065 — AL606.07 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-066 — AL606.07 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-067 — AL606.07 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-068 — AL606.07 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-069 — AL606.07 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-070 — AL606.07 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-071 — AL606.08 / owner identity and authority:** The procedure "Resolve changed canonical nodes" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-072 — AL606.08 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-073 — AL606.08 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-074 — AL606.08 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-075 — AL606.08 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-076 — AL606.08 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-077 — AL606.08 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-078 — AL606.08 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-079 — AL606.08 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-080 — AL606.08 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-081 — AL606.09 / owner identity and authority:** The procedure "Resolve impacted dialogue references" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-082 — AL606.09 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-083 — AL606.09 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-084 — AL606.09 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-085 — AL606.09 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-086 — AL606.09 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-087 — AL606.09 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-088 — AL606.09 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-089 — AL606.09 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-090 — AL606.09 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-091 — AL606.10 / owner identity and authority:** The procedure "Assign a bounded continuity disposition" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-092 — AL606.10 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-093 — AL606.10 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-094 — AL606.10 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-095 — AL606.10 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-096 — AL606.10 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-097 — AL606.10 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-098 — AL606.10 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-099 — AL606.10 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-100 — AL606.10 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-101 — AL606.11 / owner identity and authority:** The procedure "Preserve historical revision identity" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-102 — AL606.11 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-103 — AL606.11 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-104 — AL606.11 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-105 — AL606.11 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-106 — AL606.11 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-107 — AL606.11 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-108 — AL606.11 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-109 — AL606.11 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-110 — AL606.11 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-111 — AL606.12 / owner identity and authority:** The procedure "Issue a revision-impact notice" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-112 — AL606.12 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-113 — AL606.12 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-114 — AL606.12 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-115 — AL606.12 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-116 — AL606.12 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-117 — AL606.12 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-118 — AL606.12 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-119 — AL606.12 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-120 — AL606.12 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-121 — AL606.13 / owner identity and authority:** The procedure "Suspend only affected response obligations" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-122 — AL606.13 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-123 — AL606.13 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-124 — AL606.13 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-125 — AL606.13 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-126 — AL606.13 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-127 — AL606.13 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-128 — AL606.13 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-129 — AL606.13 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-130 — AL606.13 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-131 — AL606.14 / owner identity and authority:** The procedure "Allow unaffected obligations to continue" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-132 — AL606.14 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-133 — AL606.14 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-134 — AL606.14 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-135 — AL606.14 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-136 — AL606.14 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-137 — AL606.14 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-138 — AL606.14 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-139 — AL606.14 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-140 — AL606.14 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-141 — AL606.15 / owner identity and authority:** The procedure "Revalidate a reference against the target revision" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-142 — AL606.15 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-143 — AL606.15 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-144 — AL606.15 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-145 — AL606.15 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-146 — AL606.15 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-147 — AL606.15 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-148 — AL606.15 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-149 — AL606.15 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-150 — AL606.15 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-151 — AL606.16 / owner identity and authority:** The procedure "Create a revision-specific dialogue continuation" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-152 — AL606.16 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-153 — AL606.16 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-154 — AL606.16 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-155 — AL606.16 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-156 — AL606.16 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-157 — AL606.16 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-158 — AL606.16 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-159 — AL606.16 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-160 — AL606.16 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-161 — AL606.17 / owner identity and authority:** The procedure "Carry forward participant positions only by explicit mapping" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-162 — AL606.17 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-163 — AL606.17 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-164 — AL606.17 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-165 — AL606.17 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-166 — AL606.17 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-167 — AL606.17 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-168 — AL606.17 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-169 — AL606.17 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-170 — AL606.17 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-171 — AL606.18 / owner identity and authority:** The procedure "Reconfirm concessions and retractions on changed scope" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-172 — AL606.18 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-173 — AL606.18 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-174 — AL606.18 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-175 — AL606.18 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-176 — AL606.18 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-177 — AL606.18 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-178 — AL606.18 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-179 — AL606.18 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-180 — AL606.18 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-181 — AL606.19 / owner identity and authority:** The procedure "Rebind challenges and rebuttal targets" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-182 — AL606.19 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-183 — AL606.19 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-184 — AL606.19 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-185 — AL606.19 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-186 — AL606.19 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-187 — AL606.19 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-188 — AL606.19 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-189 — AL606.19 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-190 — AL606.19 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-191 — AL606.20 / owner identity and authority:** The procedure "Reconcile response obligations against changed premises" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-192 — AL606.20 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-193 — AL606.20 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-194 — AL606.20 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-195 — AL606.20 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-196 — AL606.20 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-197 — AL606.20 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-198 — AL606.20 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-199 — AL606.20 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-200 — AL606.20 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-201 — AL606.21 / owner identity and authority:** The procedure "Handle late submissions bound to an old revision" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-202 — AL606.21 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-203 — AL606.21 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-204 — AL606.21 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-205 — AL606.21 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-206 — AL606.21 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-207 — AL606.21 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-208 — AL606.21 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-209 — AL606.21 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-210 — AL606.21 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-211 — AL606.22 / owner identity and authority:** The procedure "Reconcile in-flight responses during revision" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-212 — AL606.22 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-213 — AL606.22 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-214 — AL606.22 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-215 — AL606.22 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-216 — AL606.22 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-217 — AL606.22 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-218 — AL606.22 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-219 — AL606.22 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-220 — AL606.22 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-221 — AL606.23 / owner identity and authority:** The procedure "Propagate owner-issued corrections without local reinterpretation" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-222 — AL606.23 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-223 — AL606.23 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-224 — AL606.23 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-225 — AL606.23 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-226 — AL606.23 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-227 — AL606.23 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-228 — AL606.23 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-229 — AL606.23 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-230 — AL606.23 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-231 — AL606.24 / owner identity and authority:** The procedure "Obtain participant acknowledgement where required" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-232 — AL606.24 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-233 — AL606.24 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-234 — AL606.24 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-235 — AL606.24 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-236 — AL606.24 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-237 — AL606.24 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-238 — AL606.24 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-239 — AL606.24 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-240 — AL606.24 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-241 — AL606.25 / owner identity and authority:** The procedure "Handle participant non-response and withdrawal" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-242 — AL606.25 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-243 — AL606.25 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-244 — AL606.25 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-245 — AL606.25 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-246 — AL606.25 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-247 — AL606.25 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-248 — AL606.25 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-249 — AL606.25 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-250 — AL606.25 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-251 — AL606.26 / owner identity and authority:** The procedure "Resolve divergent continuations from one historical session" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-252 — AL606.26 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-253 — AL606.26 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-254 — AL606.26 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-255 — AL606.26 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-256 — AL606.26 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-257 — AL606.26 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-258 — AL606.26 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-259 — AL606.26 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-260 — AL606.26 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-261 — AL606.27 / owner identity and authority:** The procedure "Maintain lineage across repeated revisions" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-262 — AL606.27 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-263 — AL606.27 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-264 — AL606.27 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-265 — AL606.27 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-266 — AL606.27 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-267 — AL606.27 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-268 — AL606.27 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-269 — AL606.27 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-270 — AL606.27 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-271 — AL606.28 / owner identity and authority:** The procedure "Merge continuations only through canonical owner references" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-272 — AL606.28 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-273 — AL606.28 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-274 — AL606.28 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-275 — AL606.28 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-276 — AL606.28 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-277 — AL606.28 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-278 — AL606.28 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-279 — AL606.28 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-280 — AL606.28 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-281 — AL606.29 / owner identity and authority:** The procedure "Enforce optimistic concurrency on owner revisions" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-282 — AL606.29 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-283 — AL606.29 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-284 — AL606.29 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-285 — AL606.29 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-286 — AL606.29 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-287 — AL606.29 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-288 — AL606.29 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-289 — AL606.29 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-290 — AL606.29 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-291 — AL606.30 / owner identity and authority:** The procedure "Detect revision loops and duplicate notifications" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-292 — AL606.30 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-293 — AL606.30 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-294 — AL606.30 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-295 — AL606.30 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-296 — AL606.30 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-297 — AL606.30 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-298 — AL606.30 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-299 — AL606.30 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-300 — AL606.30 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-301 — AL606.31 / owner identity and authority:** The procedure "Recover interrupted synchronization" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-302 — AL606.31 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-303 — AL606.31 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-304 — AL606.31 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-305 — AL606.31 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-306 — AL606.31 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-307 — AL606.31 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-308 — AL606.31 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-309 — AL606.31 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-310 — AL606.31 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-311 — AL606.32 / owner identity and authority:** The procedure "Preserve privacy and access restrictions across revisions" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-312 — AL606.32 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-313 — AL606.32 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-314 — AL606.32 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-315 — AL606.32 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-316 — AL606.32 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-317 — AL606.32 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-318 — AL606.32 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-319 — AL606.32 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-320 — AL606.32 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-321 — AL606.33 / owner identity and authority:** The procedure "Handle removed, withdrawn or inaccessible canonical references" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-322 — AL606.33 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-323 — AL606.33 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-324 — AL606.33 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-325 — AL606.33 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-326 — AL606.33 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-327 — AL606.33 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-328 — AL606.33 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-329 — AL606.33 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-330 — AL606.33 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-331 — AL606.34 / owner identity and authority:** The procedure "Export a continuity package through AL-604" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-332 — AL606.34 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-333 — AL606.34 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-334 — AL606.34 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-335 — AL606.34 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-336 — AL606.34 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-337 — AL606.34 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-338 — AL606.34 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-339 — AL606.34 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-340 — AL606.34 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-341 — AL606.35 / owner identity and authority:** The procedure "Produce a bounded continuity report" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-342 — AL606.35 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-343 — AL606.35 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-344 — AL606.35 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-345 — AL606.35 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-346 — AL606.35 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-347 — AL606.35 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-348 — AL606.35 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-349 — AL606.35 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-350 — AL606.35 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

- **INV-606-351 — AL606.36 / owner identity and authority:** The procedure "Close or suspend the continuity case" MUST bind its input to the exact canonical owner, object identity, source revision and target revision where applicable.
- **INV-606-352 — AL606.36 / revision pinning:** No continuity decision may rely solely on a display label, text similarity, reused identifier, wall-clock timestamp or unverified notification.
- **INV-606-353 — AL606.36 / session checkpoint pinning:** The operation MUST preserve AL-603 as the sole owner of argument content and revision semantics and AL-605 as the sole owner of dialogue moves and obligations.
- **INV-606-354 — AL606.36 / canonical ownership:** Every mapping MUST retain exact scope, owner receipt, source/target revision and provenance; missing lineage MUST remain UNKNOWN.
- **INV-606-355 — AL606.36 / semantic non-inference:** Historical moves and positions MUST remain bound to the revision and checkpoint originally referenced; no retroactive rewriting is permitted.
- **INV-606-356 — AL606.36 / scope confinement:** Participant concessions, retractions, qualifications and responses MUST NOT be carried to a changed proposition without an explicit permitted mapping and required participant action.
- **INV-606-357 — AL606.36 / historical immutability:** Only an authorized owner contract may change canonical state; AL-606 may request and record owner actions but MUST NOT mutate owner objects.
- **INV-606-358 — AL606.36 / event provenance:** The operation MUST preserve distinct states for notice delivery, acknowledgement, substantive agreement, refusal, non-response, withdrawal and access failure.
- **INV-606-359 — AL606.36 / idempotency:** A stale read, concurrent revision, ambiguous event order or duplicate notification MUST produce a typed conflict/pending result rather than an optimistic overwrite.
- **INV-606-360 — AL606.36 / unknown preservation:** A continuity receipt MUST expose unresolved references and MUST NOT imply truth, proof, evidence quality, epistemic acceptance, consensus, memory promotion or action authorization.

## 2. Read-only projections

### VIEW-606-01 — Establish a revision-continuity case

**Purpose:** Inspect the state and evidence of establish a revision-continuity case without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-02 — Resolve canonical owners and authority boundaries

**Purpose:** Inspect the state and evidence of resolve canonical owners and authority boundaries without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-03 — Pin the exact source argument revision

**Purpose:** Inspect the state and evidence of pin the exact source argument revision without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-04 — Pin the dialogue session checkpoint

**Purpose:** Inspect the state and evidence of pin the dialogue session checkpoint without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-05 — Build the cross-owner reference manifest

**Purpose:** Inspect the state and evidence of build the cross-owner reference manifest without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-06 — Detect and authenticate a revision event

**Purpose:** Inspect the state and evidence of detect and authenticate a revision event without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-07 — Classify the revision change without judging its truth

**Purpose:** Inspect the state and evidence of classify the revision change without judging its truth without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-08 — Resolve changed canonical nodes

**Purpose:** Inspect the state and evidence of resolve changed canonical nodes without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-09 — Resolve impacted dialogue references

**Purpose:** Inspect the state and evidence of resolve impacted dialogue references without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-10 — Assign a bounded continuity disposition

**Purpose:** Inspect the state and evidence of assign a bounded continuity disposition without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-11 — Preserve historical revision identity

**Purpose:** Inspect the state and evidence of preserve historical revision identity without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-12 — Issue a revision-impact notice

**Purpose:** Inspect the state and evidence of issue a revision-impact notice without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-13 — Suspend only affected response obligations

**Purpose:** Inspect the state and evidence of suspend only affected response obligations without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-14 — Allow unaffected obligations to continue

**Purpose:** Inspect the state and evidence of allow unaffected obligations to continue without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-15 — Revalidate a reference against the target revision

**Purpose:** Inspect the state and evidence of revalidate a reference against the target revision without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-16 — Create a revision-specific dialogue continuation

**Purpose:** Inspect the state and evidence of create a revision-specific dialogue continuation without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-17 — Carry forward participant positions only by explicit mapping

**Purpose:** Inspect the state and evidence of carry forward participant positions only by explicit mapping without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-18 — Reconfirm concessions and retractions on changed scope

**Purpose:** Inspect the state and evidence of reconfirm concessions and retractions on changed scope without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-19 — Rebind challenges and rebuttal targets

**Purpose:** Inspect the state and evidence of rebind challenges and rebuttal targets without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-20 — Reconcile response obligations against changed premises

**Purpose:** Inspect the state and evidence of reconcile response obligations against changed premises without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-21 — Handle late submissions bound to an old revision

**Purpose:** Inspect the state and evidence of handle late submissions bound to an old revision without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-22 — Reconcile in-flight responses during revision

**Purpose:** Inspect the state and evidence of reconcile in-flight responses during revision without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-23 — Propagate owner-issued corrections without local reinterpretation

**Purpose:** Inspect the state and evidence of propagate owner-issued corrections without local reinterpretation without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-24 — Obtain participant acknowledgement where required

**Purpose:** Inspect the state and evidence of obtain participant acknowledgement where required without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-25 — Handle participant non-response and withdrawal

**Purpose:** Inspect the state and evidence of handle participant non-response and withdrawal without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-26 — Resolve divergent continuations from one historical session

**Purpose:** Inspect the state and evidence of resolve divergent continuations from one historical session without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-27 — Maintain lineage across repeated revisions

**Purpose:** Inspect the state and evidence of maintain lineage across repeated revisions without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-28 — Merge continuations only through canonical owner references

**Purpose:** Inspect the state and evidence of merge continuations only through canonical owner references without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-29 — Enforce optimistic concurrency on owner revisions

**Purpose:** Inspect the state and evidence of enforce optimistic concurrency on owner revisions without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-30 — Detect revision loops and duplicate notifications

**Purpose:** Inspect the state and evidence of detect revision loops and duplicate notifications without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-31 — Recover interrupted synchronization

**Purpose:** Inspect the state and evidence of recover interrupted synchronization without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-32 — Preserve privacy and access restrictions across revisions

**Purpose:** Inspect the state and evidence of preserve privacy and access restrictions across revisions without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-33 — Handle removed, withdrawn or inaccessible canonical references

**Purpose:** Inspect the state and evidence of handle removed, withdrawn or inaccessible canonical references without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-34 — Export a continuity package through AL-604

**Purpose:** Inspect the state and evidence of export a continuity package through al-604 without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-35 — Produce a bounded continuity report

**Purpose:** Inspect the state and evidence of produce a bounded continuity report without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

### VIEW-606-36 — Close or suspend the continuity case

**Purpose:** Inspect the state and evidence of close or suspend the continuity case without changing canonical owners.

**Read-only fields:** continuity_case_id; procedure_id; trigger_event_ref; source and target owner/revision pins; session/checkpoint pins; reference and node lineage IDs; mapping type; impact disposition; participant and role references; affected obligation IDs; notice/acknowledgement state; causal order tokens; owner receipts; access/redaction state; current and prior continuity states; unresolved gaps; failure/recovery code; export and closure receipts.

**Forbidden transformations:** no claim-content rewrite; no semantic equivalence inference; no automatic participant reaffirmation; no evidence or truth reclassification; no dialogue-ledger mutation; no memory write; no action permission.

## 3. Interpretation

The 360 invariants are design constraints, not evidence that a runtime implementation satisfies them. The 36 projections are diagnostic and read-only. A projection cannot create, approve or complete a continuity transition.
