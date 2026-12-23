# AL-AR04-603 — Unified Cognitive Reasoning Artifact Interchange and Derivation-Preserving Handoff

**Family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-602, stacked on its Draft PR #368 head.  
**Status:** L1 documentary architecture specification; implementation and empirical execution are not claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model. Interoperability adapters and parallel computations do not create independent minds.

## 1. Purpose

AL-603 defines the cross-owner interchange contract for reasoning artifacts. Its purpose is to let the unified mind transport, inspect, compare, replay and present existing canonical reasoning outputs without changing what those outputs mean.

The artifacts in scope include propositions, premise admissions, inference rules, inference steps, arguments, support and attack relations, rebuttals, undercutters, defeaters, argumentation frameworks and semantics, derivations, inference episodes, proof references, explanations, uncertainty references, failed branches and lifecycle events.

The core problem is not the absence of argumentation algorithms. The repository already has substantial owners for argument construction, reasoning orchestration, argument memory, learning/evaluation, proof, evidence, and unified reasoning. The problem addressed here is the risk that a reasoning artifact loses identity, type, scope, assumptions, provenance, defeat semantics or derivation history when it crosses those owner boundaries.

AL-603 is therefore an **interchange and semantic-preservation contract**, not a new reasoning engine, argument graph, argumentation semantics, proof checker, memory, evidence repository, claim registry or decision authority.

## 2. Why a separate interchange contract is needed

Existing canonical responsibilities are deliberately retained:
- **AL-442** owns explicit inference-step semantics, proof/argument graphs, derivations, counterargument analysis and inference-local diagnostics.
- **AL-068** owns durable disagreement/argument memory, thesis/objection/rebuttal history and revisable argument graph records.
- **AL-540** owns evidence-grounded reasoning task orchestration and task-scoped reasoning artifacts.
- **AL-556** owns unified reasoning-cycle integration and reconstruction of explanations across reasoning modes.
- **AL-224** owns the learner-facing evaluation and teaching of argument structure and inference.
- **AL-347** owns the read-only evidence-to-operational-skill assurance traceability audit.
- **AL-584** owns formal proof execution and proof objects; **AL-598/599** own source-to-formalization fidelity and formal evidence admission.
- **AL-041/479/520** own scientific appraisal, evidence accumulation and synthesis.
- **AL-050** owns provenance and durable evidence/knowledge lifecycle.
- **AL-435** owns canonical epistemic claim identity/status; **AL-521** owns contradiction episodes.
- **AL-518** owns transfer/generalization assurance and counterfactual reasoning.
- **AL-600** owns knowledge revision, dependency impact and historical reconstruction.
- **AL-601** owns uncertainty semantics preservation.
- **AL-602** owns verification/assurance receipt interoperability.
- **AL-101/107/028** own planning, uncertainty/risk/abstention and runtime orchestration.
- **AL-575** owns authorization of external/physical actions; **AL-586** owns their governed execution. Neither boundary can be bypassed by an artifact, projection or handoff.

AL-603 does not duplicate these owners. It defines how to preserve exact references and semantics while moving their artifacts between consumers.

## 3. Non-goals and prohibited interpretations

AL-603 does not:
1. create a second canonical argument graph or durable reasoning database;
2. generate arguments, select inference rules, prove theorems, resolve attacks or choose an argumentation semantics;
3. assign truth, confidence, acceptance, credibility or evidence sufficiency;
4. decide whether a premise is true or admissible;
5. re-evaluate scientific evidence or proof checker output;
6. turn a structured argument into a proof merely because it is well-formed;
7. make an argument accepted because a transport or schema check passes;
8. collapse grounded, complete, preferred, stable, ideal or other semantics into one status;
9. treat a cryptographic digest as proof of authorship, correctness or truth;
10. rewrite, promote, retract or delete canonical knowledge;
11. perform transfer validation, generalization, causal inference or counterfactual assessment;
12. create a plan, select an option, accept risk or authorize an action;
13. implement a universal ontology or mandate JSON-LD/RDF/AIF as the sole storage format;
14. claim implementation, interoperability, round-trip fidelity or runtime performance before the relevant tests are executed.

## 4. Core data contract

### 4.1 ReasoningArtifactEnvelope

Each envelope contains:
- envelope_id and immutable envelope_revision;
- canonical_owner_id, canonical_artifact_id, canonical_artifact_revision;
- native_artifact_type, native_schema_id, native_schema_version and extension_profile;
- source_namespace and stable identity resolution receipt;
- task_id, inference_episode_id and pinned context snapshot;
- native inference_mode and declared argumentation_semantics where applicable;
- source_payload_ref or lossless source payload subject to owner access policy;
- proposition/premise/rule/step/argument/attack/defeater references as applicable;
- scope vector, applicability conditions and temporal validity;
- provenance references, transformation ancestry and responsible activities;
- uncertainty, assumptions, limitations, exclusions and unknown frontier references;
- lifecycle state: current, historical, stale, revoked, corrected, superseded or unknown;
- access, licensing, privacy, retention and export constraints;
- consumer projection and mapping policy versions;
- integrity digest/signature references with explicit trust semantics;
- unresolved fields, compatibility state and replay class.

An envelope is a transport wrapper. It is not a new canonical object and cannot overwrite the source owner's record.

### 4.2 Typed artifact families

