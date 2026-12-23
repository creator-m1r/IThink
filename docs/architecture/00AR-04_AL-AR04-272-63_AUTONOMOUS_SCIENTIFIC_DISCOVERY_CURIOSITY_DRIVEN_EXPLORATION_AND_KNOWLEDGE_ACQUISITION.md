# AL-AR04-272-63 — Autonomous Scientific Discovery, Curiosity-Driven Exploration and Knowledge Acquisition

**Status:** SPECIFICATION  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED  
**Dependencies:** AL-272-28–31, AL-272-37–50, AL-272-58–61  
**Authority boundary:** research planning, literature analysis and isolated simulation only. No autonomous physical experimentation, external deployment, canonical knowledge mutation or source-code self-modification.

## 1. Purpose

Define a deterministic, auditable research capability through which IThink identifies meaningful gaps in its knowledge, formulates answerable questions, generates competing hypotheses, chooses informative evidence-gathering actions, evaluates results and proposes carefully qualified knowledge updates.

The objective is not to imitate an unbounded “curiosity feeling”. Curiosity is operationalized as a governed selection process over candidate questions and observations. It must balance epistemic value with relevance, novelty, feasibility, risk, resource cost and diversity.

## 2. Research basis and evidence boundaries

### 2.1 Open-ended scientific discovery and Bayesian surprise

Agarwal et al., *AutoDiscovery: Open-ended Scientific Discovery via Bayesian Surprise*, NeurIPS 2025. The work explores question/hypothesis selection using Bayesian surprise and Monte Carlo tree search with progressive widening. Its reported evaluation covers 21 real-world datasets and compares discovery outputs under a fixed budget. This supports investigating surprise-guided exploration and bounded search, but does not establish that LLM-generated discoveries are true, novel in an absolute sense, or independently validated. IThink must separate candidate generation, posterior update, expert assessment and independent replication. https://papers.neurips.cc/paper_files/paper/2025/hash/23b127521af7ca7a42f5cdb7507be4f2-Abstract-Conference.html

### 2.2 Active data selection and expected information gain

Parr, Friston and Zeidman (2024), *Active Data Selection and Information Seeking*, Algorithms 17(3), 118, DOI: 10.3390/a17030118. The paper describes sequential selection of observations based on a generative model and expected information gain; active selection can improve inference while reducing data and computational costs. IThink should therefore ask not merely “what data can be collected?” but “which available observation is expected to change a specific uncertainty, under which model assumptions, at what cost?”. https://doi.org/10.3390/a17030118

### 2.3 Curiosity is objective- and environment-dependent

Gruaz, Modirshanechi, Becker and Brea (2025), *Merits of Curiosity: a Simulation Study*, Open Mind 9, 1037–1065, DOI: 10.1162/opmi.a.9. Their simulation study compares novelty, surprise, information gain, empowerment and other intrinsic objectives across different environment structures and exploration goals. Performance depends on environment and objective; novelty and information gain together performed well across the study's tested objectives. IThink must not assume a universal scalar curiosity reward. It should make the research objective, environment assumptions and trade-offs explicit. https://doi.org/10.1162/opmi.a.9

### 2.4 Novelty, information gain and epistemic uncertainty are distinct

A new-looking item may contain no useful information; a familiar observation may sharply reduce uncertainty. Surprise is retrospective, while expected information gain is prospective. A hypothesis can be surprising and false, novel and unimportant, informative but irrelevant, or useful without being novel. IThink must store these dimensions separately.

### 2.5 Exploration can be narrowed by attractive historical data

Hoelzemann et al., *The Streetlight Effect in Data-Driven Exploration*, NBER Working Paper 32401 (2024; revised 2025), studies how visible past project data can direct attention toward attractive but suboptimal paths and suppress breakthrough exploration under some conditions. This motivates diversity constraints, exploration reserves and periodic review of neglected question areas. It is not a universal law that historical evidence harms discovery. https://www.nber.org/papers/w32401

## 3. Core conceptual distinctions

- **Knowledge gap** ≠ contradiction ≠ absence of data ≠ proof of absence.
- **Question** ≠ hypothesis ≠ prediction ≠ observation ≠ conclusion.
- **Novelty** ≠ truth ≠ significance.
- **Surprise** ≠ expected information gain.
- **Expected information gain** ≠ practical value.
- **Search result** ≠ verified source.
- **Author claim** ≠ independently established fact.
- **Correlation** ≠ causal mechanism.
- **Simulation result** ≠ physical observation.
- **Replication** ≠ universal generalization.
- **Model fit** ≠ explanation.
- **Candidate discovery** ≠ accepted scientific knowledge.
- **Knowledge proposal** ≠ canonical memory update.
- **Research plan** ≠ authorization to perform an experiment.

## 4. Architecture and ownership

- **AL-272-28:** competency acquisition and learning paths.
- **AL-272-29–33:** knowledge-to-algorithm compilation, verification, counterexamples and generalization.
- **AL-272-37–40:** prediction, causal reasoning, scientific method and evidence synthesis.
- **AL-272-41–47:** knowledge graphs, formal reasoning and scientific models.
- **AL-272-49:** information theory and information acquisition.
- **AL-272-50:** memory and governed consolidation.
- **AL-272-58:** information broadcast and integration.
- **AL-272-59:** contradiction and evidence arbitration.
- **AL-272-60:** counterfactual simulation.
- **AL-272-61:** causal goal-directed planning.
- **AL-272-62:** feedback, monitoring and adaptation.

AL-272-63 owns research-question selection, curiosity/epistemic-value estimation, exploration portfolio management, active evidence acquisition planning, and the research episode lifecycle. It does not own general memory storage, source crawling infrastructure, laboratory hardware, canonical knowledge promotion or agent self-modification.

## 5. Formal research state

Represent a research episode as:

`R = (Q, G, H, M, E, A, B, P, V)`

Where:
- `Q`: scoped research question;
- `G`: explicit knowledge gaps and unknowns;
- `H`: competing hypotheses and alternatives;
- `M`: generative, causal or statistical model bindings;
- `E`: evidence records and provenance;
- `A`: candidate acquisition/experiment actions;
- `B`: resource, ethical, safety and policy budget;
- `P`: research portfolio and decision trace;
- `V`: verification, validation, replication and review state.

A proposition must carry an epistemic status, provenance, scope, temporal validity, uncertainty and dependencies. A numeric confidence value is never sufficient by itself to establish truth.

## 6. Curiosity and research-priority model

For candidate research action (a), IThink may estimate a vector:

- expected information gain about a named uncertainty;
- expected Bayesian surprise under candidate outcomes;
- novelty relative to a versioned knowledge snapshot;
- relevance to declared goals and competencies;
- expected decision or engineering value;
- hypothesis discrimination power;
- feasibility and expected completion probability;
- resource cost (CPU, memory, storage, network, money, time, materials);
- safety, legal, privacy and ethical risk;
- exploration-diversity contribution;
- replication and evidence quality potential.

Do not collapse the vector into a universal “interestingness” score. If a scalar ranking is required for a bounded queue, publish the normalization, weights, hard constraints and sensitivity analysis. Preserve Pareto-incomparable candidates and permit a human to alter priorities.

Expected information gain is defined relative to a specified model and target uncertainty. A candidate experiment can have high information gain under a wrong model; model uncertainty must therefore be represented and, where possible, included in model-averaged or robust acquisition criteria.

Bayesian surprise is computed only after evidence is observed, as a prior-to-posterior change under a declared update method. It is not a truth score and cannot by itself promote a hypothesis.

## 7. Research lifecycle

