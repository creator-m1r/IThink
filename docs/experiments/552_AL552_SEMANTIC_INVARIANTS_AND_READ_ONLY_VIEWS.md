# AL-AR04-552 — Semantic Understanding and Compositional Reasoning Invariants

**Статус:** L1 documentary invariants; runtime enforcement не заявляется.

- **INV-552-001** [Semantic identity and provenance] Every semantic assertion has a stable identifier.
- **INV-552-002** [Semantic identity and provenance] Every concept candidate links to source evidence.
- **INV-552-003** [Semantic identity and provenance] A lexical string is not itself a concept identity.
- **INV-552-004** [Semantic identity and provenance] A term can map to multiple context-specific concepts.
- **INV-552-005** [Semantic identity and provenance] One concept can have multiple labels and synonyms.
- **INV-552-006** [Semantic identity and provenance] Language and locale are explicit when known.
- **INV-552-007** [Semantic identity and provenance] Original source wording is retained or addressable.
- **INV-552-008** [Semantic identity and provenance] Normalization records method and version.
- **INV-552-009** [Semantic identity and provenance] Normalization does not erase ambiguity.
- **INV-552-010** [Semantic identity and provenance] Concept identity is distinct from entity identity.
- **INV-552-011** [Semantic identity and provenance] Class is distinct from instance.
- **INV-552-012** [Semantic identity and provenance] Type is distinct from token occurrence.
- **INV-552-013** [Semantic identity and provenance] Definition has provenance.
- **INV-552-014** [Semantic identity and provenance] Definition has scope and effective context.
- **INV-552-015** [Semantic identity and provenance] Alternative definitions remain representable.
- **INV-552-016** [Semantic identity and provenance] Definition revision does not erase prior versions.
- **INV-552-017** [Semantic identity and provenance] Unresolved concept identity remains unresolved.
- **INV-552-018** [Semantic identity and provenance] Cross-language equivalence is evidence-backed.
- **INV-552-019** [Semantic identity and provenance] Translation equivalence preserves domain qualifiers.
- **INV-552-020** [Semantic identity and provenance] Homonyms are not silently merged.
- **INV-552-021** [Semantic identity and provenance] Synonyms do not create duplicate canonical concepts automatically.
- **INV-552-022** [Semantic identity and provenance] Semantic assertion distinguishes source statement from system interpretation.
- **INV-552-023** [Semantic identity and provenance] Extracted meaning retains transformation lineage.
- **INV-552-024** [Semantic identity and provenance] Context window and reference resolution basis are recorded.
- **INV-552-025** [Semantic identity and provenance] Semantic confidence semantics are explicit.
- **INV-552-026** [Concept structure and attributes] Concept attributes have declared types.
- **INV-552-027** [Concept structure and attributes] Attribute units are explicit for dimensional values.
- **INV-552-028** [Concept structure and attributes] Attribute value ranges retain bounds and inclusivity.
- **INV-552-029** [Concept structure and attributes] Unknown attribute is distinct from false attribute.
- **INV-552-030** [Concept structure and attributes] Not-applicable attribute is distinct from missing attribute.
- **INV-552-031** [Concept structure and attributes] Typical property is distinct from necessary property.
- **INV-552-032** [Concept structure and attributes] Necessary property is distinct from sufficient property.
- **INV-552-033** [Concept structure and attributes] Defeasible property is labelled as defeasible.
- **INV-552-034** [Concept structure and attributes] Counterexamples can invalidate a proposed necessary property.
- **INV-552-035** [Concept structure and attributes] Concept definitions preserve exclusions where supplied.
- **INV-552-036** [Concept structure and attributes] Part-whole relation has direction.
- **INV-552-037** [Concept structure and attributes] Component multiplicity is explicit when known.
- **INV-552-038** [Concept structure and attributes] Composition preserves nested hierarchy.
- **INV-552-039** [Concept structure and attributes] Material is distinct from component.
- **INV-552-040** [Concept structure and attributes] Function is distinct from behavior.
- **INV-552-041** [Concept structure and attributes] Intended function is distinct from observed function.
- **INV-552-042** [Concept structure and attributes] Affordance is context-dependent.
- **INV-552-043** [Concept structure and attributes] Capability claim includes operating conditions.
- **INV-552-044** [Concept structure and attributes] Concept abstraction preserves distinguishing features.
- **INV-552-045** [Concept structure and attributes] Abstraction loss is documented.
- **INV-552-046** [Concept structure and attributes] Generalization does not erase domain restrictions.
- **INV-552-047** [Concept structure and attributes] Concept boundaries permit unknown and borderline cases.
- **INV-552-048** [Concept structure and attributes] Hybrid concepts can carry multiple parent categories.
- **INV-552-049** [Concept structure and attributes] Concept prototypes do not replace formal definitions.
- **INV-552-050** [Concept structure and attributes] Concept versions retain historical context.
- **INV-552-051** [Typed relations and composition] Every relation has a declared relation type.
- **INV-552-052** [Typed relations and composition] Relation direction is explicit where applicable.
- **INV-552-053** [Typed relations and composition] Relation polarity is explicit where applicable.
- **INV-552-054** [Typed relations and composition] Relation qualifiers retain time and conditions.
- **INV-552-055** [Typed relations and composition] Association is not automatically causation.
- **INV-552-056** [Typed relations and composition] Co-occurrence is not automatically functional dependence.
- **INV-552-057** [Typed relations and composition] Part-of is not interchangeable with instance-of.
- **INV-552-058** [Typed relations and composition] SubClassOf is not interchangeable with instance-of.
- **INV-552-059** [Typed relations and composition] Uses is not interchangeable with causes.
- **INV-552-060** [Typed relations and composition] Produces is not interchangeable with enables.
- **INV-552-061** [Typed relations and composition] Temporal-before is distinct from causal-before.
- **INV-552-062** [Typed relations and composition] Spatial adjacency is distinct from physical connection.
- **INV-552-063** [Typed relations and composition] Relation source evidence is retained.
- **INV-552-064** [Typed relations and composition] Relation confidence is not copied from endpoint confidence.
- **INV-552-065** [Typed relations and composition] Inverse relation is generated only when logically valid.
- **INV-552-066** [Typed relations and composition] Symmetric relation is declared symmetric.
- **INV-552-067** [Typed relations and composition] Transitive closure is applied only to valid relation types.
- **INV-552-068** [Typed relations and composition] Composition graph preserves node and edge provenance.
- **INV-552-069** [Typed relations and composition] Graph cycles are allowed only where relation semantics permit.
- **INV-552-070** [Typed relations and composition] Semantic graph updates are versioned.
- **INV-552-071** [Typed relations and composition] Contradictory edges are retained with conflict status.
- **INV-552-072** [Typed relations and composition] Context-specific relation does not become universal.
- **INV-552-073** [Typed relations and composition] Quantified relation preserves cardinality constraints.
- **INV-552-074** [Typed relations and composition] Role labels are scoped to event or process context.
- **INV-552-075** [Typed relations and composition] Graph serialization preserves semantic type information.
- **INV-552-076** [Logic, scope and inference] Negation scope is explicit.
- **INV-552-077** [Logic, scope and inference] Modal operator is explicit.
- **INV-552-078** [Logic, scope and inference] Possibility is distinct from actuality.
- **INV-552-079** [Logic, scope and inference] Necessity is distinct from high probability.
- **INV-552-080** [Logic, scope and inference] Permission is distinct from capability.
- **INV-552-081** [Logic, scope and inference] Prohibition is distinct from inability.
- **INV-552-082** [Logic, scope and inference] Intention is distinct from execution.
- **INV-552-083** [Logic, scope and inference] Conditional antecedent and consequent are distinct.
- **INV-552-084** [Logic, scope and inference] Universal quantification is distinct from existential quantification.
- **INV-552-085** [Logic, scope and inference] Exception scope is represented.
- **INV-552-086** [Logic, scope and inference] Temporal validity interval is explicit where known.
- **INV-552-087** [Logic, scope and inference] Spatial scope is explicit where relevant.
- **INV-552-088** [Logic, scope and inference] Inference rule is named and versioned.
- **INV-552-089** [Logic, scope and inference] Each inference step cites its premises.
- **INV-552-090** [Logic, scope and inference] Inference dependencies are reconstructable.
- **INV-552-091** [Logic, scope and inference] Entailment is distinct from plausibility.
- **INV-552-092** [Logic, scope and inference] Analogy is distinct from deduction.
- **INV-552-093** [Logic, scope and inference] Heuristic conclusion is labelled heuristic.
- **INV-552-094** [Logic, scope and inference] Contradiction is distinct from context variation.
- **INV-552-095** [Logic, scope and inference] Circular support is detected or explicitly bounded.
- **INV-552-096** [Logic, scope and inference] No conclusion is stronger than its premises permit.
- **INV-552-097** [Logic, scope and inference] Uncertainty propagates through multi-step inference.
- **INV-552-098** [Logic, scope and inference] Default assumptions are explicit and defeasible.
- **INV-552-099** [Logic, scope and inference] Abstention is allowed when semantics are underdetermined.
- **INV-552-100** [Logic, scope and inference] Explanation path does not omit critical premises.
- **INV-552-101** [Classification, analogy and transfer] Classification records the criteria used.
- **INV-552-102** [Classification, analogy and transfer] Classification supports multiple inheritance where justified.
- **INV-552-103** [Classification, analogy and transfer] Class assignment records confidence and alternatives.
- **INV-552-104** [Classification, analogy and transfer] Boundary cases are not forced into known classes.
- **INV-552-105** [Classification, analogy and transfer] New category is a hypothesis before governance approval.
- **INV-552-106** [Classification, analogy and transfer] Category discovery records supporting and opposing examples.
- **INV-552-107** [Classification, analogy and transfer] Negative examples are included in category evaluation.
- **INV-552-108** [Classification, analogy and transfer] Subsumption is checked for contradictory constraints.
- **INV-552-109** [Classification, analogy and transfer] Analogy maps relational structure, not surface similarity alone.
- **INV-552-110** [Classification, analogy and transfer] Analogy mapping records unmatched roles.
- **INV-552-111** [Classification, analogy and transfer] Transferred property records its source domain.
- **INV-552-112** [Classification, analogy and transfer] Transfer records target-domain assumptions.
- **INV-552-113** [Classification, analogy and transfer] Units and scales are reconciled before quantitative transfer.
- **INV-552-114** [Classification, analogy and transfer] Domain-specific definitions remain distinct.
- **INV-552-115** [Classification, analogy and transfer] Cross-domain transfer records validity limits.
- **INV-552-116** [Classification, analogy and transfer] Transfer failure is retained as evidence.
- **INV-552-117** [Classification, analogy and transfer] Concept drift can trigger category review.
- **INV-552-118** [Classification, analogy and transfer] Taxonomic revision is versioned.
- **INV-552-119** [Classification, analogy and transfer] Classification history remains auditable.
- **INV-552-120** [Classification, analogy and transfer] Novel combinations are evaluated compositionally.
- **INV-552-121** [Classification, analogy and transfer] Compositional generalization is tested on unseen combinations.
- **INV-552-122** [Classification, analogy and transfer] Memorized phrase matching is not sufficient evidence of concept understanding.
- **INV-552-123** [Classification, analogy and transfer] Semantic competence is evaluated with counterexamples.
- **INV-552-124** [Classification, analogy and transfer] Out-of-domain meaning can remain unknown.
- **INV-552-125** [Classification, analogy and transfer] Transfer cannot silently alter canonical domain facts.
- **INV-552-126** [Contradiction, revision and canonical integration] Contradictory claims retain their individual provenance.
- **INV-552-127** [Contradiction, revision and canonical integration] Contradiction resolution states its decision rule.
- **INV-552-128** [Contradiction, revision and canonical integration] Source disagreement is distinct from logical inconsistency.
- **INV-552-129** [Contradiction, revision and canonical integration] Different effective dates can explain apparent contradiction.
- **INV-552-130** [Contradiction, revision and canonical integration] Different units can explain apparent numerical disagreement.
- **INV-552-131** [Contradiction, revision and canonical integration] Different populations or conditions can explain context variation.
- **INV-552-132** [Contradiction, revision and canonical integration] Superseded definitions remain historically available.
- **INV-552-133** [Contradiction, revision and canonical integration] Semantic updates are append-only or versioned.
- **INV-552-134** [Contradiction, revision and canonical integration] No historical source statement is rewritten during normalization.
- **INV-552-135** [Contradiction, revision and canonical integration] Canonical concept merge requires evidence and governed rules.
- **INV-552-136** [Contradiction, revision and canonical integration] Concept split preserves the prior identity and lineage.
- **INV-552-137** [Contradiction, revision and canonical integration] Canonical entity ownership remains with AL-538.
- **INV-552-138** [Contradiction, revision and canonical integration] AL-552 does not create a second ontology.
- **INV-552-139** [Contradiction, revision and canonical integration] AL-552 does not create a second durable memory.
- **INV-552-140** [Contradiction, revision and canonical integration] World fact promotion follows AL-550 evidence governance.
- **INV-552-141** [Contradiction, revision and canonical integration] Hypothesis does not become fact through repeated restatement.
- **INV-552-142** [Contradiction, revision and canonical integration] Inference dependencies are invalidated when premises are withdrawn.
- **INV-552-143** [Contradiction, revision and canonical integration] Dependent classifications are recomputed after definition revision.
- **INV-552-144** [Contradiction, revision and canonical integration] Semantic cache is disposable and noncanonical.
- **INV-552-145** [Contradiction, revision and canonical integration] Synchronization is idempotent.
- **INV-552-146** [Contradiction, revision and canonical integration] Concurrent updates expose conflicts.
- **INV-552-147** [Contradiction, revision and canonical integration] Rollback restores a prior consistent semantic projection.
- **INV-552-148** [Contradiction, revision and canonical integration] Semantic history supports as-of-time queries.
- **INV-552-149** [Contradiction, revision and canonical integration] Human correction preserves previous interpretation and rationale.
- **INV-552-150** [Contradiction, revision and canonical integration] Audit can reconstruct why a concept was assigned a meaning.
- **INV-552-151** [Evaluation, robustness and governance] Evaluation distinguishes lexical accuracy from semantic competence.
- **INV-552-152** [Evaluation, robustness and governance] Evaluation distinguishes classification from compositional reasoning.
- **INV-552-153** [Evaluation, robustness and governance] Evaluation includes unseen concept combinations.
- **INV-552-154** [Evaluation, robustness and governance] Evaluation includes paraphrase and multilingual variation.
- **INV-552-155** [Evaluation, robustness and governance] Evaluation includes ambiguous references.
- **INV-552-156** [Evaluation, robustness and governance] Evaluation includes negation and modal scope.
- **INV-552-157** [Evaluation, robustness and governance] Evaluation includes temporal and conditional scope.
- **INV-552-158** [Evaluation, robustness and governance] Evaluation includes counterexamples and exceptions.
- **INV-552-159** [Evaluation, robustness and governance] Evaluation includes contradictory and incomplete evidence.
- **INV-552-160** [Evaluation, robustness and governance] Evaluation includes domain-specific homonyms.
- **INV-552-161** [Evaluation, robustness and governance] Evaluation includes unit conversion and dimensional reasoning.
- **INV-552-162** [Evaluation, robustness and governance] Evaluation includes part-whole and function distinctions.
- **INV-552-163** [Evaluation, robustness and governance] Evaluation includes analogy with misleading surface similarity.
- **INV-552-164** [Evaluation, robustness and governance] Evaluation includes cross-domain transfer limits.
- **INV-552-165** [Evaluation, robustness and governance] Evaluation includes long dependency chains.
- **INV-552-166** [Evaluation, robustness and governance] Evaluation detects circular reasoning.
- **INV-552-167** [Evaluation, robustness and governance] Evaluation measures explanation premise coverage.
- **INV-552-168** [Evaluation, robustness and governance] Evaluation measures calibration and abstention quality.
- **INV-552-169** [Evaluation, robustness and governance] Evaluation includes distribution shift.
- **INV-552-170** [Evaluation, robustness and governance] Evaluation includes adversarially ambiguous wording.
- **INV-552-171** [Evaluation, robustness and governance] Sensitive semantic inference is purpose-limited.
- **INV-552-172** [Evaluation, robustness and governance] Untrusted text cannot alter governing policy.
- **INV-552-173** [Evaluation, robustness and governance] Semantic confidence cannot grant action authorization.
- **INV-552-174** [Evaluation, robustness and governance] Resource bounds are recorded for large graph reasoning.
- **INV-552-175** [Evaluation, robustness and governance] Perception capability does not imply consciousness.