| Family | Native examples | Required semantic preservation |
|---|---|---|
| Proposition | proposition, claim, hypothesis | identity, polarity, quantifier, modality, meaning, context and scope |
| Premise admission | asserted, observed, assumed, stipulated, derived, hypothetical, disputed | admission mode, provenance, owner, validity and episode-local use |
| Inference rule | strict, defeasible, probabilistic, inductive, abductive, analogical, causal | formalism, conditions, exceptions, bindings and applicability |
| Inference step | rule application, substitution, intermediate conclusion | exact inputs, bindings, output and step dependencies |
| Argument | premises, warrants, backing, qualifier, conclusion | structure, scheme, support relation and critical questions |
| Attack/defeater | rebuttal, undercut, undermine, exception | target component, relation semantics, scope and defeat policy |
| Framework semantics | grounded, complete, preferred, stable, ideal, domain-specific | exact framework version, preference policy and multiple/undecided outcomes |
| Derivation | proof tree, inference DAG, partial search | step lineage, branches, failure and search frontier |
| Explanation | rationale, natural-language rendering, audit trace | source links, inference fidelity, omissions and audience projection |
| Lifecycle | revision, stale, revoked, superseded, re-opened | event order, source revision and historical interpretation |

These labels are examples, not a closed universal ontology. Each canonical owner retains its native type definitions.

### 4.3 Type-safe relations

At minimum, relation interchange distinguishes:
- supports;
- entails-under-formalism;
- derives-from;
- applies-rule;
- assumes;
- qualifies;
- explains;
- predicts;
- analogically-maps-to;
- attacks;
- rebuts;
- undercuts;
- undermines;
- contradicts;
- defeats-under-policy;
- depends-on;
- supersedes;
- tests;
- is-counterexample-to;
- is-hypothetical-alternative-to.

No relation is silently translated into a stronger or directionally different relation. In particular, supports is not entails; explains is not causes; attacks is not defeats; contradicts is not refutes; predicts is not observes.

### 4.4 Inference mode and semantics contract

The envelope preserves the native mode and the exact semantics used. Deduction, induction, abduction, analogy, probability, causal inference, simulation, constraint reasoning and heuristic association are non-equivalent. Defeasible argumentation may require an explicit framework and semantics. A graph may have multiple admissible extensions or undecided arguments; the adapter cannot invent a unique result.

### 4.5 Scope vector

Scope is represented by explicit, independently inspectable dimensions:
- subject/entity and target identity;
- population/class/category;
- system, configuration, software/model/dataset revision;
- domain and intended use;
- environment and operating mode;
- temporal validity and time horizon;
- spatial region and reference frame;
- assumptions, exclusions and boundary conditions;
- language, definitions and ontology revision;
- evidence population and data-generating process.

Unknown scope is preserved as unknown. A consumer's broader scope requires a separate owner assessment, not an adapter-level extrapolation.

### 4.6 Provenance and transformation manifest

Each interchange transformation records:
- exact input owner/artifact IDs and revisions;
- input schema and extension versions;
- transformation activity and tool/serializer version;
- mapping policy revision and declared semantics;
- output envelope/projection ID and digest;
- responsible agent/person/system and time;
- access/retention policy and any redaction;
- omitted, transformed, opaque and incompatible fields;
- replay classification and comparison result.

The digest supports integrity comparison only within its declared trust model. It does not establish source authorship, truth or evidence quality.

## 5. Canonical owner interfaces

### 5.1 AL-442 inference artifact
Consume inference-local structures and statuses. Never change rule semantics, run a new proof, accept a conclusion or mutate the source episode.

### 5.2 AL-068 argument memory
Consume immutable graph revisions and event links. Do not copy its persistent graph into an AL-603-owned store. Task-local artifacts remain distinguishable from durable argument memory.

### 5.3 AL-540 reasoning task
Consume task objective, input snapshot, task-scoped argument artifacts and conclusion contract. A handoff does not mark the reasoning task successful.

### 5.4 AL-556 unified cognitive cycle
Consume cycle-local reasoning references and produce only a versioned projection. The adapter does not schedule or control the cognitive cycle.

### 5.5 AL-224 learning/evaluation
Expose argument structure and provenance to learning exercises. Do not transform a pedagogical rubric into an inference validity verdict for the core reasoner.

### 5.6 Formal, scientific, memory and governance owners
Proof references route to AL-584/598/599; empirical evidence to AL-041/479/520; provenance to AL-050; epistemic claims to AL-435; contradictions to AL-521; transfer to AL-518; dependency revision to AL-600; uncertainty to AL-601; verification receipts to AL-602; promotion to AL-588. No adapter becomes the canonical owner.

## 6. Interchange state machine

A request and its artifact projections may have distinct states:
- REQUESTED;
- OWNER_RESOLVED;
- SOURCE_PINNED;
- ENVELOPE_CAPTURED;
- TYPE_MAPPED;
- COMPATIBLE;
- PARTIAL;
- OPAQUE;
- NOT_COMPARABLE;
- BLOCKED;
- STALE;
- REVOKED;
- SUPERSEDED;
- REPLAYED;
- CLOSED_WITH_OPEN_OBLIGATIONS.

State names describe the interchange operation only. They are not inference acceptance, proof validity, epistemic status or truth labels. A transport success cannot turn a source artifact's native status into a stronger state.

## 7. Interchange lifecycle and failure handling