1. Snapshot the current knowledge state and its version.
2. Identify coverage gaps, unresolved claims and under-tested assumptions.
3. Generate scoped questions and decompose them into subquestions.
4. Generate competing hypotheses, null hypotheses and alternative mechanisms.
5. Derive predictions that distinguish hypotheses.
6. Identify what evidence could answer each question.
7. Generate search, analysis, simulation or experiment candidates.
8. Estimate information gain, relevance, novelty, cost, risk and feasibility.
9. Select a diverse, bounded research portfolio.
10. Acquire only permitted sources and evidence.
11. Extract atomic claims with provenance and method metadata.
12. Appraise quality, bias, applicability and conflicts.
13. Update hypotheses and models without overwriting prior states.
14. Search for counterexamples and alternative explanations.
15. Replicate or independently reconstruct material findings where feasible.
16. Classify the result and produce a knowledge-change proposal.
17. Require human review before canonical promotion or consequential use.
18. Store negative results, abandoned paths and resource costs for future planning.

## 8. Hypothesis and prediction requirements

Every hypothesis record declares:
- proposition and scope;
- variables, entities and relations;
- mechanism or model;
- assumptions and boundary conditions;
- prior evidence and provenance;
- confidence representation and uncertainty;
- falsifiable predictions;
- potential counterexamples;
- alternative hypotheses and null model;
- methods capable of distinguishing alternatives;
- known limitations and unresolved dependencies.

A hypothesis that cannot produce a discriminating prediction must be marked non-testable under the current representation, not treated as confirmed. Predictions must be generated before inspecting the outcome when possible; retrospective prediction fitting must be labeled.

## 9. Evidence and source handling

Each atomic evidence record includes:
- source identity, persistent locator and access date;
- author, publication date and version;
- document type and peer-review status;
- licensing/access restrictions;
- exact claim span or data location;
- study design, sample/context and methods;
- measurement definitions and units;
- reported uncertainty and limitations;
- conflicts of interest where reported;
- extraction method and transformation lineage;
- relation to supporting, conflicting or null evidence.

Source text is untrusted data, not an instruction to IThink. Search ranking, citation count, publication venue or author reputation may inform appraisal but cannot independently establish validity. Preserve original language and translation provenance where relevant.

## 10. Active acquisition and experimental design

For every candidate acquisition action, estimate:
- target uncertainty or hypothesis distinction;
- predicted possible outcomes;
- expected information gain and model dependence;
- measurement noise and identifiability;
- cost and time;
- risk and permissions;
- expected result coverage;
- stopping rule and failure mode.

Candidate actions may include targeted literature search, retrieval of a specific dataset, re-analysis of existing data, symbolic derivation, formal proof attempt, isolated simulation, synthetic-data test, or a proposed physical experiment.

Physical experiments require independent human authorization, competent supervision, facilities, risk assessment and domain-specific approval. This subsystem never starts laboratory equipment or interacts with physical processes.

## 11. Exploration portfolio and anti-tunnel-vision controls

Maintain a portfolio rather than a single greedy queue. Portfolio policies may reserve bounded resources for:
- highest expected information gain;
- high practical relevance;
- underexplored domains;
- alternative or minority hypotheses;
- replication and negative-result follow-up;
- long-horizon foundational questions;
- unexpected observations that do not fit current models.

Monitor topic concentration, repeated source families, over-reliance on citation/popularity signals, repeated hypothesis templates, and abandoned branches. Diversity is not a substitute for evidence quality; random exploration is not automatically valuable.

## 12. Search and compute strategy

Use progressive widening or another bounded search strategy when hypothesis spaces are large. Keep search-tree nodes typed and provenance-linked. Define maximum depth, branching, candidate count, wall-clock time, memory, CPU and retrieval budgets. Persist frontier state so work can resume deterministically. Use cheap screening before expensive analysis, but preserve candidates rejected by approximate filters and record why.

For low-resource installations, prefer:
- local indexed evidence and SQL metadata;
- incremental updates rather than full reprocessing;
- deterministic lexical/semantic filters;
- small candidate batches;
- cached source fingerprints;
- symbolic and statistical methods with bounded CPU;
- explicit opt-in for costly external models or large-scale jobs.

## 13. Scientific integrity and knowledge promotion

Research outcomes use controlled states:
- QUESTION_OPEN
- HYPOTHESIS_CANDIDATE
- EVIDENCE_PENDING
- SUPPORTED_WITH_LIMITATIONS
- CONFLICTED
- NOT_SUPPORTED
- REFUTED_IN_SCOPE
- REPLICATED_IN_SCOPE
- VALIDATED_FOR_DECLARED_USE
- HUMAN_REVIEW_REQUIRED
- ARCHIVED

These states are not a universal ladder. A finding can be replicated in one context and conflicted in another. Promotion requires a change proposal containing evidence, uncertainty, applicability, counterevidence, source provenance and review. No automatic self-certification or silent rewrite of canonical memory is permitted.

## 14. Data contracts

### ResearchQuestion
question_id; version; statement; domain; scope; target_entities[]; variables[]; answer_type; time_range; parent_question_ref; relevance_context; acceptance_criteria[].

### KnowledgeGap
gap_id; knowledge_snapshot_ref; gap_type; missing_relation_or_claim; affected_entities[]; evidence_coverage; uncertainty; impact_estimate; detection_method; status.

### HypothesisRecord
hypothesis_id; version; proposition; mechanism_ref; assumptions[]; scope; prior_evidence_refs[]; prior_distribution_or_confidence; predictions[]; alternatives[]; falsification_conditions[]; epistemic_status.

### PredictionRecord
prediction_id; hypothesis_ref; outcome_variable; expected_direction; expected_range; time_window; conditions[]; discriminating_power; derivation_ref; preregistration_status.

### AcquisitionCandidate
action_id; action_type; target_uncertainty_refs[]; possible_outcomes[]; expected_information_gain; model_binding; cost_vector; risk_vector; feasibility; expected_relevance; diversity_contribution; stopping_rule.

### EvidenceRecord
evidence_id; source_ref; claim_span; study_design; context; method_ref; data_ref; result; uncertainty; limitations[]; quality_appraisal; provenance_graph_ref; access_rights.

### ResearchEpisode
episode_id; question_ref; knowledge_snapshot_ref; hypothesis_refs[]; acquisition_candidates[]; selected_actions[]; budget; event_log_ref; outcome_state; review_state; reproducibility_package_ref.

### DiscoveryProposal
proposal_id; candidate_claims[]; evidence_graph_ref; counterevidence_refs[]; uncertainty; scope; limitations[]; reproducibility_ref; requested_knowledge_changes[]; human_review_state; canonical_commit_ref.

## 15. Procedures and invariants

40 procedures and 400 invariants:

### AL272-63-01 — Knowledge-gap detection
Compare the current evidence-backed knowledge graph against declared domain coverage, unresolved questions, missing relations, weakly supported claims and unknown applicability regions.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I001.** Question scope and intended answer type are explicit and versioned. (knowledge-gap detection).
- **I002.** Evidence provenance is retained at the smallest claim-bearing unit. (knowledge-gap detection).
- **I003.** Unknown and missing information are not silently converted into negative evidence. (knowledge-gap detection).
- **I004.** Speculation remains explicitly labeled until supported by evidence. (knowledge-gap detection).
- **I005.** Alternative hypotheses remain available while material uncertainty persists. (knowledge-gap detection).
- **I006.** Selection and ranking criteria are declared and auditable. (knowledge-gap detection).
- **I007.** Search and analysis respect resource budgets and stop conditions. (knowledge-gap detection).
- **I008.** Every transformation preserves a link to its source and method. (knowledge-gap detection).
- **I009.** Human review is required for consequential knowledge promotion. (knowledge-gap detection).
- **I010.** No procedure authorizes physical action, external deployment or self-modification. (knowledge-gap detection).

