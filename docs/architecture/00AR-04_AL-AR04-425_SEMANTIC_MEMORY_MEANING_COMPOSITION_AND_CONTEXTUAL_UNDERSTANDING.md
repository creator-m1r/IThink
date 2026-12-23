# AL-AR04-425 — Semantic Memory, Meaning Composition & Contextual Understanding

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-424 · **Research dossier:** 124 · **Validation plan:** EXP-338 (84 authored scenarios)  
**Maturity:** L1 specification only. No production semantic parser, discourse engine, lexical database, runtime or empirical validation is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-425 specifies how IThink transforms linguistic and other symbolic signals into structured, compositional, contextual and provenance-bearing meaning representations. It must move beyond word recognition and association: the system must represent how words, grammatical constructions, predicates, participants, operators, discourse and context jointly constrain an interpretation.

The output is not merely a paraphrase. It is an inspectable semantic structure with source alignment, alternative readings, explicit inference layers, grounding candidates, uncertainty and revision history.

## 2. Architectural ownership

- **AL-414:** semantic interpretation and contextual meaning primitives.
- **AL-415:** logical, causal and counterfactual reasoning.
- **AL-418:** episodic records and temporal experience.
- **AL-420:** cognitive orchestration and module coordination.
- **AL-421:** metacognitive quality assessment and uncertainty.
- **AL-423:** typed world-model entities, relations, events and states.
- **AL-424:** concept formation, abstraction and concept hierarchies.
- **AL-425:** language-to-meaning composition, reference, discourse, pragmatics, semantic memory records and contextual reinterpretation.
- **AL-413:** durable knowledge and memory governance.
- **AL-416 / AL-386:** action authorization and operational risk authority.

AL-425 does not own general world truth, causal proof, concept creation or action authorization. It creates semantic interpretations of communicative artifacts and links them to the world model as candidates. AL-423 owns the world representation; AL-424 owns concept structures; AL-415 performs specialist reasoning; AL-413 governs durable promotion.

## 3. What does it mean to understand an utterance?

For IThink, an operationally testable understanding is the ability to produce a structured interpretation that:
1. preserves the original signal and exact evidence spans;
2. identifies relevant linguistic units and viable lexical/syntactic analyses;
3. composes constituent meanings using explicit rules;
4. represents entities, predicates, events, roles, properties and operators;
5. resolves or preserves reference ambiguity;
6. models tense, aspect, time, modality, negation and quantifier scope;
7. distinguishes asserted content from presupposition, implication, quotation and hypothesis;
8. integrates discourse and speaker perspective;
9. grounds references against concepts and world-model candidates without converting mention into fact;
10. explains alternatives, uncertainty, limitations and the evidence for its selected reading;
11. revises interpretation when context changes while preserving history;
12. transfers the interpretation into a requested task representation without losing material distinctions.

Fluent output alone is not evidence that these operations succeeded. A system may produce a plausible sentence while having misidentified the speaker, negation scope, referent or hypothetical status.

## 4. Meaning composition

Compositionality means that the meaning of a complex expression is systematically constrained by the meanings of its parts and the way they are combined. It is essential for systematic generalization, but a simplistic rule that every expression is only the sum of independent word meanings is insufficient: idioms, constructions, context, coercion, metaphor, ellipsis and pragmatic enrichment require additional mechanisms.

AL-425 therefore uses a layered composition process:
- lexical and morphological interpretation;
- syntactic and constructional structure;
- predicate frames and semantic roles;
- phrase and clause composition;
- operator scope and proposition structure;
- reference and discourse integration;
- pragmatic interpretation;
- world-model grounding;
- task-specific projection.

Each stage preserves its inputs and alternatives. A later stage may refine an earlier interpretation, but cannot rewrite the source evidence.

## 5. Semantic record model

A semantic record contains, as applicable:
- utterance/document/turn identity and source offsets;
- speaker, addressee, quotation and attribution boundaries;
- language, modality, register, domain and communicative task;
- lexical candidates, morphology and parse candidates;
- predicates, arguments, roles, entities, events and states;
- properties, quantities, units, relations and semantic types;
- tense, aspect, temporal anchors and temporal relations;
- polarity, quantification, modality, focus and scope;
- reference, coreference, anaphora, deixis and ellipsis;
- speech act and communicative intent;
- assertion, presupposition, entailment, implicature, inference and hypothetical content;
- discourse relations and context snapshot;
- grounding candidates to AL-423 and concept references to AL-424;
- evidence, confidence decomposition, unresolved alternatives and version lineage.

The representation must preserve distinctions rather than flattening every element into one generic graph edge or one prose summary.

