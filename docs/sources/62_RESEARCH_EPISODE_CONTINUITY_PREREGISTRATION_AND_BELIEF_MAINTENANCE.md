# Research 62 — Research-Episode Continuity, Preregistration & Belief Maintenance

**Research ID:** 62  
**Related architecture:** AL-AR04-363 — Post-Recovery Research Episode Continuity & Protocol Integrity Audit  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Research question

How should a scientific reasoning system preserve the epistemic and procedural identity of an unfinished inquiry across interruption, recovery, partial execution, new evidence and changes in the available environment—without silently changing the original hypothesis, preregistered protocol, analysis plan or interpretation of what was known at each point?

The research supports a cross-owner assurance layer. It does not show that a software research ledger is equivalent to human scientific cognition.

## 2. Source 1 — National Academies (2019): Reproducibility and Replicability in Science

National Academies of Sciences, Engineering, and Medicine. **Reproducibility and Replicability in Science.** Washington, DC: The National Academies Press (2019). DOI: 10.17226/25303.  
https://nap.nationalacademies.org/catalog/25303/reproducibility-and-replicability-in-science

The report distinguishes reproducibility—obtaining consistent computational results using the same input data, computational steps, methods, code and conditions—from replicability—obtaining consistent results in studies addressing the same scientific question with new data. It discusses transparency, methods, data and code availability, measurement, study design, and the limits of interpreting replication outcomes.

**Engineering transfer:** IThink must not confuse resuming the same interrupted research episode with independently replicating an experiment. A recovered run can continue only from a verified checkpoint and exact execution lineage; an independent replication is a new run with its own identity, data and provenance. The inquiry record must preserve enough information to reproduce the computational analysis and enough protocol detail to assess replication separately.

**Limit:** reproducibility and replicability are not universal binary properties; domain, design, data access, measurement and context matter.

## 3. Source 2 — Nosek et al. (2018): The preregistration revolution

Brian A. Nosek et al. **The preregistration revolution.** *Proceedings of the National Academy of Sciences*, 115(11), 2600–2606 (2018). DOI: 10.1073/pnas.1708274114.  
https://doi.org/10.1073/pnas.1708274114

The paper explains how preregistration can distinguish confirmatory from exploratory research, reduce outcome-dependent analytical flexibility and improve transparency. Preregistration does not make an invalid design valid, nor does it eliminate the need for transparent reporting and judgment.

**Engineering transfer:** preserve the exact protocol and analysis plan that existed before outcome exposure. Post-registration changes are append-only amendments, with timestamp, rationale, author, evidence already inspected, and explicit confirmatory/exploratory classification. Never rewrite the old protocol to make a post-hoc analysis appear preplanned.

**Limit:** preregistration is a transparency and bias-control practice, not a guarantee of methodological quality or truth.

## 4. Source 3 — de Kleer (1986): An assumption-based TMS

Johan de Kleer. **An assumption-based TMS.** *Artificial Intelligence*, 28(2), 127–162 (1986). DOI: 10.1016/0004-3702(86)90080-9.  
https://www.sciencedirect.com/science/article/pii/0004370286900809

The paper presents assumption-based truth maintenance, where conclusions are associated with sets of assumptions. It describes maintaining multiple potential solutions and working with inconsistent information by preserving alternative assumption contexts.

**Engineering transfer:** a research episode should preserve not only its currently preferred hypothesis, but also the assumptions under which each hypothesis and derived conclusion holds. Recovery must not merge incompatible assumption contexts or discard a branch merely because another branch was active at interruption. A change to an assumption should invalidate or re-evaluate only dependent conclusions under their canonical owner rules.

**Limit:** ATMS is a formal knowledge-representation mechanism; it does not determine empirical truth, evidence quality or scientific significance by itself.

## 5. Source 4 — Shapiro (1998): Belief Revision and Truth Maintenance Systems

Stuart C. Shapiro. **Belief Revision and Truth Maintenance Systems: An Overview and a Proposal.** CSE Technical Report 98-10, University at Buffalo (1998).  
https://cse.buffalo.edu/faculty/shapiro/Papers/br-overview.pdf

The report surveys belief revision and truth maintenance, describing knowledge bases with assertions and inference methods and the role of justifications/foundations in maintaining derived assertions as underlying information changes.

**Engineering transfer:** preserve justification links, dependency foundations and the distinction between an assertion, its evidence, assumptions and derived consequences. A recovered research episode cannot simply reload a list of claims; it must verify the supporting dependency graph and identify which conclusions depend on incomplete or changed premises.

**Limit:** the report is an overview/proposal, not a validated implementation specification for IThink.

## 6. Source 5 — International consensus on core reproducibility items in research (2026)

**An international consensus on core reproducibility items in research.** *PLOS Biology* (2026).  
https://journals.plos.org/plosbiology/article?id=10.1371/journal.pbio.3003726

The consensus identifies planning, research questions and hypotheses, rationale/prior evidence, study design, standardized procedures, data management, analysis plans, software, data dictionaries, and transparent reporting as core reproducibility considerations. It notes that consensus on preregistration varies across research types, including exploratory vs confirmatory work.

