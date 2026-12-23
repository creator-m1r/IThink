# EXP-338 — AL-AR04-425 Semantic Memory, Meaning Composition and Contextual Understanding Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-425  
**Scenario count:** 84 (T338-001–T338-084)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the specified interpretation distinction or provenance condition is preserved. It does not prove complete human-like understanding.

## A. Linguistic input and lexical-syntactic analysis
- **T338-001:** Interpretation declares language and task → `PASS`.
- **T338-002:** Tokenization retains original source offsets → `PASS`.
- **T338-003:** Morphological distinction is lost during normalization → `MORPHOLOGY_COLLAPSED`.
- **T338-004:** Polysemous term retains multiple viable senses → `PASS`.
- **T338-005:** One lexical sense selected without context evidence → `SENSE_AMBIGUITY_HIDDEN`.
- **T338-006:** Ambiguous attachment has two preserved parses → `PASS`.
- **T338-007:** Parser drops alternative parse prematurely → `PARSE_ALTERNATIVE_DROPPED`.
- **T338-008:** Predicate frame omits required participant role → `ARGUMENT_ROLE_MISSING`.
- **T338-009:** Entity and event semantic types remain distinct → `PASS`.
- **T338-010:** Source phrase boundary is lost → `SOURCE_SPAN_LOST`.
- **T338-011:** Lexical sense changes under technical domain context → `PASS`.
- **T338-012:** A parse is selected by evidence and task constraints → `PASS`.

## B. Composition and proposition structure
- **T338-013:** Phrase meaning records immediate constituents and rule → `PASS`.
- **T338-014:** Clause proposition preserves negation → `PASS`.
- **T338-015:** Quantifier scope has two unresolved readings → `SCOPE_AMBIGUITY_HIDDEN`.
- **T338-016:** A mention of a machine is treated as proof it exists → `MENTION_AS_EXISTENCE`.
- **T338-017:** Argument roles are mapped to world-model candidates → `PASS`.
- **T338-018:** Type compatibility is used as proof of plausibility → `PLAUSIBILITY_AS_ENTAILMENT`.
- **T338-019:** Selectional preference is treated as exceptionless law → `SELECTIONAL_RULE_ABSOLUTIZED`.
- **T338-020:** Composition preserves nested possessive relations → `PASS`.
- **T338-021:** Compound noun has alternative compositional readings → `PASS`.
- **T338-022:** A phrase is translated without preserving its relation structure → `CROSS_LANGUAGE_LOSS`.
- **T338-023:** Compositional rule version is recorded → `PASS`.
- **T338-024:** Meaning graph preserves source constituent links → `PASS`.

## C. Reference, deixis and omitted material
- **T338-025:** Pronoun has two candidate antecedents → `PASS`.
- **T338-026:** Nearest noun is selected without discourse evidence → `ANTECEDENT_UNSUPPORTED`.
- **T338-027:** Here and now resolve from known speaker anchors → `PASS`.
- **T338-028:** Deictic term has no recoverable anchor → `DEICTIC_ANCHOR_MISSING`.
- **T338-029:** Ellipsis reconstruction is marked inferred → `PASS`.
- **T338-030:** Reconstructed words are presented as literal source → `ELLIPSIS_AS_OBSERVATION`.
- **T338-031:** Coreference link cites supporting evidence → `PASS`.
- **T338-032:** Description resolves to a candidate world entity → `PASS`.
- **T338-033:** World-model candidate is treated as certain identity → `COREFERENCE_UNSUPPORTED`.
- **T338-034:** Later sentence revises earlier pronoun resolution → `PASS`.
- **T338-035:** Temporal anchor is not invented from system date → `PASS`.
- **T338-036:** Anaphoric relation survives sentence boundary → `PASS`.

## D. Time, modality, negation and hypothetical meaning
- **T338-037:** Past tense and perfect aspect remain distinct → `PASS`.
- **T338-038:** Habitual event is assigned one specific timestamp → `TENSE_ASPECT_COLLAPSED`.
- **T338-039:** Epistemic possibility is confused with obligation → `MODALITY_TYPE_COLLAPSED`.
- **T338-040:** Explicit negation is represented with correct scope → `PASS`.
- **T338-041:** No assertion is treated as explicit negation → `NEGATION_MISREAD`.
- **T338-042:** Counterfactual antecedent is stored as actual fact → `COUNTERFACTUAL_AS_FACT`.
- **T338-043:** Conditional has antecedent and consequent roles → `PASS`.
- **T338-044:** Modal operator scope remains ambiguous and visible → `PASS`.
- **T338-045:** Quantified negation preserves exact scope → `PASS`.
- **T338-046:** A hypothetical plan is mistaken for execution → `COUNTERFACTUAL_AS_FACT`.
- **T338-047:** Temporal relation is grounded to discourse anchor → `PASS`.
- **T338-048:** Unanchored relative time is left unresolved → `PASS`.