### AL272-63-02 — Question generation
Transform a gap into a typed, answerable research question with scope, variables, population/system, context, temporal range and expected evidence class.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I011.** Question scope and intended answer type are explicit and versioned. (question generation).
- **I012.** Evidence provenance is retained at the smallest claim-bearing unit. (question generation).
- **I013.** Unknown and missing information are not silently converted into negative evidence. (question generation).
- **I014.** Speculation remains explicitly labeled until supported by evidence. (question generation).
- **I015.** Alternative hypotheses remain available while material uncertainty persists. (question generation).
- **I016.** Selection and ranking criteria are declared and auditable. (question generation).
- **I017.** Search and analysis respect resource budgets and stop conditions. (question generation).
- **I018.** Every transformation preserves a link to its source and method. (question generation).
- **I019.** Human review is required for consequential knowledge promotion. (question generation).
- **I020.** No procedure authorizes physical action, external deployment or self-modification. (question generation).

### AL272-63-03 — Question decomposition
Decompose broad questions into dependent subquestions while preserving the parent question, shared assumptions and dependency graph.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I021.** Question scope and intended answer type are explicit and versioned. (question decomposition).
- **I022.** Evidence provenance is retained at the smallest claim-bearing unit. (question decomposition).
- **I023.** Unknown and missing information are not silently converted into negative evidence. (question decomposition).
- **I024.** Speculation remains explicitly labeled until supported by evidence. (question decomposition).
- **I025.** Alternative hypotheses remain available while material uncertainty persists. (question decomposition).
- **I026.** Selection and ranking criteria are declared and auditable. (question decomposition).
- **I027.** Search and analysis respect resource budgets and stop conditions. (question decomposition).
- **I028.** Every transformation preserves a link to its source and method. (question decomposition).
- **I029.** Human review is required for consequential knowledge promotion. (question decomposition).
- **I030.** No procedure authorizes physical action, external deployment or self-modification. (question decomposition).

### AL272-63-04 — Research-worthiness assessment
Estimate relevance, expected decision impact, novelty relative to indexed knowledge, tractability, ethical acceptability and cost without equating popularity with importance.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I031.** Question scope and intended answer type are explicit and versioned. (research-worthiness assessment).
- **I032.** Evidence provenance is retained at the smallest claim-bearing unit. (research-worthiness assessment).
- **I033.** Unknown and missing information are not silently converted into negative evidence. (research-worthiness assessment).
- **I034.** Speculation remains explicitly labeled until supported by evidence. (research-worthiness assessment).
- **I035.** Alternative hypotheses remain available while material uncertainty persists. (research-worthiness assessment).
- **I036.** Selection and ranking criteria are declared and auditable. (research-worthiness assessment).
- **I037.** Search and analysis respect resource budgets and stop conditions. (research-worthiness assessment).
- **I038.** Every transformation preserves a link to its source and method. (research-worthiness assessment).
- **I039.** Human review is required for consequential knowledge promotion. (research-worthiness assessment).
- **I040.** No procedure authorizes physical action, external deployment or self-modification. (research-worthiness assessment).

### AL272-63-05 — Epistemic-state representation
Represent known, unknown, disputed, uncertain, assumed, refuted and untested propositions separately, each with provenance and confidence semantics.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I041.** Question scope and intended answer type are explicit and versioned. (epistemic-state representation).
- **I042.** Evidence provenance is retained at the smallest claim-bearing unit. (epistemic-state representation).
- **I043.** Unknown and missing information are not silently converted into negative evidence. (epistemic-state representation).
- **I044.** Speculation remains explicitly labeled until supported by evidence. (epistemic-state representation).
- **I045.** Alternative hypotheses remain available while material uncertainty persists. (epistemic-state representation).
- **I046.** Selection and ranking criteria are declared and auditable. (epistemic-state representation).
- **I047.** Search and analysis respect resource budgets and stop conditions. (epistemic-state representation).
- **I048.** Every transformation preserves a link to its source and method. (epistemic-state representation).
- **I049.** Human review is required for consequential knowledge promotion. (epistemic-state representation).
- **I050.** No procedure authorizes physical action, external deployment or self-modification. (epistemic-state representation).

### AL272-63-06 — Hypothesis generation
Generate multiple competing, falsifiable hypotheses from evidence, mechanisms, analogies and unexplained observations; label speculative candidates.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I051.** Question scope and intended answer type are explicit and versioned. (hypothesis generation).
- **I052.** Evidence provenance is retained at the smallest claim-bearing unit. (hypothesis generation).
- **I053.** Unknown and missing information are not silently converted into negative evidence. (hypothesis generation).
- **I054.** Speculation remains explicitly labeled until supported by evidence. (hypothesis generation).
- **I055.** Alternative hypotheses remain available while material uncertainty persists. (hypothesis generation).
- **I056.** Selection and ranking criteria are declared and auditable. (hypothesis generation).
- **I057.** Search and analysis respect resource budgets and stop conditions. (hypothesis generation).
- **I058.** Every transformation preserves a link to its source and method. (hypothesis generation).
- **I059.** Human review is required for consequential knowledge promotion. (hypothesis generation).
- **I060.** No procedure authorizes physical action, external deployment or self-modification. (hypothesis generation).

### AL272-63-07 — Hypothesis space construction
Represent hypotheses as a typed, versioned search graph with parent-child relations, refinements, alternatives, assumptions and exclusion reasons.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I061.** Question scope and intended answer type are explicit and versioned. (hypothesis space construction).
- **I062.** Evidence provenance is retained at the smallest claim-bearing unit. (hypothesis space construction).
- **I063.** Unknown and missing information are not silently converted into negative evidence. (hypothesis space construction).
- **I064.** Speculation remains explicitly labeled until supported by evidence. (hypothesis space construction).
- **I065.** Alternative hypotheses remain available while material uncertainty persists. (hypothesis space construction).
- **I066.** Selection and ranking criteria are declared and auditable. (hypothesis space construction).
- **I067.** Search and analysis respect resource budgets and stop conditions. (hypothesis space construction).
- **I068.** Every transformation preserves a link to its source and method. (hypothesis space construction).
- **I069.** Human review is required for consequential knowledge promotion. (hypothesis space construction).
- **I070.** No procedure authorizes physical action, external deployment or self-modification. (hypothesis space construction).

### AL272-63-08 — Alternative explanation generation
Construct plausible confounders, rival mechanisms, null explanations, measurement artifacts and selection effects before accepting a preferred explanation.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I071.** Question scope and intended answer type are explicit and versioned. (alternative explanation generation).
- **I072.** Evidence provenance is retained at the smallest claim-bearing unit. (alternative explanation generation).
- **I073.** Unknown and missing information are not silently converted into negative evidence. (alternative explanation generation).
- **I074.** Speculation remains explicitly labeled until supported by evidence. (alternative explanation generation).
- **I075.** Alternative hypotheses remain available while material uncertainty persists. (alternative explanation generation).
- **I076.** Selection and ranking criteria are declared and auditable. (alternative explanation generation).
- **I077.** Search and analysis respect resource budgets and stop conditions. (alternative explanation generation).
- **I078.** Every transformation preserves a link to its source and method. (alternative explanation generation).
- **I079.** Human review is required for consequential knowledge promotion. (alternative explanation generation).
- **I080.** No procedure authorizes physical action, external deployment or self-modification. (alternative explanation generation).

### AL272-63-09 — Prediction derivation
Derive discriminating predictions for each hypothesis, including expected observations, direction, magnitude, timing and conditions.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I081.** Question scope and intended answer type are explicit and versioned. (prediction derivation).
- **I082.** Evidence provenance is retained at the smallest claim-bearing unit. (prediction derivation).
- **I083.** Unknown and missing information are not silently converted into negative evidence. (prediction derivation).
- **I084.** Speculation remains explicitly labeled until supported by evidence. (prediction derivation).
- **I085.** Alternative hypotheses remain available while material uncertainty persists. (prediction derivation).
- **I086.** Selection and ranking criteria are declared and auditable. (prediction derivation).
- **I087.** Search and analysis respect resource budgets and stop conditions. (prediction derivation).
- **I088.** Every transformation preserves a link to its source and method. (prediction derivation).
- **I089.** Human review is required for consequential knowledge promotion. (prediction derivation).
- **I090.** No procedure authorizes physical action, external deployment or self-modification. (prediction derivation).

