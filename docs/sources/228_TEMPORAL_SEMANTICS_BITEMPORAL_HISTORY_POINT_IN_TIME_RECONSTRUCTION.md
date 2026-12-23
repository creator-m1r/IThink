# Research 228 — Temporal Semantics, Bitemporal History and Point-in-Time Knowledge Reconstruction

**Scope:** distinct temporal roles, interval topology, provenance chronology, clock uncertainty, bitemporal history, belief revision over changing evidence and reproducible point-in-time reconstruction.

**Architectural use:** AL-AR04-636. This dossier is a focused assurance supplement. Existing AL-443, AL-521, AL-538 and AL-600 remain the canonical architecture specifications for belief revision, contradiction handling, memory lifecycle and revision coordination.

**Evidence classification:** W3C/ISO/IETF specifications, peer-reviewed conference work, a 2026 systematic review and foundational temporal-reasoning/database research are distinguished. A vocabulary or standard provides representational tools; it does not prove that an implementation uses them correctly.

## 1. W3C Time Ontology in OWL (OWL-Time)

**Source:** W3C Candidate Recommendation 2020; editor's draft 9 December 2026. https://www.w3.org/TR/owl-time/ ; https://w3c.github.io/sdw-time/

OWL-Time represents temporal entities as instants and intervals and provides temporal positions, durations and qualitative interval relations. It builds on Allen's interval algebra and distinguishes relations such as before, meets, overlaps, starts, during, finishes and equals. The current editor's draft broadens support for temporal reference systems, including alternative calendars and ordinal/continuous temporal positions.

**AL-636 consequence:** interval comparison needs explicit endpoint, granularity and temporal-reference semantics. A scalar timestamp alone is insufficient to express every interval relation or non-Gregorian temporal position.

**Limitations:** OWL-Time is a vocabulary/ontology, not a complete clock synchronization, bitemporal storage or truth-maintenance implementation. The 2026 document is an editor's draft; the published W3C Recommendation/CR line should be cited separately from draft extensions.

## 2. W3C PROV-DM: The PROV Data Model

**Source:** W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-dm/

PROV-DM models provenance through entities, activities, agents, derivations, bundles, specialization and collections. Its model includes times when entities are generated or used and when activities start or end. The specification also defines invalidation and companion constraints for detecting temporally incoherent provenance descriptions.

**AL-636 consequence:** source publication, observation, generation, use, derivation and invalidation events must remain attached to their correct provenance roles. Chronology checks should inspect source identities and activity/entity relations, not compare untyped timestamp strings.

**Limitations:** PROV-DM is domain-agnostic and intentionally extensible. It does not determine the truth of a claim or guarantee clock synchronization.

## 3. ISO 8601-1:2019 — Date and time representations

**Source:** ISO 8601-1:2019, reviewed and confirmed current in 2024. https://www.iso.org/standard/70907.html

The standard specifies character-string representations for Gregorian-calendar dates, 24-hour times, combined date-times and UTC-related times/time shifts. ISO notes that non-Gregorian calendar dates and non-24-hour time representations are outside this part's scope.

**AL-636 consequence:** an interchange representation must be unambiguous and preserve its offset/time-scale context. A normalized Gregorian/UTC representation must not erase the identity of a source calendar that ISO 8601-1 does not represent.

**Limitations:** ISO 8601 specifies representations, not clock accuracy, event-time semantics, valid-time semantics or the meaning of a timestamp field in an application.

## 4. RFC 5905 — Network Time Protocol Version 4

**Source:** D. Mills et al., IETF RFC 5905, Standards Track, June 2010. https://www.rfc-editor.org/rfc/rfc5905

NTPv4 defines clock-offset, delay, dispersion and jitter statistics. The RFC describes root delay and root dispersion as contributors to synchronization distance, providing applications with measures of clock synchronization performance and uncertainty. Authentication of a time source does not, by itself, prove that the time value is correct.

**AL-636 consequence:** timestamp formatting precision is not clock accuracy. Strict ordering between events requires clock comparability and uncertainty bounds; where uncertainty overlaps, the order may be indeterminate.

**Limitations:** RFC 5905 specifies NTPv4 protocol and algorithms. It is not a guarantee that a given host is synchronized, that a source is trustworthy, or that all clocks in a distributed system share a bounded error.

## 5. Comprehensive insights into bitemporal databases: a PRISMA-guided systematic literature review

**Source:** Gokul Neelamegam, Jagdev Bhogal, Parnia Samimi, Omer Ozturkoglu et al. (2026), *Discover Computing*, 8, 71–96. https://doi.org/10.1007/s42488-026-00162-x

The review describes bitemporal databases as representing two distinct dimensions: valid time, when a fact is true in the modeled reality, and transaction time, when the fact is present in the database. It reviews how maintaining both dimensions supports historical traceability and retrospective/prospective changes.

**AL-636 consequence:** the architecture must preserve separate as-of-world and as-known-by-system queries. A fact can have an earlier valid-time interval while being recorded or accepted later; a later correction must not be backdated into the system's earlier knowledge history.

**Limitations:** this is a systematic review of bitemporal database literature, not an IThink implementation design. Temporal semantics, schema constraints, retention and query correctness remain application-specific.

## 6. Belief Revision: The Adaptability of Large Language Models Reasoning (Belief-R)