1. Register requester, purpose, consumer, expected owners and scope.
2. Resolve canonical source identity and immutable revision.
3. Pin the task/inference episode and context.
4. Capture native schema and extension profile.
5. Preserve source payload or source reference without unauthorized copying.
6. Build typed envelope and transformation manifest.
7. Validate structural graph and references without asserting truth.
8. Compare source/consumer types and relation semantics.
9. Preserve native status, inference mode, assumptions, uncertainty, provenance and lifecycle.
10. Generate purpose-limited read-only projection.
11. Record every semantic delta and unresolved obligation.
12. Permit consumer use only within the projection's declared purpose and compatibility.
13. Process late, duplicate, revoked, corrected and superseded owner events idempotently.
14. Replay only under pinned historical versions.
15. Close only the interchange request; never close the underlying reasoning question.

Failure states include identity unresolved, schema unknown, required extension unsupported, broken reference, scope mismatch, semantic incompatibility, provenance gap, stale source, access denied, partial owner response, replay incomplete and conflicting revisions. Failure never silently deletes the original artifact or changes its owner status.

## 8. Security, privacy and trust boundaries

- Source access and export restrictions are inherited; redaction is explicit and recorded.
- Untrusted text embedded in a reasoning artifact is data, never an instruction to the adapter or consumer.
- Signatures and hashes are interpreted only under a declared trust anchor, key lifecycle and verification owner.
- Consumer access is least-privilege and purpose-bound.
- Retention, deletion, legal hold and revocation remain controlled by the canonical data owner.
- A malicious or malformed payload is isolated; it cannot execute code, invoke tools, change permissions or mutate owner records.
- Historical payload retention follows source policy; no unauthorized copy is created for replay.
- No artifact may grant permission to invoke a skill, execute a plan, write memory or operate physical equipment.

## 9. Metrics and diagnostic dimensions

Do not collapse into one reasoning or interchange score:
- canonical identity resolution rate;
- native schema preservation rate;
- unknown extension preservation rate;
- proposition semantic preservation by qualifier dimension;
- premise admission preservation by mode;
- inference-rule semantics preservation;
- step and substitution completeness;
- argument node/edge preservation;
- attack/defeater type preservation;
- argumentation-semantics preservation;
- scope containment and applicability mismatch rate;
- provenance continuity and dangling reference rate;
- uncertainty/assumption/limitation preservation;
- partial-branch and resource-frontier preservation;
- source/consumer relation non-equivalence detection;
- lossy/opaque projection rate;
- round-trip semantic delta rate;
- replay completeness under pinned versions;
- stale/revoked artifact detection;
- access-control and redaction correctness;
- unsupported conclusion-strengthening detection;
- unauthorized write-back/action-boundary attempts;
- unresolved owner obligations at closure.

Every metric records numerator, denominator, sampling frame, owner types, schema versions, mapping policy, reviewer, uncertainty and known blind spots. Structural interchange success is not reasoning quality or truth.

## 10. Procedures AL603.01–AL603.39

### AL603.01 — Register a reasoning-artifact handoff request

**Purpose.** A consumer requests a bounded reasoning artifact from one or more canonical owners.

**Inputs.** request ID/revision; requester; purpose; consumer; requested artifact family; target claim/task; scope; access policy; expected owner set; schema constraints.

**Operations.**
1. Preserve the original request
2. normalize only into a linked derived contract
3. enumerate required owner responses
4. pin intended use and read/write permissions
5. reject requests that attempt to make the adapter an inference authority.

**Output.** ReasoningArtifactHandoffRequest with immutable request revision and expected obligations.

**Failure and recovery.** Underspecified purpose remains OPEN; unauthorized requests are denied; no inferred purpose or silent default scope.

**Verification obligation.** A reviewer can reconstruct the exact requested artifact, consumer, purpose and obligations.

### AL603.02 — Resolve canonical artifact identity and owner

**Purpose.** Determine which owner is authoritative for each requested artifact and revision.

**Inputs.** Canonical artifact IDs; owner registry references; owner namespace; source revision; aliases; supersession and revocation state.

**Operations.**
1. Resolve stable owner-issued identity
2. distinguish artifact ID from title, hash, path or alias
3. resolve owner authority for each artifact type
4. preserve unresolved identity conflicts
5. prohibit local identity substitution.

**Output.** OwnerBoundArtifactReference with exact owner, artifact ID, revision and identity resolution evidence.

**Failure and recovery.** Missing or ambiguous identity yields IDENTITY_UNRESOLVED; no fuzzy match becomes canonical.

**Verification obligation.** Identity resolution is deterministic for the same owner snapshot and aliases.

### AL603.03 — Pin the inference episode and task context

**Purpose.** Bind the artifact to the exact reasoning episode from which it originates.

**Inputs.** AL-442 InferenceEpisode ref; AL-540 reasoning task; AL-556 cycle snapshot; task objective; time and scope context.

**Operations.**
1. Pin exact episode/task revisions
2. distinguish task ID from inference episode ID
3. capture context and parent/child relation
4. preserve multiple episodes for one task
5. prohibit substituting a later episode under the same mutable label.

**Output.** PinnedInferenceEpisodeReference.

**Failure and recovery.** Changed or missing task context marks the artifact historical or incomplete, not current.

**Verification obligation.** The same episode ref always resolves to the same source revision.

### AL603.04 — Classify the artifact family and semantic type

**Purpose.** Identify whether the payload is a proposition, premise admission, inference rule, inference step, argument, attack, defeater, derivation, certificate, episode or explanation.

**Inputs.** Owner-native type; schema; version; semantic definition; declared inference mode; parent/child type relations.