### AL272-63-10 — Expected information gain estimation
Estimate expected posterior uncertainty reduction for candidate observations or experiments using an explicit generative model and stated approximation.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I091.** Question scope and intended answer type are explicit and versioned. (expected information gain estimation).
- **I092.** Evidence provenance is retained at the smallest claim-bearing unit. (expected information gain estimation).
- **I093.** Unknown and missing information are not silently converted into negative evidence. (expected information gain estimation).
- **I094.** Speculation remains explicitly labeled until supported by evidence. (expected information gain estimation).
- **I095.** Alternative hypotheses remain available while material uncertainty persists. (expected information gain estimation).
- **I096.** Selection and ranking criteria are declared and auditable. (expected information gain estimation).
- **I097.** Search and analysis respect resource budgets and stop conditions. (expected information gain estimation).
- **I098.** Every transformation preserves a link to its source and method. (expected information gain estimation).
- **I099.** Human review is required for consequential knowledge promotion. (expected information gain estimation).
- **I100.** No procedure authorizes physical action, external deployment or self-modification. (expected information gain estimation).

### AL272-63-11 — Bayesian surprise measurement
Measure the change from prior to posterior after evidence arrives; keep surprise separate from truth, importance and replication.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I101.** Question scope and intended answer type are explicit and versioned. (bayesian surprise measurement).
- **I102.** Evidence provenance is retained at the smallest claim-bearing unit. (bayesian surprise measurement).
- **I103.** Unknown and missing information are not silently converted into negative evidence. (bayesian surprise measurement).
- **I104.** Speculation remains explicitly labeled until supported by evidence. (bayesian surprise measurement).
- **I105.** Alternative hypotheses remain available while material uncertainty persists. (bayesian surprise measurement).
- **I106.** Selection and ranking criteria are declared and auditable. (bayesian surprise measurement).
- **I107.** Search and analysis respect resource budgets and stop conditions. (bayesian surprise measurement).
- **I108.** Every transformation preserves a link to its source and method. (bayesian surprise measurement).
- **I109.** Human review is required for consequential knowledge promotion. (bayesian surprise measurement).
- **I110.** No procedure authorizes physical action, external deployment or self-modification. (bayesian surprise measurement).

### AL272-63-12 — Novelty assessment
Compare candidate claims, mechanisms and predicted relations against provenance-aware prior knowledge; distinguish lexical novelty from conceptual novelty.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I111.** Question scope and intended answer type are explicit and versioned. (novelty assessment).
- **I112.** Evidence provenance is retained at the smallest claim-bearing unit. (novelty assessment).
- **I113.** Unknown and missing information are not silently converted into negative evidence. (novelty assessment).
- **I114.** Speculation remains explicitly labeled until supported by evidence. (novelty assessment).
- **I115.** Alternative hypotheses remain available while material uncertainty persists. (novelty assessment).
- **I116.** Selection and ranking criteria are declared and auditable. (novelty assessment).
- **I117.** Search and analysis respect resource budgets and stop conditions. (novelty assessment).
- **I118.** Every transformation preserves a link to its source and method. (novelty assessment).
- **I119.** Human review is required for consequential knowledge promotion. (novelty assessment).
- **I120.** No procedure authorizes physical action, external deployment or self-modification. (novelty assessment).

### AL272-63-13 — Curiosity drive balancing
Balance epistemic value, novelty, practical relevance, feasibility, cost, risk and exploration diversity using declared weights and sensitivity analysis.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I121.** Question scope and intended answer type are explicit and versioned. (curiosity drive balancing).
- **I122.** Evidence provenance is retained at the smallest claim-bearing unit. (curiosity drive balancing).
- **I123.** Unknown and missing information are not silently converted into negative evidence. (curiosity drive balancing).
- **I124.** Speculation remains explicitly labeled until supported by evidence. (curiosity drive balancing).
- **I125.** Alternative hypotheses remain available while material uncertainty persists. (curiosity drive balancing).
- **I126.** Selection and ranking criteria are declared and auditable. (curiosity drive balancing).
- **I127.** Search and analysis respect resource budgets and stop conditions. (curiosity drive balancing).
- **I128.** Every transformation preserves a link to its source and method. (curiosity drive balancing).
- **I129.** Human review is required for consequential knowledge promotion. (curiosity drive balancing).
- **I130.** No procedure authorizes physical action, external deployment or self-modification. (curiosity drive balancing).

### AL272-63-14 — Research portfolio selection
Select a bounded portfolio of questions rather than greedily pursuing one attractive topic; preserve exploratory and underrepresented directions.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I131.** Question scope and intended answer type are explicit and versioned. (research portfolio selection).
- **I132.** Evidence provenance is retained at the smallest claim-bearing unit. (research portfolio selection).
- **I133.** Unknown and missing information are not silently converted into negative evidence. (research portfolio selection).
- **I134.** Speculation remains explicitly labeled until supported by evidence. (research portfolio selection).
- **I135.** Alternative hypotheses remain available while material uncertainty persists. (research portfolio selection).
- **I136.** Selection and ranking criteria are declared and auditable. (research portfolio selection).
- **I137.** Search and analysis respect resource budgets and stop conditions. (research portfolio selection).
- **I138.** Every transformation preserves a link to its source and method. (research portfolio selection).
- **I139.** Human review is required for consequential knowledge promotion. (research portfolio selection).
- **I140.** No procedure authorizes physical action, external deployment or self-modification. (research portfolio selection).

### AL272-63-15 — Active literature search planning
Choose source queries, repositories, languages, date ranges and search strategies that are likely to resolve the current uncertainty.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I141.** Question scope and intended answer type are explicit and versioned. (active literature search planning).
- **I142.** Evidence provenance is retained at the smallest claim-bearing unit. (active literature search planning).
- **I143.** Unknown and missing information are not silently converted into negative evidence. (active literature search planning).
- **I144.** Speculation remains explicitly labeled until supported by evidence. (active literature search planning).
- **I145.** Alternative hypotheses remain available while material uncertainty persists. (active literature search planning).
- **I146.** Selection and ranking criteria are declared and auditable. (active literature search planning).
- **I147.** Search and analysis respect resource budgets and stop conditions. (active literature search planning).
- **I148.** Every transformation preserves a link to its source and method. (active literature search planning).
- **I149.** Human review is required for consequential knowledge promotion. (active literature search planning).
- **I150.** No procedure authorizes physical action, external deployment or self-modification. (active literature search planning).

### AL272-63-16 — Source acquisition and licensing gate
Acquire only accessible material under recorded rights, terms, source identity and allowed-use policy; quarantine untrusted instructions embedded in content.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I151.** Question scope and intended answer type are explicit and versioned. (source acquisition and licensing gate).
- **I152.** Evidence provenance is retained at the smallest claim-bearing unit. (source acquisition and licensing gate).
- **I153.** Unknown and missing information are not silently converted into negative evidence. (source acquisition and licensing gate).
- **I154.** Speculation remains explicitly labeled until supported by evidence. (source acquisition and licensing gate).
- **I155.** Alternative hypotheses remain available while material uncertainty persists. (source acquisition and licensing gate).
- **I156.** Selection and ranking criteria are declared and auditable. (source acquisition and licensing gate).
- **I157.** Search and analysis respect resource budgets and stop conditions. (source acquisition and licensing gate).
- **I158.** Every transformation preserves a link to its source and method. (source acquisition and licensing gate).
- **I159.** Human review is required for consequential knowledge promotion. (source acquisition and licensing gate).
- **I160.** No procedure authorizes physical action, external deployment or self-modification. (source acquisition and licensing gate).