**Engineering transfer:** an inquiry checkpoint should include the question, objective, rationale, prior evidence, design, data-management plan, analysis plan, software/environment and the exploratory/confirmatory status. Do not force preregistration where it is unsuitable; preserve the reason and the alternative governance method.

**Limit:** consensus items guide transparency and reproducibility; they do not prescribe a single workflow for all scientific disciplines.

## 7. Source 6 — Psychological Science / APS: Preregistration and deviations

Association for Psychological Science. **Psychological Science Submission Guidelines — Preregistration.**  
https://www.psychologicalscience.org/publications/psychological_science/ps-submissions

The guidance states that preregistration declares aims/hypotheses, methods and analyses before outcomes are known; it also explicitly recognizes that deviations may be necessary and recommends documenting them rather than concealing them.

**Engineering transfer:** a protocol is not an immutable prison against justified adaptation. It is an immutable historical record. A change creates a new amendment or exploratory analysis record; it does not overwrite the original. The audit must record when outcome data had been seen before a deviation was proposed.

**Limit:** journal policy is not a universal scientific standard and may not apply to every research domain.

## 8. Synthesis: twelve distinctions

1. **Research episode continuation ≠ independent replication.** A continuation retains run identity and execution lineage; replication creates a new run.
2. **Research question ≠ hypothesis.** One question may have several competing hypotheses and multiple testable subquestions.
3. **Hypothesis version ≠ hypothesis status.** Content revisions and lifecycle transitions are distinct events.
4. **Assumption context ≠ globally accepted fact.** Conclusions remain conditional on their assumption sets.
5. **Evidence observed ≠ evidence processed ≠ evidence interpreted.** The recovery checkpoint must preserve each frontier separately.
6. **Preregistration ≠ design correctness.** A frozen protocol can still be flawed.
7. **Protocol amendment ≠ historical protocol rewrite.** The original remains immutable; the amendment records rationale and prior data exposure.
8. **Confirmatory ≠ exploratory.** Both are valuable, but their inferential claims differ.
9. **Tool timeout ≠ experiment not executed.** Inspect the canonical execution state before considering retry.
10. **Partial result ≠ negative result.** Missing, censored, interrupted and invalid observations remain distinct.
11. **Computational reproducibility ≠ scientific replicability.** They require different evidence and run identities.
12. **Research re-entry readiness ≠ permission to execute.** Safety, ethics, operator and instrument authorization remain with canonical owners.

## 9. Engineering transfer to AL-363

AL-363 audits:
- stable ResearchEpisode identity and version lineage;
- research question, objectives, scope, subquestions and unresolved parts;
- competing hypothesis IDs/versions, assumption contexts and dependency foundations;
- evidence inventory with acquired/persisted/ingested/processed/reviewed frontiers;
- AL-130 CognitiveTrace and deterministic replay boundaries;
- AL-131 KnowledgeClaim, EvidenceItem, ContradictionCase and KnowledgeRevision dependencies;
- AL-137 inquiry lifecycle, hypothesis versions, preregistration and scientific report lineage;
- AL-040 experiment design, execution identifiers, idempotency, checkpoint and stop-state evidence;
- AL-272-39 immutable protocol, amendments, outcome exposure, analysis plan and deviation log;
- AL-231 competing-hypothesis evidence matrix and coding completeness;
- persistent hypothesis/evidence memory records and append-only event history;
- partial, late, censored, failed, invalid and not-yet-observed results;
- pending analyses, open questions, untested falsifiers and unresolved contradictions;
- current environment/model/data/schema compatibility;
- safe next-step readiness and canonical owner approvals.

AL-363 does not manage hypotheses, generate research questions, design experiments, run tools, resume experiments, score evidence, update beliefs or authorize interventions. It audits canonical owner evidence.

## 10. Existing owner reuse

- AL-040 — adaptive exploration, experiment design, hypothesis discrimination, execution idempotency, checkpoint/resume and safe interruption.
- AL-130 — CognitiveTrace, provenance, execution manifests and deterministic replay.
- AL-131 — epistemic self-audit, claims/evidence/dependencies and governed belief revision.
- AL-137 — scientific discovery, research questions, hypothesis generation, preregistration, experiment and theory lifecycle.
- AL-231 — competing hypothesis assessment and evidence matrix.
- AL-272-39 — scientific inquiry, immutable protocol, amendments, confirmatory/exploratory distinction and result interpretation.
- AL-360 — recovered cognitive state and operational re-entry.
- AL-361 — observation source epochs, event-time and evidence frontiers.
- AL-362 — historical forecast evaluation and prospective forecast reuse.
- ALG-LOGIC-004 / Persistent Hypothesis and Evidence Memory — immutable hypothesis versions, atomic evidence, evidence links, matrix snapshots and append-only events.

AL-363 is a post-recovery cross-owner assurance profile, not a second research workflow, hypothesis ledger, experiment runner, evidence store or protocol manager.

## 11. Evidence boundary

The cited sources support provenance-preserving research records, distinctions between reproducibility and replication, preregistration/deviation transparency, and assumption-based maintenance of alternative conclusions. The cross-owner recovery audit is an engineering proposal. It requires owner review, pinned schemas, fixtures and independent validation.

No IThink runtime tests, experiments, biological experiments, benchmark runs or independent validation were performed for this research synthesis.