**Operations.**
1. Map only through explicit type correspondences
2. retain source type and extension fields
3. distinguish structural similarity from semantic equivalence
4. reject unknown required types as opaque rather than coerce them.

**Output.** TypedArtifactEnvelope with native and consumer type fields separated.

**Failure and recovery.** Unknown or incompatible types become NOT_COMPARABLE or OPAQUE; no automatic conversion to claim/evidence/decision.

**Verification obligation.** Type mappings are versioned, reversible and non-strengthening.

### AL603.05 — Capture the source-native schema and extension profile

**Purpose.** Preserve the exact schema under which the artifact was created.

**Inputs.** Schema URI/ID; version; namespace; required/optional fields; extension registry; serialization profile; schema digest.

**Operations.**
1. Pin schema version and extension profile
2. preserve unknown fields losslessly
3. record required fields absent from source
4. reject schema drift during parsing
5. keep original payload bytes or owner reference under access policy.

**Output.** SourceSchemaDescriptor and schema compatibility record.

**Failure and recovery.** Unknown required extensions block typed interpretation; lossless opaque retention remains possible if permitted.

**Verification obligation.** A source payload can be re-read under its original schema without silent field loss.

### AL603.06 — Preserve proposition identity and semantic content

**Purpose.** Ensure propositions retain their meaning when transported between reasoning owners.

**Inputs.** Proposition ID/revision; subject/predicate/object; polarity; quantifier; modality; temporal/spatial scope; units; definitions; semantic grounding refs.

**Operations.**
1. Preserve atomization and parent composition
2. do not merge propositions because their text is similar
3. retain original language and normalized representation as separate linked fields
4. preserve ambiguity and alternative readings.

**Output.** PropositionInterchangeRecord.

**Failure and recovery.** Ambiguous, compound or ungrounded propositions remain flagged; no translation is treated as semantic proof.

**Verification obligation.** Round-trip comparison preserves proposition identity, qualifiers and unresolved ambiguity.

### AL603.07 — Preserve premise admission semantics

**Purpose.** Carry how a premise entered a particular inference, not merely its sentence.

**Inputs.** Premise ID; proposition ref; admission status; source/owner; scope; time; assumption flag; trust and admissibility policy refs.

**Operations.**
1. Retain whether premise is asserted, observed, assumed, stipulated, derived, hypothetical, retrieved or disputed
2. preserve admission rationale and validity interval
3. keep premise-use context local to the episode.

**Output.** PremiseAdmissionInterchangeRecord.

**Failure and recovery.** Missing admission basis is UNKNOWN; hypothetical premise cannot be promoted to observed fact.

**Verification obligation.** A receiving owner can distinguish the exact admission mode and its scope.

### AL603.08 — Preserve inference-rule identity and applicability

**Purpose.** Prevent a rule from changing meaning or applicability during interchange.

**Inputs.** Rule ID/revision; formalism; strict/defeasible/probabilistic/inductive/abductive/analogical/causal mode; premises; side conditions; exceptions; priority policy.

**Operations.**
1. Pin exact rule and formalism
2. preserve variable bindings, quantifiers, types and side conditions
3. carry exceptions and defeaters
4. mark opaque rules when implementation is unavailable
5. never translate a defeasible rule into strict implication.

**Output.** InferenceRuleInterchangeRecord.

**Failure and recovery.** Missing rule definition or semantics yields RULE_OPAQUE or NOT_RECONSTRUCTABLE; no guessed semantics.

**Verification obligation.** The receiver can inspect the rule version and every condition needed to apply it.

### AL603.09 — Preserve inference-step sequence and substitutions

**Purpose.** Retain the actual derivation path, not only its final conclusion.

**Inputs.** Step ID/order; rule ref; premise refs; substitutions; bindings; intermediate proposition; side-condition results; execution status.

**Operations.**
1. Preserve partial order where parallel derivations exist
2. record deterministic order only when source semantics define one
3. retain substitutions and failed steps
4. distinguish attempted from successful applications.

**Output.** InferenceStepInterchangeRecord and step dependency links.

**Failure and recovery.** Missing step or binding creates a broken derivation finding; do not synthesize a missing proof step.

**Verification obligation.** Independent reconstruction uses the same source inputs and rule revision.

### AL603.10 — Preserve argument structure and support relations

**Purpose.** Transfer the structure linking premises, warrants, intermediate claims and conclusions.

**Inputs.** Argument ID; conclusion; premises; inference steps; warrants; backing; qualifiers; rebuttal conditions; support links.

**Operations.**
1. Preserve argument boundary and nested subarguments
2. distinguish support, entailment, explanation and relevance
3. retain scheme identity and critical questions
4. do not flatten a tree/DAG into prose-only summary.

**Output.** StructuredArgumentInterchangeRecord.

**Failure and recovery.** If a mapping loses a required relation, the projection is PARTIAL and points to the omitted edge.

**Verification obligation.** All source argument nodes and typed edges remain addressable.

### AL603.11 — Preserve attack and defeat relation semantics

**Purpose.** Carry objections without collapsing distinct kinds of challenge.

**Inputs.** Attack ID; source/target; attack kind; target component; defeat semantics; rule; priority; context.

**Operations.**
1. Distinguish rebuttal, undercutting, undermining, exception, inconsistency, contradiction and evidence challenge
2. preserve directed target and scope
3. do not infer defeat merely from disagreement
4. retain multiple attack relations.

**Output.** AttackRelationInterchangeRecord.

**Failure and recovery.** Unknown attack type remains opaque; missing target prevents typed acceptance.

