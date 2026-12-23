# Research 112 — Evidence-Grounded Knowledge Evolution, Provenance, Hypothesis Testing and Transfer

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-413.  
**Status:** official public records reviewed; licensed editions and domain applicability must be verified before adoption.

## 1. W3C PROV-O — The PROV Ontology
- Official Recommendation: https://www.w3.org/TR/prov-o/
- W3C Recommendation, 30 April 2013.
- PROV-O provides an OWL2 ontology for expressing provenance, including entities, activities, agents and relations between them.
- Useful concepts include generation, usage, derivation, responsibility, attribution, bundles and collections.
- **AL-413 implication:** preserve provenance as a graph of source entities, extraction activities, transformations, agents and derived knowledge. PROV-O is a conceptual/interoperability reference; IThink is not required to adopt RDF/OWL as its internal implementation.

## 2. W3C PROV Primer
- Official Recommendation Note: https://www.w3.org/TR/prov-primer/
- Explains provenance concepts through examples including entity/activity/agent, usage/generation, derivation, revision, plans, time and alternate entities.
- A revision is represented as a new entity linked to the prior entity, rather than silently replacing the old entity.
- **AL-413 implication:** a knowledge revision must create a new version and preserve the prior version, its source, its derivation and historical use.

## 3. NIST AI Risk Management Framework 1.0 (NIST AI 100-1)
- Official NIST record: https://www.nist.gov/publications/artificial-intelligence-risk-management-framework-ai-rmf-10
- Official publication, 26 January 2023; voluntary, rights-preserving, non-sector-specific and use-case agnostic.
- Discusses validity, reliability, accuracy, robustness/generalizability, ongoing monitoring, documentation and continual improvement across AI system lifecycle.
- It notes that validity and reliability of deployed systems are often assessed through ongoing testing or monitoring and that generalizability beyond training conditions matters.
- **AL-413 implication:** knowledge candidates need context-specific validation, monitoring for shifts and evidence-backed revision. AI RMF is not a theory of human cognition or a ready-made knowledge-learning algorithm.

## 4. ISO 30401 — Knowledge management systems
- Published edition: ISO 30401:2018. Official record: https://www.iso.org/standard/68683.html
- The 2018 standard sets requirements and guidance for establishing, implementing, maintaining, reviewing and improving a knowledge-management system.
- As of this research date, ISO/FDIS 30401:2026 (Edition 2) is in the approval phase and is intended to replace ISO 30401:2018; it must not be described as already published final.
- FDIS record: https://www.iso.org/standard/89436.html
- **AL-413 implication:** treat knowledge evolution as a governed, reviewed and continually improved process. Verify the final edition/status before any formal conformity claim.

## 5. Research conclusions and boundaries

1. Provenance must connect source, activity, agent, derivation and time.
2. Revision should create a new identifiable entity/version and preserve prior history.
3. Validity, reliability and generalization are context-dependent and require evidence.
4. Knowledge management includes establishing, maintaining, reviewing and improving knowledge processes, not merely storing documents.
5. A repeated or copied source is not independent corroboration.
6. A hypothesis requires explicit conditions and a way to be challenged; test design should discriminate alternatives.
7. Transfer between domains requires explicit correspondences, non-correspondences and target-specific validation.
8. A knowledge process must preserve uncertainty, limitations, review authority and permitted-use restrictions.

## 6. Explicit non-claims

- No claim that PROV-O, NIST AI RMF or ISO 30401 prescribes AL-413's exact 36 algorithms or 47 invariants.
- No claim that these references define a complete theory of cognition, understanding or intelligence.
- No universal numerical evidence score or confidence threshold.
- No automatic causal discovery or universal generalization.
- No automatic update to production code, model weights, controllers or external systems.
- No implementation or independent validation of AL-413 has been performed.