## 6. Epistemic layers

The system must distinguish:
- **source text:** what was actually observed or supplied;
- **assertion:** what a speaker explicitly presents as content;
- **attribution:** who said, believed, denied, questioned or quoted it;
- **presupposition:** content treated as background by the construction;
- **entailment:** content that follows under the selected formal interpretation;
- **implicature:** context-dependent communicative inference;
- **system inference:** a conclusion generated by IThink;
- **hypothetical content:** content inside a conditional, counterfactual or imagined scenario;
- **grounding candidate:** a proposed connection to an entity or event in AL-423;
- **verified world assertion:** a separately evidenced and governed world-model record.

These layers must never be silently collapsed. A sentence may assert a false claim; understanding what it says is not the same as accepting it as true.

## 7. Reference, context and discourse

Reference resolution is a constrained inference problem. Pronouns, descriptions, names, demonstratives and indexicals can have multiple candidates. The nearest noun or most frequent entity is not automatically the correct referent.

Context includes speaker, addressee, discourse history, time, location, task, domain and shared knowledge. The system must identify which context fields are observed, supplied, inferred or unknown. Deictic expressions such as “here” and “now” require explicit anchors or remain unresolved.

Discourse integration preserves who said what, in which turn, under what perspective, and how propositions relate. Quoted speech does not become the current speaker's commitment. Different perspectives are not automatically contradictions.

## 8. Scope, modality and time

Negation, quantifiers, modality, focus and conditionals may have different scopes, producing materially different meanings. The representation must preserve alternatives when scope is ambiguous.

Tense and aspect are not interchangeable. “Has been operating”, “operated”, “usually operates” and “will operate” encode different temporal and aspectual commitments. Relative time must be anchored to discourse context; the system must not invent a calendar date.

Epistemic possibility, deontic obligation, dynamic ability and circumstantial possibility are distinct. A command or request is a speech act, not proof of authority or permission to execute it.

## 9. Pragmatics, idioms and non-literal language

The interpretation pipeline handles conventional idioms, metaphors, irony, indirect requests, presupposition and conversational implicature. It records both literal and non-literal candidates when useful, the contextual evidence for selecting a reading and the mapping that supports figurative interpretation.

Pragmatic inferences remain defeasible. The system must not present them as explicit source statements or logical entailments.

## 10. Grounding and semantic memory

AL-425 may link a textual referent to an AL-423 entity or event and use AL-424 concepts to interpret category language. Such a link is a candidate resolution, not proof that the described object exists or that the speaker's claim is true.

Transient discourse state supports immediate interpretation and reference continuity. Durable semantic memory stores versioned, provenance-bearing records only through AL-413 governance. New context may create a revised interpretation while retaining the earlier one, the reason for revision and the dependency impact.

## 11. Algorithms AL425.01–AL425.36

### AL425.01 — Establish interpretation task and communicative context
Declare language, modality, task, audience, discourse window, domain, expected output, temporal frame and permissible assumptions.

### AL425.02 — Segment incoming signal into linguistic units
Identify utterance boundaries, tokens, morphemes, clauses and discourse units while preserving offsets and original signal references.

### AL425.03 — Resolve lexical candidates and polysemy
Generate context-sensitive word-sense candidates with lexical evidence, domain, register and unresolved alternatives.

### AL425.04 — Interpret morphology and grammatical features
Extract inflection, derivation, tense, aspect, mood, number, gender, case, person and agreement without collapsing form into meaning.

### AL425.05 — Construct syntactic dependency and constituent structures
Build alternative parses with attachment, scope and dependency evidence; preserve ambiguity when parses remain viable.

### AL425.06 — Resolve predicate frames and argument structure
Identify predicates, valency, argument slots, semantic roles, optional adjuncts and omitted arguments.

### AL425.07 — Construct typed semantic atoms
Represent entities, properties, events, states, relations, quantities, locations, times, processes and abstract objects as typed candidates.

### AL425.08 — Compose phrase-level meaning
Combine constituent meanings using syntactic structure, lexical frames, operators and construction-specific rules.

### AL425.09 — Compose clause and proposition meaning
Build structured propositions with predicate, participants, polarity, quantification, modality, time, aspect and evidential status.

### AL425.10 — Resolve semantic scope and operator interactions
Represent scope alternatives for negation, quantifiers, modality, conditionals, focus and intensional operators.

### AL425.11 — Resolve reference and entity coreference
Link pronouns, names, descriptions and demonstratives to candidate referents with discourse and world-model evidence.

### AL425.12 — Resolve deixis and indexical expressions
Interpret here, there, now, then, I, you and demonstratives relative to explicit speaker, addressee, time and spatial anchors.

