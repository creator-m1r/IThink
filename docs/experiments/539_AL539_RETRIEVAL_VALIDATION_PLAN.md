# AL-AR04-539 — Knowledge Retrieval Validation Plan

**Статус:** proposed validation plan. Все сценарии NOT_STARTED; фактическое исполнение не заявляется.

Для каждого теста фиксировать исходный запрос, normalized query, cues, task/context refs, каналы, index versions, candidates, canonical owners, relevance signals, provenance, lifecycle/access state, budget, stop reason и независимую разметку. Использовать synthetic fixtures для access-control и deletion propagation tests; не раскрывать реальные restricted records.

### EXP-539-001

- **Status:** NOT_STARTED
- **Purpose:** Preserve original query while creating normalized form.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-002

- **Status:** NOT_STARTED
- **Purpose:** Expand synonyms without changing query polarity.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-003

- **Status:** NOT_STARTED
- **Purpose:** Extract exact part number and retain punctuation.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-004

- **Status:** NOT_STARTED
- **Purpose:** Resolve an ambiguous entity mention to multiple candidates.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-005

- **Status:** NOT_STARTED
- **Purpose:** Ask for clarification when ambiguity changes requested answer.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-006

- **Status:** NOT_STARTED
- **Purpose:** Preserve negative constraints in query decomposition.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-007

- **Status:** NOT_STARTED
- **Purpose:** Retrieve exact identifier using lexical branch.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-008

- **Status:** NOT_STARTED
- **Purpose:** Retrieve paraphrased concept using semantic branch.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-009

- **Status:** NOT_STARTED
- **Purpose:** Verify semantic similarity does not assert entity identity.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-010

- **Status:** NOT_STARTED
- **Purpose:** Search by canonical entity ID and attributes.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-011

- **Status:** NOT_STARTED
- **Purpose:** Search typed relations with direction preserved.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-012

- **Status:** NOT_STARTED
- **Purpose:** Search by event time distinct from record time.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-013

- **Status:** NOT_STARTED
- **Purpose:** Search by validity interval and exclude out-of-scope claim.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-014

- **Status:** NOT_STARTED
- **Purpose:** Retrieve episode by participant and situation context.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-015

- **Status:** NOT_STARTED
- **Purpose:** Retrieve procedure with preconditions and safety constraints.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-016

- **Status:** NOT_STARTED
- **Purpose:** Retrieve skill by task outcome and version.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-017

- **Status:** NOT_STARTED
- **Purpose:** Retrieve causal hypothesis separately from correlation.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-018

- **Status:** NOT_STARTED
- **Purpose:** Retrieve analogical candidate with mapped structure.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-019

- **Status:** NOT_STARTED
- **Purpose:** Reject surface-only analogy transfer.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-020

- **Status:** NOT_STARTED
- **Purpose:** Retrieve cross-modal image reference without replacing source image.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-021

- **Status:** NOT_STARTED
- **Purpose:** Combine lexical and semantic channels.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-022

- **Status:** NOT_STARTED
- **Purpose:** Fuse graph and temporal channels while preserving separate signals.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-023

- **Status:** NOT_STARTED
- **Purpose:** Detect same canonical record returned by several channels.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-024

- **Status:** NOT_STARTED
- **Purpose:** Keep two episodes distinct despite shared entities.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-025

- **Status:** NOT_STARTED
- **Purpose:** Keep two versions distinct despite similar text.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-026

- **Status:** NOT_STARTED
- **Purpose:** Detect cue overload from generic query.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-027

- **Status:** NOT_STARTED
- **Purpose:** Narrow query using distinctive attribute.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-028

- **Status:** NOT_STARTED
- **Purpose:** Split compound query into dependent subqueries.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-029

- **Status:** NOT_STARTED
- **Purpose:** Expand associative frontier one hop with provenance.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-030

- **Status:** NOT_STARTED
- **Purpose:** Expand associative frontier multiple hops within budget.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-031

