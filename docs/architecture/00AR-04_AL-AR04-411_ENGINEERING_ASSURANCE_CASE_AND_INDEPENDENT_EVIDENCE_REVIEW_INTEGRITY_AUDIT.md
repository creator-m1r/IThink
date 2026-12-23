# AL-AR04-411 — Engineering Assurance Case & Independent Evidence Review Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-410 · **Research dossier:** 110 · **Validation plan:** EXP-324 (84 scenarios)  
**Maturity:** L1 specification only. No safety-case authoring engine, theorem prover, regulatory-compliance certifier, risk calculator, reviewer appointment system or operational disposition is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-411 is a read-only integrity audit of an **engineering assurance case**: a structured, auditable argument that connects claims to supporting claims, assumptions, context, inference rules and tangible evidence for a specific system and decision context.

Central question:

> Does this exact engineering claim follow from the stated premises under the declared context, with evidence that is authentic, relevant, applicable, sufficiently justified and temporally valid, while counterevidence, uncertainty, defeaters, dependencies, dissent and decision authority remain visible?

AL-411 evaluates the integrity of the assurance argument. It does not decide the physical truth of a claim, certify regulatory compliance, accept risk or authorize operation.

## 2. Why AL-411 is distinct

- **AL-407** owns material state and property evidence.
- **AL-408** owns NDT capability, POD, coverage, indications and progression evidence.
- **AL-409** owns structural configuration, load paths, stability, model/test credibility.
- **AL-410** owns declared failure modes, damage tolerance and limit-state evidence.
- **AL-411** owns the cross-domain assurance-case structure: claims, arguments, context, assumptions, warrants, evidence links, rebuttals, defeaters, independent review, requirement coverage, findings and decision provenance.

AL-411 does not duplicate:
- AL-386: risk acceptance, safety authority and operational disposition.
- AL-200/272: simulation, numerical methods, V&V and model lifecycle.
- AL-145/327/345/380: causal diagnosis and mechanism reasoning.
- AL-114/186/400: metrology and uncertainty source systems.
- PLM/QMS/requirements/test systems: original records remain authoritative there.

### 2.1 Explicit scope boundaries

AL-411 does **not**:
- authoritatively determine whether an engineering claim is physically true;
- discover every possible hazard, failure mode or requirement;
- prove formal mathematical validity unless an external proof artifact and checker are supplied;
- replace domain expert review or regulatory assessment;
- appoint reviewers or declare organizational independence by itself;
- compute probability of failure, risk acceptance or confidence scores;
- approve design, accept deviations, close findings on behalf of an authority, certify compliance or authorize operation.

It checks whether the submitted assurance case is structurally coherent, traceable, bounded, reviewable and honest about uncertainty and unresolved issues.

## 3. Core ontology — never collapse these concepts

1. **Claim:** proposition whose truth or achievement is being argued.
2. **Subclaim:** subordinate proposition contributing to a parent claim.
3. **Argument:** structured reasoning that connects premises to a conclusion.
4. **Premise:** claim/evidence statement used by an inference.
5. **Evidence:** tangible record supporting or challenging a premise.
6. **Context:** conditions, definitions, scope, system boundary, intended use and environment in which the argument is interpreted.
7. **Assumption:** proposition temporarily accepted for reasoning, with owner, rationale and validity conditions.
8. **Warrant / inference rule:** reasoning bridge explaining why premises support a conclusion.
9. **Defeater:** condition or evidence that can invalidate a premise, warrant or inference.
10. **Rebuttal:** reasoned response to an objection or counterevidence; rebuttal itself requires evidence and reasoning.
11. **Counterevidence:** evidence that challenges, qualifies or contradicts a claim or premise.
12. **Review finding:** recorded issue requiring response, verification or authorized disposition.
13. **Decision:** action by an authorized role under a defined mandate.
14. **Assurance verdict:** bounded AL-411 judgment about integrity of the case, not the underlying physical truth.

