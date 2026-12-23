# AL-AR04-414 — Semantic Understanding, Contextual Meaning & Compositional Reasoning

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-413 · **Research dossier:** 113 · **Validation plan:** EXP-327 (84 authored scenarios)  
**Maturity:** L1 specification only. No claim of subjective consciousness, human-equivalent understanding, production implementation or autonomous semantic self-modification.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and central question

AL-414 specifies how IThink constructs, compares, grounds and explains meaning from natural language and multimodal communication.

Central question:

> Given an utterance, document, dialogue or multimodal signal, what situation, proposition, reference, communicative function and set of implications does it express in its context; which parts are explicit, inferred, assumed or unknown; and how can the interpretation be reconstructed and challenged?

Recognition is not understanding. Token detection, entity extraction, a syntactic parse or a graph of word relations can each be correct while the resulting interpretation is wrong. AL-414 therefore connects linguistic structure, context, discourse, world-model candidates and evidence without collapsing them.

## 2. Architectural position and ownership

- **AL-413:** governs source-grounded knowledge formation, hypothesis testing, revision and transfer.
- **AL-414:** constructs semantic interpretations and context-sensitive situation models; it submits new candidate knowledge to AL-413 rather than silently promoting it.
- **AL-411/412:** retain assurance-case and lifecycle/operational evidence ownership.
- **Domain systems:** retain authority over medical, engineering, legal, scientific and other high-consequence conclusions.

AL-414 consumes lexicons, grammars, ontologies, domain knowledge and dialogue history as versioned resources. It does not declare every utterance true, infer speaker intent as certainty, or turn language into physical fact.

## 3. Operational definition of understanding

For AL-414, an interpretation counts as an operationally adequate understanding only when it can provide a traceable account of:

1. **Lexical meaning:** which word senses or multiword expressions are active.
2. **Compositional structure:** how syntax, predicates, arguments, modifiers and operators combine.
3. **Reference:** which entities, events, times, places or discourse objects are being referred to.
4. **Situation:** what entities participate in which events/states and under what conditions.
5. **Context:** who speaks to whom, when, where, with what prior discourse and shared assumptions.
6. **Pragmatics:** what communicative act is performed and what commitments are attributable to each participant.
7. **Epistemic status:** what is asserted, presupposed, reported, inferred, assumed, hypothetical or unknown.
8. **Consequences:** what follows by entailment, what is only defeasible, and what remains speculative.
9. **Alternatives:** which competing readings remain possible and what evidence would discriminate them.
10. **Explanation:** how every material interpretation choice maps to source spans, context and named rules/resources.

This is an engineering acceptance definition, not a claim that the system has subjective experience.

## 4. Semantic layers

The architecture separates, but links, these layers:

- **Lexical:** lemma, morphology, sense, multiword expression, domain register.
- **Syntactic:** constituents, dependency, attachment, coordination, grammatical features.
- **Predicate-argument:** predicates, valency, semantic roles and implicit participants.
- **Frame:** structured situations, roles, participants, instruments, causes and results.
- **Reference:** entity mentions, coreference, deixis, anaphora and discourse referents.
- **Compositional:** operators, negation, quantification, comparison, scope and variable binding.
- **Temporal/modal:** tense, aspect, event/reference/speech time, possibility, necessity, obligation, ability and evidentiality.
- **Discourse:** topic/focus, information status, coherence relations, attribution and speaker commitment.
- **Pragmatic:** dialogue act, indirect speech act, intention hypothesis, irony and conversational function.
- **Grounding:** candidate mapping to world entities, events, observations and multimodal references.
- **Situation model:** integrated entities, events, states, relations, constraints and unresolved gaps.
- **Inference:** entailments, defeasible inferences, assumptions, counterfactuals and clarification needs.

A layer may remain unresolved while other layers are sufficiently understood. The system must not force a complete parse when the evidence does not support one.

## 5. Meaning is not a single graph edge

RDF provides a useful graph data model based on subject-predicate-object triples, but a triple alone does not encode every contextual, modal, temporal, pragmatic or evidential distinction needed for understanding. AL-414 therefore requires qualified propositions and structured contexts in addition to graph relations.

A semantic proposition record:

`SemanticProposition = (proposition_id, predicate, arguments, role_bindings, polarity, quantifier_scope, modality, tense_aspect, event_time, attribution, source_spans, context_snapshot, interpretation_version)`

A context snapshot:

`Context = (context_id, speaker, addressee, participant_set, utterance_time, discourse_location, active_referents, shared_assumptions, prior_turn_refs, domain_context, modality_context, resource_versions)`

