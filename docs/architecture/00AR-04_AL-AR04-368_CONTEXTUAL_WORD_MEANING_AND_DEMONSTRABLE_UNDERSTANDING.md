# AL-AR04-368 — Contextual Word Meaning Construction, Semantic Integration & Demonstrable Understanding

**Document class:** AL-AR04 / unified cognitive algorithm specification  
**Version:** 1.0  
**Date:** 2026-12-23  
**Status:** Research-to-engineering specification; no implementation or empirical validation is claimed.  
**Predecessors / interfaces:** 00G Understanding Semantics and World Model; AL-AR04-055 Semantic Knowledge Representation; AL-AR04-073 Unified Cognitive Runtime; AL-AR04-098 Concept Formation; AL-AR04-103 Communication and Language Grounding; AL-AR04-104 Teaching and Knowledge Transmission; AL-AR04-121 Skill Composition; AL-AR04-209 Adaptive Concept Representation; AL-AR04-365–367 provenance, evidence and revision audits; Research 67.

## 1. Purpose

Specify how the single IThink mind constructs, tests, uses and revises a context-sensitive interpretation when it encounters a written word, spoken word, phrase, sentence or longer explanation.

This specification does not create a second semantic database, lexical registry, concept graph, world model, memory, prediction engine, evidence store, attention controller, teaching engine or belief updater. It defines an orchestration and audit contract over existing canonical owners. Missing capabilities must be routed to their owners through explicit interface requests.

The key distinction is:
- recognizing a character string is not recognizing a word;
- recognizing a word is not resolving its meaning in context;
- resolving a local meaning is not understanding a whole sentence;
- producing a fluent explanation is not proof of understanding;
- passing a test is evidence only for the tested capability, conditions and scope.

## 2. Operational definition

**Contextual understanding** is the demonstrable ability to construct a provenance-bearing, revisable interpretation that links an expression to context-appropriate concepts, entities, properties, relations, events and constraints; integrates this interpretation into a situation model; derives testable consequences; distinguishes alternatives; explains its evidence and limitations; and revises the interpretation when disconfirming information appears.

This is an engineering definition of functional competence. It does not assert consciousness, subjective experience, or identity with human neural mechanisms.

## 2.1. Различие между мышлением и пониманием

Для общей архитектуры IThink необходимо различать процесс мышления, результат понимания и частную операцию рассуждения.

**Мышление** — это управляемый целями и контекстом процесс построения, извлечения, преобразования, сопоставления, проверки и пересмотра внутренних представлений, гипотез, моделей и планов для решения задачи, объяснения ситуации, получения нового знания или выбора действия. В зависимости от задачи мышление может включать воспоминание, категоризацию, аналогию, абдукцию, дедукцию, индукцию, причинный анализ, мысленное моделирование, прогнозирование, планирование, оценку вариантов и метакогнитивную проверку.

**Понимание** — это достигнутое и проверяемое состояние знания о том, что означает выражение, объект, событие, механизм или ситуация в заданных условиях; оно выражается в способности построить связную модель, показать отношения и ограничения, объяснить последствия, отличить альтернативы и пересмотреть модель при новых данных.

**Рассуждение** — частный класс мыслительных операций, в котором выводы строятся из посылок, правил, данных или моделей с явными основаниями и условиями применимости. Рассуждение не исчерпывает мышление: поиск аналогии, воображение альтернатив, извлечение эпизода и постановка вопроса также могут быть мыслительными операциями.

Следствия для архитектуры:
1. Мышление — процесс, понимание — компетенция и качество построенного представления; это не синонимы.
2. Система может воспроизвести определение без понимания и может понимать часть содержания, но не уметь выразить его кратко.
3. Мышление может начинаться с неполного понимания и включать операции, которые его улучшают.
4. Понимание не требует обязательного немедленного действия; для проверки достаточно независимых объяснительных, контрастивных, прогнозных или переносных задач.
5. Нельзя считать любое внутреннее преобразование информации мышлением высокого качества: нужны цель, содержательная операция, критерий корректности и контроль результата.
6. Универсальные циклы внимания, памяти, целей, планирования, рассуждения и метапознания остаются у существующих владельцев ядра; AL-368 определяет только контекстное понимание языкового выражения и его интерфейс к этим функциям.

