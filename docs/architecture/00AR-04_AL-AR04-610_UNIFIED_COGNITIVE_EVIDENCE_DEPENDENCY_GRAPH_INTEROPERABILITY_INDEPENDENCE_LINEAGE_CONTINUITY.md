# AL-AR04-610 — Unified Cognitive Evidence Dependency Graph Interoperability and Independence-Lineage Continuity

**Identifier:** AL-AR04-610 / AL-610.  
**Parent:** AL-AR04-609 (stacked Draft PR #376).  
**Maturity:** L1 documentary architecture and cross-owner interoperability contract.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Purpose and audited integration gap

The repository already specifies the substance of evidence dependence and scientific replication. AL-520 owns cumulative cross-source synthesis, Study Identity Records, Result Records, an Evidence Dependency Graph (EDG), dependence-aware aggregation, overlap analysis and synthesis dossiers. AL-566 owns case-scoped Evidence Independence Graphs, study appraisal, independence assessment, computational reproducibility, empirical replication, cross-method triangulation, synthesis, certainty and knowledge certification. AL-512 owns claim-to-target-to-evidence qualification and an explicit source-independence audit. AL-524 owns evidence acquisition and source-diversity/dependence warnings. AL-607 and AL-050/182/183 preserve attribution and provenance. AL-600 coordinates revision impact.

Therefore AL-610 MUST NOT introduce another evidence graph, independence engine, source registry, replication evaluator, meta-analysis or certification authority. The precise integration gap is **cross-owner graph interoperability**: the existing owner-native graphs and audits need a loss-aware, version-pinned contract so that a dependency edge identified during cumulative synthesis is not lost when an AL-566 assessment is assembled, and an independence/replication finding from AL-566 can be returned to AL-520 and disclosed to AL-512 without changing their canonical records.

## 2. Scope and canonical owners

| Owner | Canonical responsibility retained | AL-610 interaction |
|---|---|---|
| AL-520 | Study identity, evidence-generating units, EDG, cumulative synthesis, dependency-aware aggregation and synthesis dossier | Supplies and accepts owner-native EDG snapshots and feedback |
| AL-566 | EvidenceAssessmentCase, EIG, evidence appraisal, independence, reproduction, replication, triangulation, certainty and certificate | Supplies and accepts case-scoped EIG and assessment receipts |
| AL-512 | Claim-target-evidence correspondence and qualification, including source-independence audit | Receives claim-scoped dependence disclosures; alone decides qualification |
| AL-524 | Evidence acquisition, source diversity, retrieval provenance and dependence warnings | Supplies acquisition lineage; no URL-count independence |
| AL-607 | Composite claim attribution, quotation and derivation-lineage integrity | Supplies attribution and source-span receipts |
| AL-050 / AL-182 / AL-183 | Canonical evidence/provenance records and lifecycle | Supplies owner-native provenance references |
| AL-601 | Uncertainty semantics | Supplies typed uncertainty references; no scalarization |
| AL-600 | Revision coordination and dependency impact | Coordinates material revisions and affected consumers |
| AL-521 | Contradiction episodes and contextual contradiction analysis | Consumes qualified evidence/dependence context under its own authority |
| Domain/statistical owners | Design-specific appraisal, dependence modeling and statistical admissibility | Decide domain-specific methods and interpretation |

AL-610 owns only the **cross-owner mapping, version pinning, completeness audit, transfer receipts, correction notifications and historical reconstruction** for evidence-dependency information. It does not own the content of either graph.

## 3. Exact distinction between the owner-native structures

- **AL-520 EDG:** cumulative, cross-source graph of artifacts, reports, studies, protocols, cohorts, samples, datasets, instruments, analysis pipelines, models, investigators, funding, results and claims. It supports study linkage, synthesis-unit construction and dependence-aware synthesis.
- **AL-566 EIG:** assessment-case-scoped graph used to evaluate independence and residual dependence of evidence supporting a particular claim/outcome, alongside replication, reproducibility, triangulation and certainty assessments.
- **AL-512 qualification audit:** claim-scoped examination of source lineage, evidence routes, source dependence and correspondence to a real target. It is not a second graph authority.
- **AL-524 acquisition lineage:** discovery/retrieval provenance and source-diversity warnings. Separate URLs, mirrors or providers do not prove independent origin.

These structures overlap in subject matter but are not interchangeable. AL-610 defines typed projections between them, never a global merged graph.

## 4. Typed interoperability envelope

The envelope is a versioned transport/audit package, not a canonical graph store:

- **InteropHeader:** case ID/revision, Cognitive Identity, Task ID, Working State version, sender/receiver owners and revisions, requested claim/question scope, evidence cutoff, policy version, idempotency key and package hash.
- **OwnerGraphPin:** owner-native graph ID/revision, graph type (EDG or EIG), scope, schema version, snapshot time, validity interval and owner receipt.
- **NodeIdentityMap:** typed owner-native node IDs for source artifact, report, study/evidence-generating unit, protocol, cohort, sample, dataset, instrument, calibration, software/model, analysis, investigator/site, result and claim. It records exact/candidate/disputed/unresolved correspondence.
- **EdgeSemanticMap:** owner-native edge ID/type/direction, endpoint pins, qualifiers, time scope, strength basis, evidence references, uncertainty and status; plus mapping relation EXACT, NARROWER, BROADER, CONDITIONAL, UNMAPPED or NOT_APPLICABLE.
- **LineageBundle:** raw/processed data, transformations, analysis code, models, calibration and source derivation references with PROV-compatible entity/activity/agent receipts where available.
- **DependenceCoverageMatrix:** cohort/sample overlap, shared controls, raw/processed data, instrument/calibration, software/model/pipeline, personnel/site, funding/protocol, citation/review overlap, temporal/spatial dependence, common reference standards and shared assumptions. Each dimension has VALUE, UNKNOWN, PARTIAL, NOT_REPORTED, NOT_ASSESSED, INACCESSIBLE, DISPUTED or NOT_APPLICABLE.
- **ReplicationSemantics:** native discipline terminology and owner-approved mapping to computational reproducibility, empirical replication/replicability, conceptual replication, generalization, reanalysis, duplicate report and secondary analysis.
- **AssessmentFeedback:** AL-566 case ID/revision, accepted EIG snapshot, independence/replication findings, reviewer rationale, limitations and owner receipt.
- **QualificationDisclosure:** claim ID/revision, AL-512 route, dependence disclosure and AL-512 decision receipt; AL-610 supplies evidence, not the qualification verdict.
- **UnmappedFrontier:** every missing schema field, ambiguous edge mapping, unknown dependency and inaccessible reference, with stop condition and responsible owner.
- **InteropReceipt:** receiver, exact accepted package hash/revision, accepted/partial/rejected/quarantined status, schema revision, accepted scope and limitations.
- **ReplayDossier:** historical graph pins, mappings, evidence references, owner receipts, event order and package hashes.

No field or relation is invented in an owner schema. A non-lossless mapping remains explicit and blocks full projection.

## 5. Relation and dependence semantics

At minimum preserve these distinct relation families: reports-same-study; duplicate/translated/corrected report; derived-from; reuses-raw-data; reuses-processed-data; overlaps-cohort/sample; shares-control/reference-group; repeated-measures-of; same-instrument; shared-calibration/reference-standard; same-model/software/library; same-analysis-pipeline; common-protocol; common-investigator/site/funder; cites/quotes/derived-summary; review-includes-study; computationally-reproduces; empirically-replicates; conceptually-replicates; generalizes-to; cross-method-triangulates; corrects/retracts/supersedes; uncertain-match; disputed-dependency.

These relations are not synonyms. A shared author, laboratory, institution or funder is a possible dependence signal, not proof of common data or correlated error. Distinct instruments may share a calibration standard. Distinct analysis code may use the same raw data or pretrained model. A new team rerunning original data is not an independent empirical replication. A new dataset aimed at a different population may test generalization rather than direct replication.

Independence is multidimensional and scope-bounded. It MUST NOT be collapsed into a universal numeric score or inferred merely from absent graph edges. The graph records what is known, what is supported, what is only suspected and what is unavailable; domain/statistical owners determine admissible dependence treatment.

## 6. Projection and feedback lifecycle

1. AL-524 provides source-acquisition lineage and source-diversity warnings.
2. AL-607 and AL-050/182/183 provide attribution and provenance references.
3. AL-520 supplies an exact EDG snapshot and its study/result identity links.
4. AL-610 validates owner pins, relation vocabulary, scope, lineage, uncertainty and unmapped frontier.
5. AL-566 receives a read-only, case-scoped EIG projection and decides whether to accept it into its assessment case.
6. AL-566 evaluates evidence independence, appraisal, reproducibility, replication and triangulation under its own procedures.
7. AL-610 transports AL-566's owner-authenticated assessment feedback to AL-520; AL-520 decides whether its synthesis dossier or EDG needs revision.
8. AL-610 discloses relevant dependencies to AL-512; AL-512 decides how they affect claim qualification.
9. AL-600 coordinates revision impact when a source correction, retraction, new overlap or revised graph changes downstream dependencies.
10. Every stage retains exact historical snapshots and receipts. Delivery is not acceptance; acceptance is not certification; certification is not truth or action authorization.

## 7. Non-inference safeguards

- No document, citation, URL, mirror, database record, review or search result count is treated as an independent evidence unit.
- No two papers are merged into one study solely by title, authorship, institution or topic.
- No two studies are declared independent solely because author lists, venues, laboratories or data URLs differ.
- No shared investigator/funder edge alone proves correlated results.
- No absence of a dependency edge proves independence.
- No transitive independence or dependence strength is inferred from arbitrary graph paths.
- No common instrument edge is converted into identical measurement error; calibration and error pathways are separately recorded.
- No computational reproduction is counted as a new-data empirical replication.
- No new-data study is called direct replication until question, estimand, outcome and scope alignment are assessed by AL-566.
- No failed replication automatically refutes an original claim; no successful replication alone certifies it.
- No graph conformance or provenance completeness proves truth, causal validity or statistical admissibility.
- No AL-610 operation writes canonical EDG/EIG, claim status, memory, World Model, certificate or action permission.

## 8. Twenty-eight detailed procedures

### AL610.01 — Establish cross-owner graph contract

**Purpose:** Establish a bounded, versioned interoperability contract between AL-520's Evidence Dependency Graph (EDG), AL-566's case-scoped Evidence Independence Graph (EIG), AL-512's claim-evidence qualification route and AL-524's acquisition lineage.

**Inputs:** Owner IDs and revisions; AL-520 EDG contract; AL-566 assessment-case/EIG contract; AL-512 correspondence contract; AL-524 acquisition receipt; requested claim/question scope.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Owner-authenticated interoperability case with exact schema versions and unresolved contract fields.

**Failure and recovery:** Any owner unavailable, schema ambiguous or authority conflicting blocks affected mappings; no substitute owner is inferred.

**Verification obligation:** Verify that each operation is routed to its canonical owner and no AL-610 graph-write or adjudication operation exists.

### AL610.02 — Define relation vocabulary correspondence

**Purpose:** Map owner-native dependency relations without collapsing their meaning into a generic related-to edge.

**Inputs:** AL-520 typed EDG relations; AL-566 EvidenceRelation vocabulary; AL-512 independence audit fields; source-native relation definitions.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Versioned relation crosswalk with exact, narrower, broader, conditional and unmapped correspondences.

**Failure and recovery:** A relation with no semantics-preserving mapping remains unmapped and blocks lossless projection.

**Verification obligation:** Test each relation mapping in both directions and identify any lost direction, polarity, scope or uncertainty.

### AL610.03 — Preserve artifact and source identity

**Purpose:** Distinguish source artifacts, their versions, reports, datasets, evidence objects and derived summaries.

**Inputs:** Source artifact IDs, persistent identifiers, version, hash, release date, retrieval receipt and source-authenticity state.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Typed identity crosswalk referencing canonical owner records.

**Failure and recovery:** Matching title, URL, author list or hash of a transformed copy alone cannot prove identical underlying evidence.

**Verification obligation:** Test mirrors, corrected versions, translated editions, preprints and derivative summaries.

### AL610.04 — Preserve study and evidence-generating unit identity

**Purpose:** Carry AL-520 study identity and its evidence-generating unit into AL-566 assessment cases without equating a paper with a study.

**Inputs:** Study Identity Record, protocol/registration IDs, cohort/sample/site/time window, experiment/run identifiers, AL-566 case scope.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Study-to-assessment identity mapping with candidate/confirmed/disputed status.

**Failure and recovery:** One report may describe multiple studies; one study may yield multiple reports; uncertain matches remain candidate links.

**Verification obligation:** Test multi-paper trial, multi-experiment article, follow-up, subgroup and registry record.

### AL610.05 — Represent raw and processed data lineage

**Purpose:** Preserve raw acquisition, preprocessing, transformation, derived datasets and analytical extracts as distinct entities and activities.

**Inputs:** Dataset IDs/hashes, collection event, processing pipeline/version, transformation parameters, inclusion filters, data custodian and provenance receipts.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Version-pinned data lineage path with raw-to-derived edges.

**Failure and recovery:** A common processed dataset may induce dependence even if downstream analyses differ; unavailable raw data stays unavailable.

**Verification obligation:** Test two analyses using same raw data, separately processed data, and a shared processed export.

### AL610.06 — Represent cohort, sample and unit overlap

**Purpose:** Carry participant, specimen, machine, batch, site and repeated-unit overlap evidence into assessment-level dependence analysis.

**Inputs:** Cohort/sample/unit IDs or privacy-preserving tokens, recruitment interval, batch/site, inclusion criteria and overlap evidence.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Scoped overlap edges with known/estimated/possible/unknown coverage.

**Failure and recovery:** Partial overlap is not represented as full identity; privacy-preserving non-match is not proof of no overlap.

**Verification obligation:** Test disjoint cohorts, nested cohorts, partial overlap, repeated subjects and inaccessible linkage.

### AL610.07 — Represent shared controls and reference groups

**Purpose:** Expose shared control arms, baselines, benchmark datasets and reference populations that can create correlated comparisons.

**Inputs:** Study arms, comparator group identity, reference population, shared control IDs, allocation and result comparison references.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Comparison-level shared-control dependency mapping.

**Failure and recovery:** Two effect estimates sharing one control are not treated as independent; combination is left to AL-520/AL-566 methods.

**Verification obligation:** Test multi-arm trials, common controls, reused benchmark, and independent controls from same population.

### AL610.08 — Represent instruments and calibration dependencies

**Purpose:** Distinguish shared device identity, calibration chain, operator, measurement protocol and independently estimated measurement error.

**Inputs:** Instrument IDs, serial/version where permitted, calibration certificates, reference standards, maintenance, operators, environmental conditions and measurement chain.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Instrument/calibration dependency references with scope and uncertainty.

**Failure and recovery:** Same instrument does not prove identical error; different instruments do not prove independent calibration or reference standards.

**Verification obligation:** Test same device with recalibration, different devices on same standard, independent labs and common operator.

### AL610.09 — Represent software, model and analysis-pipeline dependencies

**Purpose:** Carry source-code, model weights, parameter, library, preprocessing, numerical environment and pipeline lineage.

**Inputs:** Repository commit, model/version/hash, dependency lock, parameter set, container/environment, random seed, runtime and execution receipts.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Analysis-dependency path distinguishing shared method from shared data.

**Failure and recovery:** Different code repositories may wrap the same library/model; different seeds do not create independent data.

**Verification obligation:** Test forked code, pinned dependency, common pretrained model, same model different data, and same data different models.

### AL610.10 — Represent people, institutions, funding and protocol signals

**Purpose:** Record organizational and human overlap as possible dependence signals without treating them as proof of data dependence or bias.

**Inputs:** Investigator/role identifiers, lab/site, institution, sponsor, protocol, conflicts declarations and activity provenance.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Typed contextual-dependence signals with evidence strength and reviewer status.

**Failure and recovery:** Shared authorship, institution or funding alone cannot collapse studies or establish correlated outcomes.

**Verification obligation:** Test shared author across independent labs, shared funder with distinct protocols, and undisclosed affiliations.

### AL610.11 — Represent citation and review overlap

**Purpose:** Trace citation chains, review inclusion sets, umbrella reviews, copied claims and secondary reporting to primary evidence.

**Inputs:** Citation graph, review search logs, included-study lists, quoted passages, source spans, correction links and extraction lineage.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Primary-study overlap map and secondary-source lineage.

**Failure and recovery:** Multiple reviews containing the same primary studies do not count as additional independent study evidence.

**Verification obligation:** Test review-of-reviews, copied abstract, press release, translated article and independent primary sources.

### AL610.12 — Classify repeated analysis versus replication

**Purpose:** Separate duplicate publication, secondary analysis, reanalysis, computational reproduction, empirical replication, conceptual replication and generalization.

**Inputs:** AL-566 relation definitions, original/replication protocols, input-data identity, new-data provenance, analysis artifacts and target question.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Typed relationship classification proposal with supporting owner receipts.

**Failure and recovery:** Independent team or new paper does not by itself establish empirical replication; new data and target-question alignment are required.

**Verification obligation:** Test same data/new team, new data/same team, new data/new team, changed estimand and changed population.

### AL610.13 — Preserve computational reproducibility semantics

**Purpose:** Carry exact conditions for recomputing a result from original inputs without relabeling it as an independent empirical replication.

**Inputs:** Original data hash, code revision, dependencies, configuration, seeds, environment, execution record and output comparison.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Computational-reproduction evidence link and exact artifact identity.

**Failure and recovery:** Same inputs and code are not independent empirical observations, even when execution is performed by a new organization.

**Verification obligation:** Test rerun with exact environment, changed library, changed seed, and independently implemented analysis.

### AL610.14 — Preserve empirical replicability and generalization semantics

**Purpose:** Carry new-data studies aimed at the same question separately from studies extending the question to new populations or contexts.

**Inputs:** New-data collection receipts, protocol alignment, target estimand, outcome, population, context and method deviations.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Empirical replication/generalization relation candidate with scope alignment.

**Failure and recovery:** New data alone do not prove replication if the target question or outcome differs; new context may be generalization rather than direct replication.

**Verification obligation:** Test same question/new data, altered population, altered outcome and changed intervention.

### AL610.15 — Represent cross-method triangulation and shared failure modes

**Purpose:** Map genuinely distinct measurement methods while retaining common reference standards, assumptions, training data and systematic error paths.

**Inputs:** Method families, measurement principles, shared standards, model assumptions, training datasets, operators, calibration and independent validation receipts.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Triangulation relation set with explicit shared and distinct error pathways.

**Failure and recovery:** Method diversity is not equivalent to independent evidence when methods share a decisive assumption or reference.

**Verification obligation:** Test different sensors with same calibration standard, orthogonal methods with shared training data, and distinct methods with independent reference.

### AL610.16 — Qualify edge direction, scope and epistemic status

**Purpose:** Preserve relation direction, level, temporal scope, population, outcome, strength basis and whether the edge is asserted, inferred, disputed or unknown.

**Inputs:** Owner-native edge IDs/revisions, relation type, endpoints, qualifiers, evidence, confidence/uncertainty and reviewer status.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Fully qualified edge correspondence record.

**Failure and recovery:** A directional derivation edge cannot be converted into symmetric dependence; disputed edges cannot become confirmed through projection.

**Verification obligation:** Test directional derivation, symmetric overlap, candidate link and contested relation.

### AL610.17 — Prevent unsupported transitive inference

**Purpose:** Prevent a chain of local dependencies from being promoted into a global independence/dependence conclusion without valid domain rules.

**Inputs:** Graph snapshots, path edges, edge semantics, dependency domain and owner-approved inference rules.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Path explanation and admissible/non-admissible inference status.

**Failure and recovery:** A-B and B-C dependence does not automatically quantify A-C dependence; independence is not inferred by absence of a path.

**Verification obligation:** Test three-node chains, cycles, mixed relation types and missing edges.

### AL610.18 — Preserve partial, probabilistic and unknown dependency

**Purpose:** Represent uncertain overlap, bounded estimates, missing records and conflicting source declarations without forcing binary independence.

**Inputs:** Candidate edges, overlap bounds, access status, source conflict, AL-601 uncertainty receipt and reviewer rationale.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Uncertainty-preserving dependency projection.

**Failure and recovery:** UNKNOWN, NOT_REPORTED, INACCESSIBLE, NOT_ASSESSED, PARTIAL and NONE_CONFIRMED remain distinct.

**Verification obligation:** Test partial participant overlap, inaccessible dataset, missing protocol and contradictory declarations.

### AL610.19 — Bind graph snapshot and temporal validity

**Purpose:** Freeze graph and source state at assessment cutoff; preserve changes in datasets, cohorts, software, calibration and source correction over time.

**Inputs:** EDG/EIG snapshot IDs, owner revisions, valid-time intervals, transaction times, evidence cutoff and revision receipts.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Immutable cross-owner graph snapshot manifest.

**Failure and recovery:** Current graph state cannot retroactively replace the graph used by an earlier assessment.

**Verification obligation:** Test late-discovered overlap, post-cutoff correction and changed model version.

### AL610.20 — Preserve evidence for every dependency edge

**Purpose:** Require each material edge to carry supporting source spans, records, extraction activity, reviewer and provenance chain.

**Inputs:** Edge evidence refs, PROV entity/activity/agent refs, extraction logs, reviewer receipt and source access state.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Edge-level provenance bundle and completeness report.

**Failure and recovery:** Graph topology alone is not evidence; unsupported inferred edges remain candidate or unknown.

**Verification obligation:** Test edge with no evidence, copied metadata, reviewer disagreement and source retraction.

### AL610.21 — Project AL-520 EDG into AL-566 EIG

**Purpose:** Map the cumulative synthesis dependency graph into a case-scoped independence graph using an owner-approved, semantics-preserving crosswalk.

**Inputs:** Exact EDG snapshot, target AL-566 case, EIG schema version, claim/outcome scope and mapping contract.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Read-only EIG projection with loss report and unmapped-edge frontier.

**Failure and recovery:** AL-610 does not create or own a graph; AL-566 alone accepts and versions its EIG.

**Verification obligation:** Test complete projection, unsupported relation, scope mismatch and stale schema.

### AL610.22 — Return AL-566 assessment dependencies to AL-520 synthesis

**Purpose:** Carry AL-566 assessment findings about independence, replication, reproduction and shared error paths back into the appropriate AL-520 synthesis dossier.

**Inputs:** AL-566 case revision, accepted EIG, assessment findings, scope, reviewer and receipt.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Versioned assessment feedback attachment to AL-520 dossier.

**Failure and recovery:** AL-520 decides whether and how to revise its synthesis; AL-610 does not rewrite the EDG or synthesis.

**Verification obligation:** Test assessment feedback that narrows, expands or disputes an existing dependency edge.

### AL610.23 — Expose source-dependence evidence to AL-512 qualification

**Purpose:** Make relevant source dependence, common-source and lineage limitations visible to AL-512's claim-to-evidence route.

**Inputs:** AL-520 EDG refs, AL-566 EIG refs, AL-512 claim/source scope, AL-607 attribution and AL-050 provenance receipts.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Claim-scoped dependency disclosure receipt.

**Failure and recovery:** AL-512 retains claim/evidence qualification; a dependence warning neither automatically disqualifies nor qualifies a claim.

**Verification obligation:** Test one claim with dependent reports, independent measurements and mixed source support.

### AL610.24 — Integrate AL-524 acquisition lineage and diversity warnings

**Purpose:** Carry acquisition-time source diversity, common-origin warnings, retrieval path and inaccessible-source states into the graph interoperability case.

**Inputs:** AL-524 acquisition receipt, source discovery lineage, provider/index provenance, retrieval timestamps and access restrictions.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Acquisition provenance attachment and graph-ingestion readiness receipt.

**Failure and recovery:** Different URLs, domains, mirrors or search providers do not prove independent origin.

**Verification obligation:** Test syndication, mirrored pages, independent registries and one database aggregating multiple sources.

### AL610.25 — Resolve conflicting graph assertions through owners

**Purpose:** Route conflicting identity, overlap, provenance and independence edges to their canonical graph owners with evidence and dissent preserved.

**Inputs:** Conflicting edge versions, owner map, evidence bundle, reviewer dissent and impact scope.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Owner-directed dispute package and unresolved status.

**Failure and recovery:** AL-610 cannot vote, merge edges, choose a winner or infer independence from silence.

**Verification obligation:** Test contradictory cohort declarations and disagreement between AL-520 and AL-566.

### AL610.26 — Propagate correction, retraction and newly discovered dependence

**Purpose:** Identify affected graph projections and assessments when a source, dataset, study identity or provenance relation is corrected or retracted.

**Inputs:** AL-600 revision receipt, AL-520/566 graph snapshots, AL-512 qualification records and correction/retraction provenance.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Affected-owner notification and stale-dependency manifest.

**Failure and recovery:** Notification is not automatic graph mutation, certificate revocation or claim-status change.

**Verification obligation:** Test retraction of a primary source, correction of dataset identity and late discovery of shared controls.

### AL610.27 — Audit independence claims and residual uncertainty

**Purpose:** Produce a bounded audit of why a set of evidence units was treated as independent, dependent, partially dependent or unresolved.

**Inputs:** Exact graph snapshots, edge evidence, inference rules, missingness, scope and owner decisions.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Reconstructable independence rationale dossier.

**Failure and recovery:** No universal independence score or binary label may conceal dimension-specific residual dependencies.

**Verification obligation:** Test two evidence units with independent data but shared instrument, and shared source but independent analysis.

### AL610.28 — Replay cross-owner graph interoperability

**Purpose:** Reconstruct the exact graph projections, schema mappings, owner receipts and scope used in a past assessment and synthesis.

**Inputs:** Immutable snapshots, mapping versions, package hashes, receipt chain, cutoff and event ordering.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Independent replay dossier with reproducibility boundary.

**Failure and recovery:** Replay validates interoperability history only; it does not rerun empirical replication or certify truth.

**Verification obligation:** Test replay after edge correction, schema evolution and source access loss.

### AL610.29 — Close or reopen interoperability case

**Purpose:** Close the handoff only after owner receipts, unmapped edges, unresolved dependencies and replay artifacts are preserved; reopen on material revision.

**Inputs:** Case state, owner receipts, open frontier, correction policy, graph snapshots and AL-600 revision refs.

**Operations:**
1. Resolve the exact canonical owner and owner-native schema revision for every referenced node, edge, case and receipt. Bind the operation to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the source graph snapshot, assessment scope, evidence cutoff and all endpoint revisions. Never resolve a mutable alias after the pin has been created.
3. Map only the semantics explicitly defined by the sender and receiver owners. Preserve relation direction, qualifiers, scope, provenance, uncertainty and status. If the mapping is not lossless, mark the exact field/edge UNMAPPED and prevent full acceptance.
4. Attach source-native evidence and extraction/processing lineage for each material dependency assertion. Keep confirmed, candidate, disputed, inferred and unknown edges distinguishable.
5. Produce a read-only projection and a field/edge-level loss report. Do not repair, infer, merge or rewrite either owner graph.
6. Submit an idempotent package to the receiving owner and validate its receipt against exact package hash, graph snapshot, schema version and requested scope.
7. Preserve the package, receipt, dissent and unresolved frontier as historical records. Corrections create a new interop revision and invoke the relevant canonical owner and AL-600 revision coordination.

**Output:** Closure/reopen receipt with exact graph and assessment scope.

**Failure and recovery:** Closure is not evidence independence, synthesis acceptance, certification or canonical knowledge promotion.

**Verification obligation:** Test complete closure, unresolved edge closure attempt and late material correction.

## 9. Maturity and explicit non-claims

L1 documentary architecture and interoperability contract only. The 28 procedures, 280 invariants, 28 read-only views and 112 scenarios are specification artifacts; all scenarios are NOT_STARTED. No new graph store, graph merge engine, independence score, replication evaluator, statistical model, runtime, database migration, production integration or empirical assessment is implemented or claimed. No GitHub Actions workflow is added or invoked.