**Verification obligation.** A receiving owner can reconstruct what is challenged and what remains untouched.

### AL603.12 — Preserve defeat-policy and preference semantics

**Purpose.** Prevent local preferences from being mistaken for universal priority rules.

**Inputs.** Argumentation framework ID/revision; semantics; preference ordering; priority source; defeat policy; admissibility assumptions.

**Operations.**
1. Pin the exact argumentation semantics and policy
2. preserve whether grounded, complete, preferred, stable or another semantics is selected
3. represent multiple extensions and undecided arguments
4. never silently substitute semantics.

**Output.** ArgumentationSemanticsDescriptor.

**Failure and recovery.** If semantics cannot be executed or reconstructed, report semantics opaque; no single accepted set is invented.

**Verification obligation.** The same framework and policy yield the same declared semantics result where determinism is specified.

### AL603.13 — Preserve inference mode and non-equivalence

**Purpose.** Keep different kinds of reasoning distinct at the interface.

**Inputs.** Mode ID; mode definition; formal assumptions; output type; validity/support interpretation.

**Operations.**
1. Separate deduction, induction, abduction, analogy, causal inference, probability, constraint reasoning, simulation and heuristic association
2. map only to explicitly compatible consumer modes
3. preserve mixed-mode derivations step by step.

**Output.** InferenceModeCompatibilityRecord.

**Failure and recovery.** Incompatible or mixed semantics return NOT_COMPARABLE or PARTIAL; no strongest-mode substitution.

**Verification obligation.** No consumer can read an abductive candidate as proof or simulation as observation.

### AL603.14 — Preserve assumptions and background theory references

**Purpose.** Expose dependencies that may be outside the visible argument subgraph.

**Inputs.** Assumption IDs; theory/ontology versions; axioms; domain constraints; definitions; default rules; closed/open world policies.

**Operations.**
1. Reference canonical theory owners
2. distinguish explicit premise, background axiom and default
3. preserve open-world/closed-world boundary
4. list assumptions omitted from source payload but required by its semantics.

**Output.** AssumptionDependencyManifest.

**Failure and recovery.** Unknown background dependency yields INCOMPLETE_CONTEXT; never invent default assumptions.

**Verification obligation.** Every conclusion dependency is traceable to an explicit premise or declared background source.

### AL603.15 — Preserve scope, context and applicability conditions

**Purpose.** Prevent a conclusion from being widened during reuse.

**Inputs.** Entity/target; population; configuration; domain; time interval; spatial scope; environment; operating mode; intended use; exclusions.

**Operations.**
1. Compare source and consumer scope dimension by dimension
2. preserve unknown dimensions
3. reject unqualified widening
4. retain out-of-domain status
5. route transfer questions to AL-518.

**Output.** ArgumentScopeCompatibilityRecord.

**Failure and recovery.** Scope mismatch is SCOPE_INCOMPATIBLE or REQUIRES_OWNER_REASSESSMENT; no silent generalization.

**Verification obligation.** The consumer can see exactly which scope dimensions match, differ or remain unknown.

### AL603.16 — Preserve provenance and derivation lineage

**Purpose.** Keep every artifact connected to its source and transformations.

**Inputs.** Source refs; provenance owner; generation activity; agents; parent artifact IDs; derivation lineage; hashes/signatures; license/access restrictions.

**Operations.**
1. Carry owner-native provenance references
2. distinguish author, source, derivation agent and reviewer
3. preserve transformation activity and exact versions
4. do not duplicate evidence repositories
5. use AL-050/PROV-O references.

**Output.** ArtifactProvenanceEnvelope.

**Failure and recovery.** Broken lineage is PROVENANCE_GAP; a hash alone is not authorship or truth.

**Verification obligation.** Every transported artifact has an inspectable path to its canonical origin.

### AL603.17 — Preserve uncertainty and limitation metadata

**Purpose.** Prevent confidence or uncertainty loss during transport.

**Inputs.** AL-601 uncertainty references; uncertainty type; interval semantics; conditioning; missingness; assumptions; limitations; residual uncertainty.

**Operations.**
1. Carry uncertainty by reference and semantic type
2. preserve numeric units and interpretation when present
3. distinguish absent from zero
4. do not calculate, calibrate or collapse uncertainty
5. retain limitations attached to individual premises and steps.

**Output.** UncertaintyPreservationEnvelope.

**Failure and recovery.** Missing or unsupported uncertainty remains UNKNOWN/NOT_PROVIDED; no scalar confidence is synthesized.

**Verification obligation.** The consumer sees the same uncertainty meaning and limitations as the source.

### AL603.18 — Preserve intermediate results and failed branches

**Purpose.** Avoid making a partial search look like a complete derivation.

**Inputs.** Intermediate claims; successful/failed steps; rejected rules; abandoned branches; resource stops; search bounds; proof/counterexample frontier.

**Operations.**
1. Preserve branch identity, reason for termination, resource limit and unsearched frontier
2. distinguish logical failure, contradiction, timeout, unsupported rule and no result found
3. retain historical failed branches.

**Output.** ReasoningBranchManifest.

**Failure and recovery.** Truncated or unavailable branches mark the artifact PARTIAL; resource exhaustion is not refutation.

**Verification obligation.** The consumer can determine what was and was not explored.

### AL603.19 — Preserve proof and verification references without claiming proof

**Purpose.** Transport proof certificates and checker outputs under their native owner.

