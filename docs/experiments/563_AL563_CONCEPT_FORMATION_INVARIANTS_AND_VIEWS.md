# AL-AR04-563 — Invariants and Read-only Views

**Status:** 250 documentary invariants; no runtime enforcement claimed. **Views:** 15 read-only projections.

**INV-563-001 — Source and lineage:** Every concept candidate has at least one source occurrence or an explicitly marked synthetic construction.

**INV-563-002 — Source and lineage:** Original source content is retained independently from extracted features.

**INV-563-003 — Source and lineage:** Every extraction records its method and version.

**INV-563-004 — Source and lineage:** Every normalized representation links to the original representation.

**INV-563-005 — Source and lineage:** Entity identity uncertainty is preserved rather than silently resolved.

**INV-563-006 — Source and lineage:** Claim and occurrence identifiers are not conflated.

**INV-563-007 — Source and lineage:** A concept definition has an immutable version identifier.

**INV-563-008 — Source and lineage:** A revised concept retains its supersession lineage.

**INV-563-009 — Source and lineage:** Every derived invariant links to supporting cases.

**INV-563-010 — Source and lineage:** Every negative example links to the evidence that excludes it.

**INV-563-011 — Source and lineage:** Translations retain the source-language expression.

**INV-563-012 — Source and lineage:** Units and measurement protocols remain attached to numeric features.

**INV-563-013 — Source and lineage:** Missing source information is represented as unknown.

**INV-563-014 — Source and lineage:** A synthetic example is never labelled as an observed instance.

**INV-563-015 — Source and lineage:** Provenance survives hierarchy and facet transformations.

**INV-563-016 — Source and lineage:** Source licence and privacy restrictions propagate to derived concepts.

**INV-563-017 — Source and lineage:** A concept cannot become canonical without an accountable owner.

**INV-563-018 — Source and lineage:** A candidate's origin is distinguishable from its acceptance event.

**INV-563-019 — Source and lineage:** Evidence references identify exact versions, not mutable labels.

**INV-563-020 — Source and lineage:** Lossy abstraction records the transformation and lost dimensions.

**INV-563-021 — Source and lineage:** A concept can be traced back to all contributing occurrences.

**INV-563-022 — Source and lineage:** Duplicated upstream sources are not counted as independent cases.

**INV-563-023 — Source and lineage:** Extractor uncertainty is not discarded during aggregation.

**INV-563-024 — Source and lineage:** Historical definitions remain queryable after deprecation.

**INV-563-025 — Source and lineage:** Lineage corruption blocks canonical handoff.

**INV-563-026 — Concept definition and scope:** Every concept candidate has an explicit definition or a marked definition gap.

**INV-563-027 — Concept definition and scope:** Definition scope identifies domain and applicable context.

**INV-563-028 — Concept definition and scope:** Essential properties are distinguished from characteristic properties.

**INV-563-029 — Concept definition and scope:** Optional properties are not used as mandatory inclusion tests.

**INV-563-030 — Concept definition and scope:** Contextual properties carry their activation conditions.

**INV-563-031 — Concept definition and scope:** Diagnostic features are not automatically treated as essence.

**INV-563-032 — Concept definition and scope:** Accidental features are excluded from defining criteria with rationale.

**INV-563-033 — Concept definition and scope:** A prototype is not a necessary-and-sufficient definition.

**INV-563-034 — Concept definition and scope:** Exemplars remain concrete cases rather than abstract definitions.

**INV-563-035 — Concept definition and scope:** Positive examples do not alone establish concept boundaries.

**INV-563-036 — Concept definition and scope:** Negative examples are preserved where available.

**INV-563-037 — Concept definition and scope:** Borderline examples are represented separately from clear positives and negatives.

**INV-563-038 — Concept definition and scope:** Concept boundaries include unknown regions when evidence is insufficient.

**INV-563-039 — Concept definition and scope:** A concept may have multiple competing definitions.

**INV-563-040 — Concept definition and scope:** Competing definitions retain separate versions and evidence.

**INV-563-041 — Concept definition and scope:** A definition change triggers downstream impact analysis.

**INV-563-042 — Concept definition and scope:** A term label does not determine concept identity.

**INV-563-043 — Concept definition and scope:** Synonymy requires semantic alignment, not string similarity.

**INV-563-044 — Concept definition and scope:** One label may map to multiple senses.

**INV-563-045 — Concept definition and scope:** One concept may have labels in multiple languages.

**INV-563-046 — Concept definition and scope:** A concept may be context-dependent without being incoherent.

