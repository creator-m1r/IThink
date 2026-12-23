# Research 40 — Intent Preservation, Instruction Following & Multi-Turn Dialogue Coverage

**Research ID:** 40  
**Related architecture:** AL-AR04-341 — Intent-to-Answer Completeness & Cognitive Coverage Audit  
**Status:** RESEARCH_GROUNDED / ARCHITECTURE_MAPPING_REQUIRED  
**Evidence rule:** published benchmark findings and research observations are not proof that IThink's proposed algorithms are implemented or validated.

---

## 1. Research question

How should a unified cognitive system preserve a user's explicit goal, subgoals, constraints, preferences, requested deliverables and evolving dialogue state across a multi-step interaction, then determine whether the final response or action actually covered those requirements?

The research supports separating at least two evaluation dimensions:
1. satisfaction of individual instructions/constraints;
2. preservation of structural relationships and state changes across dialogue turns.

A single answer-quality score does not establish either dimension.

## 2. Sources and findings

### 2.1. IFEval — verifiable instruction following

**Source:** Zhou et al. (2023), *Instruction-Following Evaluation for Large Language Models*.  
URL: https://arxiv.org/abs/2311.07911  
Code/data: https://github.com/google-research/google-research/tree/master/instruction_following_eval

The authors identify the lack of standardized, reproducible instruction-following evaluation and introduce a benchmark focused on verifiable instructions. The benchmark defines 25 instruction types and approximately 500 prompts, including constraints such as minimum length and required keyword occurrence. It reports both prompt-level and instruction-level evaluation variants.

**Engineering implication for IThink:**
- represent requirements as separately testable units;
- distinguish a prompt-level all-constraints-satisfied result from per-instruction coverage;
- preserve explicit criteria in a form that can be checked without relying only on a general evaluator's impression;
- maintain negative cases where one missed requirement invalidates whole-task completion.

**Limit:** IFEval focuses on verifiable constraints and does not by itself solve latent intent, complex task dependencies, changing multi-turn goals, external action receipts or semantic ambiguity.

### 2.2. FollowBench — multi-level constraint coverage

**Source:** Jiang et al. (2023), *FollowBench: A Multi-level Fine-grained Constraints Following Benchmark for Large Language Models*.  
URL: https://arxiv.org/abs/2310.20410  
Code: https://github.com/YJiangcm/FollowBench

FollowBench studies fine-grained constraints across content, situation, style, format and examples. Its multi-level construction adds constraints incrementally, allowing analysis of how additional requirements affect compliance.

**Engineering implication:**
- constraints must retain type and provenance;
- adding one new constraint should not silently erase previously active constraints;
- content, context/situation, style, format and example constraints need distinct coverage checks;
- evaluate both individual constraints and the all-required-constraints result.

**Limit:** a benchmark category taxonomy is not a canonical intent ontology. IThink must not assume these categories exhaust every kind of human goal or condition.

### 2.3. FollowEval — multidimensional and expert-authored evaluation

**Source:** Jing et al. (2023), *FollowEval: A Multi-Dimensional Benchmark for Assessing the Instruction-Following Capability of Large Language Models*.  
URL: https://arxiv.org/abs/2311.09829

FollowEval evaluates instruction following across string manipulation, commonsense reasoning, logical reasoning, spatial reasoning and response constraints. The paper describes human-expert-authored examples in English and Chinese and combines multiple dimensions in test instances.

**Engineering implication:**
- a single response may need to satisfy several orthogonal requirements simultaneously;
- test suites should include multi-dimensional cases rather than only isolated constraints;
- language and domain diversity matter when evaluating intent coverage.

**Limit:** the benchmark does not define IThink's owner contracts or prove that automated semantic evaluation is reliable in all domains.

### 2.4. StructFlowBench — structural flow across turns

**Source:** Li et al. (2025), *StructFlowBench: A Structured Flow Benchmark for Multi-turn Instruction Following*, Findings of ACL 2025, pp. 9322–9341.  
DOI: https://doi.org/10.18653/v1/2025.findings-acl.486  
Paper: https://aclanthology.org/2025.findings-acl.486/  
PDF: https://aclanthology.org/2025.findings-acl.486.pdf  
Code: https://github.com/MLGroupJLU/StructFlowBench

The work argues that multi-turn instruction following requires evaluating structural dependencies between turns, not merely aggregating independent constraints. It proposes six fundamental inter-turn relationships and reports deficiencies in models' understanding of dialogue structure.

**Engineering implication:**
- preserve relationships between turns: continuation, refinement, correction, replacement, dependency and other explicitly modeled relations;
- evaluate whether an update changes one requirement or the whole task;
- do not flatten a dialogue into an unordered bag of constraints;
- regression tests must check that a later turn does not accidentally erase unrelated earlier requirements.

**Limit:** the benchmark's six relationships are its modeling framework, not a claim that all dialogue transitions are exhausted by six types. AL-341 uses an extensible typed relation set.

### 2.5. EvolIF — long-horizon and evolving instructions

**Source:** Jia et al. (2025), *One Battle After Another: Probing LLMs' Limits on Multi-Turn Instruction Following with a Benchmark Evolving Framework*.  
Preprint: https://arxiv.org/abs/2511.03508

EvolIF proposes an evolving benchmark framework for long multi-topic dialogues. Its design separates linguistic forms from user-intent simulation and tracks constraints, instructions and topics over interaction. The paper introduces process-oriented measures alongside constraint satisfaction measures.