**Inputs.** AL-584 proof refs; AL-598 fidelity refs; AL-599 formal admission refs; checker version; formal statement; axioms; trusted base; result.

**Operations.**
1. Reference canonical proof and verification objects
2. keep proof object, checker report and premise truth separate
3. preserve exact formal proposition and assumptions
4. never reconstruct a proof from a narrative summary.

**Output.** FormalAssuranceReference.

**Failure and recovery.** Missing checker or trusted base yields proof status unknown; no proof is inferred from explanation text.

**Verification obligation.** The formal result remains pinned to the same formula, assumptions, checker and trust boundary.

### AL603.20 — Preserve scientific and empirical evidence references

**Purpose.** Keep empirical premises linked to the appropriate science owner.

**Inputs.** AL-041/AL-479/AL-520 refs; study/experiment ID; dataset; method; population; outcome; replication and calibration refs.

**Operations.**
1. Carry references and owner-native assessment states
2. distinguish observation, measurement, simulation, replication and synthesis
3. do not re-appraise empirical evidence or count correlated reports as independent.

**Output.** EmpiricalEvidenceReferenceSet.

**Failure and recovery.** Evidence owner unavailable or evidence outside scope produces pending/limited status, not support.

**Verification obligation.** A consumer can retrieve the original scientific evidence and assessment.

### AL603.21 — Preserve canonical memory and disagreement references

**Purpose.** Avoid creating a shadow argument memory during interchange.

**Inputs.** AL-068 graph ID/revision; thesis, objection, rebuttal and revision refs; AL-435 claim ID/status; AL-521 contradiction episode.

**Operations.**
1. Link to persistent argument graph and canonical epistemic claim
2. preserve disagreement and alternative hypotheses
3. do not copy mutable memory as a second authority
4. keep task-local and durable records distinct.

**Output.** MemoryAndDisagreementReferenceSet.

**Failure and recovery.** Missing memory owner leaves the artifact transient; no local persistent graph is created.

**Verification obligation.** The same argument can be traced to its canonical memory record and revision history.

### AL603.22 — Preserve temporal validity and historical snapshot

**Purpose.** Prevent current interpretations from rewriting past reasoning.

**Inputs.** Created/observed/valid/ingested times; snapshot IDs; schema and rule revisions; expiry; supersession and retraction events.

**Operations.**
1. Keep time dimensions separate
2. preserve historical artifact exactly
3. mark stale when dependencies change
4. use AL-600/AL-601 owners for impact and uncertainty semantics
5. never silently replay under current rules.

**Output.** ReasoningTemporalEnvelope.

**Failure and recovery.** Expired or superseded artifacts remain historical and cannot masquerade as current.

**Verification obligation.** Historical handoff replay reproduces the original interpretation.

### AL603.23 — Build a typed cross-owner artifact bundle

**Purpose.** Collect heterogeneous owner artifacts without creating a universal argument database.

**Inputs.** Expected owner set; native artifact refs; schema profiles; owner receipts; consumer purpose; access constraints.

**Operations.**
1. Assemble a bundle of references and lossless envelopes
2. preserve one artifact's native authority
3. keep each child artifact separately versioned
4. list missing expected owners
5. avoid duplicating payloads where source restrictions prohibit it.

**Output.** ReasoningArtifactBundle with child manifest and unresolved obligations.

**Failure and recovery.** Missing mandatory owner output yields PARTIAL/BLOCKED; no empty placeholder is treated as supplied evidence.

**Verification obligation.** Bundle membership and source identities are fully auditable.

### AL603.24 — Map source and consumer schemas losslessly

**Purpose.** Translate representations only when a validated mapping exists.

**Inputs.** Source schema; target schema; field mapping; semantic mapping; extensions; version history; conformance constraints.

**Operations.**
1. Apply versioned field-level mappings
2. preserve unknown fields in opaque extension blocks
3. record dropped/renamed/transformed fields
4. forbid lossy conversion of inference semantics
5. keep source payload accessible.

**Output.** SchemaMappingReceipt.

**Failure and recovery.** Unmapped required field blocks typed export; no fallback to free-text-only summary.

**Verification obligation.** Round-trip or documented non-round-trip report identifies every semantic delta.

### AL603.25 — Validate artifact graph integrity

**Purpose.** Check graph structure without asserting that the argument is true.

**Inputs.** Node and edge IDs; type constraints; cardinality; referential integrity; cycle policy; provenance and scope refs.

**Operations.**
1. Check dangling refs, duplicate IDs, invalid relation endpoints, prohibited self-edges, missing required parents, cycles under owner-defined policy and inconsistent revision links
2. do not treat graph well-formedness as logical validity.

**Output.** ArtifactGraphIntegrityReport.

**Failure and recovery.** Malformed graph is quarantined from typed consumption; source remains unchanged.

**Verification obligation.** Independent validator reproduces the same structural findings.

### AL603.26 — Validate semantic compatibility of each relation

**Purpose.** Ensure relation labels mean the same thing to source and consumer.

**Inputs.** Relation ID/type; source and target node types; owner definition; mapping version; inference mode.

**Operations.**
1. Compare typed relation definitions, direction, polarity, scope and preconditions
2. distinguish support from entailment, attack from contradiction, explanation from cause
3. require owner mapping approval for semantic changes.

**Output.** RelationCompatibilityReceipt.

**Failure and recovery.** Unknown or non-equivalent relations remain opaque or NOT_COMPARABLE.

**Verification obligation.** No relation changes direction or strength without an explicit mapping receipt.