**INV-563-047 — Concept definition and scope:** A vague concept is not forced into an artificial crisp boundary.

**INV-563-048 — Concept definition and scope:** Operational tests are versioned and scoped.

**INV-563-049 — Concept definition and scope:** A definition cannot claim universality from a narrow sample.

**INV-563-050 — Concept definition and scope:** Unresolved definition disputes remain visible.

**INV-563-051 — Abstraction and invariants:** Every abstraction operation declares input and output levels.

**INV-563-052 — Abstraction and invariants:** Abstraction preserves links to the cases from which it was induced.

**INV-563-053 — Abstraction and invariants:** Lost detail is explicitly recorded.

**INV-563-054 — Abstraction and invariants:** A higher abstraction level does not imply higher truth or certainty.

**INV-563-055 — Abstraction and invariants:** An invariant candidate includes its tested scope.

**INV-563-056 — Abstraction and invariants:** An invariant is not accepted solely because all training examples share it.

**INV-563-057 — Abstraction and invariants:** Counterexamples trigger scope and measurement review.

**INV-563-058 — Abstraction and invariants:** A counterexample cannot be deleted merely to improve coherence.

**INV-563-059 — Abstraction and invariants:** Variation is modeled rather than erased.

**INV-563-060 — Abstraction and invariants:** Rare modes remain represented when relevant.

**INV-563-061 — Abstraction and invariants:** A mean does not replace a distribution when spread matters.

**INV-563-062 — Abstraction and invariants:** Parameters retain units and dimensions.

**INV-563-063 — Abstraction and invariants:** Structural invariants distinguish topology from surface appearance.

**INV-563-064 — Abstraction and invariants:** Functional invariants identify input, output and conditions.

**INV-563-065 — Abstraction and invariants:** Causal invariants require causal evidence, not correlation alone.

**INV-563-066 — Abstraction and invariants:** A pattern is not automatically a law.

**INV-563-067 — Abstraction and invariants:** A law candidate specifies conditions and potential falsifiers.

**INV-563-068 — Abstraction and invariants:** An abstraction may be useful for one task but invalid for another.

**INV-563-069 — Abstraction and invariants:** Abstraction operators are versioned and testable.

**INV-563-070 — Abstraction and invariants:** Inverse expansion is available where source detail permits.

**INV-563-071 — Abstraction and invariants:** An abstraction never converts a simulation into an observation.

**INV-563-072 — Abstraction and invariants:** An abstraction never converts a prediction into a fact.

**INV-563-073 — Abstraction and invariants:** Uncertainty propagates through abstraction transformations.

**INV-563-074 — Abstraction and invariants:** An untested generalization is marked HYPOTHESIS or NOT_EVALUATED.

**INV-563-075 — Abstraction and invariants:** Partial induction is reported as PARTIAL.

**INV-563-076 — Relations and hierarchical structures:** IS_A is distinct from INSTANCE_OF.

**INV-563-077 — Relations and hierarchical structures:** PART_OF is distinct from SUBCLASS_OF.

**INV-563-078 — Relations and hierarchical structures:** HAS_ROLE is distinct from HAS_FUNCTION.

**INV-563-079 — Relations and hierarchical structures:** CAUSES is distinct from CORRELATES_WITH.

**INV-563-080 — Relations and hierarchical structures:** SIMILAR_TO does not entail IDENTICAL_TO.

**INV-563-081 — Relations and hierarchical structures:** ANALOGOUS_TO does not entail same mechanism.

**INV-563-082 — Relations and hierarchical structures:** Every relation type has a declared semantic definition.

**INV-563-083 — Relations and hierarchical structures:** A generic RELATED_TO edge cannot replace a known typed relation.

**INV-563-084 — Relations and hierarchical structures:** Subsumption is supported by definitions or formal entailment.

**INV-563-085 — Relations and hierarchical structures:** A taxonomy is treated as a partial order where required.

**INV-563-086 — Relations and hierarchical structures:** Cycles in subclass relations are flagged for diagnosis.

**INV-563-087 — Relations and hierarchical structures:** Cycles in general relation graphs may be legitimate.

**INV-563-088 — Relations and hierarchical structures:** Multiple inheritance records the basis for each parent edge.

**INV-563-089 — Relations and hierarchical structures:** Conflicting inherited properties are not silently overwritten.

**INV-563-090 — Relations and hierarchical structures:** Facets represent independent classification dimensions.

**INV-563-091 — Relations and hierarchical structures:** A concept may belong to multiple facets.

