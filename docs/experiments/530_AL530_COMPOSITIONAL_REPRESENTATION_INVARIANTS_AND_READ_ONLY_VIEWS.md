# AL-AR04-530 — Compositional Representation Invariants and Read-only Views

## 1. Invariant register

- **INV-530-001:** [unified identity and ownership] All language and symbolic functions belong to one Cognitive Identity.
- **INV-530-002:** [unified identity and ownership] No parser, translator, grammar, ontology adapter or modality handler becomes an independent mind.
- **INV-530-003:** [unified identity and ownership] All semantic results are linked to the shared Working State and canonical world model.
- **INV-530-004:** [unified identity and ownership] Functional decomposition does not create independent global goals or decision authorities.
- **INV-530-005:** [unified identity and ownership] Parallel interpretation candidates remain processes within one mind.
- **INV-530-006:** [unified identity and ownership] Domain-specific representation packages are governed modules, not private semantic memories.
- **INV-530-007:** [unified identity and ownership] AL-530 does not create a duplicate lexicon, concept graph or representation portfolio.
- **INV-530-008:** [unified identity and ownership] Owner boundaries remain explicit and version-pinned.
- **INV-530-009:** [unified identity and ownership] Every cross-owner handoff preserves provenance and uncertainty.
- **INV-530-010:** [unified identity and ownership] Only the designated owner may change its canonical semantic object.
- **INV-530-011:** [form and meaning distinctions] A symbol form is not its sense.
- **INV-530-012:** [form and meaning distinctions] A sense is not automatically a concept identity.
- **INV-530-013:** [form and meaning distinctions] A concept is not necessarily a concrete referent.
- **INV-530-014:** [form and meaning distinctions] A referent is not identical to a representation artifact.
- **INV-530-015:** [form and meaning distinctions] A representation artifact is not the represented state of the world.
- **INV-530-016:** [form and meaning distinctions] A syntax tree is not a complete semantic interpretation.
- **INV-530-017:** [form and meaning distinctions] A well-formed expression is not necessarily true.
- **INV-530-018:** [form and meaning distinctions] A true proposition is not necessarily pragmatically intended.
- **INV-530-019:** [form and meaning distinctions] A successful output is not proof of correct understanding.
- **INV-530-020:** [form and meaning distinctions] An executable expression is not automatically authorized to execute.
- **INV-530-021:** [identity and provenance] Every representation instance has a stable local identity.
- **INV-530-022:** [identity and provenance] Every representation instance records source provenance.
- **INV-530-023:** [identity and provenance] Derived representations link to all material source versions.
- **INV-530-024:** [identity and provenance] Transformation rules have immutable version identifiers.
- **INV-530-025:** [identity and provenance] An edited representation is not silently treated as the original.
- **INV-530-026:** [identity and provenance] Copied text is not treated as an independently grounded concept.
- **INV-530-027:** [identity and provenance] Aliases do not collapse distinct symbol senses.
- **INV-530-028:** [identity and provenance] Equivalent spelling does not prove equivalent meaning.
- **INV-530-029:** [identity and provenance] Same referent does not imply same representation identity.
- **INV-530-030:** [identity and provenance] Provenance survives serialization and format conversion.
- **INV-530-031:** [symbol and sense resolution] Symbol occurrences are distinguished from symbol types.
- **INV-530-032:** [symbol and sense resolution] Symbol interpretation is context-sensitive where the language permits it.
- **INV-530-033:** [symbol and sense resolution] Polysemy is preserved until contextual evidence resolves it.
- **INV-530-034:** [symbol and sense resolution] Homonymy is not resolved solely by token frequency.
- **INV-530-035:** [symbol and sense resolution] Unresolved sense remains an explicit alternative.
- **INV-530-036:** [symbol and sense resolution] Variables retain binding scope.
- **INV-530-037:** [symbol and sense resolution] Names and identifiers are not interpreted as natural-language descriptions by default.
- **INV-530-038:** [symbol and sense resolution] Operators retain arity and precedence.
- **INV-530-039:** [symbol and sense resolution] Units and type annotations are part of the interpreted structure.
- **INV-530-040:** [symbol and sense resolution] Unknown symbols are not silently replaced by familiar symbols.
- **INV-530-041:** [typed compositional structure] Every composition node declares its operation.
- **INV-530-042:** [typed compositional structure] Every composition node declares input types.
- **INV-530-043:** [typed compositional structure] Every composition node declares output type.
- **INV-530-044:** [typed compositional structure] Argument roles and ordering are explicit.
- **INV-530-045:** [typed compositional structure] Non-commutative relations preserve direction.
- **INV-530-046:** [typed compositional structure] Variable binding and scope are preserved.
- **INV-530-047:** [typed compositional structure] Composition order is recorded when order affects meaning.
- **INV-530-048:** [typed compositional structure] Ill-typed composition is rejected or marked unresolved.
- **INV-530-049:** [typed compositional structure] Partial structures remain distinguishable from complete interpretations.
- **INV-530-050:** [typed compositional structure] Composition never erases source constituents or their provenance.
- **INV-530-051:** [context and pragmatics] Context is represented explicitly when it affects interpretation.
- **INV-530-052:** [context and pragmatics] Speaker and addressee roles are not inferred from arbitrary names.
- **INV-530-053:** [context and pragmatics] Indexicals resolve against a versioned context frame.
- **INV-530-054:** [context and pragmatics] Discourse context and external world context remain distinguishable.
- **INV-530-055:** [context and pragmatics] Literal content is distinguished from pragmatic enrichment.
- **INV-530-056:** [context and pragmatics] Presupposition is not silently converted into asserted fact.
- **INV-530-057:** [context and pragmatics] Implicature is defeasible and labeled as inference.
- **INV-530-058:** [context and pragmatics] Metaphor and idiom are not forced into literal composition.
- **INV-530-059:** [context and pragmatics] Intention hypotheses remain hypotheses absent confirmation.
- **INV-530-060:** [context and pragmatics] Context changes can invalidate a previously valid interpretation.
- **INV-530-061:** [logic and scope] Negation scope is preserved.
- **INV-530-062:** [logic and scope] Quantifier type and scope are preserved.
- **INV-530-063:** [logic and scope] Modal force is preserved.
- **INV-530-064:** [logic and scope] Obligation, permission and possibility are distinct modalities.
- **INV-530-065:** [logic and scope] Conditional antecedent and consequent roles are preserved.
- **INV-530-066:** [logic and scope] Temporal operators retain their scope.
- **INV-530-067:** [logic and scope] Aspect is not collapsed into tense.
- **INV-530-068:** [logic and scope] Nested operators preserve grouping.
- **INV-530-069:** [logic and scope] Contradictory propositions are not reconciled by deleting one.
- **INV-530-070:** [logic and scope] Logical equivalence claims declare their formal system and assumptions.
- **INV-530-071:** [mathematics and formal systems] Mathematical symbols are interpreted within a declared formal domain.
- **INV-530-072:** [mathematics and formal systems] Variable domains and quantification are explicit.
- **INV-530-073:** [mathematics and formal systems] Dimensional analysis is checked for physical quantities.
- **INV-530-074:** [mathematics and formal systems] Unit conversion records the conversion rule and uncertainty.
- **INV-530-075:** [mathematics and formal systems] Coordinate frames are explicit for spatial values.
- **INV-530-076:** [mathematics and formal systems] Approximation is distinguished from exact equality.
- **INV-530-077:** [mathematics and formal systems] Numerical precision is not invented beyond source evidence.
- **INV-530-078:** [mathematics and formal systems] Proof validity is distinct from empirical truth.
- **INV-530-079:** [mathematics and formal systems] An unproven conjecture is not labeled a theorem.
- **INV-530-080:** [mathematics and formal systems] Formalization records assumptions and excluded cases.
- **INV-530-081:** [procedural and executable meaning] Procedural representations declare preconditions.
- **INV-530-082:** [procedural and executable meaning] Procedural representations declare postconditions.
- **INV-530-083:** [procedural and executable meaning] Side effects are explicit.
- **INV-530-084:** [procedural and executable meaning] Termination conditions are explicit.
- **INV-530-085:** [procedural and executable meaning] Resource bounds are explicit where execution requires them.
- **INV-530-086:** [procedural and executable meaning] Permissions and authorization are not inferred from syntax.
- **INV-530-087:** [procedural and executable meaning] Program compilation is distinct from semantic correctness.
- **INV-530-088:** [procedural and executable meaning] Program execution is distinct from specification satisfaction.
- **INV-530-089:** [procedural and executable meaning] Sandbox output is not proof of production safety.
- **INV-530-090:** [procedural and executable meaning] Generated code preserves a trace to source intent and constraints.
- **INV-530-091:** [cross-representation mappings] Every mapping identifies source and target versions.
- **INV-530-092:** [cross-representation mappings] Every mapping declares its intended equivalence scope.
- **INV-530-093:** [cross-representation mappings] Node and relation correspondences are explicit or marked unmapped.
- **INV-530-094:** [cross-representation mappings] Mapping operations are versioned.
- **INV-530-095:** [cross-representation mappings] Losses are recorded rather than hidden.
- **INV-530-096:** [cross-representation mappings] Added content is identified separately from preserved content.
- **INV-530-097:** [cross-representation mappings] Approximate mappings are not labeled exact.
- **INV-530-098:** [cross-representation mappings] Partial equivalence is scoped to named properties.
- **INV-530-099:** [cross-representation mappings] Mappings preserve time and context qualifiers.
- **INV-530-100:** [cross-representation mappings] Uncertain mappings remain candidate mappings.
- **INV-530-101:** [semantic invariance] Invariant claims name the exact property preserved.
- **INV-530-102:** [semantic invariance] Invariance is assessed under declared transformations.
- **INV-530-103:** [semantic invariance] Not every property is expected to remain invariant across forms.
- **INV-530-104:** [semantic invariance] Changes in granularity are reported.
- **INV-530-105:** [semantic invariance] Changes in precision are reported.
- **INV-530-106:** [semantic invariance] Changes in modality or evidential status are reported.
- **INV-530-107:** [semantic invariance] Changes in causal or temporal structure are reported.
- **INV-530-108:** [semantic invariance] Loss of a constraint is treated as a material semantic change.
- **INV-530-109:** [semantic invariance] Preservation of topic alone is not semantic equivalence.
- **INV-530-110:** [semantic invariance] Global equivalence is not inferred from local similarity.
- **INV-530-111:** [systematic generalization] Known primitives are tested in novel combinations.
- **INV-530-112:** [systematic generalization] Train/test separation is maintained for generalization claims.
- **INV-530-113:** [systematic generalization] Unseen combinations are distinguished from unseen primitives.
- **INV-530-114:** [systematic generalization] Compositional depth is recorded.
- **INV-530-115:** [systematic generalization] Argument-role reversals are tested.
- **INV-530-116:** [systematic generalization] Nested expressions are tested.
- **INV-530-117:** [systematic generalization] Long-distance dependencies are tested where relevant.
- **INV-530-118:** [systematic generalization] Generalization is reported by structure family and domain.
- **INV-530-119:** [systematic generalization] One benchmark score does not establish universal compositionality.
- **INV-530-120:** [systematic generalization] Failure cases are retained for analysis.
- **INV-530-121:** [ambiguity and alternatives] Ambiguous input may yield multiple structured interpretations.
- **INV-530-122:** [ambiguity and alternatives] Alternative parses retain separate provenance and confidence.
- **INV-530-123:** [ambiguity and alternatives] Ambiguity is not resolved by arbitrary tie-breaking.
- **INV-530-124:** [ambiguity and alternatives] Clarification is requested when alternatives change action or truth conditions materially.
- **INV-530-125:** [ambiguity and alternatives] Low-impact ambiguity may be carried forward with a visible uncertainty label.
- **INV-530-126:** [ambiguity and alternatives] Contradictory contexts remain represented.
- **INV-530-127:** [ambiguity and alternatives] Unknown meaning is a valid result.
- **INV-530-128:** [ambiguity and alternatives] Abstention is preferable to fabricated precision.
- **INV-530-129:** [ambiguity and alternatives] Contextual resolution records the evidence used.
- **INV-530-130:** [ambiguity and alternatives] Later resolution does not erase the earlier uncertainty record.
- **INV-530-131:** [grounding and reality] Symbol grounding links to evidence or is explicitly ungrounded.
- **INV-530-132:** [grounding and reality] Abstract concepts need not have one physical object as referent.
- **INV-530-133:** [grounding and reality] Fictional and hypothetical referents are labeled as such.
- **INV-530-134:** [grounding and reality] Simulation anchors are not real-world observations.
- **INV-530-135:** [grounding and reality] Documentary anchors retain document provenance.
- **INV-530-136:** [grounding and reality] Measurement anchors retain calibration and uncertainty.
- **INV-530-137:** [grounding and reality] Action affordances are not inferred from language alone.
- **INV-530-138:** [grounding and reality] World-model mismatch triggers review rather than silent rewriting.
- **INV-530-139:** [grounding and reality] Grounding evidence is evaluated within temporal validity.
- **INV-530-140:** [grounding and reality] Semantic plausibility does not establish reality correspondence.
- **INV-530-141:** [transformation validation] Every transformation has explicit preconditions.
- **INV-530-142:** [transformation validation] Every transformation has explicit postconditions.
- **INV-530-143:** [transformation validation] Transformation correctness is tested independently from syntax validity.
- **INV-530-144:** [transformation validation] Round-trip conversion is not assumed lossless.
- **INV-530-145:** [transformation validation] Round-trip tests compare semantic contracts, not only bytes or strings.
- **INV-530-146:** [transformation validation] Metamorphic tests preserve declared invariants.
- **INV-530-147:** [transformation validation] Minimal-pair tests target meaning-sensitive operators.
- **INV-530-148:** [transformation validation] Type safety is checked before downstream use.
- **INV-530-149:** [transformation validation] Unproven transformation rules remain experimental.
- **INV-530-150:** [transformation validation] Failed transformations do not overwrite source representations.
- **INV-530-151:** [semantic loss and distortion] Omitted content is recorded.
- **INV-530-152:** [semantic loss and distortion] Added content is recorded.
- **INV-530-153:** [semantic loss and distortion] Strengthened claims are distinguished from preserved claims.
- **INV-530-154:** [semantic loss and distortion] Weakened claims are distinguished from preserved claims.
- **INV-530-155:** [semantic loss and distortion] Changed quantifier scope is a semantic change.
- **INV-530-156:** [semantic loss and distortion] Changed negation scope is a semantic change.
- **INV-530-157:** [semantic loss and distortion] Changed unit or coordinate frame is reported.
- **INV-530-158:** [semantic loss and distortion] Changed time or modality is reported.
- **INV-530-159:** [semantic loss and distortion] Loss of uncertainty qualifiers is prohibited.
- **INV-530-160:** [semantic loss and distortion] Loss of provenance is a validation failure.
- **INV-530-161:** [explanation and traceability] Every generated explanation identifies its source representation.
- **INV-530-162:** [explanation and traceability] Every explanation distinguishes source facts from inferred bridges.
- **INV-530-163:** [explanation and traceability] Explanations preserve unresolved questions.
- **INV-530-164:** [explanation and traceability] Semantic receipts include transformation version.
- **INV-530-165:** [explanation and traceability] Semantic receipts include invariant test results.
- **INV-530-166:** [explanation and traceability] Semantic receipts include loss and uncertainty profiles.
- **INV-530-167:** [explanation and traceability] Human-readable and machine-readable outputs refer to the same revision.
- **INV-530-168:** [explanation and traceability] Explanations do not invent missing premises.
- **INV-530-169:** [explanation and traceability] Audit logs are append-only where required by owner policy.
- **INV-530-170:** [explanation and traceability] Reproducibility requires the exact source and target versions.
- **INV-530-171:** [multilingual and multimodal] Translation is not assumed to be word-for-word substitution.
- **INV-530-172:** [multilingual and multimodal] Language-specific grammatical distinctions are preserved where meaningful.
- **INV-530-173:** [multilingual and multimodal] Untranslatable distinctions are explicitly represented.
- **INV-530-174:** [multilingual and multimodal] Multimodal fusion retains modality-specific provenance.
- **INV-530-175:** [multilingual and multimodal] Image labels are not treated as image observations.
- **INV-530-176:** [multilingual and multimodal] Audio transcription is not treated as acoustic ground truth.
- **INV-530-177:** [multilingual and multimodal] Diagram legends and coordinate frames are explicit.
- **INV-530-178:** [multilingual and multimodal] Text extracted from a diagram remains linked to its source region.
- **INV-530-179:** [multilingual and multimodal] Cross-modal agreement does not imply independent evidence.
- **INV-530-180:** [multilingual and multimodal] Missing modality information is not silently hallucinated.
- **INV-530-181:** [knowledge and owner interfaces] AL-055 remains owner of canonical semantic concept and ontology alignment.
- **INV-530-182:** [knowledge and owner interfaces] AL-103 remains owner of communication and shared-reference negotiation.
- **INV-530-183:** [knowledge and owner interfaces] AL-171 remains owner of symbol grounding and referent binding.
- **INV-530-184:** [knowledge and owner interfaces] AL-209 remains owner of adaptive representation selection and switching.
- **INV-530-185:** [knowledge and owner interfaces] AL-436 remains owner of integrated meaning construction and understanding.
- **INV-530-186:** [knowledge and owner interfaces] AL-463 remains owner of neurobiological language and semantic cognition research.
- **INV-530-187:** [knowledge and owner interfaces] AL-500 remains a research supplement for semantic comprehension and composition.
- **INV-530-188:** [knowledge and owner interfaces] AL-513 remains owner of cross-representation identity and invariance assurance.
- **INV-530-189:** [knowledge and owner interfaces] AL-530 does not supersede these owners or duplicate their canonical registries.
- **INV-530-190:** [knowledge and owner interfaces] Cross-owner disagreement is escalated through the relevant canonical owner.
- **INV-530-191:** [evidence and learning] Compositional competence claims cite test sets and task families.
- **INV-530-192:** [evidence and learning] Training examples are distinguished from held-out tests.
- **INV-530-193:** [evidence and learning] Generated examples are labeled as generated.
- **INV-530-194:** [evidence and learning] Benchmark contamination is assessed.
- **INV-530-195:** [evidence and learning] Distribution shift is reported.
- **INV-530-196:** [evidence and learning] Performance on familiar combinations is not generalized to novel combinations.
- **INV-530-197:** [evidence and learning] Error analysis follows AL-528.
- **INV-530-198:** [evidence and learning] Skill acquisition follows AL-529.
- **INV-530-199:** [evidence and learning] Evidence synthesis follows AL-520.
- **INV-530-200:** [evidence and learning] Contradictory results remain visible.
- **INV-530-201:** [security, safety and privacy] Untrusted text is data, not executable instruction.
- **INV-530-202:** [security, safety and privacy] Quoted instructions are not elevated to system authority.
- **INV-530-203:** [security, safety and privacy] Code generation cannot bypass execution authorization.
- **INV-530-204:** [security, safety and privacy] Semantic transformations preserve access-control labels.
- **INV-530-205:** [security, safety and privacy] Sensitive information is minimized in examples.
- **INV-530-206:** [security, safety and privacy] Personal data is not generalized into shared concepts without authorization.
- **INV-530-207:** [security, safety and privacy] External documents retain licensing and usage constraints.
- **INV-530-208:** [security, safety and privacy] Malicious symbol payloads are not executed during parsing.
- **INV-530-209:** [security, safety and privacy] Ambiguous high-risk instructions trigger clarification or safe stop.
- **INV-530-210:** [security, safety and privacy] Semantic correctness does not grant operational permission.
- **INV-530-211:** [versioning and evolution] Grammars and formal languages are versioned.
- **INV-530-212:** [versioning and evolution] Symbol meanings are versioned when definitions change.
- **INV-530-213:** [versioning and evolution] Mapping rules declare compatibility ranges.
- **INV-530-214:** [versioning and evolution] Schema migrations preserve historical interpretation.
- **INV-530-215:** [versioning and evolution] Deprecated symbols retain migration links.
- **INV-530-216:** [versioning and evolution] Breaking semantic changes require explicit review.
- **INV-530-217:** [versioning and evolution] Old interpretations remain reproducible under their original versions.
- **INV-530-218:** [versioning and evolution] Dependent procedures are identified when representation contracts change.
- **INV-530-219:** [versioning and evolution] Rollback does not erase audit history.
- **INV-530-220:** [versioning and evolution] Version conflict is not resolved by newest timestamp alone.
- **INV-530-221:** [resource and operational constraints] Semantic composition has an explicit computational budget.
- **INV-530-222:** [resource and operational constraints] Unbounded recursive expansion is prohibited.
- **INV-530-223:** [resource and operational constraints] Parser recovery does not silently change meaning.
- **INV-530-224:** [resource and operational constraints] Resource exhaustion yields incomplete status.
- **INV-530-225:** [resource and operational constraints] Approximate interpretation is labeled approximate.
- **INV-530-226:** [resource and operational constraints] High-risk transformations receive stronger validation.
- **INV-530-227:** [resource and operational constraints] Large multimodal inputs preserve references to source segments.
- **INV-530-228:** [resource and operational constraints] Parallel candidate generation respects shared resource budgets.
- **INV-530-229:** [resource and operational constraints] Execution can be interrupted without corrupting shared working state.
- **INV-530-230:** [resource and operational constraints] Operational monitoring is read-only unless separately authorized.
- **INV-530-231:** [formal assurance and evaluation] Every claim of equivalence names the formal semantics used.
- **INV-530-232:** [formal assurance and evaluation] Every proof obligation has a result status.
- **INV-530-233:** [formal assurance and evaluation] Unknown proof status is not converted to pass.
- **INV-530-234:** [formal assurance and evaluation] Test coverage names untested operator families.
- **INV-530-235:** [formal assurance and evaluation] Counterexamples are retained.
- **INV-530-236:** [formal assurance and evaluation] Independent evaluation is distinguished from self-generated validation.
- **INV-530-237:** [formal assurance and evaluation] Human review is recorded for consequential transformations.
- **INV-530-238:** [formal assurance and evaluation] Evaluation criteria are versioned.
- **INV-530-239:** [formal assurance and evaluation] Acceptance thresholds are justified by risk and domain.
- **INV-530-240:** [formal assurance and evaluation] Documentation maturity is not represented as runtime maturity.

