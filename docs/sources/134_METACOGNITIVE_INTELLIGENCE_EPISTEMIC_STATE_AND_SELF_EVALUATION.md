# Research 134 — Metacognitive Intelligence, Epistemic State and Self-Evaluation

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-435.  
**Status:** curated public references. These sources inform the architecture; they do not prove implementation, performance or consciousness.

## 1. Fleming (2024) — Metacognition and Confidence: A Review and Synthesis
- https://doi.org/10.1146/annurev-psych-022423-032425
- Annual Review of Psychology 75, 241–268.
- Reviews computational, psychological and neural accounts of confidence and metacognition. It distinguishes uncertainty representations from higher-level evaluations of one's own performance and emphasizes that confidence judgments are inferential and can diverge from actual performance.
- **AL-435 implication:** confidence is a fallible, task-specific estimate that requires outcome-based calibration and cannot serve as direct proof of correctness.
- **Limit:** human metacognition findings are not evidence that a software system has subjective experience.

## 2. Fleming (2026) — Towards an integrative neuroscience of metacognition
- https://doi.org/10.1038/s41583-026-01081-x
- Nature Reviews Neuroscience 27, 789–806. Published 16 September 2026.
- Reviews convergent behavioural, computational and neural evidence on self-evaluation, confidence and uncertainty transformations.
- **AL-435 implication:** distinguish local uncertainty signals from more abstract self-evaluations; preserve the provenance and task scope of each judgment.
- **Limit:** neuroscience synthesis is an inspiration for functional decomposition, not a literal software blueprint or consciousness test.

## 3. W3C PROV-DM — The PROV Data Model
- https://www.w3.org/TR/prov-dm/
- Provides a domain-agnostic model for entities, activities, agents, derivations, bundles, specialization and collections. Provenance can support quality/reliability assessment and reasoning about how information was produced.
- **AL-435 implication:** claims, evidence, source artifacts, methods, derivations and review activities should be linked in a traceable graph.
- **Limit:** PROV records lineage; it does not itself establish truth, source quality or evidential relevance.

## 4. W3C PROV-O — The PROV Ontology
- https://www.w3.org/TR/prov-o/
- OWL2 ontology for representing and exchanging provenance using classes and properties that can be extended for domain-specific applications.
- **AL-435 implication:** align provenance exchange with a standard vocabulary while preserving IThink-specific epistemic status and evidence semantics.
- **Limit:** ontology conformance is not empirical validation of a claim.

## 5. W3C PROV Constraints
- https://www.w3.org/TR/prov-constraints/
- Defines validity constraints for PROV instances, including consistency of represented histories and relations.
- **AL-435 implication:** provenance graphs should be checked for temporal and derivational consistency before being used in epistemic analysis.
- **Limit:** a structurally valid provenance graph may still describe false or misleading information.

## 6. W3C PROV Primer
- https://www.w3.org/TR/prov-primer/
- Introduces provenance entities, agents, activities, derivations, versioning, reproducibility and multiple perspectives on the same resource.
- **AL-435 implication:** source identity, generation activity, responsible agent, time and version should be captured at claim/evidence granularity.
- **Limit:** the primer is an explanatory guide, not a confidence-calibration standard.

## 7. Design consequences

1. Separate first-order evidence assessment from second-order evaluation of the system's own performance.
2. Confidence must be scoped to a claim, task, domain, horizon and explicit scale.
3. Calibration requires verified outcomes and representative cohorts; a verbal confidence label is not calibration.
4. Evidence provenance is necessary for inspection but insufficient for truth.
5. Evidence dependence and circular support must be represented explicitly.
6. Knowledge gaps and competence limits should be mapped without claiming exhaustive knowledge of unknown-unknowns.
7. Self-evaluation must remain fallible, versioned and open to external review.

## 8. Non-claims

- No claim that a metacognitive software architecture reproduces human consciousness.
- No claim that confidence scores guarantee correctness.
- No claim that W3C PROV validates factual truth.
- No claim that an explanation generated after an answer proves the causal reasoning process.
- No claim that calibration in one domain transfers to all domains.
- No claim that the proposed evaluators or evidence graph have been implemented.