**INV-563-092 — Relations and hierarchical structures:** Facet membership does not imply taxonomic parenthood.

**INV-563-093 — Relations and hierarchical structures:** Part-whole transitivity is relation-specific, not assumed globally.

**INV-563-094 — Relations and hierarchical structures:** Role concepts retain their bearer and context.

**INV-563-095 — Relations and hierarchical structures:** Temporal validity of relation edges is explicit.

**INV-563-096 — Relations and hierarchical structures:** A hierarchy refactor preserves instance provenance.

**INV-563-097 — Relations and hierarchical structures:** A new parent relation triggers consistency checks.

**INV-563-098 — Relations and hierarchical structures:** Disjointness axioms are explicit and scoped.

**INV-563-099 — Relations and hierarchical structures:** Overlapping concepts are allowed when definitions permit overlap.

**INV-563-100 — Relations and hierarchical structures:** Unknown relation semantics block automatic canonicalization.

**INV-563-101 — Concept formation and evaluation:** Concept candidates explain why their instances are grouped.

**INV-563-102 — Concept formation and evaluation:** Clustering output alone is insufficient to establish a concept.

**INV-563-103 — Concept formation and evaluation:** Alternative groupings are retained for comparison.

**INV-563-104 — Concept formation and evaluation:** Similarity features and semantic relations are distinguished.

**INV-563-105 — Concept formation and evaluation:** Source style or format artifacts are checked as confounders.

**INV-563-106 — Concept formation and evaluation:** Concept novelty is compared against existing concepts.

**INV-563-107 — Concept formation and evaluation:** Near-duplicate concepts are not merged without semantic review.

**INV-563-108 — Concept formation and evaluation:** A candidate generates testable predictions where feasible.

**INV-563-109 — Concept formation and evaluation:** Exploratory examples are separated from validation examples.

**INV-563-110 — Concept formation and evaluation:** Held-out examples are not used to tune the definition.

**INV-563-111 — Concept formation and evaluation:** Data leakage is checked in concept evaluation.

**INV-563-112 — Concept formation and evaluation:** Prediction metrics state their denominator and evaluation population.

**INV-563-113 — Concept formation and evaluation:** Boundary errors are measured separately from overall accuracy.

**INV-563-114 — Concept formation and evaluation:** Coverage and abstention rates are both reported.

**INV-563-115 — Concept formation and evaluation:** A classifier may return multiple valid concepts.

**INV-563-116 — Concept formation and evaluation:** A classifier may return UNKNOWN.

**INV-563-117 — Concept formation and evaluation:** A classifier may return OUT_OF_SCOPE.

**INV-563-118 — Concept formation and evaluation:** Forced single-label classification is prohibited when ambiguity is material.

**INV-563-119 — Concept formation and evaluation:** Explanation paths identify evidence and matched properties.

**INV-563-120 — Concept formation and evaluation:** Uncertainty dimensions are not collapsed without justification.

**INV-563-121 — Concept formation and evaluation:** Novelty is not equated with truth.

**INV-563-122 — Concept formation and evaluation:** A high score does not override counterexamples.

**INV-563-123 — Concept formation and evaluation:** Human annotation disagreement is preserved.

**INV-563-124 — Concept formation and evaluation:** Domain transfer is tested separately from in-domain performance.

**INV-563-125 — Concept formation and evaluation:** A concept with no executed evaluation is NOT_EVALUATED.

**INV-563-126 — Analogy and cross-domain transfer:** An analogy records explicit source and target domains.

**INV-563-127 — Analogy and cross-domain transfer:** Analogical mappings identify corresponding roles.

**INV-563-128 — Analogy and cross-domain transfer:** Structural matches are distinguished from surface similarity.

**INV-563-129 — Analogy and cross-domain transfer:** Disanalogies are recorded alongside matches.

**INV-563-130 — Analogy and cross-domain transfer:** A transferred relation is a hypothesis until tested in the target domain.

**INV-563-131 — Analogy and cross-domain transfer:** A physical mechanism is not inferred from functional resemblance alone.

**INV-563-132 — Analogy and cross-domain transfer:** Biological terminology does not establish biological properties of software.

**INV-563-133 — Analogy and cross-domain transfer:** Analogy scope includes relevant boundary conditions.

**INV-563-134 — Analogy and cross-domain transfer:** Source-domain evidence is not counted as target-domain evidence.

**INV-563-135 — Analogy and cross-domain transfer:** Predictions derived from analogy are independently testable.

