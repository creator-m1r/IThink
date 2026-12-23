# Research 123 — Concept Formation, Abstraction, Generalization and Hierarchical Knowledge

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-424.  
**Status:** research survey and W3C reference reviewed; specification remains a proposed architecture, not an empirically validated cognitive model.

## 1. Truman & Kutas (2024), Flexible Conceptual Representations
- *Cognitive Science*, 48(6), e13475.
- DOI: https://doi.org/10.1111/cogs.13475
- Open access: https://pubmed.ncbi.nlm.nih.gov/38923016/
- Reviews flexible, context- and task-dependent conceptual representations and the challenge of reconciling flexibility with stable shared meanings.
- **AL-424 implication:** keep stable concept identity and semantic lineage while allowing context-specific activation and task views; feature salience can be graded rather than binary.
- **Limit:** theoretical/review account; does not establish one computational implementation.

## 2. The Information-Processing Perspective on Categorization
- *Cognitive Science*, 2024.
- https://onlinelibrary.wiley.com/doi/full/10.1111/cogs.13411
- Discusses exemplar and prototype approaches and the relation between similarity spaces and categorization.
- **AL-424 implication:** preserve actual exemplars and prototype summaries as distinct evidence-bearing representations; compare them in context rather than treating one as universally correct.
- **Limit:** cognitive theory does not directly prescribe engineering data structures or a universal category algorithm.

## 3. W3C SKOS Simple Knowledge Organization System Reference
- W3C Recommendation: https://www.w3.org/TR/skos-reference/
- Defines concepts, concept schemes, labels, semantic relations and mapping properties. It distinguishes direct broader/narrower links from transitive reachability and distinguishes hierarchical from associative relations.
- **AL-424 implication:** direct hierarchy edges must have explicit semantics; associative relations cannot be forced into taxonomy; concept schemes should retain identifiers and mappings.
- **Limit:** SKOS is a knowledge-organization vocabulary, not a complete theory of human concept formation or causal abstraction.

## 4. W3C SKOS Primer
- https://www.w3.org/TR/skos-primer/
- Explains concept schemes and links between heterogeneous knowledge organization systems.
- **AL-424 implication:** cross-domain concept alignment should preserve source identifiers and typed mappings instead of destructively replacing one vocabulary with another.
- **Limit:** mapping declarations do not prove that two concepts are cognitively or scientifically identical.

## 5. Aligning generalization between humans and machines (2025)
- *Nature Machine Intelligence*.
- https://www.nature.com/articles/s42256-025-01109-4
- Compares human and machine generalization, abstraction and concept learning, emphasizing that the term “generalization” covers different notions and evaluation regimes.
- **AL-424 implication:** distinguish in-domain generalization, out-of-domain transfer, symbolic rule transfer and abstraction; report what kind of generalization has actually been tested.
- **Limit:** conceptual alignment and taxonomy do not provide a complete operational metric for every domain.

## 6. Research synthesis and design decisions

1. Preserve multiple concept representation families: exemplars, prototypes, definitions, theories/mechanisms, functional and structural representations.
2. Treat concept activation as potentially graded and context-sensitive, while preserving stable identifiers and versioned definitions.
3. Distinguish direct hierarchy assertions from transitive hierarchy closure.
4. Distinguish broader/narrower taxonomy from associative and partitive relations.
5. Support polyhierarchy and overlapping categories.
6. Record abstraction purpose and information loss.
7. Test generalization separately across in-domain, extrapolative and cross-domain settings.
8. Treat analogy as a source of candidate hypotheses, not proof of identity.
9. Search for counterexamples and boundary cases before promotion.
10. Preserve competing definitions and mappings across disciplinary contexts.

## 7. Non-claims

- No claim that all concepts have crisp necessary-and-sufficient definitions.
- No claim that a prototype is the concept itself or a real instance.
- No claim that feature frequency establishes essence.
- No claim that a hierarchy must be a single tree.
- No claim that analogy establishes mechanism identity.
- No claim that in-domain performance establishes out-of-domain transfer.
- No claim that the proposed AL-424 engine is implemented or empirically validated.