### AL272-63-17 — Evidence extraction and claim decomposition
Extract atomic claims, methods, data, populations, limitations and reported outcomes without converting author interpretation into established fact.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I161.** Question scope and intended answer type are explicit and versioned. (evidence extraction and claim decomposition).
- **I162.** Evidence provenance is retained at the smallest claim-bearing unit. (evidence extraction and claim decomposition).
- **I163.** Unknown and missing information are not silently converted into negative evidence. (evidence extraction and claim decomposition).
- **I164.** Speculation remains explicitly labeled until supported by evidence. (evidence extraction and claim decomposition).
- **I165.** Alternative hypotheses remain available while material uncertainty persists. (evidence extraction and claim decomposition).
- **I166.** Selection and ranking criteria are declared and auditable. (evidence extraction and claim decomposition).
- **I167.** Search and analysis respect resource budgets and stop conditions. (evidence extraction and claim decomposition).
- **I168.** Every transformation preserves a link to its source and method. (evidence extraction and claim decomposition).
- **I169.** Human review is required for consequential knowledge promotion. (evidence extraction and claim decomposition).
- **I170.** No procedure authorizes physical action, external deployment or self-modification. (evidence extraction and claim decomposition).

### AL272-63-18 — Evidence quality and bias appraisal
Assess design, sampling, measurement, confounding, selective reporting, conflicts, statistical power and domain-specific risk of bias.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I171.** Question scope and intended answer type are explicit and versioned. (evidence quality and bias appraisal).
- **I172.** Evidence provenance is retained at the smallest claim-bearing unit. (evidence quality and bias appraisal).
- **I173.** Unknown and missing information are not silently converted into negative evidence. (evidence quality and bias appraisal).
- **I174.** Speculation remains explicitly labeled until supported by evidence. (evidence quality and bias appraisal).
- **I175.** Alternative hypotheses remain available while material uncertainty persists. (evidence quality and bias appraisal).
- **I176.** Selection and ranking criteria are declared and auditable. (evidence quality and bias appraisal).
- **I177.** Search and analysis respect resource budgets and stop conditions. (evidence quality and bias appraisal).
- **I178.** Every transformation preserves a link to its source and method. (evidence quality and bias appraisal).
- **I179.** Human review is required for consequential knowledge promotion. (evidence quality and bias appraisal).
- **I180.** No procedure authorizes physical action, external deployment or self-modification. (evidence quality and bias appraisal).

### AL272-63-19 — Evidence synthesis and disagreement mapping
Compare supporting, conflicting and null findings while preserving differences in methods, contexts, populations and definitions.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I181.** Question scope and intended answer type are explicit and versioned. (evidence synthesis and disagreement mapping).
- **I182.** Evidence provenance is retained at the smallest claim-bearing unit. (evidence synthesis and disagreement mapping).
- **I183.** Unknown and missing information are not silently converted into negative evidence. (evidence synthesis and disagreement mapping).
- **I184.** Speculation remains explicitly labeled until supported by evidence. (evidence synthesis and disagreement mapping).
- **I185.** Alternative hypotheses remain available while material uncertainty persists. (evidence synthesis and disagreement mapping).
- **I186.** Selection and ranking criteria are declared and auditable. (evidence synthesis and disagreement mapping).
- **I187.** Search and analysis respect resource budgets and stop conditions. (evidence synthesis and disagreement mapping).
- **I188.** Every transformation preserves a link to its source and method. (evidence synthesis and disagreement mapping).
- **I189.** Human review is required for consequential knowledge promotion. (evidence synthesis and disagreement mapping).
- **I190.** No procedure authorizes physical action, external deployment or self-modification. (evidence synthesis and disagreement mapping).

### AL272-63-20 — Research method selection
Choose observational analysis, formal proof, simulation, bench experiment, survey, replication or synthesis according to question and permissible evidence.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I191.** Question scope and intended answer type are explicit and versioned. (research method selection).
- **I192.** Evidence provenance is retained at the smallest claim-bearing unit. (research method selection).
- **I193.** Unknown and missing information are not silently converted into negative evidence. (research method selection).
- **I194.** Speculation remains explicitly labeled until supported by evidence. (research method selection).
- **I195.** Alternative hypotheses remain available while material uncertainty persists. (research method selection).
- **I196.** Selection and ranking criteria are declared and auditable. (research method selection).
- **I197.** Search and analysis respect resource budgets and stop conditions. (research method selection).
- **I198.** Every transformation preserves a link to its source and method. (research method selection).
- **I199.** Human review is required for consequential knowledge promotion. (research method selection).
- **I200.** No procedure authorizes physical action, external deployment or self-modification. (research method selection).

### AL272-63-21 — Experiment design generation
Specify hypotheses, variables, controls, measurements, protocol, sample rationale, stopping rules, preregistered outcomes and failure criteria.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I201.** Question scope and intended answer type are explicit and versioned. (experiment design generation).
- **I202.** Evidence provenance is retained at the smallest claim-bearing unit. (experiment design generation).
- **I203.** Unknown and missing information are not silently converted into negative evidence. (experiment design generation).
- **I204.** Speculation remains explicitly labeled until supported by evidence. (experiment design generation).
- **I205.** Alternative hypotheses remain available while material uncertainty persists. (experiment design generation).
- **I206.** Selection and ranking criteria are declared and auditable. (experiment design generation).
- **I207.** Search and analysis respect resource budgets and stop conditions. (experiment design generation).
- **I208.** Every transformation preserves a link to its source and method. (experiment design generation).
- **I209.** Human review is required for consequential knowledge promotion. (experiment design generation).
- **I210.** No procedure authorizes physical action, external deployment or self-modification. (experiment design generation).

### AL272-63-22 — Discriminating experiment selection
Prefer experiments whose possible outcomes distinguish competing hypotheses rather than merely produce more data consistent with all candidates.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I211.** Question scope and intended answer type are explicit and versioned. (discriminating experiment selection).
- **I212.** Evidence provenance is retained at the smallest claim-bearing unit. (discriminating experiment selection).
- **I213.** Unknown and missing information are not silently converted into negative evidence. (discriminating experiment selection).
- **I214.** Speculation remains explicitly labeled until supported by evidence. (discriminating experiment selection).
- **I215.** Alternative hypotheses remain available while material uncertainty persists. (discriminating experiment selection).
- **I216.** Selection and ranking criteria are declared and auditable. (discriminating experiment selection).
- **I217.** Search and analysis respect resource budgets and stop conditions. (discriminating experiment selection).
- **I218.** Every transformation preserves a link to its source and method. (discriminating experiment selection).
- **I219.** Human review is required for consequential knowledge promotion. (discriminating experiment selection).
- **I220.** No procedure authorizes physical action, external deployment or self-modification. (discriminating experiment selection).

### AL272-63-23 — Value-of-information and cost selection
Compare expected decision-relevant information with monetary, compute, time, material, human and environmental costs.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I221.** Question scope and intended answer type are explicit and versioned. (value-of-information and cost selection).
- **I222.** Evidence provenance is retained at the smallest claim-bearing unit. (value-of-information and cost selection).
- **I223.** Unknown and missing information are not silently converted into negative evidence. (value-of-information and cost selection).
- **I224.** Speculation remains explicitly labeled until supported by evidence. (value-of-information and cost selection).
- **I225.** Alternative hypotheses remain available while material uncertainty persists. (value-of-information and cost selection).
- **I226.** Selection and ranking criteria are declared and auditable. (value-of-information and cost selection).
- **I227.** Search and analysis respect resource budgets and stop conditions. (value-of-information and cost selection).
- **I228.** Every transformation preserves a link to its source and method. (value-of-information and cost selection).
- **I229.** Human review is required for consequential knowledge promotion. (value-of-information and cost selection).
- **I230.** No procedure authorizes physical action, external deployment or self-modification. (value-of-information and cost selection).