### AL425.13 — Resolve anaphora and discourse dependencies
Connect anaphoric expressions to antecedents and preserve unresolved candidates where reference is ambiguous.

### AL425.14 — Reconstruct ellipsis and omitted semantic material
Infer omitted constituents only when licensed by syntax, discourse or conventional construction; mark reconstructed content as inferred.

### AL425.15 — Interpret tense, aspect and temporal relations
Construct temporal intervals, event ordering, duration, habituality, completion and viewpoint without assuming calendar dates absent anchors.

### AL425.16 — Interpret modality, possibility and obligation
Represent epistemic, deontic, dynamic and circumstantial modality as distinct operators and preserve their scope.

### AL425.17 — Interpret negation, exclusion and quantification
Represent logical polarity, negative quantifiers, restricted domains and exceptions; distinguish absence of assertion from explicit negation.

### AL425.18 — Interpret conditionals, counterfactuals and alternatives
Represent antecedent, consequent, hypothetical worlds, factuality status and dependencies without asserting hypothetical content as actual.

### AL425.19 — Interpret speech acts and communicative intent
Distinguish assertion, question, request, command, promise, warning, suggestion, refusal and performative act from propositional content.

### AL425.20 — Interpret presupposition and pragmatic implication
Extract presupposed, entailed, implicated and conversationally inferred content as distinct epistemic layers.

### AL425.21 — Interpret idioms, metaphors and non-literal constructions
Recognize conventional multiword meaning and figurative mapping; preserve literal candidate and explain non-literal interpretation.

### AL425.22 — Interpret discourse relations and coherence
Represent elaboration, contrast, cause, explanation, concession, sequence, condition and topic continuity with evidence.

### AL425.23 — Integrate sentence meaning across discourse
Combine propositions into a discourse model while retaining speaker, source, temporal order, quotation boundaries and local context.

### AL425.24 — Ground semantic structures in the world model
Link semantic candidates to AL-423 entities, events and relations without treating textual mention as proof of real-world existence.

### AL425.25 — Integrate concept knowledge into interpretation
Use AL-424 concepts, definitions, hierarchy and context views to resolve category references and domain terminology.

### AL425.26 — Detect semantic ambiguity and generate alternatives
Enumerate lexical, syntactic, referential, scope, temporal, modal and pragmatic interpretations with discriminating evidence.

### AL425.27 — Select or retain interpretations using evidence
Rank candidates using explicit evidence and task criteria; retain multiple interpretations when differences are unresolved or consequential.

### AL425.28 — Check compositional consistency and semantic constraints
Verify type compatibility, argument completeness, selectional constraints and construction rules; do not mistake plausibility for grammatical entailment.

### AL425.29 — Check contradiction and compatibility across discourse
Compare propositions under aligned scope, time, modality, speaker and reference; distinguish genuine contradiction from perspective or context shift.

### AL425.30 — Track source, speaker and commitment attribution
Record who said, believed, questioned, denied, quoted or endorsed each proposition and whether the system itself commits to it.

### AL425.31 — Generate structured meaning explanations
Explain the selected interpretation through lexical senses, syntactic structure, semantic composition, context and grounding evidence.

### AL425.32 — Translate between languages and representational forms
Map semantic structures across languages or formats while preserving distinctions, uncertainty, roles, scope and source-specific wording.

### AL425.33 — Update semantic memory and discourse state
Store governed, provenance-bearing interpretation records and update transient discourse state without silently promoting assertions to facts.

### AL425.34 — Revise interpretations after new context
Re-evaluate prior references, senses, scope and discourse links when later information changes interpretation; preserve prior versions and rationale.

### AL425.35 — Assess interpretation completeness and limits
Identify unresolved references, missing premises, ambiguous operators, unsupported world links and information lost in the chosen representation.

### AL425.36 — Replay semantic interpretation end to end
Reconstruct the interpretation from source offsets, parser and lexicon versions, composition rules, context snapshot and grounding decisions.

## 12. Invariants INV425-01–INV425-56

