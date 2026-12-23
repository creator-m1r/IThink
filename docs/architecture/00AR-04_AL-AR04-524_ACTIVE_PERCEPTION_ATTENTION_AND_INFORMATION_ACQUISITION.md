# AL-AR04-524 — Active Perception, Attention and Information Acquisition

**Identifier:** AL-AR04-524 · **Version:** 1.0 · **Date:** 2026-12-23  
**Maturity:** L1 — research-informed documentary architecture; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Dependency:** AL-AR04-523 (PR #289, Draft, unmerged), with upstream AL-522 and AL-521.  
**Architectural placement:** information-acquisition and attentional-control function of the single unified mind; no separate knowledge base, world model, task manager or competing hypothesis engine.

## 1. Purpose

AL-524 specifies how IThink decides what deserves attention, identifies missing information, chooses whether and how to acquire it, allocates limited observation and reasoning resources, evaluates source reliability and acquisition cost, and updates its priorities after receiving information.

The system must answer:
- What does the current task, goal or unresolved question require the mind to know?
- Which relevant facts, relations, states, assumptions or observations are missing, stale, uncertain or contradictory?
- Which information gap most affects understanding, prediction, decision quality or safety?
- What observation, source, measurement, question, retrieval or approved test could reduce that gap?
- What is the expected value of each acquisition option, including its cost, delay, risk and likely reliability?
- Which option should be selected now, deferred, combined, or rejected?
- What should receive immediate attention, background monitoring or no attention?
- How can the mind avoid salience traps, confirmation bias, source monoculture, redundant queries and endless information collection?
- What did the acquired information actually change in the shared world model, and what remains unresolved?

**Central principle:** attention is selective allocation of finite processing and acquisition capacity under goals, uncertainty, costs, risks and changing context. Information acquisition is an action with an expected outcome, not a guarantee of truth or improvement.

## 2. Scope and ownership

AL-524 owns the control policy for attention allocation, information-gap detection, acquisition-option generation and comparison, value-of-information estimation, source/observation selection, acquisition budgeting, information-seeking stopping criteria, and feedback from acquisition outcomes.

AL-524 does not own the truth of acquired claims, canonical world state, scientific hypothesis lifecycle, experiment authorization, causal identification, forecast validity, or external action execution.

| Owner | Authority retained | AL-524 interface |
|---|---|---|
| AL-113 | Canonical factual world/context state | Supplies shared knowledge state; receives qualified proposed updates through existing owners |
| AL-512 | Reality correspondence and claim/evidence qualification | Qualifies source claims, measurements and observations |
| AL-519 | Hypothesis lifecycle, discriminating tests and scientific experiment orchestration | Receives experimental questions; AL-524 does not independently authorize experiments |
| AL-520 | Cumulative evidence synthesis and dependence | Receives acquired evidence with lineage and source/dependence metadata |
| AL-521 | Contradiction episodes and contextual reconciliation | Receives conflicting observations, sources and context |
| AL-522 | Causal knowledge and intervention semantics | Supplies causal relevance and intervention boundaries |
| AL-523 | Dynamic world state, event history and forecasts | Supplies time-scoped state, forecast uncertainty, stale-state and observation needs |
| AL-041 / AL-435 | Scientific interpretation, model adequacy and epistemic state | Reviews epistemic effects and confidence changes |
| AL-477 | Mechanism and scientific model validity | Reviews mechanism-specific information gaps |
| AL-437 | Abstraction/generalization | Reviews representativeness and transfer limits |
| AL-436 / AL-209 | Semantics and representation correspondence | Resolve meaning, entity, unit and representation ambiguity |
| AL-514 | Contextual property significance | Supplies task-dependent relevance |
| AL-518 | Transfer and counterfactual assessment | Supplies transfer uncertainty and counterfactual information needs |
| AL-144 | Execution provenance | Records authorized acquisition actions where execution provenance is needed |
| Domain owners / user | Permission, consent, safety and scope | Approve sensitive, invasive, costly or consequential acquisition |

One attention controller coordinates the unified mind. Specialized skills may expose candidate acquisition actions and estimates, but MUST NOT create independent competing global attention schedulers or private truth stores. A task may have a local focus window, but global arbitration remains shared and inspectable.

## 3. Core distinctions

The architecture MUST keep separate:

1. **Attention:** allocation of processing priority to a representation, task, object, event, signal or information gap.
2. **Perception:** transformation of available signals into candidate observations and interpretations.
3. **Information acquisition:** deliberate choice to obtain additional evidence through retrieval, query, measurement, observation, tool use or approved test.
4. **Information integration:** qualification and incorporation of received information into the shared knowledge/world model.
5. **Hypothesis generation:** proposing explanations; retained by AL-519 and scientific reasoning owners.
6. **Experiment design:** selecting a test to discriminate hypotheses; retained by AL-519 and domain authorization.
7. **Action selection:** choosing an external world-changing action; governed by the relevant planning, safety and execution owners.

Attention does not imply endorsement. Salience does not imply importance. Novelty does not imply truth. Information gain does not imply decision value. A high-value query does not authorize access to restricted data. More information is not always better.

## 4. Attention state and control representation

An **Attention Allocation Record (AAR)** represents a revisioned allocation decision:
- attention target identity and canonical entity/task reference;
- target type (task, object, event, process, question, gap, source, signal);
- originating goal, obligation or monitoring policy;
- relevance explanation and context;
- priority components and policy revision;
- attention mode: focused, sustained, background, opportunistic, deferred, inhibited;
- allocated processing/resource budget;
- start, expiry, refresh and interruption conditions;
- competing targets and arbitration rationale;
- uncertainty and confidence in relevance;
- source provenance for salience signals;
- fairness, privacy, safety and permission constraints;
- outcome and review history.

Attention may be represented as a ranked set, bounded queue, scheduling policy or continuous priority distribution. A numeric score is an aid, not a universal measure of importance or a substitute for explanation. The system MUST retain the components and reasons behind a ranking.

### 4.1 Top-down and bottom-up signals

Top-down signals arise from explicit goals, user intent, active tasks, obligations, plans, known information gaps and declared preferences.

Bottom-up signals arise from unexpected events, change, novelty, anomaly, urgency, sensor salience, source updates, contradiction alerts and deviations from expected trajectories.

Both are candidate signals. Bottom-up salience MUST be checked against context, reliability, relevance and manipulation risk. Top-down focus MUST remain interruptible by credible emergencies, safety hazards and high-consequence unexpected evidence. Neither mode has absolute priority independent of domain policy.

### 4.2 Attention modes

- **Focused:** one target receives dominant processing for a bounded interval.
- **Sustained:** a target is monitored across time with fatigue/decay and refresh policy.
- **Background:** low-cost monitoring for defined triggers.
- **Opportunistic:** brief inspection of an unexpected potentially relevant signal.
- **Deferred:** target retained with explicit reason and revisit trigger.
- **Inhibited:** target suppressed due to irrelevance, duplication, safety, privacy or adversarial manipulation, with auditable reason.

No mode may silently erase a task, obligation or source. Interruptions preserve resumable state and context.

## 5. Information-gap representation

An **Information Gap Record (IGR)** represents a missing, weak, stale, ambiguous, conflicting or unobserved element needed by a task or model:
- gap identity and revision;
- linked goal/question/task and relevant canonical entities;
- required proposition, variable, relation, event, temporal interval or model parameter;
- gap type: missing, stale, low-resolution, uncertain, unverified, contradictory, inaccessible, semantically ambiguous, unrepresentative, provenance-deficient;
- current knowledge and evidence cutoff;
- why the gap matters and which inference/decision it affects;
- severity, urgency and reversibility of consequences;
- candidate acquisition methods and expected outputs;
- constraints, permissions and privacy classification;
- resolution condition and expiry/review trigger;
- linked owner and dependencies;
- disposition: open, partially addressed, resolved, deferred, blocked, obsolete, rejected.

A gap is not automatically a defect. The information may be unknowable, unavailable, irrelevant, too costly, unsafe or not worth acquiring. Explicitly record when uncertainty is acceptable.

### 5.1 Gap detection sources

Gaps may be detected by:
- unanswered user questions or underspecified task requirements;
- missing slots in a structured representation;
- unknown entity or relation identity;
- low confidence or broad uncertainty in a belief state;
- stale temporal state or forecast;
- contradiction or unresolved conflict;
- model residuals and prediction errors;
- failed retrieval or inaccessible source;
- out-of-domain or distribution-shift signal;
- missing provenance, units, calibration or context;
- decision sensitivity to an unknown variable;
- monitoring obligation or safety policy.

Gap detection must not fabricate a requirement merely because a field is empty. The task context must establish why the information matters.

## 6. Acquisition option model

An **Acquisition Option Record (AOR)** describes a possible information-gathering operation:
- option identity and revision;
- target gap(s) and intended information;
- method: recall/retrieval, file inspection, web search, database query, user clarification, sensor observation, tool call, passive monitoring, measurement, simulation request, approved experiment;
- source/provider identity and access scope;
- expected response type and granularity;
- predicted diagnosticity, reliability and coverage;
- expected information gain and decision relevance;
- expected latency, monetary/compute/energy/human effort cost;
- privacy, security, safety, legal and consent risks;
- side effects, reversibility and external-world impact;
- dependencies, rate limits and failure modes;
- authorization requirement and status;
- fallback and cancellation conditions.

An acquisition option may be informationally useful but impermissible. Permission and safety constraints are hard feasibility gates, not soft costs that a high score can override.

### 6.1 Source diversity and dependence

When multiple sources are available, the controller MUST consider:
- independence versus shared origin;
- common upstream datasets, authorship, ownership or measurement pipelines;
- source incentives and known limitations;
- freshness and temporal coverage;
- calibration and error characteristics;
- population/domain representativeness;
- accessibility and provenance quality.

Three copies of one upstream claim are not three independent confirmations. Source diversity is useful only when the sources provide meaningfully different evidence or error processes. Dependence metadata must flow to AL-520.

## 7. Value of information and acquisition utility

For a candidate acquisition option a, estimate expected utility relative to the current information state. The conceptual form is:

[
VOI(a) = mathbb{E}_{y sim P(ymid a,K)}[U(K oplus y)] - U(K) - C(a)
]

where K is current qualified knowledge, y is a possible acquisition outcome, U is task-relevant utility, and C(a) represents acquisition costs and risks. This is a decision framework, not a mandated scalar implementation.

The controller SHOULD separate:
- expected epistemic value (uncertainty reduction about a target);
- expected decision value (improved choice or reduced expected loss);
- expected predictive value (improved forecast or state estimate);
- expected safety value (earlier detection or risk reduction);
- task relevance and deadline value;
- source diagnosticity and expected reliability;
- acquisition latency and opportunity cost;
- compute, energy, monetary and human effort;
- privacy, security, legal, consent and physical risk;
- reversibility and downstream side effects.

Information gain may be measured by entropy reduction, expected posterior divergence, mutual information, reduction in a credible set, improved discrimination among alternatives or task-specific measures. The metric and target variable MUST be declared. An entropy reduction in an irrelevant nuisance variable may have near-zero decision value.

### 7.1 Multi-objective and constrained selection

Acquisition selection MUST NOT rely on one universal scalar that hides trade-offs. Use hard constraints first, then a transparent multi-objective comparison or policy-specific utility:
1. permission, privacy, legal and safety feasibility;
2. task relevance and consequence;
3. expected information/decision value;
4. source reliability, diagnosticity and independence;
5. cost, latency, resource and opportunity cost;
6. fairness, coverage and representativeness;
7. reversibility and side effects.

If scores conflict, preserve a Pareto set or explain the policy trade-off. Do not silently turn ethical or permission constraints into weighted penalties.

### 7.2 Uncertainty about value estimates

The expected value estimate is itself uncertain. Record:
- model and assumptions used to estimate possible outcomes;
- uncertainty over source reliability and diagnosticity;
- uncertainty over user/task utility;
- nuisance parameters and unknown acquisition failure rates;
- calibration history of acquisition-value predictions;
- sensitivity to alternative assumptions.

Do not treat estimated VOI as an observed benefit. After acquisition, compare expected and actual usefulness.

## 8. Attention arbitration and scheduling

A single global attention scheduler arbitrates between active goals, user requests, safety obligations, monitoring signals, information gaps and background tasks.

The scheduler MUST support:
- urgency and deadline;
- relevance to current task and long-term goals;
- consequence of delay;
- uncertainty and expected information value;
- interruption cost and context-switch cost;
- task dependencies and blocking gaps;
- resource budget and concurrency limits;
- fairness across persistent tasks;
- expiry, decay, refresh and starvation prevention;
- resumability and explicit deferral.

A task cannot retain priority forever solely because it was once important. Conversely, low-frequency tasks must not starve indefinitely because high-salience events continually arrive. The scheduler records why a target was selected, delayed, interrupted or suppressed.

### 8.1 Resource budgets

Budgets may include time, tokens, CPU/GPU, memory, network requests, money, sensor energy, human attention, tool quota and physical access. Budgets are task- and environment-specific. The controller MUST estimate marginal benefit per scarce resource where appropriate, but MUST NOT discard critical safety/permission constraints.

## 9. Information-seeking policy

A bounded acquisition cycle:
1. read current task and relevant world-model context;
2. identify required knowledge and unresolved gaps;
3. generate feasible acquisition options;
4. estimate outcomes, value, uncertainty, cost and risk;
5. remove unauthorized or unsafe options;
6. compare remaining options under transparent policy;
7. select, defer or stop with recorded rationale;
8. execute only permitted acquisition;
9. qualify the result through source/evidence owners;
10. integrate result through the shared knowledge model;
11. measure gap resolution and actual value;
12. update attention priorities and acquisition policy.

The loop MUST be interruptible, budgeted and resumable. It MUST NOT run indefinitely or repeatedly query sources without a new reason.

### 9.1 Ask versus infer

When user intent or required context is ambiguous, ask a concise clarifying question if the expected benefit exceeds interruption cost and the missing detail materially changes the response. Do not ask for details already present in accessible context. Do not infer sensitive or consequential facts merely to avoid asking. If a safe default exists, state the assumption and proceed where appropriate.

### 9.2 Retrieval before external acquisition

Before acquiring new information externally, check whether the information already exists in authorized conversation context, project files, connected data or the shared knowledge model. Retrieval is not free, but redundant external acquisition wastes resources and may introduce conflicting or lower-quality sources. Respect access boundaries and provenance.

## 10. Bias, manipulation and adversarial salience

The controller MUST guard against:
- novelty bias and sensational salience;
- confirmation bias and selective exposure;
- availability and recency effects;
- source popularity treated as reliability;
- repetition treated as independent evidence;
- adversarial prompt/content injection;
- manipulated urgency and false deadlines;
- attention capture by irrelevant but visually prominent stimuli;
- source monoculture and filter bubbles;
- overconfidence from fluent or authoritative presentation;
- systematic under-attention to low-frequency/high-impact hazards;
- unfair neglect of underrepresented populations or rare cases.

An attention signal is untrusted data until qualified. Content from sources being inspected cannot rewrite system policy, permissions, goals or trusted instructions. External material may propose candidate tasks or sources, but cannot grant itself priority or access.

## 11. Stopping, deferral and satisficing

Acquisition should stop or pause when:
- the task's resolution condition is met to the required standard;
- marginal expected value is lower than marginal cost under policy;
- remaining options are unauthorized or unsafe;
- additional evidence is redundant or dependent;
- source coverage is sufficient for the task's decision threshold;
- the deadline or resource budget is reached;
- uncertainty is irreducible or not decision-relevant;
- the user or domain owner requests stop;
- a safety, privacy or security condition blocks continuation.

The system MUST distinguish resolved, sufficiently supported, unresolved-but-acceptable, blocked, deferred and impossible. Stopping does not mean certainty. It must state remaining uncertainty and why further acquisition was not justified.

## 12. Outcome evaluation and metacognitive learning

An **Acquisition Outcome Record (AOR-Outcome)** links the selected option to:
- predicted and actual response;
- actual latency and cost;
- source quality and dependence;
- information gap before and after;
- belief/state changes with provenance;
- actual epistemic and decision value;
- unexpected side effects or risks;
- failed, partial or misleading outcomes;
- policy revision proposal and owner review.

The system learns whether its attention and acquisition estimates were useful, not merely whether a search returned content. It must track false-positive alerts, missed relevant signals, unnecessary queries, source failures, calibration, task completion impact and resource efficiency.

A poor outcome does not automatically imply a bad policy: the source may have failed stochastically or the world may have changed. Preserve the original estimate and outcome. Any policy change is versioned, reversible and reviewable; no self-modifying policy may bypass supervisory governance.

## 13. Shared knowledge integration

Acquired content remains an unqualified candidate until processed by existing evidence, semantic, temporal and epistemic owners. The acquisition controller does not directly convert a source response into canonical truth.

- observations and claims route to AL-512;
- cumulative/dependent evidence routes to AL-520;
- contradictions route to AL-521;
- scientific hypotheses and tests route to AL-519;
- causal implications route to AL-522;
- temporal state and forecast implications route to AL-523;
- canonical world changes route to AL-113 through its established qualification path;
- model adequacy and epistemic changes route to AL-041/435/477.

The shared model retains original source content, provenance, access constraints, temporal semantics, transformations, uncertainty and revision history. Attention records point to knowledge; they do not become an alternative knowledge store.

## 14. Privacy, security, consent and safety

Information acquisition must follow least privilege and purpose limitation. The system MUST NOT seek private, sensitive, restricted or personal data merely because it may reduce uncertainty. It must check authorization, consent, retention and data minimization. A user clarification request is preferable to unsupported sensitive inference when appropriate.

Physical sensing, invasive measurement, medical testing, industrial instrumentation and experiments require domain-specific authorization. The controller may recommend information needs and explain trade-offs; it cannot independently initiate hazardous or consequential acquisition.

## 15. Worked example: CNC spindle anomaly

A spindle's vibration rises intermittently while temperature forecasts remain within expected limits. The controller detects an information gap: the vibration trend is poorly sampled during load transitions. Candidate options include retrieving existing raw sensor logs, asking the operator for recent tool-change context, increasing passive sampling under existing authorization, reviewing sensor calibration, or proposing a controlled test through AL-519.

It first checks authorized logs and calibration records. It notices two dashboards share the same upstream sensor pipeline, so they are not independent confirmations. A high-salience alert from an unknown external source is not allowed to override the task policy. The controller compares the expected diagnostic value, latency, cost and risk of the remaining options. If additional sampling requires machine access, it requests authorization rather than acting. New observations are qualified through AL-512; contradictions go to AL-521; evidence dependence to AL-520; causal/mechanism hypotheses to AL-519/522; time-series and state implications to AL-523. The attention policy records whether the chosen acquisition actually reduced uncertainty and improved the diagnostic decision.

## 16. Acceptance criteria

An attention allocation is admissible only when its target, originating goal, priority rationale, duration, competing priorities and resource budget are explicit.

An information gap is admissible only when the missing information is linked to a task, model, inference or decision and includes a resolution condition or explicit reason to accept uncertainty.

An acquisition option is admissible only when method, source, expected output, cost, risk, access scope, reliability and authorization needs are recorded.

An acquisition selection is admissible only after permission/safety gates and transparent value/cost comparison.

A source is not independent merely because it has a distinct URL, brand or presentation.

An acquisition result is admissible only when actual provenance, latency, quality, dependence and integration status are recorded.

A resolved gap requires evidence that the resolution condition was met; a search completion alone is insufficient.

An attention policy revision requires outcome evidence, review, versioning and rollback.

## 17. Explicit non-goals

AL-524 is not a truth engine, general search engine, unrestricted crawler, autonomous experiment executor, external action controller, second task manager, duplicate memory, universal scalar attention score, guarantee that the most informative query is safe, or mechanism for bypassing user/domain consent. It does not own scientific hypothesis generation, causal inference, forecast generation or canonical fact updates.

## 18. Operational procedures

**AL524.01 — Register attention demand.** Capture target, originating task/goal, relevance context, urgency, deadline and attention mode request.

**AL524.02 — Resolve canonical target identity.** Link target to shared entity, event, process, task, question or information-gap identity.

**AL524.03 — Collect top-down priority signals.** Read explicit user intent, active goals, obligations, dependencies and declared task priorities.

**AL524.04 — Collect bottom-up attention signals.** Register unexpected change, novelty, anomaly, urgency, contradiction and forecast-deviation candidates with provenance.

**AL524.05 — Qualify salience signal.** Assess reliability, task relevance, context, manipulation risk and whether apparent urgency is genuine.

**AL524.06 — Create attention allocation record.** Record selected target, mode, budget, policy revision, rationale, competitors and expiry.

**AL524.07 — Arbitrate competing targets.** Compare urgency, relevance, consequence, VOI, deadlines, interruption and context-switch costs.

**AL524.08 — Prevent starvation and priority lock.** Apply fairness, aging, revisit triggers and bounded focus while preserving emergency interruption rules.

**AL524.09 — Register information gap.** Describe missing/stale/uncertain/ambiguous/conflicting information and link it to a task or inference.

**AL524.10 — Classify gap severity.** Assess consequence, uncertainty, urgency, reversibility, decision sensitivity and acceptable ignorance.

**AL524.11 — Detect representation gaps.** Inspect required semantic slots, units, relations, temporal fields and provenance without assuming every empty field matters.

**AL524.12 — Detect temporal information gaps.** Use AL-523 freshness, state uncertainty, event coverage and forecast verification to identify missing observations.

**AL524.13 — Detect contradiction-driven gaps.** Use AL-521 unresolved conflict and context mismatches to identify discriminating information needs.

**AL524.14 — Detect model and forecast gaps.** Use AL-041/477/522/523 model limitations, residuals and uncertainty to propose information requirements.

**AL524.15 — Check existing authorized knowledge.** Search current context, shared knowledge, project files and connected authorized sources before external acquisition.

**AL524.16 — Generate acquisition options.** Propose retrieval, search, clarification, measurement, passive observation, tool query or routed experiment options.

**AL524.17 — Resolve source identity and provenance.** Record provider, upstream origin, authorship, pipeline, date, method and access scope.

**AL524.18 — Estimate source reliability.** Assess accuracy evidence, calibration, freshness, incentives, coverage, known limitations and domain fit.

**AL524.19 — Assess source dependence.** Identify shared datasets, common authorship, copied claims, correlated tests and common measurement pipelines.

**AL524.20 — Estimate expected information gain.** Declare target uncertainty and acquisition outcome model; estimate expected change under each feasible option.

**AL524.21 — Estimate decision value.** Assess how possible outcomes may change a task decision, expected loss, safety or downstream action.

**AL524.22 — Estimate acquisition cost and latency.** Estimate time, compute, energy, money, human effort, network quota and opportunity cost.

**AL524.23 — Assess acquisition risk and permissions.** Apply privacy, consent, legal, security, safety and least-privilege gates before ranking.

**AL524.24 — Compare multi-objective options.** Expose value, reliability, cost, risk, fairness and trade-offs; preserve Pareto alternatives when needed.

**AL524.25 — Select or defer acquisition.** Record chosen option, rejected alternatives, rationale, owner approvals, budget and revisit condition.

**AL524.26 — Ask for missing user context.** Ask only when a materially relevant detail is unavailable and clarification benefit exceeds interruption cost.

**AL524.27 — Execute permitted acquisition.** Perform only authorized, bounded, cancellable acquisition; record execution provenance and failures.

**AL524.28 — Qualify acquired information.** Route claims, observations, measurements and source content to existing evidence and semantic owners.

**AL524.29 — Integrate information into shared model.** Update only through established owners; retain raw source, transformation, uncertainty and revision lineage.

**AL524.30 — Evaluate information-gap resolution.** Compare actual result with explicit resolution condition; classify resolved, partial, unresolved or blocked.

**AL524.31 — Evaluate predicted acquisition value.** Compare expected versus actual information, decision improvement, cost, latency and source quality.

**AL524.32 — Update attention allocation.** Reprioritize targets based on new knowledge, deadlines, safety, residual gaps and task state.

**AL524.33 — Apply stopping and satisficing rule.** Stop, defer or continue with recorded marginal value, uncertainty, budget and residual limitations.

**AL524.34 — Detect attention bias and adversarial capture.** Audit novelty, confirmation, popularity, urgency manipulation, source monoculture and systematic neglect.

**AL524.35 — Propose acquisition-policy revision.** Generate evidence-backed policy changes for supervisory review; preserve old policy and rollback.

**AL524.36 — Produce attention and acquisition audit.** Expose target choices, gaps, sources, costs, permissions, outcomes, missed signals and unresolved uncertainty.

## 19. Maturity and verification boundary

AL-524 is an L1 documentary architecture specification. Invariants and scenarios are proposed assurance obligations, not runtime evidence. No global attention scheduler, source crawler, sensor controller, acquisition policy engine, database migration, runtime integration, autonomous experiment, CI or GitHub Actions validation is claimed or introduced.


## AL-525 interface — from attended information to memory

AL-524 determines attention and acquisition priorities; AL-525 determines what is encoded, linked, consolidated, retrieved and retained under memory governance. Attention priority does not guarantee durable encoding. Encoding preserves AL-524 acquisition provenance, permissions and gap context. Retrieval failures and stale memory needs may be returned to AL-524 as information gaps.


## AL-526 interface — executive allocation of attention and information requests

AL-526 identifies decision-relevant information gaps in goals/plans and submits bounded acquisition requests to AL-524. AL-524 retains attention allocation and acquisition method/source/sensor choice. AL-526 may prioritize the question and deadline but cannot bypass source access, privacy, acquisition cost or authorization policy. Information acquisition results update plan assumptions only through qualified provenance.


## AL-526 interface — executive allocation of attention and information requests

AL-526 identifies decision-relevant information gaps in goals/plans and submits bounded acquisition requests to AL-524. AL-524 retains attention allocation and acquisition method/source/sensor choice. AL-526 may prioritize the question and deadline but cannot bypass source access, privacy, acquisition cost or authorization policy. Information acquisition results update plan assumptions only through qualified provenance.


## AL-527 interface — information requests during deliberation

AL-527 identifies which uncertainty could change a choice and submits a bounded information request to AL-524. AL-524 retains attention and acquisition method/source selection. Decision urgency cannot bypass privacy, access, cost or authorization constraints.


## AL-528 interface — targeted information acquisition

AL-528 identifies observations that could discriminate between error explanations and requests them through AL-524. AL-524 retains attention allocation, source/sensor selection and acquisition governance. A learning objective cannot bypass consent, privacy, licensing, resource or action authorization constraints.


## AL-529 interface — acquiring skill evidence

AL-529 identifies missing demonstrations, observations and assessment cases and requests them through AL-524. AL-524 retains attention and acquisition governance. A skill-learning objective cannot bypass consent, privacy, licensing, safety, resource or action authorization.


## AL-530 interface — acquisition of missing semantic evidence

AL-530 identifies missing definitions, context, examples and discriminating cases and requests them through AL-524. AL-524 retains attention and information acquisition governance. A desire to resolve ambiguity does not authorize collection that violates privacy, licensing, consent or resource constraints.