## 3. Non-goals and boundaries

AL-368 MUST NOT:
1. claim that a single brain region or one discrete event contains the complete meaning;
2. require every word to be grounded in a physical object or sensorimotor reenactment;
3. equate distributional co-occurrence, embedding similarity or language-model likelihood with verified meaning;
4. overwrite an earlier concept or interpretation without a versioned revision and provenance;
5. promote an interpretation to fact solely because it is frequent, expected, fluent or accepted by another participant;
6. duplicate AL-055 concept/entity/ontology ownership, AL-098 concept formation, AL-103 communication/grounding, AL-104 teaching, AL-209 adaptive representations, or AL-365–367 audit responsibilities;
7. treat N400 as a literal software variable or as proof of a single predictive-coding theory;
8. use medical examples as clinical authority or authorize patient-facing diagnosis or treatment.

## 4. Core state model

The algorithm consumes and returns typed references, not untraceable free-form summaries.

### 4.1 Input records
- InputArtifactRef: immutable text/image/audio reference, source, hash, acquisition method and rights/privacy class.
- OrthographicCandidate: grapheme sequence, segmentation candidates, language/script, OCR confidence and source offsets.
- LexicalCandidateRef: candidate lexeme and morphology reference from the canonical language owner.
- ContextSnapshotRef: discourse, task, domain, time, participants, prior turns and relevant situation-model version.
- ReaderStateRef: accessible knowledge, learning history, current task and known limitations; access governed by unified runtime.
- EvidenceBundleRef: source-linked observations and claims relevant to candidate interpretations.

### 4.2 Intermediate records
- WordFormHypothesis: exact form, script, language, morphology, alternative segmentation and confidence.
- LexicalSenseCandidate: lexeme/sense reference, domain, grammatical role, candidate definition, usage evidence and provenance.
- ContextualMeaningHypothesis: sense candidate plus context-specific role, referent candidates, constraints, alternative readings and uncertainty.
- SemanticFeatureActivation: typed links to relevant properties, categories, actions, causal roles, sensory/motor associations, linguistic relations and abstract relations. Each feature has evidence and activation rationale; no ungrounded feature may be silently added.
- CompositionalInterpretation: phrase/sentence structure, argument roles, scope, negation, quantification, tense/aspect/modality, coreference and unresolved attachments.
- SituationModelProposal: entities, events, states, temporal/spatial constraints, causal hypotheses, unknowns and links to the existing World Model owner.
- PredictionErrorRecord: expected candidate distribution, observed input, mismatch dimensions, context snapshot and model version. This is not a truth label.
- UnderstandingEvidence: test ID, task, expected response/action, observed performance, evaluator, scope, error class, transfer distance and replication state.

### 4.3 Output record

UnderstandingAssessment:
- interpretation reference and version;
- concept and entity references;
- sentence/situation-model proposal;
- alternative interpretations and unresolved slots;
- evidence and provenance references;
- comprehension test outcomes;
- confidence vector by sub-capability;
- known limitations and abstention reasons;
- revision obligations and downstream exposure references;
- status: UNASSESSED, CANDIDATE, PARTIALLY_SUPPORTED, SUPPORTED_WITHIN_SCOPE, CONTRADICTED, INSUFFICIENT_EVIDENCE.

No single scalar score may erase this vector or turn a local test pass into universal competence.

## 5. Algorithm inventory

### AL368.01 — Preserve incoming form
1. Store the exact original input or immutable source reference.
2. Record script, language, encoding, directionality, segmentation, offsets and OCR/transcription provenance.
3. Preserve uncertain or damaged characters as alternatives.
4. Separate raw form from corrected, normalized and interpreted forms.
5. Reject silent autocorrection where a changed character could alter meaning.
6. Return the form record and source offsets.

### AL368.02 — Generate orthographic and lexical candidates
1. Segment candidate graphemes without assuming whitespace is a perfect boundary.
2. Generate plausible word, morpheme, abbreviation and symbol candidates.
3. Preserve multiple languages and domain-specific readings when supported.
4. Distinguish known lexemes from plausible nonwords and unknown strings.
5. Record candidate-generation source and model version.
6. Do not select a sense yet.