1. **INV425-01:** Every interpretation declares task, language, modality and context boundary.
2. **INV425-02:** Original signal and source offsets remain recoverable.
3. **INV425-03:** Tokenization does not erase morphology or source segmentation.
4. **INV425-04:** Lexical polysemy retains viable sense alternatives until evidence discriminates.
5. **INV425-05:** Morphological form is not confused with pragmatic intention.
6. **INV425-06:** Alternative syntactic parses remain available when ambiguity is unresolved.
7. **INV425-07:** Predicate argument slots and semantic roles are typed and explicit.
8. **INV425-08:** Semantic atoms distinguish entities, events, states, properties and abstract objects.
9. **INV425-09:** Phrase composition records the rule and immediate constituents used.
10. **INV425-10:** Clause propositions preserve polarity, quantification, modality, time and aspect.
11. **INV425-11:** Operator scope ambiguity is represented rather than silently linearized.
12. **INV425-12:** Textual mention does not prove real-world existence or truth.
13. **INV425-13:** Coreference links retain candidate referents and evidence.
14. **INV425-14:** Deictic expressions require explicit or unresolved anchors.
15. **INV425-15:** Anaphora is not resolved solely by nearest-token proximity.
16. **INV425-16:** Elliptical reconstruction is marked as inferred rather than observed text.
17. **INV425-17:** Tense and aspect are not collapsed into a single timestamp.
18. **INV425-18:** Epistemic, deontic and dynamic modality remain distinct.
19. **INV425-19:** Absence of assertion is not explicit negation.
20. **INV425-20:** Counterfactual content is not asserted as actual-world fact.
21. **INV425-21:** Speech act is distinct from proposition content.
22. **INV425-22:** Requests and commands do not become authorized action instructions.
23. **INV425-23:** Presupposition, entailment, implicature and inference remain distinct.
24. **INV425-24:** Idiomatic meaning is distinguished from literal composition.
25. **INV425-25:** Figurative interpretation retains its mapping and disanalogy evidence.
26. **INV425-26:** Discourse relations carry source spans and relation confidence.
27. **INV425-27:** Quoted or reported speech preserves speaker and attribution boundaries.
28. **INV425-28:** Discourse integration preserves temporal and speaker perspective.
29. **INV425-29:** Grounding to AL-423 is a candidate link, not proof of truth.
30. **INV425-30:** AL-424 concept use preserves concept version and context.
31. **INV425-31:** Ambiguous interpretations are retained when consequential.
32. **INV425-32:** Candidate ranking exposes evidence and task criteria.
33. **INV425-33:** Type compatibility does not prove real-world plausibility.
34. **INV425-34:** Selectional preference is defeasible, not an absolute truth rule.
35. **INV425-35:** Contradiction checks align scope, time, modality and speaker.
36. **INV425-36:** Different perspectives are not automatically contradictory.
37. **INV425-37:** Every proposition records source and commitment attribution.
38. **INV425-38:** Interpretation explanations identify decisive evidence and alternatives.
39. **INV425-39:** Cross-language mapping preserves untranslatable distinctions and uncertainty.
40. **INV425-40:** Transient discourse state is separate from durable semantic memory.
41. **INV425-41:** Interpretation memory promotion requires AL-413 governance.
42. **INV425-42:** New context may revise prior interpretation without erasing its history.
43. **INV425-43:** Interpretation completeness declares unresolved references and premises.
44. **INV425-44:** Confidence is decomposed by lexical, syntactic, referential and pragmatic layer.
45. **INV425-45:** Semantic ambiguity cannot be hidden behind one scalar score.
46. **INV425-46:** System-generated paraphrase is not substituted for original evidence.
47. **INV425-47:** Composition rules are versioned and replayable.
48. **INV425-48:** Resource-bounded candidate search reports incompleteness.
49. **INV425-49:** Parser agreement is not independent proof of interpretation.
50. **INV425-50:** Semantic structures preserve exact quantifier and negation scope.
51. **INV425-51:** Temporal interpretation does not invent an anchor date.
52. **INV425-52:** System understanding is not inferred solely from fluent output.
53. **INV425-53:** Semantic records distinguish literal, inferred, presupposed and hypothetical content.
54. **INV425-54:** World-model updates require separate evidence and governance.
55. **INV425-55:** Interpretation correction records who corrected what and why.
56. **INV425-56:** Every final interpretation can be traced to source and rule versions.

## 13. Transient read-only projections

- **`UtteranceStructureProjection`** — Source spans, tokenization, morphology, clauses and alternative parses.
- **`LexicalSenseProjection`** — Lexical candidates, sense evidence, domain/register and unresolved polysemy.
- **`PredicateFrameProjection`** — Predicates, argument slots, semantic roles, adjuncts and ellipsis candidates.
- **`CompositionalMeaningProjection`** — Phrase/clause constituents, composition rules, typed atoms and proposition graph.
- **`ScopeAndOperatorProjection`** — Negation, quantifiers, modality, conditionals, focus and scope alternatives.
- **`ReferenceResolutionProjection`** — Coreference, anaphora, deixis, candidate referents and grounding evidence.
- **`DiscourseContextProjection`** — Speaker turns, quotations, temporal anchors, discourse relations and topic state.
- **`PragmaticLayerProjection`** — Speech acts, presuppositions, entailments, implicatures and figurative mappings.
- **`InterpretationAlternativesProjection`** — Candidate readings, evidence, uncertainty, contradictions and selection rationale.
- **`SemanticLineageProjection`** — Source spans, lexicon/parser/rule versions, context snapshots, revisions and governance state.

