# Research 46 — Evidence Traceability, Assurance Arguments & Operational Skill Contracts

**Research ID:** 46  
**Target:** AL-AR04-347 — Evidence-to-Skill Contract Traceability & Assurance Argument Completeness Audit  
**Status:** RESEARCH_GROUNDED / ARCHITECTURE_MAPPING_REQUIRED

## 1. Research question

When a scientific or engineering claim admitted to the knowledge system is reused as an assumption, precondition, guarantee, postcondition, operating limit or verification criterion of a functional skill, how can IThink preserve the evidence chain and prevent the operational contract from claiming more than the underlying evidence supports?

## 2. Research sources

### 2.1. Pre-requirements traceability

Mucha, J., Kaufmann, A. & Riehle, D. (2024). *A systematic literature review of pre-requirements specification traceability*. Requirements Engineering, 29, 119–141.  
https://doi.org/10.1007/s00766-023-00412-z  
https://link.springer.com/article/10.1007/s00766-023-00412-z

The review covers 77 articles and examines traceability from requirements back to their origins, including stakeholder and legacy sources. It documents benefits, use cases, problems and proposed solutions.

**Architecture transfer:** a skill-contract clause must be traceable not only to a higher-level requirement, but also to its origin: claim revision, evidence, assumptions, context and approval. A chain beginning only at a rewritten requirement loses why that requirement exists.

**Limit:** the review concerns requirements engineering; it does not prescribe a scientific knowledge ontology or prove that a particular trace graph is complete.

### 2.2. Dependable systems and chain of evidence

National Research Council (2007). *Software for Dependable Systems: Sufficient Evidence?* Chapter 2, “The Challenge of Dependable Systems”.  
https://doi.org/10.17226/11923  
https://www.nationalacademies.org/read/11923/chapter/2

The report emphasizes making domain/environment assumptions and required properties explicit, and preserving an auditable evidence chain through successive representations of requirements, design and implementation. Testing, analysis and formal methods contribute different kinds of evidence; testing alone is rarely sufficient for high dependability claims.

**Architecture transfer:** claim → requirement → skill contract → composition → implementation → test/verification artifact must be represented as linked, versioned artifacts. Each transformation needs a recorded rationale and check; a passing test does not automatically validate every upstream scientific assumption.

**Limit:** the report addresses dependable software systems and does not provide a universal proof method for all cognitive skills.

### 2.3. Assurance arguments under uncertainty

* A system-theoretic assurance framework for safety-driven systems engineering* (2024), Software and Systems Modeling.  
https://doi.org/10.1007/s10270-024-01209-6  
https://link.springer.com/article/10.1007/s10270-024-01209-6

The paper describes structured assurance arguments with goals/claims, strategies, contexts, assumptions and justifications, and notes that an assurance case is a framework for reasoning rather than a guarantee of safety.

**Architecture transfer:** an operational skill claim should expose the argument structure connecting evidence to the claimed property, including assumptions and context. Missing evidence or unsupported inference must remain visible as an unresolved obligation, not be hidden by a single status label.

**Limit:** safety-case argumentation does not establish that all domain claims can be formalized or that an assurance graph itself guarantees safety.

### 2.4. Evidence management and traceability in critical systems

*Evidence management for compliance of critical systems with safety standards: A survey on the state of practice* (2015), Information and Software Technology.  
https://doi.org/10.1016/j.infsof.2014.11.004  
https://www.sciencedirect.com/science/article/pii/S0950584914002560

The survey discusses the volume and lifecycle of evidence in critical systems, the need to structure evidence against claims and requirements, and the risk that changes to one artifact can make linked evidence inadequate.

**Architecture transfer:** traceability must be bidirectional and impact-aware. When an evidence item, assumption or claim is superseded, affected skill clauses, verification artifacts and composed skills need re-evaluation by their owners.

**Limit:** this is a survey of critical-system compliance practices, not a ready-made automated impact engine.

### 2.5. Verification and validation assurance cases for research software

Smith, W. S. & Lin, J. (2024). *Using Assurance Cases to Guide Verification and Validation of Research Software*.  
https://arxiv.org/abs/2411.03291

The paper illustrates assurance cases for research software V&V, including traceability among requirements, design, code and tests, input assumptions, expert review and user qualification.

**Architecture transfer:** a functional skill needs distinct evidence for specification, design, implementation, tests, domain assumptions and user/authority boundaries. A unit-test pass cannot substitute for domain-expert review where domain validity is required.

**Limit:** the paper provides a case study and method illustration; it does not validate all assurance-case patterns or guarantee completeness for IThink.

### 2.6. FDA software validation guidance

U.S. Food and Drug Administration. *General Principles of Software Validation; Final Guidance for Industry and FDA Staff* (2002).  
https://www.fda.gov/regulatory-information/search-fda-guidance-documents/general-principles-software-validation

The guidance discusses traceability between design specifications, implemented modules, risk analysis and tests.