A situation model:

`SituationModel = (model_id, entities, events, states, properties, relations, temporal_links, causal_candidates, constraints, source_propositions, unknowns, alternatives, derivation_refs)`

Every representation retains explicit/inferred status and source provenance.

## 6. Composition and scope

Meaning composition must preserve operator scope. For example, “Every engineer did not inspect the machine” may admit readings in which no engineer inspected it or in which not every engineer inspected it. The system must not silently choose one reading if the context does not decide.

Negation, quantification, modality, conditionals, comparison, tense and attribution can alter what a sentence commits its speaker to. Paraphrases must preserve these distinctions or report the semantic loss.

## 7. Context, discourse and pragmatics

Context includes speaker/addressee roles, active entities, time, place, prior turns, domain, communicative goals and shared assumptions. Context is versioned. A later correction may change the current interpretation, but cannot rewrite what an earlier turn meant under its earlier context snapshot.

Speech-act function is distinct from propositional content. A question may contain a proposition but does not assert it. A request may be phrased as a question. A quotation or reported belief is attributed to its speaker, not automatically adopted by IThink.

Speaker intention is an interpretation hypothesis, not privileged access to a person's internal state.

## 8. Grounding and multimodal meaning

Grounding links linguistic references to candidate world entities or events, and may align language with image regions, audio intervals, video frames, gestures, diagrams or sensor observations.

Every alignment retains modality, source locator, synchronization uncertainty and provenance. A sentence mentioning a pump does not prove that a physical pump exists; an image region matching a textual description is evidence of a candidate reference, not automatic identity proof.

Fictional, hypothetical, metaphorical and counterfactual entities remain representable without being inserted into the physical-world inventory as actual objects.

## 9. Inference classes

AL-414 distinguishes:
- **ENTAILMENT:** follows from the represented premises under a named formal rule/semantics.
- **CONTEXTUAL_INFERENCE:** supported by context but defeasible.
- **ASSUMPTION:** introduced to make an interpretation possible; explicitly declared.
- **HYPOTHESIS:** candidate explanation requiring evidence/testing.
- **SPECULATION:** weakly supported possibility.
- **UNKNOWN:** not resolved from available information.
- **CONTRADICTED:** incompatible with specified premises under declared scope.
- **NOT_APPLICABLE:** the interpretation dimension does not apply.

Temporal succession is not causation. A causal conjunction in language is not independent proof of a physical mechanism. Presupposition, assertion, quotation, reported belief and speaker commitment must remain distinguishable.

## 10. Algorithms AL414.01–AL414.36

### AL414.01 — Segment communicative units
Identify utterances, clauses, propositions, discourse segments, multimodal references and boundaries while retaining original offsets and speaker attribution.

### AL414.02 — Resolve lexical candidates
Enumerate possible lexical senses, morphology, part of speech, domain usage and source language without prematurely selecting one sense.

### AL414.03 — Select contextual lexical sense
Rank and retain sense candidates using syntax, local context, discourse history, domain and world-model compatibility; preserve unresolved alternatives.

### AL414.04 — Construct syntactic dependency representation
Represent constituents, dependencies, scope-bearing operators, coordination, attachment ambiguity and grammatical features with source alignment.

### AL414.05 — Build predicate-argument structure
Map predicates to typed argument positions, semantic roles, optional participants, implicit arguments and valency constraints.

### AL414.06 — Instantiate semantic frames
Represent described situations with frame roles, participants, instruments, locations, causes, results and frame-to-frame relations.

### AL414.07 — Resolve entity mentions and coreference
Link pronouns, descriptions, names and ellipsis to candidate discourse entities while retaining competing antecedents and confidence rationale.

### AL414.08 — Resolve deixis and indexicals
Interpret here, there, now, then, I, you, this and similar expressions relative to speaker, addressee, time, place and discourse context.

### AL414.09 — Compose clause meaning
Combine predicate, arguments, modifiers, operators and quantifiers into a structured proposition while preserving scope ambiguity.

### AL414.10 — Represent negation and polarity
Determine what is negated, polarity items, double negation, denial versus absence and the scope of negative operators.

### AL414.11 — Represent modality and evidentiality
Separate possibility, necessity, ability, obligation, permission, intention, belief, report, inference and direct observation.

### AL414.12 — Represent tense, aspect and event time
Distinguish event time, reference time, speech time, duration, completion, repetition, state and temporal ordering.

### AL414.13 — Represent quantification and reference
Distinguish all, some, none, most, exactly, at least, generic statements, definiteness, specificity and variable binding.

