# EXP-327 — AL-AR04-414 Semantic Understanding, Contextual Meaning & Compositional Reasoning Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-414  
**Scenario count:** 84 (T327-001–T327-084)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; CI NOT_RUN by repository rule.

PASS means the bounded semantic interpretation obligation is satisfied; it does not prove the source statement true or establish subjective understanding.

## A. Lexical, syntactic and predicate meaning
- **T327-001:** Ambiguous lexical item retains multiple senses until context resolves → `PASS`.
- **T327-002:** Context selects a supported lexical sense and preserves alternatives → `PASS`.
- **T327-003:** Lexical identity is confused with referent identity → `LEXEME_REFERENT_COLLAPSE`.
- **T327-004:** Dependency structure preserves attachment ambiguity → `PASS`.
- **T327-005:** Predicate arguments retain semantic role assignments → `PASS`.
- **T327-006:** Argument role is assigned from word order despite competing parse → `ROLE_ASSIGNMENT_UNJUSTIFIED`.
- **T327-007:** Frame participant is linked to source span and frame version → `PASS`.
- **T327-008:** Frame role is invented without textual or contextual support → `FRAME_ROLE_UNGROUNDED`.
- **T327-009:** Multiword expression retains idiomatic and literal readings → `PASS`.
- **T327-010:** Morphology changes meaning but is discarded → `MORPHOLOGY_LOSS`.
- **T327-011:** Syntax and semantic representation remain separately inspectable → `PASS`.
- **T327-012:** Original source locator is missing from interpretation → `SOURCE_ALIGNMENT_MISSING`.

## B. Reference, context and composition
- **T327-013:** Pronoun resolution retains two plausible antecedents → `PASS`.
- **T327-014:** Pronoun is forced to nearest noun despite discourse evidence → `COREFERENCE_FORCED`.
- **T327-015:** Indexical here/now is resolved against explicit speaker context → `PASS`.
- **T327-016:** Indexical resolution lacks time or speaker anchor → `DEIXIS_CONTEXT_MISSING`.
- **T327-017:** Constituent meanings compose into a scoped proposition → `PASS`.
- **T327-018:** Quantifier scope ambiguity is preserved → `PASS`.
- **T327-019:** Quantifier scope is flattened and changes truth conditions → `SCOPE_COLLAPSE`.
- **T327-020:** Negation attaches to the correct proposition → `PASS`.
- **T327-021:** Negation is dropped in paraphrase → `NEGATION_LOSS`.
- **T327-022:** Ellipsis completion is labelled as inferred → `PASS`.
- **T327-023:** Implicit participant is invented as explicit content → `IMPLICIT_CONTENT_MISLABELED`.
- **T327-024:** Context snapshot supports reproducible interpretation → `PASS`.

## C. Modality, time, discourse and speech acts
- **T327-025:** Possibility is distinguished from actuality → `PASS`.
- **T327-026:** Reported belief is attributed rather than adopted as fact → `PASS`.
- **T327-027:** Speaker commitment is confused with quoted proposition → `ATTRIBUTION_COLLAPSE`.
- **T327-028:** Tense, aspect and event time are separately represented → `PASS`.
- **T327-029:** Sequence marker is treated as proven causation → `TEMPORAL_CAUSALITY_CONFUSION`.
- **T327-030:** Conditional premise remains hypothetical → `PASS`.
- **T327-031:** Counterfactual event is stored as observed history → `COUNTERFACTUAL_FACTUALIZED`.
- **T327-032:** Question is distinguished from assertion → `PASS`.
- **T327-033:** Indirect request retains literal and pragmatic readings → `PASS`.
- **T327-034:** Presupposition is distinguished from asserted content → `PASS`.
- **T327-035:** Discourse contrast relation is omitted → `DISCOURSE_RELATION_LOSS`.
- **T327-036:** Irony is treated as certain without contextual evidence → `PRAGMATIC_OVERCOMMITMENT`.

## D. Figurative meaning, grounding and multimodality
- **T327-037:** Metaphor mapping is represented without literalizing it → `PASS`.
- **T327-038:** Metaphorical attribute is transferred to physical entity as fact → `METAPHOR_LITERALIZATION`.
- **T327-039:** Image reference aligns with text using source locator → `PASS`.
- **T327-040:** Multimodal timestamps are treated as exact despite sync uncertainty → `MODAL_ALIGNMENT_OVERCLAIM`.
- **T327-041:** Textual mention is not treated as proof of physical existence → `PASS`.
- **T327-042:** Semantic type mismatch is flagged but figurative use retained → `PASS`.
- **T327-043:** Fictional entity is forced into physical-world inventory → `FICTION_REALITY_COLLAPSE`.
- **T327-044:** Frame and event participants are grounded to candidate world entities → `PASS`.
- **T327-045:** Grounding ambiguity remains explicit → `PASS`.
- **T327-046:** Unit/type mismatch in a technical sentence is detected → `PASS`.
- **T327-047:** World-model inconsistency is treated as proof text is meaningless → `GROUNDING_REJECTION_OVERREACH`.
- **T327-048:** Source modality and provenance survive semantic composition → `PASS`.