**Source:** Bryan Wilie, Samuel Cahyawijaya, Etsuko Ishii, Junxian He and Pascale Fung (2024), EMNLP 2024, pp. 10480–10496. https://doi.org/10.18653/v1/2024.emnlp-main.586 ; https://aclanthology.org/2024.emnlp-main.586/

Belief-R evaluates whether language models revise or maintain prior conclusions after sequentially receiving new premises. The authors report difficulty in both updating beliefs when warranted and maintaining beliefs when the new information does not warrant revision, demonstrating a trade-off between belief update and belief maintenance.

**AL-636 consequence:** historical reconstruction must preserve the evidence sequence and the information available at each stage. A later source cannot be treated as if it was available to the system before its receipt; conversely, new evidence does not automatically justify changing every earlier belief.

**Limitations:** the benchmark tests defined textual reasoning tasks and evaluated language models. It does not prove general temporal reasoning or validate IThink's revision behavior.

## 7. On Definite Iterated Belief Revision with Belief Algebras

**Source:** Hua Meng, Zhiguo Long, Michael Sioutis and Zhengchun Zhou (2025), IJCAI 2025, pp. 4588–4596. https://doi.org/10.24963/ijcai.2025/511

The paper studies iterated belief revision and proposes a belief-algebra framework with additional postulates intended to determine a unique revision result for a given belief state and new evidence. It includes a formal algorithm and theoretical properties.

**AL-636 consequence:** when a system claims deterministic revision, its result must be tied to the exact prior state, evidence, semantics and policy version. Temporal audit must not assume that merely recording an update event makes a revision deterministic or reproducible.

**Limitations:** the paper formalizes a particular belief-revision framework. AL-636 does not import it as a new operator or claim its assumptions fit every IThink knowledge domain.

## 8. Context-Based Belief Revision

**Source:** Nicolas Schwind (2025), Proceedings of the 22nd International Conference on Principles of Knowledge Representation and Reasoning, Main Track. https://proceedings.kr.org/2025/52/kr2025-0052-schwind.pdf

The paper proposes context-based belief revision as a generalization of credibility-limited revision. It relaxes a constraint on the credibility of consequences and provides an axiomatic framework, subclasses and representation results.

**AL-636 consequence:** revision admissibility can depend on context and support structure. Temporal context is one dimension of that scope; an assertion outside the relevant interval or branch must not be treated as a direct contradiction or as a universal override.

**Limitations:** this is a formal framework with specific assumptions. It does not define a universal credibility policy or determine factual truth.

## 9. Maintaining Knowledge about Temporal Intervals

**Source:** James F. Allen (1983), *Communications of the ACM*, 26(11), 832–843. https://doi.org/10.1145/182.358434

Allen's interval algebra introduces thirteen basic qualitative relations between intervals. It provides a way to reason about temporal ordering and overlap without reducing every temporal relationship to point timestamps.

**AL-636 consequence:** temporal comparison should retain interval relations and endpoint witnesses. A single scalar ordering cannot represent all relations between intervals.

**Limitations:** the algebra is a qualitative interval-relation framework; it does not supply uncertain clock measurement, calendar conversion or application-specific validity semantics.

## 10. Temporal and Real-Time Databases: A Survey

**Source:** Gultekin Özsoyoğlu and Richard T. Snodgrass (1995), *IEEE Transactions on Knowledge and Data Engineering*, 7(4), 513–532. https://www2.cs.arizona.edu/~rts/pubs/TKDEAug95.pdf

This foundational survey distinguishes valid time, transaction time, temporal data models and temporal query languages. It discusses how database histories can represent changes in modeled reality and changes in stored database state as separate temporal dimensions.

**AL-636 consequence:** a snapshot-only view cannot answer every historical question. Point-in-time reconstruction needs an explicit query model and must declare which temporal dimension is being queried.

**Limitations:** the survey is foundational and predates many modern distributed systems and database implementations. It is used for conceptual grounding, not as a current implementation prescription.

## Synthesis for AL-636

The sources support the following bounded assurance requirements:

- Preserve temporal roles rather than treating every date-time value as the same kind of timestamp.
- Preserve both interval semantics and source precision; do not infer overlap or strict ordering without evidence.
- Distinguish timestamp representation precision from clock accuracy and synchronization uncertainty.
- Keep event, observation, publication, receipt, record/transaction and epistemic revision times separate.
- Reconstruct both the world state at a selected valid time and the system's knowledge at a separate record/epistemic cutoff.
- Preserve the original time of a correction's arrival even when it changes the interpretation of an earlier world interval.
- Treat belief revision as a sequential evidence-sensitive operation; neither update nor maintenance should be automatic solely because new information arrived.
- Keep forecasts, plans, intentions and hypothetical branches separate from observations.
- Use W3C/ISO/IETF standards as semantic and representational references, not as evidence of runtime conformance.

**Relationship to existing research:** Research 188 remains the broader knowledge-revision coordination reference; Research 200 covers W3C lifecycle standards; Research 31 and AL-443 cover belief revision; Research 109 and AL-521 cover contradiction semantics; AL-538 covers memory lifecycle; AL-600 covers cross-owner revision coordination. Research 228 narrows attention to temporal-role fidelity and reproducible as-of reconstruction.