### AL414.14 — Represent comparison and degree
Model comparative standards, scales, thresholds, equality, superlatives, approximation and omitted comparison arguments.

### AL414.15 — Interpret conditionals and counterfactuals
Represent antecedent, consequent, factuality, hypothetical status, temporal relation and assumptions without converting them into observed facts.

### AL414.16 — Resolve discourse relations
Represent cause, explanation, contrast, concession, elaboration, sequence, condition, evidence and attribution between discourse units.

### AL414.17 — Track topic, focus and information structure
Distinguish what is presupposed, asserted, contrasted, foregrounded, backgrounded and newly introduced.

### AL414.18 — Infer omitted but licensed content
Recover ellipsis, implicit arguments and bridging relations only when context licenses them; mark inferred material separately from explicit text.

### AL414.19 — Interpret idioms and multiword expressions
Detect non-compositional or partially compositional expressions and preserve literal readings when ambiguity remains.

### AL414.20 — Interpret metaphor and figurative language
Map source and target domains, identify projected properties and explicitly prevent metaphorical mappings from becoming literal world facts.

### AL414.21 — Interpret speech acts and communicative function
Distinguish assertion, question, request, command, offer, promise, refusal, greeting, correction and expressive functions.

### AL414.22 — Model speaker stance and commitment
Track who commits to which proposition, attribution, quotation, reported belief, irony, uncertainty and disagreement.

### AL414.23 — Reconstruct discourse situation
Build a context model containing participants, goals, shared assumptions, active entities, time, place, channel and prior turns.

### AL414.24 — Integrate multimodal grounding
Align text with images, diagrams, audio, video, gestures and sensor observations while recording modality-specific uncertainty and provenance.

### AL414.25 — Ground descriptions in world-model candidates
Map semantic descriptions to possible entities, events, processes and relations without treating linguistic reference as proof of physical existence.

### AL414.26 — Check semantic type and selection constraints
Detect incompatible argument types, impossible role assignments, unit mismatches and category errors; distinguish anomaly from figurative use.

### AL414.27 — Compose multi-sentence situation model
Integrate propositions into a coherent event/state model with participants, temporal links, causal candidates, conditions and unresolved gaps.

### AL414.28 — Detect contradictions and presupposition conflicts
Identify direct contradiction, scope-dependent conflict, inconsistent reference, violated presupposition and apparent conflict explained by context.

### AL414.29 — Generate alternative interpretations
Construct materially distinct parses or situation models for unresolved ambiguity and identify evidence that would discriminate them.

### AL414.30 — Test interpretation against context and knowledge
Check coherence, entailments, contradictions, source claims, domain constraints and known facts while keeping textual entailment distinct from world truth.

### AL414.31 — Derive consequences and answerable implications
Compute bounded implications from the selected interpretation and label entailment, assumption, defeasible inference or speculation separately.

### AL414.32 — Ask targeted clarification questions
Identify the smallest missing contextual variable that changes interpretation and formulate a focused clarification when needed.

### AL414.33 — Explain the constructed meaning
Produce a traceable explanation connecting source spans, lexical senses, structures, roles, context, assumptions and unresolved alternatives.

### AL414.34 — Compare paraphrases and translation meaning
Compare propositions, roles, scope, modality, presupposition and discourse function across paraphrases or languages; record semantic loss.

### AL414.35 — Update contextual model without rewriting history
Append new dialogue/world context, revise active hypotheses and preserve the context snapshot used for earlier interpretations.

### AL414.36 — Emit semantic understanding dossier
Provide the structured interpretation, alternatives, grounding, evidence, uncertainty, entailments, questions and review boundaries.

## 11. Invariants INV414-01–INV414-49

