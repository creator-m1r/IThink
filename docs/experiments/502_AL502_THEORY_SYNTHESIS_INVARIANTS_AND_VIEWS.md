# AL-502 — Инварианты синтеза принципов из реконструированных теорий

**Связанный документ:** [AL-AR04-502](../architecture/00AR-04_AL-AR04-502_THEORY_GROUNDED_CROSS_SOURCE_PRINCIPLE_SYNTHESIS.md).  
**Статус:** documentary L1; 120 инвариантов; 10 read-only evidence views.

## 1. Границы и источники

1. AL-502 consumes versioned AL-501 reconstructions only.
2. A source reconstruction is not an endorsement of its theory.
3. Each source claim retains its original identity.
4. Different editions are different source versions.
5. Incomplete acquisition remains explicit.
6. Missing appendices are never silently reconstructed.
7. Quoted positions remain distinct from author positions.
8. Editor and translator interventions retain attribution.
9. A local corpus snapshot is immutable for one assessment.
10. A changed source creates a new synthesis revision.
11. No cross-source synthesis is inferred from a single source alone.
12. The synthesis question and target scope are declared before selection.
13. A no-integration result is valid.
14. No second theory database is created.
15. No duplicate document parser or extraction pipeline is created.

## 2. Семантика и соответствия

16. Lexical similarity is not semantic equivalence.
17. Concept identity requires role and definition comparison.
18. Operational definitions remain distinct from theoretical constructs.
19. Measurement proxies are not equated with latent concepts.
20. Quantifier and modality are preserved.
21. Negation and logical polarity are preserved.
22. Temporal scope is preserved.
23. Population and system boundary are preserved.
24. Units and dimensions remain typed.
25. Ontology mismatch is reported, not erased.
26. Positive, negative and neutral analogies remain separate.
27. Partial mappings are not upgraded to identity.
28. Unmatched concepts remain unresolved.
29. Bridge mappings have explicit assumptions.
30. A mapping records preserved and non-preserved properties.

## 3. Аргументная структура

31. Source-stated premises are distinguished from system-added premises.
32. Claims remain linked to source spans and reconstruction nodes.
33. Grounds are distinct from warrants.
34. Warrants are distinct from backing.
35. Qualifiers preserve conclusion strength.
36. Rebuttals preserve defeating conditions.
37. Support edges are distinct from derivation edges.
38. Citation does not imply entailment.
39. A shared conclusion does not imply shared derivation.
40. Each bridge premise is explicit and versioned.
41. Hidden assumptions are not treated as source facts.
42. Argument mappings preserve nested subarguments.
43. Multiple valid argument reconstructions may coexist.
44. A rhetorical connector is not a formal inference rule.
45. Derivation closure is checked before deductive labeling.

## 4. Эпистемика вывода

46. Deduction is valid only relative to declared premises and semantics.
47. Induction remains defeasible and sample-dependent.
48. Abduction remains a candidate explanation.
49. Analogy is not proof.
50. Model-mediated inference is separately labeled.
51. Conditional conclusions retain their conditions.
52. Formal validity does not establish empirical truth.
53. Predictive fit does not uniquely identify mechanism.
54. Explanatory unity does not guarantee causal identity.
55. Compactness does not establish truth.
56. Evidence strength is not collapsed into one score.
57. Unknown remains distinct from false.
58. Contradiction is preserved until resolved by an owner.
59. Confidence is not truth.
60. A candidate never promotes its own epistemic status.

## 5. Синтез и объяснение

61. Metatheoretical coordination differs from theoretical merger.
62. Theoretical merger requires explicit proposition-level justification.
63. Bridge theory requires testable bridge principles.
64. Mechanistic integration requires compatible causal roles.
65. Model-mediated integration need not be explanatory integration.
66. Partial reduction requires bridge principles and scope.
67. Differentiation into subtheories remains an allowed outcome.
68. Non-integration remains an allowed outcome.
69. Explananda are explicit and source-grounded.
70. Explanans are distinct from explananda.
71. Explanatory norms are compared across domains.
72. Complementary explanations are not forced into one level.
73. Explanatory compression records lost phenomena and exceptions.
74. A synthesis states what it leaves unexplained.
75. A single universal theory is never assumed.

## 6. Новизна и предсказания