The same object may be referenced in multiple roles only through explicit typed relations. An evidence record does not become an argument because it is linked to a claim. An assumption does not become a fact because it appears in a signed report.

## 4. Assurance-case graph model

### 4.1 Node types
`Claim`, `Argument`, `Evidence`, `Context`, `Assumption`, `Warrant`, `Defeater`, `Rebuttal`, `Requirement`, `ReviewFinding`, `Decision`, `Authority`, `CaseRevision`.

### 4.2 Typed edges
`decomposes_to`, `supports`, `challenges`, `assumes`, `contextualizes`, `inferred_by`, `warranted_by`, `defeated_by`, `rebuts`, `satisfies_requirement`, `reviewed_by`, `dispositioned_by`, `supersedes`, `derived_from`, `valid_during`.

No untyped generic edge may carry a hidden semantic meaning. Edge direction, source, target, creation event and provenance are explicit.

### 4.3 Claim identity contract
`Claim = (claim_id, exact_subject, configuration_epoch, property_or_obligation, proposition_text, modality, quantifiers, conditions, scope, context_refs, requirement_refs, owner, validity_interval, provenance)`

### 4.4 Argument and inference contract
`Argument = (argument_id, conclusion_claim, premise_refs, warrant_ref, inference_type, context_refs, assumptions, defeaters, limitations, author, review_state, provenance)`

A valid-looking graph shape does not establish a valid inference. The warrant and its applicability conditions must be inspectable by a competent reviewer.

### 4.5 Evidence contract
`Evidence = (evidence_id, source_id, issuer, acquisition_method, raw_artifact_ref, integrity_receipt, version, timestamp, validity_interval, subject, configuration_epoch, environment, method, uncertainty, transformations, derivative_sources, provenance)`

### 4.6 Review and decision contract
`Review = (review_id, reviewer_identity, competence_scope, organizational_relation, conflict_declaration, independence_basis, reviewed_scope, findings, dissent, date, evidence_snapshot, provenance)`

`Decision = (decision_id, action, authorized_role, mandate_ref, scope, conditions, evidence_snapshot, case_revision, date, supersedes, provenance)`

These are audit projections, not replacements for the source systems or official approval records.

## 5. Evidence quality dimensions

The audit must keep the following dimensions separate:

- **Authenticity:** who created or issued the record and whether its identity/integrity can be checked.
- **Integrity:** whether the record changed, was corrupted or was transformed.
- **Provenance:** how the evidence came into existence and through which custody/processing steps.
- **Relevance:** whether it bears on the claim.
- **Applicability:** whether subject, configuration, environment, method and validity domain match.
- **Adequacy / sufficiency:** whether the case owner has justified why the evidence set is enough for the stated claim.
- **Independence:** whether sources, people, instruments, datasets, models and assumptions have meaningful dependencies.
- **Currency:** whether evidence remains valid for the present case epoch and decision.
- **Uncertainty:** what is unknown about evidence, inference, context and transfer.

No single aggregate score may conceal a failure in one dimension. The audit must not invent a universal minimum number of evidence items or independent reviewers.

## 6. Independence is multidimensional

The following are distinct:
- independent reviewer;
- independent organization;
- independent acquisition;
- independent test execution;
- independent dataset;
- independent instrument/calibration chain;
- independent model/assumption set;
- independent replication;
- reproducibility from the same raw data;
- repeatability under the same conditions.

Two reports may be independently authored but depend on the same measurement, calibration, model, assumptions or supplier data. AL-411 must preserve that shared provenance and must not count repeated publication as independent corroboration.

Reviewer independence is a governance fact requiring evidence and authority; it is not inferred solely from different names or departments.

## 7. Relationship with upstream engineering knowledge

AL-411 consumes, but does not re-own, upstream evidence:

- AL-407: material identity, condition, properties, genealogy and property-test validity.
- AL-408: NDT method capability, POD, coverage, indication identity, sizing uncertainty and progression.
- AL-409: configuration, boundary, load paths, joints, stability, model credibility and experimental correlation.
- AL-410: declared failure modes, limit states, damage-tolerance strategy, assumed flaw basis, residual-resistance claims and repair/proof-test history.

Every consumed record must match the target subject, configuration epoch, environment and claim scope. A PASS from an upstream audit is not a blanket proof of another claim. AL-411 checks the actual evidence links and their applicability.

## 8. Algorithms AL411.01–AL411.36

### AL411.01 — Pin assurance-case subject and decision boundary
Bind the case to exact system, asset/configuration epoch, lifecycle phase, operating context, property and intended decision; reject generic subject substitution.

### AL411.02 — Resolve governing requirements baseline
Trace each obligation to approved requirement, jurisdiction, contract, standard edition, clause, applicability and waiver authority.

### AL411.03 — Normalize claim identity without semantic collapse
Assign stable claim IDs while preserving source wording, modality, quantifiers, conditions, scope and native language.

### AL411.04 — Separate claim, argument, evidence and context
Represent each as distinct typed objects; prohibit evidence nodes from masquerading as conclusions or arguments.

### AL411.05 — Resolve context and assumptions
Bind operational environment, boundary conditions, definitions, exclusions, assumptions, rationale, owner, validity and review trigger.

### AL411.06 — Audit top-level claim decomposition
Check that child claims logically cover the parent claim's stated scope and that conjunctions/disjunctions are explicit.

### AL411.07 — Audit inference and warrant structure
Require an explicit reasoning rule/warrant connecting premises to conclusion; assess validity conditions without inventing domain facts.

### AL411.08 — Audit evidence-to-claim traceability
Bind every factual premise to identifiable source evidence, immutable receipt, provenance, scope and temporal validity.

### AL411.09 — Audit evidence authenticity and integrity
Check issuer, acquisition method, signature/hash where available, custody, transformations, version, timestamps and tamper-evidence limitations.

### AL411.10 — Audit evidence relevance and applicability
Compare evidence subject, configuration, environment, load, material, method, population and validity domain with the claim.

### AL411.11 — Audit evidence sufficiency declaration
Check that the case owner explains why the evidence set is sufficient for the claim; do not manufacture a universal evidence count.

### AL411.12 — Audit evidence independence and common provenance
Detect shared authors, instruments, datasets, models, assumptions, suppliers, calibration chains and common-cause dependencies.

### AL411.13 — Audit reviewer competence and independence
Check declared competence, scope, conflicts of interest, organizational/technical independence and authorization; do not appoint reviewers.

### AL411.14 — Audit independent replication and reproduction
Distinguish independent replication, reproducibility from same data, repeatability, review and mere duplicate reporting.

### AL411.15 — Audit counterevidence and rebuttal completeness
Require contrary observations, failed tests, dissent, anomalies and rebuttals to remain visible with resolution authority and rationale.

### AL411.16 — Audit defeaters and argument vulnerabilities
Represent conditions that invalidate a warrant or undermine a premise; check owner disposition and monitoring triggers.

### AL411.17 — Audit uncertainty propagation through argument
Track uncertainty in evidence, context, inference, model and scope; do not collapse distinct uncertainties into a single score.

### AL411.18 — Audit confidence language and calibration
Check qualitative/quantitative confidence wording, basis, audience and calibration evidence; prohibit unsupported numeric confidence.

### AL411.19 — Audit argument coverage and omissions
Compare claim decomposition with approved requirements and hazard/property coverage declarations; report bounded gaps, not universal completeness.

### AL411.20 — Audit cross-case consistency
Compare shared claims, assumptions, evidence and decisions across related cases while preserving differing subjects and epochs.

### AL411.21 — Audit requirement-to-claim coverage
Trace every applicable requirement to one or more claims, arguments and evidence, and every claim back to a requirement or declared rationale.

