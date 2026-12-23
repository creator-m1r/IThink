# AL-615 — Reasoning input binding invariants and read-only views

**Parent:** AL-AR04-615. **Procedures:** 26. **Invariants:** 260. **Read-only views:** 26. **Maturity:** L1.

## 1. Invariants

- **INV-615-001 — AL615.01 / Binding identity / control 1:** Every binding is immutable and scoped to one declared consumer operation. The exact receipt and policy version MUST be retained.
- **INV-615-002 — AL615.01 / Binding identity / control 2:** Every binding is immutable and scoped to one declared consumer operation. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-003 — AL615.01 / Binding identity / control 3:** Every binding is immutable and scoped to one declared consumer operation. A changed condition MUST create a new append-only record.
- **INV-615-004 — AL615.01 / Binding identity / control 4:** Every binding is immutable and scoped to one declared consumer operation. The check MUST be independently reproducible from pinned inputs.
- **INV-615-005 — AL615.01 / Binding identity / control 5:** Every binding is immutable and scoped to one declared consumer operation. Failure MUST be typed, visible and non-destructive.
- **INV-615-006 — AL615.01 / Binding identity / control 6:** Every binding is immutable and scoped to one declared consumer operation. No canonical owner record may be mutated by this stage.
- **INV-615-007 — AL615.01 / Binding identity / control 7:** Every binding is immutable and scoped to one declared consumer operation. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-008 — AL615.01 / Binding identity / control 8:** Every binding is immutable and scoped to one declared consumer operation. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-009 — AL615.01 / Binding identity / control 9:** Every binding is immutable and scoped to one declared consumer operation. Historical outputs MUST remain bound to their original inputs.
- **INV-615-010 — AL615.01 / Binding identity / control 10:** Every binding is immutable and scoped to one declared consumer operation. The result MUST be returned through a versioned read-only receipt.
- **INV-615-011 — AL615.02 / Envelope pinning / control 1:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. The exact receipt and policy version MUST be retained.
- **INV-615-012 — AL615.02 / Envelope pinning / control 2:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-013 — AL615.02 / Envelope pinning / control 3:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. A changed condition MUST create a new append-only record.
- **INV-615-014 — AL615.02 / Envelope pinning / control 4:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. The check MUST be independently reproducible from pinned inputs.
- **INV-615-015 — AL615.02 / Envelope pinning / control 5:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. Failure MUST be typed, visible and non-destructive.
- **INV-615-016 — AL615.02 / Envelope pinning / control 6:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. No canonical owner record may be mutated by this stage.
- **INV-615-017 — AL615.02 / Envelope pinning / control 7:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-018 — AL615.02 / Envelope pinning / control 8:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-019 — AL615.02 / Envelope pinning / control 9:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. Historical outputs MUST remain bound to their original inputs.
- **INV-615-020 — AL615.02 / Envelope pinning / control 10:** Every referenced envelope identifies the exact AL-614 revision and assembly attempt. The result MUST be returned through a versioned read-only receipt.
- **INV-615-021 — AL615.03 / Operation identity / control 1:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. The exact receipt and policy version MUST be retained.
- **INV-615-022 — AL615.03 / Operation identity / control 2:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-023 — AL615.03 / Operation identity / control 3:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. A changed condition MUST create a new append-only record.
- **INV-615-024 — AL615.03 / Operation identity / control 4:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. The check MUST be independently reproducible from pinned inputs.
- **INV-615-025 — AL615.03 / Operation identity / control 5:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. Failure MUST be typed, visible and non-destructive.
- **INV-615-026 — AL615.03 / Operation identity / control 6:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. No canonical owner record may be mutated by this stage.
- **INV-615-027 — AL615.03 / Operation identity / control 7:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-028 — AL615.03 / Operation identity / control 8:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-029 — AL615.03 / Operation identity / control 9:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. Historical outputs MUST remain bound to their original inputs.
- **INV-615-030 — AL615.03 / Operation identity / control 10:** Every internal invocation is linked to one Cognitive Identity and exact procedure revision. The result MUST be returned through a versioned read-only receipt.
- **INV-615-031 — AL615.04 / Exact revision / control 1:** Every canonical input retains its owner namespace, object identity and exact revision. The exact receipt and policy version MUST be retained.
- **INV-615-032 — AL615.04 / Exact revision / control 2:** Every canonical input retains its owner namespace, object identity and exact revision. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-033 — AL615.04 / Exact revision / control 3:** Every canonical input retains its owner namespace, object identity and exact revision. A changed condition MUST create a new append-only record.
- **INV-615-034 — AL615.04 / Exact revision / control 4:** Every canonical input retains its owner namespace, object identity and exact revision. The check MUST be independently reproducible from pinned inputs.
- **INV-615-035 — AL615.04 / Exact revision / control 5:** Every canonical input retains its owner namespace, object identity and exact revision. Failure MUST be typed, visible and non-destructive.
- **INV-615-036 — AL615.04 / Exact revision / control 6:** Every canonical input retains its owner namespace, object identity and exact revision. No canonical owner record may be mutated by this stage.
- **INV-615-037 — AL615.04 / Exact revision / control 7:** Every canonical input retains its owner namespace, object identity and exact revision. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-038 — AL615.04 / Exact revision / control 8:** Every canonical input retains its owner namespace, object identity and exact revision. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-039 — AL615.04 / Exact revision / control 9:** Every canonical input retains its owner namespace, object identity and exact revision. Historical outputs MUST remain bound to their original inputs.
- **INV-615-040 — AL615.04 / Exact revision / control 10:** Every canonical input retains its owner namespace, object identity and exact revision. The result MUST be returned through a versioned read-only receipt.
- **INV-615-041 — AL615.05 / Epistemic role / control 1:** Every input retains its owner-declared epistemic type and use role. The exact receipt and policy version MUST be retained.
- **INV-615-042 — AL615.05 / Epistemic role / control 2:** Every input retains its owner-declared epistemic type and use role. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-043 — AL615.05 / Epistemic role / control 3:** Every input retains its owner-declared epistemic type and use role. A changed condition MUST create a new append-only record.
- **INV-615-044 — AL615.05 / Epistemic role / control 4:** Every input retains its owner-declared epistemic type and use role. The check MUST be independently reproducible from pinned inputs.
- **INV-615-045 — AL615.05 / Epistemic role / control 5:** Every input retains its owner-declared epistemic type and use role. Failure MUST be typed, visible and non-destructive.
- **INV-615-046 — AL615.05 / Epistemic role / control 6:** Every input retains its owner-declared epistemic type and use role. No canonical owner record may be mutated by this stage.
- **INV-615-047 — AL615.05 / Epistemic role / control 7:** Every input retains its owner-declared epistemic type and use role. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-048 — AL615.05 / Epistemic role / control 8:** Every input retains its owner-declared epistemic type and use role. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-049 — AL615.05 / Epistemic role / control 9:** Every input retains its owner-declared epistemic type and use role. Historical outputs MUST remain bound to their original inputs.
- **INV-615-050 — AL615.05 / Epistemic role / control 10:** Every input retains its owner-declared epistemic type and use role. The result MUST be returned through a versioned read-only receipt.
- **INV-615-051 — AL615.06 / Transformation lineage / control 1:** Every derived artifact records exact input references and transformation lineage. The exact receipt and policy version MUST be retained.
- **INV-615-052 — AL615.06 / Transformation lineage / control 2:** Every derived artifact records exact input references and transformation lineage. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-053 — AL615.06 / Transformation lineage / control 3:** Every derived artifact records exact input references and transformation lineage. A changed condition MUST create a new append-only record.
- **INV-615-054 — AL615.06 / Transformation lineage / control 4:** Every derived artifact records exact input references and transformation lineage. The check MUST be independently reproducible from pinned inputs.
- **INV-615-055 — AL615.06 / Transformation lineage / control 5:** Every derived artifact records exact input references and transformation lineage. Failure MUST be typed, visible and non-destructive.
- **INV-615-056 — AL615.06 / Transformation lineage / control 6:** Every derived artifact records exact input references and transformation lineage. No canonical owner record may be mutated by this stage.
- **INV-615-057 — AL615.06 / Transformation lineage / control 7:** Every derived artifact records exact input references and transformation lineage. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-058 — AL615.06 / Transformation lineage / control 8:** Every derived artifact records exact input references and transformation lineage. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-059 — AL615.06 / Transformation lineage / control 9:** Every derived artifact records exact input references and transformation lineage. Historical outputs MUST remain bound to their original inputs.
- **INV-615-060 — AL615.06 / Transformation lineage / control 10:** Every derived artifact records exact input references and transformation lineage. The result MUST be returned through a versioned read-only receipt.
- **INV-615-061 — AL615.07 / Purpose scope / control 1:** Every input use is checked against the declared purpose and access policy. The exact receipt and policy version MUST be retained.
- **INV-615-062 — AL615.07 / Purpose scope / control 2:** Every input use is checked against the declared purpose and access policy. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-063 — AL615.07 / Purpose scope / control 3:** Every input use is checked against the declared purpose and access policy. A changed condition MUST create a new append-only record.
- **INV-615-064 — AL615.07 / Purpose scope / control 4:** Every input use is checked against the declared purpose and access policy. The check MUST be independently reproducible from pinned inputs.
- **INV-615-065 — AL615.07 / Purpose scope / control 5:** Every input use is checked against the declared purpose and access policy. Failure MUST be typed, visible and non-destructive.
- **INV-615-066 — AL615.07 / Purpose scope / control 6:** Every input use is checked against the declared purpose and access policy. No canonical owner record may be mutated by this stage.
- **INV-615-067 — AL615.07 / Purpose scope / control 7:** Every input use is checked against the declared purpose and access policy. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-068 — AL615.07 / Purpose scope / control 8:** Every input use is checked against the declared purpose and access policy. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-069 — AL615.07 / Purpose scope / control 9:** Every input use is checked against the declared purpose and access policy. Historical outputs MUST remain bound to their original inputs.
- **INV-615-070 — AL615.07 / Purpose scope / control 10:** Every input use is checked against the declared purpose and access policy. The result MUST be returned through a versioned read-only receipt.
- **INV-615-071 — AL615.08 / Coverage obligation / control 1:** Every missing required input is visible and constrains dependent reasoning obligations. The exact receipt and policy version MUST be retained.
- **INV-615-072 — AL615.08 / Coverage obligation / control 2:** Every missing required input is visible and constrains dependent reasoning obligations. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-073 — AL615.08 / Coverage obligation / control 3:** Every missing required input is visible and constrains dependent reasoning obligations. A changed condition MUST create a new append-only record.
- **INV-615-074 — AL615.08 / Coverage obligation / control 4:** Every missing required input is visible and constrains dependent reasoning obligations. The check MUST be independently reproducible from pinned inputs.
- **INV-615-075 — AL615.08 / Coverage obligation / control 5:** Every missing required input is visible and constrains dependent reasoning obligations. Failure MUST be typed, visible and non-destructive.
- **INV-615-076 — AL615.08 / Coverage obligation / control 6:** Every missing required input is visible and constrains dependent reasoning obligations. No canonical owner record may be mutated by this stage.
- **INV-615-077 — AL615.08 / Coverage obligation / control 7:** Every missing required input is visible and constrains dependent reasoning obligations. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-078 — AL615.08 / Coverage obligation / control 8:** Every missing required input is visible and constrains dependent reasoning obligations. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-079 — AL615.08 / Coverage obligation / control 9:** Every missing required input is visible and constrains dependent reasoning obligations. Historical outputs MUST remain bound to their original inputs.
- **INV-615-080 — AL615.08 / Coverage obligation / control 10:** Every missing required input is visible and constrains dependent reasoning obligations. The result MUST be returned through a versioned read-only receipt.
- **INV-615-081 — AL615.09 / Admissibility boundary / control 1:** Availability or retrieval does not imply owner admission, truth or permission. The exact receipt and policy version MUST be retained.
- **INV-615-082 — AL615.09 / Admissibility boundary / control 2:** Availability or retrieval does not imply owner admission, truth or permission. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-083 — AL615.09 / Admissibility boundary / control 3:** Availability or retrieval does not imply owner admission, truth or permission. A changed condition MUST create a new append-only record.
- **INV-615-084 — AL615.09 / Admissibility boundary / control 4:** Availability or retrieval does not imply owner admission, truth or permission. The check MUST be independently reproducible from pinned inputs.
- **INV-615-085 — AL615.09 / Admissibility boundary / control 5:** Availability or retrieval does not imply owner admission, truth or permission. Failure MUST be typed, visible and non-destructive.
- **INV-615-086 — AL615.09 / Admissibility boundary / control 6:** Availability or retrieval does not imply owner admission, truth or permission. No canonical owner record may be mutated by this stage.
- **INV-615-087 — AL615.09 / Admissibility boundary / control 7:** Availability or retrieval does not imply owner admission, truth or permission. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-088 — AL615.09 / Admissibility boundary / control 8:** Availability or retrieval does not imply owner admission, truth or permission. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-089 — AL615.09 / Admissibility boundary / control 9:** Availability or retrieval does not imply owner admission, truth or permission. Historical outputs MUST remain bound to their original inputs.
- **INV-615-090 — AL615.09 / Admissibility boundary / control 10:** Availability or retrieval does not imply owner admission, truth or permission. The result MUST be returned through a versioned read-only receipt.
- **INV-615-091 — AL615.10 / Envelope isolation / control 1:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. The exact receipt and policy version MUST be retained.
- **INV-615-092 — AL615.10 / Envelope isolation / control 2:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-093 — AL615.10 / Envelope isolation / control 3:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. A changed condition MUST create a new append-only record.
- **INV-615-094 — AL615.10 / Envelope isolation / control 4:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. The check MUST be independently reproducible from pinned inputs.
- **INV-615-095 — AL615.10 / Envelope isolation / control 5:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. Failure MUST be typed, visible and non-destructive.
- **INV-615-096 — AL615.10 / Envelope isolation / control 6:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. No canonical owner record may be mutated by this stage.
- **INV-615-097 — AL615.10 / Envelope isolation / control 7:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-098 — AL615.10 / Envelope isolation / control 8:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-099 — AL615.10 / Envelope isolation / control 9:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. Historical outputs MUST remain bound to their original inputs.
- **INV-615-100 — AL615.10 / Envelope isolation / control 10:** An operation cannot silently mix inputs from different envelopes or cognitive cycles. The result MUST be returned through a versioned read-only receipt.
- **INV-615-101 — AL615.11 / Late arrival / control 1:** Information arriving after the cutoff cannot be inserted into an existing binding. The exact receipt and policy version MUST be retained.
- **INV-615-102 — AL615.11 / Late arrival / control 2:** Information arriving after the cutoff cannot be inserted into an existing binding. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-103 — AL615.11 / Late arrival / control 3:** Information arriving after the cutoff cannot be inserted into an existing binding. A changed condition MUST create a new append-only record.
- **INV-615-104 — AL615.11 / Late arrival / control 4:** Information arriving after the cutoff cannot be inserted into an existing binding. The check MUST be independently reproducible from pinned inputs.
- **INV-615-105 — AL615.11 / Late arrival / control 5:** Information arriving after the cutoff cannot be inserted into an existing binding. Failure MUST be typed, visible and non-destructive.
- **INV-615-106 — AL615.11 / Late arrival / control 6:** Information arriving after the cutoff cannot be inserted into an existing binding. No canonical owner record may be mutated by this stage.
- **INV-615-107 — AL615.11 / Late arrival / control 7:** Information arriving after the cutoff cannot be inserted into an existing binding. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-108 — AL615.11 / Late arrival / control 8:** Information arriving after the cutoff cannot be inserted into an existing binding. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-109 — AL615.11 / Late arrival / control 9:** Information arriving after the cutoff cannot be inserted into an existing binding. Historical outputs MUST remain bound to their original inputs.
- **INV-615-110 — AL615.11 / Late arrival / control 10:** Information arriving after the cutoff cannot be inserted into an existing binding. The result MUST be returned through a versioned read-only receipt.
- **INV-615-111 — AL615.12 / Invalidation notice / control 1:** Owner-originated changes are evaluated against exact binding dependencies. The exact receipt and policy version MUST be retained.
- **INV-615-112 — AL615.12 / Invalidation notice / control 2:** Owner-originated changes are evaluated against exact binding dependencies. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-113 — AL615.12 / Invalidation notice / control 3:** Owner-originated changes are evaluated against exact binding dependencies. A changed condition MUST create a new append-only record.
- **INV-615-114 — AL615.12 / Invalidation notice / control 4:** Owner-originated changes are evaluated against exact binding dependencies. The check MUST be independently reproducible from pinned inputs.
- **INV-615-115 — AL615.12 / Invalidation notice / control 5:** Owner-originated changes are evaluated against exact binding dependencies. Failure MUST be typed, visible and non-destructive.
- **INV-615-116 — AL615.12 / Invalidation notice / control 6:** Owner-originated changes are evaluated against exact binding dependencies. No canonical owner record may be mutated by this stage.
- **INV-615-117 — AL615.12 / Invalidation notice / control 7:** Owner-originated changes are evaluated against exact binding dependencies. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-118 — AL615.12 / Invalidation notice / control 8:** Owner-originated changes are evaluated against exact binding dependencies. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-119 — AL615.12 / Invalidation notice / control 9:** Owner-originated changes are evaluated against exact binding dependencies. Historical outputs MUST remain bound to their original inputs.
- **INV-615-120 — AL615.12 / Invalidation notice / control 10:** Owner-originated changes are evaluated against exact binding dependencies. The result MUST be returned through a versioned read-only receipt.
- **INV-615-121 — AL615.13 / Point-of-use freshness / control 1:** Freshness is rechecked at use only under the applicable task/owner contract. The exact receipt and policy version MUST be retained.
- **INV-615-122 — AL615.13 / Point-of-use freshness / control 2:** Freshness is rechecked at use only under the applicable task/owner contract. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-123 — AL615.13 / Point-of-use freshness / control 3:** Freshness is rechecked at use only under the applicable task/owner contract. A changed condition MUST create a new append-only record.
- **INV-615-124 — AL615.13 / Point-of-use freshness / control 4:** Freshness is rechecked at use only under the applicable task/owner contract. The check MUST be independently reproducible from pinned inputs.
- **INV-615-125 — AL615.13 / Point-of-use freshness / control 5:** Freshness is rechecked at use only under the applicable task/owner contract. Failure MUST be typed, visible and non-destructive.
- **INV-615-126 — AL615.13 / Point-of-use freshness / control 6:** Freshness is rechecked at use only under the applicable task/owner contract. No canonical owner record may be mutated by this stage.
- **INV-615-127 — AL615.13 / Point-of-use freshness / control 7:** Freshness is rechecked at use only under the applicable task/owner contract. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-128 — AL615.13 / Point-of-use freshness / control 8:** Freshness is rechecked at use only under the applicable task/owner contract. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-129 — AL615.13 / Point-of-use freshness / control 9:** Freshness is rechecked at use only under the applicable task/owner contract. Historical outputs MUST remain bound to their original inputs.
- **INV-615-130 — AL615.13 / Point-of-use freshness / control 10:** Freshness is rechecked at use only under the applicable task/owner contract. The result MUST be returned through a versioned read-only receipt.
- **INV-615-131 — AL615.14 / Selective revalidation / control 1:** Revalidation is limited to declared affected dependencies and routed to canonical owners. The exact receipt and policy version MUST be retained.
- **INV-615-132 — AL615.14 / Selective revalidation / control 2:** Revalidation is limited to declared affected dependencies and routed to canonical owners. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-133 — AL615.14 / Selective revalidation / control 3:** Revalidation is limited to declared affected dependencies and routed to canonical owners. A changed condition MUST create a new append-only record.
- **INV-615-134 — AL615.14 / Selective revalidation / control 4:** Revalidation is limited to declared affected dependencies and routed to canonical owners. The check MUST be independently reproducible from pinned inputs.
- **INV-615-135 — AL615.14 / Selective revalidation / control 5:** Revalidation is limited to declared affected dependencies and routed to canonical owners. Failure MUST be typed, visible and non-destructive.
- **INV-615-136 — AL615.14 / Selective revalidation / control 6:** Revalidation is limited to declared affected dependencies and routed to canonical owners. No canonical owner record may be mutated by this stage.
- **INV-615-137 — AL615.14 / Selective revalidation / control 7:** Revalidation is limited to declared affected dependencies and routed to canonical owners. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-138 — AL615.14 / Selective revalidation / control 8:** Revalidation is limited to declared affected dependencies and routed to canonical owners. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-139 — AL615.14 / Selective revalidation / control 9:** Revalidation is limited to declared affected dependencies and routed to canonical owners. Historical outputs MUST remain bound to their original inputs.
- **INV-615-140 — AL615.14 / Selective revalidation / control 10:** Revalidation is limited to declared affected dependencies and routed to canonical owners. The result MUST be returned through a versioned read-only receipt.
- **INV-615-141 — AL615.15 / Branch isolation / control 1:** Alternative branches retain separate child bindings and cannot mutate parent bindings. The exact receipt and policy version MUST be retained.
- **INV-615-142 — AL615.15 / Branch isolation / control 2:** Alternative branches retain separate child bindings and cannot mutate parent bindings. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-143 — AL615.15 / Branch isolation / control 3:** Alternative branches retain separate child bindings and cannot mutate parent bindings. A changed condition MUST create a new append-only record.
- **INV-615-144 — AL615.15 / Branch isolation / control 4:** Alternative branches retain separate child bindings and cannot mutate parent bindings. The check MUST be independently reproducible from pinned inputs.
- **INV-615-145 — AL615.15 / Branch isolation / control 5:** Alternative branches retain separate child bindings and cannot mutate parent bindings. Failure MUST be typed, visible and non-destructive.
- **INV-615-146 — AL615.15 / Branch isolation / control 6:** Alternative branches retain separate child bindings and cannot mutate parent bindings. No canonical owner record may be mutated by this stage.
- **INV-615-147 — AL615.15 / Branch isolation / control 7:** Alternative branches retain separate child bindings and cannot mutate parent bindings. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-148 — AL615.15 / Branch isolation / control 8:** Alternative branches retain separate child bindings and cannot mutate parent bindings. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-149 — AL615.15 / Branch isolation / control 9:** Alternative branches retain separate child bindings and cannot mutate parent bindings. Historical outputs MUST remain bound to their original inputs.
- **INV-615-150 — AL615.15 / Branch isolation / control 10:** Alternative branches retain separate child bindings and cannot mutate parent bindings. The result MUST be returned through a versioned read-only receipt.
- **INV-615-151 — AL615.16 / Interruption resume / control 1:** Resume verifies original binding continuity or creates a new linked binding. The exact receipt and policy version MUST be retained.
- **INV-615-152 — AL615.16 / Interruption resume / control 2:** Resume verifies original binding continuity or creates a new linked binding. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-153 — AL615.16 / Interruption resume / control 3:** Resume verifies original binding continuity or creates a new linked binding. A changed condition MUST create a new append-only record.
- **INV-615-154 — AL615.16 / Interruption resume / control 4:** Resume verifies original binding continuity or creates a new linked binding. The check MUST be independently reproducible from pinned inputs.
- **INV-615-155 — AL615.16 / Interruption resume / control 5:** Resume verifies original binding continuity or creates a new linked binding. Failure MUST be typed, visible and non-destructive.
- **INV-615-156 — AL615.16 / Interruption resume / control 6:** Resume verifies original binding continuity or creates a new linked binding. No canonical owner record may be mutated by this stage.
- **INV-615-157 — AL615.16 / Interruption resume / control 7:** Resume verifies original binding continuity or creates a new linked binding. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-158 — AL615.16 / Interruption resume / control 8:** Resume verifies original binding continuity or creates a new linked binding. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-159 — AL615.16 / Interruption resume / control 9:** Resume verifies original binding continuity or creates a new linked binding. Historical outputs MUST remain bound to their original inputs.
- **INV-615-160 — AL615.16 / Interruption resume / control 10:** Resume verifies original binding continuity or creates a new linked binding. The result MUST be returned through a versioned read-only receipt.
- **INV-615-161 — AL615.17 / Parallel execution / control 1:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. The exact receipt and policy version MUST be retained.
- **INV-615-162 — AL615.17 / Parallel execution / control 2:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-163 — AL615.17 / Parallel execution / control 3:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. A changed condition MUST create a new append-only record.
- **INV-615-164 — AL615.17 / Parallel execution / control 4:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. The check MUST be independently reproducible from pinned inputs.
- **INV-615-165 — AL615.17 / Parallel execution / control 5:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. Failure MUST be typed, visible and non-destructive.
- **INV-615-166 — AL615.17 / Parallel execution / control 6:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. No canonical owner record may be mutated by this stage.
- **INV-615-167 — AL615.17 / Parallel execution / control 7:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-168 — AL615.17 / Parallel execution / control 8:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-169 — AL615.17 / Parallel execution / control 9:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. Historical outputs MUST remain bound to their original inputs.
- **INV-615-170 — AL615.17 / Parallel execution / control 10:** Parallel internal executions preserve one Cognitive Identity and distinct execution receipts. The result MUST be returned through a versioned read-only receipt.
- **INV-615-171 — AL615.18 / Partial input / control 1:** Unavailable, denied, absent and unknown inputs remain distinct states. The exact receipt and policy version MUST be retained.
- **INV-615-172 — AL615.18 / Partial input / control 2:** Unavailable, denied, absent and unknown inputs remain distinct states. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-173 — AL615.18 / Partial input / control 3:** Unavailable, denied, absent and unknown inputs remain distinct states. A changed condition MUST create a new append-only record.
- **INV-615-174 — AL615.18 / Partial input / control 4:** Unavailable, denied, absent and unknown inputs remain distinct states. The check MUST be independently reproducible from pinned inputs.
- **INV-615-175 — AL615.18 / Partial input / control 5:** Unavailable, denied, absent and unknown inputs remain distinct states. Failure MUST be typed, visible and non-destructive.
- **INV-615-176 — AL615.18 / Partial input / control 6:** Unavailable, denied, absent and unknown inputs remain distinct states. No canonical owner record may be mutated by this stage.
- **INV-615-177 — AL615.18 / Partial input / control 7:** Unavailable, denied, absent and unknown inputs remain distinct states. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-178 — AL615.18 / Partial input / control 8:** Unavailable, denied, absent and unknown inputs remain distinct states. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-179 — AL615.18 / Partial input / control 9:** Unavailable, denied, absent and unknown inputs remain distinct states. Historical outputs MUST remain bound to their original inputs.
- **INV-615-180 — AL615.18 / Partial input / control 10:** Unavailable, denied, absent and unknown inputs remain distinct states. The result MUST be returned through a versioned read-only receipt.
- **INV-615-181 — AL615.19 / Telemetry separation / control 1:** Telemetry correlation metadata is never treated as evidence or semantic authority. The exact receipt and policy version MUST be retained.
- **INV-615-182 — AL615.19 / Telemetry separation / control 2:** Telemetry correlation metadata is never treated as evidence or semantic authority. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-183 — AL615.19 / Telemetry separation / control 3:** Telemetry correlation metadata is never treated as evidence or semantic authority. A changed condition MUST create a new append-only record.
- **INV-615-184 — AL615.19 / Telemetry separation / control 4:** Telemetry correlation metadata is never treated as evidence or semantic authority. The check MUST be independently reproducible from pinned inputs.
- **INV-615-185 — AL615.19 / Telemetry separation / control 5:** Telemetry correlation metadata is never treated as evidence or semantic authority. Failure MUST be typed, visible and non-destructive.
- **INV-615-186 — AL615.19 / Telemetry separation / control 6:** Telemetry correlation metadata is never treated as evidence or semantic authority. No canonical owner record may be mutated by this stage.
- **INV-615-187 — AL615.19 / Telemetry separation / control 7:** Telemetry correlation metadata is never treated as evidence or semantic authority. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-188 — AL615.19 / Telemetry separation / control 8:** Telemetry correlation metadata is never treated as evidence or semantic authority. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-189 — AL615.19 / Telemetry separation / control 9:** Telemetry correlation metadata is never treated as evidence or semantic authority. Historical outputs MUST remain bound to their original inputs.
- **INV-615-190 — AL615.19 / Telemetry separation / control 10:** Telemetry correlation metadata is never treated as evidence or semantic authority. The result MUST be returned through a versioned read-only receipt.
- **INV-615-191 — AL615.20 / Disclosure control / control 1:** Purpose limitation and access labels survive handoff and export. The exact receipt and policy version MUST be retained.
- **INV-615-192 — AL615.20 / Disclosure control / control 2:** Purpose limitation and access labels survive handoff and export. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-193 — AL615.20 / Disclosure control / control 3:** Purpose limitation and access labels survive handoff and export. A changed condition MUST create a new append-only record.
- **INV-615-194 — AL615.20 / Disclosure control / control 4:** Purpose limitation and access labels survive handoff and export. The check MUST be independently reproducible from pinned inputs.
- **INV-615-195 — AL615.20 / Disclosure control / control 5:** Purpose limitation and access labels survive handoff and export. Failure MUST be typed, visible and non-destructive.
- **INV-615-196 — AL615.20 / Disclosure control / control 6:** Purpose limitation and access labels survive handoff and export. No canonical owner record may be mutated by this stage.
- **INV-615-197 — AL615.20 / Disclosure control / control 7:** Purpose limitation and access labels survive handoff and export. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-198 — AL615.20 / Disclosure control / control 8:** Purpose limitation and access labels survive handoff and export. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-199 — AL615.20 / Disclosure control / control 9:** Purpose limitation and access labels survive handoff and export. Historical outputs MUST remain bound to their original inputs.
- **INV-615-200 — AL615.20 / Disclosure control / control 10:** Purpose limitation and access labels survive handoff and export. The result MUST be returned through a versioned read-only receipt.
- **INV-615-201 — AL615.21 / Output support / control 1:** Every supported output claim links to exact inputs and transformations. The exact receipt and policy version MUST be retained.
- **INV-615-202 — AL615.21 / Output support / control 2:** Every supported output claim links to exact inputs and transformations. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-203 — AL615.21 / Output support / control 3:** Every supported output claim links to exact inputs and transformations. A changed condition MUST create a new append-only record.
- **INV-615-204 — AL615.21 / Output support / control 4:** Every supported output claim links to exact inputs and transformations. The check MUST be independently reproducible from pinned inputs.
- **INV-615-205 — AL615.21 / Output support / control 5:** Every supported output claim links to exact inputs and transformations. Failure MUST be typed, visible and non-destructive.
- **INV-615-206 — AL615.21 / Output support / control 6:** Every supported output claim links to exact inputs and transformations. No canonical owner record may be mutated by this stage.
- **INV-615-207 — AL615.21 / Output support / control 7:** Every supported output claim links to exact inputs and transformations. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-208 — AL615.21 / Output support / control 8:** Every supported output claim links to exact inputs and transformations. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-209 — AL615.21 / Output support / control 9:** Every supported output claim links to exact inputs and transformations. Historical outputs MUST remain bound to their original inputs.
- **INV-615-210 — AL615.21 / Output support / control 10:** Every supported output claim links to exact inputs and transformations. The result MUST be returned through a versioned read-only receipt.
- **INV-615-211 — AL615.22 / Manifest immutability / control 1:** Exported manifests are immutable and preserve omissions and redactions. The exact receipt and policy version MUST be retained.
- **INV-615-212 — AL615.22 / Manifest immutability / control 2:** Exported manifests are immutable and preserve omissions and redactions. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-213 — AL615.22 / Manifest immutability / control 3:** Exported manifests are immutable and preserve omissions and redactions. A changed condition MUST create a new append-only record.
- **INV-615-214 — AL615.22 / Manifest immutability / control 4:** Exported manifests are immutable and preserve omissions and redactions. The check MUST be independently reproducible from pinned inputs.
- **INV-615-215 — AL615.22 / Manifest immutability / control 5:** Exported manifests are immutable and preserve omissions and redactions. Failure MUST be typed, visible and non-destructive.
- **INV-615-216 — AL615.22 / Manifest immutability / control 6:** Exported manifests are immutable and preserve omissions and redactions. No canonical owner record may be mutated by this stage.
- **INV-615-217 — AL615.22 / Manifest immutability / control 7:** Exported manifests are immutable and preserve omissions and redactions. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-218 — AL615.22 / Manifest immutability / control 8:** Exported manifests are immutable and preserve omissions and redactions. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-219 — AL615.22 / Manifest immutability / control 9:** Exported manifests are immutable and preserve omissions and redactions. Historical outputs MUST remain bound to their original inputs.
- **INV-615-220 — AL615.22 / Manifest immutability / control 10:** Exported manifests are immutable and preserve omissions and redactions. The result MUST be returned through a versioned read-only receipt.
- **INV-615-221 — AL615.23 / Explanation limits / control 1:** Explanations state the cutoff, available inputs and unresolved limitations. The exact receipt and policy version MUST be retained.
- **INV-615-222 — AL615.23 / Explanation limits / control 2:** Explanations state the cutoff, available inputs and unresolved limitations. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-223 — AL615.23 / Explanation limits / control 3:** Explanations state the cutoff, available inputs and unresolved limitations. A changed condition MUST create a new append-only record.
- **INV-615-224 — AL615.23 / Explanation limits / control 4:** Explanations state the cutoff, available inputs and unresolved limitations. The check MUST be independently reproducible from pinned inputs.
- **INV-615-225 — AL615.23 / Explanation limits / control 5:** Explanations state the cutoff, available inputs and unresolved limitations. Failure MUST be typed, visible and non-destructive.
- **INV-615-226 — AL615.23 / Explanation limits / control 6:** Explanations state the cutoff, available inputs and unresolved limitations. No canonical owner record may be mutated by this stage.
- **INV-615-227 — AL615.23 / Explanation limits / control 7:** Explanations state the cutoff, available inputs and unresolved limitations. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-228 — AL615.23 / Explanation limits / control 8:** Explanations state the cutoff, available inputs and unresolved limitations. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-229 — AL615.23 / Explanation limits / control 9:** Explanations state the cutoff, available inputs and unresolved limitations. Historical outputs MUST remain bound to their original inputs.
- **INV-615-230 — AL615.23 / Explanation limits / control 10:** Explanations state the cutoff, available inputs and unresolved limitations. The result MUST be returned through a versioned read-only receipt.
- **INV-615-231 — AL615.24 / Closure semantics / control 1:** Closure and supersession preserve all prior binding revisions. The exact receipt and policy version MUST be retained.
- **INV-615-232 — AL615.24 / Closure semantics / control 2:** Closure and supersession preserve all prior binding revisions. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-233 — AL615.24 / Closure semantics / control 3:** Closure and supersession preserve all prior binding revisions. A changed condition MUST create a new append-only record.
- **INV-615-234 — AL615.24 / Closure semantics / control 4:** Closure and supersession preserve all prior binding revisions. The check MUST be independently reproducible from pinned inputs.
- **INV-615-235 — AL615.24 / Closure semantics / control 5:** Closure and supersession preserve all prior binding revisions. Failure MUST be typed, visible and non-destructive.
- **INV-615-236 — AL615.24 / Closure semantics / control 6:** Closure and supersession preserve all prior binding revisions. No canonical owner record may be mutated by this stage.
- **INV-615-237 — AL615.24 / Closure semantics / control 7:** Closure and supersession preserve all prior binding revisions. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-238 — AL615.24 / Closure semantics / control 8:** Closure and supersession preserve all prior binding revisions. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-239 — AL615.24 / Closure semantics / control 9:** Closure and supersession preserve all prior binding revisions. Historical outputs MUST remain bound to their original inputs.
- **INV-615-240 — AL615.24 / Closure semantics / control 10:** Closure and supersession preserve all prior binding revisions. The result MUST be returned through a versioned read-only receipt.
- **INV-615-241 — AL615.25 / Replay integrity / control 1:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. The exact receipt and policy version MUST be retained.
- **INV-615-242 — AL615.25 / Replay integrity / control 2:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-243 — AL615.25 / Replay integrity / control 3:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. A changed condition MUST create a new append-only record.
- **INV-615-244 — AL615.25 / Replay integrity / control 4:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. The check MUST be independently reproducible from pinned inputs.
- **INV-615-245 — AL615.25 / Replay integrity / control 5:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. Failure MUST be typed, visible and non-destructive.
- **INV-615-246 — AL615.25 / Replay integrity / control 6:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. No canonical owner record may be mutated by this stage.
- **INV-615-247 — AL615.25 / Replay integrity / control 7:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-248 — AL615.25 / Replay integrity / control 8:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-249 — AL615.25 / Replay integrity / control 9:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. Historical outputs MUST remain bound to their original inputs.
- **INV-615-250 — AL615.25 / Replay integrity / control 10:** Integrity and replay checks report limits and do not claim truth or determinism beyond evidence. The result MUST be returned through a versioned read-only receipt.
- **INV-615-251 — AL615.26 / Continuity receipt / control 1:** Continuity receipts are read-only and preserve canonical owner authority. The exact receipt and policy version MUST be retained.
- **INV-615-252 — AL615.26 / Continuity receipt / control 2:** Continuity receipts are read-only and preserve canonical owner authority. Unknown metadata MUST remain UNKNOWN and MUST NOT be inferred.
- **INV-615-253 — AL615.26 / Continuity receipt / control 3:** Continuity receipts are read-only and preserve canonical owner authority. A changed condition MUST create a new append-only record.
- **INV-615-254 — AL615.26 / Continuity receipt / control 4:** Continuity receipts are read-only and preserve canonical owner authority. The check MUST be independently reproducible from pinned inputs.
- **INV-615-255 — AL615.26 / Continuity receipt / control 5:** Continuity receipts are read-only and preserve canonical owner authority. Failure MUST be typed, visible and non-destructive.
- **INV-615-256 — AL615.26 / Continuity receipt / control 6:** Continuity receipts are read-only and preserve canonical owner authority. No canonical owner record may be mutated by this stage.
- **INV-615-257 — AL615.26 / Continuity receipt / control 7:** Continuity receipts are read-only and preserve canonical owner authority. A passing check MUST NOT be promoted into a truth or safety claim.
- **INV-615-258 — AL615.26 / Continuity receipt / control 8:** Continuity receipts are read-only and preserve canonical owner authority. The affected scope and unresolved frontier MUST be explicit.
- **INV-615-259 — AL615.26 / Continuity receipt / control 9:** Continuity receipts are read-only and preserve canonical owner authority. Historical outputs MUST remain bound to their original inputs.
- **INV-615-260 — AL615.26 / Continuity receipt / control 10:** Continuity receipts are read-only and preserve canonical owner authority. The result MUST be returned through a versioned read-only receipt.