## 14. Verdict vocabulary

- `PASS`
- `TASK_CONTEXT_MISSING`
- `SOURCE_SPAN_LOST`
- `MORPHOLOGY_COLLAPSED`
- `SENSE_AMBIGUITY_HIDDEN`
- `PARSE_ALTERNATIVE_DROPPED`
- `ARGUMENT_ROLE_MISSING`
- `SEMANTIC_TYPE_COLLAPSED`
- `COMPOSITION_RULE_UNRECORDED`
- `PROPOSITION_OPERATOR_MISSING`
- `SCOPE_AMBIGUITY_HIDDEN`
- `MENTION_AS_EXISTENCE`
- `COREFERENCE_UNSUPPORTED`
- `DEICTIC_ANCHOR_MISSING`
- `ANTECEDENT_UNSUPPORTED`
- `ELLIPSIS_AS_OBSERVATION`
- `TENSE_ASPECT_COLLAPSED`
- `MODALITY_TYPE_COLLAPSED`
- `NEGATION_MISREAD`
- `COUNTERFACTUAL_AS_FACT`
- `SPEECH_ACT_COLLAPSED`
- `COMMAND_AS_AUTHORIZATION`
- `PRAGMATIC_LAYER_COLLAPSED`
- `IDIOM_LITERAL_ONLY`
- `FIGURATIVE_MAPPING_MISSING`
- `DISCOURSE_RELATION_UNSUPPORTED`
- `ATTRIBUTION_BOUNDARY_LOST`
- `PERSPECTIVE_LOST`
- `GROUNDING_OVERCLAIMED`
- `CONCEPT_VERSION_MISSING`
- `ALTERNATIVE_READING_MISSING`
- `SELECTION_EVIDENCE_MISSING`
- `PLAUSIBILITY_AS_ENTAILMENT`
- `SELECTIONAL_RULE_ABSOLUTIZED`
- `CONTRADICTION_SCOPE_MISMATCH`
- `PERSPECTIVE_CONFLICT_MISCAST`
- `SOURCE_COMMITMENT_MISSING`
- `EXPLANATION_INCOMPLETE`
- `CROSS_LANGUAGE_LOSS`
- `MEMORY_LAYER_COLLAPSED`
- `GOVERNANCE_REQUIRED`
- `HISTORY_OVERWRITTEN`
- `COMPLETENESS_OVERCLAIMED`
- `CONFIDENCE_UNCALIBRATED`
- `AMBIGUITY_HIDDEN`
- `SOURCE_PARAPHRASE_SUBSTITUTED`
- `REPLAY_UNAVAILABLE`
- `SEARCH_BUDGET_EXHAUSTED`
- `SCOPE_ERROR`
- `TEMPORAL_ANCHOR_INVENTED`
- `FLUENCY_AS_UNDERSTANDING`
- `EPISTEMIC_LAYER_COLLAPSED`
- `WORLD_FACT_PROMOTION_UNSUPPORTED`
- `CORRECTION_PROVENANCE_MISSING`
- `NOT_ASSESSABLE`
- `UNKNOWN`

## 15. Research dossier 124

See `docs/sources/124_SEMANTIC_MEMORY_MEANING_COMPOSITION_AND_CONTEXTUAL_UNDERSTANDING.md`.

## 16. Acceptance criteria

1. Original source and offsets are preserved.
2. Lexical, morphological and syntactic alternatives remain available.
3. Phrase and clause composition is explicit and replayable.
4. Semantic roles, proposition operators and scope are typed.
5. Reference, anaphora, deixis and ellipsis retain evidence and uncertainty.
6. Tense, aspect, modality, negation and hypothetical status remain distinct.
7. Speech act, assertion, attribution, presupposition, entailment and implicature remain distinct.
8. Discourse integration preserves speaker and perspective.
9. Grounding to AL-423 and concepts from AL-424 is versioned and defeasible.
10. Durable memory promotion remains governed by AL-413.
11. New context can revise interpretation without erasing prior history.
12. System explanations identify source evidence, composition rules, alternatives and limits.

## 17. Status

Owner review NOT_STARTED. Production semantic parser NOT_IMPLEMENTED. Discourse engine NOT_IMPLEMENTED. Lexical and construction registry NOT_IMPLEMENTED. Semantic memory SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