### AL411.22 — Audit change impact and stale claims
Detect changes to configuration, requirements, evidence, assumptions, methods, environment, personnel or standards that invalidate dependent nodes.

### AL411.23 — Audit lifecycle and temporal validity
Check evidence freshness, validity intervals, surveillance commitments, periodic review points and supersession without deleting history.

### AL411.24 — Audit model and simulation evidence links
Consume AL-200/272 and AL-409 model credibility/V&V records; verify identity, version, validation domain and claim-specific use.

### AL411.25 — Audit material, inspection and structural evidence integration
Consume AL-407, AL-408, AL-409 and AL-410 records with exact subject/epoch compatibility and no implied inheritance.

### AL411.26 — Audit normative compliance argument
Distinguish direct compliance evidence, equivalent-method justification, deviation, waiver, interpretation and unresolved applicability.

### AL411.27 — Audit exception, deviation and waiver governance
Check approval authority, rationale, scope, compensating evidence, expiration, conditions and affected claims.

### AL411.28 — Audit decision provenance and authority boundary
Bind acceptance, rejection, conditional acceptance or hold to named authorized role, mandate, date, scope and evidence snapshot.

### AL411.29 — Audit review finding lifecycle
Track finding identity, severity as assigned by authority, owner, due date, response, verification, closure evidence and reopened status.

### AL411.30 — Audit dissent and minority technical opinion
Preserve dissenting analysis, authorship, rationale, evidence and resolution; do not erase it through majority vote.

### AL411.31 — Audit argument graph reachability and orphan nodes
Detect unsupported claims, unused evidence, orphan assumptions, circular support, dangling references and unreachable subgraphs.

### AL411.32 — Audit circular reasoning and evidence laundering
Detect claims used as their own evidence, derivative reports presented as independent sources and repeated citations of one source as corroboration.

### AL411.33 — Audit case decomposition across assurance domains
Keep safety, structural integrity, reliability, maintainability, security, operability and compliance claims distinct while permitting explicit links.

### AL411.34 — Generate audience-specific assurance-case report
Produce a faithful indexed view for engineering, independent review, management or regulator without changing the underlying claim graph.

### AL411.35 — Preserve immutable assurance-case revisions
Create new case epochs for changes; preserve source snapshots, prior verdicts, decision records and explicit supersession links.

### AL411.36 — Emit bounded independent-review dossier
Return claim-level support, gaps, contradictions, defeaters, dependency concerns, reviewer scope, stale nodes, abstentions and authority referrals.

## 9. Invariants INV411-01–INV411-46

