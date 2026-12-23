# Research 198 — Evidence dependence, provenance interoperability and scientific replication

**Purpose:** support the cross-owner contract between cumulative evidence synthesis (AL-520), case-scoped evidence evaluation (AL-566), claim/evidence qualification (AL-512) and evidence acquisition (AL-524). This dossier maps standards and methods; it does not create an IThink graph schema or make scientific judgments.

## 1. Findings

1. W3C PROV-DM distinguishes entities, activities, agents, usage, generation, derivation, attribution and responsibility. It is suitable as a common provenance vocabulary, but it does not define IThink's scientific dependence relation types or a universal independence score.
2. PROV-DM's entity/activity distinction helps preserve raw datasets, processed datasets, analysis runs and generated reports as different entities linked through activities. Provenance bundles allow the provenance record itself to have provenance.
3. PROV-CONSTRAINTS defines consistency constraints and permitted inferences for PROV instances. Structural validity of a provenance graph does not establish that its represented history is complete, scientifically correct or independent.
4. The National Academies (2019) explicitly distinguishes computational reproducibility (consistent computation using the same inputs, methods, code and analysis conditions) from replicability (consistent results across studies that each obtain their own data). IThink must preserve this distinction while retaining domain-native terminology where communities differ.
5. The National Academies also emphasizes that replication is assessed relative to a specified attribute of interest and must account for both proximity of results and uncertainty. A binary same/different result is not sufficient.
6. Cochrane's Handbook identifies a unit-of-analysis problem when multi-arm studies reuse a common control group. Counting each pairwise comparison as independent can spuriously increase precision; appropriate methods must avoid double-counting participants.
7. AL-520's dependence dimensions already cover shared cohorts, controls, raw/processed data, instruments/calibration, models/software/pipelines, investigators/institutions, funding/protocols, review overlap and temporal/spatial dependence. AL-566 already defines an Evidence Independence Graph, independence assessment, computational reproducibility, empirical replication and triangulation.
8. Therefore AL-610 should only preserve and map the owner-native graph semantics across scopes. It must not duplicate dependence detection, statistical treatment, study appraisal, replication assessment or claim qualification.
9. A shared author, institution or funder is a possible dependency signal, not proof of shared data or correlated error. Conversely, different teams or URLs do not establish independence when they reuse data, models, calibration standards or pipelines.
10. Absence of a known edge is not evidence of independence. Partial, inaccessible, unreported, disputed and unknown dependency must remain distinct.
11. Transitive graph connectivity is not a universal measure of statistical dependence. A path through heterogeneous edge types cannot be collapsed into a single dependence strength without a domain-approved model.
12. Cross-owner mappings must retain relation direction, scope, qualifiers, time validity, evidence, uncertainty and revision. An unmapped edge is safer than a semantically false mapping.

## 2. External standards and methods

1. W3C. *PROV-DM: The PROV Data Model*. https://www.w3.org/TR/prov-dm/
2. W3C. *PROV-O: The PROV Ontology*. https://www.w3.org/TR/prov-o/
3. W3C. *PROV Model Primer*. https://www.w3.org/TR/prov-primer/
4. W3C. *PROV-CONSTRAINTS: Constraints of the PROV Data Model*. https://www.w3.org/TR/prov-constraints/
5. W3C. *PROV-N: The Provenance Notation*. https://www.w3.org/TR/prov-n/
6. National Academies of Sciences, Engineering, and Medicine (2019). *Reproducibility and Replicability in Science*. https://doi.org/10.17226/25303
7. National Academies (2019), Chapter 3: *Understanding Reproducibility and Replicability*. https://www.nationalacademies.org/read/25303/chapter/6
8. National Academies (2019), Chapter 5: *Replicability*. https://www.nationalacademies.org/read/25303/chapter/8
9. Cochrane. *Cochrane Handbook for Systematic Reviews of Interventions*, Chapter 6: Choosing effect measures and computing estimates of effect. https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-06
10. W3C. *RDF 1.1 Concepts and Abstract Syntax*. https://www.w3.org/TR/rdf11-concepts/

## 3. Repository documents audited

- AL-AR04-520: cumulative synthesis, Study Identity Record, Result Record, Evidence Dependency Graph, dependence-aware aggregation and AL-524/AL-521 interfaces.
- AL-AR04-566: EvidenceAssessmentCase, Evidence Independence Graph, independence assessment, computational reproducibility, empirical replication, triangulation, synthesis and certification.
- AL-AR04-512: claim-target-evidence qualification and source-independence audit.
- AL-AR04-524: evidence acquisition and source-dependence warnings (interface authority confirmed through AL-520).
- AL-AR04-607 and AL-050/182/183: attribution and provenance lineage.
- AL-AR04-600/601: revision coordination and uncertainty preservation.
- AL-AR04-609: semantic comparability handoff; parent dependency.

## 4. Limits

PROV is a provenance model, not an independence or causal model. PROV constraint validation checks graph consistency, not truth. The National Academies definitions are a useful cross-disciplinary baseline, but AL-566 must preserve domain-native terminology and expert review. Cochrane's multi-arm example is a specific methodological warning, not a universal statistical recipe. This is a focused standards mapping, not a systematic literature review or empirical assessment.