## 2. Read-only views

### VIEW-615-01 — Declare reasoning-input binding contract

**Purpose:** Read-only projection for declare reasoning-input binding contract.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-02 — Resolve the canonical context envelope

**Purpose:** Read-only projection for resolve the canonical context envelope.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-03 — Register consumer operation identity

**Purpose:** Read-only projection for register consumer operation identity.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-04 — Bind input references to exact revisions

**Purpose:** Read-only projection for bind input references to exact revisions.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-05 — Preserve input role and epistemic type

**Purpose:** Read-only projection for preserve input role and epistemic type.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-06 — Record transformation and derivation lineage

**Purpose:** Read-only projection for record transformation and derivation lineage.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-07 — Validate task-purpose and access scope

**Purpose:** Read-only projection for validate task-purpose and access scope.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-08 — Enforce context completeness obligations

**Purpose:** Read-only projection for enforce context completeness obligations.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-09 — Apply admissibility rules without truth promotion

**Purpose:** Read-only projection for apply admissibility rules without truth promotion.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-10 — Detect mixed-envelope and cross-cycle contamination

**Purpose:** Read-only projection for detect mixed-envelope and cross-cycle contamination.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-11 — Control late-arriving information

**Purpose:** Read-only projection for control late-arriving information.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-12 — Handle owner revision and invalidation notices