76. Novelty is relative to a declared search corpus.
77. Local registry novelty is not global scientific novelty.
78. Novel-to-agent differs from novel-to-corpus.
79. Independent rediscovery differs from historical priority.
80. New composition of known premises is not automatically a new law.
81. New derivation is distinguished from new observation.
82. New scope is distinguished from new principle.
83. New prediction is not a confirmed prediction.
84. Prior-art search records query, corpus, date and coverage.
85. Incomplete search yields INSUFFICIENT_SEARCH.
86. Exact duplicate differs from scoped equivalence.
87. Specialization and generalization are distinct relations.
88. Novelty assessment retains uncertainty and reviewer status.
89. Predictions identify discriminating observables.
90. Potential falsifiers are specified before holdout assessment.

## 7. Свидетельства и независимость

91. Multiple publications are not automatically independent.
92. Shared datasets are recorded as dependence.
93. Shared instruments and calibration are recorded.
94. Shared preprocessing and model dependencies are recorded.
95. Common assumptions may create evidence dependence.
96. Provenance gaps remain explicit.
97. Negative evidence is preserved.
98. Counterexamples may narrow, split or reject a candidate.
99. Holdout data are not used for candidate construction.
100. Search multiplicity and selection effects are audited.
101. Independent replication is not inferred from repeated citation.
102. Formal proof and empirical evidence are different evidence classes.
103. Causal evidence is not inferred from correlation alone.
104. Evidence lineage is delegated to AL-195-A41.
105. No experiment or external action is executed by AL-502.

## 8. Владение и безопасность

106. AL-501 remains the owner of source-level theory reconstruction.
107. AL-195 remains the owner of cross-domain principle assessment.
108. AL-195-A41 remains the owner of derivation-lineage assessment.
109. AL-444 remains the owner of canonical knowledge integration.
110. AL-436 and AL-437 remain the owners of meaning and abstraction.
111. AL-442 and AL-138 remain the owners of inference and proof.
112. AL-494/031/193/136 remain owners of causal and physical checks.
113. AL-037/041/042/413 remain owners of evidence and promotion governance.
114. AL-245/030 remain owners of provenance envelopes.
115. AL-106/137 remain owners of inquiry and theory competition.
116. AL-200/040/491 remain owners of experiment and information seeking.
117. AL-423 remains the sole World Model.
118. AL-502 does not modify executable algorithms or runtime state.
119. Read-only projections do not mutate canonical records.
120. All rejected and unresolved candidates remain auditable.

## 10 read-only evidence views

### EV502-V01 — Входные реконструкции и полнота источников

**Поля:** reconstruction_ref; source_ref; source_version; source_digest; coverage; acquisition_gaps; AL501_version; provenance_status; task_scope; snapshot_id.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.

### EV502-V02 — Сопоставление теорий и проблем

**Поля:** left_theory_ref; right_theory_ref; explananda; research_questions; domain_refs; scope_overlap; ontology_compatibility; comparability_status; exclusions.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.

### EV502-V03 — Понятия, тезисы и предпосылки

**Поля:** concept_alignment_refs; claim_alignment_refs; definition_refs; assumption_refs; modality; quantifier; temporal_scope; population_scope; unmatched_items.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.

### EV502-V04 — Аргументные отображения

**Поля:** source_argument_refs; claim_refs; grounds_refs; warrant_refs; backing_refs; qualifier_refs; rebuttal_refs; bridge_premise_refs; alignment_type; provenance_refs.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.

### EV502-V05 — Кандидаты синтеза и тип интеграции

**Поля:** candidate_ref; candidate_version; integration_type; candidate_statement; premise_set; bridge_assumptions; alternative_candidates; no_integration_option; status.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.

### EV502-V06 — Граф вывода и проверка замыкания

**Поля:** derivation_step_refs; premise_refs; conclusion_ref; inference_mode; rule_ref; mapping_ref; proof_ref; closure_status; circularity_flags; defeaters.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.

### EV502-V07 — Объяснительная и механистическая совместимость

**Поля:** explananda; explanans; explanatory_norms; mechanism_refs; level_refs; scale_refs; preserved_roles; non_preserved_roles; unexplained_targets.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.

### EV502-V08 — Новизна и новые следствия

**Поля:** registry_snapshot; duplicate_refs; equivalence_refs; novelty_class; search_log; prior_art_gaps; derived_consequences; prediction_refs; falsifier_refs.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.

### EV502-V09 — Свидетельства, provenance и независимость

**Поля:** evidence_refs; source_lineage; shared_data; shared_instruments; shared_methods; common_assumptions; independence_assessment; counterexamples; uncertainty.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.

### EV502-V10 — Владельцы, review и история

**Поля:** owner_refs; handoff_refs; reviewer_refs; validation_status; unresolved_gaps; rejection_reasons; revision_history; audit_ref; promotion_block.

**Режим:** read-only projection over AL-501, AL-195/A41, AL-444, AL-442, AL-245/030 and evidence-owner records. No new canonical store.