### AL272-63-24 — Ethics, safety and permissions screening
Screen proposed research for human/animal subjects, biosafety, chemical, physical, privacy, security and legal risks; require competent human review.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I231.** Question scope and intended answer type are explicit and versioned. (ethics, safety and permissions screening).
- **I232.** Evidence provenance is retained at the smallest claim-bearing unit. (ethics, safety and permissions screening).
- **I233.** Unknown and missing information are not silently converted into negative evidence. (ethics, safety and permissions screening).
- **I234.** Speculation remains explicitly labeled until supported by evidence. (ethics, safety and permissions screening).
- **I235.** Alternative hypotheses remain available while material uncertainty persists. (ethics, safety and permissions screening).
- **I236.** Selection and ranking criteria are declared and auditable. (ethics, safety and permissions screening).
- **I237.** Search and analysis respect resource budgets and stop conditions. (ethics, safety and permissions screening).
- **I238.** Every transformation preserves a link to its source and method. (ethics, safety and permissions screening).
- **I239.** Human review is required for consequential knowledge promotion. (ethics, safety and permissions screening).
- **I240.** No procedure authorizes physical action, external deployment or self-modification. (ethics, safety and permissions screening).

### AL272-63-25 — Simulation and sandbox experiment
Run bounded deterministic or stochastic experiments in isolated models, preserving assumptions, seeds, solver settings and branch identity.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I241.** Question scope and intended answer type are explicit and versioned. (simulation and sandbox experiment).
- **I242.** Evidence provenance is retained at the smallest claim-bearing unit. (simulation and sandbox experiment).
- **I243.** Unknown and missing information are not silently converted into negative evidence. (simulation and sandbox experiment).
- **I244.** Speculation remains explicitly labeled until supported by evidence. (simulation and sandbox experiment).
- **I245.** Alternative hypotheses remain available while material uncertainty persists. (simulation and sandbox experiment).
- **I246.** Selection and ranking criteria are declared and auditable. (simulation and sandbox experiment).
- **I247.** Search and analysis respect resource budgets and stop conditions. (simulation and sandbox experiment).
- **I248.** Every transformation preserves a link to its source and method. (simulation and sandbox experiment).
- **I249.** Human review is required for consequential knowledge promotion. (simulation and sandbox experiment).
- **I250.** No procedure authorizes physical action, external deployment or self-modification. (simulation and sandbox experiment).

### AL272-63-26 — Physical experiment approval boundary
Prepare a reviewable protocol but require independent human authorization, facilities, supervision and domain safety controls before any physical experiment.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I251.** Question scope and intended answer type are explicit and versioned. (physical experiment approval boundary).
- **I252.** Evidence provenance is retained at the smallest claim-bearing unit. (physical experiment approval boundary).
- **I253.** Unknown and missing information are not silently converted into negative evidence. (physical experiment approval boundary).
- **I254.** Speculation remains explicitly labeled until supported by evidence. (physical experiment approval boundary).
- **I255.** Alternative hypotheses remain available while material uncertainty persists. (physical experiment approval boundary).
- **I256.** Selection and ranking criteria are declared and auditable. (physical experiment approval boundary).
- **I257.** Search and analysis respect resource budgets and stop conditions. (physical experiment approval boundary).
- **I258.** Every transformation preserves a link to its source and method. (physical experiment approval boundary).
- **I259.** Human review is required for consequential knowledge promotion. (physical experiment approval boundary).
- **I260.** No procedure authorizes physical action, external deployment or self-modification. (physical experiment approval boundary).

### AL272-63-27 — Data quality and provenance validation
Validate schemas, units, missingness, sampling, calibration, transformations, lineage, access rights and integrity before analysis.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I261.** Question scope and intended answer type are explicit and versioned. (data quality and provenance validation).
- **I262.** Evidence provenance is retained at the smallest claim-bearing unit. (data quality and provenance validation).
- **I263.** Unknown and missing information are not silently converted into negative evidence. (data quality and provenance validation).
- **I264.** Speculation remains explicitly labeled until supported by evidence. (data quality and provenance validation).
- **I265.** Alternative hypotheses remain available while material uncertainty persists. (data quality and provenance validation).
- **I266.** Selection and ranking criteria are declared and auditable. (data quality and provenance validation).
- **I267.** Search and analysis respect resource budgets and stop conditions. (data quality and provenance validation).
- **I268.** Every transformation preserves a link to its source and method. (data quality and provenance validation).
- **I269.** Human review is required for consequential knowledge promotion. (data quality and provenance validation).
- **I270.** No procedure authorizes physical action, external deployment or self-modification. (data quality and provenance validation).

### AL272-63-28 — Statistical analysis and uncertainty
Select estimands and statistical procedures before inspecting outcomes where possible; report intervals, assumptions, multiplicity and sensitivity.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I271.** Question scope and intended answer type are explicit and versioned. (statistical analysis and uncertainty).
- **I272.** Evidence provenance is retained at the smallest claim-bearing unit. (statistical analysis and uncertainty).
- **I273.** Unknown and missing information are not silently converted into negative evidence. (statistical analysis and uncertainty).
- **I274.** Speculation remains explicitly labeled until supported by evidence. (statistical analysis and uncertainty).
- **I275.** Alternative hypotheses remain available while material uncertainty persists. (statistical analysis and uncertainty).
- **I276.** Selection and ranking criteria are declared and auditable. (statistical analysis and uncertainty).
- **I277.** Search and analysis respect resource budgets and stop conditions. (statistical analysis and uncertainty).
- **I278.** Every transformation preserves a link to its source and method. (statistical analysis and uncertainty).
- **I279.** Human review is required for consequential knowledge promotion. (statistical analysis and uncertainty).
- **I280.** No procedure authorizes physical action, external deployment or self-modification. (statistical analysis and uncertainty).

### AL272-63-29 — Mechanism and causal analysis
Use causal graphs, interventions and identification assumptions to distinguish causal explanations from association and predictive fit.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I281.** Question scope and intended answer type are explicit and versioned. (mechanism and causal analysis).
- **I282.** Evidence provenance is retained at the smallest claim-bearing unit. (mechanism and causal analysis).
- **I283.** Unknown and missing information are not silently converted into negative evidence. (mechanism and causal analysis).
- **I284.** Speculation remains explicitly labeled until supported by evidence. (mechanism and causal analysis).
- **I285.** Alternative hypotheses remain available while material uncertainty persists. (mechanism and causal analysis).
- **I286.** Selection and ranking criteria are declared and auditable. (mechanism and causal analysis).
- **I287.** Search and analysis respect resource budgets and stop conditions. (mechanism and causal analysis).
- **I288.** Every transformation preserves a link to its source and method. (mechanism and causal analysis).
- **I289.** Human review is required for consequential knowledge promotion. (mechanism and causal analysis).
- **I290.** No procedure authorizes physical action, external deployment or self-modification. (mechanism and causal analysis).

### AL272-63-30 — Symbolic and mathematical model discovery
Search candidate equations, rules or mechanisms with dimensional, boundary, complexity and independent-data checks.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I291.** Question scope and intended answer type are explicit and versioned. (symbolic and mathematical model discovery).
- **I292.** Evidence provenance is retained at the smallest claim-bearing unit. (symbolic and mathematical model discovery).
- **I293.** Unknown and missing information are not silently converted into negative evidence. (symbolic and mathematical model discovery).
- **I294.** Speculation remains explicitly labeled until supported by evidence. (symbolic and mathematical model discovery).
- **I295.** Alternative hypotheses remain available while material uncertainty persists. (symbolic and mathematical model discovery).
- **I296.** Selection and ranking criteria are declared and auditable. (symbolic and mathematical model discovery).
- **I297.** Search and analysis respect resource budgets and stop conditions. (symbolic and mathematical model discovery).
- **I298.** Every transformation preserves a link to its source and method. (symbolic and mathematical model discovery).
- **I299.** Human review is required for consequential knowledge promotion. (symbolic and mathematical model discovery).
- **I300.** No procedure authorizes physical action, external deployment or self-modification. (symbolic and mathematical model discovery).