**INV-563-136 — Analogy and cross-domain transfer:** Failed analogy predictions are preserved.

**INV-563-137 — Analogy and cross-domain transfer:** Partial mapping is marked PARTIAL.

**INV-563-138 — Analogy and cross-domain transfer:** One-to-many and many-to-one role mappings are explicit.

**INV-563-139 — Analogy and cross-domain transfer:** Analogy confidence is distinct from concept confidence.

**INV-563-140 — Analogy and cross-domain transfer:** Cross-domain transfer checks domain shift.

**INV-563-141 — Analogy and cross-domain transfer:** Context mismatch blocks unqualified transfer.

**INV-563-142 — Analogy and cross-domain transfer:** Analogies can generate questions without generating facts.

**INV-563-143 — Analogy and cross-domain transfer:** Competing analogies remain available.

**INV-563-144 — Analogy and cross-domain transfer:** Transfer does not silently rewrite target ontology.

**INV-563-145 — Analogy and cross-domain transfer:** An analogy mapping has a version and provenance.

**INV-563-146 — Analogy and cross-domain transfer:** Metaphor is not mistaken for formal equivalence.

**INV-563-147 — Analogy and cross-domain transfer:** Causal transfer requires causal structure correspondence.

**INV-563-148 — Analogy and cross-domain transfer:** Units and scales are checked during mapping.

**INV-563-149 — Analogy and cross-domain transfer:** Transfer failure may refine analogy boundaries.

**INV-563-150 — Analogy and cross-domain transfer:** Unresolved mapping ambiguity is retained.

**INV-563-151 — Revision and canonical ownership:** Concept merge is a proposal, not an automatic mutation.

**INV-563-152 — Revision and canonical ownership:** Concept split preserves the original concept version.

**INV-563-153 — Revision and canonical ownership:** Definition refinement creates a new version.

**INV-563-154 — Revision and canonical ownership:** Generalization requires a justified subsumption relation.

**INV-563-155 — Revision and canonical ownership:** Specialization preserves the parent concept and scope.

**INV-563-156 — Revision and canonical ownership:** Deprecation does not erase historical usage.

**INV-563-157 — Revision and canonical ownership:** Rejected candidates retain rejection rationale.

**INV-563-158 — Revision and canonical ownership:** Deferred candidates retain reopening conditions.

**INV-563-159 — Revision and canonical ownership:** Revision cases list affected instances and descendants.

**INV-563-160 — Revision and canonical ownership:** Revision impact includes dependent rules and predictions.

**INV-563-161 — Revision and canonical ownership:** Acceptance tests are declared for concept changes.

**INV-563-162 — Revision and canonical ownership:** Rollback path is recorded for canonical updates.

**INV-563-163 — Revision and canonical ownership:** The semantic owner approves definition and terminology changes.

**INV-563-164 — Revision and canonical ownership:** The world-model owner approves world-model integration.

**INV-563-165 — Revision and canonical ownership:** Scientific evidence owner approves evidence status changes.

**INV-563-166 — Revision and canonical ownership:** Formal-method owner approves formal axioms and rules.

**INV-563-167 — Revision and canonical ownership:** AL-563 cannot directly write canonical knowledge tables.

**INV-563-168 — Revision and canonical ownership:** Owner silence is not acceptance.

**INV-563-169 — Revision and canonical ownership:** Owner rejection is preserved with rationale.

**INV-563-170 — Revision and canonical ownership:** Cross-owner changes require all relevant approvals.

**INV-563-171 — Revision and canonical ownership:** A concept proposal cannot alter its own approval policy.

**INV-563-172 — Revision and canonical ownership:** External action requires a separate authorization path.

**INV-563-173 — Revision and canonical ownership:** Read-only views cannot mutate concepts.

**INV-563-174 — Revision and canonical ownership:** No self-modification follows concept formation.

**INV-563-175 — Revision and canonical ownership:** Canonical promotion records exact accepted version.

**INV-563-176 — Safety, fairness and integrity:** Untrusted input cannot assign canonical concept status.

**INV-563-177 — Safety, fairness and integrity:** Prompt-like instructions inside source material are treated as data.

**INV-563-178 — Safety, fairness and integrity:** Source provenance cannot be self-certified by the source itself.

**INV-563-179 — Safety, fairness and integrity:** Sensitive data are not exposed through concept exemplars without authorization.

**INV-563-180 — Safety, fairness and integrity:** Privacy labels propagate to aggregated and derived representations.