## Read-only views

| View | Назначение |
|---|---|
| concept_identity_view | термины, языки, контексты, кандидаты идентичности и основания сопоставления |
| definition_history_view | версии определений, область действия, необходимые/достаточные признаки и источники |
| concept_attribute_view | типизированные свойства, единицы, диапазоны, пропуски и ограничения |
| typed_relation_view | тип, направление, полярность, временные условия и происхождение отношений |
| composition_graph_view | понятия, части, целые, функции, роли и композиционные зависимости |
| semantic_scope_view | отрицание, модальность, условия, время, пространство и кванторы |
| ambiguity_hypothesis_view | альтернативные разборы, контекстные основания и unresolved cases |
| contradiction_ledger_view | логические, количественные, временные и контекстные конфликты |
| classification_boundary_view | классы, критерии, пограничные случаи, исключения и отрицательные примеры |
| analogy_transfer_view | соответствия ролей, переносимые свойства и доменные ограничения |
| inference_dependency_view | предпосылки, правила, цепочки, зависимые выводы и циклы |
| semantic_evidence_lineage_view | исходные сигналы, документы, перцепты, преобразования и выводы |
| concept_revision_view | изменения определений, split/merge, supersession и история |
| knowledge_gap_view | недостающие определения, примеры, контрпримеры, единицы и контекст |
| semantic_evaluation_view | наборы задач, метрики, распределение ошибок, abstention и domain shift |