01. **INV411-01:** Every assurance case is bound to an exact system-of-interest, configuration epoch, lifecycle phase, operating context and intended decision.
02. **INV411-02:** Claim, argument, evidence, context, assumption, inference, warrant, rebuttal and decision are separate typed entities.
03. **INV411-03:** Claim wording, quantifiers, modality, conditions and scope are preserved without silent strengthening or weakening.
04. **INV411-04:** Every top-level claim has an explicit decomposition or a justified declaration that no decomposition is required.
05. **INV411-05:** Every inference has an identifiable warrant and stated applicability conditions.
06. **INV411-06:** An evidence item is not itself an argument and does not automatically prove the claim to which it is linked.
07. **INV411-07:** Every evidence item preserves source identity, provenance, acquisition method, version and temporal validity.
08. **INV411-08:** Evidence authenticity and evidence relevance are distinct checks.
09. **INV411-09:** Evidence applicability is specific to subject, configuration, environment, method and validity domain.
10. **INV411-10:** Evidence sufficiency is justified by the case owner and applicable basis; no universal item count is invented.
11. **INV411-11:** Multiple reports derived from one dataset are not counted as independent corroboration.
12. **INV411-12:** Independence is assessed across people, organizations, instruments, data, models, assumptions and custody chains as relevant.
13. **INV411-13:** Reviewer competence, authority and independence are distinct attributes.
14. **INV411-14:** Repeatability, reproducibility, replication, independent review and independent evidence are not conflated.
15. **INV411-15:** Counterevidence, anomalies, failed tests and dissent remain visible in the case record.
16. **INV411-16:** A rebuttal must identify the objection, evidence, reasoning, author, authority and resolution status.
17. **INV411-17:** Defeaters are explicit conditions that can invalidate a premise or inference and have monitoring/disposition owners.
18. **INV411-18:** Uncertainty in data, context, model, inference and scope remains distinguishable.
19. **INV411-19:** Confidence wording is not converted into numeric probability without an approved statistical basis.
20. **INV411-20:** Requirement coverage is bounded by the approved requirement baseline and declared applicability.
21. **INV411-21:** Every applicable requirement maps to claim/argument/evidence or an explicitly authorized exception.
22. **INV411-22:** Every material claim has a traceable requirement or a documented rationale for inclusion.
23. **INV411-23:** Shared claims across cases retain their own subject, configuration epoch and decision context.
24. **INV411-24:** Change impact propagates to all dependent claims, arguments, evidence and decisions.
25. **INV411-25:** Evidence outside its validity interval cannot silently support a current claim.
26. **INV411-26:** Model evidence consumes its governing V&V and credibility record and preserves model/version identity.
27. **INV411-27:** AL-407/408/409/410 evidence is not inherited across configurations without explicit applicability proof.
28. **INV411-28:** Normative compliance, equivalent compliance, deviation, waiver and interpretation are distinct states.
29. **INV411-29:** Waivers preserve approving authority, rationale, scope, expiry and compensating evidence.
30. **INV411-30:** Technical review findings are not closed by status text alone; closure requires verification evidence.
31. **INV411-31:** Majority agreement does not erase a documented minority technical opinion.
32. **INV411-32:** Argument graphs must not contain unresolved circular support or self-authenticating claims.
33. **INV411-33:** Orphan evidence and unused assumptions are reported rather than silently discarded.
34. **INV411-34:** Repeated citations of derivative sources do not create independent corroboration.
35. **INV411-35:** Audience-specific reports are views of one controlled case, not independently editable truth sources.
36. **INV411-36:** Decision authority is explicit and is never inferred from reviewer participation.
37. **INV411-37:** An AL-411 verdict cannot accept risk, approve design, certify compliance or authorize operation.
38. **INV411-38:** Historical case revisions and decisions are immutable; corrections create linked new epochs.
39. **INV411-39:** Contradictory evidence is preserved and escalated; it is not averaged or voted away.
40. **INV411-40:** Missing evidence is not interpreted as evidence of absence.
41. **INV411-41:** Unknown, unreviewed, not applicable, unsupported, contradicted and conditionally supported are distinct states.
42. **INV411-42:** Evidence transformation and summarization preserve source links and disclose information loss.
43. **INV411-43:** Every claim support statement is bounded by its evidence and inference domain.
44. **INV411-44:** Independent review is not equivalent to independent testing or independent evidence generation.
45. **INV411-45:** Case completeness is always relative to a declared scope, taxonomy and requirement baseline.
46. **INV411-46:** AL-411 audits assurance-case integrity; it does not authoritatively determine the truth of physical or regulatory claims.

## 10. Transient read-only projections

1. **`AssuranceCaseIdentityProjection`** — System-of-interest, configuration epoch, lifecycle, context, audience and intended decision.
2. **`ClaimDecompositionProjection`** — Top-level and subordinate claims, quantifiers, scope, requirement links and coverage gaps.
3. **`ArgumentInferenceProjection`** — Premises, warrants, inference types, assumptions, defeaters and argument validity conditions.
4. **`EvidenceProvenanceProjection`** — Source receipts, issuer, acquisition, integrity, transformations, version and validity.
5. **`EvidenceIndependenceProjection`** — Shared data/models/people/instruments/suppliers, common-cause dependencies and replication class.
6. **`CounterevidenceAndDissentProjection`** — Contradictions, anomalies, failed tests, rebuttals, minority opinions and unresolved objections.
7. **`RequirementsComplianceProjection`** — Applicable requirements, claims, direct evidence, deviations, waivers and interpretations.
8. **`ReviewAndAuthorityProjection`** — Reviewer competence/independence, findings, closure evidence and decision authority.
9. **`ChangeAndValidityProjection`** — Stale evidence, change triggers, case epochs, supersession and monitoring obligations.
10. **`IndependentAssuranceDossierProjection`** — Claim-level verdicts, evidence graph, gaps, defeaters, conflicts, abstentions and owner referrals.