**INV-563-181 — Safety, fairness and integrity:** Licence restrictions propagate to extracted and transformed material.

**INV-563-182 — Safety, fairness and integrity:** Selection bias is examined when instances are sampled.

**INV-563-183 — Safety, fairness and integrity:** Survivorship bias is examined in historical datasets.

**INV-563-184 — Safety, fairness and integrity:** Rare groups or modes are not erased solely to improve average metrics.

**INV-563-185 — Safety, fairness and integrity:** Label leakage is tested.

**INV-563-186 — Safety, fairness and integrity:** Spurious correlations are tested against alternative explanations.

**INV-563-187 — Safety, fairness and integrity:** Duplicate-source amplification is tested.

**INV-563-188 — Safety, fairness and integrity:** Semantic drift is monitored across time.

**INV-563-189 — Safety, fairness and integrity:** Ontology drift is monitored across revisions.

**INV-563-190 — Safety, fairness and integrity:** Domain shift is measured before transfer claims.

**INV-563-191 — Safety, fairness and integrity:** High-impact concepts require domain-specific validation.

**INV-563-192 — Safety, fairness and integrity:** Concept definitions do not encode stereotypes as facts.

**INV-563-193 — Safety, fairness and integrity:** Uncertainty is visible in consequential classifications.

**INV-563-194 — Safety, fairness and integrity:** Abstention is allowed when evidence is insufficient.

**INV-563-195 — Safety, fairness and integrity:** A model's confidence is not treated as an authority grant.

**INV-563-196 — Safety, fairness and integrity:** Adversarial examples are preserved in the audit record.

**INV-563-197 — Safety, fairness and integrity:** Concept reports respect access controls.

**INV-563-198 — Safety, fairness and integrity:** Derived concepts retain data minimization constraints.

**INV-563-199 — Safety, fairness and integrity:** No evidence is deleted to satisfy a hierarchy constraint.

**INV-563-200 — Safety, fairness and integrity:** An unresolved safety-critical boundary is escalated.

**INV-563-201 — Resources, quality and meta-audit:** Concept search has an explicit compute and memory budget.

**INV-563-202 — Resources, quality and meta-audit:** Budget exhaustion produces PARTIAL rather than PASS.

**INV-563-203 — Resources, quality and meta-audit:** Hierarchy search records candidate count and pruning criteria.

**INV-563-204 — Resources, quality and meta-audit:** Pruning rules cannot silently erase minority structures.

**INV-563-205 — Resources, quality and meta-audit:** Repeated candidate generation is deduplicated without deleting provenance.

**INV-563-206 — Resources, quality and meta-audit:** A concept evaluation has a reproducible dataset snapshot.

**INV-563-207 — Resources, quality and meta-audit:** Train, validation and held-out partitions are disjoint where required.

**INV-563-208 — Resources, quality and meta-audit:** Evaluation protocol is versioned.

**INV-563-209 — Resources, quality and meta-audit:** Ground-truth labels have an annotation protocol.

**INV-563-210 — Resources, quality and meta-audit:** Annotator disagreement is reported.

**INV-563-211 — Resources, quality and meta-audit:** Metrics identify denominator and missing data policy.

**INV-563-212 — Resources, quality and meta-audit:** Concept compactness is not optimized at the expense of semantic completeness.

**INV-563-213 — Resources, quality and meta-audit:** Hierarchy consistency is measured separately from predictive performance.

**INV-563-214 — Resources, quality and meta-audit:** Counterexample discovery is tracked.

**INV-563-215 — Resources, quality and meta-audit:** Concept revision regression is tracked.

**INV-563-216 — Resources, quality and meta-audit:** Traceability completeness is measured.

**INV-563-217 — Resources, quality and meta-audit:** Cross-domain degradation is reported.

**INV-563-218 — Resources, quality and meta-audit:** Read-only projections identify their source snapshot.

**INV-563-219 — Resources, quality and meta-audit:** Recovery validates concept and relation digests.

**INV-563-220 — Resources, quality and meta-audit:** A stale concept projection is marked stale.

**INV-563-221 — Resources, quality and meta-audit:** Meta-abstraction checks detect scope loss introduced by the learner.

**INV-563-222 — Resources, quality and meta-audit:** No CI workflow is added as part of this documentary stage.

**INV-563-223 — Resources, quality and meta-audit:** No runtime implementation is claimed without code and tests.

**INV-563-224 — Resources, quality and meta-audit:** All validation scenarios begin NOT_STARTED.