**Purpose:** Read-only projection for handle owner revision and invalidation notices.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-13 — Assess staleness at point of use

**Purpose:** Read-only projection for assess staleness at point of use.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-14 — Revalidate only affected reasoning dependencies

**Purpose:** Read-only projection for revalidate only affected reasoning dependencies.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-15 — Preserve branch-specific reasoning context

**Purpose:** Read-only projection for preserve branch-specific reasoning context.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-16 — Maintain context across interruption and resume

**Purpose:** Read-only projection for maintain context across interruption and resume.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-17 — Coordinate parallel internal executions

**Purpose:** Read-only projection for coordinate parallel internal executions.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-18 — Handle partial and unavailable inputs

**Purpose:** Read-only projection for handle partial and unavailable inputs.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-19 — Separate context propagation from telemetry

**Purpose:** Read-only projection for separate context propagation from telemetry.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-20 — Protect sensitive context during handoff

**Purpose:** Read-only projection for protect sensitive context during handoff.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-21 — Verify derived artifact support coverage

**Purpose:** Read-only projection for verify derived artifact support coverage.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-22 — Freeze and export reasoning input manifest

**Purpose:** Read-only projection for freeze and export reasoning input manifest.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-23 — Explain context-dependent reasoning limits

**Purpose:** Read-only projection for explain context-dependent reasoning limits.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-24 — Close or supersede a reasoning binding

**Purpose:** Read-only projection for close or supersede a reasoning binding.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-25 — Audit binding integrity and replayability

**Purpose:** Read-only projection for audit binding integrity and replayability.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

### VIEW-615-26 — Publish consumer continuity receipt

**Purpose:** Read-only projection for publish consumer continuity receipt.

**Fields:** binding_id; binding_revision; cognitive_identity_ref; cycle_id; consumer_operation_id; consumer_procedure_revision; envelope_id/revision/attempt; canonical_input_refs; exact_owner_revisions; input_roles; input_use_states; provenance_refs; cutoff; temporal_scope; purpose; access labels; policy versions; dependency_refs; transformation_refs; invalidation notices; coverage gaps; verification statuses; unresolved frontier; created_at; supersedes_ref.

**Read contract:** Resolve all values from canonical owner receipts and append-only RIB/IUR/BCR records. Preserve owner-native values and UNKNOWN states. This view cannot edit sources, add premises, alter reasoning outputs or authorize actions.

