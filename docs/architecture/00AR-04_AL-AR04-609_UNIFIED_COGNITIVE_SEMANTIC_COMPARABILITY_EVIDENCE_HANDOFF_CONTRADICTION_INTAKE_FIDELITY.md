# AL-AR04-609 — Unified Cognitive Semantic Comparability Evidence Handoff and Contradiction-Intake Fidelity

**Identifier:** AL-AR04-609 / AL-609.  
**Parent:** AL-AR04-608 (stacked Draft PR #375).  
**Maturity:** L1 documentary architecture and owner-to-owner interface contract; no runtime, schema migration or empirical validation is implemented or claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Purpose and exact integration gap

The repository already has a mature contradiction owner. AL-521 owns contradiction episodes, normalized assertion envelopes, comparison normalization, context compatibility analysis, inconsistency localization, consequence containment, reconciliation investigation and versioned resolution dossiers. AL-521 already states that semantic interpretation and context must align before formal contradiction is confirmed.

AL-597 owns semantic interpretation, lexical senses, composition, discourse/reference, modality and meaning-preserving interpretation. AL-608 coordinates semantic revision continuity and downstream consumer revalidation. AL-601 preserves uncertainty semantics across representations. AL-607 audits source-span attribution and derivation lineage. AL-050/182/183 own canonical evidence provenance. AL-512 owns claim/evidence qualification. These authorities MUST remain unchanged.

The remaining integration risk is not a missing contradiction detector. It is the **fidelity of the semantic evidence and interpretation context delivered to AL-521**. If the handoff loses a sense revision, quote attribution, predicate scope, ontology version, temporal modality, measurement definition, uncertainty type or derivation lineage, AL-521 may receive a superficially complete assertion while a material comparison dimension has been erased.

AL-609 defines a narrow producer-to-consumer handoff contract: carry owner-authenticated semantic interpretation references, context coverage, source attribution, uncertainty and provenance into AL-521's existing normalized assertion envelope; validate only whether the handoff is structurally ready for AL-521 owner analysis; preserve AL-521's own acceptance, rejection and contradiction decisions.

**Central rule:** AL-609 transports and audits the exact meaning-bearing inputs and their limitations. It MUST NOT decide whether assertions are comparable, contradictory, compatible, true, resolved or suitable for belief revision. Those decisions remain with AL-521 and its canonical owners.

## 2. Explicit non-duplication and owner boundaries

- **AL-597 / 00G / 00R:** semantic interpretation, lexical and compositional meaning, discourse, reference, modality, semantic frames, candidate readings and interpretation revisions.
- **AL-608:** semantic interpretation revision continuity, exact old/new pins and downstream consumer continuity; AL-609 carries its receipts but does not rebuild its consumer manifest.
- **AL-521:** sole owner of contradiction episodes, normalized assertion envelope (NAE), comparability analysis, contextual reconciliation, contradiction classification, inconsistency containment and resolution dossier.
- **AL-601:** uncertainty representation and cross-representation preservation; AL-609 carries exact uncertainty references and preservation receipts.
- **AL-602:** verification result semantics and cross-owner assurance receipts.
- **AL-607:** source-span attribution, quotation fidelity and derivation-lineage audit.
- **AL-050 / AL-182 / AL-183:** canonical provenance/evidence records and lifecycle.
- **AL-512:** source/claim/evidence qualification and reality correspondence.
- **AL-595:** temporal interpretation contracts.
- **AL-209:** representation correspondence and measurement/unit mapping.
- **00T-9:** concept identity, definitions and lifecycle.
- **00T-10 / AL-596:** perceptual grounding and observations.
- **AL-113 / 00T-5:** one canonical World Model.
- **AL-600:** broad revision and dependency-impact coordination.
- **AL-435:** epistemic claim identity and status.

AL-609 owns only the **semantic comparability evidence handoff envelope, field mapping to AL-521's existing NAE, input-readiness audit, receipt integrity and historical reconstruction of the handoff**. It does not create a second NAE, claim registry, contradiction episode store, semantic resolver, ontology mapper, evidence/provenance graph, uncertainty model, memory, World Model, reconciliation engine or truth authority.

## 3. Handoff contract

The handoff is a versioned transport/audit package, not a canonical semantic record. It contains references and explicit coverage statements:

- **HandoffHeader:** handoff_id, Cognitive Identity, Task ID, Working State version, producer owner/revision, requested AL-521 scope, policy version, idempotency key, package revision and state.
- **SourceAssertionAttachment:** source-native assertion reference, exact span/segment, original representation, author/speaker, quotation/reporting status, source revision and AL-607 attribution receipt.
- **InterpretationPin:** AL-597 interpretation ID/revision, chosen reading, material alternatives, predicate/frame revision, operator scope, lexical/sense/concept/referent mappings and context snapshot.
- **RevisionContinuityAttachment:** AL-608 case ID/revision, prior/new interpretation pins, affected-consumer references, owner dispositions and unresolved frontier; NOT_APPLICABLE for first interpretation where no revision case exists.
- **ContextCoverageMatrix:** semantic definition, domain, terminology, ontology, discourse, speaker, audience, temporal, modal, spatial, system, measurement, population, assumptions and applicability dimensions with VALUE/UNKNOWN/NOT_APPLICABLE/UNBOUNDED/INCOMPATIBLE and rationale.
- **ResourceManifest:** exact lexicon, terminology, ontology, classification scheme, model and mapping resource IDs/versions.
- **UncertaintyAttachment:** AL-601 uncertainty IDs/revisions, native representation, conditioning, missingness and transformation-preservation receipt.
- **ProvenanceAttachment:** source, activity, agent, generation, usage, derivation and transformation references with lineage completeness state.
- **NAEProjection:** read-only field mapping into the AL-521 NAE version accepted by its owner; this is not a second assertion schema.
- **IntakeReceipt:** AL-521 owner identity, accepted NAE revision, accepted/partial/rejected/quarantined status, exact handoff package revision, limitations and receipt provenance.
- **HandoffDossier:** all pins, mappings, context coverage, unresolved fields, transport states, owner receipt and replay evidence.

No field not declared by AL-521's current owner-approved NAE may be invented. If an exact field mapping is unavailable, the package remains BLOCKED_FOR_SCHEMA_ALIGNMENT.

## 4. State model and non-equivalence

Handoff states: CREATED, PRODUCER_PINNED, SOURCE_BOUND, INTERPRETATION_BOUND, CONTEXT_ASSEMBLED, PROVENANCE_ASSEMBLED, UNCERTAINTY_ASSEMBLED, PROJECTION_READY, SUBMITTED, DELIVERED, ACKNOWLEDGED, ACCEPTED, PARTIALLY_ACCEPTED, REJECTED, QUARANTINED, BLOCKED, ACCESS_LIMITED, SUPERSEDED, REOPENED and CLOSED.

The following are distinct:
- request created;
- transport attempted;
- delivered to consumer;
- delivery acknowledged;
- AL-521 schema/intake validation passed;
- AL-521 accepted the exact package;
- AL-521 opened or updated a contradiction episode;
- AL-521 resolved a contradiction;
- a canonical epistemic owner revised a claim.

AL-609 can observe only the handoff and receipt states. It cannot infer later states from earlier ones. In particular, accepted handoff is not a contradiction finding; contradiction finding is not truth adjudication; resolution is not an AL-609 decision.

## 5. Twenty-four detailed procedures

### AL609.01 — Open semantic handoff envelope

**Purpose:** Create one bounded handoff for a specific AL-597 interpretation output or AL-608 revision-continuity case to AL-521.

**Inputs:** Cognitive Identity, Task ID, Working State version, producer receipt, requested AL-521 intake scope, idempotency key.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Handoff ID, producer identity and immutable request fingerprint.

**Failure and recovery:** Missing producer receipt or mutable alias blocks intake.

**Verification obligation:** Retry identical payload and verify idempotency; alter scope and require conflict.

### AL609.02 — Resolve producer and consumer authorities

**Purpose:** Verify AL-597 owns semantic interpretation, AL-608 owns revision continuity coordination, and AL-521 owns contradiction episodes and comparability analysis.

**Inputs:** Owner registry references, exact interface revisions and authority receipts.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Read-only owner map and interface contract versions.

**Failure and recovery:** Unknown or conflicting ownership remains OWNER_UNRESOLVED.

**Verification obligation:** Attempt to expose contradiction-classification or semantic mutation operations and verify absence.

### AL609.03 — Pin producer interpretation revision

**Purpose:** Bind every semantic interpretation reference to its exact AL-597 revision and owner receipt.

**Inputs:** Interpretation ID/revision, source spans, chosen and alternative readings, semantic frame, context version.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Immutable interpretation pin.

**Failure and recovery:** Missing revision or only mutable concept label blocks complete handoff.

**Verification obligation:** Replace producer revision while retaining ID and verify stale pin rejection.

### AL609.04 — Pin AL-608 continuity evidence

**Purpose:** When interpretation has been revised, carry AL-608 old/new pins, affected-consumer map, dispositions and unresolved frontier without recreating that map.

**Inputs:** AL-608 case ID/revision, prior/new semantic pins, consumer manifest, owner receipts and open items.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Revision-continuity attachment or explicit NOT_APPLICABLE.

**Failure and recovery:** No AL-608 case is invented for first-time interpretation; incomplete case remains partial.

**Verification obligation:** Test initial interpretation versus revised interpretation and preserve distinct states.

### AL609.05 — Preserve source-native assertion

**Purpose:** Carry exact original assertion/source wording and structural references without rewriting it into AL-521's normalized assertion envelope.

**Inputs:** Source span, speaker/author attribution, quoted/reporting status, native representation and version.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Source-native assertion attachment.

**Failure and recovery:** Lossy or absent source reference prevents full fidelity and remains SOURCE_INCOMPLETE.

**Verification obligation:** Round-trip source wording and verify no paraphrase substituted for original.

### AL609.06 — Bind lexical and concept identity references

**Purpose:** Carry distinct lexical form, lexeme, sense, concept, discourse referent and grounded entity IDs with owner/version references.

**Inputs:** AL-597 mapping graph, 00T-9 concept versions, 00T-10 grounding references and AL-113 World Model pins.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Typed identity-reference set.

**Failure and recovery:** Unresolved or many-to-many mappings remain explicit; no identifier collapse.

**Verification obligation:** Use same label for two senses and one sense across two labels.

### AL609.07 — Bind predicate and semantic-frame interpretation

**Purpose:** Preserve predicate sense, argument roles, operator scope and semantic-frame revision used to interpret each assertion.

**Inputs:** Predicate and frame IDs/versions, role mapping, syntactic scope, negation, quantifier, tense, aspect, evidentiality and modality.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Predicate interpretation attachment.

**Failure and recovery:** Unresolved parse or scope ambiguity is retained as alternatives, not selected by the handoff.

**Verification obligation:** Test negation and quantifier scope alternatives.

### AL609.08 — Bind domain and terminology resources

**Purpose:** Record exact terminology, ontology, lexicon, classification scheme and mapping versions relevant to interpretation.

**Inputs:** Resource IDs/versions, language/script, scheme IDs, relation types, source receipts and applicable domain.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Versioned resource manifest.

**Failure and recovery:** Unversioned resource stays RESOURCE_VERSION_UNKNOWN.

**Verification obligation:** Update terminology edition and verify distinct resource identity.

### AL609.09 — Bind discourse and pragmatic context

**Purpose:** Preserve speaker, addressee, dialogue antecedents, quotation, reported speech, presupposition and pragmatic assumptions that affect meaning.

**Inputs:** Discourse graph refs, AL-605 move refs if present, attribution, task and audience context.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Discourse-context attachment with coverage limits.

**Failure and recovery:** Missing antecedents or privacy-restricted context are explicit unknowns.

**Verification obligation:** Remove antecedent and verify context completeness changes.

### AL609.10 — Bind temporal and modal scope

**Purpose:** Preserve valid time, utterance time, transaction time, event time, forecast horizon and actual/planned/hypothetical/normative modality separately.

**Inputs:** AL-595 temporal references, AL-597 interpretation, modality owner receipts and temporal scope.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Typed time/modality attachment.

**Failure and recovery:** Unknown or incommensurable temporal fields are not coerced into one timestamp.

**Verification obligation:** Compare historical claim with present-state claim and planned event with actual event.

### AL609.11 — Bind quantitative and measurement semantics

**Purpose:** Carry measurement definition, unit, dimension, reference frame, instrument, calibration and uncertainty references without converting them.

**Inputs:** Measurement owner receipts, units, dimension, calibration, uncertainty envelope and AL-601 reference.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Measurement-semantic attachment.

**Failure and recovery:** Missing conversion provenance or calibration remains unresolved.

**Verification obligation:** Same number in different units and measurements with different calibration.

### AL609.12 — Preserve modality, evidentiality and commitment

**Purpose:** Distinguish assertion, report, quotation, hypothesis, question, instruction, simulation, counterfactual and normative claim.

**Inputs:** Source attribution, speech-act, modality, evidentiality, speaker commitment and AL-607 lineage refs.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Commitment and evidentiality attachment.

**Failure and recovery:** A quoted proposition cannot be upgraded to speaker endorsement.

**Verification obligation:** Quote false statement and ensure it remains attributed, not asserted by system.

### AL609.13 — Bind uncertainty without reinterpretation

**Purpose:** Transport AL-601 uncertainty envelopes and native uncertainty semantics as references and declared renderings.

**Inputs:** AL-601 uncertainty ID/revision, native type, scope, missingness and transformation lineage.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Uncertainty attachment with representation-preservation receipt.

**Failure and recovery:** Unknown uncertainty type is preserved as opaque typed reference; no scalar conversion.

**Verification obligation:** Pass interval, qualitative ambiguity and missingness through unchanged.

### AL609.14 — Bind provenance and derivation lineage

**Purpose:** Attach source, activity, agent, generation/use, transformation and derivation references for each interpretation output.

**Inputs:** AL-050/182/183 and AL-607 provenance receipts, PROV-compatible references where available.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Provenance attachment and lineage completeness statement.

**Failure and recovery:** Incomplete lineage remains incomplete; derivation is not inferred from mere co-occurrence.

**Verification obligation:** Two outputs use same source but separate transformation paths.

### AL609.15 — Declare context-dimension completeness

**Purpose:** Provide AL-521 a dimension-by-dimension state for semantic definition, ontology, scope, context, time, modality, measurement and provenance.

**Inputs:** All preceding attachments and explicit VALUE/UNKNOWN/NOT_APPLICABLE/UNBOUNDED/INCOMPATIBLE states.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Completeness matrix with rationale and producer coverage.

**Failure and recovery:** Unmentioned dimension is not assumed equal or NOT_APPLICABLE.

**Verification obligation:** Omit one material context dimension and verify incompleteness.

### AL609.16 — Represent alternative interpretations

**Purpose:** Carry every material candidate reading and selection rationale when ambiguity affects comparability.

**Inputs:** AL-597 candidate readings, evidence, selection status, task constraints and context.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Alternative-reading set with candidate-specific pins.

**Failure and recovery:** Selected reading cannot erase viable alternatives or turn them into facts.

**Verification obligation:** Ambiguous term has two contextually plausible senses.

### AL609.17 — Represent mapping uncertainty and disputed correspondence

**Purpose:** Carry directional and typed mappings plus owner status, without declaring new equivalence.

**Inputs:** SKOS relation type or owner-native relation, scheme versions, direction, confidence/uncertainty refs and reviewer receipt.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Mapping attachment with exact semantics.

**Failure and recovery:** related/close/broad/narrow/exact mappings are not interchangeable; no unsupported transitivity.

**Verification obligation:** Test closeMatch chain, broad/narrow direction and missing mapping owner.

### AL609.18 — Create AL-521 intake projection

**Purpose:** Offer the owner-approved semantic references to AL-521's existing normalized assertion envelope; do not define a competing envelope or contradiction model.

**Inputs:** Handoff package, AL-521 NAE schema version and AL-521 owner acceptance contract.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Read-only projection and field-to-field mapping receipt.

**Failure and recovery:** Unknown AL-521 field mapping blocks projection; no invented NAE fields.

**Verification obligation:** Compare projected fields against AL-521 NAE definition.

### AL609.19 — Validate comparability prerequisites

**Purpose:** Check whether required semantic identity and context references are present for AL-521 to perform its own comparability analysis.

**Inputs:** Completeness matrix, interpretation pins, AL-521 declared intake requirements and unresolved fields.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Prerequisite report: READY_FOR_OWNER_ANALYSIS, PARTIAL, INCOMPARABLE_INPUT or BLOCKED.

**Failure and recovery:** This procedure checks input readiness only; it does not decide whether assertions are comparable or contradictory.

**Verification obligation:** Provide all required semantics but intentionally mismatched context.

### AL609.20 — Submit handoff and preserve owner decision

**Purpose:** Submit exact version-pinned package and accept only AL-521's canonical intake receipt or rejection.

**Inputs:** Handoff package, AL-521 endpoint/receipt reference, idempotency token and policy version.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Accepted/rejected/partial/quarantined owner receipt.

**Failure and recovery:** Delivery or transport success is not semantic acceptance.

**Verification obligation:** Return stale, wrong-scope and valid AL-521 receipts.

### AL609.21 — Handle producer corrections and revised interpretations

**Purpose:** Issue a new handoff revision when AL-597 corrects meaning or AL-608 reports continuity change; preserve prior handoff and downstream episode links.

**Inputs:** New producer revision, previous handoff, AL-608 continuity case and affected AL-521 episode refs.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** New handoff revision with explicit supersedes/related-to lineage.

**Failure and recovery:** No overwrite, retroactive reinterpretation or implicit AL-521 episode closure.

**Verification obligation:** Correct a sense after AL-521 has opened a contradiction episode.

### AL609.22 — Handle partial, inaccessible and disputed references

**Purpose:** Preserve access denial, missing producer, disputed mapping, hidden context and incomplete provenance as distinct states.

**Inputs:** Access policy, source refs, producer receipts, unresolved mapping and AL-601 uncertainty refs.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Partial handoff with typed open frontier and redaction evidence.

**Failure and recovery:** No absence-of-evidence inference; redaction is not proof of no context.

**Verification obligation:** Restrict one source and verify the consumer sees redacted-but-present status.

### AL609.23 — Audit handoff reconstruction and replay

**Purpose:** Allow an independent reviewer to reconstruct the exact semantic input AL-521 received and the version-specific acceptance decision.

**Inputs:** Handoff history, package checksum, owner receipts, producer pins, AL-521 NAE version and event ordering.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Replay dossier and independent reconstruction result.

**Failure and recovery:** Replay does not rerun or replace AL-521 contradiction logic or mutate knowledge.

**Verification obligation:** Reconstruct prior accepted package after producer has issued a new interpretation.

### AL609.24 — Close, reopen or supersede handoff

**Purpose:** Close only transport/interface scope after AL-521 receipt and all required lineage records are preserved; reopen on late correction or receipt invalidation.

**Inputs:** Handoff state, owner receipts, unresolved frontier, late-arrival policy and prior closure.

**Operations:**
1. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version. Resolve the canonical producer and consumer owners before reading or transporting any record.
2. Pin exact producer object IDs, revisions, source spans and owner receipts. Preserve missing, disputed, inaccessible and NOT_APPLICABLE states separately.
3. Carry the meaning-bearing dimensions identified by this procedure as references to owner-native records; do not normalize, rewrite, infer or silently complete the source meaning.
4. Record field-level lineage from the producer reference to the corresponding AL-521 NAE field. Use only the NAE version and field vocabulary accepted by AL-521.
5. Produce a read-only readiness result and explicit unresolved frontier. Do not classify semantic comparability, contradiction or truth.
6. Submit an idempotent, version-pinned package and validate the returned AL-521 receipt against exact package, NAE and scope revisions.
7. Preserve every prior package and receipt; corrections create a new revision with an explicit supersession/derivation link.

**Output:** Closure/suspension/reopen receipt with exact scope.

**Failure and recovery:** Handoff closure is not contradiction resolution, truth adjudication or canonical knowledge promotion.

**Verification obligation:** Close after acceptance, then introduce a corrected semantic revision.

## 6. Required integration sequence

1. AL-597 emits a version-pinned semantic interpretation and source-span references.
2. AL-607 supplies source attribution and quotation/derivation lineage where the input is composite, quoted or transformed.
3. AL-608 supplies old/new semantic revision continuity and affected-consumer dispositions when applicable.
4. AL-601 supplies native uncertainty references and transformation-preservation receipts.
5. AL-609 assembles the handoff package and explicit context-coverage matrix; it does not adjudicate or fill missing context.
6. AL-609 maps the package to the exact AL-521 NAE schema version. Unknown field mappings block submission.
7. AL-521 accepts, partially accepts, rejects or quarantines the package under its own authority; AL-521 alone decides comparability and contradiction status.
8. AL-521 returns an owner-authenticated intake receipt; AL-609 records it and exposes it to the unified cognitive core.
9. Any later semantic correction creates a new package revision. AL-521 decides whether its contradiction episode must be reopened or revised.

## 7. Critical semantic safeguards

- Source wording is not replaced by normalized wording; both remain linked.
- Quoted/reporting content is not attributed as the speaker's own commitment.
- A lexical label is not a sense identity; a sense is not a grounded referent.
- Negation, quantifier, predicate argument roles, tense, aspect, modality, evidentiality and operator scope remain explicit.
- Different valid-time intervals are not collapsed into one current-time assertion.
- Planned, simulated, counterfactual, hypothetical, normative and actual claims remain distinct.
- Measurement values retain dimension, unit, instrument, calibration, uncertainty and transformation lineage.
- Unknown context is not treated as equal context; not applicable is not unknown; inaccessible is not absent.
- Similarity, shared source, repeated wording or common agent do not establish equivalence or independent evidence.
- AL-521's four-valued information state and non-explosive inference containment remain solely AL-521-owned.

## 8. Maturity and explicit non-claims

L1 documentary architecture and interface contract only. The 24 procedures, 240 invariants, 24 read-only views and 96 validation scenarios are specification artifacts; all scenarios are NOT_STARTED. No new runtime, NAE schema, contradiction engine, provenance graph, memory table, ontology store, migration, production integration, live semantic classification or empirical validation is implemented or claimed. No GitHub Actions workflow is added or invoked.
