# AL-613 — Claim-centric knowledge trajectory invariants and read-only projections

**Parent:** AL-AR04-613. **Procedures:** 26. **Invariants:** 260. **Read-only views:** 26. **Maturity:** L1.

- **INV-613-001 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 1:** A subject is admitted only through AL-435 canonical claim identity or owner-confirmed lineage.
- **INV-613-002 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 2:** Claim ID, revision family and proposition snapshot hash remain attached to every projection node.
- **INV-613-003 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 3:** Alias collisions MUST remain unresolved rather than merged by lexical similarity.
- **INV-613-004 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 4:** Linked variants MUST retain their own proposition, scope and owner identity.
- **INV-613-005 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 5:** The manifest MUST distinguish a claim from a document, source, inference or assessment record.
- **INV-613-006 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 6:** A missing identity receipt MUST produce IDENTITY_UNRESOLVED, not a guessed canonical ID.
- **INV-613-007 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 7:** A new subject resolution MUST create a new mapping revision; prior resolutions remain auditable.
- **INV-613-008 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 8:** Identity resolution MUST not rewrite ClaimRevision or World Model records.
- **INV-613-009 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 9:** The query MUST expose which candidate identities were excluded and why.
- **INV-613-010 — AL613.01 / Resolve the trajectory subject and canonical claim identity / control 10:** Independent resolution from the same owner receipts MUST reproduce the same subject boundary.
- **INV-613-011 — AL613.02 / Declare trajectory question, purpose and cutoff / control 1:** The query MUST state whether it asks origin, evidence use, inference, change, applicability, disagreement or current state.
- **INV-613-012 — AL613.02 / Declare trajectory question, purpose and cutoff / control 2:** The cutoff MUST specify whether it means event occurrence, system availability or both.
- **INV-613-013 — AL613.02 / Declare trajectory question, purpose and cutoff / control 3:** Audience and disclosure purpose MUST be bound to the access policy.
- **INV-613-014 — AL613.02 / Declare trajectory question, purpose and cutoff / control 4:** Traversal depth MUST be declared before source retrieval.
- **INV-613-015 — AL613.02 / Declare trajectory question, purpose and cutoff / control 5:** The requested scope MUST include domain, population/conditions and intended use where applicable.
- **INV-613-016 — AL613.02 / Declare trajectory question, purpose and cutoff / control 6:** Unspecified temporal semantics MUST remain UNKNOWN rather than default to latest state.
- **INV-613-017 — AL613.02 / Declare trajectory question, purpose and cutoff / control 7:** The query contract MUST preserve excluded owner sources and exclusion rationale.
- **INV-613-018 — AL613.02 / Declare trajectory question, purpose and cutoff / control 8:** A changed question or cutoff MUST receive a distinct query identity.
- **INV-613-019 — AL613.02 / Declare trajectory question, purpose and cutoff / control 9:** The same pinned query contract MUST reproduce the same retrieval boundary.
- **INV-613-020 — AL613.02 / Declare trajectory question, purpose and cutoff / control 10:** No consumer may interpret a summary query as proof of full-history coverage.
- **INV-613-021 — AL613.03 / Acquire owner-native trajectory anchors / control 1:** Every owner anchor MUST carry canonical owner, record ID, revision and schema version.
- **INV-613-022 — AL613.03 / Acquire owner-native trajectory anchors / control 2:** A retrieval receipt and read time MUST accompany every returned anchor.
- **INV-613-023 — AL613.03 / Acquire owner-native trajectory anchors / control 3:** Owner watermark and consistency guarantee MUST be retained exactly as supplied.
- **INV-613-024 — AL613.03 / Acquire owner-native trajectory anchors / control 4:** Unavailable and denied owners MUST remain separate coverage states.
- **INV-613-025 — AL613.03 / Acquire owner-native trajectory anchors / control 5:** Current owner state MUST NOT replace a missing historical snapshot.
- **INV-613-026 — AL613.03 / Acquire owner-native trajectory anchors / control 6:** Duplicate references MUST be deduplicated only after canonical identity validation.
- **INV-613-027 — AL613.03 / Acquire owner-native trajectory anchors / control 7:** Anchor acquisition MUST be read-only and MUST NOT write to owner stores.
- **INV-613-028 — AL613.03 / Acquire owner-native trajectory anchors / control 8:** Sensitive fields MUST remain subject to owner permission checks.
- **INV-613-029 — AL613.03 / Acquire owner-native trajectory anchors / control 9:** The manifest MUST retain requested-but-not-returned anchors as gaps.
- **INV-613-030 — AL613.03 / Acquire owner-native trajectory anchors / control 10:** Repeated retrieval from identical owner snapshots MUST yield the same anchor set.
- **INV-613-031 — AL613.04 / Classify trajectory event kinds and evidential roles / control 1:** Native event labels and codes MUST be preserved verbatim beside any display classification.
- **INV-613-032 — AL613.04 / Classify trajectory event kinds and evidential roles / control 2:** Occurrence, assertion, acquisition, assessment, test, decision and publication MUST remain distinct event roles.
- **INV-613-033 — AL613.04 / Classify trajectory event kinds and evidential roles / control 3:** Every event-role mapping MUST identify its schema and mapping revision.
- **INV-613-034 — AL613.04 / Classify trajectory event kinds and evidential roles / control 4:** Unrecognized event types MUST be represented as opaque/unmapped events.
- **INV-613-035 — AL613.04 / Classify trajectory event kinds and evidential roles / control 5:** A source event's owner-native state MUST NOT be replaced by AL-613's display role.
- **INV-613-036 — AL613.04 / Classify trajectory event kinds and evidential roles / control 6:** Event-role classification MUST be scoped to the intended trajectory use.
- **INV-613-037 — AL613.04 / Classify trajectory event kinds and evidential roles / control 7:** An event may have multiple roles only when the owner semantics permit it.
- **INV-613-038 — AL613.04 / Classify trajectory event kinds and evidential roles / control 8:** Unknown event role MUST NOT be treated as an event absence.
- **INV-613-039 — AL613.04 / Classify trajectory event kinds and evidential roles / control 9:** A role change MUST be versioned and must not rewrite earlier projections.
- **INV-613-040 — AL613.04 / Classify trajectory event kinds and evidential roles / control 10:** Reviewers MUST be able to recover the exact native event type from the view.
- **INV-613-041 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 1:** Event identity MUST use stable owner-scoped identifiers before content similarity.
- **INV-613-042 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 2:** Same timestamp MUST NOT establish same-event identity.
- **INV-613-043 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 3:** Same payload hash MUST NOT collapse repeated occurrences without owner confirmation.
- **INV-613-044 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 4:** Alternate descriptions MUST retain separate record identities and an explicit relation.
- **INV-613-045 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 5:** Distinct events MUST remain distinct even when they share source, actor and text.
- **INV-613-046 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 6:** Identity decisions MUST include evidence and exact owner revisions.
- **INV-613-047 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 7:** Unresolved duplicate candidates MUST remain visible as an ambiguity set.
- **INV-613-048 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 8:** No event identity decision may mutate the canonical event store.
- **INV-613-049 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 9:** Historical identity maps MUST remain available for replay.
- **INV-613-050 — AL613.05 / Resolve event identity, duplication and alternate descriptions / control 10:** A reviewer MUST be able to reverse a mistaken identity map through a new version.
- **INV-613-051 — AL613.06 / Construct provenance-preserving trajectory links / control 1:** Every trajectory edge MUST preserve relation type, direction, endpoints and source owner.
- **INV-613-052 — AL613.06 / Construct provenance-preserving trajectory links / control 2:** Derivation MUST remain distinct from support, attribution, citation and correlation.
- **INV-613-053 — AL613.06 / Construct provenance-preserving trajectory links / control 3:** A link MUST resolve to exact canonical relation evidence or be marked hypothetical.
- **INV-613-054 — AL613.06 / Construct provenance-preserving trajectory links / control 4:** No edge may be inferred solely from co-occurrence or temporal adjacency.
- **INV-613-055 — AL613.06 / Construct provenance-preserving trajectory links / control 5:** Edge scope and applicable revisions MUST be explicit.
- **INV-613-056 — AL613.06 / Construct provenance-preserving trajectory links / control 6:** Missing endpoint or provenance MUST block a confirmed edge classification.
- **INV-613-057 — AL613.06 / Construct provenance-preserving trajectory links / control 7:** Owner-native relation semantics MUST remain recoverable after projection.
- **INV-613-058 — AL613.06 / Construct provenance-preserving trajectory links / control 8:** Causal relations require canonical causal-owner evidence, not a generic provenance edge.
- **INV-613-059 — AL613.06 / Construct provenance-preserving trajectory links / control 9:** A link correction MUST create a new projection version and preserve the prior link.
- **INV-613-060 — AL613.06 / Construct provenance-preserving trajectory links / control 10:** Independent edge reconstruction MUST use the same pinned owner receipts.
- **INV-613-061 — AL613.07 / Build a partial-order temporal sequence / control 1:** Temporal ordering MUST use explicit event-time evidence, sequence numbers or logical clocks.
- **INV-613-062 — AL613.07 / Build a partial-order temporal sequence / control 2:** A total order MUST NOT be imposed on events supported only by partial ordering.
- **INV-613-063 — AL613.07 / Build a partial-order temporal sequence / control 3:** Clock uncertainty and source precision MUST remain attached to each time assertion.
- **INV-613-064 — AL613.07 / Build a partial-order temporal sequence / control 4:** Incomparable events MUST remain incomparable in the projection.
- **INV-613-065 — AL613.07 / Build a partial-order temporal sequence / control 5:** Temporal cycles MUST be reported as inconsistency, not repaired by arbitrary sorting.
- **INV-613-066 — AL613.07 / Build a partial-order temporal sequence / control 6:** Interval relations MUST preserve their exact temporal semantics and reference system.
- **INV-613-067 — AL613.07 / Build a partial-order temporal sequence / control 7:** Retrieval order MUST NOT be used as event order.
- **INV-613-068 — AL613.07 / Build a partial-order temporal sequence / control 8:** Missing time MUST remain unknown, not be interpolated as fact.
- **INV-613-069 — AL613.07 / Build a partial-order temporal sequence / control 9:** Projection ordering MUST be reproducible from the same time evidence and rules.
- **INV-613-070 — AL613.07 / Build a partial-order temporal sequence / control 10:** Temporal precedence MUST NOT be displayed as causation.
- **INV-613-071 — AL613.08 / Separate occurrence time from knowledge availability / control 1:** Occurrence time MUST be distinct from publication and system acquisition time.
- **INV-613-072 — AL613.08 / Separate occurrence time from knowledge availability / control 2:** Acquisition time MUST be distinct from assessment and decision time.
- **INV-613-073 — AL613.08 / Separate occurrence time from knowledge availability / control 3:** An earlier event described by a later source MUST remain a retrospective report.
- **INV-613-074 — AL613.08 / Separate occurrence time from knowledge availability / control 4:** Information not acquired by cutoff MUST be excluded from system-available knowledge at that cutoff.
- **INV-613-075 — AL613.08 / Separate occurrence time from knowledge availability / control 5:** Publication alone MUST NOT imply the system had access to the source.
- **INV-613-076 — AL613.08 / Separate occurrence time from knowledge availability / control 6:** Record time MUST NOT silently substitute for valid time.
- **INV-613-077 — AL613.08 / Separate occurrence time from knowledge availability / control 7:** Clock uncertainty MUST affect cutoff eligibility when intervals straddle the cutoff.
- **INV-613-078 — AL613.08 / Separate occurrence time from knowledge availability / control 8:** A later correction MUST not rewrite what was available before its acquisition.
- **INV-613-079 — AL613.08 / Separate occurrence time from knowledge availability / control 9:** Every as-of eligibility decision MUST cite the time fields and cutoff rule.
- **INV-613-080 — AL613.08 / Separate occurrence time from knowledge availability / control 10:** A reviewer MUST reproduce the same available/unavailable classification.
- **INV-613-081 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 1:** Every revision node MUST retain its exact proposition snapshot and revision ID.
- **INV-613-082 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 2:** Semantic delta MUST compare entities, relations, quantifiers, units, modality and conditions.
- **INV-613-083 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 3:** Population/domain/time changes MUST be represented as semantic changes, not formatting differences.
- **INV-613-084 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 4:** Text similarity MUST NOT establish same proposition or supersession.
- **INV-613-085 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 5:** Correction, narrowing, broadening and variant creation MUST remain distinct relations.
- **INV-613-086 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 6:** Unknown dimensions MUST be marked unknown rather than assumed unchanged.
- **INV-613-087 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 7:** Old revision evidence MUST NOT be silently inherited by a changed proposition.
- **INV-613-088 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 8:** Revision lineage MUST use canonical owner links or be marked unresolved.
- **INV-613-089 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 9:** Historical proposition snapshots MUST remain retrievable subject to access policy.
- **INV-613-090 — AL613.09 / Reconstruct claim revisions and semantic deltas / control 10:** A revision delta MUST be independently reproducible from pinned before/after snapshots.
- **INV-613-091 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 1:** Publication, acquisition, assessment, qualification, eligibility and actual use MUST be separate evidence stages.
- **INV-613-092 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 2:** An actual-use edge MUST reference the exact assessment or owner receipt that used the evidence.
- **INV-613-093 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 3:** A citation alone MUST NOT establish that evidence influenced a decision.
- **INV-613-094 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 4:** Evidence exclusion and non-use reasons MUST remain visible.
- **INV-613-095 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 5:** AL-520 Result Record and EDG identities MUST remain canonical and version-pinned.
- **INV-613-096 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 6:** Late-arriving evidence MUST not appear as used in an earlier assessment absent owner proof.
- **INV-613-097 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 7:** Evidence scope and dependence metadata MUST travel with the evidence link.
- **INV-613-098 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 8:** Unavailable or inaccessible evidence MUST not be silently omitted from completeness reports.
- **INV-613-099 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 9:** No local evidence aggregation or rescoring may be performed by AL-613.
- **INV-613-100 — AL613.10 / Attach evidence arrivals and evidence-use episodes / control 10:** The evidence-use chain MUST be auditable from source to exact claim assessment.
- **INV-613-101 — AL613.11 / Represent inference and transformation lineage / control 1:** Every derived result MUST identify its producer event or ORIGIN_UNKNOWN state.
- **INV-613-102 — AL613.11 / Represent inference and transformation lineage / control 2:** Input value versions and output value version MUST be pinned.
- **INV-613-103 — AL613.11 / Represent inference and transformation lineage / control 3:** Rule, model, code, environment and configuration versions MUST be retained when available.
- **INV-613-104 — AL613.11 / Represent inference and transformation lineage / control 4:** Missing execution instrumentation MUST reduce replayability classification.
- **INV-613-105 — AL613.11 / Represent inference and transformation lineage / control 5:** A derivation link MUST not be interpreted as causal sufficiency.
- **INV-613-106 — AL613.11 / Represent inference and transformation lineage / control 6:** AL-144 remains authority for execution causal reconstruction and decision explanation.
- **INV-613-107 — AL613.11 / Represent inference and transformation lineage / control 7:** Nondeterministic inputs MUST be captured or explicitly marked unavailable.
- **INV-613-108 — AL613.11 / Represent inference and transformation lineage / control 8:** Inference premises and rule version MUST remain visible for each derived claim.
- **INV-613-109 — AL613.11 / Represent inference and transformation lineage / control 9:** No hidden intermediate step may be invented to make a lineage continuous.
- **INV-613-110 — AL613.11 / Represent inference and transformation lineage / control 10:** Replayability claims MUST be bounded by exact captured inputs and environment.
- **INV-613-111 — AL613.12 / Attach hypothesis formation and discriminating tests / control 1:** Hypothesis proposal time MUST be distinct from test planning and test execution time.
- **INV-613-112 — AL613.12 / Attach hypothesis formation and discriminating tests / control 2:** Predictions recorded before testing MUST be distinguished from retrospective explanations.
- **INV-613-113 — AL613.12 / Attach hypothesis formation and discriminating tests / control 3:** Each test MUST identify the hypothesis revision it was designed to discriminate.
- **INV-613-114 — AL613.12 / Attach hypothesis formation and discriminating tests / control 4:** Unperformed tests MUST remain NOT_PERFORMED, not negative results.
- **INV-613-115 — AL613.12 / Attach hypothesis formation and discriminating tests / control 5:** Failed test execution MUST be distinct from a result that refutes the hypothesis.
- **INV-613-116 — AL613.12 / Attach hypothesis formation and discriminating tests / control 6:** Raw observations and protocol deviations MUST remain owner-linked.
- **INV-613-117 — AL613.12 / Attach hypothesis formation and discriminating tests / control 7:** Alternative hypotheses MUST remain visible alongside the tested hypothesis.
- **INV-613-118 — AL613.12 / Attach hypothesis formation and discriminating tests / control 8:** No post-hoc subgroup pattern may be upgraded to a prospective prediction.
- **INV-613-119 — AL613.12 / Attach hypothesis formation and discriminating tests / control 9:** A test outcome MUST retain population, method, measurement and time scope.
- **INV-613-120 — AL613.12 / Attach hypothesis formation and discriminating tests / control 10:** The trajectory MUST not decide which hypothesis is true.
- **INV-613-121 — AL613.13 / Represent scientific disagreement and uncertainty history / control 1:** AL-611 disagreement records MUST be referenced by exact revision and owner receipt.
- **INV-613-122 — AL613.13 / Represent scientific disagreement and uncertainty history / control 2:** AL-601 uncertainty objects MUST retain native uncertainty categories and scope.
- **INV-613-123 — AL613.13 / Represent scientific disagreement and uncertainty history / control 3:** AL-521 contradiction profiles MUST not be recalculated by AL-613.
- **INV-613-124 — AL613.13 / Represent scientific disagreement and uncertainty history / control 4:** AL-520 synthesis outputs MUST remain owner-authored and version-pinned.
- **INV-613-125 — AL613.13 / Represent scientific disagreement and uncertainty history / control 5:** Unresolved dissent MUST remain visible after a summary is generated.
- **INV-613-126 — AL613.13 / Represent scientific disagreement and uncertainty history / control 6:** Different estimands or populations MUST not be displayed as a direct contradiction without owner classification.
- **INV-613-127 — AL613.13 / Represent scientific disagreement and uncertainty history / control 7:** No majority vote or simple averaging may resolve the disagreement in the trajectory.
- **INV-613-128 — AL613.13 / Represent scientific disagreement and uncertainty history / control 8:** Uncertainty changes MUST be represented as owner events, not inferred from wording.
- **INV-613-129 — AL613.13 / Represent scientific disagreement and uncertainty history / control 9:** A later resolution MUST preserve the earlier unresolved state historically.
- **INV-613-130 — AL613.13 / Represent scientific disagreement and uncertainty history / control 10:** The trajectory MUST explain which uncertainty remains unresolved at the selected cutoff.
- **INV-613-131 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 1:** Every lifecycle annotation MUST identify its owner-native axis and record revision.
- **INV-613-132 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 2:** AL-612 correspondence MUST be pinned to exact source and target schema versions.
- **INV-613-133 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 3:** Claim status, certificate status, memory status and coordination status MUST remain separate lanes.
- **INV-613-134 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 4:** Unmapped lifecycle terms MUST be shown without translation.
- **INV-613-135 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 5:** A mapping relation MUST not authorize a state transition.
- **INV-613-136 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 6:** The trajectory MUST preserve native labels alongside display labels.
- **INV-613-137 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 7:** Current mapping definitions MUST not rewrite historical interpretation without evidence.
- **INV-613-138 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 8:** A status annotation MUST include its scope and valid time where available.
- **INV-613-139 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 9:** AL-613 MUST NOT create a flattened overall lifecycle score.
- **INV-613-140 — AL613.14 / Attach lifecycle transitions without translating away native semantics / control 10:** A reviewer MUST trace each displayed state to canonical owner records.
- **INV-613-141 — AL613.15 / Explain scope changes and applicability boundaries / control 1:** Scope comparisons MUST retain exact before/after population and domain declarations.
- **INV-613-142 — AL613.15 / Explain scope changes and applicability boundaries / control 2:** Conditions and environmental settings MUST remain separate from population scope.
- **INV-613-143 — AL613.15 / Explain scope changes and applicability boundaries / control 3:** Units, measurement definitions and modality changes MUST be preserved explicitly.
- **INV-613-144 — AL613.15 / Explain scope changes and applicability boundaries / control 4:** Temporal applicability intervals MUST be linked to AL-595 owner records.
- **INV-613-145 — AL613.15 / Explain scope changes and applicability boundaries / control 5:** A narrower scope MUST NOT be described as universal confirmation.
- **INV-613-146 — AL613.15 / Explain scope changes and applicability boundaries / control 6:** A broader scope MUST require owner evidence rather than textual generalization.
- **INV-613-147 — AL613.15 / Explain scope changes and applicability boundaries / control 7:** Unspecified scope dimensions MUST remain unresolved.
- **INV-613-148 — AL613.15 / Explain scope changes and applicability boundaries / control 8:** Scope changes MUST link to exact ClaimRevision snapshots.
- **INV-613-149 — AL613.15 / Explain scope changes and applicability boundaries / control 9:** A scope annotation MUST preserve the source owner's qualification decision.
- **INV-613-150 — AL613.15 / Explain scope changes and applicability boundaries / control 10:** Historical applicability MUST be reconstructed only from time-valid scope records.
- **INV-613-151 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 1:** Null result MUST remain distinct from zero effect and from no measurement.
- **INV-613-152 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 2:** Failed execution MUST remain distinct from an executed test with a negative outcome.
- **INV-613-153 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 3:** Inconclusive result MUST retain its declared uncertainty and limitations.
- **INV-613-154 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 4:** Unreported outcome MUST remain distinct from inaccessible record.
- **INV-613-155 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 5:** Detection limits and measurement sensitivity MUST be preserved when supplied.
- **INV-613-156 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 6:** A negative finding MUST remain scoped to its protocol, population and conditions.
- **INV-613-157 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 7:** Absence of evidence MUST NOT be converted to evidence of absence.
- **INV-613-158 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 8:** AL-520/AL-566 result semantics MUST remain canonical.
- **INV-613-159 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 9:** Missingness state MUST not be overwritten by a numeric default.
- **INV-613-160 — AL613.16 / Represent negative, null, failed and inconclusive outcomes / control 10:** The trajectory MUST preserve negative outcomes even when later results are positive.
- **INV-613-161 — AL613.17 / Represent revision triggers and downstream impacts / control 1:** Every revision-impact segment MUST reference an AL-600 case or canonical owner relation.
- **INV-613-162 — AL613.17 / Represent revision triggers and downstream impacts / control 2:** AL-613 MUST not compute dependency closure or revalidation scope.
- **INV-613-163 — AL613.17 / Represent revision triggers and downstream impacts / control 3:** Trigger event and affected claim revision MUST be pinned separately.
- **INV-613-164 — AL613.17 / Represent revision triggers and downstream impacts / control 4:** Owner receipt status MUST remain native and case-specific.
- **INV-613-165 — AL613.17 / Represent revision triggers and downstream impacts / control 5:** A missing AL-600 case MUST not imply absence of downstream impact.
- **INV-613-166 — AL613.17 / Represent revision triggers and downstream impacts / control 6:** Revalidation decisions MUST be linked to the exact request and revision.
- **INV-613-167 — AL613.17 / Represent revision triggers and downstream impacts / control 7:** Impact relationships MUST preserve type, direction and scope.
- **INV-613-168 — AL613.17 / Represent revision triggers and downstream impacts / control 8:** Late owner receipts MUST be represented as later events, not retroactively inserted.
- **INV-613-169 — AL613.17 / Represent revision triggers and downstream impacts / control 9:** No automatic stale-use containment or action authorization may occur.
- **INV-613-170 — AL613.17 / Represent revision triggers and downstream impacts / control 10:** Every displayed impact claim MUST be traceable to AL-600 or canonical owner evidence.
- **INV-613-171 — AL613.18 / Preserve alternative branches and unresolved futures / control 1:** Each alternative branch MUST have a distinct branch identity and origin.
- **INV-613-172 — AL613.18 / Preserve alternative branches and unresolved futures / control 2:** Branch-specific assumptions and evidence dependencies MUST remain attached.
- **INV-613-173 — AL613.18 / Preserve alternative branches and unresolved futures / control 3:** Rejected and superseded branches MUST remain historically queryable.
- **INV-613-174 — AL613.18 / Preserve alternative branches and unresolved futures / control 4:** A newer branch MUST not automatically replace an older branch in all scopes.
- **INV-613-175 — AL613.18 / Preserve alternative branches and unresolved futures / control 5:** Branch merging requires an explicit owner relation and semantic compatibility.
- **INV-613-176 — AL613.18 / Preserve alternative branches and unresolved futures / control 6:** Unresolved branches MUST not be hidden by narrative summarization.
- **INV-613-177 — AL613.18 / Preserve alternative branches and unresolved futures / control 7:** AL-521 and AL-562 dispositions MUST remain canonical.
- **INV-613-178 — AL613.18 / Preserve alternative branches and unresolved futures / control 8:** Branch status MUST be time-bounded and revision-pinned.
- **INV-613-179 — AL613.18 / Preserve alternative branches and unresolved futures / control 9:** No branch may be selected by majority, popularity or recency alone.
- **INV-613-180 — AL613.18 / Preserve alternative branches and unresolved futures / control 10:** A reviewer MUST reconstruct the full branch set from pinned records.
- **INV-613-181 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 1:** An as-of projection MUST pin all owner snapshots and watermarks.
- **INV-613-182 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 2:** Only records available under the declared cutoff semantics may enter the knowledge-available lane.
- **INV-613-183 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 3:** Historical mapping and schema versions MUST be used where required.
- **INV-613-184 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 4:** Later evidence MUST not be back-projected as prior system knowledge.
- **INV-613-185 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 5:** Clock uncertainty MUST be retained when it affects cutoff eligibility.
- **INV-613-186 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 6:** Missing historical snapshots MUST produce a gap, not a guessed state.
- **INV-613-187 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 7:** AL-600 historical case reconstruction MUST be referenced, not duplicated.
- **INV-613-188 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 8:** The same source manifest and projection version MUST reproduce the same as-of view.
- **INV-613-189 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 9:** A present-day owner status MUST not substitute for historical status.
- **INV-613-190 — AL613.19 / Reconstruct a claim trajectory as of a historical cutoff / control 10:** The output MUST disclose coverage and reconstruction uncertainty.
- **INV-613-191 — AL613.20 / Compare two trajectory cutoffs / control 1:** Both cutoff views MUST have independent query and source manifests.
- **INV-613-192 — AL613.20 / Compare two trajectory cutoffs / control 2:** Differences MUST be classified as added, revised, reclassified, unavailable, access-changed or deleted.
- **INV-613-193 — AL613.20 / Compare two trajectory cutoffs / control 3:** Absence from a view MUST not be labeled deletion without a canonical deletion event.
- **INV-613-194 — AL613.20 / Compare two trajectory cutoffs / control 4:** A mapping change MUST be distinguished from a source-record change.
- **INV-613-195 — AL613.20 / Compare two trajectory cutoffs / control 5:** A source correction MUST retain its correction event and affected prior version.
- **INV-613-196 — AL613.20 / Compare two trajectory cutoffs / control 6:** Cutoff comparison MUST preserve changes in system availability separately from world occurrence.
- **INV-613-197 — AL613.20 / Compare two trajectory cutoffs / control 7:** Every reported difference MUST cite its triggering event or retrieval status.
- **INV-613-198 — AL613.20 / Compare two trajectory cutoffs / control 8:** No prior projection may be overwritten by a later comparison.
- **INV-613-199 — AL613.20 / Compare two trajectory cutoffs / control 9:** Projection comparison MUST not itself revise claim state.
- **INV-613-200 — AL613.20 / Compare two trajectory cutoffs / control 10:** Independent comparison from the same manifests MUST reproduce the same diff.
- **INV-613-201 — AL613.21 / Generate evidence-bounded human-readable explanations / control 1:** Every factual clause MUST have one or more exact source node/edge references.
- **INV-613-202 — AL613.21 / Generate evidence-bounded human-readable explanations / control 2:** Each clause MUST be labeled by its epistemic/evidence class.
- **INV-613-203 — AL613.21 / Generate evidence-bounded human-readable explanations / control 3:** Source assertion MUST not be restated as verified fact without owner assessment.
- **INV-613-204 — AL613.21 / Generate evidence-bounded human-readable explanations / control 4:** Projection classification MUST be visibly distinguished from owner decision.
- **INV-613-205 — AL613.21 / Generate evidence-bounded human-readable explanations / control 5:** Inferences MUST include rule, premises, scope and uncertainty.
- **INV-613-206 — AL613.21 / Generate evidence-bounded human-readable explanations / control 6:** Causal wording MUST require canonical causal-owner evidence.
- **INV-613-207 — AL613.21 / Generate evidence-bounded human-readable explanations / control 7:** Contradictory and negative evidence MUST not be omitted for narrative smoothness.
- **INV-613-208 — AL613.21 / Generate evidence-bounded human-readable explanations / control 8:** Scope and time qualifiers MUST accompany claims they constrain.
- **INV-613-209 — AL613.21 / Generate evidence-bounded human-readable explanations / control 9:** Unresolved gaps MUST be included when they materially limit the explanation.
- **INV-613-210 — AL613.21 / Generate evidence-bounded human-readable explanations / control 10:** Human-readable fluency MUST never substitute for traceability.
- **INV-613-211 — AL613.22 / Audit explanation completeness and unsupported statements / control 1:** Every explanation clause MUST resolve to an exact node, edge or declared inference.
- **INV-613-212 — AL613.22 / Audit explanation completeness and unsupported statements / control 2:** The audit MUST test owner authority and exact revision for each clause.
- **INV-613-213 — AL613.22 / Audit explanation completeness and unsupported statements / control 3:** Temporal validity MUST be checked at the requested cutoff.
- **INV-613-214 — AL613.22 / Audit explanation completeness and unsupported statements / control 4:** Mapping version and scope MUST be checked for each cross-owner label.
- **INV-613-215 — AL613.22 / Audit explanation completeness and unsupported statements / control 5:** Unsupported causal verbs MUST be flagged for removal or qualification.
- **INV-613-216 — AL613.22 / Audit explanation completeness and unsupported statements / control 6:** Omitted material counterevidence MUST be reported.
- **INV-613-217 — AL613.22 / Audit explanation completeness and unsupported statements / control 7:** Overbroad generalization MUST be flagged against claim scope.
- **INV-613-218 — AL613.22 / Audit explanation completeness and unsupported statements / control 8:** The audit report MUST preserve both accepted and rejected findings.
- **INV-613-219 — AL613.22 / Audit explanation completeness and unsupported statements / control 9:** No audit pass may be represented as proof of claim truth.
- **INV-613-220 — AL613.22 / Audit explanation completeness and unsupported statements / control 10:** A second reviewer MUST reproduce the clause-to-source trace.
- **INV-613-221 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 1:** Owner unavailable MUST be distinct from record absent and access denied.
- **INV-613-222 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 2:** Corrupt hash/signature MUST be distinct from stale or missing index.
- **INV-613-223 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 3:** Deleted record MUST require canonical deletion evidence.
- **INV-613-224 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 4:** Not assessed MUST be distinct from not reported and not measured.
- **INV-613-225 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 5:** Inconsistent snapshots MUST preserve both owner versions and conflict metadata.
- **INV-613-226 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 6:** No synthetic event may fill a timeline gap.
- **INV-613-227 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 7:** Recovery requests MUST reference the failed retrieval attempt and owner response.
- **INV-613-228 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 8:** Current records MUST not replace unavailable historical snapshots.
- **INV-613-229 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 9:** History integrity findings MUST remain visible in the projection.
- **INV-613-230 — AL613.23 / Handle missing, inaccessible, corrupt and contradictory history / control 10:** A reviewer MUST reproduce each gap classification from receipts and hashes.
- **INV-613-231 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 1:** Access decisions MUST be evaluated under the canonical owner policy.
- **INV-613-232 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 2:** Redaction MUST preserve safe placeholders and reason codes where allowed.
- **INV-613-233 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 3:** Sensitive content MUST not leak through hashes, graph structure or differencing.
- **INV-613-234 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 4:** Memory deletion/retention authority MUST remain with AL-538 and applicable governance.
- **INV-613-235 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 5:** Projection access MUST be bound to user, purpose, scope and policy version.
- **INV-613-236 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 6:** A denied field MUST not be reconstructed from adjacent records without authorization.
- **INV-613-237 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 7:** Derived summaries MUST obey the strictest applicable disclosure constraints.
- **INV-613-238 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 8:** Historical projection access MUST be reevaluated under current retention policy where required.
- **INV-613-239 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 9:** Redaction events MUST be auditable without exposing protected content.
- **INV-613-240 — AL613.24 / Preserve privacy, retention and disclosure boundaries / control 10:** No trajectory view may bypass owner permission or deletion decisions.
- **INV-613-241 — AL613.25 / Version trajectory projections and enable deterministic replay / control 1:** Replay manifest MUST pin query contract, owner anchors, mappings and temporal model.
- **INV-613-242 — AL613.25 / Version trajectory projections and enable deterministic replay / control 2:** Projection schema and algorithm version MUST be included in the manifest.
- **INV-613-243 — AL613.25 / Version trajectory projections and enable deterministic replay / control 3:** All source and output hashes MUST be retained where policy permits.
- **INV-613-244 — AL613.25 / Version trajectory projections and enable deterministic replay / control 4:** Ordering rules MUST preserve partial-order ties and incomparable events.
- **INV-613-245 — AL613.25 / Version trajectory projections and enable deterministic replay / control 5:** Replay MUST not execute original experiments or external actions.
- **INV-613-246 — AL613.25 / Version trajectory projections and enable deterministic replay / control 6:** Missing snapshots MUST produce NON_REPRODUCIBLE or PARTIAL, not fabricated equality.
- **INV-613-247 — AL613.25 / Version trajectory projections and enable deterministic replay / control 7:** Nondeterministic source values MUST remain explicit in replay results.
- **INV-613-248 — AL613.25 / Version trajectory projections and enable deterministic replay / control 8:** A changed projection engine MUST create a new version, not overwrite the old one.
- **INV-613-249 — AL613.25 / Version trajectory projections and enable deterministic replay / control 9:** Independent replay MUST match structure or declare the exact nondeterministic boundary.
- **INV-613-250 — AL613.25 / Version trajectory projections and enable deterministic replay / control 10:** Replay success MUST not be described as proof of source truth.
- **INV-613-251 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 1:** Published projection MUST be immutable by version and carry freshness/coverage labels.
- **INV-613-252 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 2:** Owner corrections MUST create a successor projection linked to the prior version.
- **INV-613-253 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 3:** Retirement from default retrieval MUST preserve historical manifest and access policy.
- **INV-613-254 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 4:** Consumer notifications MUST use existing owner contracts and AL-600 when impact coordination is required.
- **INV-613-255 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 5:** Projection publication MUST not promote or demote canonical claims.
- **INV-613-256 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 6:** Projection retirement MUST not delete canonical memory or source evidence.
- **INV-613-257 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 7:** A stale view MUST be marked stale rather than silently refreshed in place.
- **INV-613-258 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 8:** Mapping drift MUST create a new projection version and preserve the old mapping context.
- **INV-613-259 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 9:** Consumer acknowledgements MUST not be treated as epistemic acceptance.
- **INV-613-260 — AL613.26 / Publish, update and retire trajectory views without mutating knowledge / control 10:** Every publication/retirement event MUST be auditable and non-mutating.