### AL368.03 — Resolve language, morphology and grammatical role
1. Estimate language/script using local evidence and context.
2. Generate morphological analyses (inflection, derivation, compounds, clitics where applicable).
3. Identify syntactic role candidates.
4. Preserve ambiguity in homographs, abbreviations and technical notation.
5. Request additional context only when it can materially discriminate candidates.
6. Return ranked analyses with explicit reasons, not a forced single answer.

### AL368.04 — Retrieve candidate senses
1. Query canonical semantic knowledge for all relevant senses.
2. Retrieve definitions, domain labels, usage examples, counterexamples and provenance.
3. Include rare or technical senses when domain evidence supports them.
4. Keep source definitions separate where sources conflict.
5. Record missing definitions as unknown, not as permission to invent one.
6. Return candidate sense references.

### AL368.05 — Build the active context frame
1. Read the current sentence and adjacent discourse.
2. Retrieve task, topic, domain, participants, time, place and shared-reference state.
3. Identify prior statements that constrain the interpretation.
4. Separate explicit context from inferred context.
5. Detect stale, contradictory or inaccessible context.
6. Version the context snapshot.

### AL368.06 — Contextual sense discrimination
1. Compare each sense against grammatical compatibility.
2. Compare each sense against local semantic relations.
3. Compare against discourse topic and domain.
4. Compare against known facts and situation constraints.
5. Record supporting and disconfirming cues for every candidate.
6. Preserve multiple candidates when evidence does not distinguish them.
7. Do not use frequency or language-model likelihood as the sole selection criterion.

### AL368.07 — Activate relevant conceptual knowledge
1. Retrieve the concept representation through its canonical owner.
2. Activate only features relevant to the current task and context.
3. Distinguish defining, typical, incidental and disputed properties.
4. Retrieve relevant causal roles, affordances, examples and episodes where available.
5. Include abstract and language-mediated relations when physical grounding is unavailable.
6. Attach provenance to every activated feature.
7. Keep activation separate from endorsement as true in the current situation.

### AL368.08 — Apply semantic control
1. Identify the question or task that determines relevance.
2. Rank candidate features by task relevance, evidential support and context fit.
3. Suppress irrelevant associations without deleting them from memory.
4. Reopen suppressed candidates if later evidence makes them relevant.
5. Detect fixation on the first or most frequent association.
6. Return the selected working subset and the reason for selection.

### AL368.09 — Compose phrase and sentence meaning
1. Parse candidate syntactic structures.
2. Bind predicates to arguments and assign semantic roles.
3. Resolve negation, quantifiers, modality, tense, aspect and scope.
4. Compose multiword expressions and idioms without forcing literal interpretation.
5. Resolve coreference and ellipsis using context evidence.
6. Preserve unresolved attachments and alternative parses.
7. Check whether composition introduces contradictions or unsupported entities.

### AL368.10 — Resolve reference and deixis
1. Identify candidate referents for pronouns, demonstratives, names and definite descriptions.
2. Use discourse, spatial, temporal and shared-attention evidence.
3. Distinguish speaker perspective from receiver perspective.
4. Record competing referents and discriminating cues.
5. Do not treat private knowledge as common ground.
6. Ask for clarification when ambiguity is consequential and cannot be resolved.

### AL368.11 — Integrate into situation model
1. Map interpreted entities and events to canonical entity references.
2. Map properties, states and relations to typed relations.
3. Attach temporal and spatial scopes.
4. Separate explicitly stated facts from inferred relations.
5. Check compatibility with the current World Model version.
6. Propose, rather than silently commit, changes to shared world state.
7. Preserve contradictory source claims and their scopes.

### AL368.12 — Generate context-sensitive predictions
1. Derive consequences that follow from each candidate interpretation.
2. Label predictions as logical, causal, statistical or heuristic.
3. State assumptions and validity conditions.
4. Identify observations that would distinguish alternatives.
5. Store predicted outcomes before using later evidence where preregistration is required.
6. Do not confuse expected continuation with truth.