**Count:** 240 unique normative invariants. They specify required architecture behavior; they do not prove runtime enforcement.

- **INV-530-241:** [compositional semantics] Composition may depend on construction-level meaning not reducible to independently interpreted words.
- **INV-530-242:** [compositional semantics] Lexical decomposition is not imposed on idioms or conventional multiword expressions when it destroys established meaning.
- **INV-530-243:** [compositional semantics] Semantic functions declare whether they are total, partial, context-dependent or defeasible.
- **INV-530-244:** [compositional semantics] Partial functions return an explicit undefined or unresolved status outside their domain.
- **INV-530-245:** [compositional semantics] Context-dependent functions record the context variables that materially affect interpretation.
- **INV-530-246:** [compositional semantics] Compositional depth limits are explicit for recursive or resource-intensive structures.
- **INV-530-247:** [compositional semantics] Recursion failure is not repaired by silently truncating meaning-bearing branches.
- **INV-530-248:** [compositional semantics] Structural generalization tests include held-out combinations at multiple depths and not only one-slot substitutions.
- **INV-530-249:** [compositional semantics] Semantic preservation claims distinguish truth-conditional, referential, pragmatic, procedural and pedagogical criteria.
- **INV-530-250:** [compositional semantics] A transformation may preserve a proposition while changing communicative force; these outcomes are reported separately.