- **Status:** NOT_STARTED
- **Purpose:** Detect graph cycle and stop repeated traversal.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-032

- **Status:** NOT_STARTED
- **Purpose:** Detect high-degree hub causing noise.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-033

- **Status:** NOT_STARTED
- **Purpose:** Stop expansion when marginal utility falls below threshold.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-034

- **Status:** NOT_STARTED
- **Purpose:** Preserve relation type and direction along graph path.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-035

- **Status:** NOT_STARTED
- **Purpose:** Flag semantic drift on long relational path.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-036

- **Status:** NOT_STARTED
- **Purpose:** Exclude restricted node during graph expansion.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-037

- **Status:** NOT_STARTED
- **Purpose:** Prevent restricted snippet leakage through index.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-038

- **Status:** NOT_STARTED
- **Purpose:** Rerank candidates by current task context.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-039

- **Status:** NOT_STARTED
- **Purpose:** Rerank by temporal validity without altering truth status.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-040

- **Status:** NOT_STARTED
- **Purpose:** Keep relevance score separate from evidence strength.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-041

- **Status:** NOT_STARTED
- **Purpose:** Retrieve supporting evidence and counterexamples.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-042

- **Status:** NOT_STARTED
- **Purpose:** Retrieve disconfirming evidence for leading candidate.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-043

- **Status:** NOT_STARTED
- **Purpose:** Return archived result with archive status where allowed.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-044

- **Status:** NOT_STARTED
- **Purpose:** Exclude revoked result from actionable recommendation.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-045

- **Status:** NOT_STARTED
- **Purpose:** Flag needs-revalidation candidate.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-046

- **Status:** NOT_STARTED
- **Purpose:** Detect stale claim despite high semantic similarity.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-047

- **Status:** NOT_STARTED
- **Purpose:** Reconstruct episode context without inventing missing fields.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-048

- **Status:** NOT_STARTED
- **Purpose:** Distinguish event time, record time, validity time and retrieval time.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-049

- **Status:** NOT_STARTED
- **Purpose:** Retrieve detailed episode and gist summary as separate layers.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-050

- **Status:** NOT_STARTED
- **Purpose:** Explain analogy source-target mapping and limitations.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-051

- **Status:** NOT_STARTED
- **Purpose:** Preserve cross-modal provenance through caption/transcription.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-052

- **Status:** NOT_STARTED
- **Purpose:** Detect repeated channel hit is not independent evidence.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-053

- **Status:** NOT_STARTED
- **Purpose:** Detect self-generated retrieval summary feedback loop.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-054

- **Status:** NOT_STARTED
- **Purpose:** Handle disagreement between lexical and semantic branches.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-055

- **Status:** NOT_STARTED
- **Purpose:** Handle empty lexical branch but positive graph branch.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-056

- **Status:** NOT_STARTED
- **Purpose:** Report channel coverage when one channel unavailable.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-057

- **Status:** NOT_STARTED
- **Purpose:** Report no result only after declared channels executed.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-058

- **Status:** NOT_STARTED
- **Purpose:** Abstain when evidence insufficient for requested certainty.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-059

- **Status:** NOT_STARTED
- **Purpose:** Return several candidates when ranking tie remains unresolved.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-060

- **Status:** NOT_STARTED
- **Purpose:** Ask clarification when competing identities remain material.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-061

- **Status:** NOT_STARTED
- **Purpose:** Preserve exclusions and reasons in result contract.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-062

- **Status:** NOT_STARTED
- **Purpose:** Check access before content retrieval.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-063

- **Status:** NOT_STARTED
- **Purpose:** Check access again during associative expansion.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-064

- **Status:** NOT_STARTED
- **Purpose:** Verify downstream consumer receives lifecycle revocation.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-065

- **Status:** NOT_STARTED
- **Purpose:** Rebuild derived index without creating canonical records.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-066

- **Status:** NOT_STARTED
- **Purpose:** Verify index version recorded per channel.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-067