### AL368.13 — Record prediction mismatch
1. Compare incoming information with prior expectations.
2. Decompose mismatch into lexical, syntactic, referential, semantic, temporal, causal or source-quality dimensions.
3. Preserve the observed input independently of the prediction.
4. Estimate mismatch without converting it into a binary comprehension failure.
5. Trigger candidate re-ranking or context revision when material.
6. Link the record to relevant model versions.
7. Treat N400 only as an empirical research analogue, not as an implementation requirement.

### AL368.14 — Explain the interpretation
1. State the selected contextual meaning in the original language.
2. Explain which cues support it.
3. Explain why competing senses were rejected or retained.
4. Identify concept, referent and situation-model links.
5. State assumptions, uncertainty and missing evidence.
6. Generate an independent paraphrase without copying the source.
7. Ensure paraphrase preserves scope, modality, negation, quantity and causal direction.

### AL368.15 — Produce examples and counterexamples
1. Generate positive examples that satisfy the concept's defining constraints.
2. Generate near-boundary examples.
3. Generate counterexamples that violate a defining constraint.
4. Distinguish true counterexamples from unusual but valid cases.
5. Link each example to its source or label it as synthetic.
6. Test whether the learner can classify unseen examples and justify the classification.

### AL368.16 — Test contrastive understanding
1. Select the nearest confusable concept or sense.
2. Identify the exact dimension that distinguishes them.
3. Present matched examples differing on that dimension.
4. Ask for classification and explanation.
5. Detect reliance on superficial wording.
6. Revise the concept boundary if counterexamples show that the current definition is defective.

### AL368.17 — Test compositional generalization
1. Construct novel combinations of known words and relations.
2. Avoid reusing memorized training examples.
3. Require interpretation of role reversal, negation, scope and changed context.
4. Compare predicted meaning with an independently defined answer key or domain oracle.
5. Record whether failure arose from lexical knowledge, syntax, composition or world knowledge.
6. Do not count template memorization as generalization.

### AL368.18 — Test actionable and inferential use
1. Ask what follows from the interpretation.
2. Require a prediction, classification, calculation, explanation or safe plan appropriate to the domain.
3. Verify that the result depends on interpreted meaning rather than superficial associations.
4. Check for invalid causal leaps and hidden assumptions.
5. Use simulation or sandboxed examples where consequences matter.
6. Never test medical competence by experimenting on real patients.

### AL368.19 — Test transfer across contexts
1. Change domain, speaker, sentence structure, modality or task one factor at a time.
2. Include combinations that change several dimensions only after single-factor effects are understood.
3. Record transfer distance and domain-shift characteristics.
4. Recheck invariants and validity envelopes through AL-365.
5. Detect negative transfer and overgeneralization.
6. Keep competence claims bounded by tested contexts.

### AL368.20 — Distinguish retrieval failure from knowledge absence
1. Offer a partial cue or alternate wording.
2. Check whether the concept can be recovered through a different route.
3. Compare recognition, recall, explanation and use.
4. Record cue dependence and access conditions.
5. Avoid declaring a concept absent solely because one prompt failed.
6. Route memory revisions to canonical memory owners.

### AL368.21 — Calibrate understanding confidence
1. Estimate confidence separately for lexical recognition, sense selection, composition, reference, situation integration and transfer.
2. Compare confidence with held-out performance.
3. Detect overconfidence, underconfidence and selective failure.
4. Use abstention where evidence is insufficient or stakes exceed competence.
5. Keep calibration history and task scope.
6. Do not collapse confidence into truth or evidence quality.

### AL368.22 — Revise and propagate corrections
1. Record the correction as a new version.
2. Preserve the old interpretation and the reason it changed.
3. Identify dependent concepts, explanations, forecasts and decisions.
4. Trigger AL-367 downstream exposure and correction obligations.
5. Re-run affected tests and mark stale outputs.
6. Do not silently rewrite past records.

### AL368.23 — Return assessment to unified runtime
1. Package the assessment with context version, provenance, uncertainty and scope.
2. Return through the existing unified runtime interface.
3. Do not create a separate semantic identity, goal system or long-term memory.
4. Request canonical-owner updates through existing interfaces.
5. Respect access, privacy, safety and approval constraints.
6. Preserve partial results and unresolved questions.