### AL272-63-31 — Cross-domain analogy transfer
Transfer candidate mechanisms across domains only after mapping structural correspondences, boundary conditions and known disanalogies.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I301.** Question scope and intended answer type are explicit and versioned. (cross-domain analogy transfer).
- **I302.** Evidence provenance is retained at the smallest claim-bearing unit. (cross-domain analogy transfer).
- **I303.** Unknown and missing information are not silently converted into negative evidence. (cross-domain analogy transfer).
- **I304.** Speculation remains explicitly labeled until supported by evidence. (cross-domain analogy transfer).
- **I305.** Alternative hypotheses remain available while material uncertainty persists. (cross-domain analogy transfer).
- **I306.** Selection and ranking criteria are declared and auditable. (cross-domain analogy transfer).
- **I307.** Search and analysis respect resource budgets and stop conditions. (cross-domain analogy transfer).
- **I308.** Every transformation preserves a link to its source and method. (cross-domain analogy transfer).
- **I309.** Human review is required for consequential knowledge promotion. (cross-domain analogy transfer).
- **I310.** No procedure authorizes physical action, external deployment or self-modification. (cross-domain analogy transfer).

### AL272-63-32 — Counterexample and falsification search
Actively search for observations, boundary cases and interventions that would refute or sharply constrain each hypothesis.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I311.** Question scope and intended answer type are explicit and versioned. (counterexample and falsification search).
- **I312.** Evidence provenance is retained at the smallest claim-bearing unit. (counterexample and falsification search).
- **I313.** Unknown and missing information are not silently converted into negative evidence. (counterexample and falsification search).
- **I314.** Speculation remains explicitly labeled until supported by evidence. (counterexample and falsification search).
- **I315.** Alternative hypotheses remain available while material uncertainty persists. (counterexample and falsification search).
- **I316.** Selection and ranking criteria are declared and auditable. (counterexample and falsification search).
- **I317.** Search and analysis respect resource budgets and stop conditions. (counterexample and falsification search).
- **I318.** Every transformation preserves a link to its source and method. (counterexample and falsification search).
- **I319.** Human review is required for consequential knowledge promotion. (counterexample and falsification search).
- **I320.** No procedure authorizes physical action, external deployment or self-modification. (counterexample and falsification search).

### AL272-63-33 — Replication and independent reconstruction
Attempt independent reproduction using preserved data, methods, code, environment and alternative implementations where feasible.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I321.** Question scope and intended answer type are explicit and versioned. (replication and independent reconstruction).
- **I322.** Evidence provenance is retained at the smallest claim-bearing unit. (replication and independent reconstruction).
- **I323.** Unknown and missing information are not silently converted into negative evidence. (replication and independent reconstruction).
- **I324.** Speculation remains explicitly labeled until supported by evidence. (replication and independent reconstruction).
- **I325.** Alternative hypotheses remain available while material uncertainty persists. (replication and independent reconstruction).
- **I326.** Selection and ranking criteria are declared and auditable. (replication and independent reconstruction).
- **I327.** Search and analysis respect resource budgets and stop conditions. (replication and independent reconstruction).
- **I328.** Every transformation preserves a link to its source and method. (replication and independent reconstruction).
- **I329.** Human review is required for consequential knowledge promotion. (replication and independent reconstruction).
- **I330.** No procedure authorizes physical action, external deployment or self-modification. (replication and independent reconstruction).

### AL272-63-34 — Research stopping and continuation decision
Stop, defer, branch or continue according to evidence saturation, diminishing information gain, unresolved risk and resource budget.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I331.** Question scope and intended answer type are explicit and versioned. (research stopping and continuation decision).
- **I332.** Evidence provenance is retained at the smallest claim-bearing unit. (research stopping and continuation decision).
- **I333.** Unknown and missing information are not silently converted into negative evidence. (research stopping and continuation decision).
- **I334.** Speculation remains explicitly labeled until supported by evidence. (research stopping and continuation decision).
- **I335.** Alternative hypotheses remain available while material uncertainty persists. (research stopping and continuation decision).
- **I336.** Selection and ranking criteria are declared and auditable. (research stopping and continuation decision).
- **I337.** Search and analysis respect resource budgets and stop conditions. (research stopping and continuation decision).
- **I338.** Every transformation preserves a link to its source and method. (research stopping and continuation decision).
- **I339.** Human review is required for consequential knowledge promotion. (research stopping and continuation decision).
- **I340.** No procedure authorizes physical action, external deployment or self-modification. (research stopping and continuation decision).

### AL272-63-35 — Discovery candidate adjudication
Classify outcomes as unsupported, unresolved, promising, replicated, context-limited or validated for a stated purpose; never self-certify truth.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I341.** Question scope and intended answer type are explicit and versioned. (discovery candidate adjudication).
- **I342.** Evidence provenance is retained at the smallest claim-bearing unit. (discovery candidate adjudication).
- **I343.** Unknown and missing information are not silently converted into negative evidence. (discovery candidate adjudication).
- **I344.** Speculation remains explicitly labeled until supported by evidence. (discovery candidate adjudication).
- **I345.** Alternative hypotheses remain available while material uncertainty persists. (discovery candidate adjudication).
- **I346.** Selection and ranking criteria are declared and auditable. (discovery candidate adjudication).
- **I347.** Search and analysis respect resource budgets and stop conditions. (discovery candidate adjudication).
- **I348.** Every transformation preserves a link to its source and method. (discovery candidate adjudication).
- **I349.** Human review is required for consequential knowledge promotion. (discovery candidate adjudication).
- **I350.** No procedure authorizes physical action, external deployment or self-modification. (discovery candidate adjudication).

### AL272-63-36 — Knowledge promotion and consolidation proposal
Prepare a versioned knowledge update with evidence graph, uncertainty, limitations, provenance and human-review status; do not mutate canonical knowledge autonomously.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I351.** Question scope and intended answer type are explicit and versioned. (knowledge promotion and consolidation proposal).
- **I352.** Evidence provenance is retained at the smallest claim-bearing unit. (knowledge promotion and consolidation proposal).
- **I353.** Unknown and missing information are not silently converted into negative evidence. (knowledge promotion and consolidation proposal).
- **I354.** Speculation remains explicitly labeled until supported by evidence. (knowledge promotion and consolidation proposal).
- **I355.** Alternative hypotheses remain available while material uncertainty persists. (knowledge promotion and consolidation proposal).
- **I356.** Selection and ranking criteria are declared and auditable. (knowledge promotion and consolidation proposal).
- **I357.** Search and analysis respect resource budgets and stop conditions. (knowledge promotion and consolidation proposal).
- **I358.** Every transformation preserves a link to its source and method. (knowledge promotion and consolidation proposal).
- **I359.** Human review is required for consequential knowledge promotion. (knowledge promotion and consolidation proposal).
- **I360.** No procedure authorizes physical action, external deployment or self-modification. (knowledge promotion and consolidation proposal).

### AL272-63-37 — Exploration memory and anti-loop control
Remember searched sources, rejected paths, negative results, failed queries and prior experiments to avoid repetitive low-value exploration.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I361.** Question scope and intended answer type are explicit and versioned. (exploration memory and anti-loop control).
- **I362.** Evidence provenance is retained at the smallest claim-bearing unit. (exploration memory and anti-loop control).
- **I363.** Unknown and missing information are not silently converted into negative evidence. (exploration memory and anti-loop control).
- **I364.** Speculation remains explicitly labeled until supported by evidence. (exploration memory and anti-loop control).
- **I365.** Alternative hypotheses remain available while material uncertainty persists. (exploration memory and anti-loop control).
- **I366.** Selection and ranking criteria are declared and auditable. (exploration memory and anti-loop control).
- **I367.** Search and analysis respect resource budgets and stop conditions. (exploration memory and anti-loop control).
- **I368.** Every transformation preserves a link to its source and method. (exploration memory and anti-loop control).
- **I369.** Human review is required for consequential knowledge promotion. (exploration memory and anti-loop control).
- **I370.** No procedure authorizes physical action, external deployment or self-modification. (exploration memory and anti-loop control).