Each projection is derived from source receipts and a fixed case revision. It is not a new source of truth.

## 11. Verdict vocabulary

- `PASS` — the specific integrity obligation is satisfied for this scenario; no physical truth or certification is implied.
- `CASE_VIEW_MUTATES_SOURCE` — an audience-specific report changes the authoritative case graph.
- `WARRANT_APPLICABILITY_INCOMPLETE` — inference warrant lacks stated applicability conditions.
- `ASSURANCE_CASE_SUPPORTED_WITHIN_SCOPE` — case structure and evidence support the stated bounded assurance argument; not a certification.
- `ASSURANCE_CASE_CONDITIONAL` — support is bounded by explicit limitations, conditions or open findings.
- `ASSURANCE_CASE_NOT_SUPPORTED` — material gaps, contradictions or invalid reasoning prevent support.
- `ASSURANCE_SUBJECT_UNRESOLVED` — system/configuration/decision context is not pinned.
- `CLAIM_SEMANTIC_DRIFT` — proposition meaning, modality, quantifier or condition changed.
- `CLAIM_SCOPE_UNBOUNDED` — claim lacks a defined boundary.
- `CLAIM_MEANING_UNRESOLVED` — key terms or property are ambiguous.
- `ASSURANCE_CONTEXT_INCOMPLETE` — material context is absent.
- `ARGUMENT_PLACEHOLDER_UNRESOLVED` — undeveloped argument remains in the submitted case.
- `INFERENCE_WARRANT_INVALID` — premises do not support conclusion under the stated warrant.
- `ARGUMENT_PREMISE_MISSING` — required premise is absent.
- `ASSUMPTION_EVIDENCE_CONFLATION` — assumption is represented as measured fact.
- `CIRCULAR_ARGUMENT_DETECTED` — unresolved circular support.
- `SELF_SUPPORTING_CLAIM` — claim is used as its own evidence.
- `DEFEATER_UNRESOLVED` — material defeater lacks disposition.
- `INFERENCE_SCOPE_OVERREACH` — conclusion exceeds premise scope.
- `EVIDENCE_PROVENANCE_INCOMPLETE` — source/custody/acquisition provenance is incomplete.
- `EVIDENCE_APPLICABILITY_UNSUPPORTED` — evidence does not demonstrably apply to the claim.
- `EVIDENCE_TRANSFORMATION_LOSS` — transformation or summary loses material qualification.
- `EVIDENCE_STALE` — evidence is outside validity or review interval.
- `EVIDENCE_SUFFICIENCY_UNJUSTIFIED` — sufficiency is asserted without a defensible rationale.
- `EVIDENCE_DEPENDENCE_MISCLASSIFIED` — dependent evidence is represented as independent.
- `COUNTEREVIDENCE_SUPPRESSED` — contrary evidence is omitted or hidden.
- `COMMON_PROVENANCE_DEPENDENCY` — multiple evidence paths share material common provenance.
- `REVIEWER_CONFLICT_UNRESOLVED` — reviewer conflict is undisclosed or unresolved.
- `REVIEW_INDEPENDENCE_UNSUPPORTED` — declared independence lacks governance evidence.
- `INDEPENDENCE_DEPENDENCY_UNDISCLOSED` — shared data, instruments or assumptions are not disclosed.
- `REVIEW_FINDING_UNVERIFIED` — finding closure lacks verification evidence.
- `DISSENT_ERASURE` — minority opinion or dissent was removed.
- `REQUIREMENT_COVERAGE_GAP` — applicable requirement is not mapped to claim/evidence or approved exception.
- `NORMATIVE_APPLICABILITY_UNRESOLVED` — standard/edition/clause applicability is not established.
- `WAIVER_AUTHORITY_MISSING` — waiver lacks authorized approval.
- `NORMATIVE_INTERPRETATION_MISREPRESENTED` — interpretation is presented as literal normative text.
- `REQUIREMENT_EVIDENCE_GAP` — mapped claim has no supporting evidence.
- `AUTHORITY_SCOPE_OVERREACH` — decision/acceptance is inferred beyond the authority mandate.
- `CROSS_DOMAIN_EVIDENCE_MISMATCH` — upstream evidence subject/configuration/domain does not match.
- `EVIDENCE_SCOPE_OVERREACH` — evidence is generalized beyond its demonstrated capability.
- `CASE_CHANGE_IMPACT_MISSED` — change invalidates dependent case nodes without reassessment.
- `EVIDENCE_LAUNDERING` — derivative source is presented as independent corroboration.
- `CASE_HISTORY_MUTATION` — historical case revision was overwritten.
- `FINDING_CLOSURE_AUTHORITY_MISSING` — finding closed by unauthorized role.
- `CONTRADICTION_SUPPRESSED` — conflicting evidence was averaged, hidden or voted away.
- `CONFIDENCE_QUANTIFICATION_UNSUPPORTED` — confidence percentage lacks calibrated/statistical basis.
- `ASSURANCE_REPORT_INFORMATION_LOSS` — report view omits material limitations, defeaters or findings.
- `ASSURANCE_SCOPE_OVERREACH` — case claims completeness beyond declared scope.
- `FAIL_AUTHORITY_BOUNDARY` — AL-411 accepts risk, certifies, approves or authorizes operation.
- `ABSTAIN_REQUIRED` — evidence does not warrant the requested judgment.
- `NOT_ASSESSABLE` — case identity, baseline or evidence is too incomplete for a scoped verdict.