### AL368.24 — Select next learning episode
1. Identify which sub-capability failed or remains uncertain.
2. Choose a learning example that distinguishes the leading error hypotheses.
3. Prefer informative examples over repetitive examples already mastered.
4. Set an observable success criterion before the trial.
5. Store the trial, feedback, correction and later retention check.
6. Re-test after delay and in a new context.
7. Route durable knowledge promotion through existing learning and evidence governance.

## 6. Required invariant families

- **Form preservation:** raw input and normalized forms remain separately addressable.
- **Sense plurality:** ambiguity is retained until evidence discriminates candidates.
- **Context traceability:** every selected sense names the context snapshot used.
- **Feature provenance:** every conceptual feature has a source or explicit hypothesis label.
- **No frequency-only endorsement:** frequency, priming and probability never independently prove truth.
- **No fluency shortcut:** a fluent answer is not a comprehension certificate.
- **No sensory monopoly:** abstract concepts may be grounded in language, relations, rules and social practices.
- **Scope preservation:** negation, quantification, modality, tense, units and causal direction survive paraphrase.
- **Versioned correction:** corrections never erase the earlier interpretation.
- **Bounded competence:** test success supports only the conditions and scope actually tested.
- **Single-mind ownership:** all results return to the one shared cognitive state and canonical memory owners.
- **Safe abstention:** uncertainty and out-of-scope conditions can block a definitive answer.

## 7. Failure taxonomy and recovery

1. OCR/character corruption → preserve source, request re-acquisition or alternate segmentation.
2. Unknown word → mark unknown, search approved sources, ask for context; do not fabricate.
3. Homograph/polysemy → preserve candidate senses and gather discriminating context.
4. Domain mismatch → suspend generic interpretation and retrieve domain-specific terminology.
5. Context contamination → compare source and context provenance; remove inaccessible assumptions from active interpretation.
6. Semantic feature hallucination → detach unsupported features and mark affected conclusions for review.
7. Negation/scope error → reparse composition and invalidate dependent inference.
8. Coreference error → restore candidate referents and re-evaluate discourse.
9. Overgeneralization → add counterexamples and narrow the validity envelope.
10. Retrieval failure → use alternate cues and distinguish inaccessible from absent knowledge.
11. Contradictory sources → preserve both claims and route to evidence adjudication.
12. High-stakes uncertainty → abstain and request qualified human review.

## 8. Verification plan

Create a dedicated EXP-279 with at least 100 scenarios, stratified across:
- orthographic corruption and OCR ambiguity;
- homographs, polysemy, abbreviations and technical terms;
- literal, idiomatic and metaphorical expressions;
- context shifts and domain shifts;
- negation, quantifiers, modality, tense and scope;
- coreference and ellipsis;
- concrete and abstract concepts;
- contrastive boundaries and counterexamples;
- novel compositional combinations;
- prediction mismatch and correction;
- confidence calibration and abstention;
- cross-context transfer and negative transfer;
- medical terminology as educational content only, without clinical authorization.

Every scenario must specify raw input, context, expected interpretation set, unacceptable interpretations, provenance, test oracle, uncertainty handling, failure recovery and affected invariants. Include adversarial cases and negative results. Freeze a test set before tuning.

**No tests, benchmarks, PHP implementation, database migration or CI execution are claimed by this document.** GitHub Actions/CI must not be run without explicit owner authorization.

## 9. Acceptance criteria

AL-368 is specification-complete only when:
1. all 24 procedures have inputs, actions, outputs, failure branches and checks;
2. existing canonical owners and no-duplication boundaries are reviewed;
3. every semantic assertion is traceable to Research 67 or another source;
4. abstract and embodied meaning are both represented;
5. prediction mismatch is separated from truth and confidence;
6. unseen compositional and contrastive tests are defined;
7. downstream revision links to AL-367 are explicit;
8. medical content cannot grant clinical authority;
9. an independent reviewer can execute the paper procedure;
10. implementation and evidence maturity remain separately reported.

**Current maturity:** specification draft S2; owner review NOT_STARTED; interface/schema review NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests NOT_RUN; independent validation NOT_STARTED.