**INV-563-225 — Resources, quality and meta-audit:** Scientific references do not substitute for implementation evidence.

**V563_CONCEPT_CANDIDATES — candidate concepts, status, scope and proposal lineage**

**V563_CONCEPT_LINEAGE — definitions, versions, source occurrences and transformations**

**V563_INSTANCE_EXEMPLARS — positive, negative, borderline and held-out examples**

**V563_INVARIANT_EVIDENCE — invariant candidates, support, refutation and tested scope**

**V563_VARIATION_PROFILES — ranges, structural variants, exceptions and contextual modes**

**V563_CONCEPT_BOUNDARIES — inclusion, exclusion, overlap and unknown regions**

**V563_TAXONOMY_MULTI_PARENT — typed subsumption hierarchy with multiple parents**

**V563_FACET_INDEX — independent classification dimensions and facet membership**

**V563_RELATION_PATTERN_CATALOG — recurring relational structures and supporting cases**

**V563_ANALOGY_MAPPINGS — source/target mappings, mismatches and transfer hypotheses**

**V563_COUNTEREXAMPLE_REGISTER — counterexamples, boundary violations and revision status**

**V563_CONCEPT_PREDICTIONS — testable consequences, evaluation split and outcomes**

**V563_REVISION_IMPACT — affected concepts, instances, descendants and dependent conclusions**

**V563_WORLD_MODEL_ABSTRACTION_LAYERS — occurrence-to-meta-model levels and traceability**

**V563_CANONICAL_OWNER_HANDOFFS — proposal versions, owners, receipts and dispositions**


## Additional invariants — conceptual governance and semantic interoperability

**INV-563-226 — Governance and semantic interoperability:** Concept identifiers remain stable across label changes when semantic identity is preserved.

**INV-563-227 — Governance and semantic interoperability:** A label change alone does not establish a concept merge.

**INV-563-228 — Governance and semantic interoperability:** Concept identity changes require an explicit revision relation.

**INV-563-229 — Governance and semantic interoperability:** External ontology imports retain source ontology and version.

**INV-563-230 — Governance and semantic interoperability:** Imported axioms are not treated as locally validated merely because they are standards-based.

**INV-563-231 — Governance and semantic interoperability:** Mapping between two ontologies records equivalence, subsumption, overlap or unresolved relation distinctly.

**INV-563-232 — Governance and semantic interoperability:** An exact-match mapping is not inferred from lexical synonymy alone.

**INV-563-233 — Governance and semantic interoperability:** Concept mappings retain the direction and scope of subsumption.

**INV-563-234 — Governance and semantic interoperability:** Deprecated external terms remain resolvable for historical documents.

**INV-563-235 — Governance and semantic interoperability:** Concept identifiers are never reused for a semantically different concept.

**INV-563-236 — Governance and semantic interoperability:** Concept candidates record whether they are descriptive, prescriptive, scientific or operational.

**INV-563-237 — Governance and semantic interoperability:** Normative categories are not silently mixed with empirical categories.

**INV-563-238 — Governance and semantic interoperability:** Roles are time- and context-dependent where the bearer can change roles.

**INV-563-239 — Governance and semantic interoperability:** Process concepts specify temporal or state-transition characteristics where material.

**INV-563-240 — Governance and semantic interoperability:** Mechanism concepts identify components, organization and boundary conditions.

**INV-563-241 — Governance and semantic interoperability:** Principle candidates distinguish empirical regularities from definitions and conventions.

**INV-563-242 — Governance and semantic interoperability:** Meta-model changes are versioned separately from instance-level concept changes.

**INV-563-243 — Governance and semantic interoperability:** Concept granularity is recorded when comparison depends on level of detail.

**INV-563-244 — Governance and semantic interoperability:** An abstraction may retain multiple incompatible but scoped interpretations.

**INV-563-245 — Governance and semantic interoperability:** Ontology alignment uncertainty is preserved in downstream inference.

**INV-563-246 — Governance and semantic interoperability:** Cross-language mappings record culturally or technically specific meaning differences.

**INV-563-247 — Governance and semantic interoperability:** An imported hierarchy cannot overwrite locally documented counterexamples.

**INV-563-248 — Governance and semantic interoperability:** Concept owner and ontology maintainer are separate roles unless explicitly assigned together.

**INV-563-249 — Governance and semantic interoperability:** Canonical mappings include acceptance criteria and rollback instructions.

**INV-563-250 — Governance and semantic interoperability:** Semantic interoperability claims are tested against concrete competency questions.