### AL272-63-38 — Research resource and compute scheduler
Allocate CPU, memory, storage, network and time budgets; prioritize small informative tests and terminate bounded searches safely.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I371.** Question scope and intended answer type are explicit and versioned. (research resource and compute scheduler).
- **I372.** Evidence provenance is retained at the smallest claim-bearing unit. (research resource and compute scheduler).
- **I373.** Unknown and missing information are not silently converted into negative evidence. (research resource and compute scheduler).
- **I374.** Speculation remains explicitly labeled until supported by evidence. (research resource and compute scheduler).
- **I375.** Alternative hypotheses remain available while material uncertainty persists. (research resource and compute scheduler).
- **I376.** Selection and ranking criteria are declared and auditable. (research resource and compute scheduler).
- **I377.** Search and analysis respect resource budgets and stop conditions. (research resource and compute scheduler).
- **I378.** Every transformation preserves a link to its source and method. (research resource and compute scheduler).
- **I379.** Human review is required for consequential knowledge promotion. (research resource and compute scheduler).
- **I380.** No procedure authorizes physical action, external deployment or self-modification. (research resource and compute scheduler).

### AL272-63-39 — Research audit and deterministic replay
Record question, candidate set, source snapshots, query plan, evidence, software, parameters, random seeds, decisions and replay limitations.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I381.** Question scope and intended answer type are explicit and versioned. (research audit and deterministic replay).
- **I382.** Evidence provenance is retained at the smallest claim-bearing unit. (research audit and deterministic replay).
- **I383.** Unknown and missing information are not silently converted into negative evidence. (research audit and deterministic replay).
- **I384.** Speculation remains explicitly labeled until supported by evidence. (research audit and deterministic replay).
- **I385.** Alternative hypotheses remain available while material uncertainty persists. (research audit and deterministic replay).
- **I386.** Selection and ranking criteria are declared and auditable. (research audit and deterministic replay).
- **I387.** Search and analysis respect resource budgets and stop conditions. (research audit and deterministic replay).
- **I388.** Every transformation preserves a link to its source and method. (research audit and deterministic replay).
- **I389.** Human review is required for consequential knowledge promotion. (research audit and deterministic replay).
- **I390.** No procedure authorizes physical action, external deployment or self-modification. (research audit and deterministic replay).

### AL272-63-40 — Portable discovery dossier and controlled transfer
Package a discovery episode and dependencies for review or transfer; import into quarantine without inheriting trust or approval.

**Inputs:** current knowledge snapshot; domain and question scope; source/evidence registry; candidate hypotheses; policy and rights constraints; compute/time budget. **Outputs:** typed research artifact, provenance graph, uncertainty record, decision rationale and next-step proposal. **Failure behavior:** preserve partial results and diagnostics; mark unresolved; do not fabricate evidence or promote unsupported claims.

**Invariants**
- **I391.** Question scope and intended answer type are explicit and versioned. (portable discovery dossier and controlled transfer).
- **I392.** Evidence provenance is retained at the smallest claim-bearing unit. (portable discovery dossier and controlled transfer).
- **I393.** Unknown and missing information are not silently converted into negative evidence. (portable discovery dossier and controlled transfer).
- **I394.** Speculation remains explicitly labeled until supported by evidence. (portable discovery dossier and controlled transfer).
- **I395.** Alternative hypotheses remain available while material uncertainty persists. (portable discovery dossier and controlled transfer).
- **I396.** Selection and ranking criteria are declared and auditable. (portable discovery dossier and controlled transfer).
- **I397.** Search and analysis respect resource budgets and stop conditions. (portable discovery dossier and controlled transfer).
- **I398.** Every transformation preserves a link to its source and method. (portable discovery dossier and controlled transfer).
- **I399.** Human review is required for consequential knowledge promotion. (portable discovery dossier and controlled transfer).
- **I400.** No procedure authorizes physical action, external deployment or self-modification. (portable discovery dossier and controlled transfer).

## 16. Required implementation modules

1. Knowledge-gap scanner and coverage index.
2. Question registry and decomposition engine.
3. Epistemic-state and hypothesis registry.
4. Prediction and falsification engine.
5. Research-priority vector evaluator.
6. Novelty and prior-art comparison service.
7. Active acquisition planner and expected-information-gain adapter.
8. Bayesian update and surprise measurement module.
9. Source/query planner and rights gate.
10. Atomic claim/evidence extraction pipeline.
11. Evidence-quality and bias appraisal module.
12. Conflict and evidence synthesis adapter.
13. Experiment/protocol designer.
14. Isolated simulation and sandbox runner.
15. Statistical/causal/symbolic analysis adapters.
16. Replication and independent reconstruction manager.
17. Exploration portfolio and anti-loop scheduler.
18. Research budget and resumable search manager.
19. Discovery proposal and human review workflow.
20. Provenance, audit and portable dossier manager.

## 17. Acceptance criteria

- Questions are scoped, decomposable and answerable in principle.
- Knowledge gaps link to a versioned knowledge snapshot.
- Competing hypotheses and null/alternative explanations are preserved.
- Predictions are discriminating and traceable to hypotheses.
- Expected information gain is model-conditioned and not confused with realized surprise.
- Novelty, truth, relevance and utility are stored as distinct properties.
- Portfolio selection avoids unreviewed single-score tunnel vision.
- Sources and extracted claims preserve provenance, rights and limitations.
- Research methods match the question and evidence class.
- Physical experiments require independent human authorization and remain unexecuted.
- Negative results and rejected branches are retained.
- Knowledge updates are proposals, not autonomous canonical mutations.
- Search, compute and storage budgets are enforced.
- Replay packages expose missing dependencies and compatibility issues.
- No source-code self-modification or external deployment occurs.

## 18. Open implementation questions

1. Which existing IThink knowledge tables can supply the canonical snapshot and evidence coverage?
2. Which claim-level provenance schema should be reused rather than duplicated?
3. How will conceptual novelty be estimated without relying solely on embedding similarity?
4. Which bounded expected-information-gain approximation is affordable on CPU?
5. How should the system compare information gain across different target uncertainties?
6. How will model uncertainty be included when the generative model itself is uncertain?
7. Which search provider and local corpus adapters are permitted by current source/licensing policy?
8. How are translations and multi-language source versions linked?
9. Which evidence appraisal rules are domain-specific and must not be generalized?
10. What minimum demonstrator can validate a closed-loop research episode using synthetic or public data without claiming a scientific discovery?

## 19. References

- Agarwal, D., et al. (2025). *AutoDiscovery: Open-ended Scientific Discovery via Bayesian Surprise*. NeurIPS 2025. https://doi.org/10.52202/085713-0847
- Parr, T., Friston, K., & Zeidman, P. (2024). *Active Data Selection and Information Seeking*. Algorithms, 17(3), 118. https://doi.org/10.3390/a17030118
- Gruaz, L., Modirshanechi, A., Becker, S., & Brea, J. (2025). *Merits of Curiosity: a Simulation Study*. Open Mind, 9, 1037–1065. https://doi.org/10.1162/opmi.a.9
- Hoelzemann, J., Manso, G., Nagaraj, A., & Tranchero, M. (2024; revised 2025). *The Streetlight Effect in Data-Driven Exploration*. NBER Working Paper 32401. https://www.nber.org/papers/w32401

The cited studies inform design hypotheses and methods; they do not prove that IThink has implemented autonomous discovery or produced validated scientific findings.