**Architecture transfer:** every operational contract clause and risk control should have a trace to implementation and verification evidence; every relevant implementation/test artifact should trace back to an authorized requirement or risk control.

**Limit:** regulatory guidance is context-specific; it is not automatically applicable as a legal requirement to every IThink skill or deployment.

### 2.7. Assurance evidence content and scope

ISO/IEC/IEEE 15026-2:2022, *Systems and software engineering — Systems and software assurance — Part 2: Assurance case*.  
https://www.iso.org/standard/80624.html

The standard defines a structured assurance-case approach. Evidence must be associated with the claims it supports and its applicability, uncertainty and assumptions must be explicit.

**Architecture transfer:** evidence cannot be treated as an unqualified attachment. It must state what claim it supports, under which scope, with what uncertainty and assumptions.

**Limit:** the standard is a normative assurance framework; this specification does not claim certification or conformance merely by using similar structures.

## 3. Synthesis into engineering constraints

1. Preserve bidirectional traceability: evidence/claim → requirement → skill contract clause → implementation → verification.
2. Keep canonical claim/evidence identities and exact revisions; do not copy claims as free text.
3. Every contract clause declares whether it is an assumption, precondition, invariant, guarantee, postcondition, limitation, prohibition or verification obligation.
4. Every inference from evidence to a contract clause has an explicit rationale and scope.
5. Distinguish evidence supporting scientific truth from evidence that an implementation satisfies a specification.
6. Distinguish verification of implementation from validation of intended use.
7. Preserve environment, context, applicability domain, uncertainty, source competence and measurement limitations.
8. Keep assumptions explicit and monitorable where runtime monitoring is appropriate.
9. An unsupported guarantee is a blocking obligation, not a documentation warning.
10. A successful test does not prove upstream domain assumptions or out-of-scope behavior.
11. Composition does not strengthen component evidence status automatically.
12. Changes to claims, evidence, assumptions, contract clauses or implementation trigger owner-routed impact review.
13. Retraction or expiry must propagate to affected skill-use eligibility through canonical owners.
14. Human/domain review requirements remain explicit; automated audit cannot manufacture expertise or approval.
15. Assurance-case structure organizes reasoning but does not itself guarantee safety, correctness or certification.

## 4. Architecture mapping

| Finding | AL-347 audit family | Validation |
|---|---|---|
| Claim/evidence origin and identity | AL347.01–.06 | T259-001–012 |
| Claim-to-requirement transformation | AL347.07–.12 | T259-013–024 |
| Skill contract clause semantics | AL347.13–.18 | T259-025–036 |
| Scope, assumptions and uncertainty | AL347.19–.24 | T259-037–048 |
| Implementation/verification traceability | AL347.25–.30 | T259-049–060 |
| Composition, change impact and owner routing | AL347.31–.36 | T259-061–084 |

## 5. Existing-owner boundaries

- AL-042 owns scientific claim identity, evidence admission, claim lifecycle and governed promotion.
- AL-050 owns evidence provenance and knowledge governance.
- AL-071 owns knowledge applicability contracts, runtime guardrails, monitoring and safe revocation.
- AL-073 owns the unified cognitive runtime, skill registry/invocation and shared state.
- AL-121 owns compositional skill contracts, composition verification and governance.
- AL-330 owns governed knowledge/model revision and change-impact lifecycle.
- AL-334 owns generic cross-owner state-transition contract completeness.
- AL-335 owns cross-domain version/context compatibility and consumer eligibility.
- AL-347 is a read-only audit of **evidence-to-operational-skill-contract traceability and assurance argument completeness**. It does not own claims, provenance, skill registry, contract authoring, runtime admission, composition verification, implementation, test execution or change approval.

## 6. Open questions

- How should a scientific claim map to several skill clauses without silently changing its quantifiers or scope?
- How can implementation tests distinguish contract conformance from domain validity?
- What minimum evidence is required for a guarantee versus a monitored assumption?
- How should probabilistic claims map to deterministic skill preconditions and postconditions?
- Which contract clauses require independent domain review?
- How should downstream skill eligibility respond to claim expiry, retraction or scope restriction?
- How can traceability remain complete across composed skills without duplicating AL-121's proof obligations?
- How should the system represent claims that are useful as heuristics but not strong enough to support guarantees?

## 7. References

1. Mucha, Kaufmann & Riehle (2024): https://doi.org/10.1007/s00766-023-00412-z
2. National Research Council (2007): https://doi.org/10.17226/11923
3. System-theoretic assurance framework (2024): https://doi.org/10.1007/s10270-024-01209-6
4. Evidence management survey (2015): https://doi.org/10.1016/j.infsof.2014.11.004
5. Smith & Lin (2024): https://arxiv.org/abs/2411.03291
6. FDA software validation guidance: https://www.fda.gov/regulatory-information/search-fda-guidance-documents/general-principles-software-validation
7. ISO/IEC/IEEE 15026-2:2022: https://www.iso.org/standard/80624.html