## Read-only projections

### VIEW-613-01 — Resolve the trajectory subject and canonical claim identity

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-02 — Declare trajectory question, purpose and cutoff

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-03 — Acquire owner-native trajectory anchors

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-04 — Classify trajectory event kinds and evidential roles

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-05 — Resolve event identity, duplication and alternate descriptions

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-06 — Construct provenance-preserving trajectory links

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-07 — Build a partial-order temporal sequence

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-08 — Separate occurrence time from knowledge availability

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-09 — Reconstruct claim revisions and semantic deltas

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-10 — Attach evidence arrivals and evidence-use episodes

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-11 — Represent inference and transformation lineage

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-12 — Attach hypothesis formation and discriminating tests

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-13 — Represent scientific disagreement and uncertainty history

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-14 — Attach lifecycle transitions without translating away native semantics

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-15 — Explain scope changes and applicability boundaries

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-16 — Represent negative, null, failed and inconclusive outcomes

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-17 — Represent revision triggers and downstream impacts

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-18 — Preserve alternative branches and unresolved futures

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-19 — Reconstruct a claim trajectory as of a historical cutoff

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-20 — Compare two trajectory cutoffs

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-21 — Generate evidence-bounded human-readable explanations

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-22 — Audit explanation completeness and unsupported statements

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-23 — Handle missing, inaccessible, corrupt and contradictory history

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-24 — Preserve privacy, retention and disclosure boundaries

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-25 — Version trajectory projections and enable deterministic replay

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

### VIEW-613-26 — Publish, update and retire trajectory views without mutating knowledge

**Purpose:** Inspect one bounded segment of a claim-centric trajectory without modifying canonical owner records.

**Fields:** Cognitive Identity; Task ID; query ID; claim ID and exact revision family; proposition snapshot hash; owner anchors and receipts; native record/event IDs; native type/status; actor/agent; schema and mapping versions; typed relation/direction/scope; event/valid/publication/acquisition/assessment/decision/record times; clock uncertainty; provenance/evidence refs; AL-144 execution refs; AL-600 case refs; AL-612 correspondence refs; branch identity; access/retention state; coverage vector; unresolved frontier; projection version/hash; replay manifest.

**Forbidden:** event insertion into canonical stores; owner record mutation; claim promotion/demotion; evidence synthesis; contradiction resolution; causal inference from time order; memory deletion/retention override; certificate change; action authorization; external replay.

## Projection semantics

Views are projections over canonical owner records and their receipts. They do not form a new graph authority or event ledger. The 260 invariants are documentary requirements, not proof of runtime enforcement.