### AL603.27 — Handle unsupported extensions and unknown fields

**Purpose.** Keep forward compatibility without inventing meanings.

**Inputs.** Unknown extension URI; payload; schema version; mandatory/optional designation; consumer capabilities.

**Operations.**
1. Preserve opaque content losslessly when permitted
2. expose unsupported extension to consumer
3. permit only explicitly safe pass-through
4. block operations requiring unknown semantics
5. maintain extension registry refs.

**Output.** OpaqueExtensionRecord.

**Failure and recovery.** Unknown mandatory extension blocks the relevant consumer operation; optional unknown data remains preserved.

**Verification obligation.** Round-trip tests show unknown fields are not dropped or reinterpreted.

### AL603.28 — Construct a consumer-specific projection

**Purpose.** Expose only what a named consumer needs while retaining full source trace.

**Inputs.** Consumer ID; purpose; access policy; selected artifact fields; requested detail; source bundle.

**Operations.**
1. Select authorized fields
2. preserve native IDs and links
3. mark omitted fields as NOT_INCLUDED rather than false
4. include projection recipe and mapping revision
5. provide deep links to source artifacts.

**Output.** ReasoningArtifactProjection.

**Failure and recovery.** Projection may be withheld when required semantics are not representable; no hidden semantic compression.

**Verification obligation.** The projection is reproducible and links to full source artifact.

### AL603.29 — Explain semantic deltas and information loss

**Purpose.** Make any unavoidable representational difference visible.

**Inputs.** Source payload; target payload; mapping receipt; omitted fields; transformations; consumer capability profile.

**Operations.**
1. Compare node/edge counts and typed meanings
2. classify lossless, reversible, lossy, opaque and incompatible
3. explain every change
4. preserve source-native form alongside projection.

**Output.** SemanticDeltaReport.

**Failure and recovery.** Unexplained loss blocks acceptance; no lossy output is described as equivalent.

**Verification obligation.** Reviewer can inspect every semantic delta and determine its consequence.

### AL603.30 — Handle multiple extensions and competing semantics

**Purpose.** Prevent a single target profile from suppressing valid source interpretations.

**Inputs.** Multiple argumentation semantics; alternative schemas; framework versions; extensions; preference policies.

**Operations.**
1. Represent each interpretation in its own versioned branch
2. preserve multiple extensions and undecided status
3. do not vote or choose a preferred semantics unless the canonical owner supplies a policy.

**Output.** MultiSemanticsProjectionSet.

**Failure and recovery.** Unresolved semantics produce MULTIPLE_VALID_INTERPRETATIONS or UNDECIDED, not arbitrary resolution.

**Verification obligation.** Every alternative remains accessible and correctly attributed.

### AL603.31 — Handle partial, asynchronous and delayed owner responses

**Purpose.** Keep the handoff open until expected owner artifacts arrive or are explicitly waived.

**Inputs.** Owner request IDs; deadlines; partial payloads; retry events; acknowledgement; missing owner list.

**Operations.**
1. Track each owner obligation independently
2. accept idempotent delivery
3. preserve late responses as new events
4. never mark complete merely because available owners replied
5. no timeout converts absence into negative evidence.

**Output.** OwnerResponseLedgerReference.

**Failure and recovery.** Timeout is PENDING/EXPIRED; missing response stays unknown; no automatic closure or owner waiver.

**Verification obligation.** Replay of duplicate/delayed events does not change source identity or count.

### AL603.32 — Handle corrections, revocations and supersession

**Purpose.** Ensure consumers stop using invalidated current artifacts without rewriting history.

**Inputs.** Owner revocation/correction events; affected artifact IDs; superseding revisions; reason; effective time.

**Operations.**
1. Append event references
2. mark current projection stale or revoked according to owner
3. preserve prior projection for historical audit
4. route dependency impact to AL-600
5. do not delete prior reasoning traces.

**Output.** ArtifactLifecycleProjection.

**Failure and recovery.** Unknown lifecycle state blocks current-use claims; historical snapshot remains immutable.

**Verification obligation.** Every consumer can identify the exact event that invalidated its view.

### AL603.33 — Detect cross-artifact dependency conflicts

**Purpose.** Expose when premises or rules in one artifact conflict with another artifact's context or revision.

**Inputs.** Shared premise IDs; rule revisions; context versions; contradiction refs; temporal scopes; dependency graph.

**Operations.**
1. Compare only canonical IDs and versioned dependencies
2. identify same-name/different-identity and same-ID/revision conflict
3. route epistemic contradictions to AL-521 and revision impact to AL-600
4. no local reconciliation.

**Output.** CrossArtifactConflictReport.

**Failure and recovery.** Conflict remains unresolved and visible; no majority vote or source preference inferred.

**Verification obligation.** All detected conflicts include exact artifact and revision pairs.

### AL603.34 — Preserve provenance across transformation chains

**Purpose.** Track every mapping, serialization and projection activity.

**Inputs.** Source artifact; transformation activity; agent/software version; mapping policy; output artifact; timestamps; access policy.

**Operations.**
1. Create a transformation manifest with input/output digests, tool version, mapping version and responsible actor
2. retain source reference and transformation sequence
3. distinguish deterministic transformation from semantic validation.

**Output.** TransformationProvenanceReceipt.

**Failure and recovery.** Missing transformation step makes output lineage incomplete; do not label it equivalent.

**Verification obligation.** An independent reviewer can reconstruct the transformation chain from source to projection.

### AL603.35 — Guarantee deterministic replay where declared