1. **INV414-01:** Every semantic unit retains a locator into its original source or an explicit reason why exact alignment is unavailable.
2. **INV414-02:** Lexical ambiguity is preserved until contextual evidence supports sense selection.
3. **INV414-03:** Word identity, lexical sense and referent identity are distinct entities.
4. **INV414-04:** Syntax and semantic interpretation are separately represented and linked.
5. **INV414-05:** Predicate-argument roles are not inferred from word order alone when grammar permits alternatives.
6. **INV414-06:** Frame roles retain the predicate/frame version and evidence that licensed their assignment.
7. **INV414-07:** Coreference links retain antecedent alternatives when resolution is ambiguous.
8. **INV414-08:** Deictic expressions are interpreted relative to an explicit context snapshot.
9. **INV414-09:** Compositional meaning preserves operator scope and unresolved scope ambiguity.
10. **INV414-10:** Negation scope is explicit and cannot be dropped during paraphrase.
11. **INV414-11:** Absence, negation, denial and lack of evidence are distinct states.
12. **INV414-12:** Modality, evidentiality and speaker commitment remain separate dimensions.
13. **INV414-13:** Reported claims are attributed to their source speaker and are not adopted as system beliefs by default.
14. **INV414-14:** Tense, aspect, event time and reference time are not collapsed into one timestamp.
15. **INV414-15:** Quantifier scope and binding are preserved when they affect truth conditions.
16. **INV414-16:** Generic statements are not automatically interpreted as universal quantified claims.
17. **INV414-17:** Comparative meaning records scale, standard and threshold when recoverable.
18. **INV414-18:** Counterfactual premises are not represented as observed events.
19. **INV414-19:** Discourse relations are represented with direction and source spans.
20. **INV414-20:** Presupposed content is distinguished from asserted content.
21. **INV414-21:** Implicit arguments and ellipsis completions are marked as inferred rather than explicit.
22. **INV414-22:** Idiomatic and figurative interpretations do not erase viable literal alternatives.
23. **INV414-23:** Metaphorical properties are not transferred to literal world entities without independent evidence.
24. **INV414-24:** Speech-act function is distinct from propositional content.
25. **INV414-25:** Speaker intention is a hypothesis unless directly established by communicative context or explicit statement.
26. **INV414-26:** Irony, sarcasm and indirect speech acts preserve alternative literal readings where unresolved.
27. **INV414-27:** Multimodal alignment records source modality, locator and synchronization uncertainty.
28. **INV414-28:** Textual reference to an entity does not prove that the entity exists in the physical world.
29. **INV414-29:** Semantic type violations are reported without automatically rejecting metaphor, fiction or deliberate category play.
30. **INV414-30:** Situation models distinguish entities, events, states, properties, relations and time intervals.
31. **INV414-31:** Temporal order does not automatically establish causal order.
32. **INV414-32:** Causal discourse markers are represented separately from independently verified causal mechanisms.
33. **INV414-33:** Contradictions are evaluated with scope, time, speaker, modality and context before being declared.
34. **INV414-34:** Alternative interpretations remain available with their discriminating evidence requirements.
35. **INV414-35:** Textual entailment, contextual inference, defeasible assumption and world truth are distinct verdict classes.
36. **INV414-36:** Implications are derived only from explicit premises and named inference rules.
37. **INV414-37:** Clarification questions target the minimal unresolved variable that changes the interpretation.
38. **INV414-38:** Explanations link every material interpretation choice to evidence, rules or declared assumptions.
39. **INV414-39:** Paraphrase equivalence requires preservation of roles, scope, modality, reference and discourse function.
40. **INV414-40:** Translation comparison records untranslatable distinctions and semantic loss rather than hiding them.
41. **INV414-41:** Context updates are versioned and do not rewrite earlier interpretation snapshots.
42. **INV414-42:** Semantic model versions and lexical resource versions are recorded for reproducibility.
43. **INV414-43:** Read-only semantic projections do not mutate source or authoritative knowledge.
44. **INV414-44:** Unknown, ambiguous, underspecified, contradictory and not-applicable meanings remain distinct.
45. **INV414-45:** High-consequence interpretation is not treated as domain diagnosis, professional advice or authorization.
46. **INV414-46:** Generated interpretation is not used as independent evidence to validate itself.
47. **INV414-47:** Summaries preserve material qualifiers, negation, uncertainty and attribution.
48. **INV414-48:** AL-414 does not claim subjective consciousness or human-equivalent understanding.
49. **INV414-49:** Every interpretation can be traced back to the source, context snapshot and derivation path.

## 12. Transient read-only projections

- **`LexicalSenseAndSourceAlignmentProjection`** — Source spans, candidate senses, selected sense, morphology and contextual evidence.
- **`SyntacticAndPredicateArgumentProjection`** — Constituency/dependency structure, predicates, arguments and semantic roles.
- **`SemanticFrameAndParticipantProjection`** — Frames, role fillers, frame relations and participant constraints.
- **`ReferenceCoreferenceAndDeixisProjection`** — Mention chains, candidate referents, indexicals and context anchors.
- **`ScopeModalityAndTemporalMeaningProjection`** — Negation, quantifiers, modality, evidentiality, tense, aspect and event-time relations.
- **`DiscourseAndCommunicativeFunctionProjection`** — Dialogue acts, speaker commitments, information structure and discourse relations.
- **`MultimodalGroundingAndSituationProjection`** — Cross-modal alignment and the reconstructed entities, events, states and relations.
- **`InterpretationAlternativesAndConflictProjection`** — Alternative readings, ambiguity, contradiction, presupposition and discriminating evidence.
- **`EntailmentInferenceAndClarificationProjection`** — Entailed content, defeasible inference, assumptions, answerable implications and clarification needs.
- **`SemanticUnderstandingDossierProjection`** — Complete source-linked interpretation, context, uncertainty, explanation and review boundary.

