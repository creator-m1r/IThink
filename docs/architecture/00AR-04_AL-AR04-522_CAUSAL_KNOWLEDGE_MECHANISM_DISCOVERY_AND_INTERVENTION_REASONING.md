# AL-AR04-522 — Causal Knowledge, Mechanism Discovery and Intervention Reasoning

**Identifier:** AL-AR04-522 · **Version:** 1.0 · **Date:** 2026-12-23  
**Maturity:** L1 — research-informed documentary architecture; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Dependency:** AL-AR04-521 (PR #287, Draft, unmerged).

## 1. Purpose

AL-522 specifies how the unified IThink architecture represents causal knowledge, distinguishes causal claims from associations and predictions, constructs competing mechanistic explanations, identifies what can be learned from available evidence, reasons about interventions and counterfactuals, and records the limits of causal conclusions.

The central distinction is between:
- **association:** variables vary together in observed data;
- **prediction:** information about one variable improves prediction of another under a specified data regime;
- **causal claim:** a change to a cause, under a defined intervention and assumptions, changes an outcome;
- **mechanism:** an organized process or set of intermediate dependencies through which an effect is produced;
- **intervention:** a specified change to a variable or system operation, not merely observing a different value;
- **counterfactual:** an outcome under an alternative condition for a defined unit or case, relative to a factual history.

These concepts are related but not interchangeable. Predictive accuracy does not establish causal validity. A plausible mechanism is not proof. A graph is a formal representation of assumptions, not a photograph of reality.

**Central rule:** every causal answer must expose its target question, intervention, outcome, population/system, time horizon, assumptions, evidence, identification status, uncertainty and validation limits.

## 2. Scope and authority boundaries

AL-522 owns causal question formalization, causal-model records, candidate mechanism representation, causal graph comparison, identification assessment contracts, intervention/counterfactual query representation, mechanism traceability and causal dossier assembly. It does not own truth, source qualification, hypothesis adjudication, evidence synthesis, scientific model validity, canonical world-state updates or authorization of real-world interventions.

| Owner | Retained authority | AL-522 interaction |
|---|---|---|
| AL-512 | Reality correspondence and claim/evidence qualification | Qualifies causal claims and evidence; AL-522 cannot promote assumptions to facts |
| AL-041 / AL-435 | Scientific interpretation, model adequacy and epistemic state | Review causal conclusions, uncertainty and model limitations |
| AL-477 | Scientific/mechanistic model validity and theory review | Reviews mechanism plausibility, model structure and theory change |
| AL-519 | Hypothesis generation, discrimination and test orchestration | Receives competing causal hypotheses and candidate discriminating tests |
| AL-520 | Cumulative evidence synthesis and dependence graph | Supplies study-level evidence, replication/dependence and synthesis |
| AL-521 | Contradiction detection and contextual reconciliation | Receives conflicts among causal models, assumptions, observations and effects |
| AL-113 | Canonical factual world/context state | Receives authorized facts/state proposals; AL-522 cannot mutate world state |
| AL-437 | Abstraction/generalization authority | Reviews transport of causal relations across domains and contexts |
| AL-436 / AL-209 | Semantic understanding and representation correspondence | Validate concept, variable, unit and representation mapping |
| AL-514 | Contextual property significance | Helps identify material conditions and context boundaries |
| AL-518 | Transfer, generalization and counterfactual evidence | Supplies transfer/boundary evidence and task-scoped counterfactual assessment |
| AL-144 | Execution provenance | Distinguishes actual interventions from planned, simulated or reported actions |
| Domain owners | Safety, ethics, clinical, engineering and operational authorization | Authorize or prohibit real interventions and define acceptable risk |

AL-522 MUST NOT silently assume these authorities. Missing owner receipts remain unresolved. Causal analysis is not an authorization to act.

## 3. Causal question contract

Every causal task MUST first create a **Causal Question Record (CQR)** with:
- question identifier and version;
- treatment/exposure/intervention variable and its operational definition;
- comparator or alternative intervention;
- outcome variable, operational definition and measurement;
- target population, system, entity class or individual unit;
- setting, system boundary and relevant context;
- intervention version, intensity, timing, duration, adherence and co-interventions;
- outcome horizon, follow-up and temporal ordering;
- causal estimand or explicitly qualitative target;
- target contrast and aggregation (individual, conditional, average, distributional or path-specific);
- eligibility, inclusion/exclusion and selection process;
- assumptions and candidate causal models;
- evidence snapshot, provenance and analysis plan;
- safety/ethics authorization state where intervention is contemplated.

A question such as “Does cooling reduce spindle temperature?” is incomplete until the system, cooling method, comparator, operating load, sensor location, time horizon, temperature outcome and target population of machines are defined.

### 3.1 Causal estimands

The system MUST distinguish target quantities, including where applicable:
- average treatment/intervention effect;
- conditional or subgroup effect;
- individual-level potential outcomes (usually not jointly observable);
- total, direct and indirect effects;
- controlled or natural direct/indirect effects, with assumptions explicit;
- dose-response or dynamic treatment regime effects;
- distributional and quantile effects;
- mediated pathways and path-specific effects;
- probabilities of necessity/sufficiency or causes of effects, where identified.

An estimand is the precisely defined target quantity, not an estimator, a measured association or a result. Different estimands can answer different questions even when using the same dataset.

## 4. Causal model record

A **Causal Model Record (CMR)** MUST include:
- model identifier, version, authorship/provenance and status;
- target CQR;
- variables, operational definitions, units and temporal resolution;
- directed causal relations with rationale and evidence class;
- exogenous/background factors and disturbances;
- structural equations or qualitative mechanism rules where available;
- graph constraints and prohibited cycles where relevant;
- confounders, mediators, colliders, instruments, proxies and selection variables as candidate roles, not labels inferred from correlation alone;
- temporal ordering and feedback representation;
- system boundary, environment and context;
- assumptions, unknowns, alternative structures and disputed edges;
- observational implications and testable conditional independencies where applicable;
- intervention semantics;
- model identification/estimability constraints;
- model validity evidence, failures and revisions.

A directed edge (X \rightarrow Y) means the model asserts a direct causal relation under its semantics and scope. It MUST NOT be inferred solely because (X) precedes (Y), correlates with (Y), or improves prediction of (Y).

## 5. Causal graph and mechanism semantics

AL-522 permits multiple complementary representations:
1. qualitative directed acyclic graphs (DAGs) for assumptions without feedback within the modeled interval;
2. structural causal models (SCMs) with structural assignments and exogenous variables;
3. potential-outcome representations with unit- and intervention-indexed outcomes;
4. temporal/dynamic causal graphs for feedback, delayed effects and state transitions;
5. mechanistic process graphs for entities, activities, flows, constraints and intermediate states;
6. hybrid models connecting symbolic mechanism, equations, simulation and empirical observations.

These are not interchangeable. Each representation MUST declare its semantics and scope. A feedback system MUST NOT be forced into a DAG by deleting meaningful feedback; use a time-indexed unrolling, dynamic model or suitable cyclic semantics with explicit assumptions.

### 5.1 Mechanism record

A mechanism is represented as a traceable chain or network of:
- initiating conditions;
- entities/components and their relevant properties;
- activities, interactions and transformations;
- intermediate variables and state transitions;
- enabling, inhibiting and boundary conditions;
- energy, material, information or control flows;
- delays, thresholds, nonlinearities and saturation;
- feedback loops and compensating responses;
- observable intermediate signatures;
- predicted outcomes and alternative pathways.

Each mechanism link records whether it is observed, experimentally supported, inferred, assumed, simulated, disputed or unknown. A narrative explanation without a traceable process and discriminating implications remains a candidate explanation, not an established mechanism.

## 6. Confounding, selection and causal structure

The system MUST explicitly reason about:
- common causes/confounders;
- mediators and post-treatment variables;
- colliders and conditioning-induced associations;
- selection bias and sampling mechanisms;
- reverse causation and simultaneity;
- measurement error and proxy variables;
- time-varying confounding;
- treatment-confounder feedback;
- interference/spillover between units;
- positivity/overlap and lack of comparable cases;
- consistency and treatment-version ambiguity;
- missingness and censoring;
- unmeasured confounding and sensitivity bounds.

Adjustment is not synonymous with “control for every variable.” Conditioning on a mediator, collider or selection variable can introduce bias or change the estimand. The adjustment set MUST be justified by the declared causal model and target estimand.

## 7. Causal inference pipeline

Every inferential task MUST separate the following stages:

1. **Question:** define treatment, comparator, outcome, population, context and estimand.
2. **Model:** encode assumptions and candidate structures, including unknown and disputed edges.
3. **Identification:** determine whether the estimand follows from the model and available design assumptions; record the derivation or reason it is not identified.
4. **Estimation:** only after identification, select an estimator compatible with the estimand, data, design and assumptions.
5. **Diagnostics:** assess data quality, overlap/positivity, balance, model fit and design-specific diagnostics.
6. **Refutation/sensitivity:** challenge assumptions with negative controls, placebo tests, alternative specifications, sensitivity analysis, falsification implications and independent evidence where applicable.
7. **Interpretation:** state the result within its population, context, horizon and assumptions; distinguish statistical estimate from causal conclusion.
8. **Synthesis:** submit results to AL-520 and contradictions to AL-521.
9. **Epistemic review:** submit claims and model adequacy to AL-512, AL-041/435 and AL-477 as appropriate.

If identification fails, the system MUST NOT silently proceed as though an estimate were a causal effect. It may report descriptive association, bounds, partial identification, qualitative constraints or “not identified,” clearly labeled.

## 8. Intervention semantics

An intervention is a well-defined operation that changes a variable or mechanism in a specified system, context and time. The model MUST distinguish:
- observing (X=x);
- conditioning on (X=x);
- setting (X=x) through an idealized intervention;
- physically manipulating the system;
- assigning a policy/treatment;
- changing a mechanism or structural equation;
- simulating an intervention;
- recommending an action.

The notation (do(X=x)) represents a model-defined intervention that replaces or modifies the structural mechanism generating (X), according to explicit intervention semantics. It is not equivalent to observing (X=x). The intervention record MUST define the operation, target variable, implementation mechanism, version, dose, timing, duration, adherence, co-interventions, constraints, spillovers and outcome horizon.

A simulation of (do(X=x)) is a conditional model result, not evidence that the physical intervention was performed or that the model is correct.

## 9. Counterfactual reasoning

A **Counterfactual Query Record (CFQR)** MUST define:
- factual unit/case and observed history;
- factual conditions and evidence;
- alternative intervention or condition;
- target outcome and horizon;
- structural model and exogenous/background assumptions;
- cross-world or unit-level assumptions where applicable;
- uncertainty and identification status;
- whether the answer is an individual counterfactual, population probability or model simulation.

The system MUST distinguish:
- potential outcome under a treatment;
- counterfactual for a particular factual case;
- hypothetical scenario with no factual anchor;
- prediction under changed inputs;
- intervention distribution;
- retrospective explanation of an observed outcome.

Counterfactuals are model-relative and assumption-dependent. For a single unit, both potential outcomes under mutually exclusive treatments are generally not simultaneously observed. The system MUST NOT present an unobserved counterfactual as an observed fact.

## 10. Causal discovery and mechanism learning

Causal discovery algorithms may propose graph structures or constraints from data, temporal information, interventions and prior knowledge. Their output is candidate structure under algorithmic assumptions, not automatic causal truth.

Every discovered edge or mechanism candidate MUST record:
- algorithm and version;
- data snapshot and variable definitions;
- assumptions (e.g. causal sufficiency, faithfulness, acyclicity, stationarity, sampling assumptions);
- background knowledge and constraints;
- equivalence class or unresolved orientations;
- sensitivity to variable selection, sampling and preprocessing;
- stability across resampling/environments;
- independent evidence and intervention data;
- known limitations and competing structures.

Where observational data identify only a Markov equivalence class or partial orientation, the system MUST preserve that ambiguity. It MUST NOT invent a unique direction merely to produce a complete graph.

Mechanism learning proceeds through candidate generation, prediction of intermediate signatures, discriminating tests, evidence update and model revision. AL-519 owns hypothesis/test orchestration; AL-522 specifies causal representation and query contracts.

## 11. Heterogeneity, transport and context

A causal relation is not automatically universal. The system MUST represent effect modification and mechanism variation by population, environment, configuration, time, dose, operator, material, software/hardware version and other domain-relevant conditions.

Transporting a causal effect or mechanism to a new setting requires:
- source and target population definitions;
- relevant context variables and their distributions;
- invariance assumptions for causal mechanisms;
- differences in selection, treatment versions and measurement;
- evidence for transportability or explicit uncertainty;
- target-specific validation.

AL-437 retains generalization authority. AL-518 retains transfer/counterfactual assessment. AL-514 retains contextual relevance. AL-522 provides causal scope and mechanism records but cannot declare universal applicability.

## 12. Causal uncertainty and model pluralism

The system MUST preserve multiple plausible causal models when evidence does not discriminate them. It MUST distinguish:
- uncertainty about data;
- parameter uncertainty;
- structural/model uncertainty;
- uncertainty about unmeasured confounding;
- uncertainty about measurement and variable definition;
- uncertainty about transportability;
- uncertainty about intervention implementation;
- uncertainty about individual versus population effects.

A single confidence score MUST NOT erase distinct uncertainty sources. Model averaging, ensembles or Bayesian model comparison may be used only with explicit model space, priors/weights, likelihood assumptions and sensitivity. No averaging procedure converts shared incorrect assumptions into truth.

## 13. Causal Intervention Dossier (CID)

A CID MUST contain:
- CQR and target estimand;
- CMR versions and competing models;
- graph and mechanism provenance;
- variable definitions, units and temporal structure;
- observational/experimental design and data lineage;
- confounder, mediator, collider, selection and interference analysis;
- identification derivation and assumptions;
- estimation method and diagnostics, if identified;
- sensitivity/refutation results;
- intervention specification and authorization state;
- counterfactual contract, if requested;
- population, context and transportability boundaries;
- unresolved contradictions and AL-521 episode links;
- cumulative evidence and AL-520 synthesis links;
- owner reviews, dissent and epistemic status;
- residual uncertainty, failure conditions and reopening triggers.

## 14. Worked engineering example

Question: Does increasing coolant flow reduce spindle temperature during sustained cutting?

Candidate causal model includes coolant flow, coolant inlet temperature, spindle load, ambient temperature, bearing friction, tool engagement, spindle speed, sensor location/calibration and measured spindle temperature.

A naive association may show higher flow alongside lower temperature. However, an operator may increase coolant flow precisely when load rises; load affects temperature and also affects flow settings. A simple correlation can therefore misrepresent the causal effect. Sensor location and coolant inlet temperature may also change the result.

The causal task defines the target machine population, operating cycle, coolant intervention, comparator, flow range, stable-state horizon, temperature measurement and acceptable safety envelope. Candidate graphs encode load and operator policy as possible confounders; mediation through heat removal is represented separately from direct pathways. Identification is assessed before estimation. A randomized controlled engineering trial may be considered only after domain safety review and approved operating procedure. If randomization is unsafe or infeasible, observational designs require explicit assumptions and sensitivity analysis. A thermal simulation predicts consequences under its model assumptions but does not establish physical effect. AL-519 receives discriminating hypotheses; AL-520 synthesizes independent trials; AL-521 tracks unresolved conflicting results; canonical owners decide epistemic and world-state changes.

## 15. Safety, ethics and action boundary

No causal recommendation authorizes an intervention. Before real-world action, the responsible domain owner MUST assess hazards, reversibility, exposure, affected parties, consent/ethics where applicable, regulatory requirements, monitoring, stop conditions, rollback and emergency response. Medical, biological, industrial, financial and public-policy interventions require domain-specific safeguards. Simulation and offline reasoning should be preferred where they can answer the question without exposing people or systems to unnecessary risk.

AL-522 MUST distinguish a causal explanation from a recommendation and a recommendation from an authorized action. AL-144 records execution provenance if an authorized intervention actually occurs.

## 16. Acceptance criteria

A causal question is admissible only when treatment/intervention, comparator, outcome, population/system, context and time horizon are defined.

A causal model is admissible only when variables, edge semantics, assumptions, provenance, uncertainty and alternative structures are recorded.

A causal effect is reportable only when the target estimand is explicit and identification assumptions are addressed. Estimation without identification MUST be labeled descriptive or assumption-dependent, never silently causal.

A mechanism is reportable as established only when its links and intermediate implications have qualified evidence and relevant model-owner review. A plausible narrative remains a hypothesis.

A counterfactual is reportable only with factual anchor or explicit hypothetical framing, a model, assumptions and identification status.

A causal discovery result is admissible only with algorithmic assumptions, equivalence/ambiguity status, data lineage and stability limitations.

An intervention simulation MUST be labeled simulated. A physical intervention MUST have domain authorization and execution provenance.

A transport claim MUST define source/target contexts and invariance assumptions. Universal generalization is prohibited without evidence and owner review.

## 17. Explicit non-goals

AL-522 is not an automatic causal truth detector, universal causal discovery engine, unrestricted experimentation agent, action authorization system, substitute for domain experts, one-graph ontology for every domain, or a mechanism that converts all correlations into causal edges. It does not assume all causal effects are identifiable, all mechanisms are deterministic, all feedback can be represented as a DAG, or all counterfactuals can be observed.

## 18. Maturity and verification boundary

AL-522 is an L1 documentary architecture specification. Invariants and scenarios are proposed assurance obligations, not runtime evidence. No causal discovery algorithm, statistical estimator, physical intervention, clinical trial, simulation run, database migration, runtime integration, CI or GitHub Actions validation is claimed or introduced.