**Purpose.** Reproduce an earlier handoff without applying current schemas or rules by accident.

**Inputs.** Request snapshot; source artifact revisions; mapping version; serializer version; access policy; event sequence.

**Operations.**
1. Replay against pinned versions
2. preserve nondeterminism, external dependencies and unavailable artifacts
3. compare exact outputs only where canonicalization contract defines byte equality
4. otherwise compare semantic manifest.

**Output.** ReplayReceipt with exact inputs and replay class.

**Failure and recovery.** Unavailable historical dependencies yield REPLAY_INCOMPLETE; do not substitute current versions silently.

**Verification obligation.** Replay classification and differences are explicit and repeatable.

### AL603.36 — Enforce read-only consumer boundary

**Purpose.** Prevent a projection consumer from mutating canonical reasoning artifacts.

**Inputs.** Consumer identity; permission profile; requested operations; source owner access policy.

**Operations.**
1. Allow read-only reference, inspection and export
2. route proposed edits to canonical owner workflows
3. reject write-back, memory promotion, inference-rule mutation and argument status change
4. log denied attempts.

**Output.** ReadOnlyConsumptionReceipt.

**Failure and recovery.** Unauthorized mutation request is denied and logged; no hidden side effect occurs.

**Verification obligation.** No AL-603 interface call changes canonical owner state.

### AL603.37 — Route downstream uses to canonical owners

**Purpose.** Ensure consumers use artifact references for their own tasks without treating the handoff as approval.

**Inputs.** Consumer purpose; planning/decision/knowledge/memory requests; artifact bundle; owner map.

**Operations.**
1. Route reasoning inputs to AL-101/AL-107/AL-028
2. memory/claim updates to AL-068/AL-435/AL-050/AL-588
3. formal proof to AL-584/598/599
4. transfer to AL-518
5. scientific appraisal to AL-041/479/520
6. retain AL-575 authorization and AL-586 execution boundaries.

**Output.** OwnerRoutingReceipt.

**Failure and recovery.** Missing destination owner blocks the relevant handoff; AL-603 never accepts, promotes, plans, decides or authorizes.

**Verification obligation.** Each downstream consumer retains its own acceptance criteria and authority.

### AL603.38 — Audit round-trip semantic preservation

**Purpose.** Verify that a serialized and re-imported artifact has not silently changed meaning.

**Inputs.** Original artifact; export; import; source/target schemas; semantic comparison rubric; owner acceptance.

**Operations.**
1. Compare identities, propositions, modes, assumptions, rule semantics, attack relations, scope, provenance, uncertainty, time and lifecycle
2. distinguish byte equality from semantic equivalence
3. preserve reviewer findings.

**Output.** RoundTripPreservationReport.

**Failure and recovery.** Any material semantic delta blocks equivalence; lossy round trip remains explicitly lossy.

**Verification obligation.** Independent review can reproduce the semantic comparison from pinned fixtures.

### AL603.39 — Close a handoff with explicit unresolved obligations

**Purpose.** Determine only whether the interchange request is complete, not whether the reasoning conclusion is true.

**Inputs.** Request snapshot; expected owner set; received artifacts; mapping receipts; graph checks; outstanding conflicts; reviewer disposition.

**Operations.**
1. Verify all required owner artifacts are received, mapped or explicitly NOT_APPLICABLE by authorized owner
2. list opaque extensions, scope mismatches, conflicts and stale refs
3. issue interchange closure classification
4. retain reopen triggers.

**Output.** ReasoningArtifactHandoffClosureRecord.

**Failure and recovery.** Incomplete obligations yield PARTIAL, BLOCKED or OPEN; no COMPLETE based only on available responses.

**Verification obligation.** Independent reviewer can identify what transferred, what did not and what remains unknown.

## 11. Acceptance criteria

A future implementation proposal must demonstrate, at minimum:
- stable canonical identity and immutable source revision pinning;
- lossless preservation of native payloads or explicit opaque retention;
- type-safe mappings for propositions, premise admissions, inference rules, steps, arguments and attack relations;
- explicit inference-mode and argumentation-semantics versioning;
- preservation of assumptions, scope, provenance, uncertainty, failed branches and lifecycle;
- consumer-specific read-only projections with declared purpose and access policy;
- semantic-delta reports for every non-identical transformation;
- deterministic replay only where source contracts define determinism;
- correct handling of multiple extensions, undecided outcomes, stale artifacts, revocations and partial owner responses;
- no writes to canonical owner stores and no bypass of AL-575 authorization or AL-586 execution;
- independently reviewable fixtures and adversarial round-trip tests.

Passing structural schema validation is not proof of argument validity, proof soundness, premise truth, empirical adequacy or conclusion acceptance.

## 12. Maturity and verification boundary

L1 documentary specification only. No interchange runtime, broker, canonical argument store, schema registry, semantic reasoner, graph database, serializer, proof checker, access-control service, API, SQL migration or physical integration is implemented or claimed. No GitHub Actions workflow is added or invoked. All proposed validation scenarios remain NOT_STARTED until executed with recorded fixtures and independent review.

## 13. Normative invariant

`ITHINK_NO_SIMPLIFICATION = TRUE`. No source proposition, premise status, inference mode, rule condition, attack relation, defeat semantics, context, scope, provenance, uncertainty, failed branch, lifecycle event or owner limitation may be removed merely to produce a shorter or more convenient interchange representation. Any summary is a linked projection, never a replacement for the complete canonical artifact.