Each projection is reproducible from identified source spans, context snapshot, semantic resource versions, algorithm version and a declared cutoff. It does not mutate authoritative knowledge or source records.

## 13. Verdict vocabulary

- `PASS`
- `LEXEME_REFERENT_COLLAPSE`
- `ROLE_ASSIGNMENT_UNJUSTIFIED`
- `FRAME_ROLE_UNGROUNDED`
- `MORPHOLOGY_LOSS`
- `SOURCE_ALIGNMENT_MISSING`
- `COREFERENCE_FORCED`
- `DEIXIS_CONTEXT_MISSING`
- `SCOPE_COLLAPSE`
- `NEGATION_LOSS`
- `IMPLICIT_CONTENT_MISLABELED`
- `ATTRIBUTION_COLLAPSE`
- `TEMPORAL_CAUSALITY_CONFUSION`
- `COUNTERFACTUAL_FACTUALIZED`
- `DISCOURSE_RELATION_LOSS`
- `PRAGMATIC_OVERCOMMITMENT`
- `METAPHOR_LITERALIZATION`
- `MODAL_ALIGNMENT_OVERCLAIM`
- `FICTION_REALITY_COLLAPSE`
- `GROUNDING_REJECTION_OVERREACH`
- `CONTEXT_INSENSITIVE_CONTRADICTION`
- `ALTERNATIVE_SUPPRESSION`
- `SITUATION_TRACEABILITY_GAP`
- `INFERENCE_CLASS_COLLAPSE`
- `UNSUPPORTED_ENTAILMENT`
- `CLARIFICATION_REQUIRED`
- `EXPLANATION_UNGROUNDED`
- `PARAPHRASE_ATTRIBUTION_DRIFT`
- `SEMANTIC_EQUIVALENCE_FALSE`
- `CONTEXT_HISTORY_MUTATION`
- `SELF_VALIDATION_LOOP`
- `CONSCIOUSNESS_OVERCLAIM`
- `QUALIFIER_SUMMARY_LOSS`
- `NOT_ASSESSABLE` — source, context or resource data are insufficient for a bounded assessment.

Verdicts describe interpretation integrity, not the truth of a source statement or authorization to act on it.

## 14. Research dossier 113

See `docs/sources/113_SEMANTIC_UNDERSTANDING_CONTEXT_AND_COMPOSITION.md`.

Grounding references:
- W3C RDF 1.1 Concepts and Abstract Syntax: graph data model and triples; useful but insufficient alone for full contextual semantics.
- FrameNet / Frame Semantics: lexical units evoke frames with participant roles and relations.
- ISO 24617-2:2020: multidimensional dialogue-act annotation and semantic-unit segmentation; confirmed current in 2026.
- W3C RDF Primer: distinction between a common graph syntax and agreement about the semantics of relations.

These sources inform components and data structures; none defines the exact AL-414 architecture or proves machine consciousness.

## 15. Acceptance criteria

1. Lexical, syntactic, compositional, referential, discourse and pragmatic layers are separately inspectable and linked.
2. Ambiguity and competing readings remain explicit where context does not resolve them.
3. Negation, quantifier scope, modality, tense, aspect, attribution and counterfactual status survive composition and paraphrase.
4. Entity grounding and multimodal alignment preserve source locators and uncertainty.
5. Textual content, contextual inference, assumption, hypothesis and world truth remain distinct.
6. Situation models integrate multiple sentences without erasing speaker, time or source boundaries.
7. Contradictions are evaluated against scope, context, attribution and modality.
8. Derived implications identify premises and inference rules.
9. Clarification targets the minimum unresolved variable that changes the interpretation.
10. Every material interpretation decision is reproducible and explainable.
11. Context and resource updates preserve historical interpretation snapshots.
12. No claim of subjective consciousness or human-equivalent understanding is made.

## 16. Status

Owner review NOT_STARTED. Runtime API/schema inspection NOT_STARTED. Implementation NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