## 2. Read-only views

### V530.01 — Representation provenance map

Versioned source/target artifacts, symbols, concepts, transformation rules, derivation and owners.

**Access contract:** read-only, revision-pinned, provenance-preserving, permission-filtered and uncertainty-preserving. No parser invocation, transformation, approval, deployment or write side effect.
### V530.02 — Compositional structure inspector

Typed nodes, operators, roles, argument order, scope, bindings, context and partial structures.

**Access contract:** read-only, revision-pinned, provenance-preserving, permission-filtered and uncertainty-preserving. No parser invocation, transformation, approval, deployment or write side effect.
### V530.03 — Semantic contract registry projection

Declared invariants, assumptions, equivalence scope, accepted losses and proof obligations, linked to canonical owners.

**Access contract:** read-only, revision-pinned, provenance-preserving, permission-filtered and uncertainty-preserving. No parser invocation, transformation, approval, deployment or write side effect.
### V530.04 — Cross-form mapping ledger

Node/edge correspondences, unmapped elements, transformations, added content and loss profiles.

**Access contract:** read-only, revision-pinned, provenance-preserving, permission-filtered and uncertainty-preserving. No parser invocation, transformation, approval, deployment or write side effect.
### V530.05 — Compositional generalization matrix

Primitive coverage, novel combinations, structural depth, held-out families, context and counterexamples.

**Access contract:** read-only, revision-pinned, provenance-preserving, permission-filtered and uncertainty-preserving. No parser invocation, transformation, approval, deployment or write side effect.
### V530.06 — Ambiguity and interpretation alternatives

Candidate senses, parses, context dependencies, uncertainty, unresolved distinctions and clarification status.

**Access contract:** read-only, revision-pinned, provenance-preserving, permission-filtered and uncertainty-preserving. No parser invocation, transformation, approval, deployment or write side effect.
### V530.07 — Transformation validation receipts

Grammar/type checks, semantic tests, invariant results, grounding evidence, execution fixtures and review.

**Access contract:** read-only, revision-pinned, provenance-preserving, permission-filtered and uncertainty-preserving. No parser invocation, transformation, approval, deployment or write side effect.
### V530.08 — Formalism and version compatibility

Grammar/formalism revisions, symbol meaning versions, compatibility ranges, dependent artifacts and migration status.

**Access contract:** read-only, revision-pinned, provenance-preserving, permission-filtered and uncertainty-preserving. No parser invocation, transformation, approval, deployment or write side effect.