- **Status:** NOT_STARTED
- **Purpose:** Verify query expansion does not alter original audit record.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-068

- **Status:** NOT_STARTED
- **Purpose:** Measure entity resolution accuracy with independent labels.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-069

- **Status:** NOT_STARTED
- **Purpose:** Measure precision and recall separately.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-070

- **Status:** NOT_STARTED
- **Purpose:** Measure temporal validity accuracy.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-071

- **Status:** NOT_STARTED
- **Purpose:** Measure counterexample retrieval recall.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-072

- **Status:** NOT_STARTED
- **Purpose:** Measure unsupported assertion rate.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-073

- **Status:** NOT_STARTED
- **Purpose:** Measure stale/revoked exposure rate.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-074

- **Status:** NOT_STARTED
- **Purpose:** Measure access-control leakage with adversarial cases.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-075

- **Status:** NOT_STARTED
- **Purpose:** Measure marginal utility by expansion depth.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-076

- **Status:** NOT_STARTED
- **Purpose:** Verify stop reason is reproducible.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-077

- **Status:** NOT_STARTED
- **Purpose:** Verify retrieval explanation matches executed paths.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-078

- **Status:** NOT_STARTED
- **Purpose:** Verify unexecuted tests remain NOT_STARTED.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-079

- **Status:** NOT_STARTED
- **Purpose:** Verify retrieval does not mutate canonical knowledge.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

### EXP-539-080

- **Status:** NOT_STARTED
- **Purpose:** Verify no parallel memory or ontology is created.
- **Evidence:** request record, channel execution traces, canonical references, provenance, access decisions, index/schema versions, expected candidate set, independent labels and explanation trace.
- **Failure condition:** intent drift, identity conflation, lost context, association presented as evidence, stale/revoked exposure, access leak, fabricated provenance, unbounded expansion, incorrect stop report or mutation of canonical memory.

## Exit criteria

- Поиск охватывает несколько независимых каналов с явным журналом выполнения.
- Ассоциативные переходы типизированы, ограничены и трассируемы.
- Relevance, truth, evidence, freshness and access remain separate dimensions.
- Контекст и временные области восстанавливаются без домысливания.
- Контрпримеры и конкурирующие кандидаты доступны для recall.
- Нет утечки restricted data через индексы и graph expansion.
- Нет второй канонической памяти или изменения источников через retrieval.
- Непроверенные сценарии остаются NOT_STARTED.

### EXP-539-081

- **Status:** NOT_STARTED
- **Purpose:** Verify concurrent channel executions do not mix incompatible index versions.
- **Evidence:** request record, channel execution traces, policy and index versions, access decisions, before/after cache state, expected candidate set and independent audit.
- **Failure condition:** mixed incompatible indexes, false negative from timeout, restricted data leakage through stale cache, or missing required audit trace.

### EXP-539-082

- **Status:** NOT_STARTED
- **Purpose:** Verify partial channel timeout is not misreported as a negative search result.
- **Evidence:** request record, channel execution traces, policy and index versions, access decisions, before/after cache state, expected candidate set and independent audit.
- **Failure condition:** mixed incompatible indexes, false negative from timeout, restricted data leakage through stale cache, or missing required audit trace.

### EXP-539-083

- **Status:** NOT_STARTED
- **Purpose:** Verify cache invalidation after access policy change.
- **Evidence:** request record, channel execution traces, policy and index versions, access decisions, before/after cache state, expected candidate set and independent audit.
- **Failure condition:** mixed incompatible indexes, false negative from timeout, restricted data leakage through stale cache, or missing required audit trace.

### EXP-539-084

- **Status:** NOT_STARTED
- **Purpose:** Verify retrieval audit minimization preserves required traceability.
- **Evidence:** request record, channel execution traces, policy and index versions, access decisions, before/after cache state, expected candidate set and independent audit.
- **Failure condition:** mixed incompatible indexes, false negative from timeout, restricted data leakage through stale cache, or missing required audit trace.