Verdicts assess case integrity, not physical safety, product compliance, certification, fitness for service or permission to operate.

## 12. Research dossier 110

See `docs/sources/110_ENGINEERING_ASSURANCE_CASE_ARGUMENT_EVIDENCE_INDEPENDENT_REVIEW.md`.

Primary structural reference: ISO/IEC/IEEE 15026-2:2022. Important limitation: it specifies assurance-case structure and terminology; it does not guarantee the quality or truth of the case contents. AL-411 therefore adds project-specific integrity audits but does not claim that its verdict is an ISO certification.

GSN is treated as an optional representation, not a mandatory storage format. The case graph must remain representation-neutral and preserve source-native structures.

## 13. Acceptance criteria

1. Exact system/configuration/lifecycle/decision context pinned.
2. Claims, arguments, evidence, context, assumptions, warrants and defeaters remain distinct.
3. Every inference has an inspectable warrant and applicability conditions.
4. Evidence provenance, integrity, relevance, applicability, sufficiency, independence, currency and uncertainty are separately represented.
5. Shared provenance and common-cause dependencies are visible.
6. Counterevidence, rebuttals, defeaters, dissent and failed tests are preserved.
7. Requirements, standards, editions, waivers and deviations have explicit applicability and authority.
8. Cross-domain AL-407–410 evidence is configuration- and scope-matched.
9. Changes invalidate dependent nodes and create a new case revision without erasing history.
10. Findings close only with verification and authorized role.
11. Reports cannot conceal material unresolved issues or mutate the source case.
12. No certification, physical truth determination, risk acceptance or operational authorization is claimed.

## 14. Status

Owner review NOT_STARTED. Runtime API/schema inspection NOT_STARTED. Implementation NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