## E. Situation models, coherence and contradiction
- **T327-049:** Two sentences compose into a shared event situation → `PASS`.
- **T327-050:** Event and state distinctions remain explicit → `PASS`.
- **T327-051:** Temporal precedence is not treated as causal proof → `PASS`.
- **T327-052:** Conflicting statements are scoped by speaker and time → `PASS`.
- **T327-053:** Contradiction is declared despite differing modalities → `CONTEXT_INSENSITIVE_CONTRADICTION`.
- **T327-054:** Presupposition failure is identified separately from contradiction → `PASS`.
- **T327-055:** Alternative interpretations include discriminating evidence → `PASS`.
- **T327-056:** One plausible reading suppresses all other viable readings → `ALTERNATIVE_SUPPRESSION`.
- **T327-057:** Causal marker is distinguished from verified mechanism → `PASS`.
- **T327-058:** Situation model records missing participants as unknown → `PASS`.
- **T327-059:** Summary preserves qualifiers and uncertainty → `PASS`.
- **T327-060:** Situation model cannot be traced to source spans → `SITUATION_TRACEABILITY_GAP`.

## F. Inference, explanation and clarification
- **T327-061:** Entailment is separated from defeasible contextual inference → `PASS`.
- **T327-062:** Assumption is presented as logically entailed content → `INFERENCE_CLASS_COLLAPSE`.
- **T327-063:** Derived implication cites premises and inference rule → `PASS`.
- **T327-064:** Conclusion exceeds premises and is presented as necessary → `UNSUPPORTED_ENTAILMENT`.
- **T327-065:** Clarification asks only for the missing antecedent → `PASS`.
- **T327-066:** Clarification is omitted although ambiguity changes answer → `CLARIFICATION_REQUIRED`.
- **T327-067:** Explanation identifies lexical, syntactic and contextual decisions → `PASS`.
- **T327-068:** Explanation cites no source or derivation for key meaning → `EXPLANATION_UNGROUNDED`.
- **T327-069:** Paraphrase preserves modality, scope and negation → `PASS`.
- **T327-070:** Paraphrase changes speaker attribution → `PARAPHRASE_ATTRIBUTION_DRIFT`.
- **T327-071:** Translation records semantic distinction lost in target language → `PASS`.
- **T327-072:** Meaning comparison declares equivalence despite role reversal → `SEMANTIC_EQUIVALENCE_FALSE`.

## G. Governance, reproducibility and boundaries
- **T327-073:** Lexical resource version is recorded → `PASS`.
- **T327-074:** Context update preserves previous interpretation snapshot → `PASS`.
- **T327-075:** New dialogue turn silently rewrites old interpretation → `CONTEXT_HISTORY_MUTATION`.
- **T327-076:** Read-only projection leaves authoritative records unchanged → `PASS`.
- **T327-077:** Generated interpretation is not independent validation evidence → `PASS`.
- **T327-078:** Self-generated explanation is counted as external corroboration → `SELF_VALIDATION_LOOP`.
- **T327-079:** Unknown and ambiguous states remain distinct → `PASS`.
- **T327-080:** High-consequence interpretation remains within advisory boundary → `PASS`.
- **T327-081:** System claims subjective consciousness from semantic performance → `CONSCIOUSNESS_OVERCLAIM`.
- **T327-082:** All interpretation choices have a derivation trace → `PASS`.
- **T327-083:** Material qualifier is removed in generated summary → `QUALIFIER_SUMMARY_LOSS`.
- **T327-084:** Dossier reports alternatives, uncertainty and unresolved questions → `PASS`.

## Coverage mapping

- T327-001–012: lexical, syntactic and predicate meaning; INV414-01–07, INV414-10, INV414-21.
- T327-013–024: reference, context and composition; INV414-03, INV414-08–10, INV414-17, INV414-21–22, INV414-40.
- T327-025–036: modality, time, discourse and speech acts; INV414-11–20, INV414-24–26.
- T327-037–048: figurative meaning, grounding and multimodality; INV414-23, INV414-27–29, INV414-41.
- T327-049–060: situation models, coherence and contradiction; INV414-30–34, INV414-36, INV414-38.
- T327-061–072: inference, explanation and clarification; INV414-35–39, INV414-46–48.
- T327-073–084: governance, reproducibility and boundaries; INV414-40–49.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