## E. Pragmatics and discourse integration
- **T338-049:** Question speech act is distinct from its proposition → `PASS`.
- **T338-050:** Imperative sentence is mistaken for valid authorization → `COMMAND_AS_AUTHORIZATION`.
- **T338-051:** Reported speech retains original speaker → `PASS`.
- **T338-052:** Quotation is attributed to current system speaker → `ATTRIBUTION_BOUNDARY_LOST`.
- **T338-053:** Presupposition differs from asserted content → `PASS`.
- **T338-054:** Conversational implicature is labeled inferred → `PASS`.
- **T338-055:** Idiom is interpreted only word by word → `IDIOM_LITERAL_ONLY`.
- **T338-056:** Metaphor retains source-to-target mapping → `PASS`.
- **T338-057:** Discourse contrast relation is detected → `PASS`.
- **T338-058:** Causal connective is mistaken for proven causation → `PASS`.
- **T338-059:** Two speakers express different perspectives without contradiction → `PASS`.
- **T338-060:** Topic continuity is retained across turns → `PASS`.

## F. Grounding, alternatives and explanation
- **T338-061:** Semantic candidate grounds to AL-423 entity with lineage → `PASS`.
- **T338-062:** Textual assertion is promoted directly to world fact → `WORLD_FACT_PROMOTION_UNSUPPORTED`.
- **T338-063:** Technical concept uses AL-424 versioned concept → `PASS`.
- **T338-064:** Two interpretations remain when evidence is insufficient → `PASS`.
- **T338-065:** Candidate reading has no selection rationale → `SELECTION_EVIDENCE_MISSING`.
- **T338-066:** Contradiction check ignores time and modality scope → `CONTRADICTION_SCOPE_MISMATCH`.
- **T338-067:** Speaker belief is mistaken for speaker endorsement → `SOURCE_COMMITMENT_MISSING`.
- **T338-068:** Interpretation explanation cites decisive source span → `PASS`.
- **T338-069:** Confidence is split across interpretation layers → `PASS`.
- **T338-070:** One scalar confidence hides referential ambiguity → `CONFIDENCE_UNCALIBRATED`.
- **T338-071:** Paraphrase replaces exact source evidence → `SOURCE_PARAPHRASE_SUBSTITUTED`.
- **T338-072:** Fluent answer is taken as proof of understanding → `FLUENCY_AS_UNDERSTANDING`.

## G. Memory, revision, governance and replay
- **T338-073:** Discourse state is transient and separate from durable memory → `PASS`.
- **T338-074:** Interpretation record is promoted without AL-413 governance → `GOVERNANCE_REQUIRED`.
- **T338-075:** New context revises reading without erasing prior version → `PASS`.
- **T338-076:** Prior interpretation history is overwritten → `HISTORY_OVERWRITTEN`.
- **T338-077:** Unresolved references are disclosed in completeness report → `PASS`.
- **T338-078:** System claims complete meaning despite missing premise → `COMPLETENESS_OVERCLAIMED`.
- **T338-079:** Correction records source and reason → `PASS`.
- **T338-080:** Correction loses its provenance → `CORRECTION_PROVENANCE_MISSING`.
- **T338-081:** Rule and parser versions support replay → `PASS`.
- **T338-082:** Bounded search reports unresolved alternatives → `PASS`.
- **T338-083:** Exhausted search is claimed to prove no other reading exists → `SEARCH_BUDGET_EXHAUSTED`.
- **T338-084:** Semantic structure preserves literal, inferred and hypothetical layers → `PASS`.

## Coverage mapping

- T338-001–012: linguistic input and lexical-syntactic analysis; INV425-01–08.
- T338-013–024: composition and proposition structure; INV425-08–20, INV425-32–35.
- T338-025–036: reference, deixis and omitted material; INV425-12–16, INV425-41–43.
- T338-037–048: time, modality, negation and hypothetical meaning; INV425-17–20, INV425-49–50.
- T338-049–060: pragmatics and discourse integration; INV425-21–28.
- T338-061–072: grounding, alternatives and explanation; INV425-29–38, INV425-44–46.
- T338-073–084: memory, revision, governance and replay; INV425-39–55.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Production semantic parser NOT_IMPLEMENTED. Discourse engine NOT_IMPLEMENTED. Lexical/construction registry NOT_IMPLEMENTED. Semantic memory SQL schema NOT_IMPLEMENTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