**Engineering implication:**
- test long-horizon dialogues, not only fixed short exchanges;
- model evolving constraints and topic transitions explicitly;
- evaluate recovery after a missed or misunderstood requirement;
- preserve user patience and interaction cost as evaluation dimensions only when a validated product requirement defines them.

**Limit:** this is a preprint and its benchmark/model results should be treated as research evidence, not settled universal performance claims. IThink should not import reported model rankings as architecture requirements.

### 2.6. Dialogue State Tracking — explicit goal and request state

**Source:** Zhong, Xiong & Socher, *Global-Locally Self-Attentive Dialogue State Tracker* (GLAD).  
PDF: https://storage.googleapis.com/lacuna-pdfs-lunar-airport-385023/pdfs/b5/cf/b5cf8795814c8e75c7d12c08a81a4a0971d21707a363bbb82fca1f484d4667f4.pdf

Dialogue state tracking research frames the current state as an estimate of user goals and requests given dialogue history. Task-oriented dialogue benchmarks also distinguish active intent, slot values and requested slots.

**Engineering implication:**
- retain active goal state and requested information separately;
- update state incrementally using the dialogue history;
- represent uncertainty and competing interpretations rather than treating a state estimate as unquestionable truth;
- preserve the difference between a user goal, a parameter/constraint and a requested output.

**Limit:** task-oriented dialogue slots are narrower than open-ended engineering, scientific, creative and multi-artifact tasks. AL-341 generalizes the explicit-state principle but requires owner review before implementation.

## 3. Cross-source synthesis

1. Instruction satisfaction and response quality are not identical.
2. Fine-grained constraints should be represented independently so that a missed requirement is visible.
3. Overall task completion and individual requirement satisfaction are different metrics and must both be reported.
4. Multi-turn interactions require explicit structural links between turns.
5. Updates must preserve unaffected requirements and record which requirements were refined, replaced, cancelled or suspended.
6. A user's active goal is a state estimate grounded in dialogue history, not an immutable label inferred from one utterance.
7. A generated plan is not evidence that the requested work was executed.
8. An execution attempt is not evidence of success; external actions require actual receipts.
9. Deliverable existence and deliverable correctness are separate checks.
10. Ambiguity, conflict and missing information must remain visible.
11. Inferred requirements must not be attributed to the user as explicit instructions.
12. Evaluation should include long-horizon, adversarial and recovery scenarios, not only clean single-turn examples.

## 4. Architecture mapping to AL-341

| Research finding | AL-341 mechanism | Validation |
|---|---|---|
| Verifiable constraints | AL341.02–.06, .13–.16 | T253-001–020 |
| Multiple constraint categories | AL341.04, .23–.24 | T253-011–020, T253-063–070 |
| Multi-dimensional compliance | AL341.19–.24, .31–.34 | T253-041–050, T253-061–070 |
| Inter-turn structural relations | AL341.07–.12 | T253-021–030 |
| Long-horizon state evolution | AL341.09–.12, .36 | T253-071–084 |
| Goal/request state tracking | Intent State and ActiveIntentProjection | T253-021–040 |
| Actual task completion | AL341.25–.30 | T253-051–060 |
| Transparent incomplete outcomes | CompletionState and AuditReportProjection | T253-061–084 |

## 5. Evidence boundaries and unresolved research

- The cited benchmarks test different subsets of instruction following and cannot be treated as interchangeable.
- Automatic evaluator judgments can be biased or incomplete; critical constraints need deterministic checks, independent verification or human review.
- Natural-language intent may be ambiguous, underspecified, contradictory or context-dependent.
- No cited paper validates AL-341's proposed 36 algorithms, 44 invariants or IThink-specific interfaces.
- No research result justifies creating a second canonical intent store. AL-341 is specified as a read-only auditor of canonical owner state.
- The owner of canonical Intent State, exact AnswerPlan schema and execution receipt interfaces remain to be confirmed.
- The sources do not establish that a scalar intent-confidence value can safely represent all uncertainty; AL-341 therefore requires typed uncertainty and explicit unresolved alternatives.

## 6. References

1. Zhou, J. et al. (2023). *Instruction-Following Evaluation for Large Language Models*. https://arxiv.org/abs/2311.07911
2. Jiang, Y. et al. (2023). *FollowBench: A Multi-level Fine-grained Constraints Following Benchmark for Large Language Models*. https://arxiv.org/abs/2310.20410
3. Jing, Y. et al. (2023). *FollowEval: A Multi-Dimensional Benchmark for Assessing the Instruction-Following Capability of Large Language Models*. https://arxiv.org/abs/2311.09829
4. Li, J. et al. (2025). *StructFlowBench: A Structured Flow Benchmark for Multi-turn Instruction Following*. Findings of ACL 2025. https://doi.org/10.18653/v1/2025.findings-acl.486
5. Jia, Q. et al. (2025). *One Battle After Another: Probing LLMs' Limits on Multi-Turn Instruction Following with a Benchmark Evolving Framework*. https://arxiv.org/abs/2511.03508
6. Zhong, V., Xiong, C. & Socher, R. *Global-Locally Self-Attentive Dialogue State Tracker*. https://storage.googleapis.com/lacuna-pdfs-lunar-airport-385023/pdfs/b5/cf/b5cf8795814c8e75c7d12c08a81a4a0971d21707a363bbb82fca1f484d4667f4.pdf
